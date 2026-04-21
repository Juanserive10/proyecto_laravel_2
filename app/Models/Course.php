<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Instructor;
use App\Models\Enrollment;

class Course extends Model
{
    public function instructor(){
        return $this->belongsTo(Instructor::class);
    }
     public function enrollment(){
        return $this->hasMany(Instructor::class);
    }
}
