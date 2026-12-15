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

class Class10MathsChapter4QuadraticEquationsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 4: Quadratic Equations.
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
                'name' => '[Board S1] The standard form of a quadratic equation is ax² + bx + c = 0 where:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.2: a, b, c are real numbers and a ≠ 0.',
                'options' => [
                    ['a ≠ 0', true],
                    ['b ≠ 0', false],
                    ['c ≠ 0', false],
                    ['a = 0', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian mathematician derived the quadratic formula by completing the square (C.E. 1025)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.1 credits Sridharacharya (C.E. 1025), as quoted by Bhaskara II.',
                'options' => [
                    ['Sridharacharya', true],
                    ['Euclid', false],
                    ['Al-Khwarizmi', false],
                    ['Abraham bar Hiyya Ha-Nasi', false],
                ],
            ],
            [
                'name' => '[Board S1] The discriminant of the quadratic equation ax² + bx + c = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Discriminant D = b² − 4ac.',
                'options' => [
                    ['b² − 4ac', true],
                    ['b² + 4ac', false],
                    ['4ac − b²', false],
                    ['b − 4ac', false],
                ],
            ],
            [
                'name' => '[Board S1] A quadratic equation ax² + bx + c = 0 has two equal real roots if:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal (coincident) real roots occur when b² − 4ac = 0.',
                'options' => [
                    ['b² − 4ac = 0', true],
                    ['b² − 4ac > 0', false],
                    ['b² − 4ac < 0', false],
                    ['b = 0', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is NOT a quadratic equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x(x + 1) + 8 = (x + 2)(x − 2) simplifies to x + 12 = 0 (linear, Example 2(ii)).',
                'options' => [
                    ['x(x + 1) + 8 = (x + 2)(x − 2)', true],
                    ['(x − 2)² + 1 = 2x − 3', false],
                    ['x(2x + 3) = x² + 1', false],
                    ['(x + 2)³ = x³ − 4', false],
                ],
            ],
            [
                'name' => '[Board S1] The roots of x² − 3x − 10 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 5)(x + 2) = 0 → x = 5 and x = −2.',
                'options' => [
                    ['5 and −2', true],
                    ['−5 and 2', false],
                    ['5 and 2', false],
                    ['10 and −1', false],
                ],
            ],
            [
                'name' => '[Board S1] The discriminant of 2x² − 4x + 3 = 0 (Example 7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = (−4)² − 4(2)(3) = 16 − 24 = −8.',
                'options' => [
                    ['−8', true],
                    ['8', false],
                    ['40', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] If b² − 4ac < 0, the quadratic equation ax² + bx + c = 0 has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Negative discriminant means no real roots.',
                'options' => [
                    ['no real roots', true],
                    ['two distinct real roots', false],
                    ['two equal real roots', false],
                    ['three real roots', false],
                ],
            ],
            [
                'name' => '[Board S1] If x = 1 is a root of 2x² − 3x + k = 0, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(1) − 3(1) + k = 0 ⇒ k = 1.',
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['5', false],
                    ['−5', false],
                ],
            ],
            [
                'name' => '[Board S1] When b² − 4ac = 0, both equal roots of ax² + bx + c = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From the quadratic formula with D = 0, x = −b/(2a).',
                'options' => [
                    ['−b/(2a)', true],
                    ['b/(2a)', false],
                    ['−b/a', false],
                    ['c/a', false],
                ],
            ],
            [
                'name' => '[Board S1] The roots of 100x² − 20x + 1 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10x − 1)² = 0 → 1/10 and 1/10.',
                'options' => [
                    ['1/10 and 1/10', true],
                    ['1/10 and −1/10', false],
                    ['10 and 10', false],
                    ['1/20 and 1/20', false],
                ],
            ],
            [
                'name' => '[Board S1] A quadratic equation can have at most how many roots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.3: any quadratic equation has at most two roots.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S1] The product of two consecutive positive integers is 306. Taking the smaller as x, the equation is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x(x + 1) = 306 ⇒ x² + x − 306 = 0.',
                'options' => [
                    ['x² + x − 306 = 0', true],
                    ['x² − x − 306 = 0', false],
                    ['x² + x + 306 = 0', false],
                    ['2x + 1 = 306', false],
                ],
            ],
            [
                'name' => '[Board S1] The roots of 2x² + x − 6 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2x − 3)(x + 2) = 0 → 3/2 and −2.',
                'options' => [
                    ['3/2 and −2', true],
                    ['−3/2 and 2', false],
                    ['3 and −2', false],
                    ['1/2 and −6', false],
                ],
            ],
            [
                'name' => '[Board S1] The equation x² + 3x + 1 = (x − 2)² simplifies to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + 3x + 1 = x² − 4x + 4 ⇒ 7x − 3 = 0 (not quadratic).',
                'options' => [
                    ['7x − 3 = 0 (not quadratic)', true],
                    ['2x² + 7x − 3 = 0 (quadratic)', false],
                    ['x² + 7x − 3 = 0 (quadratic)', false],
                    ['−x + 5 = 0 (not quadratic)', false],
                ],
            ],
            [
                'name' => '[Board S1] The nature of roots of 3x² − 2x + 1/3 = 0 (Example 9) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = (−2)² − 4(3)(1/3) = 4 − 4 = 0 → two equal real roots.',
                'options' => [
                    ['two equal real roots', true],
                    ['two distinct real roots', false],
                    ['no real roots', false],
                    ['three real roots', false],
                ],
            ],
            [
                'name' => '[Board S1] The roots of 2x² − 5x + 3 = 0 (Example 3) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2x − 3)(x − 1) = 0 → 1 and 3/2.',
                'options' => [
                    ['1 and 3/2', true],
                    ['−1 and −3/2', false],
                    ['1 and 3', false],
                    ['2 and 3/2', false],
                ],
            ],
            [
                'name' => '[Board S1] Who gave an explicit formula to solve ax² + bx = c in ancient India (C.E. 598–665)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.1 notes Brahmagupta (C.E. 598–665).',
                'options' => [
                    ['Brahmagupta', true],
                    ['Euclid', false],
                    ['Al-Khwarizmi', false],
                    ['Gauss', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): (x + 2)³ = x³ − 4 is a quadratic equation. Reason (R): Expanding and simplifying gives 6x² + 12x + 12 = 0, i.e., x² + 2x + 2 = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Example 2(iv)).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): 2x² − 4x + 3 = 0 has two distinct real roots. Reason (R): Its discriminant is b² − 4ac = −8 < 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (D = −8 < 0 means no real roots, Example 7). R is true.',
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
                'name' => '[Board S1] Find the roots of 6x² − x − 2 = 0 by factorisation (Example 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3x − 2)(2x + 1) = 0 → 2/3 and −1/2.',
                'options' => [
                    ['2/3 and −1/2', true],
                    ['−2/3 and 1/2', false],
                    ['2 and −1/3', false],
                    ['1/3 and −2', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the roots of 2x² − x + 1/8 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Multiply by 8: 16x² − 8x + 1 = (4x − 1)² = 0 → 1/4 and 1/4.',
                'options' => [
                    ['1/4 and 1/4', true],
                    ['1/2 and 1/2', false],
                    ['−1/4 and −1/4', false],
                    ['1/8 and 1/8', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the discriminant and nature of roots of 2x² − 3x + 5 = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'D = 9 − 40 = −31 < 0 → no real roots.',
                'options' => [
                    ['D = −31; no real roots', true],
                    ['D = 31; two distinct real roots', false],
                    ['D = 0; two equal roots', false],
                    ['D = −49; no real roots', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of k for which 2x² + kx + 3 = 0 has two equal roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'D = k² − 24 = 0 ⇒ k = ±2√6.',
                'options' => [
                    ['±2√6', true],
                    ['±6', false],
                    ['±√6', false],
                    ['±4√3', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of k for which kx(x − 2) + 6 = 0 has two equal roots.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'kx² − 2kx + 6 = 0 → D = 4k² − 24k = 4k(k − 6) = 0. Since k ≠ 0 (quadratic), k = 6.',
                'options' => [
                    ['k = 6', true],
                    ['k = 0 or 6', false],
                    ['k = −6', false],
                    ['k = 3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find the roots of 3x² − 2√6x + 2 = 0 (Example 5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(√3x − √2)² = 0 → equal roots √(2/3), √(2/3).',
                'options' => [
                    ['√(2/3) and √(2/3)', true],
                    ['√(3/2) and √(3/2)', false],
                    ['−√(2/3) and √(2/3)', false],
                    ['√2 and √3', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the roots of √2x² + 7x + 5√2 = 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x + √2)(√2x + 5) = 0 → −√2 and −5/√2.',
                'options' => [
                    ['−√2 and −5/√2', true],
                    ['√2 and 5/√2', false],
                    ['−√2 and 5√2', false],
                    ['−5 and −√2', false],
                ],
            ],
            [
                'name' => '[Board S1] Find two numbers whose sum is 27 and product is 182.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 27x + 182 = (x − 13)(x − 14) = 0 → 13 and 14.',
                'options' => [
                    ['13 and 14', true],
                    ['12 and 15', false],
                    ['11 and 16', false],
                    ['10 and 17', false],
                ],
            ],
            [
                'name' => '[Board S1] Find two consecutive positive integers, sum of whose squares is 365.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² + (x + 1)² = 365 ⇒ x² + x − 182 = (x + 14)(x − 13) = 0 → 13 and 14.',
                'options' => [
                    ['13 and 14', true],
                    ['12 and 13', false],
                    ['14 and 15', false],
                    ['11 and 12', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the nature and value of roots of 3x² − 4√3x + 4 = 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 48 − 48 = 0 → two equal real roots: 2/√3 and 2/√3.',
                'options' => [
                    ['Equal real roots: 2/√3, 2/√3', true],
                    ['No real roots', false],
                    ['Distinct real roots: √3, −√3', false],
                    ['Equal real roots: −2/√3, −2/√3', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the nature and roots of 2x² − 6x + 3 = 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 36 − 24 = 12 > 0 → roots = (6 ± 2√3)/4 = (3 ± √3)/2.',
                'options' => [
                    ['Distinct real roots: (3 ± √3)/2', true],
                    ['Equal real roots: 3/2, 3/2', false],
                    ['No real roots', false],
                    ['Distinct real roots: (3 ± √6)/2', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A prayer hall has carpet area 300 m² and length 1 m more than twice its breadth (Ex 6). Find its breadth and length.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2x² + x − 300 = (x − 12)(2x + 25) = 0 → breadth = 12 m, length = 25 m.',
                'options' => [
                    ['Breadth = 12 m, length = 25 m', true],
                    ['Breadth = 10 m, length = 30 m', false],
                    ['Breadth = 15 m, length = 20 m', false],
                    ['Breadth = 12.5 m, length = 24 m', false],
                ],
            ],
            [
                'name' => '[Board S1] The altitude of a right triangle is 7 cm less than its base. If the hypotenuse is 13 cm, find the other two sides.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² + (x − 7)² = 169 ⇒ x² − 7x − 60 = (x − 12)(x + 5) = 0 → base = 12 cm, altitude = 5 cm.',
                'options' => [
                    ['Base = 12 cm, altitude = 5 cm', true],
                    ['Base = 10 cm, altitude = 3 cm', false],
                    ['Base = 11 cm, altitude = 4 cm', false],
                    ['Base = 13 cm, altitude = 6 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] A cottage industry produces pottery articles. Cost of each article is 3 more than twice the articles produced. Total cost is ₹90. Find articles produced and cost per article.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x(2x + 3) = 90 ⇒ 2x² + 3x − 90 = (x − 6)(2x + 15) = 0 → x = 6 articles, cost = ₹15 each.',
                'options' => [
                    ['6 articles; ₹15 each', true],
                    ['5 articles; ₹18 each', false],
                    ['9 articles; ₹10 each', false],
                    ['10 articles; ₹9 each', false],
                ],
            ],
            [
                'name' => '[Board S1] A rectangular park has perimeter 80 m and area 400 m². Is it possible to design it? If so, find its length and breadth.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x(40 − x) = 400 ⇒ x² − 40x + 400 = (x − 20)² = 0 (D = 0). Yes: length = 20 m, breadth = 20 m.',
                'options' => [
                    ['Yes; length = 20 m, breadth = 20 m', true],
                    ['No; discriminant is negative', false],
                    ['Yes; length = 25 m, breadth = 16 m', false],
                    ['Yes; length = 30 m, breadth = 10 m', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 — Circular Park Pole (Ex 8): Park diameter AB = 13 m; pole P on boundary satisfies AP − BP = 7 m. Find (i) equation in BP = x, (ii) discriminant, (iii) distances BP and AP.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² + (x + 7)² = 169 ⇒ x² + 7x − 60 = 0; D = 49 + 240 = 289; x = 5 m (BP), AP = 12 m.',
                'options' => [
                    ['(i) x² + 7x − 60 = 0, (ii) 289, (iii) BP = 5 m, AP = 12 m', true],
                    ['(i) x² − 7x − 60 = 0, (ii) 289, (iii) BP = 12 m, AP = 5 m', false],
                    ['(i) x² + 7x + 60 = 0, (ii) −191, (iii) Not possible', false],
                    ['(i) x² + 7x − 60 = 0, (ii) 169, (iii) BP = 6 m, AP = 13 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 — Marbles Problem (Ex 1(i)): John & Jivanti have 45 marbles together; each loses 5, product is 124. Find (i) equation, (ii) roots, (iii) starting counts.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(x − 5)(40 − x) = 124 ⇒ x² − 45x + 324 = (x − 9)(x − 36) = 0 → 9 and 36 marbles.',
                'options' => [
                    ['(i) x² − 45x + 324 = 0, (ii) 9 and 36, (iii) 9 & 36 marbles', true],
                    ['(i) x² + 45x + 324 = 0, (ii) −9 and −36, (iii) Not possible', false],
                    ['(i) x² − 45x + 200 = 0, (ii) 5 and 40, (iii) 5 & 40 marbles', false],
                    ['(i) x² − 45x + 324 = 0, (ii) 12 and 33, (iii) 12 & 33 marbles', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 — Mango Grove (Ex 4.3 Q3): Length is twice breadth and area is 800 m². Find (i) equation in breadth x, (ii) D, (iii) breadth and length.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2x² = 800 ⇒ x² − 400 = 0; D = 1600 > 0; breadth = 20 m, length = 40 m.',
                'options' => [
                    ['(i) x² − 400 = 0, (ii) 1600, (iii) 20 m and 40 m', true],
                    ['(i) x² − 800 = 0, (ii) 3200, (iii) 20 m and 40 m', false],
                    ['(i) x² + 400 = 0, (ii) −1600, (iii) Not possible', false],
                    ['(i) 2x² − 400 = 0, (ii) 800, (iii) 10 m and 20 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadratic Equations, Board Set-1', $questionsData);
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
