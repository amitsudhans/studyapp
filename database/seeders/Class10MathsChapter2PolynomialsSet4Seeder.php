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

class Class10MathsChapter2PolynomialsSet4Seeder extends Seeder
{
    /**
     * Seed Set 4 (50 Questions, 150 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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
                'name' => 'Chapter 2: Polynomials',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (1 Mark each)';
        $secB = 'Section B: Very Short Answer Questions (2 Marks each)';
        $secC = 'Section C: Short Answer Questions (3 Marks each)';
        $secD = 'Section D: Long Answer Questions (5 Marks each)';
        $secE = 'Section E: Case Study-Based Questions (4 Marks each)';

        $questionsData = [
            // Section A (Q1–Q10, 1 Mark each)
            [
                'name' => 'The degree of the zero polynomial is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The degree of the zero polynomial is not defined.',
                'options' => [
                    ['not defined', true],
                    ['0', false],
                    ['1', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => 'If the graph of y = p(x) intersects the x-axis at 5 distinct points, the minimum possible degree of p(x) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since a polynomial of degree n has at most n zeroes, having 5 distinct zeroes implies degree ≥ 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['3', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'The zeroes of p(x) = x² − 5x are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x(x − 5) = 0 gives x = 0 and x = 5.',
                'options' => [
                    ['0 and 5', true],
                    ['0 and −5', false],
                    ['1 and 5', false],
                    ['−5 and 5', false],
                ],
            ],
            [
                'name' => 'If α, β are the zeroes of x² + 6x + 8, then αβ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product of zeroes αβ = c/a = 8/1 = 8.',
                'options' => [
                    ['8', true],
                    ['−8', false],
                    ['6', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => 'Which of the following is NOT a quadratic polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x³ + 1 has degree 3 (cubic), so it is not quadratic.',
                'options' => [
                    ['x³ + 1', true],
                    ['y² − 2', false],
                    ['2 − x² + √3x', false],
                    ['4z² + 1/7', false],
                ],
            ],
            [
                'name' => 'The number of quadratic polynomials having zeroes −2 and 5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Any polynomial k(x² − 3x − 10) for non-zero real k shares those zeroes—infinitely many (more than 3).',
                'options' => [
                    ['infinitely many (more than 3)', true],
                    ['1', false],
                    ['2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'If α, β, γ are zeroes of x³ + 2x² − 5x − 6, then αβγ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product αβγ = −d/a = −(−6)/1 = 6.',
                'options' => [
                    ['6', true],
                    ['−6', false],
                    ['−2', false],
                    ['−5', false],
                ],
            ],
            [
                'name' => 'If the graph of a quadratic polynomial y = ax² + bx + c lies completely below the x-axis, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opening downwards requires a < 0, and staying below the x-axis means it has 0 real zeroes.',
                'options' => [
                    ['a < 0 and 0 real zeroes', true],
                    ['a > 0 and 0 real zeroes', false],
                    ['a < 0 and 2 real zeroes', false],
                    ['a > 0 and 1 real zero', false],
                ],
            ],
            [
                'name' => 'Assertion (A): p(x) = 3x + 9 has zero −3. Reason (R): The zero of ax + b (a ≠ 0) is −b/a.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and −9/3 = −3 directly uses R.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => 'Assertion (A): A cubic polynomial must have 3 distinct real zeroes. Reason (R): A polynomial of degree 3 can have at most 3 zeroes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (e.g., x³ has only 1 zero). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B (Q11–Q20, 2 Marks each)
            [
                'name' => 'Find the zeroes of p(x) = x² − 25.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 5)(x + 5) = 0 gives x = 5 and x = −5.',
                'options' => [
                    ['5 and −5', true],
                    ['0 and 5', false],
                    ['25 and −25', false],
                    ['1 and −25', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(t) = 3t² + 12t.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3t(t + 4) = 0 gives t = 0 and t = −4.',
                'options' => [
                    ['0 and −4', true],
                    ['0 and 4', false],
                    ['3 and −12', false],
                    ['−3 and −4', false],
                ],
            ],
            [
                'name' => 'If 3 is a zero of x² − kx + 6, find k.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 − 3k + 6 = 0 ⇒ 3k = 15 ⇒ k = 5.',
                'options' => [
                    ['5', true],
                    ['−5', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Find the sum and product of zeroes of 4x² + 8x − 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sum = −8/4 = −2; product = −3/4.',
                'options' => [
                    ['Sum = −2, product = −3/4', true],
                    ['Sum = 2, product = −3/4', false],
                    ['Sum = −2, product = 3/4', false],
                    ['Sum = −8, product = −3', false],
                ],
            ],
            [
                'name' => 'Write a quadratic polynomial whose sum and product of zeroes are 5 and 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − 5x + 6.',
                'options' => [
                    ['x² − 5x + 6', true],
                    ['x² + 5x + 6', false],
                    ['x² − 5x − 6', false],
                    ['x² − 6x + 5', false],
                ],
            ],
            [
                'name' => 'Find the zero of p(x) = 4x + 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4x + 12 = 0 ⇒ x = −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['−1/3', false],
                    ['−12', false],
                ],
            ],
            [
                'name' => 'Evaluate p(x) = 2x³ − x² + 3x − 1 at x = −1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(−1) = −2 − 1 − 3 − 1 = −7.',
                'options' => [
                    ['−7', true],
                    ['−5', false],
                    ['5', false],
                    ['−3', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of x² − 3x + 2, find α² + β².',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Zeroes are 1 and 2 → α² + β² = 1 + 4 = 5.',
                'options' => [
                    ['5', true],
                    ['9', false],
                    ['7', false],
                    ['13', false],
                ],
            ],
            [
                'name' => 'Where does the graph of y = 3x − 6 intersect the x-axis?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3x − 6 = 0 ⇒ x = 2 → (2, 0).',
                'options' => [
                    ['(2, 0)', true],
                    ['(−2, 0)', false],
                    ['(0, −6)', false],
                    ['(0, 2)', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of x² − 4x + 1, find 1/α + 1/β.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'α + β = 4, αβ = 1 → (α + β)/(αβ) = 4/1 = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['1/4', false],
                    ['−1/4', false],
                ],
            ],

            // Section C (Q21–Q30, 3 Marks each)
            [
                'name' => 'Find the zeroes of p(x) = x² − 8x + 15 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 3)(x − 5) = 0 → zeroes 3, 5; sum = 8, product = 15.',
                'options' => [
                    ['Zeroes: 3, 5; sum = 8, product = 15', true],
                    ['Zeroes: −3, −5; sum = −8, product = 15', false],
                    ['Zeroes: 1, 15; sum = 16, product = 15', false],
                    ['Zeroes: 3, −5; sum = −2, product = −15', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 3x² + 10x + 8 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x + 4)(x + 2) = 0 → zeroes −4/3, −2; sum = −10/3, product = 8/3.',
                'options' => [
                    ['Zeroes: −4/3, −2; sum = −10/3, product = 8/3', true],
                    ['Zeroes: 4/3, 2; sum = 10/3, product = 8/3', false],
                    ['Zeroes: −4, −2/3; sum = −14/3, product = 8/3', false],
                    ['Zeroes: −4/3, 2; sum = 2/3, product = −8/3', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 9x² − 6x + 1 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 1)² = 0 → equal zeroes 1/3, 1/3; sum = 2/3, product = 1/9.',
                'options' => [
                    ['Zeroes: 1/3, 1/3; sum = 2/3, product = 1/9', true],
                    ['Zeroes: −1/3, −1/3; sum = −2/3, product = 1/9', false],
                    ['Zeroes: 1/3, −1/3; sum = 0, product = −1/9', false],
                    ['Zeroes: 3, 3; sum = 6, product = 9', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose zeroes are 2 + √3 and 2 − √3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 4, product = 4 − 3 = 1 → x² − 4x + 1.',
                'options' => [
                    ['x² − 4x + 1', true],
                    ['x² + 4x + 1', false],
                    ['x² − 4x − 1', false],
                    ['x² − x + 4', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of x² − 5x + 4, find α³ + β³.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Zeroes are 1 and 4 → α³ + β³ = 1 + 64 = 65.',
                'options' => [
                    ['65', true],
                    ['25', false],
                    ['17', false],
                    ['125', false],
                ],
            ],
            [
                'name' => 'If one zero of 3x² − 10x + k is four times the other, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Zeroes α, 4α → 5α = 10/3 ⇒ α = 2/3, 4α = 8/3. Product = k/3 = 16/9 ⇒ k = 16/3.',
                'options' => [
                    ['16/3', true],
                    ['8/3', false],
                    ['4/3', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of 2x² − 3x − 5, find a quadratic polynomial whose zeroes are 1/α and 1/β.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Replace x by 1/x: −5x² − 3x + 2, i.e., 5x² + 3x − 2.',
                'options' => [
                    ['5x² + 3x − 2', true],
                    ['5x² − 3x − 2', false],
                    ['2x² + 3x − 5', false],
                    ['5x² + 3x + 2', false],
                ],
            ],
            [
                'name' => 'If α − β = 4 and α, β are zeroes of x² − 8x + k, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β = 8, α − β = 4 ⇒ α = 6, β = 2 → k = αβ = 12.',
                'options' => [
                    ['12', true],
                    ['16', false],
                    ['−12', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'For the cubic polynomial p(x) = 2x³ − 6x² + 4x − 12, find α + β + γ, αβ + βγ + γα, and αβγ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 6/2 = 3; pairwise sum = 4/2 = 2; product = −(−12)/2 = 6.',
                'options' => [
                    ['3, 2, and 6', true],
                    ['−3, 2, and −6', false],
                    ['3, −2, and 6', false],
                    ['6, 4, and 12', false],
                ],
            ],
            [
                'name' => 'Find the quadratic polynomial whose zeroes are −1/2 and 3/4 (with smallest integer coefficients).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 1/4, product = −3/8. Multiplying x² − (1/4)x − 3/8 by 8 gives 8x² − 2x − 3.',
                'options' => [
                    ['8x² − 2x − 3', true],
                    ['8x² + 2x − 3', false],
                    ['4x² − x − 3', false],
                    ['8x² − 2x + 3', false],
                ],
            ],

            // Section D (Q31–Q40, 5 Marks each)
            [
                'name' => 'If α, β are zeroes of x² − 7x + 10, find a quadratic polynomial whose zeroes are α − 1 and β − 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α = 2, β = 5 → new zeroes 1, 4. Sum = 5, product = 4 → x² − 5x + 4.',
                'options' => [
                    ['x² − 5x + 4', true],
                    ['x² + 5x + 4', false],
                    ['x² − 7x + 4', false],
                    ['x² − 5x + 10', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 6x² − 13x + 6 and verify sum and product.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(3x − 2)(2x − 3) = 0 → zeroes 2/3, 3/2. Sum = 13/6; product = 1 = 6/6.',
                'options' => [
                    ['Zeroes: 2/3, 3/2; sum = 13/6, product = 1', true],
                    ['Zeroes: −2/3, −3/2; sum = −13/6, product = 1', false],
                    ['Zeroes: 1/3, 3; sum = 10/3, product = 1', false],
                    ['Zeroes: 2/3, 3/2; sum = 1, product = 13/6', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of 2x² − 5x + k satisfying α² + β² + αβ = 19/4, find k.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(α+β)² − αβ = 19/4 ⇒ 25/4 − k/2 = 19/4 ⇒ k/2 = 6/4 = 3/2 ⇒ k = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['6', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Find a cubic polynomial with zeroes 1, −2, and 4 (taking k = 1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 3; pairwise sum = −2 − 8 + 4 = −6; product = −8 → x³ − 3x² − 6x + 8.',
                'options' => [
                    ['x³ − 3x² − 6x + 8', true],
                    ['x³ + 3x² − 6x − 8', false],
                    ['x³ − 3x² + 6x + 8', false],
                    ['x³ − 3x² − 6x − 8', false],
                ],
            ],
            [
                'name' => 'If the zeroes of x³ − 6x² + 11x − 6 are a − b, a, and a + b, find a and b.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 3a = 6 ⇒ a = 2. Product = 2(4 − b²) = 6 ⇒ 4 − b² = 3 ⇒ b² = 1 ⇒ b = ±1.',
                'options' => [
                    ['a = 2, b = ±1', true],
                    ['a = −2, b = ±1', false],
                    ['a = 2, b = ±2', false],
                    ['a = 3, b = ±1', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = x² − (1/2)x − 3 and verify sum and product.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2x² − x − 6 = (2x + 3)(x − 2) = 0 → zeroes −3/2, 2. Sum = 1/2, product = −3.',
                'options' => [
                    ['Zeroes: −3/2, 2; sum = 1/2, product = −3', true],
                    ['Zeroes: 3/2, −2; sum = −1/2, product = −3', false],
                    ['Zeroes: 3, −1; sum = 2, product = −3', false],
                    ['Zeroes: −3/2, −2; sum = −7/2, product = 3', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of x² − 6x + 8, find α³β + αβ³.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Zeroes are 2 and 4. αβ(α² + β²) = 8 × (4 + 16) = 160.',
                'options' => [
                    ['160', true],
                    ['80', false],
                    ['120', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Compare the sum of zeroes of p(x) = 3x² − 9x + 6 and q(x) = 3x³ − 9x² + 6x − 12.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For both polynomials, sum of zeroes = −(−9)/3 = 3.',
                'options' => [
                    ['Both have sum of zeroes equal to 3', true],
                    ['p has sum 3 while q has sum −3', false],
                    ['p has sum 2 while q has sum 4', false],
                    ['Both have sum of zeroes equal to −9', false],
                ],
            ],
            [
                'name' => 'If the sum of the squares of the zeroes of p(x) = x² − 10x + k is 52, find k.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α² + β² = 100 − 2k = 52 ⇒ 2k = 48 ⇒ k = 24.',
                'options' => [
                    ['24', true],
                    ['48', false],
                    ['−24', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'For a quadratic polynomial p(x) = ax² + bx + c (a ≠ 0), if α = 1/β (reciprocal zeroes), what must be true about a and c, and what is the sign of αβ?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'αβ = c/a = 1 ⇒ c = a, and αβ = +1 (positive).',
                'options' => [
                    ['c = a and αβ = 1 (positive)', true],
                    ['c = −a and αβ = −1', false],
                    ['b = a and αβ = 0', false],
                    ['c = 0 and αβ = 0', false],
                ],
            ],

            // Section E (Q41–Q50, 4 Marks each)
            [
                'name' => 'Case Study 1 — Cricket Ball Path: Height is h(x) = −x² + 8x − 12. Find (i) opening direction, (ii) zeroes, (iii) height at x = 4.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = −1 < 0 (downwards); −(x − 2)(x − 6) = 0 → 2 and 6; h(4) = −16 + 32 − 12 = 4.',
                'options' => [
                    ['(i) downwards, (ii) 2 and 6, (iii) 4', true],
                    ['(i) upwards, (ii) 2 and 6, (iii) 4', false],
                    ['(i) downwards, (ii) −2 and −6, (iii) 12', false],
                    ['(i) downwards, (ii) 2 and 6, (iii) 8', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Suspension Cable: A cable follows y = x² − 16. Find (i) opening direction, (ii) x-intercepts, (iii) y at x = 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 1 > 0 (upwards); x = ±4; y(0) = −16.',
                'options' => [
                    ['(i) upwards, (ii) −4 and 4, (iii) −16', true],
                    ['(i) downwards, (ii) −4 and 4, (iii) 16', false],
                    ['(i) upwards, (ii) −16 and 16, (iii) −4', false],
                    ['(i) upwards, (ii) 0 and 4, (iii) −16', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Area Expression: A square tile area is A(x) = 4x² + 4x + 1. Find (i) factored form, (ii) repeated zero, (iii) A(1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(2x + 1)²; repeated zero x = −1/2; A(1) = 4 + 4 + 1 = 9.',
                'options' => [
                    ['(i) (2x + 1)², (ii) −1/2, (iii) 9', true],
                    ['(i) (2x − 1)², (ii) 1/2, (iii) 1', false],
                    ['(i) (4x + 1)², (ii) −1/4, (iii) 25', false],
                    ['(i) (2x + 1)², (ii) 1/2, (iii) 9', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — Revenue Curve: Revenue is R(x) = −3x² + 15x − 18. Find (i) zeroes, (ii) sum of zeroes, (iii) product of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '−3(x − 2)(x − 3) → zeroes 2 and 3; sum = 5; product = 6.',
                'options' => [
                    ['(i) 2 and 3, (ii) 5, (iii) 6', true],
                    ['(i) −2 and −3, (ii) −5, (iii) 6', false],
                    ['(i) 2 and 6, (ii) 8, (iii) 12', false],
                    ['(i) 2 and 3, (ii) 6, (iii) 5', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Cubic Curve Study: For y = x³ − x, find (i) factored form, (ii) zeroes, (iii) y(2).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x(x − 1)(x + 1); zeroes −1, 0, 1; y(2) = 8 − 2 = 6.',
                'options' => [
                    ['(i) x(x−1)(x+1), (ii) −1, 0, 1, (iii) 6', true],
                    ['(i) x(x²+1), (ii) 0 only, (iii) 10', false],
                    ['(i) x(x−1)(x+1), (ii) −1, 0, 1, (iii) −6', false],
                    ['(i) x²(x−1), (ii) 0 and 1, (iii) 4', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Opposite Zeroes: A quadratic x² + (k − 4)x − 9 has equal and opposite zeroes. Find (i) sum of zeroes, (ii) value of k, (iii) both zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Sum = 0 ⇒ k − 4 = 0 ⇒ k = 4; x² − 9 = 0 gives −3 and 3.',
                'options' => [
                    ['(i) 0, (ii) k = 4, (iii) −3 and 3', true],
                    ['(i) 0, (ii) k = −4, (iii) −9 and 9', false],
                    ['(i) 4, (ii) k = 4, (iii) −3 and 3', false],
                    ['(i) 0, (ii) k = 9, (iii) −3 and 3', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — Quadratic Builder: Given α + β = −1 and αβ = −6, find (i) polynomial (k = 1), (ii) zeroes, (iii) p(2).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² + x − 6 = (x + 3)(x − 2) → zeroes −3 and 2; p(2) = 0.',
                'options' => [
                    ['(i) x² + x − 6, (ii) −3 and 2, (iii) 0', true],
                    ['(i) x² − x − 6, (ii) 3 and −2, (iii) −4', false],
                    ['(i) x² + x − 6, (ii) 3 and −2, (iii) 0', false],
                    ['(i) x² − 6x − 1, (ii) −3 and 2, (iii) −9', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Linear Model: For y = −2x + 10, find (i) degree, (ii) x-intercept, (iii) y-intercept.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 1; x-intercept at (5, 0); y-intercept at (0, 10).',
                'options' => [
                    ['(i) 1, (ii) (5, 0), (iii) (0, 10)', true],
                    ['(i) 1, (ii) (−5, 0), (iii) (0, 10)', false],
                    ['(i) 1, (ii) (0, 5), (iii) (10, 0)', false],
                    ['(i) 2, (ii) (5, 0), (iii) (0, −10)', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — Zero Count Interpretation: A polynomial graph cuts the x-axis at x = −4, touches it at x = 0, and cuts it at x = 2 and x = 5. Find (i) distinct real zeroes, (ii) how many points on x-axis, (iii) minimum possible degree.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4 distinct zeroes (−4, 0, 2, 5), 4 x-axis points; tangent counts at least twice so minimum degree ≥ 5 (4 distinct roots, at least 4). Note: distinct points = 4, min degree = 5.',
                'options' => [
                    ['(i) 4, (ii) 4, (iii) 5 (tangent counts with even multiplicity)', true],
                    ['(i) 3, (ii) 3, (iii) 3', false],
                    ['(i) 2, (ii) 4, (iii) 2', false],
                    ['(i) 4, (ii) 2, (iii) 3', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Cubic Root Verification: For p(x) = x³ − 4x² + x + 6 (zeroes −1, 2, 3), find (i) α + β + γ, (ii) αβ + βγ + γα, (iii) αβγ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Sum = 4; pairwise = −2 + 6 − 3 = 1; product = −6.',
                'options' => [
                    ['(i) 4, (ii) 1, (iii) −6', true],
                    ['(i) −4, (ii) −1, (iii) 6', false],
                    ['(i) 4, (ii) −1, (iii) −6', false],
                    ['(i) 1, (ii) 4, (iii) −6', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Assessment-4', $questionsData);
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
                    'total_mark' => 150,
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
