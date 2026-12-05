<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerification;
use App\Models\password_reset_tokens as PasswordReset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class Auth extends Controller
{
    public OtpController $otpController;
    public function __construct()
    {
        $this->otpController = new OtpController();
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

        //request otp for email verification
        $this->otpController->ReqVerifyOtp($user->email, $user->name);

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

    //resend otp for email verification
    public function resendOtp(Request $request){
        //validate request
        $validated = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'User not found',
            ], 404);
        }

        //check if user is already verified
        if ($user->email_verified_at !== null) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'User already verified',
            ], 400);
        }

        //request otp for email verification
        $this->otpController->ReqVerifyOtp($user->email, $user->name);

        return response()->json([
            'status' => true,
            'data' => null,
            'message' => 'Otp sent successfully',
        ], 200);
    }

    public function forgotPassword(){
        //validate request
        $validated = Validator::make(request()->all(), [
            'email' => 'required|string|email|max:255',
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $user = User::where('email', request()->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'User not found',
            ], 404);
        }

        //request otp for password reset
        $this->otpController->ReqResetOtp($user->email, $user->name);

        return response()->json([
            'status' => true,
            'data' => null,
            'message' => 'Otp sent successfully',
        ], 200);
    }

    //reset password
    public function resetPassword(Request $request){
        //validate request
        $validated = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $resetRecord = PasswordReset::where('email', $request->email)->orderBy('created_at', 'desc')->first();

        if (!$resetRecord) {
            return response()->json([
                'status' => false,
                'message' => 'Permission denied',
            ], 404);
        }

        if (!Hash::check($request->token, $resetRecord->token)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid token',
            ], 400);
        }

        if (now()->greaterThan($resetRecord->expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'Your Session has been expired.',
            ], 400);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        //dlete the reset record after successful password reset
        $resetRecord->delete();

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully',
        ], 200);
    }
}
