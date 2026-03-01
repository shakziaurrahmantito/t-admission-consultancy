<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\industry;
use Validator;

class industryController extends Controller
{
    public function index(){
        if(industry::count() > 0){
            $industry = industry::get();
            return response()->json([
                "status"        => true,
                "data"         => $industry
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
                "*.name"   => "required|unique:industries"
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
                $industry               = new industry();
                $industry->name         = $value['name'];
                $industry->save();
            }

            if($industry){
               $data = industry::orderby("id", "DESC")->get();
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
            "name"   => "required|unique:industries,name,".$request->id
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(industry::find($request->id)){
                $industry               = industry::find($request->id);
                $industry->name         = $request->name;
                $industry->status       = $request->status;
                $industry->save();
                if($industry){
                   return response()->json([
                        "status"  => true,
                        "data"    => $industry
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
        $industry = industry::find($request->id);
        if($industry){
            $industry->delete();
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
