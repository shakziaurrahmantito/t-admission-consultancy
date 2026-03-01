<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\address;
use Auth;

class addressController extends Controller
{
    public function index(){

        $address = address::with("division","district","upazila",)->where("user_id", Auth::user()->id)->first();

        if($address){
           return response()->json([
                "status"  => true,
                "data"    => $address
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
                "country_id"    => "required",
                "division_id"   => "required",
                "distict_id"    => "required",
                "thana_id"      => "required",
                "address"       => "required"
            ],[
                "country_id.required"    => "The field is required",
                "division_id.required"   => "The field is required",
                "distict_id.required"    => "The field is required",
                "thana_id.required"      => "The field is required",
                "address.required"       => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            if(address::where("user_id", Auth::user()->id)->count() > 0){

                $address              = address::where("user_id", Auth::user()->id)->first();
                $address->country_id  = $request->country_id;
                $address->division_id = $request->division_id;
                $address->distict_id  = $request->distict_id;
                $address->thana_id    = $request->thana_id;
                $address->address     = $request->address;
                $address->save();
            }else{
                $address              = new address();
                $address->user_id     = Auth::user()->id;
                $address->country_id  = $request->country_id;
                $address->division_id = $request->division_id;
                $address->distict_id  = $request->distict_id;
                $address->thana_id    = $request->thana_id;
                $address->address     = $request->address;
                $address->save();
            }             
    

            if($address){
               $data = address::with("division","district","upazila")->where("user_id", Auth::user()->id)->first();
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
