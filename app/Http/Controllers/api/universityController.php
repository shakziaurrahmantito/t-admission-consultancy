<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\university;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class universityController extends Controller
{
    public function index(){
        $university = university::orderBy("id", "DESC")->get();
        if($university){
           return response()->json([
                "status"  => true,
                "data"    => $university
            ], 200);
        }else{
            return response()->json([
                "status"  => false,
                "data"    => null
            ], 400);
        }
    }

    public function insert(Request $request){

        if($request->isMethod('post')){
            
            $valid = Validator::make($request->all(),[
                "*.name"        => "required|unique:universities",
                "*.address"     => "required",
            ],[
                "*.name.unique" => "The field has already been taken."
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }
            
            $university = false;

            foreach ($request->all() as $key => $value) {
                $university             = new university();
                $university->name       = $value['name'];
                $university->address    = $value['address'];
                if(isset($value['avatar'])){
                    $file = $value['avatar'];

                    $file->move(public_path("images"), substr(md5(time()), 0, 10).$key.".".$file->getClientOriginalExtension());


                    $university->avatar     = "images/".substr(md5(time()), 0, 10).$key.".".$file->getClientOriginalExtension();

                }
                $university->save();
            }

            if($university){
               $data = university::orderby("id", "DESC")->get();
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
            "name"        => "required|unique:universities,name,".$request->id,
            "address"     => "required",
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 400);
        }

        if($request->isMethod('post')){
            if(university::find($request->id)){
                $university              = university::find($request->id);
                $university->name        = $request->name;
                $university->address     = $request->address;

                if(isset($request->avatar)){
                    if(pathinfo($university->avatar)['basename'] != ""){
                        @unlink("images/".pathinfo($university->avatar)['basename']);
                    }
                    $file = $request->avatar;
                    $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $university->avatar     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                }

                $university->status      = $request->status;
                $university->save();
                if($university){
                   return response()->json([
                        "status"  => true,
                        "data"    => $university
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
        $university = university::find($request->id);

        if(pathinfo($university->avatar)['basename'] != ""){
            @unlink("images/".pathinfo($university->avatar)['basename']);
        }

        if($university){
            $university->delete();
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
