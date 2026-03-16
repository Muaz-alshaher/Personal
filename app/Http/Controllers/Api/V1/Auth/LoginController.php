<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function Login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|max:8',
        ]);


        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $user = new User();
            $user->name = 'admin';
            $user->email = $credentials['email'];
            $user->password = Hash::make($credentials['password']);
            $user->role = 'admin';
            $user->save();

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Admin user created and logged in successfully',
                'access_token' => $token,
                'token_type' => 'Bearer',
            ]);
        } else {
            if (Auth::attempt($credentials)) {

                $user = Auth::user();
                if($user->two_factor_enabled){
                    return response()->json(['requires_2fa'=>true,
                                             'user_id'=>$user->id], 200);
                }
                $token = $admin->createToken('auth_token')->plainTextToken;

                return response()->json([
                    'message' => 'Login successful',
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ]);
            }

            return response()->json(['message' => 'Invalid credentials'], 401);
        }
    }

    public function Logout(Request $request){

        $request->user()->tokens()->where('id', $request->user()
            ->currentAccessToken()?->id)->delete();

        return response()->json(['message' => __('auth.logout-user')], 200);
    }
}
