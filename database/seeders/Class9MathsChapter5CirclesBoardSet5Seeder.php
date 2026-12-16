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

class Class9MathsChapter5CirclesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 5: I’m Up and Down, and Round and Round.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 5: I’m Up and Down, and Round and Round',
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
                'name' => '[Board S5] Which natural examples of circles are shown in Fig. 5.1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Introduction: Raindrop ripples on water, cross-section of a plant stem, and sunflower inflorescence.',
                'options' => [
                    ['Raindrop ripples, plant stem cross-section, and sunflower', true],
                    ['Lightning bolts and mountain peaks', false],
                    ['Square crystals and cubes', false],
                    ['River meanders only', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the fixed distance from the centre to any point on a circle called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.1: Radius.',
                'options' => [
                    ['Radius', true],
                    ['Chord', false],
                    ['Diameter', false],
                    ['Arc', false],
                ],
            ],
            [
                'name' => '[Board S5] How many endpoints define an arc of a circle (Section 5.7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.7: Two points on the circle, called the endpoints of the arc.',
                'options' => [
                    ['Two', true],
                    ['One', false],
                    ['Three', false],
                    ['Four', false],
                ],
            ],
            [
                'name' => '[Board S5] A diameter divides a circle into two equal arcs, each called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each half is a semicircle (subtending 180° at the centre).',
                'options' => [
                    ['Semicircle', true],
                    ['Minor arc', false],
                    ['Major arc', false],
                    ['Chord', false],
                ],
            ],
            [
                'name' => '[Board S5] If a chord passes through the centre of a circle of radius r, its length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diameter = 2r.',
                'options' => [
                    ['2r', true],
                    ['r', false],
                    ['r / 2', false],
                    ['πr', false],
                ],
            ],
            [
                'name' => '[Board S5] For an obtuse-angled triangle, the circumcentre lies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: Outside the triangle.',
                'options' => [
                    ['Outside the triangle', true],
                    ['Inside the triangle', false],
                    ['At the obtuse vertex', false],
                    ['At the midpoint of the shortest side', false],
                ],
            ],
            [
                'name' => '[Board S5] If ∠AOB = 140° is subtended by minor arc AB at centre O, what is the reflex angle subtended by major arc AB?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − 140° = 220°.',
                'options' => [
                    ['220°', true],
                    ['140°', false],
                    ['70°', false],
                    ['110°', false],
                ],
            ],
            [
                'name' => '[Board S5] If an arc subtends 50° at a point on the remaining part of the circle, what angle does it subtend at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 9: 2 × 50° = 100°.',
                'options' => [
                    ['100°', true],
                    ['25°', false],
                    ['50°', false],
                    ['130°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle, two chords AB and CD subtend 70° each at the centre. If AB = 9 cm, what is CD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 3: CD = AB = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['18 cm', false],
                    ['4.5 cm', false],
                    ['7 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If M is the midpoint of chord AB in a circle with centre O, what is ∠OMA?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 4: 90°.',
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['60°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 5 cm, what is the length of a chord at distance 3 cm from the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2√(5² − 3²) = 2 × 4 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['6 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 5 cm, what is the length of a chord at distance 4 cm from the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2√(5² − 4²) = 2 × 3 = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['3 cm', false],
                    ['8 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In a cyclic quadrilateral PQRS, if ∠Q = 88°, what is ∠S?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° − 88° = 92°.',
                'options' => [
                    ['92°', true],
                    ['88°', false],
                    ['2°', false],
                    ['102°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle, two points C and D lie on the same side of segment AB with ∠ACB = ∠ADB = 40°. The points A, B, C, D are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 10: Concyclic (they lie on the same circle).',
                'options' => [
                    ['Concyclic', true],
                    ['Collinear', false],
                    ['Perpendicular', false],
                    ['Parallel', false],
                ],
            ],
            [
                'name' => '[Board S5] Which theorem proves that opposite angles of a cyclic quadrilateral add up to 180°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.8: Theorem 11.',
                'options' => [
                    ['Theorem 11', true],
                    ['Theorem 1', false],
                    ['Theorem 5', false],
                    ['Theorem 8', false],
                ],
            ],
            [
                'name' => '[Board S5] The rotational symmetry of a regular pentagon has order:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Maps to itself 5 times in a full 360° turn (every 72°).',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] If a triangle is inscribed in a semicircle with diameter as one side, what kind of triangle is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Corollary p. 110: The angle opposite the diameter is 90°, so it is a right-angled triangle.',
                'options' => [
                    ['Right-angled triangle', true],
                    ['Obtuse-angled triangle', false],
                    ['Equilateral triangle', false],
                    ['Scalene acute triangle', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle, if chord AB is closer to the centre than chord CD, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Converse of Theorem 8: AB > CD.',
                'options' => [
                    ['AB > CD', true],
                    ['AB < CD', false],
                    ['AB = CD', false],
                    ['AB ⊥ CD', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The angle subtended by a diameter at any point on the circle is 90°. Reason (R): The angle subtended by an arc at the centre is double the angle it subtends on the remaining part of the circle.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains the corollary (p. 110).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): Two distinct points A and B determine a unique circle passing through them. Reason (R): Every point on the perpendicular bisector of AB is equidistant from A and B.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (infinitely many circles pass through A and B). R is true (Section 5.3).',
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
                'name' => '[Board S5] Find the distance of a 14 cm chord from the centre of a circle of radius 25 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = √(25² − 7²) = √(625 − 49) = √576 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['18 cm', false],
                    ['12 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In a cyclic quadrilateral ABCD, ∠A = 85° and ∠D = 95°. Find ∠C and ∠B.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠C = 180° − 85° = 95° and ∠B = 180° − 95° = 85°.',
                'options' => [
                    ['∠C = 95°, ∠B = 85°', true],
                    ['∠C = 85°, ∠B = 95°', false],
                    ['∠C = 105°, ∠B = 75°', false],
                    ['∠C = 90°, ∠B = 90°', false],
                ],
            ],
            [
                'name' => '[Board S5] An arc subtends 240° at the centre (major arc). What angle does it subtend at a point on the minor arc?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Theorem 9: 240° / 2 = 120°.',
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['180°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S5] A chord of length 20 cm is drawn in a circle of radius 10 cm. What is its distance from the centre?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'It is a diameter (20 = 2 × 10), so its distance from the centre is 0 cm.',
                'options' => [
                    ['0 cm', true],
                    ['10 cm', false],
                    ['5 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Two chords subtend angles 35° and 35° at points on the major arc. What angle do they subtend at the centre?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By Theorem 9, each subtends 2 × 35° = 70° at the centre.',
                'options' => [
                    ['70° each', true],
                    ['35° each', false],
                    ['140° each', false],
                    ['17.5° each', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] A chord of a circle is equal to the radius r of the circle. Find the angle subtended by the chord at a point on the major arc.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The chord and two radii form an equilateral triangle, so central angle = 60°. Angle on major arc = 60° / 2 = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['150°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S5] A chord of a circle is equal to the radius r. Find the angle subtended by the chord at a point on the minor arc.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Central angle of major arc = 360° − 60° = 300°. Angle on minor arc = 300° / 2 = 150° (also 180° − 30° = 150° by cyclic quadrilateral).',
                'options' => [
                    ['150°', true],
                    ['30°', false],
                    ['120°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 17 cm, two parallel chords of lengths 30 cm and 16 cm lie on opposite sides of the centre. Find the distance between them.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = √(17² − 15²) = 8 cm; d₂ = √(17² − 8²) = 15 cm. Opposite sides ⇒ 8 + 15 = 23 cm.',
                'options' => [
                    ['23 cm', true],
                    ['7 cm', false],
                    ['15 cm', false],
                    ['17 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 17 cm, two parallel chords of lengths 30 cm and 16 cm lie on the same side of the centre. Find the distance between them.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '15 − 8 = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['23 cm', false],
                    ['8 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If the opposite angles of a cyclic quadrilateral are (5x − 15)° and (4x + 15)°, find x and the two angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9x = 180 ⇒ x = 20. Angles are 85° and 95°.',
                'options' => [
                    ['x = 20; 85° and 95°', true],
                    ['x = 20; 75° and 105°', false],
                    ['x = 18; 75° and 87°', false],
                    ['x = 25; 110° and 115°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a cyclic quadrilateral ABCD, ∠A + ∠B = 190° and ∠B + ∠C = 170°. Find all four angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum of A+B+B+C = 360° ⇒ (A+C) + 2B = 360° ⇒ 180° + 2B = 360° ⇒ ∠B = 90°, ∠D = 90°, ∠A = 100°, ∠C = 80°.',
                'options' => [
                    ['∠A = 100°, ∠B = 90°, ∠C = 80°, ∠D = 90°', true],
                    ['∠A = 90°, ∠B = 100°, ∠C = 90°, ∠D = 80°', false],
                    ['∠A = 110°, ∠B = 80°, ∠C = 70°, ∠D = 100°', false],
                    ['∠A = 95°, ∠B = 95°, ∠C = 85°, ∠D = 85°', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A chord of length 16 cm is at distance 15 cm from the centre of a circle. Find the length of a chord of the same circle that is at distance 8 cm from the centre.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'r = √(8² + 15²) = 17 cm. At d = 8 cm, half-chord = √(17² − 8²) = 15 cm ⇒ chord length = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['15 cm', false],
                    ['16 cm', false],
                    ['34 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] An isosceles right triangle with equal legs 10 cm is inscribed in a circle. Find the radius of the circle and the distance of each leg from the centre.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Hypotenuse = 10√2 cm ⇒ circumradius = 5√2 cm. Each leg is at distance √((5√2)² − 5²) = √(50 − 25) = 5 cm.',
                'options' => [
                    ['Radius = 5√2 cm, distance of each leg = 5 cm', true],
                    ['Radius = 10 cm, distance of each leg = 5 cm', false],
                    ['Radius = 5 cm, distance of each leg = 5 cm', false],
                    ['Radius = 5√2 cm, distance of each leg = 5√2 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Three points A, B, C lie on a circle with centre O such that ∠AOB = 90° and ∠BOC = 120° (with A, B, C in order). Find ∠ABC.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Reflex angle subtended by arc AC via outside = 360° − (90° + 120°) = 150° (major arc AC). So ∠ABC = 150° / 2 = 75°.',
                'options' => [
                    ['75°', true],
                    ['105°', false],
                    ['150°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S5] A circle has radius 13 cm. Two parallel chords of lengths 10 cm and 24 cm are drawn. Find the TWO possible distances between the chords.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = 12 cm, d₂ = 5 cm. Same side: 12 − 5 = 7 cm. Opposite sides: 12 + 5 = 17 cm.',
                'options' => [
                    ['7 cm (same side) or 17 cm (opposite sides)', true],
                    ['7 cm only', false],
                    ['17 cm only', false],
                    ['5 cm or 12 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Circular Ferris Wheel): A Ferris wheel has radius 10 m and 12 evenly spaced cabins around its rim. What central angle does the arc between two adjacent cabins subtend?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '360° / 12 = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Bridge Arch Symmetry): A semicircular arch has span (diameter) 20 m. At any point C on the semicircular arch, a steel beam connects C to both ends A and B of the span. What is ∠ACB?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By the corollary to Theorem 9 (angle in a semicircle), ∠ACB = 90°.',
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['60°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Cyclic Seating Rule): Four students stand at points P, Q, R, S forming a cyclic quadrilateral. If ∠P = 72°, what is the angle ∠R directly opposite to P?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Theorem 11: ∠P + ∠R = 180° ⇒ ∠R = 180° − 72° = 108°.',
                'options' => [
                    ['108°', true],
                    ['72°', false],
                    ['18°', false],
                    ['144°', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'I’m Up and Down, and Round and Round, Board Set-5', $questionsData);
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
