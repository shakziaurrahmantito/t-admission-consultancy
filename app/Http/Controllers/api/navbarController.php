<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\navbar;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Str;

class navbarController extends Controller
{
    protected $modal = navbar::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function index(){

        $data = $this->modal::with("children")->where("status", 1)->where("parentid", 0)->orderBy("priority", "ASC")->get();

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


    public function all(){

        $data = $this->modal::with("parent")->orderBy("priority", "ASC")->get();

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
                "name"            => "required|unique:$this->table",
                "parentid"        => "required",
                "link"            => "required",
                "priority"        => "required",
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

          $data             = new $this->modal();
          $data->name       = $request->name;
          $data->slug       = Str::slug($request->name);
          $data->parentid   = $request->parentid;
          $data->link       = $request->link;
          $data->priority   = $request->priority;
          $data->save(); 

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
    }


    public function update(Request $request){

        $valid = Validator::make($request->all(),[
            "name"     => "required|unique:$this->table".",name,".$request->id
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if($this->modal::find($request->id)){
                $data              = $this->modal::find($request->id);
                $data->name        = $request->name;
                $data->slug        = Str::slug($request->name);
                $data->parentid    = $request->parentid;
                $data->link        = $request->link;
                $data->priority    = $request->priority;
                $data->status      = $request->status;
                $data->save();
                if($data){
                   return response()->json([
                        "status"  => true,
                        "data"    => $data
                    ], 200);
                }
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
