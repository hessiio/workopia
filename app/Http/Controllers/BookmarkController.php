<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\view\View;

class BookmarkController extends Controller
{
    /**
     * @desc Get all user bookmarks
     * @route GET /bookmarks
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Get user bookmarks
        $bookmarks = $user->bookmarkedJobs()->orderBy('job_user_bookmarks', 'desc')->paginate(9);

        return view('jobs.bookmarked')->with('bookmarks', $bookmarks);
    }

    /**
     * @desc Store a bookmark
     * @route POST /bookmarks/{job}
     */
    public function store(Job $job): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if the job is already bookmarked
        if ($user->bookmarkedJobs()->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'Job is already bookmarked.');
        }

        // Bookmark the job
        $user->bookmarkedJobs()->attach($job->id);

        return back()->with('success', 'Job bookmarked successfully.');
    }

    /**
     * @desc Remove bookmark
     * @route DELETE /bookmarks/{job}
     */
    public function destroy(Job $job): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if the job is not already bookmarked
        if (!$user->bookmarkedJobs()->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'Job is not bookmarked.');
        }

        // Remove the bookmark
        $user->bookmarkedJobs()->detach($job->id);

        return back()->with('success', 'Bookmark removed successfully.');
    }
}
