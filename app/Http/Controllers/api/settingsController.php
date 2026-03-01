<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\settings;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class settingsController extends Controller
{
    protected $modal = settings::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function site_settings(){

        $data = $this->modal::orderBy("id", "DESC")->first();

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
                "title"            => "required",
                "email"            => "required",
                "phone"            => "required",
                "address"          => "required"
            ],[
                "title.required"   => "The field is required",
                "email.required"   => "The field is required",
                "phone.required"   => "The field is required",
                "address.required"   => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            if($this->modal::where("id", 1)->count() > 0){
                $data               = $this->modal::find(1);
                $data->title        = $request->title; 
                $data->phone        = $request->phone; 
                $data->email        = $request->email; 
                $data->address      = $request->address; 
                $data->map          = $request->map;

                if(isset($request->logo)){
                    if(pathinfo($data->logo)['basename'] != ""){
                        @unlink("logo/".pathinfo($data->logo)['basename']);
                    }
                    $file = $request->logo;
                    $file->move(public_path("logo"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $data->logo     = "logo/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                }

                if(isset($request->favicon)){
                    if(pathinfo($data->favicon)['basename'] != ""){
                        @unlink("logo/".pathinfo($data->favicon)['basename']);
                    }
                    $file = $request->favicon;
                    $file->move(public_path("logo"), substr(md5(time()), 0, 10)."_fav.".$file->getClientOriginalExtension());
                    $data->favicon     = "logo/".substr(md5(time()), 0, 10)."_fav.".$file->getClientOriginalExtension();
                }
                $data->save();
            }else{
                $data               = new $this->modal();
                $data->title        = $request->title; 
                $data->phone        = $request->phone; 
                $data->email        = $request->email; 
                $data->address      = $request->address; 
                $data->map          = $request->map; 

                if(isset($request->logo)){
                    $file = $request->logo;
                    $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $data->logo     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                }

                if(isset($request->favicon)){
                    $file = $request->favicon;
                    $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $data->favicon     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                }
                $data->save();
            }

            if($data){
               return response()->json([
                    "status"  => true,
                    "data"    => $this->modal::where("id", 1)->orderBy("id", "DESC")->first()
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
