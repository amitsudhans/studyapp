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

class Class9MathsChapter12QuadrilateralsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 12: Quadrilaterals.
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
                'name' => '[Board S4] In quadrilateral PQRS, which angles are opposite to each other?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite angles do not share a side: ∠P and ∠R; ∠Q and ∠S.',
                'options' => [
                    ['∠P and ∠R', true],
                    ['∠P and ∠Q', false],
                    ['∠Q and ∠R', false],
                    ['∠R and ∠S', false],
                ],
            ],
            [
                'name' => '[Board S4] Which figure in Fig. 12.2 (p.52) is a self-intersecting planar 4-gon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CUTS is a self-intersecting (bowtie) planar 4-gon.',
                'options' => [
                    ['CUTS', true],
                    ['DART', false],
                    ['BENT', false],
                    ['OPENS', false],
                ],
            ],
            [
                'name' => '[Board S4] In a parallelogram ABCD, if AB = 3x + 2 and CD = 2x + 7, what is x?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite sides are equal: 3x + 2 = 2x + 7 ⇒ x = 5.',
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['7', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S4] If the four angles of a quadrilateral are in the ratio 1 : 2 : 3 : 4, what is the smallest angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10x = 360° ⇒ x = 36°.',
                'options' => [
                    ['36°', true],
                    ['72°', false],
                    ['108°', false],
                    ['144°', false],
                ],
            ],
            [
                'name' => '[Board S4] In ΔABC, D and E are midpoints of AB and AC. If ∠ADE = 52°, what is ∠ABC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Midpoint Theorem, DE ∥ BC, so corresponding angles ∠ABC = ∠ADE = 52°.',
                'options' => [
                    ['52°', true],
                    ['128°', false],
                    ['26°', false],
                    ['104°', false],
                ],
            ],
            [
                'name' => '[Board S4] If the diagonals of a parallelogram bisect at right angles, the parallelogram is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It must be a rhombus (or square if diagonals are also equal).',
                'options' => [
                    ['Rhombus', true],
                    ['Rectangle only', false],
                    ['Trapezium', false],
                    ['Non-convex dart', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the centroid’s longer part on a median of length 24 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2/3) × 24 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Which artist’s famous tessellation/mosaic artwork is mentioned on page 69?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'M.C. Escher.',
                'options' => [
                    ['M.C. Escher', true],
                    ['Pablo Picasso', false],
                    ['Leonardo da Vinci', false],
                    ['Euclid', false],
                ],
            ],
            [
                'name' => '[Board S4] How many interior angles of a convex quadrilateral can be obtuse (> 90°)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At most 3 (if all 4 were > 90°, the sum would exceed 360°).',
                'options' => [
                    ['At most 3', true],
                    ['At most 2', false],
                    ['All 4', false],
                    ['At most 1', false],
                ],
            ],
            [
                'name' => '[Board S4] In a rhombus, if one angle is 60°, what is its adjacent angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adjacent angles of a parallelogram/rhombus are supplementary: 180° − 60° = 120°.',
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['30°', false],
                ],
            ],
            [
                'name' => '[Board S4] The diagonals of a rectangle ABCD intersect at O. If OA = 2x + 3 and OB = 3x − 1, find x.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diagonals of a rectangle are equal and bisect each other, so OA = OB ⇒ 2x + 3 = 3x − 1 ⇒ x = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['5', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the shape of the Varignon parallelogram of a rhombus ABCD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In a rhombus, AC ⊥ BD. Since sides of PQRS are parallel to AC and BD, all angles of PQRS are 90°, making it a rectangle.',
                'options' => [
                    ['Rectangle', true],
                    ['Rhombus', false],
                    ['Kite', false],
                    ['Trapezium', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the measure of each interior angle of a regular hexagon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '720° / 6 = 120° (which divides 360° evenly, so regular hexagons tile the plane — e.g., honeycombs!).',
                'options' => [
                    ['120°', true],
                    ['108°', false],
                    ['135°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S4] If 3 sides of a triangle are 6, 8, and 10, what are the side lengths of the triangle formed by joining the midpoints of its sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Midpoint Theorem, sides are halved: 3, 4, and 5.',
                'options' => [
                    ['3, 4, 5', true],
                    ['6, 8, 10', false],
                    ['12, 16, 20', false],
                    ['2, 4, 5', false],
                ],
            ],
            [
                'name' => '[Board S4] In a quadrilateral ABCD, if ∠A = ∠C and ∠B = ∠D, which theorem concludes ABCD is a parallelogram?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 3 (converse of opposite angles property).',
                'options' => [
                    ['Theorem 3', true],
                    ['Theorem 2', false],
                    ['Theorem 6', false],
                    ['Theorem 9', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the fourth angle of a quadrilateral if three angles are 75°, 95°, and 110°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − (75° + 95° + 110°) = 360° − 280° = 80°.',
                'options' => [
                    ['80°', true],
                    ['70°', false],
                    ['90°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S4] If a polygon has interior angle sum 1080°, how many sides does it have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(n − 2) × 180° = 1080° ⇒ n − 2 = 6 ⇒ n = 8 (octagon).',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['7', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S4] Which natural structure is cited on page 69 as an example of tiling?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A honeycomb.',
                'options' => [
                    ['A honeycomb', true],
                    ['A rainbow', false],
                    ['A spider web', false],
                    ['A river delta', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Every square is both a rectangle and a rhombus. Reason (R): A square has four right angles and four equal sides.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): A regular pentagon can tile the plane by itself. Reason (R): Its interior angle is 108°, which does not divide 360° evenly.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (regular pentagons cannot tile the plane). R is true (Ex Set 12.4 Q1).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] In a parallelogram ABCD, ∠A = (2x + 10)° and ∠B = (3x − 30)°. Find x and ∠A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2x + 10) + (3x − 30) = 180 ⇒ 5x − 20 = 180 ⇒ 5x = 200 ⇒ x = 40. ∠A = 90°.',
                'options' => [
                    ['x = 40, ∠A = 90°', true],
                    ['x = 40, ∠A = 80°', false],
                    ['x = 30, ∠A = 70°', false],
                    ['x = 50, ∠A = 110°', false],
                ],
            ],
            [
                'name' => '[Board S4] In ΔABC, the midpoints of AB, BC, CA are P, Q, R. If AB = 8 cm, BC = 10 cm, CA = 12 cm, find the perimeter of ΔPQR.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sides of ΔPQR are 4, 5, 6 cm. Perimeter = 4 + 5 + 6 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['30 cm', false],
                    ['12 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the possible range of the fourth side x of a quadrilateral with three sides 3, 4, and 9?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 < 3 + 4 + x ⇒ x > 2, and x < 3 + 4 + 9 = 16. So 2 < x < 16.',
                'options' => [
                    ['2 < x < 16', true],
                    ['0 < x < 16', false],
                    ['2 < x < 9', false],
                    ['7 < x < 16', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the number of sides of a polygon that has 20 diagonals.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'n(n − 3)/2 = 20 ⇒ n(n − 3) = 40 ⇒ n = 8 (since 8 × 5 = 40).',
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S4] Can a quadrilateral be both self-intersecting and non-planar (Ex Set 12.1 Q5)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'No. In a self-intersecting quadrilateral, two opposite edges intersect at a point. Since two intersecting lines determine a unique plane, all four vertices are forced to lie in the same plane (coplanar).',
                'options' => [
                    ['No; two intersecting lines always determine a unique plane, forcing all 4 vertices to be coplanar.', true],
                    ['Yes, always.', false],
                    ['Only for squares.', false],
                    ['Only for non-convex darts.', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] In a rhombus, the diagonals are 10 cm and 24 cm. Find the side length and perimeter of the rhombus.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Half-diagonals: 5 cm and 12 cm. Side = √(5² + 12²) = 13 cm. Perimeter = 4 × 13 = 52 cm.',
                'options' => [
                    ['Side = 13 cm; perimeter = 52 cm', true],
                    ['Side = 13 cm; perimeter = 34 cm', false],
                    ['Side = 17 cm; perimeter = 68 cm', false],
                    ['Side = 12 cm; perimeter = 48 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In a trapezium ABCD (AB ∥ DC), E and F are midpoints of AD and BC. If AB = 14 cm and EF = 19 cm, find CD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'EF = (AB + CD)/2 ⇒ 19 = (14 + CD)/2 ⇒ 38 = 14 + CD ⇒ CD = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['16.5 cm', false],
                    ['20 cm', false],
                    ['28 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Prove that the converse of “If a quadrilateral is a parallelogram, then each pair of adjacent angles is supplementary” is true (Think and Reflect, p.59).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If ∠A + ∠B = 180°, then by co-interior angles along transversal AB, AD ∥ BC. If ∠B + ∠C = 180°, then AB ∥ DC. Hence ABCD is a parallelogram.',
                'options' => [
                    ['True; co-interior angles summing to 180° imply both pairs of opposite sides are parallel.', true],
                    ['False; counterexample is a kite.', false],
                    ['True only for rectangles.', false],
                    ['False; counterexample is a trapezium.', false],
                ],
            ],
            [
                'name' => '[Board S4] A quadrilateral has diagonals AC = 18 cm and BD = 14 cm. Find the perimeter of its Varignon parallelogram PQRS.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'PQ = RS = 9 cm, QR = PS = 7 cm. Perimeter = 2(9 + 7) = 32 cm (= AC + BD).',
                'options' => [
                    ['32 cm', true],
                    ['16 cm', false],
                    ['64 cm', false],
                    ['25 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In ΔABC, centroid G has AG = 10 cm, BG = 8 cm, CG = 6 cm. Find the total lengths of the three medians AD, BE, CF.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each median is (3/2) times the segment from vertex to centroid: AD = 15 cm, BE = 12 cm, CF = 9 cm.',
                'options' => [
                    ['15 cm, 12 cm, 9 cm', true],
                    ['20 cm, 16 cm, 12 cm', false],
                    ['10 cm, 8 cm, 6 cm', false],
                    ['18 cm, 15 cm, 12 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the difference between the angle sum of a nonagon (n = 9) and a hexagon (n = 6)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Nonagon: 7 × 180° = 1260°. Hexagon: 4 × 180° = 720°. Difference = 540° (3 × 180°).',
                'options' => [
                    ['540°', true],
                    ['360°', false],
                    ['720°', false],
                    ['180°', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] In Ex Q22(i), state and prove the natural converse of the Midpoint Theorem: “If PQ ∥ BC and PQ = BC/2 (with P on AB, Q on AC), then P and Q are the midpoints of AB and AC.”',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Draw line l through C parallel to BA meeting line PQ at R. Since PQ ∥ BC and CR ∥ PB, BCRP is a parallelogram ⇒ CR = BP and PR = BC. Since PQ = BC/2 = PR/2, we get PQ = QR. In ΔAPQ and ΔCRQ, ∠AQP = ∠CQR, ∠APQ = ∠CRQ, PQ = QR ⇒ ΔAPQ ≅ ΔCRQ (ASA) ⇒ AQ = QC and AP = CR = BP.',
                'options' => [
                    ['Form parallelogram BCRP ⇒ PQ = QR ⇒ ΔAPQ ≅ ΔCRQ (ASA) ⇒ P and Q are midpoints.', true],
                    ['False; counterexample exists in right triangles.', false],
                    ['Proved by RHS congruence only.', false],
                    ['True only when AB = AC.', false],
                ],
            ],
            [
                'name' => '[Board S4] Prove that for ANY quadrilateral ABCD, the diagonals of its Varignon parallelogram PQRS bisect each other (Ex Set 12.3 Q4i).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By Theorem 9 (Varignon’s Theorem), PQRS is a parallelogram. By Theorem 1(c), the diagonals of every parallelogram bisect each other; hence PR and QS bisect each other.',
                'options' => [
                    ['PQRS is a parallelogram (Theorem 9), so its diagonals PR and QS bisect each other (Theorem 1c).', true],
                    ['By proving PR = QS directly.', false],
                    ['Only holds when ABCD is a rhombus.', false],
                    ['Only holds when AC ⊥ BD.', false],
                ],
            ],
            [
                'name' => '[Board S4] In Ex Q19(iii), give the general necessary and sufficient condition for four positive real numbers a ≤ b ≤ c ≤ d to be the side lengths of a quadrilateral.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Just as a triangle requires a + b > c, a quadrilateral exists if and only if the longest side is strictly less than the sum of the other three: a + b + c > d.',
                'options' => [
                    ['a + b + c > d (longest side strictly less than sum of the other three)', true],
                    ['a + b > c + d', false],
                    ['a + d = b + c', false],
                    ['a² + b² + c² = d²', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain the 3 properties of a parallelogram (Theorem 1) and their 3 converses (Theorems 2, 3, 4), plus the Equal Parallel Sides Test (Theorem 5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'All four tests are sufficient to prove a 4-gon is a parallelogram: (T2) opposite sides equal, (T3) opposite angles equal, (T4) diagonals bisect each other, (T5) one pair of opposite sides equal and parallel.',
                'options' => [
                    ['T2 (opp. sides =), T3 (opp. angles =), T4 (diagonals bisect), T5 (one pair = and ∥).', true],
                    ['Only T2 and T3 are true; T4 and T5 are false.', false],
                    ['Only T5 is true.', false],
                    ['T2 requires equal diagonals.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Non-convex Tiling, Ex Set 12.4 Q2): Can a non-convex arrowhead quadrilateral DART tile the entire plane with no gaps or overlaps?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Yes! Both Method 1 (180° rotations about edge midpoints) and Method 2 (Varignon parallelogram grid) work for EVERY quadrilateral, including non-convex ones like DART.',
                'options' => [
                    ['Yes; both Method 1 and Method 2 tile the plane with DART.', true],
                    ['No; only convex quadrilaterals can tile the plane.', false],
                    ['No; DART has an angle > 180°, so its angles sum to > 360°.', false],
                    ['Only Method 1 works for rectangles.', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Angle Bisectors in a Rectangle): In a non-square rectangle ABCD, what quadrilateral is formed by the pairwise intersections of the four angle bisectors (compare with Ex Set 12.2 Q4)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Each angle bisector meets adjacent sides at 45°, so they form right angles and by symmetry equal sides — a SQUARE!',
                'options' => [
                    ['A square', true],
                    ['A non-square rhombus', false],
                    ['A trapezium', false],
                    ['A single point', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Pantograph Scaling): A pantograph is built using a parallelogram linkage (p.61). If an artist uses it to double the size of a drawing, what remains preserved in the copied figure?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The pantograph creates an exact scaled copy: angles and shape (similarity) are preserved while all side lengths are multiplied by the scale factor.',
                'options' => [
                    ['Angles and shape (exact scaled copy)', true],
                    ['Exact same area', false],
                    ['Exact same perimeter', false],
                    ['Only the colour', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Quadrilaterals, Board Set-4', $questionsData);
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
