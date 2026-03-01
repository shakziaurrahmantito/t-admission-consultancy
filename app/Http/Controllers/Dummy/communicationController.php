<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\communication;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class communicationController extends Controller
{
    public function index(){

        $communication = communication::where("user_id", Auth::user()->id)->get();

        if($communication){
           return response()->json([
                "status"  => true,
                "data"    => $communication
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
                "*.language_id"   => "required",
                "*.reading"       => "required",
                "*.writing"       => "required",
                "*.speaking"      => "required"
            ],[
                "*.language_id.required"   => "The field is required",
                "*.reading.required"       => "The field is required",
                "*.writing.required"       => "The field is required",
                "*.speaking.required"      => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }


            foreach ($request->all() as $value) {
                $communication                  = new communication();
                $communication->user_id         = Auth::user()->id;
                $communication->language_id     = $value['language_id'];
                $communication->reading         = $value['reading'];
                $communication->writing         = $value['writing'];
                $communication->speaking        = $value['speaking'];
                $communication->save();
            }

            if($communication){
               $data = $communication::orderby("id", "DESC")->get();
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
                "language_id"   => "required",
                "reading"       => "required",
                "writing"       => "required",
                "speaking"      => "required"
            ],[
                "language_id.required"   => "The field is required",
                "reading.required"       => "The field is required",
                "writing.required"       => "The field is required",
                "speaking.required"      => "The field is required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(communication::find($request->id)){
                $communication              = communication::find($request->id);
                $communication->user_id     = Auth::user()->id;
                $communication->language_id     = $request->language_id;
                $communication->reading         = $request->reading;
                $communication->writing         = $request->writing;
                $communication->speaking        = $request->speaking;
                $communication->status          = $request->status;
                $communication->save();

                if($communication){
                   return response()->json([
                        "status"  => true,
                        "data"    => $communication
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
        $communication = communication::find($request->id);
        if($communication){
            $communication->delete();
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
