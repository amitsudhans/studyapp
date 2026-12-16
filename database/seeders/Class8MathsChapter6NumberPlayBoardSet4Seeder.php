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

class Class8MathsChapter6NumberPlayBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 6: Number Play.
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
                'name' => '[Board S4] In a group of 7 children standing from tallest to shortest (left to right), what height-counting sequence do they call out?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The 1st child has 0 taller in front; the 2nd has 1 taller; the 3rd has 2 taller; ...; the 7th has 6 taller.\nStep 2: Sequence = 0, 1, 2, 3, 4, 5, 6.\nAnswer: 0, 1, 2, 3, 4, 5, 6.",
                'options' => [
                    ['0, 1, 2, 3, 4, 5, 6', true],
                    ['0, 0, 0, 0, 0, 0, 0', false],
                    ['6, 5, 4, 3, 2, 1, 0', false],
                    ['0, 1, 0, 1, 0, 1, 0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the parity of the sum of 2 even numbers and 2 odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Even + Even = Even, and Odd + Odd = Even.\nStep 2: Even + Even = Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Zero', false],
                    ['Prime', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the parity of (even − even)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Subtracting an even number from an even number always gives an even number.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Always 0', false],
                    ['Odd if negative', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the parity of the number of small squares in a 135 × 654 grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 135 is odd and 654 is even.\nStep 2: Odd × Even = Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Zero', false],
                    ['Prime', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 3n + 4 when n = 10, and what is its parity?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3(10) + 4 = 34.\nStep 2: 34 is Even.\nAnswer: 34 (Even).",
                'options' => [
                    ['34 (Even)', true],
                    ['34 (Odd)', false],
                    ['37 (Odd)', false],
                    ['30 (Even)', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following expressions ALWAYS has even parity for every integer p?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 100p = 2 × (50p), which is always a multiple of 2 and hence always Even.\nAnswer: 100p.",
                'options' => [
                    ['100p', true],
                    ['3p + 4', false],
                    ['2p + 1', false],
                    ['5p + 2', false],
                ],
            ],
            [
                'name' => '[Board S4] In any 3 × 3 grid filled with numbers 1 to 9 without repetition, what is the smallest possible sum of any row or column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The three smallest numbers are 1, 2, and 3.\nStep 2: Smallest sum = 1 + 2 + 3 = 6.\nAnswer: 6.",
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['3', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S4] In any 3 × 3 grid filled with numbers 1 to 9 without repetition, what is the largest possible sum of any row or column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The three largest numbers are 7, 8, and 9.\nStep 2: Largest sum = 7 + 8 + 9 = 24.\nAnswer: 24.",
                'options' => [
                    ['24', true],
                    ['26', false],
                    ['27', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S4] In a 3 × 3 magic square using numbers 1 to 9, where can the numbers 1 and 9 appear?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 and 9 cannot appear at the centre (which must be 5) or at any corner.\nStep 2: Therefore, they must appear in opposite middle-edge positions.\nAnswer: Middle-edge positions.",
                'options' => [
                    ['Middle-edge positions', true],
                    ['Corner positions', false],
                    ['Centre position', false],
                    ['Any position', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the magic sum of a 3 × 3 magic square whose centre number is 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Magic sum = 3 × centre = 3 × 20 = 60.\nAnswer: 60.",
                'options' => [
                    ['60', true],
                    ['40', false],
                    ['80', false],
                    ['45', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 8th term of the Virahāṅka–Fibonacci sequence 1, 2, 3, 5, 8, 13, 21, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 7th term is 21, 6th term is 13.\nStep 2: 8th term = 13 + 21 = 34.\nAnswer: 34.",
                'options' => [
                    ['34', true],
                    ['55', false],
                    ['29', false],
                    ['31', false],
                ],
            ],
            [
                'name' => '[Board S4] Which Indian scholar (c. 300 BCE) inspired Virahāṅka’s work on poetic meters and rhythms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Virahāṅka was inspired by the earlier work of the legendary Sanskrit scholar Piṅgala (c. 300 BCE).\nAnswer: Piṅgala.",
                'options' => [
                    ['Piṅgala', true],
                    ['Fibonacci', false],
                    ['Euclid', false],
                    ['Newton', false],
                ],
            ],
            [
                'name' => '[Board S4] What are arithmetic puzzles where digits (0–9) are replaced by letters called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Puzzles where digits are replaced by letters are called cryptarithms or alphametics.\nAnswer: Cryptarithms (or alphametics).",
                'options' => [
                    ['Cryptarithms (or alphametics)', true],
                    ['Magic squares', false],
                    ['Parity grids', false],
                    ['Transversals', false],
                ],
            ],
            [
                'name' => '[Board S4] In the cryptarithm K2 + K2 = HMM, what digit does M represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In the units column, 2 + 2 = 4, so M = 4 (72 + 72 = 144).\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['7', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the parity of the sum of 5 even numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adding any number of even numbers always gives an Even number.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Zero', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, ..., what is the parity of the 15th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Parities repeat every 3 terms: O, E, O.\nStep 2: 15 is a multiple of 3 (3rd, 6th, 9th, 12th, 15th), and every 3rd term is Odd.\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S4] If every number in the magic square [8, 1, 6 / 3, 5, 7 / 4, 9, 2] is multiplied by 3, what is the new magic sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Original magic sum = 15.\nStep 2: Multiplying every number by 3 multiplies the magic sum by 3: 3 × 15 = 45.\nAnswer: 45.",
                'options' => [
                    ['45', true],
                    ['18', false],
                    ['24', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S4] In the 3 × 3 magic square [24, 3, 18 / 9, 15, 21 / 12, 27, 6], what is the centre number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The centre cell contains 15 (and magic sum = 3 × 15 = 45).\nAnswer: 15.",
                'options' => [
                    ['15', true],
                    ['5', false],
                    ['21', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): In a 3 × 3 magic square filled with 1 to 9, the centre number must be 5. Reason (R): The sum of all numbers from 1 to 9 is 45, and the magic sum is 15, so the centre must pair with four distinct pairs of the remaining numbers to make 15.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): The centre of any 1–9 magic square is always 5. Thus A is true.\nStep 2: Check Reason (R): Only 5 has 4 pairs from {1..9}\\{5} summing to 10 (1+9, 2+8, 3+7, 4+6) to make 15. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): In a 27 × 13 grid, the number of small squares is even. Reason (R): Both 27 and 13 are odd numbers, and the product of two odd numbers is odd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 27 × 13 = 351, which is odd, NOT even. Thus A is false.\nStep 2: Check Reason (R): Odd × Odd = Odd is true. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Write two expressions that ALWAYS have odd parity (like 2m + 1) and two expressions that can have EITHER odd or even parity (like 3n + 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Always odd: 2m + 1, 8a + 3 (or 4n + 3, 6n + 5).\nStep 2: Either odd or even: 3n + 4, 5n + 2 (or n + 4).\nAnswer: Always odd: 2m + 1, 8a + 3; Either: 3n + 4, 5n + 2.",
                'options' => [
                    ['Always odd: 2m + 1, 8a + 3; Either: 3n + 4, 5n + 2', true],
                    ['Always odd: 3n + 4, 2n; Either: 2m + 1, 4m', false],
                    ['Always odd: 100p, 48w − 2; Either: 2m + 1, 3n', false],
                    ['Always odd: 2m, 4m; Either: 2m + 1, 4m + 1', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the 120th even number and the 120th odd number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 120th even number = 2 × 120 = 240.\nStep 2: 120th odd number = 240 − 1 = 239.\nAnswer: 240 and 239.",
                'options' => [
                    ['240 and 239', true],
                    ['240 and 241', false],
                    ['238 and 239', false],
                    ['120 and 239', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the magic sum of a 3 × 3 magic square with centre 12, and what happens to the magic sum if we add 5 to every cell?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Initial magic sum = 3 × 12 = 36.\nStep 2: Adding 5 to every cell increases each row sum by 3 × 5 = 15, so new magic sum = 36 + 15 = 51.\nAnswer: 36; new magic sum = 51.",
                'options' => [
                    ['36; new magic sum = 51', true],
                    ['36; new magic sum = 41', false],
                    ['24; new magic sum = 39', false],
                    ['36; new magic sum = 180', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the next 2 numbers and previous 2 numbers in the Virahāṅka sequence around 144 and 233.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Next two: 144 + 233 = 377, and 233 + 377 = 610.\nStep 2: Previous two: 233 − 144 = 89, and 144 − 89 = 55.\nAnswer: Next: 377, 610; Previous: 89, 55.",
                'options' => [
                    ['Next: 377, 610; Previous: 89, 55', true],
                    ['Next: 377, 600; Previous: 89, 55', false],
                    ['Next: 367, 600; Previous: 99, 45', false],
                    ['Next: 377, 610; Previous: 79, 65', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve the cryptarithm T + T + T = UT and check your solution.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 3 × T ends in T. Trying T = 5 gives 5 + 5 + 5 = 15.\nStep 2: Thus T = 5 and U = 1.\nAnswer: T = 5, U = 1 (5 + 5 + 5 = 15).",
                'options' => [
                    ['T = 5, U = 1 (5 + 5 + 5 = 15)', true],
                    ['T = 4, U = 1 (4 + 4 + 4 = 12)', false],
                    ['T = 5, U = 2 (5 + 5 + 5 = 25)', false],
                    ['T = 0, U = 0 (0 + 0 + 0 = 00)', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A group of 7 stick figures produces the height-counting sequence 0, 1, 1, 2, 4, 1, 5. Explain what the 5th person’s "4" and the 7th person’s "5" mean.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: The 5th person’s '4' means all 4 people standing in front of them are taller than them.\nStep 2: The 7th person’s '5' means out of the 6 people standing in front of them, exactly 5 are taller than them (and 1 is shorter).\nAnswer: 5th person has 4 taller people in front; 7th person has 5 taller people in front.",
                'options' => [
                    ['5th person has 4 taller people in front; 7th person has 5 taller people in front', true],
                    ['5th person is 4 cm tall; 7th person is 5 cm tall', false],
                    ['5th person has 4 shorter people in front; 7th person has 5 shorter people in front', false],
                    ['5th person is the tallest; 7th person is the shortest', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blanks with "odd" or "even": (a) odd − even = ___, (b) even − odd = ___, (c) sum of 8 odd numbers = ___, and (d) sum of 7 odd numbers = ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) odd − even = Odd.\nStep 2: (b) even − odd = Odd.\nStep 3: (c) 8 (even count) odd numbers sum to Even; (d) 7 (odd count) odd numbers sum to Odd.\nAnswer: (a) Odd, (b) Odd, (c) Even, (d) Odd.",
                'options' => [
                    ['(a) Odd, (b) Odd, (c) Even, (d) Odd', true],
                    ['(a) Even, (b) Odd, (c) Even, (d) Odd', false],
                    ['(a) Odd, (b) Odd, (c) Odd, (d) Even', false],
                    ['(a) Even, (b) Even, (c) Even, (d) Odd', false],
                ],
            ],
            [
                'name' => '[Board S4] Using the 1–9 magic square [8, 1, 6 / 3, 5, 7 / 4, 9, 2], form: (a) a magic square by doubling every number, and (b) a magic square by adding 8 to every number (using 9–17). State both magic sums.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) Doubling gives [16, 2, 12 / 6, 10, 14 / 8, 18, 4], magic sum = 30.\nStep 2: (b) Adding 8 gives [16, 9, 14 / 11, 13, 15 / 12, 17, 10], magic sum = 15 + 3(8) = 39.\nAnswer: (a) Magic sum = 30; (b) Magic sum = 39.",
                'options' => [
                    ['(a) Magic sum = 30; (b) Magic sum = 39', true],
                    ['(a) Magic sum = 30; (b) Magic sum = 23', false],
                    ['(a) Magic sum = 17; (b) Magic sum = 39', false],
                    ['(a) Magic sum = 45; (b) Magic sum = 39', false],
                ],
            ],
            [
                'name' => '[Board S4] How many ways can Angaan climb a 7-step staircase taking 1 or 2 steps at a time? Write the Virahāṅka sequence up to the 7th term to show this.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Virahāṅka sequence: 1 (1 step), 2 (2 steps), 3 (3 steps), 5 (4 steps), 8 (5 steps), 13 (6 steps), 21 (7 steps).\nStep 2: For 7 steps, there are 13 + 8 = 21 ways.\nAnswer: 21 ways.",
                'options' => [
                    ['21 ways', true],
                    ['13 ways', false],
                    ['34 ways', false],
                    ['14 ways', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve the cryptarithm UT + TA = TAT and explain how you determined T and A first.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Two 2-digit numbers sum to a 3-digit number TAT, so the hundreds digit T must be 1.\nStep 2: In the units place, T + A = T (no carry to tens possible since A ≤ 9 and 1 + A ≤ 10), so A = 0.\nStep 3: In the tens place, U + 1 = 10 ⇒ U = 9 (91 + 10 = 101).\nAnswer: U = 9, T = 1, A = 0.",
                'options' => [
                    ['U = 9, T = 1, A = 0', true],
                    ['U = 9, T = 2, A = 0', false],
                    ['U = 8, T = 1, A = 1', false],
                    ['U = 9, T = 1, A = 5', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Kubera Yantra [27, 20, 25 / 22, 24, 26 / 23, 28, 21], verify the row sums, column sums, and diagonal sums.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Rows: 27+20+25 = 72; 22+24+26 = 72; 23+28+21 = 72.\nStep 2: Columns: 27+22+23 = 72; 20+24+28 = 72; 25+26+21 = 72.\nStep 3: Diagonals: 27+24+21 = 72; 25+24+23 = 72.\nAnswer: Every row, column, and diagonal sums to 72.",
                'options' => [
                    ['Every row, column, and diagonal sums to 72', true],
                    ['Rows sum to 72, but diagonals sum to 70', false],
                    ['Every row, column, and diagonal sums to 75', false],
                    ['Every row, column, and diagonal sums to 60', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Using the generalised 3 × 3 magic square with centre m ([m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3]): (a) find the magic square when m = 15, (b) find its magic sum, and (c) verify all 3 rows and 2 diagonals.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Substitute m = 15: Top row: 18, 11, 16; Middle row: 13, 15, 17; Bottom row: 14, 19, 12.\nStep 2: Magic sum = 3 × 15 = 45.\nStep 3: Check rows: 18+11+16=45, 13+15+17=45, 14+19+12=45.\nStep 4: Check diagonals: 18+15+12=45, 16+15+14=45.\nAnswer: [18, 11, 16 / 13, 15, 17 / 14, 19, 12]; magic sum = 45.",
                'options' => [
                    ['[18, 11, 16 / 13, 15, 17 / 14, 19, 12]; magic sum = 45', true],
                    ['[18, 11, 16 / 13, 15, 17 / 14, 19, 12]; magic sum = 30', false],
                    ['[17, 11, 17 / 13, 15, 17 / 14, 19, 12]; magic sum = 45', false],
                    ['[19, 11, 15 / 13, 15, 17 / 14, 19, 12]; magic sum = 45', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill the 3 × 3 grid with numbers 1 to 9 without repetition so that row sums are 16, 9, 20 and column sums are 13, 17, 15 (given 4 is top-left and 1 is centre). Verify all 6 circle sums and their total.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Row 1: 4 + 7 + 5 = 16; Row 2: 6 + 1 + 2 = 9; Row 3: 3 + 9 + 8 = 20.\nStep 2: Check columns: Col 1 = 4+6+3 = 13; Col 2 = 7+1+9 = 17; Col 3 = 5+2+8 = 15.\nStep 3: Total of 3 row sums = 16+9+20 = 45; total of 3 column sums = 13+17+15 = 45; grand total = 90.\nAnswer: [4, 7, 5 / 6, 1, 2 / 3, 9, 8]; grand total = 90.",
                'options' => [
                    ['[4, 7, 5 / 6, 1, 2 / 3, 9, 8]; grand total = 90', true],
                    ['[4, 5, 7 / 6, 1, 2 / 3, 9, 8]; grand total = 90', false],
                    ['[4, 7, 5 / 2, 1, 6 / 3, 9, 8]; grand total = 90', false],
                    ['[4, 7, 5 / 6, 1, 2 / 8, 9, 3]; grand total = 45', false],
                ],
            ],
            [
                'name' => '[Board S4] Describe how Virahāṅka–Fibonacci numbers arise in poetry (short and long syllables), and compute the number of rhythms for n = 1, 2, 3, 4, 5, 6, 7, and 8 beats.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: A short syllable lasts 1 beat and a long syllable lasts 2 beats.\nStep 2: Every n-beat rhythm begins with either 1+ (leaving n−1 beats) or 2+ (leaving n−2 beats), so ways(n) = ways(n−1) + ways(n−2).\nStep 3: Values for n = 1 to 8: 1, 2, 3, 5, 8, 13, 21, 34.\nAnswer: 1, 2, 3, 5, 8, 13, 21, 34.",
                'options' => [
                    ['1, 2, 3, 5, 8, 13, 21, 34', true],
                    ['1, 2, 4, 8, 16, 32, 64, 128', false],
                    ['1, 1, 2, 3, 5, 8, 13, 21', false],
                    ['1, 3, 5, 7, 9, 11, 13, 15', false],
                ],
            ],
            [
                'name' => '[Board S4] Solve the cryptarithms: (a) YY + Z = ZOO, and (b) C1 + C = 1FF, and explain why the hundreds digit of the sum in both must be 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Adding a 1-digit number to a 2-digit number (at most 99 + 9 = 108) can only reach the 100s, so the hundreds digit must be 1.\nStep 2: In (a), Z = 1, YY = 99, ZOO = 100 (Y = 9, Z = 1, O = 0).\nStep 3: In (b), 1FF ≤ 91 + 9 = 100, so 1FF = 100 (F = 0, C = 9).\nAnswer: (a) 99 + 1 = 100; (b) 91 + 9 = 100; hundreds digit must be 1 because max sum ≤ 108.",
                'options' => [
                    ['(a) 99 + 1 = 100; (b) 91 + 9 = 100; hundreds digit must be 1 because max sum ≤ 108', true],
                    ['(a) 99 + 1 = 100; (b) 81 + 8 = 89; hundreds digit is 1', false],
                    ['(a) 88 + 2 = 90; (b) 91 + 9 = 100; hundreds digit is 2', false],
                    ['(a) 99 + 1 = 100; (b) 91 + 9 = 100; hundreds digit can be 2', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Chautīsā Yantra Patterns): In the 4 × 4 Chautīsā Yantra [7, 12, 1, 14 / 2, 13, 8, 11 / 16, 3, 10, 5 / 9, 6, 15, 4], every row, column, and diagonal sums to 34. Check whether the 2 × 2 top-left sub-square and the 2 × 2 centre sub-square also sum to 34.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Top-left 2 × 2 sub-square = 7 + 12 + 2 + 13 = 34.\nStep 2: Centre 2 × 2 sub-square = 13 + 8 + 3 + 10 = 34.\nStep 3: Both 2 × 2 sub-squares sum to 34!\nAnswer: Yes, both sum to 34.",
                'options' => [
                    ['Yes, both sum to 34', true],
                    ['Only the top-left 2 × 2 sums to 34', false],
                    ['Only the centre 2 × 2 sums to 34', false],
                    ['Neither sums to 34', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Piggy Bank Parity Check): A child has an odd number of ₹1 coins, an odd number of ₹5 coins, and an even number of ₹10 coins. Could their total be ₹150 or ₹155? Which one is possible by parity?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Value of ₹1 coins = odd × 1 = odd.\nStep 2: Value of ₹5 coins = odd × 5 = odd.\nStep 3: Value of ₹10 coins = even × 10 = even.\nStep 4: Total = odd + odd + even = even. Between ₹150 and ₹155, only ₹150 is even.\nAnswer: ₹150 (even) is possible; ₹155 (odd) is impossible.",
                'options' => [
                    ['₹150 (even) is possible; ₹155 (odd) is impossible', true],
                    ['₹155 (odd) is possible; ₹150 (even) is impossible', false],
                    ['Both ₹150 and ₹155 are possible', false],
                    ['Neither ₹150 nor ₹155 is possible', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Virahāṅka Parity & 100th Term): Using the 3-term repeating parity cycle (Odd, Even, Odd) of the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, ..., find the parity of the 30th term and the 32nd term.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Positions that are multiples of 3 (3, 6, 9, ..., 30) are Odd.\nStep 2: Positions of the form 3k + 2 (2, 5, 8, ..., 32) are Even.\nAnswer: 30th term is Odd; 32nd term is Even.",
                'options' => [
                    ['30th term is Odd; 32nd term is Even', true],
                    ['30th term is Even; 32nd term is Odd', false],
                    ['Both 30th and 32nd terms are Even', false],
                    ['Both 30th and 32nd terms are Odd', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Number Play, Board Set-4', $questionsData);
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
