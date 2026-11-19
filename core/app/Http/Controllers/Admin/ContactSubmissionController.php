<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ContactSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Contact Form Submissions';
        $status = $request->status ?? 'all';
        $search = $request->search;

        $query = ContactSubmission::latest();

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
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('subject', 'like', "%$search%")
                  ->orWhere('message', 'like', "%$search%");
            });
        }

        $submissions = $query->paginate(20);

        $counts = [
            'all' => ContactSubmission::count(),
            'unread' => ContactSubmission::unread()->count(),
            'read' => ContactSubmission::read()->count(),
            'replied' => ContactSubmission::replied()->count(),
        ];

        return view('admin.contact_submissions.index', compact('pageTitle', 'submissions', 'counts', 'status', 'search'));
    }

    public function detail($id)
    {
        $submission = ContactSubmission::find($id);
        if (!$submission) {
            $notify[] = ['error', 'Contact submission #' . $id . ' was not found or has already been deleted.'];
            return redirect()->route('admin.contact.submissions.index')->withNotify($notify);
        }
        
        // Auto mark as read if it was unread
        if ($submission->status == 0) {
            $submission->status = 1;
            $submission->save();
        }

        $pageTitle = 'Submission Details: ' . ($submission->subject ?: 'Inquiry #'.$submission->id);
        return view('admin.contact_submissions.detail', compact('pageTitle', 'submission'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required',
            'admin_notes' => 'nullable|string',
        ]);

        $submission = ContactSubmission::findOrFail($id);
        $submission->admin_notes = $request->admin_notes ?: $submission->admin_notes;
        $submission->status = 2; // Replied
        $submission->replied_at = Carbon::now();
        $submission->save();

        // Send email reply to guest
        try {
            $subject = "Re: " . ($submission->subject ?: "Your inquiry at PixelGo");
            $headers = "From: PixelGo Support <hello@pixelgo.live>\r\n";
            $headers .= "Reply-To: hello@pixelgo.live\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

            $emailBody = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
                <div style='background: #0e1224; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                    <h2 style='color: #c9a84c; margin: 0;'>PixelGo Hospitality SaaS</h2>
                </div>
                <div style='padding: 24px; border: 1px solid #eee; border-top: none; border-radius: 0 0 8px 8px;'>
                    <p>Hi {$submission->name},</p>
                    <p>Thank you for contacting PixelGo. Here is the reply to your inquiry:</p>
                    <div style='background: #f8f9fa; border-left: 4px solid #c9a84c; padding: 15px; margin: 20px 0;'>
                        " . nl2br(e($request->reply_message)) . "
                    </div>
                    <p style='color: #666; font-size: 13px; margin-top: 30px;'>
                        <strong>Original Message:</strong><br>
                        <em>\"" . nl2br(e($submission->message)) . "\"</em>
                    </p>
                    <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                    <p style='color: #888; font-size: 12px; margin: 0;'>
                        PixelGo Engineering & Customer Success Team<br>
                        Email: <a href='mailto:hello@pixelgo.live' style='color: #c9a84c;'>hello@pixelgo.live</a> | Web: https://pixelgo.live
                    </p>
                </div>
            </div>";

            @mail($submission->email, $subject, $emailBody, $headers);
        } catch (\Exception $e) {
            // Mail sending failure shouldn't crash the admin action
        }

        $notify[] = ['success', 'Reply sent and submission marked as Replied!'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $submission = ContactSubmission::find($id);
        if (!$submission) {
            $notify[] = ['info', 'This contact submission was already deleted or does not exist.'];
            return redirect()->route('admin.contact.submissions.index')->withNotify($notify);
        }
        $submission->delete();

        $notify[] = ['success', 'Contact submission deleted successfully'];
        return redirect()->route('admin.contact.submissions.index')->withNotify($notify);
    }
}
