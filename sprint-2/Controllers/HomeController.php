<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TalentCategory;
use App\Models\KolProfile;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $categories = TalentCategory::all();
        $featuredKols = KolProfile::with('user', 'category')->orderBy('followers', 'desc')->take(6)->get();
        $totalKols = KolProfile::count();
        $totalJobs = Job::count();
        return view('home.index', compact('categories', 'featuredKols', 'totalKols', 'totalJobs'));
    }

    public function search(Request $request)
    {
        $q = $request->input('q');
        $jobs = Job::where('title', 'like', "%$q%")->with('category', 'brand')->get();
        $kols = KolProfile::whereHas('user', fn($query) => $query->where('name', 'like', "%$q%"))->with('user', 'category')->get();
        return view('home.search', compact('jobs', 'kols', 'q'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->role === 'kol') {
            $jobs = Job::with('category', 'brand.brandProfile')->where('status', 'open')->latest()->get();
            $applications = JobApplication::where('kol_id', $user->id)->with('job')->get();
            $totalApplied = $applications->count();
            $totalAccepted = $applications->where('status', 'accepted')->count();
            $totalRejected = $applications->where('status', 'rejected')->count();
            $totalEarnings = $applications->where('status', 'accepted')->sum(function($app) {
                return $app->job ? $app->job->compensation : 0;
            });
            $activeJobsCount = $totalAccepted;
            return view('dashboard.kol', compact('user', 'jobs', 'applications', 'totalApplied', 'totalAccepted', 'totalRejected', 'totalEarnings', 'activeJobsCount'));
        }

        if ($user->role === 'brand') {
            $categories = TalentCategory::all();
            $kols = KolProfile::with('user', 'category')->orderBy('followers', 'desc')->take(8)->get();
            $postedJobs = Job::where('brand_id', $user->id)->with('applications.kol', 'category')->latest()->get();
            $jobs = $postedJobs;
            $totalOffers = $postedJobs->count();
            $totalApplications = $postedJobs->sum(fn($j) => $j->applications->count());
            $activeJobs = $postedJobs->where('status', 'open')->count();
            return view('dashboard.brand', compact('user', 'postedJobs', 'jobs', 'categories', 'kols', 'totalOffers', 'totalApplications', 'activeJobs'));
        }

        return redirect()->route('admin.dashboard');
    }
}
