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

class Class10MathsChapter3LinearEquationsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 3: Pair of Linear Equations in Two Variables.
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
                'name' => '[Board S2] A pair of linear equations that has at least one solution is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Consistent pairs have either a unique solution or infinitely many solutions.',
                'options' => [
                    ['consistent', true],
                    ['inconsistent', false],
                    ['parallel', false],
                    ['contradictory', false],
                ],
            ],
            [
                'name' => '[Board S2] If a₁/a₂ = b₁/b₂ = c₁/c₂, the lines are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal ratios give coincident lines with infinitely many solutions.',
                'options' => [
                    ['coincident', true],
                    ['parallel', false],
                    ['intersecting at one point', false],
                    ['inconsistent', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair x + y = 5 and 2x + 2y = 10 has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = 1/2 = 5/10 → infinitely many solutions.',
                'options' => [
                    ['infinitely many solutions', true],
                    ['no solution', false],
                    ['unique solution (2, 3)', false],
                    ['exactly two solutions', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair x − y = 8 and 3x − 3y = 16 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 = −1/−3 ≠ 8/16 → parallel, inconsistent.',
                'options' => [
                    ['inconsistent (no solution)', true],
                    ['consistent (unique solution)', false],
                    ['dependent (consistent)', false],
                    ['coincident', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair 2x + y − 6 = 0 and 4x − 2y − 4 = 0 intersects at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding 2x+y=6 and 2x−y=2 gives 4x = 8 ⇒ x = 2, y = 2.',
                'options' => [
                    ['(2, 2)', true],
                    ['(1, 4)', false],
                    ['(3, 0)', false],
                    ['(0, 6)', false],
                ],
            ],
            [
                'name' => '[Board S2] For what value of k will kx + 3y = 12 and 2x + 6y = 24 have infinitely many solutions?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'k/2 = 3/6 = 12/24 = 1/2 ⇒ k = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] For what value of k is x + 2y = 3 and 2x + ky = 10 inconsistent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = 2/k ≠ 3/10 ⇒ k = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['2', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S2] In 3x − y = 3 and 9x − 3y = 9, the two equations are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Second equation is 3 times the first → equivalent/coincident.',
                'options' => [
                    ['equivalent (infinitely many solutions)', true],
                    ['parallel (no solution)', false],
                    ['intersecting at (0, 3)', false],
                    ['inconsistent', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair 2x − 3y = 8 and 4x − 6y = 9 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = −3/−6 ≠ 8/9 → inconsistent.',
                'options' => [
                    ['inconsistent', true],
                    ['consistent with unique solution', false],
                    ['dependent', false],
                    ['coincident', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair 5x − 3y = 11 and −10x + 6y = −22 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/−10 = −3/6 = 11/−22 = −1/2 → dependent and consistent.',
                'options' => [
                    ['dependent and consistent', true],
                    ['inconsistent', false],
                    ['intersecting at one point', false],
                    ['parallel', false],
                ],
            ],
            [
                'name' => '[Board S2] Given 2x + 3y − 8 = 0, which line is parallel to it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 3/6 ≠ −8/−10, so 4x + 6y − 10 = 0 is parallel.',
                'options' => [
                    ['4x + 6y − 10 = 0', true],
                    ['4x + 6y − 16 = 0', false],
                    ['3x + 2y − 8 = 0', false],
                    ['2x − 3y − 8 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Given 2x + 3y − 8 = 0, which line coincides with it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiplying by 2 gives 4x + 6y − 16 = 0.',
                'options' => [
                    ['4x + 6y − 16 = 0', true],
                    ['4x + 6y − 10 = 0', false],
                    ['3x + 2y − 8 = 0', false],
                    ['x + y − 4 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Which algebraic method directly removes one variable by adding or subtracting equations?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3.2 defines this as the elimination method.',
                'options' => [
                    ['Elimination method', true],
                    ['Substitution method', false],
                    ['Factor tree method', false],
                    ['Prime factorisation', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the solution of x + y = 10 and x − y = 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 2x = 12 ⇒ x = 6, y = 4.',
                'options' => [
                    ['x = 6, y = 4', true],
                    ['x = 4, y = 6', false],
                    ['x = 7, y = 3', false],
                    ['x = 5, y = 5', false],
                ],
            ],
            [
                'name' => '[Board S2] If x = 2, y = 1 satisfies 3x + ky = 10, then k equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 + k = 10 ⇒ k = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['−4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] The number of solutions of a pair of parallel lines is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Parallel lines never intersect → 0 solutions.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S2] A two-digit number with tens digit x and units digit y is written in expanded form as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Example 10: 10x + y (reversed: 10y + x).',
                'options' => [
                    ['10x + y', true],
                    ['10y + x', false],
                    ['x + y', false],
                    ['xy', false],
                ],
            ],
            [
                'name' => '[Board S2] On reversing the digits of 42, the sum 42 + 24 equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '42 + 24 = 66 (Example 10).',
                'options' => [
                    ['66', true],
                    ['44', false],
                    ['22', false],
                    ['88', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 2x + 3y = 9 and 4x + 6y = 18 are dependent and consistent. Reason (R): Both equations represent the same coincident line.',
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
                'name' => '[Board S2] Assertion (A): 2x + 3y = 8 and 4x + 6y = 7 have a unique solution. Reason (R): When eliminating x we get 0 = 9, which is false.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (no solution, Example 9). R is true.',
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
                'name' => '[Board S2] Check whether (3/2)x + (5/3)y = 7 and 9x − 10y = 14 are consistent or inconsistent.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁/a₂ = (3/2)/9 = 1/6; b₁/b₂ = (5/3)/(−10) = −1/6. Since 1/6 ≠ −1/6, it is consistent.',
                'options' => [
                    ['Consistent (unique solution)', true],
                    ['Inconsistent (parallel)', false],
                    ['Dependent (coincident)', false],
                    ['No solution', false],
                ],
            ],
            [
                'name' => '[Board S2] Check whether (4/3)x + 2y = 8 and 2x + 3y = 12 represent intersecting, parallel, or coincident lines.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁/a₂ = 2/3, b₁/b₂ = 2/3, c₁/c₂ = 8/12 = 2/3 → coincident lines.',
                'options' => [
                    ['Coincident lines (dependent & consistent)', true],
                    ['Parallel lines', false],
                    ['Intersecting lines', false],
                    ['Inconsistent lines', false],
                ],
            ],
            [
                'name' => '[Board S2] Solve x/2 + 2y/3 = −1 and x − y/3 = 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3x + 4y = −6 and 3x − y = 9 ⇒ 5y = −15 ⇒ y = −3, x = 2.',
                'options' => [
                    ['x = 2, y = −3', true],
                    ['x = −2, y = 3', false],
                    ['x = 3, y = −2', false],
                    ['x = 1, y = −3', false],
                ],
            ],
            [
                'name' => '[Board S2] Check whether 2x − 2y − 2 = 0 and 4x − 4y − 5 = 0 are consistent or inconsistent.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2/4 = −2/−4 = 1/2 ≠ −2/−5 = 2/5 → parallel, inconsistent.',
                'options' => [
                    ['Inconsistent (parallel lines)', true],
                    ['Consistent (unique solution)', false],
                    ['Dependent (coincident)', false],
                    ['Intersecting lines', false],
                ],
            ],
            [
                'name' => '[Board S2] Solve 3x/2 − 5y/3 = −2 and x/3 + y/2 = 13/6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9x − 10y = −12 and 2x + 3y = 13 ⇒ x = 2, y = 3.',
                'options' => [
                    ['x = 2, y = 3', true],
                    ['x = 3, y = 2', false],
                    ['x = −2, y = 3', false],
                    ['x = 2, y = −3', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Solve 3x − 5y − 4 = 0 and 9x = 2y + 7 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiply first by 3: 9x − 15y = 12. Subtracting from 9x − 2y = 7 gives 13y = −5 ⇒ y = −5/13, x = 9/13.',
                'options' => [
                    ['x = 9/13, y = −5/13', true],
                    ['x = −5/13, y = 9/13', false],
                    ['x = 9/13, y = 5/13', false],
                    ['x = 1, y = −1', false],
                ],
            ],
            [
                'name' => '[Board S2] 10 students took part in a quiz. Number of girls is 4 more than boys. Find the number of boys and girls.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 10, y − x = 4 ⇒ x = 3 boys, y = 7 girls.',
                'options' => [
                    ['3 boys and 7 girls', true],
                    ['4 boys and 6 girls', false],
                    ['2 boys and 8 girls', false],
                    ['5 boys and 5 girls', false],
                ],
            ],
            [
                'name' => '[Board S2] A fraction becomes 9/11 if 2 is added to both numerator and denominator, and 5/6 if 3 is added to both. Find the fraction.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '11x − 9y = −4 and 6x − 5y = −3 ⇒ x = 7, y = 9 → 7/9.',
                'options' => [
                    ['7/9', true],
                    ['9/7', false],
                    ['5/7', false],
                    ['3/5', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum of a two-digit number and its reverse is 66, and the digits differ by 2. Find both possible numbers (Example 10).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 6 and |x − y| = 2 ⇒ (4, 2) or (2, 4) → 42 and 24.',
                'options' => [
                    ['42 and 24', true],
                    ['51 and 15', false],
                    ['33 only', false],
                    ['60 and 6', false],
                ],
            ],
            [
                'name' => '[Board S2] Champa says the number of skirts is 2 less than twice the pants, and 4 less than four times the pants (Example 3). How many pants and skirts did she buy?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'y = 2x − 2 = 4x − 4 ⇒ 2x = 2 ⇒ x = 1, y = 0 (1 pant, 0 skirts).',
                'options' => [
                    ['1 pant and 0 skirts', true],
                    ['2 pants and 2 skirts', false],
                    ['0 pants and 2 skirts', false],
                    ['3 pants and 4 skirts', false],
                ],
            ],
            [
                'name' => '[Board S2] Check whether 5x − 8y + 1 = 0 and 3x − (24/5)y + 3/5 = 0 (Example 2) have no solution, unique solution, or infinitely many solutions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiplying second by 5/3 yields 5x − 8y + 1 = 0 (identical line) → infinitely many solutions.',
                'options' => [
                    ['Infinitely many solutions (coincident lines)', true],
                    ['No solution (parallel lines)', false],
                    ['Unique solution', false],
                    ['Two solutions', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Aftab says: "Seven years ago I was 7 times as old as you. Three years from now I shall be 3 times as old as you." Find their present ages (Example 5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 's − 7 = 7(t − 7) and s + 3 = 3(t + 3) ⇒ t = 12, s = 42.',
                'options' => [
                    ['Aftab = 42 years, daughter = 12 years', true],
                    ['Aftab = 36 years, daughter = 10 years', false],
                    ['Aftab = 45 years, daughter = 15 years', false],
                    ['Aftab = 39 years, daughter = 9 years', false],
                ],
            ],
            [
                'name' => '[Board S2] A cricket coach buys 7 bats and 6 balls for ₹3800, then 3 bats and 5 balls for ₹1750. Find the cost of one bat and one ball.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '7x + 6y = 3800, 3x + 5y = 1750 ⇒ x = ₹500 (bat), y = ₹50 (ball).',
                'options' => [
                    ['Bat = ₹500, ball = ₹50', true],
                    ['Bat = ₹450, ball = ₹60', false],
                    ['Bat = ₹400, ball = ₹100', false],
                    ['Bat = ₹550, ball = ₹40', false],
                ],
            ],
            [
                'name' => '[Board S2] Five years hence, Jacob\'s age will be 3 times his son\'s. Five years ago, Jacob was 7 times his son\'s age. Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 5 = 3(y + 5) and x − 5 = 7(y − 5) ⇒ y = 10, x = 40.',
                'options' => [
                    ['Jacob = 40 years, son = 10 years', true],
                    ['Jacob = 35 years, son = 10 years', false],
                    ['Jacob = 45 years, son = 15 years', false],
                    ['Jacob = 50 years, son = 15 years', false],
                ],
            ],
            [
                'name' => '[Board S2] In a shop, 2 pencils and 3 erasers cost ₹9, and 4 pencils and 6 erasers cost ₹18 (Example 6). What can you conclude?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Both equations are equivalent (18 = 18), giving infinitely many solutions and no unique cost for each item.',
                'options' => [
                    ['Infinitely many solutions; no unique cost can be determined', true],
                    ['Unique cost: pencil = ₹2, eraser = ₹1', false],
                    ['No solution; the shop made an error', false],
                    ['Unique cost: pencil = ₹3, eraser = ₹1', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 — Graphical Verification (Ex 1): For x + 3y = 6 and 2x − 3y = 12, find (i) y when x = 0 in eq 1, (ii) y when x = 0 in eq 2, (iii) intersection point.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Eq 1: (0, 2); Eq 2: (0, −4); common point B = (6, 0).',
                'options' => [
                    ['(i) 2, (ii) −4, (iii) (6, 0)', true],
                    ['(i) 2, (ii) 4, (iii) (6, 0)', false],
                    ['(i) 6, (ii) −4, (iii) (0, 6)', false],
                    ['(i) 2, (ii) −4, (iii) (3, −2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 — Parallel Tracks (Ex 9): Given 2x + 3y = 8 and 4x + 6y = 7, find (i) a₁/a₂, (ii) b₁/b₂ vs c₁/c₂, (iii) number of solutions.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a₁/a₂ = 1/2 = b₁/b₂ ≠ c₁/c₂ (8/7) → 0 solutions (no solution).',
                'options' => [
                    ['(i) 1/2, (ii) 1/2 ≠ 8/7, (iii) 0 (no solution)', true],
                    ['(i) 1/2, (ii) 1/2 = 8/7, (iii) infinitely many', false],
                    ['(i) 2, (ii) 2 ≠ 7/8, (iii) 1 solution', false],
                    ['(i) 1/2, (ii) 1/3 ≠ 8/7, (iii) 1 solution', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 — Garden Dimensions: A rectangular garden has half-perimeter 36 m and length 4 m more than width. Find (i) equation 1, (ii) width, (iii) length and area.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'l + w = 36, l − w = 4 ⇒ w = 16 m, l = 20 m, area = 320 m².',
                'options' => [
                    ['(i) l + w = 36, (ii) 16 m, (iii) 20 m, 320 m²', true],
                    ['(i) 2(l + w) = 36, (ii) 7 m, (iii) 11 m, 77 m²', false],
                    ['(i) l + w = 36, (ii) 14 m, (iii) 18 m, 252 m²', false],
                    ['(i) l + w = 36, (ii) 18 m, (iii) 22 m, 396 m²', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Pair of Linear Equations in Two Variables, Board Set-2', $questionsData);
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
