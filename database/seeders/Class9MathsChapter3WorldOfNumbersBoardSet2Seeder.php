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

class Class9MathsChapter3WorldOfNumbersBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 3: The World of Numbers.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 3: The World of Numbers',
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
                'name' => '[Board S2] Where was the Lebombo Bone discovered?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: Between South Africa and Swaziland in the Lebombo Mountains.',
                'options' => [
                    ['Between South Africa and Swaziland', true],
                    ['Near the Nile headwaters in DRC', false],
                    ['In Lothal, Gujarat', false],
                    ['In Mesopotamia', false],
                ],
            ],
            [
                'name' => '[Board S2] Approximately how old is the Lebombo Bone?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: Dates back approximately 35,000 years.',
                'options' => [
                    ['35,000 years', true],
                    ['5,000 years', false],
                    ['2,000 years', false],
                    ['100,000 years', false],
                ],
            ],
            [
                'name' => '[Board S2] In the Lalitavistara (4th century BCE), Buddha describes names for powers of 10 up to 10⁵³, called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.2: 10⁵³ is called tallakṣhaṇa.',
                'options' => [
                    ['Tallakṣhaṇa', true],
                    ['Parārdha', false],
                    ['Dhana', false],
                    ['Ṛiṇa', false],
                ],
            ],
            [
                'name' => '[Board S2] Are Natural Numbers closed under subtraction?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex Set 3.1 Q3: No, because for example 3 − 5 = −2 is not a natural number.',
                'options' => [
                    ['No, e.g. 3 − 5 = −2 ∉ ℕ', true],
                    ['Yes, always', false],
                    ['Yes, except when subtracting 1', false],
                    ['Only for even natural numbers', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is NOT one of Brahmagupta’s rules for zero?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2.2: a + 0 = a, a − 0 = a, a × 0 = 0. Dividing by zero (a ÷ 0 = 0) is NOT allowed.',
                'options' => [
                    ['a ÷ 0 = 0', true],
                    ['a + 0 = a', false],
                    ['a − 0 = a', false],
                    ['a × 0 = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] In Brahmagupta’s terminology, positive numbers were called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3: Fortunes (Dhana) represent positive numbers; Debts (Ṛiṇa) represent negative numbers.',
                'options' => [
                    ['Fortunes (Dhana)', true],
                    ['Debts (Ṛiṇa)', false],
                    ['Śhūnya', false],
                    ['Asanna', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate (−8) × (−7) using Brahmagupta’s laws (Ex Set 3.2 Q3ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product of two debts is a fortune: (−8) × (−7) = 56.',
                'options' => [
                    ['56', true],
                    ['−56', false],
                    ['−15', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate 0 − (−14) (Ex Set 3.2 Q3iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Subtracting a negative is adding a positive: 0 − (−14) = 14.',
                'options' => [
                    ['14', true],
                    ['−14', false],
                    ['0', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of (−20) ÷ 4 (Ex Set 3.2 Q3iv)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Dividing a debt of 20 into 4 equal parts gives −5.',
                'options' => [
                    ['−5', true],
                    ['5', false],
                    ['−16', false],
                    ['−80', false],
                ],
            ],
            [
                'name' => '[Board S2] For any rational number x, which inequality always holds for its absolute value |x|?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4.1: Absolute value is always non-negative, i.e., |x| ≥ 0.',
                'options' => [
                    ['|x| ≥ 0', true],
                    ['|x| > 0', false],
                    ['|x| ≤ 0', false],
                    ['|x| < 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is the same as −1/5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: −1/5 = (−1)/5 = 1/(−5).',
                'options' => [
                    ['1/(−5)', true],
                    ['(−1)/(−5)', false],
                    ['1/5', false],
                    ['−5/1', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the rational number exactly halfway between 1 and 3/2 (Section 3.4.2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1 + 3/2)/2 = (5/2)/2 = 5/4.',
                'options' => [
                    ['5/4', true],
                    ['7/4', false],
                    ['4/3', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S2] In around 800 BCE, who encountered lengths like √2 while designing geometric fire altars?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5: Baudhāyana in his Śhulbasūtra.',
                'options' => [
                    ['Baudhāyana', true],
                    ['Patanjali', false],
                    ['Lambert', false],
                    ['Hippasus', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the length of the diagonal of a square of side 1 unit (Fig. 3.10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Baudhāyana–Pythagoras Theorem, d² = 1² + 1² = 2 ⇒ d = √2.',
                'options' => [
                    ['√2', true],
                    ['2', false],
                    ['√3', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following numbers is irrational (Ex Set 3.5 Q3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√12 = 2√3 cannot be written as p/q with integers p, q.',
                'options' => [
                    ['√12', true],
                    ['√81', false],
                    ['0.33333…', false],
                    ['23.560185612239874790120', false],
                ],
            ],
            [
                'name' => '[Board S2] The rational number 7/20 has which type of decimal expansion (Ex Set 3.5 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 = 2² × 5, so 7/20 = 35/100 = 0.35 (terminating).',
                'options' => [
                    ['Terminating (0.35)', true],
                    ['Non-terminating repeating', false],
                    ['Non-terminating non-repeating', false],
                    ['Undefined', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the fraction form of 0.16̄ (Example 7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10x = 1.6̄, 100x = 16.6̄ ⇒ 90x = 15 ⇒ x = 15/90 = 1/6.',
                'options' => [
                    ['1/6', true],
                    ['16/99', false],
                    ['16/90', false],
                    ['1/9', false],
                ],
            ],
            [
                'name' => '[Board S2] Which alternative repeating-decimal form equals 2.47 (Section 3.6.3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Any terminating decimal has an alternative form ending in repeating 9s: 2.47000… = 2.46999….',
                'options' => [
                    ['2.46999…', true],
                    ['2.47999…', false],
                    ['2.46666…', false],
                    ['2.47009…', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The number 0.999… is exactly equal to 1. Reason (R): Letting x = 0.9̄ gives 10x − x = 9, so 9x = 9 and x = 1.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 3.5 Q4).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): The square root of −1 lies between −1 and 0 on the real number line. Reason (R): There is no real number whose square is negative.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (√−1 does not exist on the real number line). R is true (Section 3.7).',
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
                'name' => '[Board S2] Find the sum: 2/5 + 3/10 (Ex Set 3.3 Q2i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/10 + 3/10 = 7/10.',
                'options' => [
                    ['7/10', true],
                    ['5/15', false],
                    ['1/2', false],
                    ['5/10', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the difference: 5/6 − 1/4 (Ex Set 3.3 Q3i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10/12 − 3/12 = 7/12.',
                'options' => [
                    ['7/12', true],
                    ['4/2', false],
                    ['1/2', false],
                    ['13/12', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the product: (2/3) × (3/10) (Ex Set 3.3 Q4i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6/30 = 1/5.',
                'options' => [
                    ['1/5', true],
                    ['1/3', false],
                    ['2/10', false],
                    ['3/10', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the quotient: (2/3) ÷ (3/10) (Ex Set 3.3 Q5i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2/3) × (10/3) = 20/9.',
                'options' => [
                    ['20/9', true],
                    ['1/5', false],
                    ['9/20', false],
                    ['6/10', false],
                ],
            ],
            [
                'name' => '[Board S2] Convert 3/50 to a decimal using long division (End-of-Chapter Ex Q1i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3/50 = 6/100 = 0.06 (terminating).',
                'options' => [
                    ['0.06', true],
                    ['0.6', false],
                    ['0.006', false],
                    ['0.15', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Find the sum: (−4/7) + (3/14) (Ex Set 3.3 Q2iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(−8/14) + (3/14) = −5/14.',
                'options' => [
                    ['−5/14', true],
                    ['5/14', false],
                    ['−1/14', false],
                    ['−1/7', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the difference: (−7/9) − (−2/3) (Ex Set 3.3 Q3iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(−7/9) + (6/9) = −1/9.',
                'options' => [
                    ['−1/9', true],
                    ['−13/9', false],
                    ['1/9', false],
                    ['−5/6', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the quotient: (−4/7) ÷ (5/14) (Ex Set 3.3 Q5iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(−4/7) × (14/5) = −56/35 = −8/5.',
                'options' => [
                    ['−8/5', true],
                    ['8/5', false],
                    ['−10/49', false],
                    ['−4/5', false],
                ],
            ],
            [
                'name' => '[Board S2] Without performing long division, classify 13/250 and give its decimal form (Ex Set 3.5 Q1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '250 = 2 × 5³. Multiply by 2²/2²: 52/1000 = 0.052 (terminating).',
                'options' => [
                    ['Terminating, 0.052', true],
                    ['Terminating, 0.52', false],
                    ['Non-terminating, 0.052̄', false],
                    ['Terminating, 0.0052', false],
                ],
            ],
            [
                'name' => '[Board S2] Convert 0.35 into simplest fraction form p/q (Example 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '0.35 = 35/100 = 7/20.',
                'options' => [
                    ['7/20', true],
                    ['35/100', false],
                    ['7/25', false],
                    ['3/8', false],
                ],
            ],
            [
                'name' => '[Board S2] A rational number in its lowest form has denominator 2³ × 5. How many decimal places will its decimal expansion have (End-of-Chapter Ex Q12)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The highest power of 2 or 5 is 3 (from 2³). Multiply by 5²/5² to make denominator 10³ = 1000 → 3 decimal places.',
                'options' => [
                    ['3 decimal places', true],
                    ['1 decimal place', false],
                    ['2 decimal places', false],
                    ['4 decimal places', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Convert 3.052̄ (52 repeats) into the simplest form p/q (End-of-Chapter Ex Q3iii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let x = 3.052̄. 10x = 30.52̄, 1000x = 3052.52̄. Subtract: 990x = 3022 ⇒ x = 3022/990 = 1511/495.',
                'options' => [
                    ['1511/495', true],
                    ['3052/999', false],
                    ['1511/450', false],
                    ['3022/900', false],
                ],
            ],
            [
                'name' => '[Board S2] Convert 1.235̄ (35 repeats) into the simplest form p/q (End-of-Chapter Ex Q3iv).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10x = 12.35̄, 1000x = 1235.35̄. Subtract: 990x = 1223 ⇒ x = 1223/990.',
                'options' => [
                    ['1223/990', true],
                    ['1235/999', false],
                    ['1223/900', false],
                    ['122/99', false],
                ],
            ],
            [
                'name' => '[Board S2] Three rational numbers x, y, z satisfy x + y + z = 0 and xy + yz + zx = 0 (End-of-Chapter Ex Q14). What can be concluded about x, y, z?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x + y + z)² = x² + y² + z² + 2(xy + yz + zx) ⇒ 0 = x² + y² + z² + 0 ⇒ x = y = z = 0.',
                'options' => [
                    ['x = 0, y = 0, and z = 0 simultaneously', true],
                    ['Only one of x, y, z must be zero', false],
                    ['x = 1, y = −1, z = 0', false],
                    ['x, y, z can be any distinct rationals', false],
                ],
            ],
            [
                'name' => '[Board S2] Show which value verifies the distributive law for (1/2 + 3/4) × 8/3 = (1/2 × 8/3) + (3/4 × 8/3) (Ex Set 3.3 Q6).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'LHS = (5/4) × (8/3) = 40/12 = 10/3. RHS = 4/3 + 2 = 10/3. Both sides equal 10/3.',
                'options' => [
                    ['LHS = RHS = 10/3', true],
                    ['LHS = RHS = 8/3', false],
                    ['LHS = RHS = 5/3', false],
                    ['LHS = 10/3, RHS = 11/3', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Finger Joint Counting, Ex Set 3.1 Q4): Ancient Indians counted using the 3 joints of each of the 4 fingers with the thumb. How many can be counted on one hand, and which base system does this relate to?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4 fingers × 3 joints = 12, relating to the ancient base-12 (duodecimal) counting system.',
                'options' => [
                    ['12; base-12 counting system', true],
                    ['10; base-10 decimal system', false],
                    ['15; base-15 counting system', false],
                    ['20; base-20 vigesimal system', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Long Division of 1/13, Ex Set 3.5 Q2): Perform long division for 1/13. What is the repeating block of digits?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '1/13 = 0.076923076923… = 0.076923̄.',
                'options' => [
                    ['076923', true],
                    ['142857', false],
                    ['076932', false],
                    ['090909', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Constructing √2 on the Number Line, Section 3.5.2): Draw OA = 1 unit on the number line, perpendicular AB = 1 unit, join OB, and draw an arc of radius OB centered at O meeting the number line at P. What are OB and OP?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By Baudhāyana–Pythagoras Theorem, OB = √(1² + 1²) = √2 units. Since OP is the same radius, OP = √2 units.',
                'options' => [
                    ['OB = √2 units and OP = √2 units', true],
                    ['OB = 2 units and OP = √2 units', false],
                    ['OB = √2 units and OP = 1 unit', false],
                    ['OB = √3 units and OP = √3 units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Numbers, Board Set-2', $questionsData);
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
