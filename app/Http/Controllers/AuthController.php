<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;
use App\Models\LoginHistory;

class AuthController extends Controller
{


    public function apiLogin(Request $request)
    {
        $request->validate([
            'gov_id' => 'nullable|digits:12|required_without:email',
            'email' => 'nullable|email|required_without:gov_id',
            'password' => 'required|string',
        ]);

        $credentialType = $request->filled('email') ? 'email' : 'gov_id';
        Log::info('API Login attempt', [$credentialType => $request->{$credentialType}]);

        // Find user based on credential type
        if ($credentialType === 'email') {
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                // Try decryption fallback for email
                foreach (User::cursor() as $candidate) {
                    $raw = $candidate->getRawOriginal('email');
                    if (empty($raw)) continue;
                    try {
                        $value = Crypt::decryptString($raw);
                    } catch (\Throwable $e) {
                        $value = $raw;
                    }
                    if ($value === $request->email && Hash::check($request->password, $candidate->password)) {
                        $user = $candidate;
                        break;
                    }
                }
            }
        } else {
            $user = User::where('gov_id', $request->gov_id)->first();
            if (!$user) {
                foreach (User::cursor() as $candidate) {
                    $raw = $candidate->getRawOriginal('gov_id');
                    if (empty($raw)) continue;
                    try {
                        $value = Crypt::decryptString($raw);
                    } catch (\Throwable $e) {
                        $value = $raw;
                    }
                    if ($value === $request->gov_id && Hash::check($request->password, $candidate->password)) {
                        $user = $candidate;
                        break;
                    }
                }
            }
        }

        if (!$user) {
            Log::error('Login failed: User not found', [
                $credentialType => $request->{$credentialType},
                'total_users' => User::count(),
            ]);
            // Record failed login attempt
            LoginHistory::create([
                'user_id' => null,
                'email' => $credentialType === 'email' ? $request->email : null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'success' => false,
            ]);
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        Log::info('User found', ['user_id' => $user->id, $credentialType => $request->{$credentialType}]);

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            Log::error('Password mismatch', [
                'user_id' => $user->id,
                'password_hash' => $user->password
            ]);
            // Record failed login attempt
            LoginHistory::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'success' => false,
            ]);
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        Log::info('Password verified, creating token', ['user_id' => $user->id]);

        // Record successful login
        LoginHistory::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'success' => true,
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 200);
    }

    public function apiRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'gov_id' => 'required|digits:12|unique:users,gov_id',
            'phone_number' => 'nullable|digits:11|unique:users,phone_number',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Log::info('API Register attempt', ['gov_id' => $request->gov_id, 'name' => $request->name]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'gov_id' => $request->gov_id,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
        ];

        Log::info('Creating user with data', $userData);

        $user = User::create($userData);

        Log::info('User created successfully', ['user_id' => $user->id, 'gov_id' => $user->gov_id]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);
    }

  



}
