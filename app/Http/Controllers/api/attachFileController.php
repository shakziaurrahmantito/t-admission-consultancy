<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\attach;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class attachFileController extends Controller
{
    protected $modal = attach::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function index(){

        $data = $this->modal::where("id", Auth::id())->orderBy("id", "DESC")->get();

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
                "*.document_id"     => "required",
                "*.file"            => "required"
            ],[
                "*.document_id.required"  => "The field is required",
                "*.file.required"         => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            foreach ($request->all() as $value) {
              $data                 = new $this->modal();
              $data->user_id        = Auth::id();
              $data->document_id    = $value['document_id'];
              $data->file           = $value['file'];
                // if(isset($value['file'])){
                //     $file = $value['file'];
                //     $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                //     $data->file     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
                // }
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
            "document_id"  => "required"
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
                $data->document_id = $request->document_id;
                if(isset($request->file)){
                    if(pathinfo($data->file)['basename'] != ""){
                        @unlink("images/".pathinfo($user->avatar)['basename']);
                    }
                    $file = $request->file;
                    $file->move(public_path("images"), substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension());
                    $data->file     = "images/".substr(md5(time()), 0, 10).".".$file->getClientOriginalExtension();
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
                    "status"  => false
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
