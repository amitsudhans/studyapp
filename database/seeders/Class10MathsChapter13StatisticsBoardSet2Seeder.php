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

class Class10MathsChapter13StatisticsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 13: Statistics.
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
                'name' => '[Board S2] The class mark of the interval 45–55 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(45 + 55) / 2 = 50.',
                'options' => [
                    ['50', true],
                    ['48', false],
                    ['52', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S2] In the formula x̄ = a + h × (Σfᵢuᵢ / Σfᵢ), the symbol h denotes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: h is the class size (or a suitable common divisor of dᵢ).',
                'options' => [
                    ['Class size (or common factor of deviations)', true],
                    ['Assumed mean', false],
                    ['Cumulative frequency', false],
                    ['Lower limit of modal class', false],
                ],
            ],
            [
                'name' => '[Board S2] Which measure of central tendency is affected most by extreme values?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: Extreme values affect the mean directly.',
                'options' => [
                    ['Mean', true],
                    ['Median', false],
                    ['Mode', false],
                    ['All equally', false],
                ],
            ],
            [
                'name' => '[Board S2] For finding the typical wage of workers when extreme salaries exist, which measure is preferred?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: Median is preferred as a "typical" observation when extreme values exist.',
                'options' => [
                    ['Median', true],
                    ['Mean', false],
                    ['Mode', false],
                    ['Upper limit', false],
                ],
            ],
            [
                'name' => '[Board S2] In a hospital data table (Ex 13.2 Q1), ages 35–45 have the highest frequency 23. The lower limit l of the modal class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Modal class = 35–45, so l = 35.',
                'options' => [
                    ['35', true],
                    ['45', false],
                    ['40', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S2] If Mean = 20 and Mode = 26, then Median is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 Median = 26 + 2(20) = 66 → Median = 22.',
                'options' => [
                    ['22', true],
                    ['23', false],
                    ['24', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S2] When converting Table 13.12 (total 53 students) into a "more than or equal to" distribution, the frequency for "more than or equal to 0" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table 13.14: All 53 students scored ≥ 0.',
                'options' => [
                    ['53', true],
                    ['0', false],
                    ['5', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S2] In Table 13.11 (n = 100), the median of ungrouped data is the average of which two observations?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: For even n = 100, average of n/2 = 50th and (n/2 + 1) = 51st observations.',
                'options' => [
                    ['50th and 51st', true],
                    ['49th and 50th', false],
                    ['51st and 52nd', false],
                    ['25th and 75th', false],
                ],
            ],
            [
                'name' => '[Board S2] If a student scored exactly 40 marks, which class interval in 25–40 and 40–55 is it counted in?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: Upper limit is excluded; 40 belongs to 40–55.',
                'options' => [
                    ['40–55', true],
                    ['25–40', false],
                    ['Both classes', false],
                    ['Neither class', false],
                ],
            ],
            [
                'name' => '[Board S2] For the distribution 1–4 (6), 4–7 (30), 7–10 (40), 10–13 (16), 13–16 (4), 16–19 (4), the modal class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Maximum frequency is 40, corresponding to 7–10.',
                'options' => [
                    ['7–10', true],
                    ['4–7', false],
                    ['10–13', false],
                    ['16–19', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 13.2 Q5 (Runs scored), the class size h for 4000–5000 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5000 − 4000 = 1000.',
                'options' => [
                    ['1000', true],
                    ['500', false],
                    ['4500', false],
                    ['2000', false],
                ],
            ],
            [
                'name' => '[Board S2] If Σfᵢ = 40 and x̄ = 12, then Σfᵢxᵢ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Σfᵢxᵢ = 40 × 12 = 480.',
                'options' => [
                    ['480', true],
                    ['52', false],
                    ['360', false],
                    ['240', false],
                ],
            ],
            [
                'name' => '[Board S2] The assumed mean d̄ = Σfᵢdᵢ / Σfᵢ is equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: d̄ = x̄ − a.',
                'options' => [
                    ['x̄ − a', true],
                    ['a − x̄', false],
                    ['x̄ + a', false],
                    ['x̄ / a', false],
                ],
            ],
            [
                'name' => '[Board S2] For the cumulative frequencies 4, 11, 29, 40, 46, 51, the frequency of the third class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '29 − 11 = 18.',
                'options' => [
                    ['18', true],
                    ['29', false],
                    ['11', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] In a grouped distribution, if the first class is 0–10 with frequency 5, its cumulative frequency is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For the first class, cf equals its frequency = 5.',
                'options' => [
                    ['5', true],
                    ['0', false],
                    ['10', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] If Mean = 18 and Median = 18, then Mode is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mode = 3(18) − 2(18) = 18.',
                'options' => [
                    ['18', true],
                    ['0', false],
                    ['36', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S2] When constructing an ogive, the scale on the two axes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Note to the Reader, p. 201: Scale may not be the same on both axes.',
                'options' => [
                    ['May not be the same', true],
                    ['Must always be equal', false],
                    ['Must both start from 100', false],
                    ['Must use logarithmic units', false],
                ],
            ],
            [
                'name' => '[Board S2] If the frequency of a class is doubled while all other terms remain the same, the cumulative frequency of that class:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It increases by the original frequency of that class.',
                'options' => [
                    ['Increases by the original frequency of that class', true],
                    ['Always doubles', false],
                    ['Remains unchanged', false],
                    ['Becomes zero', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The class mark of a class interval represents all observations in that class when computing the mean of grouped data. Reason (R): It is assumed that the frequency of each class is centred around its mid-point.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 13.2).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): In Example 1, the mean of ungrouped data (59.3) and grouped data (62) are always identical. Reason (R): Grouping assumes frequencies are centred at class mid-points, giving an approximate mean.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (59.3 ≠ 62). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Find the mode of the data: 5, 7, 3, 7, 9, 2, 7, 3, 5, 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 occurs 4 times (maximum), so Mode = 7.',
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] In a grouped data, a = 150, h = 20, Σfᵢ = 50, and Σfᵢuᵢ = 15. Find the mean.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x̄ = 150 + 20 × (15/50) = 150 + 6 = 156.',
                'options' => [
                    ['156', true],
                    ['153', false],
                    ['160', false],
                    ['144', false],
                ],
            ],
            [
                'name' => '[Board S2] Convert the "less than" table to ordinary frequency of 145–150: <140 (4), <145 (11), <150 (29).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '29 − 11 = 18.',
                'options' => [
                    ['18', true],
                    ['29', false],
                    ['11', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S2] Using Table 13.12 (l = 60, n/2 = 26.5, cf = 22, f = 7, h = 10), compute the median.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '60 + (4.5/7)×10 = 60 + 6.43 = 66.43 (or 66.4).',
                'options' => [
                    ['66.4', true],
                    ['65.2', false],
                    ['67.5', false],
                    ['64.5', false],
                ],
            ],
            [
                'name' => '[Board S2] If 3 Median − Mode = 54, find the Mean.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 Mean = 3 Median − Mode = 54 → Mean = 27.',
                'options' => [
                    ['27', true],
                    ['18', false],
                    ['36', false],
                    ['54', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Find the mean literacy rate of 35 cities (Ex 13.1 Q9): 45–55 (3), 55–65 (10), 65–75 (11), 75–85 (8), 85–95 (3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 70, h = 10. u: −2, −1, 0, 1, 2. Σfᵢuᵢ = −6 − 10 + 0 + 8 + 6 = −2. x̄ = 70 + (−2/35)×10 = 69.43%.',
                'options' => [
                    ['69.43%', true],
                    ['70.57%', false],
                    ['68.25%', false],
                    ['71.15%', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the mode of runs scored by top batsmen (Ex 13.2 Q5): 3000–4000 (4), 4000–5000 (18), 5000–6000 (9), 6000–7000 (7), 7000–8000 (6), 8000–9000 (3), 9000–10000 (1), 10000–11000 (1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class 4000–5000. l = 4000, h = 1000, f₁ = 18, f₀ = 4, f₂ = 9. Mode = 4000 + (14/23)×1000 = 4608.7.',
                'options' => [
                    ['4608.7', true],
                    ['4520.5', false],
                    ['4708.3', false],
                    ['4480.2', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the mode of cars passing a road spot in 100 periods (Ex 13.2 Q6): 0–10 (7), 10–20 (14), 20–30 (13), 30–40 (12), 40–50 (20), 50–60 (11), 60–70 (15), 70–80 (8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class 40–50. l = 40, h = 10, f₁ = 20, f₀ = 12, f₂ = 11. Mode = 40 + (8/17)×10 = 44.7.',
                'options' => [
                    ['44.7', true],
                    ['45.2', false],
                    ['43.8', false],
                    ['46.1', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the mean concentration of SO₂ in air for 30 localities (Ex 13.1 Q7): 0.00–0.04 (4), 0.04–0.08 (9), 0.08–0.12 (9), 0.12–0.16 (2), 0.16–0.20 (4), 0.20–0.24 (2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Class marks: 0.02, 0.06, 0.10, 0.14, 0.18, 0.22. Σfᵢxᵢ = 0.08 + 0.54 + 0.90 + 0.28 + 0.72 + 0.44 = 2.96. x̄ = 2.96/30 = 0.099 ppm.',
                'options' => [
                    ['0.099 ppm', true],
                    ['0.105 ppm', false],
                    ['0.089 ppm', false],
                    ['0.112 ppm', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the mean heartbeats per minute of 30 women (Ex 13.1 Q4): 65–68 (2), 68–71 (4), 71–74 (3), 74–77 (8), 77–80 (7), 80–83 (4), 83–86 (2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 75.5, h = 3. u: −3, −2, −1, 0, 1, 2, 3. Σfᵢuᵢ = −6 − 8 − 3 + 0 + 7 + 8 + 6 = 4. x̄ = 75.5 + (4/30)×3 = 75.9.',
                'options' => [
                    ['75.9', true],
                    ['75.1', false],
                    ['76.2', false],
                    ['74.8', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the median lifetime of 400 neon lamps (Ex 13.3 Q5): 1500–2000 (14), 2000–2500 (56), 2500–3000 (60), 3000–3500 (86), 3500–4000 (74), 4000–4500 (62), 4500–5000 (48).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'n/2 = 200. cf: 14, 70, 130, 216... Median class 3000–3500. Median = 3000 + [(200 − 130)/86]×500 = 3000 + 406.98 = 3406.98 hours.',
                'options' => [
                    ['3406.98 hours', true],
                    ['3380.50 hours', false],
                    ['3450.25 hours', false],
                    ['3350.00 hours', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] For ages of 80 hospital patients (Ex 13.2 Q1): 5–15 (6), 15–25 (11), 25–35 (21), 35–45 (23), 45–55 (14), 55–65 (5). Find both mode and mean.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mode: 35 + [(23−21)/(46−21−14)]×10 = 35 + 20/11 = 36.82 years. Mean: Σfᵢxᵢ = 60+220+630+920+700+300 = 2830 → 2830/80 = 35.375 years.',
                'options' => [
                    ['Mode = 36.8 years, Mean = 35.37 years', true],
                    ['Mode = 35.8 years, Mean = 36.37 years', false],
                    ['Mode = 37.2 years, Mean = 34.50 years', false],
                    ['Mode = 36.0 years, Mean = 35.00 years', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the median age of 100 policy holders (Ex 13.3 Q3): <20 (2), <25 (6), <30 (24), <35 (45), <40 (78), <45 (89), <50 (92), <55 (98), <60 (100).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'n/2 = 50. Median class 35–40: l = 35, cf = 45, f = 78 − 45 = 33, h = 5. Median = 35 + (5/33)×5 = 35.76 years.',
                'options' => [
                    ['35.76 years', true],
                    ['36.25 years', false],
                    ['35.25 years', false],
                    ['34.80 years', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the mean number of days a student was absent (Ex 13.1 Q8, 40 students): 0–6 (11), 6–10 (10), 10–14 (7), 14–20 (4), 20–28 (4), 28–38 (3), 38–40 (1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Class marks: 3, 8, 12, 17, 24, 33, 39. Σfᵢxᵢ = 33 + 80 + 84 + 68 + 96 + 99 + 39 = 499. x̄ = 499/40 = 12.475 ≈ 12.48 days.',
                'options' => [
                    ['12.48 days', true],
                    ['11.85 days', false],
                    ['13.10 days', false],
                    ['12.00 days', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the mean number of mangoes in 400 boxes (Ex 13.1 Q5): 50–52 (15), 53–55 (110), 56–58 (135), 59–61 (115), 62–64 (25).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Class marks: 51, 54, 57, 60, 63. a = 57, h = 3. Σfᵢuᵢ = −30 − 110 + 0 + 115 + 50 = 25. x̄ = 57 + (25/400)×3 = 57 + 0.1875 = 57.19.',
                'options' => [
                    ['57.19', true],
                    ['56.81', false],
                    ['57.50', false],
                    ['58.12', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Monthly Household Expenditure, Ex 13.2 Q3 — 200 families): 1000–1500 (24), 1500–2000 (40), 2000–2500 (33), 2500–3000 (28), 3000–3500 (30), 3500–4000 (22), 4000–4500 (16), 4500–5000 (7). Find: (i) modal class, (ii) modal expenditure.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Modal class 1500–2000 (max freq 40). (ii) Mode = 1500 + [(40−24)/(80−24−33)]×500 = 1500 + (16/23)×500 = ₹1847.83.',
                'options' => [
                    ['(i) 1500–2000, (ii) ₹1847.83', true],
                    ['(i) 1500–2000, (ii) ₹1795.50', false],
                    ['(i) 2000–2500, (ii) ₹1847.83', false],
                    ['(i) 1500–2000, (ii) ₹1900.25', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Telephone Directory Surnames, Ex 13.3 Q6 — 100 surnames): 1–4 (6), 4–7 (30), 7–10 (40), 10–13 (16), 13–16 (4), 16–19 (4). Find: (i) median number of letters, (ii) modal size.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Median = 7 + [(50−36)/40]×3 = 8.05. (ii) Mode = 7 + [(40−30)/(80−30−16)]×3 = 7 + 30/34 = 7.88.',
                'options' => [
                    ['(i) 8.05, (ii) 7.88', true],
                    ['(i) 8.32, (ii) 7.88', false],
                    ['(i) 8.05, (ii) 8.12', false],
                    ['(i) 7.88, (ii) 8.05', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Rural Female Teachers, Example 2 — 35 States/UTs): 15–25 (6), 25–35 (11), 35–45 (7), 45–55 (4), 55–65 (4), 65–75 (2), 75–85 (1). Find: (i) mean percentage, (ii) modal percentage.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Mean = 1390/35 = 39.71%. (ii) Modal class 25–35: Mode = 25 + [(11−6)/(22−6−7)]×10 = 25 + 50/9 = 30.56%.',
                'options' => [
                    ['(i) 39.71%, (ii) 30.56%', true],
                    ['(i) 39.71%, (ii) 32.15%', false],
                    ['(i) 40.25%, (ii) 30.56%', false],
                    ['(i) 38.50%, (ii) 29.80%', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Statistics, Board Set-2', $questionsData);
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
