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

class Class9MathsChapter10DataBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 10: How Quantities Combine: Understanding Data.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 10: How Quantities Combine: Understanding Data',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] Collection 1 has n values with average a, and Collection 2 has m values with average b. What is the combined average (p.9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total sum = an + bm and total count = n + m, so combined average = (an + bm)/(n + m).',
                'options' => [
                    ['(an + bm) / (n + m)', true],
                    ['(a + b) / 2', false],
                    ['(a + b) / (n + m)', false],
                    ['(am + bn) / (n + m)', false],
                ],
            ],
            [
                'name' => '[Board S1] When does the simple average of group averages (a + b + c)/3 give the exact combined average of three collections?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When all three collections have the same size (p = q = r), the weights cancel out and (a + b + c)/3 is exact (Example 2).',
                'options' => [
                    ['When all three collections have equal sizes', true],
                    ['When all three averages are equal to 0', false],
                    ['Always, regardless of group sizes', false],
                    ['Only when the averages are integers', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian mathematician wrote the formula for the weighted mean in Brāhmasphuṭasiddhānta (c. 628 CE) to define the mean depth of an irregularly-shaped pit (p.12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Brahmagupta recorded the weighted mean formula in Brāhmasphuṭasiddhānta (c. 628 CE).',
                'options' => [
                    ['Brahmagupta', true],
                    ['Āryabhaṭa', false],
                    ['Baudhāyana', false],
                    ['Virahānka', false],
                ],
            ],
            [
                'name' => '[Board S1] Which Indian mathematician (c. 750 CE) used the weighted arithmetic mean to estimate the purity of gold-alloys in varṇa (p.13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Śrīdharācārya (Pāṭīgaṇita, c. 750 CE) used weighted mean for gold-alloy purity.',
                'options' => [
                    ['Śrīdharācārya', true],
                    ['Bhāskarāchārya', false],
                    ['Hemachandra', false],
                    ['Mahāvīra', false],
                ],
            ],
            [
                'name' => '[Board S1] Two equal glasses of lemonade have 10% and 20% jaggery respectively (Example 3). What is the concentration of jaggery when they are mixed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because quantities are equal, the mixture concentration is midway: (10% + 20%)/2 = 15%.',
                'options' => [
                    ['15%', true],
                    ['30%', false],
                    ['12.5%', false],
                    ['10%', false],
                ],
            ],
            [
                'name' => '[Board S1] If a bowl of 500 mL lemonade (10% jaggery) is mixed with 200 mL lemonade (20% jaggery) (Example 4), the final concentration is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because 500 mL > 200 mL, the mixture is closer to 10%: (50 + 40)/700 ≈ 12.86% (less than 15%).',
                'options' => [
                    ['Less than 15% (closer to 10%)', true],
                    ['Exactly 15%', false],
                    ['More than 15% (closer to 20%)', false],
                    ['30%', false],
                ],
            ],
            [
                'name' => '[Board S1] In the general weighted mean formula x = (w₁x₁ + w₂x₂ + … + wₙxₙ)/(w₁ + w₂ + … + wₙ), what happens if every weight wᵢ is doubled (End-of-Chapter Ex Q6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A factor of 2 multiplies both numerator and denominator and cancels out, so the weighted mean remains unchanged.',
                'options' => [
                    ['Remains unchanged', true],
                    ['Doubles', false],
                    ['Becomes half', false],
                    ['Increases by 2', false],
                ],
            ],
            [
                'name' => '[Board S1] In the Mean Hotel rating (p.15), food is rated 5★ (weight 4), service 3★ (weight 3), and ambience 4★ (weight 2). What is the weighted rating?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5×4 + 3×3 + 4×2)/(4 + 3 + 2) = (20 + 9 + 8)/9 = 37/9 ≈ 4.11.',
                'options' => [
                    ['4.11', true],
                    ['4.00', false],
                    ['3.89', false],
                    ['4.33', false],
                ],
            ],
            [
                'name' => '[Board S1] A 600 mL solution with 5% salt is mixed with a 300 mL solution with 8% sugar (Ex Set 10.3 Q3). What are the salt and sugar concentrations in the mixture?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total volume = 900 mL. Salt = 30 mL ⇒ 30/900 = 3.33%. Sugar = 24 mL ⇒ 24/900 = 2.67%.',
                'options' => [
                    ['Salt: 3.33%, Sugar: 2.67%', true],
                    ['Salt: 5%, Sugar: 8%', false],
                    ['Salt: 6%, Sugar: 6%', false],
                    ['Salt: 13%, Sugar: 3%', false],
                ],
            ],
            [
                'name' => '[Board S1] In Table 10.2 (weekly expenditure of Families A, B, C), which family spent the least on housing?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Housing: A = ₹1940, B = ₹1750, C = ₹950. Family C spent the least.',
                'options' => [
                    ['Family C (₹950)', true],
                    ['Family A (₹1940)', false],
                    ['Family B (₹1750)', false],
                    ['All three spent equally', false],
                ],
            ],
            [
                'name' => '[Board S1] What type of chart is most useful when we want to compare the TOTALS of each cluster while also keeping track of the components (p.20)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Stacked bar or stacked column charts show both totals and individual components.',
                'options' => [
                    ['Stacked bar/column chart', true],
                    ['100% stacked bar chart', false],
                    ['Pie chart', false],
                    ['Line plot', false],
                ],
            ],
            [
                'name' => '[Board S1] What does a 100% stacked bar chart compare (Chapter Summary, p.36)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100% stacked bar charts, like pie charts, compare proportions/percentages rather than absolute values.',
                'options' => [
                    ['Proportions (not absolute values)', true],
                    ['Only absolute totals', false],
                    ['Differences in cluster sizes', false],
                    ['Exact raw frequencies', false],
                ],
            ],
            [
                'name' => '[Board S1] Given a regular stacked bar chart, can we construct its corresponding 100% stacked bar chart, and vice versa?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: Given a stacked bar chart, a corresponding 100% stacked bar chart can be made, but not vice versa.',
                'options' => [
                    ['Yes from stacked to 100% stacked, but NOT vice versa', true],
                    ['Yes in both directions', false],
                    ['No in either direction', false],
                    ['Only from 100% stacked to stacked', false],
                ],
            ],
            [
                'name' => '[Board S1] In Example 7 (electricity consumption in 2005), Lighting = 360, Cooling = 300, Kitchen = 120, Other = 220 kWh. What is the percentage share of Lighting?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total = 1000 kWh. Lighting share = (360/1000) × 100 = 36%.',
                'options' => [
                    ['36%', true],
                    ['30%', false],
                    ['22%', false],
                    ['12%', false],
                ],
            ],
            [
                'name' => '[Board S1] In the 2025 electricity consumption data (Example 7), Lighting = 220, Cooling = 800, Kitchen = 460, Other = 520 kWh. What is the total consumption?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '220 + 800 + 460 + 520 = 2000 kWh.',
                'options' => [
                    ['2000 kWh', true],
                    ['1500 kWh', false],
                    ['1000 kWh', false],
                    ['1800 kWh', false],
                ],
            ],
            [
                'name' => '[Board S1] In Example 9 (Fig. 10.5, The Average Indian’s day), if all stacked bars represent the same total of 24 hours, then the chart is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because each bar represents both exact hours and the same total of 24 hours (100%), it is both a stacked bar chart and a 100% stacked bar chart (p.28).',
                'options' => [
                    ['Both a stacked bar chart and a 100% stacked bar chart', true],
                    ['Only a cluster-column chart', false],
                    ['Neither a stacked nor a 100% stacked bar chart', false],
                    ['A pie chart only', false],
                ],
            ],
            [
                'name' => '[Board S1] In the langurs dataset (Ex Set 10.3 Q7), males average 16.5 kg, females average 13.8 kg, and all 60 langurs average 14.925 kg. Without computing exact counts, which statement is true?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Midpoint = (16.5 + 13.8)/2 = 15.15 kg. Since 14.925 < 15.15, the overall average is closer to the female average, so there are more female langurs.',
                'options' => [
                    ['There are more female langurs than male langurs.', true],
                    ['There are more male langurs than female langurs.', false],
                    ['There are equal numbers of males and females (30 each).', false],
                    ['It is impossible to tell without knowing the weights.', false],
                ],
            ],
            [
                'name' => '[Board S1] In a T20 match, a team scored 6 runs in the 1st over and 12 runs in the 2nd over (End-of-Chapter Ex Q1i). What is the run rate after 2 overs?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6 + 12)/2 = 9 runs per over.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): In Example 1 (badminton academy), averaging 165.5 cm and 149.33 cm directly gives the wrong overall mean. Reason (R): There are 8 seniors and only 3 juniors, so the two groups have unequal sizes.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): From a 100% stacked bar chart alone, we can determine which group has the larger absolute total. Reason (R): Every bar in a 100% stacked bar chart has the same fixed length representing 100%.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (a 100% stacked bar hides absolute totals). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] The average score in Section A (30 students) is 72 and in Section B (25 students) is 76. Find the combined average (Ex Set 10.1 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(72×30 + 76×25)/(30 + 25) = (2160 + 1900)/55 = 4060/55 ≈ 73.82.',
                'options' => [
                    ['73.82 (approx.)', true],
                    ['74.00', false],
                    ['73.50', false],
                    ['75.00', false],
                ],
            ],
            [
                'name' => '[Board S1] Three equal quantities of fertilisers contain 1/10, 9/50, and 3/60 nitrogen respectively. Find the fraction of nitrogen in the mixture (Ex Set 10.1 Q2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Equal quantities: (1/10 + 9/50 + 3/60)/3 = (0.10 + 0.18 + 0.05)/3 = 0.33/3 = 0.11 = 11/100.',
                'options' => [
                    ['11/100 (or 0.11)', true],
                    ['33/100 (or 0.33)', false],
                    ['13/100 (or 0.13)', false],
                    ['1/10 (or 0.10)', false],
                ],
            ],
            [
                'name' => '[Board S1] A white stork’s average daily distance over 20 days is 44.5 km. On the 21st day it flew 55 km. Find the average daily distance over all 21 days (Ex Set 10.3 Q2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(20×44.5 + 55)/21 = (890 + 55)/21 = 945/21 = 45 km/day.',
                'options' => [
                    ['45 km/day', true],
                    ['49.75 km/day', false],
                    ['46 km/day', false],
                    ['44.75 km/day', false],
                ],
            ],
            [
                'name' => '[Board S1] In a T20 match, after 19 overs a team’s run rate was 6. In the 20th over they scored 12 runs. What is the final run rate after 20 overs (End-of-Chapter Ex Q1ii)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(19×6 + 12)/20 = (114 + 12)/20 = 126/20 = 6.3 runs/over.',
                'options' => [
                    ['6.3', true],
                    ['9.0', false],
                    ['6.6', false],
                    ['6.0', false],
                ],
            ],
            [
                'name' => '[Board S1] Suvarna bought 1 g gold at ₹15k. If she buys another 1 g gold at ₹30k, what is her new average price per gram (End-of-Chapter Ex Q5i)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1×15k + 1×30k)/(1 + 1) = 45k/2 = ₹22.5k per gram.',
                'options' => [
                    ['₹22.5k per gram', true],
                    ['₹20k per gram', false],
                    ['₹25k per gram', false],
                    ['₹15k per gram', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A goldsmith melts 9 units of 12 varṇa, 5 units of 10 varṇa, and 17 units of 11 varṇa gold (Ex Set 10.1 Q3). Find the purity of the combined gold in varṇa.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(9×12 + 5×10 + 17×11)/(9 + 5 + 17) = (108 + 50 + 187)/31 = 345/31 ≈ 11.13 varṇa.',
                'options' => [
                    ['345/31 ≈ 11.13 varṇa', true],
                    ['11.00 varṇa', false],
                    ['11.50 varṇa', false],
                    ['10.85 varṇa', false],
                ],
            ],
            [
                'name' => '[Board S1] Rehmat scores 60% in internal tests, 64% in the project, and 73% in the final exam. If weights are in the ratio 3 : 2 : 5 (Example 6), find Rehmat’s annual percentage.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(60×3 + 64×2 + 73×5)/(3 + 2 + 5) = (180 + 128 + 365)/10 = 673/10 = 67.3%.',
                'options' => [
                    ['67.3%', true],
                    ['65.67%', false],
                    ['68.5%', false],
                    ['66.0%', false],
                ],
            ],
            [
                'name' => '[Board S1] A stationery shop owner made ₹8000 selling books (30% profit) and ₹1000 selling book covers (50% profit). Find the overall profit percentage on total sales (Ex Set 10.3 Q1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total profit = 0.30×8000 + 0.50×1000 = 2400 + 500 = ₹2900. Total sales = ₹9000. Profit % = (2900/9000)×100 ≈ 32.22%.',
                'options' => [
                    ['32.22% (approx.)', true],
                    ['40.00%', false],
                    ['30.00%', false],
                    ['35.56%', false],
                ],
            ],
            [
                'name' => '[Board S1] A pool 30 hastas long is divided into 5 sections of lengths 4, 5, 6, 7, and 8 hastas with depths 9, 7, 7, 3, and 2 hastas respectively (Pṛthūdakasvāmī, Ex Q4). Find the mean depth.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(4×9 + 5×7 + 6×7 + 7×3 + 8×2)/30 = (36 + 35 + 42 + 21 + 16)/30 = 150/30 = 5 hastas.',
                'options' => [
                    ['5 hastas', true],
                    ['5.6 hastas', false],
                    ['4.8 hastas', false],
                    ['6 hastas', false],
                ],
            ],
            [
                'name' => '[Board S1] At a panipuri stall, 10 L of pani has 8% spice. How much plain water must be added to reduce the spice concentration to (3/4)th of its original level (Ex Set 10.3 Q4)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Target concentration = (3/4)×8% = 6%. Amount of spice = 0.08×10 = 0.8 L. 0.8/(10 + w) = 0.06 ⇒ 10 + w = 40/3 ⇒ w = 10/3 ≈ 3.33 L.',
                'options' => [
                    ['10/3 L (≈ 3.33 L)', true],
                    ['2.5 L', false],
                    ['4.0 L', false],
                    ['5.0 L', false],
                ],
            ],
            [
                'name' => '[Board S1] Calculate the spice mix concentration when a 100 mL kashayam (5%), 200 mL (10%), and 300 mL (15%) are mixed (Ex Set 10.1 Q5i).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Spice = 100×0.05 + 200×0.10 + 300×0.15 = 5 + 20 + 45 = 70 mL. Total = 600 mL. Concentration = 70/600 ≈ 11.67%.',
                'options' => [
                    ['11.67% (7/60)', true],
                    ['10.00%', false],
                    ['8.33% (1/12)', false],
                    ['12.50%', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Brass Batch A weighs 200 kg (70% copper), Batch B weighs 120 kg (50% copper), and Batch C is 45% copper (Example 5). When all three are combined, the alloy is 55% copper. Find the weight of Batch C.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '0.55 = (200×0.7 + 120×0.5 + 0.45y)/(200 + 120 + y) ⇒ 0.55(320 + y) = 200 + 0.45y ⇒ 176 + 0.55y = 200 + 0.45y ⇒ 0.10y = 24 ⇒ y = 240 kg.',
                'options' => [
                    ['240 kg', true],
                    ['200 kg', false],
                    ['180 kg', false],
                    ['260 kg', false],
                ],
            ],
            [
                'name' => '[Board S1] A physical fitness score combines strength, flexibility, and agility in the ratio 4 : 5 : 6 (Ex Set 10.3 Q5). Rashi scores (60, 65, 70) and Keerthi scores (55, 65, 75). Find their final scores.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rashi: (60×4 + 65×5 + 70×6)/15 = 985/15 ≈ 65.67. Keerthi: (55×4 + 65×5 + 75×6)/15 = 995/15 ≈ 66.33. Keerthi scores higher because agility has the largest weight (6).',
                'options' => [
                    ['Rashi: 65.67; Keerthi: 66.33 (Keerthi higher)', true],
                    ['Rashi: 66.33; Keerthi: 65.67 (Rashi higher)', false],
                    ['Both score 65.00', false],
                    ['Rashi: 65.00; Keerthi: 67.00', false],
                ],
            ],
            [
                'name' => '[Board S1] Shreyas holds 25 shares at avg ₹150 and buys 10 more at ₹30. Vaishnavi holds 5 shares at avg ₹150 and buys x shares at ₹30 so her new avg is ₹70 (End-of-Chapter Ex Q3). Find Shreyas’s new avg and x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Shreyas: (25×150 + 10×30)/35 = 4050/35 ≈ ₹115.71. Vaishnavi: (5×150 + 30x)/(5 + x) = 70 ⇒ 750 + 30x = 350 + 70x ⇒ 40x = 400 ⇒ x = 10 shares.',
                'options' => [
                    ['Shreyas: ₹115.71; Vaishnavi bought 10 shares', true],
                    ['Shreyas: ₹90.00; Vaishnavi bought 10 shares', false],
                    ['Shreyas: ₹115.71; Vaishnavi bought 8 shares', false],
                    ['Shreyas: ₹120.00; Vaishnavi bought 12 shares', false],
                ],
            ],
            [
                'name' => '[Board S1] In the langurs dataset (Ex Set 10.3 Q7: males avg 16.5 kg, females avg 13.8 kg, all 60 avg 14.925 kg), find the number of male and female langurs.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let x = males, y = 60 − x = females. 16.5x + 13.8(60 − x) = 60×14.925 = 895.5 ⇒ 2.7x + 828 = 895.5 ⇒ 2.7x = 67.5 ⇒ x = 25 males, y = 35 females.',
                'options' => [
                    ['25 males and 35 females', true],
                    ['35 males and 25 females', false],
                    ['30 males and 30 females', false],
                    ['20 males and 40 females', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Family Weekly Expenditure, Table 10.2): Family A spends (1940, 1700, 1280, 1200, 1770, 535), Family B spends (1750, 1546, 1500, 1280, 1210, 0), and Family C spends (950, 1700, 1540, 1400, 1300, 150). Which family spent the least overall and what was its total?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Totals: A = ₹8425, B = ₹7286, C = ₹7040. Family C spent the least overall (₹7040).',
                'options' => [
                    ['Family C (₹7040)', true],
                    ['Family B (₹7286)', false],
                    ['Family A (₹8425)', false],
                    ['Family C (₹6890)', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Flower Blooms 100% Stacked Bar, Example 8): Fatima’s garden has 50% summer, 30% monsoon, 20% winter blooms. Naveen’s garden has 40% summer, 35% monsoon, 25% winter blooms. Which statement MUST be true from this chart alone?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Comparing within Fatima’s own bar is valid: 50% > 30%, so she had more blooms in summer than in monsoon. Cross-garden absolute comparisons cannot be inferred.',
                'options' => [
                    ['In Fatima’s garden, there were more blooms in summer than in monsoon.', true],
                    ['In summer, Fatima’s garden had more blooms than Naveen’s garden.', false],
                    ['In winter, Fatima’s garden had fewer blooms than Naveen’s garden.', false],
                    ['Both gardens had the exact same total number of flowers.', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Dead Sea Water, Ex Set 10.3 Q8i): Dorjee mixes 1 L of Dead Sea water (34% salinity) with 2 L of purified drinking water (0.001% salinity). What is the approximate salinity of the mixture?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Salinity = (1×34 + 2×0.001)/(1 + 2) = 34.002/3 ≈ 11.334%.',
                'options' => [
                    ['≈ 11.33%', true],
                    ['≈ 17.00%', false],
                    ['≈ 3.50%', false],
                    ['≈ 0.01%', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'How Quantities Combine: Understanding Data, Board Set-1', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
