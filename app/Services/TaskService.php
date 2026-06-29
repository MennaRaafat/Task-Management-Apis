<?php

namespace App\Services;

use App\Jobs\LogTaskCreated;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\TaskResource;

class TaskService
{
    public function __construct(private TaskRepositoryInterface $repository) {}

    public function list(array $filters): array
    {
        return Cache::tags($this->cacheTags())->remember(
            $this->cacheKey($filters),
            now()->addMinutes(5),
            function () use ($filters) {

                $tasks = $this->repository->paginate($filters);

                return [
                    'data' => TaskResource::collection($tasks->items())->resolve(),
                    'meta' => [
                        'current_page' => $tasks->currentPage(),
                        'last_page' => $tasks->lastPage(),
                        'per_page' => $tasks->perPage(),
                        'total' => $tasks->total(),
                        'from' => $tasks->firstItem(),
                        'to' => $tasks->lastItem(),
                    ],
                ];
            }
        );
    }

    public function create(array $data): Task
    {
        $task = DB::transaction(function () use ($data) {

            $data['tenant_id'] = auth()->user()->tenant_id;
            $data['user_id'] = auth()->id();

            return $this->repository->create($data);
        });

        $this->clearTaskCache();

        LogTaskCreated::dispatch($task)->afterCommit();

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $task = $this->repository->update($task, $data);

        $this->clearTaskCache();

        return $task;
    }

    public function delete(Task $task): bool
    {
        $this->clearTaskCache();

        return $this->repository->delete($task);
    }

    private function clearTaskCache(): void
    {
        Cache::tags($this->cacheTags())->flush();
    }

    private function cacheTags(): array
    {
        return [
            'tasks',
            'tenant:' . auth()->user()->tenant_id,
        ];
    }

    private function cacheKey(array $filters): string
    {
        return sprintf(
            'tenant:%d:%s',
            auth()->user()->tenant_id,
            md5(json_encode([
                'status'   => $filters['status'] ?? null,
                'search'   => $filters['search'] ?? null,
                'page'     => request()->integer('page', 1),
            ]))
        );
    }
}