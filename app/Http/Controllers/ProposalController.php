<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index()
    {
        return response()->json(Proposal::all());
    }

    public function clientIndex()
    {
        $clientId = auth('api')->id();

        $proposals = Proposal::where('doc_client_id', $clientId)
                             ->where('doc_type', 'proposal')
                             ->orderBy('doc_created', 'desc')
                             ->get();

        return response()->json($proposals);
    }

    public function show($id)
    {
        $proposal = Proposal::find($id);
        if (!$proposal) return response()->json(['error' => 'Not found'], 404);
        return response()->json($proposal);
    }

    public function accept($id)
    {
        $proposal = Proposal::find($id);
        if (!$proposal) return response()->json(['error' => 'Not found'], 404);
        $proposal->update([
            'doc_status'      => 'accepted',
            'doc_signed_date' => now(),
        ]);
        return response()->json($proposal);
    }

    public function decline($id)
    {
        $proposal = Proposal::find($id);
        if (!$proposal) return response()->json(['error' => 'Not found'], 404);
        $proposal->update(['doc_status' => 'declined']);
        return response()->json($proposal);
    }

    public function destroy($id)
    {
        Proposal::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}