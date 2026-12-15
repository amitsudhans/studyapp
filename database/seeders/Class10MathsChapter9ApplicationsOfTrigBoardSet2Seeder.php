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

class Class10MathsChapter9ApplicationsOfTrigBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 9: Some Applications of Trigonometry.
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
                'name' => '[Board S2] A 6 m high pole casts a shadow 2√3 m long on the ground. What is the Sun\'s elevation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 6/(2√3) = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S2] A vertical tower stands 20 m tall. From a point 20 m from its foot on level ground, the angle of elevation of the top is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 20/20 = 1 → θ = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S2] A rope 12 m long is stretched from the top of a pole to the ground, making a 30° angle with the ground. The height of the pole is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 12 sin 30° = 6 m.',
                'options' => [
                    ['6 m', true],
                    ['6√3 m', false],
                    ['12√3 m', false],
                    ['8 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A ladder 10 m long reaches a window at a height of 5√3 m above the ground. The angle the ladder makes with the ground is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin θ = (5√3)/10 = √3/2 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S2] From the top of a 25 m cliff, the angle of depression of a boat is 45°. The distance of the boat from the base of the cliff is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 25 / tan 45° = 25 m.',
                'options' => [
                    ['25 m', true],
                    ['25√3 m', false],
                    ['25√2 m', false],
                    ['50 m', false],
                ],
            ],
            [
                'name' => '[Board S2] If the length of the shadow of a tree is 1/√3 times its height, the Sun\'s elevation is:',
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
                'name' => '[Board S2] A ramp of length 8 m is inclined at 30° to the horizontal. What vertical height does it reach?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 8 sin 30° = 4 m.',
                'options' => [
                    ['4 m', true],
                    ['4√3 m', false],
                    ['4√2 m', false],
                    ['6 m', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the horizontal distance from the foot of a 12 m tower to a point where the angle of elevation of the top is 60°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 12 / tan 60° = 12/√3 = 4√3 m.',
                'options' => [
                    ['4√3 m', true],
                    ['12√3 m', false],
                    ['6√3 m', false],
                    ['12 m', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the horizontal distance from the foot of a 10 m tower to a point where the angle of elevation of the top is 30°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 10 / tan 30° = 10√3 m.',
                'options' => [
                    ['10√3 m', true],
                    ['10/√3 m', false],
                    ['20 m', false],
                    ['5√3 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A kite string of length 80 m is inclined at 30° to the ground (no slack). The kite\'s height above the ground is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 80 sin 30° = 40 m.',
                'options' => [
                    ['40 m', true],
                    ['40√3 m', false],
                    ['80√3 m', false],
                    ['60 m', false],
                ],
            ],
            [
                'name' => '[Board S2] If the angle of elevation of a kite is 60° and the length of the string is 100 m, its height above the ground is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 100 sin 60° = 50√3 m.',
                'options' => [
                    ['50√3 m', true],
                    ['50 m', false],
                    ['100/√3 m', false],
                    ['50√2 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A 1.6 m tall girl looks at the top of a wall 11.6 m tall from a distance of 10 m. The angle of elevation from her eyes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Vertical rise = 11.6 − 1.6 = 10 m. tan θ = 10/10 = 1 → θ = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S2] If a building is 18 m tall and casts a shadow of 6√3 m, the angle of depression of the tip of the shadow from the top is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = 18/(6√3) = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S2] Which three pieces of information are needed to find the height of a minar using an observer\'s eye? (Section 9.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 9.1 lists: (i) distance from the foot, (ii) angle of elevation of the top, and (iii) height of the observer.',
                'options' => [
                    ['Distance from foot, angle of elevation, and observer\'s height', true],
                    ['Only angle of elevation and mass of observer', false],
                    ['Width of minar and temperature', false],
                    ['Only distance from foot', false],
                ],
            ],
            [
                'name' => '[Board S2] A boy standing 20 m from a vertical pole sees its top at 45°. If he moves back to 40 m, the tangent of the new angle of elevation is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Pole height = 20 m. At 40 m, tan θ = 20/40 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1', false],
                    ['2', false],
                    ['√3/2', false],
                ],
            ],
            [
                'name' => '[Board S2] The line of sight of an observer looking DOWN at a boat from a lighthouse lies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Below the horizontal level, forming an angle of depression.',
                'options' => [
                    ['below the horizontal level', true],
                    ['above the horizontal level', false],
                    ['along the vertical line', false],
                    ['parallel to the ground', false],
                ],
            ],
            [
                'name' => '[Board S2] A 20 m tall pole casts a shadow of length 20√3 m at 30° Sun elevation. At 45°, its shadow length will be:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At 45°, shadow = height = 20 m.',
                'options' => [
                    ['20 m', true],
                    ['20√3 m', false],
                    ['10 m', false],
                    ['40 m', false],
                ],
            ],
            [
                'name' => '[Board S2] The diagonal line connecting the top of a 9 m pole to a ground peg 9√3 m away has length:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9² + 243) = √324 = 18 m.',
                'options' => [
                    ['18 m', true],
                    ['12 m', false],
                    ['15 m', false],
                    ['9√2 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): At a Sun elevation of 45°, the shadow of any vertical tower equals its height. Reason (R): tan 45° = 1.',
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
                'name' => '[Board S2] Assertion (A): As an observer moves AWAY from a vertical building, the angle of elevation increases. Reason (R): tan θ = height / distance.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (as distance increases, height/distance decreases, so θ decreases). R is true.',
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
                'name' => '[Board S2] A vertical tower is 18 m high. Find the length of its shadow when the Sun\'s altitude is 30°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = 18 / tan 30° = 18√3 m.',
                'options' => [
                    ['18√3 m', true],
                    ['6√3 m', false],
                    ['18 m', false],
                    ['9√3 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A ladder rests against a wall making an angle of 30° with the wall. If the foot of the ladder is 5 m from the wall, find the length of the ladder.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Angle with wall is 30° → sin 30° = 5/L → L = 10 m.',
                'options' => [
                    ['10 m', true],
                    ['5√3 m', false],
                    ['10/√3 m', false],
                    ['5√2 m', false],
                ],
            ],
            [
                'name' => '[Board S2] From the top of a 50 m lighthouse, the angle of depression of a ship is 30°. Find the distance of the ship from the foot of the lighthouse.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = 50 / tan 30° = 50√3 m.',
                'options' => [
                    ['50√3 m', true],
                    ['50/√3 m', false],
                    ['50 m', false],
                    ['100 m', false],
                ],
            ],
            [
                'name' => '[Board S2] An observer 1.8 m tall is 20 m from a vertical pillar. The angle of elevation of the top from his eyes is 45°. Find the height of the pillar.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Height = 20 tan 45° + 1.8 = 21.8 m.',
                'options' => [
                    ['21.8 m', true],
                    ['20 m', false],
                    ['18.2 m', false],
                    ['22.8 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A guy wire attached to a vertical pole 12 m high is anchored to the ground at 60°. Find the length of the wire.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'L = 12 / sin 60° = 24/√3 = 8√3 m.',
                'options' => [
                    ['8√3 m', true],
                    ['12√3 m', false],
                    ['6√3 m', false],
                    ['24 m', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] A tree breaks at a height of 6 m from the ground and its top touches the ground at an angle of 30°. Find the original height of the tree.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Broken part = 6 / sin 30° = 12 m. Original height = 6 + 12 = 18 m.',
                'options' => [
                    ['18 m', true],
                    ['12 m', false],
                    ['6√3 m', false],
                    ['12 + 6√3 m', false],
                ],
            ],
            [
                'name' => '[Board S2] From a point on the ground, the angles of elevation of the bottom and top of a water tank placed on a 15 m building are 45° and 60°. Find the height of the tank.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 15 m. Total height = 15√3 m. Tank height = 15(√3 − 1) m.',
                'options' => [
                    ['15(√3 − 1) m', true],
                    ['15(√3 + 1) m', false],
                    ['15√3 m', false],
                    ['30 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Two ships are on opposite sides of a 60 m lighthouse. Their angles of depression from the top are 45° and 60°. Find the distance between the two ships.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = 60 m; d₂ = 60/√3 = 20√3 m. Total = 60 + 20√3 = 20(3 + √3) m.',
                'options' => [
                    ['20(3 + √3) m', true],
                    ['20(3 − √3) m', false],
                    ['60(√3 + 1) m', false],
                    ['60(√3 − 1) m', false],
                ],
            ],
            [
                'name' => '[Board S2] The shadow of a flagstaff is 30 m longer when the Sun\'s altitude is 30° than when it is 60°. Find the height of the flagstaff.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'h = x√3 and h = (x + 30)/√3 → 2x = 30 → x = 15 m → h = 15√3 m.',
                'options' => [
                    ['15√3 m', true],
                    ['30√3 m', false],
                    ['15 m', false],
                    ['10√3 m', false],
                ],
            ],
            [
                'name' => '[Board S2] From the top of a 10 m building, the angle of elevation of the top of a tower is 60° and the angle of depression of its foot is 45°. Find the height of the tower.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 10 m. Upper part = 10√3 m. Total height = 10(√3 + 1) m.',
                'options' => [
                    ['10(√3 + 1) m', true],
                    ['10(√3 − 1) m', false],
                    ['10√3 m', false],
                    ['20 m', false],
                ],
            ],
            [
                'name' => '[Board S2] An aeroplane flying horizontally at a height of 3000 m passes vertically above another plane. From a ground point, their angles of elevation are 60° and 45°. Find the vertical distance between the two planes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Horizontal distance = 3000 / tan 60° = 1000√3 m. Lower plane height = 1000√3 tan 45° = 1000√3 m. Vertical distance = 3000 − 1000√3 = 1000(3 − √3) m.',
                'options' => [
                    ['1000(3 − √3) m', true],
                    ['1000(√3 − 1) m', false],
                    ['1000(3 + √3) m', false],
                    ['1500 m', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Two poles of equal height stand opposite each other on either side of a 100 m wide road. From a point between them, angles of elevation of their tops are 60° and 30°. Find the height of the poles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'h = x√3 = (100 − x)/√3 → 4x = 100 → x = 25 m → h = 25√3 m.',
                'options' => [
                    ['25√3 m', true],
                    ['50√3 m', false],
                    ['25 m', false],
                    ['20√3 m', false],
                ],
            ],
            [
                'name' => '[Board S2] The angle of elevation of an aeroplane from a point on the ground is 60°. After 15 seconds of horizontal flight, the angle changes to 30°. If the plane flies at a constant height of 1500√3 m, find its speed in km/h.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = 1500 m, d₂ = 4500 m → distance = 3000 m in 15 s = 200 m/s = 200 × 18/5 = 720 km/h.',
                'options' => [
                    ['720 km/h', true],
                    ['600 km/h', false],
                    ['540 km/h', false],
                    ['800 km/h', false],
                ],
            ],
            [
                'name' => '[Board S2] From the top of a 100 m high cliff, the angles of depression of two boats on the same side are 30° and 45°. Find the distance between the boats.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = 100 m, d₂ = 100√3 m. Distance = 100(√3 − 1) m.',
                'options' => [
                    ['100(√3 − 1) m', true],
                    ['100(√3 + 1) m', false],
                    ['100√3 m', false],
                    ['50(√3 − 1) m', false],
                ],
            ],
            [
                'name' => '[Board S2] A man standing on the top of a tower sees a car approaching at a uniform speed. Its angle of depression changes from 30° to 60° in 12 seconds. How much more time will it take to reach the foot of the tower?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Car covers 2x in 12 s → remaining distance x takes 6 seconds.',
                'options' => [
                    ['6 seconds', true],
                    ['12 seconds', false],
                    ['4 seconds', false],
                    ['8 seconds', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Bridge Across River): From a point on a bridge 6 m above the river banks, the angles of depression of the opposite banks are 30° and 45°. Find: (i) distance to the 30° bank, (ii) total width of the river.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AD = 6√3 m. (ii) BD = 6 m → AB = 6(√3 + 1) m.',
                'options' => [
                    ['(i) 6√3 m, (ii) 6(√3 + 1) m', true],
                    ['(i) 6 m, (ii) 6(√3 + 1) m', false],
                    ['(i) 6√3 m, (ii) 6(√3 − 1) m', false],
                    ['(i) 12 m, (ii) 18 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Wind Turbine): A wind turbine tower stands on level ground. From a point 40 m away, the elevation of the hub is 45° and that of the top blade tip is 60°. Find: (i) hub height, (ii) length of the blade.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Hub height = 40 tan 45° = 40 m. (ii) Tip height = 40√3 m → blade = 40(√3 − 1) m.',
                'options' => [
                    ['(i) 40 m, (ii) 40(√3 − 1) m', true],
                    ['(i) 40 m, (ii) 40√3 m', false],
                    ['(i) 40√3 m, (ii) 40 m', false],
                    ['(i) 40 m, (ii) 40(√3 + 1) m', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Drone Survey): A drone hovers at a height of 50√3 m above a field. A survey marker is at a distance of 50 m from the point directly below the drone. Find: (i) angle of depression of the marker, (ii) straight-line distance from drone to marker.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) tan θ = (50√3)/50 = √3 → θ = 60°. (ii) d = √[(50√3)² + 50²] = √10000 = 100 m.',
                'options' => [
                    ['(i) 60°, (ii) 100 m', true],
                    ['(i) 30°, (ii) 100 m', false],
                    ['(i) 60°, (ii) 50√2 m', false],
                    ['(i) 45°, (ii) 100 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Some Applications of Trigonometry, Board Set-2', $questionsData);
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
