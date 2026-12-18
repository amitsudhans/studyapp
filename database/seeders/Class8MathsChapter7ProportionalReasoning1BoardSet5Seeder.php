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

class Class8MathsChapter7ProportionalReasoning1BoardSet5Seeder extends Seeder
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
            ['name' => 'Chapter 7: Proportional Reasoning-1', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. A square image of size 60 mm × 60 mm has its width-to-height ratio in simplest form equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 : 1', true],
                    ['3 : 2', false],
                    ['2 : 1', false],
                    ['6 : 1', false],
                ],
                'solution' => "Step 1: Ratio is 60 : 60.\nStep 2: Divide both terms by HCF 60 to get 1 : 1.\nAnswer: 1 : 1",
            ],
            [
                'name' => '[Board S5] Q2. Which of the following is proportional to 18 : 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 : 16', true],
                    ['12 : 18', false],
                    ['9 : 16', false],
                    ['27 : 32', false],
                ],
                'solution' => "Step 1: 18 : 24 simplifies to 3 : 4.\nStep 2: 12 : 16 simplifies to 3 : 4 (dividing by 4).\nAnswer: 12 : 16",
            ],
            [
                'name' => '[Board S5] Q3. If 5 : 8 :: 35 : x, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['56', true],
                    ['48', false],
                    ['64', false],
                    ['40', false],
                ],
                'solution' => "Step 1: 5 × 7 = 35, so multiply 8 by 7.\nStep 2: x = 8 × 7 = 56.\nAnswer: 56",
            ],
            [
                'name' => '[Board S5] Q4. What is the factor of change when 14 : 21 is scaled to 6 : 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/7', true],
                    ['7/3', false],
                    ['2/3', false],
                    ['3/2', false],
                ],
                'solution' => "Step 1: 14y = 6 => y = 6/14 = 3/7.\nStep 2: Check: 21 × (3/7) = 9.\nAnswer: 3/7",
            ],
            [
                'name' => '[Board S5] Q5. If a : b :: c : d and a = 4, b = 7, c = 20, find d.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', true],
                    ['28', false],
                    ['30', false],
                    ['40', false],
                ],
                'solution' => "Step 1: d = (b × c) / a = (7 × 20) / 4 = 7 × 5 = 35.\nAnswer: 35",
            ],
            [
                'name' => '[Board S5] Q6. A recipe uses rice and urad dal in the ratio 2 : 1. For 12 cups of batter mixture, how many cups of rice are needed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cups', true],
                    ['4 cups', false],
                    ['6 cups', false],
                    ['9 cups', false],
                ],
                'solution' => "Step 1: Total parts = 2 + 1 = 3.\nStep 2: Rice = (2/3) × 12 = 8 cups.\nAnswer: 8 cups",
            ],
            [
                'name' => '[Board S5] Q7. Two friends share 35 marbles in the ratio 2 : 5. How many more marbles does the second friend get than the first?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['25', false],
                    ['20', false],
                ],
                'solution' => "Step 1: Total parts = 2 + 5 = 7. Each part = 35 ÷ 7 = 5.\nStep 2: First friend = 10, second friend = 25.\nStep 3: Difference = 25 − 10 = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S5] Q8. What is the ratio of 200 g to 1 kg in simplest form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 : 5', true],
                    ['200 : 1', false],
                    ['1 : 4', false],
                    ['2 : 5', false],
                ],
                'solution' => "Step 1: Convert 1 kg to 1,000 g.\nStep 2: Ratio = 200 : 1000 = 1 : 5.\nAnswer: 1 : 5",
            ],
            [
                'name' => '[Board S5] Q9. 113°F on the Celsius scale equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°C', true],
                    ['40°C', false],
                    ['50°C', false],
                    ['35°C', false],
                ],
                'solution' => "Step 1: C = (5/9) × (113 − 32) = (5/9) × 81 = 5 × 9 = 45°C.\nAnswer: 45°C",
            ],
            [
                'name' => '[Board S5] Q10. If 1 litre of water weighs 1 kg and equal volumes of gold and water have mass ratio 37 : 2, what is the mass of 2 litres of gold?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['37 kg', true],
                    ['18.5 kg', false],
                    ['74 kg', false],
                    ['20 kg', false],
                ],
                'solution' => "Step 1: 1 litre of gold has mass 37/2 = 18.5 kg.\nStep 2: 2 litres of gold has mass 2 × 18.5 = 37 kg.\nAnswer: 37 kg",
            ],
            [
                'name' => '[Board S5] Q11. If 8 kg of rice costs ₹480, what is the cost of 15 kg of rice?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹900', true],
                    ['₹840', false],
                    ['₹960', false],
                    ['₹720', false],
                ],
                'solution' => "Step 1: 8 : 480 :: 15 : x.\nStep 2: Cost per kg = 480 ÷ 8 = ₹60, so 15 kg costs 15 × 60 = ₹900.\nAnswer: ₹900",
            ],
            [
                'name' => '[Board S5] Q12. A 3-bus fleet carries 162 passengers when full. How many passengers can 5 such buses carry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['270', true],
                    ['250', false],
                    ['260', false],
                    ['240', false],
                ],
                'solution' => "Step 1: Capacity of 1 bus = 162 ÷ 3 = 54.\nStep 2: Capacity of 5 buses = 5 × 54 = 270.\nAnswer: 270",
            ],
            [
                'name' => '[Board S5] Q13. Which city is more crowded: City A (area 500 sq. km, population 15 million) or City B (area 1,000 sq. km, population 20 million)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['City A (30,000/sq. km vs 20,000/sq. km)', true],
                    ['City B (20,000/sq. km vs 15,000/sq. km)', false],
                    ['Both are equally crowded', false],
                    ['City B because its population is larger', false],
                ],
                'solution' => "Step 1: City A density = 15,000,000 ÷ 500 = 30,000 persons/sq. km.\nStep 2: City B density = 20,000,000 ÷ 1,000 = 20,000 persons/sq. km.\nStep 3: City A is more crowded.\nAnswer: City A (30,000/sq. km vs 20,000/sq. km)",
            ],
            [
                'name' => '[Board S5] Q14. If 100 : 300 is compared with regular filter coffee (15 : 35), the 100 : 300 mix is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Lighter', true],
                    ['Stronger', false],
                    ['Regular', false],
                    ['Twice as strong', false],
                ],
                'solution' => "Step 1: Regular = 15 : 35 = 3 : 7 (decoction is 3/10 = 30%).\nStep 2: 100 : 300 = 1 : 3 (decoction is 1/4 = 25% < 30%), so it is lighter.\nAnswer: Lighter",
            ],
            [
                'name' => '[Board S5] Q15. 1 hectare = 2.471 acres. How many acres is 5 hectares?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12.355 acres', true],
                    ['10.355 acres', false],
                    ['12.500 acres', false],
                    ['11.471 acres', false],
                ],
                'solution' => "Step 1: Multiply 5 × 2.471 = 12.355 acres.\nAnswer: 12.355 acres",
            ],
            [
                'name' => '[Board S5] Q16. If 24 : 8 :: x : 5, what is x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['12', false],
                    ['18', false],
                    ['20', false],
                ],
                'solution' => "Step 1: 24 : 8 = 3 : 1.\nStep 2: 3 : 1 :: x : 5 => x = 3 × 5 = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S5] Q17. In a 100-gram cupro-nickel alloy (copper : nickel = 3 : 1), how much nickel is present?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 g', true],
                    ['75 g', false],
                    ['30 g', false],
                    ['20 g', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 1 = 4.\nStep 2: Nickel = (1/4) × 100 = 25 g.\nAnswer: 25 g",
            ],
            [
                'name' => '[Board S5] Q18. Which of the following is NOT true about proportional ratios a : b :: c : d?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + b = c + d', true],
                    ['ad = bc', false],
                    ['c/a = d/b', false],
                    ['Their simplest forms are equal', false],
                ],
                'solution' => "Step 1: For 1 : 2 :: 3 : 6, ad = bc (6 = 6), c/a = d/b (3 = 3), and simplest forms are equal (1 : 2), but 1 + 2 ≠ 3 + 6.\nAnswer: a + b = c + d",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): The ratios 600 mL : 900 mL and 2 L : 3 L are proportional.\nReason (R): Both ratios reduce to 2 : 3 in their simplest form.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 600 : 900 ÷ 300 = 2 : 3.\nStep 2: 2 : 3 is already 2 : 3. Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): If a tractor ploughs a field 4 times faster than a pair of oxen, it takes 4 times LESS time for the same field.\nReason (R): Speed and time for a fixed amount of work are inversely related, not directly proportional.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Faster speed means less time for the same field (e.g., 6 hours ÷ 4 = 1.5 hours). A is true.\nStep 2: Speed and time for fixed work vary inversely, so R is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Check if 16 : 24 :: 20 : 30 is a true proportion.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, both simplify to 2 : 3 (and 16 × 30 = 24 × 20 = 480)', true],
                    ['No, 16 × 30 ≠ 24 × 20', false],
                    ['Yes, both simplify to 4 : 5', false],
                    ['No, 20 : 30 simplifies to 3 : 4', false],
                ],
                'solution' => "Step 1: 16 : 24 ÷ 8 = 2 : 3.\nStep 2: 20 : 30 ÷ 10 = 2 : 3.\nStep 3: Both simplify to 2 : 3, so they are proportional.\nAnswer: Yes, both simplify to 2 : 3 (and 16 × 30 = 24 × 20 = 480)",
            ],
            [
                'name' => '[Board S5] Q22. Convert 35°C to Fahrenheit.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['95°F', true],
                    ['90°F', false],
                    ['98°F', false],
                    ['85°F', false],
                ],
                'solution' => "Step 1: F = (9/5) × 35 + 32 = 9 × 7 + 32 = 63 + 32 = 95°F.\nAnswer: 95°F",
            ],
            [
                'name' => '[Board S5] Q23. Divide 84 marbles in the ratio 3 : 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36 and 48', true],
                    ['32 and 52', false],
                    ['40 and 44', false],
                    ['30 and 54', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 4 = 7. Each part = 84 ÷ 7 = 12.\nStep 2: Parts are 3 × 12 = 36 and 4 × 12 = 48.\nAnswer: 36 and 48",
            ],
            [
                'name' => '[Board S5] Q24. A tap fills a 500 mL bottle in 12 seconds. How long will it take to fill a 2.5-litre jug?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['60 seconds (1 minute)', true],
                    ['50 seconds', false],
                    ['48 seconds', false],
                    ['72 seconds', false],
                ],
                'solution' => "Step 1: 2.5 litres = 2,500 mL.\nStep 2: 500 : 12 :: 2500 : t => t = 12 × 5 = 60 seconds (1 minute).\nAnswer: 60 seconds (1 minute)",
            ],
            [
                'name' => '[Board S5] Q25. Write 18 : 24 in its simplest form and find x if 18 : 24 :: x : 36.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Simplest form 3 : 4; x = 27', true],
                    ['Simplest form 3 : 4; x = 24', false],
                    ['Simplest form 6 : 8; x = 27', false],
                    ['Simplest form 3 : 4; x = 30', false],
                ],
                'solution' => "Step 1: Divide 18 and 24 by HCF 6 to get 3 : 4.\nStep 2: 3 : 4 :: x : 36 => x = (3 × 36) / 4 = 27.\nAnswer: Simplest form 3 : 4; x = 27",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. In a mid-day meal, 15 kg of rice serves 120 students. How many students can be served with 25 kg of rice at the same rate?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['200 students', true],
                    ['180 students', false],
                    ['220 students', false],
                    ['190 students', false],
                ],
                'solution' => "Step 1: 15 : 120 :: 25 : x.\nStep 2: x = (120 × 25) / 15 = 8 × 25 = 200 students.\nAnswer: 200 students",
            ],
            [
                'name' => '[Board S5] Q27. A car travels 108 km in 90 minutes. At the same speed, how long (in hours) will it take to travel 180 km?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2.5 hours (150 minutes)', true],
                    ['2 hours (120 minutes)', false],
                    ['3 hours (180 minutes)', false],
                    ['2.25 hours (135 minutes)', false],
                ],
                'solution' => "Step 1: 108 : 90 :: 180 : t.\nStep 2: t = (90 × 180) / 108 = 150 minutes.\nStep 3: 150 minutes = 150 ÷ 60 = 2.5 hours.\nAnswer: 2.5 hours (150 minutes)",
            ],
            [
                'name' => '[Board S5] Q28. Two business partners Neha and Ravi invested ₹60,000 and ₹90,000 respectively. They earned a profit of ₹25,000 and shared it in the ratio of their investments. Find each share.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Neha: ₹10,000, Ravi: ₹15,000', true],
                    ['Neha: ₹12,500, Ravi: ₹12,500', false],
                    ['Neha: ₹8,000, Ravi: ₹17,000', false],
                    ['Neha: ₹9,000, Ravi: ₹16,000', false],
                ],
                'solution' => "Step 1: Investment ratio = 60,000 : 90,000 = 2 : 3.\nStep 2: Total parts = 2 + 3 = 5. Each part = 25,000 ÷ 5 = ₹5,000.\nStep 3: Neha = 2 × 5,000 = ₹10,000; Ravi = 3 × 5,000 = ₹15,000.\nAnswer: Neha: ₹10,000, Ravi: ₹15,000",
            ],
            [
                'name' => '[Board S5] Q29. Solve using Trairasika: If 1 1/2 palas of cloves costs 3/5 niskas, what quantity of cloves can be bought for 6 niskas?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 palas', true],
                    ['12 palas', false],
                    ['18 palas', false],
                    ['10 palas', false],
                ],
                'solution' => "Step 1: 1 1/2 palas = 3/2 palas.\nStep 2: (3/5) : (3/2) :: 6 : x.\nStep 3: x = [(3/2) × 6] ÷ (3/5) = 9 × (5/3) = 15 palas.\nAnswer: 15 palas",
            ],
            [
                'name' => '[Board S5] Q30. A 36-litre mixture of milk and water has milk and water in the ratio 5 : 1. How much water must be added to make the ratio 3 : 1?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 litres', true],
                    ['6 litres', false],
                    ['3 litres', false],
                    ['5 litres', false],
                ],
                'solution' => "Step 1: Total parts = 5 + 1 = 6. Milk = (5/6) × 36 = 30 L; Water = (1/6) × 36 = 6 L.\nStep 2: For ratio 3 : 1 :: 30 : w, w = 30 ÷ 3 = 10 L.\nStep 3: Water to add = 10 − 6 = 4 litres.\nAnswer: 4 litres",
            ],
            [
                'name' => '[Board S5] Q31. Kabir is 2 years old and his sister is 10 years old. After how many years will the ratio of Kabir’s age to his sister’s age be 1 : 2?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 years', true],
                    ['4 years', false],
                    ['8 years', false],
                    ['5 years', false],
                ],
                'solution' => "Step 1: Let the ratio be 1 : 2 after x years.\nStep 2: (2 + x) / (10 + x) = 1/2 => 4 + 2x = 10 + x => x = 6 years.\nStep 3: Check: 8 : 16 = 1 : 2.\nAnswer: 6 years",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. A 80 kg mixture of sand and cement has sand and cement in the ratio 3 : 1. (a) Find the weights of sand and cement. (b) How much cement should be added to make the ratio 5 : 2? (c) If instead 10 kg of sand were added to the original mixture, what would the new ratio be?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 60 kg sand, 20 kg cement; (b) 4 kg cement; (c) 7 : 2', true],
                    ['(a) 60 kg sand, 20 kg cement; (b) 2 kg cement; (c) 7 : 2', false],
                    ['(a) 50 kg sand, 30 kg cement; (b) 4 kg cement; (c) 2 : 1', false],
                    ['(a) 60 kg sand, 20 kg cement; (b) 4 kg cement; (c) 3 : 1', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 1 = 4. Sand = (3/4) × 80 = 60 kg; Cement = (1/4) × 80 = 20 kg.\nStep 2: For 5 : 2 :: 60 : c, c = (2/5) × 60 = 24 kg.\nStep 3: Cement to add = 24 − 20 = 4 kg.\nStep 4: Adding 10 kg sand to original 60 kg gives 70 kg sand and 20 kg cement.\nStep 5: New ratio = 70 : 20 = 7 : 2.\nAnswer: (a) 60 kg sand, 20 kg cement; (b) 4 kg cement; (c) 7 : 2",
            ],
            [
                'name' => '[Board S5] Q33. A 1-acre plot costs ₹17,42,400 (1 acre = 43,560 sq. ft). (a) Find the cost per square foot of the land. (b) Find the cost of a rectangular plot of dimensions 60 ft × 50 ft. (c) How many square metres is the 60 ft × 50 ft plot (use 1 sq. m = 10.764 sq. ft, rounded to 1 decimal place)?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['₹40 per sq. ft; ₹1,20,000; 278.7 sq. m', true],
                    ['₹40 per sq. ft; ₹1,20,000; 300.0 sq. m', false],
                    ['₹35 per sq. ft; ₹1,05,000; 278.7 sq. m', false],
                    ['₹45 per sq. ft; ₹1,35,000; 278.7 sq. m', false],
                ],
                'solution' => "Step 1: Cost per sq. ft = 17,42,400 ÷ 43,560 = ₹40.\nStep 2: Area of plot = 60 × 50 = 3,000 sq. ft.\nStep 3: Cost of plot = 3,000 × 40 = ₹1,20,000.\nStep 4: Area in sq. m = 3,000 ÷ 10.764 ≈ 278.706 ≈ 278.7 sq. m.\nAnswer: ₹40 per sq. ft; ₹1,20,000; 278.7 sq. m",
            ],
            [
                'name' => '[Board S5] Q34. A farmer wants to plough a 15-acre field. A pair of oxen takes 8 hours to plough 1 acre, while a tractor is 4 times faster than a pair of oxen. (a) How long will a pair of oxen take to plough 15 acres? (b) How long will a tractor take to plough 15 acres? (c) Explain why this problem involves both inverse proportionality (tractor vs oxen) and direct proportionality (area vs time).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Oxen: 120 hours, Tractor: 30 hours; Speed vs time is inverse, area vs time is direct', true],
                    ['Oxen: 120 hours, Tractor: 40 hours; Speed vs time is direct, area vs time is inverse', false],
                    ['Oxen: 90 hours, Tractor: 22.5 hours; Both are direct', false],
                    ['Oxen: 120 hours, Tractor: 30 hours; Both are inverse', false],
                ],
                'solution' => "Step 1: Oxen time for 15 acres = 15 × 8 = 120 hours (direct proportion with area).\nStep 2: Tractor is 4 times faster, so tractor time per acre = 8 ÷ 4 = 2 hours (inverse relation with speed).\nStep 3: Tractor time for 15 acres = 15 × 2 = 30 hours.\nStep 4: Increasing area increases time proportionally (direct), while increasing speed reduces time (inverse).\nAnswer: Oxen: 120 hours, Tractor: 30 hours; Speed vs time is inverse, area vs time is direct",
            ],
            [
                'name' => '[Board S5] Q35. A rectangular poster has width 80 cm and height 50 cm. (a) Write its width-to-height ratio in simplest form. (b) Find the height of a similar poster whose width is 200 cm. (c) A printer crops/resizes the 80 cm × 50 cm poster to 60 cm × 30 cm by subtracting 20 cm from each side. Is the resized poster similar to the original? Justify.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['8 : 5; height = 125 cm; No, 60 : 30 = 2 : 1 ≠ 8 : 5', true],
                    ['8 : 5; height = 120 cm; No, 60 : 30 = 2 : 1 ≠ 8 : 5', false],
                    ['8 : 5; height = 125 cm; Yes, 20 cm was subtracted from both sides', false],
                    ['5 : 8; height = 125 cm; No, 60 : 30 = 2 : 1 ≠ 5 : 8', false],
                ],
                'solution' => "Step 1: Simplest form of 80 : 50 = 8 : 5.\nStep 2: Set up 8 : 5 :: 200 : h => h = (5 × 200) / 8 = 125 cm.\nStep 3: Resized ratio = 60 : 30 = 2 : 1.\nStep 4: Since 2 : 1 ≠ 8 : 5 (sides were not multiplied by the same factor), the resized poster is distorted and not similar.\nAnswer: 8 : 5; height = 125 cm; No, 60 : 30 = 2 : 1 ≠ 8 : 5",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study (Earth’s Orbit Around the Sun):\nThe Earth travels approximately 940 million km around the Sun in 1 year (taken as 52 weeks).\n(a) Approximately how far does it travel in 1 week (to the nearest km)?\n(b) Approximately how far does it travel in 13 weeks (one quarter of a year)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['18,076,923 km in 1 week; 235 million km in 13 weeks', true],
                    ['18,076,923 km in 1 week; 200 million km in 13 weeks', false],
                    ['19,000,000 km in 1 week; 235 million km in 13 weeks', false],
                    ['18,076,923 km in 1 week; 470 million km in 13 weeks', false],
                ],
                'solution' => "Step 1: Distance in 1 week = 940,000,000 ÷ 52 ≈ 18,076,923 km.\nStep 2: 13 weeks is 13/52 = 1/4 of a year.\nStep 3: Distance in 13 weeks = 940 million ÷ 4 = 235 million km.\nAnswer: 18,076,923 km in 1 week; 235 million km in 13 weeks",
            ],
            [
                'name' => "[Board S5] Q37. Case Study (Orange Paint Mixing):\nAn artist mixes red and yellow paints in the ratio 3 : 5 to fill 1 bucket of orange paint.\n(a) What fraction of the bucket is red paint and what fraction is yellow paint?\n(b) If she adds 1 full bucket of yellow paint to this mixture, what is the new ratio of red paint to yellow paint?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Red = 3/8, Yellow = 5/8; new ratio 3 : 13', true],
                    ['Red = 3/8, Yellow = 5/8; new ratio 3 : 6', false],
                    ['Red = 3/5, Yellow = 5/3; new ratio 3 : 13', false],
                    ['Red = 3/8, Yellow = 5/8; new ratio 1 : 3', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 5 = 8, so red = 3/8 bucket and yellow = 5/8 bucket.\nStep 2: Adding 1 bucket of yellow gives yellow = 5/8 + 1 = 13/8 buckets.\nStep 3: New ratio = 3/8 : 13/8 = 3 : 13.\nAnswer: Red = 3/8, Yellow = 5/8; new ratio 3 : 13",
            ],
            [
                'name' => "[Board S5] Q38. Case Study (Cupro-Nickel Coin Batch):\nA mint produces ₹10 coins using a cupro-nickel alloy (copper : nickel = 3 : 1). Each coin weighs 7.74 g.\n(a) How much copper and nickel are used in 1,000 coins (in kg)?\n(b) If copper costs ₹906/kg and nickel costs ₹1,341/kg, find the total metal cost for 1,000 coins.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['5.805 kg copper, 1.935 kg nickel; Total cost = ₹7,854.17 (approx.)', true],
                    ['5.805 kg copper, 1.935 kg nickel; Total cost = ₹6,854.17 (approx.)', false],
                    ['5.000 kg copper, 2.740 kg nickel; Total cost = ₹8,204.34 (approx.)', false],
                    ['5.805 kg copper, 1.935 kg nickel; Total cost = ₹8,500.00 (approx.)', false],
                ],
                'solution' => "Step 1: Total mass of 1,000 coins = 1,000 × 7.74 g = 7,740 g = 7.74 kg.\nStep 2: Copper = (3/4) × 7.74 = 5.805 kg; Nickel = (1/4) × 7.74 = 1.935 kg.\nStep 3: Copper cost = 5.805 × 906 = ₹5,259.33.\nStep 4: Nickel cost = 1.935 × 1,341 = ₹2,594.835.\nStep 5: Total cost = 5,259.33 + 2,594.835 = ₹7,854.165 ≈ ₹7,854.17.\nAnswer: 5.805 kg copper, 1.935 kg nickel; Total cost = ₹7,854.17 (approx.)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-1, Board Set-5',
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
