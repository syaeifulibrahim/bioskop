<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{

    protected $fillable = ['title', 'description', 'duration'];
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

}
