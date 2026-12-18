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

class Class8MathsPart2Chapter1FractionsInDisguiseBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Surya wants to save 2/5 of his prize money. Express this fraction as a percentage.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40%', true],
                    ['20%', false],
                    ['25%', false],
                    ['50%', false],
                ],
                'solution' => "Step 1: (2/5) × 100 = 40%.\nAnswer: 40%",
            ],
            [
                'name' => '[Board S2] Q2. Express the fraction 9/20 as a percentage.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45%', true],
                    ['40%', false],
                    ['55%', false],
                    ['35%', false],
                ],
                'solution' => "Step 1: (9/20) = (9 × 5)/(20 × 5) = 45/100 = 45%.\nAnswer: 45%",
            ],
            [
                'name' => '[Board S2] Q3. What is 16% of 250?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40', true],
                    ['35', false],
                    ['45', false],
                    ['50', false],
                ],
                'solution' => "Step 1: (16/100) × 250 = 0.16 × 250 = 40.\nAnswer: 40",
            ],
            [
                'name' => '[Board S2] Q4. Zubin needs at least 80% out of 75 marks to get an A grade. What is the minimum score required?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60', true],
                    ['55', false],
                    ['65', false],
                    ['70', false],
                ],
                'solution' => "Step 1: 80% of 75 = 0.8 × 75 = 60 marks.\nAnswer: 60",
            ],
            [
                'name' => '[Board S2] Q5. Express 358% as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.58', true],
                    ['0.358', false],
                    ['35.8', false],
                    ['0.0358', false],
                ],
                'solution' => "Step 1: 358% = 358/100 = 3.58.\nAnswer: 3.58",
            ],
            [
                'name' => '[Board S2] Q6. Fill in the blank: ___ is 40% of 4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.6', true],
                    ['0.16', false],
                    ['16', false],
                    ['2.4', false],
                ],
                'solution' => "Step 1: 40% of 4 = 0.4 × 4 = 1.6.\nAnswer: 1.6",
            ],
            [
                'name' => '[Board S2] Q7. A farmer harvested 260 kg of wheat last year and 650 kg this year. What percentage of last year’s harvest is this year’s harvest?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['250%', true],
                    ['150%', false],
                    ['200%', false],
                    ['40%', false],
                ],
                'solution' => "Step 1: (650/260) × 100 = 2.5 × 100 = 250%.\nAnswer: 250%",
            ],
            [
                'name' => '[Board S2] Q8. What is 7% of 10 kg in grams?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['700 g', true],
                    ['70 g', false],
                    ['7 g', false],
                    ['7,000 g', false],
                ],
                'solution' => "Step 1: 10 kg = 10,000 g.\nStep 2: 7% of 10,000 g = 0.07 × 10,000 = 700 g.\nAnswer: 700 g",
            ],
            [
                'name' => '[Board S2] Q9. The average footfall in a theatre fell from 160 to 100. What is the percentage decrease?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['37.5%', true],
                    ['60%', false],
                    ['40%', false],
                    ['32.5%', false],
                ],
                'solution' => "Step 1: Decrease = 160 − 100 = 60.\nStep 2: Percentage decrease = (60/160) × 100 = 37.5%.\nAnswer: 37.5%",
            ],
            [
                'name' => '[Board S2] Q10. Shambhavi sells crayon boxes at ₹50 per box with a profit margin of 25% on cost price. What was her cost price?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹40', true],
                    ['₹37.50', false],
                    ['₹42', false],
                    ['₹35', false],
                ],
                'solution' => "Step 1: 1.25 × CP = 50 => CP = 50 ÷ 1.25 = ₹40.\nAnswer: ₹40",
            ],
            [
                'name' => '[Board S2] Q11. A carpenter’s material cost for a chair is ₹475 and he wants a 50% profit margin. At what price should he sell it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹712.50', true],
                    ['₹700.00', false],
                    ['₹675.00', false],
                    ['₹725.00', false],
                ],
                'solution' => "Step 1: Profit = 50% of 475 = ₹237.50.\nStep 2: Selling price = 475 + 237.50 = ₹712.50.\nAnswer: ₹712.50",
            ],
            [
                'name' => '[Board S2] Q12. In a month, Manisha’s sales were ₹1,50,000, cost of goods was ₹1,00,000, and monthly expenses were ₹5,000. What is her net profit percentage on revenue?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30%', true],
                    ['33.33%', false],
                    ['45%', false],
                    ['25%', false],
                ],
                'solution' => "Step 1: Net profit = 1,50,000 − 1,00,000 − 5,000 = ₹45,000.\nStep 2: Net profit % on revenue = (45,000/1,50,000) × 100 = 30%.\nAnswer: 30%",
            ],
            [
                'name' => '[Board S2] Q13. The population of Bengaluru in 2025 is about 250% of its population in 2000. If the population in 2000 was 50 lakhs, what is it in 2025?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['125 lakhs', true],
                    ['100 lakhs', false],
                    ['150 lakhs', false],
                    ['75 lakhs', false],
                ],
                'solution' => "Step 1: 250% of 50 lakhs = 2.5 × 50 = 125 lakhs.\nAnswer: 125 lakhs",
            ],
            [
                'name' => '[Board S2] Q14. Jasmine invests p for 4 years at 6% p.a. WITHOUT compounding. Which expression gives the total amount she will get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p + (p × 0.06 × 4)', true],
                    ['p × 6 × 4', false],
                    ['p × 1.06 × 4', false],
                    ['p × 0.6 × 4', false],
                ],
                'solution' => "Step 1: Simple interest for 4 years = p × 0.06 × 4.\nStep 2: Total amount = p + (p × 0.06 × 4).\nAnswer: p + (p × 0.06 × 4)",
            ],
            [
                'name' => '[Board S2] Q15. If ₹6,000 is deposited at 10% p.a. WITH annual compounding for 3 years, what is the maturity amount?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹7,986', true],
                    ['₹7,800', false],
                    ['₹7,900', false],
                    ['₹8,000', false],
                ],
                'solution' => "Step 1: Amount = 6000 × (1.1)^3 = 6000 × 1.331 = ₹7,986.\nAnswer: ₹7,986",
            ],
            [
                'name' => '[Board S2] Q16. A mouse population starts at p. Monthly changes are +5%, −2%, and −3%. What is the population after 3 months?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p × 1.05 × 0.98 × 0.97', true],
                    ['p × 0.05 × 0.02 × 0.03', false],
                    ['p + 0.05 − 0.02 − 0.03', false],
                    ['p', false],
                ],
                'solution' => "Step 1: +5% multiplies by 1.05, −2% multiplies by 0.98, and −3% multiplies by 0.97.\nStep 2: Final population = p × 1.05 × 0.98 × 0.97.\nAnswer: p × 1.05 × 0.98 × 0.97",
            ],
            [
                'name' => '[Board S2] Q17. What is 1% of 1 hour in seconds?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 seconds', true],
                    ['60 seconds', false],
                    ['3.6 seconds', false],
                    ['18 seconds', false],
                ],
                'solution' => "Step 1: 1 hour = 3,600 seconds.\nStep 2: 1% of 3,600 = 0.01 × 3,600 = 36 seconds.\nAnswer: 36 seconds",
            ],
            [
                'name' => '[Board S2] Q18. A shop offers “Buy 1 and get 1 free”. What is the percentage discount?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50%', true],
                    ['100%', false],
                    ['25%', false],
                    ['33.33%', false],
                ],
                'solution' => "Step 1: You pay for 1 item and receive 2 items.\nStep 2: Discount = (1/2) × 100 = 50%.\nAnswer: 50%",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): A 3% increase in bus fare followed by a 4% increase gives a total increase of 7.12%, not 7%.\nReason (R): The second increase of 4% is calculated on the already increased fare (1.03 times original), giving 1.03 × 1.04 = 1.0712.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 1.03 × 1.04 = 1.0712, which is a 7.12% increase.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Comparing 10% of a day and 1% of a week shows that 10% of a day is longer.\nReason (R): 10% of 24 hours is 2.4 hours, whereas 1% of 168 hours (7 days) is 1.68 hours.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 10% of 24 hours = 2.4 hours.\nStep 2: 1% of (7 × 24 = 168 hours) = 1.68 hours.\nStep 3: Since 2.4 > 1.68, both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Express 72/150 and 1/3 as percentages.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48% and 33.33%', true],
                    ['48% and 30%', false],
                    ['45% and 33.33%', false],
                    ['52% and 33.33%', false],
                ],
                'solution' => "Step 1: (72/150) × 100 = (24/50) × 100 = 48%.\nStep 2: (1/3) × 100 ≈ 33.33%.\nAnswer: 48% and 33.33%",
            ],
            [
                'name' => '[Board S2] Q22. If 30% of k is 70, find 60% of k and 120% of k.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['140 and 280', true],
                    ['140 and 210', false],
                    ['105 and 210', false],
                    ['140 and 240', false],
                ],
                'solution' => "Step 1: 60% is 2 × 30%, so 60% of k = 2 × 70 = 140.\nStep 2: 120% is 4 × 30%, so 120% of k = 4 × 70 = 280.\nAnswer: 140 and 280",
            ],
            [
                'name' => '[Board S2] Q23. The price of 1 kg of rice was ₹38 in 2024 and ₹42 in 2025. Find the rate of inflation (percentage increase), rounded to 2 decimal places.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10.53%', true],
                    ['9.52%', false],
                    ['11.50%', false],
                    ['10.00%', false],
                ],
                'solution' => "Step 1: Increase = 42 − 38 = ₹4.\nStep 2: Rate of inflation = (4/38) × 100 = 400/38 ≈ 10.53%.\nAnswer: 10.53%",
            ],
            [
                'name' => '[Board S2] Q24. Shyamala bought decorative vases at ₹2,650 each and sold one damaged piece at an 18% loss. Find the selling price.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹2,173', true],
                    ['₹2,120', false],
                    ['₹2,223', false],
                    ['₹2,250', false],
                ],
                'solution' => "Step 1: Selling price = 82% of 2,650 = 0.82 × 2,650 = ₹2,173.\nAnswer: ₹2,173",
            ],
            [
                'name' => '[Board S2] Q25. The total sales (revenue) of a company was ₹2.5 crore last year. If they had a 25% profit margin on cost (or on revenue), find the total expenditure.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹2 crore (if 25% margin on cost) or ₹1.875 crore (if 25% of revenue)', true],
                    ['₹1.5 crore', false],
                    ['₹2.25 crore', false],
                    ['₹1.75 crore', false],
                ],
                'solution' => "Step 1: If profit is 25% on cost: 1.25 × cost = 2.5 crore => cost = ₹2 crore.\nStep 2: If profit is 25% of revenue: profit = 0.25 × 2.5 = ₹0.625 crore => cost = ₹1.875 crore.\nAnswer: ₹2 crore (if 25% margin on cost) or ₹1.875 crore (if 25% of revenue)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Workers in a coffee plantation take 18 days to pick coffee berries in 20% of the plantation. How many days will they take for the entire plantation at the same rate?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['90 days', true],
                    ['72 days', false],
                    ['100 days', false],
                    ['80 days', false],
                ],
                'solution' => "Step 1: 20% is 1/5 of the plantation.\nStep 2: Total days for 100% = 18 × 5 = 90 days.\nAnswer: 90 days",
            ],
            [
                'name' => '[Board S2] Q27. A badminton coach plans a 90-minute training session in the ratio warm up : play : cool down = 10% : 80% : 10%. Find the duration of each activity.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Warm up: 9 min, Play: 72 min, Cool down: 9 min', true],
                    ['Warm up: 10 min, Play: 70 min, Cool down: 10 min', false],
                    ['Warm up: 9 min, Play: 75 min, Cool down: 6 min', false],
                    ['Warm up: 12 min, Play: 66 min, Cool down: 12 min', false],
                ],
                'solution' => "Step 1: Warm up = 10% of 90 = 9 minutes.\nStep 2: Play = 80% of 90 = 72 minutes.\nStep 3: Cool down = 10% of 90 = 9 minutes.\nAnswer: Warm up: 9 min, Play: 72 min, Cool down: 9 min",
            ],
            [
                'name' => '[Board S2] Q28. Samson bought a car for ₹4,40,000 after getting a 15% discount from the dealer. What was the original price of the car (to the nearest rupee)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹5,17,647', true],
                    ['₹5,06,000', false],
                    ['₹5,20,000', false],
                    ['₹5,10,000', false],
                ],
                'solution' => "Step 1: After a 15% discount, Samson paid 85% of the original price x.\nStep 2: 0.85x = 4,40,000 => x = 4,40,000 ÷ 0.85 ≈ ₹5,17,647.\nAnswer: ₹5,17,647",
            ],
            [
                'name' => '[Board S2] Q29. A 65 g potato chips packet contains 70% potato, 24% vegetable oil, 3% salt, and 3% spices. Find the weight of each ingredient in grams.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Potato: 45.5 g, Oil: 15.6 g, Salt: 1.95 g, Spices: 1.95 g', true],
                    ['Potato: 45.0 g, Oil: 16.0 g, Salt: 2.0 g, Spices: 2.0 g', false],
                    ['Potato: 46.5 g, Oil: 14.6 g, Salt: 1.95 g, Spices: 1.95 g', false],
                    ['Potato: 45.5 g, Oil: 15.0 g, Salt: 2.25 g, Spices: 2.25 g', false],
                ],
                'solution' => "Step 1: Potato = 0.70 × 65 = 45.5 g.\nStep 2: Vegetable oil = 0.24 × 65 = 15.6 g.\nStep 3: Salt = 0.03 × 65 = 1.95 g; Spices = 0.03 × 65 = 1.95 g.\nAnswer: Potato: 45.5 g, Oil: 15.6 g, Salt: 1.95 g, Spices: 1.95 g",
            ],
            [
                'name' => '[Board S2] Q30. If the length of a rectangle is increased by 10% and the area remains unchanged, by what exact percentage does the breadth decrease?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9 1/11 % (or 100/11 %)', true],
                    ['10%', false],
                    ['9%', false],
                    ['11 1/9 %', false],
                ],
                'solution' => "Step 1: Let original length = L and breadth = B, so Area = LB.\nStep 2: New length = 1.1L. For same area, new breadth = LB / (1.1L) = (10/11)B.\nStep 3: Decrease = (1 − 10/11)B = (1/11)B, which is (1/11) × 100 = 100/11 % = 9 1/11 %.\nAnswer: 9 1/11 % (or 100/11 %)",
            ],
            [
                'name' => '[Board S2] Q31. A shopkeeper sets the price of a product with a 35% profit margin, then offers a 30% discount on the selling price due to poor sales. Will he make a profit or a loss, and by what percentage?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Loss of 5.5%', true],
                    ['Profit of 5%', false],
                    ['Profit of 5.5%', false],
                    ['Loss of 4.5%', false],
                ],
                'solution' => "Step 1: Let CP = 100. Marked price = 135.\nStep 2: After 30% discount, SP = 0.70 × 135 = 94.5.\nStep 3: Since 94.5 < 100, he makes a loss of 100 − 94.5 = 5.5%.\nAnswer: Loss of 5.5%",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. The post office offers 7% p.a. interest. (a) How much interest would one get on ₹50,000 for 3 years without compounding? (b) How much MORE interest would one get if it were compounded annually?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Without compounding: ₹10,500; Extra with compounding: ₹752.15', true],
                    ['Without compounding: ₹10,500; Extra with compounding: ₹500.00', false],
                    ['Without compounding: ₹11,252.15; Extra with compounding: ₹752.15', false],
                    ['Without compounding: ₹10,500; Extra with compounding: ₹850.00', false],
                ],
                'solution' => "Step 1: Without compounding: Interest = 50,000 × 0.07 × 3 = ₹10,500.\nStep 2: With compounding: Amount = 50,000 × (1.07)^3 = 50,000 × 1.225043 = ₹61,252.15.\nStep 3: Compound interest = 61,252.15 − 50,000 = ₹11,252.15.\nStep 4: Extra interest = 11,252.15 − 10,500 = ₹752.15.\nAnswer: Without compounding: ₹10,500; Extra with compounding: ₹752.15",
            ],
            [
                'name' => '[Board S2] Q33. Giridhar borrows ₹12,500 at 12% p.a. for 3 years without compounding. Raghava borrows ₹12,500 for 3 years at 10% p.a. compounded annually. Who pays more interest and by how much?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Giridhar pays ₹362.50 more interest (₹4,500 vs ₹4,137.50)', true],
                    ['Raghava pays ₹362.50 more interest (₹4,500 vs ₹4,137.50)', false],
                    ['Giridhar pays ₹400 more interest (₹4,500 vs ₹4,100)', false],
                    ['Both pay the exact same interest of ₹4,500', false],
                ],
                'solution' => "Step 1: Giridhar’s simple interest = 12,500 × 0.12 × 3 = ₹4,500.\nStep 2: Raghava’s compound amount = 12,500 × (1.10)^3 = 12,500 × 1.331 = ₹16,637.50.\nStep 3: Raghava’s compound interest = 16,637.50 − 12,500 = ₹4,137.50.\nStep 4: Giridhar pays 4,500 − 4,137.50 = ₹362.50 more.\nAnswer: Giridhar pays ₹362.50 more interest (₹4,500 vs ₹4,137.50)",
            ],
            [
                'name' => '[Board S2] Q34. The population of a village is 1,250 and is observed to decrease by 10% every decade. (a) Find the expected population after 1 decade, 2 decades, and 3 decades using multiplication by 0.9. (b) What is the total percentage decrease over 3 decades?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1,125; 1,012.5; 911.25 (approx. 910); Total decrease = 27.1%', true],
                    ['1,125; 1,000; 875; Total decrease = 30%', false],
                    ['1,125; 1,012.5; 911.25; Total decrease = 29.1%', false],
                    ['1,150; 1,035; 931.5; Total decrease = 25.5%', false],
                ],
                'solution' => "Step 1: After 1 decade = 1,250 × 0.9 = 1,125.\nStep 2: After 2 decades = 1,125 × 0.9 = 1,012.5.\nStep 3: After 3 decades = 1,012.5 × 0.9 = 911.25 (rounded to ~910).\nStep 4: Remaining fraction = 0.9^3 = 0.729 = 72.9%.\nStep 5: Total percentage decrease = 100% − 72.9% = 27.1%.\nAnswer: 1,125; 1,012.5; 911.25 (approx. 910); Total decrease = 27.1%",
            ],
            [
                'name' => '[Board S2] Q35. A sweater passes through a supply chain:\n- Manufacturer: CP ₹230, SP ₹253\n- Wholesaler: CP ₹253, SP ₹300\n- Retailer (Kishanlal): CP ₹300, MP ₹480, SP ₹430\nFind the profit percentage (with respect to CP) made by (a) the Manufacturer, (b) the Wholesaler, and (c) the Retailer.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Manufacturer: 10%, Wholesaler: 18.58%, Retailer: 43.33%', true],
                    ['Manufacturer: 10%, Wholesaler: 20%, Retailer: 43.33%', false],
                    ['Manufacturer: 12%, Wholesaler: 18.58%, Retailer: 40%', false],
                    ['Manufacturer: 10%, Wholesaler: 15.67%, Retailer: 45%', false],
                ],
                'solution' => "Step 1: Manufacturer profit = 253 − 230 = ₹23 => (23/230) × 100 = 10%.\nStep 2: Wholesaler profit = 300 − 253 = ₹47 => (47/253) × 100 ≈ 18.58%.\nStep 3: Retailer profit = 430 − 300 = ₹130 => (130/300) × 100 ≈ 43.33%.\nAnswer: Manufacturer: 10%, Wholesaler: 18.58%, Retailer: 43.33%",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study (Stock Clearance Sale):\nA provision store offers customers a choice between two discount options on purchases above ₹150: Option 1 is a 20% discount, and Option 2 is a flat ₹50 discount.\n(a) Which option gives a cheaper price for items worth ₹180 and ₹300?\n(b) At what purchase amount do both options give the exact same discount?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['For ₹180: ₹50 discount; For ₹300: 20% discount (₹60 off); Equal at ₹250', true],
                    ['For ₹180: 20% discount; For ₹300: ₹50 discount; Equal at ₹250', false],
                    ['For ₹180: ₹50 discount; For ₹300: 20% discount; Equal at ₹200', false],
                    ['For ₹180: ₹50 discount; For ₹300: ₹50 discount; Equal at ₹225', false],
                ],
                'solution' => "Step 1: For ₹180, 20% = ₹36 < ₹50, so choose ₹50 discount.\nStep 2: For ₹300, 20% = ₹60 > ₹50, so choose 20% discount.\nStep 3: 20% of x = 50 => 0.20x = 50 => x = ₹250.\nAnswer: For ₹180: ₹50 discount; For ₹300: 20% discount (₹60 off); Equal at ₹250",
            ],
            [
                'name' => "[Board S2] Q37. Case Study (Halwa Recipe Scaling):\nA recipe for halwa for 4 people uses Rava: 40%, Sugar: 40%, and Ghee: 20%.\n(a) If you want to make halwa for 8 people, what is the percentage proportion of each ingredient?\n(b) If the total weight of all ingredients is 2 kg, find the weight (in grams) of rava, sugar, and ghee.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Proportions stay 40%, 40%, 20%; Rava 800 g, Sugar 800 g, Ghee 400 g', true],
                    ['Proportions double to 80%, 80%, 40%; Rava 800 g, Sugar 800 g, Ghee 400 g', false],
                    ['Proportions stay 40%, 40%, 20%; Rava 900 g, Sugar 700 g, Ghee 400 g', false],
                    ['Proportions stay 40%, 40%, 20%; Rava 600 g, Sugar 600 g, Ghee 800 g', false],
                ],
                'solution' => "Step 1: Scaling a recipe for 8 people keeps the percentage proportions unchanged: 40% Rava, 40% Sugar, 20% Ghee.\nStep 2: Total weight = 2 kg = 2,000 g.\nStep 3: Rava = 40% of 2,000 = 800 g; Sugar = 40% of 2,000 = 800 g; Ghee = 20% of 2,000 = 400 g.\nAnswer: Proportions stay 40%, 40%, 20%; Rava 800 g, Sugar 800 g, Ghee 400 g",
            ],
            [
                'name' => "[Board S2] Q38. Case Study (GST Sales Receipt):\nAt XY Electricals, a customer buys 3 CFL bulbs at ₹150.00 each. The bill adds CGST 9% and SGST 9% on the subtotal.\n(a) Find the subtotal, the CGST amount, and the SGST amount.\n(b) Find the final bill total.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Subtotal ₹450.00, CGST ₹40.50, SGST ₹40.50; Total ₹531.00', true],
                    ['Subtotal ₹450.00, CGST ₹45.00, SGST ₹45.00; Total ₹540.00', false],
                    ['Subtotal ₹450.00, CGST ₹40.50, SGST ₹40.50; Total ₹490.50', false],
                    ['Subtotal ₹400.00, CGST ₹36.00, SGST ₹36.00; Total ₹472.00', false],
                ],
                'solution' => "Step 1: Subtotal = 3 × 150 = ₹450.00.\nStep 2: CGST = 9% of 450 = 0.09 × 450 = ₹40.50.\nStep 3: SGST = 9% of 450 = ₹40.50.\nStep 4: Total = 450 + 40.50 + 40.50 = ₹531.00.\nAnswer: Subtotal ₹450.00, CGST ₹40.50, SGST ₹40.50; Total ₹531.00",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions in Disguise, Board Set-2',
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
