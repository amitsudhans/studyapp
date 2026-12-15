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

class Class10MathsChapter8TrigonometryBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 8: Introduction to Trigonometry.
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
                'name' => 'Chapter 8: Introduction to Trigonometry',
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
                'name' => '[Board S1] In a right triangle ABC right-angled at B, sin A equals: (Section 8.2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin A = (side opposite to ∠A) / hypotenuse = BC/AC.',
                'options' => [
                    ['BC/AC', true],
                    ['AB/AC', false],
                    ['BC/AB', false],
                    ['AC/BC', false],
                ],
            ],
            [
                'name' => '[Board S1] The word "trigonometry" is derived from Greek words meaning: (Section 8.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tri (three) + gon (sides) + metron (measure).',
                'options' => [
                    ['three-sides measure', true],
                    ['three-angles sum', false],
                    ['triangle area', false],
                    ['circle measure', false],
                ],
            ],
            [
                'name' => '[Board S1] Which Indian mathematician first used the term "ardha-jya" (later shortened to jya/jiva) in Aryabhatiyam (A.D. 500)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.2 credits Aryabhata (C.E. 476–550).',
                'options' => [
                    ['Aryabhata', true],
                    ['Brahmagupta', false],
                    ['Bhaskara II', false],
                    ['Sridharacharya', false],
                ],
            ],
            [
                'name' => '[Board S1] From Table 8.1, the value of sin 30° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin 30° = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['√3/2', false],
                    ['1/√2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] From Table 8.1, the value of cos 60° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cos 60° = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['√3/2', false],
                    ['0', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] From Table 8.1, the value of tan 45° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan 45° = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['√3', false],
                    ['1/√3', false],
                ],
            ],
            [
                'name' => '[Board S1] From Table 8.1, which ratio is NOT defined at 90°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan 90° = sin 90°/cos 90° = 1/0 (not defined); sec 90° is also not defined.',
                'options' => [
                    ['tan 90°', true],
                    ['sin 90°', false],
                    ['cos 90°', false],
                    ['cot 90°', false],
                ],
            ],
            [
                'name' => '[Board S1] 2 tan 30° / (1 + tan² 30°) equals: (Ex 8.2, Q2(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => '[2/√3] / [1 + 1/3] = (2/√3) × (3/4) = √3/2 = sin 60°.',
                'options' => [
                    ['sin 60°', true],
                    ['cos 60°', false],
                    ['tan 60°', false],
                    ['sin 30°', false],
                ],
            ],
            [
                'name' => '[Board S1] (1 − tan² 45°) / (1 + tan² 45°) equals: (Ex 8.2, Q2(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1 − 1) / (1 + 1) = 0/2 = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['tan 90°', false],
                    ['sin 45°', false],
                ],
            ],
            [
                'name' => '[Board S1] sin 2A = 2 sin A is true when A equals: (Ex 8.2, Q2(iii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For A = 0°: sin 0° = 0 = 2 sin 0°. For 30°, 45°, 60° it fails.',
                'options' => [
                    ['0°', true],
                    ['30°', false],
                    ['45°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S1] 2 tan 30° / (1 − tan² 30°) equals: (Ex 8.2, Q2(iv))',
                'description' => $secA,
                'marks' => 1,
                'solution' => '[2/√3] / [1 − 1/3] = (2/√3) × (3/2) = √3 = tan 60°.',
                'options' => [
                    ['tan 60°', true],
                    ['cos 60°', false],
                    ['sin 60°', false],
                    ['sin 30°', false],
                ],
            ],
            [
                'name' => '[Board S1] 9 sec² A − 9 tan² A equals: (Ex 8.3, Q3(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9(sec² A − tan² A) = 9(1) = 9.',
                'options' => [
                    ['9', true],
                    ['1', false],
                    ['8', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] (1 + tan θ + sec θ)(1 + cot θ − cosec θ) equals: (Ex 8.3, Q3(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Converting to sin θ, cos θ: [(sin θ + cos θ + 1)(sin θ + cos θ − 1)] / (sin θ cos θ) = [(sin θ + cos θ)² − 1] / (sin θ cos θ) = 2 sin θ cos θ / (sin θ cos θ) = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['1', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S1] (sec A + tan A)(1 − sin A) equals: (Ex 8.3, Q3(iii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => '[(1 + sin A)/cos A](1 − sin A) = (1 − sin² A)/cos A = cos² A/cos A = cos A.',
                'options' => [
                    ['cos A', true],
                    ['sec A', false],
                    ['sin A', false],
                    ['cosec A', false],
                ],
            ],
            [
                'name' => '[Board S1] (1 + tan² A) / (1 + cot² A) equals: (Ex 8.3, Q3(iv))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sec² A / cosec² A = (1/cos² A) / (1/sin² A) = sin² A / cos² A = tan² A.',
                'options' => [
                    ['tan² A', true],
                    ['sec² A', false],
                    ['cot² A', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S1] The fundamental trigonometric identity cos² A + sin² A = 1 holds for all A such that:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.4: valid for 0° ≤ A ≤ 90°.',
                'options' => [
                    ['0° ≤ A ≤ 90°', true],
                    ['0° < A < 90° only', false],
                    ['0° ≤ A < 90° only', false],
                    ['0° < A ≤ 90° only', false],
                ],
            ],
            [
                'name' => '[Board S1] The identity 1 + tan² A = sec² A is valid for:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan A and sec A are not defined at A = 90°, so 0° ≤ A < 90°.',
                'options' => [
                    ['0° ≤ A < 90°', true],
                    ['0° ≤ A ≤ 90°', false],
                    ['0° < A ≤ 90°', false],
                    ['A = 90° only', false],
                ],
            ],
            [
                'name' => '[Board S1] As angle A increases from 0° to 90°, sin A increases from ________ to ________, and cos A decreases from ________ to ________.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Remark after Table 8.1: sin A increases from 0 to 1 and cos A decreases from 1 to 0.',
                'options' => [
                    ['0 to 1; 1 to 0', true],
                    ['1 to 0; 0 to 1', false],
                    ['0 to ∞; 1 to 0', false],
                    ['0 to 1; 0 to 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The value of sin A or cos A never exceeds 1 for an acute angle A. Reason (R): The hypotenuse is always the longest side in a right-angled triangle.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 8.2 Remark).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): sin A is the product of "sin" and A. Reason (R): "sin A" is an abbreviation for "the sine of the angle A".',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Remark, Section 8.2: "sin" separated from A has no meaning). R is true.',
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
                'name' => '[Board S1] Given tan A = 4/3 (Example 1), find sin A and cos A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Opposite = 4k, adjacent = 3k → hypotenuse = 5k. Thus sin A = 4/5 and cos A = 3/5.',
                'options' => [
                    ['sin A = 4/5, cos A = 3/5', true],
                    ['sin A = 3/5, cos A = 4/5', false],
                    ['sin A = 4/3, cos A = 3/4', false],
                    ['sin A = 5/4, cos A = 5/3', false],
                ],
            ],
            [
                'name' => '[Board S1] In △ABC right-angled at B, AB = 24 cm and BC = 7 cm (Ex 8.1, Q1). Determine sin A and cos A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AC = √(24² + 7²) = √625 = 25 cm. sin A = BC/AC = 7/25, cos A = AB/AC = 24/25.',
                'options' => [
                    ['sin A = 7/25, cos A = 24/25', true],
                    ['sin A = 24/25, cos A = 7/25', false],
                    ['sin A = 7/24, cos A = 24/7', false],
                    ['sin A = 7/25, cos A = 7/24', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 8.13 (Ex 8.1, Q2), △PQR is right-angled at Q with PQ = 12 cm and PR = 13 cm. Find tan P − cot R.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'QR = √(13² − 12²) = 5 cm. tan P = 5/12 and cot R = 5/12 → tan P − cot R = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['5/12', false],
                    ['10/12', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate sin 60° cos 30° + sin 30° cos 60°. (Ex 8.2, Q1(i))',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(√3/2)(√3/2) + (1/2)(1/2) = 3/4 + 1/4 = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['1/2', false],
                    ['√3/2', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate 2 tan² 45° + cos² 30° − sin² 60°. (Ex 8.2, Q1(ii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2(1)² + (√3/2)² − (√3/2)² = 2 + 3/4 − 3/4 = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['0', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] If sin A = 3/4 (Ex 8.1, Q3), calculate cos A and tan A.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Opposite = 3k, hypotenuse = 4k → adjacent = √(16 − 9)k = √7 k. So cos A = √7/4 and tan A = 3/√7.',
                'options' => [
                    ['cos A = √7/4, tan A = 3/√7', true],
                    ['cos A = 4/√7, tan A = √7/3', false],
                    ['cos A = √7/4, tan A = 3/4', false],
                    ['cos A = 3/4, tan A = 4/3', false],
                ],
            ],
            [
                'name' => '[Board S1] Given 15 cot A = 8 (Ex 8.1, Q4), find sin A and sec A.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'cot A = 8/15 → adj = 8k, opp = 15k, hyp = √(64 + 225)k = 17k. sin A = 15/17 and sec A = 17/8.',
                'options' => [
                    ['sin A = 15/17, sec A = 17/8', true],
                    ['sin A = 8/17, sec A = 17/15', false],
                    ['sin A = 15/17, sec A = 8/17', false],
                    ['sin A = 17/15, sec A = 17/8', false],
                ],
            ],
            [
                'name' => '[Board S1] Consider △ACB right-angled at C with AB = 29, BC = 21, ∠ABC = θ (Example 3). Find cos² θ − sin² θ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AC = √(29² − 21²) = √400 = 20. cos² θ − sin² θ = (21/29)² − (20/29)² = (441 − 400)/841 = 41/841.',
                'options' => [
                    ['41/841', true],
                    ['1', false],
                    ['841/41', false],
                    ['21/29', false],
                ],
            ],
            [
                'name' => '[Board S1] If sin(A − B) = 1/2 and cos(A + B) = 1/2 with 0° < A + B ≤ 90° and A > B (Example 8), find A and B.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A − B = 30° and A + B = 60°. Solving gives A = 45° and B = 15°.',
                'options' => [
                    ['A = 45°, B = 15°', true],
                    ['A = 60°, B = 30°', false],
                    ['A = 30°, B = 15°', false],
                    ['A = 45°, B = 30°', false],
                ],
            ],
            [
                'name' => '[Board S1] If tan(A + B) = √3 and tan(A − B) = 1/√3 with 0° < A + B ≤ 90° and A > B (Ex 8.2, Q3), find A and B.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A + B = 60° and A − B = 30°. Solving gives A = 45° and B = 15°.',
                'options' => [
                    ['A = 45°, B = 15°', true],
                    ['A = 60°, B = 0°', false],
                    ['A = 50°, B = 10°', false],
                    ['A = 40°, B = 20°', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate (5 cos² 60° + 4 sec² 30° − tan² 45°) / (sin² 30° + cos² 30°). (Ex 8.2, Q1(v))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Denominator = 1. Numerator = 5(1/4) + 4(4/3) − 1 = 5/4 + 16/3 − 1 = (15 + 64 − 12)/12 = 67/12.',
                'options' => [
                    ['67/12', true],
                    ['67/4', false],
                    ['15/4', false],
                    ['55/12', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] In △OPQ right-angled at P, OP = 7 cm and OQ − PQ = 1 cm (Example 5). Determine sin Q and cos Q.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1 + PQ)² = 49 + PQ² → 1 + 2PQ = 49 → PQ = 24 cm, OQ = 25 cm. sin Q = 7/25 and cos Q = 24/25.',
                'options' => [
                    ['sin Q = 7/25, cos Q = 24/25', true],
                    ['sin Q = 24/25, cos Q = 7/25', false],
                    ['sin Q = 7/24, cos Q = 24/25', false],
                    ['sin Q = 7/25, cos Q = 24/7', false],
                ],
            ],
            [
                'name' => '[Board S1] In △PQR right-angled at Q, PR + QR = 25 cm and PQ = 5 cm (Ex 8.1, Q10). Determine sin P, cos P, and tan P.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(25 − QR)² = 25 + QR² → 625 − 50QR = 25 → QR = 12 cm, PR = 13 cm. sin P = 12/13, cos P = 5/13, tan P = 12/5.',
                'options' => [
                    ['sin P = 12/13, cos P = 5/13, tan P = 12/5', true],
                    ['sin P = 5/13, cos P = 12/13, tan P = 5/12', false],
                    ['sin P = 12/13, cos P = 5/13, tan P = 5/12', false],
                    ['sin P = 12/5, cos P = 5/13, tan P = 12/13', false],
                ],
            ],
            [
                'name' => '[Board S1] If cot θ = 7/8 (Ex 8.1, Q7), evaluate [(1 + sin θ)(1 − sin θ)] / [(1 + cos θ)(1 − cos θ)] and cot² θ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1 − sin² θ)/(1 − cos² θ) = cos² θ/sin² θ = cot² θ = (7/8)² = 49/64.',
                'options' => [
                    ['Both equal 49/64', true],
                    ['Both equal 64/49', false],
                    ['7/8 and 49/64', false],
                    ['1 and 49/64', false],
                ],
            ],
            [
                'name' => '[Board S1] Express cos A, tan A, and sec A in terms of sin A (Example 9).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'cos A = √(1 − sin² A), tan A = sin A / √(1 − sin² A), sec A = 1 / √(1 − sin² A).',
                'options' => [
                    ['cos A = √(1−sin²A), tan A = sin A/√(1−sin²A), sec A = 1/√(1−sin²A)', true],
                    ['cos A = 1−sin A, tan A = sin A/(1−sin A), sec A = 1/(1−sin A)', false],
                    ['cos A = √(1+sin²A), tan A = sin A/√(1+sin²A), sec A = 1/√(1+sin²A)', false],
                    ['cos A = 1/√(1−sin²A), tan A = √(1−sin²A), sec A = sin A', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Example 6 — Right Triangle Sides): In △ABC right-angled at B, AB = 5 cm and ∠ACB = 30° (Fig. 8.19). Find: (i) BC, (ii) AC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) tan 30° = 5/BC → BC = 5√3 cm. (ii) sin 30° = 5/AC → AC = 10 cm.',
                'options' => [
                    ['(i) 5√3 cm, (ii) 10 cm', true],
                    ['(i) 5 cm, (ii) 10 cm', false],
                    ['(i) 10 cm, (ii) 5√3 cm', false],
                    ['(i) 5/√3 cm, (ii) 10 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Example 7 — Angles from Sides): In △PQR right-angled at Q, PQ = 3 cm and PR = 6 cm (Fig. 8.20). Find: (i) ∠PRQ, (ii) ∠QPR.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'sin R = PQ/PR = 3/6 = 1/2 → (i) ∠PRQ = 30°. (ii) ∠QPR = 90° − 30° = 60°.',
                'options' => [
                    ['(i) 30°, (ii) 60°', true],
                    ['(i) 60°, (ii) 30°', false],
                    ['(i) 45°, (ii) 45°', false],
                    ['(i) 30°, (ii) 45°', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Invariance of Trig Ratios, Fig. 8.6): In right △ABC (∠B = 90°), P lies on AC with PM ⊥ AB, and Q lies on AC extended with QN ⊥ AB extended. Compare sin A in △PAM, △CAB, and △QAN.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '△PAM ~ △CAB ~ △QAN by AA similarity, so MP/AP = BC/AC = NQ/AQ = sin A. Trigonometric ratios do NOT vary with side lengths if the angle stays the same.',
                'options' => [
                    ['Equal in all three triangles (depends only on ∠A)', true],
                    ['Largest in △QAN because AQ is longest', false],
                    ['Largest in △PAM because AP is shortest', false],
                    ['Different in all three triangles', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Trigonometry, Board Set-1', $questionsData);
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
