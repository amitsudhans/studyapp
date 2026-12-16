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

class Class10MathsChapter13StatisticsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 13: Statistics.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 13: Statistics',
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
                'name' => '[Board S1] In the direct method for finding the mean of grouped data, the formula for mean x̄ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: x̄ = Σfᵢxᵢ / Σfᵢ.',
                'options' => [
                    ['Σfᵢxᵢ / Σfᵢ', true],
                    ['Σfᵢdᵢ / Σfᵢ', false],
                    ['Σfᵢ / Σfᵢxᵢ', false],
                    ['a + Σfᵢxᵢ / Σfᵢ', false],
                ],
            ],
            [
                'name' => '[Board S1] The class mark (mid-point) of the class interval 10–25 (Table 13.2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Class mark = (10 + 25) / 2 = 35 / 2 = 17.5.',
                'options' => [
                    ['17.5', true],
                    ['15', false],
                    ['12.5', false],
                    ['18.5', false],
                ],
            ],
            [
                'name' => '[Board S1] In the assumed mean method, the deviation dᵢ is defined as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: dᵢ = xᵢ − a, where a is the assumed mean.',
                'options' => [
                    ['xᵢ − a', true],
                    ['a − xᵢ', false],
                    ['(xᵢ − a) / h', false],
                    ['xᵢ + a', false],
                ],
            ],
            [
                'name' => '[Board S1] In the step-deviation method, uᵢ is equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: uᵢ = (xᵢ − a) / h.',
                'options' => [
                    ['(xᵢ − a) / h', true],
                    ['(a − xᵢ) / h', false],
                    ['xᵢ − a', false],
                    ['h(xᵢ − a)', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is the empirical relationship between mean, median, and mode?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4 Remarks: 3 Median = Mode + 2 Mean.',
                'options' => [
                    ['3 Median = Mode + 2 Mean', true],
                    ['3 Mean = Mode + 2 Median', false],
                    ['3 Mode = Median + 2 Mean', false],
                    ['2 Median = Mode + 3 Mean', false],
                ],
            ],
            [
                'name' => '[Board S1] For grouped data, the class with the maximum frequency is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.3: The class having maximum frequency is the modal class.',
                'options' => [
                    ['Modal class', true],
                    ['Median class', false],
                    ['Mean class', false],
                    ['Cumulative class', false],
                ],
            ],
            [
                'name' => '[Board S1] In the formula Mode = l + [(f₁ − f₀) / (2f₁ − f₀ − f₂)] × h, what does f₀ denote?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.3: f₀ is the frequency of the class preceding the modal class.',
                'options' => [
                    ['Frequency of the class preceding the modal class', true],
                    ['Frequency of the modal class', false],
                    ['Frequency of the class succeeding the modal class', false],
                    ['Total frequency of the distribution', false],
                ],
            ],
            [
                'name' => '[Board S1] In the formula Median = l + [(n/2 − cf) / f] × h, what does cf represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: cf is the cumulative frequency of the class preceding the median class.',
                'options' => [
                    ['Cumulative frequency of the class preceding the median class', true],
                    ['Cumulative frequency of the median class', false],
                    ['Frequency of the median class', false],
                    ['Cumulative frequency of the last class', false],
                ],
            ],
            [
                'name' => '[Board S1] The mean of grouped data computed using Direct, Assumed Mean, and Step-deviation methods is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2 Remark: The result obtained by all three methods is always the same.',
                'options' => [
                    ['Always the same', true],
                    ['Largest by the Direct method', false],
                    ['Smallest by the Step-deviation method', false],
                    ['Dependent on the choice of assumed mean a', false],
                ],
            ],
            [
                'name' => '[Board S1] If Σfᵢ = 30 and Σfᵢxᵢ = 1860 (Table 13.3), the mean is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x̄ = 1860 / 30 = 62.',
                'options' => [
                    ['62', true],
                    ['59.3', false],
                    ['60', false],
                    ['64', false],
                ],
            ],
            [
                'name' => '[Board S1] In Table 13.12 (n = 53), n/2 = 26.5. If cumulative frequencies of 50–60 and 60–70 are 22 and 29 respectively, the median class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The class whose cumulative frequency is just greater than 26.5 is 60–70 (cf = 29).',
                'options' => [
                    ['60–70', true],
                    ['50–60', false],
                    ['70–80', false],
                    ['40–50', false],
                ],
            ],
            [
                'name' => '[Board S1] For a "less than type" cumulative frequency distribution, the points are plotted using:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: Less-than cumulative frequencies correspond to upper class limits.',
                'options' => [
                    ['Upper class limits', true],
                    ['Lower class limits', false],
                    ['Class marks', false],
                    ['Class sizes', false],
                ],
            ],
            [
                'name' => '[Board S1] For a "more than type" cumulative frequency distribution, the values used are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: More-than cumulative frequencies correspond to lower class limits.',
                'options' => [
                    ['Lower class limits', true],
                    ['Upper class limits', false],
                    ['Class marks', false],
                    ['Mid-values of frequencies', false],
                ],
            ],
            [
                'name' => '[Board S1] To apply the mode or median formula to the inclusive classes 118–126, 127–135, 136–144, the first continuous class becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex 13.3 Q4 Hint: Subtract 0.5 from lower limit and add 0.5 to upper limit → 117.5–126.5.',
                'options' => [
                    ['117.5–126.5', true],
                    ['118–127', false],
                    ['117–126', false],
                    ['118.5–126.5', false],
                ],
            ],
            [
                'name' => '[Board S1] The mode of the wickets taken in 10 matches: 2, 6, 4, 5, 0, 2, 1, 3, 2, 3 (Example 4) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 occurs 3 times (maximum frequency), so mode = 2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S1] If Mode = 12 and Mean = 15, then using the empirical relationship, Median is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 Median = 12 + 2(15) = 42 → Median = 14.',
                'options' => [
                    ['14', true],
                    ['13.5', false],
                    ['13', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S1] Which measure of central tendency is best suited to find the most popular item in greatest demand?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: Mode identifies the most frequent/popular observation.',
                'options' => [
                    ['Mode', true],
                    ['Mean', false],
                    ['Median', false],
                    ['Range', false],
                ],
            ],
            [
                'name' => '[Board S1] The cumulative frequency curve is also called an:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.1: Cumulative frequency curves are called ogives.',
                'options' => [
                    ['Ogive', true],
                    ['Histogram', false],
                    ['Frequency polygon', false],
                    ['Bar graph', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The mean of grouped data depends on the choice of assumed mean a. Reason (R): In x̄ = a + Σfᵢdᵢ / Σfᵢ, changing a shifts every dᵢ = xᵢ − a equally so a + d̄ stays constant.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (mean does not depend on a). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): For calculating mode and median of grouped data, class intervals must be continuous. Reason (R): The formulae assume no gap between the upper limit of one class and the lower limit of the next.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R is the correct explanation of A (Note to the Reader, p. 201).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] In a grouped distribution, a = 47.5, Σfᵢdᵢ = 435, and Σfᵢ = 30 (Table 13.4). Find the mean x̄.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x̄ = 47.5 + 435/30 = 47.5 + 14.5 = 62.',
                'options' => [
                    ['62', true],
                    ['60.5', false],
                    ['61.5', false],
                    ['58', false],
                ],
            ],
            [
                'name' => '[Board S1] For the step-deviation table with a = 50, h = 10, Σfᵢuᵢ = −36, and Σfᵢ = 35 (Table 13.7), find the mean.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x̄ = 50 + (−36/35) × 10 = 50 − 10.29 = 39.71.',
                'options' => [
                    ['39.71', true],
                    ['40.71', false],
                    ['38.50', false],
                    ['60.29', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the mean number of plants per house (Ex 13.1 Q1): 0–2 (1), 2–4 (2), 4–6 (1), 6–8 (5), 8–10 (6), 10–12 (2), 12–14 (3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Class marks: 1, 3, 5, 7, 9, 11, 13. Σfᵢxᵢ = 1 + 6 + 5 + 35 + 54 + 22 + 39 = 162. Σfᵢ = 20. x̄ = 162/20 = 8.1.',
                'options' => [
                    ['8.1', true],
                    ['7.8', false],
                    ['8.5', false],
                    ['7.9', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the mode of Example 5 (Family size vs families): 1–3 (7), 3–5 (8), 5–7 (2), 7–9 (2), 9–11 (1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Modal class = 3–5. l = 3, h = 2, f₁ = 8, f₀ = 7, f₂ = 2. Mode = 3 + (1/7) × 2 = 3.286.',
                'options' => [
                    ['3.286', true],
                    ['3.500', false],
                    ['3.143', false],
                    ['3.750', false],
                ],
            ],
            [
                'name' => '[Board S1] If Mean = 28 and Median = 30, find the Mode using the empirical relation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mode = 3 Median − 2 Mean = 3(30) − 2(28) = 90 − 56 = 34.',
                'options' => [
                    ['34', true],
                    ['32', false],
                    ['36', false],
                    ['26', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find the mean marks from ungrouped data (Example 1, Table 13.1): Σfᵢ = 30 and Σfᵢxᵢ = 1779.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x̄ = Σfᵢxᵢ / Σfᵢ = 1779 / 30 = 59.3.',
                'options' => [
                    ['59.3', true],
                    ['62.0', false],
                    ['58.7', false],
                    ['60.3', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the mode of Table 13.3 (Example 6): 10–25 (2), 25–40 (3), 40–55 (7), 55–70 (6), 70–85 (6), 85–100 (6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class = 40–55. l = 40, h = 15, f₁ = 7, f₀ = 3, f₂ = 6. Mode = 40 + (4/5) × 15 = 52.',
                'options' => [
                    ['52', true],
                    ['50', false],
                    ['54', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S1] The daily pocket allowance mean is ₹18 (Ex 13.1 Q3): 11–13 (7), 13–15 (6), 15–17 (9), 17–19 (13), 19–21 (f), 21–23 (5), 23–25 (4). Find missing frequency f.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'With a = 18, h = 2: Σfᵢ = 44 + f, Σfᵢdᵢ = −42 − 24 − 18 + 0 + 2f + 20 + 24 = 2f − 40. Since mean = 18, 2f − 40 = 0 → f = 20.',
                'options' => [
                    ['20', true],
                    ['18', false],
                    ['22', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S1] Determine the modal lifetime of 225 electrical components (Ex 13.2 Q2): 0–20 (10), 20–40 (35), 40–60 (52), 60–80 (61), 80–100 (38), 100–120 (29).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class = 60–80. l = 60, h = 20, f₁ = 61, f₀ = 52, f₂ = 38. Mode = 60 + (9/32) × 20 = 60 + 5.625 = 65.625 hours.',
                'options' => [
                    ['65.625 hours', true],
                    ['64.500 hours', false],
                    ['66.250 hours', false],
                    ['68.000 hours', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the mean daily expenditure on food of 25 households (Ex 13.1 Q6): 100–150 (4), 150–200 (5), 200–250 (12), 250–300 (2), 300–350 (2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Class marks: 125, 175, 225, 275, 325. With a = 225, h = 50: u = −2, −1, 0, 1, 2. Σfᵢuᵢ = −8 − 5 + 0 + 2 + 4 = −7. x̄ = 225 + (−7/25)×50 = 225 − 14 = ₹211.',
                'options' => [
                    ['₹211', true],
                    ['₹215', false],
                    ['₹209', false],
                    ['₹218', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the median weight of 30 students (Ex 13.3 Q7): 40–45 (2), 45–50 (3), 50–55 (8), 55–60 (6), 60–65 (6), 65–70 (3), 70–75 (2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'n/2 = 15. cf: 2, 5, 13, 19... Median class = 55–60. l = 55, cf = 13, f = 6, h = 5. Median = 55 + (2/6)×5 = 56.67 kg.',
                'options' => [
                    ['56.67 kg', true],
                    ['55.83 kg', false],
                    ['57.50 kg', false],
                    ['56.25 kg', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Find the mean number of wickets taken by 45 bowlers (Example 3): 20–60 (7), 60–100 (5), 100–150 (16), 150–250 (12), 250–350 (2), 350–450 (3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Taking a = 200, h = 20: Σfᵢuᵢ = −106, Σfᵢ = 45. x̄ = 200 + 20(−106/45) = 200 − 47.11 = 152.89.',
                'options' => [
                    ['152.89', true],
                    ['148.50', false],
                    ['156.22', false],
                    ['160.11', false],
                ],
            ],
            [
                'name' => '[Board S1] The median of the distribution is 525 and total frequency n = 100 (Example 8): 0–100 (2), 100–200 (5), 200–300 (x), 300–400 (12), 400–500 (17), 500–600 (20), 600–700 (y), 700–800 (9), 800–900 (7), 900–1000 (4). Find x and y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '76 + x + y = 100 → x + y = 24. Median class 500–600: 525 = 500 + [(50 − 36 − x)/20]×100 → 25 = 70 − 5x → x = 9, y = 15.',
                'options' => [
                    ['x = 9, y = 15', true],
                    ['x = 10, y = 14', false],
                    ['x = 8, y = 16', false],
                    ['x = 11, y = 13', false],
                ],
            ],
            [
                'name' => '[Board S1] The median of the distribution is 28.5 and total frequency is 60 (Ex 13.3 Q2): 0–10 (5), 10–20 (x), 20–30 (20), 30–40 (15), 40–50 (y), 50–60 (5). Find x and y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '45 + x + y = 60 → x + y = 15. Median class 20–30: 28.5 = 20 + [(30 − 5 − x)/20]×10 → 8.5 = (25 − x)/2 → 17 = 25 − x → x = 8, y = 7.',
                'options' => [
                    ['x = 8, y = 7', true],
                    ['x = 7, y = 8', false],
                    ['x = 9, y = 6', false],
                    ['x = 6, y = 9', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the median height of 51 girls of Class X from the less-than distribution (Example 7): <140 (4), <145 (11), <150 (29), <155 (40), <160 (46), <165 (51).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'n/2 = 25.5. Median class 145–150: l = 145, cf = 11, f = 18, h = 5. Median = 145 + (14.5/18)×5 = 145 + 4.03 = 149.03 cm.',
                'options' => [
                    ['149.03 cm', true],
                    ['148.50 cm', false],
                    ['150.12 cm', false],
                    ['147.85 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Monthly Electricity Consumption, Ex 13.3 Q1): For 68 consumers: 65–85 (4), 85–105 (5), 105–125 (13), 125–145 (20), 145–165 (14), 165–185 (8), 185–205 (4). Find: (i) median class, (ii) median consumption.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'n/2 = 34. cf: 4, 9, 22, 42... (i) Median class 125–145. (ii) Median = 125 + [(34 − 22)/20]×20 = 137 units.',
                'options' => [
                    ['(i) 125–145, (ii) 137 units', true],
                    ['(i) 125–145, (ii) 135 units', false],
                    ['(i) 145–165, (ii) 137 units', false],
                    ['(i) 125–145, (ii) 140 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Leaves Length Survey, Ex 13.3 Q4): 40 leaves measured to nearest mm: 118–126 (3), 127–135 (5), 136–144 (9), 145–153 (12), 154–162 (5), 163–171 (4), 172–180 (2). Find: (i) continuous median class, (ii) median length.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'n/2 = 20. cf: 3, 8, 17, 29... (i) Continuous median class 144.5–153.5. (ii) Median = 144.5 + [(20 − 17)/12]×9 = 144.5 + 2.25 = 146.75 mm.',
                'options' => [
                    ['(i) 144.5–153.5, (ii) 146.75 mm', true],
                    ['(i) 145–153, (ii) 147.25 mm', false],
                    ['(i) 144.5–153.5, (ii) 147.50 mm', false],
                    ['(i) 135.5–144.5, (ii) 146.75 mm', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Daily Wages of Factory Workers, Ex 13.1 Q2): 50 workers have daily wages: 500–520 (12), 520–540 (14), 540–560 (8), 560–580 (6), 580–600 (10). Find: (i) class mark of central class 540–560, (ii) mean daily wage.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) a = 550. (ii) h = 20, u = −2, −1, 0, 1, 2. Σfᵢuᵢ = −24 − 14 + 0 + 6 + 20 = −12. x̄ = 550 + (−12/50)×20 = 550 − 4.8 = ₹545.20.',
                'options' => [
                    ['(i) 550, (ii) ₹545.20', true],
                    ['(i) 550, (ii) ₹544.80', false],
                    ['(i) 540, (ii) ₹545.20', false],
                    ['(i) 550, (ii) ₹554.80', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Statistics, Board Set-1', $questionsData);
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
