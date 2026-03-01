<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Auth;

class homeController extends Controller
{


    public function loginUserData(){

        $user = null;

        if(Auth::user()->user_type == "holder"){
            $user = User::with("companyDetails","address.division", "address.district", "address.upazila","jobpost")->find(Auth::id());
        }else if(Auth::user()->user_type == "seeker"){
            $user = User::with("personal","career","communication","language","skill","experience","certification","training","education",

                "address.division", "address.district", "address.upazila")->find(Auth::id());
        }else{
            $user = User::find(Auth::id());
        }


        if($user){
           return response()->json([
                "status"  => true,
                "data"    => $user
            ], 200);
        }else{
            return response()->json([
                "status"  => false,
                "data"    => null
            ], 400);
        }
    }    


    public function user_list(Request $request){

        return $request->user_type;

        $user = User::where("user_type", $request->user_type)->orderby("id", "DESC")->get();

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

    public function userStatus(Request $request){

        $user = User::where("id", $request->id)->first();

        if($user){
            $user->status = $request->status;
            $user->save();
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




}
