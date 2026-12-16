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

class Class9MathsChapter13LinearEqBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 13: Two Variables, One Line.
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
                'name' => '[Board S3] Radha buys x kg mangoes (₹60/kg) and y kg bananas (₹50/kg) for ₹280 (p.85). Which equation represents this?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60x + 50y = 280.',
                'options' => [
                    ['60x + 50y = 280', true],
                    ['50x + 60y = 280', false],
                    ['60x − 50y = 280', false],
                    ['110(x + y) = 280', false],
                ],
            ],
            [
                'name' => '[Board S3] For the equation 5x = 3y written in standard form ax + by + c = 0 (Ex Set 13.1 Q2), the constant term c is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5x − 3y + 0 = 0 ⇒ c = 0.',
                'options' => [
                    ['0', true],
                    ['5', false],
                    ['−3', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the slope of the line y = −3x + 4 (p.100)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'm = −3 (goes downward 3 units for every 1 unit right).',
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['4', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the y-intercept of the line 2x + 5y = 0 (Example 3ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At x = 0, y = 0, so the y-intercept is 0 (passes through origin).',
                'options' => [
                    ['0 (passes through origin)', true],
                    ['−2/5', false],
                    ['5', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the slope of a line passing through (0, 0) and (5, −2) (Fig. 13.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−2 − 0) / (5 − 0) = −2/5 = −0.4.',
                'options' => [
                    ['−2/5 (−0.4)', true],
                    ['2/5 (0.4)', false],
                    ['−5/2', false],
                    ['−2', false],
                ],
            ],
            [
                'name' => '[Board S3] On the line through (2, 0) and (4, 3) (slope 3/2, Fig. 13.8), what is the y-coordinate when x = 8 (Think and Reflect, p.97)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From (4, 3), run = 8 − 4 = 4 ⇒ rise = (3/2)×4 = 6 ⇒ y = 3 + 6 = 9.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['7.5', false],
                ],
            ],
            [
                'name' => '[Board S3] On the same line through (2, 0) and (4, 3), what is the x-coordinate when y = 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From (4, 3), rise = 3 ⇒ run = 2 ⇒ x = 4 + 2 = 6.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['8', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following ordered pairs lies on the line x + 2y − 4 = 0 (Example 12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At (4, 0): 4 + 0 − 4 = 0. At (0, 2): 0 + 4 − 4 = 0.',
                'options' => [
                    ['(4, 0)', true],
                    ['(0, 3)', false],
                    ['(6, 0)', false],
                    ['(2, 2)', false],
                ],
            ],
            [
                'name' => '[Board S3] The two lines x + 2y − 4 = 0 and 2x + 4y − 12 = 0 (Example 12) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁/a₂ = 1/2, b₁/b₂ = 1/2, c₁/c₂ = (−4)/(−12) = 1/3 ≠ 1/2 ⇒ parallel (no solution).',
                'options' => [
                    ['Parallel', true],
                    ['Coincident', false],
                    ['Intersecting at (2, 1)', false],
                    ['Perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the solution of Rakesh’s puzzle: x + y = 25 and x − y = 11 (p.104)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x = 36 ⇒ x = 18, y = 7.',
                'options' => [
                    ['(18, 7)', true],
                    ['(20, 5)', false],
                    ['(15, 10)', false],
                    ['(19, 6)', false],
                ],
            ],
            [
                'name' => '[Board S3] In the shape puzzle (p.106), 2T + 2R = 28 and 2C + T + R = 22. What is C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'T + R = 14 ⇒ 2C + 14 = 22 ⇒ 2C = 8 ⇒ C = 4.',
                'options' => [
                    ['4', true],
                    ['7', false],
                    ['8', false],
                    ['14', false],
                ],
            ],
            [
                'name' => '[Board S3] Two numbers have sum 15; reversing the digits of the two-digit number increases it by 9 (End-of-Chapter Ex Q13). What is the number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x + y = 15, y − x = 1 ⇒ x = 7, y = 8 ⇒ 78.',
                'options' => [
                    ['78', true],
                    ['87', false],
                    ['69', false],
                    ['96', false],
                ],
            ],
            [
                'name' => '[Board S3] In a linear equation y = mx + d, if m > 0, as x increases from left to right, y:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Positive slope goes upward from left to right: y increases as x increases.',
                'options' => [
                    ['Increases', true],
                    ['Decreases', false],
                    ['Remains constant', false],
                    ['Becomes zero', false],
                ],
            ],
            [
                'name' => '[Board S3] If F = 95 °F, what is the temperature in Celsius using F = (9/5)C + 32 (Ex Q2iii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '95 − 32 = 63 = (9/5)C ⇒ C = 63 × 5/9 = 35 °C.',
                'options' => [
                    ['35 °C', true],
                    ['30 °C', false],
                    ['40 °C', false],
                    ['25 °C', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the x-intercept of the line y = 2x − 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set y = 0: 2x = 8 ⇒ x = 4.',
                'options' => [
                    ['4', true],
                    ['−8', false],
                    ['−4', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] The pair x + y = 5 and 2x + 2y = 10 (Ex Set 13.5 Q4i) has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Second equation is twice the first ⇒ coincident lines ⇒ infinitely many solutions.',
                'options' => [
                    ['Infinitely many solutions', true],
                    ['A unique solution', false],
                    ['No solution', false],
                    ['Exactly two solutions', false],
                ],
            ],
            [
                'name' => '[Board S3] The pair 2x − 2y − 2 = 0 and 4x − 4y − 5 = 0 (Ex Set 13.5 Q4iv) has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = (−2)/(−4) = 1/2 ≠ 2/5 ⇒ no solution (parallel lines).',
                'options' => [
                    ['No solution', true],
                    ['A unique solution', false],
                    ['Infinitely many solutions', false],
                    ['Solution (1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the solution of the pair 10x − 5y = 20 and 4x − 2y = 8 (p.110)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10/4 = (−5)/(−2) = 20/8 = 2.5 ⇒ infinitely many solutions.',
                'options' => [
                    ['Infinitely many solutions', true],
                    ['Unique solution (2, 0)', false],
                    ['No solution', false],
                    ['Unique solution (0, −4)', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The slope of a straight line y = mx + d is the same regardless of which two distinct points on it are chosen. Reason (R): For (x₁, y₁) and (x₂, y₂) on y = mx + d, (y₂ − y₁)/(x₂ − x₁) simplifies to m.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (p.99).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Two lines y = mx + d₁ and y = mx + d₂ with d₁ ≠ d₂ are parallel. Reason (R): They have equal slopes and different y-intercepts.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Write 4 = 1.5x − 1.3y in standard form ax + by + c = 0 (Example 1iii) and state (a, b, c).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1.5x − 1.3y − 4 = 0 ⇒ a = 1.5, b = −1.3, c = −4.',
                'options' => [
                    ['1.5x − 1.3y − 4 = 0; (1.5, −1.3, −4)', true],
                    ['1.5x + 1.3y − 4 = 0; (1.5, 1.3, −4)', false],
                    ['1.5x − 1.3y + 4 = 0; (1.5, −1.3, 4)', false],
                    ['−1.5x + 1.3y − 4 = 0; (−1.5, 1.3, −4)', false],
                ],
            ],
            [
                'name' => '[Board S3] Write a pair of equations for: 200 people attended a sports meet; adult tickets cost ₹150, child tickets ₹100, and total collection was ₹25,000 (Ex Set 13.4 Q3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + y = 200 and 150x + 100y = 25000.',
                'options' => [
                    ['x + y = 200; 150x + 100y = 25000', true],
                    ['x + y = 25000; 150x + 100y = 200', false],
                    ['x − y = 200; 150x + 100y = 25000', false],
                    ['x + y = 200; 100x + 150y = 25000', false],
                ],
            ],
            [
                'name' => '[Board S3] Check which of (1, 9/2), (0, 6), (4, 1) is NOT a solution of 3x + 2y = 12 (Think and Reflect, p.88).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1, 9/2): 3 + 9 = 12 (yes). (0, 6): 0 + 12 = 12 (yes). (4, 1): 12 + 2 = 14 ≠ 12 (NO).',
                'options' => [
                    ['(4, 1)', true],
                    ['(1, 9/2)', false],
                    ['(0, 6)', false],
                    ['All three are solutions', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the point where the line y = 3x intersects the vertical line x = 3 (End-of-Chapter Ex Q1v).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Substitute x = 3 into y = 3x ⇒ y = 9. Intersection: (3, 9).',
                'options' => [
                    ['(3, 9)', true],
                    ['(9, 3)', false],
                    ['(3, 3)', false],
                    ['(3, 6)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the slope of the line passing through (3, −2) and (−1, 6).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Slope = (6 − (−2)) / (−1 − 3) = 8 / (−4) = −2.',
                'options' => [
                    ['−2', true],
                    ['2', false],
                    ['−1/2', false],
                    ['4', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Solve the fraction problem (Ex Set 13.5 Q1vi): adding 1 to numerator and subtracting 1 from denominator gives 1; adding 1 only to denominator gives 1/2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x+1)/(y−1) = 1 ⇒ x − y = −2; x/(y+1) = 1/2 ⇒ 2x − y = 1. Subtract: x = 3, y = 5 ⇒ fraction = 3/5.',
                'options' => [
                    ['3/5', true],
                    ['5/3', false],
                    ['2/5', false],
                    ['3/7', false],
                ],
            ],
            [
                'name' => '[Board S3] The sum of a two-digit number and its reverse is 66, and the digits differ by 2 (Example 10). Assuming tens digit x > units digit y, find the number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '11(x + y) = 66 ⇒ x + y = 6; x − y = 2 ⇒ x = 4, y = 2 ⇒ 42.',
                'options' => [
                    ['42', true],
                    ['24', false],
                    ['51', false],
                    ['33', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve 2x + y − 6 = 0 and 4x − 2y − 4 = 0 (Ex Set 13.5 Q4iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From first: y = 6 − 2x. Substitute: 4x − 2(6 − 2x) − 4 = 0 ⇒ 8x = 16 ⇒ x = 2, y = 2.',
                'options' => [
                    ['(2, 2)', true],
                    ['(1, 4)', false],
                    ['(2, 0)', false],
                    ['(3, 0)', false],
                ],
            ],
            [
                'name' => '[Board S3] The age of a father equals the sum of the ages of his four children. After 20 years, the sum of the children’s ages will be twice the father’s age (End-of-Chapter Ex Q16). Find the father’s present age.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'f = S. After 20 years: S + 4(20) = 2(f + 20) ⇒ f + 80 = 2f + 40 ⇒ f = 40 years.',
                'options' => [
                    ['40 years', true],
                    ['30 years', false],
                    ['50 years', false],
                    ['45 years', false],
                ],
            ],
            [
                'name' => '[Board S3] Given 2x + 3y − 8 = 0 (Ex Set 13.5 Q6), which equation forms a pair of PARALLEL lines with it?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Parallel requires a₁/a₂ = b₁/b₂ ≠ c₁/c₂. For 4x + 6y − 10 = 0: 2/4 = 3/6 = 1/2 ≠ (−8)/(−10).',
                'options' => [
                    ['4x + 6y − 10 = 0', true],
                    ['4x + 6y − 16 = 0', false],
                    ['3x + 2y − 8 = 0', false],
                    ['2x − 3y − 8 = 0', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the pair of equations for: 2 movie tickets and 3 snack boxes cost ₹850; 4 movie tickets and 1 snack box cost ₹1100 (Ex Set 13.4 Q1). Also find the cost of 1 movie ticket.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x + 3y = 850, 4x + y = 1100. Multiply (2) by 3: 12x + 3y = 3300. Subtract (1): 10x = 2450 ⇒ x = ₹245 (ticket), y = ₹120 (snack).',
                'options' => [
                    ['2x + 3y = 850, 4x + y = 1100; ticket = ₹245', true],
                    ['2x + 3y = 1100, 4x + y = 850; ticket = ₹245', false],
                    ['2x + 3y = 850, 4x + y = 1100; ticket = ₹120', false],
                    ['3x + 2y = 850, x + 4y = 1100; ticket = ₹200', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Solve the paratha & dahi puzzle (p.104): 1 paratha + 2 bowls of dahi = ₹90, and 2 parathas + 7 bowls of dahi = ₹260. Find the cost of 1 paratha and 1 bowl of dahi.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'p + 2d = 90 and 2p + 7d = 260. Subtract twice first (2p + 4d = 180): 3d = 80 ⇒ d = ₹80/3 ≈ ₹26.67. Thus p + d = 90 − 80/3 = 190/3 ≈ ₹63.33.',
                'options' => [
                    ['190/3 (≈ ₹63.33)', true],
                    ['₹60.00', false],
                    ['₹70.00', false],
                    ['₹45.00', false],
                ],
            ],
            [
                'name' => '[Board S3] Robot 1 starts at (3, 0) moving 5 right, 5 up repeatedly. Robot 2 starts at (7, 0) moving 5 right, 3 down repeatedly (End-of-Chapter Ex Q11ii). Where do their paths intersect?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'R1: slope 1 ⇒ y = x − 3. R2: slope −3/5 ⇒ y = (−3/5)(x − 7). Equating: 5x − 15 = −3x + 21 ⇒ 8x = 36 ⇒ x = 4.5, y = 1.5.',
                'options' => [
                    ['(4.5, 1.5)', true],
                    ['(5, 2)', false],
                    ['(4, 1)', false],
                    ['Parallel — never intersect', false],
                ],
            ],
            [
                'name' => '[Board S3] In the sports meet (Ex Set 13.4 Q3): x + y = 200 and 150x + 100y = 25000. Solve for the number of adult and child tickets sold.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Divide (2) by 50: 3x + 2y = 500. Subtract 2(x + y = 200): x = 100 adult tickets, y = 100 child tickets.',
                'options' => [
                    ['100 adult tickets and 100 child tickets', true],
                    ['120 adult tickets and 80 child tickets', false],
                    ['80 adult tickets and 120 child tickets', false],
                    ['150 adult tickets and 50 child tickets', false],
                ],
            ],
            [
                'name' => '[Board S3] Verify algebraically that for any pair of points A(x₁, y₁) and B(x₂, y₂) on y = mx + d, the slope (y₂ − y₁)/(x₂ − x₁) is always equal to m (p.99).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(y₂ − y₁)/(x₂ − x₁) = [(mx₂ + d) − (mx₁ + d)]/(x₂ − x₁) = m(x₂ − x₁)/(x₂ − x₁) = m (d cancels and x₂ − x₁ cancels).',
                'options' => [
                    ['Substituting y₁, y₂ cancels d and factors out (x₂ − x₁), leaving m.', true],
                    ['It equals m + d.', false],
                    ['It equals m/d.', false],
                    ['It holds only when d = 0.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Sahil & Meena Taxi Fare, Ex Set 13.4 Q2): Fixed charge is ₹x and rate/km is ₹y. Sahil pays ₹122 for 6 km; Meena pays ₹160 for 8 km. Find x and y.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + 6y = 122 and x + 8y = 160. Subtract: 2y = 38 ⇒ y = ₹19/km. Then x = 122 − 114 = ₹8 fixed charge.',
                'options' => [
                    ['Fixed = ₹8, Rate = ₹19/km', true],
                    ['Fixed = ₹10, Rate = ₹19/km', false],
                    ['Fixed = ₹14, Rate = ₹18/km', false],
                    ['Fixed = ₹8, Rate = ₹20/km', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Temperature Intercepts, Ex Q2iv): Using F = (9/5)C + 32, find F when C = 0 °C, and find C when F = 0 °F.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'When C = 0: F = 32 °F. When F = 0: 0 = (9/5)C + 32 ⇒ C = −160/9 ≈ −17.78 °C.',
                'options' => [
                    ['32 °F and −17.78 °C (−160/9)', true],
                    ['0 °F and −32 °C', false],
                    ['32 °F and −32 °C', false],
                    ['32 °F and 17.78 °C', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Intercepts of 3x + 2y = 12, p.88–89): Where does the line cross the x-axis and y-axis, and what is its slope?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Rewrite as y = −(3/2)x + 6. Slope = −3/2, y-intercept = (0, 6), x-intercept = (4, 0).',
                'options' => [
                    ['x-int (4, 0), y-int (0, 6), slope −3/2', true],
                    ['x-int (0, 6), y-int (4, 0), slope 3/2', false],
                    ['x-int (4, 0), y-int (0, 6), slope 3/2', false],
                    ['x-int (6, 0), y-int (0, 4), slope −2/3', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Two Variables, One Line, Board Set-3', $questionsData);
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
