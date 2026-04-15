<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::orderByDesc('lead_id')->get();

        return response()->json($leads);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
        ]);

        $nameParts = explode(' ', $request->name, 2);

        $lead = Lead::create([
            'lead_uniqueid'      => Str::uuid(),
            'lead_firstname'     => $nameParts[0],
            'lead_lastname'      => $nameParts[1] ?? '',
            'lead_email'         => $request->email,
            'lead_phone'         => $request->phone,
            'lead_company_name'  => $request->company,
            'lead_created'       => now(),
            'lead_updated'       => now(),
            'lead_creatorid'     => Auth::id(),
            'lead_status'        => 1,
            'lead_active_state'  => 1,
            'lead_position'      => (Lead::max('lead_position') ?? 0) + 1,
        ]);

        return response()->json($lead, 201);
    }

    public function show(string $id)
    {
        $lead = Lead::findOrFail($id);

        return response()->json($lead);
    }

    public function update(Request $request, string $id)
    {
        $lead = Lead::findOrFail($id);

        $nameParts = explode(' ', $request->name, 2);

        $lead->update([
            'lead_firstname'    => $nameParts[0] ?? $lead->lead_firstname,
            'lead_lastname'     => $nameParts[1] ?? $lead->lead_lastname,
            'lead_email'        => $request->email    ?? $lead->lead_email,
            'lead_phone'        => $request->phone    ?? $lead->lead_phone,
            'lead_company_name' => $request->company  ?? $lead->lead_company_name,
            'lead_updated'      => now(),
        ]);

        return response()->json($lead);
    }

    public function destroy(string $id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();

        return response()->json(['status' => 'success', 'message' => 'Lead deleted']);
    }
}
