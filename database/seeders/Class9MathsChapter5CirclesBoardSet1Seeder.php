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

class Class9MathsChapter5CirclesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 5: I’m Up and Down, and Round and Round.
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
                'name' => '[Board S1] In the cave paintings of Gudahandi in Odisha, which geometric patterns are seen?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Introduction: Triangles, squares, circles, and ovals.',
                'options' => [
                    ['Triangles, squares, circles, and ovals', true],
                    ['Only straight lines', false],
                    ['Only spirals', false],
                    ['Only hexagons', false],
                ],
            ],
            [
                'name' => '[Board S1] A circle is defined as the locus of all points in a plane that are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.1: Equidistant from a given fixed point (the centre) in that plane.',
                'options' => [
                    ['Equidistant from a fixed point', true],
                    ['Equidistant from two fixed points', false],
                    ['Collinear with two given points', false],
                    ['On the perpendicular bisector of a segment', false],
                ],
            ],
            [
                'name' => '[Board S1] A chord passing through the centre of a circle is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.1: Diameter.',
                'options' => [
                    ['Diameter', true],
                    ['Radius', false],
                    ['Minor arc', false],
                    ['Major arc', false],
                ],
            ],
            [
                'name' => '[Board S1] How many lines of reflection symmetry does a circle have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.2: All diameters are lines of reflection symmetry, so infinitely many.',
                'options' => [
                    ['Infinitely many', true],
                    ['4', false],
                    ['2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the length of the longest chord in a circle of radius 5 units (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The longest chord is a diameter: 2 × 5 = 10 units.',
                'options' => [
                    ['10 units', true],
                    ['5 units', false],
                    ['2.5 units', false],
                    ['25 units', false],
                ],
            ],
            [
                'name' => '[Board S1] How many circles can pass through two distinct points A and B on a plane (Section 5.3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Infinitely many; their centres all lie on the perpendicular bisector of AB.',
                'options' => [
                    ['Infinitely many', true],
                    ['Exactly one', false],
                    ['Exactly two', false],
                    ['None', false],
                ],
            ],
            [
                'name' => '[Board S1] Where do the centres of all circles passing through two given points A and B lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: On the perpendicular bisector of segment AB.',
                'options' => [
                    ['On the perpendicular bisector of AB', true],
                    ['On the line AB itself', false],
                    ['Only at the midpoint of AB', false],
                    ['On a circle of radius AB', false],
                ],
            ],
            [
                'name' => '[Board S1] According to Theorem 1, how many circles pass through three non-collinear points?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 1: There is a unique circle passing through three non-collinear points.',
                'options' => [
                    ['Exactly one (a unique circle)', true],
                    ['Infinitely many', false],
                    ['Two', false],
                    ['None', false],
                ],
            ],
            [
                'name' => '[Board S1] For an acute-angled triangle, where does the circumcentre lie (Fig. 5.5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: Inside the triangle.',
                'options' => [
                    ['Inside the triangle', true],
                    ['Outside the triangle', false],
                    ['At the midpoint of the longest side', false],
                    ['At the right-angle vertex', false],
                ],
            ],
            [
                'name' => '[Board S1] For a right-angled triangle, where does the circumcentre lie (Fig. 5.7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: At the midpoint of the hypotenuse.',
                'options' => [
                    ['At the midpoint of the hypotenuse', true],
                    ['Inside the triangle', false],
                    ['Outside the triangle', false],
                    ['At the right-angle vertex', false],
                ],
            ],
            [
                'name' => '[Board S1] Equal chords of a circle subtend _____ angles at the centre (Theorem 2):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 2: Equal angles (proved by SSS congruence).',
                'options' => [
                    ['Equal', true],
                    ['Complementary', false],
                    ['Supplementary', false],
                    ['Right', false],
                ],
            ],
            [
                'name' => '[Board S1] Which congruence criterion is used to prove Theorem 2 (equal chords subtend equal angles at the centre)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.4: CA = CD = r, CB = CE = r, AB = DE ⇒ SSS congruence.',
                'options' => [
                    ['SSS congruence', true],
                    ['SAS congruence', false],
                    ['RHS congruence', false],
                    ['ASA congruence', false],
                ],
            ],
            [
                'name' => '[Board S1] The perpendicular from the centre of a circle to a chord _____ the chord (Theorem 5):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 5: Bisects the chord.',
                'options' => [
                    ['Bisects', true],
                    ['Triples', false],
                    ['Doubles', false],
                    ['Is parallel to', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the distance of the diameter from the centre of a circle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.6.1: Since the diameter passes through the centre, its distance from the centre is 0.',
                'options' => [
                    ['0', true],
                    ['r', false],
                    ['2r', false],
                    ['r/2', false],
                ],
            ],
            [
                'name' => '[Board S1] An arc of a circle subtends an angle of 70° at the centre. What is the angle it subtends at a point on the remaining part of the circle (End-of-Chapter Ex Q2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 9, angle at circumference = (1/2) × 70° = 35°.',
                'options' => [
                    ['35°', true],
                    ['70°', false],
                    ['140°', false],
                    ['110°', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the angle subtended by a diameter at any point on the circle (Corollary p. 110)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Corollary: (1/2) × 180° = 90°.',
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['60°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S1] Four points that lie on the same circle are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.8: Concyclic points.',
                'options' => [
                    ['Concyclic', true],
                    ['Collinear', false],
                    ['Coplanar only', false],
                    ['Congruent', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the sum of two opposite angles of a cyclic quadrilateral (Theorem 11)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 11: 180°.',
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['270°', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): For an obtuse-angled triangle, the circumcentre lies outside the triangle. Reason (R): The circumcentre is the unique intersection point of the perpendicular bisectors of the sides of the triangle.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R is the true definition explaining how the circumcentre is located (Fig. 5.6).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): Three collinear points A, B, and C always have a unique circle passing through them. Reason (R): The perpendicular bisectors of AB and BC are parallel when A, B, C are collinear.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (no circle passes through three collinear points). R is true (Think, Draw and Infer p. 98).',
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
                'name' => '[Board S1] In a circle, a chord is 5 cm away from the centre. If the radius is 13 cm, find the length of the chord (End-of-Chapter Ex Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = √(13² − 5²) = √144 = 12 cm ⇒ chord length = 2 × 12 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['26 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] The diameter of a circle is 26 cm. A chord of length 24 cm is drawn. Find the distance from the centre to the chord (End-of-Chapter Ex Q3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Radius = 13 cm, half-chord = 12 cm ⇒ distance = √(13² − 12²) = √25 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['10 cm', false],
                    ['12 cm', false],
                    ['2 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In a circle with centre O, the central angle AOB is 60° and radius is 12 cm. What is the length of chord AB (Ex Set 5.6 Q1)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Since OA = OB = 12 cm and ∠AOB = 60°, △OAB is equilateral ⇒ AB = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['24 cm', false],
                    ['12√2 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 5.26, ABCD is a cyclic quadrilateral with ∠D = 100° and ∠B = x. Find x (Ex Set 5.6 Q3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Opposite angles of a cyclic quadrilateral sum to 180° ⇒ x = 180° − 100° = 80°.',
                'options' => [
                    ['80°', true],
                    ['100°', false],
                    ['50°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S1] A chord of length 16 cm is at a distance of 6 cm from the centre of a circle. Find the radius (End-of-Chapter Ex Q9).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = 8 cm, d = 6 cm ⇒ r = √(8² + 6²) = √100 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['14 cm', false],
                    ['12 cm', false],
                    ['8 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A circle has radius 15 cm. A chord is at a distance of 9 cm from the centre. Find the length of the chord (End-of-Chapter Ex Q4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Half-chord = √(15² − 9²) = √(225 − 81) = √144 = 12 cm ⇒ chord length = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['21 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] ABCD is a cyclic quadrilateral. If ∠A = 75° and ∠B = 110°, find ∠C and ∠D (End-of-Chapter Ex Q7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠C = 180° − 75° = 105° and ∠D = 180° − 110° = 70°.',
                'options' => [
                    ['∠C = 105°, ∠D = 70°', true],
                    ['∠C = 70°, ∠D = 105°', false],
                    ['∠C = 115°, ∠D = 80°', false],
                    ['∠C = 75°, ∠D = 110°', false],
                ],
            ],
            [
                'name' => '[Board S1] Two parallel chords of lengths 6 cm and 8 cm are on opposite sides of the centre of a circle of radius 5 cm. Find the distance between their midpoints (Ex Set 5.3 Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Distances from centre: √(5² − 3²) = 4 cm and √(5² − 4²) = 3 cm. Opposite sides ⇒ 4 + 3 = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['1 cm', false],
                    ['5 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the length of a chord of a circle with radius 7 cm and perpendicular distance 6 cm from the centre (Ex Set 5.5 Q1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Chord length = 2√(7² − 6²) = 2√(49 − 36) = 2√13 cm.',
                'options' => [
                    ['2√13 cm', true],
                    ['√13 cm', false],
                    ['2√85 cm', false],
                    ['13 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Quadrilateral PQRS is cyclic. If ∠P = (2x + 10)° and ∠R = (3x − 20)°, find x, ∠P, and ∠R (End-of-Chapter Ex Q8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x + 10) + (3x − 20) = 180 ⇒ 5x = 190 ⇒ x = 38. So ∠P = 86° and ∠R = 94°.',
                'options' => [
                    ['x = 38, ∠P = 86°, ∠R = 94°', true],
                    ['x = 34, ∠P = 78°, ∠R = 102°', false],
                    ['x = 40, ∠P = 90°, ∠R = 90°', false],
                    ['x = 38, ∠P = 94°, ∠R = 86°', false],
                ],
            ],
            [
                'name' => '[Board S1] In a circle, two chords AB and DE satisfy AB > DE. Which chord is closer to the centre (Theorem 8)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By Theorem 8, since CF² + AF² = CG² + GD² and AF > GD, we get CF < CG. So AB is closer.',
                'options' => [
                    ['AB is closer to the centre than DE', true],
                    ['DE is closer to the centre than AB', false],
                    ['Both are equidistant from the centre', false],
                    ['Cannot be determined without the radius', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Two parallel chords of lengths 10 cm and 24 cm are on the same side of the centre of a circle. The distance between the chords is 7 cm. Find the radius of the circle (End-of-Chapter Ex Q18).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let distance of 24 cm chord = x. Then distance of 10 cm chord = x + 7. So x² + 12² = (x + 7)² + 5² ⇒ 144 = 14x + 49 + 25 ⇒ 14x = 70 ⇒ x = 5. Radius = √(5² + 12²) = 13 cm.',
                'options' => [
                    ['13 cm', true],
                    ['12 cm', false],
                    ['15 cm', false],
                    ['17 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] A cyclic quadrilateral has sides 5, 5, 12, 12 units (End-of-Chapter Ex Q10). What is its area?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A kite with sides 5, 5, 12, 12 inscribed in a circle has opposite angles 90° (two congruent 5–12–13 right triangles). Area = 2 × (1/2 × 5 × 12) = 60 sq. units.',
                'options' => [
                    ['60 sq. units', true],
                    ['65 sq. units', false],
                    ['30 sq. units', false],
                    ['120 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S1] Show that a rectangle is the only parallelogram that can be inscribed in a circle (End-of-Chapter Ex Q14). What is the measure of each angle?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In a parallelogram, opposite angles are equal (∠A = ∠C). In a cyclic quadrilateral, ∠A + ∠C = 180°. Therefore 2∠A = 180° ⇒ ∠A = ∠C = 90°, and similarly ∠B = ∠D = 90°. So it is a rectangle.',
                'options' => [
                    ['90° each, because opposite angles are both equal and supplementary', true],
                    ['60° and 120°', false],
                    ['45° and 135°', false],
                    ['80° and 100°', false],
                ],
            ],
            [
                'name' => '[Board S1] A regular hexagon is inscribed in a circle of radius r (End-of-Chapter Ex Q19). Find the side length and the distance of each side from the centre.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Each central angle is 360°/6 = 60°, forming 6 equilateral triangles of side r. Distance (altitude) = √(r² − (r/2)²) = (r√3)/2.',
                'options' => [
                    ['Side = r, distance = (r√3)/2', true],
                    ['Side = r/2, distance = (r√3)/2', false],
                    ['Side = r, distance = r/2', false],
                    ['Side = r√3, distance = r', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Finding the Centre of a Circular Paper, Think and Reflect p. 93): Jamuna wants to locate the centre of a circular piece of paper. What simple folding instruction works?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Fold the circle in half twice along two different diameters (or fold two different chords and take their perpendicular bisectors). The intersection of the two creases is the centre.',
                'options' => [
                    ['Fold it in half along two different diameters; the creases intersect at the centre', true],
                    ['Fold it along any two parallel lines', false],
                    ['Fold it once along a single chord', false],
                    ['Measure the circumference and divide by 2', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Angle in a Semicircle, Fig. 5.30 & Ex Q24): In a semicircle with diameter BC and centre O, A lies on the semicircle. Since OA = OB = OC = r, ∠OBA = ∠OAB = a and ∠OCA = ∠OAC = b. Using angle sum in △ABC, find ∠BAC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a + (a + b) + b = 180° ⇒ 2(a + b) = 180° ⇒ a + b = 90°, so ∠BAC = 90°.',
                'options' => [
                    ['∠BAC = a + b = 90°', true],
                    ['∠BAC = 2(a + b) = 180°', false],
                    ['∠BAC = 60°', false],
                    ['∠BAC = 120°', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Cyclic Quadrilateral Exterior Angle, Ex Q21): ABCD is a cyclic quadrilateral and side CD is extended to E. Explain why ∠CDE = ∠ABC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '∠CDE + ∠ADC = 180° (linear pair) and ∠ABC + ∠ADC = 180° (opposite angles of cyclic quadrilateral). Subtracting gives ∠CDE = ∠ABC.',
                'options' => [
                    ['Both ∠CDE and ∠ABC are supplementary to ∠ADC', true],
                    ['They are vertically opposite angles', false],
                    ['They are corresponding angles of parallel lines', false],
                    ['Both equal 90° always', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'I’m Up and Down, and Round and Round, Board Set-1', $questionsData);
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
