<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteNewsletterSubscriber;
use Illuminate\Http\Request;

class SiteNewsletterSubscriberController extends Controller
{
    public function index()
    {
        $pageTitle = 'Newsletter Subscribers';
        $items = SiteNewsletterSubscriber::orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.newsletter.subscribers', compact('pageTitle', 'items'));
    }

    public function toggle($id)
    {
        $subscriber = SiteNewsletterSubscriber::findOrFail($id);
        $subscriber->is_active = !$subscriber->is_active;
        $subscriber->unsubscribed_at = $subscriber->is_active ? null : now();
        $subscriber->save();

        $notify[] = ['success', 'Subscriber status updated'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $subscriber = SiteNewsletterSubscriber::findOrFail($id);
        $subscriber->delete();

        $notify[] = ['success', 'Subscriber deleted'];
        return back()->withNotify($notify);
    }

    public function export(Request $request)
    {
        $query = SiteNewsletterSubscriber::query()->orderBy('id', 'desc');
        if ($request->filled('active')) {
            $query->where('is_active', (bool) $request->boolean('active'));
        }

        $fileName = 'newsletter_subscribers_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'email', 'name', 'is_active', 'subscribed_at', 'unsubscribed_at', 'source_url', 'ip', 'user_agent', 'created_at']);
            $query->chunk(1000, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        $row->id,
                        $row->email,
                        $row->name,
                        $row->is_active ? 1 : 0,
                        optional($row->subscribed_at)->toDateTimeString(),
                        optional($row->unsubscribed_at)->toDateTimeString(),
                        $row->source_url,
                        $row->ip,
                        $row->user_agent,
                        optional($row->created_at)->toDateTimeString(),
                    ]);
                }
            });
            fclose($out);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

