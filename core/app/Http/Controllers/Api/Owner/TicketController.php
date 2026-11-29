<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Traits\SupportTicketManager;

class TicketController extends Controller
{
    use SupportTicketManager;

    public function __construct()
    {
        parent::__construct();
        $this->user = auth()->user();
        $this->apiRequest = true; // API controller: JSON responses, like the guest ticket controller.
        $this->activeTemplate = null;
        $this->redirectLink = 'owner.ticket.view';
        $this->layout = null;
        $this->userType = 'owner';
        $this->column   = 'owner_id';
        $this->hasTemplate  = false;
    }

    public function supportTicket()
    {
        
        $items     = SupportTicket::where('owner_id', auth()->user()->id)->orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['items' => $items]);
    }

    public function openSupportTicket()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }
}
