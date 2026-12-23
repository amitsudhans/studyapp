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

class Class4MathsChapter4ThousandsAroundUsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. How many people were expected to be fed at the Gurudwara langar (page 39)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jaspreet and Gulnaz expected around one thousand (1000) people to be fed.',
                'options' => [
                    ['One thousand (1000)', true],
                    ['One hundred (100)', false],
                    ['Five hundred (500)', false],
                    ['Ten thousand (10000)', false],
                ],
            ],
            [
                'name' => 'Q2. How many people volunteered to serve during the langar event (page 39)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Fifty-five (55) people volunteered to serve.',
                'options' => [
                    ['55', true],
                    ['50', false],
                    ['100', false],
                    ['508', false],
                ],
            ],
            [
                'name' => 'Q3. Using Dienes Blocks, 10 Ones is equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Ones = 1 Ten = 10.',
                'options' => [
                    ['1 Ten (10)', true],
                    ['1 Hundred (100)', false],
                    ['1 Thousand (1000)', false],
                    ['1 One (1)', false],
                ],
            ],
            [
                'name' => 'Q4. What is the missing number in 900 + ___ = 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 900 = 100.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['200', false],
                    ['1000', false],
                ],
            ],
            [
                'name' => 'Q5. What is the missing number in 800 + ___ = 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 800 = 200.',
                'options' => [
                    ['200', true],
                    ['100', false],
                    ['300', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q6. What number is equal to "2 Hundreds + 5 Tens + 0 Ones" (page 48)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 + 50 + 0 = 250.',
                'options' => [
                    ['250', true],
                    ['205', false],
                    ['520', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q7. What number is equal to "11 Tens and 14 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '110 + 14 = 124.',
                'options' => [
                    ['124', true],
                    ['1114', false],
                    ['114', false],
                    ['134', false],
                ],
            ],
            [
                'name' => 'Q8. What number is equal to "1 Hundred, 12 Tens and 14 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 + 120 + 14 = 234.',
                'options' => [
                    ['234', true],
                    ['11214', false],
                    ['224', false],
                    ['134', false],
                ],
            ],
            [
                'name' => 'Q9. What is the missing number in the fish sequence (page 42): 367, ___, 567?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The numbers increase by 100 each step: 367 + 100 = 467.',
                'options' => [
                    ['467', true],
                    ['377', false],
                    ['457', false],
                    ['500', false],
                ],
            ],
            [
                'name' => 'Q10. Which number comes just BEFORE 4892 in the sequence ___, 4892, 4893?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4892 − 1 = 4891.',
                'options' => [
                    ['4891', true],
                    ['4890', false],
                    ['4894', false],
                    ['4882', false],
                ],
            ],
            [
                'name' => 'Q11. Which number comes just BEFORE 8002 in the sequence ___, 8002, 8003?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8002 − 1 = 8001.',
                'options' => [
                    ['8001', true],
                    ['8000', false],
                    ['7999', false],
                    ['8004', false],
                ],
            ],
            [
                'name' => 'Q12. On the place value slider (page 54), what is 2785 increased by 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2785 + 10 = 2795.',
                'options' => [
                    ['2795', true],
                    ['2786', false],
                    ['2885', false],
                    ['2775', false],
                ],
            ],
            [
                'name' => 'Q13. In the Indian number system, what is the number name for 1001?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1001 is One thousand one.',
                'options' => [
                    ['One thousand one', true],
                    ['One hundred one', false],
                    ['One thousand ten', false],
                    ['One thousand one hundred', false],
                ],
            ],
            [
                'name' => 'Q14. Which is the BIGGER number: 6000 or 3000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6000 > 3000.',
                'options' => [
                    ['6000', true],
                    ['3000', false],
                    ['Both are equal', false],
                    ['Cannot say', false],
                ],
            ],
            [
                'name' => 'Q15. What is the correct sign between 2190 and 2910?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2190 < 2910 (1 Hundred < 9 Hundreds).',
                'options' => [
                    ['2190 < 2910', true],
                    ['2190 > 2910', false],
                    ['2190 = 2910', false],
                    ['2910 < 2190', false],
                ],
            ],
            [
                'name' => 'Q16. Compare: 5000 + 30 + 4 ___ 5034.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5000 + 30 + 4 = 5034, so =.',
                'options' => [
                    ['=', true],
                    ['<', false],
                    ['>', false],
                    ['None', false],
                ],
            ],
            [
                'name' => 'Q17. Which number is strictly between 700 and 800 (excluding 700 and 800): how many such numbers exist?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 701 to 799 there are 99 numbers (as stated on page 61).',
                'options' => [
                    ['99', true],
                    ['100', false],
                    ['999', false],
                    ['90', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these is the SECOND largest mountain in the table on page 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'K2 is 8611 m (1st), and Kangchenjunga is 8586 m (2nd).',
                'options' => [
                    ['Kangchenjunga (8586 m)', true],
                    ['K2 (8611 m)', false],
                    ['Nanda Devi (7816 m)', false],
                    ['Chaukhamba I (7138 m)', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 2190 is smaller than 2910. Reason (R): Both have 2 at the Thousands place, and 1 Hundred is less than 9 Hundreds.',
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
                'name' => 'Q20. Assertion (A): 15 Ones + 9 Tens + 3 Hundreds is equal to 1593. Reason (R): 3 Hundreds + 9 Tens + 15 Ones equals 300 + 90 + 15 = 405.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (it equals 405, not 1593), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the numbers for: (a) 4 Ones + 7 Tens, (b) 100 − 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 74, (b) 93.',
                'options' => [
                    ['(a) 74, (b) 93', true],
                    ['(a) 47, (b) 93', false],
                    ['(a) 74, (b) 107', false],
                    ['(a) 704, (b) 83', false],
                ],
            ],
            [
                'name' => 'Q22. Fill in the blanks: (a) 500 + ___ = 1000, (b) 760 + ___ = 1000.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 500, (b) 240.',
                'options' => [
                    ['(a) 500, (b) 240', true],
                    ['(a) 500, (b) 340', false],
                    ['(a) 400, (b) 240', false],
                    ['(a) 50, (b) 140', false],
                ],
            ],
            [
                'name' => 'Q23. Write the number for: (a) 39 Ones, (b) 10 Tens and 1 One.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 39, (b) 101.',
                'options' => [
                    ['(a) 39, (b) 101', true],
                    ['(a) 390, (b) 11', false],
                    ['(a) 93, (b) 110', false],
                    ['(a) 39, (b) 1001', false],
                ],
            ],
            [
                'name' => 'Q24. Write the number name and expanded form of 1038.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1000 + 30 + 8; One thousand thirty-eight.',
                'options' => [
                    ['1000 + 30 + 8; One thousand thirty-eight', true],
                    ['1000 + 300 + 8; One thousand three hundred eight', false],
                    ['100 + 30 + 8; One hundred thirty-eight', false],
                    ['1000 + 80 + 3; One thousand eighty-three', false],
                ],
            ],
            [
                'name' => 'Q25. Which is bigger: 30 or 300? Which is smaller: 5 Tens or 2 Thousands?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Bigger: 300. Smaller: 5 Tens.',
                'options' => [
                    ['Bigger: 300; Smaller: 5 Tens', true],
                    ['Bigger: 30; Smaller: 2 Thousands', false],
                    ['Bigger: 300; Smaller: 2 Thousands', false],
                    ['Bigger: 30; Smaller: 5 Tens', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Write the missing numbers: (a) 338, 348, ___, ___; (b) 267, 367, ___, 567, ___; (c) 1027, 1028, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 358, 368; (b) 467, 667; (c) 1029, 1030.',
                'options' => [
                    ['(a) 358, 368; (b) 467, 667; (c) 1029, 1030', true],
                    ['(a) 349, 350; (b) 377, 577; (c) 1030, 1040', false],
                    ['(a) 358, 368; (b) 400, 600; (c) 1029, 1030', false],
                    ['(a) 448, 548; (b) 467, 667; (c) 1029, 1030', false],
                ],
            ],
            [
                'name' => 'Q27. Convert into standard numbers: (a) 15 Tens and 23 Ones, (b) 34 Tens and 12 Ones, (c) 2 Hundreds, 13 Tens and 7 Ones.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 173, (b) 352, (c) 337.',
                'options' => [
                    ['(a) 173, (b) 352, (c) 337', true],
                    ['(a) 1523, (b) 3412, (c) 2137', false],
                    ['(a) 163, (b) 342, (c) 237', false],
                    ['(a) 173, (b) 352, (c) 247', false],
                ],
            ],
            [
                'name' => 'Q28. Write the expanded form and number name of: (a) 3452, (b) 4085, (c) 3019.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3000+400+50+2 (Three thousand four hundred fifty-two); (b) 4000+80+5 (Four thousand eighty-five); (c) 3000+10+9 (Three thousand nineteen).',
                'options' => [
                    ['(a) 3000+400+50+2 (Three thousand four hundred fifty-two); (b) 4000+80+5 (Four thousand eighty-five); (c) 3000+10+9 (Three thousand nineteen)', true],
                    ['(a) 3400+52; (b) 400+85; (c) 300+19', false],
                    ['(a) 3000+400+50+2; (b) 4000+800+5; (c) 3000+100+9', false],
                    ['All three have 0 in the Tens place', false],
                ],
            ],
            [
                'name' => 'Q29. Compare using <, =, or >: (a) 2190 ___ 2910, (b) 7087 ___ 7088, (c) 1009 ___ 9001.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) <, (b) <, (c) <.',
                'options' => [
                    ['(a) <, (b) <, (c) <', true],
                    ['(a) >, (b) <, (c) <', false],
                    ['(a) <, (b) >, (c) >', false],
                    ['(a) =, (b) <, (c) <', false],
                ],
            ],
            [
                'name' => 'Q30. Arrange the cricketers\' scores in increasing order: 4064, 5114, 4814, 7805, 6002, and find the difference between Mithali Raj\'s score (7805) and Debbie Hockley\'s score (4064).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Increasing: 4064 < 4814 < 5114 < 6002 < 7805. Difference: 7805 − 4064 = 3741.',
                'options' => [
                    ['4064 < 4814 < 5114 < 6002 < 7805; difference = 3741', true],
                    ['4064 < 5114 < 4814 < 6002 < 7805; difference = 3741', false],
                    ['4064 < 4814 < 5114 < 6002 < 7805; difference = 3841', false],
                    ['7805 > 6002 > 5114 > 4814 > 4064; difference = 2741', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the "Find Me!" grid (page 56). Explain why 1011 (or 1012) is smaller than 9483, and identify a number in the grid all of whose digits can be found on a standard die (1 to 6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1011 < 9483 because 1 Thousand < 9 Thousands. A 4-digit number in the grid with all digits 1–6 is 2222 (or 2561? Wait: 1234 in Row 1 Cols 1–4, 2222 in Row 4 Cols 5–8, 1301 has 0 so not on a die, 1211 in Row 6 Cols 4–7).',
                'options' => [
                    ['1011 < 9483 (1 Th < 9 Th); die-digit number: 1234 or 2222 (all digits between 1 and 6)', true],
                    ['1011 > 9483; die-digit number: 9483', false],
                    ['9483 has all digits on a standard 1–6 die', false],
                    ['No number in the grid has digits 1 to 6', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Complete all 5 place-value slider changes (page 54): (a) 1895 + 1, (b) 2785 + 10, (c) 3369 − 2, (d) 5648 − 10, (e) 6487 + 20, and correct Ram\'s (724 for 7Th 0H 2T 4O) and Richa\'s (563 for 5Th 6H 0T 3O) errors.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1896, (b) 2795, (c) 3367, (d) 5638, (e) 6507. Corrections: Ram = 7024, Richa = 5603.',
                'options' => [
                    ['1896, 2795, 3367, 5638, 6507; Corrections: 7024 and 5603', true],
                    ['1896, 2786, 3349, 5647, 6489; Corrections: 7240 and 5630', false],
                    ['1894, 2775, 3371, 5658, 6467; Corrections: 7024 and 5603', false],
                    ['1896, 2795, 3367, 5638, 6507; Corrections: 742 and 536', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all 5 grouping problems (page 57): (a) 6T+22O, (b) 4T+12O, (c) 3H+14T+8O, (d) 12H+18T+2O, (e) 1Th+5H+10T+17O, writing the Th, H, T, O digits for (d) and (e).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 82, (b) 52, (c) 448, (d) 1382 (Th=1, H=3, T=8, O=2), (e) 1617 (Th=1, H=6, T=1, O=7).',
                'options' => [
                    ['(a) 82, (b) 52, (c) 448, (d) 1382 (1,3,8,2), (e) 1617 (1,6,1,7)', true],
                    ['(a) 82, (b) 52, (c) 448, (d) 1282 (1,2,8,2), (e) 1517 (1,5,1,7)', false],
                    ['(a) 622, (b) 412, (c) 3148, (d) 1382, (e) 1617', false],
                    ['(a) 82, (b) 42, (c) 348, (d) 1382, (e) 1607', false],
                ],
            ],
            [
                'name' => 'Q34. Arrange the 7 mountain ranges in DECREASING order (page 60): K2 (8611), Kangchenjunga (8586), Nanda Devi (7816), Chaukhamba I (7138), Mullayanagiri (1930), Kalsubai (1646), Bailadila Range (1276), and state which two are above 8000 m.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Decreasing order: 8611 > 8586 > 7816 > 7138 > 1930 > 1646 > 1276. Two peaks above 8000 m: K2 and Kangchenjunga.',
                'options' => [
                    ['8611 > 8586 > 7816 > 7138 > 1930 > 1646 > 1276; above 8000 m: K2 and Kangchenjunga', true],
                    ['8586 > 8611 > 7816 > 7138 > 1930 > 1646 > 1276; above 8000 m: K2 only', false],
                    ['1276 < 1646 < 1930 < 7138 < 7816 < 8586 < 8611; above 8000 m: Nanda Devi', false],
                    ['8611 > 8586 > 7138 > 7816 > 1930 > 1646 > 1276', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to make 3-digit numbers using digits 3 and 7 (with repetition), and 6 three-digit numbers less than 550 using digits 3, 5, 0, 8 (with repetition).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Using 3 and 7: 333, 337, 373, 377, 733, 737, 773, 777 (smallest 333, largest 777). Using 3, 5, 0, 8 (< 550): any 6 valid numbers such as 300, 305, 350, 380, 503, 530 (the Hundreds digit must be 3 or 5; if 5, Tens digit must be 0 or 3).',
                'options' => [
                    ['With 3 & 7: 333, 337, 373, 377, 733, 737, 773, 777; With 3,5,0,8 (<550): e.g. 300, 305, 350, 380, 503, 530', true],
                    ['With 3 & 7: only 37 and 73; With 3,5,0,8 (<550): 580, 800, 830', false],
                    ['035 and 053 are valid 3-digit numbers', false],
                    ['803 is less than 550', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Number Line Placement): On a number line from 5500 to 5725 marked in steps of 25 (5500, 5525, 5550, 5575, 5600, 5625, 5650, 5675, 5700, 5725), students mark 5512, 5548, 5590, 5636, 5673, 5695. Answer: (i) Between which two marks does 5548 lie? (ii) Which mark is closest to 5695? (iii) Which number is between 5625 and 5650?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Between 5525 and 5550. (ii) 5700 (only 5 away). (iii) 5636.',
                'options' => [
                    ['(i) 5525 and 5550, (ii) 5700, (iii) 5636', true],
                    ['(i) 5500 and 5525, (ii) 5675, (iii) 5673', false],
                    ['(i) 5550 and 5575, (ii) 5725, (iii) 5590', false],
                    ['(i) 5525 and 5550, (ii) 5650, (iii) 5512', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Breaking 1000): Students have a 10×100 grid of 1000 squares (page 47). They shade 400 squares, and later 760 squares. Answer: (i) How many squares remain unshaded after shading 400? (ii) How many more squares are needed after 760 to reach 1000? (iii) What is 980 + 20?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1000 − 400 = 600. (ii) 1000 − 760 = 240. (iii) 1000.',
                'options' => [
                    ['(i) 600, (ii) 240, (iii) 1000', true],
                    ['(i) 400, (ii) 340, (iii) 900', false],
                    ['(i) 600, (ii) 140, (iii) 1000', false],
                    ['(i) 500, (ii) 240, (iii) 1020', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Shopping Prices): A family compares three kitchen appliances priced at ₹1986, ₹1099, and ₹1899 (page 59). Answer: (i) Which appliance is the cheapest? (ii) Which appliance is the most expensive? (iii) Write all three prices in decreasing order.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) ₹1099. (ii) ₹1986. (iii) ₹1986 > ₹1899 > ₹1099.',
                'options' => [
                    ['(i) ₹1099, (ii) ₹1986, (iii) ₹1986 > ₹1899 > ₹1099', true],
                    ['(i) ₹1899, (ii) ₹1986, (iii) ₹1099 > ₹1899 > ₹1986', false],
                    ['(i) ₹1099, (ii) ₹1899, (iii) ₹1986 > ₹1099 > ₹1899', false],
                    ['(i) ₹1986, (ii) ₹1099, (iii) ₹1899 > ₹1986 > ₹1099', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Thousands Around Us, Board Set-4', $questions);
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
