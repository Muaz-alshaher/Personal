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
                'budget'=>'required|string'
            ]
        );
        $budgetNumber = match($request->budget) {
        'less-500' => 500,
        '500-1000' => 1000,
        '1000-5000' => 5000,
        'more-5000' => 10000,
    };
        $conect = Conect::create(
            [   'name'=>$conectValidated['name'],
                'email'=>$conectValidated['email'],
                'phone'=>$conectValidated['phone'],
                'description'=>$conectValidated['description'],
                'budget_text' => $conectValidated['budget'],
                'budget_value' => $budgetNumber,
            ]
        );
        return response()->json(
            [
                'message'=>'store conect successfuly',
                'conect'=>$conect
            ],
            201
        );
    }

    public function get_conect() {
        $contacts = Conect::all();
        return response()->json(
            [
                'contacts'=>$contacts
            ],
            200
        );
    }
}
