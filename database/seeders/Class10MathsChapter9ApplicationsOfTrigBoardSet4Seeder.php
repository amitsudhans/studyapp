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

class Class10MathsChapter9ApplicationsOfTrigBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 9: Some Applications of Trigonometry.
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
                'name' => 'Chapter 9: Some Applications of Trigonometry',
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
                'name' => '[Board S4] A tower stands 30 m high. If its shadow is 10√3 m long, what is the Sun\'s elevation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 30/(10√3) = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S4] A flagpole is 12 m tall. From a point 12 m from its base, the angle of elevation of the top is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 12/12 = 1 → θ = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S4] A vertical wall is 8 m high. From a point 8√3 m away, the angle of elevation of the top is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 8/(8√3) = 1/√3 → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S4] A tight rope 30 m long runs from the top of a pole to the ground at 30°. The height of the pole is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 30 sin 30° = 15 m.',
                'options' => [
                    ['15 m', true],
                    ['15√3 m', false],
                    ['30√3 m', false],
                    ['20 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A ladder 12 m long rests against a vertical wall at 60° with the ground. How far is the foot of the ladder from the wall?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 12 cos 60° = 6 m.',
                'options' => [
                    ['6 m', true],
                    ['6√3 m', false],
                    ['6√2 m', false],
                    ['10 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A ramp rises 5 m vertically at an angle of 30° to the ground. The length of the ramp is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 5 / sin 30° = 10 m.',
                'options' => [
                    ['10 m', true],
                    ['5√3 m', false],
                    ['5√2 m', false],
                    ['15 m', false],
                ],
            ],
            [
                'name' => '[Board S4] From the top of a 40 m cliff, the angle of depression of a buoy is 45°. Its distance from the foot of the cliff is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 40 / tan 45° = 40 m.',
                'options' => [
                    ['40 m', true],
                    ['40√3 m', false],
                    ['40√2 m', false],
                    ['20 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A kite is flying at a height of 45 m with its string inclined at 30°. The length of the string is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 45 / sin 30° = 90 m.',
                'options' => [
                    ['90 m', true],
                    ['45√3 m', false],
                    ['45√2 m', false],
                    ['60 m', false],
                ],
            ],
            [
                'name' => '[Board S4] If the length of a shadow is equal to the height of a vertical pole multiplied by √3, the Sun\'s altitude is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 1/√3 → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S4] A 1.5 m tall girl stands 15 m from a building and observes its top at 45° from eye level. The building\'s height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 15 + 1.5 = 16.5 m.',
                'options' => [
                    ['16.5 m', true],
                    ['15 m', false],
                    ['13.5 m', false],
                    ['17.5 m', false],
                ],
            ],
            [
                'name' => '[Board S4] If the distance from a tower foot to an observer is h/√3, then the angle of elevation of the top is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = h/(h/√3) = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S4] A pole casts a shadow of 5 m when the Sun\'s altitude is 60°. Its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 5 tan 60° = 5√3 m.',
                'options' => [
                    ['5√3 m', true],
                    ['5 m', false],
                    ['10 m', false],
                    ['5/√3 m', false],
                ],
            ],
            [
                'name' => '[Board S4] An aeroplane is flying at a height of 2000 m. When it is directly above a point 2000 m from an observer, the angle of elevation is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 2000/2000 = 1 → θ = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S4] If the angle of depression of an object from a 10 m balcony is 30°, the object\'s horizontal distance is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 10 / tan 30° = 10√3 m.',
                'options' => [
                    ['10√3 m', true],
                    ['10/√3 m', false],
                    ['10 m', false],
                    ['20 m', false],
                ],
            ],
            [
                'name' => '[Board S4] The line of sight of an observer looking UP at a hot air balloon lies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Above the horizontal level, creating an angle of elevation.',
                'options' => [
                    ['above the horizontal level', true],
                    ['below the horizontal level', false],
                    ['vertical to the ground', false],
                    ['parallel to the ground', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the straight-line distance from the eye to the top of a 12 m tower if the angle of elevation is 30° (eye at ground level)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 12 / sin 30° = 24 m.',
                'options' => [
                    ['24 m', true],
                    ['12√3 m', false],
                    ['12√2 m', false],
                    ['18 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A vertical rod of length 1 m casts a shadow of 1 m. At the same time, a building casts a shadow of 35 m. Its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sun elevation is 45° → building height = shadow = 35 m.',
                'options' => [
                    ['35 m', true],
                    ['35√3 m', false],
                    ['35√2 m', false],
                    ['17.5 m', false],
                ],
            ],
            [
                'name' => '[Board S4] If the length of a ladder equals twice the distance of its foot from the wall, the angle it makes with the ground is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos θ = d/(2d) = 1/2 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): If a kite\'s string is 40 m long and inclined at 30° to the ground, its vertical height is 20 m. Reason (R): sin 30° = 1/2 and height = length × sin θ.',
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
                'name' => '[Board S4] Assertion (A): The angle of depression from a 10 m tower top to an object 10 m away is 60°. Reason (R): tan 45° = 1 and tan 60° = √3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (tan θ = 10/10 = 1 → θ = 45°). R is true.',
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
                'name' => '[Board S4] A vertical pole is 24 m high. Find the length of its shadow when the Sun\'s altitude is 60°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = 24 / tan 60° = 24/√3 = 8√3 m.',
                'options' => [
                    ['8√3 m', true],
                    ['24√3 m', false],
                    ['12√3 m', false],
                    ['12 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A circus rope is tied from a 15 m pole to the ground making an angle of 30°. Find the length of the rope.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'L = 15 / sin 30° = 30 m.',
                'options' => [
                    ['30 m', true],
                    ['15√3 m', false],
                    ['15√2 m', false],
                    ['25 m', false],
                ],
            ],
            [
                'name' => '[Board S4] From the top of a 42 m cliff, the angle of depression of a buoy is 30°. Find its distance from the foot of the cliff.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = 42 / tan 30° = 42√3 m.',
                'options' => [
                    ['42√3 m', true],
                    ['14√3 m', false],
                    ['42 m', false],
                    ['84 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A 1.7 m tall observer stands 18 m from a pole and sees its top at 45° elevation from eye level. Find the height of the pole.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'h = 18 + 1.7 = 19.7 m.',
                'options' => [
                    ['19.7 m', true],
                    ['18 m', false],
                    ['16.3 m', false],
                    ['20.7 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A ladder 18 m long leans against a wall at 30° with the ground. How high up the wall does it reach?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'h = 18 sin 30° = 9 m.',
                'options' => [
                    ['9 m', true],
                    ['9√3 m', false],
                    ['9√2 m', false],
                    ['12 m', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A tree breaks in a storm and the top touches the ground at 30°, 12 m from its foot. Find the original height of the tree.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Standing = 12/√3 = 4√3 m. Broken = 24/√3 = 8√3 m. Original height = 12√3 m.',
                'options' => [
                    ['12√3 m', true],
                    ['12 m', false],
                    ['8√3 m', false],
                    ['16√3 m', false],
                ],
            ],
            [
                'name' => '[Board S4] From a ground point, the angles of elevation of the bottom and top of a tower fixed on a 30 m building are 45° and 60°. Find the height of the tower.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 30 m. Total height = 30√3 m. Tower = 30(√3 − 1) m.',
                'options' => [
                    ['30(√3 − 1) m', true],
                    ['30(√3 + 1) m', false],
                    ['30√3 m', false],
                    ['15(√3 − 1) m', false],
                ],
            ],
            [
                'name' => '[Board S4] The shadow of a tower is 60 m longer when the Sun\'s altitude is 30° than when it is 60°. Find the tower\'s height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x = 60 → x = 30 m → h = 30√3 m.',
                'options' => [
                    ['30√3 m', true],
                    ['60√3 m', false],
                    ['30 m', false],
                    ['20√3 m', false],
                ],
            ],
            [
                'name' => '[Board S4] From the top of a 12 m building, the angle of elevation of the top of a tower is 60° and the depression of its foot is 45°. Find the tower height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 12 m. Upper part = 12√3 m. Total = 12(√3 + 1) m.',
                'options' => [
                    ['12(√3 + 1) m', true],
                    ['12(√3 − 1) m', false],
                    ['12√3 m', false],
                    ['24 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Two boats are on opposite sides of an 80 m cliff with angles of depression 30° and 45°. Find the distance between the boats.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = 80√3 m, d₂ = 80 m. Total = 80(√3 + 1) m.',
                'options' => [
                    ['80(√3 + 1) m', true],
                    ['80(√3 − 1) m', false],
                    ['160 m', false],
                    ['80√3 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A TV tower stands on one bank of a river. From directly opposite, the elevation is 60°; from 30 m further back, it is 30°. Find the width of the river and tower height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x = 30 → width x = 15 m, height h = 15√3 m.',
                'options' => [
                    ['Width = 15 m, height = 15√3 m', true],
                    ['Width = 30 m, height = 30√3 m', false],
                    ['Width = 15√3 m, height = 15 m', false],
                    ['Width = 20 m, height = 20√3 m', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Two poles of equal heights stand opposite each other across a 120 m wide road. From a point between them, the angles of elevation are 60° and 30°. Find the height of the poles and distances from the point.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4x = 120 → x = 30 m (other = 90 m). Height h = 30√3 m.',
                'options' => [
                    ['Height = 30√3 m; distances = 30 m and 90 m', true],
                    ['Height = 60√3 m; distances = 60 m and 60 m', false],
                    ['Height = 30 m; distances = 30 m and 90 m', false],
                    ['Height = 40√3 m; distances = 40 m and 80 m', false],
                ],
            ],
            [
                'name' => '[Board S4] From the top of a 90 m lighthouse, the angles of depression of two ships on the same side are 30° and 45°. Find the distance between the ships.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '90√3 − 90 = 90(√3 − 1) m.',
                'options' => [
                    ['90(√3 − 1) m', true],
                    ['90(√3 + 1) m', false],
                    ['90√3 m', false],
                    ['45(√3 − 1) m', false],
                ],
            ],
            [
                'name' => '[Board S4] A straight highway leads to a tower. The angle of depression of an approaching car changes from 30° to 60° in 8 seconds. Find the time remaining to reach the tower.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Covers 2x in 8 s → remaining x takes 4 seconds.',
                'options' => [
                    ['4 seconds', true],
                    ['8 seconds', false],
                    ['6 seconds', false],
                    ['2 seconds', false],
                ],
            ],
            [
                'name' => '[Board S4] A statue 2.4 m tall stands on a pedestal. From a point on the ground, the elevation of the top of the statue is 60° and that of the top of the pedestal is 45°. Find the height of the pedestal.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'h(√3 − 1) = 2.4 → h = 1.2(√3 + 1) m.',
                'options' => [
                    ['1.2(√3 + 1) m', true],
                    ['1.2(√3 − 1) m', false],
                    ['2.4(√3 + 1) m', false],
                    ['2.4√3 m', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Kite Flying): A kite is flying at a height of 75 m above the ground with its string inclined at 60°. Find: (i) string length, (ii) horizontal distance from flyer to ground point below kite.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) L = 75 / sin 60° = 150/√3 = 50√3 m. (ii) d = 75 / tan 60° = 25√3 m.',
                'options' => [
                    ['(i) 50√3 m, (ii) 25√3 m', true],
                    ['(i) 75√3 m, (ii) 25√3 m', false],
                    ['(i) 50√3 m, (ii) 50 m', false],
                    ['(i) 150 m, (ii) 75 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Observer & Chimney): A 1.5 m tall boy stands 20 m from a chimney and observes its top at 60° elevation from eye level. Find: (i) vertical height above eye level, (ii) total height of chimney.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 20 tan 60° = 20√3 m. (ii) Total height = (20√3 + 1.5) m.',
                'options' => [
                    ['(i) 20√3 m, (ii) (20√3 + 1.5) m', true],
                    ['(i) 20 m, (ii) 21.5 m', false],
                    ['(i) 20√3 m, (ii) (20√3 − 1.5) m', false],
                    ['(i) 10√3 m, (ii) (10√3 + 1.5) m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Mountain Tram): A tram travels 400 m up a straight slope inclined at 30° to the horizontal. Find: (i) vertical altitude gained, (ii) horizontal distance covered.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h = 400 sin 30° = 200 m. (ii) d = 400 cos 30° = 200√3 m.',
                'options' => [
                    ['(i) 200 m, (ii) 200√3 m', true],
                    ['(i) 200√3 m, (ii) 200 m', false],
                    ['(i) 200 m, (ii) 400 m', false],
                    ['(i) 100 m, (ii) 200√3 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Some Applications of Trigonometry, Board Set-4', $questionsData);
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
