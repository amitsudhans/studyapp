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

class Class9MathsChapter13LinearEqBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 13: Two Variables, One Line.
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
                'name' => '[Board S5] Which of the following is NOT a linear equation in two variables?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + y = 5 has degree 2 in x, so it is quadratic, not linear.',
                'options' => [
                    ['x² + y = 5', true],
                    ['2x + 3y = 7', false],
                    ['x = 8', false],
                    ['y = −5x + 3', false],
                ],
            ],
            [
                'name' => '[Board S5] In x/2 − 4 = 3y/2 written in standard form (Example 1ii), what is b?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)x − (3/2)y − 4 = 0 ⇒ b = −3/2.',
                'options' => [
                    ['−3/2', true],
                    ['3/2', false],
                    ['1/2', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of k if (2, 1) is a solution of 3x + ky = 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3(2) + k(1) = 10 ⇒ k = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the graph of a linear equation in two variables?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every linear equation in two variables represents a straight line in the Cartesian plane.',
                'options' => [
                    ['A straight line', true],
                    ['A circle', false],
                    ['A parabola', false],
                    ['A triangle', false],
                ],
            ],
            [
                'name' => '[Board S5] If a line goes downward from left to right, its slope is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.3.1: negative slope means going downward from left to right.',
                'options' => [
                    ['Negative', true],
                    ['Positive', false],
                    ['Zero', false],
                    ['Undefined', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the slope of the line passing through (0, 4) and (2, 0)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(0 − 4)/(2 − 0) = −4/2 = −2.',
                'options' => [
                    ['−2', true],
                    ['2', false],
                    ['−1/2', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] In the equation 4x − 2y = 10, what is its slope-intercept form?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2y = 4x − 10 ⇒ y = 2x − 5.',
                'options' => [
                    ['y = 2x − 5', true],
                    ['y = −2x + 5', false],
                    ['y = 4x − 10', false],
                    ['y = (1/2)x − 5', false],
                ],
            ],
            [
                'name' => '[Board S5] The line y = 0 coincides with:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 0 is the x-axis.',
                'options' => [
                    ['The x-axis', true],
                    ['The y-axis', false],
                    ['The line x = 1', false],
                    ['The line y = 1', false],
                ],
            ],
            [
                'name' => '[Board S5] When two lines intersect at a single point (x₀, y₀), the pair of equations has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A unique solution: x = x₀, y = y₀.',
                'options' => [
                    ['A unique solution (x₀, y₀)', true],
                    ['No solution', false],
                    ['Infinitely many solutions', false],
                    ['Two solutions', false],
                ],
            ],
            [
                'name' => '[Board S5] If x − y = 3 and x + y = 9, what is y?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Subtract: 2y = 6 ⇒ y = 3 (and x = 6).',
                'options' => [
                    ['3', true],
                    ['6', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] Which pair of lines is parallel to 2x + 3y = 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2x + 3y = 12 has the same slope (−2/3) and a different y-intercept.',
                'options' => [
                    ['2x + 3y = 12', true],
                    ['4x + 6y = 12', false],
                    ['3x + 2y = 6', false],
                    ['2x − 3y = 6', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the y-intercept of 3x − y + 7 = 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 3x + 7 ⇒ y-intercept is 7 (at (0, 7)).',
                'options' => [
                    ['7', true],
                    ['−7', false],
                    ['3', false],
                    ['−3', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the x-intercept of 3x − y + 6 = 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Set y = 0: 3x = −6 ⇒ x = −2.',
                'options' => [
                    ['−2', true],
                    ['2', false],
                    ['6', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the solution of 2x = 6 and y = −1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 3, y = −1 ⇒ (3, −1).',
                'options' => [
                    ['(3, −1)', true],
                    ['(−1, 3)', false],
                    ['(6, −1)', false],
                    ['(3, 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] If the slope of a line is 3 and it passes through (0, 0), what is its equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 3x.',
                'options' => [
                    ['y = 3x', true],
                    ['y = x + 3', false],
                    ['x = 3y', false],
                    ['y = −3x', false],
                ],
            ],
            [
                'name' => '[Board S5] Which algebraic method eliminates a variable by multiplying equations so coefficients match and then adding or subtracting?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Elimination Method (Section 13.5.1).',
                'options' => [
                    ['Elimination method', true],
                    ['Substitution method', false],
                    ['Graphical method', false],
                    ['Factorisation method', false],
                ],
            ],
            [
                'name' => '[Board S5] Which point lies on BOTH the x-axis and the y-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Solving x = 0 and y = 0 gives the origin (0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                    ['(1, 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] In the equation 5x + 0y − 10 = 0, what is the slope of the line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5x = 10 ⇒ x = 2, which is a vertical line — slope is undefined.',
                'options' => [
                    ['Undefined', true],
                    ['0', false],
                    ['5', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The lines y = 5 and y = −2 are parallel to each other. Reason (R): Both are horizontal lines with slope 0.',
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
            [
                'name' => '[Board S5] Assertion (A): In Example 13, 2x + 3y = 9 and 4x + 6y = 18 intersect at exactly one point. Reason (R): Their coefficient ratios satisfy a₁/a₂ = b₁/b₂ = c₁/c₂ = 1/2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (they are coincident lines with infinitely many solutions). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the slope of the line joining (−3, 2) and (5, 6).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(6 − 2) / (5 − (−3)) = 4 / 8 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['2', false],
                    ['−1/2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve x + y = 14 and x − y = 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x = 18 ⇒ x = 9, y = 5.',
                'options' => [
                    ['x = 9, y = 5', true],
                    ['x = 5, y = 9', false],
                    ['x = 10, y = 4', false],
                    ['x = 8, y = 6', false],
                ],
            ],
            [
                'name' => '[Board S5] Find k if the line y = kx + 4 passes through (2, 10).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10 = 2k + 4 ⇒ 2k = 6 ⇒ k = 3.',
                'options' => [
                    ['k = 3', true],
                    ['k = 4', false],
                    ['k = 2', false],
                    ['k = 7', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether 2x − y = 3 and 4x − 2y = 6 have a unique, no, or infinitely many solutions.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2/4 = (−1)/(−2) = 3/6 = 1/2 ⇒ infinitely many solutions.',
                'options' => [
                    ['Infinitely many solutions', true],
                    ['Unique solution', false],
                    ['No solution', false],
                    ['Two solutions', false],
                ],
            ],
            [
                'name' => '[Board S5] Express 3y = 1 in standard form ax + by + c = 0 (Ex Set 13.1 Q2) and state a, b, c.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '0x + 3y − 1 = 0 ⇒ a = 0, b = 3, c = −1.',
                'options' => [
                    ['0x + 3y − 1 = 0; (0, 3, −1)', true],
                    ['3x + 0y − 1 = 0; (3, 0, −1)', false],
                    ['0x + 3y + 1 = 0; (0, 3, 1)', false],
                    ['x + 3y − 1 = 0; (1, 3, −1)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Solve 3x + 4y = 10 and 2x − 2y = 2 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Divide (2) by 2: x − y = 1 ⇒ 4x − 4y = 4. Add to (1): 7x = 14 ⇒ x = 2, y = 1.',
                'options' => [
                    ['x = 2, y = 1', true],
                    ['x = 1, y = 2', false],
                    ['x = 3, y = 0.25', false],
                    ['x = 2, y = −1', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve 0.2x + 0.3y = 1.3 and 0.4x + 0.5y = 2.3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiply by 10: 2x + 3y = 13 and 4x + 5y = 23. Double first: 4x + 6y = 26. Subtract: y = 3, x = 2.',
                'options' => [
                    ['x = 2, y = 3', true],
                    ['x = 3, y = 2', false],
                    ['x = 1, y = 3.67', false],
                    ['x = 4, y = 1.67', false],
                ],
            ],
            [
                'name' => '[Board S5] For what value of p is the pair 3x + py = 6 and 6x + 4y = 15 inconsistent (no solution)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3/6 = p/4 ≠ 6/15 ⇒ p = 2 (and 1/2 ≠ 2/5 holds).',
                'options' => [
                    ['p = 2', true],
                    ['p = 4', false],
                    ['p = 3', false],
                    ['p = 6', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the equation of the line passing through (0, −3) with slope 2, and determine where it cuts the x-axis.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'y = 2x − 3. Set y = 0: x = 3/2 ⇒ x-intercept is (3/2, 0).',
                'options' => [
                    ['y = 2x − 3; x-intercept (3/2, 0)', true],
                    ['y = 2x + 3; x-intercept (−3/2, 0)', false],
                    ['y = −2x − 3; x-intercept (−3/2, 0)', false],
                    ['y = 2x − 3; x-intercept (3, 0)', false],
                ],
            ],
            [
                'name' => '[Board S5] Two angles are supplementary and the larger exceeds the smaller by 18°. Find both angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 180°, x − y = 18° ⇒ 2x = 198° ⇒ x = 99°, y = 81°.',
                'options' => [
                    ['99° and 81°', true],
                    ['108° and 72°', false],
                    ['100° and 80°', false],
                    ['96° and 84°', false],
                ],
            ],
            [
                'name' => '[Board S5] A point P lies on the line x + y = 7. If its x-coordinate is twice its y-coordinate, find the coordinates of P.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = 2y ⇒ 2y + y = 7 ⇒ y = 7/3, x = 14/3.',
                'options' => [
                    ['(14/3, 7/3)', true],
                    ['(7/3, 14/3)', false],
                    ['(4, 3)', false],
                    ['(5, 2)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A boat travels downstream at speed (u + v) = 10 km/h and upstream at speed (u − v) = 6 km/h, where u is the speed of the boat in still water and v is the speed of the stream. Find u and v.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'u + v = 10 and u − v = 6. Add: 2u = 16 ⇒ u = 8 km/h. Subtract: 2v = 4 ⇒ v = 2 km/h.',
                'options' => [
                    ['Boat = 8 km/h, Stream = 2 km/h', true],
                    ['Boat = 7 km/h, Stream = 3 km/h', false],
                    ['Boat = 9 km/h, Stream = 1 km/h', false],
                    ['Boat = 6 km/h, Stream = 4 km/h', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve the system 2x − y = 1 and x + 2y = 8, and verify that the solution satisfies both equations.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From (1): y = 2x − 1. Substitute: x + 2(2x − 1) = 8 ⇒ 5x = 10 ⇒ x = 2, y = 3. Check: 2(2)−3 = 1; 2+2(3) = 8.',
                'options' => [
                    ['(2, 3)', true],
                    ['(3, 2)', false],
                    ['(1, 1)', false],
                    ['(4, 2)', false],
                ],
            ],
            [
                'name' => '[Board S5] A purse contains ₹5 coins and ₹10 coins totalling 30 coins worth ₹220. Find the number of coins of each denomination.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + y = 30; 5x + 10y = 220 ⇒ x + 2y = 44. Subtract: y = 14 (₹10 coins), x = 16 (₹5 coins).',
                'options' => [
                    ['16 coins of ₹5 and 14 coins of ₹10', true],
                    ['14 coins of ₹5 and 16 coins of ₹10', false],
                    ['15 coins of ₹5 and 15 coins of ₹10', false],
                    ['20 coins of ₹5 and 10 coins of ₹10', false],
                ],
            ],
            [
                'name' => '[Board S5] Given the pair x + y = 6 and x − y = 2, find their intersection point and the area of the triangle formed by the two lines with the x-axis.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Intersection: (4, 2). x-intercepts: (6, 0) and (2, 0). Base on x-axis = 6 − 2 = 4, height = 2. Area = (1/2) × 4 × 2 = 4 sq units.',
                'options' => [
                    ['Intersection (4, 2); Area = 4 sq units', true],
                    ['Intersection (4, 2); Area = 8 sq units', false],
                    ['Intersection (2, 4); Area = 4 sq units', false],
                    ['Intersection (4, 2); Area = 6 sq units', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Stationery Shop, Example 13): Romila buys 2 erasers and 3 A4 sheets for ₹9. Her friend Sonali buys 4 erasers and 6 A4 sheets for ₹18. Can we uniquely determine the price of 1 eraser and 1 A4 sheet?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The two equations 2x + 3y = 9 and 4x + 6y = 18 are coincident (a₁/a₂ = b₁/b₂ = c₁/c₂ = 1/2), giving infinitely many solutions — so no unique price can be determined.',
                'options' => [
                    ['No; the equations are coincident and have infinitely many solutions.', true],
                    ['Yes; eraser = ₹3 and A4 sheet = ₹1 uniquely.', false],
                    ['No; the equations have no solution.', false],
                    ['Yes; eraser = ₹1.50 and A4 sheet = ₹2 uniquely.', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Book Fair Tickets): A group buys 4 adult and 2 child tickets for ₹520. Another group buys 2 adult and 3 child tickets for ₹420. Find the cost of each ticket.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Divide (1) by 2: 2x + y = 260. Subtract from (2) 2x + 3y = 420: 2y = 160 ⇒ y = ₹80 (child), x = ₹90 (adult).',
                'options' => [
                    ['Adult = ₹90, Child = ₹80', true],
                    ['Adult = ₹80, Child = ₹90', false],
                    ['Adult = ₹100, Child = ₹60', false],
                    ['Adult = ₹110, Child = ₹40', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Road Slope Safety): A road rises 18 m over a horizontal run of 150 m. Express the slope as a reduced fraction and percentage.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Slope = 18/150 = 3/25 = 0.12 = 12%.',
                'options' => [
                    ['3/25 (12%)', true],
                    ['3/20 (15%)', false],
                    ['1/10 (10%)', false],
                    ['1/5 (20%)', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Two Variables, One Line, Board Set-5', $questionsData);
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
