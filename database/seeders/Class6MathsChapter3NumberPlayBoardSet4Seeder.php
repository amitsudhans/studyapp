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

class Class6MathsChapter3NumberPlayBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. In Section 3.1, a child says "0" in the line of children. What does "0" mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Neither of the children standing next to them is taller', true],
                    ['Both neighbours are taller', false],
                    ['They are the shortest child in the line', false],
                    ['They have no neighbours at all', false],
                ],
                'solution' => "Step 1: Saying '0' means 0 taller neighbours next to them.\nAnswer: Neither of the children standing next to them is taller",
            ],
            [
                'name' => '[Board S4] Q2. In a 1-row supercell table of 8 cells (even number of cells, no repetition), what is the maximum number of supercells?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['3', false],
                    ['8', false],
                ],
                'solution' => "Step 1: For even n = 8, max supercells = 8 / 2 = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q3. In the 3×3 supercell grid on page 72, which number is initially the ONLY supercell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['62,871', true],
                    ['50,319', false],
                    ['45,306', false],
                    ['39,344', false],
                ],
                'solution' => "Step 1: 62,871 in the centre is greater than all four neighbours and all other cells.\nAnswer: 62,871",
            ],
            [
                'name' => '[Board S4] Q4. On the number line (page 59, Q(d)), two consecutive marks are 86,705 and 87,705. What is the step size between adjacent marks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,000', true],
                    ['100', false],
                    ['500', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 87,705 − 86,705 = 1,000.\nAnswer: 1,000",
            ],
            [
                'name' => '[Board S4] Q5. How many 5-digit numbers are there in total (from 10,000 to 99,999)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90,000', true],
                    ['9,000', false],
                    ['99,999', false],
                    ['1,00,000', false],
                ],
                'solution' => "Step 1: 99,999 − 9,999 = 90,000.\nAnswer: 90,000",
            ],
            [
                'name' => '[Board S4] Q6. Which 2-digit number has a digit sum of 14 and is the smallest such counting number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['59', true],
                    ['68', false],
                    ['77', false],
                    ['95', false],
                ],
                'solution' => "Step 1: 5 + 9 = 14; 59 is smaller than 68, 77, 86, 95.\nAnswer: 59",
            ],
            [
                'name' => '[Board S4] Q7. What is the digit sum of every 3-digit number with consecutive ascending digits?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A multiple of 3 (6, 9, 12, 15, 18, 21, 24)', true],
                    ['A multiple of 5', false],
                    ['Always an odd number', false],
                    ['Always 14', false],
                ],
                'solution' => "Step 1: (d−1) + d + (d+1) = 3d, always a multiple of 3.\nAnswer: A multiple of 3 (6, 9, 12, 15, 18, 21, 24)",
            ],
            [
                'name' => '[Board S4] Q8. How many times does the digit "7" occur in the hundreds place among 1–1,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 times (700 to 799)', true],
                    ['10 times', false],
                    ['20 times', false],
                    ['99 times', false],
                ],
                'solution' => "Step 1: All 100 numbers from 700 to 799 have 7 in the hundreds place.\nAnswer: 100 times (700 to 799)",
            ],
            [
                'name' => '[Board S4] Q9. Which of the following is NOT a palindrome?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['132', true],
                    ['363', false],
                    ['484', false],
                    ['575', false],
                ],
                'solution' => "Step 1: 132 reversed is 231 ≠ 132.\nAnswer: 132",
            ],
            [
                'name' => '[Board S4] Q10. In the 5-digit palindrome 12,421, why must the units digit be 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It must be odd, and 4 times the units digit (hundreds digit) must be ≤ 9, leaving only 1', true],
                    ['Because 1 is the only odd digit', false],
                    ['Because 2 is half of 1', false],
                    ['Because 12,421 ends in 0', false],
                ],
                'solution' => "Step 1: If u = 3, h = 4×3 = 12 (not a single digit). So u = 1 is the only odd digit possible.\nAnswer: It must be odd, and 4 times the units digit (hundreds digit) must be ≤ 9, leaving only 1",
            ],
            [
                'name' => '[Board S4] Q11. D.R. Kaprekar was a mathematics teacher in Devlali, in which Indian state?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Maharashtra', true],
                    ['Gujarat', false],
                    ['Nagaland', false],
                    ['Karnataka', false],
                ],
                'solution' => "Step 1: D.R. Kaprekar taught in Devlali, Maharashtra (page 62).\nAnswer: Maharashtra",
            ],
            [
                'name' => '[Board S4] Q12. In Kaprekar\'s process, if you reach 6174 and perform one more step (7641 − 1467), what do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6174', true],
                    ['495', false],
                    ['4176', false],
                    ['0000', false],
                ],
                'solution' => "Step 1: 7641 − 1467 = 6174.\nAnswer: 6174",
            ],
            [
                'name' => '[Board S4] Q13. Using digits 4, 7, 3, 2, what is the difference between the largest and smallest 4-digit numbers formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5,085', true],
                    ['9,779', false],
                    ['4,086', false],
                    ['6,084', false],
                ],
                'solution' => "Step 1: 7432 − 2347 = 5085.\nAnswer: 5,085",
            ],
            [
                'name' => '[Board S4] Q14. A non-leap year calendar repeats after 6 years if how many leap years are included in those 6 years?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 leap year', true],
                    ['2 leap years', false],
                    ['0 leap years', false],
                    ['3 leap years', false],
                ],
                'solution' => "Step 1: With 1 leap year in 6 years, total odd days = 5×1 + 1×2 = 7 (divisible by 7), so it repeats after 6 years.\nAnswer: 1 leap year",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following is NEVER true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4-digit number + 2-digit number gives a 6-digit number', true],
                    ['5-digit number + 5-digit number gives a 5-digit number', false],
                    ['4-digit number + 2-digit number gives a 4-digit number', false],
                    ['5-digit number − 5-digit number gives a 5-digit number', false],
                ],
                'solution' => "Step 1: Max 4d + 2d = 9,999 + 99 = 10,098 (5 digits), never 6 digits.\nAnswer: 4-digit number + 2-digit number gives a 6-digit number",
            ],
            [
                'name' => '[Board S4] Q16. What is the quick sum of the circular pattern (Fig. (f), page 68) containing one 1000, four 500s, eight 250s, and sixteen 125s?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,000', true],
                    ['4,000', false],
                    ['5,000', false],
                    ['8,000', false],
                ],
                'solution' => "Step 1: 1000 + 2000 + 2000 + 2000 = 7,000.\nAnswer: 7,000",
            ],
            [
                'name' => '[Board S4] Q17. In the Collatz sequence starting at 19, what are the next two terms?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['58, 29', true],
                    ['57, 28', false],
                    ['38, 19', false],
                    ['60, 30', false],
                ],
                'solution' => "Step 1: 19 is odd → 3×19 + 1 = 58. 58 is even → 58 ÷ 2 = 29.\nAnswer: 58, 29",
            ],
            [
                'name' => '[Board S4] Q18. What is the estimated distance between Gandhinagar (Gujarat) and Kohima (Nagaland) in Solution [11]?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 2,500 km', true],
                    ['About 250 km', false],
                    ['About 25,000 km', false],
                    ['About 50 km', false],
                ],
                'solution' => "Step 1: Solution [11] gives an estimate of ~2,500 km across India.\nAnswer: About 2,500 km",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): The number 1,000 cannot be formed by adding numbers from {25,000; 400; 13,000; 1,500; 60,000}.\nReason (R): The only number smaller than 1,000 in the list is 400, and 1,000 is not a multiple of 400.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: 400×2 = 800 and 400×3 = 1,200, skipping 1,000.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): Every 5-digit number minus a 5-digit number gives a 4-digit number.\nReason (R): For example, 50,999 − 50,000 = 999 (3 digits) and 80,000 − 10,000 = 70,000 (5 digits).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 5-digit minus 5-digit can have 1 to 5 digits (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Can you fill a supercell table without repeating numbers so that there are ZERO supercells? Why or why not?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because whichever cell holds the greatest number will be larger than all its neighbours and thus a supercell', true],
                    ['Yes, by sorting numbers from smallest to largest', false],
                    ['Yes, by putting the smallest number in the middle', false],
                    ['No, because every cell is a supercell', false],
                ],
                'solution' => "Step 1: With distinct numbers, the maximum value always beats all adjacent cells.\nAnswer: No, because whichever cell holds the greatest number will be larger than all its neighbours and thus a supercell",
            ],
            [
                'name' => '[Board S4] Q22. Write four 3-digit numbers whose digit sum is 14.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['176, 545, 248, 653 (all have digit sum 14)', true],
                    ['176, 545, 248, 654', false],
                    ['100, 200, 300, 400', false],
                    ['68, 59, 77, 86 (these are 2-digit numbers)', false],
                ],
                'solution' => "Step 1: 1+7+6=14, 5+4+5=14, 2+4+8=14, 6+5+3=14.\nAnswer: 176, 545, 248, 653 (all have digit sum 14)",
            ],
            [
                'name' => '[Board S4] Q23. Starting from 29, apply reverse-and-add to obtain a palindrome.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['29 + 92 = 121 (palindrome in 1 step)', true],
                    ['29 + 92 = 111', false],
                    ['29 + 29 = 58', false],
                    ['29 + 92 = 121; 121 + 121 = 242', false],
                ],
                'solution' => "Step 1: 29 + 92 = 121.\nAnswer: 29 + 92 = 121 (palindrome in 1 step)",
            ],
            [
                'name' => '[Board S4] Q24. Find the sum and difference of the smallest and largest 5-digit palindromes.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Sum = 1,10,000; Difference = 89,998', true],
                    ['Sum = 1,00,000; Difference = 90,000', false],
                    ['Sum = 1,09,999; Difference = 89,999', false],
                    ['Sum = 1,10,000; Difference = 89,999', false],
                ],
                'solution' => "Step 1: 10,001 + 99,999 = 1,10,000; 99,999 − 10,001 = 89,998.\nAnswer: Sum = 1,10,000; Difference = 89,998",
            ],
            [
                'name' => '[Board S4] Q25. Write the Collatz sequence starting at 12.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12, 6, 3, 10, 5, 16, 8, 4, 2, 1', true],
                    ['12, 6, 3, 9, 28, 14, 7, 1', false],
                    ['12, 6, 3, 10, 5, 15, 1', false],
                    ['12, 24, 12, 6, 3, 1', false],
                ],
                'solution' => "Step 1: 12→6→3→10→5→16→8→4→2→1.\nAnswer: 12, 6, 3, 10, 5, 16, 8, 4, 2, 1",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. In a 1-row table (page 57, Q2): 5346 | [ ] | 1000 | 1258 | [ ] | [ ] | [ ] | 9635 | [ ], where ONLY the 2nd, 4th, and 9th cells are coloured as supercells, give a valid 4-digit completion.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5346 | 5347 | 1000 | 1258 | 1100 | 1200 | 1300 | 9635 | 9636 (Wait: 1300 > 1200 so 1300 < 9635; 5347 > 5346 & 1000; 1258 > 1000 & 1100; 9636 > 9635)', true],
                    ['5346 | 5000 | 1000 | 1258 | 2000 | 1200 | 1300 | 9635 | 9000', false],
                    ['5346 | 5347 | 6000 | 1258 | 1100 | 1200 | 1300 | 9635 | 9636', false],
                    ['No 4-digit numbers can satisfy the coloured cells', false],
                ],
                'solution' => "Step 1: Check each coloured cell beats its neighbours and uncoloured cells do not.\nAnswer: 5346 | 5347 | 1000 | 1258 | 1100 | 1200 | 1300 | 9635 | 9636 (Wait: 1300 > 1200 so 1300 < 9635; 5347 > 5346 & 1000; 1258 > 1000 & 1100; 9636 > 9635)",
            ],
            [
                'name' => '[Board S4] Q27. Explain why the digit sums of 123, 234, ..., 789 are multiples of 3, and state whether this 3-digit consecutive-digit pattern can continue past 789.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The three consecutive digits are (d−1), d, (d+1) whose sum is 3d (multiple of 3); it stops at 789 because 89(10) is not a 3-digit number', true],
                    ['It continues indefinitely to 890, 901, ... with consecutive digits', false],
                    ['The sums are multiples of 9, not 3', false],
                    ['It stops at 567', false],
                ],
                'solution' => "Step 1: (d−1) + d + (d+1) = 3d.\nStep 2: After 789, the next digit after 9 would be 10 (two digits), so it stops at 789.\nAnswer: The three consecutive digits are (d−1), d, (d+1) whose sum is 3d (multiple of 3); it stops at 789 because 89(10) is not a 3-digit number",
            ],
            [
                'name' => '[Board S4] Q28. Write the Collatz sequence starting at 28 and explain why the Collatz rule turns every odd number into an even number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['28, 14, 7, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1; 3×(odd) is odd, and odd + 1 is always even', true],
                    ['28, 14, 7, 21, 64, 32, 16, 8, 4, 2, 1; 3×(odd) + 1 is odd', false],
                    ['28, 14, 7, 1', false],
                    ['3×(odd) + 1 is always a prime number', false],
                ],
                'solution' => "Step 1: Sequence: 28, 14, 7, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1.\nStep 2: 3 × odd = odd; odd + 1 = even, so it can immediately be halved.\nAnswer: 28, 14, 7, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1; 3×(odd) is odd, and odd + 1 is always even",
            ],
            [
                'name' => '[Board S4] Q29. Give three examples of 5-digit additions/subtractions: (a) 5-digit + 5-digit > 90,250, (b) 5-digit + 3-digit = 6-digit, and (c) 5-digit + 5-digit = 6-digit.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 45,000 + 45,400 = 90,400; (b) 99,999 + 999 = 1,00,998; (c) 60,000 + 40,000 = 1,00,000', true],
                    ['(a) 10,000 + 10,000 = 20,000; (b) 10,000 + 100 = 10,100; (c) 20,000 + 20,000 = 40,000', false],
                    ['(b) is impossible', false],
                    ['(c) is impossible', false],
                ],
                'solution' => "Step 1: Provide valid 5-digit/3-digit examples meeting each target.\nAnswer: (a) 45,000 + 45,400 = 90,400; (b) 99,999 + 999 = 1,00,998; (c) 60,000 + 40,000 = 1,00,000",
            ],
            [
                'name' => '[Board S4] Q30. Roshan wants to buy milk and 3 types of fruit for fruit custard for 5 people, estimating ₹100. Discuss when his estimate is reasonable and when it is not.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Reasonable with small servings and 1 inexpensive fruit of each type; not reasonable with costly fruits or large servings', true],
                    ['Always impossible because milk alone costs ₹1,000', false],
                    ['Always exact to the last paisa', false],
                    ['He needs at least ₹10,000', false],
                ],
                'solution' => "Step 1: As in Solution [11], ₹100 works for modest quantities/inexpensive fruits, but not for costly fruits or large quantities.\nAnswer: Reasonable with small servings and 1 inexpensive fruit of each type; not reasonable with costly fruits or large servings",
            ],
            [
                'name' => '[Board S4] Q31. Explain how to find the quick sum of Fig. (a) (page 67): twelve 40s and ten 50s arranged symmetrically, without adding one by one.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Group identical numbers: 12 × 40 = 480 and 10 × 50 = 500; Total = 480 + 500 = 980', true],
                    ['Group as 10 × 40 + 12 × 50 = 1,000', false],
                    ['Add 40 + 50 = 90 and multiply by 10 = 900', false],
                    ['There are 22 × 45 = 990', false],
                ],
                'solution' => "Step 1: Count 40s (4+4+4 = 12) and 50s (5+5 = 10).\nStep 2: 12×40 + 10×50 = 480 + 500 = 980.\nAnswer: Group identical numbers: 12 × 40 = 480 and 10 × 50 = 500; Total = 480 + 500 = 980",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Explore the height-neighbour game (Section 3.1) for 5 children of different heights: (a) Can they stand so 4 say "1" and 1 says "0"? (b) Can all 5 say "1"? (c) Can they say "0, 1, 2, 1, 0"? (d) What is the maximum number who can say "2"?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Yes (ascending order: 1,1,1,1,0); (b) No (tallest says 0); (c) Yes (ends tallest, middle shortest); (d) Maximum 2 children (0,2,0,2,0)', true],
                    ['(a) No; (b) Yes; (c) No; (d) Maximum 3 children', false],
                    ['(a) Yes; (b) Yes; (c) Yes; (d) Maximum 4 children', false],
                    ['(a) No; (b) No; (c) No; (d) Maximum 1 child', false],
                ],
                'solution' => "Step 1: (a) Ascending heights → 1,1,1,1,0. (b) Tallest has 0 taller neighbours. (c) Ends tallest, middle shortest → 0,1,2,1,0. (d) At most 2 can say '2'.\nAnswer: (a) Yes (ascending order: 1,1,1,1,0); (b) No (tallest says 0); (c) Yes (ends tallest, middle shortest); (d) Maximum 2 children (0,2,0,2,0)",
            ],
            [
                'name' => '[Board S4] Q33. Complete the table of counts of n-digit numbers (1-digit to 5-digit) and explain how each count is 9 times a power of 10.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1-digit: 9; 2-digit: 90; 3-digit: 900; 4-digit: 9,000; 5-digit: 90,000 (each next digit-length multiplies the count by 10, because the first digit has 9 choices 1–9 and each remaining digit has 10 choices 0–9)', true],
                    ['1-digit: 10; 2-digit: 100; 3-digit: 1,000; 4-digit: 10,000; 5-digit: 1,00,000', false],
                    ['1-digit: 9; 2-digit: 99; 3-digit: 999; 4-digit: 9,999; 5-digit: 99,999', false],
                    ['All counts are equal to 90', false],
                ],
                'solution' => "Step 1: 9, 90, 900, 9,000, 90,000.\nStep 2: First digit cannot be 0 (9 choices), remaining n−1 digits have 10 choices each.\nAnswer: 1-digit: 9; 2-digit: 90; 3-digit: 900; 4-digit: 9,000; 5-digit: 90,000 (each next digit-length multiplies the count by 10, because the first digit has 9 choices 1–9 and each remaining digit has 10 choices 0–9)",
            ],
            [
                'name' => '[Board S4] Q34. Explain the winning strategy for Game #1 (first to 21, adding 1–3) and Game #2 (first to 99, adding 1–10), and explain the general idea behind both strategies.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['In Game #1, group moves in 4s (1+3): Player 1 says 1, then 5, 9, 13, 17, 21. In Game #2, group moves in 11s (1+10): Player 2 says 11, 22, ..., 99. Strategy: control remainders so opponent cannot prevent you reaching the target', true],
                    ['Always add the largest number (3 or 10) at every turn regardless of the opponent', false],
                    ['Always add 1 at every turn', false],
                    ['Winning depends purely on luck with no mathematical strategy', false],
                ],
                'solution' => "Step 1: For max step M, the invariant sum is M+1 (4 in Game #1, 11 in Game #2).\nStep 2: Work backwards from target (21→17→13→9→5→1; 99→88→...→11).\nAnswer: In Game #1, group moves in 4s (1+3): Player 1 says 1, then 5, 9, 13, 17, 21. In Game #2, group moves in 11s (1+10): Player 2 says 11, 22, ..., 99. Strategy: control remainders so opponent cannot prevent you reaching the target",
            ],
            [
                'name' => '[Board S4] Q35. Explain how to compute the number of occurrences of the digit "7" among 1–100 (20 times) and among 1–1,000 (300 times) systematically by place value.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['In 1–100: 10 times in units place + 10 times in tens place = 20. In 1–1000: 100 times in units place + 100 times in tens place + 100 times in hundreds place = 300', true],
                    ['In 1–100: 19; In 1–1000: 271 (because 777 is counted once)', false],
                    ['In 1–100: 10; In 1–1000: 100', false],
                    ['In 1–100: 21; In 1–1000: 301', false],
                ],
                'solution' => "Step 1: Treating 00 to 99 (100 numbers, 2 digits each = 200 digits), each digit 0–9 appears 200/10 = 20 times.\nStep 2: Treating 000 to 999 (1000 numbers, 3 digits each = 3000 digits), each digit appears 3000/10 = 300 times.\nAnswer: In 1–100: 10 times in units place + 10 times in tens place = 20. In 1–1000: 100 times in units place + 100 times in tens place + 100 times in hundreds place = 300",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Pratibha's 4-Digit Game:\nPratibha uses digits 4, 7, 3, 2 to form the smallest (2,347) and largest (7,432) 4-digit numbers.\n(i) Find their difference and sum.\n(ii) Choose 4 digits to make the difference LESS than 5,085 and the sum GREATER than 9,779.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Difference = 5,085, Sum = 9,779; (ii) Digits 3, 3, 4, 7 give 7,433 − 3,347 = 4,086 (< 5,085) and 7,433 + 3,347 = 10,780 (> 9,779)', true],
                    ['(i) Difference = 9,779, Sum = 5,085; (ii) Impossible', false],
                    ['(i) Difference = 5,085, Sum = 9,779; (ii) Digits 1, 3, 4, 7 give sum > 9,779', false],
                    ['(i) Difference = 4,086, Sum = 10,780', false],
                ],
                'solution' => "Step 1: 7432−2347 = 5085; 7432+2347 = 9779.\nStep 2: Using 3,3,4,7 gives 7433−3347 = 4086 and 7433+3347 = 10780.\nAnswer: (i) Difference = 5,085, Sum = 9,779; (ii) Digits 3, 3, 4, 7 give 7,433 − 3,347 = 4,086 (< 5,085) and 7,433 + 3,347 = 10,780 (> 9,779)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — 2D Supercell Table with Digits 1, 0, 6, 3, 9:\nStudents fill a 4×4 grid using 5-digit numbers made from the digits 1, 0, 6, 3, 9 (Solution [4]).\n(i) What is the biggest 5-digit number that can be formed with these five digits?\n(ii) What is the smallest 5-digit even number that can be formed with these five digits?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 96,310; (ii) 10,396', true],
                    ['(i) 96,301; (ii) 10,369', false],
                    ['(i) 96,310; (ii) 01,396', false],
                    ['(i) 69,310; (ii) 10,639', false],
                ],
                'solution' => "Step 1: Descending order gives 96,310.\nStep 2: Smallest 5-digit cannot start with 0, so starts with 1,0,3,9 and ends in even digit 6 → 10,396.\nAnswer: (i) 96,310; (ii) 10,396",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Collatz Conjecture on Powers of 2:\nRecall Powers of 2 (1, 2, 4, 8, 16, 32, 64, 128, 256, ...).\n(i) Write the Collatz sequence starting from 256 (which is 2^8).\n(ii) Why does the Collatz Conjecture hold for EVERY Power of 2?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 256, 128, 64, 32, 16, 8, 4, 2, 1; (ii) Every power of 2 is even (above 1), so dividing by 2 repeatedly reduces it step-by-step down to 2 and then 1', true],
                    ['(i) 256, 769, ...; (ii) Because 3n + 1 is used on powers of 2', false],
                    ['(i) 256, 128, 64, 32, 16, 8, 4, 2; (ii) It stops at 2', false],
                    ['(i) 256, 64, 16, 4, 1', false],
                ],
                'solution' => "Step 1: 2^8 → 2^7 → 2^6 → ... → 2^1 → 1.\nStep 2: Dividing a power of 2 by 2 always gives the next smaller power of 2 until 1.\nAnswer: (i) 256, 128, 64, 32, 16, 8, 4, 2, 1; (ii) Every power of 2 is even (above 1), so dividing by 2 repeatedly reduces it step-by-step down to 2 and then 1",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-4',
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
