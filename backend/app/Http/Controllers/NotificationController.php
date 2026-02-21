<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NotificationController extends Controller
{
    public function sendTaskReminders()
    {
        $upcomingTasks = Task::where('status', '!=', 'completed')
            ->whereDate('due_date', '<=', now()->addDays(2))
            ->whereDate('due_date', '>=', now())
            ->with('user')
            ->get();

        foreach ($upcomingTasks as $task) {
            // Send notification logic here
            // Mail::to($task->user->email)->send(new TaskReminderMail($task));
        }

        return response()->json([
            'message' => 'Reminders sent',
            'count' => $upcomingTasks->count()
        ]);
    }

    public function getUserNotifications(Request $request)
    {
        $user = $request->user();
        
        $notifications = [
            'overdue_tasks' => Task::where('user_id', $user->id)
                ->where('status', '!=', 'completed')
                ->whereDate('due_date', '<', now())
                ->count(),
            'upcoming_tasks' => Task::where('user_id', $user->id)
                ->where('status', '!=', 'completed')
                ->whereDate('due_date', '<=', now()->addDays(3))
                ->whereDate('due_date', '>=', now())
                ->count(),
            'pending_tasks' => Task::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
        ];

        return response()->json($notifications);
    }
}
