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

class Class7MathsPart2Chapter1GeometricTwinsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. If ΔTOP ≅ ΔHAT, which vertex corresponds to O?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A', true],
                    ['H', false],
                    ['T', false],
                    ['P', false],
                ],
                'solution' => "Step 1: From ΔTOP ≅ ΔHAT, T ↔ H, O ↔ A, P ↔ T.\nStep 2: Therefore, O corresponds to A.\nAnswer: A",
            ],
            [
                'name' => '[Board S5] Q2. If ΔABC ≅ ΔDEF, AB = 6 cm, BC = 8 cm, and AC = 10 cm, what is the length of DF?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['24 cm', false],
                ],
                'solution' => "Step 1: From ΔABC ≅ ΔDEF, A ↔ D and C ↔ F.\nStep 2: Thus DF = AC = 10 cm.\nAnswer: 10 cm",
            ],
            [
                'name' => '[Board S5] Q3. Which of the following pairs of figures are always congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Two squares of side 4 cm each', true],
                    ['Two rectangles of area 16 sq. cm each', false],
                    ['Two triangles of perimeter 12 cm each', false],
                    ['Two circles of radii 2 cm and 4 cm', false],
                ],
                'solution' => "Step 1: Two squares of side 4 cm each have identical side lengths and 90° angles, so they are congruent.\nStep 2: Rectangles of area 16 sq. cm could be 4×4 or 2×8 (not congruent).\nAnswer: Two squares of side 4 cm each",
            ],
            [
                'name' => '[Board S5] Q4. In ΔABC and ΔPQR, ∠B = ∠Q = 90°, AC = PR = 13 cm, and AB = PQ = 5 cm. By which condition are they congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['RHS', true],
                    ['SAS', false],
                    ['ASA', false],
                    ['AAA', false],
                ],
                'solution' => "Step 1: Both triangles have a 90° angle, equal hypotenuses (13 cm), and one pair of equal legs (5 cm).\nStep 2: This satisfies the RHS condition.\nAnswer: RHS",
            ],
            [
                'name' => '[Board S5] Q5. In ΔABC, AB = AC and ∠A = 40°. Find ∠C.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70°', true],
                    ['40°', false],
                    ['140°', false],
                    ['50°', false],
                ],
                'solution' => "Step 1: Since AB = AC, ∠B = ∠C.\nStep 2: 40° + 2∠C = 180° ⇒ 2∠C = 140° ⇒ ∠C = 70°.\nAnswer: 70°",
            ],
            [
                'name' => '[Board S5] Q6. Which congruence rule is used when two angles and the side between them of one triangle equal two angles and the side between them of another triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ASA', true],
                    ['SAS', false],
                    ['AAS', false],
                    ['SSS', false],
                ],
                'solution' => "Step 1: Two angles and the included side correspond to the ASA (Angle–Side–Angle) condition.\nAnswer: ASA",
            ],
            [
                'name' => '[Board S5] Q7. Two triangles have sides 5 cm, 6 cm, 7 cm and 5 cm, 6 cm, 7 cm respectively. They are congruent by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS', true],
                    ['SAS', false],
                    ['ASA', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: All three pairs of corresponding sides are equal, so SSS guarantees congruence.\nAnswer: SSS",
            ],
            [
                'name' => '[Board S5] Q8. If ΔMNO ≅ ΔPQR, which of the following is a valid alternative way to write this congruence?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ΔOMN ≅ ΔRPQ', true],
                    ['ΔOMN ≅ ΔPQR', false],
                    ['ΔNMO ≅ ΔPRQ', false],
                    ['ΔMON ≅ ΔRPQ', false],
                ],
                'solution' => "Step 1: From ΔMNO ≅ ΔPQR, M ↔ P, N ↔ Q, O ↔ R.\nStep 2: Ordering the first triangle as O, M, N requires ordering the second as R, P, Q: ΔOMN ≅ ΔRPQ.\nAnswer: ΔOMN ≅ ΔRPQ",
            ],
            [
                'name' => '[Board S5] Q9. In ΔXYZ, if ∠X = 60° and ∠Y = 60°, then ΔXYZ is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral', true],
                    ['Right-angled', false],
                    ['Obtuse-angled', false],
                    ['Scalene', false],
                ],
                'solution' => "Step 1: ∠Z = 180° − (60° + 60°) = 60°.\nStep 2: Since all three angles are 60°, all three sides are equal, so ΔXYZ is equilateral.\nAnswer: Equilateral",
            ],
            [
                'name' => '[Board S5] Q10. When two lines AB and CD are parallel and cut by a transversal AD, the alternate interior angles ∠BAD and ∠CDA are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal', true],
                    ['Complementary', false],
                    ['Equal to 90°', false],
                    ['Unequal', false],
                ],
                'solution' => "Step 1: Alternate interior angles formed by a transversal intersecting two parallel lines are always equal.\nAnswer: Equal",
            ],
            [
                'name' => '[Board S5] Q11. In ΔABC and ΔXYZ, ∠A = ∠X = 50°, ∠B = ∠Y = 60°, and AC = XZ = 4 cm. Which condition proves ΔABC ≅ ΔXYZ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AAS', true],
                    ['ASA', false],
                    ['SAS', false],
                    ['SSS', false],
                ],
                'solution' => "Step 1: Two angles (∠A = ∠X, ∠B = ∠Y) and a non-included side (AC = XZ) are equal.\nStep 2: This satisfies the AAS condition.\nAnswer: AAS",
            ],
            [
                'name' => '[Board S5] Q12. A triangle with sides 5 cm, 5 cm, and 8 cm is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Isosceles', true],
                    ['Equilateral', false],
                    ['Right-angled', false],
                    ['Scalene', false],
                ],
                'solution' => "Step 1: Two sides are equal (5 cm and 5 cm) and the third side is 8 cm, so it is an isosceles triangle.\nAnswer: Isosceles",
            ],
            [
                'name' => '[Board S5] Q13. In ΔABC, if ∠A = 90° and AB = AC, what is ∠B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['60°', false],
                    ['30°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: Since AB = AC, ∠B = ∠C.\nStep 2: 90° + 2∠B = 180° ⇒ 2∠B = 90° ⇒ ∠B = 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S5] Q14. What does CPCT stand for when working with congruent triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Corresponding Parts of Congruent Triangles', true],
                    ['Central Points of Congruent Triangles', false],
                    ['Congruent Perimeters of Common Triangles', false],
                    ['Corresponding Planes of Common Triangles', false],
                ],
                'solution' => "Step 1: Once two triangles are proven congruent, their matching sides and angles are equal — abbreviated as CPCT (Corresponding Parts of Congruent Triangles).\nAnswer: Corresponding Parts of Congruent Triangles",
            ],
            [
                'name' => '[Board S5] Q15. If ΔABC ≅ ΔDEF and area of ΔABC is 25 sq. cm, what is the area of ΔDEF?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 sq. cm', true],
                    ['50 sq. cm', false],
                    ['12.5 sq. cm', false],
                    ['5 sq. cm', false],
                ],
                'solution' => "Step 1: Congruent figures are exact copies with identical size and shape, so their areas are equal.\nStep 2: Area of ΔDEF = 25 sq. cm.\nAnswer: 25 sq. cm",
            ],
            [
                'name' => '[Board S5] Q16. In ΔPQR and ΔSTR, PQ = ST, PR = SR, and ∠P = ∠S. By which condition are they congruent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS', true],
                    ['ASA', false],
                    ['SSS', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: ∠P is included between PQ and PR, and ∠S is included between ST and SR.\nStep 2: Thus SAS proves ΔPQR ≅ ΔSTR.\nAnswer: SAS",
            ],
            [
                'name' => '[Board S5] Q17. Which of the following is TRUE about two congruent triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They can be superimposed exactly, one over the other', true],
                    ['They must have at least one 90° angle', false],
                    ['They cannot be flipped', false],
                    ['They always have different perimeters', false],
                ],
                'solution' => "Step 1: By definition, congruent figures can be superimposed (after rotation or flipping if needed) so that one fits exactly over the other.\nAnswer: They can be superimposed exactly, one over the other",
            ],
            [
                'name' => '[Board S5] Q18. In ΔABC, if ∠B = ∠C = 50°, which of the following is true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AB = AC and ∠A = 80°', true],
                    ['AB = BC and ∠A = 80°', false],
                    ['AC = BC and ∠A = 50°', false],
                    ['AB = AC and ∠A = 100°', false],
                ],
                'solution' => "Step 1: ∠A = 180° − (50° + 50°) = 80°.\nStep 2: Sides opposite equal angles ∠B and ∠C are equal, so AC = AB.\nAnswer: AB = AC and ∠A = 80°",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Two triangles with sides 3 cm, 4 cm, 5 cm and 3 cm, 4 cm, 5 cm are congruent. Reason (R): The SSS condition guarantees congruence when all three corresponding sides are equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both triangles have identical side lengths (3 cm, 4 cm, 5 cm), so they are congruent by SSS.\nStep 2: Both A and R are true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): If two sides and a non-included angle of one triangle equal two sides and a non-included angle of another triangle, the triangles are always congruent. Reason (R): SSA is not a sufficient condition for congruence.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: SSA does NOT guarantee congruence (two non-congruent triangles can share SSA measurements), so A is false.\nStep 2: R accurately states that SSA is not sufficient, so R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S5] Q21. Write the 6 valid congruence statements if ΔSUN ≅ ΔRAY.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['ΔSUN≅ΔRAY, ΔSNU≅ΔRYA, ΔUSN≅ΔARY, ΔUNS≅ΔAYR, ΔNSU≅ΔYRA, ΔNUS≅ΔYAR', true],
                    ['ΔSUN≅ΔRAY, ΔSUN≅ΔRYA, ΔSUN≅ΔARY, ΔSUN≅ΔAYR, ΔSUN≅ΔYRA, ΔSUN≅ΔYAR', false],
                    ['Only ΔSUN≅ΔRAY and ΔNUS≅ΔYAR', false],
                    ['ΔSUN≅ΔRAY, ΔSNU≅ΔARY, ΔUSN≅ΔRYA, ΔUNS≅ΔYRA, ΔNSU≅ΔAYR, ΔNUS≅ΔYAR', false],
                ],
                'solution' => "Step 1: Keep S ↔ R, U ↔ A, N ↔ Y.\nStep 2: Permuting both triples identically gives: ΔSUN≅ΔRAY, ΔSNU≅ΔRYA, ΔUSN≅ΔARY, ΔUNS≅ΔAYR, ΔNSU≅ΔYRA, ΔNUS≅ΔYAR.\nAnswer: ΔSUN≅ΔRAY, ΔSNU≅ΔRYA, ΔUSN≅ΔARY, ΔUNS≅ΔAYR, ΔNSU≅ΔYRA, ΔNUS≅ΔYAR",
            ],
            [
                'name' => '[Board S5] Q22. In ΔABC, ∠A = 90°, AB = 9 cm, AC = 12 cm, BC = 15 cm. In ΔPQR, ∠P = 90°, PQ = 9 cm, QR = 15 cm. Are they congruent? State the condition and find PR.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔABC ≅ ΔPQR by RHS; PR = 12 cm', true],
                    ['Yes, ΔABC ≅ ΔPRQ by SAS; PR = 12 cm', false],
                    ['No, not congruent', false],
                    ['Yes, ΔABC ≅ ΔPQR by RHS; PR = 9 cm', false],
                ],
                'solution' => "Step 1: ∠A = ∠P = 90°, hypotenuse BC = QR = 15 cm, leg AB = PQ = 9 cm.\nStep 2: By RHS, ΔABC ≅ ΔPQR.\nStep 3: By CPCT, PR = AC = 12 cm.\nAnswer: Yes, ΔABC ≅ ΔPQR by RHS; PR = 12 cm",
            ],
            [
                'name' => '[Board S5] Q23. In an isosceles triangle DEF, DE = DF and ∠E = 62°. Find ∠F and ∠D.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠F = 62° and ∠D = 56°', true],
                    ['∠F = 62° and ∠D = 62°', false],
                    ['∠F = 56° and ∠D = 62°', false],
                    ['∠F = 59° and ∠D = 59°', false],
                ],
                'solution' => "Step 1: Since DE = DF, ∠F = ∠E = 62°.\nStep 2: ∠D = 180° − (62° + 62°) = 180° − 124° = 56°.\nAnswer: ∠F = 62° and ∠D = 56°",
            ],
            [
                'name' => '[Board S5] Q24. Check if ΔABC (∠A = 40°, ∠B = 70°, BC = 5 cm) and ΔXYZ (∠X = 40°, ∠Y = 70°, YZ = 5 cm) are congruent. State the criterion.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔABC ≅ ΔXYZ by AAS', true],
                    ['Yes, ΔABC ≅ ΔXZY by ASA', false],
                    ['No, because BC is not included between ∠A and ∠B', false],
                    ['Yes, ΔABC ≅ ΔXYZ by SSS', false],
                ],
                'solution' => "Step 1: ∠A = ∠X = 40°, ∠B = ∠Y = 70°, and non-included side BC = YZ = 5 cm.\nStep 2: By AAS, ΔABC ≅ ΔXYZ.\nAnswer: Yes, ΔABC ≅ ΔXYZ by AAS",
            ],
            [
                'name' => '[Board S5] Q25. Why is ΔABC ≅ ΔDEF valid when AB = DE, BC = EF, and ∠B = ∠E, whereas AB = DE, BC = EF, and ∠A = ∠D is NOT guaranteed?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠B and ∠E are included between the given sides (SAS), whereas ∠A and ∠D are non-included (SSA)', true],
                    ['Because ∠A is always acute', false],
                    ['Because SAS and SSA are both invalid', false],
                    ['Because ∠B must be 90°', false],
                ],
                'solution' => "Step 1: Side AB and BC meet at B, so ∠B is the included angle (SAS guarantees congruence).\nStep 2: ∠A is opposite to BC, not included between AB and BC, forming the SSA condition which does not guarantee congruence.\nAnswer: ∠B and ∠E are included between the given sides (SAS), whereas ∠A and ∠D are non-included (SSA)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S5] Q26. In ΔABC, D is a point on BC such that AD bisects ∠BAC and AD ⊥ BC. Prove that ΔABD ≅ ΔACD and that ΔABC is isosceles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABD ≅ ΔACD by ASA (∠BAD=∠CAD, AD=AD, ∠ADB=∠ADC=90°); hence AB = AC, so ΔABC is isosceles', true],
                    ['ΔABD ≅ ΔACD by RHS directly', false],
                    ['ΔABD ≅ ΔACD by SSS directly', false],
                    ['ΔABD ≅ ΔACD by AAA', false],
                ],
                'solution' => "Step 1: ∠BAD = ∠CAD (AD bisects ∠BAC).\nStep 2: AD = AD (common included side).\nStep 3: ∠ADB = ∠ADC = 90° (AD ⊥ BC).\nStep 4: By ASA, ΔABD ≅ ΔACD.\nStep 5: By CPCT, AB = AC, proving ΔABC is isosceles.\nAnswer: ΔABD ≅ ΔACD by ASA (∠BAD=∠CAD, AD=AD, ∠ADB=∠ADC=90°); hence AB = AC, so ΔABC is isosceles",
            ],
            [
                'name' => '[Board S5] Q27. In quadrilateral ABCD, AB = CD and ∠BAC = ∠DCA. Diagonal AC is drawn. Prove that ΔABC ≅ ΔCDA and hence BC = DA.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔCDA by SAS (AB=CD, ∠BAC=∠DCA, AC=CA); hence BC = DA', true],
                    ['ΔABC ≅ ΔADC by SAS; hence BC = DA', false],
                    ['ΔABC ≅ ΔCDA by ASA; hence BC = DA', false],
                    ['ΔABC ≅ ΔCDA by RHS; hence BC = DA', false],
                ],
                'solution' => "Step 1: Compare ΔABC and ΔCDA.\nStep 2: AB = CD (given), ∠BAC = ∠DCA (given), and AC = CA (common side).\nStep 3: By SAS, ΔABC ≅ ΔCDA.\nStep 4: By CPCT, BC = DA.\nAnswer: ΔABC ≅ ΔCDA by SAS (AB=CD, ∠BAC=∠DCA, AC=CA); hence BC = DA",
            ],
            [
                'name' => '[Board S5] Q28. In ΔPQR, PQ = PR and S is a point on QR such that QS = RS. If ∠Q = 58°, find ∠QPS and ∠PSR.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠QPS = 32° and ∠PSR = 90°', true],
                    ['∠QPS = 58° and ∠PSR = 90°', false],
                    ['∠QPS = 32° and ∠PSR = 64°', false],
                    ['∠QPS = 29° and ∠PSR = 90°', false],
                ],
                'solution' => "Step 1: In ΔPQS and ΔPRS: PQ = PR, QS = RS, PS = PS ⇒ ΔPQS ≅ ΔPRS (by SSS).\nStep 2: By CPCT, ∠PSQ = ∠PSR; since they form a linear pair (sum 180°), ∠PSR = 90°.\nStep 3: In ΔPQS, ∠QPS = 180° − (90° + 58°) = 32°.\nAnswer: ∠QPS = 32° and ∠PSR = 90°",
            ],
            [
                'name' => '[Board S5] Q29. Prove that the angles opposite to equal sides of an equilateral triangle are all 60°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['AB=AC ⇒ ∠B=∠C and AB=BC ⇒ ∠A=∠C, so ∠A=∠B=∠C; 3∠A = 180° ⇒ each angle = 60°', true],
                    ['Assume ∠A = 60° and use SAS to prove AB = BC', false],
                    ['Only two angles are 60°; the third is 180° − 60°', false],
                    ['Divide perimeter by 3 to get 60°', false],
                ],
                'solution' => "Step 1: Let ΔABC be equilateral, so AB = BC = CA.\nStep 2: Since AB = AC, angles opposite to them are equal: ∠B = ∠C.\nStep 3: Since AB = BC, angles opposite to them are equal: ∠A = ∠C.\nStep 4: Thus ∠A = ∠B = ∠C. Since ∠A + ∠B + ∠C = 180°, 3 × ∠A = 180° ⇒ ∠A = ∠B = ∠C = 60°.\nAnswer: AB=AC ⇒ ∠B=∠C and AB=BC ⇒ ∠A=∠C, so ∠A=∠B=∠C; 3∠A = 180° ⇒ each angle = 60°",
            ],
            [
                'name' => '[Board S5] Q30. Two triangles ΔABC and ΔPQR have BC = QR = 5 cm, ∠B = ∠Q = 50°, and ∠C = ∠R = 30°. If AB = 3.2 cm, find PQ and ∠A.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['PQ = 3.2 cm and ∠A = 100°', true],
                    ['PQ = 5 cm and ∠A = 100°', false],
                    ['PQ = 3.2 cm and ∠A = 80°', false],
                    ['PQ = 3.2 cm and ∠A = 50°', false],
                ],
                'solution' => "Step 1: By ASA (∠B = ∠Q, BC = QR, ∠C = ∠R), ΔABC ≅ ΔPQR.\nStep 2: By CPCT, PQ = AB = 3.2 cm.\nStep 3: In ΔABC, ∠A = 180° − (50° + 30°) = 100°.\nAnswer: PQ = 3.2 cm and ∠A = 100°",
            ],
            [
                'name' => '[Board S5] Q31. In ΔABC, ∠B = 90°, AB = 8 cm, and BC = 15 cm. In ΔDEF, ∠E = 90°, DE = 8 cm, and DF = 17 cm. If AC = 17 cm, prove ΔABC ≅ ΔDEF and find EF.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔDEF by RHS (∠B=∠E=90°, AC=DF=17 cm, AB=DE=8 cm); EF = 15 cm', true],
                    ['ΔABC ≅ ΔDEF by ASA; EF = 15 cm', false],
                    ['ΔABC ≅ ΔFDE by RHS; EF = 17 cm', false],
                    ['ΔABC ≅ ΔDEF by SSS directly; EF = 8 cm', false],
                ],
                'solution' => "Step 1: Both triangles have a right angle: ∠B = ∠E = 90°.\nStep 2: Hypotenuse AC = DF = 17 cm and leg AB = DE = 8 cm.\nStep 3: By RHS, ΔABC ≅ ΔDEF.\nStep 4: By CPCT, EF = BC = 15 cm.\nAnswer: ΔABC ≅ ΔDEF by RHS (∠B=∠E=90°, AC=DF=17 cm, AB=DE=8 cm); EF = 15 cm",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S5] Q32. In a figure with base BC, ∠ABC = ∠DBC and ∠ACB = ∠DCB. (a) Prove ΔABC ≅ ΔDBC. (b) Show that ∠BAC = ∠BDC. (c) If AB = 7 cm and BD = x + 3 cm, find x.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) ΔABC ≅ ΔDBC by ASA; (b) ∠BAC = ∠BDC by CPCT; (c) x = 4', true],
                    ['(a) ΔABC ≅ ΔDCB by SAS; (b) ∠BAC = ∠BDC; (c) x = 10', false],
                    ['(a) ΔABC ≅ ΔDBC by SSS; (b) ∠BAC = ∠BDC; (c) x = 4', false],
                    ['(a) ΔABC ≅ ΔDBC by ASA; (b) ∠BAC = ∠DBC; (c) x = 7', false],
                ],
                'solution' => "Step 1: (a) In ΔABC and ΔDBC: ∠ABC = ∠DBC, BC = BC (common included side), and ∠ACB = ∠DCB.\nStep 2: By ASA, ΔABC ≅ ΔDBC.\nStep 3: (b) By CPCT, ∠BAC = ∠BDC.\nStep 4: (c) Also by CPCT, BD = AB = 7 cm, so x + 3 = 7 ⇒ x = 4.\nAnswer: (a) ΔABC ≅ ΔDBC by ASA; (b) ∠BAC = ∠BDC by CPCT; (c) x = 4",
            ],
            [
                'name' => '[Board S5] Q33. In ΔABC, AB = AC and ∠A = 80°. Altitude AD is drawn from A to BC. (a) Prove ΔADB ≅ ΔADC. (b) Find ∠B, ∠C, ∠BAD, and ∠CAD.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) RHS; (b) ∠B = ∠C = 50°, ∠BAD = ∠CAD = 40°', true],
                    ['(a) SSS; (b) ∠B = ∠C = 50°, ∠BAD = ∠CAD = 50°', false],
                    ['(a) RHS; (b) ∠B = ∠C = 40°, ∠BAD = ∠CAD = 50°', false],
                    ['(a) ASA; (b) ∠B = ∠C = 55°, ∠BAD = ∠CAD = 35°', false],
                ],
                'solution' => "Step 1: (a) In right triangles ΔADB and ΔADC, ∠ADB = ∠ADC = 90°, hypotenuse AB = AC, and AD = AD (common). By RHS, ΔADB ≅ ΔADC.\nStep 2: (b) By CPCT, ∠B = ∠C. Since ∠A = 80°, ∠B = ∠C = (180° − 80°) ÷ 2 = 50°.\nStep 3: In ΔADB, ∠BAD = 180° − (90° + 50°) = 40°, and by CPCT, ∠CAD = ∠BAD = 40°.\nAnswer: (a) RHS; (b) ∠B = ∠C = 50°, ∠BAD = ∠CAD = 40°",
            ],
            [
                'name' => '[Board S5] Q34. Given AB = DC and AD = BC in quadrilateral ABCD. Diagonal BD is drawn. (a) Prove ΔABD ≅ ΔCDB. (b) Prove AB ∥ DC and AD ∥ BC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) ΔABD ≅ ΔCDB by SSS; (b) ∠ABD = ∠CDB ⇒ AB ∥ DC and ∠ADB = ∠CBD ⇒ AD ∥ BC', true],
                    ['(a) ΔABD ≅ ΔCBD by SSS; (b) AB ∥ DC only', false],
                    ['(a) ΔABD ≅ ΔCDB by RHS; (b) AB ∥ DC and AD ∥ BC', false],
                    ['(a) ΔABD ≅ ΔCDB by AAA; (b) AD ∥ BC only', false],
                ],
                'solution' => "Step 1: (a) In ΔABD and ΔCDB: AB = CD (given), AD = CB (given), BD = DB (common).\nStep 2: By SSS, ΔABD ≅ ΔCDB.\nStep 3: (b) By CPCT, ∠ABD = ∠CDB (alternate interior angles for transversal BD) ⇒ AB ∥ DC.\nStep 4: Also by CPCT, ∠ADB = ∠CBD (alternate interior angles for transversal BD) ⇒ AD ∥ BC.\nAnswer: (a) ΔABD ≅ ΔCDB by SSS; (b) ∠ABD = ∠CDB ⇒ AB ∥ DC and ∠ADB = ∠CBD ⇒ AD ∥ BC",
            ],
            [
                'name' => '[Board S5] Q35. State all 5 congruence criteria for triangles (SSS, SAS, ASA, AAS, RHS) and explain in one line each what measurements must be equal, plus why AAA and SSA fail.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['SSS (3 sides), SAS (2 sides + included angle), ASA (2 angles + included side), AAS (2 angles + non-included side), RHS (right angle + hypotenuse + 1 leg); AAA fixes shape only (not size) and SSA can give 2 distinct triangles', true],
                    ['SSS, SAS, ASA, AAA, RHS are valid; AAS and SSA fail', false],
                    ['Only SSS and SAS guarantee congruence; ASA, AAS, RHS fail', false],
                    ['AAA fails because angle sum is not 180°', false],
                ],
                'solution' => "Step 1: SSS — all three corresponding sides equal.\nStep 2: SAS — two sides and the included angle equal.\nStep 3: ASA — two angles and the included side equal.\nStep 4: AAS — two angles and a non-included side equal (reduces to ASA via 180° angle sum).\nStep 5: RHS — right angle, hypotenuse, and one leg equal. AAA fails because size can scale; SSA fails because two non-congruent triangles can satisfy it.\nAnswer: SSS (3 sides), SAS (2 sides + included angle), ASA (2 angles + included side), AAS (2 angles + non-included side), RHS (right angle + hypotenuse + 1 leg); AAA fixes shape only (not size) and SSA can give 2 distinct triangles",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S5] Q36. Case Study (Window Grill Design): A rectangular window ABCD has diagonal brace AC = 130 cm, length AB = 120 cm, and breadth BC = 50 cm. (a) Express the congruence between ΔABC and ΔADC. (b) Find the perimeter of ΔADC.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) ΔABC ≅ ΔCDA by SSS (or RHS); (b) 300 cm', true],
                    ['(a) ΔABC ≅ ΔADC by SSS; (b) 300 cm', false],
                    ['(a) ΔABC ≅ ΔCDA by AAA; (b) 250 cm', false],
                    ['(a) ΔABC ≅ ΔCDA by SSS; (b) 170 cm', false],
                ],
                'solution' => "Step 1: (a) In rectangle ABCD, AB = CD = 120 cm, BC = DA = 50 cm, and AC = CA = 130 cm. Matching equal sides gives ΔABC ≅ ΔCDA by SSS.\nStep 2: (b) Perimeter of ΔADC = AD + DC + AC = 50 + 120 + 130 = 300 cm.\nAnswer: (a) ΔABC ≅ ΔCDA by SSS (or RHS); (b) 300 cm",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Kite Flying Festival): A kite ABCD has AB = AD = 25 cm and CB = CD = 40 cm. Diagonal AC is the spine. (a) Which condition proves ΔABC ≅ ΔADC? (b) If ∠BAD = 96° and ∠BCD = 54°, find ∠BAC and ∠BCA.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) SSS; (b) ∠BAC = 48°, ∠BCA = 27°', true],
                    ['(a) SAS; (b) ∠BAC = 96°, ∠BCA = 54°', false],
                    ['(a) SSS; (b) ∠BAC = 27°, ∠BCA = 48°', false],
                    ['(a) RHS; (b) ∠BAC = 48°, ∠BCA = 27°', false],
                ],
                'solution' => "Step 1: (a) AB = AD, CB = CD, and AC = AC ⇒ ΔABC ≅ ΔADC by SSS.\nStep 2: (b) By CPCT, ∠BAC = ∠DAC = 96° ÷ 2 = 48°, and ∠BCA = ∠DCA = 54° ÷ 2 = 27°.\nAnswer: (a) SSS; (b) ∠BAC = 48°, ∠BCA = 27°",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Expression Engineer Grid): A 5 × 5 square board has its centre 1 × 1 square painted green, leaving 24 white unit squares. (a) If the white region is split into 6 congruent parts, how many squares are in each part? (b) If each 1 × 1 square has side 2 cm, what is the area of one congruent part?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 4 unit squares; (b) 16 sq. cm', true],
                    ['(a) 4 unit squares; (b) 8 sq. cm', false],
                    ['(a) 6 unit squares; (b) 24 sq. cm', false],
                    ['(a) 4 unit squares; (b) 4 sq. cm', false],
                ],
                'solution' => "Step 1: (a) 24 ÷ 6 = 4 unit squares in each congruent part.\nStep 2: (b) Area of one 2 cm × 2 cm square = 2 × 2 = 4 sq. cm.\nStep 3: Area of 4 such squares = 4 × 4 = 16 sq. cm.\nAnswer: (a) 4 unit squares; (b) 16 sq. cm",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Geometric Twins, Board Set-5',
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
