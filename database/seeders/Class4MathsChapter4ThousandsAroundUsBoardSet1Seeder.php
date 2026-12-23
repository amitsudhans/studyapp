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

class Class4MathsChapter4ThousandsAroundUsBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 4: Thousands Around Us', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. In the langar donations table (page 39), what number represents "4 Ones + 7 Tens" of wheat flour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 Tens + 4 Ones = 70 + 4 = 74.',
                'options' => [
                    ['74', true],
                    ['47', false],
                    ['704', false],
                    ['11', false],
                ],
            ],
            [
                'name' => 'Q2. What number is "Ten more than three hundred twelve" (page 40)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '312 + 10 = 322.',
                'options' => [
                    ['322', true],
                    ['302', false],
                    ['3120', false],
                    ['332', false],
                ],
            ],
            [
                'name' => 'Q3. Using Dienes Blocks (page 46), 10 Hundreds is equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Hundreds = 1 Thousand = 1000.',
                'options' => [
                    ['1 Thousand (1000)', true],
                    ['1 Hundred (100)', false],
                    ['1 Ten (10)', false],
                    ['10 Thousand (10000)', false],
                ],
            ],
            [
                'name' => 'Q4. How much more do we need to add to 760 to make 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 760 = 240.',
                'options' => [
                    ['240', true],
                    ['340', false],
                    ['140', false],
                    ['260', false],
                ],
            ],
            [
                'name' => 'Q5. How much less is 400 than 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 400 = 600.',
                'options' => [
                    ['600', true],
                    ['400', false],
                    ['500', false],
                    ['700', false],
                ],
            ],
            [
                'name' => 'Q6. What number is equal to "1 Ten and 27 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 27 = 37 (3 Tens + 7 Ones).',
                'options' => [
                    ['37', true],
                    ['127', false],
                    ['28', false],
                    ['307', false],
                ],
            ],
            [
                'name' => 'Q7. What number is equal to "10 Tens and 6 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Tens = 100, plus 6 Ones = 106.',
                'options' => [
                    ['106', true],
                    ['16', false],
                    ['160', false],
                    ['1006', false],
                ],
            ],
            [
                'name' => 'Q8. What number is equal to "35 Tens"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '35 × 10 = 350.',
                'options' => [
                    ['350', true],
                    ['35', false],
                    ['305', false],
                    ['3500', false],
                ],
            ],
            [
                'name' => 'Q9. Fill in the missing number in the sequence: 679, 689, ___, 709.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each number increases by 10: 689 + 10 = 699.',
                'options' => [
                    ['699', true],
                    ['690', false],
                    ['680', false],
                    ['700', false],
                ],
            ],
            [
                'name' => 'Q10. What is the expanded form of 3019?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3019 = 3000 + 0 + 10 + 9.',
                'options' => [
                    ['3000 + 0 + 10 + 9', true],
                    ['300 + 10 + 9', false],
                    ['3000 + 100 + 9', false],
                    ['3000 + 90 + 1', false],
                ],
            ],
            [
                'name' => 'Q11. Ram wrote "7 Thousand 0 Hundreds 2 Tens 4 Ones" as 724. What is the correct number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 Thousand + 0 Hundreds + 2 Tens + 4 Ones = 7024.',
                'options' => [
                    ['7024', true],
                    ['7240', false],
                    ['7042', false],
                    ['724', false],
                ],
            ],
            [
                'name' => 'Q12. Which of the following numbers lies strictly between 2226 and 3226?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3126 is greater than 2226 and less than 3226.',
                'options' => [
                    ['3126', true],
                    ['2216', false],
                    ['3236', false],
                    ['3316', false],
                ],
            ],
            [
                'name' => 'Q13. What is the number name of 4085?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4085 in words is Four thousand eighty-five.',
                'options' => [
                    ['Four thousand eighty-five', true],
                    ['Four hundred eighty-five', false],
                    ['Four thousand eight hundred five', false],
                    ['Forty thousand eighty-five', false],
                ],
            ],
            [
                'name' => 'Q14. Which is the SMALLER number: 5 Tens or 2 Thousands?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 Tens = 50, which is smaller than 2 Thousands = 2000.',
                'options' => [
                    ['5 Tens', true],
                    ['2 Thousands', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q15. Which sign correctly compares 3012 and 3102?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both have 3 Thousands, but 3012 has 0 Hundreds while 3102 has 1 Hundred, so 3012 < 3102.',
                'options' => [
                    ['3012 < 3102', true],
                    ['3012 > 3102', false],
                    ['3012 = 3102', false],
                    ['3102 < 3012', false],
                ],
            ],
            [
                'name' => 'Q16. Which is the correct increasing order of the prices ₹1986, ₹1099, and ₹1899?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Smallest to biggest: ₹1099 < ₹1899 < ₹1986.',
                'options' => [
                    ['₹1099 < ₹1899 < ₹1986', true],
                    ['₹1899 < ₹1099 < ₹1986', false],
                    ['₹1986 < ₹1899 < ₹1099', false],
                    ['₹1099 < ₹1986 < ₹1899', false],
                ],
            ],
            [
                'name' => 'Q17. How many numbers are there strictly between 7000 and 8000 (excluding 7000 and 8000)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 7001 to 7999, there are 999 numbers.',
                'options' => [
                    ['999', true],
                    ['900', false],
                    ['1000', false],
                    ['99', false],
                ],
            ],
            [
                'name' => 'Q18. What is the largest 4-digit number that can be made using the digits 2, 3, 4, 7 without repetition?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Arranging the digits from largest to smallest gives 7432.',
                'options' => [
                    ['7432', true],
                    ['7342', false],
                    ['4732', false],
                    ['7777', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 3102 is bigger than 3012. Reason (R): Both numbers have 3 at the Thousands place, and at the Hundreds place 1 Hundred is greater than 0 Hundreds.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why 3102 > 3012.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Richa wrote "5 Thousand 6 Hundreds 0 Tens 3 Ones" correctly as 563. Reason (R): Zero (0) is an important place-holder in the Tens place, so the correct number is 5603.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (563 is incorrect), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Complete the addition facts leading to 1000: (a) 850 + ___ = 1000, (b) 497 + ___ = 1000.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1000 − 850 = 150; (b) 1000 − 497 = 503.',
                'options' => [
                    ['(a) 150, (b) 503', true],
                    ['(a) 250, (b) 513', false],
                    ['(a) 150, (b) 403', false],
                    ['(a) 50, (b) 503', false],
                ],
            ],
            [
                'name' => 'Q22. Write the numbers for: (a) 11 Tens and 14 Ones, (b) 1 Hundred, 12 Tens, and 14 Ones.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 110 + 14 = 124. (b) 100 + 120 + 14 = 234.',
                'options' => [
                    ['(a) 124, (b) 234', true],
                    ['(a) 1114, (b) 11214', false],
                    ['(a) 125, (b) 224', false],
                    ['(a) 114, (b) 214', false],
                ],
            ],
            [
                'name' => 'Q23. Using the place value slider (page 54), find the new numbers: (a) 1895 increased by 1, (b) 5648 decreased by 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1895 + 1 = 1896. (b) 5648 − 10 = 5638.',
                'options' => [
                    ['(a) 1896, (b) 5638', true],
                    ['(a) 1905, (b) 5647', false],
                    ['(a) 1894, (b) 5658', false],
                    ['(a) 1896, (b) 5548', false],
                ],
            ],
            [
                'name' => 'Q24. Compare using < or >: (a) 2190 ___ 2910, (b) 982 ___ 1024.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2190 < 2910; (b) 982 < 1024.',
                'options' => [
                    ['(a) 2190 < 2910, (b) 982 < 1024', true],
                    ['(a) 2190 > 2910, (b) 982 > 1024', false],
                    ['(a) 2190 < 2910, (b) 982 > 1024', false],
                    ['(a) 2190 > 2910, (b) 982 < 1024', false],
                ],
            ],
            [
                'name' => 'Q25. Write the expanded form and number name of 4085.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Expanded form: 4000 + 80 + 5. Number name: Four thousand eighty-five.',
                'options' => [
                    ['4000 + 80 + 5; Four thousand eighty-five', true],
                    ['400 + 80 + 5; Four hundred eighty-five', false],
                    ['4000 + 800 + 5; Four thousand eight hundred five', false],
                    ['4000 + 50 + 8; Four thousand fifty-eight', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Write the numbers in the blanks: (a) 787, 788, ___, ___, ___; (b) ___, ___, 933, 934; (c) 367, ___, 567, ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) +1 pattern: 789, 790, 791. (b) +1 backwards from 933: 931, 932. (c) +100 pattern: 467, 667.',
                'options' => [
                    ['(a) 789, 790, 791; (b) 931, 932; (c) 467, 667', true],
                    ['(a) 790, 792, 794; (b) 930, 932; (c) 377, 577', false],
                    ['(a) 789, 790, 791; (b) 935, 936; (c) 467, 667', false],
                    ['(a) 786, 785, 784; (b) 931, 932; (c) 400, 600', false],
                ],
            ],
            [
                'name' => 'Q27. Write the numbers represented by: (a) 3 Hundreds, 14 Tens, and 8 Ones; (b) 12 Hundreds, 18 Tens, and 2 Ones; (c) 1 Thousand, 5 Hundreds, 10 Tens, and 17 Ones.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 300 + 140 + 8 = 448. (b) 1200 + 180 + 2 = 1382. (c) 1000 + 500 + 100 + 17 = 1617.',
                'options' => [
                    ['(a) 448, (b) 1382, (c) 1617', true],
                    ['(a) 3148, (b) 12182, (c) 151017', false],
                    ['(a) 448, (b) 1382, (c) 1517', false],
                    ['(a) 348, (b) 1282, (c) 1607', false],
                ],
            ],
            [
                'name' => 'Q28. Make all 8 possible 3-digit numbers using the digits 3 and 7 (repetition allowed), and identify the smallest and largest among them.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '333, 337, 373, 377, 733, 737, 773, 777. Smallest = 333, Largest = 777.',
                'options' => [
                    ['333, 337, 373, 377, 733, 737, 773, 777; Smallest: 333, Largest: 777', true],
                    ['333, 373, 737, 777 only; Smallest: 333, Largest: 777', false],
                    ['337, 373, 733, 737; Smallest: 337, Largest: 737', false],
                    ['300, 333, 377, 700, 777', false],
                ],
            ],
            [
                'name' => 'Q29. Compare using <, =, or >: (a) 2 Tens + 4 Thousands + 3 Hundreds ___ 2043; (b) 2 Thousands + 9 Hundreds + 9 Tens + 9 Ones ___ 3000; (c) 5000 + 30 + 4 ___ 5034.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4320 > 2043. (b) 2999 < 3000. (c) 5034 = 5034.',
                'options' => [
                    ['(a) >, (b) <, (c) =', true],
                    ['(a) <, (b) >, (c) =', false],
                    ['(a) =, (b) <, (c) >', false],
                    ['(a) >, (b) >, (c) <', false],
                ],
            ],
            [
                'name' => 'Q30. Arrange the runs scored by these women international cricketers in increasing order (from lowest to highest): Debbie Hockley (4064), Suzie Bates (5114), Karen Rolton (4814), Mithali Raj (7805), Charlotte (6002).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4064 < 4814 < 5114 < 6002 < 7805.',
                'options' => [
                    ['4064 < 4814 < 5114 < 6002 < 7805', true],
                    ['4064 < 5114 < 4814 < 6002 < 7805', false],
                    ['7805 > 6002 > 5114 > 4814 > 4064', false],
                    ['4814 < 4064 < 5114 < 7805 < 6002', false],
                ],
            ],
            [
                'name' => 'Q31. Fill in the blanks with digits 0–9 to make true statements: (a) 7__ __3 < 768__; (b) 853__ < 8__3__; (c) __2__1 < 5__2__.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Any valid digits work, e.g., (a) 7003 < 7680 (hundreds digit ≤ 6, or if 6 then tens ≤ 7/8); (b) 8530 < 8630 (hundreds digit > 5, or 5 with ones larger); (c) 1201 < 5020 (thousands digit < 5).',
                'options' => [
                    ['(a) e.g., 7123 < 7685; (b) e.g., 8531 < 8632; (c) e.g., 2231 < 5124', true],
                    ['(a) 7993 < 7680; (b) 8539 < 8430; (c) 9201 < 5020', false],
                    ['(a) 7803 < 7680; (b) 8530 < 8139; (c) 6201 < 5929', false],
                    ['No digits 0–9 can satisfy these inequalities', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Complete the langar donations table values from pages 39–40: (a) Rice (3 Tens + 8 Ones), (b) Wheat flour (4 Ones + 7 Tens), (c) Pulses (10 Tens + 3 Ones), (d) Pumpkin (100 − 7), (e) Plates (3 Hundreds + 4 Tens + 2 Ones).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 38, (b) 74, (c) 103, (d) 93, (e) 342.',
                'options' => [
                    ['(a) 38, (b) 74, (c) 103, (d) 93, (e) 342', true],
                    ['(a) 83, (b) 47, (c) 130, (d) 107, (e) 324', false],
                    ['(a) 38, (b) 74, (c) 13, (d) 93, (e) 342', false],
                    ['(a) 30, (b) 70, (c) 100, (d) 90, (e) 340', false],
                ],
            ],
            [
                'name' => 'Q33. Arrange the mountain ranges in DECREASING order of height (from highest to lowest): Kangchenjunga (8586 m), Mullayanagiri (1930 m), Chaukhamba I (7138 m), Bailadila Range (1276 m), Nanda Devi (7816 m), K2 (8611 m), Kalsubai (1646 m).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '8611 (K2) > 8586 (Kangchenjunga) > 7816 (Nanda Devi) > 7138 (Chaukhamba I) > 1930 (Mullayanagiri) > 1646 (Kalsubai) > 1276 (Bailadila Range).',
                'options' => [
                    ['K2 (8611) > Kangchenjunga (8586) > Nanda Devi (7816) > Chaukhamba I (7138) > Mullayanagiri (1930) > Kalsubai (1646) > Bailadila Range (1276)', true],
                    ['Kangchenjunga (8586) > K2 (8611) > Nanda Devi (7816) > Chaukhamba I (7138) > Kalsubai (1646) > Mullayanagiri (1930) > Bailadila Range (1276)', false],
                    ['Bailadila (1276) > Kalsubai (1646) > Mullayanagiri (1930) > Chaukhamba I (7138) > Nanda Devi (7816) > Kangchenjunga (8586) > K2 (8611)', false],
                    ['K2 (8611) > Nanda Devi (7816) > Kangchenjunga (8586) > Chaukhamba I (7138) > Mullayanagiri (1930) > Bailadila (1276) > Kalsubai (1646)', false],
                ],
            ],
            [
                'name' => 'Q34. Explain the Indian base-10 place value system using Dienes Blocks (1, 10, 100, 1000), and fill in the missing numbers in the 1000-breakup wheel: 670 + ___, 830 + ___, 895 + ___, 775 + ___, 980 + ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10 Ones = 1 Ten (10); 10 Tens = 1 Hundred (100); 10 Hundreds = 1 Thousand (1000). Wheel answers to make 1000: 670 + 330, 830 + 170, 895 + 105, 775 + 225, 980 + 20.',
                'options' => [
                    ['10 Ones=1 Ten, 10 Tens=1 Hundred, 10 Hundreds=1 Thousand; Wheel: 330, 170, 105, 225, 20', true],
                    ['100 Ones=1 Ten, 10 Tens=1 Thousand; Wheel: 430, 270, 115, 325, 120', false],
                    ['Wheel: 330, 170, 205, 225, 30', false],
                    ['10 Hundreds = 100', false],
                ],
            ],
            [
                'name' => 'Q35. Make 4-digit numbers using the digits 2, 3, 4, 7 without repetition: (a) How many total numbers can be formed? (b) Write the 4 largest numbers in decreasing order, and (c) Write the 2 smallest numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 24 numbers. (b) Largest 4 in decreasing order: 7432, 7423, 7342, 7324. (c) Smallest 2: 2347, 2374.',
                'options' => [
                    ['(a) 24 numbers; (b) 7432, 7423, 7342, 7324; (c) 2347, 2374', true],
                    ['(a) 16 numbers; (b) 7432, 7342, 7243, 7234; (c) 2347, 2437', false],
                    ['(a) 24 numbers; (b) 7777, 7432, 7423, 7342; (c) 2222, 2347', false],
                    ['(a) 12 numbers; (b) 4732, 4723, 4372, 4327; (c) 2347, 2473', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Community Lunch Time Slots): Jaspreet and Gulnaz record people arriving at the langar: 52 people (12:00–1:00), 145 people (1:00–1:30), 325 people (1:30–2:00), and 508 people (2:00–3:00). Answer: (i) In which time slot did the most people come? (ii) In which time slot did the least people come? (iii) How many Hundred, Ten, and One Dienes blocks are needed for 325?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2:00–3:00 (508 people). (ii) 12:00–1:00 (52 people). (iii) 3 Hundreds, 2 Tens, and 5 Ones.',
                'options' => [
                    ['(i) 2:00–3:00, (ii) 12:00–1:00, (iii) 3 Hundreds, 2 Tens, 5 Ones', true],
                    ['(i) 1:30–2:00, (ii) 1:00–1:30, (iii) 32 Hundreds, 5 Ones', false],
                    ['(i) 2:00–3:00, (ii) 1:00–1:30, (iii) 5 Hundreds, 2 Tens, 3 Ones', false],
                    ['(i) 12:00–1:00, (ii) 2:00–3:00, (iii) 3 Hundreds, 5 Tens, 2 Ones', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (1000s Around Us — Wildlife & Heritage): From page 45: The Indian rhinoceros (state animal of Assam) had only around 200 left in the early 1900s, and now there are around 4000, each weighing between 1800 kg and 2700 kg. Answer: (i) How many thousands are in 4000? (ii) Write 1800 and 2700 in words. (iii) Which is heavier: 1800 kg or 2700 kg?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 thousands. (ii) One thousand eight hundred and Two thousand seven hundred. (iii) 2700 kg.',
                'options' => [
                    ['(i) 4, (ii) One thousand eight hundred & Two thousand seven hundred, (iii) 2700 kg', true],
                    ['(i) 40, (ii) Eighteen hundred & Twenty-seven, (iii) 1800 kg', false],
                    ['(i) 400, (ii) One hundred eighty & Two hundred seventy, (iii) 2700 kg', false],
                    ['(i) 2, (ii) One thousand eight hundred & Two thousand seven hundred, (iii) Equal', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Gurudwara Plate Records): On page 58, Jaspreet and Gulnaz record plates used using 1000, 100, 10, 1 tokens: February = 1213, March = 2121, December = 4 tokens of 1000. Answer: (i) How many plates were used in December? (ii) Compare February and March using < or >. (iii) In 2121, which digit is in the Hundreds place?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 × 1000 = 4000 plates. (ii) 1213 < 2121 (March > February). (iii) 1.',
                'options' => [
                    ['(i) 4000, (ii) 1213 < 2121, (iii) 1', true],
                    ['(i) 400, (ii) 1213 > 2121, (iii) 2', false],
                    ['(i) 4000, (ii) 1213 = 2121, (iii) 2', false],
                    ['(i) 40, (ii) 1213 < 2121, (iii) 0', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Thousands Around Us, Board Set-1', $questions);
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
