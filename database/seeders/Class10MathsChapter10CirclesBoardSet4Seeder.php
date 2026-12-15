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

class Class10MathsChapter10CirclesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 10: Circles.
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
                'name' => '[Board S4] From a point P at distance 17 cm from the centre O of a circle of radius 8 cm, the tangent length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(289 − 64) = √225 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['9 cm', false],
                    ['12 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If tangents PA and PB from P to a circle with centre O satisfy ∠APB = 70°, then ∠AOB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° − 70° = 110°.',
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['55°', false],
                    ['125°', false],
                ],
            ],
            [
                'name' => '[Board S4] If ∠AOB = 140° where PA, PB are tangents from P, then ∠OAP equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 10.1, radius ⊥ tangent → ∠OAP = 90°.',
                'options' => [
                    ['90°', true],
                    ['70°', false],
                    ['40°', false],
                    ['50°', false],
                ],
            ],
            [
                'name' => '[Board S4] If ∠POQ = 100° where TP, TQ are tangents from T, then ∠PTQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° − 100° = 80°.',
                'options' => [
                    ['80°', true],
                    ['100°', false],
                    ['50°', false],
                    ['40°', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle of radius 6 cm has two parallel tangents. The distance between them is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diameter = 2 × 6 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['18 cm', false],
                    ['24 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two concentric circles have radii 25 cm and 24 cm. The chord of the outer circle touching the inner circle has length:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2√(625 − 576) = 2 × 7 = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['7 cm', false],
                    ['24 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If two tangents PA and PB are inclined at 120° to each other, then ∠POA equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠AOB = 60° → ∠POA = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S4] The length of the tangent from a point P at distance 26 cm from centre O of a circle of radius 10 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(676 − 100) = √576 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['16 cm', false],
                    ['20 cm', false],
                    ['22 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A quadrilateral PQRS circumscribes a circle. If PQ = 7 cm, QR = 9 cm, and RS = 11 cm, then PS equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 11 = PS + 9 → PS = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['8 cm', false],
                    ['10 cm', false],
                    ['7 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If ∠PTQ = 90° for tangents TP, TQ from T to a circle of radius 9 cm, then TP equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OPTQ is a square of side 9 cm → TP = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['9√2 cm', false],
                    ['18 cm', false],
                    ['4.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle touches all four sides of a rectangle. Then the rectangle MUST be a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Ex 10.2, Q11 it is a rhombus; a rhombus with 90° angles is a square.',
                'options' => [
                    ['square', true],
                    ['non-square rectangle', false],
                    ['trapezium', false],
                    ['kite', false],
                ],
            ],
            [
                'name' => '[Board S4] How many common tangents do two disjoint (non-intersecting, non-nested) circles have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 direct common tangents + 2 transverse common tangents = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] How many common tangents do two intersecting circles have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two direct common tangents only.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S4] If a tangent at P to a circle with centre O forms △OPQ with OP = 3 cm and PQ = 4 cm, then OQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(3² + 4²) = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['6 cm', false],
                    ['4.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In △OPQ, OP is the radius, PQ is the tangent, and ∠OPQ = 90°. If ∠OQP = 35°, then ∠POQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '90° − 35° = 55°.',
                'options' => [
                    ['55°', true],
                    ['35°', false],
                    ['65°', false],
                    ['145°', false],
                ],
            ],
            [
                'name' => '[Board S4] If TP and TQ are tangents from T to a circle with centre O, and ∠OPQ = 15°, then ∠PTQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Example 2, ∠PTQ = 2 × 15° = 30°.',
                'options' => [
                    ['30°', true],
                    ['15°', false],
                    ['60°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance from the centre of a circle to a secant is always ________ the radius.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A secant cuts the circle in two points, so its distance from the centre is strictly less than r.',
                'options' => [
                    ['less than', true],
                    ['equal to', false],
                    ['greater than', false],
                    ['twice', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance from the centre of a circle to a non-intersecting line is always ________ the radius.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Non-intersecting line lies completely outside the circle → distance > r.',
                'options' => [
                    ['greater than', true],
                    ['less than', false],
                    ['equal to', false],
                    ['half', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Tangents drawn at the endpoints of a diameter of a circle are parallel. Reason (R): Both tangents make right angles with the same diameter.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Ex 10.2, Q4).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): If a chord of length 8 cm is in a circle of radius 5 cm, its distance from the centre is 4 cm. Reason (R): The perpendicular from the centre of a circle to a chord bisects the chord.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (distance = √(5² − 4²) = 3 cm, not 4 cm). R is true.',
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
                'name' => '[Board S4] Two concentric circles have radii 20 cm and 16 cm. Find the length of a chord of the outer circle touching the inner circle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2√(400 − 256) = 2√144 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['16 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two tangents PA and PB are drawn from P to a circle with centre O. If ∠APB = 56°, find ∠OAB.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠AOB = 180° − 56° = 124° → ∠OAB = (180° − 124°)/2 = 28°.',
                'options' => [
                    ['28°', true],
                    ['56°', false],
                    ['62°', false],
                    ['34°', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the radius of a circle if the tangent from a point 15 cm from the centre has length 12 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = √(15² − 12²) = √81 = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['6 cm', false],
                    ['10 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In quadrilateral ABCD circumscribing a circle, AB = 11 cm, CD = 7 cm, and AD = 9 cm. Find BC.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '11 + 7 = 9 + BC → BC = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['8 cm', false],
                    ['10 cm', false],
                    ['7 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If TP and TQ are tangents from T to a circle of radius 8 cm and OT = 17 cm, find TP + TQ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'TP = TQ = √(17² − 8²) = 15 cm → TP + TQ = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['15 cm', false],
                    ['24 cm', false],
                    ['34 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A circle is inscribed in a right triangle with legs 5 cm and 12 cm. Find its inradius.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Hypotenuse = 13 cm. r = (5 + 12 − 13)/2 = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['3 cm', false],
                    ['1.5 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In a circle of radius 13 cm, a chord PQ has length 24 cm. Tangents at P and Q meet at T. Find TP.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'PR = 12 cm, OR = 5 cm. By AA similarity, TP/13 = 12/5 → TP = 156/5 = 31.2 cm.',
                'options' => [
                    ['31.2 cm (156/5 cm)', true],
                    ['26 cm', false],
                    ['24 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle touches side BC of △ABC at P, and AB and AC produced at Q and R. If the perimeter of △ABC is 42 cm, find AQ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AQ = (1/2) × perimeter = 21 cm.',
                'options' => [
                    ['21 cm', true],
                    ['14 cm', false],
                    ['28 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Opposite sides of a quadrilateral circumscribing a circle subtend angles (2x)° and (3x − 20)° at the centre. Find x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2x + 3x − 20 = 180 → 5x = 200 → x = 40.',
                'options' => [
                    ['40', true],
                    ['36', false],
                    ['44', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S4] Two tangents PA and PB from external point P to a circle of radius 6 cm meet at 60°. Find the length of OP.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠OPA = 30° → sin 30° = 6/OP → OP = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6√3 cm', false],
                    ['6√2 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two concentric circles have a chord of the outer circle of length 40 cm touching the inner circle of radius 9 cm. Find the outer radius R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Half-chord = 20 cm. R = √(20² + 9²) = √481 cm.',
                'options' => [
                    ['√481 cm', true],
                    ['29 cm', false],
                    ['21 cm', false],
                    ['√319 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A circle is inscribed in △ABC touching BC, CA, AB at D, E, F. If AB = 12 cm, BC = 10 cm, and CA = 8 cm, find AF, BD, and CE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 's = 15. AF = 15 − 10 = 5 cm; BD = 15 − 8 = 7 cm; CE = 15 − 12 = 3 cm.',
                'options' => [
                    ['AF = 5 cm, BD = 7 cm, CE = 3 cm', true],
                    ['AF = 7 cm, BD = 5 cm, CE = 3 cm', false],
                    ['AF = 5 cm, BD = 3 cm, CE = 7 cm', false],
                    ['AF = 6 cm, BD = 6 cm, CE = 3 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two tangents TP and TQ are drawn from T to a circle of radius 8 cm. If OT = 17 cm, find the area and perimeter of quadrilateral OPTQ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'TP = TQ = 15 cm. Area = 2 × (1/2)(8)(15) = 120 cm². Perimeter = 2(8 + 15) = 46 cm.',
                'options' => [
                    ['Area = 120 cm², perimeter = 46 cm', true],
                    ['Area = 60 cm², perimeter = 46 cm', false],
                    ['Area = 120 cm², perimeter = 38 cm', false],
                    ['Area = 136 cm², perimeter = 50 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle of radius 4 cm is inscribed in a right triangle with hypotenuse 20 cm. Find the perimeter of the triangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4 = (a + b − 20)/2 → a + b = 28. Perimeter = 28 + 20 = 48 cm.',
                'options' => [
                    ['48 cm', true],
                    ['40 cm', false],
                    ['44 cm', false],
                    ['52 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A quadrilateral ABCD circumscribes a circle touching sides at P, Q, R, S. If AP = 4 cm, BP = 6 cm, CQ = 5 cm, and DS = 7 cm, find the perimeter of ABCD.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = 4 + 6 = 10; CD = CR + DR = CQ + DS = 5 + 7 = 12. Perimeter = 2(10 + 12) = 44 cm.',
                'options' => [
                    ['44 cm', true],
                    ['22 cm', false],
                    ['42 cm', false],
                    ['48 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Circular Park Tangent): Two straight paths PA and PB meet at a gate P outside a circular park of radius 9 m, at distance OP = 15 m from its centre O. Find: (i) length of each path PA, PB, (ii) total length PA + PB.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) PA = PB = √(15² − 9²) = 12 m. (ii) PA + PB = 24 m.',
                'options' => [
                    ['(i) 12 m, (ii) 24 m', true],
                    ['(i) 12 m, (ii) 18 m', false],
                    ['(i) 9 m, (ii) 18 m', false],
                    ['(i) 15 m, (ii) 30 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Coin & Parallel Rulers): A circular coin of diameter 2.4 cm rests between two parallel rulers placed as tangents on opposite sides. Find: (i) distance between the two rulers, (ii) radius of the coin.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Distance between parallel tangents = diameter = 2.4 cm. (ii) Radius = 1.2 cm.',
                'options' => [
                    ['(i) 2.4 cm, (ii) 1.2 cm', true],
                    ['(i) 1.2 cm, (ii) 2.4 cm', false],
                    ['(i) 4.8 cm, (ii) 2.4 cm', false],
                    ['(i) 2.4 cm, (ii) 2.4 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Archery Target): An inner ring has radius 6 cm and an outer ring has radius 10 cm (concentric). A straight arrow lies tangent to the inner ring and spans a chord of the outer ring. Find: (i) length of the chord, (ii) distance of midpoint from bullseye.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2√(10² − 6²) = 16 cm. (ii) 6 cm.',
                'options' => [
                    ['(i) 16 cm, (ii) 6 cm', true],
                    ['(i) 8 cm, (ii) 6 cm', false],
                    ['(i) 16 cm, (ii) 10 cm', false],
                    ['(i) 12 cm, (ii) 6 cm', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Circles, Board Set-4', $questionsData);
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
