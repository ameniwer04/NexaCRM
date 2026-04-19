<?php
namespace App\Http\Controllers;
use App\Models\Ticket;
use Illuminate\Http\Request;
class TicketController extends Controller
{
    public function index()
    {
        return response()->json(Ticket::all());
    }
  public function store(Request $request)
{
    $ticket = Ticket::create([
        'ticket_creatorid'   => auth('api')->id(),
        'ticket_subject'     => $request->input('ticket_subject'),
        'ticket_status'      => $request->input('ticket_status') === 'closed' ? 2 : 1,
        'ticket_clientid'    => (int) $request->input('ticket_clientid', 1),
        'ticket_categoryid'  => 1,
        'ticket_priority'    => 'normal',
        'ticket_source'      => 'web',
        'ticket_active_state'=> 'active',
        'ticket_user_type'    => 'user',
        'ticket_created'     => now(),
    ]);
    return response()->json($ticket, 201);
}

public function update(Request $request, $id)
{
    $ticket = Ticket::findOrFail($id);
    $data = [];
    if ($request->has('ticket_subject')) $data['ticket_subject'] = $request->ticket_subject;
    if ($request->has('ticket_status')) $data['ticket_status'] = $request->ticket_status === 'closed' ? 2 : 1;
    if ($request->has('ticket_clientid')) $data['ticket_clientid'] = (int) $request->ticket_clientid;
    $ticket->update($data);
    return response()->json($ticket);
}
    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
        return response()->json($ticket);
    }
   
    public function myTickets()
{
    $tickets = \App\Models\Ticket::orderByDesc('ticket_id')
        ->get()
        ->map(function ($ticket) {
            $user = \App\Models\User::find($ticket->ticket_creatorid);
            $ticket->creator_name = $user 
                ? $user->first_name . ' ' . $user->last_name 
                : '—';
            return $ticket;
        });

    return response()->json($tickets);
}
    public function destroy($id)
    {
        Ticket::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
