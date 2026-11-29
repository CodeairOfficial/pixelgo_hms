<?php

namespace Database\Seeders;

use App\Models\Frontend;
use Illuminate\Database\Seeder;

/**
 * Seed the privacy-policy Frontend row (social-login blocker, §5.11).
 *
 * The privacy page route (GET /policy/privacy-policy → SiteController::
 * policyPages) and the footer links already exist, and the policy blade
 * already renders the full DPDP text when no stored `details` exist — but
 * no seeder in the repo ever created the `privacy-policy` Frontend row,
 * so whether the live page (and the /api policies list) renders was
 * database-dependent. Facebook login review and Google OAuth review
 * both need a live, reachable privacy-policy URL.
 *
 * Idempotent: creates the row only when the (data_keys, slug, tempname)
 * triple is missing, and never overwrites an admin-edited row.
 */
class PrivacyPolicySeeder extends Seeder
{
    public function run(): void
    {
        $existing = Frontend::where('data_keys', 'policy_pages.element')
            ->where('slug', 'privacy-policy')
            ->where('tempname', 'basic')
            ->first();

        if ($existing) {
            return;
        }

        // Frontend has no $fillable, so assign attributes explicitly
        // instead of mass-assigning through firstOrCreate().
        // `details` is intentionally left empty: policy.blade.php
        // renders its built-in DPDP body until an admin saves content
        // for this page in the admin panel.
        $page = new Frontend();
        $page->tempname = 'basic';
        $page->data_keys = 'policy_pages.element';
        $page->slug = 'privacy-policy';
        $page->data_values = [
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'details' => null,
        ];
        $page->save();
    }
}
