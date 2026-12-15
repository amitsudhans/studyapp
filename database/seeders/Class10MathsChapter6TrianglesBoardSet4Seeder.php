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

class Class10MathsChapter6TrianglesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 6: Triangles.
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
                'name' => '[Board S4] In △ABC, DE ∥ BC. If AD = 3 cm, DB = 6 cm, and AE = 2.5 cm, then AC equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/DB = AE/EC → 3/6 = 2.5/EC → EC = 5 cm. Therefore AC = 2.5 + 5 = 7.5 cm.',
                'options' => [
                    ['7.5 cm', true],
                    ['5 cm', false],
                    ['6 cm', false],
                    ['8.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following pairs of triangles are ALWAYS similar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Any two equilateral triangles have all angles 60°, so they are always similar.',
                'options' => [
                    ['Any two equilateral triangles', true],
                    ['Any two right triangles', false],
                    ['Any two isosceles triangles', false],
                    ['Any two acute triangles', false],
                ],
            ],
            [
                'name' => '[Board S4] In △PQR, ST ∥ QR with PS = 2 cm, SQ = 3 cm, and PR = 10 cm. What is PT?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'PS/PQ = PT/PR → 2/5 = PT/10 → PT = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['6 cm', false],
                    ['5 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If △ABC ~ △QRP, AB = 6 cm, BC = 8 cm, AC = 10 cm, and QR = 9 cm, then RP equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB/QR = BC/RP → 6/9 = 8/RP → 2/3 = 8/RP → RP = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['15 cm', false],
                    ['10 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC and △DEF, ∠B = ∠E, ∠F = ∠C, and AB = 3DE. Then the two triangles are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By AA similarity they are similar, and since AB = 3DE ≠ DE, they are NOT congruent.',
                'options' => [
                    ['similar but not congruent', true],
                    ['congruent and similar', false],
                    ['neither similar nor congruent', false],
                    ['congruent but not similar', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, D is on AB and E is on AC with DE ∥ BC. If AD = 1 cm, AB = 4 cm, and BC = 12 cm, then DE equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '△ADE ~ △ABC → DE/BC = AD/AB → DE/12 = 1/4 → DE = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['4 cm', false],
                    ['2.5 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] The lengths of the diagonals of a rhombus are 16 cm and 12 cm. Then the length of each side is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diagonals bisect at right angles: side = √(8² + 6²) = √100 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['14 cm', false],
                    ['8 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, DE ∥ BC such that AD/DB = 2/3. Then the ratio DE : BC is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/AB = 2/(2 + 3) = 2/5. Since △ADE ~ △ABC, DE : BC = 2 : 5.',
                'options' => [
                    ['2 : 5', true],
                    ['2 : 3', false],
                    ['3 : 5', false],
                    ['4 : 25', false],
                ],
            ],
            [
                'name' => '[Board S4] If △ABC ~ △DEF with angle bisectors AX and DY, then AX/DY equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ratio of corresponding angle bisectors equals the ratio of corresponding sides: AB/DE.',
                'options' => [
                    ['AB/DE', true],
                    ['(AB/DE)²', false],
                    ['AB/EF', false],
                    ['DE/AB', false],
                ],
            ],
            [
                'name' => '[Board S4] In △PQR, ∠Q = 90°. If QM ⊥ PR, PM = 4 cm, and MR = 16 cm, then QM equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '△PQM ~ △QRM → QM² = PM × MR = 4 × 16 = 64 → QM = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['10 cm', false],
                    ['6 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two triangles are similar if their corresponding sides are proportional. This is known as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 6.4 defines this as the SSS (Side–Side–Side) similarity criterion.',
                'options' => [
                    ['SSS similarity criterion', true],
                    ['SAS similarity criterion', false],
                    ['AAA similarity criterion', false],
                    ['RHS similarity criterion', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, if ∠A = 65° and ∠B = 55°, and in △PQR, ∠P = 65° and ∠R = 60°, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠C = 180° − 65° − 55° = 60° = ∠R, and ∠A = ∠P = 65°. So △ABC ~ △PQR by AA similarity.',
                'options' => [
                    ['△ABC ~ △PQR', true],
                    ['△ABC ~ △PRQ', false],
                    ['△ABC ~ △QPR', false],
                    ['Not similar', false],
                ],
            ],
            [
                'name' => '[Board S4] A vertical stick 1.8 m long casts a shadow 45 cm long on the ground. At the same time, a tower casts a shadow 15 m long. The height of the tower is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 cm = 0.45 m. H/15 = 1.8/0.45 = 4 → H = 60 m.',
                'options' => [
                    ['60 m', true],
                    ['50 m', false],
                    ['45 m', false],
                    ['54 m', false],
                ],
            ],
            [
                'name' => '[Board S4] If △ABC ~ △PQR, AB = 5 cm, PQ = 10 cm, and BC = 7 cm, then QR is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB/PQ = BC/QR → 5/10 = 7/QR → QR = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['12 cm', false],
                    ['15 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 6.5 (Section 6.2), quadrilaterals ABCD and PQRS have equal angles (105°, 100°, 70°, 85°) and sides (1.5, 2.5, 2.4, 2.1) vs (3.0, 5.0, 4.8, 4.2). The scale factor ABCD : PQRS is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1.5/3.0 = 2.5/5.0 = 2.4/4.8 = 2.1/4.2 = 1/2 (i.e., 1 : 2).',
                'options' => [
                    ['1 : 2', true],
                    ['2 : 1', false],
                    ['1 : 3', false],
                    ['2 : 3', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, if a line DE intersects AB and AC such that AD/AB = AE/AC, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AD/AB = AE/AC implies AD/DB = AE/EC, so DE ∥ BC by Theorem 6.2.',
                'options' => [
                    ['DE ∥ BC', true],
                    ['DE ⊥ BC', false],
                    ['AD = AE', false],
                    ['DE = BC', false],
                ],
            ],
            [
                'name' => '[Board S4] If the corresponding sides of two similar triangles are in the ratio 4 : 9, then the ratio of their perimeters is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter ratio equals corresponding side ratio: 4 : 9.',
                'options' => [
                    ['4 : 9', true],
                    ['16 : 81', false],
                    ['2 : 3', false],
                    ['9 : 4', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, DE ∥ BC. If AD = 2.4 cm, AE = 3.2 cm, EC = 4.8 cm, then DB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2.4/DB = 3.2/4.8 = 2/3 → DB = (2.4 × 3)/2 = 3.6 cm.',
                'options' => [
                    ['3.6 cm', true],
                    ['3.2 cm', false],
                    ['4.0 cm', false],
                    ['2.8 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Two similar triangles are always congruent. Reason (R): In similar triangles, corresponding angles are equal and corresponding sides are in the same ratio.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (similar triangles need not have the same size). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): In △ABC and △DEF, if ∠A = ∠D and AB/DE = AC/DF, then △ABC ~ △DEF. Reason (R): This follows from the SAS similarity criterion (Theorem 6.5).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A.',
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
                'name' => '[Board S4] In △ABC, DE ∥ BC with AD = 3 cm, DB = 4 cm, and BC = 14 cm. Find DE.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AB = 3 + 4 = 7 cm. DE/BC = AD/AB → DE/14 = 3/7 → DE = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['7 cm', false],
                    ['8 cm', false],
                    ['5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, D and E lie on AB and AC with AB = 12 cm, AD = 4 cm, AC = 15 cm, and AE = 5 cm. Is DE ∥ BC?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AD/AB = 4/12 = 1/3 and AE/AC = 5/15 = 1/3. So DE ∥ BC by converse of BPT.',
                'options' => [
                    ['Yes, because AD/AB = AE/AC = 1/3', true],
                    ['No, because ratios differ', false],
                    ['Yes, because ratios equal 1/4', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S4] In △PQR, ∠P = 70° and ∠Q = 50°. If △PQR ~ △XYZ, find ∠Z.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠R = 180° − (70° + 50°) = 60°. Since △PQR ~ △XYZ, ∠Z = ∠R = 60°.',
                'options' => [
                    ['60°', true],
                    ['70°', false],
                    ['50°', false],
                    ['80°', false],
                ],
            ],
            [
                'name' => '[Board S4] A girl of height 1.2 m stands 4.5 m away from a lamp-post of height 3.6 m. Find the length of her shadow.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(4.5 + x)/x = 3.6/1.2 = 3 → 4.5 + x = 3x → 2x = 4.5 → x = 2.25 m.',
                'options' => [
                    ['2.25 m', true],
                    ['1.5 m', false],
                    ['2.0 m', false],
                    ['2.5 m', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC and △DEF, AB = 4 cm, BC = 6 cm, CA = 8 cm, DE = 6 cm, EF = 9 cm, FD = 12 cm. Find the scale factor AB/DE.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/6 = 6/9 = 8/12 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['3/2', false],
                    ['1/2', false],
                    ['3/4', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] In △ABC, DE ∥ BC with AD = x + 1, DB = x + 5, AE = x − 1, and EC = x + 1. Find x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x + 1)² = (x − 1)(x + 5) → x² + 2x + 1 = x² + 4x − 5 → 2x = 6 → x = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] In a trapezium ABCD, AB ∥ DC and AB = 12 cm, DC = 4 cm. Diagonals intersect at O. If AO = 9 cm, find OC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '△OAB ~ △OCD → AO/OC = AB/DC → 9/OC = 12/4 = 3 → OC = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['4 cm', false],
                    ['2 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Two similar triangles have perimeters 40 cm and 60 cm. If one side of the smaller triangle is 10 cm, find the corresponding side of the larger triangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '40/60 = 10/s → 2/3 = 10/s → s = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, D is a point on BC such that ∠ADC = ∠BAC. If CB = 16 cm and CD = 9 cm, find CA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By Ex 6.3, Q13, CA² = CB · CD = 16 × 9 = 144 → CA = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['14 cm', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, ∠A = 90° and AD ⊥ BC. If BD = 9 cm and CD = 16 cm, find AB.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'BC = 9 + 16 = 25 cm. △ABD ~ △CBA → AB² = BD × BC = 9 × 25 = 225 → AB = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['12 cm', false],
                    ['20 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Using the same right triangle (BD = 9 cm, CD = 16 cm, BC = 25 cm, AD ⊥ BC), find AC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AC² = CD × BC = 16 × 25 = 400 → AC = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['15 cm', false],
                    ['12 cm', false],
                    ['16 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] In Theorem 6.5 (SAS similarity proof, Fig. 6.28), given AB/DE = AC/DF < 1 and ∠A = ∠D, we cut DP = AB and DQ = AC and join PQ. What follows first?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'DP = AB, ∠A = ∠D, DQ = AC → △ABC ≅ △DPQ (SAS). Then DP/DE = DQ/DF → PQ ∥ EF (converse of BPT) → ∠P = ∠E, ∠Q = ∠F → △ABC ~ △DEF.',
                'options' => [
                    ['△ABC ≅ △DPQ (SAS) and PQ ∥ EF', true],
                    ['△ABC ~ △DPQ (SSS) and PQ ⊥ EF', false],
                    ['△DPQ ≅ △DEF (ASA)', false],
                    ['AB = EF and AC = DE', false],
                ],
            ],
            [
                'name' => '[Board S4] A tree breaks at a height of 5 m from the ground and its top touches the ground at a distance of 12 m from its base. Find the original height of the tree.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Broken part = √(5² + 12²) = √169 = 13 m. Original height = 5 + 13 = 18 m.',
                'options' => [
                    ['18 m', true],
                    ['17 m', false],
                    ['13 m', false],
                    ['20 m', false],
                ],
            ],
            [
                'name' => '[Board S4] In △ABC, AB = 8 cm, AC = 12 cm, and BC = 10 cm. If DE ∥ BC with AD = 2 cm, find AE + DE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Scale factor AD/AB = 2/8 = 1/4. AE = (1/4)(12) = 3 cm; DE = (1/4)(10) = 2.5 cm. AE + DE = 3 + 2.5 = 5.5 cm.',
                'options' => [
                    ['5.5 cm', true],
                    ['5.0 cm', false],
                    ['6.0 cm', false],
                    ['4.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] In trapezium ABCD with AB ∥ DC, E and F are mid-points of non-parallel sides AD and BC respectively. If AB = 10 cm and DC = 16 cm, find EF.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Join AC to meet EF at G. In △ADC, EG = DC/2 = 8 cm; in △CBA, GF = AB/2 = 5 cm. Therefore EF = 8 + 5 = 13 cm.',
                'options' => [
                    ['13 cm', true],
                    ['12 cm', false],
                    ['14 cm', false],
                    ['11 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Lamp-Post Walk): A man of height 1.8 m walks away from a 5.4 m high lamp-post at 1.5 m/s. After 6 seconds, find: (i) distance from the lamp-post, (ii) length of his shadow.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) d = 1.5 × 6 = 9 m. (ii) (9 + x)/x = 5.4/1.8 = 3 → 9 + x = 3x → 2x = 9 → x = 4.5 m.',
                'options' => [
                    ['(i) 9 m, (ii) 4.5 m', true],
                    ['(i) 9 m, (ii) 3.0 m', false],
                    ['(i) 8 m, (ii) 4.0 m', false],
                    ['(i) 9 m, (ii) 5.0 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Triangular Garden Divider): A triangular garden ABC has a walking path DE parallel to BC with AD = 12 m, DB = 18 m, and AE = 16 m. Find: (i) length of EC, (ii) total length of AC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By BPT: 12/18 = 16/EC → 2/3 = 16/EC → (i) EC = 24 m. (ii) AC = 16 + 24 = 40 m.',
                'options' => [
                    ['(i) 24 m, (ii) 40 m', true],
                    ['(i) 20 m, (ii) 36 m', false],
                    ['(i) 24 m, (ii) 38 m', false],
                    ['(i) 22 m, (ii) 38 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Scale Model of a Building): A model of a rectangular building is made with scale factor 1 : 50. The model height is 30 cm and base width is 24 cm. Find: (i) actual building height, (ii) actual base width.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 30 × 50 = 1500 cm = 15 m. (ii) 24 × 50 = 1200 cm = 12 m.',
                'options' => [
                    ['(i) 15 m, (ii) 12 m', true],
                    ['(i) 15 m, (ii) 10 m', false],
                    ['(i) 12 m, (ii) 15 m', false],
                    ['(i) 18 m, (ii) 12 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Triangles, Board Set-4', $questionsData);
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
