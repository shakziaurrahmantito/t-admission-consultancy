<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\jobpost;
use Auth;

class jobpostController extends Controller
{
    public function index(){

        $jobpost = jobpost::where("user_id", Auth::user()->id)->get();

        if($jobpost){
           return response()->json([
                "status"  => true,
                "data"    => $jobpost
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
                "title"           => "required",
                "salary"          => "required",
                "vacancy"         => "required",
                "skills"          => "required",
                "responsibility"  => "required",
                "requirement"     => "required",
                "category"        => "required",
                "education"       => "required",
                "experience"      => "required",
                "place"           => "required",
                "employment"      => "required",
                "gender"          => "required",
                "job_location"    => "required",
                "date_line"       => "required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }


            $jobpost                    = new jobpost();
            $jobpost->user_id           = Auth::user()->id;
            $jobpost->title             = $request->title;
            $jobpost->salary            = $request->salary;
            $jobpost->vacancy           = $request->vacancy;
            $jobpost->skills            = $request->skills;
            $jobpost->responsibility    = $request->responsibility;
            $jobpost->requirement       = $request->requirement;
            $jobpost->category          = $request->category;
            $jobpost->education         = $request->education;
            $jobpost->experience        = $request->experience;
            $jobpost->vacancy           = $request->vacancy;
            $jobpost->place             = $request->place;
            $jobpost->employment        = $request->employment;
            $jobpost->gender            = $request->gender;
            $jobpost->job_location      = $request->job_location;
            $jobpost->date_line         = $request->date_line;
            $jobpost->save();

            if($jobpost){
               $data = jobpost::orderby("id", "DESC")->get();
               return response()->json([
                    "status"  => true,
                    "data"    => $data
                ], 201);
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
                "title"           => "required",
                "salary"          => "required",
                "vacancy"         => "required",
                "skills"          => "required",
                "responsibility"  => "required",
                "requirement"     => "required",
                "category"        => "required",
                "education"       => "required",
                "experience"      => "required",
                "place"           => "required",
                "employment"      => "required",
                "gender"          => "required",
                "job_location"    => "required",
                "date_line"       => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if(jobpost::find($request->id)){
                $jobpost                    = jobpost::where("user_id", Auth::id())
                                                ->where("id", $request->id)
                                                ->find($request->id);
                $jobpost->title             = $request->title;
                $jobpost->salary            = $request->salary;
                $jobpost->vacancy           = $request->vacancy;
                $jobpost->skills            = $request->skills;
                $jobpost->responsibility    = $request->responsibility;
                $jobpost->requirement       = $request->requirement;
                $jobpost->category          = $request->category;
                $jobpost->education         = $request->education;
                $jobpost->experience        = $request->experience;
                $jobpost->vacancy           = $request->vacancy;
                $jobpost->place             = $request->place;
                $jobpost->employment        = $request->employment;
                $jobpost->gender            = $request->gender;
                $jobpost->job_location      = $request->job_location;
                $jobpost->date_line         = $request->date_line;
                $jobpost->save();

                if($jobpost){
                   return response()->json([
                        "status"  => true,
                        "data"    => $jobpost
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
        $jobpost = jobpost::where("user_id", Auth::id())
                    ->where("id", $request->id)
                    ->find($request->id);
                    
        if($jobpost){
            $jobpost->delete();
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
