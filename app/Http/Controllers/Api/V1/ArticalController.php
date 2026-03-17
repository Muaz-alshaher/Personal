<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artical;

class ArticalController extends Controller
{
    public function storeArtical(Request $request) {
        $artialValidated = $request->validate(
            [
            'title'=>'required|string ',
            'content'=>'required|string',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]
        );
        $articles = new Artical();
        $articles->title = $artialValidated['title'];
        $articles->content = $artialValidated['content'];
         if ($request->hasFile('image')) {
        // نخزن الصورة مباشرة في public/images/artical
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images/artical'), $imageName);
        $articles->image = 'images/artical/' . $imageName; // نخزن فقط المسار النسبي
    }
        // if($request->hasFile('image')) {
        //     $artical_image = $request->file('image')->store('image/artical','public');
        //     $articles->image = $artical_image ;
        // }
        $articles->save();
        return response()->json(
            [
                'message'=>'store artical successfuly',
                'articles'=>$articles
            ],
            201
        );
    }

    public function updateArtical(Request $request,$id) {
        $artical = Artical::findOrFail($id);
        if($request->title) {
            $artical->title = $request->title;
        }
        if($request->content) {
            $artical->content = $request->content;
        }
        if($request->hasFile('image')) {
            $path_image = $request->file('image')->store('image/artical','public');
            $artical->image = $path_image;
        }
        $artical->save();
        return response()->json(
            [
                'message'=>'update artical successfuly',
                'artical'=>$artical
            ],
            200
        );
    }

    public function deleteArtical($id) {
        $artical  = Artical::findOrFail($id);
        $artical->delete();
        return response()->json(
            [
                'message'=>'artical deleted successfuly'
            ],
            200
        );
    }

    public function show_article() {
        $articals = Artical::all();
        return response()->json(
            [
                'articals'=>$articals
            ],
            200
        );
    }

    public function latest_articles() {
        $articles = Artical::latest()->take(3)->get();
        return response()->json(
            [
                'articles'=>$articles
            ],
            200
        );
    }
}
