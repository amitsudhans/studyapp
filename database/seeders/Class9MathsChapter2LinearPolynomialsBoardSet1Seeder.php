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

class Class9MathsChapter2LinearPolynomialsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 2: Introduction to Linear Polynomials.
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
                'name' => '[Board S1] What is the degree of a linear polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.1: A polynomial of degree 1 is called a linear polynomial.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the degree of the constant polynomial −9 (Ex Set 2.1 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−9 = −9x⁰, so its degree is 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−9', false],
                    ['Not defined', false],
                ],
            ],
            [
                'name' => '[Board S1] The degree of the polynomial y³ + 2y − 1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Highest power of y is 3 (cubic polynomial).',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the coefficient of x³ in the polynomial x⁴ − 3x³ + 6x² − 2x + 7 (Ex Set 2.1 Q3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The term is −3x³, so the coefficient is −3.',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['6', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the coefficient of z in the polynomial 4z³ + 5z² − 11 (Ex Set 2.1 Q4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There is no z term, so its coefficient is 0.',
                'options' => [
                    ['0', true],
                    ['4', false],
                    ['5', false],
                    ['−11', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the constant term of 9x³ + 5x² − 8x − 10 (Ex Set 2.1 Q5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The term without x is −10.',
                'options' => [
                    ['−10', true],
                    ['10', false],
                    ['−8', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S1] In the expression 4x + 5y + 3 (Example 1), how many terms are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The terms are 4x, 5y, and 3 → 3 terms.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] A polynomial of degree 2 is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.1: Quadratic polynomial.',
                'options' => [
                    ['Quadratic polynomial', true],
                    ['Linear polynomial', false],
                    ['Cubic polynomial', false],
                    ['Constant polynomial', false],
                ],
            ],
            [
                'name' => '[Board S1] The perimeter of a square of side x is 4x (Example 4). What type of polynomial is 4x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Degree is 1 → linear polynomial.',
                'options' => [
                    ['Linear polynomial', true],
                    ['Quadratic polynomial', false],
                    ['Cubic polynomial', false],
                    ['Constant polynomial', false],
                ],
            ],
            [
                'name' => '[Board S1] If y = 2x + 3 (Fig. 2.3), what is the output when the input is x = −6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(−6) + 3 = −12 + 3 = −9.',
                'options' => [
                    ['−9', true],
                    ['9', false],
                    ['−15', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S1] In the equation of a straight line y = ax + b, what does "a" represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.6: a is the slope of the line.',
                'options' => [
                    ['Slope of the line', true],
                    ['y-intercept', false],
                    ['x-intercept', false],
                    ['Degree of the line', false],
                ],
            ],
            [
                'name' => '[Board S1] In y = 3x − 2 (Fig. 2.14), the line cuts the y-axis at which point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When x = 0, y = −2 → (0, −2).',
                'options' => [
                    ['(0, −2)', true],
                    ['(−2, 0)', false],
                    ['(0, 3)', false],
                    ['(3, −2)', false],
                ],
            ],
            [
                'name' => '[Board S1] Every straight line of the form y = ax always passes through:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When x = 0, y = 0 → passes through the origin (0, 0).',
                'options' => [
                    ['The origin (0, 0)', true],
                    ['(0, 1)', false],
                    ['(1, 0)', false],
                    ['(a, 0)', false],
                ],
            ],
            [
                'name' => '[Board S1] Two lines y = ax + b₁ and y = ax + b₂ (with b₁ ≠ b₂) are always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.6: Equal slopes and different y-intercepts → parallel lines.',
                'options' => [
                    ['Parallel to each other', true],
                    ['Perpendicular to each other', false],
                    ['Coincident', false],
                    ['Intersecting at the origin', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following equations represents linear decay?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Linear decay has negative slope: h(t) = 3 − 0.5t (Example 10).',
                'options' => [
                    ['h(t) = 3 − 0.5t', true],
                    ['C(d) = 100 + 60d', false],
                    ['y = 2x + 5', false],
                    ['y = 4x', false],
                ],
            ],
            [
                'name' => '[Board S1] For the line y = ax (a > 0), when a > 1 compared to y = x, the line is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.6: Steeper than y = x.',
                'options' => [
                    ['Steeper than y = x', true],
                    ['Less steep than y = x', false],
                    ['Parallel to the x-axis', false],
                    ['Perpendicular to y = x', false],
                ],
            ],
            [
                'name' => '[Board S1] The term "univariate polynomial" means a polynomial with:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.1: One variable.',
                'options' => [
                    ['One variable', true],
                    ['One term', false],
                    ['Degree 1 only', false],
                    ['Coefficient 1 only', false],
                ],
            ],
            [
                'name' => '[Board S1] For the sequence of square tiles 1, 3, 5, 7, … (Fig. 2.4), the number of tiles at Stage n is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.3: 2n − 1.',
                'options' => [
                    ['2n − 1', true],
                    ['2n + 1', false],
                    ['n + 2', false],
                    ['3n − 2', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The lines y = 2x − 1, y = 2x + 1, and y = 2x + 5 are parallel to each other. Reason (R): All three lines have the same slope a = 2 and different y-intercepts.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Example 16, Fig. 2.13).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): The linear function h(t) = 3 − 0.5t represents linear growth. Reason (R): A linear growth function has a positive slope.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (slope −0.5 < 0 means linear decay). R is true.',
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
                'name' => '[Board S1] Evaluate the linear polynomial 5x − 3 at x = 0, x = −1, and x = 2 (Ex Set 2.2 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'At x = 0: −3; at x = −1: −8; at x = 2: 7.',
                'options' => [
                    ['−3, −8, 7', true],
                    ['−3, −2, 7', false],
                    ['3, −8, 7', false],
                    ['−3, −8, 13', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the value of 5x² − 3x + 7 at x = 1 (End-of-Chapter Ex Q2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5(1)² − 3(1) + 7 = 5 − 3 + 7 = 9.',
                'options' => [
                    ['9', true],
                    ['15', false],
                    ['5', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S1] A wire of length 20 cm is bent into a rectangle of length x cm (Example 3). Find its area when x = 6 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = x(10 − x) = 6 × 4 = 24 cm².',
                'options' => [
                    ['24 cm²', true],
                    ['25 cm²', false],
                    ['20 cm²', false],
                    ['36 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of two numbers is 64 and one is 10 more than the other (Example 6). Find the two numbers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + (x + 10) = 64 → 2x = 54 → x = 27. Numbers are 27 and 37.',
                'options' => [
                    ['27 and 37', true],
                    ['26 and 38', false],
                    ['25 and 39', false],
                    ['28 and 36', false],
                ],
            ],
            [
                'name' => '[Board S1] Identify the equation of the line passing through (−1, −3), (0, 0), (1, 3), (3, 9), and (4, 12) (Example 12).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'In every point, y = 3x.',
                'options' => [
                    ['y = 3x', true],
                    ['y = −3x', false],
                    ['y = x + 3', false],
                    ['y = (1/3)x', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find the value of the quadratic polynomial 7s² − 4s + 6 at s = 0, s = −3, and s = 4 (Ex Set 2.2 Q2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 's=0: 6; s=−3: 63 + 12 + 6 = 81; s=4: 112 − 16 + 6 = 102.',
                'options' => [
                    ['6, 81, 102', true],
                    ['6, 57, 102', false],
                    ['6, 81, 134', false],
                    ['0, 81, 102', false],
                ],
            ],
            [
                'name' => '[Board S1] The present age of Salil\'s mother is 3 times Salil\'s present age. After 5 years, their ages sum to 70 (Ex Set 2.2 Q3). Find their present ages.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x + 5) + (3x + 5) = 70 → 4x = 60 → x = 15. Present ages: 15 and 45 years.',
                'options' => [
                    ['15 and 45 years', true],
                    ['14 and 42 years', false],
                    ['16 and 48 years', false],
                    ['12 and 36 years', false],
                ],
            ],
            [
                'name' => '[Board S1] The difference between two positive integers is 63 and their ratio is 2:5 (Ex Set 2.2 Q4). Find the two integers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5k − 2k = 63 → 3k = 63 → k = 21. Integers: 42 and 105.',
                'options' => [
                    ['42 and 105', true],
                    ['40 and 103', false],
                    ['45 and 108', false],
                    ['36 and 99', false],
                ],
            ],
            [
                'name' => '[Board S1] Ruby has 3 times as many ₹2 coins as ₹5 coins, totalling ₹88 (Ex Set 2.2 Q5). How many coins of each type does she have?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let ₹5 coins = x, ₹2 coins = 3x. 5x + 6x = 88 → 11x = 88 → x = 8. So 8 ₹5 coins and 24 ₹2 coins.',
                'options' => [
                    ['8 five-rupee and 24 two-rupee coins', true],
                    ['6 five-rupee and 18 two-rupee coins', false],
                    ['10 five-rupee and 30 two-rupee coins', false],
                    ['24 five-rupee and 8 two-rupee coins', false],
                ],
            ],
            [
                'name' => '[Board S1] If we multiply a number by 5/2 and add 2/3 to the product, we get −7/12 (End-of-Chapter Ex Q3). Find the number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(5/2)x = −7/12 − 8/12 = −15/12 = −5/4 → x = −1/2.',
                'options' => [
                    ['−1/2', true],
                    ['1/2', false],
                    ['−1/4', false],
                    ['−3/4', false],
                ],
            ],
            [
                'name' => '[Board S1] If the length of a rectangle is 3 more than twice its width and its perimeter is 24 cm (Ex Set 2.2 Q7), find its dimensions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2[w + (2w + 3)] = 24 → 3w + 3 = 12 → w = 3 cm, l = 9 cm.',
                'options' => [
                    ['Width = 3 cm, Length = 9 cm', true],
                    ['Width = 4 cm, Length = 8 cm', false],
                    ['Width = 2 cm, Length = 10 cm', false],
                    ['Width = 3 cm, Length = 7 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A telecom company charges a fixed monthly fee plus a cost per GB (Example 11). For 10 GB the bill is ₹350, and for 20 GB it is ₹550. Find a, b in y = ax + b, and the bill for 30 GB.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10a + b = 350, 20a + b = 550 → 10a = 200 → a = 20, b = 150. Bill for 30 GB = 20(30) + 150 = ₹750.',
                'options' => [
                    ['a = 20, b = 150; 30 GB bill = ₹750', true],
                    ['a = 25, b = 100; 30 GB bill = ₹850', false],
                    ['a = 20, b = 150; 30 GB bill = ₹700', false],
                    ['a = 15, b = 200; 30 GB bill = ₹650', false],
                ],
            ],
            [
                'name' => '[Board S1] The graph of a linear polynomial p(x) passes through (1, 5) and (3, 11) (End-of-Chapter Ex Q10). Find p(x) and where it cuts the x- and y-axes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a = (11 − 5)/(3 − 1) = 3; b = 5 − 3 = 2 → p(x) = 3x + 2. Cuts y-axis at (0, 2), x-axis at (−2/3, 0).',
                'options' => [
                    ['p(x) = 3x + 2; axes at (0, 2) and (−2/3, 0)', true],
                    ['p(x) = 3x + 2; axes at (0, 2) and (2/3, 0)', false],
                    ['p(x) = 2x + 3; axes at (0, 3) and (−3/2, 0)', false],
                    ['p(x) = 3x − 2; axes at (0, −2) and (2/3, 0)', false],
                ],
            ],
            [
                'name' => '[Board S1] A growing pattern of hexagons made with matchsticks adds a new hexagon sharing one side at each stage (Ex Q12): Stage 1 has 6, Stage 2 has 11, Stage 3 has 16. Find the nth term rule and matchsticks needed for Stage 15.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rule: 5n + 1. For n = 15: 5(15) + 1 = 76 matchsticks. (200 cannot form a stage because 5n + 1 = 200 gives n = 39.8, not an integer.)',
                'options' => [
                    ['5n + 1; 76 matchsticks', true],
                    ['6n; 90 matchsticks', false],
                    ['5n + 1; 75 matchsticks', false],
                    ['4n + 2; 62 matchsticks', false],
                ],
            ],
            [
                'name' => '[Board S1] The digits of a two-digit number differ by 3. When interchanged and added to the original number, the sum is 143 (Ex Q6). Find both possible numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '11(a + b) = 143 → a + b = 13. With |a − b| = 3 → digits are 8 and 5. Numbers are 85 and 58.',
                'options' => [
                    ['85 and 58', true],
                    ['94 and 49', false],
                    ['74 and 47', false],
                    ['83 and 38', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Chess Club Fee, Example 5): A chess club charges ₹200 joining fee plus ₹50 per match played. Find: (i) linear expression for m matches, (ii) number of matches played if a player paid ₹750.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 200 + 50m. (ii) 200 + 50m = 750 → 50m = 550 → m = 11 matches.',
                'options' => [
                    ['200 + 50m and 11 matches', true],
                    ['200 + 50m and 12 matches', false],
                    ['50 + 200m and 11 matches', false],
                    ['200 + 50m and 10 matches', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Auto-Rickshaw Fare, Example 8): Fare is ₹25 for the first 2 km, then ₹15 per additional km. Find: (i) linear formula for n km (n ≥ 2), (ii) fare for 10 km, (iii) distance for ₹130.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25 + 15(n − 2) = 15n − 5. (ii) 15(10) − 5 = ₹145. (iii) 15n − 5 = 130 → n = 9 km.',
                'options' => [
                    ['15n − 5, ₹145, 9 km', true],
                    ['15n + 25, ₹145, 9 km', false],
                    ['15n − 5, ₹150, 9 km', false],
                    ['15n − 5, ₹145, 8 km', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Bela\'s Pocket Money, Example 7): Bela has ₹100 and spends ₹5 every day. Find: (i) amount left after n days, (ii) after how many days ₹40 is left, (iii) days until all money is spent.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 100 − 5n. (ii) 100 − 5n = 40 → n = 12 days. (iii) 100 − 5n = 0 → n = 20 days.',
                'options' => [
                    ['100 − 5n, 12 days, 20 days', true],
                    ['100 − 5n, 10 days, 20 days', false],
                    ['100 + 5n, 12 days, 20 days', false],
                    ['100 − 5n, 12 days, 25 days', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Linear Polynomials, Board Set-1', $questionsData);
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
