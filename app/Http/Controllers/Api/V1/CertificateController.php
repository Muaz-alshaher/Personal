<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function storeCertificate(Request $request) {
        $certificateValidated = $request->validate(
            [
                'name'=>'required|string',
                'issuer'=>'required|string',
                'year'=>'required|integer|digits:4|min:1900|max:'.now()->year,
            ]
        );
        $certificate = new Certificate();
        $certificate->name = $certificateValidated['name'];
        $certificate->issuer = $certificateValidated['issuer'];
        $certificate->year = $certificateValidated['year'];
        $certificate->save();
        return response()->json(
            [
                'message'=>'store certificate successfuly',
                'certificate'=>$certificate
            ],
            201
        );
    }

    public function updateCertificate(Request $request,$id) {
        $certificate = Certificate::findOrFail($id);
        if($request->name) {
            $certificate->name = $request->name;
        }
        if($request->issuer) {
            $certificate->issuer = $request->issuer;
        }
        if($request->year) {
            $certificate->year = $request->year;
        }
        $certificate->save();
        return response()->json(
            [
                'message'=>'update certificate successfuly',
                'certificate'=>$certificate
            ],
            200
        );
    }
}
