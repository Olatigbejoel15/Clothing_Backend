<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function signup(Request $request){

        //Validate User
        $request -> validate ([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6'
        ]);

        // Create User
        $user = User::create ([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password) //Hashes Password
        ]);

        // Return Json Response
        return response() -> json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    public function login (Request $request){
        //Validate request
        $request -> validate ([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();

        // If user does not exist or password is incorrect
        if(!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
                'error' => 'Invalid credentials'
            ], 401);
        }

        //Create Token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Return Json Response
        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user
        ]);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
