<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //

    function register(Request $request)
    {

        $validateData = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        if ($validateData->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validateData->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        if ($user) {
            return response()->json([
                'statud' => true,
                'message' => 'User created successfully',
                'user' => $user
            ], 200);
        } else {
            return response()->json([
                'message' => 'User not created'
            ], 422);
        }
    }


    function login(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validateData->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validateData->errors()
            ], 422);
        }

        if (auth()->attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = auth()->user();
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'statud' => true,
                'message' => 'User logged in successfully',
                'user' => $user,
                'token' => $token
            ], 200);
        } else {
            return response()->json([
                'message' => 'User not logged in'
            ], 422);
        }
    }


    // logoutapi
    function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'statud' => true,
            'message' => 'User logged out successfully'
        ], 200);
    }


}
