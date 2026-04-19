<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ✅ Manqousa — zaadha
    public function index()
    {
        return response()->json(Task::all());
    }

    // ✅ Fix: created_at → task_created
    public function clientIndex()
    {
        $clientId = auth('api')->id();

        $tasks = Task::where('task_clientid', $clientId)
                     ->orderBy('task_created', 'desc')
                     ->get();

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['task_title']       = $request->input('name');
        $data['task_status']      = $request->input('status') === 'completed' ? 3 : ($request->input('status') === 'in_progress' ? 2 : 1);
        $data['task_date_due']    = $request->input('due_date');
        $data['task_description'] = $request->input('assignee');
        $data['task_creatorid']   = auth('api')->user()->id;
        $data['task_position']    = (Task::max('task_position') ?? 0) + 1;
        $task = Task::create($data);
        return response()->json($task, 201);
    }

    public function show($id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['error' => 'Task not found'], 404);
        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['error' => 'Task not found'], 404);
        $task->update($request->all());
        return response()->json($task);
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['error' => 'Task not found'], 404);
        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }
}