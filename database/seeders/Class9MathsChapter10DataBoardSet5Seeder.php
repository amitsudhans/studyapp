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

class Class9MathsChapter10DataBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 10: How Quantities Combine: Understanding Data.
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
                'name' => '[Board S5] What is the average of 4 numbers averaging 15 combined with 1 number equal to 35?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4×15 + 35)/5 = (60 + 35)/5 = 95/5 = 19.',
                'options' => [
                    ['19', true],
                    ['25', false],
                    ['20', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S5] If all values in a data set are equal to k, what is their weighted average for any positive weights?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(w₁k + … + wₙk)/(w₁ + … + wₙ) = k(Σwᵢ)/(Σwᵢ) = k.',
                'options' => [
                    ['k', true],
                    ['0', false],
                    ['k × (sum of weights)', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the weighted average of 0 and 100 with weights 3 and 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(0×3 + 100×7)/10 = 70.',
                'options' => [
                    ['70', true],
                    ['50', false],
                    ['30', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is TRUE if 100 mL of 10% juice is mixed with 100 mL of 50% juice?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal volumes ⇒ exact midpoint: (10% + 50%)/2 = 30%.',
                'options' => [
                    ['Concentration is 30%', true],
                    ['Concentration is 60%', false],
                    ['Concentration is 20%', false],
                    ['Concentration is 40%', false],
                ],
            ],
            [
                'name' => '[Board S5] If you want to compare category-wise expenditures WITHIN each family (Choice 2, Fig. 10.1), what should each cluster represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In Choice 2, each cluster represents one family (Family A, Family B, Family C).',
                'options' => [
                    ['A family', true],
                    ['A category (e.g., Food)', false],
                    ['A percentage', false],
                    ['A year', false],
                ],
            ],
            [
                'name' => '[Board S5] Which chart shows the EXACT same proportional information as a set of side-by-side pie charts, but using bars of fixed length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 100% stacked bar chart is the bar-chart alternative to pie charts (Section 10.2.2).',
                'options' => [
                    ['100% stacked bar chart', true],
                    ['Cluster-column chart', false],
                    ['Regular stacked bar chart', false],
                    ['Dot plot', false],
                ],
            ],
            [
                'name' => '[Board S5] In a weighted average problem, what are the “weights” in “average rainfall per day across May, June, and July”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The number of days in each month: 31, 30, and 31.',
                'options' => [
                    ['Number of days in each month (31, 30, 31)', true],
                    ['Equal weight of 1 for each month', false],
                    ['Total rainfall only', false],
                    ['Average temperature of each month', false],
                ],
            ],
            [
                'name' => '[Board S5] In Table 10.2, Family C spent ₹1700 on Food and ₹1540 on Education. What is the difference between the two?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1700 − 1540 = ₹160.',
                'options' => [
                    ['₹160', true],
                    ['₹240', false],
                    ['₹140', false],
                    ['₹260', false],
                ],
            ],
            [
                'name' => '[Board S5] A store calculates an average rating using weights 2 for recent reviews and 1 for older reviews. If recent reviews average 4.6 and older reviews average 3.4, what is the weighted rating?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4.6×2 + 3.4×1)/(2 + 1) = (9.2 + 3.4)/3 = 12.6/3 = 4.2.',
                'options' => [
                    ['4.2', true],
                    ['4.0', false],
                    ['4.3', false],
                    ['3.8', false],
                ],
            ],
            [
                'name' => '[Board S5] In Example 9 (Fig. 10.5, The Average Indian’s day), which activity takes only 5% of the day?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Learning takes 5% (≈ 1.2 hours) on average across all age groups.',
                'options' => [
                    ['Learning (5%)', true],
                    ['Paid Work (10%)', false],
                    ['Unpaid Work & Care (11%)', false],
                    ['Personal Care (13%)', false],
                ],
            ],
            [
                'name' => '[Board S5] In the IUCN Red List stacked column chart (Ex Set 10.4 Q1), total listed species rose from 7,851 in 2007 to 14,234 in 2019. Approximately what is the increase?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14,234 − 7,851 = 6,383 (≈ 6,400 species).',
                'options' => [
                    ['6,383 (≈ 6,400)', true],
                    ['5,200', false],
                    ['7,851', false],
                    ['4,500', false],
                ],
            ],
            [
                'name' => '[Board S5] In Ex Set 10.3 Q5, Rashi’s scores are (60, 65, 70) and Keerthi’s are (55, 65, 75), with weights 4 : 5 : 6. Without calculating, why is Keerthi’s weighted score higher?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Keerthi gains +5 in the highest-weighted category (weight 6) and loses 5 in the lowest-weighted category (weight 4): net gain = 5×6 − 5×4 = +10 points.',
                'options' => [
                    ['Keerthi scored +5 higher in the category with the largest weight (6).', true],
                    ['Keerthi has a higher simple average.', false],
                    ['Rashi scored lower in flexibility.', false],
                    ['Weights 4, 5, 6 favour the lowest score.', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is the simplest way to convert a regular stacked bar into a 100% stacked bar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Divide each component by the cluster’s total and multiply by 100%.',
                'options' => [
                    ['Divide each component by the cluster total and multiply by 100%', true],
                    ['Add 100 to every component', false],
                    ['Multiply each component by the number of clusters', false],
                    ['Subtract the smallest component from the largest', false],
                ],
            ],
            [
                'name' => '[Board S5] In the Dead Sea water table (p.18), what is the approximate salinity of “Other seas and oceans”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table p.18: Dead Sea ≈ 34%, Other seas and oceans ≈ 3.5%, Ground water ≈ 0.01%, Purified drinking water ≈ 0.001%.',
                'options' => [
                    ['≈ 3.5%', true],
                    ['≈ 34%', false],
                    ['≈ 0.01%', false],
                    ['≈ 0.001%', false],
                ],
            ],
            [
                'name' => '[Board S5] In a class of 10 students, the average mark is 70. If one student’s mark is increased by 20, what is the new class average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total increases by 20 across 10 students ⇒ average increases by 20/10 = 2 ⇒ new average = 72.',
                'options' => [
                    ['72', true],
                    ['90', false],
                    ['70', false],
                    ['74', false],
                ],
            ],
            [
                'name' => '[Board S5] If the average of 5 numbers is 18 and one number (18) is removed, what is the average of the remaining 4 numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(90 − 18)/4 = 72/4 = 18 (unchanged).',
                'options' => [
                    ['18', true],
                    ['17', false],
                    ['19', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S5] In a triathlon (Table 10.4), the total race distance is 3.8 km swim + 180 km cycle + 42.2 km run =',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3.8 + 180 + 42.2 = 226 km.',
                'options' => [
                    ['226 km', true],
                    ['222 km', false],
                    ['230 km', false],
                    ['216 km', false],
                ],
            ],
            [
                'name' => '[Board S5] What does the prefix “weighted” in “weighted mean” signify (p.12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each value is multiplied by an abstract weight representing its size, quantity, or relative importance.',
                'options' => [
                    ['How important, frequent, or large each component is', true],
                    ['Only physical weight in kilograms', false],
                    ['That the mean is always larger than 100', false],
                    ['That all values are negative', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In Example 7, the share of Cooling in 2025 (40%) is larger than in 2005 (30%). Reason (R): Cooling consumption increased from 300 kWh to 800 kWh while total consumption doubled from 1000 kWh to 2000 kWh.',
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
                'name' => '[Board S5] Assertion (A): Looking only at the average of a diverse population (like Fig. 10.5) reveals every age group’s exact routine. Reason (R): Averages often hide differences and nuances within subgroups.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (as p.28 explains, looking only at the overall average hides age-specific trends). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the weighted mean of 50, 60, and 80 with weights 2, 3, and 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(100 + 180 + 400)/10 = 680/10 = 68.',
                'options' => [
                    ['68', true],
                    ['63.33', false],
                    ['70', false],
                    ['65', false],
                ],
            ],
            [
                'name' => '[Board S5] A shop mixes 4 kg of tea at ₹200/kg with 6 kg of tea at ₹300/kg. Find the price per kg of the mixture.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(4×200 + 6×300)/10 = (800 + 1800)/10 = ₹260/kg.',
                'options' => [
                    ['₹260/kg', true],
                    ['₹250/kg', false],
                    ['₹240/kg', false],
                    ['₹270/kg', false],
                ],
            ],
            [
                'name' => '[Board S5] The mean age of 15 students is 14 years. When a teacher joins, the mean age becomes 16 years. Find the teacher’s age.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total with teacher = 16×16 = 256. Students total = 15×14 = 210. Teacher = 256 − 210 = 46 years.',
                'options' => [
                    ['46 years', true],
                    ['44 years', false],
                    ['48 years', false],
                    ['42 years', false],
                ],
            ],
            [
                'name' => '[Board S5] In Table 10.2, find the total weekly expenditure of Family C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '950 + 1700 + 1540 + 1400 + 1300 + 150 = ₹7040.',
                'options' => [
                    ['₹7040', true],
                    ['₹7286', false],
                    ['₹8425', false],
                    ['₹6890', false],
                ],
            ],
            [
                'name' => '[Board S5] A 200 mL solution has 15% salt. How many mL of pure salt are in it?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '0.15 × 200 = 30 mL.',
                'options' => [
                    ['30 mL', true],
                    ['15 mL', false],
                    ['25 mL', false],
                    ['35 mL', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] An investor buys 40 shares at ₹100 each and 10 shares at ₹200 each. Find the average price per share.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(40×100 + 10×200)/50 = (4000 + 2000)/50 = 6000/50 = ₹120 per share.',
                'options' => [
                    ['₹120 per share', true],
                    ['₹150 per share', false],
                    ['₹140 per share', false],
                    ['₹110 per share', false],
                ],
            ],
            [
                'name' => '[Board S5] The mean of 8 numbers is 25. If one number (46) is removed, find the mean of the remaining 7 numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum = 8×25 = 200. New sum = 200 − 46 = 154. New mean = 154/7 = 22.',
                'options' => [
                    ['22', true],
                    ['23', false],
                    ['21', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S5] A juice blend is made from 300 mL of orange juice (20% pulp) and 500 mL of mango juice (36% pulp). Find the pulp concentration of the blend.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(300×0.20 + 500×0.36)/800 = (60 + 180)/800 = 240/800 = 30%.',
                'options' => [
                    ['30%', true],
                    ['28%', false],
                    ['32%', false],
                    ['26%', false],
                ],
            ],
            [
                'name' => '[Board S5] In the Average Indian’s day (Fig. 10.5), Sleep is 34%, Personal Care 13%, Paid Work 10%, Unpaid Work 11%, Learning 5%, and Leisure/Social/Travel 27%. Verify the sum and find Sleep in hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '34 + 13 + 10 + 11 + 5 + 27 = 100%. Sleep = 0.34 × 24 = 8.16 hours.',
                'options' => [
                    ['Sum = 100%; Sleep ≈ 8.16 hours', true],
                    ['Sum = 100%; Sleep ≈ 6.48 hours', false],
                    ['Sum = 95%; Sleep ≈ 8.16 hours', false],
                    ['Sum = 100%; Sleep ≈ 9.00 hours', false],
                ],
            ],
            [
                'name' => '[Board S5] A cricket team’s run rate is 5.5 after 12 overs. How many runs must they score in the remaining 8 overs to finish with an overall run rate of 7.0?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Target total = 20×7.0 = 140 runs. Already scored = 12×5.5 = 66 runs. Needed = 140 − 66 = 74 runs.',
                'options' => [
                    ['74 runs', true],
                    ['68 runs', false],
                    ['80 runs', false],
                    ['70 runs', false],
                ],
            ],
            [
                'name' => '[Board S5] Compute the weighted average of two sets: Set 1 (x = 12, w = 5) and Set 2 (x = 20, w = 3). Check what happens if each weight is increased by 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Original: (60 + 60)/8 = 15. New (w = 7, 5): (84 + 100)/12 = 184/12 ≈ 15.33 (moves closer to the simple mean 16).',
                'options' => [
                    ['15 increases to ≈ 15.33 (closer to simple mean 16)', true],
                    ['Remains unchanged at 15', false],
                    ['Decreases to 14.67', false],
                    ['Increases to 17', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Brass alloy X (30% zinc) weighs 40 kg and brass alloy Y (50% zinc) weighs y kg. When melted together, the final alloy has 42% zinc. Find y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(40×0.30 + 0.50y)/(40 + y) = 0.42 ⇒ 12 + 0.50y = 16.8 + 0.42y ⇒ 0.08y = 4.8 ⇒ y = 60 kg.',
                'options' => [
                    ['60 kg', true],
                    ['50 kg', false],
                    ['40 kg', false],
                    ['80 kg', false],
                ],
            ],
            [
                'name' => '[Board S5] A student’s semester grade weights Homework (15%), Midterm (35%), and Final (50%). Scores are 90, 76, and 84. Find the final weighted grade and compare it with the simple average.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Weighted = 90×0.15 + 76×0.35 + 84×0.50 = 13.5 + 26.6 + 42.0 = 82.1. Simple average = (90+76+84)/3 = 250/3 ≈ 83.33.',
                'options' => [
                    ['Weighted: 82.1; Simple avg: 83.33', true],
                    ['Weighted: 83.33; Simple avg: 82.1', false],
                    ['Weighted: 84.0; Simple avg: 83.33', false],
                    ['Weighted: 81.5; Simple avg: 83.33', false],
                ],
            ],
            [
                'name' => '[Board S5] In a class of 60 students, the average score is 68. If the boys’ average (n boys) is 62 and the girls’ average (60 − n girls) is 72, find the number of boys and girls.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '62n + 72(60 − n) = 60×68 = 4080 ⇒ 4320 − 10n = 4080 ⇒ 10n = 240 ⇒ n = 24 boys, 36 girls.',
                'options' => [
                    ['24 boys and 36 girls', true],
                    ['36 boys and 24 girls', false],
                    ['30 boys and 30 girls', false],
                    ['20 boys and 40 girls', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare the percentage shares of Kitchen appliances and Other appliances in Example 7 (2005: 120 and 220 out of 1000 kWh; 2025: 460 and 520 out of 2000 kWh). Which category grew faster in percentage share?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Kitchen share: 12% → 23% (+11 percentage points). Other share: 22% → 26% (+4 percentage points). Kitchen appliances grew faster in share.',
                'options' => [
                    ['Kitchen appliances (+11% points: 12% → 23%) grew faster than Other (+4% points: 22% → 26%).', true],
                    ['Other appliances grew faster in share.', false],
                    ['Both grew by the exact same percentage points.', false],
                    ['Both decreased in share.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Sports Academy Selection): Academy A has 12 players with avg score 78; Academy B has 18 players with avg score 88. If the academies merge into one squad of 30 players, what is the merged squad’s average score?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(12×78 + 18×88)/30 = (936 + 1584)/30 = 2520/30 = 84.',
                'options' => [
                    ['84', true],
                    ['83', false],
                    ['85', false],
                    ['82', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Hotel Review Dashboard): A restaurant has 100 ratings of 5★ and 200 ratings of 3★. Another café has 10 ratings of 5★ and 10 ratings of 3★. Compare their average ratings.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Restaurant: (500 + 600)/300 = 1100/300 ≈ 3.67★. Café: (50 + 30)/20 = 4.00★.',
                'options' => [
                    ['Restaurant: ≈ 3.67★; Café: 4.00★', true],
                    ['Restaurant: 4.00★; Café: 3.67★', false],
                    ['Both average 4.00★', false],
                    ['Restaurant: 3.50★; Café: 4.50★', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Triathlon Data Visualisation, Ex Q10ii): A 100% stacked bar chart is drawn for the three triathlon athletes’ finish times. Which question CAN be answered by looking ONLY at that 100% stacked bar chart?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Only proportional questions within an athlete can be answered: “Approximately what fraction of their race time did Athlete 1 spend cycling?” Questions about who finished first or took the longest require absolute times.',
                'options' => [
                    ['Approximately what fraction of their race time did Athlete 1 spend cycling?', true],
                    ['Who finished the race first?', false],
                    ['Which athlete took the longest for running?', false],
                    ['What was Athlete 3’s total finish time in hours?', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'How Quantities Combine: Understanding Data, Board Set-5', $questionsData);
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
