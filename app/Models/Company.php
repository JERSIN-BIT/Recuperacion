<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Companie extends Model
{
    public function soldiers()
    {
        return $this->hasMany(Soldier::class);
    }


    use HasFactory;
}

