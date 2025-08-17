<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        $products = Product::get();

        return ProductResource::collection($products);
        if ($products->isEmpty()){
            return response()->json(['message'=>'no records available'],200);
        }
        else{
            return ProductResource::collection($products);
        }
        
    }

    public function store(Request $req){
        $validator = Validator::make($req->all(), [
            'name'=>'required|string|min:3|max:20',
            'description'=>'required|string|min:3|max:20',
            'price'=>'required|integer',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $product = Product::create($req->only(['name','description','price']));
        // $product = Product::create([
        //     'name'=>$req->name,
        //     'description'=>$req->description,
        //     'price'=>$req->price,

        // ]);

        if(!$product)
            return response()->json(['message'=>'product insertion failed'],200);

        return response()->json([
            'message'=>'product insertion success',
            'data'=>new ProductResource($product)]
            
            ,200);

        // $validated =$req->validate([
        //     'name'=>'required|string|min:3|max:20',
        //     'description'=>'required|string|min:3|max:20',
        //     'price'=>'required|integer',

        // ]);

        
    }

    public function show(Product $product){
        return new ProductResource($product);
        
    }
    public function update(Request $req,Product $product){
        $validator = Validator::make($req->all(), [
            'name'=>'required|string|min:3|max:20',
            'description'=>'required|string|min:3|max:20',
            'price'=>'required|integer',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $product->update($req->only(['name','description','price']));

        // $product->update([
        //     'name'=>$req->name,
        //     'description'=>$req->description,
        //     'price'=>$req->price,

        // ]);

        if(!$product)
            return response()->json(['message'=>'product update failed'],200);

        return response()->json([
            'message'=>'product update success',
            'data'=>new ProductResource($product)]
            
            ,200);
        
    }

    public function destroy(Product $product){
        if($product->delete()){
            return response()->json(['message'=>'product deletion success'],204);
        }
        return response()->json(['message'=>'product deletion failed'],500);
    }
}
