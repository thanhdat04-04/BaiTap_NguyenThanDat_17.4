<?php

use App\Http\Controllers\StudentController;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

// ===== Bài 4: Query Builder & Eloquent nâng cao =====

// 4.1 Lấy danh sách sinh viên thuộc lớp "CNTT1"
Route::get('/bai4/students-cntt1', function () {
    $classroom = Classroom::where('class_name', 'CNTT1')->first();
    return response()->json($classroom?->students);
});

// 4.2 Lấy tất cả môn học mà sinh viên id=5 đã đăng ký
Route::get('/bai4/student-subjects/{id}', function ($id) {
    $student = Student::findOrFail($id);
    return response()->json($student->subjects);
});

// 4.3 Đếm số sinh viên theo từng lớp
Route::get('/bai4/count-by-class', function () {
    $result = Classroom::withCount('students')->get();
    return response()->json($result);
});

// 4.4 Danh sách sinh viên kèm số lượng môn đăng ký (LEFT JOIN + groupBy)
Route::get('/bai4/students-subject-count', function () {
    $result = DB::table('students')
        ->leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
        ->select('students.id', 'students.student_name', DB::raw('COUNT(student_subject.subject_id) as subject_count'))
        ->groupBy('students.id', 'students.student_name')
        ->get();
    return response()->json($result);
});

// ===== Bài 5: Scope =====
Route::get('/bai5/active-students', [StudentController::class, 'active']);

// ===== Bài 6: Repository Pattern =====
Route::get('/bai6/students', [StudentController::class, 'index']);
Route::get('/bai6/students/{id}', [StudentController::class, 'show']);
Route::get('/bai6/class/{classId}/students', [StudentController::class, 'byClass']);
Route::post('/bai6/students/{studentId}/register', [StudentController::class, 'registerSubject']);
