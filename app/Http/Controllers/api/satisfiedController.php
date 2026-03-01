<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\satisfiedStudent;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class satisfiedController extends Controller
{
    protected $modal = satisfiedStudent::class;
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
                "*.name"            => "required",
            ],[
                "*.name.required"   => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $key => $value) {
              $data                 = new $this->modal();
              $data->name           = $value['name'];
              $data->description    = $value['description'];
              if(isset($value['image'])){
                $file       = $value['image'];
                $fileName   = substr(md5(time()), 0, 10).$key.".".$file->getClientOriginalExtension();
                $file->move(public_path("images"), $fileName);
                $data->image     = "images/".$fileName;
              }
              $data->save();
            }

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


    public function update(Request $request){

        $valid = Validator::make($request->all(),[
            "name"     => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('post')){
            if($this->modal::find($request->id)){
                $data              = $this->modal::find($request->id);
                $data->name        = $request->name;
                $data->description = $request->description;
                
                if(isset($request->image)){
                    if(pathinfo($data->image)['basename'] != ""){
                        @unlink("images/".pathinfo($data->image)['basename']);
                    }
                    $file = $request->image;
                    $fileName = substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                    $file->move(public_path("images"), $fileName);
                    $data->image     = "images/".$fileName;
                }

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

            if(pathinfo($data->image)['basename'] != ""){
                @unlink("images/".pathinfo($data->image)['basename']);
            }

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
