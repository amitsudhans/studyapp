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

class Class8MathsChapter4LetterNumbersBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 4: Expressions Using Letter-Numbers.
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
                'name' => '[Board S4] Shabnam is 3 years older than Aftab. When Aftab’s age is 18 years, what is Shabnam’s age?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Shabnam’s age = a + 3.\nStep 2: For a = 18, Shabnam’s age = 18 + 3 = 21 years.\nAnswer: 21 years.",
                'options' => [
                    ['21 years', true],
                    ['15 years', false],
                    ['23 years', false],
                    ['18 years', false],
                ],
            ],
            [
                'name' => '[Board S4] Letters such as a, s, and n that are used to represent numbers are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In algebra, letters used to represent numbers are called letter-numbers.\nAnswer: Letter-numbers.",
                'options' => [
                    ['Letter-numbers', true],
                    ['Constants', false],
                    ['Operators', false],
                    ['Brackets', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is the simplified form of 4v + 3v?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Combine like terms using the distributive property: (4 + 3)v = 7v.\nAnswer: 7v.",
                'options' => [
                    ['7v', true],
                    ['12v', false],
                    ['7 + v', false],
                    ['v', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following expressions represents "5 more than a number d"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 5 more than d means add 5 to d.\nStep 2: Expression = d + 5.\nAnswer: d + 5.",
                'options' => [
                    ['d + 5', true],
                    ['5d', false],
                    ['d − 5', false],
                    ['5 − d', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 2j when j = 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2j means 2 × j.\nStep 2: 2 × 5 = 10.\nAnswer: 10.",
                'options' => [
                    ['10', true],
                    ['7', false],
                    ['25', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 2f − 2g when f = 3 and g = 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute f = 3 and g = 1: 2(3) − 2(1).\nStep 2: 6 − 2 = 4.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['8', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is a pair of unlike terms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Unlike terms have different letter-numbers.\nStep 2: 18c and 11d have different letter-numbers c and d.\nAnswer: 18c and 11d.",
                'options' => [
                    ['18c and 11d', true],
                    ['5c and 10c', false],
                    ['12n and −4n', false],
                    ['7p and −p', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify: p + p + p + p.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adding p four times gives 4 × p = 4p.\nAnswer: 4p.",
                'options' => [
                    ['4p', true],
                    ['p + 4', false],
                    ['4 + p', false],
                    ['2p', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify: p + q + p − q.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group like terms: (p + p) + (q − q).\nStep 2: 2p + 0 = 2p.\nAnswer: 2p.",
                'options' => [
                    ['2p', true],
                    ['2q', false],
                    ['2p + 2q', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify: 2d − d − d − c.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Combine d terms: (2 − 1 − 1)d = 0.\nStep 2: Remaining term is −c.\nAnswer: −c.",
                'options' => [
                    ['−c', true],
                    ['c', false],
                    ['d − c', false],
                    ['−d − c', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify: 2d − d − (d − c).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Open the bracket: 2d − d − d + c.\nStep 2: 2d − 2d + c = c.\nAnswer: c.",
                'options' => [
                    ['c', true],
                    ['−c', false],
                    ['2d + c', false],
                    ['d + c', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the simplified form of 3j + 6k + 9h + 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check for like terms: j, k, h, and constant 12 are all unlike.\nStep 2: Removing brackets/keeping expanded form without brackets gives 3j + 6k + 9h + 12.\nAnswer: 3j + 6k + 9h + 12.",
                'options' => [
                    ['3j + 6k + 9h + 12', true],
                    ['30jkh', false],
                    ['18jkh + 12', false],
                    ['3(j + 2k + 3h + 4)', false],
                ],
            ],
            [
                'name' => '[Board S4] A number machine outputs 2a − b for inputs a and b. What is the output for inputs (10, 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute a = 10 and b = 10 into 2a − b.\nStep 2: 2(10) − 10 = 20 − 10 = 10.\nAnswer: 10.",
                'options' => [
                    ['10', true],
                    ['0', false],
                    ['20', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the simplified form of 3 + 2(y − 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Expand 2(y − 1) = 2y − 2.\nStep 2: Add 3: 3 + 2y − 2 = 2y + 1.\nAnswer: 2y + 1.",
                'options' => [
                    ['2y + 1', true],
                    ['2y + 2', false],
                    ['5y − 5', false],
                    ['2y − 1', false],
                ],
            ],
            [
                'name' => '[Board S4] In the saree border pattern A, B, C, A, B, C, ..., which expression gives the positions where Design A appears?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Design A appears at positions 1, 4, 7, 10, ...\nStep 2: Each position is 2 less than a multiple of 3: 3n − 2.\nAnswer: 3n − 2.",
                'options' => [
                    ['3n − 2', true],
                    ['3n − 1', false],
                    ['3n', false],
                    ['n + 3', false],
                ],
            ],
            [
                'name' => '[Board S4] In a traffic signal cycle Red (1), Yellow (2), Green (3), Yellow (4), ..., which expression gives all positions of the Red light?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Red appears at positions 1, 5, 9, 13, ...\nStep 2: Each position is 3 less than a multiple of 4: 4n − 3.\nAnswer: 4n − 3.",
                'options' => [
                    ['4n − 3', true],
                    ['4n − 1', false],
                    ['2n', false],
                    ['4n', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 13d − 2 when d = 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute d = 3 into 13d − 2.\nStep 2: 13(3) − 2 = 39 − 2 = 37.\nAnswer: 37.",
                'options' => [
                    ['37', true],
                    ['41', false],
                    ['14', false],
                    ['33', false],
                ],
            ],
            [
                'name' => '[Board S4] In an endless 4-column grid (Row 1: 1, 2, 3, 4; ...), which columns contain odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Row 1 has odd numbers 1 (Col 1) and 3 (Col 3).\nStep 2: Adding 4 for each new row keeps odd numbers in Column 1 and Column 3.\nAnswer: Column 1 and Column 3.",
                'options' => [
                    ['Column 1 and Column 3', true],
                    ['Column 2 and Column 4', false],
                    ['Column 1 and Column 2', false],
                    ['Only Column 1', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The expressions 3 + 2(y − 1) and 2y + 1 are equal. Reason (R): Expanding 2(y − 1) gives 2y − 2, and 3 + 2y − 2 simplifies to 2y + 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 3 + 2(y − 1) = 2y + 1 is true for all y.\nStep 2: Check Reason (R): The expansion and simplification steps are exact and explain A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): 2 + (x + 3) simplifies to 2x + 6. Reason (R): 2 + (x + 3) is a sum of 2 and (x + 3), not a product.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 2 + (x + 3) = x + 5, NOT 2x + 6. Thus A is false.\nStep 2: Check Reason (R): There is a '+' sign between 2 and (x + 3), so it is addition, not multiplication. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Find the value of 5u and 5 + u when u = 2 and u = 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: When u = 2: 5u = 10, and 5 + u = 7.\nStep 2: When u = 5: 5u = 25, and 5 + u = 10.\nAnswer: At u=2: 10 and 7; at u=5: 25 and 10.",
                'options' => [
                    ['At u=2: 10 and 7; at u=5: 25 and 10', true],
                    ['At u=2: 7 and 10; at u=5: 10 and 25', false],
                    ['At u=2: 10 and 10; at u=5: 25 and 25', false],
                    ['At u=2: 52 and 7; at u=5: 55 and 10', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify: (a) 2d − (d − d) − c, and (b) 2d − d − c − c.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) d − d = 0, so 2d − 0 − c = 2d − c.\nStep 2: (b) 2d − d = d and −c − c = −2c, so d − 2c.\nAnswer: 2d − c and d − 2c.",
                'options' => [
                    ['2d − c and d − 2c', true],
                    ['−c and d − 2c', false],
                    ['2d − c and 2d − 2c', false],
                    ['c and d − c', false],
                ],
            ],
            [
                'name' => '[Board S4] Add 4d − 7c + 9 and 8c − 11 + 9d, and check the value when d = 1 and c = 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Sum = (4d + 9d) + (−7c + 8c) + (9 − 11) = 13d + c − 2.\nStep 2: At d = 1, c = 2: 13(1) + 2 − 2 = 13.\nAnswer: 13d + c − 2; value = 13.",
                'options' => [
                    ['13d + c − 2; value = 13', true],
                    ['13d − c − 2; value = 9', false],
                    ['13d + c + 2; value = 17', false],
                    ['5d + c − 2; value = 5', false],
                ],
            ],
            [
                'name' => '[Board S4] A shopkeeper has 15 pencils in a packet, each costing ₹x. Two pencils are not sold. Write the expression for the amount received for the remaining pencils and simplify it.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Total value of 15 pencils = 15x.\nStep 2: Value of 2 unsold pencils = 2x.\nStep 3: Amount received = 15x − 2x = 13x.\nAnswer: 15x − 2x = 13x.",
                'options' => [
                    ['15x − 2x = 13x', true],
                    ['15x + 2x = 17x', false],
                    ['15 − 2x', false],
                    ['15x − 2', false],
                ],
            ],
            [
                'name' => '[Board S4] What number appears in Row 10, Column 3 of the endless 4-column grid (Row 1: 1, 2, 3, 4; ...)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Use the formula 4(r − 1) + c.\nStep 2: Substitute r = 10 and c = 3: 4(10 − 1) + 3 = 4(9) + 3 = 36 + 3 = 39.\nAnswer: 39.",
                'options' => [
                    ['39', true],
                    ['43', false],
                    ['37', false],
                    ['40', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Evaluate: (a) 83 + 28 − 13 + 32, (b) 42 + 15 − (8 − 7), and (c) 68 − (18 + 13).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) (83 − 13) + (28 + 32) = 70 + 60 = 130.\nStep 2: (b) 57 − 1 = 56.\nStep 3: (c) 68 − 31 = 37.\nAnswer: (a) 130, (b) 56, (c) 37.",
                'options' => [
                    ['(a) 130, (b) 56, (c) 37', true],
                    ['(a) 120, (b) 56, (c) 37', false],
                    ['(a) 130, (b) 58, (c) 63', false],
                    ['(a) 130, (b) 56, (c) 47', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the values of 10y − 3 and 10(y − 3) when y = 2, y = 0, and y = 10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For y = 2: 10(2) − 3 = 17; 10(2 − 3) = −10.\nStep 2: For y = 0: 10(0) − 3 = −3; 10(0 − 3) = −30.\nStep 3: For y = 10: 10(10) − 3 = 97; 10(10 − 3) = 70.\nAnswer: 10y − 3 gives (17, −3, 97); 10(y − 3) gives (−10, −30, 70).",
                'options' => [
                    ['10y − 3 gives (17, −3, 97); 10(y − 3) gives (−10, −30, 70)', true],
                    ['10y − 3 gives (17, 3, 97); 10(y − 3) gives (10, 30, 70)', false],
                    ['Both give (17, −3, 97)', false],
                    ['10y − 3 gives (17, −3, 97); 10(y − 3) gives (−10, −3, 70)', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify: (a) 3a + 9b − 6 + 8a − 4b − 7a + 16, and (b) 8x − (2x − 3) + 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) (3a + 8a − 7a) + (9b − 4b) + (−6 + 16) = 4a + 5b + 10.\nStep 2: (b) 8x − 2x + 3 + 12 = 6x + 15.\nAnswer: (a) 4a + 5b + 10, (b) 6x + 15.",
                'options' => [
                    ['(a) 4a + 5b + 10, (b) 6x + 15', true],
                    ['(a) 4a + 5b + 10, (b) 6x + 9', false],
                    ['(a) 4a + 13b + 10, (b) 6x + 15', false],
                    ['(a) 4a + 5b − 10, (b) 10x + 15', false],
                ],
            ],
            [
                'name' => '[Board S4] Subtract 17g + 9 − 7h from 11 − 10g + 3h, and subtract 8g + 4h − 10 from 7h − 8g + 20.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (11 − 10g + 3h) − (17g + 9 − 7h) = 10h − 27g + 2.\nStep 2: (7h − 8g + 20) − (8g + 4h − 10) = 3h − 16g + 30.\nAnswer: 10h − 27g + 2 and 3h − 16g + 30.",
                'options' => [
                    ['10h − 27g + 2 and 3h − 16g + 30', true],
                    ['10h − 27g + 20 and 3h − 16g + 10', false],
                    ['−4h + 7g + 2 and 3h − 16g + 30', false],
                    ['10h − 27g + 2 and 11h + 10', false],
                ],
            ],
            [
                'name' => '[Board S4] A number machine takes inputs a and b and outputs 2a − b. Find the outputs for (5, 2), (8, 1), and (6, 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (5, 2): 2(5) − 2 = 8.\nStep 2: For (8, 1): 2(8) − 1 = 15.\nStep 3: For (6, 4): 2(6) − 4 = 8.\nAnswer: 8, 15, and 8.",
                'options' => [
                    ['8, 15, and 8', true],
                    ['8, 15, and 10', false],
                    ['12, 17, and 16', false],
                    ['3, 7, and 2', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the algebraic expressions for the 2 × 3 calendar grid dates if the bottom middle cell is w, and find the sum of all 6 dates in terms of w.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Top row: (w − 8), (w − 7), (w − 6). Bottom row: (w − 1), w, (w + 1).\nStep 2: Sum of top row = 3w − 21.\nStep 3: Sum of bottom row = 3w.\nStep 4: Total sum = 6w − 21.\nAnswer: Sum = 6w − 21.",
                'options' => [
                    ['Sum = 6w − 21', true],
                    ['Sum = 6w + 21', false],
                    ['Sum = 6w − 7', false],
                    ['Sum = 5w − 21', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] In the saree border pattern A, B, C, A, B, C, ...: (a) write expressions for the nth occurrence of Design A, Design B, and Design C, and (b) determine which design appears at positions 99, 122, and 148.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Design C occurs at multiples of 3: 3n.\nStep 2: Design B occurs 1 before C: 3n − 1.\nStep 3: Design A occurs 2 before C: 3n − 2.\nStep 4: 99 ÷ 3 has remainder 0 → Design C; 122 ÷ 3 has remainder 2 → Design B; 148 ÷ 3 has remainder 1 → Design A.\nAnswer: A: 3n − 2, B: 3n − 1, C: 3n; 99 → C, 122 → B, 148 → A.",
                'options' => [
                    ['A: 3n − 2, B: 3n − 1, C: 3n; 99 → C, 122 → B, 148 → A', true],
                    ['A: 3n − 2, B: 3n − 1, C: 3n; 99 → C, 122 → A, 148 → B', false],
                    ['A: 3n, B: 3n + 1, C: 3n + 2; 99 → A, 122 → B, 148 → C', false],
                    ['A: 3n − 2, B: 3n − 1, C: 3n; 99 → B, 122 → C, 148 → A', false],
                ],
            ],
            [
                'name' => '[Board S4] Spot the errors and write the correct simplest form for each: (a) 6(p + 2) written as 6p + 8, (b) (4x + 3y) − (3x + 4y) written as x + y, (c) 5 − (2 − 6z) written as 3 − 6z, and (d) 2y + (3y − 6) written as −y + 6.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 6 × 2 = 12, not 8 → 6p + 12.\nStep 2: (b) 3y − 4y = −y, not +y → x − y.\nStep 3: (c) −(−6z) = +6z → 3 + 6z.\nStep 4: (d) 2y + 3y = 5y and −6 stays −6 → 5y − 6.\nAnswer: (a) 6p + 12, (b) x − y, (c) 3 + 6z, (d) 5y − 6.",
                'options' => [
                    ['(a) 6p + 12, (b) x − y, (c) 3 + 6z, (d) 5y − 6', true],
                    ['(a) 6p + 12, (b) x + y, (c) 3 + 6z, (d) 5y + 6', false],
                    ['(a) 6p + 2, (b) x − y, (c) 3 − 6z, (d) 5y − 6', false],
                    ['(a) 6p + 12, (b) x − y, (c) 7 + 6z, (d) y − 6', false],
                ],
            ],
            [
                'name' => '[Board S4] Add the following pairs of algebraic expressions: (a) 4d − 7c + 9 and 8c − 11 + 9d, (b) −6f + 19 − 8s and −23 + 13f + 12s, and (c) 8d − 14c + 9 and 16c − (11 + 9d).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) (4d + 9d) + (−7c + 8c) + (9 − 11) = 13d + c − 2.\nStep 2: (b) (−6f + 13f) + (−8s + 12s) + (19 − 23) = 7f + 4s − 4.\nStep 3: (c) 8d − 14c + 9 + 16c − 11 − 9d = 2c − d − 2.\nAnswer: (a) 13d + c − 2, (b) 7f + 4s − 4, (c) 2c − d − 2.",
                'options' => [
                    ['(a) 13d + c − 2, (b) 7f + 4s − 4, (c) 2c − d − 2', true],
                    ['(a) 13d + c − 2, (b) 7f + 4s − 4, (c) 2c + d − 2', false],
                    ['(a) 13d − c − 2, (b) 7f − 4s − 4, (c) 2c − d − 2', false],
                    ['(a) 13d + c + 2, (b) 7f + 4s + 4, (c) 2c − d + 20', false],
                ],
            ],
            [
                'name' => '[Board S4] A staircase matchstick pattern of squares uses 4 matchsticks for 1 square, 7 for 2 squares, 10 for 3 squares, and so on. Find: (a) the general formula for w squares, (b) matchsticks needed for 10 squares and 25 squares, and (c) how many squares can be made with 61 matchsticks.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: General formula = 4 + 3(w − 1) = 3w + 1.\nStep 2: For w = 10: 3(10) + 1 = 31.\nStep 3: For w = 25: 3(25) + 1 = 76.\nStep 4: If 3w + 1 = 61, then 3w = 60 ⇒ w = 20 squares.\nAnswer: Formula = 3w + 1; w=10 → 31, w=25 → 76; 61 matchsticks make 20 squares.",
                'options' => [
                    ['Formula = 3w + 1; w=10 → 31, w=25 → 76; 61 matchsticks make 20 squares', true],
                    ['Formula = 4w; w=10 → 40, w=25 → 100; 61 matchsticks make 15 squares', false],
                    ['Formula = 3w + 1; w=10 → 31, w=25 → 75; 61 matchsticks make 19 squares', false],
                    ['Formula = 3w + 4; w=10 → 34, w=25 → 79; 61 matchsticks make 19 squares', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Flour Mill Timing): Venkatalakshmi’s flour mill takes 10 seconds to start up, and then 8 seconds per kg to grind grain. Using the expression 10 + 8y, find the time taken to grind 5 kg and 12 kg of grain.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For y = 5 kg: 10 + 8(5) = 10 + 40 = 50 seconds.\nStep 2: For y = 12 kg: 10 + 8(12) = 10 + 96 = 106 seconds.\nAnswer: 50 seconds and 106 seconds.",
                'options' => [
                    ['50 seconds and 106 seconds', true],
                    ['90 seconds and 216 seconds', false],
                    ['40 seconds and 96 seconds', false],
                    ['58 seconds and 128 seconds', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Rope Folding & Cutting): A straight rope cut once gives 2 pieces. Folded once and cut gives 3 pieces. Folded twice and cut gives 4 pieces. Find the number of pieces when folded 10 times and r times, and find how many folds give 17 pieces.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For r folds, pieces = r + 2.\nStep 2: For r = 10: 10 + 2 = 12 pieces.\nStep 3: If r + 2 = 17, then r = 15 folds.\nAnswer: 12 pieces, r + 2 pieces, 15 folds.",
                'options' => [
                    ['12 pieces, r + 2 pieces, 15 folds', true],
                    ['11 pieces, r + 1 pieces, 16 folds', false],
                    ['20 pieces, 2r pieces, 8 folds', false],
                    ['12 pieces, r + 2 pieces, 19 folds', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Furniture Rental Deposit): A shop charges ₹40 per chair and ₹75 per table upfront, and refunds ₹6 per chair and ₹10 per table on return. Using the simplified net expression 34x + 65y, find the net rent paid for 10 chairs and 4 tables.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Substitute x = 10 and y = 4 into 34x + 65y.\nStep 2: 34(10) + 65(4) = 340 + 260 = ₹600.\nAnswer: ₹600.",
                'options' => [
                    ['₹600', true],
                    ['₹700', false],
                    ['₹500', false],
                    ['₹640', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Expressions Using Letter-Numbers, Board Set-4', $questionsData);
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
