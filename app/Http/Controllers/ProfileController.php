<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function store_profile(Request $request) {
        $profileValidated = $request->validate(
            [
                'name'=>'required|string',
                'job'=>'required|string',
                'bio'=>'required|string',
                'image'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]
        );
       $profile = Profile::first();
        if($profile) {
             return response()->json(
                [
                    'message'=>'الملف الشخصي موجود مسبقا'
                ],
                409
            );
        }
        $profile = new Profile();
        $profile->name = $profileValidated['name'];
        $profile->job = $profileValidated['job'];
        $profile->bio = $profileValidated['bio'];
            if ($request->hasFile('image')) {
        // نخزن الصورة مباشرة في public/images/artical
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images/profile'), $imageName);
        $profile->image = 'images/profile/' . $imageName; // نخزن فقط المسار النسبي
    }
        // if($request->hasFile('image')) {
        //     $path_image = $request->file('image')->store('image/profile','public');
        //     $profile->image = $path_image;
        // }
        $profile->save();
        return response()->json(
            [
                'message'=>'store profile successfuly',
                'profile'=>$profile
            ],
            201
        );
    }

    public function update_profile(Request $request) {
        $profile = Profile::first();
        if($request->name) {
            $profile->name = $request->name;
        }
        if($request->job) {
            $profile->job = $request->job;
        }
        if($request->bio) {
            $profile->bio = $request->bio;
        }
         if($request->hasFile('image')) {
            $path_image = $request->file('image')->store('image/profile','public');
            $profile->image = $path_image;
        }
        $profile->save();
        return response()->json(
            [
                'message'=>'update profile successfuly',
                'profile'=>$profile
            ],
            200
        );
    }

    public function show_profile() {
        $profile = Profile::first();
        return response()->json(
            [
                'profile'=>$profile
            ],
            200
        );
    }
 }
