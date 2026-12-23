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

class Class4MathsChapter7TheCleanestVillageBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 7: The Cleanest Village', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. How far is Mawlynnong from Shillong as written on the field trip poster (page 95)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Location: East Khasi Hills, NH206, 79 Kms from Shillong.',
                'options' => [
                    ['79 km', true],
                    ['77 km', false],
                    ['131 km', false],
                    ['414 km', false],
                ],
            ],
            [
                'name' => 'Q2. Using Sapan Dada\'s price list (page 96), what is the cost of 2 kg of radish (₹23/kg) and 2 kg of papaya (₹65/kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '46 + 130 = ₹176.',
                'options' => [
                    ['₹176', true],
                    ['₹88', false],
                    ['₹166', false],
                    ['₹186', false],
                ],
            ],
            [
                'name' => 'Q3. Which combination of fruits/vegetables from Sapan Dada\'s cart costs EXACTLY ₹163 (page 97)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 kg beans (₹95) + 1 kg radish (₹23) + 1 kg yam (₹45) = 95 + 23 + 45 = ₹163.',
                'options' => [
                    ['1 kg beans + 1 kg radish + 1 kg yam', true],
                    ['1 kg sapota + 1 kg papaya + 1 kg banana', false],
                    ['2 kg beans + 1 kg potato', false],
                    ['1 kg onion + 1 kg potato + 1 kg sapota', false],
                ],
            ],
            [
                'name' => 'Q4. At Udaya Didi\'s store (page 98), if the cost is ₹149 and the customer pays ₹500, what is the balance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 149 = ₹351.',
                'options' => [
                    ['₹351', true],
                    ['₹361', false],
                    ['₹341', false],
                    ['₹451', false],
                ],
            ],
            [
                'name' => 'Q5. If a customer pays ₹200 and gets a balance of ₹75 (page 98), what was the cost of the item?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 − 75 = ₹125.',
                'options' => [
                    ['₹125', true],
                    ['₹135', false],
                    ['₹275', false],
                    ['₹115', false],
                ],
            ],
            [
                'name' => 'Q6. In "A Strange Puzzle!" (page 99), Sudama buys 2 oranges at ₹21 each and pays ₹100. What balance does he get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 − 42 = ₹58.',
                'options' => [
                    ['₹58', true],
                    ['₹48', false],
                    ['₹79', false],
                    ['₹68', false],
                ],
            ],
            [
                'name' => 'Q7. What is 654 + 95 (page 105)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '654 + 95 = 749.',
                'options' => [
                    ['749', true],
                    ['739', false],
                    ['759', false],
                    ['649', false],
                ],
            ],
            [
                'name' => 'Q8. What is 476 + 324 (page 105)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '476 + 324 = 800.',
                'options' => [
                    ['800', true],
                    ['790', false],
                    ['810', false],
                    ['700', false],
                ],
            ],
            [
                'name' => 'Q9. What is 534 + 483 (page 105)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '534 + 483 = 1017.',
                'options' => [
                    ['1017', true],
                    ['917', false],
                    ['1007', false],
                    ['1027', false],
                ],
            ],
            [
                'name' => 'Q10. What is 803 − 350 (page 109)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '803 − 350 = 453.',
                'options' => [
                    ['453', true],
                    ['553', false],
                    ['463', false],
                    ['443', false],
                ],
            ],
            [
                'name' => 'Q11. What is 900 − 328 (page 109)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '900 − 328 = 572.',
                'options' => [
                    ['572', true],
                    ['582', false],
                    ['672', false],
                    ['682', false],
                ],
            ],
            [
                'name' => 'Q12. In the Wakanda library (page 109), which book has the FEWEST pages?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Karadi Tales has 30 pages.',
                'options' => [
                    ['Karadi Tales (30 pages)', true],
                    ['Blue Umbrella (90 pages)', false],
                    ['Akbar Birbal (96 pages)', false],
                    ['Adventures of Feluda (128 pages)', false],
                ],
            ],
            [
                'name' => 'Q13. What is 326 + 25 (page 111c)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '326 + 25 = 351.',
                'options' => [
                    ['351', true],
                    ['341', false],
                    ['361', false],
                    ['350', false],
                ],
            ],
            [
                'name' => 'Q14. What is 675 + 5 (page 111c)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '675 + 5 = 680.',
                'options' => [
                    ['680', true],
                    ['670', false],
                    ['685', false],
                    ['690', false],
                ],
            ],
            [
                'name' => 'Q15. What is 518 − 209 (page 111d)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '518 − 209 = 309.',
                'options' => [
                    ['309', true],
                    ['319', false],
                    ['299', false],
                    ['311', false],
                ],
            ],
            [
                'name' => 'Q16. In the 4×4 Number Pair Hunt grid (page 112), how many vertical and horizontal adjacent number pairs are there in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 rows × 3 horizontal pairs + 4 columns × 3 vertical pairs = 12 + 12 = 24 pairs.',
                'options' => [
                    ['24', true],
                    ['16', false],
                    ['12', false],
                    ['32', false],
                ],
            ],
            [
                'name' => 'Q17. What is 333 + 666 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '333 + 666 = 999.',
                'options' => [
                    ['999', true],
                    ['990', false],
                    ['1000', false],
                    ['909', false],
                ],
            ],
            [
                'name' => 'Q18. What is 600 − 384 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '600 − 384 = 216.',
                'options' => [
                    ['216', true],
                    ['226', false],
                    ['316', false],
                    ['224', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 410 − 12 equals 398. Reason (R): Subtracting 10 from 410 gives 400, and subtracting 2 more gives 398.',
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
                'name' => 'Q20. Assertion (A): Preeti\'s cousin\'s school has 423 − 178 = 245 children. Reason (R): Since Preeti\'s school (423) has 178 children LESS than her cousin\'s school, her cousin\'s school has 423 + 178 = 601 children.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (245 is wrong; cousin\'s school has more children), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Find the cost of: (a) 2 kg of beans (₹95/kg), (b) 1 kg of custard apple (₹45) + 1 kg of sapota (₹70).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) ₹190, (b) ₹115.',
                'options' => [
                    ['(a) ₹190, (b) ₹115', true],
                    ['(a) ₹180, (b) ₹105', false],
                    ['(a) ₹190, (b) ₹125', false],
                    ['(a) ₹195, (b) ₹115', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 438 + 476, (b) 438 − 215.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 914, (b) 223.',
                'options' => [
                    ['(a) 914, (b) 223', true],
                    ['(a) 814, (b) 213', false],
                    ['(a) 914, (b) 233', false],
                    ['(a) 904, (b) 223', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 38 + 16, (b) 185 + 125.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 54, (b) 310.',
                'options' => [
                    ['(a) 54, (b) 310', true],
                    ['(a) 44, (b) 300', false],
                    ['(a) 54, (b) 320', false],
                    ['(a) 64, (b) 310', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 204 − 10, (b) 879 − 53.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 194, (b) 826.',
                'options' => [
                    ['(a) 194, (b) 826', true],
                    ['(a) 196, (b) 836', false],
                    ['(a) 194, (b) 816', false],
                    ['(a) 214, (b) 826', false],
                ],
            ],
            [
                'name' => 'Q25. Subtract: (a) 300 − 45, (b) 546 − 538 (page 114).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 255, (b) 8.',
                'options' => [
                    ['(a) 255, (b) 8', true],
                    ['(a) 265, (b) 18', false],
                    ['(a) 255, (b) 12', false],
                    ['(a) 245, (b) 8', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Complete the missing values in Udaya Didi\'s store table (page 98): (a) Cost ₹185, Paid ₹200 → Balance ___; (b) Cost ₹435, Paid ₹500 → Balance ___; (c) Cost ₹149, Paid ₹500 → Balance ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) ₹15, (b) ₹65, (c) ₹351.',
                'options' => [
                    ['(a) ₹15, (b) ₹65, (c) ₹351', true],
                    ['(a) ₹25, (b) ₹75, (c) ₹361', false],
                    ['(a) ₹15, (b) ₹55, (c) ₹341', false],
                    ['(a) ₹35, (b) ₹65, (c) ₹351', false],
                ],
            ],
            [
                'name' => 'Q27. Explain why Preeti\'s cousin\'s school has 601 children (page 105 Q3) and solve: (a) 32 + 47, (b) 286 + 123, (c) 700 + 289.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Preeti\'s school (423) has 178 fewer children, so cousin\'s school has 423 + 178 = 601. (a) 79, (b) 409, (c) 989.',
                'options' => [
                    ['423 + 178 = 601; (a) 79, (b) 409, (c) 989', true],
                    ['423 − 178 = 245; (a) 79, (b) 399, (c) 989', false],
                    ['423 + 178 = 601; (a) 89, (b) 409, (c) 979', false],
                    ['423 + 178 = 591', false],
                ],
            ],
            [
                'name' => 'Q28. Solve from page 109 (Q5): (a) 83 − 29, (b) 345 − 123, (c) 763 − 437.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 54, (b) 222, (c) 326.',
                'options' => [
                    ['(a) 54, (b) 222, (c) 326', true],
                    ['(a) 64, (b) 222, (c) 336', false],
                    ['(a) 54, (b) 232, (c) 326', false],
                    ['(a) 44, (b) 222, (c) 316', false],
                ],
            ],
            [
                'name' => 'Q29. Find two numbers whose sum is 856 and two other numbers whose difference is 563 (page 112e).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Example for sum 856: 500 + 356 = 856 (or 400 + 456). Example for difference 563: 800 − 237 = 563 (or 663 − 100 = 563).',
                'options' => [
                    ['Sum: e.g., 500 + 356 = 856; Difference: e.g., 663 − 100 = 563', true],
                    ['Sum: 500 + 300 = 856; Difference: 600 − 100 = 563', false],
                    ['Sum: 400 + 400 = 856; Difference: 700 − 200 = 563', false],
                    ['No two numbers can make 856 or 563', false],
                ],
            ],
            [
                'name' => 'Q30. Solve from page 114: (a) 105 + 295, (b) 630 + 56, (c) 826 + 268.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 400, (b) 686, (c) 1094.',
                'options' => [
                    ['(a) 400, (b) 686, (c) 1094', true],
                    ['(a) 390, (b) 686, (c) 1084', false],
                    ['(a) 400, (b) 676, (c) 1094', false],
                    ['(a) 410, (b) 686, (c) 994', false],
                ],
            ],
            [
                'name' => 'Q31. Solve from page 114 (Q2): (a) 962 − 268, (b) 706 − 209, (c) 842 − 387.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 694, (b) 497, (c) 455.',
                'options' => [
                    ['(a) 694, (b) 497, (c) 455', true],
                    ['(a) 704, (b) 507, (c) 465', false],
                    ['(a) 694, (b) 497, (c) 445', false],
                    ['(a) 684, (b) 487, (c) 455', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Show the step-by-step regrouping (using Hundreds, Tens, Ones) for: (a) 438 + 476 (page 102) and (b) 310 − 179 (page 107).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 8+6=14 Ones (1 Ten + 4 Ones), 3+7+1=11 Tens (1 Hundred + 1 Ten), 4+4+1=9 Hundreds → 914. (b) Regroup 1 Ten to 10 Ones (10−9=1), regroup 1 Hundred to 10 Tens (10−7=3), remaining 2−1=1 Hundred → 131.',
                'options' => [
                    ['(a) 438+476 = 914 (14 O → 1T+4O, 11 T → 1H+1T); (b) 310−179 = 131 (regroup 1T=10O and 1H=10T)', true],
                    ['(a) 438+476 = 804; (b) 310−179 = 231', false],
                    ['(a) 438+476 = 914; (b) 310−179 = 141', false],
                    ['No regrouping is needed in either problem', false],
                ],
            ],
            [
                'name' => 'Q33. Complete the entire Kalakshitij performing arts table (page 105): Boys (78 tabla, 532 singers), Girls (95 tabla, 346 singers), plus 15 new girls joining tabla. Find: (a) total boys, (b) total girls initially, (c) total tabla players initially, (d) total singers, (e) girls playing tabla after 15 more join.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 610 boys; (b) 441 girls; (c) 173 tabla players; (d) 878 singers; (e) 95 + 15 = 110 girls play tabla now.',
                'options' => [
                    ['(a) 610, (b) 441, (c) 173, (d) 878, (e) 110 girls', true],
                    ['(a) 600, (b) 431, (c) 163, (d) 868, (e) 100 girls', false],
                    ['(a) 610, (b) 441, (c) 188, (d) 878, (e) 95 girls', false],
                    ['(a) 510, (b) 441, (c) 173, (d) 878, (e) 110 girls', false],
                ],
            ],
            [
                'name' => 'Q34. Solve all 4 balances in "A Strange Puzzle!" (page 99) where Krishna (₹50), Sudama (₹100), Mala (₹200), and Neela (₹500) each buy 2 oranges at ₹21 each, and find the sum of all 4 balances.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cost per child = ₹42. Balances: Krishna = ₹8, Sudama = ₹58, Mala = ₹158, Neela = ₹458. Total balance = 8 + 58 + 158 + 458 = ₹682 (check: 850 − 168 = 682).',
                'options' => [
                    ['Krishna ₹8, Sudama ₹58, Mala ₹158, Neela ₹458; Total = ₹682', true],
                    ['Krishna ₹29, Sudama ₹79, Mala ₹179, Neela ₹479; Total = ₹766', false],
                    ['Krishna ₹8, Sudama ₹58, Mala ₹158, Neela ₹458; Total = ₹782', false],
                    ['Krishna ₹18, Sudama ₹68, Mala ₹168, Neela ₹468', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all 6 subtraction problems from page 114 (Q2 d–i): (d) 842 − 387, (e) 674 − 76, (f) 754 − 409, (g) 403 − 245, (h) 600 − 384, (i) 546 − 538.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(d) 455, (e) 598, (f) 345, (g) 158, (h) 216, (i) 8.',
                'options' => [
                    ['(d) 455, (e) 598, (f) 345, (g) 158, (h) 216, (i) 8', true],
                    ['(d) 465, (e) 588, (f) 355, (g) 168, (h) 226, (i) 18', false],
                    ['(d) 455, (e) 598, (f) 345, (g) 258, (h) 316, (i) 8', false],
                    ['(d) 445, (e) 608, (f) 345, (g) 158, (h) 216, (i) 12', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Delhi–Aligarh Train): A train starts at New Delhi with 894 passengers. At Ghaziabad Jn, 158 board and 23 alight. At Dadri, 67 board and 75 alight. Answer: (i) How many passengers are on the train after Ghaziabad Jn? (ii) How many passengers are on the train leaving Dadri? (iii) How many people alighted at the final stop, Aligarh Jn?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 894 + 158 − 23 = 1029. (ii) 1029 + 67 − 75 = 1021. (iii) 1021.',
                'options' => [
                    ['(i) 1029, (ii) 1021, (iii) 1021', true],
                    ['(i) 1052, (ii) 1044, (iii) 1044', false],
                    ['(i) 1029, (ii) 1037, (iii) 1037', false],
                    ['(i) 929, (ii) 921, (iii) 921', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Gombe Habba Dolls & Mangoes): Ranganna made 639 dolls and sold 531 dolls. Ram Chacha harvested 264 mangoes last year and 527 mangoes this year (page 108). Answer: (i) How many dolls are left with Ranganna? (ii) How many more mangoes did Ram Chacha get this year? (iii) What is the total number of mangoes Ram Chacha got in both years combined?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 639 − 531 = 108 dolls. (ii) 527 − 264 = 263 mangoes. (iii) 264 + 527 = 791 mangoes.',
                'options' => [
                    ['(i) 108 dolls, (ii) 263 mangoes, (iii) 791 mangoes', true],
                    ['(i) 118 dolls, (ii) 253 mangoes, (iii) 781 mangoes', false],
                    ['(i) 108 dolls, (ii) 263 mangoes, (iii) 691 mangoes', false],
                    ['(i) 98 dolls, (ii) 273 mangoes, (iii) 791 mangoes', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Sapan Dada\'s Fruit Cart): Banana = ₹55/kg, Papaya = ₹65/kg, Sapota = ₹70/kg, Onion = ₹32/kg, Potato = ₹37/kg (page 96). Answer: (i) Cost of 3 kg bananas? (ii) If Lou pays ₹200 for 3 kg bananas, what balance does he get? (iii) Cost of 1 kg onion + 1 kg potato?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 × 55 = ₹165. (ii) 200 − 165 = ₹35. (iii) 32 + 37 = ₹69.',
                'options' => [
                    ['(i) ₹165, (ii) ₹35, (iii) ₹69', true],
                    ['(i) ₹155, (ii) ₹45, (iii) ₹69', false],
                    ['(i) ₹165, (ii) ₹25, (iii) ₹59', false],
                    ['(i) ₹175, (ii) ₹35, (iii) ₹79', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Cleanest Village, Board Set-2', $questions);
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
