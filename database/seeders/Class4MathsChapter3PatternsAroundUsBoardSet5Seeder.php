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

class Class4MathsChapter3PatternsAroundUsBoardSet5Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 3: Patterns Around Us', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. In Gundappa\'s orchard (page 34), how many coconut trees are in each row of the 6 × 5 grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 6 rows with 5 coconut trees in each row (total 30 trees).',
                'options' => [
                    ['5 trees per row', true],
                    ['3 trees per row', false],
                    ['10 trees per row', false],
                    ['8 trees per row', false],
                ],
            ],
            [
                'name' => 'Q2. Muniamma makes 6 stacks of cups, with 10 cups in each stack. If she uses 2 stacks, how many cups remain?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 stacks × 10 = 40 cups remain.',
                'options' => [
                    ['40', true],
                    ['20', false],
                    ['50', false],
                    ['30', false],
                ],
            ],
            [
                'name' => 'Q3. In Muniamma\'s 4 trays of sweets, each tray has 8 coconut laddoos and 9 milk pedas. How many sweets are in 2 trays?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 tray has 17 sweets, so 2 trays have 17 × 2 = 34 sweets.',
                'options' => [
                    ['34', true],
                    ['17', false],
                    ['68', false],
                    ['51', false],
                ],
            ],
            [
                'name' => 'Q4. How much money is 18 coins/notes of ₹10 plus one ₹2 coin and one ₹1 coin?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180 + 2 + 1 = ₹183.',
                'options' => [
                    ['₹183', true],
                    ['₹125', false],
                    ['₹180', false],
                    ['₹138', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these numbers is in Shirley\'s odd coin arrangement on page 35?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shirley\'s odd numbers are 1, 3, 5, 7, 9, 11.',
                'options' => [
                    ['11', true],
                    ['2', false],
                    ['6', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q6. Which of these numbers is in Shiv\'s even coin arrangement on page 35?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shiv\'s even numbers are 2, 4, 6, 8, 10, 12.',
                'options' => [
                    ['10', true],
                    ['1', false],
                    ['5', false],
                    ['7', false],
                ],
            ],
            [
                'name' => 'Q7. Which number between 1 and 20 is BOTH in the times-2 table and greater than 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 (and 20) are in the times-2 table and greater than 16.',
                'options' => [
                    ['18', true],
                    ['17', false],
                    ['19', false],
                    ['15', false],
                ],
            ],
            [
                'name' => 'Q8. On page 37, how many of these numbers are EVEN: 5, 8, 22, 36, 37, 51?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8, 22, and 36 are even (3 numbers).',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q9. On page 37, how many of these numbers are ODD: 52, 30, 43, 69, 38?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '43 and 69 are odd (2 numbers).',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q10. On the 1–100 Crayon (pages 37–38), which row contains 15 and 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 ÷ 2 = 8, so [15 | 16] is the 8th row.',
                'options' => [
                    ['8th row', true],
                    ['15th row', false],
                    ['16th row', false],
                    ['7th row', false],
                ],
            ],
            [
                'name' => 'Q11. Which of these numbers from page 38 is an EVEN 3-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '300 (and 154) are even 3-digit numbers; 415 is odd.',
                'options' => [
                    ['300', true],
                    ['415', false],
                    ['67', false],
                    ['99', false],
                ],
            ],
            [
                'name' => 'Q12. What is the smallest 2-digit even number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 is the smallest 2-digit number and ends in 0 (even).',
                'options' => [
                    ['10', true],
                    ['11', false],
                    ['12', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q13. What is the largest 2-digit odd number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '99 is the largest 2-digit number and ends in 9 (odd).',
                'options' => [
                    ['99', true],
                    ['98', false],
                    ['97', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q14. Which pair of numbers sits immediately before and after 300?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '299 and 301 (both odd).',
                'options' => [
                    ['299 and 301 (both odd)', true],
                    ['298 and 302 (both even)', false],
                    ['299 and 300', false],
                    ['300 and 301', false],
                ],
            ],
            [
                'name' => 'Q15. Which pair of numbers sits immediately before and after 415?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '414 and 416 (both even).',
                'options' => [
                    ['414 and 416 (both even)', true],
                    ['413 and 417 (both odd)', false],
                    ['414 and 415', false],
                    ['415 and 416', false],
                ],
            ],
            [
                'name' => 'Q16. In an open textbook, the left page is 24. Which page is on the right?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The right page is 25 (odd).',
                'options' => [
                    ['25 (odd)', true],
                    ['26 (even)', false],
                    ['23 (odd)', false],
                    ['22 (even)', false],
                ],
            ],
            [
                'name' => 'Q17. If you write any 10 consecutive numbers starting with an odd number (like 11 to 20), how many will be even?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 even and 5 odd.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q18. From 1 to 100, how many numbers end in 0 (10, 20, ..., 100), and are they even or odd?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 numbers (10, 20, 30, 40, 50, 60, 70, 80, 90, 100), and all of them are even.',
                'options' => [
                    ['10 numbers — all even', true],
                    ['10 numbers — all odd', false],
                    ['9 numbers — half odd, half even', false],
                    ['20 numbers — all even', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Muniamma\'s 4 trays hold 68 sweets in total (32 coconut laddoos + 36 milk pedas). Reason (R): Each tray has 8 coconut laddoos and 9 milk pedas, making 17 sweets per tray, and 17 × 4 = 68.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): 99 is an even number. Reason (R): Any number ending in 9 cannot be divided into complete pairs.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (99 is odd), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Count Gundappa\'s coconut trees (6 × 5) and Muniamma\'s cups (6 × 10) using grouping.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Trees = 6 × 5 = 30; Cups = 6 × 10 = 60.',
                'options' => [
                    ['30 trees and 60 cups', true],
                    ['25 trees and 50 cups', false],
                    ['11 trees and 16 cups', false],
                    ['35 trees and 70 cups', false],
                ],
            ],
            [
                'name' => 'Q22. Write two different ways to make ₹36 using ₹10, ₹5, ₹2, and ₹1 play money.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1) 3×₹10 + 1×₹5 + 1×₹1; (2) 3×₹10 + 3×₹2.',
                'options' => [
                    ['3×₹10 + 1×₹5 + 1×₹1 and 3×₹10 + 3×₹2', true],
                    ['3×₹10 + 1×₹2 and 4×₹10', false],
                    ['2×₹10 + 1×₹5 and 6×₹5', false],
                    ['Only 36 coins of ₹1 is possible', false],
                ],
            ],
            [
                'name' => 'Q23. List the 6 numbers in Shiv\'s even coin arrangement and the 6 numbers in Shirley\'s odd coin arrangement.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Shiv (even): 2, 4, 6, 8, 10, 12. Shirley (odd): 1, 3, 5, 7, 9, 11.',
                'options' => [
                    ['Shiv: 2, 4, 6, 8, 10, 12; Shirley: 1, 3, 5, 7, 9, 11', true],
                    ['Shiv: 1, 3, 5, 7, 9, 11; Shirley: 2, 4, 6, 8, 10, 12', false],
                    ['Shiv: 2, 4, 6; Shirley: 1, 3, 5', false],
                    ['Both have 1, 2, 3, 4, 5, 6', false],
                ],
            ],
            [
                'name' => 'Q24. Identify which of these numbers are Even and which are Odd: 22, 37, 51, 52, 43, 38.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Even: 22, 52, 38. Odd: 37, 51, 43.',
                'options' => [
                    ['Even: 22, 52, 38; Odd: 37, 51, 43', true],
                    ['Even: 37, 51, 43; Odd: 22, 52, 38', false],
                    ['Even: 22, 51, 38; Odd: 37, 52, 43', false],
                    ['All are even except 37', false],
                ],
            ],
            [
                'name' => 'Q25. Write the numbers immediately before and after 300 and 415.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Around 300: 299 and 301. Around 415: 414 and 416.',
                'options' => [
                    ['299, 301 and 414, 416', true],
                    ['298, 302 and 413, 417', false],
                    ['299, 300 and 415, 416', false],
                    ['301, 302 and 416, 417', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. In Muniamma\'s sweet trays, explain how 8 coconut laddoos and 9 milk pedas are arranged on one tray, and calculate the totals for 4 trays.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each tray has 8 laddoos (4 on each diagonal) and 9 pedas (5 vertical + 4 horizontal sharing the centre). For 4 trays: 8 × 4 = 32 laddoos and 9 × 4 = 36 pedas.',
                'options' => [
                    ['Each tray: 8 laddoos (diagonals) + 9 pedas (cross); 4 trays = 32 laddoos and 36 pedas', true],
                    ['Each tray: 4 laddoos + 5 pedas; 4 trays = 16 laddoos and 20 pedas', false],
                    ['Each tray: 9 laddoos + 8 pedas; 4 trays = 36 laddoos and 32 pedas', false],
                    ['Each tray has 20 sweets; 4 trays = 80 sweets', false],
                ],
            ],
            [
                'name' => 'Q27. Explain why all numbers in the times-2 table are even, and show this for 2×1 up to 2×5 using pairs.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2×1=2 (1 pair), 2×2=4 (2 pairs), 2×3=6 (3 pairs), 2×4=8 (4 pairs), 2×5=10 (5 pairs). Every result is made of complete pairs, so all are even.',
                'options' => [
                    ['2(1 pair), 4(2 pairs), 6(3 pairs), 8(4 pairs), 10(5 pairs) — all form complete pairs, so all are even', true],
                    ['2×3=6 is odd because 3 is odd', false],
                    ['Only 2×2=4 and 2×4=8 are even', false],
                    ['Pairs always leave 1 extra coin', false],
                ],
            ],
            [
                'name' => 'Q28. Using the digits 1, 4, and 9 (two at a time without repetition), write all possible 2-digit numbers and group them into Even and Odd.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Possible 2-digit numbers: 14, 19, 41, 49, 91, 94. Even: 14, 94. Odd: 19, 41, 49, 91.',
                'options' => [
                    ['Even: 14, 94; Odd: 19, 41, 49, 91', true],
                    ['Even: 41, 49; Odd: 14, 19, 91, 94', false],
                    ['Even: 14, 41, 94; Odd: 19, 49, 91', false],
                    ['No even numbers can be formed', false],
                ],
            ],
            [
                'name' => 'Q29. On page 38, students choose 10 consecutive numbers starting from 20 (20 to 29). Write them out, mark Even/Odd, and count how many are even and how many are odd.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '20(E), 21(O), 22(E), 23(O), 24(E), 25(O), 26(E), 27(O), 28(E), 29(O) → 5 even and 5 odd.',
                'options' => [
                    ['20(E), 21(O), 22(E), 23(O), 24(E), 25(O), 26(E), 27(O), 28(E), 29(O) → 5 even, 5 odd', true],
                    ['6 even and 4 odd', false],
                    ['4 even and 6 odd', false],
                    ['All numbers in the 20s are even', false],
                ],
            ],
            [
                'name' => 'Q30. Describe what Shirley saw in the page numbers of her Maths book, and explain why the left page and right page of an open book never have the same parity (both even or both odd).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Page numbers are consecutive counting numbers (e.g., 36 and 37). Since even and odd numbers alternate, one page is always even (left) and the facing page is always odd (right).',
                'options' => [
                    ['Page numbers are consecutive and alternate even/odd, so the left page is even and the right page is odd', true],
                    ['Both pages are even on every spread', false],
                    ['Page numbers skip every odd number', false],
                    ['Left page is always odd and right page is always odd', false],
                ],
            ],
            [
                'name' => 'Q31. Show how to arrange play money of ₹10, ₹5, ₹2, and ₹1 to make ₹125 and ₹183.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '₹125 = 12×₹10 + 1×₹5. ₹183 = 18×₹10 + 1×₹2 + 1×₹1.',
                'options' => [
                    ['₹125: 12×₹10 + 1×₹5; ₹183: 18×₹10 + 1×₹2 + 1×₹1', true],
                    ['₹125: 12×₹10 + 5×₹5; ₹183: 18×₹10 + 3×₹2', false],
                    ['₹125: 10×₹10 + 1×₹5; ₹183: 10×₹10 + 8×₹5', false],
                    ['₹125: 20×₹5; ₹183: 18×₹10 + 1×₹5', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve all counting questions from page 34 and page 35: (1) Gundappa\'s trees and coconuts, (2) Muniamma\'s cups, (3) Muniamma\'s laddoos and pedas in 4 trays, and (4) Shirley\'s ₹10 and ₹20 coin ring.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 30 trees, 150 coconuts. (2) 60 cups. (3) 32 coconut laddoos, 36 milk pedas. (4) ₹100.',
                'options' => [
                    ['(1) 30 trees, 150 coconuts; (2) 60 cups; (3) 32 laddoos, 36 pedas; (4) ₹100', true],
                    ['(1) 25 trees, 125 coconuts; (2) 50 cups; (3) 24 laddoos, 28 pedas; (4) ₹80', false],
                    ['(1) 30 trees, 35 coconuts; (2) 16 cups; (3) 36 laddoos, 32 pedas; (4) ₹120', false],
                    ['(1) 20 trees, 100 coconuts; (2) 60 cups; (3) 16 laddoos, 18 pedas; (4) ₹90', false],
                ],
            ],
            [
                'name' => 'Q33. Explain Shiv\'s and Shirley\'s coin pairing arrangements (page 35–36), list all odd and even numbers from 1 to 20, and state the rule for identifying odd and even numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Shiv made complete pairs (even: 2,4,6,8,10,12); Shirley had 1 extra coin (odd: 1,3,5,7,9,11). From 1 to 20: Odd = 1,3,5,7,9,11,13,15,17,19; Even = 2,4,6,8,10,12,14,16,18,20. Rule: numbers ending in 0,2,4,6,8 are even; ending in 1,3,5,7,9 are odd.',
                'options' => [
                    ['Shiv: complete pairs (even); Shirley: 1 extra (odd); 1–20 Odd: 1,3,5,7,9,11,13,15,17,19; Even: 2,4,6,8,10,12,14,16,18,20; check ones digit', true],
                    ['Shiv: odd; Shirley: even; 1–20 has 12 even and 8 odd', false],
                    ['Only numbers ending in 0 are even', false],
                    ['10 and 20 are odd numbers', false],
                ],
            ],
            [
                'name' => 'Q34. Sort all numbers from page 37 (5, 8, 22, 36, 37, 51, 52, 30, 43, 69, 38) and page 38 (30, 46, 78, 67, 300, 154, 415, 99) into Even and Odd lists, and state how many are in each list.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Page 37: Odd (5) = 5, 37, 51, 43, 69; Even (6) = 8, 22, 36, 52, 30, 38. Page 38: Odd (3) = 67, 415, 99; Even (5) = 30, 46, 78, 300, 154.',
                'options' => [
                    ['p.37 Odd(5): 5,37,51,43,69 & Even(6): 8,22,36,52,30,38; p.38 Odd(3): 67,415,99 & Even(5): 30,46,78,300,154', true],
                    ['p.37 Odd(6) & Even(5); p.38 Odd(5) & Even(3)', false],
                    ['415 is even on p.38 and 30 is odd', false],
                    ['All numbers on p.38 are even', false],
                ],
            ],
            [
                'name' => 'Q35. Verify Shirley\'s and Shiv\'s rules about neighbours of odd and even numbers (page 38) and answer: (a) Are there more even or odd numbers from 1 to 100? (b) What happens in any 10 consecutive numbers?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Shirley: neighbours of any odd number are even (e.g. 20, 21, 22). Shiv: neighbours of any even number are odd (e.g. 19, 20, 21). (a) Equal: 50 even and 50 odd from 1 to 100. (b) Any 10 consecutive numbers alternate strictly, giving 5 even and 5 odd.',
                'options' => [
                    ['Odd has even neighbours, even has odd neighbours; 1–100 has equal even & odd (50 each); any 10 consecutive numbers have 5 even and 5 odd', true],
                    ['1–100 has more odd numbers; 10 consecutive numbers have 6 even', false],
                    ['Neighbours of an even number are even', false],
                    ['Pattern stops after 50', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Crayon 1–100): Look at the 1–100 Crayon on pages 37–38. Left column has 1, 3, 5, ..., 99 and right column has 2, 4, 6, ..., 100. Answer: (i) Which number is to the left of 100? (ii) Is 78 in the left or right column? (iii) How many odd numbers are in the left column?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 99. (ii) Right column (even). (iii) 50 odd numbers.',
                'options' => [
                    ['(i) 99, (ii) Right column, (iii) 50', true],
                    ['(i) 98, (ii) Left column, (iii) 49', false],
                    ['(i) 99, (ii) Left column, (iii) 100', false],
                    ['(i) 97, (ii) Right column, (iii) 51', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Muniamma\'s Shop): Muniamma packs 6 stacks of 10 cups and 4 trays of sweets (8 coconut laddoos + 9 milk pedas per tray). Answer: (i) Total cups? (ii) Total sweets in 4 trays? (iii) Is the total number of sweets (68) even or odd?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 60 cups. (ii) 17 × 4 = 68 sweets. (iii) Even (ends in 8).',
                'options' => [
                    ['(i) 60 cups, (ii) 68 sweets, (iii) Even', true],
                    ['(i) 60 cups, (ii) 51 sweets, (iii) Odd', false],
                    ['(i) 50 cups, (ii) 68 sweets, (iii) Odd', false],
                    ['(i) 16 cups, (ii) 34 sweets, (iii) Even', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Digit Game): Using digits 1 and 6 without repetition, students make 16 and 61. Then using 3 and 8, they make 38 and 83. Answer: (i) Which of {16, 61} is even? (ii) Which of {38, 83} is odd? (iii) What are the two numbers before and after 38?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 16. (ii) 83. (iii) 37 and 39.',
                'options' => [
                    ['(i) 16, (ii) 83, (iii) 37 and 39', true],
                    ['(i) 61, (ii) 38, (iii) 36 and 40', false],
                    ['(i) 16, (ii) 38, (iii) 37 and 39', false],
                    ['(i) 61, (ii) 83, (iii) 37 and 38', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Patterns Around Us, Board Set-5', $questions);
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
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
