<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cv;

class CvController extends Controller
{
    public function storeCv(Request $request) {
        $cvValidated = $request->validate(
            [
                'name'=>'required|string',
                'email'=>'required|email',
                'phone'=>'required|string|min:10|max:13',
                'image'=>'required|image|mimes:jpeg,jpg,png,gif|max:2048',
                'job_title'=>'required|string',
                'summary'=>'required|string'
            ]
        );
        $cv = new Cv();
        $cv->name = $cvValidated['name'];
        $cv->email = $cvValidated['email'];
        $cv->phone = $cvValidated['phone'];
        $cv->job_title = $cvValidated['job_title'];
        $cv->summary = $cvValidated['summary'];
        if($request->hasFile('image')) {
            $path_image = $request->file('image')->store('image/cv','public');
            $cv->image = $path_image;
        }
        $cv->save();
        return response()->json(
            [
                'message'=>'store cv successfuly',
                'cv'=>$cv
            ],
            201
          );
    }

    public function updateCv(Request $request,$id) {
        $cv = Cv::findOrFail($id);
        if($request->name) {
            $cv->name = $request->name;
        }
        if($request->email) {
            $cv->email = $request->email;
        }
          if($request->phone) {
            $cv->phone = $request->phone;
        }
          if($request->job_title) {
            $cv->job_title = $request->job_title;
        }
          if($request->summary) {
            $cv->summary = $request->summary;
        }
         if($request->hasFile('image')) {
            $path_image = $request->file('image')->store('image/cv','public');
            $cv->image = $path_image;
        }
        $cv->save();
        return response()->json(
            [
                'message'=>'update cv successfuly',
                'cv'=>$cv
            ],
            200
        );
    }

    public function deleteCv($id) {
        $cv = Cv::findOrFail($id);
        $cv->delete();
        return response()->json(
            [
                'message'=>'delete cv successfuly'
            ],
            200
        );
    }
}
