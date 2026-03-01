<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\setup;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class setupController extends Controller
{
    protected $modal = setup::class;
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
            if(isset($request['key']) && $request['key'] != ""){
                if($this->modal::where("key", $request['key'])->count() > 0){
                    $array_up = [];
                    $data = $this->modal::where("key", $request['key'])->first();
                    $data->key        = $request['key'];
                    foreach ($request['value'] as $key => $value) {
                        if($key == "image"){
                            if($value != ""){
                                if(isset(pathinfo($data->value['image'])['extension'])){
                                    @unlink("images/".pathinfo($data->value['image'])['basename']);
                                }
                                $file       = $value;
                                $fileName   = substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                                $file->move(public_path("images"), $fileName);
                                $array_up[$key]     = "images/".$fileName;
                            }else{
                                if(isset($data->value['image']) && $data->value['image'] != ""){
                                    if(isset(pathinfo($data->value['image'])['extension'])){
                                        $array_up["image"] = $data->value['image'];
                                    }else{
                                        $array_up["image"] = "null";
                                    }
                                }
                            }
                        }else{
                            $array_up[$key] = $value;
                        }
                    }
                    $data->value      = json_encode($array_up);
                    $data->save();
                }else{
                    $array = [];
                    $data = new $this->modal();
                    $data->key        = $request['key'];
                    foreach ($request['value'] as $key => $value) {
                        if($key == "image"){
                            if(isset($value)){
                                $file       = $value;
                                $fileName   = substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                                $file->move(public_path("images"), $fileName);
                                $array[$key]     = "images/".$fileName;
                            }
                        }else{
                            $array[$key] = $value;
                        }
                    }
                    $data->value      = json_encode($array);
                    $data->save();
                }
            }
            if(isset($data) && $data != null){
                $data = $this->modal::orderBy("id", "DESC")->get();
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
