<?php

namespace App\Repositories;

class BaseRepository 
{
    public function create(string $type)
    {
        return $type . 'Created success';
    }
}