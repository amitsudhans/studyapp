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

class Class8MathsChapter4QuadrilateralsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Which of the following is NOT sufficient by itself to guarantee a quadrilateral is a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Opposite sides are parallel and equal', true],
                    ['All four angles are 90°', false],
                    ['Diagonals are equal and bisect each other', false],
                    ['Three angles are 90°', false],
                ],
                'solution' => "Step 1: Opposite sides parallel and equal defines a parallelogram, whose angles need not be 90°.\nStep 2: All 4 angles 90°, three angles 90°, and equal bisecting diagonals each guarantee a rectangle.\nAnswer: Opposite sides are parallel and equal",
            ],
            [
                'name' => '[Board S4] Q2. In rectangle ABCD, if diagonal AC = 12 cm, what is the length of BD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['24 cm', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: Diagonals of a rectangle are always equal in length: BD = AC = 12 cm.\nAnswer: 12 cm",
            ],
            [
                'name' => '[Board S4] Q3. In a rectangle, if the angle between the diagonals is 140°, what are the acute angles between a diagonal and the sides?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20° and 70°', true],
                    ['40° and 50°', false],
                    ['35° and 55°', false],
                    ['30° and 60°', false],
                ],
                'solution' => "Step 1: In the 140° isosceles triangle, base angles = (180° − 140°)/2 = 20°.\nStep 2: In the 40° (= 180° − 140°) isosceles triangle, base angles = (180° − 40°)/2 = 70°.\nAnswer: 20° and 70°",
            ],
            [
                'name' => '[Board S4] Q4. If three angles of a quadrilateral are 85°, 95°, and 110°, what is the fourth angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70°', true],
                    ['80°', false],
                    ['90°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: Sum of angles = 360°.\nStep 2: Fourth angle = 360° − (85° + 95° + 110°) = 360° − 290° = 70°.\nAnswer: 70°",
            ],
            [
                'name' => '[Board S4] Q5. In a square ABCD with diagonals intersecting at O, what is ∠AOB?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['60°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: Diagonals of a square bisect each other at 90°, so ∠AOB = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S4] Q6. In parallelogram ABCD, AB || CD and AD || BC. Why do ∠A and ∠D sum to 180°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They are interior angles on the same side of transversal AD between parallel lines AB and CD', true],
                    ['They are vertically opposite angles', false],
                    ['They are alternate interior angles', false],
                    ['Every angle of a parallelogram is 90°', false],
                ],
                'solution' => "Step 1: With AB || CD and transversal AD, ∠A and ∠D are co-interior (same-side interior) angles, so ∠A + ∠D = 180°.\nAnswer: They are interior angles on the same side of transversal AD between parallel lines AB and CD",
            ],
            [
                'name' => '[Board S4] Q7. In parallelogram EASY, diagonals ES and AY intersect at O. If OE = 4.5 cm and OA = 6 cm, find ES and AY.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ES = 9 cm, AY = 12 cm', true],
                    ['ES = 4.5 cm, AY = 6 cm', false],
                    ['ES = 9 cm, AY = 9 cm', false],
                    ['ES = 12 cm, AY = 9 cm', false],
                ],
                'solution' => "Step 1: Diagonals of a parallelogram bisect each other.\nStep 2: ES = 2 × OE = 2 × 4.5 = 9 cm, and AY = 2 × OA = 2 × 6 = 12 cm.\nAnswer: ES = 9 cm, AY = 12 cm",
            ],
            [
                'name' => '[Board S4] Q8. In rhombus GAME, if ∠G = 70°, what is ∠E?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['35°', false],
                    ['140°', false],
                ],
                'solution' => "Step 1: Adjacent angles of a rhombus are supplementary: ∠E = 180° − 70° = 110°.\nAnswer: 110°",
            ],
            [
                'name' => '[Board S4] Q9. Joining two isosceles triangles of sides 8 cm, 8 cm, 6 cm along their 6 cm side produces a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus', true],
                    ['Rectangle', false],
                    ['Square', false],
                    ['Trapezium (non-parallelogram)', false],
                ],
                'solution' => "Step 1: Joining along the 6 cm base puts the four 8 cm sides on the boundary -> a rhombus.\nAnswer: Rhombus",
            ],
            [
                'name' => '[Board S4] Q10. In a kite ABCD (AB = BC, CD = DA), if AB = 6 cm and CD = 9 cm, what is the perimeter of the kite?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 cm', true],
                    ['15 cm', false],
                    ['36 cm', false],
                    ['24 cm', false],
                ],
                'solution' => "Step 1: Sides are 6 cm, 6 cm, 9 cm, 9 cm.\nStep 2: Perimeter = 6 + 6 + 9 + 9 = 30 cm.\nAnswer: 30 cm",
            ],
            [
                'name' => '[Board S4] Q11. In trapezium PQRS with PQ || SR, if ∠P = 120° and ∠Q = 130°, find ∠S + ∠R.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['110°', true],
                    ['250°', false],
                    ['180°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: ∠S = 180° − 120° = 60° and ∠R = 180° − 130° = 50°.\nStep 2: ∠S + ∠R = 60° + 50° = 110°.\nAnswer: 110°",
            ],
            [
                'name' => '[Board S4] Q12. Which of the following is NOT necessarily a parallelogram?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Isosceles trapezium', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Rhombus', false],
                ],
                'solution' => "Step 1: Squares, rectangles, and rhombuses all have two pairs of parallel opposite sides, so they are parallelograms.\nStep 2: An isosceles trapezium has only one pair of parallel sides.\nAnswer: Isosceles trapezium",
            ],
            [
                'name' => '[Board S4] Q13. In an isosceles trapezium UVWX (UV || XW, UX = VW), perpendiculars XY and WZ are dropped to UV. What type of quadrilateral is XWZY?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rectangle', true],
                    ['Rhombus (non-square)', false],
                    ['Kite', false],
                    ['Trapezium (non-parallelogram)', false],
                ],
                'solution' => "Step 1: Since XW || UV and XY, WZ are perpendicular to UV, all four angles of XWZY are 90°, so XWZY is a rectangle.\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S4] Q14. What is the perimeter of a rhombus whose diagonals are 6 cm and 8 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 cm', true],
                    ['28 cm', false],
                    ['14 cm', false],
                    ['40 cm', false],
                ],
                'solution' => "Step 1: Half-diagonals are 3 cm and 4 cm meeting at 90°.\nStep 2: Side = √(3^2 + 4^2) = 5 cm.\nStep 3: Perimeter = 4 × 5 = 20 cm.\nAnswer: 20 cm",
            ],
            [
                'name' => '[Board S4] Q15. Which congruence condition proves ΔUXY ≅ ΔVWZ in an isosceles trapezium?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['RHS', true],
                    ['AAA', false],
                    ['SAS', false],
                    ['ASA', false],
                ],
                'solution' => "Step 1: Both are right triangles (∠XYU = ∠WZV = 90°), hypotenuses UX = VW, and legs XY = WZ.\nStep 2: Thus ΔUXY ≅ ΔVWZ by RHS congruence.\nAnswer: RHS",
            ],
            [
                'name' => '[Board S4] Q16. If a quadrilateral has diagonals that bisect each other, it MUST be a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallelogram', true],
                    ['Rectangle', false],
                    ['Rhombus', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: Bisecting diagonals guarantee opposite triangles are congruent by SAS, making opposite sides parallel (a parallelogram).\nAnswer: Parallelogram",
            ],
            [
                'name' => '[Board S4] Q17. In Figure it Out (p. 108, Q7), if outer square CASE has side 10 cm, what is the area of the inner square UVWX formed by joining its midpoints?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 cm^2', true],
                    ['100 cm^2', false],
                    ['25 cm^2', false],
                    ['200 cm^2', false],
                ],
                'solution' => "Step 1: Side of UVWX = 10/√2 cm.\nStep 2: Area = (10/√2)^2 = 100/2 = 50 cm^2 (half of the outer square).\nAnswer: 50 cm^2",
            ],
            [
                'name' => '[Board S4] Q18. What is the value of ∠OQR in rectangle PQRS when the diagonals meet at ∠QOR = 110°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35°', true],
                    ['55°', false],
                    ['70°', false],
                    ['20°', false],
                ],
                'solution' => "Step 1: In isosceles ΔOQR (OQ = OR), ∠OQR = (180° − 110°)/2 = 35°.\nAnswer: 35°",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): Every square is a kite. Reason (R): A kite has two non-overlapping adjacent pairs of equal sides, and a square has all four sides equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: In a square ABCD, AB = BC and CD = DA because all four sides are equal.\nStep 2: Thus every square satisfies the definition of a kite, and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): The diagonals of a rhombus are always equal in length. Reason (R): The diagonals of a rhombus bisect each other at 90°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: A rhombus can have unequal diagonals (e.g., 4 cm and 5 cm), so Assertion (A) is false.\nStep 2: Its diagonals always bisect each other at 90°, so Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. In a quadrilateral, the four angles are in the ratio 1 : 2 : 3 : 4. Find all four angles.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36°, 72°, 108°, 144°', true],
                    ['18°, 36°, 54°, 72°', false],
                    ['40°, 80°, 120°, 120°', false],
                    ['30°, 60°, 90°, 180°', false],
                ],
                'solution' => "Step 1: x + 2x + 3x + 4x = 360° -> 10x = 360° -> x = 36°.\nStep 2: Angles are 36°, 72°, 108°, 144°.\nAnswer: 36°, 72°, 108°, 144°",
            ],
            [
                'name' => '[Board S4] Q22. In rectangle ABCD, diagonals AC and BD intersect at O. If OA = 3x + 2 and OB = 2x + 7, find x and the length of AC.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 5, AC = 34', true],
                    ['x = 5, AC = 17', false],
                    ['x = 3, AC = 22', false],
                    ['x = 9, AC = 58', false],
                ],
                'solution' => "Step 1: Diagonals of a rectangle are equal and bisect each other, so OA = OB.\nStep 2: 3x + 2 = 2x + 7 -> x = 5.\nStep 3: OA = 3(5) + 2 = 17, so AC = 2 × 17 = 34.\nAnswer: x = 5, AC = 34",
            ],
            [
                'name' => '[Board S4] Q23. In rhombus UVWX, ∠XVU = 30°. Find ∠UVX? Wait: find ∠WXU and ∠W.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠WXU = 60° and ∠W = 120°', true],
                    ['∠WXU = 120° and ∠W = 60°', false],
                    ['∠WXU = 30° and ∠W = 150°', false],
                    ['∠WXU = 60° and ∠W = 60°', false],
                ],
                'solution' => "Step 1: ∠UVW = 2 × 30° = 60°.\nStep 2: Opposite angle ∠WXU = ∠UVW = 60°.\nStep 3: Adjacent angle ∠W = 180° − 60° = 120°.\nAnswer: ∠WXU = 60° and ∠W = 120°",
            ],
            [
                'name' => '[Board S4] Q24. Why is it wrong to write ΔBAD ≅ ΔCDB in Deduction 4 for rectangle ABCD?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because ∠A = ∠C (both 90°), so vertex A corresponds to C, B to D, and D to B — hence ΔBAD ≅ ΔDCB.', true],
                    ['Because ΔBAD and ΔDCB are not congruent.', false],
                    ['Because BD is not common.', false],
                    ['Because ∠B = 90° implies B corresponds to B.', false],
                ],
                'solution' => "Step 1: In ΔBAD and ΔDCB, ∠A = ∠C = 90°, ∠ABD = ∠CDB (∠1 = ∠2), and BD = DB.\nStep 2: Matching vertices in order gives ΔBAD ≅ ΔDCB (not ΔCDB).\nAnswer: Because ∠A = ∠C (both 90°), so vertex A corresponds to C, B to D, and D to B — hence ΔBAD ≅ ΔDCB.",
            ],
            [
                'name' => '[Board S4] Q25. In trapezium PQRS (PQ || SR), ∠P = 135° and ∠Q = 105°. Verify that the sum of all four angles is 360°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠S = 45°, ∠R = 75°; 135° + 105° + 75° + 45° = 360°', true],
                    ['∠S = 75°, ∠R = 45°; 135° + 105° + 45° + 75° = 360°', false],
                    ['∠S = 55°, ∠R = 65°; sum = 360°', false],
                    ['∠S = 45°, ∠R = 65°; sum = 350°', false],
                ],
                'solution' => "Step 1: ∠S = 180° − 135° = 45° and ∠R = 180° − 105° = 75°.\nStep 2: Sum = 135° + 105° + 75° + 45° = 360°.\nAnswer: ∠S = 45°, ∠R = 75°; 135° + 105° + 75° + 45° = 360°",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. Prove that the sum of all angles in any quadrilateral SOME is 360°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw diagonal SM to form ΔSEM and ΔSOM; sum of angles = (∠1+∠2+∠3) + (∠4+∠5+∠6) = 180° + 180° = 360°.', true],
                    ['Measure with a protractor on one square (4×90° = 360°).', false],
                    ['Draw two diagonals to form 4 triangles: 4×180° = 720°.', false],
                    ['Opposite angles always sum to 180° in every quadrilateral.', false],
                ],
                'solution' => "Step 1: Draw diagonal SM in quadrilateral SOME to form ΔSEM and ΔSOM.\nStep 2: In ΔSEM, ∠1 + ∠2 + ∠3 = 180°; in ΔSOM, ∠4 + ∠5 + ∠6 = 180°.\nStep 3: Adding gives (∠1+∠4) + ∠2 + (∠3+∠6) + ∠5 = 180° + 180° = 360°.\nAnswer: Draw diagonal SM to form ΔSEM and ΔSOM; sum of angles = (∠1+∠2+∠3) + (∠4+∠5+∠6) = 180° + 180° = 360°.",
            ],
            [
                'name' => '[Board S4] Q27. In a square ABCD, prove Property 4 (diagonals bisect at 90°) and Property 5 (diagonals bisect vertex angles into 45°).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔBOA ≅ ΔBOC (SSS) -> ∠BOA = ∠BOC = 90°; in isosceles right ΔADC, ∠DAC = ∠DCA = (180°−90°)/2 = 45°.', true],
                    ['ΔBOA ≅ ΔBOC (AAA) -> 90°; vertex angles are 30° and 60°.', false],
                    ['Diagonals of a square are unequal, so angles are 45°.', false],
                    ['ΔADC is equilateral, so angles are 60°.', false],
                ],
                'solution' => "Step 1: In ΔBOA and ΔBOC, BA = BC, OA = OC, OB = OB -> ΔBOA ≅ ΔBOC (SSS), so ∠BOA = ∠BOC = 180°/2 = 90°.\nStep 2: In right ΔADC, AD = DC, so ∠DAC = ∠DCA = (180° − 90°)/2 = 45°.\nAnswer: ΔBOA ≅ ΔBOC (SSS) -> ∠BOA = ∠BOC = 90°; in isosceles right ΔADC, ∠DAC = ∠DCA = (180°−90°)/2 = 45°.",
            ],
            [
                'name' => '[Board S4] Q28. In parallelogram ABCD, if ∠A = (2x + 15)° and ∠B = (3x − 25)°, find x and all four angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['x = 38; angles are 91°, 89°, 91°, 89°', true],
                    ['x = 40; angles are 95°, 85°, 95°, 85°', false],
                    ['x = 38; angles are 89°, 89°, 91°, 91°', false],
                    ['x = 18; angles are 51°, 129°, 51°, 129°', false],
                ],
                'solution' => "Step 1: Adjacent angles sum to 180°: (2x + 15) + (3x − 25) = 180.\nStep 2: 5x − 10 = 180 -> 5x = 190 -> x = 38.\nStep 3: ∠A = 2(38) + 15 = 91°, ∠B = 3(38) − 25 = 89°, ∠C = 91°, ∠D = 89°.\nAnswer: x = 38; angles are 91°, 89°, 91°, 89°",
            ],
            [
                'name' => '[Board S4] Q29. Prove that in rectangle ABCD, opposite sides AB || DC and AD || BC using transversal properties.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['AB acts as a transversal to AD and BC with ∠A + ∠B = 90° + 90° = 180°, so AD || BC; similarly AD as transversal gives ∠A + ∠D = 180°, so AB || DC.', true],
                    ['Because diagonals are equal, opposite sides are parallel.', false],
                    ['∠A + ∠C = 180° proves AD || BC.', false],
                    ['Alternate angles at A and C are 45°.', false],
                ],
                'solution' => "Step 1: Taking AB as a transversal to AD and BC, same-side interior angles ∠A + ∠B = 90° + 90° = 180°, hence AD || BC.\nStep 2: Taking AD as a transversal to AB and DC, ∠A + ∠D = 90° + 90° = 180°, hence AB || DC.\nAnswer: AB acts as a transversal to AD and BC with ∠A + ∠B = 90° + 90° = 180°, so AD || BC; similarly AD as transversal gives ∠A + ∠D = 180°, so AB || DC.",
            ],
            [
                'name' => '[Board S4] Q30. Construct a parallelogram with adjacent sides 4 cm and 5 cm and included angle 30°, and state the lengths of all four sides and all four angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sides: 4 cm, 5 cm, 4 cm, 5 cm; Angles: 30°, 150°, 30°, 150°', true],
                    ['Sides: 4 cm, 4 cm, 5 cm, 5 cm; Angles: 30°, 60°, 120°, 150°', false],
                    ['Sides: 4 cm, 5 cm, 4 cm, 5 cm; Angles: 30°, 90°, 30°, 90°', false],
                    ['Sides: 5 cm, 5 cm, 5 cm, 5 cm; Angles: 30°, 150°, 30°, 150°', false],
                ],
                'solution' => "Step 1: Draw AB = 4 cm and AD = 5 cm with ∠A = 30°; draw lines parallel to AB through D and to AD through B meeting at C.\nStep 2: Opposite sides are equal (4 cm, 5 cm) and angles are 30°, 150°, 30°, 150°.\nAnswer: Sides: 4 cm, 5 cm, 4 cm, 5 cm; Angles: 30°, 150°, 30°, 150°",
            ],
            [
                'name' => '[Board S4] Q31. Answer Q11 (i), (iv), and (vii) from p. 108–109 (True/False with justification): (i) equal bisecting diagonals -> square; (iv) perpendicular diagonals -> rhombus; (vii) isosceles trapeziums are parallelograms.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['All three are False: (i) could be a rectangle; (iv) could be a kite; (vii) non-parallel sides are not parallel.', true],
                    ['(i) True, (iv) False, (vii) False', false],
                    ['(i) False, (iv) True, (vii) False', false],
                    ['All three are True.', false],
                ],
                'solution' => "Step 1: (i) False — equal bisecting diagonals only guarantee a rectangle (square also needs 90° between diagonals).\nStep 2: (iv) False — a kite also has perpendicular diagonals.\nStep 3: (vii) False — an isosceles trapezium has only one pair of parallel opposite sides.\nAnswer: All three are False: (i) could be a rectangle; (iv) could be a kite; (vii) non-parallel sides are not parallel.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Using Deduction 9 and Deduction 10 on rhombus GAME, prove: (a) all four angles formed by diagonal AE with the sides are equal (a = b = c = d), (b) opposite angles are equal, (c) opposite sides are parallel, and (d) diagonals meet at 90°.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['ΔGAE ≅ ΔMAE (SSS) -> a=b=c=d & ∠G=∠M; equal alternate angles -> EM||GA & GE||AM; ΔGEO ≅ ΔMEO (SSS) -> ∠GOE=∠MOE=90°.', true],
                    ['ΔGAE ≅ ΔMAE (SAS) because ∠G = 90°.', false],
                    ['Diagonals of GAME are equal, so it is a square.', false],
                    ['Opposite sides are parallel only if ∠G = 60°.', false],
                ],
                'solution' => "Step 1: In isosceles ΔGAE (GE=GA) and ΔMAE (ME=MA), a=d and b=c; ΔGAE ≅ ΔMAE (SSS) gives a=b=c=d and ∠G = ∠M.\nStep 2: Equal alternate angles for transversal AE prove EM || GA and GE || AM (opposite sides parallel).\nStep 3: Since diagonals bisect at O, GO = MO; in ΔGEO and ΔMEO, GE = ME, GO = MO, EO = EO -> ΔGEO ≅ ΔMEO (SSS) -> ∠GOE = ∠MOE = 90°.\nAnswer: ΔGAE ≅ ΔMAE (SSS) -> a=b=c=d & ∠G=∠M; equal alternate angles -> EM||GA & GE||AM; ΔGEO ≅ ΔMEO (SSS) -> ∠GOE=∠MOE=90°.",
            ],
            [
                'name' => '[Board S4] Q33. In kite ABCD (AB = BC = 6 cm, CD = DA = 9 cm) with diagonals intersecting at O, if AC = 8 cm and ∠ABO = 35°, find AO, OC, ∠AOB, and ∠OBC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['AO = 4 cm, OC = 4 cm, ∠AOB = 90°, ∠OBC = 35°', true],
                    ['AO = 8 cm, OC = 8 cm, ∠AOB = 90°, ∠OBC = 55°', false],
                    ['AO = 4 cm, OC = 4 cm, ∠AOB = 60°, ∠OBC = 35°', false],
                    ['AO = 3 cm, OC = 5 cm, ∠AOB = 90°, ∠OBC = 35°', false],
                ],
                'solution' => "Step 1: In a kite, diagonal BD bisects AC at 90°, so AO = OC = 8/2 = 4 cm and ∠AOB = 90°.\nStep 2: Diagonal BD also bisects ∠ABC, so ∠OBC = ∠ABO = 35°.\nAnswer: AO = 4 cm, OC = 4 cm, ∠AOB = 90°, ∠OBC = 35°",
            ],
            [
                'name' => '[Board S4] Q34. Explain why a rectangle can be defined in three equivalent ways: (1) all angles 90° and opposite sides equal, (2) all angles 90°, and (3) diagonals equal and bisecting each other.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Deduction 4 proves (2) implies opposite sides are equal (giving 1); Deductions 1–3 prove (1) implies equal bisecting diagonals (3), and equal bisecting diagonals force corner angles a+b = (90°−x/2) + x/2 = 90° (giving 2).', true],
                    ['All three definitions describe different shapes.', false],
                    ['Definition (3) actually defines a rhombus, not a rectangle.', false],
                    ['Definition (2) does not imply opposite sides are equal.', false],
                ],
                'solution' => "Step 1: From (2) all angles 90°, Deduction 4 (ΔBAD ≅ ΔDCB by AAS) proves opposite sides are equal, yielding (1).\nStep 2: From (1), Deductions 1 and 2 prove AC = BD and OA = OC, OB = OD, yielding (3).\nStep 3: From (3), Deduction 3 shows base angles a = 90° − x/2 and b = x/2, so every corner angle is a + b = 90°, yielding (2).\nAnswer: Deduction 4 proves (2) implies opposite sides are equal (giving 1); Deductions 1–3 prove (1) implies equal bisecting diagonals (3), and equal bisecting diagonals force corner angles a+b = (90°−x/2) + x/2 = 90° (giving 2).",
            ],
            [
                'name' => '[Board S4] Q35. Prove that a quadrilateral ABCD with opposite sides equal (AB = CD and BC = AD) is a parallelogram, and state what extra condition makes it a rectangle vs a rhombus.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['ΔABC ≅ ΔCDA (SSS) gives equal alternate angles -> AB||CD & BC||AD (parallelogram); extra condition: one 90° angle -> rectangle; all 4 sides equal -> rhombus.', true],
                    ['ΔABC ≅ ΔCDA (AAS); extra condition: diagonals unequal -> rectangle.', false],
                    ['Opposite sides equal already makes it a square.', false],
                    ['Extra condition: one 90° angle -> rhombus; all 4 sides equal -> rectangle.', false],
                ],
                'solution' => "Step 1: Join AC. By SSS, ΔABC ≅ ΔCDA, so alternate interior angles are equal -> AB || CD and BC || AD (parallelogram).\nStep 2: If one angle is 90°, all four become 90° -> rectangle.\nStep 3: If adjacent sides are also equal (all 4 sides equal), it becomes a rhombus.\nAnswer: ΔABC ≅ ΔCDA (SSS) gives equal alternate angles -> AB||CD & BC||AD (parallelogram); extra condition: one 90° angle -> rectangle; all 4 sides equal -> rhombus.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study — Square Inside a Square: In Figure (a) on p. 108, CASE is a square of side 8 cm and U, V, W, X are midpoints of its sides. Find the side length of inner square UVWX and verify that ∠UVX = 90°.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Side = 4√2 cm (√32 cm); ∠UVX = 180° − 45° − 45° = 90°', true],
                    ['Side = 4 cm; ∠UVX = 90°', false],
                    ['Side = 8√2 cm; ∠UVX = 90°', false],
                    ['Side = 4√2 cm; ∠UVX = 60°', false],
                ],
                'solution' => "Step 1: Half-side = 8/2 = 4 cm. In right ΔCUV, UV = √(4^2 + 4^2) = √32 = 4√2 cm.\nStep 2: Since CU = CV = 4 cm and ∠C = 90°, ∠CVU = 45° and ∠EVW = 45°, leaving ∠UVX = 180° − 45° − 45° = 90°.\nAnswer: Side = 4√2 cm (√32 cm); ∠UVX = 180° − 45° − 45° = 90°",
            ],
            [
                'name' => '[Board S4] Q37. Case Study — Overlapping Rectangles PAIR and RODS: Two rectangles PAIR and RODS overlap such that ∠IRO = 30° (p. 107, Q5). Find ∠ROI and ∠IOD step-by-step.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['∠ROI = 60° and ∠IOD = 30°', true],
                    ['∠ROI = 30° and ∠IOD = 60°', false],
                    ['∠ROI = 45° and ∠IOD = 45°', false],
                    ['∠ROI = 70° and ∠IOD = 20°', false],
                ],
                'solution' => "Step 1: In right ΔROI (∠RIO = 90° since PAIR is a rectangle), ∠ROI = 180° − 90° − 30° = 60°.\nStep 2: In rectangle RODS, ∠ROD = 90°, so ∠IOD = 90° − ∠ROI = 90° − 60° = 30°.\nAnswer: ∠ROI = 60° and ∠IOD = 30°",
            ],
            [
                'name' => '[Board S4] Q38. Case Study — Concave Dart Quadrilateral: A student draws a concave kite/dart ADCB where the reflex interior angle at D is 240°, ∠A = 35°, and ∠C = 35°. Find ∠B and verify the angle sum.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['∠B = 50°; 35° + 50° + 35° + 240° = 360°', true],
                    ['∠B = 110°; sum = 180°', false],
                    ['∠B = 70°; sum = 380°', false],
                    ['∠B = 40°; sum = 350°', false],
                ],
                'solution' => "Step 1: Even for a concave quadrilateral, the interior angle sum is 360°.\nStep 2: ∠B = 360° − (240° + 35° + 35°) = 360° − 310° = 50°.\nAnswer: ∠B = 50°; 35° + 50° + 35° + 240° = 360°",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Quadrilaterals, Board Set-4',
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
