<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        return response()->json(Contract::all());
    }

    public function clientIndex()
    {
        $clientId = auth('api')->id();

        $contracts = Contract::where('doc_client_id', $clientId)
                             ->where('doc_type', 'contract')
                             ->orderBy('doc_created', 'desc')
                             ->get();

        return response()->json($contracts);
    }

    public function show($id)
    {
        $contract = Contract::find($id);
        if (!$contract) return response()->json(['error' => 'Not found'], 404);
        return response()->json($contract);
    }

    public function sign($id)
    {
        $contract = Contract::find($id);
        if (!$contract) return response()->json(['error' => 'Not found'], 404);
        $contract->update([
            'doc_signed_status' => 'signed',
            'doc_signed_date'   => now(),
            'doc_status'        => 'accepted',
        ]);
        return response()->json($contract);
    }

    public function destroy($id)
    {
        Contract::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}