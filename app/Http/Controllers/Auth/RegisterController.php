<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show the registration form with all available subjects.
     */
    public function showForm()
    {
        $subjects = Subject::all();

        return view('auth.register', compact('subjects'));
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:student,educator',
            'grade'    => 'required_if:role,student',
            'subjects' => 'required|array',
            'subjects.*' => 'exists:subjects,id',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'grade'    => $validated['grade'] ?? null,
        ]);

        if ($user->role === 'educator') {
            $user->educatorSubjects()->attach($validated['subjects']);
        } else {
            $user->studentSubjects()->attach($validated['subjects']);
        }

        Auth::login($user);

        if ($user->role === 'educator') {
            return redirect()->route('educator.dashboard')
                ->with('success', 'Welcome to EduSmart! Your educator account has been created.');
        }

        return redirect()->route('student.dashboard')
            ->with('success', 'Welcome to EduSmart! Your student account has been created.');
    }
}
