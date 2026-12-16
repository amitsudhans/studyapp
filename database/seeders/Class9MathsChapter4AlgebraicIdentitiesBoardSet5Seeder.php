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

class Class9MathsChapter4AlgebraicIdentitiesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 4: Exploring Algebraic Identities.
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
                'name' => '[Board S5] What is the value of (a + b)² − (a − b)²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(a² + 2ab + b²) − (a² − 2ab + b²) = 4ab.',
                'options' => [
                    ['4ab', true],
                    ['2ab', false],
                    ['2(a² + b²)', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of (a + b)² + (a − b)²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(a² + 2ab + b²) + (a² − 2ab + b²) = 2(a² + b²).',
                'options' => [
                    ['2(a² + b²)', true],
                    ['4ab', false],
                    ['a² + b²', false],
                    ['2a² − 2b²', false],
                ],
            ],
            [
                'name' => '[Board S5] Using (a + b)(a − b), evaluate 103 × 97.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(100 + 3)(100 − 3) = 10000 − 9 = 9991.',
                'options' => [
                    ['9991', true],
                    ['9997', false],
                    ['9981', false],
                    ['10009', false],
                ],
            ],
            [
                'name' => '[Board S5] Expand (ax + b)(cx + d) (Chapter Summary):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: (ax + b)(cx + d) = acx² + (ad + bc)x + bd.',
                'options' => [
                    ['acx² + (ad + bc)x + bd', true],
                    ['acx² + (ab + cd)x + bd', false],
                    ['(a + c)x² + (ad + bc)x + bd', false],
                    ['acx² + bdx + ad', false],
                ],
            ],
            [
                'name' => '[Board S5] In the factorisation of x² + 7x + 12 (Example 10), which pair (a, b) satisfies both a + b = 7 and ab = 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 + 4 = 7 and 3 × 4 = 12.',
                'options' => [
                    ['3 and 4', true],
                    ['2 and 6', false],
                    ['1 and 12', false],
                    ['2 and 5', false],
                ],
            ],
            [
                'name' => '[Board S5] Which pair (a, b) satisfies both a + b = −5 and ab = 6 (Example 12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−2) + (−3) = −5 and (−2)(−3) = 6.',
                'options' => [
                    ['−2 and −3', true],
                    ['2 and 3', false],
                    ['−6 and 1', false],
                    ['6 and −1', false],
                ],
            ],
            [
                'name' => '[Board S5] In the algebraic identity (a + b)³ = a³ + 3a²b + 3ab² + b³, how many terms appear on the RHS?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 4 terms: a³, 3a²b, 3ab², and b³.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['2', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] If x = 1 and y = 1, what is the value of x³ + y³?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1³ + 1³ = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['8', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the coefficient of xy in the expansion of (3x − 4y)²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(3x)(−4y) = −24xy ⇒ coefficient is −24.',
                'options' => [
                    ['−24', true],
                    ['24', false],
                    ['−12', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate (99)² using (a − b)²:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(100 − 1)² = 10000 − 200 + 1 = 9801.',
                'options' => [
                    ['9801', true],
                    ['9901', false],
                    ['9899', false],
                    ['9799', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate (101)² using (a + b)²:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(100 + 1)² = 10000 + 200 + 1 = 10201.',
                'options' => [
                    ['10201', true],
                    ['10101', false],
                    ['10001', false],
                    ['10200', false],
                ],
            ],
            [
                'name' => '[Board S5] Factor x² − 16:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 4² = (x + 4)(x − 4).',
                'options' => [
                    ['(x + 4)(x − 4)', true],
                    ['(x − 4)²', false],
                    ['(x + 4)²', false],
                    ['(x + 8)(x − 2)', false],
                ],
            ],
            [
                'name' => '[Board S5] Factor 25x² − 1:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5x)² − 1² = (5x + 1)(5x − 1).',
                'options' => [
                    ['(5x + 1)(5x − 1)', true],
                    ['(5x − 1)²', false],
                    ['(25x + 1)(x − 1)', false],
                    ['(5x + 1)²', false],
                ],
            ],
            [
                'name' => '[Board S5] Expand (x + 1)³:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x³ + 3x² + 3x + 1.',
                'options' => [
                    ['x³ + 3x² + 3x + 1', true],
                    ['x³ + x² + x + 1', false],
                    ['x³ + 1', false],
                    ['x³ − 3x² + 3x − 1', false],
                ],
            ],
            [
                'name' => '[Board S5] Expand (x − 1)³:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x³ − 3x² + 3x − 1.',
                'options' => [
                    ['x³ − 3x² + 3x − 1', true],
                    ['x³ + 3x² + 3x + 1', false],
                    ['x³ − 1', false],
                    ['x³ − 3x² − 3x − 1', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate 10³ − 9³ using x³ − y³:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10 − 9)(100 + 90 + 81) = 1 × 271 = 271.',
                'options' => [
                    ['271', true],
                    ['261', false],
                    ['281', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 8³ + 2³?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(8 + 2)(64 − 16 + 4) = 10 × 52 = 520.',
                'options' => [
                    ['520', true],
                    ['512', false],
                    ['1000', false],
                    ['540', false],
                ],
            ],
            [
                'name' => '[Board S5] In the factorisation of x² + 5x + 6, the two factors are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 + 3 = 5 and 2 × 3 = 6 ⇒ (x + 2)(x + 3).',
                'options' => [
                    ['(x + 2)(x + 3)', true],
                    ['(x + 1)(x + 6)', false],
                    ['(x − 2)(x − 3)', false],
                    ['(x + 2)(x − 3)', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): (x − y) is a factor of x⁵ − y⁵. Reason (R): Substituting x = y into x⁵ − y⁵ gives y⁵ − y⁵ = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Think and Reflect p. 85).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): (a + b)² is equal to a² + b² for all non-zero real numbers a and b. Reason (R): (a + b)² = a² + 2ab + b².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (when a, b ≠ 0, 2ab ≠ 0 so (a + b)² ≠ a² + b²). R is true.',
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
                'name' => '[Board S5] If x + 1/x = 5, find the value of x² + 1/x².',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x + 1/x)² = x² + 2 + 1/x² = 25 ⇒ x² + 1/x² = 23.',
                'options' => [
                    ['23', true],
                    ['25', false],
                    ['27', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S5] If x − 1/x = 4, find the value of x² + 1/x².',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 1/x)² = x² − 2 + 1/x² = 16 ⇒ x² + 1/x² = 18.',
                'options' => [
                    ['18', true],
                    ['14', false],
                    ['16', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate (75)² using Śhrīdharāchārya’s identity a² = (a + b)(a − b) + b².',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(75 + 5)(75 − 5) + 5² = 80 × 70 + 25 = 5625.',
                'options' => [
                    ['5625', true],
                    ['5605', false],
                    ['4925', false],
                    ['6425', false],
                ],
            ],
            [
                'name' => '[Board S5] Factor 4x² − 12x + 9 completely.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2x)² − 2(2x)(3) + 3² = (2x − 3)².',
                'options' => [
                    ['(2x − 3)²', true],
                    ['(2x + 3)²', false],
                    ['(2x − 3)(2x + 3)', false],
                    ['(4x − 3)²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the product (x + 8)(x − 5) using (x + a)(x + b).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x² + (8 − 5)x + (8)(−5) = x² + 3x − 40.',
                'options' => [
                    ['x² + 3x − 40', true],
                    ['x² − 3x − 40', false],
                    ['x² + 3x + 40', false],
                    ['x² + 13x − 40', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] If x + 1/x = 3, find the value of x³ + 1/x³.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x + 1/x)³ = x³ + 1/x³ + 3(x + 1/x) ⇒ 27 = x³ + 1/x³ + 9 ⇒ x³ + 1/x³ = 18.',
                'options' => [
                    ['18', true],
                    ['27', false],
                    ['24', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S5] If a + b + c = 9 and ab + bc + ca = 26, find a² + b² + c².',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a + b + c)² = a² + b² + c² + 2(ab + bc + ca) ⇒ 81 = a² + b² + c² + 52 ⇒ a² + b² + c² = 29.',
                'options' => [
                    ['29', true],
                    ['55', false],
                    ['39', false],
                    ['19', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate (−12)³ + (7)³ + (5)³ without actually calculating the cubes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since −12 + 7 + 5 = 0, (−12)³ + 7³ + 5³ = 3(−12)(7)(5) = −1260.',
                'options' => [
                    ['−1260', true],
                    ['1260', false],
                    ['−420', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] Factor 8x³ + 27y³ completely.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x)³ + (3y)³ = (2x + 3y)(4x² − 6xy + 9y²).',
                'options' => [
                    ['(2x + 3y)(4x² − 6xy + 9y²)', true],
                    ['(2x + 3y)(4x² + 6xy + 9y²)', false],
                    ['(2x − 3y)(4x² + 6xy + 9y²)', false],
                    ['(2x + 3y)³', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (x² − 9) / (x² + 6x + 9), assuming x ≠ −3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '[(x − 3)(x + 3)] / (x + 3)² = (x − 3) / (x + 3).',
                'options' => [
                    ['(x − 3) / (x + 3)', true],
                    ['(x + 3) / (x − 3)', false],
                    ['(x − 9) / (x + 9)', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] Factor 2x² + 7x + 6 completely.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x² + 4x + 3x + 6 = 2x(x + 2) + 3(x + 2) = (x + 2)(2x + 3).',
                'options' => [
                    ['(x + 2)(2x + 3)', true],
                    ['(x + 3)(2x + 2)', false],
                    ['(x − 2)(2x − 3)', false],
                    ['(x + 6)(2x + 1)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Evaluate (−299)³ using a suitable identity (End-of-Chapter Ex Q2viii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '−(300 − 1)³ = −[27000000 − 3(90000)(1) + 3(300)(1) − 1] = −[27000000 − 270000 + 900 − 1] = −26730899.',
                'options' => [
                    ['−26730899', true],
                    ['26730899', false],
                    ['−26730901', false],
                    ['−26729899', false],
                ],
            ],
            [
                'name' => '[Board S5] Expand (7k/2 − 2m/3)³ (End-of-Chapter Ex Q1ix).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(343/8)k³ − 3(49/4)k²(2m/3) + 3(7k/2)(4m²/9) − (8/27)m³ = (343/8)k³ − (49/2)k²m + (14/3)km² − (8/27)m³.',
                'options' => [
                    ['(343/8)k³ − (49/2)k²m + (14/3)km² − (8/27)m³', true],
                    ['(343/8)k³ + (49/2)k²m + (14/3)km² + (8/27)m³', false],
                    ['(343/8)k³ − (49/4)k²m + (14/9)km² − (8/27)m³', false],
                    ['(49/4)k³ − (49/2)k²m + (14/3)km² − (4/9)m³', false],
                ],
            ],
            [
                'name' => '[Board S5] Factor 9x³ − (8/3)y³ + z³/3 + 6xyz (End-of-Chapter Ex Q3ix).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Factor out 1/3: (1/3)[27x³ − 8y³ + z³ + 18xyz] = (1/3)[(3x)³ + (−2y)³ + z³ − 3(3x)(−2y)(z)] = (1/3)(3x − 2y + z)(9x² + 4y² + z² + 6xy + 2yz − 3xz).',
                'options' => [
                    ['(1/3)(3x − 2y + z)(9x² + 4y² + z² + 6xy + 2yz − 3xz)', true],
                    ['(3x − 2y + z)(9x² + 4y² + z² + 6xy + 2yz − 3xz)', false],
                    ['(1/3)(3x + 2y + z)(9x² + 4y² + z² − 6xy − 2yz − 3xz)', false],
                    ['(1/3)(3x − 2y − z)(9x² + 4y² + z² + 6xy − 2yz + 3xz)', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (x³ − y³) / (x² − y²) × (x + y) / (x² + xy + y²), assuming denominators ≠ 0.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '[(x − y)(x² + xy + y²) / ((x − y)(x + y))] × [(x + y) / (x² + xy + y²)] = 1.',
                'options' => [
                    ['1', true],
                    ['x + y', false],
                    ['x − y', false],
                    ['(x − y) / (x + y)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Four Consecutive Squares Pattern, Think and Reflect p. 69): Consider any four consecutive square numbers (n)²,(n+1)²,(n+2)²,(n+3)². Evaluate [(n+3)² − (n+2)²] − [(n+1)² − n²].',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(2n + 5) − (2n + 1) = 4 (always a constant!).',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Square Garden Expansion): A square garden has side a metres. Each side is increased by b metres. How much does the area increase?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(a + b)² − a² = 2ab + b² sq. metres.',
                'options' => [
                    ['2ab + b² sq. metres', true],
                    ['b² sq. metres', false],
                    ['2ab sq. metres', false],
                    ['a² + b² sq. metres', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Cube Model of (a + b)³, Fig. 4.10): For a = 5 and b = 2, find the total volume of the six cuboids (3a²b + 3ab²) inside the cube of edge (5 + 2) = 7.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '3(25)(2) + 3(5)(4) = 150 + 60 = 210 (check: 5³ + 2³ + 210 = 125 + 8 + 210 = 343 = 7³).',
                'options' => [
                    ['210', true],
                    ['343', false],
                    ['133', false],
                    ['150', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Exploring Algebraic Identities, Board Set-5', $questionsData);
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
