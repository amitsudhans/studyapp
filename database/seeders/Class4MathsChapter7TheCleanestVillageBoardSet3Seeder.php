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

class Class4MathsChapter7TheCleanestVillageBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. What is the population of Mawlynnong village as shown on the school trip poster (page 95)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '77 Families, 414 people.',
                'options' => [
                    ['77 families, 414 people', true],
                    ['79 families, 500 people', false],
                    ['52 families, 914 people', false],
                    ['100 families, 400 people', false],
                ],
            ],
            [
                'name' => 'Q2. Using Sapan Dada\'s price list (page 96), what is the cost of 2 kg of onion (₹32/kg) and 2 kg of potato (₹37/kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 + 74 = ₹138.',
                'options' => [
                    ['₹138', true],
                    ['₹69', false],
                    ['₹128', false],
                    ['₹148', false],
                ],
            ],
            [
                'name' => 'Q3. At Udaya Didi\'s store (page 98), if Cost = ₹113 and Paid = ₹150, what is the balance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '150 − 113 = ₹37.',
                'options' => [
                    ['₹37', true],
                    ['₹27', false],
                    ['₹47', false],
                    ['₹33', false],
                ],
            ],
            [
                'name' => 'Q4. At Udaya Didi\'s store, if Cost = ₹580 and Balance = ₹120, how much did the customer pay?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '580 + 120 = ₹700.',
                'options' => [
                    ['₹700', true],
                    ['₹460', false],
                    ['₹600', false],
                    ['₹720', false],
                ],
            ],
            [
                'name' => 'Q5. In "A Strange Puzzle!" (page 99), Mala buys 2 oranges at ₹21 each and pays ₹200. What balance does Mala get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 − 42 = ₹158.',
                'options' => [
                    ['₹158', true],
                    ['₹179', false],
                    ['₹148', false],
                    ['₹168', false],
                ],
            ],
            [
                'name' => 'Q6. What is the maximum equal sum you can make on each side of the triangle using numbers 1 to 6 without repetition (page 100)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 is the maximum equal side sum (using corners 4, 5, 6).',
                'options' => [
                    ['12', true],
                    ['13', false],
                    ['15', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q7. What is 10 Ones regrouped into Tens, and 10 Tens regrouped into Hundreds (page 102)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Ones = 1 Ten, and 10 Tens = 1 Hundred.',
                'options' => [
                    ['1 Ten and 1 Hundred', true],
                    ['10 Tens and 10 Hundreds', false],
                    ['1 Hundred and 1 Thousand', false],
                    ['1 One and 1 Ten', false],
                ],
            ],
            [
                'name' => 'Q8. What is 700 + 289 (page 105)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '700 + 289 = 989.',
                'options' => [
                    ['989', true],
                    ['979', false],
                    ['889', false],
                    ['999', false],
                ],
            ],
            [
                'name' => 'Q9. What is 286 + 123 (page 105)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '286 + 123 = 409.',
                'options' => [
                    ['409', true],
                    ['399', false],
                    ['419', false],
                    ['309', false],
                ],
            ],
            [
                'name' => 'Q10. What is 345 − 123 (page 109)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '345 − 123 = 222.',
                'options' => [
                    ['222', true],
                    ['212', false],
                    ['232', false],
                    ['468', false],
                ],
            ],
            [
                'name' => 'Q11. What is 763 − 437 (page 109)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '763 − 437 = 326.',
                'options' => [
                    ['326', true],
                    ['336', false],
                    ['316', false],
                    ['426', false],
                ],
            ],
            [
                'name' => 'Q12. In the Wakanda library (page 109), which book has the MOST pages?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Panchantantra Tales has 236 pages.',
                'options' => [
                    ['Panchantantra Tales (236 pages)', true],
                    ['Swami and Friends (179 pages)', false],
                    ['Adventures of Feluda (128 pages)', false],
                    ['Akbar Birbal (96 pages)', false],
                ],
            ],
            [
                'name' => 'Q13. What is 811 + 99 (page 111c)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '811 + 99 = 910.',
                'options' => [
                    ['910', true],
                    ['900', false],
                    ['911', false],
                    ['899', false],
                ],
            ],
            [
                'name' => 'Q14. What is 764 − 657 (page 111d)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '764 − 657 = 107.',
                'options' => [
                    ['107', true],
                    ['117', false],
                    ['103', false],
                    ['207', false],
                ],
            ],
            [
                'name' => 'Q15. What is 435 + 462 (page 111d)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '435 + 462 = 897.',
                'options' => [
                    ['897', true],
                    ['887', false],
                    ['907', false],
                    ['797', false],
                ],
            ],
            [
                'name' => 'Q16. In the Number Pair Hunt 4×4 grid (page 112), which adjacent pair has the GREATEST sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '225 and 190 are horizontally adjacent in Row 3, and 225 + 190 = 415.',
                'options' => [
                    ['225 and 190 (sum 415)', true],
                    ['300 and 111 (sum 411)', false],
                    ['321 and 63 (sum 384)', false],
                    ['321 and 48 (sum 369)', false],
                ],
            ],
            [
                'name' => 'Q17. What is 35 + 99 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '35 + 100 − 1 = 134.',
                'options' => [
                    ['134', true],
                    ['135', false],
                    ['124', false],
                    ['144', false],
                ],
            ],
            [
                'name' => 'Q18. What is 403 − 245 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '403 − 245 = 158.',
                'options' => [
                    ['158', true],
                    ['168', false],
                    ['258', false],
                    ['148', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 811 + 99 equals 910. Reason (R): Adding 100 to 811 gives 911, and subtracting 1 gives 910.',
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
                'name' => 'Q20. Assertion (A): In the Number Pair Hunt grid, 300 and 111 have the greatest sum (411). Reason (R): 225 and 190 are adjacent in the grid and have a sum of 415, which is greater than 411.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (225 + 190 = 415 > 411), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Find the cost of: (a) 2 kg of radish (₹23/kg) + 2 kg of papaya (₹65/kg), (b) 3 kg of bananas (₹55/kg).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) ₹176, (b) ₹165.',
                'options' => [
                    ['(a) ₹176, (b) ₹165', true],
                    ['(a) ₹88, (b) ₹110', false],
                    ['(a) ₹176, (b) ₹155', false],
                    ['(a) ₹166, (b) ₹165', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 24 + 28, (b) 83 − 46.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 52, (b) 37.',
                'options' => [
                    ['(a) 52, (b) 37', true],
                    ['(a) 42, (b) 47', false],
                    ['(a) 52, (b) 33', false],
                    ['(a) 62, (b) 37', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 310 − 179, (b) 639 − 531.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 131, (b) 108.',
                'options' => [
                    ['(a) 131, (b) 108', true],
                    ['(a) 141, (b) 118', false],
                    ['(a) 131, (b) 118', false],
                    ['(a) 231, (b) 108', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 326 + 25, (b) 410 − 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 351, (b) 398.',
                'options' => [
                    ['(a) 351, (b) 398', true],
                    ['(a) 341, (b) 402', false],
                    ['(a) 351, (b) 388', false],
                    ['(a) 361, (b) 398', false],
                ],
            ],
            [
                'name' => 'Q25. Add: (a) 580 + 207, and subtract: (b) 754 − 409 (page 114).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 787, (b) 345.',
                'options' => [
                    ['(a) 787, (b) 345', true],
                    ['(a) 777, (b) 355', false],
                    ['(a) 787, (b) 335', false],
                    ['(a) 797, (b) 345', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. In "A Strange Puzzle!" (page 99), if each child buys 2 oranges at ₹21 each (₹42), find the balance for: (a) Krishna (₹50), (b) Sudama (₹100), (c) Neela (₹500).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) ₹8, (b) ₹58, (c) ₹458.',
                'options' => [
                    ['(a) ₹8, (b) ₹58, (c) ₹458', true],
                    ['(a) ₹29, (b) ₹79, (c) ₹479', false],
                    ['(a) ₹8, (b) ₹48, (c) ₹448', false],
                    ['(a) ₹18, (b) ₹58, (c) ₹458', false],
                ],
            ],
            [
                'name' => 'Q27. Solve from page 105 (Q2): (a) 654 + 95, (b) 476 + 324, (c) 534 + 483.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 749, (b) 800, (c) 1017.',
                'options' => [
                    ['(a) 749, (b) 800, (c) 1017', true],
                    ['(a) 739, (b) 790, (c) 1007', false],
                    ['(a) 749, (b) 810, (c) 917', false],
                    ['(a) 759, (b) 800, (c) 1027', false],
                ],
            ],
            [
                'name' => 'Q28. Solve from page 109 (Q5): (a) 803 − 350, (b) 900 − 328, and (c) 527 − 264 (page 108).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 453, (b) 572, (c) 263.',
                'options' => [
                    ['(a) 453, (b) 572, (c) 263', true],
                    ['(a) 553, (b) 672, (c) 253', false],
                    ['(a) 453, (b) 582, (c) 263', false],
                    ['(a) 443, (b) 572, (c) 363', false],
                ],
            ],
            [
                'name' => 'Q29. On the Delhi–Aligarh train (page 110), 894 people board at New Delhi. At Ghaziabad, 158 board and 23 alight. At Dadri, 67 board and 75 alight. How many passengers are on the train after Ghaziabad, and how many after Dadri?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'After Ghaziabad: 894 + 158 − 23 = 1029. After Dadri: 1029 + 67 − 75 = 1021.',
                'options' => [
                    ['After Ghaziabad: 1029; After Dadri: 1021', true],
                    ['After Ghaziabad: 1052; After Dadri: 1044', false],
                    ['After Ghaziabad: 1029; After Dadri: 1037', false],
                    ['After Ghaziabad: 929; After Dadri: 921', false],
                ],
            ],
            [
                'name' => 'Q30. Solve from page 111d: (a) 465 + 305, (b) 518 − 209, (c) 879 − 53.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 770, (b) 309, (c) 826.',
                'options' => [
                    ['(a) 770, (b) 309, (c) 826', true],
                    ['(a) 760, (b) 319, (c) 836', false],
                    ['(a) 770, (b) 299, (c) 826', false],
                    ['(a) 780, (b) 309, (c) 816', false],
                ],
            ],
            [
                'name' => 'Q31. Solve from page 114 (Q1): (a) 67 + 76, (b) 333 + 666, (c) 826 + 268.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 143, (b) 999, (c) 1094.',
                'options' => [
                    ['(a) 143, (b) 999, (c) 1094', true],
                    ['(a) 133, (b) 990, (c) 1084', false],
                    ['(a) 143, (b) 999, (c) 994', false],
                    ['(a) 153, (b) 999, (c) 1094', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve all 5 missing-number entries at Udaya Didi\'s store (page 98): (a) Cost ₹185, Paid ₹200; (b) Paid ₹200, Balance ₹0; (c) Cost ₹435, Paid ₹500; (d) Cost ₹149, Paid ₹500; (e) Paid ₹200, Balance ₹75; (f) Cost ₹580, Balance ₹120.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Balance ₹15, (b) Cost ₹200, (c) Balance ₹65, (d) Balance ₹351, (e) Cost ₹125, (f) Paid ₹700.',
                'options' => [
                    ['(a) ₹15, (b) ₹200, (c) ₹65, (d) ₹351, (e) ₹125, (f) ₹700', true],
                    ['(a) ₹25, (b) ₹0, (c) ₹75, (d) ₹361, (e) ₹275, (f) ₹460', false],
                    ['(a) ₹15, (b) ₹200, (c) ₹55, (d) ₹341, (e) ₹125, (f) ₹600', false],
                    ['(a) ₹15, (b) ₹200, (c) ₹65, (d) ₹351, (e) ₹135, (f) ₹680', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all 3 Wakanda Village Library problems (pages 109–110): (a) Rami (Panchatantra 236) vs Kesu (Akbar Birbal 96 + Karadi Tales 30 + Blue Umbrella 90); (b) Sumi read 23 pages of Feluda (128); (c) Jaggu read Swami and Friends (179) + Akbar Birbal (96) + 50 pages of Feluda out of all 6 books (759 pages).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Rami read more by 236 − 216 = 20 pages. (b) Sumi has 128 − 23 = 105 pages left. (c) Jaggu read 325 pages and has 759 − 325 = 434 pages left.',
                'options' => [
                    ['(a) Rami by 20 pages; (b) 105 pages left; (c) 434 pages left', true],
                    ['(a) Kesu by 20 pages; (b) 105 pages left; (c) 424 pages left', false],
                    ['(a) Rami by 30 pages; (b) 115 pages left; (c) 434 pages left', false],
                    ['(a) Rami by 20 pages; (b) 95 pages left; (c) 334 pages left', false],
                ],
            ],
            [
                'name' => 'Q34. Solve all 6 Missing Digits puzzles on page 113: (1) [?]6 + 1[?] = 50, (2) 1[?] + 2[?] = 38 (give valid digits), (3) 3[?]2 + [?]88 = 890, (4) 7[?] − 4[?] = 27 (give valid digits), (5) 65 − [??] = 25, (6) 47[?] − 14[?] = [?]27.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 36 + 14 = 50; (2) e.g. 15 + 23 = 38; (3) 302 + 588 = 890; (4) e.g. 75 − 48 = 27; (5) 65 − 40 = 25; (6) e.g. 476 − 149 = 327.',
                'options' => [
                    ['(1) 36+14=50, (2) e.g. 15+23=38, (3) 302+588=890, (4) e.g. 75−48=27, (5) 65−40=25, (6) e.g. 476−149=327', true],
                    ['(1) 46+14=50, (3) 312+588=890, (5) 65−30=25', false],
                    ['(1) 36+14=50, (3) 302+488=890, (5) 65−45=25', false],
                    ['None of the puzzles have solutions', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all 9 addition problems in Question 1 on page 114: (a) 23+489, (b) 105+295, (c) 630+56, (d) 35+99, (e) 409+387, (f) 67+76, (g) 580+207, (h) 333+666, (i) 826+268.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 512, (b) 400, (c) 686, (d) 134, (e) 796, (f) 143, (g) 787, (h) 999, (i) 1094.',
                'options' => [
                    ['512, 400, 686, 134, 796, 143, 787, 999, 1094', true],
                    ['502, 400, 676, 134, 786, 143, 787, 999, 1084', false],
                    ['512, 390, 686, 124, 796, 133, 777, 999, 994', false],
                    ['522, 400, 686, 144, 796, 143, 787, 990, 1094', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Number Pair Hunt Grid): Look at the 4×4 grid on page 112 (Row 1: 35, 100, 179, 68; Row 2: 111, 185, 143, 54; Row 3: 300, 48, 225, 190; Row 4: 54, 321, 63, 167). Answer: (i) What is the sum of the pair 225 and 190? (ii) What is the sum of the smallest-sum pair 68 and 54? (iii) What is the difference of the pair 321 and 48?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 225 + 190 = 415. (ii) 68 + 54 = 122. (iii) 321 − 48 = 273.',
                'options' => [
                    ['(i) 415, (ii) 122, (iii) 273', true],
                    ['(i) 411, (ii) 135, (iii) 252', false],
                    ['(i) 415, (ii) 117, (iii) 273', false],
                    ['(i) 384, (ii) 122, (iii) 258', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Triangle Puzzle 1–6): Students place numbers 1, 2, 3, 4, 5, 6 on the 6 circles of a triangle without repetition (page 100). Answer: (i) If each side sums to 9 with 5 and 6 in two midpoints, what is the third midpoint? (ii) If each side sums to 10, which three numbers sit at the corners? (iii) Can each side sum to 13?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 (since corners are 1, 2, 3). (ii) 1, 3, and 5. (iii) No, 12 is the maximum equal side sum.',
                'options' => [
                    ['(i) 4, (ii) 1, 3, and 5, (iii) No', true],
                    ['(i) 3, (ii) 2, 4, and 6, (iii) Yes', false],
                    ['(i) 4, (ii) 4, 5, and 6, (iii) Yes', false],
                    ['(i) 2, (ii) 1, 2, and 3, (iii) No', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Mother\'s Shopping for ₹163): On page 96–97, Sapan Dada sells Beans (₹95/kg), Radish (₹23/kg), Yam (₹45/kg), Custard apple (₹45/kg), Sapota (₹70/kg), Papaya (₹65/kg), Banana (₹55/kg). Answer: (i) If Mother buys 1 kg beans + 1 kg radish + 1 kg yam, what is the total cost? (ii) If she pays ₹200, what balance does she get? (iii) What is the cost of 1 kg sapota + 1 kg papaya?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 95 + 23 + 45 = ₹163. (ii) 200 − 163 = ₹37. (iii) 70 + 65 = ₹135.',
                'options' => [
                    ['(i) ₹163, (ii) ₹37, (iii) ₹135', true],
                    ['(i) ₹153, (ii) ₹47, (iii) ₹125', false],
                    ['(i) ₹163, (ii) ₹27, (iii) ₹135', false],
                    ['(i) ₹173, (ii) ₹37, (iii) ₹145', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Cleanest Village, Board Set-3', $questions);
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
