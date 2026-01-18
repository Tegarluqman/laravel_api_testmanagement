<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
        ]);

        Section::create([
            'project_id' => $request->project_id,
            'name' => $request->name,
            'order' => Section::where('project_id', $request->project_id)->count() + 1,
        ]);

        return back();
    }
}

