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

class Class10MathsChapter1RealNumbersBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 1: Real Numbers.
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
                'name' => 'Chapter 1: Real Numbers',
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
                'name' => '[Board S1] Every composite number can be factorised uniquely as a product of primes, except for the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 1.1 (Fundamental Theorem of Arithmetic), factorisation is unique apart from the order in which the prime factors occur.',
                'options' => [
                    ['order in which the prime factors occur', true],
                    ['number of prime factors', false],
                    ['largest prime factor', false],
                    ['smallest prime factor', false],
                ],
            ],
            [
                'name' => '[Board S1] The prime factorisation of 210 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '210 = 2 × 105 = 2 × 3 × 35 = 2 × 3 × 5 × 7.',
                'options' => [
                    ['2 × 3 × 5 × 7', true],
                    ['2² × 3 × 5', false],
                    ['2 × 3² × 7', false],
                    ['3 × 5 × 7', false],
                ],
            ],
            [
                'name' => '[Board S1] The exponent of 2 in the prime factorisation of 192 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '192 = 64 × 3 = 2⁶ × 3, so the exponent of 2 is 6.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S1] If HCF(a, b) = 8 and LCM(a, b) = 96, then a × b equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a × b = HCF(a, b) × LCM(a, b) = 8 × 96 = 768.',
                'options' => [
                    ['768', true],
                    ['104', false],
                    ['384', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] If p = 2² × 3³ × 5 and q = 2³ × 3² × 7, then HCF(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common primes with smallest powers: 2² × 3² = 36.',
                'options' => [
                    ['36', true],
                    ['18', false],
                    ['72', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] The LCM of the smallest prime number and the smallest composite number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Smallest prime = 2; smallest composite = 4. LCM(2, 4) = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] The HCF of two consecutive natural numbers is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two consecutive natural numbers are always coprime, so their HCF is 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['0', false],
                    ['the smaller number', false],
                ],
            ],
            [
                'name' => '[Board S1] If 9ⁿ ends with the digit 0 for some natural number n, which prime factor must it contain?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A number ending in 0 must be divisible by 10 = 2 × 5, so it must contain both 2 and 5.',
                'options' => [
                    ['Both 2 and 5', true],
                    ['Only 3', false],
                    ['Only 9', false],
                    ['Both 3 and 7', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following numbers is rational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√64 = 8, which is a rational integer.',
                'options' => [
                    ['√64', true],
                    ['√15', false],
                    ['π', false],
                    ['0.101101110…', false],
                ],
            ],
            [
                'name' => '[Board S1] Who authored Disquisitiones Arithmeticae containing the first correct proof of the Fundamental Theorem of Arithmetic?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Carl Friedrich Gauss proved it in Disquisitiones Arithmeticae.',
                'options' => [
                    ['Carl Friedrich Gauss', true],
                    ['Euclid', false],
                    ['Archimedes', false],
                    ['Isaac Newton', false],
                ],
            ],
            [
                'name' => '[Board S1] The product of a non-zero rational number and an irrational number is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As recalled in Section 1.3, the product of a non-zero rational and an irrational number is always irrational.',
                'options' => [
                    ['irrational', true],
                    ['rational', false],
                    ['zero', false],
                    ['a prime integer', false],
                ],
            ],
            [
                'name' => '[Board S1] If HCF(26, 169) = 13, then LCM(26, 169) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM = (26 × 169) ÷ 13 = 2 × 169 = 338.',
                'options' => [
                    ['338', true],
                    ['169', false],
                    ['26', false],
                    ['676', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following pairs is coprime?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'HCF(8, 15) = 1 (8 = 2³, 15 = 3 × 5), so (8, 15) is coprime.',
                'options' => [
                    ['(8, 15)', true],
                    ['(6, 9)', false],
                    ['(14, 21)', false],
                    ['(12, 18)', false],
                ],
            ],
            [
                'name' => '[Board S1] If a prime p divides 49k² (where p ≠ 7), then p definitely divides:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since p ≠ 7 is prime, p cannot divide 49, so p divides k² and hence divides k by Theorem 1.2.',
                'options' => [
                    ['k', true],
                    ['7', false],
                    ['k + 7', false],
                    ['p − 1', false],
                ],
            ],
            [
                'name' => '[Board S1] The total number of distinct prime factors of 300 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '300 = 2² × 3 × 5². Distinct prime factors are 2, 3, and 5 (total = 3).',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S1] If LCM(a, 18) = 36 and HCF(a, 18) = 2, then a equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = (36 × 2) ÷ 18 = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following expressions is composite?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 7 × 11 + 11 = 11 × (35 + 1) = 11 × 36, which is composite.',
                'options' => [
                    ['5 × 7 × 11 + 11', true],
                    ['17', false],
                    ['23', false],
                    ['29', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of two irrational numbers (3 + √2) and (3 − √2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(3 + √2) + (3 − √2) = 6, which is rational.',
                'options' => [
                    ['6 (rational)', true],
                    ['2√2 (irrational)', false],
                    ['0 (rational)', false],
                    ['9 − 2 (irrational)', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): 15ⁿ cannot end with the digit 0 for any natural number n. Reason (R): The prime factorisation of 15ⁿ is 3ⁿ × 5ⁿ, which does not contain 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and lacking prime factor 2 explains why 15ⁿ cannot end with 0.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): HCF(12, 15, 21) × LCM(12, 15, 21) = 12 × 15 × 21. Reason (R): HCF(p, q, r) × LCM(p, q, r) ≠ p × q × r in general.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 420 = 1260 ≠ 12 × 15 × 21 = 3780. So A is false and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Express 252 as a product of its prime factors in ascending exponential form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '252 = 2 × 126 = 2² × 63 = 2² × 3² × 7.',
                'options' => [
                    ['2² × 3² × 7', true],
                    ['2 × 3³ × 7', false],
                    ['2³ × 3 × 7', false],
                    ['2² × 3 × 7²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the HCF and LCM of 48 and 60 by prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '48 = 2⁴ × 3, 60 = 2² × 3 × 5. HCF = 12, LCM = 240.',
                'options' => [
                    ['HCF = 12, LCM = 240', true],
                    ['HCF = 6, LCM = 480', false],
                    ['HCF = 12, LCM = 120', false],
                    ['HCF = 24, LCM = 120', false],
                ],
            ],
            [
                'name' => '[Board S1] Check whether 8ⁿ can end with the digit 0 for any natural number n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8ⁿ = 2^(3n). It lacks prime factor 5, so it cannot end with 0.',
                'options' => [
                    ['No; 8ⁿ = 2^(3n) lacks prime factor 5', true],
                    ['Yes; for n = 5', false],
                    ['Yes; every cube ends in 0', false],
                    ['No; lacks prime factor 3', false],
                ],
            ],
            [
                'name' => '[Board S1] Explain why 3 × 7 × 11 + 7 is a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 × (33 + 1) = 7 × 34 = 2 × 7 × 17, so it has factors other than 1 and itself.',
                'options' => [
                    ['Factoring 7 gives 7 × 34 = 2 × 7 × 17 (more than two factors)', true],
                    ['Because it is an odd number', false],
                    ['Because 7 is a prime number', false],
                    ['Because it equals 7²', false],
                ],
            ],
            [
                'name' => '[Board S1] Given HCF(72, 120) = 24, find LCM(72, 120).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LCM = (72 × 120) ÷ 24 = 3 × 120 = 360.',
                'options' => [
                    ['360', true],
                    ['180', false],
                    ['720', false],
                    ['240', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find HCF and LCM of 84 and 126, and verify HCF × LCM = 84 × 126.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '84 = 2² × 3 × 7, 126 = 2 × 3² × 7. HCF = 42, LCM = 252. Product = 10584.',
                'options' => [
                    ['HCF = 42, LCM = 252; product = 10584', true],
                    ['HCF = 21, LCM = 504; product = 10584', false],
                    ['HCF = 42, LCM = 126; product = 5292', false],
                    ['HCF = 14, LCM = 252; product = 3528', false],
                ],
            ],
            [
                'name' => '[Board S1] Find HCF and LCM of 18, 24, and 36 by prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '18 = 2 × 3², 24 = 2³ × 3, 36 = 2² × 3². HCF = 6, LCM = 72.',
                'options' => [
                    ['HCF = 6, LCM = 72', true],
                    ['HCF = 3, LCM = 144', false],
                    ['HCF = 6, LCM = 36', false],
                    ['HCF = 12, LCM = 72', false],
                ],
            ],
            [
                'name' => '[Board S1] Prove that 5 + 2√3 is irrational, given that √3 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 5 + 2√3 = a/b, then √3 = (a − 5b)/(2b) (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 5 + 2√3 = a/b gives √3 = (a − 5b)/(2b) (rational), contradiction', true],
                    ['Because 5 + 2 = 7, it equals 7√3', false],
                    ['Rearranging gives √3 = 2a + 5b', false],
                    ['Any sum with 5 is rational', false],
                ],
            ],
            [
                'name' => '[Board S1] Prove that 6 − √5 is irrational, given that √5 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 6 − √5 = a/b, then √5 = (6b − a)/b (rational), contradicting √5 irrational.',
                'options' => [
                    ['Assuming 6 − √5 = a/b gives √5 = (6b − a)/b (rational), contradiction', true],
                    ['6 − √5 simplifies to 1', false],
                    ['Squaring proves it rational', false],
                    ['Rearranging gives √5 = 6a − b', false],
                ],
            ],
            [
                'name' => '[Board S1] Two bells toll every 15 minutes and 20 minutes. After how many minutes will they toll together again?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'LCM(15, 20) = 2² × 3 × 5 = 60 minutes.',
                'options' => [
                    ['60 minutes', true],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['120 minutes', false],
                ],
            ],
            [
                'name' => '[Board S1] Show that 1/√7 is irrational, given that √7 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assuming 1/√7 = a/b (a ≠ 0, b ≠ 0) gives √7 = b/a (rational), contradicting √7 irrational.',
                'options' => [
                    ['Assuming 1/√7 = a/b gives √7 = b/a (rational), contradiction', true],
                    ['Because numerator is 1, it is rational', false],
                    ['Squaring gives 1/7 so it is rational', false],
                    ['Every reciprocal is rational', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Prove step by step that √2 is irrational using Theorem 1.2 and proof by contradiction.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Assume √2 = a/b (coprime). Then 2b² = a² ⇒ 2 | a. Write a = 2c ⇒ b² = 2c² ⇒ 2 | b, contradicting coprimality.',
                'options' => [
                    ['2b² = a² gives 2 | a; substituting a = 2c gives b² = 2c², so 2 | b—contradicting coprimality', true],
                    ['Rounding √2 to 1.414 proves it irrational', false],
                    ['2 is even so its root cannot exist', false],
                    ['Assuming √2 = a/b gives a = 1 always', false],
                ],
            ],
            [
                'name' => '[Board S1] A fruit seller has 60 apples, 84 oranges, and 108 bananas. Packed into equal single-fruit boxes of maximum size, find (a) fruits/box, (b) total boxes, (c) LCM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '60 = 2²×3×5, 84 = 2²×3×7, 108 = 2²×3³. HCF = 12 fruits/box; total boxes = 5+7+9 = 21; LCM = 2²×3³×5×7 = 3780.',
                'options' => [
                    ['(a) 12, (b) 21 boxes, (c) 3780', true],
                    ['(a) 6, (b) 42 boxes, (c) 1890', false],
                    ['(a) 12, (b) 18 boxes, (c) 3780', false],
                    ['(a) 24, (b) 10 boxes, (c) 3780', false],
                ],
            ],
            [
                'name' => '[Board S1] Using the three-number formula from A Note to the Reader, find LCM(6, 15, 20) and HCF(6, 15, 20).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '6 = 2×3, 15 = 3×5, 20 = 2²×5. HCF = 1, LCM = 2²×3×5 = 60. Formula confirms LCM = (1800×1)÷(3×5×2) = 60.',
                'options' => [
                    ['HCF = 1, LCM = 60', true],
                    ['HCF = 3, LCM = 60', false],
                    ['HCF = 1, LCM = 120', false],
                    ['HCF = 2, LCM = 30', false],
                ],
            ],
            [
                'name' => '[Board S1] Show with complete factorisation that 5×7×11×13 + 13 and 6×5×4×3×2×1 + 6 are both composite.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '13 × (385 + 1) = 13 × 386; 6 × (120 + 1) = 6 × 121. Both have factors other than 1 and themselves.',
                'options' => [
                    ['13 × 386 and 6 × 121 (both have > 2 factors)', true],
                    ['13 × 385 and 6 × 120', false],
                    ['11 × 386 and 5 × 121', false],
                    ['Only the first is composite', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 — Library Stacks: 80 Maths books and 120 Science books arranged in equal single-subject stacks of max height. Find (i) 80, (ii) 120, (iii) max height & total stacks.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '80 = 2⁴ × 5, 120 = 2³ × 3 × 5. HCF = 40 books/stack; total stacks = 2 + 3 = 5.',
                'options' => [
                    ['(i) 2⁴×5, (ii) 2³×3×5, (iii) 40 books/stack, 5 stacks', true],
                    ['(i) 2⁴×5, (ii) 2³×3×5, (iii) 20 books/stack, 10 stacks', false],
                    ['(i) 2³×10, (ii) 2³×15, (iii) 40 books/stack, 6 stacks', false],
                    ['(i) 2⁴×5, (ii) 2²×3×5, (iii) 40 books/stack, 5 stacks', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 — Track Runners: Three runners take 10, 12, and 15 min per round (start 6:00 a.m.). Find (i) prime form of 12, (ii) HCF(10,12,15), (iii) next meeting time.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '12 = 2² × 3; HCF = 1; LCM(10,12,15) = 60 min → 7:00 a.m.',
                'options' => [
                    ['(i) 2²×3, (ii) 1, (iii) after 60 min at 7:00 a.m.', true],
                    ['(i) 2×3², (ii) 1, (iii) after 30 min at 6:30 a.m.', false],
                    ['(i) 2²×3, (ii) 2, (iii) after 60 min at 7:00 a.m.', false],
                    ['(i) 2²×3, (ii) 1, (iii) after 120 min at 8:00 a.m.', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 — Ending Digits: Students test 4ⁿ, 6ⁿ, and 20ⁿ (n ∈ N). Find (i) 4ⁿ, (ii) if 6ⁿ has factor 5, (iii) why 20ⁿ ends in 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4ⁿ = 2^(2n); No, 6ⁿ = 2ⁿ×3ⁿ lacks 5; Yes, 20ⁿ = 2^(2n)×5ⁿ has both 2 and 5.',
                'options' => [
                    ['(i) 2^(2n), (ii) No (only 2 and 3), (iii) Yes, 20ⁿ has both 2 and 5', true],
                    ['(i) 2^(2n), (ii) Yes, (iii) No', false],
                    ['(i) 4×n, (ii) No, (iii) Only for even n', false],
                    ['(i) 2^(2n), (ii) No, (iii) Lacks prime 3', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Real Numbers, Board Set-1', $questionsData);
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
