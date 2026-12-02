<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\TalentCategory;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $category_id = $request->input('category');
        $jobs = Job::where('status', 'open')
            ->when($category_id, fn($q) => $q->where('talent_category_id', $category_id))
            ->with('category', 'brand.brandProfile')
            ->latest()->get();
        $categories = TalentCategory::all();
        return view('jobs.index', compact('jobs', 'categories', 'category_id'));
    }

    public function show($id)
    {
        $job = Job::with('category', 'brand.brandProfile', 'applications')->findOrFail($id);
        $hasApplied = false;
        if (Auth::check()) {
            $hasApplied = JobApplication::where('job_id', $id)->where('kol_id', Auth::id())->exists();
        }
        return view('jobs.show', compact('job', 'hasApplied'));
    }

    public function apply(Request $request, $id)
    {
        $request->validate(['message' => 'nullable|string|max:500']);
        $already = JobApplication::where('job_id', $id)->where('kol_id', Auth::id())->exists();
        if ($already) {
            return back()->with('error', 'Kamu sudah mendaftar untuk job ini.');
        }
        JobApplication::create([
            'job_id' => $id,
            'kol_id' => Auth::id(),
            'message' => $request->message,
        ]);
        return back()->with('success', 'Pendaftaran berhasil! Tim brand akan menghubungi kamu.');
    }

    public function myApplications()
    {
        $applications = JobApplication::where('kol_id', Auth::id())->with('job.category', 'job.brand')->latest()->get();
        return view('jobs.my-applications', compact('applications'));
    }
}
