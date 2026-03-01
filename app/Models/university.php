<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class university extends Model
{
    use HasFactory;

    public function getAvatarAttribute($avatar){
        return is_null($avatar) ? null : url($avatar);
    }
}
