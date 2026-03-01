<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\selectUniversity;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class selectUniversityController extends Controller
{
    protected $modal = selectUniversity::class;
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
                "*.user_id"         => "required",
                "*.university_id"   => "required",
            ],[
                "*.user_id.required"        => "The field is required.",
                "*.university_id.required"  => "The field is required."
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }



            foreach ($request->all() as $value) {

                if($this->modal::where("user_id", $value['user_id'])->where("university_id", $value['university_id'])->count() > 0){
                     return response()->json([
                        "status"  => false,
                        "data"    => "University alredy selected"
                    ], 400);
                }

                $data                 = new $this->modal();
                $data->user_id        = $value['user_id'];
                $data->university_id  = $value['university_id'];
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


    public function update(Request $request){

        $valid = Validator::make($request->all(),[
            "university_id"     => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if($this->modal::find($request->id)){
                $data                   = $this->modal::find($request->id);
                $data->university_id    = $request->university_id;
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
