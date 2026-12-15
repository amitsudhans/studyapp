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

class Class10MathsChapter2PolynomialsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 2: Polynomials.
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
                'name' => '[Board S3] The degree of the constant polynomial 12 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 = 12x⁰ has degree 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['12', false],
                    ['undefined', false],
                ],
            ],
            [
                'name' => '[Board S3] The degree of the zero polynomial is:',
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
                'name' => '[Board S3] Which of these is a linear polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y + √2 has degree 1 (linear).',
                'options' => [
                    ['y + √2', true],
                    ['2x + 5 − x²', false],
                    ['x³ + 1', false],
                    ['y² − 2', false],
                ],
            ],
            [
                'name' => '[Board S3] The zero of p(x) = 3x − 12 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3x − 12 = 0 ⇒ x = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['1/4', false],
                    ['−1/4', false],
                ],
            ],
            [
                'name' => '[Board S3] If the zeroes of a quadratic polynomial are equal and opposite, then the coefficient of x (b) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'α + (−α) = −b/a = 0 ⇒ b = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['a', false],
                ],
            ],
            [
                'name' => '[Board S3] A cubic polynomial can have at most how many zeroes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Degree 3 ⇒ at most 3 zeroes.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S3] If y = p(x) cuts the x-axis at 4 points, the minimum degree of p(x) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At least 4 zeroes requires degree ≥ 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] Sum of zeroes of 5x² − 10x + 7 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−(−10)/5 = 2.',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['7/5', false],
                    ['−7/5', false],
                ],
            ],
            [
                'name' => '[Board S3] Product of zeroes of 4x² − 3x − 12 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'c/a = −12/4 = −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['3/4', false],
                    ['−3/4', false],
                ],
            ],
            [
                'name' => '[Board S3] Zeroes of p(x) = x² − 25 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 5 and x = −5.',
                'options' => [
                    ['5 and −5', true],
                    ['25 and −25', false],
                    ['0 and 5', false],
                    ['1 and −25', false],
                ],
            ],
            [
                'name' => '[Board S3] If 2 is a zero of x² − 6x + k, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 − 12 + k = 0 ⇒ k = 8.',
                'options' => [
                    ['8', true],
                    ['−8', false],
                    ['6', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S3] Value of p(x) = x³ − 2x + 1 at x = 1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 2 + 1 = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] A quadratic polynomial with sum = 1 and product = 1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − x + 1 (Ex 2.2 Q2(iv)).',
                'options' => [
                    ['x² − x + 1', true],
                    ['x² + x + 1', false],
                    ['x² − x − 1', false],
                    ['x² + x − 1', false],
                ],
            ],
            [
                'name' => '[Board S3] For y = x³ (Fig. 2.7), the only zero is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x³ = 0 ⇒ x = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] For ax³ + bx² + cx + d, αβ + βγ + γα equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sum of products taken two at a time is c/a.',
                'options' => [
                    ['c/a', true],
                    ['−b/a', false],
                    ['−d/a', false],
                    ['−c/a', false],
                ],
            ],
            [
                'name' => '[Board S3] Zeroes of 3t² + 12t are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3t(t + 4) = 0 → 0 and −4.',
                'options' => [
                    ['0 and −4', true],
                    ['0 and 4', false],
                    ['3 and −12', false],
                    ['−3 and −4', false],
                ],
            ],
            [
                'name' => '[Board S3] If α, β are zeroes of x² − 4x + 1, then 1/α + 1/β equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(α+β)/(αβ) = 4/1 = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['1/4', false],
                    ['−1/4', false],
                ],
            ],
            [
                'name' => '[Board S3] In p(x) = x² − 7x + 12, the zeroes are:',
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
                'name' => '[Board S3] Assertion (A): p(x) = (x − 2)² touches the x-axis at exactly one point (2, 0). Reason (R): It has two equal zeroes, both equal to 2.',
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
                'name' => '[Board S3] Assertion (A): A linear polynomial has at most 2 zeroes. Reason (R): The graph of a linear polynomial ax + b (a ≠ 0) is a straight line intersecting the x-axis at exactly one point.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A linear polynomial has *exactly 1* zero (not at most 2). Technically "at most 2" is weak/false in exam convention; here R is true and states the exact fact (exactly 1 zero).',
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
                'name' => '[Board S3] Find the zeroes of p(x) = x² − 5x + 6.',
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
                'name' => '[Board S3] Find a quadratic polynomial with sum = −2 and product = −8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² + 2x − 8.',
                'options' => [
                    ['x² + 2x − 8', true],
                    ['x² − 2x − 8', false],
                    ['x² + 2x + 8', false],
                    ['x² − 8x + 2', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the point where y = 4x − 8 cuts the x-axis.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4x − 8 = 0 ⇒ x = 2 → (2, 0).',
                'options' => [
                    ['(2, 0)', true],
                    ['(0, −8)', false],
                    ['(−2, 0)', false],
                    ['(0, 2)', false],
                ],
            ],
            [
                'name' => '[Board S3] If α, β are zeroes of x² − 3x + 2, find α² + β².',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Zeroes 1, 2 → 1 + 4 = 5.',
                'options' => [
                    ['5', true],
                    ['9', false],
                    ['7', false],
                    ['13', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate p(x) = 2x³ − x² + 3x − 1 at x = −1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '−2 − 1 − 3 − 1 = −7.',
                'options' => [
                    ['−7', true],
                    ['−5', false],
                    ['5', false],
                    ['−3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find zeroes of 2x² + 7x + 3 and state sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x + 1)(x + 3) = 0 → −1/2, −3; sum = −7/2, product = 3/2.',
                'options' => [
                    ['Zeroes: −1/2, −3; sum = −7/2, product = 3/2', true],
                    ['Zeroes: 1/2, 3; sum = 7/2, product = 3/2', false],
                    ['Zeroes: −1/2, 3; sum = 5/2, product = −3/2', false],
                    ['Zeroes: −2, −3/2; sum = −7/2, product = 3', false],
                ],
            ],
            [
                'name' => '[Board S3] Find zeroes of 9x² − 6x + 1 and state sum and product.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x − 1)² = 0 → 1/3, 1/3; sum = 2/3, product = 1/9.',
                'options' => [
                    ['Zeroes: 1/3, 1/3; sum = 2/3, product = 1/9', true],
                    ['Zeroes: −1/3, −1/3; sum = −2/3, product = 1/9', false],
                    ['Zeroes: 1/3, −1/3; sum = 0, product = −1/9', false],
                    ['Zeroes: 3, 3; sum = 6, product = 9', false],
                ],
            ],
            [
                'name' => '[Board S3] Find a quadratic polynomial whose zeroes are 3 + √2 and 3 − √2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 6, product = 7 → x² − 6x + 7.',
                'options' => [
                    ['x² − 6x + 7', true],
                    ['x² + 6x + 7', false],
                    ['x² − 6x − 7', false],
                    ['x² − 7x + 6', false],
                ],
            ],
            [
                'name' => '[Board S3] If α, β are zeroes of x² − 5x + 4, find α³ + β³.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Zeroes 1, 4 → 1 + 64 = 65.',
                'options' => [
                    ['65', true],
                    ['25', false],
                    ['17', false],
                    ['125', false],
                ],
            ],
            [
                'name' => '[Board S3] If one zero of 2x² − 3x + k is twice the other, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3α = 3/2 ⇒ α = 1/2, 2α = 1 ⇒ k/2 = 1/2 ⇒ k = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['−1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] If α − β = 4 and α, β are zeroes of x² − 8x + k, find k.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'α = 6, β = 2 ⇒ k = 12.',
                'options' => [
                    ['12', true],
                    ['16', false],
                    ['−12', false],
                    ['8', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Find zeroes of 6x² − 13x + 6 and verify sum and product.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(3x − 2)(2x − 3) = 0 → 2/3, 3/2; sum = 13/6, product = 1.',
                'options' => [
                    ['Zeroes: 2/3, 3/2; sum = 13/6, product = 1', true],
                    ['Zeroes: −2/3, −3/2; sum = −13/6, product = 1', false],
                    ['Zeroes: 1/3, 3; sum = 10/3, product = 1', false],
                    ['Zeroes: 2/3, 3/2; sum = 1, product = 13/6', false],
                ],
            ],
            [
                'name' => '[Board S3] Find a cubic polynomial with zeroes 2, 1, and −3 (k = 1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum = 0, pairwise sum = −7, product = −6 → x³ − 7x + 6.',
                'options' => [
                    ['x³ − 7x + 6', true],
                    ['x³ + 7x − 6', false],
                    ['x³ − 7x − 6', false],
                    ['x³ − x² − 7x + 6', false],
                ],
            ],
            [
                'name' => '[Board S3] If zeroes of x³ − 6x² + 11x − 6 are a − b, a, a + b, find a and b.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3a = 6 ⇒ a = 2; 2(4 − b²) = 6 ⇒ b² = 1 ⇒ b = ±1.',
                'options' => [
                    ['a = 2, b = ±1', true],
                    ['a = −2, b = ±1', false],
                    ['a = 2, b = ±2', false],
                    ['a = 3, b = ±1', false],
                ],
            ],
            [
                'name' => '[Board S3] If sum of squares of zeroes of x² − 10x + k is 52, find k.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '100 − 2k = 52 ⇒ k = 24.',
                'options' => [
                    ['24', true],
                    ['48', false],
                    ['−24', false],
                    ['12', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 — Cricket Ball Arc: Height h(x) = −x² + 8x − 12. Find (i) opening direction, (ii) zeroes, (iii) h(4).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Downwards; zeroes 2 and 6; h(4) = 4.',
                'options' => [
                    ['(i) downwards, (ii) 2 and 6, (iii) 4', true],
                    ['(i) upwards, (ii) 2 and 6, (iii) 4', false],
                    ['(i) downwards, (ii) −2 and −6, (iii) 12', false],
                    ['(i) downwards, (ii) 2 and 6, (iii) 8', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 — Cubic Root Study: For p(x) = x³ − 4x² + x + 6 (zeroes −1, 2, 3), find (i) α + β + γ, (ii) αβ + βγ + γα, (iii) αβγ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Sum = 4; pairwise sum = 1; product = −6.',
                'options' => [
                    ['(i) 4, (ii) 1, (iii) −6', true],
                    ['(i) −4, (ii) −1, (iii) 6', false],
                    ['(i) 4, (ii) −1, (iii) −6', false],
                    ['(i) 1, (ii) 4, (iii) −6', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 — Opposite Zeroes: x² + (k − 4)x − 9 has equal and opposite zeroes. Find (i) sum of zeroes, (ii) k, (iii) both zeroes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Sum = 0 ⇒ k = 4; x² − 9 = 0 → −3 and 3.',
                'options' => [
                    ['(i) 0, (ii) k = 4, (iii) −3 and 3', true],
                    ['(i) 0, (ii) k = −4, (iii) −9 and 9', false],
                    ['(i) 4, (ii) k = 4, (iii) −3 and 3', false],
                    ['(i) 0, (ii) k = 9, (iii) −3 and 3', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Polynomials, Board Set-3', $questionsData);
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
