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

class Class6MathsChapter3NumberPlayBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. In Section 3.1, children stand in a line and each says the number of taller neighbours next to them. What is the maximum number a child standing at either end of the line can say?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: A child at the end has only 1 neighbour, so they can say at most 1 (never 2).\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q2. If 5 children standing in a line are all of the exact same height, what number does each child say?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['5', false],
                ],
                'solution' => "Step 1: None of their neighbours are taller than them, so every child says 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S1] Q3. In a supercell table, when is a cell coloured as a supercell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['When the number in it is larger than all of its neighbouring cells', true],
                    ['When the number in it is smaller than all of its neighbouring cells', false],
                    ['When the number in it is even', false],
                    ['When the number in it is a 2-digit number', false],
                ],
                'solution' => "Step 1: A cell is a supercell if its value is strictly greater than all its adjacent/neighbouring cells.\nAnswer: When the number in it is larger than all of its neighbouring cells",
            ],
            [
                'name' => '[Board S1] Q4. How many supercells are there in the row: 6828, 670, 9435, 3780, 3708, 7308, 8000, 5583, 52?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 (6828, 9435, and 8000)', true],
                    ['2 (9435 and 8000)', false],
                    ['4 (6828, 9435, 7308, 8000)', false],
                    ['1 (9435 only)', false],
                ],
                'solution' => "Step 1: 6828 > 670; 9435 > 670 & 3780; 8000 > 7308 & 5583.\nAnswer: 3 (6828, 9435, and 8000)",
            ],
            [
                'name' => '[Board S1] Q5. What is the maximum number of supercells possible in a 1-row table with 9 cells (without repeating numbers)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['9', false],
                ],
                'solution' => "Step 1: For an odd number of cells n, the maximum is (n+1)/2 = (9+1)/2 = 5 (cells 1, 3, 5, 7, 9).\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q6. How many 4-digit numbers exist in total?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,000', true],
                    ['900', false],
                    ['90,000', false],
                    ['9,999', false],
                ],
                'solution' => "Step 1: From 1000 to 9999, there are 9999 − 999 = 9,000 four-digit numbers.\nAnswer: 9,000",
            ],
            [
                'name' => '[Board S1] Q7. What is the smallest counting number whose digit sum is 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['59', true],
                    ['68', false],
                    ['149', false],
                    ['95', false],
                ],
                'solution' => "Step 1: To minimize digits, use 2 digits with the largest possible units digit (9): 5 + 9 = 14 → 59.\nAnswer: 59",
            ],
            [
                'name' => '[Board S1] Q8. What is the largest 5-digit number whose digit sum is 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['95,000', true],
                    ['99,000', false],
                    ['59,000', false],
                    ['94,100', false],
                ],
                'solution' => "Step 1: Put the largest possible digits at the left: 9, then 5, then zeros → 95,000.\nAnswer: 95,000",
            ],
            [
                'name' => '[Board S1] Q9. Among the numbers 1 to 100, how many times does the digit "7" occur?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 times', true],
                    ['19 times', false],
                    ['10 times', false],
                    ['21 times', false],
                ],
                'solution' => "Step 1: 10 times in the units place (7, 17, ..., 97) and 10 times in the tens place (70..79) = 20 times.\nAnswer: 20 times",
            ],
            [
                'name' => '[Board S1] Q10. Which of the following numbers is a palindrome?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['848', true],
                    ['846', false],
                    ['123', false],
                    ['480', false],
                ],
                'solution' => "Step 1: A palindrome reads the same forwards and backwards: 848 reversed is 848.\nAnswer: 848",
            ],
            [
                'name' => '[Board S1] Q11. How many 3-digit palindromes can be formed using only the digits 1, 2, and 3 (repetition allowed)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['3', false],
                    ['27', false],
                ],
                'solution' => "Step 1: 3 choices for the outer digit (1, 2, 3) × 3 choices for the middle digit = 9 palindromes.\nAnswer: 9",
            ],
            [
                'name' => '[Board S1] Q12. What is the 4-digit Kaprekar constant discovered by D.R. Kaprekar in 1949?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6174', true],
                    ['495', false],
                    ['1949', false],
                    ['9999', false],
                ],
                'solution' => "Step 1: Repeatedly subtracting smallest from largest 4-digit rearrangement always reaches 6174.\nAnswer: 6174",
            ],
            [
                'name' => '[Board S1] Q13. If you apply Kaprekar\'s largest-minus-smallest process to 3-digit numbers (with at least two different digits), which number starts repeating?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['495', true],
                    ['6174', false],
                    ['198', false],
                    ['999', false],
                ],
                'solution' => "Step 1: 954 − 459 = 495, which repeats forever.\nAnswer: 495",
            ],
            [
                'name' => '[Board S1] Q14. What is the sum of the smallest and largest 5-digit palindromes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,10,000', true],
                    ['1,00,000', false],
                    ['89,998', false],
                    ['1,09,999', false],
                ],
                'solution' => "Step 1: Smallest = 10,001; Largest = 99,999. Sum = 10,001 + 99,999 = 1,10,000.\nAnswer: 1,10,000",
            ],
            [
                'name' => '[Board S1] Q15. If the time on a 12-hour clock is 10:01, how many minutes later will it show the next palindromic time?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70 minutes (at 11:11)', true],
                    ['60 minutes (at 11:01)', false],
                    ['140 minutes (at 12:21)', false],
                    ['10 minutes (at 10:11)', false],
                ],
                'solution' => "Step 1: Next palindromic time after 10:01 is 11:11, which is 1 hr 10 min = 70 minutes later.\nAnswer: 70 minutes (at 11:11)",
            ],
            [
                'name' => '[Board S1] Q16. In the Collatz Conjecture, if the current number is odd (say n), what is the next number in the sequence?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3n + 1', true],
                    ['n / 2', false],
                    ['2n + 1', false],
                    ['n − 1', false],
                ],
                'solution' => "Step 1: Collatz rule: if even, halve it (n/2); if odd, multiply by 3 and add 1 (3n + 1).\nAnswer: 3n + 1",
            ],
            [
                'name' => '[Board S1] Q17. In the Collatz sequence starting at 12 (12, 6, 3, 10, 5, 16, 8, 4, 2, 1), what number comes immediately after 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['6', false],
                    ['9', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 3 is odd, so 3 × 3 + 1 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S1] Q18. What is the skill of thinking about and formulating set procedures to use numbers for patterns, puzzles, and games called in the chapter Summary?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Computational thinking', true],
                    ['Geometrical drawing', false],
                    ['Protractor reading', false],
                    ['Calendar guessing', false],
                ],
                'solution' => "Step 1: The Summary defines this as 'computational thinking'.\nAnswer: Computational thinking",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): In any supercell table with distinct numbers, there is always at least one supercell.\nReason (R): The cell containing the largest number in the table is greater than all its neighbours, so it is always a supercell.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: The greatest number is larger than every other number in the table, hence larger than all its neighbours.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): Adding a 4-digit number and a 4-digit number can give a 6-digit sum.\nReason (R): Even the sum of the two greatest 4-digit numbers (9,999 + 9,999) is 19,998, which has only 5 digits.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 9999 + 9999 = 19,998 (5 digits), so a 6-digit sum is never possible (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. For a group of 5 children of different heights standing in a line, is the sequence of taller-neighbour counts "1, 1, 1, 1, 1" possible? Why or why not?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because the tallest child in the group has no taller neighbour and must say 0', true],
                    ['Yes, if they stand in ascending order of height', false],
                    ['Yes, if the shortest child stands in the middle', false],
                    ['No, because every child must say 2', false],
                ],
                'solution' => "Step 1: The tallest child has zero taller neighbours, so at least one child must say 0.\nAnswer: No, because the tallest child in the group has no taller neighbour and must say 0",
            ],
            [
                'name' => '[Board S1] Q22. How many 2-digit, 3-digit, and 5-digit numbers are there in all?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2-digit: 90; 3-digit: 900; 5-digit: 90,000', true],
                    ['2-digit: 99; 3-digit: 999; 5-digit: 99,999', false],
                    ['2-digit: 89; 3-digit: 899; 5-digit: 89,999', false],
                    ['2-digit: 100; 3-digit: 1,000; 5-digit: 1,00,000', false],
                ],
                'solution' => "Step 1: 90 two-digit (10–99), 900 three-digit (100–999), 90,000 five-digit (10,000–99,999).\nAnswer: 2-digit: 90; 3-digit: 900; 5-digit: 90,000",
            ],
            [
                'name' => '[Board S1] Q23. Starting with the 2-digit number 48, apply the reverse-and-add steps until you get a palindrome.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48 + 84 = 132; 132 + 231 = 363 (palindrome)', true],
                    ['48 + 84 = 132 (already a palindrome)', false],
                    ['48 + 48 = 96; 96 + 69 = 165', false],
                    ['48 + 84 = 122; 122 + 221 = 343', false],
                ],
                'solution' => "Step 1: 48 + 84 = 132.\nStep 2: 132 + 231 = 363 (palindrome).\nAnswer: 48 + 84 = 132; 132 + 231 = 363 (palindrome)",
            ],
            [
                'name' => '[Board S1] Q24. Write the 5-digit palindrome from the "Puzzle time" on page 62: "I am an odd 5-digit palindrome; my tens (t) digit is double my units (u) digit; my hundreds (h) digit is double my tens (t) digit."',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12,421 (Twelve thousand four hundred twenty-one)', true],
                    ['36,863', false],
                    ['24,842', false],
                    ['14,241', false],
                ],
                'solution' => "Step 1: u must be odd; since h = 4u ≤ 9, u can only be 1 (if u=3, h=12 impossible). Thus t=2, h=4 → 12,421.\nAnswer: 12,421 (Twelve thousand four hundred twenty-one)",
            ],
            [
                'name' => '[Board S1] Q25. Using the middle-column numbers {25,000; 400; 13,000; 1,500; 60,000} by addition (each usable multiple times), explain why 1,000 cannot be made.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['The only number smaller than 1,000 is 400, and 1,000 is not a multiple of 400 (400+400 = 800, 400+400+400 = 1,200)', true],
                    ['Because 1,000 is an odd number', false],
                    ['Because 60,000 cannot be divided by 1,000', false],
                    ['Because 400 + 600 = 1,000 is allowed', false],
                ],
                'solution' => "Step 1: Only 400 is less than 1,000, and multiples of 400 skip 1,000 (800, 1,200).\nAnswer: The only number smaller than 1,000 is 400, and 1,000 is not a multiple of 400 (400+400 = 800, 400+400+400 = 1,200)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Arrange 5 children of different heights in a line so that: (a) four say "1" and one says "0", and (b) the maximum possible number of children say "2".',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Ascending order of height (1, 1, 1, 1, 0); (b) Alternating Tall–Short–Tall–Short–Tall (0, 2, 0, 2, 0 — max 2 children say "2")', true],
                    ['(a) Descending order (0, 0, 0, 0, 0); (b) Max 4 children say "2"', false],
                    ['(a) Impossible; (b) Max 3 children say "2"', false],
                    ['(a) Short–Tall–Short–Tall–Short; (b) 0, 1, 2, 1, 0', false],
                ],
                'solution' => "Step 1: Ascending heights give 1, 1, 1, 1, 0.\nStep 2: Ends cannot say 2, and two adjacent children cannot both say 2, so at most 2 children say 2 (0, 2, 0, 2, 0).\nAnswer: (a) Ascending order of height (1, 1, 1, 1, 0); (b) Alternating Tall–Short–Tall–Short–Tall (0, 2, 0, 2, 0 — max 2 children say \"2\")",
            ],
            [
                'name' => '[Board S1] Q27. Write all nine 3-digit palindromes that can be formed using the digits 1, 2, and 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['111, 121, 131, 212, 222, 232, 313, 323, 333', true],
                    ['111, 123, 132, 213, 222, 231, 312, 321, 333', false],
                    ['121, 131, 212, 232, 313, 323 only', false],
                    ['111, 222, 333 only', false],
                ],
                'solution' => "Step 1: First and last digits must match (1_1, 2_2, 3_3) and middle digit can be 1, 2, or 3.\nAnswer: 111, 121, 131, 212, 222, 232, 313, 323, 333",
            ],
            [
                'name' => '[Board S1] Q28. Calculate the digit sums of all 3-digit numbers with consecutive ascending digits (123, 234, 345, 456, 567, 678, 789). What pattern do you observe?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sums are 6, 9, 12, 15, 18, 21, 24 — all are consecutive multiples of 3 (each is 3 times the middle digit)', true],
                    ['Sums are 5, 7, 9, 11, 13, 15, 17 — all are odd numbers', false],
                    ['Sums are all equal to 14', false],
                    ['Sums are 6, 10, 14, 18, 22, 26, 30', false],
                ],
                'solution' => "Step 1: 1+2+3=6, 2+3+4=9, 3+4+5=12, 4+5+6=15, 5+6+7=18, 6+7+8=21, 7+8+9=24.\nStep 2: All sums are multiples of 3.\nAnswer: Sums are 6, 9, 12, 15, 18, 21, 24 — all are consecutive multiples of 3 (each is 3 times the middle digit)",
            ],
            [
                'name' => '[Board S1] Q29. Identify the missing numbers on the number line (page 59, Q(a) and Q(d)): (a) ..., 2010, ..., 2020, ..., ... (10 ticks starting 2 ticks before 2010); (d) ..., ..., ..., 86,705, 87,705, ... (10 ticks).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1990, 1995, 2000, 2005, 2010, 2015, 2020, 2025, 2030, 2035; (d) 83,705 to 92,705 (step +1,000)', true],
                    ['(a) 2008, 2009, 2010, ..., 2020; (d) 86,703, 86,704, 86,705', false],
                    ['(a) 1990, 2000, 2010, 2020, 2030; (d) 84,705 to 90,705', false],
                    ['(a) 2000, 2005, 2010, 2015, 2020; (d) 80,705 to 90,705', false],
                ],
                'solution' => "Step 1: In (a), 2020 − 2010 across 2 intervals gives step +5 (1990 to 2035).\nStep 2: In (d), 87,705 − 86,705 = +1,000 per tick (83,705 to 92,705).\nAnswer: (a) 1990, 1995, 2000, 2005, 2010, 2015, 2020, 2025, 2030, 2035; (d) 83,705 to 92,705 (step +1,000)",
            ],
            [
                'name' => '[Board S1] Q30. Write the Collatz sequence starting at 17 and verify that it reaches 1.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1', true],
                    ['17, 51, 25, 76, 38, 19, 58, 29, 1', false],
                    ['17, 34, 17, 34, 1', false],
                    ['17, 52, 26, 13, 39, 1', false],
                ],
                'solution' => "Step 1: 17→52→26→13→40→20→10→5→16→8→4→2→1.\nAnswer: 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1",
            ],
            [
                'name' => '[Board S1] Q31. In Game #1 (reach 21 by adding 1, 2, or 3 each turn) and Game #2 (reach 99 by adding 1 to 10 each turn), which player has a guaranteed winning strategy in each game?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Game #1 (21): First player wins by saying 1, 5, 9, 13, 17, 21; Game #2 (99): Second player wins by saying 11, 22, 33, ..., 88, 99', true],
                    ['Game #1: Second player wins; Game #2: First player wins', false],
                    ['Both games are won by the First player', false],
                    ['Both games are won by the Second player', false],
                ],
                'solution' => "Step 1: In Game #1, 21 = 4×5 + 1, so Player 1 starts with 1 and maintains +4.\nStep 2: In Game #2, 99 = 11×9, so Player 2 responds to reach multiples of 11.\nAnswer: Game #1 (21): First player wins by saying 1, 5, 9, 13, 17, 21; Game #2 (99): Second player wins by saying 11, 22, 33, ..., 88, 99",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Apply Kaprekar\'s process step-by-step starting from 6382 until you reach 6174, and state how many rounds it takes.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Round 1: 8632 − 2368 = 6264; Round 2: 6642 − 2466 = 4176; Round 3: 7641 − 1467 = 6174 (3 rounds)', true],
                    ['Round 1: 8632 − 2368 = 6264; Round 2: 6642 − 2466 = 6174 (2 rounds)', false],
                    ['Round 1: 8632 − 3268 = 5364; Round 2: 6543 − 3456 = 3087 (4 rounds)', false],
                    ['It takes 8 rounds to reach 6174 from 6382', false],
                ],
                'solution' => "Step 1: 8632 − 2368 = 6264.\nStep 2: 6642 − 2466 = 4176.\nStep 3: 7641 − 1467 = 6174.\nAnswer: Round 1: 8632 − 2368 = 6264; Round 2: 6642 − 2466 = 4176; Round 3: 7641 − 1467 = 6174 (3 rounds)",
            ],
            [
                'name' => '[Board S1] Q33. Classify each statement as "Always true", "Only sometimes true", or "Never true" with an example: (a) 5-digit + 5-digit = 5-digit; (b) 4-digit + 2-digit = 4-digit; (c) 4-digit + 2-digit = 6-digit; (d) 5-digit − 5-digit = 5-digit; (e) 5-digit − 2-digit = 3-digit.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Sometimes (20,000+80,000=1,00,000); (b) Sometimes (9,999+99=10,098); (c) Never (max 10,098); (d) Sometimes (12,000−10,000=2,000); (e) Never (min 10,000−99=9,901)', true],
                    ['(a) Always; (b) Always; (c) Sometimes; (d) Always; (e) Sometimes', false],
                    ['(a) Never; (b) Never; (c) Always; (d) Never; (e) Always', false],
                    ['(a) Sometimes; (b) Never; (c) Never; (d) Always; (e) Sometimes', false],
                ],
                'solution' => "Step 1: Check boundary cases (min/max) for each operation.\nAnswer: (a) Sometimes (20,000+80,000=1,00,000); (b) Sometimes (9,999+99=10,098); (c) Never (max 10,098); (d) Sometimes (12,000−10,000=2,000); (e) Never (min 10,000−99=9,901)",
            ],
            [
                'name' => '[Board S1] Q34. Find the quick sum of the number patterns in Section 3.9: (a) Fig. (a) with twelve 40s and ten 50s, (b) Fig. (c) with thirty-two 32s and sixteen 64s, and (c) Fig. (f) with centre 1000, four 500s, eight 250s, and sixteen 125s.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 12×40 + 10×50 = 980; (b) 32×32 + 16×64 = 2,048; (c) 1,000 + 4×500 + 8×250 + 16×125 = 7,000', true],
                    ['(a) 900; (b) 1,024; (c) 5,000', false],
                    ['(a) 980; (b) 2,000; (c) 6,000', false],
                    ['(a) 1,000; (b) 2,048; (c) 8,000', false],
                ],
                'solution' => "Step 1: Group identical numbers: (a) 480 + 500 = 980; (b) 1024 + 1024 = 2048; (c) 1000 + 2000 + 2000 + 2000 = 7000.\nAnswer: (a) 12×40 + 10×50 = 980; (b) 32×32 + 16×64 = 2,048; (c) 1,000 + 4×500 + 8×250 + 16×125 = 7,000",
            ],
            [
                'name' => '[Board S1] Q35. Using digits 1, 0, 6, 3, 9 in Table 2 (page 58, Sol p. 4), students fill a 4×4 supercell grid. Identify: (a) the biggest 5-digit number in the table, (b) the smallest even number in the table, and (c) the smallest number greater than 50,000 in the table.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 96,310; (b) 10,396; (c) 60,193', true],
                    ['(a) 96,301; (b) 10,369; (c) 60,319', false],
                    ['(a) 96,310; (b) 10,936; (c) 69,031', false],
                    ['(a) 69,310; (b) 13,609; (c) 60,931', false],
                ],
                'solution' => "Step 1: From the digits 1, 0, 6, 3, 9: biggest = 96,310; smallest even = 10,396; smallest > 50,000 = 60,193.\nAnswer: (a) 96,310; (b) 10,396; (c) 60,193",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Paromita's School Estimation:\nParomita's Class 6 section has 32 children, and the other two sections have 29 and 35 children. Her school has Classes 6 to 10, each with 3 sections of similar size.\n(i) About how many students did she estimate in Class 6?\n(ii) About how many students did she estimate in the entire school (Classes 6–10)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) About 100 students (32+29+35 = 96 ≈ 100); (ii) About 500 students (5 classes × 100)', true],
                    ['(i) About 32 students; (ii) About 160 students', false],
                    ['(i) About 150 students; (ii) About 750 students', false],
                    ['(i) About 100 students; (ii) About 1,000 students', false],
                ],
                'solution' => "Step 1: 32 + 29 + 35 = 96 ≈ 100.\nStep 2: 5 classes (6, 7, 8, 9, 10) × 100 ≈ 500 students.\nAnswer: (i) About 100 students (32+29+35 = 96 ≈ 100); (ii) About 500 students (5 classes × 100)",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Supercell Swap Puzzle (Page 72):\nIn the 3×3 grid: Row 1: 16,200 | 39,344 | 29,765; Row 2: 23,609 | 62,871 | 45,306; Row 3: 19,381 | 50,319 | 38,408. Initially, only 62,871 is a supercell.\n(i) Which two digits of 62,871 should be swapped to create 4 supercells?\n(ii) Which 4 numbers become supercells after the swap?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Swap 6 and 1 in 62,871 to get 12,876; (ii) 39,344, 23,609, 45,306, and 50,319 become supercells', true],
                    ['(i) Swap 2 and 8 in 62,871; (ii) 16,200, 29,765, 19,381, 38,408', false],
                    ['(i) Swap 6 and 2 in 62,871; (ii) 62,871 remains the only supercell', false],
                    ['(i) Swap 3 and 9 in 39,344; (ii) 93,344 and 62,871', false],
                ],
                'solution' => "Step 1: Changing 62,871 to 12,876 makes all four of its orthogonal neighbours (39,344, 23,609, 45,306, 50,319) larger than all their respective neighbours.\nAnswer: (i) Swap 6 and 1 in 62,871 to get 12,876; (ii) 39,344, 23,609, 45,306, and 50,319 become supercells",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Odd-Digit 5-Digit Group (Page 72):\nConsider all 5-digit numbers between 35,000 and 75,000 whose digits are ALL odd (1, 3, 5, 7, 9).\n(i) What are the largest and smallest numbers in this group (with repetition allowed)?\n(ii) Which number in this group (with repetition allowed) is closest to 50,000?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Largest: 73,999, Smallest: 35,111; (ii) Closest to 50,000: 51,111', true],
                    ['(i) Largest: 75,999, Smallest: 35,000; (ii) Closest to 50,000: 49,999', false],
                    ['(i) Largest: 73,951, Smallest: 35,179; (ii) Closest to 50,000: 51,379', false],
                    ['(i) Largest: 99,999, Smallest: 11,111; (ii) Closest to 50,000: 55,555', false],
                ],
                'solution' => "Step 1: Below 75,000 with odd digits: largest starts 73 → 73,999. Above 35,000: smallest is 35,111.\nStep 2: 49,999 is not valid because 4 is even; closest above 50,000 with all odd digits is 51,111.\nAnswer: (i) Largest: 73,999, Smallest: 35,111; (ii) Closest to 50,000: 51,111",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-1',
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
