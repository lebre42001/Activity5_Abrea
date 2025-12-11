<?php

namespace App\Services;

class StudentInfoService{
    public function getStudentInfo($id): array|null {
        $students = [
            1 => ["name" => "Gian", "age" => "22", "Gender" => "Male", "Program" => "BS Info Technology"],
            2 => ["name" => "Miles", "age" => "29", "Gender" => "Male", "Program" => "BS Info Technology"],
            3 => ["name" => "Clifford", "age" => "18", "Gender" => "Male", "Program" => "BS Info Technology"],
            4 => ["name" => "Puti", "age" => "21", "Gender" => "Male", "Program" => "BS Info Technology"],
            5 => ["name" => "Baknot", "age" => "29", "Gender" => "Male", "Program" => "Agri Tech"],
            6 => ["name" => "Nene", "age" => "28", "Gender" => "Female", "Program" => "Marine Biology"],
        ];
        
        return $students[$id] ?? null;
    }
       
}