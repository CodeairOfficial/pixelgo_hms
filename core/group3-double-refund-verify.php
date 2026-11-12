<?php
// G3 double-refund hardening proof (LOCAL dev DB only, FAKE Razorpay API —
// no real Razorpay call is made; the fake stands in for the Razorpay
// boundary so the transient-failure path can be driven deterministically).
//
// The edge: a refund is CREATED at Razorpay, then the confirmation fetch
// fails transiently (cURL 52, as seen live in G9 B4). The cancel retry
// must never issue a SECOND refund.
//
// Case A (partial amount, the open hole): deposit Rs 1000, owner cancel
// asks for Rs 900 (Rs 100 cancellation fee kept). Attempt 1 creates the
// Rs 900 refund then the fetch fails. Retry must return the existing
// refund and create nothing: exactly 1 refund at Razorpay, Rs 900 total.
//
// Case B (full refund, already hardened by Group 5): deposit Rs 100,
// amount null. Attempt 1 creates the refund then the fetch fails. Retry
// must return the existing refund: exactly 1 refund, deposit flips to
// PAYMENT_REFUNDED.
//
// Usage: php artisan tinker --execute="require 'group3-double-refund-verify.php';"
//   (run from core/). Writes /tmp/g3-double-refund-result.json
//   and cleans up all fixture rows it created.

use App\Constants\Status;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Deposit;
use App\Models\PaymentLog;
use App\Services\RazorpayVerifyService;
use Razorpay\Api\Api as RazorpayApi;

// ---- Fake Razorpay boundary (in-memory refund store) --------------------
class FakeRefundEntity
{
    public function __construct(private array $data) {}
    public function toArray(): array { return $this->data; }
}

class FakeRazorpayStore
{
    public array $refunds = [];
    public bool $failNextFetch = false;

    public function add(array $r): void { $this->refunds[] = $r; }
    public function count(): int { return count($this->refunds); }
    public function all(): array { return $this->refunds; }
    public function find(string $id): ?array
    {
        foreach ($this->refunds as $r) {
            if (($r['id'] ?? '') === $id) {
                return $r;
            }
        }
        return null;
    }
}

class FakePaymentEntity
{
    public function __construct(private FakeRazorpayStore $store, private string $paymentId) {}
    public function refund(array $params): FakeRefundEntity
    {
        $r = ['id' => 'rfnd_fake_' . ($this->store->count() + 1), 'amount' => $params['amount'] ?? 0, 'status' => 'processed'];
        $this->store->add($r);
        return new FakeRefundEntity($r);
    }
    public function refunds(): FakeRefundEntity
    {
        return new FakeRefundEntity(['items' => $this->store->all()]);
    }
    public function fetchRefund(string $refundId): FakeRefundEntity
    {
        if ($this->store->failNextFetch) {
            $this->store->failNextFetch = false;
            throw new \RuntimeException('cURL error 52: Empty reply from server');
        }
        $r = $this->store->find($refundId);
        if (!$r) {
            throw new \RuntimeException('refund not found');
        }
        return new FakeRefundEntity($r);
    }
}

class FakePaymentResource
{
    public function __construct(private FakeRazorpayStore $store) {}
    public function fetch(string $paymentId): FakePaymentEntity
    {
        return new FakePaymentEntity($this->store, $paymentId);
    }
}

class FakeRazorpayApi extends RazorpayApi
{
    public function __construct(public FakeRazorpayStore $store)
    {
        parent::__construct('fake_key', 'fake_secret');
    }
    public function __get($name)
    {
        if ($name === 'payment') {
            return new FakePaymentResource($this->store);
        }
        return parent::__get($name);
    }
}

// The service under test is driven through its optional $api parameter
// (same seam createRefund/listRefunds/fetchRefund already take), with the
// Razorpay boundary pointed at the fake.

// ---- Fixtures ------------------------------------------------------------
// Minimal guest + owner (same fields as group3-fixtures.php); created here
// if missing, deleted in cleanup only if this run created them.
$guest = \App\Models\User::where('email', 'group3guest@example.local')->first();
$guestCreated = false;
if (!$guest) {
    $guest = new \App\Models\User();
    $guest->firstname = 'Group3';
    $guest->lastname = 'Guest';
    $guest->username = 'group3guesttest';
    $guest->email = 'group3guest@example.local';
    $guest->password = \Illuminate\Support\Facades\Hash::make('Group3TestPass!');
    $guest->mobile = '9000000002';
    $guest->status = 1;
    $guest->ev = 1;
    $guest->sv = 1;
    $guest->profile_complete = 1;
    $guest->save();
    $guestCreated = true;
}
$owner = \App\Models\Owner::where('email', 'group3owner@example.local')->first();
$ownerCreated = false;
if (!$owner) {
    $owner = new \App\Models\Owner();
    $owner->firstname = 'Group3';
    $owner->lastname = 'Owner';
    $owner->username = 'group3ownertest';
    $owner->email = 'group3owner@example.local';
    $owner->password = \Illuminate\Support\Facades\Hash::make('Group3TestPass!');
    $owner->mobile = '9000000003';
    $owner->status = 1;
    $owner->parent_id = 0;
    $owner->setup_step = 5;
    $owner->save();
    $ownerCreated = true;
}

$mkBooking = function (string $tag, float $paid) use ($guest, $owner) {
    $b = Booking::where('booking_number', 'G3-DR-' . $tag)->first();
    if (!$b) {
        $b = new Booking();
        $b->owner_id = $owner->id;
        $b->hotel_id = 1;
        $b->booking_number = 'G3-DR-' . $tag;
        $b->user_id = $guest->id;
        $b->check_in = now()->addDays(2)->toDateString();
        $b->check_out = now()->addDays(3)->toDateString();
        $b->total_adult = 1;
        $b->booking_daily_price = $paid;
        $b->tax_charge = 0;
        $b->service_cost = 0;
        $b->extra_charge = 0;
        $b->cancellation_fee = 0;
        $b->extra_charge_subtracted = 0;
        $b->total_discount = 0;
        $b->paid_amount = $paid;
        $b->waived_off_amount = 0;
        $b->status = 1; // BOOKING_ACTIVE
        $b->save();
    }
    return $b;
};

$mkDeposit = function (Booking $booking, string $payId, float $amount) use ($owner) {
    $d = Deposit::where('booking_id', $booking->id)->where('status', Status::PAYMENT_SUCCESS)->first();
    if (!$d) {
        $d = new Deposit();
        $d->owner_id = $owner->id;
        $d->booking_id = $booking->id;
        $d->method_code = 0;
        $d->method_currency = 'INR';
        $d->amount = $amount;
        $d->charge = 0;
        $d->rate = 1;
        $d->final_amount = $amount;
        $d->btc_amount = 0;
        $d->btc_wallet = 'order_fake_' . $booking->id;
        $d->trx = getTrx();
        $d->detail = ['payment_id' => $payId, 'verified_by' => 'g3-double-refund-test'];
        $d->status = Status::PAYMENT_SUCCESS;
        $d->save();
    }
    return $d;
};

$results = [];
$fail = function (string $case, string $why) use (&$results) {
    $results[$case] = ['pass' => false, 'why' => $why];
    echo "FAIL [$case]: $why\n";
};

// ---- Case A: partial amount (Rs 900 of Rs 1000) -------------------------
$bookingA = $mkBooking('A', 1000);
$depositA = $mkDeposit($bookingA, 'pay_fake_dr_a', 1000);
$storeA = new FakeRazorpayStore();
$serviceA = app(RazorpayVerifyService::class);
$fakeA = new FakeRazorpayApi($storeA);

$storeA->failNextFetch = true;
try {
    $serviceA->refundBookingDeposit($bookingA, 900.00, $fakeA);
    $fail('A-attempt1', 'expected the transient fetch failure to throw, it did not');
} catch (\App\Services\RazorpayVerifyException $e) {
    // Expected: refund created at Razorpay, confirmation fetch failed.
}
$results['A-attempt1'] = [
    'pass' => $storeA->count() === 1,
    'razorpay_refunds_after_attempt1' => $storeA->count(),
    'local_refunds_recorded' => count((array) ((json_decode(json_encode($depositA->fresh()->detail), true))['refunds'] ?? [])),
];

try {
    $retryA = $serviceA->refundBookingDeposit($bookingA, 900.00, $fakeA);
} catch (\Throwable $e) {
    $fail('A-retry', 'retry threw instead of returning the existing refund: ' . $e->getMessage());
    $retryA = null;
}
$depositA = $depositA->fresh();
$detailA = json_decode(json_encode($depositA->detail), true);
$results['A-retry'] = [
    'pass' => $storeA->count() === 1 && count($detailA['refunds'] ?? []) === 1
        && abs((float) ($detailA['refunds'][0]['amount'] ?? 0) - 900.00) < 0.01
        && (int) $depositA->status === Status::PAYMENT_SUCCESS,
    'razorpay_refund_count' => $storeA->count(),
    'razorpay_total_paise' => array_sum(array_column($storeA->all(), 'amount')),
    'local_refunds' => $detailA['refunds'] ?? [],
    'deposit_status' => (int) $depositA->status,
    'returned_refund_id' => $retryA['id'] ?? null,
];
echo 'Case A: ' . json_encode($results['A-retry']) . PHP_EOL;

// ---- Case B: full refund (amount null, Rs 100) --------------------------
$bookingB = $mkBooking('B', 100);
$depositB = $mkDeposit($bookingB, 'pay_fake_dr_b', 100);
$storeB = new FakeRazorpayStore();
$serviceB = app(RazorpayVerifyService::class);
$fakeB = new FakeRazorpayApi($storeB);

$storeB->failNextFetch = true;
try {
    $serviceB->refundBookingDeposit($bookingB, null, $fakeB);
} catch (\App\Services\RazorpayVerifyException $e) {
    // Expected transient confirmation failure.
}
try {
    $retryB = $serviceB->refundBookingDeposit($bookingB, null, $fakeB);
} catch (\Throwable $e) {
    $fail('B-retry', 'retry threw instead of returning the existing refund: ' . $e->getMessage());
    $retryB = null;
}
$depositB = $depositB->fresh();
$detailB = json_decode(json_encode($depositB->detail), true);
$results['B-retry'] = [
    'pass' => $storeB->count() === 1 && count($detailB['refunds'] ?? []) === 1
        && (int) $depositB->status === Status::PAYMENT_REFUNDED,
    'razorpay_refund_count' => $storeB->count(),
    'razorpay_total_paise' => array_sum(array_column($storeB->all(), 'amount')),
    'local_refunds' => $detailB['refunds'] ?? [],
    'deposit_status' => (int) $depositB->status,
    'returned_refund_id' => $retryB['id'] ?? null,
];
echo 'Case B: ' . json_encode($results['B-retry']) . PHP_EOL;

// ---- Verdict + cleanup ----------------------------------------------------
$allPass = ($results['A-attempt1']['pass'] ?? false)
    && ($results['A-retry']['pass'] ?? false)
    && ($results['B-retry']['pass'] ?? false);
$results['verdict'] = $allPass ? 'PASS' : 'FAIL';
file_put_contents('/tmp/g3-double-refund-result.json', json_encode($results, JSON_PRETTY_PRINT));
echo 'VERDICT: ' . $results['verdict'] . PHP_EOL;

// Cleanup: fixture bookings, deposits, booked rooms, payment logs.
foreach ([$bookingA, $bookingB] as $b) {
    PaymentLog::where('booking_id', $b->id)->delete();
    Deposit::where('booking_id', $b->id)->delete();
    BookedRoom::where('booking_id', $b->id)->delete();
    $b->delete();
}
if ($guestCreated) {
    $guest->delete();
}
if ($ownerCreated) {
    $owner->delete();
}
echo "cleanup done\n";
