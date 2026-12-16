<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Chapter;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Standard;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class9MathsChapter2LinearPolynomialsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 2: Introduction to Linear Polynomials.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: Introduction to Linear Polynomials',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S5] What is the coefficient of x in the polynomial y = 8 − 3x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['8', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] The graph of y = ax + b cuts the y-axis at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set x = 0 → (0, b).',
                'options' => [
                    ['(0, b)', true],
                    ['(b, 0)', false],
                    ['(a, 0)', false],
                    ['(0, a)', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is a constant polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−15 has degree 0.',
                'options' => [
                    ['−15', true],
                    ['x − 15', false],
                    ['15x²', false],
                    ['x³', false],
                ],
            ],
            [
                'name' => '[Board S5] If f(x) = 3x + 4, then f(5) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 + 4 = 19.',
                'options' => [
                    ['19', true],
                    ['15', false],
                    ['12', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S5] The slope of the line y = −6x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−6.',
                'options' => [
                    ['−6', true],
                    ['6', false],
                    ['0', false],
                    ['−1/6', false],
                ],
            ],
            [
                'name' => '[Board S5] Which line is parallel to y = 5x + 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Same slope 5 → y = 5x − 9.',
                'options' => [
                    ['y = 5x − 9', true],
                    ['y = −5x + 2', false],
                    ['y = 2x + 5', false],
                    ['y = x + 5', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the degree of 5y³ + y² + 2y − 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['5', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] The sequence 50, 44, 38, 32, … represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Constant decrease of 6 → linear decay.',
                'options' => [
                    ['Linear decay', true],
                    ['Linear growth', false],
                    ['Constant polynomial', false],
                    ['Quadratic pattern', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve: 2x + 9 = 21.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x = 12 → x = 6.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S5] How many variables appear in the polynomial 3z + 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 (only z).',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] If a linear function is written as y = ax + b and represents linear growth, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a > 0.',
                'options' => [
                    ['a > 0', true],
                    ['a < 0', false],
                    ['a = 0', false],
                    ['b > 0', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following points lies on the line y = 2x − 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For x = 4: 2(4) − 3 = 5 → (4, 5).',
                'options' => [
                    ['(4, 5)', true],
                    ['(4, 3)', false],
                    ['(2, 3)', false],
                    ['(0, 3)', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the x-intercept of y = x − 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 7 → (7, 0).',
                'options' => [
                    ['(7, 0)', true],
                    ['(0, −7)', false],
                    ['(−7, 0)', false],
                    ['(0, 7)', false],
                ],
            ],
            [
                'name' => '[Board S5] In the pattern 3, 6, 9, 12, …, the nth term is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3n.',
                'options' => [
                    ['3n', true],
                    ['n + 3', false],
                    ['3n + 1', false],
                    ['3n − 1', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the coefficient of x² in 4x³ − x² + 5x + 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] A line y = (1/2)x passes through (0, 0) and:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When x = 4, y = 2 → (4, 2).',
                'options' => [
                    ['(4, 2)', true],
                    ['(2, 4)', false],
                    ['(4, 8)', false],
                    ['(1, 2)', false],
                ],
            ],
            [
                'name' => '[Board S5] In the expression 4x + 5y + 3, the number 3 is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Constant term.',
                'options' => [
                    ['Constant', true],
                    ['Variable', false],
                    ['Slope', false],
                    ['Degree', false],
                ],
            ],
            [
                'name' => '[Board S5] If two lines have the same slope and the same y-intercept, they are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The exact same (coincident) line.',
                'options' => [
                    ['Coincident (the same line)', true],
                    ['Perpendicular', false],
                    ['Intersecting at one point only', false],
                    ['Skew lines', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In a linear pattern, the difference between consecutive terms is always constant. Reason (R): The nth term is a linear polynomial an + b, so [a(n+1)+b] − [an+b] = a.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): The lines y = 3x + 4 and y = 4x + 3 are parallel. Reason (R): Parallel lines must have equal slopes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (slopes are 3 and 4, which are unequal). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Evaluate p(t) = 3t − 8 at t = 4 and t = −3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(4) = 4; p(−3) = −17.',
                'options' => [
                    ['4 and −17', true],
                    ['4 and −1', false],
                    ['20 and −17', false],
                    ['−4 and 17', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve: 5(x − 1) = 3x + 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5x − 5 = 3x + 7 → 2x = 12 → x = 6.',
                'options' => [
                    ['x = 6', true],
                    ['x = 5', false],
                    ['x = 4', false],
                    ['x = 1', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the slope and y-intercept of 2y = 10x + 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = 5x + 4 → slope = 5, y-intercept = 4.',
                'options' => [
                    ['Slope = 5, y-intercept = 4', true],
                    ['Slope = 10, y-intercept = 8', false],
                    ['Slope = 5, y-intercept = −4', false],
                    ['Slope = 4, y-intercept = 5', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the 12th term of the linear pattern 5, 9, 13, 17, …',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Rule: 4n + 1. For n = 12: 49.',
                'options' => [
                    ['49', true],
                    ['45', false],
                    ['53', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S5] Write a linear equation in x passing through (0, 6) with slope −2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = −2x + 6.',
                'options' => [
                    ['y = −2x + 6', true],
                    ['y = 2x + 6', false],
                    ['y = 6x − 2', false],
                    ['y = −2x − 6', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] The sum of two numbers is 95 and one exceeds the other by 15. Find the numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + (x + 15) = 95 → 2x = 80 → x = 40. Numbers: 40 and 55.',
                'options' => [
                    ['40 and 55', true],
                    ['35 and 60', false],
                    ['45 and 50', false],
                    ['38 and 57', false],
                ],
            ],
            [
                'name' => '[Board S5] A student saves ₹300 initially and deposits ₹120 each week. Write S(w) and find savings after 10 weeks.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'S(w) = 300 + 120w. S(10) = ₹1500.',
                'options' => [
                    ['S(w) = 300 + 120w; ₹1500', true],
                    ['S(w) = 300 + 120w; ₹1380', false],
                    ['S(w) = 120 + 300w; ₹1500', false],
                    ['S(w) = 300 + 120w; ₹1620', false],
                ],
            ],
            [
                'name' => '[Board S5] A scooter bought for ₹60,000 depreciates by ₹4,000 every year. Write V(t) and find its value after 5 years.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V(t) = 60000 − 4000t. V(5) = ₹40,000.',
                'options' => [
                    ['V(t) = 60000 − 4000t; ₹40,000', true],
                    ['V(t) = 60000 − 4000t; ₹44,000', false],
                    ['V(t) = 60000 + 4000t; ₹80,000', false],
                    ['V(t) = 60000 − 4000t; ₹36,000', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the linear equation y = ax + b passing through (1, 4) and (4, 13).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 9/3 = 3; b = 4 − 3 = 1 → y = 3x + 1.',
                'options' => [
                    ['y = 3x + 1', true],
                    ['y = 3x − 1', false],
                    ['y = 2x + 2', false],
                    ['y = 4x', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the coordinates where y = 4x − 8 cuts the x- and y-axes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x-axis: (2, 0). y-axis: (0, −8).',
                'options' => [
                    ['(2, 0) and (0, −8)', true],
                    ['(−2, 0) and (0, 8)', false],
                    ['(4, 0) and (0, −8)', false],
                    ['(2, 0) and (0, 8)', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve: (x/2) + (x/3) = 10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(5x)/6 = 10 → x = 12.',
                'options' => [
                    ['x = 12', true],
                    ['x = 10', false],
                    ['x = 15', false],
                    ['x = 6', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] An internet provider charges a fixed monthly fee plus a per-GB charge. For 8 GB the bill is ₹340; for 16 GB it is ₹500. Find a, b in y = ax + b, and the bill for 25 GB.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '8a = 160 → a = 20, b = 180. Bill for 25 GB = 20(25) + 180 = ₹680.',
                'options' => [
                    ['a = 20, b = 180; 25 GB = ₹680', true],
                    ['a = 20, b = 180; 25 GB = ₹650', false],
                    ['a = 25, b = 140; 25 GB = ₹765', false],
                    ['a = 20, b = 160; 25 GB = ₹660', false],
                ],
            ],
            [
                'name' => '[Board S5] The graph of p(x) passes through (−1, 1) and (2, 10). Find p(x), its x-intercept, and its y-intercept.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a = 9/3 = 3; b = 1 + 3 = 4 → p(x) = 3x + 4. y-int: (0, 4), x-int: (−4/3, 0).',
                'options' => [
                    ['p(x) = 3x + 4; x-int (−4/3, 0), y-int (0, 4)', true],
                    ['p(x) = 3x + 4; x-int (4/3, 0), y-int (0, 4)', false],
                    ['p(x) = 2x + 3; x-int (−3/2, 0), y-int (0, 3)', false],
                    ['p(x) = 3x − 2; x-int (2/3, 0), y-int (0, −2)', false],
                ],
            ],
            [
                'name' => '[Board S5] A square tile pattern grows as 4, 7, 10, 13, … Find the nth term rule, tiles in Stage 25, and which stage has 61 tiles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rule: 3n + 1. Stage 25: 76 tiles. 3n + 1 = 61 → n = 20th stage.',
                'options' => [
                    ['3n + 1; 76 tiles; 20th stage', true],
                    ['3n + 1; 75 tiles; 20th stage', false],
                    ['3n + 1; 76 tiles; 21st stage', false],
                    ['4n; 100 tiles; 15th stage', false],
                ],
            ],
            [
                'name' => '[Board S5] Two-digit number digits differ by 2. When interchanged and added to the original number, the sum is 110. Find both possible numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '11(a + b) = 110 → a + b = 10. With |a − b| = 2 → digits 6 and 4 → 64 and 46.',
                'options' => [
                    ['64 and 46', true],
                    ['73 and 37', false],
                    ['82 and 28', false],
                    ['53 and 35', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Water Tank Draining): A tank holds 500 L and drains at 25 L/min. Find: (i) linear decay function V(t), (ii) volume after 8 min, (iii) time to drain completely.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) V(t) = 500 − 25t. (ii) 500 − 200 = 300 L. (iii) 500/25 = 20 min.',
                'options' => [
                    ['500 − 25t, 300 L, 20 min', true],
                    ['500 − 25t, 350 L, 20 min', false],
                    ['500 − 25t, 300 L, 25 min', false],
                    ['500 + 25t, 700 L, 20 min', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Fitness Class Subscription): A studio charges ₹500 admission plus ₹100 per class. Find: (i) cost formula C(n), (ii) cost for 12 classes, (iii) classes attended if paid ₹1900.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) C(n) = 500 + 100n. (ii) ₹1700. (iii) 100n = 1400 → n = 14 classes.',
                'options' => [
                    ['500 + 100n, ₹1700, 14 classes', true],
                    ['500 + 100n, ₹1700, 15 classes', false],
                    ['500 + 100n, ₹1600, 14 classes', false],
                    ['100 + 500n, ₹1700, 14 classes', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Parallel Roads on Map): Road 1 follows y = −x + 5. Road 2 is parallel and passes through (0, −2). Find: (i) equation of Road 2, (ii) x-intercept of Road 2.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) y = −x − 2. (ii) Set y = 0 → x = −2 → (−2, 0).',
                'options' => [
                    ['y = −x − 2 and (−2, 0)', true],
                    ['y = −x + 2 and (2, 0)', false],
                    ['y = x − 2 and (2, 0)', false],
                    ['y = −x − 2 and (2, 0)', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Linear Polynomials, Board Set-5', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'type' => 1,
                    'duration' => 180,
                    'status' => 1,
                    'created_by' => $admin->id,
                    'total_mark' => 80,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1,
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
