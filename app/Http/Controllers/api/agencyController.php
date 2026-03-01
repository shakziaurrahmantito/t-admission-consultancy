<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\agencyDetails;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class agencyController extends Controller
{
    protected $modal = agencyDetails::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function index(){

        $data = $this->modal::where("user_id", Auth::id())->orderBy("id", "DESC")->get();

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
                "eiin"            => "required",
            ],[
                "eiin.required"   => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            if($this->modal::where("user_id", Auth::id())->count() > 0){
                $data                         = $this->modal::where("user_id", Auth::id())->first();
                $data->eiin                   = $request->eiin;
                $data->address                = $request->address;
                $data->save();

            }else{
                $data                         = new $this->modal();
                $data->user_id                = Auth::id();
                $data->eiin                   = $request->eiin;
                $data->address                = $request->address;
                $data->save();
            }

            if($data){
               return response()->json([
                    "status"  => true,
                    "data"    => $this->modal::where("user_id", Auth::id())->orderBy("id", "DESC")->get()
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
