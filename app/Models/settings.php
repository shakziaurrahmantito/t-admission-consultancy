<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class settings extends Model
{
    use HasFactory;

    public function getLogoAttribute($avatar){
        return is_null($avatar) ? null : url($avatar);
    }

    public function getFaviconAttribute($avatar){
        return is_null($avatar) ? null : url($avatar);
    }

}
