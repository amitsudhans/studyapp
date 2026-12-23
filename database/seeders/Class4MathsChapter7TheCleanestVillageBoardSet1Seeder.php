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

class Class4MathsChapter7TheCleanestVillageBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. On the school trip poster (page 95), what is the registration fee per child for the trip to Mawlynnong?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The poster states: "REGISTER NOW!! ₹500 per child".',
                'options' => [
                    ['₹500', true],
                    ['₹79', false],
                    ['₹414', false],
                    ['₹300', false],
                ],
            ],
            [
                'name' => 'Q2. Using Sapan Dada\'s price list (page 96), what is the cost of 2 kg of beans (₹95 per kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × ₹95 = ₹190.',
                'options' => [
                    ['₹190', true],
                    ['₹180', false],
                    ['₹195', false],
                    ['₹97', false],
                ],
            ],
            [
                'name' => 'Q3. What is the cost of 1 kg of custard apple (₹45) and 1 kg of sapota (₹70)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 + 70 = ₹115.',
                'options' => [
                    ['₹115', true],
                    ['₹105', false],
                    ['₹125', false],
                    ['₹25', false],
                ],
            ],
            [
                'name' => 'Q4. At Udaya Didi\'s store (page 98), if the cost is ₹185 and the customer pays ₹200, what is the balance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 − 185 = ₹15.',
                'options' => [
                    ['₹15', true],
                    ['₹25', false],
                    ['₹35', false],
                    ['₹5', false],
                ],
            ],
            [
                'name' => 'Q5. If the cost is ₹435 and the customer pays ₹500, what is the balance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 435 = ₹65.',
                'options' => [
                    ['₹65', true],
                    ['₹75', false],
                    ['₹55', false],
                    ['₹165', false],
                ],
            ],
            [
                'name' => 'Q6. Lou and Daisy buy 3 kg of bananas at ₹55 per kg (page 98). What is the total cost?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × ₹55 = ₹165.',
                'options' => [
                    ['₹165', true],
                    ['₹155', false],
                    ['₹110', false],
                    ['₹175', false],
                ],
            ],
            [
                'name' => 'Q7. In "A Strange Puzzle!" (page 99), each of the four kids buys 2 oranges at ₹21 each. Krishna pays a ₹50 note. What balance does Krishna get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Cost = 2 × 21 = ₹42. Balance = 50 − 42 = ₹8.',
                'options' => [
                    ['₹8', true],
                    ['₹29', false],
                    ['₹18', false],
                    ['₹12', false],
                ],
            ],
            [
                'name' => 'Q8. On the school trip (page 101), 24 teachers from Daisy\'s school and 28 teachers from the neighbourhood school go together. How many teachers go in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 + 28 = 52 teachers.',
                'options' => [
                    ['52', true],
                    ['42', false],
                    ['62', false],
                    ['54', false],
                ],
            ],
            [
                'name' => 'Q9. 438 children from one school and 476 children from the neighbourhood school go to Mawlynnong (page 102). How many children go in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '438 + 476 = 914 children.',
                'options' => [
                    ['914', true],
                    ['814', false],
                    ['904', false],
                    ['924', false],
                ],
            ],
            [
                'name' => 'Q10. Daisy and Lou spend ₹38 and ₹16 on pusaw (page 103). How much did they spend in all?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '38 + 16 = ₹54.',
                'options' => [
                    ['₹54', true],
                    ['₹44', false],
                    ['₹52', false],
                    ['₹64', false],
                ],
            ],
            [
                'name' => 'Q11. Daisy and Lou had ₹185 in their piggy bank and their mother gave ₹125 more (page 104). How much money did they take for the trip?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '185 + 125 = ₹310.',
                'options' => [
                    ['₹310', true],
                    ['₹300', false],
                    ['₹210', false],
                    ['₹320', false],
                ],
            ],
            [
                'name' => 'Q12. Preeti\'s school has 423 children, which is 178 children less than her cousin\'s school (page 105). How many children study in Preeti\'s cousin\'s school?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '423 + 178 = 601 children.',
                'options' => [
                    ['601', true],
                    ['245', false],
                    ['591', false],
                    ['611', false],
                ],
            ],
            [
                'name' => 'Q13. 83 children bought Pusaw and 46 children bought fruit plates (page 106). How many more children bought Pusaw?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '83 − 46 = 37 children.',
                'options' => [
                    ['37', true],
                    ['47', false],
                    ['33', false],
                    ['129', false],
                ],
            ],
            [
                'name' => 'Q14. Out of 438 children, 215 go to see the Living Roots Bridge first (page 106). How many children are waiting?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '438 − 215 = 223 children.',
                'options' => [
                    ['223', true],
                    ['233', false],
                    ['213', false],
                    ['653', false],
                ],
            ],
            [
                'name' => 'Q15. Lou and Daisy brought ₹310 and are left with ₹179 (page 107). How much money have they spent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '310 − 179 = ₹131.',
                'options' => [
                    ['₹131', true],
                    ['₹141', false],
                    ['₹231', false],
                    ['₹121', false],
                ],
            ],
            [
                'name' => 'Q16. Ranganna made 639 dolls for Gombe Habba and sold 531 dolls (page 108). How many dolls are left with him?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '639 − 531 = 108 dolls.',
                'options' => [
                    ['108', true],
                    ['118', false],
                    ['102', false],
                    ['208', false],
                ],
            ],
            [
                'name' => 'Q17. Using the quick strategy on page 111, what is 410 − 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '410 − 10 = 400, and 2 less than 400 is 398.',
                'options' => [
                    ['398', true],
                    ['402', false],
                    ['388', false],
                    ['392', false],
                ],
            ],
            [
                'name' => 'Q18. In the Number Pair Hunt 4×4 grid (page 112), which adjacent pair has the GREATEST difference?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '48 and 321 are vertically adjacent, and 321 − 48 = 273 (the greatest difference).',
                'options' => [
                    ['321 and 48 (difference 273)', true],
                    ['300 and 48 (difference 252)', false],
                    ['225 and 190 (difference 35)', false],
                    ['68 and 54 (difference 14)', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 2 kg of onion and 2 kg of potato cost ₹138, which is double the cost of 1 kg of onion and 1 kg of potato (₹69). Reason (R): Doubling the quantity of each item doubles the total cost.',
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
                'name' => 'Q20. Assertion (A): In the triangle puzzle using numbers 1 to 6 without repetition, you can make a side sum of 13 on all three sides. Reason (R): The largest possible equal sum on each side using 1–6 is 12.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (side sum 13 is impossible), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Find the cost of: (a) 1 kg onion (₹32) + 1 kg potato (₹37), and (b) 1 kg radish (₹23) + 1 kg yam (₹45).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 32 + 37 = ₹69; (b) 23 + 45 = ₹68.',
                'options' => [
                    ['(a) ₹69, (b) ₹68', true],
                    ['(a) ₹59, (b) ₹78', false],
                    ['(a) ₹69, (b) ₹58', false],
                    ['(a) ₹79, (b) ₹68', false],
                ],
            ],
            [
                'name' => 'Q22. At Udaya Didi\'s store (page 98), find the missing numbers: (a) Paid ₹200, Balance ₹0 → Cost = ___; (b) Cost ₹580, Balance ₹120 → Paid = ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Cost = ₹200; (b) Paid = 580 + 120 = ₹700.',
                'options' => [
                    ['(a) ₹200, (b) ₹700', true],
                    ['(a) ₹0, (b) ₹460', false],
                    ['(a) ₹200, (b) ₹600', false],
                    ['(a) ₹100, (b) ₹700', false],
                ],
            ],
            [
                'name' => 'Q23. Ram Chacha got 264 mangoes last year and 527 mangoes this year (page 108). How many more mangoes did he get this year?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '527 − 264 = 263 mangoes.',
                'options' => [
                    ['263', true],
                    ['253', false],
                    ['363', false],
                    ['791', false],
                ],
            ],
            [
                'name' => 'Q24. Use quick strategies (page 111c) to solve: (a) 811 + 99, (b) 945 − 19.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 811 + 100 − 1 = 910; (b) 945 − 20 + 1 = 926.',
                'options' => [
                    ['(a) 910, (b) 926', true],
                    ['(a) 900, (b) 924', false],
                    ['(a) 910, (b) 936', false],
                    ['(a) 911, (b) 926', false],
                ],
            ],
            [
                'name' => 'Q25. Add: (a) 452 + 89, and subtract: (b) 641 − 273 (page 111).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 541, (b) 368.',
                'options' => [
                    ['(a) 541, (b) 368', true],
                    ['(a) 531, (b) 378', false],
                    ['(a) 541, (b) 468', false],
                    ['(a) 441, (b) 368', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. In "A Strange Puzzle!" (page 99), each of the 4 kids buys 2 oranges at ₹21 each (cost ₹42). Find the balance received by: (a) Sudama (paid ₹100), (b) Mala (paid ₹200), (c) Neela (paid ₹500).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 100 − 42 = ₹58; (b) 200 − 42 = ₹158; (c) 500 − 42 = ₹458.',
                'options' => [
                    ['(a) ₹58, (b) ₹158, (c) ₹458', true],
                    ['(a) ₹79, (b) ₹179, (c) ₹479', false],
                    ['(a) ₹68, (b) ₹168, (c) ₹468', false],
                    ['(a) ₹58, (b) ₹148, (c) ₹448', false],
                ],
            ],
            [
                'name' => 'Q27. Complete the Kalakshitij music school table (page 105): Boys (78 tabla, 532 singers), Girls (95 tabla, 346 singers). Find: (a) total boys, (b) total girls, (c) total tabla players after 15 more girls join tabla.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 78 + 532 = 610 boys; (b) 95 + 346 = 441 girls; (c) 78 + 95 + 15 = 188 tabla players (and 95 + 15 = 110 girls play tabla).',
                'options' => [
                    ['(a) 610 boys, (b) 441 girls, (c) 188 tabla players (110 girls)', true],
                    ['(a) 600 boys, (b) 431 girls, (c) 173 tabla players', false],
                    ['(a) 610 boys, (b) 441 girls, (c) 173 tabla players', false],
                    ['(a) 620 boys, (b) 451 girls, (c) 198 tabla players', false],
                ],
            ],
            [
                'name' => 'Q28. Solve from page 109 (Wakanda Library): Rami read Panchatantra Tales (236 pages) and Kesu read Akbar Birbal (96), Karadi Tales (30), and Blue Umbrella (90). Who read more and by how many pages? Also find how many pages Sumi has left in Adventures of Feluda (128 pages) after reading 23 pages.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Kesu read 96 + 30 + 90 = 216 pages. Rami read more by 236 − 216 = 20 pages. Sumi has 128 − 23 = 105 pages left.',
                'options' => [
                    ['Rami read 20 more pages than Kesu; Sumi has 105 pages left', true],
                    ['Kesu read 20 more pages than Rami; Sumi has 105 pages left', false],
                    ['Rami read 30 more pages; Sumi has 115 pages left', false],
                    ['Both read equal pages; Sumi has 95 pages left', false],
                ],
            ],
            [
                'name' => 'Q29. Solve by column addition/subtraction (page 111d): (a) 38 + 943, (b) 465 + 305, (c) 764 − 657.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 981, (b) 770, (c) 107.',
                'options' => [
                    ['(a) 981, (b) 770, (c) 107', true],
                    ['(a) 971, (b) 760, (c) 117', false],
                    ['(a) 981, (b) 770, (c) 207', false],
                    ['(a) 991, (b) 780, (c) 107', false],
                ],
            ],
            [
                'name' => 'Q30. Fill in the missing digits (page 113): (a) [?]6 + 1[?] = 50, (b) 3[?]2 + [?]88 = 890, (c) 65 − [??] = 25.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 36 + 14 = 50; (b) 302 + 588 = 890; (c) 65 − 40 = 25.',
                'options' => [
                    ['(a) 36 + 14 = 50; (b) 302 + 588 = 890; (c) 65 − 40 = 25', true],
                    ['(a) 46 + 14 = 50; (b) 312 + 588 = 890; (c) 65 − 30 = 25', false],
                    ['(a) 36 + 24 = 50; (b) 302 + 488 = 890; (c) 65 − 45 = 25', false],
                    ['(a) 26 + 14 = 50; (b) 302 + 688 = 890; (c) 65 − 50 = 25', false],
                ],
            ],
            [
                'name' => 'Q31. Solve from page 114: (a) 23 + 489, (b) 409 + 387, (c) 900 − 328.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 512, (b) 796, (c) 572.',
                'options' => [
                    ['(a) 512, (b) 796, (c) 572', true],
                    ['(a) 502, (b) 786, (c) 582', false],
                    ['(a) 512, (b) 796, (c) 672', false],
                    ['(a) 522, (b) 796, (c) 572', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve the Delhi–Aligarh daily train problem (pages 110–111): New Delhi (894 boarded), Ghaziabad Jn (158 boarded, 23 alighted), Dadri (67 boarded, 75 alighted), Aligarh Jn (all remaining alight). Find: (a) passengers leaving Dadri, (b) people alighting at Aligarh, (c) whether New Delhi or Aligarh had more people and by how many, (d) total people who travelled altogether.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'After Ghaziabad: 894 + 158 − 23 = 1029. (a) Leaving Dadri: 1029 + 67 − 75 = 1021. (b) Alighted at Aligarh: 1021. (c) Aligarh had more than New Delhi by 1021 − 894 = 127. (d) Total people who travelled = 894 + 158 + 67 = 1119.',
                'options' => [
                    ['(a) 1021, (b) 1021, (c) Aligarh by 127 more, (d) 1119', true],
                    ['(a) 1029, (b) 1029, (c) New Delhi by 127, (d) 1119', false],
                    ['(a) 1021, (b) 946, (c) Aligarh by 52, (d) 1052', false],
                    ['(a) 1011, (b) 1011, (c) Aligarh by 117, (d) 1109', false],
                ],
            ],
            [
                'name' => 'Q33. Solve the Triangle Number Puzzles using digits 1–6 without repetition (page 100): (a) Side sum = 9 (with 5 on right-mid and 6 on bottom-mid); (b) Side sum = 10; (c) Side sum = 12.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Sum 9: corners 3, 2, 1 (top=3, BL=2, BR=1) with mids 4, 5, 6 (3+4+2=9, 3+5+1=9, 2+6+1=9). (b) Sum 10: corners 1, 3, 5 with mids 6, 4, 2 (1+6+3=10, 3+2+5=10, 5+4+1=10). (c) Sum 12: corners 4, 5, 6 with mids 3, 1, 2 (4+3+5=12, 5+1+6=12, 6+2+4=12).',
                'options' => [
                    ['Sum 9: corners 3,2,1 (mids 4,5,6); Sum 10: corners 1,3,5 (mids 6,2,4); Sum 12: corners 4,5,6 (mids 3,1,2)', true],
                    ['Sum 9: corners 4,5,6; Sum 10: corners 1,2,3; Sum 12: corners 1,3,5', false],
                    ['Sum 12 is impossible using 1–6', false],
                    ['Sum 13 is also possible using 1–6', false],
                ],
            ],
            [
                'name' => 'Q34. Solve all 4 Number Pair Hunt questions on the 4×4 grid (pages 112–113): (1) Pair with greatest sum, (2) Pair with smallest sum, (3) Pair with greatest difference, (4) Pair with smallest difference.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Greatest sum: 225 and 190 (sum = 415). (2) Smallest sum: 68 and 54 (sum = 122). (3) Greatest difference: 321 and 48 (difference = 273). (4) Smallest difference: 68 and 54 (difference = 14).',
                'options' => [
                    ['(1) 225 & 190 (415); (2) 68 & 54 (122); (3) 321 & 48 (273); (4) 68 & 54 (14)', true],
                    ['(1) 300 & 111 (411); (2) 35 & 100 (135); (3) 300 & 48 (252); (4) 190 & 167 (23)', false],
                    ['(1) 321 & 48 (369); (2) 54 & 63 (117); (3) 321 & 63 (258); (4) 143 & 185 (42)', false],
                    ['(1) 225 & 190; (2) 35 & 111; (3) 300 & 54; (4) 143 & 179', false],
                ],
            ],
            [
                'name' => 'Q35. Calculate all 6 shopping items from page 97 and explain the pattern between the onion-and-potato costs: (a) 2 kg beans, (b) 1 kg custard apple + 1 kg sapota, (c) 1 kg onion + 1 kg potato, (d) 1 kg radish + 1 kg yam, (e) 2 kg radish + 2 kg papaya, (f) 2 kg onion + 2 kg potato.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) ₹190, (b) ₹115, (c) ₹69, (d) ₹68, (e) ₹176, (f) ₹138. Notice that ₹138 is exactly double of ₹69 because 2 kg is double of 1 kg.',
                'options' => [
                    ['(a) ₹190, (b) ₹115, (c) ₹69, (d) ₹68, (e) ₹176, (f) ₹138; (f) is double of (c)', true],
                    ['(a) ₹180, (b) ₹115, (c) ₹69, (d) ₹68, (e) ₹166, (f) ₹128', false],
                    ['(a) ₹190, (b) ₹105, (c) ₹59, (d) ₹78, (e) ₹176, (f) ₹138', false],
                    ['(f) is half of (c)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Mawlynnong School Trip): On December 30, 2025, 438 children and 24 teachers from Daisy\'s school join 476 children and 28 teachers from a neighbourhood school. The bus departs at 7 am and returns at 4 pm (fee ₹500/child). Answer: (i) How many hours long is the trip from 7 am to 4 pm? (ii) Total teachers on the trip? (iii) Total children on the trip?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 9 hours (7 am to 12 noon = 5 h + 4 h = 9 h). (ii) 24 + 28 = 52 teachers. (iii) 438 + 476 = 914 children.',
                'options' => [
                    ['(i) 9 hours, (ii) 52 teachers, (iii) 914 children', true],
                    ['(i) 8 hours, (ii) 50 teachers, (iii) 814 children', false],
                    ['(i) 9 hours, (ii) 54 teachers, (iii) 904 children', false],
                    ['(i) 10 hours, (ii) 52 teachers, (iii) 914 children', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Wakanda Village Library): Jaggu wants to read all 6 books in the library: Swami and Friends (179), Panchatantra Tales (236), Karadi Tales (30), Akbar Birbal (96), Blue Umbrella (90), Adventures of Feluda (128). He has finished Swami and Friends, Akbar Birbal, and 50 pages of Feluda. Answer: (i) What is the total number of pages in all 6 books? (ii) How many pages has Jaggu read so far? (iii) How many more pages must he read to finish all 6 books?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 179 + 236 + 30 + 96 + 90 + 128 = 759 pages. (ii) 179 + 96 + 50 = 325 pages. (iii) 759 − 325 = 434 pages.',
                'options' => [
                    ['(i) 759 pages, (ii) 325 pages, (iii) 434 pages', true],
                    ['(i) 749 pages, (ii) 315 pages, (iii) 434 pages', false],
                    ['(i) 759 pages, (ii) 335 pages, (iii) 424 pages', false],
                    ['(i) 659 pages, (ii) 325 pages, (iii) 334 pages', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Snack & Shopping): On the trip, Daisy and Lou brought ₹310 (₹185 from piggy bank + ₹125 from mother). They bought pusaw for ₹38 and ₹16, and spent more on food and gifts until ₹179 was left. Answer: (i) How much did they spend on pusaw? (ii) How much total money did they spend altogether? (iii) How much did they spend on food and gifts other than pusaw?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 38 + 16 = ₹54. (ii) 310 − 179 = ₹131. (iii) 131 − 54 = ₹77.',
                'options' => [
                    ['(i) ₹54, (ii) ₹131, (iii) ₹77', true],
                    ['(i) ₹44, (ii) ₹131, (iii) ₹87', false],
                    ['(i) ₹54, (ii) ₹141, (iii) ₹87', false],
                    ['(i) ₹54, (ii) ₹131, (iii) ₹67', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Cleanest Village, Board Set-1', $questions);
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
