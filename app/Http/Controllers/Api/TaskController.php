<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use App\Http\Requests\SearchTaskRequest;

class TaskController extends Controller
{
    
    public function __construct(private readonly TaskService $taskService) 
    {
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(SearchTaskRequest $request)
    {
        $filters = $request->only([
            'status',
            'search',
        ]);

        $tasks = $this->taskService->list($request->validated());

        return TaskResource::collection($tasks)
            ->additional([
                'success' => true,
                'message' => 'Tasks retrieved successfully.',
            ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->create($request->validated());

        return ApiResponse::success(
            new TaskResource($task),
            'Task created successfully.',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return ApiResponse::success(
            new TaskResource($task),
            'Task retrieved successfully.'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task = $this->taskService->update($task, $request->validated());

        return ApiResponse::success(
            new TaskResource($task),
            'Task updated successfully.'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {        
        $this->taskService->delete($task);

        return ApiResponse::success(
            null,
            'Task deleted successfully.'
        );
    }
}
