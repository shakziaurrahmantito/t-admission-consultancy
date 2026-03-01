<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\personal;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class personalController extends Controller
{
    protected $modal = personal::class;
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
                "name"            => "required",
            ],[
                "name.required"   => "The field is required"
            ]);

            if($valid->fails()){
               return response()->json([
                    "status"  => false,
                    "data"    => $valid->errors()
                ], 400);
            }

            if($this->modal::where("user_id", Auth::id())->count() > 0){
                $data                         = $this->modal::where("user_id", Auth::id())->first();
                $data->name                   = $request->name;
                $data->father                 = $request->father;
                $data->mother                 = $request->mother;
                $data->birth                  = $request->birth;
                $data->gender                 = $request->gender;
                $data->religion               = $request->religion;
                $data->marital                = $request->marital;
                $data->nationality            = $request->nationality;
                $data->nid                    = $request->nid;
                $data->passport               = $request->passport;
                $data->phone                  = $request->phone;
                $data->blood                  = $request->blood;
                $data->height                 = $request->height;
                $data->width                  = $request->width;
                $data->present_address        = $request->present_address;
                $data->permanent_address      = $request->permanent_address;
                $data->income                 = $request->income;
                $data->f_occupation           = $request->f_occupation;
                $data->m_occupation           = $request->m_occupation;
                $data->save();

            }else{
                $data                         = new $this->modal();
                $data->user_id                = Auth::id();
                $data->name                   = $request->name;
                $data->father                 = $request->father;
                $data->mother                 = $request->mother;
                $data->birth                  = $request->birth;
                $data->gender                 = $request->gender;
                $data->religion               = $request->religion;
                $data->marital                = $request->marital;
                $data->nationality            = $request->nationality;
                $data->nid                    = $request->nid;
                $data->passport               = $request->passport;
                $data->phone                  = $request->phone;
                $data->blood                  = $request->blood;
                $data->height                 = $request->height;
                $data->width                  = $request->width;
                $data->present_address        = $request->present_address;
                $data->permanent_address      = $request->permanent_address;
                $data->income                 = $request->income;
                $data->f_occupation           = $request->f_occupation;
                $data->m_occupation           = $request->m_occupation;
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
