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

class Class6MathsChapter8PlayingWithConstructionsBoardSet5Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 8: Playing with Constructions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. Which two instruments are used together in Section 8.1 to construct circles of a given radius?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ruler and compass', true],
                    ['Protractor and divider only', false],
                    ['Only a pencil freehand', false],
                    ['Set square and protractor only', false],
                ],
                'solution' => "Step 1: Open the compass against a ruler to the desired radius and draw the circle.\nAnswer: Ruler and compass",
            ],
            [
                'name' => '[Board S5] Q2. In Fig. 8.2 (page 189), the compass is opened from 0 to 4 cm on the ruler. What will be the diameter of the circle drawn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm (twice the 4 cm radius)', true],
                    ['4 cm', false],
                    ['2 cm', false],
                    ['16 cm', false],
                ],
                'solution' => "Step 1: Radius = 4 cm, so Diameter = 2 × 4 = 8 cm.\nAnswer: 8 cm (twice the 4 cm radius)",
            ],
            [
                'name' => '[Board S5] Q3. In "Wavy Wave" (page 191), if AB = 8 cm and the wave consists of two identical half-circles, what is AX?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cm', true],
                    ['2 cm', false],
                    ['8 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: X is the midpoint of AB (8 cm), so AX = 4 cm.\nAnswer: 4 cm",
            ],
            [
                'name' => '[Board S5] Q4. Which of the following is NOT a valid cyclic name for rectangle ABCD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ACBD', true],
                    ['DABC', false],
                    ['BADC', false],
                    ['DCBA', false],
                ],
                'solution' => "Step 1: ACBD jumps across diagonals A-C and B-D instead of following the boundary.\nAnswer: ACBD",
            ],
            [
                'name' => '[Board S5] Q5. When a rectangle is rotated by 90° or 45°, is it still a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, because opposite sides stay equal and all angles stay 90°', true],
                    ['No, only horizontal rectangles count', false],
                    ['No, it becomes a triangle', false],
                    ['Only if it is a square', false],
                ],
                'solution' => "Step 1: Rotation preserves both R1 and R2.\nAnswer: Yes, because opposite sides stay equal and all angles stay 90°",
            ],
            [
                'name' => '[Board S5] Q6. In constructing square PQRS of side 6 cm (page 195–196), what is the length of the fourth side RS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 cm', true],
                    ['12 cm', false],
                    ['3 cm', false],
                    ['8 cm', false],
                ],
                'solution' => "Step 1: All sides of a 6 cm square equal 6 cm.\nAnswer: 6 cm",
            ],
            [
                'name' => '[Board S5] Q7. Can we construct a 4-sided figure with all angles 90° and opposite sides unequal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No', true],
                    ['Yes, always', false],
                    ['Yes, if one angle is 90°', false],
                    ['Yes, using a compass', false],
                ],
                'solution' => "Step 1: Four 90° angles force opposite sides to be equal.\nAnswer: No",
            ],
            [
                'name' => '[Board S5] Q8. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X on AD and Y on BC are placed at AX = 1 cm and BY = 1 cm. What shape is ABYX?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A rectangle (with XY = AB = 7 cm)', true],
                    ['A square of side 7 cm', false],
                    ['A triangle', false],
                    ['A circle', false],
                ],
                'solution' => "Step 1: AX = BY = 1 cm with right angles at A and B forms rectangle ABYX.\nAnswer: A rectangle (with XY = AB = 7 cm)",
            ],
            [
                'name' => '[Board S5] Q9. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X is placed at D and Y is placed at C. What is XY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm (side DC)', true],
                    ['4 cm', false],
                    ['Diagonal AC', false],
                    ['11 cm', false],
                ],
                'solution' => "Step 1: When X = D and Y = C, XY is the bottom side DC = AB = 7 cm.\nAnswer: 7 cm (side DC)",
            ],
            [
                'name' => '[Board S5] Q10. A rectangle can be divided into 2 identical squares. If its breadth is 5 cm, what must its length be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['15 cm', false],
                    ['7.5 cm', false],
                ],
                'solution' => "Step 1: Length = 2 × breadth = 2 × 5 = 10 cm.\nAnswer: 10 cm",
            ],
            [
                'name' => '[Board S5] Q11. A rectangle has breadth 4 cm and can be divided into 3 identical squares. What is its length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['7 cm', false],
                ],
                'solution' => "Step 1: Length = 3 × breadth = 3 × 4 = 12 cm.\nAnswer: 12 cm",
            ],
            [
                'name' => '[Board S5] Q12. In "Square with more Holes" (page 203, Q5), how many equal smaller squares and circular holes are inside the outer square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 smaller squares and 4 circular holes', true],
                    ['2 smaller squares and 2 circular holes', false],
                    ['9 smaller squares and 9 holes', false],
                    ['1 smaller square and 4 holes', false],
                ],
                'solution' => "Step 1: Page 203 Fig. 5 shows a 2×2 grid of 4 squares, each containing 1 centred circle.\nAnswer: 4 smaller squares and 4 circular holes",
            ],
            [
                'name' => '[Board S5] Q13. In rectangle PQRS, diagonals PR and QS divide each 90° corner into two smaller angles. How many total smaller corner angles are formed by the two diagonals?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 smaller angles (a, b, c, d, e, f, g, h)', true],
                    ['4 smaller angles', false],
                    ['2 smaller angles', false],
                    ['6 smaller angles', false],
                ],
                'solution' => "Step 1: Each of the 4 corners is split into 2 angles, giving 4 × 2 = 8 angles (a–h).\nAnswer: 8 smaller angles (a, b, c, d, e, f, g, h)",
            ],
            [
                'name' => '[Board S5] Q14. In a rectangle, a diagonal divides a corner angle into 45° and 45°. What can we conclude about the rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['All four sides are equal (it is a square)', true],
                    ['Its length is twice its breadth', false],
                    ['Its diagonals are unequal', false],
                    ['It is a rhombus with 60° angles', false],
                ],
                'solution' => "Step 1: Equal 45° splits occur if and only if adjacent sides are equal, making it a square.\nAnswer: All four sides are equal (it is a square)",
            ],
            [
                'name' => '[Board S5] Q15. To construct a rectangle with side 5 cm and diagonal 7 cm (page 209), why is a circle of radius 7 cm centred at D drawn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To find all points at 7 cm from D, so its intersection with perpendicular line l gives vertex B', true],
                    ['To make DC = 7 cm', false],
                    ['To measure 90° at D', false],
                    ['To find the centre of the rectangle', false],
                ],
                'solution' => "Step 1: B must lie on perpendicular l and be 7 cm from D.\nAnswer: To find all points at 7 cm from D, so its intersection with perpendicular line l gives vertex B",
            ],
            [
                'name' => '[Board S5] Q16. In the House construction (5 cm border), how far is roof vertex A from vertex B and vertex C?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm from both B and C', true],
                    ['5 cm from B and 10 cm from C', false],
                    ['2.5 cm from both B and C', false],
                    ['7 cm from both B and C', false],
                ],
                'solution' => "Step 1: All outer border segments are 5 cm, so AB = AC = 5 cm.\nAnswer: 5 cm from both B and C",
            ],
            [
                'name' => '[Board S5] Q17. When constructing a 4-sided figure ABDC with AB = AC = BD = CD = 5 cm and ∠BAC = 60°, the figure is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A rhombus (not a square)', true],
                    ['A square', false],
                    ['A rectangle with unequal sides', false],
                    ['A triangle', false],
                ],
                'solution' => "Step 1: Equal sides with 60° angle (not 90°) form a rhombus.\nAnswer: A rhombus (not a square)",
            ],
            [
                'name' => '[Board S5] Q18. What is the purpose of drawing light supporting curves/lines in geometric constructions?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They help locate required points accurately even though they are not part of the final figure', true],
                    ['They are always darkened in the final drawing', false],
                    ['They replace the compass', false],
                    ['They are only used for squares', false],
                ],
                'solution' => "Step 1: Supporting lines/curves guide accurate placement of vertices and arcs.\nAnswer: They help locate required points accurately even though they are not part of the final figure",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): All points on a circle are at the same distance from its centre.\nReason (R): That constant distance is called the radius of the circle.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both statements are true and define the circle and its radius.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): A rectangle of 7 cm × 2 cm can be divided into 3 identical squares.\nReason (R): A rectangle can be divided into 3 identical squares only when its length is 3 times its breadth.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 3 × 2 cm = 6 cm ≠ 7 cm, so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Write all 8 valid names for square PQRS (corners in cyclic order P-Q-R-S).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['PQRS, QRSP, RSPQ, SPQR, PSRQ, SRQP, RQPS, QPSR', true],
                    ['PQRS, PQSR, PRQS, PRSQ, PSQR, PSRQ', false],
                    ['PQRS, QRSP, RSPQ, SPQR only', false],
                    ['PRQS and QSPR only', false],
                ],
                'solution' => "Step 1: 4 cyclic shifts clockwise + 4 cyclic shifts anticlockwise = 8 valid names.\nAnswer: PQRS, QRSP, RSPQ, SPQR, PSRQ, SRQP, RQPS, QPSR",
            ],
            [
                'name' => '[Board S5] Q22. In rectangle ABCD (AB = 7 cm, BC = 4 cm), what is the closest (minimum) distance between X on AD and Y on BC, and what is the farthest (maximum) distance?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Minimum = 7 cm (length AB); Maximum = diagonal AC (or BD)', true],
                    ['Minimum = 4 cm (length BC); Maximum = 7 cm', false],
                    ['Minimum = 0 cm; Maximum = 11 cm', false],
                    ['Minimum = 7.4 cm; Maximum = 14 cm', false],
                ],
                'solution' => "Step 1: Minimum = AB = 7 cm (when AX = BY); Maximum = diagonal AC = BD (opposite corners).\nAnswer: Minimum = 7 cm (length AB); Maximum = diagonal AC (or BD)",
            ],
            [
                'name' => '[Board S5] Q23. In "Falling Squares" (page 202), three squares of side 4 cm each are aligned corner-to-corner. Find the total horizontal width and total vertical height.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Horizontal width = 12 cm; Vertical height = 12 cm', true],
                    ['Horizontal width = 4 cm; Vertical height = 12 cm', false],
                    ['Horizontal width = 8 cm; Vertical height = 8 cm', false],
                    ['Horizontal width = 16 cm; Vertical height = 16 cm', false],
                ],
                'solution' => "Step 1: Three 4 cm squares meeting corner-to-corner span 3 × 4 = 12 cm horizontally and 12 cm vertically.\nAnswer: Horizontal width = 12 cm; Vertical height = 12 cm",
            ],
            [
                'name' => '[Board S5] Q24. A rectangle has diagonal splitting a 90° angle into 60° and 30°. Can this rectangle be a square? Explain briefly.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because in a square a diagonal splits each 90° angle equally into 45° and 45°', true],
                    ['Yes, every rectangle is a square', false],
                    ['Yes, because 60° + 30° = 90°', false],
                    ['No, because 60° + 30° ≠ 90°', false],
                ],
                'solution' => "Step 1: A square's diagonal always bisects the 90° angles into 45° and 45°, not 60° and 30°.\nAnswer: No, because in a square a diagonal splits each 90° angle equally into 45° and 45°",
            ],
            [
                'name' => '[Board S5] Q25. Give the steps to construct a circle of radius 4 cm around P using a ruler and compass.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Measure 4 cm between compass tip and pencil on a ruler; keep tip fixed at P and rotate pencil to complete the circle', true],
                    ['Draw a 4 cm line and fold it twice', false],
                    ['Move both compass tips together around P', false],
                    ['Set compass to 8 cm and draw around P', false],
                ],
                'solution' => "Step 1: Open compass to 4 cm on a ruler, fix metal tip at P, and rotate the pencil.\nAnswer: Measure 4 cm between compass tip and pencil on a ruler; keep tip fixed at P and rotate pencil to complete the circle",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Describe how to construct square PQRS of side 6 cm using a ruler, protractor, and compass (pages 195–196).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw PQ=6 cm; draw perpendiculars at P and Q using protractor; mark PS=6 cm and QR=6 cm using compass; join RS', true],
                    ['Draw PQ=6 cm; draw 45° angles at P and Q; join RS', false],
                    ['Draw a 6 cm circle and mark 4 random points', false],
                    ['Draw PQ=6 cm and PR=6 cm', false],
                ],
                'solution' => "Step 1: Draw PQ = 6 cm.\nStep 2: Draw perpendiculars at P and Q.\nStep 3: Mark PS = 6 cm and QR = 6 cm with a compass, then join RS.\nAnswer: Draw PQ=6 cm; draw perpendiculars at P and Q using protractor; mark PS=6 cm and QR=6 cm using compass; join RS",
            ],
            [
                'name' => '[Board S5] Q27. Describe how to construct a rectangle ABCD with side CD = 5 cm and diagonal BD = 7 cm (pages 208–210).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw DC=5 cm; draw perpendicular l at C; draw 7 cm arc from D to cut l at B; draw perpendiculars at D and B to meet at A', true],
                    ['Draw DC=5 cm and CB=7 cm along l; join DB', false],
                    ['Draw DB=7 cm and mark 60° at D and B', false],
                    ['Draw a 5 cm × 7 cm rectangle directly', false],
                ],
                'solution' => "Step 1: Draw DC = 5 cm and perpendicular l at C.\nStep 2: Cut l with a 7 cm arc centred at D to get B.\nStep 3: Draw perpendiculars at D and B to intersect at A.\nAnswer: Draw DC=5 cm; draw perpendicular l at C; draw 7 cm arc from D to cut l at B; draw perpendiculars at D and B to meet at A",
            ],
            [
                'name' => '[Board S5] Q28. Explain how to construct a rectangle of sides 4 cm and 6 cm and check its properties R1 and R2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw AB=4 cm; draw perpendiculars at A and B; mark AD=6 cm and BC=6 cm; join CD. Verify AB=CD=4 cm, AD=BC=6 cm (R1) and ∠A=∠B=∠C=∠D=90° (R2)', true],
                    ['Draw AB=4 cm and AD=6 cm at 60°', false],
                    ['Draw a 4 cm square and add a triangle', false],
                    ['Draw two 6 cm lines parallel without perpendiculars', false],
                ],
                'solution' => "Step 1: Construct AB = 4 cm, perpendiculars at A and B, AD = BC = 6 cm, join CD.\nStep 2: Verify opposite sides equal (R1) and all angles 90° (R2).\nAnswer: Draw AB=4 cm; draw perpendiculars at A and B; mark AD=6 cm and BC=6 cm; join CD. Verify AB=CD=4 cm, AD=BC=6 cm (R1) and ∠A=∠B=∠C=∠D=90° (R2)",
            ],
            [
                'name' => '[Board S5] Q29. Explain how to construct a rectangle divided into 2 identical squares without measuring with a ruler (pages 200–201).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw arbitrary segment AF and a perpendicular at A; transfer length AF twice with a compass to mark B and C; construct perpendiculars at F and C to get E and D; join BE and CD', true],
                    ['Measure 4 cm and 8 cm with a ruler', false],
                    ['Draw a circle and divide it into 4 quadrants', false],
                    ['Draw two triangles side by side', false],
                ],
                'solution' => "Step 1: Draw AF and perpendicular at A.\nStep 2: Copy AF twice with a compass to locate B and C.\nStep 3: Complete perpendiculars at F and C to find E and D.\nAnswer: Draw arbitrary segment AF and a perpendicular at A; transfer length AF twice with a compass to mark B and C; construct perpendiculars at F and C to get E and D; join BE and CD",
            ],
            [
                'name' => '[Board S5] Q30. In "Square with Curves" (8 cm side, page 203), describe the figure and what compass placement creates the 4 inward-bulging arcs.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['An 8 cm square with 4 identical arcs curving inward from the 4 sides, drawn by placing the compass at 4 symmetric centres outside/along the axes with equal radius so each arc touches two corners', true],
                    ['An 8 cm circle inside a 4 cm square', false],
                    ['Four straight diagonals inside a rectangle', false],
                    ['A 3×3 grid of shaded triangles', false],
                ],
                'solution' => "Step 1: Draw an 8 cm square.\nStep 2: Place the compass at symmetric centres with equal radius so each arc curves uniformly inward between adjacent corners.\nAnswer: An 8 cm square with 4 identical arcs curving inward from the 4 sides, drawn by placing the compass at 4 symmetric centres outside/along the axes with equal radius so each arc touches two corners",
            ],
            [
                'name' => '[Board S5] Q31. Explain why rotating a rectangle or square on dot paper does not change whether it is a rectangle or square (Section 8.2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because rotation preserves all side lengths and all 90° angles, so properties R1, R2 (or S1, S2) still hold', true],
                    ['Because dot paper only allows squares', false],
                    ['Because rotating changes angles to 60°', false],
                    ['Because all 4-sided shapes are squares', false],
                ],
                'solution' => "Step 1: Side lengths and interior angles do not change when a figure is rotated.\nAnswer: Because rotation preserves all side lengths and all 90° angles, so properties R1, R2 (or S1, S2) still hold",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Write the complete construction of a rectangle in which one diagonal divides opposite angles into 60° and 30° (pages 205–207), and explain how to verify the 30° angle at Step 3.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw AB; draw perpendicular at B; draw 60° ray at A to meet perpendicular at C; draw perpendicular at A (since ∠A = 90°, the remaining angle ∠CAD = 90° − 60° = 30°); locate D via perpendicular at C or compass AD = BC', true],
                    ['Draw AB; draw 30° at A and 30° at B', false],
                    ['Draw a square of side AB', false],
                    ['Draw AB and mark 60° at both A and B', false],
                ],
                'solution' => "Step 1: Draw AB and perpendicular at B.\nStep 2: Draw ∠CAB = 60° meeting the perpendicular at C.\nStep 3: Draw perpendicular at A; ∠CAD = 90° − 60° = 30°.\nStep 4: Find D via perpendicular at C or compass AD = BC.\nAnswer: Draw AB; draw perpendicular at B; draw 60° ray at A to meet perpendicular at C; draw perpendicular at A (since ∠A = 90°, the remaining angle ∠CAD = 90° − 60° = 30°); locate D via perpendicular at C or compass AD = BC",
            ],
            [
                'name' => '[Board S5] Q33. Write the step-by-step construction of the House figure (pages 211–214) with 5 cm outer borders and a 1 cm × 2 cm door, explaining Steps 1 through 4.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1: Draw base DE=5 cm, perpendicular walls BD=CE=5 cm, and 1×2 cm door; Step 2: Draw 5 cm circle/arc centred at B; Step 3: Draw 5 cm circle/arc centred at C to intersect at A, join AB and AC; Step 4: Draw arc BC with centre A and radius 5 cm', true],
                    ['Draw triangle ABC first and then draw 45° walls', false],
                    ['Draw DE=5 cm and a circle of radius 10 cm', false],
                    ['Draw a 5 cm square and erase all corners', false],
                ],
                'solution' => "Step 1: Base DE = 5 cm, walls BD = CE = 5 cm, door 1 × 2 cm.\nStep 2-3: Intersect 5 cm arcs from B and C at A; join AB, AC.\nStep 4: Draw arc BC from centre A with radius 5 cm.\nAnswer: Step 1: Draw base DE=5 cm, perpendicular walls BD=CE=5 cm, and 1×2 cm door; Step 2: Draw 5 cm circle/arc centred at B; Step 3: Draw 5 cm circle/arc centred at C to intersect at A, join AB and AC; Step 4: Draw arc BC with centre A and radius 5 cm",
            ],
            [
                'name' => '[Board S5] Q34. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X moves on AD and Y moves on BC. Compare: (i) AX = 5 mm, BY = 3 cm; (ii) AX = 1 cm, BY = 1 cm; (iii) AX = 5 mm, BY = 5 mm; (iv) X = D, Y = B. Give XY for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 7.4 cm; (ii) 7 cm; (iii) 7 cm; (iv) Diagonal BD (maximum distance)', true],
                    ['(i) 7 cm; (ii) 7.4 cm; (iii) 5 mm; (iv) 4 cm', false],
                    ['(i) 7.3 cm; (ii) 7 cm; (iii) 7 cm; (iv) 7 cm', false],
                    ['(i) 4 cm; (ii) 7 cm; (iii) 1 cm; (iv) 0 cm', false],
                ],
                'solution' => "Step 1: From the chapter table: (i) 7.4 cm; (ii) 7 cm; (iii) 7 cm; (iv) diagonal BD (farthest).\nAnswer: (i) 7.4 cm; (ii) 7 cm; (iii) 7 cm; (iv) Diagonal BD (maximum distance)",
            ],
            [
                'name' => '[Board S5] Q35. Compare constructing a rectangle given (a) two adjacent sides (4 cm and 6 cm) vs (b) one side and a diagonal (3 cm and 7 cm). State the tools and key steps for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Draw 4 cm base, two 90° perpendiculars, mark 6 cm on both, join top; (b) Draw 3 cm base, perpendicular at one end, cut 7 cm arc from the other end to locate the 3rd vertex, then draw perpendiculars to find the 4th vertex', true],
                    ['Both use only a ruler without perpendiculars', false],
                    ['(b) marks 7 cm directly along the perpendicular without a compass', false],
                    ['(a) uses 60° angles while (b) uses 45° angles', false],
                ],
                'solution' => "Step 1: Two sides directly give the perpendicular lengths.\nStep 2: Side + diagonal uses a compass arc of the diagonal length to intersect the perpendicular.\nAnswer: (a) Draw 4 cm base, two 90° perpendiculars, mark 6 cm on both, join top; (b) Draw 3 cm base, perpendicular at one end, cut 7 cm arc from the other end to locate the 3rd vertex, then draw perpendiculars to find the 4th vertex",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Rectangle with Diagonals (Page 203–204):\nA student constructs rectangle PQRS and draws diagonals PR and QS.\n(i) Diagonal PR splits ∠P into c and d. What is c + d?\n(ii) If PQ = QR, what do c, d, g, and h each equal?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) c + d = 90°; (ii) Each equals 45° (PQRS is a square)', true],
                    ['(i) c + d = 180°; (ii) Each equals 60°', false],
                    ['(i) c + d = 90°; (ii) c = 60°, d = 30°', false],
                    ['(i) c + d = 45°; (ii) Each equals 22.5°', false],
                ],
                'solution' => "Step 1: Corner ∠P = 90°, so c + d = 90°.\nStep 2: When PQ = QR, PQRS is a square, so each diagonal bisects 90° into 45°.\nAnswer: (i) c + d = 90°; (ii) Each equals 45° (PQRS is a square)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Eyes Artwork Construction (Page 192 & 215):\nA student recreates the 'Eyes' artwork using two lightly drawn horizontal supporting lines and compass centres A and B.\n(i) Why are supporting lines drawn lightly?\n(ii) Where should A and B be placed to make the upper and lower curves of the eye symmetrical?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) They are helper lines not part of the final eye figure; (ii) Symmetrically above and below the eye at equal distances from the horizontal centreline', true],
                    ['(i) Because pencil lead is broken; (ii) Both at the pupil', false],
                    ['(i) To form a square; (ii) Both on the left corner', false],
                    ['(i) To measure 90°; (ii) At random unequal distances', false],
                ],
                'solution' => "Step 1: Supporting lines help locate centres and arcs cleanly.\nStep 2: Symmetric placement of A and B gives matching upper and lower arcs.\nAnswer: (i) They are helper lines not part of the final eye figure; (ii) Symmetrically above and below the eye at equal distances from the horizontal centreline",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Constructing a 3-Square Rectangle (Page 199–201):\nA student constructs a rectangle divided into 3 identical squares, each of side 3 cm.\n(i) What are the overall length and breadth of the rectangle?\n(ii) How can a compass help mark the 3 equal segments along the length without re-measuring with a ruler?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Length = 9 cm, Breadth = 3 cm; (ii) Set the compass to the 3 cm side and step it off three times along the perpendicular line', true],
                    ['(i) Length = 6 cm, Breadth = 3 cm; (ii) Step off twice', false],
                    ['(i) Length = 9 cm, Breadth = 9 cm; (ii) Draw a 9 cm circle', false],
                    ['(i) Length = 3 cm, Breadth = 9 cm; (ii) Use a protractor', false],
                ],
                'solution' => "Step 1: Three 3 cm squares side-by-side give Length = 3 × 3 = 9 cm and Breadth = 3 cm.\nStep 2: Keep compass width = 3 cm and step it off 3 times.\nAnswer: (i) Length = 9 cm, Breadth = 3 cm; (ii) Set the compass to the 3 cm side and step it off three times along the perpendicular line",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Playing with Constructions, Board Set-5',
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
