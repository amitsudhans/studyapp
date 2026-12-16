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

class Class10MathsChapter13StatisticsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 13: Statistics.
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
                'name' => '[Board S5] The Greek letter Σ used in the mean formula represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: Σ (capital sigma) denotes summation.',
                'options' => [
                    ['Summation', true],
                    ['Product', false],
                    ['Difference', false],
                    ['Division', false],
                ],
            ],
            [
                'name' => '[Board S5] The class mark of the class interval 35–45 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(35 + 45) / 2 = 40.',
                'options' => [
                    ['40', true],
                    ['38', false],
                    ['42', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S5] If Mean = 10 and Median = 12, then Mode is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mode = 3(12) − 2(10) = 16.',
                'options' => [
                    ['16', true],
                    ['14', false],
                    ['18', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S5] If Mode = 20 and Mean = 14, then Median is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 Median = 20 + 2(14) = 48 → Median = 16.',
                'options' => [
                    ['16', true],
                    ['17', false],
                    ['15', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S5] For the distribution 0–10 (5), 10–20 (12), 20–30 (18), 30–40 (10), 40–50 (5), the sum of frequencies n is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 + 12 + 18 + 10 + 5 = 50.',
                'options' => [
                    ['50', true],
                    ['45', false],
                    ['55', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S5] In the same distribution 0–10 (5), 10–20 (12), 20–30 (18), 30–40 (10), 40–50 (5), the modal class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Maximum frequency is 18 in class 20–30.',
                'options' => [
                    ['20–30', true],
                    ['10–20', false],
                    ['30–40', false],
                    ['40–50', false],
                ],
            ],
            [
                'name' => '[Board S5] The mean of first 5 even natural numbers is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2 + 4 + 6 + 8 + 10) / 5 = 6.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] If x̄ = 45, Σfᵢ = 20, then Σfᵢxᵢ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 × 20 = 900.',
                'options' => [
                    ['900', true],
                    ['450', false],
                    ['65', false],
                    ['920', false],
                ],
            ],
            [
                'name' => '[Board S5] For the inclusive class 16–20 followed by 21–25, the continuous upper limit of 16–20 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 + 0.5 = 20.5.',
                'options' => [
                    ['20.5', true],
                    ['20', false],
                    ['21', false],
                    ['19.5', false],
                ],
            ],
            [
                'name' => '[Board S5] If the median of 6, 8, x, 12, 14 is 10, then x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Middle observation x = 10.',
                'options' => [
                    ['10', true],
                    ['9', false],
                    ['11', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] In the assumed mean formula, d̄ = Σfᵢdᵢ / Σfᵢ is known as the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2: Mean of the deviations.',
                'options' => [
                    ['Mean of the deviations', true],
                    ['Modal deviation', false],
                    ['Median frequency', false],
                    ['Class width', false],
                ],
            ],
            [
                'name' => '[Board S5] For the frequency distribution: <10 (3), <20 (10), <30 (22), <40 (30), the frequency of 30–40 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 − 22 = 8.',
                'options' => [
                    ['8', true],
                    ['12', false],
                    ['22', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S5] If f₁ = 15, f₀ = 9, f₂ = 11, then the denominator 2f₁ − f₀ − f₂ in the mode formula is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 − 9 − 11 = 10.',
                'options' => [
                    ['10', true],
                    ['6', false],
                    ['15', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S5] When drawing a less-than ogive, which axis represents cumulative frequency?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Cumulative frequency is plotted on the y-axis (vertical axis).',
                'options' => [
                    ['y-axis (vertical axis)', true],
                    ['x-axis (horizontal axis)', false],
                    ['Origin only', false],
                    ['Negative x-axis', false],
                ],
            ],
            [
                'name' => '[Board S5] If a = 50 and Σfᵢdᵢ / Σfᵢ = −6, then x̄ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 + (−6) = 44.',
                'options' => [
                    ['44', true],
                    ['56', false],
                    ['40', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S5] Which measure divides an ordered dataset into two equal halves?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.4: Median.',
                'options' => [
                    ['Median', true],
                    ['Mean', false],
                    ['Mode', false],
                    ['Class mark', false],
                ],
            ],
            [
                'name' => '[Board S5] The mean of 5 numbers is 20. If each number is multiplied by 2, the new mean is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 × 2 = 40.',
                'options' => [
                    ['40', true],
                    ['22', false],
                    ['20', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S5] For the data 2, 3, 2, 4, 5, 2, 3, 4, 2, the frequency of the mode is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mode is 2, and it occurs 4 times.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The median of grouped data is always greater than the mean. Reason (R): Depending on the distribution, mode, median, and mean can satisfy any order.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (e.g., symmetric distributions have Mean = Median = Mode). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): The assumed mean method and step-deviation method are simplified forms of the direct method. Reason (R): Shifting by a and scaling by h reduce large numerical products without changing the final mean.',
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

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the mean of the first 6 multiples of 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Multiples: 5, 10, 15, 20, 25, 30. Mean = (5 + 30)/2 = 17.5.',
                'options' => [
                    ['17.5', true],
                    ['15', false],
                    ['20', false],
                    ['16.5', false],
                ],
            ],
            [
                'name' => '[Board S5] If the empirical mode is 44 and mean is 38, find the median.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 Median = 44 + 2(38) = 120 → Median = 40.',
                'options' => [
                    ['40', true],
                    ['41', false],
                    ['39', false],
                    ['42', false],
                ],
            ],
            [
                'name' => '[Board S5] If Σfᵢ = 30, a = 60, h = 20, and Σfᵢuᵢ = 9, find the mean.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x̄ = 60 + 20(9/30) = 60 + 6 = 66.',
                'options' => [
                    ['66', true],
                    ['63', false],
                    ['69', false],
                    ['54', false],
                ],
            ],
            [
                'name' => '[Board S5] For a median class 30–40 with n = 50, cf = 19, and f = 12, find the median.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'n/2 = 25. Median = 30 + [(25−19)/12]×10 = 30 + 5 = 35.',
                'options' => [
                    ['35', true],
                    ['34', false],
                    ['36', false],
                    ['32.5', false],
                ],
            ],
            [
                'name' => '[Board S5] For a modal class 10–20 with f₁ = 18, f₀ = 10, f₂ = 14, find the mode.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mode = 10 + [(18−10)/(36−10−14)]×10 = 10 + (8/12)×10 = 16.67.',
                'options' => [
                    ['16.67', true],
                    ['15.50', false],
                    ['17.25', false],
                    ['14.00', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find the mean of the distribution (n = 40): 0–10 (5), 10–20 (8), 20–30 (14), 30–40 (8), 40–50 (5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Symmetric about 20–30 → Mean = 25.',
                'options' => [
                    ['25', true],
                    ['24', false],
                    ['26', false],
                    ['27.5', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the missing frequency k if the mean of the data is 18: xᵢ = 10 (6), 15 (8), 20 (k), 25 (4), 30 (2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Σfᵢ = 20 + k, Σfᵢxᵢ = 60 + 120 + 20k + 100 + 60 = 340 + 20k. 340 + 20k = 18(20 + k) = 360 + 18k → 2k = 20 → k = 10.',
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['12', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the mode of the distribution of marks of 60 students: 0–15 (6), 15–30 (14), 30–45 (22), 45–60 (12), 60–75 (6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class 30–45. Mode = 30 + [(22−14)/(44−14−12)]×15 = 30 + (8/18)×15 = 36.67.',
                'options' => [
                    ['36.67', true],
                    ['35.00', false],
                    ['38.25', false],
                    ['34.50', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the median of the distribution (n = 80): 0–20 (10), 20–40 (16), 40–60 (24), 60–80 (18), 80–100 (12).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'n/2 = 40. cf: 10, 26, 50... Median class 40–60. Median = 40 + [(40−26)/24]×20 = 40 + 11.67 = 51.67.',
                'options' => [
                    ['51.67', true],
                    ['50.00', false],
                    ['53.33', false],
                    ['48.50', false],
                ],
            ],
            [
                'name' => '[Board S5] In a distribution, the mode is 26. If modal class is 20–30, f₀ = 6, f₂ = 8, find modal frequency f₁.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '26 = 20 + [(f₁ − 6) / (2f₁ − 14)] × 10 → 0.6(2f₁ − 14) = f₁ − 6 → 1.2f₁ − 8.4 = f₁ − 6 → 0.2f₁ = 2.4 → f₁ = 12.',
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['14', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the mean daily income of 50 workers using step-deviation: 100–120 (12), 120–140 (14), 140–160 (8), 160–180 (6), 180–200 (10).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 150, h = 20. Σfᵢuᵢ = −24−14+0+6+20 = −12. x̄ = 150 + (−12/50)×20 = ₹145.20.',
                'options' => [
                    ['₹145.20', true],
                    ['₹144.80', false],
                    ['₹146.50', false],
                    ['₹148.00', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] The median of the following distribution is 46 and total frequency is 230: 10–20 (12), 20–30 (30), 30–40 (x), 40–50 (65), 50–60 (y), 60–70 (25), 70–80 (18). Find x and y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '150 + x + y = 230 → x + y = 80. n/2 = 115. Median class 40–50: 46 = 40 + [(115−42−x)/65]×10 → 6×65/10 = 73 − x → 39 = 73 − x → x = 34, y = 46.',
                'options' => [
                    ['x = 34, y = 46', true],
                    ['x = 36, y = 44', false],
                    ['x = 32, y = 48', false],
                    ['x = 38, y = 42', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the mean, median, and mode of the data (n = 50): 0–10 (4), 10–20 (10), 20–30 (22), 30–40 (10), 40–50 (4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Symmetric distribution centred at 20–30 → Mean = 25, Median = 25, Mode = 25.',
                'options' => [
                    ['Mean = 25, Median = 25, Mode = 25', true],
                    ['Mean = 24, Median = 25, Mode = 26', false],
                    ['Mean = 25, Median = 24, Mode = 26', false],
                    ['Mean = 26, Median = 25, Mode = 24', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the mean from the inclusive frequency table (n = 50): 11–15 (8), 16–20 (12), 21–25 (15), 26–30 (10), 31–35 (5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'xᵢ: 13, 18, 23, 28, 33. a = 23, h = 5. Σfᵢuᵢ = −16−12+0+10+10 = −8. x̄ = 23 + (−8/50)×5 = 22.2.',
                'options' => [
                    ['22.2', true],
                    ['23.8', false],
                    ['21.5', false],
                    ['22.8', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the median from the inclusive distribution (n = 60): 1–10 (6), 11–20 (14), 21–30 (20), 31–40 (12), 41–50 (8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'n/2 = 30. Continuous median class 20.5–30.5. cf = 20, f = 20, h = 10. Median = 20.5 + (10/20)×10 = 25.5.',
                'options' => [
                    ['25.5', true],
                    ['26.0', false],
                    ['24.5', false],
                    ['25.0', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Monthly Electricity Bill): Bills (₹) of 50 households: 200–400 (5), 400–600 (10), 600–800 (20), 800–1000 (10), 1000–1200 (5). Find: (i) mean bill, (ii) median bill.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Symmetric around 600–800 → (i) Mean = ₹700, (ii) Median = ₹700.',
                'options' => [
                    ['(i) ₹700, (ii) ₹700', true],
                    ['(i) ₹720, (ii) ₹700', false],
                    ['(i) ₹700, (ii) ₹680', false],
                    ['(i) ₹650, (ii) ₹700', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Typing Speed Test): Words per minute of 40 candidates: 20–30 (4), 30–40 (10), 40–50 (14), 50–60 (8), 60–70 (4). Find: (i) modal class, (ii) modal speed.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Modal class 40–50. (ii) Mode = 40 + [(14−10)/(28−10−8)]×10 = 40 + 4 = 44 wpm.',
                'options' => [
                    ['(i) 40–50, (ii) 44 wpm', true],
                    ['(i) 40–50, (ii) 45 wpm', false],
                    ['(i) 30–40, (ii) 44 wpm', false],
                    ['(i) 40–50, (ii) 42 wpm', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Plant Growth Study): Heights (cm) of 50 saplings: 0–10 (6), 10–20 (12), 20–30 (18), 30–40 (9), 40–50 (5). Find: (i) median class, (ii) median height.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'n/2 = 25. cf: 6, 18, 36... (i) Median class 20–30. (ii) Median = 20 + [(25−18)/18]×10 = 20 + 3.89 = 23.89 cm.',
                'options' => [
                    ['(i) 20–30, (ii) 23.89 cm', true],
                    ['(i) 20–30, (ii) 24.50 cm', false],
                    ['(i) 10–20, (ii) 23.89 cm', false],
                    ['(i) 20–30, (ii) 22.75 cm', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Statistics, Board Set-5', $questionsData);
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
