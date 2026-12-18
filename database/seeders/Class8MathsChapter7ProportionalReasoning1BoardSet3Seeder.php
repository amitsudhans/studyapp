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

class Class8MathsChapter7ProportionalReasoning1BoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. A rectangle has width 12 cm and height 8 cm. Which of the following rectangles is similar to it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Width 18 cm, height 12 cm', true],
                    ['Width 16 cm, height 12 cm', false],
                    ['Width 24 cm, height 12 cm', false],
                    ['Width 15 cm, height 11 cm', false],
                ],
                'solution' => "Step 1: Original ratio = 12 : 8 = 3 : 2.\nStep 2: 18 : 12 simplifies to 3 : 2 (multiplied by 3/2), so it is similar.\nAnswer: Width 18 cm, height 12 cm",
            ],
            [
                'name' => '[Board S3] Q2. In the ratio 60 : 40, the numbers 60 and 40 are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Terms of the ratio', true],
                    ['Factors of the ratio', false],
                    ['Products of the ratio', false],
                    ['Multiples of the ratio', false],
                ],
                'solution' => "Step 1: In a ratio a : b, the numbers a and b are called the terms of the ratio.\nAnswer: Terms of the ratio",
            ],
            [
                'name' => '[Board S3] Q3. If 18 : 24 :: 12 : x, find x.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['18', false],
                    ['15', false],
                    ['20', false],
                ],
                'solution' => "Step 1: Simplify 18 : 24 to 3 : 4.\nStep 2: Since 3 × 4 = 12, x = 4 × 4 = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S3] Q4. What is the HCF of 72 and 96 used to simplify the ratio 72 : 96?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['18', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Prime factorizations: 72 = 2^3 × 3^2 and 96 = 2^5 × 3.\nStep 2: HCF = 2^3 × 3 = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S3] Q5. Which symbol is used to denote that two ratios a : b and c : d are proportional?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['::', true],
                    [':', false],
                    ['~', false],
                    ['÷', false],
                ],
                'solution' => "Step 1: The symbol '::' indicates that two ratios are proportional: a : b :: c : d.\nAnswer: ::",
            ],
            [
                'name' => '[Board S3] Q6. A car travels 120 km in 2 hours at a constant speed. How far will it travel in 3 hours 30 minutes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['210 km', true],
                    ['180 km', false],
                    ['240 km', false],
                    ['200 km', false],
                ],
                'solution' => "Step 1: 2 hours = 120 min; 3 h 30 min = 210 min.\nStep 2: 120 : 120 :: 210 : x => x = 210 km.\nAnswer: 210 km",
            ],
            [
                'name' => '[Board S3] Q7. Divide 56 sweets between Ritu and Sita in the ratio 3 : 5. How many sweets does Sita get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', true],
                    ['21', false],
                    ['28', false],
                    ['40', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 5 = 8.\nStep 2: Each part = 56 ÷ 8 = 7.\nStep 3: Sita’s share = 5 × 7 = 35 sweets.\nAnswer: 35",
            ],
            [
                'name' => '[Board S3] Q8. A 150 mL orange drink has orange juice and water in the ratio 2 : 3. How much water is in the drink?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90 mL', true],
                    ['60 mL', false],
                    ['75 mL', false],
                    ['100 mL', false],
                ],
                'solution' => "Step 1: Total parts = 2 + 3 = 5.\nStep 2: Water = (3/5) × 150 = 90 mL.\nAnswer: 90 mL",
            ],
            [
                'name' => '[Board S3] Q9. 1 square metre is approximately equal to how many square feet?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10.764 sq. ft', true],
                    ['3.281 sq. ft', false],
                    ['43.560 sq. ft', false],
                    ['2.471 sq. ft', false],
                ],
                'solution' => "Step 1: From the chapter’s unit conversion table, 1 square metre = 10.764 square feet.\nAnswer: 10.764 sq. ft",
            ],
            [
                'name' => '[Board S3] Q10. What is 95°F on the Celsius scale?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35°C', true],
                    ['30°C', false],
                    ['40°C', false],
                    ['32°C', false],
                ],
                'solution' => "Step 1: C = (5/9) × (95 − 32) = (5/9) × 63 = 5 × 7 = 35°C.\nAnswer: 35°C",
            ],
            [
                'name' => '[Board S3] Q11. If 5 notebooks cost ₹125, what is the cost of 12 such notebooks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹300', true],
                    ['₹250', false],
                    ['₹325', false],
                    ['₹275', false],
                ],
                'solution' => "Step 1: Proportion 5 : 125 :: 12 : x.\nStep 2: x = (125 × 12) / 5 = 25 × 12 = ₹300.\nAnswer: ₹300",
            ],
            [
                'name' => '[Board S3] Q12. Which of the following ratios is NOT proportional to 6 : 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 : 16', true],
                    ['3 : 5', false],
                    ['18 : 30', false],
                    ['12 : 20', false],
                ],
                'solution' => "Step 1: 6 : 10 simplifies to 3 : 5.\nStep 2: 9 : 16 is already in simplest form and ≠ 3 : 5.\nAnswer: 9 : 16",
            ],
            [
                'name' => '[Board S3] Q13. In a class, the ratio of boys to girls is 4 : 5. If there are 20 boys, how many girls are there?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['24', false],
                    ['16', false],
                    ['30', false],
                ],
                'solution' => "Step 1: 4 : 5 :: 20 : x.\nStep 2: Factor = 20 ÷ 4 = 5, so girls = 5 × 5 = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S3] Q14. A tap fills a 2-litre bottle in 40 seconds. How long will it take to fill a 500 mL glass?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 seconds', true],
                    ['20 seconds', false],
                    ['15 seconds', false],
                    ['5 seconds', false],
                ],
                'solution' => "Step 1: 2 litres = 2,000 mL.\nStep 2: 2000 : 40 :: 500 : t => t = (40 × 500) / 2000 = 10 seconds.\nAnswer: 10 seconds",
            ],
            [
                'name' => '[Board S3] Q15. If 10 : 40 :: x : 100, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['20', false],
                    ['40', false],
                    ['30', false],
                ],
                'solution' => "Step 1: 10 : 40 = 1 : 4.\nStep 2: 1 : 4 :: x : 100 => 4x = 100 => x = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S3] Q16. A 20 kg alloy of copper and zinc has copper and zinc in the ratio 3 : 2. How much zinc is in the alloy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 kg', true],
                    ['12 kg', false],
                    ['10 kg', false],
                    ['6 kg', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 2 = 5.\nStep 2: Zinc = (2/5) × 20 = 8 kg.\nAnswer: 8 kg",
            ],
            [
                'name' => '[Board S3] Q17. Which of these is equivalent to 1,000 mL?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 litre', true],
                    ['10 litres', false],
                    ['100 cc', false],
                    ['0.1 litre', false],
                ],
                'solution' => "Step 1: 1 litre = 1,000 mL = 1,000 cc.\nAnswer: 1 litre",
            ],
            [
                'name' => '[Board S3] Q18. Two partners A and B invest ₹30,000 and ₹45,000 respectively. What is the simplest ratio of their investments?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 : 3', true],
                    ['3 : 4', false],
                    ['3 : 2', false],
                    ['4 : 5', false],
                ],
                'solution' => "Step 1: Divide 30,000 : 45,000 by HCF 15,000.\nStep 2: 30,000 ÷ 15,000 = 2; 45,000 ÷ 15,000 = 3.\nStep 3: Ratio = 2 : 3.\nAnswer: 2 : 3",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): The ratios 200 g : ₹200 and 1 kg : ₹800 cannot be compared directly as 200 : 200 and 1 : 800.\nReason (R): To compare ratios of the same kind of quantities, both quantities must be expressed in the same unit (e.g., grams).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Writing 1 : 800 uses kg while 200 : 200 uses grams, so direct comparison is invalid. A is true.\nStep 2: Converting 1 kg to 1,000 g gives 1000 : 800 = 5 : 4, which can then be compared with 200 : 200 = 1 : 1. R is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): Dividing ₹1,200 in the ratio 1 : 2 : 3 gives ₹200, ₹400, and ₹600.\nReason (R): The total number of equal parts is 1 + 2 + 3 = 6, and each part equals ₹1,200 ÷ 6 = ₹200.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Total parts = 1 + 2 + 3 = 6, each part = ₹200.\nStep 2: Shares are 1 × 200 = ₹200, 2 × 200 = ₹400, 3 × 200 = ₹600. Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Check if 12 : 18 and 28 : 42 are proportional.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, both simplify to 2 : 3', true],
                    ['No, 28 : 42 simplifies to 4 : 7', false],
                    ['Yes, both simplify to 3 : 4', false],
                    ['No, because 12 × 42 ≠ 18 × 28', false],
                ],
                'solution' => "Step 1: Simplify 12 : 18 by dividing by 6: 2 : 3.\nStep 2: Simplify 28 : 42 by dividing by 14: 2 : 3.\nStep 3: Both reduce to 2 : 3, so they are proportional.\nAnswer: Yes, both simplify to 2 : 3",
            ],
            [
                'name' => '[Board S3] Q22. Convert 40°C into degrees Fahrenheit.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['104°F', true],
                    ['98°F', false],
                    ['108°F', false],
                    ['100°F', false],
                ],
                'solution' => "Step 1: F = (9/5) × C + 32.\nStep 2: F = (9/5) × 40 + 32 = 9 × 8 + 32 = 72 + 32 = 104°F.\nAnswer: 104°F",
            ],
            [
                'name' => '[Board S3] Q23. A 15-metre rope is cut into two pieces in the ratio 2 : 3. Find the length of each piece.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 m and 9 m', true],
                    ['5 m and 10 m', false],
                    ['7 m and 8 m', false],
                    ['4 m and 11 m', false],
                ],
                'solution' => "Step 1: Total parts = 2 + 3 = 5.\nStep 2: Length of 1 part = 15 ÷ 5 = 3 m.\nStep 3: Pieces are 2 × 3 = 6 m and 3 × 3 = 9 m.\nAnswer: 6 m and 9 m",
            ],
            [
                'name' => '[Board S3] Q24. Using cross multiplication, find x if 14 : 21 :: x : 15.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10', true],
                    ['12', false],
                    ['9', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Cross-multiply: 21x = 14 × 15 = 210.\nStep 2: x = 210 ÷ 21 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S3] Q25. A 50-metre fence requires 250 wooden planks. How many planks are needed for a 72-metre fence?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['360 planks', true],
                    ['350 planks', false],
                    ['320 planks', false],
                    ['400 planks', false],
                ],
                'solution' => "Step 1: Proportion: 50 : 250 :: 72 : x.\nStep 2: x = (250 × 72) / 50 = 5 × 72 = 360 planks.\nAnswer: 360 planks",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. A train travels 135 km in 90 minutes. At the same speed, how much distance will it cover in 3 hours?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['270 km', true],
                    ['240 km', false],
                    ['300 km', false],
                    ['225 km', false],
                ],
                'solution' => "Step 1: Convert 3 hours to minutes: 3 × 60 = 180 minutes.\nStep 2: Proportion: 90 : 135 :: 180 : x.\nStep 3: 180 is 2 × 90, so x = 2 × 135 = 270 km.\nAnswer: 270 km",
            ],
            [
                'name' => '[Board S3] Q27. Two sisters Ananya (4 years) and Diya (12 years) have ages in the ratio 4 : 12. Find the simplest form now and after 8 years. Is the ratio preserved?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 : 3 now and 3 : 5 after 8 years; No, not preserved', true],
                    ['1 : 3 now and 1 : 3 after 8 years; Yes, preserved', false],
                    ['1 : 4 now and 3 : 5 after 8 years; No, not preserved', false],
                    ['1 : 3 now and 2 : 5 after 8 years; No, not preserved', false],
                ],
                'solution' => "Step 1: Present ratio = 4 : 12 = 1 : 3.\nStep 2: After 8 years, ages are 12 and 20.\nStep 3: New ratio = 12 : 20 = 3 : 5.\nStep 4: Since 1 : 3 ≠ 3 : 5, the ratio is not preserved.\nAnswer: 1 : 3 now and 3 : 5 after 8 years; No, not preserved",
            ],
            [
                'name' => '[Board S3] Q28. In a school, 12 teachers teach 408 students. Another school has 15 teachers and 510 students. Are the teacher-to-student ratios proportional?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes, both simplify to 1 : 34', true],
                    ['No, 15 : 510 simplifies to 1 : 32', false],
                    ['Yes, both simplify to 1 : 35', false],
                    ['No, because 12 ≠ 15', false],
                ],
                'solution' => "Step 1: First school ratio = 12 : 408 ÷ 12 = 1 : 34.\nStep 2: Second school ratio = 15 : 510 ÷ 15 = 1 : 34.\nStep 3: Since both simplify to 1 : 34, they are proportional.\nAnswer: Yes, both simplify to 1 : 34",
            ],
            [
                'name' => '[Board S3] Q29. A 50 kg mixture of milk and water has milk and water in the ratio 4 : 1. Find the quantity of each. How much water must be added to make the ratio 2 : 1?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['40 kg milk, 10 kg water; add 10 kg water', true],
                    ['40 kg milk, 10 kg water; add 5 kg water', false],
                    ['35 kg milk, 15 kg water; add 10 kg water', false],
                    ['40 kg milk, 10 kg water; add 15 kg water', false],
                ],
                'solution' => "Step 1: Total parts = 4 + 1 = 5. Milk = (4/5) × 50 = 40 kg; Water = (1/5) × 50 = 10 kg.\nStep 2: For ratio 2 : 1 :: 40 : w, w = 40 ÷ 2 = 20 kg.\nStep 3: Water to add = 20 − 10 = 10 kg.\nAnswer: 40 kg milk, 10 kg water; add 10 kg water",
            ],
            [
                'name' => '[Board S3] Q30. Convert 500 square feet into square metres (using 1 sq. m = 10.764 sq. ft), rounded to 2 decimal places.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['46.45 sq. m', true],
                    ['53.82 sq. m', false],
                    ['48.20 sq. m', false],
                    ['44.15 sq. m', false],
                ],
                'solution' => "Step 1: 1 sq. m = 10.764 sq. ft.\nStep 2: Divide 500 by 10.764: 500 ÷ 10.764 ≈ 46.4511 sq. m.\nStep 3: Rounded to 2 decimal places: 46.45 sq. m.\nAnswer: 46.45 sq. m",
            ],
            [
                'name' => '[Board S3] Q31. A mason builds a 25-foot wall using 3,625 bricks. How many bricks will be needed for an 80-foot wall of the same height and thickness?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['11,600 bricks', true],
                    ['10,800 bricks', false],
                    ['12,400 bricks', false],
                    ['11,200 bricks', false],
                ],
                'solution' => "Step 1: Bricks per foot = 3,625 ÷ 25 = 145 bricks.\nStep 2: For 80 feet: 145 × 80 = 11,600 bricks.\nAnswer: 11,600 bricks",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Using Aryabhata’s Rule of Three (Trairasika), identify pramana, phala, and ichchha and solve: If 3 1/2 palas of cardamom costs 7/10 niskas, what quantity of cardamom can be bought for 14 niskas?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['pramana = 7/10, phala = 7/2, ichchha = 14; ichchhaphala = 70 palas', true],
                    ['pramana = 7/2, phala = 7/10, ichchha = 14; ichchhaphala = 35 palas', false],
                    ['pramana = 7/10, phala = 7/2, ichchha = 14; ichchhaphala = 49 palas', false],
                    ['pramana = 7/10, phala = 7/2, ichchha = 14; ichchhaphala = 56 palas', false],
                ],
                'solution' => "Step 1: 3 1/2 palas = 7/2 palas.\nStep 2: Set up proportion: (7/10) niskas : (7/2) palas :: 14 niskas : x palas.\nStep 3: Here pramana = 7/10, phala = 7/2, ichchha = 14.\nStep 4: ichchhaphala = (phala × ichchha) / pramana = [(7/2) × 14] ÷ (7/10) = 49 × (10/7) = 70 palas.\nAnswer: pramana = 7/10, phala = 7/2, ichchha = 14; ichchhaphala = 70 palas",
            ],
            [
                'name' => '[Board S3] Q33. A 90 kg mixture of sand and gravel has sand and gravel in the ratio 5 : 4. (a) Find the weights of sand and gravel. (b) How much gravel must be added to change the ratio to 1 : 1? (c) Instead, if 10 kg of sand is added to the original mixture, what is the new ratio?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 50 kg sand, 40 kg gravel; (b) 10 kg gravel; (c) 3 : 2', true],
                    ['(a) 50 kg sand, 40 kg gravel; (b) 5 kg gravel; (c) 3 : 2', false],
                    ['(a) 45 kg sand, 45 kg gravel; (b) 10 kg gravel; (c) 5 : 3', false],
                    ['(a) 50 kg sand, 40 kg gravel; (b) 10 kg gravel; (c) 2 : 3', false],
                ],
                'solution' => "Step 1: Total parts = 5 + 4 = 9. Sand = (5/9) × 90 = 50 kg; Gravel = (4/9) × 90 = 40 kg.\nStep 2: For 1 : 1, gravel must equal sand = 50 kg.\nStep 3: Gravel to add = 50 − 40 = 10 kg.\nStep 4: Adding 10 kg sand to original 50 kg gives 60 kg sand and 40 kg gravel.\nStep 5: New ratio = 60 : 40 = 3 : 2.\nAnswer: (a) 50 kg sand, 40 kg gravel; (b) 10 kg gravel; (c) 3 : 2",
            ],
            [
                'name' => '[Board S3] Q34. A farmer has a 1.5-acre plot and a 120 ft × 363 ft plot. Using 1 acre = 43,560 sq. ft: (a) Find the area of both plots in sq. ft. (b) Find the ratio of their areas in simplest form. (c) If the first plot yields 1,800 kg of wheat, how much wheat should the second plot yield at the same rate?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['65,340 sq. ft and 43,560 sq. ft; ratio 3 : 2; 1,200 kg wheat', true],
                    ['65,340 sq. ft and 43,560 sq. ft; ratio 2 : 3; 1,200 kg wheat', false],
                    ['60,000 sq. ft and 43,560 sq. ft; ratio 3 : 2; 1,500 kg wheat', false],
                    ['65,340 sq. ft and 43,560 sq. ft; ratio 3 : 1; 900 kg wheat', false],
                ],
                'solution' => "Step 1: Area of first plot = 1.5 × 43,560 = 65,340 sq. ft.\nStep 2: Area of second plot = 120 × 363 = 43,560 sq. ft (= 1 acre).\nStep 3: Ratio of areas = 1.5 : 1 = 3 : 2.\nStep 4: Proportion for wheat: 3 : 2 :: 1,800 : x => x = (2 × 1,800) / 3 = 1,200 kg.\nAnswer: 65,340 sq. ft and 43,560 sq. ft; ratio 3 : 2; 1,200 kg wheat",
            ],
            [
                'name' => '[Board S3] Q35. A shop sells apple juice in three packs: Pack A (250 mL for ₹25), Pack B (600 mL for ₹54), and Pack C (1.5 L for ₹120). (a) Write the volume-to-price ratio (in mL : ₹) in simplest form for each pack. (b) Are any two packs proportional? (c) Which pack is cheapest per 100 mL?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['A = 10:1, B = 100:9, C = 25:2; None proportional; Pack C is cheapest (₹8/100 mL)', true],
                    ['A = 10:1, B = 10:1, C = 25:2; A & B proportional; Pack C is cheapest', false],
                    ['A = 10:1, B = 100:9, C = 15:1; None proportional; Pack B is cheapest', false],
                    ['A = 1:10, B = 9:100, C = 2:25; None proportional; Pack A is cheapest', false],
                ],
                'solution' => "Step 1: Pack A: 250 : 25 = 10 : 1 (₹10 per 100 mL).\nStep 2: Pack B: 600 : 54 ÷ 6 = 100 : 9 (₹9 per 100 mL).\nStep 3: Pack C: 1.5 L = 1,500 mL. 1500 : 120 ÷ 60 = 25 : 2 (₹8 per 100 mL).\nStep 4: None of the simplest forms match, so no two packs are proportional.\nStep 5: Pack C is cheapest at ₹8 per 100 mL.\nAnswer: A = 10:1, B = 100:9, C = 25:2; None proportional; Pack C is cheapest (₹8/100 mL)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study (Lemonade Stall):\nRiya prepares lemonade in batches using the proportional recipe: 6 glasses require 10 spoons of sugar and 3 lemons.\n(a) How many spoons of sugar and how many lemons are needed for 30 glasses?\n(b) If Riya has only 25 spoons of sugar, how many glasses of lemonade can she make at the same sweetness?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['50 spoons sugar, 15 lemons; 15 glasses', true],
                    ['40 spoons sugar, 15 lemons; 15 glasses', false],
                    ['50 spoons sugar, 12 lemons; 12 glasses', false],
                    ['50 spoons sugar, 15 lemons; 18 glasses', false],
                ],
                'solution' => "Step 1: Factor from 6 glasses to 30 glasses = 30 ÷ 6 = 5.\nStep 2: Sugar = 10 × 5 = 50 spoons; Lemons = 3 × 5 = 15 lemons.\nStep 3: For 25 spoons of sugar, 6 : 10 :: g : 25 => g = (6 × 25) / 10 = 15 glasses.\nAnswer: 50 spoons sugar, 15 lemons; 15 glasses",
            ],
            [
                'name' => "[Board S3] Q37. Case Study (Human Body Proportions):\nIn a drawing activity, a student measures a friend’s body and finds: head = 20 cm, torso = 50 cm, arms = 60 cm, legs = 80 cm.\n(a) Write the ratios head : torso, torso : arms, and torso : legs in simplest form.\n(b) If the student draws a smaller figure with head = 4 cm keeping all proportions, find the torso and leg lengths in the drawing.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2 : 5, 5 : 6, 5 : 8; torso = 10 cm, legs = 16 cm', true],
                    ['2 : 5, 5 : 6, 5 : 8; torso = 12 cm, legs = 16 cm', false],
                    ['1 : 2, 5 : 6, 5 : 8; torso = 10 cm, legs = 15 cm', false],
                    ['2 : 5, 6 : 5, 8 : 5; torso = 10 cm, legs = 16 cm', false],
                ],
                'solution' => "Step 1: head : torso = 20 : 50 = 2 : 5; torso : arms = 50 : 60 = 5 : 6; torso : legs = 50 : 80 = 5 : 8.\nStep 2: Scale factor from 20 cm to 4 cm = 4 / 20 = 1/5.\nStep 3: Torso in drawing = 50 × (1/5) = 10 cm; Legs in drawing = 80 × (1/5) = 16 cm.\nAnswer: 2 : 5, 5 : 6, 5 : 8; torso = 10 cm, legs = 16 cm",
            ],
            [
                'name' => "[Board S3] Q38. Case Study (Weather Report Conversion):\nA weather bulletin reports temperatures in two cities: City X is at 30°C and City Y is at 77°F.\n(a) Convert City X’s temperature to °F and City Y’s temperature to °C.\n(b) Which city is warmer and by how many °C?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['City X = 86°F, City Y = 25°C; City X is warmer by 5°C', true],
                    ['City X = 86°F, City Y = 25°C; City Y is warmer by 5°C', false],
                    ['City X = 82°F, City Y = 25°C; City X is warmer by 5°C', false],
                    ['City X = 86°F, City Y = 27°C; City X is warmer by 3°C', false],
                ],
                'solution' => "Step 1: City X in °F = (9/5) × 30 + 32 = 54 + 32 = 86°F.\nStep 2: City Y in °C = (5/9) × (77 − 32) = (5/9) × 45 = 25°C.\nStep 3: Difference = 30°C − 25°C = 5°C, so City X is warmer by 5°C.\nAnswer: City X = 86°F, City Y = 25°C; City X is warmer by 5°C",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-1, Board Set-3',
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
