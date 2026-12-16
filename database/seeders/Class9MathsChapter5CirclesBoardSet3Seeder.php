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

class Class9MathsChapter5CirclesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 5: I’m Up and Down, and Round and Round.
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
                'name' => '[Board S3] How many lines of reflection symmetry does a regular pentagon have (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A regular pentagon has 5 lines of reflection symmetry.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the locus of all points equidistant from two given points A and B (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The perpendicular bisector of segment AB.',
                'options' => [
                    ['The perpendicular bisector of AB', true],
                    ['A circle with centre A', false],
                    ['The midpoint of AB only', false],
                    ['The line segment AB', false],
                ],
            ],
            [
                'name' => '[Board S3] Given two distinct points A and B, how many squares can be drawn with A and B as adjacent corners (Think and Reflect p. 95)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two squares (one on each side of AB), plus a third if AB is taken as a diagonal (so 3 total with A, B as corners).',
                'options' => [
                    ['2 (one on each side of AB)', true],
                    ['1', false],
                    ['4', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S3] As you move farther from AB along its perpendicular bisector, the circle through A and B appears:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Larger radius means less curved.',
                'options' => [
                    ['Less curved', true],
                    ['More curved', false],
                    ['Equally curved', false],
                    ['Triangular', false],
                ],
            ],
            [
                'name' => '[Board S3] How many circles pass through three collinear points A, B, and C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: Zero (no circle passes through three collinear points).',
                'options' => [
                    ['0 (none)', true],
                    ['1', false],
                    ['2', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S3] The circle passing through all three vertices of △ABC is called its:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.3: Circumcircle.',
                'options' => [
                    ['Circumcircle', true],
                    ['Semicircle', false],
                    ['Concentric circle', false],
                    ['Chord', false],
                ],
            ],
            [
                'name' => '[Board S3] The radius of a circle is 13 cm. If a chord is 24 cm long, its half-chord length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 5, the perpendicular from the centre bisects the chord: 24 / 2 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['13 cm', false],
                    ['5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a circle, chord AB = 8 cm and chord CD = 10 cm. Which chord is farther from the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 8, the shorter chord (AB = 8 cm) is farther from the centre.',
                'options' => [
                    ['AB (8 cm)', true],
                    ['CD (10 cm)', false],
                    ['Both are equidistant', false],
                    ['Cannot be decided', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.10, two chords subtend angles a = 54° and b = 54° at the centre C. What can be said about chords AB and DE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 3, chords subtending equal angles at the centre are equal (AB = DE).',
                'options' => [
                    ['AB = DE', true],
                    ['AB > DE', false],
                    ['AB < DE', false],
                    ['AB is perpendicular to DE', false],
                ],
            ],
            [
                'name' => '[Board S3] If an arc subtends an angle of 200° at the centre, it is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 107: Since 200° > 180°, it is a major arc.',
                'options' => [
                    ['Major arc', true],
                    ['Minor arc', false],
                    ['Semicircle', false],
                    ['Chord', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the complete angle around the centre O of a circle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.8: 360°.',
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['90°', false],
                    ['270°', false],
                ],
            ],
            [
                'name' => '[Board S3] If an arc subtends 84° at the centre of a circle, what angle does it subtend at any point on the remaining part of the circle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 9: 84° / 2 = 42°.',
                'options' => [
                    ['42°', true],
                    ['84°', false],
                    ['168°', false],
                    ['96°', false],
                ],
            ],
            [
                'name' => '[Board S3] If an angle in the same segment of a circle is 65°, what is the angle subtended by the same arc at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 9: 2 × 65° = 130°.',
                'options' => [
                    ['130°', true],
                    ['65°', false],
                    ['32.5°', false],
                    ['115°', false],
                ],
            ],
            [
                'name' => '[Board S3] In a cyclic quadrilateral ABCD, if ∠A = 62°, what is ∠C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 11: 180° − 62° = 118°.',
                'options' => [
                    ['118°', true],
                    ['62°', false],
                    ['28°', false],
                    ['128°', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following quadrilaterals is ALWAYS cyclic?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'End-of-Chapter Ex Q14: Opposite angles of a rectangle are 90° + 90° = 180°, so a rectangle is always cyclic.',
                'options' => [
                    ['Rectangle', true],
                    ['Parallelogram (non-rectangular)', false],
                    ['Rhombus (non-square)', false],
                    ['Trapezium (general)', false],
                ],
            ],
            [
                'name' => '[Board S3] A diameter of a circle subtends what angle at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Corollary p. 110: A straight angle, 180°.',
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S3] In a circle, two points X and Y lie on the same side of chord AB (Ex Set 5.6 Q2i). How do ∠AXB and ∠AYB compare?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Angles in the same segment of a circle are always equal: ∠AXB = ∠AYB.',
                'options' => [
                    ['∠AXB = ∠AYB always', true],
                    ['∠AXB > ∠AYB', false],
                    ['∠AXB + ∠AYB = 180°', false],
                    ['∠AXB + ∠AYB = 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Is there a smallest positive chord length in a circle of radius 5 units (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No! You can always pick two points closer and closer together on the circle to get an arbitrarily small positive chord.',
                'options' => [
                    ['No, chords can be arbitrarily small', true],
                    ['Yes, 1 unit', false],
                    ['Yes, 5 units', false],
                    ['Yes, 0.1 units', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The perpendicular bisector of any chord of a circle passes through the centre of the circle. Reason (R): The centre is equidistant from the two endpoints of the chord.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains why the centre lies on the perpendicular bisector (End-of-Chapter Ex Q5).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): If a chord is pushed farther away from the centre of a circle, its length increases. Reason (R): For a fixed radius r, chord length is 2√(r² − d²).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (as distance d increases, √(r² − d²) decreases, so chord length decreases). R is true (Section 5.6.1).',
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
                'name' => '[Board S3] A circle has radius 17 cm and a chord is at distance 8 cm from the centre. Find the chord length.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = √(17² − 8²) = √(289 − 64) = √225 = 15 cm ⇒ chord length = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['15 cm', false],
                    ['25 cm', false],
                    ['34 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A chord of length 48 cm is at distance 7 cm from the centre of a circle. Find the radius.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = 24 cm, d = 7 cm ⇒ r = √(24² + 7²) = √(576 + 49) = √625 = 25 cm.',
                'options' => [
                    ['25 cm', true],
                    ['24 cm', false],
                    ['31 cm', false],
                    ['17 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a cyclic quadrilateral, one angle is 3 times its opposite angle. Find the two angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x + 3x = 180° ⇒ 4x = 180° ⇒ x = 45°, 3x = 135°.',
                'options' => [
                    ['45° and 135°', true],
                    ['30° and 90°', false],
                    ['60° and 120°', false],
                    ['50° and 130°', false],
                ],
            ],
            [
                'name' => '[Board S3] A circle has radius 6 cm. A chord of length 6√3 cm is drawn. Find its distance from the centre.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = 3√3. d = √(6² − (3√3)²) = √(36 − 27) = √9 = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['3√3 cm', false],
                    ['4 cm', false],
                    ['2 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If a circle passes through vertices of a right triangle with legs 6 cm and 8 cm, what is its circumradius?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Hypotenuse = √(6² + 8²) = 10 cm. Circumcentre is midpoint of hypotenuse ⇒ circumradius = 10 / 2 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['10 cm', false],
                    ['7 cm', false],
                    ['4 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] In Theorem 9 Case 1 (Fig. 5.21), D is outside arc AFB and DC extended meets arc AFB at E. Given ∠BDC = 22° and ∠CDA = 33°, find ∠BCA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠BDA = 22° + 33° = 55° ⇒ ∠BCA = 2∠BDA = 110°.',
                'options' => [
                    ['110°', true],
                    ['55°', false],
                    ['44°', false],
                    ['66°', false],
                ],
            ],
            [
                'name' => '[Board S3] In Theorem 9 Case 2 (Fig. 5.22), ∠ADC = 50° and ∠BDC = 20°. Find ∠ACB.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠ADB = ∠ADC − ∠BDC = 50° − 20° = 30° ⇒ ∠ACB = 2∠ADB = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['140°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S3] In a circle of radius 10 cm, two parallel chords of lengths 12 cm and 16 cm lie on the same side of the centre. Find the distance between them.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = √(10² − 6²) = 8 cm, d₂ = √(10² − 8²) = 6 cm. Same side ⇒ 8 − 6 = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['14 cm', false],
                    ['4 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a cyclic quadrilateral ABCD, ∠A = (4x + 5)° and ∠C = (5x − 5)°. Find x, ∠A, and ∠C.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9x = 180 ⇒ x = 20. ∠A = 85° and ∠C = 95°.',
                'options' => [
                    ['x = 20, ∠A = 85°, ∠C = 95°', true],
                    ['x = 20, ∠A = 95°, ∠C = 85°', false],
                    ['x = 18, ∠A = 77°, ∠C = 85°', false],
                    ['x = 22, ∠A = 93°, ∠C = 105°', false],
                ],
            ],
            [
                'name' => '[Board S3] Two chords AB and FG of a circle satisfy AB = FG. Using the Baudhāyana–Pythagoras Theorem (Ex Set 5.4 Q1), why are their distances CE and CH from centre C equal?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AE = AB/2 = FG/2 = FH and CA = CF = r. So CE² = r² − AE² = r² − FH² = CH² ⇒ CE = CH.',
                'options' => [
                    ['CE² = r² − (AB/2)² = r² − (FG/2)² = CH², so CE = CH', true],
                    ['Because AB and FG are parallel', false],
                    ['Because AE + FH = r', false],
                    ['Because △CAB is equilateral', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the radius of a circle in which a chord of length 6 cm stands at a distance of 3 cm from the centre (End-of-Chapter Ex Q13).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Half-chord = 3 cm, d = 3 cm ⇒ r = √(3² + 3²) = √18 = 3√2 cm.',
                'options' => [
                    ['3√2 cm', true],
                    ['6 cm', false],
                    ['3 cm', false],
                    ['6√2 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] In Theorem 12 (Fig. 5.29), ABCD is a quadrilateral with ∠BAD + ∠BCD = 180°. Suppose the circle through A, D, B does not pass through C and C lies outside, with CD meeting the circle at E. What contradiction proves ABCD is cyclic?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Since ABED is cyclic, ∠BAD + ∠BED = 180°. Comparing with ∠BAD + ∠BCD = 180° gives ∠BCD = ∠BED. Impossible because ∠BED is the exterior angle of △BEC and must be strictly greater than ∠BCD.',
                'options' => [
                    ['∠BCD = ∠BED, contradicting that exterior angle ∠BED > ∠BCD of △BEC', true],
                    ['∠BAD = ∠BED, contradicting Theorem 1', false],
                    ['AB = CD, contradicting Theorem 6', false],
                    ['C must be collinear with A and B', false],
                ],
            ],
            [
                'name' => '[Board S3] An equilateral triangle of side 6√3 cm is inscribed in a circle. Find the distance of each side from the centre and the radius of the circle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Half-side = 3√3 cm. Each side subtends 120° at the centre, so in the 30°–60°–90° right triangle: d = (3√3)/√3 = 3 cm and r = 2d = 6 cm.',
                'options' => [
                    ['Distance = 3 cm, Radius = 6 cm', true],
                    ['Distance = 6 cm, Radius = 3 cm', false],
                    ['Distance = 3√3 cm, Radius = 6 cm', false],
                    ['Distance = 3 cm, Radius = 3√3 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two parallel chords of lengths 16 cm and 12 cm are drawn in a circle of radius 10 cm. Find the TWO possible distances between the chords.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Distances from centre are 6 cm and 8 cm. On the same side: 8 − 6 = 2 cm. On opposite sides: 8 + 6 = 14 cm.',
                'options' => [
                    ['2 cm (same side) or 14 cm (opposite sides)', true],
                    ['4 cm or 12 cm', false],
                    ['6 cm or 8 cm', false],
                    ['2 cm only', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove that two isosceles triangles formed by two equal chords and the centre of a circle are congruent (Ex Set 5.2 Q2). Which congruence rule applies?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The two equal legs in each triangle are radii (all equal to r), and the bases are equal (given). Therefore, by SSS congruence, the two triangles are congruent.',
                'options' => [
                    ['SSS congruence (two radii each and equal bases)', true],
                    ['ASA congruence', false],
                    ['RHS congruence', false],
                    ['AAS congruence', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Rotating Thread on a Wheel, Section 5.4 & Fig. 5.8): A tight thread of fixed length 10 cm connects two points on a wheel of radius 10 cm. What central angle does the thread subtend at any rotated position?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The chord (10 cm) and two radii (10 cm each) form an equilateral triangle ⇒ central angle = 60° at every rotated position (Theorem 2).',
                'options' => [
                    ['60° at every position', true],
                    ['90° at every position', false],
                    ['45° at every position', false],
                    ['120° at every position', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Paper-Folding Chord Activity, Fig. 5.13): A circular sheet is folded once to form a chord crease, then folded again so the endpoints of the chord coincide. What is the angle between the two creases?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The second fold forms the perpendicular bisector of the chord (Theorem 4 & 5), so the angle between the creases is 90°.',
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['60°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Circular Park Seating): Three friends stand at non-collinear points A, B, and C on a circular park boundary. How many circles pass through all three positions, and where is the centre?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By Theorem 1, exactly one unique circle passes through A, B, and C, and its centre is the intersection of the perpendicular bisectors of AB, BC, and AC.',
                'options' => [
                    ['Exactly one circle; centre is the intersection of the perpendicular bisectors of AB, BC, and AC', true],
                    ['Infinitely many circles', false],
                    ['No circle passes through them', false],
                    ['Two circles passing through A, B, and C', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'I’m Up and Down, and Round and Round, Board Set-3', $questionsData);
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
