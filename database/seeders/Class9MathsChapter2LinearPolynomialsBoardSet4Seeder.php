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

class Class9MathsChapter2LinearPolynomialsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 2: Introduction to Linear Polynomials.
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
                'name' => '[Board S4] A polynomial of degree 3 is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Cubic polynomial.',
                'options' => [
                    ['Cubic polynomial', true],
                    ['Linear polynomial', false],
                    ['Quadratic polynomial', false],
                    ['Constant polynomial', false],
                ],
            ],
            [
                'name' => '[Board S4] In y = 6x − 5, the value of y when x = 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 − 5 = 7.',
                'options' => [
                    ['7', true],
                    ['17', false],
                    ['−7', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the coefficient of x in the linear polynomial 12 − 9x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−9.',
                'options' => [
                    ['−9', true],
                    ['9', false],
                    ['12', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following lines is parallel to y = −3x + 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Same slope −3 → y = −3x − 7.',
                'options' => [
                    ['y = −3x − 7', true],
                    ['y = 3x + 2', false],
                    ['y = 2x − 3', false],
                    ['y = −x + 2', false],
                ],
            ],
            [
                'name' => '[Board S4] The y-intercept of y = 5x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'b = 0.',
                'options' => [
                    ['0', true],
                    ['5', false],
                    ['1', false],
                    ['−5', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the solution of 5x − 15 = 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['5', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S4] In the input-output machine y = 4x − 1, if the output is 15, the input x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4x − 1 = 15 → 4x = 16 → x = 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following sequences is a linear pattern?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3, 7, 11, 15 has constant difference 4.',
                'options' => [
                    ['3, 7, 11, 15', true],
                    ['1, 4, 9, 16', false],
                    ['2, 4, 8, 16', false],
                    ['1, 1, 2, 3', false],
                ],
            ],
            [
                'name' => '[Board S4] The line y = −x passes through which quadrants?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Quadrants II and IV (plus the origin).',
                'options' => [
                    ['Quadrants II and IV', true],
                    ['Quadrants I and III', false],
                    ['Quadrants I and II', false],
                    ['Quadrants III and IV', false],
                ],
            ],
            [
                'name' => '[Board S4] The line y = x is equally inclined to both coordinate axes with slope:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slope = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['−1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] If 2(x + 3) = 14, then x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x + 3 = 7 → x = 4.',
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['3', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S4] A candle 20 cm tall burns down 2 cm per hour. Its height after t hours is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 − 2t.',
                'options' => [
                    ['20 − 2t', true],
                    ['20 + 2t', false],
                    ['2t − 20', false],
                    ['10 − t', false],
                ],
            ],
            [
                'name' => '[Board S4] The point where y = 4x − 12 intersects the x-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4x = 12 → x = 3 → (3, 0).',
                'options' => [
                    ['(3, 0)', true],
                    ['(0, −12)', false],
                    ['(−3, 0)', false],
                    ['(0, 3)', false],
                ],
            ],
            [
                'name' => '[Board S4] In the expression 10x − x² (Example 3), what is the degree?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Degree 2 (quadratic).',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S4] The slope of the line 2y = −8x + 6 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = −4x + 3 → slope = −4.',
                'options' => [
                    ['−4', true],
                    ['−8', false],
                    ['3', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the constant term of 7x + 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.',
                'options' => [
                    ['0', true],
                    ['7', false],
                    ['1', false],
                    ['−7', false],
                ],
            ],
            [
                'name' => '[Board S4] If the side of a square increases by 0.5 cm, its perimeter increases by (Example 4):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 0.5 = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['0.5 cm', false],
                    ['1 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A linear growth graph has a slope that is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Positive (> 0).',
                'options' => [
                    ['Positive', true],
                    ['Negative', false],
                    ['Zero', false],
                    ['Undefined', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): A polynomial of degree 1 has at most one variable power equal to 1. Reason (R): The degree of a univariate polynomial is the highest power of its variable.',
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
                'name' => '[Board S4] Assertion (A): The line y = 2x + 5 passes through the origin (0, 0). Reason (R): A line y = ax + b passes through the origin if and only if b = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (b = 5 ≠ 0, so it passes through (0, 5)). R is true.',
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
                'name' => '[Board S4] Evaluate 6x − 5 at x = 0, x = 2, and x = −1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '−5, 7, −11.',
                'options' => [
                    ['−5, 7, −11', true],
                    ['−5, 7, 1', false],
                    ['5, 7, −11', false],
                    ['−5, 17, −11', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve: 7x − 4 = 3x + 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4x = 16 → x = 4.',
                'options' => [
                    ['x = 4', true],
                    ['x = 3', false],
                    ['x = 2', false],
                    ['x = 5', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the slope and y-intercept of 4y + 8x = 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = −2x + 3 → slope = −2, y-intercept = 3.',
                'options' => [
                    ['Slope = −2, y-intercept = 3', true],
                    ['Slope = 2, y-intercept = 3', false],
                    ['Slope = −8, y-intercept = 12', false],
                    ['Slope = −2, y-intercept = −3', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the nth term rule for the linear pattern 10, 13, 16, 19, …',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3n + 7.',
                'options' => [
                    ['3n + 7', true],
                    ['3n − 7', false],
                    ['7n + 3', false],
                    ['3n + 10', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the linear equation of a line with slope 5 passing through the origin.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = 5x.',
                'options' => [
                    ['y = 5x', true],
                    ['y = x + 5', false],
                    ['y = −5x', false],
                    ['y = 5x + 1', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Two numbers are in the ratio 3:7 and their sum is 80. Find the two numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10k = 80 → k = 8. Numbers: 24 and 56.',
                'options' => [
                    ['24 and 56', true],
                    ['21 and 59', false],
                    ['30 and 50', false],
                    ['18 and 62', false],
                ],
            ],
            [
                'name' => '[Board S4] A candle of length 24 cm burns at 1.5 cm per hour. Write h(t) and find when it will be 9 cm tall.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'h(t) = 24 − 1.5t. 24 − 1.5t = 9 → 1.5t = 15 → t = 10 hours.',
                'options' => [
                    ['h(t) = 24 − 1.5t; 10 hours', true],
                    ['h(t) = 24 − 1.5t; 8 hours', false],
                    ['h(t) = 24 − 1.5t; 12 hours', false],
                    ['h(t) = 24 + 1.5t; 10 hours', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the linear relationship y = ax + b passing through (3, 11) and (6, 20).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = (20−11)/(6−3) = 3; b = 11 − 9 = 2 → y = 3x + 2.',
                'options' => [
                    ['y = 3x + 2', true],
                    ['y = 3x − 2', false],
                    ['y = 2x + 5', false],
                    ['y = 4x − 1', false],
                ],
            ],
            [
                'name' => '[Board S4] The length of a rectangle is 4 cm more than its breadth and its perimeter is 40 cm. Find its dimensions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2(b + b + 4) = 40 → 2b + 4 = 20 → b = 8 cm, l = 12 cm.',
                'options' => [
                    ['Breadth = 8 cm, Length = 12 cm', true],
                    ['Breadth = 7 cm, Length = 13 cm', false],
                    ['Breadth = 6 cm, Length = 14 cm', false],
                    ['Breadth = 9 cm, Length = 11 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the coordinates where the line 2y = 6x − 12 cuts both coordinate axes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'y = 3x − 6. y-axis: (0, −6). x-axis: (2, 0).',
                'options' => [
                    ['(2, 0) and (0, −6)', true],
                    ['(−2, 0) and (0, 6)', false],
                    ['(2, 0) and (0, 6)', false],
                    ['(3, 0) and (0, −6)', false],
                ],
            ],
            [
                'name' => '[Board S4] If 3x − 2 = 4(x − 5), find x and verify.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3x − 2 = 4x − 20 → x = 18.',
                'options' => [
                    ['x = 18', true],
                    ['x = 16', false],
                    ['x = 22', false],
                    ['x = −18', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A taxi service charges a fixed booking fee plus a per-km rate. A 6 km ride costs ₹190 and a 12 km ride costs ₹310. Find the linear equation C(d) and the cost for 20 km.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '6a = 120 → a = 20, b = 190 − 120 = 70. C(d) = 20d + 70. C(20) = 400 + 70 = ₹470.',
                'options' => [
                    ['C(d) = 20d + 70; ₹470', true],
                    ['C(d) = 20d + 70; ₹450', false],
                    ['C(d) = 25d + 40; ₹540', false],
                    ['C(d) = 15d + 100; ₹400', false],
                ],
            ],
            [
                'name' => '[Board S4] A linear polynomial p(x) passes through (1, 6) and (3, 10), and q(x) is parallel to p(x) passing through (0, −5). Find p(x), q(x), and their x-intercepts.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Slope = 2. p(x) = 2x + 4 (x-int: (−2, 0)). q(x) = 2x − 5 (x-int: (2.5, 0)).',
                'options' => [
                    ['p(x) = 2x + 4, q(x) = 2x − 5; (−2, 0) and (2.5, 0)', true],
                    ['p(x) = 2x + 4, q(x) = 2x + 5; (−2, 0) and (−2.5, 0)', false],
                    ['p(x) = 2x + 2, q(x) = 2x − 5; (−1, 0) and (2.5, 0)', false],
                    ['p(x) = 3x + 3, q(x) = 3x − 5; (−1, 0) and (5/3, 0)', false],
                ],
            ],
            [
                'name' => '[Board S4] Priya has ₹200 in coins of ₹5 and ₹10. She has twice as many ₹5 coins as ₹10 coins. Find the number of coins of each denomination and total coins.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let ₹10 coins = x, ₹5 coins = 2x. 10x + 10x = 200 → x = 10. So 10 ten-rupee and 20 five-rupee coins (30 total).',
                'options' => [
                    ['10 of ₹10, 20 of ₹5 (30 total)', true],
                    ['20 of ₹10, 10 of ₹5 (30 total)', false],
                    ['8 of ₹10, 16 of ₹5 (24 total)', false],
                    ['12 of ₹10, 24 of ₹5 (36 total)', false],
                ],
            ],
            [
                'name' => '[Board S4] Consider the family of linear functions f(x) = ax + 2a for a > 0. Find the common point through which all such graphs pass, and evaluate f(3) when a = 4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'f(−2) = −2a + 2a = 0 → common point (−2, 0). When a = 4: f(3) = 4(3) + 8 = 20.',
                'options' => [
                    ['Common point (−2, 0); f(3) = 20', true],
                    ['Common point (2, 0); f(3) = 20', false],
                    ['Common point (−2, 0); f(3) = 12', false],
                    ['Common point (0, 2); f(3) = 14', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Library Late Fine): A library charges ₹20 for the first 3 days late, then ₹5 for each additional day. Find: (i) fine expression for n days (n ≥ 3), (ii) fine for 10 days.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 20 + 5(n − 3) = 5n + 5. (ii) 5(10) + 5 = ₹55.',
                'options' => [
                    ['5n + 5 and ₹55', true],
                    ['5n + 20 and ₹70', false],
                    ['5n − 5 and ₹45', false],
                    ['5n + 5 and ₹50', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Drone Battery Drain): A drone starts with 100% charge and loses 4% every minute of flight. Find: (i) linear decay formula B(t), (ii) minutes until battery reaches 20%.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) B(t) = 100 − 4t. (ii) 100 − 4t = 20 → 4t = 80 → t = 20 min.',
                'options' => [
                    ['B(t) = 100 − 4t and 20 min', true],
                    ['B(t) = 100 − 4t and 25 min', false],
                    ['B(t) = 100 + 4t and 20 min', false],
                    ['B(t) = 100 − 4t and 15 min', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Tree Height Growth): A sapling is 2 m tall and grows 0.4 m per year. Find: (i) height formula H(t), (ii) height after 10 years, (iii) years to reach 8 m.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) H(t) = 2 + 0.4t. (ii) H(10) = 6 m. (iii) 2 + 0.4t = 8 → t = 15 years.',
                'options' => [
                    ['2 + 0.4t, 6 m, 15 years', true],
                    ['2 + 0.4t, 6 m, 20 years', false],
                    ['2 + 0.4t, 5 m, 15 years', false],
                    ['0.4 + 2t, 6 m, 15 years', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Linear Polynomials, Board Set-4', $questionsData);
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
