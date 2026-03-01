<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class setup extends Model
{
    use HasFactory;

    public function getValueAttribute($value){
        $data = json_decode($value);
        $array = [];
        foreach ($data as $key => $value) {
            if($key == "image"){
                $array[$key] = url($value);
            }else{
               $array[$key] = $value; 
            } 
        }
        return $array;
    }
}
