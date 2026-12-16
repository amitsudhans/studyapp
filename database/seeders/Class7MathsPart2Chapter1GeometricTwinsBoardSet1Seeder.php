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

class Class7MathsPart2Chapter1GeometricTwinsBoardSet1Seeder extends Seeder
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
            ['name' => 'Part II - Chapter 1: Geometric Twins', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. Two figures are said to be congruent if they have:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The same shape and the same size', true],
                    ['The same shape only', false],
                    ['The same area only', false],
                    ['The same perimeter only', false],
                ],
                'solution' => "Step 1: Recall the definition of congruence.\nStep 2: Congruent figures are exact copies of each other that can be superimposed so one fits exactly over the other.\nStep 3: Therefore, they must have both the same shape and the same size.\nAnswer: The same shape and the same size",
            ],
            [
                'name' => '[Board S1] Q2. To recreate a V-shaped signboard symbol ABC with AB = 4 cm and BC = 8 cm, which additional measurement is required to make an exact congruent copy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The measure of ∠ABC', true],
                    ['Only the thickness of the board', false],
                    ['The colour of the symbol', false],
                    ['No other measurement is needed', false],
                ],
                'solution' => "Step 1: With only two arm lengths AB = 4 cm and BC = 8 cm, different angles at B produce different shapes.\nStep 2: Fixing the included angle ∠ABC locks both the shape and size of the figure.\nAnswer: The measure of ∠ABC",
            ],
            [
                'name' => '[Board S1] Q3. Two circles are congruent if and only if they have the same:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Radius', true],
                    ['Centre', false],
                    ['Position on paper', false],
                    ['Chord', false],
                ],
                'solution' => "Step 1: Every circle has the same shape.\nStep 2: Its size is completely determined by its radius (or diameter).\nStep 3: Thus, two circles with equal radii can be superimposed exactly and are congruent.\nAnswer: Radius",
            ],
            [
                'name' => '[Board S1] Q4. If ΔABC ≅ ΔXYZ, then which side of ΔXYZ corresponds to side BC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['YZ', true],
                    ['XY', false],
                    ['XZ', false],
                    ['YX', false],
                ],
                'solution' => "Step 1: In the congruence statement ΔABC ≅ ΔXYZ, vertices correspond in order: A ↔ X, B ↔ Y, and C ↔ Z.\nStep 2: Therefore, the side joining the 2nd and 3rd vertices of ΔABC (BC) corresponds to the side joining the 2nd and 3rd vertices of ΔXYZ (YZ).\nAnswer: YZ",
            ],
            [
                'name' => '[Board S1] Q5. Which of the following is NOT a valid condition to guarantee congruence of two triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AAA (Angle–Angle–Angle)', true],
                    ['SSS (Side–Side–Side)', false],
                    ['SAS (Side–Angle–Side)', false],
                    ['RHS (Right–Hypotenuse–Side)', false],
                ],
                'solution' => "Step 1: The five sufficient conditions for triangle congruence are SSS, SAS, ASA, AAS, and RHS.\nStep 2: Having three equal angles (AAA) gives triangles of the same shape, but they can have different sizes.\nAnswer: AAA (Angle–Angle–Angle)",
            ],
            [
                'name' => '[Board S1] Q6. In ΔABC and ΔXYZ, AB = XY = 6 cm, AC = XZ = 5 cm, and ∠A = ∠X = 30°. By which criterion are the triangles congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS', true],
                    ['SSS', false],
                    ['ASA', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: Identify the given equal parts: side AB = XY, side AC = XZ, and angle ∠A = ∠X.\nStep 2: Notice that ∠A is the angle included between sides AB and AC, and ∠X is included between XY and XZ.\nStep 3: Two sides and the included angle satisfy the SAS (Side–Angle–Side) condition.\nAnswer: SAS",
            ],
            [
                'name' => '[Board S1] Q7. In ΔAIR ≅ ΔFLY, which angle is equal to ∠R?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠Y', true],
                    ['∠F', false],
                    ['∠L', false],
                    ['∠I', false],
                ],
                'solution' => "Step 1: Match the vertices in order: A ↔ F, I ↔ L, R ↔ Y.\nStep 2: Since R corresponds to Y, ∠R = ∠Y.\nAnswer: ∠Y",
            ],
            [
                'name' => '[Board S1] Q8. In an equilateral triangle, each interior angle measures:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['45°', false],
                    ['90°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: All three sides of an equilateral triangle are equal, so all three angles opposite to them are equal.\nStep 2: Let each angle be x. By the angle sum property, 3x = 180°.\nStep 3: x = 180° ÷ 3 = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S1] Q9. If ΔABC is isosceles with AB = AC and ∠A = 80°, find ∠B.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50°', true],
                    ['80°', false],
                    ['40°', false],
                    ['100°', false],
                ],
                'solution' => "Step 1: Since AB = AC, the angles opposite to equal sides are equal: ∠B = ∠C.\nStep 2: By the angle sum property of a triangle, ∠A + ∠B + ∠C = 180°.\nStep 3: 80° + 2∠B = 180°, so 2∠B = 100°.\nStep 4: Dividing by 2 gives ∠B = 50°.\nAnswer: 50°",
            ],
            [
                'name' => '[Board S1] Q10. In a right-angled triangle, the side opposite to the right angle is called the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Hypotenuse', true],
                    ['Altitude', false],
                    ['Median', false],
                    ['Base', false],
                ],
                'solution' => "Step 1: In a right-angled triangle, the longest side lies opposite the 90° angle.\nStep 2: This side is called the hypotenuse.\nAnswer: Hypotenuse",
            ],
            [
                'name' => '[Board S1] Q11. Which of the following congruence statements is another correct way of writing ΔABC ≅ ΔXYZ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ΔACB ≅ ΔXZY', true],
                    ['ΔACB ≅ ΔXYZ', false],
                    ['ΔBAC ≅ ΔXZY', false],
                    ['ΔCAB ≅ ΔXYZ', false],
                ],
                'solution' => "Step 1: From ΔABC ≅ ΔXYZ, the vertex correspondence is A ↔ X, B ↔ Y, C ↔ Z.\nStep 2: Reordering the first triangle to ΔACB places vertices in the order A, C, B.\nStep 3: The matching order in the second triangle is X, Z, Y, giving ΔACB ≅ ΔXZY.\nAnswer: ΔACB ≅ ΔXZY",
            ],
            [
                'name' => '[Board S1] Q12. While checking congruence by superimposition, a figure may be:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rotated or flipped without changing its size', true],
                    ['Stretched along one side', false],
                    ['Enlarged uniformly', false],
                    ['Cut and reshaped', false],
                ],
                'solution' => "Step 1: Rotation and reflection (flipping) are rigid motions that preserve lengths and angles.\nStep 2: Stretching or enlarging changes size or shape, which breaks congruence.\nAnswer: Rotated or flipped without changing its size",
            ],
            [
                'name' => '[Board S1] Q13. Two triangles have angles 30°, 70°, and 80°. Can we conclude that they are congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, they have the same shape but may have different sizes', true],
                    ['Yes, by AAA congruence', false],
                    ['Yes, if their perimeters are different', false],
                    ['Only if one is rotated', false],
                ],
                'solution' => "Step 1: Equal angles fix only the shape of a triangle, not its side lengths.\nStep 2: We can draw scaled-up or scaled-down triangles with angles 30°, 70°, and 80° that are not congruent.\nAnswer: No, they have the same shape but may have different sizes",
            ],
            [
                'name' => '[Board S1] Q14. In right triangles ΔABC and ΔXYZ, ∠B = ∠Y = 90°, BC = YZ = 4 cm, and hypotenuse AC = XZ = 5 cm. Which condition proves ΔABC ≅ ΔXYZ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['RHS', true],
                    ['SAS', false],
                    ['ASA', false],
                    ['AAA', false],
                ],
                'solution' => "Step 1: Both triangles have a right angle (∠B = ∠Y = 90°).\nStep 2: Their hypotenuses are equal (AC = XZ = 5 cm) and one pair of legs is equal (BC = YZ = 4 cm).\nStep 3: This satisfies the RHS (Right–Hypotenuse–Side) congruence condition.\nAnswer: RHS",
            ],
            [
                'name' => '[Board S1] Q15. In ΔPQR and ΔPQS, PQ = 6 cm, ∠P = 30°, and QR = QS = 4 cm, where R and S are two distinct points on the ray making 30° with PQ. This shows that:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSA does not guarantee congruence', true],
                    ['SAS does not guarantee congruence', false],
                    ['ΔPQR ≅ ΔPQS always', false],
                    ['ASA fails for acute angles', false],
                ],
                'solution' => "Step 1: Here two sides (6 cm and 4 cm) and a non-included angle (30°) are equal in ΔPQR and ΔPQS.\nStep 2: Because R and S are distinct points on the ray, ΔPQR and ΔPQS have different shapes and sizes.\nStep 3: Hence, the SSA (Side–Side–Angle) condition does not guarantee congruence.\nAnswer: SSA does not guarantee congruence",
            ],
            [
                'name' => '[Board S1] Q16. A 5 × 5 grid has its central 1 × 1 square removed, leaving 24 white unit squares. If the white region is split into 6 congruent parts, how many unit squares are in each part?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['6', false],
                    ['3', false],
                ],
                'solution' => "Step 1: Total squares in a 5 × 5 grid = 25.\nStep 2: Removing 1 central square leaves 25 − 1 = 24 white unit squares.\nStep 3: Splitting 24 squares into 6 congruent regions gives 24 ÷ 6 = 4 unit squares per region.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q17. In ΔABC and ΔXYZ, ∠A = ∠X = 35°, ∠C = ∠Z = 75°, and BC = YZ = 4 cm. What is the measure of ∠B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70°', true],
                    ['60°', false],
                    ['80°', false],
                    ['75°', false],
                ],
                'solution' => "Step 1: By the angle sum property of ΔABC, ∠A + ∠B + ∠C = 180°.\nStep 2: Substitute ∠A = 35° and ∠C = 75°: 35° + ∠B + 75° = 180°.\nStep 3: ∠B + 110° = 180°, so ∠B = 70°.\nAnswer: 70°",
            ],
            [
                'name' => '[Board S1] Q18. Two rectangles are congruent if they have equal:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Length and breadth', true],
                    ['Area only', false],
                    ['Perimeter only', false],
                    ['Diagonal only', false],
                ],
                'solution' => "Step 1: All angles of any rectangle are 90°.\nStep 2: Therefore, a rectangle's size and shape are completely determined by its length and breadth.\nStep 3: Two rectangles with the same length and breadth are congruent.\nAnswer: Length and breadth",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): If two triangles have the same three side lengths, they are congruent. Reason (R): The SSS condition guarantees congruence of triangles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Assertion (A): Two triangles with equal corresponding sides are exact copies of one another, so A is true.\nStep 2: Check Reason (R): This is the SSS (Side–Side–Side) congruence condition, so R is true.\nStep 3: R directly states the rule behind A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): In rectangle ABCD with diagonal BD, ΔABD ≅ ΔCBD. Reason (R): Opposite sides of a rectangle are equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): Opposite sides of a rectangle are equal (AB = CD and AD = CB), so R is true.\nStep 2: Check Assertion (A): ΔABD ≅ ΔCBD matches AB with CB, which need not be equal in a rectangle! The correct congruence is ΔABD ≅ ΔCDB. Thus A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S1] Q21. Suppose ΔHEN ≅ ΔBIG. List all the corresponding vertices, sides, and angles.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Vertices: H↔B, E↔I, N↔G; Sides: HE=BI, EN=IG, HN=BG; Angles: ∠H=∠B, ∠E=∠I, ∠N=∠G', true],
                    ['Vertices: H↔G, E↔I, N↔B; Sides: HE=GI, EN=IB, HN=BG; Angles: ∠H=∠G, ∠E=∠I, ∠N=∠B', false],
                    ['Vertices: H↔I, E↔B, N↔G; Sides: HE=IB, EN=BG, HN=IG; Angles: ∠H=∠I, ∠E=∠B, ∠N=∠G', false],
                    ['Vertices: H↔B, E↔G, N↔I; Sides: HE=BG, EN=GI, HN=BI; Angles: ∠H=∠B, ∠E=∠G, ∠N=∠I', false],
                ],
                'solution' => "Step 1: From ΔHEN ≅ ΔBIG, match vertices by position: H ↔ B, E ↔ I, N ↔ G.\nStep 2: Corresponding sides: HE = BI, EN = IG, HN = BG.\nStep 3: Corresponding angles: ∠H = ∠B, ∠E = ∠I, ∠N = ∠G.\nAnswer: Vertices: H↔B, E↔I, N↔G; Sides: HE=BI, EN=IG, HN=BG; Angles: ∠H=∠B, ∠E=∠I, ∠N=∠G",
            ],
            [
                'name' => '[Board S1] Q22. In ΔRED, RE = 3.5 cm, ED = 5 cm, RD = 6 cm. In ΔJAM, JA = 3.5 cm, AM = 5 cm, JM = 6 cm. Are the triangles congruent? Express the congruence.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔRED ≅ ΔJAM by SSS', true],
                    ['Yes, ΔRED ≅ ΔMAJ by SSS', false],
                    ['Yes, ΔRED ≅ ΔAJM by SAS', false],
                    ['No, they are not congruent', false],
                ],
                'solution' => "Step 1: Compare the three side lengths: RE = JA = 3.5 cm, ED = AM = 5 cm, and RD = JM = 6 cm.\nStep 2: By the SSS condition, the two triangles are congruent.\nStep 3: Match vertices opposite equal sides: R ↔ J, E ↔ A, D ↔ M.\nStep 4: Express congruence as ΔRED ≅ ΔJAM.\nAnswer: Yes, ΔRED ≅ ΔJAM by SSS",
            ],
            [
                'name' => '[Board S1] Q23. In a circle with centre A, B and C are two points on the circle such that ∠BAC = 120°. Find ∠B and ∠C.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠B = 30° and ∠C = 30°', true],
                    ['∠B = 60° and ∠C = 60°', false],
                    ['∠B = 40° and ∠C = 20°', false],
                    ['∠B = 45° and ∠C = 45°', false],
                ],
                'solution' => "Step 1: Since A is the centre of the circle, AB and AC are both radii, so AB = AC.\nStep 2: In ΔABC, angles opposite to equal sides are equal, so ∠B = ∠C.\nStep 3: By the angle sum property: 120° + ∠B + ∠C = 180°, so 2∠B = 60°.\nStep 4: Therefore, ∠B = 30° and ∠C = 30°.\nAnswer: ∠B = 30° and ∠C = 30°",
            ],
            [
                'name' => '[Board S1] Q24. Check whether triangles with measurements AB = DF, ∠B = ∠D = 90°, and AC = FE are congruent. If yes, state the congruence and condition.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔABC ≅ ΔFDE by RHS', true],
                    ['Yes, ΔABC ≅ ΔDEF by RHS', false],
                    ['Yes, ΔABC ≅ ΔFED by SAS', false],
                    ['No, they are not congruent', false],
                ],
                'solution' => "Step 1: Both triangles have a right angle: ∠B = ∠D = 90°.\nStep 2: The sides opposite to the right angles are the hypotenuses: AC and FE, and we are given AC = FE.\nStep 3: Also, one leg is equal: AB = DF (or FD).\nStep 4: Matching B ↔ D, A ↔ F, C ↔ E gives ΔABC ≅ ΔFDE by the RHS condition.\nAnswer: Yes, ΔABC ≅ ΔFDE by RHS",
            ],
            [
                'name' => '[Board S1] Q25. Give an example of two triangles where one triangle is congruent to the other in six different ways.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Two congruent equilateral triangles (e.g., ΔABC ≅ ΔPQR)', true],
                    ['Two congruent scalene triangles', false],
                    ['Two congruent right-angled scalene triangles', false],
                    ['Two congruent non-equilateral isosceles triangles', false],
                ],
                'solution' => "Step 1: For a triangle to map onto another in all 6 vertex permutations, all three sides must be equal.\nStep 2: In two congruent equilateral triangles ΔABC and ΔPQR, every side of ΔABC equals every side of ΔPQR.\nStep 3: Hence all 6 correspondences (ΔABC ≅ ΔPQR, ΔPRQ, ΔQPR, ΔQRP, ΔRPQ, ΔRQP) are valid.\nAnswer: Two congruent equilateral triangles (e.g., ΔABC ≅ ΔPQR)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S1] Q26. In a quadrilateral ABCD, AB = AD and CB = CD. Diagonal AC is drawn. Show that ΔABC ≅ ΔADC and that AC bisects ∠BAD and ∠BCD.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔADC by SSS; hence ∠BAC = ∠DAC and ∠BCA = ∠DCA', true],
                    ['ΔABC ≅ ΔCDA by SAS; hence ∠BAC = ∠DCA', false],
                    ['ΔABC ≅ ΔADC by RHS; hence ∠B = ∠D = 90°', false],
                    ['The triangles are not congruent without knowing ∠B', false],
                ],
                'solution' => "Step 1: Consider ΔABC and ΔADC.\nStep 2: We are given AB = AD and CB = CD.\nStep 3: Side AC is common to both triangles (AC = AC).\nStep 4: By the SSS congruence condition, ΔABC ≅ ΔADC.\nStep 5: By CPCT (corresponding parts of congruent triangles), ∠BAC = ∠DAC and ∠BCA = ∠DCA, so AC divides ∠BAD and ∠BCD into two equal parts.\nAnswer: ΔABC ≅ ΔADC by SSS; hence ∠BAC = ∠DAC and ∠BCA = ∠DCA",
            ],
            [
                'name' => '[Board S1] Q27. Point O is the midpoint of line segments AD and BC (where AD and BC intersect at O). Prove that ΔAOB ≅ ΔDOC and AB = CD.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔAOB ≅ ΔDOC by SAS (AO=OD, ∠AOB=∠DOC, BO=OC); hence AB = CD', true],
                    ['ΔAOB ≅ ΔCOD by SAS; hence AB = CD', false],
                    ['ΔAOB ≅ ΔDOC by SSS; hence AB = CD', false],
                    ['ΔAOB ≅ ΔDOC by RHS; hence AB = CD', false],
                ],
                'solution' => "Step 1: Since O is the midpoint of AD, AO = OD.\nStep 2: Since O is the midpoint of BC, BO = OC.\nStep 3: ∠AOB = ∠DOC because they are vertically opposite angles.\nStep 4: By the SAS condition, ΔAOB ≅ ΔDOC.\nStep 5: Therefore, corresponding sides AB and DC are equal (AB = CD).\nAnswer: ΔAOB ≅ ΔDOC by SAS (AO=OD, ∠AOB=∠DOC, BO=OC); hence AB = CD",
            ],
            [
                'name' => '[Board S1] Q28. Line segments AB and CD are parallel and AB = CD. Segments AD and BC intersect at O. Show that ΔAOB ≅ ΔDOC and identify the other equal parts.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔAOB ≅ ΔDOC by ASA; other equal parts are OA = OD, OB = OC, ∠AOB = ∠DOC', true],
                    ['ΔAOB ≅ ΔCOD by ASA; other equal parts are OA = OC, OB = OD', false],
                    ['ΔAOB ≅ ΔDOC by SSS; other equal parts are OA = OB, OC = OD', false],
                    ['The two triangles are not congruent', false],
                ],
                'solution' => "Step 1: Since AB ∥ CD, alternate interior angles are equal: ∠OAB = ∠ODC and ∠OBA = ∠OCD.\nStep 2: We are also given AB = DC (included side between these angles).\nStep 3: By the ASA condition, ΔAOB ≅ ΔDOC.\nStep 4: By corresponding parts, OA = OD, OB = OC, and ∠AOB = ∠DOC.\nAnswer: ΔAOB ≅ ΔDOC by ASA; other equal parts are OA = OD, OB = OC, ∠AOB = ∠DOC",
            ],
            [
                'name' => '[Board S1] Q29. In ΔABC and ΔDBC on the same base BC, ∠ABC = ∠DBC and ∠ACB = ∠DCB. Show that ΔABC ≅ ΔDBC and ∠BAC = ∠BDC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔDBC by ASA (∠ABC=∠DBC, BC=BC, ∠ACB=∠DCB); hence ∠BAC = ∠BDC', true],
                    ['ΔABC ≅ ΔDCB by SAS; hence ∠BAC = ∠BDC', false],
                    ['ΔABC ≅ ΔDBC by SSS; hence ∠BAC = ∠BDC', false],
                    ['ΔABC ≅ ΔDBC by RHS; hence ∠BAC = ∠BDC', false],
                ],
                'solution' => "Step 1: Consider ΔABC and ΔDBC.\nStep 2: Given ∠ABC = ∠DBC and ∠ACB = ∠DCB.\nStep 3: Side BC is common to both triangles (BC = BC) and lies between the two equal angles.\nStep 4: By the ASA congruence condition, ΔABC ≅ ΔDBC.\nStep 5: Consequently, the third corresponding angles are equal: ∠BAC = ∠BDC.\nAnswer: ΔABC ≅ ΔDBC by ASA (∠ABC=∠DBC, BC=BC, ∠ACB=∠DCB); hence ∠BAC = ∠BDC",
            ],
            [
                'name' => '[Board S1] Q30. Identify whether ΔABC (AB = 7 cm, BC = 5 cm, ∠B = 47°) and ΔXZY (XZ = 7 cm, ZY = 5 cm, ∠Z = 47°) are congruent. State the condition and express the congruence.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Congruent by SAS; ΔABC ≅ ΔXZY', true],
                    ['Congruent by SAS; ΔABC ≅ ΔXYZ', false],
                    ['Congruent by ASA; ΔABC ≅ ΔXZY', false],
                    ['Not congruent because vertices are in different positions', false],
                ],
                'solution' => "Step 1: In ΔABC, ∠B = 47° is included between AB = 7 cm and BC = 5 cm.\nStep 2: In ΔXZY, ∠Z = 47° is included between XZ = 7 cm and ZY = 5 cm.\nStep 3: Since AB = XZ = 7 cm, ∠B = ∠Z = 47°, and BC = ZY = 5 cm, the SAS condition is satisfied.\nStep 4: Matching A ↔ X, B ↔ Z, C ↔ Y gives ΔABC ≅ ΔXZY.\nAnswer: Congruent by SAS; ΔABC ≅ ΔXZY",
            ],
            [
                'name' => '[Board S1] Q31. In ΔABC and ΔXYZ, ∠A = ∠X = 35°, ∠C = ∠Z = 75°, and BC = YZ = 4 cm. Prove that ΔABC ≅ ΔXYZ using ASA.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Find ∠B = ∠Y = 70° using angle sum 180°, then ΔABC ≅ ΔXYZ by ASA (or AAS directly)', true],
                    ['Only AAS applies; ASA cannot be used even after finding ∠B', false],
                    ['Find ∠B = ∠Y = 80°, then ΔABC ≅ ΔXYZ by ASA', false],
                    ['They are not congruent because BC is not between ∠A and ∠C', false],
                ],
                'solution' => "Step 1: By the angle sum property of ΔABC, ∠B = 180° − (35° + 75°) = 70°.\nStep 2: Similarly, in ΔXYZ, ∠Y = 180° − (35° + 75°) = 70°.\nStep 3: Now ∠B = ∠Y = 70°, BC = YZ = 4 cm, and ∠C = ∠Z = 75°.\nStep 4: Since BC and YZ are included between the equal angles, ΔABC ≅ ΔXYZ by ASA (and directly by AAS).\nAnswer: Find ∠B = ∠Y = 70° using angle sum 180°, then ΔABC ≅ ΔXYZ by ASA (or AAS directly)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S1] Q32. Using congruence, prove that in an isosceles triangle ABC with AB = AC, the angles opposite to the equal sides are equal (∠B = ∠C).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Construct altitude AD ⊥ BC, prove ΔADB ≅ ΔADC by RHS, hence ∠B = ∠C', true],
                    ['Construct altitude AD ⊥ BC, prove ΔADB ≅ ΔADC by AAA, hence ∠B = ∠C', false],
                    ['Assume ∠B = ∠C first and prove AB = AC by SSA', false],
                    ['Draw any line from A to BC and use ASA without right angles', false],
                ],
                'solution' => "Step 1: Given ΔABC with AB = AC.\nStep 2: Construct the altitude AD from vertex A perpendicular to base BC, so ∠ADB = ∠ADC = 90°.\nStep 3: Compare right triangles ΔADB and ΔADC: Hypotenuse AB = Hypotenuse AC (given), ∠ADB = ∠ADC = 90°, and side AD = AD (common side).\nStep 4: By the RHS congruence condition, ΔADB ≅ ΔADC.\nStep 5: Therefore, their corresponding angles are equal: ∠B = ∠C.\nAnswer: Construct altitude AD ⊥ BC, prove ΔADB ≅ ΔADC by RHS, hence ∠B = ∠C",
            ],
            [
                'name' => '[Board S1] Q33. Given OB = OC and OA = OD where segments AD and BC intersect at O, prove that AB is parallel to CD.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Prove ΔAOB ≅ ΔDOC by SAS; then ∠OAB = ∠ODC (alternate interior angles), so AB ∥ CD', true],
                    ['Prove ΔAOB ≅ ΔCOD by SSS; then ∠OAB = ∠OCD, so AB ∥ CD', false],
                    ['Prove ΔAOB ≅ ΔDOC by ASA first, then deduce AB ∥ CD', false],
                    ['Prove ΔAOC ≅ ΔDOB by RHS, so AB ∥ CD', false],
                ],
                'solution' => "Step 1: Consider ΔAOB and ΔDOC.\nStep 2: We are given OA = OD and OB = OC.\nStep 3: ∠AOB = ∠DOC (vertically opposite angles).\nStep 4: By the SAS condition, ΔAOB ≅ ΔDOC.\nStep 5: By corresponding parts, ∠OAB = ∠ODC. Since AD acts as a transversal for AB and CD and these alternate interior angles are equal, AB ∥ CD.\nAnswer: Prove ΔAOB ≅ ΔDOC by SAS; then ∠OAB = ∠ODC (alternate interior angles), so AB ∥ CD",
            ],
            [
                'name' => '[Board S1] Q34. In square ABCD, diagonal AC is drawn. Show that ΔABC ≅ ΔADC and also ΔABC ≅ ΔCDA. Give an example of two triangles congruent in two ways, and in six ways.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both ΔABC ≅ ΔADC and ΔABC ≅ ΔCDA hold by SSS/SAS; isosceles triangles give 2 ways, equilateral triangles give 6 ways', true],
                    ['Only ΔABC ≅ ΔADC holds; ΔABC ≅ ΔCDA is false because A cannot map to C', false],
                    ['Scalene triangles give 2 ways, isosceles triangles give 6 ways', false],
                    ['Square diagonals give 6 ways of congruence', false],
                ],
                'solution' => "Step 1: In square ABCD, all sides are equal (AB = BC = CD = DA) and all angles are 90°.\nStep 2: Comparing ΔABC and ΔADC: AB = AD, BC = DC, AC = AC → ΔABC ≅ ΔADC (by SSS).\nStep 3: Comparing ΔABC and ΔCDA: AB = CD, BC = DA, AC = CA → ΔABC ≅ ΔCDA (by SSS).\nStep 4: Any pair of congruent isosceles triangles (with non-equal base) is congruent in 2 ways; any pair of congruent equilateral triangles is congruent in 6 ways.\nAnswer: Both ΔABC ≅ ΔADC and ΔABC ≅ ΔCDA hold by SSS/SAS; isosceles triangles give 2 ways, equilateral triangles give 6 ways",
            ],
            [
                'name' => '[Board S1] Q35. Evaluate all five pairs from Figure it Out (Q2): (a) AB=DE, BC=EF, CA=DF; (b) AB=EF, ∠A=∠E, AC=ED; (c) AB=DF, ∠B=∠D=90°, AC=FE; (d) ∠A=∠D, ∠B=∠E, AC=DF; (e) AB=DF, ∠B=∠F, AC=DE. Which pairs are guaranteed congruent?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) SSS, (b) SAS, (c) RHS, (d) AAS are congruent; (e) is SSA so not guaranteed', true],
                    ['All five pairs (a)–(e) are congruent', false],
                    ['Only (a), (b), and (c) are congruent; (d) and (e) are not', false],
                    ['(a), (b), (d), and (e) are congruent; (c) is not', false],
                ],
                'solution' => "Step 1: (a) Three pairs of sides equal → ΔABC ≅ ΔDEF by SSS.\nStep 2: (b) Two sides and included angle (∠A between AB, AC and ∠E between EF, ED) → ΔABC ≅ ΔEFD by SAS.\nStep 3: (c) Right angle (∠B = ∠D = 90°), hypotenuse AC = FE, leg AB = DF → ΔABC ≅ ΔFDE by RHS.\nStep 4: (d) Two angles and non-included side → ΔABC ≅ ΔDEF by AAS.\nStep 5: (e) Two sides (AB, AC) and non-included angle (∠B) → SSA condition, which does not guarantee congruence.\nAnswer: (a) SSS, (b) SAS, (c) RHS, (d) AAS are congruent; (e) is SSA so not guaranteed",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S1] Q36. Case Study (School Craft Cutout): Meera and Rabia measure a large triangular frame and find its sides are 40 cm, 60 cm, and 80 cm. On paper, Rabia draws AB = 6 cm and two circles of radii 4 cm and 8 cm from A and B, intersecting at E above AB and F below AB. Are ΔABE and ΔABF congruent, and was Meera right that angles are not needed?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Yes, ΔABE ≅ ΔABF by SSS (AB is a line of symmetry), and Meera was right', true],
                    ['No, ΔABE and ΔABF have different sizes, so Rabia was right', false],
                    ['Only if ∠A = ∠B = 60°', false],
                    ['Yes, by AAA congruence', false],
                ],
                'solution' => "Step 1: In ΔABE and ΔABF, AE = AF = 4 cm (radii of circle centred at A) and BE = BF = 8 cm (radii of circle centred at B).\nStep 2: Side AB = 6 cm is common to both triangles.\nStep 3: By the SSS condition, ΔABE ≅ ΔABF (AB acts as a line of symmetry).\nStep 4: Thus, measuring all three side lengths is sufficient to recreate a congruent triangle, so Meera was right.\nAnswer: Yes, ΔABE ≅ ΔABF by SSS (AB is a line of symmetry), and Meera was right",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Rectangle Diagonal): A rectangular sheet ABCD is cut along diagonal BD into two triangles ΔABD and ΔCDB. Why is ΔABD ≅ ΔCDB correct while ΔABD ≅ ΔCBD is incorrect?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['AB = CD, AD = CB, and BD = DB (SSS), so A↔C, B↔D, D↔B; ΔABD ≅ ΔCBD wrongly matches AB with CB', true],
                    ['Because ∠A = 90° and ∠B = 90°', false],
                    ['ΔABD ≅ ΔCBD is also always correct for every rectangle', false],
                    ['Neither statement is correct unless ABCD is a square', false],
                ],
                'solution' => "Step 1: In rectangle ABCD, opposite sides are equal: AB = CD and AD = CB, and BD is common.\nStep 2: Thus ΔABD and ΔCDB are congruent by SSS.\nStep 3: For equal sides to overlap, vertex A must match C, B must match D, and D must match B, giving ΔABD ≅ ΔCDB.\nStep 4: Writing ΔABD ≅ ΔCBD places AB over CB, which need not be equal in a general rectangle.\nAnswer: AB = CD, AD = CB, and BD = DB (SSS), so A↔C, B↔D, D↔B; ΔABD ≅ ΔCBD wrongly matches AB with CB",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Equilateral Triangle Deduction): Using the isosceles triangle theorem (angles opposite equal sides are equal), deduce why every angle of an equilateral triangle PQR (PQ = QR = RP) must be 60°.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['PQ = PR ⇒ ∠Q = ∠R, and PQ = QR ⇒ ∠P = ∠R; hence ∠P = ∠Q = ∠R = 180°/3 = 60°', true],
                    ['Each angle is 90° because altitudes are equal', false],
                    ['Only two angles are equal to 60°, the third can vary', false],
                    ['By AAA congruence, every triangle has 60° angles', false],
                ],
                'solution' => "Step 1: Since PQ = PR, angles opposite to them are equal: ∠Q = ∠R.\nStep 2: Since PQ = QR, angles opposite to them are equal: ∠P = ∠R.\nStep 3: Combining these gives ∠P = ∠Q = ∠R.\nStep 4: By the angle sum property, ∠P + ∠Q + ∠R = 180°, so 3 × ∠P = 180° ⇒ ∠P = ∠Q = ∠R = 60°.\nAnswer: PQ = PR ⇒ ∠Q = ∠R, and PQ = QR ⇒ ∠P = ∠R; hence ∠P = ∠Q = ∠R = 180°/3 = 60°",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Geometric Twins, Board Set-1',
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
