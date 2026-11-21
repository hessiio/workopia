<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    /**
     * Display a listing of the job.
     */
    public function index()
    {
        $jobs = [
            'Web Developer',
            'Database Admin',
            'Software Engineer',
            'Systems Analyst'
        ];

        return view('jobs.index', compact('jobs'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified job.
     */
    public function show(string $id): View
    {
        return view('jobs.show', ['id' => $id]);
    }

    /**
     * Show the form for editing the specified job.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified job in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified job from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
