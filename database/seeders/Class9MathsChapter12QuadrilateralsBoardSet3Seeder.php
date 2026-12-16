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

class Class9MathsChapter12QuadrilateralsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 12: Quadrilaterals.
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
                'name' => '[Board S3] In a parallelogram ABCD, if ∠A = 115°, what is ∠C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite angles of a parallelogram are equal: ∠C = ∠A = 115°.',
                'options' => [
                    ['115°', true],
                    ['65°', false],
                    ['180°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S3] In a parallelogram ABCD, if AB = 9 cm and BC = 6 cm, what is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite sides are equal: 2(9 + 6) = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['15 cm', false],
                    ['54 cm', false],
                    ['24 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A quadrilateral has vertices A, B, C, D in a plane. What is ruled out by requiring “no three vertices are collinear”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It rules out degenerate triangles like NOPE and overlapping figures like SILY (p.53).',
                'options' => [
                    ['Degenerate figures like NOPE and SILY', true],
                    ['Non-planar figures like BENT', false],
                    ['Self-intersecting figures like CUTS', false],
                    ['Non-convex figures like DART', false],
                ],
            ],
            [
                'name' => '[Board S3] In the Venn diagram on page 55, “Usual Quadrilaterals” consist of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both convex 4-gons and planar non-self-intersecting non-convex 4-gons.',
                'options' => [
                    ['Convex and planar non-self-intersecting non-convex 4-gons', true],
                    ['Only squares and rectangles', false],
                    ['Skew (non-planar) 4-gons', false],
                    ['Self-intersecting 4-gons only', false],
                ],
            ],
            [
                'name' => '[Board S3] If diagonals AC and BD of a parallelogram bisect at E, and AE = 7 cm, what is AC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AC = 2 × AE = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['3.5 cm', false],
                    ['7 cm', false],
                    ['21 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of the interior angles of a heptagon (n = 7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(7 − 2) × 180° = 900°.',
                'options' => [
                    ['900°', true],
                    ['720°', false],
                    ['1080°', false],
                    ['540°', false],
                ],
            ],
            [
                'name' => '[Board S3] A triangle has sides 10 cm, 12 cm, and 16 cm. What is the perimeter of the triangle formed by joining the midpoints of its three sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each side is half of the corresponding side of ΔABC, so perimeter = (10 + 12 + 16)/2 = 38/2 = 19 cm.',
                'options' => [
                    ['19 cm', true],
                    ['38 cm', false],
                    ['9.5 cm', false],
                    ['28 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If the perimeter of a quadrilateral’s diagonals is AC + BD = 26 cm, what is the perimeter of its Varignon parallelogram PQRS?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'PQ = SR = AC/2 and QR = PS = BD/2. Perimeter = AC + BD = 26 cm!',
                'options' => [
                    ['26 cm', true],
                    ['13 cm', false],
                    ['52 cm', false],
                    ['19.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the statement of Theorem 9 (Varignon’s Theorem)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The midpoints of the four sides of a quadrilateral are the vertices of a parallelogram.',
                'options' => [
                    ['Midpoints of the four sides of a 4-gon form a parallelogram.', true],
                    ['Midpoints of the three sides of a triangle form a square.', false],
                    ['Diagonals of every 4-gon bisect each other.', false],
                    ['Opposite angles of every 4-gon are equal.', false],
                ],
            ],
            [
                'name' => '[Board S3] In a parallelogram, the diagonals are equal. What shape must it be (Ex Set 12.2 Q1iii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A parallelogram with equal diagonals is a rectangle.',
                'options' => [
                    ['Rectangle', true],
                    ['Rhombus', false],
                    ['Kite', false],
                    ['Trapezium', false],
                ],
            ],
            [
                'name' => '[Board S3] In a trapezium with parallel sides 8 cm and 12 cm, what is the length of the segment joining the midpoints of the non-parallel sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(8 + 12)/2 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['4 cm', false],
                    ['20 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Which mechanical linkage was discovered by James Watt for his steam engine (p.60–61)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The parallel motion linkage.',
                'options' => [
                    ['Parallel motion linkage', true],
                    ['Bevel gear', false],
                    ['Hydraulic press', false],
                    ['Inclined plane', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the notion of cutting a polygon with straight cuts and reassembling the pieces into another polygon called (p.76–77)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Scissors congruence.',
                'options' => [
                    ['Scissors congruence', true],
                    ['Aperiodic tiling', false],
                    ['Varignon symmetry', false],
                    ['Midpoint equivalence', false],
                ],
            ],
            [
                'name' => '[Board S3] How many diagonals does a 3-gon (triangle) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3(3 − 3)/2 = 0 diagonals.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] How many diagonals does a 4-gon (quadrilateral) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4(4 − 3)/2 = 2 diagonals.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S3] If centroid G lies on median AD with GD = 3 cm, what is AG?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AG = 2 × GD = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['1.5 cm', false],
                    ['3 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a quadrilateral ABCD, if ∠A = 80°, ∠B = 100°, and ∠C = 80°, what is ∠D and what type of quadrilateral is ABCD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠D = 360° − 260° = 100°. Opposite angles are equal, so ABCD is a parallelogram (Theorem 3).',
                'options' => [
                    ['100°; parallelogram', true],
                    ['80°; rectangle', false],
                    ['100°; kite', false],
                    ['120°; trapezium', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the angle sum of a regular decagon (n = 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10 − 2) × 180° = 8 × 180° = 1440°.',
                'options' => [
                    ['1440°', true],
                    ['1260°', false],
                    ['1620°', false],
                    ['1800°', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The three medians of any triangle are always concurrent at the centroid. Reason (R): Both pairs of medians (CP, BQ) and (AR, BQ) divide BQ in the unique ratio 2 : 1 from B.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (p.66).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): A quadrilateral with all four angles equal to 90° is a square. Reason (R): A square has all four sides equal and all four angles equal to 90°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (a non-square rectangle has all angles 90°). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] In a parallelogram ABCD, the ratio of two adjacent angles is 2 : 3. Find all four angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2x + 3x = 180° ⇒ 5x = 180° ⇒ x = 36°. Angles are 72°, 108°, 72°, 108°.',
                'options' => [
                    ['72°, 108°, 72°, 108°', true],
                    ['60°, 120°, 60°, 120°', false],
                    ['80°, 100°, 80°, 100°', false],
                    ['75°, 105°, 75°, 105°', false],
                ],
            ],
            [
                'name' => '[Board S3] A triangle has median length 21 cm. Find the two parts into which the centroid divides it.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '21 × (2/3) = 14 cm and 21 × (1/3) = 7 cm.',
                'options' => [
                    ['14 cm and 7 cm', true],
                    ['10.5 cm and 10.5 cm', false],
                    ['15 cm and 6 cm', false],
                    ['16 cm and 5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a quadrilateral ABCD, if AB = 7 cm, BC = 5 cm, CD = 7 cm, and DA = 5 cm, what type of quadrilateral is ABCD and by which theorem?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Both pairs of opposite sides are equal, so ABCD is a parallelogram by Theorem 2.',
                'options' => [
                    ['Parallelogram (by Theorem 2)', true],
                    ['Rhombus (by Theorem 2)', false],
                    ['Kite (by Theorem 4)', false],
                    ['Square (by Theorem 5)', false],
                ],
            ],
            [
                'name' => '[Board S3] How many diagonals does a 9-gon (nonagon) have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9(9 − 3)/2 = 9×6/2 = 27 diagonals.',
                'options' => [
                    ['27', true],
                    ['20', false],
                    ['35', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S3] In a trapezium, the parallel sides are 11 cm and 19 cm. Find the length of the segment joining the midpoints of the non-parallel sides.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(11 + 19)/2 = 30/2 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['4 cm', false],
                    ['30 cm', false],
                    ['14 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] In a parallelogram ABCD, diagonal AC = 16 cm and BD = 12 cm meet at O. If ABCD is a rhombus, find the side length of the rhombus.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Diagonals of a rhombus bisect at 90°. Half-diagonals are 8 cm and 6 cm. Side = √(8² + 6²) = √100 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['14 cm', false],
                    ['20 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove that the Varignon parallelogram PQRS of a rectangle ABCD is a rhombus.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In a rectangle, diagonals AC and BD are equal. Each side of PQRS equals half of AC or half of BD, so PQ = QR = RS = SP. Thus PQRS is a rhombus.',
                'options' => [
                    ['AC = BD ⇒ all four sides of PQRS equal AC/2 ⇒ rhombus.', true],
                    ['PQRS is always a square for a rectangle.', false],
                    ['AC ⊥ BD in a rectangle.', false],
                    ['PQRS is a trapezium.', false],
                ],
            ],
            [
                'name' => '[Board S3] In ΔABC, P, Q, R are midpoints of AB, AC, BC. If the area of ΔABC is 48 cm², what is the area of ΔPQR?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The 4 smaller triangles are all congruent, so each has area 48 / 4 = 12 cm².',
                'options' => [
                    ['12 cm²', true],
                    ['24 cm²', false],
                    ['16 cm²', false],
                    ['8 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The angles of a convex quadrilateral are x°, (x + 20)°, (x + 40)°, and (x + 60)°. Find the largest angle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4x + 120° = 360° ⇒ 4x = 240° ⇒ x = 60°. Angles: 60°, 80°, 100°, 120°. Largest = 120°.',
                'options' => [
                    ['120°', true],
                    ['100°', false],
                    ['140°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S3] State whether Theorem 9 (Varignon’s Theorem) holds even for non-convex and self-intersecting quadrilaterals (Ex Q13). What is the one special exception?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Yes, the Midpoint Theorem proof uses only diagonals AC and BD, so it holds for non-convex, self-intersecting, and even non-planar 4-gons! Exception: when diagonals AC and BD are parallel (degenerate/coincident line segment).',
                'options' => [
                    ['Yes, even for non-convex/self-intersecting/non-planar; degenerates to a segment when AC ∥ BD.', true],
                    ['No, holds only for convex 4-gons.', false],
                    ['No, fails for non-convex 4-gons.', false],
                    ['Exception occurs whenever AB = CD.', false],
                ],
            ],
            [
                'name' => '[Board S3] In Ex Q15 (alternate proof of Midpoint Theorem, Fig. 12.41), PQ is extended beyond Q to S so that PQ = QS. Which triangle congruence starts the proof?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In ΔAPQ and ΔCSQ: PQ = QS, AQ = QC, ∠AQP = ∠CQS (vertical). By SAS, ΔAPQ ≅ ΔCSQ.',
                'options' => [
                    ['ΔAPQ ≅ ΔCSQ by SAS', true],
                    ['ΔAPQ ≅ ΔCSQ by RHS', false],
                    ['ΔPBQ ≅ ΔCSQ by SSS', false],
                    ['ΔABC ≅ ΔPQS by ASA', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Prove the generalized Midpoint Theorem for trapezium ABCD (AB ∥ DC, E midpoint of AD, EF ∥ AB meeting BC at F): show F is the midpoint of BC and EF = (AB + CD)/2 (Ex Q7i, Fig. 12.36).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Draw diagonal BD meeting EF at G. In ΔABD, EG ∥ AB from midpoint E ⇒ G is midpoint of BD and EG = AB/2 (Theorem 7). In ΔBCD, GF ∥ DC from midpoint G ⇒ F is midpoint of BC and GF = CD/2. Adding: EF = EG + GF = (AB + CD)/2.',
                'options' => [
                    ['Draw diagonal BD meeting EF at G; apply Theorem 7 in ΔABD and ΔBCD ⇒ F midpoint and EF = (AB + CD)/2.', true],
                    ['Apply the Centroid Theorem directly.', false],
                    ['Only true when AD = BC.', false],
                    ['Gives EF = (AB − CD)/2.', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove Theorem 1(a) and Theorem 2 (converse) together, noting how they use the exact same triangle congruence ΔACD ≅ ΔCAB with different tests (p.57–58).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Theorem 1(a) starts with AB ∥ DC, AD ∥ BC and proves ΔACD ≅ ΔCAB by ASA ⇒ opposite sides equal. Theorem 2 starts with AB = DC, AD = BC and proves ΔACD ≅ ΔCAB by SSS ⇒ alternate angles equal ⇒ opposite sides parallel.',
                'options' => [
                    ['Theorem 1(a) uses ASA; Theorem 2 (converse) retraces ΔACD ≅ ΔCAB using SSS.', true],
                    ['Both use SSS congruence.', false],
                    ['Both use RHS congruence.', false],
                    ['Theorem 2 cannot be proved by triangle congruence.', false],
                ],
            ],
            [
                'name' => '[Board S3] Show how to tile the plane using ANY given triangle (End-of-Chapter Ex Q1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Take two congruent copies of the triangle and join them along a shared edge (rotating one by 180° around the midpoint of that edge) to form a parallelogram. Then tile the plane using copies of that parallelogram (as in Fig. 12.1B).',
                'options' => [
                    ['Combine 2 copies (180° rotation) to form a parallelogram, then tile with parallelograms.', true],
                    ['Only equilateral triangles can tile the plane.', false],
                    ['Only right triangles can tile the plane.', false],
                    ['Use 5 copies around a vertex.', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain why the statement “If P, Q, R, S on sides AB, BC, CD, DA of ABCD form a parallelogram, then P, Q, R, S must be midpoints” (Ex Q14) is FALSE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Counterexample: take a square ABCD and pick P, Q, R, S each 1/3 of the way along AB, BC, CD, DA (or any symmetric ratio k ≠ 1/2). By symmetry, PQRS is still a square (hence a parallelogram), even though none are midpoints.',
                'options' => [
                    ['False; in a square, points dividing each side in ratio 1 : 2 (or any k : 1−k) also form a parallelogram.', true],
                    ['True by Varignon’s theorem.', false],
                    ['True only for rectangles.', false],
                    ['True only for non-convex 4-gons.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Reconstructing ΔABC from Midpoints, Ex Set 12.3 Q1ii): Only the midpoint triangle ΔPQR remains on paper. How can you reconstruct the original ΔABC?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Through each vertex P, Q, R of ΔPQR, draw a line parallel to the opposite side (QR, PR, PQ). The three intersections of these parallel lines are the vertices A, B, C of the original triangle.',
                'options' => [
                    ['Draw lines through P, Q, R parallel to QR, PR, PQ respectively; their intersections give A, B, C.', true],
                    ['Draw perpendicular bisectors of PQ, QR, PR.', false],
                    ['Extend each side of ΔPQR by 1 cm.', false],
                    ['It is impossible to reconstruct ΔABC.', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Polygon Diagonals Growth, Ex Q20): A student lists diagonals for small polygons: n=3 → 0, n=4 → 2, n=5 → 5, n=6 → 9, n=7 → 14. How many diagonals are added when increasing from n = 7 to n = 8?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Differences are 2, 3, 4, 5, so next is +6: 14 + 6 = 20 diagonals (checked by 8×5/2 = 20).',
                'options' => [
                    ['6 diagonals added (total 20)', true],
                    ['5 diagonals added (total 19)', false],
                    ['7 diagonals added (total 21)', false],
                    ['8 diagonals added (total 22)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Method 3 Tiling by Sliding Diagonals, Ex Q18): Two congruent copies of irregular 4-gon SOME are placed so diagonals EO and E′O′ are collinear with O = E′. How is the second copy related to the first?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The second copy S′O′M′E′ is a translated (shifted) copy of SOME along the direction of diagonal EO by distance EO.',
                'options' => [
                    ['It is a shifted (translated) copy along diagonal EO.', true],
                    ['It is rotated by 90° around O.', false],
                    ['It is scaled down by a factor of 1/2.', false],
                    ['It is reflected across side SM.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadrilaterals, Board Set-3', $questionsData);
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
