<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\certification;
use Auth;

class certificateController extends Controller
{

    public function index(){

        $certification = certification::where("user_id", Auth::user()->id)->get();

        if($certification){
           return response()->json([
                "status"  => true,
                "data"    => $certification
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
                "*.certificate"   => "required",
                "*.institute"     => "required",
                "*.duration"      => "required"
            ],[
                "*.certificate.required"   => "The field is required",
                "*.institute.required"     => "The field is required",
                "*.duration.required"      => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {

                $certification              = new certification();
                $certification->user_id     = Auth::user()->id;
                $certification->certificate = $value['certificate'];
                $certification->institute   = $value['institute'];
                $certification->duration    = json_encode($value['duration']);
                $certification->save();
            }

            if($certification){
               $data = $certification::orderby("id", "DESC")->get();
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
            "certificate"   => "required",
            "institute"     => "required",
            "duration"      => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(certification::find($request->id)){
                $certification              = certification::find($request->id);
                $certification->user_id     = Auth::user()->id;
                $certification->certificate = $request->certificate;
                $certification->institute   = $request->institute;
                $certification->duration    = $request->duration;
                $certification->status      = $request->status;
                $certification->save();

                if($certification){
                   return response()->json([
                        "status"  => true,
                        "data"    => $certification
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
        $certification = certification::find($request->id);
        if($certification){
            $certification->delete();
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
