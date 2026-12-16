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

class Class9MathsChapter12QuadrilateralsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 12: Quadrilaterals.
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
                'name' => 'Chapter 12: Quadrilaterals',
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
                'name' => '[Board S5] Another name for a quadrilateral is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p.51: Quadrilaterals are also called 4-gons.',
                'options' => [
                    ['4-gon', true],
                    ['3-gon', false],
                    ['5-gon', false],
                    ['6-gon', false],
                ],
            ],
            [
                'name' => '[Board S5] In quadrilateral ABCD, which sides are adjacent to side CD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sides sharing endpoint C or D are BC and DA.',
                'options' => [
                    ['BC and DA', true],
                    ['AB only', false],
                    ['AB and BC', false],
                    ['AC and BD', false],
                ],
            ],
            [
                'name' => '[Board S5] In a convex quadrilateral, the diagonals always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diagonals of a convex quadrilateral intersect in its interior.',
                'options' => [
                    ['Intersect inside the quadrilateral', true],
                    ['Do not intersect', false],
                    ['Are equal', false],
                    ['Are perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S5] In a parallelogram ABCD, if ∠B = 65°, what is ∠D?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite angles of a parallelogram are equal: ∠D = ∠B = 65°.',
                'options' => [
                    ['65°', true],
                    ['115°', false],
                    ['90°', false],
                    ['130°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a parallelogram, the sum of any two adjacent angles is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Co-interior angles along parallel sides sum to 180°.',
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['270°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a square ABCD, diagonals AC and BD intersect at O. What is ∠AOB?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diagonals of a square are perpendicular bisectors, so ∠AOB = 90°.',
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['60°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S5] If D and E are midpoints of sides AB and AC of ΔABC and BC = 18 cm, what is DE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By the Midpoint Theorem, DE = BC/2 = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['18 cm', false],
                    ['36 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The centroid of a triangle divides each median in the ratio:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 8: 2 : 1 (longer part from the vertex).',
                'options' => [
                    ['2 : 1', true],
                    ['1 : 1', false],
                    ['3 : 1', false],
                    ['3 : 2', false],
                ],
            ],
            [
                'name' => '[Board S5] If median BE has BE = 12 cm and M is the centroid, what is ME (shorter part)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'ME = (1/3) × 12 = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['8 cm', false],
                    ['6 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The Varignon parallelogram of a square ABCD is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because AC = BD and AC ⊥ BD in a square, the Varignon parallelogram PQRS is also a square.',
                'options' => [
                    ['Square', true],
                    ['Non-square rhombus', false],
                    ['Non-square rectangle', false],
                    ['Trapezium', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the sum of interior angles of a regular octagon (n = 8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(8 − 2) × 180° = 1080°.',
                'options' => [
                    ['1080°', true],
                    ['900°', false],
                    ['1260°', false],
                    ['720°', false],
                ],
            ],
            [
                'name' => '[Board S5] Each interior angle of a regular octagon is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1080° / 8 = 135°.',
                'options' => [
                    ['135°', true],
                    ['120°', false],
                    ['108°', false],
                    ['144°', false],
                ],
            ],
            [
                'name' => '[Board S5] In a trapezium with parallel sides 6 cm and 14 cm, what is the length of its midline joining midpoints of non-parallel sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6 + 14)/2 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['8 cm', false],
                    ['20 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] What is a tiling of the plane that never repeats the same pattern called (p.73–74)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An aperiodic tiling.',
                'options' => [
                    ['Aperiodic tiling', true],
                    ['Periodic tiling', false],
                    ['Parallelogram grid', false],
                    ['Scissors congruence', false],
                ],
            ],
            [
                'name' => '[Board S5] Which theorem is generalized in Grade 10 by dropping the midpoint condition and assuming only PQ ∥ BC (p.65)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Basic Proportionality Theorem (Thales’s Theorem).',
                'options' => [
                    ['Basic Proportionality Theorem', true],
                    ['Centroid Theorem', false],
                    ['Varignon’s Theorem', false],
                    ['Theorem 5', false],
                ],
            ],
            [
                'name' => '[Board S5] A quadrilateral whose diagonals are equal and bisect each other at right angles is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Bisecting ⇒ parallelogram; equal ⇒ rectangle; perpendicular ⇒ rhombus. Combined ⇒ square.',
                'options' => [
                    ['Square', true],
                    ['Non-square rectangle', false],
                    ['Non-square rhombus', false],
                    ['Kite', false],
                ],
            ],
            [
                'name' => '[Board S5] How many diagonals does a 10-gon (decagon) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10(10 − 3)/2 = 35 diagonals.',
                'options' => [
                    ['35', true],
                    ['27', false],
                    ['45', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S5] If three angles of a quadrilateral are each 85°, what is the fourth angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − 3(85°) = 360° − 255° = 105°.',
                'options' => [
                    ['105°', true],
                    ['95°', false],
                    ['85°', false],
                    ['115°', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): Joining the midpoints of a triangle divides it into 4 congruent triangles. Reason (R): Each of the 4 small triangles has sides equal to half the sides of the original triangle (SSS congruence).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 12.3 Q1i).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): If a quadrilateral has one pair of equal opposite sides, it must be a parallelogram. Reason (R): A quadrilateral with one pair of opposite sides BOTH equal AND parallel is a parallelogram.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (counterexample: isosceles trapezium has one pair of equal opposite sides). R is true (Theorem 5).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] In a parallelogram ABCD, the diagonals AC and BD intersect at O. If AO = 5x − 2 and OC = 3x + 4, find x and AC.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5x − 2 = 3x + 4 ⇒ 2x = 6 ⇒ x = 3. AO = 13 ⇒ AC = 26.',
                'options' => [
                    ['x = 3, AC = 26', true],
                    ['x = 3, AC = 13', false],
                    ['x = 2, AC = 16', false],
                    ['x = 4, AC = 36', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the interior angle sum of a 12-gon (dodecagon).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(12 − 2) × 180° = 1800°.',
                'options' => [
                    ['1800°', true],
                    ['1620°', false],
                    ['1440°', false],
                    ['2160°', false],
                ],
            ],
            [
                'name' => '[Board S5] In ΔABC, P and Q are midpoints of AB and AC. If PQ = 3x + 1 and BC = 8x − 4, find x and BC.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2(3x + 1) = 8x − 4 ⇒ 6x + 2 = 8x − 4 ⇒ 2x = 6 ⇒ x = 3. BC = 20.',
                'options' => [
                    ['x = 3, BC = 20', true],
                    ['x = 3, BC = 10', false],
                    ['x = 5, BC = 36', false],
                    ['x = 2, BC = 12', false],
                ],
            ],
            [
                'name' => '[Board S5] A rhombus has perimeter 52 cm. Find its side length.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'All four sides are equal: 52 / 4 = 13 cm.',
                'options' => [
                    ['13 cm', true],
                    ['26 cm', false],
                    ['12 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If a regular polygon has each interior angle equal to 120°, how many sides does it have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Exterior angle = 180° − 120° = 60° ⇒ n = 360° / 60° = 6 (hexagon).',
                'options' => [
                    ['6 sides (hexagon)', true],
                    ['5 sides (pentagon)', false],
                    ['8 sides (octagon)', false],
                    ['4 sides (square)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] In a parallelogram ABCD, ∠A = 60°. Find ∠B, ∠C, and ∠D.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠C = ∠A = 60°; ∠B = ∠D = 180° − 60° = 120°.',
                'options' => [
                    ['∠B = 120°, ∠C = 60°, ∠D = 120°', true],
                    ['∠B = 60°, ∠C = 120°, ∠D = 120°', false],
                    ['∠B = 100°, ∠C = 60°, ∠D = 140°', false],
                    ['∠B = 90°, ∠C = 60°, ∠D = 90°', false],
                ],
            ],
            [
                'name' => '[Board S5] In trapezium ABCD with parallel sides AB = 7 cm and CD = 13 cm, E and F are midpoints of AD and BC. Find the ratio Area(ABFE) : Area(EFCD).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'EF = (7 + 13)/2 = 10 cm. Both trapezia share equal height h. Area(ABFE) = (7+10)h/2 = 8.5h; Area(EFCD) = (10+13)h/2 = 11.5h. Ratio = 17 : 23.',
                'options' => [
                    ['17 : 23', true],
                    ['7 : 13', false],
                    ['1 : 1', false],
                    ['10 : 13', false],
                ],
            ],
            [
                'name' => '[Board S5] In ΔABC, the area is 64 cm². Midpoints P, Q, R form ΔPQR, and midpoints of ΔPQR form ΔXYZ. What is the area of ΔXYZ?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area(ΔPQR) = 64/4 = 16 cm². Area(ΔXYZ) = 16/4 = 4 cm².',
                'options' => [
                    ['4 cm²', true],
                    ['8 cm²', false],
                    ['16 cm²', false],
                    ['2 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether a quadrilateral can have side lengths 4 cm, 5 cm, 6 cm, and 16 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum of the three shorter sides = 4 + 5 + 6 = 15 cm < 16 cm. Since 15 < 16, NO such quadrilateral can exist.',
                'options' => [
                    ['No, because 4 + 5 + 6 = 15 < 16', true],
                    ['Yes, because all four numbers are positive', false],
                    ['Yes, it forms a parallelogram', false],
                    ['No, because 4 + 5 > 6', false],
                ],
            ],
            [
                'name' => '[Board S5] If the diagonals of a quadrilateral bisect each other and are equal, what special quadrilateral is it?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Bisecting diagonals ⇒ parallelogram (Theorem 4). Equal diagonals ⇒ rectangle (Ex Set 12.2 Q1iii).',
                'options' => [
                    ['Rectangle', true],
                    ['Rhombus', false],
                    ['Kite', false],
                    ['Trapezium', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of the median AM of ΔABC if centroid G lies on AM with GM = 4.5 cm?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since GM is 1/3 of AM, AM = 3 × 4.5 = 13.5 cm (AG = 9 cm).',
                'options' => [
                    ['13.5 cm', true],
                    ['9 cm', false],
                    ['18 cm', false],
                    ['6.75 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] State the converse of “If a quadrilateral is a rhombus, then its diagonals bisect its angles” (Ex Set 12.2 Q3i). Is the converse true, or is a counterexample possible?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Converse: “If the diagonals of a quadrilateral bisect its angles, then it is a rhombus.” Let ∠A = 2α, ∠B = 2β, ∠C = 2γ, ∠D = 2δ. By diagonal AC, in ΔABC and ΔADC we get α + β + γ = 180° = α + δ + γ ⇒ β = δ, and similarly α = γ. Thus opposite angles are equal (parallelogram by Theorem 3) and diagonal AC bisects ∠A ⇒ rhombus!',
                'options' => [
                    ['Yes, it IS true (opposite angles become equal ⇒ parallelogram ⇒ rhombus).', true],
                    ['No; counterexample is a non-rhombus kite.', false],
                    ['No; counterexample is a rectangle.', false],
                    ['True only for squares.', false],
                ],
            ],
            [
                'name' => '[Board S5] Given a Varignon parallelogram PQRS of a quadrilateral ABCD (Ex Set 12.3 Q5i–ii, Fig. 12.25), how do you reconstruct a congruent copy A′B′C′D′ of ABCD?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Choose vertex A′ anywhere in the plane. Reflect A′ across P to get B′, reflect B′ across Q to get C′, and reflect C′ across R to get D′ (making P, Q, R midpoints of A′B′, B′C′, C′D′). Because PQRS is a parallelogram, S is automatically the midpoint of D′A′, and A′B′C′D′ is congruent to ABCD when A′ is placed in the correct position relative to PQRS.',
                'options' => [
                    ['Pick A′, reflect across P → B′, Q → C′, R → D′; S automatically bisects D′A′.', true],
                    ['Join diagonals PR and QS directly.', false],
                    ['Draw perpendicular bisectors of PQ and QR.', false],
                    ['It is impossible to reconstruct from PQRS.', false],
                ],
            ],
            [
                'name' => '[Board S5] In a parallelogram ABCD, the diagonals divide it into 4 triangles. Compare their areas and justify using Theorem 1(c).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Since diagonals bisect each other at O, AO = OC and BO = OD. Triangles with equal bases and the same height have equal areas, so Area(ΔAOB) = Area(ΔBOC) = Area(ΔCOD) = Area(ΔDOA) = (1/4) Area(ABCD).',
                'options' => [
                    ['All 4 triangles have equal area (each is 1/4 of ABCD).', true],
                    ['Only opposite pairs have equal area.', false],
                    ['The areas are in ratio 1 : 2 : 3 : 4.', false],
                    ['All 4 triangles are always congruent.', false],
                ],
            ],
            [
                'name' => '[Board S5] Review the proof of Ex Q24 (shaded centre square, Fig. 12.43) using unit side length 1. What is the side length of the shaded square?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The shaded square has area 1/5 of the unit square (area = 1/5), so its side length is 1/√5 = √5/5.',
                'options' => [
                    ['1/√5 (area = 1/5)', true],
                    ['1/2 (area = 1/4)', false],
                    ['1/√2 (area = 1/2)', false],
                    ['1/√3 (area = 1/3)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Kite-Shaped Garden): A gardener builds a kite-shaped bed with unequal diagonals of 16 m and 12 m crossing at 90°. If the gardener joins the midpoints of all four sides to plant flowers, what shape is the inner flowerbed?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Since diagonals are perpendicular (AC ⊥ BD) and unequal (AC ≠ BD), the Varignon parallelogram has 4 right angles and unequal adjacent sides (8 m and 6 m) — a RECTANGLE!',
                'options' => [
                    ['A rectangle (8 m × 6 m)', true],
                    ['A square (7 m × 7 m)', false],
                    ['A rhombus', false],
                    ['A trapezium', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Triangular Flag Design): A school flag ΔABC has base BC = 30 cm. A stripe DE is stitched parallel to BC joining the midpoints of AB and AC. What is the length of stripe DE?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By the Midpoint Theorem (Theorem 6), DE = BC/2 = 30/2 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['30 cm', false],
                    ['10 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Regular Polygon Tile Check): A decorator wants to tile a floor using only one type of regular polygon. Which of these three regular polygons will WORK without gaps or overlaps: equilateral triangle (60°), square (90°), regular pentagon (108°), regular hexagon (120°)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '60°, 90°, and 120° all divide 360° evenly (6, 4, and 3 copies per vertex). Only the regular pentagon (108°) fails.',
                'options' => [
                    ['Equilateral triangle, square, and regular hexagon (all except regular pentagon)', true],
                    ['Only square', false],
                    ['Only regular pentagon', false],
                    ['All four work', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadrilaterals, Board Set-5', $questionsData);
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
