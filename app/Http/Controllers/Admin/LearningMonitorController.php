<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningMonitorController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'materials');

        $materials = Material::with(['schoolClass', 'subject', 'teacher.user'])
            ->latest()
            ->paginate(10, ['*'], 'materials_page')
            ->withQueryString();

        $assignments = Assignment::with(['schoolClass', 'subject', 'teacher.user'])
            ->withCount('submissions')
            ->latest()
            ->paginate(10, ['*'], 'assignments_page')
            ->withQueryString();

        $exams = Exam::with(['schoolClass', 'subject', 'teacher.user'])
            ->withCount(['questions', 'attempts'])
            ->latest()
            ->paginate(10, ['*'], 'exams_page')
            ->withQueryString();

        $grades = Grade::with(['student.user', 'schoolClass', 'subject'])
            ->latest()
            ->paginate(10, ['*'], 'grades_page')
            ->withQueryString();

        $summary = [
            'materials' => Material::count(),
            'assignments' => Assignment::count(),
            'exams' => Exam::count(),
            'grades' => Grade::count(),
        ];

        return view('admin.monitoring.index', compact(
            'tab',
            'materials',
            'assignments',
            'exams',
            'grades',
            'summary'
        ));
    }
}
