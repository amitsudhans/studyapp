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

class Class10MathsChapter4QuadraticEquationsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 4: Quadratic Equations.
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
                'name' => '[Board S5] The roots of x² − 49 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = ±7.',
                'options' => [
                    ['7 and −7', true],
                    ['49 and −49', false],
                    ['0 and 7', false],
                    ['7 only', false],
                ],
            ],
            [
                'name' => '[Board S5] The discriminant of x² − 2x + 1 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 − 4 = 0.',
                'options' => [
                    ['0', true],
                    ['4', false],
                    ['−4', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S5] If x = −1 is a root of 2x² + kx − 5 = 0, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 − k − 5 = 0 ⇒ k = −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['7', false],
                    ['−7', false],
                ],
            ],
            [
                'name' => '[Board S5] The roots of x² − 8x + 12 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 2)(x − 6) = 0 → 2 and 6.',
                'options' => [
                    ['2 and 6', true],
                    ['−2 and −6', false],
                    ['3 and 4', false],
                    ['1 and 12', false],
                ],
            ],
            [
                'name' => '[Board S5] For what value of k does x² + 8x + k = 0 have equal roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 − 4k = 0 ⇒ k = 16.',
                'options' => [
                    ['16', true],
                    ['−16', false],
                    ['8', false],
                    ['64', false],
                ],
            ],
            [
                'name' => '[Board S5] The discriminant of 2x² + x + 1 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 1 − 8 = −7.',
                'options' => [
                    ['−7', true],
                    ['7', false],
                    ['9', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] The roots of 5x² − 15x = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5x(x − 3) = 0 → 0 and 3.',
                'options' => [
                    ['0 and 3', true],
                    ['0 and −3', false],
                    ['5 and 3', false],
                    ['1 and 3', false],
                ],
            ],
            [
                'name' => '[Board S5] The nature of roots of x² + 5x + 4 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 25 − 16 = 9 > 0 → two distinct real roots.',
                'options' => [
                    ['two distinct real roots', true],
                    ['two equal real roots', false],
                    ['no real roots', false],
                    ['undefined', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of these has equal real roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 14x + 49 = (x − 7)² = 0 has D = 0.',
                'options' => [
                    ['x² − 14x + 49 = 0', true],
                    ['x² − 9 = 0', false],
                    ['x² + 2x + 5 = 0', false],
                    ['x² − 5x + 6 = 0', false],
                ],
            ],
            [
                'name' => '[Board S5] The equation with roots 2 and −5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 2)(x + 5) = x² + 3x − 10 = 0.',
                'options' => [
                    ['x² + 3x − 10 = 0', true],
                    ['x² − 3x − 10 = 0', false],
                    ['x² + 3x + 10 = 0', false],
                    ['x² − 7x + 10 = 0', false],
                ],
            ],
            [
                'name' => '[Board S5] If x = 1/2 is a root of x² + kx − 5/4 = 0, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 + k/2 − 5/4 = 0 ⇒ k/2 = 1 ⇒ k = 2.',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] The positive root of x² − 5x − 14 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 7)(x + 2) = 0 → positive root is 7.',
                'options' => [
                    ['7', true],
                    ['2', false],
                    ['14', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] If 1 − x² + 300 = 0 is written in standard form, it becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−x² + 301 = 0 (or x² − 301 = 0).',
                'options' => [
                    ['−x² + 301 = 0', true],
                    ['x² + 301 = 0', false],
                    ['x² − 299 = 0', false],
                    ['−x² + 299 = 0', false],
                ],
            ],
            [
                'name' => '[Board S5] Discriminant of 3x² − 7x + 4 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '49 − 48 = 1.',
                'options' => [
                    ['1', true],
                    ['97', false],
                    ['−1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] The roots of 3x² − 7x + 4 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(3x − 4)(x − 1) = 0 → 4/3 and 1.',
                'options' => [
                    ['4/3 and 1', true],
                    ['−4/3 and −1', false],
                    ['3/4 and 1', false],
                    ['4 and 1/3', false],
                ],
            ],
            [
                'name' => '[Board S5] The zeroes of ax² + bx + c and the roots of ax² + bx + c = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.3 explicitly states they are the same.',
                'options' => [
                    ['the same', true],
                    ['always opposites', false],
                    ['always reciprocals', false],
                    ['unrelated', false],
                ],
            ],
            [
                'name' => '[Board S5] For which value of k does x² + 2kx + 9 = 0 have equal roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4k² − 36 = 0 ⇒ k² = 9 ⇒ k = ±3.',
                'options' => [
                    ['±3', true],
                    ['3 only', false],
                    ['±9', false],
                    ['±6', false],
                ],
            ],
            [
                'name' => '[Board S5] The roots of x² − 13x + 40 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 5)(x − 8) = 0 → 5 and 8.',
                'options' => [
                    ['5 and 8', true],
                    ['−5 and −8', false],
                    ['4 and 10', false],
                    ['2 and 20', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): x² − 6x + 5 = 0 has two distinct real roots. Reason (R): Its discriminant is (−6)² − 4(1)(5) = 16 > 0.',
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
                'name' => '[Board S5] Assertion (A): The equation 2x² − 4x + 5 = 0 has real equal roots. Reason (R): Its discriminant is (−4)² − 4(2)(5) = −24 < 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (D = −24 < 0 means no real roots). R is true.',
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
                'name' => '[Board S5] Find the roots of x² + 3x − 18 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x + 6)(x − 3) = 0 → −6 and 3.',
                'options' => [
                    ['−6 and 3', true],
                    ['6 and −3', false],
                    ['−6 and −3', false],
                    ['9 and −2', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the discriminant of 3x² − 4x + 2 = 0 and state nature of roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'D = 16 − 24 = −8 < 0 → no real roots.',
                'options' => [
                    ['D = −8; no real roots', true],
                    ['D = 8; distinct real roots', false],
                    ['D = 0; equal real roots', false],
                    ['D = 40; distinct real roots', false],
                ],
            ],
            [
                'name' => '[Board S5] Find k so that 2x² − kx + 8 = 0 has equal real roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'k² = 64 ⇒ k = ±8.',
                'options' => [
                    ['±8', true],
                    ['8 only', false],
                    ['±4', false],
                    ['±16', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 5x² − 14x + 8 = 0 by factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(5x − 4)(x − 2) = 0 → 4/5 and 2.',
                'options' => [
                    ['4/5 and 2', true],
                    ['−4/5 and −2', false],
                    ['5/4 and 2', false],
                    ['4/5 and −2', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 25x² − 9 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(5x − 3)(5x + 3) = 0 → ±3/5.',
                'options' => [
                    ['3/5 and −3/5', true],
                    ['5/3 and −5/3', false],
                    ['9/25 and −9/25', false],
                    ['3 and −3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Solve 9x² − 6x + 1 = 0 by factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 1)² = 0 → equal roots 1/3 and 1/3.',
                'options' => [
                    ['1/3 and 1/3', true],
                    ['−1/3 and −1/3', false],
                    ['1/3 and −1/3', false],
                    ['3 and 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve x² − 8x + 13 = 0 using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 64 − 52 = 12 → x = (8 ± 2√3)/2 = 4 ± √3.',
                'options' => [
                    ['4 ± √3', true],
                    ['8 ± √3', false],
                    ['4 ± 2√3', false],
                    ['−4 ± √3', false],
                ],
            ],
            [
                'name' => '[Board S5] Find two numbers whose sum is 23 and product is 132.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 23x + 132 = (x − 11)(x − 12) = 0 → 11 and 12.',
                'options' => [
                    ['11 and 12', true],
                    ['10 and 13', false],
                    ['9 and 14', false],
                    ['6 and 22', false],
                ],
            ],
            [
                'name' => '[Board S5] Find two consecutive positive integers whose squares sum to 265.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² + (x + 1)² = 265 ⇒ x² + x − 132 = (x + 12)(x − 11) = 0 → 11 and 12.',
                'options' => [
                    ['11 and 12', true],
                    ['10 and 11', false],
                    ['12 and 13', false],
                    ['9 and 10', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 3x² − 2x − 8 = 0 using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 4 + 96 = 100 → x = (2 ± 10)/6 → 2 and −4/3.',
                'options' => [
                    ['2 and −4/3', true],
                    ['−2 and 4/3', false],
                    ['2 and 4/3', false],
                    ['4 and −2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve x + 1/x = 10/3 (x ≠ 0).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3x² − 10x + 3 = (3x − 1)(x − 3) = 0 → 3 and 1/3.',
                'options' => [
                    ['3 and 1/3', true],
                    ['−3 and −1/3', false],
                    ['3 and −1/3', false],
                    ['10 and 1/10', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A rectangular courtyard has area 216 m² and length 6 m more than its breadth. Find its dimensions.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x(x + 6) = 216 ⇒ x² + 6x − 216 = (x + 18)(x − 12) = 0 → breadth = 12 m, length = 18 m.',
                'options' => [
                    ['Breadth = 12 m, length = 18 m', true],
                    ['Breadth = 10 m, length = 16 m', false],
                    ['Breadth = 9 m, length = 24 m', false],
                    ['Breadth = 14 m, length = 20 m', false],
                ],
            ],
            [
                'name' => '[Board S5] The hypotenuse of a right triangle is 25 cm and one side is 17 cm longer than the other. Find both legs.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² + (x + 17)² = 625 ⇒ x² + 17x − 168 = (x + 24)(x − 7) = 0 → 7 cm and 24 cm.',
                'options' => [
                    ['7 cm and 24 cm', true],
                    ['8 cm and 25 cm', false],
                    ['5 cm and 22 cm', false],
                    ['10 cm and 27 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] An express train travels 240 km at a uniform speed. If speed were 20 km/h more, it would take 1 hour less. Find the original speed.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '240/x − 240/(x + 20) = 1 ⇒ x² + 20x − 4800 = (x + 80)(x − 60) = 0 → 60 km/h.',
                'options' => [
                    ['60 km/h', true],
                    ['80 km/h', false],
                    ['40 km/h', false],
                    ['50 km/h', false],
                ],
            ],
            [
                'name' => '[Board S5] The sum of the reciprocals of Rehman\'s ages (in years) 3 years ago and 5 years from now is 1/3. Find his present age.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1/(x − 3) + 1/(x + 5) = 1/3 ⇒ x² − 4x − 21 = (x − 7)(x + 3) = 0 → present age = 7 years.',
                'options' => [
                    ['7 years', true],
                    ['9 years', false],
                    ['10 years', false],
                    ['12 years', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 — Photo Frame Border: A 10 cm × 12 cm photo sits inside a frame of total area (10 + 2x)(12 + 2x) = 224 cm². Find (i) equation, (ii) positive x, (iii) outer dimensions.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4x² + 44x − 104 = 0 ⇒ x² + 11x − 26 = (x + 13)(x − 2) = 0 → x = 2 cm; outer 14 cm × 16 cm.',
                'options' => [
                    ['(i) x² + 11x − 26 = 0, (ii) 2 cm, (iii) 14 cm × 16 cm', true],
                    ['(i) x² − 11x − 26 = 0, (ii) 2 cm, (iii) 14 cm × 16 cm', false],
                    ['(i) x² + 11x − 26 = 0, (ii) 3 cm, (iii) 16 cm × 18 cm', false],
                    ['(i) x² + 22x − 104 = 0, (ii) 4 cm, (iii) 18 cm × 20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 — Craft Sale: Making x lamps costs ₹(30 − x) per lamp; daily total cost is ₹216. Find (i) equation, (ii) roots, (iii) valid lamp counts.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² − 30x + 216 = (x − 12)(x − 18) = 0 → 12 or 18 lamps.',
                'options' => [
                    ['(i) x² − 30x + 216 = 0, (ii) 12 and 18, (iii) 12 or 18 lamps', true],
                    ['(i) x² + 30x + 216 = 0, (ii) −12 and −18, (iii) None', false],
                    ['(i) x² − 30x + 200 = 0, (ii) 10 and 20, (iii) 10 or 20 lamps', false],
                    ['(i) x² − 30x + 216 = 0, (ii) 9 and 21, (iii) 9 or 21 lamps', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 — Discriminant Analysis: Find (i) D of x² − 10x + 21 = 0, (ii) D of 9x² − 6x + 1 = 0, (iii) nature of roots for both.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'D₁ = 100 − 84 = 16 > 0 (distinct real); D₂ = 36 − 36 = 0 (equal real).',
                'options' => [
                    ['(i) 16, (ii) 0, (iii) distinct real; equal real', true],
                    ['(i) 16, (ii) 0, (iii) equal real; no real', false],
                    ['(i) 0, (ii) 16, (iii) equal real; distinct real', false],
                    ['(i) 184, (ii) 0, (iii) distinct real; equal real', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadratic Equations, Board Set-5', $questionsData);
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
