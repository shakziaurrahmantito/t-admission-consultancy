<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class profileController extends Controller
{

    public function profileUpdate(Request $request){

        $user           = Auth::user();
        $user->name     = $request->name;

        if(isset($request->avatar)){
            if(pathinfo($user->avatar)['basename'] != ""){
                @unlink("logo/".pathinfo($user->avatar)['basename']);
            }
            $file = $request->avatar;
            $file->move(public_path("logo"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
            $user->avatar     = "logo/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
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

    public function passwordChange(Request $request){

        $user = Auth::user();

        if(Hash::check($request->old_password, $user->password)){
            $user->password = $request->new_password;
            $user->save();

            foreach ($user->tokens()->where("tokenable_id", $user->id)->get() as $value) {
                if($value->id != $user->currentAccessToken()->id){
                    $user->tokens()->where("id", $value->id)->delete();
                }
            }

                return response()->json([
                    "status"  => true,
                    "data" => ["match" => "password changed"]
                ], 200);
            }else{
                return response()->json([
                    "status"  => false,
                    "data" => ["noMatch" => "password not match"]
                ], 400);
            }

    }

    public function user_logout(){
        
        $user = Auth::user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        if($user){
            return response()->json([
                "status"  => true,
            ], 200);
        }else{
            return response()->json([
                "status"  => false
            ], 400);
        }

    }


}
