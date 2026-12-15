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

class Class10MathsChapter10CirclesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 10: Circles.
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
                'name' => '[Board S2] From a point P at distance 13 cm from centre O of a circle of radius 5 cm, the length of the tangent is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(13² − 5²) = √144 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['8 cm', false],
                    ['10 cm', false],
                    ['13 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If two tangents PA and PB make an angle of 60° at external point P, then ∠AOB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠AOB = 180° − 60° = 120°.',
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S2] Using the same tangents PA, PB at 60° (centre O), ∠OAB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In isosceles △OAB, ∠AOB = 120° → ∠OAB = (180° − 120°)/2 = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the distance between two parallel tangents to a circle of radius 4.5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distance = diameter = 2 × 4.5 = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['4.5 cm', false],
                    ['13.5 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A line that has NO common point with a circle is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 10.1 (Fig. 10.1(i)): non-intersecting line.',
                'options' => [
                    ['non-intersecting line', true],
                    ['secant', false],
                    ['tangent', false],
                    ['chord', false],
                ],
            ],
            [
                'name' => '[Board S2] In △OQP right-angled at Q, if OP = 10 cm and radius OQ = 6 cm, then tangent PQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'PQ = √(10² − 6²) = √64 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['6 cm', false],
                    ['10 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If TP and TQ are tangents from T to a circle with centre O and ∠PTQ = 50°, then ∠POQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠POQ = 180° − 50° = 130°.',
                'options' => [
                    ['130°', true],
                    ['120°', false],
                    ['50°', false],
                    ['140°', false],
                ],
            ],
            [
                'name' => '[Board S2] If TP and TQ are tangents from T with ∠OPQ = 30°, then ∠PTQ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Example 2, ∠PTQ = 2∠OPQ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['120°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S2] Two concentric circles have radii 10 cm and 8 cm. The length of the chord of the larger circle touching the smaller circle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2√(10² − 8²) = 2 × 6 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle of radius 7 cm, two tangents PA and PB meet at P such that ∠APB = 90°. Then the length of PA is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OAPB is a square of side = radius = 7 cm, so PA = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['7√2 cm', false],
                    ['14 cm', false],
                    ['3.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Using the same square OAPB (r = 7 cm, ∠APB = 90°), the distance OP equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diagonal of square = r√2 = 7√2 cm.',
                'options' => [
                    ['7√2 cm', true],
                    ['7 cm', false],
                    ['14 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A tangent to a circle intersects the circle at P. At point P, how many tangents can be drawn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 10.1 Remark 1: one and only one tangent.',
                'options' => [
                    ['One and only one', true],
                    ['Two', false],
                    ['None', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S2] If quadrilateral ABCD circumscribes a circle with AB = 8 cm, CD = 5 cm, and AD = 6 cm, then BC equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB + CD = AD + BC → 8 + 5 = 6 + BC → BC = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle with centre O, external point P has tangents PQ = 15 cm and PR. Then PR equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 10.2, PR = PQ = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['7.5 cm', false],
                    ['30 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A circle touches all four sides of a parallelogram of perimeter 32 cm. Each side of the parallelogram has length:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It must be a rhombus (Ex 10.2, Q11), so side = 32/4 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['16 cm', false],
                    ['6 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If a circle is inscribed in a right triangle with legs 6 cm and 8 cm, its inradius r equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hypotenuse = 10 cm. r = (a + b − c)/2 = (6 + 8 − 10)/2 = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['3 cm', false],
                    ['1 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum of the four angles of quadrilateral OAPB (where PA and PB are tangents at A and B) is 360°. Since ∠OAP = ∠OBP = 90°, ∠AOB + ∠APB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − 90° − 90° = 180°.',
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['270°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S2] Two circles touch externally. How many common tangents do they have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two direct common tangents + one transverse common tangent at the point of contact = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The perpendicular at the point of contact to the tangent to a circle passes through the centre. Reason (R): There can be only one perpendicular to a line at a given point on it in a plane.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Ex 10.2, Q5).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): From a point inside a circle, two tangents can be drawn to the circle. Reason (R): Any line passing through an interior point of a circle intersects the circle at two distinct points.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (0 tangents from an interior point). R is true.',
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
                'name' => '[Board S2] Two concentric circles have radii 13 cm and 12 cm. Find the length of the chord of the larger circle touching the smaller circle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2√(13² − 12²) = 2 × 5 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['12 cm', false],
                    ['25 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If PA and PB are tangents from P to a circle with centre O such that ∠APB = 100°, find ∠POA.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠AOB = 80° → ∠POA = 80°/2 = 40°.',
                'options' => [
                    ['40°', true],
                    ['50°', false],
                    ['80°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S2] A tangent to a circle of radius 8 cm is drawn from a point P at distance 17 cm from the centre. Find the length of the tangent.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√(17² − 8²) = √(289 − 64) = √225 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['9 cm', false],
                    ['12 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Quadrilateral ABCD circumscribes a circle. If AB = 10 cm, BC = 9 cm, and CD = 7 cm, find DA.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10 + 7 = 9 + DA → DA = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['6 cm', false],
                    ['12 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If ∠PTQ = 76° for two tangents TP, TQ from T to a circle with centre O, find ∠OPQ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By Example 2, ∠OPQ = (1/2)∠PTQ = 76°/2 = 38°.',
                'options' => [
                    ['38°', true],
                    ['76°', false],
                    ['52°', false],
                    ['104°', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] In a circle of radius 5 cm, a chord AB has length 6 cm. Tangents at A and B meet at P. Find PA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AM = 3 cm, OM = 4 cm. △PMA ~ △AMO → PA/5 = 3/4 → PA = 15/4 = 3.75 cm.',
                'options' => [
                    ['3.75 cm (15/4 cm)', true],
                    ['4 cm', false],
                    ['5 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A circle touches the side BC of △ABC at P and touches AB and AC produced at Q and R. If AQ = 12 cm, find the perimeter of △ABC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Perimeter = AB + BP + PC + AC = AB + BQ + CR + AC = AQ + AR = 2AQ = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['36 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Two tangents PA and PB are drawn from P to a circle with centre O. If ∠APB = 120°, what is the ratio OP : PA?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠OPA = 60° → cos 60° = PA/OP = 1/2 → OP : PA = 2 : 1.',
                'options' => [
                    ['2 : 1', true],
                    ['1 : 2', false],
                    ['√3 : 1', false],
                    ['2 : √3', false],
                ],
            ],
            [
                'name' => '[Board S2] In a right triangle ABC (∠B = 90°), AB = 12 cm and BC = 5 cm. Find the radius of the inscribed circle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AC = 13 cm. r = (12 + 5 − 13)/2 = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['3 cm', false],
                    ['1.5 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Two concentric circles have radii 15 cm and 9 cm. Find the length of a chord of the outer circle that touches the inner circle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2√(15² − 9²) = 2√144 = 2 × 12 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Opposite sides of a quadrilateral circumscribing a circle subtend angles x° and 115° at the centre. Find x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x + 115° = 180° → x = 65°.',
                'options' => [
                    ['65°', true],
                    ['75°', false],
                    ['55°', false],
                    ['115°', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A circle of radius 3 cm is inscribed in a right triangle with hypotenuse 15 cm. Find the perimeter of the triangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For a right triangle, r = (a + b − c)/2 → 3 = (a + b − 15)/2 → a + b = 21. Perimeter = 21 + 15 = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['30 cm', false],
                    ['42 cm', false],
                    ['33 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Two tangents TP and TQ are drawn from an external point T to a circle of radius 6 cm. If OT = 10 cm, find the perimeter of quadrilateral OPTQ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'TP = TQ = √(10² − 6²) = 8 cm. Perimeter = 6 + 6 + 8 + 8 = 28 cm.',
                'options' => [
                    ['28 cm', true],
                    ['24 cm', false],
                    ['26 cm', false],
                    ['32 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Using the same quadrilateral OPTQ (r = 6 cm, OT = 10 cm, TP = TQ = 8 cm), find its area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Two congruent right triangles OPT and OQT: Area = 2 × (1/2)(6)(8) = 48 cm².',
                'options' => [
                    ['48 cm²', true],
                    ['24 cm²', false],
                    ['60 cm²', false],
                    ['40 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A quadrilateral ABCD circumscribes a circle touching sides AB, BC, CD, DA at P, Q, R, S. If AP = 3 cm, BP = 5 cm, CR = 4 cm, and DR = 6 cm, find the perimeter of ABCD.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = 8, CD = 10 → AB + CD = 18. Since AB + CD = AD + BC, perimeter = 2 × 18 = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['18 cm', false],
                    ['34 cm', false],
                    ['40 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Circular Garden & Path): A circular fountain of radius 5 m is surrounded by a concentric circular park of radius 13 m. A straight walking path touches the fountain boundary and connects two points on the park boundary. Find: (i) length of the walking path, (ii) distance from the centre to the midpoint of the path.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Full chord = 2√(13² − 5²) = 2 × 12 = 24 m. (ii) Midpoint is the point of contact → distance = 5 m.',
                'options' => [
                    ['(i) 24 m, (ii) 5 m', true],
                    ['(i) 12 m, (ii) 5 m', false],
                    ['(i) 24 m, (ii) 13 m', false],
                    ['(i) 26 m, (ii) 5 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Ferris Wheel): A Ferris wheel has radius 10 m with centre O. Two support cables run as tangents from an external anchor point P at distance 26 m from O. Find: (i) length of each cable, (ii) whether both cables are equal.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) √(26² − 10²) = √576 = 24 m. (ii) Yes, by Theorem 10.2 both tangents from P are equal.',
                'options' => [
                    ['(i) 24 m, (ii) Yes, equal', true],
                    ['(i) 20 m, (ii) Yes, equal', false],
                    ['(i) 24 m, (ii) No', false],
                    ['(i) 16 m, (ii) Yes, equal', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Inscribed Circle in Logo): A triangular logo ABC has a circle inscribed touching sides AB, BC, CA at F, D, E with AF = 5 cm, BF = 7 cm, and CE = 3 cm. Find: (i) length of BC, (ii) perimeter of △ABC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'BD = BF = 7, CD = CE = 3 → (i) BC = 7 + 3 = 10 cm. (ii) Perimeter = 2(5 + 7 + 3) = 30 cm.',
                'options' => [
                    ['(i) 10 cm, (ii) 30 cm', true],
                    ['(i) 10 cm, (ii) 15 cm', false],
                    ['(i) 12 cm, (ii) 30 cm', false],
                    ['(i) 8 cm, (ii) 28 cm', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Circles, Board Set-2', $questionsData);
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
