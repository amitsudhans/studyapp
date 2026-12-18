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

class Class8MathsPart2Chapter1FractionsInDisguiseBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. The word “per cent” is derived from the Latin phrase “per centum”, which means:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['By the hundred / out of hundred', true],
                    ['By the thousand', false],
                    ['By the ten', false],
                    ['Half of a whole', false],
                ],
                'solution' => "Step 1: 'Per centum' in Latin means 'by the hundred' or 'out of hundred'.\nAnswer: By the hundred / out of hundred",
            ],
            [
                'name' => '[Board S3] Q2. Express 7/14 as a percentage.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50%', true],
                    ['49%', false],
                    ['70%', false],
                    ['35%', false],
                ],
                'solution' => "Step 1: 7/14 = 1/2 = 50%.\nAnswer: 50%",
            ],
            [
                'name' => '[Board S3] Q3. Which symbol correctly fills the blank: 30% ___ 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
                'solution' => "Step 1: 1/3 = 33.33%.\nStep 2: Since 30% < 33.33%, 30% < 1/3.\nAnswer: <",
            ],
            [
                'name' => '[Board S3] Q4. Express 173% as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.73', true],
                    ['0.173', false],
                    ['17.3', false],
                    ['0.0173', false],
                ],
                'solution' => "Step 1: 173% = 173/100 = 1.73.\nAnswer: 1.73",
            ],
            [
                'name' => '[Board S3] Q5. What is 25% of 160?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40', true],
                    ['32', false],
                    ['48', false],
                    ['25', false],
                ],
                'solution' => "Step 1: 25% is 1/4.\nStep 2: (1/4) × 160 = 40.\nAnswer: 40",
            ],
            [
                'name' => '[Board S3] Q6. Fill in the blank: 3 is ___ % of 300.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1%', true],
                    ['10%', false],
                    ['0.1%', false],
                    ['3%', false],
                ],
                'solution' => "Step 1: (3/300) × 100 = 1%.\nAnswer: 1%",
            ],
            [
                'name' => '[Board S3] Q7. A biscuit variety has 9/34 sugar by weight. What is this as a percentage (rounded to 2 decimal places)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26.47%', true],
                    ['28.88%', false],
                    ['24.67%', false],
                    ['34.00%', false],
                ],
                'solution' => "Step 1: (9/34) × 100 = 900 ÷ 34 ≈ 26.47%.\nAnswer: 26.47%",
            ],
            [
                'name' => '[Board S3] Q8. If 100% of m is 215, what is 6% of m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12.9', true],
                    ['1.29', false],
                    ['21.5', false],
                    ['129', false],
                ],
                'solution' => "Step 1: 1% of m = 2.15.\nStep 2: 6% of m = 6 × 2.15 = 12.9.\nAnswer: 12.9",
            ],
            [
                'name' => '[Board S3] Q9. On Day 6, Kishanlal made ₹9,550 against a daily target of ₹5,000. What percentage of his target did he achieve?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['191%', true],
                    ['156%', false],
                    ['181%', false],
                    ['200%', false],
                ],
                'solution' => "Step 1: (9550/5000) × 100 = 9550 ÷ 50 = 191%.\nAnswer: 191%",
            ],
            [
                'name' => '[Board S3] Q10. The population of a state in 1991 is 165% of that in 1961. This means the population from 1961 to 1991 increased by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['65%', true],
                    ['165%', false],
                    ['35%', false],
                    ['1.65%', false],
                ],
                'solution' => "Step 1: 165% = 100% + 65%, which is an increase of 65%.\nAnswer: 65%",
            ],
            [
                'name' => '[Board S3] Q11. A shopkeeper buys a geometry box for ₹75 and sells it for ₹110. What is his profit margin with respect to cost?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46.67%', true],
                    ['35%', false],
                    ['31.82%', false],
                    ['50%', false],
                ],
                'solution' => "Step 1: Profit = 110 − 75 = ₹35.\nStep 2: Profit % = (35/75) × 100 = (7/15) × 100 ≈ 46.67%.\nAnswer: 46.67%",
            ],
            [
                'name' => '[Board S3] Q12. In a ₹1,600-voter election, the winner got 500 votes. What percentage of total votes did the winner get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['31.25%', true],
                    ['32%', false],
                    ['25%', false],
                    ['35.5%', false],
                ],
                'solution' => "Step 1: (500/1600) × 100 = 500/16 = 31.25%.\nAnswer: 31.25%",
            ],
            [
                'name' => '[Board S3] Q13. If principal p is invested at annual interest rate r (in decimal) for t years WITH annual compounding, the maturity amount is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p(1 + r)^t', true],
                    ['p(1 + rt)', false],
                    ['p × r^t', false],
                    ['p + (1 + r)^t', false],
                ],
                'solution' => "Step 1: Each year multiplies the principal by (1 + r).\nStep 2: After t years, amount = p(1 + r)^t.\nAnswer: p(1 + r)^t",
            ],
            [
                'name' => '[Board S3] Q14. A city’s population is 1.5 crore and rises by 3% every year. What is the expected population after 1 year?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.545 crore', true],
                    ['1.53 crore', false],
                    ['1.80 crore', false],
                    ['1.503 crore', false],
                ],
                'solution' => "Step 1: 1.5 × 1.03 = 1.545 crore.\nAnswer: 1.545 crore",
            ],
            [
                'name' => '[Board S3] Q15. Which of the following is greater: 45% of 200 or 10% of 490?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45% of 200 (90 vs 49)', true],
                    ['10% of 490 (49 vs 45)', false],
                    ['Both are equal', false],
                    ['45% of 200 (45 vs 49)', false],
                ],
                'solution' => "Step 1: 45% of 200 = 0.45 × 200 = 90.\nStep 2: 10% of 490 = 0.10 × 490 = 49.\nStep 3: 90 > 49.\nAnswer: 45% of 200 (90 vs 49)",
            ],
            [
                'name' => '[Board S3] Q16. A shop offers “Buy 3 and get 1 free”. What is the percentage discount?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25%', true],
                    ['33.33%', false],
                    ['30%', false],
                    ['20%', false],
                ],
                'solution' => "Step 1: You pay for 3 items and get 4 items total.\nStep 2: Discount = (1/4) × 100 = 25%.\nAnswer: 25%",
            ],
            [
                'name' => '[Board S3] Q17. Ariba says, “The number of marbles with me is 120% of the marbles Arun has.” What fraction of Ariba’s marbles does Arun have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/6 (or 83.33%)', true],
                    ['4/5 (or 80%)', false],
                    ['6/5 (or 120%)', false],
                    ['2/3 (or 66.67%)', false],
                ],
                'solution' => "Step 1: Ariba = 1.2 × Arun = (6/5) × Arun.\nStep 2: Therefore, Arun = (5/6) × Ariba ≈ 83.33% of Ariba’s marbles.\nAnswer: 5/6 (or 83.33%)",
            ],
            [
                'name' => '[Board S3] Q18. What is 62% of 360?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['223.2', true],
                    ['216.0', false],
                    ['225.2', false],
                    ['220.4', false],
                ],
                'solution' => "Step 1: 62% of 360 = 0.62 × 360 = 223.2.\nAnswer: 223.2",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): For any two numbers x and y, x% of y is always equal to y% of x.\nReason (R): By definition, x% of y = (x/100) × y = xy/100, and y% of x = (y/100) × x = xy/100.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: (x/100) × y = xy/100 = (y/100) × x by commutativity of multiplication.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): With annual compounding, ₹1,000 at 10% p.a. doubles in fewer years than without compounding.\nReason (R): In compounding, interest earned each year is added to the principal, so the interest grows exponentially rather than linearly.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Without compounding at 10% p.a., ₹1,000 takes 10 years to double (10 × 10% = 100%). With compounding, 1.1^8 ≈ 2.14, so it doubles in less than 8 years.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Express 3/5 and 5/11 as percentages (round 5/11 to 2 decimal places).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['60% and 45.45%', true],
                    ['60% and 44.45%', false],
                    ['55% and 45.45%', false],
                    ['60% and 45.00%', false],
                ],
                'solution' => "Step 1: (3/5) × 100 = 60%.\nStep 2: (5/11) × 100 = 500/11 ≈ 45.45%.\nAnswer: 60% and 45.45%",
            ],
            [
                'name' => '[Board S3] Q22. If 90% of n is 270, find 9% of n and 100% of n.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['27 and 300', true],
                    ['30 and 300', false],
                    ['27 and 270', false],
                    ['24 and 300', false],
                ],
                'solution' => "Step 1: 9% is 90% ÷ 10 = 270 ÷ 10 = 27.\nStep 2: 100% = 90% + 10% = 270 + 30 = 300 (or 10% = 30, so 100% = 300).\nAnswer: 27 and 300",
            ],
            [
                'name' => '[Board S3] Q23. Kishanlal’s daily sales target is ₹5,000. On Day 7 he achieved 150% of his target and on Day 8 he achieved 210%. Find his sales on Day 7 and Day 8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Day 7: ₹7,500, Day 8: ₹10,500', true],
                    ['Day 7: ₹7,500, Day 8: ₹10,000', false],
                    ['Day 7: ₹6,500, Day 8: ₹10,500', false],
                    ['Day 7: ₹8,000, Day 8: ₹10,500', false],
                ],
                'solution' => "Step 1: Day 7 = 1.5 × 5,000 = ₹7,500.\nStep 2: Day 8 = 2.1 × 5,000 = ₹10,500.\nAnswer: Day 7: ₹7,500, Day 8: ₹10,500",
            ],
            [
                'name' => '[Board S3] Q24. Snehal sold strawberries at ₹80 per kg with a 12% loss. Find his cost price per kg (rounded to 2 decimal places).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹90.91', true],
                    ['₹89.60', false],
                    ['₹92.00', false],
                    ['₹88.00', false],
                ],
                'solution' => "Step 1: 12% loss means SP = 88% of CP.\nStep 2: 0.88 × CP = 80 => CP = 80 ÷ 0.88 ≈ ₹90.91.\nAnswer: ₹90.91",
            ],
            [
                'name' => '[Board S3] Q25. Compare 30% of 80 and 24% of 64. Which is greater and by how much?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30% of 80 is greater by 8.64 (24 vs 15.36)', true],
                    ['24% of 64 is greater by 8.64', false],
                    ['30% of 80 is greater by 9.64 (24 vs 14.36)', false],
                    ['30% of 80 is greater by 7.64', false],
                ],
                'solution' => "Step 1: 30% of 80 = 0.30 × 80 = 24.\nStep 2: 24% of 64 = 0.24 × 64 = 15.36.\nStep 3: Difference = 24 − 15.36 = 8.64.\nAnswer: 30% of 80 is greater by 8.64 (24 vs 15.36)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. A biscuit factory tests two varieties: Variety 1 has 9/34 sugar and Variety 2 has 13/45 sugar. Convert both to percentages (2 decimal places) and state which is more sugary.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Variety 1: 26.47%, Variety 2: 28.89%; Variety 2 is more sugary', true],
                    ['Variety 1: 26.47%, Variety 2: 24.89%; Variety 1 is more sugary', false],
                    ['Variety 1: 25.00%, Variety 2: 28.89%; Variety 2 is more sugary', false],
                    ['Variety 1: 28.89%, Variety 2: 26.47%; Variety 1 is more sugary', false],
                ],
                'solution' => "Step 1: Variety 1 = (9/34) × 100 ≈ 26.47%.\nStep 2: Variety 2 = (13/45) × 100 ≈ 28.89%.\nStep 3: Variety 2 has a higher sugar percentage (28.89% > 26.47%).\nAnswer: Variety 1: 26.47%, Variety 2: 28.89%; Variety 2 is more sugary",
            ],
            [
                'name' => '[Board S3] Q27. Manisha buys 50 kg fertiliser bags at ₹500 per bag and sells them at ₹750 per bag. Calculate her profit percentage with respect to (a) cost price and (b) selling price.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50% on CP; 33.33% on SP', true],
                    ['33.33% on CP; 50% on SP', false],
                    ['50% on CP; 25% on SP', false],
                    ['40% on CP; 33.33% on SP', false],
                ],
                'solution' => "Step 1: Profit = 750 − 500 = ₹250.\nStep 2: On CP: (250/500) × 100 = 50%.\nStep 3: On SP: (250/750) × 100 = 33.33%.\nAnswer: 50% on CP; 33.33% on SP",
            ],
            [
                'name' => '[Board S3] Q28. In a laboratory experiment, the number of bacteria increases at 2.5% per hour. If the initial count is 5,06,000, find the count at the end of 2 hours (rounded to nearest whole number).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5,31,616', true],
                    ['5,31,300', false],
                    ['5,25,000', false],
                    ['5,40,250', false],
                ],
                'solution' => "Step 1: After 2 hours, count = 5,06,000 × (1.025)^2.\nStep 2: (1.025)^2 = 1.050625.\nStep 3: 5,06,000 × 1.050625 = 5,31,616.25 ≈ 5,31,616.\nAnswer: 5,31,616",
            ],
            [
                'name' => '[Board S3] Q29. Bus fares were increased by 3% last year and by 4% this year. If the original fare was ₹100, find the final fare and the overall percentage increase over the 2 years.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹107.12; 7.12% overall increase', true],
                    ['₹107.00; 7% overall increase', false],
                    ['₹107.20; 7.2% overall increase', false],
                    ['₹106.12; 6.12% overall increase', false],
                ],
                'solution' => "Step 1: After 3% increase: 100 × 1.03 = ₹103.\nStep 2: After 4% increase: 103 × 1.04 = ₹107.12.\nStep 3: Overall percentage increase = 7.12%.\nAnswer: ₹107.12; 7.12% overall increase",
            ],
            [
                'name' => '[Board S3] Q30. A city’s population is 1.5 crore and rises by 3% every year. Find the expected population after 3 years (in crores, rounded to 3 decimal places).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1.639 crore', true],
                    ['1.635 crore', false],
                    ['1.650 crore', false],
                    ['1.620 crore', false],
                ],
                'solution' => "Step 1: Population after 3 years = 1.5 × (1.03)^3.\nStep 2: (1.03)^3 = 1.092727.\nStep 3: 1.5 × 1.092727 = 1.6390905 ≈ 1.639 crore.\nAnswer: 1.639 crore",
            ],
            [
                'name' => '[Board S3] Q31. Mariam’s farm has a bull: on Day 1 she gives 2 units of fodder and he eats 1 unit; on Day 2 she gives 3 and he eats 2; on Day 3 she gives 4 and he eats 3; on Day 99 she gives 100 and he eats 99. Find the percentage eaten on Day 1, Day 2, and Day 99. What pattern do you observe?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50%, 66.67%, 99%; Percentage increases toward 100% as fodder increases', true],
                    ['50%, 66.67%, 99%; Percentage stays constant', false],
                    ['50%, 75%, 99%; Percentage decreases', false],
                    ['100%, 66.67%, 99%; Percentage fluctuates', false],
                ],
                'solution' => "Step 1: Day 1: (1/2) × 100 = 50%.\nStep 2: Day 2: (2/3) × 100 ≈ 66.67%.\nStep 3: Day 99: (99/100) × 100 = 99%.\nStep 4: Even though 1 unit is left each day, the percentage eaten increases and approaches 100%.\nAnswer: 50%, 66.67%, 99%; Percentage increases toward 100% as fodder increases",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Bank of Wahapur offers 5% p.a. interest. Compare how much one gets if they deposit ₹20,000 for 4 years (a) without compounding and (b) with annual compounding (to the nearest rupee). Find the difference.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Without compounding: ₹24,000; With compounding: ₹24,310.13 (approx. ₹24,310); Difference ₹310.13', true],
                    ['Without compounding: ₹24,000; With compounding: ₹24,200; Difference ₹200', false],
                    ['Without compounding: ₹22,000; With compounding: ₹24,310; Difference ₹2,310', false],
                    ['Without compounding: ₹24,000; With compounding: ₹24,500; Difference ₹500', false],
                ],
                'solution' => "Step 1: Without compounding: Amount = 20,000 × (1 + 0.05 × 4) = 20,000 × 1.2 = ₹24,000.\nStep 2: With compounding: Amount = 20,000 × (1.05)^4 = 20,000 × 1.21550625 = ₹24,310.125 ≈ ₹24,310.13.\nStep 3: Difference = 24,310.13 − 24,000 = ₹310.13.\nAnswer: Without compounding: ₹24,000; With compounding: ₹24,310.13 (approx. ₹24,310); Difference ₹310.13",
            ],
            [
                'name' => '[Board S3] Q33. A shopkeeper marks up goods by 40% above cost price, then offers a 25% discount on the marked price. (a) Does he make a profit or a loss, and what percentage? (b) If the cost price of an item is ₹2,000, find its marked price, selling price, and profit/loss in rupees.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Profit of 5%; MP = ₹2,800, SP = ₹2,100, Profit = ₹100', true],
                    ['Profit of 15%; MP = ₹2,800, SP = ₹2,300, Profit = ₹300', false],
                    ['Loss of 5%; MP = ₹2,800, SP = ₹1,900, Loss = ₹100', false],
                    ['Profit of 10%; MP = ₹2,800, SP = ₹2,200, Profit = ₹200', false],
                ],
                'solution' => "Step 1: Let CP = 100. Marked price = 140.\nStep 2: After 25% discount, SP = 0.75 × 140 = 105 => 5% profit.\nStep 3: For CP = ₹2,000: MP = 1.4 × 2,000 = ₹2,800.\nStep 4: SP = 0.75 × 2,800 = ₹2,100.\nStep 5: Profit = 2,100 − 2,000 = ₹100.\nAnswer: Profit of 5%; MP = ₹2,800, SP = ₹2,100, Profit = ₹100",
            ],
            [
                'name' => '[Board S3] Q34. World population in 2025 is about 8.2 billion (8,200 million). Find the approximate percentage share (to 1 decimal place) of each country:\n- Germany: 83 million\n- Bangladesh: 175 million\n- USA: 347 million\n- India: 1.46 billion (1,460 million)',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Germany ≈ 1.0%, Bangladesh ≈ 2.1%, USA ≈ 4.2%, India ≈ 17.8%', true],
                    ['Germany ≈ 1.0%, Bangladesh ≈ 2.1%, USA ≈ 8.0%, India ≈ 13.0%', false],
                    ['Germany ≈ 0.1%, Bangladesh ≈ 2.1%, USA ≈ 4.2%, India ≈ 35.0%', false],
                    ['Germany ≈ 2.0%, Bangladesh ≈ 5.0%, USA ≈ 10.0%, India ≈ 18.0%', false],
                ],
                'solution' => "Step 1: Germany = (83 / 8200) × 100 ≈ 1.01% (≈ 1%).\nStep 2: Bangladesh = (175 / 8200) × 100 ≈ 2.13% (≈ 2%).\nStep 3: USA = (347 / 8200) × 100 ≈ 4.23% (≈ 4.2%).\nStep 4: India = (1460 / 8200) × 100 ≈ 17.80% (≈ 18%).\nAnswer: Germany ≈ 1.0%, Bangladesh ≈ 2.1%, USA ≈ 4.2%, India ≈ 17.8%",
            ],
            [
                'name' => '[Board S3] Q35. A contest offers two prize options (you can pick only one):\n- Option A: Deposit ₹100 and get back ₹300.\n- Option B: Deposit ₹1,000 and get back ₹1,500.\n(a) Calculate the percentage gain and absolute rupee gain for each option. (b) Which option would you choose and why?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Option A: 200% gain (₹200); Option B: 50% gain (₹500); Choose Option B for larger absolute rupee profit', true],
                    ['Option A: 300% gain (₹200); Option B: 150% gain (₹500); Choose Option A', false],
                    ['Option A: 200% gain (₹300); Option B: 50% gain (₹1,500); Choose Option B', false],
                    ['Option A: 100% gain (₹200); Option B: 50% gain (₹500); Both are equal', false],
                ],
                'solution' => "Step 1: Option A gain = 300 − 100 = ₹200; Percentage gain = (200/100) × 100 = 200%.\nStep 2: Option B gain = 1,500 − 1,000 = ₹500; Percentage gain = (500/1,000) × 100 = 50%.\nStep 3: Since you can choose each option only once, Option B gives ₹500 profit vs ₹200 in Option A, so Option B yields more money.\nAnswer: Option A: 200% gain (₹200); Option B: 50% gain (₹500); Choose Option B for larger absolute rupee profit",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study (Cakely vs Cakify Bakery Discounts):\nA cake has a marked price of ₹200. Cakely offers a successive discount of “30% + 20%”, while Cakify offers a flat “50% off”.\n(a) Calculate the selling price of the cake at Cakely and at Cakify.\n(b) What is the effective single percentage discount at Cakely?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Cakely: ₹112, Cakify: ₹100; Cakely effective discount = 44%', true],
                    ['Cakely: ₹100, Cakify: ₹100; Cakely effective discount = 50%', false],
                    ['Cakely: ₹112, Cakify: ₹100; Cakely effective discount = 40%', false],
                    ['Cakely: ₹120, Cakify: ₹100; Cakely effective discount = 40%', false],
                ],
                'solution' => "Step 1: At Cakely: 30% off ₹200 = 200 − 60 = ₹140. Then 20% off ₹140 = 140 − 28 = ₹112.\nStep 2: At Cakify: 50% off ₹200 = ₹100.\nStep 3: Cakely discount = 200 − 112 = ₹88 => (88/200) × 100 = 44%.\nAnswer: Cakely: ₹112, Cakify: ₹100; Cakely effective discount = 44%",
            ],
            [
                'name' => "[Board S3] Q37. Case Study (Computer Literacy Survey):\nIn an NSS survey of ability to use computers by age and gender:\n- Teenage: Female 24%, Male 29%\n- Twenties: Female 26%, Male 37%\n- Thirties: Female 14%, Male 25%\n- Seniors (60+): Female 2%, Male 4%\n(a) Which age group has the highest computer literacy, and do women lag behind men across these age groups?\n(b) Is it true that “less than 1 in 10 aged 60 and above can use computers”?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Twenties is highest; Yes, women lag behind; Yes, 2% and 4% are both less than 10% (1 in 10)', true],
                    ['Teenage is highest; No, women are ahead; No, more than 1 in 10', false],
                    ['Twenties is highest; Yes, women lag behind; No, 2% + 4% > 10%', false],
                    ['Thirties is highest; Yes, women lag behind; Yes, less than 1 in 10', false],
                ],
                'solution' => "Step 1: Twenties has the highest percentages (26% female, 37% male).\nStep 2: In every listed age group, the female percentage is lower than the male percentage.\nStep 3: 1 in 10 = 10%. Since both 2% and 4% are well below 10%, less than 1 in 10 seniors can use computers.\nAnswer: Twenties is highest; Yes, women lag behind; Yes, 2% and 4% are both less than 10% (1 in 10)",
            ],
            [
                'name' => "[Board S3] Q38. Case Study (Fixed Deposit Options):\nAn investor deposits ₹6,000 in a bank at 10% p.a. for 3 years. Option 1 pays out interest every year (no compounding). Option 2 adds interest back to the FD each year (compounding).\n(a) Find the total amount received after 3 years under Option 1 and Option 2.\n(b) Express the total amount received as a percentage of the initial deposit in both options.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Option 1: ₹7,800 (130%), Option 2: ₹7,986 (133.1%)', true],
                    ['Option 1: ₹7,800 (130%), Option 2: ₹7,920 (132%)', false],
                    ['Option 1: ₹7,500 (125%), Option 2: ₹7,986 (133.1%)', false],
                    ['Option 1: ₹7,800 (30%), Option 2: ₹7,986 (33.1%)', false],
                ],
                'solution' => "Step 1: Option 1: Interest = 6,000 × 0.10 × 3 = ₹1,800 => Total = ₹7,800. % of deposit = (7,800/6,000) × 100 = 130%.\nStep 2: Option 2: Total = 6,000 × (1.1)^3 = ₹7,986. % of deposit = (7,986/6,000) × 100 = 133.1%.\nAnswer: Option 1: ₹7,800 (130%), Option 2: ₹7,986 (133.1%)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions in Disguise, Board Set-3',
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
