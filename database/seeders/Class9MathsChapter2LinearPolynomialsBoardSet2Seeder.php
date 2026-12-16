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

class Class9MathsChapter2LinearPolynomialsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 2: Introduction to Linear Polynomials.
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
                'name' => '[Board S2] What is the degree of the polynomial 2x² − 5x + 3 (Ex Set 2.1 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Highest power of x is 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the degree of 4z − 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Degree is 1 (linear polynomial).',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['4', false],
                    ['−3', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the coefficient of x² in x⁴ − 3x³ + 6x² − 2x + 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Coefficient of x² is 6.',
                'options' => [
                    ['6', true],
                    ['−3', false],
                    ['−2', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S2] A linear polynomial equated to a constant gives a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.2: Linear equation.',
                'options' => [
                    ['Linear equation', true],
                    ['Quadratic polynomial', false],
                    ['Cubic identity', false],
                    ['Constant term', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the y-intercept of the straight line y = x + 3 (Fig. 2.14)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Comparing with y = ax + b gives b = 3.',
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['−3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the slope of the line y = −3x + 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = −3.',
                'options' => [
                    ['−3', true],
                    ['4', false],
                    ['3', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the slope of the line 2y = 4x + 7 (Ex Q7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 2x + 7/2 → slope = 2.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['7/2', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S2] Which two lines from End-of-Chapter Ex Q7 are parallel to each other?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2y = 4x + 7 gives y = 2x + 7/2, and 3y = 6x − 11 gives y = 2x − 11/3. Both have slope 2.',
                'options' => [
                    ['2y = 4x + 7 and 3y = 6x − 11', true],
                    ['y = −3x + 4 and 2y = 4x + 7', false],
                    ['5y = 6x − 10 and 3y = 6x − 11', false],
                    ['y = −3x + 4 and 5y = 6x − 10', false],
                ],
            ],
            [
                'name' => '[Board S2] What point do ALL linear functions of the form f(x) = ax + a (a > 0) pass through (Ex Q14)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'f(−1) = −a + a = 0, so every such line passes through (−1, 0).',
                'options' => [
                    ['(−1, 0)', true],
                    ['(0, 0)', false],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                ],
            ],
            [
                'name' => '[Board S2] For the pattern of square tiles y = 2n − 1 (Fig. 2.4), how many tiles are in the 15th stage?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(15) − 1 = 29.',
                'options' => [
                    ['29', true],
                    ['31', false],
                    ['27', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S2] Which stage of the pattern 2n − 1 contains 21 tiles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2n − 1 = 21 → 2n = 22 → n = 11.',
                'options' => [
                    ['11th stage', true],
                    ['10th stage', false],
                    ['12th stage', false],
                    ['21st stage', false],
                ],
            ],
            [
                'name' => '[Board S2] In the line y = 2x + 1 (Fig. 2.5), if x = 7, then y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(7) + 1 = 15.',
                'options' => [
                    ['15', true],
                    ['14', false],
                    ['13', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S2] Which equation represents the line through (−3, 6), (−2, 4), (0, 0), (1, −2), (2, −4) (Example 13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = −2x.',
                'options' => [
                    ['y = −2x', true],
                    ['y = 2x', false],
                    ['y = −x', false],
                    ['y = −(1/2)x', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 9, C(d) = 100 + 60d models journey cost. What is the cost for d = 15 km?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 + 60(15) = 100 + 900 = ₹1000.',
                'options' => [
                    ['₹1000', true],
                    ['₹900', false],
                    ['₹1060', false],
                    ['₹950', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 10, water height is h(t) = 3 − 0.5t metres. What is the height after 5 months?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 − 0.5(5) = 3 − 2.5 = 0.5 m.',
                'options' => [
                    ['0.5 m', true],
                    ['1 m', false],
                    ['0 m', false],
                    ['1.5 m', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the difference between consecutive terms of a linear pattern?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.3: Always constant.',
                'options' => [
                    ['Constant', true],
                    ['Always zero', false],
                    ['Always doubling', false],
                    ['Always negative', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is NOT a univariate polynomial?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200l + 160w + 50lw has two variables (l and w).',
                'options' => [
                    ['200l + 160w + 50lw', true],
                    ['3z + 7', false],
                    ['x² + 5x + 1', false],
                    ['5y³ + y² + 2y − 1', false],
                ],
            ],
            [
                'name' => '[Board S2] For the line y = ax (a > 0), when 0 < a < 1, the line is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 2.6: Less steep than y = x.',
                'options' => [
                    ['Less steep than y = x', true],
                    ['Steeper than y = x', false],
                    ['Vertical', false],
                    ['In Quadrants II and IV', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The point (7, 15) lies on the line y = 2x + 1. Reason (R): Substituting x = 7 and y = 15 satisfies the equation 15 = 2(7) + 1.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 2.6).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): The lines y = 3x + 1 and y = −3x + 1 are parallel. Reason (R): They have the same y-intercept (b = 1) but opposite slopes (3 and −3).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (different slopes means they intersect at (0, 1)). R is true.',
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
                'name' => '[Board S2] Find the value of 4t³ − t² + 6 at t = a and at t = 2 (End-of-Chapter Ex Q2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'At t = a: 4a³ − a² + 6. At t = 2: 32 − 4 + 6 = 34.',
                'options' => [
                    ['4a³ − a² + 6 and 34', true],
                    ['4a³ − a² + 6 and 38', false],
                    ['4a³ + a² + 6 and 34', false],
                    ['4a³ − a² − 6 and 22', false],
                ],
            ],
            [
                'name' => '[Board S2] A farmer cuts a 300 ft fence into two pieces; the longer is 4 times the shorter (Ex Set 2.2 Q6). Find their lengths.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + 4x = 300 → 5x = 300 → x = 60 ft, 4x = 240 ft.',
                'options' => [
                    ['60 ft and 240 ft', true],
                    ['75 ft and 225 ft', false],
                    ['50 ft and 250 ft', false],
                    ['60 ft and 180 ft', false],
                ],
            ],
            [
                'name' => '[Board S2] Using C(d) = 100 + 60d (Example 9), for how many km will the journey cost ₹700?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '100 + 60d = 700 → 60d = 600 → d = 10 km.',
                'options' => [
                    ['10 km', true],
                    ['12 km', false],
                    ['11 km', false],
                    ['8 km', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the slope and y-intercept of 5y = 6x − 10 (Ex Q7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = (6/5)x − 2 → slope = 6/5, y-intercept = −2.',
                'options' => [
                    ['Slope = 6/5, y-intercept = −2', true],
                    ['Slope = 6, y-intercept = −10', false],
                    ['Slope = 5/6, y-intercept = −2', false],
                    ['Slope = 6/5, y-intercept = 2', false],
                ],
            ],
            [
                'name' => '[Board S2] Which stage of the square tile pattern 2n − 1 contains 47 tiles?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2n − 1 = 47 → 2n = 48 → n = 24.',
                'options' => [
                    ['24th stage', true],
                    ['23rd stage', false],
                    ['25th stage', false],
                    ['22nd stage', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] A student has ₹500 in savings and adds ₹150 every month (Ex Set 2.3 Q1). Find the linear expression for the nth month and amount after 8 months.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Expression: 500 + 150n. After 8 months: 500 + 1200 = ₹1700.',
                'options' => [
                    ['500 + 150n; ₹1700', true],
                    ['500 + 150n; ₹1550', false],
                    ['150 + 500n; ₹1700', false],
                    ['500 + 150n; ₹1850', false],
                ],
            ],
            [
                'name' => '[Board S2] A rally starts with 120 members and 9 drop out every hour (Ex Set 2.3 Q2). Find the linear expression after n hours and members left after 5 hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Expression: 120 − 9n. After 5 hours: 120 − 45 = 75 members.',
                'options' => [
                    ['120 − 9n; 75 members', true],
                    ['120 − 9n; 84 members', false],
                    ['120 + 9n; 165 members', false],
                    ['120 − 9n; 66 members', false],
                ],
            ],
            [
                'name' => '[Board S2] Sarita reads 20 pages a day from a 500-page book (Ex Set 2.3 Q5). Write the linear pattern for pages left after n days and find pages left after 15 days.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '500 − 20n. After 15 days: 500 − 300 = 200 pages.',
                'options' => [
                    ['500 − 20n; 200 pages', true],
                    ['500 − 20n; 300 pages', false],
                    ['500 − 20n; 180 pages', false],
                    ['20n; 300 pages', false],
                ],
            ],
            [
                'name' => '[Board S2] A positive number is 5 times another. If 21 is added to both, one becomes twice the other (End-of-Chapter Ex Q4). Find the two numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5x + 21 = 2(x + 21) → 3x = 21 → x = 7. Numbers are 7 and 35.',
                'options' => [
                    ['7 and 35', true],
                    ['5 and 25', false],
                    ['8 and 40', false],
                    ['6 and 30', false],
                ],
            ],
            [
                'name' => '[Board S2] If you have ₹800 and save ₹250 every month (Ex Q5), find the amount after: (i) 6 months, (ii) 2 years.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A(n) = 800 + 250n. (i) 800 + 1500 = ₹2300. (ii) 24 months: 800 + 6000 = ₹6800.',
                'options' => [
                    ['₹2300 and ₹6800', true],
                    ['₹2300 and ₹5800', false],
                    ['₹1800 and ₹6800', false],
                    ['₹2050 and ₹6550', false],
                ],
            ],
            [
                'name' => '[Board S2] A rectangular box has length 7 cm and breadth 11 cm (Ex Set 2.3 Q4). Write the linear pattern for volume V(h) and find volume when h = 9 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V(h) = 77h. For h = 9: 77 × 9 = 693 cm³.',
                'options' => [
                    ['77h and 693 cm³', true],
                    ['18h and 162 cm³', false],
                    ['77h and 616 cm³', false],
                    ['77h and 770 cm³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A learning platform charges a fixed fee plus cost per module (Ex Set 2.5 Q1). For 10 modules the bill is ₹400, and for 14 modules it is ₹500. Find a, b in y = ax + b, and the bill for 20 modules.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10a + b = 400, 14a + b = 500 → 4a = 100 → a = 25, b = 150. Bill for 20 modules = 25(20) + 150 = ₹650.',
                'options' => [
                    ['a = 25, b = 150; 20 modules = ₹650', true],
                    ['a = 25, b = 150; 20 modules = ₹700', false],
                    ['a = 20, b = 200; 20 modules = ₹600', false],
                    ['a = 30, b = 100; 20 modules = ₹700', false],
                ],
            ],
            [
                'name' => '[Board S2] A gym charges a fixed monthly fee plus cost per badminton hour (Ex Set 2.5 Q2). For 10 hours the bill is ₹800; for 15 hours it is ₹1100. Find a, b in y = ax + b, and the bill for 20 hours.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5a = 300 → a = 60, b = 200. Bill for 20 hours = 60(20) + 200 = ₹1400.',
                'options' => [
                    ['a = 60, b = 200; 20 hours = ₹1400', true],
                    ['a = 50, b = 300; 20 hours = ₹1300', false],
                    ['a = 60, b = 200; 20 hours = ₹1300', false],
                    ['a = 70, b = 100; 20 hours = ₹1500', false],
                ],
            ],
            [
                'name' => '[Board S2] Let p(x) = ax + b and q(x) = cx + d satisfy: p(0) = 5, p(x) − q(x) cuts the x-axis at (3, 0), and p(x) + q(x) = 6x + 4 (Ex Q11). Find p(x) and q(x).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'b = 5. From b + d = 4 → d = −1. So p(3) − q(3) = 3(a − c) + (5 − (−1)) = 0 → 3(a − c) = −6 → a − c = −2. Also a + c = 6 → a = 2, c = 4. Thus p(x) = 2x + 5 and q(x) = 4x − 1.',
                'options' => [
                    ['p(x) = 2x + 5, q(x) = 4x − 1', true],
                    ['p(x) = 4x + 5, q(x) = 2x − 1', false],
                    ['p(x) = 3x + 5, q(x) = 3x − 1', false],
                    ['p(x) = 2x + 5, q(x) = 4x + 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Let p(x) pass through (2, 3) and (6, 11), and let q(x) be parallel to p(x) passing through (4, −1) (Ex Q13). Find p(x) and q(x).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Slope of p = (11 − 3)/(6 − 2) = 2. p(x) = 2x − 1. q(x) has slope 2 and passes through (4, −1): −1 = 8 + d → d = −9 → q(x) = 2x − 9.',
                'options' => [
                    ['p(x) = 2x − 1, q(x) = 2x − 9', true],
                    ['p(x) = 2x + 1, q(x) = 2x − 9', false],
                    ['p(x) = 2x − 1, q(x) = 2x + 9', false],
                    ['p(x) = 3x − 3, q(x) = 3x − 13', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Kelvin–Fahrenheit Conversion, Ex Q8): The relation is y = (9/5)(x − 273) + 32, where x is in Kelvin and y in °F. Find: (i) y when x = 313 K, (ii) x when y = 158 °F.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (9/5)(40) + 32 = 72 + 32 = 104 °F. (ii) 126 = (9/5)(x − 273) → x − 273 = 70 → x = 343 K.',
                'options' => [
                    ['104 °F and 343 K', true],
                    ['104 °F and 333 K', false],
                    ['98 °F and 343 K', false],
                    ['112 °F and 343 K', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Prepaid Recharge Balance, Ex Set 2.4 Q4): A ₹600 recharge decreases by ₹15 per day. Find: (i) equation for b(x) after x days, (ii) days until balance runs out.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) b(x) = 600 − 15x (linear decay). (ii) 600 − 15x = 0 → x = 40 days.',
                'options' => [
                    ['b(x) = 600 − 15x and 40 days', true],
                    ['b(x) = 600 − 15x and 35 days', false],
                    ['b(x) = 600 + 15x and 40 days', false],
                    ['b(x) = 600 − 15x and 45 days', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Plant Growth, Ex Set 2.4 Q1): A plant starts at 1.75 ft and grows 0.5 ft each month. Find: (i) linear growth equation h(t), (ii) height after 7 months.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h(t) = 1.75 + 0.5t. (ii) h(7) = 1.75 + 3.5 = 5.25 ft.',
                'options' => [
                    ['h(t) = 1.75 + 0.5t and 5.25 ft', true],
                    ['h(t) = 1.75 + 0.5t and 5.75 ft', false],
                    ['h(t) = 1.75 − 0.5t and 5.25 ft', false],
                    ['h(t) = 0.5 + 1.75t and 5.25 ft', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Linear Polynomials, Board Set-2', $questionsData);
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
