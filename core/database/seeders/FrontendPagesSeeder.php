<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class FrontendPagesSeeder extends Seeder
{
    /**
     * Seed all frontend platform, solution, marketing, and statutory policy pages
     * into the `pages` table so they appear in Admin -> Frontend -> Manage Pages
     * with full SEO controls.
     */
    public function run()
    {
        $tempname = 'templates.basic.';

        $pages = [
            // Core Platform & Marketing Pages
            [
                'name' => 'About PixelGo',
                'slug' => 'about',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'About PixelGo — Unified Hotel & Restaurant Operating System',
                    'description' => 'Discover how PixelGo empowers hotels, resorts, and restaurants across India with automated bookings, high-speed POS, real-time folios, and GST-ready compliance.',
                    'social_description' => 'PixelGo empowers hotels, resorts, and restaurants across India with automated bookings, high-speed POS, real-time folios, and GST-ready compliance.',
                    'keywords' => ['PixelGo', 'Hospitality OS', 'Hotel PMS', 'Restaurant POS', 'India Hospitality Tech'],
                ],
            ],
            [
                'name' => 'Contact Us',
                'slug' => 'contact',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Contact PixelGo — Enterprise Support & Direct Sales',
                    'description' => 'Get in touch with PixelGo hospitality technology specialists. Book a live property demo, request migration assistance, or connect with our support desk.',
                    'social_description' => 'Get in touch with PixelGo hospitality technology specialists. Book a live property demo, request migration assistance, or connect with our support desk.',
                    'keywords' => ['PixelGo contact', 'hotel software demo', 'hospitality tech support'],
                ],
            ],
            [
                'name' => 'FAQ',
                'slug' => 'faq',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Frequently Asked Questions — PixelGo Hospitality OS',
                    'description' => 'Common questions regarding PixelGo cloud PMS, restaurant POS billing, thermal printer ESC/POS support, data migration, and pricing plans.',
                    'social_description' => 'Common questions regarding PixelGo cloud PMS, restaurant POS billing, thermal printer ESC/POS support, data migration, and pricing plans.',
                    'keywords' => ['PixelGo FAQ', 'hotel PMS questions', 'restaurant POS FAQ'],
                ],
            ],
            [
                'name' => 'Our Mission',
                'slug' => 'mission',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Our Mission — Zero Revenue Leakage in Hospitality',
                    'description' => 'PixelGo was built to eliminate disconnected software, manual register reconciliations, and unaccounted hospitality revenue leakage.',
                    'social_description' => 'PixelGo was built to eliminate disconnected software, manual register reconciliations, and unaccounted hospitality revenue leakage.',
                    'keywords' => ['PixelGo mission', 'hospitality innovation', 'cloud hotel management'],
                ],
            ],
            [
                'name' => 'Partner Program',
                'slug' => 'partner-program',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Partner Program — Become a PixelGo Reseller & Certified Integrator',
                    'description' => 'Join the PixelGo partner ecosystem. Earn recurring SaaS margins, provide local property deployment, and scale hospitality software in your territory.',
                    'social_description' => 'Join the PixelGo partner ecosystem. Earn recurring SaaS margins, provide local property deployment, and scale hospitality software in your territory.',
                    'keywords' => ['PixelGo partner', 'hospitality reseller', 'hotel software franchise'],
                ],
            ],
            [
                'name' => 'Support Center',
                'slug' => 'support-center',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Support Center — Technical Helpdesk & Documentation',
                    'description' => '24/7 dedicated support desk for hotel operators, staff, and hardware technicians. Ticket dispatch, live WhatsApp desk, and setup guides.',
                    'social_description' => '24/7 dedicated support desk for hotel operators, staff, and hardware technicians. Ticket dispatch, live WhatsApp desk, and setup guides.',
                    'keywords' => ['PixelGo support', 'helpdesk', 'hotel technical support'],
                ],
            ],
            [
                'name' => 'Staff & Vendor App',
                'slug' => 'mobile-app',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'PixelGo Mobile App — Hotel & POS Operations on Android / iOS',
                    'description' => 'Equip front desk, room service, and housekeeping with native mobile workflows. Instant digital check-ins, room cleaning status, and roving table ordering.',
                    'social_description' => 'Equip front desk, room service, and housekeeping with native mobile workflows. Instant digital check-ins, room cleaning status, and roving table ordering.',
                    'keywords' => ['hotel staff app', 'waiter POS app', 'housekeeping app', 'hospitality mobile'],
                ],
            ],
            [
                'name' => 'Analytics Dashboard',
                'slug' => 'analytics-dashboard',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Executive Analytics & Live Property Intelligence — PixelGo',
                    'description' => 'Real-time property metrics, ADR, RevPAR, food & beverage sales velocity, cashier shift balance audits, and tax reporting in one central dashboard.',
                    'social_description' => 'Real-time property metrics, ADR, RevPAR, food & beverage sales velocity, cashier shift balance audits, and tax reporting in one central dashboard.',
                    'keywords' => ['hotel analytics', 'RevPAR tracking', 'restaurant POS reports', 'hospitality BI'],
                ],
            ],
            [
                'name' => 'Blog & Tech Notes',
                'slug' => 'blog',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Hospitality Engineering & Industry Insights — PixelGo Blog',
                    'description' => 'Deep dives into hotel operations, POS architecture, revenue management strategies, and food cost containment for modern hoteliers.',
                    'social_description' => 'Deep dives into hotel operations, POS architecture, revenue management strategies, and food cost containment for modern hoteliers.',
                    'keywords' => ['hotel management blog', 'hospitality tech trends', 'restaurant revenue optimization'],
                ],
            ],

            // Solution Pages
            [
                'name' => 'Hotel Management',
                'slug' => 'solutions/hotels',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Hotel Management System (PMS) — Daily, Hourly & Monthly Bookings',
                    'description' => 'Automate room inventory, 45s Aadhaar digital check-in, unified room folio billing, housekeeping rosters, and GST invoicing.',
                    'social_description' => 'Automate room inventory, 45s Aadhaar digital check-in, unified room folio billing, housekeeping rosters, and GST invoicing.',
                    'keywords' => ['hotel management system', 'hotel PMS India', 'channel manager sync', 'room tape chart'],
                ],
            ],
            [
                'name' => 'Restaurant POS',
                'slug' => 'solutions/restaurant',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'High-Speed Restaurant POS & Instant Kitchen Display (KOT)',
                    'description' => 'Sub-second table billing, live KOT dispatch to kitchen printers, recipe inventory deduction, and automated room service folio charging.',
                    'social_description' => 'Sub-second table billing, live KOT dispatch to kitchen printers, recipe inventory deduction, and automated room service folio charging.',
                    'keywords' => ['restaurant POS', 'kitchen display system', 'KOT printer software', 'table management'],
                ],
            ],
            [
                'name' => 'Bar & Lounge',
                'slug' => 'solutions/bar',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Bar, Nightclub & Lounge Operations System — PixelGo',
                    'description' => 'High-volume speed screen, running bar tabs, bottle consumption tracking, state excise compliance, and anti-theft bartender shift closures.',
                    'social_description' => 'High-volume speed screen, running bar tabs, bottle consumption tracking, state excise compliance, and anti-theft bartender shift closures.',
                    'keywords' => ['bar POS', 'nightclub billing software', 'liquor inventory management', 'bar tabs'],
                ],
            ],
            [
                'name' => 'Banquet & Events',
                'slug' => 'solutions/banquet-hall-lawn',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Banquet Hall & Event Lawn Management Software',
                    'description' => 'Digital Banquet Event Orders (BEO), multi-tier milestone payment schedules, catering food cost calculators, and venue calendar locks.',
                    'social_description' => 'Digital Banquet Event Orders (BEO), multi-tier milestone payment schedules, catering food cost calculators, and venue calendar locks.',
                    'keywords' => ['banquet management software', 'wedding lawn booking', 'BEO software', 'event catering billing'],
                ],
            ],
            [
                'name' => 'Luxury Resort',
                'slug' => 'solutions/resort',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Resort, Club & Wellness Property Management — PixelGo',
                    'description' => 'Manage multi-acre luxury properties, villa clusters, spa packages, recreation activities, and all-inclusive room charges in one system.',
                    'social_description' => 'Manage multi-acre luxury properties, villa clusters, spa packages, recreation activities, and all-inclusive room charges in one system.',
                    'keywords' => ['resort management software', 'club management system', 'villa booking software', 'resort POS'],
                ],
            ],

            // Statutory Policy Pages
            [
                'name' => 'Privacy Policy',
                'slug' => 'policy/privacy-policy',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Privacy Policy & Data Protection (DPDP Act 2023) — PixelGo',
                    'description' => 'Comprehensive statutory privacy framework adhering strictly to India\'s Digital Personal Data Protection Act 2023 and Information Technology Act 2000.',
                    'social_description' => 'Comprehensive statutory privacy framework adhering strictly to India\'s Digital Personal Data Protection Act 2023 and Information Technology Act 2000.',
                    'keywords' => ['privacy policy', 'DPDP Act 2023', 'guest data protection', 'PixelGo legal'],
                ],
            ],
            [
                'name' => 'Terms of Service',
                'slug' => 'policy/terms-of-service',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Terms of Service & SaaS Agreement — PixelGo',
                    'description' => 'Statutory terms governing software licensing, 99.9% uptime SLA commitments, data sovereignty, billing terms, and platform usage.',
                    'social_description' => 'Statutory terms governing software licensing, 99.9% uptime SLA commitments, data sovereignty, billing terms, and platform usage.',
                    'keywords' => ['terms of service', 'SaaS SLA', 'subscription terms', 'PixelGo license'],
                ],
            ],
            [
                'name' => 'Refund Policy',
                'slug' => 'policy/refund-and-cancellation-policy',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Refund & Cancellation Policy — PixelGo',
                    'description' => 'Clear terms for subscription cancellations, hardware warranty claims, and pro-rata refund calculations.',
                    'social_description' => 'Clear terms for subscription cancellations, hardware warranty claims, and pro-rata refund calculations.',
                    'keywords' => ['refund policy', 'cancellation terms', 'PixelGo refund'],
                ],
            ],
            [
                'name' => 'Platform Disclaimer',
                'slug' => 'policy/disclaimer',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Platform Disclaimer & Operational Notices — PixelGo',
                    'description' => 'Third-party API dependencies, hardware ESC/POS compatibility notices, and statutory tax calculation disclaimers.',
                    'social_description' => 'Third-party API dependencies, hardware ESC/POS compatibility notices, and statutory tax calculation disclaimers.',
                    'keywords' => ['disclaimer', 'legal notice', 'hardware compatibility'],
                ],
            ],
            [
                'name' => 'Cookie Policy',
                'slug' => 'cookie-policy',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Cookie & Local Storage Policy — PixelGo',
                    'description' => 'Details of authentication session cookies, offline POS local storage caches, and privacy controls.',
                    'social_description' => 'Details of authentication session cookies, offline POS local storage caches, and privacy controls.',
                    'keywords' => ['cookie policy', 'browser storage', 'tracking policy'],
                ],
            ],
            [
                'name' => 'My Data (DPDP Act)',
                'slug' => 'privacy/my-data',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Data Principal Portal (DPDP Act 2023) — PixelGo',
                    'description' => 'Exercise statutory rights under India\'s DPDP Act 2023: access personal data, request summary of processing, update records, or request erasure.',
                    'social_description' => 'Exercise statutory rights under India\'s DPDP Act 2023: access personal data, request summary of processing, update records, or request erasure.',
                    'keywords' => ['data principal rights', 'DPDP Act', 'data erasure request', 'privacy portal'],
                ],
            ],
            [
                'name' => 'Register Business',
                'slug' => 'register-your-business',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Register Your Hotel or Restaurant on PixelGo',
                    'description' => 'Start your 14-day full platform access. Onboard your property, configure room categories, and run front desk and restaurant POS immediately.',
                    'social_description' => 'Start your 14-day full platform access. Onboard your property, configure room categories, and run front desk and restaurant POS immediately.',
                    'keywords' => ['register hotel', 'sign up restaurant POS', 'hotel onboarding'],
                ],
            ],
            [
                'name' => 'Become a Reseller',
                'slug' => 'reseller/register',
                'is_default' => 1,
                'seo_content' => [
                    'social_title' => 'Apply to Become an Authorized PixelGo Partner / Reseller',
                    'description' => 'Apply for certified partnership. High revenue share, white-label client deployment, and prioritized technical account management.',
                    'social_description' => 'Apply for certified partnership. High revenue share, white-label client deployment, and prioritized technical account management.',
                    'keywords' => ['reseller registration', 'hospitality software franchise', 'channel partner application'],
                ],
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(
                [
                    'tempname' => $tempname,
                    'slug' => $p['slug'],
                ],
                [
                    'name' => $p['name'],
                    'is_default' => $p['is_default'],
                    'seo_content' => $p['seo_content'],
                ]
            );
        }
    }
}
