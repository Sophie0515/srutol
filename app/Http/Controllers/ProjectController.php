<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        return Inertia::render('project/Index', [
            'projects' => Project::latest()->get(),
        ]);
    }

    public function store(ProjectRequest $request)
    {
        Project::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project added']);
        return redirect()->route('project.index');
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project Updated']);
        return redirect()->route('project.index');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project Deleted']);
        return redirect()->route('project.index');
    }
}
