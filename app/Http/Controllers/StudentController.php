<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class StudentController extends Controller
{
    public function index()
    {
        
        DB::transaction(function () {
            
        });
        
        $student = Student::orderBy('name', 'desc')->get();
        $students = Student::where('status', 'Active')->get();
    }

    public function store(StoreStudentRequest $request)
    {
        try {
            Student::create($request->validated());
            $documentFile = $request->file('document')->store('students', 'public');

            return redirect()->back()->with([
                'success' => true,
                'message' => 'Student created success'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Student deletion failed', [
                'student_id' => $request->id,
                'error' => $e->getmessage() 
            ]);
        }
    }

    public function destroy(int $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        $students = Student::withTrashed()->get();
        $students->forceDelete();
    }
}
