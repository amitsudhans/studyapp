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

class Class4MathsChapter8WeighItPourItBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. Which of the following pairs adds up to exactly 1 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 g + 500 g = 1000 g = 1 kg.',
                'options' => [
                    ['500 g sugar + 500 g poha', true],
                    ['250 g sugar + 250 g peanuts', false],
                    ['100 g almonds + 250 g jeera', false],
                    ['500 g daal + 250 g tea leaves', false],
                ],
            ],
            [
                'name' => 'Q2. How many 100 g packets of tea leaves equal 1 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 packets of 100 g = 1000 g = 1 kg.',
                'options' => [
                    ['10 packets', true],
                    ['4 packets', false],
                    ['5 packets', false],
                    ['20 packets', false],
                ],
            ],
            [
                'name' => 'Q3. 250 g is what part of 500 g?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '250 g + 250 g = 500 g, so 250 g is 1/2 of 500 g.',
                'options' => [
                    ['1/2', true],
                    ['2', false],
                    ['1/4', false],
                    ['1/10', false],
                ],
            ],
            [
                'name' => 'Q4. Three packets of 250 g tea leaves are on the left pan of a balance and 1 kg salt is on the right pan. What is the difference in weight?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Left = 3 × 250 g = 750 g. Right = 1000 g. Difference = 1000 − 750 = 250 g.',
                'options' => [
                    ['250 g', true],
                    ['500 g', false],
                    ['750 g', false],
                    ['100 g', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these animals is the heaviest among Dog, Squirrel, Elephant, and Giraffe?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The elephant is the heaviest animal among them.',
                'options' => [
                    ['Elephant', true],
                    ['Giraffe', false],
                    ['Dog', false],
                    ['Squirrel', false],
                ],
            ],
            [
                'name' => 'Q6. Which unit is best to measure the weight of a feather?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A feather is very light and is measured in grams (g).',
                'options' => [
                    ['Grams (g)', true],
                    ['Kilograms (kg)', false],
                    ['Litres (l)', false],
                    ['Millilitres (ml)', false],
                ],
            ],
            [
                'name' => 'Q7. Each eraser weighs 10 g. How many erasers weigh the same as 250 g of sugar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '250 g ÷ 10 g = 25 erasers.',
                'options' => [
                    ['25 erasers', true],
                    ['10 erasers', false],
                    ['5 erasers', false],
                    ['50 erasers', false],
                ],
            ],
            [
                'name' => 'Q8. Mrs Khan orders 1 kg of Kaju-katli in boxes of 100 g each. How many boxes will she get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 g ÷ 100 g = 10 boxes.',
                'options' => [
                    ['10 boxes', true],
                    ['2 boxes', false],
                    ['4 boxes', false],
                    ['20 boxes', false],
                ],
            ],
            [
                'name' => 'Q9. What is the estimated weight of a leaf (page 121)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On page 121, a leaf is matched with 1 g to 5 g.',
                'options' => [
                    ['1 g to 5 g', true],
                    ['10 g to 15 g', false],
                    ['800 g to 1000 g', false],
                    ['3 kg to 5 kg', false],
                ],
            ],
            [
                'name' => 'Q10. How many 1 kg packets are there in 20 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 kg ÷ 1 kg = 20 packets.',
                'options' => [
                    ['20', true],
                    ['10', false],
                    ['25', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q11. How many 100 ml bottles are needed to fill a 1 litre bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 100 ml = 10 bottles.',
                'options' => [
                    ['10 bottles', true],
                    ['2 bottles', false],
                    ['4 bottles', false],
                    ['5 bottles', false],
                ],
            ],
            [
                'name' => 'Q12. How many 250 ml measures are in 750 ml?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '750 ml ÷ 250 ml = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q13. How many 10 ml dosing cups will fill a 250 ml glass?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '250 ml ÷ 10 ml = 25 dosing cups.',
                'options' => [
                    ['25', true],
                    ['10', false],
                    ['50', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q14. Ms Naini wants 1 l of perfumed oil in 100 ml bottles. How many bottles will she get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 100 ml = 10 bottles.',
                'options' => [
                    ['10 bottles', true],
                    ['5 bottles', false],
                    ['2 bottles', false],
                    ['20 bottles', false],
                ],
            ],
            [
                'name' => 'Q15. Which of the following holds LESS than 1 litre of water?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 250 ml glass holds less than 1 litre (1000 ml).',
                'options' => [
                    ['A 250 ml glass', true],
                    ['A 1 litre water bottle', false],
                    ['A 5 litre jug', false],
                    ['A 10 litre bucket', false],
                ],
            ],
            [
                'name' => 'Q16. Which weighing machine shown on page 120 is commonly used to weigh a suitcase by hanging it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 120 shows a hanging spring/dial scale holding a suitcase.',
                'options' => [
                    ['Hanging spring/dial scale', true],
                    ['Baby weighing tray scale', false],
                    ['Bathroom floor scale', false],
                    ['10 ml dosing cup', false],
                ],
            ],
            [
                'name' => 'Q17. If 150 ml of water is wasted in 1 hour from a leaking tap, how much water is wasted in 4 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 150 ml = 600 ml.',
                'options' => [
                    ['600 ml', true],
                    ['450 ml', false],
                    ['300 ml', false],
                    ['750 ml', false],
                ],
            ],
            [
                'name' => 'Q18. Which weight is matched with "A tiger" on page 121?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On page 121, a tiger is matched with 150 kg to 300 kg.',
                'options' => [
                    ['150 kg to 300 kg', true],
                    ['3 kg to 5 kg', false],
                    ['15 kg', false],
                    ['More than 1000 kg', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A baby is weighed in kilograms rather than grams. Reason (R): A baby weighs several kilograms, so kg is more convenient than using thousands of grams.',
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
                'name' => 'Q20. Assertion (A): 250 ml is equal to 1/4 litre. Reason (R): Four bottles of 250 ml fill a 1 litre bottle.',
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

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Write the short forms for: (a) kilogram, (b) gram, (c) litre, and (d) millilitre.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) kg, (b) g, (c) l, (d) ml.',
                'options' => [
                    ['(a) kg, (b) g, (c) l, (d) ml', true],
                    ['(a) km, (b) g, (c) l, (d) mm', false],
                    ['(a) kg, (b) gm, (c) lt, (d) mg', false],
                    ['(a) kl, (b) g, (c) m, (d) ml', false],
                ],
            ],
            [
                'name' => 'Q22. How many 100 ml measures are in: (a) 1/2 l and (b) 800 ml?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 500 ÷ 100 = 5; (b) 800 ÷ 100 = 8.',
                'options' => [
                    ['(a) 5, (b) 8', true],
                    ['(a) 2, (b) 8', false],
                    ['(a) 5, (b) 4', false],
                    ['(a) 10, (b) 80', false],
                ],
            ],
            [
                'name' => 'Q23. If a 1 kg packet of salt is on one pan and 5 chocolates of 100 g each are on the other pan, how much more weight must be added to the chocolates side to balance the scale?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 × 100 g = 500 g. To reach 1000 g, 1000 − 500 = 500 g must be added.',
                'options' => [
                    ['500 g', true],
                    ['250 g', false],
                    ['100 g', false],
                    ['750 g', false],
                ],
            ],
            [
                'name' => 'Q24. Name two activities from pages 126–127 that use a large amount of water (many litres).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Watering crops in a field and taking a shower / washing clothes use many litres of water.',
                'options' => [
                    ['Watering crops in a field and taking a shower / washing clothes', true],
                    ['Using eye drops and drinking one spoon of cough syrup', false],
                    ['Filling a 1 ml dropper and a 10 ml dosing cup', false],
                    ['Measuring 50 g of haldi and 10 g of eraser', false],
                ],
            ],
            [
                'name' => 'Q25. How many 500 ml bottles and how many 250 ml bottles are needed separately to make 1 l?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 bottles of 500 ml, or 4 bottles of 250 ml.',
                'options' => [
                    ['2 bottles of 500 ml; 4 bottles of 250 ml', true],
                    ['4 bottles of 500 ml; 2 bottles of 250 ml', false],
                    ['2 bottles of 500 ml; 8 bottles of 250 ml', false],
                    ['5 bottles of 500 ml; 10 bottles of 250 ml', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Add the following weights and express the answer in kg and g: (a) 500 g + 250 g + 250 g, (b) 1 kg 400 g + 600 g, (c) 750 g + 500 g.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1000 g = 1 kg; (b) 2000 g = 2 kg; (c) 1250 g = 1 kg 250 g.',
                'options' => [
                    ['(a) 1 kg, (b) 2 kg, (c) 1 kg 250 g', true],
                    ['(a) 1 kg, (b) 1 kg 800 g, (c) 1 kg 250 g', false],
                    ['(a) 900 g, (b) 2 kg, (c) 1 kg 500 g', false],
                    ['(a) 1 kg, (b) 2 kg, (c) 1 kg 750 g', false],
                ],
            ],
            [
                'name' => 'Q27. A shopkeeper has 1 kg 500 g of peanuts. If he packs them into 250 g packets, how many packets will he make?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 kg 500 g = 1500 g. 1500 ÷ 250 = 6 packets.',
                'options' => [
                    ['6 packets', true],
                    ['4 packets', false],
                    ['5 packets', false],
                    ['8 packets', false],
                ],
            ],
            [
                'name' => 'Q28. Find how many 10 ml dosing cups fill: (a) a 500 ml vessel, (b) a 1 l bottle, and (c) a 100 ml bottle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 500 ÷ 10 = 50; (b) 1000 ÷ 10 = 100; (c) 100 ÷ 10 = 10.',
                'options' => [
                    ['(a) 50, (b) 100, (c) 10', true],
                    ['(a) 25, (b) 50, (c) 10', false],
                    ['(a) 50, (b) 100, (c) 20', false],
                    ['(a) 100, (b) 200, (c) 10', false],
                ],
            ],
            [
                'name' => 'Q29. Match these objects with their estimated weights (page 121): (a) An elephant, (b) A 1 litre filled bottle, (c) A cat.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Elephant: More than 1000 kg; (b) 1 litre filled bottle: 800 g to 1000 g; (c) Cat: 3 kg to 5 kg.',
                'options' => [
                    ['(a) More than 1000 kg, (b) 800 g to 1000 g, (c) 3 kg to 5 kg', true],
                    ['(a) 150 kg to 300 kg, (b) 10 g to 15 g, (c) 6 kg to 10 kg', false],
                    ['(a) More than 1000 kg, (b) 3 kg to 5 kg, (c) 800 g to 1000 g', false],
                    ['(a) 15 kg, (b) 800 g to 1000 g, (c) 3 kg to 5 kg', false],
                ],
            ],
            [
                'name' => 'Q30. A bottle holds 1 l of juice. Rohan drinks 250 ml in the morning and 250 ml in the evening. How much juice is left in the bottle?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total drunk = 250 + 250 = 500 ml. Left = 1000 − 500 = 500 ml (1/2 l).',
                'options' => [
                    ['500 ml (1/2 l)', true],
                    ['250 ml (1/4 l)', false],
                    ['750 ml (3/4 l)', false],
                    ['100 ml', false],
                ],
            ],
            [
                'name' => 'Q31. Mr Patel wants 2 kg of Kaju-katli in boxes of 250 g each, while Mrs Khan wants 1 kg in boxes of 100 g each. How many boxes does each receive?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mr Patel: 2000 ÷ 250 = 8 boxes. Mrs Khan: 1000 ÷ 100 = 10 boxes.',
                'options' => [
                    ['Mr Patel: 8 boxes, Mrs Khan: 10 boxes', true],
                    ['Mr Patel: 4 boxes, Mrs Khan: 10 boxes', false],
                    ['Mr Patel: 8 boxes, Mrs Khan: 20 boxes', false],
                    ['Mr Patel: 10 boxes, Mrs Khan: 8 boxes', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. A shopkeeper packs 3 kg of garam masala into packets of 100 g each, and 2 kg of jeera into packets of 250 g each. (a) How many packets of garam masala does he make? (b) How many packets of jeera does he make? (c) How many total packets does he make altogether?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 3000 ÷ 100 = 30 packets. (b) 2000 ÷ 250 = 8 packets. (c) 30 + 8 = 38 packets.',
                'options' => [
                    ['(a) 30 packets, (b) 8 packets, (c) 38 packets', true],
                    ['(a) 3 packets, (b) 8 packets, (c) 11 packets', false],
                    ['(a) 30 packets, (b) 4 packets, (c) 34 packets', false],
                    ['(a) 15 packets, (b) 10 packets, (c) 25 packets', false],
                ],
            ],
            [
                'name' => 'Q33. Convert the following capacities and solve: (a) 3 l 500 ml into ml; (b) 2 l 250 ml into ml; (c) Add 1 l 500 ml and 2 l 500 ml; (d) Subtract 750 ml from 2 l.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 3500 ml; (b) 2250 ml; (c) 4 l (4000 ml); (d) 2000 − 750 = 1250 ml (1 l 250 ml).',
                'options' => [
                    ['(a) 3500 ml, (b) 2250 ml, (c) 4 l, (d) 1 l 250 ml', true],
                    ['(a) 3050 ml, (b) 2025 ml, (c) 3 l, (d) 1 l 750 ml', false],
                    ['(a) 3500 ml, (b) 2250 ml, (c) 3 l 500 ml, (d) 1 l 250 ml', false],
                    ['(a) 350 ml, (b) 225 ml, (c) 4 l, (d) 250 ml', false],
                ],
            ],
            [
                'name' => 'Q34. Mirabai Chanu lifted a total of 202 kg in the Women\'s 49 kg event at the 2020 Tokyo Olympics. (a) How many 1 kg packets equal 202 kg? (b) How much more is 202 kg than her body-weight category of 49 kg? (c) If a barbell has 200 kg, how many 500 g weights must be added to make 202 kg?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 202 packets. (b) 202 − 49 = 153 kg. (c) 202 − 200 = 2 kg = 2000 g; 2000 ÷ 500 = 4 weights.',
                'options' => [
                    ['(a) 202, (b) 153 kg, (c) 4 weights of 500 g', true],
                    ['(a) 202, (b) 163 kg, (c) 2 weights of 500 g', false],
                    ['(a) 49, (b) 153 kg, (c) 4 weights of 500 g', false],
                    ['(a) 202, (b) 153 kg, (c) 8 weights of 500 g', false],
                ],
            ],
            [
                'name' => 'Q35. A leaking water purifier drips 200 ml of water every hour. (a) How much water is lost in 5 hours? (b) How much water is lost in 10 hours? (c) How much water is lost in 24 hours (1 day) in litres and millilitres?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 5 × 200 ml = 1000 ml (1 l). (b) 10 × 200 ml = 2000 ml (2 l). (c) 24 × 200 ml = 4800 ml = 4 l 800 ml.',
                'options' => [
                    ['(a) 1 l (1000 ml), (b) 2 l (2000 ml), (c) 4 l 800 ml', true],
                    ['(a) 1 l (1000 ml), (b) 2 l (2000 ml), (c) 2 l 400 ml', false],
                    ['(a) 500 ml, (b) 1 l, (c) 4 l 800 ml', false],
                    ['(a) 1 l (1000 ml), (b) 4 l, (c) 48 l', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Perfumed Oil Packaging): Mr Krishna sells 1 l of perfumed oil to Ms Shetty (in 500 ml bottles) and 1 l to Ms Kannan (in 50 ml bottles). Answer: (i) How many bottles does Ms Shetty get? (ii) How many bottles does Ms Kannan get? (iii) If Mr Krishna uses 200 ml bottles for another 1 l order, how many bottles does he need?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1000 ÷ 500 = 2 bottles. (ii) 1000 ÷ 50 = 20 bottles. (iii) 1000 ÷ 200 = 5 bottles.',
                'options' => [
                    ['(i) 2 bottles, (ii) 20 bottles, (iii) 5 bottles', true],
                    ['(i) 4 bottles, (ii) 10 bottles, (iii) 5 bottles', false],
                    ['(i) 2 bottles, (ii) 20 bottles, (iii) 10 bottles', false],
                    ['(i) 2 bottles, (ii) 50 bottles, (iii) 5 bottles', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Pan Balance Comparison): On a balance, Pan A has 6 soap bars of 200 g each, and Pan B has a 1 kg salt packet. Answer: (i) What is the total weight on Pan A in grams? (ii) How many grams heavier is Pan A than Pan B? (iii) How many 200 g soap bars would exactly balance the 1 kg salt packet?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 × 200 g = 1200 g. (ii) 1200 − 1000 = 200 g. (iii) 1000 ÷ 200 = 5 soap bars.',
                'options' => [
                    ['(i) 1200 g, (ii) 200 g, (iii) 5 soap bars', true],
                    ['(i) 1200 g, (ii) 200 g, (iii) 6 soap bars', false],
                    ['(i) 1000 g, (ii) 0 g, (iii) 5 soap bars', false],
                    ['(i) 1200 g, (ii) 400 g, (iii) 4 soap bars', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Daily Drinking Water): A student drinks 250 ml of water from a glass 8 times in a day, plus 200 ml of milk in the morning. Answer: (i) How many litres of water does the student drink in a day? (ii) How many ml of water and milk together does the student drink in a day? (iii) How many 500 ml bottles hold the same amount as 2 l of water?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 × 250 ml = 2000 ml = 2 l. (ii) 2000 + 200 = 2200 ml (2 l 200 ml). (iii) 2000 ÷ 500 = 4 bottles.',
                'options' => [
                    ['(i) 2 l, (ii) 2200 ml (2 l 200 ml), (iii) 4 bottles', true],
                    ['(i) 1 l, (ii) 1200 ml, (iii) 2 bottles', false],
                    ['(i) 2 l, (ii) 2200 ml (2 l 200 ml), (iii) 2 bottles', false],
                    ['(i) 4 l, (ii) 4200 ml, (iii) 8 bottles', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weigh It, Pour It, Board Set-3', $questions);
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
