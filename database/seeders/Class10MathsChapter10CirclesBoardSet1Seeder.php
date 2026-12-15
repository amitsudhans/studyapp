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

class Class10MathsChapter10CirclesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 10: Circles.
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
                'name' => '[Board S1] How many tangents can a circle have in total? (Ex 10.1, Q1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A circle has infinitely many points, and there is one tangent at each point → infinitely many tangents.',
                'options' => [
                    ['Infinitely many', true],
                    ['Two', false],
                    ['One', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => '[Board S1] A tangent to a circle intersects it in how many point(s)? (Ex 10.1, Q2(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By definition (Section 10.1), a tangent intersects a circle at exactly one point.',
                'options' => [
                    ['one point', true],
                    ['two points', false],
                    ['no points', false],
                    ['infinitely many points', false],
                ],
            ],
            [
                'name' => '[Board S1] A line intersecting a circle in two distinct points is called a: (Ex 10.1, Q2(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 10.1 (Fig. 10.1(ii)): a secant of the circle.',
                'options' => [
                    ['secant', true],
                    ['tangent', false],
                    ['normal', false],
                    ['non-intersecting line', false],
                ],
            ],
            [
                'name' => '[Board S1] A circle can have at most how many parallel tangents? (Ex 10.1, Q2(iii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Activity 2 (Fig. 10.3(ii)): a circle can have at most two parallel tangents (at the ends of a diameter).',
                'options' => [
                    ['two', true],
                    ['one', false],
                    ['four', false],
                    ['infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S1] The common point of a tangent to a circle and the circle is called the: (Ex 10.1, Q2(iv))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 10.2: point of contact.',
                'options' => [
                    ['point of contact', true],
                    ['centre', false],
                    ['chord midpoint', false],
                    ['vertex', false],
                ],
            ],
            [
                'name' => '[Board S1] A tangent PQ at a point P of a circle of radius 5 cm meets a line through the centre O at Q so that OQ = 12 cm. Length PQ is: (Ex 10.1, Q3)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OP ⊥ PQ → PQ = √(OQ² − OP²) = √(144 − 25) = √119 cm.',
                'options' => [
                    ['√119 cm', true],
                    ['12 cm', false],
                    ['13 cm', false],
                    ['8.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] From a point Q, the length of the tangent to a circle is 24 cm and the distance of Q from the centre is 25 cm. The radius of the circle is: (Ex 10.2, Q1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = √(25² − 24²) = √(625 − 576) = √49 = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['12 cm', false],
                    ['15 cm', false],
                    ['24.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] If TP and TQ are the two tangents to a circle with centre O so that ∠POQ = 110°, then ∠PTQ is equal to: (Ex 10.2, Q2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠POQ + ∠PTQ = 180° → ∠PTQ = 180° − 110° = 70°.',
                'options' => [
                    ['70°', true],
                    ['60°', false],
                    ['80°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S1] If tangents PA and PB from a point P to a circle with centre O are inclined to each other at an angle of 80°, then ∠POA is equal to: (Ex 10.2, Q3)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠AOB = 180° − 80° = 100°. Since OP bisects ∠AOB, ∠POA = 100°/2 = 50°.',
                'options' => [
                    ['50°', true],
                    ['60°', false],
                    ['70°', false],
                    ['80°', false],
                ],
            ],
            [
                'name' => '[Board S1] The word "tangent" comes from the Latin word "tangere" (to touch), introduced in 1583 by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 10.2 footnote credits Danish mathematician Thomas Fineke (1583).',
                'options' => [
                    ['Thomas Fineke', true],
                    ['Euclid', false],
                    ['Thales', false],
                    ['Edmund Gunter', false],
                ],
            ],
            [
                'name' => '[Board S1] The line containing the radius through the point of contact of a tangent is sometimes called the ________ to the circle at that point. (Section 10.2 Remark 2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Remark 2 after Theorem 10.1: normal.',
                'options' => [
                    ['normal', true],
                    ['secant', false],
                    ['chord', false],
                    ['arc', false],
                ],
            ],
            [
                'name' => '[Board S1] How many tangents can be drawn to a circle from a point lying INSIDE the circle? (Activity 3, Case 1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every line through an interior point cuts the circle in two points, so 0 tangents.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S1] How many tangents can be drawn to a circle from a point lying ON the circle? (Activity 3, Case 2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There is one and only one tangent passing through a point on the circle.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S1] How many tangents can be drawn to a circle from a point lying OUTSIDE the circle? (Activity 3, Case 3)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Exactly two tangents can be drawn from an external point.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S1] The length of a tangent from a point A at distance 5 cm from the centre of the circle is 4 cm. The radius of the circle is: (Ex 10.2, Q6)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = √(5² − 4²) = √9 = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['4 cm', false],
                    ['2 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In Theorem 10.1, the angle between the tangent at any point of a circle and the radius through the point of contact is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 10.1: perpendicular (90°).',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S1] The lengths of two tangents drawn from an external point to a circle are always: (Theorem 10.2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 10.2: equal.',
                'options' => [
                    ['equal', true],
                    ['unequal', false],
                    ['perpendicular', false],
                    ['parallel', false],
                ],
            ],
            [
                'name' => '[Board S1] A tangent to a circle is a special case of a secant when:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 10.2: when the two endpoints of its corresponding chord coincide.',
                'options' => [
                    ['the two endpoints of its corresponding chord coincide', true],
                    ['it passes through the centre', false],
                    ['it is perpendicular to a diameter', false],
                    ['it has no common point with the circle', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The lengths of two tangents PQ and PR drawn from an external point P to a circle with centre O are equal. Reason (R): △OQP ≅ △ORP by RHS congruence criterion.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Theorem 10.2 proof).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): A circle can have infinitely many parallel tangents drawn parallel to a given line. Reason (R): For any fixed direction, only two tangents lie on opposite sides of the circle parallel to that direction.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (at most 2 tangents parallel to a given line, Activity 2). R is true.',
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
                'name' => '[Board S1] Two concentric circles are of radii 5 cm and 3 cm (Ex 10.2, Q7). Find the length of the chord of the larger circle which touches the smaller circle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = √(5² − 3²) = √16 = 4 cm. By Example 1, the point of contact bisects the chord → full chord = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['6 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Two tangents TP and TQ are drawn to a circle with centre O from an external point T (Example 2). If ∠OPQ = 25°, find ∠PTQ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Example 2 proves ∠PTQ = 2∠OPQ = 2 × 25° = 50°.',
                'options' => [
                    ['50°', true],
                    ['25°', false],
                    ['65°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S1] If tangents PA and PB from an external point P to a circle with centre O are inclined at 70°, find ∠AOB.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By Ex 10.2, Q10, ∠APB + ∠AOB = 180° → ∠AOB = 180° − 70° = 110°.',
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['140°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S1] In a circle with centre O, OP is a radius perpendicular to tangent XY at P (Theorem 10.1 proof). For any other point Q on XY, which inequality holds?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Q must lie outside the circle, so OQ > OP (shortest distance = perpendicular).',
                'options' => [
                    ['OQ > OP', true],
                    ['OQ < OP', false],
                    ['OQ = OP', false],
                    ['OQ = 2OP', false],
                ],
            ],
            [
                'name' => '[Board S1] Tangents drawn at the two ends of a diameter of a circle are always: (Ex 10.2, Q4)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Both tangents are perpendicular to the same diameter → alternate interior angles are both 90° → parallel.',
                'options' => [
                    ['parallel to each other', true],
                    ['perpendicular to each other', false],
                    ['intersecting at 60°', false],
                    ['equal to the diameter', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] PQ is a chord of length 8 cm of a circle of radius 5 cm. The tangents at P and Q intersect at T (Example 3). Find the length TP.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'PR = 4 cm, OR = 3 cm. By AA similarity, △TRP ~ △PRO → TP/5 = 4/3 → TP = 20/3 cm.',
                'options' => [
                    ['20/3 cm', true],
                    ['16/3 cm', false],
                    ['10/3 cm', false],
                    ['5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] A quadrilateral ABCD is drawn to circumscribe a circle (Ex 10.2, Q8 — Fig. 10.12). Which identity is proved using Theorem 10.2?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Adding AP = AS, BP = BQ, CR = CQ, DR = DS gives AB + CD = AD + BC.',
                'options' => [
                    ['AB + CD = AD + BC', true],
                    ['AB + BC = CD + AD', false],
                    ['AB · CD = AD · BC', false],
                    ['AB = CD = AD = BC', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 10.12, quadrilateral ABCD circumscribes a circle with AB = 6 cm, BC = 7 cm, and CD = 4 cm. Find AD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB + CD = AD + BC → 6 + 4 = AD + 7 → AD = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['4 cm', false],
                    ['5 cm', false],
                    ['2 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Using Ex 10.2, Q11, a parallelogram circumscribing a circle MUST be a:',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In a parallelogram AB = CD and AD = BC. With AB + CD = AD + BC → 2AB = 2AD → AB = AD. Hence all sides are equal: rhombus.',
                'options' => [
                    ['rhombus', true],
                    ['rectangle', false],
                    ['square', false],
                    ['trapezium', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 10.13 (Ex 10.2, Q9), XY and X′Y′ are two parallel tangents to a circle with centre O, and tangent AB touches at C, meeting XY at A and X′Y′ at B. What is ∠AOB?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '△OPA ≅ △OCA and △OQB ≅ △OCB → ∠AOB = (1/2) × 180° = 90°.',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['120°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S1] By Ex 10.2, Q13, opposite sides of a quadrilateral circumscribing a circle subtend what kind of angles at the centre of the circle?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The 8 central half-angles pair up equally and sum to 360°, so each opposite pair sums to 180° (supplementary).',
                'options' => [
                    ['supplementary angles (sum = 180°)', true],
                    ['complementary angles (sum = 90°)', false],
                    ['equal acute angles', false],
                    ['right angles always', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A triangle ABC circumscribes a circle of radius 4 cm such that segments BD and DC of BC are 8 cm and 6 cm respectively (Ex 10.2, Q12 — Fig. 10.14). Find sides AB and AC.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let AF = AE = x. Sides are a = 14, b = x + 6, c = x + 8, s = x + 14. Area = √[48x(x + 14)] = 4(x + 14). Squaring: 48x = 16(x + 14) → 3x = x + 14 → x = 7. So AB = 15 cm and AC = 13 cm.',
                'options' => [
                    ['AB = 15 cm, AC = 13 cm', true],
                    ['AB = 13 cm, AC = 15 cm', false],
                    ['AB = 14 cm, AC = 12 cm', false],
                    ['AB = 16 cm, AC = 14 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In a circle with centre O, external point P has tangents PQ and PR. By Theorem 10.2 Remark 2, the line OP is:',
                'description' => $secD,
                'marks' => 5,
                'solution' => '△OQP ≅ △ORP → ∠OPQ = ∠OPR, so OP is the angle bisector of ∠QPR (the centre lies on the bisector of the angle between the two tangents).',
                'options' => [
                    ['the angle bisector of ∠QPR', true],
                    ['perpendicular to PQ', false],
                    ['equal to PQ + PR', false],
                    ['parallel to QR', false],
                ],
            ],
            [
                'name' => '[Board S1] Prove using Example 1 that in two concentric circles, a chord of the larger circle touching the smaller circle is bisected at the point of contact. What is the chord length if radii are 10 cm and 6 cm?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'OP ⊥ AB by Theorem 10.1, so P bisects AB. Half-chord = √(10² − 6²) = 8 cm → chord = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Two tangents PA and PB are drawn to a circle of radius 6 cm from an external point P with OP = 12 cm. Find the length of PA and ∠APB.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'PA = √(12² − 6²) = √108 = 6√3 cm. sin(∠OPA) = 6/12 = 1/2 → ∠OPA = 30° → ∠APB = 60°.',
                'options' => [
                    ['PA = 6√3 cm, ∠APB = 60°', true],
                    ['PA = 6√3 cm, ∠APB = 30°', false],
                    ['PA = 6 cm, ∠APB = 60°', false],
                    ['PA = 6√2 cm, ∠APB = 90°', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Well Pulley, Fig. 10.2): A circular pulley of radius 7 cm hangs over a well. Two parallel vertical ropes hang on opposite sides of the pulley as tangents. Find: (i) distance between the two parallel ropes, (ii) angle between each rope and the horizontal diameter.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Distance between parallel tangents = diameter = 2 × 7 = 14 cm. (ii) By Theorem 10.1, each tangent is 90° to the radius/diameter.',
                'options' => [
                    ['(i) 14 cm, (ii) 90°', true],
                    ['(i) 7 cm, (ii) 90°', false],
                    ['(i) 14 cm, (ii) 45°', false],
                    ['(i) 21 cm, (ii) 90°', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Bicycle Wheel, Fig. 10.4): A bicycle wheel of radius 35 cm rolls along a straight flat road. At the point of contact with the ground, find: (i) angle between the spoke (radius) and the road (tangent), (ii) height of the wheel\'s centre above the road.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 90° by Theorem 10.1. (ii) Height of centre = radius = 35 cm.',
                'options' => [
                    ['(i) 90°, (ii) 35 cm', true],
                    ['(i) 90°, (ii) 70 cm', false],
                    ['(i) 60°, (ii) 35 cm', false],
                    ['(i) 180°, (ii) 35 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Circumscribed Triangle, Fig. 10.14): A circle is inscribed in △ABC touching BC at D, AC at E, AB at F. If AF = 4 cm, BD = 6 cm, and CD = 5 cm, find: (i) perimeter of △ABC, (ii) length of side AB.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'AE = AF = 4, BF = BD = 6, CE = CD = 5. (i) Perimeter = 2(4 + 6 + 5) = 30 cm. (ii) AB = 4 + 6 = 10 cm.',
                'options' => [
                    ['(i) 30 cm, (ii) 10 cm', true],
                    ['(i) 30 cm, (ii) 11 cm', false],
                    ['(i) 15 cm, (ii) 10 cm', false],
                    ['(i) 28 cm, (ii) 9 cm', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Circles, Board Set-1', $questionsData);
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
