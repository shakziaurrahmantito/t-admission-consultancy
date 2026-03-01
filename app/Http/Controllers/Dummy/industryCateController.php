<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\industry_cat;
use Validator;

class industryCateController extends Controller
{
    public function index(Request $request){
        
        if(industry_cat::count() > 0){
            $industry_cat = industry_cat::where("industrie_id", $request->industrie_id)->get();
            return response()->json([
                "status"        => true,
                "data"         => $industry_cat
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
                "*.name"   => "required|unique:industry_cats"
            ],[
                "*.name.required"   => "The field is required",
                "*.name.unique"     => "Data already exists."
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
                $industry_cat                   = new industry_cat();
                $industry_cat->name             = $value['name'];
                $industry_cat->industrie_id     = $value['industrie_id'];
                $industry_cat->save();
            }

            if($industry_cat){
               $data = industry_cat::orderby("id", "DESC")->get();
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
            "name"   => "required|unique:industry_cats,name,".$request->id
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(industry_cat::find($request->id)){
                $industry_cat                   = industry_cat::find($request->id);
                $industry_cat->name             = $request->name;
                $industry_cat->industrie_id     = $request->industrie_id;
                $industry_cat->status           = $request->status;
                $industry_cat->save();
                if($industry_cat){
                   return response()->json([
                        "status"  => true,
                        "data"    => $industry_cat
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
        $industry_cat = industry_cat::find($request->id);
        if($industry_cat){
            $industry_cat->delete();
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
