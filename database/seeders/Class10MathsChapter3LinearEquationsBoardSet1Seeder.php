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

class Class10MathsChapter3LinearEquationsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 3: Pair of Linear Equations in Two Variables.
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
                'name' => '[Board S1] A pair of linear equations which has NO solution is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2: a pair with no solution is called inconsistent.',
                'options' => [
                    ['inconsistent', true],
                    ['consistent', false],
                    ['dependent', false],
                    ['coincident', false],
                ],
            ],
            [
                'name' => '[Board S1] If a₁/a₂ ≠ b₁/b₂, then the lines represented by the pair of linear equations are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When a₁/a₂ ≠ b₁/b₂, the lines intersect at a unique point.',
                'options' => [
                    ['intersecting', true],
                    ['parallel', false],
                    ['coincident', false],
                    ['perpendicular always', false],
                ],
            ],
            [
                'name' => '[Board S1] If a₁/a₂ = b₁/b₂ ≠ c₁/c₂, the pair of equations has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The lines are parallel and therefore have no solution.',
                'options' => [
                    ['no solution', true],
                    ['a unique solution', false],
                    ['infinitely many solutions', false],
                    ['two solutions', false],
                ],
            ],
            [
                'name' => '[Board S1] The pair x − 2y = 0 and 3x + 4y − 20 = 0 (Table 3.1) represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁/a₂ = 1/3 ≠ b₁/b₂ = −2/4, so the lines intersect at one point.',
                'options' => [
                    ['intersecting lines', true],
                    ['parallel lines', false],
                    ['coincident lines', false],
                    ['horizontal lines', false],
                ],
            ],
            [
                'name' => '[Board S1] The pair 2x + 3y − 9 = 0 and 4x + 6y − 18 = 0 has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 3/6 = −9/−18 = 1/2, so the lines coincide (infinitely many solutions).',
                'options' => [
                    ['infinitely many solutions', true],
                    ['no solution', false],
                    ['exactly one solution', false],
                    ['exactly two solutions', false],
                ],
            ],
            [
                'name' => '[Board S1] The pair x + 2y − 4 = 0 and 2x + 4y − 12 = 0 represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = 2/4 ≠ −4/−12, so the lines are parallel.',
                'options' => [
                    ['parallel lines', true],
                    ['intersecting lines', false],
                    ['coincident lines', false],
                    ['vertical lines', false],
                ],
            ],
            [
                'name' => '[Board S1] The solution of x + y = 14 and x − y = 4 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 2x = 18 ⇒ x = 9; then y = 14 − 9 = 5.',
                'options' => [
                    ['x = 9, y = 5', true],
                    ['x = 5, y = 9', false],
                    ['x = 10, y = 4', false],
                    ['x = 8, y = 6', false],
                ],
            ],
            [
                'name' => '[Board S1] In the substitution method, if eliminating a variable yields a TRUE statement like 18 = 18, the pair has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3.1: a true variable-free statement means infinitely many solutions.',
                'options' => [
                    ['infinitely many solutions', true],
                    ['no solution', false],
                    ['unique solution (0, 0)', false],
                    ['no real coefficients', false],
                ],
            ],
            [
                'name' => '[Board S1] In the elimination method, if subtracting equations yields 0 = 9 (false), the system is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A false statement means no solution (inconsistent), as in Example 9.',
                'options' => [
                    ['inconsistent (no solution)', true],
                    ['consistent with unique solution', false],
                    ['dependent (consistent)', false],
                    ['always intersecting', false],
                ],
            ],
            [
                'name' => '[Board S1] For which value of k do the lines 2x + 3y = 5 and 4x + ky = 10 coincide?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 3/k = 5/10 ⇒ k = 6.',
                'options' => [
                    ['6', true],
                    ['−6', false],
                    ['3', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] A pair of lines parallel to each other is described by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Parallel condition is a₁/a₂ = b₁/b₂ ≠ c₁/c₂.',
                'options' => [
                    ['a₁/a₂ = b₁/b₂ ≠ c₁/c₂', true],
                    ['a₁/a₂ ≠ b₁/b₂', false],
                    ['a₁/a₂ = b₁/b₂ = c₁/c₂', false],
                    ['a₁/a₂ = c₁/c₂ ≠ b₁/b₂', false],
                ],
            ],
            [
                'name' => '[Board S1] The solution of √2x + √3y = 0 and √3x − √8y = 0 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Homogeneous system with non-proportional coefficients has unique solution (0, 0).',
                'options' => [
                    ['x = 0, y = 0', true],
                    ['x = √2, y = √3', false],
                    ['x = 1, y = −1', false],
                    ['no solution', false],
                ],
            ],
            [
                'name' => '[Board S1] On comparing ratios, the lines 5x − 4y + 8 = 0 and 7x + 6y − 9 = 0:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/7 ≠ −4/6, so they intersect at a point.',
                'options' => [
                    ['intersect at a point', true],
                    ['are parallel', false],
                    ['are coincident', false],
                    ['never meet', false],
                ],
            ],
            [
                'name' => '[Board S1] The lines 9x + 3y + 12 = 0 and 18x + 6y + 24 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9/18 = 3/6 = 12/24 = 1/2 → coincident lines.',
                'options' => [
                    ['coincident', true],
                    ['parallel', false],
                    ['intersecting at one point', false],
                    ['inconsistent', false],
                ],
            ],
            [
                'name' => '[Board S1] The lines 6x − 3y + 10 = 0 and 2x − y + 9 = 0 are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6/2 = −3/−1 = 3 ≠ 10/9 → parallel lines.',
                'options' => [
                    ['parallel', true],
                    ['coincident', false],
                    ['intersecting', false],
                    ['dependent', false],
                ],
            ],
            [
                'name' => '[Board S1] The value of x in the solution of 3x + 4y = 10 and 2x − 2y = 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiply second by 2: 4x − 4y = 4. Adding gives 7x = 14 ⇒ x = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S1] The difference between two numbers is 26 and one number is three times the other. The numbers are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3y − y = 26 ⇒ y = 13, x = 39.',
                'options' => [
                    ['39 and 13', true],
                    ['40 and 14', false],
                    ['36 and 12', false],
                    ['52 and 26', false],
                ],
            ],
            [
                'name' => '[Board S1] A dependent pair of linear equations in two variables is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2: a dependent pair has infinitely many solutions, hence is always consistent.',
                'options' => [
                    ['consistent', true],
                    ['inconsistent', false],
                    ['parallel', false],
                    ['without solution', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The pair x + 3y = 6 and 2x − 3y = 12 is consistent. Reason (R): The lines intersect at the point (6, 0).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and intersecting at (6, 0) explains consistency (Example 1).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): Two rails x + 2y − 4 = 0 and 2x + 4y − 12 = 0 cross each other. Reason (R): Parallel lines have no common solution.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = 2/4 ≠ −4/−12, so the rails are parallel and never cross (A is false). R is true.',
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
                'name' => '[Board S1] Solve s − t = 3 and s/3 + t/2 = 6 by substitution.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = t + 3 ⇒ 2(t+3) + 3t = 36 ⇒ 5t = 30 ⇒ t = 6, s = 9.',
                'options' => [
                    ['s = 9, t = 6', true],
                    ['s = 6, t = 9', false],
                    ['s = 12, t = 9', false],
                    ['s = 8, t = 5', false],
                ],
            ],
            [
                'name' => '[Board S1] The larger of two supplementary angles exceeds the smaller by 18°. Find the angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + y = 180 and x − y = 18 ⇒ 2x = 198 ⇒ x = 99°, y = 81°.',
                'options' => [
                    ['99° and 81°', true],
                    ['100° and 80°', false],
                    ['95° and 85°', false],
                    ['108° and 72°', false],
                ],
            ],
            [
                'name' => '[Board S1] Determine whether 3x + 2y = 5 and 2x − 3y = 7 are consistent or inconsistent.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3/2 ≠ 2/−3, so lines intersect (unique solution, consistent).',
                'options' => [
                    ['Consistent (unique solution)', true],
                    ['Inconsistent (no solution)', false],
                    ['Dependent (infinitely many)', false],
                    ['Parallel lines', false],
                ],
            ],
            [
                'name' => '[Board S1] Half the perimeter of a rectangular garden (length 4 m more than width) is 36 m. Find its dimensions.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'l + w = 36, l − w = 4 ⇒ l = 20 m, w = 16 m.',
                'options' => [
                    ['Length = 20 m, width = 16 m', true],
                    ['Length = 22 m, width = 14 m', false],
                    ['Length = 18 m, width = 18 m', false],
                    ['Length = 24 m, width = 12 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve 0.2x + 0.3y = 1.3 and 0.4x + 0.5y = 2.3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Multiply by 10: 2x + 3y = 13, 4x + 5y = 23 ⇒ x = 2, y = 3.',
                'options' => [
                    ['x = 2, y = 3', true],
                    ['x = 3, y = 2', false],
                    ['x = 1, y = 4', false],
                    ['x = 4, y = 1', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Solve 2x + 3y = 11 and 2x − 4y = −24, and find m for which y = mx + 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Subtracting gives 7y = 35 ⇒ y = 5, x = −2. Then 5 = −2m + 3 ⇒ m = −1.',
                'options' => [
                    ['x = −2, y = 5; m = −1', true],
                    ['x = 2, y = 5; m = 1', false],
                    ['x = −2, y = 5; m = 1', false],
                    ['x = 5, y = −2; m = −1', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve 7x − 15y = 2 and x + 2y = 3 by substitution (Example 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = 3 − 2y ⇒ 7(3 − 2y) − 15y = 2 ⇒ 29y = 19 ⇒ y = 19/29, x = 49/29.',
                'options' => [
                    ['x = 49/29, y = 19/29', true],
                    ['x = 19/29, y = 49/29', false],
                    ['x = 49/29, y = −19/29', false],
                    ['x = 2, y = 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve x + y = 5 and 2x − 3y = 4 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3x + 3y = 15 added to 2x − 3y = 4 gives 5x = 19 ⇒ x = 19/5, y = 6/5.',
                'options' => [
                    ['x = 19/5, y = 6/5', true],
                    ['x = 6/5, y = 19/5', false],
                    ['x = 4, y = 1', false],
                    ['x = 3, y = 2', false],
                ],
            ],
            [
                'name' => '[Board S1] 5 pencils and 7 pens cost ₹50, while 7 pencils and 5 pens cost ₹46. Find the cost of one pencil and one pen.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Adding: 12(x+y) = 96 ⇒ x+y = 8; subtracting: 2(x−y) = −4 ⇒ x−y = −2 ⇒ x = 3, y = 5.',
                'options' => [
                    ['Pencil = ₹3, pen = ₹5', true],
                    ['Pencil = ₹5, pen = ₹3', false],
                    ['Pencil = ₹4, pen = ₹4', false],
                    ['Pencil = ₹2, pen = ₹6', false],
                ],
            ],
            [
                'name' => '[Board S1] If we add 1 to numerator and subtract 1 from denominator, a fraction reduces to 1. If we only add 1 to denominator, it becomes 1/2. Find the fraction.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + 1 = y − 1 ⇒ x − y = −2; 2x = y + 1 ⇒ x = 3, y = 5 → fraction 3/5.',
                'options' => [
                    ['3/5', true],
                    ['5/3', false],
                    ['2/5', false],
                    ['4/7', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of digits of a two-digit number is 9. Nine times this number is twice the number obtained by reversing the digits. Find the number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 9; 9(10x + y) = 2(10y + x) ⇒ 88x = 11y ⇒ y = 8x ⇒ x = 1, y = 8 → 18.',
                'options' => [
                    ['18', true],
                    ['81', false],
                    ['27', false],
                    ['36', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Taxi charges consist of a fixed charge plus a per-km charge. For 10 km the charge is ₹105 and for 15 km it is ₹155. Find fixed charge, charge per km, and fare for 25 km.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 10y = 105, x + 15y = 155 ⇒ y = ₹10/km, x = ₹5. For 25 km: 5 + 25(10) = ₹255.',
                'options' => [
                    ['Fixed = ₹5, per km = ₹10, 25 km = ₹255', true],
                    ['Fixed = ₹10, per km = ₹10, 25 km = ₹260', false],
                    ['Fixed = ₹5, per km = ₹12, 25 km = ₹305', false],
                    ['Fixed = ₹15, per km = ₹9, 25 km = ₹240', false],
                ],
            ],
            [
                'name' => '[Board S1] Ratio of incomes of two persons is 9 : 7 and ratio of expenditures is 4 : 3. Each saves ₹2000/month. Find their monthly incomes (Example 8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '9x − 4y = 2000, 7x − 3y = 2000 ⇒ x = 2000, y = 4000. Incomes: ₹18,000 and ₹14,000.',
                'options' => [
                    ['₹18,000 and ₹14,000', true],
                    ['₹16,000 and ₹12,000', false],
                    ['₹20,000 and ₹16,000', false],
                    ['₹27,000 and ₹21,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Five years ago, Nuri was thrice as old as Sonu. Ten years later, Nuri will be twice as old as Sonu. Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x − 5 = 3(y − 5) and x + 10 = 2(y + 10) ⇒ y = 20, x = 50.',
                'options' => [
                    ['Nuri = 50 years, Sonu = 20 years', true],
                    ['Nuri = 40 years, Sonu = 15 years', false],
                    ['Nuri = 45 years, Sonu = 18 years', false],
                    ['Nuri = 60 years, Sonu = 25 years', false],
                ],
            ],
            [
                'name' => '[Board S1] Draw the graphs of x − y + 1 = 0 and 3x + 2y − 12 = 0 (Ex 3.1 Q7). What are the vertices of the triangle formed by these lines and the x-axis?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x-intercepts are (−1, 0) and (4, 0); intersection of the two lines is (2, 3).',
                'options' => [
                    ['(−1, 0), (4, 0), and (2, 3)', true],
                    ['(1, 0), (4, 0), and (2, 3)', false],
                    ['(−1, 0), (6, 0), and (3, 2)', false],
                    ['(0, 1), (0, 6), and (2, 3)', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 — Village Fair (Akhila): Hoopla plays y = x/2 and total cost 3x + 4y = 20. Find (i) x in terms of y, (ii) number of Giant Wheel rides, (iii) Hoopla games played.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x = 2y; 3(2y) + 4y = 20 ⇒ 10y = 20 ⇒ y = 2, x = 4.',
                'options' => [
                    ['(i) x = 2y, (ii) 4 rides, (iii) 2 games', true],
                    ['(i) x = y/2, (ii) 2 rides, (iii) 4 games', false],
                    ['(i) x = 2y, (ii) 6 rides, (iii) 3 games', false],
                    ['(i) x = 2y, (ii) 5 rides, (iii) 2 games', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 — Bank Withdrawal (Meena): Withdrew ₹2000 in 25 notes of ₹50 and ₹100 only. Find (i) equation for note count, (ii) ₹50 notes, (iii) ₹100 notes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + y = 25, 50x + 100y = 2000 ⇒ x + 2y = 40 ⇒ y = 15 (₹100 notes), x = 10 (₹50 notes).',
                'options' => [
                    ['(i) x + y = 25, (ii) 10 notes, (iii) 15 notes', true],
                    ['(i) x + y = 25, (ii) 15 notes, (iii) 10 notes', false],
                    ['(i) x + y = 20, (ii) 12 notes, (iii) 13 notes', false],
                    ['(i) x + y = 25, (ii) 5 notes, (iii) 20 notes', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 — Lending Library: Fixed charge for first 3 days plus daily extra charge. Saritha paid ₹27 (7 days) and Susy paid ₹21 (5 days). Find (i) equation for Saritha, (ii) extra charge/day, (iii) fixed charge.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + 4y = 27, x + 2y = 21 ⇒ 2y = 6 ⇒ y = ₹3/day, x = ₹15.',
                'options' => [
                    ['(i) x + 4y = 27, (ii) ₹3/day, (iii) ₹15', true],
                    ['(i) x + 7y = 27, (ii) ₹3/day, (iii) ₹15', false],
                    ['(i) x + 4y = 27, (ii) ₹5/day, (iii) ₹7', false],
                    ['(i) x + 4y = 27, (ii) ₹4/day, (iii) ₹11', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Pair of Linear Equations in Two Variables, Board Set-1', $questionsData);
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
