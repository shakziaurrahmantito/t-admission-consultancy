<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\career;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class careerController extends Controller
{
    public function index(){

        $career = career::where("user_id", Auth::user()->id)->first();

        if($career){
           return response()->json([
                "status"  => true,
                "data"    => $career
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
                "object"          => "required",
                "present_salary"  => "required",
                "expected_salary" => "required"
            ],[
                "object.required"            => "The field is required",
                "present_salary.required"    => "The field is required",
                "expected_salary.required"   => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }


            if(career::where("user_id", Auth::id())->count() > 0){
                $career                     = career::where("user_id", Auth::id())->first();
                $career->object             = $request->object;
                $career->present_salary     = $request->present_salary;
                $career->expected_salary    = $request->expected_salary;
                $career->save();
            }else{
                $career                     = new career();
                $career->user_id            = Auth::user()->id;
                $career->object             = $request->object;
                $career->present_salary     = $request->present_salary;
                $career->expected_salary    = $request->expected_salary;
                $career->save();
            }


            if($career){
               $data = career::where("user_id", Auth::id())->first();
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

}
