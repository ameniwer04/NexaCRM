<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // ✅ Manqousa — zaadha
    public function index()
    {
        return response()->json(Project::all());
    }

    public function clientIndex()
    {
        $clientId = auth('api')->id();

        $projects = Project::where('project_clientid', $clientId)
                           ->orderBy('project_created', 'desc')
                           ->get();

        return response()->json($projects);
    }

    public function store(Request $request)
    {
        $project = Project::create([
            'project_title'                                    => $request->project_name,
            'project_type'                                     => 'project',
            'project_creatorid'                                => auth('api')->id(),
            'project_categoryid'                               => 1,
            'project_status'                                   => $request->project_status ?? 'active',
            'project_active_state'                             => 'active',
            'project_progress'                                 => 0,
            'project_billing_rate'                             => 0,
            'project_billing_type'                             => 'hourly',
            'project_billing_estimated_hours'                  => 0,
            'project_billing_costs_estimate'                   => 0,
            'project_progress_manually'                        => 'no',
            'project_visibility'                               => 'visible',
            'clientperm_tasks_view'                            => 'yes',
            'clientperm_tasks_collaborate'                     => 'yes',
            'clientperm_tasks_create'                          => 'yes',
            'clientperm_timesheets_view'                       => 'yes',
            'clientperm_expenses_view'                         => 'no',
            'assignedperm_milestone_manage'                    => 'yes',
            'project_description'                              => $request->project_description,
            'project_date_due'                                 => $request->input('project_date_due') ?: null,
        ]);

        return response()->json($project, 201);
    }

    public function show($id)
    {
        $project = Project::find($id);
        if (!$project) return response()->json(['error' => 'Not found'], 404);
        return response()->json($project);
    }

    public function update(Request $request, $id)
    {
        $project = Project::find($id);
        if (!$project) return response()->json(['error' => 'Not found'], 404);
        $project->update($request->all());
        return response()->json($project);
    }

    public function destroy($id)
    {
        $project = Project::find($id);
        if (!$project) return response()->json(['error' => 'Not found'], 404);
        $project->delete();
        return response()->json(['message' => 'Deleted']);
    }
}