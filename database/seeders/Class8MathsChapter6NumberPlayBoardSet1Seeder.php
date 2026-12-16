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

class Class8MathsChapter6NumberPlayBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 6: Number Play.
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
                'name' => 'Chapter 6: Number Play',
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
                'name' => '[Board S1] In a line of children, each child calls out the number of children in front of them who are taller than them. What number does the first child in line ALWAYS call out?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: There are 0 children standing in front of the first child.\nStep 2: Therefore, the number of taller children in front of them is always 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['7', false],
                    ['Depends on their height', false],
                ],
            ],
            [
                'name' => '[Board S1] Using the same height rule, what is the largest possible number any person can call out in a group of 8 people?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The last person in line has 7 people in front of them.\nStep 2: If all 7 people in front are taller than the last person, they call out 7.\nAnswer: 7.",
                'options' => [
                    ['7', true],
                    ['8', false],
                    ['6', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the parity of the sum of any two consecutive counting numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Of any two consecutive counting numbers, one is even and the other is odd.\nStep 2: Even + Odd = Odd.\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Always 0', false],
                    ['Sometimes even, sometimes odd', false],
                ],
            ],
            [
                'name' => '[Board S1] Kishor has 5 empty boxes and cards containing only odd numbers. Can he place one card in each box so that the sum is 30?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The sum of 5 odd numbers (an odd count of odd numbers) is always odd.\nStep 2: Since 30 is even, it is impossible.\nAnswer: No, because the sum of 5 odd numbers is always odd.",
                'options' => [
                    ['No, because the sum of 5 odd numbers is always odd', true],
                    ['Yes, using 1 + 3 + 5 + 7 + 14', false],
                    ['Yes, using 3 + 5 + 7 + 9 + 6', false],
                    ['Yes, because 30 is a multiple of 5', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the parity of (odd − even)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Subtracting an even number from an odd number leaves an odd number.\nStep 2: For example, 7 − 2 = 5 (odd).\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S1] Without multiplying, what is the parity of the number of small squares in a 27 × 13 grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both 27 and 13 are odd numbers.\nStep 2: The product of two odd numbers is always odd.\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['Prime', false],
                ],
            ],
            [
                'name' => '[Board S1] Which algebraic expression gives the nth even counting number (2, 4, 6, 8, ...)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Every even counting number is 2 times its position n.\nStep 2: Thus the nth even number is 2n.\nAnswer: 2n.",
                'options' => [
                    ['2n', true],
                    ['2n − 1', false],
                    ['n + 2', false],
                    ['4n', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the 100th odd counting number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The nth odd number is 2n − 1.\nStep 2: For n = 100: 2(100) − 1 = 200 − 1 = 199.\nAnswer: 199.",
                'options' => [
                    ['199', true],
                    ['200', false],
                    ['201', false],
                    ['101', false],
                ],
            ],
            [
                'name' => '[Board S1] In a 3 × 3 magic square filled using the numbers 1 to 9 without repetition, what MUST the magic sum be?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of numbers 1 to 9 = 1 + 2 + ... + 9 = 45.\nStep 2: Since all 3 rows have equal sums adding up to 45, each row (magic sum) = 45 ÷ 3 = 15.\nAnswer: 15.",
                'options' => [
                    ['15', true],
                    ['45', false],
                    ['18', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] In a 3 × 3 magic square filled using the numbers 1 to 9, which number MUST occur at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The centre cell participates in 4 lines summing to 15 (middle row, middle column, and 2 diagonals).\nStep 2: Only 5 can be paired with 4 distinct pairs of numbers from 1–9 to sum to 15.\nAnswer: 5.",
                'options' => [
                    ['5', true],
                    ['1', false],
                    ['9', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the magic sum of the Chautīsā Yantra, the 10th-century 4 × 4 magic square at Khajuraho?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The word Chautīs means 34 in Hindi.\nStep 2: Every row, column, and diagonal in the Chautīsā Yantra adds up to 34.\nAnswer: 34.",
                'options' => [
                    ['34', true],
                    ['15', false],
                    ['45', false],
                    ['64', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the next number in the Virahāṅka–Fibonacci sequence: 1, 2, 3, 5, 8, 13, 21, 34, 55, ___?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each term is the sum of the two preceding terms.\nStep 2: 34 + 55 = 89.\nAnswer: 89.",
                'options' => [
                    ['89', true],
                    ['76', false],
                    ['90', false],
                    ['84', false],
                ],
            ],
            [
                'name' => '[Board S1] How many rhythms of 6 beats can be formed using short syllables (1 beat) and long syllables (2 beats)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The number of rhythms for n = 1, 2, 3, 4, 5, 6 beats follows the Virahāṅka sequence: 1, 2, 3, 5, 8, 13.\nStep 2: Thus for 6 beats, there are 8 + 5 = 13 rhythms.\nAnswer: 13.",
                'options' => [
                    ['13', true],
                    ['8', false],
                    ['21', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] In the cryptarithm T + T + T = UT (where T and U are digits 0–9), what is the value of T?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3 × T must be a 2-digit number ending in T.\nStep 2: Testing T = 5 gives 5 + 5 + 5 = 15, where U = 1 and T = 5.\nAnswer: 5.",
                'options' => [
                    ['5', true],
                    ['2', false],
                    ['3', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] A light bulb is currently ON. Dorjee toggles its switch 77 times. Will the bulb be ON or OFF?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Starting from ON, an even number of toggles leaves the bulb ON, while an odd number of toggles turns it OFF.\nStep 2: Since 77 is an odd number, the bulb will be OFF.\nAnswer: OFF.",
                'options' => [
                    ['OFF', true],
                    ['ON', false],
                    ['Half-lit', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following expressions ALWAYS produces an odd number for every integer m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 4m is always even because it is a multiple of 2.\nStep 2: Subtracting 1 from an even number always gives an odd number, so 4m − 1 is always odd.\nAnswer: 4m − 1.",
                'options' => [
                    ['4m − 1', true],
                    ['3m + 4', false],
                    ['100m', false],
                    ['48m − 2', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the parity of the sum of all numbers from 1 to 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: From 1 to 100, there are 50 odd numbers and 50 even numbers.\nStep 2: Sum of 50 odd numbers (even count) is even, and sum of 50 even numbers is even.\nStep 3: Even + Even = Even (actual sum = 5050).\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Zero', false],
                    ['Negative', false],
                ],
            ],
            [
                'name' => '[Board S1] If every number in a 3 × 3 magic square with magic sum 15 is increased by 1, what is the new magic sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Increasing each of the 3 numbers in a row by 1 increases the row sum by 3 × 1 = 3.\nStep 2: New magic sum = 15 + 3 = 18.\nAnswer: 18.",
                'options' => [
                    ['18', true],
                    ['16', false],
                    ['30', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): Martin and Maria, born exactly one year apart, cannot have ages adding up to 112. Reason (R): Two consecutive integers always consist of one even and one odd number, whose sum is always odd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 112 is even, so consecutive ages cannot sum to 112. Thus A is true.\nStep 2: Check Reason (R): One even + one odd = odd, which directly proves why consecutive ages cannot sum to an even number. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): A 3 × 3 grid filled with numbers 1 to 9 can have a row sum of 5 or 26. Reason (R): With numbers 1 to 9 without repetition, the smallest 3-number sum is 6 and the largest is 24.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Since 5 < 6 and 26 > 24, neither 5 nor 26 is possible. Thus A is false.\nStep 2: Check Reason (R): 1 + 2 + 3 = 6 (minimum) and 7 + 8 + 9 = 24 (maximum). Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Identify whether each statement is Always True, Only Sometimes True, or Never True for the height-counting line rule: (a) If a person is the tallest, their number is 0; (b) If a person says 0, they are the tallest in the group.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) Nobody is taller than the tallest person, so they always have 0 taller people in front → Always True.\nStep 2: (b) The first person in line always says 0 even if they are not the tallest → Only Sometimes True.\nAnswer: (a) Always True, (b) Only Sometimes True.",
                'options' => [
                    ['(a) Always True, (b) Only Sometimes True', true],
                    ['(a) Always True, (b) Always True', false],
                    ['(a) Only Sometimes True, (b) Always True', false],
                    ['(a) Never True, (b) Only Sometimes True', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the parity of: (a) sum of 2 even numbers and 2 odd numbers, and (b) sum of 5 even numbers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) (even + even) + (odd + odd) = even + even = even.\nStep 2: (b) Sum of any number of even numbers is even.\nAnswer: Both are Even.",
                'options' => [
                    ['Both are Even', true],
                    ['(a) Odd, (b) Even', false],
                    ['(a) Even, (b) Odd', false],
                    ['Both are Odd', false],
                ],
            ],
            [
                'name' => '[Board S1] Determine the parity of the number of small squares in: (a) 42 × 78 grid, and (b) 135 × 654 grid, without multiplying.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) Both 42 and 78 are even, so the product is even.\nStep 2: (b) 654 is even, so 135 × 654 is even (odd × even = even).\nAnswer: Both are Even.",
                'options' => [
                    ['Both are Even', true],
                    ['(a) Even, (b) Odd', false],
                    ['(a) Odd, (b) Even', false],
                    ['Both are Odd', false],
                ],
            ],
            [
                'name' => '[Board S1] Write the next 3 numbers in the Virahāṅka sequence after 89: 1, 2, 3, 5, 8, 13, 21, 34, 55, 89, ___, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 55 + 89 = 144.\nStep 2: 89 + 144 = 233.\nStep 3: 144 + 233 = 377.\nAnswer: 144, 233, 377.",
                'options' => [
                    ['144, 233, 377', true],
                    ['144, 233, 3779', false],
                    ['134, 223, 357', false],
                    ['144, 243, 387', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve the cryptarithm UT + TA = TAT, where U, T, A are single digits.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Adding two 2-digit numbers gives a 3-digit sum TAT, so the hundreds digit T = 1.\nStep 2: In the units place, T + A = T (or 10 + T), so A = 0.\nStep 3: In the tens place, U + T = 10 + A = 10 ⇒ U + 1 = 10 ⇒ U = 9 (check: 91 + 10 = 101).\nAnswer: U = 9, T = 1, A = 0.",
                'options' => [
                    ['U = 9, T = 1, A = 0', true],
                    ['U = 8, T = 1, A = 0', false],
                    ['U = 9, T = 2, A = 0', false],
                    ['U = 9, T = 1, A = 2', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Lakpa has an odd number of ₹1 coins, an odd number of ₹5 coins, and an even number of ₹10 coins. He calculated the total and got ₹205. Did he make a mistake? Explain using parity.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Odd number of ₹1 coins gives an odd amount.\nStep 2: Odd number of ₹5 coins gives an odd amount.\nStep 3: Even number of ₹10 coins gives an even amount.\nStep 4: Total = odd + odd + even = even. Since ₹205 is odd, Lakpa definitely made a mistake.\nAnswer: Yes, he made a mistake because the total must be even, not ₹205.",
                'options' => [
                    ['Yes, he made a mistake because the total must be even, not ₹205', true],
                    ['No, he could have 5 coins of ₹1, 20 coins of ₹5, and 10 coins of ₹10', false],
                    ['Yes, because ₹10 coins always give an odd total', false],
                    ['No, ₹205 is possible', false],
                ],
            ],
            [
                'name' => '[Board S1] Why is the sum of all three row sums (or all three column sums) in any 3 × 3 grid filled with numbers 1 to 9 always equal to 45, and what is the sum of all 6 circle numbers?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Adding the three row sums adds every cell in the 3 × 3 grid exactly once.\nStep 2: Since the cells contain 1 to 9 without repetition, their sum is 1 + 2 + ... + 9 = 45.\nStep 3: Similarly, the three column sums add to 45, so all 6 circle sums add to 45 + 45 = 90.\nAnswer: Row sums = 45, column sums = 45, total of all 6 circles = 90.",
                'options' => [
                    ['Row sums = 45, column sums = 45, total of all 6 circles = 90', true],
                    ['Row sums = 15, column sums = 15, total of all 6 circles = 30', false],
                    ['Row sums = 45, column sums = 45, total of all 6 circles = 45', false],
                    ['Row sums = 30, column sums = 60, total of all 6 circles = 90', false],
                ],
            ],
            [
                'name' => '[Board S1] Using the generalised 3 × 3 magic square with centre m ([m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3]), create a magic square with centre number 25 and state its magic sum.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Substitute m = 25 into the generalised form.\nStep 2: Top row: 28, 21, 26; Middle row: 23, 25, 27; Bottom row: 24, 29, 22.\nStep 3: Magic sum = 3 × 25 = 75.\nAnswer: [28, 21, 26 / 23, 25, 27 / 24, 29, 22]; magic sum = 75.",
                'options' => [
                    ['[28, 21, 26 / 23, 25, 27 / 24, 29, 22]; magic sum = 75', true],
                    ['[28, 21, 26 / 23, 25, 27 / 24, 29, 22]; magic sum = 60', false],
                    ['[26, 21, 28 / 27, 25, 23 / 22, 29, 24]; magic sum = 50', false],
                    ['[27, 20, 25 / 22, 24, 26 / 23, 28, 21]; magic sum = 72', false],
                ],
            ],
            [
                'name' => '[Board S1] Two consecutive numbers in the Virahāṅka sequence are 987 and 1597. Find the next 2 numbers and the previous 2 numbers in the sequence.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Next two numbers: 987 + 1597 = 2584, and 1597 + 2584 = 4181.\nStep 2: Previous two numbers: 1597 − 987 = 610, and 987 − 610 = 377.\nAnswer: Next: 2584, 4181; Previous: 610, 377.",
                'options' => [
                    ['Next: 2584, 4181; Previous: 610, 377', true],
                    ['Next: 2484, 4081; Previous: 610, 377', false],
                    ['Next: 2584, 4181; Previous: 510, 477', false],
                    ['Next: 2584, 4181; Previous: 620, 367', false],
                ],
            ],
            [
                'name' => '[Board S1] Angaan climbs an 8-step staircase taking either 1 step or 2 steps at a time. In how many different ways can he reach the top?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Climbing an n-step staircase with 1- or 2-step moves is identical to writing n as a sum of 1s and 2s.\nStep 2: This equals the nth Virahāṅka number: 1, 2, 3, 5, 8, 13, 21, 34.\nStep 3: The 8th term is 34.\nAnswer: 34 ways.",
                'options' => [
                    ['34 ways', true],
                    ['21 ways', false],
                    ['55 ways', false],
                    ['16 ways', false],
                ],
            ],
            [
                'name' => '[Board S1] Liswini counted 50 loose sheets from an encyclopaedia, each printed on both sides (so each sheet has one odd page number and one even page number). Can the sum of all page numbers of the loose sheets be 6000? Explain.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 50 sheets give 50 odd page numbers and 50 even page numbers.\nStep 2: Sum of 50 even numbers is even.\nStep 3: Sum of 50 (even count) odd numbers is even.\nStep 4: Total sum = even + even = even. Since 6000 is even, yes, it is possible.\nAnswer: Yes, because 50 odd and 50 even page numbers sum to an even number, and 6000 is even.",
                'options' => [
                    ['Yes, because 50 odd and 50 even page numbers sum to an even number, and 6000 is even', true],
                    ['No, because 50 odd numbers sum to an odd number', false],
                    ['No, because 6000 is not divisible by 50', false],
                    ['Yes, because every sheet sums to 120', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Fill the 3 × 3 grid using numbers 1 to 9 without repetition so that row sums are 13, 14, 18 and column sums are 24, 9, 12, given 9 is in top-left and 5 is in bottom-right.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Row 1 starts with 9 and sums to 13, so the other two entries sum to 4 → 1 and 3 (col 2 sums to 9, col 3 sums to 12).\nStep 2: Col 1 has 9 and sums to 24, so the other two entries sum to 15 → 8 and 7.\nStep 3: Row 3 has 7 and 5 (sum 12) and must sum to 18, so bottom-middle is 6.\nStep 4: Remaining digits 2 and 4 fill Row 2: [8, 2, 4] (sum 14).\nAnswer: Row 1: 9, 1, 3; Row 2: 8, 2, 4; Row 3: 7, 6, 5.",
                'options' => [
                    ['Row 1: 9, 1, 3; Row 2: 8, 2, 4; Row 3: 7, 6, 5', true],
                    ['Row 1: 9, 3, 1; Row 2: 8, 4, 2; Row 3: 7, 6, 5', false],
                    ['Row 1: 9, 2, 2; Row 2: 8, 1, 5; Row 3: 7, 6, 5', false],
                    ['Row 1: 9, 1, 3; Row 2: 7, 2, 5; Row 3: 8, 6, 4', false],
                ],
            ],
            [
                'name' => '[Board S1] Prove systematically why in a 3 × 3 magic square made with numbers 1 to 9: (a) the magic sum must be 15, (b) 1 and 9 cannot be at the centre, and (c) 1 and 9 cannot be in any corner.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) Sum of 1–9 is 45, and 3 equal rows sum to 45, so each row sums to 45 ÷ 3 = 15.\nStep 2: (b) If 9 were at the centre, it would pair with 8 in some line: 8 + 9 + third = 15 is impossible. If 1 were at the centre, 2 + 1 + third = 15 requires third = 12 > 9, impossible.\nStep 3: (c) A corner participates in 3 lines (row, col, diagonal), so 1 in a corner needs 3 distinct pairs summing to 14; only 5+9 and 6+8 exist (only 2 pairs). Similarly 9 needs 3 pairs summing to 6; only 1+5 and 2+4 exist.\nAnswer: Magic sum = 15; centre cannot be 1 or 9; corners have 3 lines so 1 and 9 only have 2 valid pairs each.",
                'options' => [
                    ['Magic sum = 15; centre cannot be 1 or 9; corners have 3 lines so 1 and 9 only have 2 valid pairs each', true],
                    ['Magic sum = 45; centre is 1; corners are 9', false],
                    ['Magic sum = 15; corners have 4 lines so 1 and 9 fit in corners', false],
                    ['Magic sum = 15; 1 and 9 can be at the centre', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve the two cryptarithms: (a) K2 + K2 = HMM, and (b) YY + Z = ZOO.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: For (a): 2 + 2 = 4 in units place ⇒ M = 4. Then HMM = H44.\nStep 2: Since K2 + K2 = 144 (2-digit + 2-digit < 200 ⇒ H = 1), 2 × K2 = 144 ⇒ K2 = 72 ⇒ K = 7.\nStep 3: For (b): YY + Z = ZOO. Adding a 1-digit Z to a 2-digit YY gives a 3-digit number, so Z = 1, YY = 99, and ZOO = 100 (Y = 9, Z = 1, O = 0).\nAnswer: (a) K = 7, H = 1, M = 4 (72 + 72 = 144); (b) Y = 9, Z = 1, O = 0 (99 + 1 = 100).",
                'options' => [
                    ['(a) K = 7, H = 1, M = 4 (72 + 72 = 144); (b) Y = 9, Z = 1, O = 0 (99 + 1 = 100)', true],
                    ['(a) K = 6, H = 1, M = 4; (b) Y = 9, Z = 2, O = 0', false],
                    ['(a) K = 7, H = 2, M = 4; (b) Y = 8, Z = 1, O = 0', false],
                    ['(a) K = 8, H = 1, M = 4; (b) Y = 9, Z = 1, O = 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the parity pattern of the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, ..., and use it to determine the parity of the 20th term without computing the 20th term.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Write the parities of the terms: 1(O), 2(E), 3(O), 5(O), 8(E), 13(O), 21(O), 34(E), ...\nStep 2: Notice the cycle of length 3: (Odd, Even, Odd) repeats indefinitely because O+E=O, E+O=O, O+O=E.\nStep 3: Even terms occur at positions 2, 5, 8, 11, 14, 17, 20, ... (positions of the form 3k − 1).\nStep 4: Since 20 = 3(7) − 1, the 20th term is Even.\nAnswer: Repeating cycle (Odd, Even, Odd); 20th term is Even.",
                'options' => [
                    ['Repeating cycle (Odd, Even, Odd); 20th term is Even', true],
                    ['Repeating cycle (Odd, Even); 20th term is Even', false],
                    ['Repeating cycle (Odd, Even, Odd); 20th term is Odd', false],
                    ['All terms after 2 are Odd', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Poetry Rhythms & Virahāṅka): In ancient Sanskrit and Prakrit poetry, a short syllable takes 1 beat and a long syllable takes 2 beats. Using Virahāṅka’s recursive rule (rhythms of n beats = rhythms of (n−1) beats + rhythms of (n−2) beats), find the number of rhythms for 5 beats and 8 beats.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Given n=1 → 1, n=2 → 2, n=3 → 3, n=4 → 5.\nStep 2: For n=5: 5 + 3 = 8 rhythms.\nStep 3: Continuing: n=6 → 13, n=7 → 21, n=8 → 34 rhythms.\nAnswer: 8 rhythms for 5 beats; 34 rhythms for 8 beats.",
                'options' => [
                    ['8 rhythms for 5 beats; 34 rhythms for 8 beats', true],
                    ['5 rhythms for 5 beats; 21 rhythms for 8 beats', false],
                    ['8 rhythms for 5 beats; 55 rhythms for 8 beats', false],
                    ['10 rhythms for 5 beats; 34 rhythms for 8 beats', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (2 × 3 Parity Grid): In a 2 × 3 grid, Row 1 sum parity is odd (o), Row 2 sum parity is even (e), and Column sum parities are e, e, o. How can you place 3 odd (o) and 3 even (e) numbers to satisfy all row and column parities?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Row 1 must sum to odd (needs 1 or 3 odds); Row 2 must sum to even (needs 0 or 2 odds).\nStep 2: Place (o, e, e) in Row 1 (sum = o) and (o, e, o) in Row 2 (sum = e).\nStep 3: Check columns: Col 1 = o+o = e; Col 2 = e+e = e; Col 3 = e+o = o. Total: 3 odds and 3 evens.\nAnswer: Row 1: (o, e, e); Row 2: (o, e, o).",
                'options' => [
                    ['Row 1: (o, e, e); Row 2: (o, e, o)', true],
                    ['Row 1: (o, o, e); Row 2: (e, e, o)', false],
                    ['Row 1: (e, e, e); Row 2: (o, o, o)', false],
                    ['Row 1: (o, e, o); Row 2: (o, e, e)', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (3 × 3 Magic Square with Sum 0): Construct a 3 × 3 magic square whose magic sum is 0 (using non-zero integers, including negative numbers) from the standard 1–9 magic square [8, 1, 6 / 3, 5, 7 / 4, 9, 2].',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Subtract 5 from every cell of [8, 1, 6 / 3, 5, 7 / 4, 9, 2] so that the centre becomes 0.\nStep 2: Top row: 3, −4, 1; Middle row: −2, 0, 2; Bottom row: −1, 4, −3.\nStep 3: Check sums: every row, column, and diagonal sums to 0.\nAnswer: [3, −4, 1 / −2, 0, 2 / −1, 4, −3].",
                'options' => [
                    ['[3, −4, 1 / −2, 0, 2 / −1, 4, −3]', true],
                    ['[3, −4, 1 / −2, 5, 2 / −1, 4, −3]', false],
                    ['[4, −3, −1 / −2, 0, 2 / 1, −4, 3]', false],
                    ['[8, −8, 0 / 3, 0, −3 / 4, −4, 0]', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Number Play, Board Set-1', $questionsData);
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
