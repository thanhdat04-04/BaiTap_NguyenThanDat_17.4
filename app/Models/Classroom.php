<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $fillable = ['class_name'];

    // Bài 3: 1-n relationship
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
}
