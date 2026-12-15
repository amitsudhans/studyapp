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

class Class10MathsChapter6TrianglesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 6: Triangles.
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
                'name' => '[Board S2] Which symbol is used to denote "is similar to"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.4 introduces ~ for "is similar to" and ≅ for "is congruent to".',
                'options' => [
                    ['~', true],
                    ['≅', false],
                    ['∥', false],
                    ['⊥', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following pairs of figures are ALWAYS non-similar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A circle and a square do not have the same shape, so they can never be similar (Section 6.2).',
                'options' => [
                    ['A circle and a square', true],
                    ['Two circles of different radii', false],
                    ['Two squares of different sides', false],
                    ['Two equilateral triangles', false],
                ],
            ],
            [
                'name' => '[Board S2] In Activity 4 (Fig. 6.23), △ABC has BC = 3 cm, ∠B = 60°, ∠C = 40°, and △DEF has EF = 5 cm, ∠E = 60°, ∠F = 40°. What is the ratio AB/DE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By AAA similarity, AB/DE = BC/EF = 3/5 = 0.6.',
                'options' => [
                    ['0.6 (3/5)', true],
                    ['1.67 (5/3)', false],
                    ['0.5 (1/2)', false],
                    ['0.75 (3/4)', false],
                ],
            ],
            [
                'name' => '[Board S2] In Activity 5 (Fig. 6.25), AB = 3, BC = 6, CA = 8 and DE = 4.5, EF = 9, FD = 12. The ratio AB/DE = BC/EF = CA/FD equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4.5 = 6/9 = 8/12 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['3/2', false],
                    ['1/2', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S2] In △ABC, if D and E are mid-points of AB and AC respectively, then DE is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By converse of BPT (Ex 6.2, Q8), the line joining the mid-points of two sides is parallel to the third side.',
                'options' => [
                    ['parallel to BC', true],
                    ['perpendicular to BC', false],
                    ['equal to BC', false],
                    ['twice BC', false],
                ],
            ],
            [
                'name' => '[Board S2] In △ABC, DE ∥ BC. If AD = 3 cm, DB = 5 cm, and AC = 5.6 cm, then AE equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/AB = AE/AC → 3/8 = AE/5.6 → AE = (3 × 5.6)/8 = 2.1 cm.',
                'options' => [
                    ['2.1 cm', true],
                    ['3.5 cm', false],
                    ['2.8 cm', false],
                    ['1.8 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q1(iii), △LMP has LM = 2.7, MP = 2, PL = 3 and △DEF has DE = 4, EF = 5, DF = 6. Are they similar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 1/2 and 3/6 = 1/2, but 2.7/5 = 0.54 ≠ 1/2. Hence they are NOT similar.',
                'options' => [
                    ['No, because 2.7/5 ≠ 1/2', true],
                    ['Yes, by SSS similarity', false],
                    ['Yes, by SAS similarity', false],
                    ['Yes, by AA similarity', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q1(iv), △MNL has MN = 2.5, ML = 5, ∠M = 70° and △PQR has PQ = 5, QR = 10, ∠Q = 70°. Which holds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'MN/QP = 2.5/5 = 1/2, ML/QR = 5/10 = 1/2, and included ∠M = ∠Q = 70°. So △MNL ~ △QPR by SAS.',
                'options' => [
                    ['△MNL ~ △QPR (SAS)', true],
                    ['△MNL ~ △PQR (SAS)', false],
                    ['△MNL ~ △PRQ (SSS)', false],
                    ['Not similar', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q1(v), △ABC has AB = 2.5, BC = 3, ∠A = 80° and △DEF has EF = 6, DF = 5, ∠F = 80°. Are they similar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sides AB and BC do not include ∠A (∠B is included between AB and BC). So SAS cannot be applied; they are NOT guaranteed similar.',
                'options' => [
                    ['No, because ∠A is not the included angle between AB and BC', true],
                    ['Yes, by SAS similarity', false],
                    ['Yes, by SSS similarity', false],
                    ['Yes, by AA similarity', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q1(vi), △DEF has ∠D = 70°, ∠E = 80° and △PQR has ∠Q = 80°, ∠R = 30°. Which holds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠F = 180° − 70° − 80° = 30° and ∠P = 180° − 80° − 30° = 70°. So △DEF ~ △PQR by AAA (or AA).',
                'options' => [
                    ['△DEF ~ △PQR (AA/AAA)', true],
                    ['△DEF ~ △QPR (AA/AAA)', false],
                    ['△DEF ~ △RQP (AA/AAA)', false],
                    ['Not similar', false],
                ],
            ],
            [
                'name' => '[Board S2] According to "A Note to the Reader" (Section 6.5), if in two right triangles, hypotenuse and one side of one triangle are proportional to those of the other, they are similar by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.5 note defines this as the RHS Similarity Criterion.',
                'options' => [
                    ['RHS Similarity Criterion', true],
                    ['SAS Similarity Criterion', false],
                    ['SSS Similarity Criterion', false],
                    ['ASA Similarity Criterion', false],
                ],
            ],
            [
                'name' => '[Board S2] If △ABC ~ △DEF with ∠A = 47° and ∠E = 83°, then ∠C equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠B = ∠E = 83°. So ∠C = 180° − (47° + 83°) = 180° − 130° = 50°.',
                'options' => [
                    ['50°', true],
                    ['47°', false],
                    ['83°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S2] If △ABC ~ △PQR with AB = 4 cm, PQ = 10 cm, and BC = 6 cm, then QR is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB/PQ = BC/QR → 4/10 = 6/QR → QR = 60/4 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['12 cm', false],
                    ['10 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] In △ABC, DE ∥ BC with AD = x, DB = x − 2, AE = x + 2, and EC = x − 1. The value of x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x/(x − 2) = (x + 2)/(x − 1) → x² − x = x² − 4 → x = 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] Two photographs of the same person taken at age 10 and age 40 of the same size are: (Section 6.2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'They are of the same size but not the same shape, so they are NOT similar.',
                'options' => [
                    ['not similar', true],
                    ['similar', false],
                    ['congruent', false],
                    ['both similar and congruent', false],
                ],
            ],
            [
                'name' => '[Board S2] If polygon P₁ ~ polygon P₂ and polygon P₂ ~ polygon P₃, then: (Remark, Section 6.2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Similarity is transitive: P₁ ~ P₃.',
                'options' => [
                    ['P₁ ~ P₃', true],
                    ['P₁ ≅ P₃', false],
                    ['P₁ and P₃ are never similar', false],
                    ['Only angles are equal', false],
                ],
            ],
            [
                'name' => '[Board S2] For checking similarity of two triangles (unlike general polygons), it is NOT necessary to check both equal angles and proportional sides because: (Remark, Section 6.4)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorems 6.3 and 6.4, for triangles one condition implies the other.',
                'options' => [
                    ['one condition implies the other for triangles', true],
                    ['triangles have only 2 angles', false],
                    ['all triangles are congruent', false],
                    ['sides are always equal', false],
                ],
            ],
            [
                'name' => '[Board S2] If △ABC ~ △DEF with perimeter of △ABC = 30 cm, perimeter of △DEF = 45 cm, and AB = 8 cm, then DE equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ratio of perimeters = ratio of corresponding sides → 30/45 = 8/DE → 2/3 = 8/DE → DE = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['15 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): All equilateral triangles are similar. Reason (R): Every equilateral triangle has all three angles equal to 60°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A by AAA similarity.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): Two isosceles triangles are always similar. Reason (R): The base angles of an isosceles triangle are equal.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (e.g. vertex angles can be 40° and 80°). R is true.',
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
                'name' => '[Board S2] In Fig. 6.20 (Ex 6.2, Q5), DE ∥ OQ and DF ∥ OR. What conclusion follows from converse of BPT?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'In △POQ, PE/EQ = PD/DO. In △POR, PF/FR = PD/DO. Hence PE/EQ = PF/FR → EF ∥ QR (Theorem 6.2).',
                'options' => [
                    ['EF ∥ QR', true],
                    ['EF ⊥ QR', false],
                    ['EF = QR', false],
                    ['PQ = PR', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.21 (Ex 6.2, Q6), A, B, C lie on OP, OQ, OR such that AB ∥ PQ and AC ∥ PR. Then:',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'In △OPQ, OA/AP = OB/BQ. In △OPR, OA/AP = OC/CR. Hence OB/BQ = OC/CR → BC ∥ QR (Theorem 6.2).',
                'options' => [
                    ['BC ∥ QR', true],
                    ['BC = QR', false],
                    ['AB = AC', false],
                    ['PQ = PR', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q5, S and T lie on sides PR and QR of △PQR such that ∠P = ∠RTS. By which criterion is △RPQ ~ △RTS?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠P = ∠RTS (given) and ∠R = ∠R (common angle) → △RPQ ~ △RTS by AA similarity criterion.',
                'options' => [
                    ['AA similarity criterion', true],
                    ['SSS similarity criterion', false],
                    ['SAS similarity criterion', false],
                    ['RHS similarity criterion', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.37 (Ex 6.3, Q6), if △ABE ≅ △ACD, which similarity relation holds?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '△ABE ≅ △ACD gives AB = AC and AE = AD. Dividing gives AD/AB = AE/AC with common included ∠A → △ADE ~ △ABC by SAS similarity.',
                'options' => [
                    ['△ADE ~ △ABC (SAS)', true],
                    ['△ADE ~ △ACB (SSS)', false],
                    ['△ADE ≅ △ABC', false],
                    ['△ABD ~ △ACE', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.2, Q10, diagonals of quadrilateral ABCD intersect at O with AO/BO = CO/DO. Therefore ABCD is a:',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Drawing OE ∥ AB through O to meet AD at E gives AE/ED = BO/OD = AO/OC → OE ∥ DC → AB ∥ DC. Hence ABCD is a trapezium.',
                'options' => [
                    ['trapezium', true],
                    ['rectangle', false],
                    ['rhombus', false],
                    ['square', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] In Fig. 6.36 (Ex 6.3, Q4), QR/QS = QT/PR and ∠1 = ∠2. Which similarity statement is proved?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠1 = ∠2 implies PQ = PR (sides opposite equal angles). Replacing PR with PQ gives QR/QS = QT/PQ with included ∠Q common → △PQS ~ △TQR (SAS).',
                'options' => [
                    ['△PQS ~ △TQR (SAS)', true],
                    ['△PQS ~ △TRQ (SSS)', false],
                    ['△PQS ≅ △TQR', false],
                    ['△PQR ~ △TQS (AA)', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q8, E is a point on side AD produced of parallelogram ABCD, and BE intersects CD at F. Then:',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠A = ∠C (opposite angles of parallelogram) and ∠AEB = ∠CBF (alternate angles, AE ∥ BC). Thus △ABE ~ △CFB by AA.',
                'options' => [
                    ['△ABE ~ △CFB (AA)', true],
                    ['△ABE ~ △CBF (SSS)', false],
                    ['△ABE ≅ △CFB', false],
                    ['△ABF ~ △CEB', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.39 (Ex 6.3, Q9), △ABC and △AMP are right-angled at B and M respectively (with common ∠A). Which pair of results is true?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠B = ∠M = 90° and ∠A is common → △ABC ~ △AMP (AA). Hence CA/PA = BC/MP.',
                'options' => [
                    ['△ABC ~ △AMP and CA/PA = BC/MP', true],
                    ['△ABC ~ △APM and CA/PA = BC/MP', false],
                    ['△ABC ≅ △AMP and CA = PA', false],
                    ['CA/MP = BC/PA', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.40 (Ex 6.3, Q11), E lies on CB produced of isosceles △ABC (AB = AC). If AD ⊥ BC and EF ⊥ AC, then:',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = AC → ∠B = ∠C. Also ∠ADB = ∠EFC = 90°. Therefore △ABD ~ △ECF by AA similarity.',
                'options' => [
                    ['△ABD ~ △ECF (AA)', true],
                    ['△ABD ~ △EFC (SAS)', false],
                    ['△ABD ≅ △ECF', false],
                    ['△ABC ~ △EFC', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q16, AD and PM are medians of △ABC and △PQR respectively, where △ABC ~ △PQR. Which ratio holds?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB/PQ = BC/QR = (2BD)/(2QM) = BD/QM and ∠B = ∠Q → △ABD ~ △PQM (SAS) → AB/PQ = AD/PM.',
                'options' => [
                    ['AB/PQ = AD/PM', true],
                    ['AB/PQ = (AD/PM)²', false],
                    ['AB/AD = PQ/QR', false],
                    ['AD/PM = (AB/BC)', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.2, Q7, using BPT (Theorem 6.1), a line drawn through the mid-point of one side of a triangle parallel to another side:',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If AD = DB, then AD/DB = 1. By BPT, AE/EC = AD/DB = 1 → AE = EC, so it bisects the third side.',
                'options' => [
                    ['bisects the third side', true],
                    ['equals the third side', false],
                    ['is perpendicular to the third side', false],
                    ['divides the third side in ratio 2 : 1', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] In Fig. 6.38 (Ex 6.3, Q7), altitudes AD and CE of △ABC intersect at P. Which similarity pair is NOT directly listed in Ex 6.3, Q7?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Ex 6.3, Q7 proves (i) △AEP ~ △CDP, (ii) △ABD ~ △CBE, (iii) △AEP ~ △ADB, (iv) △PDC ~ △BEC. All four use AA similarity.',
                'options' => [
                    ['△AEP ~ △BEC', true],
                    ['△AEP ~ △CDP', false],
                    ['△ABD ~ △CBE', false],
                    ['△PDC ~ △BEC', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q10, CD and GH are bisectors of ∠ACB and ∠EGF of similar triangles △ABC ~ △FEG. Which of the following holds?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '∠C = ∠G → half-angles are equal. By AA similarity, △DCB ~ △HGE and △DCA ~ △HGF, giving CD/GH = AC/FG.',
                'options' => [
                    ['CD/GH = AC/FG, △DCB ~ △HGE, and △DCA ~ △HGF', true],
                    ['CD/GH = AB/FG only', false],
                    ['△DCB ≅ △HGE', false],
                    ['Only △DCA ~ △HGF holds', false],
                ],
            ],
            [
                'name' => '[Board S2] In Theorem 6.3 (AAA proof, Fig. 6.24), given ∠A = ∠D, ∠B = ∠E, ∠C = ∠F, we cut DP = AB and DQ = AC and join PQ. The first step shows:',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By SAS congruence (DP = AB, ∠A = ∠D, DQ = AC), △ABC ≅ △DPQ. Hence ∠B = ∠P = ∠E → PQ ∥ EF → DP/PE = DQ/QF.',
                'options' => [
                    ['△ABC ≅ △DPQ (SAS), so PQ ∥ EF', true],
                    ['△ABC ~ △DPQ (SSS)', false],
                    ['△DPQ ≅ △DEF', false],
                    ['PQ ⊥ EF', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex 6.3, Q14, sides AB, AC and median AD of △ABC are proportional to PQ, PR and median PM of △PQR. How do we prove △ABC ~ △PQR?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Extend AD to E (AD = DE) and PM to N (PM = MN) to form parallelograms ABEC and PQNR. Then △ABE ~ △PQN (SSS) → ∠1 = ∠2; similarly ∠3 = ∠4 → ∠A = ∠P → △ABC ~ △PQR (SAS).',
                'options' => [
                    ['Extend AD and PM to double their lengths, use SSS then SAS', true],
                    ['Directly apply RHS similarity', false],
                    ['Apply BPT on BC and QR', false],
                    ['Use congruence of △ABC and △PQR', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Pole & Tower Shadow, Ex 6.3, Q15): A 6 m vertical pole casts a 4 m shadow. At the same time, a nearby tower casts a 28 m shadow and a flagpole casts a 10 m shadow. Find: (i) height of the tower, (ii) height of the flagpole.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Ratio height : shadow = 6 : 4 = 3 : 2. (i) Tower = (3/2) × 28 = 42 m. (ii) Flagpole = (3/2) × 10 = 15 m.',
                'options' => [
                    ['(i) 42 m, (ii) 15 m', true],
                    ['(i) 42 m, (ii) 18 m', false],
                    ['(i) 36 m, (ii) 15 m', false],
                    ['(i) 40 m, (ii) 16 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Activity 2 — Dividing a Line, Fig. 6.9): On arm AX of ∠XAY, 5 equal segments AP = PQ = QD = DR = RB are marked. Through D, a line parallel to BC meets AY at E. Find: (i) AD/DB, (ii) AE/EC, and (iii) theorem used.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'AD = 3 units and DB = 2 units → (i) AD/DB = 3/2. Since DE ∥ BC, by BPT (Theorem 6.1), (ii) AE/EC = 3/2.',
                'options' => [
                    ['(i) 3/2, (ii) 3/2, (iii) BPT (Theorem 6.1)', true],
                    ['(i) 2/3, (ii) 2/3, (iii) BPT (Theorem 6.1)', false],
                    ['(i) 3/5, (ii) 2/5, (iii) SSS similarity', false],
                    ['(i) 3/2, (ii) 3/5, (iii) SAS similarity', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Activity 3 — Equal Divisions, Fig. 6.11): On rays AX and AY, 5 equal parts are marked: AB₁..B₄B and AC₁..C₄C. Segments B₁C₁, B₂C₂, B₃C₃, B₄C₄ are joined. Find the values of: (i) AB₁/B₁B, (ii) AB₂/B₂B, and (iii) AB₄/B₄B.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'With 5 equal parts: (i) AB₁/B₁B = 1/4. (ii) AB₂/B₂B = 2/3. (iii) AB₄/B₄B = 4/1 = 4.',
                'options' => [
                    ['(i) 1/4, (ii) 2/3, (iii) 4/1', true],
                    ['(i) 1/5, (ii) 2/5, (iii) 4/5', false],
                    ['(i) 1/4, (ii) 3/2, (iii) 4/1', false],
                    ['(i) 4/1, (ii) 2/3, (iii) 1/4', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Triangles, Board Set-2', $questionsData);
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
