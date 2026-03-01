<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class navbar extends Model
{
    use HasFactory;

    public function children(){
        return $this->hasMany(navbar::class, "parentid")->where("status", 1);
    }

    public function parent(){
        return $this->hasOne(navbar::class, "id", "parentid");
    }
}
