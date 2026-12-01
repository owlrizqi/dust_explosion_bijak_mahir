<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use App\Mail\WelcomeEmail2;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Start by filtering for users with the role 'user'
        $query->where('role', 'user');

        // Handle search
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        // Handle filtering
        if ($request->has('filter')) {
            $filter = $request->input('filter');

            // Apply filtering logic based on the status
            if ($filter === 'all') {
                // This means we want only users with 'user' status already filtered above
                // No additional filtering required here
            } else {
                // Filter for specific statuses, ensuring only users with the role 'user'
                $query->where('status', $filter);
            }
        }

        $query->orderByRaw("
            CASE
                WHEN status = 'processed' THEN 1
                WHEN status = 'rejected' THEN 2
                WHEN status = 'approved' THEN 3
                ELSE 4
            END
        ");

        // Paginate results
        $applications = $query->paginate(5);

        return view('applications.index', compact('applications'));
    }

    public function show($id)
    {
        // Retrieve the user by the given ID
        $application = User::find($id);

        // Check if the user exists
        if (!$application) {
            // Optionally, you can redirect or throw a 404 error if the user is not found
            return redirect()->route('applications.index')->with('error', 'Application not found.');
        }

        return view('applications.show', compact('application'));
    }

    public function approve($id)
    {
        $application = User::findOrFail($id);
        $application->status = 'approved';
        $application->processed_by = Auth::user()->name;

        $application->email_verified_at = now();

        $randomPassword = Str::random(10); // Generate a random password
        $hashedPassword = Hash::make($randomPassword); // Hash the password
        $application->password = $hashedPassword;

        $application->save();

        Mail::to($application->email)->send(new WelcomeEmail($application->name, $application->email, $randomPassword));

        return redirect()->route('applications.index')->with('success', 'Application approved successfully.');
    }

    public function reject($id)
    {
        $application = User::findOrFail($id);

        Mail::to($application->email)->send(new WelcomeEmail2($application->name));

        $application->status = 'rejected';
        $application->processed_by = Auth::user()->name;
        $application->name = "{$application->name} ({$application->email})";
        $application->email = null;
        $application->save();

        return redirect()->route('applications.index')->with('success', 'Application rejected successfully.');
    }
}
