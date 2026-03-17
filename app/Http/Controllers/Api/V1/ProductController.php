<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function store_product(Request $request)
    {
        $productValidated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'quantity'=>'required|integer'
        ]);

        $product = new Product();
        $product->name = $productValidated['name'];
        $product->description = $productValidated['description'];
        $product->price = $productValidated['price'];
        $product->quantity = $productValidated['quantity'];

        // if ($request->hasFile('image')) {
        //     $imagePath = $request->file('image')->store('image/products', 'public');
        //     $product->image = $imagePath;
        // }
         if ($request->hasFile('image')) {
        // نخزن الصورة مباشرة في public/images/artical
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images/product'), $imageName);
        $product->image = 'images/product/' . $imageName; // نخزن فقط المسار النسبي
    }

        $product->save();

        return response()->json(['message' => 'Product created successfully', 'product' => $product], 201);
    }

    public function show_product()
    {
        $products = Product::all();
        return response()->json(['products' => $products], 200);
    }

    public function product($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json(['product' => $product], 200);
    }

    public function update_product(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

       $productValidated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'quantity'=>'sometimes|integer'
        ]);

        if ($request->has('name')) {
            $product->name = $productValidated['name'];
        }
        if ($request->has('description')) {
            $product->description = $productValidated['description'];
        }
        if ($request->has('price')) {
            $product->price = $productValidated['price'];
        }
        if($request->has('quantity')) {
            $product->quantity = $productValidated['quantity'];
        }
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('image/products', 'public');
            $product->image = $imagePath;
        }

        $product->save();

        return response()->json(['message' => 'Product updated successfully', 'product' => $product], 200);
    }

    public function delete_product($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully'], 200);
    }

    public function search_product(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->orWhere('price', 'like', '%' . $query . '%')
            ->get();

        return response()->json(['products' => $products], 200);
    }



}
