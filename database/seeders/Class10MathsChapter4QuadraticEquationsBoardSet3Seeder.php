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

class Class10MathsChapter4QuadraticEquationsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 4: Quadratic Equations.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Quadratic Equations',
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
                'name' => '[Board S3] The roots of x² − 25 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = ±5.',
                'options' => [
                    ['5 and −5', true],
                    ['25 and −25', false],
                    ['0 and 5', false],
                    ['5 only', false],
                ],
            ],
            [
                'name' => '[Board S3] The discriminant of x² − 6x + 9 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 36 − 36 = 0.',
                'options' => [
                    ['0', true],
                    ['36', false],
                    ['−36', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S3] If x = 2 is a root of 3x² − kx − 2 = 0, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 − 2k − 2 = 0 ⇒ 2k = 10 ⇒ k = 5.',
                'options' => [
                    ['5', true],
                    ['−5', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] The roots of x² + 7x + 12 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x + 3)(x + 4) = 0 → −3 and −4.',
                'options' => [
                    ['−3 and −4', true],
                    ['3 and 4', false],
                    ['−2 and −6', false],
                    ['−1 and −12', false],
                ],
            ],
            [
                'name' => '[Board S3] If 4x² − 4x + k = 0 has equal roots, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 − 16k = 0 ⇒ k = 1.',
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['4', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the discriminant of x² + x + 1 = 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 1 − 4 = −3 (no real roots).',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['5', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] The equation x² + 5x = 0 has roots:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x(x + 5) = 0 → 0 and −5.',
                'options' => [
                    ['0 and −5', true],
                    ['0 and 5', false],
                    ['1 and −5', false],
                    ['5 and −5', false],
                ],
            ],
            [
                'name' => '[Board S3] For ax² + bx + c = 0, if a = 1, b = −5, c = 6, the roots are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 2)(x − 3) = 0 → 2 and 3.',
                'options' => [
                    ['2 and 3', true],
                    ['−2 and −3', false],
                    ['1 and 6', false],
                    ['−1 and −6', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of these equations has NO real roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In x² + 2x + 5 = 0, D = 4 − 20 = −16 < 0.',
                'options' => [
                    ['x² + 2x + 5 = 0', true],
                    ['x² − 4 = 0', false],
                    ['x² − 5x + 6 = 0', false],
                    ['x² − 6x + 9 = 0', false],
                ],
            ],
            [
                'name' => '[Board S3] Which Arab mathematician (about C.E. 800) studied quadratic equations of different types?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.1 credits Al-Khwarizmi (about C.E. 800).',
                'options' => [
                    ['Al-Khwarizmi', true],
                    ['Brahmagupta', false],
                    ['Euclid', false],
                    ['Gauss', false],
                ],
            ],
            [
                'name' => '[Board S3] The roots of (x − 3)(x + 4) = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equating each factor to zero gives 3 and −4.',
                'options' => [
                    ['3 and −4', true],
                    ['−3 and 4', false],
                    ['3 and 4', false],
                    ['−3 and −4', false],
                ],
            ],
            [
                'name' => '[Board S3] If b = 0 in ax² + bx + c = 0 (a > 0, c < 0), the two roots are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² = −c/a > 0 → equal in magnitude and opposite in sign.',
                'options' => [
                    ['equal in magnitude, opposite in sign', true],
                    ['both zero', false],
                    ['both negative', false],
                    ['not real', false],
                ],
            ],
            [
                'name' => '[Board S3] If the sum of two numbers is 10 and product is 21, the quadratic equation is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 10x + 21 = 0.',
                'options' => [
                    ['x² − 10x + 21 = 0', true],
                    ['x² + 10x + 21 = 0', false],
                    ['x² − 10x − 21 = 0', false],
                    ['x² − 21x + 10 = 0', false],
                ],
            ],
            [
                'name' => '[Board S3] The roots of x² − 10x + 21 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 3)(x − 7) = 0 → 3 and 7.',
                'options' => [
                    ['3 and 7', true],
                    ['−3 and −7', false],
                    ['1 and 21', false],
                    ['4 and 6', false],
                ],
            ],
            [
                'name' => '[Board S3] For 2x² + 8x + 8 = 0, the discriminant is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 − 64 = 0.',
                'options' => [
                    ['0', true],
                    ['64', false],
                    ['−64', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S3] The equation 2x² − 3x + 1 = 0 has x = 1 as a root. The other root is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product of roots = c/a = 1/2 ⇒ other root = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['−1/2', false],
                    ['2', false],
                    ['3/2', false],
                ],
            ],
            [
                'name' => '[Board S3] If x² + kx + 16 = 0 has equal positive roots, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'k² = 64 ⇒ k = ±8. For positive roots, −k/2 > 0 ⇒ k = −8.',
                'options' => [
                    ['−8', true],
                    ['8', false],
                    ['16', false],
                    ['−16', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the degree of a quadratic equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A quadratic equation has degree 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): x² − 12x + 36 = 0 has two equal real roots. Reason (R): Its discriminant is (−12)² − 4(1)(36) = 0.',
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
                'name' => '[Board S3] Assertion (A): The equation x² + 5x + 6 = 0 has no real roots. Reason (R): Its discriminant is 5² − 4(1)(6) = 1 > 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 1 > 0 means two distinct real roots (A is false). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Find the roots of x² − 8x + 15 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 3)(x − 5) = 0 → 3 and 5.',
                'options' => [
                    ['3 and 5', true],
                    ['−3 and −5', false],
                    ['1 and 15', false],
                    ['3 and −5', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the discriminant of 4x² − 4x + 5 = 0 and state the nature of roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'D = 16 − 80 = −64 < 0 → no real roots.',
                'options' => [
                    ['D = −64; no real roots', true],
                    ['D = 64; two distinct real roots', false],
                    ['D = 0; equal real roots', false],
                    ['D = −16; no real roots', false],
                ],
            ],
            [
                'name' => '[Board S3] Find k if 3x² + kx + 12 = 0 has equal roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'k² = 144 ⇒ k = ±12.',
                'options' => [
                    ['±12', true],
                    ['12 only', false],
                    ['±6', false],
                    ['±36', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the roots of 2x² − 7x + 6 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2x − 3)(x − 2) = 0 → 3/2 and 2.',
                'options' => [
                    ['3/2 and 2', true],
                    ['−3/2 and −2', false],
                    ['3 and 1', false],
                    ['3/2 and −2', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the roots of 9x² − 16 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3x − 4)(3x + 4) = 0 → ±4/3.',
                'options' => [
                    ['4/3 and −4/3', true],
                    ['3/4 and −3/4', false],
                    ['16/9 and −16/9', false],
                    ['4 and −4', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Solve 6x² − 13x + 6 = 0 by factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 2)(2x − 3) = 0 → 2/3 and 3/2.',
                'options' => [
                    ['2/3 and 3/2', true],
                    ['−2/3 and −3/2', false],
                    ['1/3 and 3', false],
                    ['2 and 3/2', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve x² − 6x + 4 = 0 using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 36 − 16 = 20 → x = (6 ± 2√5)/2 = 3 ± √5.',
                'options' => [
                    ['3 ± √5', true],
                    ['6 ± √5', false],
                    ['3 ± 2√5', false],
                    ['−3 ± √5', false],
                ],
            ],
            [
                'name' => '[Board S3] Find two numbers whose sum is 21 and product is 108.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 21x + 108 = (x − 9)(x − 12) = 0 → 9 and 12.',
                'options' => [
                    ['9 and 12', true],
                    ['8 and 13', false],
                    ['6 and 18', false],
                    ['10 and 11', false],
                ],
            ],
            [
                'name' => '[Board S3] Find two consecutive odd positive integers whose product is 143.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x(x + 2) = 143 ⇒ x² + 2x − 143 = (x + 13)(x − 11) = 0 → 11 and 13.',
                'options' => [
                    ['11 and 13', true],
                    ['9 and 11', false],
                    ['13 and 15', false],
                    ['7 and 9', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the roots of 5x² − 6x − 2 = 0 using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 36 + 40 = 76 → x = (6 ± 2√19)/10 = (3 ± √19)/5.',
                'options' => [
                    ['(3 ± √19)/5', true],
                    ['(6 ± √19)/5', false],
                    ['(3 ± √19)/10', false],
                    ['(−3 ± √19)/5', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the value of p for which px² − 14x + 8 = 0 has one root 6 times the other.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Roots α, 6α → 7α = 14/p ⇒ α = 2/p; 6α² = 8/p ⇒ 24/p² = 8/p ⇒ p = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] A rectangular garden has area 240 m² and length 4 m more than twice its breadth. Find its breadth and length.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x(2x + 4) = 240 ⇒ x² + 2x − 120 = (x + 12)(x − 10) = 0 → breadth = 10 m, length = 24 m.',
                'options' => [
                    ['Breadth = 10 m, length = 24 m', true],
                    ['Breadth = 12 m, length = 20 m', false],
                    ['Breadth = 8 m, length = 30 m', false],
                    ['Breadth = 15 m, length = 16 m', false],
                ],
            ],
            [
                'name' => '[Board S3] The hypotenuse of a right triangle is 17 cm and one side is 7 cm longer than the other. Find both legs.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² + (x + 7)² = 289 ⇒ x² + 7x − 120 = (x + 15)(x − 8) = 0 → 8 cm and 15 cm.',
                'options' => [
                    ['8 cm and 15 cm', true],
                    ['7 cm and 14 cm', false],
                    ['9 cm and 16 cm', false],
                    ['5 cm and 12 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A car travels 300 km at a uniform speed. If the speed were 10 km/h more, it would take 1 hour less. Find the original speed.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '300/x − 300/(x + 10) = 1 ⇒ x² + 10x − 3000 = (x + 60)(x − 50) = 0 → 50 km/h.',
                'options' => [
                    ['50 km/h', true],
                    ['60 km/h', false],
                    ['40 km/h', false],
                    ['45 km/h', false],
                ],
            ],
            [
                'name' => '[Board S3] The sum of squares of two consecutive natural numbers is 221. Find the numbers and verify.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² + (x + 1)² = 221 ⇒ x² + x − 110 = (x + 11)(x − 10) = 0 → 10 and 11 (100 + 121 = 221).',
                'options' => [
                    ['10 and 11', true],
                    ['9 and 10', false],
                    ['11 and 12', false],
                    ['8 and 9', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 — Square Park Path: A square lawn of side x m is bordered by a path giving total area (x + 2)² = 196 m². Find (i) expanded equation, (ii) positive value of x, (iii) lawn area.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² + 4x − 192 = 0 ⇒ x + 2 = 14 ⇒ x = 12 m; lawn area = 144 m².',
                'options' => [
                    ['(i) x² + 4x − 192 = 0, (ii) 12 m, (iii) 144 m²', true],
                    ['(i) x² + 4x + 192 = 0, (ii) 14 m, (iii) 196 m²', false],
                    ['(i) x² + 2x − 192 = 0, (ii) 12 m, (iii) 144 m²', false],
                    ['(i) x² + 4x − 192 = 0, (ii) 10 m, (iii) 100 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 — Toy Production: Each toy costs ₹(40 − x) and daily total cost is ₹375. Find (i) equation, (ii) roots, (iii) valid toy counts.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² − 40x + 375 = (x − 15)(x − 25) = 0 → 15 or 25 toys.',
                'options' => [
                    ['(i) x² − 40x + 375 = 0, (ii) 15 and 25, (iii) 15 or 25 toys', true],
                    ['(i) x² + 40x + 375 = 0, (ii) −15 and −25, (iii) None', false],
                    ['(i) x² − 40x + 300 = 0, (ii) 10 and 30, (iii) 10 or 30 toys', false],
                    ['(i) x² − 40x + 375 = 0, (ii) 12 and 28, (iii) 12 or 28 toys', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 — Discriminant Check: Compare D₁ of x² − 8x + 16 = 0 and D₂ of 2x² − 5x + 4 = 0. Find (i) D₁, (ii) D₂, (iii) nature of roots.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'D₁ = 64 − 64 = 0 (equal real roots); D₂ = 25 − 32 = −7 (no real roots).',
                'options' => [
                    ['(i) 0, (ii) −7, (iii) equal real; no real roots', true],
                    ['(i) 0, (ii) 7, (iii) equal real; distinct real', false],
                    ['(i) 16, (ii) −7, (iii) distinct real; no real', false],
                    ['(i) 0, (ii) −32, (iii) equal real; no real', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadratic Equations, Board Set-3', $questionsData);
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
