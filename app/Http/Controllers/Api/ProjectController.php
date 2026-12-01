<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects with optional filters.
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = $request->query('search');
        $user = Auth::user();

        $query = Project::query();

        if ($filter == 'user') {
            $query->where('users_id', $user->id);
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Use paginate for paginated results
        $projects = $query->paginate(5);

        return response()->json([
            'projects' => $projects->items(),
            'pagination' => [
                'current_page' => $projects->currentPage(),
                'per_page' => $projects->perPage(),
                'total' => $projects->total(),
                'last_page' => $projects->lastPage()
            ]
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'materials' => 'nullable|array',
            'materials.*.name' => 'required|string|max:255',
            'materials.*.ignition' => 'required|integer',
            'materials.*.oxygen' => 'required|integer',
            'materials.*.combustible' => 'required|integer',
            'materials.*.confinement' => 'required|integer',
            'materials.*.dispersion' => 'required|integer',
        ]);

        $project = Project::create([
            'name' => $request->name,
            'users_id' => Auth::id(),
            'location' => $request->location,
            'city' => $request->city,
            'state' => $request->state,
            'description' => $request->description,
            'date' => $request->date,
            'time' => $request->time,
        ]);

        if ($request->has('materials')) {
            foreach ($request->materials as $materialData) {
                $material = new Material($materialData);
                $material->projects_id = $project->id;
                $material->save();
            }
        }

        return response()->json([
            'message' => 'Project and materials created successfully.',
            'project' => $project,
        ], 201);
    }

    /**
     * Display the specified project with its materials.
     */
    public function show($id)
    {
        $project = Project::findOrFail($id);

        $materials = $project->materials;

        return response()->json([
            'project' => $project,
            'materials' => $materials,
        ]);
    }
}
