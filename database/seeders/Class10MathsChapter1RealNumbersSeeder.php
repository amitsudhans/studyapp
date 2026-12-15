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

class Class10MathsChapter1RealNumbersSeeder extends Seeder
{
    /**
     * Seed the 50-question (150 Marks) CBSE assessment
     * ("Real Numbers, Assessment") under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 1: Real Numbers.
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
            // Section A: Q1-Q10 (1 Mark each = 10 Marks)
            [
                'name' => 'According to the Fundamental Theorem of Arithmetic, the prime factorisation of a composite number is unique except for:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By the Fundamental Theorem of Arithmetic, every composite number can be expressed uniquely as a product of primes, apart from the order in which the prime factors occur.',
                'options' => [
                    ['the largest prime factor', false],
                    ['the order in which the prime factors occur', true],
                    ['the number of digits in the number', false],
                    ['whether the number is odd or even', false],
                ],
            ],
            [
                'name' => 'The exponent of 3 in the prime factorisation of 378 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '378 = 2 × 189 = 2 × 3 × 63 = 2 × 3 × 3 × 21 = 2 × 3³ × 7. Hence, the exponent of 3 is 3.',
                'options' => [
                    ['1', false],
                    ['2', false],
                    ['3', true],
                    ['4', false],
                ],
            ],
            [
                'name' => 'If two positive integers p and q are written as p = a³b² and q = ab⁴, where a and b are prime numbers, then HCF(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'HCF takes the smallest power of each common prime factor: a¹ × b² = ab².',
                'options' => [
                    ['ab', false],
                    ['ab²', true],
                    ['a³b⁴', false],
                    ['a²b²', false],
                ],
            ],
            [
                'name' => 'Using the same p = a³b² and q = ab⁴ (a, b primes), LCM(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM takes the greatest power of each prime factor: a³ × b⁴ = a³b⁴.',
                'options' => [
                    ['ab²', false],
                    ['a²b²', false],
                    ['a³b⁴', true],
                    ['a⁴b⁶', false],
                ],
            ],
            [
                'name' => 'For which natural number n does 16ⁿ end with the digit 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16ⁿ = (2⁴)ⁿ = 2^(4n). Since its prime factorisation does not contain 5, 16ⁿ cannot end with the digit 0 for any natural number n.',
                'options' => [
                    ['n = 1', false],
                    ['n = 5', false],
                    ['n = 10', false],
                    ['No natural number n', true],
                ],
            ],
            [
                'name' => 'If HCF(54, 144) = 18, then LCM(54, 144) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM(54, 144) = (54 × 144) ÷ 18 = 3 × 144 = 432.',
                'options' => [
                    ['216', false],
                    ['432', true],
                    ['864', false],
                    ['1296', false],
                ],
            ],
            [
                'name' => 'Which of the following numbers is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.121221222122221… is non-terminating and non-repeating, hence irrational. √36 = 6, 7/11 is rational, and 0.625 terminates.',
                'options' => [
                    ['√36', false],
                    ['7/11', false],
                    ['0.121221222122221…', true],
                    ['0.625', false],
                ],
            ],
            [
                'name' => 'If p is a prime number and p divides k² (where k is a positive integer), then p definitely divides:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 1.2, if a prime p divides k², then p divides k.',
                'options' => [
                    ['k', true],
                    ['k + 1', false],
                    ['p + 1', false],
                    ['k − 1', false],
                ],
            ],
            [
                'name' => 'Assertion (A): The number 4 × 7 × 11 × 13 + 11 is a composite number. Reason (R): A composite number has at least one factor other than 1 and itself.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4×7×11×13 + 11 = 11 × (4×7×13 + 1) = 11 × 365, which has factors other than 1 and itself. Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Assertion (A): For three positive integers 6, 12, and 18, HCF(6, 12, 18) × LCM(6, 12, 18) = 6 × 12 × 18. Reason (R): For any two positive integers a and b, HCF(a, b) × LCM(a, b) = a × b.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'HCF(6,12,18) = 6 and LCM(6,12,18) = 36, so 6 × 36 = 216 ≠ 6 × 12 × 18 = 1296. Thus A is false, while R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
            ],

            // Section B: Q11-Q20 (2 Marks each = 20 Marks)
            [
                'name' => 'Express 630 as a product of its prime factors in ascending order using exponents.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '630 = 2 × 315 = 2 × 3 × 105 = 2 × 3 × 3 × 35 = 2 × 3² × 5 × 7.',
                'options' => [
                    ['2 × 3² × 5 × 7', true],
                    ['2² × 3 × 5 × 7', false],
                    ['2 × 3 × 5² × 7', false],
                    ['2 × 3² × 5 × 11', false],
                ],
            ],
            [
                'name' => 'Complete the missing entries in a factor tree where 504 = 2 × A, A = 2 × B, B = 2 × C, and C = 3 × 21. Find A, B, and C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'C = 3 × 21 = 63; B = 2 × 63 = 126; A = 2 × 126 = 252. Check: 2 × 252 = 504.',
                'options' => [
                    ['A = 252, B = 126, C = 63', true],
                    ['A = 252, B = 84, C = 42', false],
                    ['A = 168, B = 84, C = 21', false],
                    ['A = 252, B = 126, C = 42', false],
                ],
            ],
            [
                'name' => 'Check whether 18ⁿ can end with the digit 0 for any natural number n. Give a clear reason.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '18ⁿ = (2 × 3²)ⁿ = 2ⁿ × 3^(2n). A number ends with 0 only if divisible by both 2 and 5. Since 5 is not a prime factor of 18ⁿ, it can never end with 0.',
                'options' => [
                    ['No; 18ⁿ = 2ⁿ × 3^(2n) does not have 5 as a prime factor', true],
                    ['Yes; 18⁵ ends with 0 because 8 × 5 = 40', false],
                    ['Yes; every even number raised to a power ends with 0', false],
                    ['No; 18ⁿ lacks the prime factor 2', false],
                ],
            ],
            [
                'name' => 'Explain why 5 × 7 × 13 × 17 + 13 is a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 × 7 × 13 × 17 + 13 = 13 × (5 × 7 × 17 + 1) = 13 × 596 = 13 × 2² × 149. Since it has factors other than 1 and itself, it is composite.',
                'options' => [
                    ['Factoring 13 gives 13 × (595 + 1) = 13 × 596, so it has factors other than 1 and itself', true],
                    ['Because the sum ends in an odd prime digit', false],
                    ['Because adding 13 always creates a prime number', false],
                    ['Because 5 × 7 × 13 × 17 + 13 equals 13²', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 36 and 84 by the prime factorisation method.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '36 = 2² × 3², 84 = 2² × 3 × 7. HCF = 2² × 3 = 12. LCM = 2² × 3² × 7 = 252.',
                'options' => [
                    ['HCF = 12, LCM = 252', true],
                    ['HCF = 6, LCM = 504', false],
                    ['HCF = 12, LCM = 168', false],
                    ['HCF = 18, LCM = 252', false],
                ],
            ],
            [
                'name' => 'Given that HCF(252, 594) = 18, find LCM(252, 594).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LCM(252, 594) = (252 × 594) ÷ 18 = 252 × 33 = 8316.',
                'options' => [
                    ['8316', true],
                    ['4158', false],
                    ['7560', false],
                    ['9072', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 13, 17, and 23 by prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Since 13, 17, and 23 are all prime numbers, HCF = 1 and LCM = 13 × 17 × 23 = 5083.',
                'options' => [
                    ['HCF = 1, LCM = 5083', true],
                    ['HCF = 1, LCM = 391', false],
                    ['HCF = 13, LCM = 5083', false],
                    ['HCF = 1, LCM = 221', false],
                ],
            ],
            [
                'name' => 'Two city buses leave a terminal at 7:00 a.m. Bus X returns every 24 minutes and Bus Y returns every 32 minutes. After how many minutes will they meet again at the terminal?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '24 = 2³ × 3, 32 = 2⁵. LCM(24, 32) = 2⁵ × 3 = 96 minutes.',
                'options' => [
                    ['96 minutes', true],
                    ['48 minutes', false],
                    ['64 minutes', false],
                    ['128 minutes', false],
                ],
            ],
            [
                'name' => 'Show that 9 + √2 is irrational, given that √2 is irrational.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If 9 + √2 = a/b (a, b integers, b ≠ 0), then √2 = (a − 9b)/b is rational, contradicting that √2 is irrational. Hence 9 + √2 is irrational.',
                'options' => [
                    ['Assuming 9 + √2 = a/b gives √2 = (a − 9b)/b (rational), contradicting that √2 is irrational', true],
                    ['Because 9 is composite and 2 is prime, their sum is always rational', false],
                    ['Assuming 9 + √2 = a/b gives √2 = 9a + b, proving it rational', false],
                    ['Since 9 is odd, 9 + √2 terminates as a decimal', false],
                ],
            ],
            [
                'name' => 'Show that 6√3 is irrational, given that √3 is irrational.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If 6√3 = a/b (a, b integers, b ≠ 0), then √3 = a/(6b) is rational, contradicting that √3 is irrational. Hence 6√3 is irrational.',
                'options' => [
                    ['Assuming 6√3 = a/b gives √3 = a/(6b) (rational), contradicting that √3 is irrational', true],
                    ['Because 6 is divisible by 3, 6√3 simplifies to a whole number', false],
                    ['Assuming 6√3 = a/b implies 3 = 6a/b, which is impossible', false],
                    ['The product of a rational and an irrational number is always rational', false],
                ],
            ],

            // Section C: Q21-Q30 (3 Marks each = 30 Marks)
            [
                'name' => 'Find the HCF and LCM of 144 and 198 by prime factorisation and verify that HCF × LCM = 144 × 198.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '144 = 2⁴ × 3², 198 = 2 × 3² × 11. HCF = 18, LCM = 1584. HCF × LCM = 18 × 1584 = 28512 = 144 × 198.',
                'options' => [
                    ['HCF = 18, LCM = 1584; 18 × 1584 = 28512 = 144 × 198', true],
                    ['HCF = 9, LCM = 3168; product does not match', false],
                    ['HCF = 18, LCM = 792; 18 × 792 = 14256', false],
                    ['HCF = 36, LCM = 1584; 36 × 1584 = 57024', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 24, 60, and 84 using prime factorisation. Check whether 24 × 60 × 84 = HCF × LCM.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '24 = 2³ × 3, 60 = 2² × 3 × 5, 84 = 2² × 3 × 7. HCF = 12, LCM = 840. HCF × LCM = 10080 ≠ 24 × 60 × 84 = 120960.',
                'options' => [
                    ['HCF = 12, LCM = 840; No, 10080 ≠ 120960', true],
                    ['HCF = 12, LCM = 840; Yes, both equal 120960', false],
                    ['HCF = 6, LCM = 420; No, 2520 ≠ 120960', false],
                    ['HCF = 24, LCM = 840; Yes, both equal 20160', false],
                ],
            ],
            [
                'name' => 'Three runners start together from the same point on a circular track and take 14 min, 21 min, and 28 min per round. After how many minutes will they meet again at the starting point?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '14 = 2 × 7, 21 = 3 × 7, 28 = 2² × 7. LCM(14, 21, 28) = 2² × 3 × 7 = 84 minutes.',
                'options' => [
                    ['84 minutes', true],
                    ['42 minutes', false],
                    ['56 minutes', false],
                    ['168 minutes', false],
                ],
            ],
            [
                'name' => 'Find the greatest number that divides 72 and 108 exactly without remainder, and the total groups of that size formed from 72 + 108 items.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '72 = 2³ × 3², 108 = 2² × 3³. HCF = 2² × 3² = 36. Total groups = (72 + 108) ÷ 36 = 180 ÷ 36 = 5.',
                'options' => [
                    ['Greatest number = 36; total groups = 5', true],
                    ['Greatest number = 18; total groups = 10', false],
                    ['Greatest number = 36; total groups = 6', false],
                    ['Greatest number = 12; total groups = 15', false],
                ],
            ],
            [
                'name' => 'Which step correctly completes the proof that √7 is irrational using Theorem 1.2?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume √7 = a/b (coprime). Then 7b² = a², so 7 | a² ⇒ 7 | a. Writing a = 7c gives 7b² = 49c² ⇒ b² = 7c² ⇒ 7 | b, contradicting coprimality.',
                'options' => [
                    ['From 7b² = a², 7 divides a; writing a = 7c gives b² = 7c², so 7 divides b too—contradicting coprimality', true],
                    ['From 7b² = a², a must be even and b must be prime', false],
                    ['Assuming √7 = a/b implies a = b, so √7 = 1', false],
                    ['Squaring both sides yields 49b² = a², which has no integer solutions', false],
                ],
            ],
            [
                'name' => 'Which reasoning proves that 8 − √5 is irrational, given that √5 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 8 − √5 = a/b (rational). Rearranging gives √5 = 8 − a/b = (8b − a)/b, a rational number, contradicting √5 irrational.',
                'options' => [
                    ['Assuming 8 − √5 = a/b gives √5 = (8b − a)/b (rational), contradicting that √5 is irrational', true],
                    ['Squaring 8 − √5 gives 64 − 5 = 59, which is prime', false],
                    ['Because 8 > √5, their difference must be rational', false],
                    ['Assuming 8 − √5 = a/b yields 5 = 8a/b, proving 8 − √5 = 0', false],
                ],
            ],
            [
                'name' => 'Which reasoning proves that 1/√3 is irrational, given that √3 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 1/√3 = a/b (a, b integers, a ≠ 0, b ≠ 0). Taking reciprocals gives √3 = b/a (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 1/√3 = a/b gives √3 = b/a (rational), contradicting that √3 is irrational', true],
                    ['Because 1 is rational, any fraction with numerator 1 is rational', false],
                    ['Multiplying by √3 gives 1/3, which proves 1/√3 is rational', false],
                    ['Since 3 is odd, its square root reciprocal terminates', false],
                ],
            ],
            [
                'name' => 'Which reasoning proves that 4 + 3√2 is irrational, given that √2 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assume 4 + 3√2 = a/b (rational). Then √2 = (a − 4b)/(3b) is rational, contradicting √2 irrational.',
                'options' => [
                    ['Assuming 4 + 3√2 = a/b gives √2 = (a − 4b)/(3b) (rational), contradicting that √2 is irrational', true],
                    ['Because 4 + 3 = 7 is prime, 4 + 3√2 is rational', false],
                    ['Assuming 4 + 3√2 = a/b gives 2 = (a − 4b)/3, which is an integer', false],
                    ['Multiplying by √2 removes all irrational terms', false],
                ],
            ],
            [
                'name' => 'Using LCM(6,12,18) = [6·12·18·HCF(6,12,18)] ÷ [HCF(6,12)·HCF(12,18)·HCF(6,18)], what is the verified value?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'All pairwise HCFs and HCF(6,12,18) equal 6. So LCM = (6 × 12 × 18 × 6) ÷ (6 × 6 × 6) = 7776 ÷ 216 = 36.',
                'options' => [
                    ['7776 ÷ 216 = 36', true],
                    ['1296 ÷ 216 = 6', false],
                    ['7776 ÷ 108 = 72', false],
                    ['1296 ÷ 36 = 36', false],
                ],
            ],
            [
                'name' => 'Why is the prime factorisation of the denominator q of p/q (q ≠ 0) important, and what are the two main applications of the Fundamental Theorem of Arithmetic in Section 1.1?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The prime factors of q reveal whether p/q has a terminating decimal (only 2s and 5s) or non-terminating repeating decimal. The FTA is mainly used to prove irrationality of numbers like √2, √3, √5 and to analyse decimal expansions of rational numbers.',
                'options' => [
                    ['It tells whether p/q terminates (only 2s and 5s in q); FTA proves irrationality of √2, √3, √5 and classifies decimal expansions', true],
                    ['It determines whether p is prime; FTA is only used for adding fractions', false],
                    ['It replaces all irrational numbers with terminating decimals', false],
                    ['It guarantees every fraction has denominator divisible by 10', false],
                ],
            ],

            // Section D: Q31-Q40 (5 Marks each = 50 Marks)
            [
                'name' => 'Which statement correctly states the Fundamental Theorem of Arithmetic and summarises the proof that √2 is irrational?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Every composite number is uniquely expressible as a product of primes (ignoring order). Assuming √2 = a/b (coprime) leads to 2b² = a², so 2 divides both a and b—contradicting coprimality.',
                'options' => [
                    ['Unique prime factorisation (up to order); assuming √2 = a/b (coprime) gives 2 | a and 2 | b, contradicting coprimality', true],
                    ['Every integer is prime; √2 is proven irrational by rounding 1.414', false],
                    ['Prime factorisation differs each time; √2 = 141/100 exactly', false],
                    ['Only even numbers factor into primes; 2b² = a² implies b = 1', false],
                ],
            ],
            [
                'name' => 'In proving √3 is irrational, when 3b² = a² (with a, b coprime), why must 3 divide both a and b?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3b² = a² ⇒ 3 divides a² ⇒ 3 divides a (Theorem 1.2). Setting a = 3c gives 3b² = 9c² ⇒ b² = 3c² ⇒ 3 divides b² ⇒ 3 divides b.',
                'options' => [
                    ['3 | a² gives 3 | a; substituting a = 3c yields b² = 3c², so 3 | b as well', true],
                    ['Because every odd number is divisible by 3', false],
                    ['Substituting a = 3c gives b = 9c, so 3 divides only c', false],
                    ['3b² = a² directly implies a = b = 3', false],
                ],
            ],
            [
                'name' => 'Prove step by step that √5 is irrational, and hence show that 2 − 5√5 is also irrational. Which deduction is valid?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5b² = a² shows 5 divides both coprime a and b (contradiction), proving √5 irrational. Then if 2 − 5√5 = p/q, √5 = (2q − p)/(5q) would be rational—another contradiction.',
                'options' => [
                    ['√5 is irrational (contradiction on coprime a, b); then 2 − 5√5 = p/q gives √5 = (2q − p)/(5q) (rational), contradiction', true],
                    ['Because 5 is prime, 2 − 5√5 simplifies to −3', false],
                    ['Assuming 2 − 5√5 = p/q gives √5 = 2p + 5q (irrational), confirming rationality', false],
                    ['Both √5 and 2 − 5√5 are terminating decimals', false],
                ],
            ],
            [
                'name' => 'Given √3 is irrational, which pair correctly shows both 7 + 2√3 and 5/√3 are irrational?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'If 7 + 2√3 = r (rational), √3 = (r − 7)/2 (rational—contradiction). If 5/√3 = s (rational, s ≠ 0), √3 = 5/s (rational—contradiction).',
                'options' => [
                    ['√3 = (r − 7)/2 and √3 = 5/s would both be rational, contradicting √3 irrational', true],
                    ['√3 = 2r + 7 and √3 = 5s would both be integers', false],
                    ['7 + 2√3 is irrational, while 5/√3 = 5√3/3 is rational', false],
                    ['Neither expression can be rearranged for √3', false],
                ],
            ],
            [
                'name' => 'A warehouse has 120 notebooks, 168 pens, and 216 pencils packed into identical boxes (one kind per box, maximum equal count). Find: (a) max items/box, (b) total boxes, (c) LCM(120, 168, 216).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '120 = 2³×3×5, 168 = 2³×3×7, 216 = 2³×3³. (a) HCF = 24 items/box. (b) Boxes = 5 + 7 + 9 = 21. (c) LCM = 2³×3³×5×7 = 7560.',
                'options' => [
                    ['(a) 24, (b) 21 boxes, (c) 7560', true],
                    ['(a) 12, (b) 42 boxes, (c) 3780', false],
                    ['(a) 24, (b) 18 boxes, (c) 5040', false],
                    ['(a) 36, (b) 14 boxes, (c) 7560', false],
                ],
            ],
            [
                'name' => 'Find HCF and LCM of 336 and 54, verify HCF × LCM = Product, and check whether 336ⁿ or 54ⁿ can end with 0 for any natural number n.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '336 = 2⁴ × 3 × 7, 54 = 2 × 3³. HCF = 6, LCM = 3024. 6 × 3024 = 18144 = 336 × 54. Neither contains prime factor 5, so neither can end in 0.',
                'options' => [
                    ['HCF = 6, LCM = 3024, product = 18144; neither 336ⁿ nor 54ⁿ can end in 0 (no factor 5)', true],
                    ['HCF = 6, LCM = 3024, product = 18144; both end in 0 when n = 5', false],
                    ['HCF = 18, LCM = 1008, product = 18144; only 336ⁿ can end in 0', false],
                    ['HCF = 12, LCM = 1512, product = 18144; neither can end in 0', false],
                ],
            ],
            [
                'name' => 'Using the three-number formulas, compute LCM(10, 15, 25) and HCF(10, 15, 25) and verify via prime factorisation.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10 = 2×5, 15 = 3×5, 25 = 5². HCF = 5, LCM = 2×3×5² = 150. Formula check: LCM = (3750×5)÷(5×5×5) = 150; HCF = (3750×150)÷(30×75×50) = 5.',
                'options' => [
                    ['HCF = 5, LCM = 150 (formula and prime factorisation agree)', true],
                    ['HCF = 5, LCM = 75 (formula gives 150)', false],
                    ['HCF = 10, LCM = 300', false],
                    ['HCF = 1, LCM = 150', false],
                ],
            ],
            [
                'name' => 'Which factorisations correctly prove all three are composite: (a) 11×13×17×19+17, (b) 9!+9, (c) 3×5×7+5×11?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 17 × (11×13×19 + 1) = 17 × 2718; (b) 9 × (8! + 1) = 9 × 40321; (c) 5 × (21 + 11) = 5 × 32 = 160.',
                'options' => [
                    ['(a) 17 × 2718, (b) 9 × 40321, (c) 5 × 32 (all have factors other than 1 and themselves)', true],
                    ['(a) 17 × 2717, (b) 9 × 40320, (c) 5 × 31', false],
                    ['(a) 13 × 2718, (b) 8 × 40321, (c) 11 × 15', false],
                    ['Only (a) and (c) are composite; (b) is prime', false],
                ],
            ],
            [
                'name' => 'How does proof by contradiction prove that √11 is irrational?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Assume √11 = a/b (coprime integers, b ≠ 0). Then 11b² = a² ⇒ 11 | a. Writing a = 11c yields b² = 11c² ⇒ 11 | b, contradicting coprimality.',
                'options' => [
                    ['Assume √11 = a/b (coprime); 11b² = a² implies 11 divides both a and b, contradicting coprimality', true],
                    ['Test decimal digits up to 5 places to prove no pattern exists', false],
                    ['Show 11 is odd and therefore cannot have a rational square root', false],
                    ['Assume √11 = a/b and conclude 11 = 1', false],
                ],
            ],
            [
                'name' => 'A number N has prime factorisation 2⁴ × 3² × 5 × 7. Find: (a) N, (b) HCF(N, 360) and LCM(N, 360), (c) whether Nᵏ ends with 0 for every natural number k ≥ 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'N = 16 × 9 × 5 × 7 = 5040. 360 = 2³ × 3² × 5. HCF = 360, LCM = 5040. Since N contains both 2 and 5 (factor 10), Nᵏ ends with 0 for every k ≥ 1.',
                'options' => [
                    ['(a) 5040, (b) HCF = 360, LCM = 5040, (c) Yes, N contains both 2 and 5', true],
                    ['(a) 2520, (b) HCF = 180, LCM = 2520, (c) Yes, N ends in 5', false],
                    ['(a) 5040, (b) HCF = 180, LCM = 10080, (c) No, fails for odd k', false],
                    ['(a) 5040, (b) HCF = 360, LCM = 720, (c) Yes, N is divisible by 7', false],
                ],
            ],

            // Section E: Q41-Q50 (4 Marks each = 40 Marks)
            [
                'name' => 'Case Study 1 — Sports Field Relay: Meera (12 min), Arjun (15 min), and Kabir (18 min) start together at 6:30 a.m. Find (i) prime factors of 18, (ii) HCF(12,15,18), (iii) when they next meet at the start.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 18 = 2 × 3²; (ii) HCF(12,15,18) = 3; (iii) LCM(12,15,18) = 2² × 3² × 5 = 180 min = 3 hours → 9:30 a.m.',
                'options' => [
                    ['(i) 2 × 3², (ii) 3, (iii) after 180 min at 9:30 a.m.', true],
                    ['(i) 2² × 3, (ii) 3, (iii) after 90 min at 8:00 a.m.', false],
                    ['(i) 2 × 3², (ii) 6, (iii) after 180 min at 9:30 a.m.', false],
                    ['(i) 3² × 2, (ii) 1, (iii) after 120 min at 8:30 a.m.', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Library Book Stacks: 96 English novels and 144 Science books in equal single-subject stacks of max height. Find (i) 96, (ii) 144 as prime powers, (iii) max height & total stacks.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 96 = 2⁵ × 3; (ii) 144 = 2⁴ × 3²; (iii) HCF = 2⁴ × 3 = 48 books/stack; total stacks = 96/48 + 144/48 = 2 + 3 = 5 stacks.',
                'options' => [
                    ['(i) 2⁵ × 3, (ii) 2⁴ × 3², (iii) 48 books/stack, 5 stacks', true],
                    ['(i) 2⁴ × 3, (ii) 2⁴ × 3², (iii) 24 books/stack, 10 stacks', false],
                    ['(i) 2⁵ × 3, (ii) 2³ × 3², (iii) 48 books/stack, 6 stacks', false],
                    ['(i) 2⁵ × 3, (ii) 2⁴ × 3², (iii) 32 books/stack, 8 stacks', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Digital Clock Chimes: Chimes ring every 16 s, 24 s, and 40 s (together at 12:00:00 noon). Find (i) HCF(16,24,40), (ii) LCM(16,24), (iii) when all three next ring together.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '16 = 2⁴, 24 = 2³ × 3, 40 = 2³ × 5. (i) HCF = 8; (ii) LCM(16,24) = 48; (iii) LCM(16,24,40) = 2⁴ × 3 × 5 = 240 s = 4 minutes.',
                'options' => [
                    ['(i) 8, (ii) 48, (iii) after 240 s (4 minutes)', true],
                    ['(i) 8, (ii) 48, (iii) after 120 s (2 minutes)', false],
                    ['(i) 4, (ii) 24, (iii) after 240 s (4 minutes)', false],
                    ['(i) 8, (ii) 72, (iii) after 480 s (8 minutes)', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — Factor Tree Puzzle: X = 2 × 13860, 13860 = 2 × 6930, 6930 = 2 × 3465, 3465 = 3 × 1155, 1155 = 3 × 385, 385 = 5 × 77, 77 = 7 × 11. Find (i) X, (ii) prime form, (iii) HCF & LCM with 210.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) X = 27720; (ii) X = 2³ × 3² × 5 × 7 × 11; 210 = 2 × 3 × 5 × 7. (iii) HCF = 2×3×5×7 (210), LCM = 2³×3²×5×7×11 (27720).',
                'options' => [
                    ['(i) 27720, (ii) 2³×3²×5×7×11, (iii) HCF = 2×3×5×7, LCM = 2³×3²×5×7×11', true],
                    ['(i) 13860, (ii) 2²×3²×5×7×11, (iii) HCF = 2×3×5, LCM = 2²×3²×5×7×11', false],
                    ['(i) 27720, (ii) 2³×3²×5×7×11, (iii) HCF = 2×3×5×11, LCM = 2³×3²×5×7', false],
                    ['(i) 27720, (ii) 2⁴×3×5×7×11, (iii) HCF = 210, LCM = 55440', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Ending Digits of Exponential Numbers: Rohan examines 6ⁿ, 12ⁿ, and 20ⁿ (n ∈ N). Find (i) 6ⁿ, (ii) if 12ⁿ contains 5, (iii) if 20ⁿ can end in 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6ⁿ = 2ⁿ × 3ⁿ; (ii) No, 12ⁿ = 2^(2n) × 3ⁿ lacks factor 5; (iii) Yes, 20ⁿ = 2^(2n) × 5ⁿ has both prime factors 2 and 5, so it ends in 0 for every n ∈ N.',
                'options' => [
                    ['(i) 2ⁿ × 3ⁿ, (ii) No (only 2 and 3), (iii) Yes, 20ⁿ = 2^(2n) × 5ⁿ has both 2 and 5', true],
                    ['(i) 2ⁿ × 3ⁿ, (ii) Yes, (iii) No, 20ⁿ never ends in 0', false],
                    ['(i) 6 × n, (ii) No, (iii) Yes, only for even n', false],
                    ['(i) 2ⁿ × 3ⁿ, (ii) No, (iii) No, lacks factor 3', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Orchard Planting: 105 mango, 140 guava, and 175 lemon saplings in equal single-variety rows (fewest rows). Find (i) 105, (ii) 175, (iii) saplings/row & total rows.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 105 = 3 × 5 × 7; (ii) 175 = 5² × 7; 140 = 2² × 5 × 7. (iii) HCF = 35 saplings/row; total rows = 3 + 4 + 5 = 12.',
                'options' => [
                    ['(i) 3 × 5 × 7, (ii) 5² × 7, (iii) 35 saplings/row, 12 rows', true],
                    ['(i) 3 × 5 × 7, (ii) 5 × 7², (iii) 35 saplings/row, 12 rows', false],
                    ['(i) 3 × 5 × 7, (ii) 5² × 7, (iii) 7 saplings/row, 60 rows', false],
                    ['(i) 3 × 5 × 7, (ii) 5² × 7, (iii) 35 saplings/row, 15 rows', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — HCF & LCM Verification: For a = 168 and b = 180, find (i) 168, (ii) 180 as prime powers, (iii) HCF, LCM, and product a × b.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 168 = 2³ × 3 × 7; (ii) 180 = 2² × 3² × 5; (iii) HCF = 12, LCM = 2520, and 12 × 2520 = 30240 = 168 × 180.',
                'options' => [
                    ['(i) 2³×3×7, (ii) 2²×3²×5, (iii) HCF = 12, LCM = 2520, product = 30240', true],
                    ['(i) 2³×3×7, (ii) 2²×3²×5, (iii) HCF = 6, LCM = 5040, product = 30240', false],
                    ['(i) 2²×3×7, (ii) 2²×3²×5, (iii) HCF = 12, LCM = 1260, product = 15120', false],
                    ['(i) 2³×3×7, (ii) 2³×3×5, (iii) HCF = 24, LCM = 1260, product = 30240', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Traffic Signal Synchronisation: Signals turn green every 30 s, 45 s, and 60 s (together at 8:15 a.m.). Find (i) HCF(30,45,60), (ii) LCM(30,45), (iii) exact next time all three turn green together.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '30 = 2×3×5, 45 = 3²×5, 60 = 2²×3×5. (i) HCF = 15; (ii) LCM(30,45) = 90; (iii) LCM(30,45,60) = 180 s = 3 min → 8:18 a.m.',
                'options' => [
                    ['(i) 15, (ii) 90, (iii) 8:18 a.m.', true],
                    ['(i) 15, (ii) 90, (iii) 8:16:30 a.m.', false],
                    ['(i) 5, (ii) 90, (iii) 8:20 a.m.', false],
                    ['(i) 15, (ii) 45, (iii) 8:18 a.m.', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — Exploring Irrational Expressions: Identify (i) a non-terminating non-repeating decimal, (ii) whether (3+√2)(3−√2) is rational, (iii) why 5+2√2 is irrational.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) e.g. 0.1010010001…; (ii) (3+√2)(3−√2) = 9 − 2 = 7 (rational); (iii) 5+2√2 = a/b ⇒ √2 = (a−5b)/(2b) (rational), contradiction.',
                'options' => [
                    ['(i) 0.1010010001…, (ii) Rational (= 7), (iii) gives √2 = (a−5b)/(2b), contradicting √2 irrational', true],
                    ['(i) 0.125, (ii) Irrational, (iii) gives √2 = 5a+2b', false],
                    ['(i) 0.333…, (ii) Rational (= 7), (iii) 5+2√2 simplifies to 7', false],
                    ['(i) 0.1010010001…, (ii) Irrational (= 5), (iii) contradiction with 5 prime', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Composite Numbers in Packaging: A = 7×11×13+13 and B = 3×5×7×9+5. Find (i) A as prime powers, (ii) factored form of B, (iii) HCF(A, B) and LCM(A, B).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'A = 13 × 78 = 2 × 3 × 13² (1014). B = 5 × 190 = 2 × 5² × 19 (950). HCF(A, B) = 2; LCM(A, B) = 2 × 3 × 5² × 13² × 19 = 481650.',
                'options' => [
                    ['(i) 2×3×13², (ii) 5×190 = 2×5²×19, (iii) HCF = 2, LCM = 481650', true],
                    ['(i) 2×3×13², (ii) 5×189, (iii) HCF = 1, LCM = 481650', false],
                    ['(i) 3×13², (ii) 2×5²×19, (iii) HCF = 1, LCM = 240825', false],
                    ['(i) 2×3×13², (ii) 2×5²×19, (iii) HCF = 10, LCM = 96330', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Real Numbers, Assessment',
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

                $question->answers()->delete();
                foreach ($qData['options'] as [$optText, $isCorrect]) {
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
