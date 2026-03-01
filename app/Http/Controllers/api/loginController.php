<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\companyDetails;
use App\Models\address;
use App\Models\testModel;

class loginController extends Controller
{

    public function user_login(Request $request){
        
        $valid = Validator::make($request->all(),[
            "email"     => "required|email",
            "password"  => "required"
        ]);

        if($valid->fails()){
            return response()->json([
                "status" => false,
                "errors" => $valid->errors()
            ], 400);
        }

        if(User::where("email", $request->email)->count() > 0){
            if(User::where("email", $request->email)->first()->status == 0){
                return response()->json([
                    "status" => false,
                    "errors" => ['inactive' => "Your account is inactive."]
                ], 400);
            }
        }

        if(Auth::attempt(["email" => $request->email, "password" => $request->password], $request->remember)){

            $user = null;

            if(Auth::user()->user_type == "admin"){
                $user = User::where("id", Auth::id())->first();
            }else if(Auth::user()->user_type == "student"){
                $user = User::with("personal", "education", "attach", "selectUniversity")->where("id", Auth::id())->first();
            }else if(Auth::user()->user_type == "agency"){
                $user = User::with("agencyDetails")->where("id", Auth::id())->first();
            }


            $token  = $user->createToken("Vue")->plainTextToken;
            return response()->json([
                "status"        => true,
                "access_token"  => $token,
                "data"         => $user
            ], 200);


        }else{
            return response()->json([
                "status" => false,
                "errors" => ['notMatch' => "Email or password not match!"]
            ], 400);
        }
    }



/*
    Student Registration
*/
    public function student_registration(Request $request){

        if($request->isMethod("post")){
                $valid = Validator::make($request->all(),[
                "name"          => "required",
                "email"         => "required|email|unique:users",
                "password"      => "required"
            ],[
                "name.required"         => "Name is required.",
                "email.required"        => "Email is required.",
                "email.email"           => "Invalid email address.",
                "email.unique"          => "Email already exists.",
                "password.required"     => "Password is required"
            ]);
            if($valid->fails()){
                return response()->json([
                    "status" => false,
                    "errors" => $valid->errors()
                ], 400);
            }

            $user               = new User();
            $user->name         = $request->name;
            $user->email        = $request->email;
            $user->password     = bcrypt($request->password);
            $user->save();

            if(Auth::attempt(["email" => $request->email, "password" => $request->password], $request->remember)){
                $token  = $user->createToken("NextJs")->plainTextToken;
                return response()->json([
                    "status"        => true,
                    "access_token"  => $token,
                    "users"         => User::find($user->id)
                ], 200);
            }else{
                return response()->json([
                    "status" => false
                ], 400);
            }
        }
    }



/*
    Agency Registration
*/

    public function agency_registration(Request $request){

        if($request->isMethod("post")){
                $valid = Validator::make($request->all(),[
                "name"          => "required",
                "email"         => "required|email|unique:users",
                "password"      => "required"
            ],[
                "name.required"         => "Name is required.",
                "email.required"        => "Email is required.",
                "email.email"           => "Invalid email address.",
                "email.unique"          => "Email already exists.",
                "password.required"     => "Password is required"
            ]);

            if($valid->fails()){
                return response()->json([
                    "status" => false,
                    "errors" => $valid->errors()
                ], 400);
            }


            $user               = new User();
            $user->name         = $request->name;
            $user->email        = $request->email;
            $user->password     = bcrypt($request->password);
            $user->user_type    = "agency";
            $user->save();

            if(Auth::attempt(["email" => $request->email, "password" => $request->password], $request->remember)){
                $token  = $user->createToken("NextJs")->plainTextToken;
                return response()->json([
                    "status"        => true,
                    "access_token"  => $token,
                    "users"         => $user
                ], 200);
            }else{
                return response()->json([
                    "status" => false,
                    "errors" => "Somethings else"
                ], 400);
            }

        }
    }



/*
    Admin Registration
*/

    public function admin_registration(Request $request){

        if($request->isMethod("post")){
                $valid = Validator::make($request->all(),[
                "name"          => "required",
                "email"         => "required|email|unique:users",
                "password"      => "required"
            ],[
                "name.required"         => "Name is required.",
                "email.required"        => "Email is required.",
                "email.email"           => "Invalid email address.",
                "email.unique"          => "Email already exists.",
                "password.required"     => "Password is required"
            ]);

            if($valid->fails()){
                return response()->json([
                    "status" => false,
                    "errors" => $valid->errors()
                ], 400);
            }

            $user               = new User();
            $user->name         = $request->name;
            $user->email        = $request->email;
            $user->password     = bcrypt($request->password);
            $user->user_type    = "admin";
            $user->save();

            if(Auth::attempt(["email" => $request->email, "password" => $request->password], $request->remember)){
                $token  = $user->createToken("NextJs")->plainTextToken;
                return response()->json([
                    "status"        => true,
                    "access_token"  => $token,
                    "users"         => User::find($user->id)
                ], 200);
            }else{
                return response()->json([
                    "status" => false,
                    "errors" => "Somethings else"
                ], 400);
            }

        }
    }
    
}
