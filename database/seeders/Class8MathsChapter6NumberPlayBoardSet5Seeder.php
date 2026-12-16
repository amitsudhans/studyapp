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

class Class8MathsChapter6NumberPlayBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 6: Number Play.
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
                'name' => '[Board S5] Under the height-counting rule, if 7 children stand from shortest to tallest (left to right), what sequence do they call out?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Every child is taller than all children in front of them.\nStep 2: Thus every child sees 0 taller children in front, giving 0, 0, 0, 0, 0, 0, 0.\nAnswer: 0, 0, 0, 0, 0, 0, 0.",
                'options' => [
                    ['0, 0, 0, 0, 0, 0, 0', true],
                    ['0, 1, 2, 3, 4, 5, 6', false],
                    ['1, 1, 1, 1, 1, 1, 1', false],
                    ['0, 1, 0, 1, 0, 1, 0', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the largest possible number someone can call out in a group of 10 people under the height-counting rule?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The last person has 9 people in front of them.\nStep 2: If all 9 in front are taller, they call out 9.\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['10', false],
                    ['8', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the parity of (even + odd)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adding an even number and an odd number always yields an Odd number.\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['Depends on which is larger', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the parity of (odd + odd)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adding two odd numbers always gives an Even number.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Always 2', false],
                    ['Prime', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following grids has an ODD number of small squares?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A grid m × n has an odd number of squares only when BOTH m and n are odd.\nStep 2: In 27 × 13, both 27 and 13 are odd.\nAnswer: 27 × 13.",
                'options' => [
                    ['27 × 13', true],
                    ['42 × 78', false],
                    ['135 × 654', false],
                    ['3 × 4', false],
                ],
            ],
            [
                'name' => '[Board S5] Which expression gives the nth term of the sequence 2, 4, 6, 8, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiples of 2 are given by 2n.\nAnswer: 2n.",
                'options' => [
                    ['2n', true],
                    ['2n − 1', false],
                    ['n + 2', false],
                    ['6n + 2', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the 200th even counting number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2 × 200 = 400.\nAnswer: 400.",
                'options' => [
                    ['400', true],
                    ['399', false],
                    ['200', false],
                    ['402', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the magic sum of the Lo Shu Square [2, 7, 6 / 9, 5, 1 / 4, 3, 8]?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2 + 7 + 6 = 15 (every row, column, and diagonal sums to 15).\nAnswer: 15.",
                'options' => [
                    ['15', true],
                    ['18', false],
                    ['45', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] In the generalised 3 × 3 magic square with centre m, what are the numbers immediately to the left and right of m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In [m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3], left of m is m − 2 and right of m is m + 2.\nAnswer: m − 2 and m + 2.",
                'options' => [
                    ['m − 2 and m + 2', true],
                    ['m − 1 and m + 1', false],
                    ['m − 4 and m + 4', false],
                    ['m − 3 and m + 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is the magic sum of a 3 × 3 magic square made using consecutive numbers 2 to 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Centre of 2 to 10 is 6.\nStep 2: Magic sum = 3 × 6 = 18.\nAnswer: 18.",
                'options' => [
                    ['18', true],
                    ['15', false],
                    ['21', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S5] Which Indian scholars wrote about the Virahāṅka numbers after Virahāṅka (c. 700 CE) and before Fibonacci (1202 CE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Gopala (c. 1135 CE) and Hemachandra (c. 1150 CE) wrote about these numbers before Fibonacci (1202 CE).\nAnswer: Gopala and Hemachandra.",
                'options' => [
                    ['Gopala and Hemachandra', true],
                    ['Euclid and Pythagoras', false],
                    ['Napier and Clavius', false],
                    ['Viète and Euler', false],
                ],
            ],
            [
                'name' => '[Board S5] How many ways can Angaan climb a 5-step staircase taking 1 or 2 steps at a time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The 5th Virahāṅka number is 8.\nAnswer: 8.",
                'options' => [
                    ['8', true],
                    ['5', false],
                    ['13', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S5] In the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, 55, 89, 144, ..., which number comes right before 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: If we extend backwards using a = next − current: 2 − 1 = 1 (often 1, 1, 2, 3, 5, ...), and before that 1 − 1 = 0.\nStep 2: Here 2 − 1 = 1.\nAnswer: 1.",
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['−1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] In the cryptarithm B5 + 3D = ED5, what is the value of E?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 75 + 30 = 105, so E = 1, B = 7, D = 0.\nAnswer: 1.",
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['7', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] In the cryptarithm KP + KP = PRR, what is the value of K?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 61 + 61 = 122, so K = 6, P = 1, R = 2.\nAnswer: 6.",
                'options' => [
                    ['6', true],
                    ['1', false],
                    ['2', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S5] A light bulb is initially OFF. If it is toggled 100 times, what is its final state?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 100 is an even number.\nStep 2: An even number of toggles returns the bulb to its starting state (OFF).\nAnswer: OFF.",
                'options' => [
                    ['OFF', true],
                    ['ON', false],
                    ['Cannot be determined', false],
                    ['Dim', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the parity of the sum of 9 odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 9 is an odd count.\nStep 2: The sum of an odd number of odd numbers is always Odd.\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the parity of 48w − 2 for any integer w?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 48w is even (multiple of 2) and 2 is even.\nStep 2: Even − Even = Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Sometimes odd', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The 3 × 3 magic square [24, 3, 18 / 9, 15, 21 / 12, 27, 6] uses non-consecutive numbers and has magic sum 45. Reason (R): Multiplying every cell of a magic square by a constant k yields another magic square whose magic sum is k times the original magic sum.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Each row, column, and diagonal sums to 45 (e.g., 24+3+18=45) using multiples of 3. Thus A is true.\nStep 2: Check Reason (R): Multiplying the 1–9 magic square (sum 15) by 3 gives this square (sum 45). Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In the Virahāṅka sequence, the 20th term is odd. Reason (R): The parities of the Virahāṅka sequence repeat in a cycle of 3: Odd, Even, Odd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): In the cycle O, E, O, the 20th term (20 = 3×6 + 2) corresponds to the 2nd position in the cycle, which is Even. Thus A is false.\nStep 2: Check Reason (R): The cycle Odd, Even, Odd repeats every 3 terms. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] What is the parity of: (a) 27 × 13, and (b) 135 × 654? Justify without calculating the products.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 27 and 13 are both odd, so odd × odd = Odd.\nStep 2: (b) 654 is even, so odd × even = Even.\nAnswer: (a) Odd, (b) Even.",
                'options' => [
                    ['(a) Odd, (b) Even', true],
                    ['(a) Even, (b) Odd', false],
                    ['Both are Odd', false],
                    ['Both are Even', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the 150th even number and the 150th odd number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 150th even number = 2 × 150 = 300.\nStep 2: 150th odd number = 300 − 1 = 299.\nAnswer: 300 and 299.",
                'options' => [
                    ['300 and 299', true],
                    ['300 and 301', false],
                    ['298 and 299', false],
                    ['150 and 299', false],
                ],
            ],
            [
                'name' => '[Board S5] If a 3 × 3 magic square has magic sum 45, what is its centre number, and what is the new magic sum if every entry is divided by 3?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Centre number m = 45 ÷ 3 = 15.\nStep 2: Dividing every entry by 3 divides the magic sum by 3: 45 ÷ 3 = 15.\nAnswer: Centre = 15; new magic sum = 15.",
                'options' => [
                    ['Centre = 15; new magic sum = 15', true],
                    ['Centre = 15; new magic sum = 5', false],
                    ['Centre = 5; new magic sum = 15', false],
                    ['Centre = 15; new magic sum = 42', false],
                ],
            ],
            [
                'name' => '[Board S5] Write the 8th, 9th, 10th, and 11th terms of the Virahāṅka sequence given the 6th and 7th terms are 13 and 21.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 8th = 13 + 21 = 34.\nStep 2: 9th = 21 + 34 = 55.\nStep 3: 10th = 34 + 55 = 89.\nStep 4: 11th = 55 + 89 = 144.\nAnswer: 34, 55, 89, 144.",
                'options' => [
                    ['34, 55, 89, 144', true],
                    ['34, 55, 88, 143', false],
                    ['32, 53, 85, 138', false],
                    ['34, 54, 88, 142', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve the cryptarithm C1 + C = 1FF and check the addition.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: C1 + C = 1FF implies 1FF = 100 (since max is 91 + 9 = 100).\nStep 2: F = 0 and C = 9 (91 + 9 = 100).\nAnswer: C = 9, F = 0 (91 + 9 = 100).",
                'options' => [
                    ['C = 9, F = 0 (91 + 9 = 100)', true],
                    ['C = 8, F = 0 (81 + 8 = 89)', false],
                    ['C = 9, F = 1 (91 + 9 = 111)', false],
                    ['C = 7, F = 0 (71 + 7 = 78)', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Check whether each statement is Always True, Only Sometimes True, or Never True for the height-counting rule: (a) The first person’s number is 0; (b) If a person is not first or last, they cannot say 0; (c) If a person is the tallest, their number is 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) Nobody is in front of the first person → Always True.\nStep 2: (b) A person in the middle can say 0 if everyone in front is shorter → Only Sometimes True.\nStep 3: (c) Nobody is taller than the tallest person → Always True.\nAnswer: (a) Always True, (b) Only Sometimes True, (c) Always True.",
                'options' => [
                    ['(a) Always True, (b) Only Sometimes True, (c) Always True', true],
                    ['(a) Always True, (b) Never True, (c) Always True', false],
                    ['(a) Only Sometimes True, (b) Only Sometimes True, (c) Always True', false],
                    ['(a) Always True, (b) Always True, (c) Only Sometimes True', false],
                ],
            ],
            [
                'name' => '[Board S5] A 3 × 3 grid is filled with numbers 1 to 9 without repetition. Explain why the sum of all numbers in the 6 outer circles (3 row sums + 3 column sums) is always 90.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Sum of numbers 1 to 9 = 1 + 2 + ... + 9 = 45.\nStep 2: The 3 row sums add up to 45, and the 3 column sums also add up to 45.\nStep 3: Total of all 6 circles = 45 + 45 = 90.\nAnswer: 3 row sums = 45 and 3 column sums = 45, so total = 90.",
                'options' => [
                    ['3 row sums = 45 and 3 column sums = 45, so total = 90', true],
                    ['Each circle equals 15, and 15 × 6 = 90', false],
                    ['3 row sums = 30 and 3 column sums = 60, so total = 90', false],
                    ['Because 9 × 10 = 90', false],
                ],
            ],
            [
                'name' => '[Board S5] Construct a 3 × 3 magic square whose centre number is 10, and find its magic sum.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Substitute m = 10 into [m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3].\nStep 2: [13, 6, 11 / 8, 10, 12 / 9, 14, 7].\nStep 3: Magic sum = 3 × 10 = 30.\nAnswer: [13, 6, 11 / 8, 10, 12 / 9, 14, 7]; magic sum = 30.",
                'options' => [
                    ['[13, 6, 11 / 8, 10, 12 / 9, 14, 7]; magic sum = 30', true],
                    ['[13, 6, 11 / 8, 10, 12 / 9, 14, 7]; magic sum = 15', false],
                    ['[14, 6, 10 / 8, 10, 12 / 9, 14, 7]; magic sum = 30', false],
                    ['[12, 6, 12 / 8, 10, 12 / 9, 14, 7]; magic sum = 30', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare the parity of 3n + 4 for n = 5 and n = 12, and find the 40th odd number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: At n = 5: 3(5) + 4 = 19 (Odd).\nStep 2: At n = 12: 3(12) + 4 = 40 (Even).\nStep 3: 40th odd number = 2(40) − 1 = 79.\nAnswer: 19 (Odd), 40 (Even), and 79.",
                'options' => [
                    ['19 (Odd), 40 (Even), and 79', true],
                    ['19 (Odd), 40 (Even), and 81', false],
                    ['15 (Odd), 36 (Even), and 79', false],
                    ['19 (Even), 40 (Odd), and 79', false],
                ],
            ],
            [
                'name' => '[Board S5] Explain why the number of ways to climb an 8-step staircase (taking 1 or 2 steps at a time) equals the 8th Virahāṅka number (34).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Each path to step 8 starts with either a 1-step (leaving 7 steps) or a 2-step (leaving 6 steps).\nStep 2: This gives the exact Virahāṅka recurrence: ways(n) = ways(n−1) + ways(n−2).\nStep 3: With ways(1)=1, ways(2)=2, ..., ways(8) = 34.\nAnswer: ways(n) = ways(n−1) + ways(n−2) gives 34 ways for 8 steps.",
                'options' => [
                    ['ways(n) = ways(n−1) + ways(n−2) gives 34 ways for 8 steps', true],
                    ['ways(n) = 2 × n gives 16 ways', false],
                    ['ways(n) = n^2 gives 64 ways', false],
                    ['ways(n) = ways(n−1) + 2 gives 15 ways', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve the cryptarithm UT + TA = TAT, and find the value of TA + UT.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: U = 9, T = 1, A = 0, so UT = 91 and TA = 10.\nStep 2: TA + UT = 10 + 91 = 101 (TAT).\nAnswer: U = 9, T = 1, A = 0; sum = 101.",
                'options' => [
                    ['U = 9, T = 1, A = 0; sum = 101', true],
                    ['U = 8, T = 1, A = 0; sum = 91', false],
                    ['U = 9, T = 1, A = 2; sum = 103', false],
                    ['U = 9, T = 2, A = 0; sum = 112', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Fill the 3 × 3 grid with numbers 1 to 9 without repetition so that row sums are 13, 14, 18 and column sums are 24, 9, 12 (given 9 is top-left and 5 is bottom-right), and check that the row sums and column sums both total 45.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Row 1 = 9, 1, 3 (sum 13); Row 2 = 8, 2, 4 (sum 14); Row 3 = 7, 6, 5 (sum 18).\nStep 2: Col 1 = 9+8+7 = 24; Col 2 = 1+2+6 = 9; Col 3 = 3+4+5 = 12.\nStep 3: Row sums = 13+14+18 = 45; Column sums = 24+9+12 = 45.\nAnswer: [9, 1, 3 / 8, 2, 4 / 7, 6, 5]; both totals = 45.",
                'options' => [
                    ['[9, 1, 3 / 8, 2, 4 / 7, 6, 5]; both totals = 45', true],
                    ['[9, 3, 1 / 8, 4, 2 / 7, 6, 5]; both totals = 45', false],
                    ['[9, 1, 3 / 7, 2, 5 / 8, 6, 4]; both totals = 45', false],
                    ['[9, 1, 3 / 8, 2, 4 / 7, 6, 5]; totals = 40', false],
                ],
            ],
            [
                'name' => '[Board S5] Write the generalised 3 × 3 magic square with centre m, then find the result of: (a) adding 1 to every term, and (b) doubling every term. Also find the magic square with magic sum 60.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Generalised form: [m+3, m−4, m+1 / m−2, m, m+2 / m−1, m+4, m−3].\nStep 2: (a) Adding 1 gives [m+4, m−3, m+2 / m−1, m+1, m+3 / m, m+5, m−2].\nStep 3: (b) Doubling gives [2m+6, 2m−8, 2m+2 / 2m−4, 2m, 2m+4 / 2m−2, 2m+8, 2m−6].\nStep 4: For magic sum 60, m = 20 → [23, 16, 21 / 18, 20, 22 / 19, 24, 17].\nAnswer: Magic sum 60 square = [23, 16, 21 / 18, 20, 22 / 19, 24, 17].",
                'options' => [
                    ['Magic sum 60 square = [23, 16, 21 / 18, 20, 22 / 19, 24, 17]', true],
                    ['Magic sum 60 square = [28, 21, 26 / 23, 25, 27 / 24, 29, 22]', false],
                    ['Magic sum 60 square = [23, 16, 21 / 18, 20, 22 / 19, 24, 16]', false],
                    ['Magic sum 60 square = [22, 16, 22 / 18, 20, 22 / 19, 24, 17]', false],
                ],
            ],
            [
                'name' => '[Board S5] Two consecutive Virahāṅka numbers are 987 and 1597. Find the next two numbers, the previous two numbers, and the parity of each of these 6 numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Previous two: 1597 − 987 = 610 (Even), and 987 − 610 = 377 (Odd).\nStep 2: Given: 987 (Odd), 1597 (Odd).\nStep 3: Next two: 987 + 1597 = 2584 (Even), and 1597 + 2584 = 4181 (Odd).\nAnswer: 377(O), 610(E), 987(O), 1597(O), 2584(E), 4181(O).",
                'options' => [
                    ['377(O), 610(E), 987(O), 1597(O), 2584(E), 4181(O)', true],
                    ['377(O), 610(E), 987(O), 1597(O), 2584(O), 4181(E)', false],
                    ['367(O), 620(E), 987(O), 1597(O), 2584(E), 4181(O)', false],
                    ['377(O), 610(E), 987(O), 1597(O), 2484(E), 4081(O)', false],
                ],
            ],
            [
                'name' => '[Board S5] Solve all four cryptarithms: (a) T + T + T = UT, (b) K2 + K2 = HMM, (c) YY + Z = ZOO, and (d) B5 + 3D = ED5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 5 + 5 + 5 = 15 (T = 5, U = 1).\nStep 2: (b) 72 + 72 = 144 (K = 7, H = 1, M = 4).\nStep 3: (c) 99 + 1 = 100 (Y = 9, Z = 1, O = 0).\nStep 4: (d) 75 + 30 = 105 (B = 7, D = 0, E = 1).\nAnswer: (a) 15, (b) 144, (c) 100, (d) 105.",
                'options' => [
                    ['(a) 15, (b) 144, (c) 100, (d) 105', true],
                    ['(a) 15, (b) 124, (c) 100, (d) 105', false],
                    ['(a) 15, (b) 144, (c) 100, (d) 115', false],
                    ['(a) 12, (b) 144, (c) 100, (d) 105', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (2 × 3 Parity Grid Puzzle): In a 2 × 3 grid, Row 1 parity is o, Row 2 parity is e, and Column parities are e, e, o. Suppose we put (e, o, e) in Row 1. What must Row 2 be so that all 3 column parities and Row 2 parity are satisfied, using 3 o’s and 3 e’s in total?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Col 1 needs parity e with Row 1 = e, so Row 2 Col 1 must be e.\nStep 2: Col 2 needs parity e with Row 1 = o, so Row 2 Col 2 must be o.\nStep 3: Col 3 needs parity o with Row 1 = e, so Row 2 Col 3 must be o.\nStep 4: Check Row 2 = (e, o, o): sum parity is e+o+o = e, and total counts are 3 e’s and 3 o’s.\nAnswer: Row 2 = (e, o, o).",
                'options' => [
                    ['Row 2 = (e, o, o)', true],
                    ['Row 2 = (o, e, o)', false],
                    ['Row 2 = (o, o, e)', false],
                    ['Row 2 = (e, e, o)', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Loose Encyclopaedia Pages): Liswini found 50 loose sheets from an encyclopaedia, each printed on both sides (1 odd and 1 even page number). If she had found 51 loose sheets instead, could the sum of all page numbers be 6000?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: With 51 sheets, there are 51 odd page numbers and 51 even page numbers.\nStep 2: Sum of 51 (odd count) odd numbers is Odd, and sum of 51 even numbers is Even.\nStep 3: Odd + Even = Odd. Since 6000 is even, it would be IMPOSSIBLE with 51 sheets.\nAnswer: No, because 51 sheets have an odd total sum, while 6000 is even.",
                'options' => [
                    ['No, because 51 sheets have an odd total sum, while 6000 is even', true],
                    ['Yes, 6000 is always possible for any number of sheets', false],
                    ['Yes, because 51 even numbers sum to 6000', false],
                    ['No, because 6000 is not divisible by 51', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Navagraha Yantra Magic Squares): In the Navagraha Yantra (p.138), Mercury’s magic square has centre 8 and Venus’s magic square has centre 10. Find the magic sums of Mercury and Venus, and how many units must be added to Mercury’s square to obtain Venus’s square.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Mercury’s magic sum = 3 × 8 = 24.\nStep 2: Venus’s magic sum = 3 × 10 = 30.\nStep 3: Difference between centres = 10 − 8 = 2, so adding 2 to every cell of Mercury’s square gives Venus’s square.\nAnswer: Mercury = 24, Venus = 30; add 2 to every cell.",
                'options' => [
                    ['Mercury = 24, Venus = 30; add 2 to every cell', true],
                    ['Mercury = 24, Venus = 30; add 6 to every cell', false],
                    ['Mercury = 18, Venus = 30; add 4 to every cell', false],
                    ['Mercury = 24, Venus = 36; add 2 to every cell', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Number Play, Board Set-5', $questionsData);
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
