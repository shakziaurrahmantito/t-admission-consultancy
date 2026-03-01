<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\division;
use App\Models\district;
use App\Models\upazila;
use App\Models\union;

class locationController extends Controller
{

    public function division(){
        if(division::count() > 0){
            $division = division::orderby("name","ASC")->get();
            return response()->json([
                "status"        => true,
                "data"         => $division
            ], 200); 
        }else{
            return response()->json([
                "status"        => true,
                "data"         => null
            ], 200); 
        }
    }    

    public function district(Request $request){
        if($request->isMethod('get')){
            if(district::count() > 0){
                $district = district::orderby("name","ASC")->where("division_id", $request->division_id)->get();
                return response()->json([
                    "status"     => true,
                    "data"       => $district
                ], 200); 
            }else{
                return response()->json([
                    "status"       => true,
                    "data"         => null
                ], 200); 
            }
        }     
    }    


    public function upazila(Request $request){
        if($request->isMethod('get')){
            if(upazila::count() > 0){
                $upazila = upazila::orderby("name","ASC")->where("district_id", $request->district_id)->get();
                return response()->json([
                    "status"     => true,
                    "data"       => $upazila
                ], 200); 
            }else{
                return response()->json([
                    "status"       => true,
                    "data"         => null
                ], 200); 
            }
        } 
    }    

    public function union(Request $request){
        if($request->isMethod('get')){
            if(union::count() > 0){
                $union = union::orderby("name","ASC")->where("upazilla_id", $request->upazilla_id)->get();
                return response()->json([
                    "status"     => true,
                    "data"       => $union
                ], 200); 
            }else{
                return response()->json([
                    "status"       => true,
                    "data"         => null
                ], 200); 
            }
        }
        
    }


}
