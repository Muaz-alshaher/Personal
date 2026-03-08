<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conect;

class ConectController extends Controller
{
    public function storeConect(Request $request) {
        $conectValidated = $request->validate(
            [
                'name'=>'required|string',
                'email'=>'string|email',
                'phone'=>'required|string|min:10|max:13',
                'description'=>'required|string',
                'budget'=>'required|integer'
            ]
        );
        $conect = Conect::create($conectValidated);
        return response()->json(
            [
                'message'=>'store conect successfuly',
                'conect'=>$conect
            ],
            201
        );
    }
}
