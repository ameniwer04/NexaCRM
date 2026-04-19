<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\LeadStatus;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    // ─────────────────────────────────────────
    // GET /api/leads
    // ─────────────────────────────────────────
    public function index()
    {
        $leads = Lead::with(['status', 'assignees'])
            ->orderBy('lead_position')
            ->get()
            ->map(fn($lead) => [
                'id'             => $lead->lead_id,
                'name'           => trim($lead->lead_firstname . ' ' . $lead->lead_lastname),
                'email'          => $lead->lead_email,
                'phone'          => $lead->lead_phone,
                'company'        => $lead->lead_company_name,
                'value'          => $lead->lead_value,
                'position'       => $lead->lead_position,
                'source'         => $lead->lead_source,
                'job_position'   => $lead->lead_job_position,
                'description'    => $lead->lead_description,
                'lead_converted' => $lead->lead_converted,
                'created_at'     => $lead->lead_created,
                // ✅ status ka objet — haka ykhdem el frontend
                'status' => $lead->status ? [
                    'id'    => $lead->status->leadstatus_id,
                    'title' => $lead->status->leadstatus_title,
                    'color' => $lead->status->leadstatus_color,
                ] : null,
            ]);

        return response()->json($leads);
    }
    // ─────────────────────────────────────────
    // GET /api/leads/statuses
    // ─────────────────────────────────────────
    public function statuses()
    {
        $statuses = LeadStatus::orderBy('leadstatus_position')->get()->map(fn($s) => [
            'id'    => $s->leadstatus_id,
            'title' => $s->leadstatus_title,
            'color' => $s->leadstatus_color,
        ]);
        return response()->json($statuses);
    }

    // ─────────────────────────────────────────
    // POST /api/leads
    // ─────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'nullable|email',
        'phone'   => 'nullable|string|max:50',
        'company' => 'nullable|string|max:255',
        'value'   => 'nullable|numeric',
        // Na7i el 'exists' tawa bch nthabtou el mochkla mnin
        'status'  => 'nullable|integer',
    ]);

        $nameParts = explode(' ', trim($request->name), 2);

        // Default status = premier status (system_default = yes)
        $defaultStatus = LeadStatus::where('leadstatus_system_default', 'yes')
            ->orderBy('leadstatus_position')
            ->value('leadstatus_id') ?? 1;

        $lead = Lead::create([
            'lead_uniqueid'     => Str::uuid(),
            'lead_firstname'    => $nameParts[0],
            'lead_lastname'     => $nameParts[1] ?? '',
            'lead_email'        => $request->email,
            'lead_phone'        => $request->phone,
            'lead_company_name' => $request->company,
            'lead_value'        => $request->value ?? 0,
            'lead_created'      => now(),
            'lead_updated'      => now(),
            'lead_creatorid'    => Auth::id(),
            'lead_status'       => $request->status ?? $defaultStatus,
            'lead_active_state' => 1,
            'lead_position'     => (Lead::max('lead_position') ?? 0) + 1,
            'lead_source'      => $request->source, // Zid hedha
            'lead_job_title'   => $request->poste,  // Zid hedha (thabbet mel esm fil DB)
            'lead_description' => $request->description, // Zid hedha

        ]);

        // Return avec status loaded
        $lead->load('status', 'assignees');

        return response()->json([
            'id'       => $lead->lead_id,
            'name'     => trim($lead->lead_firstname . ' ' . $lead->lead_lastname),
            'email'    => $lead->lead_email,
            'phone'    => $lead->lead_phone,
            'company'  => $lead->lead_company_name,
            'value'    => $lead->lead_value,
            'position' => $lead->lead_position,
            'status'   => $lead->status ? [
                'id'    => $lead->status->leadstatus_id,
                'title' => $lead->status->leadstatus_title,
                'color' => $lead->status->leadstatus_color,
            ] : null,
        ], 201);
    }

    // ─────────────────────────────────────────
    // GET /api/leads/{id}
    // ─────────────────────────────────────────
    public function show($id)
    {
        $lead = Lead::with(['status'])->findOrFail($id);

        return response()->json([
            'id'          => $lead->lead_id,
            'name'        => $lead->lead_firstname . ' ' . $lead->lead_lastname,
            'email'       => $lead->lead_email,
            'phone'       => $lead->lead_phone,
            'company'     => $lead->lead_company_name,
            'value'       => $lead->lead_value,
            'source'      => $lead->lead_source,
            'description' => $lead->lead_description,
            'created_at'  => $lead->created_at,
            'status'      => $lead->status ? [
                'title' => $lead->status->leadstatus_title,
                'color' => $lead->status->leadstatus_color,
            ] : null,
        ]);
    }

    // ─────────────────────────────────────────
    // PUT /api/leads/{id}
    // ─────────────────────────────────────────
    public function update(Request $request, string $id)
    {
        $lead = Lead::findOrFail($id);

        $updateData = ['lead_updated' => now()];

        // Name
        if ($request->filled('name')) {
            $nameParts = explode(' ', trim($request->name), 2);
            $updateData['lead_firstname'] = $nameParts[0];
            $updateData['lead_lastname']  = $nameParts[1] ?? '';
        }

        // Champs simples
        if ($request->has('email'))    $updateData['lead_email']        = $request->email;
        if ($request->has('phone'))    $updateData['lead_phone']        = $request->phone;
        if ($request->has('company'))  $updateData['lead_company_name'] = $request->company;
        if ($request->has('value'))    $updateData['lead_value']        = $request->value;

        // ✅ Pour Kanban — status + position
        if ($request->has('status'))   $updateData['lead_status']       = $request->status;
        if ($request->has('position')) $updateData['lead_position']     = $request->position;

        if ($request->has('source'))       $updateData['lead_source']       = $request->source;
        if ($request->has('description'))  $updateData['lead_description']  = $request->description;
        if ($request->has('job_position')) $updateData['lead_job_position'] = $request->job_position;
        $lead->update($updateData);
        $lead->load('status', 'assignees');

        return response()->json([
            'id'       => $lead->lead_id,
            'name'     => trim($lead->lead_firstname . ' ' . $lead->lead_lastname),
            'email'    => $lead->lead_email,
            'phone'    => $lead->lead_phone,
            'company'  => $lead->lead_company_name,
            'value'    => $lead->lead_value,
            'position' => $lead->lead_position,
            'status'   => $lead->status ? [
                'id'    => $lead->status->leadstatus_id,
                'title' => $lead->status->leadstatus_title,
                'color' => $lead->status->leadstatus_color,
            ] : null,
            'source'       => $request->source,
            'job_position' => $request->job_position,
            'description'  => $request->description,
        ]);
    }

    // ─────────────────────────────────────────
    // DELETE /api/leads/{id}
    // ─────────────────────────────────────────
    public function destroy(string $id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();

        return response()->json(['status' => 'success', 'message' => 'Lead deleted']);
    }

    //methode convert
    public function convert(string $id)
    {
        $lead = Lead::findOrFail($id);

        if ($lead->lead_converted === 'yes' || $lead->lead_converted == 1) {
        return response()->json(['message' => 'Ce prospect est déjà converti'], 422);
        }

        // Status "Gagné"
        $statusGagne = LeadStatus::where('leadstatus_id', 4)->first()
            ?? LeadStatus::orderBy('leadstatus_position', 'desc')->first();



        // ✅ Fix — tous les champs NOT NULL présents
        $client = \App\Models\Client::create([
            'client_company_name'         => $lead->lead_company_name ?: ($lead->lead_firstname . ' ' . $lead->lead_lastname),
            'client_creatorid'            => Auth::id(),          // ✅ NOT NULL
            'client_created_from_leadid'  => $lead->lead_id,      // ✅ NOT NULL
            'client_phone'                => $lead->lead_phone,
            'client_description'          => $lead->lead_description,
            'client_status'               => 'active',
            'client_created'              => now(),
            'client_updated'              => now(),
            // Import fields — pour garder nom/prénom
            'client_import_first_name'    => $lead->lead_firstname,
            'client_import_last_name'     => $lead->lead_lastname,
            'client_import_email'         => $lead->lead_email,
            'client_import_job_title'     => $lead->lead_job_position,
        ]);

        $password = \Illuminate\Support\Str::random(10);

        $user = \App\Models\User::create([
            'unique_id'  => \Illuminate\Support\Str::uuid(),
            'first_name' => $lead->lead_firstname,
            'last_name'  => $lead->lead_lastname,
            'email'      => $lead->lead_email,
            'password'   => bcrypt($password),
            'type'       => 'client',
            'clientid'   => $client->client_id,
            'creatorid'  => Auth::id(),
            'status'     => 'active',
            'created'    => now(),
            'updated'    => now(),
        ]);

        \Mail::to($lead->lead_email)->send(
            new \App\Mail\ClientWelcomeMail($client, $user, $password)
        );

        $lead->update([
            'lead_converted'           => 1,
            'lead_converted_date'      => now(),
            'lead_converted_clientid'  => $client->client_id,
            'lead_converted_by_userid' => Auth::id(),
            'lead_status'              => $statusGagne?->leadstatus_id ?? $lead->lead_status,
            'lead_updated'             => now(),
        ]);

        $lead->load('status');

        return response()->json([
            'message'   => 'Prospect converti en client avec succès',
            'client_id' => $client->client_id,
            'lead'      => [
                'id'             => $lead->lead_id,
                'lead_converted' => $lead->lead_converted,
                'status'         => $lead->status ? [
                    'id'    => $lead->status->leadstatus_id,
                    'title' => $lead->status->leadstatus_title,
                    'color' => $lead->status->leadstatus_color,
                ] : null,
            ]
        ]);
    }}
