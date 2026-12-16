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

class Class9MathsChapter13LinearEqBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 13: Two Variables, One Line.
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
                'name' => 'Chapter 13: Two Variables, One Line',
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
                'name' => '[Board S2] In 3y = 5 written in standard form ax + by + c = 0 (Example 1iv), what are (a, b, c)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0x + 3y − 5 = 0 ⇒ a = 0, b = 3, c = −5.',
                'options' => [
                    ['(0, 3, −5)', true],
                    ['(3, 0, −5)', false],
                    ['(0, 3, 5)', false],
                    ['(1, 3, −5)', false],
                ],
            ],
            [
                'name' => '[Board S2] The cost of a notebook (₹t) is twice the cost of a pen (₹p) (Ex Set 13.1 Q3i). Which equation is correct?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't = 2p (Charlie’s equation).',
                'options' => [
                    ['t = 2p', true],
                    ['p = 2t', false],
                    ['t + p = 2', false],
                    ['t − p = 2', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the equation of the y-axis (p.92)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every point on the y-axis has x = 0.',
                'options' => [
                    ['x = 0', true],
                    ['y = 0', false],
                    ['x = 1', false],
                    ['y = x', false],
                ],
            ],
            [
                'name' => '[Board S2] The graph of x = 8 is a straight line parallel to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = constant is a vertical line parallel to the y-axis.',
                'options' => [
                    ['The y-axis', true],
                    ['The x-axis', false],
                    ['The line y = x', false],
                    ['None of these', false],
                ],
            ],
            [
                'name' => '[Board S2] Where does the graph of 4x + 3y = 12 intersect the x-axis (Example 3i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set y = 0: 4x = 12 ⇒ x = 3 ⇒ (3, 0).',
                'options' => [
                    ['(3, 0)', true],
                    ['(0, 4)', false],
                    ['(4, 0)', false],
                    ['(0, 3)', false],
                ],
            ],
            [
                'name' => '[Board S2] Where does the graph of 4x + 3y = 12 intersect the y-axis (Example 3i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set x = 0: 3y = 12 ⇒ y = 4 ⇒ (0, 4).',
                'options' => [
                    ['(0, 4)', true],
                    ['(3, 0)', false],
                    ['(0, 3)', false],
                    ['(4, 0)', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the slope of the line passing through A(−1, 0), B(1, 2), and C(4, 5) (Example 5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slope = (5 − 2) / (4 − 1) = 3/3 = 1.',
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['2', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] When ax + by + c = 0 (b ≠ 0) is rewritten in slope-intercept form y = mx + d, the slope m is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = −(a/b)x − c/b ⇒ m = −a/b.',
                'options' => [
                    ['−a / b', true],
                    ['a / b', false],
                    ['−c / b', false],
                    ['−b / a', false],
                ],
            ],
            [
                'name' => '[Board S2] A loading dock ramp rises 2.5 m over a horizontal run of 4 m (Ex Set 13.3 Q2). What is its slope?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slope = 2.5 / 4 = 5/8 = 0.625.',
                'options' => [
                    ['5/8 (0.625)', true],
                    ['8/5 (1.6)', false],
                    ['2.5', false],
                    ['1.5', false],
                ],
            ],
            [
                'name' => '[Board S2] Rank the three ski hills in Ex Set 13.3 Q1 from LEAST to GREATEST steepness: A (rise 60, run 70), B (rise 60, run 110), C (rise 80, run 100).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slopes: B = 60/110 ≈ 0.545, C = 80/100 = 0.800, A = 60/70 ≈ 0.857. Order: B < C < A.',
                'options' => [
                    ['B, C, A', true],
                    ['A, C, B', false],
                    ['B, A, C', false],
                    ['C, B, A', false],
                ],
            ],
            [
                'name' => '[Board S2] Does the point C(2, 3) satisfy 3x − 7y = 21 (Ex Set 13.2 Q5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3(2) − 7(3) = 6 − 21 = −15 ≠ 21, so No (it does not lie on the line).',
                'options' => [
                    ['No (gives −15 ≠ 21)', true],
                    ['Yes (gives 21)', false],
                    ['Yes, even though it is not on the line', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair of equations 9x + 3y + 12 = 0 and 18x + 6y + 24 = 0 represent (Ex Set 13.5 Q3ii):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9/18 = 3/6 = 12/24 = 1/2 ⇒ coincident lines (infinitely many solutions).',
                'options' => [
                    ['Coincident lines (infinitely many solutions)', true],
                    ['Intersecting lines (unique solution)', false],
                    ['Parallel lines (no solution)', false],
                    ['Perpendicular lines', false],
                ],
            ],
            [
                'name' => '[Board S2] The pair 5x − 4y + 8 = 0 and 7x + 6y − 9 = 0 represent (Ex Set 13.5 Q3i):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/7 ≠ −4/6 ⇒ intersecting lines (unique solution).',
                'options' => [
                    ['Intersecting lines (unique solution)', true],
                    ['Parallel lines (no solution)', false],
                    ['Coincident lines (infinitely many solutions)', false],
                    ['Vertical lines', false],
                ],
            ],
            [
                'name' => '[Board S2] How many lines exist that have a given slope (without specifying a point) (End-of-Chapter Ex Q7i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All parallel lines y = mx + d (varying d) share the same slope m — infinitely many.',
                'options' => [
                    ['Infinitely many', true],
                    ['Exactly one', false],
                    ['Two', false],
                    ['None', false],
                ],
            ],
            [
                'name' => '[Board S2] For what value of k do x + 2y = 3 and (k − 1)x + (k + 1)y = k + 3 represent coincident lines (End-of-Chapter Ex Q10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/(k − 1) = 2/(k + 1) ⇒ k + 1 = 2k − 2 ⇒ k = 3. Check: 3/(3 + 3) = 1/2 matches!',
                'options' => [
                    ['k = 3', true],
                    ['k = 2', false],
                    ['k = 4', false],
                    ['k = −3', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is the slope of the line y = 2x + 1 (p.100)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Comparing with y = mx + d gives m = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['−2', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] If the temperature is 30 °C, what is it in Fahrenheit using F = (9/5)C + 32 (End-of-Chapter Ex Q2ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'F = (9/5)(30) + 32 = 54 + 32 = 86 °F.',
                'options' => [
                    ['86 °F', true],
                    ['80 °F', false],
                    ['95 °F', false],
                    ['62 °F', false],
                ],
            ],
            [
                'name' => '[Board S2] Which statement about linear equation 2x + 3y = 7 is TRUE (Ex Set 13.2 Q6vi)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At (1, 2): 2(1) + 3(2) = 8 ≠ 7, so (1, 2) is NOT a solution. 2x + 3y = 7 has infinitely many solutions.',
                'options' => [
                    ['It has infinitely many solutions.', true],
                    ['It has only one solution.', false],
                    ['The point (1, 2) is a solution.', false],
                    ['It passes through the origin.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The equations 3x + 4y = 7 and 6x + 8y = 14 have the exact same set of solutions. Reason (R): Multiplying both sides of a linear equation by a non-zero constant k does not change its solutions.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 13.2 Q7).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The equation x − y = 10 and 10x − 10y = 101 has a unique solution. Reason (R): When a₁/a₂ = b₁/b₂ ≠ c₁/c₂, the lines are parallel and have no solution.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it has NO solution; p.111). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Convert (1/4)x + (3/5)y − 1/2 = 0 to integer coefficients (p.86).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Multiply through by LCM(4, 5, 2) = 20: 5x + 12y − 10 = 0.',
                'options' => [
                    ['5x + 12y − 10 = 0', true],
                    ['4x + 5y − 2 = 0', false],
                    ['5x + 12y − 1 = 0', false],
                    ['10x + 12y − 5 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 2 (2x + y = 7), find the x- and y-intercepts as ordered pairs.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y-intercept (x = 0): (0, 7). x-intercept (y = 0): (7/2, 0).',
                'options' => [
                    ['(7/2, 0) and (0, 7)', true],
                    ['(7, 0) and (0, 7/2)', false],
                    ['(2, 0) and (0, 7)', false],
                    ['(0, 0) and (7/2, 7)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the number of boys and girls if 10 students took part in a quiz and there are 4 more girls than boys (Ex Set 13.5 Q2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + y = 10, y − x = 4 ⇒ y = 7 girls, x = 3 boys.',
                'options' => [
                    ['3 boys and 7 girls', true],
                    ['4 boys and 6 girls', false],
                    ['2 boys and 8 girls', false],
                    ['5 boys and 5 girls', false],
                ],
            ],
            [
                'name' => '[Board S2] Solve the cat-and-stool puzzle (Ex Set 13.5 Q9): stool + cat − dog = 85 cm and stool + dog − cat = 25 cm. Find the height of the stool.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Add both equations: 2 × stool = 110 ⇒ stool = 55 cm.',
                'options' => [
                    ['55 cm', true],
                    ['60 cm', false],
                    ['50 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Two angles of a triangle are x° and y° with y = 4x, and the third angle is 50° (Example 8). Find x and y.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + 4x + 50° = 180° ⇒ 5x = 130° ⇒ x = 26°, y = 104°.',
                'options' => [
                    ['x = 26°, y = 104°', true],
                    ['x = 20°, y = 80°', false],
                    ['x = 30°, y = 120°', false],
                    ['x = 25°, y = 105°', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Solve the system 2x + y = 6 and 2x − y − 2 = 0 (End-of-Chapter Ex Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Add both equations: 4x = 8 ⇒ x = 2. Then 4 + y = 6 ⇒ y = 2. Solution: (2, 2).',
                'options' => [
                    ['(2, 2)', true],
                    ['(1, 4)', false],
                    ['(3, 0)', false],
                    ['(2, −2)', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum of the digits of a two-digit number is 9, and nine times this number equals twice the number obtained by reversing its digits (Ex Set 13.5 Q1viii). Find the number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 9; 9(10x + y) = 2(10y + x) ⇒ 88x = 11y ⇒ y = 8x. Substituting gives 9x = 9 ⇒ x = 1, y = 8. Number = 18.',
                'options' => [
                    ['18', true],
                    ['81', false],
                    ['27', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S2] Half the perimeter of a rectangular garden, whose length is 4 m more than its width, is 36 m (Ex Set 13.5 Q5). Find its dimensions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l + w = 36 and l − w = 4 ⇒ l = 20 m, w = 16 m.',
                'options' => [
                    ['Length = 20 m, Width = 16 m', true],
                    ['Length = 22 m, Width = 14 m', false],
                    ['Length = 18 m, Width = 18 m', false],
                    ['Length = 24 m, Width = 12 m', false],
                ],
            ],
            [
                'name' => '[Board S2] The difference between two numbers is 26 and one number is three times the other (Ex Set 13.5 Q1ii). Find the numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x − y = 26 and x = 3y ⇒ 2y = 26 ⇒ y = 13, x = 39.',
                'options' => [
                    ['39 and 13', true],
                    ['36 and 12', false],
                    ['42 and 16', false],
                    ['30 and 10', false],
                ],
            ],
            [
                'name' => '[Board S2] A fraction becomes 9/11 if 2 is added to both numerator and denominator, and 5/6 if 3 is added to both (Ex Set 13.5 Q1v). Find the fraction.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '11x − 9y = −4 and 6x − 5y = −3. Solving gives x = 7, y = 9 ⇒ fraction = 7/9.',
                'options' => [
                    ['7/9', true],
                    ['9/7', false],
                    ['5/7', false],
                    ['3/5', false],
                ],
            ],
            [
                'name' => '[Board S2] Meena withdrew ₹2000 from a bank in ₹50 and ₹100 notes only, receiving 25 notes in all (Ex Set 13.5 Q1ix). How many of each note did she receive?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 25, 50x + 100y = 2000 ⇒ x + 2y = 40 ⇒ y = 15 (₹100 notes), x = 10 (₹50 notes).',
                'options' => [
                    ['10 notes of ₹50 and 15 notes of ₹100', true],
                    ['15 notes of ₹50 and 10 notes of ₹100', false],
                    ['12 notes of ₹50 and 13 notes of ₹100', false],
                    ['5 notes of ₹50 and 20 notes of ₹100', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Five years ago, Nuri was thrice as old as Sonu. Ten years later, Nuri will be twice as old as Sonu (Ex Set 13.5 Q1vii). Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'n − 5 = 3(s − 5) ⇒ n − 3s = −10; n + 10 = 2(s + 10) ⇒ n − 2s = 10. Subtracting: s = 20, n = 50.',
                'options' => [
                    ['Nuri = 50 years, Sonu = 20 years', true],
                    ['Nuri = 40 years, Sonu = 15 years', false],
                    ['Nuri = 45 years, Sonu = 20 years', false],
                    ['Nuri = 55 years, Sonu = 25 years', false],
                ],
            ],
            [
                'name' => '[Board S2] The coach of a cricket team buys 7 bats and 6 balls for ₹8880, and later 3 bats and 5 balls for ₹4000 (Ex Set 13.5 Q1iii). Find the cost of each bat and each ball.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '7x + 6y = 8880 and 3x + 5y = 4000. Multiply (1) by 5 and (2) by 6: 35x + 30y = 44400, 18x + 30y = 24000 ⇒ 17x = 20400 ⇒ x = ₹1200 (bat), y = ₹80 (ball).',
                'options' => [
                    ['Bat = ₹1200, Ball = ₹80', true],
                    ['Bat = ₹1100, Ball = ₹140', false],
                    ['Bat = ₹1200, Ball = ₹100', false],
                    ['Bat = ₹1000, Ball = ₹200', false],
                ],
            ],
            [
                'name' => '[Board S2] A lending library has a fixed charge for the first 3 days and an extra charge per day thereafter (Ex Set 13.5 Q1x). Saritha paid ₹27 for 7 days and Susy paid ₹21 for 5 days. Find the fixed charge and extra daily charge.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 4y = 27 and x + 2y = 21 ⇒ 2y = 6 ⇒ y = ₹3/day, x = ₹15 fixed charge.',
                'options' => [
                    ['Fixed = ₹15, Extra = ₹3/day', true],
                    ['Fixed = ₹12, Extra = ₹4/day', false],
                    ['Fixed = ₹15, Extra = ₹4/day', false],
                    ['Fixed = ₹18, Extra = ₹2/day', false],
                ],
            ],
            [
                'name' => '[Board S2] In a cyclic quadrilateral ABCD, ∠A = (x + 7)°, ∠B = (y + 8)°, ∠C = (3y + 23)°, and ∠D = (4x + 12)° (End-of-Chapter Ex Q14). Find all four angles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Opposite angles sum to 180°: x + 3y = 150 and 4x + y = 160 ⇒ x = 30, y = 40. Angles: A = 37°, B = 48°, C = 143°, D = 132°.',
                'options' => [
                    ['37°, 48°, 143°, 132°', true],
                    ['40°, 50°, 140°, 130°', false],
                    ['37°, 132°, 143°, 48°', false],
                    ['35°, 55°, 145°, 125°', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Science Exhibition Tickets, p.104): Group A buys 2 adult and 3 child tickets for ₹600. Group B buys 3 adult and 2 child tickets for ₹700. Find the price of each ticket.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2x + 3y = 600, 3x + 2y = 700. Add: 5(x + y) = 1300 ⇒ x + y = 260. Subtract: x − y = 100 ⇒ x = ₹180 (adult), y = ₹80 (child).',
                'options' => [
                    ['Adult = ₹180, Child = ₹80', true],
                    ['Adult = ₹150, Child = ₹100', false],
                    ['Adult = ₹200, Child = ₹50', false],
                    ['Adult = ₹160, Child = ₹90', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Robot Paths, End-of-Chapter Ex Q11i): Robot 1 starts at (0, 0) and moves 3 units right, 4 units up repeatedly. Robot 2 starts at (10, 0) and moves 1 unit right, 2 units up repeatedly. Where do their paths intersect?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'R1: y = (4/3)x. R2: y = 2(x − 10). Setting equal: (4/3)x = 2x − 20 ⇒ (2/3)x = 20 ⇒ x = 30, y = 40.',
                'options' => [
                    ['(30, 40)', true],
                    ['(20, 30)', false],
                    ['(15, 20)', false],
                    ['Parallel — never intersect', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Jacob’s Digital Watch, End-of-Chapter Ex Q12): Jacob’s watch reads “a” minutes after 2:00. Fifteen minutes later it reads “b” minutes after 3:00, and a = 6b. What time was it on the second look?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(60 − a) + b = 15 ⇒ a − b = 45. With a = 6b: 5b = 45 ⇒ b = 9, a = 54. First time 2:54; second time 3:09.',
                'options' => [
                    ['3:09', true],
                    ['3:12', false],
                    ['3:06', false],
                    ['3:10', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Two Variables, One Line, Board Set-2', $questionsData);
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
