<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Project\ProjectRequest;
use App\Helpers\ApiResponse;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $projects = Project::with('status')
        ->where('user_id', auth('api')->id())
        ->when($request->status, fn ($q) =>
            $q->where('project_status_id', $request->status)
        )
        ->paginate(10);

        return ApiResponse::success($projects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRequest $request)
    {
        $project = Project::create([
        ...$request->validated(),
        'user_id' => auth('api')->id(),
    ]);

    return ApiResponse::success(
        $project->load('status'),
        'Project created',
        201
    );
    }

    protected function authorizeOwner(Project $project): void
{
    abort_if(
        $project->user_id !== auth('api')->id(),
        403,
        'Unauthorized access to this project'
    );
}


    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorizeOwner($project);
        return ApiResponse::success(
        $project->load('tasks.status', 'tasks.assignee')
    );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, Project $project)
    {
        $this->authorizeOwner($project);

        $project->update([
            ...$request->validated()
        ]);

        return ApiResponse::success(
            $project->refresh()->load('status'),
            'Project updated'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorizeOwner($project);

        $project->delete();
        return response()->json(['message'=>'Project deleted']);
    }
}
