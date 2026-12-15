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

class Class10MathsChapter8TrigonometryBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 8: Introduction to Trigonometry.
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
                'name' => 'Chapter 8: Introduction to Trigonometry',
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
                'name' => '[Board S5] What is the value of sin 45° + cos 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/√2 + 1/√2 = 2/√2 = √2.',
                'options' => [
                    ['√2', true],
                    ['1', false],
                    ['2', false],
                    ['1/√2', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 2 sin 30° cos 30°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(1/2)(√3/2) = √3/2.',
                'options' => [
                    ['√3/2', true],
                    ['1/2', false],
                    ['1', false],
                    ['√3', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of cosec 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/sin 60° = 2/√3.',
                'options' => [
                    ['2/√3', true],
                    ['√3/2', false],
                    ['2', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of cot 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/tan 60° = 1/√3.',
                'options' => [
                    ['1/√3', true],
                    ['√3', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] If cos θ = 0 (0° ≤ θ ≤ 90°), then θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos 90° = 0.',
                'options' => [
                    ['90°', true],
                    ['0°', false],
                    ['45°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S5] If tan A = 3/4, then sin A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'opp = 3k, adj = 4k, hyp = 5k → sin A = 3/5.',
                'options' => [
                    ['3/5', true],
                    ['4/5', false],
                    ['3/4', false],
                    ['5/3', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of sec² 60° − 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2² − 1 = 4 − 1 = 3 (= tan² 60°).',
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 1 + cot² 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 + 1² = 2 (= cosec² 45°).',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S5] If 3 sin A = 4 cos A, then tan A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan A = sin A / cos A = 4/3.',
                'options' => [
                    ['4/3', true],
                    ['3/4', false],
                    ['4/5', false],
                    ['3/5', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of sin² 45° + cos² 45° + tan² 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 + 1/2 + 1 = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['1.5', false],
                ],
            ],
            [
                'name' => '[Board S5] If sec θ = 2 (θ acute), then θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos θ = 1/2 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is equal to cos θ / sin θ?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cot θ = cos θ / sin θ.',
                'options' => [
                    ['cot θ', true],
                    ['tan θ', false],
                    ['sec θ', false],
                    ['cosec θ', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of sin 0° · cos 30° · tan 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since sin 0° = 0, the entire product is 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['√3/2', false],
                    ['3/2', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of (1 − cos² θ) / sin θ for 0° < θ ≤ 90°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin² θ / sin θ = sin θ.',
                'options' => [
                    ['sin θ', true],
                    ['cos θ', false],
                    ['tan θ', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] If cos θ = 1/√2 and θ is acute, then cot θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'θ = 45° → cot 45° = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['√2', false],
                    ['1/√2', false],
                ],
            ],
            [
                'name' => '[Board S5] For any acute angle A, the minimum value of cosec A is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.5 Summary: cosec A ≥ 1 for 0° < A ≤ 90° (minimum is 1 at 90°).',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['√2', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC right-angled at B, if AC = 10 cm and ∠A = 60°, then AB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB = AC cos 60° = 10 × (1/2) = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['5√3 cm', false],
                    ['10√3 cm', false],
                    ['5√2 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The value of 2 cos² 30° − 1 equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(3/4) − 1 = 3/2 − 1 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['√3/2', false],
                    ['0', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): tan² A + 1 = sec² A is valid for A = 0°. Reason (R): At A = 0°, tan 0° = 0 and sec 0° = 1, so 0² + 1 = 1².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): sin θ = cos θ for all values of θ. Reason (R): sin 45° = cos 45° = 1/√2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Ex 8.2, Q4(iv): true only at θ = 45° in [0°, 90°]). R is true.',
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
                'name' => '[Board S5] Evaluate 3 sin² 60° + 2 tan² 45° − 4 cos² 30°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3(3/4) + 2(1) − 4(3/4) = 9/4 + 2 − 3 = 9/4 − 1 = 5/4.',
                'options' => [
                    ['5/4', true],
                    ['7/4', false],
                    ['3/4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] If cot A = 12/5, find sin A and cosec A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'adj = 12k, opp = 5k, hyp = 13k. sin A = 5/13, cosec A = 13/5.',
                'options' => [
                    ['sin A = 5/13, cosec A = 13/5', true],
                    ['sin A = 12/13, cosec A = 13/12', false],
                    ['sin A = 5/12, cosec A = 12/5', false],
                    ['sin A = 13/5, cosec A = 5/13', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (sin θ + cos θ)² + (sin θ − cos θ)².',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2(sin² θ + cos² θ) = 2(1) = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['4 sin θ cos θ', false],
                ],
            ],
            [
                'name' => '[Board S5] If cos(A + B) = 0 and sin(A − B) = 1/2 with acute angles A, B (A > B), find A and B.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A + B = 90° and A − B = 30° → A = 60°, B = 30°.',
                'options' => [
                    ['A = 60°, B = 30°', true],
                    ['A = 45°, B = 45°', false],
                    ['A = 75°, B = 15°', false],
                    ['A = 50°, B = 40°', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the value of (sec² 30° − tan² 30°) + (cosec² 60° − cot² 60°).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 + 1 = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['3', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Simplify (1 + tan² A) / (1 + cot² A) and evaluate it at A = 60°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Equals tan² A. At A = 60°, tan² 60° = (√3)² = 3.',
                'options' => [
                    ['tan² A; value = 3', true],
                    ['cot² A; value = 1/3', false],
                    ['sec² A; value = 4', false],
                    ['tan² A; value = √3', false],
                ],
            ],
            [
                'name' => '[Board S5] If 5 tan θ = 4, find the value of (5 sin θ − 3 cos θ) / (5 sin θ + 2 cos θ).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Divide top and bottom by cos θ: (5 tan θ − 3)/(5 tan θ + 2) = (4 − 3)/(4 + 2) = 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/3', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate (4/cot² 30°) + (1/sin² 60°) − cos² 45°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4/3 + 4/3 − 1/2 = 8/3 − 1/2 = (16 − 3)/6 = 13/6.',
                'options' => [
                    ['13/6', true],
                    ['11/6', false],
                    ['15/6', false],
                    ['7/6', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (sec A + tan A)(1 − sin A) and evaluate it at A = 60°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Equals cos A. At A = 60°, cos 60° = 1/2.',
                'options' => [
                    ['cos A; value = 1/2', true],
                    ['sin A; value = √3/2', false],
                    ['cos A; value = √3/2', false],
                    ['sec A; value = 2', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (sin θ)/(1 + cos θ) + (1 + cos θ)/(sin θ).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '[sin² θ + (1 + cos θ)²] / [sin θ(1 + cos θ)] = [2 + 2 cos θ] / [sin θ(1 + cos θ)] = 2/sin θ = 2 cosec θ.',
                'options' => [
                    ['2 cosec θ', true],
                    ['2 sec θ', false],
                    ['2 sin θ', false],
                    ['2 cot θ', false],
                ],
            ],
            [
                'name' => '[Board S5] If x = 2 sin² θ and y = 2 cos² θ + 1, then find x + y.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + y = 2(sin² θ + cos² θ) + 1 = 2 + 1 = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1', false],
                    ['4', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] If sin θ + cos θ = √3, find the value of tan θ + cot θ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Squaring both sides: 1 + 2 sin θ cos θ = 3 → sin θ cos θ = 1. Now tan θ + cot θ = (sin² θ + cos² θ)/(sin θ cos θ) = 1/1 = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['√3', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (sin θ + cos θ)(tan θ + cot θ).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(sin θ + cos θ) × 1/(sin θ cos θ) = 1/cos θ + 1/sin θ = sec θ + cosec θ.',
                'options' => [
                    ['sec θ + cosec θ', true],
                    ['sec θ − cosec θ', false],
                    ['tan θ + cot θ', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] If a cos θ + b sin θ = m and a sin θ − b cos θ = n, then m² + n² equals:',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Squaring and adding cancels the 2ab sin θ cos θ terms: (a² + b²)(cos² θ + sin² θ) = a² + b².',
                'options' => [
                    ['a² + b²', true],
                    ['a² − b²', false],
                    ['2(a² + b²)', false],
                    ['ab', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify (1 + cos A − sin² A) / [sin A(1 + cos A)].',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Numerator = cos A + (1 − sin² A) = cos A + cos² A = cos A(1 + cos A). Cancelling (1 + cos A) gives cos A / sin A = cot A.',
                'options' => [
                    ['cot A', true],
                    ['tan A', false],
                    ['sec A', false],
                    ['cosec A', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Hot Air Balloon, Fig. 8.3): A balloon at point B is observed from ground level at an angle of 30° from a distance of 60√3 m. Find: (i) altitude of the balloon, (ii) straight-line distance from observer to balloon.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h = 60√3 × tan 30° = 60√3 × (1/√3) = 60 m. (ii) d = 60 / sin 30° = 120 m.',
                'options' => [
                    ['(i) 60 m, (ii) 120 m', true],
                    ['(i) 60√3 m, (ii) 120 m', false],
                    ['(i) 60 m, (ii) 60√3 m', false],
                    ['(i) 30 m, (ii) 60 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Lighthouse Beam): A lighthouse is 40 m tall. A boat is spotted at an angle of 45° from the top of the lighthouse. Find: (i) distance of the boat from the base, (ii) length of the light beam to the boat.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) d = 40 / tan 45° = 40 m. (ii) L = 40 / sin 45° = 40√2 m.',
                'options' => [
                    ['(i) 40 m, (ii) 40√2 m', true],
                    ['(i) 40√2 m, (ii) 40 m', false],
                    ['(i) 40 m, (ii) 80 m', false],
                    ['(i) 20 m, (ii) 40 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Identity Check): Verify the identity sin² A + cos² A = 1 using a right triangle with legs 9 cm and 12 cm. Find: (i) hypotenuse, (ii) sin² A, (iii) cos² A.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h = √(81 + 144) = √225 = 15 cm. (ii) (9/15)² = 9/25. (iii) (12/15)² = 16/25. Sum = 9/25 + 16/25 = 1.',
                'options' => [
                    ['(i) 15 cm, (ii) 9/25, (iii) 16/25', true],
                    ['(i) 15 cm, (ii) 3/5, (iii) 4/5', false],
                    ['(i) 21 cm, (ii) 9/25, (iii) 16/25', false],
                    ['(i) 15 cm, (ii) 12/25, (iii) 13/25', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Trigonometry, Board Set-5', $questionsData);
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
