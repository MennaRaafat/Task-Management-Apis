<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskRepository implements TaskRepositoryInterface
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        return Task::query()
            ->with('user')
            ->when($filters['status'] ?? null,
                fn($q, $status) => $q->where('status', $status))
            ->when($filters['search'] ?? null,
                fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10);
    }

    public function find(int $id): Task
    {
        return Task::with('user')->findOrFail($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);

        return $task->refresh();
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}