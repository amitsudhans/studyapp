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

class Class10MathsChapter2PolynomialsSet1Seeder extends Seeder
{
    /**
     * Seed Set 1 (50 Questions, 150 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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
                'name' => 'Which of the following is NOT a polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In 1/(x − 1), the exponent of (x − 1) is −1 (not a non-negative integer), so it is not a polynomial.',
                'options' => [
                    ['4x + 2', false],
                    ['2y² − 3y + 4', false],
                    ['1/(x − 1)', true],
                    ['5x³ − 4x² + x − √2', false],
                ],
            ],
            [
                'name' => 'What is the degree of the polynomial 7u⁶ − (3/2)u⁴ + 4u² + u − 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The highest power of u in the polynomial is 6.',
                'options' => [
                    ['4', false],
                    ['6', true],
                    ['7', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'The zero of the linear polynomial p(x) = ax + b (a ≠ 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Setting ax + b = 0 gives x = −b/a.',
                'options' => [
                    ['b/a', false],
                    ['−b/a', true],
                    ['a/b', false],
                    ['−a/b', false],
                ],
            ],
            [
                'name' => 'The graph of a quadratic polynomial y = ax² + bx + c (a ≠ 0) opens downwards when:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A parabola opens upwards if a > 0 and downwards if a < 0.',
                'options' => [
                    ['a > 0', false],
                    ['a < 0', true],
                    ['b < 0', false],
                    ['c < 0', false],
                ],
            ],
            [
                'name' => 'A polynomial p(x) of degree n has at most how many zeroes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The graph of y = p(x) intersects the x-axis at most n times, so p(x) has at most n zeroes.',
                'options' => [
                    ['n − 1', false],
                    ['n', true],
                    ['n + 1', false],
                    ['2n', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of p(x) = ax² + bx + c (a ≠ 0), then α + β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The sum of zeroes α + β = −b/a = −(Coefficient of x)/(Coefficient of x²).',
                'options' => [
                    ['c/a', false],
                    ['−b/a', true],
                    ['b/a', false],
                    ['−c/a', false],
                ],
            ],
            [
                'name' => 'The zeroes of p(x) = x² − 3 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 3 = (x − √3)(x + √3) = 0 gives x = √3 and x = −√3.',
                'options' => [
                    ['3 and −3', false],
                    ['√3 and −√3', true],
                    ['√3 and 3', false],
                    ['0 and √3', false],
                ],
            ],
            [
                'name' => 'The value of p(x) = x² − 3x − 4 at x = 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p(2) = 2² − 3(2) − 4 = 4 − 6 − 4 = −6.',
                'options' => [
                    ['−6', true],
                    ['−4', false],
                    ['0', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Assertion (A): The linear polynomial 2x + 3 has exactly one zero, which is −3/2. Reason (R): The graph of y = 2x + 3 is a straight line intersecting the x-axis at exactly one point.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and the line intersecting the x-axis at (−3/2, 0) explains why it has exactly one zero.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => 'Assertion (A): A quadratic polynomial always has exactly two distinct real zeroes. Reason (R): A parabola may intersect the x-axis at two points, one point, or no point.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false because a quadratic polynomial can have 2 distinct, 2 equal (1), or 0 zeroes. R is true.',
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
                'name' => 'Classify each as linear, quadratic, or cubic: 2x − 3, y² − 2, 2 − x³.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Degrees are 1, 2, and 3 respectively, so they are linear, quadratic, and cubic.',
                'options' => [
                    ['linear, quadratic, cubic', true],
                    ['quadratic, linear, cubic', false],
                    ['linear, cubic, quadratic', false],
                    ['cubic, quadratic, linear', false],
                ],
            ],
            [
                'name' => 'For p(x) = x² − 3x − 4, find p(0) and p(4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(0) = 0 − 0 − 4 = −4; p(4) = 16 − 12 − 4 = 0.',
                'options' => [
                    ['p(0) = −4, p(4) = 0', true],
                    ['p(0) = 4, p(4) = 0', false],
                    ['p(0) = −4, p(4) = 4', false],
                    ['p(0) = 0, p(4) = −4', false],
                ],
            ],
            [
                'name' => 'Find the x-intercept point of the straight line y = 2x + 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Setting y = 0 gives 2x + 3 = 0 ⇒ x = −3/2, so the point is (−3/2, 0).',
                'options' => [
                    ['(−3/2, 0)', true],
                    ['(0, 3)', false],
                    ['(3/2, 0)', false],
                    ['(−2, −1)', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of the quadratic polynomial p(x) = 2x² − 8x + 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x² − 8x + 6 = 2(x − 1)(x − 3), so zeroes are 1 and 3.',
                'options' => [
                    ['1 and 3', true],
                    ['−1 and −3', false],
                    ['2 and 3', false],
                    ['1 and 6', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of the quadratic polynomial p(x) = 3x² + 5x − 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3x² + 5x − 2 = (3x − 1)(x + 2), so zeroes are 1/3 and −2.',
                'options' => [
                    ['1/3 and −2', true],
                    ['−1/3 and 2', false],
                    ['3 and −2', false],
                    ['1/3 and 2', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose sum and product of zeroes are −3 and 2 respectively.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − (α + β)x + αβ = x² − (−3)x + 2 = x² + 3x + 2.',
                'options' => [
                    ['x² + 3x + 2', true],
                    ['x² − 3x + 2', false],
                    ['x² + 3x − 2', false],
                    ['x² − 2x + 3', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of the polynomial 4u² + 8u.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4u² + 8u = 4u(u + 2) = 0 gives u = 0 and u = −2.',
                'options' => [
                    ['0 and −2', true],
                    ['0 and 2', false],
                    ['4 and −8', false],
                    ['−2 and 2', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of the polynomial t² − 15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't² − 15 = (t − √15)(t + √15) = 0 gives t = √15 and t = −√15.',
                'options' => [
                    ['√15 and −√15', true],
                    ['15 and −15', false],
                    ['0 and √15', false],
                    ['3 and 5', false],
                ],
            ],
            [
                'name' => 'In a quadratic polynomial ax² + bx + c, if a > 0 and the graph does not cut the x-axis at all, how many real zeroes does it have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Since the parabola lies completely above the x-axis without cutting it, it has 0 real zeroes (no zero).',
                'options' => [
                    ['0 (no zero)', true],
                    ['1', false],
                    ['2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'For the cubic polynomial x³ − x², factorise it and identify its zeroes.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x³ − x² = x²(x − 1), so its only zeroes are 0 and 1.',
                'options' => [
                    ['0 and 1', true],
                    ['0, 1, and −1', false],
                    ['1 and 2', false],
                    ['0 only', false],
                ],
            ],

            // Section C (Q21–Q30, 3 Marks each)
            [
                'name' => 'Find the zeroes of x² + 7x + 10 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² + 7x + 10 = (x + 2)(x + 5) → zeroes −2, −5; sum = −7 = −7/1; product = 10 = 10/1.',
                'options' => [
                    ['Zeroes: −2, −5; sum = −7, product = 10', true],
                    ['Zeroes: 2, 5; sum = 7, product = 10', false],
                    ['Zeroes: −2, 5; sum = 3, product = −10', false],
                    ['Zeroes: −1, −10; sum = −11, product = 10', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of x² − 2x − 8 and verify the sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 2x − 8 = (x − 4)(x + 2) → zeroes 4, −2; sum = 2 = −(−2)/1; product = −8 = −8/1.',
                'options' => [
                    ['Zeroes: 4, −2; sum = 2, product = −8', true],
                    ['Zeroes: −4, 2; sum = −2, product = −8', false],
                    ['Zeroes: 4, 2; sum = 6, product = 8', false],
                    ['Zeroes: 8, −1; sum = 7, product = −8', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of 4s² − 4s + 1 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4s² − 4s + 1 = (2s − 1)² → zeroes 1/2, 1/2; sum = 1 = 4/4; product = 1/4.',
                'options' => [
                    ['Zeroes: 1/2, 1/2; sum = 1, product = 1/4', true],
                    ['Zeroes: −1/2, −1/2; sum = −1, product = 1/4', false],
                    ['Zeroes: 1, 1/4; sum = 5/4, product = 1/4', false],
                    ['Zeroes: 1/2, −1/2; sum = 0, product = −1/4', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of 6x² − 3 − 7x and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6x² − 7x − 3 = (2x − 3)(3x + 1) → zeroes 3/2, −1/3; sum = 7/6, product = −1/2.',
                'options' => [
                    ['Zeroes: 3/2, −1/3; sum = 7/6, product = −1/2', true],
                    ['Zeroes: −3/2, 1/3; sum = −7/6, product = −1/2', false],
                    ['Zeroes: 3/2, 1/3; sum = 11/6, product = 1/2', false],
                    ['Zeroes: 3, −1/2; sum = 5/2, product = −3/2', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of 3x² − x − 4 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3x² − x − 4 = (3x − 4)(x + 1) → zeroes 4/3, −1; sum = 1/3, product = −4/3.',
                'options' => [
                    ['Zeroes: 4/3, −1; sum = 1/3, product = −4/3', true],
                    ['Zeroes: −4/3, 1; sum = −1/3, product = −4/3', false],
                    ['Zeroes: 4, −1/3; sum = 11/3, product = −4/3', false],
                    ['Zeroes: 1, −4/3; sum = −1/3, product = 4/3', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose sum and product of zeroes are 1/4 and −1 respectively.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k(x² − (1/4)x − 1). Taking k = 4 gives 4x² − x − 4.',
                'options' => [
                    ['4x² − x − 4', true],
                    ['4x² + x − 4', false],
                    ['x² − 4x − 1', false],
                    ['4x² − x + 4', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose sum and product of zeroes are √2 and 1/3 respectively.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k(x² − √2x + 1/3). Taking k = 3 gives 3x² − 3√2x + 1.',
                'options' => [
                    ['3x² − 3√2x + 1', true],
                    ['3x² + 3√2x + 1', false],
                    ['x² − 3√2x + 3', false],
                    ['3x² − √2x + 1', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose sum and product of zeroes are 0 and √5 respectively.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 0x + √5 = x² + √5.',
                'options' => [
                    ['x² + √5', true],
                    ['x² − √5', false],
                    ['x² + √5x', false],
                    ['√5x² + 1', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of the cubic polynomial y = x³ − 4x from Table 2.2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x³ − 4x = x(x − 2)(x + 2) = 0 gives zeroes −2, 0, and 2.',
                'options' => [
                    ['−2, 0, and 2', true],
                    ['−4, 0, and 4', false],
                    ['−1, 0, and 1', false],
                    ['0 and 2 only', false],
                ],
            ],
            [
                'name' => 'In Fig. 2.9 (Example 1), how many zeroes do graphs (i), (ii), (iii), and (vi) represent respectively?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Example 1 solutions: (i) 1, (ii) 2, (iii) 3, (vi) 4.',
                'options' => [
                    ['1, 2, 3, and 4', true],
                    ['0, 1, 2, and 3', false],
                    ['1, 1, 3, and 4', false],
                    ['2, 2, 3, and 4', false],
                ],
            ],

            // Section D (Q31–Q40, 5 Marks each)
            [
                'name' => 'If α and β are zeroes of ax² + bx + c = k(x − α)(x − β), comparing coefficients gives:',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Expanding k[x² − (α+β)x + αβ] gives a = k, b = −k(α+β), c = kαβ, so α+β = −b/a and αβ = c/a.',
                'options' => [
                    ['α + β = −b/a and αβ = c/a', true],
                    ['α + β = b/a and αβ = −c/a', false],
                    ['α + β = c/a and αβ = −b/a', false],
                    ['α + β = −c/a and αβ = b/a', false],
                ],
            ],
            [
                'name' => 'For the cubic polynomial p(x) = 2x³ − 5x² − 14x + 8 with zeroes 4, −2, and 1/2, find α+β+γ, αβ+βγ+γα, and αβγ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 4 − 2 + 1/2 = 5/2 = −(−5)/2; pairwise sum = −8 − 1 + 2 = −7 = −14/2; product = 4×(−2)×(1/2) = −4 = −8/2.',
                'options' => [
                    ['5/2, −7, and −4', true],
                    ['−5/2, 7, and 4', false],
                    ['5/2, 7, and −4', false],
                    ['3, −7, and 4', false],
                ],
            ],
            [
                'name' => 'For p(x) = 3x³ − 5x² − 11x − 3 with zeroes 3, −1, and −1/3 (Example 5), verify the three coefficient relationships.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α+β+γ = 5/3 = −b/a; αβ+βγ+γα = −11/3 = c/a; αβγ = 1 = −d/a.',
                'options' => [
                    ['α+β+γ = 5/3, αβ+βγ+γα = −11/3, αβγ = 1', true],
                    ['α+β+γ = −5/3, αβ+βγ+γα = 11/3, αβγ = −1', false],
                    ['α+β+γ = 5/3, αβ+βγ+γα = 11/3, αβγ = −1', false],
                    ['α+β+γ = 2, αβ+βγ+γα = −11/3, αβγ = 3', false],
                ],
            ],
            [
                'name' => 'If α, β, γ are the zeroes of ax³ + bx² + cx + d (a ≠ 0), which set of identities holds?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α + β + γ = −b/a, αβ + βγ + γα = c/a, and αβγ = −d/a.',
                'options' => [
                    ['α+β+γ = −b/a, αβ+βγ+γα = c/a, αβγ = −d/a', true],
                    ['α+β+γ = b/a, αβ+βγ+γα = −c/a, αβγ = d/a', false],
                    ['α+β+γ = −b/a, αβ+βγ+γα = −c/a, αβγ = −d/a', false],
                    ['α+β+γ = c/a, αβ+βγ+γα = −b/a, αβγ = −d/a', false],
                ],
            ],
            [
                'name' => 'Match the Exercise 2.2 Q2 pairs (sum, product) to their quadratic polynomials: (iv) (1, 1), (v) (−1/4, 1/4), (vi) (4, 1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(iv) x² − x + 1; (v) 4x² + x + 1; (vi) x² − 4x + 1.',
                'options' => [
                    ['x² − x + 1; 4x² + x + 1; x² − 4x + 1', true],
                    ['x² + x + 1; 4x² − x + 1; x² + 4x + 1', false],
                    ['x² − x − 1; 4x² + x − 1; x² − 4x − 1', false],
                    ['x² − x + 1; x² + 4x + 1; x² − 4x + 1', false],
                ],
            ],
            [
                'name' => 'Describe the three geometrical cases for a parabola y = ax² + bx + c (a ≠ 0) cutting the x-axis.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Case (i): cuts x-axis at 2 distinct points (2 zeroes); Case (ii): touches at 1 coincident point (1 zero); Case (iii): completely above/below x-axis (0 zeroes).',
                'options' => [
                    ['2 distinct points (2 zeroes), 1 coincident point (1 zero), or no intersection (0 zeroes)', true],
                    ['Always cuts x-axis at 2 distinct points', false],
                    ['1, 2, or 3 distinct points on the x-axis', false],
                    ['Always passes through the origin (0, 0)', false],
                ],
            ],
            [
                'name' => 'In Exercise 2.1 (Fig. 2.10), state the number of zeroes for graphs (i), (ii), (iii), (iv), (v), and (vi).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Counting x-axis intersections in Fig. 2.10: (i) 0, (ii) 1, (iii) 3, (iv) 2, (v) 4, (vi) 3.',
                'options' => [
                    ['0, 1, 3, 2, 4, 3', true],
                    ['1, 1, 2, 2, 3, 4', false],
                    ['0, 2, 3, 1, 4, 2', false],
                    ['0, 1, 2, 2, 3, 3', false],
                ],
            ],
            [
                'name' => 'Verify the zeroes of y = x³ from Fig. 2.7 and compare with y = x³ − 4x and y = x³ − x².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x³ has 1 zero (0); x³ − x² = x²(x − 1) has 2 zeroes (0, 1); x³ − 4x = x(x−2)(x+2) has 3 zeroes (−2, 0, 2).',
                'options' => [
                    ['x³: 1 zero (0); x³−x²: 2 zeroes (0, 1); x³−4x: 3 zeroes (−2, 0, 2)', true],
                    ['All three cubic polynomials have exactly 3 distinct zeroes', false],
                    ['x³: 0 zeroes; x³−x²: 1 zero; x³−4x: 2 zeroes', false],
                    ['x³: 3 zeroes; x³−x²: 3 zeroes; x³−4x: 1 zero', false],
                ],
            ],
            [
                'name' => 'For p(x) = x² − 3x − 4 (Table 2.1), find the complete set of y values at x = −2, −1, 0, 1, 2, 3, 4, 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Evaluating y = x² − 3x − 4 gives: 6, 0, −4, −6, −6, −4, 0, 6.',
                'options' => [
                    ['6, 0, −4, −6, −6, −4, 0, 6', true],
                    ['6, 0, −4, −5, −5, −4, 0, 6', false],
                    ['−6, 0, 4, 6, 6, 4, 0, −6', false],
                    ['4, 0, −4, −6, −4, 0, 4, 6', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of 2x² − 8x + 6, find the values of α + β, αβ, and α² + β².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α + β = 4, αβ = 3. α² + β² = (α + β)² − 2αβ = 16 − 6 = 10.',
                'options' => [
                    ['α+β = 4, αβ = 3, α²+β² = 10', true],
                    ['α+β = 4, αβ = 3, α²+β² = 16', false],
                    ['α+β = −4, αβ = 3, α²+β² = 22', false],
                    ['α+β = 4, αβ = 6, α²+β² = 4', false],
                ],
            ],

            // Section E (Q41–Q50, 4 Marks each)
            [
                'name' => 'Case Study 1 — Parabolic Arch: A bridge arch follows p(x) = x² − 3x − 4. Find (i) shape of curve, (ii) zeroes, (iii) value of p(1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 1 > 0 (upward parabola); zeroes are −1 and 4; p(1) = 1 − 3 − 4 = −6.',
                'options' => [
                    ['(i) upward parabola, (ii) −1 and 4, (iii) p(1) = −6', true],
                    ['(i) downward parabola, (ii) −1 and 4, (iii) p(1) = −6', false],
                    ['(i) upward parabola, (ii) 1 and −4, (iii) p(1) = 6', false],
                    ['(i) straight line, (ii) −1 and 4, (iii) p(1) = −4', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Straight-Line Graph: A linear polynomial is y = 2x + 3. Find (i) degree, (ii) y when x = −2 and x = 2, (iii) x-intercept.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 1; at x = −2, y = −1; at x = 2, y = 7; x-intercept is (−3/2, 0).',
                'options' => [
                    ['(i) 1, (ii) −1 and 7, (iii) (−3/2, 0)', true],
                    ['(i) 2, (ii) −1 and 7, (iii) (0, 3)', false],
                    ['(i) 1, (ii) 1 and 7, (iii) (3/2, 0)', false],
                    ['(i) 1, (ii) −1 and 5, (iii) (−3/2, 0)', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Polynomial Classification: Students sort 2x + 5 − x², 3z + 4, and 3x³ − 2x² + x − 1. Find (i) degree of 2x + 5 − x², (ii) type of 3z + 4, (iii) type & leading coeff of 3x³ − 2x² + x − 1.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 2 (quadratic); linear; cubic with leading coefficient 3.',
                'options' => [
                    ['(i) 2, (ii) linear, (iii) cubic with leading coeff 3', true],
                    ['(i) 1, (ii) quadratic, (iii) cubic with leading coeff −2', false],
                    ['(i) 2, (ii) cubic, (iii) quadratic with leading coeff 3', false],
                    ['(i) 5, (ii) linear, (iii) cubic with leading coeff −1', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — Splitting the Middle Term: For p(x) = 2x² − 8x + 6, find (i) zeroes, (ii) sum of zeroes, (iii) product of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2x² − 8x + 6 = 2(x − 1)(x − 3). Zeroes: 1 and 3; sum = 4; product = 3.',
                'options' => [
                    ['(i) 1 and 3, (ii) 4, (iii) 3', true],
                    ['(i) −1 and −3, (ii) −4, (iii) 3', false],
                    ['(i) 2 and 3, (ii) 5, (iii) 6', false],
                    ['(i) 1 and 3, (ii) 3, (iii) 4', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Designing a Quadratic: Given sum = −3 and product = 2, find (i) standard form k(x² + 3x + 2) when k = 1, (ii) zeroes, (iii) value of p(−1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Polynomial: x² + 3x + 2 = (x + 1)(x + 2). Zeroes: −1 and −2; p(−1) = 0.',
                'options' => [
                    ['(i) x² + 3x + 2, (ii) −1 and −2, (iii) 0', true],
                    ['(i) x² − 3x + 2, (ii) 1 and 2, (iii) 6', false],
                    ['(i) x² + 3x + 2, (ii) 1 and 2, (iii) 2', false],
                    ['(i) x² + 2x + 3, (ii) −1 and −2, (iii) 0', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Cubic Curve Analysis: For y = x³ − 4x (Table 2.2), find (i) y at x = −1, (ii) y at x = 1, (iii) all three zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'At x = −1, y = −1 + 4 = 3; at x = 1, y = 1 − 4 = −3; zeroes are −2, 0, and 2.',
                'options' => [
                    ['(i) 3, (ii) −3, (iii) −2, 0, 2', true],
                    ['(i) −3, (ii) 3, (iii) −2, 0, 2', false],
                    ['(i) 3, (ii) −3, (iii) −4, 0, 4', false],
                    ['(i) 5, (ii) −5, (iii) −1, 0, 1', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — Zeroes of t² − 15: A projectile height expression uses t² − 15. Find (i) linear coeff b, (ii) zeroes, (iii) sum and product.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 't² + 0t − 15 has b = 0; zeroes are √15 and −√15; sum = 0, product = −15.',
                'options' => [
                    ['(i) 0, (ii) √15 and −√15, (iii) sum = 0, product = −15', true],
                    ['(i) 1, (ii) 15 and −15, (iii) sum = 0, product = −15', false],
                    ['(i) 0, (ii) √15 and −√15, (iii) sum = 2√15, product = 15', false],
                    ['(i) −15, (ii) 3 and −5, (iii) sum = −2, product = −15', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Non-Polynomial Expressions: Students test 1/(x−1), √x+2, and 1/(x²+2x+3). Identify (i) how many are polynomials, (ii) why √x+2 is not a polynomial, (iii) valid example from Section 2.1.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'None (0) are polynomials; in √x + 2, exponent of x is 1/2 (not a whole number); e.g. 4x + 2 is a valid polynomial.',
                'options' => [
                    ['(i) 0, (ii) exponent of x is 1/2, (iii) 4x + 2', true],
                    ['(i) 1, (ii) constant is 2, (iii) 1/(x − 1)', false],
                    ['(i) 3, (ii) it is linear, (iii) √x + 2', false],
                    ['(i) 0, (ii) exponent of x is 2, (iii) 1/(x² + 2x + 3)', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — General Cubic Polynomial: For ax³ + bx² + cx + d (a ≠ 0), find (i) sum of zeroes, (ii) sum of products two at a time, (iii) product of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'α + β + γ = −b/a; αβ + βγ + γα = c/a; αβγ = −d/a.',
                'options' => [
                    ['(i) −b/a, (ii) c/a, (iii) −d/a', true],
                    ['(i) b/a, (ii) −c/a, (iii) d/a', false],
                    ['(i) −b/a, (ii) −c/a, (iii) −d/a', false],
                    ['(i) c/a, (ii) −b/a, (iii) −d/a', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Checking 3, −1, −1/3 in 3x³ − 5x² − 11x − 3: Find (i) p(3), (ii) p(−1), (iii) α + β + γ and αβγ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'p(3) = 81 − 45 − 33 − 3 = 0; p(−1) = −3 − 5 + 11 − 3 = 0; α+β+γ = 5/3 and αβγ = 1.',
                'options' => [
                    ['(i) 0, (ii) 0, (iii) 5/3 and 1', true],
                    ['(i) 0, (ii) 3, (iii) 5/3 and −1', false],
                    ['(i) 3, (ii) 0, (iii) −5/3 and 1', false],
                    ['(i) 0, (ii) 0, (iii) −11/3 and −1', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Assessment-1', $questionsData);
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
