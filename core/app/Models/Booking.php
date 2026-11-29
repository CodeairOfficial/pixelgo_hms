<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\ApiQuery;
use App\Traits\CurrentOwner;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Booking extends Model
{
    use CurrentOwner, ApiQuery;

    protected $fillable = [
        'booking_type', 'duration_hours', 'duration_days', 'duration_months',
        'grace_period_minutes', 'late_checkout_type', 'waived_off_amount', 'loyalty_notes',
        'cgst_amount', 'sgst_amount', 'igst_amount', 'customer_gstin', 'place_of_supply', 'gst_invoice_number',
        'hold_token', 'price_breakup', 'cancellation_policy_snapshot', 'outlet_id',
        'franchise_agreement_id', 'payment_settlement_snapshot',
        'reservation_notes', 'source_channel', 'ota_balance_cleared_at'
    ];

    protected $casts = [
        'contact_info' => 'object',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'price_breakup' => 'array',
        'cancellation_policy_snapshot' => 'array',
        'payment_settlement_snapshot' => 'array',
    ];

    protected $appends = ['total_amount', 'due_amount', 'tax_percent'];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bookingRequest()
    {
        return $this->hasOne(BookingRequest::class);
    }

    public function approvedBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'approve_booking_request');
    }

    public function bookedBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'book_room');
    }

    public function checkedOutBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'checked_out');
    }

    public function canceledBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'cancel_booking');
    }

    public function lateCheckoutHistory()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'late_checkout');
    }

    public function waiverAppliedHistory()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'waiver_applied');
    }

    public function actionHistory()
    {
        return $this->hasMany(BookingActionHistory::class);
    }

    public function bookedRooms()
    {
        return $this->hasMany(BookedRoom::class, 'booking_id');
    }

    public function activeBookedRooms()
    {
        return $this->hasMany(BookedRoom::class, 'booking_id')->where('status', Status::ROOM_ACTIVE);
    }

    /**
     * C8: room numbers for every booking notification / confirmation.
     * Returns e.g. "101, 102" from the active booked rooms, or '' when
     * no room is assigned yet. Notification text must call this so a
     * guest or owner never gets a booking message without a room number.
     */
    public function roomNumbersText(): string
    {
        $rooms = $this->activeBookedRooms()->with('room:id,room_number')->get();
        $numbers = $rooms->map(fn ($br) => $br->room?->room_number)->filter()->unique()->values();

        return $numbers->implode(', ');
    }

    /** C8: one line the front desk can show above everything else. */
    public function reservationNotesText(): string
    {
        return (string) ($this->reservation_notes ?? '');
    }

    public function restaurantOrders()
    {
        return $this->hasMany(\App\Models\Restaurant\RestaurantOrder::class, 'booking_id');
    }

    public function barOrders()
    {
        return $this->hasMany(\App\Models\BarOrder::class, 'booking_id');
    }

    public function eventBookings()
    {
        return $this->hasMany(\App\Models\EventBooking::class, 'booking_id');
    }

    public function resortBookings()
    {
        return $this->hasMany(\App\Models\ResortBooking::class, 'booking_id');
    }

    public function usedExtraService()
    {
        return $this->hasMany(UsedExtraService::class);
    }

    public function payments()
    {
        return $this->hasMany(PaymentLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', Status::BOOKING_ACTIVE);
    }

    public function scopeCheckedOut($query)
    {
        return $query->where('status', Status::BOOKING_CHECKOUT);
    }

    public function scopeDelayedCheckout($query)
    {
        $query->active()->where(function ($booking) {
            $booking->where(function ($booking) {
                $booking->whereDate('check_out', '<', now());
            })->orWhere(function ($booking) {
                $booking->whereDate('check_out', '=', now())
                    ->where(function ($booking) {
                        if (date('H:i:s') > @hotelSetting()->checkout_time) {
                            return $booking;
                        } else {
                            return $booking->where('id', '0');
                        }
                    });
            });
        });
    }

    public function scopeCanceled($query)
    {
        return $query->where('status', Status::BOOKING_CANCELED);
    }

    public function scopeTodayCheckIn($query)
    {
        return $query->whereDate('check_in', now());
    }

    public function scopeTodayCheckout($query)
    {
        return $query->whereDate('check_out', now());
    }

    public function scopeRefundable($query)
    {
        return $query->canceled()->whereRaw('(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - paid_amount) < 0');
    }

    public function scopeKeyGiven($query)
    {
        return $query->where('key_status', Status::KEY_GIVEN);
    }

    public function scopeKeyNotGiven($query)
    {
        return $query->where('key_status', Status::KEY_NOT_GIVEN);
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            function () {
                $now = now();

                // Group 10 (W33): a pending (unpaid) web booking is
                // neither Running nor Upcoming nor Checked Out. Show
                // it honestly so the guest dashboard never implies a
                // room is held before payment.
                if ($this->status == Status::BOOKING_PENDING) {
                    $class = "badge--warning";
                    $text = 'Pending Payment';
                } elseif ($this->check_in_time) {
                    $checkInDateTime = Carbon::parse($this->check_in . ' ' . $this->check_in_time);
                    $checkOutDateTime = Carbon::parse($this->check_out . ' ' . $this->check_out_time);
                    if ($now->between($checkInDateTime, $checkOutDateTime)) {
                        if ($this->key_status == Status::ENABLE) {
                            $class = "badge--info";
                            $text = 'Checked In';
                        } else {
                            $class = "badge--success";
                            $text = 'Running';
                        }
                    } elseif ($now < $checkInDateTime) {
                        $class = "badge--warning";
                        $text = 'Upcoming';
                    } elseif ($this->status == Status::BOOKING_CANCELED) {
                        $class = "badge--danger";
                        $text = 'Canceled';
                    } else {
                        $class = "badge--dark";
                        $text = 'Checked Out';
                    }
                } else {
                    if ($now->between(Carbon::parse($this->check_in), Carbon::parse($this->check_out))) {
                        if ($this->key_status == Status::ENABLE) {
                            $class = "badge--info";
                            $text = 'Checked In';
                        } else {
                            $class = "badge--success";
                            $text = 'Running';
                        }
                    } elseif ($now < Carbon::parse($this->check_in)) {
                        $class = "badge--warning";
                        $text = 'Upcoming';
                    } elseif ($this->status == Status::BOOKING_CANCELED) {
                        $class = "badge--danger";
                        $text = 'Canceled';
                    } else {
                        $class = "badge--dark";
                        $text = 'Checked Out';
                    }
                }

                $html = "<small class='badge $class'>" . trans($text) . "</small>";
                return $html;
            }
        );
    }

    public function totalAmount(): Attribute
    {
        return new Attribute(
            function () {
                $baseAmount = $this->booking_daily_price + $this->tax_charge + $this->service_cost + $this->extra_charge + $this->cancellation_fee - $this->extra_charge_subtracted - $this->total_discount;
                
                $restaurantCharge = $this->relationLoaded('restaurantOrders') 
                    ? $this->restaurantOrders->where('charge_to_room', 1)->sum(function($q) { return $q->grand_total - $q->paid_amount; })
                    : $this->restaurantOrders()->where('charge_to_room', 1)->sum(\DB::raw('grand_total - paid_amount'));

                $barCharge = $this->relationLoaded('barOrders') 
                    ? $this->barOrders->where('charge_to_room', 1)->sum(function($q) { return $q->total_amount - $q->paid_amount; })
                    : $this->barOrders()->where('charge_to_room', 1)->sum(\DB::raw('total_amount - paid_amount'));

                $eventCharge = $this->relationLoaded('eventBookings') 
                    ? $this->eventBookings->where('charge_to_room', 1)->sum(function($q) { return $q->total_amount - $q->paid_amount; })
                    : $this->eventBookings()->where('charge_to_room', 1)->sum(\DB::raw('total_amount - paid_amount'));

                $resortCharge = $this->relationLoaded('resortBookings') 
                    ? $this->resortBookings->where('charge_to_room', 1)->sum(function($q) { return $q->total_amount - $q->paid_amount; })
                    : $this->resortBookings()->where('charge_to_room', 1)->sum(\DB::raw('total_amount - paid_amount'));

                return getAmount($baseAmount + $restaurantCharge + $barCharge + $eventCharge + $resortCharge);
            }
        );
    }

    public function dueAmount(): Attribute
    {
        return new Attribute(
            function () {
                return getAmount($this->total_amount - $this->paid_amount - $this->waived_off_amount);
            }
        );
    }

    public function taxPercent(): Attribute
    {
        return new Attribute(
            function () {
                if ($this->tax_charge == 0) {
                    return 0;
                }
                return $this->tax_charge * 100 / ($this->booking_daily_price - $this->total_discount);
            }
        );
    }

    public function isDelayed()
    {
        $now = now();
        $checkOutDateTime = Carbon::parse($this->check_out . ' ' . $this->check_out_time);

        if ($this->check_in_time) {
            if ($this->status == Status::BOOKING_ACTIVE && $now > $checkOutDateTime) {
                return 1;
            }
        } else {
            // hotelSetting() returns null when the owner has no hotel_settings row;
            // fall back to the standard 11:00 checkout time instead of throwing.
            $checkOutDate = Carbon::parse($this->check_out . ' ' . (hotelSetting()?->checkout_time ?: '11:00:00'));
            if ($this->status == Status::BOOKING_ACTIVE && $now > $checkOutDate) {
                return 1;
            }
        }

        return 0;
    }

    public function extraCharge()
    {
        return getAmount($this->extra_charge - $this->extra_charge_subtracted);
    }

    public function taxPercentage()
    {
        if ($this->tax_charge == 0) {
            return 0;
        }
        return $this->tax_charge * 100 / ($this->booking_daily_price - $this->total_discount);
    }

    public function createActionHistory($remark, $details = null)
    {
        $bookingActionHistory              = new BookingActionHistory();
        $bookingActionHistory->booking_id  = $this->id;
        $bookingActionHistory->remark      = $remark;
        $bookingActionHistory->details     = $details;
        $bookingActionHistory->owner_id    = getOwnerParentId();
        // Group 3: the guest cancel path has no owner session, so
        // authOwner() is null there. Record 0 (same as createPaymentLog's
        // guest convention) instead of fataling after the cancel landed.
        $bookingActionHistory->action_by   = authOwner()?->id ?? 0;
        $bookingActionHistory->save();
    }

    public function createPaymentLog($amount, $type, $paymentSystem = null, $isUser = false, $ownerId = 0)
    {
        $paymentLog              = new PaymentLog();
        $paymentLog->booking_id  = $this->id;
        $paymentLog->amount      = $amount;
        $paymentLog->type        = $type;
        $paymentLog->payment_system = $paymentSystem ?? 'Cash Payment';
        $paymentLog->owner_id    = $ownerId ?? getOwnerParentId();
        $paymentLog->action_by   = $isUser ? 0 : authOwner()->id;
        $paymentLog->save();

        return $paymentLog;
    }

    public function stayingDays()
    {
        $start = Carbon::parse($this->check_in);
        $end   = Carbon::parse($this->check_out);
        return $start->diffInDays($end) ? $start->diffInDays($end) : 1;
    }

    public function stayingHours()
    {
        $start = Carbon::parse($this->check_in . ' ' . $this->check_in_time);
        $end   = Carbon::parse($this->check_out . ' ' . $this->check_out_time);

        return $start->diffInHours($end);
    }

    public function isHourlyBooking()
    {
        return $this->booking_type === 'hourly';
    }

    public function isDailyBooking()
    {
        return $this->booking_type === 'daily';
    }

    public function isMonthlyBooking()
    {
        return $this->booking_type === 'monthly';
    }

    public function getDurationAttribute()
    {
        if ($this->isHourlyBooking()) {
            return $this->duration_hours . ' Hours';
        }
        
        if ($this->isMonthlyBooking()) {
            return $this->duration_months . ' Months';
        }
        
        return $this->duration_days . ' Days';
    }

    public function scopeHourly($query)
    {
        return $query->where('booking_type', 'hourly');
    }

    public function scopeDaily($query)
    {
        return $query->where('booking_type', 'daily');
    }

    public function scopeMonthly($query)
    {
        return $query->where('booking_type', 'monthly');
    }

    public function getBookingTypeDisplayAttribute()
    {
        return ucfirst($this->booking_type);
    }

    public function getRateTypeAttribute()
    {
        switch ($this->booking_type) {
            case 'hourly':
                return 'per hour';
            case 'monthly':
                return 'per month';
            default:
                return 'per day';
        }
    }

    public function getGracePeriodMinutes()
    {
        return $this->grace_period_minutes ?? hotelSetting()->default_grace_period_minutes ?? 15;
    }

    public function isWithinGracePeriod()
    {
        if ($this->status != Status::BOOKING_ACTIVE) {
            return false;
        }

        $now = now();
        $checkOutDateTime = Carbon::parse($this->check_out . ' ' . $this->check_out_time);
        $gracePeriodEnd = $checkOutDateTime->addMinutes($this->getGracePeriodMinutes());

        return $now <= $gracePeriodEnd;
    }

    public function getLateCheckoutMinutes()
    {
        if ($this->status != Status::BOOKING_ACTIVE) {
            return 0;
        }

        $now = now();
        $checkOutDateTime = Carbon::parse($this->check_out . ' ' . $this->check_out_time);
        $gracePeriodEnd = $checkOutDateTime->addMinutes($this->getGracePeriodMinutes());

        if ($now <= $gracePeriodEnd) {
            return 0;
        }

        return $gracePeriodEnd->diffInMinutes($now);
    }

    public function calculateLateCheckoutCharge()
    {
        $lateMinutes = $this->getLateCheckoutMinutes();
        
        if ($lateMinutes <= 0) {
            return 0;
        }

        $lateHours = ceil($lateMinutes / 60);
        $hourlyLimit = hotelSetting()->late_checkout_hourly_limit ?? 4;
        
        // Get room rate based on booking type
        $roomRate = $this->booking_daily_price / max(1, $this->stayingDays());
        
        if ($lateHours <= $hourlyLimit) {
            // Apply hourly charges
            $hourlyRate = $roomRate / 24; // Assuming 24-hour day
            return $hourlyRate * $lateHours;
        } else {
            // Apply daily charge
            return $roomRate;
        }
    }

    public function applyWaiver($amount, $details = null)
    {
        $this->waived_off_amount = $amount;
        $this->save();
        
        $this->createActionHistory('waiver_applied', $details ?? "Waiver of " . showAmount($amount) . " applied");
    }

    public function getNetAmountAfterWaiver()
    {
        return max(0, $this->total_amount - $this->waived_off_amount);
    }

}
