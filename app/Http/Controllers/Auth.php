<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class Auth extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => null,
            'message' => 'Auth controller index',
        ], 200);
    }

    /**
     * signup
     */
    public function create(Request $request)
    {
        // validate request
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $password = Hash::make($request->password);

        //check user already exist or not
        $Existing_user = User::where('email', $request->email)->first();

        if ($Existing_user && $Existing_user->email_verified_at !== null) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'User already exists',
            ], 409);
        } else if ($Existing_user && $Existing_user->email_verified_at === null) {

            $Existing_user->name = $request->name;
            $Existing_user->password = $password;
            $Existing_user->phone = $request->phone ?? null;
            $Existing_user->address = $request->address ?? null;
            $Existing_user->save();

            $user = $Existing_user;
        } else {
            // create user
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = $password;
            $user->phone = $request->phone ?? null;
            $user->address = $request->address ?? null;
            $user->save();
        }

        // generate otp
        $otp = rand(100000, 999999);

        Mail::to($user->email)->queue(new EmailVerification($otp, $user->name));

        return response()->json([
            'status' => true,
            'data' => $user,
            'message' => 'User created successfully',
        ], 201);
    }

    /**
     *login
     */
    public function login(Request $request)
    {
        //validate request
        $validated = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8'
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $isValidate = FacadesAuth::attempt($validated->validated());

        if (!$isValidate) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'data' => [
                "user" => $user,
                'token' => $token
            ],
            'message' => 'User logged in successfully',
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
