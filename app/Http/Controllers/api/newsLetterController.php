<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\newsLetter;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class newsLetterController extends Controller
{
    protected $modal = newsLetter::class;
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
                "name"            => "required",
                "email"           => "required|unique:$this->table"
            ],[
                "name.required"   => "The field is required",
                "email.required"  => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }


          $data         = new $this->modal();
          $data->name   = $request->name;
          $data->email  = $request->email;
          $data->save(); 
            

            if($data){
               return response()->json([
                    "status"  => true,
                    "data"    => $this->modal::orderBy("id", "DESC")->get()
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
