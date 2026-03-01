<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\education;
use Auth;

class educationController extends Controller
{
    public function index(){

        $education = education::where("user_id", Auth::user()->id)->get();

        if($education){
           return response()->json([
                "status"  => true,
                "data"    => $education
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
                "*.exam"        => "required",
                "*.year"        => "required",
                "*.board"       => "required",
                "*.group"       => "required",
                "*.institute"   => "required",
                "*.result"      => "required",
            ],[
                "*.exam.required"            => "The field is required",
                "*.year.required"            => "The field is required",
                "*.board.required"           => "The field is required",
                "*.group.required"           => "The field is required",
                "*.institute.required"       => "The field is required",
                "*.result.required"          => "The field is required",
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
                $education              = new education();
                $education->user_id     = Auth::user()->id;
                $education->exam        = $value['exam'];
                $education->year        = $value['year'];
                $education->board       = $value['board'];
                $education->group       = $value['group'];
                $education->institute   = $value['institute'];
                $education->result      = $value['result'];
                $education->out_of_gpa  = $value['out_of_gpa'];
                $education->save();
            }

            if($education){
               $data = $education::orderby("id", "DESC")->get();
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
            "exam"        => "required",
            "year"        => "required",
            "board"       => "required",
            "group"       => "required",
            "institute"   => "required",
            "result"      => "required",
            "out_of_gpa"  => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(education::find($request->id)){
                $education              = education::find($request->id);
                $education->user_id     = Auth::user()->id;
                $education->exam        = $request->exam;
                $education->year        = $request->year;
                $education->board       = $request->board;
                $education->group       = $request->group;
                $education->institute   = $request->institute;
                $education->result      = $request->result;
                $education->out_of_gpa  = $request->out_of_gpa;
                $education->status      = $request->status;
                $education->save();

                if($education){
                   return response()->json([
                        "status"  => true,
                        "data"    => $education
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
        $education = education::find($request->id);
        if($education){
            $education->delete();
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
