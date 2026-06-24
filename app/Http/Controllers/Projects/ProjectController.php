<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(10);

        return view('pm.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('pm.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_name'     => 'required|max:255',
            'description'      => 'nullable',
            'start_date'       => 'nullable|date',
            'deadline'         => 'required|date',

            'developer_email'  => 'nullable|email',
            'qa_email'         => 'nullable|email',
        ]);

        $project = Project::create([

            'pm_id' => Auth::id(),

            'project_code' => 'PRJ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),

            'project_name' => $request->project_name,

            'description' => $request->description,

            'start_date' => $request->start_date,

            'deadline' => $request->deadline,

            'status' => 'planning',

            'progress' => 0,

        ]);

        $invitation = new ProjectInvitationController();

        if ($request->developer_email) {

            $invitation->sendInvitation(
                $project,
                $request->developer_email,
                'developer'
            );
        }

        if ($request->qa_email) {

            $invitation->sendInvitation(
                $project,
                $request->qa_email,
                'qa'
            );
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project berhasil dibuat dan invitation berhasil dikirim.');
    }

    public function show(Project $project)
    {
        $project->load('members.user');

        return view('pm.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('pm.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->all());

        return redirect()->route('projects.show', $project);
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index');
    }
}