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

class Class5MathsChapter8WeightAndCapacityBoardSet4Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 8: Weight and Capacity', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q1. Which of the following weights from the "Check! Check!" activity is written with the correct unit?',
                'marks' => 1,
                'solution' => 'A refrigerator weighs around 50 kg, not 50 g; a sofa weighs around 30 kg, not 30 g; an iron almirah weighs around 40 kg, not 40 g. A bucket weighing 1 kg 800 g is realistic.',
                'options' => [
                    ['Bucket: 1 kg 800 g', true],
                    ['Refrigerator: 50 g', false],
                    ['Sofa: 30 g', false],
                    ['Iron Almirah: 40 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q2. How many grams are there in 25 kg?',
                'marks' => 1,
                'solution' => 'Since 1 kg = 1,000 g, 25 kg = 25 × 1,000 g = 25,000 g.',
                'options' => [
                    ['25,000 g', true],
                    ['2,500 g', false],
                    ['250 g', false],
                    ['2,50,000 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q3. Express 12,042 g in kilograms and grams.',
                'marks' => 1,
                'solution' => '12,042 g = 12,000 g + 42 g = 12 kg 42 g.',
                'options' => [
                    ['12 kg 42 g', true],
                    ['12 kg 420 g', false],
                    ['1 kg 242 g', false],
                    ['120 kg 42 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q4. At the picnic, which fruit weighed the least among Watermelon (3 kg), Mangoes (2 kg), Pineapple (1 kg 750 g), and Apples (1 kg 250 g)?',
                'marks' => 1,
                'solution' => 'Comparing the four weights: 1 kg 250 g < 1 kg 750 g < 2 kg < 3 kg. So Apples weighed the least.',
                'options' => [
                    ['Apples (1 kg 250 g)', true],
                    ['Pineapple (1 kg 750 g)', false],
                    ['Mangoes (2 kg)', false],
                    ['Watermelon (3 kg)', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q5. Which comparison is true?',
                'marks' => 1,
                'solution' => '900 g + 7,000 g = 7,900 g, and 7 kg + 900 g = 7,000 g + 900 g = 7,900 g. Both sides are equal.',
                'options' => [
                    ['900 g + 7,000 g = 7 kg + 900 g', true],
                    ['1 kg 600 g > 1,700 g', false],
                    ['1 kg 60 g > 1 kg 600 g', false],
                    ['4 kg 500 g > 5 kg 50 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q6. Convert 10 g 500 mg into milligrams.',
                'marks' => 1,
                'solution' => '1 g = 1,000 mg, so 10 g 500 mg = (10 × 1,000) mg + 500 mg = 10,500 mg.',
                'options' => [
                    ['10,500 mg', true],
                    ['1,500 mg', false],
                    ['10,050 mg', false],
                    ['1,05,000 mg', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q7. How many quintals make 1 tonne?',
                'marks' => 1,
                'solution' => '1 quintal = 100 kg and 1 tonne = 1,000 kg. Therefore, 1 tonne = 10 quintals.',
                'options' => [
                    ['10 quintals', true],
                    ['100 quintals', false],
                    ['5 quintals', false],
                    ['1,000 quintals', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q8. Express 9,000 kg in quintals.',
                'marks' => 1,
                'solution' => 'Since 100 kg = 1 quintal, 9,000 kg = 9,000 ÷ 100 = 90 quintals.',
                'options' => [
                    ['90 quintals', true],
                    ['9 quintals', false],
                    ['900 quintals', false],
                    ['9,000 quintals', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q9. An elephant weighs 5,000 kg. A blue whale weighs 40 times as much as the elephant. What is the weight of the blue whale?',
                'marks' => 1,
                'solution' => '5,000 kg × 40 = 2,00,000 kg.',
                'options' => [
                    ['2,00,000 kg', true],
                    ['20,000 kg', false],
                    ['40,000 kg', false],
                    ['2,000 kg', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q10. A 10 kg sack of sand loses 4 kg 500 g of sand through a hole. How much sand is left in the sack?',
                'marks' => 1,
                'solution' => '10 kg − 4 kg 500 g = 9 kg 1,000 g − 4 kg 500 g = 5 kg 500 g.',
                'options' => [
                    ['5 kg 500 g', true],
                    ['6 kg 500 g', false],
                    ['5 kg 50 g', false],
                    ['4 kg 500 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q11. Four sacks of potatoes each weigh 10 kg 500 g. What is their total weight?',
                'marks' => 1,
                'solution' => '4 × 10 kg 500 g = 40 kg + 2,000 g = 42 kg.',
                'options' => [
                    ['42 kg', true],
                    ['40 kg 500 g', false],
                    ['41 kg', false],
                    ['44 kg', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q12. If 5 kg of tomatoes cost ₹73, what is the cost of 10 kg of tomatoes?',
                'marks' => 1,
                'solution' => '10 kg is double of 5 kg, so the cost doubles: ₹73 × 2 = ₹146.',
                'options' => [
                    ['₹146', true],
                    ['₹136', false],
                    ['₹156', false],
                    ['₹730', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q13. Muskaan has a 3 l water container and refills it using a 500 ml bottle. How many refills are needed to fill the 3 l container?',
                'marks' => 1,
                'solution' => '3 l = 3,000 ml. Number of refills = 3,000 ml ÷ 500 ml = 6.',
                'options' => [
                    ['6 refills', true],
                    ['5 refills', false],
                    ['4 refills', false],
                    ['8 refills', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q14. Express 9 l 90 ml in millilitres.',
                'marks' => 1,
                'solution' => '1 l = 1,000 ml, so 9 l 90 ml = 9,000 ml + 90 ml = 9,090 ml.',
                'options' => [
                    ['9,090 ml', true],
                    ['9,900 ml', false],
                    ['990 ml', false],
                    ['90,090 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q15. Express 14,075 ml in litres and millilitres.',
                'marks' => 1,
                'solution' => '14,075 ml = 14,000 ml + 75 ml = 14 l 75 ml.',
                'options' => [
                    ['14 l 75 ml', true],
                    ['14 l 750 ml', false],
                    ['1 l 475 ml', false],
                    ['140 l 75 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q16. At Kiran Petrol Pump, a Bus filled 1,800 l and a Truck filled 1,500 l. How much more fuel did the Bus fill than the Truck?',
                'marks' => 1,
                'solution' => '1,800 l − 1,500 l = 300 l.',
                'options' => [
                    ['300 l', true],
                    ['200 l', false],
                    ['3,300 l', false],
                    ['400 l', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q17. Compare: 190 ml + 800 ml ___ 800 ml + 109 ml.',
                'marks' => 1,
                'solution' => '190 ml + 800 ml = 990 ml, while 800 ml + 109 ml = 909 ml. Since 990 ml > 909 ml, the correct symbol is >.',
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q18. A shopkeeper has 8 l 400 ml of cooking oil and pours it equally into 7 bottles. How much oil is in each bottle?',
                'marks' => 1,
                'solution' => '8 l 400 ml = 8,400 ml. 8,400 ml ÷ 7 = 1,200 ml = 1 l 200 ml.',
                'options' => [
                    ['1 l 200 ml', true],
                    ['1 l 400 ml', false],
                    ['1 l 20 ml', false],
                    ['2 l 100 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q19. Assertion (A): 4,080 g is equal to 4 kg 80 g. Reason (R): Since 1 kg = 1,000 g, 4,000 g equals 4 kg and the remaining 80 g stays as 80 g.',
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why 4,080 g = 4 kg 80 g.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q20. Assertion (A): Daisy says 1 l 400 ml equals 1,040 ml. Reason (R): 1 litre equals 1,000 millilitres, so 1 l 400 ml = 1,000 ml + 400 ml = 1,400 ml.',
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Mary is right with 1,400 ml, while Daisy wrote 1,040 ml incorrectly), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q21. Convert 7 kg 67 g and 8 kg 69 g into grams.',
                'marks' => 2,
                'solution' => '7 kg 67 g = 7,000 g + 67 g = 7,067 g. 8 kg 69 g = 8,000 g + 69 g = 8,069 g.',
                'options' => [
                    ['7,067 g and 8,069 g', true],
                    ['7,670 g and 8,690 g', false],
                    ['767 g and 869 g', false],
                    ['7,067 g and 8,690 g', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q22. Convert 4 g 100 mg into milligrams and compare 20 g with 200 mg.',
                'marks' => 2,
                'solution' => '4 g 100 mg = 4,000 mg + 100 mg = 4,100 mg. 20 g = 20,000 mg, so 20 g > 200 mg.',
                'options' => [
                    ['4,100 mg; 20 g > 200 mg', true],
                    ['410 mg; 20 g < 200 mg', false],
                    ['4,010 mg; 20 g = 200 mg', false],
                    ['4,100 mg; 20 g < 200 mg', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q23. Convert 5,000 kg into quintals and tonnes.',
                'marks' => 2,
                'solution' => '5,000 kg ÷ 100 = 50 quintals; 5,000 kg ÷ 1,000 = 5 tonnes.',
                'options' => [
                    ['50 quintals and 5 tonnes', true],
                    ['5 quintals and 50 tonnes', false],
                    ['500 quintals and 5 tonnes', false],
                    ['50 quintals and 50 tonnes', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q24. Find the difference between 2 kg 500 g and 1 kg 750 g.',
                'marks' => 2,
                'solution' => '2,500 g − 1,750 g = 750 g.',
                'options' => [
                    ['750 g', true],
                    ['1 kg 250 g', false],
                    ['250 g', false],
                    ['850 g', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q25. Convert 12,200 ml and 18,350 ml into litres and millilitres.',
                'marks' => 2,
                'solution' => '12,200 ml = 12 l 200 ml; 18,350 ml = 18 l 350 ml.',
                'options' => [
                    ['12 l 200 ml and 18 l 350 ml', true],
                    ['1 l 220 ml and 1 l 835 ml', false],
                    ['12 l 20 ml and 18 l 35 ml', false],
                    ['120 l 200 ml and 180 l 350 ml', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q26. Shamim writes 5 kg 50 g = 5,050 g, whereas Rehan writes 5 kg 50 g = 5,500 g. Who is correct? Explain and also express 10,760 g in kg and g.',
                'marks' => 3,
                'solution' => 'Shamim is correct because 5 kg = 5,000 g and 5,000 g + 50 g = 5,050 g (5,500 g is 5 kg 500 g). Also, 10,760 g = 10 kg 760 g.',
                'options' => [
                    ['Shamim is correct (5,050 g); 10,760 g = 10 kg 760 g', true],
                    ['Rehan is correct (5,500 g); 10,760 g = 10 kg 760 g', false],
                    ['Shamim is correct (5,050 g); 10,760 g = 107 kg 60 g', false],
                    ['Both are wrong; 5 kg 50 g = 550 g', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q27. A basket contains 5 kg 200 g of red onions, 8 kg 900 g of white onions, and 12 kg 600 g of shallots. Find the total weight of onions.',
                'marks' => 3,
                'solution' => 'Add kg: 5 + 8 + 12 = 25 kg. Add g: 200 + 900 + 600 = 1,700 g = 1 kg 700 g. Total = 25 kg + 1 kg 700 g = 26 kg 700 g.',
                'options' => [
                    ['26 kg 700 g', true],
                    ['25 kg 700 g', false],
                    ['27 kg 700 g', false],
                    ['26 kg 100 g', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q28. A sack had 9 kg 750 g of rice. After cooking, 3 kg 700 g of rice is left. How much rice was used?',
                'marks' => 3,
                'solution' => '9 kg 750 g − 3 kg 700 g = 6 kg 50 g.',
                'options' => [
                    ['6 kg 50 g', true],
                    ['6 kg 500 g', false],
                    ['5 kg 50 g', false],
                    ['13 kg 450 g', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q29. 4 kg 800 g of nuts are packed equally into 4 packets. What is the weight of each packet in kilograms and grams, and in grams?',
                'marks' => 3,
                'solution' => '4 kg 800 g = 4,800 g. 4,800 g ÷ 4 = 1,200 g = 1 kg 200 g.',
                'options' => [
                    ['1 kg 200 g (1,200 g)', true],
                    ['1 kg 400 g (1,400 g)', false],
                    ['1 kg 20 g (1,020 g)', false],
                    ['2 kg 200 g (2,200 g)', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q30. The milkman delivers 2 l to house A, 8 l to the Arora family, and 14 l to the Nair family, while Shrivastava receives 12,000 ml, Das 20,000 ml, and Rao 25,000 ml. Convert Arora and Nair into ml, and Das and Rao into l.',
                'marks' => 3,
                'solution' => 'Arora: 8 l = 8,000 ml; Nair: 14 l = 14,000 ml. Das: 20,000 ml = 20 l; Rao: 25,000 ml = 25 l.',
                'options' => [
                    ['Arora 8,000 ml, Nair 14,000 ml; Das 20 l, Rao 25 l', true],
                    ['Arora 800 ml, Nair 1,400 ml; Das 2 l, Rao 2.5 l', false],
                    ['Arora 8,000 ml, Nair 14,000 ml; Das 200 l, Rao 250 l', false],
                    ['Arora 80,000 ml, Nair 14,000 ml; Das 20 l, Rao 25 l', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q31. Riya drank 4,000 ml of water in a day and Aarav drank 2,250 ml. Who drank more water and by how much (in l and ml)?',
                'marks' => 3,
                'solution' => '4,000 ml − 2,250 ml = 1,750 ml = 1 l 750 ml. Riya drank 1 l 750 ml more.',
                'options' => [
                    ['Riya drank more by 1 l 750 ml', true],
                    ['Aarav drank more by 1 l 750 ml', false],
                    ['Riya drank more by 2 l 250 ml', false],
                    ['Riya drank more by 1 l 250 ml', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q32. A Gurdwara kitchen starts with 65 kg of atta. It uses 42 kg 275 g for langar and later receives a donation of 52 kg 500 g. How much atta is in the kitchen now?',
                'marks' => 5,
                'solution' => 'Remaining after langar: 65 kg − 42 kg 275 g = 64 kg 1,000 g − 42 kg 275 g = 22 kg 725 g. After donation: 22 kg 725 g + 52 kg 500 g = 74 kg 1,225 g = 75 kg 225 g.',
                'options' => [
                    ['75 kg 225 g', true],
                    ['74 kg 225 g', false],
                    ['75 kg 725 g', false],
                    ['22 kg 725 g', false],
                ],
            ],
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q33. A king gives gold equal to one-tenth of an elephant’s weight. When the elephant weighed 800 kg, how much gold was given? When the elephant later weighed 780 kg, how much gold was given? How much did the king gain (save) in gold?',
                'marks' => 5,
                'solution' => 'At 800 kg: 800 ÷ 10 = 80 kg of gold. At 780 kg: 780 ÷ 10 = 78 kg of gold. Gain = 80 kg − 78 kg = 2 kg.',
                'options' => [
                    ['80 kg initially, 78 kg later; gain = 2 kg', true],
                    ['80 kg initially, 78 kg later; gain = 20 kg', false],
                    ['8 kg initially, 7.8 kg later; gain = 2 kg', false],
                    ['800 kg initially, 780 kg later; gain = 20 kg', false],
                ],
            ],
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q34. Nitesh sells scrap: 16 kg newspaper at ₹8 per kg, 20 kg iron at ₹200 per 10 kg, and 10 kg plastic at ₹30 per 5 kg. Find the amount earned from each item and his total earnings.',
                'marks' => 5,
                'solution' => 'Newspaper: 16 × ₹8 = ₹128. Iron: 20 kg ÷ 10 kg = 2 lots → 2 × ₹200 = ₹400. Plastic: 10 kg ÷ 5 kg = 2 lots → 2 × ₹30 = ₹60. Total = ₹128 + ₹400 + ₹60 = ₹588.',
                'options' => [
                    ['Newspaper ₹128, Iron ₹400, Plastic ₹60; Total ₹588', true],
                    ['Newspaper ₹128, Iron ₹200, Plastic ₹30; Total ₹358', false],
                    ['Newspaper ₹136, Iron ₹400, Plastic ₹60; Total ₹596', false],
                    ['Newspaper ₹128, Iron ₹400, Plastic ₹300; Total ₹828', false],
                ],
            ],
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q35. A juice stall prepares 5 l of juice and serves it in 250 ml glasses at ₹25 per glass. How many glasses can be filled? If 10 glasses are left unsold, how much juice remains? How much money is earned if all glasses are sold?',
                'marks' => 5,
                'solution' => '5 l = 5,000 ml. Glasses = 5,000 ÷ 250 = 20 glasses. If 10 glasses are left: 10 × 250 ml = 2,500 ml = 2 l 500 ml. Earnings for all 20 glasses = 20 × ₹25 = ₹500.',
                'options' => [
                    ['20 glasses; 2 l 500 ml remaining; ₹500 earned', true],
                    ['20 glasses; 2 l remaining; ₹450 earned', false],
                    ['25 glasses; 2 l 500 ml remaining; ₹625 earned', false],
                    ['10 glasses; 2 l 500 ml remaining; ₹250 earned', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)',
                'description' => 'Q36. Case Study 1 (Monthly Grocery Bill): A family’s monthly grocery items cost: Rice ₹750, Flour ₹290, Sugar ₹225, Chana dal ₹252, Besan ₹240, and Jaggery ₹70. Answer: (i) Total cost of Rice and Flour, (ii) Total cost of Chana dal, Besan, and Jaggery, (iii) Overall total bill.',
                'marks' => 4,
                'solution' => '(i) ₹750 + ₹290 = ₹1,040. (ii) ₹252 + ₹240 + ₹70 = ₹562. (iii) ₹1,040 + ₹225 + ₹562 = ₹1,827.',
                'options' => [
                    ['(i) ₹1,040, (ii) ₹562, (iii) ₹1,827', true],
                    ['(i) ₹1,040, (ii) ₹492, (iii) ₹1,757', false],
                    ['(i) ₹940, (ii) ₹562, (iii) ₹1,727', false],
                    ['(i) ₹1,040, (ii) ₹562, (iii) ₹1,602', false],
                ],
            ],
            [
                'name' => 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)',
                'description' => 'Q37. Case Study 2 (Kiran Petrol Pump): Fuel sold in a day: Truck 1,500 l, Bus 1,800 l, Car 500 l, Auto 96 l, Two-wheeler 125 l. Answer: (i) Vehicle type with highest fuel, (ii) Total fuel sold to Car, Auto, and Two-wheeler, (iii) Grand total fuel sold.',
                'marks' => 4,
                'solution' => '(i) Bus (1,800 l). (ii) 500 + 96 + 125 = 721 l. (iii) 1,500 + 1,800 + 721 = 4,021 l.',
                'options' => [
                    ['(i) Bus, (ii) 721 l, (iii) 4,021 l', true],
                    ['(i) Truck, (ii) 721 l, (iii) 4,021 l', false],
                    ['(i) Bus, (ii) 621 l, (iii) 3,921 l', false],
                    ['(i) Bus, (ii) 721 l, (iii) 4,121 l', false],
                ],
            ],
            [
                'name' => 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)',
                'description' => 'Q38. Case Study 3 (Sam and Tina’s Car Fuel): Sam’s car tank holds 9 l when full. During a trip, Sam refuels twice, buying 2 l 500 ml and 2 l 800 ml to fill the tank completely. Answer: (i) Total fuel bought, (ii) Fuel already in the tank before refuelling, (iii) Express the fuel already in the tank in ml.',
                'marks' => 4,
                'solution' => '(i) 2 l 500 ml + 2 l 800 ml = 5 l 300 ml. (ii) 9 l − 5 l 300 ml = 3 l 700 ml. (iii) 3 l 700 ml = 3,700 ml.',
                'options' => [
                    ['(i) 5 l 300 ml, (ii) 3 l 700 ml, (iii) 3,700 ml', true],
                    ['(i) 4 l 300 ml, (ii) 4 l 700 ml, (iii) 4,700 ml', false],
                    ['(i) 5 l 300 ml, (ii) 3 l 300 ml, (iii) 3,300 ml', false],
                    ['(i) 5 l 800 ml, (ii) 3 l 200 ml, (iii) 3,200 ml', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weight and Capacity, Board Set-4', $questions);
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
                    ['name' => $qData['description'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['name'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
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
