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

class Class8MathsPart2Chapter1FractionsInDisguiseBoardSet4Seeder extends Seeder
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
            ['name' => 'Part-II Chapter 1: Fractions in Disguise', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S4] Q1. 31% expressed as a decimal is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.31', true],
                    ['3.1', false],
                    ['0.031', false],
                    ['31.0', false],
                ],
                'solution' => "Step 1: 31% = 31/100 = 0.31.\nAnswer: 0.31",
            ],
            [
                'name' => '[Board S4] Q2. Express 305% as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.05', true],
                    ['30.5', false],
                    ['0.305', false],
                    ['3.50', false],
                ],
                'solution' => "Step 1: 305% = 305/100 = 3.05.\nAnswer: 3.05",
            ],
            [
                'name' => '[Board S4] Q3. Surya made 60 mL of deep orange paint, where red paint made up 3/4 of the mixture. How much red paint did he use?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 mL', true],
                    ['15 mL', false],
                    ['40 mL', false],
                    ['50 mL', false],
                ],
                'solution' => "Step 1: Red paint = (3/4) × 60 = 45 mL.\nAnswer: 45 mL",
            ],
            [
                'name' => '[Board S4] Q4. What is 25% of 287?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['71.75', true],
                    ['70.75', false],
                    ['72.25', false],
                    ['68.75', false],
                ],
                'solution' => "Step 1: 25% of 287 = 287 ÷ 4 = 71.75.\nAnswer: 71.75",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following is equal to (20% of y) + (5% of y)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25% of y', true],
                    ['15% of y', false],
                    ['100% of y', false],
                    ['4% of y', false],
                ],
                'solution' => "Step 1: (20/100)y + (5/100)y = (25/100)y = 25% of y.\nAnswer: 25% of y",
            ],
            [
                'name' => '[Board S4] Q6. Which symbol fills the blank: 3/11 ___ 61%?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
                'solution' => "Step 1: 3/11 is less than 1/2 (50%), whereas 61% > 50%.\nStep 2: Therefore, 3/11 < 61%.\nAnswer: <",
            ],
            [
                'name' => '[Board S4] Q7. A shirt with marked price ₹600 is sold at a 15% discount. What is the selling price?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹510', true],
                    ['₹525', false],
                    ['₹540', false],
                    ['₹490', false],
                ],
                'solution' => "Step 1: 15% of 600 = ₹90.\nStep 2: Selling price = 600 − 90 = ₹510.\nAnswer: ₹510",
            ],
            [
                'name' => '[Board S4] Q8. A shopkeeper buys a bag for ₹400 and sells it for ₹500. What is his profit percentage on cost price?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25%', true],
                    ['20%', false],
                    ['30%', false],
                    ['15%', false],
                ],
                'solution' => "Step 1: Profit = 500 − 400 = ₹100.\nStep 2: Profit % = (100/400) × 100 = 25%.\nAnswer: 25%",
            ],
            [
                'name' => '[Board S4] Q9. If an item costs ₹1,000 before tax and 18% GST is added, what is the final bill amount?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹1,180', true],
                    ['₹1,018', false],
                    ['₹1,188', false],
                    ['₹1,200', false],
                ],
                'solution' => "Step 1: Final amount = 1,000 × 1.18 = ₹1,180.\nAnswer: ₹1,180",
            ],
            [
                'name' => '[Board S4] Q10. Gross profit is ₹32,000 and other operating expenses are ₹8,000. What is the net profit?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹24,000', true],
                    ['₹40,000', false],
                    ['₹28,000', false],
                    ['₹20,000', false],
                ],
                'solution' => "Step 1: Net profit = Gross profit − Other expenses = 32,000 − 8,000 = ₹24,000.\nAnswer: ₹24,000",
            ],
            [
                'name' => '[Board S4] Q11. What does “p.a.” stand for in bank interest rates like 6% p.a.?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Per annum (for every year)', true],
                    ['Per amount', false],
                    ['Per addition', false],
                    ['Per average', false],
                ],
                'solution' => "Step 1: 'p.a.' stands for per annum, meaning for every year.\nAnswer: Per annum (for every year)",
            ],
            [
                'name' => '[Board S4] Q12. A bike bought for ₹1,00,000 depreciates by 10% in the first year. What is its value after 1 year?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹90,000', true],
                    ['₹95,000', false],
                    ['₹85,000', false],
                    ['₹80,000', false],
                ],
                'solution' => "Step 1: 90% of 1,00,000 = 0.9 × 1,00,000 = ₹90,000.\nAnswer: ₹90,000",
            ],
            [
                'name' => '[Board S4] Q13. What is 15% of 60?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['15', false],
                ],
                'solution' => "Step 1: 10% of 60 = 6, 5% of 60 = 3.\nStep 2: 15% of 60 = 6 + 3 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q14. A quantity increases by 20% and then decreases by 20%. The final value compared to the original value is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4% less (96% of original)', true],
                    ['The same (100% of original)', false],
                    ['4% more (104% of original)', false],
                    ['2% less (98% of original)', false],
                ],
                'solution' => "Step 1: 1.20 × 0.80 = 0.96 = 96% of original.\nStep 2: That is 4% less than the original.\nAnswer: 4% less (96% of original)",
            ],
            [
                'name' => '[Board S4] Q15. If 10,000 is invested at 8% p.a. without compounding for 2 years, what is the total interest earned?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹1,600', true],
                    ['₹1,664', false],
                    ['₹800', false],
                    ['₹2,000', false],
                ],
                'solution' => "Step 1: Simple interest = 10,000 × 0.08 × 2 = ₹1,600.\nAnswer: ₹1,600",
            ],
            [
                'name' => '[Board S4] Q16. A student scored 60 out of 75 in Maths. What is her percentage score?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['80%', true],
                    ['75%', false],
                    ['85%', false],
                    ['72%', false],
                ],
                'solution' => "Step 1: (60/75) × 100 = (4/5) × 100 = 80%.\nAnswer: 80%",
            ],
            [
                'name' => '[Board S4] Q17. Which of the following is equal to 3/4 as a percentage?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75%', true],
                    ['34%', false],
                    ['43%', false],
                    ['65%', false],
                ],
                'solution' => "Step 1: (3/4) × 100 = 75%.\nAnswer: 75%",
            ],
            [
                'name' => '[Board S4] Q18. What is 10% of 287?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28.7', true],
                    ['2.87', false],
                    ['287', false],
                    ['57.4', false],
                ],
                'solution' => "Step 1: 10% of 287 = 287 ÷ 10 = 28.7.\nAnswer: 28.7",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): A shopkeeper who sells 3 pencils for the cost price of 5 pencils makes a profit.\nReason (R): Since the selling price of 1 pencil (5/3 of CP) is greater than its cost price, the transaction results in a profit.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: SP of 3 pencils = CP of 5 pencils => SP of 1 pencil = (5/3) CP > CP.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): Compounding is an example of exponential growth, whereas simple interest (no compounding) is an example of linear growth.\nReason (R): In compounding, the amount grows by a constant multiplicative factor (1 + r) each year, whereas in simple interest it grows by a constant additive amount (pr) each year.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Simple interest adds pr every year (linear), while compound interest multiplies by (1 + r) every year (exponential).\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Convert 43% and 250% into fractions (in simplest form) and decimals.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['43/100 (0.43) and 5/2 (2.5)', true],
                    ['43/100 (0.43) and 25/10 (0.25)', false],
                    ['43/10 (4.3) and 5/2 (2.5)', false],
                    ['43/100 (0.43) and 2/5 (2.5)', false],
                ],
                'solution' => "Step 1: 43% = 43/100 = 0.43.\nStep 2: 250% = 250/100 = 5/2 = 2.5.\nAnswer: 43/100 (0.43) and 5/2 (2.5)",
            ],
            [
                'name' => '[Board S4] Q22. Find 5% and 20% of 80 without pen and paper, and verify that their sum equals 25% of 80.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5% = 4, 20% = 16; Sum = 20 = 25% of 80', true],
                    ['5% = 8, 20% = 16; Sum = 24 = 25% of 80', false],
                    ['5% = 4, 20% = 12; Sum = 16 = 25% of 80', false],
                    ['5% = 5, 20% = 15; Sum = 20 = 25% of 80', false],
                ],
                'solution' => "Step 1: 10% of 80 = 8, so 5% = 4 and 20% = 16.\nStep 2: 4 + 16 = 20, and 25% of 80 = (1/4) × 80 = 20.\nAnswer: 5% = 4, 20% = 16; Sum = 20 = 25% of 80",
            ],
            [
                'name' => '[Board S4] Q23. A store reduces the price of a ₹2,400 jacket by 30%. Find the discount amount and the final selling price.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Discount = ₹720, Selling price = ₹1,680', true],
                    ['Discount = ₹700, Selling price = ₹1,700', false],
                    ['Discount = ₹620, Selling price = ₹1,780', false],
                    ['Discount = ₹720, Selling price = ₹1,720', false],
                ],
                'solution' => "Step 1: Discount = 30% of 2,400 = 0.30 × 2,400 = ₹720.\nStep 2: Selling price = 2,400 − 720 = ₹1,680.\nAnswer: Discount = ₹720, Selling price = ₹1,680",
            ],
            [
                'name' => '[Board S4] Q24. A laptop costs ₹40,000 before GST. If 18% GST is charged, find the GST amount and the total bill.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['GST = ₹7,200, Total = ₹47,200', true],
                    ['GST = ₹6,800, Total = ₹46,800', false],
                    ['GST = ₹7,200, Total = ₹46,200', false],
                    ['GST = ₹8,000, Total = ₹48,000', false],
                ],
                'solution' => "Step 1: GST = 18% of 40,000 = 0.18 × 40,000 = ₹7,200.\nStep 2: Total bill = 40,000 + 7,200 = ₹47,200.\nAnswer: GST = ₹7,200, Total = ₹47,200",
            ],
            [
                'name' => '[Board S4] Q25. A town’s population is 50,000 and increases by 4% in one year. Find the population after 1 year.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['52,000', true],
                    ['54,000', false],
                    ['50,400', false],
                    ['51,500', false],
                ],
                'solution' => "Step 1: Population after 1 year = 50,000 × 1.04 = 52,000.\nAnswer: 52,000",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. A student’s marks in three tests are: Test 1 = 36/40, Test 2 = 63/75, Test 3 = 72/90. Convert all three to percentages and arrange them from highest to lowest.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Test 1: 90%, Test 2: 84%, Test 3: 80% (Test 1 > Test 2 > Test 3)', true],
                    ['Test 1: 90%, Test 2: 80%, Test 3: 84% (Test 1 > Test 3 > Test 2)', false],
                    ['Test 1: 85%, Test 2: 84%, Test 3: 80% (Test 1 > Test 2 > Test 3)', false],
                    ['Test 1: 90%, Test 2: 84%, Test 3: 82% (Test 1 > Test 2 > Test 3)', false],
                ],
                'solution' => "Step 1: Test 1 = (36/40) × 100 = 90%.\nStep 2: Test 2 = (63/75) × 100 = (21/25) × 100 = 84%.\nStep 3: Test 3 = (72/90) × 100 = (4/5) × 100 = 80%.\nStep 4: Order: Test 1 (90%) > Test 2 (84%) > Test 3 (80%).\nAnswer: Test 1: 90%, Test 2: 84%, Test 3: 80% (Test 1 > Test 2 > Test 3)",
            ],
            [
                'name' => '[Board S4] Q27. A juice blend mixes mango pulp and water in the ratio 3 : 5. What percentage of the blend is mango pulp? How much mango pulp is needed for 800 mL of the blend?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['37.5%; 300 mL of mango pulp', true],
                    ['60%; 480 mL of mango pulp', false],
                    ['35%; 280 mL of mango pulp', false],
                    ['37.5%; 500 mL of mango pulp', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 5 = 8. Fraction of mango pulp = 3/8.\nStep 2: Percentage = (3/8) × 100 = 37.5%.\nStep 3: In 800 mL, mango pulp = 0.375 × 800 = 300 mL.\nAnswer: 37.5%; 300 mL of mango pulp",
            ],
            [
                'name' => '[Board S4] Q28. A trader buys 20 kg of apples at ₹60 per kg. Due to spoilage, 2 kg become unsaleable. He sells the remaining 18 kg at ₹75 per kg. Find his overall profit or loss percentage.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Profit of 12.5%', true],
                    ['Profit of 25%', false],
                    ['Loss of 10%', false],
                    ['Profit of 15%', false],
                ],
                'solution' => "Step 1: Total CP = 20 × 60 = ₹1,200.\nStep 2: Total SP = 18 × 75 = ₹1,350.\nStep 3: Profit = 1,350 − 1,200 = ₹150 => Profit % = (150/1200) × 100 = 12.5%.\nAnswer: Profit of 12.5%",
            ],
            [
                'name' => '[Board S4] Q29. A car depreciates in value by 10% every year. If its current price is ₹8,00,000, what will its value be after 2 years?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹6,48,000', true],
                    ['₹6,40,000', false],
                    ['₹7,20,000', false],
                    ['₹6,56,000', false],
                ],
                'solution' => "Step 1: After 1 year: 8,00,000 × 0.9 = ₹7,20,000.\nStep 2: After 2 years: 7,20,000 × 0.9 = ₹6,48,000.\nAnswer: ₹6,48,000",
            ],
            [
                'name' => '[Board S4] Q30. A runner completes 35% of a marathon by running 14 km. What is the total length of the marathon, and how many kilometres remain?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Total = 40 km; Remaining = 26 km', true],
                    ['Total = 42 km; Remaining = 28 km', false],
                    ['Total = 35 km; Remaining = 21 km', false],
                    ['Total = 40 km; Remaining = 24 km', false],
                ],
                'solution' => "Step 1: 35% of total distance d = 14 => d = 14 × (100/35) = 40 km.\nStep 2: Remaining distance = 40 − 14 = 26 km.\nAnswer: Total = 40 km; Remaining = 26 km",
            ],
            [
                'name' => '[Board S4] Q31. If the price of a notebook increases by 25%, by what percentage must a student reduce her consumption (number of notebooks) to keep her total spending the same?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['20%', true],
                    ['25%', false],
                    ['15%', false],
                    ['16.67%', false],
                ],
                'solution' => "Step 1: Let original price = 100 and quantity = 100 (spending = 10,000).\nStep 2: New price = 125. New quantity = 10,000 ÷ 125 = 80.\nStep 3: Reduction = 100 − 80 = 20%.\nAnswer: 20%",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. An investor deposits ₹10,000 at 10% p.a. for 3 years. (a) Find the amount and interest without compounding. (b) Find the amount and interest with annual compounding. (c) How much extra interest does compounding earn?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Simple: ₹13,000 (₹3,000); Compound: ₹13,310 (₹3,310); Extra = ₹310', true],
                    ['Simple: ₹13,000 (₹3,000); Compound: ₹13,200 (₹3,200); Extra = ₹200', false],
                    ['Simple: ₹12,000 (₹2,000); Compound: ₹13,310 (₹3,310); Extra = ₹1,310', false],
                    ['Simple: ₹13,000 (₹3,000); Compound: ₹13,300 (₹3,300); Extra = ₹300', false],
                ],
                'solution' => "Step 1: Simple interest = 10,000 × 0.10 × 3 = ₹3,000; Amount = ₹13,000.\nStep 2: Compound amount = 10,000 × (1.1)^3 = 10,000 × 1.331 = ₹13,310.\nStep 3: Compound interest = 13,310 − 10,000 = ₹3,310.\nStep 4: Extra interest = 3,310 − 3,000 = ₹310.\nAnswer: Simple: ₹13,000 (₹3,000); Compound: ₹13,310 (₹3,310); Extra = ₹310",
            ],
            [
                'name' => '[Board S4] Q33. A retailer buys a television for ₹20,000 and marks it 40% above cost price. He sells it after giving a 15% discount on the marked price, and then adds 18% GST on the selling price. Find (a) the marked price, (b) the selling price before GST, (c) the retailer’s profit percentage, and (d) the final customer bill including GST.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['MP = ₹28,000, SP = ₹23,800, Profit = 19%, Final bill = ₹28,084', true],
                    ['MP = ₹28,000, SP = ₹23,800, Profit = 25%, Final bill = ₹28,084', false],
                    ['MP = ₹28,000, SP = ₹24,000, Profit = 20%, Final bill = ₹28,320', false],
                    ['MP = ₹26,000, SP = ₹22,100, Profit = 10.5%, Final bill = ₹26,078', false],
                ],
                'solution' => "Step 1: MP = 20,000 × 1.40 = ₹28,000.\nStep 2: SP before GST = 28,000 × 0.85 = ₹23,800.\nStep 3: Profit = 23,800 − 20,000 = ₹3,800 => Profit % = (3,800/20,000) × 100 = 19%.\nStep 4: Final bill = 23,800 × 1.18 = ₹28,084.\nAnswer: MP = ₹28,000, SP = ₹23,800, Profit = 19%, Final bill = ₹28,084",
            ],
            [
                'name' => '[Board S4] Q34. In a school, 60% of the 500 students are boys. 70% of the boys and 80% of the girls passed an examination. (a) Find the number of boys and girls. (b) Find the number of boys and girls who passed. (c) What is the overall pass percentage of the school?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['300 boys, 200 girls; 210 boys and 160 girls passed; Overall 74%', true],
                    ['300 boys, 200 girls; 210 boys and 160 girls passed; Overall 75%', false],
                    ['300 boys, 200 girls; 240 boys and 140 girls passed; Overall 76%', false],
                    ['250 boys, 250 girls; 175 boys and 200 girls passed; Overall 75%', false],
                ],
                'solution' => "Step 1: Boys = 60% of 500 = 300; Girls = 500 − 300 = 200.\nStep 2: Boys passed = 70% of 300 = 210; Girls passed = 80% of 200 = 160.\nStep 3: Total passed = 210 + 160 = 370.\nStep 4: Overall pass % = (370/500) × 100 = 74%.\nAnswer: 300 boys, 200 girls; 210 boys and 160 girls passed; Overall 74%",
            ],
            [
                'name' => '[Board S4] Q35. A machine worth ₹1,25,000 depreciates by 8% in Year 1 and by 10% in Year 2 (on the depreciated value). (a) Find its value after Year 1 and Year 2. (b) What is the total rupee depreciation and the overall percentage depreciation over the 2 years?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Year 1: ₹1,15,000, Year 2: ₹1,03,500; Total depreciation ₹21,500 (17.2%)', true],
                    ['Year 1: ₹1,15,000, Year 2: ₹1,02,500; Total depreciation ₹22,500 (18%)', false],
                    ['Year 1: ₹1,15,000, Year 2: ₹1,03,500; Total depreciation ₹21,500 (18%)', false],
                    ['Year 1: ₹1,12,500, Year 2: ₹1,03,500; Total depreciation ₹21,500 (17.2%)', false],
                ],
                'solution' => "Step 1: After Year 1: 1,25,000 × 0.92 = ₹1,15,000.\nStep 2: After Year 2: 1,15,000 × 0.90 = ₹1,03,500.\nStep 3: Total depreciation = 1,25,000 − 1,03,500 = ₹21,500.\nStep 4: Overall % depreciation = (21,500 / 1,25,000) × 100 = 17.2% (or 1 − 0.92 × 0.90 = 0.172).\nAnswer: Year 1: ₹1,15,000, Year 2: ₹1,03,500; Total depreciation ₹21,500 (17.2%)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study (Monthly Store Revenue):\nIn a month, Manisha’s store achieved total sales (revenue) of ₹2,00,000. The cost of buying the goods was ₹1,30,000, and monthly expenses (rent, electricity, salary) were ₹14,000.\n(a) Calculate her gross profit and net profit.\n(b) Calculate her net profit percentage based on overall revenue.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Gross profit = ₹70,000, Net profit = ₹56,000; Net profit % = 28%', true],
                    ['Gross profit = ₹70,000, Net profit = ₹56,000; Net profit % = 35%', false],
                    ['Gross profit = ₹56,000, Net profit = ₹70,000; Net profit % = 28%', false],
                    ['Gross profit = ₹70,000, Net profit = ₹60,000; Net profit % = 30%', false],
                ],
                'solution' => "Step 1: Gross profit = 2,00,000 − 1,30,000 = ₹70,000.\nStep 2: Net profit = 70,000 − 14,000 = ₹56,000.\nStep 3: Net profit % on revenue = (56,000 / 2,00,000) × 100 = 28%.\nAnswer: Gross profit = ₹70,000, Net profit = ₹56,000; Net profit % = 28%",
            ],
            [
                'name' => "[Board S4] Q37. Case Study (Square Grid Area Percentage):\nA 6 × 6 square grid has total area 36 square units. Inside it, a right triangle E has base 3 units and height 3 units.\n(a) Find the area of region E in square units.\n(b) What percentage of the total 6 × 6 grid area is occupied by region E?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Area = 4.5 sq. units; 12.5%', true],
                    ['Area = 9 sq. units; 25%', false],
                    ['Area = 4.5 sq. units; 15%', false],
                    ['Area = 6 sq. units; 16.67%', false],
                ],
                'solution' => "Step 1: Area of right triangle E = (1/2) × base × height = (1/2) × 3 × 3 = 4.5 sq. units.\nStep 2: Percentage of total 36 sq. units = (4.5 / 36) × 100 = (1/8) × 100 = 12.5%.\nAnswer: Area = 4.5 sq. units; 12.5%",
            ],
            [
                'name' => "[Board S4] Q38. Case Study (Doubling Money at 10% p.a.):\nAn investor puts ₹1,000 in a scheme at 10% p.a.\n(a) How many years will it take to double (reach ₹2,000) WITHOUT compounding?\n(b) With annual compounding, what will the amount be after 7 years and after 8 years (given 1.1^7 ≈ 1.949 and 1.1^8 ≈ 2.144)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['10 years without compounding; ₹1,949 after 7 years and ₹2,144 after 8 years', true],
                    ['8 years without compounding; ₹1,949 after 7 years and ₹2,144 after 8 years', false],
                    ['10 years without compounding; ₹1,700 after 7 years and ₹1,800 after 8 years', false],
                    ['12 years without compounding; ₹1,949 after 7 years and ₹2,144 after 8 years', false],
                ],
                'solution' => "Step 1: Without compounding, interest each year = 10% of 1,000 = ₹100. To gain ₹1,000 takes 1,000 ÷ 100 = 10 years.\nStep 2: With compounding, after 7 years = 1,000 × 1.949 = ₹1,949; after 8 years = 1,000 × 2.144 = ₹2,144.\nAnswer: 10 years without compounding; ₹1,949 after 7 years and ₹2,144 after 8 years",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions in Disguise, Board Set-4',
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
