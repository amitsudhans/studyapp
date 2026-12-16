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

class Class9MathsChapter4AlgebraicIdentitiesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 4: Exploring Algebraic Identities.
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
                'name' => '[Board S4] For the consecutive square numbers 1, 4, 9, what is (1 + 9) − (2 × 4) (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 − 8 = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of (a + b + c)²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.4: a² + b² + c² + 2ab + 2bc + 2ca.',
                'options' => [
                    ['a² + b² + c² + 2ab + 2bc + 2ca', true],
                    ['a² + b² + c² + ab + bc + ca', false],
                    ['a² + b² + c² − 2ab − 2bc − 2ca', false],
                    ['a² + b² + c²', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 214² using (a + b)² (Ex Set 4.3 Q1iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(200 + 14)² = 40000 + 5600 + 196 = 45796.',
                'options' => [
                    ['45796', true],
                    ['45696', false],
                    ['45896', false],
                    ['40196', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 1104² using (a + b)² (Ex Set 4.3 Q1v).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1100 + 4)² = 1210000 + 8800 + 16 = 1218816.',
                'options' => [
                    ['1218816', true],
                    ['1210016', false],
                    ['1214416', false],
                    ['1228816', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 1120² using (a + b)² (Ex Set 4.3 Q1vi).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1100 + 20)² = 1210000 + 44000 + 400 = 1254400.',
                'options' => [
                    ['1254400', true],
                    ['1250400', false],
                    ['1214400', false],
                    ['1244400', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate (135)² using a suitable identity (Ex Set 4.4 Q2iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Śhrīdharāchārya: (135 + 5)(135 − 5) + 25 = 140 × 130 + 25 = 18200 + 25 = 18225.',
                'options' => [
                    ['18225', true],
                    ['18205', false],
                    ['17225', false],
                    ['16925', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 18 × 29 using an algebraic identity (Ex Set 4.4 Q2vi).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(20 − 2)(30 − 1) = 600 − 20 − 60 + 2 = 522.',
                'options' => [
                    ['522', true],
                    ['518', false],
                    ['532', false],
                    ['540', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 34 × 43 using an algebraic identity (Ex Set 4.4 Q2vii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(30 + 4)(40 + 3) = 1200 + 90 + 160 + 12 = 1462.',
                'options' => [
                    ['1462', true],
                    ['1452', false],
                    ['1472', false],
                    ['1362', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate (205)² using an identity (Ex Set 4.4 Q2viii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(200 + 5)² = 40000 + 2000 + 25 = 42025.',
                'options' => [
                    ['42025', true],
                    ['42005', false],
                    ['40025', false],
                    ['41025', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor 6x² + 7x + 2 (Ex Set 4.4 Q1iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6x² + 3x + 4x + 2 = 3x(2x + 1) + 2(2x + 1) = (2x + 1)(3x + 2).',
                'options' => [
                    ['(2x + 1)(3x + 2)', true],
                    ['(2x − 1)(3x − 2)', false],
                    ['(6x + 1)(x + 2)', false],
                    ['(2x + 2)(3x + 1)', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 4.10, what is the volume of each of the three cuboids of dimensions a × a × b?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.7: Each has volume a²b, so all three together have volume 3a²b.',
                'options' => [
                    ['a²b', true],
                    ['ab²', false],
                    ['a³', false],
                    ['3a²b', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the identity for (x + y + z)(x² + y² + z² − xy − xz − yz)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.7: x³ + y³ + z³ − 3xyz.',
                'options' => [
                    ['x³ + y³ + z³ − 3xyz', true],
                    ['x³ + y³ + z³ + 3xyz', false],
                    ['(x + y + z)³', false],
                    ['x³ − y³ − z³', false],
                ],
            ],
            [
                'name' => '[Board S4] Expand (x + 6)(x + 7) (Think and Reflect p. 80).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + (6 + 7)x + 6×7 = x² + 13x + 42.',
                'options' => [
                    ['x² + 13x + 42', true],
                    ['x² + 42x + 13', false],
                    ['x² + 13x + 13', false],
                    ['x² + 7x + 42', false],
                ],
            ],
            [
                'name' => '[Board S4] If x² + 7x + 12 is factored using algebra tiles, how is 7x split (Fig. 4.7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.5: 7x = 3x + 4x because 3 × 4 = 12.',
                'options' => [
                    ['3x + 4x', true],
                    ['2x + 5x', false],
                    ['1x + 6x', false],
                    ['0x + 7x', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor 4y² + 1 + 1/(16y²) (End-of-Chapter Ex Q3i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2y)² + 2(2y)(1/(4y)) + (1/(4y))² = (2y + 1/(4y))².',
                'options' => [
                    ['(2y + 1/(4y))²', true],
                    ['(2y − 1/(4y))²', false],
                    ['(4y + 1/(2y))²', false],
                    ['(2y + 1/(16y))²', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor x² + (5/6)x + 1/6 (End-of-Chapter Ex Q3iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1/2, b = 1/3 since 1/2 + 1/3 = 5/6 and (1/2)(1/3) = 1/6 ⇒ (x + 1/2)(x + 1/3).',
                'options' => [
                    ['(x + 1/2)(x + 1/3)', true],
                    ['(x − 1/2)(x − 1/3)', false],
                    ['(x + 1/6)(x + 1)', false],
                    ['(x + 2/3)(x + 1/6)', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 4.6 (Think and Reflect p. 78), the identity represented compares the areas of squares with sides (a+b+c), (a+b−c), (a−b+c), and (a−b−c). The sum of the squares of these four expressions equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All cross terms cancel out, leaving 4a² + 4b² + 4c² = (2a)² + (2b)² + (2c)².',
                'options' => [
                    ['(2a)² + (2b)² + (2c)²', true],
                    ['a² + b² + c²', false],
                    ['2(a² + b² + c²)', false],
                    ['(a + b + c)²', false],
                ],
            ],
            [
                'name' => '[Board S4] Which condition must hold before cancelling a common factor (x − a) from numerator and denominator of a rational algebraic expression?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.8 & Chapter Summary: We can cancel (x − a) provided it is not equal to zero.',
                'options' => [
                    ['(x − a) ≠ 0', true],
                    ['(x − a) = 0', false],
                    ['x > 0', false],
                    ['a must be an integer', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): x³ + y³ + z³ = 3xyz whenever x + y + z = 0. Reason (R): x³ + y³ + z³ − 3xyz = (x + y + z)(x² + y² + z² − xy − xz − yz).',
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
                'name' => '[Board S4] Assertion (A): The expression 9m² − 12m + 4 factors as (3m + 2)². Reason (R): (a − b)² = a² − 2ab + b².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (it factors as (3m − 2)²). R is true.',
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
                'name' => '[Board S4] Expand (1/(2r) − 4r)² (End-of-Chapter Ex Q1vi).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1/(4r²) − 2(1/(2r))(4r) + 16r² = 1/(4r²) − 4 + 16r².',
                'options' => [
                    ['1/(4r²) − 4 + 16r²', true],
                    ['1/(4r²) + 4 + 16r²', false],
                    ['1/(4r²) − 2 + 16r²', false],
                    ['1/(2r²) − 4 + 4r²', false],
                ],
            ],
            [
                'name' => '[Board S4] Expand (−3m + 4k − l)² (End-of-Chapter Ex Q1vii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9m² + 16k² + l² − 24mk − 8kl + 6ml.',
                'options' => [
                    ['9m² + 16k² + l² − 24mk − 8kl + 6ml', true],
                    ['9m² + 16k² + l² + 24mk − 8kl − 6ml', false],
                    ['9m² + 16k² + l² − 12mk − 4kl + 3ml', false],
                    ['9m² − 16k² + l² − 24mk − 8kl + 6ml', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify 9(3a³ − 24b³) / (9a² − 36b²), assuming denominator ≠ 0 (End-of-Chapter Ex Q4ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9·3(a³ − 8b³) / [9(a² − 4b²)] = 3(a − 2b)(a² + 2ab + 4b²) / [(a − 2b)(a + 2b)] = 3(a² + 2ab + 4b²) / (a + 2b).',
                'options' => [
                    ['3(a² + 2ab + 4b²) / (a + 2b)', true],
                    ['3(a² − 2ab + 4b²) / (a + 2b)', false],
                    ['3(a² + 2ab + 4b²) / (a − 2b)', false],
                    ['(a² + 2ab + 4b²) / (a + 2b)', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 105² using Śhrīdharāchārya’s identity (Think and Reflect p. 78).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(105 + 5)(105 − 5) + 25 = 110 × 100 + 25 = 11025.',
                'options' => [
                    ['11025', true],
                    ['10525', false],
                    ['11005', false],
                    ['10025', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor x² + 11x + 30 (Think and Reflect p. 79).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 + 6 = 11 and 5 × 6 = 30 ⇒ (x + 5)(x + 6).',
                'options' => [
                    ['(x + 5)(x + 6)', true],
                    ['(x + 3)(x + 10)', false],
                    ['(x + 2)(x + 15)', false],
                    ['(x + 4)(x + 7)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Factor completely: (9/5)s² + 6sv + 5v² (Ex Set 4.2 Q1vi).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Factor out 1/5: (1/5)(9s² + 30sv + 25v²) = (1/5)(3s + 5v)².',
                'options' => [
                    ['(1/5)(3s + 5v)²', true],
                    ['(3s + 5v)²', false],
                    ['(1/5)(3s − 5v)²', false],
                    ['5(3s/5 + v)²', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor 64u² + 121v² + 4w² − 176uv − 32uw + 44vw (Ex Set 4.4 Q3v).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(8u − 11v − 2w)² = 64u² + 121v² + 4w² − 176uv − 32uw + 44vw.',
                'options' => [
                    ['(8u − 11v − 2w)²', true],
                    ['(8u + 11v − 2w)²', false],
                    ['(8u − 11v + 2w)²', false],
                    ['(8u + 11v + 2w)²', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify [(x² + x − 6)(x² − 7x + 12)] / [(x² − 6x + 8)(x² − 9)], assuming denominator ≠ 0 (Ex Set 4.5 Q1v).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '[(x+3)(x−2)(x−3)(x−4)] / [(x−2)(x−4)(x−3)(x+3)] = 1.',
                'options' => [
                    ['1', true],
                    ['(x − 2) / (x − 3)', false],
                    ['(x + 3) / (x − 4)', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor 4x² + 9y² + 36z² + 12xz + 36yz + 24xy (End-of-Chapter Ex Q3x).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x)² + (3y)² + (6z)² + 2(2x)(3y) + 2(3y)(6z) + 2(6z)(2x) = (2x + 3y + 6z)².',
                'options' => [
                    ['(2x + 3y + 6z)²', true],
                    ['(2x − 3y + 6z)²', false],
                    ['(2x + 3y − 6z)²', false],
                    ['(4x + 3y + 6z)²', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor m²/9 + mk/3 + k²/4 + 3nk + 2mn + 9n² (Ex Set 4.3 Q2iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(m/3)² + (k/2)² + (3n)² + 2(m/3)(k/2) + 2(k/2)(3n) + 2(3n)(m/3) = (m/3 + k/2 + 3n)².',
                'options' => [
                    ['(m/3 + k/2 + 3n)²', true],
                    ['(m/3 − k/2 + 3n)²', false],
                    ['(m/3 + k/2 − 3n)²', false],
                    ['(m/9 + k/4 + 9n)²', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor 27u³ − 1/125 − (27/5)u² + (9/25)u (End-of-Chapter Ex Q3v).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3u)³ − 3(3u)²(1/5) + 3(3u)(1/5)² − (1/5)³ = (3u − 1/5)³.',
                'options' => [
                    ['(3u − 1/5)³', true],
                    ['(3u + 1/5)³', false],
                    ['(3u − 1/25)³', false],
                    ['(9u − 1/5)³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Evaluate 127³ using (a + b)³ (End-of-Chapter Ex Q2vi).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(100 + 27)³: or compute directly: 127² = 16129, 16129 × 127 = 2048383.',
                'options' => [
                    ['2048383', true],
                    ['2048387', false],
                    ['2047383', false],
                    ['1948383', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 147³ using (a − b)³ = (150 − 3)³ (End-of-Chapter Ex Q2iv).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '150³ − 3(150²)(3) + 3(150)(9) − 27 = 3375000 − 202500 + 4050 − 27 = 3176523.',
                'options' => [
                    ['3176523', true],
                    ['3176543', false],
                    ['3175523', false],
                    ['3276523', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the value of x³ − 8y³ − 36xy − 216 when x = 2y + 6 (End-of-Chapter Ex Q13ii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Since x + (−2y) + (−6) = 0, x³ + (−2y)³ + (−6)³ − 3x(−2y)(−6) = x³ − 8y³ − 216 − 36xy = 0.',
                'options' => [
                    ['0', true],
                    ['216', false],
                    ['−216', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S4] Factor 27u³ − 1/216 − (9/2)u² + u/4 (End-of-Chapter Ex Q3xi).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(3u)³ − 3(3u)²(1/6) + 3(3u)(1/6)² − (1/6)³ = (3u − 1/6)³.',
                'options' => [
                    ['(3u − 1/6)³', true],
                    ['(3u + 1/6)³', false],
                    ['(3u − 1/36)³', false],
                    ['(9u − 1/6)³', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Cuboid Volume Factorisation, End-of-Chapter Ex Q6ii): A cuboid has volume 3ps² − 15ps + 12p cubic units. Find possible expressions for its length, breadth, and height.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '3p(s² − 5s + 4) = 3p(s − 4)(s − 1). Dimensions: 3p, (s − 4), and (s − 1).',
                'options' => [
                    ['3p, (s − 4), and (s − 1)', true],
                    ['3p, (s + 4), and (s + 1)', false],
                    ['3, (s − 4), and (s − 1)', false],
                    ['3p, (s − 6), and (s + 2)', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Simplifying Rational Algebraic Expression): Simplify (w³ − v³ + x³ + 3wvx) / (w² + v² + x² + wv + vx − wx), assuming denominator ≠ 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Using a³ + b³ + c³ − 3abc with a = w, b = −v, c = x: numerator = (w − v + x)(w² + v² + x² + wv + vx − wx). Cancelling gives w − v + x.',
                'options' => [
                    ['w − v + x', true],
                    ['w + v + x', false],
                    ['w − v − x', false],
                    ['w + v − x', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Checking a Number Pattern): In Example 1, [(n − 1)² + (n + 1)²] − 2n² is always 2. Using the same algebra, what is [(n − 2)² + (n + 2)²] − 2n²?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(n² − 4n + 4 + n² + 4n + 4) − 2n² = 8.',
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['2', false],
                    ['16', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Exploring Algebraic Identities, Board Set-4', $questionsData);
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
