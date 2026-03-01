<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\companyDetails;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class companyDetailsController extends Controller
{

    public function index(){

        $companyDetails = User::where("id", Auth::id())->with("companyDetails")->first();

        if($companyDetails){
           return response()->json([
                "status"  => true,
                "data"    => $companyDetails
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
                "establishment"         => "required",
                "size"                  => "required",
                "industry_ids"          => "required",
                "description"           => "required",
                "trade"                 => "required",
                "rec_agency_number"     => "required",
                "website"               => "required",
                "em_name"               => "required",
                "em_phone"              => "required",
                "em_email"              => "required",
                "em_designation"        => "required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }


            if(companyDetails::where("user_id", Auth::user()->id)->count() > 0){
                $companyDetails                     = companyDetails::where('user_id', Auth::user()->id)->first();
                $companyDetails->establishment      = $request->establishment;
                $companyDetails->size               = $request->size;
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

            }else{

                $companyDetails                     = new companyDetails();
                $companyDetails->user_id            = Auth::id();
                $companyDetails->establishment      = $request->establishment;
                $companyDetails->size               = $request->size;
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
            }

        
            if($companyDetails){
               $data = User::where("id", Auth::id())->with("companyDetails")->first();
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
