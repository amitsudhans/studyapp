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

class Class6MathsChapter8PlayingWithConstructionsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. If we mark all points in a plane that are at a fixed distance of 4 cm from a given point P, what shape is formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A circle with centre P and radius 4 cm', true],
                    ['A square of side 4 cm', false],
                    ['A straight line of length 4 cm', false],
                    ['A triangle of side 4 cm', false],
                ],
                'solution' => "Step 1: Every point at a fixed distance (4 cm) from a fixed point P lies on a circle with centre P and radius 4 cm.\nAnswer: A circle with centre P and radius 4 cm",
            ],
            [
                'name' => '[Board S1] Q2. When using a compass to draw a circle of radius 4 cm, which part must remain fixed at point P?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The pointed metal tip of the compass', true],
                    ['The pencil tip', false],
                    ['Both tips moving together', false],
                    ['The ruler', false],
                ],
                'solution' => "Step 1: Keep the pointed tip fixed at the centre P and rotate only the pencil end.\nAnswer: The pointed metal tip of the compass",
            ],
            [
                'name' => '[Board S1] Q3. In the "Wavy Wave" construction on a central line AB = 8 cm (with two identical half-circles), what radius is taken in the compass?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 cm', true],
                    ['4 cm', false],
                    ['8 cm', false],
                    ['1 cm', false],
                ],
                'solution' => "Step 1: Two half-circles span AB = 8 cm, so each half-circle has diameter AX = 4 cm and radius 4 ÷ 2 = 2 cm.\nAnswer: 2 cm",
            ],
            [
                'name' => '[Board S1] Q4. Which of the following is NOT a valid name for the square with corners P, Q, R, S in cyclic order?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['PQSR', true],
                    ['SPQR', false],
                    ['RSPQ', false],
                    ['QRSP', false],
                ],
                'solution' => "Step 1: Corners must be named in order of travel around the boundary; PQSR jumps across a diagonal.\nAnswer: PQSR",
            ],
            [
                'name' => '[Board S1] Q5. What are the two defining properties of a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Opposite sides are equal and all angles are 90°', true],
                    ['All sides are equal and opposite angles are 60°', false],
                    ['Only two sides are equal and all angles are 45°', false],
                    ['Opposite sides are unequal and all angles are 90°', false],
                ],
                'solution' => "Step 1: By R1 and R2, opposite sides are equal in length and all four angles are 90°.\nAnswer: Opposite sides are equal and all angles are 90°",
            ],
            [
                'name' => '[Board S1] Q6. If a square piece of paper is rotated by 45°, is it still a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, because rotation does not change side lengths or angles', true],
                    ['No, it becomes a rectangle with unequal sides', false],
                    ['No, its angles change from 90°', false],
                    ['Only if its side is 6 cm', false],
                ],
                'solution' => "Step 1: Rotation preserves all side lengths (still equal) and all angles (still 90°), so it remains a square.\nAnswer: Yes, because rotation does not change side lengths or angles",
            ],
            [
                'name' => '[Board S1] Q7. In the dot-grid collection (Fig. on page 194 with shapes A, B, C, D), which shape is a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A', true],
                    ['B', false],
                    ['C', false],
                    ['D', false],
                ],
                'solution' => "Step 1: Counting grid steps shows shape A has all four sides equal and all angles 90°.\nAnswer: A",
            ],
            [
                'name' => '[Board S1] Q8. Is it possible to construct a 4-sided figure in which all four angles are 90° but opposite sides are NOT equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, it is impossible', true],
                    ['Yes, a rhombus has this property', false],
                    ['Yes, if one side is 10 cm', false],
                    ['Yes, using a compass only', false],
                ],
                'solution' => "Step 1: Four right angles force opposite sides to be parallel and equal in length.\nAnswer: No, it is impossible",
            ],
            [
                'name' => '[Board S1] Q9. In rectangle ABCD (AB = 7 cm, BC = 4 cm), points X on AD and Y on BC are placed at equal distances from A and B (e.g. AX = BY = 1 cm). What is the length of XY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm (equal to AB)', true],
                    ['4 cm (equal to BC)', false],
                    ['11 cm', false],
                    ['3 cm', false],
                ],
                'solution' => "Step 1: When AX = BY, ABYX is a rectangle, so XY = AB = 7 cm.\nAnswer: 7 cm (equal to AB)",
            ],
            [
                'name' => '[Board S1] Q10. For points X on AD and Y on BC of rectangle ABCD, what is the FARTHEST possible distance between X and Y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal to the diagonal AC (or BD)', true],
                    ['Equal to side AB', false],
                    ['Equal to side BC', false],
                    ['Half of AB', false],
                ],
                'solution' => "Step 1: X and Y are farthest apart when placed at opposite corners (e.g., X = D and Y = B), giving diagonal BD = AC.\nAnswer: Equal to the diagonal AC (or BD)",
            ],
            [
                'name' => '[Board S1] Q11. What convention is used on a rough diagram to show that two or more sides are equal in length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Putting a tick mark "|" on each equal side', true],
                    ['Drawing a circle at each corner', false],
                    ['Writing 90° on the side', false],
                    ['Drawing a dotted diagonal', false],
                ],
                'solution' => "Step 1: Equal sides are marked with matching tick marks '|' on the rough diagram.\nAnswer: Putting a tick mark \"|\" on each equal side",
            ],
            [
                'name' => '[Board S1] Q12. A rectangle can be divided into 3 identical squares. How must its length compare to its breadth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Length must be 3 times its breadth', true],
                    ['Length must equal its breadth', false],
                    ['Length must be 2 times its breadth', false],
                    ['Length must be 3 cm more than breadth', false],
                ],
                'solution' => "Step 1: Placing 3 identical squares of side b side-by-side forms a rectangle of length 3b and breadth b.\nAnswer: Length must be 3 times its breadth",
            ],
            [
                'name' => '[Board S1] Q13. Where should the centre of a circular hole be placed so that it lies at the exact centre of a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['At the meeting point of the two diagonals (joining opposite vertices)', true],
                    ['At one corner of the square', false],
                    ['At the midpoint of one side', false],
                    ['Outside the square', false],
                ],
                'solution' => "Step 1: The two diagonals connecting opposite vertices intersect at the exact centre of the square.\nAnswer: At the meeting point of the two diagonals (joining opposite vertices)",
            ],
            [
                'name' => '[Board S1] Q14. In a rectangle PQRS, how do the lengths of the two diagonals PR and QS compare?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They are always equal in length', true],
                    ['PR is always longer than QS', false],
                    ['QS is twice PR', false],
                    ['They are equal only in a square', false],
                ],
                'solution' => "Step 1: Both diagonals of any rectangle are equal in length.\nAnswer: They are always equal in length",
            ],
            [
                'name' => '[Board S1] Q15. If one diagonal of a rectangle divides a corner angle into 60° and another angle, what is the measure of that other angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: Each corner angle of a rectangle is 90°, so 90° − 60° = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S1] Q16. When does a diagonal of a rectangle divide the opposite angles into two EQUAL parts (45° and 45°)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['When the two adjacent sides are equal (the rectangle is a square)', true],
                    ['When the length is twice the breadth', false],
                    ['When the diagonal is 7 cm', false],
                    ['Never', false],
                ],
                'solution' => "Step 1: A diagonal bisects the 90° corner angles into 45° and 45° only when adjacent sides are equal (a square).\nAnswer: When the two adjacent sides are equal (the rectangle is a square)",
            ],
            [
                'name' => '[Board S1] Q17. In the "House" construction (where all border lines are 5 cm), how is point A located 5 cm from both B and C without trial and error?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['By finding the intersection of arcs of radius 5 cm centred at B and C', true],
                    ['By extending BD upwards by 10 cm', false],
                    ['By drawing a 90° angle at B only', false],
                    ['By measuring the midpoint of DE', false],
                ],
                'solution' => "Step 1: Drawing arcs of radius 5 cm from B and C locates the exact point A equidistant (5 cm) from both.\nAnswer: By finding the intersection of arcs of radius 5 cm centred at B and C",
            ],
            [
                'name' => '[Board S1] Q18. Is there a 4-sided figure in which all four sides are equal in length, yet it is NOT a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, a rhombus (with angles different from 90°)', true],
                    ['No, all 4-sided equal-side figures are squares', false],
                    ['Yes, a rectangle with unequal sides', false],
                    ['Yes, a circle', false],
                ],
                'solution' => "Step 1: A rhombus has all 4 sides equal, but its angles need not be 90°.\nAnswer: Yes, a rhombus (with angles different from 90°)",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): A rotated rectangle is still a rectangle.\nReason (R): Rotating a figure does not change its side lengths or its 90° angles.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Opposite sides remain equal and all angles remain 90° after rotation.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): A rectangle of length 4 cm and breadth 2.5 cm can be divided into two identical squares.\nReason (R): For a rectangle to be divided into two identical squares, its length must be twice its breadth.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 4 cm ≠ 2 × 2.5 cm (= 5 cm), so a 4 cm × 2.5 cm rectangle cannot be divided into two identical squares. Thus A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Define "centre" and "radius" of a circle.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Centre is the fixed point; radius is the constant distance from the centre to any point on the circle', true],
                    ['Centre is any point on the boundary; radius is the total perimeter', false],
                    ['Centre is the longest chord; radius is half of 90°', false],
                    ['Centre is a corner of a square; radius is its diagonal', false],
                ],
                'solution' => "Step 1: The fixed point P is the centre, and the fixed distance from P to any point on the circle is the radius.\nAnswer: Centre is the fixed point; radius is the constant distance from the centre to any point on the circle",
            ],
            [
                'name' => '[Board S1] Q22. In rectangle ABCD, list the two pairs of opposite sides and the four corner angles.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Opposite sides: (AB, CD) and (AD, BC); Angles: ∠A, ∠B, ∠C, ∠D (each 90°)', true],
                    ['Opposite sides: (AB, BC) and (CD, DA); Angles: 60° each', false],
                    ['Opposite sides: (AC, BD); Angles: ∠A and ∠C only', false],
                    ['Opposite sides: (AB, AD) and (BC, CD); Angles: 45° each', false],
                ],
                'solution' => "Step 1: Opposite sides are AB & CD, and AD & BC. The four angles are ∠A, ∠B, ∠C, ∠D (all 90°).\nAnswer: Opposite sides: (AB, CD) and (AD, BC); Angles: ∠A, ∠B, ∠C, ∠D (each 90°)",
            ],
            [
                'name' => '[Board S1] Q23. In the "Wavy Wave" with central line AB = 8 cm, find the radius of each half-circle and the length AX.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Radius = 2 cm, AX = 4 cm', true],
                    ['Radius = 4 cm, AX = 2 cm', false],
                    ['Radius = 4 cm, AX = 8 cm', false],
                    ['Radius = 1 cm, AX = 4 cm', false],
                ],
                'solution' => "Step 1: X is the midpoint of AB (8 cm), so AX = 4 cm (diameter of the semicircle).\nStep 2: Radius = 4 ÷ 2 = 2 cm.\nAnswer: Radius = 2 cm, AX = 4 cm",
            ],
            [
                'name' => '[Board S1] Q24. Give one example of rectangle dimensions (length and breadth) that CANNOT be divided into (a) 2 identical squares, and (b) 3 identical squares.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4 cm × 2.5 cm (length ≠ 2×breadth); (b) 7 cm × 2 cm (length ≠ 3×breadth)', true],
                    ['(a) 8 cm × 4 cm; (b) 6 cm × 2 cm', false],
                    ['(a) 6 cm × 3 cm; (b) 9 cm × 3 cm', false],
                    ['(a) 10 cm × 5 cm; (b) 12 cm × 4 cm', false],
                ],
                'solution' => "Step 1: For 2 squares, length must be 2 × breadth (4 ≠ 2 × 2.5). For 3 squares, length must be 3 × breadth (7 ≠ 3 × 2).\nAnswer: (a) 4 cm × 2.5 cm (length ≠ 2×breadth); (b) 7 cm × 2 cm (length ≠ 3×breadth)",
            ],
            [
                'name' => '[Board S1] Q25. In rectangle ABCD, a diagonal divides opposite angles into 50° and 40°. Check whether the two parts sum to a right angle and state what happens if they are 45° and 45°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['50° + 40° = 90°; if 45° and 45°, all four sides are equal (it is a square)', true],
                    ['50° + 40° = 100°; if 45° and 45°, opposite sides are unequal', false],
                    ['50° + 40° = 90°; if 45° and 45°, length is twice breadth', false],
                    ['50° + 40° = 80°; if 45° and 45°, it is a rhombus', false],
                ],
                'solution' => "Step 1: 50° + 40° = 90° (each corner of a rectangle is 90°).\nStep 2: 45° and 45° occurs only when adjacent sides are equal (a square).\nAnswer: 50° + 40° = 90°; if 45° and 45°, all four sides are equal (it is a square)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. List the steps to construct a square PQRS of side length 6 cm using a ruler, protractor, and compass.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw PQ=6 cm; draw perpendiculars at P and Q; mark PS=6 cm and QR=6 cm with compass/ruler; join RS', true],
                    ['Draw PQ=6 cm; draw 60° angles at P and Q; join RS', false],
                    ['Draw a circle of radius 6 cm and mark 3 points on it', false],
                    ['Draw PQ=6 cm and mark its midpoint only', false],
                ],
                'solution' => "Step 1: Draw PQ = 6 cm.\nStep 2: Draw perpendiculars at P and Q, mark S and R at 6 cm.\nStep 3: Join RS (RS = 6 cm, ∠R = ∠S = 90°).\nAnswer: Draw PQ=6 cm; draw perpendiculars at P and Q; mark PS=6 cm and QR=6 cm with compass/ruler; join RS",
            ],
            [
                'name' => '[Board S1] Q27. In rectangle ABCD (AB = 7 cm, BC = 4 cm), X lies on AD and Y lies on BC. Complete the observations: (i) when AX = BY = 5 mm, XY = ?; (ii) shape of ABYX when AX = BY; (iii) when is XY maximum?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) XY = 7 cm; (ii) ABYX is a rectangle; (iii) When X and Y are at opposite corners (XY = AC or BD)', true],
                    ['(i) XY = 4 cm; (ii) ABYX is a triangle; (iii) When AX = BY = 2 cm', false],
                    ['(i) XY = 7.5 cm; (ii) ABYX is a square; (iii) When X = A and Y = B', false],
                    ['(i) XY = 5 mm; (ii) ABYX is a rhombus; (iii) When X = D and Y = C', false],
                ],
                'solution' => "Step 1: Equal distances AX = BY form rectangle ABYX, so XY = AB = 7 cm.\nStep 2: Maximum distance occurs at opposite vertices (diagonal AC or BD).\nAnswer: (i) XY = 7 cm; (ii) ABYX is a rectangle; (iii) When X and Y are at opposite corners (XY = AC or BD)",
            ],
            [
                'name' => '[Board S1] Q28. Explain how to construct a rectangle ACDF that can be divided into two identical squares ABEF and BCDE without using a ruler to measure lengths.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw vertical side AF; draw perpendicular through A; use a compass to copy length AF twice along it to mark B and C; complete perpendiculars at F and C', true],
                    ['Draw a circle and cut it into 2 triangles', false],
                    ['Draw AF and mark AB = half of AF', false],
                    ['Use a protractor to draw 60° angles at A and F', false],
                ],
                'solution' => "Step 1: Draw any segment AF and a perpendicular at A.\nStep 2: Transfer length AF with a compass to mark B (AB = AF) and again from B to mark C (BC = AF), then complete the rectangle.\nAnswer: Draw vertical side AF; draw perpendicular through A; use a compass to copy length AF twice along it to mark B and C; complete perpendiculars at F and C",
            ],
            [
                'name' => '[Board S1] Q29. Describe how to construct an 8 cm × 4 cm rectangle with a square placed centrally inside it (page 201). What is the side length of the inner square and the width of the two side strips?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Inner square side = 4 cm; each outer strip on left and right is 2 cm × 4 cm', true],
                    ['Inner square side = 2 cm; each outer strip is 3 cm × 4 cm', false],
                    ['Inner square side = 8 cm; no outer strips', false],
                    ['Inner square side = 4 cm; each outer strip is 4 cm × 4 cm', false],
                ],
                'solution' => "Step 1: Since the height is 4 cm, the inner square has side 4 cm.\nStep 2: Remaining length = 8 − 4 = 4 cm, split equally into 2 cm on the left and 2 cm on the right.\nAnswer: Inner square side = 4 cm; each outer strip on left and right is 2 cm × 4 cm",
            ],
            [
                'name' => '[Board S1] Q30. In "Eyes" (page 215), what are the light horizontal lines and points A and B used for, and why must A and B be placed symmetrically?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['They are supporting lines/centres for compass arcs so the upper and lower eye curves form a symmetrical figure', true],
                    ['They are the final boundaries of a square', false],
                    ['They are used to measure 90° angles only', false],
                    ['They form the pupil of the eye', false],
                ],
                'solution' => "Step 1: Supporting lines and equidistant compass centres A and B ensure the upper and lower arcs match symmetrically.\nAnswer: They are supporting lines/centres for compass arcs so the upper and lower eye curves form a symmetrical figure",
            ],
            [
                'name' => '[Board S1] Q31. On a dot grid (page 194, Q2), explain how you can check whether a tilted 4-sided shape is a square without using a ruler or protractor.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['By comparing horizontal and vertical dot-grid steps between corners to verify equal side lengths and 90° turns', true],
                    ['By guessing by eye without counting dots', false],
                    ['By checking only that it has 4 corners', false],
                    ['It is impossible without a ruler and protractor', false],
                ],
                'solution' => "Step 1: Dot-grid positions allow counting horizontal/vertical steps along each side to confirm equal lengths and perpendicularity.\nAnswer: By comparing horizontal and vertical dot-grid steps between corners to verify equal side lengths and 90° turns",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Write the step-by-step construction of a rectangle ABCD where one diagonal divides opposite angles into 60° and 30° (starting with an arbitrary base AB, page 205–207). Mention both methods to locate the 4th vertex D.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw AB; draw perpendicular at B; draw 60° ray from A to meet it at C; draw perpendicular at A; locate D either by (1) perpendicular at C to BC or (2) compass arc AD = BC from A', true],
                    ['Draw AB; draw 45° rays at A and B to meet at C', false],
                    ['Draw a circle of radius AB and inscribe a triangle', false],
                    ['Draw AB; mark 30° at B and 60° at C', false],
                ],
                'solution' => "Step 1: Draw AB and a perpendicular at B.\nStep 2: At A, construct ∠CAB = 60° to intersect the perpendicular at C (leaving 30° for ∠CAD).\nStep 3: Draw perpendicular at A; find D via perpendicular at C to BC (Method 1) or compass radius BC from A (Method 2).\nAnswer: Draw AB; draw perpendicular at B; draw 60° ray from A to meet it at C; draw perpendicular at A; locate D either by (1) perpendicular at C to BC or (2) compass arc AD = BC from A",
            ],
            [
                'name' => '[Board S1] Q33. Write the step-by-step construction of a rectangle ABCD where one side CD = 5 cm and diagonal BD = 7 cm (page 208–210). Explain why using a compass arc from D is better than trial-and-error with a ruler.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw DC=5 cm; draw perpendicular l at C; draw arc of radius 7 cm centred at D to cut l at B; draw perpendiculars at D and B to meet at A. Compass avoids trial-and-error by marking all points 7 cm from D', true],
                    ['Draw DC=5 cm; draw CB=7 cm along perpendicular l; join DB', false],
                    ['Draw BD=7 cm and mark 60° at B and D', false],
                    ['Draw a square of side 5 cm and stretch it', false],
                ],
                'solution' => "Step 1: Draw DC = 5 cm and perpendicular line l at C.\nStep 2: With centre D and radius 7 cm, draw an arc cutting l at B (exact intersection, no trial-and-error).\nStep 3: Draw perpendiculars to DC at D and to BC at B; their intersection is A.\nAnswer: Draw DC=5 cm; draw perpendicular l at C; draw arc of radius 7 cm centred at D to cut l at B; draw perpendiculars at D and B to meet at A. Compass avoids trial-and-error by marking all points 7 cm from D",
            ],
            [
                'name' => '[Board S1] Q34. Write the complete sequence of steps to construct the "House" figure (page 211–214) where all outer straight border segments are 5 cm (plus a 1 cm × 2 cm door).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1: Draw square base BDEC without top edge (DE=5 cm, BD=CE=5 cm, 90° at D,E) and 1×2 cm door; Step 2-3: Draw 5 cm arcs from B and C to intersect at A, join AB and AC; Step 4: Draw arc BC with centre A and radius 5 cm', true],
                    ['Draw a circle of radius 5 cm and place a door inside', false],
                    ['Draw triangle ABC first and then draw 60° walls', false],
                    ['Draw DE=5 cm and draw arcs from D and E to get A', false],
                ],
                'solution' => "Step 1: Construct DE = 5 cm with perpendicular walls BD = 5 cm and CE = 5 cm, and the 1 cm × 2 cm door.\nStep 2: Draw arcs of radius 5 cm from B and C to intersect at A; join AB and AC.\nStep 3: With centre A and radius 5 cm, draw the curved arc between B and C.\nAnswer: Step 1: Draw square base BDEC without top edge (DE=5 cm, BD=CE=5 cm, 90° at D,E) and 1×2 cm door; Step 2-3: Draw 5 cm arcs from B and C to intersect at A, join AB and AC; Step 4: Draw arc BC with centre A and radius 5 cm",
            ],
            [
                'name' => '[Board S1] Q35. Explain how to construct a 4-sided figure with all sides equal to 5 cm that is NOT a square (page 215–216). Name this figure and describe how point D is located from B and C.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['A rhombus; draw AB=5 cm and AC=5 cm at an angle ≠ 90°, then draw arcs of radius 5 cm from B and C to intersect at D, and join BD and CD', true],
                    ['A rectangle; draw AB=5 cm and AC=5 cm at 90°', false],
                    ['A trapezium; draw AB=5 cm and AC=7 cm', false],
                    ['A square; draw all angles equal to 90°', false],
                ],
                'solution' => "Step 1: Draw AB = 5 cm and AC = 5 cm at an angle other than 90°.\nStep 2: With centres B and C and radius 5 cm, draw arcs intersecting at D.\nStep 3: Join BD and CD to form a rhombus (all sides 5 cm, not a square).\nAnswer: A rhombus; draw AB=5 cm and AC=5 cm at an angle ≠ 90°, then draw arcs of radius 5 cm from B and C to intersect at D, and join BD and CD",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Exploring Points on Opposite Sides (Page 197–199):\nA student constructs rectangle ABCD with AB = 7 cm and BC = 4 cm, and places movable points X on AD and Y on BC.\n(i) When X is 1 cm from A and Y is 1 cm from B, what is the length of XY?\n(ii) When X is 5 mm from A and Y is 3 cm from B, XY measures 7.4 cm. Why is this longer than 7 cm?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 7 cm; (ii) Because XY is slanted (not perpendicular to AD and BC), making it longer than the minimum distance AB = 7 cm', true],
                    ['(i) 4 cm; (ii) Because AB changed to 7.4 cm', false],
                    ['(i) 7 cm; (ii) Because 5 mm + 3 cm = 7.4 cm', false],
                    ['(i) 8 cm; (ii) Because BC is 4 cm', false],
                ],
                'solution' => "Step 1: Equal distances (1 cm, 1 cm) keep XY parallel to AB, so XY = 7 cm.\nStep 2: Unequal distances slant XY, increasing its length beyond the minimum 7 cm.\nAnswer: (i) 7 cm; (ii) Because XY is slanted (not perpendicular to AD and BC), making it longer than the minimum distance AB = 7 cm",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Breaking Rectangles (Page 199–201):\nA student wants to draw a rectangle ACDF that splits into two identical squares ABEF and BCDE.\n(i) If AF = 4 cm, what must AC be?\n(ii) Can a rectangle of 7 cm × 2 cm be divided into three identical squares?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) AC = 8 cm; (ii) No, because 7 cm ≠ 3 × 2 cm (= 6 cm)', true],
                    ['(i) AC = 4 cm; (ii) Yes, with 2 cm squares', false],
                    ['(i) AC = 12 cm; (ii) Yes', false],
                    ['(i) AC = 6 cm; (ii) No, because 7 is odd', false],
                ],
                'solution' => "Step 1: AC = AB + BC = 4 + 4 = 8 cm.\nStep 2: Three 2 cm × 2 cm squares require length 6 cm, not 7 cm.\nAnswer: (i) AC = 8 cm; (ii) No, because 7 cm ≠ 3 × 2 cm (= 6 cm)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Diagonals of a Rectangle (Page 203–204):\nIn rectangle PQRS, diagonals PR and QS are drawn. Diagonal PR divides ∠P into c and d, and ∠R into g and h.\n(i) If d = 30°, what is c?\n(ii) How do the lengths of PR and QS compare?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) c = 60° (since c + d = 90°); (ii) PR = QS (diagonals are equal)', true],
                    ['(i) c = 30°; (ii) PR > QS', false],
                    ['(i) c = 45°; (ii) PR < QS', false],
                    ['(i) c = 90°; (ii) PR = 2 × QS', false],
                ],
                'solution' => "Step 1: ∠P = 90°, so c = 90° − 30° = 60°.\nStep 2: In any rectangle, diagonals PR and QS are equal.\nAnswer: (i) c = 60° (since c + d = 90°); (ii) PR = QS (diagonals are equal)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Playing with Constructions, Board Set-1',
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
