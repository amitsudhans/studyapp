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

class Class10MathsChapter2PolynomialsSet3Seeder extends Seeder
{
    /**
     * Seed Set 3 (50 Questions, 150 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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
                'name' => 'The degree of the constant polynomial p(x) = 7 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A non-zero constant polynomial 7 = 7x⁰ has degree 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['7', false],
                    ['undefined', false],
                ],
            ],
            [
                'name' => 'If the sum of zeroes of p(x) = kx² − 6x + 5 is 3, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sum = −(−6)/k = 6/k = 3 ⇒ k = 2.',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'If the product of zeroes of p(x) = 2x² − 5x + m is −3, then m equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product = m/2 = −3 ⇒ m = −6.',
                'options' => [
                    ['−6', true],
                    ['6', false],
                    ['−3/2', false],
                    ['3/2', false],
                ],
            ],
            [
                'name' => 'The number of zeroes of the polynomial p(x) = x² + 4 (for real x) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + 4 ≥ 4 > 0 for all real x, so the graph never touches the x-axis (0 real zeroes).',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'If −2 is a zero of p(x) = x³ + 2x² − x − 2, then p(−2) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By definition, k is a zero of p(x) if and only if p(k) = 0.',
                'options' => [
                    ['0', true],
                    ['−2', false],
                    ['2', false],
                    ['−8', false],
                ],
            ],
            [
                'name' => 'If α, β are the zeroes of x² − 9, then α + β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Zeroes are 3 and −3, so α + β = 0 (also −b/a = 0/1 = 0).',
                'options' => [
                    ['0', true],
                    ['9', false],
                    ['−9', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Which of these is a cubic polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 − x² + x³ has degree 3, so it is a cubic polynomial.',
                'options' => [
                    ['3 − x² + x³', true],
                    ['x² − 3x + 2', false],
                    ['5x + 7', false],
                    ['1/(x³ + 1)', false],
                ],
            ],
            [
                'name' => 'If the zeroes of a quadratic polynomial are equal and opposite in sign, then the coefficient of x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If β = −α, then α + β = −b/a = 0 ⇒ b = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['equal to c', false],
                ],
            ],
            [
                'name' => 'Assertion (A): If a quadratic polynomial has both zeroes positive, then a, b, and c all have the same sign. Reason (R): α + β = −b/a and αβ = c/a.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If α, β > 0, then α + β > 0 ⇒ −b/a > 0 (b has opposite sign to a), while c/a > 0 (c has same sign as a). So A is false and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => 'Assertion (A): The polynomial p(x) = (x − 3)² has only one distinct zero. Reason (R): Its graph touches the x-axis at exactly one point (3, 0).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and touching at the single point (3, 0) explains why x = 3 is the only distinct zero.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B (Q11–Q20, 2 Marks each)
            [
                'name' => 'Find the zeroes of p(x) = x² − 16.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − 16 = (x − 4)(x + 4) = 0 gives x = 4 and x = −4.',
                'options' => [
                    ['4 and −4', true],
                    ['8 and −8', false],
                    ['16 and −16', false],
                    ['0 and 4', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(y) = 5y² − 10y.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5y(y − 2) = 0 gives y = 0 and y = 2.',
                'options' => [
                    ['0 and 2', true],
                    ['0 and −2', false],
                    ['5 and 10', false],
                    ['2 and 5', false],
                ],
            ],
            [
                'name' => 'If one zero of p(x) = 3x² − 8x + k is 2, find k.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(2) = 3(4) − 8(2) + k = 12 − 16 + k = 0 ⇒ k = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['8', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Find the sum and product of zeroes of p(x) = 5x² − 7x + 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sum = −(−7)/5 = 7/5; product = 2/5.',
                'options' => [
                    ['Sum = 7/5, product = 2/5', true],
                    ['Sum = −7/5, product = 2/5', false],
                    ['Sum = 2/5, product = 7/5', false],
                    ['Sum = 7, product = 2', false],
                ],
            ],
            [
                'name' => 'Write a quadratic polynomial with sum of zeroes = −2 and product = −8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − (−2)x + (−8) = x² + 2x − 8.',
                'options' => [
                    ['x² + 2x − 8', true],
                    ['x² − 2x − 8', false],
                    ['x² + 2x + 8', false],
                    ['x² − 8x + 2', false],
                ],
            ],
            [
                'name' => 'Find the zero of the linear polynomial p(x) = 7x − 21.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7x − 21 = 0 ⇒ x = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['1/3', false],
                    ['21', false],
                ],
            ],
            [
                'name' => 'Evaluate p(x) = x³ − 2x² + x − 5 at x = 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(2) = 8 − 8 + 2 − 5 = −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['−5', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of x² − 5x + 6, find α² + β².',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'α + β = 5, αβ = 6. α² + β² = 25 − 12 = 13.',
                'options' => [
                    ['13', true],
                    ['25', false],
                    ['37', false],
                    ['19', false],
                ],
            ],
            [
                'name' => 'Find the point where the line y = 4x − 8 cuts the x-axis.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Setting y = 0 gives 4x = 8 ⇒ x = 2, so the point is (2, 0).',
                'options' => [
                    ['(2, 0)', true],
                    ['(0, −8)', false],
                    ['(−2, 0)', false],
                    ['(0, 2)', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of x² + 3x + 2, find 1/α + 1/β.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'α + β = −3, αβ = 2. 1/α + 1/β = (α + β)/(αβ) = −3/2.',
                'options' => [
                    ['−3/2', true],
                    ['3/2', false],
                    ['−2/3', false],
                    ['2/3', false],
                ],
            ],

            // Section C (Q21–Q30, 3 Marks each)
            [
                'name' => 'Find the zeroes of p(x) = x² + 9x + 20 and verify sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x + 4)(x + 5) = 0 → zeroes −4, −5; sum = −9, product = 20.',
                'options' => [
                    ['Zeroes: −4, −5; sum = −9, product = 20', true],
                    ['Zeroes: 4, 5; sum = 9, product = 20', false],
                    ['Zeroes: −4, 5; sum = 1, product = −20', false],
                    ['Zeroes: −2, −10; sum = −12, product = 20', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 2x² − 5x + 3 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x − 3)(x − 1) = 0 → zeroes 3/2, 1; sum = 5/2, product = 3/2.',
                'options' => [
                    ['Zeroes: 3/2, 1; sum = 5/2, product = 3/2', true],
                    ['Zeroes: −3/2, −1; sum = −5/2, product = 3/2', false],
                    ['Zeroes: 3, 1/2; sum = 7/2, product = 3/2', false],
                    ['Zeroes: 3/2, −1; sum = 1/2, product = −3/2', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 4x² − 12x + 9 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x − 3)² = 0 → equal zeroes 3/2, 3/2; sum = 3, product = 9/4.',
                'options' => [
                    ['Zeroes: 3/2, 3/2; sum = 3, product = 9/4', true],
                    ['Zeroes: −3/2, −3/2; sum = −3, product = 9/4', false],
                    ['Zeroes: 3/2, −3/2; sum = 0, product = −9/4', false],
                    ['Zeroes: 3, 3; sum = 6, product = 9', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose zeroes are 3 + √2 and 3 − √2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 6, product = 9 − 2 = 7 → x² − 6x + 7.',
                'options' => [
                    ['x² − 6x + 7', true],
                    ['x² + 6x + 7', false],
                    ['x² − 6x − 7', false],
                    ['x² − 7x + 6', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of x² − 7x + 12, find the value of α³ + β³.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Zeroes are 3 and 4. α³ + β³ = 27 + 64 = 91.',
                'options' => [
                    ['91', true],
                    ['49', false],
                    ['63', false],
                    ['125', false],
                ],
            ],
            [
                'name' => 'If one zero of 2x² − 3x + k is twice the other, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let zeroes be α and 2α. Sum = 3α = 3/2 ⇒ α = 1/2, 2α = 1. Product = k/2 = 1/2 ⇒ k = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['−1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of 5x² − x − 4, find a quadratic polynomial whose zeroes are 1/α and 1/β.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Replacing x with 1/x yields −4x² − x + 5, i.e., 4x² + x − 5.',
                'options' => [
                    ['4x² + x − 5', true],
                    ['4x² − x − 5', false],
                    ['5x² + x − 4', false],
                    ['4x² + x + 5', false],
                ],
            ],
            [
                'name' => 'If α − β = 2 and α, β are zeroes of x² − 6x + k, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β = 6 and α − β = 2 ⇒ α = 4, β = 2. Hence k = αβ = 8.',
                'options' => [
                    ['8', true],
                    ['12', false],
                    ['−8', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Find the sum and product of zeroes of p(x) = x³ − 3x² − 10x + 24.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β + γ = −(−3)/1 = 3; αβγ = −24/1 = −24.',
                'options' => [
                    ['Sum = 3, product = −24', true],
                    ['Sum = −3, product = 24', false],
                    ['Sum = 3, product = 24', false],
                    ['Sum = −10, product = −24', false],
                ],
            ],
            [
                'name' => 'If −1 is a zero of the quadratic polynomial (k − 1)x² + kx + 1, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Substituting x = −1 gives (k − 1)(1) − k + 1 = 0, which simplifies to 0 = 0. Thus x = −1 is a zero for every real k (with k ≠ 1 so the polynomial remains quadratic).',
                'options' => [
                    ['Every real number k (with k ≠ 1 for quadratic)', true],
                    ['k = 2 only', false],
                    ['k = −1 only', false],
                    ['No real value of k', false],
                ],
            ],

            // Section D (Q31–Q40, 5 Marks each)
            [
                'name' => 'If α and β are zeroes of x² − 5x + 6, find a quadratic polynomial whose zeroes are α + 1 and β + 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α = 2, β = 3 → new zeroes 3, 4. Sum = 7, product = 12 → x² − 7x + 12.',
                'options' => [
                    ['x² − 7x + 12', true],
                    ['x² + 7x + 12', false],
                    ['x² − 5x + 12', false],
                    ['x² − 7x + 6', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 8x² − 22x + 15 and verify sum and product with coefficients.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(4x − 5)(2x − 3) = 0 → zeroes 5/4 and 3/2. Sum = 11/4 = 22/8; product = 15/8.',
                'options' => [
                    ['Zeroes: 5/4, 3/2; sum = 11/4, product = 15/8', true],
                    ['Zeroes: −5/4, −3/2; sum = −11/4, product = 15/8', false],
                    ['Zeroes: 5/2, 3/4; sum = 13/4, product = 15/8', false],
                    ['Zeroes: 5/4, 3/2; sum = 15/8, product = 11/4', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of 2x² + 5x + k satisfying α² + β² + αβ = 21/4, find k.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(α+β)² − αβ = 21/4 ⇒ 25/4 − k/2 = 21/4 ⇒ k/2 = 1 ⇒ k = 2.',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Find a cubic polynomial with zeroes 2, 1, and −3 (taking k = 1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 0; pairwise sum = 2 − 3 − 6 = −7; product = −6 → x³ − 7x + 6.',
                'options' => [
                    ['x³ − 7x + 6', true],
                    ['x³ + 7x − 6', false],
                    ['x³ − 7x − 6', false],
                    ['x³ − x² − 7x + 6', false],
                ],
            ],
            [
                'name' => 'If the zeroes of x³ − 3x² + x + 1 are a − b, a, and a + b, find a and b.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 3a = 3 ⇒ a = 1. Product = a(a² − b²) = −1 ⇒ 1 − b² = −1 ⇒ b² = 2 ⇒ b = ±√2.',
                'options' => [
                    ['a = 1, b = ±√2', true],
                    ['a = −1, b = ±√2', false],
                    ['a = 1, b = ±2', false],
                    ['a = 3, b = ±1', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = x² + (1/6)x − 2 and verify sum and product.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Multiplying by 6: 6x² + x − 12 = (3x − 4)(2x + 3) = 0 → zeroes 4/3, −3/2. Sum = −1/6, product = −2.',
                'options' => [
                    ['Zeroes: 4/3, −3/2; sum = −1/6, product = −2', true],
                    ['Zeroes: −4/3, 3/2; sum = 1/6, product = −2', false],
                    ['Zeroes: 3/4, −2/3; sum = 1/12, product = −1/2', false],
                    ['Zeroes: 4/3, 3/2; sum = 17/6, product = 2', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of p(x) = x² − 4x + 3, find α⁴β² + α²β⁴.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Zeroes are 1 and 3. α²β²(α² + β²) = 9 × (1 + 9) = 90.',
                'options' => [
                    ['90', true],
                    ['30', false],
                    ['81', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of 4x² − 1 and γ, δ are zeroes of x² − 4, find the sum of all four zeroes and product of all four zeroes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α = 1/2, β = −1/2 (sum 0, prod −1/4); γ = 2, δ = −2 (sum 0, prod −4). Total sum = 0; total product = (−1/4)(−4) = 1.',
                'options' => [
                    ['Total sum = 0, total product = 1', true],
                    ['Total sum = 0, total product = −1', false],
                    ['Total sum = 5/2, total product = 1', false],
                    ['Total sum = 0, total product = 4', false],
                ],
            ],
            [
                'name' => 'For a quadratic polynomial ax² + bx + c (a ≠ 0), prove when it has (i) two distinct zeroes, (ii) one repeated zero, (iii) no real zero geometrically.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Parabola cuts x-axis at 2 distinct points (2 zeroes), touches at 1 coincident point (1 zero), or stays completely above/below x-axis (0 zeroes).',
                'options' => [
                    ['Cuts at 2 points (2 zeroes), touches at 1 point (1 zero), or stays above/below x-axis (0 zeroes)', true],
                    ['Depends solely on the value of c', false],
                    ['Always has at least 1 real zero', false],
                    ['A downward parabola never has real zeroes', false],
                ],
            ],
            [
                'name' => 'If the sum of the squares of the zeroes of p(x) = x² − 8x + k is 40, find k.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α² + β² = (α+β)² − 2αβ = 64 − 2k = 40 ⇒ 2k = 24 ⇒ k = 12.',
                'options' => [
                    ['12', true],
                    ['24', false],
                    ['−12', false],
                    ['16', false],
                ],
            ],

            // Section E (Q41–Q50, 4 Marks each)
            [
                'name' => 'Case Study 1 — Basketball Arc: A shot follows h(x) = −x² + 6x − 5. Find (i) opening direction, (ii) x-values where h = 0, (iii) max height at x = 3.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = −1 < 0 (downwards); −(x − 1)(x − 5) = 0 → x = 1, 5; h(3) = −9 + 18 − 5 = 4.',
                'options' => [
                    ['(i) downwards, (ii) 1 and 5, (iii) 4', true],
                    ['(i) upwards, (ii) 1 and 5, (iii) 4', false],
                    ['(i) downwards, (ii) −1 and −5, (iii) 5', false],
                    ['(i) downwards, (ii) 1 and 5, (iii) 6', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Tunnel Cross-Section: A tunnel arch is y = 9 − x². Find (i) degree, (ii) x-intercepts, (iii) height at x = 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 2; 9 − x² = 0 gives x = ±3; at x = 0, y = 9.',
                'options' => [
                    ['(i) 2, (ii) −3 and 3, (iii) 9', true],
                    ['(i) 2, (ii) 0 and 9, (iii) 3', false],
                    ['(i) 1, (ii) −3 and 3, (iii) 9', false],
                    ['(i) 2, (ii) −9 and 9, (iii) 0', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Cost Function: Cost is C(x) = 3x² − 12x + 12. Find (i) factored form, (ii) repeated zero, (iii) C(0).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '3(x − 2)²; repeated zero x = 2; C(0) = 12.',
                'options' => [
                    ['(i) 3(x − 2)², (ii) 2, (iii) 12', true],
                    ['(i) 3(x + 2)², (ii) −2, (iii) 12', false],
                    ['(i) (3x − 2)², (ii) 2/3, (iii) 4', false],
                    ['(i) 3(x − 2)², (ii) 4, (iii) 0', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — Ticket Pricing: Profit is P(x) = −2x² + 12x − 10. Find (i) zeroes, (ii) sum of zeroes, (iii) product of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '−2(x − 1)(x − 5) → zeroes 1 and 5; sum = 6; product = 5.',
                'options' => [
                    ['(i) 1 and 5, (ii) 6, (iii) 5', true],
                    ['(i) −1 and −5, (ii) −6, (iii) 5', false],
                    ['(i) 2 and 5, (ii) 7, (iii) 10', false],
                    ['(i) 1 and 5, (ii) 5, (iii) 6', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Cubic Graph Zeroes: For y = x³ − 9x, find (i) factored form, (ii) zeroes, (iii) y at x = 2.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x(x − 3)(x + 3); zeroes −3, 0, 3; y(2) = 8 − 18 = −10.',
                'options' => [
                    ['(i) x(x−3)(x+3), (ii) −3, 0, 3, (iii) −10', true],
                    ['(i) x(x−9), (ii) 0, 9, (iii) −10', false],
                    ['(i) x(x−3)(x+3), (ii) −3, 0, 3, (iii) 10', false],
                    ['(i) x(x²+9), (ii) 0 only, (iii) 26', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Reciprocal Zeroes: One zero of 3x² + 8x + k is the reciprocal of the other. Find (i) product of zeroes, (ii) value of k, (iii) sum of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Reciprocal product = 1 ⇒ k/3 = 1 ⇒ k = 3; sum = −8/3.',
                'options' => [
                    ['(i) 1, (ii) k = 3, (iii) −8/3', true],
                    ['(i) −1, (ii) k = −3, (iii) 8/3', false],
                    ['(i) 1, (ii) k = 8, (iii) −3/8', false],
                    ['(i) 0, (ii) k = 0, (iii) −8/3', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — Quadratic from Sum & Product: Given α + β = −7 and αβ = 12, find (i) polynomial (k = 1), (ii) zeroes, (iii) p(−1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² + 7x + 12 = (x + 3)(x + 4) → zeroes −3, −4; p(−1) = 1 − 7 + 12 = 6.',
                'options' => [
                    ['(i) x² + 7x + 12, (ii) −3 and −4, (iii) 6', true],
                    ['(i) x² − 7x + 12, (ii) 3 and 4, (iii) 20', false],
                    ['(i) x² + 7x + 12, (ii) −2 and −6, (iii) 6', false],
                    ['(i) x² + 12x + 7, (ii) −3 and −4, (iii) −4', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Zeroes of Linear Lines: For y = 5x − 15, find (i) degree, (ii) x-intercept, (iii) y-intercept.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 1; x-intercept at (3, 0); y-intercept at (0, −15).',
                'options' => [
                    ['(i) 1, (ii) (3, 0), (iii) (0, −15)', true],
                    ['(i) 1, (ii) (−3, 0), (iii) (0, 15)', false],
                    ['(i) 1, (ii) (0, 3), (iii) (−15, 0)', false],
                    ['(i) 2, (ii) (3, 0), (iii) (0, −15)', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — Evaluating a Quartic: For p(x) = x⁴ − 1, find (i) degree, (ii) real zeroes, (iii) max possible zeroes for degree 4.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 4; x⁴ − 1 = (x² − 1)(x² + 1) gives real zeroes −1 and 1; at most 4 zeroes for degree 4.',
                'options' => [
                    ['(i) 4, (ii) −1 and 1, (iii) 4', true],
                    ['(i) 4, (ii) 1 only, (iii) 2', false],
                    ['(i) 2, (ii) −1 and 1, (iii) 2', false],
                    ['(i) 4, (ii) −1, 0, and 1, (iii) 4', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Cubic Root Check: For p(x) = x³ − 2x² − 5x + 6 (zeroes 1, −2, 3), find (i) α + β + γ, (ii) αβ + βγ + γα, (iii) αβγ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Sum = 2; pairwise sum = −2 + (−6) + 3 = −5; product = −6.',
                'options' => [
                    ['(i) 2, (ii) −5, (iii) −6', true],
                    ['(i) −2, (ii) 5, (iii) 6', false],
                    ['(i) 2, (ii) 5, (iii) −6', false],
                    ['(i) 6, (ii) −5, (iii) −2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Assessment-3', $questionsData);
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
