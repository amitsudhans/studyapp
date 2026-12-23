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

class Class4MathsChapter3PatternsAroundUsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. In Gundappa\'s orchard (page 34), if there are 6 rows with 5 trees in each row, how many trees are in 3 rows?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 5 = 15 coconut trees.',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['20', false],
                    ['30', false],
                ],
            ],
            [
                'name' => 'Q2. If Muniamma has 60 cups arranged in stacks of 10, how many stacks of cups are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 ÷ 10 = 6 stacks.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['10', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q3. How many sweets (coconut laddoos + milk pedas) are in all 4 of Muniamma\'s trays combined (17 per tray)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '17 × 4 = 68 sweets.',
                'options' => [
                    ['68', true],
                    ['34', false],
                    ['51', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q4. Which set of play money makes ₹125?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × ₹10 = ₹120, plus 1 × ₹5 = ₹125.',
                'options' => [
                    ['12 notes/coins of ₹10 and 1 coin of ₹5', true],
                    ['10 notes/coins of ₹10 and 1 coin of ₹5', false],
                    ['12 notes/coins of ₹10 and 1 coin of ₹2', false],
                    ['11 notes/coins of ₹10 and 1 coin of ₹5', false],
                ],
            ],
            [
                'name' => 'Q5. Which of the following numbers is in Shiv\'s paired (even) coin arrangement?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shiv\'s paired arrangement has 2, 4, 6, 8, 10, 12.',
                'options' => [
                    ['8', true],
                    ['3', false],
                    ['5', false],
                    ['11', false],
                ],
            ],
            [
                'name' => 'Q6. Which of the following numbers is in Shirley\'s unpaired (odd) coin arrangement?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shirley\'s odd arrangement has 1, 3, 5, 7, 9, 11.',
                'options' => [
                    ['9', true],
                    ['4', false],
                    ['6', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q7. How many even numbers are there between 1 and 20 (from 2 to 20)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2, 4, 6, 8, 10, 12, 14, 16, 18, 20 → 10 even numbers.',
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['9', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q8. On page 37, which shape is drawn around EVEN numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The instructions say: "Circle the odd numbers and put a square around each even number."',
                'options' => [
                    ['A square', true],
                    ['A circle', false],
                    ['A triangle', false],
                    ['A star', false],
                ],
            ],
            [
                'name' => 'Q9. On page 37, which shape is drawn around ODD numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Odd numbers are circled.',
                'options' => [
                    ['A circle', true],
                    ['A square', false],
                    ['A hexagon', false],
                    ['A pentagon', false],
                ],
            ],
            [
                'name' => 'Q10. Which of these numbers is EVEN?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 ends in 0, so it is even.',
                'options' => [
                    ['30', true],
                    ['37', false],
                    ['43', false],
                    ['51', false],
                ],
            ],
            [
                'name' => 'Q11. Which of these numbers is ODD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '99 ends in 9, so it is odd.',
                'options' => [
                    ['99', true],
                    ['46', false],
                    ['78', false],
                    ['154', false],
                ],
            ],
            [
                'name' => 'Q12. If you make two 2-digit numbers using the digits 3 and 8 without repetition, which one is ODD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The two numbers are 38 and 83. 83 ends in 3, so 83 is odd.',
                'options' => [
                    ['83', true],
                    ['38', false],
                    ['88', false],
                    ['30', false],
                ],
            ],
            [
                'name' => 'Q13. What are the two numbers before and after 78?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '77 and 79 (both odd).',
                'options' => [
                    ['77 and 79', true],
                    ['76 and 80', false],
                    ['77 and 78', false],
                    ['78 and 79', false],
                ],
            ],
            [
                'name' => 'Q14. What are the two numbers before and after 67?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '66 and 68 (both even).',
                'options' => [
                    ['66 and 68', true],
                    ['65 and 69', false],
                    ['66 and 67', false],
                    ['67 and 68', false],
                ],
            ],
            [
                'name' => 'Q15. On the 1–100 Crayon (pages 37–38), which number sits right next to 49 in the same row?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each row has an odd number on the left and the next even number on the right: [49 | 50].',
                'options' => [
                    ['50', true],
                    ['48', false],
                    ['51', false],
                    ['47', false],
                ],
            ],
            [
                'name' => 'Q16. On the 1–100 Crayon, which number sits right next to 99 in the bottom row?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The bottom row is [99 | 100].',
                'options' => [
                    ['100', true],
                    ['98', false],
                    ['97', false],
                    ['101', false],
                ],
            ],
            [
                'name' => 'Q17. If you add 1 to any even number, what kind of number do you get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An even number + 1 is always an odd number (e.g., 8 + 1 = 9).',
                'options' => [
                    ['An odd number', true],
                    ['An even number', false],
                    ['Always zero', false],
                    ['Always 10', false],
                ],
            ],
            [
                'name' => 'Q18. If you add 1 to any odd number, what kind of number do you get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An odd number + 1 is always an even number (e.g., 5 + 1 = 6).',
                'options' => [
                    ['An even number', true],
                    ['An odd number', false],
                    ['Always 1', false],
                    ['Cannot be told', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Both 66 and 68 (before and after 67) are even numbers. Reason (R): The neighbours immediately before and after any odd number are always even.',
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
                'name' => 'Q20. Assertion (A): The number 16 formed from digits 1 and 6 is odd. Reason (R): A number ending in 6 is an even number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (16 is even), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Gundappa plucked 5 coconuts from each of 30 trees. Write the multiplication sentence and the total.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '30 × 5 = 150 coconuts.',
                'options' => [
                    ['30 × 5 = 150 coconuts', true],
                    ['30 + 5 = 35 coconuts', false],
                    ['30 ÷ 5 = 6 coconuts', false],
                    ['25 × 5 = 125 coconuts', false],
                ],
            ],
            [
                'name' => 'Q22. Show how to make ₹183 using ₹10, ₹2, and ₹1 play money.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '18 × ₹10 (= ₹180) + 1 × ₹2 (= ₹2) + 1 × ₹1 (= ₹1) = ₹183.',
                'options' => [
                    ['18 × ₹10 + 1 × ₹2 + 1 × ₹1', true],
                    ['18 × ₹10 + 1 × ₹5', false],
                    ['10 × ₹10 + 8 × ₹10 + 1 × ₹1', false],
                    ['18 × ₹10 + 2 × ₹2', false],
                ],
            ],
            [
                'name' => 'Q23. Circle the odd numbers and underline/square the even numbers from: 22, 37, 52, 43, 30, 69.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Odd: 37, 43, 69. Even: 22, 52, 30.',
                'options' => [
                    ['Odd: 37, 43, 69; Even: 22, 52, 30', true],
                    ['Odd: 22, 52, 30; Even: 37, 43, 69', false],
                    ['Odd: 37, 52, 69; Even: 22, 43, 30', false],
                    ['Odd: 37, 43; Even: 22, 52, 30, 69', false],
                ],
            ],
            [
                'name' => 'Q24. Write the next 3 even numbers after 36, and the next 3 odd numbers after 37.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Even after 36: 38, 40, 42. Odd after 37: 39, 41, 43.',
                'options' => [
                    ['Even: 38, 40, 42; Odd: 39, 41, 43', true],
                    ['Even: 37, 39, 41; Odd: 38, 40, 42', false],
                    ['Even: 38, 39, 40; Odd: 41, 42, 43', false],
                    ['Even: 40, 42, 44; Odd: 41, 43, 45', false],
                ],
            ],
            [
                'name' => 'Q25. How many even numbers and how many odd numbers are there in any 10 consecutive numbers?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'There are always 5 even numbers and 5 odd numbers.',
                'options' => [
                    ['5 even and 5 odd', true],
                    ['6 even and 4 odd', false],
                    ['4 even and 6 odd', false],
                    ['It depends on where you start', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain how Muniamma\'s tray pattern helps count 32 coconut laddoos and 36 milk pedas without counting every sweet one by one.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'All 4 trays have the same pattern: 8 coconut laddoos (two diagonals of 4) and 9 milk pedas (vertical 5 + horizontal 4). Multiplying by 4 gives 8 × 4 = 32 laddoos and 9 × 4 = 36 pedas.',
                'options' => [
                    ['Each tray has 8 laddoos and 9 pedas; multiplying by 4 trays gives 32 laddoos and 36 pedas', true],
                    ['Each tray has 10 laddoos and 10 pedas; 4 trays = 40 each', false],
                    ['You have to unstack and count all 68 sweets one by one', false],
                    ['Each tray has 4 laddoos and 5 pedas', false],
                ],
            ],
            [
                'name' => 'Q27. Describe how Shiv and Shirley arranged their coins on page 35, and explain why Shiv\'s numbers are even while Shirley\'s are odd.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shiv arranged coins in complete pairs (2, 4, 6, 8, 10, 12), leaving 0 extra coins — these are even. Shirley arranged coins in pairs with 1 extra coin left over (1, 3, 5, 7, 9, 11) — these are odd.',
                'options' => [
                    ['Shiv made complete pairs (even: 2, 4, 6, 8, 10, 12); Shirley had 1 unpaired coin left (odd: 1, 3, 5, 7, 9, 11)', true],
                    ['Shiv had 1 extra coin; Shirley made complete pairs', false],
                    ['Both arranged coins in triangles', false],
                    ['Shiv\'s numbers are 1, 2, 3, 4, 5, 6', false],
                ],
            ],
            [
                'name' => 'Q28. Check whether the following numbers are even or odd and give the reason for each: 30, 67, 154, 415, 300, 99.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '30, 154, 300 end in 0 or 4, so they are even. 67, 415, 99 end in 7, 5, or 9, so they are odd.',
                'options' => [
                    ['Even: 30, 154, 300 (ones digit 0 or 4); Odd: 67, 415, 99 (ones digit 7, 5, or 9)', true],
                    ['Even: 67, 415, 99; Odd: 30, 154, 300', false],
                    ['Even: 30, 67, 300; Odd: 154, 415, 99', false],
                    ['Only 30 is even', false],
                ],
            ],
            [
                'name' => 'Q29. Using digits 2, 5, and 7 (picking two digits at a time without repetition), write all possible 2-digit EVEN numbers and all possible 2-digit ODD numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Even (must end in 2): 52, 72. Odd (must end in 5 or 7): 25, 75, 27, 57.',
                'options' => [
                    ['Even: 52, 72; Odd: 25, 75, 27, 57', true],
                    ['Even: 25, 27; Odd: 52, 72, 75, 57', false],
                    ['Even: 22, 52, 72; Odd: 55, 77', false],
                    ['No even numbers can be formed', false],
                ],
            ],
            [
                'name' => 'Q30. Write 10 consecutive numbers starting from 51 (51 to 60), label each as O (Odd) or E (Even), and verify Shiv\'s and Shirley\'s rule about neighbours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '51(O), 52(E), 53(O), 54(E), 55(O), 56(E), 57(O), 58(E), 59(O), 60(E). Every odd number has even neighbours and every even number has odd neighbours.',
                'options' => [
                    ['51(O), 52(E), 53(O), 54(E), 55(O), 56(E), 57(O), 58(E), 59(O), 60(E); odd has even neighbours and even has odd neighbours', true],
                    ['51(E), 52(O), 53(E)...', false],
                    ['51 to 55 are odd, 56 to 60 are even', false],
                    ['60 has even neighbours', false],
                ],
            ],
            [
                'name' => 'Q31. Explain why all numbers in the times-2 table are even, and state whether the times-4 table also has only even numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'All numbers in the times-2 table are multiples of 2 (made of pairs), so they are even. Yes, the times-4 table (4, 8, 12, 16, ...) also has only even numbers because every 4 is two pairs of 2.',
                'options' => [
                    ['Times-2 numbers are multiples of 2 (pairs), so all are even; times-4 numbers are also all even because 4 = 2 pairs', true],
                    ['Times-2 has odd numbers; times-4 has only odd numbers', false],
                    ['Times-4 table has alternating odd and even numbers', false],
                    ['Only 2 and 4 are even', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Show how to count using grouping in three situations from page 34: (a) 6 rows of 5 coconut trees and 5 coconuts per tree, (b) 6 stacks of 10 cups, and (c) 4 trays of 8 laddoos and 9 pedas.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6 × 5 = 30 trees; 30 × 5 = 150 coconuts. (b) 6 × 10 = 60 cups. (c) 4 × 8 = 32 laddoos; 4 × 9 = 36 pedas (total 68 sweets).',
                'options' => [
                    ['(a) 30 trees, 150 coconuts; (b) 60 cups; (c) 32 laddoos, 36 pedas (68 sweets)', true],
                    ['(a) 25 trees, 100 coconuts; (b) 40 cups; (c) 16 laddoos, 18 pedas', false],
                    ['(a) 11 trees, 55 coconuts; (b) 16 cups; (c) 12 laddoos, 13 pedas', false],
                    ['(a) 30 trees, 60 coconuts; (b) 60 cups; (c) 36 laddoos, 32 pedas', false],
                ],
            ],
            [
                'name' => 'Q33. Show two different ways to make each of ₹36, ₹125, and ₹183 using play money of denominations ₹10, ₹5, ₹2, and ₹1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '₹36: (1) 3×₹10 + 1×₹5 + 1×₹1; (2) 7×₹5 + 1×₹1. ₹125: (1) 12×₹10 + 1×₹5; (2) 10×₹10 + 5×₹5. ₹183: (1) 18×₹10 + 1×₹2 + 1×₹1; (2) 17×₹10 + 2×₹5 + 1×₹2 + 1×₹1.',
                'options' => [
                    ['₹36: 3×₹10+1×₹5+1×₹1 or 7×₹5+1×₹1; ₹125: 12×₹10+1×₹5 or 10×₹10+5×₹5; ₹183: 18×₹10+1×₹2+1×₹1 or 17×₹10+2×₹5+1×₹2+1×₹1', true],
                    ['₹36: 3×₹10+1×₹5; ₹125: 12×₹10+1×₹2; ₹183: 18×₹10+1×₹5', false],
                    ['Only 1 way exists to make any amount', false],
                    ['₹183 cannot be made without a ₹100 note', false],
                ],
            ],
            [
                'name' => 'Q34. Describe the complete 1–100 Crayons Arrangement (pages 37–38), how even and odd numbers are placed, and how many even and odd numbers exist from 1 to 100.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The 1–100 Crayon has 50 rows of 2 numbers each: [1|2], [3|4], ..., [99|100]. All odd numbers (1, 3, ..., 99) are in the left column, and all even numbers (2, 4, ..., 100) are in the right column. There are 50 odd numbers and 50 even numbers (equal).',
                'options' => [
                    ['50 rows of 2: left column has 50 odd numbers (1–99), right column has 50 even numbers (2–100); equal count (50 each)', true],
                    ['Left column has even numbers and right column has odd numbers', false],
                    ['There are 51 odd numbers and 49 even numbers', false],
                    ['The crayon goes only up to 50', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to test whether any 2-digit or 3-digit number is even or odd, and test: 5, 8, 22, 36, 37, 51, 52, 69, 300, 415.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Look at the ones (last) digit: 0, 2, 4, 6, 8 → even; 1, 3, 5, 7, 9 → odd. Even: 8, 22, 36, 52, 300. Odd: 5, 37, 51, 69, 415.',
                'options' => [
                    ['Check ones digit (0,2,4,6,8 = even; 1,3,5,7,9 = odd); Even: 8, 22, 36, 52, 300; Odd: 5, 37, 51, 69, 415', true],
                    ['Check first digit; Even: 5, 37, 51, 69, 415; Odd: 8, 22, 36, 52, 300', false],
                    ['Even: 8, 22, 36, 52, 415; Odd: 5, 37, 51, 69, 300', false],
                    ['Only 300 is even because it ends in 00', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Coin Ring Pattern): Shirley arranges 8 coins of ₹10 in a circle around one ₹20 coin in the centre. Answer: (i) What is the value of the 8 outer coins? (ii) What is the total value including the centre coin? (iii) If she replaces the ₹20 coin with a ₹10 coin, what is the new total?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 × ₹10 = ₹80. (ii) ₹80 + ₹20 = ₹100. (iii) ₹80 + ₹10 = ₹90.',
                'options' => [
                    ['(i) ₹80, (ii) ₹100, (iii) ₹90', true],
                    ['(i) ₹40, (ii) ₹60, (iii) ₹50', false],
                    ['(i) ₹80, (ii) ₹90, (iii) ₹100', false],
                    ['(i) ₹100, (ii) ₹120, (iii) ₹110', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Open Maths Book): Shirley opens her Class 4 Maths book and looks at the page numbers on the left and right pages (for example, pages 36 and 37). Answer: (i) Is the left page number even or odd? (ii) Is the right page number even or odd? (iii) What will the page numbers be when she turns one page forward?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Even (36). (ii) Odd (37). (iii) 38 (even) and 39 (odd).',
                'options' => [
                    ['(i) Even, (ii) Odd, (iii) 38 and 39', true],
                    ['(i) Odd, (ii) Even, (iii) 38 and 39', false],
                    ['(i) Even, (ii) Even, (iii) 37 and 38', false],
                    ['(i) Odd, (ii) Odd, (iii) 39 and 40', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Digit Cards 1 and 6): A teacher gives students digit cards 1 and 6 to form 2-digit numbers without repeating digits. Answer: (i) Write both 2-digit numbers formed. (ii) Which one is even? (iii) What are the two numbers before and after the even number?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 16 and 61. (ii) 16 is even. (iii) 15 and 17 (both odd).',
                'options' => [
                    ['(i) 16 and 61, (ii) 16, (iii) 15 and 17', true],
                    ['(i) 16 and 61, (ii) 61, (iii) 60 and 62', false],
                    ['(i) 11 and 66, (ii) 66, (iii) 65 and 67', false],
                    ['(i) 16 and 61, (ii) 16, (iii) 14 and 18', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Patterns Around Us, Board Set-3', $questions);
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
