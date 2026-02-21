<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function taskStatistics(Request $request)
    {
        $query = Task::query();

        if (!$request->user()->isAdmin() && !$request->user()->isManager()) {
            $query->where('user_id', $request->user()->id);
        }

        $stats = [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in-progress')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'by_priority' => (clone $query)->select('priority', DB::raw('count(*) as count'))
                ->groupBy('priority')
                ->get(),
            'overdue' => (clone $query)->where('due_date', '<', now())
                ->whereIn('status', ['pending', 'in-progress'])
                ->count()
        ];

        return response()->json($stats);
    }

    public function userProductivity(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $productivity = User::withCount([
            'tasks',
            'tasks as completed_tasks' => fn($q) => $q->where('status', 'completed')
        ])->get();

        return response()->json($productivity);
    }

    public function exportTasks(Request $request)
    {
        $tasks = Task::with(['user', 'creator'])->get();

        return response()->json($tasks);
    }
}
