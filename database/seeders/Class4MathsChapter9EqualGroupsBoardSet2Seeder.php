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

class Class4MathsChapter9EqualGroupsBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. A kangaroo jumps 8 steps at a time starting from 0. Which of these numbers will it touch?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiples of 8 are 0, 8, 16, 24, 32, 40, 48, ... So it touches 32.',
                'options' => [
                    ['32', true],
                    ['28', false],
                    ['36', false],
                    ['42', false],
                ],
            ],
            [
                'name' => 'Q2. To reach 60, how many times does the frog (3 steps) jump and how many times does the rabbit (6 steps) jump?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Frog: 60 ÷ 3 = 20 jumps. Rabbit: 60 ÷ 6 = 10 jumps.',
                'options' => [
                    ['Frog: 20, Rabbit: 10', true],
                    ['Frog: 10, Rabbit: 20', false],
                    ['Frog: 15, Rabbit: 10', false],
                    ['Frog: 20, Rabbit: 12', false],
                ],
            ],
            [
                'name' => 'Q3. How many times must the rabbit (6 steps per jump) jump to reach 102?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '102 ÷ 6 = 17 jumps.',
                'options' => [
                    ['17 jumps', true],
                    ['16 jumps', false],
                    ['18 jumps', false],
                    ['15 jumps', false],
                ],
            ],
            [
                'name' => 'Q4. Which of the following is a common multiple of 6 and 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 = 6 × 4 and 24 = 8 × 3, so 24 is a common multiple of 6 and 8.',
                'options' => [
                    ['24', true],
                    ['18', false],
                    ['32', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q5. Gulabo\'s lily flowers each have 3 petals. How many petals are there in 12 flowers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 3 = 36 petals.',
                'options' => [
                    ['36 petals', true],
                    ['15 petals', false],
                    ['30 petals', false],
                    ['42 petals', false],
                ],
            ],
            [
                'name' => 'Q6. In "Dailyfresh" supermarket (page 132), strawberry boxes are arranged in 12 columns with 5 boxes in each column. How many boxes are there in all?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 5 = 60 boxes.',
                'options' => [
                    ['60 boxes', true],
                    ['50 boxes', false],
                    ['55 boxes', false],
                    ['72 boxes', false],
                ],
            ],
            [
                'name' => 'Q7. Radha can bake 18 cupcakes in one tray and puts 2 trays in her oven at a time. How many cupcakes can she make in one attempt?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 18 = 36 cupcakes.',
                'options' => [
                    ['36 cupcakes', true],
                    ['18 cupcakes', false],
                    ['20 cupcakes', false],
                    ['54 cupcakes', false],
                ],
            ],
            [
                'name' => 'Q8. Radha has a square baking tray for 36 mini cupcakes arranged in 6 columns. How many cupcakes are in each column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 ÷ 6 = 6 cupcakes in each column.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q9. What is double of 39?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '39 × 2 = 78.',
                'options' => [
                    ['78', true],
                    ['68', false],
                    ['79', false],
                    ['88', false],
                ],
            ],
            [
                'name' => 'Q10. Which digit CANNOT appear in the ones place after doubling any whole number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Doubling always produces an even number (ones digit 0, 2, 4, 6, or 8), never 3, 5, 7, or 9.',
                'options' => [
                    ['7', true],
                    ['0', false],
                    ['4', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q11. In the 10 × 10 multiplication chart, are there more even numbers or odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 75 even numbers and 25 odd numbers, so there are more even numbers.',
                'options' => [
                    ['More even numbers', true],
                    ['More odd numbers', false],
                    ['Equal numbers of both', false],
                    ['Only even numbers exist', false],
                ],
            ],
            [
                'name' => 'Q12. In which row of the 10 × 10 chart do ALL digits from 0 to 9 appear as the ones digit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rows 1, 3, 7, and 9 contain all digits 0 to 9 in the ones place.',
                'options' => [
                    ['Row 3 (and 1, 7, 9)', true],
                    ['Row 2', false],
                    ['Row 5', false],
                    ['Row 8', false],
                ],
            ],
            [
                'name' => 'Q13. What is 40 × 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 8 = 32, so 40 × 8 = 320.',
                'options' => [
                    ['320', true],
                    ['32', false],
                    ['240', false],
                    ['480', false],
                ],
            ],
            [
                'name' => 'Q14. What is 34 × 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '34 × 3 = (30 × 3) + (4 × 3) = 90 + 12 = 102.',
                'options' => [
                    ['102', true],
                    ['92', false],
                    ['112', false],
                    ['96', false],
                ],
            ],
            [
                'name' => 'Q15. Rakul Chachi plants 75 rose saplings with 5 saplings in each row. How many rows has she planted?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '75 ÷ 5 = 15 rows.',
                'options' => [
                    ['15 rows', true],
                    ['12 rows', false],
                    ['14 rows', false],
                    ['25 rows', false],
                ],
            ],
            [
                'name' => 'Q16. 200 bikes with 2 people on each bike carry how many people?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 × 2 = 400 people.',
                'options' => [
                    ['400', true],
                    ['200', false],
                    ['202', false],
                    ['4000', false],
                ],
            ],
            [
                'name' => 'Q17. 234 children contribute ₹5 each for a school mela. How much money do they collect?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '234 × 5 = ₹1170.',
                'options' => [
                    ['₹1170', true],
                    ['₹1070', false],
                    ['₹1150', false],
                    ['₹1270', false],
                ],
            ],
            [
                'name' => 'Q18. The Darjeeling Himalayan Railway ("Toy Train") runs 88 km daily. How much distance does it travel in a week (7 days)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '88 × 7 = 616 km.',
                'options' => [
                    ['616 km', true],
                    ['560 km', false],
                    ['606 km', false],
                    ['716 km', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the 10 × 10 multiplication chart, the numbers in row 7 are the same as the numbers in column 7. Reason (R): Multiplying two numbers in either order gives the same product (7 × n = n × 7).',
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
                'name' => 'Q20. Assertion (A): Adding 0 to a number increases the number by 1. Reason (R): Adding 0 to any number keeps the number unchanged.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (adding 0 does not increase by 1), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In the multiplication statement 12 × 3 = 36, identify: (a) the Multiplier (No. of groups), (b) the Multiplicand (Group size), and (c) the Product.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Multiplier = 12, (b) Multiplicand = 3, (c) Product = 36.',
                'options' => [
                    ['Multiplier: 12, Multiplicand: 3, Product: 36', true],
                    ['Multiplier: 3, Multiplicand: 12, Product: 36', false],
                    ['Multiplier: 36, Multiplicand: 12, Product: 3', false],
                    ['Multiplier: 12, Multiplicand: 36, Product: 3', false],
                ],
            ],
            [
                'name' => 'Q22. Guess the ones digit of the following numbers when doubled: (a) 56, (b) 45, and (c) 17.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '56 × 2 = 112 (ones digit 2); 45 × 2 = 90 (ones digit 0); 17 × 2 = 34 (ones digit 4).',
                'options' => [
                    ['(a) 2, (b) 0, (c) 4', true],
                    ['(a) 6, (b) 5, (c) 7', false],
                    ['(a) 2, (b) 5, (c) 4', false],
                    ['(a) 4, (b) 0, (c) 2', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 15 × 8 and (b) 14 × 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 15 × 8 = 120; (b) 14 × 9 = 126.',
                'options' => [
                    ['(a) 120, (b) 126', true],
                    ['(a) 110, (b) 126', false],
                    ['(a) 120, (b) 136', false],
                    ['(a) 100, (b) 116', false],
                ],
            ],
            [
                'name' => 'Q24. Divide: (a) 70 ÷ 5 and (b) 84 ÷ 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 70 ÷ 5 = 14; (b) 84 ÷ 7 = 12.',
                'options' => [
                    ['(a) 14, (b) 12', true],
                    ['(a) 15, (b) 12', false],
                    ['(a) 14, (b) 14', false],
                    ['(a) 12, (b) 14', false],
                ],
            ],
            [
                'name' => 'Q25. Chippi sees 80 wheels in a car parking space (4 wheels per car). How many cars are parked there?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '80 ÷ 4 = 20 cars.',
                'options' => [
                    ['20 cars', true],
                    ['10 cars', false],
                    ['40 cars', false],
                    ['16 cars', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Raju drives an auto and makes 8 trips in a day. (a) How many trips does he make in 7 days? (b) How many trips does he make in 4 weeks (28 days)? (c) Can we calculate how much money he makes in a day from this information?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8 × 7 = 56 trips; (b) 8 × 28 = 224 trips; (c) No, because the fare per trip is not given.',
                'options' => [
                    ['(a) 56 trips, (b) 224 trips, (c) No, fare is not given', true],
                    ['(a) 56 trips, (b) 32 trips, (c) Yes, ₹800', false],
                    ['(a) 48 trips, (b) 192 trips, (c) No, fare is not given', false],
                    ['(a) 56 trips, (b) 224 trips, (c) Yes, ₹56', false],
                ],
            ],
            [
                'name' => 'Q27. Use the 10s splitting method to calculate 23 × 8 (bamboo rods for 23 bullock carts).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '20 × 8 = 160; 3 × 8 = 24; 160 + 24 = 184 rods.',
                'options' => [
                    ['20 × 8 = 160, 3 × 8 = 24; Total = 184', true],
                    ['20 × 8 = 160, 3 × 8 = 16; Total = 176', false],
                    ['10 × 8 = 80, 13 × 8 = 104; Total = 194', false],
                    ['20 × 8 = 180, 3 × 8 = 24; Total = 204', false],
                ],
            ],
            [
                'name' => 'Q28. Complete the division patterns: (a) 9 ÷ 3, 90 ÷ 3, 900 ÷ 3; (b) 8 ÷ 4, 80 ÷ 4, 800 ÷ 4.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3, 30, 300; (b) 2, 20, 200.',
                'options' => [
                    ['(a) 3, 30, 300; (b) 2, 20, 200', true],
                    ['(a) 3, 30, 300; (b) 4, 40, 400', false],
                    ['(a) 9, 90, 900; (b) 2, 20, 200', false],
                    ['(a) 3, 13, 103; (b) 2, 12, 102', false],
                ],
            ],
            [
                'name' => 'Q29. Solve: (a) 75 × 5, (b) 46 × 6, and (c) 50 × 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 75 × 5 = 375; (b) 46 × 6 = 276; (c) 50 × 9 = 450.',
                'options' => [
                    ['(a) 375, (b) 276, (c) 450', true],
                    ['(a) 365, (b) 266, (c) 450', false],
                    ['(a) 375, (b) 286, (c) 405', false],
                    ['(a) 355, (b) 276, (c) 490', false],
                ],
            ],
            [
                'name' => 'Q30. Divide: (a) 69 ÷ 3 and (b) 93 ÷ 6 (write quotient and remainder).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 69 ÷ 3 = 23; (b) 93 ÷ 6 = 15 with remainder 3 (6 × 15 + 3 = 93).',
                'options' => [
                    ['(a) 23, (b) Quotient 15, Remainder 3', true],
                    ['(a) 23, (b) Quotient 14, Remainder 9', false],
                    ['(a) 22, (b) Quotient 15, Remainder 3', false],
                    ['(a) 23, (b) Quotient 16, Remainder 3', false],
                ],
            ],
            [
                'name' => 'Q31. Solve the 100s multiplication patterns: (a) 2 × 4, 20 × 4, 200 × 4; (b) 3 × 9, 30 × 9, 300 × 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8, 80, 800; (b) 27, 270, 2700.',
                'options' => [
                    ['(a) 8, 80, 800; (b) 27, 270, 2700', true],
                    ['(a) 8, 80, 800; (b) 27, 207, 2007', false],
                    ['(a) 6, 60, 600; (b) 27, 270, 2700', false],
                    ['(a) 8, 80, 800; (b) 18, 180, 1800', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve using the partial quotient method: 9 boats ferry 108 people waiting along the Cauvery River equally. Show how taking 5 people per boat twice, and then 2 more per boat, gives 12 people per boat.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5 per boat → 45 (63 left); 5 more per boat → 45 (18 left); 2 more per boat → 18 (0 left). Total = 5 + 5 + 2 = 12 people per boat.',
                'options' => [
                    ['45 + 45 + 18 = 108; 5 + 5 + 2 = 12 people per boat', true],
                    ['45 + 45 + 9 = 99; 5 + 5 + 1 = 11 people per boat', false],
                    ['54 + 54 = 108; 6 + 6 = 12 people per boat (without 5s)', false],
                    ['36 + 36 + 36 = 108; 4 + 4 + 4 = 12 people per boat', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 45 × 9, (b) 507 × 7, (c) 396 × 4, and (d) 635 ÷ 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 405; (b) 3549; (c) 1584; (d) 127.',
                'options' => [
                    ['(a) 405, (b) 3549, (c) 1584, (d) 127', true],
                    ['(a) 405, (b) 3509, (c) 1584, (d) 125', false],
                    ['(a) 395, (b) 3549, (c) 1484, (d) 127', false],
                    ['(a) 405, (b) 3549, (c) 1564, (d) 137', false],
                ],
            ],
            [
                'name' => 'Q34. Solve: (a) 439 × 4, (b) 514 × 8, (c) 356 × 5, and (d) 623 × 7.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1756; (b) 4112; (c) 1780; (d) 4361.',
                'options' => [
                    ['(a) 1756, (b) 4112, (c) 1780, (d) 4361', true],
                    ['(a) 1756, (b) 4102, (c) 1780, (d) 4261', false],
                    ['(a) 1656, (b) 4112, (c) 1680, (d) 4361', false],
                    ['(a) 1756, (b) 4112, (c) 1750, (d) 4351', false],
                ],
            ],
            [
                'name' => 'Q35. Complete the factory tempo division (58 wheels, 3 wheels per tempo) step by step: (a) 30 wheels for 10 tempos leaves how many wheels? (b) 15 wheels for 5 tempos leaves how many? (c) 9 wheels for 3 tempos leaves how many? (d) 3 wheels for 1 tempo leaves how many, and what is the total number of tempos?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 28 left; (b) 13 left; (c) 4 left; (d) 1 left, total = 10 + 5 + 3 + 1 = 19 tempos.',
                'options' => [
                    ['(a) 28, (b) 13, (c) 4, (d) 1 left; Total = 19 tempos', true],
                    ['(a) 28, (b) 15, (c) 6, (d) 3 left; Total = 19 tempos', false],
                    ['(a) 28, (b) 13, (c) 4, (d) 0 left; Total = 20 tempos', false],
                    ['(a) 18, (b) 3, (c) 1, (d) 1 left; Total = 18 tempos', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Animal Jumps Race): Frog jumps 3 steps, squirrel jumps 4 steps, rabbit jumps 6 steps, and kangaroo jumps 8 steps. Answer: (i) How many jumps does the squirrel take to reach 60? (ii) What is the first number after 0 where both the frog and the squirrel land? (iii) How many jumps does the kangaroo take to reach 48?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 60 ÷ 4 = 15 jumps. (ii) Common multiple of 3 and 4 is 12. (iii) 48 ÷ 8 = 6 jumps.',
                'options' => [
                    ['(i) 15 jumps, (ii) 12, (iii) 6 jumps', true],
                    ['(i) 12 jumps, (ii) 12, (iii) 8 jumps', false],
                    ['(i) 15 jumps, (ii) 24, (iii) 6 jumps', false],
                    ['(i) 20 jumps, (ii) 12, (iii) 4 jumps', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Radha\'s Bakery): Radha bakes 18 cupcakes in one tray and has a square tray that holds 36 mini cupcakes (6 columns × 6 rows). Answer: (i) How many cupcakes can she bake in 2 regular trays? (ii) How many regular trays are needed for 108 cupcakes? (iii) How many mini cupcakes are there in 3 square trays?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 × 18 = 36 cupcakes. (ii) 108 ÷ 18 = 6 trays. (iii) 3 × 36 = 108 mini cupcakes.',
                'options' => [
                    ['(i) 36 cupcakes, (ii) 6 trays, (iii) 108 mini cupcakes', true],
                    ['(i) 36 cupcakes, (ii) 5 trays, (iii) 108 mini cupcakes', false],
                    ['(i) 32 cupcakes, (ii) 6 trays, (iii) 96 mini cupcakes', false],
                    ['(i) 36 cupcakes, (ii) 8 trays, (iii) 72 mini cupcakes', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Purchases & Mela): BP Girl\'s school buys 2 pencils for each of its 465 students, and 234 children contribute ₹5 each for a school mela. Answer: (i) How many pencils does the school buy? (ii) How much money do the 234 children collect? (iii) If pencils cost ₹2 each, how much would 930 pencils cost?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 465 × 2 = 930 pencils. (ii) 234 × 5 = ₹1170. (iii) 930 × 2 = ₹1860.',
                'options' => [
                    ['(i) 930 pencils, (ii) ₹1170, (iii) ₹1860', true],
                    ['(i) 930 pencils, (ii) ₹1170, (iii) ₹930', false],
                    ['(i) 920 pencils, (ii) ₹1070, (iii) ₹1840', false],
                    ['(i) 930 pencils, (ii) ₹1270, (iii) ₹1960', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Equal Groups, Board Set-2', $questions);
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
