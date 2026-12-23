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

class Class4MathsChapter3PatternsAroundUsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. Gundappa\'s coconut trees are planted in 6 rows of 5 trees each. If he plants 1 more row of 5 trees, how many trees will he have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 + 5 = 35 coconut trees.',
                'options' => [
                    ['35', true],
                    ['30', false],
                    ['31', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q2. How many cups are there in 6 stacks of 10 cups each?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 10 = 60 cups.',
                'options' => [
                    ['60', true],
                    ['16', false],
                    ['600', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q3. How many coconut laddoos are in 3 of Muniamma\'s trays if each tray has 8 coconut laddoos?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 8 = 24 coconut laddoos.',
                'options' => [
                    ['24', true],
                    ['32', false],
                    ['27', false],
                    ['11', false],
                ],
            ],
            [
                'name' => 'Q4. How many milk pedas are in 2 of Muniamma\'s trays if each tray has 9 milk pedas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 9 = 18 milk pedas.',
                'options' => [
                    ['18', true],
                    ['27', false],
                    ['36', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'Q5. Which set of coins/notes makes ₹36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 × ₹5 (= ₹35) + 1 × ₹1 (= ₹1) = ₹36.',
                'options' => [
                    ['7 coins of ₹5 and 1 coin of ₹1', true],
                    ['6 coins of ₹5 and 1 coin of ₹2', false],
                    ['3 notes of ₹10 and 1 coin of ₹5', false],
                    ['8 coins of ₹5', false],
                ],
            ],
            [
                'name' => 'Q6. In Shirley\'s coin arrangement (page 35), each group of coins has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shirley\'s groups (1, 3, 5, 7, 9, 11) have pairs plus 1 extra unpaired coin.',
                'options' => [
                    ['Pairs plus 1 extra unpaired coin (odd)', true],
                    ['Only complete pairs (even)', false],
                    ['Always 10 coins', false],
                    ['Only 2 coins', false],
                ],
            ],
            [
                'name' => 'Q7. Which of these numbers can be arranged in complete pairs with nothing left over?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 is an even number (6 pairs, 0 left over).',
                'options' => [
                    ['12', true],
                    ['7', false],
                    ['9', false],
                    ['11', false],
                ],
            ],
            [
                'name' => 'Q8. Which of these numbers from page 37 is ODD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '51 ends in 1, so it is odd.',
                'options' => [
                    ['51', true],
                    ['8', false],
                    ['22', false],
                    ['38', false],
                ],
            ],
            [
                'name' => 'Q9. Which of these numbers from page 37 is EVEN?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '52 ends in 2, so it is even.',
                'options' => [
                    ['52', true],
                    ['5', false],
                    ['37', false],
                    ['43', false],
                ],
            ],
            [
                'name' => 'Q10. On the 1–100 Crayon (pages 37–38), which column contains 52, 64, 78, and 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All even numbers are in the right column of the crayon.',
                'options' => [
                    ['The right column', true],
                    ['The left column', false],
                    ['The middle column', false],
                    ['They are not on the crayon', false],
                ],
            ],
            [
                'name' => 'Q11. Which of these numbers from page 38 are BOTH even?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '46 and 154 both end in even digits (6 and 4).',
                'options' => [
                    ['46 and 154', true],
                    ['67 and 99', false],
                    ['30 and 415', false],
                    ['78 and 67', false],
                ],
            ],
            [
                'name' => 'Q12. Which of these numbers from page 38 are BOTH odd?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '67 and 415 both end in odd digits (7 and 5).',
                'options' => [
                    ['67 and 415', true],
                    ['30 and 300', false],
                    ['46 and 78', false],
                    ['154 and 99', false],
                ],
            ],
            [
                'name' => 'Q13. What are the two numbers just before and just after 99?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '98 and 100 (both even).',
                'options' => [
                    ['98 and 100 (both even)', true],
                    ['97 and 101 (both odd)', false],
                    ['98 and 99', false],
                    ['99 and 100', false],
                ],
            ],
            [
                'name' => 'Q14. If you choose digits 4 and 9 without repetition, how many 2-digit EVEN numbers can you make?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only 94 is even (49 is odd), so 1 even number.',
                'options' => [
                    ['1 (94)', true],
                    ['2 (49 and 94)', false],
                    ['0', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q15. If you choose digits 2 and 8 without repetition, how many 2-digit EVEN numbers can you make?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both 28 and 82 end in even digits, so 2 even numbers.',
                'options' => [
                    ['2 (28 and 82)', true],
                    ['1', false],
                    ['0', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q16. On an open book, the right-hand page is 45. What is the left-hand page?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The left page is the preceding number, 44 (even).',
                'options' => [
                    ['44 (even)', true],
                    ['46 (even)', false],
                    ['43 (odd)', false],
                    ['47 (odd)', false],
                ],
            ],
            [
                'name' => 'Q17. Which of these is NOT in the times-2 table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '67 is an odd number, so it is not in the times-2 table.',
                'options' => [
                    ['67', true],
                    ['18', false],
                    ['30', false],
                    ['46', false],
                ],
            ],
            [
                'name' => 'Q18. From 1 to 100, how many numbers are in the left column (odd) of the Crayon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 100 is 50 odd numbers.',
                'options' => [
                    ['50', true],
                    ['49', false],
                    ['51', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 94 is an even number while 49 is an odd number. Reason (R): 94 ends in 4 (even) whereas 49 ends in 9 (odd).',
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
                'name' => 'Q20. Assertion (A): Every number before and after an even number is also even. Reason (R): Even and odd numbers alternate in counting order.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (numbers before and after an even number are odd), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. If Gundappa had 6 rows of 5 coconut trees and plucked 5 coconuts from each tree, find the total trees and total coconuts.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '30 trees and 150 coconuts.',
                'options' => [
                    ['30 trees and 150 coconuts', true],
                    ['25 trees and 125 coconuts', false],
                    ['30 trees and 35 coconuts', false],
                    ['36 trees and 180 coconuts', false],
                ],
            ],
            [
                'name' => 'Q22. How much money is 8 coins of ₹10 plus 1 coin of ₹20?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 × ₹10 + ₹20 = ₹80 + ₹20 = ₹100.',
                'options' => [
                    ['₹100', true],
                    ['₹80', false],
                    ['₹120', false],
                    ['₹90', false],
                ],
            ],
            [
                'name' => 'Q23. Write the odd numbers between 10 and 20.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '11, 13, 15, 17, 19.',
                'options' => [
                    ['11, 13, 15, 17, 19', true],
                    ['10, 12, 14, 16, 18', false],
                    ['11, 12, 13, 14, 15', false],
                    ['13, 15, 17, 19, 21', false],
                ],
            ],
            [
                'name' => 'Q24. State whether each of these is Even or Odd: 300, 415, 154, 99.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '300 (Even), 415 (Odd), 154 (Even), 99 (Odd).',
                'options' => [
                    ['300: Even, 415: Odd, 154: Even, 99: Odd', true],
                    ['300: Odd, 415: Even, 154: Odd, 99: Even', false],
                    ['300: Even, 415: Even, 154: Even, 99: Odd', false],
                    ['300: Even, 415: Odd, 154: Odd, 99: Odd', false],
                ],
            ],
            [
                'name' => 'Q25. Write the numbers just before and just after 46, and state if they are odd or even.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '45 and 47; both are odd.',
                'options' => [
                    ['45 and 47 (both odd)', true],
                    ['44 and 48 (both even)', false],
                    ['45 (even) and 47 (odd)', false],
                    ['45 and 47 (both even)', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Muniamma has 6 stacks of 10 cups and 4 trays with 8 coconut laddoos + 9 milk pedas each. Find: (a) total cups, (b) total laddoos, and (c) total pedas.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 60 cups, (b) 32 laddoos, (c) 36 pedas.',
                'options' => [
                    ['(a) 60 cups, (b) 32 laddoos, (c) 36 pedas', true],
                    ['(a) 50 cups, (b) 24 laddoos, (c) 27 pedas', false],
                    ['(a) 60 cups, (b) 36 laddoos, (c) 32 pedas', false],
                    ['(a) 16 cups, (b) 32 laddoos, (c) 36 pedas', false],
                ],
            ],
            [
                'name' => 'Q27. Explain why Shiv\'s coin numbers (2, 4, 6, 8, 10, 12) are called even and Shirley\'s coin numbers (1, 3, 5, 7, 9, 11) are called odd.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shiv\'s coins can all be paired into groups of 2 with none left over (even). Shirley\'s coins always leave 1 single coin unpaired (odd).',
                'options' => [
                    ['Shiv\'s coins form complete pairs with 0 left over (even); Shirley\'s leave 1 extra unpaired coin (odd)', true],
                    ['Shiv\'s coins are bigger in size than Shirley\'s', false],
                    ['Shirley\'s coins form complete pairs while Shiv\'s leave 1 extra', false],
                    ['Even numbers are always larger than 10', false],
                ],
            ],
            [
                'name' => 'Q28. Sort these 11 numbers from page 37 into Odd and Even: 5, 8, 22, 36, 37, 51, 52, 30, 43, 69, 38.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Odd (5 numbers): 5, 37, 51, 43, 69. Even (6 numbers): 8, 22, 36, 52, 30, 38.',
                'options' => [
                    ['Odd: 5, 37, 51, 43, 69; Even: 8, 22, 36, 52, 30, 38', true],
                    ['Odd: 8, 22, 36, 52, 30, 38; Even: 5, 37, 51, 43, 69', false],
                    ['Odd: 5, 37, 51, 69; Even: 8, 22, 36, 52, 30, 43, 38', false],
                    ['Odd: 5, 37, 43, 38; Even: 8, 22, 36, 51, 52, 30, 69', false],
                ],
            ],
            [
                'name' => 'Q29. Using digits 4 and 7 without repetition, form two 2-digit numbers and identify which is even and which is odd. Then use digits 2 and 6 to make two 2-digit even numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From 4 and 7: 74 (even) and 47 (odd). From 2 and 6: 26 and 62 (both even).',
                'options' => [
                    ['From 4 & 7: 74 (even) and 47 (odd); From 2 & 6: 26 and 62 (both even)', true],
                    ['From 4 & 7: 47 (even) and 74 (odd); From 2 & 6: 26 (odd) and 62 (even)', false],
                    ['From 4 & 7: both are odd; From 2 & 6: both are odd', false],
                    ['From 4 & 7: 44 and 77', false],
                ],
            ],
            [
                'name' => 'Q30. Explain what Shiv wondered on page 38 ("whether both numbers before and after an even number will be odd") and prove it using 3 examples.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Yes, Shiv is right! Examples: around 20 → 19 and 21 (both odd); around 30 → 29 and 31 (both odd); around 46 → 45 and 47 (both odd).',
                'options' => [
                    ['Yes, Shiv is right: 19, 20, 21; 29, 30, 31; 45, 46, 47 — neighbours of an even number are always odd', true],
                    ['No, neighbours of an even number are also even (18, 20, 22)', false],
                    ['One neighbour is odd and the other is even', false],
                    ['It works only for single-digit even numbers', false],
                ],
            ],
            [
                'name' => 'Q31. Show how to make ₹125 and ₹183 with play money of ₹10, ₹5, ₹2, and ₹1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '₹125 = twelve ₹10 + one ₹5. ₹183 = eighteen ₹10 + one ₹2 + one ₹1.',
                'options' => [
                    ['₹125: 12×₹10 + 1×₹5; ₹183: 18×₹10 + 1×₹2 + 1×₹1', true],
                    ['₹125: 12×₹10 + 1×₹1; ₹183: 18×₹10 + 1×₹5', false],
                    ['₹125: 10×₹10 + 2×₹5; ₹183: 18×₹10 + 2×₹2', false],
                    ['₹125: 13×₹10; ₹183: 19×₹10', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain how to identify whether any number is even or odd using three different methods from Chapter 3: (1) Pairing coins, (2) Times-2 table, and (3) Checking the ones digit.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Pairing: if all items pair up with 0 left, it is even; if 1 is left, it is odd. (2) Times-2 table: all multiples of 2 are even. (3) Ones digit: numbers ending in 0, 2, 4, 6, 8 are even; numbers ending in 1, 3, 5, 7, 9 are odd.',
                'options' => [
                    ['(1) Pairing (0 left = even, 1 left = odd); (2) Times-2 multiples are all even; (3) Ones digit 0,2,4,6,8 = even, 1,3,5,7,9 = odd', true],
                    ['(1) Pairing leaves 2 for even; (2) Times-2 has odd numbers; (3) Check tens digit', false],
                    ['Only numbers below 20 can be paired', false],
                    ['Ones digit 5 is even', false],
                ],
            ],
            [
                'name' => 'Q33. Write down 10 consecutive numbers starting from 75 (75 to 84), label each as Even or Odd, and explain two patterns you observe.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '75(O), 76(E), 77(O), 78(E), 79(O), 80(E), 81(O), 82(E), 83(O), 84(E). Pattern 1: Even and odd alternate strictly (5 odd, 5 even). Pattern 2: Every odd number has even neighbours, and every even number has odd neighbours.',
                'options' => [
                    ['75(O), 76(E), 77(O), 78(E), 79(O), 80(E), 81(O), 82(E), 83(O), 84(E); alternating pattern (5 odd, 5 even) and opposite-parity neighbours', true],
                    ['All 10 numbers are even except 75', false],
                    ['There are 6 odd and 4 even numbers', false],
                    ['75(E), 76(O), 77(E)...', false],
                ],
            ],
            [
                'name' => 'Q34. Solve and explain the counting & grouping problems: (a) 6 × 5 coconut trees and 5 coconuts per tree, (b) 6 stacks of 10 cups, (c) 4 trays with 8 laddoos and 9 pedas each, and (d) 8 × ₹10 + 1 × ₹20 coin pattern.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 30 trees, 150 coconuts. (b) 60 cups. (c) 32 laddoos + 36 pedas = 68 sweets. (d) ₹80 + ₹20 = ₹100.',
                'options' => [
                    ['(a) 30 trees, 150 coconuts; (b) 60 cups; (c) 32 laddoos, 36 pedas (68 sweets); (d) ₹100', true],
                    ['(a) 25 trees, 125 coconuts; (b) 50 cups; (c) 24 laddoos, 28 pedas; (d) ₹80', false],
                    ['(a) 30 trees, 35 coconuts; (b) 16 cups; (c) 17 sweets; (d) ₹120', false],
                    ['(a) 35 trees, 175 coconuts; (b) 70 cups; (c) 40 laddoos, 45 pedas; (d) ₹90', false],
                ],
            ],
            [
                'name' => 'Q35. Explain the even-odd pattern on the 1–100 Crayons Arrangement (pages 37–38) and in Shirley\'s open Maths book, and answer whether there are more even or odd numbers from 1 to 100.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'On the Crayon, left column = odd (1, 3, ..., 99) and right column = even (2, 4, ..., 100). In an open book, left pages are even and right pages are odd. From 1 to 100, there are 50 odd and 50 even numbers — equal!',
                'options' => [
                    ['Crayon: left column odd (1–99), right column even (2–100); Book: left page even, right page odd; 1–100 has equal even & odd (50 each)', true],
                    ['Crayon: left column even, right column odd; 1–100 has 55 odd and 45 even', false],
                    ['Book: both pages are odd', false],
                    ['There are more even numbers than odd numbers from 1 to 100', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Crayon Number Column): A student looks at the pink Crayon from 1 to 100. Row 1 has [1 | 2], Row 2 has [3 | 4], ..., Row 50 has [99 | 100]. Answer: (i) Which numbers are in Row 10? (ii) Are the numbers in the right column odd or even? (iii) How many rows are there in total from 1 to 100?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Row 10 has 19 and 20 (since 10 × 2 = 20). (ii) Even. (iii) 50 rows.',
                'options' => [
                    ['(i) 19 and 20, (ii) Even, (iii) 50 rows', true],
                    ['(i) 10 and 11, (ii) Odd, (iii) 100 rows', false],
                    ['(i) 21 and 22, (ii) Even, (iii) 25 rows', false],
                    ['(i) 18 and 19, (ii) Odd, (iii) 50 rows', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Gundappa\'s Harvest): Gundappa has 30 coconut trees in 6 rows of 5. He plucks 5 coconuts from each tree and packs them into bags of 10 coconuts each. Answer: (i) Total coconuts plucked? (ii) Is 150 an even or odd number? (iii) How many bags of 10 coconuts can he fill?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 30 × 5 = 150 coconuts. (ii) Even (ends in 0). (iii) 150 ÷ 10 = 15 bags.',
                'options' => [
                    ['(i) 150 coconuts, (ii) Even, (iii) 15 bags', true],
                    ['(i) 120 coconuts, (ii) Even, (iii) 12 bags', false],
                    ['(i) 150 coconuts, (ii) Odd, (iii) 15 bags', false],
                    ['(i) 35 coconuts, (ii) Odd, (iii) 3 bags', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Pairing Coins): Shiv has 12 coins and Shirley has 9 coins. They pair them up in twos. Answer: (i) How many pairs does Shiv make? (ii) How many pairs and leftover coins does Shirley have? (iii) If Shirley gets 1 more coin, will her total be even or odd?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 ÷ 2 = 6 pairs (0 left). (ii) 4 pairs + 1 leftover coin. (iii) 9 + 1 = 10, which is even.',
                'options' => [
                    ['(i) 6 pairs, (ii) 4 pairs + 1 left, (iii) Even (10)', true],
                    ['(i) 5 pairs, (ii) 4 pairs + 2 left, (iii) Odd (10)', false],
                    ['(i) 6 pairs, (ii) 5 pairs + 0 left, (iii) Odd (11)', false],
                    ['(i) 4 pairs, (ii) 3 pairs + 1 left, (iii) Even (8)', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Patterns Around Us, Board Set-4', $questions);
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
