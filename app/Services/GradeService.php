<?php

namespace App\Services;

class GradeService {
    public function getGrade($studentId) {
        $grade = [
            1 => '1+ = 95',
            2 => '1 = 90',
            3 => '2+ = 85',
            4 => '2 = 80',
            5 => '3+ = 75',
            6 => '3 = 70',
        ];

        return $grade[$studentId] ?? 'N/A';
    }
}