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

class Class4MathsChapter7TheCleanestVillageBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. What is the departure and arrival time of the school bus for the Mawlynnong trip (page 95)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Departure from school: 7 am; Arrival at school: 4 pm.',
                'options' => [
                    ['Departure: 7 am, Arrival: 4 pm', true],
                    ['Departure: 8 am, Arrival: 3 pm', false],
                    ['Departure: 6 am, Arrival: 5 pm', false],
                    ['Departure: 9 am, Arrival: 4 pm', false],
                ],
            ],
            [
                'name' => 'Q2. On Sapan Dada\'s price list (page 96), which two items cost ₹45 per kg each?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Custard apple (₹45) and Yam (₹45) both cost ₹45 per kg.',
                'options' => [
                    ['Custard apple and Yam', true],
                    ['Onion and Potato', false],
                    ['Papaya and Banana', false],
                    ['Radish and Beans', false],
                ],
            ],
            [
                'name' => 'Q3. What is the cost of 1 kg of papaya (₹65) and 1 kg of banana (₹55)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '65 + 55 = ₹120.',
                'options' => [
                    ['₹120', true],
                    ['₹110', false],
                    ['₹130', false],
                    ['₹100', false],
                ],
            ],
            [
                'name' => 'Q4. At Udaya Didi\'s store (page 98), if the cost is ₹46 and the customer pays ₹50, what is the balance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 − 46 = ₹4.',
                'options' => [
                    ['₹4', true],
                    ['₹6', false],
                    ['₹14', false],
                    ['₹54', false],
                ],
            ],
            [
                'name' => 'Q5. In "A Strange Puzzle!" (page 99), Neela buys 2 oranges at ₹21 each and pays ₹500. What balance does Neela get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 42 = ₹458.',
                'options' => [
                    ['₹458', true],
                    ['₹479', false],
                    ['₹468', false],
                    ['₹448', false],
                ],
            ],
            [
                'name' => 'Q6. In Kalakshitij music school (page 105), how many boys are learning tabla (78) and singing (532) altogether?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '78 + 532 = 610 boys.',
                'options' => [
                    ['610', true],
                    ['600', false],
                    ['510', false],
                    ['620', false],
                ],
            ],
            [
                'name' => 'Q7. In Kalakshitij music school, how many girls are learning tabla (95) and singing (346) altogether?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '95 + 346 = 441 girls.',
                'options' => [
                    ['441', true],
                    ['431', false],
                    ['451', false],
                    ['341', false],
                ],
            ],
            [
                'name' => 'Q8. Pusaw is a traditional Khasi snack made from a special variety of (page 103):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Pusaw is made from a special variety of red rice grown in the Khasi Hills.',
                'options' => [
                    ['Red rice', true],
                    ['Wheat', false],
                    ['Corn', false],
                    ['Barley', false],
                ],
            ],
            [
                'name' => 'Q9. What is 32 + 47 (page 105)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '32 + 47 = 79.',
                'options' => [
                    ['79', true],
                    ['69', false],
                    ['89', false],
                    ['75', false],
                ],
            ],
            [
                'name' => 'Q10. What is 83 − 29 (page 109)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '83 − 29 = 54.',
                'options' => [
                    ['54', true],
                    ['64', false],
                    ['56', false],
                    ['44', false],
                ],
            ],
            [
                'name' => 'Q11. On the Delhi–Aligarh train (page 110), what is the total distance travelled between Delhi and Aligarh?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The train travels a distance of 131 km.',
                'options' => [
                    ['131 km', true],
                    ['79 km', false],
                    ['158 km', false],
                    ['200 km', false],
                ],
            ],
            [
                'name' => 'Q12. How many passengers boarded the train altogether across New Delhi (894), Ghaziabad (158), and Dadri (67)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '894 + 158 + 67 = 1119 people.',
                'options' => [
                    ['1119', true],
                    ['1021', false],
                    ['1029', false],
                    ['1052', false],
                ],
            ],
            [
                'name' => 'Q13. What is 38 + 943 (page 111d)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '38 + 943 = 981.',
                'options' => [
                    ['981', true],
                    ['971', false],
                    ['991', false],
                    ['881', false],
                ],
            ],
            [
                'name' => 'Q14. What is 879 − 53 (page 111d)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '879 − 53 = 826.',
                'options' => [
                    ['826', true],
                    ['836', false],
                    ['816', false],
                    ['726', false],
                ],
            ],
            [
                'name' => 'Q15. In the Number Pair Hunt grid (page 112), which adjacent pair has the SMALLEST sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '68 and 54 (vertical pair in column 4) give 68 + 54 = 122.',
                'options' => [
                    ['68 and 54 (sum 122)', true],
                    ['35 and 100 (sum 135)', false],
                    ['35 and 111 (sum 146)', false],
                    ['54 and 63 (not adjacent)', false],
                ],
            ],
            [
                'name' => 'Q16. In the Missing Digits puzzle (page 113), 3[?]2 + [?]88 = 890. What are the two missing digits?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '302 + 588 = 890, so Tens digit = 0 and Hundreds digit = 5.',
                'options' => [
                    ['0 and 5 (302 + 588)', true],
                    ['1 and 5 (312 + 588)', false],
                    ['0 and 4 (302 + 488)', false],
                    ['2 and 5 (322 + 588)', false],
                ],
            ],
            [
                'name' => 'Q17. What is 23 + 489 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 + 489 = 512.',
                'options' => [
                    ['512', true],
                    ['502', false],
                    ['522', false],
                    ['492', false],
                ],
            ],
            [
                'name' => 'Q18. What is 674 − 76 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '674 − 76 = 598.',
                'options' => [
                    ['598', true],
                    ['608', false],
                    ['588', false],
                    ['592', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 639 − 531 = 108. Reason (R): Subtracting 1 from 9 gives 8 Ones, 3 from 3 gives 0 Tens, and 5 from 6 gives 1 Hundred.',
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
                'name' => 'Q20. Assertion (A): 900 − 328 = 672. Reason (R): Regrouping 9 Hundreds into 8 Hundreds, 9 Tens, and 10 Ones gives 8−3=5 Hundreds, 9−2=7 Tens, and 10−8=2 Ones, which is 572.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (the answer is 572, not 672), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Find the cost of: (a) 1 kg beans (₹95) + 1 kg papaya (₹65), (b) 2 kg potato (₹37/kg).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) ₹160, (b) ₹74.',
                'options' => [
                    ['(a) ₹160, (b) ₹74', true],
                    ['(a) ₹150, (b) ₹64', false],
                    ['(a) ₹160, (b) ₹84', false],
                    ['(a) ₹170, (b) ₹74', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 438 + 476, (b) 423 + 178.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 914, (b) 601.',
                'options' => [
                    ['(a) 914, (b) 601', true],
                    ['(a) 814, (b) 591', false],
                    ['(a) 914, (b) 611', false],
                    ['(a) 904, (b) 601', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 675 + 5, (b) 945 − 19 (page 111c).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 680, (b) 926.',
                'options' => [
                    ['(a) 680, (b) 926', true],
                    ['(a) 670, (b) 936', false],
                    ['(a) 680, (b) 924', false],
                    ['(a) 685, (b) 926', false],
                ],
            ],
            [
                'name' => 'Q24. Find the missing digits: (a) [?]6 + 1[?] = 50, (b) 65 − [??] = 25 (page 113).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 36 + 14 = 50; (b) 65 − 40 = 25.',
                'options' => [
                    ['(a) 36 + 14 = 50; (b) 65 − 40 = 25', true],
                    ['(a) 46 + 14 = 50; (b) 65 − 30 = 25', false],
                    ['(a) 36 + 24 = 50; (b) 65 − 45 = 25', false],
                    ['(a) 26 + 14 = 50; (b) 65 − 40 = 25', false],
                ],
            ],
            [
                'name' => 'Q25. Solve from page 114: (a) 409 + 387, (b) 600 − 384.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 796, (b) 216.',
                'options' => [
                    ['(a) 796, (b) 216', true],
                    ['(a) 786, (b) 226', false],
                    ['(a) 796, (b) 316', false],
                    ['(a) 806, (b) 216', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. On the Mawlynnong trip poster (page 95), find: (a) total fee for 4 children at ₹500 each, (b) total hours from 7 am to 4 pm, (c) total distance for a round trip (79 km each way).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4 × 500 = ₹2000; (b) 9 hours; (c) 79 + 79 = 158 km.',
                'options' => [
                    ['(a) ₹2000, (b) 9 hours, (c) 158 km', true],
                    ['(a) ₹1500, (b) 8 hours, (c) 148 km', false],
                    ['(a) ₹2000, (b) 10 hours, (c) 158 km', false],
                    ['(a) ₹2500, (b) 9 hours, (c) 168 km', false],
                ],
            ],
            [
                'name' => 'Q27. Solve from page 105 (Kalakshitij): (a) total tabla players (78 boys + 95 girls), (b) total singers (532 boys + 346 girls), (c) total students in the school.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 173 tabla players; (b) 878 singers; (c) 173 + 878 = 1051 students.',
                'options' => [
                    ['(a) 173 tabla players, (b) 878 singers, (c) 1051 students', true],
                    ['(a) 163 tabla players, (b) 868 singers, (c) 1031 students', false],
                    ['(a) 173 tabla players, (b) 888 singers, (c) 1061 students', false],
                    ['(a) 183 tabla players, (b) 878 singers, (c) 1051 students', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 452 + 89, (b) 641 − 273, (c) 962 − 268.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 541, (b) 368, (c) 694.',
                'options' => [
                    ['(a) 541, (b) 368, (c) 694', true],
                    ['(a) 531, (b) 378, (c) 704', false],
                    ['(a) 541, (b) 368, (c) 684', false],
                    ['(a) 551, (b) 358, (c) 694', false],
                ],
            ],
            [
                'name' => 'Q29. In the Wakanda library (page 109), find the total pages of: (a) Swami and Friends (179) + Adventures of Feluda (128), and (b) how many more pages Panchantantra Tales (236) has than Akbar Birbal (96).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 179 + 128 = 307 pages; (b) 236 − 96 = 140 pages.',
                'options' => [
                    ['(a) 307 pages, (b) 140 more pages', true],
                    ['(a) 297 pages, (b) 130 more pages', false],
                    ['(a) 307 pages, (b) 150 more pages', false],
                    ['(a) 317 pages, (b) 140 more pages', false],
                ],
            ],
            [
                'name' => 'Q30. Using the 1–6 triangle puzzle (page 100), show how to place 1, 2, 3, 4, 5, 6 so that each side sums to 10, and check all three sides.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Put 1, 3, 5 at the three corners and 6, 2, 4 in the middle circles: 1+6+3 = 10, 3+2+5 = 10, 5+4+1 = 10.',
                'options' => [
                    ['Corners 1, 3, 5 and mids 6, 2, 4: 1+6+3=10, 3+2+5=10, 5+4+1=10', true],
                    ['Corners 1, 2, 3 and mids 4, 5, 6', false],
                    ['Corners 4, 5, 6 and mids 1, 2, 3', false],
                    ['Corners 2, 4, 6 and mids 1, 3, 5', false],
                ],
            ],
            [
                'name' => 'Q31. Explain how to find 410 − 12 = 398 and 945 − 19 = 926 mentally using round numbers (page 111c).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For 410 − 12: first do 410 − 10 = 400, then subtract 2 more to get 398. For 945 − 19: subtract 20 (945 − 20 = 925) and add 1 back to get 926.',
                'options' => [
                    ['410 − 10 − 2 = 398; 945 − 20 + 1 = 926', true],
                    ['410 − 10 + 2 = 402; 945 − 20 − 1 = 924', false],
                    ['410 − 20 = 390; 945 − 10 = 935', false],
                    ['Mental strategies only work for 1-digit numbers', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve all 4 balances in "A Strange Puzzle!" (page 99): Krishna (₹50), Sudama (₹100), Mala (₹200), Neela (₹500) each buying 2 oranges at ₹21 each; and also find Lou & Daisy\'s cost and balance if they buy 3 kg bananas (₹55/kg) and pay with a ₹200 note (page 98).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Oranges cost ₹42 each: Krishna ₹8, Sudama ₹58, Mala ₹158, Neela ₹458. 3 kg bananas = ₹165; paying ₹200 gives balance 200 − 165 = ₹35.',
                'options' => [
                    ['Oranges: Krishna ₹8, Sudama ₹58, Mala ₹158, Neela ₹458; Bananas: cost ₹165, balance ₹35', true],
                    ['Oranges: ₹29, ₹79, ₹179, ₹479; Bananas: cost ₹155, balance ₹45', false],
                    ['Oranges: ₹8, ₹58, ₹158, ₹458; Bananas: cost ₹165, balance ₹45', false],
                    ['Oranges: ₹18, ₹68, ₹168, ₹468; Bananas: cost ₹175, balance ₹25', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all 6 column problems on page 111d: (1) 38+943, (2) 465+305, (3) 435+462, (4) 764−657, (5) 518−209, (6) 879−53.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 981, (2) 770, (3) 897, (4) 107, (5) 309, (6) 826.',
                'options' => [
                    ['981, 770, 897, 107, 309, 826', true],
                    ['971, 760, 887, 117, 319, 836', false],
                    ['981, 770, 897, 207, 299, 816', false],
                    ['991, 770, 897, 107, 309, 826', false],
                ],
            ],
            [
                'name' => 'Q34. Solve all 5 subtraction problems from page 109 (Q5): (a) 83 − 29, (b) 345 − 123, (c) 763 − 437, (d) 803 − 350, (e) 900 − 328.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 54, (b) 222, (c) 326, (d) 453, (e) 572.',
                'options' => [
                    ['54, 222, 326, 453, 572', true],
                    ['64, 222, 336, 553, 672', false],
                    ['54, 212, 326, 453, 582', false],
                    ['54, 222, 316, 443, 572', false],
                ],
            ],
            [
                'name' => 'Q35. Explain the Delhi–Aligarh train journey step-by-step (pages 110–111), finding: (a) passengers after Ghaziabad, (b) passengers leaving Dadri, (c) people alighting at Aligarh, (d) difference between Aligarh and New Delhi, and (e) total people who travelled altogether.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 894 + 158 − 23 = 1029; (b) 1029 + 67 − 75 = 1021; (c) 1021; (d) 1021 − 894 = 127 more at Aligarh; (e) 894 + 158 + 67 = 1119.',
                'options' => [
                    ['(a) 1029, (b) 1021, (c) 1021, (d) 127 more at Aligarh, (e) 1119', true],
                    ['(a) 1052, (b) 1044, (c) 1044, (d) 150 more, (e) 1119', false],
                    ['(a) 1029, (b) 1021, (c) 1021, (d) 127 more at New Delhi, (e) 1021', false],
                    ['(a) 929, (b) 921, (c) 921, (d) 27 more, (e) 1119', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Kalakshitij Music School): Boys: 78 tabla, 532 singers. Girls: 95 tabla, 346 singers. Then 15 more girls join tabla (page 105). Answer: (i) How many boys are in the school? (ii) How many girls are in the school BEFORE the 15 new girls join? (iii) How many girls play tabla AFTER the 15 new girls join?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 78 + 532 = 610 boys. (ii) 95 + 346 = 441 girls. (iii) 95 + 15 = 110 girls.',
                'options' => [
                    ['(i) 610 boys, (ii) 441 girls, (iii) 110 girls', true],
                    ['(i) 600 boys, (ii) 431 girls, (iii) 100 girls', false],
                    ['(i) 610 boys, (ii) 441 girls, (iii) 188 girls', false],
                    ['(i) 510 boys, (ii) 441 girls, (iii) 110 girls', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Field Trip Snacks): On the trip, 83 children bought Pusaw and 46 children bought fruit plates (page 106). Later, 438 children visited the Living Roots Bridge in two groups: 215 went first and the rest waited. Answer: (i) How many more children bought Pusaw than fruit plates? (ii) How many children waited for the bridge? (iii) How many total snacks (Pusaw + fruit plates) were bought?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 83 − 46 = 37. (ii) 438 − 215 = 223. (iii) 83 + 46 = 129.',
                'options' => [
                    ['(i) 37, (ii) 223, (iii) 129', true],
                    ['(i) 47, (ii) 233, (iii) 119', false],
                    ['(i) 37, (ii) 213, (iii) 139', false],
                    ['(i) 27, (ii) 223, (iii) 129', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Number Pair Hunt): In the 4×4 grid (page 112), students check adjacent pairs: (225, 190), (300, 111), (321, 48), and (68, 54). Answer: (i) Which pair has the largest sum? (ii) Which pair has the largest difference? (iii) What is the difference of (68, 54)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 225 and 190 (sum = 415). (ii) 321 and 48 (difference = 273). (iii) 68 − 54 = 14.',
                'options' => [
                    ['(i) 225 & 190, (ii) 321 & 48, (iii) 14', true],
                    ['(i) 300 & 111, (ii) 321 & 48, (iii) 24', false],
                    ['(i) 225 & 190, (ii) 300 & 111, (iii) 14', false],
                    ['(i) 321 & 48, (ii) 68 & 54, (iii) 12', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Cleanest Village, Board Set-4', $questions);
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
