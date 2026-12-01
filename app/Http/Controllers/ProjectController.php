<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Material;
use App\Models\ProjectAsset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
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

        // $projects = $query->get();
        $projects = $query->paginate(5); // Use paginate instead of get

        return view('projects.index', compact('projects', 'search', 'filter'));
    }

    public function create()
    {
        $companyName = Auth::user()->company_name; // Assuming user has a company_name attribute

        return view('projects.create', compact('companyName'));
    }

    public function store(Request $request)
    {
        //Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // Maximum size of 10MB
            'materials.*.name' => 'required|string|max:255',
            'materials.*.ignition' => 'required|numeric',
            'materials.*.oxygen' => 'required|numeric',
            'materials.*.combustible' => 'required|numeric',
            'materials.*.confinement' => 'required|numeric',
            'materials.*.dispersion' => 'required|numeric',
            'materials.*.ignition_details' => 'nullable|string',
            'materials.*.oxygen_details' => 'nullable|string',
            'materials.*.combustible_details' => 'nullable|string',
            'materials.*.confinement_details' => 'nullable|string',
            'materials.*.dispersion_details' => 'nullable|string',
        ]);

        $companyName = Auth::user()->company_name; // Assuming 'company_name' is a column in the User model

        // Initialize arrays to hold file paths
        $imageNames = [];
        $documentNames = [];
        $imgDir = null;
        $docDir = null;

        // Handle multiple image uploads
        if ($request->hasFile('images')) {
            $imgDir = 'images/'.$companyName.'/'.$request->date;

            if (!File::exists($imgDir)) {
                File::makeDirectory($imgDir, 0755, true); // Create directory with permissions
            }

            foreach ($request->file('images') as $image) {
                $imgName = $image->getClientOriginalName();
                $image->move(public_path($imgDir), $imgName);
                $imageNames[] = $imgName; // Append image path to array
            }
        }

        // Handle multiple document uploads
        if ($request->hasFile('documents')) {
            $docDir = 'documents/'.$companyName.'/'.$request->date;

            if (!File::exists($docDir)) {
                File::makeDirectory($docDir, 0755, true); // Create directory with permissions
            }

            foreach ($request->file('documents') as $document) {
                $docName = $document->getClientOriginalName();
                $document->move(public_path($docDir), $docName);
                $documentNames[] = $docName;
            }
        }

        // Create a new project
        $project = new Project;
        $project->name = $request->name;
        $project->users_id = Auth::id();
        $project->company_name= $request->company_name;
        $project->location = $request->location;
        $project->city = $request->city;
        $project->state = $request->state;
        $project->description = $request->description;
        $project->date = $request->date;
        $project->time = $request->time;
        $project->save();

        $projectAsset = new ProjectAsset;
        $projectAsset->projects_id = $project->id;
        $projectAsset->img_name = json_encode($imageNames);
        $projectAsset->doc_name = json_encode($documentNames);
        $projectAsset->img_path = $imgDir;
        $projectAsset->doc_path = $docDir;
        $projectAsset->save();

        // Save materials associated with the project
        if ($request->has('materials')) {
            foreach ($request->materials as $materialData) {
                $material = new Material;
                $material->name = $materialData['name'];
                $material->ignition = $materialData['ignition'];
                $material->oxygen = $materialData['oxygen'];
                $material->combustible = $materialData['combustible'];
                $material->confinement = $materialData['confinement'];
                $material->dispersion = $materialData['dispersion'];
                $material->ignition_descr = $materialData['ignition_details'];
                $material->oxygen_descr = $materialData['oxygen_details'];
                $material->combustible_descr = $materialData['combustible_details'];
                $material->confinement_descr = $materialData['confinement_details'];
                $material->dispersion_descr = $materialData['dispersion_details'];
                $material->projects_id = $project->id;
                $material->save();
            }
        }

        return redirect()->route('projects.index')->with('success', 'Project added successfully!');
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);

        $materials = $project->materials;

        $files = $project->project_assets;

        return view('projects.show', compact('project', 'materials', 'files'));
    }

}
