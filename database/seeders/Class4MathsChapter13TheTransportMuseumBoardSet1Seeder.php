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

class Class4MathsChapter13TheTransportMuseumBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 13: The Transport Museum', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. What is 10 × 10 (10 Tens) equal to (page 185)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 10 = 10 Tens = 1 Hundred = 100.',
                'options' => [
                    ['100 (1 Hundred)', true],
                    ['10', false],
                    ['1000', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q2. Using the splitting method (page 185), what is 5 × 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 15 = (5 × 10) + (5 × 5) = 50 + 25 = 75.',
                'options' => [
                    ['75', true],
                    ['65', false],
                    ['85', false],
                    ['55', false],
                ],
            ],
            [
                'name' => 'Q3. When you subtract the Times-5 table from the Times-15 table (15−5, 30−10, 45−15, ... on page 186), which times-table do you get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10, 20, 30, 40, ... is the Times-10 table.',
                'options' => [
                    ['Times-10 table', true],
                    ['Times-5 table', false],
                    ['Times-20 table', false],
                    ['Times-15 table', false],
                ],
            ],
            [
                'name' => 'Q4. What is 6 × 14 (calculated as double of 6 × 7 on page 188)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 7 = 42, and double of 42 is 42 + 42 = 84.',
                'options' => [
                    ['84', true],
                    ['42', false],
                    ['74', false],
                    ['94', false],
                ],
            ],
            [
                'name' => 'Q5. How many people can travel in 26 tempo travellers if each carries 10 people (page 189)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '26 × 10 = 26 Tens = 260 travellers.',
                'options' => [
                    ['260', true],
                    ['206', false],
                    ['2600', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q6. A small bus can seat 20 people. How many people can be seated in 12 buses?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 20 = 240 people.',
                'options' => [
                    ['240', true],
                    ['120', false],
                    ['220', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Q7. At the Transport Museum, a toy train has 15 coaches and each coach can seat 14 children. How many children can be seated in the toy train?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 14 = 100 + 40 + 50 + 20 = 210 children.',
                'options' => [
                    ['210', true],
                    ['190', false],
                    ['200', false],
                    ['224', false],
                ],
            ],
            [
                'name' => 'Q8. In 324 ÷ 14 (finding coaches for 324 children with 14 per coach on page 191), what is the remainder?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 23 = 322, so 324 − 322 = 2 (remainder is 2).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['0', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q9. What is 10 × 100 (10 Hundreds) equal to (page 192)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 100 = 1000.',
                'options' => [
                    ['1000', true],
                    ['100', false],
                    ['1100', false],
                    ['10,000', false],
                ],
            ],
            [
                'name' => 'Q10. Given 80 × 100 = 8000, what is 80 × 50 (page 193)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 is half of 100, so 80 × 50 is half of 8000 = 4000.',
                'options' => [
                    ['4000', true],
                    ['400', false],
                    ['2000', false],
                    ['8000', false],
                ],
            ],
            [
                'name' => 'Q11. What is 11 × 200 (page 194)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 × 200 = 22 Hundreds = 2200.',
                'options' => [
                    ['2200', true],
                    ['1100', false],
                    ['2000', false],
                    ['4400', false],
                ],
            ],
            [
                'name' => 'Q12. During the Vande Bharat Mission (page 195–196), 64 flights carried 152 people each. How many people travelled in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 × 152 = 9728 people.',
                'options' => [
                    ['9728', true],
                    ['9628', false],
                    ['9708', false],
                    ['8728', false],
                ],
            ],
            [
                'name' => 'Q13. In a Kerala snake-boat race (page 197), 960 participants volunteered and each boat is pedalled by 64 people. How many boats are needed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '960 ÷ 64 = 15 boats.',
                'options' => [
                    ['15 boats', true],
                    ['10 boats', false],
                    ['12 boats', false],
                    ['20 boats', false],
                ],
            ],
            [
                'name' => 'Q14. A farmer has 600 kg of rice and packs it in sacks of 100 kg each (page 197). How many sacks does he need?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '600 ÷ 100 = 6 sacks.',
                'options' => [
                    ['6 sacks', true],
                    ['60 sacks', false],
                    ['10 sacks', false],
                    ['100 sacks', false],
                ],
            ],
            [
                'name' => 'Q15. Manku the monkey sees 870 bananas in the market, with 10 bananas in each bunch. How many bunches are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '870 ÷ 10 = 87 bunches.',
                'options' => [
                    ['87', true],
                    ['870', false],
                    ['80', false],
                    ['78', false],
                ],
            ],
            [
                'name' => 'Q16. On the first journey of the Punjab Mail (page 198), 3 coaches carried 96 passengers equally. How many passengers travelled in each coach?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '96 ÷ 3 = 32 passengers per coach.',
                'options' => [
                    ['32', true],
                    ['30', false],
                    ['24', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q17. An amusement park ticket costs ₹750. Munna brings only ₹50 notes to pay the exact amount. How many ₹50 notes does he bring?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '750 ÷ 50 = 15 notes.',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['20', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q18. If 1 Auto carries 3 passengers, how many people can travel in 52 Autos (page 202)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '52 × 3 = 156 people.',
                'options' => [
                    ['156', true],
                    ['75', false],
                    ['400', false],
                    ['412', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 44 × 10 is equal to 22 × 20. Reason (R): Halving 44 to 22 and doubling 10 to 20 keeps the product unchanged (440).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Bujji, who brings only ₹200 notes to buy a ₹750 ticket, will receive no change. Reason (R): 750 is not exactly divisible by 200.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Bujji pays ₹800 using 4 notes of ₹200 and gets ₹50 change), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Fill in the blanks: (a) 5 × 10 = ____ Tens = ____; (b) 8 × 10 = ____ Tens = ____.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 5 Tens = 50; (b) 8 Tens = 80.',
                'options' => [
                    ['(a) 5 Tens = 50; (b) 8 Tens = 80', true],
                    ['(a) 50 Tens = 500; (b) 80 Tens = 800', false],
                    ['(a) 5 Tens = 15; (b) 8 Tens = 18', false],
                    ['(a) 10 Tens = 50; (b) 10 Tens = 80', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 24 × 40 and (b) 50 × 60.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 24 × 40 = 960; (b) 50 × 60 = 3000.',
                'options' => [
                    ['(a) 960, (b) 3000', true],
                    ['(a) 860, (b) 3000', false],
                    ['(a) 960, (b) 300', false],
                    ['(a) 96, (b) 3000', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 400 ÷ 10 and (b) 400 ÷ 100.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 40; (b) 4.',
                'options' => [
                    ['(a) 40, (b) 4', true],
                    ['(a) 4, (b) 40', false],
                    ['(a) 400, (b) 40', false],
                    ['(a) 20, (b) 4', false],
                ],
            ],
            [
                'name' => 'Q24. Rukhma Bi distributes ₹1000 equally among her 10 grandchildren on Eid. How much money does each grandchild get?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1000 ÷ 10 = ₹100 each.',
                'options' => [
                    ['₹100', true],
                    ['₹10', false],
                    ['₹1000', false],
                    ['₹50', false],
                ],
            ],
            [
                'name' => 'Q25. Observe the pattern on page 201 (12 × 13 = 156, 11 × 14 = 154, 11 × 12 = 132) and find 11 × 15 using the same pattern.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10s digit = 1, middle digit = 1 + 5 = 6, ones digit = 1 × 5 = 5, so 11 × 15 = 165.',
                'options' => [
                    ['165', true],
                    ['155', false],
                    ['175', false],
                    ['156', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 25 × 34, (b) 16 × 43, and (c) 68 × 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 850; (b) 688; (c) 816.',
                'options' => [
                    ['(a) 850, (b) 688, (c) 816', true],
                    ['(a) 840, (b) 688, (c) 816', false],
                    ['(a) 850, (b) 678, (c) 806', false],
                    ['(a) 750, (b) 688, (c) 826', false],
                ],
            ],
            [
                'name' => 'Q27. Divide and state the quotient and remainder: (a) 125 ÷ 15 and (b) 94 ÷ 11.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 125 ÷ 15 = 8 R 5; (b) 94 ÷ 11 = 8 R 6.',
                'options' => [
                    ['(a) Q = 8, R = 5; (b) Q = 8, R = 6', true],
                    ['(a) Q = 7, R = 20; (b) Q = 8, R = 6', false],
                    ['(a) Q = 8, R = 5; (b) Q = 9, R = 5', false],
                    ['(a) Q = 8, R = 0; (b) Q = 8, R = 4', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 18 × 100, (b) 15 × 200, and (c) 7 × 800.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1800; (b) 3000; (c) 5600.',
                'options' => [
                    ['(a) 1800, (b) 3000, (c) 5600', true],
                    ['(a) 180, (b) 300, (c) 560', false],
                    ['(a) 1800, (b) 2500, (c) 5600', false],
                    ['(a) 1800, (b) 3000, (c) 4900', false],
                ],
            ],
            [
                'name' => 'Q29. Punjab Mail runs between Mumbai and Ferozepur with 24 coaches, and each coach carries 72 passengers. How many people can travel on this train?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '24 × 72 = 1728 people.',
                'options' => [
                    ['1728 people', true],
                    ['1628 people', false],
                    ['1748 people', false],
                    ['1440 people', false],
                ],
            ],
            [
                'name' => 'Q30. Kedar\'s brick kiln makes 125 bricks in a day. (a) How many bricks can be made in a 30-day month? (b) If each brick is sold for ₹9, how much money do they earn in a month?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 125 × 30 = 3750 bricks; (b) 3750 × 9 = ₹33,750.',
                'options' => [
                    ['(a) 3750 bricks, (b) ₹33,750', true],
                    ['(a) 3750 bricks, (b) ₹33,250', false],
                    ['(a) 3650 bricks, (b) ₹32,850', false],
                    ['(a) 375 bricks, (b) ₹3375', false],
                ],
            ],
            [
                'name' => 'Q31. Eight people go on a trip to Chilika lake. A bus ticket from Puri to Satapada costs ₹60 per person, and a two-hour boat ride for 8 people costs ₹1200. How much money is spent on each person?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Boat ride per person = 1200 ÷ 8 = ₹150. Total per person = 60 + 150 = ₹210.',
                'options' => [
                    ['₹210', true],
                    ['₹150', false],
                    ['₹1260', false],
                    ['₹200', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Amala and her 35 classmates (36 children) along with 6 teachers go on a school trip to Goa in a double-decker bus (15 seats lower deck + 10 seats upper deck, 2 people per seat). Ticket prices: Adult ₹899, Children ₹359. Find: (a) total seats needed and whether there are enough seats, (b) total ticket cost for all children, and (c) total ticket cost for all teachers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Total people = 36 + 6 = 42; seats needed = 42 ÷ 2 = 21 seats; total bus seats = 15 + 10 = 25, so yes, enough seats. (b) 36 × 359 = ₹12,924. (c) 6 × 899 = ₹5394.',
                'options' => [
                    ['(a) 21 seats needed (Yes, 25 available); (b) ₹12,924; (c) ₹5394', true],
                    ['(a) 21 seats needed (No); (b) ₹12,565; (c) ₹5394', false],
                    ['(a) 25 seats needed (Yes); (b) ₹12,924; (c) ₹5400', false],
                    ['(a) 21 seats needed (Yes); (b) ₹11,924; (c) ₹4394', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 237 × 28, (b) 140 × 16, (c) 807 ÷ 24 (quotient and remainder), and (d) 996 ÷ 45 (quotient and remainder).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6636; (b) 2240; (c) 33 R 15; (d) 22 R 6.',
                'options' => [
                    ['(a) 6636, (b) 2240, (c) 33 R 15, (d) 22 R 6', true],
                    ['(a) 6636, (b) 2240, (c) 32 R 39, (d) 22 R 6', false],
                    ['(a) 6536, (b) 2240, (c) 33 R 15, (d) 21 R 51', false],
                    ['(a) 6636, (b) 2140, (c) 33 R 15, (d) 22 R 16', false],
                ],
            ],
            [
                'name' => 'Q34. Solve from page 200: (a) 35 × 76, (b) 498 × 9, (c) 459 ÷ 3, and (d) 774 ÷ 18.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2660; (b) 4482; (c) 153; (d) 43.',
                'options' => [
                    ['(a) 2660, (b) 4482, (c) 153, (d) 43', true],
                    ['(a) 2560, (b) 4482, (c) 153, (d) 43', false],
                    ['(a) 2660, (b) 4492, (c) 153, (d) 42', false],
                    ['(a) 2660, (b) 4482, (c) 143, (d) 44', false],
                ],
            ],
            [
                'name' => 'Q35. Five friends buy amusement park tickets costing ₹750 each (page 201): Bujji brings ₹200 notes, Munna brings ₹50 notes, Balu brings ₹20 notes, Chinnu brings ₹5 coins, and Sansu brings ₹2 coins. (a) How many notes/coins must Munna, Chinnu, and Sansu bring? (b) Which children will NOT receive any change from the cashier?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Munna: 750 ÷ 50 = 15 notes; Chinnu: 750 ÷ 5 = 150 coins; Sansu: 750 ÷ 2 = 375 coins. (b) Munna, Chinnu, and Sansu receive no change (Bujji pays ₹800 and Balu pays ₹760).',
                'options' => [
                    ['(a) Munna: 15, Chinnu: 150, Sansu: 375; (b) Munna, Chinnu, and Sansu', true],
                    ['(a) Munna: 15, Chinnu: 150, Sansu: 375; (b) All five children', false],
                    ['(a) Munna: 15, Chinnu: 125, Sansu: 350; (b) Bujji and Balu', false],
                    ['(a) Munna: 20, Chinnu: 150, Sansu: 375; (b) Munna and Chinnu only', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Vande Bharat & Snake Boats): In the Vande Bharat Mission, 64 flights carried 152 people each. In a Kerala Vallam kali race, 960 participants rowed in boats of 64 people each. Answer: (i) How many people travelled on the 64 flights? (ii) How many boats were needed for 960 participants? (iii) How many people can travel in 30 aeroplanes of 152 seats each?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 64 × 152 = 9728. (ii) 960 ÷ 64 = 15 boats. (iii) 30 × 152 = 4560 people.',
                'options' => [
                    ['(i) 9728, (ii) 15 boats, (iii) 4560', true],
                    ['(i) 9728, (ii) 12 boats, (iii) 4560', false],
                    ['(i) 9628, (ii) 15 boats, (iii) 4460', false],
                    ['(i) 9728, (ii) 15 boats, (iii) 3040', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Toy Train at Museum): A toy train has 15 coaches with 14 seats per coach. Later, 324 school children arrive to ride the train (page 190–191). Answer: (i) How many children fit in 15 coaches? (ii) When dividing 324 ÷ 14, how many full coaches of 14 are filled? (iii) How many children remain after filling 23 coaches?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 × 14 = 210 children. (ii) 23 full coaches (23 × 14 = 322). (iii) 2 children remain.',
                'options' => [
                    ['(i) 210 children, (ii) 23 coaches, (iii) 2 children', true],
                    ['(i) 210 children, (ii) 22 coaches, (iii) 16 children', false],
                    ['(i) 190 children, (ii) 23 coaches, (iii) 2 children', false],
                    ['(i) 210 children, (ii) 24 coaches, (iii) 0 children', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Mystery Matrix): Look at the two 2 × 2 Mystery Matrices on page 184: Left matrix has row products 56 and 54, column products 63 and 48. Right matrix has row products 42 and 50, column products 60 and 35. Answer: (i) What are the two numbers in the top row of the left matrix? (ii) What are the two numbers in the bottom row of the left matrix? (iii) What are the two numbers in the top row of the right matrix?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7 and 8 (7×8=56, 7×9=63, 8×6=48). (ii) 9 and 6 (9×6=54). (iii) 6 and 7 (6×7=42, 6×10=60, 7×5=35).',
                'options' => [
                    ['(i) 7 and 8, (ii) 9 and 6, (iii) 6 and 7', true],
                    ['(i) 8 and 7, (ii) 6 and 9, (iii) 7 and 6', false],
                    ['(i) 7 and 8, (ii) 9 and 6, (iii) 5 and 10', false],
                    ['(i) 6 and 9, (ii) 7 and 8, (iii) 6 and 7', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Transport Museum, Board Set-1', $questions);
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
