<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Traits\SupportTicketManager;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    use SupportTicketManager;

    public function __construct()
    {
        parent::__construct();
        $this->userType     = 'user';
        $this->column       = 'user_id';
        $this->user = auth()->user();
        $this->apiRequest = true;
    }

    /**
     * Get all support tickets for the authenticated user
     */
    public function index(Request $request)
    {
        return $this->supportTicket();
    }

    /**
     * Create a new support ticket
     */
    public function create(Request $request)
    {
        return $this->storeSupportTicket($request);
    }

    /**
     * Get a specific ticket details
     */
    public function show($id)
    {
        $user = $this->user ?: auth()->user();
        if (!$user) {
            return responseError('unauthorized', 'User not authenticated');
        }

        $ticket = \App\Models\SupportTicket::where($this->column, $user->id)
            ->where('id', $id)
            ->with('messages', 'messages.attachments')
            ->first();

        if (!$ticket) {
            return responseError('not_found', 'Ticket not found');
        }

        $notify[] = 'Ticket details';
        return responseSuccess('ticket', $notify, [
            'ticket' => $ticket
        ]);
    }

    /**
     * Reply to a support ticket
     */
    public function reply(Request $request, $id)
    {
        $user = $this->user ?: auth()->user();
        if (!$user) {
            return responseError('unauthorized', 'User not authenticated');
        }

        $ticket = \App\Models\SupportTicket::where($this->column, $user->id)
            ->where('id', $id)
            ->first();

        if (!$ticket) {
            return responseError('not_found', 'Ticket not found');
        }

        // Validate first: validation() is what populates $this->files (and
        // enforces the allowed extensions); without it
        // storeSupportAttachments() foreach()d null and 500d on any reply
        // with attachments. Same validation as the trait's replyTicket(),
        // with ticket_reply set so subject/priority are not required.
        $request->merge(['ticket_reply' => 1]);
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $this->validation($request));
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $message = new \App\Models\SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        // Handle attachments
        if ($request->hasFile('attachments')) {
            $this->storeSupportAttachments($message->id);
        }

        $ticket->last_reply = \Carbon\Carbon::now();
        $ticket->status = \App\Constants\Status::TICKET_OPEN;
        $ticket->save();

        $notify[] = 'Reply sent successfully';
        return responseSuccess('reply_sent', $notify, [
            'message' => $message
        ]);
    }

    /**
     * Close a support ticket
     */
    public function close(Request $request, $id)
    {
        $user = $this->user ?: auth()->user();
        if (!$user) {
            return responseError('unauthorized', 'User not authenticated');
        }

        $ticket = \App\Models\SupportTicket::where($this->column, $user->id)
            ->where('id', $id)
            ->first();

        if (!$ticket) {
            return responseError('not_found', 'Ticket not found');
        }

        $ticket->status = \App\Constants\Status::TICKET_CLOSE;
        $ticket->save();

        $notify[] = 'Ticket closed successfully';
        return responseSuccess('ticket_closed', $notify, [
            'ticket' => $ticket
        ]);
    }

    /**
     * Download a ticket attachment
     */
    public function download($id, $attachmentId)
    {
        $user = $this->user ?: auth()->user();
        if (!$user) {
            return responseError('unauthorized', 'User not authenticated');
        }

        $ticket = \App\Models\SupportTicket::where($this->column, $user->id)
            ->where('id', $id)
            ->first();

        if (!$ticket) {
            return responseError('not_found', 'Ticket not found');
        }

        // whereIn, not where: the subquery returns one id per message on
        // the ticket, and '=' on a multi-row subquery 500d (1242) on any
        // ticket with more than one message, i.e. any replied-to ticket.
        $attachment = \App\Models\SupportAttachment::where('id', $attachmentId)
            ->whereIn('support_message_id', function($query) use ($ticket) {
                $query->select('id')
                    ->from('support_messages')
                    ->where('support_ticket_id', $ticket->id);
            })
            ->first();

        if (!$attachment) {
            return responseError('not_found', 'Attachment not found');
        }

        $file = $attachment->attachment;
        $path = getFilePath('ticket') . '/' . $file;
        
        if (!file_exists($path)) {
            return responseError('not_found', 'File not found');
        }

        return response()->download($path, $attachment->name);
    }
}