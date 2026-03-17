<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->with(['prompt' => 'select_account'])->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(16)),
            ]
        );

        // Create Sanctum token for API access
       // $token = $user->createToken('google-login-token')->plainTextToken;

        Auth::login($user);

        $token = $user->createToken('auth_token')->plainTextToken;
        // return response()->json(
        //     [
        //         'token'=>$token
        //     ],
        //     200
        // );
    return redirect("https://luminous-zabaione-4fce7b.netlify.app/product?token={$token}");
     //return redirect('http://127.0.0.1:8080/product');//
    }
    public function get_user() {
        $users = User::all();
        return response()->json(
            [
                'users'=>$users
            ],
            200
        );
    }
}
