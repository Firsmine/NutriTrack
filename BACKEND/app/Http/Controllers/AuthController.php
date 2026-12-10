<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request){
        $data = $request->validate([
            'email'=>'required|email|exists:users,email',
            'password'=>'required|string|min:6'
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
            'status'=>'Error',
            'message'=>'Unauthenticated'
        ], 200);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=>'Success',
            'message'=>'Login successful',
            'data'=>array_merge($user->toArray(), ['token'=>$token])
        ], 200);
    }
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>'Success',
            'message'=>'Logout successful',
        ], 200);
    }
}
