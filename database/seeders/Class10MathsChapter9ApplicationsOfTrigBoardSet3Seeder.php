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

class Class10MathsChapter9ApplicationsOfTrigBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 9: Some Applications of Trigonometry.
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
                'name' => '[Board S3] A vertical pole is 15 m tall. If the Sun\'s elevation is 45°, the length of its shadow is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's = 15 / tan 45° = 15 m.',
                'options' => [
                    ['15 m', true],
                    ['15√3 m', false],
                    ['15√2 m', false],
                    ['7.5 m', false],
                ],
            ],
            [
                'name' => '[Board S3] From a point 25√3 m away from a tower, the angle of elevation of the top is 30°. The height of the tower is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 25√3 × (1/√3) = 25 m.',
                'options' => [
                    ['25 m', true],
                    ['25√3 m', false],
                    ['50 m', false],
                    ['75 m', false],
                ],
            ],
            [
                'name' => '[Board S3] From a point 18 m away from a vertical building, the angle of elevation of the top is 60°. The building height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 18√3 m.',
                'options' => [
                    ['18√3 m', true],
                    ['6√3 m', false],
                    ['18 m', false],
                    ['36 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A 16 m long tight string connects a kite to the ground at 30°. The kite\'s altitude is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 16 sin 30° = 8 m.',
                'options' => [
                    ['8 m', true],
                    ['8√3 m', false],
                    ['8√2 m', false],
                    ['12 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A ladder leaning against a wall makes a 45° angle with the ground and reaches 7 m up the wall. The length of the ladder is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 7 / sin 45° = 7√2 m.',
                'options' => [
                    ['7√2 m', true],
                    ['7√3 m', false],
                    ['14 m', false],
                    ['7 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A boat is 30 m from the base of a cliff. If the angle of depression of the boat from the top is 60°, the height of the cliff is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 30 tan 60° = 30√3 m.',
                'options' => [
                    ['30√3 m', true],
                    ['10√3 m', false],
                    ['30 m', false],
                    ['60 m', false],
                ],
            ],
            [
                'name' => '[Board S3] If a vertical pole of height 10 m casts a shadow of length 10√3 m, the angle of elevation of the Sun is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 10/(10√3) = 1/√3 → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S3] A 1.5 m boy looks up at a tower top at 45° from 18.5 m away. The height of the tower is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 18.5 + 1.5 = 20 m.',
                'options' => [
                    ['20 m', true],
                    ['18.5 m', false],
                    ['17 m', false],
                    ['21.5 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A guy wire is tied 8 m above the ground and anchored at a 60° angle to the ground. Its length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 8 / sin 60° = 16/√3 m.',
                'options' => [
                    ['16/√3 m', true],
                    ['8√3 m', false],
                    ['16 m', false],
                    ['4√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] If two vertical poles of heights a and b stand at distance c apart, the angle of elevation of the top of the second from the foot of the first has tangent:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = b / c.',
                'options' => [
                    ['b / c', true],
                    ['a / c', false],
                    ['c / b', false],
                    ['(a + b) / c', false],
                ],
            ],
            [
                'name' => '[Board S3] Which angle is formed when you look UP at a flying aeroplane from the ground?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking above the horizontal gives an angle of elevation.',
                'options' => [
                    ['Angle of elevation', true],
                    ['Angle of depression', false],
                    ['Right angle', false],
                    ['Reflex angle', false],
                ],
            ],
            [
                'name' => '[Board S3] The shadow of a pole is shortest when the Sun\'s altitude is closest to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's = h cot θ → smallest when θ is largest (90°, shadow = 0).',
                'options' => [
                    ['90°', true],
                    ['30°', false],
                    ['45°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S3] A slide of length 6 m is inclined at 30° to the ground. The height of its top above ground is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 6 sin 30° = 3 m.',
                'options' => [
                    ['3 m', true],
                    ['3√3 m', false],
                    ['3√2 m', false],
                    ['4 m', false],
                ],
            ],
            [
                'name' => '[Board S3] If a tower casts a shadow of 24 m at a Sun elevation of 45°, its shadow at 60° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 24 m. At 60°, s = 24/√3 = 8√3 m.',
                'options' => [
                    ['8√3 m', true],
                    ['24√3 m', false],
                    ['12√3 m', false],
                    ['12 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A line drawn from the top of a 10 m wall to a ground point 10 m away makes what angle with the vertical wall?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Isosceles right triangle → angle = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the height of a building if the angle of elevation of its top from a point 50 m away is 30°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 50 tan 30° = 50/√3 m.',
                'options' => [
                    ['50/√3 m', true],
                    ['50√3 m', false],
                    ['25 m', false],
                    ['100 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A ladder of length 10√2 m makes an angle of 45° with the ground. The distance of its foot from the wall is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 10√2 cos 45° = 10 m.',
                'options' => [
                    ['10 m', true],
                    ['10√2 m', false],
                    ['5 m', false],
                    ['20 m', false],
                ],
            ],
            [
                'name' => '[Board S3] If the height of a vertical tower is doubled, the ratio of its new shadow length to its original shadow length (at the same Sun elevation) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shadow is directly proportional to height: 2 : 1.',
                'options' => [
                    ['2 : 1', true],
                    ['4 : 1', false],
                    ['1 : 2', false],
                    ['√2 : 1', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The height of a tree is 20 m if its shadow is 20 m at 45° Sun elevation. Reason (R): At 45°, the opposite and adjacent sides of a right triangle are equal.',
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
                'name' => '[Board S3] Assertion (A): The angle of elevation of the Sun can exceed 90°. Reason (R): In a right triangle formed by a vertical pole and its shadow, the Sun\'s elevation is an acute angle (or 90° at overhead noon).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (0° ≤ elevation ≤ 90°). R is true.',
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
                'name' => '[Board S3] A kite flies at a height of 90 m. If its string makes an angle of 30° with the ground, find the length of the string.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'L = 90 / sin 30° = 180 m.',
                'options' => [
                    ['180 m', true],
                    ['90√3 m', false],
                    ['45 m', false],
                    ['90√2 m', false],
                ],
            ],
            [
                'name' => '[Board S3] From the top of a 36 m building, the angle of depression of a parked car is 60°. Find the distance of the car from the foot of the building.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = 36 / tan 60° = 36/√3 = 12√3 m.',
                'options' => [
                    ['12√3 m', true],
                    ['36√3 m', false],
                    ['18 m', false],
                    ['24√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A 2 m tall observer is 28 m from a tower. The angle of elevation of the top from his eyes is 45°. Find the tower\'s height.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'h = 28 tan 45° + 2 = 30 m.',
                'options' => [
                    ['30 m', true],
                    ['28 m', false],
                    ['26 m', false],
                    ['32 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the angle of elevation of the top of a 9√3 m tall pole from a point 9 m from its base.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'tan θ = (9√3)/9 = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S3] A ladder 14 m long leans against a wall at an angle of 60° with the ground. Find the distance of the foot of the ladder from the wall.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = 14 cos 60° = 7 m.',
                'options' => [
                    ['7 m', true],
                    ['7√3 m', false],
                    ['7√2 m', false],
                    ['10 m', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] A vertical tower stands on level ground. When the Sun\'s altitude changes from 60° to 30°, the shadow lengthens by 50 m. Find the tower\'s height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'h = x√3 = (x + 50)/√3 → 2x = 50 → x = 25 → h = 25√3 m.',
                'options' => [
                    ['25√3 m', true],
                    ['50√3 m', false],
                    ['25 m', false],
                    ['50/√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A 12 m tree breaks and its top touches the ground at 30°. Find the height above ground where it broke.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let break height = h. Broken part = 12 − h. sin 30° = h/(12 − h) → 2h = 12 − h → 3h = 12 → h = 4 m.',
                'options' => [
                    ['4 m', true],
                    ['6 m', false],
                    ['3 m', false],
                    ['5 m', false],
                ],
            ],
            [
                'name' => '[Board S3] From the top of a 20 m tall building, the angle of elevation of the top of a cable tower is 60° and the angle of depression of its foot is 45°. Find the tower\'s height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 20 m. Total height = 20 + 20√3 = 20(√3 + 1) m.',
                'options' => [
                    ['20(√3 + 1) m', true],
                    ['20(√3 − 1) m', false],
                    ['20√3 m', false],
                    ['40 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Two men on opposite sides of a 40 m high tower see its top at angles of elevation 45° and 30°. Find the distance between the two men.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = 40 m; d₂ = 40√3 m. Total = 40(√3 + 1) m.',
                'options' => [
                    ['40(√3 + 1) m', true],
                    ['40(√3 − 1) m', false],
                    ['80 m', false],
                    ['40√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] From a point on the ground, the angles of elevation of the bottom and top of a 10 m flagstaff on a building are 45° and 60°. Find the height of the building.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let building = h = d. h + 10 = h√3 → h(√3 − 1) = 10 → h = 5(√3 + 1) m.',
                'options' => [
                    ['5(√3 + 1) m', true],
                    ['5(√3 − 1) m', false],
                    ['10(√3 + 1) m', false],
                    ['10√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] The angle of elevation of the top of a hill from the foot of a tower is 60° and that of the top of the tower from the foot of the hill is 30°. If the tower is 45 m high, find the height of the hill.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 45√3 m. Hill height = d tan 60° = 45√3 × √3 = 135 m.',
                'options' => [
                    ['135 m', true],
                    ['90 m', false],
                    ['105 m', false],
                    ['120 m', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Two poles of heights 12 m and 22 m stand vertically on a plane ground. If the distance between their feet is 24 m, find the distance between their tops.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Vertical difference = 22 − 12 = 10 m, horizontal distance = 24 m. Distance = √(10² + 24²) = √676 = 26 m.',
                'options' => [
                    ['26 m', true],
                    ['25 m', false],
                    ['28 m', false],
                    ['24 m', false],
                ],
            ],
            [
                'name' => '[Board S3] From the top of a 120 m lighthouse, the angles of depression of two ships on the same side are 30° and 45°. Find the distance between the ships.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = 120 m, d₂ = 120√3 m. Distance = 120(√3 − 1) m.',
                'options' => [
                    ['120(√3 − 1) m', true],
                    ['120(√3 + 1) m', false],
                    ['60(√3 − 1) m', false],
                    ['120√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A car on a straight road moves toward a tower at uniform speed. The angle of depression from the top changes from 30° to 60° in 10 seconds. Find the remaining time to reach the tower.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Distance covered in 10 s is 2x → remaining distance x takes 5 seconds.',
                'options' => [
                    ['5 seconds', true],
                    ['10 seconds', false],
                    ['3 seconds', false],
                    ['7 seconds', false],
                ],
            ],
            [
                'name' => '[Board S3] A 1.6 m tall girl spots a balloon moving horizontally at a height of 46.6 m. As it moves away, the elevation drops from 60° to 30°. Find the distance travelled by the balloon.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Effective height = 46.6 − 1.6 = 45 m. Distance = 45(√3 − 1/√3) = 45 × (2/√3) = 30√3 m.',
                'options' => [
                    ['30√3 m', true],
                    ['45√3 m', false],
                    ['15√3 m', false],
                    ['60 m', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Watchtower): From a watchtower 30 m tall, a ranger spots a jeep at an angle of depression of 30° and a campfire at 45° on opposite sides. Find: (i) distance to campfire, (ii) distance to jeep.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Campfire: 30 / tan 45° = 30 m. (ii) Jeep: 30 / tan 30° = 30√3 m.',
                'options' => [
                    ['(i) 30 m, (ii) 30√3 m', true],
                    ['(i) 30√3 m, (ii) 30 m', false],
                    ['(i) 30 m, (ii) 60 m', false],
                    ['(i) 15 m, (ii) 30√3 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Park Slides): A park has a small slide of height 2 m inclined at 30° and a taller slide of height 4 m inclined at 60°. Find the length of: (i) the small slide, (ii) the taller slide.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 / sin 30° = 4 m. (ii) 4 / sin 60° = 8/√3 m.',
                'options' => [
                    ['(i) 4 m, (ii) 8/√3 m', true],
                    ['(i) 4 m, (ii) 4√3 m', false],
                    ['(i) 2√3 m, (ii) 8/√3 m', false],
                    ['(i) 4 m, (ii) 8 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Cable Car): A cable car starts from ground station A and rises at 30° to a hill station B at height 150 m. Find: (i) length of the cable AB, (ii) horizontal distance from A to directly beneath B.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AB = 150 / sin 30° = 300 m. (ii) Horizontal = 150 / tan 30° = 150√3 m.',
                'options' => [
                    ['(i) 300 m, (ii) 150√3 m', true],
                    ['(i) 150√3 m, (ii) 300 m', false],
                    ['(i) 300 m, (ii) 150 m', false],
                    ['(i) 250 m, (ii) 150√3 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Some Applications of Trigonometry, Board Set-3', $questionsData);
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
