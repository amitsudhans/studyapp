<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\StudentExamDetail;
use App\Support\CurriculumCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminExamController extends Controller
{
    /**
     * Display the Admin Exams Standard Tree (same Syllabus, Subject, and Class 1-12 tree as Curriculum Tree)
     * accessible to all students, teachers, and admins.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $syllabuses = CurriculumCatalog::syllabuses();
        $subjects = CurriculumCatalog::subjects();
        $classes = CurriculumCatalog::classes();

        $selectedSyllabus = (string) $request->query('syllabus', 'ncert');
        $selectedSubject = (string) $request->query('subject', 'english');
        $selectedClass = (string) $request->query('class', 'class3');

        if (! isset($syllabuses[$selectedSyllabus])) {
            $selectedSyllabus = 'ncert';
        }
        if (! isset($subjects[$selectedSubject])) {
            $selectedSubject = 'english';
        }
        if (! isset($classes[$selectedClass])) {
            $selectedClass = 'class3';
        }

        $resolved = CurriculumCatalog::resolveForUser(
            $user,
            $syllabuses,
            $subjects,
            $classes,
            $selectedSyllabus,
            $selectedSubject,
            $selectedClass
        );

        $syllabuses = $resolved['syllabuses'];
        $subjects = $resolved['subjects'];
        $classes = $resolved['classes'];
        $selectedSyllabus = $resolved['selectedSyllabus'];
        $selectedSubject = $resolved['selectedSubject'];
        $selectedClass = $resolved['selectedClass'];
        $hasCurriculumAccess = $resolved['hasCurriculumAccess'];

        $adminExams = Exam::with([
            'creator.profile',
            'syllabus',
            'standard',
            'subject',
            'chapter',
            'questions.answers',
        ])
            ->whereHas('creator.profile', fn ($q) => $q->where('type', 3))
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        $filteredExams = collect();
        if ($hasCurriculumAccess) {
            $filteredExams = $adminExams->filter(function (Exam $exam) use ($selectedSyllabus, $selectedSubject, $selectedClass) {
                $sylName = strtolower(trim($exam->syllabus?->name ?? ''));
                $sylKey = str_contains($sylName, 'kerala') || str_contains($sylName, 'scert') ? 'scert-kerala' : 'ncert';

                $subKey = Str::slug($exam->subject?->name ?? '');

                $clsName = strtolower(preg_replace('/\s+/', '', $exam->standard?->name ?? ''));

                return $sylKey === $selectedSyllabus
                    && $subKey === $selectedSubject
                    && $clsName === $selectedClass;
            })->values();
        }

        $submittedExamIds = [];
        if ($user && $user->isStudent() && $user->student) {
            $submittedExamIds = StudentExamDetail::where('student_id', $user->student->id)
                ->whereIn('exam_id', $adminExams->pluck('id'))
                ->distinct()
                ->pluck('exam_id')
                ->toArray();
        }

        return view('admin-exams.index', [
            'adminExams' => $adminExams,
            'filteredExams' => $filteredExams,
            'syllabuses' => $syllabuses,
            'subjects' => $subjects,
            'classes' => $classes,
            'selectedSyllabus' => $selectedSyllabus,
            'selectedSubject' => $selectedSubject,
            'selectedClass' => $selectedClass,
            'hasCurriculumAccess' => $hasCurriculumAccess,
            'submittedExamIds' => $submittedExamIds,
        ]);
    }

    /**
     * Show an interactive assessment attempt / preview page for any role.
     */
    public function attempt(Request $request, Exam $exam): View
    {
        $user = $request->user();
        $exam->load(['syllabus', 'standard', 'subject', 'chapter', 'questions.answers', 'creator']);

        $alreadySubmitted = false;
        $studentScore = null;
        $studentDetailsByQuestion = collect();
        $rightCount = 0;
        $wrongCount = 0;

        if ($user && $user->isStudent() && $user->student) {
            $details = StudentExamDetail::where('student_id', $user->student->id)
                ->where('exam_id', $exam->id)
                ->with(['question.answers'])
                ->get();

            if ($details->isNotEmpty()) {
                $alreadySubmitted = true;
                $studentDetailsByQuestion = $details->keyBy('question_id');
                $earned = 0;
                foreach ($details as $detail) {
                    if ($detail->isCorrect()) {
                        $rightCount++;
                        $earned += $detail->getEarnedMarks();
                    } else {
                        $wrongCount++;
                    }
                }
                $studentScore = $earned;
            }
        }

        return view('admin-exams.attempt', [
            'exam' => $exam,
            'alreadySubmitted' => $alreadySubmitted,
            'studentScore' => $studentScore,
            'studentDetailsByQuestion' => $studentDetailsByQuestion,
            'rightCount' => $rightCount,
            'wrongCount' => $wrongCount,
        ]);
    }

    /**
     * Show all student submissions and right/wrong breakdowns for an Admin Exam (Teachers & Admins).
     */
    public function results(Request $request, Exam $exam): View
    {
        $user = $request->user();
        if (! $user || ($user->isStudent() && ! $user->isAdmin() && ! $user->isTeacher())) {
            abort(403, 'Only teachers and administrators can view student results.');
        }

        $exam->load(['syllabus', 'standard', 'subject', 'chapter', 'questions.answers', 'creator']);
        $totalExamMarks = $exam->total_mark > 0 ? $exam->total_mark : $exam->questions->sum('marks');

        $allDetails = StudentExamDetail::where('exam_id', $exam->id)
            ->with(['student.standard', 'student.user', 'question.answers', 'writtenAnswer'])
            ->get();

        $submissions = $allDetails->groupBy('student_id')->map(function ($details, $studentId) use ($exam, $totalExamMarks) {
            $studentObj = $details->first()?->student;
            $detailsByQuestion = $details->keyBy('question_id');

            $obtainedMarks = 0;
            $rightCount = 0;
            $wrongCount = 0;

            foreach ($exam->questions as $question) {
                $detail = $detailsByQuestion->get($question->id);
                if ($detail && $detail->isCorrect()) {
                    $rightCount++;
                    $obtainedMarks += $detail->getEarnedMarks();
                } else {
                    $wrongCount++;
                }
            }

            $pct = $totalExamMarks > 0 ? (int) round(($obtainedMarks / $totalExamMarks) * 100) : 0;

            return [
                'student_id' => $studentId,
                'student_name' => $studentObj?->name ?? $studentObj?->user?->name ?? 'Student #'.$studentId,
                'student_email' => $studentObj?->user?->email ?? '',
                'student_class' => $studentObj?->standard?->name ?? 'N/A',
                'submitted_at' => $details->max('created_at'),
                'obtained_marks' => $obtainedMarks,
                'total_marks' => $totalExamMarks,
                'percentage' => $pct,
                'right_count' => $rightCount,
                'wrong_count' => $wrongCount,
                'details_by_question' => $detailsByQuestion,
            ];
        })->sortByDesc('obtained_marks')->values();

        $summary = [
            'total_submissions' => $submissions->count(),
            'average_score' => $submissions->isNotEmpty() ? round($submissions->avg('obtained_marks'), 1) : 0,
            'highest_score' => $submissions->isNotEmpty() ? $submissions->max('obtained_marks') : 0,
            'total_marks' => $totalExamMarks,
        ];

        return view('admin-exams.results', [
            'exam' => $exam,
            'submissions' => $submissions,
            'summary' => $summary,
        ]);
    }
}
