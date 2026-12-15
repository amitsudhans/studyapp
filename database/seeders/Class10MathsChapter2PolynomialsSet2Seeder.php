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

class Class10MathsChapter2PolynomialsSet2Seeder extends Seeder
{
    /**
     * Seed Set 2 (50 Questions, 150 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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
                'name' => 'The word "quadratic" is derived from "quadrate", which means:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.1 notes that "quadratic" comes from "quadrate", meaning "square".',
                'options' => [
                    ['square', true],
                    ['line', false],
                    ['cube', false],
                    ['circle', false],
                ],
            ],
            [
                'name' => 'Which of the following is a linear polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√3x + 5 has degree 1, so it is a linear polynomial.',
                'options' => [
                    ['√3x + 5', true],
                    ['2x + 5 − x²', false],
                    ['x³ + 1', false],
                    ['y² − 2', false],
                ],
            ],
            [
                'name' => 'The shape of the graph of y = ax² + bx + c (a ≠ 0) is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Graphs of quadratic polynomials are called parabolas.',
                'options' => [
                    ['parabola', true],
                    ['straight line', false],
                    ['circle', false],
                    ['triangle', false],
                ],
            ],
            [
                'name' => 'A cubic polynomial can have at most how many zeroes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A polynomial of degree 3 can have at most 3 zeroes.',
                'options' => [
                    ['1', false],
                    ['2', false],
                    ['3', true],
                    ['4', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of ax² + bx + c (a ≠ 0), then the product αβ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product of zeroes αβ = c/a = (Constant term)/(Coefficient of x²).',
                'options' => [
                    ['−b/a', false],
                    ['c/a', true],
                    ['b/a', false],
                    ['−c/a', false],
                ],
            ],
            [
                'name' => 'If the graph of y = p(x) is a horizontal line parallel to the x-axis (not on it), how many zeroes does p(x) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It never intersects the x-axis, so it has 0 zeroes (as in Fig. 2.10(i)).',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['infinitely many', false],
                ],
            ],
            [
                'name' => 'The zero of the linear polynomial p(x) = 2x + 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x + 3 = 0 gives x = −3/2.',
                'options' => [
                    ['3/2', false],
                    ['−3/2', true],
                    ['−2/3', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => 'If one zero of p(x) = x² − 5x + k is 2, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p(2) = 4 − 10 + k = 0 ⇒ k = 6.',
                'options' => [
                    ['6', true],
                    ['−6', false],
                    ['4', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => 'Assertion (A): The polynomial x³ has only one zero, x = 0. Reason (R): The graph of y = x³ intersects the x-axis only at the origin (0, 0).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Fig. 2.7).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => 'Assertion (A): The expression 1/(x² + 2x + 3) is a quadratic polynomial. Reason (R): The denominator x² + 2x + 3 has degree 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false because a polynomial cannot have variables in the denominator. R is true.',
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
                'name' => 'Find the degree of 5x³ − 4x² + x − √2 and state its type.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Highest power of x is 3, so it is a cubic polynomial.',
                'options' => [
                    ['Degree 3; cubic polynomial', true],
                    ['Degree 2; quadratic polynomial', false],
                    ['Degree 3; quadratic polynomial', false],
                    ['Degree 1; linear polynomial', false],
                ],
            ],
            [
                'name' => 'Evaluate p(x) = x² − 3x − 4 at x = −1 and x = −2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(−1) = 1 + 3 − 4 = 0; p(−2) = 4 + 6 − 4 = 6.',
                'options' => [
                    ['p(−1) = 0, p(−2) = 6', true],
                    ['p(−1) = 0, p(−2) = −6', false],
                    ['p(−1) = −2, p(−2) = 6', false],
                    ['p(−1) = 8, p(−2) = 6', false],
                ],
            ],
            [
                'name' => 'Find the zero of the linear polynomial p(x) = x − 2/11.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Setting x − 2/11 = 0 gives x = 2/11.',
                'options' => [
                    ['2/11', true],
                    ['−2/11', false],
                    ['11/2', false],
                    ['−11/2', false],
                ],
            ],
            [
                'name' => 'Find the zero of the linear polynomial p(u) = (2/3)u + 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2/3)u + 1 = 0 ⇒ (2/3)u = −1 ⇒ u = −3/2.',
                'options' => [
                    ['−3/2', true],
                    ['3/2', false],
                    ['−2/3', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => 'For y = 4z² + 1/7, identify a, b, and c in standard form az² + bz + c.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Comparing with az² + bz + c gives a = 4, b = 0, c = 1/7.',
                'options' => [
                    ['a = 4, b = 0, c = 1/7', true],
                    ['a = 4, b = 1/7, c = 0', false],
                    ['a = 0, b = 4, c = 1/7', false],
                    ['a = 1/7, b = 0, c = 4', false],
                ],
            ],
            [
                'name' => 'Find the sum and product of zeroes of 2x² + 3x − 2/5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sum = −b/a = −3/2; product = c/a = (−2/5)/2 = −1/5.',
                'options' => [
                    ['Sum = −3/2, product = −1/5', true],
                    ['Sum = 3/2, product = 1/5', false],
                    ['Sum = −3/2, product = −2/5', false],
                    ['Sum = −3, product = −2/5', false],
                ],
            ],
            [
                'name' => 'If a quadratic polynomial has zeroes 5 and −3, find the polynomial (with k = 1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sum = 2, product = −15 → x² − 2x − 15.',
                'options' => [
                    ['x² − 2x − 15', true],
                    ['x² + 2x − 15', false],
                    ['x² − 2x + 15', false],
                    ['x² − 8x − 15', false],
                ],
            ],
            [
                'name' => 'If a quadratic polynomial has sum of zeroes = −5 and product = 6, find the polynomial (k = 1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − (−5)x + 6 = x² + 5x + 6.',
                'options' => [
                    ['x² + 5x + 6', true],
                    ['x² − 5x + 6', false],
                    ['x² + 5x − 6', false],
                    ['x² + 6x + 5', false],
                ],
            ],
            [
                'name' => 'Find the sum and product of zeroes of √5v² − (2/3)v.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = √5, b = −2/3, c = 0. Sum = 2/(3√5); product = 0.',
                'options' => [
                    ['Sum = 2/(3√5), product = 0', true],
                    ['Sum = −2/(3√5), product = 0', false],
                    ['Sum = 0, product = −2/(3√5)', false],
                    ['Sum = 2√5/3, product = 1', false],
                ],
            ],
            [
                'name' => 'How many zeroes can a parabola opening downwards that touches the x-axis at exactly one point have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'As in Case (ii) Fig. 2.4(i), touching at one coincident point gives 1 distinct zero (two equal zeroes).',
                'options' => [
                    ['1 (two equal zeroes)', true],
                    ['0', false],
                    ['2 distinct zeroes', false],
                    ['3', false],
                ],
            ],

            // Section C (Q21–Q30, 3 Marks each)
            [
                'name' => 'Find the zeroes of p(x) = x² − 5x + 6 and verify the sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² − 5x + 6 = (x − 2)(x − 3) → zeroes 2, 3; sum = 5, product = 6.',
                'options' => [
                    ['Zeroes: 2, 3; sum = 5, product = 6', true],
                    ['Zeroes: −2, −3; sum = −5, product = 6', false],
                    ['Zeroes: 1, 6; sum = 7, product = 6', false],
                    ['Zeroes: 2, −3; sum = −1, product = −6', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 2x² + 7x + 3 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x² + 7x + 3 = (2x + 1)(x + 3) → zeroes −1/2, −3; sum = −7/2, product = 3/2.',
                'options' => [
                    ['Zeroes: −1/2, −3; sum = −7/2, product = 3/2', true],
                    ['Zeroes: 1/2, 3; sum = 7/2, product = 3/2', false],
                    ['Zeroes: −1/2, 3; sum = 5/2, product = −3/2', false],
                    ['Zeroes: −2, −3/2; sum = −7/2, product = 3', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = x² + 2x − 15 and state their sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x² + 2x − 15 = (x + 5)(x − 3) → zeroes −5, 3; sum = −2, product = −15.',
                'options' => [
                    ['Zeroes: −5, 3; sum = −2, product = −15', true],
                    ['Zeroes: 5, −3; sum = 2, product = −15', false],
                    ['Zeroes: −5, −3; sum = −8, product = 15', false],
                    ['Zeroes: 5, 3; sum = 8, product = 15', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of x² − 6x + k and 3α + 2β = 20, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β = 6 ⇒ 2α + 2β = 12. Subtracting from 3α + 2β = 20 gives α = 8, β = −2. Thus k = αβ = −16.',
                'options' => [
                    ['−16', true],
                    ['16', false],
                    ['−12', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Find a quadratic polynomial whose zeroes are 2/3 and −1/2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 2/3 − 1/2 = 1/6; product = −1/3. Multiplying x² − (1/6)x − 1/3 by 6 gives 6x² − x − 2.',
                'options' => [
                    ['6x² − x − 2', true],
                    ['6x² + x − 2', false],
                    ['6x² − x + 2', false],
                    ['3x² − x − 2', false],
                ],
            ],
            [
                'name' => 'If the product of zeroes of ax² − 6x − 6 is 4, find the value of a.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Product = c/a = −6/a = 4 ⇒ a = −6/4 = −3/2.',
                'options' => [
                    ['−3/2', true],
                    ['3/2', false],
                    ['−2/3', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of x² − x − 4, find the value of 1/α + 1/β − αβ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β = 1, αβ = −4. 1/α + 1/β − αβ = (α+β)/(αβ) − αβ = −1/4 + 4 = 15/4.',
                'options' => [
                    ['15/4', true],
                    ['−15/4', false],
                    ['17/4', false],
                    ['−17/4', false],
                ],
            ],
            [
                'name' => 'If one zero of (a² + 9)x² + 13x + 6a is the reciprocal of the other, find a.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Product of reciprocal zeroes is 1: 6a/(a² + 9) = 1 ⇒ a² − 6a + 9 = 0 ⇒ (a − 3)² = 0 ⇒ a = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['9', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'For the cubic polynomial p(x) = x³ − 6x² + 11x − 6 with zeroes 1, 2, 3, verify α+β+γ, αβ+βγ+γα, and αβγ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 1+2+3 = 6 = −(−6)/1; pairwise = 2+6+3 = 11 = 11/1; product = 1×2×3 = 6 = −(−6)/1.',
                'options' => [
                    ['6, 11, and 6', true],
                    ['−6, 11, and −6', false],
                    ['6, −11, and 6', false],
                    ['5, 11, and 6', false],
                ],
            ],
            [
                'name' => 'Find the quadratic polynomial whose sum and product of zeroes are 1 and 1 respectively, and state its value at x = 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'p(x) = x² − x + 1. At x = 2, p(2) = 4 − 2 + 1 = 3.',
                'options' => [
                    ['x² − x + 1; p(2) = 3', true],
                    ['x² + x + 1; p(2) = 7', false],
                    ['x² − x − 1; p(2) = 1', false],
                    ['x² − x + 1; p(2) = 5', false],
                ],
            ],

            // Section D (Q31–Q40, 5 Marks each)
            [
                'name' => 'If α and β are zeroes of 3x² − 4x + 1, find a quadratic polynomial whose zeroes are α²/β and β²/α.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α + β = 4/3, αβ = 1/3. (Zeroes are actually 1 and 1/3, so α²/β = 3 and β²/α = 1/9.) Sum = 28/9, product = 1/3 → 9x² − 28x + 3.',
                'options' => [
                    ['9x² − 28x + 3', true],
                    ['9x² + 28x + 3', false],
                    ['3x² − 28x + 9', false],
                    ['9x² − 14x + 3', false],
                ],
            ],
            [
                'name' => 'If α and β are zeroes of x² − 1, find α + β, αβ, and a polynomial whose zeroes are 2α and 2β.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α = 1, β = −1 → α + β = 0, αβ = −1. New zeroes 2, −2 give x² − 4.',
                'options' => [
                    ['α+β = 0, αβ = −1; new polynomial x² − 4', true],
                    ['α+β = 0, αβ = 1; new polynomial x² + 4', false],
                    ['α+β = 2, αβ = −1; new polynomial x² − 2', false],
                    ['α+β = 0, αβ = −1; new polynomial x² − 2', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of 6x² − 7x − 3 and verify α² + β² = (α + β)² − 2αβ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Zeroes are 3/2 and −1/3. α² + β² = 9/4 + 1/9 = 85/36. Check: (7/6)² − 2(−1/2) = 49/36 + 1 = 85/36.',
                'options' => [
                    ['Zeroes: 3/2, −1/3; α² + β² = 85/36', true],
                    ['Zeroes: 3/2, −1/3; α² + β² = 49/36', false],
                    ['Zeroes: −3/2, 1/3; α² + β² = 13/36', false],
                    ['Zeroes: 3/2, −1/3; α² + β² = 1', false],
                ],
            ],
            [
                'name' => 'Find a cubic polynomial whose zeroes are 3, −1, and −1/3 (taking k = 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 5/3, pairwise sum = −11/3, product = 1 → 3(x³ − (5/3)x² − (11/3)x − 1) = 3x³ − 5x² − 11x − 3.',
                'options' => [
                    ['3x³ − 5x² − 11x − 3', true],
                    ['3x³ + 5x² − 11x + 3', false],
                    ['3x³ − 5x² + 11x − 3', false],
                    ['x³ − 5x² − 11x − 3', false],
                ],
            ],
            [
                'name' => 'For a general cubic polynomial p(x) = 2x³ − 5x² − 14x + 8, verify p(4), p(−2), and p(1/2).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'p(4) = 128−80−56+8 = 0; p(−2) = −16−20+28+8 = 0; p(1/2) = 1/4−5/4−7+8 = 0.',
                'options' => [
                    ['All three equal 0, confirming 4, −2, 1/2 are zeroes', true],
                    ['Only p(4) and p(−2) equal 0', false],
                    ['p(1/2) equals 4, not 0', false],
                    ['All three equal 8', false],
                ],
            ],
            [
                'name' => 'If α, β are zeroes of p(x) = x² + px + q, express α² + β² and 1/α + 1/β in terms of p and q.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α + β = −p, αβ = q. So α² + β² = p² − 2q and 1/α + 1/β = −p/q.',
                'options' => [
                    ['α² + β² = p² − 2q; 1/α + 1/β = −p/q', true],
                    ['α² + β² = p² + 2q; 1/α + 1/β = p/q', false],
                    ['α² + β² = q² − 2p; 1/α + 1/β = −q/p', false],
                    ['α² + β² = p² − q; 1/α + 1/β = p/q', false],
                ],
            ],
            [
                'name' => 'Which family of quadratic polynomials has sum of zeroes −1/4 and product 1/4?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'All polynomials of the form k(x² + (1/4)x + 1/4), or equivalently m(4x² + x + 1) for any non-zero real m.',
                'options' => [
                    ['k(4x² + x + 1) for any non-zero real k', true],
                    ['Only 4x² + x + 1 (no other polynomial exists)', false],
                    ['k(4x² − x + 1) for any non-zero real k', false],
                    ['k(x² − x + 4) for any non-zero real k', false],
                ],
            ],
            [
                'name' => 'Compare the maximum number of zeroes of linear, quadratic, cubic, and degree-6 polynomials (like 7u⁶ − (3/2)u⁴ + 4u² + u − 8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By the Remark in Section 2.2, a degree-n polynomial has at most n zeroes: 1, 2, 3, and 6 respectively.',
                'options' => [
                    ['1, 2, 3, and 6 respectively', true],
                    ['1, 2, 2, and 4 respectively', false],
                    ['0, 1, 2, and 5 respectively', false],
                    ['2, 3, 4, and 7 respectively', false],
                ],
            ],
            [
                'name' => 'Find the zeroes of p(x) = 3x² − x − 4 and evaluate (α − β)².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α = 4/3, β = −1. α − β = 7/3, so (α − β)² = 49/9.',
                'options' => [
                    ['Zeroes: 4/3, −1; (α − β)² = 49/9', true],
                    ['Zeroes: 4/3, −1; (α − β)² = 1/9', false],
                    ['Zeroes: −4/3, 1; (α − β)² = 49/3', false],
                    ['Zeroes: 4/3, −1; (α − β)² = 7/3', false],
                ],
            ],
            [
                'name' => 'Explain why the curve y = ax² + bx + c can never be a straight line when a ≠ 0 and summarise the geometrical meaning of its zeroes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'With a ≠ 0, it has degree 2, giving a parabola (not a line). Its real zeroes are precisely the x-coordinates where the parabola intersects the x-axis.',
                'options' => [
                    ['Because degree is 2 (parabola, not line); zeroes are the x-coordinates of its x-axis intersections', true],
                    ['Because its y-intercept is always 0', false],
                    ['Because zeroes are always located on the y-axis', false],
                    ['Because a > 0 produces a straight line', false],
                ],
            ],

            // Section E (Q41–Q50, 4 Marks each)
            [
                'name' => 'Case Study 1 — Playground Slide: A slide profile follows p(x) = x² − 2x − 8. Find (i) leading coeff a, (ii) zeroes, (iii) p(0).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 1; zeroes are 4 and −2; p(0) = −8.',
                'options' => [
                    ['(i) 1, (ii) 4 and −2, (iii) −8', true],
                    ['(i) −2, (ii) 4 and −2, (iii) 8', false],
                    ['(i) 1, (ii) −4 and 2, (iii) −8', false],
                    ['(i) 1, (ii) 4 and 2, (iii) 8', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Revenue Model: Profit is modeled by p(s) = 4s² − 4s + 1. Find (i) factored form, (ii) zero (repeated), (iii) p(1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4s² − 4s + 1 = (2s − 1)²; repeated zero s = 1/2; p(1) = 4 − 4 + 1 = 1.',
                'options' => [
                    ['(i) (2s − 1)², (ii) 1/2, (iii) 1', true],
                    ['(i) (2s + 1)², (ii) −1/2, (iii) 9', false],
                    ['(i) (4s − 1)(s − 1), (ii) 1, (iii) 0', false],
                    ['(i) (2s − 1)², (ii) 1/4, (iii) 1', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Motion Path: Height is given by p(u) = 4u² + 8u. Find (i) common factor, (ii) zeroes, (iii) sum of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4u(u + 2); zeroes are 0 and −2; sum = −2.',
                'options' => [
                    ['(i) 4u, (ii) 0 and −2, (iii) −2', true],
                    ['(i) 4u, (ii) 0 and 2, (iii) 2', false],
                    ['(i) 2u, (ii) −4 and 0, (iii) −4', false],
                    ['(i) 4, (ii) −2 and 2, (iii) 0', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — Fountain Jet: A water jet follows y = −x² + 4x − 3. Find (i) direction parabola opens, (ii) zeroes, (iii) value at x = 2.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = −1 < 0 (opens downwards); −(x − 1)(x − 3) = 0 gives zeroes 1 and 3; at x = 2, y = −4 + 8 − 3 = 1.',
                'options' => [
                    ['(i) downwards, (ii) 1 and 3, (iii) 1', true],
                    ['(i) upwards, (ii) 1 and 3, (iii) 1', false],
                    ['(i) downwards, (ii) −1 and −3, (iii) −15', false],
                    ['(i) downwards, (ii) 1 and 3, (iii) 3', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Graph Zero Count: In Fig. 2.10(iii), (iv), and (vi), find the number of zeroes respectively.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Fig. 2.10: (iii) cuts x-axis 3 times, (iv) 2 times, (vi) 3 times (1 crossing + 2 tangents).',
                'options' => [
                    ['3, 2, and 3', true],
                    ['2, 2, and 4', false],
                    ['3, 1, and 3', false],
                    ['1, 2, and 2', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Quadratic Designer: Using sum = 4 and product = 1 (Ex 2.2 Q2(vi)), find (i) polynomial, (ii) p(0), (iii) p(1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x² − 4x + 1; p(0) = 1; p(1) = 1 − 4 + 1 = −2.',
                'options' => [
                    ['(i) x² − 4x + 1, (ii) 1, (iii) −2', true],
                    ['(i) x² + 4x + 1, (ii) 1, (iii) 6', false],
                    ['(i) x² − 4x − 1, (ii) −1, (iii) −4', false],
                    ['(i) x² − x + 4, (ii) 4, (iii) 4', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — Quadratic Identity Check: For 3x² + 5x − 2, find (i) zeroes, (ii) α + β, (iii) αβ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(3x − 1)(x + 2) → zeroes 1/3 and −2; sum = −5/3; product = −2/3.',
                'options' => [
                    ['(i) 1/3 and −2, (ii) −5/3, (iii) −2/3', true],
                    ['(i) −1/3 and 2, (ii) 5/3, (iii) −2/3', false],
                    ['(i) 1/3 and 2, (ii) 7/3, (iii) 2/3', false],
                    ['(i) 1/3 and −2, (ii) −2/3, (iii) −5/3', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Linear Intercept Study: A line y = ax + b (a ≠ 0) meets the x-axis at (−b/a, 0). For y = 3z + 4, find (i) degree, (ii) zero, (iii) y-intercept.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Degree 1; zero = −4/3; at z = 0, y = 4 → (0, 4).',
                'options' => [
                    ['(i) 1, (ii) −4/3, (iii) (0, 4)', true],
                    ['(i) 1, (ii) 4/3, (iii) (0, 4)', false],
                    ['(i) 1, (ii) −3/4, (iii) (4, 0)', false],
                    ['(i) 2, (ii) −4/3, (iii) (0, 3)', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — Cubic Polynomial Roots: For 2x³ − 5x² − 14x + 8 (zeroes 4, −2, 1/2), find (i) α + β + γ, (ii) αβ + βγ + γα, (iii) αβγ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'α + β + γ = 5/2; αβ + βγ + γα = −7; αβγ = −4.',
                'options' => [
                    ['(i) 5/2, (ii) −7, (iii) −4', true],
                    ['(i) −5/2, (ii) 7, (iii) 4', false],
                    ['(i) 5/2, (ii) 7, (iii) −4', false],
                    ['(i) 5, (ii) −14, (iii) −8', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Polynomial Degree Game: Given p(x) = u/3 − 2u² + 5 and q(x) = √2 x³, identify (i) degree of p, (ii) type of p, (iii) degree & type of q.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'p has degree 2 (quadratic); q has degree 3 (cubic).',
                'options' => [
                    ['(i) 2, (ii) quadratic, (iii) degree 3, cubic', true],
                    ['(i) 1, (ii) linear, (iii) degree 3, cubic', false],
                    ['(i) 2, (ii) quadratic, (iii) degree 2, quadratic', false],
                    ['(i) 3, (ii) cubic, (iii) degree 3, cubic', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Assessment-2', $questionsData);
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
