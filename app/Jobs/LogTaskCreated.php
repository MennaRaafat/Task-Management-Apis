<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use App\Models\Task;

class LogTaskCreated implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private Task $task)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::channel('tasks')->info('Task created.', [
            'task_id' => $this->task->id,
            'tenant_id' => $this->task->tenant_id,
            'user_id' => $this->task->user_id,
            'title' => $this->task->title,
        ]);
    }

}
