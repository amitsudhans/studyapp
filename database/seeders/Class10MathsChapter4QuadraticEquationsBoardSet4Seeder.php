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

class Class10MathsChapter4QuadraticEquationsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 4: Quadratic Equations.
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
                'name' => '[Board S4] The roots of x² − 36 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² = 36 ⇒ x = ±6.',
                'options' => [
                    ['6 and −6', true],
                    ['36 and −36', false],
                    ['0 and 6', false],
                    ['6 only', false],
                ],
            ],
            [
                'name' => '[Board S4] The discriminant of x² − 10x + 25 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 − 100 = 0.',
                'options' => [
                    ['0', true],
                    ['100', false],
                    ['−100', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S4] If x = 3 is a root of x² − 5x + k = 0, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 − 15 + k = 0 ⇒ k = 6.',
                'options' => [
                    ['6', true],
                    ['−6', false],
                    ['9', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S4] The roots of x² − 9x + 20 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 4)(x − 5) = 0 → 4 and 5.',
                'options' => [
                    ['4 and 5', true],
                    ['−4 and −5', false],
                    ['2 and 10', false],
                    ['1 and 20', false],
                ],
            ],
            [
                'name' => '[Board S4] For what value of k does 9x² + 6x + k = 0 have equal real roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 − 36k = 0 ⇒ k = 1.',
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['3', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S4] The discriminant of 3x² + 2x + 1 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 4 − 12 = −8.',
                'options' => [
                    ['−8', true],
                    ['8', false],
                    ['16', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] The roots of 3x² − 9x = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3x(x − 3) = 0 → 0 and 3.',
                'options' => [
                    ['0 and 3', true],
                    ['0 and −3', false],
                    ['3 and −3', false],
                    ['1 and 3', false],
                ],
            ],
            [
                'name' => '[Board S4] The nature of roots of x² − 4x + 1 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 16 − 4 = 12 > 0 → two distinct real roots.',
                'options' => [
                    ['two distinct real roots', true],
                    ['two equal real roots', false],
                    ['no real roots', false],
                    ['three real roots', false],
                ],
            ],
            [
                'name' => '[Board S4] If D = 0 for a quadratic equation ax² + bx + c = 0, then the roots are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both equal roots are −b/(2a).',
                'options' => [
                    ['real and equal', true],
                    ['real and distinct', false],
                    ['not real', false],
                    ['always integers', false],
                ],
            ],
            [
                'name' => '[Board S4] Which equation has roots −1 and 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x + 1)(x − 4) = x² − 3x − 4 = 0.',
                'options' => [
                    ['x² − 3x − 4 = 0', true],
                    ['x² + 3x − 4 = 0', false],
                    ['x² − 3x + 4 = 0', false],
                    ['x² + 5x + 4 = 0', false],
                ],
            ],
            [
                'name' => '[Board S4] If one root of x² − 4x + k = 0 is equal to the other, then k is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 − 4k = 0 ⇒ k = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['2', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S4] The positive root of x² − 2x − 8 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 4)(x + 2) = 0 → positive root is 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['8', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] If x(x − 3) = 10, the standard form is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 3x − 10 = 0.',
                'options' => [
                    ['x² − 3x − 10 = 0', true],
                    ['x² + 3x − 10 = 0', false],
                    ['x² − 3x + 10 = 0', false],
                    ['x² − 13x = 0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the discriminant of 5x² − 6x + 1 = 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 − 20 = 16.',
                'options' => [
                    ['16', true],
                    ['56', false],
                    ['−16', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] The roots of 5x² − 6x + 1 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5x − 1)(x − 1) = 0 → 1/5 and 1.',
                'options' => [
                    ['1/5 and 1', true],
                    ['−1/5 and −1', false],
                    ['5 and 1', false],
                    ['1/5 and −1', false],
                ],
            ],
            [
                'name' => '[Board S4] For which value of k does 2x² − kx + 2 = 0 have no real roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'k² − 16 < 0 ⇒ −4 < k < 4 (e.g., k = 2).',
                'options' => [
                    ['k = 2', true],
                    ['k = 4', false],
                    ['k = 5', false],
                    ['k = −6', false],
                ],
            ],
            [
                'name' => '[Board S4] The equation (2x − 1)(x − 3) = (x + 5)(x − 1) simplifies to (Ex 4.1 Q1(v)):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x² − 7x + 3 = x² + 4x − 5 ⇒ x² − 11x + 8 = 0.',
                'options' => [
                    ['x² − 11x + 8 = 0', true],
                    ['x² + 11x − 8 = 0', false],
                    ['x² − 3x + 8 = 0', false],
                    ['3x² − 11x + 8 = 0', false],
                ],
            ],
            [
                'name' => '[Board S4] The roots of x² − 11x + 28 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 4)(x − 7) = 0 → 4 and 7.',
                'options' => [
                    ['4 and 7', true],
                    ['−4 and −7', false],
                    ['2 and 14', false],
                    ['1 and 28', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): x² + 6x + 9 = 0 has two equal real roots. Reason (R): It can be written as (x + 3)² = 0, so D = 0.',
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
                'name' => '[Board S4] Assertion (A): The equation (x + 2)³ = 2x(x² − 1) is quadratic (Ex 4.1 Q1(vii)). Reason (R): Simplifying gives −x³ + 6x² + 14x + 8 = 0, which has degree 3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (it is cubic, degree 3). R is true.',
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
                'name' => '[Board S4] Find the roots of x² − 2x − 15 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 5)(x + 3) = 0 → 5 and −3.',
                'options' => [
                    ['5 and −3', true],
                    ['−5 and 3', false],
                    ['5 and 3', false],
                    ['15 and −1', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the discriminant of 2x² + 5x − 3 = 0 and state nature of roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'D = 25 + 24 = 49 > 0 → two distinct real roots.',
                'options' => [
                    ['D = 49; two distinct real roots', true],
                    ['D = 1; two distinct real roots', false],
                    ['D = −49; no real roots', false],
                    ['D = 0; equal real roots', false],
                ],
            ],
            [
                'name' => '[Board S4] Find k so that 4x² − kx + 9 = 0 has two equal real roots.',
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
                'name' => '[Board S4] Solve 3x² − 7x + 2 = 0 by factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3x − 1)(x − 2) = 0 → 1/3 and 2.',
                'options' => [
                    ['1/3 and 2', true],
                    ['−1/3 and −2', false],
                    ['3 and 1/2', false],
                    ['1/3 and −2', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve 16x² − 25 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(4x − 5)(4x + 5) = 0 → ±5/4.',
                'options' => [
                    ['5/4 and −5/4', true],
                    ['4/5 and −4/5', false],
                    ['25/16 and −25/16', false],
                    ['5 and −5', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Solve 4x² + 4√3x + 3 = 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x + √3)² = 0 → equal roots −√3/2 and −√3/2.',
                'options' => [
                    ['−√3/2 and −√3/2', true],
                    ['√3/2 and √3/2', false],
                    ['−√3 and √3', false],
                    ['−2√3 and −2√3', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve x² − 4x + 1 = 0 using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 12 → x = (4 ± 2√3)/2 = 2 ± √3.',
                'options' => [
                    ['2 ± √3', true],
                    ['4 ± √3', false],
                    ['2 ± 2√3', false],
                    ['−2 ± √3', false],
                ],
            ],
            [
                'name' => '[Board S4] Find two numbers whose sum is 19 and product is 84.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 19x + 84 = (x − 7)(x − 12) = 0 → 7 and 12.',
                'options' => [
                    ['7 and 12', true],
                    ['6 and 14', false],
                    ['8 and 11', false],
                    ['9 and 10', false],
                ],
            ],
            [
                'name' => '[Board S4] Find two consecutive positive integers whose squares sum to 145.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² + (x + 1)² = 145 ⇒ x² + x − 72 = (x + 9)(x − 8) = 0 → 8 and 9.',
                'options' => [
                    ['8 and 9', true],
                    ['7 and 8', false],
                    ['9 and 10', false],
                    ['6 and 7', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve 2x² − 5x − 3 = 0 by quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 25 + 24 = 49 → x = (5 ± 7)/4 → 3 and −1/2.',
                'options' => [
                    ['3 and −1/2', true],
                    ['−3 and 1/2', false],
                    ['3 and 1/2', false],
                    ['6 and −1', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve 1/x − 1/(x − 2) = 3 (x ≠ 0, 2) using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−2 = 3x(x − 2) ⇒ 3x² − 6x + 2 = 0. D = 36 − 24 = 12 → x = (3 ± √3)/3.',
                'options' => [
                    ['(3 ± √3)/3', true],
                    ['(6 ± √3)/3', false],
                    ['(3 ± √6)/3', false],
                    ['(1 ± √3)/3', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A rectangular field has area 180 m² and length 3 m more than its breadth. Find its breadth and length.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x(x + 3) = 180 ⇒ x² + 3x − 180 = (x + 15)(x − 12) = 0 → breadth = 12 m, length = 15 m.',
                'options' => [
                    ['Breadth = 12 m, length = 15 m', true],
                    ['Breadth = 10 m, length = 18 m', false],
                    ['Breadth = 9 m, length = 20 m', false],
                    ['Breadth = 15 m, length = 18 m', false],
                ],
            ],
            [
                'name' => '[Board S4] The base of a right triangle is 4 cm more than its altitude. If the hypotenuse is 20 cm, find both legs.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² + (x + 4)² = 400 ⇒ x² + 4x − 192 = (x + 16)(x − 12) = 0 → 12 cm and 16 cm.',
                'options' => [
                    ['12 cm and 16 cm', true],
                    ['10 cm and 14 cm', false],
                    ['14 cm and 18 cm', false],
                    ['8 cm and 12 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A bus travels 360 km at a uniform speed. If speed were 5 km/h more, it would take 1 hour less. Find the original speed.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '360/x − 360/(x + 5) = 1 ⇒ x² + 5x − 1800 = (x + 45)(x − 40) = 0 → 40 km/h.',
                'options' => [
                    ['40 km/h', true],
                    ['45 km/h', false],
                    ['35 km/h', false],
                    ['50 km/h', false],
                ],
            ],
            [
                'name' => '[Board S4] The difference of squares of two positive integers is 180. The square of the smaller is 8 times the larger. Find both numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² − 8x − 180 = (x − 18)(x + 10) = 0 → larger = 18; smaller² = 144 → smaller = 12.',
                'options' => [
                    ['18 and 12', true],
                    ['20 and 14', false],
                    ['16 and 10', false],
                    ['18 and 10', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 — Swimming Pool Design: Perimeter is 60 m and area is 200 m². Find (i) equation in width x, (ii) roots, (iii) dimensions.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x(30 − x) = 200 ⇒ x² − 30x + 200 = (x − 10)(x − 20) = 0 → 10 m × 20 m.',
                'options' => [
                    ['(i) x² − 30x + 200 = 0, (ii) 10 and 20, (iii) 10 m × 20 m', true],
                    ['(i) x² + 30x + 200 = 0, (ii) −10 and −20, (iii) Not possible', false],
                    ['(i) x² − 60x + 200 = 0, (ii) 10 and 20, (iii) 10 m × 20 m', false],
                    ['(i) x² − 30x + 200 = 0, (ii) 15 and 15, (iii) 15 m × 15 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 — Pottery Workshop: Each pot costs ₹(2x + 5) and daily total cost is ₹168. Find (i) equation, (ii) positive root x, (iii) cost per pot.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x(2x + 5) = 168 ⇒ 2x² + 5x − 168 = (x − 8)(2x + 21) = 0 → x = 8 pots; cost = ₹21 each.',
                'options' => [
                    ['(i) 2x² + 5x − 168 = 0, (ii) 8 pots, (iii) ₹21', true],
                    ['(i) 2x² − 5x − 168 = 0, (ii) 8 pots, (iii) ₹21', false],
                    ['(i) 2x² + 5x − 168 = 0, (ii) 7 pots, (iii) ₹24', false],
                    ['(i) x² + 5x − 168 = 0, (ii) 8 pots, (iii) ₹19', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 — Nature of Roots Comparison: Compare 4x² − 12x + 9 = 0 and 3x² − 2x + 5 = 0. Find (i) D₁, (ii) D₂, (iii) nature of both.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'D₁ = 144 − 144 = 0 (equal real); D₂ = 4 − 60 = −56 (no real roots).',
                'options' => [
                    ['(i) 0, (ii) −56, (iii) equal real; no real roots', true],
                    ['(i) 0, (ii) 56, (iii) equal real; distinct real', false],
                    ['(i) 12, (ii) −56, (iii) distinct real; no real', false],
                    ['(i) 0, (ii) −60, (iii) equal real; no real', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadratic Equations, Board Set-4', $questionsData);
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
