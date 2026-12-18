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

class Class7MathsPart2Chapter6ConstructionsAndTilingsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. If P is a point on the perpendicular bisector of segment XY, and PX = 8.5 cm, what is PY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8.5 cm', true],
                    ['4.25 cm', false],
                    ['17 cm', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: Every point on the perpendicular bisector of XY is equidistant from X and Y.\nStep 2: Therefore PY = PX = 8.5 cm.\nAnswer: 8.5 cm",
            ],
            [
                'name' => '[Board S5] Q2. In ΔABX and ΔABY where AX = AY and BX = BY, which angle equals ∠XAB?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠YAB', true],
                    ['∠ABX', false],
                    ['∠AXB', false],
                    ['∠XYA', false],
                ],
                'solution' => "Step 1: By SSS congruence, ΔABX ≅ ΔABY.\nStep 2: Corresponding angles give ∠XAB = ∠YAB.\nAnswer: ∠YAB",
            ],
            [
                'name' => '[Board S5] Q3. Which of the following CANNOT be constructed using only an unmarked ruler and a compass?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A 65.5° angle', true],
                    ['A 90° angle', false],
                    ['A 60° angle', false],
                    ['A 15° angle', false],
                ],
                'solution' => "Step 1: 90°, 60°, and 15° are standard ruler-and-compass constructions.\nStep 2: 65.5° cannot be constructed with ruler and compass.\nAnswer: A 65.5° angle",
            ],
            [
                'name' => '[Board S5] Q4. What angle is formed by bisecting a 15° angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7.5°', true],
                    ['5°', false],
                    ['10°', false],
                    ['30°', false],
                ],
                'solution' => "Step 1: 15° ÷ 2 = 7.5°.\nAnswer: 7.5°",
            ],
            [
                'name' => '[Board S5] Q5. When bisecting ∠XOY using OA = OB and equal arcs from A and B meeting at C, which congruence rule proves ΔOBC ≅ ΔOAC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS congruence', true],
                    ['ASA congruence', false],
                    ['RHS congruence', false],
                    ['AAS congruence', false],
                ],
                'solution' => "Step 1: OB = OA, BC = AC, and OC is common.\nStep 2: All three sides match, so ΔOBC ≅ ΔOAC by SSS congruence.\nAnswer: SSS congruence",
            ],
            [
                'name' => '[Board S5] Q6. Which pair of lines is constructed when you copy a corresponding angle along a transversal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallel lines', true],
                    ['Perpendicular lines', false],
                    ['Intersecting lines at 45°', false],
                    ['Coincident lines', false],
                ],
                'solution' => "Step 1: Equal corresponding angles along a transversal guarantee that the two lines are parallel.\nAnswer: Parallel lines",
            ],
            [
                'name' => '[Board S5] Q7. In the 6-pointed star (Page 19), what polygon lies at the centre inside the 6 points?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A regular hexagon', true],
                    ['A regular pentagon', false],
                    ['A square', false],
                    ['An octagon', false],
                ],
                'solution' => "Step 1: The central region GHIJKL of the 6-pointed star is a regular hexagon.\nAnswer: A regular hexagon",
            ],
            [
                'name' => '[Board S5] Q8. How many equilateral triangles meet at the centre O of a regular hexagon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['4', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Six congruent equilateral triangles meet at centre O (6 × 60° = 360°).\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q9. If five angles around a point measure 60°, 80°, 70°, 50°, and 40°, what is the sixth angle that completes the circle around the point?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['50°', false],
                    ['70°', false],
                    ['80°', false],
                ],
                'solution' => "Step 1: Sum of five angles = 60° + 80° + 70° + 50° + 40° = 300°.\nStep 2: Sixth angle = 360° − 300° = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S5] Q10. To drop a perpendicular from an external point P to a line l, we first draw an arc from P cutting l at X and Y. What is true about PX and PY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['PX = PY', true],
                    ['PX = 2PY', false],
                    ['PX + PY = 90°', false],
                    ['PX is parallel to PY', false],
                ],
                'solution' => "Step 1: X and Y lie on the same circular arc centred at P, so PX = PY (both equal the radius).\nAnswer: PX = PY",
            ],
            [
                'name' => '[Board S5] Q11. Which country did Tangram puzzles originate in?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['China', true],
                    ['India', false],
                    ['Greece', false],
                    ['Netherlands', false],
                ],
                'solution' => "Step 1: As stated in Section 6.2, tangrams are puzzles that originated in China.\nAnswer: China",
            ],
            [
                'name' => '[Board S5] Q12. A standard tangram square is divided into 7 pieces. How many of these 7 pieces are triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['3', false],
                    ['6', false],
                ],
                'solution' => "Step 1: A tangram has 2 large triangles, 1 medium triangle, and 2 small triangles = 5 triangles (plus 1 square and 1 parallelogram).\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q13. Which of the following grids is NOT tileable with 2 × 1 tiles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11 × 13', true],
                    ['4 × 9', false],
                    ['7 × 6', false],
                    ['8 × 8', false],
                ],
                'solution' => "Step 1: 11 × 13 = 143 unit squares (odd), whereas 4 × 9 = 36, 7 × 6 = 42, and 8 × 8 = 64 are all even with at least one even dimension.\nAnswer: 11 × 13",
            ],
            [
                'name' => '[Board S5] Q14. A 4 × 4 grid has 16 unit squares. How many 2 × 1 tiles are needed to tile it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['16', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 16 ÷ 2 = 8 tiles.\nAnswer: 8",
            ],
            [
                'name' => '[Board S5] Q15. On a chessboard-coloured grid, every 2 × 1 tile covers:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 black square and 1 white square', true],
                    ['2 black squares only', false],
                    ['2 white squares only', false],
                    ['3 squares', false],
                ],
                'solution' => "Step 1: Adjacent squares on a chessboard have opposite colours, so any 2 × 1 tile covers 1 black and 1 white square.\nAnswer: 1 black square and 1 white square",
            ],
            [
                'name' => '[Board S5] Q16. How many regular polygons can tile the entire plane on their own?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 (equilateral triangle, square, regular hexagon)', true],
                    ['2 (square and regular hexagon only)', false],
                    ['4 (including regular pentagon)', false],
                    ['Infinitely many', false],
                ],
                'solution' => "Step 1: Only 60°, 90°, and 120° divide 360° evenly among interior angles of regular polygons.\nStep 2: Thus there are 3 such regular polygons.\nAnswer: 3 (equilateral triangle, square, regular hexagon)",
            ],
            [
                'name' => '[Board S5] Q17. What is the main advantage of hexagonal cells in beehives?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They tile the plane with no gaps, wasting no space.', true],
                    ['They leave large gaps for air.', false],
                    ['They are easier to roll than circles.', false],
                    ['Each cell has 8 walls.', false],
                ],
                'solution' => "Step 1: Hexagonal cells tile the surface completely without any wasted space.\nAnswer: They tile the plane with no gaps, wasting no space.",
            ],
            [
                'name' => '[Board S5] Q18. If a shape covers a region with overlaps between adjacent copies, is it called a tiling?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, a tiling must have no gaps and no overlaps.', true],
                    ['Yes, overlaps are allowed in tilings.', false],
                    ['Yes, as long as there are no gaps.', false],
                    ['Only for triangles.', false],
                ],
                'solution' => "Step 1: By definition, tiling requires covering a region without gaps AND without overlaps.\nAnswer: No, a tiling must have no gaps and no overlaps.",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): An angle of 45° can be constructed using only an unmarked ruler and a compass. Reason (R): We can construct a 90° angle via perpendicular bisection and then bisect it.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 90° ÷ 2 = 45°, and both 90° construction and angle bisection use only ruler and compass.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): A 6 × 6 grid with two opposite corners removed cannot be tiled with 2 × 1 tiles. Reason (R): Opposite corners of a 6 × 6 chessboard have the same colour, leaving 16 squares of one colour and 18 of the other.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: A 6 × 6 chessboard has 18 white and 18 black squares.\nStep 2: Two opposite corners have the same colour, so removing them leaves 16 of one colour and 18 of the other.\nStep 3: Every 2 × 1 tile needs 1 of each colour, so tiling is impossible.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Why must the two arcs from X and Y (for one intersection point on the perpendicular bisector of XY) have the same radius?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because only when both radii are equal is the intersection point A at the same distance from X and Y (AX = AY).', true],
                    ['Because otherwise the arcs will be straight lines.', false],
                    ['Because the ruler requires equal radii.', false],
                    ['Because XY must equal the radius.', false],
                ],
                'solution' => "Step 1: A point lies on the perpendicular bisector of XY if and only if it is equidistant from X and Y.\nStep 2: Using the same radius from X and Y guarantees AX = AY.\nAnswer: Equal radii ensure AX = AY, placing A on the perpendicular bisector.",
            ],
            [
                'name' => '[Board S5] Q22. How many degrees does each angle measure when a 180° straight angle is divided into 4 equal parts using perpendicular bisection and angle bisection?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45°', true],
                    ['60°', false],
                    ['30°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: Bisecting 180° gives two 90° angles.\nStep 2: Bisecting each 90° angle gives four 45° angles (180° ÷ 4 = 45°).\nAnswer: 45°",
            ],
            [
                'name' => '[Board S5] Q23. In Fig. 6.12 (regular hexagon ABCDEF with centre O), if AB = 4 cm, find the area-forming side length of each of the 6 equilateral triangles and the angle ∠ABC.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Each equilateral triangle has side 4 cm; ∠ABC = 120°.', true],
                    ['Each equilateral triangle has side 2 cm; ∠ABC = 60°.', false],
                    ['Each equilateral triangle has side 4 cm; ∠ABC = 90°.', false],
                    ['Each equilateral triangle has side 8 cm; ∠ABC = 120°.', false],
                ],
                'solution' => "Step 1: Each of the 6 congruent equilateral triangles has side equal to the hexagon's side = 4 cm.\nStep 2: Interior angle ∠ABC = 60° + 60° = 120°.\nAnswer: Each equilateral triangle has side 4 cm; ∠ABC = 120°.",
            ],
            [
                'name' => '[Board S5] Q24. Give an example of a 2-digit × 2-digit grid where one dimension is odd and one is even, state whether it is tileable by 2 × 1 tiles, and find the tile count.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['For example, 11 × 12: Yes, it is tileable using 66 tiles (6 horizontal tiles in each of the 11 rows).', true],
                    ['11 × 12 is not tileable because 11 is odd.', false],
                    ['11 × 13 is tileable using 71.5 tiles.', false],
                    ['10 × 12 has one odd dimension.', false],
                ],
                'solution' => "Step 1: Take an 11 × 12 grid (11 odd, 12 even).\nStep 2: Total squares = 11 × 12 = 132 (even).\nStep 3: Cover each of the 11 rows with 12 ÷ 2 = 6 horizontal 2 × 1 tiles, giving 11 × 6 = 66 tiles.\nAnswer: 11 × 12 is tileable using 66 tiles.",
            ],
            [
                'name' => '[Board S5] Q25. Why can a regular 7-gon (heptagon) NOT tile the plane on its own?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Its interior angle (~128.57°) does not divide 360° evenly, so copies cannot meet at a vertex without gaps or overlaps.', true],
                    ['Because 7 is an odd number.', false],
                    ['Because its interior angle is 60°.', false],
                    ['Because it has no straight sides.', false],
                ],
                'solution' => "Step 1: For a regular heptagon, 2 angles = ~257.14° (< 360°) and 3 angles = ~385.71° (> 360°).\nStep 2: Since its interior angle does not divide 360° evenly, it cannot tile the plane alone.\nAnswer: Its interior angle does not divide 360° evenly.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Describe how to construct a 150° angle using only an unmarked ruler and a compass.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Construct a 60° angle at O on a straight line (so its supplement is 120°), then bisect the 60° angle to get 30°; the remaining supplementary angle is 180° − 30° = 150°.', true],
                    ['Bisect a 90° angle and add 90°.', false],
                    ['Construct 60° and add 60°.', false],
                    ['Bisect 120° and add 45°.', false],
                ],
                'solution' => "Step 1: Draw a straight line and mark point O. Construct a 60° angle on the right side.\nStep 2: Bisect this 60° angle to obtain a 30° angle with the right-hand ray.\nStep 3: The angle formed with the left-hand ray is 180° − 30° = 150°.\nAnswer: Construct 60° on a straight line and bisect it to 30°; the supplement is 180° − 30° = 150°.",
            ],
            [
                'name' => '[Board S5] Q27. Explain why the construction of copying an angle ∠A onto vertex X works, naming the equal sides and congruence rule.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['AB = XY and AC = XZ (same compass arc radius), and BC = YZ (chord transferred by compass); hence ΔABC ≅ ΔXYZ by SSS, giving ∠A = ∠X.', true],
                    ['ΔABC ≅ ΔXYZ by ASA because we measure all angles.', false],
                    ['ΔABC ≅ ΔXYZ by RHS because ∠B = 90°.', false],
                    ['Only two sides are equal, so SAS is used.', false],
                ],
                'solution' => "Step 1: Draw an arc of radius r from A cutting the arms at B and C, so AB = AC = r.\nStep 2: Draw an arc of the same radius r from X cutting the new ray at Z, so XZ = r.\nStep 3: Transfer chord length BC from Z to Y, so YZ = BC and XY = r.\nStep 4: By SSS congruence, ΔABC ≅ ΔXYZ, so ∠A = ∠X.\nAnswer: AB = XY, AC = XZ, and BC = YZ give ΔABC ≅ ΔXYZ by SSS, so ∠A = ∠X.",
            ],
            [
                'name' => '[Board S5] Q28. Around a point O, four angles measure 110°, 85°, 75°, and 40°. Find the gap angle and state whether a 50° angle or a 65° angle will fit.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Gap angle = 50°; 50° fits exactly, while 65° does not fit.', true],
                    ['Gap angle = 65°; 65° fits exactly.', false],
                    ['Gap angle = 40°; neither fits.', false],
                    ['Gap angle = 50°; both 50° and 65° fit.', false],
                ],
                'solution' => "Step 1: Sum of the four angles = 110° + 85° + 75° + 40° = 310°.\nStep 2: Gap angle = 360° − 310° = 50°.\nStep 3: 50° fits the 50° gap exactly, whereas 65° > 50° will overlap.\nAnswer: Gap angle = 50°; 50° fits, 65° does not.",
            ],
            [
                'name' => '[Board S5] Q29. A 5 × 5 grid has 25 unit squares. Can it be tiled with 2 × 1 tiles? If one corner square is removed (leaving 24 squares), can THAT 24-square region be tiled with 2 × 1 tiles?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 × 5 (25 squares) cannot be tiled; with 1 corner removed (24 squares: 12 white, 12 black), it CAN be tiled using twelve 2 × 1 tiles.', true],
                    ['Neither 25 nor 24 squares can be tiled.', false],
                    ['Both 25 and 24 squares can be tiled.', false],
                    ['25 squares can be tiled, but 24 squares cannot.', false],
                ],
                'solution' => "Step 1: 5 × 5 = 25 (odd), so it cannot be tiled by 2 × 1 tiles.\nStep 2: On a chessboard colouring, 5 × 5 has 13 majority-colour (corners) and 12 minority-colour squares.\nStep 3: Removing 1 corner leaves 12 white and 12 black squares, which can be tiled cleanly (e.g., two 2 × 4 or 2 × 2 blocks and a 1 × 4 strip -> 12 tiles).\nAnswer: 5 × 5 cannot be tiled; removing 1 corner leaves 12 white and 12 black squares, which CAN be tiled.",
            ],
            [
                'name' => '[Board S5] Q30. Explain how to construct a perpendicular bisector of segment XY if you only have a rope and two pegs (Kātyāyana-Śulbasūtra method).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fix pegs at X and Y, fold a rope in half to mark its midpoint, fasten its ends to X and Y, pull the midpoint taut above (A) and below (B) XY, and join AB.', true],
                    ['Tie the rope to X and measure 90 cm.', false],
                    ['Stretch the rope only between X and Y.', false],
                    ['Use two ropes of completely different lengths.', false],
                ],
                'solution' => "Step 1: Fix pegs at X and Y. Make loops at both ends of a rope longer than XY, and fold it in half to mark the midpoint.\nStep 2: Fasten the loops to X and Y, pull the midpoint taut above XY (mark A) and below XY (mark B).\nStep 3: Since AX = AY and BX = BY, AB is the perpendicular bisector of XY.\nAnswer: Fasten folded rope ends to X and Y, pull midpoint taut to A and B, and join AB.",
            ],
            [
                'name' => '[Board S5] Q31. What are the two steps for constructing a 6-pointed star starting from a regular hexagon GHIJKL, and why are all 6 point triangles equilateral?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Extend all 6 sides of GHIJKL in both directions until adjacent extensions meet; each interior angle of GHIJKL is 120°, so each base angle of the outer triangles is 180° − 120° = 60°, making all 6 triangles equilateral.', true],
                    ['Draw 6 right angles on each side of the hexagon.', false],
                    ['Draw a pentagon and extend its sides.', false],
                    ['Each outer triangle has angles 90°, 45°, 45°.', false],
                ],
                'solution' => "Step 1: Construct regular hexagon GHIJKL.\nStep 2: Extend each side in both directions; adjacent extensions intersect at A, B, C, D, E, F.\nStep 3: Each interior angle of GHIJKL is 120°, so its supplementary exterior angle is 60°, giving base angles of 60° and third angle 60°.\nAnswer: Extend all 6 sides of GHIJKL; exterior 60° angles make all 6 point triangles equilateral.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Write a complete summary of the 5 key ruler-and-compass constructions learned in Chapter 6: (1) Perpendicular bisector, (2) 90° at a point on a line, (3) Angle bisector, (4) Copying an angle, (5) Parallel line through an external point.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All 5 rely on equal-radius compass arcs and triangle congruence (SSS and SAS): (1–2) equidistant points from endpoints; (3–4) equal radii + chord transfer (SSS); (5) copying corresponding angles along a transversal.', true],
                    ['All 5 require a protractor and marked scale.', false],
                    ['Only (1) uses a compass; (2)–(5) are drawn freehand.', false],
                    ['They rely on pentagons and 108° angles.', false],
                ],
                'solution' => "Step 1: Perpendicular bisector: draw two pairs of equal-radius arcs from X and Y to meet at A and B; join AB.\nStep 2: 90° at O on a line: mark OX = OY, draw one pair of equal arcs from X and Y to meet at A; join OA.\nStep 3: Angle bisector: mark OA = OB, draw equal arcs from A and B to C; join OC (SSS).\nStep 4: Copy an angle: draw equal arcs at A and X, transfer chord BC to YZ (SSS).\nStep 5: Parallel line: draw transversal l through B and A, and copy the corresponding angle at A onto B.\nAnswer: All 5 constructions use equal-radius arcs and SSS/SAS triangle congruence.",
            ],
            [
                'name' => '[Board S5] Q33. Prove that if an angle ∠A is copied to ∠X by marking AB = AC = XY = XZ and BC = YZ, then ∠A = ∠X. Also explain how this guarantees parallel lines when applied to a transversal.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['By SSS congruence, ΔABC ≅ ΔXYZ so ∠A = ∠X. When copied along a transversal l at points A and B, it produces equal corresponding angles, which guarantees the two lines are parallel.', true],
                    ['By ASA congruence, ΔABC ≅ ΔXYZ, which gives perpendicular lines.', false],
                    ['By RHS congruence, the lines are parallel.', false],
                    ['Equal chords always mean 90° angles.', false],
                ],
                'solution' => "Step 1: In ΔABC and ΔXYZ: AB = XY, AC = XZ (same compass radius), and BC = YZ (chord transferred by compass).\nStep 2: By SSS congruence, ΔABC ≅ ΔXYZ.\nStep 3: Corresponding parts of congruent triangles give ∠A = ∠X.\nStep 4: Placing A and B on a transversal l so that the copied angles are in corresponding positions makes corresponding angles equal.\nStep 5: Equal corresponding angles imply the two lines are parallel.\nAnswer: ΔABC ≅ ΔXYZ (SSS) gives ∠A = ∠X; equal corresponding angles along a transversal ensure parallel lines.",
            ],
            [
                'name' => '[Board S5] Q34. Explain the checkerboard colouring argument in detail: How do we colour a grid, what does a 2 × 1 tile cover, and how does this prove Fig. 6.14 (5 × 3 minus 1 black square) is non-tileable?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Colour adjacent unit squares alternately black and white; every 2 × 1 tile covers 1 black and 1 white square, requiring equal counts; Fig. 6.14 has 8 white and 6 black squares (unequal), so it is non-tileable.', true],
                    ['Colour all squares black; every tile covers 2 black squares.', false],
                    ['Colour rows alternatingly; every tile covers 2 squares of the same colour.', false],
                    ['Fig. 6.14 has 7 white and 7 black squares, so it is tileable.', false],
                ],
                'solution' => "Step 1: Colour the grid like a chessboard so every black square has only white neighbours and every white square has only black neighbours.\nStep 2: Any 2 × 1 tile covers two adjacent squares, so it must cover 1 black square and 1 white square.\nStep 3: Therefore, any region tiled by 2 × 1 tiles must have an equal number of black and white squares.\nStep 4: In Fig. 6.14 (5 × 3 grid minus 1 black square), there are 8 white squares and 6 black squares.\nStep 5: Since 8 ≠ 6, Fig. 6.14 can never be tiled by 2 × 1 tiles.\nAnswer: Chessboard colouring forces each 2 × 1 tile to cover 1B + 1W; 8W ≠ 6B proves tiling is impossible.",
            ],
            [
                'name' => '[Board S5] Q35. Compare tiling with a single regular polygon vs tiling with multiple shapes (or Escher-style shapes). Why do only 3 regular polygons tile the plane alone, while combinations like squares + octagons or hexagons + squares + triangles also work?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Alone, only 60°, 90°, and 120° divide 360° evenly (equilateral triangle, square, regular hexagon). With multiple shapes, different interior angles can still sum to 360° around each vertex (e.g., 135° + 135° + 90° = 360° or 120° + 90° + 90° + 60° = 360°).', true],
                    ['Because 360° only applies to single shapes.', false],
                    ['Because octagons alone sum to 360°.', false],
                    ['Because Escher used only circles.', false],
                ],
                'solution' => "Step 1: To tile the plane without gaps or overlaps, the angles meeting at every vertex must sum to 360°.\nStep 2: For a single regular polygon, its interior angle must divide 360°: only 60° (6 triangles), 90° (4 squares), and 120° (3 hexagons) work.\nStep 3: When combining different polygons, their angles can sum to 360° together (e.g., 2 octagons + 1 square: 135° + 135° + 90° = 360°; or 1 hexagon + 2 squares + 1 triangle: 120° + 90° + 90° + 60° = 360°).\nStep 4: Non-regular shapes (like Escher's animals or the 2023 monotile) also tile the plane when their edges and angles interlock to fill 360° at vertices.\nAnswer: Only 60°, 90°, 120° divide 360° alone; combinations and interlocking shapes work whenever vertex angles sum to 360°.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study (Geometric Art): A student creates the 8-petalled flower (Fig. 6.5) and the 4-petalled square flower (Page 10, Q6). What angles separate adjacent petals in each design?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['45° in the 8-petalled flower (360° ÷ 8) and 90° in the 4-petalled flower (360° ÷ 4).', true],
                    ['60° in the 8-petalled flower and 45° in the 4-petalled flower.', false],
                    ['30° in both designs.', false],
                    ['90° in the 8-petalled flower and 120° in the 4-petalled flower.', false],
                ],
                'solution' => "Step 1: In the 8-petalled flower, 8 equal sectors share 360° -> 360° ÷ 8 = 45°.\nStep 2: In the 4-petalled flower, 4 equal sectors share 360° -> 360° ÷ 4 = 90°.\nAnswer: 45° in the 8-petalled flower and 90° in the 4-petalled flower.",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Tangram Silhouettes): A student has the 7 tangram pieces (2 large triangles, 1 medium triangle, 2 small triangles, 1 square, 1 parallelogram) cut from a 10 cm × 10 cm square. If she rearranges all 7 pieces without gaps or overlaps to form a cat, a fish, or an arrow, what is the total area of each figure?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['100 cm² for every figure, because rearranging pieces without gaps or overlaps preserves total area.', true],
                    ['50 cm² because the shape changes.', false],
                    ['140 cm² for the fish and 100 cm² for the arrow.', false],
                    ['Cannot be determined without measuring each figure.', false],
                ],
                'solution' => "Step 1: Area of the original 10 cm × 10 cm square = 10 × 10 = 100 cm².\nStep 2: Rearranging all 7 pieces without gaps or overlaps does not change the sum of their areas.\nStep 3: Therefore every silhouette formed using all 7 pieces has area 100 cm².\nAnswer: 100 cm² for every figure.",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Pointed Arch Design): An architect draws a Pointed Arch using two equal supporting segments AB and AC meeting at apex A. If AB = AC = 8 cm, where are the midpoints marked, and why is a compass used to draw the arch?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Midpoints M and N are marked 4 cm from A on AB and AC (via perpendicular bisection), and compass arcs ensure both sides of the arch are smooth and symmetrical.', true],
                    ['Midpoints are marked 2 cm from A, and a ruler draws the curves.', false],
                    ['Only one segment needs a midpoint.', false],
                    ['A compass is used only to draw straight lines.', false],
                ],
                'solution' => "Step 1: Each 8 cm segment is bisected using a perpendicular bisector to locate its midpoint at 8 ÷ 2 = 4 cm from A.\nStep 2: Compass arcs of equal radii centred along the perpendicular bisectors of the half-segments produce smooth, symmetrical curves on both sides.\nAnswer: Midpoints are 4 cm from A (via bisection), and compass arcs ensure smooth symmetrical curves.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Constructions and Tilings, Board Set-5',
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
