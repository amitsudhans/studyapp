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

class Class9MathsChapter3WorldOfNumbersBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 3: The World of Numbers.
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
                'name' => '[Board S1] Which set of numbers arose from the simple act of one-to-one correspondence in counting?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1: Matching one pebble to one cow gave birth to the Natural Numbers ℕ = {1, 2, 3, 4, …}.',
                'options' => [
                    ['Natural Numbers (ℕ)', true],
                    ['Integers (ℤ)', false],
                    ['Rational Numbers (ℚ)', false],
                    ['Irrational Numbers (𝕀)', false],
                ],
            ],
            [
                'name' => '[Board S1] How many distinct notches are carved on the Lebombo Bone?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.1: The Lebombo Bone features 29 distinct, deliberately-carved uniformly-sized notches.',
                'options' => [
                    ['29', true],
                    ['19', false],
                    ['31', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S1] In the Vedas, what name was given to the power of ten equal to 10¹²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.1.2: In the Vedas, names were given to powers of 10 up to 10¹², which was called parārdha.',
                'options' => [
                    ['Parārdha', true],
                    ['Tallakṣhaṇa', false],
                    ['Śhūnya', false],
                    ['Bindu', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian manuscript features a bold dot (bindu) to represent zero?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2.2: The Bakhśhālī Manuscript features a bold dot (bindu) used to represent zero.',
                'options' => [
                    ['Bakhśhālī Manuscript', true],
                    ['Śhulbasūtra', false],
                    ['Lalitavistara', false],
                    ['Yoga Sutras', false],
                ],
            ],
            [
                'name' => '[Board S1] In Brahmagupta’s Brāhmasphuṭasiddhānta (628 CE), how is zero explicitly defined?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.2.2: Brahmagupta defined zero as the result of subtracting a number from itself: a − a = 0.',
                'options' => [
                    ['a − a = 0', true],
                    ['a + a = 0', false],
                    ['a ÷ a = 0', false],
                    ['a − 0 = 0', false],
                ],
            ],
            [
                'name' => '[Board S1] The symbol ℤ for the set of integers comes from the German word "Zahlen", which means:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3: ℤ comes from the German word Zahlen, meaning numbers.',
                'options' => [
                    ['Numbers', true],
                    ['Zero', false],
                    ['Debts', false],
                    ['Quotients', false],
                ],
            ],
            [
                'name' => '[Board S1] According to Brahmagupta’s laws, the product of two debts (negative numbers) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.3.1: The product of two debts is a fortune, i.e., (−3) × (−4) = 12.',
                'options' => [
                    ['A fortune (positive)', true],
                    ['A debt (negative)', false],
                    ['Zero', false],
                    ['Undefined', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate (−12) × 5 using Brahmagupta’s laws (Ex Set 3.2 Q3i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The product of a debt and a fortune is a debt: (−12) × 5 = −60.',
                'options' => [
                    ['−60', true],
                    ['60', false],
                    ['−7', false],
                    ['−17', false],
                ],
            ],
            [
                'name' => '[Board S1] Two rational numbers a/b and c/d are equal if:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.4: Equality law states a/b = c/d if ad = bc.',
                'options' => [
                    ['ad = bc', true],
                    ['ac = bd', false],
                    ['ab = cd', false],
                    ['a + d = b + c', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the absolute value of −5/3 (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|−5/3| = 5/3 because absolute value represents distance from 0 on the number line.',
                'options' => [
                    ['5/3', true],
                    ['−5/3', false],
                    ['3/5', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] Who gave the first proof of the irrationality of √2 using proof by contradiction?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.1: Hippasus (c. 400 BCE) of the Pythagorean school gave the first proof that √2 is irrational.',
                'options' => [
                    ['Hippasus', true],
                    ['Johann Lambert', false],
                    ['Brahmagupta', false],
                    ['Mādhava', false],
                ],
            ],
            [
                'name' => '[Board S1] Which mathematician formally proved in 1761 that π is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.3: Johann Lambert proved in 1761 that π is irrational.',
                'options' => [
                    ['Johann Lambert', true],
                    ['Āryabhaṭa', false],
                    ['Baudhāyana', false],
                    ['Hippasus', false],
                ],
            ],
            [
                'name' => '[Board S1] Which fractional approximation of π (= 3.1416) was given by Āryabhaṭa in 499 CE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.5.3: Āryabhaṭa gave 3927/1250 = 3.1416 as an asanna (approximation) of π.',
                'options' => [
                    ['3927/1250', true],
                    ['22/7', false],
                    ['355/113', false],
                    ['314/100', false],
                ],
            ],
            [
                'name' => '[Board S1] A rational number p/q in its lowest terms (q ≠ 0) has a terminating decimal expansion precisely when the prime factors of q are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.1: Only 2, only 5, or both 2 and 5 so the denominator can be made a power of 10.',
                'options' => [
                    ['Only 2, only 5, or both 2 and 5', true],
                    ['Only 2 and 3', false],
                    ['Only odd primes', false],
                    ['Any prime other than 7', false],
                ],
            ],
            [
                'name' => '[Board S1] The repeating block of digits in the decimal expansion of 1/7 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.6.2: 1/7 = 0.142857142857… = 0.142857̄.',
                'options' => [
                    ['142857', true],
                    ['142875', false],
                    ['076923', false],
                    ['428571', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following numbers is rational (Ex Set 3.5 Q3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√81 = 9 = 9/1 is rational, whereas √12, π, and 1.010010001… are irrational.',
                'options' => [
                    ['√81', true],
                    ['√12', false],
                    ['π', false],
                    ['1.01001000100001…', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of the fraction equal to 0.6̄ (Example 5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Let x = 0.6̄, 10x = 6.6̄, 9x = 6, so x = 6/9 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['3/5', false],
                    ['6/10', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] Which symbol denotes the new dimension of Imaginary Numbers introduced to represent √−1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 3.7: Imaginary numbers are denoted by the letter i.',
                'options' => [
                    ['i', true],
                    ['e', false],
                    ['π', false],
                    ['ℕ', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): Between any two distinct rational numbers, there exist infinitely many rational numbers. Reason (R): The average (a + b)/2 of two rational numbers a and b is always a rational number lying strictly between a and b.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains the density of rational numbers (Section 3.4.2).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): The decimal expansion of 4/15 is terminating. Reason (R): The denominator 15 has prime factorisation 3 × 5, which includes the prime factor 3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (4/15 = 0.26̄ is non-terminating repeating because of factor 3). R is true.',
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
                'name' => '[Board S1] A merchant in the port city of Lothal receives 15 copper ingots for every 2 bags of spices. If he brings 12 bags of spices, how many copper ingots will he leave with (Ex Set 3.1 Q1)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12 bags = 6 pairs of 2 bags. Ingots = 6 × 15 = 90.',
                'options' => [
                    ['90 copper ingots', true],
                    ['75 copper ingots', false],
                    ['105 copper ingots', false],
                    ['60 copper ingots', false],
                ],
            ],
            [
                'name' => '[Board S1] The temperature in Ladakh is 4 °C at noon. By midnight, it drops by 15 °C. What is the midnight temperature (Ex Set 3.2 Q1)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 − 15 = −11 °C.',
                'options' => [
                    ['−11 °C', true],
                    ['11 °C', false],
                    ['−19 °C', false],
                    ['−9 °C', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify the expression: (−1/4) + (5/12) (Ex Set 3.4 Q3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(−3/12) + (5/12) = 2/12 = 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/3', false],
                    ['−1/6', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the distance between −4 and 3 on the number line using |a − b| (Fig. 3.8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '|3 − (−4)| = |7| = 7 units.',
                'options' => [
                    ['7 units', true],
                    ['1 unit', false],
                    ['−7 units', false],
                    ['5 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Without performing division, state whether 18/125 is terminating or non-terminating, and if terminating, the number of decimal places (End-of-Chapter Ex Q11).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '125 = 5³ (only prime factor 5). Multiply by 2³/2³ to get 144/1000 = 0.144 → terminating, 3 decimal places.',
                'options' => [
                    ['Terminating, 3 decimal places', true],
                    ['Terminating, 2 decimal places', false],
                    ['Terminating, 4 decimal places', false],
                    ['Non-terminating repeating', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A spice trader takes a loan (debt) of ₹850, makes a profit (fortune) of ₹1,200, and then incurs a loss of ₹450 (Ex Set 3.2 Q2). What is his final financial standing?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−850 + 1200 + (−450) = 350 − 450 = −100 (a debt of ₹100).',
                'options' => [
                    ['−₹100 (a debt of ₹100)', true],
                    ['+₹100 (a fortune of ₹100)', false],
                    ['−₹200 (a debt of ₹200)', false],
                    ['₹0 (neither debt nor fortune)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the rational number x such that (5/6)(x + 3/5) = (5/6)x + 1/2 (Ex Set 3.3 Q8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By distributivity, (5/6)(x + 3/5) = (5/6)x + (5/6)(3/5) = (5/6)x + 1/2. This is an identity true for every rational number x.',
                'options' => [
                    ['True for every rational number x', true],
                    ['Only x = 0', false],
                    ['Only x = 1', false],
                    ['No rational number x satisfies it', false],
                ],
            ],
            [
                'name' => '[Board S1] A tailor has 15¾ metres of fine silk. If one kurta requires 2¼ metres of silk, how many kurtas can he make (Ex Set 3.4 Q4)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(63/4) ÷ (9/4) = 63/9 = 7 kurtas.',
                'options' => [
                    ['7 kurtas', true],
                    ['6 kurtas', false],
                    ['8 kurtas', false],
                    ['9 kurtas', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify using the distributive property: (7/9)(6/7 − 3/4) (Ex Set 3.3 Q7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(7/9)(6/7) − (7/9)(3/4) = 2/3 − 7/12 = 8/12 − 7/12 = 1/12.',
                'options' => [
                    ['1/12', true],
                    ['1/6', false],
                    ['7/36', false],
                    ['5/12', false],
                ],
            ],
            [
                'name' => '[Board S1] Convert 0.45̄ into the simplest form p/q (Example 6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let x = 0.45̄; 100x = 45.45̄; 99x = 45 → x = 45/99 = 5/11.',
                'options' => [
                    ['5/11', true],
                    ['9/20', false],
                    ['45/100', false],
                    ['5/9', false],
                ],
            ],
            [
                'name' => '[Board S1] If x/3 + x/5 = 16/15, find the rational number x (End-of-Chapter Ex Q8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(5x + 3x)/15 = 16/15 → 8x = 16 → x = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['1/2', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Convert the general repeating decimal 2.357̄ (only 7 repeats) into the simplest form p/q (Example 8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let x = 2.357̄. 100x = 235.7̄, 1000x = 2357.7̄. Subtract: 900x = 2122 → x = 2122/900 = 1061/450.',
                'options' => [
                    ['1061/450', true],
                    ['2122/990', false],
                    ['1061/495', false],
                    ['2357/999', false],
                ],
            ],
            [
                'name' => '[Board S1] Convert the general repeating decimal 2.4537̄ (37 repeats) into the simplest form p/q (Example 9).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '100x = 245.37̄, 10000x = 24537.37̄. Subtract: 9900x = 24292 → x = 24292/9900 = 6073/2475.',
                'options' => [
                    ['6073/2475', true],
                    ['6073/2500', false],
                    ['24292/9000', false],
                    ['24537/9900', false],
                ],
            ],
            [
                'name' => '[Board S1] In Hippasus’s proof by contradiction that √2 is irrational, we assume √2 = p/q (p, q co-prime) and get 2q² = p². What contradiction is reached?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'p² = 2q² implies p is even (p = 2k), which gives q² = 2k² so q is also even. Thus p and q share a common factor 2, contradicting that p/q is in simplest (co-prime) form.',
                'options' => [
                    ['Both p and q are even, contradicting that p and q are co-prime', true],
                    ['p must be odd and q must be even', false],
                    ['q becomes equal to zero', false],
                    ['p² becomes negative', false],
                ],
            ],
            [
                'name' => '[Board S1] Let a and b be two non-zero rational numbers such that a + 1/b = 0 (End-of-Chapter Ex Q9). Determine the value and sign of ab.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Multiply both sides by b (since b ≠ 0): ab + 1 = 0 ⇒ ab = −1, which is strictly negative.',
                'options' => [
                    ['ab = −1, so ab is negative', true],
                    ['ab = +1, so ab is positive', false],
                    ['ab = 0, so ab is neither positive nor negative', false],
                    ['Cannot be determined without numerical values', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (The Ishango Bone, Section 3.1.1): One column of the Ishango bone groups notches into 11, 13, 17, and 19. Identify the property common to these numbers and list the next three numbers in the pattern.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'These are prime numbers between 10 and 20. The next three prime numbers are 23, 29, and 31.',
                'options' => [
                    ['Prime numbers; next three are 23, 29, 31', true],
                    ['Odd numbers; next three are 21, 23, 25', false],
                    ['Prime numbers; next three are 23, 27, 29', false],
                    ['Composite numbers; next three are 21, 25, 27', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Mādhava’s Infinite Series, Section 3.5.3): Mādhava expressed π as 4 × (1 − 1/3 + 1/5 − 1/7 + …). Using the first four terms of the series, find the approximate value of π.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '1 − 1/3 + 1/5 − 1/7 = (105 − 35 + 21 − 15)/105 = 76/105. Multiply by 4: 304/105 ≈ 2.895.',
                'options' => [
                    ['304/105 (≈ 2.895)', true],
                    ['4/3 (≈ 1.333)', false],
                    ['355/113 (≈ 3.142)', false],
                    ['22/7 (≈ 3.143)', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Magic of Cyclic Numbers, Section 3.6.2): The repeating block of 1/7 is the cyclic number 142857. Find the product 142857 × 4 and the corresponding fraction whose decimal begins with that block.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '142857 × 4 = 571428, which is the repeating block of 4/7 = 0.571428̄.',
                'options' => [
                    ['571428 (repeats in 4/7)', true],
                    ['428571 (repeats in 3/7)', false],
                    ['714285 (repeats in 5/7)', false],
                    ['285714 (repeats in 2/7)', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Numbers, Board Set-1', $questionsData);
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
