<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(request $request)
    {
        $val = $request->validate([
            'username' => 'required',
            'password' => 'required|min:6'
        ]);
        if (Auth::attempt($val)) {
            $user = Auth::user();
            if(!$user){
                return response()->json([
                    'message'=> 'User Not found'
                ],404);
            }
            if ($user->role == 'farmer' && $user->is_active == 1) {
                $token = $user->createToken('token')->plainTextToken;
                return response()->json([
                    "message" => "Login successful",
                    "data" => [
                        "userId" => $user->id,
                        "name" => $user->name,
                        "role" => $user->role,
                        "token" => $token
                    ]
                ], 200);
            }
            return response()->json([
                "message" => "User is not allowed to login"
            ], 403);
        }
        return response()->json([
            "message" => "Invalid username or password"
        ], 401);
    }
}
