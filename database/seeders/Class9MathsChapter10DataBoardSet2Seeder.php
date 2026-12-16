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

class Class9MathsChapter10DataBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 10: How Quantities Combine: Understanding Data.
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
                'name' => '[Board S2] In Example 1 (badminton academy), 8 seniors have avg height 165.5 cm and 3 juniors have avg height 149.33 cm. What is the correct combined average height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(165.5×8 + 149.33×3)/11 = 1772/11 ≈ 161.09 cm.',
                'options' => [
                    ['161.09 cm', true],
                    ['157.415 cm', false],
                    ['160.00 cm', false],
                    ['162.50 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] For 3 collections with averages a, b, c and sizes p, q, r, the combined average is (p.10):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(ap + bq + cr) / (p + q + r).',
                'options' => [
                    ['(ap + bq + cr) / (p + q + r)', true],
                    ['(a + b + c) / 3', false],
                    ['(a + b + c) / (p + q + r)', false],
                    ['(ap + bq + cr) / 3', false],
                ],
            ],
            [
                'name' => '[Board S2] In ancient India’s varṇa measure of gold purity (Ex Set 10.1 Q3), pure gold is 16 varṇa, which equals how many karats today?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 varṇa = 24 karat.',
                'options' => [
                    ['24 karat', true],
                    ['18 karat', false],
                    ['22 karat', false],
                    ['16 karat', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 2 (Jaspreet’s cycling), she cycled 5 weekdays in each of 3 weeks with weekly averages 12.8, 15.8, and 18 minutes. What is her overall weekday average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(12.8 + 15.8 + 18)/3 = 46.6/3 ≈ 15.53 minutes (same as Method 2 because each week has 5 days).',
                'options' => [
                    ['15.53 min', true],
                    ['14.80 min', false],
                    ['16.00 min', false],
                    ['15.00 min', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is the correct weight expression for the average daily rainfall in May (31 days, 3.5 mm), June (30 days, 10 mm), and July (31 days, 8.7 mm) (Ex Set 10.1 Q4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Weights are the number of days in each month: 31, 30, and 31.',
                'options' => [
                    ['(3.5×31 + 10×30 + 8.7×31) / (31 + 30 + 31)', true],
                    ['(3.5 + 10 + 8.7) / 3', false],
                    ['(3.5×30 + 10×31 + 8.7×30) / 91', false],
                    ['(3.5 + 10 + 8.7) / 92', false],
                ],
            ],
            [
                'name' => '[Board S2] In Table 10.2, which family spent the MOST on healthcare?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Healthcare: A = ₹1770, B = ₹1210, C = ₹1300. Family A spent the most.',
                'options' => [
                    ['Family A (₹1770)', true],
                    ['Family B (₹1210)', false],
                    ['Family C (₹1300)', false],
                    ['All spent equally', false],
                ],
            ],
            [
                'name' => '[Board S2] In Table 10.2, which category did Family B spend the MOST on?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Family B: Housing ₹1750, Food ₹1546, Education ₹1500, Transport ₹1280, Healthcare ₹1210, Recreation ₹0.',
                'options' => [
                    ['Housing (₹1750)', true],
                    ['Food (₹1546)', false],
                    ['Education (₹1500)', false],
                    ['Healthcare (₹1210)', false],
                ],
            ],
            [
                'name' => '[Board S2] Which family in Table 10.2 had the smallest percentage share of its total expenditure towards healthcare (Fig. 10.3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Fig. 10.3: Family A = 21.0%, Family B = 16.6%, Family C = 18.5%. Family B has the smallest share.',
                'options' => [
                    ['Family B (16.6%)', true],
                    ['Family A (21.0%)', false],
                    ['Family C (18.5%)', false],
                    ['All have the same share', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the main limitation when reading middle segments of a stacked bar chart (p.20)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only the first segment starts at 0; other segments do not share a common baseline, making exact comparison harder.',
                'options' => [
                    ['They do not start from 0 (no common baseline).', true],
                    ['They cannot show totals.', false],
                    ['They cannot use colours.', false],
                    ['They only work for negative numbers.', false],
                ],
            ],
            [
                'name' => '[Board S2] In the IUCN Red List stacked column chart (Ex Set 10.4 Q1), what does the label 14,234 at the top of the 2019 column represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The total number of endangered/listed animal species across all classes in 2019.',
                'options' => [
                    ['Total number of animal species on the IUCN Red List in 2019', true],
                    ['Number of mammal species only in 2019', false],
                    ['Increase in species since 2007', false],
                    ['Average species per class', false],
                ],
            ],
            [
                'name' => '[Board S2] In a cricket bowler’s record (Ex Set 10.4 Q2): Home = 62 Test, 100 ODI, 32 T20. What are the total wickets taken at Home?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '62 + 100 + 32 = 194 wickets.',
                'options' => [
                    ['194', true],
                    ['292', false],
                    ['234', false],
                    ['149', false],
                ],
            ],
            [
                'name' => '[Board S2] In the same bowler’s record (Overseas = 172 Test, 49 ODI, 71 T20), what are the total wickets taken Overseas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '172 + 49 + 71 = 292 wickets.',
                'options' => [
                    ['292', true],
                    ['194', false],
                    ['486', false],
                    ['249', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 7 (electricity 2025), Cooling = 800 kWh out of a total 2000 kWh. What is Cooling’s percentage share?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(800/2000) × 100 = 40%.',
                'options' => [
                    ['40%', true],
                    ['30%', false],
                    ['26%', false],
                    ['23%', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 9 (Fig. 10.5, The Average Indian’s day), which activity takes the largest share of the day?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sleep takes 34% (largest), followed by Leisure/Social/Travel at 27%.',
                'options' => [
                    ['Sleep (34%)', true],
                    ['Leisure, Social & Travel (27%)', false],
                    ['Personal Care (13%)', false],
                    ['Unpaid Work & Care (11%)', false],
                ],
            ],
            [
                'name' => '[Board S2] In Table 10.3 (smartwatch data), Pavani (Patient) spends 20 hrs lying down, 3 hrs sitting, and 1 hr standing/moving. What fraction of her day is spent lying down?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20/24 = 5/6 (≈ 83.3%).',
                'options' => [
                    ['5/6 (≈ 83.3%)', true],
                    ['3/4 (75%)', false],
                    ['1/2 (50%)', false],
                    ['1/8 (12.5%)', false],
                ],
            ],
            [
                'name' => '[Board S2] Suvarna bought 1 g gold at ₹15k. If she buys 0.5 g more at ₹15k (End-of-Chapter Ex Q5vi), her new average price per gram is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding gold at the exact same price as the current average leaves the average unchanged at ₹15k.',
                'options' => [
                    ['₹15k (unchanged)', true],
                    ['₹22.5k', false],
                    ['₹10k', false],
                    ['₹12.5k', false],
                ],
            ],
            [
                'name' => '[Board S2] If the weights in a weighted average are all equal (w₁ = w₂ = … = wₙ = w), the weighted average simplifies to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The common factor w cancels, leaving the ordinary arithmetic mean (x₁ + … + xₙ)/n.',
                'options' => [
                    ['The ordinary (simple) arithmetic mean', true],
                    ['Zero', false],
                    ['The sum of all values', false],
                    ['The median', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following expressions correctly represents the langurs scenario in Ex Set 10.3 Q7(i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Option (a): (16.5x + 13.8y)/(x + y) = 14.925.',
                'options' => [
                    ['(16.5x + 13.8y) / (x + y) = 14.925', true],
                    ['(16.5x + 13.8y) / 2 = 14.925', false],
                    ['(16.5x + 13.8y) / (16.5 + 13.8) = 14.925', false],
                    ['(16.5 + 13.8) / (x + y) = 14.925', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): A mixture of 10% and 30% salt solutions can never have a concentration of 5% salt. Reason (R): The weighted average of two values always lies between those two values (inclusive).',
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
                'name' => '[Board S2] Assertion (A): In Example 8 (Case 1 vs Case 2), Fatima’s 50% summer share guarantees she had more summer flowers than Naveen’s 40%. Reason (R): A higher percentage of a smaller total can be less than a lower percentage of a larger total.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (in Case 2, Fatima had 90 summer blooms while Naveen had 96). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] In Table 10.2, find approximately what percentage of Family C’s total expenditure (₹7040) was spent on housing (₹950).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(950/7040) × 100 ≈ 13.49% (≈ 13.5%).',
                'options' => [
                    ['≈ 13.5%', true],
                    ['≈ 23.0%', false],
                    ['≈ 24.0%', false],
                    ['≈ 18.5%', false],
                ],
            ],
            [
                'name' => '[Board S2] Calculate the spice mix concentration when 300 mL (5%), 200 mL (10%), and 100 mL (15%) kashayam are mixed (Ex Set 10.1 Q5ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Spice = 15 + 20 + 15 = 50 mL. Total = 600 mL. Concentration = 50/600 = 1/12 ≈ 8.33%.',
                'options' => [
                    ['8.33% (1/12)', true],
                    ['11.67% (7/60)', false],
                    ['10.00%', false],
                    ['6.67%', false],
                ],
            ],
            [
                'name' => '[Board S2] Suvarna bought 1 g gold at ₹15k. Find her average price per gram if she buys 2 g more at ₹30k (End-of-Chapter Ex Q5ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1×15k + 2×30k)/3 = 75k/3 = ₹25k per gram.',
                'options' => [
                    ['₹25k per gram', true],
                    ['₹22.5k per gram', false],
                    ['₹20k per gram', false],
                    ['₹27.5k per gram', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex Set 10.4 Q2 (cricket wickets), find the total wickets taken in each format (Test, ODI, T20).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Test = 62+172 = 234; ODI = 100+49 = 149; T20 = 32+71 = 103.',
                'options' => [
                    ['Test: 234, ODI: 149, T20: 103', true],
                    ['Test: 194, ODI: 149, T20: 103', false],
                    ['Test: 234, ODI: 159, T20: 93', false],
                    ['Test: 234, ODI: 149, T20: 113', false],
                ],
            ],
            [
                'name' => '[Board S2] Using Table 10.3, compute the percentage of the day Raghu (Nurse) spends standing/moving around (13 out of 24 hrs).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(13/24) × 100 ≈ 54.17%.',
                'options' => [
                    ['≈ 54.2%', true],
                    ['≈ 29.2%', false],
                    ['≈ 16.7%', false],
                    ['≈ 41.7%', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Savitri scored 35/50 in internal tests, 44/60 in the project, and 80/100 in the final exam. Weights are 3 : 4 : 5 (Ex Set 10.2 Q1). Find her weighted percentage score.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Percentages: 70%, 73.33%, 80%. Weighted = (70×3 + (4400/60)×4 + 80×5)/12 = (210 + 293.33 + 400)/12 = 903.33/12 ≈ 75.28%.',
                'options' => [
                    ['≈ 75.28%', true],
                    ['≈ 74.44%', false],
                    ['≈ 76.50%', false],
                    ['≈ 56.75%', false],
                ],
            ],
            [
                'name' => '[Board S2] In the langurs dataset (Ex Set 10.3 Q7iii), there are 35 females with avg weight 13.8 kg. A new female weighing 15.2 kg is admitted. Find the new female average weight.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 35×13.8 + 15.2 = 483 + 15.2 = 498.2 kg. New avg = 498.2/36 ≈ 13.84 kg.',
                'options' => [
                    ['≈ 13.84 kg', true],
                    ['≈ 14.50 kg', false],
                    ['≈ 13.75 kg', false],
                    ['≈ 14.10 kg', false],
                ],
            ],
            [
                'name' => '[Board S2] In the langurs dataset (Ex Set 10.3 Q7iv–v), there are 25 males with avg weight 16.5 kg. Two males weighing 16.9 kg and 16.1 kg are released. What is the new average weight of the remaining 23 males?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Released sum = 16.9 + 16.1 = 33.0 = 2 × 16.5. Removing values whose mean equals the group mean leaves the mean unchanged: 16.5 kg.',
                'options' => [
                    ['16.5 kg (unchanged)', true],
                    ['16.2 kg', false],
                    ['16.8 kg', false],
                    ['16.0 kg', false],
                ],
            ],
            [
                'name' => '[Board S2] Suvarna bought 1 g gold at ₹15k. Compare her average price per gram if she buys (iii) 1 g at ₹10k vs (iv) 10 g at ₹10k (End-of-Chapter Ex Q5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(iii) (15 + 10)/2 = ₹12.5k. (iv) (15 + 100)/11 = 115/11 ≈ ₹10.45k.',
                'options' => [
                    ['(iii) ₹12.5k; (iv) ≈ ₹10.45k', true],
                    ['(iii) ₹12.5k; (iv) ₹12.5k', false],
                    ['(iii) ₹10.45k; (iv) ₹12.5k', false],
                    ['(iii) ₹13.0k; (iv) ₹10.0k', false],
                ],
            ],
            [
                'name' => '[Board S2] Show algebraically why doubling all weights in a weighted mean does not change the weighted mean (End-of-Chapter Ex Q6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'New mean = (2w₁x₁ + … + 2wₙxₙ)/(2w₁ + … + 2wₙ) = 2(Σwᵢxᵢ) / [2(Σwᵢ)] = (Σwᵢxᵢ)/(Σwᵢ), unchanged.',
                'options' => [
                    ['The factor of 2 factors out of numerator and denominator and cancels.', true],
                    ['The factor of 2 stays in the numerator only.', false],
                    ['The factor of 2 stays in the denominator only.', false],
                    ['It changes by adding 2 to the mean.', false],
                ],
            ],
            [
                'name' => '[Board S2] In Table 10.4 (triathlon times): Athlete 1 takes 01:08 swim, 05:00 cycle, 03:15 run. Find Athlete 1’s total time and approximate fraction spent cycling.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 9 hr 23 min (563 min). Cycling = 5 hr (300 min). Fraction ≈ 300/563 ≈ 53.3% (just over 1/2).',
                'options' => [
                    ['9 hr 23 min; ≈ 53% cycling', true],
                    ['9 hr 50 min; ≈ 50% cycling', false],
                    ['11 hr 07 min; ≈ 45% cycling', false],
                    ['9 hr 23 min; ≈ 35% cycling', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A restaurant collects ratings from 10 customers (Ex Set 10.3 Q6). Food: five 5★, three 4★, two 3★. Ambience: four 4★, five 3★, one 2★. Service: one 5★, two 4★, two 3★, four 2★, one 1★. Find the weighted average rating with weights 6 : 5 : 4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Food avg = (25+12+6)/10 = 4.3; Ambience avg = (16+15+2)/10 = 3.3; Service avg = (5+8+6+8+1)/10 = 2.8. Weighted avg = (4.3×6 + 3.3×5 + 2.8×4)/15 = (25.8+16.5+11.2)/15 = 53.5/15 ≈ 3.57.',
                'options' => [
                    ['≈ 3.57', true],
                    ['≈ 3.47', false],
                    ['≈ 3.80', false],
                    ['≈ 4.11', false],
                ],
            ],
            [
                'name' => '[Board S2] In the Dead Sea water problem (Ex Set 10.3 Q8ii–iii): (a) Can you mix Dead Sea (34%) and purified water (0.001%) to get groundwater (0.01%)? (b) Can you mix Dead Sea (34%) and groundwater (0.01%) to get purified water (0.001%)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Yes, because 0.01% lies between 0.001% and 34% (needs ≈ 3776.67 L purified water per 1 L Dead Sea). (b) No, because 0.001% is less than both 34% and 0.01%.',
                'options' => [
                    ['(a) Yes (≈ 3776.7 L purified water); (b) No (0.001% is lower than both).', true],
                    ['Both (a) and (b) are possible.', false],
                    ['Neither (a) nor (b) is possible.', false],
                    ['(a) No; (b) Yes.', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 7 (electricity consumption), compute the 2025 percentage shares for Lighting (220), Cooling (800), Kitchen (460), and Other (520) out of 2000 kWh, and compare with 2005 (36%, 30%, 12%, 22%).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2025 shares: Lighting 220/2000 = 11%, Cooling 800/2000 = 40%, Kitchen 460/2000 = 23%, Other 520/2000 = 26%. Total = 100%.',
                'options' => [
                    ['2025: 11%, 40%, 23%, 26%', true],
                    ['2025: 22%, 40%, 23%, 15%', false],
                    ['2025: 11%, 35%, 24%, 30%', false],
                    ['2025: 36%, 30%, 12%, 22%', false],
                ],
            ],
            [
                'name' => '[Board S2] A farm has 60% cows, 25% sheep, and 15% chickens (End-of-Chapter Ex Q16). If all three animal populations decrease in count over the year, which of the following changes in their percentage shares is IMPOSSIBLE?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Percentages must always sum to 100%. It is impossible for all three shares to decrease simultaneously (or all three to increase simultaneously).',
                'options' => [
                    ['All three percentages decrease (or all three increase).', true],
                    ['All three percentages remain the same.', false],
                    ['Cows % decreases, sheep % increases, chickens % stays same.', false],
                    ['Cows % and sheep % increase, chickens % decreases.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Decision Dilemma: Three Plays, Ex Q9): In the 100% stacked bar chart, Play C has the highest percentage of 5★ ratings. In the regular stacked bar chart, Play B has far more total reviews (~800) with strong 5★+4★ share, while Play A has very few reviews. Why might you choose Play B after seeing both charts?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The 100% chart hides sample size. The regular stacked bar shows Play B has many more total reviews, making its rating much more reliable than Play C’s smaller sample.',
                'options' => [
                    ['Play B has a much larger total number of reviews, making its rating more reliable.', true],
                    ['Play B has 100% 5★ ratings.', false],
                    ['Play C has zero reviews.', false],
                    ['The two charts actually contradict each other mathematically.', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (School Playground Map, Ex Q8): Rajasthan has 80%, Haryana 90%, Uttarakhand 78%, Arunachal Pradesh 68%, and Punjab 98% of schools with a playground. Can we find the nation-wide percentage of schools with a playground by averaging these state percentages?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'No. Each state has a different total number of schools (different weights). We need the total number of schools in each state/UT to compute the weighted average.',
                'options' => [
                    ['No; we need the total number of schools in each state/UT as weights.', true],
                    ['Yes; just take the simple average of all 36 states/UTs.', false],
                    ['Yes; Punjab has the most playgrounds in India.', false],
                    ['No; percentages can never be combined.', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Age-wise Time Use, Fig. 10.6): Children (6–14) spend 38% sleeping and 22% learning; Youth (15–24) spend 34% sleeping and 11% learning; Adults (25–59) spend 32% sleeping, 14% paid work, 15% unpaid work. Which trend is clearly visible across age groups?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Learning time drops sharply from children (22%) to youth (11%), while adults spend roughly equal time on paid (14%) and unpaid (15%) work.',
                'options' => [
                    ['Learning share drops sharply from children (22%) to youth (11%).', true],
                    ['Sleep share increases steadily from children to adults.', false],
                    ['Children spend more time on paid work than adults.', false],
                    ['Elderly spend 0% time on leisure.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'How Quantities Combine: Understanding Data, Board Set-2', $questionsData);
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
