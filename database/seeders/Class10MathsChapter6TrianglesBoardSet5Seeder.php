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

class Class10MathsChapter6TrianglesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 6: Triangles.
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
                'name' => '[Board S5] Two figures having the same shape and the same size are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.1: Same shape AND same size means congruent.',
                'options' => [
                    ['congruent figures', true],
                    ['similar figures only', false],
                    ['equiangular figures', false],
                    ['proportional figures', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, DE ∥ BC with AD = 2.5 cm, DB = 5 cm, and AE = 2 cm. What is EC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2.5/5 = 2/EC → 1/2 = 2/EC → EC = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['3 cm', false],
                    ['5 cm', false],
                    ['3.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If △ABC ~ △PQR, ∠A = 42°, and ∠C = 68°, then ∠Q equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '∠Q = ∠B = 180° − (42° + 68°) = 70°.',
                'options' => [
                    ['70°', true],
                    ['68°', false],
                    ['42°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S5] If two triangles have AB/PQ = BC/QR = AC/PR = 1, then the two triangles are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Scale factor 1 means corresponding sides are equal, so the triangles are congruent (and similar).',
                'options' => [
                    ['both congruent and similar', true],
                    ['similar but not congruent', false],
                    ['neither congruent nor similar', false],
                    ['right-angled', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, DE ∥ BC with AD = 3 cm, AB = 9 cm, and DE = 4 cm. Find BC.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'DE/BC = AD/AB → 4/BC = 3/9 = 1/3 → BC = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['9 cm', false],
                    ['10 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A 10 m tall vertical flagstaff casts an 8 m shadow. At the same time, a building casts a 20 m shadow. The height of the building is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'H/20 = 10/8 = 5/4 → H = 25 m.',
                'options' => [
                    ['25 m', true],
                    ['24 m', false],
                    ['20 m', false],
                    ['30 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Which theorem is used to prove that if a line divides two sides of a triangle in the same ratio, it is parallel to the third side?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 6.2 (Converse of Basic Proportionality Theorem).',
                'options' => [
                    ['Theorem 6.2 (Converse of BPT)', true],
                    ['Theorem 6.1 (BPT)', false],
                    ['Theorem 6.3 (AAA)', false],
                    ['Theorem 6.4 (SSS)', false],
                ],
            ],
            [
                'name' => '[Board S5] In △LMN, XY ∥ MN with LX = 3 cm, XM = 6 cm, and LN = 12 cm. Then LY equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LX/LM = 3/9 = 1/3 → LY/12 = 1/3 → LY = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If △ABC ~ △DEF with perimeter of △ABC = 25 cm, perimeter of △DEF = 35 cm, and AB = 5 cm, then DE equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25/35 = 5/DE → 5/7 = 5/DE → DE = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, if ∠B = 90° and BD ⊥ AC, then BD² equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since △ABD ~ △BCD, BD/AD = CD/BD → BD² = AD · CD.',
                'options' => [
                    ['AD · CD', true],
                    ['AB · BC', false],
                    ['AD · AC', false],
                    ['CD · AC', false],
                ],
            ],
            [
                'name' => '[Board S5] In a trapezium ABCD with AB ∥ DC, diagonals AC and BD intersect at O. If AO = 4 cm, CO = 6 cm, and BO = 5 cm, then DO equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AO/CO = BO/DO → 4/6 = 5/DO → DO = 30/4 = 7.5 cm.',
                'options' => [
                    ['7.5 cm', true],
                    ['6.5 cm', false],
                    ['7 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If in △ABC and △DEF, AB/DE = BC/EF = CA/FD, then ∠A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By SSS similarity (Theorem 6.4), △ABC ~ △DEF, so ∠A = ∠D.',
                'options' => [
                    ['∠D', true],
                    ['∠E', false],
                    ['∠F', false],
                    ['180° − ∠D', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, D and E are points on AB and AC with AD = 1.5 cm, DB = 4.5 cm, AE = 2 cm, EC = 6 cm. Then AD/DB equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1.5/4.5 = 1/3 (and AE/EC = 2/6 = 1/3, so DE ∥ BC).',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] A square and a rhombus have equal side lengths. Are they similar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, because corresponding angles are not equal (a square has 90° angles; a non-square rhombus does not).',
                'options' => [
                    ['No, corresponding angles are not equal', true],
                    ['Yes, sides are in ratio 1 : 1', false],
                    ['Yes, both are parallelograms', false],
                    ['Yes, diagonals bisect each other', false],
                ],
            ],
            [
                'name' => '[Board S5] If △PQR ~ △XYZ with PQ = 6 cm, XY = 9 cm, and YZ = 12 cm, then QR equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6/9 = QR/12 → 2/3 = QR/12 → QR = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['9 cm', false],
                    ['10 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, the line joining the mid-points D and E of sides AB and AC has length 6.5 cm. What is BC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'DE ∥ BC and AD/AB = 1/2 → DE/BC = 1/2 → BC = 2 × 6.5 = 13 cm.',
                'options' => [
                    ['13 cm', true],
                    ['12 cm', false],
                    ['14 cm', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The ratio of two corresponding sides in two equiangular triangles is always the same. Who stated this important truth? (Section 6.3)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.3 attributes this truth to the Greek mathematician Thales (640–546 B.C.).',
                'options' => [
                    ['Thales', true],
                    ['Pythagoras', false],
                    ['Euclid', false],
                    ['Archimedes', false],
                ],
            ],
            [
                'name' => '[Board S5] If two right triangles have hypotenuse and one side proportional (RHS similarity criterion), then the two triangles are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.5 ("A Note to the Reader"): they are similar.',
                'options' => [
                    ['similar', true],
                    ['always congruent', false],
                    ['equilateral', false],
                    ['non-similar', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In △ABC, if D and E are mid-points of AB and AC, then △ADE ~ △ABC. Reason (R): DE ∥ BC and AD/AB = AE/AC = 1/2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A by AA or SAS similarity.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): In a right triangle, the perpendicular from the right-angle vertex to the hypotenuse divides it into two congruent triangles. Reason (R): Each smaller triangle is similar to the original right triangle.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (they are similar, not necessarily congruent unless the triangle is isosceles). R is true.',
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
                'name' => '[Board S5] In △ABC, DE ∥ BC. If AD = 5 cm, DB = 7.5 cm, and AC = 15 cm, find AE.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AB = 12.5 cm. AD/AB = 5/12.5 = 2/5 → AE/15 = 2/5 → AE = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['5 cm', false],
                    ['7.5 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether △ABC (sides 5, 12, 13) and △DEF (sides 10, 24, 26) are similar, and find the scale factor.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5/10 = 12/24 = 13/26 = 1/2. Yes, similar by SSS with scale factor 1 : 2.',
                'options' => [
                    ['Yes, similar by SSS with scale factor 1 : 2', true],
                    ['No, not similar', false],
                    ['Yes, congruent', false],
                    ['Yes, similar with scale factor 1 : 3', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, ∠A = 80° and ∠B = 45°. If △ABC ~ △DEF, find ∠F.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '∠F = ∠C = 180° − (80° + 45°) = 55°.',
                'options' => [
                    ['55°', true],
                    ['45°', false],
                    ['80°', false],
                    ['65°', false],
                ],
            ],
            [
                'name' => '[Board S5] A vertical stick 12 m long casts a shadow 8 m long. At the same time, a tower casts a shadow 40 m long. Find the height of the tower.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'H/40 = 12/8 = 3/2 → H = 60 m.',
                'options' => [
                    ['60 m', true],
                    ['50 m', false],
                    ['48 m', false],
                    ['64 m', false],
                ],
            ],
            [
                'name' => '[Board S5] In △PQR, S and T lie on PQ and PR with PS = 3 cm, SQ = 2 cm, PT = 6 cm, TR = 4 cm. State whether ST ∥ QR.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'PS/SQ = 3/2 and PT/TR = 6/4 = 3/2. Yes, ST ∥ QR by Theorem 6.2.',
                'options' => [
                    ['Yes, because PS/SQ = PT/TR = 3/2', true],
                    ['No, because ratios differ', false],
                    ['Yes, because both ratios equal 2/3', false],
                    ['Cannot be determined', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] In △ABC, DE ∥ BC with AD = 2x, DB = 4x, AE = x + 3, and EC = 3x + 2. Find x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AD/DB = 2x/4x = 1/2 → (x + 3)/(3x + 2) = 1/2 → 2x + 6 = 3x + 2 → x = 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, D and E are points on AB and AC such that DE ∥ BC. If AD = 6 cm, DB = 9 cm, and BC = 15 cm, find DE.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = 15 cm. DE/15 = 6/15 → DE = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['5 cm', false],
                    ['9 cm', false],
                    ['7.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Two similar triangles have corresponding altitudes 6 cm and 10 cm. If one side of the first triangle is 9 cm, find the corresponding side of the second triangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6/10 = 9/s → 3/5 = 9/s → s = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In △PQR, ∠Q = 90° and QS ⊥ PR. If PS = 2 cm and SR = 8 cm, find QS.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'QS² = PS × SR = 2 × 8 = 16 → QS = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['5 cm', false],
                    ['3 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In a parallelogram ABCD, E is a point on AD produced and BE intersects CD at F. If AB = 8 cm, AE = 12 cm, and CF = 4 cm, find BC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By Ex 6.3, Q8, △ABE ~ △CFB → AB/CF = AE/BC → 8/4 = 12/BC → 2 = 12/BC → BC = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['8 cm', false],
                    ['5 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC and △PQR, △ABC ~ △PQR, AD and PM are medians. If AB = 14 cm, PQ = 21 cm, and AD = 8 cm, find PM.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By Ex 6.3, Q16, AD/PM = AB/PQ → 8/PM = 14/21 = 2/3 → PM = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['14 cm', false],
                    ['16 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A ladder 10 m long reaches a window 8 m above the ground. Find the distance of the foot of the ladder from the base of the wall.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By Pythagoras theorem: d = √(10² − 8²) = √(100 − 64) = √36 = 6 m.',
                'options' => [
                    ['6 m', true],
                    ['7 m', false],
                    ['5 m', false],
                    ['8 m', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, D is a point on BC such that ∠ADC = ∠BAC. If CA = 10 cm and CD = 5 cm, find CB and BD.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By Ex 6.3, Q13, CA² = CB · CD → 100 = 5CB → CB = 20 cm. BD = CB − CD = 20 − 5 = 15 cm.',
                'options' => [
                    ['CB = 20 cm, BD = 15 cm', true],
                    ['CB = 15 cm, BD = 10 cm', false],
                    ['CB = 20 cm, BD = 12 cm', false],
                    ['CB = 25 cm, BD = 20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In △ABC, DE ∥ BC. If AD = 6 cm, DB = 4 cm, and the perimeter of △ADE is 18 cm, find the perimeter of △ABC.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '△ADE ~ △ABC with AD/AB = 6/10 = 3/5. Perimeter(△ABC) = 18 × (5/3) = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['28 cm', false],
                    ['32 cm', false],
                    ['24 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In trapezium ABCD with AB ∥ DC, diagonals AC and BD intersect at O. If AB = 3CD and OC = 5 cm, find AC.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '△OAB ~ △OCD → AO/OC = AB/CD = 3 → AO = 3 × 5 = 15 cm. Therefore AC = AO + OC = 15 + 5 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['15 cm', false],
                    ['18 cm', false],
                    ['25 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Sun & Shadows): At 10 a.m., a 1.5 m tall student casts a 1.2 m shadow. At the same instant, a school flagpole casts a 7.2 m shadow and a nearby water tank casts a 12 m shadow. Find: (i) height of flagpole, (ii) height of water tank.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Ratio height : shadow = 1.5 : 1.2 = 5 : 4. (i) Flagpole = (5/4) × 7.2 = 9 m. (ii) Water tank = (5/4) × 12 = 15 m.',
                'options' => [
                    ['(i) 9 m, (ii) 15 m', true],
                    ['(i) 8 m, (ii) 15 m', false],
                    ['(i) 9 m, (ii) 14 m', false],
                    ['(i) 10 m, (ii) 16 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Bridge Support Cable): A right-angled support bracket ABC has ∠B = 90°, AB = 9 m, and BC = 12 m. A vertical strut DE is placed parallel to AB with EC = 8 m. Find: (i) length of AC, (ii) length of DE.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AC = √(9² + 12²) = 15 m. (ii) △CDE ~ △CAB → DE/AB = EC/BC → DE/9 = 8/12 = 2/3 → DE = 6 m.',
                'options' => [
                    ['(i) 15 m, (ii) 6 m', true],
                    ['(i) 15 m, (ii) 5 m', false],
                    ['(i) 14 m, (ii) 6 m', false],
                    ['(i) 15 m, (ii) 4.5 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Blueprint Scaling): An architect enlarges a triangular plot drawing with sides 6 cm, 8 cm, and 10 cm using a scale factor of 500 (1 cm = 5 m). Find: (i) longest actual side, (ii) perimeter of the actual plot.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Sides in metres: 30 m, 40 m, 50 m. (i) Longest side = 50 m. (ii) Perimeter = 30 + 40 + 50 = 120 m.',
                'options' => [
                    ['(i) 50 m, (ii) 120 m', true],
                    ['(i) 50 m, (ii) 100 m', false],
                    ['(i) 40 m, (ii) 120 m', false],
                    ['(i) 60 m, (ii) 140 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Triangles, Board Set-5', $questionsData);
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
