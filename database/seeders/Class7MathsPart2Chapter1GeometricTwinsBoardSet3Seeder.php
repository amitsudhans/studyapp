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

class Class7MathsPart2Chapter1GeometricTwinsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. If ΔPQR ≅ ΔSTU, then ∠Q is equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠T', true],
                    ['∠S', false],
                    ['∠U', false],
                    ['∠P', false],
                ],
                'solution' => "Step 1: From ΔPQR ≅ ΔSTU, vertex correspondence is P ↔ S, Q ↔ T, R ↔ U.\nStep 2: Therefore, ∠Q = ∠T.\nAnswer: ∠T",
            ],
            [
                'name' => '[Board S3] Q2. Two circles have diameters 10 cm and 10 cm. Are they congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, because their radii are both 5 cm', true],
                    ['No, unless they have the same centre', false],
                    ['Only if they are drawn on the same page', false],
                    ['Cannot be determined without circumference', false],
                ],
                'solution' => "Step 1: Diameter 10 cm means radius = 10 ÷ 2 = 5 cm for both circles.\nStep 2: Circles with equal radii are congruent.\nAnswer: Yes, because their radii are both 5 cm",
            ],
            [
                'name' => '[Board S3] Q3. In ΔABC and ΔPQR, AB = 4 cm, BC = 6 cm, CA = 8 cm and PQ = 4 cm, QR = 6 cm, RP = 8 cm. Which condition proves ΔABC ≅ ΔPQR?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS', true],
                    ['SAS', false],
                    ['ASA', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: All three pairs of corresponding sides are equal: AB = PQ, BC = QR, CA = RP.\nStep 2: This satisfies the SSS (Side–Side–Side) condition.\nAnswer: SSS",
            ],
            [
                'name' => '[Board S3] Q4. If ΔABC ≅ ΔDEF, and ∠A = 45°, ∠E = 65°, what is ∠C?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70°', true],
                    ['65°', false],
                    ['45°', false],
                    ['110°', false],
                ],
                'solution' => "Step 1: Since ΔABC ≅ ΔDEF, ∠B = ∠E = 65°.\nStep 2: In ΔABC, ∠A + ∠B + ∠C = 180°.\nStep 3: 45° + 65° + ∠C = 180° ⇒ ∠C = 180° − 110° = 70°.\nAnswer: 70°",
            ],
            [
                'name' => '[Board S3] Q5. Which of the following pairs is guaranteed to be congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Two equilateral triangles of side 5 cm each', true],
                    ['Two triangles with angles 50°, 60°, 70°', false],
                    ['Two rectangles with perimeter 20 cm', false],
                    ['Two circles with radii 3 cm and 6 cm', false],
                ],
                'solution' => "Step 1: Two equilateral triangles of side 5 cm have identical side lengths (5 cm, 5 cm, 5 cm), so they are congruent by SSS.\nStep 2: The other pairs can have different sizes.\nAnswer: Two equilateral triangles of side 5 cm each",
            ],
            [
                'name' => '[Board S3] Q6. In ΔLMN, LM = LN and ∠M = 72°. Find ∠L.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36°', true],
                    ['72°', false],
                    ['54°', false],
                    ['108°', false],
                ],
                'solution' => "Step 1: Since LM = LN, angles opposite to them are equal: ∠N = ∠M = 72°.\nStep 2: ∠L + 72° + 72° = 180° ⇒ ∠L = 180° − 144° = 36°.\nAnswer: 36°",
            ],
            [
                'name' => '[Board S3] Q7. In ΔABC and ΔXYZ, ∠B = ∠Y = 90°, AB = XY = 8 cm, and hypotenuse AC = XZ = 10 cm. Which congruence condition applies?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['RHS', true],
                    ['SAS', false],
                    ['ASA', false],
                    ['AAA', false],
                ],
                'solution' => "Step 1: Both triangles have a 90° angle, equal hypotenuses (10 cm), and one pair of equal legs (8 cm).\nStep 2: This is the RHS condition.\nAnswer: RHS",
            ],
            [
                'name' => '[Board S3] Q8. If ΔXYZ ≅ ΔPQR, then which of the following is FALSE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['XY = PR', true],
                    ['YZ = QR', false],
                    ['∠X = ∠P', false],
                    ['XZ = PR', false],
                ],
                'solution' => "Step 1: From ΔXYZ ≅ ΔPQR, X ↔ P, Y ↔ Q, Z ↔ R.\nStep 2: Therefore XY = PQ, YZ = QR, XZ = PR, and ∠X = ∠P.\nStep 3: XY = PR is false in general.\nAnswer: XY = PR",
            ],
            [
                'name' => '[Board S3] Q9. To apply the ASA congruence condition, the equal side must be:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Included between the two equal angles', true],
                    ['Opposite to both equal angles', false],
                    ['Always the longest side', false],
                    ['Always the hypotenuse', false],
                ],
                'solution' => "Step 1: ASA stands for Angle–Side–Angle, where the side lies directly between the two angles.\nAnswer: Included between the two equal angles",
            ],
            [
                'name' => '[Board S3] Q10. If ΔABC is an equilateral triangle and AD is the altitude from A to BC, what is ∠BAD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: In equilateral ΔABC, ∠B = 60°.\nStep 2: Since AD ⊥ BC, ∠ADB = 90°.\nStep 3: In ΔABD, ∠BAD = 180° − (90° + 60°) = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S3] Q11. Which of the following can form two NON-congruent triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Two sides 6 cm, 4 cm and a non-included angle 30°', true],
                    ['Three sides 4 cm, 6 cm, 8 cm', false],
                    ['Two sides 6 cm, 5 cm and included angle 30°', false],
                    ['Two angles 50°, 30° and included side 5 cm', false],
                ],
                'solution' => "Step 1: Two sides and a non-included angle form the SSA condition.\nStep 2: As shown in the chapter (AB = 6 cm, AC = 4 cm, ∠B = 30°), SSA can produce two non-congruent triangles.\nAnswer: Two sides 6 cm, 4 cm and a non-included angle 30°",
            ],
            [
                'name' => '[Board S3] Q12. A diagonal of a square divides it into two:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Congruent right-angled isosceles triangles', true],
                    ['Equilateral triangles', false],
                    ['Non-congruent triangles', false],
                    ['Obtuse-angled triangles', false],
                ],
                'solution' => "Step 1: Each corner of a square is 90° and adjacent sides are equal.\nStep 2: Thus a diagonal splits the square into two congruent right-angled isosceles triangles.\nAnswer: Congruent right-angled isosceles triangles",
            ],
            [
                'name' => '[Board S3] Q13. In ΔABC, if ∠A = 50° and ∠B = ∠C, what is ∠B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['65°', true],
                    ['50°', false],
                    ['130°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: ∠A + ∠B + ∠C = 180°.\nStep 2: Since ∠B = ∠C, 50° + 2∠B = 180° ⇒ 2∠B = 130°.\nStep 3: ∠B = 65°.\nAnswer: 65°",
            ],
            [
                'name' => '[Board S3] Q14. In ΔABC and ΔDCB, ∠ABC = ∠DCB and ∠ACB = ∠DBC. Which side is common to both triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['BC', true],
                    ['AB', false],
                    ['AC', false],
                    ['BD', false],
                ],
                'solution' => "Step 1: Both ΔABC and ΔDCB share the segment BC.\nAnswer: BC",
            ],
            [
                'name' => '[Board S3] Q15. If two triangles are congruent by SSS, what can we say about their corresponding angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They are also equal', true],
                    ['They need not be equal', false],
                    ['Only one pair is equal', false],
                    ['They are supplementary', false],
                ],
                'solution' => "Step 1: Once two triangles are congruent, they fit exactly over each other when superimposed.\nStep 2: Therefore, all corresponding angles are equal.\nAnswer: They are also equal",
            ],
            [
                'name' => '[Board S3] Q16. A figure is traced on tracing paper, flipped over, and placed on a second figure so it fits exactly. The two figures are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Congruent', true],
                    ['Not congruent because it was flipped', false],
                    ['Only similar, not congruent', false],
                    ['Non-overlapping', false],
                ],
                'solution' => "Step 1: Flipping (reflection) is permitted when checking congruence by superimposition.\nStep 2: Since they fit exactly, the figures are congruent.\nAnswer: Congruent",
            ],
            [
                'name' => '[Board S3] Q17. Which of these measurements is sufficient to draw a unique triangle (up to congruence)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Three side lengths: 5 cm, 7 cm, 9 cm', true],
                    ['Three angles: 40°, 60°, 80°', false],
                    ['Two sides: 5 cm, 7 cm only', false],
                    ['Two angles: 50°, 70° only', false],
                ],
                'solution' => "Step 1: By the SSS condition, three valid side lengths (5 + 7 > 9) uniquely determine a triangle up to congruence.\nAnswer: Three side lengths: 5 cm, 7 cm, 9 cm",
            ],
            [
                'name' => '[Board S3] Q18. In ΔPQR, if PQ = QR = RP = 6 cm, what is the perimeter and each angle of ΔPQR?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Perimeter = 18 cm, each angle = 60°', true],
                    ['Perimeter = 18 cm, each angle = 90°', false],
                    ['Perimeter = 12 cm, each angle = 60°', false],
                    ['Perimeter = 18 cm, each angle = 45°', false],
                ],
                'solution' => "Step 1: Perimeter = 6 + 6 + 6 = 18 cm.\nStep 2: Since all three sides are equal, it is equilateral, so each angle = 60°.\nAnswer: Perimeter = 18 cm, each angle = 60°",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): ΔABC ≅ ΔXYZ implies ΔCAB ≅ ΔZXY. Reason (R): In congruent triangles, corresponding vertices must appear in matching positions.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: From ΔABC ≅ ΔXYZ, C ↔ Z, A ↔ X, B ↔ Y.\nStep 2: Reordering both to (C, A, B) and (Z, X, Y) keeps matching positions, so ΔCAB ≅ ΔZXY is true.\nStep 3: R states the convention that explains why A is true.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): If two right-angled triangles have equal hypotenuses and one pair of equal acute angles, they are congruent. Reason (R): This satisfies the AAS congruence condition.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Two right triangles have equal right angles (90°) and one equal acute angle, plus equal hypotenuses (non-included side).\nStep 2: Thus two angles and a non-included side are equal, which is AAS, so both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S3] Q21. Explain why knowing only the three angles (30°, 70°, 80°) of a triangle is not enough to make an exact congruent copy.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Many triangles of different sizes can have the same angles 30°, 70°, 80° (same shape, different sizes)', true],
                    ['Because 30° + 70° + 80° does not equal 180°', false],
                    ['Because at least one angle must be 90°', false],
                    ['Because angles do not affect shape', false],
                ],
                'solution' => "Step 1: Angles 30°, 70°, 80° add up to 180°, so a triangle can be drawn.\nStep 2: However, we can scale the base to 3 cm, 5 cm, or 10 cm while keeping the same angles.\nStep 3: These triangles have the same shape but different sizes, so AAA does not guarantee congruence.\nAnswer: Many triangles of different sizes can have the same angles 30°, 70°, 80° (same shape, different sizes)",
            ],
            [
                'name' => '[Board S3] Q22. In ΔABC and ΔPQR, ∠A = ∠P = 40°, ∠B = ∠Q = 60°, and AB = PQ = 5 cm. Are the triangles congruent? State the condition and congruence.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔABC ≅ ΔPQR by ASA', true],
                    ['Yes, ΔABC ≅ ΔPQR by AAS', false],
                    ['Yes, ΔABC ≅ ΔPRQ by SAS', false],
                    ['No, not congruent', false],
                ],
                'solution' => "Step 1: ∠A = ∠P = 40° and ∠B = ∠Q = 60°.\nStep 2: Side AB = PQ = 5 cm is included between ∠A and ∠B (and between ∠P and ∠Q).\nStep 3: By ASA, ΔABC ≅ ΔPQR.\nAnswer: Yes, ΔABC ≅ ΔPQR by ASA",
            ],
            [
                'name' => '[Board S3] Q23. In an isosceles triangle XYZ, XY = XZ and ∠X = 100°. Find ∠Y and ∠Z.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠Y = 40° and ∠Z = 40°', true],
                    ['∠Y = 50° and ∠Z = 50°', false],
                    ['∠Y = 80° and ∠Z = 80°', false],
                    ['∠Y = 45° and ∠Z = 35°', false],
                ],
                'solution' => "Step 1: Since XY = XZ, ∠Y = ∠Z.\nStep 2: 100° + 2∠Y = 180° ⇒ 2∠Y = 80° ⇒ ∠Y = 40°.\nStep 3: Therefore ∠Y = 40° and ∠Z = 40°.\nAnswer: ∠Y = 40° and ∠Z = 40°",
            ],
            [
                'name' => '[Board S3] Q24. Write all corresponding parts if ΔPEN ≅ ΔCUP.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['PE=CU, EN=UP, PN=CP; ∠P=∠C, ∠E=∠U, ∠N=∠P', true],
                    ['PE=UP, EN=CU, PN=CP; ∠P=∠U, ∠E=∠C, ∠N=∠P', false],
                    ['PE=CP, EN=UP, PN=CU; ∠P=∠C, ∠E=∠P, ∠N=∠U', false],
                    ['PE=CU, EN=CP, PN=UP; ∠P=∠C, ∠E=∠U, ∠N=∠P', false],
                ],
                'solution' => "Step 1: Match vertices: P ↔ C, E ↔ U, N ↔ P.\nStep 2: Sides: PE = CU, EN = UP, PN = CP.\nStep 3: Angles: ∠P = ∠C, ∠E = ∠U, ∠N = ∠P.\nAnswer: PE=CU, EN=UP, PN=CP; ∠P=∠C, ∠E=∠U, ∠N=∠P",
            ],
            [
                'name' => '[Board S3] Q25. Give an example of two triangles where one is congruent to the other in exactly two different ways.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Two congruent isosceles triangles (with two equal sides distinct from the base), e.g., ΔABC and ΔPQR with AB=AC=PQ=PR ≠ BC', true],
                    ['Two congruent scalene triangles', false],
                    ['Two congruent equilateral triangles', false],
                    ['Two non-congruent right triangles', false],
                ],
                'solution' => "Step 1: Consider two congruent isosceles triangles ΔABC and ΔPQR with AB = AC = PQ = PR ≠ BC = QR.\nStep 2: Then ΔABC ≅ ΔPQR and ΔABC ≅ ΔPRQ are both valid (2 ways).\nAnswer: Two congruent isosceles triangles (with two equal sides distinct from the base), e.g., ΔABC and ΔPQR with AB=AC=PQ=PR ≠ BC",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S3] Q26. In ΔABC and ΔDCB, ∠ABD = ∠DCA = 35° and ∠ACB = ∠DBC = 45°. Find ∠ABC and ∠DCB, and prove ΔABC ≅ ΔDCB.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠ABC = ∠DCB = 80°; ΔABC ≅ ΔDCB by ASA', true],
                    ['∠ABC = ∠DCB = 70°; ΔABC ≅ ΔDCB by SAS', false],
                    ['∠ABC = 80°, ∠DCB = 90°; not congruent', false],
                    ['∠ABC = ∠DCB = 80°; ΔABC ≅ ΔDBC by ASA', false],
                ],
                'solution' => "Step 1: ∠ABC = ∠ABD + ∠DBC = 35° + 45° = 80°.\nStep 2: ∠DCB = ∠DCA + ∠ACB = 35° + 45° = 80°.\nStep 3: In ΔABC and ΔDCB: ∠ABC = ∠DCB = 80°, BC = CB (common), ∠ACB = ∠DBC = 45°.\nStep 4: By ASA, ΔABC ≅ ΔDCB.\nAnswer: ∠ABC = ∠DCB = 80°; ΔABC ≅ ΔDCB by ASA",
            ],
            [
                'name' => '[Board S3] Q27. In ΔABC, ∠A = 90°, AB = 6 cm, BC = 10 cm. In ΔPQR, ∠P = 90°, PQ = 6 cm, QR = 10 cm. Prove ΔABC ≅ ΔPQR and find ∠C if ∠Q = 53°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔPQR by RHS; ∠C = 37°', true],
                    ['ΔABC ≅ ΔPQR by SAS; ∠C = 53°', false],
                    ['ΔABC ≅ ΔPRQ by RHS; ∠C = 37°', false],
                    ['ΔABC ≅ ΔPQR by RHS; ∠C = 47°', false],
                ],
                'solution' => "Step 1: Both triangles have a right angle (∠A = ∠P = 90°), equal hypotenuses (BC = QR = 10 cm), and equal legs (AB = PQ = 6 cm).\nStep 2: By RHS, ΔABC ≅ ΔPQR.\nStep 3: Since ∠B = ∠Q = 53°, in ΔABC we have ∠C = 180° − (90° + 53°) = 37°.\nAnswer: ΔABC ≅ ΔPQR by RHS; ∠C = 37°",
            ],
            [
                'name' => '[Board S3] Q28. Two segments AB and CD bisect each other at O. Prove that AC = BD and AC ∥ BD.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔAOC ≅ ΔBOD by SAS (AO=OB, ∠AOC=∠BOD, CO=OD), giving AC = BD and ∠OAC = ∠OBD (alternate interior angles) ⇒ AC ∥ BD', true],
                    ['ΔAOC ≅ ΔDOB by SSS, giving AC = BD and AC ∥ BD', false],
                    ['ΔAOC ≅ ΔBOD by ASA first, then AC = BD', false],
                    ['Only AC = BD holds; AC need not be parallel to BD', false],
                ],
                'solution' => "Step 1: Since AB and CD bisect each other at O, AO = OB and CO = OD.\nStep 2: ∠AOC = ∠BOD (vertically opposite angles).\nStep 3: By SAS, ΔAOC ≅ ΔBOD, so AC = BD and ∠OAC = ∠OBD.\nStep 4: Since ∠OAC and ∠OBD are equal alternate interior angles for transversal AB, AC ∥ BD.\nAnswer: ΔAOC ≅ ΔBOD by SAS (AO=OB, ∠AOC=∠BOD, CO=OD), giving AC = BD and ∠OAC = ∠OBD (alternate interior angles) ⇒ AC ∥ BD",
            ],
            [
                'name' => '[Board S3] Q29. In ΔABC, AB = AC and D is the midpoint of BC. Prove using SSS that AD bisects ∠BAC and AD ⊥ BC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABD ≅ ΔACD by SSS (AB=AC, BD=CD, AD=AD), so ∠BAD=∠CAD and ∠ADB=∠ADC=180°/2=90°', true],
                    ['ΔABD ≅ ΔACD by RHS directly', false],
                    ['ΔABD ≅ ΔADC by AAA', false],
                    ['AD bisects ∠BAC only when ΔABC is equilateral', false],
                ],
                'solution' => "Step 1: In ΔABD and ΔACD: AB = AC (given), BD = CD (D is midpoint of BC), AD = AD (common).\nStep 2: By SSS, ΔABD ≅ ΔACD.\nStep 3: By CPCT, ∠BAD = ∠CAD (AD bisects ∠BAC) and ∠ADB = ∠ADC.\nStep 4: Since ∠ADB + ∠ADC = 180° (linear pair), each is 90°, so AD ⊥ BC.\nAnswer: ΔABD ≅ ΔACD by SSS (AB=AC, BD=CD, AD=AD), so ∠BAD=∠CAD and ∠ADB=∠ADC=180°/2=90°",
            ],
            [
                'name' => '[Board S3] Q30. Check if ΔABC with ∠A = 55°, ∠B = 45°, BC = 6 cm is congruent to ΔPQR with ∠P = 55°, ∠Q = 45°, QR = 6 cm. Express the congruence.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes, ΔABC ≅ ΔPQR by AAS (or ASA after finding ∠C = ∠R = 80°)', true],
                    ['No, because BC is not between ∠A and ∠B', false],
                    ['Yes, ΔABC ≅ ΔPRQ by SAS', false],
                    ['No, because side AC is unknown', false],
                ],
                'solution' => "Step 1: Two angles are equal (∠A = ∠P = 55°, ∠B = ∠Q = 45°) and a non-included side is equal (BC = QR = 6 cm).\nStep 2: By AAS (or finding ∠C = ∠R = 80° and using ASA), ΔABC ≅ ΔPQR.\nAnswer: Yes, ΔABC ≅ ΔPQR by AAS (or ASA after finding ∠C = ∠R = 80°)",
            ],
            [
                'name' => '[Board S3] Q31. In a circle with centre O, AB and CD are two equal chords (AB = CD). Prove that ∠AOB = ∠COD.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔAOB ≅ ΔCOD by SSS (OA=OC=OB=OD=radius, AB=CD), so ∠AOB = ∠COD', true],
                    ['ΔAOB ≅ ΔCOD by AAA', false],
                    ['ΔAOB ≅ ΔCOD by RHS', false],
                    ['Chords must be parallel for ∠AOB = ∠COD', false],
                ],
                'solution' => "Step 1: In ΔAOB and ΔCOD, OA = OC and OB = OD (all are radii of the same circle).\nStep 2: Also AB = CD (given).\nStep 3: By SSS, ΔAOB ≅ ΔCOD.\nStep 4: By CPCT, ∠AOB = ∠COD.\nAnswer: ΔAOB ≅ ΔCOD by SSS (OA=OC=OB=OD=radius, AB=CD), so ∠AOB = ∠COD",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S3] Q32. Using the SSS condition, explain Rabia’s construction of a triangle with sides 4 cm, 6 cm, and 8 cm (base AB = 6 cm, arcs of 4 cm and 8 cm meeting at E and F) and prove ΔABE ≅ ΔABF.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw AB=6 cm, circles of radii 4 cm (centre A) and 8 cm (centre B) intersect at E and F; AE=AF=4 cm, BE=BF=8 cm, AB=AB ⇒ ΔABE ≅ ΔABF (SSS)', true],
                    ['Draw AB=6 cm and 60° angles at A and B; they meet at E and F', false],
                    ['ΔABE and ΔABF are not congruent because E is above AB and F is below AB', false],
                    ['Only ΔABE has perimeter 18 cm; ΔABF has a different perimeter', false],
                ],
                'solution' => "Step 1: Draw a line segment AB = 6 cm.\nStep 2: With A as centre and radius 4 cm, draw a circle; with B as centre and radius 8 cm, draw another circle.\nStep 3: The two circles intersect at two points E (above AB) and F (below AB).\nStep 4: Compare ΔABE and ΔABF: AE = AF = 4 cm, BE = BF = 8 cm, and AB = AB = 6 cm.\nStep 5: By SSS, ΔABE ≅ ΔABF (with AB as the line of symmetry).\nAnswer: Draw AB=6 cm, circles of radii 4 cm (centre A) and 8 cm (centre B) intersect at E and F; AE=AF=4 cm, BE=BF=8 cm, AB=AB ⇒ ΔABE ≅ ΔABF (SSS)",
            ],
            [
                'name' => '[Board S3] Q33. In ΔABC, ∠B = ∠C = 65° and AD is the altitude from A to BC. Find ∠BAD, ∠CAD, and ∠BAC, and prove ΔADB ≅ ΔADC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['ΔADB ≅ ΔADC by AAS; ∠BAD = ∠CAD = 25°; ∠BAC = 50°', true],
                    ['ΔADB ≅ ΔADC by SSS; ∠BAD = ∠CAD = 35°; ∠BAC = 70°', false],
                    ['ΔADB ≅ ΔADC by SAS; ∠BAD = ∠CAD = 25°; ∠BAC = 65°', false],
                    ['ΔADB ≅ ΔADC by RHS; ∠BAD = ∠CAD = 30°; ∠BAC = 60°', false],
                ],
                'solution' => "Step 1: In ΔADB and ΔADC: ∠ADB = ∠ADC = 90° (altitude), ∠B = ∠C = 65° (given), and AD = AD (common).\nStep 2: By AAS, ΔADB ≅ ΔADC.\nStep 3: In ΔADB, ∠BAD = 180° − (90° + 65°) = 25°.\nStep 4: By CPCT, ∠CAD = ∠BAD = 25°.\nStep 5: Therefore, ∠BAC = 25° + 25° = 50°.\nAnswer: ΔADB ≅ ΔADC by AAS; ∠BAD = ∠CAD = 25°; ∠BAC = 50°",
            ],
            [
                'name' => '[Board S3] Q34. Line segments AB and CD are parallel and equal (AB ∥ CD and AB = CD). Diagonals AD and BC meet at O. Prove that O is the midpoint of both AD and BC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Prove ΔAOB ≅ ΔDOC by ASA (∠OAB=∠ODC, AB=DC, ∠OBA=∠OCD); hence OA = OD and OB = OC', true],
                    ['Prove ΔAOB ≅ ΔCOD by SSS; hence OA = OC and OB = OD', false],
                    ['Prove ΔAOB ≅ ΔDOC by RHS; hence OA = OD', false],
                    ['O is only the midpoint of AD, not BC', false],
                ],
                'solution' => "Step 1: Since AB ∥ CD, alternate interior angles are equal: ∠OAB = ∠ODC (transversal AD) and ∠OBA = ∠OCD (transversal BC).\nStep 2: We are given AB = DC.\nStep 3: By ASA, ΔAOB ≅ ΔDOC.\nStep 4: By corresponding parts, OA = OD and OB = OC.\nStep 5: Therefore, O is the midpoint of both AD and BC.\nAnswer: Prove ΔAOB ≅ ΔDOC by ASA (∠OAB=∠ODC, AB=DC, ∠OBA=∠OCD); hence OA = OD and OB = OC",
            ],
            [
                'name' => '[Board S3] Q35. An isosceles triangle ABC (AB = AC) has an exterior angle at C equal to 115°. Find all three interior angles of ΔABC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∠ACB = 65°, ∠B = 65°, ∠A = 50°', true],
                    ['∠ACB = 65°, ∠B = 50°, ∠A = 65°', false],
                    ['∠ACB = 115°, ∠B = 32.5°, ∠A = 32.5°', false],
                    ['∠ACB = 75°, ∠B = 75°, ∠A = 30°', false],
                ],
                'solution' => "Step 1: The exterior angle at C and interior angle ∠ACB form a linear pair, so ∠ACB = 180° − 115° = 65°.\nStep 2: Since AB = AC, angles opposite equal sides are equal: ∠B = ∠ACB = 65°.\nStep 3: By the angle sum property: ∠A = 180° − (65° + 65°) = 50°.\nAnswer: ∠ACB = 65°, ∠B = 65°, ∠A = 50°",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S3] Q36. Case Study (Pyramid Faces): The Great Pyramid of Giza has four triangular faces that are congruent isosceles triangles. If each face has base 230 m and two equal slant edges of 219 m, (a) which congruence condition guarantees all four faces are congruent? (b) If the apex angle of one face is 64°, find each base angle.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) SSS; (b) 58°', true],
                    ['(a) AAA; (b) 64°', false],
                    ['(a) SSS; (b) 116°', false],
                    ['(a) RHS; (b) 58°', false],
                ],
                'solution' => "Step 1: (a) Each face has identical side lengths (230 m, 219 m, 219 m), so all four faces are congruent by SSS.\nStep 2: (b) Since the two slant edges are equal, the two base angles are equal.\nStep 3: Each base angle = (180° − 64°) ÷ 2 = 116° ÷ 2 = 58°.\nAnswer: (a) SSS; (b) 58°",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Rangoli Star Design): A Rangoli star is made from 8 congruent triangles arranged around a centre. Each triangle is isosceles with two equal sides of 12 cm and an included angle of 45° at the centre. (a) Which congruence condition guarantees all 8 triangles are identical? (b) Find the other two angles of each triangle.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) SAS; (b) 67.5° each', true],
                    ['(a) SSS; (b) 45° each', false],
                    ['(a) SAS; (b) 135° each', false],
                    ['(a) ASA; (b) 67.5° each', false],
                ],
                'solution' => "Step 1: (a) Two sides (12 cm, 12 cm) and the included angle (45°) are fixed, so SAS guarantees congruence.\nStep 2: (b) The other two angles are equal and sum to 180° − 45° = 135°.\nStep 3: Each angle = 135° ÷ 2 = 67.5°.\nAnswer: (a) SAS; (b) 67.5° each",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Carpentry Shelf Bracket): A carpenter builds two right-angled triangular brackets ΔABC and ΔPQR with ∠B = ∠Q = 90°, base BC = QR = 24 cm, and hypotenuse AC = PR = 25 cm. (a) Are the brackets congruent? Why? (b) If AB = 7 cm, find the perimeter of ΔPQR.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Yes, by RHS; (b) 56 cm', true],
                    ['(a) Yes, by SAS; (b) 49 cm', false],
                    ['(a) No, by SSA; (b) 56 cm', false],
                    ['(a) Yes, by RHS; (b) 48 cm', false],
                ],
                'solution' => "Step 1: (a) Both brackets have a right angle (90°), equal hypotenuses (25 cm), and equal bases (24 cm), so they are congruent by RHS.\nStep 2: (b) By CPCT, PQ = AB = 7 cm.\nStep 3: Perimeter of ΔPQR = 7 + 24 + 25 = 56 cm.\nAnswer: (a) Yes, by RHS; (b) 56 cm",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Geometric Twins, Board Set-3',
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
