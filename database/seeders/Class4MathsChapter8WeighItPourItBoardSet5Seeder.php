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

class Class4MathsChapter8WeighItPourItBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which of the following equals 1 kilogram?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 packets of 100 g = 1000 g = 1 kg.',
                'options' => [
                    ['10 packets of 100 g', true],
                    ['2 packets of 250 g', false],
                    ['5 packets of 100 g', false],
                    ['1 packet of 500 g', false],
                ],
            ],
            [
                'name' => 'Q2. How many 250 g packets of peanuts equal one 500 g packet of sugar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 250 g = 500 g.',
                'options' => [
                    ['2 packets', true],
                    ['4 packets', false],
                    ['5 packets', false],
                    ['1 packet', false],
                ],
            ],
            [
                'name' => 'Q3. Which of these is most conveniently measured in kilograms (kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A refrigerator is very heavy and measured in kilograms.',
                'options' => [
                    ['A refrigerator', true],
                    ['An eraser', false],
                    ['A feather', false],
                    ['A paperclip', false],
                ],
            ],
            [
                'name' => 'Q4. If 10 erasers of 10 g each are placed on a balance, what is their total weight?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 10 g = 100 g.',
                'options' => [
                    ['100 g', true],
                    ['50 g', false],
                    ['250 g', false],
                    ['1 kg', false],
                ],
            ],
            [
                'name' => 'Q5. Mr Das buys 1 kg of Kaju-katli in 500 g boxes and Mrs Fernandes buys 1 kg in 250 g boxes. How many boxes do they buy together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mr Das: 2 boxes; Mrs Fernandes: 4 boxes. Total = 2 + 4 = 6 boxes.',
                'options' => [
                    ['6 boxes', true],
                    ['4 boxes', false],
                    ['8 boxes', false],
                    ['10 boxes', false],
                ],
            ],
            [
                'name' => 'Q6. Which weight on page 121 is matched with "A pen"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pen is matched with 10 g to 15 g on page 121.',
                'options' => [
                    ['10 g to 15 g', true],
                    ['1 g to 5 g', false],
                    ['800 g to 1000 g', false],
                    ['3 kg to 5 kg', false],
                ],
            ],
            [
                'name' => 'Q7. How many 1 kg packets make 10 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 kg = 10 packets of 1 kg.',
                'options' => [
                    ['10', true],
                    ['20', false],
                    ['25', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q8. In which Olympic Games did Mirabai Chanu win her silver medal in the 49 kg weightlifting event?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 122 mentions the 2020 Tokyo Olympics.',
                'options' => [
                    ['2020 Tokyo Olympics', true],
                    ['2016 Rio Olympics', false],
                    ['2012 London Olympics', false],
                    ['2008 Beijing Olympics', false],
                ],
            ],
            [
                'name' => 'Q9. Which short form stands for litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 122 states: "We often write l for litre and ml for millilitre."',
                'options' => [
                    ['l', true],
                    ['ml', false],
                    ['kg', false],
                    ['g', false],
                ],
            ],
            [
                'name' => 'Q10. How many 200 ml bottles are needed to fill a 1 l bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 200 ml = 5 bottles.',
                'options' => [
                    ['5 bottles', true],
                    ['2 bottles', false],
                    ['4 bottles', false],
                    ['10 bottles', false],
                ],
            ],
            [
                'name' => 'Q11. How many 10 ml dosing cups fill a 100 ml bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ml ÷ 10 ml = 10 dosing cups.',
                'options' => [
                    ['10', true],
                    ['20', false],
                    ['25', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q12. What is 1/4 of a litre in millilitres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 4 = 250 ml.',
                'options' => [
                    ['250 ml', true],
                    ['500 ml', false],
                    ['100 ml', false],
                    ['750 ml', false],
                ],
            ],
            [
                'name' => 'Q13. Which of these capacities is equal to 1 litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ml + 250 ml + 250 ml = 1000 ml = 1 l.',
                'options' => [
                    ['500 ml + 250 ml + 250 ml', true],
                    ['500 ml + 250 ml', false],
                    ['250 ml + 250 ml + 100 ml', false],
                    ['100 ml + 100 ml + 500 ml', false],
                ],
            ],
            [
                'name' => 'Q14. Which of the following containers holds MORE than 1 litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 5 litre jug holds more than 1 litre.',
                'options' => [
                    ['A 5 litre jug', true],
                    ['A 500 ml bottle', false],
                    ['A 100 ml medicine bottle', false],
                    ['A 10 ml dosing cup', false],
                ],
            ],
            [
                'name' => 'Q15. Which of the following is the largest milk measuring can pictured on page 127?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The largest milk measuring can shown on page 127 is 1000 ml (1 l).',
                'options' => [
                    ['1000 ml', true],
                    ['500 ml', false],
                    ['200 ml', false],
                    ['100 ml', false],
                ],
            ],
            [
                'name' => 'Q16. On page 120, Taran lifts 10 kg wheat flour and his sister lifts 5 kg rice, 1 kg salt, and 500 g salt. Which packet is the heaviest?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 kg wheat flour is the heaviest packet.',
                'options' => [
                    ['10 kg wheat flour', true],
                    ['5 kg rice', false],
                    ['1 kg salt', false],
                    ['500 g salt', false],
                ],
            ],
            [
                'name' => 'Q17. If 30 ml of water drips from a tap in 1 hour, how much water drips in 5 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 30 ml = 150 ml.',
                'options' => [
                    ['150 ml', true],
                    ['100 ml', false],
                    ['180 ml', false],
                    ['300 ml', false],
                ],
            ],
            [
                'name' => 'Q18. Which weight is matched with "A cat" on page 121?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cat is matched with 3 kg to 5 kg.',
                'options' => [
                    ['3 kg to 5 kg', true],
                    ['6 kg to 10 kg', false],
                    ['15 kg', false],
                    ['10 g to 15 g', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 25 erasers of 10 g each weigh 250 g. Reason (R): 25 × 10 g = 250 g.',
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
                'name' => 'Q20. Assertion (A): A 500 ml bottle is half of a 1 litre bottle. Reason (R): 1 litre = 2000 ml.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is true (500 ml is half of 1000 ml = 1 l), but R is false because 1 litre = 1000 ml.',
                'options' => [
                    ['A is true, but R is false', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is false, but R is true', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Write the number of packets needed to make 1 kg using: (a) 250 g packets and (b) 100 g packets.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4 packets of 250 g; (b) 10 packets of 100 g.',
                'options' => [
                    ['(a) 4 packets, (b) 10 packets', true],
                    ['(a) 2 packets, (b) 5 packets', false],
                    ['(a) 4 packets, (b) 20 packets', false],
                    ['(a) 10 packets, (b) 4 packets', false],
                ],
            ],
            [
                'name' => 'Q22. Write the convenient unit (kg or g) for: (a) An eraser and (b) A wooden table.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Eraser: g (grams); (b) Wooden table: kg (kilograms).',
                'options' => [
                    ['(a) g (grams), (b) kg (kilograms)', true],
                    ['(a) kg (kilograms), (b) g (grams)', false],
                    ['(a) ml, (b) l', false],
                    ['(a) kg, (b) kg', false],
                ],
            ],
            [
                'name' => 'Q23. How many 10 ml dosing cups fill: (a) a 1 l bottle and (b) a 250 ml glass?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1000 ÷ 10 = 100 cups; (b) 250 ÷ 10 = 25 cups.',
                'options' => [
                    ['(a) 100 cups, (b) 25 cups', true],
                    ['(a) 50 cups, (b) 25 cups', false],
                    ['(a) 100 cups, (b) 10 cups', false],
                    ['(a) 10 cups, (b) 5 cups', false],
                ],
            ],
            [
                'name' => 'Q24. How many 1 ml droppers fill: (a) a 10 ml dosing cup and (b) a 5 ml teaspoon?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 10 droppers; (b) 5 droppers.',
                'options' => [
                    ['(a) 10 droppers, (b) 5 droppers', true],
                    ['(a) 5 droppers, (b) 10 droppers', false],
                    ['(a) 20 droppers, (b) 10 droppers', false],
                    ['(a) 100 droppers, (b) 50 droppers', false],
                ],
            ],
            [
                'name' => 'Q25. Subtract 350 g from 1 kg and express the answer in grams.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1000 g − 350 g = 650 g.',
                'options' => [
                    ['650 g', true],
                    ['750 g', false],
                    ['550 g', false],
                    ['350 g', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Convert into millilitres: (a) 2 l 500 ml, (b) 1 l 750 ml, and (c) 5 l 100 ml.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2500 ml; (b) 1750 ml; (c) 5100 ml.',
                'options' => [
                    ['(a) 2500 ml, (b) 1750 ml, (c) 5100 ml', true],
                    ['(a) 2050 ml, (b) 1075 ml, (c) 5010 ml', false],
                    ['(a) 250 ml, (b) 175 ml, (c) 510 ml', false],
                    ['(a) 2500 ml, (b) 1250 ml, (c) 5500 ml', false],
                ],
            ],
            [
                'name' => 'Q27. A pan balance has 3 packets of 250 g tea leaves on the left pan and 1 kg of salt on the right pan. (a) What is the weight on the left pan? (b) Which side tilts down? (c) How many more grams are needed on the left pan to balance the scale?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3 × 250 g = 750 g. (b) Right pan (1000 g) tilts down. (c) 1000 − 750 = 250 g more needed.',
                'options' => [
                    ['(a) 750 g, (b) Right pan tilts down, (c) 250 g', true],
                    ['(a) 750 g, (b) Left pan tilts down, (c) 250 g', false],
                    ['(a) 500 g, (b) Right pan tilts down, (c) 500 g', false],
                    ['(a) 1000 g, (b) Both stay level, (c) 0 g', false],
                ],
            ],
            [
                'name' => 'Q28. Mr Krishna packages 1 l of perfumed oil into bottles. Find how many bottles each customer gets: (a) 500 ml bottles, (b) 200 ml bottles, and (c) 50 ml bottles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1000 ÷ 500 = 2; (b) 1000 ÷ 200 = 5; (c) 1000 ÷ 50 = 20.',
                'options' => [
                    ['(a) 2, (b) 5, (c) 20', true],
                    ['(a) 2, (b) 4, (c) 10', false],
                    ['(a) 4, (b) 5, (c) 20', false],
                    ['(a) 2, (b) 10, (c) 50', false],
                ],
            ],
            [
                'name' => 'Q29. Arrange these objects from lightest to heaviest using their estimated weights (page 121): A wooden chair (6–10 kg), A leaf (1–5 g), A tiger (150–300 kg), A pen (10–15 g).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From lightest to heaviest: A leaf, A pen, A wooden chair, A tiger.',
                'options' => [
                    ['A leaf, A pen, A wooden chair, A tiger', true],
                    ['A pen, A leaf, A wooden chair, A tiger', false],
                    ['A tiger, A wooden chair, A pen, A leaf', false],
                    ['A leaf, A wooden chair, A pen, A tiger', false],
                ],
            ],
            [
                'name' => 'Q30. A bottle holds 1 l 500 ml of water. If 250 ml is used to water a plant and 500 ml is used to wash hands, how much water is left in the bottle?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total used = 250 + 500 = 750 ml. Left = 1500 − 750 = 750 ml.',
                'options' => [
                    ['750 ml', true],
                    ['500 ml', false],
                    ['1000 ml (1 l)', false],
                    ['250 ml', false],
                ],
            ],
            [
                'name' => 'Q31. If 10 erasers weigh 100 g, find the weight of: (a) 1 eraser, (b) 5 erasers, and (c) 25 erasers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 100 ÷ 10 = 10 g; (b) 5 × 10 = 50 g; (c) 25 × 10 = 250 g.',
                'options' => [
                    ['(a) 10 g, (b) 50 g, (c) 250 g', true],
                    ['(a) 5 g, (b) 25 g, (c) 125 g', false],
                    ['(a) 10 g, (b) 100 g, (c) 500 g', false],
                    ['(a) 20 g, (b) 100 g, (c) 500 g', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Mr Shrinathan packs 2 kg of Kaju-katli for each of two orders: Order 1 in 500 g boxes and Order 2 in 250 g boxes. He also packs 1 kg in 100 g boxes and 1 kg in 50 g boxes. Find the number of boxes in each of the four orders.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Order 1: 2000 ÷ 500 = 4 boxes; Order 2: 2000 ÷ 250 = 8 boxes; Order 3: 1000 ÷ 100 = 10 boxes; Order 4: 1000 ÷ 50 = 20 boxes.',
                'options' => [
                    ['4, 8, 10, 20', true],
                    ['2, 4, 10, 20', false],
                    ['4, 8, 20, 40', false],
                    ['2, 8, 10, 25', false],
                ],
            ],
            [
                'name' => 'Q33. Find how many: (a) 500 ml bottles fill 2 l; (b) 250 ml bottles fill 2 l; (c) 100 ml bottles fill 1/2 l; (d) 10 ml dosing cups fill 250 ml; (e) 250 ml measures are in 750 ml.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2000 ÷ 500 = 4; (b) 2000 ÷ 250 = 8; (c) 500 ÷ 100 = 5; (d) 250 ÷ 10 = 25; (e) 750 ÷ 250 = 3.',
                'options' => [
                    ['(a) 4, (b) 8, (c) 5, (d) 25, (e) 3', true],
                    ['(a) 2, (b) 4, (c) 5, (d) 25, (e) 3', false],
                    ['(a) 4, (b) 8, (c) 10, (d) 50, (e) 3', false],
                    ['(a) 4, (b) 6, (c) 5, (d) 20, (e) 4', false],
                ],
            ],
            [
                'name' => 'Q34. A shopkeeper weighs groceries on a balance: 2 kg rice, 1 kg 500 g sugar, 750 g daal, and 250 g jeera. (a) Find the total weight of all four items in grams and in kg/g. (b) How much heavier is the rice than the daal?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2000 + 1500 + 750 + 250 = 4500 g = 4 kg 500 g. (b) 2000 − 750 = 1250 g = 1 kg 250 g.',
                'options' => [
                    ['(a) 4500 g (4 kg 500 g), (b) 1250 g (1 kg 250 g)', true],
                    ['(a) 4250 g (4 kg 250 g), (b) 1250 g (1 kg 250 g)', false],
                    ['(a) 4500 g (4 kg 500 g), (b) 1500 g (1 kg 500 g)', false],
                    ['(a) 5000 g (5 kg), (b) 750 g', false],
                ],
            ],
            [
                'name' => 'Q35. A leaking tap wastes 75 ml of water in 1 hour. (a) How much water is wasted in 4 hours? (b) How much water is wasted in 12 hours? (c) How much water is wasted in 1 day (24 hours) in ml and in litres/ml?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 4 × 75 = 300 ml. (b) 12 × 75 = 900 ml. (c) 24 × 75 = 1800 ml = 1 l 800 ml.',
                'options' => [
                    ['(a) 300 ml, (b) 900 ml, (c) 1800 ml (1 l 800 ml)', true],
                    ['(a) 300 ml, (b) 800 ml, (c) 1600 ml (1 l 600 ml)', false],
                    ['(a) 250 ml, (b) 900 ml, (c) 1800 ml (1 l 800 ml)', false],
                    ['(a) 300 ml, (b) 900 ml, (c) 2400 ml (2 l 400 ml)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Vegetable Market Pumpkin): At the vegetable market, two half pumpkins balance each other, and a whole pumpkin weighs 1 kg. Answer: (i) What is the weight of each half pumpkin in grams? (ii) How many 250 g weights are needed to balance one half pumpkin? (iii) What is the total weight of 3 such whole pumpkins?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Half of 1000 g = 500 g. (ii) 500 ÷ 250 = 2 weights. (iii) 3 × 1 kg = 3 kg.',
                'options' => [
                    ['(i) 500 g, (ii) 2 weights, (iii) 3 kg', true],
                    ['(i) 250 g, (ii) 1 weight, (iii) 3 kg', false],
                    ['(i) 500 g, (ii) 4 weights, (iii) 3 kg', false],
                    ['(i) 500 g, (ii) 2 weights, (iii) 1 kg 500 g', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Oil Shop Festival Orders): During a festival, Mr Krishna packs 1 l of perfumed oil for Ms Naini in 100 ml bottles and 1 l for Mr Muthukumar in 200 ml bottles. Answer: (i) How many bottles does Ms Naini get? (ii) How many bottles does Mr Muthukumar get? (iii) If both orders are doubled to 2 l each, how many bottles will they get together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1000 ÷ 100 = 10 bottles. (ii) 1000 ÷ 200 = 5 bottles. (iii) Doubled: 20 + 10 = 30 bottles.',
                'options' => [
                    ['(i) 10 bottles, (ii) 5 bottles, (iii) 30 bottles', true],
                    ['(i) 10 bottles, (ii) 5 bottles, (iii) 15 bottles', false],
                    ['(i) 5 bottles, (ii) 10 bottles, (iii) 30 bottles', false],
                    ['(i) 20 bottles, (ii) 10 bottles, (iii) 60 bottles', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Weight & Capacity Quiz): A class compares weights and capacities: Mirabai Chanu lifted 202 kg, a 1 l water bottle weighs about 1 kg, and 1 l = 1000 ml. Answer: (i) How many 1 l water bottles weigh about the same as 15 kg (an empty gas cylinder)? (ii) How many 500 ml bottles make 1 l? (iii) How much more is 202 kg than 15 kg?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) About 15 bottles. (ii) 2 bottles. (iii) 202 − 15 = 187 kg.',
                'options' => [
                    ['(i) 15 bottles, (ii) 2 bottles, (iii) 187 kg', true],
                    ['(i) 10 bottles, (ii) 2 bottles, (iii) 187 kg', false],
                    ['(i) 15 bottles, (ii) 4 bottles, (iii) 197 kg', false],
                    ['(i) 15 bottles, (ii) 2 bottles, (iii) 177 kg', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weigh It, Pour It, Board Set-5', $questions);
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
