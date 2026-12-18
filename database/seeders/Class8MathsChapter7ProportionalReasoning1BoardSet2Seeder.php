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

class Class8MathsChapter7ProportionalReasoning1BoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. By what factor should we multiply the terms of 60 : 40 to obtain 90 : 60?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/2', true],
                    ['2/3', false],
                    ['2', false],
                    ['3', false],
                ],
                'solution' => "Step 1: Divide the new first term by the original first term: 90 ÷ 60 = 3/2.\nStep 2: Verify with the second term: 40 × (3/2) = 60.\nAnswer: 3/2",
            ],
            [
                'name' => '[Board S2] Q2. Which of the following ratios is proportional to 4 : 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 : 36', true],
                    ['8 : 27', false],
                    ['12 : 18', false],
                    ['6 : 11', false],
                ],
                'solution' => "Step 1: Multiply both terms of 4 : 9 by 4: (4 × 4) : (9 × 4) = 16 : 36.\nStep 2: All other options do not simplify to 4 : 9.\nAnswer: 16 : 36",
            ],
            [
                'name' => '[Board S2] Q3. Which of the following statements of proportion is FALSE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 : 3 :: 24 : 6', true],
                    ['24 : 8 :: 9 : 3', false],
                    ['21 : 6 :: 35 : 10', false],
                    ['4 : 7 :: 12 : 21', false],
                ],
                'solution' => "Step 1: Check 8 : 3 :: 24 : 6 by cross-multiplying: 8 × 6 = 48 and 3 × 24 = 72.\nStep 2: Since 48 ≠ 72, 8 : 3 :: 24 : 6 is false.\nAnswer: 8 : 3 :: 24 : 6",
            ],
            [
                'name' => '[Board S2] Q4. If 18 : 24 :: 20 : x, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['80/3', true],
                    ['26', false],
                    ['60/4', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Simplify 18 : 24 to 3 : 4.\nStep 2: Cross-multiply 3 : 4 :: 20 : x: 3x = 4 × 20 = 80.\nStep 3: x = 80/3.\nAnswer: 80/3",
            ],
            [
                'name' => '[Board S2] Q5. If a quantity x is divided in the ratio m : n, the first part is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['m × x / (m + n)', true],
                    ['n × x / (m + n)', false],
                    ['(m + n) × x / m', false],
                    ['m × x / n', false],
                ],
                'solution' => "Step 1: Total number of equal groups is m + n, so each group has size x / (m + n).\nStep 2: The first part has m groups, so its quantity is m × x / (m + n).\nAnswer: m × x / (m + n)",
            ],
            [
                'name' => '[Board S2] Q6. Manjunath mixes 300 mL of coffee decoction with 600 mL of milk. Compared to his regular coffee (15 mL decoction : 35 mL milk), this coffee is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Stronger', true],
                    ['Lighter', false],
                    ['Regular', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: Regular ratio is 15 : 35 = 3 : 7 (decoction fraction = 3/10 = 0.30).\nStep 2: New ratio is 300 : 600 = 1 : 2 (decoction fraction = 1/3 ≈ 0.333).\nStep 3: Since 1/3 > 3/10, the coffee has a higher proportion of decoction and is stronger.\nAnswer: Stronger",
            ],
            [
                'name' => '[Board S2] Q7. If 42 counters are shared between two friends in the ratio 4 : 3, how many counters does each get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 and 18', true],
                    ['28 and 14', false],
                    ['21 and 21', false],
                    ['20 and 22', false],
                ],
                'solution' => "Step 1: Total groups = 4 + 3 = 7.\nStep 2: Size of each group = 42 ÷ 7 = 6.\nStep 3: Parts are 4 × 6 = 24 and 3 × 6 = 18.\nAnswer: 24 and 18",
            ],
            [
                'name' => '[Board S2] Q8. What is the simplest form of the ratio of grey bricks to coloured bricks in a pattern block having 9 grey bricks and 6 coloured bricks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 : 2', true],
                    ['2 : 3', false],
                    ['9 : 6', false],
                    ['4 : 3', false],
                ],
                'solution' => "Step 1: Ratio is 9 : 6.\nStep 2: Divide both terms by their HCF, 3: (9 ÷ 3) : (6 ÷ 3) = 3 : 2.\nAnswer: 3 : 2",
            ],
            [
                'name' => '[Board S2] Q9. 1 acre is equal to how many square feet?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43,560 sq. ft', true],
                    ['10,000 sq. ft', false],
                    ['10.764 sq. ft', false],
                    ['4,356 sq. ft', false],
                ],
                'solution' => "Step 1: From the chapter’s unit conversion reference, 1 acre = 43,560 square feet.\nAnswer: 43,560 sq. ft",
            ],
            [
                'name' => '[Board S2] Q10. What is 68°F on the Celsius scale?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20°C', true],
                    ['25°C', false],
                    ['18°C', false],
                    ['36°C', false],
                ],
                'solution' => "Step 1: Use Celsius = (5/9) × (Fahrenheit − 32).\nStep 2: Substitute 68: (5/9) × (68 − 32) = (5/9) × 36 = 20°C.\nAnswer: 20°C",
            ],
            [
                'name' => '[Board S2] Q11. A crane of height 155 cm has its neck and the rest of its body in the ratio 4 : 6. How tall is the crane’s neck?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['62 cm', true],
                    ['93 cm', false],
                    ['60 cm', false],
                    ['77.5 cm', false],
                ],
                'solution' => "Step 1: Total parts = 4 + 6 = 10.\nStep 2: Neck height = (4/10) × 155 = 62 cm.\nAnswer: 62 cm",
            ],
            [
                'name' => '[Board S2] Q12. A 6 mL shampoo sachet costs ₹2 and a 180 mL bottle costs ₹154. Are volume and price proportional?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 6 : 180 (1 : 30) is not equal to 2 : 154 (1 : 77)', true],
                    ['Yes, both ratios simplify to 1 : 30', false],
                    ['Yes, because 180 is a multiple of 6', false],
                    ['No, because 154 is not divisible by 6', false],
                ],
                'solution' => "Step 1: Volume ratio = 6 : 180 = 1 : 30.\nStep 2: Price ratio = 2 : 154 = 1 : 77.\nStep 3: Since 1 : 30 ≠ 1 : 77, they are not proportional.\nAnswer: No, because 6 : 180 (1 : 30) is not equal to 2 : 154 (1 : 77)",
            ],
            [
                'name' => '[Board S2] Q13. If 1 metre = 3.281 feet, how many feet are in 10 metres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32.81 feet', true],
                    ['3.281 feet', false],
                    ['328.1 feet', false],
                    ['30.48 feet', false],
                ],
                'solution' => "Step 1: Multiply 10 by 3.281: 10 × 3.281 = 32.81 feet.\nAnswer: 32.81 feet",
            ],
            [
                'name' => '[Board S2] Q14. In a mixture of red and yellow paint in the ratio 3 : 5 (1 bucket total), another full bucket of yellow paint is added. What is the new ratio of red to yellow paint?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 : 13', true],
                    ['3 : 6', false],
                    ['4 : 5', false],
                    ['3 : 8', false],
                ],
                'solution' => "Step 1: In 1 bucket, red = 3/8 and yellow = 5/8.\nStep 2: Adding 1 bucket of yellow makes yellow = 5/8 + 1 = 13/8.\nStep 3: New ratio = 3/8 : 13/8 = 3 : 13.\nAnswer: 3 : 13",
            ],
            [
                'name' => '[Board S2] Q15. Which of the following pairs of ratios is proportional?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 : 8 and 9 : 3', true],
                    ['12 : 18 and 28 : 12', false],
                    ['15 : 35 and 20 : 30', false],
                    ['10 : 40 and 2 : 10', false],
                ],
                'solution' => "Step 1: 24 : 8 = 3 : 1 and 9 : 3 = 3 : 1.\nStep 2: Since both simplify to 3 : 1, they are proportional.\nAnswer: 24 : 8 and 9 : 3",
            ],
            [
                'name' => '[Board S2] Q16. If 12 counters are shared between two people in the ratio 3 : 1, how many counters does each person get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 and 3', true],
                    ['8 and 4', false],
                    ['6 and 6', false],
                    ['10 and 2', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 1 = 4.\nStep 2: Size of each part = 12 ÷ 4 = 3.\nStep 3: Shares are 3 × 3 = 9 and 1 × 3 = 3.\nAnswer: 9 and 3",
            ],
            [
                'name' => '[Board S2] Q17. Approximately how many acres are equal to 1 hectare?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2.471 acres', true],
                    ['10.764 acres', false],
                    ['3.281 acres', false],
                    ['1.471 acres', false],
                ],
                'solution' => "Step 1: From standard unit conversions, 1 hectare = 2.471 acres.\nAnswer: 2.471 acres",
            ],
            [
                'name' => '[Board S2] Q18. If 150 : 90 :: 200 : x, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120', true],
                    ['144', false],
                    ['135', false],
                    ['110', false],
                ],
                'solution' => "Step 1: Cross-multiply: 150x = 90 × 200 = 18,000.\nStep 2: x = 18,000 ÷ 150 = 120.\nAnswer: 120",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): Puneeth’s father took 2 hours at 50 km/h to travel from Lucknow to Kanpur. At 75 km/h, the problem cannot be modelled as 50 : 2 :: 75 : x.\nReason (R): When speed increases over the same distance, travel time decreases rather than increasing proportionally.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Setting 50 : 2 :: 75 : x would give x = 3 hours (more time at higher speed!), which is wrong. A is true.\nStep 2: Speed and time for a fixed distance vary inversely, not directly. R is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): The ratio 24 : 56 represents the same coffee strength as Manjunath’s regular filter coffee (15 mL decoction : 35 mL milk).\nReason (R): Both 24 : 56 and 15 : 35 reduce to 3 : 7 in their simplest form.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 24 : 56 ÷ 8 = 3 : 7, and 15 : 35 ÷ 5 = 3 : 7.\nStep 2: Since both ratios have the same simplest form 3 : 7, they are proportional and represent the same coffee strength. Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Fill in the missing numbers in the ratios proportional to 14 : 21: (i) ___ : 42 and (ii) 2 : ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 28 and (ii) 3', true],
                    ['(i) 28 and (ii) 4', false],
                    ['(i) 21 and (ii) 3', false],
                    ['(i) 35 and (ii) 3', false],
                ],
                'solution' => "Step 1: For (i), 42 is 2 × 21, so the first term is 2 × 14 = 28.\nStep 2: For (ii), divide 14 and 21 by their HCF 7 to get 2 : 3, so the missing term is 3.\nAnswer: (i) 28 and (ii) 3",
            ],
            [
                'name' => '[Board S2] Q22. A brick wall pattern block has 16 grey bricks and 12 coloured bricks. Express the ratio of grey bricks to coloured bricks in its simplest form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4 : 3', true],
                    ['3 : 4', false],
                    ['8 : 6', false],
                    ['16 : 12', false],
                ],
                'solution' => "Step 1: Ratio of grey bricks to coloured bricks = 16 : 12.\nStep 2: Divide both terms by their HCF, 4: (16 ÷ 4) : (12 ÷ 4) = 4 : 3.\nAnswer: 4 : 3",
            ],
            [
                'name' => '[Board S2] Q23. Convert 0°C and 100°C into degrees Fahrenheit.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['32°F and 212°F', true],
                    ['32°F and 180°F', false],
                    ['0°F and 212°F', false],
                    ['32°F and 132°F', false],
                ],
                'solution' => "Step 1: For 0°C: F = (9/5) × 0 + 32 = 32°F.\nStep 2: For 100°C: F = (9/5) × 100 + 32 = 180 + 32 = 212°F.\nAnswer: 32°F and 212°F",
            ],
            [
                'name' => '[Board S2] Q24. Two numbers are in the ratio 5 : 7 and their sum is 96. Find the two numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['40 and 56', true],
                    ['35 and 61', false],
                    ['45 and 51', false],
                    ['30 and 66', false],
                ],
                'solution' => "Step 1: Total parts = 5 + 7 = 12.\nStep 2: Value of 1 part = 96 ÷ 12 = 8.\nStep 3: Numbers are 5 × 8 = 40 and 7 × 8 = 56.\nAnswer: 40 and 56",
            ],
            [
                'name' => '[Board S2] Q25. Write 3 ratios that are proportional to 4 : 9.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 : 18, 12 : 27, 16 : 36', true],
                    ['8 : 18, 12 : 24, 16 : 36', false],
                    ['6 : 11, 8 : 13, 10 : 15', false],
                    ['4 : 18, 8 : 27, 12 : 36', false],
                ],
                'solution' => "Step 1: Multiply both terms of 4 : 9 by 2: 8 : 18.\nStep 2: Multiply both terms by 3: 12 : 27.\nStep 3: Multiply both terms by 4: 16 : 36.\nAnswer: 8 : 18, 12 : 27, 16 : 36",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. In Manjunath’s coffee shop, regular coffee has ratio 15 : 35 (decoction : milk). Classify these mixes as Regular, Stronger, or Lighter: (a) 150 mL : 500 mL, (b) 200 mL : 400 mL, (c) 100 mL : 300 mL.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Lighter, (b) Stronger, (c) Lighter', true],
                    ['(a) Stronger, (b) Lighter, (c) Regular', false],
                    ['(a) Lighter, (b) Regular, (c) Lighter', false],
                    ['(a) Stronger, (b) Stronger, (c) Lighter', false],
                ],
                'solution' => "Step 1: Regular ratio = 15 : 35 = 3 : 7 (decoction is 3/10 = 30% of total).\nStep 2: (a) 150 : 500 = 3 : 10 (decoction = 3/13 ≈ 23.1% < 30%) -> Lighter.\nStep 3: (b) 200 : 400 = 1 : 2 (decoction = 1/3 ≈ 33.3% > 30%) -> Stronger.\nStep 4: (c) 100 : 300 = 1 : 3 (decoction = 1/4 = 25% < 30%) -> Lighter.\nAnswer: (a) Lighter, (b) Stronger, (c) Lighter",
            ],
            [
                'name' => '[Board S2] Q27. Neelima is 3 years old and her mother’s age is 10 times her age. Find the ratio of Neelima’s age to her mother’s age now and when Neelima is 12 years old. Are the two ratios proportional?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 : 10 now and 4 : 13 later; Not proportional', true],
                    ['1 : 10 now and 1 : 10 later; Proportional', false],
                    ['1 : 10 now and 3 : 10 later; Not proportional', false],
                    ['3 : 10 now and 4 : 13 later; Not proportional', false],
                ],
                'solution' => "Step 1: Mother’s present age = 10 × 3 = 30 years. Ratio now = 3 : 30 = 1 : 10.\nStep 2: When Neelima is 12 (9 years later), mother’s age = 30 + 9 = 39 years.\nStep 3: Ratio then = 12 : 39 = 4 : 13.\nStep 4: Since 1 : 10 ≠ 4 : 13, the ratios are not proportional.\nAnswer: 1 : 10 now and 4 : 13 later; Not proportional",
            ],
            [
                'name' => '[Board S2] Q28. The Earth travels approximately 940 million kilometres around the Sun in a year (52 weeks). Approximately how many kilometres does it travel in a week (rounded to nearest whole number)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['18,076,923 km', true],
                    ['19,076,923 km', false],
                    ['18,000,000 km', false],
                    ['17,500,000 km', false],
                ],
                'solution' => "Step 1: 940 million km = 940,000,000 km.\nStep 2: Set up proportion: 940,000,000 : 52 :: x : 1.\nStep 3: x = 940,000,000 ÷ 52 = 18,076,923.07... ≈ 18,076,923 km.\nAnswer: 18,076,923 km",
            ],
            [
                'name' => '[Board S2] Q29. One acre of land costs ₹15,00,000. Using 1 acre = 43,560 sq. ft, find the approximate cost of 2,400 sq. ft of the same land (to the nearest rupee).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹82,645', true],
                    ['₹80,645', false],
                    ['₹85,000', false],
                    ['₹78,450', false],
                ],
                'solution' => "Step 1: 1 acre = 43,560 sq. ft.\nStep 2: Proportion: 43,560 : 15,00,000 :: 2,400 : x.\nStep 3: x = (15,00,000 × 2,400) / 43,560 = 3,600,000,000 / 43,560 ≈ ₹82,644.63 ≈ ₹82,645.\nAnswer: ₹82,645",
            ],
            [
                'name' => '[Board S2] Q30. A science lab solution of 240 mL contains acid and water in the ratio 1 : 5. Find the volume of acid and water. If 60 mL of water is added, what is the new ratio of acid to water?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['40 mL acid, 200 mL water; new ratio 2 : 13', true],
                    ['40 mL acid, 200 mL water; new ratio 1 : 6', false],
                    ['48 mL acid, 192 mL water; new ratio 1 : 5', false],
                    ['40 mL acid, 200 mL water; new ratio 4 : 25', false],
                ],
                'solution' => "Step 1: Total parts = 1 + 5 = 6. Acid = (1/6) × 240 = 40 mL; Water = (5/6) × 240 = 200 mL.\nStep 2: After adding 60 mL water, new water = 200 + 60 = 260 mL.\nStep 3: New ratio = 40 : 260 = 2 : 13.\nAnswer: 40 mL acid, 200 mL water; new ratio 2 : 13",
            ],
            [
                'name' => '[Board S2] Q31. A recipe for a dish for a family of 4 people uses 200 g of rice, 80 g of dal, and 12 mL of oil. Using proportional reasoning, find the quantities needed if 15 guests join the family (total 19 people)—wait: if the dish is cooked for 15 guests only (replacing 4 people), find the quantities needed for 15 guests.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['750 g rice, 300 g dal, 45 mL oil', true],
                    ['600 g rice, 240 g dal, 36 mL oil', false],
                    ['800 g rice, 320 g dal, 48 mL oil', false],
                    ['750 g rice, 280 g dal, 45 mL oil', false],
                ],
                'solution' => "Step 1: Factor of change from 4 people to 15 guests = 15 / 4 = 3.75.\nStep 2: Rice = 200 × (15/4) = 750 g.\nStep 3: Dal = 80 × (15/4) = 300 g; Oil = 12 × (15/4) = 45 mL.\nAnswer: 750 g rice, 300 g dal, 45 mL oil",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. A farmer applies 10 tonnes of cow manure for 1 acre of land (1 acre = 43,560 sq. ft, 1 tonne = 1,000 kg). He plans to grow tomatoes in a rectangular plot of size 200 ft by 500 ft. How much cow manure (in kg and in tonnes) should he buy?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['22,956.8 kg or 22.9568 tonnes (approx.)', true],
                    ['20,000 kg or 20 tonnes', false],
                    ['25,000 kg or 25 tonnes', false],
                    ['18,500 kg or 18.5 tonnes', false],
                ],
                'solution' => "Step 1: 10 tonnes = 10,000 kg and 1 acre = 43,560 sq. ft.\nStep 2: Area of plot = 200 × 500 = 100,000 sq. ft.\nStep 3: Set up proportion: 10,000 : 43,560 :: x : 100,000.\nStep 4: x = (100,000 × 10,000) / 43,560 ≈ 22,956.84 kg ≈ 22,956.8 kg.\nStep 5: In tonnes, 22,956.8 ÷ 1,000 = 22.9568 tonnes.\nAnswer: 22,956.8 kg or 22.9568 tonnes (approx.)",
            ],
            [
                'name' => '[Board S2] Q33. A 60 kg mixture of sand and cement has sand and cement in the ratio 7 : 3. (a) Find the weights of sand and cement. (b) How much cement must be added to make the ratio 3 : 2? (c) Instead, if 6 kg of sand were added to the original mixture, what would the new ratio be?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 42 kg sand, 18 kg cement; (b) 10 kg cement; (c) 8 : 3', true],
                    ['(a) 42 kg sand, 18 kg cement; (b) 8 kg cement; (c) 8 : 3', false],
                    ['(a) 40 kg sand, 20 kg cement; (b) 10 kg cement; (c) 23 : 10', false],
                    ['(a) 42 kg sand, 18 kg cement; (b) 10 kg cement; (c) 7 : 4', false],
                ],
                'solution' => "Step 1: Total parts = 7 + 3 = 10. Sand = (7/10) × 60 = 42 kg; Cement = (3/10) × 60 = 18 kg.\nStep 2: For ratio 3 : 2 :: 42 : c, c = (2/3) × 42 = 28 kg.\nStep 3: Cement to add = 28 − 18 = 10 kg.\nStep 4: If 6 kg sand is added to original 42 kg, sand becomes 48 kg while cement is 18 kg.\nStep 5: New ratio = 48 : 18 = 8 : 3.\nAnswer: (a) 42 kg sand, 18 kg cement; (b) 10 kg cement; (c) 8 : 3",
            ],
            [
                'name' => '[Board S2] Q34. Five digital images have dimensions (width × height in mm): A(60 × 40), B(40 × 20), C(30 × 20), D(90 × 60), E(60 × 60). (a) Write the width-to-height ratio of each image in simplest form. (b) Which images are similar to A, and what factor transforms A to each of them? (c) Explain why B is not similar to A even though both width and height decreased by 20 mm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['A,C,D = 3:2, B = 2:1, E = 1:1; C & D similar (factors 1/2 and 3/2); B changed by subtraction, not same factor', true],
                    ['A,B,C = 3:2, D = 3:2, E = 1:1; B,C,D similar; B is only smaller', false],
                    ['A,C,D = 3:2, B = 2:1, E = 1:1; only C similar (factor 1/2); B has even sides', false],
                    ['A,C,D = 2:3, B = 1:2, E = 1:1; C & D similar (factors 2 and 2/3); B is square', false],
                ],
                'solution' => "Step 1: Simplest ratios: A = 60:40 = 3:2; B = 40:20 = 2:1; C = 30:20 = 3:2; D = 90:60 = 3:2; E = 60:60 = 1:1.\nStep 2: Images C and D have the same simplest ratio 3 : 2 as A, so A, C, D are similar.\nStep 3: Factor from A to C is 30/60 = 1/2; from A to D is 90/60 = 3/2.\nStep 4: Comparing B to A, height halved (factor 1/2) while width became 40/60 = 2/3.\nStep 5: Since width and height were not multiplied by the same factor, B is distorted and not similar to A.\nAnswer: A,C,D = 3:2, B = 2:1, E = 1:1; C & D similar (factors 1/2 and 3/2); B changed by subtraction, not same factor",
            ],
            [
                'name' => '[Board S2] Q35. Three friends Aman, Binita, and Charan invested ₹40,000, ₹60,000, and ₹1,00,000 respectively in a stationery shop. At year-end they earned a profit of ₹50,000 and shared it in the ratio of their investments. Find each person’s share, and verify that their shares sum to ₹50,000.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Aman: ₹10,000, Binita: ₹15,000, Charan: ₹25,000', true],
                    ['Aman: ₹12,000, Binita: ₹18,000, Charan: ₹20,000', false],
                    ['Aman: ₹10,000, Binita: ₹20,000, Charan: ₹20,000', false],
                    ['Aman: ₹15,000, Binita: ₹15,000, Charan: ₹20,000', false],
                ],
                'solution' => "Step 1: Ratio of investments = 40,000 : 60,000 : 1,00,000.\nStep 2: Divide by HCF 20,000 to get simplest form 2 : 3 : 5.\nStep 3: Total parts = 2 + 3 + 5 = 10. Each part = 50,000 ÷ 10 = ₹5,000.\nStep 4: Aman = 2 × 5,000 = ₹10,000; Binita = 3 × 5,000 = ₹15,000; Charan = 5 × 5,000 = ₹25,000.\nStep 5: Check sum: 10,000 + 15,000 + 25,000 = ₹50,000.\nAnswer: Aman: ₹10,000, Binita: ₹15,000, Charan: ₹25,000",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study (Shampoo Container Pricing):\nA student recorded the prices of different sizes of the same shampoo:\n- Sachet: 6 mL for ₹2\n- Small Bottle: 180 mL for ₹154\n- Medium Bottle: 340 mL for ₹276\n- Large Bottle: 1,000 mL for ₹540\n(a) Find the price per 100 mL for the Small Bottle and the Large Bottle.\n(b) Why is the price-to-volume ratio not proportional across containers, and which bottle is more economical?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Small ≈ ₹85.56/100 mL, Large = ₹54/100 mL; Large Bottle is more economical (bulk packaging lowers unit cost)', true],
                    ['Small = ₹54/100 mL, Large = ₹85.56/100 mL; Small Bottle is more economical', false],
                    ['Small = ₹77/100 mL, Large = ₹54/100 mL; Both are proportional', false],
                    ['Small = ₹85.56/100 mL, Large = ₹540/100 mL; Sachet is most economical', false],
                ],
                'solution' => "Step 1: Small Bottle price per 100 mL = (154 / 180) × 100 ≈ ₹85.56.\nStep 2: Large Bottle price per 100 mL = (540 / 1000) × 100 = ₹54.\nStep 3: Sachet costs ₹2/6 mL ≈ ₹33.33/100 mL, while bottles differ due to packaging and bulk pricing.\nStep 4: Between Small and Large bottles, the Large Bottle (₹54 per 100 mL) is much more economical.\nAnswer: Small ≈ ₹85.56/100 mL, Large = ₹54/100 mL; Large Bottle is more economical (bulk packaging lowers unit cost)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study (Land Area & Unit Conversion):\nA school is developing a sports ground of area 2 hectares.\n(a) Express 2 hectares in square metres and in acres (using 1 hectare = 10,000 sq. m and 1 hectare = 2.471 acres).\n(b) If levelling costs ₹50 per sq. m, find the total levelling cost.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['20,000 sq. m and 4.942 acres; total cost ₹10,00,000', true],
                    ['2,000 sq. m and 4.942 acres; total cost ₹1,00,000', false],
                    ['20,000 sq. m and 2.471 acres; total cost ₹10,00,000', false],
                    ['20,000 sq. m and 4.942 acres; total cost ₹5,00,000', false],
                ],
                'solution' => "Step 1: 2 hectares = 2 × 10,000 = 20,000 sq. m.\nStep 2: In acres: 2 × 2.471 = 4.942 acres.\nStep 3: Total levelling cost = 20,000 × 50 = ₹10,00,000.\nAnswer: 20,000 sq. m and 4.942 acres; total cost ₹10,00,000",
            ],
            [
                'name' => "[Board S2] Q38. Case Study (Brick Wall Patterns):\nA decorative brick wall repeats two patterns:\n- Pattern A block has 9 grey bricks and 6 red bricks.\n- Pattern B block has 16 grey bricks and 12 brown bricks.\n(a) Find the ratio of grey to coloured bricks in each pattern in simplest form.\n(b) If Pattern A uses 135 grey bricks on a wall, how many red bricks are used?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Pattern A = 3 : 2, Pattern B = 4 : 3; 90 red bricks', true],
                    ['Pattern A = 3 : 2, Pattern B = 4 : 3; 60 red bricks', false],
                    ['Pattern A = 2 : 3, Pattern B = 3 : 4; 90 red bricks', false],
                    ['Pattern A = 3 : 2, Pattern B = 8 : 6; 105 red bricks', false],
                ],
                'solution' => "Step 1: Pattern A ratio = 9 : 6 = 3 : 2.\nStep 2: Pattern B ratio = 16 : 12 = 4 : 3.\nStep 3: For 135 grey bricks in Pattern A, set 3 : 2 :: 135 : x.\nStep 4: x = (2 × 135) / 3 = 90 red bricks.\nAnswer: Pattern A = 3 : 2, Pattern B = 4 : 3; 90 red bricks",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-1, Board Set-2',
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
