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

class Class8MathsChapter4LetterNumbersBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 4: Expressions Using Letter-Numbers.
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
                'name' => '[Board S5] If Aftab’s age is 10 years and Shabnam is 3 years older than Aftab, what is Shabnam’s age?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Shabnam’s age = a + 3.\nStep 2: For a = 10, Shabnam’s age = 10 + 3 = 13 years.\nAnswer: 13 years.",
                'options' => [
                    ['13 years', true],
                    ['7 years', false],
                    ['30 years', false],
                    ['16 years', false],
                ],
            ],
            [
                'name' => '[Board S5] How is 4 × n written concisely in standard algebraic notation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: We omit the multiplication symbol between a number and a letter-number.\nStep 2: Write the number first, followed by the letter: 4n.\nAnswer: 4n.",
                'options' => [
                    ['4n', true],
                    ['n4', false],
                    ['4 + n', false],
                    ['4 − n', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the 29th term of the sequence 4, 8, 12, 16, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The nth term is 4n.\nStep 2: Substitute n = 29: 4 × 29 = 116.\nAnswer: 116.",
                'options' => [
                    ['116', true],
                    ['112', false],
                    ['120', false],
                    ['33', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the perimeter of an equilateral triangle with side length a units?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: An equilateral triangle has 3 equal sides of length a.\nStep 2: Perimeter = 3a units.\nAnswer: 3a units.",
                'options' => [
                    ['3a units', true],
                    ['4a units', false],
                    ['5a units', false],
                    ['6a units', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 3a − 3b when a = 5 and b = 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute a = 5, b = 2: 3(5) − 3(2).\nStep 2: 15 − 6 = 9.\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['21', false],
                    ['3', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify: 12n − 4n.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Combine like terms: (12 − 4)n = 8n.\nAnswer: 8n.",
                'options' => [
                    ['8n', true],
                    ['16n', false],
                    ['8', false],
                    ['−8n', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the simplified form of 3(3a − 3b) − 8a − 4b − 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Expand: 9a − 9b − 8a − 4b − 16.\nStep 2: Group like terms: (9a − 8a) + (−9b − 4b) − 16 = a − 13b − 16.\nAnswer: a − 13b − 16.",
                'options' => [
                    ['a − 13b − 16', true],
                    ['a − 5b − 16', false],
                    ['17a − 13b − 16', false],
                    ['a + 13b − 16', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify: 2(2x − 3) + 8x + 12.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Expand: 4x − 6 + 8x + 12.\nStep 2: Combine: 12x + 6.\nAnswer: 12x + 6.",
                'options' => [
                    ['12x + 6', true],
                    ['12x + 9', false],
                    ['12x − 6', false],
                    ['10x + 6', false],
                ],
            ],
            [
                'name' => '[Board S5] Add 13m − 12n and 12n − 13m.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (13m − 13m) + (−12n + 12n) = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['26m − 24n', false],
                    ['m − n', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of (23 − 10 × 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Perform multiplication first: 10 × 2 = 20.\nStep 2: Subtract from 23: 23 − 20 = 3.\nAnswer: 3.",
                'options' => [
                    ['3', true],
                    ['26', false],
                    ['43', false],
                    ['13', false],
                ],
            ],
            [
                'name' => '[Board S5] Which expression represents the sum of 5y, −6, x, x, 2, and 5y?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group like terms: (5y + 5y) + (x + x) + (−6 + 2).\nStep 2: Simplify: 10y + 2x − 4.\nAnswer: 10y + 2x − 4.",
                'options' => [
                    ['10y + 2x − 4', true],
                    ['10y + 2x + 4', false],
                    ['5y + 2x − 4', false],
                    ['10y + x − 4', false],
                ],
            ],
            [
                'name' => '[Board S5] In the saree border pattern A, B, C, A, B, C, ..., which expression gives the positions of Design B?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Design B appears at positions 2, 5, 8, 11, ...\nStep 2: Each position is 1 less than a multiple of 3: 3n − 1.\nAnswer: 3n − 1.",
                'options' => [
                    ['3n − 1', true],
                    ['3n − 2', false],
                    ['3n', false],
                    ['3n + 1', false],
                ],
            ],
            [
                'name' => '[Board S5] A number machine takes inputs a and b and outputs ab + 1. What is the output for (4, 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute a = 4, b = 1 into ab + 1.\nStep 2: 4 × 1 + 1 = 5.\nAnswer: 5.",
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] In the X-shaped square pattern (Step 1 has 5 squares, Step 2 has 9, Step 3 has 13), how many squares are in Step 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Formula for Step n is 4n + 1.\nStep 2: For n = 4: 4(4) + 1 = 17.\nAnswer: 17.",
                'options' => [
                    ['17', true],
                    ['16', false],
                    ['18', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S5] In the endless 4-column grid (Row 1: 1, 2, 3, 4; ...), what number is in Row 1, Column 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Formula = 4(r − 1) + c.\nStep 2: For r = 1, c = 4: 4(0) + 4 = 4.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['8', false],
                    ['1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify: 23 + 4(6m − 3n) − 8n − 3m − 18.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Expand 4(6m − 3n) = 24m − 12n.\nStep 2: Combine: (23 − 18) + (24m − 3m) + (−12n − 8n) = 5 + 21m − 20n.\nAnswer: 5 + 21m − 20n.",
                'options' => [
                    ['5 + 21m − 20n', true],
                    ['5 + 21m − 4n', false],
                    ['41 + 21m − 20n', false],
                    ['5 + 27m − 20n', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the simplified form of 4(2r + 3s + 5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply each term inside the bracket by 4.\nStep 2: 4(2r) + 4(3s) + 4(5) = 8r + 12s + 20.\nAnswer: 8r + 12s + 20.",
                'options' => [
                    ['8r + 12s + 20', true],
                    ['−20 − 8r − 12s', false],
                    ['8r + 3s + 5', false],
                    ['6r + 7s + 9', false],
                ],
            ],
            [
                'name' => '[Board S5] If w + 2 is operated on by + 3 and then × 4, what is the resulting expression?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (w + 2) + 3 = w + 5.\nStep 2: 4 × (w + 5) = 4w + 20.\nAnswer: 4w + 20.",
                'options' => [
                    ['4w + 20', true],
                    ['4w + 8', false],
                    ['4w + 5', false],
                    ['w + 20', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In an endless calendar, the sum of the 5 numbers in a plus (+) shape with centre a is always 5a. Reason (R): The four outer numbers (a − 7, a + 7, a − 1, a + 1) cancel their offsets when added to a.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): (a − 7) + (a + 7) + (a − 1) + (a + 1) + a = 5a. Thus A is true.\nStep 2: Check Reason (R): −7 + 7 = 0 and −1 + 1 = 0, so the offsets cancel cleanly. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): 6(p + 2) simplifies to 6p + 8. Reason (R): By the distributive property, 6(p + 2) = 6 × p + 6 × 2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 6(p + 2) = 6p + 12, NOT 6p + 8. Thus A is false.\nStep 2: Check Reason (R): 6(p + 2) = 6 × p + 6 × 2 is the correct distributive law. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Write algebraic expressions for: (a) 2 less than 13 times d, and (b) 13 less than 2 times d.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 13 times d is 13d; 2 less than that is 13d − 2.\nStep 2: (b) 2 times d is 2d; 13 less than that is 2d − 13.\nAnswer: 13d − 2 and 2d − 13.",
                'options' => [
                    ['13d − 2 and 2d − 13', true],
                    ['2 − 13d and 13 − 2d', false],
                    ['13d + 2 and 2d + 13', false],
                    ['11d and −11d', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate 20 + 8 × (16 − 6) and 7 × 4 + 9 × 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 20 + 8 × (16 − 6) = 20 + 8 × 10 = 20 + 80 = 100.\nStep 2: 7 × 4 + 9 × 6 = 28 + 54 = 82.\nAnswer: 100 and 82.",
                'options' => [
                    ['100 and 82', true],
                    ['280 and 82', false],
                    ['100 and 72', false],
                    ['200 and 82', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify: (a) 8x − (2x − 3) + 12, and (b) 8h − (5 + 7h) + 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 8x − 2x + 3 + 12 = 6x + 15.\nStep 2: (b) 8h − 5 − 7h + 9 = h + 4.\nAnswer: 6x + 15 and h + 4.",
                'options' => [
                    ['6x + 15 and h + 4', true],
                    ['6x + 9 and h + 14', false],
                    ['10x + 15 and h + 4', false],
                    ['6x + 15 and 15h + 4', false],
                ],
            ],
            [
                'name' => '[Board S5] Add −26m + 24n and 26m − 24n, and also add 6f − 20 + 8s and 23 − 13f − 12s.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (−26m + 26m) + (24n − 24n) = 0.\nStep 2: (6f − 13f) + (8s − 12s) + (−20 + 23) = −7f − 4s + 3.\nAnswer: 0 and −7f − 4s + 3.",
                'options' => [
                    ['0 and −7f − 4s + 3', true],
                    ['0 and 7f + 4s − 3', false],
                    ['52m and −7f − 4s + 3', false],
                    ['0 and −7f + 4s + 3', false],
                ],
            ],
            [
                'name' => '[Board S5] In the endless 4-column grid, find the row and column of 124.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Divide 124 by 4: 124 = 4 × 31 = 4(30) + 4.\nStep 2: Comparing with 4(r − 1) + c gives r = 31 and c = 4.\nAnswer: Row 31, Column 4.",
                'options' => [
                    ['Row 31, Column 4', true],
                    ['Row 30, Column 4', false],
                    ['Row 31, Column 1', false],
                    ['Row 32, Column 4', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Simplify the following: (a) 4(x + y) − y, (b) 3(3a − 3b) − 8a − 4b − 16, and (c) 5(2w + 3x + 4w).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 4x + 4y − y = 4x + 3y.\nStep 2: (b) 9a − 9b − 8a − 4b − 16 = a − 13b − 16.\nStep 3: (c) 5(6w + 3x) = 30w + 15x.\nAnswer: (a) 4x + 3y, (b) a − 13b − 16, (c) 30w + 15x.",
                'options' => [
                    ['(a) 4x + 3y, (b) a − 13b − 16, (c) 30w + 15x', true],
                    ['(a) 4x + 3y, (b) a − 5b − 16, (c) 30w + 15x', false],
                    ['(a) 4x + y, (b) a − 13b − 16, (c) 10w + 15x + 20w', false],
                    ['(a) 4x + 3y, (b) a − 13b + 16, (c) 30w + 3x', false],
                ],
            ],
            [
                'name' => '[Board S5] Subtract: (a) 9a − 6b + 14 from 6a − (9b + 18), and (b) 8g + 4h − 10 from 7h − 8g + 20.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) (6a − 9b − 18) − (9a − 6b + 14) = −3a − 3b − 32 = −(3a + 3b + 32).\nStep 2: (b) (7h − 8g + 20) − (8g + 4h − 10) = 3h − 16g + 30.\nAnswer: −(3a + 3b + 32) and 3h − 16g + 30.",
                'options' => [
                    ['−(3a + 3b + 32) and 3h − 16g + 30', true],
                    ['−3a + 3b − 32 and 3h − 16g + 10', false],
                    ['−(3a + 3b + 32) and 3h + 10', false],
                    ['3a + 3b + 32 and 3h − 16g + 30', false],
                ],
            ],
            [
                'name' => '[Board S5] In the triangle matchstick pattern (Step 1: 3, Step 2: 5, Step 3: 7, ...), find the number of matchsticks in Step 33 and Step 84 using the formula 2y + 1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For Step 33: 2(33) + 1 = 66 + 1 = 67.\nStep 2: For Step 84: 2(84) + 1 = 168 + 1 = 169.\nAnswer: 67 and 169.",
                'options' => [
                    ['67 and 169', true],
                    ['66 and 168', false],
                    ['68 and 170', false],
                    ['65 and 167', false],
                ],
            ],
            [
                'name' => '[Board S5] A snail climbs u = 12 cm during the day and slips d = 7 cm during the night for 10 days and 10 nights. Use 10(u − d) to find how far away it is from the start after 10 days and 10 nights.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Net progress per day-night cycle = 12 − 7 = 5 cm.\nStep 2: After 10 cycles: 10(12 − 7) = 10 × 5 = 50 cm.\nAnswer: 50 cm.",
                'options' => [
                    ['50 cm', true],
                    ['190 cm', false],
                    ['120 cm', false],
                    ['70 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In the traffic signal cycle Red (1), Yellow (2), Green (3), Yellow (4), ..., write the general expressions for Red, Green, and Yellow positions, and find the colour at position 343.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Red = 4n − 3, Green = 4n − 1, Yellow = 2n.\nStep 2: Divide 343 by 4: 343 = 4 × 85 + 3 = 4(86) − 1.\nStep 3: Since 343 fits 4n − 1, the colour is Green.\nAnswer: Red: 4n − 3, Green: 4n − 1, Yellow: 2n; position 343 is Green.",
                'options' => [
                    ['Red: 4n − 3, Green: 4n − 1, Yellow: 2n; position 343 is Green', true],
                    ['Red: 4n − 3, Green: 4n − 1, Yellow: 2n; position 343 is Yellow', false],
                    ['Red: 4n − 1, Green: 4n − 3, Yellow: 2n; position 343 is Red', false],
                    ['Red: 4n, Green: 4n − 1, Yellow: 2n; position 343 is Green', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of all numbers in the 4 × 4 grid whose 4 corners are −5g and 12 inner/edge cells are 5k. Evaluate the sum when g = 2 and k = 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Sum = 4(−5g) + 12(5k) = −20g + 60k.\nStep 2: Substitute g = 2 and k = 3: −20(2) + 60(3) = −40 + 180 = 140.\nAnswer: −20g + 60k; value = 140.",
                'options' => [
                    ['−20g + 60k; value = 140', true],
                    ['−20g + 60k; value = 220', false],
                    ['20g + 60k; value = 220', false],
                    ['−20g + 40k; value = 80', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Complete the operations starting from w + 2 along all four paths: (a) − 5 then × 3, (b) + 3 then × 4, (c) − 8 then − 4, and (d) − 4 then × 3.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) (w + 2) − 5 = w − 3; 3(w − 3) = 3w − 9.\nStep 2: (b) (w + 2) + 3 = w + 5; 4(w + 5) = 4w + 20.\nStep 3: (c) (w + 2) − 8 = w − 6; (w − 6) − 4 = w − 10.\nStep 4: (d) (w + 2) − 4 = w − 2; 3(w − 2) = 3w − 6.\nAnswer: (a) 3w − 9, (b) 4w + 20, (c) w − 10, (d) 3w − 6.",
                'options' => [
                    ['(a) 3w − 9, (b) 4w + 20, (c) w − 10, (d) 3w − 6', true],
                    ['(a) 3w − 3, (b) 4w + 20, (c) w − 10, (d) 3w − 6', false],
                    ['(a) 3w − 9, (b) 4w + 5, (c) w − 12, (d) 3w − 6', false],
                    ['(a) 3w − 9, (b) 4w + 20, (c) w − 6, (d) 3w − 2', false],
                ],
            ],
            [
                'name' => '[Board S5] A local train travels from Yahapur to Vahapur stopping at 3 intermediate stations for 2 minutes each, with travel time t minutes between consecutive stations. Write the total time expression, find the time for t = 4 and t = 7, and find t if total time is 46 minutes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Total time = 4t + 6 minutes.\nStep 2: For t = 4: 4(4) + 6 = 22 minutes.\nStep 3: For t = 7: 4(7) + 6 = 34 minutes.\nStep 4: If 4t + 6 = 46, then 4t = 40 ⇒ t = 10 minutes.\nAnswer: 4t + 6; t=4 → 22 min, t=7 → 34 min; 46 min → t = 10.",
                'options' => [
                    ['4t + 6; t=4 → 22 min, t=7 → 34 min; 46 min → t = 10', true],
                    ['3t + 6; t=4 → 18 min, t=7 → 27 min; 46 min → t = 13', false],
                    ['4t + 6; t=4 → 22 min, t=7 → 34 min; 46 min → t = 11', false],
                    ['4t + 2; t=4 → 18 min, t=7 → 30 min; 46 min → t = 11', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify the 6 expressions: (a) p + p + p + p, (b) p − q + p − q, (c) p + q − (p + q), (d) p − q − p − q, (e) 2d − d − d − d, and (f) 2d − d − (d − c).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 4p.\nStep 2: (b) 2p − 2q.\nStep 3: (c) p + q − p − q = 0.\nStep 4: (d) −2q.\nStep 5: (e) −d; (f) 2d − d − d + c = c.\nAnswer: (a) 4p, (b) 2p − 2q, (c) 0, (d) −2q, (e) −d, (f) c.",
                'options' => [
                    ['(a) 4p, (b) 2p − 2q, (c) 0, (d) −2q, (e) −d, (f) c', true],
                    ['(a) 4p, (b) 2p − 2q, (c) 2q, (d) 0, (e) −d, (f) −c', false],
                    ['(a) 4p, (b) 0, (c) 0, (d) −2q, (e) d, (f) c', false],
                    ['(a) p + 4, (b) 2p − 2q, (c) 0, (d) −2q, (e) −d, (f) c', false],
                ],
            ],
            [
                'name' => '[Board S5] In the X-shaped square pattern (Step 1: 5 squares, Step 2: 9 squares, Step 3: 13 squares), find: (a) the formula for squares in Step n, (b) the formula for total vertices in Step n, and (c) the number of squares and vertices in Step 10.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Squares in Step n = 5 + 4(n − 1) = 4n + 1.\nStep 2: Vertices in Step n = 4(4n + 1) = 16n + 4.\nStep 3: At n = 10: squares = 4(10) + 1 = 41; vertices = 16(10) + 4 = 164.\nAnswer: Squares = 4n + 1, vertices = 16n + 4; at Step 10: 41 squares and 164 vertices.",
                'options' => [
                    ['Squares = 4n + 1, vertices = 16n + 4; at Step 10: 41 squares and 164 vertices', true],
                    ['Squares = 4n + 1, vertices = 16n + 4; at Step 10: 40 squares and 160 vertices', false],
                    ['Squares = 4n, vertices = 16n; at Step 10: 40 squares and 160 vertices', false],
                    ['Squares = 4n + 1, vertices = 12n + 4; at Step 10: 41 squares and 124 vertices', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Catering Order): A catering stall sells Jowar roti at ₹30 per plate and Pulao at ₹20 per plate. On Independence Day, x = 45 plates of Jowar roti and y = 60 plates of Pulao are ordered. Write the algebraic expression for total revenue and calculate the total amount earned.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Expression for total revenue = 30x + 20y.\nStep 2: Substitute x = 45, y = 60: 30(45) + 20(60) = 1350 + 1200 = ₹2550.\nAnswer: 30x + 20y; ₹2550.",
                'options' => [
                    ['30x + 20y; ₹2550', true],
                    ['30x + 20y; ₹2700', false],
                    ['20x + 30y; ₹2550', false],
                    ['50(x + y); ₹5250', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Radha’s Cycling Practice): Radha cycles 5 km daily in Week 1 and increases her daily distance by z = 2 km each week. Using the 3-week total formula 105 + 21z, find how many kilometres she cycles in total over 3 weeks.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Substitute z = 2 into 105 + 21z.\nStep 2: 105 + 21(2) = 105 + 42 = 147 km.\nAnswer: 147 km.",
                'options' => [
                    ['147 km', true],
                    ['126 km', false],
                    ['119 km', false],
                    ['154 km', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (4-Column Grid Investigation): In the endless 4-column grid with formula 4(r − 1) + c, find the number in Row 25, Column 2, and find the row and column of 147.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For Row 25, Col 2: 4(25 − 1) + 2 = 4(24) + 2 = 96 + 2 = 98.\nStep 2: For 147: 147 = 4 × 36 + 3 = 4(37 − 1) + 3 → Row 37, Column 3.\nAnswer: 98; Row 37, Column 3.",
                'options' => [
                    ['98; Row 37, Column 3', true],
                    ['102; Row 37, Column 3', false],
                    ['98; Row 36, Column 3', false],
                    ['96; Row 37, Column 2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Expressions Using Letter-Numbers, Board Set-5', $questionsData);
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
