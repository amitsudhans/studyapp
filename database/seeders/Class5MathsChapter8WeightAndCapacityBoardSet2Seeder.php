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

class Class5MathsChapter8WeightAndCapacityBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Which of Anu’s recorded weights on page 104 is INCORRECT because the unit should be kg instead of g?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bed – 60 kg', false],
                    ['Rice Bag – 5 kg', false],
                    ['Sofa – 30 g', true],
                    ['Water Bottle – 650 g', false],
                ],
                'solution' => "Step 1: A sofa weighs around 30 kg, not 30 g.\nAnswer: Sofa – 30 g",
            ],
            [
                'name' => '[Board S2] Q2. What is 2 kg 250 g of flour in grams?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['225 g', false],
                    ['2,025 g', false],
                    ['2,250 g', true],
                    ['22,500 g', false],
                ],
                'solution' => "Step 1: 2,000 g + 250 g = 2,250 g.\nAnswer: 2,250 g",
            ],
            [
                'name' => '[Board S2] Q3. Convert 8 kg 69 g into grams.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['869 g', false],
                    ['8,069 g', true],
                    ['8,690 g', false],
                    ['80,069 g', false],
                ],
                'solution' => "Step 1: 8,000 g + 69 g = 8,069 g.\nAnswer: 8,069 g",
            ],
            [
                'name' => '[Board S2] Q4. Convert 12,042 g into kg and g.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 kg 242 g', false],
                    ['12 kg 42 g', true],
                    ['12 kg 420 g', false],
                    ['120 kg 42 g', false],
                ],
                'solution' => "Step 1: 12,000 g + 42 g = 12 kg 42 g.\nAnswer: 12 kg 42 g",
            ],
            [
                'name' => '[Board S2] Q5. Compare: 10 kg 35 g ___ 10,035 g.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', false],
                    ['>', false],
                    ['=', true],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 10 kg 35 g = 10,035 g.\nAnswer: =",
            ],
            [
                'name' => '[Board S2] Q6. Ants typically weigh between:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 g and 5 g', false],
                    ['1 mg and 5 mg', true],
                    ['1 kg and 5 kg', false],
                    ['100 mg and 500 mg', false],
                ],
                'solution' => "Step 1: Page 108 states ants weigh between 1 mg and 5 mg.\nAnswer: 1 mg and 5 mg",
            ],
            [
                'name' => '[Board S2] Q7. An ornament weighs 4 g 100 mg. What is its weight in mg?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['410 mg', false],
                    ['4,010 mg', false],
                    ['4,100 mg', true],
                    ['41,000 mg', false],
                ],
                'solution' => "Step 1: 4,000 + 100 = 4,100 mg.\nAnswer: 4,100 mg",
            ],
            [
                'name' => '[Board S2] Q8. On page 109, an elephant weighs 5,000 kg and a blue whale weighs 40 times as much. What is the whale’s weight?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20,000 kg', false],
                    ['2,00,000 kg', true],
                    ['5,040 kg', false],
                    ['40,000 kg', false],
                ],
                'solution' => "Step 1: 5,000 × 40 = 2,00,000 kg.\nAnswer: 2,00,000 kg",
            ],
            [
                'name' => '[Board S2] Q9. How many kg equal 8 tonnes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['80 kg', false],
                    ['800 kg', false],
                    ['8,000 kg', true],
                    ['80,000 kg', false],
                ],
                'solution' => "Step 1: 1 tonne = 1,000 kg, so 8 tonnes = 8,000 kg.\nAnswer: 8,000 kg",
            ],
            [
                'name' => '[Board S2] Q10. Rathna bought 2 kg 500 g rice for daily use and 1 kg 750 g for Pongal. How much extra rice did she buy for daily use?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['250 g', false],
                    ['500 g', false],
                    ['750 g', true],
                    ['1 kg 250 g', false],
                ],
                'solution' => "Step 1: 2,500 g − 1,750 g = 750 g.\nAnswer: 750 g",
            ],
            [
                'name' => '[Board S2] Q11. 4 kg 500 g of sand is used from a 10 kg sack. How much sand is left?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 kg 500 g', false],
                    ['5 kg 500 g', true],
                    ['6 kg 500 g', false],
                    ['5 kg', false],
                ],
                'solution' => "Step 1: 10,000 g − 4,500 g = 5,500 g = 5 kg 500 g.\nAnswer: 5 kg 500 g",
            ],
            [
                'name' => '[Board S2] Q12. A rice sack weighs 9 kg 750 g. After some rice is used, it weighs 3 kg 700 g. How much rice was used?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 kg 50 g', true],
                    ['6 kg 500 g', false],
                    ['5 kg 50 g', false],
                    ['6 kg 750 g', false],
                ],
                'solution' => "Step 1: 9 kg 750 g − 3 kg 700 g = 6 kg 50 g.\nAnswer: 6 kg 50 g",
            ],
            [
                'name' => '[Board S2] Q13. In the grocery table (page 112), Rice costs ₹60 per kg. What is the cost of 12 kg 500 g of rice?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹720', false],
                    ['₹750', true],
                    ['₹780', false],
                    ['₹650', false],
                ],
                'solution' => "Step 1: 12×60 + 0.5×60 = 720 + 30 = ₹750.\nAnswer: ₹750",
            ],
            [
                'name' => '[Board S2] Q14. Dev’s family needs 1 l milk daily and 500 ml more on Sunday. How much milk do they need on Sunday?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,050 ml', false],
                    ['1,500 ml', true],
                    ['5,000 ml', false],
                    ['1,005 ml', false],
                ],
                'solution' => "Step 1: 1,000 ml + 500 ml = 1,500 ml.\nAnswer: 1,500 ml",
            ],
            [
                'name' => '[Board S2] Q15. Convert 12,200 ml into litres and millilitres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 l 220 ml', false],
                    ['12 l 200 ml', true],
                    ['122 l', false],
                    ['12 l 20 ml', false],
                ],
                'solution' => "Step 1: 12,000 ml + 200 ml = 12 l 200 ml.\nAnswer: 12 l 200 ml",
            ],
            [
                'name' => '[Board S2] Q16. Convert 8 l 86 ml into millilitres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['886 ml', false],
                    ['8,086 ml', true],
                    ['8,860 ml', false],
                    ['80,086 ml', false],
                ],
                'solution' => "Step 1: 8,000 + 86 = 8,086 ml.\nAnswer: 8,086 ml",
            ],
            [
                'name' => '[Board S2] Q17. Compare: 5 l 600 ml ___ 5,400 ml.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', false],
                    ['>', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 5,600 ml > 5,400 ml.\nAnswer: >",
            ],
            [
                'name' => '[Board S2] Q18. Tina bought 2 l 500 ml of petrol, and Sam bought 2 l 800 ml more than Tina. How much petrol did Sam buy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 l 300 ml', false],
                    ['5 l 300 ml', true],
                    ['5 l 800 ml', false],
                    ['4 l 800 ml', false],
                ],
                'solution' => "Step 1: 2,500 + 2,800 = 5,300 ml = 5 l 300 ml.\nAnswer: 5 l 300 ml",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 900 g + 7,000 g is equal to 7 kg + 900 g.\nReason (R): 7,000 g equals 7 kg, so both sides total 7,900 g.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 7 kg = 7,000 g.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): 2,010 mg is less than 2 g 100 mg.\nReason (R): 2 g 100 mg equals 2,100 mg, and 2,010 < 2,100.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 2 g 100 mg = 2,100 mg > 2,010 mg.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Convert: (a) 3 kg 300 g into g; and (b) 12,042 g into kg and g.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3,300 g; (b) 12 kg 42 g', true],
                    ['(a) 3,030 g; (b) 12 kg 420 g', false],
                    ['(a) 330 g; (b) 1 kg 2,042 g', false],
                    ['(a) 3,300 g; (b) 120 kg 42 g', false],
                ],
                'solution' => "Step 1: 3,300 g and 12 kg 42 g.\nAnswer: (a) 3,300 g; (b) 12 kg 42 g",
            ],
            [
                'name' => '[Board S2] Q22. Complete the mg–g double number line (page 108): 5 g = ___ mg, ___ g = 20,000 mg, 25 g = ___ mg, ___ g = 31,000 mg.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5,000 mg, 20 g, 25,000 mg, 31 g', true],
                    ['500 mg, 2 g, 2,500 mg, 31 g', false],
                    ['5,000 mg, 200 g, 25,000 mg, 310 g', false],
                    ['5,000 mg, 20 g, 2,500 mg, 31 g', false],
                ],
                'solution' => "Step 1: 1 g = 1,000 mg.\nAnswer: 5,000 mg, 20 g, 25,000 mg, 31 g",
            ],
            [
                'name' => '[Board S2] Q23. Compare using <, =, >: (a) 1 kg 600 g ___ 1 kg 60 g; (b) 5 kg 50 g ___ 4 kg 500 g.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) > ; (b) >', true],
                    ['(a) < ; (b) <', false],
                    ['(a) > ; (b) <', false],
                    ['(a) = ; (b) >', false],
                ],
                'solution' => "Step 1: 1,600 > 1,060; 5,050 > 4,500.\nAnswer: (a) > ; (b) >",
            ],
            [
                'name' => '[Board S2] Q24. Find: (a) 17 kg 900 g + 12 kg 700 g; and (b) 14 kg 750 g − 10 kg 500 g.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 30 kg 600 g; (b) 4 kg 250 g', true],
                    ['(a) 29 kg 600 g; (b) 4 kg 250 g', false],
                    ['(a) 30 kg 600 g; (b) 4 kg 750 g', false],
                    ['(a) 30 kg 200 g; (b) 3 kg 250 g', false],
                ],
                'solution' => "Step 1: 30,600 g = 30 kg 600 g; 4,250 g = 4 kg 250 g.\nAnswer: (a) 30 kg 600 g; (b) 4 kg 250 g",
            ],
            [
                'name' => '[Board S2] Q25. Convert: (a) 18,350 ml into l and ml; and (b) 3 l 8 ml into ml.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 18 l 350 ml; (b) 3,008 ml', true],
                    ['(a) 1 l 835 ml; (b) 308 ml', false],
                    ['(a) 18 l 35 ml; (b) 3,080 ml', false],
                    ['(a) 18 l 350 ml; (b) 3,800 ml', false],
                ],
                'solution' => "Step 1: 18 l 350 ml and 3,008 ml.\nAnswer: (a) 18 l 350 ml; (b) 3,008 ml",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Match all 6 weights on Weighing Balance 1 (5 kg, 10 kg, 3 kg, 6 kg, 25 kg, 30 kg) to grams on Weighing Balance 2 (page 105).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 kg=5,000 g; 10 kg=10,000 g; 3 kg=3,000 g; 6 kg=6,000 g; 25 kg=25,000 g; 30 kg=30,000 g', true],
                    ['5 kg=500 g; 10 kg=1,000 g; 3 kg=300 g; 6 kg=600 g; 25 kg=2,500 g; 30 kg=3,000 g', false],
                    ['5 kg=50,000 g; 10 kg=1,00,000 g', false],
                    ['None of them match', false],
                ],
                'solution' => "Step 1: Multiply each kg value by 1,000.\nAnswer: 5 kg=5,000 g; 10 kg=10,000 g; 3 kg=3,000 g; 6 kg=6,000 g; 25 kg=25,000 g; 30 kg=30,000 g",
            ],
            [
                'name' => '[Board S2] Q27. Compare using <, =, > (page 109 Q5): (a) 20 g ___ 200 mg; (b) 9,000 mg ___ 90 g; and (c) 800 mg + 88 mg ___ 880 mg + 8 mg.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) > ; (b) < ; (c) =', true],
                    ['(a) < ; (b) > ; (c) =', false],
                    ['(a) > ; (b) > ; (c) <', false],
                    ['(a) = ; (b) < ; (c) >', false],
                ],
                'solution' => "Step 1: 20,000 mg > 200 mg; 9 g < 90 g; 888 mg = 888 mg.\nAnswer: (a) > ; (b) < ; (c) =",
            ],
            [
                'name' => '[Board S2] Q28. A community kitchen bought 65 kg of flour, used 42 kg 275 g for langar, and bought 52 kg 500 g the next day (page 111 Q7). How much flour is available now?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['75 kg 225 g', true],
                    ['74 kg 225 g', false],
                    ['75 kg 725 g', false],
                    ['76 kg 225 g', false],
                ],
                'solution' => "Step 1: 65,000 − 42,275 = 22,725 g.\nStep 2: 22,725 + 52,500 = 75,225 g = 75 kg 225 g.\nAnswer: 75 kg 225 g",
            ],
            [
                'name' => '[Board S2] Q29. Find the total cost of: (a) Flour: 7 kg 250 g at ₹40/kg; (b) Chana dal: 3 kg 600 g at ₹70/kg; and (c) Jaggery: 1 kg 400 g at ₹50/kg.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) ₹290; (b) ₹252; (c) ₹70', true],
                    ['(a) ₹280; (b) ₹210; (c) ₹50', false],
                    ['(a) ₹290; (b) ₹242; (c) ₹75', false],
                    ['(a) ₹300; (b) ₹252; (c) ₹70', false],
                ],
                'solution' => "Step 1: 7.25×40=₹290; 3.6×70=₹252; 1.4×50=₹70.\nAnswer: (a) ₹290; (b) ₹252; (c) ₹70",
            ],
            [
                'name' => '[Board S2] Q30. Compare using <, =, > (page 116 Q3): (a) 190 ml + 800 ml ___ 800 ml + 109 ml; (b) 3 l 600 ml ___ 3,600 ml; and (c) 4 l 50 ml ___ 4 l 500 ml.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) > ; (b) = ; (c) <', true],
                    ['(a) < ; (b) = ; (c) >', false],
                    ['(a) > ; (b) > ; (c) <', false],
                    ['(a) = ; (b) = ; (c) <', false],
                ],
                'solution' => "Step 1: 990 > 909; 3,600 = 3,600; 4,050 < 4,500.\nAnswer: (a) > ; (b) = ; (c) <",
            ],
            [
                'name' => '[Board S2] Q31. Solve page 118 Q4 and Q5: (a) 8 l 400 ml of oil poured equally into 7 containers; and (b) 8 containers each holding 1 l 75 ml of buttermilk.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1 l 200 ml per container; (b) 8 l 600 ml total', true],
                    ['(a) 1 l 20 ml per container; (b) 8 l 75 ml total', false],
                    ['(a) 1 l 400 ml per container; (b) 8 l 750 ml total', false],
                    ['(a) 1 l 200 ml per container; (b) 9 l 600 ml total', false],
                ],
                'solution' => "Step 1: 8,400÷7 = 1,200 ml = 1 l 200 ml; 8 × 1,075 ml = 8,600 ml = 8 l 600 ml.\nAnswer: (a) 1 l 200 ml per container; (b) 8 l 600 ml total",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Check all 7 items Anu recorded on page 104: (1) Iron Almirah 40 g; (2) Bed 60 kg; (3) Rice Bag 5 kg; (4) Sofa 30 g; (5) Bucket 1 kg 800 g; (6) Water Bottle 650 g; (7) Refrigerator 50 g. Identify which are correct and fix the incorrect units.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Correct: Bed (60 kg), Rice Bag (5 kg), Bucket (1 kg 800 g), Water Bottle (650 g); Incorrect (should be kg): Iron Almirah (40 kg), Sofa (30 kg), Refrigerator (50 kg)', true],
                    ['All 7 items are recorded correctly', false],
                    ['Only Water Bottle (650 g) is correct; all others are wrong', false],
                    ['Bed and Rice Bag should be in grams', false],
                ],
                'solution' => "Step 1: Heavy furniture/appliances use kg, not g.\nAnswer: Correct: Bed (60 kg), Rice Bag (5 kg), Bucket (1 kg 800 g), Water Bottle (650 g); Incorrect (should be kg): Iron Almirah (40 kg), Sofa (30 kg), Refrigerator (50 kg)",
            ],
            [
                'name' => '[Board S2] Q33. Solve all 6 conversions on page 115 Q2: (a) 3 l 8 ml = ___ ml; (b) 9 l 90 ml = ___ ml; (c) 14,075 ml = ___ l ___ ml; (d) 8 l 86 ml = ___ ml; (e) 12,200 ml = ___ l ___ ml; (f) 18,350 ml = ___ l ___ ml.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 3,008; (b) 9,090; (c) 14 l 75 ml; (d) 8,086; (e) 12 l 200 ml; (f) 18 l 350 ml', true],
                    ['(a) 308; (b) 990; (c) 14 l 750 ml; (d) 886; (e) 12 l 20 ml; (f) 18 l 35 ml', false],
                    ['(a) 3,008; (b) 9,090; (c) 1 l 475 ml; (d) 8,086; (e) 122 l; (f) 18 l 350 ml', false],
                    ['(a) 3,080; (b) 9,009; (c) 14 l 75 ml; (d) 8,860; (e) 12 l 200 ml; (f) 18 l 350 ml', false],
                ],
                'solution' => "Step 1: Use 1 l = 1,000 ml.\nAnswer: (a) 3,008; (b) 9,090; (c) 14 l 75 ml; (d) 8,086; (e) 12 l 200 ml; (f) 18 l 350 ml",
            ],
            [
                'name' => '[Board S2] Q34. Solve Let Us Do Q1–Q4 on page 111: (a) onions 5 kg 200 g + 8 kg 900 g + 12 kg 600 g; (b) apples 2 kg 100 g + 3 kg 950 g; (c) sand left from 10 kg after 4 kg 500 g; and (d) rice used from 9 kg 750 g leaving 3 kg 700 g.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 26 kg 700 g; (b) 6 kg 50 g; (c) 5 kg 500 g; (d) 6 kg 50 g', true],
                    ['(a) 25 kg 700 g; (b) 6 kg 50 g; (c) 5 kg 500 g; (d) 6 kg 500 g', false],
                    ['(a) 26 kg 700 g; (b) 5 kg 50 g; (c) 4 kg 500 g; (d) 6 kg 50 g', false],
                    ['(a) 26 kg 700 g; (b) 6 kg 500 g; (c) 5 kg 500 g; (d) 5 kg 50 g', false],
                ],
                'solution' => "Step 1: Add and subtract by aligning kg and g.\nAnswer: (a) 26 kg 700 g; (b) 6 kg 50 g; (c) 5 kg 500 g; (d) 6 kg 50 g",
            ],
            [
                'name' => '[Board S2] Q35. State the complete unit ladder from "From Tiny to Big" (page 110) and convert: (a) 5,000 kg to quintals and tonnes; (b) 8 tonnes to kg; and (c) 5,000 kg × 40 (blue whale).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1,000 mg = 1 g, 1,000 g = 1 kg, 100 kg = 1 quintal, 10 quintals = 1 tonne; (a) 50 quintals = 5 tonnes; (b) 8,000 kg; (c) 2,00,000 kg', true],
                    ['100 mg = 1 g, 100 g = 1 kg; (a) 5 quintals; (b) 800 kg; (c) 20,000 kg', false],
                    ['1,000 mg = 1 g, 1,000 g = 1 kg; (a) 500 quintals; (b) 8,000 kg; (c) 20,000 kg', false],
                    ['10 quintals = 1 kg; (a) 50 quintals; (b) 80,000 kg; (c) 2,00,000 kg', false],
                ],
                'solution' => "Step 1: 1,000 mg=1 g; 1,000 g=1 kg; 100 kg=1 quintal; 10 quintals=1 tonne.\nAnswer: 1,000 mg = 1 g, 1,000 g = 1 kg, 100 kg = 1 quintal, 10 quintals = 1 tonne; (a) 50 quintals = 5 tonnes; (b) 8,000 kg; (c) 2,00,000 kg",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Kiran’s Petrol Pump (Page 116 Q2):\nIn one day, Kiran’s petrol pump fills 3 trucks (500 l each), 6 buses (300 l each), 10 cars (50 l each), 12 auto rickshaws (8 l each), and 25 two-wheelers (5 l each).\n(i) How much more fuel is bought for buses than for trucks?\n(ii) What is the total fuel filled on that day?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 300 l more; (ii) 4,021 l', true],
                    ['(i) 200 l more; (ii) 3,921 l', false],
                    ['(i) 300 l more; (ii) 4,011 l', false],
                    ['(i) 500 l more; (ii) 4,121 l', false],
                ],
                'solution' => "Step 1: Buses = 1,800 l, Trucks = 1,500 l → diff = 300 l.\nStep 2: 1,500+1,800+500+96+125 = 4,021 l.\nAnswer: (i) 300 l more; (ii) 4,021 l",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Picnic Water Bottles (Page 118 Q1):\nRiya fills one 2 l bottle and four 500 ml bottles. Aarav fills three 750 ml bottles.\n(i) How much water did Riya and Aarav each fill (in ml)?\n(ii) Who filled more water, and by how much?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Riya: 4,000 ml (4 l), Aarav: 2,250 ml (2 l 250 ml); (ii) Riya by 1 l 750 ml', true],
                    ['(i) Riya: 2,500 ml, Aarav: 2,250 ml; (ii) Riya by 250 ml', false],
                    ['(i) Riya: 4,000 ml, Aarav: 3,750 ml; (ii) Riya by 250 ml', false],
                    ['(i) Riya: 2,000 ml, Aarav: 2,250 ml; (ii) Aarav by 250 ml', false],
                ],
                'solution' => "Step 1: Riya = 2,000+2,000 = 4,000 ml; Aarav = 2,250 ml.\nStep 2: 4,000 − 2,250 = 1,750 ml = 1 l 750 ml.\nAnswer: (i) Riya: 4,000 ml (4 l), Aarav: 2,250 ml (2 l 250 ml); (ii) Riya by 1 l 750 ml",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Sam’s Petrol Tank (Pages 116–117):\nTina bought 2 l 500 ml of petrol. Sam bought 2 l 800 ml more than Tina, and afterwards his gauge read 9 l.\n(i) How much petrol did Sam buy?\n(ii) How much fuel was in Sam’s bike before refuelling?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5 l 300 ml; (ii) 3 l 700 ml', true],
                    ['(i) 4 l 300 ml; (ii) 4 l 700 ml', false],
                    ['(i) 5 l 300 ml; (ii) 4 l 300 ml', false],
                    ['(i) 5 l 800 ml; (ii) 3 l 200 ml', false],
                ],
                'solution' => "Step 1: 2 l 500 ml + 2 l 800 ml = 5 l 300 ml.\nStep 2: 9 l − 5 l 300 ml = 3 l 700 ml.\nAnswer: (i) 5 l 300 ml; (ii) 3 l 700 ml",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Weight and Capacity, Board Set-2',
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
