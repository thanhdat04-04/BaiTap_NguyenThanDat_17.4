<?php

namespace App\Models;

use App\Models\Scopes\OrderByNameScope;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['student_name', 'class_id', 'active'];

    // Bài 5: Global Scope - tự động sắp xếp theo tên tăng dần
    protected static function booted(): void
    {
        static::addGlobalScope(new OrderByNameScope);
    }

    // Bài 3: belongsTo Classroom
    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    // Bài 3: Many-to-Many with Subject
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject')
            ->withPivot(['score', 'registered_at']);
    }

    // Bài 5: Local Scope - lấy sinh viên active
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
