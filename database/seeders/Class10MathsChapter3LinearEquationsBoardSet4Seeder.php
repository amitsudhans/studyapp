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

class Class10MathsChapter3LinearEquationsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 3: Pair of Linear Equations in Two Variables.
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
                'name' => '[Board S4] The pair of equations x = 2 and x = −3 has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both are vertical parallel lines, so they never intersect (no solution).',
                'options' => [
                    ['no solution', true],
                    ['one solution', false],
                    ['two solutions', false],
                    ['infinitely many solutions', false],
                ],
            ],
            [
                'name' => '[Board S4] If 3x + 2y = 12 and x = 2, then y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 + 2y = 12 ⇒ 2y = 6 ⇒ y = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] For what value of k will 6x + 2y = 10 and 3x + y = k coincide?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6/3 = 2/1 = 10/k = 2 ⇒ k = 5.',
                'options' => [
                    ['5', true],
                    ['10', false],
                    ['2', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S4] The lines x + y = 7 and x − y = 1 intersect at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 2x = 8 ⇒ x = 4, y = 3.',
                'options' => [
                    ['(4, 3)', true],
                    ['(3, 4)', false],
                    ['(5, 2)', false],
                    ['(2, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] The solution of 2x − y = 1 and x + y = 8 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 3x = 9 ⇒ x = 3, y = 5.',
                'options' => [
                    ['x = 3, y = 5', true],
                    ['x = 5, y = 3', false],
                    ['x = 4, y = 4', false],
                    ['x = 2, y = 6', false],
                ],
            ],
            [
                'name' => '[Board S4] Which pair has a unique solution?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In x + y = 5 and 2x − y = 4, 1/2 ≠ 1/−1 → unique solution.',
                'options' => [
                    ['x + y = 5 and 2x − y = 4', true],
                    ['x + y = 5 and 2x + 2y = 10', false],
                    ['x + y = 5 and 2x + 2y = 7', false],
                    ['3x − y = 2 and 6x − 2y = 5', false],
                ],
            ],
            [
                'name' => '[Board S4] If 2x + 3y = 13 and x − y = −1, then x + y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = y − 1 ⇒ 5y − 2 = 13 ⇒ y = 3, x = 2 ⇒ x + y = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S4] For what value of m is mx + 5y = 10 parallel to 4x + 10y = 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'm/4 = 5/10 = 1/2 ⇒ m = 2 (check c ratio: 10/15 = 2/3 ≠ 1/2).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] The graphical representation of y = 3x + 0 passes through:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When x = 0, y = 0, so it passes through the origin (0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(0, 3)', false],
                    ['(3, 0)', false],
                    ['(1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S4] Two complementary angles differ by 20°. The larger angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x + y = 90 and x − y = 20 ⇒ 2x = 110 ⇒ x = 55°.',
                'options' => [
                    ['55°', true],
                    ['35°', false],
                    ['65°', false],
                    ['50°', false],
                ],
            ],
            [
                'name' => '[Board S4] If 7x + 3y = 24 and 3x + 7y = 16, then x − y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Subtracting gives 4(x − y) = 8 ⇒ x − y = 2.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['−2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] If 7x + 3y = 24 and 3x + 7y = 16, then x + y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gives 10(x + y) = 40 ⇒ x + y = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S4] Which point lies on BOTH lines x + y = 6 and y = 2x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x + 2x = 6 ⇒ x = 2, y = 4 → (2, 4).',
                'options' => [
                    ['(2, 4)', true],
                    ['(4, 2)', false],
                    ['(3, 3)', false],
                    ['(1, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] If a pair of linear equations is inconsistent, its graph consists of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Inconsistent pairs graph as parallel lines.',
                'options' => [
                    ['parallel lines', true],
                    ['intersecting lines', false],
                    ['coincident lines', false],
                    ['a single point', false],
                ],
            ],
            [
                'name' => '[Board S4] The expanded form of a two-digit number whose units digit is x and tens digit is y is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tens digit y contributes 10y, units digit x contributes x → 10y + x.',
                'options' => [
                    ['10y + x', true],
                    ['10x + y', false],
                    ['x + y', false],
                    ['10xy', false],
                ],
            ],
            [
                'name' => '[Board S4] If x = 0, y = 0 is the unique solution of a₁x + b₁y = 0 and a₂x + b₂y = 0, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Unique solution requires a₁/a₂ ≠ b₁/b₂.',
                'options' => [
                    ['a₁/a₂ ≠ b₁/b₂', true],
                    ['a₁/a₂ = b₁/b₂', false],
                    ['a₁ = b₁ = 0', false],
                    ['a₂ = b₂ = 0', false],
                ],
            ],
            [
                'name' => '[Board S4] The difference between a two-digit number (10x + y) and its reverse (10y + x) is always divisible by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10x + y) − (10y + x) = 9(x − y), always divisible by 9.',
                'options' => [
                    ['9', true],
                    ['11', false],
                    ['7', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] The sum of a two-digit number (10x + y) and its reverse (10y + x) is always divisible by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10x + y) + (10y + x) = 11(x + y), always divisible by 11.',
                'options' => [
                    ['11', true],
                    ['9', false],
                    ['6', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The pair x − 3y = 5 and 2x − 6y = 10 has infinitely many solutions. Reason (R): Here a₁/a₂ = b₁/b₂ = c₁/c₂ = 1/2.',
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
                'name' => '[Board S4] Assertion (A): If x + y = 5 and 2x + 2y = 12, then x = 2, y = 3 is a solution. Reason (R): Parallel lines have no common solution.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (1/2 = 1/2 ≠ 5/12 → parallel, no solution). R is true.',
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
                'name' => '[Board S4] Solve 3x + y = 11 and x − y = 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Adding gives 4x = 12 ⇒ x = 3, y = 2.',
                'options' => [
                    ['x = 3, y = 2', true],
                    ['x = 2, y = 3', false],
                    ['x = 4, y = 1', false],
                    ['x = 3, y = −2', false],
                ],
            ],
            [
                'name' => '[Board S4] Find k if x = 2, y = −1 is a solution of 3x − ky = 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 + k = 8 ⇒ k = 2.',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] Check whether 4x − 5y = 7 and 8x − 10y = 14 are dependent or inconsistent.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/8 = −5/−10 = 7/14 = 1/2 → dependent and consistent.',
                'options' => [
                    ['Dependent and consistent', true],
                    ['Inconsistent', false],
                    ['Unique solution', false],
                    ['Parallel', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve 0.5x + 0.2y = 1.6 and x − 0.4y = 1.6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5x + 2y = 16 and 5x − 2y = 8 ⇒ 10x = 24 ⇒ x = 2.4, y = 2.',
                'options' => [
                    ['x = 2.4, y = 2', true],
                    ['x = 2, y = 3', false],
                    ['x = 1.6, y = 4', false],
                    ['x = 3, y = 0.5', false],
                ],
            ],
            [
                'name' => '[Board S4] Two supplementary angles differ by 36°. Find both angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + y = 180, x − y = 36 ⇒ 2x = 216 ⇒ x = 108°, y = 72°.',
                'options' => [
                    ['108° and 72°', true],
                    ['110° and 70°', false],
                    ['100° and 80°', false],
                    ['118° and 62°', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Solve 2x + 3y = 12 and 3x − 2y = 5 by elimination.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4x + 6y = 24 and 9x − 6y = 15 ⇒ 13x = 39 ⇒ x = 3, y = 2.',
                'options' => [
                    ['x = 3, y = 2', true],
                    ['x = 2, y = 3', false],
                    ['x = 4, y = 1', false],
                    ['x = 3, y = −2', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve 5x + 2y = 16 and 3x − 4y = 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10x + 4y = 32 added to 3x − 4y = 2 gives 13x = 34 ⇒ x = 34/13, y = 19/13.',
                'options' => [
                    ['x = 34/13, y = 19/13', true],
                    ['x = 2, y = 3', false],
                    ['x = 3, y = 1/2', false],
                    ['x = 19/13, y = 34/13', false],
                ],
            ],
            [
                'name' => '[Board S4] Find k for which kx + 3y = k − 3 and 12x + ky = k has infinitely many solutions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k/12 = 3/k ⇒ k² = 36 ⇒ k = ±6. Checking c ratio: for k = 6, 3/6 = 1/2 = 6/12 (holds); for k = −6, −9/−6 = 3/2 ≠ −1/2. So k = 6.',
                'options' => [
                    ['k = 6', true],
                    ['k = −6', false],
                    ['k = ±6', false],
                    ['k = 12', false],
                ],
            ],
            [
                'name' => '[Board S4] The sum of two numbers is 35 and their difference is 13. Find the product of the numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = 24, y = 11 ⇒ xy = 264.',
                'options' => [
                    ['264', true],
                    ['242', false],
                    ['288', false],
                    ['252', false],
                ],
            ],
            [
                'name' => '[Board S4] 3 apples and 4 oranges cost ₹100; 2 apples and 3 oranges cost ₹70. Find the cost of 1 apple and 1 orange.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9x + 12y = 300, 8x + 12y = 280 ⇒ x = ₹20 (apple), y = ₹10 (orange).',
                'options' => [
                    ['Apple = ₹20, orange = ₹10', true],
                    ['Apple = ₹10, orange = ₹20', false],
                    ['Apple = ₹25, orange = ₹5', false],
                    ['Apple = ₹18, orange = ₹12', false],
                ],
            ],
            [
                'name' => '[Board S4] A fraction becomes 1/2 when 1 is subtracted from numerator, and 1/3 when 8 is added to denominator. Find the fraction.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x − 2 = y and 3x = y + 8 ⇒ (3x − y) − (2x − y) = 8 − 2 ⇒ x = 6, y = 10. Check: 5/10 = 1/2 and 6/18 = 1/3.',
                'options' => [
                    ['x = 6, y = 10 (6/10)', true],
                    ['x = 5, y = 12 (5/12)', false],
                    ['x = 4, y = 9 (4/9)', false],
                    ['x = 3, y = 7 (3/7)', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A mother is 4 times as old as her daughter. After 16 years, she will be twice as old as her daughter. Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x = 4y; x + 16 = 2(y + 16) ⇒ 2y = 16 ⇒ y = 8, x = 32.',
                'options' => [
                    ['Mother = 32 years, daughter = 8 years', true],
                    ['Mother = 36 years, daughter = 9 years', false],
                    ['Mother = 28 years, daughter = 7 years', false],
                    ['Mother = 40 years, daughter = 10 years', false],
                ],
            ],
            [
                'name' => '[Board S4] Two persons\' incomes are in ratio 7 : 5 and expenditures in ratio 3 : 2. Each saves ₹4000/month. Find their monthly incomes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '7x − 3y = 4000, 5x − 2y = 4000 ⇒ 14x − 6y = 8000, 15x − 6y = 12000 ⇒ x = 4000. Incomes: ₹28,000 and ₹20,000.',
                'options' => [
                    ['₹28,000 and ₹20,000', true],
                    ['₹21,000 and ₹15,000', false],
                    ['₹35,000 and ₹25,000', false],
                    ['₹24,000 and ₹16,000', false],
                ],
            ],
            [
                'name' => '[Board S4] The sum of digits of a two-digit number is 10. Subtracting 18 reverses the digits. Find the number.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + y = 10; (10x + y) − 18 = 10y + x ⇒ x − y = 2 ⇒ x = 6, y = 4 → 64.',
                'options' => [
                    ['64', true],
                    ['46', false],
                    ['73', false],
                    ['82', false],
                ],
            ],
            [
                'name' => '[Board S4] A taxi charges a fixed fee plus ₹ per km. 12 km costs ₹130 and 20 km costs ₹210. Find fixed charge, per-km charge, and fare for 30 km.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x + 12y = 130, x + 20y = 210 ⇒ 8y = 80 ⇒ y = ₹10/km, x = ₹10. For 30 km: 10 + 300 = ₹310.',
                'options' => [
                    ['Fixed = ₹10, per km = ₹10, 30 km = ₹310', true],
                    ['Fixed = ₹20, per km = ₹10, 30 km = ₹320', false],
                    ['Fixed = ₹10, per km = ₹12, 30 km = ₹370', false],
                    ['Fixed = ₹15, per km = ₹9, 30 km = ₹285', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 — ATM Withdrawal: Amit withdrew ₹3500 in 45 notes of ₹50 and ₹100 only. Find (i) note-count equation, (ii) ₹50 notes, (iii) ₹100 notes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x + y = 45, 50x + 100y = 3500 ⇒ x + 2y = 70 ⇒ y = 25 (₹100 notes), x = 20 (₹50 notes).',
                'options' => [
                    ['(i) x + y = 45, (ii) 20 notes, (iii) 25 notes', true],
                    ['(i) x + y = 45, (ii) 25 notes, (iii) 20 notes', false],
                    ['(i) x + y = 40, (ii) 20 notes, (iii) 20 notes', false],
                    ['(i) x + y = 45, (ii) 15 notes, (iii) 30 notes', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 — School Canteen: 4 samosas and 2 teas cost ₹80; 2 samosas and 3 teas cost ₹60. Find (i) cost of 1 samosa, (ii) cost of 1 tea, (iii) cost of 5 samosas + 5 teas.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2x + y = 40, 2x + 3y = 60 ⇒ 2y = 20 ⇒ y = ₹10 (tea), x = ₹15 (samosa). 5(15+10) = ₹125.',
                'options' => [
                    ['(i) ₹15, (ii) ₹10, (iii) ₹125', true],
                    ['(i) ₹10, (ii) ₹15, (iii) ₹125', false],
                    ['(i) ₹15, (ii) ₹10, (iii) ₹100', false],
                    ['(i) ₹16, (ii) ₹8, (iii) ₹120', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 — Coordinate Triangle: Lines y = x and x + y = 6 meet the x-axis. Find (i) intersection point, (ii) x-intercept of x + y = 6, (iii) area of triangle formed.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Intersection (3, 3); base from (0, 0) to (6, 0) = 6; height = 3; Area = (1/2) × 6 × 3 = 9 sq. units.',
                'options' => [
                    ['(i) (3, 3), (ii) (6, 0), (iii) 9 sq. units', true],
                    ['(i) (3, 3), (ii) (0, 6), (iii) 18 sq. units', false],
                    ['(i) (2, 4), (ii) (6, 0), (iii) 12 sq. units', false],
                    ['(i) (3, 3), (ii) (6, 0), (iii) 18 sq. units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Pair of Linear Equations in Two Variables, Board Set-4', $questionsData);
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
