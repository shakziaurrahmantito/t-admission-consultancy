<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\education;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class educationController extends Controller
{
    protected $modal = education::class;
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
                "*.exam"       => "required",
                "*.institute"  => "required",
                "*.roll"       => "required",
                "*.year"       => "required",
                "*.gpa"        => "required",
                "*.out_of_gpa" => "required"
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
              $data->exam           = $value['exam'];
              $data->institute      = $value['institute'];
              $data->roll           = $value['roll'];
              $data->reg            = $value['reg'];
              $data->year           = $value['year'];
              $data->gpa            = $value['gpa'];
              $data->out_of_gpa     = $value['out_of_gpa'];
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
            "exam"       => "required",
            "institute"  => "required",
            "roll"       => "required",
            "year"       => "required",
            "gpa"        => "required",
            "out_of_gpa" => "required"
        ]);

        if($valid->fails()){
           return response()->json([
                "status"  => false,
                "data"    => $valid->errors()
            ], 401);
        }

        if($request->isMethod('put')){
            if($this->modal::find($request->id)){
                $data               = $this->modal::find($request->id);
                $data->exam         = $request->exam;
                $data->institute    = $request->institute;
                $data->roll         = $request->roll;
                $data->reg          = $request->reg;
                $data->year         = $request->year;
                $data->gpa          = $request->gpa;
                $data->out_of_gpa   = $request->out_of_gpa;
                $data->status       = $request->status;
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
