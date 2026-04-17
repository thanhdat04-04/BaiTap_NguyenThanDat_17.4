<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['subject_name'];

    // Bài 3: Many-to-Many with Student
    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_subject')
            ->withPivot(['score', 'registered_at']);
    }
}
