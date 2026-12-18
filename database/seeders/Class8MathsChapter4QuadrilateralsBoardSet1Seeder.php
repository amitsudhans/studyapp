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

class Class8MathsChapter4QuadrilateralsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. The word "quadrilateral" is derived from the Latin words quadri and latus, which mean:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Four and sides', true],
                    ['Four and angles', false],
                    ['Equal and parallel', false],
                    ['Right and angles', false],
                ],
                'solution' => "Step 1: 'Quadri' means four and 'latus' refers to sides.\nStep 2: Thus a quadrilateral is a closed four-sided figure with straight sides.\nAnswer: Four and sides",
            ],
            [
                'name' => '[Board S1] Q2. A carpenter has an 8 cm strip of wood and wants to join a second strip so that a thread around their endpoints forms a rectangle. What must be the length of the second strip and where must they be joined?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm, joined at their midpoints', true],
                    ['8 cm, joined at 2 cm from one end', false],
                    ['4 cm, joined at their midpoints', false],
                    ['16 cm, joined at 90°', false],
                ],
                'solution' => "Step 1: The diagonals of a rectangle are equal in length and bisect each other.\nStep 2: Therefore, the second strip must also be 8 cm long, and they must be joined at their midpoints (4 cm from each end).\nAnswer: 8 cm, joined at their midpoints",
            ],
            [
                'name' => '[Board S1] Q3. In a rectangle, if the two equal diagonals bisect each other at an angle of x°, what is the angle a between a diagonal and the side opposite to x°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90° − x/2', true],
                    ['x/2', false],
                    ['180° − x', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: In isosceles ΔAOB (OA = OB), the base angles are equal: a + a + x = 180°.\nStep 2: 2a = 180° − x, so a = 90° − x/2.\nAnswer: 90° − x/2",
            ],
            [
                'name' => '[Board S1] Q4. What is the sum of all four interior angles of any quadrilateral?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['270°', false],
                    ['540°', false],
                ],
                'solution' => "Step 1: Drawing one diagonal splits any quadrilateral into two triangles.\nStep 2: Each triangle has angle sum 180°, so total = 180° + 180° = 360°.\nAnswer: 360°",
            ],
            [
                'name' => '[Board S1] Q5. Can a quadrilateral have three angles equal to 90° and the fourth angle NOT equal to 90°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, the fourth angle must be 360° − 270° = 90°', true],
                    ['Yes, if opposite sides are unequal', false],
                    ['Yes, if it is a trapezium', false],
                    ['Yes, if it is concave', false],
                ],
                'solution' => "Step 1: The angle sum of any quadrilateral is 360°.\nStep 2: If three angles are 90° each, their sum is 270°, forcing the fourth angle to be 360° − 270° = 90°.\nAnswer: No, the fourth angle must be 360° − 270° = 90°",
            ],
            [
                'name' => '[Board S1] Q6. Which of the following statements about squares and rectangles is ALWAYS true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every square is a rectangle', true],
                    ['Every rectangle is a square', false],
                    ['A square has unequal diagonals', false],
                    ['A rectangle is not a parallelogram', false],
                ],
                'solution' => "Step 1: A square has all angles 90°, which satisfies the definition of a rectangle.\nStep 2: Not every rectangle has all four sides equal, so every square is a rectangle, not vice versa.\nAnswer: Every square is a rectangle",
            ],
            [
                'name' => '[Board S1] Q7. What angle does each diagonal of a square make with its sides?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: The diagonals of a square bisect its 90° vertex angles.\nStep 2: 90° ÷ 2 = 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S1] Q8. Consider a circle with centre O. If PL and AM are two perpendicular diameters, what type of quadrilateral is APML?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Non-square rectangle', false],
                    ['Non-square rhombus', false],
                    ['Trapezium', false],
                ],
                'solution' => "Step 1: Both PL and AM are diameters, so they have equal lengths and bisect each other at the centre O.\nStep 2: Since they are also perpendicular (90°), APML has equal diagonals bisecting at 90°, so it is a square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S1] Q9. In a parallelogram ABCD, if ∠A = 30°, what are the measures of ∠B, ∠C, and ∠D?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠B = 150°, ∠C = 30°, ∠D = 150°', true],
                    ['∠B = 30°, ∠C = 150°, ∠D = 150°', false],
                    ['∠B = 60°, ∠C = 30°, ∠D = 60°', false],
                    ['∠B = 150°, ∠C = 150°, ∠D = 30°', false],
                ],
                'solution' => "Step 1: Adjacent angles of a parallelogram add up to 180°, so ∠B = ∠D = 180° − 30° = 150°.\nStep 2: Opposite angles are equal, so ∠C = ∠A = 30°.\nAnswer: ∠B = 150°, ∠C = 30°, ∠D = 150°",
            ],
            [
                'name' => '[Board S1] Q10. Which congruence condition is used in Deduction 8 to prove that the diagonals of parallelogram EASY bisect each other (ΔAOE ≅ ΔYOS)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ASA', true],
                    ['SSS', false],
                    ['RHS', false],
                    ['SSA', false],
                ],
                'solution' => "Step 1: Opposite sides AE = YS, and alternate interior angles at A, Y and E, S are equal.\nStep 2: By ASA congruence, ΔAOE ≅ ΔYOS, giving OA = OY and OE = OS.\nAnswer: ASA",
            ],
            [
                'name' => '[Board S1] Q11. In a rhombus ABCD, if ∠A = 50°, what is the measure of ∠B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['130°', true],
                    ['50°', false],
                    ['65°', false],
                    ['100°', false],
                ],
                'solution' => "Step 1: Every rhombus is a parallelogram, so adjacent angles are supplementary.\nStep 2: ∠B = 180° − 50° = 130°.\nAnswer: 130°",
            ],
            [
                'name' => '[Board S1] Q12. At what angle do the diagonals of a rhombus intersect each other?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: By Property 6 of a rhombus (Deduction 10), its diagonals bisect each other at 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S1] Q13. On a geoboard, you place two rubber bands of equal length perpendicular to each other at their midpoints and join the ends. Then you extend ONE diagonal by 2 cm on both sides. What new quadrilateral do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus (non-square)', true],
                    ['Rectangle (non-square)', false],
                    ['Square', false],
                    ['Trapezium', false],
                ],
                'solution' => "Step 1: Extending both ends equally keeps the intersection at the midpoint, and the diagonals remain perpendicular.\nStep 2: However, the diagonals are now of unequal length, so the figure is a rhombus.\nAnswer: Rhombus (non-square)",
            ],
            [
                'name' => '[Board S1] Q14. If you join two equilateral triangles of side 4 cm along one side, what quadrilateral is formed and what are its interior angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus with angles 60°, 120°, 60°, 120°', true],
                    ['Square with angles 90°, 90°, 90°, 90°', false],
                    ['Rectangle with angles 90°, 90°, 90°, 90°', false],
                    ['Kite with angles 60°, 90°, 120°, 90°', false],
                ],
                'solution' => "Step 1: All four outer sides have length 4 cm, so it is a rhombus.\nStep 2: Two opposite angles are 60° each, and the other two are 60° + 60° = 120° each.\nAnswer: Rhombus with angles 60°, 120°, 60°, 120°",
            ],
            [
                'name' => '[Board S1] Q15. Which quadrilateral is defined as having two non-overlapping adjacent pairs of sides of equal length (AB = BC, CD = DA)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kite', true],
                    ['Trapezium', false],
                    ['Parallelogram', false],
                    ['Rectangle', false],
                ],
                'solution' => "Step 1: A quadrilateral ABCD with AB = BC and CD = DA (two pairs of equal adjacent sides) is a kite.\nAnswer: Kite",
            ],
            [
                'name' => '[Board S1] Q16. In trapezium PQRS with PQ || SR, if ∠P = 135° and ∠Q = 105°, find ∠S and ∠R.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠S = 45°, ∠R = 75°', true],
                    ['∠S = 75°, ∠R = 45°', false],
                    ['∠S = 135°, ∠R = 105°', false],
                    ['∠S = 55°, ∠R = 85°', false],
                ],
                'solution' => "Step 1: Since PQ || SR, interior angles on the same side sum to 180°.\nStep 2: ∠S = 180° − 135° = 45°, and ∠R = 180° − 105° = 75°.\nAnswer: ∠S = 45°, ∠R = 75°",
            ],
            [
                'name' => '[Board S1] Q17. What quadrilateral is BOTH a kite and a parallelogram?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus (including Square)', true],
                    ['Non-square Rectangle', false],
                    ['Isosceles Trapezium', false],
                    ['Scalene Trapezium', false],
                ],
                'solution' => "Step 1: A kite has AB = BC and CD = DA; a parallelogram has AB = CD and BC = DA.\nStep 2: Together, all four sides are equal: AB = BC = CD = DA, which defines a rhombus (and squares are special rhombuses).\nAnswer: Rhombus (including Square)",
            ],
            [
                'name' => '[Board S1] Q18. In an isosceles trapezium ABCD with AB || DC and AD = BC, if ∠D = 100°, find ∠A and ∠B.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠A = 80°, ∠B = 80°', true],
                    ['∠A = 100°, ∠B = 100°', false],
                    ['∠A = 80°, ∠B = 100°', false],
                    ['∠A = 60°, ∠B = 60°', false],
                ],
                'solution' => "Step 1: Since AB || DC, ∠A + ∠D = 180°, so ∠A = 180° − 100° = 80°.\nStep 2: In an isosceles trapezium, angles opposite the equal sides are equal, so ∠B = ∠A = 80°.\nAnswer: ∠A = 80°, ∠B = 80°",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): Every square is a rhombus, a rectangle, and a parallelogram. Reason (R): A square has all sides equal, all angles 90°, and opposite sides parallel.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Equal sides satisfy the rhombus definition; 90° angles satisfy the rectangle definition; parallel opposite sides satisfy the parallelogram definition.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): A quadrilateral whose diagonals are equal and bisect each other must be a square. Reason (R): Diagonals of a square are equal and bisect each other at 90°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Equal diagonals that bisect each other guarantee a rectangle, NOT necessarily a square (unless they also intersect at 90°).\nStep 2: Thus Assertion (A) is false, while Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. In rectangle ABCD with diagonals intersecting at O, if ∠CAB = 30°, find ∠ABD, ∠CAD, and ∠ACB.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠ABD = 30°, ∠CAD = 60°, ∠ACB = 60°', true],
                    ['∠ABD = 60°, ∠CAD = 30°, ∠ACB = 30°', false],
                    ['∠ABD = 30°, ∠CAD = 30°, ∠ACB = 60°', false],
                    ['∠ABD = 45°, ∠CAD = 45°, ∠ACB = 45°', false],
                ],
                'solution' => "Step 1: In ΔAOB, OA = OB, so ∠ABD = ∠CAB = 30°.\nStep 2: Since ∠DAB = 90°, ∠CAD = 90° − 30° = 60°.\nStep 3: Since AD || BC, alternate angle ∠ACB = ∠CAD = 60°.\nAnswer: ∠ABD = 30°, ∠CAD = 60°, ∠ACB = 60°",
            ],
            [
                'name' => '[Board S1] Q22. In parallelogram PARE, ∠P = 40°. Find ∠E, ∠R, and ∠A.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠E = 140°, ∠R = 140°, ∠A = 40°', true],
                    ['∠E = 40°, ∠R = 140°, ∠A = 140°', false],
                    ['∠E = 140°, ∠R = 40°, ∠A = 140°', false],
                    ['∠E = 120°, ∠R = 120°, ∠A = 40°', false],
                ],
                'solution' => "Step 1: Adjacent angles add to 180°, so ∠E = 180° − 40° = 140°.\nStep 2: Opposite angles are equal, so ∠R = ∠E = 140° and ∠A = ∠P = 40°.\nAnswer: ∠E = 140°, ∠R = 140°, ∠A = 40°",
            ],
            [
                'name' => '[Board S1] Q23. Is every quadrilateral whose opposite sides are parallel and equal a rectangle? Why or why not?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, it defines a parallelogram; its angles need not be 90°.', true],
                    ['Yes, parallel equal opposite sides always force 90° angles.', false],
                    ['No, because rectangles do not have parallel opposite sides.', false],
                    ['Yes, unless it is a square.', false],
                ],
                'solution' => "Step 1: Opposite sides being parallel and equal is true for any parallelogram (e.g., a 30°–150° parallelogram).\nStep 2: For a rectangle, all angles must also be 90°.\nAnswer: No, it defines a parallelogram; its angles need not be 90°.",
            ],
            [
                'name' => '[Board S1] Q24. Explain why a quadrilateral whose diagonals are perpendicular to each other need NOT be a rhombus.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A kite also has perpendicular diagonals, even when its two pairs of adjacent sides have different lengths.', true],
                    ['A rectangle has perpendicular diagonals without equal sides.', false],
                    ['A rhombus does not have perpendicular diagonals.', false],
                    ['Only squares have perpendicular diagonals.', false],
                ],
                'solution' => "Step 1: In a kite, one diagonal is the perpendicular bisector of the other, so the diagonals meet at 90°.\nStep 2: Yet a kite can have unequal pairs of sides (e.g., 6 cm and 9 cm), so it is not necessarily a rhombus.\nAnswer: A kite also has perpendicular diagonals, even when its two pairs of adjacent sides have different lengths.",
            ],
            [
                'name' => '[Board S1] Q25. In the paper-folding puzzle "Which Quad?", you fold a rectangular sheet in half, then into a quarter, make a triangular crease at the centre corner, and unfold it. What quadrilateral is formed by the creases?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Rhombus', true],
                    ['Trapezium', false],
                    ['Kite (non-rhombus)', false],
                    ['Scalene quadrilateral', false],
                ],
                'solution' => "Step 1: Folding into quarters creates two perpendicular crease axes (the diagonals) meeting at the centre.\nStep 2: The symmetric triangular crease makes all four sides equal, forming a rhombus.\nAnswer: Rhombus",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. In rectangle PQRS, the diagonals PR and QS intersect at O, and ∠QOR = 110°. Find ∠POS, ∠QOP, ∠OQR, and ∠OQP.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠POS = 110°, ∠QOP = 70°, ∠OQR = 35°, ∠OQP = 55°', true],
                    ['∠POS = 70°, ∠QOP = 110°, ∠OQR = 55°, ∠OQP = 35°', false],
                    ['∠POS = 110°, ∠QOP = 70°, ∠OQR = 55°, ∠OQP = 35°', false],
                    ['∠POS = 110°, ∠QOP = 80°, ∠OQR = 35°, ∠OQP = 55°', false],
                ],
                'solution' => "Step 1: ∠POS = ∠QOR = 110° (vertically opposite angles).\nStep 2: ∠QOP = 180° − 110° = 70° (linear pair).\nStep 3: In isosceles ΔOQR (OQ = OR), ∠OQR = (180° − 110°)/2 = 35°.\nStep 4: Since ∠PQR = 90°, ∠OQP = 90° − 35° = 55°.\nAnswer: ∠POS = 110°, ∠QOP = 70°, ∠OQR = 35°, ∠OQP = 55°",
            ],
            [
                'name' => '[Board S1] Q27. In rhombus UVWX, diagonal VX makes ∠XVU = 30° with side UV. Find ∠XVW, ∠UVW, ∠U, and ∠W.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠XVW = 30°, ∠UVW = 60°, ∠U = 120°, ∠W = 120°', true],
                    ['∠XVW = 60°, ∠UVW = 90°, ∠U = 90°, ∠W = 90°', false],
                    ['∠XVW = 30°, ∠UVW = 60°, ∠U = 60°, ∠W = 60°', false],
                    ['∠XVW = 15°, ∠UVW = 45°, ∠U = 135°, ∠W = 135°', false],
                ],
                'solution' => "Step 1: Diagonals of a rhombus bisect its angles, so ∠XVW = ∠XVU = 30°.\nStep 2: Therefore, ∠UVW = 30° + 30° = 60°.\nStep 3: Adjacent angles add to 180°, so ∠U = 180° − 60° = 120°, and opposite angle ∠W = ∠U = 120°.\nAnswer: ∠XVW = 30°, ∠UVW = 60°, ∠U = 120°, ∠W = 120°",
            ],
            [
                'name' => '[Board S1] Q28. CASE is a square, and U, V, W, X are the midpoints of CA, CE, ES, SA respectively. What type of quadrilateral is UVWX? Justify.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Square (all sides equal x/√2 and all interior angles 90°)', true],
                    ['Non-square rhombus', false],
                    ['Non-square rectangle', false],
                    ['Isosceles trapezium', false],
                ],
                'solution' => "Step 1: Let side of square CASE be x; each half-side is x/2.\nStep 2: In right ΔCUV, UV = √((x/2)^2 + (x/2)^2) = x/√2. Similarly UX = XW = VW = x/√2.\nStep 3: Since CU = CV and ∠C = 90°, ∠CUV = ∠CVU = 45°. At midpoint V, ∠UVX = 180° − 45° − 45° = 90°.\nStep 4: All sides are equal and all angles are 90°, so UVWX is a square.\nAnswer: Square (all sides equal x/√2 and all interior angles 90°)",
            ],
            [
                'name' => '[Board S1] Q29. Prove that if a quadrilateral has all four sides equal and one angle equal to 90°, it must be a square.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Four equal sides make it a rhombus; in a rhombus, adjacent angles sum to 180° and opposite angles are equal, forcing all four angles to be 90°.', true],
                    ['One 90° angle forces only the opposite angle to be 90°, not the adjacent ones.', false],
                    ['It is a kite, so its angles cannot all be 90°.', false],
                    ['Four equal sides already force 90° even without knowing one angle is 90°.', false],
                ],
                'solution' => "Step 1: A quadrilateral with four equal sides is a rhombus.\nStep 2: In a rhombus, opposite angles are equal, so the angle opposite to 90° is also 90°.\nStep 3: Adjacent angles are supplementary (180°), so the remaining two angles are each 180° − 90° = 90°.\nStep 4: All sides equal and all angles 90° -> it is a square.\nAnswer: Four equal sides make it a rhombus; in a rhombus, adjacent angles sum to 180° and opposite angles are equal, forcing all four angles to be 90°.",
            ],
            [
                'name' => '[Board S1] Q30. What type of quadrilateral is ABCD if its opposite sides are equal (AB = CD and BC = AD)? Justify using triangle congruence.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Parallelogram (ΔABC ≅ ΔCDA by SSS -> alternate interior angles equal -> AB || CD and BC || AD)', true],
                    ['Always a rectangle', false],
                    ['Always a rhombus', false],
                    ['Trapezium only (not a parallelogram)', false],
                ],
                'solution' => "Step 1: Join diagonal AC. In ΔABC and ΔCDA: AB = CD, BC = AD, and AC = AC (common).\nStep 2: By SSS congruence, ΔABC ≅ ΔCDA.\nStep 3: Corresponding alternate interior angles are equal (∠BAC = ∠DCA and ∠BCA = ∠DAC), so AB || CD and BC || AD.\nStep 4: Both pairs of opposite sides are parallel, so ABCD is a parallelogram.\nAnswer: Parallelogram (ΔABC ≅ ΔCDA by SSS -> alternate interior angles equal -> AB || CD and BC || AD)",
            ],
            [
                'name' => '[Board S1] Q31. In kite ABCD (AB = BC, CD = DA), show why diagonal BD bisects ∠ABC and ∠ADC, and bisects AC at 90°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABD ≅ ΔCBD (SSS) gives angle bisection; then ΔAOB ≅ ΔCOB (SAS) gives AO = OC and ∠AOB = ∠COB = 90°.', true],
                    ['ΔABD ≅ ΔCBD (AAS) because AB || CD.', false],
                    ['Kite diagonals bisect each other equally (BO = OD and AO = OC).', false],
                    ['All four angles of a kite are 90°.', false],
                ],
                'solution' => "Step 1: In ΔABD and ΔCBD: AB = CB, AD = CD, and BD = BD -> ΔABD ≅ ΔCBD (SSS).\nStep 2: Hence ∠ABD = ∠CBD and ∠ADB = ∠CDB (BD bisects ∠ABC and ∠ADC).\nStep 3: In ΔAOB and ΔCOB: AB = CB, ∠ABO = ∠CBO, OB = OB -> ΔAOB ≅ ΔCOB (SAS).\nStep 4: Thus AO = OC and ∠AOB = ∠COB = 180°/2 = 90°.\nAnswer: ΔABD ≅ ΔCBD (SSS) gives angle bisection; then ΔAOB ≅ ΔCOB (SAS) gives AO = OC and ∠AOB = ∠COB = 90°.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Using Deduction 4, prove that if all four angles of a quadrilateral ABCD are 90°, then its opposite sides must be equal and parallel (so it is a rectangle).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Join BD: ∠1 = ∠2 = 90° − ∠3 gives ΔBAD ≅ ΔDCB (AAS) -> AD = CB, DC = BA; also ∠A + ∠B = 180° -> AD || BC and AB || DC.', true],
                    ['Join BD: ΔBAD ≅ ΔDCB by SSS directly.', false],
                    ['Opposite sides cannot be proved equal from 90° angles alone.', false],
                    ['ΔBAD ≅ ΔCDB by SAS.', false],
                ],
                'solution' => "Step 1: Join diagonal BD to form ΔBAD and ΔDCB.\nStep 2: At B, ∠3 + ∠1 = 90°; in ΔBCD, ∠3 + ∠2 + 90° = 180°, so ∠3 + ∠2 = 90°, giving ∠1 = ∠2.\nStep 3: With ∠A = ∠C = 90°, ∠1 = ∠2, and common side BD, ΔBAD ≅ ΔDCB by AAS.\nStep 4: Thus AD = CB and DC = BA (opposite sides equal).\nStep 5: Since ∠A + ∠B = 90° + 90° = 180° (same-side interior angles), AD || BC; similarly AB || DC.\nAnswer: Join BD: ∠1 = ∠2 = 90° − ∠3 gives ΔBAD ≅ ΔDCB (AAS) -> AD = CB, DC = BA; also ∠A + ∠B = 180° -> AD || BC and AB || DC.",
            ],
            [
                'name' => '[Board S1] Q33. Classify each of the following statements as True or False: (i) A quadrilateral having three right angles must be a rectangle; (ii) A quadrilateral whose diagonals bisect each other must be a parallelogram; (iii) A quadrilateral with opposite angles equal must be a parallelogram; (iv) Isosceles trapeziums are parallelograms.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) True, (ii) True, (iii) True, (iv) False', true],
                    ['(i) False, (ii) True, (iii) True, (iv) False', false],
                    ['(i) True, (ii) True, (iii) False, (iv) True', false],
                    ['(i) True, (ii) False, (iii) True, (iv) False', false],
                ],
                'solution' => "Step 1: (i) True — fourth angle = 360° − 270° = 90°, so all four angles are 90° (rectangle).\nStep 2: (ii) True — bisecting diagonals form congruent opposite triangles (SAS), making opposite sides parallel.\nStep 3: (iii) True — 2x + 2y = 360° -> x + y = 180°, so adjacent angles are supplementary and opposite sides are parallel.\nStep 4: (iv) False — the non-parallel equal sides of an isosceles trapezium need not be parallel.\nAnswer: (i) True, (ii) True, (iii) True, (iv) False",
            ],
            [
                'name' => '[Board S1] Q34. Prove Property 2 of an isosceles trapezium UVWX (UV || XW, UX = VW): show that the base angles ∠U and ∠V are equal.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Drop perpendiculars XY and WZ to UV; XWZY is a rectangle so XY = WZ; then ΔUXY ≅ ΔVWZ (RHS) gives ∠U = ∠V.', true],
                    ['Draw diagonal UW; ΔUXW ≅ ΔVWU by SSS directly.', false],
                    ['∠U + ∠V = 180° always in an isosceles trapezium.', false],
                    ['ΔUXY ≅ ΔVWZ by AAA.', false],
                ],
                'solution' => "Step 1: Draw XY ⊥ UV and WZ ⊥ UV.\nStep 2: Since XW || UV and both perpendiculars meet UV at 90°, XWZY is a rectangle, so XY = WZ.\nStep 3: In right triangles ΔUXY and ΔVWZ: ∠XYU = ∠WZV = 90°, hypotenuse UX = VW, and leg XY = WZ.\nStep 4: By RHS congruence, ΔUXY ≅ ΔVWZ, hence ∠U = ∠V.\nAnswer: Drop perpendiculars XY and WZ to UV; XWZY is a rectangle so XY = WZ; then ΔUXY ≅ ΔVWZ (RHS) gives ∠U = ∠V.",
            ],
            [
                'name' => '[Board S1] Q35. Will the sum of the interior angles in a concave quadrilateral ADCB (where one interior angle at D is > 180°) also be 360°? Prove it and verify the angle sum of a rectangle PAIR and RODS problem where ∠IRO = 30°.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Yes, joining BD splits concave ADCB into ΔADB and ΔBDC (180° + 180° = 360°); in PAIR & RODS, ∠IOD = 30°.', true],
                    ['No, concave quadrilaterals have angle sum 180°; ∠IOD = 60°.', false],
                    ['Yes, angle sum is 360°; ∠IOD = 90°.', false],
                    ['No, concave quadrilaterals have angle sum 540°; ∠IOD = 30°.', false],
                ],
                'solution' => "Step 1: Join the interior diagonal BD inside concave quadrilateral ADCB.\nStep 2: It forms two triangles ΔADB and ΔBDC, each with angle sum 180°, so total = 180° + 180° = 360°.\nStep 3: In the overlapping rectangles PAIR and RODS (p. 107, Q5), ∠IOD = 30°.\nAnswer: Yes, joining BD splits concave ADCB into ΔADB and ΔBDC (180° + 180° = 360°); in PAIR & RODS, ∠IOD = 30°.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study — Framing a Rectangular Window: A carpenter in Mozambique uses two equal wooden strips of length 10 cm, joins them at their midpoints (5 cm each), and stretches a thread around their four endpoints. If the angle between the strips is 60°, find the interior angles of the triangles formed and verify the corner angle of the frame.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Angles in 60° triangle: 60°, 60°, 60°; in 120° triangle: 120°, 30°, 30°; corner angle = 60° + 30° = 90° (rectangle).', true],
                    ['Angles in 60° triangle: 60°, 90°, 30°; corner angle = 120°.', false],
                    ['Angles in 120° triangle: 120°, 40°, 20°; corner angle = 100°.', false],
                    ['Since strips meet at 60°, the frame is a rhombus with 60° and 120° corners.', false],
                ],
                'solution' => "Step 1: In the isosceles triangle with 60° at O, each base angle a = (180° − 60°)/2 = 60°.\nStep 2: Adjacent central angle = 180° − 60° = 120°; its base angles b = (180° − 120°)/2 = 30°.\nStep 3: Each corner angle = a + b = 60° + 30° = 90°, so the frame is a rectangle.\nAnswer: Angles in 60° triangle: 60°, 60°, 60°; in 120° triangle: 120°, 30°, 30°; corner angle = 60° + 30° = 90° (rectangle).",
            ],
            [
                'name' => '[Board S1] Q37. Case Study — Joining Isosceles Triangles: A student cuts two identical isosceles triangles with sides 8 cm, 8 cm, and 6 cm. What two different types of quadrilaterals can be formed by joining them along equal-length sides?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Rhombus (joined along the 6 cm base) and Parallelogram or Kite (joined along an 8 cm side)', true],
                    ['Square and Trapezium only', false],
                    ['Rectangle and Trapezium only', false],
                    ['Only a rhombus can be formed', false],
                ],
                'solution' => "Step 1: Joining along the 6 cm sides places all four 8 cm sides on the outside -> a rhombus (sides 8, 8, 8, 8).\nStep 2: Joining along an 8 cm side places 6 cm and 8 cm sides on the outside: opposite sides equal (6, 8, 6, 8) gives a parallelogram, or adjacent pairs equal (6, 6, 8, 8) gives a kite.\nAnswer: Rhombus (joined along the 6 cm base) and Parallelogram or Kite (joined along an 8 cm side)",
            ],
            [
                'name' => '[Board S1] Q38. Case Study — Venn Diagram of Quadrilaterals: Based on the Venn diagram in Chapter 4 (Trapezium, Parallelogram, Rectangle, Rhombus, Square, Kite), which statement is true?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Every rhombus is a kite, and every square lies in the intersection of rectangles and rhombuses.', true],
                    ['Every kite is a rhombus, and every parallelogram is a rectangle.', false],
                    ['Trapezium lies completely inside Parallelogram.', false],
                    ['Square lies outside Kite.', false],
                ],
                'solution' => "Step 1: In the Venn diagram, Parallelogram sits inside Trapezium; Rectangle and Rhombus sit inside Parallelogram.\nStep 2: Square is the intersection of Rectangle and Rhombus.\nStep 3: Rhombus sits inside Kite (every rhombus is a kite, though not every kite is a rhombus).\nAnswer: Every rhombus is a kite, and every square lies in the intersection of rectangles and rhombuses.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Quadrilaterals, Board Set-1',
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
