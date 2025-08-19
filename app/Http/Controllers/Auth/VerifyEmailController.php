<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified.
     * Works for both authenticated and anonymous users.
     */
    public function __invoke(Request $request, $id, $hash)
    {
        // Find the user by ID
        $user = User::findOrFail($id);
        
        // Verify the hash matches
        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Invalid verification link.']);
        }
        
        // Check if already verified
        if ($user->hasVerifiedEmail()) {
            // If user is logged in, redirect to dashboard
            if (Auth::check()) {
                return redirect()->route('dashboard')
                    ->with('message', 'Email already verified.');
            }
            
            // If not logged in, redirect to login with message
            return redirect()->route('login')
                ->with('message', 'Email already verified. Please login.');
        }
        
        // Mark email as verified
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }
        
        // If user is logged in, redirect to dashboard
        if (Auth::check() && Auth::id() == $user->id) {
            return redirect()->route('dashboard')
                ->with('verified', true);
        }
        
        // For anonymous users, show success page
        return Inertia::render('Auth/EmailVerified', [
            'status' => 'verified'
        ]);
    }
}