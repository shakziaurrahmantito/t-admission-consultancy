<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\education;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class profileController extends Controller
{
    public function seekerProfile(Request $request){

        $user           = Auth::user();
        $user->name     = $request->name;

        if(isset($request->avatar)){
            if(pathinfo($user->avatar)['basename'] != ""){
                @unlink("images/".pathinfo($user->avatar)['basename']);
            }
            $file = $request->avatar;
            $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
            $user->avatar     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
        }
        $user->save();
        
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

    public function holderProfile(Request $request){
        
        $user           = Auth::user();
        $user->name     = $request->name;

        if(isset($request->avatar)){
            if(pathinfo($user->avatar)['basename'] != ""){
                @unlink("images/".pathinfo($user->avatar)['basename']);
            }
            $file = $request->avatar;
            $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
            $user->avatar     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
        }
        $user->save();
        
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


}
