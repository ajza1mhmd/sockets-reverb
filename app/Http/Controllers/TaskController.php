<?php

namespace App\Http\Controllers;

use App\Events\TaskAdded;
use App\Events\TaskDeleted;
use App\Events\TaskUpdated;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function index()
    {
        return view('tasks.index');
    
    }
    public function all(): JsonResponse
    {
        $tasks = Task::all();
        return response()->json([
            'tasks' => $tasks
        ]);
    }

    public function store(Request $request): Task
    {
        $task = Task::create($request->only('name'));
        Log::info('Task created: ', $task->toArray());
        broadcast(new TaskAdded($task))->toOthers();
        Log::info('Broadcasted TaskAdded event for task ID: ' . $task->id);
        return $task;
    }
    
    public function update(Request $request, Task $task): Task
    {
        $task->update($request->only('name', 'completed'));
        Log::info('Task updated: ', $task->toArray());
        broadcast(new TaskUpdated($task))->toOthers();
        Log::info('Broadcasted TaskUpdated event for task ID: ' . $task->id);
        return $task;
    }

    public function destroy(Task $task): JsonResponse
    {
        $id = $task->id;
        $task->delete();
        broadcast(new TaskDeleted($id))->toOthers();
        return response()->json(['status' => 'Task deleted']);
    }
}