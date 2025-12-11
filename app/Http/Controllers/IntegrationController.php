<?php

namespace App\Http\Controllers;

use App\Services\StudentInfoService;
use App\Services\GradeService;
use App\Services\MessageService;

class IntegrationController extends Controller
{
    protected $StudentInfoService;
    protected $GradeService;
    protected $MessageService;

    public function __construct(
        StudentInfoService $studentInfoService,
        GradeService $gradeService,
        MessageService $messageService
    ) {
        $this->StudentInfoService = $studentInfoService;
        $this->GradeService = $gradeService;
        $this->MessageService = $messageService;
    }

    public function index()
    {
        // Return list of all students or basic student info
        return response()->json(['message' => 'Students list: Gian, Miles, Clifford, Puti, Baknot, Nene']);
    }

    public function show($id)
    {
        // Return student grades for the given ID
        $studentInfo = $this->StudentInfoService->getStudentInfo($id);
        
        if (!$studentInfo) {
            return response()->json(['error' => 'Student does not exist'], 404);
        }

        $grade = $this->GradeService->getGrade($id);
        
        return response()->json([
            'student' => $studentInfo,
            'grade' => $grade
        ]);
    }

    public function message()
    {
        // Return system message
        return response()->json(['message' => $this->MessageService->log('System is fully functioning')]);
    }
}
