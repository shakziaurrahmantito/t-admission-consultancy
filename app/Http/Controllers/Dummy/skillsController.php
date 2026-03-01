<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\skill;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class skillsController extends Controller
{
    public function index(){

        $skill = skill::where("user_id", Auth::user()->id)->get();

        if($skill){
           return response()->json([
                "status"  => true,
                "data"    => $skill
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
                "*.name"            => "required",
            ],[
                "*.name.required"   => "The field is required",
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $key => $value) {
                $skill              = new skill();
                $skill->user_id     = Auth::user()->id;
                $skill->name        = $value['name'];
                $skill->save();
            }

            if($skill){
               $data = $skill::orderby("id", "DESC")->get();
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
            "name"            => "required",
        ],[
            "name.required"   => "The field is required",
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(skill::find($request->id)){

                $skill              = skill::find($request->id);
                $skill->name        = $request->name;
                $skill->status      = $request->status;
                $skill->save();

                if($skill){
                   return response()->json([
                        "status"  => true,
                        "data"    => $skill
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
        $skill = skill::find($request->id);
        if($skill){
            $skill->delete();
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
