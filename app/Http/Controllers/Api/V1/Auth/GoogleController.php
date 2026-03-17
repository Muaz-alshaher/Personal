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
    return Socialite::driver('google')->stateless()->with(['prompt' => 'select_account'])->redirect();
}

public function callback()
{
    // 🔹 استخدام stateless هنا أيضًا
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::updateOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'password' => Hash::make(Str::random(16)),
        ]
    );

    Auth::login($user);

    // إنشاء توكن
    $token = $user->createToken('auth_token')->plainTextToken;

    // 🔹 تشفير التوكن قبل إضافته في URL
    $encodedToken = urlencode($token);

    // 🔹 إعادة التوجيه إلى الفرونت بشكل آمن
    return redirect("https://phenomenal-kringle-875f7a.netlify.app/redirect.html?token={$encodedToken}");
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
