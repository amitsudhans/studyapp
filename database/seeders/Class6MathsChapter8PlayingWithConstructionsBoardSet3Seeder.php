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

class Class6MathsChapter8PlayingWithConstructionsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which instrument is primarily used to draw circles and transfer equal lengths without a ruler?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Compass', true],
                    ['Protractor', false],
                    ['Set square', false],
                    ['Eraser', false],
                ],
                'solution' => "Step 1: A compass draws circles/arcs and transfers equal lengths accurately.\nAnswer: Compass",
            ],
            [
                'name' => '[Board S3] Q2. If the distance from centre P to a point on a circle is 4 cm, what is the distance from P to any other point on the same circle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal to 4 cm', true],
                    ['Less than 4 cm', false],
                    ['Greater than 4 cm', false],
                    ['8 cm', false],
                ],
                'solution' => "Step 1: All points on a circle are equidistant (radius = 4 cm) from its centre.\nAnswer: Equal to 4 cm",
            ],
            [
                'name' => '[Board S3] Q3. In "Wavy Wave" with central line AB = 10 cm (two equal half-circles), what should be the radius in the compass?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2.5 cm', true],
                    ['5 cm', false],
                    ['10 cm', false],
                    ['2 cm', false],
                ],
                'solution' => "Step 1: Each half-circle spans 10 ÷ 2 = 5 cm (diameter), so radius = 5 ÷ 2 = 2.5 cm.\nAnswer: 2.5 cm",
            ],
            [
                'name' => '[Board S3] Q4. How many valid ways can we name a rectangle ABCD by travelling around its corners (both directions)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 ways (ABCD, BCDA, CDAB, DABC, ADCB, DCBA, CBAD, BADC)', true],
                    ['2 ways only', false],
                    ['4 ways only', false],
                    ['24 ways', false],
                ],
                'solution' => "Step 1: 4 starting corners × 2 directions (clockwise/anticlockwise) = 8 valid cyclic names.\nAnswer: 8 ways (ABCD, BCDA, CDAB, DABC, ADCB, DCBA, CBAD, BADC)",
            ],
            [
                'name' => '[Board S3] Q5. Which statement is TRUE about a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every square is also a rectangle (opposite sides equal, all angles 90°)', true],
                    ['No square can be called a rectangle', false],
                    ['A square has unequal adjacent sides', false],
                    ['A square has 60° angles when rotated', false],
                ],
                'solution' => "Step 1: A square satisfies both rectangle properties R1 and R2, plus all 4 sides equal.\nAnswer: Every square is also a rectangle (opposite sides equal, all angles 90°)",
            ],
            [
                'name' => '[Board S3] Q6. In Fig. 8.3 (page 192), four small squares are placed around a central rectangle. How are they positioned on dot paper (Solution page 2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Symmetrically at one dot distance diagonally from each corner of the rectangle', true],
                    ['All four stacked on top of one corner', false],
                    ['Inside the rectangle', false],
                    ['Randomly without alignment', false],
                ],
                'solution' => "Step 1: Leave one dot distance diagonally from each corner of the rectangle to place the four squares symmetrically.\nAnswer: Symmetrically at one dot distance diagonally from each corner of the rectangle",
            ],
            [
                'name' => '[Board S3] Q7. In Step 5 of constructing square PQRS of side 6 cm, why is a compass convenient for marking R?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['With radius 6 cm already set, we can mark 6 cm along the perpendicular from Q directly', true],
                    ['It measures 90° angles without a protractor', false],
                    ['It erases extra lines', false],
                    ['It draws straight lines', false],
                ],
                'solution' => "Step 1: Keeping the compass set to 6 cm lets us mark QR = 6 cm on the perpendicular at Q.\nAnswer: With radius 6 cm already set, we can mark 6 cm along the perpendicular from Q directly",
            ],
            [
                'name' => '[Board S3] Q8. In rectangle ABCD (AB = 7 cm, BC = 4 cm), if X = A and Y = B, what is the length XY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm', true],
                    ['4 cm', false],
                    ['0 cm', false],
                    ['11 cm', false],
                ],
                'solution' => "Step 1: When X = A and Y = B, XY is the side AB = 7 cm.\nAnswer: 7 cm",
            ],
            [
                'name' => '[Board S3] Q9. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X is 1.5 cm from A and Y is 1.5 cm from B. What is XY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm', true],
                    ['8.5 cm', false],
                    ['5.5 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: Since AX = BY = 1.5 cm, ABYX is a rectangle, so XY = AB = 7 cm.\nAnswer: 7 cm",
            ],
            [
                'name' => '[Board S3] Q10. To construct a rectangle ACDF made of two identical squares ABEF and BCDE, if AF = 4 cm, what must AC be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['12 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: AC = AB + BC = AF + AF = 4 + 4 = 8 cm.\nAnswer: 8 cm",
            ],
            [
                'name' => '[Board S3] Q11. In "A Square within a Rectangle" (8 cm × 4 cm, page 201), what is the side length of the central square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cm', true],
                    ['8 cm', false],
                    ['2 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: The square fits the 4 cm height of the rectangle, so its side is 4 cm.\nAnswer: 4 cm",
            ],
            [
                'name' => '[Board S3] Q12. In "Square with Curves" (page 203), the outer square has side 8 cm and 4 arcs bulge uniformly from each side. How many corners does the outer square have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 corners with 90° angles', true],
                    ['8 corners', false],
                    ['2 corners', false],
                    ['0 corners', false],
                ],
                'solution' => "Step 1: The outer boundary is a standard 8 cm × 8 cm square with 4 right-angled corners.\nAnswer: 4 corners with 90° angles",
            ],
            [
                'name' => '[Board S3] Q13. In rectangle PQRS, diagonal PR divides ∠P into c and d, and ∠R into g and h. Which pair of angles is equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['c = h and d = g (alternate angles)', true],
                    ['c = 90° and d = 90°', false],
                    ['c + g = 180°', false],
                    ['No angles are equal', false],
                ],
                'solution' => "Step 1: Parallel opposite sides make alternate angles equal: c = h and d = g.\nAnswer: c = h and d = g (alternate angles)",
            ],
            [
                'name' => '[Board S3] Q14. Can a rectangle have a diagonal that divides opposite angles into 60° and 40°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 60° + 40° = 100° ≠ 90°', true],
                    ['Yes, any two angles work', false],
                    ['Yes, if the sides are 5 cm and 7 cm', false],
                    ['Only in a square', false],
                ],
                'solution' => "Step 1: The two parts must sum to the rectangle's corner angle of 90°.\nAnswer: No, because 60° + 40° = 100° ≠ 90°",
            ],
            [
                'name' => '[Board S3] Q15. When constructing a rectangle with side CD = 5 cm and diagonal BD = 7 cm, which step comes FIRST?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Draw the base line segment CD = 5 cm', true],
                    ['Draw a circle of radius 12 cm', false],
                    ['Join AB without finding A or B', false],
                    ['Draw a 60° angle at C', false],
                ],
                'solution' => "Step 1: Start by drawing the known base CD = 5 cm.\nAnswer: Draw the base line segment CD = 5 cm",
            ],
            [
                'name' => '[Board S3] Q16. In the House figure (page 211), what is the shape of the region below BC (bounded by BD, DE, EC)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A 5 cm × 5 cm square (with a curved top arc BC)', true],
                    ['A 10 cm × 5 cm rectangle', false],
                    ['An equilateral triangle', false],
                    ['A circle', false],
                ],
                'solution' => "Step 1: DE = 5 cm, BD = 5 cm, CE = 5 cm with right angles at D and E form a 5 cm square base.\nAnswer: A 5 cm × 5 cm square (with a curved top arc BC)",
            ],
            [
                'name' => '[Board S3] Q17. In the House figure (page 211), triangle ABC has AB = 5 cm, AC = 5 cm, and BC = 5 cm. What kind of triangle is ABC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An equilateral triangle', true],
                    ['A right-angled triangle', false],
                    ['A scalene triangle', false],
                    ['An obtuse triangle', false],
                ],
                'solution' => "Step 1: All three sides AB, AC, and BC equal 5 cm, so ABC is an equilateral triangle.\nAnswer: An equilateral triangle",
            ],
            [
                'name' => '[Board S3] Q18. What is the main difference between a square and a rhombus?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both have 4 equal sides, but a square must have all angles 90° while a rhombus need not', true],
                    ['A rhombus has unequal sides', false],
                    ['A square has 5 sides', false],
                    ['A rhombus has 90° angles and unequal sides', false],
                ],
                'solution' => "Step 1: Both have 4 equal sides; a square additionally requires all angles to be 90°.\nAnswer: Both have 4 equal sides, but a square must have all angles 90° while a rhombus need not",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): In rectangle ABCD, the two diagonals AC and BD are equal in length.\nReason (R): Opposite sides of a rectangle are equal and all corner angles are 90°.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Symmetry of equal opposite sides and 90° angles ensures both diagonals have equal length.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): In rectangle ABCD (AB = 7 cm, BC = 4 cm), XY is always 7 cm regardless of where X and Y are placed on AD and BC.\nReason (R): XY equals 7 cm only when AX = BY (making ABYX a rectangle).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: When AX ≠ BY, XY is slanted and longer than 7 cm (up to diagonal BD), so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. State the two properties (S1 and S2) of a square and the two properties (R1 and R2) of a rectangle.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Square: all sides equal, all angles 90°; Rectangle: opposite sides equal, all angles 90°', true],
                    ['Square: opposite sides unequal; Rectangle: all sides equal', false],
                    ['Square: all angles 60°; Rectangle: all angles 45°', false],
                    ['Both have 3 sides and 3 angles', false],
                ],
                'solution' => "Step 1: S1: all sides equal, S2: all angles 90°; R1: opposite sides equal, R2: all angles 90°.\nAnswer: Square: all sides equal, all angles 90°; Rectangle: opposite sides equal, all angles 90°",
            ],
            [
                'name' => '[Board S3] Q22. In rectangle ABCD (AB = 7 cm, BC = 4 cm), what is the minimum possible length of XY (with X on AD, Y on BC) and when does it occur?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Minimum XY = 7 cm, occurring whenever AX = BY', true],
                    ['Minimum XY = 4 cm, occurring when X = A and Y = C', false],
                    ['Minimum XY = 0 cm, occurring when X = D and Y = B', false],
                    ['Minimum XY = 7.4 cm, occurring when AX = 5 mm', false],
                ],
                'solution' => "Step 1: Minimum distance between opposite sides AD and BC is AB = 7 cm, achieved whenever AX = BY.\nAnswer: Minimum XY = 7 cm, occurring whenever AX = BY",
            ],
            [
                'name' => '[Board S3] Q23. How do we transfer the length of segment AF onto a perpendicular line using a compass without a ruler?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Place the compass tip at A and pencil at F to match length AF, then rotate/swing to mark B on the perpendicular', true],
                    ['Estimate the length by eye', false],
                    ['Use a protractor to measure centimetres', false],
                    ['Fold the paper three times', false],
                ],
                'solution' => "Step 1: Open the compass to span AF, keep the tip at A, and cut an arc on the perpendicular line to get B.\nAnswer: Place the compass tip at A and pencil at F to match length AF, then rotate/swing to mark B on the perpendicular",
            ],
            [
                'name' => '[Board S3] Q24. In "A Square within a Rectangle" (8 cm × 4 cm), how far are the left and right edges of the inner square from the outer rectangle’s vertical sides?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 cm from the left edge and 2 cm from the right edge', true],
                    ['4 cm from the left edge and 4 cm from the right edge', false],
                    ['1 cm from the left edge and 3 cm from the right edge', false],
                    ['0 cm from both edges', false],
                ],
                'solution' => "Step 1: (8 − 4) ÷ 2 = 2 cm on each side.\nAnswer: 2 cm from the left edge and 2 cm from the right edge",
            ],
            [
                'name' => '[Board S3] Q25. Explain how to find the centre of a square to draw a centred circular hole inside it.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Join the two pairs of opposite vertices (draw both diagonals); their intersection point is the centre', true],
                    ['Join midpoints of adjacent sides only', false],
                    ['Use any vertex as the centre', false],
                    ['Measure 1 cm from any edge', false],
                ],
                'solution' => "Step 1: The diagonals of a square bisect each other at its exact geometric centre.\nAnswer: Join the two pairs of opposite vertices (draw both diagonals); their intersection point is the centre",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Describe how to draw "A Person" (page 190, Solution page 8) using a ruler and compass, including the circular head (radius 2 cm), square body (4 cm), and curved neck.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw a 4 cm square (with an inward curved arc at the top using a compass centred above it), draw a vertical neck segment, and draw a 2 cm radius circle for the head', true],
                    ['Draw two triangles and a square', false],
                    ['Draw a 4 cm circle and a 2 cm square', false],
                    ['Draw three parallel lines without a compass', false],
                ],
                'solution' => "Step 1: Construct a 4 cm square body with its top edge replaced by a downward-curving arc.\nStep 2: Draw a vertical neck line and a circle of radius 2 cm at the top.\nAnswer: Draw a 4 cm square (with an inward curved arc at the top using a compass centred above it), draw a vertical neck segment, and draw a 2 cm radius circle for the head",
            ],
            [
                'name' => '[Board S3] Q27. Explain why a rotated square is still a square, and how Fig. 8.3 (rectangle with 4 corner squares) is drawn symmetrically on dot paper.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rotation preserves side lengths and 90° angles; on dot paper, draw the central rectangle and leave 1 dot diagonally from each corner to place the 4 squares', true],
                    ['Rotation changes angles to 45°; place squares inside the rectangle', false],
                    ['Rotation doubles side lengths; draw squares touching the centre', false],
                    ['Only unrotated squares are true squares', false],
                ],
                'solution' => "Step 1: A rotated square still has all sides equal and all angles 90°.\nStep 2: On dot paper, leave one dot diagonally from each corner of the rectangle for symmetrical placement.\nAnswer: Rotation preserves side lengths and 90° angles; on dot paper, draw the central rectangle and leave 1 dot diagonally from each corner to place the 4 squares",
            ],
            [
                'name' => '[Board S3] Q28. Describe the two methods shown in Section 8.5 (page 207) to locate the fourth vertex D once A, B, C of a rectangle are constructed.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Method 1: Draw a perpendicular to BC at C to meet the perpendicular at A. Method 2: Use a compass to mark D on the perpendicular at A such that AD = BC, then join CD', true],
                    ['Method 1: Guess D by eye. Method 2: Measure diagonal AC twice', false],
                    ['Method 1: Draw a 60° angle at C. Method 2: Draw a circle at B', false],
                    ['Both methods require erasing C', false],
                ],
                'solution' => "Step 1: Method 1 uses the 90° angle property at C.\nStep 2: Method 2 uses the equal opposite sides property (AD = BC) with a compass.\nAnswer: Method 1: Draw a perpendicular to BC at C to meet the perpendicular at A. Method 2: Use a compass to mark D on the perpendicular at A such that AD = BC, then join CD",
            ],
            [
                'name' => '[Board S3] Q29. Write the steps to construct a rectangle that can be divided into 3 identical squares (page 199, Solution page 4).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw vertical side b; draw perpendicular at top; use compass to copy length b three times along it; draw perpendiculars at the end and join the bottom edge', true],
                    ['Draw side b and copy it twice', false],
                    ['Draw a circle of radius 3b', false],
                    ['Draw three separate triangles', false],
                ],
                'solution' => "Step 1: Take breadth b, draw perpendiculars, and mark length = 3b using a compass three times.\nStep 2: Complete the rectangle and vertical dividers.\nAnswer: Draw vertical side b; draw perpendicular at top; use compass to copy length b three times along it; draw perpendiculars at the end and join the bottom edge",
            ],
            [
                'name' => '[Board S3] Q30. Construct "Shadings" (page 202, Q3): describe the grid structure of the figure and the orientation of its squares and shaded triangles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A large square divided into a 3×3 grid of 9 smaller squares; 7 squares are split by diagonals into shaded right triangles (vertical/horizontal hatching) while bottom-left 2×2 corner has 2 unshaded/partial squares', true],
                    ['A 2×2 grid of circles', false],
                    ['A 4×4 grid of rectangles only', false],
                    ['A single triangle with no grid', false],
                ],
                'solution' => "Step 1: The outer square is a 3×3 grid of equal smaller squares with diagonal subdivisions and parallel line shadings.\nAnswer: A large square divided into a 3×3 grid of 9 smaller squares; 7 squares are split by diagonals into shaded right triangles (vertical/horizontal hatching) while bottom-left 2×2 corner has 2 unshaded/partial squares",
            ],
            [
                'name' => '[Board S3] Q31. In the "Eyes" construction (page 215), explain why the eye figure requires two compass centres A and B on opposite sides of the eye.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Centre A draws the lower arc curving upward/downward and centre B (symmetrically placed) draws the matching upper arc so both arcs meet cleanly at the corners', true],
                    ['One centre draws a square and the other draws a triangle', false],
                    ['Both centres must be at the exact same point', false],
                    ['They are used to draw straight horizontal lines', false],
                ],
                'solution' => "Step 1: Placing A above and B symmetrically below lets the compass sweep two matching arcs that meet at the left and right corners of the eye.\nAnswer: Centre A draws the lower arc curving upward/downward and centre B (symmetrically placed) draws the matching upper arc so both arcs meet cleanly at the corners",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Write a complete guide to constructing a square PQRS of side 6 cm (Steps 1 to 6, pages 195–196), including how to verify all four properties (sides and angles) at the end.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw PQ=6 cm; draw 90° perpendiculars at P and Q; mark S and R at 6 cm (ruler or compass); join RS. Verify PQ=QR=RS=SP=6 cm and ∠P=∠Q=∠R=∠S=90°', true],
                    ['Draw PQ=6 cm; draw 60° angles at P and Q; mark 6 cm and join RS', false],
                    ['Draw a circle of diameter 6 cm and mark 4 points', false],
                    ['Draw PQ=6 cm and PR=6 cm', false],
                ],
                'solution' => "Step 1: Draw PQ = 6 cm.\nStep 2: Construct 90° at P and Q.\nStep 3: Mark PS = 6 cm and QR = 6 cm.\nStep 4: Join RS and verify RS = 6 cm and ∠R = ∠S = 90°.\nAnswer: Draw PQ=6 cm; draw 90° perpendiculars at P and Q; mark S and R at 6 cm (ruler or compass); join RS. Verify PQ=QR=RS=SP=6 cm and ∠P=∠Q=∠R=∠S=90°",
            ],
            [
                'name' => '[Board S3] Q33. Write the complete construction of a rectangle with side 4 cm and diagonal 8 cm (page 211, Q3), and compare it with constructing a rectangle given two sides (4 cm and 6 cm).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['For 4 cm & diagonal 8 cm: draw PQ=4 cm, perpendicular at P, cut 8 cm arc from Q at S, draw perpendiculars at Q and S to meet at R. Unlike two-side construction, the second side length is found via the diagonal arc', true],
                    ['Both constructions use 60° angles', false],
                    ['For 4 cm & diagonal 8 cm, the second side is 8 cm', false],
                    ['A compass is not needed when a diagonal is given', false],
                ],
                'solution' => "Step 1: Draw PQ = 4 cm and perpendicular at P.\nStep 2: 8 cm arc from Q locates S on the perpendicular.\nStep 3: Complete perpendiculars at Q and S to get R.\nAnswer: For 4 cm & diagonal 8 cm: draw PQ=4 cm, perpendicular at P, cut 8 cm arc from Q at S, draw perpendiculars at Q and S to meet at R. Unlike two-side construction, the second side length is found via the diagonal arc",
            ],
            [
                'name' => '[Board S3] Q34. Explain the "Exploration in Rectangles" (pages 197–199) for rectangle ABCD (AB = 7 cm, BC = 4 cm) with X on AD and Y on BC. State: (a) how XY behaves when AX = BY; (b) when XY is minimum; (c) when XY is maximum; and (d) the shape of ABYX when AX = BY.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) XY stays constant at 7 cm; (b) Minimum XY = 7 cm (when AX = BY); (c) Maximum XY = diagonal AC or BD (at opposite corners); (d) ABYX is a rectangle', true],
                    ['(a) XY changes from 4 to 11 cm; (b) Minimum = 4 cm; (c) Maximum = 7 cm; (d) Square', false],
                    ['(a) XY = 4 cm; (b) Minimum = 0 cm; (c) Maximum = 7 cm; (d) Triangle', false],
                    ['(a) XY = 7.4 cm; (b) Minimum = 7.4 cm; (c) Maximum = 14 cm; (d) Rhombus', false],
                ],
                'solution' => "Step 1: Equal distances AX = BY form rectangle ABYX, keeping XY = AB = 7 cm (the minimum).\nStep 2: Opposite corners (e.g. X=D, Y=B) give the maximum distance = diagonal BD = AC.\nAnswer: (a) XY stays constant at 7 cm; (b) Minimum XY = 7 cm (when AX = BY); (c) Maximum XY = diagonal AC or BD (at opposite corners); (d) ABYX is a rectangle",
            ],
            [
                'name' => '[Board S3] Q35. Explain how to construct a rhombus of side 5 cm (a 4-sided figure with all sides equal that is NOT a square, page 216), and verify why it is not a square.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw AB=5 cm and AC=5 cm at an angle ≠ 90° (e.g. 60°); draw 5 cm arcs from B and C to intersect at D; join BD and CD. All 4 sides are 5 cm, but angles are not 90° so it is not a square', true],
                    ['Draw AB=5 cm and AC=5 cm at 90°; find D at 5 cm', false],
                    ['Draw AB=5 cm and AC=7 cm at 60°', false],
                    ['Draw a circle of radius 5 cm and connect 3 points', false],
                ],
                'solution' => "Step 1: Choose ∠BAC ≠ 90° with AB = AC = 5 cm.\nStep 2: Intersect 5 cm arcs from B and C at D.\nStep 3: Join BD and CD; all 4 sides = 5 cm, angles ≠ 90°, hence a rhombus (not a square).\nAnswer: Draw AB=5 cm and AC=5 cm at an angle ≠ 90° (e.g. 60°); draw 5 cm arcs from B and C to intersect at D; join BD and CD. All 4 sides are 5 cm, but angles are not 90° so it is not a square",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Wavy Wave Construction (Page 191):\nA student draws a central line AB = 8 cm with midpoint X and constructs two half-circles (one above AX, one below XB).\n(i) What is the length of AX and XB?\n(ii) What radius is set on the compass to draw each half-circle?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) AX = XB = 4 cm; (ii) Radius = 2 cm (compass placed at midpoints of AX and XB)', true],
                    ['(i) AX = 2 cm, XB = 6 cm; (ii) Radius = 4 cm', false],
                    ['(i) AX = XB = 4 cm; (ii) Radius = 4 cm', false],
                    ['(i) AX = XB = 8 cm; (ii) Radius = 2 cm', false],
                ],
                'solution' => "Step 1: Midpoint X divides 8 cm into AX = 4 cm and XB = 4 cm.\nStep 2: Each semicircle has diameter 4 cm, so radius = 2 cm.\nAnswer: (i) AX = XB = 4 cm; (ii) Radius = 2 cm (compass placed at midpoints of AX and XB)",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Constructing a Rectangle with Side & Diagonal (Page 208–210):\nA student constructs rectangle ABCD with side DC = 5 cm and diagonal BD = 7 cm.\n(i) After drawing DC = 5 cm and perpendicular line l at C, what geometric shape contains all points 7 cm from D?\n(ii) Why do we draw only an arc near line l in Method 2 instead of the full circle?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) A circle of radius 7 cm centred at D; (ii) Because only the intersection point B on line l is needed', true],
                    ['(i) A square of side 7 cm; (ii) Because a compass cannot draw full circles', false],
                    ['(i) A straight line of 7 cm; (ii) To change the radius to 5 cm', false],
                    ['(i) A circle of radius 5 cm; (ii) To avoid drawing line l', false],
                ],
                'solution' => "Step 1: All points 7 cm from D lie on a circle of radius 7 cm centred at D.\nStep 2: Drawing only the arc near l keeps the construction neat while giving the exact point B.\nAnswer: (i) A circle of radius 7 cm centred at D; (ii) Because only the intersection point B on line l is needed",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Diagonal Angle Splits (Page 204–211):\nIn a rectangle, a diagonal splits each opposite 90° angle into two smaller angles.\n(i) If one part is 45°, what is the other part, and what special shape is the rectangle?\n(ii) If one part is 60°, what is the other part?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 45°, and the rectangle is a square; (ii) 30°', true],
                    ['(i) 45°, and it has unequal sides; (ii) 40°', false],
                    ['(i) 90°, and it is a rhombus; (ii) 30°', false],
                    ['(i) 45°, and it is a square; (ii) 60°', false],
                ],
                'solution' => "Step 1: 90° − 45° = 45° (equal splits happen only in a square).\nStep 2: 90° − 60° = 30°.\nAnswer: (i) 45°, and the rectangle is a square; (ii) 30°",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Playing with Constructions, Board Set-3',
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
