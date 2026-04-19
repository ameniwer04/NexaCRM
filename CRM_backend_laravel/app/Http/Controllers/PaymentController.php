<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(Payment::all());
    }

    public function clientIndex()
    {
        $clientId = auth()->user()->clientid;

        $payments = Payment::where('payment_clientid', $clientId)
            ->with(['invoice:bill_invoiceid,bill_uniqueid,bill_status'])
            ->select([
                'payment_id', 'payment_date', 'payment_amount',
                'payment_gateway', 'payment_transaction_id',
                'payment_invoiceid', 'payment_notes', 'payment_created',
            ])
            ->orderBy('payment_date', 'desc')
            ->get();

        return response()->json(['status' => 'success', 'data' => $payments]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_invoiceid'      => 'required|integer',
            'payment_clientid'       => 'required|integer',
            'payment_amount'         => 'required|numeric|min:0',
            'payment_date'           => 'required|date',
            'payment_gateway'        => 'nullable|string|max:100',
            'payment_transaction_id' => 'nullable|string|max:255',
            'payment_notes'          => 'nullable|string',
            'payment_type'           => 'nullable|string|max:50',
        ]);

        $validated['payment_created'] = now();
        $validated['payment_updated'] = now();
        $validated['payment_creatorid'] = auth()->id();

        $payment = Payment::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment saved successfully',
            'data'    => $payment,
        ], 201);
    }

    public function show($id)
    {
        $payment = Payment::find($id);
        if (!$payment) return response()->json(['error' => 'Not found'], 404);
        return response()->json($payment);
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}