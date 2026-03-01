<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class categoryController extends Controller
{
    public function categorey_list(){
        if(category::count() > 0){
            $category = category::orderby("name","ASC")->get();
            return response()->json([
                "status"        => true,
                "data"         => $category
            ], 200); 
        }else{
            return response()->json([
                "status"        => true,
                "data"         => null
            ], 200); 
        }
    }

    public function insert(Request $request){

        if($request->isMethod('post')){
            $valid = Validator::make($request->all(),[
                "*.name"   => "required|unique:categories",
            ],[
                "*.name.required"   => "The field is required",
                "*.name.unique"   => "Data already exists."
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
                $category               = new category();
                $category->parent       = $value['parent'];
                $category->name         = $value['name'];
                $category->slug         = Str::slug($value['name']);
                $category->description  = $value['description'];
                if(isset($value['image'])){
                    $file = $value['image'];
                    $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $category->image    = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                }
                $category->save();
            }

            if($category){
               $data = category::orderby("id", "DESC")->get();
               return response()->json([
                    "status"  => true,
                    "data"    => $data
                ], 200);
            }else{
                return response()->json([
                    "status"  => false,
                    "data"    => null
                ], 400);
            }
        }

    }


    public function update(Request $request){

        $valid = Validator::make($request->all(),[
            "name"   => "required|unique:categories,name,".$request->id
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(category::find($request->id)){
                $category               = category::find($request->id);
                $category->name         = $request->name;
                $category->parent       = $request->parent;
                $category->slug         = Str::slug($request->name);
                $category->description  = $request->name;
                $category->status       = $request->status;
                if(isset($request->image)){
                    if(pathinfo($category->image)['basename'] != ""){
                        @unlink("images/".pathinfo($category->image)['basename']);
                    }
                    $file = $request->image;
                    $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $category->image    = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                }
                $category->save();
                if($category){
                   return response()->json([
                        "status"  => true,
                        "data"    => $category
                    ], 200);
                }
            }else{
                return response()->json([
                    "status"  => false,
                    "data"    => null
                ], 400);
            }
        }

    }

    public function delete(Request $request){
        $category = category::find($request->id);
        if($category){
            $category->delete();
            return response()->json([
                "status"  => true,
            ], 200);
        }else{
            return response()->json([
                "status"  => false,
            ], 400);
        }
    }




}
