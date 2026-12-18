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

class Class7MathsPart2Chapter6ConstructionsAndTilingsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. How many perpendicular bisectors can a given line segment XY have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Exactly one', true],
                    ['Two', false],
                    ['Infinitely many', false],
                    ['Zero', false],
                ],
                'solution' => "Step 1: A line segment XY has a single midpoint and a single direction perpendicular to it.\nStep 2: Therefore it has a unique (exactly one) perpendicular bisector.\nAnswer: Exactly one",
            ],
            [
                'name' => '[Board S3] Q2. If a point P satisfies PX = PY, where must P lie?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['On the perpendicular bisector of XY', true],
                    ['On the segment XY only', false],
                    ['Outside the perpendicular bisector', false],
                    ['At X or Y', false],
                ],
                'solution' => "Step 1: Every point equidistant from X and Y lies on the perpendicular bisector of XY.\nAnswer: On the perpendicular bisector of XY",
            ],
            [
                'name' => '[Board S3] Q3. In the proof of perpendicular bisector construction, after ΔABX ≅ ΔABY (SSS), which congruence condition proves ΔAOX ≅ ΔAOY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS congruence', true],
                    ['SSS congruence', false],
                    ['ASA congruence', false],
                    ['RHS congruence', false],
                ],
                'solution' => "Step 1: In ΔAOX and ΔAOY, AX = AY, ∠XAO = ∠YAO (from ΔABX ≅ ΔABY), and AO is common.\nStep 2: Two sides and the included angle are equal, so ΔAOX ≅ ΔAOY by SAS congruence.\nAnswer: SAS congruence",
            ],
            [
                'name' => '[Board S3] Q4. What is the angle between the supporting line XY and the line AB joining the centres of a symmetrical eye?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['180°', false],
                ],
                'solution' => "Step 1: AB is the perpendicular bisector of XY, so AB intersects XY at 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S3] Q5. Which of the following angles CANNOT be constructed using only an unmarked ruler and compass by bisecting 90° or 60° repeatedly?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['65.5°', true],
                    ['45°', false],
                    ['15°', false],
                    ['22.5°', false],
                ],
                'solution' => "Step 1: 45° = 90°/2, 22.5° = 45°/2, and 15° = 30°/2 are constructible.\nStep 2: 65.5° cannot be constructed by ruler and compass.\nAnswer: 65.5°",
            ],
            [
                'name' => '[Board S3] Q6. Which angle is formed on the other side of a straight line when you construct a 60° angle at a point on the line?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['30°', false],
                    ['90°', false],
                    ['150°', false],
                ],
                'solution' => "Step 1: Angles on a straight line add up to 180°.\nStep 2: 180° − 60° = 120°.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S3] Q7. If you bisect a 120° angle, what two angles do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Two 60° angles', true],
                    ['Two 45° angles', false],
                    ['Two 30° angles', false],
                    ['Two 90° angles', false],
                ],
                'solution' => "Step 1: 120° ÷ 2 = 60°.\nAnswer: Two 60° angles",
            ],
            [
                'name' => '[Board S3] Q8. In the 8-petalled figure (Fig. 6.5), how many pairs of perpendicular lines form the four main axes before bisecting?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 pair (2 perpendicular lines)', true],
                    ['4 pairs', false],
                    ['8 pairs', false],
                    ['3 pairs', false],
                ],
                'solution' => "Step 1: A horizontal line and its perpendicular bisector form 1 pair of perpendicular lines (4 quadrants of 90°).\nStep 2: Bisecting those 90° angles creates the 8 rays at 45°.\nAnswer: 1 pair (2 perpendicular lines)",
            ],
            [
                'name' => '[Board S3] Q9. To construct a line parallel to m through B, we draw a transversal l. What is the role of line l?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It provides an angle at A that can be copied as a corresponding angle at B.', true],
                    ['It must be perpendicular to m.', false],
                    ['It bisects m into two equal halves.', false],
                    ['It is parallel to m.', false],
                ],
                'solution' => "Step 1: Transversal l intersects m at A, forming an angle that we copy at B to create equal corresponding angles.\nAnswer: It provides an angle at A that can be copied as a corresponding angle at B.",
            ],
            [
                'name' => '[Board S3] Q10. Why do 6 congruent equilateral triangles fit around a single point O without gaps or overlaps?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because 6 × 60° = 360°.', true],
                    ['Because 6 × 90° = 540°.', false],
                    ['Because 6 × 45° = 270°.', false],
                    ['Because 6 × 120° = 720°.', false],
                ],
                'solution' => "Step 1: Each angle of an equilateral triangle is 60°.\nStep 2: Six of them around a point sum to 6 × 60° = 360°, which is a full angle.\nAnswer: Because 6 × 60° = 360°.",
            ],
            [
                'name' => '[Board S3] Q11. What is the sum of all 6 interior angles of a regular hexagon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['720°', true],
                    ['360°', false],
                    ['540°', false],
                    ['600°', false],
                ],
                'solution' => "Step 1: Each interior angle of a regular hexagon is 120°.\nStep 2: Sum of 6 interior angles = 6 × 120° = 720°.\nAnswer: 720°",
            ],
            [
                'name' => '[Board S3] Q12. Which ancient text specifically gives the rope construction of a perpendicular bisector (verse 1.2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kātyāyana-Śulbasūtra', true],
                    ['Līlāvatī', false],
                    ['Āryabhaṭīya', false],
                    ['Brāhmasphuṭasiddhānta', false],
                ],
                'solution' => "Step 1: The textbook cites Kātyāyana-Śulbasūtra 1.2 for the rope construction of the perpendicular bisector.\nAnswer: Kātyāyana-Śulbasūtra",
            ],
            [
                'name' => '[Board S3] Q13. In a Trefoil Arch (Fig. on p.14), if ∠BAD = 55° and AB = 4 cm, what must ∠CDA and CD be for symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠CDA = 55° and CD = 4 cm', true],
                    ['∠CDA = 35° and CD = 4 cm', false],
                    ['∠CDA = 55° and CD = 8 cm', false],
                    ['∠CDA = 125° and CD = 4 cm', false],
                ],
                'solution' => "Step 1: Symmetry of the trefoil arch requires AB = CD and ∠BAD = ∠CDA.\nStep 2: Hence ∠CDA = 55° and CD = 4 cm.\nAnswer: ∠CDA = 55° and CD = 4 cm",
            ],
            [
                'name' => '[Board S3] Q14. Which of the following grids IS tileable using 2 × 1 tiles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 × 9 grid', true],
                    ['3 × 5 grid', false],
                    ['5 × 7 grid', false],
                    ['9 × 11 grid', false],
                ],
                'solution' => "Step 1: A 6 × 9 grid has 6 rows (even) and 54 unit squares.\nStep 2: Each of the 9 columns can be covered by 3 vertical 2 × 1 tiles.\nStep 3: The other three grids have odd × odd = odd unit squares.\nAnswer: 6 × 9 grid",
            ],
            [
                'name' => '[Board S3] Q15. If a 6 × 6 grid is coloured like a chessboard (18 white, 18 black) and two white squares are removed, can it be tiled with 2 × 1 tiles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 16 white and 18 black squares remain (unequal).', true],
                    ['Yes, because 34 is an even number.', false],
                    ['Yes, using 17 tiles.', false],
                    ['Only if the two white squares are adjacent.', false],
                ],
                'solution' => "Step 1: Removing 2 white squares leaves 16 white and 18 black squares.\nStep 2: Every 2 × 1 tile covers 1 white and 1 black square, so equal numbers are required.\nStep 3: Since 16 ≠ 18, tiling is impossible.\nAnswer: No, because 16 white and 18 black squares remain (unequal).",
            ],
            [
                'name' => '[Board S3] Q16. How many equilateral triangles meet at each vertex when equilateral triangles tile the entire plane?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['3', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Each angle of an equilateral triangle is 60°.\nStep 2: 360° ÷ 60° = 6 triangles meet at each vertex.\nAnswer: 6",
            ],
            [
                'name' => '[Board S3] Q17. How many squares meet at each vertex in a standard square grid tiling of the plane?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['6', false],
                    ['2', false],
                ],
                'solution' => "Step 1: Each angle of a square is 90°.\nStep 2: 360° ÷ 90° = 4 squares meet at each vertex.\nAnswer: 4",
            ],
            [
                'name' => '[Board S3] Q18. Why does the textbook say '."'Tiling is still one of the most exciting and active areas of research in geometry'".'?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because mathematicians are still discovering new ways to tile the plane, such as the single-shape tiling found in 2023.', true],
                    ['Because squares were only discovered in 2023.', false],
                    ['Because bees recently stopped making hexagons.', false],
                    ['Because tangrams have 100 pieces.', false],
                ],
                'solution' => "Step 1: New tilings of the plane (like tiling (b) found in 2023) continue to be discovered by mathematicians.\nAnswer: Because mathematicians are still discovering new ways to tile the plane, such as the single-shape tiling found in 2023.",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): A 60° angle can be constructed using only an unmarked ruler and compass. Reason (R): Constructing an equilateral triangle gives three 60° angles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Drawing equal-radius arcs from A and B to meet at C forms equilateral ΔABC.\nStep 2: Every angle in an equilateral triangle is 60°.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): A 7 × 11 grid cannot be tiled with 2 × 1 domino tiles. Reason (R): Both 7 and 11 are odd, so the grid has 77 (an odd number) unit squares.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 7 × 11 = 77 unit squares, which is odd.\nStep 2: Each 2 × 1 tile covers 2 squares (even), so 77 squares can never be tiled.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. How can you draw eyes of different shapes (narrower or rounder) on the same supporting line XY?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Choose different pairs of centres (such as C and D) farther or closer along the perpendicular bisector AB so CX = CY = DX = DY.', true],
                    ['Move X and Y to different heights.', false],
                    ['Use different radii for the upper and lower arcs.', false],
                    ['Draw freehand without a compass.', false],
                ],
                'solution' => "Step 1: All centres equidistant from X and Y lie on the perpendicular bisector AB.\nStep 2: Choosing centres closer to XY produces rounder eyes, while choosing centres C and D farther from XY produces narrower eyes.\nAnswer: Choose different pairs of centres along the perpendicular bisector AB with CX = CY = DX = DY.",
            ],
            [
                'name' => '[Board S3] Q22. Around a point O, angles of 75°, 85°, 95°, and 45° are arranged. Find the remaining gap angle and state whether a 60° angle fits.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Gap angle = 60°; Yes, a 60° angle fits exactly.', true],
                    ['Gap angle = 50°; No, a 60° angle does not fit.', false],
                    ['Gap angle = 70°; Yes, it fits with 10° left.', false],
                    ['Gap angle = 45°; No, it does not fit.', false],
                ],
                'solution' => "Step 1: Sum = 75° + 85° + 95° + 45° = 300°.\nStep 2: Gap angle = 360° − 300° = 60°.\nStep 3: A 60° angle fits the 60° gap exactly.\nAnswer: Gap angle = 60°; Yes, a 60° angle fits exactly.",
            ],
            [
                'name' => '[Board S3] Q23. Can an 8 × 8 chessboard with two opposite white corners removed be tiled with 2 × 1 tiles? Justify.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No; 30 white and 32 black squares remain, and each 2 × 1 tile must cover 1 white and 1 black square.', true],
                    ['Yes; because 62 is even, 31 tiles will cover it.', false],
                    ['Yes; because 8 is even.', false],
                    ['No; because 62 is odd.', false],
                ],
                'solution' => "Step 1: An 8 × 8 chessboard has 32 white and 32 black squares.\nStep 2: Two opposite corners have the same colour (say white), so removing them leaves 30 white and 32 black squares.\nStep 3: Since 30 ≠ 32, it cannot be tiled by 2 × 1 tiles.\nAnswer: No; 30 white and 32 black squares remain (unequal).",
            ],
            [
                'name' => '[Board S3] Q24. Name two ways a regular hexagon can be constructed using a ruler and compass.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(1) Draw a circle of radius s and step off 6 chords of length s; (2) Construct 120° angles at consecutive vertices of side length s.', true],
                    ['(1) Draw a pentagon and add one side; (2) Draw a square and cut corners.', false],
                    ['(1) Bisect 90° six times; (2) Draw 4 parallel lines.', false],
                    ['Only by using a protractor.', false],
                ],
                'solution' => "Step 1: Method 1: Draw a circle of radius s and step off six equal chords of length s around the circumference.\nStep 2: Method 2: Construct 120° interior angles (using supplementary 60° angles) at each vertex with equal sides s.\nAnswer: Stepping off 6 radius-length chords on a circle, or constructing consecutive 120° angles of equal side length.",
            ],
            [
                'name' => '[Board S3] Q25. Explain how to construct a 75° angle using ruler-and-compass constructions of 60° and 30°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Construct 60° and an adjacent 30° (total 90°), then bisect the 30° angle to add 15° to 60°, giving 60° + 15° = 75°.', true],
                    ['Bisect a 120° angle.', false],
                    ['Add 45° and 45°.', false],
                    ['Construct 60° and bisect it twice.', false],
                ],
                'solution' => "Step 1: Construct 90° at O, and construct 60° inside it, leaving a 30° angle (90° − 60° = 30°).\nStep 2: Bisect that 30° angle to get 15°.\nStep 3: Then 60° + 15° = 75°.\nAnswer: Construct 90° and 60°, then bisect the remaining 30° to get 60° + 15° = 75°.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Describe how to construct a 135° angle using only an unmarked ruler and a compass.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['On a straight line at O, construct 90° (perpendicular bisector), then bisect one of the 90° angles to get 45°; the adjacent angle on the other side is 90° + 45° = 135°.', true],
                    ['Construct 60° and bisect it.', false],
                    ['Construct 120° and bisect it.', false],
                    ['Draw a regular hexagon.', false],
                ],
                'solution' => "Step 1: Draw a straight line and mark O. Construct a perpendicular OA (90° on both sides).\nStep 2: Bisect the right-hand 90° angle to get 45°.\nStep 3: The angle formed with the left-hand ray is 90° + 45° = 135° (also 180° − 45° = 135°).\nAnswer: Construct 90° at O and bisect one 90° quadrant to get 45°; 90° + 45° = 135°.",
            ],
            [
                'name' => '[Board S3] Q27. In Fig. 6.6 (repeating wedge units in alternating orientations), explain why copying an angle is essential to construct the pattern accurately.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because every repeating unit must have both the same arm lengths (ensured by compass) and the exact same angle between its arms in both orientations.', true],
                    ['Because the units must have different angles each time.', false],
                    ['Because a compass cannot copy lengths.', false],
                    ['Because the units must form a 90° square.', false],
                ],
                'solution' => "Step 1: The pattern in Fig. 6.6 is made of identical wedge units placed in alternating orientations.\nStep 2: A compass copies the arm lengths, and the angle-copying construction (using SSS congruence) ensures the angle between the arms is identical in every copy.\nAnswer: All units must have equal arm lengths and the exact same angle between the arms in both orientations.",
            ],
            [
                'name' => '[Board S3] Q28. Using the Kātyāyana-Śulbasūtra rope method, how could you construct a 90° angle at a given point O on a straight line drawn on the ground?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mark pegs X and Y on the line at equal rope-distances from O; fasten ends of a folded rope to X and Y and pull its midpoint taut to A; OA is at 90° to the line.', true],
                    ['Tie the rope to O and walk in a circle.', false],
                    ['Stretch a rope parallel to the line.', false],
                    ['Use three ropes of unequal lengths.', false],
                ],
                'solution' => "Step 1: From O, use a fixed rope length to mark X and Y on opposite sides of O so OX = OY.\nStep 2: Fasten the ends of a folded rope to pegs at X and Y, and pull its midpoint taut to mark A.\nStep 3: Since AX = AY and OX = OY, ΔAOX ≅ ΔAOY (SSS), so ∠AOX = ∠AOY = 90°.\nAnswer: Mark OX = OY on the line, fasten a folded rope to X and Y, pull midpoint to A, and join OA.",
            ],
            [
                'name' => '[Board S3] Q29. Prove that if a regular hexagon ABCDEF is divided into 6 triangles from its centre O, all 6 triangles are congruent equilateral triangles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each central angle is 360° ÷ 6 = 60°, and each interior angle is 120° (bisected by symmetry into 60° each), so every triangle has angles 60°, 60°, 60° and equal sides.', true],
                    ['Each triangle has a 90° angle at O.', false],
                    ['Only opposite pairs of triangles are congruent.', false],
                    ['Each central angle is 72°.', false],
                ],
                'solution' => "Step 1: By symmetry of the regular hexagon, all 6 radii OA, OB, OC, OD, OE, OF are equal and all 6 central angles are 360° ÷ 6 = 60°.\nStep 2: Each triangle (e.g., ΔOAB) is isosceles with OA = OB and vertex angle 60°.\nStep 3: The base angles are (180° − 60°) ÷ 2 = 60° each, so all 6 triangles are equilateral and congruent (SSS).\nAnswer: Central angles are 60° and radii are equal, making all 6 triangles equilateral and congruent.",
            ],
            [
                'name' => '[Board S3] Q30. Check if the following grids can be tiled by 2 × 1 tiles and find the number of tiles needed where possible: (a) 6 × 8, (b) 5 × 8, (c) 5 × 9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes, 24 tiles; (b) Yes, 20 tiles; (c) No (45 is odd).', true],
                    ['(a) Yes, 48 tiles; (b) No; (c) No.', false],
                    ['(a) Yes, 24 tiles; (b) No; (c) Yes, 22 tiles.', false],
                    ['All three are tileable.', false],
                ],
                'solution' => "Step 1: (a) 6 × 8 = 48 squares -> 48 ÷ 2 = 24 tiles.\nStep 2: (b) 5 × 8 = 40 squares (8 is even, so 4 vertical tiles per column? No, 8 columns × 5 rows -> cover each of the 5 rows with 4 horizontal tiles) -> 40 ÷ 2 = 20 tiles.\nStep 3: (c) 5 × 9 = 45 squares (odd) -> Not tileable.\nAnswer: (a) Yes, 24 tiles; (b) Yes, 20 tiles; (c) No.",
            ],
            [
                'name' => '[Board S3] Q31. Why can a regular octagon (interior angle 135°) NOT tile the plane by itself?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because 135° does not divide 360° evenly (2 × 135° = 270° leaves a 90° gap, while 3 × 135° = 405° overlaps).', true],
                    ['Because an octagon has 8 sides.', false],
                    ['Because 135° is less than 90°.', false],
                    ['Because 360° ÷ 135° = 3.', false],
                ],
                'solution' => "Step 1: For a regular polygon to tile the plane alone, its interior angle must divide 360° without remainder.\nStep 2: 2 × 135° = 270° (90° gap) and 3 × 135° = 405° (> 360°, overlap).\nStep 3: Note that regular octagons can tile the plane only if combined with squares (to fill the 90° gap).\nAnswer: 135° does not divide 360° evenly.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Explain the complete construction and congruence proof for bisecting any given angle ∠XOY using only an unmarked ruler and a compass.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mark A on OY and B on OX with OA = OB; draw equal-radius arcs from A and B meeting at C; join OC. By SSS (OB=OA, BC=AC, OC common), ΔOBC ≅ ΔOAC, so ∠BOC = ∠AOC.', true],
                    ['Draw a circle at O and mark 60°.', false],
                    ['Draw a perpendicular to OX at B and to OY at A.', false],
                    ['Measure ∠XOY with a protractor and divide by 2.', false],
                ],
                'solution' => "Step 1: With centre O and any radius, draw an arc cutting OY at A and OX at B so OA = OB.\nStep 2: With centres A and B and a sufficiently large equal radius, draw arcs intersecting at C inside ∠XOY.\nStep 3: Join OC.\nStep 4: Proof: In ΔOBC and ΔOAC, OB = OA (step 1), BC = AC (step 2), and OC = OC (common).\nStep 5: By SSS congruence, ΔOBC ≅ ΔOAC, hence ∠BOC = ∠AOC, proving OC bisects ∠XOY.\nAnswer: Mark OA = OB, draw equal arcs from A and B to C, and prove ΔOBC ≅ ΔOAC by SSS.",
            ],
            [
                'name' => '[Board S3] Q33. Given a line l and an external point P, describe the ruler-and-compass construction to drop a perpendicular from P to l, and justify why it is perpendicular.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw an arc from P cutting l at X and Y (PX = PY); draw equal-radius arcs from X and Y on the other side of l meeting at Q (QX = QY); join PQ. Since P and Q are equidistant from X and Y, PQ is the perpendicular bisector of XY.', true],
                    ['Draw a line parallel to l through P.', false],
                    ['Pick any point M on l and join PM.', false],
                    ['Construct a 60° angle at P.', false],
                ],
                'solution' => "Step 1: With centre P and a radius greater than the distance from P to l, draw an arc cutting line l at two points X and Y.\nStep 2: Thus PX = PY.\nStep 3: With centres X and Y and equal radius, draw arcs on the side of l opposite to P, intersecting at Q (so QX = QY).\nStep 4: Join PQ.\nStep 5: Both P and Q are equidistant from X and Y, so PQ is the perpendicular bisector of XY and therefore perpendicular to l.\nAnswer: Cut l at X, Y from P, draw equal arcs from X, Y to Q, and join PQ (perpendicular bisector of XY).",
            ],
            [
                'name' => '[Board S3] Q34. Explain how to construct an ‘Inflexed Arc’ (Fig. 1(a) on p.19) or a ‘Pointed Arch’ (Fig. 6.11) using supporting lines and compass arcs.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw two symmetrical supporting segments meeting at the apex, bisect each segment to find its midpoint, and draw outward/inward compass arcs on each half-segment to form the smooth S-curved or pointed arch.', true],
                    ['Draw a rectangle and erase the top.', false],
                    ['Draw only one semicircle.', false],
                    ['Use three triangles of different sizes.', false],
                ],
                'solution' => "Step 1: Draw two equal-length supporting segments meeting symmetrically at the top apex.\nStep 2: Use the perpendicular bisector construction to locate the exact midpoint of each supporting segment.\nStep 3: For a pointed arch, draw arcs from centres on the perpendicular bisectors of each segment; for an inflexed (ogee/wavy) arch, draw one concave arc on the lower half and one convex arc on the upper half of each segment.\nStep 4: Trace the arch boundary cleanly.\nAnswer: Use two equal supporting segments, find their midpoints by bisection, and draw symmetrical compass arcs on the halves.",
            ],
            [
                'name' => '[Board S3] Q35. State the general strategy for tiling an m × n grid with 2 × 1 tiles when (a) both m and n are even, and (b) one of m, n is even and the other is odd. Why does the strategy fail when both are odd?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['If m is even (whether n is even or odd), cover each of the n columns with m/2 vertical 2 × 1 tiles. When both m and n are odd, m × n is odd, which cannot be covered by 2-square tiles.', true],
                    ['Always use horizontal tiles in every column.', false],
                    ['When one is odd, leave the last column empty.', false],
                    ['Both odd grids can be tiled if m + n is even.', false],
                ],
                'solution' => "Step 1: If m (number of rows) is even, each column has m squares (an even number), so it can be filled completely using m ÷ 2 vertical 2 × 1 tiles.\nStep 2: Repeating this across all n columns tiles the entire m × n grid whether n is even or odd.\nStep 3: (If n is even and m is odd, fill each of the m rows with n ÷ 2 horizontal tiles.)\nStep 4: When both m and n are odd, total squares m × n is odd; since each 2 × 1 tile covers 2 squares, any tiled region must have an even area, so tiling is impossible.\nAnswer: Tile along the even dimension using m/2 vertical (or n/2 horizontal) tiles; fails when both are odd because m × n is odd.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study (Perpendicular Bisector Exploration): A student constructs two points A (above XY) with radius 5 cm and C (above XY) with radius 7 cm from both X and Y (where XY = 6 cm). Will line AC be the perpendicular bisector of XY?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Yes; both A and C are equidistant from X and Y (AX = AY = 5 cm, CX = CY = 7 cm), so both lie on the unique perpendicular bisector of XY.', true],
                    ['No; one point must be below XY.', false],
                    ['No; both points must use the same 5 cm radius.', false],
                    ['No; 5 cm is too short because 5 + 5 < 6.', false],
                ],
                'solution' => "Step 1: Check if arcs meet: 5 + 5 = 10 > 6 cm and 7 + 7 = 14 > 6 cm, so both pairs of arcs intersect.\nStep 2: A is equidistant from X and Y (5 cm each), and C is equidistant from X and Y (7 cm each).\nStep 3: Both A and C lie on the unique perpendicular bisector of XY, so line AC IS the perpendicular bisector of XY.\nAnswer: Yes; both A and C are equidistant from X and Y, so AC is the perpendicular bisector.",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Gap Angle Puzzle): Around a vertex O, tiles with angles 40°, 60°, 50°, 30°, 40°, and 90° are placed without overlapping. What is the remaining gap angle, and which two angles from {25°, 50°, 70°} could fit into the gap?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Gap = 50°; 50° fits exactly, and 25° fits (leaving 25°), whereas 70° does not fit.', true],
                    ['Gap = 70°; all three fit.', false],
                    ['Gap = 50°; only 70° fits.', false],
                    ['Gap = 40°; only 25° fits.', false],
                ],
                'solution' => "Step 1: Sum = 40° + 60° + 50° + 30° + 40° + 90° = 310°.\nStep 2: Remaining gap = 360° − 310° = 50°.\nStep 3: Angles ≤ 50° can fit without overlapping: 50° fits exactly and 25° fits, while 70° > 50° does not fit.\nAnswer: Gap = 50°; 50° and 25° can fit, 70° cannot.",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Checkerboard Proof): Why does colouring a plain grid black and white like a chessboard help prove that Fig. 6.13 (a 5 × 3 grid missing its top-middle square) cannot be tiled with 2 × 1 tiles?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Because every 2 × 1 tile covers 1 black and 1 white square, requiring equal counts, whereas Fig. 6.14 has 8 white and 6 black squares.', true],
                    ['Because black squares cannot touch white squares.', false],
                    ['Because 14 is an odd number.', false],
                    ['Because 2 × 1 tiles are always black.', false],
                ],
                'solution' => "Step 1: Colouring adjacent squares alternately black and white ensures every 2 × 1 tile covers 1 black and 1 white square.\nStep 2: Thus any tileable region must have an equal number of black and white squares.\nStep 3: In Fig. 6.14, there are 8 white and 6 black squares (8 ≠ 6), proving immediately that no tiling exists.\nAnswer: Every 2 × 1 tile covers 1 black and 1 white square, but Fig. 6.14 has 8 white and 6 black squares.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Constructions and Tilings, Board Set-3',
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
