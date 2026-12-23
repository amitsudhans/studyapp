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

class Class4MathsChapter4ThousandsAroundUsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. In the langar donations table (page 39), how many plates are shown by 3 Hundred-flats, 4 Ten-rods, and 2 Ones?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '300 + 40 + 2 = 342 plates.',
                'options' => [
                    ['342', true],
                    ['324', false],
                    ['432', false],
                    ['243', false],
                ],
            ],
            [
                'name' => 'Q2. In the donations table (page 40), 2 bundles of 10 sticks and 5 loose sticks represent which number of buckets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 + 5 = 25.',
                'options' => [
                    ['25', true],
                    ['52', false],
                    ['15', false],
                    ['35', false],
                ],
            ],
            [
                'name' => 'Q3. Using Dienes Blocks, 10 Tens is equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Tens = 1 Hundred = 100.',
                'options' => [
                    ['1 Hundred (100)', true],
                    ['1 Thousand (1000)', false],
                    ['1 Ten (10)', false],
                    ['10 Ones', false],
                ],
            ],
            [
                'name' => 'Q4. What is the missing number in 895 + ___ = 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 895 = 105.',
                'options' => [
                    ['105', true],
                    ['115', false],
                    ['95', false],
                    ['205', false],
                ],
            ],
            [
                'name' => 'Q5. What is the missing number in 775 + ___ = 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 775 = 225.',
                'options' => [
                    ['225', true],
                    ['235', false],
                    ['325', false],
                    ['125', false],
                ],
            ],
            [
                'name' => 'Q6. What number is equal to "34 Tens and 12 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '340 + 12 = 352.',
                'options' => [
                    ['352', true],
                    ['3412', false],
                    ['342', false],
                    ['46', false],
                ],
            ],
            [
                'name' => 'Q7. What number is equal to "10 Tens and 1 One"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 + 1 = 101.',
                'options' => [
                    ['101', true],
                    ['11', false],
                    ['110', false],
                    ['1001', false],
                ],
            ],
            [
                'name' => 'Q8. Which number is shown by 1 Token of 1000, 3 Tokens of 10, and 8 Tokens of 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 + 30 + 8 = 1038.',
                'options' => [
                    ['1038', true],
                    ['1308', false],
                    ['138', false],
                    ['1083', false],
                ],
            ],
            [
                'name' => 'Q9. What is the number name of 1100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1100 is One Thousand One Hundred.',
                'options' => [
                    ['One Thousand One Hundred', true],
                    ['One Thousand Ten', false],
                    ['Eleven', false],
                    ['One Hundred Ten', false],
                ],
            ],
            [
                'name' => 'Q10. On the number line (page 55), which of these numbers lies between 2226 and 3226?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2236 is between 2226 and 3226.',
                'options' => [
                    ['2236', true],
                    ['2216', false],
                    ['3236', false],
                    ['3316', false],
                ],
            ],
            [
                'name' => 'Q11. On the place value slider, if you increase 6487 by 20, what number do you get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6487 + 20 = 6507.',
                'options' => [
                    ['6507', true],
                    ['6497', false],
                    ['6587', false],
                    ['6467', false],
                ],
            ],
            [
                'name' => 'Q12. Which is the SMALLER number: 7 Tens or 4 Hundreds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 Tens = 70, which is smaller than 4 Hundreds = 400.',
                'options' => [
                    ['7 Tens', true],
                    ['4 Hundreds', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q13. In the "Find Me!" grid (page 56), which 4-digit number has all digits the same?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2222 appears in the 4th row (columns 5 to 8).',
                'options' => [
                    ['2222', true],
                    ['5555', false],
                    ['8888', false],
                    ['9999', false],
                ],
            ],
            [
                'name' => 'Q14. Compare: 982 ___ 1024.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 3-digit number (982) is always smaller than a 4-digit number (1024): 982 < 1024.',
                'options' => [
                    ['982 < 1024', true],
                    ['982 > 1024', false],
                    ['982 = 1024', false],
                    ['1024 < 982', false],
                ],
            ],
            [
                'name' => 'Q15. Which cricketer scored the HIGHEST runs in the table on page 59?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mithali Raj scored 7805 runs, the highest in the table.',
                'options' => [
                    ['Mithali Raj (7805)', true],
                    ['Charlotte (6002)', false],
                    ['Suzie Bates (5114)', false],
                    ['Debbie Hockley (4064)', false],
                ],
            ],
            [
                'name' => 'Q16. Which mountain range in the table on page 60 has the LOWEST height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Bailadila Range is 1276 metres.',
                'options' => [
                    ['Bailadila Range (1276 m)', true],
                    ['Kalsubai (1646 m)', false],
                    ['Mullayanagiri (1930 m)', false],
                    ['Chaukhamba I (7138 m)', false],
                ],
            ],
            [
                'name' => 'Q17. Compare: 2 Thousands + 9 Hundreds + 9 Tens + 9 Ones ___ 3000.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2999 < 3000.',
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['None', false],
                ],
            ],
            [
                'name' => 'Q18. What is the SMALLEST 4-digit number that can be made using digits 2, 3, 4, 7 without repetition?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Arranging digits from smallest to largest gives 2347.',
                'options' => [
                    ['2347', true],
                    ['2437', false],
                    ['3247', false],
                    ['7432', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 982 is smaller than 1024. Reason (R): Any 3-digit counting number is always smaller than any 4-digit counting number.',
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
                'name' => 'Q20. Assertion (A): 2 Tens + 4 Thousands + 3 Hundreds equals 2430. Reason (R): 4 Thousands = 4000, 3 Hundreds = 300, and 2 Tens = 20, so the number is 4320.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (it equals 4320, not 2430), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the number for: (a) 45 Ones, (b) 35 Tens.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 45, (b) 350.',
                'options' => [
                    ['(a) 45, (b) 350', true],
                    ['(a) 450, (b) 35', false],
                    ['(a) 54, (b) 305', false],
                    ['(a) 45, (b) 3500', false],
                ],
            ],
            [
                'name' => 'Q22. Complete to make 1000: (a) 800 + ___ = 1000, (b) 980 + ___ = 1000.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 200, (b) 20.',
                'options' => [
                    ['(a) 200, (b) 20', true],
                    ['(a) 20, (b) 200', false],
                    ['(a) 100, (b) 120', false],
                    ['(a) 300, (b) 80', false],
                ],
            ],
            [
                'name' => 'Q23. Find the number represented by: (a) 1001 in words, (b) 1005 in expanded form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) One thousand one; (b) 1000 + 5.',
                'options' => [
                    ['(a) One thousand one; (b) 1000 + 5', true],
                    ['(a) One hundred one; (b) 100 + 5', false],
                    ['(a) One thousand ten; (b) 1000 + 50', false],
                    ['(a) Ten thousand one; (b) 1000 + 0 + 5', false],
                ],
            ],
            [
                'name' => 'Q24. Circle the smaller number in each pair (2B, page 57): (a) 2 Ones or 2 Hundreds, (b) 7 Tens or 4 Hundreds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2 Ones, (b) 7 Tens.',
                'options' => [
                    ['(a) 2 Ones, (b) 7 Tens', true],
                    ['(a) 2 Hundreds, (b) 4 Hundreds', false],
                    ['(a) 2 Ones, (b) 4 Hundreds', false],
                    ['(a) 2 Hundreds, (b) 7 Tens', false],
                ],
            ],
            [
                'name' => 'Q25. Explain in one line why 3102 is bigger than 3012.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Both have 3 Thousands, but 3102 has 1 Hundred while 3012 has 0 Hundreds.',
                'options' => [
                    ['Both have 3 Thousands, and 3102 has 1 Hundred compared to 0 Hundreds in 3012', true],
                    ['Because 3102 has 2 at the Ones place', false],
                    ['Because 3012 has 1 Ten which is bigger', false],
                    ['Because 3102 has more digits', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Write the numbers in words and expanded form: (a) 3452, (b) 4085.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3000 + 400 + 50 + 2; Three thousand four hundred fifty-two. (b) 4000 + 80 + 5; Four thousand eighty-five.',
                'options' => [
                    ['(a) 3000+400+50+2, Three thousand four hundred fifty-two; (b) 4000+80+5, Four thousand eighty-five', true],
                    ['(a) 3000+400+5+2; (b) 4000+800+5', false],
                    ['(a) 3400+52; (b) 400+85', false],
                    ['(a) Three hundred forty-five; (b) Four thousand eight hundred five', false],
                ],
            ],
            [
                'name' => 'Q27. Use the place value slider rules (page 54) to find: (a) 1895 + 1, (b) 2785 + 10, (c) 5648 − 10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1896, (b) 2795, (c) 5638.',
                'options' => [
                    ['(a) 1896, (b) 2795, (c) 5638', true],
                    ['(a) 1894, (b) 2775, (c) 5658', false],
                    ['(a) 1905, (b) 2885, (c) 5638', false],
                    ['(a) 1896, (b) 2786, (c) 5647', false],
                ],
            ],
            [
                'name' => 'Q28. Identify the numbers that lie strictly between 2226 and 3226 from: 3316, 3236, 2236, 2216, 3126, 3216.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2236, 3126, and 3216 lie between 2226 and 3226 (2216 is smaller; 3236 and 3316 are larger).',
                'options' => [
                    ['2236, 3126, 3216', true],
                    ['2216, 2236, 3236', false],
                    ['3126, 3216, 3236, 3316', false],
                    ['2236, 3126 only', false],
                ],
            ],
            [
                'name' => 'Q29. Write the correct numbers for Ram\'s and Richa\'s mistakes (page 54): (a) Ram wrote 7 Thousand 0 Hundreds 2 Tens 4 Ones as 724; (b) Richa wrote 5 Thousand 6 Hundreds 0 Tens 3 Ones as 563. Explain why 0 is needed.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7024, (b) 5603. Zero (0) acts as a place-holder so the other digits stay in their correct Thousands and Hundreds places.',
                'options' => [
                    ['(a) 7024, (b) 5603; zero acts as a place-holder to keep digits in the right places', true],
                    ['(a) 7240, (b) 5630; zero is added at the end', false],
                    ['(a) 724, (b) 563; zeros are not needed', false],
                    ['(a) 7042, (b) 5063', false],
                ],
            ],
            [
                'name' => 'Q30. Order the prices ₹1986, ₹1099, and ₹1899 from smallest to biggest, and find the difference between the highest and lowest price.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Increasing order: ₹1099 < ₹1899 < ₹1986. Difference = 1986 − 1099 = ₹887.',
                'options' => [
                    ['₹1099 < ₹1899 < ₹1986; difference = ₹887', true],
                    ['₹1099 < ₹1899 < ₹1986; difference = ₹987', false],
                    ['₹1899 < ₹1099 < ₹1986; difference = ₹800', false],
                    ['₹1099 < ₹1986 < ₹1899; difference = ₹887', false],
                ],
            ],
            [
                'name' => 'Q31. Explain why there are 999 numbers strictly between 7000 and 8000 (just like there are 99 numbers strictly between 700 and 800).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Strictly between 7000 and 8000 are the numbers 7001, 7002, ..., 7999. From 1 to 999 there are 999 numbers.',
                'options' => [
                    ['Numbers from 7001 to 7999 count from 1 to 999, giving 999 numbers', true],
                    ['8000 − 7000 = 1000 numbers', false],
                    ['7000 + 8000 = 15000', false],
                    ['There are only 900 numbers between 7000 and 8000', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Complete all 5 number-sequence puzzles from page 42: (a) 787, 788, __, __, __; (b) __, __, __, 933, 934; (c) __, 679, 689, __; (d) 338, 348, __, __; (e) __, 367, __, 567, __.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 789, 790, 791; (b) 930, 931, 932; (c) 669, 699; (d) 358, 368; (e) 267, 467, 667.',
                'options' => [
                    ['(a) 789,790,791; (b) 930,931,932; (c) 669, 699; (d) 358,368; (e) 267, 467, 667', true],
                    ['(a) 789,790,791; (b) 935,936,937; (c) 670, 690; (d) 358,368; (e) 357, 467, 577', false],
                    ['(a) 790,792,794; (b) 930,931,932; (c) 669, 699; (d) 350,360; (e) 267, 467, 667', false],
                    ['All five sequences increase by +1 only', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all parts of "Let Us Solve" (page 50): (a) 45 Ones, (b) 39 Ones, (c) 35 Tens, (d) 86 Tens, (e) 10 Tens and 1 One, (f) 15 Tens and 23 Ones, (g) 34 Tens and 12 Ones, (h) 19 Tens and 10 Ones, (i) 2 Hundreds, 13 Tens and 7 Ones.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 45, (b) 39, (c) 350, (d) 860, (e) 101, (f) 173, (g) 352, (h) 200, (i) 337.',
                'options' => [
                    ['45, 39, 350, 860, 101, 173, 352, 200, 337', true],
                    ['45, 39, 35, 86, 101, 1523, 3412, 1910, 2137', false],
                    ['45, 39, 350, 860, 110, 173, 352, 200, 237', false],
                    ['45, 39, 350, 860, 101, 163, 342, 190, 337', false],
                ],
            ],
            [
                'name' => 'Q34. Compare all 6 pairs on page 60 (Q5) using <, =, or >: (a) 2T+4Th+3H ___ 2043, (b) 2T+4Th+3H ___ 4320, (c) 2Th+9H+9T+9O ___ 3000, (d) 15O+9T+3H ___ 1593, (e) 5000+30+4 ___ 5034, (f) 5000+300+4 ___ 5340.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 4320 > 2043; (b) 4320 = 4320; (c) 2999 < 3000; (d) 405 < 1593; (e) 5034 = 5034; (f) 5304 < 5340.',
                'options' => [
                    ['(a) >, (b) =, (c) <, (d) <, (e) =, (f) <', true],
                    ['(a) <, (b) =, (c) >, (d) <, (e) =, (f) >', false],
                    ['(a) >, (b) >, (c) <, (d) =, (e) =, (f) <', false],
                    ['(a) =, (b) <, (c) <, (d) >, (e) <, (f) =', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to compare two 4-digit numbers using a Th-H-T-O place value chart (like 3012 vs 3102 and 2190 vs 2910), and arrange these 5 cricket scores in increasing order: 4064, 5114, 4814, 7805, 6002.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Start comparing from the leftmost place (Thousands): if Thousands are equal, move to Hundreds, then Tens, then Ones. 3012 < 3102 (0 H < 1 H); 2190 < 2910 (1 H < 9 H). Increasing order: 4064 < 4814 < 5114 < 6002 < 7805.',
                'options' => [
                    ['Compare from Th → H → T → O (3012 < 3102, 2190 < 2910); Order: 4064 < 4814 < 5114 < 6002 < 7805', true],
                    ['Compare from Ones place first; Order: 4064 < 5114 < 4814 < 6002 < 7805', false],
                    ['7805 < 6002 < 5114 < 4814 < 4064', false],
                    ['Only compare the Ones digits', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Langar Donations): For the community lunch, donations arrive: Rice (38 kg), Wheat flour (74 kg), Pulses (103 packets), Pumpkins (93), and Plates (342). Answer: (i) Which donation has the largest number? (ii) Write 103 in expanded form. (iii) How many more plates are needed to reach 500?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Plates (342). (ii) 100 + 3. (iii) 500 − 342 = 158 plates.',
                'options' => [
                    ['(i) Plates (342), (ii) 100 + 3, (iii) 158 plates', true],
                    ['(i) Pulses (103), (ii) 10 + 3, (iii) 168 plates', false],
                    ['(i) Plates (342), (ii) 100 + 30, (iii) 142 plates', false],
                    ['(i) Pumpkins (93), (ii) 100 + 3, (iii) 258 plates', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Thousand Pillars Temple): Saavira Kambada Basadi in Moodubidiri, Karnataka was built in the 1500s and has 1000 uniquely carved pillars. Answer: (i) How many Hundreds make 1000? (ii) If 850 pillars are counted, how many more remain to reach 1000? (iii) If 1500 is written in expanded form, what is it?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 10 Hundreds. (ii) 1000 − 850 = 150 pillars. (iii) 1000 + 500.',
                'options' => [
                    ['(i) 10, (ii) 150, (iii) 1000 + 500', true],
                    ['(i) 100, (ii) 250, (iii) 1000 + 50', false],
                    ['(i) 10, (ii) 50, (iii) 150 + 0', false],
                    ['(i) 1000, (ii) 150, (iii) 1000 + 5', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (4-Digit Number Maker): Using the digits 2, 3, 4, 7 without repetition, students make 24 different 4-digit numbers. Answer: (i) What is the largest number possible? (ii) What is the smallest number possible? (iii) Which place value decides that 7432 is greater than 4732?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7432. (ii) 2347. (iii) Thousands place (7 Thousands > 4 Thousands).',
                'options' => [
                    ['(i) 7432, (ii) 2347, (iii) Thousands place', true],
                    ['(i) 7342, (ii) 2437, (iii) Hundreds place', false],
                    ['(i) 7432, (ii) 2347, (iii) Ones place', false],
                    ['(i) 7777, (ii) 2222, (iii) Tens place', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Thousands Around Us, Board Set-3', $questions);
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
