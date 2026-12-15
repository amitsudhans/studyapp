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

class Class10MathsChapter1RealNumbersBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 1: Real Numbers.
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
                'name' => '[Board S3] If x = 2³ × 3 × 5² and y = 2² × 3³ × 5, then HCF(x, y) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Smallest powers of common primes: 2² × 3 × 5 = 60.',
                'options' => [
                    ['60', true],
                    ['30', false],
                    ['120', false],
                    ['180', false],
                ],
            ],
            [
                'name' => '[Board S3] The prime factorisation of 220 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '220 = 4 × 55 = 2² × 5 × 11.',
                'options' => [
                    ['2² × 5 × 11', true],
                    ['2 × 5² × 11', false],
                    ['2² × 3 × 11', false],
                    ['2³ × 5 × 11', false],
                ],
            ],
            [
                'name' => '[Board S3] The exponent of 3 in the prime factorisation of 162 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '162 = 2 × 81 = 2 × 3⁴, so the exponent of 3 is 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['2', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S3] If HCF(a, b) = 15 and LCM(a, b) = 90, then a × b equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a × b = 15 × 90 = 1350.',
                'options' => [
                    ['1350', true],
                    ['105', false],
                    ['675', false],
                    ['2700', false],
                ],
            ],
            [
                'name' => '[Board S3] If p = a²b⁵ and q = a⁴b³ (a, b primes), then LCM(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Greatest powers: a⁴b⁵.',
                'options' => [
                    ['a⁴b⁵', true],
                    ['a²b³', false],
                    ['a⁶b⁸', false],
                    ['a⁴b³', false],
                ],
            ],
            [
                'name' => '[Board S3] The HCF of 9 and 25 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 = 3² and 25 = 5² share no common prime factor, so HCF = 1.',
                'options' => [
                    ['1', true],
                    ['3', false],
                    ['5', false],
                    ['225', false],
                ],
            ],
            [
                'name' => '[Board S3] The LCM of 12 and 18 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 = 2² × 3, 18 = 2 × 3² → LCM = 2² × 3² = 36.',
                'options' => [
                    ['36', true],
                    ['6', false],
                    ['72', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S3] For any natural number n, the units digit of 5ⁿ is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every positive integer power of 5 ends in the digit 5.',
                'options' => [
                    ['5', true],
                    ['0', false],
                    ['1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of these is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√19 is irrational because 19 is prime.',
                'options' => [
                    ['√19', true],
                    ['√100', false],
                    ['9/4', false],
                    ['0.375', false],
                ],
            ],
            [
                'name' => '[Board S3] Which mathematician is famously called the "Prince of Mathematicians"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.2 refers to Carl Friedrich Gauss as the "Prince of Mathematicians".',
                'options' => [
                    ['Carl Friedrich Gauss', true],
                    ['Euclid', false],
                    ['Pythagoras', false],
                    ['Aryabhata', false],
                ],
            ],
            [
                'name' => '[Board S3] The quotient of a non-zero rational number divided by an irrational number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As stated in Section 1.3, the quotient of a non-zero rational and irrational number is irrational.',
                'options' => [
                    ['irrational', true],
                    ['rational', false],
                    ['zero', false],
                    ['a natural number', false],
                ],
            ],
            [
                'name' => '[Board S3] Given HCF(45, 75) = 15, LCM(45, 75) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM = (45 × 75) ÷ 15 = 3 × 75 = 225.',
                'options' => [
                    ['225', true],
                    ['150', false],
                    ['300', false],
                    ['450', false],
                ],
            ],
            [
                'name' => '[Board S3] Which pair of numbers has HCF = 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'HCF(11, 16) = 1.',
                'options' => [
                    ['(11, 16)', true],
                    ['(10, 15)', false],
                    ['(9, 12)', false],
                    ['(14, 28)', false],
                ],
            ],
            [
                'name' => '[Board S3] By Theorem 1.2, if prime 7 divides r² (r ∈ Z⁺), then 7 divides:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem 1.2 gives directly that 7 divides r.',
                'options' => [
                    ['r', true],
                    ['r + 1', false],
                    ['r − 3', false],
                    ['2r − 1', false],
                ],
            ],
            [
                'name' => '[Board S3] How many distinct prime factors does 180 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180 = 2² × 3² × 5 → 3 distinct prime factors (2, 3, 5).',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S3] If HCF(a, 14) = 2 and LCM(a, 14) = 42, then a equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = (2 × 42) ÷ 14 = 6.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S3] Which number equals 7 × 11 × 23?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 × 11 × 23 = 77 × 23 = 1771 (listed in Section 1.2).',
                'options' => [
                    ['1771', true],
                    ['5313', false],
                    ['8232', false],
                    ['10626', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify (√7 + 2)(√7 − 2):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 − 4 = 3 (rational).',
                'options' => [
                    ['3 (rational)', true],
                    ['11 (rational)', false],
                    ['7 − 2√7 (irrational)', false],
                    ['√7 (irrational)', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 2 × 3 × 5 × 7 + 5 is a composite number. Reason (R): It can be written as 5 × (2 × 3 × 7 + 1) = 5 × 43, having factors other than 1 and itself.',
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
            [
                'name' => '[Board S3] Assertion (A): Every irrational number can be written in the form p/q (p, q ∈ Z, q ≠ 0). Reason (R): √2, √3, and π are examples of irrational numbers.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (by definition irrational numbers cannot be written as p/q). R is true.',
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
                'name' => '[Board S3] Express 396 as a product of its prime factors in ascending exponential form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '396 = 4 × 99 = 2² × 3² × 11.',
                'options' => [
                    ['2² × 3² × 11', true],
                    ['2 × 3³ × 11', false],
                    ['2² × 3 × 11²', false],
                    ['2³ × 3² × 11', false],
                ],
            ],
            [
                'name' => '[Board S3] Find HCF and LCM of 56 and 84 by prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '56 = 2³ × 7, 84 = 2² × 3 × 7. HCF = 28, LCM = 168.',
                'options' => [
                    ['HCF = 28, LCM = 168', true],
                    ['HCF = 14, LCM = 336', false],
                    ['HCF = 28, LCM = 84', false],
                    ['HCF = 7, LCM = 168', false],
                ],
            ],
            [
                'name' => '[Board S3] Check whether 21ⁿ can end with the digit 0 for any natural number n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '21ⁿ = 3ⁿ × 7ⁿ lacks both 2 and 5, so it cannot end with 0.',
                'options' => [
                    ['No; 21ⁿ = 3ⁿ × 7ⁿ lacks prime factors 2 and 5', true],
                    ['Yes; for n = 10', false],
                    ['Yes; for n = 5', false],
                    ['No; lacks only factor 3', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain why 3 × 5 × 11 + 5 is a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 × (33 + 1) = 5 × 34 = 2 × 5 × 17, having factors other than 1 and itself.',
                'options' => [
                    ['Factoring 5 gives 5 × 34 = 2 × 5 × 17', true],
                    ['Because it is divisible by 3', false],
                    ['Because adding 5 makes a prime', false],
                    ['Because it equals 5²', false],
                ],
            ],
            [
                'name' => '[Board S3] Given HCF(160, 240) = 80, find LCM(160, 240).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LCM = (160 × 240) ÷ 80 = 2 × 240 = 480.',
                'options' => [
                    ['480', true],
                    ['320', false],
                    ['640', false],
                    ['240', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find HCF and LCM of 72 and 108, and verify HCF × LCM = 72 × 108.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '72 = 2³ × 3², 108 = 2² × 3³. HCF = 36, LCM = 216. Product = 7776.',
                'options' => [
                    ['HCF = 36, LCM = 216; product = 7776', true],
                    ['HCF = 18, LCM = 432; product = 7776', false],
                    ['HCF = 36, LCM = 108; product = 3888', false],
                    ['HCF = 12, LCM = 216; product = 2592', false],
                ],
            ],
            [
                'name' => '[Board S3] Find HCF and LCM of 20, 30, and 45 by prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '20 = 2² × 5, 30 = 2 × 3 × 5, 45 = 3² × 5. HCF = 5, LCM = 2² × 3² × 5 = 180.',
                'options' => [
                    ['HCF = 5, LCM = 180', true],
                    ['HCF = 5, LCM = 90', false],
                    ['HCF = 10, LCM = 180', false],
                    ['HCF = 1, LCM = 360', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove that 4 + 5√2 is irrational, given that √2 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 4 + 5√2 = a/b, then √2 = (a − 4b)/(5b) (rational), contradicting √2 irrational.',
                'options' => [
                    ['Assuming 4 + 5√2 = a/b gives √2 = (a − 4b)/(5b) (rational), contradiction', true],
                    ['4 + 5 = 9 so it equals 9√2', false],
                    ['Rearranging gives √2 = 5a + 4b', false],
                    ['Any sum with 4 is rational', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove that 10 − √3 is irrational, given that √3 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 10 − √3 = a/b, then √3 = (10b − a)/b (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 10 − √3 = a/b gives √3 = (10b − a)/b (rational), contradiction', true],
                    ['10 − √3 equals 7', false],
                    ['Rearranging gives √3 = 10a + b', false],
                    ['Squaring proves it rational', false],
                ],
            ],
            [
                'name' => '[Board S3] Two sprinklers turn on every 20 minutes and 25 minutes. After how many minutes will they turn on together again?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'LCM(20, 25) = 2² × 5² = 100 minutes.',
                'options' => [
                    ['100 minutes', true],
                    ['50 minutes', false],
                    ['75 minutes', false],
                    ['200 minutes', false],
                ],
            ],
            [
                'name' => '[Board S3] Show that 3/√5 is irrational, given that √5 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 3/√5 = a/b (a ≠ 0), then √5 = 3b/a (rational), contradicting √5 irrational.',
                'options' => [
                    ['Assuming 3/√5 = a/b gives √5 = 3b/a (rational), contradiction', true],
                    ['Because 3 is prime, 3/√5 is rational', false],
                    ['Squaring gives 9/5, proving it rational', false],
                    ['Every fraction with a prime numerator is rational', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Prove step by step that √5 is irrational using Theorem 1.2 and proof by contradiction.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Assume √5 = a/b (coprime). Then 5b² = a² ⇒ 5 | a. Write a = 5c ⇒ b² = 5c² ⇒ 5 | b, contradicting coprimality.',
                'options' => [
                    ['5b² = a² gives 5 | a; substituting a = 5c gives b² = 5c², so 5 | b—contradicting coprimality', true],
                    ['Rounding √5 to 2.236 proves it irrational', false],
                    ['5 is prime so it has no square root', false],
                    ['Assuming √5 = a/b gives a = 5 always', false],
                ],
            ],
            [
                'name' => '[Board S3] A florist has 48 roses, 72 lilies, and 96 tulips packed in identical single-flower bunches (max size). Find (a) flowers/bunch, (b) total bunches, (c) LCM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '48 = 2⁴×3, 72 = 2³×3², 96 = 2⁵×3. HCF = 24 flowers/bunch; total bunches = 2+3+4 = 9; LCM = 2⁵×3² = 288.',
                'options' => [
                    ['(a) 24, (b) 9 bunches, (c) 288', true],
                    ['(a) 12, (b) 18 bunches, (c) 144', false],
                    ['(a) 24, (b) 12 bunches, (c) 288', false],
                    ['(a) 16, (b) 13 bunches, (c) 288', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the three-number formula from A Note to the Reader, find LCM(9, 12, 15) and HCF(9, 12, 15).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '9 = 3², 12 = 2²×3, 15 = 3×5. HCF = 3, LCM = 2²×3²×5 = 180.',
                'options' => [
                    ['HCF = 3, LCM = 180', true],
                    ['HCF = 1, LCM = 180', false],
                    ['HCF = 3, LCM = 90', false],
                    ['HCF = 6, LCM = 180', false],
                ],
            ],
            [
                'name' => '[Board S3] Show with complete factorisation that 2×7×11×13 + 11 and 4×3×2×1 + 4 are both composite.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '11 × (182 + 1) = 11 × 183; 4 × (6 + 1) = 4 × 7 = 2² × 7. Both have factors other than 1 and themselves.',
                'options' => [
                    ['11 × 183 and 4 × 7 (2² × 7)', true],
                    ['11 × 182 and 4 × 6', false],
                    ['13 × 183 and 2 × 7', false],
                    ['Only the first is composite', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 — Notebook Bundles: 54 ruled and 90 plain notebooks packed into equal single-type bundles (max size). Find (i) 54, (ii) 90, (iii) bundle size & total bundles.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '54 = 2 × 3³, 90 = 2 × 3² × 5. HCF = 18 notebooks/bundle; total bundles = 3 + 5 = 8.',
                'options' => [
                    ['(i) 2×3³, (ii) 2×3²×5, (iii) 18/bundle, 8 bundles', true],
                    ['(i) 2×3³, (ii) 2×3²×5, (iii) 9/bundle, 16 bundles', false],
                    ['(i) 2²×3², (ii) 2×3²×5, (iii) 18/bundle, 8 bundles', false],
                    ['(i) 2×3³, (ii) 2×3²×5, (iii) 18/bundle, 10 bundles', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 — Lighthouse Beacons: Three beacons flash every 15, 25, and 30 s (together at 9:00:00 p.m.). Find (i) 30, (ii) HCF, (iii) next exact time.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '30 = 2 × 3 × 5; HCF = 5; LCM(15,25,30) = 150 s (2 min 30 s) → 9:02:30 p.m.',
                'options' => [
                    ['(i) 2×3×5, (ii) 5, (iii) after 150 s at 9:02:30 p.m.', true],
                    ['(i) 2×3×5, (ii) 5, (iii) after 75 s at 9:01:15 p.m.', false],
                    ['(i) 2×3×5, (ii) 15, (iii) after 150 s at 9:02:30 p.m.', false],
                    ['(i) 2×3×5, (ii) 5, (iii) after 300 s at 9:05:00 p.m.', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 — Testing Units Digits: Students check 9ⁿ, 15ⁿ, and 50ⁿ (n ∈ N). Find (i) 50ⁿ, (ii) if 9ⁿ ends in 0, (iii) why 50ⁿ ends in 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '50ⁿ = 2ⁿ × 5^(2n); No, 9ⁿ = 3^(2n) lacks 2 and 5; Yes, 50ⁿ has both 2 and 5.',
                'options' => [
                    ['(i) 2ⁿ×5^(2n), (ii) No (only prime 3), (iii) Yes, 50ⁿ has both 2 and 5', true],
                    ['(i) 2ⁿ×5^(2n), (ii) Yes, (iii) No', false],
                    ['(i) 50×n, (ii) No, (iii) Only for even n', false],
                    ['(i) 2ⁿ×5^(2n), (ii) No, (iii) Lacks prime 3', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Real Numbers, Board Set-3', $questionsData);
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
