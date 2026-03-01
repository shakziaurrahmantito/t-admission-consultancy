<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class satisfiedStudent extends Model
{
    use HasFactory;

    public function getImageAttribute($avatar){
        return is_null($avatar) ? null : url($avatar);
    }

}
