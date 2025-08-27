<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Notifications\ProjectApproved;
use App\Notifications\ProjectRevisionNeeded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects awaiting review.
     */
    public function index(): Response
    {
        $pendingProjects = Project::with(['user:id,name', 'client:id,name'])
            ->where('status', 'Pending Review')
            ->latest()
            ->get();

        return Inertia::render('Director/Dashboard', [
            'projects' => $pendingProjects,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): Response
    {
        $project->load([
            'client',
            'user', // Surveyor
            'survey.photos',
            'survey.volumeItems',
            'revisionNotes.user' // Director who made the note
        ]);

        return Inertia::render('Director/ShowProject', [
            'project' => $project,
        ]);
    }

    /**
     * Approve the specified project.
     */
    public function approve(Request $request, Project $project)
    {
        $project->status = 'Approved';
        $project->save();

        // Notify the original surveyor
        Notification::send($project->user, new ProjectApproved($project));

        return redirect()->route('director.dashboard')->with('success', 'Project has been approved.');
    }

    /**
     * Request a revision for the specified project.
     */
    public function requestRevision(Request $request, Project $project)
    {
        $request->validate([
            'notes' => 'required|string|min:10',
        ]);

        $project->revisionNotes()->create([
            'user_id' => auth()->id(),
            'notes' => $request->input('notes'),
        ]);

        $project->status = 'Revision Needed';
        $project->save();

        // Notify the original surveyor
        Notification::send($project->user, new ProjectRevisionNeeded($project, $request->input('notes')));

        return redirect()->route('director.dashboard')->with('success', 'Revision has been requested.');
    }
}
