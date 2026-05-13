<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function soldier()
    {
        return $this->belongsToMany(Soldier::class);
    }
    use HasFactory;
}

