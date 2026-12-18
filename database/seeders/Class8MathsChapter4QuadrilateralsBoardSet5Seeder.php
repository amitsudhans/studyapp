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

class Class8MathsChapter4QuadrilateralsBoardSet5Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 4: Quadrilaterals', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S5] Q1. Which of the following is true about every rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Its diagonals are equal in length and bisect each other', true],
                    ['Its diagonals always intersect at 90°', false],
                    ['All four sides are always equal', false],
                    ['Its diagonals always bisect its corner angles', false],
                ],
                'solution' => "Step 1: Every rectangle has equal diagonals that bisect each other.\nStep 2: 90° diagonals, 4 equal sides, and angle-bisecting diagonals hold only if the rectangle is a square.\nAnswer: Its diagonals are equal in length and bisect each other",
            ],
            [
                'name' => '[Board S5] Q2. In Deduction 3, if two equal diagonals bisect each other at an angle x°, what is the angle b in isosceles ΔAOD (where ∠AOD = 180° − x°)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['x/2', true],
                    ['90° − x/2', false],
                    ['180° − x', false],
                    ['2x', false],
                ],
                'solution' => "Step 1: 2b + (180° − x) = 180° -> 2b = x -> b = x/2.\nAnswer: x/2",
            ],
            [
                'name' => '[Board S5] Q3. If the angles of a quadrilateral are 90°, 90°, 90°, and y°, what must y be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['120°', false],
                    ['180°', false],
                ],
                'solution' => "Step 1: y = 360° − (90° + 90° + 90°) = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S5] Q4. A square has a diagonal of length 10 cm. What is the distance from the intersection of the diagonals to any vertex?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['10 cm', false],
                    ['2.5 cm', false],
                    ['20 cm', false],
                ],
                'solution' => "Step 1: Diagonals of a square are equal and bisect each other.\nStep 2: Distance from centre O to each vertex = 10/2 = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S5] Q5. In rectangle ABCD, if ∠ACB = 60°, what is ∠ACD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: ∠BCD = 90° in a rectangle.\nStep 2: ∠ACD = 90° − 60° = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S5] Q6. Which quadrilateral is formed by two pairs of parallel lines that do NOT meet at right angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A non-rectangular parallelogram', true],
                    ['A square', false],
                    ['A rectangle', false],
                    ['A kite (non-rhombus)', false],
                ],
                'solution' => "Step 1: Two pairs of parallel lines always form a parallelogram; when they do not meet at 90°, it is not a rectangle.\nAnswer: A non-rectangular parallelogram",
            ],
            [
                'name' => '[Board S5] Q7. In parallelogram PARE, if ∠P = 40°, what is ∠E + ∠R?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['280°', true],
                    ['180°', false],
                    ['80°', false],
                    ['220°', false],
                ],
                'solution' => "Step 1: ∠E = 180° − 40° = 140°, and ∠R = ∠E = 140°.\nStep 2: ∠E + ∠R = 140° + 140° = 280°.\nAnswer: 280°",
            ],
            [
                'name' => '[Board S5] Q8. In rhombus GAME, if diagonal AE = 10 cm and diagonal GM = 24 cm, what is the length of each side of the rhombus?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13 cm', true],
                    ['17 cm', false],
                    ['26 cm', false],
                    ['12 cm', false],
                ],
                'solution' => "Step 1: Diagonals bisect at 90°, giving half-diagonals 5 cm and 12 cm.\nStep 2: Side = √(5^2 + 12^2) = √(25 + 144) = √169 = 13 cm.\nAnswer: 13 cm",
            ],
            [
                'name' => '[Board S5] Q9. If you join two isosceles triangles (8 cm, 8 cm, 6 cm) along an 8 cm side with opposite sides equal, what quadrilateral is formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallelogram (sides 6 cm, 8 cm, 6 cm, 8 cm)', true],
                    ['Rhombus', false],
                    ['Square', false],
                    ['Trapezium (non-parallelogram)', false],
                ],
                'solution' => "Step 1: Placing the two 6 cm sides opposite each other and the remaining 8 cm sides opposite each other gives opposite sides equal (a parallelogram).\nAnswer: Parallelogram (sides 6 cm, 8 cm, 6 cm, 8 cm)",
            ],
            [
                'name' => '[Board S5] Q10. In kite ABCD (AB = BC, CD = DA), which angles are always equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠A and ∠C (between the unequal sides)', true],
                    ['∠B and ∠D always', false],
                    ['All four angles', false],
                    ['Adjacent angles ∠A and ∠B always', false],
                ],
                'solution' => "Step 1: ΔABD ≅ ΔCBD by SSS congruence, so ∠A = ∠C.\nAnswer: ∠A and ∠C (between the unequal sides)",
            ],
            [
                'name' => '[Board S5] Q11. In trapezium PQRS with PQ || SR, if ∠P = 115° and ∠R = 65°, find ∠S and ∠Q.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠S = 65°, ∠Q = 115°', true],
                    ['∠S = 115°, ∠Q = 65°', false],
                    ['∠S = 75°, ∠Q = 105°', false],
                    ['∠S = 60°, ∠Q = 120°', false],
                ],
                'solution' => "Step 1: ∠S = 180° − ∠P = 180° − 115° = 65°.\nStep 2: ∠Q = 180° − ∠R = 180° − 65° = 115°.\nAnswer: ∠S = 65°, ∠Q = 115°",
            ],
            [
                'name' => '[Board S5] Q12. Which statement is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every rhombus is a parallelogram', true],
                    ['Every parallelogram is a rhombus', false],
                    ['Every kite is a parallelogram', false],
                    ['Every trapezium is a rectangle', false],
                ],
                'solution' => "Step 1: In any rhombus, opposite sides are parallel, so every rhombus is a parallelogram.\nAnswer: Every rhombus is a parallelogram",
            ],
            [
                'name' => '[Board S5] Q13. If all sides of a quadrilateral are equal and its diagonals are ALSO equal, the quadrilateral MUST be a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Non-square rhombus', false],
                    ['Non-square rectangle', false],
                    ['Kite (non-square)', false],
                ],
                'solution' => "Step 1: Equal sides make it a rhombus; equal diagonals bisecting each other make it a rectangle.\nStep 2: A quadrilateral that is both a rhombus and a rectangle is a square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S5] Q14. In rhombus UVWX, if diagonal VX makes ∠XVU = 30°, what is ∠UXV?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['120°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: In isosceles ΔUVX (UV = UX), ∠UXV = ∠UVX = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S5] Q15. In the Venn diagram of quadrilaterals, where does the set of all squares sit?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['In the intersection of Rectangles and Rhombuses (inside Parallelogram and Trapezium)', true],
                    ['Outside Parallelogram', false],
                    ['Containing all Rectangles inside it', false],
                    ['Disjoint from Kites', false],
                ],
                'solution' => "Step 1: A square is simultaneously a rectangle and a rhombus (and therefore a parallelogram, kite, and trapezium).\nAnswer: In the intersection of Rectangles and Rhombuses (inside Parallelogram and Trapezium)",
            ],
            [
                'name' => '[Board S5] Q16. On an 11th-century decimal abacus, how many counters are placed on the 100s line (and above it) to represent the 4 hundreds in 3426?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 counters on the 100s line (0 above)', true],
                    ['1 counter above and 4 on the line', false],
                    ['4 counters above the 100s line', false],
                    ['2 counters on the 100s line', false],
                ],
                'solution' => "Step 1: Since 4 < 5, no 5-counter is needed above the line; 4 counters are placed directly on the 100s line.\nAnswer: 4 counters on the 100s line (0 above)",
            ],
            [
                'name' => '[Board S5] Q17. What is the measure of each interior angle of a regular quadrilateral?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90° (a square)', true],
                    ['60° (a rhombus)', false],
                    ['108°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: A regular quadrilateral has all 4 sides equal and all 4 angles equal (360°/4 = 90°), which is a square.\nAnswer: 90° (a square)",
            ],
            [
                'name' => '[Board S5] Q18. If two diagonals of a quadrilateral bisect each other at 90°, what is the quadrilateral guaranteed to be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus', true],
                    ['Square (always)', false],
                    ['Rectangle (always)', false],
                    ['Trapezium (non-parallelogram)', false],
                ],
                'solution' => "Step 1: Bisecting diagonals make it a parallelogram, and intersecting at 90° makes all four sides equal (rhombus; it is a square only if diagonals are also equal).\nAnswer: Rhombus",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Every square is a rhombus. Reason (R): A rhombus is a quadrilateral with all four sides of equal length, and a square has all four sides of equal length.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Having four equal sides is the defining property of a rhombus, which every square satisfies.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): A quadrilateral with all four angles equal to 90° can still have unequal opposite sides. Reason (R): The sum of interior angles of a quadrilateral is 360°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Deduction 4 proves that if all four angles are 90°, opposite sides MUST be equal, so Assertion (A) is false.\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. In rectangle ABCD, ∠CAB = 30°. Find ∠ACD and ∠ACB.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠ACD = 30° and ∠ACB = 60°', true],
                    ['∠ACD = 60° and ∠ACB = 30°', false],
                    ['∠ACD = 45° and ∠ACB = 45°', false],
                    ['∠ACD = 30° and ∠ACB = 30°', false],
                ],
                'solution' => "Step 1: Since AB || DC, alternate interior angle ∠ACD = ∠CAB = 30°.\nStep 2: Since ∠BCD = 90°, ∠ACB = 90° − 30° = 60°.\nAnswer: ∠ACD = 30° and ∠ACB = 60°",
            ],
            [
                'name' => '[Board S5] Q22. In parallelogram ABCD, ∠A = 65°. Find ∠B, ∠C, and ∠D.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠B = 115°, ∠C = 65°, ∠D = 115°', true],
                    ['∠B = 65°, ∠C = 115°, ∠D = 115°', false],
                    ['∠B = 115°, ∠C = 115°, ∠D = 65°', false],
                    ['∠B = 105°, ∠C = 65°, ∠D = 105°', false],
                ],
                'solution' => "Step 1: ∠B = ∠D = 180° − 65° = 115° (adjacent angles).\nStep 2: ∠C = ∠A = 65° (opposite angles).\nAnswer: ∠B = 115°, ∠C = 65°, ∠D = 115°",
            ],
            [
                'name' => '[Board S5] Q23. Find the side length of a rhombus whose diagonals are 16 cm and 30 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['17 cm', true],
                    ['23 cm', false],
                    ['34 cm', false],
                    ['15 cm', false],
                ],
                'solution' => "Step 1: Half-diagonals are 8 cm and 15 cm meeting at 90°.\nStep 2: Side = √(8^2 + 15^2) = √(64 + 225) = √289 = 17 cm.\nAnswer: 17 cm",
            ],
            [
                'name' => '[Board S5] Q24. In an isosceles trapezium PQRS (PQ || SR, PS = QR), if ∠S = 55°, find ∠P, ∠Q, and ∠R.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠P = 125°, ∠Q = 125°, ∠R = 55°', true],
                    ['∠P = 55°, ∠Q = 125°, ∠R = 125°', false],
                    ['∠P = 125°, ∠Q = 55°, ∠R = 125°', false],
                    ['∠P = 135°, ∠Q = 135°, ∠R = 45°', false],
                ],
                'solution' => "Step 1: ∠R = ∠S = 55° (angles opposite equal sides).\nStep 2: ∠P = 180° − 55° = 125° and ∠Q = 180° − 55° = 125°.\nAnswer: ∠P = 125°, ∠Q = 125°, ∠R = 55°",
            ],
            [
                'name' => '[Board S5] Q25. Why are Figs. (iv) and (v) on p. 82 NOT quadrilaterals?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because they have curved sides instead of four straight line segments.', true],
                    ['Because their angles sum to 180°.', false],
                    ['Because they have five vertices.', false],
                    ['Because they are open figures.', false],
                ],
                'solution' => "Step 1: A quadrilateral must be bounded by four straight line segments.\nStep 2: Figs. (iv) and (v) include curved arcs, so they are not quadrilaterals.\nAnswer: Because they have curved sides instead of four straight line segments.",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. In rectangle PQRS, diagonals meet at O and ∠QOR = 110°. Find ∠POS, ∠OQR, and ∠OSR.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠POS = 110°, ∠OQR = 35°, ∠OSR = 55°', true],
                    ['∠POS = 70°, ∠OQR = 55°, ∠OSR = 35°', false],
                    ['∠POS = 110°, ∠OQR = 55°, ∠OSR = 35°', false],
                    ['∠POS = 110°, ∠OQR = 35°, ∠OSR = 35°', false],
                ],
                'solution' => "Step 1: ∠POS = ∠QOR = 110° (vertically opposite).\nStep 2: In isosceles ΔOQR, ∠OQR = (180° − 110°)/2 = 35°.\nStep 3: Since ∠QRS = 90° and ∠ORQ = 35°, ∠ORS = 55°; in isosceles ΔORS, ∠OSR = ∠ORS = 55°.\nAnswer: ∠POS = 110°, ∠OQR = 35°, ∠OSR = 55°",
            ],
            [
                'name' => '[Board S5] Q27. In rhombus AEIO, diagonal OE makes ∠AEO = 20°. Find ∠AEI, ∠AOI, ∠A, and ∠I.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠AEI = 40°, ∠AOI = 40°, ∠A = 140°, ∠I = 140°', true],
                    ['∠AEI = 20°, ∠AOI = 20°, ∠A = 160°, ∠I = 160°', false],
                    ['∠AEI = 40°, ∠AOI = 140°, ∠A = 40°, ∠I = 140°', false],
                    ['∠AEI = 80°, ∠AOI = 80°, ∠A = 100°, ∠I = 100°', false],
                ],
                'solution' => "Step 1: Diagonal OE bisects ∠AEI, so ∠AEI = 2 × 20° = 40°.\nStep 2: Opposite angle ∠AOI = ∠AEI = 40°.\nStep 3: Adjacent angles ∠A = ∠I = 180° − 40° = 140°.\nAnswer: ∠AEI = 40°, ∠AOI = 40°, ∠A = 140°, ∠I = 140°",
            ],
            [
                'name' => '[Board S5] Q28. Prove that a quadrilateral whose diagonals bisect each other must be a parallelogram.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['If OA = OC and OB = OD, then ΔAOB ≅ ΔCOD (SAS using vertically opposite angles) -> ∠OAB = ∠OCD (alternate angles) -> AB || CD; similarly AD || BC.', true],
                    ['ΔAOB ≅ ΔCOD by SSS directly.', false],
                    ['Bisecting diagonals always meet at 90°, so it is a square.', false],
                    ['Opposite sides are parallel because diagonals are equal.', false],
                ],
                'solution' => "Step 1: In ΔAOB and ΔCOD, OA = OC, OB = OD, and ∠AOB = ∠COD (vertically opposite).\nStep 2: By SAS, ΔAOB ≅ ΔCOD -> ∠OAB = ∠OCD (alternate interior angles), so AB || CD.\nStep 3: Similarly ΔAOD ≅ ΔCOB (SAS) -> AD || BC, proving ABCD is a parallelogram.\nAnswer: If OA = OC and OB = OD, then ΔAOB ≅ ΔCOD (SAS using vertically opposite angles) -> ∠OAB = ∠OCD (alternate angles) -> AB || CD; similarly AD || BC.",
            ],
            [
                'name' => '[Board S5] Q29. Find the angles of a kite ABCD (AB = BC, CD = DA) if ∠B = 70° and ∠D = 50°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠A = 120° and ∠C = 120°', true],
                    ['∠A = 110° and ∠C = 130°', false],
                    ['∠A = 70° and ∠C = 50°', false],
                    ['∠A = 100° and ∠C = 140°', false],
                ],
                'solution' => "Step 1: In a kite, ∠A = ∠C (since ΔABD ≅ ΔCBD).\nStep 2: Sum of angles = 360° -> ∠A + ∠C + 70° + 50° = 360° -> 2∠A = 240°.\nStep 3: Thus ∠A = ∠C = 120°.\nAnswer: ∠A = 120° and ∠C = 120°",
            ],
            [
                'name' => '[Board S5] Q30. Construct a square with diagonal 8 cm using its diagonal properties, and find its side length.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw 8 cm diagonal, bisect it perpendicularly at O, mark 4 cm on both sides of the perpendicular, join vertices; side = √(4^2 + 4^2) = 4√2 cm.', true],
                    ['Draw 8 cm diagonal and mark 4 cm at 60°; side = 8 cm.', false],
                    ['Draw 8 cm diagonal and mark 8 cm on the perpendicular; side = 4 cm.', false],
                    ['Side = 8√2 cm.', false],
                ],
                'solution' => "Step 1: Draw AC = 8 cm and construct its perpendicular bisector at O.\nStep 2: Mark OB = OD = 4 cm on the perpendicular bisector and join A, B, C, D.\nStep 3: By Pythagoras, side AB = √(4^2 + 4^2) = √32 = 4√2 cm.\nAnswer: Draw 8 cm diagonal, bisect it perpendicularly at O, mark 4 cm on both sides of the perpendicular, join vertices; side = √(4^2 + 4^2) = 4√2 cm.",
            ],
            [
                'name' => '[Board S5] Q31. Answer Q11 (ii), (iii), (v), (vi) from p. 109 (True/False): three right angles -> rectangle; bisecting diagonals -> parallelogram; equal opposite angles -> parallelogram; all angles equal -> rectangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['All four statements are True.', true],
                    ['Only (ii) and (vi) are True.', false],
                    ['(v) is False; the others are True.', false],
                    ['(iii) is False; the others are True.', false],
                ],
                'solution' => "Step 1: (ii) True — 4th angle = 360° − 270° = 90°.\nStep 2: (iii) True — bisecting diagonals form congruent opposite triangles (SAS).\nStep 3: (v) True — 2x + 2y = 360° gives x + y = 180°, so opposite sides are parallel.\nStep 4: (vi) True — each angle = 360°/4 = 90°.\nAnswer: All four statements are True.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Using the Carpenter’s Problem (Deductions 1, 2, 3), explain completely why two equal wooden strips joined at their midpoints ALWAYS form a rectangle, regardless of the angle x between them.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Equal strips bisecting at O form 4 congruent half-lengths (OA=OB=OC=OD); ΔAOB and ΔAOD are isosceles with base angles a=90°−x/2 and b=x/2, so each corner angle is a+b=90°, and ΔAOB≅ΔCOD, ΔAOD≅ΔCOB give equal opposite sides.', true],
                    ['They form a rectangle only when x = 90°.', false],
                    ['They form a rhombus for all x ≠ 90°.', false],
                    ['Opposite sides are unequal unless x = 60°.', false],
                ],
                'solution' => "Step 1: Equal strips joined at their midpoints satisfy OA = OB = OC = OD.\nStep 2: In isosceles ΔAOB (central angle x), base angles a = (180° − x)/2 = 90° − x/2.\nStep 3: In isosceles ΔAOD (central angle 180° − x), base angles b = (180° − (180° − x))/2 = x/2.\nStep 4: Every corner angle = a + b = (90° − x/2) + x/2 = 90°, and SAS congruence on opposite triangles gives AB = CD and AD = CB.\nAnswer: Equal strips bisecting at O form 4 congruent half-lengths (OA=OB=OC=OD); ΔAOB and ΔAOD are isosceles with base angles a=90°−x/2 and b=x/2, so each corner angle is a+b=90°, and ΔAOB≅ΔCOD, ΔAOD≅ΔCOB give equal opposite sides.",
            ],
            [
                'name' => '[Board S5] Q33. State all properties of (a) a Parallelogram and (b) a Rhombus, and explain which properties are shared and which belong only to a Rhombus.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Shared: opposite sides parallel & equal, adj angles=180°, opp angles equal, diagonals bisect each other; Rhombus-only: all 4 sides equal, diagonals meet at 90°, diagonals bisect vertex angles.', true],
                    ['Shared: diagonals meet at 90°; Rhombus-only: opposite sides parallel.', false],
                    ['Shared: all 4 sides equal; Rhombus-only: adj angles=180°.', false],
                    ['Parallelogram has 90° angles; Rhombus does not.', false],
                ],
                'solution' => "Step 1: Shared properties (both are parallelograms): opposite sides parallel and equal, adjacent angles sum to 180°, opposite angles equal, diagonals bisect each other.\nStep 2: Extra properties of a rhombus: all 4 sides are equal, diagonals intersect at 90°, and diagonals bisect the interior angles.\nAnswer: Shared: opposite sides parallel & equal, adj angles=180°, opp angles equal, diagonals bisect each other; Rhombus-only: all 4 sides equal, diagonals meet at 90°, diagonals bisect vertex angles.",
            ],
            [
                'name' => '[Board S5] Q34. In isosceles trapezium UVWX (UV || XW, UX = VW), prove that ∠U = ∠V, and use this to find all angles when ∠U = 65°.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Drop XY ⊥ UV and WZ ⊥ UV -> XWZY is a rectangle (XY = WZ) -> ΔUXY ≅ ΔVWZ (RHS) -> ∠U = ∠V; for ∠U = 65°, ∠V = 65°, ∠W = 115°, ∠X = 115°.', true],
                    ['ΔUXY ≅ ΔVWZ (SSS); for ∠U = 65°, ∠V = 115°, ∠W = 65°, ∠X = 115°.', false],
                    ['∠U = ∠V = 65°, ∠W = 65°, ∠X = 165°.', false],
                    ['∠U = ∠V by AAA congruence; ∠W = 125°.', false],
                ],
                'solution' => "Step 1: Drop perpendiculars XY and WZ to UV; XWZY is a rectangle so XY = WZ.\nStep 2: Right triangles ΔUXY and ΔVWZ have UX = VW and XY = WZ, so ΔUXY ≅ ΔVWZ (RHS) -> ∠U = ∠V.\nStep 3: If ∠U = 65°, then ∠V = 65°, and since UV || XW, ∠X = ∠W = 180° − 65° = 115°.\nAnswer: Drop XY ⊥ UV and WZ ⊥ UV -> XWZY is a rectangle (XY = WZ) -> ΔUXY ≅ ΔVWZ (RHS) -> ∠U = ∠V; for ∠U = 65°, ∠V = 65°, ∠W = 115°, ∠X = 115°.",
            ],
            [
                'name' => '[Board S5] Q35. Explain how joining two identical triangles produces different quadrilaterals: (a) two equilateral triangles (4 cm), (b) two isosceles triangles (8, 8, 6 cm), and (c) two scalene triangles (6, 9, 12 cm).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Rhombus (4 cm sides, 60°/120°); (b) Rhombus along 6 cm, Parallelogram or Kite along 8 cm; (c) Kite or Parallelogram along any matching side.', true],
                    ['(a) Square; (b) Rectangle; (c) Trapezium.', false],
                    ['All three pairs only ever form a parallelogram.', false],
                    ['Scalene triangles can only form a kite, never a parallelogram.', false],
                ],
                'solution' => "Step 1: (a) Two 4 cm equilateral triangles always form a rhombus (sides 4 cm, angles 60°, 120°, 60°, 120°).\nStep 2: (b) Two (8, 8, 6) triangles joined along 6 cm give a rhombus (sides 8 cm); joined along 8 cm give a parallelogram (6, 8, 6, 8) or a kite (6, 6, 8, 8).\nStep 3: (c) Two (6, 9, 12) scalene triangles joined along any matching side give either a kite (adjacent equal pairs) or a parallelogram (opposite equal pairs).\nAnswer: (a) Rhombus (4 cm sides, 60°/120°); (b) Rhombus along 6 cm, Parallelogram or Kite along 8 cm; (c) Kite or Parallelogram along any matching side.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study — Kite Flying Craft: Riya makes a kite PRQS with diagonals PQ = 6 cm and RS = 8 cm intersecting perpendicularly at T (the midpoint of PQ), where RT = 6 cm and TS = 2 cm. Find the lengths of the four sides PR, RQ, QS, and PS.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['PR = RQ = √45 cm (≈ 6.71 cm) and PS = QS = √13 cm (≈ 3.61 cm)', true],
                    ['All four sides = 5 cm', false],
                    ['PR = RQ = 9 cm and PS = QS = 5 cm', false],
                    ['PR = PS = √45 cm and RQ = QS = √13 cm', false],
                ],
                'solution' => "Step 1: Since T is the midpoint of PQ = 6 cm, PT = TQ = 3 cm.\nStep 2: In right ΔPTR and ΔQTR, PR = RQ = √(3^2 + 6^2) = √(9 + 36) = √45 cm.\nStep 3: In right ΔPTS and ΔQTS, PS = QS = √(3^2 + 2^2) = √(9 + 4) = √13 cm.\nAnswer: PR = RQ = √45 cm (≈ 6.71 cm) and PS = QS = √13 cm (≈ 3.61 cm)",
            ],
            [
                'name' => '[Board S5] Q37. Case Study — Square Tile Pattern: A floor tile is a square CASE of side 12 cm. Midpoints U, V, W, X of the sides are joined to form an inner square UVWX. Find the perimeter and area of UVWX.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Perimeter = 24√2 cm; Area = 72 cm^2', true],
                    ['Perimeter = 48 cm; Area = 144 cm^2', false],
                    ['Perimeter = 24 cm; Area = 36 cm^2', false],
                    ['Perimeter = 12√2 cm; Area = 72 cm^2', false],
                ],
                'solution' => "Step 1: Half-side = 6 cm. Side of UVWX = √(6^2 + 6^2) = 6√2 cm.\nStep 2: Perimeter = 4 × 6√2 = 24√2 cm.\nStep 3: Area = (6√2)^2 = 72 cm^2.\nAnswer: Perimeter = 24√2 cm; Area = 72 cm^2",
            ],
            [
                'name' => '[Board S5] Q38. Case Study — Trapezium Garden Bed: A garden bed is shaped as a trapezium PQRS with PQ || SR. The base angles at P and Q are 135° and 105°. A gardener claims the other two angles are 45° and 75°, and that PQRS is an isosceles trapezium. Evaluate both claims.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Angles ∠S = 45° and ∠R = 75° are correct, but it is NOT an isosceles trapezium because the base angles 135° and 105° (and 45° and 75°) are unequal.', true],
                    ['Both claims are correct.', false],
                    ['Angles are 75° and 45°, and it IS an isosceles trapezium.', false],
                    ['Both claims are false.', false],
                ],
                'solution' => "Step 1: ∠S = 180° − 135° = 45° and ∠R = 180° − 105° = 75° (correct).\nStep 2: In an isosceles trapezium, base angles must be equal (∠P = ∠Q and ∠S = ∠R). Since 135° ≠ 105°, it is NOT an isosceles trapezium.\nAnswer: Angles ∠S = 45° and ∠R = 75° are correct, but it is NOT an isosceles trapezium because the base angles 135° and 105° (and 45° and 75°) are unequal.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Quadrilaterals, Board Set-5',
            $questionsData
        );
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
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
