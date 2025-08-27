<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\Survey;
use App\Models\User;
use App\Notifications\ProjectSubmittedForReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $predefinedMaterials = [
            "Membrane Bakar",
            "Coating Cementitious",
            "Screed Mortar",
            "Epoxy Injection",
            "PU Grouting",
        ];

        return Inertia::render('Projects/Create', [
            'predefinedMaterials' => $predefinedMaterials,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $validated = $request->validated();
        $isDraft = $request->input('action') === 'draft';

        try {
            DB::beginTransaction();

            // 1. Create or find the client
            $client = Client::firstOrCreate(
                ['name' => $validated['client_name']],
                ['address' => $validated['client_address']]
            );

            // 2. Create the project
            $project = Project::create([
                'name' => $validated['project_name'],
                'client_id' => $client->id,
                'user_id' => auth()->id(),
                'status' => $isDraft ? 'Draft' : 'Pending Review',
            ]);

            // 3. Create the survey
            $survey = $project->survey()->create([
                'visit_date' => $validated['visit_date'],
                'client_pic_on_site' => $validated['client_pic'],
                'notes' => $validated['initial_notes'],
            ]);

            // 4. Handle image uploads
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('survey_photos', 'public');
                    $survey->photos()->create(['file_path' => $path]);
                }
            }

            // 5. Create volume items
            if (isset($validated['volume_items'])) {
                $survey->volumeItems()->createMany($validated['volume_items']);
            }

            DB::commit();

            // 6. Send notification if not a draft
            if (!$isDraft) {
                $directors = User::role('Director')->get();
                Notification::send($directors, new ProjectSubmittedForReview($project));
            }

        } catch (\Exception $e) {
            DB::rollBack();
            // Optional: Log the error
            // Log::error('Project creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create project. Please try again.');
        }

        return redirect()->route('dashboard')->with('success', 'Project successfully ' . ($isDraft ? 'saved as draft.' : 'submitted for review.'));
    }
}
