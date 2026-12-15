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

class Class10MathsChapter10CirclesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 10: Circles.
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
                'name' => '[Board S5] From a point Q at distance 20 cm from centre O of a circle of radius 12 cm, the tangent length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(400 − 144) = √256 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['14 cm', false],
                    ['18 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If two tangents PA and PB to a circle with centre O make an angle of 40° with each other, then ∠AOB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° − 40° = 140°.',
                'options' => [
                    ['140°', true],
                    ['40°', false],
                    ['70°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S5] Using the same tangents (∠APB = 40°), ∠POA equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '140°/2 = 70°.',
                'options' => [
                    ['70°', true],
                    ['40°', false],
                    ['20°', false],
                    ['140°', false],
                ],
            ],
            [
                'name' => '[Board S5] Two parallel tangents to a circle are at a distance of 15 cm. The radius of the circle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 15/2 = 7.5 cm.',
                'options' => [
                    ['7.5 cm', true],
                    ['15 cm', false],
                    ['30 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If ∠OPQ = 35° where TP and TQ are tangents from external point T, then ∠PTQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Example 2, ∠PTQ = 2 × 35° = 70°.',
                'options' => [
                    ['70°', true],
                    ['35°', false],
                    ['55°', false],
                    ['110°', false],
                ],
            ],
            [
                'name' => '[Board S5] A chord of a circle of radius 17 cm touches a concentric circle of radius 8 cm. Its length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2√(289 − 64) = 2 × 15 = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['15 cm', false],
                    ['24 cm', false],
                    ['34 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The maximum number of tangents that can be drawn to a circle from a point outside it is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Activity 3, Case 3: exactly 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S5] In quadrilateral ABCD circumscribing a circle, AB = 5 cm, BC = 8 cm, and CD = 10 cm. Then AD equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 + 10 = AD + 8 → AD = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If two tangents PA and PB meet at 90° and OP = 10√2 cm, then the radius of the circle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OAPB is a square with diagonal r√2 = 10√2 → r = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['10√2 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A circle is inscribed in a right triangle with legs 3 cm and 4 cm. Its inradius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hypotenuse = 5 cm. r = (3 + 4 − 5)/2 = 1 cm.',
                'options' => [
                    ['1 cm', true],
                    ['1.5 cm', false],
                    ['2 cm', false],
                    ['0.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A tangent PQ touches a circle with centre O at P. If ∠PQO = 30° and OQ = 10 cm, then radius OP equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin 30° = OP/10 → OP = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['5√3 cm', false],
                    ['10√3 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In Theorem 10.2, if PQ and PR are tangents from external point P to a circle with centre O, then ∠OPQ and ∠OPR are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Remark 2: equal (OP bisects ∠QPR).',
                'options' => [
                    ['equal', true],
                    ['supplementary', false],
                    ['complementary', false],
                    ['right angles', false],
                ],
            ],
            [
                'name' => '[Board S5] If two circles lie completely inside each other without touching (like concentric circles), how many common tangents do they have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 common tangents.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] A tangent line is drawn to a circle of radius 10 cm at point P. What is the perpendicular distance from centre O to this tangent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 10.1, the perpendicular distance is the radius itself: 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['20 cm', false],
                    ['0 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If a square of side 14 cm circumscribes a circle, the radius of the circle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diameter = side = 14 cm → r = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['7√2 cm', false],
                    ['3.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If TP and TQ are tangents from T to a circle with centre O such that ∠PTQ = 120°, then ∠OTP equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OT bisects ∠PTQ → ∠OTP = 60°.',
                'options' => [
                    ['60°', true],
                    ['120°', false],
                    ['30°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S5] Using the same setup (∠PTQ = 120°), if TP = 5 cm, then OT equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos 60° = TP/OT → 1/2 = 5/OT → OT = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5√3 cm', false],
                    ['5√2 cm', false],
                    ['7.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A chord AB of a circle touches a concentric smaller circle at point M. By Example 1, AM equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The point of contact M bisects AB, so AM = BM = AB/2.',
                'options' => [
                    ['BM (= AB/2)', true],
                    ['2BM', false],
                    ['OM', false],
                    ['radius of outer circle', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The opposite sides of a quadrilateral circumscribing a circle subtend supplementary angles at the centre. Reason (R): The sum of all central angles around the centre O is 360°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R (together with equal half-angles from tangents) helps explain A (Ex 10.2, Q13).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): A tangent to a circle intersects it at two distinct points. Reason (R): A tangent is the limiting case of a secant when the two intersection points coincide.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (a tangent intersects a circle at exactly one point). R is true.',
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
                'name' => '[Board S5] A tangent from an external point P is 24 cm long and its distance from the centre is 26 cm. Find the diameter of the circle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = √(676 − 576) = 10 cm → diameter = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['10 cm', false],
                    ['16 cm', false],
                    ['24 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Two concentric circles have radii 26 cm and 10 cm. Find the length of a chord of the outer circle touching the inner circle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2√(676 − 100) = 2 × 24 = 48 cm.',
                'options' => [
                    ['48 cm', true],
                    ['24 cm', false],
                    ['36 cm', false],
                    ['52 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If tangents PA and PB from P to a circle with centre O satisfy ∠POB = 62°, find ∠APB.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠AOB = 2 × 62° = 124° → ∠APB = 180° − 124° = 56°.',
                'options' => [
                    ['56°', true],
                    ['62°', false],
                    ['28°', false],
                    ['118°', false],
                ],
            ],
            [
                'name' => '[Board S5] Quadrilateral ABCD circumscribes a circle. If AB = 12 cm, BC = 11 cm, and DA = 9 cm, find CD.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12 + CD = 9 + 11 = 20 → CD = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['10 cm', false],
                    ['7 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the angle between two tangents TP and TQ drawn from T if ∠POQ = 148°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '180° − 148° = 32°.',
                'options' => [
                    ['32°', true],
                    ['42°', false],
                    ['74°', false],
                    ['148°', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] A circle is inscribed in a right triangle with legs 8 cm and 15 cm. Find its inradius.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Hypotenuse = √(64 + 225) = 17 cm. r = (8 + 15 − 17)/2 = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['4 cm', false],
                    ['2.5 cm', false],
                    ['2 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 10 cm, a chord AB has length 12 cm. Tangents at A and B meet at T. Find TA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AM = 6 cm, OM = 8 cm. TA/10 = 6/8 = 3/4 → TA = 30/4 = 7.5 cm.',
                'options' => [
                    ['7.5 cm', true],
                    ['8 cm', false],
                    ['10 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If a triangle ABC has perimeter 36 cm and an inscribed circle touches BC at D, AC at E, AB at F with AF = 4 cm and CD = 7 cm, find BD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2(AF + BD + CD) = 36 → 4 + BD + 7 = 18 → BD = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['5 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A circle touches side BC of △ABC at P, and AB and AC produced at Q and R. If AQ = 16.5 cm, find the perimeter of △ABC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Perimeter = 2 × AQ = 33 cm.',
                'options' => [
                    ['33 cm', true],
                    ['16.5 cm', false],
                    ['30 cm', false],
                    ['36 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A tangent line from external point P meets a circle of radius 5 cm at A and B with ∠APB = 60°. Find PA + PB.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠OPA = 30° → tan 30° = 5/PA → PA = 5√3 cm → PA + PB = 10√3 cm.',
                'options' => [
                    ['10√3 cm', true],
                    ['5√3 cm', false],
                    ['10 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Two concentric circles have radii 17 cm and 15 cm. Find the length of a chord of the outer circle touching the inner circle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2√(289 − 225) = 2√64 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['14 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Two tangents TP and TQ are drawn from an external point T to a circle of radius 9 cm. If OT = 15 cm, find the area and perimeter of quadrilateral OPTQ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'TP = TQ = 12 cm. Area = 2 × (1/2)(9)(12) = 108 cm². Perimeter = 2(9 + 12) = 42 cm.',
                'options' => [
                    ['Area = 108 cm², perimeter = 42 cm', true],
                    ['Area = 54 cm², perimeter = 42 cm', false],
                    ['Area = 108 cm², perimeter = 36 cm', false],
                    ['Area = 90 cm², perimeter = 40 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A circle is inscribed in △ABC touching sides at D, E, F. If AB = 14 cm, BC = 12 cm, and CA = 10 cm, find AF, BD, and CE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 's = 18. AF = 18 − 12 = 6 cm; BD = 18 − 10 = 8 cm; CE = 18 − 14 = 4 cm.',
                'options' => [
                    ['AF = 6 cm, BD = 8 cm, CE = 4 cm', true],
                    ['AF = 8 cm, BD = 6 cm, CE = 4 cm', false],
                    ['AF = 6 cm, BD = 4 cm, CE = 8 cm', false],
                    ['AF = 7 cm, BD = 7 cm, CE = 4 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A parallelogram ABCD circumscribes a circle. If AB = 13 cm, find its perimeter and name the special quadrilateral it must be.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By Ex 10.2, Q11, it must be a rhombus → all sides = 13 cm → perimeter = 52 cm.',
                'options' => [
                    ['Rhombus; perimeter = 52 cm', true],
                    ['Rectangle; perimeter = 52 cm', false],
                    ['Square; perimeter = 52 cm', false],
                    ['Parallelogram only; perimeter cannot be found', false],
                ],
            ],
            [
                'name' => '[Board S5] A circle of radius 5 cm is inscribed in a right triangle with hypotenuse 26 cm. Find the perimeter of the triangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5 = (a + b − 26)/2 → a + b = 36. Perimeter = 36 + 26 = 62 cm.',
                'options' => [
                    ['62 cm', true],
                    ['52 cm', false],
                    ['58 cm', false],
                    ['66 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Watch Gear & Belt): Two parallel belt straps run as tangents on opposite sides of a circular gear of radius 8 cm. Find: (i) distance between the two parallel straps, (ii) angle each strap makes with the diameter joining points of contact.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 × 8 = 16 cm. (ii) 90° by Theorem 10.1.',
                'options' => [
                    ['(i) 16 cm, (ii) 90°', true],
                    ['(i) 8 cm, (ii) 90°', false],
                    ['(i) 16 cm, (ii) 45°', false],
                    ['(i) 24 cm, (ii) 90°', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Spotlight Beam): A circular stage has radius 12 m and centre O. A spotlight at point P sits 20 m from O and sends two beams tangent to the stage edge at A and B. Find: (i) length of each beam PA, PB, (ii) angle ∠OAP.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) √(400 − 144) = √256 = 16 m. (ii) 90° by Theorem 10.1.',
                'options' => [
                    ['(i) 16 m, (ii) 90°', true],
                    ['(i) 14 m, (ii) 90°', false],
                    ['(i) 16 m, (ii) 60°', false],
                    ['(i) 20 m, (ii) 90°', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Circular Pond & Bridge): A circular island of radius 7 m sits inside a concentric circular pond of radius 25 m. A straight footbridge touches the island edge and connects two points on the outer bank. Find: (i) length of the bridge, (ii) distance from centre to midpoint of bridge.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2√(625 − 49) = 2 × 24 = 48 m. (ii) 7 m.',
                'options' => [
                    ['(i) 48 m, (ii) 7 m', true],
                    ['(i) 24 m, (ii) 7 m', false],
                    ['(i) 48 m, (ii) 25 m', false],
                    ['(i) 36 m, (ii) 7 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Circles, Board Set-5', $questionsData);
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
