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

class Class8MathsChapter6NumberPlayBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 6: Number Play.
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
                'name' => '[Board S3] In the height-counting line rule, if a person is standing somewhere in between (not first or last), can they ever say 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: If a person in the middle is taller than everyone standing in front of them, they will say 0.\nStep 2: Otherwise they say a positive number, so it is Only Sometimes True (yes, they can say 0).\nAnswer: Yes, if everyone in front of them is shorter than them.",
                'options' => [
                    ['Yes, if everyone in front of them is shorter than them', true],
                    ['No, never', false],
                    ['Always, regardless of height', false],
                    ['Only if they are the shortest', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the parity of the sum of 2 odd numbers and 3 even numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of 2 odd numbers = even.\nStep 2: Sum of 3 even numbers = even.\nStep 3: Even + Even = Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Zero', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the parity of (even − odd)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Subtracting an odd number from an even number always gives an odd number (e.g., 8 − 3 = 5).\nAnswer: Odd.",
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Zero', false],
                    ['Negative only', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the parity of the number of small squares in a 42 × 78 grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both 42 and 78 are even numbers.\nStep 2: Even × Even = Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Prime', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the parity of 3n + 4 when n = 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute n = 3: 3(3) + 4 = 9 + 4 = 13.\nStep 2: 13 is Odd.\nAnswer: Odd (13).",
                'options' => [
                    ['Odd (13)', true],
                    ['Even (14)', false],
                    ['Even (12)', false],
                    ['Odd (11)', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the 50th odd counting number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Use 2n − 1 with n = 50: 2(50) − 1 = 100 − 1 = 99.\nAnswer: 99.",
                'options' => [
                    ['99', true],
                    ['100', false],
                    ['101', false],
                    ['97', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of the numbers 1 to 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 + 2 + 3 + 4 + 5 + 6 + 7 + 8 + 9 = 45.\nAnswer: 45.",
                'options' => [
                    ['45', true],
                    ['36', false],
                    ['55', false],
                    ['40', false],
                ],
            ],
            [
                'name' => '[Board S3] In a 3 × 3 magic square using numbers 1 to 9, which of the following numbers CAN be placed in a corner?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In the unique 1–9 magic square [8, 1, 6 / 3, 5, 7 / 4, 9, 2], the corner numbers are 2, 4, 6, 8 (the even numbers).\nStep 2: Among the options, 8 is in a corner (1, 5, 9 cannot be in corners).\nAnswer: 8.",
                'options' => [
                    ['8', true],
                    ['1', false],
                    ['5', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the magic sum of the 3 × 3 magic square made using the consecutive numbers 9 to 17?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The middle number of 9 to 17 is 13.\nStep 2: Magic sum = 3 × centre = 3 × 13 = 39.\nAnswer: 39.",
                'options' => [
                    ['39', true],
                    ['45', false],
                    ['36', false],
                    ['42', false],
                ],
            ],
            [
                'name' => '[Board S3] In the 8th century CE, a 3 × 3 magic square was carved on a temple pillar in which Indian town?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A 3 × 3 magic square is found on a pillar in an 8th-century CE temple in Palani, Tamil Nadu.\nAnswer: Palani, Tamil Nadu.",
                'options' => [
                    ['Palani, Tamil Nadu', true],
                    ['Khajuraho, Madhya Pradesh', false],
                    ['Jaipur, Rajasthan', false],
                    ['Varanasi, Uttar Pradesh', false],
                ],
            ],
            [
                'name' => '[Board S3] In the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, 55, 89, 144, ..., which number comes right after 144?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Add the two preceding terms: 89 + 144 = 233.\nAnswer: 233.",
                'options' => [
                    ['233', true],
                    ['223', false],
                    ['199', false],
                    ['288', false],
                ],
            ],
            [
                'name' => '[Board S3] In what year did Fibonacci write about the sequence 1, 2, 3, 5, 8, ... in Europe (about 500 years after Virahāṅka)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Fibonacci wrote about these numbers in 1202 CE, about 500 years after Virahāṅka (c. 700 CE).\nAnswer: 1202 CE.",
                'options' => [
                    ['1202 CE', true],
                    ['700 CE', false],
                    ['300 BCE', false],
                    ['1500 CE', false],
                ],
            ],
            [
                'name' => '[Board S3] In the cryptarithm YY + Z = ZOO, what is the value of Y?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 99 + 1 = 100, so Y = 9, Z = 1, O = 0.\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['1', false],
                    ['0', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the parity of the 20th term of the Virahāṅka sequence?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Parity pattern has period 3: O, E, O, O, E, O, ...\nStep 2: Positions 2, 5, 8, 11, 14, 17, 20 are Even.\nAnswer: Even.",
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Zero', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following expressions can have EITHER odd or even parity depending on n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: For 3n + 4, when n is odd, 3n + 4 is odd; when n is even, 3n + 4 is even.\nStep 2: 2n + 1 and 4n − 1 are always odd; 100p is always even.\nAnswer: 3n + 4.",
                'options' => [
                    ['3n + 4', true],
                    ['2n + 1', false],
                    ['4n − 1', false],
                    ['100p', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of all 6 circle sums (3 row sums + 3 column sums) in any 3 × 3 grid filled with numbers 1 to 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Row sums total 45 and column sums total 45.\nStep 2: Total of all 6 circles = 45 + 45 = 90.\nAnswer: 90.",
                'options' => [
                    ['90', true],
                    ['45', false],
                    ['15', false],
                    ['180', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the number of ways to write 4 as a sum of 1s and 2s?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The 5 ways are: 1+1+1+1, 1+1+2, 1+2+1, 2+1+1, 2+2.\nAnswer: 5.",
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] In the cryptarithm UT + TA = TAT, what is the value of U + T + A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: U = 9, T = 1, A = 0 (91 + 10 = 101).\nStep 2: U + T + A = 9 + 1 + 0 = 10.\nAnswer: 10.",
                'options' => [
                    ['10', true],
                    ['9', false],
                    ['11', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Every even number can be expressed as 2n, and every odd number can be expressed as 2n − 1 for positive integers n. Reason (R): Every odd number is 1 less than the corresponding even number in the sequence of counting numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): For n = 1, 2, 3, ..., 2n gives 2, 4, 6, ... and 2n − 1 gives 1, 3, 5, ... Thus A is true.\nStep 2: Check Reason (R): Each odd number 1, 3, 5, ... is 1 less than 2, 4, 6, ... Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The expression 2f + 3 gives both even and odd numbers for integer values of f. Reason (R): 2f is always even, and adding an odd number 3 to an even number always gives an odd number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 2f + 3 is ALWAYS odd, so it never gives even numbers. Thus A is false.\nStep 2: Check Reason (R): 2f is even and even + odd = odd, so 2f + 3 is always odd. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] State whether each statement is Always True, Only Sometimes True, or Never True: (a) The first person’s number is 0; (b) The person who calls out the largest number is the shortest.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) Nobody is in front of the first person, so their number is always 0 → Always True.\nStep 2: (b) A very short person at the front may say 0 while a slightly taller person at the back says a larger number → Only Sometimes True.\nAnswer: (a) Always True, (b) Only Sometimes True.",
                'options' => [
                    ['(a) Always True, (b) Only Sometimes True', true],
                    ['(a) Always True, (b) Always True', false],
                    ['(a) Only Sometimes True, (b) Never True', false],
                    ['(a) Always True, (b) Never True', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain how to find the parity of the number of small squares in an m × n grid without multiplying m and n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: If both m and n are odd, the product m × n is Odd.\nStep 2: If at least one of m or n is even, the product m × n is Even.\nAnswer: Odd if both m and n are odd; Even if at least one of m or n is even.",
                'options' => [
                    ['Odd if both m and n are odd; Even if at least one of m or n is even', true],
                    ['Even if both m and n are odd; Odd otherwise', false],
                    ['Always Even for any m and n', false],
                    ['Odd if m + n is odd', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the 75th even number and the 75th odd number using algebraic formulas.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 75th even number = 2 × 75 = 150.\nStep 2: 75th odd number = 150 − 1 = 149.\nAnswer: 150 and 149.",
                'options' => [
                    ['150 and 149', true],
                    ['150 and 151', false],
                    ['148 and 149', false],
                    ['75 and 149', false],
                ],
            ],
            [
                'name' => '[Board S3] Why can the centre of a 3 × 3 magic square (using 1 to 9) NOT be 1 or 9?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: If 9 is at the centre, it must share a line with 8: 8 + 9 + third = 15 is impossible.\nStep 2: If 1 is at the centre, it must share a line with 2: 2 + 1 + third = 15 requires third = 12 > 9, impossible.\nAnswer: 9 + 8 > 15 and 1 + 2 + 12 = 15 (12 > 9).",
                'options' => [
                    ['9 + 8 > 15 and 1 + 2 + 12 = 15 (12 > 9)', true],
                    ['Because 1 and 9 are odd numbers', false],
                    ['Because only even numbers can be at the centre', false],
                    ['Because 1 + 9 = 10', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve the cryptarithm K2 + K2 = HMM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Units place: 2 + 2 = 4 ⇒ M = 4.\nStep 2: Since K2 + K2 < 200, H = 1, so HMM = 144.\nStep 3: 144 ÷ 2 = 72 ⇒ K = 7.\nAnswer: K = 7, H = 1, M = 4 (72 + 72 = 144).",
                'options' => [
                    ['K = 7, H = 1, M = 4 (72 + 72 = 144)', true],
                    ['K = 6, H = 1, M = 4 (62 + 62 = 124)', false],
                    ['K = 8, H = 1, M = 4 (82 + 82 = 164)', false],
                    ['K = 7, H = 2, M = 4 (72 + 72 = 244)', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Two siblings, Martin and Maria, were born exactly one year apart. Maria claims the sum of their ages today is 112. Is this possible? Prove your answer.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since they were born 1 year apart, their ages are two consecutive integers, say n and n + 1.\nStep 2: Of any two consecutive integers, one is even and the other is odd.\nStep 3: Even + Odd = Odd, whereas 112 is even. Therefore, it is impossible.\nAnswer: No, because the sum of two consecutive integers is always odd, while 112 is even.",
                'options' => [
                    ['No, because the sum of two consecutive integers is always odd, while 112 is even', true],
                    ['Yes, their ages are 56 and 56', false],
                    ['Yes, their ages are 55 and 57', false],
                    ['No, because 112 is not divisible by 3', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the generalised 3 × 3 magic square with centre m, create a magic square using the consecutive numbers 3 to 11 and state its magic sum.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Middle number of 3 to 11 is m = 7 (add 2 to each entry of the 1–9 magic square).\nStep 2: [10, 3, 8 / 5, 7, 9 / 6, 11, 4].\nStep 3: Magic sum = 3 × 7 = 21.\nAnswer: [10, 3, 8 / 5, 7, 9 / 6, 11, 4]; magic sum = 21.",
                'options' => [
                    ['[10, 3, 8 / 5, 7, 9 / 6, 11, 4]; magic sum = 21', true],
                    ['[9, 2, 7 / 4, 6, 8 / 5, 10, 3]; magic sum = 18', false],
                    ['[10, 3, 8 / 5, 7, 9 / 6, 11, 4]; magic sum = 17', false],
                    ['[11, 3, 9 / 5, 7, 9 / 6, 10, 4]; magic sum = 21', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 3n + 4 for n = 3, 8, and 10, and classify the parity of each result. State a general rule for the parity of 3n + 4.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: n = 3 → 3(3) + 4 = 13 (Odd).\nStep 2: n = 8 → 3(8) + 4 = 28 (Even).\nStep 3: n = 10 → 3(10) + 4 = 34 (Even).\nStep 4: Rule: 3n + 4 has the same parity as n (odd when n is odd, even when n is even).\nAnswer: 13 (Odd), 28 (Even), 34 (Even); same parity as n.",
                'options' => [
                    ['13 (Odd), 28 (Even), 34 (Even); same parity as n', true],
                    ['13 (Odd), 28 (Even), 34 (Even); always even', false],
                    ['12 (Even), 28 (Even), 34 (Even); same parity as n', false],
                    ['13 (Odd), 27 (Odd), 34 (Even); opposite parity to n', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the 11th, 12th, and 13th terms of the Virahāṅka sequence given the 9th term is 55 and 10th term is 89, and state their parities.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 11th term = 55 + 89 = 144 (Even).\nStep 2: 12th term = 89 + 144 = 233 (Odd).\nStep 3: 13th term = 144 + 233 = 377 (Odd).\nAnswer: 144 (Even), 233 (Odd), 377 (Odd).",
                'options' => [
                    ['144 (Even), 233 (Odd), 377 (Odd)', true],
                    ['144 (Even), 233 (Odd), 3779 (Odd)', false],
                    ['144 (Odd), 233 (Even), 377 (Odd)', false],
                    ['134 (Even), 223 (Odd), 357 (Odd)', false],
                ],
            ],
            [
                'name' => '[Board S3] Identify which of the following statements are true and justify: (a) 4m − 1 always gives odd numbers; (b) 2f + 3 gives both even and odd numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 4m is always even, so 4m − 1 is always odd → True.\nStep 2: (b) 2f is always even, so 2f + 3 is always odd (never even) → False.\nAnswer: (a) True, (b) False.",
                'options' => [
                    ['(a) True, (b) False', true],
                    ['(a) True, (b) True', false],
                    ['(a) False, (b) True', false],
                    ['(a) False, (b) False', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve the cryptarithm C1 + C = 1FF and verify your answer.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: C1 + C ≤ 91 + 9 = 100.\nStep 2: Since the sum is a 3-digit number 1FF, it must equal 100, so F = 0.\nStep 3: Solving C1 + C = 100 gives C = 9 (91 + 9 = 100).\nAnswer: C = 9, F = 0 (91 + 9 = 100).",
                'options' => [
                    ['C = 9, F = 0 (91 + 9 = 100)', true],
                    ['C = 8, F = 0 (81 + 8 = 89)', false],
                    ['C = 9, F = 1 (91 + 9 = 111)', false],
                    ['C = 5, F = 0 (51 + 5 = 56)', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Create a 3 × 3 magic square with magic sum 0 using non-zero numbers, and verify all 3 row sums, 3 column sums, and 2 diagonal sums.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Subtract 5 from each cell of [8, 1, 6 / 3, 5, 7 / 4, 9, 2] to get [3, −4, 1 / −2, 0, 2 / −1, 4, −3].\nStep 2: Rows: 3−4+1=0, −2+0+2=0, −1+4−3=0.\nStep 3: Columns: 3−2−1=0, −4+0+4=0, 1+2−3=0.\nStep 4: Diagonals: 3+0−3=0, 1+0−1=0.\nAnswer: [3, −4, 1 / −2, 0, 2 / −1, 4, −3]; all 8 lines sum to 0.",
                'options' => [
                    ['[3, −4, 1 / −2, 0, 2 / −1, 4, −3]; all 8 lines sum to 0', true],
                    ['[3, −4, 1 / −2, 0, 2 / −1, 4, −2]; all 8 lines sum to 0', false],
                    ['[3, −3, 0 / −2, 0, 2 / −1, 3, −2]; all 8 lines sum to 0', false],
                    ['[2, −4, 2 / −2, 0, 2 / 0, 4, −4]; all 8 lines sum to 0', false],
                ],
            ],
            [
                'name' => '[Board S3] Write all 13 ways of expressing 6 as a sum of 1s and 2s using Virahāṅka’s systematic method (prefixing 1+ to 5-beat rhythms and 2+ to 4-beat rhythms).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Prefix '1+' to the 8 five-beat rhythms: 8 ways.\nStep 2: Prefix '2+' to the 5 four-beat rhythms: 5 ways.\nStep 3: Total = 8 + 5 = 13 ways.\nAnswer: 8 ways starting with 1+ and 5 ways starting with 2+, totalling 13 ways.",
                'options' => [
                    ['8 ways starting with 1+ and 5 ways starting with 2+, totalling 13 ways', true],
                    ['6 ways starting with 1+ and 7 ways starting with 2+, totalling 13 ways', false],
                    ['5 ways starting with 1+ and 8 ways starting with 2+, totalling 13 ways', false],
                    ['8 ways starting with 1+ and 3 ways starting with 2+, totalling 11 ways', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the parity of the sum of all numbers from 1 to 100 in two different ways: (a) by counting odd/even numbers, and (b) by computing the exact sum.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Way (a): From 1 to 100 there are 50 odd numbers (even count → sum is even) and 50 even numbers (sum is even). Even + Even = Even.\nStep 2: Way (b): Pairing (1+100) + (2+99) + ... + (50+51) gives 50 × 101 = 5050, which is Even.\nAnswer: Sum = 5050, parity is Even.",
                'options' => [
                    ['Sum = 5050, parity is Even', true],
                    ['Sum = 5050, parity is Odd', false],
                    ['Sum = 5000, parity is Even', false],
                    ['Sum = 5150, parity is Odd', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve both cryptarithms: (a) B5 + 3D = ED5, and (b) KP + KP = PRR.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In (a), 5 + D ends in 5 ⇒ D = 0; B + 3 = E0 ⇒ B = 7, E = 1 (75 + 30 = 105).\nStep 2: In (b), P = 1 (2-digit + 2-digit gives 3-digit); R = P + P = 2; 122 ÷ 2 = 61 ⇒ K = 6 (61 + 61 = 122).\nAnswer: (a) B = 7, D = 0, E = 1; (b) K = 6, P = 1, R = 2.",
                'options' => [
                    ['(a) B = 7, D = 0, E = 1; (b) K = 6, P = 1, R = 2', true],
                    ['(a) B = 8, D = 0, E = 1; (b) K = 6, P = 1, R = 2', false],
                    ['(a) B = 7, D = 0, E = 1; (b) K = 5, P = 1, R = 2', false],
                    ['(a) B = 7, D = 5, E = 1; (b) K = 7, P = 1, R = 2', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Kishor’s Card Puzzle): Kishor has cards with odd numbers 1, 3, 5, 7, 9, 11, 13 and 5 empty boxes. Explain why no 5 cards from this set can sum to 30, and what happens if he uses 4 boxes instead of 5.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: With 5 boxes, adding 5 odd numbers always gives an odd sum, never 30.\nStep 2: With 4 boxes (even count), adding 4 odd numbers gives an even sum, so 30 is possible (e.g., 1 + 3 + 13 + 13 = 30 or 3 + 7 + 9 + 11 = 30).\nAnswer: 5 odd cards always sum to an odd number (never 30); with 4 boxes, 30 is possible (e.g., 3 + 7 + 9 + 11).",
                'options' => [
                    ['5 odd cards always sum to an odd number (never 30); with 4 boxes, 30 is possible (e.g., 3 + 7 + 9 + 11)', true],
                    ['Both 4 and 5 boxes can sum to 30', false],
                    ['Neither 4 nor 5 boxes can sum to 30', false],
                    ['5 boxes can sum to 30 using 1 + 3 + 5 + 9 + 12', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Navagraha & Kubera Yantra): In the Navagraha Yantra (p.138), Sun’s magic square is [6, 1, 8 / 7, 5, 3 / 2, 9, 4] and Rahu’s magic square is [13, 8, 15 / 14, 12, 10 / 9, 16, 11]. Find their magic sums and how Rahu’s square is obtained from Sun’s square.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Sun’s centre is 5, so its magic sum = 3 × 5 = 15.\nStep 2: Rahu’s centre is 12, so its magic sum = 3 × 12 = 36.\nStep 3: Comparing corresponding cells (13 − 6 = 7, 8 − 1 = 7, ...), Rahu’s square is obtained by adding 7 to every cell of Sun’s square.\nAnswer: Sun = 15, Rahu = 36; add 7 to every cell of Sun’s square.",
                'options' => [
                    ['Sun = 15, Rahu = 36; add 7 to every cell of Sun’s square', true],
                    ['Sun = 15, Rahu = 30; add 5 to every cell of Sun’s square', false],
                    ['Sun = 15, Rahu = 36; multiply every cell by 2', false],
                    ['Sun = 18, Rahu = 36; add 6 to every cell', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Light Bulb Toggles): A corridor light bulb is initially OFF. If a student toggles the switch 24 times, and then another student toggles it 15 times, will the bulb end up ON or OFF?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Total toggles = 24 + 15 = 39.\nStep 2: Since 39 is odd, starting from OFF, an odd number of toggles turns the bulb ON.\nAnswer: ON.",
                'options' => [
                    ['ON', true],
                    ['OFF', false],
                    ['Cannot be determined', false],
                    ['Flickering', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Number Play, Board Set-3', $questionsData);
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
