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

class Class8MathsChapter6NumberPlayBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 6: Number Play.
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
                'name' => '[Board S2] Under the height-counting rule, if a person is the tallest in the group, what number do they ALWAYS call out?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Nobody in the group is taller than the tallest person.\nStep 2: Therefore, the tallest person always calls out 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['7', false],
                    ['Depends on position', false],
                ],
            ],
            [
                'name' => '[Board S2] What do we call the property of a number being either even or odd?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The word 'parity' denotes the property of being even or odd.\nAnswer: Parity.",
                'options' => [
                    ['Parity', true],
                    ['Factor', false],
                    ['Cryptarithm', false],
                    ['Magic sum', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the parity of the sum of an even number of odd numbers (e.g., 8 odd numbers)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Every pair of odd numbers sums to an even number.\nStep 2: An even count of odd numbers forms exact pairs, so the total sum is Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Always 0', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the parity of (odd − odd)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Subtracting one odd number from another odd number gives an even number (e.g., 9 − 3 = 6).\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Always 1', false],
                    ['Prime', false],
                ],
            ],
            [
                'name' => '[Board S2] Which algebraic expression gives the nth odd counting number (1, 3, 5, 7, ...)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The nth even number is 2n.\nStep 2: Each odd number is 1 less than the corresponding even number, so the nth odd number is 2n − 1.\nAnswer: 2n − 1.",
                'options' => [
                    ['2n − 1', true],
                    ['2n', false],
                    ['n + 1', false],
                    ['2n + 2', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the 100th even counting number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Using 2n with n = 100: 2 × 100 = 200.\nAnswer: 200.",
                'options' => [
                    ['200', true],
                    ['199', false],
                    ['100', false],
                    ['202', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the parity of 3n + 4 when n = 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute n = 8: 3(8) + 4 = 24 + 4 = 28.\nStep 2: 28 is Even.\nAnswer: Even (28).",
                'options' => [
                    ['Even (28)', true],
                    ['Odd (27)', false],
                    ['Odd (25)', false],
                    ['Even (24)', false],
                ],
            ],
            [
                'name' => '[Board S2] How many ways are there to fill a 3 × 3 grid using the numbers 1 to 9 without repetition?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: There are 9! = 3,62,880 ways to arrange the numbers 1 to 9 in a 3 × 3 grid.\nAnswer: 3,62,880.",
                'options' => [
                    ['3,62,880', true],
                    ['45', false],
                    ['81', false],
                    ['720', false],
                ],
            ],
            [
                'name' => '[Board S2] Ignoring rotations and reflections, how many unique 3 × 3 magic squares can be formed using the numbers 1 to 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Ignoring rotations and reflections, there is exactly 1 unique 3 × 3 magic square using 1 to 9.\nAnswer: 1.",
                'options' => [
                    ['1', true],
                    ['8', false],
                    ['4', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the oldest recorded 3 × 3 magic square, dating back over 2000 years to ancient China?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The Lo Shu Square is the oldest recorded magic square, dating back over 2000 years to ancient China.\nAnswer: Lo Shu Square.",
                'options' => [
                    ['Lo Shu Square', true],
                    ['Chautīsā Yantra', false],
                    ['Kubera Yantra', false],
                    ['Navagraha Yantra', false],
                ],
            ],
            [
                'name' => '[Board S2] If every number in a 3 × 3 magic square with magic sum 15 is doubled, what is the new magic sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Doubling every term multiplies every row, column, and diagonal sum by 2.\nStep 2: New magic sum = 2 × 15 = 30.\nAnswer: 30.",
                'options' => [
                    ['30', true],
                    ['17', false],
                    ['45', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S2] In the generalised 3 × 3 magic square with centre number m, what is the magic sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adding the 3 terms of any row, column, or diagonal (e.g., (m − 2) + m + (m + 2)) gives 3m.\nAnswer: 3m.",
                'options' => [
                    ['3m', true],
                    ['m + 15', false],
                    ['9m', false],
                    ['2m + 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Around 700 CE, which Prakrit scholar gave the systematic method and poem for the sequence 1, 2, 3, 5, 8, 13, 21, 34, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Virahāṅka gave the rule in a Prakrit poem around 700 CE, about 500 years before Fibonacci (1202 CE).\nAnswer: Virahāṅka.",
                'options' => [
                    ['Virahāṅka', true],
                    ['Fibonacci', false],
                    ['Euclid', false],
                    ['Pythagoras', false],
                ],
            ],
            [
                'name' => '[Board S2] How many 5-beat rhythms can be formed using short syllables (1 beat) and long syllables (2 beats)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The 5th Virahāṅka number is 8 (sum of 4-beat = 5 and 3-beat = 3).\nAnswer: 8.",
                'options' => [
                    ['8', true],
                    ['5', false],
                    ['13', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] In the cryptarithm C1 + C = 1FF (where C and F are digits), what is the value of C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: C1 + C is at most 91 + 9 = 100.\nStep 2: For the sum to be a 3-digit number 1FF, it must be 100, so F = 0 and C = 9 (91 + 9 = 100).\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['8', false],
                    ['5', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the parity of the sum of an odd number of odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Pairing up all but one leaves 1 leftover odd number.\nStep 2: Even + Odd = Odd.\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['Always 1', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the magic sum of the Kubera Yantra (a 3 × 3 magic square with centre 24)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Magic sum = 3 × centre = 3 × 24 = 72.\nAnswer: 72.",
                'options' => [
                    ['72', true],
                    ['24', false],
                    ['48', false],
                    ['96', false],
                ],
            ],
            [
                'name' => '[Board S2] A news headline states "14,70,369 people got married last year". Why does this number look suspicious?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Marriages occur in pairs of 2 people, so the total number of people married must be an even number.\nStep 2: 14,70,369 is an odd number.\nAnswer: Because it is an odd number, whereas people marry in pairs (even).",
                'options' => [
                    ['Because it is an odd number, whereas people marry in pairs (even)', true],
                    ['Because it is too small', false],
                    ['Because it is a multiple of 3', false],
                    ['Because it ends in 9, which is a prime', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): In a 3 × 3 magic square using 1 to 9, the numbers 1 and 9 cannot be placed in any corner. Reason (R): Each corner belongs to 3 lines (row, column, and diagonal), but 1 (and 9) has only 2 valid pairs from 1–9 that make 15.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 1 and 9 can only be in middle-edge cells, never corners. Thus A is true.\nStep 2: Check Reason (R): 1 + 5 + 9 = 15 and 1 + 6 + 8 = 15 are the only 2 pairs for 1 (and 9 + 5 + 1 = 15, 9 + 2 + 4 = 15 for 9). Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The expression 6j − 4 generates all even numbers as j runs through integers. Reason (R): 6j − 4 only produces even numbers that leave a remainder of 2 when divided by 6 (like 2, 8, 14, ...), missing 4 and 6.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 6j − 4 misses even numbers like 4, 6, 10, 12. Thus A is false.\nStep 2: Check Reason (R): 6j − 4 = 6(j − 1) + 2 only gives even numbers ≡ 2 (mod 6). Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Write the 7-number height sequence for the arrangement on p.128 (Child 1..7 from left: tallest? No: 0, 0, 1, 0, 3, 0, 3). Verify what Child 5 and Child 7 call out.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: From left to right, the children call out: 0, 0, 1, 0, 3, 0, 3.\nStep 2: Child 5 has 3 taller children in front (Children 1, 2, 4), so Child 5 calls 3.\nStep 3: Child 7 has 3 taller children in front (Children 2, 4, 6), so Child 7 calls 3.\nAnswer: 0, 0, 1, 0, 3, 0, 3.",
                'options' => [
                    ['0, 0, 1, 0, 3, 0, 3', true],
                    ['0, 1, 1, 2, 4, 1, 5', false],
                    ['0, 0, 0, 3, 3, 3, 3', false],
                    ['0, 1, 2, 3, 4, 5, 6', false],
                ],
            ],
            [
                'name' => '[Board S2] Give two examples of algebraic expressions that ALWAYS have even parity, and two that ALWAYS have odd parity.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Always even: 100p, 48w − 2 (or 2n, 4n + 6).\nStep 2: Always odd: 2m + 1, 4n − 1 (or 8a + 3, 6n + 5).\nAnswer: Even: 100p, 48w − 2; Odd: 2m + 1, 4n − 1.",
                'options' => [
                    ['Even: 100p, 48w − 2; Odd: 2m + 1, 4n − 1', true],
                    ['Even: 3n + 4, 2n; Odd: 5n + 2, 2n + 1', false],
                    ['Even: 2n + 1, 4n; Odd: 2n, 6n', false],
                    ['Even: n + 4, 2n; Odd: n + 3, 3n', false],
                ],
            ],
            [
                'name' => '[Board S2] Create a 3 × 3 magic square using the numbers 2 to 10 from the 1–9 magic square [8, 1, 6 / 3, 5, 7 / 4, 9, 2].',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Add 1 to every entry of [8, 1, 6 / 3, 5, 7 / 4, 9, 2].\nStep 2: Top row: 9, 2, 7; Middle row: 4, 6, 8; Bottom row: 5, 10, 3 (magic sum = 18).\nAnswer: [9, 2, 7 / 4, 6, 8 / 5, 10, 3].",
                'options' => [
                    ['[9, 2, 7 / 4, 6, 8 / 5, 10, 3]', true],
                    ['[16, 2, 12 / 6, 10, 14 / 8, 18, 4]', false],
                    ['[7, 0, 5 / 2, 4, 6 / 3, 8, 1]', false],
                    ['[9, 3, 7 / 4, 6, 8 / 5, 10, 2]', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the 6-beat rhythm count using Virahāṅka’s method and list the two groups it is built from.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Every 6-beat rhythm starts with either '1+' followed by a 5-beat rhythm (8 ways) or '2+' followed by a 4-beat rhythm (5 ways).\nStep 2: Total 6-beat rhythms = 8 + 5 = 13.\nAnswer: 13 rhythms (8 starting with 1+ and 5 starting with 2+).",
                'options' => [
                    ['13 rhythms (8 starting with 1+ and 5 starting with 2+)', true],
                    ['10 rhythms (5 starting with 1+ and 5 starting with 2+)', false],
                    ['11 rhythms (8 starting with 1+ and 3 starting with 2+)', false],
                    ['21 rhythms (13 starting with 1+ and 8 starting with 2+)', false],
                ],
            ],
            [
                'name' => '[Board S2] Solve the cryptarithm KP + KP = PRR.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Sum of two 2-digit numbers is a 3-digit number PRR, so P = 1.\nStep 2: In units place, P + P = 1 + 1 = 2, so R = 2.\nStep 3: Then PRR = 122, and 2 × K1 = 122 ⇒ K1 = 61 ⇒ K = 6.\nAnswer: K = 6, P = 1, R = 2 (61 + 61 = 122).",
                'options' => [
                    ['K = 6, P = 1, R = 2 (61 + 61 = 122)', true],
                    ['K = 5, P = 1, R = 2 (51 + 51 = 102)', false],
                    ['K = 7, P = 1, R = 4 (71 + 71 = 142)', false],
                    ['K = 6, P = 2, R = 4 (62 + 62 = 124)', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Complete the parity rules: (a) even − even = ___, (b) odd − odd = ___, (c) even − odd = ___. Give one numerical example for each.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) even − even = even (e.g., 10 − 4 = 6).\nStep 2: (b) odd − odd = even (e.g., 9 − 3 = 6).\nStep 3: (c) even − odd = odd (e.g., 10 − 3 = 7).\nAnswer: (a) Even, (b) Even, (c) Odd.",
                'options' => [
                    ['(a) Even, (b) Even, (c) Odd', true],
                    ['(a) Even, (b) Odd, (c) Odd', false],
                    ['(a) Odd, (b) Even, (c) Even', false],
                    ['(a) Even, (b) Even, (c) Even', false],
                ],
            ],
            [
                'name' => '[Board S2] Fill the 3 × 3 grid using numbers 1 to 9 without repetition so that row sums are 24, 15, 6 and column sums are 12, 16, 17, given 4 is in middle-left and 3 is in bottom-right.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Row 3 sums to 6 and ends in 3, so it must be 1, 2, 3 (in order: 1 + 2 + 3 = 6).\nStep 2: Col 1 has 4 and 1 and sums to 12, so top-left is 7.\nStep 3: Row 1 has 7 and sums to 24, so top-middle and top-right are 8 and 9 (col 2 sums to 16 → 8+2+6=16; col 3 sums to 17 → 9+5+3=17).\nAnswer: Row 1: 7, 8, 9; Row 2: 4, 6, 5; Row 3: 1, 2, 3.",
                'options' => [
                    ['Row 1: 7, 8, 9; Row 2: 4, 6, 5; Row 3: 1, 2, 3', true],
                    ['Row 1: 9, 8, 7; Row 2: 4, 6, 5; Row 3: 1, 2, 3', false],
                    ['Row 1: 7, 9, 8; Row 2: 4, 5, 6; Row 3: 1, 2, 3', false],
                    ['Row 1: 7, 8, 9; Row 2: 4, 5, 6; Row 3: 2, 1, 3', false],
                ],
            ],
            [
                'name' => '[Board S2] Create a 3 × 3 magic square whose magic sum is 60 using 9 consecutive numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since magic sum = 3m = 60, the centre number m = 60 ÷ 3 = 20.\nStep 2: Substitute m = 20 into [m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3].\nStep 3: Top row: 23, 16, 21; Middle row: 18, 20, 22; Bottom row: 19, 24, 17.\nAnswer: [23, 16, 21 / 18, 20, 22 / 19, 24, 17].",
                'options' => [
                    ['[23, 16, 21 / 18, 20, 22 / 19, 24, 17]', true],
                    ['[28, 21, 26 / 23, 25, 27 / 24, 29, 22]', false],
                    ['[27, 20, 25 / 22, 24, 26 / 23, 28, 21]', false],
                    ['[21, 16, 23 / 22, 20, 18 / 17, 24, 19]', false],
                ],
            ],
            [
                'name' => '[Board S2] Is it possible to make a 3 × 3 magic square using 9 non-consecutive numbers? Show one example and state its magic sum.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Yes! Multiply every cell of the 1–9 magic square [8, 1, 6 / 3, 5, 7 / 4, 9, 2] by 3.\nStep 2: We get [24, 3, 18 / 9, 15, 21 / 12, 27, 6], which uses 9 non-consecutive numbers.\nStep 3: Magic sum = 3 × 15 = 45.\nAnswer: Yes; [24, 3, 18 / 9, 15, 21 / 12, 27, 6] with magic sum 45.",
                'options' => [
                    ['Yes; [24, 3, 18 / 9, 15, 21 / 12, 27, 6] with magic sum 45', true],
                    ['No, magic squares only work for consecutive numbers', false],
                    ['Yes; [24, 3, 18 / 9, 15, 21 / 12, 27, 6] with magic sum 15', false],
                    ['Yes; [16, 2, 12 / 6, 10, 14 / 8, 18, 4] with magic sum 15', false],
                ],
            ],
            [
                'name' => '[Board S2] Solve the cryptarithm B5 + 3D = ED5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: In the units place, 5 + D ends in 5 ⇒ D = 0.\nStep 2: In the tens place, B + 3 = ED (a 2-digit number ending in D = 0), so B + 3 = 10.\nStep 3: Thus B = 7 and E = 1 (check: 75 + 30 = 105).\nAnswer: B = 7, D = 0, E = 1 (75 + 30 = 105).",
                'options' => [
                    ['B = 7, D = 0, E = 1 (75 + 30 = 105)', true],
                    ['B = 8, D = 0, E = 1 (85 + 30 = 115)', false],
                    ['B = 7, D = 5, E = 1 (75 + 35 = 110)', false],
                    ['B = 6, D = 0, E = 1 (65 + 30 = 95)', false],
                ],
            ],
            [
                'name' => '[Board S2] Explain why the expression 6k + 2 (for k = 1, 2, 3, ...) cannot list all even numbers, and write an expression that lists ALL even numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For k = 1, 2, 3, ..., 6k + 2 gives 8, 14, 20, 26, ..., skipping even numbers like 2, 4, 6, 10, 12.\nStep 2: Every even counting number is a multiple of 2, so 2n (for n = 1, 2, 3, ...) lists all even numbers.\nAnswer: 6k + 2 skips numbers like 2, 4, 6, 10, 12; the formula 2n lists all even numbers.",
                'options' => [
                    ['6k + 2 skips numbers like 2, 4, 6, 10, 12; the formula 2n lists all even numbers', true],
                    ['6k + 2 skips odd numbers; the formula 2n − 1 lists all even numbers', false],
                    ['6k + 2 lists all even numbers', false],
                    ['6k + 2 skips 8 and 14; the formula 4n lists all even numbers', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Fill in the blanks with "odd" or "even": (a) Sum of an odd number of even numbers, (b) Sum of an even number of odd numbers, (c) Sum of an even number of even numbers, (d) Sum of an odd number of odd numbers, and (e) Product of two odd numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) Sum of any number of even numbers is Even.\nStep 2: (b) Even count of odd numbers pairs up into Even.\nStep 3: (c) Even count of even numbers is Even.\nStep 4: (d) Odd count of odd numbers leaves 1 unpaired, so Odd.\nStep 5: (e) Product of two odd numbers is Odd.\nAnswer: (a) Even, (b) Even, (c) Even, (d) Odd, (e) Odd.",
                'options' => [
                    ['(a) Even, (b) Even, (c) Even, (d) Odd, (e) Odd', true],
                    ['(a) Odd, (b) Even, (c) Even, (d) Odd, (e) Odd', false],
                    ['(a) Even, (b) Odd, (c) Even, (d) Even, (e) Odd', false],
                    ['(a) Even, (b) Even, (c) Odd, (d) Odd, (e) Even', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the result obtained by: (a) adding 1 to every term in the generalised 3 × 3 magic square [m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3], and (b) doubling every term in the same generalised form. Also state the new magic sums.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) Adding 1 gives [m+4, m−3, m+2 / m−1, m+1, m+3 / m, m+5, m−2], with magic sum 3m + 3.\nStep 2: (b) Doubling gives [2m+6, 2m−8, 2m+2 / 2m−4, 2m, 2m+4 / 2m−2, 2m+8, 2m−6], with magic sum 6m.\nAnswer: (a) Sum = 3m + 3; (b) Sum = 6m.",
                'options' => [
                    ['(a) Sum = 3m + 3; (b) Sum = 6m', true],
                    ['(a) Sum = 3m + 1; (b) Sum = 6m', false],
                    ['(a) Sum = 3m + 3; (b) Sum = 3m × 3', false],
                    ['(a) Sum = m + 3; (b) Sum = 2m', false],
                ],
            ],
            [
                'name' => '[Board S2] List all 8 ways of writing 5 as a sum of 1s and 2s using Virahāṅka’s systematic method (prefixing 1+ to 4-beat rhythms and 2+ to 3-beat rhythms), and explain why this gives 8 ways.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Prefix '1+' to the 5 four-beat rhythms: 1+1+1+1+1, 1+1+1+2, 1+1+2+1, 1+2+1+1, 1+2+2 (5 ways).\nStep 2: Prefix '2+' to the 3 three-beat rhythms: 2+1+1+1, 2+1+2, 2+2+1 (3 ways).\nStep 3: Total = 5 + 3 = 8 ways.\nAnswer: 5 ways starting with 1+ and 3 ways starting with 2+, totalling 8 ways.",
                'options' => [
                    ['5 ways starting with 1+ and 3 ways starting with 2+, totalling 8 ways', true],
                    ['4 ways starting with 1+ and 4 ways starting with 2+, totalling 8 ways', false],
                    ['3 ways starting with 1+ and 5 ways starting with 2+, totalling 8 ways', false],
                    ['5 ways starting with 1+ and 2 ways starting with 2+, totalling 7 ways', false],
                ],
            ],
            [
                'name' => '[Board S2] Examine the Chautīsā Yantra [7, 12, 1, 14 / 2, 13, 8, 11 / 16, 3, 10, 5 / 9, 6, 15, 4]. Verify the sum of Row 1, Column 1, the main diagonal, and the four corner numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Row 1 = 7 + 12 + 1 + 14 = 34.\nStep 2: Column 1 = 7 + 2 + 16 + 9 = 34.\nStep 3: Main diagonal = 7 + 13 + 10 + 4 = 34.\nStep 4: Four corners = 7 + 14 + 9 + 4 = 34.\nAnswer: All four sums equal 34.",
                'options' => [
                    ['All four sums equal 34', true],
                    ['Rows and columns equal 34, but corners equal 36', false],
                    ['All four sums equal 32', false],
                    ['Main diagonal equals 30, others equal 34', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Stick Figure Line Sequences): Under the height rule, explain which of the sequences (a) 0, 0, 0, 0, 0, 0, 0 and (b) 0, 1, 2, 3, 4, 5, 6 corresponds to children standing from tallest to shortest, and which corresponds to shortest to tallest.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: In (a) 0, 0, 0, 0, 0, 0, 0, nobody has any taller child in front of them, so they are standing from tallest to shortest.\nStep 2: In (b) 0, 1, 2, 3, 4, 5, 6, every child in front of each child is taller than them, so they are standing from shortest to tallest? Wait: each child sees ALL children in front as taller, meaning the first is tallest, second is shorter than first, ..., so it is ALSO tallest to shortest? Wait: if they stand tallest to shortest, the 2nd child has 1 taller in front (says 1), 3rd has 2 taller (says 2), ..., 7th has 6 taller (says 6)! And in (a) 0,0,0,0,0,0,0, each child is taller than all in front, so (a) is shortest to tallest!\nAnswer: (a) is shortest to tallest; (b) is tallest to shortest.",
                'options' => [
                    ['(a) is shortest to tallest; (b) is tallest to shortest', true],
                    ['(a) is tallest to shortest; (b) is shortest to tallest', false],
                    ['Both are tallest to shortest', false],
                    ['Both are shortest to tallest', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Daisy Petals & Nature): Three daisies in a garden have 13 petals, 21 petals, and 34 petals. Verify that these belong to the Virahāṅka–Fibonacci sequence, and find the next two petal numbers in the sequence.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 13 + 21 = 34, which confirms they are consecutive Virahāṅka numbers.\nStep 2: Next two terms: 21 + 34 = 55, and 34 + 55 = 89.\nAnswer: Yes; next two terms are 55 and 89.",
                'options' => [
                    ['Yes; next two terms are 55 and 89', true],
                    ['Yes; next two terms are 47 and 68', false],
                    ['No; next two terms are 55 and 89', false],
                    ['Yes; next two terms are 54 and 88', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Impossible 3 × 3 Grid Sums): A puzzle asks you to fill 1 to 9 without repetition in a 3 × 3 grid where Row 1 sums to 5 and Column 3 sums to 26. Why is this puzzle impossible?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: The smallest possible sum of 3 distinct numbers from 1–9 is 1 + 2 + 3 = 6, so a row sum of 5 is impossible.\nStep 2: The largest possible sum of 3 distinct numbers from 1–9 is 7 + 8 + 9 = 24, so a column sum of 26 is impossible.\nAnswer: Minimum 3-cell sum is 6 (> 5) and maximum is 24 (< 26).",
                'options' => [
                    ['Minimum 3-cell sum is 6 (> 5) and maximum is 24 (< 26)', true],
                    ['Because 5 and 26 are odd and even respectively', false],
                    ['Because 5 + 26 = 31 is not 45', false],
                    ['Minimum sum is 3 and maximum sum is 27', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Number Play, Board Set-2', $questionsData);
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
