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

class Class9MathsChapter3WorldOfNumbersBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 3: The World of Numbers.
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
                'name' => '[Board S3] Near which river was the Ishango bone discovered?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: Found near the headwaters of the Nile River in the Democratic Republic of Congo.',
                'options' => [
                    ['Nile River', true],
                    ['Saraswati River', false],
                    ['Indus River', false],
                    ['Tigris River', false],
                ],
            ],
            [
                'name' => '[Board S3] Which ancient Indian text explicitly used expressions of quantities in powers of 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.2: The Ṛigveda explicitly used powers of 10.',
                'options' => [
                    ['Ṛigveda', true],
                    ['Śhulbasūtra', false],
                    ['Yoga Sutras', false],
                    ['Bakhśhālī Manuscript', false],
                ],
            ],
            [
                'name' => '[Board S3] In the Upanishads and Buddhist literature, what does "Śhūnyatā" mean?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2.1: Śhūnyatā means emptiness, nothingness, or zeroness.',
                'options' => [
                    ['Emptiness or nothingness (zeroness)', true],
                    ['Infinity', false],
                    ['Debt', false],
                    ['Doubling', false],
                ],
            ],
            [
                'name' => '[Board S3] Which sage discussed how śhūnyatā leads to control over mind, body, and senses in the Yoga Sutras (c. 3rd century BCE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2.1: Patanjali in the Yoga Sutras around the 3rd century BCE.',
                'options' => [
                    ['Patanjali', true],
                    ['Baudhāyana', false],
                    ['Mādhava', false],
                    ['Brahmagupta', false],
                ],
            ],
            [
                'name' => '[Board S3] In Brahmagupta’s arithmetic of integers, negative numbers represented:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3: Debts (Ṛiṇa) represented negative numbers.',
                'options' => [
                    ['Debts (Ṛiṇa)', true],
                    ['Fortunes (Dhana)', false],
                    ['Zeros (Śhūnya)', false],
                    ['Approximations (Asanna)', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate (−5) + (−4) (Section 3.3.1):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A debt plus a debt is a debt: (−5) + (−4) = −9.',
                'options' => [
                    ['−9', true],
                    ['−1', false],
                    ['9', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S3] The symbol ℚ for the set of rational numbers stands for:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: ℚ stands for quotient.',
                'options' => [
                    ['Quotient', true],
                    ['Quantity', false],
                    ['Quadratic', false],
                    ['Quarter', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the simplest (co-prime) form of 12/30 (Section 3.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Divide numerator and denominator by HCF 6: 12/30 = 2/5.',
                'options' => [
                    ['2/5', true],
                    ['6/15', false],
                    ['4/10', false],
                    ['3/10', false],
                ],
            ],
            [
                'name' => '[Board S3] Under which operation are rational numbers closed ONLY when zero is excluded as the second number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: Rational numbers are closed under division, provided one does not divide by zero.',
                'options' => [
                    ['Division', true],
                    ['Addition', false],
                    ['Subtraction', false],
                    ['Multiplication', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following equals |0|?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Example 1: The distance of 0 from 0 on the number line is 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['Undefined', false],
                ],
            ],
            [
                'name' => '[Board S3] The decimal expansion of 3/8 (Example 2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/8 = 3/2³ = 375/1000 = 0.375.',
                'options' => [
                    ['0.375', true],
                    ['0.385', false],
                    ['0.325', false],
                    ['0.333…', false],
                ],
            ],
            [
                'name' => '[Board S3] The decimal expansion of 5/11 (Example 3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/11 = 0.454545… = 0.45̄.',
                'options' => [
                    ['0.45̄', true],
                    ['0.54̄', false],
                    ['0.45', false],
                    ['0.455…', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the maximum number of distinct non-zero remainders when dividing 1 by 7 in long division?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.1: Possible non-zero remainders are 1, 2, 3, 4, 5, and 6 — that is, 6 remainders.',
                'options' => [
                    ['6', true],
                    ['7', false],
                    ['5', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] The union of the set of rational numbers and the set of irrational numbers is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6: Real Numbers (ℝ).',
                'options' => [
                    ['Real Numbers (ℝ)', true],
                    ['Integers (ℤ)', false],
                    ['Natural Numbers (ℕ)', false],
                    ['Imaginary Numbers', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following decimals is non-terminating and non-repeating (irrational)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1.01001000100001… has an increasing number of zeros between 1s, so no single block repeats.',
                'options' => [
                    ['1.01001000100001…', true],
                    ['0.33333…', false],
                    ['0.1234512345…', false],
                    ['0.142857142857…', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert 12.6 into simplest p/q form (End-of-Chapter Ex Q3i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12.6 = 126/10 = 63/5.',
                'options' => [
                    ['63/5', true],
                    ['126/100', false],
                    ['63/10', false],
                    ['12/6', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert 0.23̄ into simplest p/q form (End-of-Chapter Ex Q3v).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Let x = 0.23̄; 100x = 23.23̄; 99x = 23 ⇒ x = 23/99.',
                'options' => [
                    ['23/99', true],
                    ['23/100', false],
                    ['23/90', false],
                    ['2/9', false],
                ],
            ],
            [
                'name' => '[Board S3] In which century did Mādhava of Sangamagrama discover the infinite series for π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.3: 14th century (launching the Kerala School of Mathematics).',
                'options' => [
                    ['14th century', true],
                    ['7th century', false],
                    ['18th century', false],
                    ['5th century', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Every integer is a rational number. Reason (R): Any integer n can be expressed in the form n/1, where n and 1 are integers and 1 ≠ 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R correctly explains A (Section 3.4).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): The fraction 1/2 is equivalent to 3/9. Reason (R): Two rational numbers a/b and c/d are equal if ad = bc.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (1 × 9 = 9 ≠ 2 × 3 = 6; note 3/9 = 1/3, not 1/2). R is true (Section 3.4).',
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
                'name' => '[Board S3] Convert 2/9 into a decimal by long division (End-of-Chapter Ex Q1ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 ÷ 9 = 0.2222… = 0.2̄ (non-terminating repeating).',
                'options' => [
                    ['0.2̄ (non-terminating repeating)', true],
                    ['0.22 (terminating)', false],
                    ['0.9̄ (non-terminating repeating)', false],
                    ['0.45̄ (non-terminating repeating)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the sum: 7/12 + 5/8 (Ex Set 3.3 Q2ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LCM(12, 8) = 24. 14/24 + 15/24 = 29/24.',
                'options' => [
                    ['29/24', true],
                    ['12/20', false],
                    ['27/24', false],
                    ['19/24', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the difference: 11/8 − 3/4 (Ex Set 3.3 Q3ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '11/8 − 6/8 = 5/8.',
                'options' => [
                    ['5/8', true],
                    ['8/4', false],
                    ['7/8', false],
                    ['3/8', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the product: (7/11) × (5/8) (Ex Set 3.3 Q4ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(7 × 5)/(11 × 8) = 35/88.',
                'options' => [
                    ['35/88', true],
                    ['12/19', false],
                    ['56/55', false],
                    ['35/19', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the quotient: (7/11) ÷ (5/8) (Ex Set 3.3 Q5ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(7/11) × (8/5) = 56/55.',
                'options' => [
                    ['56/55', true],
                    ['35/88', false],
                    ['55/56', false],
                    ['15/16', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find the decimal expansion of 10/3 and 11/12 (Think and Reflect, Section 3.6.1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10/3 = 3.333… = 3.3̄ and 11/12 = 0.91666… = 0.916̄.',
                'options' => [
                    ['3.3̄ and 0.916̄', true],
                    ['3.3 and 0.916', false],
                    ['3.3̄ and 0.916̅', false],
                    ['3.03̄ and 0.916̄', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the product: (−4/7) × (5/14) in simplest form (Ex Set 3.3 Q4iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−20/98 = −10/49.',
                'options' => [
                    ['−10/49', true],
                    ['10/49', false],
                    ['−20/49', false],
                    ['−5/28', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert 0.0120 into the simplest form p/q (End-of-Chapter Ex Q3ii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '0.0120 = 12/1000 = 3/250.',
                'options' => [
                    ['3/250', true],
                    ['3/25', false],
                    ['12/100', false],
                    ['6/500', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert 2.05̄ (only 5 repeats) into the simplest form p/q (End-of-Chapter Ex Q3vi).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let x = 2.05̄. 10x = 20.5̄, 100x = 205.5̄. Subtract: 90x = 185 ⇒ x = 185/90 = 37/18.',
                'options' => [
                    ['37/18', true],
                    ['41/20', false],
                    ['205/99', false],
                    ['37/19', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the equality rule ad = bc, check which pair is NOT equal (Ex Set 3.3 Q1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2×6 = 3×4 (12=12), 5×8 = 4×10 (40=40), −3×10 = −6×5 (−30=−30), whereas 9/3 = 3 ≠ 6.',
                'options' => [
                    ['9/3 and 6', true],
                    ['2/3 and 4/6', false],
                    ['5/4 and 10/8', false],
                    ['−3/5 and −6/10', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following sets of three distinct rational numbers lies strictly between −1/2 and 1/4 (Ex Set 3.4 Q2)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−1/2 = −4/8 and 1/4 = 2/8. Between them lie −3/8, −2/8 (−1/4), −1/8, 0, 1/8.',
                'options' => [
                    ['−3/8, −1/8, 1/8', true],
                    ['−5/8, 0, 1/8', false],
                    ['−1/4, 0, 3/8', false],
                    ['−1/2, 0, 1/4', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Convert 2.125̄ (only 5 repeats) into the simplest form p/q (End-of-Chapter Ex Q3vii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let x = 2.125̄. 100x = 212.5̄, 1000x = 2125.5̄. Subtract: 900x = 1913 ⇒ x = 1913/900.',
                'options' => [
                    ['1913/900', true],
                    ['2125/999', false],
                    ['1913/990', false],
                    ['17/8', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert 3.125̄ (only 5 repeats) into the simplest form p/q (End-of-Chapter Ex Q3viii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '100x = 312.5̄, 1000x = 3125.5̄. Subtract: 900x = 2813 ⇒ x = 2813/900.',
                'options' => [
                    ['2813/900', true],
                    ['2813/990', false],
                    ['3125/999', false],
                    ['25/8', false],
                ],
            ],
            [
                'name' => '[Board S3] In End-of-Chapter Ex Q13, let a = 7/12 and b = 5/6. To find n distinct rational numbers with the same denominator m and integer numerators between k₁/m and k₂/m, why is k₂ − k₁ > n + 1 required?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Strictly between integers k₁ and k₂, there are (k₂ − k₁ − 1) integers. To have at least n (or more than n) integers strictly between them, k₂ − k₁ − 1 > n, i.e., k₂ − k₁ > n + 1.',
                'options' => [
                    ['Because there are (k₂ − k₁ − 1) integers strictly between k₁ and k₂', true],
                    ['Because k₁ and k₂ must both be even', false],
                    ['Because m must be a prime number', false],
                    ['Because k₂ − k₁ must equal n', false],
                ],
            ],
            [
                'name' => '[Board S3] In the square root spiral (Fig. 3.14, End-of-Chapter Ex Q16), each new right triangle adds a perpendicular leg of length 1 unit. What are the lengths of the first six hypotenuses?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Using Baudhāyana–Pythagoras Theorem repeatedly starting from legs 1 and 1: √2, √3, √4 (= 2), √5, √6, √7.',
                'options' => [
                    ['√2, √3, 2, √5, √6, √7', true],
                    ['2, 3, 4, 5, 6, 7', false],
                    ['√2, √4, √6, √8, √10, √12', false],
                    ['1, √2, √3, √5, √8, √13', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Debt Removal Analogy, Think and Reflect p. 46): Suppose someone takes away (−) four of your debts, each worth ₹3 (represented as −3). Write the integer equation and your net change in wealth.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(−3) × (−4) = +12. You are effectively ₹12 richer.',
                'options' => [
                    ['(−3) × (−4) = +12 (₹12 richer)', true],
                    ['(−3) × (−4) = −12 (₹12 poorer)', false],
                    ['(−3) × 4 = −12 (₹12 richer)', false],
                    ['3 + 4 = +7 (₹7 richer)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Converting Terminating Decimals, End-of-Chapter Ex Q10): A terminating decimal has its last non-zero digit in the 4th decimal place (e.g., 0.0005). Express it as p/10⁴ with p not divisible by 10. When reduced to lowest terms, is the denominator always divisible by 2⁴ or 5⁴?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Since p is not divisible by 10, p cannot be divisible by BOTH 2 and 5. Thus at least one of 2⁴ or 5⁴ remains completely uncancelled in the denominator.',
                'options' => [
                    ['Yes, because p cannot be divisible by both 2 and 5', true],
                    ['No, both 2⁴ and 5⁴ can always be cancelled', false],
                    ['Only 2⁴ remains; 5⁴ always cancels', false],
                    ['Only 5⁴ remains; 2⁴ always cancels', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Cyclic Multiples of 142857, Section 3.6.2): Compute 142857 × 2 and 142857 × 5. Notice how the digits simply shift in a cyclic circle!',
                'description' => $secE,
                'marks' => 4,
                'solution' => '142857 × 2 = 285714 and 142857 × 5 = 714285.',
                'options' => [
                    ['285714 and 714285', true],
                    ['428571 and 857142', false],
                    ['285714 and 571428', false],
                    ['571428 and 714285', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Numbers, Board Set-3', $questionsData);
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
