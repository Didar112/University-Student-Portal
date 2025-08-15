<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['student_id','title','marks','grade','remarks','published_at'];

    public function student(){ return $this->belongsTo(User::class, 'student_id'); }
}
