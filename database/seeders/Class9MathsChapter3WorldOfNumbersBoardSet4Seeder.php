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

class Class9MathsChapter3WorldOfNumbersBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 3: The World of Numbers.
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
                'name' => '[Board S4] Around what year does the Ishango bone date back to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: Around 20,000 BCE.',
                'options' => [
                    ['20,000 BCE', true],
                    ['800 BCE', false],
                    ['628 CE', false],
                    ['499 CE', false],
                ],
            ],
            [
                'name' => '[Board S4] How many columns of asymmetrical notches does the Ishango bone contain?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: Three columns of asymmetrical notches.',
                'options' => [
                    ['Three', true],
                    ['Two', false],
                    ['Four', false],
                    ['Five', false],
                ],
            ],
            [
                'name' => '[Board S4] Which ancient urban centre of the Indus Valley Civilisation is mentioned in Section 3.1.2 as needing standardised weights and measures for trade?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.2: Lothal and Harappa.',
                'options' => [
                    ['Lothal and Harappa', true],
                    ['Athens and Sparta', false],
                    ['Rome and Carthage', false],
                    ['Cairo and Alexandria', false],
                ],
            ],
            [
                'name' => '[Board S4] Which two ancient civilisations used placeholder symbols for empty columns without treating zero as an operational number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2: The Babylonians and Mayans.',
                'options' => [
                    ['Babylonians and Mayans', true],
                    ['Greeks and Romans', false],
                    ['Persians and Phoenicians', false],
                    ['Incas and Egyptians', false],
                ],
            ],
            [
                'name' => '[Board S4] According to Brahmagupta, "a fortune minus zero is a fortune, and a debt minus zero is a debt." Which equation illustrates this?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3.1: 7 − 0 = 7 and −6 − 0 = −6.',
                'options' => [
                    ['7 − 0 = 7 and −6 − 0 = −6', true],
                    ['7 − 7 = 0', false],
                    ['7 × 0 = 0', false],
                    ['0 − 6 = 6', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 10 − (−5) using the debt model (Ex Set 3.2 Q4):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Removing a debt of ₹5 from ₹10 gives 10 + 5 = 15.',
                'options' => [
                    ['15', true],
                    ['5', false],
                    ['−15', false],
                    ['−5', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is the additive inverse of 19/7 (Section 3.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: −19/7 is the additive inverse of 19/7 because 19/7 + (−19/7) = 0.',
                'options' => [
                    ['−19/7', true],
                    ['7/19', false],
                    ['−7/19', false],
                    ['19/7', false],
                ],
            ],
            [
                'name' => '[Board S4] In the definition of a rational number p/q, what restriction must q satisfy?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: p and q are integers and q ≠ 0.',
                'options' => [
                    ['q ≠ 0', true],
                    ['q > 0 only', false],
                    ['q ≠ 1', false],
                    ['q must be prime', false],
                ],
            ],
            [
                'name' => '[Board S4] Which fraction is equivalent to −1/3 (Section 3.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: −1/3 = −2/6 = −3/9 = −10/30 = −2026/6078.',
                'options' => [
                    ['−2026/6078', true],
                    ['−10/33', false],
                    ['−2/3', false],
                    ['−3/6', false],
                ],
            ],
            [
                'name' => '[Board S4] Which integer lies strictly between −1 and 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 is the only integer strictly between −1 and 1.',
                'options' => [
                    ['0', true],
                    ['1/2', false],
                    ['−1/2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] On a number line, between which two consecutive integers does 9/4 lie (Fig. 3.6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9/4 = 2¼, so it lies between 2 and 3.',
                'options' => [
                    ['2 and 3', true],
                    ['1 and 2', false],
                    ['3 and 4', false],
                    ['0 and 1', false],
                ],
            ],
            [
                'name' => '[Board S4] On a number line, between which two consecutive integers does −7/4 lie (Think and Reflect p. 51)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−7/4 = −1¾, so it lies between −2 and −1.',
                'options' => [
                    ['−2 and −1', true],
                    ['−1 and 0', false],
                    ['−3 and −2', false],
                    ['1 and 2', false],
                ],
            ],
            [
                'name' => '[Board S4] Which approximate decimal value of √2 is given in Section 3.6.3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.3: √2 = 1.4142135623730950488…',
                'options' => [
                    ['1.4142…', true],
                    ['1.7320…', false],
                    ['2.2360…', false],
                    ['3.1415…', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following numbers is a Natural Number, an Integer, a Rational Number, AND a Real Number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'ℕ ⊂ ℤ ⊂ ℚ ⊂ ℝ. 17 is a natural number (Fig. 3.13).',
                'options' => [
                    ['17', true],
                    ['0', false],
                    ['−3', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is an integer but NOT a natural number (Fig. 3.13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−15 is an integer (ℤ) but not a natural number (ℕ = {1, 2, 3, …}).',
                'options' => [
                    ['−15', true],
                    ['5', false],
                    ['23', false],
                    ['196', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is a rational number but NOT an integer (Fig. 3.13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−5/6 is in ℚ but not in ℤ.',
                'options' => [
                    ['−5/6', true],
                    ['−99', false],
                    ['0', false],
                    ['√10', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is an example of an irrational number shown in Fig. 3.13?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Fig. 3.13 lists −√17, √2, √11, √3, √101, √175, e, −√10, π, −√3, √43.',
                'options' => [
                    ['√101', true],
                    ['7.92', false],
                    ['−2.66̄', false],
                    ['196', false],
                ],
            ],
            [
                'name' => '[Board S4] What is 142857 × 3 (Section 3.6.2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '142857 × 3 = 428571 (cyclic shift of 142857).',
                'options' => [
                    ['428571', true],
                    ['285714', false],
                    ['571428', false],
                    ['857142', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The rational number 18/125 has a terminating decimal expansion with 3 decimal places. Reason (R): In lowest terms, the denominator 125 = 5³ has highest exponent 3 among prime factors 2 and 5.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R correctly explains A (End-of-Chapter Ex Q11).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): The decimal 0.123451234512345… is irrational. Reason (R): Any non-terminating repeating decimal represents a rational number.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (0.12345̄ repeats the block 12345, so it is rational: 12345/99999 = 4115/33333). R is true.',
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
                'name' => '[Board S4] Evaluate |5/3| + |−5/3| (Example 1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5/3 + 5/3 = 10/3.',
                'options' => [
                    ['10/3', true],
                    ['0', false],
                    ['5/3', false],
                    ['−10/3', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the distance between −2/3 and 5/6 on the number line.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '|5/6 − (−2/3)| = |5/6 + 4/6| = 9/6 = 3/2.',
                'options' => [
                    ['3/2', true],
                    ['1/6', false],
                    ['−3/2', false],
                    ['7/6', false],
                ],
            ],
            [
                'name' => '[Board S4] State a rational number strictly between 3.1415 and 3.1416 (Ex Set 3.4 Q5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'For example, 3.14155 = (3.1415 + 3.1416)/2.',
                'options' => [
                    ['3.14155', true],
                    ['3.14165', false],
                    ['3.14145', false],
                    ['3.14150', false],
                ],
            ],
            [
                'name' => '[Board S4] Without division, check whether 3/20 is terminating and write its decimal value (Section 3.6.1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '20 = 2² × 5; multiply by 5/5 to get 15/100 = 0.15.',
                'options' => [
                    ['Terminating, 0.15', true],
                    ['Terminating, 0.015', false],
                    ['Non-terminating, 0.15̄', false],
                    ['Terminating, 0.35', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the explicit fraction form of 0.33333… (Ex Set 3.5 Q3iii)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Let x = 0.3̄; 10x − x = 3 ⇒ 9x = 3 ⇒ x = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['3/10', false],
                    ['33/100', false],
                    ['1/9', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Which set of 6 rational numbers lies strictly between 3 and 4 (End-of-Chapter Ex Q5)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Write 3 = 21/7 and 4 = 28/7. Six rational numbers between them are 22/7, 23/7, 24/7, 25/7, 26/7, 27/7.',
                'options' => [
                    ['22/7, 23/7, 24/7, 25/7, 26/7, 27/7', true],
                    ['21/7, 22/7, 23/7, 24/7, 25/7, 26/7', false],
                    ['23/7, 24/7, 25/7, 26/7, 27/7, 28/7', false],
                    ['22/6, 23/6, 24/6, 25/6, 26/6, 27/6', false],
                ],
            ],
            [
                'name' => '[Board S4] Which set of 5 rational numbers lies strictly between 2/5 and 3/5 (End-of-Chapter Ex Q6)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiply by 6/6: 2/5 = 12/30 and 3/5 = 18/30. Between them: 13/30, 14/30, 15/30, 16/30, 17/30.',
                'options' => [
                    ['13/30, 14/30, 15/30, 16/30, 17/30', true],
                    ['12/30, 13/30, 14/30, 15/30, 16/30', false],
                    ['14/30, 15/30, 16/30, 17/30, 18/30', false],
                    ['13/25, 14/25, 15/25, 16/25, 17/25', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following shows 5 rational numbers strictly between 1/6 and 2/5 (End-of-Chapter Ex Q7)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1/6 = 5/30 and 2/5 = 12/30. Between them lie 6/30, 7/30, 8/30, 9/30, 10/30, 11/30.',
                'options' => [
                    ['6/30, 7/30, 8/30, 9/30, 10/30', true],
                    ['5/30, 6/30, 7/30, 8/30, 9/30', false],
                    ['8/30, 9/30, 10/30, 11/30, 12/30', false],
                    ['1/30, 2/30, 3/30, 4/30, 5/30', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate the commutativity check: is (−3/4) + (5/8) equal to (5/8) + (−3/4)? Give the common value.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(−6/8) + (5/8) = −1/8 and (5/8) + (−6/8) = −1/8.',
                'options' => [
                    ['Yes, both equal −1/8', true],
                    ['Yes, both equal 1/8', false],
                    ['Yes, both equal −11/8', false],
                    ['No, addition is not commutative', false],
                ],
            ],
            [
                'name' => '[Board S4] Express the repeating decimal 0.12345̄ as a fraction in simplest form (Ex Set 3.5 Q3iv).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '0.12345̄ = 12345/99999. Divide numerator and denominator by 3: 4115/33333.',
                'options' => [
                    ['4115/33333', true],
                    ['12345/100000', false],
                    ['12345/99990', false],
                    ['4115/33330', false],
                ],
            ],
            [
                'name' => '[Board S4] Verify the non-uniqueness of decimals: if 2.47 = 2.46999…, then what is the alternative repeating-9s form of 1?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Section 3.6.3: 1.000… = 0.999…',
                'options' => [
                    ['0.999…', true],
                    ['0.990…', false],
                    ['1.009…', false],
                    ['0.989…', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Convert 2.1625̄ (1625 repeats) into the form p/q (End-of-Chapter Ex Q3ix).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let x = 2.1625̄. Multiply by 10⁴ = 10000: 10000x = 21625.1625̄. Subtract: 9999x = 21623 ⇒ x = 21623/9999.',
                'options' => [
                    ['21623/9999', true],
                    ['21625/9999', false],
                    ['21623/10000', false],
                    ['21623/9990', false],
                ],
            ],
            [
                'name' => '[Board S4] Prove by contradiction that √5 is irrational (End-of-Chapter Ex Q2). If √5 = p/q (co-prime), we get 5q² = p². Which key deduction leads to the contradiction?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5 divides p² ⇒ 5 divides p (p = 5k) ⇒ 5q² = 25k² ⇒ q² = 5k² ⇒ 5 divides q. So p and q share a common factor 5, contradicting co-primality.',
                'options' => [
                    ['Both p and q are divisible by 5, contradicting that p and q are co-prime', true],
                    ['Both p and q are divisible by 2', false],
                    ['p must be 0 and q must be 5', false],
                    ['q² becomes negative', false],
                ],
            ],
            [
                'name' => '[Board S4] Show that the average m = (a + b)/2 lies strictly between two rational numbers a and b when a < b (End-of-Chapter Ex Q15).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Since a < b, adding a gives 2a < a + b ⇒ a < (a + b)/2. Adding b gives a + b < 2b ⇒ (a + b)/2 < b. Thus a < (a + b)/2 < b.',
                'options' => [
                    ['a < (a + b)/2 < b follows by adding a and b separately to a < b and dividing by 2', true],
                    ['(a + b)/2 is only rational when a and b are integers', false],
                    ['(a + b)/2 equals a when a < b', false],
                    ['(a + b)/2 is always greater than b', false],
                ],
            ],
            [
                'name' => '[Board S4] Express a = 7/12 and b = 5/6 with a common denominator m = 72 to satisfy k₂ − k₁ > 6 (End-of-Chapter Ex Q13). What are k₁/72, k₂/72, and five rationals between them?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '7/12 = 42/72 and 5/6 = 60/72. Here k₂ − k₁ = 18 > 6. Five distinct rationals: 43/72, 44/72, 45/72, 46/72, 47/72.',
                'options' => [
                    ['42/72 and 60/72; e.g. 43/72, 44/72, 45/72, 46/72, 47/72', true],
                    ['42/72 and 48/72; e.g. 43/72, 44/72, 45/72, 46/72, 47/72', false],
                    ['35/72 and 60/72; e.g. 30/72, 31/72, 32/72, 33/72, 34/72', false],
                    ['42/72 and 50/72; e.g. 51/72, 52/72, 53/72, 54/72, 55/72', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Lothal Trade & Ratios, Section 3.1.2 & Ex Set 3.1): A merchant receives 15 copper ingots per 2 bags of spices. If he wants 120 copper ingots, how many bags of spices must he bring?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '120 ÷ 15 = 8 groups of 15 ingots. Bags needed = 8 × 2 = 16 bags.',
                'options' => [
                    ['16 bags', true],
                    ['12 bags', false],
                    ['18 bags', false],
                    ['15 bags', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Why q ≠ 0 in Rational Numbers, Think and Reflect p. 47): If a/b were defined with b = 0, say 5/0 = x, what equation would follow?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '5/0 = x implies 0 × x = 5, which is impossible because any number multiplied by 0 is 0 (Brahmagupta’s rule).',
                'options' => [
                    ['0 × x = 5, which is impossible since 0 × x = 0', true],
                    ['0 × x = 0, which gives x = 5', false],
                    ['5 × x = 0, which gives x = 0', false],
                    ['x = 1 always', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Cyclic Multiples of 142857, Section 3.6.2): Compute 142857 × 6 and verify what happens when you multiply 142857 by 7.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '142857 × 6 = 857142, and 142857 × 7 = 999999 (matching 7/7 = 0.999999… = 1).',
                'options' => [
                    ['857142 and 999999', true],
                    ['714285 and 999999', false],
                    ['857142 and 1000000', false],
                    ['571428 and 888888', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Numbers, Board Set-4', $questionsData);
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
