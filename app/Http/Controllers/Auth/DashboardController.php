<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Bug;
use App\Models\Project;
use App\Models\ProjectMember;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {

            /*
            |--------------------------------------------------------------------------
            | ADMIN
            |--------------------------------------------------------------------------
            */
            case 'admin':
                return view('admin.dashboard');

            /*
            |--------------------------------------------------------------------------
            | PROJECT MANAGER
            |--------------------------------------------------------------------------
            */
            case 'pm':

                // Statistik Project
                $totalProjects = Project::count();

                $completedProjects = Project::where('status', 'completed')->count();

                $ongoingProjects = Project::where('status', 'in_progress')->count();

                $planningProjects = Project::where('status', 'planning')->count();

                $lateProjects = Project::whereDate('deadline', '<', now())
                    ->where('status', '!=', 'completed')
                    ->count();

                // Statistik Team
                $totalTeams = ProjectMember::distinct('user_id')->count('user_id');

                // Statistik Bug
                $totalBugs = Bug::count();

                $activeBugs = Bug::whereIn('status', [
                    'open',
                    'in_progress'
                ])->count();

                $fixedBugs = Bug::where('status', 'fixed')->count();

                $verifiedBugs = Bug::where('status', 'verified')->count();

                // Project terbaru
                $latestProjects = Project::latest()
                    ->take(5)
                    ->get();

                // Deadline terdekat
                $upcomingDeadlines = Project::whereNotNull('deadline')
                    ->orderBy('deadline')
                    ->take(5)
                    ->get();

                return view('pm.dashboard', compact(
                    'totalProjects',
                    'completedProjects',
                    'ongoingProjects',
                    'planningProjects',
                    'lateProjects',
                    'totalTeams',
                    'totalBugs',
                    'activeBugs',
                    'fixedBugs',
                    'verifiedBugs',
                    'latestProjects',
                    'upcomingDeadlines'
                ));

            /*
            |--------------------------------------------------------------------------
            | DEVELOPER
            |--------------------------------------------------------------------------
            */
            case 'dev':

                return view('team.dev.dashboard');

            /*
            |--------------------------------------------------------------------------
            | QA / TESTER
            |--------------------------------------------------------------------------
            */
            case 'tester':

                // Statistik Project
                $totalProjects = Project::count();

                $progressProjects = Project::where('status', 'in_progress')
                    ->count();

                $completedProjects = Project::where('status', 'completed')
                    ->count();

                // Statistik Bug
                $totalBugs = Bug::count();

                $devProgress = Bug::where('status', 'in_progress')
                    ->count();

                $devFinished = Bug::where('status', 'fixed')
                    ->count();

                $verifiedBug = Bug::where('status', 'verified')
                    ->count();

                // History Bug
                $bugHistory = Bug::with('project')
                    ->latest()
                    ->take(10)
                    ->get();

                // Hasil Perbaikan Developer Terbaru
                $latestFixes = Bug::with('project')
                    ->where('status', 'fixed')
                    ->latest('updated_at')
                    ->take(5)
                    ->get();

                return view('team.qa.dashboard', compact(
                    'totalProjects',
                    'progressProjects',
                    'completedProjects',
                    'totalBugs',
                    'devProgress',
                    'devFinished',
                    'verifiedBug',
                    'bugHistory',
                    'latestFixes'
                ));

            /*
            |--------------------------------------------------------------------------
            | DEFAULT
            |--------------------------------------------------------------------------
            */
            default:
                abort(403, 'Role tidak dikenali.');
        }
    }
}