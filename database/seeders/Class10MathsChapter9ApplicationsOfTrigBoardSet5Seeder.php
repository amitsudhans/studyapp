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

class Class10MathsChapter9ApplicationsOfTrigBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 9: Some Applications of Trigonometry.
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
                'name' => '[Board S5] A vertical pole is 14 m tall. Its shadow when the Sun\'s altitude is 45° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's = 14 / tan 45° = 14 m.',
                'options' => [
                    ['14 m', true],
                    ['14√3 m', false],
                    ['7 m', false],
                    ['28 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A tower casts a shadow 15√3 m long when the Sun\'s elevation is 30°. Its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 15√3 × (1/√3) = 15 m.',
                'options' => [
                    ['15 m', true],
                    ['15√3 m', false],
                    ['30 m', false],
                    ['45 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A tower casts a shadow 10 m long when the Sun\'s elevation is 60°. Its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 10 tan 60° = 10√3 m.',
                'options' => [
                    ['10√3 m', true],
                    ['10 m', false],
                    ['20 m', false],
                    ['5√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A 24 m long tight rope connects the top of a pole to the ground at 30°. The height of the pole is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 24 sin 30° = 12 m.',
                'options' => [
                    ['12 m', true],
                    ['12√3 m', false],
                    ['12√2 m', false],
                    ['18 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A ladder 16 m long makes a 60° angle with the ground. How far is its foot from the wall?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 16 cos 60° = 8 m.',
                'options' => [
                    ['8 m', true],
                    ['8√3 m', false],
                    ['8√2 m', false],
                    ['12 m', false],
                ],
            ],
            [
                'name' => '[Board S5] If a kite flies at a height of 30√3 m with string angle 60°, the length of the string is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 30√3 / (√3/2) = 60 m.',
                'options' => [
                    ['60 m', true],
                    ['30 m', false],
                    ['60√3 m', false],
                    ['45 m', false],
                ],
            ],
            [
                'name' => '[Board S5] If the height of a building is 20√3 m and the angle of elevation of its top from a point is 60°, the distance from the foot is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 20√3 / √3 = 20 m.',
                'options' => [
                    ['20 m', true],
                    ['60 m', false],
                    ['20√3 m', false],
                    ['40 m', false],
                ],
            ],
            [
                'name' => '[Board S5] From a balcony 15 m above the ground, the angle of depression of a car is 30°. The car\'s distance from the building is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 15 / tan 30° = 15√3 m.',
                'options' => [
                    ['15√3 m', true],
                    ['5√3 m', false],
                    ['15 m', false],
                    ['30 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A 1.5 m boy looks up at a tree top 11.5 m tall from 10 m away. The angle of elevation from his eyes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = (11.5 − 1.5)/10 = 10/10 = 1 → θ = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S5] If the shadow of a vertical pole shrinks from 10√3 m to 10 m, the Sun\'s elevation has increased from:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Assuming pole height 10 m: tan θ changes from 1/√3 (30°) to 1 (45°).',
                'options' => [
                    ['30° to 45°', true],
                    ['45° to 60°', false],
                    ['30° to 60°', false],
                    ['60° to 30°', false],
                ],
            ],
            [
                'name' => '[Board S5] A ramp of length 10 m rises vertically by 5 m. Its angle of inclination with the horizontal is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin θ = 5/10 = 1/2 → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S5] A straight pole of height 10√2 m is supported by a wire reaching the ground at 45°. The length of the wire is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 10√2 / sin 45° = 10√2 × √2 = 20 m.',
                'options' => [
                    ['20 m', true],
                    ['10 m', false],
                    ['10√2 m', false],
                    ['15 m', false],
                ],
            ],
            [
                'name' => '[Board S5] When two objects are on opposite sides of a tower of height h with angles of depression α and β, the distance between them is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = h cot α + h cot β = h(cot α + cot β).',
                'options' => [
                    ['h(cot α + cot β)', true],
                    ['h(cot α − cot β)', false],
                    ['h(tan α + tan β)', false],
                    ['h(sin α + sin β)', false],
                ],
            ],
            [
                'name' => '[Board S5] When two objects are on the SAME side of a tower of height h with angles of depression α and β (α < β), the distance between them is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = h cot α − h cot β = h(cot α − cot β).',
                'options' => [
                    ['h(cot α − cot β)', true],
                    ['h(cot α + cot β)', false],
                    ['h(tan α + tan β)', false],
                    ['h(cos α − cos β)', false],
                ],
            ],
            [
                'name' => '[Board S5] A 10 m tall vertical stick casts a shadow 10 m long. At the same time, a tower casts a shadow 45 m long. The height of the tower is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sun elevation is 45°, so tower height = shadow = 45 m.',
                'options' => [
                    ['45 m', true],
                    ['45√3 m', false],
                    ['22.5 m', false],
                    ['90 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A boy flies a kite with 50 m of string inclined at 45°. The height of the kite is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 50 sin 45° = 50/√2 = 25√2 m.',
                'options' => [
                    ['25√2 m', true],
                    ['25√3 m', false],
                    ['25 m', false],
                    ['50√2 m', false],
                ],
            ],
            [
                'name' => '[Board S5] If the ratio of the height of a tower to its shadow is √3 : 1, the angle of elevation of the Sun is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S5] The angle of depression of a flower pot on a temple stair from a girl on a balcony (Fig. 9.3) is measured from the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 9.1: Measured from the horizontal level at the observer\'s eye down to the line of sight.',
                'options' => [
                    ['horizontal level through the observer\'s eye', true],
                    ['vertical wall below the balcony', false],
                    ['ground level', false],
                    ['temple stair', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The angle of elevation of the top of a tower increases as an observer walks towards it. Reason (R): Decreasing the horizontal distance increases the ratio height/distance = tan θ.',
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
                'name' => '[Board S5] Assertion (A): For a vertical pole of height h, the shadow length at 60° is longer than at 30°. Reason (R): cot 60° = 1/√3 and cot 30° = √3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (1/√3 < √3, so the shadow at 60° is shorter). R is true.',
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
                'name' => '[Board S5] A vertical building is 30 m tall. Find the distance from its foot to a point on the ground where the angle of elevation of the top is 60°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = 30 / tan 60° = 30/√3 = 10√3 m.',
                'options' => [
                    ['10√3 m', true],
                    ['30√3 m', false],
                    ['15 m', false],
                    ['15√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A ladder 20 m long leans against a vertical wall at 45° to the ground. Find the height it reaches on the wall.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'h = 20 sin 45° = 10√2 m.',
                'options' => [
                    ['10√2 m', true],
                    ['10√3 m', false],
                    ['10 m', false],
                    ['20√2 m', false],
                ],
            ],
            [
                'name' => '[Board S5] From a 28 m cliff top, the angle of depression of a boat is 45°. Find the straight-line distance from the cliff top to the boat.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = 28 / sin 45° = 28√2 m.',
                'options' => [
                    ['28√2 m', true],
                    ['28 m', false],
                    ['28√3 m', false],
                    ['56 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A 1.5 m tall observer stands 25 m from a monument and views its top at 45° elevation from eye level. Find the monument\'s height.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'h = 25 + 1.5 = 26.5 m.',
                'options' => [
                    ['26.5 m', true],
                    ['25 m', false],
                    ['23.5 m', false],
                    ['27.5 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A tight cable connects the top of a 15√3 m pole to the ground at 60°. Find the cable length.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'L = 15√3 / (√3/2) = 30 m.',
                'options' => [
                    ['30 m', true],
                    ['15 m', false],
                    ['30√3 m', false],
                    ['25 m', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] The shadow of a tower is 20 m longer when the Sun\'s altitude is 30° than when it is 60°. Find the height of the tower.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x = 20 → x = 10 m → h = 10√3 m.',
                'options' => [
                    ['10√3 m', true],
                    ['20√3 m', false],
                    ['10 m', false],
                    ['5√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] From the top of a 15 m building, the angle of elevation of the top of a tower is 60° and the depression of its foot is 45°. Find the tower height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 15 m. Total height = 15(√3 + 1) m.',
                'options' => [
                    ['15(√3 + 1) m', true],
                    ['15(√3 − 1) m', false],
                    ['15√3 m', false],
                    ['30 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Two ships are on opposite sides of a 50 m lighthouse with angles of depression 30° and 45°. Find the distance between them.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = 50√3 m, d₂ = 50 m. Total = 50(√3 + 1) m.',
                'options' => [
                    ['50(√3 + 1) m', true],
                    ['50(√3 − 1) m', false],
                    ['100 m', false],
                    ['50√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] From a ground point, the angles of elevation of the bottom and top of a flagstaff fixed on a 25 m building are 45° and 60°. Find the height of the flagstaff.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 25 m. Total = 25√3 m. Flagstaff = 25(√3 − 1) m.',
                'options' => [
                    ['25(√3 − 1) m', true],
                    ['25(√3 + 1) m', false],
                    ['25√3 m', false],
                    ['50 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A tree breaks in a storm and the top touches the ground at 30°, 6 m from its foot. Find the original height of the tree.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Standing = 6/√3 = 2√3 m. Broken = 12/√3 = 4√3 m. Total = 6√3 m.',
                'options' => [
                    ['6√3 m', true],
                    ['6 m', false],
                    ['4√3 m', false],
                    ['8√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] From a point on a bridge 5 m above a river, the angles of depression of opposite banks are 30° and 45°. Find the width of the river.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Width = 5(√3 + 1) m.',
                'options' => [
                    ['5(√3 + 1) m', true],
                    ['5(√3 − 1) m', false],
                    ['10 m', false],
                    ['10√3 m', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Two poles of equal height stand opposite each other on either side of a 60 m wide road. From a point between them, the angles of elevation are 60° and 30°. Find the height of the poles and distances from the point.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4x = 60 → x = 15 m (other = 45 m). Height = 15√3 m.',
                'options' => [
                    ['Height = 15√3 m; distances = 15 m and 45 m', true],
                    ['Height = 30√3 m; distances = 30 m and 30 m', false],
                    ['Height = 15 m; distances = 15 m and 45 m', false],
                    ['Height = 20√3 m; distances = 20 m and 40 m', false],
                ],
            ],
            [
                'name' => '[Board S5] The angle of elevation of a jet plane from a point on the ground is 60°. After 10 seconds of level flight, it is 30°. If the jet flies at a constant height of 1000√3 m, find its speed in m/s.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = 1000 m, d₂ = 3000 m → distance = 2000 m in 10 s → speed = 200 m/s.',
                'options' => [
                    ['200 m/s', true],
                    ['150 m/s', false],
                    ['100 m/s', false],
                    ['250 m/s', false],
                ],
            ],
            [
                'name' => '[Board S5] A car moves toward a tower on a straight highway at uniform speed. The angle of depression changes from 30° to 60° in 18 seconds. How long will it take to reach the tower from this point?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Car covers 2x in 18 s → remaining x takes 9 seconds.',
                'options' => [
                    ['9 seconds', true],
                    ['18 seconds', false],
                    ['6 seconds', false],
                    ['12 seconds', false],
                ],
            ],
            [
                'name' => '[Board S5] From the top of a 60 m high building, the angles of depression of the top and bottom of a lamp-post are 30° and 60° respectively. Find the height of the lamp-post.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Horizontal distance d = 60 / tan 60° = 20√3 m. Drop to lamp-post top = d tan 30° = 20 m. Lamp-post height = 60 − 20 = 40 m.',
                'options' => [
                    ['40 m', true],
                    ['30 m', false],
                    ['20 m', false],
                    ['45 m', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Harbour Lighthouse): A 50 m tall lighthouse spots two boats on the same side at angles of depression 45° and 30°. Find: (i) distance to the closer boat, (ii) distance between the two boats.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Closer boat = 50 / tan 45° = 50 m. (ii) Farther boat = 50√3 m → gap = 50(√3 − 1) m.',
                'options' => [
                    ['(i) 50 m, (ii) 50(√3 − 1) m', true],
                    ['(i) 50 m, (ii) 50(√3 + 1) m', false],
                    ['(i) 50√3 m, (ii) 50 m', false],
                    ['(i) 50 m, (ii) 25√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Hot Air Balloon): A 1.5 m tall observer watches a balloon moving horizontally at a height of 61.5 m. Its angle of elevation drops from 60° to 30°. Find: (i) height above eye level, (ii) distance travelled by the balloon.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 61.5 − 1.5 = 60 m. (ii) Distance = 60(√3 − 1/√3) = 40√3 m.',
                'options' => [
                    ['(i) 60 m, (ii) 40√3 m', true],
                    ['(i) 60 m, (ii) 60√3 m', false],
                    ['(i) 61.5 m, (ii) 40√3 m', false],
                    ['(i) 60 m, (ii) 20√3 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Solar Panel Stand): A solar panel is tilted at 30° to the horizontal roof with its higher edge raised 1.2 m above the roof. Find: (i) length of the slanted panel, (ii) horizontal shadow footprint on the roof.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) L = 1.2 / sin 30° = 2.4 m. (ii) d = 1.2 / tan 30° = 1.2√3 m.',
                'options' => [
                    ['(i) 2.4 m, (ii) 1.2√3 m', true],
                    ['(i) 1.2√3 m, (ii) 2.4 m', false],
                    ['(i) 2.4 m, (ii) 1.2 m', false],
                    ['(i) 2.0 m, (ii) 1.2√3 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Some Applications of Trigonometry, Board Set-5', $questionsData);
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
