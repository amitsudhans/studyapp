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

class Class8MathsChapter7ProportionalReasoning1BoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Two rectangles have dimensions 15 cm × 10 cm and 45 cm × 30 cm. By what factor was the first rectangle enlarged to get the second?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1/3', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Divide new width by old width: 45 ÷ 15 = 3.\nStep 2: Verify height: 30 ÷ 10 = 3. Factor = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S4] Q2. What is the simplest form of the ratio 45 : 75?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 : 5', true],
                    ['5 : 3', false],
                    ['9 : 15', false],
                    ['1 : 2', false],
                ],
                'solution' => "Step 1: HCF of 45 and 75 is 15.\nStep 2: (45 ÷ 15) : (75 ÷ 15) = 3 : 5.\nAnswer: 3 : 5",
            ],
            [
                'name' => '[Board S4] Q3. If 7 : 12 :: 21 : x, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['24', false],
                    ['30', false],
                    ['42', false],
                ],
                'solution' => "Step 1: Since 7 × 3 = 21, multiply 12 by 3.\nStep 2: x = 12 × 3 = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S4] Q4. Which of the following pairs of ratios is NOT proportional?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 : 12 and 12 : 7', true],
                    ['10 : 15 and 2 : 3', false],
                    ['3 : 4 and 72 : 96', false],
                    ['6 : 10 and 18 : 30', false],
                ],
                'solution' => "Step 1: Cross-multiply 7 : 12 and 12 : 7: 7 × 7 = 49 and 12 × 12 = 144.\nStep 2: Since 49 ≠ 144, they are not proportional.\nAnswer: 7 : 12 and 12 : 7",
            ],
            [
                'name' => '[Board S4] Q5. In a ratio 5 : 8, for every 5 units of the first quantity, there are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 units of the second quantity', true],
                    ['3 units of the second quantity', false],
                    ['13 units of the second quantity', false],
                    ['40 units of the second quantity', false],
                ],
                'solution' => "Step 1: In a : b, for every a units of the first quantity, there are b units of the second quantity.\nAnswer: 8 units of the second quantity",
            ],
            [
                'name' => '[Board S4] Q6. A car uses 8 litres of petrol to travel 120 km. How much petrol will it need to travel 300 km at the same rate?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 litres', true],
                    ['16 litres', false],
                    ['24 litres', false],
                    ['18 litres', false],
                ],
                'solution' => "Step 1: 8 : 120 :: x : 300.\nStep 2: x = (8 × 300) / 120 = 2400 / 120 = 20 litres.\nAnswer: 20 litres",
            ],
            [
                'name' => '[Board S4] Q7. Divide ₹3,600 in the ratio 5 : 4. What is the larger part?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹2,000', true],
                    ['₹1,600', false],
                    ['₹2,400', false],
                    ['₹1,800', false],
                ],
                'solution' => "Step 1: Total parts = 5 + 4 = 9. Each part = 3600 ÷ 9 = ₹400.\nStep 2: Larger part = 5 × 400 = ₹2,000.\nAnswer: ₹2,000",
            ],
            [
                'name' => '[Board S4] Q8. A mixture of 70 L contains milk and water in the ratio 5 : 2. How much milk is in the mixture?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 L', true],
                    ['20 L', false],
                    ['45 L', false],
                    ['35 L', false],
                ],
                'solution' => "Step 1: Total parts = 5 + 2 = 7.\nStep 2: Milk = (5/7) × 70 = 50 L.\nAnswer: 50 L",
            ],
            [
                'name' => '[Board S4] Q9. 1 millilitre (mL) is equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cubic centimetre (cc)', true],
                    ['10 cubic centimetres', false],
                    ['100 cubic centimetres', false],
                    ['1,000 cubic centimetres', false],
                ],
                'solution' => "Step 1: From the volume conversion table, 1 millilitre (mL) = 1 cubic centimetre (cc).\nAnswer: 1 cubic centimetre (cc)",
            ],
            [
                'name' => '[Board S4] Q10. What is 50°F in degrees Celsius?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10°C', true],
                    ['15°C', false],
                    ['18°C', false],
                    ['20°C', false],
                ],
                'solution' => "Step 1: C = (5/9) × (50 − 32) = (5/9) × 18 = 10°C.\nAnswer: 10°C",
            ],
            [
                'name' => '[Board S4] Q11. If 18 : 24 :: x : 40, what is x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['28', false],
                    ['32', false],
                    ['36', false],
                ],
                'solution' => "Step 1: 18 : 24 = 3 : 4.\nStep 2: 3 : 4 :: x : 40 => x = 3 × 10 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S4] Q12. A 15-minute shower uses 180 litres of water. At the same flow rate, how much water is used in 5 minutes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60 litres', true],
                    ['45 litres', false],
                    ['90 litres', false],
                    ['75 litres', false],
                ],
                'solution' => "Step 1: 15 : 180 :: 5 : x.\nStep 2: Since 5 = 15 ÷ 3, x = 180 ÷ 3 = 60 litres.\nAnswer: 60 litres",
            ],
            [
                'name' => '[Board S4] Q13. In a school, the ratio of teachers to students is 1 : 34. If there are 510 students, how many teachers are there?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['17', false],
                    ['12', false],
                    ['18', false],
                ],
                'solution' => "Step 1: 1 : 34 :: x : 510.\nStep 2: x = 510 ÷ 34 = 15 teachers.\nAnswer: 15",
            ],
            [
                'name' => '[Board S4] Q14. A map has a scale of 1 cm : 25 km. Two towns are 6.4 cm apart on the map. What is the actual distance between them?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['160 km', true],
                    ['150 km', false],
                    ['175 km', false],
                    ['140 km', false],
                ],
                'solution' => "Step 1: 1 : 25 :: 6.4 : d.\nStep 2: d = 6.4 × 25 = 160 km.\nAnswer: 160 km",
            ],
            [
                'name' => '[Board S4] Q15. If 240 mL of solution has acid and water in ratio 1 : 5, how much water is present?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200 mL', true],
                    ['40 mL', false],
                    ['180 mL', false],
                    ['210 mL', false],
                ],
                'solution' => "Step 1: Total parts = 1 + 5 = 6.\nStep 2: Water = (5/6) × 240 = 200 mL.\nAnswer: 200 mL",
            ],
            [
                'name' => '[Board S4] Q16. A 40 kg mixture of sand and cement has ratio 3 : 1. How much sand is in the mixture?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 kg', true],
                    ['10 kg', false],
                    ['25 kg', false],
                    ['32 kg', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 1 = 4.\nStep 2: Sand = (3/4) × 40 = 30 kg.\nAnswer: 30 kg",
            ],
            [
                'name' => '[Board S4] Q17. In the Trairasika formula ichchhaphala = (phala × ichchha) / pramana, which term corresponds to ‘a’ in a : b :: c : d?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['pramana', true],
                    ['phala', false],
                    ['ichchha', false],
                    ['ichchhaphala', false],
                ],
                'solution' => "Step 1: Aryabhata’s correspondence is pramana : phala :: ichchha : ichchhaphala, so ‘a’ is pramana.\nAnswer: pramana",
            ],
            [
                'name' => '[Board S4] Q18. If 3.5 metres of cloth costs ₹280, what is the cost of 1 metre of cloth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹80', true],
                    ['₹70', false],
                    ['₹90', false],
                    ['₹75', false],
                ],
                'solution' => "Step 1: 3.5 : 280 :: 1 : x => x = 280 ÷ 3.5 = 2800 ÷ 35 = ₹80.\nAnswer: ₹80",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): An image of dimensions 90 mm × 60 mm looks similar to an image of dimensions 30 mm × 20 mm.\nReason (R): Both ratios 90 : 60 and 30 : 20 simplify to 3 : 2, showing that width and height changed by the same factor.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 90 : 60 = 3 : 2 and 30 : 20 = 3 : 2. Factor from 90×60 to 30×20 is 1/3 for both dimensions.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A 60°C day is hotter than a 122°F day.\nReason (R): On the Celsius scale, 122°F equals 50°C.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Convert 122°F: C = (5/9) × (122 − 32) = (5/9) × 90 = 50°C.\nStep 2: Since 60°C > 50°C, 60°C is hotter than 122°F. Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Check whether 21 : 6 :: 35 : 10 is a true proportion using cross multiplication.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['True, because 21 × 10 = 210 and 6 × 35 = 210', true],
                    ['False, because 21 × 10 ≠ 6 × 35', false],
                    ['True, because 21 × 35 = 6 × 10', false],
                    ['False, because 21 and 35 are odd', false],
                ],
                'solution' => "Step 1: Compute ad = 21 × 10 = 210.\nStep 2: Compute bc = 6 × 35 = 210.\nStep 3: Since ad = bc, the proportion 21 : 6 :: 35 : 10 is true.\nAnswer: True, because 21 × 10 = 210 and 6 × 35 = 210",
            ],
            [
                'name' => '[Board S4] Q22. Convert 15°C to Fahrenheit.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['59°F', true],
                    ['54°F', false],
                    ['63°F', false],
                    ['49°F', false],
                ],
                'solution' => "Step 1: F = (9/5) × 15 + 32 = 27 + 32 = 59°F.\nAnswer: 59°F",
            ],
            [
                'name' => '[Board S4] Q23. Divide ₹6,300 between Meera and Kabir in the ratio 4 : 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Meera: ₹2,800, Kabir: ₹3,500', true],
                    ['Meera: ₹3,500, Kabir: ₹2,800', false],
                    ['Meera: ₹2,700, Kabir: ₹3,600', false],
                    ['Meera: ₹3,000, Kabir: ₹3,300', false],
                ],
                'solution' => "Step 1: Total parts = 4 + 5 = 9. Each part = 6300 ÷ 9 = ₹700.\nStep 2: Meera = 4 × 700 = ₹2,800; Kabir = 5 × 700 = ₹3,500.\nAnswer: Meera: ₹2,800, Kabir: ₹3,500",
            ],
            [
                'name' => '[Board S4] Q24. Find the missing term: 14 : 21 :: 6 : ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9', true],
                    ['10', false],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Model as 14y = 6 => y = 6/14 = 3/7.\nStep 2: Multiply 21 by 3/7: 21 × (3/7) = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q25. A cyclist covers 45 km in 150 minutes. At the same speed, how far will she travel in 2 hours?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36 km', true],
                    ['30 km', false],
                    ['40 km', false],
                    ['32 km', false],
                ],
                'solution' => "Step 1: 2 hours = 120 minutes.\nStep 2: 150 : 45 :: 120 : x => x = (45 × 120) / 150 = 36 km.\nAnswer: 36 km",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. A school hostel uses 24 kg of dal in 12 days for 60 students. Keeping the same number of days (12 days), how much dal is needed for 85 students?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['34 kg', true],
                    ['30 kg', false],
                    ['36 kg', false],
                    ['32 kg', false],
                ],
                'solution' => "Step 1: For fixed 12 days, dal is directly proportional to number of students: 60 : 24 :: 85 : x.\nStep 2: x = (24 × 85) / 60 = (2 × 85) / 5 = 2 × 17 = 34 kg.\nAnswer: 34 kg",
            ],
            [
                'name' => '[Board S4] Q27. A 180 cm tall person wants to check the crane’s neck-to-body ratio (4 : 6). If the person’s neck and rest of body were in the ratio 4 : 6, how tall would their neck and rest of body be?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Neck = 72 cm, Rest of body = 108 cm', true],
                    ['Neck = 60 cm, Rest of body = 120 cm', false],
                    ['Neck = 80 cm, Rest of body = 100 cm', false],
                    ['Neck = 75 cm, Rest of body = 105 cm', false],
                ],
                'solution' => "Step 1: Total parts = 4 + 6 = 10.\nStep 2: Neck = (4/10) × 180 = 72 cm.\nStep 3: Rest of body = (6/10) × 180 = 108 cm.\nAnswer: Neck = 72 cm, Rest of body = 108 cm",
            ],
            [
                'name' => '[Board S4] Q28. Two varieties of coffee are sold: Variety P sells 250 g for ₹175 and Variety Q sells 1 kg for ₹640. Are their weight-to-price ratios proportional? Which is more expensive per kg?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Not proportional (10:7 vs 25:16); Variety P is more expensive (₹700/kg vs ₹640/kg)', true],
                    ['Proportional (10:7); Both cost ₹700/kg', false],
                    ['Not proportional (10:7 vs 25:16); Variety Q is more expensive', false],
                    ['Not proportional (5:4 vs 25:16); Variety P is more expensive (₹720/kg)', false],
                ],
                'solution' => "Step 1: Variety P ratio (g : ₹) = 250 : 175 = 10 : 7.\nStep 2: Variety Q ratio (1 kg = 1000 g) = 1000 : 640 = 25 : 16.\nStep 3: Simplest forms differ, so not proportional. Cost of 1 kg of Variety P = 4 × ₹175 = ₹700 > ₹640, so Variety P is more expensive.\nAnswer: Not proportional (10:7 vs 25:16); Variety P is more expensive (₹700/kg vs ₹640/kg)",
            ],
            [
                'name' => '[Board S4] Q29. A 32-litre solution of acid and water has acid and water in the ratio 3 : 5. How much acid and water are in it? If 8 litres of acid are added, what is the new ratio of acid to water?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 L acid, 20 L water; new ratio 1 : 1', true],
                    ['12 L acid, 20 L water; new ratio 4 : 5', false],
                    ['10 L acid, 22 L water; new ratio 9 : 11', false],
                    ['12 L acid, 20 L water; new ratio 3 : 4', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 5 = 8. Each part = 32 ÷ 8 = 4 L.\nStep 2: Acid = 3 × 4 = 12 L; Water = 5 × 4 = 20 L.\nStep 3: After adding 8 L acid, new acid = 12 + 8 = 20 L.\nStep 4: New ratio = 20 : 20 = 1 : 1.\nAnswer: 12 L acid, 20 L water; new ratio 1 : 1",
            ],
            [
                'name' => '[Board S4] Q30. Convert a plot area of 2 acres into square feet and into square metres (using 1 acre = 43,560 sq. ft and 1 sq. m = 10.764 sq. ft, rounded to nearest integer).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['87,120 sq. ft and 8,094 sq. m', true],
                    ['43,560 sq. ft and 4,047 sq. m', false],
                    ['87,120 sq. ft and 8,500 sq. m', false],
                    ['86,120 sq. ft and 8,000 sq. m', false],
                ],
                'solution' => "Step 1: 2 acres = 2 × 43,560 = 87,120 sq. ft.\nStep 2: In sq. m = 87,120 ÷ 10.764 ≈ 8,093.65 ≈ 8,094 sq. m.\nAnswer: 87,120 sq. ft and 8,094 sq. m",
            ],
            [
                'name' => '[Board S4] Q31. Rohini’s age is 5 years and her father’s age is 35 years. Find the ratio of their ages now and after 5 years. Explain why the ratio changes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 : 7 now and 1 : 4 after 5 years; adding the same number to both terms changes the ratio', true],
                    ['1 : 7 now and 1 : 7 after 5 years; ratio stays constant', false],
                    ['1 : 6 now and 1 : 4 after 5 years; adding 5 changes the ratio', false],
                    ['1 : 7 now and 2 : 9 after 5 years; adding 5 changes the ratio', false],
                ],
                'solution' => "Step 1: Present ratio = 5 : 35 = 1 : 7.\nStep 2: After 5 years, ages are 10 and 40; ratio = 10 : 40 = 1 : 4.\nStep 3: Adding the same non-zero number (5) to both terms does not multiply them by a common factor, so the ratio changes.\nAnswer: 1 : 7 now and 1 : 4 after 5 years; adding the same number to both terms changes the ratio",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. A 72 kg mixture contains sand and cement in the ratio 5 : 3. (a) Find the weights of sand and cement. (b) How much cement should be added to make the ratio of sand to cement 3 : 2? (c) Verify the final ratio.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sand = 45 kg, Cement = 27 kg; add 3 kg cement (final 45 : 30 = 3 : 2)', true],
                    ['Sand = 45 kg, Cement = 27 kg; add 5 kg cement (final 45 : 32)', false],
                    ['Sand = 40 kg, Cement = 32 kg; add 3 kg cement', false],
                    ['Sand = 45 kg, Cement = 27 kg; add 6 kg cement (final 45 : 33)', false],
                ],
                'solution' => "Step 1: Total parts = 5 + 3 = 8. Each part = 72 ÷ 8 = 9 kg.\nStep 2: Sand = 5 × 9 = 45 kg; Cement = 3 × 9 = 27 kg.\nStep 3: For new ratio 3 : 2 :: 45 : c, c = (2/3) × 45 = 30 kg.\nStep 4: Cement to add = 30 − 27 = 3 kg.\nStep 5: Verify: 45 : 30 ÷ 15 = 3 : 2.\nAnswer: Sand = 45 kg, Cement = 27 kg; add 3 kg cement (final 45 : 30 = 3 : 2)",
            ],
            [
                'name' => '[Board S4] Q33. A wall of length 15 ft needs 2,175 bricks. (a) How many bricks are needed per foot? (b) A builder constructs a house with total wall length 120 ft (same height and thickness). How many bricks are needed? (c) If 10% extra bricks are ordered for wastage, how many bricks should be ordered?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['145 bricks/ft; 17,400 bricks; 19,140 bricks with 10% extra', true],
                    ['145 bricks/ft; 17,400 bricks; 18,400 bricks with 10% extra', false],
                    ['140 bricks/ft; 16,800 bricks; 18,480 bricks with 10% extra', false],
                    ['150 bricks/ft; 18,000 bricks; 19,800 bricks with 10% extra', false],
                ],
                'solution' => "Step 1: Bricks per foot = 2,175 ÷ 15 = 145 bricks/ft.\nStep 2: Bricks for 120 ft = 145 × 120 = 17,400 bricks.\nStep 3: 10% extra = 0.10 × 17,400 = 1,740 bricks.\nStep 4: Total bricks to order = 17,400 + 1,740 = 19,140 bricks.\nAnswer: 145 bricks/ft; 17,400 bricks; 19,140 bricks with 10% extra",
            ],
            [
                'name' => '[Board S4] Q34. Two pumps fill a tank. Pump A fills 600 mL in 12 seconds. Pump B fills 1.5 litres in 25 seconds. (a) Find the rate of each pump in mL per second. (b) Which pump is faster? (c) How long will the faster pump take to fill a 12-litre bucket?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Pump A: 50 mL/s, Pump B: 60 mL/s; Pump B is faster; 200 seconds (3 min 20 s)', true],
                    ['Pump A: 50 mL/s, Pump B: 60 mL/s; Pump B is faster; 240 seconds (4 min)', false],
                    ['Pump A: 60 mL/s, Pump B: 50 mL/s; Pump A is faster; 200 seconds', false],
                    ['Pump A: 50 mL/s, Pump B: 75 mL/s; Pump B is faster; 160 seconds', false],
                ],
                'solution' => "Step 1: Pump A rate = 600 ÷ 12 = 50 mL/s.\nStep 2: Pump B: 1.5 L = 1,500 mL, so rate = 1,500 ÷ 25 = 60 mL/s.\nStep 3: Pump B is faster (60 mL/s > 50 mL/s).\nStep 4: 12 litres = 12,000 mL. Time for Pump B = 12,000 ÷ 60 = 200 seconds (3 minutes 20 seconds).\nAnswer: Pump A: 50 mL/s, Pump B: 60 mL/s; Pump B is faster; 200 seconds (3 min 20 s)",
            ],
            [
                'name' => '[Board S4] Q35. An alloy of bronze is made by mixing copper and tin in the ratio 4 : 1. A statue weighs 25 kg. Copper costs ₹900 per kg and tin costs ₹2,400 per kg. (a) Find the mass of copper and tin in the statue. (b) Find the cost of copper, the cost of tin, and the total cost of the metals in the statue.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['20 kg copper, 5 kg tin; Copper ₹18,000, Tin ₹12,000, Total ₹30,000', true],
                    ['20 kg copper, 5 kg tin; Copper ₹18,000, Tin ₹10,000, Total ₹28,000', false],
                    ['15 kg copper, 10 kg tin; Copper ₹13,500, Tin ₹24,000, Total ₹37,500', false],
                    ['20 kg copper, 5 kg tin; Copper ₹20,000, Tin ₹12,000, Total ₹32,000', false],
                ],
                'solution' => "Step 1: Total parts = 4 + 1 = 5. Each part = 25 ÷ 5 = 5 kg.\nStep 2: Mass of copper = 4 × 5 = 20 kg; Mass of tin = 1 × 5 = 5 kg.\nStep 3: Cost of copper = 20 × 900 = ₹18,000.\nStep 4: Cost of tin = 5 × 2,400 = ₹12,000.\nStep 5: Total metal cost = 18,000 + 12,000 = ₹30,000.\nAnswer: 20 kg copper, 5 kg tin; Copper ₹18,000, Tin ₹12,000, Total ₹30,000",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study (Filter Coffee Shop):\nManjunath makes regular filter coffee with 15 mL decoction and 35 mL milk, stronger coffee with 20 mL decoction and 30 mL milk, and lighter coffee with 10 mL decoction and 40 mL milk.\n(a) Write all three decoction-to-milk ratios in simplest form.\n(b) To make 200 mL of stronger coffee, how many mL of decoction and milk are needed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Regular = 3:7, Stronger = 2:3, Lighter = 1:4; 80 mL decoction and 120 mL milk', true],
                    ['Regular = 3:7, Stronger = 2:3, Lighter = 1:4; 60 mL decoction and 140 mL milk', false],
                    ['Regular = 3:5, Stronger = 2:3, Lighter = 1:4; 80 mL decoction and 120 mL milk', false],
                    ['Regular = 3:7, Stronger = 3:2, Lighter = 1:4; 120 mL decoction and 80 mL milk', false],
                ],
                'solution' => "Step 1: Regular: 15 : 35 = 3 : 7; Stronger: 20 : 30 = 2 : 3; Lighter: 10 : 40 = 1 : 4.\nStep 2: For 200 mL of stronger coffee (2 : 3), total parts = 2 + 3 = 5.\nStep 3: Decoction = (2/5) × 200 = 80 mL; Milk = (3/5) × 200 = 120 mL.\nAnswer: Regular = 3:7, Stronger = 2:3, Lighter = 1:4; 80 mL decoction and 120 mL milk",
            ],
            [
                'name' => "[Board S4] Q37. Case Study (Farming Manure Calculation):\nA farmer applies 10 tonnes of manure per acre (1 acre = 43,560 sq. ft). He has a plot of 300 ft × 145.2 ft.\n(a) Find the area of the plot in sq. ft and in acres.\n(b) How many tonnes of manure does he need?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['43,560 sq. ft (1 acre); 10 tonnes of manure', true],
                    ['43,560 sq. ft (1 acre); 20 tonnes of manure', false],
                    ['45,000 sq. ft (1.03 acres); 10.3 tonnes of manure', false],
                    ['43,560 sq. ft (2 acres); 20 tonnes of manure', false],
                ],
                'solution' => "Step 1: Area = 300 × 145.2 = 43,560 sq. ft.\nStep 2: Since 1 acre = 43,560 sq. ft, the plot is exactly 1 acre.\nStep 3: Manure needed for 1 acre = 10 tonnes.\nAnswer: 43,560 sq. ft (1 acre); 10 tonnes of manure",
            ],
            [
                'name' => "[Board S4] Q38. Case Study (Compound Wall Construction):\nTwo masons build compound walls of the same height and thickness: Mason 1 builds a 75 ft wall with 5 bags of cement, and Mason 2 builds a 45 ft wall with 3 bags of cement.\n(a) Find the wall-length-to-cement-bags ratio for each mason in simplest form.\n(b) Are both walls equally strong? How many bags would be needed for a 120 ft wall at the same strength?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Both 15 : 1; Yes, equally strong; 8 bags for 120 ft', true],
                    ['Both 15 : 1; Yes, equally strong; 10 bags for 120 ft', false],
                    ['15 : 1 and 12 : 1; Mason 1 is stronger; 8 bags', false],
                    ['Both 25 : 1; Yes, equally strong; 6 bags', false],
                ],
                'solution' => "Step 1: Mason 1 ratio = 75 : 5 = 15 : 1; Mason 2 ratio = 45 : 3 = 15 : 1.\nStep 2: Since both ratios are equal (15 : 1), both walls are equally strong.\nStep 3: For 120 ft, 15 : 1 :: 120 : x => x = 120 ÷ 15 = 8 bags.\nAnswer: Both 15 : 1; Yes, equally strong; 8 bags for 120 ft",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-1, Board Set-4',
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
