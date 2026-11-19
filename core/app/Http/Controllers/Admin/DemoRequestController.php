<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemoRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DemoRequestController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Demo Requests';
        $status = $request->status ?? 'all';
        $search = $request->search;

        $query = DemoRequest::latest();

        if ($status !== 'all') {
            if ($status === 'unread') {
                $query->unread();
            } elseif ($status === 'read') {
                $query->read();
            } elseif ($status === 'replied') {
                $query->replied();
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('property_name', 'like', "%$search%")
                  ->orWhere('city', 'like', "%$search%")
                  ->orWhere('biggest_pain', 'like', "%$search%");
            });
        }

        $requests = $query->paginate(20);

        $counts = [
            'all' => DemoRequest::count(),
            'unread' => DemoRequest::unread()->count(),
            'read' => DemoRequest::read()->count(),
            'replied' => DemoRequest::replied()->count(),
        ];

        return view('admin.demo_requests.index', compact('pageTitle', 'requests', 'counts', 'status', 'search'));
    }

    public function detail($id)
    {
        $request = DemoRequest::find($id);
        if (!$request) {
            $notify[] = ['error', 'Demo request #' . $id . ' was not found or has already been deleted.'];
            return redirect()->route('admin.demo.requests.index')->withNotify($notify);
        }

        // Auto mark as read if it was unread
        if ($request->status == 0) {
            $request->status = 1;
            $request->save();
        }

        $pageTitle = 'Demo Request: ' . ($request->property_name ?: 'Request #'.$request->id);
        return view('admin.demo_requests.detail', compact('pageTitle', 'request'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required',
            'admin_notes' => 'nullable|string',
        ]);

        $demo = DemoRequest::findOrFail($id);
        $demo->admin_notes = $request->admin_notes ?: $demo->admin_notes;
        $demo->status = 2; // Replied
        $demo->replied_at = Carbon::now();
        $demo->save();

        // NOTE: a demo lead carries a phone number, not an email address, so
        // there is no email to send this reply to. The admin reaches the lead
        // by phone / WhatsApp from the detail page (tel: and wa.me links) and
        // records what was said here. Do NOT invent an email send.
        $notify[] = ['success', 'Follow-up saved and demo request marked as Replied!'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $demo = DemoRequest::find($id);
        if (!$demo) {
            $notify[] = ['info', 'This demo request was already deleted or does not exist.'];
            return redirect()->route('admin.demo.requests.index')->withNotify($notify);
        }
        $demo->delete();

        $notify[] = ['success', 'Demo request deleted successfully'];
        return redirect()->route('admin.demo.requests.index')->withNotify($notify);
    }
}
