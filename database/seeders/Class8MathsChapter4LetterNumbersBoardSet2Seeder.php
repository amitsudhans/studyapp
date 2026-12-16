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

class Class8MathsChapter4LetterNumbersBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 4: Expressions Using Letter-Numbers.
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Expressions Using Letter-Numbers',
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
                'name' => '[Board S2] Aftab is 3 years younger than Shabnam. If Shabnam’s age is s, what is Aftab’s age when s = 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Aftab’s age = s − 3.\nStep 2: Substitute s = 20: 20 − 3 = 17 years.\nAnswer: 17 years.",
                'options' => [
                    ['17 years', true],
                    ['23 years', false],
                    ['60 years', false],
                    ['14 years', false],
                ],
            ],
            [
                'name' => '[Board S2] One coconut costs ₹35 and 1 kg jaggery costs ₹60. How much should Ketaki pay for 8 coconuts and 9 kg jaggery?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Cost of 8 coconuts = 8 × 35 = ₹280.\nStep 2: Cost of 9 kg jaggery = 9 × 60 = ₹540.\nStep 3: Total cost = 280 + 540 = ₹820.\nAnswer: ₹820.",
                'options' => [
                    ['₹820', true],
                    ['₹650', false],
                    ['₹720', false],
                    ['₹880', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the perimeter of a regular pentagon with side length a units?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A regular pentagon has 5 equal sides.\nStep 2: Perimeter = 5 × a = 5a units.\nAnswer: 5a units.",
                'options' => [
                    ['5a units', true],
                    ['3a units', false],
                    ['6a units', false],
                    ['a + 5 units', false],
                ],
            ],
            [
                'name' => '[Board S2] Krithika has x notes of ₹100, y notes of ₹20, and z notes of ₹5. Which expression gives her total amount in rupees?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Value of ₹100 notes = 100x.\nStep 2: Value of ₹20 notes = 20y.\nStep 3: Value of ₹5 notes = 5z.\nStep 4: Total = 100x + 20y + 5z.\nAnswer: 100x + 20y + 5z.",
                'options' => [
                    ['100x + 20y + 5z', true],
                    ['125(x + y + z)', false],
                    ['100 + 20 + 5 + x + y + z', false],
                    ['5x + 20y + 100z', false],
                ],
            ],
            [
                'name' => '[Board S2] Which algebraic expression means "13 less than 2 times a number d"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2 times a number d is 2d.\nStep 2: 13 less than 2d is 2d − 13.\nAnswer: 2d − 13.",
                'options' => [
                    ['2d − 13', true],
                    ['13 − 2d', false],
                    ['13d − 2', false],
                    ['2(d − 13)', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of 7k when k = 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 7k means 7 × k.\nStep 2: For k = 4, 7 × 4 = 28.\nAnswer: 28.",
                'options' => [
                    ['28', true],
                    ['11', false],
                    ['74', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of 3(m + 1) when m = −6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute m = −6 into 3(m + 1).\nStep 2: m + 1 = −6 + 1 = −5.\nStep 3: 3 × (−5) = −15.\nAnswer: −15.",
                'options' => [
                    ['−15', true],
                    ['19', false],
                    ['−19', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of h − (3 − n) when h = 5 and n = 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute h = 5 and n = 6.\nStep 2: 3 − n = 3 − 6 = −3.\nStep 3: h − (−3) = 5 + 3 = 8.\nAnswer: 8.",
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['−2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify: 3b − 2b − b.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Combine coefficients of b: (3 − 2 − 1)b.\nStep 2: 0 × b = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['b', false],
                    ['−b', false],
                    ['2b', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify: (4x + 3y) − (3x + 4y).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Open brackets: 4x + 3y − 3x − 4y.\nStep 2: Group like terms: (4x − 3x) + (3y − 4y) = x − y.\nAnswer: x − y.",
                'options' => [
                    ['x − y', true],
                    ['x + y', false],
                    ['7x + 7y', false],
                    ['y − x', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify: 2y + (3y − 6).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Remove bracket: 2y + 3y − 6.\nStep 2: Combine like terms: 5y − 6.\nAnswer: 5y − 6.",
                'options' => [
                    ['5y − 6', true],
                    ['−y + 6', false],
                    ['5y + 6', false],
                    ['−y − 6', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify: 7p − p + 5q − 2q.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Combine p terms: 7p − p = 6p.\nStep 2: Combine q terms: 5q − 2q = 3q.\nStep 3: Result = 6p + 3q.\nAnswer: 6p + 3q.",
                'options' => [
                    ['6p + 3q', true],
                    ['7p + 3q', false],
                    ['6p + 7q', false],
                    ['9pq', false],
                ],
            ],
            [
                'name' => '[Board S2] A number machine takes inputs a and b and outputs 2a − b. What is the output for inputs 9 and 11?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute a = 9 and b = 11 into 2a − b.\nStep 2: 2(9) − 11 = 18 − 11 = 7.\nAnswer: 7.",
                'options' => [
                    ['7', true],
                    ['13', false],
                    ['−7', false],
                    ['29', false],
                ],
            ],
            [
                'name' => '[Board S2] A number machine outputs 5 for (5, 2), 7 for (8, 1), and 18 for (9, 11). Which formula matches this machine?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Test a + b − 2 on each pair.\nStep 2: 5 + 2 − 2 = 5; 8 + 1 − 2 = 7; 9 + 11 − 2 = 18.\nStep 3: All outputs match a + b − 2.\nAnswer: a + b − 2.",
                'options' => [
                    ['a + b − 2', true],
                    ['2a − b', false],
                    ['ab + 1', false],
                    ['a − b + 2', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify: p + q − (p + q).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Open the bracket: p + q − p − q.\nStep 2: (p − p) + (q − q) = 0 + 0 = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['2q', false],
                    ['2p', false],
                    ['−2q', false],
                ],
            ],
            [
                'name' => '[Board S2] Add 13m − 12n and 12n − 13m.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group like terms: (13m − 13m) + (−12n + 12n).\nStep 2: 0 + 0 = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['26m − 24n', false],
                    ['2m', false],
                    ['−2n', false],
                ],
            ],
            [
                'name' => '[Board S2] How many matchsticks are required to make 10 connected squares in a row (first square takes 4, each additional square takes 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Formula for w squares = 4 + 3(w − 1) = 3w + 1.\nStep 2: For w = 10, 4 + 3 × 9 = 4 + 27 = 31.\nAnswer: 31.",
                'options' => [
                    ['31', true],
                    ['40', false],
                    ['30', false],
                    ['34', false],
                ],
            ],
            [
                'name' => '[Board S2] In an endless 4-column grid (Row 1: 1, 2, 3, 4; ...), which columns contain even numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Row 1 has even numbers 2 (Col 2) and 4 (Col 4).\nStep 2: Every row adds 4, which preserves parity, so even numbers always appear in Column 2 and Column 4.\nAnswer: Column 2 and Column 4.",
                'options' => [
                    ['Column 2 and Column 4', true],
                    ['Column 1 and Column 3', false],
                    ['Column 1 and Column 4', false],
                    ['Only Column 4', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 3a + 2b cannot be simplified to 5ab. Reason (R): 3a and 2b are unlike terms with different letter-numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 3a + 2b has unlike terms, so it cannot be combined into 5ab or 5. Thus A is true.\nStep 2: Check Reason (R): 3a and 2b have different letter-numbers a and b, so they are unlike terms. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The expressions 10y − 3 and 10(y − 3) are equal. Reason (R): 10(y − 3) expands to 10y − 30.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 10y − 3 ≠ 10y − 30, so A is false.\nStep 2: Check Reason (R): By distributive property, 10(y − 3) = 10y − 30. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] In a 2 × 3 calendar grid of dates, the bottom middle cell has date w. Write expressions for the three top-row cells.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: The cell directly above w (top middle) is 7 days earlier: w − 7.\nStep 2: The top left cell is 1 day before w − 7: w − 8.\nStep 3: The top right cell is 1 day after w − 7: w − 6.\nAnswer: w − 8, w − 7, w − 6.",
                'options' => [
                    ['w − 8, w − 7, w − 6', true],
                    ['w − 1, w, w + 1', false],
                    ['w + 6, w + 7, w + 8', false],
                    ['w − 9, w − 7, w − 5', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the value of 2t + b when t = 4 and b = 3, and 2f − 2g when f = 3 and g = 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 2t + b = 2(4) + 3 = 8 + 3 = 11.\nStep 2: 2f − 2g = 2(3) − 2(1) = 6 − 2 = 4.\nAnswer: 11 and 4.",
                'options' => [
                    ['11 and 4', true],
                    ['24 and 2', false],
                    ['11 and 2', false],
                    ['27 and 4', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify: (a) 2(2x − 3) + 8x + 12, and (b) 8x − (2x − 3) + 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 4x − 6 + 8x + 12 = 12x + 6.\nStep 2: (b) 8x − 2x + 3 + 12 = 6x + 15.\nAnswer: 12x + 6 and 6x + 15.",
                'options' => [
                    ['12x + 6 and 6x + 15', true],
                    ['12x + 9 and 6x + 9', false],
                    ['12x − 6 and 6x + 15', false],
                    ['10x + 6 and 6x + 15', false],
                ],
            ],
            [
                'name' => '[Board S2] Add −6f + 19 − 8s and −23 + 13f + 12s.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Group like terms: (−6f + 13f) + (−8s + 12s) + (19 − 23).\nStep 2: Simplify: 7f + 4s − 4.\nAnswer: 7f + 4s − 4.",
                'options' => [
                    ['7f + 4s − 4', true],
                    ['−7f + 4s − 4', false],
                    ['7f − 4s + 4', false],
                    ['19f + 20s − 4', false],
                ],
            ],
            [
                'name' => '[Board S2] Starting from w + 2, find the result after applying the operations: first − 5, then × 3; and also first − 4, then × 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Path 1: (w + 2) − 5 = w − 3; then 3(w − 3) = 3w − 9.\nStep 2: Path 2: (w + 2) − 4 = w − 2; then 3(w − 2) = 3w − 6.\nAnswer: 3w − 9 and 3w − 6.",
                'options' => [
                    ['3w − 9 and 3w − 6', true],
                    ['3w − 3 and 3w − 2', false],
                    ['3w + 9 and 3w + 6', false],
                    ['3w − 15 and 3w − 12', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Complete Krithika’s currency note table: (a) 3 notes of ₹100, 5 of ₹20, 6 of ₹5; (b) 8 notes of ₹100, 4 of ₹20, z of ₹5; and (c) find the expression if 6, 4, 3 notes are taken.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 3×100 + 5×20 + 6×5 = 300 + 100 + 30 = ₹430.\nStep 2: (b) 8×100 + 4×20 + z×5 = 880 + 5z.\nStep 3: (c) 6×100 + 4×20 + 3×5 = 600 + 80 + 15 = ₹695.\nAnswer: (a) ₹430, (b) 880 + 5z, (c) ₹695.",
                'options' => [
                    ['(a) ₹430, (b) 880 + 5z, (c) ₹695', true],
                    ['(a) ₹430, (b) 880 + z, (c) ₹695', false],
                    ['(a) ₹420, (b) 880 + 5z, (c) ₹685', false],
                    ['(a) ₹430, (b) 885z, (c) ₹695', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify each expression: (a) 2d − d − (d − c), (b) 2d − (d − d) − c, and (c) 2d − d − c − c.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 2d − d − d + c = c.\nStep 2: (b) 2d − 0 − c = 2d − c.\nStep 3: (c) (2d − d) − (c + c) = d − 2c.\nAnswer: (a) c, (b) 2d − c, (c) d − 2c.",
                'options' => [
                    ['(a) c, (b) 2d − c, (c) d − 2c', true],
                    ['(a) −c, (b) 2d − c, (c) d − 2c', false],
                    ['(a) c, (b) −c, (c) d − c', false],
                    ['(a) c, (b) 2d − c, (c) 2d − 2c', false],
                ],
            ],
            [
                'name' => '[Board S2] Add the expressions: (a) 8d − 14c + 9 and 16c − (11 + 9d), and (b) 6f − 20 + 8s and 23 − 13f − 12s.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) Open bracket: 16c − 11 − 9d. Add: (8d − 9d) + (−14c + 16c) + (9 − 11) = −d + 2c − 2 (or 2c − d − 2).\nStep 2: (b) (6f − 13f) + (8s − 12s) + (−20 + 23) = −7f − 4s + 3.\nAnswer: (a) 2c − d − 2, (b) −7f − 4s + 3.",
                'options' => [
                    ['(a) 2c − d − 2, (b) −7f − 4s + 3', true],
                    ['(a) 2c + d − 2, (b) −7f − 4s + 3', false],
                    ['(a) 2c − d − 2, (b) 7f + 4s − 3', false],
                    ['(a) 2c − d + 20, (b) −7f − 4s + 3', false],
                ],
            ],
            [
                'name' => '[Board S2] Subtract: (a) 9a − 6b + 14 from 6a − (9b + 18), and (b) 10x + 2 + 10y from −3y + 8 − 3x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) (6a − 9b − 18) − (9a − 6b + 14) = 6a − 9b − 18 − 9a + 6b − 14 = −3a − 3b − 32 = −(3a + 3b + 32).\nStep 2: (b) (−3y + 8 − 3x) − (10x + 2 + 10y) = −3y + 8 − 3x − 10x − 2 − 10y = −13y − 13x + 6.\nAnswer: (a) −(3a + 3b + 32), (b) −13y − 13x + 6.",
                'options' => [
                    ['(a) −(3a + 3b + 32), (b) −13y − 13x + 6', true],
                    ['(a) −3a + 3b − 32, (b) −13y − 13x + 6', false],
                    ['(a) −(3a + 3b + 32), (b) 7y + 7x + 6', false],
                    ['(a) −3a − 3b + 4, (b) −13y − 13x + 10', false],
                ],
            ],
            [
                'name' => '[Board S2] A number machine takes inputs a and b and produces ab + 1. Find the output for (10, 3) and (6, 0), and verify the output for (3, 2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (10, 3): 10 × 3 + 1 = 30 + 1 = 31.\nStep 2: For (6, 0): 6 × 0 + 1 = 0 + 1 = 1.\nStep 3: For (3, 2): 3 × 2 + 1 = 6 + 1 = 7.\nAnswer: 31, 1, and 7.",
                'options' => [
                    ['31, 1, and 7', true],
                    ['30, 0, and 6', false],
                    ['31, 7, and 7', false],
                    ['14, 7, and 6', false],
                ],
            ],
            [
                'name' => '[Board S2] In a traffic signal sequence: Red (1), Yellow (2), Green (3), Yellow (4), Red (5), ... Find the colour at positions 90, 190, and 343.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: The cycle repeats every 4 positions: 1=Red, 2=Yellow, 3=Green, 4=Yellow (even positions 2n are always Yellow).\nStep 2: 90 is even (90 ÷ 4 has remainder 2) → Yellow.\nStep 3: 190 is even (190 ÷ 4 has remainder 2) → Yellow.\nStep 4: 343 ÷ 4 = 85 with remainder 3 → Green.\nAnswer: 90 → Yellow, 190 → Yellow, 343 → Green.",
                'options' => [
                    ['90 → Yellow, 190 → Yellow, 343 → Green', true],
                    ['90 → Green, 190 → Yellow, 343 → Red', false],
                    ['90 → Yellow, 190 → Red, 343 → Green', false],
                    ['90 → Red, 190 → Yellow, 343 → Yellow', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Observe the X-shaped square tile pattern: Step 1 has 5 squares, Step 2 has 9 squares, Step 3 has 13 squares. Find: (a) the number of squares in Step 4, Step 10, and Step 50, (b) the general formula for Step n, and (c) the formula for the total number of vertices of all squares in Step n.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Each step adds 4 squares starting from 5: 5 + 4(n − 1) = 4n + 1.\nStep 2: Step 4 = 4(4) + 1 = 17; Step 10 = 4(10) + 1 = 41; Step 50 = 4(50) + 1 = 201.\nStep 3: Each square has 4 vertices, so total vertices = 4(4n + 1) = 16n + 4.\nAnswer: Step 4 = 17, Step 10 = 41, Step 50 = 201; squares = 4n + 1; vertices = 16n + 4.",
                'options' => [
                    ['Step 4 = 17, Step 10 = 41, Step 50 = 201; squares = 4n + 1; vertices = 16n + 4', true],
                    ['Step 4 = 17, Step 10 = 40, Step 50 = 200; squares = 4n; vertices = 16n', false],
                    ['Step 4 = 16, Step 10 = 41, Step 50 = 201; squares = 4n + 1; vertices = 16n + 1', false],
                    ['Step 4 = 17, Step 10 = 41, Step 50 = 201; squares = 5n; vertices = 20n', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the sum of all numbers in the 4 × 4 grid: corners are −5g (4 times) and the remaining 12 cells are 5k. Also find the sum of the grid with two rows: Row 1 has (5y, −6, x) and Row 2 has (x, 2, 5y).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In the 4 × 4 grid, −5g appears 4 times = 4(−5g) = −20g.\nStep 2: 5k appears 12 times = 12(5k) = 60k. Total = −20g + 60k.\nStep 3: In the 2 × 3 grid, 5y appears 2 times = 10y; x appears 2 times = 2x; constants = −6 + 2 = −4.\nStep 4: Total = 10y + 2x − 4.\nAnswer: −20g + 60k and 10y + 2x − 4.",
                'options' => [
                    ['−20g + 60k and 10y + 2x − 4', true],
                    ['20g + 60k and 10y + 2x + 4', false],
                    ['−20g + 50k and 10y + 2x − 4', false],
                    ['−20g + 60k and 5y + x − 4', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate the arithmetic expressions by grouping/removing brackets: (a) 83 + 28 − 13 + 32, (b) 68 − (18 + 13), (c) 42 + 15 − (8 − 7), and (d) 20 + 8 × (16 − 6).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) Group (83 − 13) + (28 + 32) = 70 + 60 = 130.\nStep 2: (b) 68 − 31 = 37.\nStep 3: (c) 42 + 15 − 1 = 56.\nStep 4: (d) 20 + 8 × 10 = 20 + 80 = 100.\nAnswer: (a) 130, (b) 37, (c) 56, (d) 100.",
                'options' => [
                    ['(a) 130, (b) 37, (c) 56, (d) 100', true],
                    ['(a) 130, (b) 63, (c) 56, (d) 280', false],
                    ['(a) 120, (b) 37, (c) 58, (d) 100', false],
                    ['(a) 130, (b) 37, (c) 56, (d) 200', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the errors and write the correct simplest forms for: (a) 2 + (x + 3) written as 2x − 6, (b) 7p − p + 5q − 2q written as 7p + 3q, and (c) 4(2r + 3s + 5) written as −20 − 8r − 12s.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 2 + (x + 3) is addition, not multiplication; correct form = x + 5.\nStep 2: (b) 7p − p = 6p, not 7p; correct form = 6p + 3q.\nStep 3: (c) Multiplying by +4 keeps all signs positive; correct form = 8r + 12s + 20.\nAnswer: (a) x + 5, (b) 6p + 3q, (c) 8r + 12s + 20.",
                'options' => [
                    ['(a) x + 5, (b) 6p + 3q, (c) 8r + 12s + 20', true],
                    ['(a) 2x + 6, (b) 6p + 3q, (c) 8r + 12s + 20', false],
                    ['(a) x + 5, (b) 6p + 7q, (c) 8r + 12s + 5', false],
                    ['(a) x + 5, (b) 6p + 3q, (c) 8r + 3s + 20', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Plus-Shape Calendar Sum): In an endless calendar, a plus-shape (+) of 5 numbers has centre a, top a − 7, bottom a + 7, left a − 1, and right a + 1 (for example, 8, 14, 15, 16, 22). Find the sum in terms of a, and verify it for centre 15.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Sum = (a − 7) + (a − 1) + a + (a + 1) + (a + 7).\nStep 2: −7 + 7 = 0 and −1 + 1 = 0, leaving 5a.\nStep 3: For a = 15, sum = 5 × 15 = 75 (check: 8 + 14 + 15 + 16 + 22 = 75).\nAnswer: Sum = 5a; for a = 15, sum = 75.",
                'options' => [
                    ['Sum = 5a; for a = 15, sum = 75', true],
                    ['Sum = 5a + 7; for a = 15, sum = 82', false],
                    ['Sum = 4a; for a = 15, sum = 60', false],
                    ['Sum = 5a − 1; for a = 15, sum = 74', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Rectangle Area by Splitting): A big rectangle of height n and total width 12 is split into two smaller rectangles of widths 8 and 4. Write two equivalent expressions for the area of the larger left part AEFD.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Method 1 (direct dimensions): width = 12 − 4 = 8, height = n → Area = n(12 − 4) = 8n.\nStep 2: Method 2 (subtraction): Area of ABCD − Area of EBCF = 12n − 4n = 8n.\nAnswer: 12n − 4n and 8n.",
                'options' => [
                    ['12n − 4n and 8n', true],
                    ['12n + 4n and 16n', false],
                    ['12 + n − 4 and 8 + n', false],
                    ['48n and 8n', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Horizontal & Diagonal Matchsticks): In the triangle matchstick pattern (Step 1 has 1 triangle, Step 2 has 2, ...), matchsticks are placed horizontally (1, 2, 3, ...) and diagonally (2, 3, 4, ...). Find the expressions for horizontal and diagonal matchsticks at Step y, and their sum.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Horizontal matchsticks at Step y = y.\nStep 2: Diagonal matchsticks at Step y = y + 1.\nStep 3: Total matchsticks = y + (y + 1) = 2y + 1.\nAnswer: Horizontal = y, diagonal = y + 1, total = 2y + 1.",
                'options' => [
                    ['Horizontal = y, diagonal = y + 1, total = 2y + 1', true],
                    ['Horizontal = y + 1, diagonal = y, total = 2y + 1', false],
                    ['Horizontal = 2y, diagonal = 1, total = 2y + 1', false],
                    ['Horizontal = y, diagonal = y + 2, total = 2y + 2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Expressions Using Letter-Numbers, Board Set-2', $questionsData);
    }

    /**
     * Persist exam, questions, answers, and pivots atomically.
     */
    private function seedExam(
        User $admin,
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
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
