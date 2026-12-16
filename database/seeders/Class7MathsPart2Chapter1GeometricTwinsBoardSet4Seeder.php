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

class Class7MathsPart2Chapter1GeometricTwinsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. If ΔDEF ≅ ΔKLM, which angle corresponds to ∠F?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠M', true],
                    ['∠K', false],
                    ['∠L', false],
                    ['∠D', false],
                ],
                'solution' => "Step 1: From ΔDEF ≅ ΔKLM, D ↔ K, E ↔ L, F ↔ M.\nStep 2: Therefore, ∠F corresponds to ∠M.\nAnswer: ∠M",
            ],
            [
                'name' => '[Board S4] Q2. Two line segments are congruent if they have the same:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Length', true],
                    ['Midpoint', false],
                    ['Direction', false],
                    ['Slope', false],
                ],
                'solution' => "Step 1: A line segment is completely determined by its length.\nStep 2: Two line segments of equal length can be superimposed exactly and are congruent.\nAnswer: Length",
            ],
            [
                'name' => '[Board S4] Q3. Two angles are congruent if they have the same:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Measure in degrees', true],
                    ['Arm lengths', false],
                    ['Vertex', false],
                    ['Orientation', false],
                ],
                'solution' => "Step 1: The size of an angle depends only on its degree measure (opening between its rays), not on how long the arms are drawn.\nAnswer: Measure in degrees",
            ],
            [
                'name' => '[Board S4] Q4. In ΔABC and ΔPQR, AB = PQ = 7 cm, AC = PR = 9 cm, and ∠A = ∠P = 55°. By which condition is ΔABC ≅ ΔPQR?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS', true],
                    ['SSS', false],
                    ['ASA', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: ∠A is included between AB and AC, and ∠P is included between PQ and PR.\nStep 2: Two sides and the included angle satisfy SAS.\nAnswer: SAS",
            ],
            [
                'name' => '[Board S4] Q5. In ΔABC, if ∠A = ∠B = 45°, what kind of triangle is ΔABC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Right-angled isosceles triangle', true],
                    ['Equilateral triangle', false],
                    ['Obtuse-angled triangle', false],
                    ['Scalene triangle', false],
                ],
                'solution' => "Step 1: Since ∠A = ∠B = 45°, sides opposite them are equal (BC = AC), so it is isosceles.\nStep 2: ∠C = 180° − (45° + 45°) = 90°, so it is also right-angled.\nAnswer: Right-angled isosceles triangle",
            ],
            [
                'name' => '[Board S4] Q6. Which of the following pairs of triangles is congruent by AAS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠A = ∠D = 50°, ∠B = ∠E = 60°, BC = EF = 7 cm', true],
                    ['AB = DE = 5 cm, BC = EF = 6 cm, CA = FD = 7 cm', false],
                    ['AB = DE = 5 cm, ∠B = ∠E = 90°, AC = DF = 13 cm', false],
                    ['∠A = ∠D = 50°, ∠B = ∠E = 60°, ∠C = ∠F = 70°', false],
                ],
                'solution' => "Step 1: AAS requires two pairs of equal angles and one pair of equal non-included sides.\nStep 2: In the first option, ∠A = ∠D, ∠B = ∠E, and BC = EF is non-included (not between A and B).\nAnswer: ∠A = ∠D = 50°, ∠B = ∠E = 60°, BC = EF = 7 cm",
            ],
            [
                'name' => '[Board S4] Q7. If ΔABC ≅ ΔRPQ, then which side of ΔRPQ equals AC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['RQ', true],
                    ['RP', false],
                    ['PQ', false],
                    ['PR', false],
                ],
                'solution' => "Step 1: From ΔABC ≅ ΔRPQ, vertex correspondence is A ↔ R, B ↔ P, C ↔ Q.\nStep 2: AC joins the 1st and 3rd vertices, so it corresponds to RQ.\nAnswer: RQ",
            ],
            [
                'name' => '[Board S4] Q8. What is the measure of each exterior angle of an equilateral triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['180°', false],
                ],
                'solution' => "Step 1: Each interior angle of an equilateral triangle is 60°.\nStep 2: Exterior angle = 180° − 60° = 120°.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S4] Q9. If ΔABC is congruent to ΔDEF in all 6 possible vertex orders, then ΔABC must be:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An equilateral triangle', true],
                    ['A scalene triangle', false],
                    ['A right-angled scalene triangle', false],
                    ['An obtuse isosceles triangle', false],
                ],
                'solution' => "Step 1: All 6 permutations of vertices preserve congruence only when all three sides are equal (AB = BC = CA).\nStep 2: Thus ΔABC must be equilateral.\nAnswer: An equilateral triangle",
            ],
            [
                'name' => '[Board S4] Q10. In ΔPQR, if PQ = QR and ∠R = 38°, find ∠P.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['38°', true],
                    ['104°', false],
                    ['71°', false],
                    ['52°', false],
                ],
                'solution' => "Step 1: Since PQ = QR, the angles opposite to them are equal: ∠R = ∠P.\nStep 2: Given ∠R = 38°, we get ∠P = 38°.\nAnswer: 38°",
            ],
            [
                'name' => '[Board S4] Q11. In right triangles ΔABC and ΔPQR, ∠B = ∠Q = 90°, AB = PQ = 5 cm, and BC = QR = 12 cm. Which congruence condition applies directly?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS', true],
                    ['RHS', false],
                    ['ASA', false],
                    ['SSS', false],
                ],
                'solution' => "Step 1: Here two legs (AB = PQ, BC = QR) and the included right angle (∠B = ∠Q = 90°) are given, not the hypotenuse.\nStep 2: Therefore, SAS applies directly.\nAnswer: SAS",
            ],
            [
                'name' => '[Board S4] Q12. Two congruent figures always have:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The exact same area', true],
                    ['Different areas', false],
                    ['Only the same colour', false],
                    ['Different side lengths', false],
                ],
                'solution' => "Step 1: Congruent figures fit exactly over one another, so they cover the exact same region and have equal areas.\nAnswer: The exact same area",
            ],
            [
                'name' => '[Board S4] Q13. In ΔABC and ΔDEF, if AB = DE, ∠B = ∠E, and BC = EF, then ΔABC ≅ ΔDEF by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS', true],
                    ['ASA', false],
                    ['SSS', false],
                    ['AAS', false],
                ],
                'solution' => "Step 1: ∠B is included between AB and BC, and ∠E is included between DE and EF.\nStep 2: Thus SAS guarantees congruence.\nAnswer: SAS",
            ],
            [
                'name' => '[Board S4] Q14. In ΔABC, ∠A = 80°, ∠B = 50°, ∠C = 50°. Which two sides of ΔABC are equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AB = AC', true],
                    ['AB = BC', false],
                    ['AC = BC', false],
                    ['All three sides are equal', false],
                ],
                'solution' => "Step 1: Since ∠B = ∠C = 50°, the sides opposite to ∠B and ∠C are equal.\nStep 2: Opposite to ∠B is AC, and opposite to ∠C is AB, so AB = AC.\nAnswer: AB = AC",
            ],
            [
                'name' => '[Board S4] Q15. If ΔABC ≅ ΔXYZ and the perimeter of ΔABC is 24 cm with XY = 7 cm and YZ = 9 cm, what is the length of AC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm', true],
                    ['7 cm', false],
                    ['9 cm', false],
                    ['16 cm', false],
                ],
                'solution' => "Step 1: Since ΔABC ≅ ΔXYZ, their perimeters are equal: Perimeter of ΔXYZ = 24 cm.\nStep 2: XZ = 24 − (7 + 9) = 24 − 16 = 8 cm.\nStep 3: Corresponding side AC = XZ = 8 cm.\nAnswer: 8 cm",
            ],
            [
                'name' => '[Board S4] Q16. Can a triangle be constructed with side lengths 3 cm, 4 cm, and 8 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 3 + 4 < 8 (violates triangle inequality)', true],
                    ['Yes, by SSS congruence', false],
                    ['Yes, it forms an obtuse triangle', false],
                    ['Yes, if one angle is 90°', false],
                ],
                'solution' => "Step 1: In any triangle, the sum of the lengths of any two sides must exceed the third side.\nStep 2: Here 3 + 4 = 7 < 8, so the arcs of 3 cm and 4 cm will never intersect.\nAnswer: No, because 3 + 4 < 8 (violates triangle inequality)",
            ],
            [
                'name' => '[Board S4] Q17. When checking whether two triangles are congruent, which of the following is NOT required?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both triangles must have the same orientation without rotation', true],
                    ['Matching corresponding vertices in order', false],
                    ['Satisfying a valid criterion (SSS, SAS, ASA, AAS, or RHS)', false],
                    ['Equal corresponding side lengths', false],
                ],
                'solution' => "Step 1: Figures can be rotated or flipped before superimposing.\nStep 2: Therefore, having the same orientation is NOT required.\nAnswer: Both triangles must have the same orientation without rotation",
            ],
            [
                'name' => '[Board S4] Q18. In a kite ABCD with AB = AD and CB = CD, diagonal AC divides the kite into two congruent triangles by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS', true],
                    ['AAA', false],
                    ['RHS', false],
                    ['SSA', false],
                ],
                'solution' => "Step 1: In ΔABC and ΔADC, AB = AD, CB = CD, and AC = AC (common side).\nStep 2: By SSS, ΔABC ≅ ΔADC.\nAnswer: SSS",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): In ΔABC, if AB = AC, then ∠B = ∠C. Reason (R): Drawing the altitude AD from A to BC makes ΔADB ≅ ΔADC by RHS.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both A and R are true.\nStep 2: R gives the exact RHS congruence proof used in Section 1.3 to establish ∠B = ∠C.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): Two circles of radii 4 cm and 5 cm are congruent. Reason (R): All circles have the same shape.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Assertion (A): Circles with radii 4 cm and 5 cm have different sizes, so they are NOT congruent. A is false.\nStep 2: Check Reason (R): All circles do have the same round shape, so R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S4] Q21. In ΔAIR ≅ ΔFLY, identify the corresponding vertices, sides, and angles.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Vertices: A↔F, I↔L, R↔Y; Sides: AI=FL, IR=LY, AR=FY; Angles: ∠A=∠F, ∠I=∠L, ∠R=∠Y', true],
                    ['Vertices: A↔Y, I↔L, R↔F; Sides: AI=YL, IR=LF, AR=YF; Angles: ∠A=∠Y, ∠I=∠L, ∠R=∠F', false],
                    ['Vertices: A↔L, I↔F, R↔Y; Sides: AI=LF, IR=FY, AR=LY; Angles: ∠A=∠L, ∠I=∠F, ∠R=∠Y', false],
                    ['Vertices: A↔F, I↔Y, R↔L; Sides: AI=FY, IR=YL, AR=FL; Angles: ∠A=∠F, ∠I=∠Y, ∠R=∠L', false],
                ],
                'solution' => "Step 1: From ΔAIR ≅ ΔFLY, vertices match in order: A ↔ F, I ↔ L, R ↔ Y.\nStep 2: Corresponding sides: AI = FL, IR = LY, AR = FY.\nStep 3: Corresponding angles: ∠A = ∠F, ∠I = ∠L, ∠R = ∠Y.\nAnswer: Vertices: A↔F, I↔L, R↔Y; Sides: AI=FL, IR=LY, AR=FY; Angles: ∠A=∠F, ∠I=∠L, ∠R=∠Y",
            ],
            [
                'name' => '[Board S4] Q22. Check whether ΔABC and ΔEFD are congruent if AB = EF, ∠A = ∠E, and AC = ED. State the reason.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔABC ≅ ΔEFD by SAS', true],
                    ['Yes, ΔABC ≅ ΔDEF by SAS', false],
                    ['Yes, ΔABC ≅ ΔFED by ASA', false],
                    ['No, not congruent', false],
                ],
                'solution' => "Step 1: In ΔABC, ∠A is included between AB and AC.\nStep 2: In ΔEFD, ∠E is included between EF and ED.\nStep 3: Since AB = EF, ∠A = ∠E, and AC = ED, ΔABC ≅ ΔEFD by SAS.\nAnswer: Yes, ΔABC ≅ ΔEFD by SAS",
            ],
            [
                'name' => '[Board S4] Q23. In ΔABC, AB = AC and ∠C = 48°. Find ∠B and ∠A.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠B = 48° and ∠A = 84°', true],
                    ['∠B = 48° and ∠A = 48°', false],
                    ['∠B = 66° and ∠A = 66°', false],
                    ['∠B = 42° and ∠A = 90°', false],
                ],
                'solution' => "Step 1: Since AB = AC, angles opposite equal sides are equal: ∠B = ∠C = 48°.\nStep 2: ∠A = 180° − (48° + 48°) = 180° − 96° = 84°.\nAnswer: ∠B = 48° and ∠A = 84°",
            ],
            [
                'name' => '[Board S4] Q24. Are two triangles with AB = DF, ∠B = ∠F, and AC = DE guaranteed to be congruent? Explain briefly.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because ∠B and ∠F are non-included angles (SSA condition does not guarantee congruence)', true],
                    ['Yes, by SAS', false],
                    ['Yes, by AAS', false],
                    ['Yes, by RHS', false],
                ],
                'solution' => "Step 1: The given equal sides are AB, AC (meeting at A) and DF, DE (meeting at D).\nStep 2: However, the given equal angles are ∠B and ∠F, which are NOT included between those sides.\nStep 3: This is the SSA condition, which does not guarantee congruence.\nAnswer: No, because ∠B and ∠F are non-included angles (SSA condition does not guarantee congruence)",
            ],
            [
                'name' => '[Board S4] Q25. If ΔABC ≅ ΔPQR, AB = 8 cm, ∠B = 75°, and ∠R = 45°, find PQ and ∠A.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['PQ = 8 cm and ∠A = 60°', true],
                    ['PQ = 8 cm and ∠A = 45°', false],
                    ['PQ = 8 cm and ∠A = 75°', false],
                    ['PQ = 10 cm and ∠A = 60°', false],
                ],
                'solution' => "Step 1: Since ΔABC ≅ ΔPQR, PQ = AB = 8 cm and ∠C = ∠R = 45°.\nStep 2: In ΔABC, ∠A = 180° − (75° + 45°) = 60°.\nAnswer: PQ = 8 cm and ∠A = 60°",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S4] Q26. In rectangle ABCD, diagonal AC is drawn. Prove that ΔABC ≅ ΔCDA and find ∠BCA if ∠DAC = 35°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔCDA by SSS (or SAS); ∠BCA = 35°', true],
                    ['ΔABC ≅ ΔADC by SSS; ∠BCA = 55°', false],
                    ['ΔABC ≅ ΔCDA by AAA; ∠BCA = 35°', false],
                    ['ΔABC ≅ ΔCDA by RHS; ∠BCA = 90°', false],
                ],
                'solution' => "Step 1: In rectangle ABCD, AB = CD, BC = DA, and AC = CA (common).\nStep 2: By SSS, ΔABC ≅ ΔCDA.\nStep 3: By CPCT, corresponding angles are equal: ∠BCA = ∠DAC = 35°.\nAnswer: ΔABC ≅ ΔCDA by SSS (or SAS); ∠BCA = 35°",
            ],
            [
                'name' => '[Board S4] Q27. In ΔABC, BE and CF are altitudes to AC and AB respectively, and BE = CF. Prove that ΔBCE ≅ ΔCBF and hence AB = AC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔBCE ≅ ΔCBF by RHS (∠BEC=∠CFB=90°, BC=CB, BE=CF); hence ∠C = ∠B, so AB = AC', true],
                    ['ΔBCE ≅ ΔCBF by SSS; hence AB = AC', false],
                    ['ΔBCE ≅ ΔBCF by SAS; hence AB = AC', false],
                    ['ΔBCE ≅ ΔCBF by AAA; hence AB = AC', false],
                ],
                'solution' => "Step 1: In right triangles ΔBCE and ΔCBF, ∠BEC = ∠CFB = 90°.\nStep 2: Hypotenuse BC = CB (common side), and leg BE = CF (given).\nStep 3: By RHS, ΔBCE ≅ ΔCBF.\nStep 4: By CPCT, ∠BCE = ∠CBF (i.e., ∠C = ∠B), so sides opposite them are equal: AB = AC.\nAnswer: ΔBCE ≅ ΔCBF by RHS (∠BEC=∠CFB=90°, BC=CB, BE=CF); hence ∠C = ∠B, so AB = AC",
            ],
            [
                'name' => '[Board S4] Q28. Line segment AB is parallel to CD, and a transversal EF cuts AB at P and CD at Q. If M is the midpoint of PQ and a line through M meets AB at X and CD at Y, prove ΔPMX ≅ ΔQMY.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔPMX ≅ ΔQMY by ASA (∠MPX=∠MQY alternate interior, PM=QM, ∠PMX=∠QMY vertically opposite)', true],
                    ['ΔPMX ≅ ΔQMY by SSS', false],
                    ['ΔPMX ≅ ΔYMQ by RHS', false],
                    ['ΔPMX ≅ ΔQMY by AAA', false],
                ],
                'solution' => "Step 1: Since AB ∥ CD, alternate interior angles are equal: ∠MPX = ∠MQY.\nStep 2: Since M is the midpoint of PQ, PM = QM.\nStep 3: ∠PMX = ∠QMY (vertically opposite angles).\nStep 4: By ASA, ΔPMX ≅ ΔQMY.\nAnswer: ΔPMX ≅ ΔQMY by ASA (∠MPX=∠MQY alternate interior, PM=QM, ∠PMX=∠QMY vertically opposite)",
            ],
            [
                'name' => '[Board S4] Q29. In ΔABC, ∠B = 50° and ∠C = 60°. An exterior angle at A is formed by extending BA to D. Find ∠CAD and check if AD bisects any side.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠BAC = 70°, so exterior ∠CAD = 110° (equal to ∠B + ∠C = 50° + 60°)', true],
                    ['∠BAC = 70°, so exterior ∠CAD = 70°', false],
                    ['∠BAC = 60°, so exterior ∠CAD = 120°', false],
                    ['∠BAC = 110°, so exterior ∠CAD = 70°', false],
                ],
                'solution' => "Step 1: By the angle sum property, ∠BAC = 180° − (50° + 60°) = 70°.\nStep 2: Since BAD is a straight line, ∠CAD = 180° − 70° = 110°.\nStep 3: Note that 110° = 50° + 60° = ∠B + ∠C.\nAnswer: ∠BAC = 70°, so exterior ∠CAD = 110° (equal to ∠B + ∠C = 50° + 60°)",
            ],
            [
                'name' => '[Board S4] Q30. Two equilateral triangles ΔABC and ΔPQR each have side 9 cm. Find how many ways ΔABC is congruent to ΔPQR, and find the sum of ∠A and ∠Q.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 ways; ∠A + ∠Q = 120°', true],
                    ['2 ways; ∠A + ∠Q = 120°', false],
                    ['6 ways; ∠A + ∠Q = 180°', false],
                    ['1 way; ∠A + ∠Q = 90°', false],
                ],
                'solution' => "Step 1: Since all sides of both triangles equal 9 cm, all 6 vertex correspondences give congruence by SSS.\nStep 2: Each angle of an equilateral triangle is 60°, so ∠A = 60° and ∠Q = 60°.\nStep 3: Sum = 60° + 60° = 120°.\nAnswer: 6 ways; ∠A + ∠Q = 120°",
            ],
            [
                'name' => '[Board S4] Q31. In ΔABC and ΔDEF, ∠A = ∠D = 42°, ∠C = ∠F = 78°, and AB = DE = 6.5 cm. Are the triangles congruent? State the condition and express the congruence.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes, ΔABC ≅ ΔDEF by AAS (or ASA after finding ∠B = ∠E = 60°)', true],
                    ['No, because AB is not between ∠A and ∠C', false],
                    ['Yes, ΔABC ≅ ΔDFE by SAS', false],
                    ['Yes, ΔABC ≅ ΔDEF by SSS', false],
                ],
                'solution' => "Step 1: Two angles are equal (∠A = ∠D = 42°, ∠C = ∠F = 78°) and a non-included side is equal (AB = DE = 6.5 cm).\nStep 2: By AAS (or finding ∠B = ∠E = 60° and using ASA), ΔABC ≅ ΔDEF.\nAnswer: Yes, ΔABC ≅ ΔDEF by AAS (or ASA after finding ∠B = ∠E = 60°)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S4] Q32. A triangular frame has sides 40 cm, 60 cm, and 80 cm. Explain how Meera and Rabia can construct an exact paper replica at 1:10 scale (4 cm, 6 cm, 8 cm) using ruler and compass, and state why the two triangles formed above and below the base are congruent.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw base 6 cm, draw circles/arcs of radii 4 cm and 8 cm from its endpoints meeting at E and F; ΔABE ≅ ΔABF by SSS (AB is line of symmetry)', true],
                    ['Draw base 6 cm and angles 40° and 80° using a protractor', false],
                    ['Only the upper triangle is valid; the lower triangle has different angles', false],
                    ['Scale 1:10 preserves congruence with the 40 cm, 60 cm, 80 cm frame', false],
                ],
                'solution' => "Step 1: Draw a base segment AB = 6 cm.\nStep 2: With centre A and radius 4 cm, draw an arc/circle; with centre B and radius 8 cm, draw another arc/circle intersecting the first at E (above) and F (below).\nStep 3: Join AE, BE, AF, BF to form ΔABE and ΔABF.\nStep 4: Since AE = AF = 4 cm, BE = BF = 8 cm, and AB = AB = 6 cm, ΔABE ≅ ΔABF by SSS.\nStep 5: Note that the 4 cm–6 cm–8 cm paper triangle has the same shape as the 40 cm–60 cm–80 cm frame, and any two 4–6–8 triangles are congruent to each other.\nAnswer: Draw base 6 cm, draw circles/arcs of radii 4 cm and 8 cm from its endpoints meeting at E and F; ΔABE ≅ ΔABF by SSS (AB is line of symmetry)",
            ],
            [
                'name' => '[Board S4] Q33. In ΔABC, AB = AC = 13 cm and BC = 10 cm. Altitude AD is drawn from A to BC. (a) Prove ΔADB ≅ ΔADC. (b) Find BD and DC. (c) If AD = 12 cm, find the area of ΔABC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) RHS; (b) BD = DC = 5 cm; (c) Area = 60 sq. cm', true],
                    ['(a) SAS; (b) BD = 4 cm, DC = 6 cm; (c) Area = 60 sq. cm', false],
                    ['(a) RHS; (b) BD = DC = 5 cm; (c) Area = 120 sq. cm', false],
                    ['(a) SSS; (b) BD = DC = 6.5 cm; (c) Area = 78 sq. cm', false],
                ],
                'solution' => "Step 1: (a) In right triangles ΔADB and ΔADC, ∠ADB = ∠ADC = 90°, hypotenuse AB = AC = 13 cm, and AD = AD (common). By RHS, ΔADB ≅ ΔADC.\nStep 2: (b) By CPCT, BD = DC = BC ÷ 2 = 10 ÷ 2 = 5 cm.\nStep 3: (c) Area of ΔABC = (1/2) × base × height = (1/2) × 10 × 12 = 60 sq. cm.\nAnswer: (a) RHS; (b) BD = DC = 5 cm; (c) Area = 60 sq. cm",
            ],
            [
                'name' => '[Board S4] Q34. Explain with a step-by-step construction why SSA (e.g., PQ = 6 cm, ∠P = 30°, QR = 4 cm) does NOT guarantee congruence, whereas RHS (e.g., QR = 4 cm, ∠Q = 90°, PR = 5 cm) DOES guarantee congruence.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['In SSA, the 4 cm arc cuts the 30° ray at two distinct points R and S giving non-congruent ΔPQR and ΔPQS; in RHS, the 90° ray from Q is cut by the 5 cm arc at P above and P\' below, forming congruent mirror-image triangles', true],
                    ['In SSA only one triangle exists, while in RHS two non-congruent triangles exist', false],
                    ['Both SSA and RHS always produce two non-congruent triangles', false],
                    ['RHS works only when both legs are equal', false],
                ],
                'solution' => "Step 1: For SSA (PQ = 6 cm, ∠P = 30°, QR = 4 cm), draw PQ = 6 cm and ray l at 30° from P.\nStep 2: An arc of radius 4 cm from Q cuts ray l at two points R and S on the same side of PQ, giving non-congruent ΔPQR (obtuse at R) and ΔPQS (acute at S).\nStep 3: For RHS (QR = 4 cm, ∠Q = 90°, PR = 5 cm), draw QR = 4 cm and line l ⊥ QR at Q.\nStep 4: An arc of radius 5 cm from R cuts l at P above QR and P' below QR; ΔPQR and ΔP'QR are congruent reflections across QR.\nAnswer: In SSA, the 4 cm arc cuts the 30° ray at two distinct points R and S giving non-congruent ΔPQR and ΔPQS; in RHS, the 90° ray from Q is cut by the 5 cm arc at P above and P' below, forming congruent mirror-image triangles",
            ],
            [
                'name' => '[Board S4] Q35. In the angle-chasing figure (Q6 of Figure it Out), suppose a right-angled corner has ∠C = 90° and isosceles triangles have equal sides marked with ticks. If a triangle ΔABC has ∠A = 34° and ∠C = 90°, find ∠B. If another triangle ΔPQR is isosceles with PQ = PR and vertex angle ∠P = 44°, find ∠Q and ∠R.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∠B = 56°; ∠Q = ∠R = 68°', true],
                    ['∠B = 66°; ∠Q = ∠R = 68°', false],
                    ['∠B = 56°; ∠Q = ∠R = 44°', false],
                    ['∠B = 34°; ∠Q = ∠R = 78°', false],
                ],
                'solution' => "Step 1: In right triangle ΔABC, ∠B = 180° − (90° + 34°) = 56°.\nStep 2: In isosceles ΔPQR with PQ = PR, ∠Q = ∠R.\nStep 3: ∠Q + ∠R = 180° − 44° = 136°.\nStep 4: Each base angle = 136° ÷ 2 = 68°.\nAnswer: ∠B = 56°; ∠Q = ∠R = 68°",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S4] Q36. Case Study (Louvre Glass Triangles): The Louvre Museum pyramid uses congruent triangular glass panes. Suppose one triangular pane has sides 2.4 m, 2.4 m, and 1.8 m. (a) What type of triangle is this? (b) If the angle between the two 2.4 m sides is 44°, find each of the other two angles.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Isosceles triangle; (b) 68° each', true],
                    ['(a) Equilateral triangle; (b) 60° each', false],
                    ['(a) Isosceles triangle; (b) 44° each', false],
                    ['(a) Scalene triangle; (b) 68° each', false],
                ],
                'solution' => "Step 1: (a) Two sides are equal (2.4 m and 2.4 m), so it is an isosceles triangle.\nStep 2: (b) Angles opposite to the equal sides are equal: each = (180° − 44°) ÷ 2 = 136° ÷ 2 = 68°.\nAnswer: (a) Isosceles triangle; (b) 68° each",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Geodesic Dome): A geodesic dome is built from congruent equilateral triangles of side 1.5 m. (a) What is the measure of every interior angle of each triangle? (b) If 6 such triangles meet at a single vertex on a flat section, what is the sum of the 6 angles around that vertex?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 60°; (b) 360°', true],
                    ['(a) 60°; (b) 180°', false],
                    ['(a) 45°; (b) 270°', false],
                    ['(a) 90°; (b) 540°', false],
                ],
                'solution' => "Step 1: (a) Every angle of an equilateral triangle measures 60°.\nStep 2: (b) Sum of 6 angles meeting at a vertex = 6 × 60° = 360°.\nAnswer: (a) 60°; (b) 360°",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Surveyor’s River Width): To measure distance AB across a pond, a surveyor marks O as the midpoint of AD and BC. She measures CD = 35 m. (a) Which congruence criterion proves ΔAOB ≅ ΔDOC? (b) What is the distance AB across the pond?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) SAS; (b) 35 m', true],
                    ['(a) SSS; (b) 70 m', false],
                    ['(a) ASA; (b) 35 m', false],
                    ['(a) RHS; (b) 17.5 m', false],
                ],
                'solution' => "Step 1: (a) AO = OD, BO = OC (O is midpoint), and ∠AOB = ∠DOC (vertically opposite angles), so ΔAOB ≅ ΔDOC by SAS.\nStep 2: (b) By CPCT, AB = CD = 35 m.\nAnswer: (a) SAS; (b) 35 m",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Geometric Twins, Board Set-4',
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
