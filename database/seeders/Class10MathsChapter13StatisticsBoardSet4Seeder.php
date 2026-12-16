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

class Class10MathsChapter13StatisticsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 13: Statistics.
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
                'name' => '[Board S4] The class mark of the interval 125–145 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(125 + 145) / 2 = 135.',
                'options' => [
                    ['135', true],
                    ['130', false],
                    ['140', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S4] If the mean of 4, 6, x, 8, 10 is 7, then x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '28 + x = 35 → x = 7.',
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['8', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] In the empirical relationship Mode = 3 Median − k Mean, the value of k is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 Median = Mode + 2 Mean → Mode = 3 Median − 2 Mean, so k = 2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S4] If the class size is 10 and the lower limit of the modal class is 30, the upper limit is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 + 10 = 40.',
                'options' => [
                    ['40', true],
                    ['35', false],
                    ['45', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S4] For the distribution 10–20 (6), 20–30 (14), 30–40 (18), 40–50 (12), the frequency f₂ of the class succeeding the modal class is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Modal class is 30–40; succeeding class is 40–50 with frequency 12.',
                'options' => [
                    ['12', true],
                    ['14', false],
                    ['18', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] For the same distribution 10–20 (6), 20–30 (14), 30–40 (18), 40–50 (12), the cumulative frequency of 30–40 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 + 14 + 18 = 38.',
                'options' => [
                    ['38', true],
                    ['20', false],
                    ['50', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S4] The median of the observations 12, 15, 18, 21, 24, 27, 30 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Middle (4th) term = 21.',
                'options' => [
                    ['21', true],
                    ['18', false],
                    ['24', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S4] The abscissa of the point of intersection of the less-than and more-than ogives gives the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The x-coordinate of intersection of both ogives gives the median.',
                'options' => [
                    ['Median', true],
                    ['Mean', false],
                    ['Mode', false],
                    ['Range', false],
                ],
            ],
            [
                'name' => '[Board S4] In step-deviation method, if xᵢ = 62.5, a = 47.5, and h = 15, then uᵢ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'uᵢ = (62.5 − 47.5) / 15 = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['−1', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S4] If Σfᵢuᵢ = 0 in the step-deviation method, then the mean x̄ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x̄ = a + h × 0 = a.',
                'options' => [
                    ['a (the assumed mean)', true],
                    ['0', false],
                    ['h', false],
                    ['a + h', false],
                ],
            ],
            [
                'name' => '[Board S4] The mean of 10 observations is 14. If 3 is added to every observation, the new mean is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 + 3 = 17.',
                'options' => [
                    ['17', true],
                    ['14', false],
                    ['42', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S4] If Mode = 45 and Mean = 36, then Median is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 Median = 45 + 2(36) = 117 → Median = 39.',
                'options' => [
                    ['39', true],
                    ['40.5', false],
                    ['38', false],
                    ['42', false],
                ],
            ],
            [
                'name' => '[Board S4] In a distribution of unequal class sizes, can the step-deviation method still be used to compute the mean?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2 Remark: Yes, by taking h to be a suitable common divisor of all dᵢ.',
                'options' => [
                    ['Yes, by taking h as a suitable divisor of dᵢ', true],
                    ['No, it is strictly impossible', false],
                    ['Only if frequencies are equal', false],
                    ['Only if mean is zero', false],
                ],
            ],
            [
                'name' => '[Board S4] A distribution having two values with the same maximum frequency is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.3: Multimodal (specifically bimodal).',
                'options' => [
                    ['Multimodal', true],
                    ['Unimodal', false],
                    ['Uniform', false],
                    ['Cumulative', false],
                ],
            ],
            [
                'name' => '[Board S4] If the total frequency is 100, the cumulative frequency just greater than or equal to which value locates the median class?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'n/2 = 100/2 = 50.',
                'options' => [
                    ['50', true],
                    ['25', false],
                    ['75', false],
                    ['100', false],
                ],
            ],
            [
                'name' => '[Board S4] For the data: 10, 12, 14, 16, 18, 20, the mean is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10 + 20) / 2 = 15.',
                'options' => [
                    ['15', true],
                    ['14', false],
                    ['16', false],
                    ['15.5', false],
                ],
            ],
            [
                'name' => '[Board S4] In the inclusive classes 21–30, 31–40, 41–50, the lower boundary of the continuous class 31–40 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '31 − 0.5 = 30.5.',
                'options' => [
                    ['30.5', true],
                    ['31.5', false],
                    ['30', false],
                    ['31', false],
                ],
            ],
            [
                'name' => '[Board S4] Which method is best when class marks xᵢ and frequencies fᵢ are small numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 13.2 Remark: Direct method is appropriate when xᵢ and fᵢ are sufficiently small.',
                'options' => [
                    ['Direct method', true],
                    ['Step-deviation method', false],
                    ['Ogive method', false],
                    ['Empirical method', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Mean can be uniquely determined for any grouped distribution with given class limits and frequencies. Reason (R): Mean uses every class mark and frequency via Σfᵢxᵢ / Σfᵢ.',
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
                'name' => '[Board S4] Assertion (A): The sum of deviations of all observations from their actual mean is always positive. Reason (R): Σfᵢ(xᵢ − x̄) = Σfᵢxᵢ − x̄Σfᵢ = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (the sum is always 0). R is true.',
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
                'name' => '[Board S4] Find the mean of the first 5 odd natural numbers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1 + 3 + 5 + 7 + 9) / 5 = 25 / 5 = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['5.5', false],
                ],
            ],
            [
                'name' => '[Board S4] If Mean = 40 and Mode = 34, find the Median using the empirical relation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 Median = 34 + 2(40) = 114 → Median = 38.',
                'options' => [
                    ['38', true],
                    ['37', false],
                    ['36', false],
                    ['39', false],
                ],
            ],
            [
                'name' => '[Board S4] In a distribution, Σfᵢ = 40, a = 55, h = 10, and Σfᵢuᵢ = −8. Find the mean.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x̄ = 55 + 10(−8/40) = 55 − 2 = 53.',
                'options' => [
                    ['53', true],
                    ['57', false],
                    ['51', false],
                    ['54', false],
                ],
            ],
            [
                'name' => '[Board S4] For a modal class 50–60 with f₁ = 24, f₀ = 16, f₂ = 18, find the mode.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mode = 50 + [(24−16)/(48−16−18)]×10 = 50 + (8/14)×10 = 55.71.',
                'options' => [
                    ['55.71', true],
                    ['54.50', false],
                    ['56.25', false],
                    ['53.33', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the median of the ungrouped marks: 18, 22, 14, 30, 26, 12, 20, 24.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Ordered: 12, 14, 18, 20, 22, 24, 26, 30. Median = (20 + 22)/2 = 21.',
                'options' => [
                    ['21', true],
                    ['20', false],
                    ['22', false],
                    ['19', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the mean of the distribution (n = 25): 0–10 (3), 10–20 (5), 20–30 (8), 30–40 (6), 40–50 (3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'xᵢ: 5, 15, 25, 35, 45. Σfᵢxᵢ = 15+75+200+210+135 = 635. x̄ = 635/25 = 25.4.',
                'options' => [
                    ['25.4', true],
                    ['24.6', false],
                    ['26.2', false],
                    ['25.0', false],
                ],
            ],
            [
                'name' => '[Board S4] If the mean of the distribution xᵢ = 2 (3), 4 (2), 6 (f), 8 (5) is 5.5, find f.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Σfᵢ = 10 + f. Σfᵢxᵢ = 6 + 8 + 6f + 40 = 54 + 6f. 54 + 6f = 55 + 5.5f → 0.5f = 1 → f = 2.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the mode of heights (in cm) of 50 plants: 10–20 (4), 20–30 (9), 30–40 (17), 40–50 (13), 50–60 (7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Modal class 30–40. Mode = 30 + [(17−9)/(34−9−13)]×10 = 30 + (8/12)×10 = 36.67 cm.',
                'options' => [
                    ['36.67 cm', true],
                    ['35.50 cm', false],
                    ['37.50 cm', false],
                    ['34.25 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the median of the following distribution (n = 60): 0–10 (8), 10–20 (12), 20–30 (18), 30–40 (14), 40–50 (8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'n/2 = 30. cf: 8, 20, 38... Median class 20–30. Median = 20 + [(30−20)/18]×10 = 20 + 5.56 = 25.56.',
                'options' => [
                    ['25.56', true],
                    ['26.11', false],
                    ['24.44', false],
                    ['25.00', false],
                ],
            ],
            [
                'name' => '[Board S4] Convert the "more than or equal to" table into ordinary frequency of 20–30: ≥0 (50), ≥10 (42), ≥20 (30), ≥30 (14), ≥40 (5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Frequency of 20–30 = 30 − 14 = 16.',
                'options' => [
                    ['16', true],
                    ['14', false],
                    ['12', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the mean using assumed mean method (a = 150) for: 100–120 (4), 120–140 (6), 140–160 (10), 160–180 (6), 180–200 (4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Symmetric about 150 → Σfᵢdᵢ = 0 → x̄ = 150.',
                'options' => [
                    ['150', true],
                    ['148', false],
                    ['152', false],
                    ['155', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Find the median and mode of the marks obtained by 50 students: 0–20 (5), 20–40 (10), 40–60 (15), 60–80 (12), 80–100 (8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Median: n/2 = 25, class 40–60, cf = 15, f = 15 → 40 + (10/15)×20 = 53.33. Mode: 40 + [(15−10)/(30−10−12)]×20 = 40 + 12.5 = 52.5.',
                'options' => [
                    ['Median = 53.33, Mode = 52.5', true],
                    ['Median = 52.5, Mode = 53.33', false],
                    ['Median = 54.0, Mode = 51.5', false],
                    ['Median = 50.0, Mode = 52.5', false],
                ],
            ],
            [
                'name' => '[Board S4] The median of the distribution is 24 and total frequency is 50: 0–10 (5), 10–20 (x), 20–30 (25), 30–40 (y), 40–50 (5). Find x and y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '35 + x + y = 50 → x + y = 15. Median class 20–30: 24 = 20 + [(25−5−x)/25]×10 → 4 = (20−x)×2/5 → 10 = 20 − x → x = 10, y = 5.',
                'options' => [
                    ['x = 10, y = 5', true],
                    ['x = 8, y = 7', false],
                    ['x = 9, y = 6', false],
                    ['x = 7, y = 8', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the mean marks of 100 students from the less-than distribution: <20 (10), <40 (25), <60 (60), <80 (85), <100 (100).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Frequencies: 10, 15, 35, 25, 15. xᵢ: 10, 30, 50, 70, 90. Σfᵢxᵢ = 100+450+1750+1750+1350 = 5400. x̄ = 5400/100 = 54.',
                'options' => [
                    ['54', true],
                    ['52', false],
                    ['56', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the mean of the following unequal class distribution (n = 50): 0–10 (10), 10–20 (15), 20–40 (15), 40–70 (10).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'xᵢ: 5, 15, 30, 55. Σfᵢxᵢ = 50 + 225 + 450 + 550 = 1275. x̄ = 1275/50 = 25.5.',
                'options' => [
                    ['25.5', true],
                    ['26.5', false],
                    ['24.0', false],
                    ['27.5', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Water Usage Survey): Daily water usage (litres) in 40 homes: 100–150 (6), 150–200 (10), 200–250 (14), 250–300 (6), 300–350 (4). Find: (i) mean usage, (ii) modal usage.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'xᵢ: 125, 175, 225, 275, 325. a=225, h=50. Σfᵢuᵢ = −12−10+0+6+8 = −8. (i) Mean = 225 − 10 = 215 L. (ii) Mode = 200 + [(14−10)/(28−10−6)]×50 = 216.67 L.',
                'options' => [
                    ['(i) 215 L, (ii) 216.67 L', true],
                    ['(i) 215 L, (ii) 220.00 L', false],
                    ['(i) 220 L, (ii) 216.67 L', false],
                    ['(i) 210 L, (ii) 215.00 L', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Mobile Battery Life): Battery backup (hours) for 80 phones: 10–14 (8), 14–18 (16), 18–22 (28), 22–26 (18), 26–30 (10). Find: (i) median class, (ii) median battery life.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'n/2 = 40. cf: 8, 24, 52... (i) Median class 18–22. (ii) Median = 18 + [(40−24)/28]×4 = 18 + 2.29 = 20.29 hours.',
                'options' => [
                    ['(i) 18–22, (ii) 20.29 hours', true],
                    ['(i) 18–22, (ii) 19.75 hours', false],
                    ['(i) 14–18, (ii) 20.29 hours', false],
                    ['(i) 18–22, (ii) 21.14 hours', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Commute Time): Daily travel time (minutes) of 50 employees: 0–15 (5), 15–30 (12), 30–45 (18), 45–60 (10), 60–75 (5). Find: (i) modal class, (ii) modal commute time.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Modal class 30–45. (ii) Mode = 30 + [(18−12)/(36−12−10)]×15 = 30 + (6/14)×15 = 36.43 min.',
                'options' => [
                    ['(i) 30–45, (ii) 36.43 min', true],
                    ['(i) 30–45, (ii) 35.00 min', false],
                    ['(i) 15–30, (ii) 36.43 min', false],
                    ['(i) 30–45, (ii) 38.25 min', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Statistics, Board Set-4', $questionsData);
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
