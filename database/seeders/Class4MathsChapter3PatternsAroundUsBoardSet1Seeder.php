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

class Class4MathsChapter3PatternsAroundUsBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. In the "Let Us Count" picture (page 34), how many coconut trees does Gundappa have in his 6 × 5 grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 rows × 5 trees in each row = 30 coconut trees.',
                'options' => [
                    ['30', true],
                    ['25', false],
                    ['35', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q2. Gundappa plucked 5 coconuts from each of his 30 coconut trees. How many coconuts did he pluck in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 × 5 = 150 coconuts.',
                'options' => [
                    ['150', true],
                    ['35', false],
                    ['120', false],
                    ['180', false],
                ],
            ],
            [
                'name' => 'Q3. Muniamma stacked 6 piles of cups with 10 cups in each pile. How many cups are there in all?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 10 = 60 cups.',
                'options' => [
                    ['60', true],
                    ['16', false],
                    ['50', false],
                    ['70', false],
                ],
            ],
            [
                'name' => 'Q4. Each of Muniamma\'s 4 trays has 8 coconut laddoos. How many coconut laddoos are there in the 4 trays?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 8 = 32 coconut laddoos.',
                'options' => [
                    ['32', true],
                    ['12', false],
                    ['24', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q5. Each of Muniamma\'s 4 trays has 9 milk pedas. How many milk pedas are there in the 4 trays?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 9 = 36 milk pedas.',
                'options' => [
                    ['36', true],
                    ['13', false],
                    ['32', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q6. In Shirley\'s circular coin pattern (page 35), there are 8 coins of ₹10 around 1 coin of ₹20 in the centre. How much money is that?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × ₹10 = ₹80, and ₹80 + ₹20 = ₹100.',
                'options' => [
                    ['₹100', true],
                    ['₹80', false],
                    ['₹120', false],
                    ['₹90', false],
                ],
            ],
            [
                'name' => 'Q7. Numbers that can be arranged completely in pairs (with none left over) are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Numbers arranged in pairs are called even numbers.',
                'options' => [
                    ['Even numbers', true],
                    ['Odd numbers', false],
                    ['Prime numbers only', false],
                    ['Zero numbers', false],
                ],
            ],
            [
                'name' => 'Q8. Which of the following numbers is an ODD number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '43 ends in 3, so it cannot be paired completely and is odd.',
                'options' => [
                    ['43', true],
                    ['22', false],
                    ['36', false],
                    ['52', false],
                ],
            ],
            [
                'name' => 'Q9. Which of the following numbers is an EVEN number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '38 ends in 8, so it is an even number.',
                'options' => [
                    ['38', true],
                    ['51', false],
                    ['69', false],
                    ['37', false],
                ],
            ],
            [
                'name' => 'Q10. Are all numbers in the times-2 table (2, 4, 6, 8, 10, ...) even numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Yes, every number in the times-2 table is made of pairs, so all of them are even.',
                'options' => [
                    ['Yes, all are even', true],
                    ['No, half are odd', false],
                    ['Only 2 and 4 are even', false],
                    ['None of them are even', false],
                ],
            ],
            [
                'name' => 'Q11. In the pink crayon arrangement (1 to 100), which column has only ODD numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The left column of the crayon has 1, 3, 5, 7, ..., 99 (all odd numbers).',
                'options' => [
                    ['The left column (1, 3, 5, ..., 99)', true],
                    ['The right column (2, 4, 6, ..., 100)', false],
                    ['Both columns have only odd numbers', false],
                    ['Neither column has odd numbers', false],
                ],
            ],
            [
                'name' => 'Q12. Which of the following is an EVEN number from page 38?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '154 ends in 4, so it is even (67, 415, and 99 are odd).',
                'options' => [
                    ['154', true],
                    ['67', false],
                    ['415', false],
                    ['99', false],
                ],
            ],
            [
                'name' => 'Q13. Using the digits 1 and 6 without repetition, which 2-digit number is EVEN?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The two 2-digit numbers are 16 and 61. 16 ends in 6, so 16 is even.',
                'options' => [
                    ['16', true],
                    ['61', false],
                    ['11', false],
                    ['66', false],
                ],
            ],
            [
                'name' => 'Q14. From 1 to 100, how many even numbers and how many odd numbers are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 50 even numbers and 50 odd numbers (equal in count).',
                'options' => [
                    ['Equal: 50 even and 50 odd', true],
                    ['More even numbers (60 even, 40 odd)', false],
                    ['More odd numbers (55 odd, 45 even)', false],
                    ['100 even and 0 odd', false],
                ],
            ],
            [
                'name' => 'Q15. What are the two numbers just before and just after an odd number (like 21)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Before 21 is 20 (even) and after 21 is 22 (even). Both are even.',
                'options' => [
                    ['Both are even numbers', true],
                    ['Both are odd numbers', false],
                    ['One is odd and one is even', false],
                    ['Both are zero', false],
                ],
            ],
            [
                'name' => 'Q16. What are the two numbers just before and just after an even number (like 20)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Before 20 is 19 (odd) and after 20 is 21 (odd). Both are odd.',
                'options' => [
                    ['Both are odd numbers', true],
                    ['Both are even numbers', false],
                    ['One is odd and one is even', false],
                    ['Both are multiples of 10', false],
                ],
            ],
            [
                'name' => 'Q17. In any 10 consecutive numbers (like 20, 21, 22, ..., 29), how many are even and how many are odd?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Consecutive numbers alternate even, odd, even, odd, so 10 consecutive numbers always have 5 even and 5 odd numbers.',
                'options' => [
                    ['5 even and 5 odd', true],
                    ['6 even and 4 odd', false],
                    ['7 even and 3 odd', false],
                    ['10 even and 0 odd', false],
                ],
            ],
            [
                'name' => 'Q18. Shirley observes a pattern in the page numbers of an open Maths book. On an open double-page spread, the left page is even and the right page is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page numbers alternate: the left page is even (e.g. 36) and the right page is odd (e.g. 37).',
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Always 100', false],
                    ['Not numbered', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 300 is an even number. Reason (R): Any whole number ending in 0, 2, 4, 6, or 8 is an even number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why 300 is even.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Between 1 and 100, there are more odd numbers than even numbers. Reason (R): Every odd number is followed by an even number, so odd and even numbers alternate one after another.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (there are equal numbers of even and odd numbers), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Explain how you can count Gundappa\'s 30 coconut trees quickly without counting one by one.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Count the number of rows (6) and trees per row (5), then multiply 6 × 5 = 30 (or add 5 six times).',
                'options' => [
                    ['Count 6 rows of 5 trees each and multiply 6 × 5 = 30', true],
                    ['Guess a random number near 100', false],
                    ['Multiply 6 + 5 = 11', false],
                    ['Count only the outer border trees', false],
                ],
            ],
            [
                'name' => 'Q22. Show one way to make ₹36 using play money notes/coins of ₹1, ₹2, ₹5, and ₹10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 × ₹10 (= ₹30) + 1 × ₹5 (= ₹5) + 1 × ₹1 (= ₹1) = ₹36.',
                'options' => [
                    ['Three ₹10 + one ₹5 + one ₹1', true],
                    ['Three ₹10 + one ₹2 + one ₹1', false],
                    ['Two ₹10 + two ₹5 + one ₹2', false],
                    ['Four ₹10 + one ₹1', false],
                ],
            ],
            [
                'name' => 'Q23. List all even numbers and all odd numbers from 1 to 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Odd: 1, 3, 5, 7, 9. Even: 2, 4, 6, 8, 10.',
                'options' => [
                    ['Odd: 1, 3, 5, 7, 9; Even: 2, 4, 6, 8, 10', true],
                    ['Odd: 2, 4, 6, 8, 10; Even: 1, 3, 5, 7, 9', false],
                    ['Odd: 1, 2, 3, 4, 5; Even: 6, 7, 8, 9, 10', false],
                    ['Odd: 1, 3, 5, 7; Even: 2, 4, 6, 8', false],
                ],
            ],
            [
                'name' => 'Q24. Sort these numbers from page 38 into Odd and Even: 30, 46, 78, 67, 300, 154, 415, 99.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Odd: 67, 415, 99. Even: 30, 46, 78, 300, 154.',
                'options' => [
                    ['Odd: 67, 415, 99; Even: 30, 46, 78, 300, 154', true],
                    ['Odd: 30, 46, 78; Even: 67, 300, 154, 415, 99', false],
                    ['Odd: 67, 154, 99; Even: 30, 46, 78, 300, 415', false],
                    ['All are even except 99', false],
                ],
            ],
            [
                'name' => 'Q25. Make two 2-digit numbers using the digits 1 and 6 without repetition, and state which is even and which is odd.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 (even) and 61 (odd).',
                'options' => [
                    ['16 (even) and 61 (odd)', true],
                    ['16 (odd) and 61 (even)', false],
                    ['11 (odd) and 66 (even)', false],
                    ['16 and 61 are both even', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Muniamma arranges 8 coconut laddoos and 9 milk pedas in each tray, and stacks 4 identical trays. Find: (a) total coconut laddoos, (b) total milk pedas, and (c) total sweets in all 4 trays.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8 × 4 = 32 laddoos; (b) 9 × 4 = 36 pedas; (c) 32 + 36 = 68 sweets.',
                'options' => [
                    ['(a) 32 laddoos, (b) 36 pedas, (c) 68 total sweets', true],
                    ['(a) 24 laddoos, (b) 27 pedas, (c) 51 total sweets', false],
                    ['(a) 36 laddoos, (b) 32 pedas, (c) 68 total sweets', false],
                    ['(a) 16 laddoos, (b) 18 pedas, (c) 34 total sweets', false],
                ],
            ],
            [
                'name' => 'Q27. Describe the difference between Shiv\'s coin arrangement and Shirley\'s coin arrangement on page 35, and list the coin counts for both.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shiv arranged coins in complete pairs (even numbers: 2, 4, 6, 8, 10, 12). Shirley arranged coins with 1 coin left unpaired in each group (odd numbers: 1, 3, 5, 7, 9, 11).',
                'options' => [
                    ['Shiv: complete pairs (2, 4, 6, 8, 10, 12 — even); Shirley: 1 extra unpaired coin (1, 3, 5, 7, 9, 11 — odd)', true],
                    ['Shiv: odd numbers; Shirley: even numbers', false],
                    ['Both arranged the exact same numbers', false],
                    ['Shiv had 1, 2, 3 and Shirley had 4, 5, 6', false],
                ],
            ],
            [
                'name' => 'Q28. Sort the numbers on page 37 into Odd and Even: 5, 8, 22, 36, 37, 51, 52, 30, 43, 69, 38.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Odd: 5, 37, 51, 43, 69. Even: 8, 22, 36, 52, 30, 38.',
                'options' => [
                    ['Odd: 5, 37, 51, 43, 69; Even: 8, 22, 36, 52, 30, 38', true],
                    ['Odd: 8, 22, 36, 52, 30, 38; Even: 5, 37, 51, 43, 69', false],
                    ['Odd: 5, 37, 51, 30, 69; Even: 8, 22, 36, 52, 43, 38', false],
                    ['Odd: 5, 37, 43; Even: 8, 22, 36, 51, 52, 30, 69, 38', false],
                ],
            ],
            [
                'name' => 'Q29. Show how to arrange play money of ₹1, ₹2, ₹5, and ₹10 to make: (a) ₹125 and (b) ₹183.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) ₹125 = twelve ₹10 + one ₹5 (120 + 5). (b) ₹183 = eighteen ₹10 + one ₹2 + one ₹1 (180 + 2 + 1).',
                'options' => [
                    ['(a) Twelve ₹10 + one ₹5; (b) Eighteen ₹10 + one ₹2 + one ₹1', true],
                    ['(a) Ten ₹10 + one ₹5; (b) Fifteen ₹10 + one ₹3', false],
                    ['(a) Twelve ₹10 + one ₹2; (b) Eighteen ₹10 + one ₹5', false],
                    ['₹125 and ₹183 cannot be made using ₹1, ₹2, ₹5, and ₹10', false],
                ],
            ],
            [
                'name' => 'Q30. Write 10 consecutive numbers starting from 20 (20 to 29), label each as even or odd, and state what pattern you notice.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '20(E), 21(O), 22(E), 23(O), 24(E), 25(O), 26(E), 27(O), 28(E), 29(O). Even and odd numbers alternate strictly one after another, giving 5 even and 5 odd numbers.',
                'options' => [
                    ['20(E), 21(O), 22(E), 23(O), 24(E), 25(O), 26(E), 27(O), 28(E), 29(O); they alternate strictly (5 even, 5 odd)', true],
                    ['All numbers from 20 to 29 are even', false],
                    ['There are 7 even numbers and 3 odd numbers', false],
                    ['Two odd numbers appear next to each other', false],
                ],
            ],
            [
                'name' => 'Q31. Choose two digits from {3, 4, 7, 8} and make two different 2-digit numbers that are BOTH even. Explain how you know they are even.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For example, 48 and 84 (or 34, 38, 74, 78). Any 2-digit number ending in 4 or 8 (an even digit) is even.',
                'options' => [
                    ['48 and 84 (or 34, 78); both end in an even digit (4 or 8)', true],
                    ['37 and 73; both end in an odd digit', false],
                    ['43 and 87; both start with an even digit', false],
                    ['No 2-digit even number can be made from {3, 4, 7, 8}', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve all three counting problems from "Let Us Count" (page 34): (1) Gundappa\'s coconut trees (6×5 grid) and total coconuts at 5 per tree, (2) Muniamma\'s 6 stacks of 10 cups, and (3) Muniamma\'s 4 trays with 8 laddoos and 9 pedas each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 30 trees and 30 × 5 = 150 coconuts. (2) 6 × 10 = 60 cups. (3) 4 × 8 = 32 coconut laddoos and 4 × 9 = 36 milk pedas.',
                'options' => [
                    ['(1) 30 trees, 150 coconuts; (2) 60 cups; (3) 32 coconut laddoos, 36 milk pedas', true],
                    ['(1) 25 trees, 125 coconuts; (2) 50 cups; (3) 24 laddoos, 28 pedas', false],
                    ['(1) 30 trees, 35 coconuts; (2) 16 cups; (3) 12 laddoos, 13 pedas', false],
                    ['(1) 36 trees, 180 coconuts; (2) 60 cups; (3) 36 laddoos, 32 pedas', false],
                ],
            ],
            [
                'name' => 'Q33. Explain how to identify even and odd numbers using (a) pairing of objects, (b) the times-2 table, and (c) the last (ones) digit of a number, with examples.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Even numbers can be grouped into complete pairs with 0 left over; odd numbers leave 1 extra. (b) Every multiple in the times-2 table (2, 4, 6, 8, ...) is even. (c) Numbers ending in 0, 2, 4, 6, or 8 are even (e.g., 30, 154); numbers ending in 1, 3, 5, 7, or 9 are odd (e.g., 67, 415).',
                'options' => [
                    ['Pairing: even leaves 0, odd leaves 1; Times-2 table: all multiples of 2 are even; Ones digit: 0,2,4,6,8 = even (30, 154), 1,3,5,7,9 = odd (67, 415)', true],
                    ['Pairing: odd leaves 0, even leaves 1; Times-2 table has odd numbers', false],
                    ['Only 1-digit numbers can be even or odd', false],
                    ['Any number starting with 2 is even', false],
                ],
            ],
            [
                'name' => 'Q34. Check Shirley\'s and Shiv\'s observations about neighbours of odd and even numbers: (a) Are both numbers before and after an odd number even? (b) Are both numbers before and after an even number odd? (c) Explain why this happens using the Crayons Arrangement (1–100).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Yes: before/after any odd number (e.g., 21) are even numbers (20 and 22). (b) Yes: before/after any even number (e.g., 20) are odd numbers (19 and 21). (c) Because numbers on the crayon alternate strictly between the odd column and the even column.',
                'options' => [
                    ['(a) Yes, neighbours of odd are even (20, 21, 22); (b) Yes, neighbours of even are odd (19, 20, 21); (c) Even and odd alternate strictly', true],
                    ['(a) No; (b) No; two even numbers sit side by side', false],
                    ['(a) Yes, neighbours of odd are odd; (b) neighbours of even are even', false],
                    ['Only numbers below 10 follow this rule', false],
                ],
            ],
            [
                'name' => 'Q35. Explain the even-odd pattern Shirley saw in her open Maths book pages and on the 1–100 Crayons Arrangement, and state how many even and odd numbers lie from 1 to 100.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'On an open book, page numbers alternate so the left page is even and the right page is odd. On the 1–100 Crayon, all odd numbers (1, 3, ..., 99) sit in the left column and all even numbers (2, 4, ..., 100) sit in the right column. There are 50 odd and 50 even numbers from 1 to 100 (equal).',
                'options' => [
                    ['Open book: left page even, right page odd; Crayon: left column odd (1–99), right column even (2–100); 50 even and 50 odd (equal)', true],
                    ['Open book: both pages are even; Crayon: 60 even and 40 odd', false],
                    ['Crayon has odd numbers on top and even numbers at the bottom', false],
                    ['There are more odd numbers than even numbers from 1 to 100', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Coconut Farm): Gundappa\'s orchard has 6 rows with 5 coconut trees in each row. He plucks 5 coconuts from every tree. Answer: (i) How many trees are in 2 rows? (ii) How many trees are there in total? (iii) How many coconuts does he pluck in total?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 × 5 = 10 trees. (ii) 6 × 5 = 30 trees. (iii) 30 × 5 = 150 coconuts.',
                'options' => [
                    ['(i) 10 trees, (ii) 30 trees, (iii) 150 coconuts', true],
                    ['(i) 12 trees, (ii) 36 trees, (iii) 180 coconuts', false],
                    ['(i) 7 trees, (ii) 11 trees, (iii) 55 coconuts', false],
                    ['(i) 10 trees, (ii) 25 trees, (iii) 125 coconuts', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Sweet Trays): Muniamma packs coconut laddoos and milk pedas in 4 identical trays stacked one above another. Each tray has 8 coconut laddoos and 9 milk pedas. Answer: (i) How many sweets are in 1 tray? (ii) How many coconut laddoos are in 4 trays? (iii) How many more milk pedas than coconut laddoos are there in 4 trays?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 + 9 = 17 sweets. (ii) 8 × 4 = 32 laddoos. (iii) 36 − 32 = 4 more milk pedas.',
                'options' => [
                    ['(i) 17 sweets, (ii) 32 laddoos, (iii) 4 more milk pedas', true],
                    ['(i) 16 sweets, (ii) 28 laddoos, (iii) 8 more milk pedas', false],
                    ['(i) 17 sweets, (ii) 36 laddoos, (iii) 4 fewer milk pedas', false],
                    ['(i) 18 sweets, (ii) 32 laddoos, (iii) 0 difference', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Play Money & Coins): Shirley arranges 8 coins of ₹10 in a ring around one ₹20 coin. Later she arranges coins in groups of 1, 3, 5, 7, 9, 11 while Shiv arranges them in groups of 2, 4, 6, 8, 10, 12. Answer: (i) How much money is in Shirley\'s coin ring? (ii) Are Shirley\'s group sizes odd or even? (iii) If Shiv adds 1 more coin to his group of 6, will it become odd or even?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) ₹100. (ii) Odd. (iii) 6 + 1 = 7, which is odd.',
                'options' => [
                    ['(i) ₹100, (ii) Odd, (iii) Odd (7)', true],
                    ['(i) ₹80, (ii) Even, (iii) Even (7)', false],
                    ['(i) ₹100, (ii) Even, (iii) Even (8)', false],
                    ['(i) ₹120, (ii) Odd, (iii) Odd (5)', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Patterns Around Us, Board Set-1', $questions);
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
