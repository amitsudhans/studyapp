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

class Class9MathsChapter13LinearEqBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 13: Two Variables, One Line.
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
                'name' => '[Board S1] What is the standard form of a linear equation in two variables (Section 13.1.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'ax + by + c = 0, where a, b, c are real numbers and a, b are not both zero.',
                'options' => [
                    ['ax + by + c = 0 (a and b not both zero)', true],
                    ['ax² + by + c = 0', false],
                    ['axy + c = 0', false],
                    ['y = mx² + d', false],
                ],
            ],
            [
                'name' => '[Board S1] Write the equation 5x + 2y = 2.7 in standard form ax + by + c = 0 and identify c (Example 1i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5x + 2y − 2.7 = 0 ⇒ c = −2.7 (or −5x − 2y + 2.7 = 0 with c = 2.7).',
                'options' => [
                    ['5x + 2y − 2.7 = 0; c = −2.7', true],
                    ['5x + 2y + 2.7 = 0; c = 2.7', false],
                    ['5x − 2y − 2.7 = 0; c = −2.7', false],
                    ['2x + 5y − 2.7 = 0; c = −2.7', false],
                ],
            ],
            [
                'name' => '[Board S1] How many solutions does a single linear equation in two variables (e.g., 3x + 2y = 12) have (p.88)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For any value assigned to x, we get a unique corresponding value of y — hence infinitely many solutions.',
                'options' => [
                    ['Infinitely many solutions', true],
                    ['Only one solution', false],
                    ['Exactly two solutions', false],
                    ['No solution', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following ordered pairs is NOT a solution of 3x + 2y = 12 (p.88)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At (1, 3): 3(1) + 2(3) = 9 ≠ 12.',
                'options' => [
                    ['(1, 3)', true],
                    ['(2, 3)', false],
                    ['(4, 0)', false],
                    ['(0, 6)', false],
                ],
            ],
            [
                'name' => '[Board S1] When c = 0 in ax + by + c = 0, the graph of the line always passes through (p.92):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Substituting (0, 0) gives a(0) + b(0) = 0, which is always satisfied — so it passes through the origin.',
                'options' => [
                    ['The origin (0, 0)', true],
                    ['The point (1, 1)', false],
                    ['The point (0, 1)', false],
                    ['The point (1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the equation of the x-axis (p.92)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every point on the x-axis has y-coordinate 0, so its equation is y = 0.',
                'options' => [
                    ['y = 0', true],
                    ['x = 0', false],
                    ['x + y = 0', false],
                    ['x = y', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the slope of the line passing through A(2, 0) and B(4, 3) (Fig. 13.7, p.96)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slope = Rise / Run = (3 − 0) / (4 − 2) = 3/2.',
                'options' => [
                    ['3/2', true],
                    ['2/3', false],
                    ['−3/2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the slope of the line passing through A(−4, 5) and B(−1, 2) (Example 6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slope = (2 − 5) / (−1 − (−4)) = −3 / 3 = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−3', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S1] In the slope-intercept form y = mx + d (p.98), what do m and d represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'm is the slope (gradient) and d is the y-intercept — the line cuts the y-axis at (0, d).',
                'options' => [
                    ['m = slope, d = y-intercept', true],
                    ['m = y-intercept, d = slope', false],
                    ['m = x-intercept, d = y-intercept', false],
                    ['m = constant, d = variable', false],
                ],
            ],
            [
                'name' => '[Board S1] Rewrite 5x + y = 3 in slope-intercept form y = mx + d (p.99). What are its slope and y-intercept?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = −5x + 3 ⇒ slope m = −5, y-intercept d = 3.',
                'options' => [
                    ['m = −5, d = 3', true],
                    ['m = 5, d = 3', false],
                    ['m = −5, d = −3', false],
                    ['m = 3, d = −5', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the slope of the horizontal line y = 5 (Fig. 13.12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A horizontal line has rise = 0, so its slope is 0.',
                'options' => [
                    ['0', true],
                    ['5', false],
                    ['Undefined', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the slope of the vertical line x = 2 (Fig. 13.13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A vertical line has run = 0, causing division by 0, so its slope is undefined.',
                'options' => [
                    ['Undefined', true],
                    ['0', false],
                    ['2', false],
                    ['−2', false],
                ],
            ],
            [
                'name' => '[Board S1] A pair of linear equations a₁x + b₁y + c₁ = 0 and a₂x + b₂y + c₂ = 0 has a UNIQUE solution when (p.111):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When a₁/a₂ ≠ b₁/b₂, the two lines intersect at a single point.',
                'options' => [
                    ['a₁/a₂ ≠ b₁/b₂', true],
                    ['a₁/a₂ = b₁/b₂ = c₁/c₂', false],
                    ['a₁/a₂ = b₁/b₂ ≠ c₁/c₂', false],
                    ['a₁ = b₁ = 0', false],
                ],
            ],
            [
                'name' => '[Board S1] When a₁/a₂ = b₁/b₂ ≠ c₁/c₂, the graphs of the two linear equations are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Parallel lines never intersect, so there is no solution.',
                'options' => [
                    ['Parallel (no solution)', true],
                    ['Intersecting (unique solution)', false],
                    ['Coincident (infinitely many solutions)', false],
                    ['Perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Chinese text (compiled ~2000 years ago) devotes the chapter fangcheng to solving systems of linear equations by column elimination (p.112)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Nine Chapters on the Mathematical Art (fangcheng).',
                'options' => [
                    ['Nine Chapters on the Mathematical Art', true],
                    ['Elements', false],
                    ['Āryabhaṭīya', false],
                    ['Liber Algorismi', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the formula for the x-intercept of the line y = mx + c (m ≠ 0) (End-of-Chapter Ex Q5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set y = 0: mx + c = 0 ⇒ x = −c/m.',
                'options' => [
                    ['x = −c / m', true],
                    ['x = c / m', false],
                    ['x = −m / c', false],
                    ['x = c', false],
                ],
            ],
            [
                'name' => '[Board S1] How many lines exist that have a given slope AND pass through a given point (End-of-Chapter Ex Q7ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Infinitely many lines share a given slope, but exactly ONE passes through a given point.',
                'options' => [
                    ['Exactly one', true],
                    ['Infinitely many', false],
                    ['Two', false],
                    ['None', false],
                ],
            ],
            [
                'name' => '[Board S1] The linear equation 6x − 3y + 10 = 0 and 2x − y + 9 = 0 represent (Ex Set 13.5 Q3iii):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁/a₂ = 6/2 = 3, b₁/b₂ = (−3)/(−1) = 3, c₁/c₂ = 10/9 ≠ 3 ⇒ parallel lines (no solution).',
                'options' => [
                    ['Parallel lines (no solution)', true],
                    ['Intersecting lines (unique solution)', false],
                    ['Coincident lines (infinitely many solutions)', false],
                    ['Perpendicular lines', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The pair of equations 2x + 3y = 9 and 4x + 6y = 18 has infinitely many solutions. Reason (R): Here a₁/a₂ = b₁/b₂ = c₁/c₂ = 1/2, so both equations represent the same line.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Example 13).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The point (4, 10) lies on the line y = 3x. Reason (R): Every point on the graph of a linear equation satisfies the equation.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (at x = 4, y = 3(4) = 12 ≠ 10). R is true (End-of-Chapter Ex Q1iv).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Write a linear equation in two variables with a = 3, b = 0, and c = −1/5 (Ex Set 13.1 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3x + 0·y − 1/5 = 0 (or 15x + 0·y − 1 = 0).',
                'options' => [
                    ['3x + 0y − 1/5 = 0', true],
                    ['0x + 3y − 1/5 = 0', false],
                    ['3x + y − 1/5 = 0', false],
                    ['3x + 0y + 1/5 = 0', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of a and b if (−3, 4) is a solution of both 3ax + 4y = −2 and 2x + by = 14 (Example 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3a(−3) + 16 = −2 ⇒ −9a = −18 ⇒ a = 2. 2(−3) + 4b = 14 ⇒ 4b = 20 ⇒ b = 5.',
                'options' => [
                    ['a = 2, b = 5', true],
                    ['a = −2, b = 5', false],
                    ['a = 2, b = −5', false],
                    ['a = 5, b = 2', false],
                ],
            ],
            [
                'name' => '[Board S1] A wheelchair accessibility ramp must have slope 1 cm rise to 12 cm run (Ex Set 13.3 Q4). What horizontal length is needed for a stair height of 18 cm?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1/12 = 18/run ⇒ run = 12 × 18 = 216 cm (2.16 m).',
                'options' => [
                    ['216 cm (2.16 m)', true],
                    ['180 cm (1.80 m)', false],
                    ['150 cm (1.50 m)', false],
                    ['240 cm (2.40 m)', false],
                ],
            ],
            [
                'name' => '[Board S1] Verify whether (4, 3) is a solution of 5x − 6y = 2 (Ex Set 13.2 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LHS = 5(4) − 6(3) = 20 − 18 = 2 = RHS. Yes, (4, 3) is a solution.',
                'options' => [
                    ['Yes, because 5(4) − 6(3) = 2', true],
                    ['No, because 5(4) − 6(3) = 4', false],
                    ['No, because (4, 3) is in Quadrant I', false],
                    ['Yes, because 4 + 3 = 7', false],
                ],
            ],
            [
                'name' => '[Board S1] For what values of p does the pair 4x + py + 8 = 0 and 2x + 2y + 2 = 0 have a unique solution (End-of-Chapter Ex Q8)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Unique solution ⇔ a₁/a₂ ≠ b₁/b₂ ⇒ 4/2 ≠ p/2 ⇒ p ≠ 4.',
                'options' => [
                    ['All real values of p except 4 (p ≠ 4)', true],
                    ['Only p = 4', false],
                    ['Only p = 2', false],
                    ['All real values of p except 2', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] If (2, −1) is a solution of both 2mx + 3y = 7 and 4x + ny = −10, find m and n (Ex Set 13.2 Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2m(2) + 3(−1) = 7 ⇒ 4m = 10 ⇒ m = 2.5 (5/2). 4(2) + n(−1) = −10 ⇒ 8 − n = −10 ⇒ n = 18.',
                'options' => [
                    ['m = 2.5 (5/2), n = 18', true],
                    ['m = 2, n = 18', false],
                    ['m = 2.5, n = −18', false],
                    ['m = 5, n = 18', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve 7x − 15y = 2 and x + 2y = 3 by the substitution method (Example 7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = 3 − 2y ⇒ 7(3 − 2y) − 15y = 2 ⇒ 21 − 29y = 2 ⇒ y = 19/29. Then x = 3 − 38/29 = 49/29.',
                'options' => [
                    ['x = 49/29, y = 19/29', true],
                    ['x = 19/29, y = 49/29', false],
                    ['x = 49/29, y = −19/29', false],
                    ['x = 2, y = 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve the system x + 3y = 6 and 2x − 3y = 12 (Example 11).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Add both equations: 3x = 18 ⇒ x = 6. Substitute in first: 6 + 3y = 6 ⇒ y = 0. Unique solution (6, 0).',
                'options' => [
                    ['(6, 0) — unique solution', true],
                    ['(0, 6) — unique solution', false],
                    ['(3, −2) — unique solution', false],
                    ['No solution', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of two integers is +5 and their difference is −21 (Ex Set 13.5 Q1i). Find the two numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 5, x − y = −21. Adding: 2x = −16 ⇒ x = −8. Then y = 5 − (−8) = 13.',
                'options' => [
                    ['−8 and 13', true],
                    ['8 and −13', false],
                    ['−13 and 18', false],
                    ['−10 and 15', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve the Mahāvīrāchārya problem (Gaṇita sāra saṅgraha, c. 850 CE, Ex Set 13.5 Q7): 9x + 7y = 107 and 7x + 9y = 101.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Add: 16(x + y) = 208 ⇒ x + y = 13. Subtract: 2(x − y) = 6 ⇒ x − y = 3. Hence x = 8 (citron), y = 5 (wood-apple).',
                'options' => [
                    ['x = 8, y = 5', true],
                    ['x = 5, y = 8', false],
                    ['x = 9, y = 4', false],
                    ['x = 7, y = 6', false],
                ],
            ],
            [
                'name' => '[Board S1] 5 pencils and 7 pens together cost ₹50, whereas 7 pencils and 5 pens cost ₹46 (Ex Set 13.5 Q8). Find the cost of each.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Add: 12(x + y) = 96 ⇒ x + y = 8. Subtract: 2(y − x) = 4 ⇒ y − x = 2. Hence pencil x = ₹3, pen y = ₹5.',
                'options' => [
                    ['Pencil = ₹3, Pen = ₹5', true],
                    ['Pencil = ₹5, Pen = ₹3', false],
                    ['Pencil = ₹4, Pen = ₹4', false],
                    ['Pencil = ₹2, Pen = ₹6', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] The ratio of incomes of two persons is 9 : 7 and expenditures is 4 : 3 (Example 9). Each saves ₹2000 per month. Find their monthly incomes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '9x − 4y = 2000 and 7x − 3y = 2000. Multiply (1) by 3 and (2) by 4: 27x − 12y = 6000, 28x − 12y = 8000 ⇒ x = 2000. Incomes: 9×2000 = ₹18,000 and 7×2000 = ₹14,000.',
                'options' => [
                    ['₹18,000 and ₹14,000', true],
                    ['₹16,000 and ₹12,000', false],
                    ['₹20,000 and ₹16,000', false],
                    ['₹9,000 and ₹7,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Taxi charges consist of a fixed charge plus a charge per km (Ex Set 13.5 Q1iv). 10 km costs ₹155 and 15 km costs ₹220. Find the fixed charge, rate/km, and fare for 25 km.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 10y = 155, x + 15y = 220 ⇒ 5y = 65 ⇒ y = ₹13/km, x = ₹25. For 25 km: 25 + 25(13) = ₹350.',
                'options' => [
                    ['Fixed = ₹25, Rate = ₹13/km, 25 km fare = ₹350', true],
                    ['Fixed = ₹20, Rate = ₹13/km, 25 km fare = ₹345', false],
                    ['Fixed = ₹25, Rate = ₹12/km, 25 km fare = ₹325', false],
                    ['Fixed = ₹35, Rate = ₹12/km, 25 km fare = ₹335', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of a and b for which (a + b)x − 2by = 5a + 2b + 1 and 3x − y = 14 have infinitely many solutions (End-of-Chapter Ex Q9).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a + b)/3 = 2b/1 = (5a + 2b + 1)/14. From a + b = 6b ⇒ a = 5b. From 28b = 25b + 2b + 1 ⇒ b = 1, a = 5.',
                'options' => [
                    ['a = 5, b = 1', true],
                    ['a = 1, b = 5', false],
                    ['a = 3, b = 2', false],
                    ['a = 5, b = −1', false],
                ],
            ],
            [
                'name' => '[Board S1] A train travelling at uniform speed takes 6 hours less if speed increases by 6 km/h, and 6 hours more if speed decreases by 4 km/h (End-of-Chapter Ex Q15). Find speed and distance.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let speed = s, distance = d = st. (s+6)(t−6) = st ⇒ −6s + 6t = 36 ⇒ t − s = 6. (s−4)(t+6) = st ⇒ 6s − 4t = 24. Substitute t = s + 6: 6s − 4(s + 6) = 24 ⇒ 2s = 48 ⇒ s = 24 km/h, t = 30 h, d = 720 km.',
                'options' => [
                    ['Speed = 24 km/h, Distance = 720 km', true],
                    ['Speed = 30 km/h, Distance = 720 km', false],
                    ['Speed = 24 km/h, Distance = 600 km', false],
                    ['Speed = 20 km/h, Distance = 600 km', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Water Tank Graph, End-of-Chapter Ex Q1): Water level y (cm) after x minutes follows y = 3x. (a) What is the height after 5 minutes? (b) How many minutes to reach 21 cm?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(a) y = 3(5) = 15 cm. (b) 21 = 3x ⇒ x = 7 minutes.',
                'options' => [
                    ['15 cm and 7 minutes', true],
                    ['12 cm and 7 minutes', false],
                    ['15 cm and 6 minutes', false],
                    ['18 cm and 8 minutes', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Mobile Plan Comparison, End-of-Chapter Ex Q6): Plan A charges ₹50/month + ₹0.20/min. Plan B charges ₹30/month + ₹0.30/min. At how many minutes do both plans cost the same, and when is Plan A cheaper?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '50 + 0.20m = 30 + 0.30m ⇒ 0.10m = 20 ⇒ m = 200 minutes. Plan A has the lower per-minute rate, so Plan A is cheaper for MORE than 200 minutes.',
                'options' => [
                    ['Equal at 200 min; Plan A cheaper for > 200 min', true],
                    ['Equal at 200 min; Plan A cheaper for < 200 min', false],
                    ['Equal at 100 min; Plan A cheaper for > 100 min', false],
                    ['Equal at 250 min; Plan B always cheaper', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Celsius–Fahrenheit Conversion, End-of-Chapter Ex Q2): Using F = (9/5)C + 32, find the temperature that is numerically the same in both °C and °F.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Set F = C = x: x = (9/5)x + 32 ⇒ −(4/5)x = 32 ⇒ x = −40°.',
                'options' => [
                    ['−40°', true],
                    ['0°', false],
                    ['32°', false],
                    ['−32°', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Two Variables, One Line, Board Set-1', $questionsData);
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
