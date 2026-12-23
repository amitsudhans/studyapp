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

class Class4MathsChapter9EqualGroupsBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 9: Equal Groups', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. A frog jumps 3 steps at a time starting from 0 (0, 3, 6, ...). Which of the following numbers will the frog NOT touch?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiples of 3 are 3, 6, 9, ..., 66, 69. 67 is not a multiple of 3.',
                'options' => [
                    ['67', true],
                    ['18', false],
                    ['36', false],
                    ['60', false],
                ],
            ],
            [
                'name' => 'Q2. A squirrel jumps 4 steps at a time starting from 0. How many jumps does it need to reach 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 ÷ 4 = 15 jumps.',
                'options' => [
                    ['15 jumps', true],
                    ['12 jumps', false],
                    ['20 jumps', false],
                    ['16 jumps', false],
                ],
            ],
            [
                'name' => 'Q3. A rabbit jumps 6 steps at a time starting from 0. What is the smallest 3-digit number on which the rabbit will land?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 × 6 = 96 and 17 × 6 = 102, so 102 is the smallest 3-digit multiple of 6.',
                'options' => [
                    ['102', true],
                    ['100', false],
                    ['106', false],
                    ['108', false],
                ],
            ],
            [
                'name' => 'Q4. To reach 48, how many times does the rabbit (6 steps per jump) jump, and how many times does the kangaroo (8 steps per jump) jump?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rabbit: 48 ÷ 6 = 8 jumps. Kangaroo: 48 ÷ 8 = 6 jumps.',
                'options' => [
                    ['Rabbit: 8, Kangaroo: 6', true],
                    ['Rabbit: 6, Kangaroo: 8', false],
                    ['Rabbit: 12, Kangaroo: 8', false],
                    ['Rabbit: 8, Kangaroo: 4', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these is a common multiple of both 3 and 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 is divisible by both 3 and 4 (3 × 4 = 12).',
                'options' => [
                    ['12', true],
                    ['16', false],
                    ['18', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q6. In the multiplication statement 12 × 3 = 36, what is 12 called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 131 labels 12 as "No. of groups (Multiplier)", 3 as "Group size (Multiplicand)", and 36 as "Product".',
                'options' => [
                    ['No. of groups (Multiplier)', true],
                    ['Group size (Multiplicand)', false],
                    ['Product', false],
                    ['Remainder', false],
                ],
            ],
            [
                'name' => 'Q7. Each hibiscus flower has 5 petals. Gulabo counted 80 petals in all. How many hibiscus flowers did she have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '80 ÷ 5 = 16 flowers.',
                'options' => [
                    ['16 flowers', true],
                    ['15 flowers', false],
                    ['18 flowers', false],
                    ['20 flowers', false],
                ],
            ],
            [
                'name' => 'Q8. Radha bakes 18 cupcakes in one tray. She receives a special order for 108 cupcakes. How many trays must she bake?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '108 ÷ 18 = 6 trays.',
                'options' => [
                    ['6 trays', true],
                    ['5 trays', false],
                    ['8 trays', false],
                    ['9 trays', false],
                ],
            ],
            [
                'name' => 'Q9. Magician Anvi doubles 23 flowers. How many flowers are there after her magic?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Double of 23 = 23 × 2 = 46 flowers.',
                'options' => [
                    ['46', true],
                    ['36', false],
                    ['43', false],
                    ['69', false],
                ],
            ],
            [
                'name' => 'Q10. What will be the ones digit when 28 is doubled?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '28 × 2 = 56, so the ones digit is 6.',
                'options' => [
                    ['6', true],
                    ['8', false],
                    ['4', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q11. In the 10 × 10 multiplication chart, which rows have ALL products as even numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rows 2, 4, 6, 8, and 10 have all even products.',
                'options' => [
                    ['Rows 2, 4, 6, 8, 10', true],
                    ['Rows 1, 3, 5, 7, 9', false],
                    ['Only Row 10', false],
                    ['Rows 1, 2, 3, 4, 5', false],
                ],
            ],
            [
                'name' => 'Q12. In row 8 of the multiplication chart, the ones digits repeat as 8, 6, 4, 2, 0. What is the ones digit of 12 × 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 8 = 96, so the ones digit is 6.',
                'options' => [
                    ['6', true],
                    ['8', false],
                    ['4', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q13. What is the value of 30 × 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 × 4 = 40 + 40 + 40 = 120.',
                'options' => [
                    ['120', true],
                    ['70', false],
                    ['100', false],
                    ['340', false],
                ],
            ],
            [
                'name' => 'Q14. 8 bamboo rods are needed to make 1 bullock cart. How many bamboo rods are needed for 23 carts?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 × 8 = (20 × 8) + (3 × 8) = 160 + 24 = 184 rods.',
                'options' => [
                    ['184 rods', true],
                    ['164 rods', false],
                    ['180 rods', false],
                    ['192 rods', false],
                ],
            ],
            [
                'name' => 'Q15. A factory has 58 wheels for 3-wheeled tempos. How many tempos can be made and how many wheels are left?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '58 ÷ 3 = 19 tempos with 1 wheel left (19 × 3 = 57).',
                'options' => [
                    ['19 tempos, 1 wheel left', true],
                    ['18 tempos, 4 wheels left', false],
                    ['20 tempos, 2 wheels left', false],
                    ['19 tempos, 0 wheels left', false],
                ],
            ],
            [
                'name' => 'Q16. 500 cars with 4 people in each car carry how many people in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 × 4 = 2000 people.',
                'options' => [
                    ['2000', true],
                    ['200', false],
                    ['900', false],
                    ['4000', false],
                ],
            ],
            [
                'name' => 'Q17. BP Girl\'s school has 465 students and gives 2 pencils to each student. How many pencils does the school need to buy?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '465 × 2 = 930 pencils.',
                'options' => [
                    ['930', true],
                    ['830', false],
                    ['920', false],
                    ['965', false],
                ],
            ],
            [
                'name' => 'Q18. 9 boats ferry 108 people equally across the Cauvery River. How many people sit in each boat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '108 ÷ 9 = 12 people per boat.',
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['14', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Doubling any whole number always gives an even number. Reason (R): When any whole number is multiplied by 2, its ones digit can only be 0, 2, 4, 6, or 8.',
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
                'name' => 'Q20. Assertion (A): Multiplying a whole number by 5 always gives 5 in the ones digit. Reason (R): 5 × 2 = 10, which has 0 in the ones digit.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (5 × 2 = 10 ends in 0, so it is only sometimes true), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Find a few common multiples of: (a) 3 and 4, and (b) 6 and 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Common multiples of 3 and 4: 12, 24, 36. (b) Common multiples of 6 and 8: 24, 48, 72.',
                'options' => [
                    ['(a) 12, 24, 36; (b) 24, 48, 72', true],
                    ['(a) 6, 12, 18; (b) 12, 24, 36', false],
                    ['(a) 8, 16, 24; (b) 16, 32, 48', false],
                    ['(a) 3, 4, 7; (b) 6, 8, 14', false],
                ],
            ],
            [
                'name' => 'Q22. Double the following numbers: (a) 14, (b) 26, (c) 39, and (d) 45.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 28, (b) 52, (c) 78, (d) 90.',
                'options' => [
                    ['(a) 28, (b) 52, (c) 78, (d) 90', true],
                    ['(a) 24, (b) 42, (c) 68, (d) 80', false],
                    ['(a) 28, (b) 52, (c) 76, (d) 95', false],
                    ['(a) 16, (b) 28, (c) 41, (d) 47', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 40 × 6 and (b) 60 × 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 40 × 6 = 240; (b) 60 × 8 = 480.',
                'options' => [
                    ['(a) 240, (b) 480', true],
                    ['(a) 24, (b) 48', false],
                    ['(a) 260, (b) 460', false],
                    ['(a) 140, (b) 680', false],
                ],
            ],
            [
                'name' => 'Q24. In a big aquarium, Jolly fish sees 72 legs of octopuses (8 legs each). How many octopuses are there?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '72 ÷ 8 = 9 octopuses.',
                'options' => [
                    ['9 octopuses', true],
                    ['8 octopuses', false],
                    ['12 octopuses', false],
                    ['6 octopuses', false],
                ],
            ],
            [
                'name' => 'Q25. Share ₹900 equally among 3 children. How much money will each child get?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '900 ÷ 3 = ₹300 each.',
                'options' => [
                    ['₹300', true],
                    ['₹30', false],
                    ['₹100', false],
                    ['₹450', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. The cat is on 6 and jumps 3 steps forward each time, while the rat is on 12 and jumps 2 steps forward each time. Will the cat catch the rat? If yes, at which number and after how many jumps?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cat: 6, 9, 12, 15, 18, 21, 24. Rat: 12, 14, 16, 18, 20, 22, 24. Yes, at 24 after 6 jumps.',
                'options' => [
                    ['Yes, at number 24 (after 6 jumps)', true],
                    ['Yes, at number 18 (after 4 jumps)', false],
                    ['Yes, at number 12 (after 2 jumps)', false],
                    ['No, the cat will never catch the rat', false],
                ],
            ],
            [
                'name' => 'Q27. Radha is packing cupcakes in boxes of 4. She has packed 18 boxes. Use the 10s splitting method to find the total number of cupcakes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '18 × 4 = (10 × 4) + (8 × 4) = 40 + 32 = 72 cupcakes.',
                'options' => [
                    ['10 × 4 = 40, 8 × 4 = 32; Total = 72 cupcakes', true],
                    ['10 × 4 = 40, 8 × 4 = 24; Total = 64 cupcakes', false],
                    ['10 × 8 = 80, 4 × 8 = 32; Total = 112 cupcakes', false],
                    ['10 × 4 = 40, 4 × 4 = 16; Total = 56 cupcakes', false],
                ],
            ],
            [
                'name' => 'Q28. A flock of 25 geese (2 legs each) and 12 sheep (4 legs each) have gathered around a pond. How many legs does Chippi the lizard see in total?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Geese legs = 25 × 2 = 50. Sheep legs = 12 × 4 = 48. Total = 50 + 48 = 98 legs.',
                'options' => [
                    ['98 legs', true],
                    ['74 legs', false],
                    ['88 legs', false],
                    ['100 legs', false],
                ],
            ],
            [
                'name' => 'Q29. A sports store packs 4 shuttlecocks in a box. They have 50 shuttlecocks. How many full boxes can they pack, and how many shuttlecocks are left?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '50 ÷ 4 = 12 boxes (48 shuttlecocks) with 2 shuttlecocks left.',
                'options' => [
                    ['12 boxes, 2 shuttlecocks left', true],
                    ['10 boxes, 10 shuttlecocks left', false],
                    ['13 boxes, 2 shuttlecocks left', false],
                    ['12 boxes, 0 left', false],
                ],
            ],
            [
                'name' => 'Q30. Find the products using patterns: (a) 1 × 3, 10 × 3, 100 × 3; (b) 3 × 5, 30 × 5, 300 × 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3, 30, 300; (b) 15, 150, 1500.',
                'options' => [
                    ['(a) 3, 30, 300; (b) 15, 150, 1500', true],
                    ['(a) 3, 30, 300; (b) 15, 105, 1005', false],
                    ['(a) 3, 13, 103; (b) 15, 35, 305', false],
                    ['(a) 30, 300, 3000; (b) 15, 150, 1500', false],
                ],
            ],
            [
                'name' => 'Q31. Solve the division patterns: (a) 60 tyres on 6-tyre trucks: how many trucks? (b) 600 legs of ants (6 legs each): how many ants? (c) 800 rubber bands packed 4 per packet: how many packets?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 60 ÷ 6 = 10 trucks; (b) 600 ÷ 6 = 100 ants; (c) 800 ÷ 4 = 200 packets.',
                'options' => [
                    ['(a) 10 trucks, (b) 100 ants, (c) 200 packets', true],
                    ['(a) 10 trucks, (b) 10 ants, (c) 20 packets', false],
                    ['(a) 6 trucks, (b) 100 ants, (c) 400 packets', false],
                    ['(a) 10 trucks, (b) 60 ants, (c) 200 packets', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Big electric autorickshaws carry 8 passengers each. Find how many people can travel in 125 such autos by splitting 125 into 100 + 20 + 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '100 × 8 = 800; 20 × 8 = 160; 5 × 8 = 40. Total = 800 + 160 + 40 = 1000 passengers.',
                'options' => [
                    ['800 + 160 + 40 = 1000 passengers', true],
                    ['800 + 160 + 32 = 992 passengers', false],
                    ['800 + 80 + 40 = 920 passengers', false],
                    ['100 + 160 + 40 = 300 passengers', false],
                ],
            ],
            [
                'name' => 'Q33. Kahlu and Rabia pack 6 kulhads in each box and have packed 174 boxes. Split 174 into 100 + 70 + 4 to find the total number of kulhads.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '100 × 6 = 600; 70 × 6 = 420; 4 × 6 = 24. Total = 600 + 420 + 24 = 1044 kulhads.',
                'options' => [
                    ['600 + 420 + 24 = 1044 kulhads', true],
                    ['600 + 360 + 24 = 984 kulhads', false],
                    ['600 + 420 + 16 = 1036 kulhads', false],
                    ['600 + 480 + 24 = 1104 kulhads', false],
                ],
            ],
            [
                'name' => 'Q34. Chippi the lizard sees 88 cow legs in a dairy farm (4 legs per cow). Use the partial quotient method (taking out groups of 10s) to find the number of cows.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10 cows = 40 legs (48 left); 10 more cows = 40 legs (8 left); 2 cows = 8 legs (0 left). Total = 10 + 10 + 2 = 22 cows.',
                'options' => [
                    ['10 + 10 + 2 = 22 cows', true],
                    ['10 + 5 + 2 = 17 cows', false],
                    ['10 + 10 + 4 = 24 cows', false],
                    ['20 + 1 = 21 cows', false],
                ],
            ],
            [
                'name' => 'Q35. Classify each statement (page 148) as Always True, Never True, or Sometimes True: (a) Multiplying by 10 gives 0 in the ones digit; (b) Multiplying a number by 2 gives an odd number; (c) Multiplying a number by 5 gives 5 in the ones digit; (d) The number immediately after an odd number is even; (e) Adding 0 to a number increases it by 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Always True; (b) Never True; (c) Sometimes True; (d) Always True; (e) Never True.',
                'options' => [
                    ['(a) Always, (b) Never, (c) Sometimes, (d) Always, (e) Never', true],
                    ['(a) Sometimes, (b) Never, (c) Always, (d) Always, (e) Never', false],
                    ['(a) Always, (b) Sometimes, (c) Always, (d) Always, (e) Sometimes', false],
                    ['(a) Always, (b) Never, (c) Never, (d) Sometimes, (e) Never', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Anu\'s Piggy Bank): Anu saves ₹45 every month in her piggy bank. Answer: (i) How much money will Anu save in 6 months? (ii) If she distributes the total money saved after 6 months equally among 6 friends, how much does each get? (iii) If she distributes it equally among 3 friends instead, how much will each get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 45 × 6 = ₹270. (ii) 270 ÷ 6 = ₹45 each. (iii) 270 ÷ 3 = ₹90 each.',
                'options' => [
                    ['(i) ₹270, (ii) ₹45, (iii) ₹90', true],
                    ['(i) ₹240, (ii) ₹40, (iii) ₹80', false],
                    ['(i) ₹270, (ii) ₹90, (iii) ₹45', false],
                    ['(i) ₹300, (ii) ₹50, (iii) ₹100', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Trip & Rafting): A school hires 7 buses to take 245 children equally to a transport museum. Later, VentureOut takes 259 people for Ganga river rafting with 7 people per raft. Answer: (i) How many children travel in each bus? (ii) How many rafts did VentureOut take? (iii) How many more people went rafting than children on the school trip?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 245 ÷ 7 = 35 children per bus. (ii) 259 ÷ 7 = 37 rafts. (iii) 259 − 245 = 14 more people.',
                'options' => [
                    ['(i) 35 children, (ii) 37 rafts, (iii) 14 more people', true],
                    ['(i) 34 children, (ii) 36 rafts, (iii) 14 more people', false],
                    ['(i) 35 children, (ii) 37 rafts, (iii) 24 more people', false],
                    ['(i) 45 children, (ii) 37 rafts, (iii) 14 more people', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Doubling Magic Table): Magician Anvi uses her doubling magic on flowers. Answer: (i) If there are 95 flowers before magic, how many are there after magic? (ii) If there are 199 flowers before magic, how many are there after magic? (iii) If there are 410 flowers AFTER magic, how many flowers were there BEFORE magic?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 95 × 2 = 190. (ii) 199 × 2 = 398. (iii) Half of 410 = 410 ÷ 2 = 205.',
                'options' => [
                    ['(i) 190, (ii) 398, (iii) 205', true],
                    ['(i) 180, (ii) 398, (iii) 205', false],
                    ['(i) 190, (ii) 388, (iii) 210', false],
                    ['(i) 190, (ii) 398, (iii) 820', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Equal Groups, Board Set-1', $questions);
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
