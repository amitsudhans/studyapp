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

class Class10MathsChapter8TrigonometryBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 8: Introduction to Trigonometry.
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
                'name' => '[Board S2] From Table 8.1, the value of tan 60° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan 60° = √3.',
                'options' => [
                    ['√3', true],
                    ['1/√3', false],
                    ['1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] From Table 8.1, the value of cosec 30° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cosec 30° = 1/sin 30° = 2.',
                'options' => [
                    ['2', true],
                    ['1/2', false],
                    ['2/√3', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S2] From Table 8.1, the value of sec 45° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sec 45° = 1/cos 45° = √2.',
                'options' => [
                    ['√2', true],
                    ['1/√2', false],
                    ['2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following statements is TRUE? (Ex 8.1, Q11(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sec A ≥ 1 for acute angles, so sec A = 12/5 (= 2.4 ≥ 1) is possible.',
                'options' => [
                    ['sec A = 12/5 for some value of angle A', true],
                    ['sin θ = 4/3 for some angle θ', false],
                    ['cos A means cosecant of angle A', false],
                    ['tan A is always less than 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Who first used the abbreviated notation "sin"? (Section 8.2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.2 credits Edmund Gunter (1581–1626).',
                'options' => [
                    ['Edmund Gunter', true],
                    ['Sir Jonas Moore', false],
                    ['Aryabhata', false],
                    ['Euclid', false],
                ],
            ],
            [
                'name' => '[Board S2] Who first used the abbreviated notation "cos" in 1674? (Section 8.2)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.2 credits Sir Jonas Moore (1674).',
                'options' => [
                    ['Sir Jonas Moore', true],
                    ['Edmund Gunter', false],
                    ['Aryabhata', false],
                    ['Gauss', false],
                ],
            ],
            [
                'name' => '[Board S2] For what acute angle θ is sin θ = cos θ?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sin 45° = cos 45° = 1/√2.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S2] The identity cot² A + 1 = cosec² A holds for all A such that:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cosec A and cot A are not defined at A = 0°, so 0° < A ≤ 90°.',
                'options' => [
                    ['0° < A ≤ 90°', true],
                    ['0° ≤ A ≤ 90°', false],
                    ['0° ≤ A < 90°', false],
                    ['A = 0° only', false],
                ],
            ],
            [
                'name' => '[Board S2] If sin A = 1/3 (Section 8.2, Fig. 8.7), then cos A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB = √(9 − 1)k = 2√2 k → cos A = 2√2/3.',
                'options' => [
                    ['2√2/3', true],
                    ['2/3', false],
                    ['√2/3', false],
                    ['3/(2√2)', false],
                ],
            ],
            [
                'name' => '[Board S2] The reciprocal of sin A is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cosec A = 1/sin A (and ≠ sin⁻¹ A).',
                'options' => [
                    ['cosec A', true],
                    ['sec A', false],
                    ['cot A', false],
                    ['sin⁻¹ A', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is equal to tan A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan A = sin A / cos A.',
                'options' => [
                    ['sin A / cos A', true],
                    ['cos A / sin A', false],
                    ['1 / cos A', false],
                    ['1 / sin A', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of cot 0°? (Ex 8.2, Q4(v))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'cot 0° = 1/tan 0° = 1/0, which is not defined.',
                'options' => [
                    ['Not defined', true],
                    ['0', false],
                    ['1', false],
                    ['√3', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of sec 0°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sec 0° = 1/cos 0° = 1/1 = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['Not defined', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] If sin(A + B) = sin A + sin B is tested with A = 30° and B = 60°, then: (Ex 8.2, Q4(i))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LHS = sin 90° = 1; RHS = 1/2 + √3/2 ≠ 1. So sin(A + B) = sin A + sin B is FALSE.',
                'options' => [
                    ['LHS = 1 ≠ RHS = (1 + √3)/2, so false', true],
                    ['LHS = RHS = 1, so true', false],
                    ['LHS = RHS = √3/2, so true', false],
                    ['Both are undefined', false],
                ],
            ],
            [
                'name' => '[Board S2] In a right triangle ABC right-angled at B, what is cos C in terms of sides? (Fig. 8.5)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For ∠C, adjacent side is BC and hypotenuse is AC → cos C = BC/AC.',
                'options' => [
                    ['BC/AC', true],
                    ['AB/AC', false],
                    ['AB/BC', false],
                    ['AC/BC', false],
                ],
            ],
            [
                'name' => '[Board S2] If tan A = 1/√3, then sec A equals (Section 8.4):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'sec² A = 1 + 1/3 = 4/3 → sec A = 2/√3.',
                'options' => [
                    ['2/√3', true],
                    ['√3/2', false],
                    ['2', false],
                    ['√3', false],
                ],
            ],
            [
                'name' => '[Board S2] The value of sin² 30° + cos² 30° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)² + (√3/2)² = 1/4 + 3/4 = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['1/2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] For any acute angle A, the value of sec A is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.5 Summary point 5: sec A ≥ 1 for 0° ≤ A < 90°.',
                'options' => [
                    ['greater than or equal to 1', true],
                    ['less than 1', false],
                    ['between 0 and 1', false],
                    ['equal to 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): cosec A = (sin A)⁻¹ ≠ sin⁻¹ A. Reason (R): sin⁻¹ A denotes sine inverse A, which has a different meaning from the reciprocal of sin A.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 8.2 Note).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): The value of cos θ increases as θ increases from 0° to 90°. Reason (R): cos 0° = 1 and cos 90° = 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (cos θ decreases from 1 to 0, Ex 8.2, Q4(iii)). R is true.',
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
                'name' => '[Board S2] In △ABC right-angled at B, AB = 24 cm and BC = 7 cm (Ex 8.1, Q1(ii)). Determine sin C and cos C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AC = 25 cm. sin C = AB/AC = 24/25, cos C = BC/AC = 7/25.',
                'options' => [
                    ['sin C = 24/25, cos C = 7/25', true],
                    ['sin C = 7/25, cos C = 24/25', false],
                    ['sin C = 24/7, cos C = 7/24', false],
                    ['sin C = 24/25, cos C = 7/24', false],
                ],
            ],
            [
                'name' => '[Board S2] If sec θ = 13/12 (Ex 8.1, Q5), find sin θ and tan θ.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'adj = 12k, hyp = 13k → opp = 5k. sin θ = 5/13 and tan θ = 5/12.',
                'options' => [
                    ['sin θ = 5/13, tan θ = 5/12', true],
                    ['sin θ = 12/13, tan θ = 12/5', false],
                    ['sin θ = 5/12, tan θ = 5/13', false],
                    ['sin θ = 5/13, tan θ = 12/5', false],
                ],
            ],
            [
                'name' => '[Board S2] If tan A = 1 in right △ABC (Example 4), what is the value of 2 sin A cos A?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'tan A = 1 → sin A = cos A = 1/√2 → 2(1/√2)(1/√2) = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['1/2', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify sec A (1 − sin A)(sec A + tan A). (Example 10)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '[(1 − sin A)(1 + sin A)]/cos² A = (1 − sin² A)/cos² A = cos² A/cos² A = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['cos A', false],
                    ['sec A', false],
                ],
            ],
            [
                'name' => '[Board S2] Express sin A in terms of cot A. (Ex 8.3, Q1)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'cosec² A = 1 + cot² A → sin A = 1 / √(1 + cot² A).',
                'options' => [
                    ['1 / √(1 + cot² A)', true],
                    ['√(1 + cot² A)', false],
                    ['cot A / √(1 + cot² A)', false],
                    ['1 / √(1 − cot² A)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] If 3 cot A = 4 (Ex 8.1, Q8), find the values of (1 − tan² A)/(1 + tan² A) and cos² A − sin² A.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'tan A = 3/4, cos A = 4/5, sin A = 3/5. Both expressions equal (1 − 9/16)/(1 + 9/16) = 7/25 = 16/25 − 9/25.',
                'options' => [
                    ['Both equal 7/25 (yes, equal)', true],
                    ['7/25 and 9/25 (not equal)', false],
                    ['Both equal 9/25', false],
                    ['Both equal 16/25', false],
                ],
            ],
            [
                'name' => '[Board S2] In △ABC right-angled at B, if tan A = 1/√3 (Ex 8.1, Q9), find sin A cos C + cos A sin C and cos A cos C − sin A sin C.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '∠A = 30°, ∠C = 60°. (i) (1/2)(1/2) + (√3/2)(√3/2) = 1. (ii) (√3/2)(1/2) − (1/2)(√3/2) = 0.',
                'options' => [
                    ['1 and 0', true],
                    ['0 and 1', false],
                    ['1/2 and 1/2', false],
                    ['√3/2 and 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate cos 45° / (sec 30° + cosec 30°). (Ex 8.2, Q1(iii))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/√2) / (2/√3 + 2) = √3 / [2√2(1 + √3)] = [3√2 − √6] / 8.',
                'options' => [
                    ['(3√2 − √6) / 8', true],
                    ['(3√2 + √6) / 8', false],
                    ['(√6 − √2) / 4', false],
                    ['√3 / (2√2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify (cot A − cos A) / (cot A + cos A). (Example 11)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Factor out cos A: [(1/sin A − 1)/(1/sin A + 1)] = (cosec A − 1)/(cosec A + 1).',
                'options' => [
                    ['(cosec A − 1)/(cosec A + 1)', true],
                    ['(cosec A + 1)/(cosec A − 1)', false],
                    ['(sec A − 1)/(sec A + 1)', false],
                    ['tan A', false],
                ],
            ],
            [
                'name' => '[Board S2] Express sec A and tan A in terms of cot A. (Ex 8.3, Q1)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'tan A = 1/cot A. sec² A = 1 + 1/cot² A = (1 + cot² A)/cot² A → sec A = √(1 + cot² A)/cot A.',
                'options' => [
                    ['sec A = √(1 + cot²A)/cot A, tan A = 1/cot A', true],
                    ['sec A = cot A/√(1 + cot²A), tan A = 1/cot A', false],
                    ['sec A = 1/√(1 + cot²A), tan A = cot A', false],
                    ['sec A = √(1 − cot²A)/cot A, tan A = 1/cot A', false],
                ],
            ],
            [
                'name' => '[Board S2] Which expression equals (cosec θ − cot θ)²? (Ex 8.3, Q4(i))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '[(1 − cos θ)/sin θ]² = (1 − cos θ)²/(1 − cos² θ) = (1 − cos θ)/(1 + cos θ).',
                'options' => [
                    ['(1 − cos θ)/(1 + cos θ)', true],
                    ['(1 + cos θ)/(1 − cos θ)', false],
                    ['(1 − sin θ)/(1 + sin θ)', false],
                    ['1 − cos² θ', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Simplify (sin θ − cos θ + 1) / (sin θ + cos θ − 1) using sec² θ = 1 + tan² θ. (Example 12)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Divide numerator and denominator by cos θ to get [(tan θ + sec θ) − 1] / [(tan θ − sec θ) + 1]. Multiplying top and bottom by (tan θ − sec θ) simplifies to 1 / (sec θ − tan θ).',
                'options' => [
                    ['1 / (sec θ − tan θ)', true],
                    ['1 / (sec θ + tan θ)', false],
                    ['sec θ − tan θ', false],
                    ['cosec θ + cot θ', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify (sin A + cosec A)² + (cos A + sec A)². (Ex 8.3, Q4(viii))',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(sin²A + cos²A) + 2 + 2 + (1 + cot²A) + (1 + tan²A) = 7 + tan²A + cot²A.',
                'options' => [
                    ['7 + tan² A + cot² A', true],
                    ['5 + tan² A + cot² A', false],
                    ['7 + sec² A + cosec² A', false],
                    ['6 + tan² A + cot² A', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify (cos A)/(1 + sin A) + (1 + sin A)/(cos A). (Ex 8.3, Q4(ii))',
                'description' => $secD,
                'marks' => 5,
                'solution' => '[cos²A + (1 + sin A)²] / [cos A(1 + sin A)] = [2 + 2 sin A] / [cos A(1 + sin A)] = 2/cos A = 2 sec A.',
                'options' => [
                    ['2 sec A', true],
                    ['2 cosec A', false],
                    ['2 cos A', false],
                    ['sec A', false],
                ],
            ],
            [
                'name' => '[Board S2] Simplify √[(1 + sin A)/(1 − sin A)]. (Ex 8.3, Q4(vi))',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Multiply inside by (1 + sin A)/(1 + sin A): (1 + sin A)/cos A = sec A + tan A.',
                'options' => [
                    ['sec A + tan A', true],
                    ['sec A − tan A', false],
                    ['cosec A + cot A', false],
                    ['1 + tan A', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Deriving 45° Ratios, Fig. 8.14): In right △ABC (∠B = 90°), ∠A = ∠C = 45° and AB = BC = a. Find: (i) hypotenuse AC, (ii) sin 45°, and (iii) tan 45°.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AC = a√2. (ii) sin 45° = 1/√2. (iii) tan 45° = 1.',
                'options' => [
                    ['(i) a√2, (ii) 1/√2, (iii) 1', true],
                    ['(i) 2a, (ii) 1/2, (iii) 1', false],
                    ['(i) a√2, (ii) √3/2, (iii) √3', false],
                    ['(i) a√3, (ii) 1/√2, (iii) 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Deriving 30° & 60° Ratios, Fig. 8.15): In equilateral △ABC of side 2a, AD ⊥ BC. Find: (i) BD, (ii) altitude AD, and (iii) sin 60°.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) BD = a. (ii) AD = √(4a² − a²) = a√3. (iii) sin 60° = a√3/(2a) = √3/2.',
                'options' => [
                    ['(i) a, (ii) a√3, (iii) √3/2', true],
                    ['(i) a, (ii) a√2, (iii) 1/√2', false],
                    ['(i) 2a, (ii) a√3, (iii) √3/2', false],
                    ['(i) a, (ii) a√3, (iii) 1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Identity Check, Ex 8.3 Q4(vii)): Evaluate the simplified form of (sin θ − 2 sin³ θ) / (2 cos³ θ − cos θ).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '[sin θ(1 − 2 sin² θ)] / [cos θ(2 cos² θ − 1)]. Since 2 cos² θ − 1 = 2(1 − sin² θ) − 1 = 1 − 2 sin² θ, they cancel to leave sin θ/cos θ = tan θ.',
                'options' => [
                    ['tan θ', true],
                    ['cot θ', false],
                    ['sec θ', false],
                    ['1', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Introduction to Trigonometry, Board Set-2', $questionsData);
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
