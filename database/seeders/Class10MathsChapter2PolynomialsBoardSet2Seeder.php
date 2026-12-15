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

class Class10MathsChapter2PolynomialsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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
                'name' => '[Board S2] The word "quadratic" comes from "quadrate", meaning:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.1 notes "quadrate" means "square".',
                'options' => [
                    ['square', true],
                    ['line', false],
                    ['cube', false],
                    ['triangle', false],
                ],
            ],
            [
                'name' => '[Board S2] The degree of 7u⁶ − (3/2)u⁴ + 4u² + u − 8 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Highest power of u is 6.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['7', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is a cubic polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 − x³ has degree 3 (cubic).',
                'options' => [
                    ['2 − x³', true],
                    ['x² − 4', false],
                    ['3z + 4', false],
                    ['1/(x − 1)', false],
                ],
            ],
            [
                'name' => '[Board S2] The zero of p(x) = ax + b (a ≠ 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'ax + b = 0 ⇒ x = −b/a.',
                'options' => [
                    ['−b/a', true],
                    ['b/a', false],
                    ['−a/b', false],
                    ['a/b', false],
                ],
            ],
            [
                'name' => '[Board S2] For a parabola opening downwards, we have:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opening downwards requires a < 0.',
                'options' => [
                    ['a < 0', true],
                    ['a > 0', false],
                    ['b = 0', false],
                    ['c < 0', false],
                ],
            ],
            [
                'name' => '[Board S2] A polynomial of degree n has at most:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Remark in Section 2.2: at most n zeroes.',
                'options' => [
                    ['n zeroes', true],
                    ['n − 1 zeroes', false],
                    ['n + 1 zeroes', false],
                    ['2n zeroes', false],
                ],
            ],
            [
                'name' => '[Board S2] The graph of y = p(x) is parallel to the x-axis (above it). Number of zeroes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No intersection with x-axis means 0 zeroes.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S2] If α, β are zeroes of x² + 5x + 6, then α + β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−b/a = −5/1 = −5.',
                'options' => [
                    ['−5', true],
                    ['5', false],
                    ['6', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => '[Board S2] If α, β are zeroes of 2x² − 3x + 8, then αβ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'c/a = 8/2 = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['3/2', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S2] The zeroes of p(x) = x² − 9 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 3 and x = −3.',
                'options' => [
                    ['3 and −3', true],
                    ['9 and −9', false],
                    ['0 and 3', false],
                    ['1 and −9', false],
                ],
            ],
            [
                'name' => '[Board S2] If −2 is a zero of x² + kx − 6, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 − 2k − 6 = 0 ⇒ −2k = 2 ⇒ k = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−5', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S2] The value of p(x) = x² + 3x − 4 at x = 1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p(1) = 1 + 3 − 4 = 0.',
                'options' => [
                    ['0', true],
                    ['−6', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S2] A quadratic polynomial with sum = 4 and product = 1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 4x + 1 (Ex 2.2 Q2(vi)).',
                'options' => [
                    ['x² − 4x + 1', true],
                    ['x² + 4x + 1', false],
                    ['x² − 4x − 1', false],
                    ['x² − x + 4', false],
                ],
            ],
            [
                'name' => '[Board S2] The curve of a quadratic polynomial is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.2: these curves are called parabolas.',
                'options' => [
                    ['parabola', true],
                    ['straight line', false],
                    ['ellipse', false],
                    ['square', false],
                ],
            ],
            [
                'name' => '[Board S2] If α, β, γ are zeroes of ax³ + bx² + cx + d, then αβγ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product of zeroes of a cubic is −d/a.',
                'options' => [
                    ['−d/a', true],
                    ['d/a', false],
                    ['c/a', false],
                    ['−b/a', false],
                ],
            ],
            [
                'name' => '[Board S2] The zeroes of 4u² + 8u are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4u(u + 2) = 0 → 0 and −2.',
                'options' => [
                    ['0 and −2', true],
                    ['0 and 2', false],
                    ['4 and −8', false],
                    ['−2 and 2', false],
                ],
            ],
            [
                'name' => '[Board S2] If α, β are zeroes of x² − 3x + 2, then 1/α + 1/β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(α+β)/(αβ) = 3/2.',
                'options' => [
                    ['3/2', true],
                    ['2/3', false],
                    ['−3/2', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] The polynomial x³ − x² has zeroes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x²(x − 1) = 0 → 0 and 1.',
                'options' => [
                    ['0 and 1', true],
                    ['0, 1, and −1', false],
                    ['1 only', false],
                    ['0 only', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The zero of y = 2x + 3 is −3/2. Reason (R): The line intersects the x-axis at (−3/2, 0).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): 1/(x² + 2x + 3) is a quadratic polynomial. Reason (R): The denominator has degree 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (not a polynomial). R is true.',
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
                'name' => '[Board S2] Find the zeroes of p(x) = x² − 2x − 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 4)(x + 2) = 0 → 4 and −2.',
                'options' => [
                    ['4 and −2', true],
                    ['−4 and 2', false],
                    ['4 and 2', false],
                    ['8 and −1', false],
                ],
            ],
            [
                'name' => '[Board S2] Find a quadratic polynomial with sum = 0 and product = √5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² − 0x + √5 = x² + √5.',
                'options' => [
                    ['x² + √5', true],
                    ['x² − √5', false],
                    ['x² + √5x', false],
                    ['√5x² + 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the zero of p(u) = (2/3)u + 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2/3)u = −1 ⇒ u = −3/2.',
                'options' => [
                    ['−3/2', true],
                    ['3/2', false],
                    ['−2/3', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the sum and product of zeroes of 2x² + 3x − 2/5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sum = −3/2; product = (−2/5)/2 = −1/5.',
                'options' => [
                    ['Sum = −3/2, product = −1/5', true],
                    ['Sum = 3/2, product = 1/5', false],
                    ['Sum = −3/2, product = −2/5', false],
                    ['Sum = −3, product = −2/5', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the zero of p(x) = x − 2/11.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x − 2/11 = 0 ⇒ x = 2/11.',
                'options' => [
                    ['2/11', true],
                    ['−2/11', false],
                    ['11/2', false],
                    ['−11/2', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Find zeroes of 3x² + 5x − 2 and verify sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 1)(x + 2) = 0 → 1/3, −2; sum = −5/3, product = −2/3.',
                'options' => [
                    ['Zeroes: 1/3, −2; sum = −5/3, product = −2/3', true],
                    ['Zeroes: −1/3, 2; sum = 5/3, product = −2/3', false],
                    ['Zeroes: 1/3, 2; sum = 7/3, product = 2/3', false],
                    ['Zeroes: 1/3, −2; sum = −2/3, product = −5/3', false],
                ],
            ],
            [
                'name' => '[Board S2] Find zeroes of 3x² − x − 4 and state sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 4)(x + 1) = 0 → 4/3, −1; sum = 1/3, product = −4/3.',
                'options' => [
                    ['Zeroes: 4/3, −1; sum = 1/3, product = −4/3', true],
                    ['Zeroes: −4/3, 1; sum = −1/3, product = −4/3', false],
                    ['Zeroes: 4, −1/3; sum = 11/3, product = −4/3', false],
                    ['Zeroes: 1, −4/3; sum = −1/3, product = 4/3', false],
                ],
            ],
            [
                'name' => '[Board S2] Find a quadratic polynomial with sum = −1/4 and product = 1/4.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k(x² + (1/4)x + 1/4); for k = 4, 4x² + x + 1.',
                'options' => [
                    ['4x² + x + 1', true],
                    ['4x² − x + 1', false],
                    ['4x² + x − 1', false],
                    ['x² + 4x + 1', false],
                ],
            ],
            [
                'name' => '[Board S2] If the product of zeroes of ax² − 6x − 6 is 4, find a.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−6/a = 4 ⇒ a = −3/2.',
                'options' => [
                    ['−3/2', true],
                    ['3/2', false],
                    ['−2/3', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S2] If α, β are zeroes of x² − x − 4, find 1/α + 1/β − αβ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α + β = 1, αβ = −4 → −1/4 − (−4) = 15/4.',
                'options' => [
                    ['15/4', true],
                    ['−15/4', false],
                    ['17/4', false],
                    ['−17/4', false],
                ],
            ],
            [
                'name' => '[Board S2] If one zero of (a² + 9)x² + 13x + 6a is reciprocal of the other, find a.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6a/(a² + 9) = 1 ⇒ (a − 3)² = 0 ⇒ a = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['9', false],
                    ['6', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] For p(x) = 2x³ − 5x² − 14x + 8 with zeroes 4, −2, 1/2, verify α+β+γ, αβ+βγ+γα, and αβγ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'α+β+γ = 5/2; αβ+βγ+γα = −7; αβγ = −4.',
                'options' => [
                    ['5/2, −7, and −4', true],
                    ['−5/2, 7, and 4', false],
                    ['5/2, 7, and −4', false],
                    ['3, −7, and 4', false],
                ],
            ],
            [
                'name' => '[Board S2] Find zeroes of 8x² − 22x + 15 and verify sum and product.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(4x − 5)(2x − 3) = 0 → 5/4, 3/2; sum = 11/4, product = 15/8.',
                'options' => [
                    ['Zeroes: 5/4, 3/2; sum = 11/4, product = 15/8', true],
                    ['Zeroes: −5/4, −3/2; sum = −11/4, product = 15/8', false],
                    ['Zeroes: 5/2, 3/4; sum = 13/4, product = 15/8', false],
                    ['Zeroes: 5/4, 3/2; sum = 15/8, product = 11/4', false],
                ],
            ],
            [
                'name' => '[Board S2] If α, β are zeroes of x² − 5x + 6, find a quadratic polynomial with zeroes α + 1 and β + 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Zeroes are 2, 3 → new zeroes 3, 4 → x² − 7x + 12.',
                'options' => [
                    ['x² − 7x + 12', true],
                    ['x² + 7x + 12', false],
                    ['x² − 5x + 12', false],
                    ['x² − 7x + 6', false],
                ],
            ],
            [
                'name' => '[Board S2] If the sum of squares of zeroes of x² − 8x + k is 40, find k.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '64 − 2k = 40 ⇒ k = 12.',
                'options' => [
                    ['12', true],
                    ['24', false],
                    ['−12', false],
                    ['16', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 — Fountain Arc: Water jet follows y = −x² + 4x − 3. Find (i) opening direction, (ii) zeroes, (iii) y at x = 2.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = −1 < 0 (downwards); zeroes 1 and 3; y(2) = 1.',
                'options' => [
                    ['(i) downwards, (ii) 1 and 3, (iii) 1', true],
                    ['(i) upwards, (ii) 1 and 3, (iii) 1', false],
                    ['(i) downwards, (ii) −1 and −3, (iii) −15', false],
                    ['(i) downwards, (ii) 1 and 3, (iii) 3', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 — Cubic Table (Table 2.2): For y = x³ − 4x, find (i) y(−1), (ii) y(1), (iii) zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'y(−1) = 3; y(1) = −3; zeroes −2, 0, 2.',
                'options' => [
                    ['(i) 3, (ii) −3, (iii) −2, 0, 2', true],
                    ['(i) −3, (ii) 3, (iii) −2, 0, 2', false],
                    ['(i) 3, (ii) −3, (iii) −4, 0, 4', false],
                    ['(i) 5, (ii) −5, (iii) −1, 0, 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 — Example 1 Graphs (Fig. 2.9): Find number of zeroes for graphs (i), (ii), (iii), and (vi).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Example 1 solutions: (i) 1, (ii) 2, (iii) 3, (vi) 4.',
                'options' => [
                    ['1, 2, 3, and 4', true],
                    ['0, 1, 2, and 3', false],
                    ['1, 1, 3, and 4', false],
                    ['2, 2, 3, and 4', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Board Set-2', $questionsData);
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
