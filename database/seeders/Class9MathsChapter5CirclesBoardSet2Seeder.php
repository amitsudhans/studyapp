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

class Class9MathsChapter5CirclesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 5: I’m Up and Down, and Round and Round.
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
                'name' => '[Board S2] What term refers to the set of all points satisfying a given geometric condition (Section 5.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.1: Locus.',
                'options' => [
                    ['Locus', true],
                    ['Chord', false],
                    ['Arc', false],
                    ['Corollary', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the rotational symmetry of a circle about its centre (Section 5.2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.2: Complete rotational symmetry — rotate it by any angle and it looks the same.',
                'options' => [
                    ['Through any angle (complete symmetry)', true],
                    ['Only 90° multiples', false],
                    ['Only 180° multiples', false],
                    ['Only 60° multiples', false],
                ],
            ],
            [
                'name' => '[Board S2] How many lines of reflection symmetry does a square have (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 lines of reflection symmetry (2 through opposite sides, 2 diagonals).',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['8', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S2] How many lines of reflection symmetry does a regular hexagon have (Think and Reflect p. 94)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A regular n-gon has n lines of reflection symmetry; for n = 6, it is 6.',
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['12', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the least possible radius of a circle passing through two points A and B (Ex Set 5.1 Q4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When AB is the diameter, radius = AB / 2 is the smallest possible radius.',
                'options' => [
                    ['AB / 2', true],
                    ['AB', false],
                    ['2AB', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S2] As you move away from segment AB along its perpendicular bisector, the radius of the circle through A and B:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Think and Reflect p. 95: The radius increases (and the circle appears less curved).',
                'options' => [
                    ['Increases', true],
                    ['Decreases', false],
                    ['Remains constant', false],
                    ['Becomes zero', false],
                ],
            ],
            [
                'name' => '[Board S2] For △ABC with AB = 5 cm, ∠A = 70°, and ∠B = 60° (Ex Set 5.1 Q1), where does the circumcentre lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠C = 180° − 130° = 50°. All angles are acute ⇒ circumcentre lies inside △ABC.',
                'options' => [
                    ['Inside the triangle', true],
                    ['Outside the triangle', false],
                    ['On side AB', false],
                    ['On side BC', false],
                ],
            ],
            [
                'name' => '[Board S2] For △ABC with AB = 5 cm, ∠A = 100°, and AC = 4 cm (Ex Set 5.1 Q2), where does the circumcentre lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since ∠A = 100° > 90°, it is obtuse-angled ⇒ circumcentre lies outside △ABC.',
                'options' => [
                    ['Outside the triangle', true],
                    ['Inside the triangle', false],
                    ['At vertex A', false],
                    ['At the midpoint of BC', false],
                ],
            ],
            [
                'name' => '[Board S2] Which congruence criterion proves Theorem 3 (chords subtending equal angles at the centre are equal)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.4: AC = DC = r, BC = EC = r, and ∠ACB = ∠DCE ⇒ SAS congruence.',
                'options' => [
                    ['SAS congruence', true],
                    ['SSS congruence', false],
                    ['ASA congruence', false],
                    ['RHS congruence', false],
                ],
            ],
            [
                'name' => '[Board S2] What type of triangle is formed by any non-diameter chord and the centre of a circle (Ex Set 5.2 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two sides are radii of the same circle, so they are equal ⇒ isosceles triangle.',
                'options' => [
                    ['Isosceles triangle', true],
                    ['Scalene triangle', false],
                    ['Right triangle always', false],
                    ['Equilateral triangle always', false],
                ],
            ],
            [
                'name' => '[Board S2] Theorem 4 states that the line joining the centre to the midpoint of a chord is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 4: Perpendicular to the chord.',
                'options' => [
                    ['Perpendicular to the chord', true],
                    ['Parallel to the chord', false],
                    ['Equal to the chord', false],
                    ['Half the radius', false],
                ],
            ],
            [
                'name' => '[Board S2] Chords of a circle having the same length are (Theorem 6):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 6: Equidistant from the centre of the circle.',
                'options' => [
                    ['Equidistant from the centre', true],
                    ['Parallel to each other', false],
                    ['Perpendicular to each other', false],
                    ['Always diameters', false],
                ],
            ],
            [
                'name' => '[Board S2] Chords that are equidistant from the centre of a circle (Theorem 7):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 7: Have equal length.',
                'options' => [
                    ['Have equal length', true],
                    ['Form a diameter', false],
                    ['Are perpendicular to each other', false],
                    ['Pass through the centre', false],
                ],
            ],
            [
                'name' => '[Board S2] If a chord subtends an angle less than 180° at the centre, the arc is called a (Fig. 5.19):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 107: Minor arc.',
                'options' => [
                    ['Minor arc', true],
                    ['Major arc', false],
                    ['Semicircle', false],
                    ['Diameter', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle, what is a "corollary" (p. 110)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 110: A fact that follows immediately from an already proved result.',
                'options' => [
                    ['A fact following immediately from an already proved result', true],
                    ['An unproved guess', false],
                    ['A type of chord', false],
                    ['A polygon with 4 sides', false],
                ],
            ],
            [
                'name' => '[Board S2] If AB is a diameter and C lies on the circumference, what is ∠ACB (End-of-Chapter Ex Q6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Angle in a semicircle is 90°.',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['120°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S2] If two opposite angles of a quadrilateral add up to 180°, then the quadrilateral is (Theorem 12):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 12: Cyclic (its vertices are concyclic).',
                'options' => [
                    ['Cyclic', true],
                    ['Always a square', false],
                    ['Always a rhombus', false],
                    ['Non-convex', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the shape formed by the midpoints of all chords of a fixed length in a circle (End-of-Chapter Ex Q16)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 6, equal chords are equidistant from the centre, so their midpoints form a concentric circle.',
                'options' => [
                    ['A concentric circle', true],
                    ['A straight line', false],
                    ['A square', false],
                    ['Two parallel lines', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Equal chords of a circle are equidistant from the centre. Reason (R): Congruent right triangles formed by radii, half-chords, and perpendiculars have equal altitudes from the centre.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains Theorem 6 (RHS proof, p. 104).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): A quadrilateral with ∠A = 80°, ∠B = 110°, ∠C = 100°, and ∠D = 70° cannot be inscribed in a circle. Reason (R): In a cyclic quadrilateral, opposite angles sum to 180°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (∠A + ∠C = 80° + 100° = 180° and ∠B + ∠D = 110° + 70° = 180°, so it CAN be drawn!). R is true (p. 113).',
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
                'name' => '[Board S2] If the perpendicular distance of a chord from the centre is d and radius is r, state the chord length formula (Ex Set 5.5 Q2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half-chord = √(r² − d²) ⇒ chord length = 2√(r² − d²).',
                'options' => [
                    ['2√(r² − d²)', true],
                    ['√(r² − d²)', false],
                    ['2√(r² + d²)', false],
                    ['r² − d²', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle of radius 10 cm, find the length of a chord at distance 6 cm from the centre.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2√(10² − 6²) = 2√64 = 2 × 8 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] An arc subtends 110° at the centre of a circle. Find the angle it subtends at a point on the circle outside the arc.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By Theorem 9, (1/2) × 110° = 55°.',
                'options' => [
                    ['55°', true],
                    ['110°', false],
                    ['220°', false],
                    ['70°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.23, ∠ACB = 108° is the angle subtended by arc AXB at the centre C. Find ∠AEB + ∠AFB.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each equals (1/2) × 108° = 54°. Sum = 54° + 54° = 108°.',
                'options' => [
                    ['108°', true],
                    ['54°', false],
                    ['216°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S2] Can a line cut a given circle in three distinct points (Think, Draw and Infer p. 98)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'No. If a line met a circle in 3 points, those 3 collinear points would lie on a circle, contradicting that no circle passes through 3 collinear points.',
                'options' => [
                    ['No, because no circle passes through three collinear points', true],
                    ['Yes, if the line is a diameter', false],
                    ['Yes, if the circle is large enough', false],
                    ['Yes, for tangent lines', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] In a circle, if the distance of chord AB from the centre is twice the distance of chord CD from the centre, can we conclude CD = 2AB (Ex Set 5.5 Q3)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'No! Because length = 2√(r² − d²) is non-linear in d. For example, r = 5, d₁ = 4 ⇒ AB = 6, d₂ = 2 ⇒ CD = 2√21 ≈ 9.17 ≠ 12.',
                'options' => [
                    ['No, because chord length 2√(r² − d²) is not linear in d', true],
                    ['Yes, chord length is inversely proportional to distance', false],
                    ['Yes, always when CD is not a diameter', false],
                    ['Only when d = r', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle of radius 13 cm, find the distance between two parallel chords of lengths 10 cm and 24 cm lying on opposite sides of the centre.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = √(13² − 5²) = 12 cm, d₂ = √(13² − 12²) = 5 cm. Opposite sides ⇒ 12 + 5 = 17 cm.',
                'options' => [
                    ['17 cm', true],
                    ['7 cm', false],
                    ['13 cm', false],
                    ['19 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Show that the altitude from A to BC of an inscribed isosceles triangle ABC (AB = AC) passes through the centre of the circle (Ex Set 5.3 Q2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The altitude from A to BC in an isosceles triangle is also the perpendicular bisector of BC, and the perpendicular bisector of any chord passes through the centre.',
                'options' => [
                    ['The altitude is the perpendicular bisector of chord BC, so it passes through the centre', true],
                    ['Because ∠A is always 90°', false],
                    ['Because AB and AC are diameters', false],
                    ['Because BC passes through the centre', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle with centre O, chords AB and AC are congruent (AB = AC). Why does O lie on the angle bisector of ∠BAC (End-of-Chapter Ex Q17)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In △OAB and △OAC: OA = OA (common), OB = OC = r, AB = AC (given). By SSS, △OAB ≅ △OAC ⇒ ∠OAB = ∠OAC.',
                'options' => [
                    ['By SSS congruence, △OAB ≅ △OAC, so ∠OAB = ∠OAC', true],
                    ['By RHS congruence, AB is a diameter', false],
                    ['Because O is always collinear with B and C', false],
                    ['Because ∠BAC = 90°', false],
                ],
            ],
            [
                'name' => '[Board S2] A quadrilateral MNOP is inscribed in a circle with centre O. If MN is a diameter, what are ∠MON and ∠MPN (cf. Ex Q20)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since MN is a diameter, ∠MPN = 90° (angle in a semicircle) and ∠MON = 180° (straight angle).',
                'options' => [
                    ['∠MON = 180° and ∠MPN = 90°', true],
                    ['∠MON = 90° and ∠MPN = 180°', false],
                    ['Both equal 90°', false],
                    ['∠MON = 120° and ∠MPN = 60°', false],
                ],
            ],
            [
                'name' => '[Board S2] If a rectangle is inscribed in a circle, why must the intersection of its diagonals lie at the centre (End-of-Chapter Ex Q15)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each angle of the rectangle is 90°, so by the converse of angle in a semicircle, both diagonals are diameters. Their intersection is the centre.',
                'options' => [
                    ['Both diagonals subtend 90° at the circle, so both are diameters meeting at the centre', true],
                    ['Because all chords meet at the centre', false],
                    ['Because the sides are equal', false],
                    ['Because its area is maximum', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] In Fig. 5.31 (End-of-Chapter Ex Q26), cyclic quadrilateral ABCD has centre O inside it, with radii OA, OB, OC, OD dividing the angles into p, p, q, q, u, u, v, v. Using angle sum of quadrilateral ABCD, prove ∠A + ∠C = 180°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum of angles of quadrilateral = 2p + 2q + 2u + 2v = 360° ⇒ (p + v) + (q + u) = 180°. Since ∠A = p + v and ∠C = q + u, ∠A + ∠C = 180°.',
                'options' => [
                    ['2(p + q + u + v) = 360° ⇒ (p + v) + (q + u) = 180°', true],
                    ['p + q + u + v = 360°', false],
                    ['p = q = u = v = 90°', false],
                    ['2(p + v) = 180° always', false],
                ],
            ],
            [
                'name' => '[Board S2] In Theorem 10 (p. 111–112), segment AB subtends equal angles at C and D on the same side of AB. Suppose D lies outside the circle through A, B, C, and AD cuts the circle at E. What contradiction proves D must lie on the circle?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '∠AEB is an exterior angle of △BED, so ∠AEB > ∠ADB. Since ∠AEB = ∠ACB (same segment) and ∠ACB = ∠ADB (given), we get ∠ACB > ∠ACB, impossible!',
                'options' => [
                    ['∠AEB > ∠ADB while ∠AEB = ∠ACB = ∠ADB, giving ∠ACB > ∠ACB', true],
                    ['∠ADB > ∠AEB, contradicting radii equality', false],
                    ['A, B, C become collinear', false],
                    ['OA ≠ OB', false],
                ],
            ],
            [
                'name' => '[Board S2] Using Theorem 11’s proof (p. 112–113), if arc BCD subtends reflex angle 220° at centre O, what are ∠BAD and ∠BCD?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '∠BAD = (1/2) × 220° = 110°. The non-reflex ∠BOD = 360° − 220° = 140°, so ∠BCD = (1/2) × 140° = 70°.',
                'options' => [
                    ['∠BAD = 110° and ∠BCD = 70°', true],
                    ['∠BAD = 70° and ∠BCD = 110°', false],
                    ['∠BAD = 220° and ∠BCD = 140°', false],
                    ['∠BAD = 90° and ∠BCD = 90°', false],
                ],
            ],
            [
                'name' => '[Board S2] Two equal chords of a circle intersect inside the circle (End-of-Chapter Ex Q12). Prove that the corresponding segments of the two chords are equal. Which theorem is used to show the perpendiculars from the centre are equal?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By Theorem 6, equal chords are equidistant from the centre (OM = ON). By RHS congruence, △OMP ≅ △ONP ⇒ PM = PN. Adding/subtracting equal half-chords proves corresponding segments are equal.',
                'options' => [
                    ['Theorem 6 (equal chords are equidistant from the centre) and RHS congruence', true],
                    ['Theorem 1 (unique circle through 3 points)', false],
                    ['Theorem 11 (cyclic quadrilateral)', false],
                    ['Theorem 9 (angle at centre)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Shortest Chord Through an Interior Point, Ex Q23): A is any point inside a circle with centre O. Which chord through A is the shortest?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Any other chord through A has perpendicular distance d < OA. Since length = 2√(r² − d²), the chord perpendicular to OA has the maximum distance d = OA and is therefore the shortest.',
                'options' => [
                    ['The chord perpendicular to OA (maximum distance from O)', true],
                    ['The diameter through OA', false],
                    ['Any chord parallel to OA', false],
                    ['Every chord through A has equal length', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Longest Chord Justification, Ex Q22): Using the formula chord length = 2√(r² − d²), why is no chord longer than the diameter?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Since d² ≥ 0, √(r² − d²) ≤ r, so 2√(r² − d²) ≤ 2r (the diameter), with equality only when d = 0.',
                'options' => [
                    ['Since d² ≥ 0, 2√(r² − d²) ≤ 2r, with equality only when d = 0', true],
                    ['Because d can be greater than r', false],
                    ['Because chords cannot be drawn through the centre', false],
                    ['Because radius is always greater than diameter', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Circumcentre Position Without Drawing, Ex Q11): In a cyclic quadrilateral ABCD, diagonal AC is drawn. How can you tell if the circumcentre lies inside or outside using the angle ∠B?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'If ∠B = 90°, AC is a diameter (centre lies on AC). If both pairs of opposite angles sit on triangles with circumcentres on the same side of AC (i.e., acute vs obtuse), we can determine whether O lies inside or outside.',
                'options' => [
                    ['By checking whether the angles subtended by a diagonal are acute, right, or obtuse', true],
                    ['By adding all four side lengths', false],
                    ['By measuring only one side length', false],
                    ['It is always outside for every cyclic quadrilateral', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'I’m Up and Down, and Round and Round, Board Set-2', $questionsData);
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
