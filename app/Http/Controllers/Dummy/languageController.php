<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\language;
use Auth;

class languageController extends Controller
{
    public function index(){

        $language = language::orderby("id", "DESC")->get();

        if($language){
           return response()->json([
                "status"  => true,
                "data"    => $language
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
                "*.name"        => "required|unique:languages",
            ],[
                "*.name.required" => "The field is required",
                "*.name.unique"   => "Data already exists."
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
                $language              = new language();
                $language->user_id     = Auth::user()->id;
                $language->name        = $value['name'];
                $language->save();
            }

            if($language){
               $data = $language::orderby("id", "DESC")->get();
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
            "name"   => "required|unique:languages,name,".$request->id
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(language::find($request->id)){
                $language              = language::find($request->id);
                $language->name        = $request->name;
                $language->status      = $request->status;
                $language->save();

                if($language){
                   return response()->json([
                        "status"  => true,
                        "data"    => $language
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
        $language = language::find($request->id);
        if($language){
            $language->delete();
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
