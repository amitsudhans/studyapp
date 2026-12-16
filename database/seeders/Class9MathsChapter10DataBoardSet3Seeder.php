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

class Class9MathsChapter10DataBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 10: How Quantities Combine: Understanding Data.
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
                'name' => '[Board S3] Two numbers are 10 and 20 with weights 3 and 1 respectively. What is their weighted average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10×3 + 20×1)/(3 + 1) = 50/4 = 12.5.',
                'options' => [
                    ['12.5', true],
                    ['15.0', false],
                    ['17.5', false],
                    ['13.33', false],
                ],
            ],
            [
                'name' => '[Board S3] The weighted mean of 40 and 60 with equal weights 5 and 5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal weights give the simple mean: (40 + 60)/2 = 50.',
                'options' => [
                    ['50', true],
                    ['45', false],
                    ['55', false],
                    ['100', false],
                ],
            ],
            [
                'name' => '[Board S3] In a weighted mean calculation, if the weight of a value is 0, how much does that value contribute to the mean?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 × x = 0 in the numerator and 0 in the denominator, so it contributes nothing.',
                'options' => [
                    ['Nothing (zero contribution)', true],
                    ['Half of its value', false],
                    ['Its full value', false],
                    ['It makes the mean undefined', false],
                ],
            ],
            [
                'name' => '[Board S3] In Table 10.2, Family B’s Recreation expenditure is ₹0. Which percentage slice is missing from Family B’s pie chart (Fig. 10.3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Recreation is 0% for Family B, so it does not appear in Family B’s pie chart.',
                'options' => [
                    ['Recreation', true],
                    ['Healthcare', false],
                    ['Transportation', false],
                    ['Education', false],
                ],
            ],
            [
                'name' => '[Board S3] In a cluster-column chart comparing expenditure of families across categories (Choice 1, Fig. 10.1), each cluster represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Choice 1 groups bars by category (Housing, Food, Education, etc.) to compare families within each category.',
                'options' => [
                    ['An expenditure category (e.g., Housing, Food)', true],
                    ['A single family', false],
                    ['A month of the year', false],
                    ['Total expenditure only', false],
                ],
            ],
            [
                'name' => '[Board S3] In a 100% stacked bar chart, every complete bar has the same length representing:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every complete bar equals 100% of that cluster’s total.',
                'options' => [
                    ['100% (the whole of that group)', true],
                    ['The same absolute rupee amount', false],
                    ['The arithmetic mean', false],
                    ['The largest single value', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the average of 4 numbers whose sum is 120, combined with 6 numbers whose sum is 180?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(120 + 180)/(4 + 6) = 300/10 = 30.',
                'options' => [
                    ['30', true],
                    ['25', false],
                    ['35', false],
                    ['150', false],
                ],
            ],
            [
                'name' => '[Board S3] If 1 L of 20% sugar solution is mixed with 1 L of pure water (0% sugar), what is the concentration of sugar in the mixture?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1×20% + 1×0%)/2 = 10%.',
                'options' => [
                    ['10%', true],
                    ['20%', false],
                    ['5%', false],
                    ['0%', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the weighted mean of marks 50, 70, 90 with weights 1, 2, 1 respectively?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(50×1 + 70×2 + 90×1)/4 = 280/4 = 70.',
                'options' => [
                    ['70', true],
                    ['65', false],
                    ['75', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S3] In Table 10.3 (smartwatch data), Zakir (Teacher) spends 8 hrs lying down, 6 hrs sitting, and 10 hrs standing/moving. What percentage of his day is spent sitting?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6/24) × 100 = 25%.',
                'options' => [
                    ['25%', true],
                    ['33.3%', false],
                    ['41.7%', false],
                    ['50%', false],
                ],
            ],
            [
                'name' => '[Board S3] In the product ratings discussion (p.15), why might an online store give twice the weightage to customer reviews from the last 3 months compared to older reviews?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Recent reviews better reflect the quality of the store’s current updated products.',
                'options' => [
                    ['Recent reviews better reflect current product quality.', true],
                    ['Older reviews are always fake.', false],
                    ['It always raises the average to 5 stars.', false],
                    ['Weighted mean requires weights to be 2.', false],
                ],
            ],
            [
                'name' => '[Board S3] In End-of-Chapter Ex Q10 (triathlon), what is the BEST chart to answer “Who finished the race first?”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A regular stacked bar chart shows the total race time of each athlete directly.',
                'options' => [
                    ['Stacked bar chart', true],
                    ['100% stacked bar chart', false],
                    ['Pie chart', false],
                    ['None of these', false],
                ],
            ],
            [
                'name' => '[Board S3] In the infographic “What Percentage of Schools have a Playground?” (p.32), Arunachal Pradesh has 68%. That means approximately:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/3 ≈ 66.7% ≈ 68%, so roughly 2 out of every 3 schools in Arunachal Pradesh have a playground.',
                'options' => [
                    ['2 out of 3 schools have a playground', true],
                    ['1 out of 3 schools have a playground', false],
                    ['3 out of 4 schools have a playground', false],
                    ['All schools have a playground', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the combined mean of 5 boys (mean weight 40 kg) and 15 girls (mean weight 36 kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5×40 + 15×36)/20 = (200 + 540)/20 = 740/20 = 37 kg.',
                'options' => [
                    ['37 kg', true],
                    ['38 kg', false],
                    ['36.5 kg', false],
                    ['39 kg', false],
                ],
            ],
            [
                'name' => '[Board S3] In the weighted mean x = (an + bm)/(n + m), which variable represents the weight of average b?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'm is the size (weight) of Collection 2, whose average is b.',
                'options' => [
                    ['m', true],
                    ['n', false],
                    ['a', false],
                    ['b', false],
                ],
            ],
            [
                'name' => '[Board S3] A pie chart splits a complete angle of 360° proportionately. What does a 100% stacked bar chart split proportionately (p.23)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A fixed length (representing 100%) is split proportionately.',
                'options' => [
                    ['A fixed length', true],
                    ['A variable height', false],
                    ['A circle radius', false],
                    ['A coordinate axis', false],
                ],
            ],
            [
                'name' => '[Board S3] If you mix 2 L of 10% juice and 2 L of 30% juice, what is the concentration?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal volumes give (10% + 30%)/2 = 20%.',
                'options' => [
                    ['20%', true],
                    ['15%', false],
                    ['25%', false],
                    ['40%', false],
                ],
            ],
            [
                'name' => '[Board S3] A student’s marks are 80 in a test (weight 1) and 90 in the final exam (weight 4). What is the weighted average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(80×1 + 90×4)/5 = 440/5 = 88.',
                'options' => [
                    ['88', true],
                    ['85', false],
                    ['86', false],
                    ['82', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): In Example 10 (triathlon), a 100% stacked bar chart can tell us which athlete spent the largest fraction of their time cycling. Reason (R): A 100% stacked bar chart shows the relative proportion of each segment within an athlete’s total time.',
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
                'name' => '[Board S3] Assertion (A): Increasing all weights by 1 always leaves the weighted average unchanged. Reason (R): Adding 1 to each weight changes the relative proportion of the weights unless all original weights were equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (e.g., values 10 and 20 with weights 1, 3 give 17.5; with weights 2, 4 give 16.67). R is true (End-of-Chapter Ex Q15).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Find the combined mean of 12 observations with mean 20 and 8 observations with mean 30.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(12×20 + 8×30)/20 = (240 + 240)/20 = 480/20 = 24.',
                'options' => [
                    ['24', true],
                    ['25', false],
                    ['22', false],
                    ['26', false],
                ],
            ],
            [
                'name' => '[Board S3] A batsman has an average of 40 runs in 10 innings. In the 11th inning he scores 62 runs. Find his new average.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(10×40 + 62)/11 = 462/11 = 42 runs.',
                'options' => [
                    ['42', true],
                    ['51', false],
                    ['44', false],
                    ['41', false],
                ],
            ],
            [
                'name' => '[Board S3] In Table 10.2, find the total weekly expenditure of Family A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1940 + 1700 + 1280 + 1200 + 1770 + 535 = ₹8425.',
                'options' => [
                    ['₹8425', true],
                    ['₹7286', false],
                    ['₹7040', false],
                    ['₹8225', false],
                ],
            ],
            [
                'name' => '[Board S3] Suvarna bought 1 g gold at ₹15k. Find her new average price if she buys 0.5 g gold at ₹30k (End-of-Chapter Ex Q5v).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1×15k + 0.5×30k)/1.5 = 30k/1.5 = ₹20k per gram.',
                'options' => [
                    ['₹20k per gram', true],
                    ['₹22.5k per gram', false],
                    ['₹25k per gram', false],
                    ['₹18k per gram', false],
                ],
            ],
            [
                'name' => '[Board S3] In the langurs dataset (Ex Set 10.3 Q7v), after 2 males weighing 16.9 and 16.1 kg leave (leaving 23 males at avg 16.5 kg), one male loses 1 kg. What is the new male average?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total weight drops by 1 kg across 23 males: 16.5 − 1/23 ≈ 16.46 kg.',
                'options' => [
                    ['≈ 16.46 kg', true],
                    ['15.5 kg', false],
                    ['16.5 kg', false],
                    ['16.40 kg', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Mix 400 mL of 15% acid solution with 600 mL of 25% acid solution. Find the concentration of acid in the final mixture.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(400×0.15 + 600×0.25)/1000 = (60 + 150)/1000 = 210/1000 = 21%.',
                'options' => [
                    ['21%', true],
                    ['20%', false],
                    ['19%', false],
                    ['22%', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the weighted mean of 10, 20, and 30 with weights 1, 2, 3, and compare it with what happens when each weight is increased by 1 (weights 2, 3, 4) (Ex Q15).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Original: (10+40+90)/6 = 140/6 ≈ 23.33. New: (20+60+120)/9 = 200/9 ≈ 22.22 (shifts closer to the simple mean 20).',
                'options' => [
                    ['23.33 changes to 22.22 (moves closer to simple mean 20)', true],
                    ['Remains unchanged at 23.33', false],
                    ['Increases from 23.33 to 24.44', false],
                    ['Becomes 20.00 exactly', false],
                ],
            ],
            [
                'name' => '[Board S3] A shop buys 20 kg of rice at ₹40/kg and 30 kg of rice at ₹50/kg, then mixes them. Find the average cost per kg.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(20×40 + 30×50)/50 = (800 + 1500)/50 = 2300/50 = ₹46/kg.',
                'options' => [
                    ['₹46/kg', true],
                    ['₹45/kg', false],
                    ['₹44/kg', false],
                    ['₹48/kg', false],
                ],
            ],
            [
                'name' => '[Board S3] In Table 10.2, compare the total weekly expenditures of Family A (₹8425), Family B (₹7286), and Family C (₹7040). Find the difference between the highest and lowest.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8425 − 7040 = ₹1385.',
                'options' => [
                    ['₹1385', true],
                    ['₹1139', false],
                    ['₹246', false],
                    ['₹1285', false],
                ],
            ],
            [
                'name' => '[Board S3] In a class of 50 students, 20 are boys and 30 are girls. The average score of the whole class is 74. If the girls’ average is 78, find the boys’ average score.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 50×74 = 3700. Girls = 30×78 = 2340. Boys = 3700 − 2340 = 1360. Boys’ avg = 1360/20 = 68.',
                'options' => [
                    ['68', true],
                    ['70', false],
                    ['66', false],
                    ['72', false],
                ],
            ],
            [
                'name' => '[Board S3] Five friends surveyed shuttlecock prices (End-of-Chapter Ex Q2): Yusuf gathered 6, Srikanth 4, Kashvi 5, Prasanna 4, and Gracy 4 prices, with averages a_y, a_s, a_k, a_p, a_g. Write the combined average expression.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total observations = 6 + 4 + 5 + 4 + 4 = 23. Combined avg = (6a_y + 4a_s + 5a_k + 4a_p + 4a_g)/23.',
                'options' => [
                    ['(6a_y + 4a_s + 5a_k + 4a_p + 4a_g) / 23', true],
                    ['(a_y + a_s + a_k + a_p + a_g) / 5', false],
                    ['(a_y + a_s + a_k + a_p + a_g) / 23', false],
                    ['(4a_y + 6a_s + 5a_k + 4a_p + 4a_g) / 23', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] A teacher combines marks from Quiz (out of 20, weight 20%), Project (out of 50, weight 30%), and Final Exam (out of 100, weight 50%). A student gets 16/20, 40/50, and 84/100. Find the overall percentage.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Percentages: Quiz = 80%, Project = 80%, Final = 84%. Weighted = 80×0.2 + 80×0.3 + 84×0.5 = 16 + 24 + 42 = 82%.',
                'options' => [
                    ['82%', true],
                    ['81.33%', false],
                    ['84%', false],
                    ['80%', false],
                ],
            ],
            [
                'name' => '[Board S3] In Table 10.4 (triathlon), total finish times are: Athlete 1 (01:08 + 05:00 + 03:15), Athlete 2 (01:05 + 05:10 + 03:35), Athlete 3 (01:22 + 05:55 + 03:50). Rank the athletes from fastest to slowest.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Athlete 1: 9h 23m. Athlete 2: 9h 50m. Athlete 3: 11h 07m. Fastest to slowest: 1, 2, 3.',
                'options' => [
                    ['Athlete 1 (9h 23m), Athlete 2 (9h 50m), Athlete 3 (11h 07m)', true],
                    ['Athlete 2 (9h 20m), Athlete 1 (9h 23m), Athlete 3 (11h 07m)', false],
                    ['Athlete 1 (9h 23m), Athlete 3 (10h 07m), Athlete 2 (10h 50m)', false],
                    ['Athlete 3, Athlete 2, Athlete 1', false],
                ],
            ],
            [
                'name' => '[Board S3] How much pure water (0% salt) must be added to 20 L of 12% salt solution to dilute it to 8% salt?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Salt = 0.12×20 = 2.4 L. 2.4/(20 + w) = 0.08 ⇒ 20 + w = 30 ⇒ w = 10 L.',
                'options' => [
                    ['10 L', true],
                    ['8 L', false],
                    ['12 L', false],
                    ['5 L', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove algebraically that if two collections have equal sizes (n = m), then their combined mean equals the simple average of their means, (a + b)/2.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Combined mean = (an + bm)/(n + m). Substitute m = n: (an + bn)/(n + n) = n(a + b)/(2n) = (a + b)/2.',
                'options' => [
                    ['Substituting m = n gives n(a + b)/(2n) = (a + b)/2.', true],
                    ['Substituting m = 0 gives (a + b)/2.', false],
                    ['It only works when a = b.', false],
                    ['The formula does not simplify.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Everyday Mixture): A painter mixes 3 L of red paint (40% pigment) with 5 L of another red paint (24% pigment). What is the pigment concentration in the combined paint?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(3×0.40 + 5×0.24)/(3 + 5) = (1.20 + 1.20)/8 = 2.40/8 = 0.30 = 30%.',
                'options' => [
                    ['30%', true],
                    ['32%', false],
                    ['28%', false],
                    ['34%', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (School Map Inference, Ex Q8i): On the Indian states playground map, Maharashtra has 93% and Telangana has 74%. If it is ALSO given that Maharashtra has more total schools than Telangana, can we conclude Maharashtra has more schools with a playground?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Yes! Both the percentage (93% > 74%) AND the total count of schools are greater in Maharashtra, so 93% of Maharashtra > 74% of Telangana.',
                'options' => [
                    ['Yes, because both the percentage and total number of schools are larger in Maharashtra.', true],
                    ['No, we still cannot compare them.', false],
                    ['Only if both states had equal areas.', false],
                    ['No, Telangana must have more schools with a playground.', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Smartwatch Profile, Table 10.3): Julie spends 8 hrs lying down, 10 hrs sitting, and 6 hrs standing/moving around per day. Which percentage breakdown matches her 100% stacked bar?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Lying: 8/24 = 33.3%; Sitting: 10/24 = 41.7%; Standing/moving: 6/24 = 25%.',
                'options' => [
                    ['33.3% lying, 41.7% sitting, 25% standing/moving', true],
                    ['25% lying, 50% sitting, 25% standing/moving', false],
                    ['33.3% lying, 33.3% sitting, 33.3% standing/moving', false],
                    ['41.7% lying, 33.3% sitting, 25% standing/moving', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'How Quantities Combine: Understanding Data, Board Set-3', $questionsData);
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
