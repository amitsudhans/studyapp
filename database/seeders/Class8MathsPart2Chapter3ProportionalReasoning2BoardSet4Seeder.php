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

class Class8MathsPart2Chapter3ProportionalReasoning2BoardSet4Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part-II Chapter 3: Proportional Reasoning-2', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S4] Q1. Which of the following ratios is proportional to 6 : 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 : 2', true],
                    ['3 : 6', false],
                    ['4 : 3', false],
                    ['6 : 2', false],
                ],
                'solution' => "Step 1: 6 × 2 = 12 and 3 × 4 = 12, so 6 : 3 :: 4 : 2.\nAnswer: 4 : 2",
            ],
            [
                'name' => '[Board S4] Q2. On a map with RF 1 : 60,00,000, two cities are 300 km apart geographically. What is their distance on the map?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['50 cm', false],
                    ['3 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: 1 cm = 60 km ⇒ 300 km ÷ 60 km/cm = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S4] Q3. A classroom sketch is made at scale 1 : 50. If a desk is 2 cm long on the sketch, what is its actual length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 cm (1 m)', true],
                    ['25 cm', false],
                    ['50 cm', false],
                    ['200 cm', false],
                ],
                'solution' => "Step 1: Actual length = 2 × 50 = 100 cm = 1 m.\nAnswer: 100 cm (1 m)",
            ],
            [
                'name' => '[Board S4] Q4. If 8 : 4 : 2 : 1 :: 16 : x : 4 : 2, what is x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['12', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Each term is multiplied by 2, so x = 4 × 2 = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S4] Q5. Divide 45 in the ratio 2 : 3 : 4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10, 15, 20', true],
                    ['9, 18, 18', false],
                    ['12, 15, 18', false],
                    ['5, 15, 25', false],
                ],
                'solution' => "Step 1: Sum = 2+3+4 = 9; 45 ÷ 9 = 5. Parts = 10, 15, 20.\nAnswer: 10, 15, 20",
            ],
            [
                'name' => '[Board S4] Q6. If cement : sand : gravel :: 1 : 1.5 : 3 and 10 units of cement are used, how many units of gravel are needed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 units', true],
                    ['15 units', false],
                    ['20 units', false],
                    ['45 units', false],
                ],
                'solution' => "Step 1: Gravel = 3 × 10 = 30 units.\nAnswer: 30 units",
            ],
            [
                'name' => '[Board S4] Q7. The angles of a triangle are in the ratio 1 : 1 : 2. What are the angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°, 45°, 90°', true],
                    ['30°, 60°, 90°', false],
                    ['60°, 60°, 60°', false],
                    ['40°, 40°, 100°', false],
                ],
                'solution' => "Step 1: Sum = 1+1+2 = 4; 180° ÷ 4 = 45°. Angles = 45°, 45°, 90°.\nAnswer: 45°, 45°, 90°",
            ],
            [
                'name' => '[Board S4] Q8. In a pie chart, a sector represents 30% of the data. What is its central angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['108°', true],
                    ['90°', false],
                    ['120°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: (30/100) × 360° = 108°.\nAnswer: 108°",
            ],
            [
                'name' => '[Board S4] Q9. In a pie chart of 360 people’s favourite seasons, 120 chose rainy season. What is the central angle for rainy season?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['90°', false],
                    ['150°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: (120 / 360) × 360° = 120°.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S4] Q10. If x and y are directly proportional, and x = 12 when y = 3, what is y when x = 20?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 12/3 = 20/y ⇒ 4 = 20/y ⇒ y = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S4] Q11. If x and y are inversely proportional, and x = 25 when y = 32, what is the constant k = xy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['800', true],
                    ['57', false],
                    ['400', false],
                    ['1600', false],
                ],
                'solution' => "Step 1: k = 25 × 32 = 800.\nAnswer: 800",
            ],
            [
                'name' => '[Board S4] Q12. A car travels at 60 km/h for 3 hours. At what speed must it travel to cover the same distance in 2 hours?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90 km/h', true],
                    ['40 km/h', false],
                    ['80 km/h', false],
                    ['120 km/h', false],
                ],
                'solution' => "Step 1: 60 × 3 = x × 2 ⇒ x = 180 ÷ 2 = 90 km/h.\nAnswer: 90 km/h",
            ],
            [
                'name' => '[Board S4] Q13. 12 men can dig a trench in 10 days. How many men are needed to dig it in 6 days?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 men', true],
                    ['18 men', false],
                    ['15 men', false],
                    ['24 men', false],
                ],
                'solution' => "Step 1: 12 × 10 = x × 6 ⇒ x = 120 ÷ 6 = 20 men.\nAnswer: 20 men",
            ],
            [
                'name' => '[Board S4] Q14. If 8 kg of sugar costs ₹320, what is the cost of 12 kg of sugar?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹480', true],
                    ['₹400', false],
                    ['₹360', false],
                    ['₹520', false],
                ],
                'solution' => "Step 1: Cost per kg = 320 ÷ 8 = ₹40. Cost of 12 kg = 12 × 40 = ₹480.\nAnswer: ₹480",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following is an inverse proportion?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Number of painters hired and days needed to paint a fixed wall', true],
                    ['Number of books bought and total cost at a fixed price per book', false],
                    ['Time walked at constant speed and distance covered', false],
                    ['Quantity of work done and time taken at a constant rate', false],
                ],
                'solution' => "Step 1: More painters take fewer days to paint the same wall (inverse proportion).\nAnswer: Number of painters hired and days needed to paint a fixed wall",
            ],
            [
                'name' => '[Board S4] Q16. If A completes a job in 4 hours and B completes the same job in 4 hours, how long will they take together?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 hours', true],
                    ['4 hours', false],
                    ['8 hours', false],
                    ['1 hour', false],
                ],
                'solution' => "Step 1: Combined 1-hour work = 1/4 + 1/4 = 1/2 ⇒ Time = 2 hours.\nAnswer: 2 hours",
            ],
            [
                'name' => '[Board S4] Q17. In a pie chart of modes of transport (Bus 120°, Walk 90°, Cycle 60°, Two-wheeler 60°, Car 30°), which two modes are used by equal numbers of children?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Cycle and Two-wheeler', true],
                    ['Walk and Bus', false],
                    ['Car and Cycle', false],
                    ['Bus and Two-wheeler', false],
                ],
                'solution' => "Step 1: Cycle and Two-wheeler both have central angle 60°.\nAnswer: Cycle and Two-wheeler",
            ],
            [
                'name' => '[Board S4] Q18. What is the ratio 18 : 27 : 45 in its simplest form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 : 3 : 5', true],
                    ['6 : 9 : 15', false],
                    ['3 : 4 : 5', false],
                    ['1 : 2 : 3', false],
                ],
                'solution' => "Step 1: Divide by HCF = 9 to get 2 : 3 : 5.\nAnswer: 2 : 3 : 5",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): In a pie chart, the sum of all central angles is 360°.\nReason (R): A complete circle around the centre measures 360°.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why all sector angles in a pie chart add up to 360°.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): If 2 pumps fill a tank in 18 hours, then 4 pumps of the same kind will fill it in 36 hours.\nReason (R): The number of pumps and the time taken to fill a tank are in inverse proportion.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because 4 pumps will take 2 × 18 ÷ 4 = 9 hours (not 36 hours).\nStep 2: R is true.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Check if 14 : 21 and 20 : 30 are proportional using cross-multiplication.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, proportional because 14 × 30 = 420 and 21 × 20 = 420', true],
                    ['No, because 14 × 20 = 280 and 21 × 30 = 630', false],
                    ['No, because 21 − 14 ≠ 30 − 20', false],
                    ['Yes, because both have HCF 7', false],
                ],
                'solution' => "Step 1: 14 × 30 = 420 and 21 × 20 = 420.\nStep 2: Equal cross-products confirm they are proportional.\nAnswer: Yes, proportional because 14 × 30 = 420 and 21 × 20 = 420",
            ],
            [
                'name' => '[Board S4] Q22. A triangle has angles in the ratio 3 : 4 : 5. Find the three angles.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45°, 60°, 75°', true],
                    ['30°, 60°, 90°', false],
                    ['40°, 60°, 80°', false],
                    ['50°, 60°, 70°', false],
                ],
                'solution' => "Step 1: Sum = 3+4+5 = 12; 180° ÷ 12 = 15°.\nStep 2: Angles = 3×15° = 45°, 4×15° = 60°, 5×15° = 75°.\nAnswer: 45°, 60°, 75°",
            ],
            [
                'name' => '[Board S4] Q23. A school has 10 periods a day, each of 36 minutes. How long will each period be if the school has 8 periods a day with the same total hours?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45 minutes', true],
                    ['40 minutes', false],
                    ['50 minutes', false],
                    ['30 minutes', false],
                ],
                'solution' => "Step 1: 10 × 36 = 8 × x ⇒ x = 360 ÷ 8 = 45 minutes.\nAnswer: 45 minutes",
            ],
            [
                'name' => '[Board S4] Q24. 16 workers can build a wall in 15 days. How many workers are needed to build it in 12 days?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20 workers', true],
                    ['18 workers', false],
                    ['24 workers', false],
                    ['12 workers', false],
                ],
                'solution' => "Step 1: 16 × 15 = x × 12 ⇒ x = 240 ÷ 12 = 20 workers.\nAnswer: 20 workers",
            ],
            [
                'name' => '[Board S4] Q25. If 15 metres of cloth costs ₹900, how much will 22 metres of the same cloth cost?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹1,320', true],
                    ['₹1,200', false],
                    ['₹1,440', false],
                    ['₹1,100', false],
                ],
                'solution' => "Step 1: Cost per metre = 900 ÷ 15 = ₹60.\nStep 2: Cost of 22 m = 22 × 60 = ₹1,320.\nAnswer: ₹1,320",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. A sum of ₹1,800 is divided among A, B, and C in the ratio 2 : 3 : 4. Find each person’s share.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A: ₹400, B: ₹600, C: ₹800', true],
                    ['A: ₹300, B: ₹600, C: ₹900', false],
                    ['A: ₹500, B: ₹600, C: ₹700', false],
                    ['A: ₹450, B: ₹600, C: ₹750', false],
                ],
                'solution' => "Step 1: Sum = 2+3+4 = 9; 1800 ÷ 9 = ₹200.\nStep 2: A = ₹400, B = ₹600, C = ₹800.\nAnswer: A: ₹400, B: ₹600, C: ₹800",
            ],
            [
                'name' => '[Board S4] Q27. In a pie chart of monthly expenditure of ₹18,000: Food = ₹7,200, Rent = ₹5,400, Education = ₹3,600, Savings = ₹1,800. Find the central angle for each item.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Food: 144°, Rent: 108°, Education: 72°, Savings: 36°', true],
                    ['Food: 150°, Rent: 100°, Education: 70°, Savings: 40°', false],
                    ['Food: 144°, Rent: 72°, Education: 108°, Savings: 36°', false],
                    ['Food: 120°, Rent: 108°, Education: 72°, Savings: 60°', false],
                ],
                'solution' => "Step 1: Ratio 7200:5400:3600:1800 simplifies to 4:3:2:1 (sum = 10).\nStep 2: 360° ÷ 10 = 36° per part.\nStep 3: Food = 144°, Rent = 108°, Education = 72°, Savings = 36°.\nAnswer: Food: 144°, Rent: 108°, Education: 72°, Savings: 36°",
            ],
            [
                'name' => '[Board S4] Q28. 30 chairs are arranged in 16 rows. If they are rearranged with 24 chairs in each row, how many rows will be formed?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['20 rows', true],
                    ['18 rows', false],
                    ['24 rows', false],
                    ['15 rows', false],
                ],
                'solution' => "Step 1: Total chairs = 30 × 16 = 480.\nStep 2: Rows = 480 ÷ 24 = 20 rows.\nAnswer: 20 rows",
            ],
            [
                'name' => '[Board S4] Q29. A train travels at 75 km/h and takes 4 hours to reach its destination. How long will it take if its speed is increased to 100 km/h?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 hours', true],
                    ['3.5 hours', false],
                    ['2.5 hours', false],
                    ['5.33 hours', false],
                ],
                'solution' => "Step 1: Distance = 75 × 4 = 300 km.\nStep 2: Time at 100 km/h = 300 ÷ 100 = 3 hours.\nAnswer: 3 hours",
            ],
            [
                'name' => '[Board S4] Q30. Tap A fills a tank in 5 hours and Tap B fills it in 10 hours. If both taps are opened together, how long will it take to fill the tank?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 hours 20 minutes (10/3 hours)', true],
                    ['7 hours 30 minutes', false],
                    ['3 hours', false],
                    ['2 hours 30 minutes', false],
                ],
                'solution' => "Step 1: Combined 1-hour work = 1/5 + 1/10 = 3/10.\nStep 2: Time = 10/3 hours = 3 hours 20 minutes.\nAnswer: 3 hours 20 minutes (10/3 hours)",
            ],
            [
                'name' => '[Board S4] Q31. A factory uses 35 machines to produce a batch of toys in 48 days. How many machines are needed to produce the same batch in 40 days?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['42 machines', true],
                    ['40 machines', false],
                    ['30 machines', false],
                    ['45 machines', false],
                ],
                'solution' => "Step 1: 35 × 48 = x × 40 ⇒ x = 1680 ÷ 40 = 42 machines.\nAnswer: 42 machines",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. A concrete mixture requires cement : sand : gravel in the ratio 1 : 1.5 : 3. (a) How many units of each are needed for 330 units of concrete? (b) If a builder has 27 units of gravel, how many units of cement and sand should be mixed with it?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 60 cement, 90 sand, 180 gravel; (b) 9 cement and 13.5 sand', true],
                    ['(a) 60 cement, 90 sand, 180 gravel; (b) 9 cement and 18 sand', false],
                    ['(a) 55 cement, 82.5 sand, 192.5 gravel; (b) 9 cement and 13.5 sand', false],
                    ['(a) 66 cement, 99 sand, 165 gravel; (b) 13.5 cement and 9 sand', false],
                ],
                'solution' => "Step 1: Sum = 1 + 1.5 + 3 = 5.5. For 330 units, multiplier = 330 ÷ 5.5 = 60.\nStep 2: Cement = 60, Sand = 90, Gravel = 180.\nStep 3: For 27 gravel (3 parts = 27 ⇒ 1 part = 9): Cement = 9, Sand = 1.5 × 9 = 13.5.\nAnswer: (a) 60 cement, 90 sand, 180 gravel; (b) 9 cement and 13.5 sand",
            ],
            [
                'name' => '[Board S4] Q33. A 240-minute sports camp is divided into Stretching : Running : Skill Drills : Match Practice :: 2 : 3 : 5 : 6. Find the time spent on each activity, and find the central angle for each if shown on a pie chart.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Times: 30, 45, 75, 90 min; Angles: 45°, 67.5°, 112.5°, 135°', true],
                    ['Times: 30, 45, 75, 90 min; Angles: 40°, 70°, 110°, 140°', false],
                    ['Times: 20, 30, 50, 60 min; Angles: 45°, 67.5°, 112.5°, 135°', false],
                    ['Times: 40, 60, 70, 70 min; Angles: 60°, 90°, 105°, 105°', false],
                ],
                'solution' => "Step 1: Sum = 2+3+5+6 = 16; 240 ÷ 16 = 15 min per part.\nStep 2: Times = 30, 45, 75, 90 minutes.\nStep 3: 360° ÷ 16 = 22.5° per part ⇒ Angles = 45°, 67.5°, 112.5°, 135°.\nAnswer: Times: 30, 45, 75, 90 min; Angles: 45°, 67.5°, 112.5°, 135°",
            ],
            [
                'name' => '[Board S4] Q34. A camp has provisions for 150 scouts for 24 days. After 4 days, 50 more scouts join the camp. For how many more days will the remaining provisions last?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['15 days', true],
                    ['18 days', false],
                    ['12 days', false],
                    ['20 days', false],
                ],
                'solution' => "Step 1: After 4 days, the remaining provisions would last 150 scouts for 24 − 4 = 20 days.\nStep 2: Total scouts now = 150 + 50 = 200.\nStep 3: Inverse proportion: 150 × 20 = 200 × x ⇒ x = 3000 ÷ 200 = 15 days.\nAnswer: 15 days",
            ],
            [
                'name' => '[Board S4] Q35. Anjali can type a document in 2 hours and Bharat can type the same document in 3 hours. (a) How much of the document does each type in 1 hour? (b) How much do they type together in 1 hour? (c) How long will they take to type the entire document together?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Anjali: 1/2, Bharat: 1/3; (b) 5/6; (c) 6/5 hours (1 hour 12 minutes)', true],
                    ['(a) Anjali: 1/2, Bharat: 1/3; (b) 2/5; (c) 2.5 hours', false],
                    ['(a) Anjali: 1/2, Bharat: 1/3; (b) 5/6; (c) 5/6 hour (50 minutes)', false],
                    ['(a) Anjali: 2, Bharat: 3; (b) 5; (c) 1/5 hour', false],
                ],
                'solution' => "Step 1: In 1 hour, Anjali does 1/2 and Bharat does 1/3.\nStep 2: Together in 1 hour = 1/2 + 1/3 = 5/6.\nStep 3: Total time = 6/5 hours = 1 hour 12 minutes.\nAnswer: (a) Anjali: 1/2, Bharat: 1/3; (b) 5/6; (c) 6/5 hours (1 hour 12 minutes)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study (Map Scale & Ground Distance):\nOn an atlas map of South India, the Representative Fraction (RF) is 1 : 60,00,000.\n(a) If the map distance between Bengaluru and Chennai is 4.8 cm, what is the actual geographical distance?\n(b) If the actual geographical distance between Mangaluru and Chennai is 600 km, what is their distance on this map?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Bengaluru–Chennai: 288 km; Mangaluru–Chennai on map: 10 cm', true],
                    ['Bengaluru–Chennai: 28.8 km; Mangaluru–Chennai on map: 1 cm', false],
                    ['Bengaluru–Chennai: 288 km; Mangaluru–Chennai on map: 6 cm', false],
                    ['Bengaluru–Chennai: 240 km; Mangaluru–Chennai on map: 10 cm', false],
                ],
                'solution' => "Step 1: 1 cm = 60 km ⇒ 4.8 cm = 4.8 × 60 = 288 km.\nStep 2: 600 km ÷ 60 km/cm = 10 cm.\nAnswer: Bengaluru–Chennai: 288 km; Mangaluru–Chennai on map: 10 cm",
            ],
            [
                'name' => "[Board S4] Q37. Case Study (Coin Collection Ratio):\nMeera has 200 coins in the ratio ₹10 : ₹5 : ₹2 : ₹1 :: 4 : 3 : 2 : 1.\n(a) How many coins of each denomination does Meera have?\n(b) What is the total amount of money she has?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['80 (₹10), 60 (₹5), 40 (₹2), 20 (₹1); Total = ₹1,200', true],
                    ['80 (₹10), 60 (₹5), 40 (₹2), 20 (₹1); Total = ₹1,000', false],
                    ['40 (₹10), 30 (₹5), 20 (₹2), 10 (₹1); Total = ₹600', false],
                    ['80 (₹10), 60 (₹5), 40 (₹2), 20 (₹1); Total = ₹1,100', false],
                ],
                'solution' => "Step 1: Sum = 4+3+2+1 = 10 ⇒ 200 ÷ 10 = 20 per part.\nStep 2: 80 (₹10), 60 (₹5), 40 (₹2), 20 (₹1).\nStep 3: Total = 800 + 300 + 80 + 20 = ₹1,200.\nAnswer: 80 (₹10), 60 (₹5), 40 (₹2), 20 (₹1); Total = ₹1,200",
            ],
            [
                'name' => "[Board S4] Q38. Case Study (Inverse Proportion in Road Construction):\nA contractor estimates that 20 workers can lay a road in 12 days.\n(a) If the contractor wants the road finished in 8 days, how many workers are required?\n(b) If only 15 workers are available, how many days will they take?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['30 workers for 8 days; 16 days for 15 workers', true],
                    ['25 workers for 8 days; 15 days for 15 workers', false],
                    ['30 workers for 8 days; 18 days for 15 workers', false],
                    ['24 workers for 8 days; 16 days for 15 workers', false],
                ],
                'solution' => "Step 1: Constant work = 20 × 12 = 240 worker-days.\nStep 2: For 8 days: 240 ÷ 8 = 30 workers.\nStep 3: For 15 workers: 240 ÷ 15 = 16 days.\nAnswer: 30 workers for 8 days; 16 days for 15 workers",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-2, Board Set-4',
            $questionsData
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
