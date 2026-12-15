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

class Class10MathsChapter1RealNumbersBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 1: Real Numbers.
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
                'name' => '[Board S2] The HCF of two prime numbers p and q (p ≠ q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distinct primes share no common factor other than 1.',
                'options' => [
                    ['1', true],
                    ['p', false],
                    ['q', false],
                    ['pq', false],
                ],
            ],
            [
                'name' => '[Board S2] The prime factorisation of 234 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '234 = 2 × 117 = 2 × 3² × 13.',
                'options' => [
                    ['2 × 3² × 13', true],
                    ['2² × 3 × 13', false],
                    ['2 × 3 × 13²', false],
                    ['2 × 3² × 11', false],
                ],
            ],
            [
                'name' => '[Board S2] The exponent of 5 in the prime factorisation of 375 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '375 = 3 × 125 = 3 × 5³, so the exponent of 5 is 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] If a × b = 180 and HCF(a, b) = 6, then LCM(a, b) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM = 180 ÷ 6 = 30.',
                'options' => [
                    ['30', true],
                    ['18', false],
                    ['60', false],
                    ['1080', false],
                ],
            ],
            [
                'name' => '[Board S2] If p = 3³ × 5² and q = 3² × 5³ × 7, then LCM(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Greatest powers of all primes: 3³ × 5³ × 7.',
                'options' => [
                    ['3³ × 5³ × 7', true],
                    ['3² × 5²', false],
                    ['3⁵ × 5⁵ × 7', false],
                    ['3² × 5³ × 7', false],
                ],
            ],
            [
                'name' => '[Board S2] The HCF of the smallest odd prime and the smallest even prime is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Smallest odd prime = 3; smallest even prime = 2. HCF(2, 3) = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] The LCM of two distinct prime numbers p and q is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM of two distinct primes is their product pq.',
                'options' => [
                    ['pq', true],
                    ['1', false],
                    ['p + q', false],
                    ['p', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of these numbers can end with the digit 0 for any natural number n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30ⁿ = 2ⁿ × 3ⁿ × 5ⁿ has both prime factors 2 and 5.',
                'options' => [
                    ['30ⁿ', true],
                    ['12ⁿ', false],
                    ['18ⁿ', false],
                    ['25ⁿ', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√11 is irrational because 11 is prime.',
                'options' => [
                    ['√11', true],
                    ['√81', false],
                    ['5/16', false],
                    ['0.75', false],
                ],
            ],
            [
                'name' => '[Board S2] Proposition 14 of Book IX in which classic work recorded an early version of the Fundamental Theorem of Arithmetic?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "It appeared in Euclid's Elements.",
                'options' => [
                    ["Euclid's Elements", true],
                    ['Disquisitiones Arithmeticae', false],
                    ['Principia Mathematica', false],
                    ['Arithmetica', false],
                ],
            ],
            [
                'name' => '[Board S2] The difference of a rational number and an irrational number is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As noted in Section 1.3, the sum or difference of a rational and irrational number is irrational.',
                'options' => [
                    ['irrational', true],
                    ['rational', false],
                    ['an integer', false],
                    ['zero', false],
                ],
            ],
            [
                'name' => '[Board S2] If HCF(39, 91) = 13, then LCM(39, 91) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM = (39 × 91) ÷ 13 = 3 × 91 = 273.',
                'options' => [
                    ['273', true],
                    ['182', false],
                    ['364', false],
                    ['91', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is NOT coprime?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'HCF(15, 25) = 5 ≠ 1, so (15, 25) is not coprime.',
                'options' => [
                    ['(15, 25)', true],
                    ['(4, 9)', false],
                    ['(7, 12)', false],
                    ['(9, 16)', false],
                ],
            ],
            [
                'name' => '[Board S2] According to Theorem 1.2, if prime 5 divides m² (m ∈ Z⁺), then 5 divides:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 1.2, 5 divides m.',
                'options' => [
                    ['m', true],
                    ['m + 1', false],
                    ['m − 2', false],
                    ['2m + 1', false],
                ],
            ],
            [
                'name' => '[Board S2] The number of distinct prime factors of 420 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '420 = 2² × 3 × 5 × 7 → 4 distinct prime factors.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] If HCF(x, 24) = 8 and LCM(x, 24) = 48, then x equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (8 × 48) ÷ 24 = 16.',
                'options' => [
                    ['16', true],
                    ['12', false],
                    ['8', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S2] Which value equals 2³ × 3 × 7³?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 3 × 343 = 24 × 343 = 8232 (listed in Section 1.2).',
                'options' => [
                    ['8232', true],
                    ['5313', false],
                    ['10626', false],
                    ['21252', false],
                ],
            ],
            [
                'name' => '[Board S2] What is (4 + √5)(4 − √5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 − 5 = 11 (rational).',
                'options' => [
                    ['11 (rational)', true],
                    ['21 (rational)', false],
                    ['16 − √5 (irrational)', false],
                    ['4√5 (irrational)', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 253 = 11 × 23 is a composite number. Reason (R): Every composite number can be expressed uniquely as a product of primes (up to order).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): √2 is a rational number. Reason (R): A rational number can be written in the form p/q with integers p, q and q ≠ 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√2 is irrational (Theorem 1.3), so A is false. R is the correct definition of a rational number, so R is true.',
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
                'name' => '[Board S2] Express 588 as a product of its prime factors in ascending exponential form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '588 = 4 × 147 = 2² × 3 × 7².',
                'options' => [
                    ['2² × 3 × 7²', true],
                    ['2 × 3² × 7²', false],
                    ['2² × 3² × 7', false],
                    ['2³ × 3 × 7', false],
                ],
            ],
            [
                'name' => '[Board S2] Find HCF and LCM of 42 and 70 by prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '42 = 2 × 3 × 7, 70 = 2 × 5 × 7. HCF = 14, LCM = 210.',
                'options' => [
                    ['HCF = 14, LCM = 210', true],
                    ['HCF = 7, LCM = 420', false],
                    ['HCF = 14, LCM = 105', false],
                    ['HCF = 2, LCM = 210', false],
                ],
            ],
            [
                'name' => '[Board S2] Check whether 24ⁿ can end with the digit 0 for any natural number n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '24ⁿ = 2^(3n) × 3ⁿ lacks prime factor 5, so it cannot end with 0.',
                'options' => [
                    ['No; 24ⁿ = 2^(3n) × 3ⁿ lacks prime factor 5', true],
                    ['Yes; for n = 5', false],
                    ['Yes; for n = 10', false],
                    ['No; lacks prime factor 2', false],
                ],
            ],
            [
                'name' => '[Board S2] Explain why 2 × 5 × 11 × 13 + 13 is a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '13 × (110 + 1) = 13 × 111 = 3 × 13 × 37, which has factors other than 1 and itself.',
                'options' => [
                    ['Factoring 13 gives 13 × 111 = 3 × 13 × 37', true],
                    ['Because adding 13 always makes a prime', false],
                    ['Because it is divisible by 5', false],
                    ['Because it equals 13²', false],
                ],
            ],
            [
                'name' => '[Board S2] Given HCF(135, 225) = 45, find LCM(135, 225).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LCM = (135 × 225) ÷ 45 = 3 × 225 = 675.',
                'options' => [
                    ['675', true],
                    ['450', false],
                    ['900', false],
                    ['315', false],
                ],
            ],

            // Section C: 6 SA Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Find HCF and LCM of 90 and 144, and verify HCF × LCM = 90 × 144.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '90 = 2 × 3² × 5, 144 = 2⁴ × 3². HCF = 18, LCM = 720. Product = 12960.',
                'options' => [
                    ['HCF = 18, LCM = 720; product = 12960', true],
                    ['HCF = 9, LCM = 1440; product = 12960', false],
                    ['HCF = 18, LCM = 360; product = 6480', false],
                    ['HCF = 36, LCM = 360; product = 12960', false],
                ],
            ],
            [
                'name' => '[Board S2] Find HCF and LCM of 16, 28, and 40 by prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '16 = 2⁴, 28 = 2² × 7, 40 = 2³ × 5. HCF = 4, LCM = 2⁴ × 5 × 7 = 560.',
                'options' => [
                    ['HCF = 4, LCM = 560', true],
                    ['HCF = 2, LCM = 1120', false],
                    ['HCF = 4, LCM = 280', false],
                    ['HCF = 8, LCM = 280', false],
                ],
            ],
            [
                'name' => '[Board S2] Prove that 7 − 2√5 is irrational, given that √5 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 7 − 2√5 = a/b, then √5 = (7b − a)/(2b) (rational), contradicting √5 irrational.',
                'options' => [
                    ['Assuming 7 − 2√5 = a/b gives √5 = (7b − a)/(2b) (rational), contradiction', true],
                    ['7 − 2 = 5 so it equals 5√5', false],
                    ['Rearranging gives √5 = 7a − 2b', false],
                    ['Squaring proves it rational', false],
                ],
            ],
            [
                'name' => '[Board S2] Prove that 3 + √7 is irrational, given that √7 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 3 + √7 = a/b, then √7 = (a − 3b)/b (rational), contradicting √7 irrational.',
                'options' => [
                    ['Assuming 3 + √7 = a/b gives √7 = (a − 3b)/b (rational), contradiction', true],
                    ['3 + √7 is rational because 3 and 7 are odd', false],
                    ['Rearranging gives √7 = 3a + b', false],
                    ['Sum of rational and irrational is rational', false],
                ],
            ],
            [
                'name' => '[Board S2] Two neon signs flash every 18 s and 27 s. After how many seconds will they flash together again?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'LCM(18, 27) = 2 × 3³ = 54 seconds.',
                'options' => [
                    ['54 seconds', true],
                    ['36 seconds', false],
                    ['81 seconds', false],
                    ['9 seconds', false],
                ],
            ],
            [
                'name' => '[Board S2] Show that 2/√3 is irrational, given that √3 is irrational.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If 2/√3 = a/b (a ≠ 0), then √3 = 2b/a (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 2/√3 = a/b gives √3 = 2b/a (rational), contradiction', true],
                    ['Because 2 is even, 2/√3 is rational', false],
                    ['Squaring gives 4/3, proving it rational', false],
                    ['Every quotient is rational', false],
                ],
            ],

            // Section D: 4 LA Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Prove step by step that √3 is irrational using Theorem 1.2 and proof by contradiction.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Assume √3 = a/b (coprime). Then 3b² = a² ⇒ 3 | a. Write a = 3c ⇒ b² = 3c² ⇒ 3 | b, contradicting coprimality.',
                'options' => [
                    ['3b² = a² gives 3 | a; substituting a = 3c gives b² = 3c², so 3 | b—contradicting coprimality', true],
                    ['Rounding √3 to 1.732 proves it irrational', false],
                    ['3 is odd so it has no square root', false],
                    ['Assuming √3 = a/b gives b = 1 always', false],
                ],
            ],
            [
                'name' => '[Board S2] A dairy has 75 litres of toned milk, 100 litres of full-cream milk, and 125 litres of skim milk. Filled into identical max-size cans (one type per can), find (a) litres/can, (b) total cans, (c) LCM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '75 = 3×5², 100 = 2²×5², 125 = 5³. HCF = 25 L/can; total cans = 3+4+5 = 12; LCM = 2²×3×5³ = 1500.',
                'options' => [
                    ['(a) 25 L, (b) 12 cans, (c) 1500', true],
                    ['(a) 5 L, (b) 60 cans, (c) 1500', false],
                    ['(a) 25 L, (b) 15 cans, (c) 750', false],
                    ['(a) 25 L, (b) 12 cans, (c) 3000', false],
                ],
            ],
            [
                'name' => '[Board S2] Using the three-number formula from A Note to the Reader, find LCM(8, 12, 18) and HCF(8, 12, 18).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '8 = 2³, 12 = 2²×3, 18 = 2×3². HCF = 2, LCM = 2³×3² = 72.',
                'options' => [
                    ['HCF = 2, LCM = 72', true],
                    ['HCF = 4, LCM = 72', false],
                    ['HCF = 2, LCM = 36', false],
                    ['HCF = 1, LCM = 144', false],
                ],
            ],
            [
                'name' => '[Board S2] Show with complete factorisation that 3×5×13×17 + 17 and 5×4×3×2×1 + 5 are both composite.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '17 × (195 + 1) = 17 × 196; 5 × (24 + 1) = 5 × 25 = 5³. Both have factors other than 1 and themselves.',
                'options' => [
                    ['17 × 196 and 5 × 25 (5³)', true],
                    ['17 × 195 and 5 × 24', false],
                    ['13 × 196 and 4 × 25', false],
                    ['Only the first is composite', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 — Ribbon Cutting: Two ribbons measure 64 cm and 96 cm. Cut into equal max-length pieces, find (i) 64, (ii) 96, (iii) piece length & total pieces.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '64 = 2⁶, 96 = 2⁵ × 3. HCF = 32 cm; total pieces = 2 + 3 = 5.',
                'options' => [
                    ['(i) 2⁶, (ii) 2⁵×3, (iii) 32 cm, 5 pieces', true],
                    ['(i) 2⁶, (ii) 2⁵×3, (iii) 16 cm, 10 pieces', false],
                    ['(i) 2⁵, (ii) 2⁴×3, (iii) 32 cm, 6 pieces', false],
                    ['(i) 2⁶, (ii) 2⁵×3, (iii) 32 cm, 8 pieces', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 — Bus Terminal: Three buses return every 12, 18, and 24 min (left together at 8:00 a.m.). Find (i) 24, (ii) HCF, (iii) next time all three meet.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '24 = 2³ × 3; HCF = 6; LCM(12,18,24) = 72 min (1 hr 12 min) → 9:12 a.m.',
                'options' => [
                    ['(i) 2³×3, (ii) 6, (iii) after 72 min at 9:12 a.m.', true],
                    ['(i) 2²×6, (ii) 6, (iii) after 36 min at 8:36 a.m.', false],
                    ['(i) 2³×3, (ii) 12, (iii) after 72 min at 9:12 a.m.', false],
                    ['(i) 2³×3, (ii) 6, (iii) after 144 min at 10:24 a.m.', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 — Prime Power Check: Testing 10ⁿ, 14ⁿ, and 21ⁿ (n ∈ N). Find (i) 21ⁿ, (ii) if 14ⁿ ends in 0, (iii) why 10ⁿ always ends in 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '21ⁿ = 3ⁿ×7ⁿ; No, 14ⁿ = 2ⁿ×7ⁿ lacks 5; Yes, 10ⁿ = 2ⁿ×5ⁿ has both 2 and 5.',
                'options' => [
                    ['(i) 3ⁿ×7ⁿ, (ii) No (lacks 5), (iii) Yes, 10ⁿ = 2ⁿ×5ⁿ has both 2 and 5', true],
                    ['(i) 3ⁿ×7ⁿ, (ii) Yes, (iii) No', false],
                    ['(i) 21×n, (ii) No, (iii) Only for even n', false],
                    ['(i) 3ⁿ×7ⁿ, (ii) No, (iii) Lacks prime 3', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Real Numbers, Board Set-2', $questionsData);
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
