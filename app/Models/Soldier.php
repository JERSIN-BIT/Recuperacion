<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldier extends Model
{
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function quarter()
    {
        return $this->belongsTo(Quarter::class);
    }

    public function army_corp()
    {
        return $this->belongsTo(Army_corp::class);
    }


    public function service()
    {
        return $this->belongsToMany(Service::class);
    }
    use HasFactory;
}
