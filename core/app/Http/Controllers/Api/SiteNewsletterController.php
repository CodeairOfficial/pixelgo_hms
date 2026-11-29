<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteNewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteNewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        if (!gs('newsletter_enabled')) {
            return response()->json([
                'status' => 'error',
                'message' => (string) (gs('newsletter_disabled_message') ?? 'Newsletter is currently disabled'),
            ], 403);
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'source_url' => 'nullable|string|max:2048',
        ]);

        $email = Str::lower(trim($validated['email']));
        $name = isset($validated['name']) ? trim((string) $validated['name']) : null;
        $sourceUrl = isset($validated['source_url']) ? trim((string) $validated['source_url']) : null;

        $subscriber = SiteNewsletterSubscriber::where('email', $email)->first();

        if ($subscriber) {
            $alreadyActive = (bool) $subscriber->is_active;
            $subscriber->name = $name ?: $subscriber->name;
            $subscriber->is_active = true;
            $subscriber->unsubscribed_at = null;
            $subscriber->subscribed_at = now();
            $subscriber->source_url = $sourceUrl ?: $subscriber->source_url;
            $subscriber->ip = $request->ip();
            $subscriber->user_agent = substr((string) $request->userAgent(), 0, 512);
            $subscriber->save();

            return response()->json([
                'status' => 'success',
                'message' => $alreadyActive
                    ? (string) (gs('newsletter_already_message') ?? 'You are already subscribed')
                    : (string) (gs('newsletter_success_message') ?? 'Subscribed successfully'),
            ]);
        }

        SiteNewsletterSubscriber::create([
            'email' => $email,
            'name' => $name ?: null,
            'source_url' => $sourceUrl ?: null,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 512),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => (string) (gs('newsletter_success_message') ?? 'Subscribed successfully'),
        ]);
    }
}
