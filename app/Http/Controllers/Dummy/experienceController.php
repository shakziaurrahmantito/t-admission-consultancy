<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\experience;

class experienceController extends Controller
{
    public function index(){

        $experience = experience::where("user_id", Auth::user()->id)->get();

        if($experience){
           return response()->json([
                "status"  => true,
                "data"    => $experience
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
                "*.company"        => "required",
                "*.business"       => "required",
                "*.designation"    => "required",
                "*.department"     => "required",
                "*.responsibility" => "required",
                "*.location"       => "required",
                "*.duration"       => "required"
            ],[
                "*.company.required"        => "The field is required",
                "*.business.required"       => "The field is required",
                "*.designation.required"    => "The field is required",
                "*.department.required"     => "The field is required",
                "*.responsibility.required" => "The field is required",
                "*.location.required"       => "The field is required",
                "*.duration.required"       => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
                $experience                 = new experience();
                $experience->user_id        = Auth::user()->id;

                $experience->company        = $value['company'];
                $experience->business       = $value['business'];
                $experience->designation    = $value['designation'];
                $experience->department     = $value['department'];
                $experience->responsibility = $value['responsibility'];
                $experience->location       = $value['location'];
                $experience->duration       = json_encode($value['duration']);
                $experience->save();
            }


            if($experience){
               $data = $experience::orderby("id", "DESC")->get();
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
            "company"        => "required",
            "business"       => "required",
            "designation"    => "required",
            "department"     => "required",
            "responsibility" => "required",
            "location"       => "required",
            "duration"       => "required"
        ],[
            "company.required"        => "The field is required",
            "business.required"       => "The field is required",
            "designation.required"    => "The field is required",
            "department.required"     => "The field is required",
            "responsibility.required" => "The field is required",
            "location.required"       => "The field is required",
            "duration.required"       => "The field is required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(experience::find($request->id)){
                $experience                 = experience::find($request->id);
                $experience->user_id        = Auth::user()->id;
                $experience->company        = $request->company;
                $experience->business       = $request->business;
                $experience->designation    = $request->designation;
                $experience->department     = $request->department;
                $experience->responsibility = $request->responsibility;
                $experience->location       = $request->location;
                $experience->duration       = json_encode($request->duration);
                $experience->save();

                if($experience){
                   return response()->json([
                        "status"  => true,
                        "data"    => $experience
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
        $experience = experience::find($request->id);
        if($experience){
            $experience->delete();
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
