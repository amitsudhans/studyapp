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

class Class7MathsPart2Chapter6ConstructionsAndTilingsBoardSet1Seeder extends Seeder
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part II - Chapter 6: Constructions and Tilings', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. A line that divides a given line segment into two equal parts and is perpendicular to it is called its:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Perpendicular bisector', true],
                    ['Angle bisector', false],
                    ['Transversal', false],
                    ['Parallel line', false],
                ],
                'solution' => "Step 1: Dividing a line segment into two identical halves is called bisection.\nStep 2: A line that bisects a segment at 90° is called its perpendicular bisector.\nAnswer: Perpendicular bisector",
            ],
            [
                'name' => '[Board S1] Q2. In the ‘Eyes’ construction on supporting line XY with upper arc centre A and lower arc centre B, which condition ensures the eye is symmetrical?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AX = AY = BX = BY', true],
                    ['AX > AY and BX > BY', false],
                    ['AB = XY only', false],
                    ['AX = XY and BX = 2XY', false],
                ],
                'solution' => "Step 1: For the upper and lower arcs to be symmetrical about XY, they must have equal radii from A and B.\nStep 2: Thus AX = AY = BX = BY.\nAnswer: AX = AY = BX = BY",
            ],
            [
                'name' => '[Board S1] Q3. In the proof that AB is the perpendicular bisector of XY (meeting at O), which congruence condition proves ΔABX ≅ ΔABY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS congruence', true],
                    ['ASA congruence', false],
                    ['RHS congruence', false],
                    ['AAA similarity', false],
                ],
                'solution' => "Step 1: In ΔABX and ΔABY, AX = AY, BX = BY, and AB is common.\nStep 2: Since all three pairs of corresponding sides are equal, ΔABX ≅ ΔABY by SSS congruence.\nAnswer: SSS congruence",
            ],
            [
                'name' => '[Board S1] Q4. Once ΔAOX ≅ ΔAOY is established, why is ∠AOX = 90°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because ∠AOX = ∠AOY and ∠AOX + ∠AOY = 180° (straight angle).', true],
                    ['Because ΔAOX is equilateral.', false],
                    ['Because AO = XY.', false],
                    ['Because ∠AOX + ∠AOY = 90°.', false],
                ],
                'solution' => "Step 1: Corresponding parts of congruent triangles give ∠AOX = ∠AOY.\nStep 2: Together they form a straight angle on XY, so ∠AOX + ∠AOY = 180°.\nStep 3: Therefore ∠AOX = ∠AOY = 90°.\nAnswer: Because ∠AOX = ∠AOY and ∠AOX + ∠AOY = 180° (straight angle).",
            ],
            [
                'name' => '[Board S1] Q5. Which geometric tools are sufficient to construct a perpendicular bisector, an angle bisector, and a 60° angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An unmarked ruler and a compass', true],
                    ['A protractor and a set square only', false],
                    ['A divider and a protractor only', false],
                    ['A marked scale only', false],
                ],
                'solution' => "Step 1: Classical geometric constructions use only an unmarked straightedge (ruler) and a compass.\nAnswer: An unmarked ruler and a compass",
            ],
            [
                'name' => '[Board S1] Q6. In the ancient Indian Śulba-Sūtras, what tool was used like a compass and straightedge on the ground?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A rope', true],
                    ['A metal protractor', false],
                    ['A wooden set square', false],
                    ['A magnetic needle', false],
                ],
                'solution' => "Step 1: In the Śulba-Sūtras (such as Kātyāyana-Śulbasūtra), a rope stretched taut or swung around pegs served as both straightedge and compass.\nAnswer: A rope",
            ],
            [
                'name' => '[Board S1] Q7. In the 8-petalled flower design (Fig. 6.5), what is the angle between any two adjacent supporting lines?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['60°', false],
                    ['30°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: A complete angle around the centre is 360°.\nStep 2: Dividing 360° into 8 equal parts gives 360° ÷ 8 = 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S1] Q8. Which angle can be constructed directly by bisecting a 90° angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['60°', false],
                    ['30°', false],
                    ['65.5°', false],
                ],
                'solution' => "Step 1: Bisecting an angle divides it into two equal halves.\nStep 2: 90° ÷ 2 = 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S1] Q9. When copying an angle ∠A to a vertex X using a ruler and compass, which congruence condition guarantees ∠X = ∠A?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS congruence (ΔABC ≅ ΔXYZ)', true],
                    ['SAS congruence only', false],
                    ['RHS congruence', false],
                    ['ASA congruence', false],
                ],
                'solution' => "Step 1: We set AB = XY, AC = XZ (same arc radius) and BC = YZ (compass transfer).\nStep 2: By SSS congruence, ΔABC ≅ ΔXYZ, so ∠A = ∠X.\nAnswer: SSS congruence (ΔABC ≅ ΔXYZ)",
            ],
            [
                'name' => '[Board S1] Q10. To construct a line n parallel to a given line m through a point B on a transversal l, which angles are made equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Corresponding angles', true],
                    ['Complementary angles', false],
                    ['Vertically opposite angles', false],
                    ['Adjacent angles', false],
                ],
                'solution' => "Step 1: Copying the angle between line m and transversal l onto point B creates equal corresponding angles.\nStep 2: Equal corresponding angles guarantee m || n.\nAnswer: Corresponding angles",
            ],
            [
                'name' => '[Board S1] Q11. When opposite vertices of a regular hexagon are joined through the centre O, how many congruent equilateral triangles are formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['5', false],
                ],
                'solution' => "Step 1: A regular hexagon has 6 equal sides and 6 central angles of 360° ÷ 6 = 60°.\nStep 2: Each of the 6 triangles has two radii equal and a 60° central angle, making all 6 congruent equilateral triangles.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q12. What is the measure of each interior angle of a regular hexagon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['108°', false],
                ],
                'solution' => "Step 1: Each interior angle of a regular hexagon is made of two adjacent 60° angles from two equilateral triangles.\nStep 2: 60° + 60° = 120°.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S1] Q13. Around a point O, six angles measure 40°, 60°, 50°, 30°, 40°, and 90°. What is the remaining gap angle ∠AOI?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50°', true],
                    ['70°', false],
                    ['60°', false],
                    ['40°', false],
                ],
                'solution' => "Step 1: Sum of the six angles = 40° + 60° + 50° + 30° + 40° + 90° = 310°.\nStep 2: Complete angle around O is 360°.\nStep 3: Gap angle ∠AOI = 360° − 310° = 50°.\nAnswer: 50°",
            ],
            [
                'name' => '[Board S1] Q14. How many pieces are in a standard Chinese tangram puzzle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: A tangram is formed by dividing a square into 7 geometric pieces (5 triangles, 1 square, 1 parallelogram).\nAnswer: 7",
            ],
            [
                'name' => '[Board S1] Q15. Covering a region using a set of shapes without any gaps or overlaps is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Tiling', true],
                    ['Bisection', false],
                    ['Symmetry', false],
                    ['Reflection', false],
                ],
                'solution' => "Step 1: By definition, covering a region with shapes with no gaps and no overlaps is called tiling.\nAnswer: Tiling",
            ],
            [
                'name' => '[Board S1] Q16. Can a 5 × 7 rectangular grid of unit squares be tiled using 2 × 1 tiles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 5 × 7 = 35 unit squares (odd), while each 2 × 1 tile covers 2 squares.', true],
                    ['Yes, using 17.5 tiles.', false],
                    ['Yes, by placing tiles diagonally.', false],
                    ['No, because 5 is prime.', false],
                ],
                'solution' => "Step 1: A 5 × 7 grid has 35 unit squares.\nStep 2: Each 2 × 1 tile covers 2 squares, so any tiled grid must have an even number of squares.\nStep 3: Since 35 is odd, it cannot be tiled.\nAnswer: No, because 5 × 7 = 35 unit squares (odd), while each 2 × 1 tile covers 2 squares.",
            ],
            [
                'name' => '[Board S1] Q17. Which of the following regular polygons CANNOT tile the entire plane on its own?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular pentagon', true],
                    ['Equilateral triangle', false],
                    ['Square', false],
                    ['Regular hexagon', false],
                ],
                'solution' => "Step 1: Equilateral triangles (60°), squares (90°), and regular hexagons (120°) have interior angles that divide 360° evenly.\nStep 2: A regular pentagon has interior angle 108°, which does not divide 360°.\nAnswer: Regular pentagon",
            ],
            [
                'name' => '[Board S1] Q18. What shape do bees and wasps use to tile the front face of their hives and nests without wasting space?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Hexagonal cells', true],
                    ['Pentagonal cells', false],
                    ['Circular cells', false],
                    ['Octagonal cells', false],
                ],
                'solution' => "Step 1: Honeycombs and wasp nests are tiled using regular hexagonal cells, leaving no gaps.\nAnswer: Hexagonal cells",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): Every point equidistant from the endpoints X and Y of a line segment XY lies on the perpendicular bisector of XY. Reason (R): Joining any two points equidistant from X and Y forms the unique perpendicular bisector of XY.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is a fundamental theorem of perpendicular bisectors.\nStep 2: Reason (R) is true and explains why any such point must lie on that unique line.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): A 5 × 3 grid with one black square removed (leaving 8 white and 6 black squares on a chessboard colouring) cannot be tiled with 2 × 1 tiles. Reason (R): Every 2 × 1 tile must cover exactly one white square and one black square.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true because 8 white ≠ 6 black.\nStep 2: Reason (R) is true and explains A: each 2 × 1 tile covers 1 black + 1 white, so any tileable region must have equal black and white squares.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. When constructing the perpendicular bisector of XY, is it necessary to use the same radius for the arcs above XY and below XY? Justify.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No; the two arcs above need equal radius (r₁), and the two arcs below can use a different equal radius (r₂).', true],
                    ['Yes; all four arcs must always have the exact same radius.', false],
                    ['No; the two arcs above can have different radii from X and Y.', false],
                    ['Yes; otherwise the line will not pass through XY.', false],
                ],
                'solution' => "Step 1: Any point equidistant from X and Y lies on the perpendicular bisector of XY.\nStep 2: Using radius r₁ from X and Y gives a point A above XY with AX = AY.\nStep 3: Using a different radius r₂ from X and Y gives a point B below XY with BX = BY.\nStep 4: Since two points determine a unique line, AB is still the perpendicular bisector.\nAnswer: No; r₁ above and r₂ below can differ as long as each pair uses equal radii.",
            ],
            [
                'name' => '[Board S1] Q22. How do we construct a 90° angle at a given point O on a line using only one pair of intersecting arcs?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Mark points X and Y on the line at equal distances from O, draw equal-radius arcs from X and Y meeting at A, and join OA.', true],
                    ['Draw an arc from O cutting the line at X, then another arc from X cutting at A.', false],
                    ['Draw two parallel lines through O.', false],
                    ['Bisect a 60° angle at O.', false],
                ],
                'solution' => "Step 1: Mark X and Y on either side of O such that OX = OY (making O the midpoint of XY).\nStep 2: With a radius > OX, draw arcs from X and Y intersecting at A.\nStep 3: Since O already lies on the perpendicular bisector of XY, joining OA gives ∠AOX = ∠AOY = 90°.\nAnswer: Mark X, Y equidistant from O, draw equal arcs from X and Y meeting at A, and join OA.",
            ],
            [
                'name' => '[Board S1] Q23. Which of the following angles can be constructed using only a ruler and compass by angle bisection from 90° or 60°: 45°, 30°, 15°, 65.5°?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45°, 30°, and 15° can be constructed; 65.5° cannot.', true],
                    ['Only 45° and 30° can be constructed.', false],
                    ['All four angles including 65.5° can be constructed.', false],
                    ['Only 65.5° can be constructed.', false],
                ],
                'solution' => "Step 1: Bisecting 90° gives 45°.\nStep 2: Constructing an equilateral triangle gives 60°; bisecting 60° gives 30°; bisecting 30° gives 15°.\nStep 3: 65.5° cannot be obtained by repeatedly bisecting 90° or 60°.\nAnswer: 45°, 30°, and 15° can be constructed; 65.5° cannot.",
            ],
            [
                'name' => '[Board S1] Q24. State whether a 4 × 7 rectangular grid is tileable with 2 × 1 tiles, and give a strategy if yes.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes; since 4 is even, cover each of the 7 columns with 2 vertical 2 × 1 tiles (14 tiles total).', true],
                    ['No; because 7 is odd, it cannot be tiled.', false],
                    ['Yes; using 2 horizontal tiles per row.', false],
                    ['No; because 4 × 7 = 28 is not divisible by 4.', false],
                ],
                'solution' => "Step 1: The grid has 4 rows (even) and 7 columns (odd), with 28 unit squares.\nStep 2: Each column has 4 unit squares, which can be covered by 2 vertical 2 × 1 tiles.\nStep 3: Repeating this for all 7 columns uses 14 tiles with no gaps or overlaps.\nAnswer: Yes; cover each column with 2 vertical 2 × 1 tiles.",
            ],
            [
                'name' => '[Board S1] Q25. Who was M.C. Escher, and what mathematical theme is his artwork famous for?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A Dutch artist (1898–1972) famous for tiling (tessellating) the plane with interlocking animal and geometric shapes.', true],
                    ['An ancient Indian mathematician who wrote the Śulba-Sūtras.', false],
                    ['A Chinese inventor of the 7-piece tangram.', false],
                    ['A Greek philosopher who proved 60° angles.', false],
                ],
                'solution' => "Step 1: M.C. Escher (1898–1972) was a great Dutch artist whose works explored mathematical themes such as tiling the plane using creative interlocking shapes like animals.\nAnswer: A Dutch artist (1898–1972) famous for tiling the plane with interlocking animal and geometric shapes.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Describe the Kātyāyana-Śulbasūtra (1.2) rope method for constructing the perpendicular bisector of a segment XY on the ground, and justify why it works.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fix pegs at X and Y, tie ends of a folded rope to X and Y, pull its midpoint taut above (A) and below (B); AB is the perpendicular bisector since AX = AY = BX = BY.', true],
                    ['Stretch a rope from X to Y and cut it into three pieces.', false],
                    ['Use a rope of length equal to XY and pull it to one side only.', false],
                    ['Tie the rope only at X and draw a circle.', false],
                ],
                'solution' => "Step 1: Fix pegs vertically at X and Y. Take a rope longer than XY, make end loops, and mark its midpoint by folding in half.\nStep 2: Fasten the loops to X and Y, pull the midpoint taut above XY (mark A) and below XY (mark B).\nStep 3: Since the midpoint divides the rope into two equal halves, AX = AY and BX = BY.\nStep 4: Therefore A and B are equidistant from X and Y, so AB is the perpendicular bisector of XY.\nAnswer: Fix pegs at X and Y, pull the rope's midpoint taut above (A) and below (B); AX = AY = BX = BY makes AB the perpendicular bisector.",
            ],
            [
                'name' => '[Board S1] Q27. In the angle bisection construction for ∠XOY, we mark OA = OB and draw equal-radius arcs from A and B meeting at C. Explain why OC bisects ∠XOY.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because ΔOBC ≅ ΔOAC by SSS (OB = OA, BC = AC, OC common), giving ∠BOC = ∠AOC.', true],
                    ['Because ΔOBC ≅ ΔOAC by SAS only.', false],
                    ['Because AB is parallel to OC.', false],
                    ['Because ∠XOY is always 90°.', false],
                ],
                'solution' => "Step 1: By construction, OA = OB.\nStep 2: Using the same radius from A and B gives AC = BC.\nStep 3: Side OC is common to both ΔOBC and ΔOAC.\nStep 4: By SSS congruence, ΔOBC ≅ ΔOAC, so ∠BOC = ∠AOC, meaning OC bisects ∠XOY.\nAnswer: ΔOBC ≅ ΔOAC by SSS congruence, so ∠BOC = ∠AOC.",
            ],
            [
                'name' => '[Board S1] Q28. Explain how to construct a 60° angle at point A on a ray AX using a ruler and compass, and why the construction works.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw an arc from A cutting AX at B; with the same radius draw an arc from B cutting the first arc at C; ΔABC is equilateral (AB = AC = BC), so ∠CAX = 60°.', true],
                    ['Draw a perpendicular bisector of AX and take half of it.', false],
                    ['Draw two arcs of different radii from A and B.', false],
                    ['Draw a square on AX and join its diagonal.', false],
                ],
                'solution' => "Step 1: With centre A and any radius r, draw an arc cutting AX at B.\nStep 2: With centre B and the same radius r, draw an arc cutting the first arc at C.\nStep 3: Join AC and BC. Since AB = AC = BC = r, ΔABC is an equilateral triangle.\nStep 4: Every angle of an equilateral triangle is 60°, so ∠CAX = 60°.\nAnswer: Same-radius arcs from A and B meet at C forming equilateral ΔABC, giving ∠CAX = 60°.",
            ],
            [
                'name' => '[Board S1] Q29. In Fig. 6.12 (regular hexagon ABCDEF with centre O), explain why AOD, BOE, and COF are straight lines.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because each of the 6 triangles at O is equilateral with a 60° angle at O, and three adjacent 60° angles sum to 60° + 60° + 60° = 180° (a straight angle).', true],
                    ['Because each triangle at O has a 90° angle.', false],
                    ['Because the hexagon has 4 right angles.', false],
                    ['Because OA = OD = 180 cm.', false],
                ],
                'solution' => "Step 1: Six congruent equilateral triangles meet at centre O.\nStep 2: Each central angle (such as ∠AOB, ∠BOC, ∠COD) is 60°.\nStep 3: Adding three consecutive angles: ∠AOB + ∠BOC + ∠COD = 60° + 60° + 60° = 180°.\nStep 4: A 180° angle forms a straight line, so AOD (and similarly BOE, COF) is a straight line.\nAnswer: Three consecutive 60° angles at O sum to 180°, forming straight lines.",
            ],
            [
                'name' => '[Board S1] Q30. Are the six triangular points of the 6-pointed star (ΔAGH, ΔBHI, ΔCIJ, ΔDJK, ΔELK, ΔFLG) equilateral triangles? Justify using angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes; each interior angle of the central regular hexagon GHIJKL is 120°, so each exterior/base angle of a star point is 180° − 120° = 60°, leaving 60° for the third angle.', true],
                    ['No; they are isosceles triangles with angles 120°, 30°, 30°.', false],
                    ['No; they are right-angled triangles.', false],
                    ['Yes; because each interior angle of the hexagon is 90°.', false],
                ],
                'solution' => "Step 1: The central figure GHIJKL is a regular hexagon, so each interior angle is 120°.\nStep 2: Extending its sides forms linear pairs at each vertex, so each base angle of ΔAGH is 180° − 120° = 60°.\nStep 3: The third angle at A is 180° − (60° + 60°) = 60°.\nStep 4: Since all three angles are 60°, all six point triangles are equilateral.\nAnswer: Yes; all three angles of each point triangle measure 60°.",
            ],
            [
                'name' => '[Board S1] Q31. Determine whether an m × n rectangular grid can be tiled with 2 × 1 tiles in each case: (a) m even, n even; (b) m even, n odd; (c) m odd, n odd.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes; (b) Yes; (c) No (since m × n is odd).', true],
                    ['(a) Yes; (b) No; (c) No.', false],
                    ['(a) Yes; (b) Yes; (c) Yes.', false],
                    ['(a) No; (b) Yes; (c) No.', false],
                ],
                'solution' => "Step 1: (a) When m and n are both even, cover each column with vertical 2 × 1 tiles -> Tileable.\nStep 2: (b) When m is even and n is odd, each column still has an even number of squares (m), so vertical tiles cover every column -> Tileable.\nStep 3: (c) When both m and n are odd, m × n is odd, so 2 × 1 tiles (area 2) cannot cover it -> Not tileable.\nAnswer: (a) Yes; (b) Yes; (c) No.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Write the step-by-step ruler-and-compass construction for a line n parallel to a given line m passing through a point B outside m, and prove why m || n.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw transversal l through B meeting m at A; copy ∠CAD at B to get equal corresponding angle ∠FBE; join B and E to get line n || m.', true],
                    ['Draw a perpendicular from B to m and measure 5 cm.', false],
                    ['Draw two circles around A and B of different radii and join their centres.', false],
                    ['Bisect line m and draw an arc of 60° at A.', false],
                ],
                'solution' => "Step 1: Draw a transversal line l passing through B and intersecting line m at A.\nStep 2: With centre A and any radius, draw an arc cutting m at C and l at D.\nStep 3: With centre B and the same radius, draw an arc cutting l (above B) at F.\nStep 4: Measure chord CD with the compass and cut an arc from F with radius CD to locate E.\nStep 5: Draw line n through B and E. Since ΔACD ≅ ΔBFE (SSS), corresponding angles ∠CAD and ∠FBE are equal, so m || n.\nAnswer: Copy the corresponding angle at A onto B using equal-radius arcs and chord transfer; equal corresponding angles ensure m || n.",
            ],
            [
                'name' => '[Board S1] Q33. Given a line segment XY, prove step by step that if A and B are points such that AX = AY = BX = BY and AB intersects XY at O, then AB is the perpendicular bisector of XY.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['First prove ΔABX ≅ ΔABY (SSS) to get ∠XAO = ∠YAO; then prove ΔAOX ≅ ΔAOY (SAS) to get OX = OY and ∠AOX = ∠AOY = 90°.', true],
                    ['Prove ΔABX ≅ ΔAOY directly by RHS.', false],
                    ['Assume OX = OY without proof and use ASA.', false],
                    ['Show that AX + BX = XY.', false],
                ],
                'solution' => "Step 1: In ΔABX and ΔABY: AX = AY, BX = BY, and AB is common.\nStep 2: By SSS congruence, ΔABX ≅ ΔABY, so ∠XAB = ∠YAB (i.e., ∠XAO = ∠YAO).\nStep 3: In ΔAOX and ΔAOY: AX = AY, ∠XAO = ∠YAO, and AO is common.\nStep 4: By SAS congruence, ΔAOX ≅ ΔAOY, so OX = OY (O is midpoint) and ∠AOX = ∠AOY.\nStep 5: Since ∠AOX + ∠AOY = 180° (straight angle), ∠AOX = ∠AOY = 90°. Thus AB is the perpendicular bisector of XY.\nAnswer: Prove ΔABX ≅ ΔABY (SSS), then ΔAOX ≅ ΔAOY (SAS) to obtain OX = OY and ∠AOX = ∠AOY = 90°.",
            ],
            [
                'name' => '[Board S1] Q34. Explain how to construct (a) a 120° angle, (b) a 30° angle, and (c) a 15° angle using only an unmarked ruler and a compass.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Construct 60° on a straight line so its supplement is 120°; (b) Bisect 60° to get 30°; (c) Bisect 30° to get 15°.', true],
                    ['(a) Bisect 180°; (b) Bisect 90°; (c) Bisect 45°.', false],
                    ['(a) Draw a square; (b) Draw a pentagon; (c) Draw a hexagon.', false],
                    ['(a) Bisect 240°; (b) Take one-third of 90°; (c) Use a protractor.', false],
                ],
                'solution' => "Step 1: Draw a straight line and construct a 60° angle at point A using an equilateral triangle arc.\nStep 2: The supplementary angle on the other side of the ray measures 180° − 60° = 120°.\nStep 3: Bisect the 60° angle using equal-radius arcs from its two arms to obtain a 30° angle.\nStep 4: Bisect the 30° angle in the same way to obtain a 15° angle.\nAnswer: (a) Supplement of 60° gives 120°; (b) Bisect 60° for 30°; (c) Bisect 30° for 15°.",
            ],
            [
                'name' => '[Board S1] Q35. Using the checkerboard (black-and-white) colouring method on a 5 × 3 grid (8 white and 7 black squares), explain why removing a black square makes it non-tileable by 2 × 1 tiles, and state whether removing a white square makes it tileable or not.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Removing a black square leaves 8 white and 6 black squares (unequal, so NOT tileable); removing a corner white square leaves 7 white and 7 black squares (and can be tiled).', true],
                    ['Removing either a black or a white square makes it non-tileable.', false],
                    ['Removing a black square leaves 7 white and 7 black squares (tileable).', false],
                    ['Removing a white square leaves 8 black and 6 white squares (non-tileable).', false],
                ],
                'solution' => "Step 1: Colour the 5 × 3 grid like a chessboard so adjacent squares have opposite colours (8 white, 7 black).\nStep 2: Every 2 × 1 tile covers 1 white and 1 black square, so any tileable region must have equal numbers of white and black squares.\nStep 3: Removing a black square leaves 8 white and 6 black squares (8 ≠ 6), so it can NEVER be tiled.\nStep 4: Removing a corner white square leaves 7 white and 7 black squares, and the remaining 14 squares can be tiled with seven 2 × 1 tiles.\nAnswer: Removing a black square leaves 8 white and 6 black (not tileable); removing a corner white square leaves 7 white and 7 black (tileable).",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study (Arch Designs): Architects draw a symmetrical Trefoil Arch on paper using a base segment AD and support segments AB and CD. What geometric conditions must hold for symmetry, and how are AB and CD constructed?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['AB = CD and ∠BAD = ∠CDA; construct equal angles at A and D by copying the angle, then mark B and C at equal distances from A and D.', true],
                    ['AB ≠ CD and ∠BAD = 90°.', false],
                    ['AD = AB + CD and ∠BAD + ∠CDA = 90°.', false],
                    ['B and C must coincide at the midpoint of AD.', false],
                ],
                'solution' => "Step 1: For the trefoil arch to be symmetrical, the two slanting support segments must have equal length (AB = CD) and make equal angles with the base (∠BAD = ∠CDA).\nStep 2: Construct an angle at A, copy the exact same angle at D, and use a compass to mark B and C such that AB = CD.\nAnswer: AB = CD and ∠BAD = ∠CDA; copy the angle at A to D and mark equal lengths AB = CD.",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Perpendicular from an External Point): A student has a line l and a point P outside l, and wants to construct a perpendicular to l passing through P using only a ruler and compass. How can the perpendicular bisector method be used?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Draw an arc centred at P cutting line l at two points X and Y (so PX = PY), then construct the perpendicular bisector of XY, which passes through P.', true],
                    ['Draw a circle centred at any point on l and join it to P.', false],
                    ['Draw a line parallel to l through P.', false],
                    ['Mark any two random points on l and join them to P.', false],
                ],
                'solution' => "Step 1: With centre P and a sufficiently large radius, draw an arc intersecting line l at two distinct points X and Y.\nStep 2: Since PX = PY, P is equidistant from X and Y, so P lies on the perpendicular bisector of XY.\nStep 3: Draw equal-radius arcs from X and Y on the other side of l to meet at Q, and join PQ.\nStep 4: Line PQ is perpendicular to l and passes through P.\nAnswer: Draw an arc from P cutting l at X and Y, then construct the perpendicular bisector of XY.",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Tiling the Plane): In a geometry exhibition, visitors are shown floor tilings made of equilateral triangles, squares, regular hexagons, and an Escher bird tiling. Why can equilateral triangles, squares, and regular hexagons each tile the plane alone, whereas regular pentagons cannot?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Because 60°, 90°, and 120° each divide 360° evenly (6, 4, and 3 tiles meet at a vertex), whereas a regular pentagon’s 108° angle does not divide 360°.', true],
                    ['Because pentagons have an odd number of sides.', false],
                    ['Because 108° is greater than 360°.', false],
                    ['Because only 4-sided shapes can tile the plane.', false],
                ],
                'solution' => "Step 1: For identical regular polygons to meet at a vertex without gaps or overlaps, their interior angles must add up to 360°.\nStep 2: Equilateral triangle: 6 × 60° = 360°; Square: 4 × 90° = 360°; Regular hexagon: 3 × 120° = 360°.\nStep 3: Regular pentagon has interior angle 108°, and 3 × 108° = 324° (leaves a 36° gap) while 4 × 108° = 432° (overlaps).\nAnswer: 60°, 90°, and 120° divide 360° evenly, whereas 108° does not.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Constructions and Tilings, Board Set-1',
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
