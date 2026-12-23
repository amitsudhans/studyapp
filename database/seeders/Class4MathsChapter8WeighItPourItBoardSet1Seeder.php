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

class Class4MathsChapter8WeighItPourItBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. How many grams make 1 kilogram (1 kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 kilogram (1 kg) = 1000 grams (1000 g).',
                'options' => [
                    ['1000 g', true],
                    ['100 g', false],
                    ['500 g', false],
                    ['250 g', false],
                ],
            ],
            [
                'name' => 'Q2. How many 500 g packets of daal balance a 1 kg daal packet?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 g + 500 g = 1000 g = 1 kg, so 2 packets are needed.',
                'options' => [
                    ['2 packets', true],
                    ['4 packets', false],
                    ['5 packets', false],
                    ['10 packets', false],
                ],
            ],
            [
                'name' => 'Q3. What fraction of a kilogram is 250 g?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 packets of 250 g = 1000 g = 1 kg, so 250 g = 1/4 kg.',
                'options' => [
                    ['1/4 kg', true],
                    ['1/2 kg', false],
                    ['1/10 kg', false],
                    ['3/4 kg', false],
                ],
            ],
            [
                'name' => 'Q4. How many 100 g packets of almonds are needed to make 1 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 100 g = 1000 g = 1 kg.',
                'options' => [
                    ['10 packets', true],
                    ['5 packets', false],
                    ['2 packets', false],
                    ['20 packets', false],
                ],
            ],
            [
                'name' => 'Q5. How many 250 g daal packets will balance one 500 g daal packet?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '250 g + 250 g = 500 g, so 2 packets.',
                'options' => [
                    ['2 packets', true],
                    ['1 packet', false],
                    ['3 packets', false],
                    ['4 packets', false],
                ],
            ],
            [
                'name' => 'Q6. On a pan balance, the left pan has 6 soap bars of 200 g each and the right pan has a 1 kg salt packet. Which side will tilt down?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 200 g = 1200 g, which is heavier than 1 kg (1000 g), so the left pan tilts down.',
                'options' => [
                    ['Left pan (1200 g > 1000 g)', true],
                    ['Right pan (1000 g > 1200 g)', false],
                    ['Both pans stay level', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q7. Which unit is most convenient for measuring the weight of a wooden dining table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Heavy objects like a table are measured in kilograms (kg).',
                'options' => [
                    ['Kilograms (kg)', true],
                    ['Grams (g)', false],
                    ['Millilitres (ml)', false],
                    ['Litres (l)', false],
                ],
            ],
            [
                'name' => 'Q8. Each eraser weighs 10 g. How many erasers weigh the same as a 50 g Haldi packet?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 g ÷ 10 g = 5 erasers.',
                'options' => [
                    ['5 erasers', true],
                    ['10 erasers', false],
                    ['25 erasers', false],
                    ['50 erasers', false],
                ],
            ],
            [
                'name' => 'Q9. Mr Das wants 1 kg of Kaju-katli packed in boxes of 500 g each. How many boxes will he get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 g ÷ 500 g = 2 boxes.',
                'options' => [
                    ['2 boxes', true],
                    ['4 boxes', false],
                    ['10 boxes', false],
                    ['20 boxes', false],
                ],
            ],
            [
                'name' => 'Q10. What is the estimated weight of an empty gas cylinder (page 121)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In the matching activity on page 121, an empty gas cylinder is matched with 15 kg.',
                'options' => [
                    ['15 kg', true],
                    ['1 g to 5 g', false],
                    ['150 kg to 300 kg', false],
                    ['800 g to 1000 g', false],
                ],
            ],
            [
                'name' => 'Q11. Indian weightlifter Mirabai Chanu won the silver medal at the 2020 Tokyo Olympics in the Women\'s 49 kg event by lifting a total of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'According to page 122, Mirabai Chanu lifted a total of 202 kg.',
                'options' => [
                    ['202 kg', true],
                    ['49 kg', false],
                    ['102 kg', false],
                    ['250 kg', false],
                ],
            ],
            [
                'name' => 'Q12. How many millilitres (ml) make 1 litre (1 l)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 litre (1 l) = 1000 millilitres (1000 ml).',
                'options' => [
                    ['1000 ml', true],
                    ['100 ml', false],
                    ['500 ml', false],
                    ['250 ml', false],
                ],
            ],
            [
                'name' => 'Q13. How many 250 ml bottles will fill a 1 litre bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '250 ml + 250 ml + 250 ml + 250 ml = 1000 ml = 1 l (4 bottles).',
                'options' => [
                    ['4 bottles', true],
                    ['2 bottles', false],
                    ['5 bottles', false],
                    ['10 bottles', false],
                ],
            ],
            [
                'name' => 'Q14. How many 250 ml measures are there in 1/2 litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 litre = 500 ml, and 500 ml ÷ 250 ml = 2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q15. How many 10 ml dosing cups will fill a 100 ml bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ml ÷ 10 ml = 10 dosing cups.',
                'options' => [
                    ['10', true],
                    ['25', false],
                    ['50', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q16. Which liquid is typically used in a quantity of less than 1 ml at a time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 124 states: "Eye drops — Less than 1 ml at a time."',
                'options' => [
                    ['Eye drops', true],
                    ['Water for taking a shower', false],
                    ['Water for washing clothes', false],
                    ['Milk in a jug', false],
                ],
            ],
            [
                'name' => 'Q17. Mr Muthukumar asks for 1 l of perfumed oil in bottles of 200 ml each. How many bottles will he get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 200 ml = 5 bottles.',
                'options' => [
                    ['5 bottles', true],
                    ['2 bottles', false],
                    ['10 bottles', false],
                    ['20 bottles', false],
                ],
            ],
            [
                'name' => 'Q18. Which of the following is NOT one of the five milk measuring cans pictured on page 127?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The cans pictured on page 127 are 50 ml, 100 ml, 200 ml, 500 ml, and 1000 ml. 750 ml is not shown.',
                'options' => [
                    ['750 ml', true],
                    ['200 ml', false],
                    ['500 ml', false],
                    ['1000 ml', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 500 g is equal to 1/2 kg. Reason (R): Two packets of 500 g together weigh 1000 g, which is 1 kg.',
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
                'name' => 'Q20. Assertion (A): A 1 ml dropper takes 10 fills to fill a 10 ml dosing cup. Reason (R): 10 × 1 ml = 10 ml.',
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
                'name' => 'Q21. Arrange the five animals pictured on page 115 (Dog, Ant, Elephant, Squirrel, Giraffe) from heaviest to lightest.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'From heaviest to lightest: Elephant, Giraffe, Dog, Squirrel, Ant.',
                'options' => [
                    ['Elephant, Giraffe, Dog, Squirrel, Ant', true],
                    ['Giraffe, Elephant, Dog, Squirrel, Ant', false],
                    ['Elephant, Dog, Giraffe, Ant, Squirrel', false],
                    ['Ant, Squirrel, Dog, Giraffe, Elephant', false],
                ],
            ],
            [
                'name' => 'Q22. How many 1 kg packets are there in: (a) 10 kg and (b) 25 kg?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 10 packets of 1 kg; (b) 25 packets of 1 kg.',
                'options' => [
                    ['(a) 10 packets, (b) 25 packets', true],
                    ['(a) 100 packets, (b) 250 packets', false],
                    ['(a) 5 packets, (b) 50 packets', false],
                    ['(a) 20 packets, (b) 50 packets', false],
                ],
            ],
            [
                'name' => 'Q23. Fill in the blanks: (a) 250 g = ____ of 500 g; (b) 500 ml = ____ l.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 250 g = 1/2 of 500 g; (b) 500 ml = 1/2 l.',
                'options' => [
                    ['(a) 1/2, (b) 1/2', true],
                    ['(a) 2, (b) 1/4', false],
                    ['(a) 1/4, (b) 1/2', false],
                    ['(a) 1/2, (b) 2', false],
                ],
            ],
            [
                'name' => 'Q24. How many 10 ml dosing cups are needed to fill: (a) a 250 ml glass and (b) a 500 ml vessel?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 250 ÷ 10 = 25 cups; (b) 500 ÷ 10 = 50 cups.',
                'options' => [
                    ['(a) 25 cups, (b) 50 cups', true],
                    ['(a) 20 cups, (b) 40 cups', false],
                    ['(a) 10 cups, (b) 25 cups', false],
                    ['(a) 50 cups, (b) 100 cups', false],
                ],
            ],
            [
                'name' => 'Q25. Classify the following into objects conveniently measured in Kilograms or Grams: (a) Refrigerator, (b) Feather, (c) Baby, (d) Paperclip.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Kilograms: Refrigerator, Baby. Grams: Feather, Paperclip.',
                'options' => [
                    ['Kilograms: Refrigerator, Baby; Grams: Feather, Paperclip', true],
                    ['Kilograms: Feather, Baby; Grams: Refrigerator, Paperclip', false],
                    ['Kilograms: Refrigerator, Paperclip; Grams: Baby, Feather', false],
                    ['Kilograms: All four; Grams: None', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. If one eraser weighs 10 g, find how many erasers weigh the same as: (a) a 100 g soap bar, (b) 250 g sugar, and (c) 50 g Haldi packet.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 100 ÷ 10 = 10 erasers; (b) 250 ÷ 10 = 25 erasers; (c) 50 ÷ 10 = 5 erasers.',
                'options' => [
                    ['(a) 10 erasers, (b) 25 erasers, (c) 5 erasers', true],
                    ['(a) 100 erasers, (b) 25 erasers, (c) 5 erasers', false],
                    ['(a) 10 erasers, (b) 20 erasers, (c) 10 erasers', false],
                    ['(a) 5 erasers, (b) 25 erasers, (c) 10 erasers', false],
                ],
            ],
            [
                'name' => 'Q27. A pan balance has 3 packets of 250 g tea leaves on the left pan and a 1 kg salt packet on the right pan. Find the total weight on each pan and state which side tilts down.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Left pan = 3 × 250 g = 750 g. Right pan = 1 kg = 1000 g. Since 1000 g > 750 g, the right pan tilts down.',
                'options' => [
                    ['Left: 750 g, Right: 1000 g; Right pan tilts down', true],
                    ['Left: 750 g, Right: 1000 g; Left pan tilts down', false],
                    ['Left: 500 g, Right: 1000 g; Right pan tilts down', false],
                    ['Left: 1000 g, Right: 1000 g; Both stay level', false],
                ],
            ],
            [
                'name' => 'Q28. Find how many: (a) 250 ml are in 750 ml, (b) 100 ml are in 1/2 l, and (c) 100 ml are in 800 ml.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 750 ÷ 250 = 3; (b) 500 ÷ 100 = 5; (c) 800 ÷ 100 = 8.',
                'options' => [
                    ['(a) 3, (b) 5, (c) 8', true],
                    ['(a) 2, (b) 5, (c) 8', false],
                    ['(a) 3, (b) 10, (c) 8', false],
                    ['(a) 4, (b) 5, (c) 6', false],
                ],
            ],
            [
                'name' => 'Q29. Match the objects with their estimated weights from page 121: (a) A leaf, (b) A pen, (c) A wooden chair.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) A leaf: 1 g to 5 g; (b) A pen: 10 g to 15 g; (c) A wooden chair: 6 kg to 10 kg.',
                'options' => [
                    ['(a) 1 g to 5 g, (b) 10 g to 15 g, (c) 6 kg to 10 kg', true],
                    ['(a) 10 g to 15 g, (b) 1 g to 5 g, (c) 15 kg', false],
                    ['(a) 1 g to 5 g, (b) 800 g to 1000 g, (c) 3 kg to 5 kg', false],
                    ['(a) 15 kg, (b) 10 g to 15 g, (c) 150 kg to 300 kg', false],
                ],
            ],
            [
                'name' => 'Q30. How many 100 ml bottles are needed to fill: (a) a 1 l bottle, (b) a 500 ml bottle, and (c) a 2 l bottle?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1000 ÷ 100 = 10; (b) 500 ÷ 100 = 5; (c) 2000 ÷ 100 = 20.',
                'options' => [
                    ['(a) 10 bottles, (b) 5 bottles, (c) 20 bottles', true],
                    ['(a) 10 bottles, (b) 4 bottles, (c) 15 bottles', false],
                    ['(a) 5 bottles, (b) 2 bottles, (c) 10 bottles', false],
                    ['(a) 100 bottles, (b) 50 bottles, (c) 200 bottles', false],
                ],
            ],
            [
                'name' => 'Q31. A leaking tap drips slowly and wastes 50 ml of water in 1 hour. How much water is wasted in: (a) 10 hours and (b) 1 day (24 hours)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 10 × 50 ml = 500 ml (1/2 l); (b) 24 × 50 ml = 1200 ml (1 l 200 ml).',
                'options' => [
                    ['(a) 500 ml, (b) 1200 ml (1 l 200 ml)', true],
                    ['(a) 500 ml, (b) 1000 ml (1 l)', false],
                    ['(a) 250 ml, (b) 600 ml', false],
                    ['(a) 1000 ml, (b) 2400 ml', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Mr Shrinathan has orders for 1 kg of Kaju-katli in different sized boxes. Find the number of boxes needed for: (a) 500 g each (Mr Das), (b) 250 g each (Mrs Fernandes), (c) 100 g each (Mrs Khan), and (d) 50 g each (Mr Patel).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1 kg = 1000 g. (a) 1000 ÷ 500 = 2 boxes; (b) 1000 ÷ 250 = 4 boxes; (c) 1000 ÷ 100 = 10 boxes; (d) 1000 ÷ 50 = 20 boxes.',
                'options' => [
                    ['(a) 2, (b) 4, (c) 10, (d) 20', true],
                    ['(a) 2, (b) 5, (c) 10, (d) 25', false],
                    ['(a) 4, (b) 8, (c) 10, (d) 20', false],
                    ['(a) 2, (b) 4, (c) 20, (d) 50', false],
                ],
            ],
            [
                'name' => 'Q33. Mr Krishna packages 1 l of perfumed oil into smaller bottles for four customers. Find the number of bottles each gets: (a) Ms Shetty (500 ml each), (b) Mr Muthukumar (200 ml each), (c) Ms Naini (100 ml each), and (d) Ms Kannan (50 ml each).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1 l = 1000 ml. (a) 1000 ÷ 500 = 2; (b) 1000 ÷ 200 = 5; (c) 1000 ÷ 100 = 10; (d) 1000 ÷ 50 = 20.',
                'options' => [
                    ['(a) 2, (b) 5, (c) 10, (d) 20', true],
                    ['(a) 2, (b) 4, (c) 10, (d) 20', false],
                    ['(a) 5, (b) 2, (c) 10, (d) 25', false],
                    ['(a) 2, (b) 5, (c) 20, (d) 40', false],
                ],
            ],
            [
                'name' => 'Q34. Match each object from page 121 with its estimated weight: (a) A cat, (b) A tiger, (c) An elephant, (d) A 1 litre filled water bottle, (e) An empty gas cylinder.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Cat: 3 kg to 5 kg; (b) Tiger: 150 kg to 300 kg; (c) Elephant: More than 1000 kg; (d) 1 litre filled bottle: 800 g to 1000 g; (e) Empty gas cylinder: 15 kg.',
                'options' => [
                    ['Cat: 3–5 kg, Tiger: 150–300 kg, Elephant: >1000 kg, 1L bottle: 800–1000 g, Cylinder: 15 kg', true],
                    ['Cat: 6–10 kg, Tiger: 15 kg, Elephant: 150–300 kg, 1L bottle: 10–15 g, Cylinder: >1000 kg', false],
                    ['Cat: 3–5 kg, Tiger: >1000 kg, Elephant: 150–300 kg, 1L bottle: 800–1000 g, Cylinder: 15 kg', false],
                    ['Cat: 800–1000 g, Tiger: 150–300 kg, Elephant: >1000 kg, 1L bottle: 3–5 kg, Cylinder: 6–10 kg', false],
                ],
            ],
            [
                'name' => 'Q35. Taran and his sister lift four grocery packets (page 120): 10 kg wheat flour, 5 kg rice, 1 kg salt, and 500 g salt. (a) Find the total weight of all four packets in grams. (b) How much heavier is the wheat flour packet than the rice packet? (c) Which packet is the lightest?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 10,000 + 5,000 + 1,000 + 500 = 16,500 g (16 kg 500 g). (b) 10 kg − 5 kg = 5 kg. (c) 500 g salt packet.',
                'options' => [
                    ['(a) 16,500 g (16 kg 500 g), (b) 5 kg, (c) 500 g salt packet', true],
                    ['(a) 16,000 g (16 kg), (b) 5 kg, (c) 1 kg salt packet', false],
                    ['(a) 15,500 g (15 kg 500 g), (b) 4 kg, (c) 500 g salt packet', false],
                    ['(a) 16,500 g (16 kg 500 g), (b) 9 kg, (c) 5 kg rice packet', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Grocery Shop Balancing): A shopkeeper has packets of Sugar (500 g), Poha (500 g), Peanuts (250 g), Jeera (250 g), Kishmish (100 g), and Garam Masala (100 g). Answer: (i) What is the combined weight of Sugar (500 g) and Poha (500 g) in kg? (ii) How many 250 g Peanuts packets equal one 500 g Sugar packet? (iii) How many 100 g Kishmish packets equal 1 kg?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 500 g + 500 g = 1000 g = 1 kg. (ii) 500 ÷ 250 = 2 packets. (iii) 1000 ÷ 100 = 10 packets.',
                'options' => [
                    ['(i) 1 kg, (ii) 2 packets, (iii) 10 packets', true],
                    ['(i) 100 kg, (ii) 4 packets, (iii) 10 packets', false],
                    ['(i) 1 kg, (ii) 2 packets, (iii) 5 packets', false],
                    ['(i) 2 kg, (ii) 4 packets, (iii) 20 packets', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Filling a 1 Litre Bottle): Riya collects bottles of capacities 500 ml, 250 ml, 100 ml, and 10 ml to fill a 1 litre bottle. Answer: (i) How many 500 ml bottles fill a 1 l bottle? (ii) How many 10 ml dosing cups fill a 1 l bottle? (iii) If she pours one 500 ml bottle and one 250 ml bottle into the 1 l bottle, how many ml more are needed to fill it completely?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1000 ÷ 500 = 2 bottles. (ii) 1000 ÷ 10 = 100 dosing cups. (iii) 1000 − (500 + 250) = 250 ml.',
                'options' => [
                    ['(i) 2 bottles, (ii) 100 dosing cups, (iii) 250 ml', true],
                    ['(i) 4 bottles, (ii) 10 dosing cups, (iii) 250 ml', false],
                    ['(i) 2 bottles, (ii) 50 dosing cups, (iii) 500 ml', false],
                    ['(i) 2 bottles, (ii) 100 dosing cups, (iii) 750 ml', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Water Conservation): A water purifier tap drips and loses 100 ml of water every hour. Answer: (i) How much water is wasted in 5 hours? (ii) How much water is wasted in 1 day (24 hours) in litres and millilitres? (iii) How many litres are wasted in a week (7 days) if 2 l 400 ml are wasted per day?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 5 × 100 ml = 500 ml. (ii) 24 × 100 ml = 2400 ml = 2 l 400 ml. (iii) 7 × 2400 ml = 16,800 ml = 16 l 800 ml.',
                'options' => [
                    ['(i) 500 ml, (ii) 2 l 400 ml, (iii) 16 l 800 ml', true],
                    ['(i) 500 ml, (ii) 24 l, (iii) 168 l', false],
                    ['(i) 400 ml, (ii) 2 l 400 ml, (iii) 14 l 800 ml', false],
                    ['(i) 500 ml, (ii) 1 l 200 ml, (iii) 8 l 400 ml', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weigh It, Pour It, Board Set-1', $questions);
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
