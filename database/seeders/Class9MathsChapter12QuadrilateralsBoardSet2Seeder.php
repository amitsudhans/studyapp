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

class Class9MathsChapter12QuadrilateralsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 12: Quadrilaterals.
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
                'name' => '[Board S2] How many valid ways can the same quadrilateral ABCD be named (p.54)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'ABCD, BCDA, CDAB, DABC, DCBA, ADCB, BADC, CBAD — 8 valid names.',
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['24', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S2] In a non-convex quadrilateral like DART (Fig. 12.4), the internal angle at the “dent” vertex D satisfies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A non-convex quadrilateral has one internal angle greater than 180°.',
                'options' => [
                    ['∠D > 180°', true],
                    ['∠D < 90°', false],
                    ['∠D = 180°', false],
                    ['∠D = 90°', false],
                ],
            ],
            [
                'name' => '[Board S2] How can you visually test convexity using the diagonals of a quadrilateral (Fig. 12.5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The diagonals of a convex quadrilateral intersect, while those of a non-convex quadrilateral do not intersect.',
                'options' => [
                    ['Diagonals intersect for convex, do not intersect for non-convex', true],
                    ['Diagonals are always equal for convex', false],
                    ['Diagonals are always perpendicular for convex', false],
                    ['Diagonals never exist for non-convex', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is an example of a real-life mechanism where non-convex and self-intersecting 4-gons occur (p.55)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4-bar linkages (interlinked rotating bars) can attain convex, non-convex, and self-intersecting configurations.',
                'options' => [
                    ['4-bar linkages', true],
                    ['Honeycomb cells', false],
                    ['Square floor tiles', false],
                    ['Circular gears only', false],
                ],
            ],
            [
                'name' => '[Board S2] Which congruence test proves Theorem 4 (“If diagonals of a quadrilateral bisect each other, then it is a parallelogram”) (p.59)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'EA = EC, EB = ED, and vertically opposite angles ∠AED = ∠CEB give ΔAED ≅ ΔCEB by SAS.',
                'options' => [
                    ['SAS', true],
                    ['SSS', false],
                    ['RHS', false],
                    ['AAS', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following conditions is NOT sufficient to guarantee a quadrilateral ABCD is a parallelogram?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'One pair of equal sides and one pair of parallel sides (different pairs) could form an isosceles trapezium!',
                'options' => [
                    ['One pair of opposite sides parallel and the other pair equal', true],
                    ['Both pairs of opposite sides equal (Theorem 2)', false],
                    ['Both pairs of opposite angles equal (Theorem 3)', false],
                    ['Diagonals bisect each other (Theorem 4)', false],
                ],
            ],
            [
                'name' => '[Board S2] In a parallelogram ABCD, if ∠A = 70°, what is ∠B?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adjacent angles of a parallelogram are supplementary: ∠B = 180° − 70° = 110°.',
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['140°', false],
                    ['20°', false],
                ],
            ],
            [
                'name' => '[Board S2] In ΔABC, P and Q are midpoints of AB and AC. If PQ = 5.5 cm, what is BC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'BC = 2 × PQ = 2 × 5.5 = 11 cm.',
                'options' => [
                    ['11 cm', true],
                    ['2.75 cm', false],
                    ['5.5 cm', false],
                    ['16.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If P is the midpoint of AB in ΔABC and a line through P parallel to BC meets AC at Q, then by Theorem 7:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Q is the midpoint of AC (and PQ = BC/2).',
                'options' => [
                    ['Q is the midpoint of AC', true],
                    ['Q is the centroid of ΔABC', false],
                    ['PQ = BC', false],
                    ['AQ = 2QC', false],
                ],
            ],
            [
                'name' => '[Board S2] In the proof of the Centroid Theorem (p.65–66), points X and Y are chosen as the midpoints of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Y is the midpoint of CM and X is the midpoint of BM.',
                'options' => [
                    ['BM and CM', true],
                    ['AB and AC', false],
                    ['PQ and BC', false],
                    ['AM and BC', false],
                ],
            ],
            [
                'name' => '[Board S2] If centroid M divides median BQ into BM = 8 cm, what is MQ?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'BM : MQ = 2 : 1 ⇒ MQ = 8/2 = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['16 cm', false],
                    ['8 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If the diagonals of a quadrilateral ABCD are equal (AC = BD), what special shape is its Varignon parallelogram PQRS (Ex Set 12.3 Q4ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All four sides of PQRS equal half of AC or BD, so PQ = QR = RS = SP ⇒ PQRS is a rhombus (diagonals PR ⊥ QS).',
                'options' => [
                    ['A rhombus (PR ⊥ QS)', true],
                    ['A rectangle', false],
                    ['A square always', false],
                    ['A trapezium', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the sum of the interior angles of a hexagon (n = 6) (Ex Q21)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6 − 2) × 180° = 720°.',
                'options' => [
                    ['720°', true],
                    ['540°', false],
                    ['900°', false],
                    ['1080°', false],
                ],
            ],
            [
                'name' => '[Board S2] How many diagonals does a pentagon (n = 5) have (Ex Q20)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5(5 − 3)/2 = 5 diagonals.',
                'options' => [
                    ['5', true],
                    ['2', false],
                    ['9', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S2] Who discovered in 2014 how to cut a triangle along its medians into 6 pieces and reassemble them into 3 congruent triangles (Ex Q6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Amateur mathematician Lee Sallows discovered this in 2014 (p.76).',
                'options' => [
                    ['Lee Sallows', true],
                    ['Dan Shechtman', false],
                    ['Pierre Varignon', false],
                    ['James Watt', false],
                ],
            ],
            [
                'name' => '[Board S2] In ΔABC, P lies on AB and PQ ∥ BC meets AC at Q. If AP = 1, AQ = √5, and PB = 2, what is QC (Ex Q11i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By equal-intercept parallel lines: QC = 2 × AQ = 2√5.',
                'options' => [
                    ['2√5', true],
                    ['√5', false],
                    ['√5 / 2', false],
                    ['3√5', false],
                ],
            ],
            [
                'name' => '[Board S2] For 4 points in a plane (no 3 collinear) forming a convex hull, how many different quadrilaterals (including self-intersecting) can be formed (Ex Q10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total = 3: 1 convex quadrilateral and 2 self-intersecting quadrilaterals.',
                'options' => [
                    ['3 (1 convex + 2 self-intersecting)', true],
                    ['1 (convex only)', false],
                    ['6 (all convex)', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the general formula for the number of diagonals in an n-gon (Ex Q20ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each of the n vertices connects to n − 3 non-adjacent vertices, counted twice: n(n − 3)/2.',
                'options' => [
                    ['n(n − 3) / 2', true],
                    ['n(n − 1) / 2', false],
                    ['(n − 2) × 180°', false],
                    ['n − 3', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): If a quadrilateral ABCD has AB ∥ DC and AB = DC, it is a parallelogram. Reason (R): Its diagonals bisect each other as shown by ΔEAB ≅ ΔECD (ASA).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Theorem 5 proof, p.59).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The sum of the four interior angles of a self-intersecting quadrilateral is always 360°. Reason (R): In a self-intersecting quadrilateral, the sum of angles is strictly less than 360°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Ex Q3 shows ∠A + ∠B + ∠C + ∠D < 360° for self-intersecting 4-gons). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Can a quadrilateral ABCD have a pair of parallel opposite sides (AB ∥ DC) and still be non-convex (Ex Set 12.1 Q3)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'No. Because AB ∥ DC, the interior angles on the same side sum to 180° (∠A + ∠D = 180° and ∠B + ∠C = 180°), so every angle is strictly less than 180°.',
                'options' => [
                    ['No; co-interior angles sum to 180°, so each angle is < 180°.', true],
                    ['Yes; every trapezium is non-convex.', false],
                    ['Yes; whenever AB = DC.', false],
                    ['No, only if it is a square.', false],
                ],
            ],
            [
                'name' => '[Board S2] In ΔABC, P lies on AB and PQ ∥ BC meets AC at Q. If AP = 1, AQ = √5, and PB = 1/3, find QC (Ex Q11ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By dividing AP into 3 equal parts (each 1/3) and drawing parallels to BC, QC = √5 / 3.',
                'options' => [
                    ['√5 / 3', true],
                    ['3√5', false],
                    ['2√5 / 3', false],
                    ['√5 / 2', false],
                ],
            ],
            [
                'name' => '[Board S2] How many diagonals does a 7-gon (heptagon) have (Ex Q20i)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7(7 − 3)/2 = 7×4/2 = 14 diagonals.',
                'options' => [
                    ['14', true],
                    ['9', false],
                    ['20', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S2] If the diagonals of a quadrilateral bisect each other at right angles, must it be a rhombus (Ex Set 12.2 Q3ii)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Yes. Bisecting diagonals make it a parallelogram (Theorem 4), and right-angled diagonals make all 4 right triangles congruent by SAS, so all 4 sides are equal (rhombus).',
                'options' => [
                    ['Yes, it must be a rhombus.', true],
                    ['No, it could be a kite only.', false],
                    ['No, it could be a trapezium.', false],
                    ['Yes, it must be a square.', false],
                ],
            ],
            [
                'name' => '[Board S2] In ΔABC, median AR has AR = 18 cm. Find AN and NR where N is the centroid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AN : NR = 2 : 1 ⇒ AN = 12 cm, NR = 6 cm.',
                'options' => [
                    ['AN = 12 cm, NR = 6 cm', true],
                    ['AN = 6 cm, NR = 12 cm', false],
                    ['AN = 9 cm, NR = 9 cm', false],
                    ['AN = 15 cm, NR = 3 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] In Ex Set 12.3 Q3 (Fig. 12.24), ABCD is a trapezium with AB ∥ DC and AB ≠ CD. G and H are midpoints of diagonals AC and BD. What is GH parallel to and what is its length?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By the midline of a trapezium, GH ∥ AB ∥ DC and GH = |AB − CD| / 2. (AB ≠ CD ensures G and H do not coincide.)',
                'options' => [
                    ['GH ∥ AB ∥ DC and GH = |AB − CD| / 2', true],
                    ['GH ∥ AB and GH = (AB + CD) / 2', false],
                    ['GH ⊥ AB', false],
                    ['GH = AB', false],
                ],
            ],
            [
                'name' => '[Board S2] In ΔABC, P lies on AB and PQ ∥ BC meets AC at Q. If AP = 1, AQ = √5, and PB = 2/3, find QC (Ex Q11iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AP / PB = 1 / (2/3) = 3/2 ⇒ QC = (2/3) × √5 = 2√5 / 3.',
                'options' => [
                    ['2√5 / 3', true],
                    ['√5 / 3', false],
                    ['3√5 / 2', false],
                    ['2√5', false],
                ],
            ],
            [
                'name' => '[Board S2] In a parallelogram ABCD, diagonals AC and BD meet at O. A line through O meets AB at P and CD at Q (Ex Q8, Fig. 12.37). Prove O is the midpoint of PQ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In ΔOAP and ΔOCQ: OA = OC (diagonals bisect), ∠AOP = ∠COQ (vertical), ∠OAP = ∠OCQ (alternate, AB ∥ DC). By ASA, ΔOAP ≅ ΔOCQ ⇒ OP = OQ.',
                'options' => [
                    ['ΔOAP ≅ ΔOCQ by ASA ⇒ OP = OQ.', true],
                    ['ΔOAP ≅ ΔOBP by SSS.', false],
                    ['Only true when ABCD is a rectangle.', false],
                    ['OP = 2OQ always.', false],
                ],
            ],
            [
                'name' => '[Board S2] If the Varignon parallelogram PQRS of ABCD is a square, what must be true about the diagonals AC and BD of ABCD (Ex Set 12.3 Q5iii)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since sides of PQRS are parallel to and half of AC and BD: equal sides of PQRS imply AC = BD; right angles in PQRS imply AC ⊥ BD. The converse is also true.',
                'options' => [
                    ['AC = BD and AC ⊥ BD (and the converse is true).', true],
                    ['Only AC = BD.', false],
                    ['Only AC ⊥ BD.', false],
                    ['ABCD must be a square.', false],
                ],
            ],
            [
                'name' => '[Board S2] In right-triangle paper cutout ABC (right angle at B, Ex Q5, Fig. 12.35), folding A onto B creates a crease line. Show it finds the midpoint of AC as well as AB.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The crease is perpendicular to AB at its midpoint P. Since ∠B = 90°, the crease is parallel to BC. By Theorem 7 (Converse of Midpoint Theorem), it meets AC at its midpoint Q.',
                'options' => [
                    ['Crease is ⊥ AB at midpoint P, hence ∥ BC; by Theorem 7 it bisects AC.', true],
                    ['Crease passes through vertex C.', false],
                    ['Crease equals BC in length.', false],
                    ['It only works if AB = BC.', false],
                ],
            ],
            [
                'name' => '[Board S2] Can a quadrilateral ABCD have an angle sum strictly less than 360° if it is self-intersecting (Ex Q3) or non-planar (Ex Q17)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Yes to both! In a self-intersecting 4-gon (bowtie) or a non-planar (hinged/skew) 4-gon, ∠A + ∠B + ∠C + ∠D < 360° (it can even be made as small as 2°).',
                'options' => [
                    ['Yes to both; both can even have angle sum 2°.', true],
                    ['No; every 4-gon has angle sum 360°.', false],
                    ['Only non-convex 4-gons have sum < 360°.', false],
                    ['Only self-intersecting 4-gons have sum < 360°.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] In parallelogram ABCD, M and N are midpoints of AB and CD (Ex Q12i, Fig. 12.40). Show that DM and BN trisect diagonal AC.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Since AB ∥ DC and AB = DC, taking halves gives MB ∥ DN and MB = DN ⇒ MBND is a parallelogram (Theorem 5), so DM ∥ BN. Applying Theorem 7 in ΔABQ and ΔCDP gives AP = PQ = QC.',
                'options' => [
                    ['Show MBND is a parallelogram (Theorem 5), then apply Theorem 7 to get AP = PQ = QC.', true],
                    ['Apply the Centroid Theorem to ΔABC.', false],
                    ['Show AC is perpendicular to DM and BN.', false],
                    ['Only holds when ABCD is a square.', false],
                ],
            ],
            [
                'name' => '[Board S2] Prove Theorem 8 (Centroid Theorem, p.65–66): the three medians of ΔABC are concurrent and divide each other in the ratio 2 : 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let medians CP and BQ meet at M; let X, Y be midpoints of BM, CM. By Midpoint Theorem in ΔABC and ΔMBC, PQ ∥ BC ∥ XY and PQ = XY = BC/2 ⇒ ΔMPQ ≅ ΔMYX (ASA) ⇒ MQ = MX = XB and MP = MY = YC ⇒ 2:1 ratio. Repeating for AR and BQ shows they meet at the exact same point dividing BQ in 2:1.',
                'options' => [
                    ['Bisect BM, CM at X, Y; prove PQ ∥ XY and PQ = XY; ΔMPQ ≅ ΔMYX (ASA) gives 2:1; uniqueness gives concurrency.', true],
                    ['Use Theorem 9 (Varignon’s theorem) directly.', false],
                    ['Assume the three medians meet at a point first and measure them.', false],
                    ['Applies only to equilateral triangles.', false],
                ],
            ],
            [
                'name' => '[Board S2] Derive the formula for the sum of interior angles of a planar non-self-intersecting n-gon (Ex Q21).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Triangulating an n-gon from one vertex (or induction) divides it into (n − 2) triangles, each with angle sum 180°. Total sum = (n − 2) × 180°.',
                'options' => [
                    ['(n − 2) × 180° (divides into n − 2 triangles)', true],
                    ['n × 180°', false],
                    ['(n − 3) × 180°', false],
                    ['(n − 2) × 360°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex Q22 (Multiple converses to the Midpoint Theorem), the four conditions are (P MID), (Q MID), (PRLL), (HALF). Which combination defines Theorem 7?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Theorem 7 assumes (P MID) and (PRLL), and concludes (Q MID) (along with (HALF)).',
                'options' => [
                    ['If (P MID) and (PRLL), then (Q MID) (and (HALF)).', true],
                    ['If (PRLL) and (HALF), then (P MID) and (Q MID).', false],
                    ['If (P MID) and (Q MID), then (PRLL) and (HALF).', false],
                    ['If (P MID) and (HALF), then (PRLL).', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Tiling with Parallelograms, Fig. 12.1A–B): A grid of horizontal and vertical wooden sticks is pinned at every intersection so sticks can rotate freely. When pushed sideways, what shape do the rectangles become and why does the tiling still work?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Each set of parallel sticks stays parallel, transforming every rectangle into a congruent parallelogram with no gaps or overlaps.',
                'options' => [
                    ['Congruent parallelograms; opposite sides stay parallel with no gaps or overlaps.', true],
                    ['Non-convex darts leaving gaps.', false],
                    ['Trapezia with unequal sides.', false],
                    ['Triangles.', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Lee Sallows’s Triangle Dissection, Ex Q6): Cutting ΔABC along its three medians gives 6 small triangles that reassemble into 3 congruent triangles. What are the side lengths of each of the 9 congruent triangles after repeating the process once more?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'After repeating once more, each of the 9 congruent triangles has sides AB/3, BC/3, and AC/3 (1/9 of the original area).',
                'options' => [
                    ['AB/3, BC/3, and AC/3', true],
                    ['AB/2, BC/2, and AC/2', false],
                    ['AB/9, BC/9, and AC/9', false],
                    ['AB/6, BC/6, and AC/6', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Method 2 Tiling via Varignon Grid, p.72–73): A designer places a checkerboard grid of Varignon parallelograms of an irregular 4-gon SOME. After placing congruent copies of SOME inside every shaded parallelogram, what automatically appears in the unshaded gaps?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The unshaded gaps are automatically congruent copies of SOME (rotated by 180°), completing the plane tiling.',
                'options' => [
                    ['Congruent copies of SOME fill the gaps automatically.', true],
                    ['Regular pentagons.', false],
                    ['Equilateral triangles.', false],
                    ['Empty gaps that cannot be filled.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadrilaterals, Board Set-2', $questionsData);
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
