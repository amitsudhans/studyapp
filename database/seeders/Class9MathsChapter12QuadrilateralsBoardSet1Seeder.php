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

class Class9MathsChapter12QuadrilateralsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 12: Quadrilaterals.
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
                'name' => '[Board S1] In Definition 1 of a quadrilateral ABCD (p.53), what condition rules out self-intersecting figures like CUTS?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every point on the 4 segments other than the four vertices A, B, C, D must lie on exactly one of the four segments.',
                'options' => [
                    ['Every point other than A, B, C, D lies on exactly one of the four segments.', true],
                    ['All four sides must have equal lengths.', false],
                    ['All four angles must be 90°.', false],
                    ['The diagonals must be equal.', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 12.2 (p.52), which figure is a non-planar (skew) 4-gon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'BENT is a non-planar quadrilateral whose four vertices do not lie in a single plane.',
                'options' => [
                    ['BENT', true],
                    ['ABCD', false],
                    ['DART', false],
                    ['NOPE', false],
                ],
            ],
            [
                'name' => '[Board S1] A quadrilateral is called convex when:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A quadrilateral is convex when all of its internal angles are less than 180° (equivalently, its diagonals intersect).',
                'options' => [
                    ['All of its internal angles are less than 180°', true],
                    ['Exactly one internal angle is more than 180°', false],
                    ['All four sides are equal', false],
                    ['Opposite sides are parallel', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is NOT a valid alternative name for quadrilateral ABCD (p.54)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Valid names follow the cyclic order of vertices: BCDA, CDAB, DABC, DCBA, ADCB, BADC, CBAD. ACBD jumps across diagonals.',
                'options' => [
                    ['ACBD', true],
                    ['BCDA', false],
                    ['DCBA', false],
                    ['ADCB', false],
                ],
            ],
            [
                'name' => '[Board S1] Which congruence test proves Theorem 2 (“If opposite sides of a quadrilateral are equal, then it is a parallelogram”) (p.58)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'With diagonal AC, ΔACD ≅ ΔCAB by SSS congruence.',
                'options' => [
                    ['SSS', true],
                    ['ASA', false],
                    ['SAS', false],
                    ['RHS', false],
                ],
            ],
            [
                'name' => '[Board S1] Theorem 5 (equal parallel sides test) states that a quadrilateral is a parallelogram if:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 5: A quadrilateral with one pair of equal and parallel opposite sides is a parallelogram.',
                'options' => [
                    ['One pair of opposite sides is equal and parallel', true],
                    ['One pair of adjacent sides is equal', false],
                    ['Two adjacent angles are equal', false],
                    ['Its diagonals are equal', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following statements from Ex Set 12.2 Q1 is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In a parallelogram, if one angle is 90°, all four angles are 90°, so it is a rectangle. Equal diagonals in a parallelogram also imply a rectangle.',
                'options' => [
                    ['A parallelogram with a right angle is a rectangle.', true],
                    ['A quadrilateral with equal diagonals is always a rectangle.', false],
                    ['A parallelogram with unequal adjacent sides is a rhombus.', false],
                    ['Every non-convex 4-gon is a parallelogram.', false],
                ],
            ],
            [
                'name' => '[Board S1] What does the Midpoint Theorem (Theorem 6) state about the segment PQ joining midpoints of sides AB and AC of ΔABC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 6: PQ ∥ BC and PQ = BC / 2.',
                'options' => [
                    ['PQ ∥ BC and PQ = BC / 2', true],
                    ['PQ ∥ BC and PQ = BC', false],
                    ['PQ ⊥ BC and PQ = BC / 2', false],
                    ['PQ ∥ BC and PQ = 2BC', false],
                ],
            ],
            [
                'name' => '[Board S1] In ΔABC, P and Q are midpoints of AB and AC. If BC = 14 cm, what is PQ?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By the Midpoint Theorem, PQ = BC/2 = 14/2 = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['28 cm', false],
                    ['3.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] The point of concurrence of the three medians of a triangle is called the (Theorem 8):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The centroid divides each median in the ratio 2 : 1 (longer part toward the vertex).',
                'options' => [
                    ['Centroid', true],
                    ['Incentre', false],
                    ['Circumcentre', false],
                    ['Orthocentre', false],
                ],
            ],
            [
                'name' => '[Board S1] In ΔABC, the centroid M divides median AR in the ratio AM : MR equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 8: The centroid divides each median in the ratio 2 : 1, with the longer part connecting to the vertex.',
                'options' => [
                    ['2 : 1', true],
                    ['1 : 2', false],
                    ['1 : 1', false],
                    ['3 : 1', false],
                ],
            ],
            [
                'name' => '[Board S1] The quadrilateral formed by joining the midpoints of the four sides of ANY quadrilateral is always a (Theorem 9, Varignon’s theorem):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 9: The midpoints of the four sides of a quadrilateral are the vertices of a parallelogram (the Varignon parallelogram).',
                'options' => [
                    ['Parallelogram', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Kite', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the sum of the interior angles of a regular pentagon (n = 5) (Ex Q21)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5 − 2) × 180° = 3 × 180° = 540°.',
                'options' => [
                    ['540°', true],
                    ['360°', false],
                    ['720°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S1] How many diagonals does a convex hexagon (n = 6) have (Ex Q20)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'n(n − 3)/2 = 6 × 3 / 2 = 9 diagonals.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['5', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] Which parallelogram-based drawing device makes exact scaled copies of a figure (p.61)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pantograph uses parallelogram linkages to produce exact scaled copies of a drawing.',
                'options' => [
                    ['Pantograph', true],
                    ['Protractor', false],
                    ['Compass', false],
                    ['Sextant', false],
                ],
            ],
            [
                'name' => '[Board S1] Who won the 2011 Nobel Prize in Chemistry for discovering quasicrystals related to aperiodic tilings (p.73)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Dan Shechtman won the 2011 Nobel Prize in Chemistry for discovering quasicrystals.',
                'options' => [
                    ['Dan Shechtman', true],
                    ['M.C. Escher', false],
                    ['James Watt', false],
                    ['Lee Sallows', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the name of the single aperiodic tile discovered in 2023 by Smith, Myers, Kaplan, and Goodman-Strauss (p.74)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The 2023 aperiodic monotile is known as the “hat”.',
                'options' => [
                    ['The “hat”', true],
                    ['The “dart”', false],
                    ['The “kite”', false],
                    ['The “carpet”', false],
                ],
            ],
            [
                'name' => '[Board S1] In a trapezium ABCD with parallel sides AD = 3 cm and BC = 5 cm, E and F are midpoints of AB and DC. What is EF (Ex Q7 & Q9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Ex Q7, EF = (AD + BC)/2 = (3 + 5)/2 = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['2 cm', false],
                    ['8 cm', false],
                    ['3.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The plane can be tiled using copies of any fixed quadrilateral. Reason (R): The four interior angles of any quadrilateral sum to 360°, so four copies fit around a vertex with one copy of each angle.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains the key angle condition for tiling (Section 12.4).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): Every quadrilateral whose diagonals are equal in length is a rectangle. Reason (R): A parallelogram with equal diagonals is a rectangle.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (counterexample: an isosceles trapezium has equal diagonals but is not a rectangle; Ex Set 12.2 Q3iii). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] For quadrilateral ABCD (Ex Set 12.1 Q1i–ii), list the sides adjacent to AB, the side opposite to AB, and the angle opposite to ∠A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sides adjacent to AB: AD and BC. Side opposite to AB: CD. Angle opposite to ∠A: ∠C.',
                'options' => [
                    ['Adjacent: AD, BC; Opposite side: CD; Opposite angle: ∠C', true],
                    ['Adjacent: CD; Opposite side: BC; Opposite angle: ∠B', false],
                    ['Adjacent: AD, CD; Opposite side: BC; Opposite angle: ∠D', false],
                    ['Adjacent: AC, BD; Opposite side: CD; Opposite angle: ∠C', false],
                ],
            ],
            [
                'name' => '[Board S1] If median CP of ΔABC has total length 15 cm, find CM and MP where M is the centroid (Theorem 8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Centroid divides median in ratio 2 : 1 (CM : MP = 2 : 1). So CM = (2/3)×15 = 10 cm, MP = (1/3)×15 = 5 cm.',
                'options' => [
                    ['CM = 10 cm and MP = 5 cm', true],
                    ['CM = 5 cm and MP = 10 cm', false],
                    ['CM = 7.5 cm and MP = 7.5 cm', false],
                    ['CM = 12 cm and MP = 3 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In a quadrilateral ABCD, if ∠A = ∠C and ∠B = ∠D, find ∠A + ∠B (Theorem 3, p.58–59).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '360° = ∠A + ∠B + ∠C + ∠D = 2(∠A + ∠B) ⇒ ∠A + ∠B = 180°.',
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['270°', false],
                ],
            ],
            [
                'name' => '[Board S1] A regular polygon has 8 sides (octagon). Find the sum of its interior angles and the number of its diagonals (Ex Q20, Q21).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Angle sum = (8 − 2)×180° = 1080°. Diagonals = 8×5/2 = 20.',
                'options' => [
                    ['Angle sum = 1080°; diagonals = 20', true],
                    ['Angle sum = 900°; diagonals = 14', false],
                    ['Angle sum = 1080°; diagonals = 14', false],
                    ['Angle sum = 720°; diagonals = 20', false],
                ],
            ],
            [
                'name' => '[Board S1] Justify why a regular pentagon cannot tile the plane (Ex Set 12.4 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each interior angle of a regular pentagon is 540°/5 = 108°. Since 108° does not divide 360° evenly (3×108° = 324° < 360° < 432° = 4×108°), copies cannot fit around a vertex without gaps or overlaps.',
                'options' => [
                    ['Each interior angle is 108°, which does not divide 360° evenly.', true],
                    ['Each interior angle is 120°, which is too large.', false],
                    ['A regular pentagon has too many diagonals.', false],
                    ['Its interior angles sum to 360°.', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A quadrilateral has three sides of lengths 2, 5, and 11. Which of the following is the valid range for the fourth side x (Ex Q19ii)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The largest side must be strictly less than the sum of the other three: 11 < 2 + 5 + x ⇒ x > 4, and x < 2 + 5 + 11 = 18. So 4 < x < 18.',
                'options' => [
                    ['4 < x < 18 (so 10 works, 1 and 100 do not)', true],
                    ['0 < x < 18', false],
                    ['4 < x < 11', false],
                    ['11 < x < 18', false],
                ],
            ],
            [
                'name' => '[Board S1] In trapezium ABCD with parallel sides AD = 3 cm and BC = 5 cm, E and F are midpoints of AB and DC (Ex Q9, Fig. 12.38). Find the ratio Area(AEFD) : Area(EBCF).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'EF = (3 + 5)/2 = 4 cm. Both smaller trapezia share the same height h (since E, F are midpoints). Area(AEFD) = (3+4)h/2 = 3.5h; Area(EBCF) = (4+5)h/2 = 4.5h. Ratio = 3.5 : 4.5 = 7 : 9.',
                'options' => [
                    ['7 : 9', true],
                    ['3 : 5', false],
                    ['1 : 1', false],
                    ['3 : 4', false],
                ],
            ],
            [
                'name' => '[Board S1] In parallelogram ABCD, two points P and Q lie on diagonal BD such that DP = BQ (Ex Q4, Fig. 12.34). Why is APCQ a parallelogram?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let O be the intersection of diagonals AC and BD. Since ABCD is a parallelogram, OA = OC and OB = OD. Subtracting DP = BQ gives OP = OQ. Thus diagonals AC and PQ bisect each other, so APCQ is a parallelogram by Theorem 4.',
                'options' => [
                    ['Its diagonals AC and PQ bisect each other at O (Theorem 4).', true],
                    ['All four sides of APCQ are equal.', false],
                    ['Angles at P and Q are 90°.', false],
                    ['APCQ is always a rectangle.', false],
                ],
            ],
            [
                'name' => '[Board S1] In ΔABC, P, Q, R are midpoints of AB, AC, BC respectively (Ex Set 12.3 Q1i, Fig. 12.22). Which four triangles formed by joining P, Q, R are all congruent to each other?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By the Midpoint Theorem, each side of ΔPQR is parallel to and half of a side of ΔABC. Thus ΔPQR ≅ ΔQPA ≅ ΔRBP ≅ ΔCRQ (all by SSS).',
                'options' => [
                    ['ΔPQR, ΔQPA, ΔRBP, and ΔCRQ (all four congruent)', true],
                    ['Only ΔPQR and ΔQPA are congruent', false],
                    ['Only ΔRBP and ΔCRQ are congruent', false],
                    ['None are congruent unless ΔABC is equilateral', false],
                ],
            ],
            [
                'name' => '[Board S1] In ΔABC, M and N are midpoints of AB and AC, and D is any point on BC (Ex Set 12.3 Q2, Fig. 12.23). Prove MN bisects AD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By the Midpoint Theorem, MN ∥ BC. Let MN intersect AD at E. In ΔABD, ME passes through midpoint M of AB and is parallel to BD. By Theorem 7 (Converse of Midpoint Theorem), E is the midpoint of AD.',
                'options' => [
                    ['Apply Midpoint Theorem (MN ∥ BC), then Converse (Theorem 7) in ΔABD.', true],
                    ['Apply Theorem 5 to quadrilateral MBND.', false],
                    ['Apply the Centroid Theorem directly.', false],
                    ['MN bisects AD only when D is the midpoint of BC.', false],
                ],
            ],
            [
                'name' => '[Board S1] In parallelogram ABCD, diagonal AC bisects ∠A (Ex Set 12.2 Q2). Show that ABCD is a rhombus.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since AB ∥ DC, ∠BAC = ∠DCA (alternate). Since AD ∥ BC, ∠DAC = ∠BCA (alternate). Given ∠BAC = ∠DAC, we get ∠DCA = ∠BCA (so AC bisects ∠C) and in ΔABC, ∠BAC = ∠BCA ⇒ AB = BC. Thus ABCD is a rhombus.',
                'options' => [
                    ['Alternate angles make ∠BAC = ∠BCA ⇒ AB = BC, so all sides are equal (rhombus).', true],
                    ['Diagonals become equal, so ABCD is a rectangle.', false],
                    ['AC must be perpendicular to AB.', false],
                    ['Only ∠A is bisected, not ∠C.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] In ΔABC, P and Q are midpoints of AB and AC. Outline the proof of the Midpoint Theorem (Theorem 6, p.62–63) using the auxiliary line l through C parallel to BA.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Extend PQ to meet line l at R. In ΔAPQ and ΔCRQ: AQ = CQ, ∠AQP = ∠CQR (vertical), ∠APQ = ∠CRQ (alternate, AP ∥ RC). So ΔAPQ ≅ ΔCRQ by AAS ⇒ PQ = QR and CR = AP = BP. By Theorem 5, BCRP is a parallelogram ⇒ PQ ∥ BC and PQ = PR/2 = BC/2.',
                'options' => [
                    ['Prove ΔAPQ ≅ ΔCRQ by AAS ⇒ BCRP is a parallelogram by Theorem 5 ⇒ PQ ∥ BC, PQ = BC/2.', true],
                    ['Prove ΔAPQ ≅ ΔBCP by SSS.', false],
                    ['Use Theorem 8 (Centroid Theorem) to prove Theorem 6.', false],
                    ['Extend AB to meet BC directly.', false],
                ],
            ],
            [
                'name' => '[Board S1] State and summarize the proof of Theorem 9 (Varignon’s Theorem, p.67): joining the midpoints P, Q, R, S of sides AB, BC, CD, DA of any quadrilateral ABCD produces a parallelogram.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Draw diagonals AC and BD. In ΔABC and ΔADC, Midpoint Theorem gives PQ ∥ AC and SR ∥ AC ⇒ PQ ∥ SR. In ΔBCD and ΔBAD, Midpoint Theorem gives QR ∥ BD and PS ∥ BD ⇒ QR ∥ PS. Since both pairs of opposite sides are parallel, PQRS is a parallelogram.',
                'options' => [
                    ['Midpoint Theorem on ΔABC, ΔADC gives PQ ∥ SR; on ΔBCD, ΔBAD gives QR ∥ PS.', true],
                    ['By SSS congruence of the four corner triangles.', false],
                    ['Only holds when ABCD is a convex rectangle.', false],
                    ['By Theorem 8 applied to AC and BD.', false],
                ],
            ],
            [
                'name' => '[Board S1] In a parallelogram ABCD with AB ≠ BC, the four angle bisectors intersect at P, Q, R, S (Ex Set 12.2 Q4, Fig. 12.11). What special quadrilateral is PQRS, and why was AB ≠ BC assumed?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Adjacent angles sum to 180°, so their halves sum to 90°. Therefore each angle of PQRS is 90°, making PQRS a rectangle. If AB = BC (a rhombus), the diagonals would already be angle bisectors and PQRS would degenerate to a single point!',
                'options' => [
                    ['PQRS is a rectangle; if AB = BC (rhombus), the bisectors meet at a single point.', true],
                    ['PQRS is a rhombus; AB ≠ BC avoids making it a trapezium.', false],
                    ['PQRS is always a square.', false],
                    ['PQRS is a non-convex dart.', false],
                ],
            ],
            [
                'name' => '[Board S1] Outline the proof of Theorem 7 (Converse of the Midpoint Theorem) using uniqueness of a parallel line (Fig. 12.16, p.64).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let line through midpoint P of AB parallel to BC meet AC at Q. Let M be the midpoint of AC. By the Midpoint Theorem, PM ∥ BC. Since there is a unique line through P parallel to BC, line PM coincides with line PQ, so their intersections with AC coincide: M = Q.',
                'options' => [
                    ['Let M be midpoint of AC; by Theorem 6, PM ∥ BC; by uniqueness of parallel line through P, M = Q.', true],
                    ['Assume Q is the midpoint first and apply SSS.', false],
                    ['Use the angle sum property of a pentagon.', false],
                    ['Extend BC until it meets AB.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Tiling with Any 4-gon, Method 1, p.71): Starting with an irregular quadrilateral SOME, a student places a second copy by rotating SOME by 180° around the midpoint of edge OM. How do the two copies fit together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'A 180° rotation about the midpoint of OM maps O to M and M to O, aligning the rotated copy perfectly along the shared edge OM with no gap or overlap.',
                'options' => [
                    ['They align perfectly along edge OM (O matches M′ and M matches O′).', true],
                    ['They leave a triangular gap along OM.', false],
                    ['They overlap by half their area.', false],
                    ['It works only if SOME is a square.', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Equally Spaced Ruled Paper, Ex Q2, Fig. 12.33): A line segment is drawn diagonally across equally spaced horizontal ruled lines, spanning 4 spaces. How can you mark its exact midpoint without a ruler?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Because the ruled lines are parallel and equally spaced, by Theorem 7 (Converse of Midpoint Theorem / intercept property), the horizontal line halfway down (at 2 spaces) cuts the segment at its exact midpoint.',
                'options' => [
                    ['Mark where the segment crosses the middle ruled line (2 spaces from each end).', true],
                    ['Mark where the segment crosses the 1st ruled line.', false],
                    ['Fold the entire notebook diagonally.', false],
                    ['It cannot be found without a ruler.', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Shaded Square Puzzle, Ex Q24, Fig. 12.43): Each vertex of a square is joined to the midpoint of an opposite/adjacent side symmetrically to enclose a smaller pink square in the centre. What fraction of the big square is shaded?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By symmetry and cutting/rearranging the outer 4 right triangles and 4 trapezia (or using Pythagoras with legs 1 and 1/2), the big square decomposes into 5 congruent small squares; the centre square is exactly 1/5 of the big square.',
                'options' => [
                    ['1/5', true],
                    ['1/4', false],
                    ['1/3', false],
                    ['1/2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadrilaterals, Board Set-1', $questionsData);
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
