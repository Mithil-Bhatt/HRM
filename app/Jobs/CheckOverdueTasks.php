<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class CheckOverdueTasks  #implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
 public function handle(): void
{
    $overdueTasks = Task::where('status', '!=', 'completed')
        ->whereDate('due_date', '<', Carbon::today())
        ->where('warning_given', 0)
        ->get();

    foreach ($overdueTasks as $task) {

        $user = User::find($task->user_id);

        if ($user && !$user->is_blacklisted) {

            // Increment warning count (direct SQL)
            $user->increment('warning_count');
            $user->refresh();
            // Blacklist after 3 warnings
            if ($user->warning_count >= 3) {
                $user->update(['is_blacklisted' => 1]);
            }

            // ✅ SAFE update (no Eloquent save)
            Task::where('id', $task->id)
                ->update(['warning_given' => 1]);
        }
    }
}

}
