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

class Class10MathsChapter6TrianglesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 6: Triangles.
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
                'name' => '[Board S3] In △ABC, DE ∥ BC. If AD = 2 cm, DB = 4 cm, and AE = 3 cm, then EC equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/DB = AE/EC → 2/4 = 3/EC → EC = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['4.5 cm', false],
                    ['5 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, DE ∥ BC. If AD/DB = 3/5 and AC = 4.8 cm, then AE equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/AB = 3/8 → AE/4.8 = 3/8 → AE = 1.8 cm.',
                'options' => [
                    ['1.8 cm', true],
                    ['2.4 cm', false],
                    ['3.0 cm', false],
                    ['1.6 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is NOT a valid similarity criterion for two triangles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AAA, AA, SSS, SAS (and RHS for right triangles) are valid similarity criteria. SSA is not.',
                'options' => [
                    ['SSA', true],
                    ['AAA', false],
                    ['SSS', false],
                    ['SAS', false],
                ],
            ],
            [
                'name' => '[Board S3] If △ABC ~ △DFE, ∠A = 30°, ∠C = 50°, AB = 5 cm, AC = 8 cm, and DF = 7.5 cm, then DE equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB/DF = AC/DE → 5/7.5 = 8/DE → 2/3 = 8/DE → DE = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['15 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the same △ABC ~ △DFE with ∠A = 30° and ∠C = 50°, what is ∠F?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠B = 180° − 30° − 50° = 100°. Since B ↔ F, ∠F = 100°.',
                'options' => [
                    ['100°', true],
                    ['80°', false],
                    ['50°', false],
                    ['30°', false],
                ],
            ],
            [
                'name' => '[Board S3] If in △ABC and △DEF, AB/DE = BC/FD, then they will be similar when:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The included angle between AB and BC is ∠B; between DE and FD is ∠D. By SAS, ∠B = ∠D.',
                'options' => [
                    ['∠B = ∠D', true],
                    ['∠B = ∠E', false],
                    ['∠A = ∠D', false],
                    ['∠A = ∠F', false],
                ],
            ],
            [
                'name' => '[Board S3] A square of side 2.1 cm and a rhombus of side 4.2 cm (Fig. 6.7) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Corresponding sides are in ratio 1 : 2, but corresponding angles are NOT equal, so they are not similar.',
                'options' => [
                    ['not similar', true],
                    ['similar', false],
                    ['congruent', false],
                    ['equiangular', false],
                ],
            ],
            [
                'name' => '[Board S3] In a right-angled triangle △ABC right-angled at B, BD ⊥ AC. Then △ABD is similar to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠A is common and ∠ADB = ∠ABC = 90°, so △ABD ~ △ACB by AA similarity.',
                'options' => [
                    ['△ACB', true],
                    ['△BCD', false],
                    ['△ABC', false],
                    ['△CAB', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC right-angled at B with BD ⊥ AC, if AD = 4 cm and CD = 9 cm, then BD equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '△ABD ~ △BCD → BD² = AD × CD = 4 × 9 = 36 → BD = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['6.5 cm', false],
                    ['5 cm', false],
                    ['13 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If △ABC ~ △PQR, BC = 8 cm, QR = 12 cm, and the perimeter of △ABC is 24 cm, then the perimeter of △PQR is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter ratio = BC/QR = 8/12 = 2/3 → P(△PQR) = 24 × (3/2) = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['32 cm', false],
                    ['30 cm', false],
                    ['40 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, DE ∥ BC. If AD = 4 cm, DB = 6 cm, and DE = 5 cm, then BC equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '△ADE ~ △ABC → AD/AB = DE/BC → 4/10 = 5/BC → BC = 50/4 = 12.5 cm.',
                'options' => [
                    ['12.5 cm', true],
                    ['10 cm', false],
                    ['7.5 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the ratio of corresponding altitudes of two similar triangles whose corresponding sides are in the ratio 3 : 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Corresponding altitudes of similar triangles have the same ratio as corresponding sides: 3 : 5.',
                'options' => [
                    ['3 : 5', true],
                    ['9 : 25', false],
                    ['5 : 3', false],
                    ['√3 : √5', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, D and E are points on AB and AC such that AD = 2 cm, BD = 3 cm, AE = 3 cm, EC = 4.5 cm. Then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/DB = 2/3 and AE/EC = 3/4.5 = 2/3. By converse of BPT, DE ∥ BC.',
                'options' => [
                    ['DE ∥ BC', true],
                    ['DE ⊥ BC', false],
                    ['DE = BC/2', false],
                    ['DE is not parallel to BC', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 6.2 (Section 6.2), to decide whether quadrilaterals ABCD and PQRS are similar, we must verify:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For polygons with more than 3 sides, both equal corresponding angles AND proportional corresponding sides must be verified.',
                'options' => [
                    ['both equal corresponding angles and proportional sides', true],
                    ['only equal corresponding angles', false],
                    ['only proportional corresponding sides', false],
                    ['only equal diagonals', false],
                ],
            ],
            [
                'name' => '[Board S3] If two triangles have ∠A = ∠D and ∠B = ∠E, then by angle sum property ∠C = ∠F. Thus AAA reduces to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Remark after Theorem 6.3: AAA similarity criterion can be stated as the AA similarity criterion.',
                'options' => [
                    ['AA similarity criterion', true],
                    ['SAS similarity criterion', false],
                    ['SSS similarity criterion', false],
                    ['RHS similarity criterion', false],
                ],
            ],
            [
                'name' => '[Board S3] A 15 m high tower casts a shadow of 24 m. At the same time, a telephone pole casts a shadow of 16 m. The height of the pole is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h/16 = 15/24 = 5/8 → h = 10 m.',
                'options' => [
                    ['10 m', true],
                    ['12 m', false],
                    ['9 m', false],
                    ['8 m', false],
                ],
            ],
            [
                'name' => '[Board S3] If △ABC ~ △PQR, ∠A = 50°, ∠B = 70°, then ∠R equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠R = ∠C = 180° − (50° + 70°) = 60°.',
                'options' => [
                    ['60°', true],
                    ['50°', false],
                    ['70°', false],
                    ['80°', false],
                ],
            ],
            [
                'name' => '[Board S3] In a trapezium ABCD with AB ∥ DC, diagonals intersect at O. If OA = 3x − 1, OB = 2x + 1, OC = 5x − 3, OD = 6x − 5, then x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OA/OC = OB/OD → (3x−1)(6x−5) = (2x+1)(5x−3) → 18x² − 21x + 5 = 10x² − x − 3 → 8x² − 20x + 8 = 0 → 2x² − 5x + 2 = 0 → (2x−1)(x−2) = 0 → x = 2 (since x = 1/2 makes OD negative).',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): If a line divides two sides of a triangle in the same ratio, it is parallel to the third side. Reason (R): This is the converse of the Basic Proportionality Theorem (Theorem 6.2).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R correctly identifies the theorem.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): In △ABC with DE ∥ BC, AD/AB = DE/BC. Reason (R): △ADE ~ △ABC by AA similarity criterion.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R explains A since corresponding sides of similar triangles are proportional.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] In △ABC, DE ∥ BC with AD = 4x − 3, AE = 8x − 7, BD = 3x − 1, and CE = 5x − 3. Find the value of x.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(4x−3)(5x−3) = (8x−7)(3x−1) → 20x²−27x+9 = 24x²−29x+7 → 4x²−2x−2 = 0 → 2x²−x−1 = 0 → (2x+1)(x−1) = 0 → x = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, points D and E lie on sides AB and AC such that AD = 5.7 cm, DB = 9.5 cm, AE = 4.8 cm, and EC = 8 cm. Is DE ∥ BC?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AD/DB = 5.7/9.5 = 3/5 and AE/EC = 4.8/8 = 3/5. Hence DE ∥ BC by converse of BPT.',
                'options' => [
                    ['Yes, because both ratios equal 3/5', true],
                    ['No, because ratios differ', false],
                    ['Yes, because both ratios equal 2/5', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S3] If △ABC ~ △DEF with AB = 2x − 1, DE = 18, BC = 2x + 2, and EF = 24, find the value of x.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2x − 1)/18 = (2x + 2)/24 → (2x − 1)/3 = (2x + 2)/4 → 8x − 4 = 6x + 6 → 2x = 10 → x = 5.',
                'options' => [
                    ['x = 5', true],
                    ['x = 4', false],
                    ['x = 6', false],
                    ['x = 3', false],
                ],
            ],
            [
                'name' => '[Board S3] A boy 1.5 m tall stands 6 m from a lamp-post and casts a shadow of 2 m. Find the height of the lamp-post.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'By AA similarity: H/(6 + 2) = 1.5/2 → H = 8 × 0.75 = 6 m.',
                'options' => [
                    ['6 m', true],
                    ['5 m', false],
                    ['4.5 m', false],
                    ['7.5 m', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC and △PQR, AB/PQ = BC/QR = CA/RP = 2/5. If AC = 6 cm, find PR.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6/PR = 2/5 → PR = (6 × 5)/2 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['12 cm', false],
                    ['10 cm', false],
                    ['18 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] In △ABC, P and Q are points on AB and AC such that PQ ∥ BC. If AP = 6 cm, PB = 9 cm, and PQ = 8 cm, find BC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = 6 + 9 = 15 cm. △APQ ~ △ABC → AP/AB = PQ/BC → 6/15 = 8/BC → BC = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['18 cm', false],
                    ['12 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a right triangle △ABC right-angled at A, AD ⊥ BC. If AB = 6 cm and AC = 8 cm, find the length of BD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'BC = √(6² + 8²) = 10 cm. △ABD ~ △CBA → AB/BC = BD/AB → BD = AB²/BC = 36/10 = 3.6 cm.',
                'options' => [
                    ['3.6 cm', true],
                    ['6.4 cm', false],
                    ['4.8 cm', false],
                    ['5.0 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the same right triangle (AB = 6 cm, AC = 8 cm, BC = 10 cm, AD ⊥ BC), find AD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area = (1/2)(6)(8) = (1/2)(10)(AD) → AD = 48/10 = 4.8 cm.',
                'options' => [
                    ['4.8 cm', true],
                    ['3.6 cm', false],
                    ['6.4 cm', false],
                    ['5.2 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two similar triangles have corresponding sides 12 cm and 18 cm. If the median of the first triangle is 8 cm, find the corresponding median of the second triangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By Ex 6.3, Q16, ratio of medians = ratio of corresponding sides: 8/m = 12/18 = 2/3 → m = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['14 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, D and E are points on AB and AC such that ∠ADE = ∠C. If AD = 3 cm, AE = 4 cm, and BD = 5 cm, find CE.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠ADE = ∠C and ∠A is common → △ADE ~ △ACB (AA). So AD/AC = AE/AB → 3/AC = 4/8 = 1/2 → AC = 6 cm. CE = 6 − 4 = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['3 cm', false],
                    ['4 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In trapezium ABCD with AB ∥ DC, AB = 2CD. Diagonals AC and BD intersect at O. What is the ratio AO : OC?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '△OAB ~ △OCD (AA) → AO/OC = AB/CD = 2/1 = 2 : 1.',
                'options' => [
                    ['2 : 1', true],
                    ['1 : 2', false],
                    ['4 : 1', false],
                    ['1 : 1', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] In △ABC, DE ∥ BC with AD = x, DB = x + 3, AE = x + 1, and EC = x + 5. Find x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By BPT, x/(x + 3) = (x + 1)/(x + 5) → x² + 5x = x² + 4x + 3 → x = 3.',
                'options' => [
                    ['x = 3', true],
                    ['x = 2', false],
                    ['x = 4', false],
                    ['x = 5', false],
                ],
            ],
            [
                'name' => '[Board S3] Two poles of heights 6 m and 11 m stand vertically on a plane ground. If the distance between their feet is 12 m, find the distance between their tops.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Vertical difference = 11 − 6 = 5 m, horizontal distance = 12 m. Distance between tops = √(5² + 12²) = √169 = 13 m.',
                'options' => [
                    ['13 m', true],
                    ['14 m', false],
                    ['15 m', false],
                    ['12.5 m', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, sides AB = 12 cm, BC = 16 cm, AC = 20 cm. If DE ∥ BC meets AB at D and AC at E with AD = 9 cm, find the perimeter of △ADE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '△ADE ~ △ABC with scale factor AD/AB = 9/12 = 3/4. Perimeter of △ABC = 12 + 16 + 20 = 48 cm. Perimeter of △ADE = (3/4) × 48 = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['32 cm', false],
                    ['40 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In Theorem 6.4 (SSS similarity proof, Fig. 6.26), given AB/DE = BC/EF = CA/FD < 1, we cut DP = AB and DQ = AC. Why is △ABC ≅ △DPQ?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'DP/PE = DQ/QF gives PQ ∥ EF, so DP/DE = PQ/EF. Since DP/DE = BC/EF, we get BC = PQ. Together with AB = DP and AC = DQ, △ABC ≅ △DPQ by SSS congruence.',
                'options' => [
                    ['By SSS congruence (AB = DP, AC = DQ, BC = PQ)', true],
                    ['By SAS congruence', false],
                    ['By ASA congruence', false],
                    ['By RHS congruence', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Mountain Height — Indirect Measurement, Section 6.1): A surveyor uses a 2 m vertical stick whose shadow is 1.5 m long at the same time a distant cliff casts a 60 m shadow. Find: (i) height of the cliff, (ii) principle used.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h/60 = 2/1.5 = 4/3 → h = 80 m. (ii) Indirect measurement based on similarity of triangles (AA).',
                'options' => [
                    ['(i) 80 m, (ii) AA similarity of triangles', true],
                    ['(i) 90 m, (ii) AA similarity of triangles', false],
                    ['(i) 80 m, (ii) SSS similarity of triangles', false],
                    ['(i) 75 m, (ii) Congruence of triangles', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (School Map Scale Factor): A school blueprint is drawn to a scale factor of 1 : 200. A rectangular assembly hall measures 12 cm by 8 cm on the blueprint. Find: (i) actual length, (ii) actual width, and (iii) whether angles of the hall match the blueprint.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 × 200 = 2400 cm = 24 m. (ii) 8 × 200 = 1600 cm = 16 m. (iii) Yes, corresponding angles are equal (all 90°).',
                'options' => [
                    ['(i) 24 m, (ii) 16 m, (iii) Yes, all 90°', true],
                    ['(i) 24 m, (ii) 16 m, (iii) No, scaled by 200', false],
                    ['(i) 12 m, (ii) 8 m, (iii) Yes, all 90°', false],
                    ['(i) 20 m, (ii) 15 m, (iii) Yes, all 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Trapezium Roof Truss): A roof truss is a trapezium ABCD with AB ∥ DC and a horizontal brace EF ∥ AB connecting AD and BC. If AE = 3 m, ED = 4 m, and BF = 4.5 m, find: (i) FC, (ii) ratio AE/AD.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By Example 2 (BPT in trapezium), AE/ED = BF/FC → 3/4 = 4.5/FC → FC = 6 m. (ii) AE/AD = 3/(3 + 4) = 3/7.',
                'options' => [
                    ['(i) 6 m, (ii) 3/7', true],
                    ['(i) 6 m, (ii) 3/4', false],
                    ['(i) 5 m, (ii) 3/7', false],
                    ['(i) 4.5 m, (ii) 4/7', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Triangles, Board Set-3', $questionsData);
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
