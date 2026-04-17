<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo lớp học
        $cntt1 = Classroom::create(['class_name' => 'CNTT1']);
        $cntt2 = Classroom::create(['class_name' => 'CNTT2']);
        $kt1 = Classroom::create(['class_name' => 'KT1']);

        // Tạo môn học
        $php = Subject::create(['subject_name' => 'Lập trình PHP']);
        $java = Subject::create(['subject_name' => 'Lập trình Java']);
        $db = Subject::create(['subject_name' => 'Cơ sở dữ liệu']);
        $web = Subject::create(['subject_name' => 'Thiết kế Web']);

        // Tạo sinh viên
        $names = ['Nguyễn Văn A', 'Trần Thị B', 'Lê Văn C', 'Phạm Thị D', 'Hoàng Văn E',
                   'Đỗ Thị F', 'Vũ Văn G', 'Bùi Thị H', 'Đặng Văn I', 'Ngô Thị K'];
        $students = [];

        foreach ($names as $i => $name) {
            $classId = match(true) {
                $i < 4 => $cntt1->id,
                $i < 7 => $cntt2->id,
                default => $kt1->id,
            };
            $students[] = Student::create([
                'student_name' => $name,
                'class_id' => $classId,
                'active' => $i !== 9,
            ]);
        }

        // Đăng ký môn học
        $now = now();
        $students[0]->subjects()->attach([
            $php->id => ['score' => 8.5, 'registered_at' => $now],
            $java->id => ['score' => 7.0, 'registered_at' => $now],
        ]);
        $students[1]->subjects()->attach([
            $php->id => ['score' => 9.0, 'registered_at' => $now],
            $db->id => ['score' => null, 'registered_at' => $now],
        ]);
        $students[2]->subjects()->attach([
            $java->id => ['score' => 6.5, 'registered_at' => $now],
            $web->id => ['score' => 8.0, 'registered_at' => $now],
        ]);
        $students[3]->subjects()->attach([
            $php->id => ['score' => 7.5, 'registered_at' => $now],
        ]);
        $students[4]->subjects()->attach([
            $db->id => ['score' => 9.5, 'registered_at' => $now],
            $web->id => ['score' => null, 'registered_at' => $now],
            $java->id => ['score' => 8.0, 'registered_at' => $now],
        ]);
    }
}
