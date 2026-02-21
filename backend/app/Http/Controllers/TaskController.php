<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['user', 'creator']);

        if (!$request->user()->isAdmin() && !$request->user()->isManager()) {
            $query->where('user_id', $request->user()->id);
        }

        $tasks = $query
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->paginate(15);

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,in-progress,completed',
            'priority' => 'in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);

        $task = Task::create([
            ...$request->all(),
            'created_by' => $request->user()->id
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'created',
            'model_type' => 'Task',
            'model_id' => $task->id
        ]);

        return response()->json($task->load(['user', 'creator']), 201);
    }

    public function show(Task $task)
    {
        return response()->json($task->load(['user', 'creator', 'comments.user', 'attachments']));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,in-progress,completed',
            'priority' => 'in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);

        $changes = $task->getChanges();
        $task->update($request->all());

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'updated',
            'model_type' => 'Task',
            'model_id' => $task->id,
            'changes' => $changes
        ]);

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }
}
