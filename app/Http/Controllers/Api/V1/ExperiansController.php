<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Experians;

class ExperiansController extends Controller
{
      public function storeExperians(Request $request) {
        $experiansValidated = $request->validate(
            [
                'company_name' => 'required|string',
                'position' => 'required|string',
                'start_date'=>'required|date',
                'description'=>'required|string'
            ]
        );
        $experians = new Experians();
        $experians->company_name = $experiansValidated['company_name'];
        $experians->position = $experiansValidated['position'];
        $experians->start_date = $experiansValidated['start_date'];
        $experians->description = $experiansValidated['description'];
        $experians->save();
        return response()->json(
            [
                'message'=>'store experians successfuly',
                'experians'=>$experians
            ],
            201
        );
    }

    public function updateExperians(Request $request,$id) {
         $experians = Experians::findOrFail($id);
        if($request->company_name) {
            $experians->company_name = $request->company_name;
        }
        if($request->position) {
            $experians->position = $request->position;
        }
          if($request->start_date) {
            $experians->start_date = $request->start_date;
        }
          if($request->description) {
            $experians->description = $request->description;
        }
        $experians->save();
        return response()->json(
            [
                'message'=>'update experians successfuly',
                'experians'=>$experians
            ],
            200
        );
    }

    public function deleteExperians($id) {
        $experians = Experians::findOrFail($id);
        $experians->delete();
        return response()->json(
            [
                'message'=>'delete experians successfuly'
            ],
            200
        );
    }
}
