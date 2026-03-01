<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\permanentAdress;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class permanentAddressController extends Controller
{
    public function index(){

        $permanentAdress = permanentAdress::with("division","district","upazila",)->where("user_id", Auth::user()->id)->first();

        if($permanentAdress){
           return response()->json([
                "status"  => true,
                "data"    => $permanentAdress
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

            if(permanentAdress::where("user_id", Auth::user()->id)->count() > 0){

                $permanentAdress              = permanentAdress::where("user_id", Auth::user()->id)->first();
                $permanentAdress->country_id  = $request->country_id;
                $permanentAdress->division_id = $request->division_id;
                $permanentAdress->distict_id  = $request->distict_id;
                $permanentAdress->thana_id    = $request->thana_id;
                $permanentAdress->address     = $request->address;
                $permanentAdress->save();
            }else{
                $permanentAdress              = new permanentAdress();
                $permanentAdress->user_id     = Auth::user()->id;
                $permanentAdress->country_id  = $request->country_id;
                $permanentAdress->division_id = $request->division_id;
                $permanentAdress->distict_id  = $request->distict_id;
                $permanentAdress->thana_id    = $request->thana_id;
                $permanentAdress->address     = $request->address;
                $permanentAdress->save();
            }             
    

            if($permanentAdress){
               $data = permanentAdress::with("division","district","upazila")->where("user_id", Auth::user()->id)->first();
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
