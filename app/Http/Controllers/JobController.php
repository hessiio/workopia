<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the job.
     */
    public function index(): View
    {

        $jobs = Job::latest()->paginate(9);
        return view('jobs.index')->with('jobs', $jobs);
    }

    /**
     * Show the form for creating a new job.
     */
    public function create(): View
    {
        return view('jobs.create');
    }

    /**
     * Store a newly created job in storage.
     */
    public function store(Request $request): RedirectResponse
    {

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_email' => 'required|string',
            'contact_phone' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'company_website' => 'nullable|url'
        ]);

        // Authenticated user id
        $validatedData['user_id'] = Auth::id();

        // Check if a file was uploaded
        if ($request->hasFile('company_logo')) {

            // Store the file and get the path
            $path = $request->file('company_logo')->store('logos', 'public');

            // Add the patht to the validated data array
            $validatedData['company_logo'] = $path;
        }

        Job::create($validatedData);

        return redirect(route('jobs.index'))->with('success', 'Job listing created successfully!');
    }

    /**
     * Display the specified job.
     */
    public function show(Job $job): View
    {
        return view('jobs.show')->with('job', $job);
    }

    /**
     * Show the form for editing the specified job.
     */
    public function edit(Job $job): View
    {
        // Check if user is authorized
        $this->authorize('update', $job);

        return view('jobs.edit')->with('job', $job);
    }

    /**
     * Update the specified job in storage.
     */
    public function update(Request $request, Job $job)
    {
        // Check if user is authorized
        $this->authorize('update', $job);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_email' => 'required|string',
            'contact_phone' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'company_website' => 'nullable|url'
        ]);


        // Check if a file was uploaded
        if ($request->hasFile('company_logo')) {

            // Delete the old logo from the public disk
            if ($job->company_logo) {
                Storage::disk('public')->delete($job->company_logo);
            }

            // Store the file and get the path
            $path = $request->file('company_logo')->store('logos', 'public');

            // Add the patht to the validated data array
            $validatedData['company_logo'] = $path;
        }

        $job->update($validatedData);

        return redirect(route('jobs.index'))->with('success', 'Job listing updated successfully!');
    }

    /**
     * Remove the specified job from storage.
     */
    public function destroy(Job $job): RedirectREsponse
    {
        // Check if user is authorized
        $this->authorize('delete', $job);

        // If there is a company logo, delete it from storage
        if ($job->company_logo) {
            Storage::disk('public')->delete($job->company_logo);
        }

        // Delete the job
        $job->delete();

        if (request()->query('from') === 'dashboard') {
            return redirect(route('dashboard'))->with('success', 'Job listing deleted successfully!');
        }

        return redirect(route('jobs.index'))->with('success', 'Job listing deleted successfully!');
    }

    /**
     * @desc Seach for jobs
     * @route GET /jobs/search
     */
    public function search(Request $request): View
    {
        $keywords = strtolower($request->input('keywords'));
        $location = strtolower($request->input('location'));

        $query = Job::query();

        if ($keywords) {
            $query->where(function ($q) use ($keywords) {
                $q->whereRaw('LOWER(title) like ?', ['%' . $keywords . '%'])
                    ->orWhereRaw('LOWER(description) like ?', ['%' . $keywords . '%'])
                    ->orWhereRaw('LOWER(tags) like ?', ['%' . $keywords . '%']);
            });
        }

        if ($location) {
            $query->where(function ($q) use ($location) {
                $q->whereRaw('LOWER(address) like ?', ['%' . $location . '%'])
                    ->orWhereRaw('LOWER(city) like ?', ['%' . $location . '%'])
                    ->orWhereRaw('LOWER(state) like ?', ['%' . $location . '%'])
                    ->orWhereRaw('LOWER(zipcode) like ?', ['%' . $location . '%']);
            });
        }

        $jobs = $query->paginate(12);

        return view('jobs.index')->with('jobs', $jobs);
    }
}
