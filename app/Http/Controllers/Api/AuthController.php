<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    // =========================
    // Register
    // =========================
public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
    ]);

    return response()->json([   
        'message' => 'User registered successfully',
        'user' => $user
    ], 201);
}


    // =========================
    // Login
    // =========================
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $credentials['Status'] = 'مفعل';

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    // =========================
    // Get Auth User
    // =========================
    public function me()
    {
        return response()->json(auth('api')->user());
    }

    // =========================
    // Logout
    // =========================
    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    // =========================
    // Refresh Token
    // =========================
    public function refresh()
    {
        return $this->respondWithToken(auth('api')->refresh());
    }

    // =========================
    // Token Response Format
    // =========================
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60
        ]);
    }
}
