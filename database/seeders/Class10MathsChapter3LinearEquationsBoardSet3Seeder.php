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

class Class10MathsChapter3LinearEquationsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 3: Pair of Linear Equations in Two Variables.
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
                'name' => 'Chapter 3: Pair of Linear Equations in Two Variables',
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
                'name' => '[Board S3] How many solutions does a pair of intersecting lines have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Intersecting lines meet at exactly one point (unique solution).',
                'options' => [
                    ['Exactly one (unique)', true],
                    ['Two', false],
                    ['Infinitely many', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => '[Board S3] The condition for two lines to be coincident is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁/a₂ = b₁/b₂ = c₁/c₂.',
                'options' => [
                    ['a₁/a₂ = b₁/b₂ = c₁/c₂', true],
                    ['a₁/a₂ ≠ b₁/b₂', false],
                    ['a₁/a₂ = b₁/b₂ ≠ c₁/c₂', false],
                    ['a₁/a₂ ≠ c₁/c₂', false],
                ],
            ],
            [
                'name' => '[Board S3] If x = 1, y = 2 satisfies 2x + 3y = k, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(1) + 3(2) = 8.',
                'options' => [
                    ['8', true],
                    ['5', false],
                    ['6', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S3] The pair x = 4 and y = 3 graphically represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A vertical line x = 4 and horizontal line y = 3 intersect at (4, 3).',
                'options' => [
                    ['intersecting lines at (4, 3)', true],
                    ['parallel lines', false],
                    ['coincident lines', false],
                    ['lines meeting at (3, 4)', false],
                ],
            ],
            [
                'name' => '[Board S3] The pair y = 0 and y = −7 has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both are horizontal parallel lines → no solution.',
                'options' => [
                    ['no solution', true],
                    ['one solution', false],
                    ['two solutions', false],
                    ['infinitely many solutions', false],
                ],
            ],
            [
                'name' => '[Board S3] For what value of p does px + 4y = 8 and 3x + 2y = 5 have a unique solution?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p/3 ≠ 4/2 = 2 ⇒ p ≠ 6.',
                'options' => [
                    ['p ≠ 6', true],
                    ['p = 6', false],
                    ['p = 3', false],
                    ['p ≠ 3', false],
                ],
            ],
            [
                'name' => '[Board S3] For what value of k is the pair 3x + y = 1 and (2k − 1)x + (k − 1)y = 2k + 1 inconsistent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/(2k − 1) = 1/(k − 1) ⇒ 3k − 3 = 2k − 1 ⇒ k = 2 (check c ratio: 1/5 ≠ 1).',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] The sum of two numbers is 20 and their difference is 6. The larger number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x = 26 ⇒ x = 13 (smaller = 7).',
                'options' => [
                    ['13', true],
                    ['7', false],
                    ['14', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S3] If 10x + y = 42, what is the reversed number 10y + x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 4, y = 2 ⇒ 10(2) + 4 = 24.',
                'options' => [
                    ['24', true],
                    ['42', false],
                    ['66', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S3] The value of y in x + 2y = 7 and x = 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 + 2y = 7 ⇒ 2y = 4 ⇒ y = 2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S3] A consistent pair of linear equations can have:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Consistent pairs have either a unique solution or infinitely many solutions.',
                'options' => [
                    ['either unique or infinitely many solutions', true],
                    ['only zero solutions', false],
                    ['only two solutions', false],
                    ['only negative solutions', false],
                ],
            ],
            [
                'name' => '[Board S3] The solution of 2x + y = 7 and 4x − y = 5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 6x = 12 ⇒ x = 2, y = 3.',
                'options' => [
                    ['x = 2, y = 3', true],
                    ['x = 3, y = 2', false],
                    ['x = 1, y = 5', false],
                    ['x = 4, y = −1', false],
                ],
            ],
            [
                'name' => '[Board S3] In the general form a₁x + b₁y + c₁ = 0 and a₂x + b₂y + c₂ = 0, if c₁ = c₂ = 0, the lines always pass through:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Substituting (0, 0) satisfies both equations.',
                'options' => [
                    ['the origin (0, 0)', true],
                    ['(1, 1)', false],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of these is equivalent to y = (1/2)x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiplying by 2 gives 2y = x, i.e., x − 2y = 0.',
                'options' => [
                    ['x − 2y = 0', true],
                    ['2x − y = 0', false],
                    ['x + 2y = 0', false],
                    ['2x + y = 0', false],
                ],
            ],
            [
                'name' => '[Board S3] The solution of 5x − y = 9 and x + y = 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 6x = 12 ⇒ x = 2, y = 1.',
                'options' => [
                    ['x = 2, y = 1', true],
                    ['x = 1, y = 2', false],
                    ['x = 3, y = 0', false],
                    ['x = 0, y = 3', false],
                ],
            ],
            [
                'name' => '[Board S3] Two angles are supplementary and one is 3 times the other. The smaller angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x + 3x = 180 ⇒ 4x = 180 ⇒ x = 45°.',
                'options' => [
                    ['45°', true],
                    ['60°', false],
                    ['90°', false],
                    ['135°', false],
                ],
            ],
            [
                'name' => '[Board S3] The cost of 1 pen is ₹x and 1 notebook is ₹y. "3 pens and 2 notebooks cost ₹50" is written as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3x + 2y = 50.',
                'options' => [
                    ['3x + 2y = 50', true],
                    ['2x + 3y = 50', false],
                    ['3x − 2y = 50', false],
                    ['5(x + y) = 50', false],
                ],
            ],
            [
                'name' => '[Board S3] If x + y = 12 and x − y = 4, then xy equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 8, y = 4 ⇒ xy = 32.',
                'options' => [
                    ['32', true],
                    ['28', false],
                    ['36', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The pair x − 2y = 0 and 3x + 4y = 20 has a unique solution. Reason (R): Here a₁/a₂ = 1/3 ≠ b₁/b₂ = −1/2.',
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
                'name' => '[Board S3] Assertion (A): Parallel lines represent a dependent pair of linear equations. Reason (R): Dependent pairs have infinitely many common solutions.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (parallel lines are inconsistent with no solution). R is true.',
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
                'name' => '[Board S3] Solve x + y = 8 and 2x − y = 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Adding gives 3x = 15 ⇒ x = 5, y = 3.',
                'options' => [
                    ['x = 5, y = 3', true],
                    ['x = 3, y = 5', false],
                    ['x = 6, y = 2', false],
                    ['x = 4, y = 4', false],
                ],
            ],
            [
                'name' => '[Board S3] Find k if 4x + ky = 10 and 2x + 3y = 5 are coincident.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/2 = k/3 = 10/5 = 2 ⇒ k = 6.',
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['−6', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve 3x + 2y = 12 and x − y = 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Substitute x = y + 1 into 3x + 2y = 12: 3(y + 1) + 2y = 12 ⇒ 5y = 9 ⇒ y = 9/5, x = 14/5.',
                'options' => [
                    ['x = 14/5, y = 9/5', true],
                    ['x = 3, y = 2', false],
                    ['x = 2, y = 1', false],
                    ['x = 9/5, y = 14/5', false],
                ],
            ],
            [
                'name' => '[Board S3] Check consistency of 2x − 3y = 6 and 4x − 6y = 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2/4 = −3/−6 = 6/12 = 1/2 → dependent and consistent.',
                'options' => [
                    ['Dependent and consistent (coincident)', true],
                    ['Inconsistent (parallel)', false],
                    ['Unique solution', false],
                    ['No solution', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the two numbers whose sum is 15 and difference is 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x = 18 ⇒ x = 9, y = 6.',
                'options' => [
                    ['9 and 6', true],
                    ['10 and 5', false],
                    ['8 and 7', false],
                    ['12 and 3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Solve 4x + 3y = 14 and 3x − 2y = 2 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8x + 6y = 28, 9x − 6y = 6 ⇒ 17x = 34 ⇒ x = 2, y = 2.',
                'options' => [
                    ['x = 2, y = 2', true],
                    ['x = 3, y = 1', false],
                    ['x = 1, y = 3', false],
                    ['x = 4, y = −2', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve 2x + 5y = 1 and 3x + 2y = 7.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4x + 10y = 2, 15x + 10y = 35 ⇒ 11x = 33 ⇒ x = 3, y = −1.',
                'options' => [
                    ['x = 3, y = −1', true],
                    ['x = −3, y = 1', false],
                    ['x = 1, y = 3', false],
                    ['x = 2, y = −1', false],
                ],
            ],
            [
                'name' => '[Board S3] Find p and q if x = 3, y = 1 satisfies px + qy = 7 and qx + py = 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3p + q = 7, p + 3q = 5 ⇒ p + q = 3, p − q = 1 ⇒ p = 2, q = 1.',
                'options' => [
                    ['p = 2, q = 1', true],
                    ['p = 1, q = 2', false],
                    ['p = 3, q = 0', false],
                    ['p = 2, q = −1', false],
                ],
            ],
            [
                'name' => '[Board S3] The perimeter of a rectangle is 44 cm. Its length is 6 cm more than its breadth. Find its length and breadth.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l + b = 22, l − b = 6 ⇒ l = 14 cm, b = 8 cm.',
                'options' => [
                    ['Length = 14 cm, breadth = 8 cm', true],
                    ['Length = 16 cm, breadth = 6 cm', false],
                    ['Length = 12 cm, breadth = 10 cm', false],
                    ['Length = 15 cm, breadth = 7 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] 4 tables and 3 chairs cost ₹2100; 5 tables and 2 chairs cost ₹2300. Find the cost of 1 table and 1 chair.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiplying by 2 and 3 gives 8x + 6y = 4200 and 15x + 6y = 6900. Subtracting gives 7x = 2700 ⇒ x = ₹2700/7, y = ₹1300/7.',
                'options' => [
                    ['Table = ₹2700/7, chair = ₹1300/7', true],
                    ['Table = ₹400, chair = ₹100', false],
                    ['Table = ₹350, chair = ₹200', false],
                    ['Table = ₹300, chair = ₹300', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve 15x + 17y = 21 and 17x + 15y = 11.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Adding: 32(x+y) = 32 ⇒ x+y = 1. Subtracting: 2(x−y) = −10 ⇒ x−y = −5 ⇒ x = −2, y = 3.',
                'options' => [
                    ['x = −2, y = 3', true],
                    ['x = 2, y = −3', false],
                    ['x = 3, y = −2', false],
                    ['x = −1, y = 2', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] A father is 3 times as old as his son. In 12 years, he will be twice as old as his son. Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x = 3y; x + 12 = 2(y + 12) ⇒ 3y + 12 = 2y + 24 ⇒ y = 12, x = 36.',
                'options' => [
                    ['Father = 36 years, son = 12 years', true],
                    ['Father = 30 years, son = 10 years', false],
                    ['Father = 42 years, son = 14 years', false],
                    ['Father = 45 years, son = 15 years', false],
                ],
            ],
            [
                'name' => '[Board S3] The sum of digits of a two-digit number is 11. Adding 27 reverses the digits. Find the number.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + y = 11; 10x + y + 27 = 10y + x ⇒ y − x = 3 ⇒ x = 4, y = 7 → 47.',
                'options' => [
                    ['47', true],
                    ['74', false],
                    ['38', false],
                    ['56', false],
                ],
            ],
            [
                'name' => '[Board S3] A store sells 3 bags and 4 bottles for ₹1800, and 2 bags and 3 bottles for ₹1250. Find the cost of each bag and bottle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3x + 4y = 1800, 2x + 3y = 1250 ⇒ 9x + 12y = 5400, 8x + 12y = 5000 ⇒ x = ₹400 (bag), y = ₹150 (bottle).',
                'options' => [
                    ['Bag = ₹400, bottle = ₹150', true],
                    ['Bag = ₹450, bottle = ₹100', false],
                    ['Bag = ₹350, bottle = ₹200', false],
                    ['Bag = ₹500, bottle = ₹75', false],
                ],
            ],
            [
                'name' => '[Board S3] A hostel charges a fixed monthly mess fee plus a daily food charge. Student A pays ₹1000 for 20 days and Student B pays ₹1180 for 26 days. Find fixed fee and daily charge.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 20y = 1000, x + 26y = 1180 ⇒ 6y = 180 ⇒ y = ₹30/day, x = ₹400.',
                'options' => [
                    ['Fixed = ₹400, daily = ₹30', true],
                    ['Fixed = ₹500, daily = ₹25', false],
                    ['Fixed = ₹300, daily = ₹35', false],
                    ['Fixed = ₹450, daily = ₹28', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 — Bookshop Sale: 2 notebooks and 3 pens cost ₹70; 3 notebooks and 2 pens cost ₹80. Find (i) x + y, (ii) cost of 1 notebook, (iii) cost of 1 pen.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Adding: 5(x + y) = 150 ⇒ x + y = 30. Subtracting: x − y = 10 ⇒ x = ₹20 (notebook), y = ₹10 (pen).',
                'options' => [
                    ['(i) ₹30, (ii) ₹20, (iii) ₹10', true],
                    ['(i) ₹30, (ii) ₹10, (iii) ₹20', false],
                    ['(i) ₹25, (ii) ₹15, (iii) ₹10', false],
                    ['(i) ₹35, (ii) ₹20, (iii) ₹15', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 — Parking Fees: A lot charges a fixed entry fee plus an hourly fee. 3 hours cost ₹70 and 5 hours cost ₹110. Find (i) hourly fee, (ii) fixed fee, (iii) charge for 8 hours.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + 3y = 70, x + 5y = 110 ⇒ y = ₹20/hr, x = ₹10. For 8 hrs: 10 + 160 = ₹170.',
                'options' => [
                    ['(i) ₹20/hr, (ii) ₹10, (iii) ₹170', true],
                    ['(i) ₹25/hr, (ii) ₹5, (iii) ₹205', false],
                    ['(i) ₹20/hr, (ii) ₹20, (iii) ₹180', false],
                    ['(i) ₹15/hr, (ii) ₹25, (iii) ₹145', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 — Triangle from Lines: Lines x + y = 4 and x − y = 0 meet the x-axis. Find (i) intersection of the two lines, (ii) x-intercept of x + y = 4, (iii) area of triangle formed.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Intersection: (2, 2). Base on x-axis from (0, 0) to (4, 0) = 4 units; height = 2 units → Area = (1/2)×4×2 = 4 sq. units.',
                'options' => [
                    ['(i) (2, 2), (ii) (4, 0), (iii) 4 sq. units', true],
                    ['(i) (2, 2), (ii) (0, 4), (iii) 8 sq. units', false],
                    ['(i) (1, 3), (ii) (4, 0), (iii) 6 sq. units', false],
                    ['(i) (2, 2), (ii) (4, 0), (iii) 8 sq. units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Pair of Linear Equations in Two Variables, Board Set-3', $questionsData);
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
