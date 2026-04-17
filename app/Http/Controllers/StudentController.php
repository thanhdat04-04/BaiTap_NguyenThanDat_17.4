<?php

namespace App\Http\Controllers;

use App\Repositories\StudentRepositoryInterface;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected $studentRepo;

    public function __construct(StudentRepositoryInterface $studentRepo)
    {
        $this->studentRepo = $studentRepo;
    }

    // Bài 6: Lấy tất cả sinh viên (qua repository)
    public function index()
    {
        return response()->json($this->studentRepo->all());
    }

    // Bài 6: Lấy sinh viên theo id
    public function show($id)
    {
        return response()->json($this->studentRepo->find($id));
    }

    // Bài 6: Sinh viên theo lớp
    public function byClass($classId)
    {
        return response()->json($this->studentRepo->studentsByClass($classId));
    }

    // Bài 6: Đăng ký môn học
    public function registerSubject(Request $request, $studentId)
    {
        $request->validate(['subject_id' => 'required|exists:subjects,id']);
        $result = $this->studentRepo->registerSubject($studentId, $request->subject_id);
        return response()->json($result);
    }

    // Bài 5: Local Scope - chỉ lấy sinh viên active
    public function active()
    {
        $students = \App\Models\Student::active()->get();
        return response()->json($students);
    }
}
