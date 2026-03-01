<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\personal;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class personalController extends Controller
{
    public function index(){

        $personal = User::where("id", Auth::id())->with("personal")->first();

        if($personal){
           return response()->json([
                "status"  => true,
                "data"    => $personal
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
                "fathers"         => "required",
                "mothers"         => "required",
                "birth"           => "required",
                "gender"          => "required",
                "religion"        => "required",
                "marital"         => "required",
                "nationality"     => "required",
                "nid"             => "required",
                "passport"        => "required",
                "primary_phone"   => "required",
                "scondary_phone"  => "required",
                "contact_email"   => "required",
                "blood"           => "required",
                "height"          => "required",
                "width"           => "required"
            ],[
                "fathers.required"         => "The field is required",
                "mothers.required"         => "The field is required",
                "birth.required"           => "The field is required",
                "gender.required"          => "The field is required",
                "religion.required"        => "The field is required",
                "marital.required"         => "The field is required",
                "nationality.required"     => "The field is required",
                "nid.required"             => "The field is required",
                "passport.required"        => "The field is required",
                "primary_phone.required"   => "The field is required",
                "scondary_phone.required"  => "The field is required",
                "contact_email.required"   => "The field is required",
                "blood.required"           => "The field is required",
                "height.required"          => "The field is required",
                "width.required"           => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }


            if(personal::where("user_id", Auth::user()->id)->count() > 0){
                $personal                   = personal::where('user_id', Auth::user()->id)->first();
                $personal->fathers          = $request->fathers;
                $personal->mothers          = $request->mothers;
                $personal->birth            = $request->birth;
                $personal->gender           = $request->gender;
                $personal->religion         = $request->religion;
                $personal->marital          = $request->marital;
                $personal->nationality      = $request->nationality;
                $personal->nid              = $request->nid;
                $personal->passport         = $request->passport;
                $personal->primary_phone    = $request->primary_phone;
                $personal->scondary_phone   = $request->scondary_phone;
                $personal->contact_email    = $request->contact_email;
                $personal->blood            = $request->blood;
                $personal->height           = $request->height;
                $personal->width            = $request->width;
                $personal->save();
            }else{
                $personal                   = new personal();
                $personal->user_id          = Auth::user()->id;
                $personal->fathers          = $request->fathers;
                $personal->mothers          = $request->mothers;
                $personal->birth            = $request->birth;
                $personal->gender           = $request->gender;
                $personal->religion         = $request->religion;
                $personal->marital          = $request->marital;
                $personal->nationality      = $request->nationality;
                $personal->nid              = $request->nid;
                $personal->passport         = $request->passport;
                $personal->primary_phone    = $request->primary_phone;
                $personal->scondary_phone   = $request->scondary_phone;
                $personal->contact_email    = $request->contact_email;
                $personal->blood            = $request->blood;
                $personal->height           = $request->height;
                $personal->width            = $request->width;
                $personal->save();
            }

        
            if($personal){
               $data = User::where("id", Auth::id())->with("personal")->first();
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
