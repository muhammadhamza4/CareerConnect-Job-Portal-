<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\JobApplication;
class JobController extends Controller
{
    /* ----------------------
       Public Job Listing
    ---------------------- */
    public function index()
    {
        $jobs = Job::all();
        return view('jobs.index', compact('jobs'));
    }

    /* ----------------------
       Employer: Create Job
    ---------------------- */
    public function create()
    {
        if (!Session::has('user_email') || Session::get('user_type') !== 'employer') {
            return redirect('/login');
        }

        return view('jobs.create');
    }

    /* ----------------------
       Employer: Store Job
    ---------------------- */
    public function store(Request $request)
{
    // Make sure only logged-in employers can post
    if (!session()->has('user_id') || session('user_type') !== 'employer') {
        return redirect('/login');
    }

    $request->validate([
        'title'       => 'required',
        'location'    => 'required',
        'salary'      => 'nullable',
        'description' => 'required',
    ]);

    Job::create([
        'title'       => $request->title,
        'location'    => $request->location,
        'salary'      => $request->salary,
        'description' => $request->description,
        'employer_id' => session('user_id'), // <-- add employer_id from session
    ]);

    return redirect('/dashboard')->with('success', 'Job posted successfully!');
}


    /* ----------------------
       Job Seeker: Apply (placeholder)
    ---------------------- */
    public function applyForm($id)
    {
        if (!Session::has('user_email')) {
            return redirect('/login');
        }

        $job = Job::findOrFail($id);
        return view('jobs.apply', compact('job'));
    }

    public function apply(Request $request, $id)
    {
        if (!Session::has('user_email')) {
            return redirect('/login');
        }

        return redirect('/jobs')->with('success', 'Application submitted');
    }

    /* ----------------------
       Applied Jobs (placeholder)
    ---------------------- */
    public function appliedJobs()
    {
        if (!Session::has('user_email')) {
            return redirect('/login');
        }

        return view('jobs.applied');
    }
}

