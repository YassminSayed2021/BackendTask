<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; 
use App\Models\Task; 
use App\Http\Requests\TaskRequest;


class TaskController extends Controller
{
        public function index()
{
    $tasks = Task::paginate(5);

    return response()->json($tasks, 200);
}

  public function show($id)
    {
        $task = Task::with('category')->find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        return response()->json($task, 200);
    }

    
    public function store(TaskRequest $request)
    {
        $task = Task::create($request->validated());
$task->refresh();

        return response()->json($task->load('category'), 201);
    }




    public function toggle($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $task->completed = !$task->completed;
        $task->save();

        return response()->json($task->load('category'), 200);
    }
}

