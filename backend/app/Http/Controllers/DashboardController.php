<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = Task::query();
        
        if (!$user->isAdmin() && !$user->isManager()) {
            $query->where('user_id', $user->id);
        }

        $recentTasks = (clone $query)
            ->with(['user', 'creator'])
            ->latest()
            ->limit(5)
            ->get();

        $tasksByStatus = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $tasksByPriority = (clone $query)
            ->select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->get();

        $upcomingDeadlines = (clone $query)
            ->where('status', '!=', 'completed')
            ->whereDate('due_date', '>=', now())
            ->whereDate('due_date', '<=', now()->addDays(7))
            ->with(['user'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return response()->json([
            'recent_tasks' => $recentTasks,
            'tasks_by_status' => $tasksByStatus,
            'tasks_by_priority' => $tasksByPriority,
            'upcoming_deadlines' => $upcomingDeadlines,
        ]);
    }
}
