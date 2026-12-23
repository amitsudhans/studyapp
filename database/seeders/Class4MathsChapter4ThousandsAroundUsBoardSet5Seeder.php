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

class Class4MathsChapter4ThousandsAroundUsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. In the langar donations table (page 39), 10 bundles of 10 pulses packets + 3 loose packets equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 + 3 = 103.',
                'options' => [
                    ['103', true],
                    ['13', false],
                    ['130', false],
                    ['1003', false],
                ],
            ],
            [
                'name' => 'Q2. How many people had lunch in the 1:30–2:00 time slot (page 41)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '325 people had lunch in the 1:30–2:00 slot.',
                'options' => [
                    ['325', true],
                    ['52', false],
                    ['145', false],
                    ['508', false],
                ],
            ],
            [
                'name' => 'Q3. Using Dienes Blocks, 1000 is equal to how many Hundreds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Hundreds = 1000.',
                'options' => [
                    ['10 Hundreds', true],
                    ['100 Hundreds', false],
                    ['5 Hundreds', false],
                    ['1 Hundred', false],
                ],
            ],
            [
                'name' => 'Q4. What is the missing number in 497 + ___ = 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 497 = 503.',
                'options' => [
                    ['503', true],
                    ['513', false],
                    ['403', false],
                    ['507', false],
                ],
            ],
            [
                'name' => 'Q5. What is the missing number in 500 + ___ = 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 500 = 500.',
                'options' => [
                    ['500', true],
                    ['50', false],
                    ['400', false],
                    ['600', false],
                ],
            ],
            [
                'name' => 'Q6. What number is equal to "6 Tens and 22 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 22 = 82.',
                'options' => [
                    ['82', true],
                    ['622', false],
                    ['28', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q7. What number is equal to "3 Hundreds, 14 Tens, and 8 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '300 + 140 + 8 = 448.',
                'options' => [
                    ['448', true],
                    ['3148', false],
                    ['348', false],
                    ['458', false],
                ],
            ],
            [
                'name' => 'Q8. What number is equal to "12 Hundreds, 18 Tens, and 2 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1200 + 180 + 2 = 1382.',
                'options' => [
                    ['1382', true],
                    ['12182', false],
                    ['1282', false],
                    ['1482', false],
                ],
            ],
            [
                'name' => 'Q9. What is the next number in the car sequence (page 42): 338, 348, ___?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each car increases by 10: 348 + 10 = 358.',
                'options' => [
                    ['358', true],
                    ['349', false],
                    ['448', false],
                    ['368', false],
                ],
            ],
            [
                'name' => 'Q10. Which number is formed by 1000 + 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 + 10 = 1010.',
                'options' => [
                    ['1010', true],
                    ['1100', false],
                    ['1001', false],
                    ['110', false],
                ],
            ],
            [
                'name' => 'Q11. On the place value slider (page 54), what is 5648 decreased by 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5648 − 10 = 5638.',
                'options' => [
                    ['5638', true],
                    ['5658', false],
                    ['5548', false],
                    ['5647', false],
                ],
            ],
            [
                'name' => 'Q12. Which of these numbers lies strictly between 2226 and 3226?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3216 is between 2226 and 3226.',
                'options' => [
                    ['3216', true],
                    ['3236', false],
                    ['2216', false],
                    ['3316', false],
                ],
            ],
            [
                'name' => 'Q13. What is the number for "Two thousand five hundred and seventy-six"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2000 + 500 + 70 + 6 = 2576.',
                'options' => [
                    ['2576', true],
                    ['2567', false],
                    ['2756', false],
                    ['20576', false],
                ],
            ],
            [
                'name' => 'Q14. Which is the SMALLER number: 2 Ones or 2 Hundreds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 Ones (2) < 2 Hundreds (200).',
                'options' => [
                    ['2 Ones', true],
                    ['2 Hundreds', false],
                    ['Both are equal', false],
                    ['Cannot say', false],
                ],
            ],
            [
                'name' => 'Q15. What is the correct sign between 1009 and 9001?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1009 < 9001 (1 Thousand < 9 Thousands).',
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['None', false],
                ],
            ],
            [
                'name' => 'Q16. Compare: 5000 + 300 + 4 ___ 5340.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5304 < 5340.',
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['None', false],
                ],
            ],
            [
                'name' => 'Q17. Which cricketer scored 5114 runs in the table on page 59?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Suzie Bates scored 5114 runs.',
                'options' => [
                    ['Suzie Bates', true],
                    ['Karen Rolton', false],
                    ['Charlotte', false],
                    ['Debbie Hockley', false],
                ],
            ],
            [
                'name' => 'Q18. How many numbers are strictly between 7000 and 8000 (excluding 7000 and 8000)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '999 numbers.',
                'options' => [
                    ['999', true],
                    ['900', false],
                    ['1000', false],
                    ['99', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 5000 + 30 + 4 is equal to 5034. Reason (R): In 5034, there are 5 Thousands, 0 Hundreds, 3 Tens, and 4 Ones.',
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
                'name' => 'Q20. Assertion (A): 2999 is greater than 3000. Reason (R): 2 Thousands is less than 3 Thousands, so 2999 < 3000.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (2999 < 3000), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the number for: (a) 1000 + 100, (b) 3000 + 0 + 10 + 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1100, (b) 3019.',
                'options' => [
                    ['(a) 1100, (b) 3019', true],
                    ['(a) 1010, (b) 3109', false],
                    ['(a) 1100, (b) 3190', false],
                    ['(a) 1001, (b) 3019', false],
                ],
            ],
            [
                'name' => 'Q22. Fill in the blanks to make 1000: (a) 670 + ___ = 1000, (b) 980 + ___ = 1000.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 330, (b) 20.',
                'options' => [
                    ['(a) 330, (b) 20', true],
                    ['(a) 430, (b) 20', false],
                    ['(a) 330, (b) 120', false],
                    ['(a) 230, (b) 80', false],
                ],
            ],
            [
                'name' => 'Q23. Write the standard numbers for: (a) 4 Tens and 12 Ones, (b) 19 Tens and 10 Ones.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 52, (b) 200.',
                'options' => [
                    ['(a) 52, (b) 200', true],
                    ['(a) 412, (b) 1910', false],
                    ['(a) 42, (b) 190', false],
                    ['(a) 52, (b) 210', false],
                ],
            ],
            [
                'name' => 'Q24. Using the place value slider (page 54), find: (a) 3369 − 2, (b) 6487 + 20.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 3367, (b) 6507.',
                'options' => [
                    ['(a) 3367, (b) 6507', true],
                    ['(a) 3371, (b) 6467', false],
                    ['(a) 3349, (b) 6489', false],
                    ['(a) 3367, (b) 6687', false],
                ],
            ],
            [
                'name' => 'Q25. Write the largest and smallest 4-digit numbers using the digits 2, 3, 4, 7 without repetition.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Largest: 7432; Smallest: 2347.',
                'options' => [
                    ['Largest: 7432; Smallest: 2347', true],
                    ['Largest: 7342; Smallest: 2437', false],
                    ['Largest: 7777; Smallest: 2222', false],
                    ['Largest: 4732; Smallest: 2347', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Write the missing numbers in these sequences: (a) 2008, 2009, ___, ___; (b) ___, ___, 4892, 4893; (c) ___, ___, 8002, 8003.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2010, 2011; (b) 4890, 4891; (c) 8000, 8001.',
                'options' => [
                    ['(a) 2010, 2011; (b) 4890, 4891; (c) 8000, 8001', true],
                    ['(a) 2006, 2007; (b) 4894, 4895; (c) 8004, 8005', false],
                    ['(a) 2010, 2011; (b) 4891, 4890; (c) 7999, 8000', false],
                    ['(a) 2010, 2020; (b) 4882, 4891; (c) 8000, 8001', false],
                ],
            ],
            [
                'name' => 'Q27. Write the numbers for: (a) 1 Thousand, 5 Hundreds, 10 Tens, and 17 Ones; (b) 12 Hundreds, 18 Tens, and 2 Ones; (c) 34 Tens and 12 Ones.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1617, (b) 1382, (c) 352.',
                'options' => [
                    ['(a) 1617, (b) 1382, (c) 352', true],
                    ['(a) 1517, (b) 1282, (c) 342', false],
                    ['(a) 151017, (b) 12182, (c) 3412', false],
                    ['(a) 1617, (b) 1392, (c) 362', false],
                ],
            ],
            [
                'name' => 'Q28. Write the arrow cards needed to make 3452 and 4085, and write both in expanded form.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3452: cards 3000, 400, 50, 2 → 3000 + 400 + 50 + 2. 4085: cards 4000, 80, 5 → 4000 + 80 + 5.',
                'options' => [
                    ['3452: 3000, 400, 50, 2 (3000+400+50+2); 4085: 4000, 80, 5 (4000+80+5)', true],
                    ['3452: 3, 4, 5, 2; 4085: 4, 0, 8, 5', false],
                    ['3452: 3000+40+52; 4085: 4000+800+5', false],
                    ['4085 uses a 400 card instead of 4000', false],
                ],
            ],
            [
                'name' => 'Q29. Compare using <, =, or >: (a) 2 Tens + 4 Thousands + 3 Hundreds ___ 2043; (b) 5000 + 30 + 4 ___ 5034; (c) 5000 + 300 + 4 ___ 5340.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4320 > 2043; (b) 5034 = 5034; (c) 5304 < 5340.',
                'options' => [
                    ['(a) >, (b) =, (c) <', true],
                    ['(a) <, (b) =, (c) >', false],
                    ['(a) >, (b) <, (c) =', false],
                    ['(a) =, (b) >, (c) <', false],
                ],
            ],
            [
                'name' => 'Q30. Explain Ram\'s mistake (writing 724 for 7 Thousand 0 Hundreds 2 Tens 4 Ones) and Richa\'s mistake (writing 563 for 5 Thousand 6 Hundreds 0 Tens 3 Ones), and write the correct numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Both omitted the zero place-holder (0 Hundreds for Ram, 0 Tens for Richa). Correct numbers: 7024 and 5603.',
                'options' => [
                    ['Both missed the zero place-holder; correct numbers are 7024 and 5603', true],
                    ['Both added extra zeros; correct numbers are 724 and 563', false],
                    ['Correct numbers are 7240 and 5630', false],
                    ['Correct numbers are 7042 and 5063', false],
                ],
            ],
            [
                'name' => 'Q31. Order these 4-digit numbers in DECREASING order: 8586, 7138, 7816, 8611, 1930.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8611 > 8586 > 7816 > 7138 > 1930.',
                'options' => [
                    ['8611 > 8586 > 7816 > 7138 > 1930', true],
                    ['8586 > 8611 > 7816 > 7138 > 1930', false],
                    ['1930 < 7138 < 7816 < 8586 < 8611', false],
                    ['8611 > 7816 > 8586 > 7138 > 1930', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Complete the remaining 5 langar donations from page 40: (a) Buckets (2 Tens + 5 Ones), (b) Oil (Twelve), (c) Salt (10+10+10+10+10), (d) Sugar (midpoint between 60 and 70), (e) Tumblers (Ten more than three hundred twelve).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 25, (b) 12, (c) 50, (d) 65, (e) 322.',
                'options' => [
                    ['(a) 25, (b) 12, (c) 50, (d) 65, (e) 322', true],
                    ['(a) 52, (b) 20, (c) 40, (d) 62, (e) 302', false],
                    ['(a) 25, (b) 12, (c) 50, (d) 75, (e) 312', false],
                    ['(a) 20, (b) 12, (c) 60, (d) 65, (e) 332', false],
                ],
            ],
            [
                'name' => 'Q33. Explain how Dienes Blocks represent 1, 10, 100, and 1000, and solve all 5 break-ups of 1000 on page 47: (a) 900+__, (b) 800+__, (c) 850+__, (d) 760+__, (e) 1000 − __ = 400.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10 Ones = 1 Ten (10), 10 Tens = 1 Hundred (100), 10 Hundreds = 1 Thousand (1000). Break-ups: (a) 100, (b) 200, (c) 150, (d) 240, (e) 600.',
                'options' => [
                    ['10 Ones=1 Ten, 10 Tens=1 Hundred, 10 Hundreds=1 Thousand; (a) 100, (b) 200, (c) 150, (d) 240, (e) 600', true],
                    ['(a) 100, (b) 200, (c) 250, (d) 340, (e) 400', false],
                    ['(a) 10, (b) 20, (c) 15, (d) 24, (e) 60', false],
                    ['10 Hundreds = 100; (a) 100, (b) 200, (c) 150, (d) 240, (e) 600', false],
                ],
            ],
            [
                'name' => 'Q34. Solve all 6 comparison pairs (2A & 2B on page 57) and all 4 comparisons (Q1 on page 59): 30 vs 300, 6000 vs 600, 6000 vs 3000, 2 Ones vs 2 Hundreds, 5 Tens vs 2 Thousands, 7 Tens vs 4 Hundreds; and 2190 vs 2910, 7087 vs 7088, 1009 vs 9001, 982 vs 1024.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Bigger: 300, 6000, 6000. Smaller: 2 Ones, 5 Tens, 7 Tens. Signs: 2190 < 2910, 7087 < 7088, 1009 < 9001, 982 < 1024.',
                'options' => [
                    ['Bigger: 300, 6000, 6000; Smaller: 2 Ones, 5 Tens, 7 Tens; all four page-59 pairs use <', true],
                    ['Bigger: 30, 600, 3000; Smaller: 2 Hundreds, 2 Thousands, 4 Hundreds', false],
                    ['Bigger: 300, 6000, 6000; page-59 pairs use >, <, >, <', false],
                    ['982 > 1024 because 9 > 1', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to make all 4-digit numbers starting with 7 using the digits 2, 3, 4, 7 without repetition (6 numbers), arrange them in decreasing order, and state how many total 4-digit numbers can be formed from 2, 3, 4, 7.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The 6 numbers starting with 7 in decreasing order are: 7432, 7423, 7342, 7324, 7243, 7234. Since each of the 4 starting digits (7, 4, 3, 2) gives 6 numbers, there are 4 × 6 = 24 numbers in total.',
                'options' => [
                    ['7432, 7423, 7342, 7324, 7243, 7234; 4 × 6 = 24 total numbers', true],
                    ['7432, 7342, 7243 only; 12 total numbers', false],
                    ['7777, 7432, 7423, 7342, 7324, 7243; 24 total numbers', false],
                    ['7234, 7243, 7324, 7342, 7423, 7432 is decreasing order', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Gurudwara Plate Records): On page 58, February used 1213 plates and March used 2121 plates. December used 4 tokens of 1000. Answer: (i) How many plates were used in December? (ii) How many more plates were used in December than in February? (iii) Which place value helps compare 3012 and 3102?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4000 plates. (ii) 4000 − 1213 = 2787 plates. (iii) Hundreds place (H).',
                'options' => [
                    ['(i) 4000, (ii) 2787, (iii) Hundreds place', true],
                    ['(i) 400, (ii) 813, (iii) Thousands place', false],
                    ['(i) 4000, (ii) 2887, (iii) Tens place', false],
                    ['(i) 4000, (ii) 2787, (iii) Ones place', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Cricket Runs): Five women cricketers played 200 ODIs: Debbie Hockley (4064), Suzie Bates (5114), Karen Rolton (4814), Mithali Raj (7805), Charlotte (6002). Answer: (i) Who scored the lowest runs? (ii) Who scored between 5000 and 6000? (iii) Write Mithali Raj\'s score in expanded form.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Debbie Hockley (4064). (ii) Suzie Bates (5114). (iii) 7000 + 800 + 5.',
                'options' => [
                    ['(i) Debbie Hockley, (ii) Suzie Bates, (iii) 7000 + 800 + 5', true],
                    ['(i) Karen Rolton, (ii) Charlotte, (iii) 7000 + 80 + 5', false],
                    ['(i) Debbie Hockley, (ii) Karen Rolton, (iii) 700 + 80 + 5', false],
                    ['(i) Mithali Raj, (ii) Suzie Bates, (iii) 7000 + 800 + 50', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Number Line 8500–9000): On page 55, a number line runs from 8500 to 9000. Students mark 8679, 8990, 8923, and 8763. Answer: (i) Which of the four numbers is closest to 9000? (ii) Which of the four numbers is smallest? (iii) Write the four numbers in increasing order.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8990 (only 10 away from 9000). (ii) 8679. (iii) 8679 < 8763 < 8923 < 8990.',
                'options' => [
                    ['(i) 8990, (ii) 8679, (iii) 8679 < 8763 < 8923 < 8990', true],
                    ['(i) 8923, (ii) 8763, (iii) 8763 < 8679 < 8923 < 8990', false],
                    ['(i) 8990, (ii) 8679, (iii) 8990 < 8923 < 8763 < 8679', false],
                    ['(i) 8763, (ii) 8679, (iii) 8679 < 8923 < 8763 < 8990', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Thousands Around Us, Board Set-5', $questions);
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
