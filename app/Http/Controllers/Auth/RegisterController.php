<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Auth\Events\Registered; // Import for event
use Illuminate\Validation\Rules\Password; // Import for Password rules
use Illuminate\Support\Facades\Validator; // For validation

class RegisterController extends Controller
{
    // Show registration form
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'seller_type' => ['required', 'string', 'in:private,dealership,broker,import_export,agent'],
            'password' => ['required', 'confirmed', Password::defaults()], // Fixed: Array format with import
            'whatsapp' => 'nullable|string|max:15',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'seller_type' => $request->seller_type,
            'whatsapp' => $request->whatsapp,
            'password' => Hash::make($request->password),
        ]);

        // Fire event
        event(new Registered($user));

        // Login immediately
        Auth::login($user);

        // Role-based redirect (same as login logic)
        $nonPrivateTypes = ['broker', 'dealership', 'import_export', 'agent'];
        if (in_array($user->seller_type, $nonPrivateTypes)) {
            return redirect('/dashboard');
        }

        return redirect('/'); // Private को home
    }
}