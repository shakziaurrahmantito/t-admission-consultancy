<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\slider;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class sliderController extends Controller
{
    protected $modal = slider::class;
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
                "*.title"            => "required|unique:$this->table",
                "*.image"            => "required"
            ],[
                "*.title.required"   => "The field is required",
                "*.image.required"   => "The field is required",
                "*.title.unique"     => "The field has already been taken."
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $key => $value) {
              $data                 = new $this->modal();
              $data->title          = $value['title'];
              $data->description    = $value['description'];
              $data->btnColor       = $value['btnColor'];
              $data->align          = $value['align'];
              $data->btnlink        = $value['btnlink'];
                if(isset($value['image'])){
                    $file = $value['image'];
                    $fileName = substr(md5(time()), 0, 10).$key.".".$file->getClientOriginalExtension();
                    $file->move(public_path("slider"), $fileName);
                    $data->image     = "slider/".$fileName;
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
            "title"     => "required|unique:$this->table".",title,".$request->id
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
                $data->title       = $request->title;
                $data->description = $request->description;
                $data->btnColor    = $request->btnColor;
                $data->align       = $request->align;
                $data->btnlink     = $request->btnlink;
                $data->status      = $request->status;

                if(isset($request->image)){
                    if(pathinfo($data->image)['basename'] != ""){
                        @unlink("slider/".pathinfo($data->image)['basename']);
                    }
                    $file = $request->image;
                    $fileName = substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                    $file->move(public_path("slider"), $fileName);
                    $data->image     = "slider/".$fileName;
                }
                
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
                @unlink("slider/".pathinfo($data->image)['basename']);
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
