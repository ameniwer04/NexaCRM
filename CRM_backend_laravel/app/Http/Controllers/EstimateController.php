<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstimateController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Estimate::orderByDesc('id')->get());
    }

    public function clientIndex(Request $request)
{
    $clientId = auth()->user()->clientid;

    $estimates = DB::table('estimates')
        ->where('bill_clientid', $clientId)
        ->where('bill_visibility', 1)
        ->select([
            'bill_estimateid as estimate_id',
            'bill_date as estimate_date',
            'bill_expiry_date as estimate_expiry_date',
            'bill_final_amount as estimate_total',
            'bill_status as estimate_status',
            'bill_notes as estimate_notes',
            'bill_subtotal as estimate_subtotal',
            'bill_discount_total as estimate_discount_amount',
            'bill_tax_total as estimate_tax_total',
        ])
        ->orderBy('bill_created', 'desc')
        ->get();

    return response()->json($estimates);
}}