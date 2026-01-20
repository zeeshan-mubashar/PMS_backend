<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    // Create Project
    public function storeProject(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'description' => 'nullable|string|max:255',
        ]);

        return response()->json(
            Project::create($validated),
            201
        );
    }

     // Get all projects
     public function getProjects()
     {
        return response()->json(
            Project::with('tasks')->get()
        );
     }

    // Add Task to Project
    public function addTask(Request $request, $projectId)
    {

        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'due_date' => 'nullable|date',
        ]);

        $project = Project::findOrFail($projectId);

        return response()->json(
            $project->tasks()->create($validated),
            201
        );

    }

    // Get Tasks by Project
    public function getTasks($projectId)
    {
        return response()->json(
            Project::findOrFail($projectId)->tasks
        );
    }

    // Toggle Task Status
    public function toggleTaskStatus($taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->status = $task->status === 'pending' ? 'done' : 'pending';
        $task->save();

        return response()->json($task);
    
    }
}
