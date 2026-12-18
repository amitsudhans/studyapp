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

class Class8MathsChapter7ProportionalReasoning1BoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. An image of width 60 mm and height 40 mm looks similar to another image if its width and height are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 mm and 20 mm', true],
                    ['40 mm and 20 mm', false],
                    ['60 mm and 60 mm', false],
                    ['50 mm and 30 mm', false],
                ],
                'solution' => "Step 1: Original ratio of width to height is 60 : 40 = 3 : 2.\nStep 2: Check 30 : 20 = 3 : 2 (both multiplied by factor 1/2).\nStep 3: 40 : 20 = 2 : 1, 60 : 60 = 1 : 1, and 50 : 30 = 5 : 3 are not equal to 3 : 2.\nAnswer: 30 mm and 20 mm",
            ],
            [
                'name' => '[Board S1] Q2. What is the simplest form of the ratio 90 : 60?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 : 2', true],
                    ['9 : 6', false],
                    ['2 : 3', false],
                    ['15 : 10', false],
                ],
                'solution' => "Step 1: Find the HCF of 90 and 60, which is 30.\nStep 2: Divide both terms by 30: (90 ÷ 30) : (60 ÷ 30) = 3 : 2.\nAnswer: 3 : 2",
            ],
            [
                'name' => '[Board S1] Q3. Which of the following statements of proportion is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 : 7 :: 12 : 21', true],
                    ['8 : 3 :: 24 : 6', false],
                    ['7 : 12 :: 12 : 7', false],
                    ['12 : 18 :: 28 : 12', false],
                ],
                'solution' => "Step 1: Cross-multiply 4 : 7 :: 12 : 21: 4 × 21 = 84 and 7 × 12 = 84.\nStep 2: Since ad = bc, 4 : 7 :: 12 : 21 is true.\nAnswer: 4 : 7 :: 12 : 21",
            ],
            [
                'name' => '[Board S1] Q4. If 14 : 21 :: 6 : x, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['12', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Simplify 14 : 21 by dividing by HCF 7 to get 2 : 3.\nStep 2: Use 2 : 3 :: 6 : x. Since 2 × 3 = 6, multiply 3 by 3.\nStep 3: x = 3 × 3 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S1] Q5. In a ratio a : b :: c : d, the cross multiplication property states that:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ad = bc', true],
                    ['ab = cd', false],
                    ['ac = bd', false],
                    ['a + d = b + c', false],
                ],
                'solution' => "Step 1: For a : b :: c : d, we have a/b = c/d.\nStep 2: Multiplying both sides by bd gives ad = bc.\nAnswer: ad = bc",
            ],
            [
                'name' => '[Board S1] Q6. In Aryabhata’s Rule of Three (Trairasika), if pramana is a, phala is b, and ichchha is c, then ichchhaphala (d) equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(b × c) / a', true],
                    ['(a × b) / c', false],
                    ['(a × c) / b', false],
                    ['(a + b) / c', false],
                ],
                'solution' => "Step 1: Aryabhata states: Multiply the phala (b) by the ichchha (c) and divide by the pramana (a).\nStep 2: Therefore, ichchhaphala d = (b × c) / a.\nAnswer: (b × c) / a",
            ],
            [
                'name' => '[Board S1] Q7. Manjunath’s regular filter coffee has 15 mL decoction and 35 mL milk. What is the simplest ratio of decoction to milk?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 : 7', true],
                    ['5 : 7', false],
                    ['1 : 2', false],
                    ['3 : 5', false],
                ],
                'solution' => "Step 1: The ratio is 15 : 35.\nStep 2: Divide both terms by their HCF, 5: (15 ÷ 5) : (35 ÷ 5) = 3 : 7.\nAnswer: 3 : 7",
            ],
            [
                'name' => '[Board S1] Q8. A cook makes 15 kg of rice for 120 students. On a rainy day, only 80 students attend. How much rice should he cook?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 kg', true],
                    ['12 kg', false],
                    ['8 kg', false],
                    ['9 kg', false],
                ],
                'solution' => "Step 1: Set up the proportion 120 : 15 :: 80 : x.\nStep 2: Cross-multiply: 120x = 15 × 80 = 1200.\nStep 3: x = 1200 / 120 = 10 kg.\nAnswer: 10 kg",
            ],
            [
                'name' => '[Board S1] Q9. If ₹4,500 is divided into two parts in the ratio 2 : 3, what is the smaller part?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹1,800', true],
                    ['₹2,700', false],
                    ['₹1,500', false],
                    ['₹2,250', false],
                ],
                'solution' => "Step 1: Total parts = 2 + 3 = 5.\nStep 2: Size of each part = 4500 ÷ 5 = ₹900.\nStep 3: Smaller part = 2 × 900 = ₹1,800.\nAnswer: ₹1,800",
            ],
            [
                'name' => '[Board S1] Q10. Anagh mixes 600 mL of orange juice with 900 mL of apple juice. What is the ratio of orange juice to apple juice in simplest form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 : 3', true],
                    ['3 : 2', false],
                    ['4 : 5', false],
                    ['6 : 9', false],
                ],
                'solution' => "Step 1: Ratio is 600 : 900.\nStep 2: Divide both terms by their HCF, 300: 600 ÷ 300 = 2 and 900 ÷ 300 = 3.\nStep 3: Simplest form is 2 : 3.\nAnswer: 2 : 3",
            ],
            [
                'name' => '[Board S1] Q11. How many cubic centimetres (cc) are equal to 1 litre?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,000 cc', true],
                    ['100 cc', false],
                    ['10,000 cc', false],
                    ['10 cc', false],
                ],
                'solution' => "Step 1: 1 mL = 1 cubic centimetre (cc).\nStep 2: Since 1 litre = 1,000 mL, 1 litre = 1,000 cc.\nAnswer: 1,000 cc",
            ],
            [
                'name' => '[Board S1] Q12. What is 25°C on the Fahrenheit scale?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['77°F', true],
                    ['67°F', false],
                    ['45°F', false],
                    ['82°F', false],
                ],
                'solution' => "Step 1: Use Fahrenheit = (9/5) × Celsius + 32.\nStep 2: Substitute 25: (9/5) × 25 + 32 = 45 + 32 = 77°F.\nAnswer: 77°F",
            ],
            [
                'name' => '[Board S1] Q13. The mass of equal volumes of gold and water are in the ratio 37 : 2. If 1 litre of water has mass 1 kg, what is the mass of 1 litre of gold?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18.5 kg', true],
                    ['37 kg', false],
                    ['17.5 kg', false],
                    ['74 kg', false],
                ],
                'solution' => "Step 1: Set up the proportion 37 : 2 :: x : 1.\nStep 2: Cross-multiply: 2x = 37 × 1.\nStep 3: x = 37 / 2 = 18.5 kg.\nAnswer: 18.5 kg",
            ],
            [
                'name' => '[Board S1] Q14. A tap takes 15 seconds to fill a 500 mL mug. How long will it take to fill a 10-litre bucket?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 minutes', true],
                    ['3 minutes', false],
                    ['4 minutes', false],
                    ['10 minutes', false],
                ],
                'solution' => "Step 1: Convert 10 litres to mL: 10 × 1000 = 10,000 mL.\nStep 2: Proportion: 500 : 15 :: 10,000 : t.\nStep 3: t = (15 × 10,000) / 500 = 300 seconds = 300 ÷ 60 = 5 minutes.\nAnswer: 5 minutes",
            ],
            [
                'name' => '[Board S1] Q15. Which of the following CANNOT be solved using direct proportionality (Rule of Three)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Time taken to travel a fixed distance when speed increases', true],
                    ['Cost of 12 pens given the cost of 4 pens', false],
                    ['Distance travelled at a constant speed in 4 hours given distance in 150 minutes', false],
                    ['Quantity of sugar needed for 18 glasses of lemonade given sugar for 6 glasses', false],
                ],
                'solution' => "Step 1: In direct proportion, both quantities increase or decrease by the same factor.\nStep 2: When speed increases over a fixed distance, travel time decreases, so it is not directly proportional.\nAnswer: Time taken to travel a fixed distance when speed increases",
            ],
            [
                'name' => '[Board S1] Q16. A 240 mL solution contains acid and water in the ratio 1 : 5. How much acid is in the solution?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 mL', true],
                    ['48 mL', false],
                    ['200 mL', false],
                    ['60 mL', false],
                ],
                'solution' => "Step 1: Total parts = 1 + 5 = 6.\nStep 2: Acid = (1 / 6) × 240 = 40 mL.\nAnswer: 40 mL",
            ],
            [
                'name' => '[Board S1] Q17. 1 hectare is equal to how many square metres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 sq. m', true],
                    ['1,000 sq. m', false],
                    ['43,560 sq. m', false],
                    ['100 sq. m', false],
                ],
                'solution' => "Step 1: From standard unit conversions, 1 hectare = 10,000 square metres.\nAnswer: 10,000 sq. m",
            ],
            [
                'name' => '[Board S1] Q18. Two ratios 21 : 6 and 35 : 10 are proportional because:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both reduce to 7 : 2 in simplest form', true],
                    ['Both reduce to 3 : 2 in simplest form', false],
                    ['Their difference is the same', false],
                    ['Both have even second terms', false],
                ],
                'solution' => "Step 1: 21 : 6 ÷ 3 = 7 : 2.\nStep 2: 35 : 10 ÷ 5 = 7 : 2.\nStep 3: Since both reduce to 7 : 2, they are proportional.\nAnswer: Both reduce to 7 : 2 in simplest form",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): When we add 9 to both terms of the ratio 3 : 30, the new ratio 12 : 39 is not proportional to 3 : 30.\nReason (R): Adding the same non-zero number to both terms of a ratio generally changes the ratio and does not preserve proportionality.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Check A: 3 : 30 simplifies to 1 : 10, while 12 : 39 simplifies to 4 : 13. Since 1 : 10 ≠ 4 : 13, A is true.\nStep 2: Check R: Adding the same non-zero number to both terms does not multiply them by a common factor (except when the ratio is 1 : 1), so R is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): A rectangle of 40 mm × 20 mm looks distorted compared to a rectangle of 60 mm × 40 mm.\nReason (R): The width and height of 40 mm × 20 mm were both reduced by subtracting 20 mm rather than multiplying by the same factor.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 60 : 40 = 3 : 2 while 40 : 20 = 2 : 1, so the 40 × 20 rectangle looks distorted (elongated). A is true.\nStep 2: Subtracting 20 mm from both dimensions changed height by factor 1/2 and width by factor 2/3, not the same factor. R is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Check whether the ratios 3 : 4 and 72 : 96 are proportional.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, both simplify to 3 : 4', true],
                    ['No, 72 : 96 simplifies to 4 : 5', false],
                    ['Yes, both simplify to 2 : 3', false],
                    ['No, because 72 and 96 are even', false],
                ],
                'solution' => "Step 1: 3 : 4 is already in its simplest form.\nStep 2: Find the HCF of 72 and 96, which is 24.\nStep 3: Divide both terms of 72 : 96 by 24: (72 ÷ 24) : (96 ÷ 24) = 3 : 4.\nStep 4: Since both ratios have the same simplest form (3 : 4), they are proportional.\nAnswer: Yes, both simplify to 3 : 4",
            ],
            [
                'name' => '[Board S1] Q22. Fill in the missing numbers in the ratios proportional to 18 : 24: (i) 3 : ___ and (ii) 27 : ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 4 and (ii) 36', true],
                    ['(i) 6 and (ii) 36', false],
                    ['(i) 4 and (ii) 32', false],
                    ['(i) 3 and (ii) 30', false],
                ],
                'solution' => "Step 1: Reduce 18 : 24 to simplest form by dividing by HCF 6 to get 3 : 4.\nStep 2: Therefore, for (i), 3 : 4 gives missing number 4.\nStep 3: For (ii), 3 × 9 = 27, so multiply 4 by 9: 4 × 9 = 36.\nAnswer: (i) 4 and (ii) 36",
            ],
            [
                'name' => '[Board S1] Q23. A car travels 90 km in 150 minutes. At the same speed, what distance will it cover in 4 hours?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['144 km', true],
                    ['120 km', false],
                    ['150 km', false],
                    ['160 km', false],
                ],
                'solution' => "Step 1: Convert 4 hours to minutes: 4 × 60 = 240 minutes.\nStep 2: Set up proportion: 150 : 90 :: 240 : x.\nStep 3: Cross-multiply: 150x = 240 × 90.\nStep 4: x = (240 × 90) / 150 = 144 km.\nAnswer: 144 km",
            ],
            [
                'name' => '[Board S1] Q24. To make soft idlis, rice and urad dal are mixed in the ratio 2 : 1. How many cups of rice and urad dal are needed for 6 cups of mixture?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4 cups rice and 2 cups urad dal', true],
                    ['3 cups rice and 3 cups urad dal', false],
                    ['5 cups rice and 1 cup urad dal', false],
                    ['2 cups rice and 4 cups urad dal', false],
                ],
                'solution' => "Step 1: Total parts in ratio 2 : 1 is 2 + 1 = 3.\nStep 2: Size of 1 part = 6 ÷ 3 = 2 cups.\nStep 3: Rice = 2 × 2 = 4 cups; Urad dal = 1 × 2 = 2 cups.\nAnswer: 4 cups rice and 2 cups urad dal",
            ],
            [
                'name' => '[Board S1] Q25. The ratio of teachers to students in School A is 5 : 170. In School B, there are 8 teachers and 272 students. Are the ratios proportional?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, both simplify to 1 : 34', true],
                    ['No, 8 : 272 simplifies to 1 : 32', false],
                    ['Yes, both simplify to 1 : 35', false],
                    ['No, because 5 and 8 are unequal', false],
                ],
                'solution' => "Step 1: Simplify School A’s ratio: 5 : 170 ÷ 5 = 1 : 34.\nStep 2: Simplify School B’s ratio: 8 : 272 ÷ 8 = 1 : 34.\nStep 3: Both ratios have simplest form 1 : 34, so they are proportional.\nAnswer: Yes, both simplify to 1 : 34",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Kesang made 6 glasses of lemonade using 10 spoons of sugar. Her father asked her to make 18 more glasses of lemonade with the same sweetness. How many spoons of sugar should she add?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['30 spoons of sugar', true],
                    ['20 spoons of sugar', false],
                    ['24 spoons of sugar', false],
                    ['36 spoons of sugar', false],
                ],
                'solution' => "Step 1: The ratio of glasses to spoons of sugar is 6 : 10.\nStep 2: Model the problem as 6 : 10 :: 18 : x.\nStep 3: Find factor of change: 18 ÷ 6 = 3.\nStep 4: Multiply 10 by 3: x = 10 × 3 = 30.\nAnswer: 30 spoons of sugar",
            ],
            [
                'name' => '[Board S1] Q27. Nitin built a 60 ft wall using 3 bags of cement, while Hari built a 40 ft wall using 2 bags of cement (same height and thickness). Nitin worried Hari’s wall was weaker. Is Nitin correct? Justify.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['No, both walls are equally strong as both have ratio 20 : 1', true],
                    ['Yes, Hari used fewer bags of cement', false],
                    ['No, Hari’s wall is stronger with ratio 15 : 1', false],
                    ['Yes, Nitin’s wall has ratio 30 : 1', false],
                ],
                'solution' => "Step 1: Ratio of wall length to cement bags for Nitin = 60 : 3 = 20 : 1.\nStep 2: Ratio of wall length to cement bags for Hari = 40 : 2 = 20 : 1.\nStep 3: Since both ratios are proportional (20 : 1), both walls have the same cement concentration and are equally strong.\nAnswer: No, both walls are equally strong as both have ratio 20 : 1",
            ],
            [
                'name' => '[Board S1] Q28. Prashanti invested ₹75,000 and Bhuvan invested ₹25,000 in a food cart business. They gained a profit of ₹4,000 and shared it in the ratio of their investments. Find each person’s share.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Prashanti: ₹3,000, Bhuvan: ₹1,000', true],
                    ['Prashanti: ₹2,500, Bhuvan: ₹1,500', false],
                    ['Prashanti: ₹3,200, Bhuvan: ₹800', false],
                    ['Prashanti: ₹2,000, Bhuvan: ₹2,000', false],
                ],
                'solution' => "Step 1: Ratio of investments = 75,000 : 25,000.\nStep 2: Divide both by 25,000 to get simplest form 3 : 1.\nStep 3: Total parts = 3 + 1 = 4; value of 1 part = 4000 ÷ 4 = ₹1,000.\nStep 4: Prashanti’s share = 3 × 1000 = ₹3,000; Bhuvan’s share = 1 × 1000 = ₹1,000.\nAnswer: Prashanti: ₹3,000, Bhuvan: ₹1,000",
            ],
            [
                'name' => '[Board S1] Q29. Blue and yellow paints are mixed in the ratio 3 : 5 to make 40 mL of green paint. Find the quantity of each colour. If 20 mL of yellow paint is added, what is the new ratio of blue to yellow?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 mL blue, 25 mL yellow; new ratio 1 : 3', true],
                    ['16 mL blue, 24 mL yellow; new ratio 2 : 5', false],
                    ['15 mL blue, 25 mL yellow; new ratio 3 : 7', false],
                    ['25 mL blue, 15 mL yellow; new ratio 5 : 7', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 5 = 8. Each part = 40 ÷ 8 = 5 mL.\nStep 2: Blue = 3 × 5 = 15 mL; Yellow = 5 × 5 = 25 mL.\nStep 3: After adding 20 mL yellow, new yellow = 25 + 20 = 45 mL.\nStep 4: New ratio of blue to yellow = 15 : 45 = 1 : 3.\nAnswer: 15 mL blue, 25 mL yellow; new ratio 1 : 3",
            ],
            [
                'name' => '[Board S1] Q30. Solve the ancient Lilavati problem: If 2 1/2 palas of saffron costs 3/7 niskas, what quantity of saffron can be bought for 9 niskas?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['52.5 palas', true],
                    ['45.5 palas', false],
                    ['21 palas', false],
                    ['31.5 palas', false],
                ],
                'solution' => "Step 1: Convert 2 1/2 palas = 5/2 palas.\nStep 2: Set up Rule of Three: (3/7) niskas : (5/2) palas :: 9 niskas : x palas.\nStep 3: x = [(5/2) × 9] ÷ (3/7) = (45/2) × (7/3) = 15 × 7 / 2 = 105 / 2 = 52.5 palas.\nAnswer: 52.5 palas",
            ],
            [
                'name' => '[Board S1] Q31. Harmain is 1 year old and her elder brother is 5 years old. What will be Harmain’s age when the ratio of her age to her brother’s age is 1 : 2?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 years', true],
                    ['3 years', false],
                    ['5 years', false],
                    ['6 years', false],
                ],
                'solution' => "Step 1: Let the ratio become 1 : 2 after x years.\nStep 2: Then (1 + x) : (5 + x) = 1 : 2.\nStep 3: Cross-multiply: 2(1 + x) = 5 + x => 2 + 2x = 5 + x => x = 3.\nStep 4: Harmain’s age after 3 years = 1 + 3 = 4 years.\nAnswer: 4 years",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. A mixture of 40 kg contains sand and cement in the ratio 3 : 1. Find the weights of sand and cement. How much cement should be added to make the ratio of sand to cement 5 : 2?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sand = 30 kg, Cement = 10 kg; add 2 kg cement', true],
                    ['Sand = 30 kg, Cement = 10 kg; add 4 kg cement', false],
                    ['Sand = 25 kg, Cement = 15 kg; add 2 kg cement', false],
                    ['Sand = 30 kg, Cement = 10 kg; add 5 kg cement', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 1 = 4.\nStep 2: Weight of sand = (3/4) × 40 = 30 kg.\nStep 3: Weight of cement = (1/4) × 40 = 10 kg.\nStep 4: Sand remains 30 kg. For the new ratio 5 : 2 :: 30 : c, c = (2/5) × 30 = 12 kg.\nStep 5: Cement to be added = 12 − 10 = 2 kg.\nAnswer: Sand = 30 kg, Cement = 10 kg; add 2 kg cement",
            ],
            [
                'name' => '[Board S1] Q33. A small farmer in Himachal Pradesh sells a 200 g packet of tea for ₹200, while an estate in Meghalaya sells a 1 kg packet for ₹800. Are the weight-to-price ratios proportional? Which tea is more expensive per kg, and by how much?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Not proportional (1 : 1 vs 5 : 4); Himachal tea is more expensive by ₹200 per kg', true],
                    ['Proportional (1 : 1); both cost the same per kg', false],
                    ['Not proportional (1 : 1 vs 4 : 5); Meghalaya tea is more expensive by ₹200 per kg', false],
                    ['Not proportional (2 : 1 vs 5 : 4); Himachal tea is more expensive by ₹400 per kg', false],
                ],
                'solution' => "Step 1: Himachal weight-to-price ratio (in g : ₹) = 200 : 200 = 1 : 1.\nStep 2: Convert 1 kg = 1000 g. Meghalaya ratio = 1000 : 800 = 5 : 4.\nStep 3: Since 1 : 1 ≠ 5 : 4, the ratios are not proportional.\nStep 4: Cost of 1 kg (5 × 200 g) Himachal tea = 5 × ₹200 = ₹1,000.\nStep 5: Meghalaya tea costs ₹800 per kg, so Himachal tea is more expensive by ₹1,000 − ₹800 = ₹200 per kg.\nAnswer: Not proportional (1 : 1 vs 5 : 4); Himachal tea is more expensive by ₹200 per kg",
            ],
            [
                'name' => '[Board S1] Q34. A mason is building a house whose outer and inner walls have lengths: 12 ft, 12 ft, 12 ft, 15 ft, 9 ft, 15 ft, 9 ft, 9 ft, 9 ft, and 6 ft (total 108 ft). If a 10-ft wall requires 1,450 bricks, how many bricks are needed in total? If bricks cost ₹8 each, find the total cost of bricks.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['15,660 bricks; total cost ₹1,25,280', true],
                    ['14,500 bricks; total cost ₹1,16,000', false],
                    ['15,660 bricks; total cost ₹1,20,000', false],
                    ['16,240 bricks; total cost ₹1,29,920', false],
                ],
                'solution' => "Step 1: Total length of walls = 12 + 12 + 12 + 15 + 9 + 15 + 9 + 9 + 9 + 6 = 108 ft.\nStep 2: Set up proportion: 10 : 1450 :: 108 : x.\nStep 3: Cross-multiply: 10x = 1450 × 108.\nStep 4: x = 145 × 108 = 15,660 bricks.\nStep 5: Total cost = 15,660 × 8 = ₹1,25,280.\nAnswer: 15,660 bricks; total cost ₹1,25,280",
            ],
            [
                'name' => '[Board S1] Q35. A tractor ploughs a field 4 times faster than a pair of oxen. A pair of oxen takes 6 hours to plough 1 acre. How long will (a) a pair of oxen and (b) a tractor take to plough a 20-acre field? Also find the ratio of time taken by the tractor to the oxen.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Oxen: 120 hours, Tractor: 30 hours; Ratio 1 : 4', true],
                    ['Oxen: 120 hours, Tractor: 40 hours; Ratio 1 : 3', false],
                    ['Oxen: 100 hours, Tractor: 25 hours; Ratio 1 : 4', false],
                    ['Oxen: 120 hours, Tractor: 30 hours; Ratio 4 : 1', false],
                ],
                'solution' => "Step 1: Time taken by oxen for 1 acre = 6 hours.\nStep 2: Time taken by oxen for 20 acres = 20 × 6 = 120 hours.\nStep 3: Since the tractor is 4 times faster, time for 1 acre = 6 / 4 = 1.5 hours.\nStep 4: Time taken by tractor for 20 acres = 20 × 1.5 = 30 hours.\nStep 5: Ratio of time taken by tractor to oxen = 30 : 120 = 1 : 4.\nAnswer: Oxen: 120 hours, Tractor: 30 hours; Ratio 1 : 4",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study (School Trip Buses):\nLast year, a school hired 3 buses for a trip carrying 162 students and teachers, with all buses completely full. This year, 204 students and teachers are going on the trip using the same type of buses.\n(a) What is the seating capacity of 1 bus?\n(b) How many buses must be hired this year, and how many seats will remain vacant?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['54 seats per bus; 4 buses needed with 12 vacant seats', true],
                    ['54 seats per bus; 4 buses needed with 0 vacant seats', false],
                    ['52 seats per bus; 4 buses needed with 4 vacant seats', false],
                    ['54 seats per bus; 3 buses needed with 42 left out', false],
                ],
                'solution' => "Step 1: Capacity of 1 bus = 162 ÷ 3 = 54 seats.\nStep 2: Using 3 : 162 :: x : 204, x = 204 / 54 = 34/9 = 3.777... buses.\nStep 3: Since buses must be a whole number, 4 buses are needed.\nStep 4: Total seats in 4 buses = 4 × 54 = 216 seats.\nStep 5: Vacant seats = 216 − 204 = 12 seats.\nAnswer: 54 seats per bus; 4 buses needed with 12 vacant seats",
            ],
            [
                'name' => "[Board S1] Q37. Case Study (Cupro-Nickel ₹10 Coin):\nA ₹10 coin is made of an alloy called cupro-nickel, where copper and nickel are mixed in the ratio 3 : 1. The total mass of the coin is 7.74 grams. Copper costs ₹906 per kg and nickel costs ₹1,341 per kg.\n(a) Find the mass of copper and nickel in one ₹10 coin.\n(b) Find the total cost of the metals in one ₹10 coin (rounded to 2 decimal places).",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Copper = 5.805 g, Nickel = 1.935 g; Total metal cost = ₹7.85', true],
                    ['Copper = 5.805 g, Nickel = 1.935 g; Total metal cost = ₹6.85', false],
                    ['Copper = 5.500 g, Nickel = 2.240 g; Total metal cost = ₹7.98', false],
                    ['Copper = 5.805 g, Nickel = 1.935 g; Total metal cost = ₹8.25', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 1 = 4.\nStep 2: Mass of copper = (3/4) × 7.74 = 5.805 g; Mass of nickel = (1/4) × 7.74 = 1.935 g.\nStep 3: Cost of copper = (5.805 / 1000) × 906 = ₹5.25933 ≈ ₹5.26.\nStep 4: Cost of nickel = (1.935 / 1000) × 1341 = ₹2.594835 ≈ ₹2.59.\nStep 5: Total metal cost = 5.26 + 2.59 = ₹7.85.\nAnswer: Copper = 5.805 g, Nickel = 1.935 g; Total metal cost = ₹7.85",
            ],
            [
                'name' => "[Board S1] Q38. Case Study (Population Density of Cities):\nThe area of Delhi is 1,484 sq. km with an approximate population of 30 million, while Mumbai has an area of 550 sq. km with an approximate population of 20 million.\n(a) Find the approximate number of persons per sq. km in Delhi and Mumbai (to the nearest integer).\n(b) Which city is more crowded?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Delhi ≈ 20,216 persons/sq. km, Mumbai ≈ 36,364 persons/sq. km; Mumbai is more crowded', true],
                    ['Delhi ≈ 20,216 persons/sq. km, Mumbai ≈ 36,364 persons/sq. km; Delhi is more crowded', false],
                    ['Delhi ≈ 25,000 persons/sq. km, Mumbai ≈ 30,000 persons/sq. km; Mumbai is more crowded', false],
                    ['Delhi ≈ 15,000 persons/sq. km, Mumbai ≈ 40,000 persons/sq. km; Mumbai is more crowded', false],
                ],
                'solution' => "Step 1: Delhi population density = 30,000,000 ÷ 1,484 ≈ 20,216 persons per sq. km.\nStep 2: Mumbai population density = 20,000,000 ÷ 550 ≈ 36,364 persons per sq. km.\nStep 3: Since 36,364 > 20,216, Mumbai has more people per sq. km and is more crowded.\nAnswer: Delhi ≈ 20,216 persons/sq. km, Mumbai ≈ 36,364 persons/sq. km; Mumbai is more crowded",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-1, Board Set-1',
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
