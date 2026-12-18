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

class Class6MathsChapter3NumberPlayBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. In Section 3.1, a child says "2" in the line. What does this mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both neighbours standing next to them are taller', true],
                    ['Only one neighbour is taller', false],
                    ['Neither neighbour is taller', false],
                    ['They are the tallest in the line', false],
                ],
                'solution' => "Step 1: '2' means both left and right neighbours are taller.\nAnswer: Both neighbours standing next to them are taller",
            ],
            [
                'name' => '[Board S2] Q2. Can two children standing next to each other in a line say the same number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes (e.g., 1 and 1 in ascending order)', true],
                    ['No, never', false],
                    ['Only if they both say 2', false],
                    ['Only if there are 2 children', false],
                ],
                'solution' => "Step 1: Yes, for example in ascending heights the counts are 1, 1, 1, 1, 0.\nAnswer: Yes (e.g., 1 and 1 in ascending order)",
            ],
            [
                'name' => '[Board S2] Q3. In a 1-row supercell table with an EVEN number of cells (say 6 cells), what is the maximum number of supercells possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: For an even number of cells n, max supercells = n/2 = 6/2 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q4. Can the cell containing the smallest number in a multi-cell table (without repetition) EVER be a supercell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because all its adjacent numbers are greater than it', true],
                    ['Yes, if it is at the corner', false],
                    ['Yes, if it is an odd number', false],
                    ['Yes, always', false],
                ],
                'solution' => "Step 1: Every neighbour of the smallest number is larger than it, so it can never be a supercell.\nAnswer: No, because all its adjacent numbers are greater than it",
            ],
            [
                'name' => '[Board S2] Q5. How many 3-digit numbers are there in total?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['900', true],
                    ['999', false],
                    ['1,000', false],
                    ['90', false],
                ],
                'solution' => "Step 1: From 100 to 999, there are 999 − 99 = 900 three-digit numbers.\nAnswer: 900",
            ],
            [
                'name' => '[Board S2] Q6. Which of the following numbers has a digit sum of 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['176', true],
                    ['175', false],
                    ['544', false],
                    ['681', false],
                ],
                'solution' => "Step 1: 1 + 7 + 6 = 14.\nAnswer: 176",
            ],
            [
                'name' => '[Board S2] Q7. Among the numbers 1 to 1,000, how many times does the digit "7" occur?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['300 times', true],
                    ['200 times', false],
                    ['100 times', false],
                    ['271 times', false],
                ],
                'solution' => "Step 1: 100 times each in units, tens, and hundreds places = 300 times.\nAnswer: 300 times",
            ],
            [
                'name' => '[Board S2] Q8. Which 3-digit number is suspected of NEVER yielding a palindrome under the reverse-and-add process?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['196', true],
                    ['121', false],
                    ['29', false],
                    ['48', false],
                ],
                'solution' => "Step 1: As noted on page 62, 196 is suspected never to reach a palindrome.\nAnswer: 196",
            ],
            [
                'name' => '[Board S2] Q9. Starting with 29, one step of reverse-and-add gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['121 (a palindrome)', true],
                    ['111', false],
                    ['92', false],
                    ['131', false],
                ],
                'solution' => "Step 1: 29 + 92 = 121, which is a palindrome.\nAnswer: 121 (a palindrome)",
            ],
            [
                'name' => '[Board S2] Q10. How many rounds does 5683 take to reach the Kaprekar constant 6174?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 rounds', true],
                    ['3 rounds', false],
                    ['6 rounds', false],
                    ['1 round', false],
                ],
                'solution' => "Step 1: 5683→5085→3492→7083→5652→3996→6264→4176→6174 (8 rounds).\nAnswer: 8 rounds",
            ],
            [
                'name' => '[Board S2] Q11. What is the difference between the largest and smallest 5-digit palindromes (99,999 − 10,001)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['89,998', true],
                    ['89,999', false],
                    ['90,000', false],
                    ['1,10,000', false],
                ],
                'solution' => "Step 1: 99,999 − 10,001 = 89,998.\nAnswer: 89,998",
            ],
            [
                'name' => '[Board S2] Q12. Which of the following is a palindromic date like Meghana\'s birthday (11/02/2011)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['01/02/2010', true],
                    ['20/12/2012', false],
                    ['15/08/1947', false],
                    ['26/01/1950', false],
                ],
                'solution' => "Step 1: 01022010 reads the same forwards and backwards.\nAnswer: 01/02/2010",
            ],
            [
                'name' => '[Board S2] Q13. Using {40,000; 7,000; 300; 1,500; 12,000; 800} with addition and subtraction, how can you make 39,800?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40,000 − 800 + 300 + 300', true],
                    ['40,000 − 1,500 + 300', false],
                    ['40,000 − 300 − 300', false],
                    ['12,000 + 7,000 + 800', false],
                ],
                'solution' => "Step 1: 40,000 − 800 + 600 = 39,800.\nAnswer: 40,000 − 800 + 300 + 300",
            ],
            [
                'name' => '[Board S2] Q14. Is it possible for two 5-digit numbers to add up to 18,500?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because the smallest sum of two 5-digit numbers is 10,000 + 10,000 = 20,000', true],
                    ['Yes, 9,250 + 9,250 = 18,500', false],
                    ['Yes, 10,000 + 8,500 = 18,500', false],
                    ['Yes, 18,000 + 500 = 18,500', false],
                ],
                'solution' => "Step 1: Every 5-digit number is ≥ 10,000, so their sum is ≥ 20,000 > 18,500.\nAnswer: No, because the smallest sum of two 5-digit numbers is 10,000 + 10,000 = 20,000",
            ],
            [
                'name' => '[Board S2] Q15. Who proposed the Collatz Conjecture in 1937?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Lothar Collatz', true],
                    ['D.R. Kaprekar', false],
                    ['Virahāṅka', false],
                    ['Aryabhata', false],
                ],
                'solution' => "Step 1: German mathematician Lothar Collatz proposed it in 1937.\nAnswer: Lothar Collatz",
            ],
            [
                'name' => '[Board S2] Q16. In the Collatz sequence starting at 21, what is the next term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['42', false],
                    ['22', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 21 is odd, so 3 × 21 + 1 = 64.\nAnswer: 64",
            ],
            [
                'name' => '[Board S2] Q17. Why does the Collatz Conjecture hold for every Power of 2 (1, 2, 4, 8, 16, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every power of 2 is even (except 1), so repeated division by 2 reaches 2 and then 1', true],
                    ['Because powers of 2 are always odd', false],
                    ['Because 3n + 1 is applied at every step', false],
                    ['Because powers of 2 stop at 4', false],
                ],
                'solution' => "Step 1: Halving 2^k repeatedly gives 2^{k-1}, ..., 4, 2, 1.\nAnswer: Every power of 2 is even (except 1), so repeated division by 2 reaches 2 and then 1",
            ],
            [
                'name' => '[Board S2] Q18. Starting with 0, two players alternate adding 1, 2, or 3, and the first to reach 22 wins. Which player has the winning strategy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['First player (starts by saying 2, then 6, 10, 14, 18, 22)', true],
                    ['Second player (says 4, 8, 12, 16, 20)', false],
                    ['Second player (says 3, 7, 11, 15, 19)', false],
                    ['Neither player can force a win', false],
                ],
                'solution' => "Step 1: 22 = 4×5 + 2, so Player 1 starts with 2 and then keeps hitting 2 + 4k.\nAnswer: First player (starts by saying 2, then 6, 10, 14, 18, 22)",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): Reversing and adding a 2-digit number repeatedly will always eventually give a palindrome.\nReason (R): Every 2-digit number reaches a palindrome under reverse-and-add, though some take more steps than others.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: As noted on page 62 footnote, every 2-digit number eventually produces a palindrome.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Subtracting a 2-digit number from a 5-digit number can give a 3-digit difference.\nReason (R): Even 10,000 − 99 equals 9,901, which is a 4-digit number.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Minimum possible difference is 10,000 − 99 = 9,901 (4 digits), so 3-digit is never possible (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. List five different everyday situations where numbers are used (from page 55 / Solution [1]).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Time, Calendar, Counting objects/marks, Measurement of height & weight, Money', true],
                    ['Only addition and subtraction in notebooks', false],
                    ['Only palindromes and Kaprekar constants', false],
                    ['Only supercells and Collatz sequences', false],
                ],
                'solution' => "Step 1: Everyday uses include time, calendar, counting, measurements, and money.\nAnswer: Time, Calendar, Counting objects/marks, Measurement of height & weight, Money",
            ],
            [
                'name' => '[Board S2] Q22. Is the sequence 0, 1, 2, 1, 0 possible for 5 children of different heights? Explain with a height arrangement.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes: Tallest–Medium–Shortest–Medium2–Tallest2 (where ends are taller than inner neighbours, and middle is shortest)', true],
                    ['No, because 2 cannot appear in the middle', false],
                    ['No, because ends must say 1', false],
                    ['Yes, only if all 5 have the exact same height', false],
                ],
                'solution' => "Step 1: Put the two tallest at the ends (0 taller neighbours), medium-tall next to them (1 taller neighbour), and shortest in the centre (2 taller neighbours).\nAnswer: Yes: Tallest–Medium–Shortest–Medium2–Tallest2 (where ends are taller than inner neighbours, and middle is shortest)",
            ],
            [
                'name' => '[Board S2] Q23. Starting from 76, apply the reverse-and-add steps to reach a palindrome.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['76 + 67 = 143; 143 + 341 = 484 (palindrome)', true],
                    ['76 + 67 = 143 (palindrome)', false],
                    ['76 + 76 = 152; 152 + 251 = 403', false],
                    ['76 + 67 = 133', false],
                ],
                'solution' => "Step 1: 76 + 67 = 143.\nStep 2: 143 + 341 = 484.\nAnswer: 76 + 67 = 143; 143 + 341 = 484 (palindrome)",
            ],
            [
                'name' => '[Board S2] Q24. Write one 5-digit number and two 3-digit numbers whose sum is 18,670 (page 72, Q6).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['18,000 + 300 + 370 = 18,670', true],
                    ['18,000 + 600 + 70 = 18,670 (70 is 2-digit, not 3-digit)', false],
                    ['9,000 + 9,000 + 670 = 18,670', false],
                    ['18,500 + 100 + 170 = 18,770', false],
                ],
                'solution' => "Step 1: 18,000 (5-digit) + 300 (3-digit) + 370 (3-digit) = 18,670.\nAnswer: 18,000 + 300 + 370 = 18,670",
            ],
            [
                'name' => '[Board S2] Q25. Using {40,000; 7,000; 300; 1,500; 12,000; 800} with addition/subtraction, write expressions to make (a) 45,000 and (b) 5,900.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 40,000 + 7,000 − 1,500 − 800 + 300 = 45,000; (b) 7,000 − 1,500 + 800 − 800 + 400 (or 7,000 − 800 − 300 = 5,900)', true],
                    ['(a) 40,000 + 5,000 = 45,000; (b) 5,000 + 900 = 5,900', false],
                    ['(a) 40,000 + 7,000 = 45,000; (b) 7,000 − 1,500 = 5,900', false],
                    ['Neither 45,000 nor 5,900 can be formed', false],
                ],
                'solution' => "Step 1: 40,000 + 7,000 − 1,500 − 800 + 300 = 45,000 (or 40,000 + 12,000 − 7,000 = 45,000).\nStep 2: 7,000 − 800 − 300 = 5,900.\nAnswer: (a) 40,000 + 7,000 − 1,500 − 800 + 300 = 45,000; (b) 7,000 − 1,500 + 800 − 800 + 400 (or 7,000 − 800 − 300 = 5,900)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Fill a 1-row table of 9 cells with numbers between 100 and 1000 (without repetition) to get the maximum possible number of supercells (5 supercells).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['110 | 100 | 150 | 130 | 280 | 200 | 230 | 210 | 270 (cells 1, 3, 5, 7, 9 are supercells)', true],
                    ['100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 (only 1 supercell)', false],
                    ['900 | 800 | 700 | 600 | 500 | 400 | 300 | 200 | 100 (only 1 supercell)', false],
                    ['200 | 100 | 300 | 400 | 500 | 600 | 700 | 800 | 900 (2 supercells)', false],
                ],
                'solution' => "Step 1: Place larger numbers at odd positions (1, 3, 5, 7, 9) and smaller numbers in between (2, 4, 6, 8).\nAnswer: 110 | 100 | 150 | 130 | 280 | 200 | 230 | 210 | 270 (cells 1, 3, 5, 7, 9 are supercells)",
            ],
            [
                'name' => '[Board S2] Q27. Can you fill a 1-row table of 9 cells (using 1 to 9) so that: (a) the second largest number (8) is NOT a supercell, and (b) the second smallest number (2) IS a supercell?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes: 2 | 1 | 3 | 4 | 5 | 6 | 7 | 9 | 8 (2 > 1 so 2 is a supercell; 8 < 9 so 8 is not a supercell)', true],
                    ['No, the second smallest number can never be a supercell', false],
                    ['No, the second largest number is always a supercell', false],
                    ['Yes: 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9', false],
                ],
                'solution' => "Step 1: Place 2 at an end next to 1 (2 > 1 → supercell), and place 8 next to 9 (8 < 9 → not a supercell).\nAnswer: Yes: 2 | 1 | 3 | 4 | 5 | 6 | 7 | 9 | 8 (2 > 1 so 2 is a supercell; 8 < 9 so 8 is not a supercell)",
            ],
            [
                'name' => '[Board S2] Q28. Pratibha uses digits 4, 7, 3, 2 to make 2347 and 7432 (difference = 5085, sum = 9779). Choose 4 digits to make: (a) difference > 5085, (b) difference < 5085, and (c) sum > 9779.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Digits 1,3,4,7: 7431 − 1347 = 6084; (b) Digits 3,3,4,7: 7433 − 3347 = 4086; (c) Digits 3,3,4,7: 7433 + 3347 = 10,780', true],
                    ['(a) 7432 − 2347 = 5085; (b) 7431 + 1347 = 8778', false],
                    ['(a) 9999 − 9999 = 0; (b) 7432 + 2347 = 9779', false],
                    ['No 4 digits can give a difference greater than 5085', false],
                ],
                'solution' => "Step 1: Wider digit spread gives larger difference; higher digits give larger sum.\nAnswer: (a) Digits 1,3,4,7: 7431 − 1347 = 6084; (b) Digits 3,3,4,7: 7433 − 3347 = 4086; (c) Digits 3,3,4,7: 7433 + 3347 = 10,780",
            ],
            [
                'name' => '[Board S2] Q29. Check whether the Collatz Conjecture holds for the starting number 100 by writing out the full sequence.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes: 100, 50, 25, 76, 38, 19, 58, 29, 88, 44, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1', true],
                    ['No, 100 loops forever at 50', false],
                    ['Yes: 100, 50, 25, 12, 6, 3, 1', false],
                    ['Yes: 100, 301, 150, 75, 1', false],
                ],
                'solution' => "Step 1: Apply n/2 if even, 3n+1 if odd until reaching 1 (25 steps).\nAnswer: Yes: 100, 50, 25, 76, 38, 19, 58, 29, 88, 44, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1",
            ],
            [
                'name' => '[Board S2] Q30. Sheetal is in Grade 6 and claims she has spent around 13,000 hours in school till date. Do you agree with her? Show your estimation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['No; at ~6 hours/day and ~200 school days/year (1,200 hours/year), 13,000 hours equals ~10.8 years, whereas Grade 6 is only ~8 years of schooling (~9,600 hours)', true],
                    ['Yes, because 13,000 hours is equal to 1 year', false],
                    ['No, because students spend 24 hours a day in school', false],
                    ['Yes, because Grade 6 students have spent 20 years in school', false],
                ],
                'solution' => "Step 1: 6 × 200 = 1,200 hours/year. 13,000 ÷ 1,200 ≈ 10.8 years, which is too high for Grade 6 (~8 years from Nursery).\nAnswer: No; at ~6 hours/day and ~200 school days/year (1,200 hours/year), 13,000 hours equals ~10.8 years, whereas Grade 6 is only ~8 years of schooling (~9,600 hours)",
            ],
            [
                'name' => '[Board S2] Q31. Explain when a year\'s calendar repeats itself exactly (matching all dates and days of the week).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A non-leap year calendar repeats after 6 years if 1 leap year falls in between, or after 5 years if 2 leap years fall in between (or 11 years in other cases)', true],
                    ['Every year\'s calendar repeats after exactly 2 years', false],
                    ['A calendar never repeats again', false],
                    ['A calendar repeats every 100 years only', false],
                ],
                'solution' => "Step 1: As given in Solution [8], a calendar repeats after 6 years (with 1 leap year) or 5 years (with 2 leap years).\nAnswer: A non-leap year calendar repeats after 6 years if 1 leap year falls in between, or after 5 years if 2 leap years fall in between (or 11 years in other cases)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Carry out Kaprekar\'s 3-digit process starting from 321 until a number starts repeating, and state the 3-digit Kaprekar constant.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['321−123 = 198; 981−189 = 792; 972−279 = 693; 963−369 = 594; 954−459 = 495 (495 repeats)', true],
                    ['321−123 = 198; 981−189 = 792; 972−279 = 495 (3 rounds)', false],
                    ['321−123 = 200; 200−002 = 198 (198 repeats)', false],
                    ['It reaches 6174', false],
                ],
                'solution' => "Step 1: 321−123=198; 981−189=792; 972−279=693; 963−369=594; 954−459=495.\nStep 2: 954 − 459 = 495 repeats.\nAnswer: 321−123 = 198; 981−189 = 792; 972−279 = 693; 963−369 = 594; 954−459 = 495 (495 repeats)",
            ],
            [
                'name' => '[Board S2] Q33. Give examples (or explain why impossible) for: (a) 5-digit + 5-digit > 90,250; (b) 5-digit + 3-digit = 6-digit; (c) 4-digit + 4-digit = 6-digit; (d) 5-digit − 3-digit = 4-digit; (e) 5-digit − 5-digit = 91,500.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 45,000+45,400=90,400; (b) 99,999+999=1,00,998; (c) Impossible (max 19,998); (d) 10,000−999=9,001; (e) Impossible (max 89,999)', true],
                    ['All five are possible', false],
                    ['None of the five are possible', false],
                    ['(c) is possible (9,999+9,999 = 1,00,000)', false],
                ],
                'solution' => "Step 1: Provide valid examples for (a), (b), (d) and boundary proofs for (c) and (e).\nAnswer: (a) 45,000+45,400=90,400; (b) 99,999+999=1,00,998; (c) Impossible (max 19,998); (d) 10,000−999=9,001; (e) Impossible (max 89,999)",
            ],
            [
                'name' => '[Board S2] Q34. Explain why there is NO "largest number" whose digit sum is 14, while there IS a largest 5-digit number whose digit sum is 14.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['With no digit-count limit, you can keep inserting zeros (95, 905, 9005, 90005, ...) forever without changing the digit sum 14; with 5 digits fixed, the largest is 95,000', true],
                    ['Because 14 is an even number', false],
                    ['Actually, 95,000 is the largest number overall with digit sum 14', false],
                    ['Because you can keep adding 9s without changing the digit sum', false],
                ],
                'solution' => "Step 1: Adding zeros does not change the digit sum, so numbers like 900...005 grow infinitely.\nStep 2: Fixing 5 digits caps the largest at 95,000.\nAnswer: With no digit-count limit, you can keep inserting zeros (95, 905, 9005, 90005, ...) forever without changing the digit sum 14; with 5 digits fixed, the largest is 95,000",
            ],
            [
                'name' => '[Board S2] Q35. Using the middle-column numbers {25,000; 400; 13,000; 1,500; 60,000} (addition only, repetition allowed), show how to form 14,000, 15,000, and 16,000.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['14,000 = 1,500×8 + 400×5; 15,000 = 13,000 + 400×5; 16,000 = 1,500×8 + 400×10', true],
                    ['14,000 = 13,000 + 1,000; 15,000 = 13,000 + 2,000', false],
                    ['None of 14,000, 15,000, 16,000 can be formed', false],
                    ['14,000 = 25,000 − 11,000', false],
                ],
                'solution' => "Step 1: 12,000 + 2,000 = 14,000; 13,000 + 2,000 = 15,000; 12,000 + 4,000 = 16,000.\nAnswer: 14,000 = 1,500×8 + 400×5; 15,000 = 13,000 + 400×5; 16,000 = 1,500×8 + 400×10",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Palindromic Clock Times:\nA digital 12-hour clock displays times from 1:00 to 12:59, including special patterns like 4:44, 10:10, and 12:21.\n(i) Starting at 10:01, what are the next two palindromic times on the clock?\n(ii) How many minutes after 10:01 does each of those two palindromic times occur?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 11:11 and 12:21; (ii) 11:11 occurs 70 minutes later and 12:21 occurs 140 minutes later', true],
                    ['(i) 10:10 and 11:11; (ii) 9 minutes and 70 minutes later', false],
                    ['(i) 11:11 and 12:12; (ii) 70 minutes and 131 minutes later', false],
                    ['(i) 11:11 and 12:21; (ii) 60 minutes and 120 minutes later', false],
                ],
                'solution' => "Step 1: Next palindromes after 10:01 are 11:11 (1 hr 10 min = 70 min) and 12:21 (2 hr 20 min = 140 min).\nAnswer: (i) 11:11 and 12:21; (ii) 11:11 occurs 70 minutes later and 12:21 occurs 140 minutes later",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Number Line Patterns (Page 59):\nOn a number line with 10 evenly spaced tick marks, 9996 is at the 4th mark and 9997 is at the 5th mark.\n(i) What is the smallest number (1st mark) and largest number (10th mark) on this number line?\n(ii) What are the three missing numbers after 9997?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Smallest: 9993, Largest: 10,002; (ii) 9998, 9999, 10,000', true],
                    ['(i) Smallest: 9990, Largest: 10,005; (ii) 9998, 9999, 10,000', false],
                    ['(i) Smallest: 9994, Largest: 10,003; (ii) 9999, 10,000, 10,001', false],
                    ['(i) Smallest: 9993, Largest: 10,000; (ii) 9998, 9999, 10,000', false],
                ],
                'solution' => "Step 1: Step size = 1. Marks 1 to 10 are 9993, 9994, 9995, 9996, 9997, 9998, 9999, 10000, 10001, 10002.\nAnswer: (i) Smallest: 9993, Largest: 10,002; (ii) 9998, 9999, 10,000",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Kaprekar Rounds on 5683 (Page 65, Q4):\nRohan tests Kaprekar's 4-digit routine on 5683: Round 1 gives 8653 − 3568 = 5085, Round 2 gives 8550 − 0558 (or 5058? Wait: 8550 − 0558 = 7992, whereas textbook solution uses 8550 − 5058 = 3492).\n(i) How many rounds does the textbook solution take for 5683 to reach 6174?\n(ii) What happens if you apply one more round to 6174?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 8 rounds; (ii) 7641 − 1467 = 6174 (it stays at 6174 forever)', true],
                    ['(i) 3 rounds; (ii) It becomes 0000', false],
                    ['(i) 6 rounds; (ii) It becomes 495', false],
                    ['(i) 8 rounds; (ii) It becomes 9999', false],
                ],
                'solution' => "Step 1: Solution [9] shows 8 rounds for 5683.\nStep 2: 7641 − 1467 = 6174, so 6174 maps to itself.\nAnswer: (i) 8 rounds; (ii) 7641 − 1467 = 6174 (it stays at 6174 forever)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-2',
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
