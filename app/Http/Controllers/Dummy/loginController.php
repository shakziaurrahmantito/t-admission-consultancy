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

        return testModel::get();

        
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

        if(Auth::attempt(["email" => $request->email, "password" => $request->password], $request->remember)){
            $user   = Auth::user();
            $token  = $user->createToken("NextJs")->plainTextToken;
            return response()->json([
                "status"        => true,
                "access_token"  => $token,
                "users"         => $user
            ], 200);
        }else{
            return response()->json([
                "status" => false,
                "errors" => "Email or password not match!"
            ], 400);
        }
    }



/*
    Seeker Registration
*/
    public function user_registration(Request $request){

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
                    "status" => false,
                    "errors" => "Somethings else"
                ], 400);
            }
        }
    }



/*
    Corporate Registration
*/

    public function corporate_registration(Request $request){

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
            $user->user_type    = "holder";
            $user->save();



            $companyDetails                     = new companyDetails();
            $companyDetails->user_id            = $user->id;
            $companyDetails->size               = $request->size;
            $companyDetails->establishment      = $request->establishment;
            $companyDetails->industry_ids       = $request->industry_ids;
            $companyDetails->description        = $request->description;
            $companyDetails->trade              = $request->trade;
            $companyDetails->rec_agency_number  = $request->rec_agency_number;
            $companyDetails->website            = $request->website;
            $companyDetails->em_name            = $request->em_name;
            $companyDetails->em_phone           = $request->em_phone;
            $companyDetails->em_email           = $request->em_email;
            $companyDetails->em_designation     = $request->em_designation;
            $companyDetails->save();

            $address                = new address();
            $address->user_id       = $user->id;
            $address->country_id    = $request->country_id;
            $address->division_id   = $request->division_id;
            $address->distict_id    = $request->distict_id;
            $address->thana_id      = $request->thana_id;
            $address->address       = $request->address;
            $address->save();

            $user = User::with('companyDetails','address.division','address.district','address.upazila')->find($user->id);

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
