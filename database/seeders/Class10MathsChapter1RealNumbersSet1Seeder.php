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

class Class10MathsChapter1RealNumbersSet1Seeder extends Seeder
{
    /**
     * Seed Set 1 (50 Questions, 150 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 1: Real Numbers.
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

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (1 Mark each)';
        $secB = 'Section B: Very Short Answer Questions (2 Marks each)';
        $secC = 'Section C: Short Answer Questions (3 Marks each)';
        $secD = 'Section D: Long Answer Questions (5 Marks each)';
        $secE = 'Section E: Case Study-Based Questions (4 Marks each)';

        $questionsData = [
            // Section A (Q1–Q10, 1 Mark each)
            [
                'name' => 'The first correct proof of the Fundamental Theorem of Arithmetic was given by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Carl Friedrich Gauss gave the first correct proof in his book Disquisitiones Arithmeticae.',
                'options' => [
                    ['Euclid in Elements', false],
                    ['Archimedes in On the Sphere', false],
                    ['Carl Friedrich Gauss in Disquisitiones Arithmeticae', true],
                    ['Isaac Newton in Principia', false],
                ],
            ],
            [
                'name' => 'The prime factorisation of 156 in exponential form is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '156 = 2 × 78 = 2 × 2 × 39 = 2² × 3 × 13.',
                'options' => [
                    ['2 × 3² × 13', false],
                    ['2² × 3 × 13', true],
                    ['2² × 3 × 7', false],
                    ['2³ × 3 × 13', false],
                ],
            ],
            [
                'name' => 'If two positive integers p and q are written as p = x²y³ and q = xy⁴ (where x, y are primes), then HCF(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'HCF is the product of the smallest power of each common prime factor: x¹ × y³ = xy³.',
                'options' => [
                    ['x²y⁴', false],
                    ['xy', false],
                    ['x²y³', false],
                    ['xy³', true],
                ],
            ],
            [
                'name' => 'For the same p = x²y³ and q = xy⁴ (x, y primes), LCM(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM is the product of the greatest power of each prime factor: x² × y⁴ = x²y⁴.',
                'options' => [
                    ['x²y⁴', true],
                    ['xy³', false],
                    ['x³y⁷', false],
                    ['x²y³', false],
                ],
            ],
            [
                'name' => 'For which natural number n does 6ⁿ end with the digit 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6ⁿ = 2ⁿ × 3ⁿ lacks prime factor 5, so it never ends with the digit 0.',
                'options' => [
                    ['n = 5', false],
                    ['n = 10', false],
                    ['No natural number n', true],
                    ['n = 2', false],
                ],
            ],
            [
                'name' => 'Given that HCF(306, 657) = 9, the value of LCM(306, 657) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM(306, 657) = (306 × 657) ÷ 9 = 34 × 657 = 22338.',
                'options' => [
                    ['11169', false],
                    ['22338', true],
                    ['44676', false],
                    ['201042', false],
                ],
            ],
            [
                'name' => 'Which of the following numbers is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.10110111011110… is non-terminating and non-repeating, hence irrational.',
                'options' => [
                    ['√25', false],
                    ['3/8', false],
                    ['0.4', false],
                    ['0.10110111011110…', true],
                ],
            ],
            [
                'name' => 'In the prime factorisation 32760 = 2³ × 3² × 5 × 7 × 13, the sum of the exponents of the prime factors is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Exponents are 3, 2, 1, 1, and 1. Their sum is 3 + 2 + 1 + 1 + 1 = 8.',
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['6', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Assertion (A): The number 7 × 11 × 13 + 13 is a composite number. Reason (R): A composite number has at least one factor other than 1 and itself.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7×11×13 + 13 = 13 × 78 = 2 × 3 × 13², which is composite. Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => 'Assertion (A): HCF(6, 72, 120) × LCM(6, 72, 120) = 6 × 72 × 120. Reason (R): For any two positive integers a and b, HCF(a, b) × LCM(a, b) = a × b.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 360 = 2160 ≠ 6 × 72 × 120 = 51840, so A is false. R is true for two positive integers.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B (Q11–Q20, 2 Marks each)
            [
                'name' => 'Express 140 and 3825 as products of their prime factors in ascending order.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '140 = 2² × 5 × 7; 3825 = 3² × 5² × 17.',
                'options' => [
                    ['140 = 2² × 5 × 7; 3825 = 3² × 5² × 17', true],
                    ['140 = 2 × 5² × 7; 3825 = 3 × 5² × 17', false],
                    ['140 = 2² × 5 × 7; 3825 = 3² × 5 × 17²', false],
                    ['140 = 2² × 3 × 7; 3825 = 3² × 5² × 13', false],
                ],
            ],
            [
                'name' => 'Write the prime factorisation of 5005 using a factor tree.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5005 = 5 × 1001 = 5 × 7 × 143 = 5 × 7 × 11 × 13.',
                'options' => [
                    ['5 × 7 × 11 × 13', true],
                    ['5 × 7 × 11 × 17', false],
                    ['5² × 7 × 13', false],
                    ['3 × 7 × 11 × 13', false],
                ],
            ],
            [
                'name' => 'Check whether 4ⁿ can end with the digit zero for any natural number n. Justify your answer.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4ⁿ = 2^(2n). Its only prime factor is 2; without prime factor 5, it can never end with 0.',
                'options' => [
                    ['No; 4ⁿ = 2^(2n) has only 2 as a prime factor and lacks 5', true],
                    ['Yes; 4⁵ ends with 0 because 4 × 5 = 20', false],
                    ['Yes; every even base ends with 0 for some power', false],
                    ['No; 4ⁿ lacks the prime factor 3', false],
                ],
            ],
            [
                'name' => 'Explain why 7 × 6 × 5 × 4 × 3 × 2 × 1 + 5 is a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Factoring out 5 gives 5 × (7×6×4×3×2×1 + 1) = 5 × 1009. Having factors other than 1 and itself makes it composite.',
                'options' => [
                    ['Factoring 5 gives 5 × (1008 + 1) = 5 × 1009, so it has factors other than 1 and itself', true],
                    ['Because adding 5 to any product always creates a prime', false],
                    ['Because 7! is divisible by 10', false],
                    ['Because the expression equals 5² × 1008', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 6 and 20 by the prime factorisation method.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 = 2 × 3, 20 = 2² × 5. HCF = 2, LCM = 2² × 3 × 5 = 60.',
                'options' => [
                    ['HCF = 2, LCM = 60', true],
                    ['HCF = 4, LCM = 30', false],
                    ['HCF = 2, LCM = 120', false],
                    ['HCF = 6, LCM = 20', false],
                ],
            ],
            [
                'name' => 'Find the HCF of 96 and 404 by prime factorisation. Hence, find their LCM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '96 = 2⁵ × 3, 404 = 2² × 101. HCF = 4. LCM = (96 × 404) ÷ 4 = 9696.',
                'options' => [
                    ['HCF = 4, LCM = 9696', true],
                    ['HCF = 2, LCM = 19392', false],
                    ['HCF = 4, LCM = 4848', false],
                    ['HCF = 8, LCM = 4848', false],
                ],
            ],
            [
                'name' => 'Find the LCM and HCF of 17, 23, and 29 by applying the prime factorisation method.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '17, 23, and 29 are primes, so HCF = 1 and LCM = 17 × 23 × 29 = 11339.',
                'options' => [
                    ['HCF = 1, LCM = 11339', true],
                    ['HCF = 1, LCM = 667', false],
                    ['HCF = 17, LCM = 11339', false],
                    ['HCF = 1, LCM = 391', false],
                ],
            ],
            [
                'name' => 'Find the LCM and HCF of 8, 9, and 25 by applying the prime factorisation method.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 = 2³, 9 = 3², 25 = 5². No common prime factor, so HCF = 1 and LCM = 8 × 9 × 25 = 1800.',
                'options' => [
                    ['HCF = 1, LCM = 1800', true],
                    ['HCF = 1, LCM = 900', false],
                    ['HCF = 2, LCM = 1800', false],
                    ['HCF = 5, LCM = 360', false],
                ],
            ],
            [
                'name' => 'Show that 6 + √2 is irrational, given that √2 is irrational.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If 6 + √2 = a/b (rational), then √2 = (a − 6b)/b is rational, contradicting that √2 is irrational.',
                'options' => [
                    ['Assuming 6 + √2 = a/b gives √2 = (a − 6b)/b (rational), contradicting √2 irrational', true],
                    ['Because 6 is even, 6 + √2 must terminate', false],
                    ['Assuming 6 + √2 = a/b gives √2 = 6a + b, so it is rational', false],
                    ['Sum of a rational and irrational number is always rational', false],
                ],
            ],
            [
                'name' => 'Show that 7√5 is irrational, given that √5 is irrational.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If 7√5 = a/b (rational), then √5 = a/(7b) is rational, contradicting that √5 is irrational.',
                'options' => [
                    ['Assuming 7√5 = a/b gives √5 = a/(7b) (rational), contradicting √5 irrational', true],
                    ['Because 7 and 5 are primes, 7√5 is rational', false],
                    ['Assuming 7√5 = a/b gives 5 = 7a/b', false],
                    ['Squaring 7√5 gives 245, proving it rational', false],
                ],
            ],

            // Section C (Q21–Q30, 3 Marks each)
            [
                'name' => 'Find the LCM and HCF of 26 and 91, and verify that LCM × HCF = 26 × 91.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '26 = 2 × 13, 91 = 7 × 13. HCF = 13, LCM = 182. 13 × 182 = 2366 = 26 × 91.',
                'options' => [
                    ['HCF = 13, LCM = 182; product = 2366', true],
                    ['HCF = 7, LCM = 364; product = 2548', false],
                    ['HCF = 13, LCM = 91; product = 1183', false],
                    ['HCF = 2, LCM = 1183; product = 2366', false],
                ],
            ],
            [
                'name' => 'Find the LCM and HCF of 510 and 92, and verify that LCM × HCF = 510 × 92.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '510 = 2 × 3 × 5 × 17, 92 = 2² × 23. HCF = 2, LCM = 23460. 2 × 23460 = 46920 = 510 × 92.',
                'options' => [
                    ['HCF = 2, LCM = 23460; product = 46920', true],
                    ['HCF = 4, LCM = 11730; product = 46920', false],
                    ['HCF = 2, LCM = 46920; product = 93840', false],
                    ['HCF = 6, LCM = 7820; product = 46920', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 12, 15, and 21 by the prime factorisation method.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '12 = 2² × 3, 15 = 3 × 5, 21 = 3 × 7. HCF = 3, LCM = 2² × 3 × 5 × 7 = 420.',
                'options' => [
                    ['HCF = 3, LCM = 420', true],
                    ['HCF = 3, LCM = 210', false],
                    ['HCF = 1, LCM = 420', false],
                    ['HCF = 6, LCM = 420', false],
                ],
            ],
            [
                'name' => 'Sonia takes 18 minutes and Ravi takes 12 minutes to drive one round of a circular path. Starting together in the same direction, after how many minutes will they meet again at the starting point?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '18 = 2 × 3², 12 = 2² × 3. LCM(18, 12) = 2² × 3² = 36 minutes.',
                'options' => [
                    ['36 minutes', true],
                    ['24 minutes', false],
                    ['6 minutes', false],
                    ['72 minutes', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 5 − √3 is irrational, given that √3 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 5 − √3 = a/b (rational). Rearranging gives √3 = (5b − a)/b (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 5 − √3 = a/b gives √3 = (5b − a)/b (rational), contradicting √3 irrational', true],
                    ['Squaring 5 − √3 gives 22, which proves it rational', false],
                    ['Since 5 > √3, their difference is rational', false],
                    ['Assuming 5 − √3 = a/b gives 3 = 5a/b', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 3√2 is irrational, given that √2 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 3√2 = a/b (coprime, b ≠ 0). Then √2 = a/(3b) (rational), contradicting √2 irrational.',
                'options' => [
                    ['Assuming 3√2 = a/b gives √2 = a/(3b) (rational), contradicting √2 irrational', true],
                    ['Because 3 is odd, 3√2 is a terminating decimal', false],
                    ['Product of a rational and irrational number is rational', false],
                    ['Rearranging gives √2 = 3a + b', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 1/√2 is irrational, given that √2 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 1/√2 = a/b (a ≠ 0, b ≠ 0). Taking reciprocals yields √2 = b/a (rational), contradicting √2 irrational.',
                'options' => [
                    ['Assuming 1/√2 = a/b gives √2 = b/a (rational), contradicting √2 irrational', true],
                    ['Because numerator is 1, the fraction is rational', false],
                    ['Squaring gives 1/2, so 1/√2 is rational', false],
                    ['Reciprocal of any irrational number is rational', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 3 + 2√5 is irrational, given that √5 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 3 + 2√5 = a/b (rational). Rearranging yields √5 = (a − 3b)/(2b) (rational), contradicting √5 irrational.',
                'options' => [
                    ['Assuming 3 + 2√5 = a/b gives √5 = (a − 3b)/(2b) (rational), contradicting √5 irrational', true],
                    ['Because 3 + 2 = 5, the expression equals √5', false],
                    ['Rearranging yields √5 = 2a + 3b', false],
                    ['Every sum with a prime is rational', false],
                ],
            ],
            [
                'name' => 'Find HCF(6, 72, 120) and LCM(6, 72, 120), and check whether 6 × 72 × 120 = HCF × LCM.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'HCF = 6, LCM = 360. HCF × LCM = 2160 ≠ 6 × 72 × 120 = 51840.',
                'options' => [
                    ['HCF = 6, LCM = 360; No, 2160 ≠ 51840', true],
                    ['HCF = 6, LCM = 360; Yes, both equal 51840', false],
                    ['HCF = 12, LCM = 360; No, 4320 ≠ 51840', false],
                    ['HCF = 6, LCM = 180; No, 1080 ≠ 51840', false],
                ],
            ],
            [
                'name' => 'State the two main applications of the Fundamental Theorem of Arithmetic in Section 1.1 and the role of denominator q in p/q (q ≠ 0).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Applications: (1) proving irrationality of √2, √3, √5; (2) finding when decimal expansions of rationals p/q terminate or repeat by inspecting prime factors of q.',
                'options' => [
                    ['Proving irrationality of √2, √3, √5 and determining whether p/q terminates/repeats via prime factors of q', true],
                    ['Adding integers and plotting quadratic curves', false],
                    ['Replacing Euclid\'s long division in geometry only', false],
                    ['Converting every prime into a composite number', false],
                ],
            ],

            // Section D (Q31–Q40, 5 Marks each)
            [
                'name' => 'State Theorem 1.1 (FTA) and identify the key contradiction in proving √2 is irrational (Theorem 1.3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'FTA: Every composite number factorises uniquely as a product of primes (up to order). Assuming √2 = a/b (coprime) yields 2b² = a², forcing 2 to divide both a and b—contradicting coprimality.',
                'options' => [
                    ['Unique prime factorisation (ignoring order); 2b² = a² implies 2 divides both coprime a and b', true],
                    ['Every integer is prime; √2 ends at 1.414', false],
                    ['Prime factors vary randomly; 2b² = a² implies a = 1', false],
                    ['Only odd integers factorise; √2 = 7/5 exactly', false],
                ],
            ],
            [
                'name' => 'In proving √3 is irrational (Example 5), which step correctly cites Theorem 1.2?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3b² = a² ⇒ 3 | a² ⇒ 3 | a (Theorem 1.2). Setting a = 3c gives b² = 3c² ⇒ 3 | b² ⇒ 3 | b (Theorem 1.2 again).',
                'options' => [
                    ['3 divides a² implies 3 divides a, and substituting a = 3c gives 3 divides b² hence 3 divides b', true],
                    ['3 divides a implies a is always even', false],
                    ['Setting a = 3c yields b = 9c', false],
                    ['3b² = a² directly contradicts 3 being prime', false],
                ],
            ],
            [
                'name' => 'Prove √5 is irrational and deduce that 3 + 2√5 is irrational. Which reasoning is complete?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5b² = a² shows 5 divides both coprime a and b (proving √5 irrational). Then 3 + 2√5 = p/q gives √5 = (p − 3q)/(2q) (rational—contradiction).',
                'options' => [
                    ['5 divides both coprime a and b (√5 irrational); then 3 + 2√5 = p/q gives √5 = (p − 3q)/(2q), contradiction', true],
                    ['5 is prime so 3 + 2√5 = 10', false],
                    ['3 + 2√5 = p/q implies √5 = 2p + 3q', false],
                    ['Both √5 and 3 + 2√5 are terminating decimals', false],
                ],
            ],
            [
                'name' => 'For 336 and 54, find HCF and LCM, verify HCF × LCM = Product, and check if 336ⁿ can end with 0 for any natural number n.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '336 = 2⁴ × 3 × 7, 54 = 2 × 3³. HCF = 6, LCM = 3024, Product = 18144. 336ⁿ lacks factor 5, so it cannot end with 0.',
                'options' => [
                    ['HCF = 6, LCM = 3024, product = 18144; No, 336ⁿ lacks factor 5', true],
                    ['HCF = 6, LCM = 3024, product = 18144; Yes, for n = 5', false],
                    ['HCF = 18, LCM = 1008, product = 18144; No', false],
                    ['HCF = 12, LCM = 1512, product = 18144; Yes', false],
                ],
            ],
            [
                'name' => 'Express 7429 and 123456789 as products of prime factors (given 3803 and 3607 are prime).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '7429 = 17 × 19 × 23; 123456789 = 3² × 3803 × 3607.',
                'options' => [
                    ['7429 = 17 × 19 × 23; 123456789 = 3² × 3803 × 3607', true],
                    ['7429 = 13 × 19 × 29; 123456789 = 3² × 3803 × 3607', false],
                    ['7429 = 17 × 19 × 23; 123456789 = 3 × 3803² × 3607', false],
                    ['7429 = 17 × 23 × 29; 123456789 = 3³ × 3803 × 3607', false],
                ],
            ],
            [
                'name' => 'Using the three-number formulas in A Note to the Reader, verify LCM(6, 72, 120) and HCF(6, 72, 120).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Pairwise HCFs are all 6; pairwise LCMs are 72, 120, 360. Formula yields LCM = 360 and HCF = 6, matching prime factorisation.',
                'options' => [
                    ['HCF = 6, LCM = 360 (formula matches prime factorisation)', true],
                    ['HCF = 6, LCM = 720', false],
                    ['HCF = 12, LCM = 360', false],
                    ['HCF = 3, LCM = 180', false],
                ],
            ],
            [
                'name' => 'Which of 4ⁿ, 6ⁿ, and 15ⁿ can end with the digit 0 for any natural number n?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4ⁿ = 2^(2n) (no 5), 6ⁿ = 2ⁿ×3ⁿ (no 5), 15ⁿ = 3ⁿ×5ⁿ (no 2). None of them contains both 2 and 5, so none can end with 0.',
                'options' => [
                    ['None of them—4ⁿ and 6ⁿ lack 5, while 15ⁿ lacks 2', true],
                    ['Only 15ⁿ because it contains 5', false],
                    ['Only 4ⁿ and 6ⁿ because they are even', false],
                    ['All three end in 0 when n = 10', false],
                ],
            ],
            [
                'name' => 'Which factorisations prove all three are composite: (a) 7×11×13+13, (b) 7!+5, (c) 2×3×5×7+5×11?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 13 × 78 = 1014; (b) 5 × 1009 = 5045; (c) 5 × (42 + 11) = 5 × 53 = 265.',
                'options' => [
                    ['(a) 13 × 78, (b) 5 × 1009, (c) 5 × 53', true],
                    ['(a) 13 × 77, (b) 5 × 1008, (c) 5 × 52', false],
                    ['(a) 11 × 78, (b) 7 × 1009, (c) 11 × 23', false],
                    ['Only (a) and (b) are composite', false],
                ],
            ],
            [
                'name' => 'How does Theorem 1.2 support proof by contradiction to show √p is irrational for any prime p?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Assuming √p = a/b (coprime) gives pb² = a², so p | a² ⇒ p | a by Theorem 1.2. Substituting a = pc gives b² = pc² ⇒ p | b, contradicting coprimality.',
                'options' => [
                    ['pb² = a² forces p to divide a, then substituting a = pc forces p to divide b—contradicting coprimality', true],
                    ['It proves p must be even', false],
                    ['It shows every prime has a terminating square root', false],
                    ['It replaces contradiction with decimal rounding', false],
                ],
            ],
            [
                'name' => 'Given a = 180 and b = 252, find (a) prime forms, (b) HCF(a, b) & LCM(a, b), (c) HCF(180, 252, 324).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '180 = 2²×3²×5, 252 = 2²×3²×7, 324 = 2²×3⁴. HCF(180,252) = 36, LCM = 1260 (product = 45360). HCF(180,252,324) = 36.',
                'options' => [
                    ['HCF(180,252) = 36, LCM = 1260; HCF(180,252,324) = 36', true],
                    ['HCF(180,252) = 18, LCM = 2520; HCF(180,252,324) = 18', false],
                    ['HCF(180,252) = 36, LCM = 630; HCF(180,252,324) = 12', false],
                    ['HCF(180,252) = 72, LCM = 630; HCF(180,252,324) = 36', false],
                ],
            ],

            // Section E (Q41–Q50, 4 Marks each)
            [
                'name' => 'Case Study 1 — Factor Tree of 32760: (i) exponential form, (ii) largest prime factor, (iii) HCF & LCM of 32760 and 455.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '32760 = 2³ × 3² × 5 × 7 × 13; largest prime factor = 13. 455 = 5 × 7 × 13. HCF = 455, LCM = 32760.',
                'options' => [
                    ['(i) 2³×3²×5×7×13, (ii) 13, (iii) HCF = 455, LCM = 32760', true],
                    ['(i) 2²×3³×5×7×13, (ii) 13, (iii) HCF = 91, LCM = 32760', false],
                    ['(i) 2³×3²×5×7×13, (ii) 7, (iii) HCF = 455, LCM = 16380', false],
                    ['(i) 2³×3²×5×7×13, (ii) 13, (iii) HCF = 35, LCM = 32760', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Circular Path Practice: Sonia (18 min) and Ravi (12 min) start at 7:00 a.m. Find (i) 18, (ii) HCF(12,18), (iii) meeting time.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 18 = 2 × 3²; (ii) HCF = 6; (iii) LCM = 36 minutes → 7:36 a.m.',
                'options' => [
                    ['(i) 2 × 3², (ii) 6, (iii) after 36 min at 7:36 a.m.', true],
                    ['(i) 2 × 3², (ii) 3, (iii) after 36 min at 7:36 a.m.', false],
                    ['(i) 2² × 3, (ii) 6, (iii) after 24 min at 7:24 a.m.', false],
                    ['(i) 2 × 3², (ii) 6, (iii) after 72 min at 8:12 a.m.', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Historical Roots: (i) Title given to Gauss, (ii) Gauss\'s famous book, (iii) Example showing prime-order uniqueness.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Gauss is called the "Prince of Mathematicians"; proved FTA in Disquisitiones Arithmeticae; e.g., 2×3×5×7 = 3×5×7×2.',
                'options' => [
                    ['Prince of Mathematicians; Disquisitiones Arithmeticae; 2×3×5×7 = 3×5×7×2', true],
                    ['Father of Algebra; Elements; 2×3 = 4×5', false],
                    ['Prince of Geometry; Principia; 2×5 = 3×7', false],
                    ['King of Numbers; Arithmetica; 2+3 = 5', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — School Stationery Packing: 96 blue pens and 404 black pens in equal single-colour boxes. Find (i) 96, (ii) 404, (iii) pens/box & total boxes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '96 = 2⁵ × 3, 404 = 2² × 101. HCF = 4 pens/box; total boxes = 24 + 101 = 125.',
                'options' => [
                    ['(i) 2⁵×3, (ii) 2²×101, (iii) 4 pens/box, 125 boxes', true],
                    ['(i) 2⁵×3, (ii) 2²×101, (iii) 2 pens/box, 250 boxes', false],
                    ['(i) 2⁴×6, (ii) 4×101, (iii) 4 pens/box, 100 boxes', false],
                    ['(i) 2⁵×3, (ii) 2×202, (iii) 8 pens/box, 62 boxes', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Testing Numbers Ending in Zero: (i) primes required to end in 0, (ii) 6ⁿ factorisation, (iii) comparing 4ⁿ and 10ⁿ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Needs both 2 and 5; 6ⁿ = 2ⁿ×3ⁿ; 4ⁿ = 2^(2n) never ends in 0, while 10ⁿ = 2ⁿ×5ⁿ always ends in 0.',
                'options' => [
                    ['2 and 5; 2ⁿ×3ⁿ; 4ⁿ never ends in 0, 10ⁿ ends in 0 for every n ∈ N', true],
                    ['2 and 3; 2ⁿ×3ⁿ; both 4ⁿ and 10ⁿ end in 0', false],
                    ['3 and 5; 6×n; neither ends in 0', false],
                    ['2 and 7; 2ⁿ×3ⁿ; only 4ⁿ ends in 0', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Two vs. Three-Number Products: (i) HCF×LCM of (6, 20), (ii) HCF & LCM of (6, 72, 120), (iii) why the product rule fails for three numbers.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'HCF(6,20)×LCM(6,20) = 2×60 = 120. For (6,72,120): HCF = 6, LCM = 360, product = 2160 ≠ 51840.',
                'options' => [
                    ['(i) 120, (ii) HCF = 6, LCM = 360, (iii) 6×360 = 2160 ≠ 51840', true],
                    ['(i) 120, (ii) HCF = 6, LCM = 360, (iii) 6×360 = 51840', false],
                    ['(i) 60, (ii) HCF = 12, LCM = 360, (iii) 12×360 = 4320 ≠ 51840', false],
                    ['(i) 120, (ii) HCF = 3, LCM = 720, (iii) 3×720 = 2160 ≠ 51840', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — Composite Numbers Display: A = 7×11×13+13 and B = 7!+5. Find (i) A factorised, (ii) B factorised, (iii) why both are composite.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'A = 13 × 78 = 2 × 3 × 13²; B = 5 × 1009. Both have factors other than 1 and themselves.',
                'options' => [
                    ['(i) 2×3×13², (ii) 5×1009, (iii) both have factors other than 1 and themselves', true],
                    ['(i) 13×77, (ii) 5×1008, (iii) both are prime', false],
                    ['(i) 2×3×13², (ii) 5×1009, (iii) only A is composite', false],
                    ['(i) 3×13², (ii) 7×1009, (iii) both end in 5', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Irrational Numbers Board: (i) definition, (ii) non-terminating non-repeating example, (iii) why 5 − √3 ≠ a/b.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Cannot be written as p/q (p, q integers, q ≠ 0); example 0.10110111011110…; 5 − √3 = a/b yields √3 = (5b−a)/b (contradiction).',
                'options' => [
                    ['Not expressible as p/q (q ≠ 0); 0.10110111011110…; gives √3 = (5b−a)/b (contradiction)', true],
                    ['Always terminates; 0.625; gives √3 = 5a+b', false],
                    ['Equals a whole number; π = 3.14 exactly; contradiction with 5', false],
                    ['Expressible as p/q; 0.333…; gives 3 = 5', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — Three-Number Formula on (12, 15, 21): (i) pairwise HCFs, (ii) HCF(12,15,21), (iii) LCM via formula.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Pairwise HCFs are 3, 3, 3; HCF(12,15,21) = 3; LCM = (12×15×21×3)÷(3×3×3) = 420.',
                'options' => [
                    ['(i) 3, 3, 3, (ii) 3, (iii) 420', true],
                    ['(i) 3, 3, 3, (ii) 1, (iii) 210', false],
                    ['(i) 3, 5, 7, (ii) 3, (iii) 420', false],
                    ['(i) 6, 3, 3, (ii) 3, (iii) 840', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Building Numbers from Primes: M = 2×3×7×11×23 (10626) and N = 2²×3×7×11×23 (21252). Find (i) M, (ii) relation, (iii) HCF & LCM.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'M = 2×3×7×11×23, N = 2M. HCF(M, N) = 10626, LCM(M, N) = 21252.',
                'options' => [
                    ['(i) 2×3×7×11×23, (ii) N = 2M, (iii) HCF = 10626, LCM = 21252', true],
                    ['(i) 2×3×7×11×23, (ii) N = 3M, (iii) HCF = 10626, LCM = 31878', false],
                    ['(i) 2²×3×7×11×23, (ii) N = M, (iii) HCF = 21252, LCM = 10626', false],
                    ['(i) 2×3×7×11×23, (ii) N = 2M, (iii) HCF = 5313, LCM = 42504', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Real Numbers, Assessment-1', $questionsData);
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
                    'total_mark' => 150,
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
