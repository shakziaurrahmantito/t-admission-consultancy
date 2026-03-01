<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\contact;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class contactController extends Controller
{
    protected $modal = contact::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function index(){

        $data = $this->modal::orderBy("id", "DESC")->get();

        if($data){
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

    public function insert(Request $request){

        if($request->isMethod('post')){

           $valid = Validator::make($request->all(),[
                "firstName"         => "required",
                "lastName"          => "required",
                "email"             => "required",
                "phone"             => "required",
                "message"           => "required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

          $data                 = new $this->modal();
          $data->firstName      = $request->firstName;
          $data->lastName       = $request->lastName;
          $data->email          = $request->email;
          $data->phone          = $request->phone;
          $data->message        = $request->message;
          $data->save(); 
        
            if($data){
               return response()->json([
                    "status"  => true,
                    // "data"    => $this->modal::orderBy("id", "DESC")->get()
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
    
    public function delete(Request $request){
        $data = $this->modal::find($request->id);
        if($data){
            $data->delete();
            return response()->json([
                "status"  => true,
            ], 200);
        }else{
            return response()->json([
                "status"  => false,
            ], 400);
        }
    }
}
