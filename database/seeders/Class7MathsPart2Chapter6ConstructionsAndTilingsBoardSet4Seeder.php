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

class Class7MathsPart2Chapter6ConstructionsAndTilingsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. When constructing the perpendicular bisector of a 10 cm segment XY using a compass, what is the minimum radius required so the two arcs from X and Y intersect?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['More than 5 cm (half of XY)', true],
                    ['Exactly 4 cm', false],
                    ['Exactly 2.5 cm', false],
                    ['Less than 5 cm', false],
                ],
                'solution' => "Step 1: Half of 10 cm is 5 cm.\nStep 2: If the radius is ≤ 5 cm, the arcs from X and Y will either not meet or only touch at the midpoint.\nStep 3: Thus the radius must be strictly greater than 5 cm.\nAnswer: More than 5 cm (half of XY)",
            ],
            [
                'name' => '[Board S4] Q2. If AB is the perpendicular bisector of XY intersecting XY at O, and XY = 14 cm, what is the length of OX?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['28 cm', false],
                    ['3.5 cm', false],
                ],
                'solution' => "Step 1: The perpendicular bisector passes through the midpoint O of XY.\nStep 2: OX = OY = 14 ÷ 2 = 7 cm.\nAnswer: 7 cm",
            ],
            [
                'name' => '[Board S4] Q3. In the construction of a 90° angle at point O on a line, why do we only need ONE pair of intersecting arcs (above the line) instead of two?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because O is already a known point on the perpendicular bisector.', true],
                    ['Because a 90° angle only needs one line.', false],
                    ['Because arcs below the line do not exist.', false],
                    ['Because O is at the end of the line.', false],
                ],
                'solution' => "Step 1: Two points are enough to draw a straight line.\nStep 2: Since we already have O as the midpoint of XY, we only need one more point A equidistant from X and Y.\nAnswer: Because O is already a known point on the perpendicular bisector.",
            ],
            [
                'name' => '[Board S4] Q4. What does the Sanskrit word Vedāṅga literally mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Limbs of the Vedas', true],
                    ['Book of numbers', false],
                    ['Geometry of stars', false],
                    ['Sacred circles', false],
                ],
                'solution' => "Step 1: As noted on page 6 of the chapter, 'Vedāṅga' literally means 'limbs of the Vedas'.\nAnswer: Limbs of the Vedas",
            ],
            [
                'name' => '[Board S4] Q5. If you bisect a 45° angle, what angle do you obtain?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['22.5°', true],
                    ['15°', false],
                    ['30°', false],
                    ['20°', false],
                ],
                'solution' => "Step 1: 45° ÷ 2 = 22.5°.\nAnswer: 22.5°",
            ],
            [
                'name' => '[Board S4] Q6. Which angle is formed when you combine a 60° angle and an adjacent 30° angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['75°', false],
                    ['120°', false],
                    ['105°', false],
                ],
                'solution' => "Step 1: 60° + 30° = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S4] Q7. In Step 4 of copying ∠A onto vertex X, we measure BC using a compass and transfer it from Z to Y. Which two sides are equal by this step?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['YZ = BC', true],
                    ['XY = BC', false],
                    ['XZ = BC', false],
                    ['AC = YZ', false],
                ],
                'solution' => "Step 1: Measuring BC and cutting the arc from Z sets YZ = BC.\nAnswer: YZ = BC",
            ],
            [
                'name' => '[Board S4] Q8. If line n is constructed parallel to line m using a transversal l, and the angle between m and l is 52°, what is the corresponding angle between n and l?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['52°', true],
                    ['38°', false],
                    ['128°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: Parallel lines have equal corresponding angles with a transversal.\nStep 2: Thus the corresponding angle is 52°.\nAnswer: 52°",
            ],
            [
                'name' => '[Board S4] Q9. Which historical monument is featured in the chapter for both Trefoil Arches and Pointed Arches?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Diwan-i-Aam, Red Fort (Delhi)', true],
                    ['Taj Mahal, Agra', false],
                    ['Hawa Mahal, Jaipur', false],
                    ['Gateway of India, Mumbai', false],
                ],
                'solution' => "Step 1: Both Trefoil Arch (p.14) and Pointed Arch (p.15) show photographs of Diwan-i-Aam, Red Fort.\nAnswer: Diwan-i-Aam, Red Fort (Delhi)",
            ],
            [
                'name' => '[Board S4] Q10. Why can a regular pentagon NOT be constructed as easily as a regular hexagon using 60° equilateral triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Its interior angle is 108°, which cannot be formed simply by combining 60° or 90° angles.', true],
                    ['It has 6 sides.', false],
                    ['Its sides are unequal.', false],
                    ['Its interior angle is 60°.', false],
                ],
                'solution' => "Step 1: A regular hexagon splits into six 60° equilateral triangles (interior angle 120° = 60° + 60°).\nStep 2: A regular pentagon has interior angle 108°, requiring deeper triangle/pentagon properties.\nAnswer: Its interior angle is 108°, which cannot be formed simply by combining 60° or 90° angles.",
            ],
            [
                'name' => '[Board S4] Q11. What is the measure of each exterior angle of a regular hexagon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['120°', false],
                    ['90°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: Interior angle = 120°.\nStep 2: Exterior angle = 180° − 120° = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S4] Q12. In a regular hexagon ABCDEF with centre O and side length 4 cm, what is the length of the longest diagonal AD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['6 cm', false],
                    ['12 cm', false],
                ],
                'solution' => "Step 1: AOD is a straight line composed of two radii OA and OD of the equilateral triangles.\nStep 2: Each radius equals the side length 4 cm, so AD = OA + OD = 4 + 4 = 8 cm.\nAnswer: 8 cm",
            ],
            [
                'name' => '[Board S4] Q13. In the optical illusion (Page 20, Q2) showing three '."'Pac-Man'".' circles and V-shapes, what shape appears to float in the centre?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A white equilateral triangle (Kanizsa triangle)', true],
                    ['A regular pentagon', false],
                    ['A 6-pointed star', false],
                    ['A black circle', false],
                ],
                'solution' => "Step 1: Our brain connects the edges of the three aligned cutouts and V-corners to perceive an illusory white equilateral triangle.\nAnswer: A white equilateral triangle (Kanizsa triangle)",
            ],
            [
                'name' => '[Board S4] Q14. How many 2 × 1 tiles are needed to tile a 10 × 7 rectangular grid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', true],
                    ['70', false],
                    ['Not tileable', false],
                    ['17', false],
                ],
                'solution' => "Step 1: Total unit squares = 10 × 7 = 70.\nStep 2: Since 10 is even, the grid is tileable using 70 ÷ 2 = 35 tiles (5 vertical tiles per column).\nAnswer: 35",
            ],
            [
                'name' => '[Board S4] Q15. If a 3 × 3 grid is coloured like a chessboard (5 white and 4 black squares), can it be tiled with 2 × 1 tiles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 9 is odd (and 5 ≠ 4).', true],
                    ['Yes, using 4 tiles.', false],
                    ['Yes, using 5 tiles.', false],
                    ['Yes, if rotated.', false],
                ],
                'solution' => "Step 1: A 3 × 3 grid has 9 unit squares (odd), so 2 × 1 tiles (area 2) cannot cover it.\nAnswer: No, because 9 is odd (and 5 ≠ 4).",
            ],
            [
                'name' => '[Board S4] Q16. Three regular hexagons meet at a point. What is the sum of their angles at that point?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['240°', false],
                    ['300°', false],
                ],
                'solution' => "Step 1: Each interior angle of a regular hexagon is 120°.\nStep 2: 3 × 120° = 360°.\nAnswer: 360°",
            ],
            [
                'name' => '[Board S4] Q17. Which of the following statements about tiling is FALSE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A regular pentagon can tile the entire plane by itself.', true],
                    ['Tiling has no gaps and no overlaps.', false],
                    ['Squares and equilateral triangles can each tile the plane.', false],
                    ['Bees use hexagonal tiling in honeycombs.', false],
                ],
                'solution' => "Step 1: A regular pentagon has interior angle 108°, which does not divide 360°, so it cannot tile the plane by itself.\nAnswer: A regular pentagon can tile the entire plane by itself.",
            ],
            [
                'name' => '[Board S4] Q18. Why is a 5 × 3 grid with 14 squares (after removing one black square) still impossible to tile with 2 × 1 tiles, even though 14 is even?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because it has 8 white and 6 black squares, whereas every 2 × 1 tile must cover 1 white and 1 black square.', true],
                    ['Because 14 is not divisible by 3.', false],
                    ['Because 5 is prime.', false],
                    ['Because 2 × 1 tiles cannot be rotated.', false],
                ],
                'solution' => "Step 1: Having an even number of squares is necessary, but not sufficient.\nStep 2: On a chessboard colouring, 8 white ≠ 6 black squares, so pairing adjacent squares into 2 × 1 tiles is impossible.\nAnswer: Because it has 8 white and 6 black squares, whereas every 2 × 1 tile must cover 1 white and 1 black square.",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): A regular hexagon of side 4 cm can be constructed by drawing a circle of radius 4 cm and stepping off 4 cm chords around it. Reason (R): A regular hexagon is composed of 6 congruent equilateral triangles meeting at its centre.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Each equilateral triangle has radius = side = 4 cm, so stepping off 4 cm chords along the 4 cm circle locates all 6 vertices.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): In the angle-copying construction, ΔABC ≅ ΔXYZ by SSS congruence. Reason (R): Both triangles have two sides equal to the chosen arc radius and the third side equal by compass transfer.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: AB = XY, AC = XZ (same radius), and BC = YZ (transferred by compass).\nStep 2: By SSS, ΔABC ≅ ΔXYZ, so ∠A = ∠X.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. What is the difference between bisection and perpendicular bisection of a line segment?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Bisection divides a segment into two equal halves at any angle; perpendicular bisection divides it into two equal halves at a 90° angle.', true],
                    ['Bisection divides into 3 parts; perpendicular bisection divides into 2 parts.', false],
                    ['Both terms mean drawing parallel lines.', false],
                    ['Perpendicular bisection does not pass through the midpoint.', false],
                ],
                'solution' => "Step 1: Any line passing through the midpoint of a segment bisects it.\nStep 2: If that line also forms a 90° angle with the segment, it is the perpendicular bisector.\nAnswer: Bisection divides into two equal parts at any angle; perpendicular bisection does so at 90°.",
            ],
            [
                'name' => '[Board S4] Q22. A regular hexagon has side length 6 cm. What is its perimeter and what is the length of each diagonal passing through the centre O?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Perimeter = 36 cm; each diagonal through O = 12 cm.', true],
                    ['Perimeter = 30 cm; each diagonal through O = 6 cm.', false],
                    ['Perimeter = 36 cm; each diagonal through O = 6 cm.', false],
                    ['Perimeter = 24 cm; each diagonal through O = 12 cm.', false],
                ],
                'solution' => "Step 1: Perimeter = 6 × 6 = 36 cm.\nStep 2: Each central diagonal consists of two equilateral triangle radii: 6 + 6 = 12 cm.\nAnswer: Perimeter = 36 cm; each diagonal through O = 12 cm.",
            ],
            [
                'name' => '[Board S4] Q23. Can a 9 × 12 rectangular grid be tiled using 2 × 1 tiles? If yes, how many tiles are needed?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes (since 12 is even); 54 tiles are needed (6 horizontal tiles in each of the 9 rows).', true],
                    ['No (since 9 is odd).', false],
                    ['Yes; 108 tiles are needed.', false],
                    ['Yes; 27 tiles are needed.', false],
                ],
                'solution' => "Step 1: Total unit squares = 9 × 12 = 108.\nStep 2: Since 12 (columns) is even, each of the 9 rows can be covered by 12 ÷ 2 = 6 horizontal 2 × 1 tiles.\nStep 3: Total tiles = 9 × 6 = 54 tiles.\nAnswer: Yes; 54 tiles are needed.",
            ],
            [
                'name' => '[Board S4] Q24. What angles can you construct by bisecting 60° once, twice, and three times?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30°, 15°, and 7.5°.', true],
                    ['30°, 20°, and 10°.', false],
                    ['45°, 22.5°, and 11.25°.', false],
                    ['120°, 60°, and 30°.', false],
                ],
                'solution' => "Step 1: First bisection: 60° ÷ 2 = 30°.\nStep 2: Second bisection: 30° ÷ 2 = 15°.\nStep 3: Third bisection: 15° ÷ 2 = 7.5°.\nAnswer: 30°, 15°, and 7.5°.",
            ],
            [
                'name' => '[Board S4] Q25. Why can a 3 × 5 grid with a unit square removed still fail to be tileable by 2 × 1 tiles, even though it has 14 (an even number of) squares?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['If the removed square leaves 8 white and 6 black squares on a chessboard colouring, they cannot be paired into 1-white-1-black 2 × 1 tiles.', true],
                    ['Because 14 is not a multiple of 4.', false],
                    ['Because 3 and 5 are both prime.', false],
                    ['Because 2 × 1 tiles only work on square grids.', false],
                ],
                'solution' => "Step 1: A 3 × 5 grid has 8 squares of one chessboard colour and 7 of the other.\nStep 2: Removing a square of the minority colour leaves 8 of one colour and 6 of the other.\nStep 3: Every 2 × 1 tile covers 1 square of each colour, so 8 ≠ 6 makes tiling impossible.\nAnswer: Because removing a minority-colour square leaves 8 white and 6 black squares (unequal).",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Construct a 105° angle conceptually using ruler-and-compass steps (90°, 60°, and angle bisection).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Construct 60° and 120° on a ray; bisect the 60° angle between 60° and 120° to get 90°; then bisect the 30° angle between 90° and 120° to get 90° + 15° = 105°.', true],
                    ['Bisect 180° and add 10°.', false],
                    ['Construct 45° and 45°.', false],
                    ['Bisect 120° to get 60° and add 30°.', false],
                ],
                'solution' => "Step 1: At point O on a ray, step off two 60° arcs to mark 60° and 120°.\nStep 2: Bisect the angle between 60° and 120° to locate 90°.\nStep 3: Now the angle between 90° and 120° is 30°. Bisect this 30° angle to get 15°.\nStep 4: 90° + 15° = 105°.\nAnswer: Locate 90° and 120°, then bisect the 30° gap between them to get 105°.",
            ],
            [
                'name' => '[Board S4] Q27. Explain why the 4-petalled flower design (Page 5, Q4) can be drawn using only an unmarked ruler and a compass.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw a line XY and its perpendicular bisector AB meeting at O; mark equal distances from O on all 4 rays; then construct symmetrical eye-arcs on each of the 4 segments from O.', true],
                    ['Measure 90° with a protractor and trace a leaf.', false],
                    ['Draw 4 random circles without intersecting.', false],
                    ['Use a pentagon as supporting lines.', false],
                ],
                'solution' => "Step 1: Draw segment XY and construct its perpendicular bisector AB intersecting at O (forming four 90° angles).\nStep 2: With centre O, draw a circle cutting the four rays at equal distances from O.\nStep 3: On each of the 4 segments from O, construct symmetrical arcs (using the 'Eyes' method) to form the 4 petals.\nAnswer: Construct perpendicular axes through O, mark equal petal lengths, and draw symmetrical eye-arcs on each axis.",
            ],
            [
                'name' => '[Board S4] Q28. In the 8-pointed star inside a square/octagon (Page 13, Fig. 2), how do parallel lines and angle bisection help construct the star?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Perpendicular bisectors and 45° angle bisectors give the 8 radial axes (S, T, U, V, W, X, Y, Z) at 45° intervals, and joining vertices symmetrically forms the 8 star points.', true],
                    ['Only 60° angles are used.', false],
                    ['No straight lines are needed.', false],
                    ['It uses 5-sided pentagons.', false],
                ],
                'solution' => "Step 1: Construct two perpendicular axes and bisect the 90° angles to get 8 equally spaced directions at 45° intervals.\nStep 2: Mark two concentric circles from the centre for the inner vertices (A–H) and outer tips (S–Z).\nStep 3: Join each outer tip to its adjacent inner vertices to form the 8-pointed star.\nAnswer: 45° radial axes from perpendicular and angle bisectors locate the inner and outer star vertices.",
            ],
            [
                'name' => '[Board S4] Q29. Check whether an L-shaped 3-square tile can tile: (a) a 2 × 3 rectangle, (b) a 4 × 3 rectangle, (c) a 5 × 2 rectangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes (2 tiles, 6 squares); (b) Yes (4 tiles, 12 squares); (c) No (10 is not divisible by 3).', true],
                    ['(a) No; (b) Yes; (c) Yes.', false],
                    ['All three are tileable.', false],
                    ['Only (b) is tileable.', false],
                ],
                'solution' => "Step 1: Each L-shaped 3-square tile covers 3 unit squares, and two of them fit together to form a 2 × 3 rectangle.\nStep 2: (a) 2 × 3 = 6 squares -> Yes, 2 L-tiles form a 2 × 3 rectangle.\nStep 3: (b) 4 × 3 = 12 squares -> Yes, two 2 × 3 blocks = 4 L-tiles.\nStep 4: (c) 5 × 2 = 10 squares -> 10 is not divisible by 3, so No.\nAnswer: (a) Yes (2 tiles); (b) Yes (4 tiles); (c) No.",
            ],
            [
                'name' => '[Board S4] Q30. Explain why a regular polygon with interior angle 108° (regular pentagon) cannot tile the plane, whereas a regular polygon with interior angle 120° (regular hexagon) can.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because 3 × 108° = 324° (leaves a 36° gap) and 4 × 108° = 432° (overlaps), whereas 3 × 120° = 360° fits around a point with no gap or overlap.', true],
                    ['Because 108° is an even number.', false],
                    ['Because 120° × 4 = 360°.', false],
                    ['Because pentagons have no vertices.', false],
                ],
                'solution' => "Step 1: Tiles meeting at a vertex must have angles summing to 360°.\nStep 2: For a regular pentagon (108°): 3 tiles give 324° (< 360°, gap of 36°) and 4 tiles give 432° (> 360°, overlap).\nStep 3: For a regular hexagon (120°): 3 tiles give 3 × 120° = 360° exactly.\nAnswer: 108° does not divide 360° (324° < 360° < 432°), whereas 3 × 120° = 360°.",
            ],
            [
                'name' => '[Board S4] Q31. In Fig. 6.1 (the Eyes proof), if AX = 5 cm, AY = 5 cm, BX = 5 cm, BY = 5 cm, and XY = 6 cm, find the length of OX and the type of quadrilateral AXBY.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['OX = 3 cm; AXBY is a rhombus (all 4 sides equal to 5 cm).', true],
                    ['OX = 5 cm; AXBY is a rectangle.', false],
                    ['OX = 6 cm; AXBY is a trapezium.', false],
                    ['OX = 2.5 cm; AXBY is a square.', false],
                ],
                'solution' => "Step 1: Since AB is the perpendicular bisector of XY, O is the midpoint of XY, so OX = 6 ÷ 2 = 3 cm.\nStep 2: In quadrilateral AXBY, all four sides are equal: AX = AY = BX = BY = 5 cm.\nStep 3: A quadrilateral with all four sides equal is a rhombus.\nAnswer: OX = 3 cm; AXBY is a rhombus.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Describe the step-by-step construction of a Trefoil Arch (Page 14) on paper using a ruler and compass, starting from base segment AD.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw base AD; construct equal angles at A and D (by copying the angle) and mark B, C with AB = CD; bisect AB, BC, and CD to find centres for the three symmetrical arcs forming the trefoil arch.', true],
                    ['Draw a circle on AD and erase the bottom half.', false],
                    ['Draw a square on AD and join its diagonals.', false],
                    ['Draw three unequal triangles on AD.', false],
                ],
                'solution' => "Step 1: Draw the horizontal base segment AD.\nStep 2: At A, draw a ray at an acute angle; copy the exact same angle at D (facing inward) so ∠BAD = ∠CDA.\nStep 3: With the compass, mark B on the ray from A and C on the ray from D such that AB = CD.\nStep 4: Join BC (which is parallel to AD by symmetry).\nStep 5: Draw symmetrical circular arcs on AB, BC, and CD (adjusting radii for aesthetics) to complete the trefoil arch.\nAnswer: Construct ∠BAD = ∠CDA and AB = CD, join BC, and draw symmetrical arcs on AB, BC, and CD.",
            ],
            [
                'name' => '[Board S4] Q33. Prove that if we construct a circle of radius r and step off chords of length r around it starting from A (getting B, C, D, E, F), the resulting polygon ABCDEF is a regular hexagon.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Each triangle ΔOAB, ΔOBC, ..., ΔOFA has all three sides equal to r (equilateral), so all 6 sides are r and each interior angle of ABCDEF is 60° + 60° = 120°.', true],
                    ['Each triangle is right-angled at O.', false],
                    ['Only opposite sides are equal.', false],
                    ['The interior angles alternate between 90° and 150°.', false],
                ],
                'solution' => "Step 1: Let O be the centre of the circle of radius r.\nStep 2: Each vertex A, B, C, D, E, F is at distance r from O, and each chord AB = BC = CD = DE = EF = r.\nStep 3: Thus ΔOAB, ΔOBC, ΔOCD, ΔODE, ΔOEF are equilateral triangles, each with a 60° angle at O.\nStep 4: The remaining angle ∠FOA = 360° − 5 × 60° = 60°, and since OF = OA = r, ΔOFA is also equilateral (so FA = r).\nStep 5: All 6 sides equal r, and every interior angle is 60° + 60° = 120°, proving ABCDEF is a regular hexagon.\nAnswer: Six equilateral triangles of side r meet at O, giving 6 equal sides r and six 120° interior angles.",
            ],
            [
                'name' => '[Board S4] Q34. Explain why the 6-circle ring around a central hexagon (Page 20, Fig. 1(d)) and the nested circle-hexagon (Fig. 1(c)) can both be constructed using only a compass and unmarked ruler.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step off 6 radius-length chords around a circle of radius r to locate 6 vertices 60° apart; joining them gives Fig. 1(c), and drawing circles of radius r/2 centred at each vertex (or r at alternate radii) forms the 6 touching circles in Fig. 1(d).', true],
                    ['Use a protractor to measure 60° for each circle.', false],
                    ['Draw 6 random circles and hope they touch.', false],
                    ['Use a pentagon instead of a hexagon.', false],
                ],
                'solution' => "Step 1: Draw a circle of radius r and step off 6 equal chords of length r around it to mark the 6 vertices of a regular hexagon.\nStep 2: Joining these 6 vertices directly produces the inscribed regular hexagon in Fig. 1(c).\nStep 3: For Fig. 1(d), extend the 6 radial lines or use the 6 vertices (distance r from O, and distance r between adjacent vertices): drawing circles of radius r/2 centred at each of the 6 vertices makes adjacent circles touch each other cleanly (since r/2 + r/2 = r).\nAnswer: Locate 6 vertices at radius r (60° apart); join them for Fig. 1(c), and draw radius-r/2 circles at those vertices for Fig. 1(d).",
            ],
            [
                'name' => '[Board S4] Q35. A 5 × 3 grid is coloured like a chessboard (8 white, 7 black). Which single unit squares, when removed, make the remaining 14-square grid NON-tileable by 2 × 1 tiles, and why?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Removing any of the 7 black squares leaves 8 white and 6 black squares, making it non-tileable because every 2 × 1 tile covers 1 white and 1 black square.', true],
                    ['Removing any of the 8 white squares makes it non-tileable.', false],
                    ['Only removing the top-left corner makes it non-tileable.', false],
                    ['Removing any square at all makes it non-tileable.', false],
                ],
                'solution' => "Step 1: Colour the 5 × 3 grid alternately so there are 8 white squares and 7 black squares.\nStep 2: Any region tiled by 2 × 1 tiles must have an equal number of white and black squares.\nStep 3: Removing any one of the 7 black squares leaves 8 white and 6 black squares (8 ≠ 6).\nStep 4: Therefore, removing ANY of the 7 black squares makes the remaining region non-tileable.\nAnswer: Removing any of the 7 black squares leaves 8 white and 6 black squares, making tiling impossible.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study (Śulba-Sūtra Altar Construction): Vedic builders needed a precise East–West line and a North–South perpendicular on flat ground using only pegs and a rope. How does the Kātyāyana-Śulbasūtra rope method create the North–South perpendicular?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Fix pegs at X and Y on the East–West line, fasten a folded rope’s ends to X and Y, pull its midpoint taut to the North (A) and South (B), and stretch a line through A and B.', true],
                    ['Use a magnetic compass needle.', false],
                    ['Tie a rope to one peg and walk in a square.', false],
                    ['Measure 90 cm with a wooden stick.', false],
                ],
                'solution' => "Step 1: Fix pegs at X and Y along the East–West line.\nStep 2: Fold a rope in half to mark its midpoint, fasten its end loops to X and Y, and pull the midpoint taut to the North (mark A) and South (mark B).\nStep 3: Since AX = AY and BX = BY, line AB is the perpendicular bisector of XY, giving the exact North–South line.\nAnswer: Fasten a folded rope to X and Y, pull its midpoint taut North (A) and South (B), and join AB.",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Parallel Tracks): A civil engineer draws a road m on a plan and needs a parallel road n passing through a landmark B outside m. Using only an unmarked straightedge and compass, what steps does the engineer follow?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Draw a transversal line l through B meeting m at A, then copy the angle at A onto B using equal-radius arcs and chord transfer to form equal corresponding angles.', true],
                    ['Draw a circle centred at B touching m.', false],
                    ['Bisect line m and draw an arc at B.', false],
                    ['Draw a 60° angle at B without using A.', false],
                ],
                'solution' => "Step 1: Draw a transversal l through B intersecting m at A.\nStep 2: Copy the angle between m and l at A onto point B on l (using equal-radius arcs and transferring the chord length).\nStep 3: Draw line n through B and the transferred arc intersection; equal corresponding angles guarantee n || m.\nAnswer: Draw transversal l through B and A, and copy the corresponding angle from A to B.",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Combined Plane Tiling): Look at Fig. (a) on Page 26, which tiles the plane using regular hexagons, squares, and equilateral triangles around a vertex. If 1 regular hexagon and 2 squares meet at a vertex, what angle remains for an equilateral triangle?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['60° (120° + 90° + 90° + 60° = 360°).', true],
                    ['90°.', false],
                    ['120°.', false],
                    ['45°.', false],
                ],
                'solution' => "Step 1: Regular hexagon interior angle = 120°.\nStep 2: Two squares contribute 90° + 90° = 180°.\nStep 3: Remaining angle around the vertex = 360° − (120° + 180°) = 60°, which is filled by one equilateral triangle.\nAnswer: 60° (120° + 90° + 90° + 60° = 360°).",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Constructions and Tilings, Board Set-4',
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
