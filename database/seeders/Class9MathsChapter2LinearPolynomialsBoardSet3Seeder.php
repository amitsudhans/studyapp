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

class Class9MathsChapter2LinearPolynomialsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 2: Introduction to Linear Polynomials.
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
                'name' => 'Chapter 2: Introduction to Linear Polynomials',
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
                'name' => '[Board S3] Which of the following is a linear polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5x − 7 has degree 1.',
                'options' => [
                    ['5x − 7', true],
                    ['x² + 3', false],
                    ['x³ − 1', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S3] The degree of the polynomial 8 − 3x + x² − 5x³ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Highest power of x is 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] In the polynomial 7x − 4, the slope of its graph y = 7x − 4 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 7.',
                'options' => [
                    ['7', true],
                    ['−4', false],
                    ['4', false],
                    ['−7', false],
                ],
            ],
            [
                'name' => '[Board S3] In the graph of y = −2x + 6, the y-intercept is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'b = 6.',
                'options' => [
                    ['6', true],
                    ['−2', false],
                    ['3', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => '[Board S3] Which line is parallel to y = 4x − 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Same slope a = 4 → y = 4x + 9.',
                'options' => [
                    ['y = 4x + 9', true],
                    ['y = −4x − 1', false],
                    ['y = x + 4', false],
                    ['y = (1/4)x − 1', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of p(x) = 3x + 5 when x = −2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3(−2) + 5 = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−11', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S3] For the linear pattern 4, 9, 14, 19, …, the constant difference is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 − 4 = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following lines passes through the origin (0, 0)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = ax has b = 0 → y = −5x.',
                'options' => [
                    ['y = −5x', true],
                    ['y = −5x + 1', false],
                    ['y = x − 5', false],
                    ['y = 5x − 2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the x-intercept of the line y = 2x − 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set y = 0 → 2x − 8 = 0 → x = 4 → (4, 0).',
                'options' => [
                    ['(4, 0)', true],
                    ['(0, −8)', false],
                    ['(−4, 0)', false],
                    ['(8, 0)', false],
                ],
            ],
            [
                'name' => '[Board S3] The mobile phone value starts at ₹10,000 and drops by ₹800 per year (Ex Set 2.4 Q2). This models:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Constant decrease → linear decay.',
                'options' => [
                    ['Linear decay', true],
                    ['Linear growth', false],
                    ['Quadratic growth', false],
                    ['Constant function', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the coefficient of y² in 6y³ − 7y² + 2y − 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−7.',
                'options' => [
                    ['−7', true],
                    ['7', false],
                    ['6', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] A straight line with positive slope slants:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rising from left to right.',
                'options' => [
                    ['Upwards from left to right', true],
                    ['Downwards from left to right', false],
                    ['Horizontally', false],
                    ['Vertically', false],
                ],
            ],
            [
                'name' => '[Board S3] Which polynomial has degree 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Any non-zero constant, e.g., 12.',
                'options' => [
                    ['12', true],
                    ['x', false],
                    ['x + 1', false],
                    ['x²', false],
                ],
            ],
            [
                'name' => '[Board S3] If 3x + 7 = 22, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3x = 15 → x = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S3] The constant term of 3x + 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['5', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] In the line y = x, what is the slope?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['−1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] A rectangle has length 13 cm and breadth b cm (Ex Set 2.3 Q3). The linear pattern for its area is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area = 13b.',
                'options' => [
                    ['13b', true],
                    ['13 + b', false],
                    ['26 + 2b', false],
                    ['13b²', false],
                ],
            ],
            [
                'name' => '[Board S3] If y = 5x + b passes through (2, 13), then b is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 = 10 + b → b = 3.',
                'options' => [
                    ['3', true],
                    ['5', false],
                    ['2', false],
                    ['−3', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Every line of the form y = ax passes through (0, 0). Reason (R): Substituting x = 0 yields y = a(0) = 0.',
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
                'name' => '[Board S3] Assertion (A): The polynomial 4x² − 3x + 1 is a linear polynomial. Reason (R): A linear polynomial has degree 1.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (degree is 2, so it is quadratic). R is true.',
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
                'name' => '[Board S3] Find the value of p(x) = 4x − 7 at x = 3 and x = −2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'p(3) = 12 − 7 = 5; p(−2) = −8 − 7 = −15.',
                'options' => [
                    ['5 and −15', true],
                    ['5 and −1', false],
                    ['19 and −15', false],
                    ['−5 and 15', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the slope and y-intercept of 3y = 9x − 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = 3x − 4 → slope = 3, y-intercept = −4.',
                'options' => [
                    ['Slope = 3, y-intercept = −4', true],
                    ['Slope = 9, y-intercept = −12', false],
                    ['Slope = 3, y-intercept = 4', false],
                    ['Slope = −3, y-intercept = −4', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve the linear equation: 4(x − 2) = 2x + 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4x − 8 = 2x + 6 → 2x = 14 → x = 7.',
                'options' => [
                    ['x = 7', true],
                    ['x = 6', false],
                    ['x = 5', false],
                    ['x = −1', false],
                ],
            ],
            [
                'name' => '[Board S3] Write the nth term linear rule for the sequence 7, 11, 15, 19, …',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Difference = 4; for n = 1, 4(1) + 3 = 7 → 4n + 3.',
                'options' => [
                    ['4n + 3', true],
                    ['4n − 3', false],
                    ['3n + 4', false],
                    ['7n + 4', false],
                ],
            ],
            [
                'name' => '[Board S3] Check whether the point (3, 10) lies on the line y = 3x + 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'RHS = 3(3) + 1 = 10 = LHS → Yes.',
                'options' => [
                    ['Yes, it lies on the line', true],
                    ['No, it does not lie on the line', false],
                    ['It lies on the x-axis only', false],
                    ['Cannot be determined', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] The sum of three consecutive integers is 72. Find the three integers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + (x+1) + (x+2) = 72 → 3x = 69 → x = 23. Integers: 23, 24, 25.',
                'options' => [
                    ['23, 24, 25', true],
                    ['22, 23, 24', false],
                    ['24, 25, 26', false],
                    ['21, 24, 27', false],
                ],
            ],
            [
                'name' => '[Board S3] A mobile phone bought for ₹10,000 depreciates by ₹800 every year (Ex Set 2.4 Q2). Find its value after 3 years and write v(t).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'v(t) = 10000 − 800t. v(3) = 10000 − 2400 = ₹7600.',
                'options' => [
                    ['v(t) = 10000 − 800t; ₹7600', true],
                    ['v(t) = 10000 − 800t; ₹7200', false],
                    ['v(t) = 10000 + 800t; ₹12400', false],
                    ['v(t) = 10000 − 800t; ₹8400', false],
                ],
            ],
            [
                'name' => '[Board S3] The initial population of a village is 750 and grows by 50 people per year (Ex Set 2.4 Q3). Write P(t) and find population after 6 years.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(t) = 750 + 50t. P(6) = 750 + 300 = 1050.',
                'options' => [
                    ['P(t) = 750 + 50t; 1050', true],
                    ['P(t) = 750 + 50t; 1000', false],
                    ['P(t) = 750 − 50t; 450', false],
                    ['P(t) = 750 + 50t; 1100', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the coordinates where the line y = −2x + 6 cuts the x-axis and y-axis.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'y-axis (x=0): (0, 6). x-axis (y=0): 2x = 6 → (3, 0).',
                'options' => [
                    ['(3, 0) and (0, 6)', true],
                    ['(6, 0) and (0, 3)', false],
                    ['(−3, 0) and (0, 6)', false],
                    ['(3, 0) and (0, −6)', false],
                ],
            ],
            [
                'name' => '[Board S3] A father is 4 times as old as his son. In 10 years, he will be twice as old as his son. Find their present ages.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4x + 10 = 2(x + 10) → 2x = 10 → x = 5. Ages: 5 and 20 years.',
                'options' => [
                    ['5 and 20 years', true],
                    ['6 and 24 years', false],
                    ['4 and 16 years', false],
                    ['8 and 32 years', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the linear function y = ax + b that passes through (2, 7) and (5, 16).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = (16 − 7)/(5 − 2) = 3; b = 7 − 6 = 1 → y = 3x + 1.',
                'options' => [
                    ['y = 3x + 1', true],
                    ['y = 3x − 1', false],
                    ['y = 2x + 3', false],
                    ['y = 4x − 1', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Temperature in °C and °F obeys °C = a °F + b (Ex Set 2.5 Q3). Given 0 °C = 32 °F and 100 °C = 212 °F, find a, b, and °C when °F = 68.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '180a = 100 → a = 5/9. 0 = (5/9)(32) + b → b = −160/9. For 68 °F: (5/9)(68 − 32) = (5/9)(36) = 20 °C.',
                'options' => [
                    ['a = 5/9, b = −160/9; 20 °C', true],
                    ['a = 9/5, b = 32; 20 °C', false],
                    ['a = 5/9, b = −160/9; 25 °C', false],
                    ['a = 5/9, b = −32; 20 °C', false],
                ],
            ],
            [
                'name' => '[Board S3] The linear polynomial p(x) passes through (0, −3) and (4, 9). Find p(x), its x-intercept, and a parallel line q(x) passing through (2, 10).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a = 12/4 = 3, b = −3 → p(x) = 3x − 3. x-intercept: (1, 0). q(x): 10 = 6 + d → d = 4 → q(x) = 3x + 4.',
                'options' => [
                    ['p(x) = 3x − 3, (1, 0), q(x) = 3x + 4', true],
                    ['p(x) = 3x + 3, (−1, 0), q(x) = 3x + 4', false],
                    ['p(x) = 3x − 3, (1, 0), q(x) = 3x − 4', false],
                    ['p(x) = 2x − 3, (1.5, 0), q(x) = 2x + 6', false],
                ],
            ],
            [
                'name' => '[Board S3] Work done w = F × d with constant force F = 3 units (Ex Q9). Write the linear equation, find work when d = 2 units and d = 7 units, and identify its slope and y-intercept.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'w = 3d. d=2 → w=6; d=7 → w=21. Slope = 3, y-intercept = 0.',
                'options' => [
                    ['w = 3d; w = 6, 21; slope 3, y-int 0', true],
                    ['w = 3d; w = 5, 10; slope 3, y-int 0', false],
                    ['w = 3d + 1; w = 7, 22; slope 3, y-int 1', false],
                    ['w = d/3; w = 6, 21; slope 1/3, y-int 0', false],
                ],
            ],
            [
                'name' => '[Board S3] A matchstick hexagon pattern has 6, 11, 16, … sticks (rule 5n + 1). Explain whether 200 matchsticks can form a complete stage (Ex Q12), and find how many sticks Stage 20 needs.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5n + 1 = 200 → 5n = 199 → n = 39.8 (not an integer, so No). Stage 20 needs 5(20) + 1 = 101 sticks.',
                'options' => [
                    ['No (n = 39.8 not integer); Stage 20 = 101', true],
                    ['Yes (n = 40); Stage 20 = 101', false],
                    ['No; Stage 20 = 100', false],
                    ['No; Stage 20 = 96', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Water Tank Evaporation): A tank has 2000 L of water and loses 40 L daily due to evaporation. Find: (i) linear decay function W(t), (ii) water left after 15 days, (iii) days until tank is empty.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) W(t) = 2000 − 40t. (ii) 2000 − 600 = 1400 L. (iii) 2000/40 = 50 days.',
                'options' => [
                    ['2000 − 40t, 1400 L, 50 days', true],
                    ['2000 − 40t, 1600 L, 50 days', false],
                    ['2000 − 40t, 1400 L, 40 days', false],
                    ['2000 + 40t, 2600 L, 50 days', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Book Club Membership): A club charges ₹300 registration plus ₹75 per book borrowed. Find: (i) cost formula C(b), (ii) cost for 8 books, (iii) books borrowed for ₹1050.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) C(b) = 300 + 75b. (ii) 300 + 600 = ₹900. (iii) 75b = 750 → b = 10 books.',
                'options' => [
                    ['300 + 75b, ₹900, 10 books', true],
                    ['300 + 75b, ₹975, 10 books', false],
                    ['300 + 75b, ₹900, 12 books', false],
                    ['75 + 300b, ₹900, 10 books', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Parallel Train Tracks): Track 1 follows y = 2x + 3 and Track 2 passes through (0, −4) parallel to Track 1. Find: (i) equation of Track 2, (ii) y-coordinate on Track 2 when x = 5.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Same slope 2, y-intercept −4 → y = 2x − 4. (ii) 2(5) − 4 = 6.',
                'options' => [
                    ['y = 2x − 4 and y = 6', true],
                    ['y = 2x + 4 and y = 14', false],
                    ['y = −2x − 4 and y = −14', false],
                    ['y = 2x − 4 and y = 8', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Linear Polynomials, Board Set-3', $questionsData);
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
