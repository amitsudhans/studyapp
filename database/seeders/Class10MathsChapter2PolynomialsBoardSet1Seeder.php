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

class Class10MathsChapter2PolynomialsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] The degree of the polynomial p(x) = 4x³ − 2x² + x − 7 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The highest power of x in p(x) is 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is NOT a polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In √x + 2, the exponent of x is 1/2 (not a whole number), so it is not a polynomial.',
                'options' => [
                    ['√x + 2', true],
                    ['√3x + 5', false],
                    ['x − 2/11', false],
                    ['y² − 2', false],
                ],
            ],
            [
                'name' => '[Board S1] A polynomial of degree 1 is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Degree 1 is linear, degree 2 is quadratic, degree 3 is cubic.',
                'options' => [
                    ['linear polynomial', true],
                    ['quadratic polynomial', false],
                    ['cubic polynomial', false],
                    ['constant polynomial', false],
                ],
            ],
            [
                'name' => '[Board S1] The zero of the linear polynomial p(x) = 5x + 15 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5x + 15 = 0 ⇒ x = −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['−1/3', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S1] The graph of y = ax² + bx + c (a ≠ 0) opens upwards when:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A parabola opens upwards if a > 0 and downwards if a < 0.',
                'options' => [
                    ['a > 0', true],
                    ['a < 0', false],
                    ['b > 0', false],
                    ['c > 0', false],
                ],
            ],
            [
                'name' => '[Board S1] A quadratic polynomial can have at most how many zeroes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A polynomial of degree 2 has at most 2 zeroes.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] The number of zeroes of p(x) if its graph cuts the x-axis at 3 distinct points is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each x-axis intersection gives a real zero, so there are 3 zeroes.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S1] If α and β are zeroes of p(x) = 2x² − 6x + 4, then α + β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'α + β = −b/a = −(−6)/2 = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['2', false],
                    ['−2', false],
                ],
            ],
            [
                'name' => '[Board S1] If α and β are zeroes of p(x) = 3x² + 5x − 9, then αβ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'αβ = c/a = −9/3 = −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['−5/3', false],
                    ['5/3', false],
                ],
            ],
            [
                'name' => '[Board S1] The zeroes of p(x) = x² − 16 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 16 = (x − 4)(x + 4) = 0 gives 4 and −4.',
                'options' => [
                    ['4 and −4', true],
                    ['8 and −8', false],
                    ['16 and −16', false],
                    ['0 and 4', false],
                ],
            ],
            [
                'name' => '[Board S1] If one zero of x² − 7x + k is 3, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p(3) = 9 − 21 + k = 0 ⇒ k = 12.',
                'options' => [
                    ['12', true],
                    ['−12', false],
                    ['10', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S1] The value of p(x) = x² − 2x − 3 at x = −1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p(−1) = 1 + 2 − 3 = 0.',
                'options' => [
                    ['0', true],
                    ['−6', false],
                    ['−4', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S1] A quadratic polynomial whose sum and product of zeroes are 2 and −8 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − (α+β)x + αβ = x² − 2x − 8.',
                'options' => [
                    ['x² − 2x − 8', true],
                    ['x² + 2x − 8', false],
                    ['x² − 2x + 8', false],
                    ['x² − 8x + 2', false],
                ],
            ],
            [
                'name' => '[Board S1] The graph of a linear polynomial y = ax + b (a ≠ 0) is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A linear polynomial always graphs as a straight line intersecting the x-axis at (−b/a, 0).',
                'options' => [
                    ['straight line', true],
                    ['parabola', false],
                    ['circle', false],
                    ['hyperbola', false],
                ],
            ],
            [
                'name' => '[Board S1] If α, β, γ are zeroes of ax³ + bx² + cx + d, then α + β + γ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sum of zeroes of a cubic polynomial is −b/a.',
                'options' => [
                    ['−b/a', true],
                    ['c/a', false],
                    ['−d/a', false],
                    ['b/a', false],
                ],
            ],
            [
                'name' => '[Board S1] The zeroes of p(u) = 2u² + 6u are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2u(u + 3) = 0 gives u = 0 and u = −3.',
                'options' => [
                    ['0 and −3', true],
                    ['0 and 3', false],
                    ['2 and −3', false],
                    ['−2 and 3', false],
                ],
            ],
            [
                'name' => '[Board S1] If α and β are zeroes of x² − 5x + 6, then 1/α + 1/β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(α + β)/(αβ) = 5/6.',
                'options' => [
                    ['5/6', true],
                    ['6/5', false],
                    ['−5/6', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] The number of quadratic polynomials having zeroes 1 and 4 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For any non-zero real k, k(x² − 5x + 4) has zeroes 1 and 4—infinitely many.',
                'options' => [
                    ['infinitely many', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): x² + 9 has no real zeroes. Reason (R): The graph of y = x² + 9 lies completely above the x-axis.',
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
                'name' => '[Board S1] Assertion (A): Every cubic polynomial has exactly 3 distinct real zeroes. Reason (R): A polynomial of degree 3 can have at most 3 zeroes.',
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

            // Section B: 5 VSA Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Find the zeroes of p(x) = x² + 7x + 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x + 2)(x + 5) = 0 gives x = −2 and x = −5.',
                'options' => [
                    ['−2 and −5', true],
                    ['2 and 5', false],
                    ['−2 and 5', false],
                    ['−1 and −10', false],
                ],
            ],
            [
                'name' => '[Board S1] Find a quadratic polynomial with sum of zeroes = −3 and product = 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − (−3)x + 2 = x² + 3x + 2.',
                'options' => [
                    ['x² + 3x + 2', true],
                    ['x² − 3x + 2', false],
                    ['x² + 3x − 2', false],
                    ['x² − 2x + 3', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate p(x) = x² − 3x − 4 at x = 2 and x = 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(2) = 4 − 6 − 4 = −6; p(0) = −4.',
                'options' => [
                    ['p(2) = −6, p(0) = −4', true],
                    ['p(2) = 6, p(0) = −4', false],
                    ['p(2) = −6, p(0) = 4', false],
                    ['p(2) = 0, p(0) = −4', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the x-intercept point of the line y = 2x + 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x + 3 = 0 ⇒ x = −3/2 → (−3/2, 0).',
                'options' => [
                    ['(−3/2, 0)', true],
                    ['(0, 3)', false],
                    ['(3/2, 0)', false],
                    ['(−2, −1)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the zeroes of p(x) = x² − 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − √3)(x + √3) = 0 gives √3 and −√3.',
                'options' => [
                    ['√3 and −√3', true],
                    ['3 and −3', false],
                    ['0 and √3', false],
                    ['1 and −3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find zeroes of 2x² − 8x + 6 and verify sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2(x − 1)(x − 3) = 0 → zeroes 1, 3; sum = 4, product = 3.',
                'options' => [
                    ['Zeroes: 1, 3; sum = 4, product = 3', true],
                    ['Zeroes: −1, −3; sum = −4, product = 3', false],
                    ['Zeroes: 2, 3; sum = 5, product = 6', false],
                    ['Zeroes: 1, 3; sum = 3, product = 4', false],
                ],
            ],
            [
                'name' => '[Board S1] Find zeroes of 4s² − 4s + 1 and state sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2s − 1)² = 0 → equal zeroes 1/2, 1/2; sum = 1, product = 1/4.',
                'options' => [
                    ['Zeroes: 1/2, 1/2; sum = 1, product = 1/4', true],
                    ['Zeroes: −1/2, −1/2; sum = −1, product = 1/4', false],
                    ['Zeroes: 1/2, −1/2; sum = 0, product = −1/4', false],
                    ['Zeroes: 1, 1/4; sum = 5/4, product = 1/4', false],
                ],
            ],
            [
                'name' => '[Board S1] Find a quadratic polynomial with sum = 1/4 and product = −1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k(x² − (1/4)x − 1); for k = 4, 4x² − x − 4.',
                'options' => [
                    ['4x² − x − 4', true],
                    ['4x² + x − 4', false],
                    ['x² − 4x − 1', false],
                    ['4x² − x + 4', false],
                ],
            ],
            [
                'name' => '[Board S1] Find a quadratic polynomial with sum = √2 and product = 1/3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k(x² − √2x + 1/3); for k = 3, 3x² − 3√2x + 1.',
                'options' => [
                    ['3x² − 3√2x + 1', true],
                    ['3x² + 3√2x + 1', false],
                    ['x² − 3√2x + 3', false],
                    ['3x² − √2x + 1', false],
                ],
            ],
            [
                'name' => '[Board S1] If α, β are zeroes of x² − 5x + 6, find α² + β².',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β = 5, αβ = 6 → α² + β² = 25 − 12 = 13.',
                'options' => [
                    ['13', true],
                    ['25', false],
                    ['37', false],
                    ['19', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the zeroes of the cubic polynomial x³ − 4x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x(x − 2)(x + 2) = 0 gives −2, 0, and 2.',
                'options' => [
                    ['−2, 0, and 2', true],
                    ['−4, 0, and 4', false],
                    ['−1, 0, and 1', false],
                    ['0 and 2 only', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Find zeroes of 6x² − 7x − 3 and verify α + β = −b/a and αβ = c/a.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(2x − 3)(3x + 1) = 0 → 3/2, −1/3; sum = 7/6 = −(−7)/6; product = −1/2 = −3/6.',
                'options' => [
                    ['Zeroes: 3/2, −1/3; sum = 7/6, product = −1/2', true],
                    ['Zeroes: −3/2, 1/3; sum = −7/6, product = −1/2', false],
                    ['Zeroes: 3/2, 1/3; sum = 11/6, product = 1/2', false],
                    ['Zeroes: 3, −1/2; sum = 5/2, product = −3/2', false],
                ],
            ],
            [
                'name' => '[Board S1] For p(x) = 3x³ − 5x² − 11x − 3 with zeroes 3, −1, −1/3 (Example 5), verify α+β+γ, αβ+βγ+γα, and αβγ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α+β+γ = 5/3; αβ+βγ+γα = −11/3; αβγ = 1.',
                'options' => [
                    ['5/3, −11/3, and 1', true],
                    ['−5/3, 11/3, and −1', false],
                    ['5/3, 11/3, and −1', false],
                    ['2, −11/3, and 3', false],
                ],
            ],
            [
                'name' => '[Board S1] Describe all three geometrical cases of a quadratic parabola y = ax² + bx + c (a ≠ 0) intersecting the x-axis.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Case (i): 2 distinct points (2 zeroes); Case (ii): 1 coincident point (1 zero); Case (iii): no intersection (0 zeroes).',
                'options' => [
                    ['2 distinct points (2 zeroes), 1 coincident point (1 zero), or no intersection (0 zeroes)', true],
                    ['Always cuts x-axis at 2 distinct points', false],
                    ['1, 2, or 3 distinct points', false],
                    ['Always passes through (0, 0)', false],
                ],
            ],
            [
                'name' => '[Board S1] If α, β are zeroes of x² − 6x + k and 3α + 2β = 20, find k and the zeroes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α + β = 6 ⇒ α = 8, β = −2 ⇒ k = αβ = −16.',
                'options' => [
                    ['k = −16; zeroes 8 and −2', true],
                    ['k = 16; zeroes 8 and 2', false],
                    ['k = −12; zeroes 6 and −2', false],
                    ['k = 8; zeroes 4 and 2', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 — Bridge Arch: Arch follows p(x) = x² − 3x − 4. Find (i) opening direction, (ii) zeroes, (iii) p(1).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 1 > 0 (upwards); zeroes −1 and 4; p(1) = −6.',
                'options' => [
                    ['(i) upwards, (ii) −1 and 4, (iii) −6', true],
                    ['(i) downwards, (ii) −1 and 4, (iii) −6', false],
                    ['(i) upwards, (ii) 1 and −4, (iii) 6', false],
                    ['(i) upwards, (ii) −1 and 4, (iii) −4', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 — Projectile Path: Height is p(t) = t² − 15. Find (i) coeff of t, (ii) zeroes, (iii) product of zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'b = 0; zeroes √15 and −√15; product = −15.',
                'options' => [
                    ['(i) 0, (ii) √15 and −√15, (iii) −15', true],
                    ['(i) 1, (ii) 15 and −15, (iii) −15', false],
                    ['(i) 0, (ii) √15 and −√15, (iii) 15', false],
                    ['(i) −15, (ii) 3 and −5, (iii) −15', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 — Graph Reading (Fig. 2.10): For graphs (i), (ii), (iv), and (v), find the number of zeroes respectively.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Fig. 2.10: (i) 0, (ii) 1, (iv) 2, (v) 4.',
                'options' => [
                    ['0, 1, 2, and 4', true],
                    ['1, 1, 2, and 3', false],
                    ['0, 2, 2, and 4', false],
                    ['0, 1, 1, and 3', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Board Set-1', $questionsData);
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
