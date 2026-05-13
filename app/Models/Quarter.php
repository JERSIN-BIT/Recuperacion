<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quarter extends Model
{
    public function soldiers()
    {
        return $this->hasMany(Soldier::class);
    }
    use HasFactory;
}