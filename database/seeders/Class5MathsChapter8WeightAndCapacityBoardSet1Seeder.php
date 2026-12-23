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

class Class5MathsChapter8WeightAndCapacityBoardSet1Seeder extends Seeder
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

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S1] Q1. Which of Anu’s recorded weights on page 104 is CORRECT?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Iron Almirah – 40 g', false],
                    ['Sofa – 30 g', false],
                    ['Water Bottle – 650 g', true],
                    ['Refrigerator – 50 g', false],
                ],
                'solution' => "Step 1: A water bottle weighs around 650 g, whereas an almirah, sofa, and refrigerator weigh in kg, not g.\nAnswer: Water Bottle – 650 g",
            ],
            [
                'name' => '[Board S1] Q2. Shrenu needs 3 kg 500 g of flour. What should her gram-only kitchen scale show?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['350 g', false],
                    ['3,050 g', false],
                    ['3,500 g', true],
                    ['35,000 g', false],
                ],
                'solution' => "Step 1: 3 kg = 3,000 g, so 3 kg 500 g = 3,500 g.\nAnswer: 3,500 g",
            ],
            [
                'name' => '[Board S1] Q3. Shamim says 5 kg 50 g = 5,050 g, while Rehan says 5,500 g. Who is right?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rehan', false],
                    ['Shamim', true],
                    ['Both are right', false],
                    ['Neither is right', false],
                ],
                'solution' => "Step 1: 5 kg = 5,000 g, plus 50 g = 5,050 g (5,500 g would be 5 kg 500 g).\nAnswer: Shamim",
            ],
            [
                'name' => '[Board S1] Q4. Convert 7 kg 67 g into grams.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['767 g', false],
                    ['7,067 g', true],
                    ['7,670 g', false],
                    ['70,067 g', false],
                ],
                'solution' => "Step 1: 7,000 g + 67 g = 7,067 g.\nAnswer: 7,067 g",
            ],
            [
                'name' => '[Board S1] Q5. Compare: 1 kg 600 g ___ 1,700 g.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['>', false],
                    ['<', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 1,600 g < 1,700 g.\nAnswer: <",
            ],
            [
                'name' => '[Board S1] Q6. How many milligrams (mg) make 1 gram (g)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 mg', false],
                    ['100 mg', false],
                    ['1,000 mg', true],
                    ['10,000 mg', false],
                ],
                'solution' => "Step 1: 1 g = 1,000 mg.\nAnswer: 1,000 mg",
            ],
            [
                'name' => '[Board S1] Q7. A goldsmith made an ornament weighing 10 g 500 mg. What is its weight in milligrams?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,050 mg', false],
                    ['10,500 mg', true],
                    ['10,050 mg', false],
                    ['1,500 mg', false],
                ],
                'solution' => "Step 1: 10 × 1,000 + 500 = 10,500 mg.\nAnswer: 10,500 mg",
            ],
            [
                'name' => '[Board S1] Q8. How many kilograms equal 1 quintal, and how many quintals equal 1 tonne?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 kg = 1 quintal; 100 quintals = 1 tonne', false],
                    ['100 kg = 1 quintal; 10 quintals = 1 tonne', true],
                    ['1,000 kg = 1 quintal; 10 quintals = 1 tonne', false],
                    ['100 kg = 1 quintal; 100 quintals = 1 tonne', false],
                ],
                'solution' => "Step 1: 100 kg = 1 quintal and 10 quintals = 1 tonne (1,000 kg).\nAnswer: 100 kg = 1 quintal; 10 quintals = 1 tonne",
            ],
            [
                'name' => '[Board S1] Q9. On page 109, a king donates wheat equal to 10 times his weight. If he donates 800 kg this birthday, what is his current weight?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['78 kg', false],
                    ['80 kg', true],
                    ['800 kg', false],
                    ['8,000 kg', false],
                ],
                'solution' => "Step 1: 800 ÷ 10 = 80 kg.\nAnswer: 80 kg",
            ],
            [
                'name' => '[Board S1] Q10. Rathna bought 2 kg 500 g rice for daily use and 1 kg 750 g for Pongal. How much total rice did she buy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 kg 250 g', false],
                    ['4 kg 250 g', true],
                    ['4 kg 500 g', false],
                    ['3 kg 750 g', false],
                ],
                'solution' => "Step 1: 2,500 g + 1,750 g = 4,250 g = 4 kg 250 g.\nAnswer: 4 kg 250 g",
            ],
            [
                'name' => '[Board S1] Q11. A farmer has 4 sacks of potatoes, each weighing 10 kg 500 g. What is their total weight?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 kg 500 g', false],
                    ['42 kg', true],
                    ['41 kg', false],
                    ['44 kg', false],
                ],
                'solution' => "Step 1: 4 × 10 kg + 4 × 500 g = 40 kg + 2,000 g = 42 kg.\nAnswer: 42 kg",
            ],
            [
                'name' => '[Board S1] Q12. A box of nuts weighing 4 kg 800 g is divided equally into 4 smaller boxes. What is the weight of each small box in grams?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,020 g', false],
                    ['1,200 g', true],
                    ['1,400 g', false],
                    ['800 g', false],
                ],
                'solution' => "Step 1: 4,800 g ÷ 4 = 1,200 g.\nAnswer: 1,200 g",
            ],
            [
                'name' => '[Board S1] Q13. 5 kg of tomatoes cost ₹73. How much will 10 kg of tomatoes cost?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹143', false],
                    ['₹146', true],
                    ['₹156', false],
                    ['₹730', false],
                ],
                'solution' => "Step 1: 10 kg is double 5 kg → 2 × ₹73 = ₹146.\nAnswer: ₹146",
            ],
            [
                'name' => '[Board S1] Q14. Ramiz brings a 500 ml bottle and drinks two full bottles at school. How much water does he drink?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['500 ml', false],
                    ['1,000 ml (1 l)', true],
                    ['2 l', false],
                    ['250 ml', false],
                ],
                'solution' => "Step 1: 500 ml + 500 ml = 1,000 ml = 1 l.\nAnswer: 1,000 ml (1 l)",
            ],
            [
                'name' => '[Board S1] Q15. Muskaan drinks 3 l of water in a day. How many times would she need to refill a 500 ml bottle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 times', false],
                    ['5 times', false],
                    ['6 times', true],
                    ['8 times', false],
                ],
                'solution' => "Step 1: 3 l = 3,000 ml; 3,000 ÷ 500 = 6 times.\nAnswer: 6 times",
            ],
            [
                'name' => '[Board S1] Q16. Convert 3 l 8 ml into millilitres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['308 ml', false],
                    ['3,008 ml', true],
                    ['3,080 ml', false],
                    ['3,800 ml', false],
                ],
                'solution' => "Step 1: 3 × 1,000 + 8 = 3,008 ml.\nAnswer: 3,008 ml",
            ],
            [
                'name' => '[Board S1] Q17. In a factory, 8 l 400 ml of oil is poured equally into 7 containers. How much oil does each container hold?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 l 20 ml', false],
                    ['1 l 200 ml', true],
                    ['1 l 400 ml', false],
                    ['1 l 700 ml', false],
                ],
                'solution' => "Step 1: 8,400 ml ÷ 7 = 1,200 ml = 1 l 200 ml.\nAnswer: 1 l 200 ml",
            ],
            [
                'name' => '[Board S1] Q18. One container holds 1 l 75 ml of buttermilk. How much buttermilk is in 8 such containers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 l 75 ml', false],
                    ['8 l 600 ml', true],
                    ['8 l 750 ml', false],
                    ['9 l 600 ml', false],
                ],
                'solution' => "Step 1: 8 × 1 l + 8 × 75 ml = 8 l + 600 ml = 8 l 600 ml.\nAnswer: 8 l 600 ml",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): Mary is right that 1 l 400 ml = 1,400 ml (and Daisy’s 1,040 ml is wrong).\nReason (R): 1 l = 1,000 ml, so adding 400 ml gives 1,000 + 400 = 1,400 ml.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1 l 400 ml = 1,400 ml (1,040 ml is 1 l 40 ml).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): A bucket can hold a maximum of 20 ml of water is an incorrect statement.\nReason (R): A bucket holds a large volume measured in litres (e.g., 20 l), not 20 ml.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 20 ml is a couple of spoons, whereas a bucket holds about 20 litres.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Convert: (a) 10,760 g into kg and g; and (b) 4,080 g into kg and g.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10 kg 760 g; (b) 4 kg 80 g', true],
                    ['(a) 1 kg 760 g; (b) 4 kg 800 g', false],
                    ['(a) 10 kg 76 g; (b) 40 kg 80 g', false],
                    ['(a) 107 kg 60 g; (b) 4 kg 80 g', false],
                ],
                'solution' => "Step 1: 10,760 g = 10 kg 760 g; 4,080 g = 4 kg 80 g.\nAnswer: (a) 10 kg 760 g; (b) 4 kg 80 g",
            ],
            [
                'name' => '[Board S1] Q22. An ornament weighs 4 g 100 mg, and a sugar sachet weighs 5 g. Convert both into milligrams.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4,100 mg and 5,000 mg', true],
                    ['410 mg and 500 mg', false],
                    ['4,010 mg and 5,000 mg', false],
                    ['4,100 mg and 50,000 mg', false],
                ],
                'solution' => "Step 1: 4 g 100 mg = 4,100 mg; 5 g = 5,000 mg.\nAnswer: 4,100 mg and 5,000 mg",
            ],
            [
                'name' => '[Board S1] Q23. Fill in the blanks: (a) 5,000 kg = ___ quintals = ___ tonnes; (b) 9,000 kg = ___ quintals.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 50 quintals, 5 tonnes; (b) 90 quintals', true],
                    ['(a) 5 quintals, 50 tonnes; (b) 9 quintals', false],
                    ['(a) 500 quintals, 5 tonnes; (b) 900 quintals', false],
                    ['(a) 50 quintals, 50 tonnes; (b) 90 quintals', false],
                ],
                'solution' => "Step 1: Divide kg by 100 for quintals and by 1,000 for tonnes.\nAnswer: (a) 50 quintals, 5 tonnes; (b) 90 quintals",
            ],
            [
                'name' => '[Board S1] Q24. 4 people need 500 g of rice for a meal. How much rice is needed for 8 people?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1,000 g (or 1 kg)', true],
                    ['250 g', false],
                    ['1,500 g', false],
                    ['2,000 g', false],
                ],
                'solution' => "Step 1: 8 people is 2 × 4 people → 2 × 500 g = 1,000 g (1 kg).\nAnswer: 1,000 g (or 1 kg)",
            ],
            [
                'name' => '[Board S1] Q25. Convert: (a) 9 l 90 ml into ml; and (b) 14,075 ml into l and ml.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 9,090 ml; (b) 14 l 75 ml', true],
                    ['(a) 9,900 ml; (b) 14 l 750 ml', false],
                    ['(a) 990 ml; (b) 1 kg 4,075 ml', false],
                    ['(a) 9,090 ml; (b) 1 l 475 ml', false],
                ],
                'solution' => "Step 1: 9×1,000 + 90 = 9,090 ml; 14,075 ml = 14 l 75 ml.\nAnswer: (a) 9,090 ml; (b) 14 l 75 ml",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Answer Harpreet’s picnic fruit questions (page 107): Watermelon (3 kg), Pineapple (1 kg 750 g), Apples (1 kg 250 g), Mangoes (2 kg). Find: (a) highest weight; (b) least weight; and (c) descending order.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Watermelon; (b) Apples; (c) Watermelon > Mangoes > Pineapple > Apples', true],
                    ['(a) Watermelon; (b) Pineapple; (c) Watermelon > Pineapple > Mangoes > Apples', false],
                    ['(a) Mangoes; (b) Apples; (c) Mangoes > Watermelon > Pineapple > Apples', false],
                    ['(a) Watermelon; (b) Apples; (c) Apples < Pineapple < Mangoes < Watermelon', false],
                ],
                'solution' => "Step 1: 3,000 g > 2,000 g > 1,750 g > 1,250 g.\nAnswer: (a) Watermelon; (b) Apples; (c) Watermelon > Mangoes > Pineapple > Apples",
            ],
            [
                'name' => '[Board S1] Q27. Solve Let Us Do Q1–Q3 on page 111: (a) onions 5 kg 200 g + 8 kg 900 g + 12 kg 600 g; (b) apples 2 kg 100 g + 3 kg 950 g; and (c) sand left from 10 kg after using 4 kg 500 g.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 26 kg 700 g; (b) 6 kg 50 g; (c) 5 kg 500 g', true],
                    ['(a) 25 kg 700 g; (b) 5 kg 50 g; (c) 6 kg 500 g', false],
                    ['(a) 26 kg 700 g; (b) 6 kg 500 g; (c) 5 kg 500 g', false],
                    ['(a) 27 kg 700 g; (b) 6 kg 50 g; (c) 4 kg 500 g', false],
                ],
                'solution' => "Step 1: 26,700 g; 6,050 g; 5,500 g.\nAnswer: (a) 26 kg 700 g; (b) 6 kg 50 g; (c) 5 kg 500 g",
            ],
            [
                'name' => '[Board S1] Q28. Nitesh the scrap dealer bought: (a) 16 kg newspaper at ₹8/kg; (b) 20 kg iron at ₹200 per 10 kg; and (c) 10 kg plastic at ₹30 per 5 kg. Find each amount paid.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) ₹128; (b) ₹400; (c) ₹60', true],
                    ['(a) ₹128; (b) ₹200; (c) ₹30', false],
                    ['(a) ₹118; (b) ₹400; (c) ₹90', false],
                    ['(a) ₹128; (b) ₹4,000; (c) ₹300', false],
                ],
                'solution' => "Step 1: 16×8=₹128; 2×200=₹400; 2×30=₹60.\nAnswer: (a) ₹128; (b) ₹400; (c) ₹60",
            ],
            [
                'name' => '[Board S1] Q29. Complete Khayal chacha’s weekly milk delivery table (page 114): Arora’s (8 l), Nair’s (14 l), Shrivastava’s (12,000 ml), Das’s (20,000 ml), Rao’s (25,000 ml).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Arora’s 8,000 ml; Nair’s 14,000 ml; Shrivastava’s 12 l; Das’s 20 l; Rao’s 25 l', true],
                    ['Arora’s 800 ml; Nair’s 1,400 ml; Shrivastava’s 1.2 l; Das’s 2 l; Rao’s 2.5 l', false],
                    ['Arora’s 8,000 ml; Nair’s 14,000 ml; Shrivastava’s 120 l; Das’s 200 l; Rao’s 250 l', false],
                    ['Arora’s 80,000 ml; Nair’s 14,000 ml; Shrivastava’s 12 l; Das’s 20 l; Rao’s 25 l', false],
                ],
                'solution' => "Step 1: 1 l = 1,000 ml.\nAnswer: Arora’s 8,000 ml; Nair’s 14,000 ml; Shrivastava’s 12 l; Das’s 20 l; Rao’s 25 l",
            ],
            [
                'name' => '[Board S1] Q30. Sam and Tina fill petrol (pages 116–117): Tina bought 2 l 500 ml, and Sam bought 2 l 800 ml more than Tina. After refuelling, Sam’s gauge reads 9 l. How much did Sam buy, and how much was in his tank before?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sam bought 5 l 300 ml; before refuelling he had 3 l 700 ml', true],
                    ['Sam bought 4 l 300 ml; before refuelling he had 4 l 700 ml', false],
                    ['Sam bought 5 l 300 ml; before refuelling he had 4 l 300 ml', false],
                    ['Sam bought 5 l 800 ml; before refuelling he had 3 l 200 ml', false],
                ],
                'solution' => "Step 1: 2 l 500 ml + 2 l 800 ml = 5 l 300 ml.\nStep 2: 9 l − 5 l 300 ml = 3 l 700 ml.\nAnswer: Sam bought 5 l 300 ml; before refuelling he had 3 l 700 ml",
            ],
            [
                'name' => '[Board S1] Q31. Riya fills one 2 l bottle and four 500 ml bottles; Aarav fills three 750 ml bottles (page 118 Q1). Who filled more water and by how much?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Riya filled 1 l 750 ml (1,750 ml) more than Aarav', true],
                    ['Aarav filled 250 ml more than Riya', false],
                    ['Riya filled 2 l 750 ml more than Aarav', false],
                    ['Both filled the same amount', false],
                ],
                'solution' => "Step 1: Riya = 2,000 + 2,000 = 4,000 ml; Aarav = 2,250 ml.\nStep 2: 4,000 − 2,250 = 1,750 ml = 1 l 750 ml.\nAnswer: Riya filled 1 l 750 ml (1,750 ml) more than Aarav",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Calculate the total cost of all 6 grocery items in the table on page 112: Rice (12 kg 500 g @ ₹60/kg), Flour (7 kg 250 g @ ₹40/kg), Sugar (5 kg @ ₹45/kg), Chana dal (3 kg 600 g @ ₹70/kg), Besan (4 kg @ ₹60/kg), Jaggery (1 kg 400 g @ ₹50/kg).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Rice ₹750, Flour ₹290, Sugar ₹225, Chana dal ₹252, Besan ₹240, Jaggery ₹70', true],
                    ['Rice ₹720, Flour ₹280, Sugar ₹225, Chana dal ₹210, Besan ₹240, Jaggery ₹50', false],
                    ['Rice ₹750, Flour ₹290, Sugar ₹200, Chana dal ₹252, Besan ₹240, Jaggery ₹75', false],
                    ['Rice ₹780, Flour ₹300, Sugar ₹225, Chana dal ₹252, Besan ₹240, Jaggery ₹70', false],
                ],
                'solution' => "Step 1: 12.5×60=750; 7.25×40=290; 5×45=225; 3.6×70=252; 4×60=240; 1.4×50=70.\nAnswer: Rice ₹750, Flour ₹290, Sugar ₹225, Chana dal ₹252, Besan ₹240, Jaggery ₹70",
            ],
            [
                'name' => '[Board S1] Q33. Kiran’s petrol pump table (page 116 Q2): Truck (3 × 500 l), Bus (6 × 300 l), Car (10 × 50 l), Auto Rickshaw (12 × 8 l), Two-wheeler (25 × 5 l). Find: (a) fuel for each vehicle type; (b) how much more fuel for buses than trucks; and (c) total fuel filled that day.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1500, 1800, 500, 96, 125 l; (b) 300 l more; (c) 4,021 l', true],
                    ['(a) 1500, 1800, 500, 96, 125 l; (b) 200 l more; (c) 3,921 l', false],
                    ['(a) 1500, 1200, 500, 96, 125 l; (b) 300 l less; (c) 3,421 l', false],
                    ['(a) 1500, 1800, 500, 86, 125 l; (b) 300 l more; (c) 4,011 l', false],
                ],
                'solution' => "Step 1: 1,500 + 1,800 + 500 + 96 + 125 = 4,021 l; 1,800 − 1,500 = 300 l.\nAnswer: (a) 1500, 1800, 500, 96, 125 l; (b) 300 l more; (c) 4,021 l",
            ],
            [
                'name' => '[Board S1] Q34. Solve Let Us Do Q4–Q7 on page 111: (a) rice used from 9 kg 750 g leaving 3 kg 700 g; (b) supplies 17 kg 900 g + 12 kg 700 g; (c) books removed from 14 kg 750 g leaving 10 kg 500 g; and (d) Gurdwara flour: 65 kg − 42 kg 275 g + 52 kg 500 g.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6 kg 50 g; (b) 30 kg 600 g; (c) 4 kg 250 g; (d) 75 kg 225 g', true],
                    ['(a) 6 kg 500 g; (b) 29 kg 600 g; (c) 4 kg 250 g; (d) 74 kg 225 g', false],
                    ['(a) 6 kg 50 g; (b) 30 kg 600 g; (c) 4 kg 750 g; (d) 75 kg 725 g', false],
                    ['(a) 5 kg 50 g; (b) 30 kg 600 g; (c) 4 kg 250 g; (d) 75 kg 225 g', false],
                ],
                'solution' => "Step 1: 6,050 g; 30,600 g; 4,250 g; 75,225 g.\nAnswer: (a) 6 kg 50 g; (b) 30 kg 600 g; (c) 4 kg 250 g; (d) 75 kg 225 g",
            ],
            [
                'name' => '[Board S1] Q35. Compare all 6 pairs from page 107 Q2 using <, =, >: (a) 1 kg 600 g ___ 1,700 g; (b) 1 kg 600 g ___ 1 kg 60 g; (c) 10 kg 35 g ___ 10,035 g; (d) 1 kg 600 g ___ 2 kg 500 g; (e) 5 kg 50 g ___ 4 kg 500 g; (f) 900 g + 7,000 g ___ 7 kg + 900 g.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) < ; (b) > ; (c) = ; (d) < ; (e) > ; (f) =', true],
                    ['(a) > ; (b) > ; (c) = ; (d) < ; (e) > ; (f) =', false],
                    ['(a) < ; (b) < ; (c) < ; (d) < ; (e) > ; (f) =', false],
                    ['(a) < ; (b) > ; (c) = ; (d) > ; (e) < ; (f) >', false],
                ],
                'solution' => "Step 1: Convert each to grams and compare.\nAnswer: (a) < ; (b) > ; (c) = ; (d) < ; (e) > ; (f) =",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Orange Juice Vendor (Page 118 Q3):\nA juice vendor has a 5 l container of orange juice. Each glass holds 250 ml and sells for ₹25.\n(i) How many full glasses can he serve from 5 l, and how much juice is left after serving 10 glasses?\n(ii) How much money will he earn by selling all 5 l of juice?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 20 full glasses; 2 l 500 ml left after 10 glasses; (ii) ₹500', true],
                    ['(i) 10 full glasses; 2 l left; (ii) ₹250', false],
                    ['(i) 20 full glasses; 3 l left; (ii) ₹400', false],
                    ['(i) 25 full glasses; 2 l 500 ml left; (ii) ₹625', false],
                ],
                'solution' => "Step 1: 5,000 ÷ 250 = 20 glasses; after 10 glasses (2,500 ml), 2,500 ml = 2 l 500 ml left.\nStep 2: 20 × ₹25 = ₹500.\nAnswer: (i) 20 full glasses; 2 l 500 ml left after 10 glasses; (ii) ₹500",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Milk Bottle & Glasses (Page 118 Q2):\nA bottle of milk is poured equally into 8 glasses of 360 ml each, leaving 120 ml in the bottle.\n(i) What is the total capacity of 8 glasses, and how much milk was in the bottle initially?\n(ii) If 1 l of milk costs ₹40, how much will 3 l of milk cost?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2,880 ml (2 l 880 ml) and 3,000 ml (3 l) initially; (ii) ₹120', true],
                    ['(i) 2,880 ml and 2,760 ml initially; (ii) ₹120', false],
                    ['(i) 2,480 ml and 2,600 ml initially; (ii) ₹80', false],
                    ['(i) 2,880 ml and 3,000 ml initially; (ii) ₹160', false],
                ],
                'solution' => "Step 1: 8×360 = 2,880 ml; 2,880 + 120 = 3,000 ml = 3 l.\nStep 2: 3 × ₹40 = ₹120.\nAnswer: (i) 2,880 ml (2 l 880 ml) and 3,000 ml (3 l) initially; (ii) ₹120",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — King’s Weight & Whale (Page 109):\nA king donates wheat equal to 10 times his weight on his birthday: 780 kg last year and 800 kg this year.\n(i) What was his weight last year and this year?\n(ii) How much weight did he gain in a year?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 78 kg last year and 80 kg this year; (ii) 2 kg', true],
                    ['(i) 780 kg and 800 kg; (ii) 20 kg', false],
                    ['(i) 70 kg and 80 kg; (ii) 10 kg', false],
                    ['(i) 78 kg and 82 kg; (ii) 4 kg', false],
                ],
                'solution' => "Step 1: 780÷10 = 78 kg; 800÷10 = 80 kg.\nStep 2: 80 − 78 = 2 kg.\nAnswer: (i) 78 kg last year and 80 kg this year; (ii) 2 kg",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Weight and Capacity, Board Set-1',
            $questions
        );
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
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'type' => 1,
                    'duration' => 180,
                    'status' => 1,
                    'created_by' => $admin->id,
                    'total_mark' => 80,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1,
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
