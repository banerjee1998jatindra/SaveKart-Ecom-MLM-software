<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function index()
    {
        $data = SupportTicket::with('order')->orderBy('id','desc')->paginate(10);
        return view('admin.support-tickets.index',['tickets'=>$data]);
    }

    public function view($id)
    {
        $data = SupportTicket::find($id);
        return view('admin.support-tickets.view',['ticket'=>$data]);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'ticket_id'   => 'required|exists:support_tickets,id',
            'status'      => 'required|in:open,under_review,approved,rejected,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'remark'      => 'nullable|string|max:1000',
        ]);

        $ticket = SupportTicket::findOrFail($request->ticket_id);

        $ticket->status = $request->status;
        $ticket->assigned_to = $request->assigned_to;

        // Auto timestamps
        if ($request->status === 'approved') {
            $ticket->approved_at = now();
        }

        if ($request->status === 'closed') {
            $ticket->closed_at = now();
        }

        $ticket->save();

        return response()->json([
            'success' => true,
            'message' => 'Ticket updated successfully.'
        ]);
    }
}
