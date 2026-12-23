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

class Class4MathsChapter3PatternsAroundUsBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. In Gundappa\'s coconut orchard (page 34), which view of the trees is shown in the grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The diagram labels it as "Top View" of the 30 coconut trees.',
                'options' => [
                    ['Top View', true],
                    ['Bottom View', false],
                    ['Inside View', false],
                    ['Back View', false],
                ],
            ],
            [
                'name' => 'Q2. If Muniamma has 6 stacks of 10 cups each and she adds 1 more stack of 10 cups, how many cups will she have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 10 = 70 cups.',
                'options' => [
                    ['70', true],
                    ['61', false],
                    ['65', false],
                    ['80', false],
                ],
            ],
            [
                'name' => 'Q3. In Muniamma\'s sweet trays (4 trays stacked), each tray has 8 coconut laddoos and 9 milk pedas. How many sweets are in 1 tray?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 + 9 = 17 sweets per tray.',
                'options' => [
                    ['17', true],
                    ['16', false],
                    ['18', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q4. Which of these combinations of ₹10, ₹5, ₹2, and ₹1 makes ₹36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × ₹10 + 1 × ₹5 + 1 × ₹1 = 30 + 5 + 1 = ₹36.',
                'options' => [
                    ['3 × ₹10 + 1 × ₹5 + 1 × ₹1', true],
                    ['3 × ₹10 + 2 × ₹2', false],
                    ['2 × ₹10 + 3 × ₹5', false],
                    ['4 × ₹10 − ₹2', false],
                ],
            ],
            [
                'name' => 'Q5. In Shirley\'s coin arrangement (page 35), she has groups of 1, 3, 5, 7, 9, and 11 coins. These numbers are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Numbers that cannot be arranged in complete pairs (leaving 1 extra) are odd numbers.',
                'options' => [
                    ['Odd numbers', true],
                    ['Even numbers', false],
                    ['Zero numbers', false],
                    ['Square-only numbers', false],
                ],
            ],
            [
                'name' => 'Q6. In Shiv\'s coin arrangement (page 35), he has groups of 2, 4, 6, 8, 10, and 12 coins. These numbers are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Numbers arranged in complete pairs are called even numbers.',
                'options' => [
                    ['Even numbers', true],
                    ['Odd numbers', false],
                    ['Single numbers', false],
                    ['Unpaired numbers', false],
                ],
            ],
            [
                'name' => 'Q7. How many odd numbers are there between 1 and 20 (including 1 and 19)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 3, 5, 7, 9, 11, 13, 15, 17, 19 → 10 odd numbers.',
                'options' => [
                    ['10', true],
                    ['9', false],
                    ['11', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q8. Which of the following numbers from page 37 is an EVEN number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 ends in 6, so it is even.',
                'options' => [
                    ['36', true],
                    ['5', false],
                    ['51', false],
                    ['69', false],
                ],
            ],
            [
                'name' => 'Q9. Which of the following numbers from page 37 is an ODD number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '69 ends in 9, so it is odd.',
                'options' => [
                    ['69', true],
                    ['22', false],
                    ['30', false],
                    ['52', false],
                ],
            ],
            [
                'name' => 'Q10. On the Crayons Arrangement (page 37–38), which numbers appear in the right-hand column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The right-hand column has 2, 4, 6, 8, ..., 100 (all even numbers).',
                'options' => [
                    ['All even numbers (2, 4, 6, ..., 100)', true],
                    ['All odd numbers (1, 3, 5, ..., 99)', false],
                    ['Only multiples of 5', false],
                    ['Only 1-digit numbers', false],
                ],
            ],
            [
                'name' => 'Q11. Which of these numbers from page 38 is ODD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '415 ends in 5, so it is odd.',
                'options' => [
                    ['415', true],
                    ['30', false],
                    ['78', false],
                    ['300', false],
                ],
            ],
            [
                'name' => 'Q12. Which 2-digit number made from digits 1 and 6 is ODD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '61 ends in 1, so it is odd.',
                'options' => [
                    ['61', true],
                    ['16', false],
                    ['60', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q13. What is the ones digit of EVERY even number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every even number ends in 0, 2, 4, 6, or 8.',
                'options' => [
                    ['0, 2, 4, 6, or 8', true],
                    ['1, 3, 5, 7, or 9', false],
                    ['Only 0 or 5', false],
                    ['Only 2 or 4', false],
                ],
            ],
            [
                'name' => 'Q14. What is the ones digit of EVERY odd number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every odd number ends in 1, 3, 5, 7, or 9.',
                'options' => [
                    ['1, 3, 5, 7, or 9', true],
                    ['0, 2, 4, 6, or 8', false],
                    ['Only 1 or 9', false],
                    ['Only 3 or 7', false],
                ],
            ],
            [
                'name' => 'Q15. If a number is 46, what are the numbers just before and just after it, and are they odd or even?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 and 47; both are odd numbers.',
                'options' => [
                    ['45 and 47 — both are odd', true],
                    ['45 and 47 — both are even', false],
                    ['44 and 48 — both are even', false],
                    ['45 (even) and 47 (odd)', false],
                ],
            ],
            [
                'name' => 'Q16. In a textbook, if the left-hand page is numbered 38, what will the right-hand page number be?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The next consecutive page is 39 (odd).',
                'options' => [
                    ['39 (odd)', true],
                    ['40 (even)', false],
                    ['37 (odd)', false],
                    ['38 (even)', false],
                ],
            ],
            [
                'name' => 'Q17. Which of these is in the times-2 table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 = 2 × 12 is in the times-2 table (even).',
                'options' => [
                    ['24', true],
                    ['23', false],
                    ['37', false],
                    ['51', false],
                ],
            ],
            [
                'name' => 'Q18. Which pair of numbers has ONE even and ONE odd number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 is even and 61 is odd.',
                'options' => [
                    ['16 and 61', true],
                    ['30 and 46', false],
                    ['67 and 99', false],
                    ['78 and 154', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Every number in the times-2 table is an even number. Reason (R): Multiplying any whole number by 2 gives a number that can be arranged in complete pairs.',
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
                'name' => 'Q20. Assertion (A): 415 is an even number because its first digit is 4. Reason (R): Whether a number is even or odd depends on its last (ones) digit, not its first digit.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (415 ends in 5, so it is odd), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Find the total number of cups if Muniamma has 6 stacks of 10 cups each.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 × 10 = 60 cups.',
                'options' => [
                    ['60 cups', true],
                    ['16 cups', false],
                    ['50 cups', false],
                    ['70 cups', false],
                ],
            ],
            [
                'name' => 'Q22. How many total coconut laddoos and milk pedas are in 4 trays if each tray has 8 laddoos and 9 pedas?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 × 4 = 32 laddoos and 9 × 4 = 36 pedas (68 sweets total).',
                'options' => [
                    ['32 laddoos and 36 pedas (68 total)', true],
                    ['24 laddoos and 27 pedas (51 total)', false],
                    ['36 laddoos and 32 pedas (68 total)', false],
                    ['8 laddoos and 9 pedas (17 total)', false],
                ],
            ],
            [
                'name' => 'Q23. Write the even numbers between 11 and 20.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12, 14, 16, 18, 20 (or 12, 14, 16, 18 if strictly between).',
                'options' => [
                    ['12, 14, 16, 18, 20', true],
                    ['11, 13, 15, 17, 19', false],
                    ['12, 15, 18, 20', false],
                    ['10, 12, 14, 16', false],
                ],
            ],
            [
                'name' => 'Q24. Explain why 67 and 99 are odd numbers while 78 and 300 are even numbers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '67 and 99 end in odd digits (7 and 9), so they cannot be paired completely. 78 and 300 end in even digits (8 and 0), so they are even.',
                'options' => [
                    ['67 and 99 end in odd digits (7, 9); 78 and 300 end in even digits (8, 0)', true],
                    ['67 and 99 are smaller than 300', false],
                    ['78 and 300 start with odd/even digits', false],
                    ['All 2-digit numbers are odd', false],
                ],
            ],
            [
                'name' => 'Q25. Give an example of an even number and show that the numbers just before and just after it are both odd.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Take 20 (even): the number before is 19 (odd) and the number after is 21 (odd).',
                'options' => [
                    ['20 (even): before is 19 (odd) and after is 21 (odd)', true],
                    ['21 (even): before is 20 (odd) and after is 22 (odd)', false],
                    ['20 (even): before is 18 (even) and after is 22 (even)', false],
                    ['10 (even): before is 9 (even) and after is 11 (odd)', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. How does grouping help Gundappa count 30 coconut trees and 150 coconuts quickly?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Grouping trees into 6 equal rows of 5 makes counting easy: 6 × 5 = 30 trees. Since each tree gives 5 coconuts, 30 groups of 5 = 150 coconuts.',
                'options' => [
                    ['6 rows of 5 = 30 trees; 30 groups of 5 coconuts = 150 coconuts', true],
                    ['Count every coconut individually without grouping', false],
                    ['6 + 5 = 11 trees; 11 × 5 = 55 coconuts', false],
                    ['5 rows of 5 = 25 trees; 25 × 5 = 125 coconuts', false],
                ],
            ],
            [
                'name' => 'Q27. Make ₹125 and ₹183 using play money of denominations ₹10, ₹5, ₹2, and ₹1 in two steps.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '₹125 = twelve ₹10 notes/coins + one ₹5 coin. ₹183 = eighteen ₹10 notes/coins + one ₹2 coin + one ₹1 coin.',
                'options' => [
                    ['₹125: 12×₹10 + 1×₹5; ₹183: 18×₹10 + 1×₹2 + 1×₹1', true],
                    ['₹125: 10×₹10 + 1×₹5; ₹183: 15×₹10 + 1×₹2', false],
                    ['₹125: 12×₹10 + 1×₹2; ₹183: 18×₹10 + 1×₹5', false],
                    ['₹125: 25×₹5; ₹183: 18×₹10 + 1×₹5', false],
                ],
            ],
            [
                'name' => 'Q28. Look at Shirley\'s and Shiv\'s coin cards on page 35. Fill in the missing triangle counts for Shirley (besides 3 and 5) and Shiv (besides 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shirley\'s cards have 1, 3, 5, 7, 9, 11 coins (missing: 1, 7, 9, 11). Shiv\'s cards have 2, 4, 6, 8, 10, 12 coins (missing: 2, 6, 8, 10, 12).',
                'options' => [
                    ['Shirley: 1, 7, 9, 11 (with 3, 5); Shiv: 2, 6, 8, 10, 12 (with 4)', true],
                    ['Shirley: 2, 4, 6, 8; Shiv: 1, 3, 5, 7', false],
                    ['Shirley: 1, 2, 4, 6; Shiv: 3, 5, 7, 9', false],
                    ['All cards have 10 coins each', false],
                ],
            ],
            [
                'name' => 'Q29. Classify all odd and even numbers from 1 to 20 into two separate lists.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Odd (10 numbers): 1, 3, 5, 7, 9, 11, 13, 15, 17, 19. Even (10 numbers): 2, 4, 6, 8, 10, 12, 14, 16, 18, 20.',
                'options' => [
                    ['Odd: 1,3,5,7,9,11,13,15,17,19; Even: 2,4,6,8,10,12,14,16,18,20', true],
                    ['Odd: 2,4,6,8,10,12,14,16,18,20; Even: 1,3,5,7,9,11,13,15,17,19', false],
                    ['Odd: 1 to 10; Even: 11 to 20', false],
                    ['Odd: 1,3,5,7,9; Even: 12,14,16,18,20', false],
                ],
            ],
            [
                'name' => 'Q30. Why are all numbers in the times-2 table even, and how do we tell if a large number like 154 or 415 is even or odd?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Every number in the times-2 table is a multiple of 2 (made of pairs), so it is even. For large numbers, check the ones digit: 154 ends in 4 (even), while 415 ends in 5 (odd).',
                'options' => [
                    ['Times-2 numbers are made of pairs so all are even; check the ones digit for large numbers (154 ends in 4 → even; 415 ends in 5 → odd)', true],
                    ['Times-2 table has half odd numbers; check the hundreds digit for large numbers', false],
                    ['154 is odd because it has 3 digits; 415 is even because it starts with 4', false],
                    ['Large numbers cannot be classified as even or odd', false],
                ],
            ],
            [
                'name' => 'Q31. Choose any two digits from {2, 5, 8} and list all 2-digit even numbers you can make without repeating digits.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'To be even, the 2-digit number must end in 2 or 8: 52, 82, 28, 58 (4 even numbers).',
                'options' => [
                    ['28, 52, 58, 82 (ending in 2 or 8)', true],
                    ['25 and 85 only', false],
                    ['22, 55, 88', false],
                    ['25, 52, 85, 58', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain the patterns in: (a) Shirley\'s coin ring (8 × ₹10 + ₹20), (b) Shiv\'s even coin arrangement (2, 4, 6, 8, 10, 12), and (c) Shirley\'s odd coin arrangement (1, 3, 5, 7, 9, 11).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 8 coins of ₹10 arranged symmetrically around a ₹20 coin equals ₹100. (b) Shiv\'s coins are all paired in two columns (even numbers: 2, 4, 6, 8, 10, 12). (c) Shirley\'s coins have pairs plus 1 extra coin sticking out (odd numbers: 1, 3, 5, 7, 9, 11).',
                'options' => [
                    ['(a) Ring = ₹100; (b) Shiv: paired columns (2,4,6,8,10,12 — even); (c) Shirley: pairs + 1 extra (1,3,5,7,9,11 — odd)', true],
                    ['(a) Ring = ₹80; (b) Shiv: odd; (c) Shirley: even', false],
                    ['(a) Ring = ₹120; both Shiv and Shirley made only even numbers', false],
                    ['(a) Ring = ₹50; neither arrangement shows a pattern', false],
                ],
            ],
            [
                'name' => 'Q33. Identify every number below as Even or Odd and explain your reasoning using the ones digit rule: 30, 46, 78, 67, 300, 154, 415, 99, 5, 37.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Even (ending in 0, 2, 4, 6, 8): 30, 46, 78, 300, 154. Odd (ending in 1, 3, 5, 7, 9): 67, 415, 99, 5, 37.',
                'options' => [
                    ['Even: 30, 46, 78, 300, 154 (end in 0, 6, 8, 0, 4); Odd: 67, 415, 99, 5, 37 (end in 7, 5, 9, 5, 7)', true],
                    ['Even: 67, 415, 99, 5, 37; Odd: 30, 46, 78, 300, 154', false],
                    ['Even: 30, 46, 78, 300, 415; Odd: 67, 154, 99, 5, 37', false],
                    ['All 3-digit numbers are even', false],
                ],
            ],
            [
                'name' => 'Q34. Describe what Shirley noticed about page numbers in her Maths book, and write 10 consecutive page numbers starting from 31, marking each as Odd (O) or Even (E).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In a book, page numbers alternate odd and even (even on the left page, odd on the right page). 31(O), 32(E), 33(O), 34(E), 35(O), 36(E), 37(O), 38(E), 39(O), 40(E) — 5 odd and 5 even.',
                'options' => [
                    ['Left page is even, right page is odd; 31(O), 32(E), 33(O), 34(E), 35(O), 36(E), 37(O), 38(E), 39(O), 40(E)', true],
                    ['Both left and right pages are odd; 31 to 40 are all odd', false],
                    ['31(E), 32(O), 33(E), 34(O)...', false],
                    ['Only 32, 34, 36 are numbered in a book', false],
                ],
            ],
            [
                'name' => 'Q35. Compare the numbers from 1 to 100 on the Crayons Arrangement: (1) Which column has odd numbers and which has even numbers? (2) Are there more even or odd numbers from 1 to 100? (3) Check whether neighbours of an odd number are always even and neighbours of an even number are always odd.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Left column has odd numbers (1–99); right column has even numbers (2–100). (2) Equal: 50 odd and 50 even. (3) Yes, because even and odd alternate strictly: odd has even neighbours (e.g. 50, 51, 52), and even has odd neighbours (e.g. 51, 52, 53).',
                'options' => [
                    ['(1) Left: odd, Right: even; (2) Equal (50 each); (3) Yes, odd has even neighbours and even has odd neighbours', true],
                    ['(1) Left: even, Right: odd; (2) More odd numbers; (3) No', false],
                    ['(1) Both columns mix odd and even; (2) 60 even, 40 odd', false],
                    ['Neighbours of an even number are also even', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Cups & Trays): Muniamma makes 6 tall stacks of 10 cups each for a function, and prepares 4 trays of sweets where each tray holds 8 coconut laddoos and 9 milk pedas. Answer: (i) Total cups made? (ii) Total coconut laddoos in 4 trays? (iii) Total milk pedas in 4 trays?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 × 10 = 60 cups. (ii) 4 × 8 = 32 laddoos. (iii) 4 × 9 = 36 pedas.',
                'options' => [
                    ['(i) 60 cups, (ii) 32 laddoos, (iii) 36 pedas', true],
                    ['(i) 50 cups, (ii) 24 laddoos, (iii) 27 pedas', false],
                    ['(i) 60 cups, (ii) 36 laddoos, (iii) 32 pedas', false],
                    ['(i) 16 cups, (ii) 12 laddoos, (iii) 13 pedas', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Play Money Challenge): Students use play money of ₹1, ₹2, ₹5, and ₹10 to build ₹36, ₹125, and ₹183. Answer: (i) How many ₹10 notes/coins are in ₹30? (ii) Using the fewest coins/notes from {₹10, ₹5, ₹2, ₹1} for ₹36, which coins/notes are used? (iii) Is 36 an even or odd number?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3. (ii) Three ₹10 + one ₹5 + one ₹1 (5 pieces). (iii) Even (ends in 6).',
                'options' => [
                    ['(i) 3, (ii) Three ₹10 + one ₹5 + one ₹1, (iii) Even', true],
                    ['(i) 3, (ii) Three ₹10 + six ₹1, (iii) Odd', false],
                    ['(i) 4, (ii) Two ₹10 + three ₹5, (iii) Odd', false],
                    ['(i) 2, (ii) One ₹10 + five ₹5, (iii) Even', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Crayon Number Tower): Looking at the 1–100 Crayon (pages 37–38), a student picks the row [51 | 52] and the number 67. Answer: (i) Which number in [51 | 52] is even? (ii) Is 67 odd or even? (iii) What are the two numbers immediately before and after 52?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 52. (ii) Odd. (iii) 51 and 53 (both odd).',
                'options' => [
                    ['(i) 52, (ii) Odd, (iii) 51 and 53', true],
                    ['(i) 51, (ii) Even, (iii) 50 and 54', false],
                    ['(i) 52, (ii) Even, (iii) 51 and 53', false],
                    ['(i) 51, (ii) Odd, (iii) 50 and 52', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Patterns Around Us, Board Set-2', $questions);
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
