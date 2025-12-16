<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GoogleController extends Controller
{
    /**
     * Handle Google authentication from Gmail API (GIS)
     */
    public function authenticate(Request $request)
    {
        $idToken = $request->token;

        if (!$idToken) {
            return response()->json([
                'error' => 'Missing Google ID token'
            ], 400);
        }

        // Verify token directly with Google servers
        $verify = Http::get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken
        ]);

        if ($verify->failed() || !isset($verify['email'])) {
            return response()->json([
                'error' => 'Invalid Google token'
            ], 401);
        }

        $payload = $verify->json();

        // Check if user exists
        $user = User::where('email', $payload['email'])->first();

        if ($user) {
            // User exists - just log them in
            $token = $user->createToken('api_token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'token'   => $token,
                'user'    => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                ]
            ]);
        }

        // User doesn't exist - create new user
        $name = $payload['name'] ?? 'Google User';
        $baseUsername = $payload['given_name'] ?? explode('@', $payload['email'])[0];

        // Make sure username is unique
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = User::create([
            'name' => $name,
            'username' => $username,
            'email' => $payload['email'],
            'password' => Hash::make(Str::random(16)), // Random password
            'email_verified_at' => now(),
        ]);

        // Issue API token
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'message' => 'Registration successful',
            'token'   => $token,
            'user'    => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
            ]
        ]);
    }
}
