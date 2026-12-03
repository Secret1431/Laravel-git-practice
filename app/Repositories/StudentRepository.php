<?php

namespace App\Repositories;

use App\Models\Student;
use App\Repositories\BaseRepository;

class StudentRepository extends BaseRepository
{
    public function createStudents()
    {
        return $this->create('Student');
    }

    public function checkAge(int $age)
    {
        if ($age >= 18) {
            return 'Adult';
        }

        return 'Minor';
    }
}