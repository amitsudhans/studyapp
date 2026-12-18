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

class Class8MathsChapter4QuadrilateralsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which of the following is a simplified, complete definition of a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A quadrilateral in which all the angles are 90°', true],
                    ['A quadrilateral with one 90° angle', false],
                    ['A quadrilateral with opposite sides parallel', false],
                    ['A quadrilateral with perpendicular diagonals', false],
                ],
                'solution' => "Step 1: As proved in Deduction 4, if all four angles of a quadrilateral are 90°, opposite sides are automatically equal and parallel.\nAnswer: A quadrilateral in which all the angles are 90°",
            ],
            [
                'name' => '[Board S3] Q2. Two equal diagonals of length 8 cm bisect each other at an angle of 40°. What quadrilateral is formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rectangle (non-square)', true],
                    ['Square', false],
                    ['Rhombus (non-square)', false],
                    ['Kite', false],
                ],
                'solution' => "Step 1: Equal diagonals that bisect each other always form a rectangle.\nStep 2: Since the angle between them is 40° (≠ 90°), it is a non-square rectangle.\nAnswer: Rectangle (non-square)",
            ],
            [
                'name' => '[Board S3] Q3. In Deduction 2 for rectangle ABCD, which two triangles are proved congruent to show OA = OC and OB = OD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ΔAOB ≅ ΔCOD (by AAS)', true],
                    ['ΔADC ≅ ΔDAB (by SAS)', false],
                    ['ΔBOA ≅ ΔBOC (by SSS)', false],
                    ['ΔAOE ≅ ΔYOS (by ASA)', false],
                ],
                'solution' => "Step 1: Using vertically opposite angles at O, alternate interior angles ∠1 = ∠2, and AB = CD, ΔAOB ≅ ΔCOD by AAS.\nAnswer: ΔAOB ≅ ΔCOD (by AAS)",
            ],
            [
                'name' => '[Board S3] Q4. If the diagonals of a rectangle bisect each other at 90°, what special shape is it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Trapezium', false],
                    ['Kite (non-square)', false],
                    ['Scalene quadrilateral', false],
                ],
                'solution' => "Step 1: Diagonals of a rectangle are equal and bisect each other; when they also meet at 90°, all four sides become equal, forming a square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S3] Q5. In rectangle ABCD, diagonal AC makes ∠CAB = 30° with AB. What is ∠CAD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: ∠DAB = 90° in a rectangle.\nStep 2: ∠CAD = 90° − 30° = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S3] Q6. Which of the following quadrilaterals ALWAYS has diagonals that bisect its interior angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus (and Square)', true],
                    ['Rectangle (non-square)', false],
                    ['Parallelogram (non-rhombus)', false],
                    ['Isosceles trapezium', false],
                ],
                'solution' => "Step 1: By Property 5 of both squares and rhombuses, their diagonals bisect the vertex angles.\nStep 2: In a non-square rectangle (e.g., 5 cm × 2 cm), diagonals do NOT bisect the 90° angles into 45°.\nAnswer: Rhombus (and Square)",
            ],
            [
                'name' => '[Board S3] Q7. In parallelogram ABCD, if one angle is x°, what are the other three angles in order?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['180° − x°, x°, 180° − x°', true],
                    ['x°, 180° − x°, x°', false],
                    ['90° − x°, x°, 90° − x°', false],
                    ['180° − x°, 180° − x°, x°', false],
                ],
                'solution' => "Step 1: Adjacent angles sum to 180° and opposite angles are equal.\nStep 2: Hence the angles in cyclic order are x°, 180° − x°, x°, 180° − x°.\nAnswer: 180° − x°, x°, 180° − x°",
            ],
            [
                'name' => '[Board S3] Q8. In rhombus UVWX, if ∠W = 120°, what is ∠U and ∠V?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠U = 120°, ∠V = 60°', true],
                    ['∠U = 60°, ∠V = 120°', false],
                    ['∠U = 120°, ∠V = 120°', false],
                    ['∠U = 60°, ∠V = 60°', false],
                ],
                'solution' => "Step 1: Opposite angle ∠U = ∠W = 120°.\nStep 2: Adjacent angle ∠V = 180° − 120° = 60°.\nAnswer: ∠U = 120°, ∠V = 60°",
            ],
            [
                'name' => '[Board S3] Q9. If a quadrilateral has four equal sides and one angle of 90°, it is a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Non-square rhombus', false],
                    ['Non-square rectangle', false],
                    ['Trapezium', false],
                ],
                'solution' => "Step 1: Four equal sides make it a rhombus; one 90° angle forces its opposite and adjacent angles to also be 90°, making it a square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S3] Q10. If a quadrilateral has opposite sides equal (AB = CD, BC = AD), it MUST be a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallelogram', true],
                    ['Rectangle', false],
                    ['Rhombus', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: By SSS congruence on ΔABC and ΔCDA, opposite sides are proved parallel, so it must be a parallelogram.\nAnswer: Parallelogram",
            ],
            [
                'name' => '[Board S3] Q11. What is the sum of the interior angles of a concave (dart-shaped) quadrilateral?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['270°', false],
                    ['540°', false],
                ],
                'solution' => "Step 1: Joining the interior diagonal splits the concave quadrilateral into two triangles, giving 180° + 180° = 360°.\nAnswer: 360°",
            ],
            [
                'name' => '[Board S3] Q12. Which of the following statements is FALSE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A quadrilateral whose diagonals are perpendicular must be a rhombus', true],
                    ['A quadrilateral having three right angles must be a rectangle', false],
                    ['A quadrilateral whose diagonals bisect each other must be a parallelogram', false],
                    ['A quadrilateral in which all angles are equal is a rectangle', false],
                ],
                'solution' => "Step 1: A kite also has perpendicular diagonals without needing all four sides equal, so 'must be a rhombus' is false.\nAnswer: A quadrilateral whose diagonals are perpendicular must be a rhombus",
            ],
            [
                'name' => '[Board S3] Q13. In kite ABCD (AB = BC, CD = DA), which diagonal is bisected by the other at 90°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AC is bisected by BD at 90°', true],
                    ['Both AC and BD always bisect each other', false],
                    ['Neither diagonal is bisected', false],
                    ['Diagonals meet at 60°', false],
                ],
                'solution' => "Step 1: Diagonal BD (joining the vertices between equal sides) is the perpendicular bisector of AC.\nAnswer: AC is bisected by BD at 90°",
            ],
            [
                'name' => '[Board S3] Q14. In trapezium ABCD with AB || DC and AD = BC (isosceles trapezium), which pair of angles is equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠A = ∠B and ∠C = ∠D', true],
                    ['∠A = ∠C and ∠B = ∠D', false],
                    ['∠A + ∠B = 180°', false],
                    ['All four angles are equal', false],
                ],
                'solution' => "Step 1: In an isosceles trapezium, angles opposite the equal non-parallel sides are equal: ∠A = ∠B and ∠C = ∠D.\nAnswer: ∠A = ∠B and ∠C = ∠D",
            ],
            [
                'name' => '[Board S3] Q15. Joining the midpoints U, V, W, X of the four sides of square CASE forms:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A square', true],
                    ['A non-square rhombus', false],
                    ['A non-square rectangle', false],
                    ['A trapezium', false],
                ],
                'solution' => "Step 1: All four sides of UVWX equal x/√2 and all four angles equal 90°, so UVWX is a square.\nAnswer: A square",
            ],
            [
                'name' => '[Board S3] Q16. A rhombus has diagonals of lengths 4 cm and 5 cm. How do its diagonals intersect?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['At their midpoints (2 cm and 2.5 cm) at 90°', true],
                    ['At their midpoints at 60°', false],
                    ['Only one diagonal is bisected', false],
                    ['At 4 cm from one end at 90°', false],
                ],
                'solution' => "Step 1: Diagonals of a rhombus bisect each other at right angles (90°).\nStep 2: Half-lengths are 4/2 = 2 cm and 5/2 = 2.5 cm.\nAnswer: At their midpoints (2 cm and 2.5 cm) at 90°",
            ],
            [
                'name' => '[Board S3] Q17. In overlapping rectangles PAIR and RODS (p. 107, Q5) with ∠IRO = 30°, what is ∠IOD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['150°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: ∠ROI = 90° − 30° = 60° in ΔROI.\nStep 2: ∠IOD = 90° − 60° = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S3] Q18. Which quadrilateral is a parallelogram with all angles 90° AND all sides equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Non-square rectangle', false],
                    ['Non-square rhombus', false],
                    ['Isosceles trapezium', false],
                ],
                'solution' => "Step 1: A square has parallel opposite sides, all angles 90°, and all sides equal.\nAnswer: Square",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): In any quadrilateral, the sum of all four interior angles is 360°. Reason (R): Any quadrilateral can be divided into two triangles by drawing a diagonal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: A diagonal splits any quadrilateral (convex or concave) into two triangles.\nStep 2: Sum = 180° + 180° = 360°, so both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): Every parallelogram is a rectangle. Reason (R): Opposite sides of a parallelogram are parallel and equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: A parallelogram need not have 90° angles, so Assertion (A) is false.\nStep 2: Reason (R) is a true property of parallelograms.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. In rectangle PQRS, diagonals meet at O and ∠QOR = 110°. Find ∠QOP and ∠OPQ.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠QOP = 70° and ∠OPQ = 55°', true],
                    ['∠QOP = 110° and ∠OPQ = 35°', false],
                    ['∠QOP = 70° and ∠OPQ = 35°', false],
                    ['∠QOP = 80° and ∠OPQ = 50°', false],
                ],
                'solution' => "Step 1: ∠QOP = 180° − 110° = 70°.\nStep 2: In isosceles ΔPOQ (OP = OQ), ∠OPQ = (180° − 70°)/2 = 55°.\nAnswer: ∠QOP = 70° and ∠OPQ = 55°",
            ],
            [
                'name' => '[Board S3] Q22. In rhombus AEIO, ∠AEI is bisected by diagonal OE such that ∠AEO = 20°. Find ∠OEI, ∠AOE, and ∠I.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠OEI = 20°, ∠AOE = 20°, ∠I = 140°', true],
                    ['∠OEI = 20°, ∠AOE = 40°, ∠I = 120°', false],
                    ['∠OEI = 40°, ∠AOE = 20°, ∠I = 140°', false],
                    ['∠OEI = 20°, ∠AOE = 20°, ∠I = 160°', false],
                ],
                'solution' => "Step 1: Diagonals bisect angles, so ∠OEI = 20° and ∠AOE = ∠EOI = 20°.\nStep 2: ∠E = 40°, so adjacent angle ∠I = 180° − 40° = 140°.\nAnswer: ∠OEI = 20°, ∠AOE = 20°, ∠I = 140°",
            ],
            [
                'name' => '[Board S3] Q23. State True or False with reason: "A quadrilateral in which the opposite angles are equal must be a parallelogram."',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['True: if opposite angles are x and y, then 2x + 2y = 360° -> x + y = 180°, so opposite sides are parallel.', true],
                    ['False: a kite has equal opposite angles without being a parallelogram.', false],
                    ['False: only rectangles have equal opposite angles.', false],
                    ['True: because all four angles must be 90°.', false],
                ],
                'solution' => "Step 1: Let opposite angle pairs be x, x and y, y. Sum = 2x + 2y = 360° -> x + y = 180°.\nStep 2: Since adjacent interior angles sum to 180°, both pairs of opposite sides are parallel -> parallelogram.\nAnswer: True: if opposite angles are x and y, then 2x + 2y = 360° -> x + y = 180°, so opposite sides are parallel.",
            ],
            [
                'name' => '[Board S3] Q24. Two equal sticks AB and CD are joined at their midpoints O. How can you use a thread with them to construct an exact 90° angle?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Fix the thread at A, pass it through C, and stretch it to B; ACBD is a rectangle, so ∠ACB = 90°.', true],
                    ['Place the two sticks parallel and tie the thread across them.', false],
                    ['Join A to B directly without C.', false],
                    ['Measure 90° with a ruler.', false],
                ],
                'solution' => "Step 1: Equal sticks bisecting each other form the diagonals of a rectangle ACBD.\nStep 2: Passing a thread from A to C to B traces two adjacent sides of the rectangle, giving ∠ACB = 90°.\nAnswer: Fix the thread at A, pass it through C, and stretch it to B; ACBD is a rectangle, so ∠ACB = 90°.",
            ],
            [
                'name' => '[Board S3] Q25. In trapezium ABCD with AB || DC and AD = BC, if ∠D = 100°, find ∠A, ∠B, and ∠C.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠A = 80°, ∠B = 80°, ∠C = 100°', true],
                    ['∠A = 100°, ∠B = 80°, ∠C = 80°', false],
                    ['∠A = 80°, ∠B = 100°, ∠C = 80°', false],
                    ['∠A = 70°, ∠B = 70°, ∠C = 110°', false],
                ],
                'solution' => "Step 1: ∠A = 180° − 100° = 80° (co-interior angles).\nStep 2: Isosceles trapezium gives ∠B = ∠A = 80° and ∠C = ∠D = 100°.\nAnswer: ∠A = 80°, ∠B = 80°, ∠C = 100°",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. If two diagonals of length 8 cm bisect each other at an arbitrary angle x°, prove algebraically that the resulting quadrilateral ABCD is ALWAYS a rectangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['In ΔAOB, base angles a = 90° − x/2; in ΔAOD, base angles b = x/2; thus each corner angle = a + b = 90°.', true],
                    ['Base angles are a = x/2 and b = 90° − x, so a + b = 90° − x/2.', false],
                    ['Only when x = 90° do the corner angles equal 90°.', false],
                    ['Corner angle = 180° − x, which equals 90° only for x = 90°.', false],
                ],
                'solution' => "Step 1: Since OA = OB = OC = OD = 4 cm, ΔAOB and ΔAOD are isosceles.\nStep 2: In ΔAOB, 2a + x = 180° -> a = 90° − x/2.\nStep 3: In ΔAOD, 2b + (180° − x) = 180° -> b = x/2.\nStep 4: Each vertex angle of ABCD is a + b = (90° − x/2) + x/2 = 90°, so ABCD is a rectangle.\nAnswer: In ΔAOB, base angles a = 90° − x/2; in ΔAOD, base angles b = x/2; thus each corner angle = a + b = 90°.",
            ],
            [
                'name' => '[Board S3] Q27. In square CASE of side x, midpoints U, V, W, X of CA, CE, ES, SA are joined. Calculate the side length of UVWX and prove each of its angles is 90°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each side = x/√2; at each midpoint, two 45° isosceles right-triangle angles leave 180° − 45° − 45° = 90°.', true],
                    ['Each side = x/2; each angle is 90°.', false],
                    ['Each side = x√2; each angle is 90°.', false],
                    ['Each side = x/√2; each angle is 60°.', false],
                ],
                'solution' => "Step 1: Half-side = x/2. By Pythagoras, UV = √((x/2)^2 + (x/2)^2) = x/√2.\nStep 2: In right isosceles ΔCUV, ∠CUV = ∠CVU = 45°.\nStep 3: At V on straight line CE, ∠UVX = 180° − 45° − 45° = 90° (and similarly at U, W, X).\nAnswer: Each side = x/√2; at each midpoint, two 45° isosceles right-triangle angles leave 180° − 45° − 45° = 90°.",
            ],
            [
                'name' => '[Board S3] Q28. Describe the steps to construct a rhombus whose diagonals are 4 cm and 5 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw AB = 5 cm, draw its perpendicular bisector at midpoint O, mark OC = OD = 2 cm on the perpendicular, and join AD, BD, CB, AC.', true],
                    ['Draw AB = 5 cm and CD = 4 cm bisecting at 60°.', false],
                    ['Draw AB = 4 cm and mark OC = OD = 5 cm.', false],
                    ['Draw AB = 5 cm and mark OC = 1 cm, OD = 3 cm.', false],
                ],
                'solution' => "Step 1: Draw diagonal AB = 5 cm and find its midpoint O.\nStep 2: Draw a line perpendicular to AB through O.\nStep 3: Mark C and D on this perpendicular with OC = OD = 4/2 = 2 cm.\nStep 4: Join A, D, B, C in order to obtain rhombus ADBC.\nAnswer: Draw AB = 5 cm, draw its perpendicular bisector at midpoint O, mark OC = OD = 2 cm on the perpendicular, and join AD, BD, CB, AC.",
            ],
            [
                'name' => '[Board S3] Q29. In rhombus GAME, using Deduction 9, prove that opposite sides EM || GA and GE || AM.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Diagonal AE forms equal alternate interior angles (a = b = c = d), so EM || GA and GE || AM.', true],
                    ['All angles of GAME are 90°, so opposite sides are parallel.', false],
                    ['By Pythagoras, EM = GA implies EM || GA.', false],
                    ['Because diagonals are equal.', false],
                ],
                'solution' => "Step 1: By ΔGAE ≅ ΔMAE (SSS), the four angles formed by diagonal AE with the sides are all equal: a = b = c = d.\nStep 2: Equal alternate angles for transversal AE with EM and GA give EM || GA.\nStep 3: Equal alternate angles for transversal AE with GE and AM give GE || AM.\nAnswer: Diagonal AE forms equal alternate interior angles (a = b = c = d), so EM || GA and GE || AM.",
            ],
            [
                'name' => '[Board S3] Q30. Explain why a parallelogram with adjacent sides 4 cm and 5 cm and one angle 30° has remaining sides 4 cm and 5 cm and remaining angles 150°, 30°, 150°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Opposite sides of a parallelogram are equal (4 cm and 5 cm); adjacent angles sum to 180° (150°) and opposite angles are equal (30°, 150°).', true],
                    ['All sides are 4 cm and all angles are 30°.', false],
                    ['Remaining angles are 60°, 120°, 150°.', false],
                    ['Remaining sides are 4 cm and 5 cm, and angles are 90°, 90°, 150°.', false],
                ],
                'solution' => "Step 1: By Property 1, opposite sides are equal: DC = AB = 4 cm and BC = AD = 5 cm.\nStep 2: By Property 3, ∠B = ∠D = 180° − 30° = 150° and ∠C = ∠A = 30°.\nAnswer: Opposite sides of a parallelogram are equal (4 cm and 5 cm); adjacent angles sum to 180° (150°) and opposite angles are equal (30°, 150°).",
            ],
            [
                'name' => '[Board S3] Q31. What are the three ways two scalene triangles (sides 6 cm, 9 cm, 12 cm) can be joined along equal sides to form quadrilaterals? Name the quadrilaterals formed.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Joining along 12 cm, 9 cm, or 6 cm gives either a kite (adjacent equal pairs) or a parallelogram (opposite equal pairs).', true],
                    ['Joining always gives a square or rectangle.', false],
                    ['Joining along 6 cm gives a rhombus.', false],
                    ['Scalene triangles cannot form a quadrilateral when joined.', false],
                ],
                'solution' => "Step 1: Join along the 12 cm side: either a kite (6, 6, 9, 9) or a parallelogram (6, 9, 6, 9).\nStep 2: Similarly, joining along the 9 cm side or 6 cm side in two orientations yields either a kite or a parallelogram.\nAnswer: Joining along 12 cm, 9 cm, or 6 cm gives either a kite (adjacent equal pairs) or a parallelogram (opposite equal pairs).",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Compare Rectangle, Square, Parallelogram, Rhombus, Kite, and Trapezium in terms of: (i) parallel sides, (ii) equal sides, (iii) diagonals bisecting each other, and (iv) diagonals meeting at 90°.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Parallel sides: all except general Kite/Trapezium (1 pair); Equal all sides: Square & Rhombus; Bisecting diagonals: Parallelogram, Rectangle, Rhombus, Square; 90° diagonals: Square, Rhombus, Kite.', true],
                    ['All 6 shapes have bisecting diagonals and 90° diagonals.', false],
                    ['Only Square has parallel opposite sides.', false],
                    ['Kite has bisecting diagonals, while Rectangle has 90° diagonals.', false],
                ],
                'solution' => "Step 1: Parallel sides: Trapezium has ≥1 pair; Parallelogram, Rectangle, Rhombus, Square have 2 pairs.\nStep 2: All 4 sides equal: Square and Rhombus.\nStep 3: Diagonals bisect each other: Parallelogram, Rectangle, Rhombus, Square.\nStep 4: Diagonals perpendicular (90°): Square, Rhombus, and Kite.\nAnswer: Parallel sides: all except general Kite/Trapezium (1 pair); Equal all sides: Square & Rhombus; Bisecting diagonals: Parallelogram, Rectangle, Rhombus, Square; 90° diagonals: Square, Rhombus, Kite.",
            ],
            [
                'name' => '[Board S3] Q33. Prove Deduction 8: in parallelogram EASY, the diagonals ES and AY bisect each other at O.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['In ΔAOE and ΔYOS: AE = YS (opp sides), ∠OAE = ∠OYS and ∠OEA = ∠OSY (alternate angles since AE || YS) -> ΔAOE ≅ ΔYOS (ASA) -> OA = OY, OE = OS.', true],
                    ['ΔAOE ≅ ΔYOS by SSS because all sides are equal.', false],
                    ['ΔAOE ≅ ΔSOY by AAS.', false],
                    ['Diagonals of a parallelogram bisect each other at 90° by RHS.', false],
                ],
                'solution' => "Step 1: In parallelogram EASY, opposite sides AE and YS are parallel and equal (AE = YS).\nStep 2: With transversals AY and ES, alternate interior angles are equal: ∠OAE = ∠OYS and ∠OEA = ∠OSY.\nStep 3: By ASA congruence, ΔAOE ≅ ΔYOS.\nStep 4: Corresponding parts give OA = OY and OE = OS, so O is the midpoint of both diagonals.\nAnswer: In ΔAOE and ΔYOS: AE = YS (opp sides), ∠OAE = ∠OYS and ∠OEA = ∠OSY (alternate angles since AE || YS) -> ΔAOE ≅ ΔYOS (ASA) -> OA = OY, OE = OS.",
            ],
            [
                'name' => '[Board S3] Q34. Find all remaining angles in the four quadrilaterals from Figure it Out (p. 102, Q1): (i) Parallelogram PARE (∠P=40°), (ii) Parallelogram PQRS (∠P=110°), (iii) Rhombus UVWX (∠XVU=30°), (iv) Rhombus AEIO (∠AEO=20°).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) E=140°,R=140°,A=40°; (ii) Q=70°,S=70°,R=110°; (iii) XVW=30°,U=W=120°,UXV=WXV=30°; (iv) OEI=AOE=EOI=20°,A=I=140°', true],
                    ['(i) E=40°,R=140°,A=140°; (ii) Q=110°,S=70°,R=70°; (iii) U=W=60°; (iv) A=I=160°', false],
                    ['(i) E=140°,R=140°,A=40°; (ii) Q=70°,S=70°,R=110°; (iii) U=W=90°; (iv) A=I=120°', false],
                    ['(i) E=120°,R=120°,A=60°; (ii) Q=70°,S=70°,R=110°; (iii) U=W=120°; (iv) A=I=140°', false],
                ],
                'solution' => "Step 1: (i) ∠E = ∠R = 140°, ∠A = ∠P = 40°.\nStep 2: (ii) ∠Q = ∠S = 70°, ∠R = 110°.\nStep 3: (iii) ∠XVW = ∠XVU = 30° -> ∠UVW = 60° -> ∠U = ∠W = 120°, ∠UXV = ∠WXV = 30°.\nStep 4: (iv) ∠OEI = ∠AOE = ∠EOI = 20°, ∠E = ∠O = 40° -> ∠A = ∠I = 140°.\nAnswer: (i) E=140°,R=140°,A=40°; (ii) Q=70°,S=70°,R=110°; (iii) XVW=30°,U=W=120°,UXV=WXV=30°; (iv) OEI=AOE=EOI=20°,A=I=140°",
            ],
            [
                'name' => '[Board S3] Q35. Explain the difference between inductive observation (forming a conjecture) and deductive proof in geometry, using the rectangle diagonal property as an example.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Measuring several rectangles gives a conjecture (high confidence, not 100% certain for the 1000th rectangle); proving ΔAOB ≅ ΔCOD (AAS) guarantees it for ALL rectangles.', true],
                    ['Measuring 5 rectangles is a complete proof for all rectangles.', false],
                    ['Deduction only works on paper, not for real-world wooden frames.', false],
                    ['A conjecture is always false until proven.', false],
                ],
                'solution' => "Step 1: Measuring constructed rectangles helps us discover patterns and form a conjecture.\nStep 2: However, measurements cannot check infinitely many rectangles (like the 1000th one).\nStep 3: Deductive reasoning (using triangle congruence ΔAOB ≅ ΔCOD) proves that the diagonals bisect each other in every rectangle.\nAnswer: Measuring several rectangles gives a conjecture (high confidence, not 100% certain for the 1000th rectangle); proving ΔAOB ≅ ΔCOD (AAS) guarantees it for ALL rectangles.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study — Geoboard Exploration: On a dot grid, two perpendicular rubber bands of length 10 units bisect each other. First, you join their endpoints. Next, you shorten one rubber band to 6 units (keeping it centred). Identify both shapes and their side lengths.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['First: Square (side 5√2 units); Second: Rhombus (side √(5^2 + 3^2) = √34 units)', true],
                    ['First: Rectangle (side 10 units); Second: Kite (side 6 units)', false],
                    ['First: Square (side 10 units); Second: Parallelogram (side 8 units)', false],
                    ['First: Rhombus; Second: Trapezium', false],
                ],
                'solution' => "Step 1: Equal perpendicular bisecting diagonals (10 and 10) form a square with side √(5^2 + 5^2) = 5√2.\nStep 2: Unequal perpendicular bisecting diagonals (10 and 6) form a rhombus with side √(5^2 + 3^2) = √34.\nAnswer: First: Square (side 5√2 units); Second: Rhombus (side √(5^2 + 3^2) = √34 units)",
            ],
            [
                'name' => '[Board S3] Q37. Case Study — Circular Park Paths: A circular park with centre O has two straight walking paths PL and AM that are perpendicular diameters of length 200 m each. What shape is formed by connecting A, P, M, L in order, and what is the area of the quadrilateral APML?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Square; Area = (1/2) × 200 × 200 = 20,000 m^2', true],
                    ['Rectangle (non-square); Area = 40,000 m^2', false],
                    ['Rhombus (non-square); Area = 10,000 m^2', false],
                    ['Square; Area = 40,000 m^2', false],
                ],
                'solution' => "Step 1: Perpendicular equal diameters bisect each other at 90°, so APML is a square.\nStep 2: Area of a square with diagonal d = 200 m is (1/2) × d^2 = (1/2) × 200 × 200 = 20,000 m^2.\nAnswer: Square; Area = (1/2) × 200 × 200 = 20,000 m^2",
            ],
            [
                'name' => '[Board S3] Q38. Case Study — Trapezium vs Parallelogram: A student claims "Every trapezium is a parallelogram" and "Isosceles trapeziums are parallelograms." Correct both statements using definitions.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Both are false: a trapezium only needs 1 pair of parallel sides (and an isosceles trapezium’s equal sides are non-parallel); conversely, every parallelogram IS a trapezium.', true],
                    ['Both are true because trapeziums have 2 pairs of parallel sides.', false],
                    ['First is false, second is true.', false],
                    ['Neither shape has parallel sides.', false],
                ],
                'solution' => "Step 1: A trapezium requires at least one pair of parallel opposite sides, whereas a parallelogram requires both pairs to be parallel.\nStep 2: Hence every parallelogram is a trapezium, but a trapezium (even isosceles) need not be a parallelogram.\nAnswer: Both are false: a trapezium only needs 1 pair of parallel sides (and an isosceles trapezium’s equal sides are non-parallel); conversely, every parallelogram IS a trapezium.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Quadrilaterals, Board Set-3',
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
