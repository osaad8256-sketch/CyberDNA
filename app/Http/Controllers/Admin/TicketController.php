<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['user', 'attraction'])->latest()->paginate(20);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,used',
        ]);

        $ticket->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.tickets')->with('success', '✅ تم تحديث حالة التذكرة بنجاح!');
    }
}
