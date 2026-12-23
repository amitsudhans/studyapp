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

class Class6MathsChapter8PlayingWithConstructionsBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. In geometry, what are "curves" as described in Section 8.1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Any shapes drawn on paper with a pencil, including straight lines, circles, and wavy lines', true],
                    ['Only circles drawn with a compass', false],
                    ['Only zig-zag lines with sharp corners', false],
                    ['Only 3D solids', false],
                ],
                'solution' => "Step 1: Curves are any shapes drawn on paper with a pencil, including straight lines and circles.\nAnswer: Any shapes drawn on paper with a pencil, including straight lines, circles, and wavy lines",
            ],
            [
                'name' => '[Board S2] Q2. To open a compass to a radius of 4 cm, what instrument is used alongside it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A ruler (measuring distance between compass tip and pencil tip)', true],
                    ['A protractor only', false],
                    ['A weighing scale', false],
                    ['A divider without markings', false],
                ],
                'solution' => "Step 1: Open the compass against a ruler so the gap between the metal tip and pencil tip is 4 cm.\nAnswer: A ruler (measuring distance between compass tip and pencil tip)",
            ],
            [
                'name' => '[Board S2] Q3. In a circle with centre P and radius 4 cm, if Q and R are two different points on the circle, then:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['PQ = PR = 4 cm', true],
                    ['PQ > PR', false],
                    ['PQ < 4 cm', false],
                    ['QR = 4 cm always', false],
                ],
                'solution' => "Step 1: Every point on the circle is at the same distance (radius = 4 cm) from centre P.\nAnswer: PQ = PR = 4 cm",
            ],
            [
                'name' => '[Board S2] Q4. Which two properties define a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['All sides are equal and all angles are 90°', true],
                    ['Only opposite sides are equal and angles are 60°', false],
                    ['All sides are equal and angles are 45°', false],
                    ['Adjacent sides are unequal and angles are 90°', false],
                ],
                'solution' => "Step 1: By S1 and S2, a square has all sides equal and all angles 90°.\nAnswer: All sides are equal and all angles are 90°",
            ],
            [
                'name' => '[Board S2] Q5. Which of the following names is INVALID for rectangle ABCD (vertices in cyclic order A-B-C-D)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ABDC', true],
                    ['BCDA', false],
                    ['ADCB', false],
                    ['CDAB', false],
                ],
                'solution' => "Step 1: ABDC does not follow the boundary order around the rectangle.\nAnswer: ABDC",
            ],
            [
                'name' => '[Board S2] Q6. What happens to the angles and side lengths of a rectangle when it is rotated on paper?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both side lengths and angles remain unchanged', true],
                    ['Angles change from 90° to 45°', false],
                    ['Lengths double', false],
                    ['Opposite sides become unequal', false],
                ],
                'solution' => "Step 1: Rotation preserves all lengths and angles.\nAnswer: Both side lengths and angles remain unchanged",
            ],
            [
                'name' => '[Board S2] Q7. In Step 2 of constructing a 6 cm square PQRS, which instrument is shown marking the 90° perpendicular at P?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Protractor', true],
                    ['Divider', false],
                    ['Thread', false],
                    ['Set square only', false],
                ],
                'solution' => "Step 1: Page 195 Step 2 shows a protractor placed at P to mark 90°.\nAnswer: Protractor",
            ],
            [
                'name' => '[Board S2] Q8. After constructing side PQ = 6 cm, perpendicular PS = 6 cm, and perpendicular QR = 6 cm, what are the measures of ∠R and ∠S?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠R = 90° and ∠S = 90°', true],
                    ['∠R = 60° and ∠S = 60°', false],
                    ['∠R = 45° and ∠S = 45°', false],
                    ['∠R = 90° and ∠S = 60°', false],
                ],
                'solution' => "Step 1: Joining RS completes the 6 cm square, so ∠R = ∠S = 90°.\nAnswer: ∠R = 90° and ∠S = 90°",
            ],
            [
                'name' => '[Board S2] Q9. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X is 1 cm from A on AD and Y is 2 cm from B on BC. Is XY equal to 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, XY is greater than 7 cm because AX ≠ BY', true],
                    ['Yes, XY = 7 cm always', false],
                    ['No, XY is less than 7 cm', false],
                    ['Yes, XY = 4 cm', false],
                ],
                'solution' => "Step 1: The minimum distance between AD and BC is 7 cm (when AX = BY); any slant makes XY > 7 cm.\nAnswer: No, XY is greater than 7 cm because AX ≠ BY",
            ],
            [
                'name' => '[Board S2] Q10. When X is placed at D and Y is placed at B in rectangle ABCD, the segment XY is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The diagonal BD of the rectangle (maximum distance)', true],
                    ['Equal to side AB', false],
                    ['Equal to side BC', false],
                    ['Zero', false],
                ],
                'solution' => "Step 1: D and B are opposite corners, so XY = BD (the diagonal).\nAnswer: The diagonal BD of the rectangle (maximum distance)",
            ],
            [
                'name' => '[Board S2] Q11. Which of the following rectangle dimensions CANNOT be divided into two identical squares?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cm × 2.5 cm', true],
                    ['8 cm × 4 cm', false],
                    ['10 cm × 5 cm', false],
                    ['6 cm × 3 cm', false],
                ],
                'solution' => "Step 1: Length must be 2 × breadth; 4 ≠ 2 × 2.5.\nAnswer: 4 cm × 2.5 cm",
            ],
            [
                'name' => '[Board S2] Q12. In "Square with a Hole" (page 203), how do we find the centre of the circular hole inside the square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Draw both diagonals of the square; their intersection is the centre', true],
                    ['Pick any corner as the centre', false],
                    ['Pick the midpoint of the top edge', false],
                    ['Draw one side twice', false],
                ],
                'solution' => "Step 1: The diagonals connecting opposite vertices meet at the centre of the square.\nAnswer: Draw both diagonals of the square; their intersection is the centre",
            ],
            [
                'name' => '[Board S2] Q13. In "Falling Squares" (page 202), three squares of sides 7 cm, 5 cm, and 3 cm are arranged diagonally. What is the total horizontal span if they touch corner-to-corner?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 cm (7 + 5 + 3)', true],
                    ['12 cm', false],
                    ['10 cm', false],
                    ['21 cm', false],
                ],
                'solution' => "Step 1: Each square touches the next at a corner without horizontal overlap: 7 + 5 + 3 = 15 cm.\nAnswer: 15 cm (7 + 5 + 3)",
            ],
            [
                'name' => '[Board S2] Q14. In rectangle ABCD, diagonal AC divides ∠A into 50° and:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40°', true],
                    ['50°', false],
                    ['30°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: ∠A = 90°, so 90° − 50° = 40°.\nAnswer: 40°",
            ],
            [
                'name' => '[Board S2] Q15. When constructing a rectangle with base DC = 5 cm and diagonal BD = 7 cm, how is point B located on the perpendicular line l through C?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['By drawing an arc of radius 7 cm with centre D to intersect line l', true],
                    ['By drawing an arc of radius 5 cm with centre C', false],
                    ['By marking 7 cm along DC', false],
                    ['By drawing a 45° angle at D', false],
                ],
                'solution' => "Step 1: B must be 7 cm from D and lie on l, so it is the intersection of l with an arc of radius 7 cm centred at D.\nAnswer: By drawing an arc of radius 7 cm with centre D to intersect line l",
            ],
            [
                'name' => '[Board S2] Q16. In the "House" construction with all border lines 7 cm (page 215, Q1), what radius is used to draw the curved arc between B and C from centre A?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm', true],
                    ['5 cm', false],
                    ['3.5 cm', false],
                    ['14 cm', false],
                ],
                'solution' => "Step 1: Since AB = AC = 7 cm, an arc of radius 7 cm centred at A passes through both B and C.\nAnswer: 7 cm",
            ],
            [
                'name' => '[Board S2] Q17. What are "supporting curves or figures" in geometric constructions (page 215)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Light helper lines/curves drawn to locate points, not part of the final figure', true],
                    ['Heavy dark outlines of the final square', false],
                    ['Mistakes that cannot be erased', false],
                    ['Only the border of the page', false],
                ],
                'solution' => "Step 1: Supporting lines/curves are lightly drawn construction aids that help locate key points.\nAnswer: Light helper lines/curves drawn to locate points, not part of the final figure",
            ],
            [
                'name' => '[Board S2] Q18. A student constructs AB = 5 cm and AC = 5 cm at an angle of 60°, and locates D at 5 cm from both B and C. The figure ABDC is a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus (all sides 5 cm, not a square)', true],
                    ['Square', false],
                    ['Rectangle with unequal sides', false],
                    ['Triangle', false],
                ],
                'solution' => "Step 1: All four sides are 5 cm, while the angle is 60° (not 90°), making it a rhombus.\nAnswer: Rhombus (all sides 5 cm, not a square)",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): In a square, both diagonals divide the corner angles into 45° and 45°.\nReason (R): A square is a rectangle whose adjacent sides are equal.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Equal adjacent sides make the diagonal bisect each 90° corner into two 45° angles.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): To find point B at 7 cm from D on line l, drawing an arc near line l gives the exact same intersection as drawing the full 7 cm circle.\nReason (R): Only the portion of the circle intersecting line l is needed to locate B.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: An arc is part of the circle, so it cuts line l at the exact same point B without cluttering the drawing.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write all valid cyclic names for rectangle ABCD starting from A and from C (two examples each).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['From A: ABCD, ADCB; From C: CDAB, CBAD', true],
                    ['From A: ABDC, ACBD; From C: CABD, CDBA', false],
                    ['From A: ABCD, ACBD; From C: CDAB, CADB', false],
                    ['Only ABCD is valid', false],
                ],
                'solution' => "Step 1: Travel clockwise or anticlockwise from A: ABCD, ADCB; from C: CDAB, CBAD.\nAnswer: From A: ABCD, ADCB; From C: CDAB, CBAD",
            ],
            [
                'name' => '[Board S2] Q22. A rectangle has sides 2 cm and 10 cm. State its opposite side lengths and all four interior angles.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Opposite sides: 10 cm, 10 cm and 2 cm, 2 cm; All angles = 90°', true],
                    ['All sides 10 cm; All angles = 90°', false],
                    ['Opposite sides: 10 cm and 2 cm; Angles = 60°', false],
                    ['Opposite sides: 5 cm and 5 cm; All angles = 90°', false],
                ],
                'solution' => "Step 1: PQ = SR = 10 cm, PS = QR = 2 cm, and ∠P = ∠Q = ∠R = ∠S = 90°.\nAnswer: Opposite sides: 10 cm, 10 cm and 2 cm, 2 cm; All angles = 90°",
            ],
            [
                'name' => '[Board S2] Q23. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X is 5 mm from A and Y is 5 mm from B. Find XY and name the shape ABYX.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['XY = 7 cm; ABYX is a rectangle', true],
                    ['XY = 5 mm; ABYX is a square', false],
                    ['XY = 7.4 cm; ABYX is a rhombus', false],
                    ['XY = 4 cm; ABYX is a triangle', false],
                ],
                'solution' => "Step 1: Since AX = BY = 5 mm, ABYX is a rectangle with XY = AB = 7 cm.\nAnswer: XY = 7 cm; ABYX is a rectangle",
            ],
            [
                'name' => '[Board S2] Q24. Can a 7 cm × 2 cm rectangle be divided into 3 identical squares? Why or why not?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because 3 identical squares of side 2 cm require length 6 cm, not 7 cm', true],
                    ['Yes, each square has side 2.5 cm', false],
                    ['Yes, because 7 > 3', false],
                    ['No, because 2 is even', false],
                ],
                'solution' => "Step 1: For 3 identical squares, length must equal 3 × breadth = 3 × 2 = 6 cm ≠ 7 cm.\nAnswer: No, because 3 identical squares of side 2 cm require length 6 cm, not 7 cm",
            ],
            [
                'name' => '[Board S2] Q25. In the House construction (5 cm border), why do we draw arcs of 5 cm from B and C instead of using a ruler by trial and error?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['The intersection of the two 5 cm arcs gives the exact point A equidistant from B and C without trial and error', true],
                    ['Because rulers cannot measure 5 cm', false],
                    ['Because arcs make the roof curved instead of straight', false],
                    ['To make AB = 10 cm', false],
                ],
                'solution' => "Step 1: Every point on the first arc is 5 cm from B, and on the second arc is 5 cm from C, so their intersection is exactly 5 cm from both.\nAnswer: The intersection of the two 5 cm arcs gives the exact point A equidistant from B and C without trial and error",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Describe how to construct a circle of radius 4 cm around point P using a ruler and compass, and how to verify the construction.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Open compass to 4 cm on a ruler; place metal tip fixed at P and rotate pencil to draw circle; verify by measuring distances from P to points on the circle (all 4 cm)', true],
                    ['Draw a 4 cm square and trace its corners', false],
                    ['Move both tips of the compass together around P', false],
                    ['Open compass to 8 cm and measure from a corner', false],
                ],
                'solution' => "Step 1: Set compass width = 4 cm against ruler.\nStep 2: Keep tip fixed at P and sweep pencil.\nStep 3: Check distances from P to several points on the curve; each is 4 cm.\nAnswer: Open compass to 4 cm on a ruler; place metal tip fixed at P and rotate pencil to draw circle; verify by measuring distances from P to points on the circle (all 4 cm)",
            ],
            [
                'name' => '[Board S2] Q27. Describe how to construct a rectangle of sides 4 cm and 6 cm and verify both rectangle properties (R1 and R2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw AB=4 cm; draw perpendiculars at A and B; mark AD=6 cm and BC=6 cm; join CD. Verify AB=CD=4 cm, AD=BC=6 cm (R1) and ∠A=∠B=∠C=∠D=90° (R2)', true],
                    ['Draw AB=4 cm and AD=6 cm at 60°, then join CD', false],
                    ['Draw a square of side 4 cm and add 2 cm to one side only', false],
                    ['Draw two circles of radii 4 cm and 6 cm', false],
                ],
                'solution' => "Step 1: Draw AB = 4 cm, perpendiculars at A and B, mark D and C at 6 cm, join CD.\nStep 2: Check R1 (AB=CD=4 cm, AD=BC=6 cm) and R2 (all four angles 90°).\nAnswer: Draw AB=4 cm; draw perpendiculars at A and B; mark AD=6 cm and BC=6 cm; join CD. Verify AB=CD=4 cm, AD=BC=6 cm (R1) and ∠A=∠B=∠C=∠D=90° (R2)",
            ],
            [
                'name' => '[Board S2] Q28. Explain how to construct a "Square with 4 Holes" (a 2×2 grid of 4 smaller squares, each having a centred circle, page 203).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Construct the outer square; divide each side at its midpoint to form 4 equal smaller squares; find each small square’s centre via diagonals and draw equal-radius circles', true],
                    ['Draw 4 overlapping circles randomly inside a rectangle', false],
                    ['Draw 1 large circle and 4 triangles', false],
                    ['Place all 4 circles at the corners of the outer square', false],
                ],
                'solution' => "Step 1: Draw the outer square and join midpoints of opposite sides to get 4 congruent sub-squares.\nStep 2: Find each sub-square's centre (diagonal intersection) and draw 4 equal circles.\nAnswer: Construct the outer square; divide each side at its midpoint to form 4 equal smaller squares; find each small square’s centre via diagonals and draw equal-radius circles",
            ],
            [
                'name' => '[Board S2] Q29. In rectangle PQRS, diagonals PR and QS are drawn. Identify the two pairs of opposite angles, and state what we observe when all four sides are equal.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Opposite angles: (∠P, ∠R) and (∠Q, ∠S); when all 4 sides are equal (a square), diagonals bisect each 90° angle into 45° and 45°', true],
                    ['Opposite angles: (∠P, ∠Q) and (∠R, ∠S); diagonals become unequal', false],
                    ['Opposite angles: (∠P, ∠R) only; angles become 60° and 30°', false],
                    ['No angles are equal', false],
                ],
                'solution' => "Step 1: Opposite right angles are (∠P, ∠R) and (∠Q, ∠S).\nStep 2: In a square, diagonals split each 90° angle into two equal 45° angles.\nAnswer: Opposite angles: (∠P, ∠R) and (∠Q, ∠S); when all 4 sides are equal (a square), diagonals bisect each 90° angle into 45° and 45°",
            ],
            [
                'name' => '[Board S2] Q30. Write the steps to construct a rectangle where one side is 4 cm and the diagonal is 8 cm (page 211, Q3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw PQ=4 cm; draw perpendicular at P; draw arc of radius 8 cm from Q to cut perpendicular at S; draw perpendiculars at Q and S to meet at R', true],
                    ['Draw PQ=4 cm and PS=8 cm along the perpendicular', false],
                    ['Draw diagonal QS=8 cm and mark 45° at Q and S', false],
                    ['Draw a square of side 4 cm', false],
                ],
                'solution' => "Step 1: Draw PQ = 4 cm and a perpendicular line at P.\nStep 2: With centre Q and radius 8 cm, cut the perpendicular at S.\nStep 3: Complete perpendiculars at Q and S to find R.\nAnswer: Draw PQ=4 cm; draw perpendicular at P; draw arc of radius 8 cm from Q to cut perpendicular at S; draw perpendiculars at Q and S to meet at R",
            ],
            [
                'name' => '[Board S2] Q31. Why is a rough diagram helpful before starting a geometric construction (as emphasised in Section 8.4 and Summary)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['It helps visualise the final figure, identify equal sides/right angles, and plan the exact sequence of steps', true],
                    ['It replaces the need for a compass and ruler', false],
                    ['It guarantees all angles are 60°', false],
                    ['It is only used for circles', false],
                ],
                'solution' => "Step 1: A rough diagram reveals which lengths/angles are known and in what order vertices can be constructed.\nAnswer: It helps visualise the final figure, identify equal sides/right angles, and plan the exact sequence of steps",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. In rectangle ABCD (AB = 7 cm, BC = 4 cm), points X and Y move along AD and BC. Compare the three cases: (1) AX = 5 mm, BY = 3 cm; (2) AX = 1 cm, BY = 1 cm; (3) AX = 2 cm, BY = 4 cm (Solution page 3). State XY in each case and explain when XY is minimum.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) 7.4 cm, (2) 7 cm, (3) 7.3 cm; XY is minimum (= 7 cm = AB) whenever AX = BY', true],
                    ['(1) 7 cm, (2) 7.4 cm, (3) 7.3 cm; XY is minimum when AX = 0 and BY = 4 cm', false],
                    ['(1) 7.4 cm, (2) 7 cm, (3) 7.3 cm; XY is minimum when X=D and Y=B', false],
                    ['(1) 4 cm, (2) 7 cm, (3) 11 cm; XY is never 7 cm', false],
                ],
                'solution' => "Step 1: From the chapter table: (1) 7.4 cm, (2) 7 cm, (3) 7.3 cm.\nStep 2: When AX = BY, ABYX is a rectangle, giving minimum distance XY = AB = 7 cm.\nAnswer: (1) 7.4 cm, (2) 7 cm, (3) 7.3 cm; XY is minimum (= 7 cm = AB) whenever AX = BY",
            ],
            [
                'name' => '[Board S2] Q33. Write the step-by-step construction of a rectangle one of whose sides is 3 cm and the diagonal is 7 cm (page 211, Q4), and verify how both rectangle properties hold.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw AB=3 cm; draw perpendicular at A; draw 7 cm arc from B to cut it at D; draw perpendiculars at B and D to meet at C. Opposite sides are equal and all angles are 90°', true],
                    ['Draw AB=3 cm and AD=7 cm along perpendicular; join BD', false],
                    ['Draw BD=7 cm and mark 60° angles', false],
                    ['Draw a 3 cm × 7 cm rectangle directly', false],
                ],
                'solution' => "Step 1: Draw AB = 3 cm and perpendicular at A.\nStep 2: Cut the perpendicular with a 7 cm arc from B to get D (so BD = 7 cm).\nStep 3: Draw perpendiculars at B (to AB) and at D (to AD) to intersect at C.\nAnswer: Draw AB=3 cm; draw perpendicular at A; draw 7 cm arc from B to cut it at D; draw perpendiculars at B and D to meet at C. Opposite sides are equal and all angles are 90°",
            ],
            [
                'name' => '[Board S2] Q34. Explain how to construct a rectangle in which one diagonal divides opposite angles into 50° and 40° (page 211, Q1), starting from an arbitrary segment AB.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw arbitrary AB; draw perpendicular at B; draw ray at 50° (or 40°) from A to meet perpendicular at C; draw perpendicular at A and complete D using perpendicular at C or compass AD=BC', true],
                    ['Draw AB=5 cm and mark 50° at both A and B', false],
                    ['Draw a square of side 5 cm and bisect its diagonal', false],
                    ['Draw 40° at A and 40° at B', false],
                ],
                'solution' => "Step 1: Draw AB and a perpendicular at B.\nStep 2: Construct ∠CAB = 50° (so ∠CAD = 40°) meeting the perpendicular at C.\nStep 3: Draw perpendicular at A and find D via perpendicular at C (or compass AD = BC).\nAnswer: Draw arbitrary AB; draw perpendicular at B; draw ray at 50° (or 40°) from A to meet perpendicular at C; draw perpendicular at A and complete D using perpendicular at C or compass AD=BC",
            ],
            [
                'name' => '[Board S2] Q35. Compare the construction of "A Person" (page 190, 38) and "Wavy Wave" (page 191) using a ruler and compass. How does the House construction idea help recreate them?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both use straight segments/squares with compass arcs whose centres are placed at carefully chosen equidistant points above/below the segment', true],
                    ['Both are drawn freehand without a compass', false],
                    ['Only triangles are used in both', false],
                    ['Neither uses a compass', false],
                ],
                'solution' => "Step 1: In 'A Person', a circle head (r = 2 cm), neck, 4 cm square, and an arc centred above the top edge are used.\nStep 2: In 'Wavy Wave', compass centres along/off the central line produce identical opposing arcs.\nAnswer: Both use straight segments/squares with compass arcs whose centres are placed at carefully chosen equidistant points above/below the segment",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Constructing a 6 cm Square (Page 195–196):\nA student constructs square PQRS of side 6 cm.\n(i) How many 90° angles must be constructed directly using a protractor during Steps 2 and 4?\n(ii) How can a compass be used in Steps 3 and 5 instead of a ruler?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Two 90° angles (at P and Q); (ii) Open compass to 6 cm and mark arcs for S (from P) and R (from Q) along the perpendiculars', true],
                    ['(i) Four 90° angles; (ii) Draw a circle of radius 12 cm', false],
                    ['(i) One 60° angle; (ii) Use compass to measure 90°', false],
                    ['(i) Zero angles; (ii) Draw freehand', false],
                ],
                'solution' => "Step 1: Perpendiculars are constructed at P and Q (two 90° angles).\nStep 2: Compass set to 6 cm marks S and R cleanly on those perpendiculars.\nAnswer: (i) Two 90° angles (at P and Q); (ii) Open compass to 6 cm and mark arcs for S (from P) and R (from Q) along the perpendiculars",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Bigger House Construction (Page 215, Q1):\nA student constructs a bigger house with all outer border segments equal to 7 cm and a door of 2 cm × 3 cm.\n(i) How far is roof peak A from both B and C?\n(ii) How is the curved arc between B and C drawn?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 7 cm from both B and C; (ii) With compass tip at A and radius 7 cm', true],
                    ['(i) 5 cm from both B and C; (ii) With compass tip at D and radius 7 cm', false],
                    ['(i) 14 cm; (ii) Freehand', false],
                    ['(i) 7 cm from B and 3 cm from C; (ii) With radius 3 cm', false],
                ],
                'solution' => "Step 1: All outer lines are 7 cm, so AB = AC = 7 cm.\nStep 2: Placing the compass at A with radius 7 cm draws the arc touching B and C.\nAnswer: (i) 7 cm from both B and C; (ii) With compass tip at A and radius 7 cm",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Rotated Shapes on a Dot Grid (Page 194):\nStudents draw tilted squares and rectangles with corners on dots of a dot grid.\n(i) Does rotating a rectangle change it into a non-rectangle?\n(ii) How can we verify a tilted shape on a dot grid is a square without measuring tools?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) No, a rotated rectangle is still a rectangle; (ii) By checking dot-grid steps between corners for equal lengths and right angles', true],
                    ['(i) Yes, it becomes a rhombus; (ii) Only with a protractor', false],
                    ['(i) No; (ii) Only by guessing', false],
                    ['(i) Yes, its angles change; (ii) By counting total dots inside', false],
                ],
                'solution' => "Step 1: Rotation keeps opposite sides equal and all angles 90°.\nStep 2: Dot-grid coordinates/steps confirm equal side lengths and 90° turns.\nAnswer: (i) No, a rotated rectangle is still a rectangle; (ii) By checking dot-grid steps between corners for equal lengths and right angles",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Playing with Constructions, Board Set-2',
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
