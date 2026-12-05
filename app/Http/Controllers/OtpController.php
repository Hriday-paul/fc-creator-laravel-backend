<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerification;
use App\Mail\ForgotOtp;
use App\Models\Otp;
use App\Models\password_reset_tokens as PasswordReset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OtpController extends Controller
{
    // send verify otp email
    public function ReqVerifyOtp(string $email, string $name)
    {

        //check have already otp record or not
        $otpRecord = Otp::where('email', $email)->where('type', 'email_verification')->first();

        // generate otp
        $otp = rand(100000, 999999);
        $hashOtp = Hash::make($otp);

        if ($otpRecord) {
            //save the record into db
            $otpRecord->email = $email;
            $otpRecord->otp = $hashOtp;
            $otpRecord->type = "email_verification";
            $otpRecord->expires_at = now()->addMinutes(10);
            $otpRecord->save();
        } else {
            $otpRecord = new Otp();
            $otpRecord->email = $email;
            $otpRecord->otp = $hashOtp;
            $otpRecord->type = "email_verification";
            $otpRecord->expires_at = now()->addMinutes(10);
            $otpRecord->save();
        }

        Mail::to($email)->queue(new EmailVerification($otp, $name));

        return;
    }

    public function verifyEmailOtp(Request $request)
    {
        // validate request

        $validated = Validator::make(request()->all(), [
            'email' => 'required|string|email|max:255',
            'otp' => 'required|string|max:6',
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $otpRecord = Otp::where('email', $request->email)->where('type', 'email_verification')->orderBy('created_at', 'desc')->first();

        if (!$otpRecord) {
            return response()->json([
                'status' => false,
                'message' => 'No OTP record found for this email.',
            ], 404);
        }

        if (now()->greaterThan($otpRecord->expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP has expired.',
            ], 400);
        }

        if (!Hash::check($request->otp, $otpRecord->otp)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.',
            ], 400);
        }

        //mark verifiedAt on user table
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
        }

        //remove the otp record after successful verification
        $otpRecord->delete();

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully.',
        ]);
    }

    public function ReqResetOtp(string $email, string $name)
    {

        //check have already otp record or not
        $otpRecord = Otp::where('email', $email)->where('type', 'password_reset')->first();

        // generate otp
        $otp = rand(100000, 999999);
        $hashOtp = Hash::make($otp);

        if ($otpRecord) {
            //save the record into db
            $otpRecord->email = $email;
            $otpRecord->otp = $hashOtp;
            $otpRecord->type = "password_reset";
            $otpRecord->expires_at = now()->addMinutes(10);
            $otpRecord->save();
        } else {
            $otpRecord = new Otp();
            $otpRecord->email = $email;
            $otpRecord->otp = $hashOtp;
            $otpRecord->type = "password_reset";
            $otpRecord->expires_at = now()->addMinutes(10);
            $otpRecord->save();
        }

        Mail::to($email)->queue(new ForgotOtp($otp, $name));

        return;
    }

    public function verifyPasswordResetOtp(Request $request){
        // validate request
        $validated = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'otp' => 'required|string|max:6',
        ]);

        if ($validated->fails()) {
            $firstError = collect($validated->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
                'errors' => $validated->errors(),
            ], 422);
        }

        $otpRecord = Otp::where('email', $request->email)->where('type', 'password_reset')->orderBy('created_at', 'desc')->first();

        if (!$otpRecord) {
            return response()->json([
                'status' => false,
                'message' => 'No OTP record found for this email.',
            ], 404);
        }

        if (now()->greaterThan($otpRecord->expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP has expired.',
            ], 400);
        }

        if (!Hash::check($request->otp, $otpRecord->otp)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.',
            ], 400);
        }

        //generate a temporary token for password reset
        $plainToken = Str::random(64);
        $hashedToken = Hash::make($plainToken);

        $resetRecord = PasswordReset::where('email', $request->email)->first();
        //save the hashed token in the reset token record for later verification
        if ($resetRecord) {
            $resetRecord->email = $request->email;
            $resetRecord->token = $hashedToken;
            $resetRecord->expires_at = now()->addMinutes(10);
            $resetRecord->save();
        } else {
            $resetRecord = new PasswordReset();
            $resetRecord->email = $request->email;
            $resetRecord->token = $hashedToken;
            $resetRecord->expires_at = now()->addMinutes(10);
            $resetRecord->save();
        }

        //remove the otp record after successful verification
        $otpRecord->delete();

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully.',
            'data' => $plainToken,
        ]);
    }
}
