# Razorpay Route (Marketplace) Multi-Vendor Payment Transformation

This plan covers migrating the current multi-vendor payment system (dependent on varied manual/UPI or isolated gateways per vendor) into a centralized, auto-splitting payment collection mechanism via Razorpay Route. It enables the Super Admin to control payments, collect defined commissions automatically, and smoothly split the remainder to the vendor's linked bank account.

## User Review Required

> [!WARNING]
> This is a major architectural shift that touches checkout flows, ledger tracking, vendor onboarding, and Razorpay API webhooks.
> Razorpay Route API, Transfers API, and Linked Accounts must be enabled from the Super Admin's Razorpay Account via customer support before this can fully function in production.
> Existing manual vendor gateways (`OwnerPaymentGateway`) will be phased out and ignored during end-user checkout.

## Proposed Changes

---

### Phase 1: Database Model Extensions (Ledgers & Entities)
We must expand our schema to securely handle Razorpay Linked Accounts, Commissions, and Transfer tracking.

#### [NEW] database/migrations/xxxx_xx_xx_add_razorpay_route_fields_to_owners_table.php
- **Fields to add**: `razorpay_account_id` (string, nullable), `kyc_status` (string, default: 'pending'), `bank_account_number` (string, nullable), `bank_ifsc` (string, nullable), `pan_number` (string, nullable), `gst_number` (string, nullable), `business_type` (string, default: 'individual').

#### [NEW] database/migrations/xxxx_xx_xx_add_commission_settings_to_general_settings.php
- **Fields to add**: `platform_commission_type` (string, `fixed` or `percentage`, default: `percentage`), `platform_commission_value` (decimal, default: `10.00`).

#### [NEW] app/Models/RazorpayTransfer.php & corresponding migration
- **Table**: `razorpay_transfers`
- **Fields**: `id`, `payment_log_id` (or `booking_id`), `owner_id` (Vendor), `transfer_id` (Razorpay transfer reference), `amount`, `platform_fee_retained`, `status`, `processed_at`.

---

### Phase 2: Super Admin Commission Configuration
Enable the Platform Owner (Super Admin) to define the commission structures in their dashboard.

#### [MODIFY] resources/views/admin/setting/general.blade.php
- Inject a new section for **Platform Commission Settings** containing `platform_commission_type` (Dropdown: Fixed/Percentage) and `platform_commission_value` (Number Input).

#### [MODIFY] app/Http/Controllers/Admin/GeneralSettingController.php
- Extend validation and payload mapping within `generalUpdate` to record `platform_commission_type` and `platform_commission_value`. Enable these variables in `gs()`.

---

### Phase 3: Vendor Onboarding & Razorpay Linked Accounts
Before accepting payments, each Vendor must be onboarded onto the Razorpay nodal platform as a Linked Account.

#### [NEW] app/Http/Controllers/Owner/PaymentSetupController.php (or similar)
- Accepts Vendor KYC variables (PAN, Address, Business Type) and Bank details (Account #, IFSC).
- Submits this data to Razorpay's `POST /v2/accounts` via standard API requests.
- Parses the response and stores the `razorpay_account_id` to the `Owner` model.

#### [NEW] resources/views/owner/settings/payment_setup.blade.php
- A user-friendly form collecting the necessary banking and tax details required for Razorpay KYC tracking. Shows `kyc_status` read-only indicator.

---

### Phase 4: Core Payment Restructuring & Split Logic
Revamping the checkout session to initiate an order with transfers configured gracefully for the vendor.

#### [MODIFY] App/Http/Controllers (Various Gateways / Checkout Flow)
- Reroute all end-customer payments through the Super Admin's Razorpay credentials rather than fetching the Vendor's manual keys.
- Upon initiating an order `POST /v1/orders`, determine the exact payload to include the `transfers` array pointing to `$vendor->razorpay_account_id` and passing the `($total - platform_fee)` amount.
- Ensure the `platform_fee` acts as a retained commission in the Super Admin's nodal account.

---

### Phase 5: Webhook Listeners & Ledger Updates
The system needs to verify transfers successfully reached the vendor rather than relying on assumed success.

#### [MODIFY/NEW] app/Http/Controllers/WebhookController.php
- Listen for Razorpay events:
  - `payment.captured`: Record primary payment success.
  - `transfer.processed`: Mark `RazorpayTransfer` model row status to `processed`, update vendor internal ledgers, and trigger notifications.
  - `transfer.failed`: Alert SuperAdmin and halt vendor ledger reflections.

## Open Questions

> [!IMPORTANT]
> 1. Will Super Admins need the ability to override the "Global Commission Structure" on a per-vendor basis in the initial rollout, or is a global rate acceptable for now?
> 2. Should we immediately forcefully disable/hide current Vendor manual gateways (UPI, Cash, etc.) upon migration, or allow them as an optional fallback?

## Verification Plan

### Automated Tests
- Validate database schema changes mapping.
- Test Razorpay Split creation mapping payload using Mocked Responses.

### Manual Verification
- Super Admin configures a `15%` commission inside `General Settings`.
- Vendor registers and adds Test Bank Details to generate a Linked Account.
- Customer creates a test booking worth `₹1,000`.
- Verify the payload sent to Razorpay dictates a split: `₹150` retained by SuperAdmin, `₹850` transferred to the Vendor's Linked Account id.
- Verify webhooks securely reflect the changes in internal ledgers.
