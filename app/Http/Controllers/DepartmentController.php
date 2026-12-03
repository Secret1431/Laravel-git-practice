<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $department = Department::whereIn('id', [1, 2, 3])->get();

        $employees = $department->employees;

        return $employees;
    }
}
