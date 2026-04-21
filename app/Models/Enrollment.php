<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Enrollment extends Model
{
    public function course(){
        return $this->belongsTo(Course::class);
    }

}
