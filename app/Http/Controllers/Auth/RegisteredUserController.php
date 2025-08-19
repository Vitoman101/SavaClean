<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'phone' => 'required|string|max:20',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',
            'terms_accepted' => 'required|accepted',
        ]);

        try {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'role' => 'client', // New users are clients by default
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'address' => $request->address,
                'city' => $request->city,
                'zip_code' => $request->zip_code,
                'password_updated_at' => now(),
            ]);

            // Send verification email asynchronously (queued)
            event(new Registered($user));

            // Don't auto-login for clients - they need to verify email first
            if ($user->role === 'client') {
                return redirect(route('login'))
                    ->with('status', 'verification-link-sent')
                    ->with('message', 'Registration successful! Please check your email to verify your account.');
            }

            // Auto-login for cleaners and admins (no email verification required)
            Auth::login($user);

            if ($user->isAdmin()) {
                return redirect('/admin');
            }

            return redirect(route('dashboard', absolute: false));
            
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Registration failed', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Registration failed. Please try again or contact support if the problem persists.']);
        }
    }
}
