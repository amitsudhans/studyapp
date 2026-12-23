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

class Class6MathsChapter8PlayingWithConstructionsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. In a circle with centre P, the distance from P to any point on the circle is called the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Radius', true],
                    ['Diagonal', false],
                    ['Opposite side', false],
                    ['Perpendicular', false],
                ],
                'solution' => "Step 1: The fixed distance from the centre to any point on the circle is the radius.\nAnswer: Radius",
            ],
            [
                'name' => '[Board S4] Q2. If a point Q is 4 cm from P and R is also 4 cm from P, then Q and R both lie on:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The same circle with centre P and radius 4 cm', true],
                    ['A square of side 4 cm', false],
                    ['Two different circles of radii 4 cm and 8 cm', false],
                    ['The same straight line always', false],
                ],
                'solution' => "Step 1: Every point at distance 4 cm from P lies on the circle centred at P with radius 4 cm.\nAnswer: The same circle with centre P and radius 4 cm",
            ],
            [
                'name' => '[Board S4] Q3. In "A Person" (Solution page 8), if the circular head has radius 2 cm and the square body has side 4 cm, how wide is the circular head compared to the square body?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Same width (diameter 2 × 2 = 4 cm)', true],
                    ['Half the width (2 cm)', false],
                    ['Double the width (8 cm)', false],
                    ['1 cm wide', false],
                ],
                'solution' => "Step 1: Diameter of circle = 2 × 2 cm = 4 cm, matching the 4 cm square body.\nAnswer: Same width (diameter 2 × 2 = 4 cm)",
            ],
            [
                'name' => '[Board S4] Q4. Which of the following is a VALID name for rectangle PQRS (vertices in cyclic order P-Q-R-S)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['QRSP', true],
                    ['PRQS', false],
                    ['PSQR', false],
                    ['PQSR', false],
                ],
                'solution' => "Step 1: QRSP follows the corners in cyclic order around the rectangle.\nAnswer: QRSP",
            ],
            [
                'name' => '[Board S4] Q5. If a rectangle is rotated by 30° on dot paper, which property changes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Neither side lengths nor angles change (only its orientation on the page)', true],
                    ['All angles become 30°', false],
                    ['Opposite sides become unequal', false],
                    ['Diagonals become unequal', false],
                ],
                'solution' => "Step 1: Rotation changes orientation only; lengths and 90° angles remain unchanged.\nAnswer: Neither side lengths nor angles change (only its orientation on the page)",
            ],
            [
                'name' => '[Board S4] Q6. In the dot-grid collection on page 194 (shapes A, B, C, D), why are B, C, and D NOT squares?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Either their adjacent sides are unequal or their angles are not 90°', true],
                    ['Because they are rotated', false],
                    ['Because they are drawn on dot paper', false],
                    ['Because they have 4 vertices', false],
                ],
                'solution' => "Step 1: Only shape A satisfies both S1 (all sides equal) and S2 (all angles 90°).\nAnswer: Either their adjacent sides are unequal or their angles are not 90°",
            ],
            [
                'name' => '[Board S4] Q7. In Step 3 (Method 2) of constructing square PQRS of side 6 cm, how is point S marked on the perpendicular through P?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Using a compass opened to 6 cm with tip at P', true],
                    ['Using a protractor at 60°', false],
                    ['By guessing the midpoint', false],
                    ['By drawing a 12 cm arc from Q', false],
                ],
                'solution' => "Step 1: Open compass to 6 cm, place tip at P, and mark S on the perpendicular.\nAnswer: Using a compass opened to 6 cm with tip at P",
            ],
            [
                'name' => '[Board S4] Q8. In rectangle ABCD (AB = 7 cm, BC = 4 cm), when X on AD and Y on BC are placed at X = A and Y = C, what is XY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Diagonal AC (maximum distance)', true],
                    ['Side AB (7 cm)', false],
                    ['Side BC (4 cm)', false],
                    ['Zero', false],
                ],
                'solution' => "Step 1: A and C are opposite vertices, so XY = AC (the diagonal).\nAnswer: Diagonal AC (maximum distance)",
            ],
            [
                'name' => '[Board S4] Q9. In rectangle ABCD (AB = 7 cm, BC = 4 cm), if X is 2 cm from A and Y is 4 cm from B, XY = 7.3 cm. Why is XY > 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because X and Y are at different distances from A and B, making XY slanted', true],
                    ['Because AB is 7.3 cm', false],
                    ['Because 2 + 4 = 6', false],
                    ['Because BC is 7 cm', false],
                ],
                'solution' => "Step 1: Only when AX = BY is XY perpendicular to AD and BC (7 cm); otherwise it is slanted and longer.\nAnswer: Because X and Y are at different distances from A and B, making XY slanted",
            ],
            [
                'name' => '[Board S4] Q10. Which rectangle dimensions CAN be divided into 3 identical squares?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 cm × 3 cm', true],
                    ['7 cm × 2 cm', false],
                    ['8 cm × 4 cm', false],
                    ['4 cm × 2.5 cm', false],
                ],
                'solution' => "Step 1: Length 9 cm = 3 × breadth 3 cm, so it splits into three 3 cm × 3 cm squares.\nAnswer: 9 cm × 3 cm",
            ],
            [
                'name' => '[Board S4] Q11. In "Falling Squares" (page 202), three identical squares of side 4 cm are aligned diagonally corner-to-corner. What is the total height of the figure?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm (4 + 4 + 4)', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: Three 4 cm squares stacked corner-to-corner span 4 + 4 + 4 = 12 cm vertically.\nAnswer: 12 cm (4 + 4 + 4)",
            ],
            [
                'name' => '[Board S4] Q12. In a rectangle PQRS, diagonals PR and QS are drawn. If PR = 9 cm, what is the length of QS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 cm', true],
                    ['4.5 cm', false],
                    ['18 cm', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: Both diagonals of a rectangle have the same length, so QS = PR = 9 cm.\nAnswer: 9 cm",
            ],
            [
                'name' => '[Board S4] Q13. In rectangle ABCD, diagonal AC divides ∠A into two equal parts. What is each part?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45° and 45° (and ABCD is a square)', true],
                    ['60° and 30°', false],
                    ['50° and 40°', false],
                    ['90° and 90°', false],
                ],
                'solution' => "Step 1: Half of 90° is 45°, which happens only when ABCD is a square.\nAnswer: 45° and 45° (and ABCD is a square)",
            ],
            [
                'name' => '[Board S4] Q14. In constructing a rectangle with side AB = 3 cm and diagonal BD = 7 cm, which point is located using a 7 cm compass arc from B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Point D on the perpendicular through A', true],
                    ['Point A on the base', false],
                    ['Point B itself', false],
                    ['Midpoint of AB', false],
                ],
                'solution' => "Step 1: Point D lies on the perpendicular at A and is 7 cm from B.\nAnswer: Point D on the perpendicular through A",
            ],
            [
                'name' => '[Board S4] Q15. In the House construction (5 cm border), how is the curved arc BC drawn once A is found?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['With compass tip at A and radius 5 cm', true],
                    ['With compass tip at D and radius 5 cm', false],
                    ['With compass tip at E and radius 2 cm', false],
                    ['With a straight ruler', false],
                ],
                'solution' => "Step 1: Since AB = AC = 5 cm, an arc centred at A with radius 5 cm passes through B and C.\nAnswer: With compass tip at A and radius 5 cm",
            ],
            [
                'name' => '[Board S4] Q16. In the House construction (page 211), what is the size of the door at the bottom edge DE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm wide × 2 cm tall', true],
                    ['5 cm wide × 5 cm tall', false],
                    ['2 cm wide × 2 cm tall', false],
                    ['3 cm wide × 4 cm tall', false],
                ],
                'solution' => "Step 1: Page 211 shows the door inside the 5 cm house has width 1 cm and height 2 cm.\nAnswer: 1 cm wide × 2 cm tall",
            ],
            [
                'name' => '[Board S4] Q17. In the "Eyes" construction (page 215), what shape do the two arcs of one eye form together?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A symmetrical figure (lens-like eye outline)', true],
                    ['A square', false],
                    ['A straight line', false],
                    ['A right triangle', false],
                ],
                'solution' => "Step 1: The upper and lower arcs together form a symmetrical eye outline.\nAnswer: A symmetrical figure (lens-like eye outline)",
            ],
            [
                'name' => '[Board S4] Q18. A 4-sided figure has all four sides equal to 5 cm, and one angle is 70°. This figure is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A rhombus (not a square)', true],
                    ['A square', false],
                    ['A rectangle with unequal sides', false],
                    ['Impossible to construct', false],
                ],
                'solution' => "Step 1: Equal sides with angles ≠ 90° define a rhombus, not a square.\nAnswer: A rhombus (not a square)",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): It is impossible to construct a 4-sided figure where all four angles are 90° and opposite sides are unequal.\nReason (R): Four 90° angles force opposite sides to be parallel and equal in length.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Any quadrilateral with four 90° angles is a rectangle, whose opposite sides must be equal.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A rhombus of side 5 cm has all angles equal to 90°.\nReason (R): A 4-sided figure with all sides equal and all angles 90° is a square.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A rhombus need not have 90° angles (that is a square), so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. If a central line AB in "Wavy Wave" is 12 cm long and has two identical half-circles, find AX and the compass radius.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['AX = 6 cm, Radius = 3 cm', true],
                    ['AX = 3 cm, Radius = 6 cm', false],
                    ['AX = 6 cm, Radius = 6 cm', false],
                    ['AX = 4 cm, Radius = 2 cm', false],
                ],
                'solution' => "Step 1: AX = 12 ÷ 2 = 6 cm (diameter); Radius = 6 ÷ 2 = 3 cm.\nAnswer: AX = 6 cm, Radius = 3 cm",
            ],
            [
                'name' => '[Board S4] Q22. Give two valid names and two invalid names for square PQRS (corners in cyclic order P-Q-R-S).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Valid: SPQR, QRSP; Invalid: PQSR, PRQS', true],
                    ['Valid: PQSR, PRQS; Invalid: SPQR, QRSP', false],
                    ['Valid: PQRS, PRSQ; Invalid: RSPQ, QPSR', false],
                    ['All 4 combinations are valid', false],
                ],
                'solution' => "Step 1: Valid names follow cyclic order (SPQR, QRSP); invalid names jump across diagonals (PQSR, PRQS).\nAnswer: Valid: SPQR, QRSP; Invalid: PQSR, PRQS",
            ],
            [
                'name' => '[Board S4] Q23. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X is 1 cm from A on AD and Y is 1 cm from B on BC. What is XY and what is the shape ABYX?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['XY = 7 cm; ABYX is a rectangle', true],
                    ['XY = 1 cm; ABYX is a square', false],
                    ['XY = 4 cm; ABYX is a triangle', false],
                    ['XY = 8 cm; ABYX is a rhombus', false],
                ],
                'solution' => "Step 1: AX = BY = 1 cm makes ABYX a rectangle with XY = AB = 7 cm.\nAnswer: XY = 7 cm; ABYX is a rectangle",
            ],
            [
                'name' => '[Board S4] Q24. Why can a 4 cm × 2.5 cm rectangle NOT be divided into 2 identical squares?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because 2 identical squares of side 2.5 cm require length 5 cm, not 4 cm', true],
                    ['Because 2.5 cm cannot be drawn', false],
                    ['Because 4 is even', false],
                    ['It can be divided into two 2 cm × 2 cm squares', false],
                ],
                'solution' => "Step 1: Length must equal 2 × breadth = 2 × 2.5 = 5 cm ≠ 4 cm.\nAnswer: Because 2 identical squares of side 2.5 cm require length 5 cm, not 4 cm",
            ],
            [
                'name' => '[Board S4] Q25. In a rectangle, one diagonal splits a 90° corner angle into 30° and x°. Find x° and state the angle opposite to x° in the other corner.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 60°; opposite alternate angle is also 60°', true],
                    ['x = 30°; opposite alternate angle is 30°', false],
                    ['x = 45°; opposite alternate angle is 45°', false],
                    ['x = 50°; opposite alternate angle is 40°', false],
                ],
                'solution' => "Step 1: x = 90° − 30° = 60°.\nStep 2: Alternate interior angles formed by the diagonal are equal (60°).\nAnswer: x = 60°; opposite alternate angle is also 60°",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Explain how to construct a rectangle of sides 2 cm and 10 cm (page 197, Q2) and verify both R1 and R2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw PQ=10 cm; draw 90° perpendiculars at P and Q; mark PS=2 cm and QR=2 cm; join RS. Verify PQ=SR=10 cm, PS=QR=2 cm (R1) and all 4 angles = 90° (R2)', true],
                    ['Draw PQ=10 cm and PS=2 cm at 45°', false],
                    ['Draw a square of side 10 cm', false],
                    ['Draw two 2 cm circles 10 cm apart', false],
                ],
                'solution' => "Step 1: Draw PQ = 10 cm, perpendiculars at P and Q, mark S and R at 2 cm, join RS.\nStep 2: Check opposite sides (10 cm, 2 cm) and all 90° angles.\nAnswer: Draw PQ=10 cm; draw 90° perpendiculars at P and Q; mark PS=2 cm and QR=2 cm; join RS. Verify PQ=SR=10 cm, PS=QR=2 cm (R1) and all 4 angles = 90° (R2)",
            ],
            [
                'name' => '[Board S4] Q27. Describe how to construct "Square with a Hole" (page 203, Q4) of side 6 cm with a centred circular hole of radius 1.5 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Construct the 6 cm square; draw its two diagonals lightly to find their intersection (centre); open compass to 1.5 cm and draw the circle at that centre', true],
                    ['Draw a 1.5 cm circle first and guess a 6 cm square around it', false],
                    ['Place the compass tip at one corner of the 6 cm square', false],
                    ['Draw four circles at the midpoints of the sides', false],
                ],
                'solution' => "Step 1: Construct the 6 cm square.\nStep 2: Locate its centre where the two diagonals intersect.\nStep 3: Draw the circle of radius 1.5 cm from that centre.\nAnswer: Construct the 6 cm square; draw its two diagonals lightly to find their intersection (centre); open compass to 1.5 cm and draw the circle at that centre",
            ],
            [
                'name' => '[Board S4] Q28. Describe how "Falling Squares" (page 202) with sides 7 cm, 5 cm, and 3 cm are aligned, and state the order of drawing them.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw the 7 cm square first; from its top-right corner as bottom-left corner, construct the 5 cm square; from the 5 cm square’s top-right corner, construct the 3 cm square', true],
                    ['Draw all three squares with the same bottom-left corner', false],
                    ['Draw the 3 cm square inside the 7 cm square', false],
                    ['Place them 2 cm apart with gaps', false],
                ],
                'solution' => "Step 1: Each smaller square shares its bottom-left corner with the top-right corner of the previous square.\nAnswer: Draw the 7 cm square first; from its top-right corner as bottom-left corner, construct the 5 cm square; from the 5 cm square’s top-right corner, construct the 3 cm square",
            ],
            [
                'name' => '[Board S4] Q29. Write the steps to construct a rectangle where one diagonal divides the opposite angles into 45° and 45° (page 211, Q2). What do you observe about its sides?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw AB; draw perpendicular at B; draw 45° ray from A to meet it at C; complete D. Observation: all four sides are equal (it is a square)', true],
                    ['Draw AB and 60° ray at A; opposite sides are unequal', false],
                    ['Draw AB and 45° rays at both A and B; length is twice breadth', false],
                    ['It forms a rhombus with 60° angles', false],
                ],
                'solution' => "Step 1: Constructing ∠CAB = 45° with ∠B = 90° makes BC = AB.\nStep 2: Completing the rectangle gives all four sides equal (a square).\nAnswer: Draw AB; draw perpendicular at B; draw 45° ray from A to meet it at C; complete D. Observation: all four sides are equal (it is a square)",
            ],
            [
                'name' => '[Board S4] Q30. Explain how to locate point A in the House construction (5 cm border) using Method 1 (two full circles) vs Method 2 (two arcs), and why Method 2 is preferred.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Method 1 draws two full 5 cm circles from B and C; Method 2 draws only short intersecting 5 cm arcs above BC. Method 2 gives the same point A without cluttering the drawing', true],
                    ['Method 1 gives a different point A than Method 2', false],
                    ['Method 2 uses a 10 cm radius', false],
                    ['Method 1 does not use a compass', false],
                ],
                'solution' => "Step 1: Both methods find the intersection 5 cm from B and C.\nStep 2: Drawing only arcs avoids unnecessary lines across the house.\nAnswer: Method 1 draws two full 5 cm circles from B and C; Method 2 draws only short intersecting 5 cm arcs above BC. Method 2 gives the same point A without cluttering the drawing",
            ],
            [
                'name' => '[Board S4] Q31. On a dot grid, draw/describe how to place 3 rotated squares/rectangles with corners on the dots, and state how to verify each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Choose corners using matching (horizontal, vertical) step vectors (e.g. (2,1) and (−1,2) for a square, or (3,1) and (−1,3) for a rectangle) so adjacent sides are perpendicular and opposite/all sides are equal', true],
                    ['Place corners randomly off the dots', false],
                    ['Only draw horizontal and vertical lines', false],
                    ['Use 3 corners instead of 4', false],
                ],
                'solution' => "Step 1: Using perpendicular dot-grid step vectors guarantees 90° angles and exact side lengths.\nAnswer: Choose corners using matching (horizontal, vertical) step vectors (e.g. (2,1) and (−1,2) for a square, or (3,1) and (−1,3) for a rectangle) so adjacent sides are perpendicular and opposite/all sides are equal",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Describe the full construction of a rectangle ACDF that can be divided into two identical squares ABEF and BCDE (pages 199–201) without using a ruler to measure side lengths.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw rough diagram with tick marks; draw arbitrary segment AF; draw perpendicular through A; use compass set to AF to mark B (AB=AF) and C (BC=AF); draw perpendiculars at F and C (or transfer AF along F) to mark E, D; join BE and CD', true],
                    ['Measure AF=4 cm and AC=10 cm with a ruler', false],
                    ['Draw two separate circles and join their centres', false],
                    ['Draw a triangle and divide it into 2 squares', false],
                ],
                'solution' => "Step 1: Draw arbitrary vertical AF and a perpendicular ray at A.\nStep 2: Transfer length AF with a compass twice to get B and C.\nStep 3: Construct perpendiculars at F and C (or use compass) to locate E and D, and join BE, CD.\nAnswer: Draw rough diagram with tick marks; draw arbitrary segment AF; draw perpendicular through A; use compass set to AF to mark B (AB=AF) and C (BC=AF); draw perpendiculars at F and C (or transfer AF along F) to mark E, D; join BE and CD",
            ],
            [
                'name' => '[Board S4] Q33. Write the step-by-step construction of a rectangle ABCD with side CD = 5 cm and diagonal BD = 7 cm (pages 208–210), explaining both Step 3 Method 1 (full circle) and Method 2 (arc).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1: Draw DC=5 cm; Step 2: Draw perpendicular l at C; Step 3: Draw circle (Method 1) or arc (Method 2) of radius 7 cm centred at D to cut l at B; Step 4: Draw perpendiculars at D and B to meet at A', true],
                    ['Draw DC=5 cm and CB=7 cm along l', false],
                    ['Draw BD=7 cm and mark 45° angles', false],
                    ['Draw DC=5 cm and 7 cm circle at C', false],
                ],
                'solution' => "Step 1: Base DC = 5 cm.\nStep 2: Perpendicular line l at C.\nStep 3: 7 cm circle/arc centred at D cuts l at B.\nStep 4: Perpendiculars at D and B intersect at A.\nAnswer: Step 1: Draw DC=5 cm; Step 2: Draw perpendicular l at C; Step 3: Draw circle (Method 1) or arc (Method 2) of radius 7 cm centred at D to cut l at B; Step 4: Draw perpendiculars at D and B to meet at A",
            ],
            [
                'name' => '[Board S4] Q34. Explain the diagonal angle-splitting exploration (page 204): in rectangle PQRS with diagonals PR and QS, list the parameters to track, identify equal angle pairs, and state the general laws observed for rectangles vs squares.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Track side lengths and the 8 angles (a–h) at the corners; each corner pair sums to 90° (a+b=c+d=e+f=g+h=90°), alternate angles are equal (c=h, d=g, a=f, b=e), diagonals are equal, and all 8 angles equal 45° only in a square', true],
                    ['All 8 angles are always 45° in every rectangle', false],
                    ['Diagonals are equal only when sides are 6 cm', false],
                    ['Corner angle pairs sum to 180°', false],
                ],
                'solution' => "Step 1: Track side lengths and angles a–h.\nStep 2: Each corner splits into two angles summing to 90°; opposite alternate angles are equal; diagonals are equal.\nStep 3: In a square, all 8 angles equal 45°.\nAnswer: Track side lengths and the 8 angles (a–h) at the corners; each corner pair sums to 90° (a+b=c+d=e+f=g+h=90°), alternate angles are equal (c=h, d=g, a=f, b=e), diagonals are equal, and all 8 angles equal 45° only in a square",
            ],
            [
                'name' => '[Board S4] Q35. Write the complete instructions to construct the "Bigger House" (page 215, Q1, Solution page 7) where all outer border lines are 7 cm and the door is 2 cm × 3 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw DE=7 cm; draw perpendicular walls BD=7 cm and CE=7 cm; draw centred door 2 cm × 3 cm on DE; draw 7 cm arcs from B and C intersecting at A and join AB, AC; draw arc BC with centre A and radius 7 cm', true],
                    ['Draw DE=5 cm and roof sides 7 cm', false],
                    ['Draw triangle ABC first with 5 cm sides', false],
                    ['Draw a 7 cm circle and put a 2×3 cm door inside', false],
                ],
                'solution' => "Step 1: Base DE = 7 cm, perpendicular walls BD = CE = 7 cm, door 2 cm × 3 cm.\nStep 2: Intersect 7 cm arcs from B and C at A; join AB and AC.\nStep 3: Draw arc BC using centre A and radius 7 cm.\nAnswer: Draw DE=7 cm; draw perpendicular walls BD=7 cm and CE=7 cm; draw centred door 2 cm × 3 cm on DE; draw 7 cm arcs from B and C intersecting at A and join AB, AC; draw arc BC with centre A and radius 7 cm",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Circle Construction (Page 188–189):\nA student marks point P in a notebook and wants to mark all points 4 cm away from P.\n(i) How is the compass set to 4 cm?\n(ii) If two points Q and R are marked on the resulting circle, what are the lengths PQ and PR?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Open compass against a ruler so tip-to-pencil distance is 4 cm; (ii) PQ = 4 cm and PR = 4 cm', true],
                    ['(i) Open compass to 8 cm; (ii) PQ = 4 cm, PR = 8 cm', false],
                    ['(i) Use a protractor to set 4 cm; (ii) PQ + PR = 4 cm', false],
                    ['(i) Open compass to 2 cm; (ii) PQ = 2 cm', false],
                ],
                'solution' => "Step 1: Set compass span to 4 cm using a ruler.\nStep 2: Every point on the circle is 4 cm from P, so PQ = PR = 4 cm.\nAnswer: (i) Open compass against a ruler so tip-to-pencil distance is 4 cm; (ii) PQ = 4 cm and PR = 4 cm",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — A Square within a Rectangle (Page 201):\nA student constructs an 8 cm × 4 cm rectangle and wants to construct a square inside it sharing the exact same centre.\n(i) What must be the side length of the inner square?\n(ii) How far from the left corner of the 8 cm side should the square’s left vertical edge be drawn?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 cm; (ii) 2 cm from the left edge (leaving 2 cm on the right as well)', true],
                    ['(i) 8 cm; (ii) 0 cm', false],
                    ['(i) 2 cm; (ii) 3 cm', false],
                    ['(i) 4 cm; (ii) 4 cm from the left edge', false],
                ],
                'solution' => "Step 1: The square fits the 4 cm breadth, so side = 4 cm.\nStep 2: (8 − 4) ÷ 2 = 2 cm margin on left and right.\nAnswer: (i) 4 cm; (ii) 2 cm from the left edge (leaving 2 cm on the right as well)",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Constructing a Rhombus (Page 215–216):\nGiven AB = 5 cm and AC = 5 cm meeting at an acute angle at A, a student wants a 4th point D that is 5 cm from both B and C.\n(i) How can point D be located using a compass?\n(ii) What is the name of the resulting 4-sided figure ABDC?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Draw 5 cm arcs from B and C to intersect at D; (ii) A rhombus (all sides 5 cm, not a square)', true],
                    ['(i) Draw 10 cm arcs from A; (ii) A rectangle', false],
                    ['(i) Extend AB by 5 cm; (ii) A triangle', false],
                    ['(i) Draw a circle at A; (ii) A square', false],
                ],
                'solution' => "Step 1: Intersecting 5 cm arcs from B and C locate D at 5 cm from both.\nStep 2: All 4 sides are 5 cm with non-90° angles, forming a rhombus.\nAnswer: (i) Draw 5 cm arcs from B and C to intersect at D; (ii) A rhombus (all sides 5 cm, not a square)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Playing with Constructions, Board Set-4',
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
