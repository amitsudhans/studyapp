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

class Class10MathsChapter3LinearEquationsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 3: Pair of Linear Equations in Two Variables.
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
                'name' => '[Board S5] The pair x = 5 and y = −2 intersects at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The vertical line x = 5 and horizontal line y = −2 meet at (5, −2).',
                'options' => [
                    ['(5, −2)', true],
                    ['(−2, 5)', false],
                    ['(5, 2)', false],
                    ['(0, 0)', false],
                ],
            ],
            [
                'name' => '[Board S5] If x = 3, y = 2 satisfies kx − 2y = 5, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3k − 4 = 5 ⇒ 3k = 9 ⇒ k = 3.',
                'options' => [
                    ['3', true],
                    ['−3', false],
                    ['2', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] The pair 3x + 6y = 12 and x + 2y = 4 has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/1 = 6/2 = 12/4 = 3 → coincident (infinitely many solutions).',
                'options' => [
                    ['infinitely many solutions', true],
                    ['no solution', false],
                    ['unique solution', false],
                    ['two solutions', false],
                ],
            ],
            [
                'name' => '[Board S5] The solution of x + y = 16 and x − y = 6 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x = 22 ⇒ x = 11, y = 5.',
                'options' => [
                    ['x = 11, y = 5', true],
                    ['x = 5, y = 11', false],
                    ['x = 10, y = 6', false],
                    ['x = 12, y = 4', false],
                ],
            ],
            [
                'name' => '[Board S5] For what value of p are 2x + 3y = 7 and px + 6y = 15 parallel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/p = 3/6 = 1/2 ⇒ p = 4 (and 7/15 ≠ 1/2).',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] For what value of k is x + 2y = 5 and 3x + ky + 15 = 0 a unique-solution pair?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 ≠ 2/k ⇒ k ≠ 6.',
                'options' => [
                    ['k ≠ 6', true],
                    ['k = 6', false],
                    ['k = −6', false],
                    ['k ≠ −6', false],
                ],
            ],
            [
                'name' => '[Board S5] If 5x + 3y = 19 and x = 2, then y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 3y = 19 ⇒ 3y = 9 ⇒ y = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] The pair 4x − 2y = 6 and 2x − y = 5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4/2 = −2/−1 = 2 ≠ 6/5 → parallel, inconsistent.',
                'options' => [
                    ['inconsistent (no solution)', true],
                    ['consistent (unique solution)', false],
                    ['dependent (coincident)', false],
                    ['intersecting', false],
                ],
            ],
            [
                'name' => '[Board S5] In y = 2x − 2 (Table 3.3), the value of y when x = 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 2(2) − 2 = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['−2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] In y = 4x − 4 (Table 3.3), the value of y when x = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 4(0) − 4 = −4.',
                'options' => [
                    ['−4', true],
                    ['0', false],
                    ['4', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S5] Which algebraic method involves expressing one variable in terms of the other?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3.1 describes this as the substitution method.',
                'options' => [
                    ['Substitution method', true],
                    ['Elimination method', false],
                    ['Graphical method', false],
                    ['Prime factorisation', false],
                ],
            ],
            [
                'name' => '[Board S5] The solution of 3x + y = 10 and x − y = 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 4x = 12 ⇒ x = 3, y = 1.',
                'options' => [
                    ['x = 3, y = 1', true],
                    ['x = 1, y = 3', false],
                    ['x = 4, y = 2', false],
                    ['x = 2, y = 4', false],
                ],
            ],
            [
                'name' => '[Board S5] If x + 3y = 10 and 3x + y = 6, then x + y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 4(x + y) = 16 ⇒ x + y = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] If 4x + 5y = 19 and x = 1, then y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 5y = 19 ⇒ 5y = 15 ⇒ y = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] The line x − y + 1 = 0 cuts the x-axis at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Setting y = 0 gives x = −1 → (−1, 0).',
                'options' => [
                    ['(−1, 0)', true],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                    ['(0, −1)', false],
                ],
            ],
            [
                'name' => '[Board S5] The line 3x + 2y − 12 = 0 cuts the x-axis at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Setting y = 0 gives 3x = 12 ⇒ x = 4 → (4, 0).',
                'options' => [
                    ['(4, 0)', true],
                    ['(0, 6)', false],
                    ['(6, 0)', false],
                    ['(−4, 0)', false],
                ],
            ],
            [
                'name' => '[Board S5] Two numbers differ by 8 and the larger is 3 times the smaller. The smaller number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3y − y = 8 ⇒ 2y = 8 ⇒ y = 4.',
                'options' => [
                    ['4', true],
                    ['12', false],
                    ['8', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] A pair of equations with a₁/a₂ ≠ b₁/b₂ is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Intersecting lines have a unique solution and are therefore consistent.',
                'options' => [
                    ['consistent with unique solution', true],
                    ['inconsistent', false],
                    ['parallel', false],
                    ['coincident', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): x + 2y = 4 and 3x + 6y = 12 are dependent equations. Reason (R): The ratio a₁/a₂ = b₁/b₂ = c₁/c₂ = 1/3.',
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
                'name' => '[Board S5] Assertion (A): The pair y = 2x − 2 and y = 4x − 4 has no solution. Reason (R): Both lines intersect at (1, 0).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (they intersect at (1, 0), unique solution — Example 3). R is true.',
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
                'name' => '[Board S5] Solve 2x + y = 9 and x − y = 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Adding gives 3x = 12 ⇒ x = 4, y = 1.',
                'options' => [
                    ['x = 4, y = 1', true],
                    ['x = 1, y = 4', false],
                    ['x = 5, y = 2', false],
                    ['x = 3, y = 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Find k if 5x + ky = 15 and x + 2y = 3 coincide.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5/1 = k/2 = 15/3 = 5 ⇒ k = 10.',
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['2', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 3x + 4y = 18 and x = 2y − 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3(2y − 4) + 4y = 18 ⇒ 10y = 30 ⇒ y = 3, x = 2.',
                'options' => [
                    ['x = 2, y = 3', true],
                    ['x = 3, y = 2', false],
                    ['x = 4, y = 4', false],
                    ['x = 2, y = −3', false],
                ],
            ],
            [
                'name' => '[Board S5] Determine if 6x − 2y = 8 and 3x − y = 6 are consistent or inconsistent.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6/3 = −2/−1 = 2 ≠ 8/6 → parallel, inconsistent.',
                'options' => [
                    ['Inconsistent (parallel)', true],
                    ['Dependent (coincident)', false],
                    ['Consistent (unique solution)', false],
                    ['Intersecting', false],
                ],
            ],
            [
                'name' => '[Board S5] Find two numbers whose sum is 24 and difference is 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x = 30 ⇒ x = 15, y = 9.',
                'options' => [
                    ['15 and 9', true],
                    ['16 and 8', false],
                    ['14 and 10', false],
                    ['18 and 6', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Solve 3x + 2y = 13 and 5x − 3y = 9 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9x + 6y = 39 added to 10x − 6y = 18 gives 19x = 57 ⇒ x = 3, y = 2.',
                'options' => [
                    ['x = 3, y = 2', true],
                    ['x = 2, y = 3', false],
                    ['x = 4, y = 1', false],
                    ['x = 3, y = −2', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 4x − 3y = 5 and 2x + 5y = 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4x + 10y = 18 minus 4x − 3y = 5 gives 13y = 13 ⇒ y = 1, x = 2.',
                'options' => [
                    ['x = 2, y = 1', true],
                    ['x = 1, y = 2', false],
                    ['x = 3, y = 1', false],
                    ['x = 2, y = −1', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve x/3 + y/4 = 4 and x/2 − y/4 = 1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Adding gives (5/6)x = 5 ⇒ x = 6; then 2 + y/4 = 4 ⇒ y = 8.',
                'options' => [
                    ['x = 6, y = 8', true],
                    ['x = 8, y = 6', false],
                    ['x = 6, y = 4', false],
                    ['x = 3, y = 12', false],
                ],
            ],
            [
                'name' => '[Board S5] The perimeter of a rectangle is 52 cm. Its length is 4 cm more than its breadth. Find its area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l + b = 26, l − b = 4 ⇒ l = 15 cm, b = 11 cm → area = 165 cm².',
                'options' => [
                    ['165 cm²', true],
                    ['156 cm²', false],
                    ['144 cm²', false],
                    ['180 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] 5 books and 4 pens cost ₹320; 3 books and 6 pens cost ₹240. Find the cost of 1 book and 1 pen.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '15x + 12y = 960 and 6x + 12y = 480 ⇒ 9x = 480 ⇒ x = ₹160/3 per book and y = ₹40/3 per pen.',
                'options' => [
                    ['Book = ₹160/3, pen = ₹40/3', true],
                    ['Book = ₹40, pen = ₹30', false],
                    ['Book = ₹50, pen = ₹20', false],
                    ['Book = ₹60, pen = ₹10', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 23x + 29y = 98 and 29x + 23y = 110.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Adding: 52(x + y) = 208 ⇒ x + y = 4. Subtracting: 6(x − y) = 12 ⇒ x − y = 2 ⇒ x = 3, y = 1.',
                'options' => [
                    ['x = 3, y = 1', true],
                    ['x = 1, y = 3', false],
                    ['x = 2, y = 2', false],
                    ['x = 4, y = 0', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Six years hence, a man\'s age will be 3 times his son\'s age. Three years ago, he was 9 times as old as his son. Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 6 = 3(y + 6) ⇒ x − 3y = 12; x − 3 = 9(y − 3) ⇒ x − 9y = −24. Subtracting: 6y = 36 ⇒ y = 6, x = 30.',
                'options' => [
                    ['Man = 30 years, son = 6 years', true],
                    ['Man = 36 years, son = 8 years', false],
                    ['Man = 27 years, son = 5 years', false],
                    ['Man = 33 years, son = 7 years', false],
                ],
            ],
            [
                'name' => '[Board S5] The sum of digits of a two-digit number is 13. Reversing the digits decreases the number by 27. Find the number.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + y = 13; (10x + y) − (10y + x) = 27 ⇒ x − y = 3 ⇒ x = 8, y = 5 → 85.',
                'options' => [
                    ['85', true],
                    ['58', false],
                    ['76', false],
                    ['94', false],
                ],
            ],
            [
                'name' => '[Board S5] A lending library charges a fixed fee for the first 3 days and an extra fee per day after that. Ravi paid ₹33 for 7 days and Neha paid ₹25 for 5 days. Find fixed fee, daily extra fee, and charge for 10 days.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 4y = 33, x + 2y = 25 ⇒ 2y = 8 ⇒ y = ₹4/day, x = ₹17. For 10 days: 17 + 7(4) = ₹45.',
                'options' => [
                    ['Fixed = ₹17, extra = ₹4/day, 10 days = ₹45', true],
                    ['Fixed = ₹15, extra = ₹5/day, 10 days = ₹50', false],
                    ['Fixed = ₹13, extra = ₹5/day, 10 days = ₹48', false],
                    ['Fixed = ₹17, extra = ₹3/day, 10 days = ₹38', false],
                ],
            ],
            [
                'name' => '[Board S5] A shop sells 2 shirts and 3 ties for ₹1100, and 3 shirts and 2 ties for ₹1400. Find the cost of 1 shirt, 1 tie, and 1 shirt + 1 tie.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Adding: 5(x + y) = 2500 ⇒ x + y = ₹500. Subtracting: x − y = ₹300 ⇒ x = ₹400 (shirt), y = ₹100 (tie).',
                'options' => [
                    ['Shirt = ₹400, tie = ₹100, total = ₹500', true],
                    ['Shirt = ₹350, tie = ₹150, total = ₹500', false],
                    ['Shirt = ₹450, tie = ₹100, total = ₹550', false],
                    ['Shirt = ₹300, tie = ₹200, total = ₹500', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 — Amusement Park: Rides cost ₹20 and games cost ₹15. Rohan had 10 total activities and spent ₹175. Find (i) total equation, (ii) number of rides, (iii) number of games.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + y = 10, 20x + 15y = 175 ⇒ 4x + 3y = 35 ⇒ x = 5 rides, y = 5 games.',
                'options' => [
                    ['(i) x + y = 10, (ii) 5 rides, (iii) 5 games', true],
                    ['(i) x + y = 10, (ii) 6 rides, (iii) 4 games', false],
                    ['(i) x + y = 10, (ii) 4 rides, (iii) 6 games', false],
                    ['(i) x + y = 10, (ii) 7 rides, (iii) 3 games', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 — Currency Notes: Priya got 30 notes of ₹20 and ₹50 totaling ₹1050. Find (i) note-count equation, (ii) ₹20 notes, (iii) ₹50 notes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + y = 30, 20x + 50y = 1050 ⇒ 2x + 5y = 105 ⇒ 3y = 45 ⇒ y = 15 (₹50), x = 15 (₹20).',
                'options' => [
                    ['(i) x + y = 30, (ii) 15 notes, (iii) 15 notes', true],
                    ['(i) x + y = 30, (ii) 20 notes, (iii) 10 notes', false],
                    ['(i) x + y = 30, (ii) 10 notes, (iii) 20 notes', false],
                    ['(i) x + y = 30, (ii) 18 notes, (iii) 12 notes', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 — Intersecting Paths: Paths 2x + y = 8 and x − y = 1 cross in a park. Find (i) intersection point, (ii) y-intercept of 2x + y = 8, (iii) x-intercept of x − y = 1.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Adding gives 3x = 9 ⇒ x = 3, y = 2 → (3, 2). y-intercept: (0, 8); x-intercept: (1, 0).',
                'options' => [
                    ['(i) (3, 2), (ii) (0, 8), (iii) (1, 0)', true],
                    ['(i) (2, 3), (ii) (0, 8), (iii) (−1, 0)', false],
                    ['(i) (3, 2), (ii) (4, 0), (iii) (0, −1)', false],
                    ['(i) (3, 2), (ii) (0, 4), (iii) (1, 0)', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Pair of Linear Equations in Two Variables, Board Set-5', $questionsData);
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
