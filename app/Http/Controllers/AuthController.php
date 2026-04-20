<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\LoginLog;

class AuthController extends Controller
{
public function register(Request $request)
{
    try {
        // 1. Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ], [
            'name.required' => 'Name is required',
            'email.email' => 'Enter a valid email',
            'password.min' => 'Password must be at least 6 characters'
        ]);

        // 2. Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // 3. Return response
        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

public function login(Request $request)
{
    // 1. Validate input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6'
    ]);

    // 2. Find user
    $user = User::where('email', $request->email)->first();

    // 3. Check if user exists
    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // 4. Check password
    if (!Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid password'], 401);
    }

    // 5. Create token (ONLY after user is confirmed)
    $token = $user->createToken('auth_token')->plainTextToken;

     // Capture IP and device
   LoginLog::create([
    'user_id' => $user->id,
    'ip_address' => $request->ip(),
    'device' => $request->header('User-Agent')
]);
    // 6. Return response
    return response()->json([
        'message' => 'Login successful',
        'token' => $token,
        'user' => $user
    ]);

   
}

}