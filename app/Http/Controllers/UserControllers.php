<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TokenStores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserControllers extends Controller
{
    // POST /api/register
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'user_full_name' => 'required|string|max:100',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'username' => $request->username,
            'user_full_name' => $request->user_full_name,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'data' => $user,
        ], 201);
    }

    // POST /api/login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // generate token manual
        $token = Str::random(64);

        TokenStores::create([
            'token' => $token,
            'expired_at' => Carbon::now()->addDays(7),
        ]);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
        ]);
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader) {
            return response()->json(['message' => 'No token provided'], 400);
        }

        $token = str_replace('Bearer ', '', $authHeader);

        $deleted = TokenStores::where('token', $token)->delete();

        if ($deleted) {
            return response()->json(['message' => 'Logged out successfully']);
        }

        return response()->json(['message' => 'Invalid token'], 400);
    }

}
