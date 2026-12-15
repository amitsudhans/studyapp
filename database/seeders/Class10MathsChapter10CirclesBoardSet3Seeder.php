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

class Class10MathsChapter10CirclesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 10: Circles.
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
                'name' => 'Chapter 10: Circles',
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
                'name' => '[Board S3] A tangent PQ at point P of a circle of radius 6 cm meets a line through centre O at Q such that OQ = 10 cm. PQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(10² − 6²) = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['6 cm', false],
                    ['7 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two parallel tangents to a circle are separated by 18 cm. The radius of the circle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 18/2 = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['18 cm', false],
                    ['6 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If ∠POQ = 130° for two tangents TP, TQ from T, then ∠PTQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° − 130° = 50°.',
                'options' => [
                    ['50°', true],
                    ['60°', false],
                    ['40°', false],
                    ['130°', false],
                ],
            ],
            [
                'name' => '[Board S3] If tangents PA and PB meet at 100°, then ∠AOB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° − 100° = 80°.',
                'options' => [
                    ['80°', true],
                    ['100°', false],
                    ['50°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S3] If tangents PA and PB meet at 100°, then ∠POA equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠AOB = 80° → ∠POA = 40°.',
                'options' => [
                    ['40°', true],
                    ['50°', false],
                    ['80°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S3] The radius of a circle is 9 cm. From a point 15 cm from the centre, the length of the tangent is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(15² − 9²) = √144 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['10 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A line intersecting a circle in exactly one point is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Definition: tangent.',
                'options' => [
                    ['tangent', true],
                    ['secant', false],
                    ['chord', false],
                    ['diameter', false],
                ],
            ],
            [
                'name' => '[Board S3] How many common tangents do two circles touching internally have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only 1 common tangent at their point of contact.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] How many common tangents do two concentric circles have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No line can be tangent to both concentric circles → 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S3] If two tangents from an external point P to a circle have length 11 cm each, and OP = 13 cm, then the radius squared r² is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r² = 13² − 11² = 169 − 121 = 48.',
                'options' => [
                    ['48', true],
                    ['24', false],
                    ['2', false],
                    ['64', false],
                ],
            ],
            [
                'name' => '[Board S3] In a quadrilateral ABCD circumscribing a circle, AB = 12 cm, BC = 10 cm, and AD = 8 cm. Then CD equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + CD = 8 + 10 = 18 → CD = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['8 cm', false],
                    ['7 cm', false],
                    ['5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If TP and TQ are tangents from T to a circle with centre O and ∠OPT = 90°, then ∠POT + ∠PTO equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In right △OPT, the two acute angles sum to 90°.',
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['60°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the length of the chord of a circle of radius 10 cm touching a concentric circle of radius 6 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2√(100 − 36) = 2 × 8 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In △TPQ where TP and TQ are tangents from external point T, △TPQ is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since TP = TQ (Theorem 10.2), △TPQ is isosceles.',
                'options' => [
                    ['isosceles', true],
                    ['equilateral always', false],
                    ['scalene', false],
                    ['right-angled always', false],
                ],
            ],
            [
                'name' => '[Board S3] If ∠OPQ = 20° where TP, TQ are tangents from T, then ∠PTQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Example 2, ∠PTQ = 2∠OPQ = 40°.',
                'options' => [
                    ['40°', true],
                    ['20°', false],
                    ['70°', false],
                    ['80°', false],
                ],
            ],
            [
                'name' => '[Board S3] If two tangents PA and PB to a circle of radius 5 cm are perpendicular to each other, then PA equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OAPB is a square of side 5 cm → PA = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['5√2 cm', false],
                    ['10 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A chord of a circle is always contained in a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Extending a chord gives a line intersecting the circle at two points (a secant).',
                'options' => [
                    ['secant', true],
                    ['tangent', false],
                    ['non-intersecting line', false],
                    ['normal', false],
                ],
            ],
            [
                'name' => '[Board S3] The angle between two tangents drawn from an external point to a circle is ________ to the angle subtended by the chord of contact at the centre.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex 10.2, Q10: supplementary (sum = 180°).',
                'options' => [
                    ['supplementary', true],
                    ['complementary', false],
                    ['equal', false],
                    ['twice', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): A tangent at any point of a circle is perpendicular to the radius through the point of contact. Reason (R): The radius through the point of contact is the shortest distance from the centre to the tangent line.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Theorem 10.1 proof).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): Every parallelogram circumscribing a circle is a rectangle. Reason (R): In a quadrilateral circumscribing a circle, AB + CD = AD + BC.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (it is a rhombus, not necessarily a rectangle). R is true.',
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
                'name' => '[Board S3] Two tangents PA and PB are drawn from P to a circle of radius 9 cm. If OP = 15 cm, find PA + PB.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'PA = PB = √(15² − 9²) = 12 cm → PA + PB = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A chord of a circle of radius 25 cm touches a concentric circle of radius 7 cm. Find its length.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2√(25² − 7²) = 2 × 24 = 48 cm.',
                'options' => [
                    ['48 cm', true],
                    ['24 cm', false],
                    ['32 cm', false],
                    ['50 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If two tangents TP and TQ meet at 84°, find ∠OPQ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By Example 2, ∠OPQ = 84°/2 = 42°.',
                'options' => [
                    ['42°', true],
                    ['84°', false],
                    ['48°', false],
                    ['96°', false],
                ],
            ],
            [
                'name' => '[Board S3] A parallelogram circumscribing a circle (hence a rhombus) has perimeter 44 cm. Find the length of each side.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'All four sides of a rhombus are equal → 44/4 = 11 cm.',
                'options' => [
                    ['11 cm', true],
                    ['22 cm', false],
                    ['10 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a circle with centre O, tangent XY touches at P. If ∠POQ = 55° for a point Q on XY, find ∠PQO.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠OPQ = 90° → ∠PQO = 90° − 55° = 35°.',
                'options' => [
                    ['35°', true],
                    ['55°', false],
                    ['45°', false],
                    ['125°', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] A circle is inscribed in a right triangle with legs 9 cm and 12 cm. Find its inradius r.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Hypotenuse = √(81 + 144) = 15 cm. r = (9 + 12 − 15)/2 = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['4 cm', false],
                    ['2 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a circle of radius 10 cm, a chord AB has length 16 cm. Tangents at A and B meet at T. Find TA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AM = 8 cm, OM = 6 cm. TA/10 = 8/6 = 4/3 → TA = 40/3 cm.',
                'options' => [
                    ['40/3 cm', true],
                    ['20/3 cm', false],
                    ['12 cm', false],
                    ['50/3 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two concentric circles have a chord of the outer circle of length 16 cm touching the inner circle of radius 6 cm. Find the radius of the outer circle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Half-chord = 8 cm. R = √(8² + 6²) = √100 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['12 cm', false],
                    ['14 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If two tangents PA and PB are drawn from P to a circle with centre O such that ∠APB = 60° and radius is 4 cm, find OP.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠OPA = 30° → sin 30° = 4/OP → OP = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['4√3 cm', false],
                    ['6 cm', false],
                    ['4√2 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A quadrilateral ABCD circumscribes a circle. If AB = 9 cm, BC = 8 cm, and CD = 6 cm, find AD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9 + 6 = AD + 8 → AD = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['5 cm', false],
                    ['8 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If a triangle ABC has perimeter 34 cm and an inscribed circle touches BC at D, AC at E, AB at F with AF = 5 cm and BD = 6 cm, find CD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2(AF + BD + CD) = 34 → 5 + 6 + CD = 17 → CD = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['5 cm', false],
                    ['7 cm', false],
                    ['8 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Two tangents TP and TQ are drawn from an external point T to a circle of radius 5 cm. If OT = 13 cm, find the area of quadrilateral OPTQ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'TP = TQ = 12 cm. Area = 2 × (1/2)(5)(12) = 60 cm².',
                'options' => [
                    ['60 cm²', true],
                    ['30 cm²', false],
                    ['65 cm²', false],
                    ['50 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A circle is inscribed in △ABC touching sides at D, E, F. If AB = 10 cm, BC = 8 cm, and CA = 12 cm, find the lengths AF, BD, and CE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 's = (10 + 8 + 12)/2 = 15. AF = s − BC = 7 cm; BD = s − CA = 3 cm; CE = s − AB = 5 cm.',
                'options' => [
                    ['AF = 7 cm, BD = 3 cm, CE = 5 cm', true],
                    ['AF = 5 cm, BD = 3 cm, CE = 7 cm', false],
                    ['AF = 7 cm, BD = 5 cm, CE = 3 cm', false],
                    ['AF = 6 cm, BD = 4 cm, CE = 5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A tangent line passes through P outside a circle of radius 7 cm, and distance OP = 25 cm. Find the length of each tangent and the perimeter of quadrilateral OAPB.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'PA = PB = √(25² − 7²) = 24 cm. Perimeter = 7 + 7 + 24 + 24 = 62 cm.',
                'options' => [
                    ['PA = 24 cm, perimeter = 62 cm', true],
                    ['PA = 24 cm, perimeter = 48 cm', false],
                    ['PA = 20 cm, perimeter = 54 cm', false],
                    ['PA = 24 cm, perimeter = 58 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two concentric circles have radii R and r (R > r). A chord of the outer circle of length 30 cm touches the inner circle of radius 8 cm. Find R.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Half-chord = 15 cm. R = √(15² + 8²) = √289 = 17 cm.',
                'options' => [
                    ['17 cm', true],
                    ['16 cm', false],
                    ['18 cm', false],
                    ['23 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Satellite Signal): Earth has radius r = 6000 km and a satellite is at distance OP = 10,000 km from Earth\'s centre O. Find: (i) tangent horizon distance PT, (ii) angle ∠OTP.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) PT = √(10000² − 6000²) = 8000 km. (ii) By Theorem 10.1, ∠OTP = 90°.',
                'options' => [
                    ['(i) 8000 km, (ii) 90°', true],
                    ['(i) 4000 km, (ii) 90°', false],
                    ['(i) 8000 km, (ii) 60°', false],
                    ['(i) 10000 km, (ii) 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Concentric Racing Track): An inner circular lawn has radius 12 m and the outer circular track boundary has radius 20 m. A straight tape touches the inner lawn and spans across the track. Find: (i) length of the tape, (ii) distance of midpoint of tape from centre.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2√(20² − 12²) = 2 × 16 = 32 m. (ii) 12 m.',
                'options' => [
                    ['(i) 32 m, (ii) 12 m', true],
                    ['(i) 16 m, (ii) 12 m', false],
                    ['(i) 32 m, (ii) 20 m', false],
                    ['(i) 24 m, (ii) 12 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Circumscribed Park): A quadrilateral park ABCD surrounds a circular pond touching AB, BC, CD, DA. If AB = 15 m, BC = 18 m, and CD = 20 m, find: (i) length of AD, (ii) perimeter of the park.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 + 20 = AD + 18 → AD = 17 m. (ii) Perimeter = 2 × 35 = 70 m.',
                'options' => [
                    ['(i) 17 m, (ii) 70 m', true],
                    ['(i) 17 m, (ii) 68 m', false],
                    ['(i) 13 m, (ii) 66 m', false],
                    ['(i) 17 m, (ii) 35 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Circles, Board Set-3', $questionsData);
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
