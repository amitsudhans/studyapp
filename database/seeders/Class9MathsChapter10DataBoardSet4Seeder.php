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

class Class9MathsChapter10DataBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 10: How Quantities Combine: Understanding Data.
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
                'name' => '[Board S4] What is the weighted mean of 10 and 30 with weights 1 and 3 respectively?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10×1 + 30×3)/(1 + 3) = 100/4 = 25.',
                'options' => [
                    ['25', true],
                    ['20', false],
                    ['15', false],
                    ['22.5', false],
                ],
            ],
            [
                'name' => '[Board S4] In a weighted mean, if value x₁ = 50 has a much larger weight than value x₂ = 100, the weighted mean will be:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The weighted mean is pulled closer to the value with the larger weight (50).',
                'options' => [
                    ['Closer to 50 than to 100', true],
                    ['Closer to 100 than to 50', false],
                    ['Exactly 75', false],
                    ['Greater than 100', false],
                ],
            ],
            [
                'name' => '[Board S4] A student calculates the average of two groups: 10 items with avg 8 and 20 items with avg 11. What is the combined sum of all 30 items?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10×8 + 20×11 = 80 + 220 = 300.',
                'options' => [
                    ['300', true],
                    ['190', false],
                    ['240', false],
                    ['330', false],
                ],
            ],
            [
                'name' => '[Board S4] Using the sum 300 from 30 items (10 at avg 8, 20 at avg 11), what is the combined average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '300 / 30 = 10.',
                'options' => [
                    ['10', true],
                    ['9.5', false],
                    ['10.5', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S4] What happens to the average of a group of numbers if we add a new number equal to the current average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding a value equal to the mean leaves the mean unchanged.',
                'options' => [
                    ['It stays unchanged', true],
                    ['It increases by 1', false],
                    ['It decreases by 1', false],
                    ['It doubles', false],
                ],
            ],
            [
                'name' => '[Board S4] What happens to the average of a group if we remove a value that is GREATER than the current average?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Removing a value above the mean pulls the remaining mean down (decreases it).',
                'options' => [
                    ['It decreases', true],
                    ['It increases', false],
                    ['It stays unchanged', false],
                    ['It becomes zero', false],
                ],
            ],
            [
                'name' => '[Board S4] In Table 10.2, Family A spent ₹1700 on Food and ₹1770 on Healthcare. Which category had the higher expenditure for Family A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '₹1770 > ₹1700, so Healthcare was higher than Food for Family A.',
                'options' => [
                    ['Healthcare (₹1770)', true],
                    ['Food (₹1700)', false],
                    ['Both were equal', false],
                    ['Recreation (₹535)', false],
                ],
            ],
            [
                'name' => '[Board S4] Which chart is best suited to compare the percentage share of Food across Families A, B, and C simultaneously (Fig. 10.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 100% stacked bar chart directly compares proportional shares across groups.',
                'options' => [
                    ['100% stacked bar chart', true],
                    ['Regular cluster-column chart', false],
                    ['Single bar chart', false],
                    ['Scatter plot', false],
                ],
            ],
            [
                'name' => '[Board S4] In Example 7 (electricity consumption), total daily consumption changed from 1000 kWh in 2005 to 2000 kWh in 2025. What is the ratio of 2025 to 2005 total consumption?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2000 / 1000 = 2 : 1 (it doubled).',
                'options' => [
                    ['2 : 1 (doubled)', true],
                    ['1 : 2 (halved)', false],
                    ['4 : 1', false],
                    ['1 : 1', false],
                ],
            ],
            [
                'name' => '[Board S4] In Example 7, Lighting consumption was 360 kWh in 2005 and 220 kWh in 2025. Even though its absolute value fell by 140 kWh, its percentage share dropped from 36% to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '220 / 2000 × 100 = 11%.',
                'options' => [
                    ['11%', true],
                    ['22%', false],
                    ['18%', false],
                    ['14%', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 10.6 (Age-wise Time Use), which age group spends the largest share of the day on Leisure, Social & Travel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Elderly (60+) spend 33%, compared to 26% for Children, Youth, and Adults.',
                'options' => [
                    ['Elderly (60+) at 33%', true],
                    ['Children (6–14) at 26%', false],
                    ['Youth (15–24) at 26%', false],
                    ['Adults (25–59) at 26%', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 10.6, Children (6–14) spend 38% of a 24-hour day sleeping. Approximately how many hours is that?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.38 × 24 = 9.12 hours (≈ 9 hours).',
                'options' => [
                    ['≈ 9.1 hours', true],
                    ['≈ 6.0 hours', false],
                    ['≈ 12.0 hours', false],
                    ['≈ 7.2 hours', false],
                ],
            ],
            [
                'name' => '[Board S4] In a mixture problem, if two liquids have concentrations 8% and 18%, which of the following CANNOT be the concentration of their mixture?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A mixture’s concentration must lie between 8% and 18%, so 20% is impossible.',
                'options' => [
                    ['20%', true],
                    ['10%', false],
                    ['13%', false],
                    ['16%', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the simple mean of 20, 30, and 40 (i.e., weighted mean with weights 1, 1, 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(20 + 30 + 40)/3 = 30.',
                'options' => [
                    ['30', true],
                    ['25', false],
                    ['35', false],
                    ['90', false],
                ],
            ],
            [
                'name' => '[Board S4] In Ex Set 10.2 Q1 (Savitri’s Kashmiri marks: 35/50, 44/60, 80/100 with weights 3:4:5), why is expression (i) (35×3 + 44×4 + 80×5)/12 incorrect?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The three assessments have different maximum marks (50, 60, and 100), so raw marks must first be converted to fractions/percentages.',
                'options' => [
                    ['The three tests are out of different maximum marks (50, 60, 100).', true],
                    ['The weights should be added differently.', false],
                    ['Percentage cannot be weighted.', false],
                    ['Expression (i) multiplies by 100 twice.', false],
                ],
            ],
            [
                'name' => '[Board S4] In the ancient “hasta” pool problem (Ex Q4), 1 hasta is approximately:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'End-of-Chapter Ex Q4 states a “hasta” (forearm) measures around 18 inches.',
                'options' => [
                    ['18 inches', true],
                    ['12 inches', false],
                    ['36 inches', false],
                    ['24 inches', false],
                ],
            ],
            [
                'name' => '[Board S4] In Table 10.3, what is the total number of hours accounted for in every person’s row?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Pavani: 20+3+1 = 24; Raghu: 7+4+13 = 24; Zakir: 8+6+10 = 24; Julie: 8+10+6 = 24 hours.',
                'options' => [
                    ['24 hours', true],
                    ['12 hours', false],
                    ['18 hours', false],
                    ['100 hours', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the combined mean of 3 numbers averaging 12 and 3 numbers averaging 24?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal sizes ⇒ (12 + 24)/2 = 18.',
                'options' => [
                    ['18', true],
                    ['16', false],
                    ['20', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): In Example 6 (Rehmat’s Maths marks: 60%, 64%, 73% with weights 3:2:5), the weighted score (67.3%) is higher than the simple average (65.67%). Reason (R): The highest score (73%) receives the largest weight (5).',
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
                'name' => '[Board S4] Assertion (A): In a 100% stacked bar chart, a segment of 42 items in Group 1 and 42 items in Group 2 always have the same bar length. Reason (R): Percentage share depends on the group’s total size.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (in Example 8 Case 1, 42 blooms is 20% for Fatima but 35% for Naveen!). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Find the weighted average of 6, 8, and 10 with weights 2, 3, and 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(6×2 + 8×3 + 10×5)/(2 + 3 + 5) = (12 + 24 + 50)/10 = 86/10 = 8.6.',
                'options' => [
                    ['8.6', true],
                    ['8.0', false],
                    ['9.0', false],
                    ['8.2', false],
                ],
            ],
            [
                'name' => '[Board S4] A car travels at 40 km/h for 2 hours and 60 km/h for 3 hours. Find the average speed over the 5-hour trip.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(40×2 + 60×3)/(2 + 3) = (80 + 180)/5 = 260/5 = 52 km/h.',
                'options' => [
                    ['52 km/h', true],
                    ['50 km/h', false],
                    ['48 km/h', false],
                    ['55 km/h', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Average Indian’s day (Fig. 10.5), Paid Work is 10% and Unpaid Work & Care is 11%. Approximately how many hours per day is their combined total?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '21% of 24 hours = 0.21 × 24 = 5.04 hours (≈ 5 hours).',
                'options' => [
                    ['≈ 5.04 hours (≈ 5 hours)', true],
                    ['≈ 2.4 hours', false],
                    ['≈ 7.2 hours', false],
                    ['≈ 8.0 hours', false],
                ],
            ],
            [
                'name' => '[Board S4] A bowl contains 300 mL of 12% sugar syrup. If 100 mL of pure water is added, what is the new sugar concentration?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sugar = 0.12×300 = 36 mL. New total = 400 mL. Concentration = 36/400 = 9%.',
                'options' => [
                    ['9%', true],
                    ['10%', false],
                    ['8%', false],
                    ['6%', false],
                ],
            ],
            [
                'name' => '[Board S4] Using Table 10.2, find the total weekly expenditure of Family B.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1750 + 1546 + 1500 + 1280 + 1210 + 0 = ₹7286.',
                'options' => [
                    ['₹7286', true],
                    ['₹7040', false],
                    ['₹8425', false],
                    ['₹7186', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A milkman mixes 10 L of milk containing 5% fat with 15 L of milk containing 3% fat. Find the fat percentage of the mixture.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(10×0.05 + 15×0.03)/(10 + 15) = (0.50 + 0.45)/25 = 0.95/25 = 0.038 = 3.8%.',
                'options' => [
                    ['3.8%', true],
                    ['4.0%', false],
                    ['4.2%', false],
                    ['3.5%', false],
                ],
            ],
            [
                'name' => '[Board S4] Two batches of students take a quiz: Batch 1 (30 students) averages 75, Batch 2 averages 85. If the combined average of both batches is 79, find the number of students in Batch 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(30×75 + 85n)/(30 + n) = 79 ⇒ 2250 + 85n = 2370 + 79n ⇒ 6n = 120 ⇒ n = 20 students.',
                'options' => [
                    ['20', true],
                    ['30', false],
                    ['25', false],
                    ['40', false],
                ],
            ],
            [
                'name' => '[Board S4] A restaurant weights Food : Service : Ambience in the ratio 5 : 3 : 2. Customer A gives (4, 5, 3). Find Customer A’s weighted rating.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(4×5 + 5×3 + 3×2)/(5 + 3 + 2) = (20 + 15 + 6)/10 = 41/10 = 4.1.',
                'options' => [
                    ['4.1', true],
                    ['4.0', false],
                    ['4.2', false],
                    ['3.9', false],
                ],
            ],
            [
                'name' => '[Board S4] In Example 2 (Jaspreet’s cycling), if she had cycled 5 days in Week 1 (avg 12.8), 5 days in Week 2 (avg 15.8), and only 2 days in Week 3 (avg 18), what would be the TRUE weekday average?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(12.8×5 + 15.8×5 + 18×2)/(5 + 5 + 2) = (64 + 79 + 36)/12 = 179/12 ≈ 14.92 min (simple avg 15.53 would be wrong!).',
                'options' => [
                    ['≈ 14.92 min', true],
                    ['≈ 15.53 min', false],
                    ['≈ 15.20 min', false],
                    ['≈ 16.00 min', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the weighted average of 400 mL (10% salt) and 600 mL (20% salt), and verify how far it sits from each original concentration.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(400×0.10 + 600×0.20)/1000 = (40 + 120)/1000 = 16%. Distance from 10% is 6; distance from 20% is 4 (ratio 6:4 = 600:400, closer to 20%).',
                'options' => [
                    ['16% (closer to 20% than to 10%)', true],
                    ['15% (exact midpoint)', false],
                    ['14% (closer to 10% than to 20%)', false],
                    ['18%', false],
                ],
            ],
            [
                'name' => '[Board S4] In Table 10.4 (triathlon), compare Athlete 2’s total time (01:05 + 05:10 + 03:35) with Athlete 1’s total time (01:08 + 05:00 + 03:15). By how many minutes did Athlete 1 beat Athlete 2?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Athlete 1: 9h 23m. Athlete 2: 9h 50m. Difference = 50 − 23 = 27 minutes.',
                'options' => [
                    ['27 minutes', true],
                    ['23 minutes', false],
                    ['30 minutes', false],
                    ['17 minutes', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] An alloy of 100 kg contains 60% silver. Another alloy of x kg contains 80% silver. When melted together, the resulting alloy contains 72% silver. Find x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(100×0.60 + 0.80x)/(100 + x) = 0.72 ⇒ 60 + 0.80x = 72 + 0.72x ⇒ 0.08x = 12 ⇒ x = 150 kg.',
                'options' => [
                    ['150 kg', true],
                    ['100 kg', false],
                    ['120 kg', false],
                    ['200 kg', false],
                ],
            ],
            [
                'name' => '[Board S4] A school computes final grades using Tests (30%), Projects (20%), and Finals (50%). Compare Student A (80, 90, 70) and Student B (70, 80, 82). Who gets the higher final grade and by how much?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Student A: 80×0.3 + 90×0.2 + 70×0.5 = 24 + 18 + 35 = 77%. Student B: 70×0.3 + 80×0.2 + 82×0.5 = 21 + 16 + 41 = 78%. Student B is higher by 1%.',
                'options' => [
                    ['Student B (78%) beats Student A (77%) by 1%', true],
                    ['Student A (78%) beats Student B (77%) by 1%', false],
                    ['Both tie at 77.5%', false],
                    ['Student B (80%) beats Student A (77%) by 3%', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain with numerical verification from Example 8 (Case 1 and Case 2) why a 100% stacked bar chart cannot be converted back into a regular stacked bar chart.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In Case 1 (Fatima total 210, Naveen total 120) and Case 2 (Fatima total 180, Naveen total 240), the percentages are identical (50/30/20 and 40/25/35), yet the actual flower counts are completely different.',
                'options' => [
                    ['Many different total counts produce the exact same 100% stacked bar chart.', true],
                    ['The percentages change every time totals are doubled.', false],
                    ['Regular stacked bar charts only use two categories.', false],
                    ['It actually CAN be converted back by adding 100.', false],
                ],
            ],
            [
                'name' => '[Board S4] A class has 3 sections: A (20 students, mean 65), B (30 students, mean 75), and C (50 students, mean 80). Find the combined mean of the entire class of 100 students.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(20×65 + 30×75 + 50×80)/100 = (1300 + 2250 + 4000)/100 = 7550/100 = 75.5.',
                'options' => [
                    ['75.5', true],
                    ['73.33', false],
                    ['76.0', false],
                    ['74.5', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Gold Purity in Varṇa, Śrīdharācārya): A jeweller melts 20 g of 12 varṇa gold with 30 g of 16 varṇa (pure) gold. What is the purity in varṇa of the combined alloy?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(20×12 + 30×16)/(20 + 30) = (240 + 480)/50 = 720/50 = 14.4 varṇa.',
                'options' => [
                    ['14.4 varṇa', true],
                    ['14.0 varṇa', false],
                    ['15.0 varṇa', false],
                    ['13.6 varṇa', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Cricket Bowler Totals, Ex Set 10.4 Q2): A bowler has 194 wickets at Home (62 Test, 100 ODI, 32 T20) and 292 wickets Overseas (172 Test, 49 ODI, 71 T20). What is the bowler’s career total and approximate share of Overseas wickets?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Career total = 194 + 292 = 486 wickets. Overseas share = (292/486) × 100 ≈ 60.1%.',
                'options' => [
                    ['486 wickets; ≈ 60.1% Overseas', true],
                    ['486 wickets; ≈ 39.9% Overseas', false],
                    ['476 wickets; ≈ 60.1% Overseas', false],
                    ['486 wickets; 50.0% Overseas', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Time Use: Paid vs Unpaid Work, Fig. 10.6): In the 2024 National Time Use Survey, Adults (25–59) spend 14% of a 24-hour day on Paid Work and 15% on Unpaid Work & Care. Approximately how many hours per day do Adults spend on BOTH combined?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Combined = 29% of 24 hours = 0.29 × 24 = 6.96 hours (≈ 7 hours).',
                'options' => [
                    ['≈ 7.0 hours (6.96 hrs)', true],
                    ['≈ 3.4 hours', false],
                    ['≈ 9.0 hours', false],
                    ['≈ 5.0 hours', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'How Quantities Combine: Understanding Data, Board Set-4', $questionsData);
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
