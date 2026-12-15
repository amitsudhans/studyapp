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

class Class10MathsChapter8TrigonometryBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 8: Introduction to Trigonometry.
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
                'name' => '[Board S3] If cos A = 4/5, then tan A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'adj = 4, hyp = 5 → opp = 3 → tan A = 3/4.',
                'options' => [
                    ['3/4', true],
                    ['4/3', false],
                    ['3/5', false],
                    ['5/4', false],
                ],
            ],
            [
                'name' => '[Board S3] If sin θ = 1/2 and θ is acute, then cot θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'θ = 30° → cot 30° = √3.',
                'options' => [
                    ['√3', true],
                    ['1/√3', false],
                    ['1', false],
                    ['√3/2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of sin 0° + cos 90° + tan 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 + 0 + 1 = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 5 sin² 60° + 5 cos² 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5(sin² 60° + cos² 60°) = 5(1) = 5.',
                'options' => [
                    ['5', true],
                    ['1', false],
                    ['10', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S3] If tan θ = 1, then sec θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'θ = 45° → sec 45° = √2.',
                'options' => [
                    ['√2', true],
                    ['1', false],
                    ['2', false],
                    ['1/√2', false],
                ],
            ],
            [
                'name' => '[Board S3] If 2 cos θ = 1 and θ is acute, then θ equals:',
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
                'name' => '[Board S3] If 3 tan² θ − 1 = 0 and θ is acute, then θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 1/√3 → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of (1 − cos² A) · cosec² A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin² A × (1/sin² A) = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['sin A', false],
                    ['cos A', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of sec² θ − tan² θ for 0° ≤ θ < 90°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Fundamental identity: sec² θ − tan² θ = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['−1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of cot² 30° − cosec² 30°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(√3)² − 2² = 3 − 4 = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['0', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S3] If sin A = 5/13, then cos A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos A = √(1 − 25/169) = √(144/169) = 12/13.',
                'options' => [
                    ['12/13', true],
                    ['5/12', false],
                    ['13/12', false],
                    ['12/5', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the maximum value of 1 / cosec θ for 0° < θ ≤ 90°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 / cosec θ = sin θ, whose maximum value is 1 (at θ = 90°).',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['√3/2', false],
                ],
            ],
            [
                'name' => '[Board S3] If x = a cos θ and y = a sin θ, then x² + y² equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a²(cos² θ + sin² θ) = a².',
                'options' => [
                    ['a²', true],
                    ['a', false],
                    ['1', false],
                    ['2a²', false],
                ],
            ],
            [
                'name' => '[Board S3] If sin θ = cos θ, then 2 tan θ + cos² θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'θ = 45° → 2(1) + (1/√2)² = 2 + 1/2 = 5/2.',
                'options' => [
                    ['5/2', true],
                    ['3/2', false],
                    ['3', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC right-angled at C, cos(A + B) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A + B = 90° → cos 90° = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['1/2', false],
                    ['Not defined', false],
                ],
            ],
            [
                'name' => '[Board S3] If sec A + tan A = x, then sec A − tan A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(sec A + tan A)(sec A − tan A) = sec² A − tan² A = 1 → sec A − tan A = 1/x.',
                'options' => [
                    ['1/x', true],
                    ['−x', false],
                    ['x', false],
                    ['x²', false],
                ],
            ],
            [
                'name' => '[Board S3] If 4 tan θ = 3, then (4 sin θ − cos θ)/(4 sin θ + cos θ) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Divide top and bottom by cos θ: (4 tan θ − 1)/(4 tan θ + 1) = (3 − 1)/(3 + 1) = 2/4 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['2/3', false],
                    ['1/3', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S3] The value of sin 30° + cos 60° − tan 45° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 + 1/2 − 1 = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The value of tan 60° is √3. Reason (R): tan A = sin A / cos A, so tan 60° = (√3/2)/(1/2) = √3.',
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
                'name' => '[Board S3] Assertion (A): sin θ = 4/3 for some acute angle θ. Reason (R): In a right triangle, the side opposite an angle is always less than the hypotenuse.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Ex 8.1, Q11(v): 4/3 > 1 is impossible). R is true.',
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
                'name' => '[Board S3] Evaluate 4 sin² 30° + tan² 60° − 3 cos² 45°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4(1/4) + 3 − 3(1/2) = 1 + 3 − 1.5 = 2.5 (5/2).',
                'options' => [
                    ['5/2', true],
                    ['7/2', false],
                    ['3/2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] If tan θ = 8/15, find sin θ and cos θ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Hypotenuse = √(64 + 225) = 17. sin θ = 8/17, cos θ = 15/17.',
                'options' => [
                    ['sin θ = 8/17, cos θ = 15/17', true],
                    ['sin θ = 15/17, cos θ = 8/17', false],
                    ['sin θ = 8/15, cos θ = 15/17', false],
                    ['sin θ = 8/17, cos θ = 15/8', false],
                ],
            ],
            [
                'name' => '[Board S3] If sin(A + B) = 1 and cos(A − B) = √3/2 with acute angles A, B (A > B), find A and B.',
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
                'name' => '[Board S3] Simplify (1 + sec A) / sec A. (Ex 8.3, Q4(iv))',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1/sec A + 1 = cos A + 1 = (1 − cos² A)/(1 − cos A) = sin² A / (1 − cos A).',
                'options' => [
                    ['sin² A / (1 − cos A)', true],
                    ['cos² A / (1 − sin A)', false],
                    ['sin² A / (1 + cos A)', false],
                    ['1 − cos A', false],
                ],
            ],
            [
                'name' => '[Board S3] If cosec θ = 2, find sec θ and cot θ (θ acute).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'sin θ = 1/2 → θ = 30° → sec 30° = 2/√3, cot 30° = √3.',
                'options' => [
                    ['sec θ = 2/√3, cot θ = √3', true],
                    ['sec θ = √3/2, cot θ = 1/√3', false],
                    ['sec θ = 2, cot θ = 1/√3', false],
                    ['sec θ = √2, cot θ = 1', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Evaluate (sin 30° + tan 45° − cosec 60°) / (sec 30° + cos 60° + cot 45°). (Ex 8.2, Q1(iv))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Both reduce to (3√3 − 4) / (3√3 + 4). Rationalizing gives (43 − 24√3) / 11.',
                'options' => [
                    ['(43 − 24√3) / 11', true],
                    ['(43 + 24√3) / 11', false],
                    ['(27 − 24√3) / 11', false],
                    ['(43 − 12√3) / 11', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify (cosec A − sin A)(sec A − cos A). (Ex 8.3, Q4(ix))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(cos² A/sin A)(sin² A/cos A) = sin A cos A = 1 / (tan A + cot A).',
                'options' => [
                    ['1 / (tan A + cot A)', true],
                    ['tan A + cot A', false],
                    ['sin A / cos A', false],
                    ['sec A + cosec A', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify [(1 − tan A)/(1 − cot A)]². (Ex 8.3, Q4(x))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 − cot A = (tan A − 1)/tan A → [(1 − tan A) × tan A / (tan A − 1)]² = (−tan A)² = tan² A.',
                'options' => [
                    ['tan² A', true],
                    ['cot² A', false],
                    ['sec² A', false],
                    ['−tan² A', false],
                ],
            ],
            [
                'name' => '[Board S3] If tan θ + cot θ = 2, find the value of tan² θ + cot² θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Square both sides: tan² θ + cot² θ + 2 = 4 → tan² θ + cot² θ = 2.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] If sin θ + cos θ = √2 cos θ, then find tan θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'sin θ = (√2 − 1)cos θ → tan θ = √2 − 1.',
                'options' => [
                    ['√2 − 1', true],
                    ['√2 + 1', false],
                    ['1', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S3] If 5 cos θ = 3, find the value of (cosec θ − cot θ) / (cosec θ + cot θ).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'cos θ = 3/5, sin θ = 4/5 → (1 − cos θ)/(1 + cos θ) = (2/5)/(8/5) = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['4', false],
                    ['3/4', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Simplify (cos A − sin A + 1) / (cos A + sin A − 1) using cosec² A = 1 + cot² A. (Ex 8.3, Q4(v))',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Divide top and bottom by sin A → (cot A − 1 + cosec A)/(cot A + 1 − cosec A). Replace 1 in numerator with cosec² A − cot² A, factor out (cosec A + cot A), and cancel to get cosec A + cot A.',
                'options' => [
                    ['cosec A + cot A', true],
                    ['cosec A − cot A', false],
                    ['sec A + tan A', false],
                    ['sec A − tan A', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify tan θ / (1 − cot θ) + cot θ / (1 − tan θ). (Ex 8.3, Q4(iii))',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Write in terms of sin θ, cos θ: (sin³ θ − cos³ θ) / [sin θ cos θ(sin θ − cos θ)] = (1 + sin θ cos θ) / (sin θ cos θ) = 1 + sec θ cosec θ.',
                'options' => [
                    ['1 + sec θ cosec θ', true],
                    ['1 − sec θ cosec θ', false],
                    ['sec θ + cosec θ', false],
                    ['1 + tan θ cot θ', false],
                ],
            ],
            [
                'name' => '[Board S3] If x = a sec θ + b tan θ and y = a tan θ + b sec θ, then x² − y² equals:',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² − y² = a²(sec² θ − tan² θ) + b²(tan² θ − sec² θ) = a² − b².',
                'options' => [
                    ['a² − b²', true],
                    ['a² + b²', false],
                    ['b² − a²', false],
                    ['2ab', false],
                ],
            ],
            [
                'name' => '[Board S3] Express sin A, cos A, and tan A in terms of sec A (Ex 8.3, Q2).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'cos A = 1/sec A, tan A = √(sec² A − 1), sin A = √(sec² A − 1)/sec A.',
                'options' => [
                    ['cos A = 1/sec A, tan A = √(sec²A−1), sin A = √(sec²A−1)/sec A', true],
                    ['cos A = 1/sec A, tan A = √(sec²A+1), sin A = √(sec²A+1)/sec A', false],
                    ['cos A = sec A, tan A = 1/sec A, sin A = √(1−sec²A)', false],
                    ['cos A = 1/sec A, tan A = sec A−1, sin A = 1/(sec A−1)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Qutub Minar Observation, Fig. 8.1): A student views the top of a monument from a horizontal distance of 30 m at an angle of 60° (from ground level). Find: (i) height of the monument, (ii) line-of-sight distance.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h = 30 tan 60° = 30√3 m. (ii) d = 30/cos 60° = 60 m.',
                'options' => [
                    ['(i) 30√3 m, (ii) 60 m', true],
                    ['(i) 30 m, (ii) 60 m', false],
                    ['(i) 10√3 m, (ii) 30 m', false],
                    ['(i) 60 m, (ii) 30√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Balcony & River Width, Fig. 8.2): A girl sits on a balcony 12 m high on one bank of a river and looks down at a flower pot on the opposite bank, making an angle of 45° with the horizontal ground. Find: (i) width of the river, (ii) line-of-sight distance.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) width = 12 / tan 45° = 12 m. (ii) line-of-sight = 12 / sin 45° = 12√2 m.',
                'options' => [
                    ['(i) 12 m, (ii) 12√2 m', true],
                    ['(i) 12√2 m, (ii) 12 m', false],
                    ['(i) 12 m, (ii) 24 m', false],
                    ['(i) 6 m, (ii) 12 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Right-Triangle Ramp): A wheelchair ramp rises vertically 2 m and makes an angle of 30° with the horizontal ground. Find: (i) length of the ramp, (ii) horizontal base length.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) L = 2 / sin 30° = 4 m. (ii) Base = 2 / tan 30° = 2√3 m.',
                'options' => [
                    ['(i) 4 m, (ii) 2√3 m', true],
                    ['(i) 2√3 m, (ii) 4 m', false],
                    ['(i) 4 m, (ii) 2 m', false],
                    ['(i) 3 m, (ii) 2√3 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Trigonometry, Board Set-3', $questionsData);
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
