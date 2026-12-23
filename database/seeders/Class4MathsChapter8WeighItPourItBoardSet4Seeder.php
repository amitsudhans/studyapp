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

class Class4MathsChapter8WeighItPourItBoardSet4Seeder extends Seeder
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
            ['name' => 'Chapter 8: Weigh It, Pour It', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. Which of these is equal to 1/4 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 of 1000 g = 250 g.',
                'options' => [
                    ['250 g', true],
                    ['500 g', false],
                    ['100 g', false],
                    ['750 g', false],
                ],
            ],
            [
                'name' => 'Q2. How many 500 g packets of Poha are needed to make 2 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 kg = 2000 g. 2000 ÷ 500 = 4 packets.',
                'options' => [
                    ['4 packets', true],
                    ['2 packets', false],
                    ['6 packets', false],
                    ['8 packets', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following animals pictured on page 115 is the lightest?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The ant is the lightest among Elephant, Giraffe, Dog, Squirrel, and Ant.',
                'options' => [
                    ['Ant', true],
                    ['Squirrel', false],
                    ['Dog', false],
                    ['Giraffe', false],
                ],
            ],
            [
                'name' => 'Q4. Which unit is convenient for measuring the weight of a pushpin (thumbtack)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pushpin is very light, so it is measured in grams (g).',
                'options' => [
                    ['Grams (g)', true],
                    ['Kilograms (kg)', false],
                    ['Litres (l)', false],
                    ['Kilometres (km)', false],
                ],
            ],
            [
                'name' => 'Q5. Mr Patel orders 1 kg of Kaju-katli in boxes of 50 g each. How many boxes does he get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 g ÷ 50 g = 20 boxes.',
                'options' => [
                    ['20 boxes', true],
                    ['10 boxes', false],
                    ['4 boxes', false],
                    ['25 boxes', false],
                ],
            ],
            [
                'name' => 'Q6. What is the estimated weight of an elephant as matched on page 121?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An elephant weighs more than 1000 kg.',
                'options' => [
                    ['More than 1000 kg', true],
                    ['150 kg to 300 kg', false],
                    ['15 kg', false],
                    ['6 kg to 10 kg', false],
                ],
            ],
            [
                'name' => 'Q7. How many 1 kg packets are there in 25 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 kg = 25 packets of 1 kg.',
                'options' => [
                    ['25', true],
                    ['10', false],
                    ['20', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q8. On page 120, Taran lifts a 10 kg wheat flour packet and his sister lifts a 5 kg rice packet. How much do both packets weigh together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 kg + 5 kg = 15 kg.',
                'options' => [
                    ['15 kg', true],
                    ['5 kg', false],
                    ['10 kg', false],
                    ['20 kg', false],
                ],
            ],
            [
                'name' => 'Q9. What is the estimated weight of a wooden chair on page 121?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A wooden chair is matched with 6 kg to 10 kg on page 121.',
                'options' => [
                    ['6 kg to 10 kg', true],
                    ['3 kg to 5 kg', false],
                    ['15 kg', false],
                    ['800 g to 1000 g', false],
                ],
            ],
            [
                'name' => 'Q10. 500 ml is what fraction of 1 litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ml + 500 ml = 1000 ml = 1 l, so 500 ml = 1/2 l.',
                'options' => [
                    ['1/2 l', true],
                    ['1/4 l', false],
                    ['1/5 l', false],
                    ['1/10 l', false],
                ],
            ],
            [
                'name' => 'Q11. How many 10 ml dosing cups are needed to fill a 500 ml vessel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ml ÷ 10 ml = 50 dosing cups.',
                'options' => [
                    ['50', true],
                    ['25', false],
                    ['10', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q12. How many 100 ml measures are there in 800 ml?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '800 ml ÷ 100 ml = 8.',
                'options' => [
                    ['8', true],
                    ['5', false],
                    ['4', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q13. Ms Shetty wants 1 l of perfumed oil in 500 ml bottles. How many bottles does she get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 500 ml = 2 bottles.',
                'options' => [
                    ['2 bottles', true],
                    ['4 bottles', false],
                    ['5 bottles', false],
                    ['10 bottles', false],
                ],
            ],
            [
                'name' => 'Q14. Which of these is the smallest milk measuring can pictured on page 127?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The cans shown are 50 ml, 100 ml, 200 ml, 500 ml, and 1000 ml; 50 ml is the smallest.',
                'options' => [
                    ['50 ml', true],
                    ['100 ml', false],
                    ['200 ml', false],
                    ['500 ml', false],
                ],
            ],
            [
                'name' => 'Q15. How many 1 ml droppers are needed to fill a 10 ml dosing cup?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 ml ÷ 1 ml = 10 droppers.',
                'options' => [
                    ['10 droppers', true],
                    ['5 droppers', false],
                    ['20 droppers', false],
                    ['100 droppers', false],
                ],
            ],
            [
                'name' => 'Q16. If 100 ml of water drips from a tap in 1 hour, how many litres of water are wasted in 10 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 100 ml = 1000 ml = 1 litre.',
                'options' => [
                    ['1 litre', true],
                    ['10 litres', false],
                    ['5 litres', false],
                    ['1/2 litre', false],
                ],
            ],
            [
                'name' => 'Q17. Which of the following weights is equal to 3/4 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 250 g = 750 g = 3/4 kg.',
                'options' => [
                    ['750 g', true],
                    ['250 g', false],
                    ['500 g', false],
                    ['100 g', false],
                ],
            ],
            [
                'name' => 'Q18. Which weighing machine shown on page 120 is used to weigh a human baby?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 120 shows a baby weighing scale with a curved tray.',
                'options' => [
                    ['Baby weighing tray scale', true],
                    ['Hanging luggage scale', false],
                    ['Measuring cylinder', false],
                    ['10 ml dosing cup', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 100 erasers of 10 g each weigh 1 kg. Reason (R): 100 × 10 g = 1000 g = 1 kg.',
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
                'name' => 'Q20. Assertion (A): Eye drops are measured in litres at a time. Reason (R): Only a tiny drop (less than 1 ml) is put into the eye at a time.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (eye drops are measured in less than 1 ml, not litres), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Fill in the blanks: (a) 1 kg = ____ g; (b) 1 l = ____ ml.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1000 g; (b) 1000 ml.',
                'options' => [
                    ['(a) 1000 g, (b) 1000 ml', true],
                    ['(a) 100 g, (b) 100 ml', false],
                    ['(a) 500 g, (b) 500 ml', false],
                    ['(a) 1000 g, (b) 100 ml', false],
                ],
            ],
            [
                'name' => 'Q22. Write the estimated weights (from page 121) for: (a) A pen and (b) A 1 litre filled bottle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) A pen: 10 g to 15 g; (b) A 1 litre filled bottle: 800 g to 1000 g.',
                'options' => [
                    ['(a) 10 g to 15 g, (b) 800 g to 1000 g', true],
                    ['(a) 1 g to 5 g, (b) 15 kg', false],
                    ['(a) 10 g to 15 g, (b) 3 kg to 5 kg', false],
                    ['(a) 800 g to 1000 g, (b) 6 kg to 10 kg', false],
                ],
            ],
            [
                'name' => 'Q23. How many 200 ml bottles and how many 50 ml bottles are needed separately to make 1 l of perfumed oil?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1000 ÷ 200 = 5 bottles of 200 ml; 1000 ÷ 50 = 20 bottles of 50 ml.',
                'options' => [
                    ['5 bottles of 200 ml; 20 bottles of 50 ml', true],
                    ['4 bottles of 200 ml; 10 bottles of 50 ml', false],
                    ['5 bottles of 200 ml; 10 bottles of 50 ml', false],
                    ['10 bottles of 200 ml; 20 bottles of 50 ml', false],
                ],
            ],
            [
                'name' => 'Q24. How many 10 g erasers weigh the same as: (a) a 50 g Haldi packet and (b) a 100 g soap bar?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 5 erasers; (b) 10 erasers.',
                'options' => [
                    ['(a) 5 erasers, (b) 10 erasers', true],
                    ['(a) 10 erasers, (b) 5 erasers', false],
                    ['(a) 5 erasers, (b) 25 erasers', false],
                    ['(a) 2 erasers, (b) 10 erasers', false],
                ],
            ],
            [
                'name' => 'Q25. A leaking tap wastes 25 ml of water in 1 hour. How much water is wasted in 8 hours?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 × 25 ml = 200 ml.',
                'options' => [
                    ['200 ml', true],
                    ['150 ml', false],
                    ['250 ml', false],
                    ['400 ml', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Convert into grams: (a) 1 kg 500 g, (b) 3 kg 250 g, and (c) 4 kg 100 g.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1500 g; (b) 3250 g; (c) 4100 g.',
                'options' => [
                    ['(a) 1500 g, (b) 3250 g, (c) 4100 g', true],
                    ['(a) 1050 g, (b) 3025 g, (c) 4010 g', false],
                    ['(a) 1500 g, (b) 3500 g, (c) 4100 g', false],
                    ['(a) 150 g, (b) 325 g, (c) 410 g', false],
                ],
            ],
            [
                'name' => 'Q27. A sweet shop owner has 1 kg of Kaju-katli. How many boxes are needed if he packs them in boxes of: (a) 500 g, (b) 250 g, or (c) 50 g?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1000 ÷ 500 = 2 boxes; (b) 1000 ÷ 250 = 4 boxes; (c) 1000 ÷ 50 = 20 boxes.',
                'options' => [
                    ['(a) 2, (b) 4, (c) 20', true],
                    ['(a) 2, (b) 5, (c) 10', false],
                    ['(a) 4, (b) 8, (c) 20', false],
                    ['(a) 2, (b) 4, (c) 10', false],
                ],
            ],
            [
                'name' => 'Q28. Find how many: (a) 250 ml are in 1/2 l, (b) 100 ml are in 1/2 l, and (c) 250 ml are in 1 l.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 500 ÷ 250 = 2; (b) 500 ÷ 100 = 5; (c) 1000 ÷ 250 = 4.',
                'options' => [
                    ['(a) 2, (b) 5, (c) 4', true],
                    ['(a) 2, (b) 10, (c) 4', false],
                    ['(a) 4, (b) 5, (c) 8', false],
                    ['(a) 3, (b) 5, (c) 4', false],
                ],
            ],
            [
                'name' => 'Q29. A 2 l bottle is filled using smaller bottles: one 500 ml bottle, two 250 ml bottles, and three 100 ml bottles. How much water is in the 2 l bottle so far, and how much more is needed to fill it?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total poured = 500 + (2 × 250) + (3 × 100) = 500 + 500 + 300 = 1300 ml (1 l 300 ml). Remaining = 2000 − 1300 = 700 ml.',
                'options' => [
                    ['Poured: 1300 ml (1 l 300 ml); Needed: 700 ml', true],
                    ['Poured: 1050 ml; Needed: 950 ml', false],
                    ['Poured: 1300 ml; Needed: 300 ml', false],
                    ['Poured: 1500 ml; Needed: 500 ml', false],
                ],
            ],
            [
                'name' => 'Q30. Classify these items sold in shops (page 125–126) by convenient unit (Kilograms/Grams for solids vs Litres/Millilitres for liquids): (a) Sugar packet, (b) Cough syrup, (c) Cooking oil, (d) Daal packet.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sugar packet and Daal packet are measured in kg/g; Cough syrup and Cooking oil are liquids measured in l/ml.',
                'options' => [
                    ['Solids (kg/g): Sugar, Daal; Liquids (l/ml): Cough syrup, Cooking oil', true],
                    ['Solids (kg/g): Cough syrup, Daal; Liquids (l/ml): Sugar, Cooking oil', false],
                    ['Solids (kg/g): Sugar, Cooking oil; Liquids (l/ml): Cough syrup, Daal', false],
                    ['All four are measured only in litres', false],
                ],
            ],
            [
                'name' => 'Q31. A shopkeeper has a 1 kg weight and a 500 g weight. How can he weigh 1 kg 500 g of potatoes, and how many 250 g packets of peanuts weigh the same as 1 kg 500 g?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Use 1 kg + 500 g = 1500 g together. Number of 250 g packets = 1500 ÷ 250 = 6 packets.',
                'options' => [
                    ['Use 1 kg + 500 g together; 6 packets of 250 g', true],
                    ['Use 1 kg + 500 g together; 4 packets of 250 g', false],
                    ['Use 1 kg − 500 g; 2 packets of 250 g', false],
                    ['Use 1 kg + 500 g together; 8 packets of 250 g', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Match all five items from page 121 with their correct estimated weight: (a) A leaf, (b) A pen, (c) A wooden chair, (d) An empty gas cylinder, (e) A tiger.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Leaf: 1 g to 5 g; (b) Pen: 10 g to 15 g; (c) Wooden chair: 6 kg to 10 kg; (d) Empty gas cylinder: 15 kg; (e) Tiger: 150 kg to 300 kg.',
                'options' => [
                    ['Leaf: 1–5 g, Pen: 10–15 g, Chair: 6–10 kg, Cylinder: 15 kg, Tiger: 150–300 kg', true],
                    ['Leaf: 10–15 g, Pen: 1–5 g, Chair: 3–5 kg, Cylinder: 15 kg, Tiger: >1000 kg', false],
                    ['Leaf: 1–5 g, Pen: 10–15 g, Chair: 15 kg, Cylinder: 6–10 kg, Tiger: 150–300 kg', false],
                    ['Leaf: 1–5 g, Pen: 800–1000 g, Chair: 6–10 kg, Cylinder: 15 kg, Tiger: 150–300 kg', false],
                ],
            ],
            [
                'name' => 'Q33. A milkman has measuring cans of 50 ml, 100 ml, 200 ml, 500 ml, and 1000 ml. Show how he can measure: (a) 300 ml, (b) 750 ml, (c) 1 l 500 ml, and (d) 2 l 200 ml using the fewest cans.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 200 ml + 100 ml; (b) 500 ml + 200 ml + 50 ml; (c) 1000 ml + 500 ml; (d) 1000 ml + 1000 ml + 200 ml.',
                'options' => [
                    ['(a) 200+100 ml, (b) 500+200+50 ml, (c) 1000+500 ml, (d) 1000+1000+200 ml', true],
                    ['(a) 100+100 ml, (b) 500+250 ml, (c) 1000+200 ml, (d) 1000+500+200 ml', false],
                    ['(a) 200+50 ml, (b) 500+200+100 ml, (c) 1000+500 ml, (d) 1000+1000+100 ml', false],
                    ['(a) 500−200 ml, (b) 1000−200 ml, (c) 500+500 ml, (d) 1000+200 ml', false],
                ],
            ],
            [
                'name' => 'Q34. Solve the following weight word problems: (a) Find the total weight of 2 packets of 500 g sugar, 4 packets of 250 g peanuts, and 10 packets of 100 g almonds. (b) If 1 kg 250 g of rice is used from a 5 kg bag, how much rice is left?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) (2×500) + (4×250) + (10×100) = 1000 + 1000 + 1000 = 3000 g = 3 kg. (b) 5000 g − 1250 g = 3750 g = 3 kg 750 g.',
                'options' => [
                    ['(a) 3 kg (3000 g), (b) 3 kg 750 g (3750 g)', true],
                    ['(a) 2 kg (2000 g), (b) 3 kg 250 g (3250 g)', false],
                    ['(a) 3 kg (3000 g), (b) 4 kg 750 g (4750 g)', false],
                    ['(a) 4 kg (4000 g), (b) 3 kg 750 g (3750 g)', false],
                ],
            ],
            [
                'name' => 'Q35. A school checks a dripping tap and finds 50 ml of water is wasted every hour. (a) How much water is wasted in 1 day (24 hours)? (b) How much water is wasted in 7 days (1 week)? (c) Express the weekly wastage in litres and millilitres.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 24 × 50 ml = 1200 ml (1 l 200 ml). (b) 7 × 1200 ml = 8400 ml. (c) 8 l 400 ml.',
                'options' => [
                    ['(a) 1200 ml (1 l 200 ml), (b) 8400 ml, (c) 8 l 400 ml', true],
                    ['(a) 1000 ml (1 l), (b) 7000 ml, (c) 7 l', false],
                    ['(a) 1200 ml (1 l 200 ml), (b) 7200 ml, (c) 7 l 200 ml', false],
                    ['(a) 2400 ml (2 l 400 ml), (b) 16,800 ml, (c) 16 l 800 ml', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Monthly Kitchen Stock): At home, a family buys 10 kg wheat flour, 5 kg rice, 2 kg pulses, and 1 kg sugar for the month. Answer: (i) What is the total weight of all four items? (ii) How many 500 g packets would equal the 2 kg pulses? (iii) How many 250 g packets would equal the 1 kg sugar?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 10 + 5 + 2 + 1 = 18 kg. (ii) 2000 ÷ 500 = 4 packets. (iii) 1000 ÷ 250 = 4 packets.',
                'options' => [
                    ['(i) 18 kg, (ii) 4 packets, (iii) 4 packets', true],
                    ['(i) 17 kg, (ii) 2 packets, (iii) 4 packets', false],
                    ['(i) 18 kg, (ii) 4 packets, (iii) 2 packets', false],
                    ['(i) 16 kg, (ii) 8 packets, (iii) 4 packets', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Measuring Capacity Activity): Students collect 500 ml, 250 ml, 100 ml, 50 ml, and 10 ml bottles to measure a mug of capacity 300 ml and a jug of capacity 1 l 500 ml. Answer: (i) How many 100 ml bottles fill the 300 ml mug? (ii) How many 500 ml bottles fill the 1 l 500 ml jug? (iii) How many 50 ml bottles fill the 300 ml mug?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 300 ÷ 100 = 3 bottles. (ii) 1500 ÷ 500 = 3 bottles. (iii) 300 ÷ 50 = 6 bottles.',
                'options' => [
                    ['(i) 3 bottles, (ii) 3 bottles, (iii) 6 bottles', true],
                    ['(i) 3 bottles, (ii) 2 bottles, (iii) 5 bottles', false],
                    ['(i) 6 bottles, (ii) 3 bottles, (iii) 3 bottles', false],
                    ['(i) 3 bottles, (ii) 4 bottles, (iii) 6 bottles', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Erasers & Soap Bars): A student uses 10 g erasers on a pan balance. Answer: (i) How many 10 g erasers balance a 50 g Haldi packet? (ii) How many 10 g erasers balance a 100 g soap bar? (iii) If there are 15 erasers on the left pan and a 200 g soap bar on the right pan, which side is heavier and by how many grams?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 50 ÷ 10 = 5 erasers. (ii) 100 ÷ 10 = 10 erasers. (iii) 15 × 10 = 150 g vs 200 g; right pan (soap bar) is heavier by 50 g.',
                'options' => [
                    ['(i) 5 erasers, (ii) 10 erasers, (iii) Right pan (soap bar) by 50 g', true],
                    ['(i) 5 erasers, (ii) 10 erasers, (iii) Left pan (erasers) by 50 g', false],
                    ['(i) 10 erasers, (ii) 20 erasers, (iii) Right pan (soap bar) by 100 g', false],
                    ['(i) 5 erasers, (ii) 25 erasers, (iii) Both are equal', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weigh It, Pour It, Board Set-4', $questions);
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
