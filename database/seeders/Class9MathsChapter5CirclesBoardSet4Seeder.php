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

class Class9MathsChapter5CirclesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 5: I’m Up and Down, and Round and Round.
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
                'name' => '[Board S4] In Fig. 5.3, A is the centre of the circle and B, C are points on the circle. What is the line segment BC called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.1: Chord.',
                'options' => [
                    ['Chord', true],
                    ['Radius', false],
                    ['Diameter always', false],
                    ['Arc', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.3, what is the angle subtended by chord BC at the centre A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.1: ∠BAC.',
                'options' => [
                    ['∠BAC', true],
                    ['∠ABC', false],
                    ['∠BCA', false],
                    ['∠BDC', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the largest circle passing through two distinct points A and B (Think and Reflect p. 95)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There is no largest circle — the radius can increase without bound along the perpendicular bisector.',
                'options' => [
                    ['There is no largest circle (radius can increase indefinitely)', true],
                    ['Circle of radius AB', false],
                    ['Circle of radius 2AB', false],
                    ['Circle of radius AB / 2', false],
                ],
            ],
            [
                'name' => '[Board S4] For a triangle inscribed in a circle, the circle is said to _____ the triangle.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: Circumscribe.',
                'options' => [
                    ['Circumscribe', true],
                    ['Bisect', false],
                    ['Subtend', false],
                    ['Intersect only twice', false],
                ],
            ],
            [
                'name' => '[Board S4] Two chords AB and CD are equal in length in a circle of radius 9 cm. If AB is 4 cm from the centre, how far is CD from the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 6: Equal chords are equidistant from the centre ⇒ 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['8 cm', false],
                    ['2 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two chords PQ and RS are both 5 cm from the centre of a circle. If PQ = 14 cm, what is RS?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 7: Equidistant chords have equal length ⇒ 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['7 cm', false],
                    ['10 cm', false],
                    ['28 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If an arc is pushed down until the chord becomes a single point, its length is 0 and its distance from the centre is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.6.1 Comment: Equal to the radius r.',
                'options' => [
                    ['The radius r', true],
                    ['0', false],
                    ['The diameter 2r', false],
                    ['r / 2', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.17, points A and B divide a circle into two arcs. The bigger of the two is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.7: Major arc.',
                'options' => [
                    ['Major arc', true],
                    ['Minor arc', false],
                    ['Semicircle', false],
                    ['Chord', false],
                ],
            ],
            [
                'name' => '[Board S4] In a circle, if ∠AOB = 90° is the angle subtended by chord AB at centre O, what is ∠APB for a point P on the major arc?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 9: 90° / 2 = 45°.',
                'options' => [
                    ['45°', true],
                    ['90°', false],
                    ['180°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S4] A quadrilateral whose all four vertices lie on a circle is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.8: Cyclic quadrilateral.',
                'options' => [
                    ['Cyclic quadrilateral', true],
                    ['Rhombus', false],
                    ['Kite always', false],
                    ['Parallelogram always', false],
                ],
            ],
            [
                'name' => '[Board S4] If one angle of a cyclic quadrilateral is 90°, what is its opposite angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 11: 180° − 90° = 90°.',
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['45°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.25, chord AB subtends angles at points D and E on the same major arc. Which statement is true?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 110: Angles in the same arc segment are equal: ∠ADB = ∠AEB.',
                'options' => [
                    ['∠ADB = ∠AEB', true],
                    ['∠ADB > ∠AEB', false],
                    ['∠ADB + ∠AEB = 180°', false],
                    ['∠ADB = 2∠AEB', false],
                ],
            ],
            [
                'name' => '[Board S4] Which theorem proves that if a line segment AB subtends equal angles at two points C, D on the same side of AB, then A, B, C, D are concyclic?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.8: Theorem 10.',
                'options' => [
                    ['Theorem 10', true],
                    ['Theorem 2', false],
                    ['Theorem 4', false],
                    ['Theorem 8', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the rotational symmetry angle of a square (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square maps to itself at multiples of 90° (90°, 180°, 270°, 360°).',
                'options' => [
                    ['Multiples of 90°', true],
                    ['Any angle', false],
                    ['Multiples of 60°', false],
                    ['Multiples of 72°', false],
                ],
            ],
            [
                'name' => '[Board S4] Can there be other triangles congruent to △ABC that share the same circumcircle (Think, Draw and Infer p. 98)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Yes! Rotating or reflecting △ABC about the circumcentre produces infinitely many congruent triangles inscribed in the same circumcircle.',
                'options' => [
                    ['Yes, infinitely many by rotating/reflecting about the circumcentre', true],
                    ['No, only △ABC can fit in that circle', false],
                    ['Only one other triangle', false],
                    ['Only if △ABC is equilateral', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC with AB = 6 cm, BC = 7 cm, CA = 7 cm (Ex Set 5.1 Q3), O is the circumcentre. How do OA, OB, OC compare?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All three are radii of the circumcircle, so OA = OB = OC.',
                'options' => [
                    ['OA = OB = OC', true],
                    ['OA < OB = OC', false],
                    ['OA > OB = OC', false],
                    ['OA + OB = OC', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following triples of side lengths CANNOT be half-chord, distance from centre, and radius of a circle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Check Pythagorean theorem: 3²+4²=5², 5²+12²=13², 8²+15²=17², whereas 4²+5²=41 ≠ 6²=36.',
                'options' => [
                    ['4, 5, 6', true],
                    ['3, 4, 5', false],
                    ['5, 12, 13', false],
                    ['8, 15, 17', false],
                ],
            ],
            [
                'name' => '[Board S4] In a cyclic quadrilateral ABCD, ∠B = 115°. What is the exterior angle at D formed by extending side CD to E?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Ex Q21, exterior angle equals interior opposite angle: ∠CDE = ∠B = 115°.',
                'options' => [
                    ['115°', true],
                    ['65°', false],
                    ['90°', false],
                    ['130°', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): In a circle, equal chords subtend equal angles at the centre. Reason (R): Two triangles formed by equal chords and radii are congruent by SSS.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains Theorem 2 (p. 99).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): A parallelogram with angles 70°, 110°, 70°, 110° is cyclic. Reason (R): In a cyclic quadrilateral, opposite angles add up to 180°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (70° + 70° = 140° ≠ 180°). R is true (Theorem 11).',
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
                'name' => '[Board S4] In a circle, a chord of length 30 cm is 8 cm from the centre. Find the diameter.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = √(15² + 8²) = √289 = 17 cm ⇒ diameter = 34 cm.',
                'options' => [
                    ['34 cm', true],
                    ['17 cm', false],
                    ['23 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle has radius 20 cm. Find the length of a chord at distance 12 cm from the centre.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = √(20² − 12²) = √(400 − 144) = √256 = 16 cm ⇒ chord length = 32 cm.',
                'options' => [
                    ['32 cm', true],
                    ['16 cm', false],
                    ['24 cm', false],
                    ['28 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If an arc subtends 150° at the centre, find the angle subtended at a point on the major arc.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Theorem 9: 150° / 2 = 75°.',
                'options' => [
                    ['75°', true],
                    ['150°', false],
                    ['300°', false],
                    ['105°', false],
                ],
            ],
            [
                'name' => '[Board S4] In a cyclic quadrilateral ABCD, ∠A = 2∠C. Find ∠A and ∠C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2∠C + ∠C = 180° ⇒ 3∠C = 180° ⇒ ∠C = 60°, ∠A = 120°.',
                'options' => [
                    ['∠A = 120°, ∠C = 60°', true],
                    ['∠A = 60°, ∠C = 120°', false],
                    ['∠A = 90°, ∠C = 90°', false],
                    ['∠A = 100°, ∠C = 80°', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the radius of a circle whose diameter equals the chord length of a 12 cm chord?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Diameter = 12 cm ⇒ radius = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['12 cm', false],
                    ['24 cm', false],
                    ['3 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] In a circle of radius 25 cm, find the distance of a chord of length 48 cm from the centre.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = √(25² − 24²) = √(625 − 576) = √49 = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['24 cm', false],
                    ['1 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle of radius 10 cm has two equal chords of length 12 cm. Find the sum of their distances from the centre.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each chord is at distance √(10² − 6²) = 8 cm. Sum = 8 + 8 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In a cyclic quadrilateral ABCD, ∠A = 3x°, ∠B = 4y°, ∠C = 6x°, and ∠D = 5y°. Find x and y.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9x = 180 ⇒ x = 20; 9y = 180 ⇒ y = 20.',
                'options' => [
                    ['x = 20 and y = 20', true],
                    ['x = 18 and y = 20', false],
                    ['x = 20 and y = 18', false],
                    ['x = 15 and y = 25', false],
                ],
            ],
            [
                'name' => '[Board S4] Two chords AB = 12 cm and CD = 16 cm lie in a circle of radius 10 cm. Which chord is closer to the centre, and by how much?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd(AB) = √(100 − 36) = 8 cm; d(CD) = √(100 − 64) = 6 cm. CD is closer by 8 − 6 = 2 cm.',
                'options' => [
                    ['CD is closer by 2 cm', true],
                    ['AB is closer by 2 cm', false],
                    ['CD is closer by 4 cm', false],
                    ['Both are equidistant', false],
                ],
            ],
            [
                'name' => '[Board S4] A chord of length 10 cm subtends 90° at the centre. Find the radius of the circle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r² + r² = 10² ⇒ 2r² = 100 ⇒ r² = 50 ⇒ r = 5√2 cm.',
                'options' => [
                    ['5√2 cm', true],
                    ['5 cm', false],
                    ['10√2 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Using Theorem 5 (converse of Theorem 4, Ex Set 5.3 Q1), which congruence criterion proves AM = BM when ∠CMA = ∠CMB = 90°?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In right triangles △CMA and △CMB: CA = CB (radii, hypotenuse), CM = CM (common side), ∠CMA = ∠CMB = 90° ⇒ RHS congruence.',
                'options' => [
                    ['RHS congruence', true],
                    ['SSS congruence', false],
                    ['ASA congruence', false],
                    ['AAA similarity', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Two parallel chords of lengths 16 cm and 12 cm lie on opposite sides of the centre in a circle of radius 10 cm. Find the distance between them.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = √(10² − 8²) = 6 cm, d₂ = √(10² − 6²) = 8 cm. Opposite sides ⇒ 6 + 8 = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['2 cm', false],
                    ['10 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A regular square of side 10 cm is inscribed in a circle. Find the radius of the circle and the distance of each side from the centre.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Diameter = diagonal = 10√2 cm ⇒ radius = 5√2 cm. Distance of each side from centre = 10 / 2 = 5 cm.',
                'options' => [
                    ['Radius = 5√2 cm, distance = 5 cm', true],
                    ['Radius = 5 cm, distance = 5√2 cm', false],
                    ['Radius = 10 cm, distance = 5 cm', false],
                    ['Radius = 5√2 cm, distance = 2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In a circle, two parallel chords CC′ and DD′ are drawn perpendicular to a diameter AB (End-of-Chapter Ex Q25). By symmetry about diameter AB, what is true about the segment MM′ joining midpoints M of CD and M′ of C′D′?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Diameter AB is a line of reflection symmetry swapping C↔C′ and D↔D′. Hence M (midpoint of CD) reflects to M′ (midpoint of C′D′), so MM′ is perpendicular to AB.',
                'options' => [
                    ['MM′ is perpendicular to AB because AB is a line of reflection symmetry swapping C↔C′ and D↔D′', true],
                    ['MM′ is parallel to AB', false],
                    ['MM′ always passes through C', false],
                    ['MM′ equals the radius', false],
                ],
            ],
            [
                'name' => '[Board S4] In a circle, a chord of length 24 cm is at distance 5 cm from the centre. Another chord is at distance 12 cm from the centre. Find the length of the second chord.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'r = √(12² + 5²) = 13 cm. For d = 12 cm, half-chord = √(13² − 12²) = 5 cm ⇒ chord length = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['24 cm', false],
                    ['12 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Solar Eclipse & Full Moon, Fig. 5.2): Both appear circular. A circular model of radius 15 cm has a chord 18 cm long. Find its distance from the centre.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Half-chord = 9 cm, r = 15 cm ⇒ d = √(15² − 9²) = √144 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['9 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Inscribed Kite Garden): A cyclic quadrilateral garden has consecutive sides 5 m, 5 m, 12 m, and 12 m (Ex Q10). What is the length of the diameter that splits it into two congruent right triangles?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By Baudhāyana–Pythagoras Theorem, diameter = √(5² + 12²) = √169 = 13 m.',
                'options' => [
                    ['13 m', true],
                    ['17 m', false],
                    ['12 m', false],
                    ['10 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Arc Angle Check, Ex p. 107): In a circle with centre O, arc AKB subtends 130° at O and arc CLD subtends 230° at O. Classify both arcs.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '130° < 180° ⇒ arc AKB is minor; 230° > 180° ⇒ arc CLD is major.',
                'options' => [
                    ['AKB is minor, CLD is major', true],
                    ['AKB is major, CLD is minor', false],
                    ['Both are minor', false],
                    ['Both are major', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'I’m Up and Down, and Round and Round, Board Set-4', $questionsData);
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
