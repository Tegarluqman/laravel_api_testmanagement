<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Task\TaskRequest;
use App\Helpers\ApiResponse;
use App\Models\Task;
use App\Models\Project;


class TaskController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $tasks = $project->tasks()
            ->when($request->assigned_to, fn ($q) =>
                $q->where('assigned_to', $request->assigned_to)
            )
            ->with('assignedUser', 'status')
            ->paginate(10);

        return ApiResponse::success($tasks);
    }

    public function store(TaskRequest $request, Project $project)
    {
        $task = Task::create([
            ...$request->validated(),
            'project_id' => $project->id,
        ]);

        return ApiResponse::success(
            $task->load('assignedUser', 'status'),
            'Task created',
            201
        );
    }

    public function show(Task $task)
    {
        return ApiResponse::success(
            $task->load('project', 'assignedUser', 'status')
        );
    }

    public function update(TaskRequest $request, Task $task)
    {
        $this->authorizeTaskOwner($task);

        $task->update($request->validated());

        return ApiResponse::success(
            $task->refresh()->load('assignedUser', 'status'),
            'Task updated'
        );
    }

    public function destroy(Task $task)
    {
        $this->authorizeTaskOwner($task);

        $task->delete();

        return ApiResponse::success(null, 'Task deleted');
    }
    protected function authorizeTaskOwner(Task $task): void
{
    abort_if(
            $task->project->user_id !== auth('api')->id(),
            403,
            'Unauthorized access to this task'
    );
}
}
