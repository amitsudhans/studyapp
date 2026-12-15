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

class Class10MathsChapter4QuadraticEquationsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 4: Quadratic Equations.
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
                'name' => '[Board S2] Which of these is a quadratic equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x + 1)² = 2(x − 3) simplifies to x² + 7 = 0 (quadratic, Ex 4.1 Q1(i)).',
                'options' => [
                    ['(x + 1)² = 2(x − 3)', true],
                    ['(x − 2)(x + 1) = (x − 1)(x + 3)', false],
                    ['x² + 3x + 1 = (x − 2)²', false],
                    ['x(x + 1) + 8 = (x + 2)(x − 2)', false],
                ],
            ],
            [
                'name' => '[Board S2] The quadratic formula for ax² + bx + c = 0 (a ≠ 0) is valid for real roots provided:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Real roots exist iff b² − 4ac ≥ 0.',
                'options' => [
                    ['b² − 4ac ≥ 0', true],
                    ['b² − 4ac < 0', false],
                    ['b > 0', false],
                    ['c > 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Which book published in Europe in C.E. 1145 by Abraham bar Hiyya Ha-Nasi gave complete solutions to quadratic equations?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.1 cites Liber embadorum.',
                'options' => [
                    ['Liber embadorum', true],
                    ['Elements', false],
                    ['Disquisitiones Arithmeticae', false],
                    ['Principia', false],
                ],
            ],
            [
                'name' => '[Board S2] If D > 0, the quadratic equation has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'b² − 4ac > 0 gives two distinct real roots.',
                'options' => [
                    ['two distinct real roots', true],
                    ['two equal real roots', false],
                    ['no real roots', false],
                    ['one real root only', false],
                ],
            ],
            [
                'name' => '[Board S2] The roots of x² − 9 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² = 9 ⇒ x = ±3.',
                'options' => [
                    ['3 and −3', true],
                    ['9 and −9', false],
                    ['0 and 3', false],
                    ['3 only', false],
                ],
            ],
            [
                'name' => '[Board S2] The discriminant of x² + 4x + 4 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 − 16 = 0.',
                'options' => [
                    ['0', true],
                    ['16', false],
                    ['−16', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S2] If x = −2 is a root of x² + 5x + c = 0, then c equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 − 10 + c = 0 ⇒ c = 6.',
                'options' => [
                    ['6', true],
                    ['−6', false],
                    ['14', false],
                    ['−14', false],
                ],
            ],
            [
                'name' => '[Board S2] The roots of x² − 6x + 9 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 3)² = 0 → 3 and 3.',
                'options' => [
                    ['3 and 3', true],
                    ['−3 and −3', false],
                    ['3 and −3', false],
                    ['9 and 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Standard form of 4x − 3x² + 2 = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Write terms in descending powers of x: −3x² + 4x + 2 = 0 (or 3x² − 4x − 2 = 0).',
                'options' => [
                    ['−3x² + 4x + 2 = 0', true],
                    ['4x + 2 − 3x² = 0', false],
                    ['2 − 3x² + 4x = 0', false],
                    ['3x² + 4x + 2 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] The equation x² − 2x = (−2)(3 − x) simplifies to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 2x = −6 + 2x ⇒ x² − 4x + 6 = 0.',
                'options' => [
                    ['x² − 4x + 6 = 0', true],
                    ['x² + 4x + 6 = 0', false],
                    ['x² − 6 = 0', false],
                    ['−4x + 6 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] For what value of k does x² + 6x + k = 0 have equal roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 − 4k = 0 ⇒ k = 9.',
                'options' => [
                    ['9', true],
                    ['−9', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S2] The roots of x² − 7x + 12 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 3)(x − 4) = 0 → 3 and 4.',
                'options' => [
                    ['3 and 4', true],
                    ['−3 and −4', false],
                    ['2 and 6', false],
                    ['1 and 12', false],
                ],
            ],
            [
                'name' => '[Board S2] Which civilisation is widely believed to have first solved quadratic equations?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.1 notes many believe Babylonians were the first.',
                'options' => [
                    ['Babylonians', true],
                    ['Romans', false],
                    ['Egyptians', false],
                    ['Mayans', false],
                ],
            ],
            [
                'name' => '[Board S2] The equation (x − 2)² + 1 = 2x − 3 (Example 2(i)) simplifies to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 4x + 5 = 2x − 3 ⇒ x² − 6x + 8 = 0.',
                'options' => [
                    ['x² − 6x + 8 = 0', true],
                    ['x² − 2x + 8 = 0', false],
                    ['x² − 6x + 2 = 0', false],
                    ['x² + 6x + 8 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] The equation x(2x + 3) = x² + 1 (Example 2(iii)) simplifies to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x² + 3x = x² + 1 ⇒ x² + 3x − 1 = 0.',
                'options' => [
                    ['x² + 3x − 1 = 0', true],
                    ['x² − 3x + 1 = 0', false],
                    ['3x² + 3x − 1 = 0', false],
                    ['x² + 3x + 1 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] If b² − 4ac = 0 in 9x² − 6x + 1 = 0, the repeated root is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = −(−6)/(18) = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['−1/3', false],
                    ['3', false],
                    ['1/9', false],
                ],
            ],
            [
                'name' => '[Board S2] If the discriminant of a quadratic equation is 49, its roots are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = 49 > 0 (perfect square) → two distinct real roots.',
                'options' => [
                    ['two distinct real roots', true],
                    ['two equal real roots', false],
                    ['no real roots', false],
                    ['undefined', false],
                ],
            ],
            [
                'name' => '[Board S2] The roots of x² + x − 20 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x + 5)(x − 4) = 0 → −5 and 4.',
                'options' => [
                    ['−5 and 4', true],
                    ['5 and −4', false],
                    ['−5 and −4', false],
                    ['10 and −2', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The equation 3x² − 2x + 1/3 = 0 has equal real roots. Reason (R): Its discriminant is (−2)² − 4(3)(1/3) = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Example 9).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): (x − 2)(x + 1) = (x − 1)(x + 3) is a quadratic equation. Reason (R): On simplifying, the x² terms cancel out leaving −3x + 1 = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (it simplifies to linear −3x + 1 = 0). R is true.',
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
                'name' => '[Board S2] Find the discriminant of 3x² − 5x + 2 = 0 and state the nature of its roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'D = 25 − 24 = 1 > 0 → two distinct real roots.',
                'options' => [
                    ['D = 1; two distinct real roots', true],
                    ['D = 0; two equal real roots', false],
                    ['D = −1; no real roots', false],
                    ['D = 49; two distinct real roots', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the roots of x² − 5x + 6 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 2)(x − 3) = 0 → 2 and 3.',
                'options' => [
                    ['2 and 3', true],
                    ['−2 and −3', false],
                    ['1 and 6', false],
                    ['2 and −3', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify (x − 3)(2x + 1) = x(x + 5) to standard quadratic form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x² − 5x − 3 = x² + 5x ⇒ x² − 10x − 3 = 0.',
                'options' => [
                    ['x² − 10x − 3 = 0', true],
                    ['x² − 3 = 0', false],
                    ['x² + 10x − 3 = 0', false],
                    ['3x² − 10x − 3 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Find k so that x² + 4x + k = 0 has two equal real roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 − 4k = 0 ⇒ k = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['8', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the roots of 4x² − 12x + 9 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2x − 3)² = 0 → 3/2 and 3/2.',
                'options' => [
                    ['3/2 and 3/2', true],
                    ['−3/2 and −3/2', false],
                    ['3/2 and −3/2', false],
                    ['2/3 and 2/3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Solve x² − 4x − 12 = 0 by factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 6)(x + 2) = 0 → 6 and −2.',
                'options' => [
                    ['6 and −2', true],
                    ['−6 and 2', false],
                    ['4 and −3', false],
                    ['12 and −1', false],
                ],
            ],
            [
                'name' => '[Board S2] Solve 3x² + 5x − 2 = 0 using the quadratic formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 25 + 24 = 49 → x = (−5 ± 7)/6 → 1/3 and −2.',
                'options' => [
                    ['1/3 and −2', true],
                    ['−1/3 and 2', false],
                    ['3 and −2', false],
                    ['1/3 and 2', false],
                ],
            ],
            [
                'name' => '[Board S2] Represent: area of rectangular plot is 528 m²; length is 1 m more than twice its breadth (Ex 4.1 Q2(i)).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x(2x + 1) = 528 ⇒ 2x² + x − 528 = 0 (breadth = 16 m, length = 33 m).',
                'options' => [
                    ['2x² + x − 528 = 0', true],
                    ['x² + 2x − 528 = 0', false],
                    ['2x² − x − 528 = 0', false],
                    ['2x² + x + 528 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the dimensions of the rectangular plot in Ex 4.1 Q2(i) (2x² + x − 528 = 0).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 16)(2x + 33) = 0 → breadth = 16 m, length = 33 m.',
                'options' => [
                    ['Breadth = 16 m, length = 33 m', true],
                    ['Breadth = 12 m, length = 44 m', false],
                    ['Breadth = 15 m, length = 31 m', false],
                    ['Breadth = 18 m, length = 37 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify x³ − 4x² − x + 1 = (x − 2)³ and decide if it is quadratic (Ex 4.1 Q1(viii)).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 2)³ = x³ − 6x² + 12x − 8. Simplifying gives 2x² − 13x + 9 = 0 (quadratic).',
                'options' => [
                    ['Yes; simplifies to 2x² − 13x + 9 = 0', true],
                    ['No; it remains cubic', false],
                    ['Yes; simplifies to 2x² + 13x − 9 = 0', false],
                    ['No; x² terms cancel out', false],
                ],
            ],
            [
                'name' => '[Board S2] Find two consecutive even positive integers whose product is 168.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x(x + 2) = 168 ⇒ x² + 2x − 168 = (x + 14)(x − 12) = 0 → 12 and 14.',
                'options' => [
                    ['12 and 14', true],
                    ['10 and 12', false],
                    ['14 and 16', false],
                    ['11 and 13', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A cottage industry produces toys; cost of each toy is (55 − x) and total cost is ₹750 (Ex 1(ii)). Find the possible numbers of toys produced.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² − 55x + 750 = (x − 25)(x − 30) = 0 → 25 or 30 toys.',
                'options' => [
                    ['25 or 30 toys', true],
                    ['20 or 35 toys', false],
                    ['15 or 40 toys', false],
                    ['10 or 45 toys', false],
                ],
            ],
            [
                'name' => '[Board S2] Rohan\'s mother is 26 years older than him. The product of their ages 3 years from now will be 360 (Ex 4.1 Q2(iii)). Find Rohan\'s present age.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x + 3)(x + 29) = 360 ⇒ x² + 32x − 273 = (x + 39)(x − 7) = 0 → Rohan is 7 years old.',
                'options' => [
                    ['7 years', true],
                    ['9 years', false],
                    ['10 years', false],
                    ['12 years', false],
                ],
            ],
            [
                'name' => '[Board S2] A train travels 480 km at a uniform speed. If the speed were 8 km/h less, it would take 3 hours more (Ex 4.1 Q2(iv)). Find the uniform speed of the train.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '480/(x − 8) − 480/x = 3 ⇒ x² − 8x − 1280 = (x − 40)(x + 32) = 0 → 40 km/h.',
                'options' => [
                    ['40 km/h', true],
                    ['32 km/h', false],
                    ['48 km/h', false],
                    ['50 km/h', false],
                ],
            ],
            [
                'name' => '[Board S2] Is it possible for two friends\' ages to sum to 20 years with the product of their ages 4 years ago equal to 48 (Ex 4.3 Q4)? Justify with the discriminant.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x − 4)(16 − x) = 48 ⇒ x² − 20x + 112 = 0. D = 400 − 448 = −48 < 0 → NOT possible.',
                'options' => [
                    ['No; x² − 20x + 112 = 0 has D = −48 < 0', true],
                    ['Yes; ages are 8 and 12 years', false],
                    ['Yes; ages are 10 and 10 years', false],
                    ['No; D = 0 gives negative ages', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 — Quadratic Formula Check: Solve 2x² − 7x + 3 = 0. Find (i) D, (ii) √D, (iii) both roots.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'D = 49 − 24 = 25; √D = 5; x = (7 ± 5)/4 → 3 and 1/2.',
                'options' => [
                    ['(i) 25, (ii) 5, (iii) 3 and 1/2', true],
                    ['(i) 25, (ii) 5, (iii) −3 and −1/2', false],
                    ['(i) 73, (ii) √73, (iii) 3 and 1/2', false],
                    ['(i) 25, (ii) 5, (iii) 6 and 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 — Consecutive Integers (Ex 4.1 Q2(ii)): Product of two consecutive positive integers is 306. Find (i) equation, (ii) smaller integer, (iii) larger integer.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² + x − 306 = (x + 18)(x − 17) = 0 → 17 and 18.',
                'options' => [
                    ['(i) x² + x − 306 = 0, (ii) 17, (iii) 18', true],
                    ['(i) x² − x − 306 = 0, (ii) 17, (iii) 18', false],
                    ['(i) x² + x − 306 = 0, (ii) 16, (iii) 17', false],
                    ['(i) x² + x − 306 = 0, (ii) 18, (iii) 19', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 — Testing Equal Roots: For (k − 1)x² + 2(k − 1)x + 2 = 0 (k ≠ 1), find (i) a, b, c, (ii) discriminant equation, (iii) value of k for equal roots.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'D = 4(k − 1)² − 8(k − 1) = 4(k − 1)(k − 3) = 0. Since k ≠ 1, k = 3.',
                'options' => [
                    ['k = 3', true],
                    ['k = 1 only', false],
                    ['k = −3', false],
                    ['k = 2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadratic Equations, Board Set-2', $questionsData);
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
