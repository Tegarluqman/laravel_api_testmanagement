<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\ProjectStatus;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        //      
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project)
{
    // $this->authorize('update', $project);

    // $statuses = ProjectStatus::all();
    // $users = User::all();

    // return view('tasks.create', compact(
    //     'project','statuses','users'
    // ));
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'project_status_id' => 'required|exists:project_statuses,id',
    ]);

    $order = $project->tasks()
        ->where('project_status_id', $request->project_status_id)
        ->count();

    $project->tasks()->create([
        'name' => $request->name,
        'project_status_id' => $request->project_status_id,
        'order' => $order,
    ]);

    return back();
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
{
    $this->authorize('update', $task);

    $statuses = ProjectStatus::all();
    $users = User::all();

    return view('tasks.edit', compact(
        'task','statuses','users'
    ));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
{
    $request->validate([
            'name' => 'required|string|max:255',
            'project_status_id' => 'required|exists:project_statuses,id'
        ]);

        $task->update([
            'name' => $request->name,
            'project_status_id' => $request->project_status_id
        ]);

        return back();
}


    public function inlineUpdate(Request $request, Task $task)
{
    $task->update(
        $request->only([
            'name',
            'assigned_to',
            'start_date',
            'due_date',
        ])
    );
        return response()->json(['ok']);
}

    public function updateStatus(Request $request, Task $task)
{
    $task->update([
            'project_status_id' => $request->project_status_id
        ]);

        return response()->json(['ok']);
}   
    public function move(Request $request, Task $task)
{
    $direction = $request->direction; // up | down

    $query = Task::where('project_id', $task->project_id)
        ->where('project_status_id', $task->project_status_id);

    if ($direction === 'up') {
        $swapTask = $query
            ->where('order', '<', $task->order)
            ->orderBy('order', 'desc')
            ->first();
    } else {
        $swapTask = $query
            ->where('order', '>', $task->order)
            ->orderBy('order')
            ->first();
    }

    if (! $swapTask) {
        return back();
    }

    // tukar order
    [$task->order, $swapTask->order] =
        [$swapTask->order, $task->order];

    $task->save();
    $swapTask->save();

    return back();
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
{
    $this->authorize('delete', $task);

    $task->delete();

    return back()->with('success', 'Task dihapus');
}

}
