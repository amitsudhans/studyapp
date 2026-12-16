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

class Class9MathsChapter4AlgebraicIdentitiesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 4: Exploring Algebraic Identities.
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
                'name' => 'Chapter 4: Exploring Algebraic Identities',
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
                'name' => '[Board S2] For the consecutive square numbers 25, 36, 49, what is (25 + 49) − (2 × 36) (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '74 − 72 = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 4.2, a square of side (a + b) is partitioned into two squares and two rectangles. What are the areas of the two rectangles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.2: Each rectangle has area ab, giving 2ab together.',
                'options' => [
                    ['ab each', true],
                    ['a² and b²', false],
                    ['2a and 2b', false],
                    ['ab/2 each', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 2, when a = −2 and b = −3, what is the value of a² + 2ab + b²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 12 + 9 = 25 = (−5)² = (a + b)².',
                'options' => [
                    ['25', true],
                    ['1', false],
                    ['13', false],
                    ['−25', false],
                ],
            ],
            [
                'name' => '[Board S2] Find (64)² using (a + b)² (Ex Set 4.1 Q2i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(60 + 4)² = 3600 + 480 + 16 = 4096.',
                'options' => [
                    ['4096', true],
                    ['3616', false],
                    ['4086', false],
                    ['4196', false],
                ],
            ],
            [
                'name' => '[Board S2] What can you say about a and b if (a + b)² < a² + b² (Think and Reflect p. 71)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2ab < 0 ⇒ ab < 0, meaning a and b have opposite signs.',
                'options' => [
                    ['a and b have opposite signs (ab < 0)', true],
                    ['a and b have the same sign (ab > 0)', false],
                    ['At least one of a or b is 0', false],
                    ['a = b', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 4s² + 20st + 25t² (Ex Set 4.2 Q1ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2s)² + 2(2s)(5t) + (5t)² = (2s + 5t)².',
                'options' => [
                    ['(2s + 5t)²', true],
                    ['(2s − 5t)²', false],
                    ['(4s + 5t)²', false],
                    ['(2s + 25t)²', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 49x² + 28xy + 4y² (Ex Set 4.2 Q1iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(7x)² + 2(7x)(2y) + (2y)² = (7x + 2y)².',
                'options' => [
                    ['(7x + 2y)²', true],
                    ['(7x − 2y)²', false],
                    ['(7x + 4y)²', false],
                    ['(49x + 2y)²', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate (299)² using (a − b)² (Ex Set 4.2 Q2iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(300 − 1)² = 90000 − 600 + 1 = 89401.',
                'options' => [
                    ['89401', true],
                    ['89999', false],
                    ['89400', false],
                    ['90601', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 9, 119² is expanded as (100 + 10 + 9)². What is its value?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10000 + 100 + 81 + 2000 + 1800 + 180 = 14161.',
                'options' => [
                    ['14161', true],
                    ['14181', false],
                    ['13961', false],
                    ['14261', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 16y² − 24y + 9 (Ex Set 4.3 Q2i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4y)² − 2(4y)(3) + 3² = (4y − 3)².',
                'options' => [
                    ['(4y − 3)²', true],
                    ['(4y + 3)²', false],
                    ['(4y − 3)(4y + 3)', false],
                    ['(8y − 3)²', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate 17 × 21 using (a − b)(a + b) (End-of-Chapter Ex Q2i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(19 − 2)(19 + 2) = 19² − 2² = 361 − 4 = 357.',
                'options' => [
                    ['357', true],
                    ['365', false],
                    ['347', false],
                    ['361', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate 24 × 16 using a suitable identity (End-of-Chapter Ex Q2iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(20 + 4)(20 − 4) = 400 − 16 = 384.',
                'options' => [
                    ['384', true],
                    ['416', false],
                    ['396', false],
                    ['364', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor s² − 11s + 24 (Ex Set 4.4 Q1i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−3) + (−8) = −11 and (−3)(−8) = 24 ⇒ (s − 3)(s − 8).',
                'options' => [
                    ['(s − 3)(s − 8)', true],
                    ['(s + 3)(s + 8)', false],
                    ['(s − 4)(s − 6)', false],
                    ['(s − 12)(s + 2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor r² − r − 42 (Ex Set 4.4 Q3iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−7) + 6 = −1 and (−7)(6) = −42 ⇒ (r − 7)(r + 6).',
                'options' => [
                    ['(r − 7)(r + 6)', true],
                    ['(r + 7)(r − 6)', false],
                    ['(r − 14)(r + 3)', false],
                    ['(r − 21)(r + 2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Expand (2s + 7)(2s − 7) (End-of-Chapter Ex Q1ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2s)² − 7² = 4s² − 49.',
                'options' => [
                    ['4s² − 49', true],
                    ['4s² + 49', false],
                    ['2s² − 49', false],
                    ['4s² − 28s − 49', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the product (−3x + 4)² (End-of-Chapter Ex Q1i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−3x)² + 2(−3x)(4) + 4² = 9x² − 24x + 16.',
                'options' => [
                    ['9x² − 24x + 16', true],
                    ['9x² + 24x + 16', false],
                    ['9x² − 12x + 16', false],
                    ['−9x² − 24x + 16', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 9m² − 12m + 4 (End-of-Chapter Ex Q3viii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(3m)² − 2(3m)(2) + 2² = (3m − 2)².',
                'options' => [
                    ['(3m − 2)²', true],
                    ['(3m + 2)²', false],
                    ['(3m − 2)(3m + 2)', false],
                    ['(9m − 2)²', false],
                ],
            ],
            [
                'name' => '[Board S2] In the expansion of (a − b)³ = a³ − 3a²b + 3ab² − b³, how do the signs of the four terms appear?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.7: Two positive and two negative terms appearing alternately (+, −, +, −).',
                'options' => [
                    ['Alternately (+, −, +, −)', true],
                    ['All negative (−, −, −, −)', false],
                    ['Two positive then two negative (+, +, −, −)', false],
                    ['All positive (+, +, +, +)', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Both James’s method (a² − 2ab + b²)(a + b) and Reshma’s method (a − b)(a² − b²) correctly evaluate (a − b)²(a + b). Reason (R): Multiplication is associative, and (a − b)(a + b) = a² − b².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains why both methods give a³ − a²b − ab² + b³ (Think and Reflect p. 82).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): x³ − y³ = (x − y)(x² − xy + y²). Reason (R): Expanding (x − y)(x² + xy + y²) yields x³ − y³.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (middle sign should be +xy, not −xy). R is true (Section 4.7).',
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
                'name' => '[Board S2] Expand (x + 1/(2y))² (Ex Set 4.1 Q1v).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² + 2(x)(1/(2y)) + 1/(4y²) = x² + x/y + 1/(4y²).',
                'options' => [
                    ['x² + x/y + 1/(4y²)', true],
                    ['x² + 2x/y + 1/(4y²)', false],
                    ['x² + x/(2y) + 1/(2y²)', false],
                    ['x² + 1/(4y²)', false],
                ],
            ],
            [
                'name' => '[Board S2] Expand (1/x + 1/y)² (Ex Set 4.1 Q1vi).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1/x² + 2/(xy) + 1/y².',
                'options' => [
                    ['1/x² + 2/(xy) + 1/y²', true],
                    ['1/x² + 1/(xy) + 1/y²', false],
                    ['1/x² + 1/y²', false],
                    ['1/x² − 2/(xy) + 1/y²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find (205)² using (a + b)² (Ex Set 4.1 Q2iii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(200 + 5)² = 40000 + 2000 + 25 = 42025.',
                'options' => [
                    ['42025', true],
                    ['40025', false],
                    ['41025', false],
                    ['42225', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate (p² + 1/2)(p² − 1/2) (End-of-Chapter Ex Q1iii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(p²)² − (1/2)² = p⁴ − 1/4.',
                'options' => [
                    ['p⁴ − 1/4', true],
                    ['p⁴ + 1/4', false],
                    ['p² − 1/4', false],
                    ['p⁴ − 1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Find possible expressions for the length and breadth of a rectangle whose area is 36s² − 49t² (End-of-Chapter Ex Q5ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(6s)² − (7t)² = (6s + 7t)(6s − 7t).',
                'options' => [
                    ['(6s + 7t) and (6s − 7t)', true],
                    ['(6s − 7t) and (6s − 7t)', false],
                    ['(9s + 7t) and (4s − 7t)', false],
                    ['(6s + 49t) and (6s − t)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Expand (7x/5 + 3y/2)² (Ex Set 4.1 Q1ii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '49x²/25 + 2(7x/5)(3y/2) + 9y²/4 = 49x²/25 + 21xy/5 + 9y²/4.',
                'options' => [
                    ['49x²/25 + 21xy/5 + 9y²/4', true],
                    ['49x²/25 + 21xy/10 + 9y²/4', false],
                    ['49x²/25 + 42xy/5 + 9y²/4', false],
                    ['49x²/5 + 21xy/5 + 9y²/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 64p² + (32/3)pq + (4/9)q² (Ex Set 4.2 Q1iv).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(8p)² + 2(8p)(2q/3) + (2q/3)² = (8p + 2q/3)².',
                'options' => [
                    ['(8p + 2q/3)²', true],
                    ['(8p − 2q/3)²', false],
                    ['(8p + 4q/3)²', false],
                    ['(4p + 2q/3)²', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 9a² + b² + 4c² − 6ab + 12ac − 4bc (Ex Set 4.4 Q3i).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3a)² + (−b)² + (2c)² + 2(3a)(−b) + 2(−b)(2c) + 2(2c)(3a) = (3a − b + 2c)².',
                'options' => [
                    ['(3a − b + 2c)²', true],
                    ['(3a + b − 2c)²', false],
                    ['(3a + b + 2c)²', false],
                    ['(3a − b − 2c)²', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify (p⁴ − 16) / (p² − 4p + 4), assuming denominator ≠ 0 (Ex Set 4.5 Q1vi).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '[(p² + 4)(p + 2)(p − 2)] / (p − 2)² = (p² + 4)(p + 2) / (p − 2).',
                'options' => [
                    ['(p² + 4)(p + 2) / (p − 2)', true],
                    ['(p² + 4)(p − 2) / (p + 2)', false],
                    ['(p² − 4)(p + 2) / (p − 2)', false],
                    ['(p² + 4) / (p − 2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify (4x² + 4x + 1) / (4x² − 1), assuming denominator ≠ 0 (End-of-Chapter Ex Q4i).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x + 1)² / [(2x + 1)(2x − 1)] = (2x + 1) / (2x − 1).',
                'options' => [
                    ['(2x + 1) / (2x − 1)', true],
                    ['(2x − 1) / (2x + 1)', false],
                    ['(2x + 1) / (4x − 1)', false],
                    ['2x + 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the missing factor: (____)(x + 1) = 3x² − 4x − 7 (Ex Set 4.4 Q1ii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 7)(x + 1) = 3x² + 3x − 7x − 7 = 3x² − 4x − 7.',
                'options' => [
                    ['3x − 7', true],
                    ['3x + 7', false],
                    ['3x − 4', false],
                    ['x − 7', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Evaluate (199)³ using the identity (a − b)³ (End-of-Chapter Ex Q2v).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(200 − 1)³ = 8000000 − 3(40000)(1) + 3(200)(1) − 1 = 8000000 − 120000 + 600 − 1 = 7880599.',
                'options' => [
                    ['7880599', true],
                    ['7880601', false],
                    ['7990599', false],
                    ['7879599', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor 27b³ − 1/(64b³) using x³ − y³ (End-of-Chapter Ex Q3iii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(3b)³ − (1/(4b))³ = (3b − 1/(4b))(9b² + 3/4 + 1/(16b²)).',
                'options' => [
                    ['(3b − 1/(4b))(9b² + 3/4 + 1/(16b²))', true],
                    ['(3b − 1/(4b))(9b² − 3/4 + 1/(16b²))', false],
                    ['(3b + 1/(4b))(9b² − 3/4 + 1/(16b²))', false],
                    ['(3b − 1/(4b))³', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the value of x³ + y³ − 12xy + 64 when x + y = −4 (End-of-Chapter Ex Q13i).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rewrite as x³ + y³ + 4³ − 3(x)(y)(4). Since x + y + 4 = 0, the identity gives x³ + y³ + 64 − 12xy = 0.',
                'options' => [
                    ['0', true],
                    ['64', false],
                    ['−64', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S2] Factor the expression n³ − n to verify it is always divisible by 6 for all natural numbers n (End-of-Chapter Ex Q12).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'n³ − n = n(n² − 1) = (n − 1)n(n + 1), a product of 3 consecutive integers — always divisible by both 2 and 3, hence by 6.',
                'options' => [
                    ['(n − 1)n(n + 1); product of 3 consecutive integers is divisible by 2 and 3', true],
                    ['n(n − 1)²; divisible by 6 because of n²', false],
                    ['(n + 1)(n² − n); divisible only for even n', false],
                    ['n(n + 1)(n + 2); only works for n > 6', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Area of Rectangular Pool in Hastas, End-of-Chapter Ex Q9): A rectangular pool has area 2x² + 7x + 3 square hastas and width (2x + 1) hastas. Find its length.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2x² + 7x + 3 = 2x² + 6x + x + 3 = (2x + 1)(x + 3). So length = (x + 3) hastas.',
                'options' => [
                    ['(x + 3) hastas', true],
                    ['(x + 1) hastas', false],
                    ['(2x + 3) hastas', false],
                    ['(x + 6) hastas', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Number & Its Reciprocal, End-of-Chapter Ex Q8): If a number plus its reciprocal equals 10/3, find the number.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + 1/x = 10/3 ⇒ 3x² − 10x + 3 = 0 ⇒ (3x − 1)(x − 3) = 0 ⇒ x = 3 or x = 1/3.',
                'options' => [
                    ['3 or 1/3', true],
                    ['2 or 1/2', false],
                    ['−3 or −1/3', false],
                    ['5 or 1/5', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Algebra Tiles Product, Fig. 4.8): A rectangle has side lengths (2x + 3) and (3x + 1). How many x²-tiles, x-tiles, and unit tiles form its area?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(2x + 3)(3x + 1) = 6x² + 11x + 3 → six x²-tiles, eleven x-tiles, and three unit tiles.',
                'options' => [
                    ['6 x²-tiles, 11 x-tiles, 3 unit tiles', true],
                    ['6 x²-tiles, 9 x-tiles, 3 unit tiles', false],
                    ['5 x²-tiles, 11 x-tiles, 3 unit tiles', false],
                    ['6 x²-tiles, 11 x-tiles, 4 unit tiles', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Exploring Algebraic Identities, Board Set-2', $questionsData);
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
