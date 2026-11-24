<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash as FacadesHash;
use Illuminate\View\View;

class RegisterController extends Controller
{

    /**
     * @desc Show register form
     * @route GET /register
     */
    public function register(): View
    {
        return view('auth.register');
    }


    /**
     * @desc Store user in database
     * @route POST /register
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        // Hash the password
        $validatedData['password'] = FacadesHash::make($validatedData['password']);

        // Create a new user
        User::create($validatedData);

        return redirect()->route('home')->with('success', 'Registered successfully, You can now log in!');
    }
}
