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

class Class8MathsPart2Chapter1FractionsInDisguiseBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. 20% expressed as a fraction in its simplest form is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/5', true],
                    ['2/10', false],
                    ['1/4', false],
                    ['1/20', false],
                ],
                'solution' => "Step 1: 20% = 20/100 = 1/5.\nAnswer: 1/5",
            ],
            [
                'name' => '[Board S5] Q2. If 75% of a mixture is red paint, what percentage is yellow paint?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25%', true],
                    ['75%', false],
                    ['50%', false],
                    ['15%', false],
                ],
                'solution' => "Step 1: Total is 100%, so yellow paint = 100% − 75% = 25%.\nAnswer: 25%",
            ],
            [
                'name' => '[Board S5] Q3. What is 90% as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.9', true],
                    ['0.09', false],
                    ['9.0', false],
                    ['1.9', false],
                ],
                'solution' => "Step 1: 90% = 90/100 = 0.9.\nAnswer: 0.9",
            ],
            [
                'name' => '[Board S5] Q4. What is 110% as a fraction in simplest form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11/10', true],
                    ['11/100', false],
                    ['1/10', false],
                    ['10/11', false],
                ],
                'solution' => "Step 1: 110% = 110/100 = 11/10.\nAnswer: 11/10",
            ],
            [
                'name' => '[Board S5] Q5. Which of the following is equal to 200% of ₹5,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹10,000', true],
                    ['₹7,500', false],
                    ['₹2,500', false],
                    ['₹15,000', false],
                ],
                'solution' => "Step 1: 200% = 2 times, so 2 × 5,000 = ₹10,000.\nAnswer: ₹10,000",
            ],
            [
                'name' => '[Board S5] Q6. If 100% of m is 215, what is 1% of m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2.15', true],
                    ['21.5', false],
                    ['0.215', false],
                    ['215', false],
                ],
                'solution' => "Step 1: 1% of 215 = 215 ÷ 100 = 2.15.\nAnswer: 2.15",
            ],
            [
                'name' => '[Board S5] Q7. A car dealer quotes a price of ₹5,00,000 (marked price) and sells it for ₹4,50,000. What is the percentage discount?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10%', true],
                    ['11.11%', false],
                    ['15%', false],
                    ['5%', false],
                ],
                'solution' => "Step 1: Discount = 5,00,000 − 4,50,000 = ₹50,000.\nStep 2: Discount % = (50,000 / 5,00,000) × 100 = 10%.\nAnswer: 10%",
            ],
            [
                'name' => '[Board S5] Q8. What is the meaning of “per mille” as used in 9/34 = 264.7 per mille?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Per 1,000', true],
                    ['Per 100', false],
                    ['Per 10', false],
                    ['Per 1,00,000', false],
                ],
                'solution' => "Step 1: 'Per mille' means per 1,000 (while per cent means per 100 and per decem means per 10).\nAnswer: Per 1,000",
            ],
            [
                'name' => '[Board S5] Q9. If the selling price of an item is less than its cost price, the seller incurs a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Loss', true],
                    ['Profit', false],
                    ['Discount', false],
                    ['Net gain', false],
                ],
                'solution' => "Step 1: When SP < CP, the difference CP − SP is a loss.\nAnswer: Loss",
            ],
            [
                'name' => '[Board S5] Q10. An item costs ₹200 and 5% GST is added. What is the total price?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹210', true],
                    ['₹205', false],
                    ['₹220', false],
                    ['₹215', false],
                ],
                'solution' => "Step 1: 5% of 200 = ₹10.\nStep 2: Total = 200 + 10 = ₹210.\nAnswer: ₹210",
            ],
            [
                'name' => '[Board S5] Q11. If 40% of a distance is 92 km, what is 20% of that distance?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46 km', true],
                    ['23 km', false],
                    ['69 km', false],
                    ['138 km', false],
                ],
                'solution' => "Step 1: 20% is half of 40%, so 92 ÷ 2 = 46 km.\nAnswer: 46 km",
            ],
            [
                'name' => '[Board S5] Q12. What is 12% of 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['2.5', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 12% of 25 = 25% of 12 = (1/4) × 12 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q13. A shirt’s price is reduced by 20% to ₹400. What was its original price?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹500', true],
                    ['₹480', false],
                    ['₹450', false],
                    ['₹520', false],
                ],
                'solution' => "Step 1: 80% of original = 400 => original = 400 ÷ 0.8 = ₹500.\nAnswer: ₹500",
            ],
            [
                'name' => '[Board S5] Q14. What is the multiplier for an annual depreciation of 5%?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.95', true],
                    ['0.05', false],
                    ['1.05', false],
                    ['0.5', false],
                ],
                'solution' => "Step 1: A 5% decrease leaves 100% − 5% = 95% = 0.95.\nAnswer: 0.95",
            ],
            [
                'name' => '[Board S5] Q15. If ₹6,000 is deposited at 10% p.a. without compounding for 3 years, how much total interest is earned?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹1,800', true],
                    ['₹1,986', false],
                    ['₹600', false],
                    ['₹1,200', false],
                ],
                'solution' => "Step 1: Interest = 6,000 × 0.10 × 3 = ₹1,800.\nAnswer: ₹1,800",
            ],
            [
                'name' => '[Board S5] Q16. A bag contains 40 balls, of which 14 are blue. What percentage of the balls are blue?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35%', true],
                    ['28%', false],
                    ['40%', false],
                    ['30%', false],
                ],
                'solution' => "Step 1: (14/40) × 100 = 14 × 2.5 = 35%.\nAnswer: 35%",
            ],
            [
                'name' => '[Board S5] Q17. What is 200% of 15?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['15', false],
                    ['45', false],
                    ['300', false],
                ],
                'solution' => "Step 1: 200% of 15 = 2 × 15 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S5] Q18. Which of the following is equal to 15% as a fraction in simplest form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/20', true],
                    ['15/10', false],
                    ['3/10', false],
                    ['1/15', false],
                ],
                'solution' => "Step 1: 15% = 15/100 = 3/20.\nAnswer: 3/20",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): In a room of 100 people where 99 are left-handed, 50 left-handed people must leave to make the percentage of left-handed people 98%.\nReason (R): The 1 right-handed person remains in the room, and for 1 person to be 2% of the room, the total number of people must be 50.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: With 1 right-handed person and 49 left-handed people, 49/50 = 98%.\nStep 2: Thus 99 − 49 = 50 left-handed people must leave. Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): Increasing a price by 50% and then decreasing it by 50% results in a 25% overall loss, not breaking even.\nReason (R): The 50% decrease applies to the higher marked price (1.5x), which reduces it to 0.75x (25% below x).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 1.5x × 0.5 = 0.75x, which is 25% less than x.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Convert 75% and 5% into fractions in simplest form and decimals.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3/4 (0.75) and 1/20 (0.05)', true],
                    ['3/4 (0.75) and 1/5 (0.5)', false],
                    ['3/5 (0.75) and 1/20 (0.05)', false],
                    ['3/4 (0.75) and 1/25 (0.04)', false],
                ],
                'solution' => "Step 1: 75% = 75/100 = 3/4 = 0.75.\nStep 2: 5% = 5/100 = 1/20 = 0.05.\nAnswer: 3/4 (0.75) and 1/20 (0.05)",
            ],
            [
                'name' => '[Board S5] Q22. Find 50% of 510 and 73% of 148.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['255 and 108.04', true],
                    ['255 and 106.04', false],
                    ['250 and 108.04', false],
                    ['255 and 110.04', false],
                ],
                'solution' => "Step 1: 50% of 510 = 510 ÷ 2 = 255.\nStep 2: 73% of 148 = 0.73 × 148 = 108.04.\nAnswer: 255 and 108.04",
            ],
            [
                'name' => '[Board S5] Q23. A shopkeeper buys a fan for ₹1,200 and sells it for ₹1,380. Find his profit percentage.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15%', true],
                    ['12%', false],
                    ['18%', false],
                    ['13%', false],
                ],
                'solution' => "Step 1: Profit = 1,380 − 1,200 = ₹180.\nStep 2: Profit % = (180 / 1,200) × 100 = 15%.\nAnswer: 15%",
            ],
            [
                'name' => '[Board S5] Q24. A dress has an MRP of ₹1,600 and is sold at a 25% discount. Find the selling price.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹1,200', true],
                    ['₹1,250', false],
                    ['₹1,150', false],
                    ['₹1,300', false],
                ],
                'solution' => "Step 1: Selling price = 75% of 1,600 = 0.75 × 1,600 = ₹1,200.\nAnswer: ₹1,200",
            ],
            [
                'name' => '[Board S5] Q25. The price of a scooter is ₹80,000 and depreciates by 6% in 1 year. Find its value after 1 year.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹75,200', true],
                    ['₹74,800', false],
                    ['₹76,000', false],
                    ['₹74,000', false],
                ],
                'solution' => "Step 1: Depreciation = 6% of 80,000 = ₹4,800.\nStep 2: Value = 80,000 − 4,800 = ₹75,200.\nAnswer: ₹75,200",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. A mixture of cement and sand is in the ratio 3 : 17. What percentage of the mixture is cement? If 400 kg of mixture is prepared, how much cement is used?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15%; 60 kg of cement', true],
                    ['17.65%; 70.6 kg of cement', false],
                    ['15%; 80 kg of cement', false],
                    ['20%; 80 kg of cement', false],
                ],
                'solution' => "Step 1: Total parts = 3 + 17 = 20. Fraction of cement = 3/20.\nStep 2: Percentage = (3/20) × 100 = 15%.\nStep 3: Cement in 400 kg = 0.15 × 400 = 60 kg.\nAnswer: 15%; 60 kg of cement",
            ],
            [
                'name' => '[Board S5] Q27. Two items are sold for ₹990 each. On one, the seller gains 10%, and on the other, he loses 10%. Find the cost price of each and his overall profit or loss.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['CP1 = ₹900, CP2 = ₹1,100; Overall loss of ₹20 (1%)', true],
                    ['CP1 = ₹900, CP2 = ₹1,100; No profit no loss', false],
                    ['CP1 = ₹891, CP2 = ₹1,089; Overall profit of ₹20', false],
                    ['CP1 = ₹900, CP2 = ₹1,089; Overall profit of ₹10', false],
                ],
                'solution' => "Step 1: First item: 1.1 × CP1 = 990 => CP1 = ₹900.\nStep 2: Second item: 0.9 × CP2 = 990 => CP2 = ₹1,100.\nStep 3: Total CP = 900 + 1,100 = ₹2,000; Total SP = 990 + 990 = ₹1,980.\nStep 4: Overall loss = 2,000 − 1,980 = ₹20 (1% loss).\nAnswer: CP1 = ₹900, CP2 = ₹1,100; Overall loss of ₹20 (1%)",
            ],
            [
                'name' => '[Board S5] Q28. A car was bought for ₹5,00,000 and depreciates by 10% every year. Find its value after 3 years.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹3,64,500', true],
                    ['₹3,50,000', false],
                    ['₹3,75,000', false],
                    ['₹3,60,000', false],
                ],
                'solution' => "Step 1: Value after 3 years = 5,00,000 × (0.9)^3.\nStep 2: (0.9)^3 = 0.729.\nStep 3: 5,00,000 × 0.729 = ₹3,64,500.\nAnswer: ₹3,64,500",
            ],
            [
                'name' => '[Board S5] Q29. A company’s revenue was ₹4.5 crore, cost of goods was ₹3.0 crore, and other expenses were ₹0.6 crore. Find its gross profit, net profit, and net profit percentage on revenue.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Gross profit = ₹1.5 crore, Net profit = ₹0.9 crore; 20%', true],
                    ['Gross profit = ₹1.5 crore, Net profit = ₹0.9 crore; 30%', false],
                    ['Gross profit = ₹0.9 crore, Net profit = ₹1.5 crore; 20%', false],
                    ['Gross profit = ₹1.5 crore, Net profit = ₹1.0 crore; 22.22%', false],
                ],
                'solution' => "Step 1: Gross profit = 4.5 − 3.0 = ₹1.5 crore.\nStep 2: Net profit = 1.5 − 0.6 = ₹0.9 crore.\nStep 3: Net profit % on revenue = (0.9 / 4.5) × 100 = 20%.\nAnswer: Gross profit = ₹1.5 crore, Net profit = ₹0.9 crore; 20%",
            ],
            [
                'name' => '[Board S5] Q30. A shopkeeper marks a mixer at ₹3,200 and offers a 12.5% discount. What is the selling price? If his cost price was ₹2,500, find his profit percentage.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['SP = ₹2,800; Profit = 12%', true],
                    ['SP = ₹2,800; Profit = 10%', false],
                    ['SP = ₹2,900; Profit = 16%', false],
                    ['SP = ₹2,700; Profit = 8%', false],
                ],
                'solution' => "Step 1: 12.5% = 1/8. Discount = (1/8) × 3,200 = ₹400.\nStep 2: SP = 3,200 − 400 = ₹2,800.\nStep 3: Profit = 2,800 − 2,500 = ₹300 => Profit % = (300/2,500) × 100 = 12%.\nAnswer: SP = ₹2,800; Profit = 12%",
            ],
            [
                'name' => '[Board S5] Q31. In an orchard, 40% of the trees are mango trees, 35% are guava trees, and the remaining 150 trees are coconut trees. Find the total number of trees and the number of mango trees.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Total = 600 trees; Mango = 240 trees', true],
                    ['Total = 500 trees; Mango = 200 trees', false],
                    ['Total = 600 trees; Mango = 210 trees', false],
                    ['Total = 750 trees; Mango = 300 trees', false],
                ],
                'solution' => "Step 1: Coconut trees percentage = 100% − (40% + 35%) = 25%.\nStep 2: 25% of total = 150 => Total trees = 150 × 4 = 600.\nStep 3: Mango trees = 40% of 600 = 0.40 × 600 = 240.\nAnswer: Total = 600 trees; Mango = 240 trees",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. A bank offers 8% p.a. interest on a ₹25,000 Fixed Deposit for 2 years. (a) Find the maturity amount without compounding. (b) Find the maturity amount with annual compounding. (c) How much extra interest does compounding give, and what is the percentage gain in both cases?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Without compounding: ₹29,000 (16%); With compounding: ₹29,160 (16.64%); Extra = ₹160', true],
                    ['Without compounding: ₹29,000 (16%); With compounding: ₹29,200 (16.8%); Extra = ₹200', false],
                    ['Without compounding: ₹27,000 (8%); With compounding: ₹29,160 (16.64%); Extra = ₹2,160', false],
                    ['Without compounding: ₹29,000 (16%); With compounding: ₹29,080 (16.32%); Extra = ₹80', false],
                ],
                'solution' => "Step 1: Without compounding: Amount = 25,000 × (1 + 0.08 × 2) = 25,000 × 1.16 = ₹29,000 (16% gain).\nStep 2: With compounding: Amount = 25,000 × (1.08)^2 = 25,000 × 1.1664 = ₹29,160 (16.64% gain).\nStep 3: Extra interest = 29,160 − 29,000 = ₹160.\nAnswer: Without compounding: ₹29,000 (16%); With compounding: ₹29,160 (16.64%); Extra = ₹160",
            ],
            [
                'name' => '[Board S5] Q33. A trader buys goods for ₹15,000 and marks them 60% above cost price. He wants to offer a discount on the marked price such that he still makes a 20% profit on his cost price. (a) What is the marked price? (b) What is the required selling price? (c) What percentage discount should he offer on the marked price?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['MP = ₹24,000, SP = ₹18,000; Discount = 25%', true],
                    ['MP = ₹24,000, SP = ₹18,000; Discount = 40%', false],
                    ['MP = ₹24,000, SP = ₹19,200; Discount = 20%', false],
                    ['MP = ₹22,500, SP = ₹18,000; Discount = 20%', false],
                ],
                'solution' => "Step 1: MP = 15,000 × 1.60 = ₹24,000.\nStep 2: Desired SP (20% profit on CP) = 15,000 × 1.20 = ₹18,000.\nStep 3: Discount amount = 24,000 − 18,000 = ₹6,000.\nStep 4: Discount % on MP = (6,000 / 24,000) × 100 = 25%.\nAnswer: MP = ₹24,000, SP = ₹18,000; Discount = 25%",
            ],
            [
                'name' => '[Board S5] Q34. A bacteria culture starts at 2,00,000 and grows by 10% in Hour 1, 10% in Hour 2, and then decreases by 15% in Hour 3 due to an antibiotic. (a) Find the bacteria count after Hour 1, Hour 2, and Hour 3. (b) What is the net percentage change over the 3 hours?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2,20,000; 2,42,000; 2,05,700; Net increase of 2.85%', true],
                    ['2,20,000; 2,42,000; 2,05,700; Net increase of 5%', false],
                    ['2,20,000; 2,40,000; 2,04,000; Net increase of 2%', false],
                    ['2,20,000; 2,42,000; 2,10,000; Net increase of 5%', false],
                ],
                'solution' => "Step 1: After Hour 1 = 2,00,000 × 1.10 = 2,20,000.\nStep 2: After Hour 2 = 2,20,000 × 1.10 = 2,42,000.\nStep 3: After Hour 3 = 2,42,000 × 0.85 = 2,05,700.\nStep 4: Net change = +5,700 => (5,700 / 2,00,000) × 100 = +2.85%.\nAnswer: 2,20,000; 2,42,000; 2,05,700; Net increase of 2.85%",
            ],
            [
                'name' => '[Board S5] Q35. Two successive discounts of 20% + 10% are offered at Store X, while Store Y offers a single flat discount of 28% on an item marked at ₹2,500. (a) Find the selling price at Store X and Store Y. (b) Which store is cheaper, and by how much?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both cost ₹1,800 (28% effective discount); both stores charge the exact same price', true],
                    ['Store X: ₹1,750, Store Y: ₹1,800; Store X is cheaper by ₹50', false],
                    ['Store X: ₹1,850, Store Y: ₹1,800; Store Y is cheaper by ₹50', false],
                    ['Store X: ₹1,800, Store Y: ₹1,750; Store Y is cheaper by ₹50', false],
                ],
                'solution' => "Step 1: Store X: After 20% off, price = 2,500 × 0.80 = ₹2,000.\nStep 2: After 10% off ₹2,000, SP at Store X = 2,000 × 0.90 = ₹1,800.\nStep 3: Store Y: After 28% off, SP = 2,500 × 0.72 = ₹1,800.\nStep 4: Both stores give the exact same selling price of ₹1,800 (since 0.80 × 0.90 = 0.72).\nAnswer: Both cost ₹1,800 (28% effective discount); both stores charge the exact same price",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study (Electronics Bill with GST):\nA customer buys 2 LED tube lights at ₹250 each and 1 ceiling fan at ₹1,500. The shop adds 18% GST (9% CGST + 9% SGST) to the subtotal.\n(a) Find the subtotal and the total GST amount.\n(b) Find the final amount payable by the customer.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Subtotal ₹2,000, GST ₹360 (CGST ₹180 + SGST ₹180); Final bill ₹2,360', true],
                    ['Subtotal ₹2,000, GST ₹180; Final bill ₹2,180', false],
                    ['Subtotal ₹1,750, GST ₹315; Final bill ₹2,065', false],
                    ['Subtotal ₹2,000, GST ₹400; Final bill ₹2,400', false],
                ],
                'solution' => "Step 1: Subtotal = (2 × 250) + 1,500 = 500 + 1,500 = ₹2,000.\nStep 2: CGST = 9% of 2,000 = ₹180; SGST = 9% of 2,000 = ₹180; Total GST = ₹360.\nStep 3: Final bill = 2,000 + 360 = ₹2,360.\nAnswer: Subtotal ₹2,000, GST ₹360 (CGST ₹180 + SGST ₹180); Final bill ₹2,360",
            ],
            [
                'name' => "[Board S5] Q37. Case Study (Biscuit Sugar Comparison):\nNaina eats 80 g of Biscuit A (30% sugar) and 120 g of Biscuit B (20% sugar).\n(a) How many grams of sugar does she get from Biscuit A and from Biscuit B?\n(b) What percentage of the total 200 g of biscuits she ate is sugar?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['24 g from A, 24 g from B; Total sugar = 48 g, which is 24% of 200 g', true],
                    ['24 g from A, 24 g from B; Total sugar = 48 g, which is 25% of 200 g', false],
                    ['30 g from A, 20 g from B; Total sugar = 50 g, which is 25% of 200 g', false],
                    ['24 g from A, 16 g from B; Total sugar = 40 g, which is 20% of 200 g', false],
                ],
                'solution' => "Step 1: Sugar from Biscuit A = 30% of 80 = 24 g.\nStep 2: Sugar from Biscuit B = 20% of 120 = 24 g.\nStep 3: Total sugar = 24 + 24 = 48 g out of 200 g.\nStep 4: Overall sugar % = (48 / 200) × 100 = 24%.\nAnswer: 24 g from A, 24 g from B; Total sugar = 48 g, which is 24% of 200 g",
            ],
            [
                'name' => "[Board S5] Q38. Case Study (Daily Sales Target Tracking):\nA shopkeeper sets a daily sales target of ₹4,000. On Monday he sells ₹3,200, on Tuesday ₹4,000, and on Wednesday ₹5,400.\n(a) What percentage of his target did he achieve on Monday, Tuesday, and Wednesday?\n(b) By what percentage did he exceed his target on Wednesday?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Monday: 80%, Tuesday: 100%, Wednesday: 135%; Exceeded by 35%', true],
                    ['Monday: 80%, Tuesday: 100%, Wednesday: 125%; Exceeded by 25%', false],
                    ['Monday: 75%, Tuesday: 100%, Wednesday: 135%; Exceeded by 35%', false],
                    ['Monday: 80%, Tuesday: 100%, Wednesday: 140%; Exceeded by 40%', false],
                ],
                'solution' => "Step 1: Monday = (3,200 / 4,000) × 100 = 80%.\nStep 2: Tuesday = (4,000 / 4,000) × 100 = 100%.\nStep 3: Wednesday = (5,400 / 4,000) × 100 = 135%, which is 35% above his target.\nAnswer: Monday: 80%, Tuesday: 100%, Wednesday: 135%; Exceeded by 35%",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions in Disguise, Board Set-5',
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
