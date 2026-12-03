<?php

namespace App;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentService
{
    public function getAllStudents()
    {
        $student = DB::table('students')
            ->join('departments', 'students.department_id' , '=', 'departments.id')
            ->where('departments.department_name', 'IT')
            ->select(
                'employees.name',
                'departments.name' 
            )
            ->get();

        return $student;
    }

    public function getStudentById(int $id)
    {
        return Student::findOrFail($id);
    }

    public function createStudents(array $data)
    {
        return Student::create($data);
    }

    public function updateStudents(int $id, Student $student, array $data)
    {
        $student = Student::findOrFail($id);

        return $student->update($data);
    }

    public function deleteStudents(int $id, Student $student)
    {
        $student = Student::findOrFail($id);

        return $student->delete();
    }
}
