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

class Class10MathsChapter13StatisticsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 13: Statistics.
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
                'name' => '[Board S3] The upper limit of the median class for the distribution 0–5 (13), 5–10 (10), 10–15 (15), 15–20 (8), 20–25 (11) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total n = 57, n/2 = 28.5. cf: 13, 23, 38... Median class is 10–15, upper limit = 15.',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['20', false],
                    ['12.5', false],
                ],
            ],
            [
                'name' => '[Board S3] For a grouped distribution, the difference between upper limit of the modal class and lower limit of the median class when modal class is 20–30 and median class is 30–40 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 − 30 = 0.',
                'options' => [
                    ['0', true],
                    ['10', false],
                    ['20', false],
                    ['−10', false],
                ],
            ],
            [
                'name' => '[Board S3] If x̄ = 25, Σfᵢ = 40, and a = 20, then Σfᵢdᵢ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Σfᵢdᵢ = (x̄ − a) × Σfᵢ = (25 − 20) × 40 = 200.',
                'options' => [
                    ['200', true],
                    ['100', false],
                    ['−200', false],
                    ['250', false],
                ],
            ],
            [
                'name' => '[Board S3] For the class interval 250–350, the class mark is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(250 + 350) / 2 = 300.',
                'options' => [
                    ['300', true],
                    ['100', false],
                    ['275', false],
                    ['325', false],
                ],
            ],
            [
                'name' => '[Board S3] If the mean and median of a data are 24 and 26 respectively, then its empirical mode is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mode = 3(26) − 2(24) = 78 − 48 = 30.',
                'options' => [
                    ['30', true],
                    ['28', false],
                    ['22', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S3] The mode of ungrouped data 3, 5, 7, 5, 9, 3, 5, 2, 5, 8 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 occurs 4 times (maximum), so mode = 5.',
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['7', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] If a class has frequency 10 and the cumulative frequency before it is 18, the cumulative frequency of this class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 + 10 = 28.',
                'options' => [
                    ['28', true],
                    ['8', false],
                    ['18', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is NOT a measure of central tendency?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mean, median, and mode are measures of central tendency; range is not.',
                'options' => [
                    ['Range', true],
                    ['Mean', false],
                    ['Median', false],
                    ['Mode', false],
                ],
            ],
            [
                'name' => '[Board S3] In step-deviation method, if uᵢ = (xᵢ − 35) / 10 and ū = −0.5, then x̄ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x̄ = 35 + 10(−0.5) = 30.',
                'options' => [
                    ['30', true],
                    ['40', false],
                    ['34.5', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S3] In the distribution of inclusive classes 50–52, 53–55, 56–58, what is the class width after making them continuous?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Continuous class is 49.5–52.5, so width = 52.5 − 49.5 = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['2.5', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S3] If the mean of five numbers is 18 and one number is excluded, their mean becomes 16. The excluded number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sum of 5 numbers = 90. Sum of 4 numbers = 64. Excluded = 90 − 64 = 26.',
                'options' => [
                    ['26', true],
                    ['24', false],
                    ['20', false],
                    ['28', false],
                ],
            ],
            [
                'name' => '[Board S3] In a "less than" cumulative frequency table, the last entry always equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The final cumulative frequency equals total number of observations n.',
                'options' => [
                    ['Total frequency n', true],
                    ['Mean of the data', false],
                    ['n/2', false],
                    ['Maximum class frequency', false],
                ],
            ],
            [
                'name' => '[Board S3] For a symmetric distribution where Mean = 42, the values of Median and Mode are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In a symmetric distribution, Mean = Median = Mode = 42.',
                'options' => [
                    ['Median = 42, Mode = 42', true],
                    ['Median = 40, Mode = 44', false],
                    ['Median = 44, Mode = 40', false],
                    ['Median = 21, Mode = 21', false],
                ],
            ],
            [
                'name' => '[Board S3] If the class marks of consecutive equal-width classes are 15, 25, 35, 45, the class interval corresponding to class mark 25 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Width h = 10, so interval around 25 is 25 − 5 to 25 + 5 = 20–30.',
                'options' => [
                    ['20–30', true],
                    ['15–35', false],
                    ['25–35', false],
                    ['15–25', false],
                ],
            ],
            [
                'name' => '[Board S3] If 30 students have total marks 1800, then the mean mark per student is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1800 / 30 = 60.',
                'options' => [
                    ['60', true],
                    ['55', false],
                    ['65', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S3] When computing mode, if f₁ = f₀ = 15 and f₂ = 10, the value of Mode equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'f₁ − f₀ = 0, so Mode = l + 0 = l (lower limit of modal class).',
                'options' => [
                    ['l (lower limit of modal class)', true],
                    ['l + h', false],
                    ['l + h/2', false],
                    ['l − h', false],
                ],
            ],
            [
                'name' => '[Board S3] For the table of daily wages (100–120, 120–140, 140–160, 160–180, 180–200), the total number of classes is 5 and assumed mean chosen centrally is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Middle class is 140–160; its class mark is 150.',
                'options' => [
                    ['150', true],
                    ['140', false],
                    ['160', false],
                    ['130', false],
                ],
            ],
            [
                'name' => '[Board S3] The mean of the first 9 natural numbers is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mean of 1..9 = (1 + 9)/2 = 5.',
                'options' => [
                    ['5', true],
                    ['4.5', false],
                    ['5.5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The mode of a grouped distribution always lies inside the modal class. Reason (R): The formula adds a non-negative fraction of class width h (at most h) to the lower limit l of the modal class.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): In a "more than type" cumulative frequency table, the cumulative frequencies increase from top to bottom. Reason (R): Moving to higher lower-limits excludes observations from earlier classes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ("more than" cumulative frequencies decrease from top to bottom). R is true.',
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
                'name' => '[Board S3] Find the mean of the following distribution: xᵢ = 5, 10, 15, 20, 25 and fᵢ = 4, 6, 10, 6, 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Symmetric distribution around 15 → Σfᵢxᵢ = 20+60+150+120+100 = 450, Σfᵢ = 30 → x̄ = 15.',
                'options' => [
                    ['15', true],
                    ['14', false],
                    ['16', false],
                    ['12.5', false],
                ],
            ],
            [
                'name' => '[Board S3] If the assumed mean is a = 25, Σfᵢ = 20, and Σfᵢdᵢ = −40, find the mean.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x̄ = 25 + (−40/20) = 25 − 2 = 23.',
                'options' => [
                    ['23', true],
                    ['27', false],
                    ['21', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S3] For a modal class 20–30 with f₁ = 16, f₀ = 10, f₂ = 12, find the mode.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mode = 20 + [(16−10)/(32−10−12)]×10 = 20 + (6/10)×10 = 26.',
                'options' => [
                    ['26', true],
                    ['24', false],
                    ['25', false],
                    ['28', false],
                ],
            ],
            [
                'name' => '[Board S3] If n = 80, median class is 40–50, cf = 34, and f = 12, find the median.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'n/2 = 40. Median = 40 + [(40−34)/12]×10 = 40 + 5 = 45.',
                'options' => [
                    ['45', true],
                    ['44', false],
                    ['46', false],
                    ['42.5', false],
                ],
            ],
            [
                'name' => '[Board S3] If Mode = 38 and Median = 34, find the Mean using the empirical formula.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 Mean = 3(34) − 38 = 102 − 38 = 64 → Mean = 32.',
                'options' => [
                    ['32', true],
                    ['30', false],
                    ['36', false],
                    ['35', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find the mean marks of 40 students: 0–10 (4), 10–20 (6), 20–30 (10), 30–40 (12), 40–50 (8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'xᵢ: 5, 15, 25, 35, 45. Σfᵢxᵢ = 20+90+250+420+360 = 1140. x̄ = 1140/40 = 28.5.',
                'options' => [
                    ['28.5', true],
                    ['27.5', false],
                    ['29.5', false],
                    ['30.0', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the value of missing frequency p if the mean of the distribution is 19: xᵢ = 10 (5), 15 (10), 20 (p), 25 (8), 30 (2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Σfᵢ = 25 + p, Σfᵢxᵢ = 50 + 150 + 20p + 200 + 60 = 460 + 20p. 460 + 20p = 19(25 + p) = 475 + 19p → p = 15.',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['12', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the mode of the following distribution of daily profits (in ₹): 0–50 (8), 50–100 (12), 100–150 (20), 150–200 (16), 200–250 (4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class 100–150. l = 100, h = 50, f₁ = 20, f₀ = 12, f₂ = 16. Mode = 100 + (8/12)×50 = 133.33.',
                'options' => [
                    ['₹133.33', true],
                    ['₹125.00', false],
                    ['₹140.00', false],
                    ['₹130.50', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the median of the following data (n = 50): 0–20 (6), 20–40 (8), 40–60 (16), 60–80 (12), 80–100 (8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'n/2 = 25. cf: 6, 14, 30... Median class 40–60. Median = 40 + [(25−14)/16]×20 = 40 + 13.75 = 53.75.',
                'options' => [
                    ['53.75', true],
                    ['52.50', false],
                    ['55.00', false],
                    ['51.25', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert the less-than data into a frequency distribution and find the frequency of class 20–30: <10 (5), <20 (14), <30 (28), <40 (40), <50 (50).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Frequency of 20–30 = 28 − 14 = 14.',
                'options' => [
                    ['14', true],
                    ['28', false],
                    ['12', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] The mode of the following distribution is 36. Find missing frequency f if modal class is 30–40: 20–30 (8), 30–40 (f), 40–50 (10).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '36 = 30 + [(f − 8)/(2f − 18)]×10 → 6/10 = (f − 8)/(2f − 18) → 12f − 108 = 10f − 80 → 2f = 28 → f = 14.',
                'options' => [
                    ['14', true],
                    ['16', false],
                    ['12', false],
                    ['18', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Find the mean and mode of the weekly wages of 50 workers: 100–200 (5), 200–300 (10), 300–400 (20), 400–500 (10), 500–600 (5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Symmetric distribution centred at 300–400 → Mean = 350, Mode = 300 + (10/20)×100 = 350.',
                'options' => [
                    ['Mean = ₹350, Mode = ₹350', true],
                    ['Mean = ₹340, Mode = ₹350', false],
                    ['Mean = ₹350, Mode = ₹360', false],
                    ['Mean = ₹360, Mode = ₹340', false],
                ],
            ],
            [
                'name' => '[Board S3] The median of the following distribution is 32.5 and total frequency is 40: 0–10 (x), 10–20 (5), 20–30 (9), 30–40 (12), 40–50 (y), 50–60 (3), 60–70 (2). Find x and y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '31 + x + y = 40 → x + y = 9. Median class 30–40: 32.5 = 30 + [(20 − 14 − x)/12]×10 → 2.5 = (6 − x)×5/6 → 3 = 6 − x → x = 3, y = 6.',
                'options' => [
                    ['x = 3, y = 6', true],
                    ['x = 4, y = 5', false],
                    ['x = 2, y = 7', false],
                    ['x = 5, y = 4', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the mean using step-deviation method for 60 students: 0–20 (8), 20–40 (12), 40–60 (18), 60–80 (14), 80–100 (8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a = 50, h = 20. u: −2, −1, 0, 1, 2. Σfᵢuᵢ = −16 − 12 + 0 + 14 + 16 = 2. x̄ = 50 + (2/60)×20 = 50.67.',
                'options' => [
                    ['50.67', true],
                    ['49.33', false],
                    ['51.50', false],
                    ['48.75', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the median of the following inclusive distribution (n = 40): 1–10 (4), 11–20 (8), 21–30 (14), 31–40 (9), 41–50 (5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Continuous classes: 0.5–10.5, 10.5–20.5, 20.5–30.5... n/2 = 20. cf: 4, 12, 26... Median = 20.5 + [(20−12)/14]×10 = 20.5 + 5.71 = 26.21.',
                'options' => [
                    ['26.21', true],
                    ['25.50', false],
                    ['27.14', false],
                    ['24.86', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Library Reading Hours): Hours spent reading per week by 50 students: 0–4 (6), 4–8 (10), 8–12 (18), 12–16 (10), 16–20 (6). Find: (i) mean hours, (ii) mode hours.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Symmetric around 8–12: (i) Mean = 10 hours. (ii) Mode = 8 + [(18−10)/(36−10−10)]×4 = 8 + 2 = 10 hours.',
                'options' => [
                    ['(i) 10 hours, (ii) 10 hours', true],
                    ['(i) 10 hours, (ii) 11 hours', false],
                    ['(i) 9 hours, (ii) 10 hours', false],
                    ['(i) 12 hours, (ii) 10 hours', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (School Health Checkup): Heights of 60 students: 130–140 (8), 140–150 (14), 150–160 (20), 160–170 (12), 170–180 (6). Find: (i) median class, (ii) median height.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'n/2 = 30. cf: 8, 22, 42... (i) Median class 150–160. (ii) Median = 150 + [(30−22)/20]×10 = 154 cm.',
                'options' => [
                    ['(i) 150–160, (ii) 154 cm', true],
                    ['(i) 150–160, (ii) 156 cm', false],
                    ['(i) 140–150, (ii) 154 cm', false],
                    ['(i) 150–160, (ii) 152 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Cricket Tournament Runs): Runs scored by 40 batsmen: 0–20 (5), 20–40 (8), 40–60 (15), 60–80 (7), 80–100 (5). Find: (i) modal class, (ii) modal score.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Modal class 40–60 (freq 15). (ii) Mode = 40 + [(15−8)/(30−8−7)]×20 = 40 + (7/15)×20 = 49.33.',
                'options' => [
                    ['(i) 40–60, (ii) 49.33', true],
                    ['(i) 40–60, (ii) 48.00', false],
                    ['(i) 20–40, (ii) 49.33', false],
                    ['(i) 40–60, (ii) 51.25', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Statistics, Board Set-3', $questionsData);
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
