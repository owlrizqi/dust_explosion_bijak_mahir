<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $userCompany = Auth::user()->company_name;

        // Get total incidents the user has keyed in
        $totalIncidents = Project::where('company_name', $userCompany)->count();

        // Get the 5 most recent incidents for the user
        $recentIncidents = Project::where('company_name', $userCompany)
            ->orderBy('date', 'desc') // Sort by date in descending order
            ->take(3) // Take the latest 3 incidents
            ->get()
            ->map(function($incident) {
                $incident->date = Carbon::parse($incident->date);
                return $incident;
        });

        // Get the number of incidents per month for the current year
        $incidentsByMonth = Project::selectRaw('MONTH(date) as month, COUNT(*) as count')
            ->where('company_name', $userCompany)
            ->whereYear('date', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month');

        // Pass the data to the view
        return view('dashboard.user', compact('totalIncidents', 'recentIncidents', 'incidentsByMonth'));
    }

    public function adminDashboard()
    {
        $usersByRole = User::select('role', DB::raw('count(*) as count'))
        ->whereNotIn('status', ['processed', 'rejected'])
        ->groupBy('role')
        ->pluck('count', 'role');

        $companyNames = Project::whereNotNull('company_name')
                ->distinct()
                ->pluck('company_name');

        $totalIncidents = Project::count();

        $incidentsByMonth = Project::select(DB::raw('MONTH(date) as month'), DB::raw('count(*) as count'))
                        ->groupBy('month')
                        ->pluck('count', 'month');

        return view('dashboard.admin', compact('usersByRole', 'companyNames', 'totalIncidents', 'incidentsByMonth'));
    }

    public function superAdminDashboard()
    {
        $usersByRole = User::select('role', DB::raw('count(*) as count'))
        ->whereNotIn('status', ['processed', 'rejected'])
        ->groupBy('role')
        ->pluck('count', 'role');

        $companyNames = Project::whereNotNull('company_name')
                ->distinct()
                ->pluck('company_name');

        $totalIncidents = Project::count();

        $incidentsByMonth = Project::select(DB::raw('MONTH(date) as month'), DB::raw('count(*) as count'))
                        ->groupBy('month')
                        ->pluck('count', 'month');

        return view('dashboard.super-admin', compact('usersByRole', 'companyNames', 'totalIncidents', 'incidentsByMonth'));
    }

    public function getIncidentsByCompany(Request $request)
    {
        $companyName = $request->input('company_name');

        // Get incidents for the selected company by month
        $incidentsByMonth = Project::selectRaw('MONTH(date) as month, COUNT(*) as count')
            ->where('company_name', $companyName)
            ->groupBy('month')
            ->pluck('count', 'month');

        return response()->json($incidentsByMonth);
    }
}
