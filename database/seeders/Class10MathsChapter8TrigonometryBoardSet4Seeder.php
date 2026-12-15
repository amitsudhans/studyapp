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

class Class10MathsChapter8TrigonometryBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 8: Introduction to Trigonometry.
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
                'name' => '[Board S4] What is the value of cos 30°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From Table 8.1, cos 30° = √3/2.',
                'options' => [
                    ['√3/2', true],
                    ['1/2', false],
                    ['1/√2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of sin 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From Table 8.1, sin 60° = √3/2.',
                'options' => [
                    ['√3/2', true],
                    ['1/2', false],
                    ['√3', false],
                    ['1/√2', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of sec 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sec 60° = 1/cos 60° = 1/(1/2) = 2.',
                'options' => [
                    ['2', true],
                    ['1/2', false],
                    ['√3/2', false],
                    ['2/√3', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of cot 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cot 45° = 1/tan 45° = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['√3', false],
                    ['1/√3', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of cosec 90°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cosec 90° = 1/sin 90° = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['Not defined', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] If 2 sin 2θ = √3 and 2θ is acute, then θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin 2θ = √3/2 → 2θ = 60° → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S4] If cos A = 12/13, then sin A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin A = √(1 − 144/169) = √(25/169) = 5/13.',
                'options' => [
                    ['5/13', true],
                    ['12/5', false],
                    ['5/12', false],
                    ['13/12', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 3 cot² 60° + sec² 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3(1/3) + (√2)² = 1 + 2 = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] The value of (tan 45° + cot 45°)² is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1 + 1)² = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] If sin θ − cos θ = 0 for acute θ, then sin⁴ θ + cos⁴ θ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'θ = 45° → (1/√2)⁴ + (1/√2)⁴ = 1/4 + 1/4 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1', false],
                    ['1/4', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of cos² 0° + sin² 90°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1² + 1² = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of tan 30° · tan 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/√3) × √3 = 1.',
                'options' => [
                    ['1', true],
                    ['√3', false],
                    ['1/√3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] If sin A = 1/2 and cos B = 1/2 (A, B acute), then A + B equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A = 30°, B = 60° → A + B = 90°.',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 1 / (1 + tan² θ)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 / sec² θ = cos² θ.',
                'options' => [
                    ['cos² θ', true],
                    ['sin² θ', false],
                    ['cot² θ', false],
                    ['sec² θ', false],
                ],
            ],
            [
                'name' => '[Board S4] If x = 3 sin θ and y = 3 cos θ, then x² + y² equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9(sin² θ + cos² θ) = 9.',
                'options' => [
                    ['9', true],
                    ['3', false],
                    ['1', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC right-angled at B, AB = 5 cm and ∠C = 30°. What is AC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin 30° = 5/AC → 1/2 = 5/AC → AC = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5√3 cm', false],
                    ['5√2 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of (1 − sin² 60°)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos² 60° = (1/2)² = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['3/4', false],
                    ['1/2', false],
                    ['√3/2', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is equal to √(cosec² A − 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From cot² A + 1 = cosec² A, we get cot A = √(cosec² A − 1).',
                'options' => [
                    ['cot A', true],
                    ['tan A', false],
                    ['sec A', false],
                    ['sin A', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The value of tan 45° is 1. Reason (R): In a 45°–45°–90° right triangle, the two legs opposite and adjacent to 45° are equal.',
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
                'name' => '[Board S4] Assertion (A): cosec 0° = 0. Reason (R): sin 0° = 0 and cosec θ = 1/sin θ.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (cosec 0° = 1/0 is NOT defined). R is true.',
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
                'name' => '[Board S4] Evaluate 2 sin² 30° tan 60° − 3 cos² 60° sec² 30°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2(1/4)(√3) − 3(1/4)(4/3) = √3/2 − 1 = (√3 − 2)/2.',
                'options' => [
                    ['(√3 − 2) / 2', true],
                    ['(√3 + 2) / 2', false],
                    ['√3 − 1', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] If 12 sec θ = 13, find sin θ and cos θ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'sec θ = 13/12 → cos θ = 12/13, sin θ = √(1 − 144/169) = 5/13.',
                'options' => [
                    ['sin θ = 5/13, cos θ = 12/13', true],
                    ['sin θ = 12/13, cos θ = 5/13', false],
                    ['sin θ = 5/12, cos θ = 12/13', false],
                    ['sin θ = 5/13, cos θ = 12/5', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify (1 − cos A)(1 + cos A)(1 + cot² A).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1 − cos² A) cosec² A = sin² A × (1/sin² A) = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['sin² A', false],
                    ['cos² A', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the value of (sin 90° + cos 0°) / (tan 45° + cot 45°).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1 + 1) / (1 + 1) = 2/2 = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['0', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC right-angled at B, if AB = 4 cm and BC = 4√3 cm, find ∠C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'tan C = AB/BC = 4/(4√3) = 1/√3 → ∠C = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] If 7 sin² θ + 3 cos² θ = 4 (θ acute), find tan θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4 sin² θ + 3(sin² θ + cos² θ) = 4 → 4 sin² θ = 1 → sin θ = 1/2 → θ = 30° → tan 30° = 1/√3.',
                'options' => [
                    ['1/√3', true],
                    ['√3', false],
                    ['1', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] If tan θ = a/b, then find (a sin θ − b cos θ) / (a sin θ + b cos θ).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Divide top and bottom by cos θ: (a tan θ − b)/(a tan θ + b) = (a²/b − b)/(a²/b + b) = (a² − b²)/(a² + b²).',
                'options' => [
                    ['(a² − b²)/(a² + b²)', true],
                    ['(a² + b²)/(a² − b²)', false],
                    ['(a − b)/(a + b)', false],
                    ['2ab/(a² + b²)', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate (tan² 60° + 4 cos² 45° + 3 sec² 30° + 5 cos² 90°) / (cosec 30° + sec 60° − cot² 30°).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Numerator = 3 + 4(1/2) + 3(4/3) + 0 = 3 + 2 + 4 = 9. Denominator = 2 + 2 − 3 = 1. Result = 9.',
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify sin⁴ θ − cos⁴ θ in terms of sin² θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(sin² θ + cos² θ)(sin² θ − cos² θ) = 1 × (sin² θ − (1 − sin² θ)) = 2 sin² θ − 1.',
                'options' => [
                    ['2 sin² θ − 1', true],
                    ['1 − 2 sin² θ', false],
                    ['sin² θ − 1', false],
                    ['2 sin² θ + 1', false],
                ],
            ],
            [
                'name' => '[Board S4] If cos θ + sin θ = √2 cos θ, find cos θ − sin θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Squaring both sides: 1 + 2 sin θ cos θ = 2 cos² θ → 2 sin θ cos θ = 2 cos² θ − 1. Also (cos θ − sin θ)² = 1 − 2 sin θ cos θ = 2 − 2 cos² θ = 2 sin² θ → cos θ − sin θ = √2 sin θ.',
                'options' => [
                    ['√2 sin θ', true],
                    ['√2 cos θ', false],
                    ['sin θ + cos θ', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] If cosec θ − cot θ = 1/3, find cosec θ + cot θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(cosec θ + cot θ)(cosec θ − cot θ) = 1 → cosec θ + cot θ = 3.',
                'options' => [
                    ['3', true],
                    ['1/3', false],
                    ['9', false],
                    ['2/3', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] If x = r sin A cos C, y = r sin A sin C, and z = r cos A, find x² + y² + z².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x² + y² = r² sin² A(cos² C + sin² C) = r² sin² A. Adding z² = r² cos² A gives r²(sin² A + cos² A) = r².',
                'options' => [
                    ['r²', true],
                    ['r', false],
                    ['3r²', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify (1 + cot A − cosec A)(1 + tan A + sec A).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Converting to sin A and cos A gives [(sin A + cos A − 1)(sin A + cos A + 1)] / (sin A cos A) = 2 sin A cos A / (sin A cos A) = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['−2', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify √[(sec A − 1)/(sec A + 1)] + √[(sec A + 1)/(sec A − 1)] (0° < A < 90°).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '[(sec A − 1) + (sec A + 1)] / √(sec² A − 1) = (2 sec A) / tan A = 2 / sin A = 2 cosec A.',
                'options' => [
                    ['2 cosec A', true],
                    ['2 sec A', false],
                    ['2 cot A', false],
                    ['2 tan A', false],
                ],
            ],
            [
                'name' => '[Board S4] Simplify sec⁶ θ − tan⁶ θ − 3 sec² θ tan² θ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Using a³ − b³ − 3ab(a − b) = (a − b)³ with a = sec² θ, b = tan² θ, and a − b = 1: result = 1³ = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['3', false],
                    ['−1', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Kite String): A kite flies at a height of 60 m above the ground. Its string is inclined at 60° to the horizontal. Find: (i) length of the string, (ii) horizontal distance from the kite\'s shadow to the flyer.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) L = 60 / sin 60° = 120/√3 = 40√3 m. (ii) d = 60 / tan 60° = 60/√3 = 20√3 m.',
                'options' => [
                    ['(i) 40√3 m, (ii) 20√3 m', true],
                    ['(i) 60√3 m, (ii) 20√3 m', false],
                    ['(i) 40√3 m, (ii) 30√3 m', false],
                    ['(i) 120 m, (ii) 60 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Ladder Against Wall): A ladder rests against a vertical wall at an angle of 60° with the ground, with its foot 4.5 m from the wall. Find: (i) length of the ladder, (ii) height reached on the wall.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) L = 4.5 / cos 60° = 4.5 × 2 = 9 m. (ii) h = 4.5 tan 60° = 4.5√3 m.',
                'options' => [
                    ['(i) 9 m, (ii) 4.5√3 m', true],
                    ['(i) 9 m, (ii) 4.5 m', false],
                    ['(i) 4.5√3 m, (ii) 9 m', false],
                    ['(i) 6 m, (ii) 4.5√3 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Flagpole Shadow): A 15 m vertical flagpole casts a shadow of 15√3 m on the flat ground. Find: (i) tan θ where θ is the Sun\'s elevation, (ii) value of θ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) tan θ = 15/(15√3) = 1/√3. (ii) θ = 30°.',
                'options' => [
                    ['(i) 1/√3, (ii) 30°', true],
                    ['(i) √3, (ii) 60°', false],
                    ['(i) 1, (ii) 45°', false],
                    ['(i) 1/√3, (ii) 60°', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Trigonometry, Board Set-4', $questionsData);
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
