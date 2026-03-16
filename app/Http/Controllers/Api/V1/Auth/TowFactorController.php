<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;

class TowFactorController extends Controller
{
    public function enable(Request $request)
    {
        $user = $request->user();
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();
        $user->google2fa_secret =encrypt($secret);
         $user->save();
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );
        return response()->json([
            'qr_code_url' => $qrCodeUrl,
            'secret' => $secret,
        ]);
    }

    public function disable(Request $request)
    {
        $user = $request->user();
        $user->google2fa_secret = null;
        $user->two_factor_enabled = false;
        $user->save();
        return response()->json(['message' => '2FA disabled']);
    }

    public function verify_setup(Request $request)
    {
        $user = $request->user();
        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            decrypt($user->google2fa_secret),
            $request->otp);
        if ($valid) {
            $user->two_factor_enabled = true;
            $user->save();
            return response()->json(['message' => '2FA enabled successfully']);
        } else {
            return response()->json(['message' => 'Invalid OTP'], 422);
        }

    }

    public function login2fa(Request $request)
    {
        $user = User::find($request->user_id);
        if (!$user || !$user->two_factor_enabled) {
            return response()->json(['message' => 'User not found or 2FA not enabled'], 404);
        }
        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey(
            decrypt($user->google2fa_secret),
            $request->otp);
        if ($valid) {
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message' => 'Login successful',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ]);
        } else {
            return response()->json(['message' => 'Invalid OTP'], 401);
        }
    }
}
