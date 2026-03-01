<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Auth;

class homeController extends Controller
{

    // public function loginUserData(){

    //     $user = null;

    //     if(Auth::user()->user_type == "holder"){
    //         $user = User::with("companyDetails","address.division", "address.district", "address.upazila","jobpost")->find(Auth::id());
    //     }else if(Auth::user()->user_type == "seeker"){
    //         $user = User::with("personal","career","communication","language","skill","experience","certification","training","education",

    //             "address.division", "address.district", "address.upazila")->find(Auth::id());
    //     }else{
    //         $user = User::find(Auth::id());
    //     }


    //     if($user){
    //        return response()->json([
    //             "status"  => true,
    //             "data"    => $user
    //         ], 200);
    //     }else{
    //         return response()->json([
    //             "status"  => false,
    //             "data"    => null
    //         ], 400);
    //     }
    // }    


    public function user_list(Request $request){

        if(isset($request->user_type)){
            $user = User::where("user_type", $request->user_type)->orderby("id", "DESC")->get();
        }else{
            $user = User::orderby("id", "DESC")->get();
        }

        
        if($user){
           return response()->json([
                "status"  => true,
                "data"    => $user
            ], 200);
        }else{
            return response()->json([
                "status"  => false
            ], 400);
        }
    }    

    public function passingYears(Request $request){
        $array = [];
        for ($i=1960; $i <= date("Y"); $i++) { 
            array_unshift($array, $i);
        }

        if(count($array) > 0){
            return response()->json([
                "status" => true,
                "data"   => $array
            ], 200);
        }else{
            return response()->json([
                "status" => false
            ], 400);
        }
    }

    // public function userStatus(Request $request){

    //     $user = User::where("id", $request->id)->first();

    //     if($user){
    //         $user->status = $request->status;
    //         $user->save();
    //         return response()->json([
    //             "status"  => true,
    //             "data"    => $user
    //         ], 200);
    //     }else{
    //         return response()->json([
    //             "status"  => false
    //         ], 400);
    //     }
    // }

    public function users(Request $request){

        $user = null;

        if(Auth::user()->user_type == "admin"){
            $user = User::where("id", Auth::id())->first();
        }else if(Auth::user()->user_type == "student"){
            $user = User::with("personal", "education", "attach", "selectUniversity")->where("id", Auth::id())->first();
        }else if(Auth::user()->user_type == "agency"){
            $user = User::with("agencyDetails")->where("id", Auth::id())->first();
        }

        if($user){
            return response()->json([
                "status"  => true,
                "data"    => $user
            ], 200);
        }else{
            return response()->json([
                "status"  => false
            ], 400);
        }
    }    


    public function user_specific(Request $request){

        $user = null;

        if(User::where("id", $request->id)->count() > 0 ){
            $user = User::where("id", $request->id)->first();
            if($user->user_type == "admin"){
                $user = User::where("id", $request->id)->first();
            }else if($user->user_type == "student"){
                $user = User::with("personal", "education", "attach", "selectUniversity")->where("id", $request->id)->first();
            }else if($user->user_type == "agency"){
                $user = User::with("agencyDetails")->where("id", $request->id)->first();
            }
        }

        
        if($user){
            return response()->json([
                "status"  => true,
                "data"    => $user
            ], 200);
        }else{
            return response()->json([
                "status"  => false
            ], 400);
        }
    }
    
    public function user_status(Request $request){

        if($request->isMethod("get")){
            
            $user               = User::find($request->id);
            $user->status       = $user->status == 1 ? 0 : 1;
            $user->save();

            foreach ($user->tokens()->where("tokenable_id", $user->id)->get() as $value) {
                $user->tokens()->where("id", $value->id)->delete();
            }


            if($user){
                return response()->json([
                    "status"        => true,
                    "users"         => User::find($user->id)
                ], 200);
            }else{
                return response()->json([
                    "status" => false
                ], 400);
            }

        }
    }




}
