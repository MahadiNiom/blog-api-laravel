<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\Middleware;

class AuthController extends Controller 
{
    //
    public static function middleware()
    {
        return [
            new Middleware('auth:sanctum', except: ['login', 'register']),
        ];
    }



    public function login(Request $request)
    {
        // Logic for user login
        $fields = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $fields['email'])->first();
        if (!$user || !Hash::check($fields['password'], $user->password)) {
            return [
                'message' => 'Invalid credentials'
            ];
        }
        $token = $user->createToken($user->name);
        return [
            'user' => $user,
            'token' => $token->plainTextToken
        ];
    }

    public function register(Request $request)
    {
        // Logic for user registration
        $fields = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        //$fields['password'] = bcrypt($fields['password']);
        $user = User::create($fields);
        $token = $user->createToken($request->name);
        return [
            'user' => $user,
            'token' => $token->plainTextToken
        ];
    }

    public function logout(Request $request)
    {
        // Logic for user logout
        $request->user()->tokens()->delete();
        return [
            'message' => 'Logged out successfully'
        ];
    }

}
