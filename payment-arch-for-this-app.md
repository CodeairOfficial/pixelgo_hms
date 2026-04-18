🏗️ SaaS Multi-Vendor Payment Transformation (Razorpay Route आधारित Architecture)

---

🎯 Objective

Existing SaaS apps (multiple) currently using:

- ❌ UPI Intent (temporary workaround)
- ❌ Direct vendor payment dependency

Target:

- ✅ Centralized payment collection (your Razorpay)
- ✅ Automatic vendor payouts (after commission)
- ✅ Fully compliant marketplace architecture

---

🧠 Core Architecture Shift

BEFORE (Current System)

Customer → Vendor UPI / Direct Payment → Vendor receives

Problems:

- No control
- No commission automation
- No tracking
- Poor UX

---

AFTER (New System - Recommended)

Customer → Your Razorpay Account → Split → Vendor Account

You become:
👉 Platform (Aggregator SaaS)
NOT money handler (important legally)

---

⚙️ System Architecture

Roles

1. Super Admin (You)

- Platform owner
- Controls commission
- Controls settlements
- Views all transactions

---

2. Vendor (Business / Landlord / Service Provider)

- Receives payments
- No need for own gateway
- Has linked Razorpay account

---

3. End User (Customer / Tenant)

- Makes payment
- Uses standard Razorpay checkout

---

🔍 Existing System Audit Checklist (IMPORTANT)

Before migration, Antigravity AI should scan:

Payment Layer

- [ ] UPI Intent flows
- [ ] Direct QR-based payments
- [ ] Manual payment marking logic
- [ ] Any webhook listeners (Razorpay existing)
- [ ] Order creation logic

---

Database

- [ ] Payments table structure
- [ ] Vendor mapping in payments
- [ ] Commission logic (if any)
- [ ] Settlement tracking मौजूद है या नहीं

---

Vendor Model

- [ ] Bank details stored?
- [ ] KYC collected?
- [ ] GST/PAN fields?

---

Code Cleanup निर्देश

Remove:

- ❌ UPI intent triggers
- ❌ Static QR codes
- ❌ Manual "mark as paid"
- ❌ Vendor-side payment dependency

Keep:

- ✅ Razorpay order creation
- ✅ Webhooks
- ✅ Payment status tracking

---

🏗️ New Data Model (Must Implement)

Vendors Table

id
name
phone
email
razorpay_account_id
kyc_status
bank_account
ifsc
pan
gst (optional)
status

---

Payments Table

id
order_id
vendor_id
customer_id
amount
platform_fee
vendor_amount
status
payment_id
created_at

---

Settlements / Transfers Table

id
payment_id
vendor_id
transfer_id
amount
status
processed_at

---

🔗 Razorpay Route Integration

Step 1 — Enable Razorpay Route

- Contact Razorpay support
- Enable:
  - Route / Marketplace
  - Linked Accounts
  - Transfers API

---

Step 2 — Vendor Onboarding Flow

Vendor Profile MUST Collect:

- [ ] Full Name
- [ ] Email
- [ ] Phone
- [ ] PAN Card
- [ ] Bank Account Number
- [ ] IFSC Code
- [ ] Business Type (Individual / Company)
- [ ] Address

---

Step 3 — Create Linked Account (API)

POST /v2/accounts

Store:

razorpay_account_id

---

Step 4 — Payment Flow Implementation

Order Creation

POST /v1/orders

Include metadata:

vendor_id
platform_fee

---

Step 5 — Add Transfer Split

At payment time:

transfers: [
  {
    account: vendor_account_id,
    amount: vendor_amount
  }
]

---

Step 6 — Webhook Handling

Listen for:

- payment.captured
- transfer.processed
- transfer.failed

---

Step 7 — Ledger Update Logic

IF payment success:
  → mark payment paid
  → update vendor balance
  → trigger notification

---

🔄 Complete Flow (End-to-End)

🧾 Payment Flow

1. Customer clicks PAY
2. Backend creates Razorpay Order
3. Attach vendor split
4. Razorpay Checkout opens
5. Payment success
6. Razorpay splits money
7. Vendor receives settlement (T+1/T+2)
8. System updates ledger

---

🧠 Commission Engine

Support:

- [ ] Flat fee
- [ ] Percentage fee
- [ ] Tier-based pricing
- [ ] Vendor-specific pricing

---

🔔 Notifications सिस्टम

- Payment success → Vendor + Customer
- Settlement success → Vendor
- Payment failed → Customer retry

---

⚠️ Edge Cases

Refund

- Reverse transfer proportionally

---

Failed Vendor KYC

- Block payouts
- Alert vendor

---

Partial Payments

- Support ledger-based adjustments

---

🚀 Antigravity AI Implementatio