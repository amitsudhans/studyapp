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

class Class10MathsChapter1RealNumbersSet2Seeder extends Seeder
{
    /**
     * Seed Set 2 (50 Questions, 150 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 1: Real Numbers.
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
                'name' => "Euclid's division algorithm is mainly used in the chapter's introduction to compute the:",
                'description' => $secA,
                'marks' => 1,
                'solution' => "Euclid's division algorithm is mainly used to compute the HCF of two positive integers.",
                'options' => [
                    ['Sum of two irrational numbers', false],
                    ['HCF of two positive integers', true],
                    ['Area of a triangle', false],
                    ['Square root of a prime number', false],
                ],
            ],
            [
                'name' => 'Which of the following is the prime factorisation of 140?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '140 = 2 × 70 = 2 × 2 × 35 = 2² × 5 × 7.',
                'options' => [
                    ['2² × 5 × 7', true],
                    ['2 × 5² × 7', false],
                    ['2² × 3 × 7', false],
                    ['2 × 5 × 7²', false],
                ],
            ],
            [
                'name' => 'If p = 2³ × 3 × 7³ and q = 2² × 3 × 7 × 11, then HCF(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common primes with smallest powers: 2² × 3 × 7.',
                'options' => [
                    ['2³ × 3 × 7³ × 11', false],
                    ['2 × 3 × 7', false],
                    ['2² × 3 × 7', true],
                    ['2² × 3 × 11', false],
                ],
            ],
            [
                'name' => 'For p = 2³ × 3 × 7³ and q = 2² × 3 × 7 × 11, the value of LCM(p, q) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All primes with greatest powers: 2³ × 3 × 7³ × 11.',
                'options' => [
                    ['2² × 3 × 7', false],
                    ['2³ × 3 × 7³', false],
                    ['2⁵ × 3² × 7⁴ × 11', false],
                    ['2³ × 3 × 7³ × 11', true],
                ],
            ],
            [
                'name' => 'Which of these expressions contains both 2 and 5 in its prime factorisation for every natural number n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10ⁿ = 2ⁿ × 5ⁿ contains both prime factors 2 and 5 for every n ∈ N.',
                'options' => [
                    ['4ⁿ', false],
                    ['6ⁿ', false],
                    ['10ⁿ', true],
                    ['9ⁿ', false],
                ],
            ],
            [
                'name' => 'Given HCF(26, 91) = 13, what is LCM(26, 91)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'LCM = (26 × 91) ÷ 13 = 2 × 91 = 182.',
                'options' => [
                    ['91', false],
                    ['182', true],
                    ['364', false],
                    ['2366', false],
                ],
            ],
            [
                'name' => 'Which of the following is NOT irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√49 = 7, which is a rational integer.',
                'options' => [
                    ['√3', false],
                    ['π', false],
                    ['−√2/√3', false],
                    ['√49', true],
                ],
            ],
            [
                'name' => 'Theorem 1.2 states that if a prime p divides a² (where a is a positive integer), then p divides:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By Theorem 1.2, if prime p divides a², then p divides a.',
                'options' => [
                    ['a', true],
                    ['a + p', false],
                    ['a − 1', false],
                    ['p + 1', false],
                ],
            ],
            [
                'name' => 'Assertion (A): √3 is an irrational number. Reason (R): If a prime p divides a² (a ∈ Z⁺), then p divides a.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and Theorem 1.2 (R) is directly used to prove √3 is irrational (A).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => 'Assertion (A): The number 4ⁿ ends with the digit 0 when n = 5. Reason (R): The only prime factor in the prime factorisation of 4ⁿ is 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4⁵ = 1024 does not end with 0, so A is false. Since 4ⁿ = 2^(2n), R is true.',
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
                'name' => 'Factorise 253 and 1771 into prime factors.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '253 = 11 × 23; 1771 = 7 × 11 × 23.',
                'options' => [
                    ['253 = 11 × 23; 1771 = 7 × 11 × 23', true],
                    ['253 = 7 × 23; 1771 = 3 × 11 × 23', false],
                    ['253 = 11 × 23; 1771 = 5 × 11 × 23', false],
                    ['253 = 11 × 19; 1771 = 7 × 11 × 23', false],
                ],
            ],
            [
                'name' => 'Evaluate 3 × 7 × 11 × 23.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 × 7 × 11 × 23 = 21 × 253 = 5313.',
                'options' => [
                    ['5313', true],
                    ['1771', false],
                    ['10626', false],
                    ['8232', false],
                ],
            ],
            [
                'name' => 'Explain why 12ⁿ cannot end with the digit 0 for any natural number n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12ⁿ = (2² × 3)ⁿ = 2^(2n) × 3ⁿ. It does not contain prime factor 5, so it cannot end with 0.',
                'options' => [
                    ['12ⁿ = 2^(2n) × 3ⁿ lacks the prime factor 5', true],
                    ['12ⁿ lacks the prime factor 2', false],
                    ['12⁵ ends in 0 because 2 × 5 = 10', false],
                    ['12 is an odd multiple of 3', false],
                ],
            ],
            [
                'name' => 'Explain why 3 × 5 × 7 × 11 + 11 is a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Factoring 11 gives 11 × (105 + 1) = 11 × 106 = 2 × 11 × 53, which has factors other than 1 and itself.',
                'options' => [
                    ['Factoring 11 gives 11 × 106 = 2 × 11 × 53 (more than two factors)', true],
                    ['Because adding 11 always gives an even prime', false],
                    ['Because 3 × 5 × 7 × 11 is divisible by 10', false],
                    ['Because it equals 11²', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 54 and 90 by prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '54 = 2 × 3³, 90 = 2 × 3² × 5. HCF = 2 × 3² = 18; LCM = 2 × 3³ × 5 = 270.',
                'options' => [
                    ['HCF = 18, LCM = 270', true],
                    ['HCF = 9, LCM = 540', false],
                    ['HCF = 18, LCM = 180', false],
                    ['HCF = 6, LCM = 270', false],
                ],
            ],
            [
                'name' => 'Given that HCF(120, 168) = 24, find LCM(120, 168).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'LCM = (120 × 168) ÷ 24 = 5 × 168 = 840.',
                'options' => [
                    ['840', true],
                    ['420', false],
                    ['1680', false],
                    ['720', false],
                ],
            ],
            [
                'name' => 'Find the HCF and LCM of 11, 13, and 19 by prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'All three are primes, so HCF = 1 and LCM = 11 × 13 × 19 = 2717.',
                'options' => [
                    ['HCF = 1, LCM = 2717', true],
                    ['HCF = 1, LCM = 143', false],
                    ['HCF = 11, LCM = 2717', false],
                    ['HCF = 1, LCM = 247', false],
                ],
            ],
            [
                'name' => 'Two bells ring every 16 minutes and 24 minutes respectively. If they ring together at 9:00 a.m., after how many minutes will they ring together again?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 = 2⁴, 24 = 2³ × 3. LCM(16, 24) = 2⁴ × 3 = 48 minutes.',
                'options' => [
                    ['48 minutes', true],
                    ['24 minutes', false],
                    ['36 minutes', false],
                    ['96 minutes', false],
                ],
            ],
            [
                'name' => 'Show that 8 + √3 is irrational, given that √3 is irrational.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Assuming 8 + √3 = a/b gives √3 = (a − 8b)/b (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 8 + √3 = a/b gives √3 = (a − 8b)/b (rational), contradicting √3 irrational', true],
                    ['8 + √3 is rational because 8 is a cube', false],
                    ['Rearranging gives √3 = 8a + b', false],
                    ['Sum of rational and irrational is always rational', false],
                ],
            ],
            [
                'name' => 'Show that 5√2 is irrational, given that √2 is irrational.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Assuming 5√2 = a/b gives √2 = a/(5b) (rational), contradicting √2 irrational.',
                'options' => [
                    ['Assuming 5√2 = a/b gives √2 = a/(5b) (rational), contradicting √2 irrational', true],
                    ['5√2 equals 5/2, which terminates', false],
                    ['Product of rational and irrational is rational', false],
                    ['Squaring gives 50, proving it rational', false],
                ],
            ],

            // Section C (Q21–Q30, 3 Marks each)
            [
                'name' => 'Find HCF and LCM of 108 and 162 by prime factorisation, and verify HCF × LCM = 108 × 162.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '108 = 2² × 3³, 162 = 2 × 3⁴. HCF = 54, LCM = 324. Product = 54 × 324 = 17496 = 108 × 162.',
                'options' => [
                    ['HCF = 54, LCM = 324; product = 17496', true],
                    ['HCF = 27, LCM = 648; product = 17496', false],
                    ['HCF = 54, LCM = 162; product = 8748', false],
                    ['HCF = 18, LCM = 324; product = 5832', false],
                ],
            ],
            [
                'name' => 'Find HCF and LCM of 30, 45, and 75 by prime factorisation. Check whether 30 × 45 × 75 = HCF × LCM.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '30 = 2×3×5, 45 = 3²×5, 75 = 3×5². HCF = 15, LCM = 450. 15×450 = 6750 ≠ 30×45×75 = 101250.',
                'options' => [
                    ['HCF = 15, LCM = 450; No, 6750 ≠ 101250', true],
                    ['HCF = 15, LCM = 450; Yes, both equal 101250', false],
                    ['HCF = 5, LCM = 900; No, 4500 ≠ 101250', false],
                    ['HCF = 15, LCM = 225; No, 3375 ≠ 101250', false],
                ],
            ],
            [
                'name' => 'Three cyclists take 10 min, 15 min, and 20 min per lap on a circular velodrome. Starting together, after how many minutes will all three meet again at the start?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'LCM(10, 15, 20) = 2² × 3 × 5 = 60 minutes.',
                'options' => [
                    ['60 minutes', true],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['120 minutes', false],
                ],
            ],
            [
                'name' => 'Find the greatest number that divides 84 and 126 exactly, and the total equal groups formed from 84 + 126 items.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '84 = 2²×3×7, 126 = 2×3²×7. HCF = 42. Total groups = (84 + 126) ÷ 42 = 5.',
                'options' => [
                    ['Greatest number = 42; total groups = 5', true],
                    ['Greatest number = 21; total groups = 10', false],
                    ['Greatest number = 42; total groups = 6', false],
                    ['Greatest number = 14; total groups = 15', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 9 − √2 is irrational, given that √2 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assuming 9 − √2 = a/b gives √2 = (9b − a)/b (rational), contradicting √2 irrational.',
                'options' => [
                    ['Assuming 9 − √2 = a/b gives √2 = (9b − a)/b (rational), contradicting √2 irrational', true],
                    ['9 − √2 equals 7, which is prime', false],
                    ['Assuming 9 − √2 = a/b gives √2 = 9a + b', false],
                    ['Difference of rational and irrational is rational', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 4√5 is irrational, given that √5 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assuming 4√5 = a/b gives √5 = a/(4b) (rational), contradicting √5 irrational.',
                'options' => [
                    ['Assuming 4√5 = a/b gives √5 = a/(4b) (rational), contradicting √5 irrational', true],
                    ['Because 4 is a perfect square, 4√5 is rational', false],
                    ['Rearranging gives √5 = 4a + b', false],
                    ['Squaring proves it rational', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 1/√5 is irrational, given that √5 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assuming 1/√5 = a/b (a ≠ 0, b ≠ 0) gives √5 = b/a (rational), contradicting √5 irrational.',
                'options' => [
                    ['Assuming 1/√5 = a/b gives √5 = b/a (rational), contradicting √5 irrational', true],
                    ['Numerator 1 makes every fraction rational', false],
                    ['Squaring gives 1/5 so it is rational', false],
                    ['Reciprocal of an irrational is always rational', false],
                ],
            ],
            [
                'name' => 'Which deduction proves that 2 + 5√3 is irrational, given that √3 is irrational?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Assuming 2 + 5√3 = a/b gives √3 = (a − 2b)/(5b) (rational), contradicting √3 irrational.',
                'options' => [
                    ['Assuming 2 + 5√3 = a/b gives √3 = (a − 2b)/(5b) (rational), contradicting √3 irrational', true],
                    ['2 + 5 = 7 so 2 + 5√3 = 7√3 is rational', false],
                    ['Rearranging gives √3 = 5a + 2b', false],
                    ['Any expression with 2 is rational', false],
                ],
            ],
            [
                'name' => 'Using the three-number formula from A Note to the Reader, what are HCF(8, 9, 25) and LCM(8, 9, 25)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'All pairwise HCFs are 1 and HCF(8,9,25) = 1. LCM = (8×9×25×1) ÷ (1×1×1) = 1800.',
                'options' => [
                    ['HCF = 1, LCM = 1800', true],
                    ['HCF = 1, LCM = 900', false],
                    ['HCF = 2, LCM = 1800', false],
                    ['HCF = 1, LCM = 3600', false],
                ],
            ],
            [
                'name' => 'Which pair of properties from Section 1.3 correctly describes combinations of rational and irrational numbers?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum/difference of a rational and irrational is irrational; product/quotient of a non-zero rational and irrational is irrational.',
                'options' => [
                    ['Sum/difference is irrational; product/quotient (with non-zero rational) is irrational', true],
                    ['Sum is always rational; product is always irrational', false],
                    ['Difference is always 0; quotient is always an integer', false],
                    ['Both sums and products are always rational', false],
                ],
            ],

            // Section D (Q31–Q40, 5 Marks each)
            [
                'name' => 'State the Fundamental Theorem of Arithmetic and identify the key contradiction proving √5 is irrational.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Unique prime factorisation (ignoring order). Assuming √5 = a/b (coprime) gives 5b² = a², so 5 divides both a and b—contradicting coprimality.',
                'options' => [
                    ['Unique prime factorisation (up to order); 5b² = a² forces 5 to divide both coprime a and b', true],
                    ['Every composite is prime; √5 = 2.236 exactly', false],
                    ['Prime factors are never unique; b = 1 always', false],
                    ['Only multiples of 10 factorise uniquely', false],
                ],
            ],
            [
                'name' => 'Why can r/s (integers, s ≠ 0) be reduced to coprime integers a/b when proving √2 is irrational?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'If r and s share a common factor other than 1, dividing both by that common factor removes it and produces coprime integers a and b.',
                'options' => [
                    ['Dividing r and s by any common factor (> 1) yields coprime integers a and b with no common factor except 1', true],
                    ['Because every pair of integers is automatically coprime', false],
                    ['Because √2 is always an integer', false],
                    ['Because s is replaced by 1', false],
                ],
            ],
            [
                'name' => 'Prove √3 is irrational and hence show 5 − 2√3 is irrational. Which deduction is valid?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3b² = a² proves √3 irrational. Then 5 − 2√3 = p/q gives √3 = (5q − p)/(2q) (rational—contradiction).',
                'options' => [
                    ['3 divides both coprime a and b (√3 irrational); then 5 − 2√3 = p/q gives √3 = (5q − p)/(2q), contradiction', true],
                    ['Because 5 − 2 = 3, the expression simplifies to √3', false],
                    ['5 − 2√3 = p/q gives √3 = 5p + 2q', false],
                    ['5 − 2√3 is a terminating decimal', false],
                ],
            ],
            [
                'name' => 'For 510 and 92, find HCF, LCM, product, and check whether 510ⁿ ends with 0 for every natural number n.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '510 = 2×3×5×17, 92 = 2²×23. HCF = 2, LCM = 23460, Product = 46920. Yes, 510 has both 2 and 5, so 510ⁿ ends with 0 for every n ∈ N.',
                'options' => [
                    ['HCF = 2, LCM = 23460, product = 46920; Yes, 510ⁿ ends with 0 for every n ∈ N', true],
                    ['HCF = 2, LCM = 23460, product = 46920; No, never ends with 0', false],
                    ['HCF = 4, LCM = 11730, product = 46920; Yes', false],
                    ['HCF = 2, LCM = 46920, product = 93840; Yes', false],
                ],
            ],
            [
                'name' => 'A school packs 144 physics, 180 chemistry, and 216 biology books into equal single-subject bundles (max size). Find (a) max/bundle, (b) total bundles, (c) LCM(144,180,216).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '144 = 2⁴×3², 180 = 2²×3²×5, 216 = 2³×3³. (a) HCF = 36; (b) 4+5+6 = 15 bundles; (c) LCM = 2⁴×3³×5 = 2160.',
                'options' => [
                    ['(a) 36, (b) 15 bundles, (c) 2160', true],
                    ['(a) 18, (b) 30 bundles, (c) 1080', false],
                    ['(a) 36, (b) 18 bundles, (c) 2160', false],
                    ['(a) 12, (b) 45 bundles, (c) 1440', false],
                ],
            ],
            [
                'name' => 'Using the three-number formulas in A Note to the Reader, find LCM(12, 18, 30) and HCF(12, 18, 30).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '12 = 2²×3, 18 = 2×3², 30 = 2×3×5. HCF = 6, LCM = 2²×3²×5 = 180.',
                'options' => [
                    ['HCF = 6, LCM = 180', true],
                    ['HCF = 3, LCM = 360', false],
                    ['HCF = 6, LCM = 90', false],
                    ['HCF = 12, LCM = 180', false],
                ],
            ],
            [
                'name' => 'Which of 2ⁿ, 14ⁿ, and 30ⁿ can end with the digit 0 for every natural number n?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2ⁿ lacks 5; 14ⁿ = 2ⁿ×7ⁿ lacks 5; 30ⁿ = 2ⁿ×3ⁿ×5ⁿ has both 2 and 5, so only 30ⁿ ends with 0.',
                'options' => [
                    ['Only 30ⁿ (contains both 2 and 5)', true],
                    ['Only 2ⁿ and 14ⁿ', false],
                    ['All three end in 0', false],
                    ['None of them', false],
                ],
            ],
            [
                'name' => 'Which factorisations prove all three are composite: (a) 5×11×17×19+17, (b) 8!+8, (c) 2×3×7×11+3×13?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 17 × (1045 + 1) = 17 × 1046; (b) 8 × (5040 + 1) = 8 × 5041; (c) 3 × (154 + 13) = 3 × 167.',
                'options' => [
                    ['(a) 17 × 1046, (b) 8 × 5041, (c) 3 × 167', true],
                    ['(a) 17 × 1045, (b) 8 × 5040, (c) 3 × 166', false],
                    ['(a) 11 × 1046, (b) 7 × 5041, (c) 7 × 167', false],
                    ['Only (a) and (b) are composite', false],
                ],
            ],
            [
                'name' => 'Which step proves √13 is irrational using proof by contradiction and Theorem 1.2?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Assume √13 = a/b (coprime). Then 13b² = a² ⇒ 13 | a; setting a = 13c gives b² = 13c² ⇒ 13 | b, contradicting coprimality.',
                'options' => [
                    ['13b² = a² gives 13 | a; setting a = 13c gives b² = 13c², so 13 | b too—contradicting coprimality', true],
                    ['13 is prime so its root ends after 3 decimal places', false],
                    ['13b² = a² implies a = b = 13', false],
                    ['Setting a = 13c proves b is even', false],
                ],
            ],
            [
                'name' => 'A positive integer M has prime factorisation 2³ × 3² × 5² × 7. Find (a) M, (b) HCF(M, 420) & LCM(M, 420), (c) why Mᵏ ends in at least two zeros for k ≥ 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'M = 8 × 9 × 25 × 7 = 12600. 420 = 2² × 3 × 5 × 7. HCF = 420, LCM = 12600. M contains 2² × 5² = 100, so Mᵏ ends with at least two zeros.',
                'options' => [
                    ['(a) 12600, (b) HCF = 420, LCM = 12600, (c) contains 2²×5² = 100', true],
                    ['(a) 6300, (b) HCF = 210, LCM = 6300, (c) contains 10 only', false],
                    ['(a) 12600, (b) HCF = 210, LCM = 25200, (c) divisible by 7', false],
                    ['(a) 12600, (b) HCF = 420, LCM = 840, (c) ends in 5', false],
                ],
            ],

            // Section E (Q41–Q50, 4 Marks each)
            [
                'name' => 'Case Study 1 — Factor Tree Reconstruction: Y = 2×2730, 2730 = 2×1365, 1365 = 3×455, 455 = 5×91, 91 = 7×13. Find (i) Y, (ii) prime form, (iii) HCF & LCM with 910.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Y = 5460 = 2² × 3 × 5 × 7 × 13. 910 = 2 × 5 × 7 × 13. HCF = 910, LCM = 5460.',
                'options' => [
                    ['(i) 5460, (ii) 2²×3×5×7×13, (iii) HCF = 910, LCM = 5460', true],
                    ['(i) 2730, (ii) 2×3×5×7×13, (iii) HCF = 910, LCM = 2730', false],
                    ['(i) 5460, (ii) 2²×3×5×7×13, (iii) HCF = 455, LCM = 5460', false],
                    ['(i) 5460, (ii) 2³×3×5×7×13, (iii) HCF = 910, LCM = 10920', false],
                ],
            ],
            [
                'name' => 'Case Study 2 — Morning Jogging Track: Three friends take 15, 20, and 30 min (start 6:00 a.m.). Find (i) 20, (ii) HCF(15,20,30), (iii) next meeting time.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 20 = 2² × 5; (ii) HCF = 5; (iii) LCM = 60 min → 7:00 a.m.',
                'options' => [
                    ['(i) 2² × 5, (ii) 5, (iii) after 60 min at 7:00 a.m.', true],
                    ['(i) 2 × 5², (ii) 5, (iii) after 30 min at 6:30 a.m.', false],
                    ['(i) 2² × 5, (ii) 10, (iii) after 60 min at 7:00 a.m.', false],
                    ['(i) 2² × 5, (ii) 5, (iii) after 120 min at 8:00 a.m.', false],
                ],
            ],
            [
                'name' => 'Case Study 3 — Tile & Packaging Design: 108 ceramic and 162 marble tiles in equal max-height stacks. Find (i) 108, (ii) 162, (iii) tiles/stack & total stacks.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '108 = 2² × 3³, 162 = 2 × 3⁴. HCF = 54 tiles/stack; total stacks = 2 + 3 = 5.',
                'options' => [
                    ['(i) 2²×3³, (ii) 2×3⁴, (iii) 54 tiles/stack, 5 stacks', true],
                    ['(i) 2²×3³, (ii) 2×3⁴, (iii) 27 tiles/stack, 10 stacks', false],
                    ['(i) 2³×3², (ii) 2×3⁴, (iii) 54 tiles/stack, 6 stacks', false],
                    ['(i) 2²×3³, (ii) 2²×3³, (iii) 18 tiles/stack, 15 stacks', false],
                ],
            ],
            [
                'name' => 'Case Study 4 — Alarm Synchronisation: Lab timers beep every 12 s, 18 s, and 36 s (together at 10:00:00 a.m.). Find (i) HCF, (ii) LCM(12,18), (iii) next simultaneous beep.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'HCF = 6, LCM(12,18) = 36, LCM(12,18,36) = 36 s → 10:00:36 a.m.',
                'options' => [
                    ['(i) 6, (ii) 36, (iii) 10:00:36 a.m.', true],
                    ['(i) 6, (ii) 72, (iii) 10:01:12 a.m.', false],
                    ['(i) 12, (ii) 36, (iii) 10:00:36 a.m.', false],
                    ['(i) 6, (ii) 18, (iii) 10:00:18 a.m.', false],
                ],
            ],
            [
                'name' => 'Case Study 5 — Decimal Ending Investigation: Priya tests 8ⁿ, 14ⁿ, and 20ⁿ. Find (i) 14ⁿ, (ii) if 8ⁿ has 5, (iii) why 20ⁿ ends in 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 14ⁿ = 2ⁿ × 7ⁿ; (ii) No, 8ⁿ = 2^(3n); (iii) Yes, 20ⁿ = 2^(2n) × 5ⁿ has both 2 and 5.',
                'options' => [
                    ['(i) 2ⁿ × 7ⁿ, (ii) No (only prime 2), (iii) Yes, 20ⁿ = 2^(2n) × 5ⁿ has both 2 and 5', true],
                    ['(i) 2ⁿ × 7ⁿ, (ii) Yes, (iii) No', false],
                    ['(i) 14 × n, (ii) No, (iii) Only for even n', false],
                    ['(i) 2ⁿ × 7ⁿ, (ii) No, (iii) Lacks prime 3', false],
                ],
            ],
            [
                'name' => 'Case Study 6 — Garden Sapling Rows: 72 rose, 96 jasmine, and 120 marigold saplings (equal single-variety rows, fewest rows). Find (i) 72, (ii) 120, (iii) saplings/row & total rows.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '72 = 2³×3², 120 = 2³×3×5, 96 = 2⁵×3. HCF = 24 saplings/row; total rows = 3 + 4 + 5 = 12.',
                'options' => [
                    ['(i) 2³×3², (ii) 2³×3×5, (iii) 24 saplings/row, 12 rows', true],
                    ['(i) 2³×3², (ii) 2³×3×5, (iii) 12 saplings/row, 24 rows', false],
                    ['(i) 2²×3³, (ii) 2³×3×5, (iii) 24 saplings/row, 12 rows', false],
                    ['(i) 2³×3², (ii) 2²×3×5, (iii) 24 saplings/row, 15 rows', false],
                ],
            ],
            [
                'name' => 'Case Study 7 — Two-Number Identity Verification: For a = 156 and b = 260, find (i) 156, (ii) 260, (iii) HCF, LCM, and product.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '156 = 2²×3×13, 260 = 2²×5×13. HCF = 52, LCM = 780, Product = 40560.',
                'options' => [
                    ['(i) 2²×3×13, (ii) 2²×5×13, (iii) HCF = 52, LCM = 780, product = 40560', true],
                    ['(i) 2²×3×13, (ii) 2²×5×13, (iii) HCF = 26, LCM = 1560, product = 40560', false],
                    ['(i) 2×3×13, (ii) 2²×5×13, (iii) HCF = 52, LCM = 390, product = 20280', false],
                    ['(i) 2²×3×13, (ii) 2³×5×13, (iii) HCF = 52, LCM = 780, product = 40560', false],
                ],
            ],
            [
                'name' => 'Case Study 8 — Traffic Lights on an Avenue: Lights turn green every 24 s, 36 s, and 48 s (together at 7:45:00 a.m.). Find (i) HCF, (ii) LCM(24,36), (iii) next exact time.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'HCF(24,36,48) = 12, LCM(24,36) = 72, LCM(24,36,48) = 144 s (2 min 24 s) → 7:47:24 a.m.',
                'options' => [
                    ['(i) 12, (ii) 72, (iii) after 144 s at 7:47:24 a.m.', true],
                    ['(i) 12, (ii) 72, (iii) after 72 s at 7:46:12 a.m.', false],
                    ['(i) 6, (ii) 72, (iii) after 144 s at 7:47:24 a.m.', false],
                    ['(i) 12, (ii) 144, (iii) after 288 s at 7:49:48 a.m.', false],
                ],
            ],
            [
                'name' => 'Case Study 9 — Irrationality Seminar: (i) simplify (5+√3)(5−√3), (ii) irrational example involving π, (iii) why 7 − 3√2 is irrational.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25 − 3 = 22 (rational); (ii) π (or −√2/√3); (iii) 7 − 3√2 = a/b gives √2 = (7b − a)/(3b) (contradiction).',
                'options' => [
                    ['(i) 22 (rational), (ii) π, (iii) gives √2 = (7b−a)/(3b), contradicting √2 irrational', true],
                    ['(i) 28 (irrational), (ii) 22/7, (iii) gives √2 = 7a+3b', false],
                    ['(i) 22 (irrational), (ii) √49, (iii) 7−3√2 = 4', false],
                    ['(i) 10 (rational), (ii) 3.14, (iii) contradiction with 7', false],
                ],
            ],
            [
                'name' => 'Case Study 10 — Composite Expressions in Boxes: P = 3×7×11+11 and Q = 2×5×7×9+5. Find (i) P, (ii) Q in prime form, (iii) HCF(P, Q) and LCM(P, Q).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'P = 11 × 22 = 2 × 11² (242). Q = 5 × 631 (3155). HCF(P, Q) = 1; LCM(P, Q) = 2 × 5 × 11² × 631 = 763510.',
                'options' => [
                    ['(i) 2×11², (ii) 5×631, (iii) HCF = 1, LCM = 763510', true],
                    ['(i) 2×11², (ii) 5×630, (iii) HCF = 10, LCM = 76351', false],
                    ['(i) 11×21, (ii) 5×631, (iii) HCF = 1, LCM = 763510', false],
                    ['(i) 2×11², (ii) 5×631, (iii) HCF = 11, LCM = 69410', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Real Numbers, Assessment-2', $questionsData);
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
