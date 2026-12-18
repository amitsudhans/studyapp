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

class Class8MathsPart2Chapter1FractionsInDisguiseBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Surya mixes red and yellow paint so that red paint makes up 3/4 of the mixture. What percentage of the colour is made with red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75%', true],
                    ['25%', false],
                    ['60%', false],
                    ['80%', false],
                ],
                'solution' => "Step 1: Multiply the fraction by 100: (3/4) × 100 = 75.\nStep 2: Therefore, red paint makes up 75% of the mixture.\nAnswer: 75%",
            ],
            [
                'name' => '[Board S1] Q2. Nandini has 25 marbles, of which 15 are white. What percentage of her marbles are white?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60%', true],
                    ['40%', false],
                    ['15%', false],
                    ['25%', false],
                ],
                'solution' => "Step 1: Fraction of white marbles = 15/25 = 3/5.\nStep 2: Convert to percentage: (3/5) × 100 = 60%.\nAnswer: 60%",
            ],
            [
                'name' => '[Board S1] Q3. Express 24% as a fraction in its simplest form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6/25', true],
                    ['12/50', false],
                    ['24/100', false],
                    ['3/25', false],
                ],
                'solution' => "Step 1: 24% = 24/100.\nStep 2: Divide numerator and denominator by HCF 4: (24 ÷ 4) / (100 ÷ 4) = 6/25.\nAnswer: 6/25",
            ],
            [
                'name' => '[Board S1] Q4. What decimal value should a quantity be multiplied by to find 10% of it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.1', true],
                    ['0.01', false],
                    ['1.0', false],
                    ['0.5', false],
                ],
                'solution' => "Step 1: 10% = 10/100 = 1/10 = 0.1.\nAnswer: 0.1",
            ],
            [
                'name' => '[Board S1] Q5. Which of the following is equal to 28.9% as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.289', true],
                    ['2.89', false],
                    ['0.0289', false],
                    ['28.9', false],
                ],
                'solution' => "Step 1: Divide 28.9 by 100: 28.9 / 100 = 0.289.\nAnswer: 0.289",
            ],
            [
                'name' => '[Board S1] Q6. What is 140% of 40?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['56', true],
                    ['48', false],
                    ['52', false],
                    ['64', false],
                ],
                'solution' => "Step 1: 140% of 40 = (140/100) × 40 = 1.4 × 40 = 56.\nAnswer: 56",
            ],
            [
                'name' => '[Board S1] Q7. Fill in the blank: 40 is 80% of ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50', true],
                    ['32', false],
                    ['60', false],
                    ['45', false],
                ],
                'solution' => "Step 1: Let the number be x. Then 0.80 × x = 40.\nStep 2: x = 40 ÷ 0.8 = 50.\nAnswer: 50",
            ],
            [
                'name' => '[Board S1] Q8. Eesha scored 42 out of 50 in English and 70 out of 80 in Science. Which statement is correct?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['She scored better in Science (87.5% vs 84%)', true],
                    ['She scored better in English (84% vs 82.5%)', false],
                    ['Both scores are equal in percentage', false],
                    ['She scored 80% in English and 87.5% in Science', false],
                ],
                'solution' => "Step 1: English percentage = (42/50) × 100 = 84%.\nStep 2: Science percentage = (70/80) × 100 = 87.5%.\nStep 3: Since 87.5% > 84%, she scored better in Science.\nAnswer: She scored better in Science (87.5% vs 84%)",
            ],
            [
                'name' => '[Board S1] Q9. The price of 1 kg of tomatoes increased from ₹30 to ₹42. What is the percentage increase?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40%', true],
                    ['28.57%', false],
                    ['12%', false],
                    ['35%', false],
                ],
                'solution' => "Step 1: Increase = 42 − 30 = ₹12.\nStep 2: Percentage increase = (12/30) × 100 = 40%.\nAnswer: 40%",
            ],
            [
                'name' => '[Board S1] Q10. The population of elephants in a national park increased by 5% in the last decade. If the population last decade was p, the population now is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p × 1.05', true],
                    ['p × 0.05', false],
                    ['p × 1.5', false],
                    ['p + 1.05', false],
                ],
                'solution' => "Step 1: New population = p + 5% of p = p + 0.05p = 1.05p = p × 1.05.\nAnswer: p × 1.05",
            ],
            [
                'name' => '[Board S1] Q11. Which of the following expressions gives the final price of a mobile phone costing ₹8,250 after adding 18% GST?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8250 × 1.18', true],
                    ['8250 + 18', false],
                    ['8250 × 18', false],
                    ['1.8 × 8250', false],
                ],
                'solution' => "Step 1: Adding 18% GST gives 100% + 18% = 118% of 8250.\nStep 2: 118% = 1.18, so final price = 8250 × 1.18.\nAnswer: 8250 × 1.18",
            ],
            [
                'name' => '[Board S1] Q12. A clothing shop offers a 25% discount on a shirt whose original price is ₹300. How much will Anwar pay?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹225', true],
                    ['₹275', false],
                    ['₹250', false],
                    ['₹200', false],
                ],
                'solution' => "Step 1: Discount = 25% of 300 = 0.25 × 300 = ₹75.\nStep 2: Selling price = 300 − 75 = ₹225.\nAnswer: ₹225",
            ],
            [
                'name' => '[Board S1] Q13. The petrol price was ₹60 in 2015 and ₹100 in 2025. What is the percentage increase in price?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['66.66%', true],
                    ['40%', false],
                    ['60%', false],
                    ['50%', false],
                ],
                'solution' => "Step 1: Increase = 100 − 60 = ₹40.\nStep 2: Percentage increase = (40/60) × 100 = (2/3) × 100 ≈ 66.66%.\nAnswer: 66.66%",
            ],
            [
                'name' => '[Board S1] Q14. What does “the demand for cameras has fallen by 85%” mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The demand now is 15% of the demand a decade ago', true],
                    ['The demand now is 85% of the demand a decade ago', false],
                    ['The demand a decade ago was 15% of the demand now', false],
                    ['The demand now is 185% of the demand a decade ago', false],
                ],
                'solution' => "Step 1: If demand falls by 85% from 100%, remaining demand is 100% − 85% = 15%.\nStep 2: So demand now is 15% of what it was a decade ago.\nAnswer: The demand now is 15% of the demand a decade ago",
            ],
            [
                'name' => '[Board S1] Q15. If principal p is invested at annual interest rate r (in decimal) for t years WITHOUT compounding, the total amount at maturity is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p(1 + rt)', true],
                    ['p(1 + r)^t', false],
                    ['p × r × t', false],
                    ['p + r + t', false],
                ],
                'solution' => "Step 1: Without compounding, interest for t years is prt.\nStep 2: Total amount = p + prt = p(1 + rt).\nAnswer: p(1 + rt)",
            ],
            [
                'name' => '[Board S1] Q16. A TV bought for ₹21,000 depreciates by 5% after 1 year. What is its value after 1 year?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹19,950', true],
                    ['₹20,050', false],
                    ['₹19,000', false],
                    ['₹20,950', false],
                ],
                'solution' => "Step 1: Value after 1 year = 95% of 21,000 = 0.95 × 21,000 = ₹19,950.\nAnswer: ₹19,950",
            ],
            [
                'name' => '[Board S1] Q17. What is 5% of 40 compared to 40% of 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both are equal to 2', true],
                    ['5% of 40 is greater', false],
                    ['40% of 5 is greater', false],
                    ['Both are equal to 20', false],
                ],
                'solution' => "Step 1: 5% of 40 = (5/100) × 40 = 2.\nStep 2: 40% of 5 = (40/100) × 5 = 2.\nStep 3: In general, x% of y = y% of x.\nAnswer: Both are equal to 2",
            ],
            [
                'name' => '[Board S1] Q18. A shop offers “Buy 2 and get 1 free”. What is the effective percentage discount?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['33.33%', true],
                    ['50%', false],
                    ['25%', false],
                    ['40%', false],
                ],
                'solution' => "Step 1: You pay for 2 items and receive 2 + 1 = 3 items.\nStep 2: Discount = (1 free item / 3 total items) × 100 = 33.33%.\nAnswer: 33.33%",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): A bakery offering a 30% + 20% successive discount gives a smaller total discount than a bakery offering a flat 50% discount.\nReason (R): In a 30% + 20% discount, the 20% discount is applied to the already reduced price (70% of original), giving a final price of 56% instead of 50%.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: After 30% off, price = 0.70p. After 20% off on 0.70p, price = 0.80 × 0.70p = 0.56p (44% total discount).\nStep 2: Since 44% < 50%, both A and R are true, and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): When comparing Madhu’s biscuits (25% sugar) and Madhav’s biscuits (35% sugar), we cannot conclude who ate more sugar without knowing the total weight each ate.\nReason (R): Percentages represent proportions of a whole, so comparing percentages from different wholes requires multiplying by each whole.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 25% of 200 g = 50 g is more than 35% of 100 g = 35 g, so the whole matters. A is true.\nStep 2: Percentages depend on the base/whole quantity. R is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. In a school, 15 of the 80 students come to school by walking. What percentage of the students come by walking?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['18.75%', true],
                    ['15%', false],
                    ['20%', false],
                    ['16.25%', false],
                ],
                'solution' => "Step 1: Fraction = 15/80 = 3/16.\nStep 2: Percentage = (3/16) × 100 = 300/16 = 18.75%.\nAnswer: 18.75%",
            ],
            [
                'name' => '[Board S1] Q22. Complete using >, <, or =: (i) 5/10 ___ 50% and (ii) 30% ___ 1/3.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) = and (ii) <', true],
                    ['(i) = and (ii) >', false],
                    ['(i) < and (ii) <', false],
                    ['(i) > and (ii) =', false],
                ],
                'solution' => "Step 1: 5/10 = 1/2 = 50%, so (i) is '='.\nStep 2: 1/3 = 33.33% > 30%, so (ii) is '<'.\nAnswer: (i) = and (ii) <",
            ],
            [
                'name' => '[Board S1] Q23. Madhu ate 120 g of biscuits with 25% sugar and Madhav ate 95 g of biscuits with 35% sugar. Who consumed more sugar and by how much?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Madhav consumed 3.25 g more sugar (33.25 g vs 30 g)', true],
                    ['Madhu consumed 3.25 g more sugar (33.25 g vs 30 g)', false],
                    ['Madhav consumed 5 g more sugar (35 g vs 30 g)', false],
                    ['Both consumed 30 g of sugar', false],
                ],
                'solution' => "Step 1: Madhu’s sugar = 25% of 120 = 0.25 × 120 = 30 g.\nStep 2: Madhav’s sugar = 35% of 95 = 0.35 × 95 = 33.25 g.\nStep 3: Madhav ate 33.25 − 30 = 3.25 g more sugar.\nAnswer: Madhav consumed 3.25 g more sugar (33.25 g vs 30 g)",
            ],
            [
                'name' => '[Board S1] Q24. Shambhavi procures notebooks at ₹36 per book and sells them at a 20% profit margin. Find the selling price of one notebook.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹43.20', true],
                    ['₹42.00', false],
                    ['₹45.00', false],
                    ['₹40.80', false],
                ],
                'solution' => "Step 1: Profit = 20% of ₹36 = 0.20 × 36 = ₹7.20.\nStep 2: Selling price = 36 + 7.20 = ₹43.20.\nAnswer: ₹43.20",
            ],
            [
                'name' => '[Board S1] Q25. A number increased by 20% becomes 90. Find the original number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['75', true],
                    ['72', false],
                    ['80', false],
                    ['70', false],
                ],
                'solution' => "Step 1: Let the original number be x. Then 1.20x = 90.\nStep 2: x = 90 ÷ 1.2 = 75.\nAnswer: 75",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. A cyclist cycles from Delhi to Agra and completes 40% of the journey by covering 92 km. How many more kilometres does he have to travel to reach Agra?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['138 km', true],
                    ['230 km', false],
                    ['148 km', false],
                    ['120 km', false],
                ],
                'solution' => "Step 1: 40% of total distance d = 92 km => d = 92 × (100/40) = 230 km.\nStep 2: Remaining distance (60%) = 230 − 92 = 138 km.\nAnswer: 138 km",
            ],
            [
                'name' => '[Board S1] Q27. To prepare millet kanji, millet and water are mixed in the ratio 2 : 7. What percentage of the mixture is millet? If 500 mL of the mixture is made, how much millet is used?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['22.22%; 111.1 mL of millet', true],
                    ['28.57%; 142.85 mL of millet', false],
                    ['20%; 100 mL of millet', false],
                    ['25%; 125 mL of millet', false],
                ],
                'solution' => "Step 1: Total parts = 2 + 7 = 9. Fraction of millet = 2/9.\nStep 2: Percentage of millet = (2/9) × 100 ≈ 22.22%.\nStep 3: In 500 mL, millet = 500 × (2/9) ≈ 111.1 mL.\nAnswer: 22.22%; 111.1 mL of millet",
            ],
            [
                'name' => '[Board S1] Q28. Raghu purchased rice at ₹35 per kg. To clear old stock, he sells 10 kg of rice for ₹300. Find his loss and percentage loss.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Loss = ₹50; Loss % = 14.28% (approx.)', true],
                    ['Loss = ₹50; Loss % = 16.67%', false],
                    ['Loss = ₹35; Loss % = 10%', false],
                    ['Loss = ₹50; Loss % = 15%', false],
                ],
                'solution' => "Step 1: Cost price of 10 kg = 10 × 35 = ₹350.\nStep 2: Loss = 350 − 300 = ₹50.\nStep 3: Percentage loss = (50/350) × 100 = (1/7) × 100 ≈ 14.28%.\nAnswer: Loss = ₹50; Loss % = 14.28% (approx.)",
            ],
            [
                'name' => '[Board S1] Q29. A utensil store offers a 35% discount on a cooker with MRP ₹1,800. Find the selling price. If the cost price was ₹900, find the profit percentage after the sale.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['SP = ₹1,170; Profit = 30%', true],
                    ['SP = ₹1,170; Profit = 25%', false],
                    ['SP = ₹1,260; Profit = 40%', false],
                    ['SP = ₹1,080; Profit = 20%', false],
                ],
                'solution' => "Step 1: Discount = 35% of 1800 = 0.35 × 1800 = ₹630.\nStep 2: Selling price = 1800 − 630 = ₹1,170.\nStep 3: Profit = 1170 − 900 = ₹270; Profit % = (270/900) × 100 = 30%.\nAnswer: SP = ₹1,170; Profit = 30%",
            ],
            [
                'name' => '[Board S1] Q30. A shopkeeper sells pencils such that the selling price of 3 pencils equals the cost price of 5 pencils. Does he make a profit or a loss, and what is the percentage?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Profit of 66.67% (approx.)', true],
                    ['Loss of 40%', false],
                    ['Profit of 40%', false],
                    ['Profit of 60%', false],
                ],
                'solution' => "Step 1: Let CP of 1 pencil be ₹1. Then CP of 5 pencils = ₹5, and CP of 3 pencils = ₹3.\nStep 2: SP of 3 pencils = ₹5, so profit on 3 pencils = 5 − 3 = ₹2.\nStep 3: Profit % = (2/3) × 100 ≈ 66.67%.\nAnswer: Profit of 66.67% (approx.)",
            ],
            [
                'name' => '[Board S1] Q31. In a room of 100 people, 99% are left-handed. How many left-handed people must leave the room to bring the percentage of left-handed people down to 98%?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50 people', true],
                    ['1 person', false],
                    ['2 people', false],
                    ['25 people', false],
                ],
                'solution' => "Step 1: Initially there are 99 left-handed people and 1 right-handed person.\nStep 2: When x left-handed people leave, the 1 right-handed person remains and must be 2% of the room.\nStep 3: 2% of total = 1 => total remaining people = 100 / 2 = 50.\nStep 4: So left-handed people who left = 100 − 50 = 50.\nAnswer: 50 people",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. A depositor invests ₹20,000 in Bank of Yahapur at 10% p.a. for 2 years. Compare the final amount received (a) without compounding and (b) with annual compounding. Also find the difference and the percentage gain in each case.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Without compounding: ₹24,000 (20% gain); With compounding: ₹24,200 (21% gain); Difference ₹200', true],
                    ['Without compounding: ₹24,000 (20% gain); With compounding: ₹24,400 (22% gain); Difference ₹400', false],
                    ['Without compounding: ₹22,000 (10% gain); With compounding: ₹24,200 (21% gain); Difference ₹2,200', false],
                    ['Without compounding: ₹24,000 (20% gain); With compounding: ₹24,100 (20.5% gain); Difference ₹100', false],
                ],
                'solution' => "Step 1: Without compounding: Amount = 20,000 × (1 + 0.10 × 2) = 20,000 × 1.2 = ₹24,000 (20% gain).\nStep 2: With annual compounding: Amount = 20,000 × (1.10)^2 = 20,000 × 1.21 = ₹24,200 (21% gain).\nStep 3: Difference = 24,200 − 24,000 = ₹200.\nAnswer: Without compounding: ₹24,000 (20% gain); With compounding: ₹24,200 (21% gain); Difference ₹200",
            ],
            [
                'name' => '[Board S1] Q33. Surbhi bought cookware from a wholesaler and kept a 50% profit margin. To clear remaining stock, she offered a 50% discount on the marked selling price. (a) Did she make a profit or loss, and what percentage? (b) If she sold goods for ₹12,000 after discount, what was her actual loss in rupees? (c) What percentage discount should she have offered to have no profit and no loss?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 25% loss; (b) ₹4,000 loss; (c) 33.33% discount', true],
                    ['(a) No profit no loss; (b) ₹0 loss; (c) 50% discount', false],
                    ['(a) 25% loss; (b) ₹3,000 loss; (c) 33.33% discount', false],
                    ['(a) 20% loss; (b) ₹4,000 loss; (c) 30% discount', false],
                ],
                'solution' => "Step 1: Let cost price be x. With 50% margin, marked price = 1.5x.\nStep 2: After 50% discount, SP = 0.5 × 1.5x = 0.75x -> a 25% loss.\nStep 3: Given 0.75x = 12,000 => x = 16,000, so loss = 16,000 − 12,000 = ₹4,000.\nStep 4: For no profit no loss, discount on 1.5x must reduce it to x: discount = 0.5x / 1.5x = 1/3 ≈ 33.33%.\nAnswer: (a) 25% loss; (b) ₹4,000 loss; (c) 33.33% discount",
            ],
            [
                'name' => '[Board S1] Q34. A milkman sold two buffaloes for ₹80,000 each. On one he made a profit of 5% and on the other a loss of 10%. Find the cost price of each buffalo (to the nearest rupee) and his overall profit or loss.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['CP1 ≈ ₹76,190, CP2 ≈ ₹88,889; Overall loss ≈ ₹5,079', true],
                    ['CP1 ≈ ₹76,000, CP2 ≈ ₹88,000; Overall loss ≈ ₹4,000', false],
                    ['CP1 ≈ ₹76,190, CP2 ≈ ₹88,889; Overall profit ≈ ₹5,079', false],
                    ['CP1 = ₹76,000, CP2 = ₹88,889; Overall loss = ₹4,889', false],
                ],
                'solution' => "Step 1: For the first buffalo (5% profit): 1.05 × CP1 = 80,000 => CP1 = 80,000 / 1.05 ≈ ₹76,190.48.\nStep 2: For the second buffalo (10% loss): 0.90 × CP2 = 80,000 => CP2 = 80,000 / 0.90 ≈ ₹88,888.89.\nStep 3: Total CP ≈ 76,190.48 + 88,888.89 = ₹1,65,079.37.\nStep 4: Total SP = 80,000 + 80,000 = ₹1,60,000.\nStep 5: Overall loss ≈ 1,65,079 − 1,60,000 = ₹5,079.\nAnswer: CP1 ≈ ₹76,190, CP2 ≈ ₹88,889; Overall loss ≈ ₹5,079",
            ],
            [
                'name' => '[Board S1] Q35. Three shops sell the same item at ₹100 each with different offers: Shop A (“Buy 1, get 1 free”), Shop B (“Buy 2, get 1 free”), and Shop C (“Buy 3, get 1 free”). (a) Find the effective price per item and percentage discount at each shop. (b) If you need 4 items, which shop is cheapest and why?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['A: ₹50 (50% off), B: ₹66.67 (33.33% off), C: ₹75 (25% off); Shop A is cheapest for 4 items (₹200)', true],
                    ['A: ₹50 (50% off), B: ₹66.67 (33.33% off), C: ₹75 (25% off); Shop C is cheapest for 4 items (₹300)', false],
                    ['A: ₹50 (50% off), B: ₹75 (25% off), C: ₹66.67 (33.33% off); Shop A is cheapest', false],
                    ['A: ₹60 (40% off), B: ₹66.67 (33.33% off), C: ₹75 (25% off); Shop A is cheapest', false],
                ],
                'solution' => "Step 1: Shop A: Pay ₹100 for 2 items => ₹50/item; Discount = (1/2) × 100 = 50%.\nStep 2: Shop B: Pay ₹200 for 3 items => ₹66.67/item; Discount = (1/3) × 100 = 33.33%.\nStep 3: Shop C: Pay ₹300 for 4 items => ₹75/item; Discount = (1/4) × 100 = 25%.\nStep 4: For 4 items: Shop A costs 2 × 100 = ₹200 (using the deal twice), whereas Shop C costs ₹300 (and Shop B costs ₹300 for 3+1).\nStep 5: Therefore, Shop A is cheapest.\nAnswer: A: ₹50 (50% off), B: ₹66.67 (33.33% off), C: ₹75 (25% off); Shop A is cheapest for 4 items (₹200)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study (Know Your Contents — Badam Drink Mix):\nTwo badam drink mixes have these nutritional labels:\n- DEF (Total 150 g): Sugar 99 g, Milk solids 30 g, Badam powder 12 g, Food chemicals 9 g.\n- Zacni (Total 400 g): Sugar 272 g, Milk solids 64 g, Badam powder 40 g, Food chemicals 24 g.\n(a) Find the percentage of badam powder and food chemicals in both DEF and Zacni.\n(b) Which product has a larger share of badam, and which uses a smaller proportion of food chemicals?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['DEF: 8% badam, 6% chemicals; Zacni: 10% badam, 6% chemicals; Zacni has more badam, both have equal 6% chemicals', true],
                    ['DEF: 12% badam, 9% chemicals; Zacni: 10% badam, 6% chemicals; DEF has more badam', false],
                    ['DEF: 8% badam, 6% chemicals; Zacni: 10% badam, 8% chemicals; Zacni has smaller chemicals', false],
                    ['DEF: 10% badam, 6% chemicals; Zacni: 8% badam, 6% chemicals; DEF has more badam', false],
                ],
                'solution' => "Step 1: DEF badam = (12/150) × 100 = 8%; DEF chemicals = (9/150) × 100 = 6%.\nStep 2: Zacni badam = (40/400) × 100 = 10%; Zacni chemicals = (24/400) × 100 = 6%.\nStep 3: Zacni has a larger share of badam (10% > 8%), and both use the same 6% proportion of food chemicals.\nAnswer: DEF: 8% badam, 6% chemicals; Zacni: 10% badam, 6% chemicals; Zacni has more badam, both have equal 6% chemicals",
            ],
            [
                'name' => "[Board S1] Q37. Case Study (School Excursion):\nA school is organising an excursion for 160 students. 40% of the students are from Grade 8, and the rest are from Grade 9. Among the Grade 8 students, 60% are girls.\n(a) What percentage of all students going on the excursion are Grade 8 girls?\n(b) How many Grade 8 girls are going on the excursion?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['24%; 36 girls', false],
                    ['24%; 38.4 (approx. 38 girls)', true],
                    ['16%; 26 girls', false],
                    ['40%; 64 girls', false],
                ],
                'solution' => "Step 1: Percentage of Grade 8 girls among all students = 60% of 40% = 0.60 × 0.40 = 0.24 = 24%.\nStep 2: Number of Grade 8 girls = 24% of 160 = 0.24 × 160 = 38.4 (or about 38 girls).\nAnswer: 24%; 38.4 (approx. 38 girls)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study (Kishanlal’s Sales Target & Net Profit):\nKishanlal’s garment shop has a daily sales target of ₹5,000. On Day 4 his sales were ₹6,000, and on Day 5 his sales were ₹7,800. In a month, his total sales were ₹80,000, cost of goods bought was ₹48,000, and other expenses were ₹8,000.\n(a) What percentage of his daily target did he achieve on Day 4 and Day 5?\n(b) Find his monthly gross profit and net profit.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Day 4: 120%, Day 5: 156%; Gross profit ₹32,000, Net profit ₹24,000', true],
                    ['Day 4: 120%, Day 5: 156%; Gross profit ₹24,000, Net profit ₹32,000', false],
                    ['Day 4: 120%, Day 5: 150%; Gross profit ₹32,000, Net profit ₹24,000', false],
                    ['Day 4: 110%, Day 5: 156%; Gross profit ₹32,000, Net profit ₹20,000', false],
                ],
                'solution' => "Step 1: Day 4 target % = (6000/5000) × 100 = 120%.\nStep 2: Day 5 target % = (7800/5000) × 100 = 156%.\nStep 3: Gross profit = 80,000 − 48,000 = ₹32,000.\nStep 4: Net profit = 32,000 − 8,000 = ₹24,000.\nAnswer: Day 4: 120%, Day 5: 156%; Gross profit ₹32,000, Net profit ₹24,000",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions in Disguise, Board Set-1',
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
