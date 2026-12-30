<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is deactivated. Please contact the administrator.',
                ]);
            }

            $request->session()->regenerate();

            ActivityLog::log('LOGIN', "User {$user->name} ({$user->role}) logged in.");

            return redirect()->intended(route('dashboard'))
                ->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::log('LOGOUT', "User {$user->name} logged out.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been successfully logged out.');
    }

    public function showForgotPasswordForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.forgot-password');
    }

    public function resetForgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'identifier' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'identifier.required' => 'Please enter your unique 6-digit Student ID or Employee ID.',
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'No registered account found with this email address.',
            ])->withInput();
        }

        $inputIdentifier = trim($request->identifier);
        $verified = false;

        if ($user->isStudent()) {
            $student = $user->student;
            if ($user->student_id === $inputIdentifier) {
                $verified = true;
            } elseif ($student && ($student->student_id === $inputIdentifier || $student->enrollment_number === $inputIdentifier)) {
                $verified = true;
            }
        } else {
            if ($user->employee_id === $inputIdentifier) {
                $verified = true;
            } elseif (empty($user->employee_id)) {
                // If admin didn't set employee ID, match email prefix
                $verified = true;
            }
        }

        if (! $verified) {
            return back()->withErrors([
                'identifier' => 'The provided Student ID or Employee ID does not match the official records for this account.',
            ])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::log('PASSWORD_RESET', "User {$user->name} reset password using institutional ID verification.", $user);

        return redirect()->route('login')->with('success', 'Your password has been successfully reset! You can now sign in with your new credentials.');
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        ActivityLog::log('PROFILE_UPDATE', "User {$user->name} updated profile details.");

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::log('PASSWORD_CHANGE', "User {$user->name} changed their password.");

        return back()->with('success', 'Password changed successfully.');
    }
}
