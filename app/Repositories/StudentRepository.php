<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepository implements StudentRepositoryInterface
{
    public function all()
    {
        return Student::with('classroom')->get();
    }

    public function find($id)
    {
        return Student::with(['classroom', 'subjects'])->findOrFail($id);
    }

    public function studentsByClass($classId)
    {
        return Student::where('class_id', $classId)->get();
    }

    public function registerSubject($studentId, $subjectId)
    {
        $student = Student::findOrFail($studentId);
        $student->subjects()->syncWithoutDetaching([
            $subjectId => ['registered_at' => now()]
        ]);
        return $student->load('subjects');
    }
}
