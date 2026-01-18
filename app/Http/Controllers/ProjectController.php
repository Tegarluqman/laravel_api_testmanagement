<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectStatus;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
{
    $projects = Project::with('status')
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('projects.index', compact('projects'));
}

    public function show(Project $project)
{
    $statuses = \App\Models\ProjectStatus::orderBy('id')->get();

    $tasks = $project->tasks
        ->groupBy('project_status_id');

    $users = User::select('id', 'name')->get();

    return view('projects.show', compact(
        'project',
        'statuses',
        'tasks',
        'users'
    ));
}

    public function create()
    {
        $statuses = ProjectStatus::all();
        return view('projects.create', compact('statuses'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_date' => 'nullable|date',
        'due_date' => 'nullable|date',
        'project_status_id' => 'required|exists:project_statuses,id',
    ]);

    Project::create([
            'user_id' => Auth::id()?? 1,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'project_status_id' => $validated['project_status_id'],
    ]);

    return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil dibuat');
}


    public function reorder(Request $request)
{
    $request->validate([
        'task_id' => 'required|exists:tasks,id',
        'project_status_id' => 'required|exists:project_statuses,id',
        'order' => 'required|array'
    ]);

    Task::where('id', $request->task_id)->update([
        'project_status_id' => $request->project_status_id
    ]);

    foreach ($request->order as $item) {
        Task::where('id', $item['id'])->update([
            'order' => $item['order']
        ]);
    }

    return response()->json(['ok' => true]);
}


    public function edit(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->only([
            'name', 'description', 'start_date', 'due_date', 'project_status_id'
        ]));

        return back();
    }

    public function destroy(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);
        $project->delete();

        return redirect()->route('projects.index');
    }
}
