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

class Class10MathsChapter6TrianglesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 6: Triangles.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 6: Triangles',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] All circles are always: (Ex 6.1, Q1(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All circles have the same shape but not necessarily the same radius, so all circles are similar (Section 6.2).',
                'options' => [
                    ['similar', true],
                    ['congruent', false],
                    ['neither similar nor congruent', false],
                    ['equal in area', false],
                ],
            ],
            [
                'name' => '[Board S1] All squares are always: (Ex 6.1, Q1(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every square has all angles 90° and all four sides equal, so any two squares have equal corresponding angles and proportional sides.',
                'options' => [
                    ['similar', true],
                    ['congruent', false],
                    ['equal in perimeter', false],
                    ['non-similar', false],
                ],
            ],
            [
                'name' => '[Board S1] All ________ triangles are similar. (Ex 6.1, Q1(iii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All equilateral triangles have each angle equal to 60°, so by AAA similarity they are always similar.',
                'options' => [
                    ['equilateral', true],
                    ['isosceles', false],
                    ['right-angled', false],
                    ['scalene', false],
                ],
            ],
            [
                'name' => '[Board S1] Two polygons of the same number of sides are similar if their corresponding angles are ________ and their corresponding sides are ________. (Ex 6.1, Q1(iv))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Definition of similar polygons (Section 6.2): corresponding angles must be equal and corresponding sides must be proportional.',
                'options' => [
                    ['equal, proportional', true],
                    ['proportional, equal', false],
                    ['equal, equal', false],
                    ['supplementary, proportional', false],
                ],
            ],
            [
                'name' => '[Board S1] The Basic Proportionality Theorem (Theorem 6.1) is also known as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.3 states that the Basic Proportionality Theorem is known as the Thales Theorem (after Greek mathematician Thales, 640–546 B.C.).',
                'options' => [
                    ['Thales Theorem', true],
                    ['Pythagoras Theorem', false],
                    ['Euclid Theorem', false],
                    ['Heron Theorem', false],
                ],
            ],
            [
                'name' => '[Board S1] In △ABC, DE ∥ BC with AD = 1.5 cm, DB = 3 cm, and AE = 1 cm. What is EC? (Ex 6.2, Q1(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By BPT (Theorem 6.1), AD/DB = AE/EC → 1.5/3 = 1/EC → 1/2 = 1/EC → EC = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['1.5 cm', false],
                    ['3 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In △ABC, DE ∥ BC with DB = 7.2 cm, AE = 1.8 cm, and EC = 5.4 cm. What is AD? (Ex 6.2, Q1(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By BPT, AD/7.2 = 1.8/5.4 = 1/3 → AD = 7.2/3 = 2.4 cm.',
                'options' => [
                    ['2.4 cm', true],
                    ['1.8 cm', false],
                    ['3.6 cm', false],
                    ['2.1 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ratio represents the scale factor (Representative Fraction) for two similar polygons?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2 defines the scale factor as the constant ratio of corresponding sides of two similar polygons.',
                'options' => [
                    ['The constant ratio of their corresponding sides', true],
                    ['The ratio of their corresponding angles', false],
                    ['The sum of their perimeters', false],
                    ['The difference between their side lengths', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 6.8 (Ex 6.1, Q3), a rhombus PQRS of side 1.5 cm and a square ABCD of side 3 cm are shown. Are they similar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Their corresponding sides are proportional (1.5/3 = 1/2), but their corresponding angles are not equal (a rhombus does not have 90° angles). Hence they are NOT similar.',
                'options' => [
                    ['No, because corresponding angles are not equal', true],
                    ['Yes, because corresponding sides are proportional', false],
                    ['Yes, because both have 4 sides', false],
                    ['No, because sides are not equal', false],
                ],
            ],
            [
                'name' => '[Board S1] Two triangles having equal corresponding angles are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.3 defines triangles with equal corresponding angles as equiangular triangles.',
                'options' => [
                    ['equiangular triangles', true],
                    ['congruent triangles', false],
                    ['isosceles triangles', false],
                    ['right triangles', false],
                ],
            ],
            [
                'name' => '[Board S1] If △ABC ~ △DEF, which symbolic statement below is ALWAYS valid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Vertex correspondence A ↔ D, B ↔ E, C ↔ F gives △BAC ~ △EDF (Section 6.4).',
                'options' => [
                    ['△BAC ~ △EDF', true],
                    ['△ABC ~ △EDF', false],
                    ['△ABC ~ △FED', false],
                    ['△CAB ~ △DEF', false],
                ],
            ],
            [
                'name' => '[Board S1] In △ABC and △PQR, ∠A = 60°, ∠B = 80°, ∠C = 40°, ∠P = 60°, ∠Q = 80°, ∠R = 40°. Which similarity criterion applies? (Ex 6.3, Q1(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All three pairs of corresponding angles are equal, so △ABC ~ △PQR by AAA similarity criterion (Theorem 6.3).',
                'options' => [
                    ['AAA (or AA) similarity', true],
                    ['SSS similarity', false],
                    ['SAS similarity', false],
                    ['RHS similarity', false],
                ],
            ],
            [
                'name' => '[Board S1] In △ABC and △PQR, AB = 2, BC = 2.5, CA = 3, QR = 4, RP = 5, PQ = 6. Then: (Ex 6.3, Q1(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB/QR = 2/4 = 1/2, BC/RP = 2.5/5 = 1/2, CA/PQ = 3/6 = 1/2. So △ABC ~ △QRP by SSS similarity.',
                'options' => [
                    ['△ABC ~ △QRP (SSS)', true],
                    ['△ABC ~ △PQR (SSS)', false],
                    ['△ABC ~ △PRQ (SSS)', false],
                    ['Not similar', false],
                ],
            ],
            [
                'name' => '[Board S1] In Example 5 (Fig. 6.30), △ABC has AB = 3.8, BC = 6, CA = 3√3, ∠A = 80°, ∠B = 60°, and △PQR has RQ = 7.6, QP = 12, PR = 6√3. What is ∠P?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB/RQ = BC/QP = CA/PR = 1/2 → △ABC ~ △RQP (SSS). Therefore ∠P = ∠C = 180° − 80° − 60° = 40°.',
                'options' => [
                    ['40°', true],
                    ['60°', false],
                    ['80°', false],
                    ['50°', false],
                ],
            ],
            [
                'name' => '[Board S1] In △ODC ~ △OBA (Ex 6.3, Q2), if ∠BOC = 125° and ∠CDO = 70°, then ∠DOC equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'DOB is a straight line, so ∠DOC + ∠BOC = 180° → ∠DOC = 180° − 125° = 55°.',
                'options' => [
                    ['55°', true],
                    ['70°', false],
                    ['65°', false],
                    ['125°', false],
                ],
            ],
            [
                'name' => '[Board S1] Using the data from the previous question (∠DOC = 55° and ∠CDO = 70° in △ODC ~ △OBA), ∠OAB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠DCO = 180° − (70° + 55°) = 55°. Since △ODC ~ △OBA, ∠OAB = ∠OCD = 55°.',
                'options' => [
                    ['55°', true],
                    ['70°', false],
                    ['60°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S1] A vertical pole of length 6 m casts a shadow 4 m long and at the same time a tower casts a shadow 28 m long. The height of the tower is: (Ex 6.3, Q15)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By AA similarity of shadow triangles, height/28 = 6/4 → height = (6 × 28)/4 = 42 m.',
                'options' => [
                    ['42 m', true],
                    ['40 m', false],
                    ['36 m', false],
                    ['48 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Theorem 6.2 (Converse of BPT) states that if a line divides any two sides of a triangle in the same ratio, then the line is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 6.2: If a line divides any two sides of a triangle in the same ratio, then the line is parallel to the third side.',
                'options' => [
                    ['parallel to the third side', true],
                    ['perpendicular to the third side', false],
                    ['equal to the third side', false],
                    ['half of the third side', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): All congruent figures are similar, but similar figures need not be congruent. Reason (R): Congruent figures have the same shape and size, whereas similar figures only need the same shape.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 6.2).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): A square and a rectangle are always similar polygons. Reason (R): Every angle of both a square and a rectangle is 90°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Fig. 6.6: corresponding sides of a square and a rectangle are not in the same ratio). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] E and F are points on sides PQ and PR of △PQR such that PE = 3.9 cm, EQ = 3 cm, PF = 3.6 cm, and FR = 2.4 cm. Is EF ∥ QR? (Ex 6.2, Q2(i))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'PE/EQ = 3.9/3 = 1.3; PF/FR = 3.6/2.4 = 1.5. Since PE/EQ ≠ PF/FR, by converse of BPT, EF is NOT parallel to QR.',
                'options' => [
                    ['No, because 1.3 ≠ 1.5', true],
                    ['Yes, because both ratios exceed 1', false],
                    ['Yes, because PE/EQ = PF/FR = 1.5', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S1] In △PQR, PE = 4 cm, QE = 4.5 cm, PF = 8 cm, and RF = 9 cm. Check whether EF ∥ QR. (Ex 6.2, Q2(ii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'PE/QE = 4/4.5 = 8/9 and PF/RF = 8/9. Since PE/QE = PF/RF, EF ∥ QR by Theorem 6.2.',
                'options' => [
                    ['Yes, because both ratios equal 8/9', true],
                    ['No, because 4/4.5 ≠ 8/9', false],
                    ['Yes, because both ratios equal 9/8', false],
                    ['No, because sides are not equal', false],
                ],
            ],
            [
                'name' => '[Board S1] In △PQR, PQ = 1.28 cm, PR = 2.56 cm, PE = 0.18 cm, and PF = 0.36 cm. State whether EF ∥ QR. (Ex 6.2, Q2(iii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'PE/PQ = 0.18/1.28 = 9/64 and PF/PR = 0.36/2.56 = 9/64. Hence PE/EQ = PF/FR = 9/55, so EF ∥ QR.',
                'options' => [
                    ['Yes, because PE/PQ = PF/PR = 9/64', true],
                    ['No, because PE/PQ ≠ PF/PR', false],
                    ['Yes, because PE/PQ = 1/8', false],
                    ['No, because PQ ≠ PR', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 6.29 (Example 4), if PQ ∥ RS, which similarity criterion proves △POQ ~ △SOR?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'PQ ∥ RS gives alternate angles ∠P = ∠S and ∠Q = ∠R, plus vertically opposite ∠POQ = ∠SOR. Hence △POQ ~ △SOR by AAA (or AA) similarity.',
                'options' => [
                    ['AAA (or AA) similarity criterion', true],
                    ['SSS similarity criterion', false],
                    ['SAS similarity criterion', false],
                    ['RHS similarity criterion', false],
                ],
            ],
            [
                'name' => '[Board S1] In Example 6 (Fig. 6.31), OA · OB = OC · OD. Which similarity criterion proves △AOD ~ △COB?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'OA/OC = OD/OB and vertically opposite ∠AOD = ∠COB (included angle). Therefore △AOD ~ △COB by SAS similarity.',
                'options' => [
                    ['SAS similarity criterion', true],
                    ['AAA similarity criterion', false],
                    ['SSS similarity criterion', false],
                    ['RHS similarity criterion', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] In △ABC, if DE ∥ BC intersects AB and AC at D and E respectively (Example 1), then which corollary follows from Theorem 6.1?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From AD/DB = AE/EC, invert to DB/AD = EC/AE, add 1 to both sides → AB/AD = AC/AE, and invert again → AD/AB = AE/AC.',
                'options' => [
                    ['AD/AB = AE/AC', true],
                    ['AD/AC = AE/AB', false],
                    ['AD/DB = BC/DE', false],
                    ['AB/DB = AE/EC', false],
                ],
            ],
            [
                'name' => '[Board S1] In trapezium ABCD with AB ∥ DC, E and F lie on AD and BC such that EF ∥ AB (Example 2). Which relation holds?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Joining AC to meet EF at G gives AE/ED = AG/GC (in △ADC) and AG/GC = BF/FC (in △CAB). Hence AE/ED = BF/FC.',
                'options' => [
                    ['AE/ED = BF/FC', true],
                    ['AE/FC = BF/ED', false],
                    ['AE/AD = BF/FC', false],
                    ['AD/BC = AE/FC', false],
                ],
            ],
            [
                'name' => '[Board S1] In △PQR (Example 3), PS/SQ = PT/TR and ∠PST = ∠PRQ. What type of triangle is △PQR?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By Theorem 6.2, ST ∥ QR → ∠PST = ∠PQR (corresponding). Given ∠PST = ∠PRQ, we get ∠PQR = ∠PRQ → PQ = PR, so △PQR is isosceles.',
                'options' => [
                    ['Isosceles triangle (PQ = PR)', true],
                    ['Equilateral triangle', false],
                    ['Right-angled triangle', false],
                    ['Scalene triangle', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 6.18 (Ex 6.2, Q3), if LM ∥ CB and LN ∥ CD, then by applying BPT in △ABC and △ADC we conclude:',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In △ABC, AM/AB = AL/AC; in △ADC, AN/AD = AL/AC. Comparing both gives AM/AB = AN/AD.',
                'options' => [
                    ['AM/AB = AN/AD', true],
                    ['AM/AD = AN/AB', false],
                    ['MB/AB = AN/ND', false],
                    ['AL/AC = MB/ND', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 6.19 (Ex 6.2, Q4), DE ∥ AC and DF ∥ AE. Which proportion is proved using BPT?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In △ABC, DE ∥ AC → BD/DA = BE/EC. In △ABE, DF ∥ AE → BD/DA = BF/FE. Therefore BF/FE = BE/EC.',
                'options' => [
                    ['BF/FE = BE/EC', true],
                    ['BF/EC = BE/FE', false],
                    ['BD/DA = FE/EC', false],
                    ['BF/BC = BE/EC', false],
                ],
            ],
            [
                'name' => '[Board S1] In trapezium ABCD with AB ∥ DC, diagonals AC and BD intersect at O (Ex 6.2, Q9 & Ex 6.3, Q3). Which proportion holds?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '△OAB ~ △OCD by AA similarity (alternate angles), giving OA/OC = OB/OD, equivalently AO/BO = CO/DO.',
                'options' => [
                    ['AO/BO = CO/DO', true],
                    ['AO/DO = BO/CO', false],
                    ['AO/CO = DO/BO', false],
                    ['AO · OB = CO · OD', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] In Theorem 6.1 (BPT proof, Fig. 6.10), DE ∥ BC with DM ⊥ AC and EN ⊥ AB. Why is ar(BDE) = ar(DEC)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '△BDE and △DEC lie on the same base DE and between the same parallel lines BC and DE, so they have equal areas (Section 6.3).',
                'options' => [
                    ['Same base DE and between the same parallels BC and DE', true],
                    ['Both triangles are congruent by SSS', false],
                    ['Both triangles are equilateral', false],
                    ['They share the vertex A', false],
                ],
            ],
            [
                'name' => '[Board S1] In Example 8 (Fig. 6.33), CM and RN are medians of △ABC and △PQR with △ABC ~ △PQR. Which set of results holds?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB/PQ = 2AM/2PN = AM/PN = CA/RP with ∠A = ∠P → (i) △AMC ~ △PNR (SAS), (ii) CM/RN = AB/PQ, (iii) △CMB ~ △RNQ.',
                'options' => [
                    ['△AMC ~ △PNR, CM/RN = AB/PQ, and △CMB ~ △RNQ', true],
                    ['△AMC ≅ △PNR and CM = RN', false],
                    ['CM/RN = (AB/PQ)² only', false],
                    ['Only △AMC ~ △PNR holds', false],
                ],
            ],
            [
                'name' => '[Board S1] In Ex 6.3, Q13, D is a point on side BC of △ABC such that ∠ADC = ∠BAC. Which identity follows?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In △BAC and △ADC, ∠BAC = ∠ADC (given) and ∠C = ∠C (common) → △BAC ~ △ADC (AA). Hence CA/CD = CB/CA → CA² = CB · CD.',
                'options' => [
                    ['CA² = CB · CD', true],
                    ['CA² = CB · BD', false],
                    ['CB² = CA · CD', false],
                    ['CD² = CB · CA', false],
                ],
            ],
            [
                'name' => '[Board S1] In Ex 6.3, Q12, sides AB, BC and median AD of △ABC are proportional to PQ, QR and median PM of △PQR. Then:',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB/PQ = (2BD)/(2QM) = BD/QM = AD/PM → △ABD ~ △PQM (SSS) → ∠B = ∠Q. With AB/PQ = BC/QR, △ABC ~ △PQR by SAS.',
                'options' => [
                    ['△ABC ~ △PQR (via SSS then SAS)', true],
                    ['△ABC ≅ △PQR', false],
                    ['Only △ABD ~ △PQM can be proved', false],
                    ['△ABC ~ △PRQ', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Lamp-Post Shadow, Example 7): A girl of height 90 cm walks away from the base of a lamp-post at 1.2 m/s. The lamp is 3.6 m above the ground. Find: (i) distance walked in 4 seconds, (ii) similarity criterion used, and (iii) length of her shadow after 4 seconds.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) BD = 1.2 × 4 = 4.8 m. (ii) △ABE ~ △CDE by AA (90° and common ∠E). (iii) (4.8 + x)/x = 3.6/0.9 = 4 → 4.8 = 3x → x = 1.6 m.',
                'options' => [
                    ['(i) 4.8 m, (ii) AA similarity, (iii) 1.6 m', true],
                    ['(i) 4.8 m, (ii) SSS similarity, (iii) 1.6 m', false],
                    ['(i) 4.8 m, (ii) AA similarity, (iii) 1.2 m', false],
                    ['(i) 3.6 m, (ii) AA similarity, (iii) 1.6 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Photograph Enlargement, Section 6.2): A photographer prints a 35 mm film photograph onto larger prints of width 45 mm and 55 mm. Find: (i) enlargement ratio for the 45 mm print, (ii) whether angles between corresponding segments change, and (iii) whether the prints are similar.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Enlargement ratio = 35 : 45 (i.e., 7 : 9, multiplied by 45/35). (ii) Angles remain unchanged. (iii) Yes, all three prints are similar.',
                'options' => [
                    ['(i) 35 : 45 (7 : 9), (ii) Angles stay equal, (iii) Yes, similar', true],
                    ['(i) 35 : 45 (7 : 9), (ii) Angles scale by 9/7, (iii) Yes, similar', false],
                    ['(i) 45 : 35, (ii) Angles stay equal, (iii) No, not similar', false],
                    ['(i) 35 : 55, (ii) Angles stay equal, (iii) Congruent', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Cardboard Shadow Activity 1, Fig. 6.4): A lighted bulb at O casts an enlarged shadow A′B′C′D′ of a cardboard quadrilateral ABCD on a table parallel to it. If AB = 1.5 cm, BC = 2.5 cm, CD = 2.4 cm, DA = 2.1 cm, and the scale factor is 2 : 1 (shadow : cardboard), find: (i) A′B′, (ii) B′C′, and (iii) whether ∠A = ∠A′.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Since A′B′C′D′ ~ ABCD with ratio 2 : 1: (i) A′B′ = 2 × 1.5 = 3.0 cm. (ii) B′C′ = 2 × 2.5 = 5.0 cm. (iii) Yes, ∠A = ∠A′ (corresponding angles of similar polygons).',
                'options' => [
                    ['(i) 3.0 cm, (ii) 5.0 cm, (iii) Yes, ∠A = ∠A′', true],
                    ['(i) 3.0 cm, (ii) 4.2 cm, (iii) Yes, ∠A = ∠A′', false],
                    ['(i) 0.75 cm, (ii) 1.25 cm, (iii) Yes, ∠A = ∠A′', false],
                    ['(i) 3.0 cm, (ii) 5.0 cm, (iii) No, ∠A′ = 2∠A', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Triangles, Board Set-1', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
