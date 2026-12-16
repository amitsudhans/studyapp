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

class Class9MathsChapter13LinearEqBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 13: Two Variables, One Line.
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
                'name' => '[Board S4] Write y − 15 = √2 x in standard form ax + by + c = 0 (Ex Set 13.1 Q2). What is the coefficient of y?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−√2 x + 1y − 15 = 0 ⇒ coefficient of y is 1 (or −1 if written √2 x − y + 15 = 0).',
                'options' => [
                    ['1 (in −√2 x + y − 15 = 0)', true],
                    ['−15', false],
                    ['√2', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] Write 3y − 2x = 0 in standard form ax + by + c = 0. What is the constant term c?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−2x + 3y + 0 = 0 ⇒ c = 0.',
                'options' => [
                    ['0', true],
                    ['3', false],
                    ['−2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] Which ordered pair is a solution of 2x + 3y = 5 (Ex Set 13.2 Q2ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(1) + 3(1) = 5, so (1, 1) is a solution.',
                'options' => [
                    ['(1, 1)', true],
                    ['(1, 2)', false],
                    ['(2, 1)', false],
                    ['(0, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the slope of the line y = 4x − 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In y = mx + d, m = 4.',
                'options' => [
                    ['4', true],
                    ['−7', false],
                    ['7', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the y-intercept of the line y = −2x + 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 9, so the line crosses the y-axis at (0, 9).',
                'options' => [
                    ['9 (at (0, 9))', true],
                    ['−2', false],
                    ['9/2', false],
                    ['−9', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the slope of the line passing through (1, 3) and (4, 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(9 − 3) / (4 − 1) = 6 / 3 = 2.',
                'options' => [
                    ['2', true],
                    ['1/2', false],
                    ['3', false],
                    ['−2', false],
                ],
            ],
            [
                'name' => '[Board S4] A line has slope 0 and passes through (3, −5). What is its equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A horizontal line through (3, −5) has equation y = −5.',
                'options' => [
                    ['y = −5', true],
                    ['x = 3', false],
                    ['y = 3x − 5', false],
                    ['x + y = −2', false],
                ],
            ],
            [
                'name' => '[Board S4] A vertical line passes through (−4, 7). What is its equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A vertical line through (−4, 7) has constant x = −4.',
                'options' => [
                    ['x = −4', true],
                    ['y = 7', false],
                    ['y = −4x + 7', false],
                    ['x = 7', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following equations passes through the origin (0, 0)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 3x has c = 0, so (0, 0) satisfies it.',
                'options' => [
                    ['y = 3x', true],
                    ['y = 3x + 1', false],
                    ['2x + y = 5', false],
                    ['x = 4', false],
                ],
            ],
            [
                'name' => '[Board S4] For the pair 3x − 2y = 6 and 6x − 4y = 12 (p.113), the lines are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/6 = (−2)/(−4) = 6/12 = 1/2 ⇒ coincident lines.',
                'options' => [
                    ['Coincident', true],
                    ['Parallel', false],
                    ['Intersecting at one point', false],
                    ['Perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S4] For the pair x − 2y = 4 and 2x − 4y = 6 (p.113), the lines are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = (−2)/(−4) = 1/2 ≠ 4/6 ⇒ parallel lines (no solution).',
                'options' => [
                    ['Parallel (no solution)', true],
                    ['Coincident', false],
                    ['Intersecting', false],
                    ['Both vertical', false],
                ],
            ],
            [
                'name' => '[Board S4] In the system x + y = 10 and x − y = 4, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Add: 2x = 14 ⇒ x = 7 (and y = 3).',
                'options' => [
                    ['7', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] If 2x + 3y = 12 and x = 0, what is y?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3y = 12 ⇒ y = 4.',
                'options' => [
                    ['4', true],
                    ['6', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] Which point is the x-intercept of 7x − 3y = 21 (Ex Set 13.2 Q2i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set y = 0: 7x = 21 ⇒ x = 3 ⇒ (3, 0).',
                'options' => [
                    ['(3, 0)', true],
                    ['(0, −7)', false],
                    ['(7, 0)', false],
                    ['(0, 3)', false],
                ],
            ],
            [
                'name' => '[Board S4] Which point is the y-intercept of 7x − 3y = 21?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set x = 0: −3y = 21 ⇒ y = −7 ⇒ (0, −7).',
                'options' => [
                    ['(0, −7)', true],
                    ['(0, 7)', false],
                    ['(3, 0)', false],
                    ['(−7, 0)', false],
                ],
            ],
            [
                'name' => '[Board S4] In the equation y = −5x + 3 (p.99), for every increase of 1 unit in x, how does y change?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Slope m = −5 means y decreases by 5 units for each +1 unit in x.',
                'options' => [
                    ['Decreases by 5 units', true],
                    ['Increases by 5 units', false],
                    ['Increases by 3 units', false],
                    ['Decreases by 3 units', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the slope of the line 2x − 3y = 12 (Example 11)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = (2/3)x − 4 ⇒ slope m = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['−2/3', false],
                    ['3/2', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => '[Board S4] Which pair of ancient Indian mathematicians also studied general systems of linear equations in several unknowns (p.112)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A Pinch of History (p.112) cites Āryabhaṭa (499 CE) and Brahmagupta (628 CE).',
                'options' => [
                    ['Āryabhaṭa and Brahmagupta', true],
                    ['Euclid and Gauss only', false],
                    ['Pythagoras and Fibonacci', false],
                    ['Euler and Fermat', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The equation x = 3 is a valid linear equation in two variables. Reason (R): It can be written as 1·x + 0·y − 3 = 0, where a and b are not both zero.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 13.2 Q6iv).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Every linear equation in two variables always passes through the origin. Reason (R): The point (0, 0) satisfies ax + by + c = 0 only when c = 0.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (counterexample: x + y = 5 does not pass through (0, 0)). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Solve 2x + y = 6 and x − y = 2 (Pair 1, p.113).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Add both equations: 3x = 8 ⇒ x = 8/3. Then y = x − 2 = 2/3.',
                'options' => [
                    ['x = 8/3, y = 2/3', true],
                    ['x = 2, y = 2', false],
                    ['x = 4, y = 2', false],
                    ['x = 2/3, y = 8/3', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the slope and y-intercept of 3x + 4y = 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'y = −(3/4)x + 3 ⇒ slope m = −3/4, y-intercept d = 3.',
                'options' => [
                    ['m = −3/4, d = 3', true],
                    ['m = 3/4, d = 3', false],
                    ['m = −4/3, d = 4', false],
                    ['m = −3, d = 12', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the value of k so that (k, 2) lies on the line 3x − 2y = 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3k − 2(2) = 5 ⇒ 3k = 9 ⇒ k = 3.',
                'options' => [
                    ['k = 3', true],
                    ['k = 2', false],
                    ['k = 1', false],
                    ['k = 4', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the x-intercept of the line 2x + 5y = 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Set y = 0: 2x = 10 ⇒ x = 5 ⇒ (5, 0).',
                'options' => [
                    ['(5, 0)', true],
                    ['(0, 2)', false],
                    ['(2, 0)', false],
                    ['(0, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] Check whether the line through (−2, 1) and (2, 5) has positive or negative slope, and find its exact slope.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Slope = (5 − 1)/(2 − (−2)) = 4/4 = 1 (positive).',
                'options' => [
                    ['Positive; slope = 1', true],
                    ['Negative; slope = −1', false],
                    ['Positive; slope = 2', false],
                    ['Zero; slope = 0', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Solve 3x + 2y = 16 and 5x − 2y = 8 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Add: 8x = 24 ⇒ x = 3. Substitute: 9 + 2y = 16 ⇒ y = 3.5 (7/2).',
                'options' => [
                    ['x = 3, y = 3.5 (7/2)', true],
                    ['x = 4, y = 2', false],
                    ['x = 2, y = 5', false],
                    ['x = 3, y = 2.5', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve x − 2y = 1 and 2x + 3y = 16 by substitution.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = 2y + 1 ⇒ 2(2y + 1) + 3y = 16 ⇒ 7y = 14 ⇒ y = 2. Then x = 5.',
                'options' => [
                    ['x = 5, y = 2', true],
                    ['x = 2, y = 5', false],
                    ['x = 4, y = 1.5', false],
                    ['x = 3, y = 1', false],
                ],
            ],
            [
                'name' => '[Board S4] For what value of k does the system 2x + 3y = 7 and 4x + ky = 14 have infinitely many solutions?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2/4 = 3/k = 7/14 = 1/2 ⇒ k = 6.',
                'options' => [
                    ['k = 6', true],
                    ['k = 3', false],
                    ['k = 4', false],
                    ['k ≠ 6', false],
                ],
            ],
            [
                'name' => '[Board S4] For what value of k does the system kx + 2y = 5 and 3x + y = 1 have NO solution?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k/3 = 2/1 ≠ 5/1 ⇒ k = 6.',
                'options' => [
                    ['k = 6', true],
                    ['k = 3', false],
                    ['k = 2', false],
                    ['k = 10', false],
                ],
            ],
            [
                'name' => '[Board S4] In Ex Set 13.2 Q4(i), find two points on 5x + 3y = 7 that lie in DIFFERENT quadrants (e.g., x = 0 and y = 0, or x = 2 and x = −1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'At x = 2: 10 + 3y = 7 ⇒ y = −1 → (2, −1) in Quadrant IV. At x = −1: −5 + 3y = 7 ⇒ y = 4 → (−1, 4) in Quadrant II.',
                'options' => [
                    ['(2, −1) in Quadrant IV and (−1, 4) in Quadrant II', true],
                    ['(2, −1) in Quadrant I and (−1, 4) in Quadrant III', false],
                    ['(1, 1) and (2, 2)', false],
                    ['Both lie in Quadrant I', false],
                ],
            ],
            [
                'name' => '[Board S4] Show that the equations x − y = 8 and 3x − 3y = 16 (Ex Set 13.5 Q4ii) are inconsistent (have no solution).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiply first by 3: 3x − 3y = 24. Comparing with 3x − 3y = 16 gives 24 = 16 (contradiction). Ratio check: 1/3 = (−1)/(−3) ≠ 8/16.',
                'options' => [
                    ['1/3 = 1/3 ≠ 8/16 (parallel lines, no solution)', true],
                    ['Unique solution (8, 0)', false],
                    ['Infinitely many solutions', false],
                    ['Unique solution (0, −8)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] The sum of two numbers is 45 and their difference is 9. Solve using elimination AND verify your answer.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + y = 45, x − y = 9 ⇒ 2x = 54 ⇒ x = 27, y = 18. Check: 27 + 18 = 45, 27 − 18 = 9.',
                'options' => [
                    ['27 and 18', true],
                    ['25 and 20', false],
                    ['30 and 15', false],
                    ['28 and 17', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve the system 4x + 3y = 24 and 2x − y = 2, and find the area of the triangle formed by the two lines and the y-axis.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From (2): y = 2x − 2. Substitute: 4x + 3(2x − 2) = 24 ⇒ 10x = 30 ⇒ x = 3, y = 4. Intersection (3, 4). y-intercepts: (0, 8) and (0, −2). Base on y-axis = 8 − (−2) = 10, height = 3. Area = (1/2)×10×3 = 15 sq units.',
                'options' => [
                    ['Intersection (3, 4); Area = 15 sq units', true],
                    ['Intersection (3, 4); Area = 12 sq units', false],
                    ['Intersection (4, 3); Area = 15 sq units', false],
                    ['Intersection (3, 4); Area = 30 sq units', false],
                ],
            ],
            [
                'name' => '[Board S4] Two numbers are in the ratio 5 : 3. If 9 is subtracted from each, the ratio becomes 2 : 1. Find the two numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let numbers be 5k and 3k. (5k − 9)/(3k − 9) = 2/1 ⇒ 5k − 9 = 6k − 18 ⇒ k = 9. Numbers: 45 and 27.',
                'options' => [
                    ['45 and 27', true],
                    ['35 and 21', false],
                    ['50 and 30', false],
                    ['40 and 24', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the equation in slope-intercept form of the line passing through (2, 1) and (4, 7), and find its x- and y-intercepts.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Slope m = (7 − 1)/(4 − 2) = 3. Using (2, 1): 1 = 3(2) + d ⇒ d = −5. Equation: y = 3x − 5. y-intercept = (0, −5), x-intercept = (5/3, 0).',
                'options' => [
                    ['y = 3x − 5; x-int (5/3, 0), y-int (0, −5)', true],
                    ['y = 3x + 5; x-int (−5/3, 0), y-int (0, 5)', false],
                    ['y = 2x − 3; x-int (3/2, 0), y-int (0, −3)', false],
                    ['y = 3x − 5; x-int (0, −5), y-int (5/3, 0)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Canteen Budget): A school canteen sells samosas (₹x) and dosas (₹y). 3 samosas and 2 dosas cost ₹110; 5 samosas and 1 dosa cost ₹90. Find the price of 1 samosa and 1 dosa.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '3x + 2y = 110; 5x + y = 90 ⇒ y = 90 − 5x ⇒ 3x + 2(90 − 5x) = 110 ⇒ −7x = −70 ⇒ x = ₹10 (samosa), y = ₹40 (dosa).',
                'options' => [
                    ['Samosa = ₹10, Dosa = ₹40', true],
                    ['Samosa = ₹15, Dosa = ₹32.50', false],
                    ['Samosa = ₹12, Dosa = ₹37', false],
                    ['Samosa = ₹20, Dosa = ₹25', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Slope Verification, Think and Reflect p.99): Three points A(0, 3), B(1, −2), and C(−1, 8) lie on y = −5x + 3. Verify the slope using pairs (A, B) and (B, C).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Slope(A, B) = (−2 − 3)/(1 − 0) = −5. Slope(B, C) = (8 − (−2))/(−1 − 1) = 10/(−2) = −5. Both equal −5!',
                'options' => [
                    ['Both slopes equal −5', true],
                    ['Slope(A, B) = −5, Slope(B, C) = +5', false],
                    ['Both slopes equal 5', false],
                    ['Both slopes equal −1/5', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Age Puzzle): Twice a father’s age minus his son’s age is 70, and the sum of their ages is 50. Find their present ages.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2f − s = 70, f + s = 50. Add: 3f = 120 ⇒ f = 40 years, s = 10 years.',
                'options' => [
                    ['Father = 40 years, Son = 10 years', true],
                    ['Father = 35 years, Son = 15 years', false],
                    ['Father = 45 years, Son = 5 years', false],
                    ['Father = 38 years, Son = 12 years', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Two Variables, One Line, Board Set-4', $questionsData);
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
