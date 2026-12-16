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

class Class9MathsChapter3WorldOfNumbersBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 3: The World of Numbers.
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
                'name' => '[Board S5] Which ancient river settlement is imagined in Section 3.1 for explaining one-to-one correspondence with cattle and pebbles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1: Along the banks of the Saraswati river.',
                'options' => [
                    ['Saraswati river', true],
                    ['Ganga river', false],
                    ['Nile river', false],
                    ['Kaveri river', false],
                ],
            ],
            [
                'name' => '[Board S5] In the Lebombo Bone, what do anthropologists believe the 29 notches were used to track?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: A lunar phase counter or a menstrual calendar.',
                'options' => [
                    ['Lunar phases or a menstrual calendar', true],
                    ['Prime numbers between 10 and 20', false],
                    ['Powers of 10', false],
                    ['Fractions of a circle', false],
                ],
            ],
            [
                'name' => '[Board S5] Which mathematical operation does another column of the Ishango bone seem to demonstrate?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: Multiplication by 2 (doubling).',
                'options' => [
                    ['Multiplication by 2 (doubling)', true],
                    ['Long division by 7', false],
                    ['Square roots', false],
                    ['Negative subtraction', false],
                ],
            ],
            [
                'name' => '[Board S5] In the Yoga Sutras, the fluctuations of the mind emptied during meditation are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2.1: vṛttis.',
                'options' => [
                    ['vṛttis', true],
                    ['dhana', false],
                    ['ṛiṇa', false],
                    ['bindu', false],
                ],
            ],
            [
                'name' => '[Board S5] In what year did Brahmagupta write the Brāhmasphuṭasiddhānta?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2: 628 CE.',
                'options' => [
                    ['628 CE', true],
                    ['499 CE', false],
                    ['800 BCE', false],
                    ['1761 CE', false],
                ],
            ],
            [
                'name' => '[Board S5] If you take on 4 debts of ₹3 each, what is your total standing according to Brahmagupta?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3.1: (−3) × 4 = −12 (a debt of ₹12).',
                'options' => [
                    ['−₹12 (a debt of ₹12)', true],
                    ['+₹12 (a fortune of ₹12)', false],
                    ['−₹7 (a debt of ₹7)', false],
                    ['₹0', false],
                ],
            ],
            [
                'name' => '[Board S5] What does the distributive law for rational numbers state?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: p(q + r) = pq + pr.',
                'options' => [
                    ['p(q + r) = pq + pr', true],
                    ['p(q + r) = pq + r', false],
                    ['p(q + r) = p + qr', false],
                    ['p(q + r) = (p + q)(p + r)', false],
                ],
            ],
            [
                'name' => '[Board S5] On a number line, which point is called the origin?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4.1: The point marked 0 is called the origin.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] To represent a rational number p/q (q > 0) on the number line, into how many equal parts is each unit interval divided?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4.1: Divide the unit interval into q equal parts.',
                'options' => [
                    ['q equal parts', true],
                    ['p equal parts', false],
                    ['p + q equal parts', false],
                    ['10 equal parts', false],
                ],
            ],
            [
                'name' => '[Board S5] Which irrational number lies strictly between −3 and −2 on the real number line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−√5 ≈ −2.24 lies strictly between −3 and −2 (whereas −√10 ≈ −3.16 lies between −4 and −3, √2 ≈ 1.41 between 1 and 2, and π ≈ 3.14 between 3 and 4).',
                'options' => [
                    ['−√5', true],
                    ['−√10', false],
                    ['√2', false],
                    ['π', false],
                ],
            ],
            [
                'name' => '[Board S5] What does the Sanskrit word "asanna" used by Āryabhaṭa for 3927/1250 mean?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.3: asanna means approximation.',
                'options' => [
                    ['Approximation', true],
                    ['Exact value', false],
                    ['Infinite sum', false],
                    ['Contradiction', false],
                ],
            ],
            [
                'name' => '[Board S5] Which school of mathematics did Mādhava of Sangamagrama launch?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.3: Kerala School of Mathematics.',
                'options' => [
                    ['Kerala School of Mathematics', true],
                    ['Pythagorean School', false],
                    ['Babylonian School', false],
                    ['Ujjain School', false],
                ],
            ],
            [
                'name' => '[Board S5] The decimal expansion of π (Section 3.6.3) begins with:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.3: π = 3.1415926535897932384…',
                'options' => [
                    ['3.14159…', true],
                    ['3.14285…', false],
                    ['3.1416000…', false],
                    ['3.12500…', false],
                ],
            ],
            [
                'name' => '[Board S5] In the decimal expansion of a rational number, which two outcomes are possible?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.1: Either it terminates or it repeats infinitely.',
                'options' => [
                    ['It either terminates or repeats', true],
                    ['It either terminates or never repeats', false],
                    ['It always terminates', false],
                    ['It always repeats', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following numbers is denoted by 𝕀 in the Chapter Summary?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: Irrational Numbers (𝕀).',
                'options' => [
                    ['Irrational Numbers', true],
                    ['Integers', false],
                    ['Natural Numbers', false],
                    ['Rational Numbers', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 1/7 rounded to 6 decimal places?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/7 = 0.1428571428… ≈ 0.142857.',
                'options' => [
                    ['0.142857', true],
                    ['0.142858', false],
                    ['0.142875', false],
                    ['0.142587', false],
                ],
            ],
            [
                'name' => '[Board S5] Which method did Hippasus use to prove √2 is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.1: Proof by Contradiction.',
                'options' => [
                    ['Proof by Contradiction', true],
                    ['Long division', false],
                    ['Infinite series', false],
                    ['One-to-one correspondence', false],
                ],
            ],
            [
                'name' => '[Board S5] If x = 0.45̄ is converted to a fraction, what power of 10 do we multiply by in the first step?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.1 Summary Table: For pure repeating decimals with n repeating digits, multiply by 10ⁿ = 10² = 100.',
                'options' => [
                    ['10² = 100', true],
                    ['10¹ = 10', false],
                    ['10³ = 1000', false],
                    ['10⁰ = 1', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): A rational number with denominator 2³ × 5 in lowest form terminates after 3 decimal places. Reason (R): Multiplying numerator and denominator by 5² converts the denominator to 2³ × 5³ = 10³ = 1000.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (End-of-Chapter Ex Q12).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): The sum of two natural numbers may not be a natural number. Reason (R): Natural numbers are closed under addition.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (sum of two natural numbers is always natural). R is true (Ex Set 3.1 Q3).',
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
                'name' => '[Board S5] Classify the number 23.560185612239874790120 as rational or irrational (Ex Set 3.5 Q3vi).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'It has a finite number of decimal digits (it terminates!), so it is a rational number.',
                'options' => [
                    ['Rational (terminating decimal)', true],
                    ['Irrational (non-repeating)', false],
                    ['Natural number', false],
                    ['Imaginary number', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the value of (1/2) + (1/3) + (1/6).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3/6 + 2/6 + 1/6 = 6/6 = 1.',
                'options' => [
                    ['1', true],
                    ['3/11', false],
                    ['5/6', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the absolute value of (−7/8) − (1/8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '|−8/8| = |−1| = 1.',
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['3/4', false],
                    ['6/8', false],
                ],
            ],
            [
                'name' => '[Board S5] Which rational number lies halfway between −1/2 and 1/2?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(−1/2 + 1/2)/2 = 0/2 = 0.',
                'options' => [
                    ['0', true],
                    ['1/4', false],
                    ['−1/4', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] In the conversion of a general repeating decimal with m non-repeating digits and n repeating digits, which two powers of 10 do we multiply by (Summary Table p. 61)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'First multiply by 10ᵐ to move the non-repeating digits before the decimal, then multiply by 10ⁿ to move one repeating cycle.',
                'options' => [
                    ['First 10ᵐ, then 10ⁿ (giving 10ᵐ⁺ⁿ)', true],
                    ['First 10ⁿ, then 10ᵐ', false],
                    ['Only 10ᵐ', false],
                    ['Only 10ⁿ', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] If x = 0.7̄, find the simplest fraction p/q equal to x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10x = 7.7̄ ⇒ 9x = 7 ⇒ x = 7/9.',
                'options' => [
                    ['7/9', true],
                    ['7/10', false],
                    ['7/99', false],
                    ['7/90', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of the two repeating decimals 0.6̄ + 0.3̄.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '0.6̄ = 2/3, 0.3̄ = 1/3, sum = 2/3 + 1/3 = 1 (also 0.9̄ = 1).',
                'options' => [
                    ['1', true],
                    ['9/10', false],
                    ['2/9', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare the rational numbers −2/3 and −3/4 using a common denominator.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−2/3 = −8/12 and −3/4 = −9/12. Since −8 > −9, we have −2/3 > −3/4.',
                'options' => [
                    ['−2/3 > −3/4', true],
                    ['−2/3 < −3/4', false],
                    ['−2/3 = −3/4', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => '[Board S5] If a rational number is given as 4/15, what is its decimal expansion?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4 ÷ 15 = 0.2666… = 0.26̄ (non-terminating repeating).',
                'options' => [
                    ['0.26̄', true],
                    ['0.26', false],
                    ['0.266', false],
                    ['0.62̄', false],
                ],
            ],
            [
                'name' => '[Board S5] Simplify: (−5/6) ÷ (15/18).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(−5/6) × (18/15) = (−5 × 18)/(6 × 15) = −90/90 = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−5/6', false],
                    ['−25/36', false],
                ],
            ],
            [
                'name' => '[Board S5] Using Brahmagupta’s laws, evaluate: (−4) × (−5) + (−6) × 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '20 + (−18) = 2.',
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['38', false],
                    ['−38', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A student tries to construct √3 on the number line starting from OB = √2 (Think and Reflect p. 56). What perpendicular segment length should be drawn at B, and what will be the new hypotenuse?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Draw BC = 1 unit perpendicular to OB. Then OC = √((√2)² + 1²) = √(2 + 1) = √3 units.',
                'options' => [
                    ['Perpendicular BC = 1 unit; hypotenuse OC = √3 units', true],
                    ['Perpendicular BC = 2 units; hypotenuse OC = √3 units', false],
                    ['Perpendicular BC = √2 units; hypotenuse OC = √3 units', false],
                    ['Perpendicular BC = 1 unit; hypotenuse OC = 3 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Prove by contradiction that √3 is irrational (Think and Reflect p. 55). If √3 = p/q (co-prime), we get 3q² = p². Which statement follows?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3 divides p² ⇒ 3 divides p (p = 3k) ⇒ 3q² = 9k² ⇒ q² = 3k² ⇒ 3 divides q. Contradiction with p, q co-prime.',
                'options' => [
                    ['Both p and q have 3 as a common factor, contradicting co-primality', true],
                    ['p is even and q is odd', false],
                    ['q = 0', false],
                    ['3 is a rational square', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate (7/9)(6/7 − 3/4) directly without distributivity and confirm it matches the distributive result.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '6/7 − 3/4 = (24 − 21)/28 = 3/28. Multiply by 7/9: (7 × 3)/(9 × 28) = 21/252 = 1/12.',
                'options' => [
                    ['1/12 (matches the distributive result)', true],
                    ['1/6 (does not match)', false],
                    ['7/12 (matches)', false],
                    ['1/24 (does not match)', false],
                ],
            ],
            [
                'name' => '[Board S5] What happens when you compute 2/13, 3/13, 4/13 after finding 1/13 = 0.076923̄ (Ex Set 3.5 Q2)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1/13 = 0.076923̄, 3/13 = 0.230769̄, 4/13 = 0.307692̄ (cyclic shifts of 076923), while 2/13 = 0.153846̄ forms a second cyclic group with 5/13, 6/13, 7/13, 8/13, 11/13.',
                'options' => [
                    ['They split into two 6-digit cyclic families: 076923 and 153846', true],
                    ['Every multiple of 1/13 terminates', false],
                    ['All 12 multiples are shifts of 076923', false],
                    ['None of them repeat', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Evolution of Number Systems, Section 3.7 & Fig. 3.13): Which chain of strict subset inclusions correctly orders the number systems?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Natural Numbers ⊂ Integers ⊂ Rational Numbers ⊂ Real Numbers (ℕ ⊂ ℤ ⊂ ℚ ⊂ ℝ).',
                'options' => [
                    ['ℕ ⊂ ℤ ⊂ ℚ ⊂ ℝ', true],
                    ['ℤ ⊂ ℕ ⊂ ℚ ⊂ ℝ', false],
                    ['ℕ ⊂ ℚ ⊂ ℤ ⊂ ℝ', false],
                    ['ℕ ⊂ 𝕀 ⊂ ℚ ⊂ ℝ', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Converting General Repeating Decimal to p/q): A student writes 1.42̄ (only 2 repeats) as x. After forming 10x = 14.2̄ and 100x = 142.2̄, what fraction p/q does she get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '100x − 10x = 142.2̄ − 14.2̄ ⇒ 90x = 128 ⇒ x = 128/90 = 64/45.',
                'options' => [
                    ['64/45', true],
                    ['142/99', false],
                    ['128/99', false],
                    ['71/50', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Imaginary Frontier, Section 3.7): Why can √−1 NOT exist on the real number line?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Because both (+1) × (+1) = 1 and (−1) × (−1) = 1; in fact, the square of every real number is non-negative, so no real number squares to −1.',
                'options' => [
                    ['Because no real number squared is negative', true],
                    ['Because −1 is not an integer', false],
                    ['Because −1 is irrational', false],
                    ['Because 0 cannot be squared', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Numbers, Board Set-5', $questionsData);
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
