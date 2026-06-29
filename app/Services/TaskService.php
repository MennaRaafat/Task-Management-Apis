<?php

namespace App\Services;

use App\Jobs\LogTaskCreated;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function __construct(private TaskRepositoryInterface $repository) {}

    public function list(array $filters) : LengthAwarePaginator
    {
        $key = $this->cacheKey($filters);

        return Cache::tags(['tasks'])->remember(
            $key,
            now()->addMinutes(5),
            fn () => $this->repository->paginate($filters)
        );
    }

    public function create(array $data): Task
    {
        $task = DB::transaction(function () use ($data) {

            $data['tenant_id'] = auth()->user()->tenant_id;
            $data['user_id'] = auth()->id();

            return $this->repository->create($data);
        });

        Cache::tags(['tasks'])->flush();

        LogTaskCreated::dispatch($task)->afterCommit();

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $task = $this->repository->update($task, $data);

        Cache::tags(['tasks'])->flush();

        return $task;
    }

    public function delete(Task $task): bool
    {
        Cache::tags(['tasks'])->flush();

        return $this->repository->delete($task);
    }

    private function cacheKey(array $filters): string
    {
        return sprintf(
            "user:%d:%s",
            auth()->id(),
            md5(json_encode($filters))
        );
    }
}