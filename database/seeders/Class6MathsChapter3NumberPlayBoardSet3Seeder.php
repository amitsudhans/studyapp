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

class Class6MathsChapter3NumberPlayBoardSet3Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 3: Number Play', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S3] Q1. In Section 3.1, if 5 children of different heights stand in ascending order of height, what numbers do they say?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 1, 1, 1, 0', true],
                    ['0, 1, 1, 1, 1', false],
                    ['2, 1, 0, 1, 2', false],
                    ['1, 1, 1, 1, 1', false],
                ],
                'solution' => "Step 1: Each of the first 4 children has 1 taller neighbour to their right; the tallest at the right end has 0 taller neighbours.\nAnswer: 1, 1, 1, 1, 0",
            ],
            [
                'name' => '[Board S3] Q2. In a line of 5 children of different heights, what is the maximum number of children who can say "2"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Only positions 2 and 4 can simultaneously say '2' (e.g., 0, 2, 0, 2, 0).\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q3. In the 2D supercell Table 1 (page 58), why is 8632 a supercell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because 8632 is greater than all four orthogonal neighbours: 4580, 8280, 4795, and 1944', true],
                    ['Because 8632 is the largest number in the entire table', false],
                    ['Because 8632 is in the top-left corner', false],
                    ['Because 8632 is an even number', false],
                ],
                'solution' => "Step 1: In a 2D grid, neighbours are left, right, top, and bottom; 8632 > 4580, 8280, 4795, 1944.\nAnswer: Because 8632 is greater than all four orthogonal neighbours: 4580, 8280, 4795, and 1944",
            ],
            [
                'name' => '[Board S3] Q4. In a 1-row supercell table of 7 cells (without repeating numbers), what is the maximum possible number of supercells?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['7', false],
                ],
                'solution' => "Step 1: For odd n = 7, max supercells = (7 + 1) / 2 = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S3] Q5. How many 2-digit numbers exist from 10 to 99?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90', true],
                    ['89', false],
                    ['99', false],
                    ['100', false],
                ],
                'solution' => "Step 1: 99 − 9 = 90.\nAnswer: 90",
            ],
            [
                'name' => '[Board S3] Q6. Which of the following numbers does NOT have a digit sum of 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['672', true],
                    ['68', false],
                    ['545', false],
                    ['23351', false],
                ],
                'solution' => "Step 1: 6 + 7 + 2 = 15 (not 14), whereas 6+8=14, 5+4+5=14, 2+3+3+5+1=14.\nAnswer: 672",
            ],
            [
                'name' => '[Board S3] Q7. What is the digit sum of the 3-digit number 567?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', true],
                    ['15', false],
                    ['21', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 5 + 6 + 7 = 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S3] Q8. On the number line 1000 to 10,000 (page 59), between which two consecutive thousand-marks does 2754 lie?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Between 2000 and 3000', true],
                    ['Between 1000 and 2000', false],
                    ['Between 3000 and 4000', false],
                    ['Between 7000 and 8000', false],
                ],
                'solution' => "Step 1: 2000 < 2754 < 3000.\nAnswer: Between 2000 and 3000",
            ],
            [
                'name' => '[Board S3] Q9. Which of these is a 4-digit palindrome?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1111', true],
                    ['1212', false],
                    ['1000', false],
                    ['4321', false],
                ],
                'solution' => "Step 1: 1111 reads the same backwards and forwards.\nAnswer: 1111",
            ],
            [
                'name' => '[Board S3] Q10. What is the smallest 5-digit palindrome?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,001', true],
                    ['10,000', false],
                    ['11,111', false],
                    ['10,101', false],
                ],
                'solution' => "Step 1: A 5-digit number must start with at least 1, so the smallest palindrome is 10,001.\nAnswer: 10,001",
            ],
            [
                'name' => '[Board S3] Q11. What is the largest 5-digit palindrome?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['99,999', true],
                    ['99,099', false],
                    ['90,009', false],
                    ['98,989', false],
                ],
                'solution' => "Step 1: 99,999 reads the same both ways and is the largest 5-digit number.\nAnswer: 99,999",
            ],
            [
                'name' => '[Board S3] Q12. Using the digits 4, 7, 3, 2, what is the largest 4-digit number Pratibha can form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,432', true],
                    ['7,342', false],
                    ['4,732', false],
                    ['2,347', false],
                ],
                'solution' => "Step 1: Arrange digits in descending order: 7, 4, 3, 2 → 7,432.\nAnswer: 7,432",
            ],
            [
                'name' => '[Board S3] Q13. In Kaprekar\'s process starting with 6382, what is C = A − B in the very first step (8632 − 2368)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6,264', true],
                    ['4,176', false],
                    ['6,174', false],
                    ['5,085', false],
                ],
                'solution' => "Step 1: 8632 − 2368 = 6264.\nAnswer: 6,264",
            ],
            [
                'name' => '[Board S3] Q14. Which of the following 12-hour clock times is a palindrome?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12:21', true],
                    ['10:10', false],
                    ['12:12', false],
                    ['09:09', false],
                ],
                'solution' => "Step 1: 1221 reversed is 1221 (palindrome).\nAnswer: 12:21",
            ],
            [
                'name' => '[Board S3] Q15. What is the maximum possible difference between two 5-digit numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['89,999', true],
                    ['90,000', false],
                    ['91,500', false],
                    ['99,999', false],
                ],
                'solution' => "Step 1: 99,999 − 10,000 = 89,999.\nAnswer: 89,999",
            ],
            [
                'name' => '[Board S3] Q16. What is the quick sum of thirty-two 32s and sixteen 64s (Fig. (c), page 68)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,048', true],
                    ['1,024', false],
                    ['1,536', false],
                    ['4,096', false],
                ],
                'solution' => "Step 1: 32×32 = 1,024 and 16×64 = 1,024; 1,024 + 1,024 = 2,048.\nAnswer: 2,048",
            ],
            [
                'name' => '[Board S3] Q17. In the Collatz sequence, if you start with an even number 28, what is the next term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['85', false],
                    ['56', false],
                    ['29', false],
                ],
                'solution' => "Step 1: 28 is even, so divide by 2: 28 ÷ 2 = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S3] Q18. In Game #2 (first to reach 99 by adding 1 to 10 each turn), what sequence of target numbers should the winning second player hit?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11, 22, 33, 44, 55, 66, 77, 88, 99', true],
                    ['10, 20, 30, 40, 50, 60, 70, 80, 90', false],
                    ['9, 19, 29, 39, 49, 59, 69, 79, 89, 99', false],
                    ['4, 8, 12, 16, 20', false],
                ],
                'solution' => "Step 1: Since max step is 10, 10 + 1 = 11 is the invariant step: 11, 22, ..., 99.\nAnswer: 11, 22, 33, 44, 55, 66, 77, 88, 99",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): A 5-digit number minus a 5-digit number ALWAYS gives a 5-digit number.\nReason (R): For example, 12,000 − 10,000 = 2,000, which has only 4 digits.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 12,000 − 10,000 = 2,000 (4 digits), so it is only sometimes true (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): The Collatz Conjecture is currently an unsolved problem in mathematics.\nReason (R): No one has yet proved whether every whole number eventually reaches 1 under the Collatz rule, nor found a counterexample.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Proposed in 1937, the Collatz Conjecture remains unproven.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Explain why a child standing at the end of a line can never say "2" in the taller-neighbour game.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because an end child has only one neighbour beside them, so at most 1 neighbour can be taller', true],
                    ['Because the end child is always the tallest', false],
                    ['Because the end child always says 0', false],
                    ['Because 2 is an even number', false],
                ],
                'solution' => "Step 1: Saying '2' requires two taller neighbours, one on each side, which an end child does not have.\nAnswer: Because an end child has only one neighbour beside them, so at most 1 neighbour can be taller",
            ],
            [
                'name' => '[Board S3] Q22. How many 1-digit, 4-digit, and 5-digit numbers exist?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1-digit: 9; 4-digit: 9,000; 5-digit: 90,000', true],
                    ['1-digit: 10; 4-digit: 9,999; 5-digit: 99,999', false],
                    ['1-digit: 9; 4-digit: 900; 5-digit: 9,000', false],
                    ['1-digit: 9; 4-digit: 10,000; 5-digit: 1,00,000', false],
                ],
                'solution' => "Step 1: 1-digit (1–9) = 9; 4-digit (1000–9999) = 9,000; 5-digit (10000–99999) = 90,000.\nAnswer: 1-digit: 9; 4-digit: 9,000; 5-digit: 90,000",
            ],
            [
                'name' => '[Board S3] Q23. Starting with 34, apply reverse-and-add to get a palindrome.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['34 + 43 = 77 (palindrome in 1 step)', true],
                    ['34 + 43 = 78', false],
                    ['34 + 34 = 68', false],
                    ['34 + 43 = 77; 77 + 77 = 154', false],
                ],
                'solution' => "Step 1: 34 + 43 = 77, which reads the same forwards and backwards.\nAnswer: 34 + 43 = 77 (palindrome in 1 step)",
            ],
            [
                'name' => '[Board S3] Q24. Write the smallest and largest 5-digit numbers with all odd digits between 35,000 and 75,000 when digits CANNOT repeat.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Smallest: 35,179; Largest: 73,951', true],
                    ['Smallest: 35,111; Largest: 73,999', false],
                    ['Smallest: 13,579; Largest: 97,531', false],
                    ['Smallest: 35,791; Largest: 75,931', false],
                ],
                'solution' => "Step 1: Odd digits are 1, 3, 5, 7, 9 without repeating: smallest ≥ 35,000 is 35,179; largest < 75,000 is 73,951.\nAnswer: Smallest: 35,179; Largest: 73,951",
            ],
            [
                'name' => '[Board S3] Q25. Give one example of: (a) 5-digit − 3-digit giving a 4-digit difference, and (b) 5-digit − 5-digit giving a 3-digit difference.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10,000 − 999 = 9,001; (b) 50,999 − 50,000 = 999', true],
                    ['(a) 20,000 − 100 = 19,900; (b) 50,000 − 10,000 = 40,000', false],
                    ['(a) 10,000 − 100 = 9,900; (b) 10,000 − 10,000 = 0', false],
                    ['Neither is possible', false],
                ],
                'solution' => "Step 1: 10,000 − 999 = 9,001 (4-digit); 50,999 − 50,000 = 999 (3-digit).\nAnswer: (a) 10,000 − 999 = 9,001; (b) 50,999 − 50,000 = 999",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Fill a 1-row table of 9 cells with numbers 1 to 9 (no repetition) so that the second largest number (8) is NOT a supercell.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 | 2 | 3 | 4 | 5 | 6 | 7 | 9 | 8 (8 is next to 9, so 8 < 9 and 8 is not a supercell)', true],
                    ['1 | 2 | 3 | 4 | 5 | 6 | 8 | 7 | 9 (8 > 6 and 8 > 7, so 8 IS a supercell)', false],
                    ['8 | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 9 (8 > 1, so 8 IS a supercell)', false],
                    ['It is impossible for 8 not to be a supercell', false],
                ],
                'solution' => "Step 1: Place 8 adjacent to 9 (which is larger than 8) and at an end or next to 7 & 9 so 9 beats 8.\nAnswer: 1 | 2 | 3 | 4 | 5 | 6 | 7 | 9 | 8 (8 is next to 9, so 8 < 9 and 8 is not a supercell)",
            ],
            [
                'name' => '[Board S3] Q27. Explain how to find the number of times the digit "7" appears among the numbers 1 to 100.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Units place: 7, 17, 27, 37, 47, 57, 67, 77, 87, 97 (10 times); Tens place: 70 to 79 (10 times); Total = 20 times', true],
                    ['Count only 7, 17, ..., 97 = 10 times', false],
                    ['Count 77 once, giving 19 times', false],
                    ['21 times', false],
                ],
                'solution' => "Step 1: 10 occurrences in the units digit + 10 occurrences in the tens digit = 20 occurrences.\nAnswer: Units place: 7, 17, 27, 37, 47, 57, 67, 77, 87, 97 (10 times); Tens place: 70 to 79 (10 times); Total = 20 times",
            ],
            [
                'name' => '[Board S3] Q28. Using {40,000; 7,000; 300; 1,500; 12,000; 800} with addition and subtraction, show how to make 17,500 and 21,400.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['17,500 = 12,000 + 7,000 − 1,500; 21,400 = 12,000 + 7,000 + 1,500 + 300 + 300 + 300 (or 12,000 + 7,000 + 1,500 + 800 + 800 − 700? Wait: 12,000 + 7,000 + 1,500 + 300 + 300 + 300 = 21,400)', true],
                    ['17,500 = 12,000 + 5,500; 21,400 = 20,000 + 1,400', false],
                    ['17,500 = 40,000 − 22,500; 21,400 = 40,000 − 18,600', false],
                    ['Neither 17,500 nor 21,400 can be formed', false],
                ],
                'solution' => "Step 1: 12,000 + 7,000 − 1,500 = 17,500.\nStep 2: 12,000 + 7,000 + 1,500 + 300 + 300 + 300 = 21,400 (or 40,000 − 12,000 − 7,000 + 800 − 300 − 300? 40000−19000+400 = 21400 via +1500 − 800 − 300).\nAnswer: 17,500 = 12,000 + 7,000 − 1,500; 21,400 = 12,000 + 7,000 + 1,500 + 300 + 300 + 300",
            ],
            [
                'name' => '[Board S3] Q29. Write the Collatz sequence starting at 22 and verify that it merges into the sequence for 17.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1 (reaches 17 at the 4th term)', true],
                    ['22, 11, 33, 16, 8, 4, 2, 1', false],
                    ['22, 67, 202, 101, 1', false],
                    ['22, 11, 34, 17 (stops at 17)', false],
                ],
                'solution' => "Step 1: 22 → 11 → 34 → 17 → 52 → 26 → 13 → 40 → 20 → 10 → 5 → 16 → 8 → 4 → 2 → 1.\nAnswer: 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1 (reaches 17 at the 4th term)",
            ],
            [
                'name' => '[Board S3] Q30. Identify the numbers on number lines (b) and (c) of page 59: (b) has 9996 (4th) and 9997 (5th); (c) has 15,077 (1st), 15,078 (2nd), and 15,083 (7th).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(b) 9993 to 10,002 (step +1); (c) 15,077 to 15,086 (step +1)', true],
                    ['(b) 9990 to 9999; (c) 15,075 to 15,084', false],
                    ['(b) 9993 to 10,002 (step +2); (c) 15,077 to 15,095', false],
                    ['(b) 9994 to 10,003; (c) 15,077 to 15,085', false],
                ],
                'solution' => "Step 1: Both number lines have step size +1 across 10 marks.\nAnswer: (b) 9993 to 10,002 (step +1); (c) 15,077 to 15,086 (step +1)",
            ],
            [
                'name' => '[Board S3] Q31. Create a symmetric number pattern (like Section 3.9) using 25s and 50s whose sum is 250 (between 210 and 390, page 72 Q7).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Four 25s (top/bottom) + three 50s (middle row) = 100 + 150 = 250 (or twenty-five 10s in a 5×5 grid = 250)', true],
                    ['Two 25s + two 50s = 150', false],
                    ['Five 50s + two 25s = 300', false],
                    ['Ten 10s = 100', false],
                ],
                'solution' => "Step 1: 4×25 + 3×50 = 100 + 150 = 250.\nAnswer: Four 25s (top/bottom) + three 50s (middle row) = 100 + 150 = 250 (or twenty-five 10s in a 5×5 grid = 250)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Apply Kaprekar\'s process to the birth year 1980 (Solution [12]) step-by-step until reaching 6174, and state how many rounds it takes.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['9810−1089=8721; 8721−1278=7443; 7443−3447=3996; 9963−3699=6264; 6642−2466=4176; 7641−1467=6174 (6 rounds)', true],
                    ['9810−0189=9621; 9621−1269=8352; 8532−2358=6174 (3 rounds)', false],
                    ['It takes 8 rounds from 1980', false],
                    ['It reaches 495 instead of 6174', false],
                ],
                'solution' => "Step 1: Follow the 6 rounds shown in Solution [12] starting from 1980 (with 0189 written as 1089 in the textbook solution).\nAnswer: 9810−1089=8721; 8721−1278=7443; 7443−3447=3996; 9963−3699=6264; 6642−2466=4176; 7641−1467=6174 (6 rounds)",
            ],
            [
                'name' => '[Board S3] Q33. Explain the strategy to achieve the MAXIMUM number of supercells in a 1-row table of n cells (without repetition), and give the formula for both even and odd n.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Start at cell 1 as a supercell and alternate (supercell, smaller, supercell, ...): max is n/2 when n is even, and (n+1)/2 when n is odd', true],
                    ['Put all large numbers at the right end; max is always 1', false],
                    ['Start at cell 2; max is always n − 1', false],
                    ['Max is n/3 for all tables', false],
                ],
                'solution' => "Step 1: No two adjacent cells can both be supercells. Starting at cell 1 and alternating gives n/2 for even n and (n+1)/2 for odd n.\nAnswer: Start at cell 1 as a supercell and alternate (supercell, smaller, supercell, ...): max is n/2 when n is even, and (n+1)/2 when n is odd",
            ],
            [
                'name' => '[Board S3] Q34. Explain why 4-digit + 4-digit = 6-digit, 5-digit + 5-digit = 18,500, and 5-digit − 5-digit = 91,500 are ALL impossible, proving each using minimum/maximum values.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Max 4d+4d = 9,999+9,999 = 19,998 (5 digits); Min 5d+5d = 10,000+10,000 = 20,000 (> 18,500); Max 5d−5d = 99,999−10,000 = 89,999 (< 91,500)', true],
                    ['They are possible if you use negative numbers', false],
                    ['Max 4d+4d = 1,00,000; Min 5d+5d = 10,000', false],
                    ['Max 5d−5d = 99,999', false],
                ],
                'solution' => "Step 1: Check extreme bounds (1000–9999 for 4-digit, 10000–99999 for 5-digit).\nAnswer: Max 4d+4d = 9,999+9,999 = 19,998 (5 digits); Min 5d+5d = 10,000+10,000 = 20,000 (> 18,500); Max 5d−5d = 99,999−10,000 = 89,999 (< 91,500)",
            ],
            [
                'name' => '[Board S3] Q35. On a 12-hour clock and calendar (Section 3.7): (a) give 3 clock times with repeating digits like 4:44, (b) give 3 clock times with symmetric/palindromic digits like 12:21, and (c) give 2 palindromic dates like 11/02/2011.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2:22, 3:33, 4:44 (or 11:11); (b) 10:01, 11:11, 12:21 (or 05:50); (c) 01/02/2010 and 02/02/2020 (or 11/02/2011)', true],
                    ['(a) 13:13, 14:14, 15:15; (b) 25:52; (c) 32/13/2020', false],
                    ['(a) 1:00, 2:00, 3:00; (b) 1:23; (c) 15/08/1947', false],
                    ['No palindromic dates exist', false],
                ],
                'solution' => "Step 1: Use valid 12-hour clock times (hours 1–12, minutes 00–59) and valid DD/MM/YYYY palindromes.\nAnswer: (a) 2:22, 3:33, 4:44 (or 11:11); (b) 10:01, 11:11, 12:21 (or 05:50); (c) 01/02/2010 and 02/02/2020 (or 11/02/2011)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Dinesh's Digit Detective Count:\nDinesh writes all whole numbers from 1 to 100 and then from 1 to 1,000, counting how many times he writes the digit '7'.\n(i) How many times does '7' appear in 1–100?\n(ii) How many times does '7' appear in 1–1,000?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 20 times; (ii) 300 times', true],
                    ['(i) 19 times; (ii) 271 times', false],
                    ['(i) 20 times; (ii) 200 times', false],
                    ['(i) 10 times; (ii) 100 times', false],
                ],
                'solution' => "Step 1: 1–100: 10 in units + 10 in tens = 20.\nStep 2: 1–1000: 100 in units + 100 in tens + 100 in hundreds = 300.\nAnswer: (i) 20 times; (ii) 300 times",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Game of 21 & Game of 22:\nTwo classmates play the counting game where players alternate adding 1, 2, or 3 starting from 0.\n(i) If the winning target is 21, which player can guarantee a win and what first number should they say?\n(ii) If the winning target is 22, which player can guarantee a win and what first number should they say?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) First player wins by starting with 1 (then 5, 9, 13, 17, 21); (ii) First player wins by starting with 2 (then 6, 10, 14, 18, 22)', true],
                    ['(i) Second player wins; (ii) Second player wins', false],
                    ['(i) First player starts with 3; (ii) Second player starts with 4', false],
                    ['(i) First player starts with 2; (ii) First player starts with 1', false],
                ],
                'solution' => "Step 1: Target 21 = 4×5 + 1 → Player 1 starts with 1.\nStep 2: Target 22 = 4×5 + 2 → Player 1 starts with 2.\nAnswer: (i) First player wins by starting with 1 (then 5, 9, 13, 17, 21); (ii) First player wins by starting with 2 (then 6, 10, 14, 18, 22)",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Mental Math Target Grid:\nUsing the middle-column numbers {25,000; 400; 13,000; 1,500; 60,000} by addition (each usable multiple times), students form numbers on the sides.\n(i) Verify how 38,800 and 3,400 are formed in the textbook.\n(ii) Show one way to form 28,000 and 63,000.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 38,800 = 25,000 + 400×2 + 13,000 and 3,400 = 1,500×2 + 400; (ii) 28,000 = 25,000 + 1,500×2 and 63,000 = 60,000 + 1,500×2', true],
                    ['(i) 38,800 = 25,000 + 13,000; (ii) 28,000 = 25,000 + 3,000', false],
                    ['(i) 3,400 = 400×8; (ii) 63,000 = 60,000 + 3,000', false],
                    ['None of 28,000 or 63,000 can be formed', false],
                ],
                'solution' => "Step 1: 25,000 + 1,500 + 1,500 = 28,000.\nStep 2: 60,000 + 1,500 + 1,500 = 63,000.\nAnswer: (i) 38,800 = 25,000 + 400×2 + 13,000 and 3,400 = 1,500×2 + 400; (ii) 28,000 = 25,000 + 1,500×2 and 63,000 = 60,000 + 1,500×2",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-3',
            $questionsData
        );
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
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
