<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;
use App\Models\training;

class trainingController extends Controller
{
    public function index(){

        $training = training::where("user_id", Auth::user()->id)->get();

        if($training){
           return response()->json([
                "status"  => true,
                "data"    => $training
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
                "*.title"       => "required",
                "*.covered"     => "required",
                "*.year"        => "required",
                "*.institute"   => "required",
                "*.duration"    => "required",
                "*.location"    => "required"
            ],[
                "*.title.required"          => "The field is required",
                "*.covered.required"        => "The field is required",
                "*.year.required"           => "The field is required",
                "*.institute.required"      => "The field is required",
                "*.duration.required"       => "The field is required",
                "*.location.required"       => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
                $training             = new training();
                $training->user_id    = Auth::user()->id;
                $training->title      = $value['title'];
                $training->covered    = $value['covered'];
                $training->year       = $value['year'];
                $training->institute  = $value['institute'];
                $training->duration   = $value['duration'];
                $training->location   = $value['location'];
                $training->save();
            }

            if($training){
               $data = $training::orderby("id", "DESC")->get();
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
            "title"       => "required",
            "covered"     => "required",
            "year"        => "required",
            "institute"   => "required",
            "duration"    => "required",
            "location"    => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(training::find($request->id)){
                $training              = training::find($request->id);
                $training->user_id     = Auth::user()->id;
                $training->title       = $request->title;
                $training->covered     = $request->covered;
                $training->year        = $request->year;
                $training->institute   = $request->institute;
                $training->duration    = $request->duration;
                $training->location    = $request->location;
                $training->status      = $request->status;
                $training->save();

                if($training){
                   return response()->json([
                        "status"  => true,
                        "data"    => $training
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
        $training = training::find($request->id);
        if($training){
            $training->delete();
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
