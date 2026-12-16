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

class Class9MathsChapter11AlgorithmsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 11: The World of Algorithms.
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
                'name' => 'Chapter 11: The World of Algorithms',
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
                'name' => '[Board S2] What is the basic assumption built into the digit-by-digit addition algorithm (p.38)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'We assume we know how to add single-digit numbers directly without counting dots.',
                'options' => [
                    ['We can add single-digit numbers directly', true],
                    ['We can add 10-digit numbers directly', false],
                    ['Every carry equals 2', false],
                    ['Both numbers must be equal', false],
                ],
            ],
            [
                'name' => '[Board S2] If the smaller number in a naive gcd scan grows from 3 digits to 5 digits, by what factor does the work grow (p.45)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Going from 3 digits to 5 digits multiplies the value by roughly 100, so the work grows by a factor of 100.',
                'options' => [
                    ['Factor of 100', true],
                    ['Factor of 2', false],
                    ['Factor of 10', false],
                    ['Factor of 5/3', false],
                ],
            ],
            [
                'name' => '[Board S2] In the addition algorithm, what happens when the sum of a column is less than 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Write the sum directly below the two digits and set carry to 0.',
                'options' => [
                    ['Write the sum below and set carry to 0', true],
                    ['Write the sum below and set carry to 1', false],
                    ['Write 0 below and set carry to 1', false],
                    ['Stop the algorithm immediately', false],
                ],
            ],
            [
                'name' => '[Board S2] Which Indian treatise (499 CE) describes the “long division” method for finding GCD (Section 11.3.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Āryabhaṭa’s Āryabhaṭīya (499 CE).',
                'options' => [
                    ['Āryabhaṭīya', true],
                    ['Elements', false],
                    ['Vṛttajātisamuchaya', false],
                    ['Pāṭīgaṇita', false],
                ],
            ],
            [
                'name' => '[Board S2] In which ancient Greek text was Euclid’s subtraction algorithm first written down (p.46)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Euclid’s book Elements.',
                'options' => [
                    ['Elements', true],
                    ['Āryabhaṭīya', false],
                    ['Liber Algorismi', false],
                    ['Brāhmasphuṭasiddhānta', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of 25 mod 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 = 4×6 + 1 ⇒ remainder = 1.',
                'options' => [
                    ['1', true],
                    ['4', false],
                    ['5', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S2] In Euclid’s subtraction algorithm, how many reduction steps are needed for gcd(2k + 1, 2) (p.48)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It subtracts 2 roughly k times before reaching 1, so about k reductions (proportional to the value, not digits).',
                'options' => [
                    ['About k reductions', true],
                    ['Always 2 reductions', false],
                    ['Always 1 reduction', false],
                    ['About 2k² reductions', false],
                ],
            ],
            [
                'name' => '[Board S2] What does “add j to list-of-divisors only if j divides n” illustrate (Chapter Summary, p.50)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It is a conditional step in an algorithm.',
                'options' => [
                    ['A conditional step', true],
                    ['A stopping condition', false],
                    ['A data structure', false],
                    ['An unprovable claim', false],
                ],
            ],
            [
                'name' => '[Board S2] In the algorithm to find divisors of n, why is list-of-divisors initially set to [ ] (empty)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Before testing any numbers from 1 to n, we have not yet recorded any divisors.',
                'options' => [
                    ['Because no divisors have been found yet at the start', true],
                    ['Because 0 divides every number', false],
                    ['Because lists cannot hold more than 1 element', false],
                    ['Because n has no divisors', false],
                ],
            ],
            [
                'name' => '[Board S2] What is divisors(15) in increasing order?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 3, 5, 15 divide 15.',
                'options' => [
                    ['[1, 3, 5, 15]', true],
                    ['[1, 3, 5]', false],
                    ['[3, 5, 15]', false],
                    ['[1, 2, 3, 5, 15]', false],
                ],
            ],
            [
                'name' => '[Board S2] If m = 23 and n = 23, what does Euclid’s algorithm give after one reduction step (p.47)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'gcd(23, 23) → gcd(23, 23 − 23) = gcd(23, 0) = 23.',
                'options' => [
                    ['gcd(23, 0) = 23', true],
                    ['gcd(23, 1) = 1', false],
                    ['gcd(0, 0) = 0', false],
                    ['gcd(23, 23) = 1', false],
                ],
            ],
            [
                'name' => '[Board S2] In the addition algorithm, if you add two numbers where 4 + 6 = 10, what is the units digit written below and the carry set to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 has units digit 0 and sets carry to 1.',
                'options' => [
                    ['Units digit 0, carry = 1', true],
                    ['Units digit 1, carry = 0', false],
                    ['Units digit 10, carry = 0', false],
                    ['Units digit 0, carry = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is the correct first step in Euclid’s algorithm if m = 375 and n = 825 (m < n)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 1: If m < n, reverse the numbers and compute gcd(825, 375).',
                'options' => [
                    ['Reverse them to compute gcd(825, 375)', true],
                    ['Report 375 immediately', false],
                    ['Compute 375 − 825', false],
                    ['Multiply 375 and 825', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of gcd(825, 375) using Āryabhaṭa’s division algorithm in one glance (p.49)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '825 = 2×375 + 75; 375 = 5×75 + 0 ⇒ gcd = 75.',
                'options' => [
                    ['75 (in 2 divisions)', true],
                    ['75 (in 7 divisions)', false],
                    ['25 (in 2 divisions)', false],
                    ['15 (in 3 divisions)', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the prime factorisation representation of 180 mentioned in End-of-Chapter Ex Q5(i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180 = 4 × 9 × 5 = 2² × 3² × 5¹.',
                'options' => [
                    ['2² × 3² × 5¹', true],
                    ['2¹ × 3³ × 5¹', false],
                    ['2³ × 3² × 5¹', false],
                    ['2² × 3¹ × 5²', false],
                ],
            ],
            [
                'name' => '[Board S2] In the algorithm primedivisors(n) (Ex Q4), after computing divisors(n), what do we keep?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'We filter out (keep) only the elements in divisors(n) for which prime(d) is true.',
                'options' => [
                    ['Only the divisors that are prime numbers', true],
                    ['Only the even divisors', false],
                    ['Only 1 and n', false],
                    ['Only the composite divisors', false],
                ],
            ],
            [
                'name' => '[Board S2] Why do we assign variable names like j, m, n, and divisors-of-m in an algorithm (p.40, p.43)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'To identify and keep track of intermediate values concisely and unambiguously.',
                'options' => [
                    ['To identify and track intermediate values concisely', true],
                    ['Because algorithms cannot use numbers', false],
                    ['To make the algorithm run slower', false],
                    ['Only for alphabetical sorting', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the result of 473 + 695 shown on page 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3+5=8; 7+9=16 (write 6, carry 1); 4+6+1=11 (write 1, carry 1); Step 5 writes leading 1 ⇒ 1168.',
                'options' => [
                    ['1168', true],
                    ['1158', false],
                    ['1068', false],
                    ['168', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): In the addition algorithm, aligning digits from right to left ensures we add matching place values (units with units, tens with tens). Reason (R): In base-ten place value, positions are counted from the rightmost digit.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 11.1 Q3).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Checking common divisors from 1 to min(m, n) is an algorithm whose effort is proportional to the number of digits in m and n. Reason (R): Going from 3 digits to 4 digits multiplies the scan length by about 10.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it is proportional to the VALUE, not the number of digits). R is true (p.45).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] How would you modify the column addition algorithm to add two decimal fractions (Think and Reflect, p.39)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Align the numbers on the decimal point (instead of the rightmost digit), pad trailing zeros if needed, and then add right to left with carry across the decimal point.',
                'options' => [
                    ['Align the decimal points (pad trailing zeros if needed), then add right to left.', true],
                    ['Align the leftmost digits and ignore the decimal point.', false],
                    ['Multiply both numbers by 10 and drop the decimal.', false],
                    ['Add from left to right without carrying.', false],
                ],
            ],
            [
                'name' => '[Board S2] Find divisors(24) by executing the algorithm in Section 11.2.1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Testing j = 1..24 gives [1, 2, 3, 4, 6, 8, 12, 24].',
                'options' => [
                    ['[1, 2, 3, 4, 6, 8, 12, 24]', true],
                    ['[1, 2, 3, 4, 6, 12, 24]', false],
                    ['[2, 3, 4, 6, 8, 12, 24]', false],
                    ['[1, 2, 4, 6, 8, 12, 24]', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the difference between “value of a number” and “number of digits in a number” when analysing algorithm speed?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each extra digit multiplies a number’s value by 10. Algorithms proportional to digits (like column addition and Āryabhaṭa’s division gcd) grow much slower than those proportional to value (dot-counting, linear scan).',
                'options' => [
                    ['Each extra digit multiplies value by 10, so digit-proportional algorithms are far faster.', true],
                    ['They grow at the exact same rate.', false],
                    ['Value-proportional algorithms are always faster for large inputs.', false],
                    ['Number of digits has no effect on any algorithm.', false],
                ],
            ],
            [
                'name' => '[Board S2] Compute gcd(48, 18) using Euclid’s subtraction algorithm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(48, 18) → (30, 18) → (18, 12) → (12, 6) → (6, 6) → (6, 0) = 6.',
                'options' => [
                    ['6', true],
                    ['12', false],
                    ['3', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S2] For 3347 + 2729, compare the approximate time needed for dot-counting (1 dot/sec) vs column addition (15 sec/column) (p.39).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Dot-counting takes 6076 s (> 1 hr 40 min); column addition takes 4 × 15 = 60 s = 1 minute.',
                'options' => [
                    ['Over 1 hr 40 min vs about 1 minute', true],
                    ['About 10 min vs about 45 sec', false],
                    ['About 1 min vs about 30 sec', false],
                    ['About 20 min vs about 10 min', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Compute gcd(1789287, 237656) using Āryabhaṭa’s division algorithm (End-of-Chapter Ex Q1iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1789287, 237656) → (237656, 125695) → (125695, 111961) → (111961, 13734) → (13734, 2089) → (2089, 1200) → (1200, 889) → (889, 311) → (311, 267) → (267, 44) → (44, 3) → (3, 2) → (2, 1) → (1, 0) = 1.',
                'options' => [
                    ['1 (they are coprime)', true],
                    ['3', false],
                    ['7', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S2] If you list divisors of 18 in pairs: (1, 18), (2, 9), (3, 6) (Ex Set 11.2 Q3ii), why must you be careful before using the original gcd algorithm directly?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The list of pairs is not a flat sorted list in increasing order, so reporting the “rightmost element” of common-divisors would fail unless we flatten and sort or track the maximum.',
                'options' => [
                    ['The divisors are no longer in a single increasing order, so rightmost ≠ largest.', true],
                    ['18 does not have divisor pairs.', false],
                    ['Pairs miss the divisor 1.', false],
                    ['gcd(m, n) cannot be found from pairs at all.', false],
                ],
            ],
            [
                'name' => '[Board S2] Trace the steps of Euclid’s subtraction algorithm for gcd(25, 10) and compare with Āryabhaṭa’s division algorithm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Subtraction: (25,10)→(15,10)→(10,5)→(5,5)→(5,0) (4 steps). Division: (25,10)→(10,5)→(5,0) (2 steps). Both give 5.',
                'options' => [
                    ['Both give 5: subtraction takes 4 steps, division takes 2 steps.', true],
                    ['Both give 5 in 1 step.', false],
                    ['Subtraction gives 5; division gives 10.', false],
                    ['Subtraction takes 2 steps; division takes 4 steps.', false],
                ],
            ],
            [
                'name' => '[Board S2] How do you find gcd(m, n) from the prime factorisations of m and n (End-of-Chapter Ex Q5ii)? Illustrate with 180 = 2² × 3² × 5¹ and 24 = 2³ × 3¹.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Take each common prime factor raised to the MINIMUM of its exponents: 2^min(2,3) × 3^min(2,1) = 2² × 3¹ = 12.',
                'options' => [
                    ['Common primes with minimum exponents: 2² × 3¹ = 12', true],
                    ['All primes with maximum exponents: 2³ × 3² × 5 = 360', false],
                    ['Common primes with sum of exponents', false],
                    ['Multiply all bases: 2 × 3 × 5 = 30', false],
                ],
            ],
            [
                'name' => '[Board S2] Write out the common divisors of 375 and 825 from the lists divisors(375) = [1, 3, 5, 15, 25, 75, 125, 375] and divisors(825) = [1, 3, 5, 11, 15, 25, 33, 55, 75, 165, 275, 825].',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Check each element of divisors(375) in divisors(825): 1, 3, 5, 15, 25, 75 are common; 125 and 375 are not.',
                'options' => [
                    ['[1, 3, 5, 15, 25, 75]', true],
                    ['[1, 3, 5, 15, 25, 75, 125]', false],
                    ['[1, 3, 5, 11, 15, 25, 75]', false],
                    ['[15, 25, 75]', false],
                ],
            ],
            [
                'name' => '[Board S2] What are the two key tasks we must always do after designing an algorithm (p.39, Chapter Summary p.50)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1) Justify that the algorithm is correct (produces the right answer). (2) Analyse its efficiency (how many steps it takes in terms of input size).',
                'options' => [
                    ['Justify correctness and analyse efficiency (number of steps)', true],
                    ['Memorise the answer and skip justification', false],
                    ['Convert it to Roman numerals', false],
                    ['Always use lists even if unnecessary', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Verify that for m ≥ n, a positive integer d divides both m and n if and only if d divides both n and m mod n (End-of-Chapter Ex Q2).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Write m = qn + r where r = m mod n. (⇒) If m = ad and n = bd, then r = m − qn = (a − qb)d, so d | r. (⇐) If n = xd and r = yd, then m = q(xd) + yd = (qx + y)d, so d | m.',
                'options' => [
                    ['Using m = qn + r: r = (a − qb)d proves (⇒), and m = (qx + y)d proves (⇐).', true],
                    ['It works only when q = 1.', false],
                    ['It fails when r = 0.', false],
                    ['It holds only for even numbers.', false],
                ],
            ],
            [
                'name' => '[Board S2] Trace the evolution of the 4 GCD algorithms in Chapter 11 in order of increasing efficiency.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Separate divisor lists + compare (m + n scans). (2) Combined scan / direct common divisors up to min(m, n) with single variable most-recent-common-divisor. (3) Euclid’s subtraction gcd(n, m − n). (4) Āryabhaṭa’s division gcd(n, m mod n) (proportional to digits).',
                'options' => [
                    ['Separate lists → Direct scan to min(m,n) without lists → Euclid subtraction → Āryabhaṭa division', true],
                    ['Āryabhaṭa division → Euclid subtraction → Separate lists', false],
                    ['Separate lists → Āryabhaṭa division → Direct scan', false],
                    ['Euclid subtraction → Separate lists → Direct scan', false],
                ],
            ],
            [
                'name' => '[Board S2] Compute gcd(252, 105) using both Euclid’s subtraction algorithm and Āryabhaṭa’s division algorithm, and compare the number of steps.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Subtraction: (252,105)→(147,105)→(105,42)→(63,42)→(42,21)→(21,21)→(21,0) (6 steps). Division: (252,105)→(105,42)→(42,21)→(21,0) (3 steps). Both give 21.',
                'options' => [
                    ['gcd = 21; subtraction: 6 steps, division: 3 steps', true],
                    ['gcd = 21; subtraction: 3 steps, division: 6 steps', false],
                    ['gcd = 7; subtraction: 6 steps, division: 3 steps', false],
                    ['gcd = 42; subtraction: 4 steps, division: 2 steps', false],
                ],
            ],
            [
                'name' => '[Board S2] Describe the algorithm primedivisors(n) (End-of-Chapter Ex Q4) and show its output for n = 18 and n = 30.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Compute d-list = divisors(n); create empty p-list; for each x in d-list, if prime(x) is true, append x to p-list; report p-list. For 18: [2, 3]. For 30: [2, 3, 5].',
                'options' => [
                    ['Filter divisors(n) by prime(x): primedivisors(18) = [2, 3], primedivisors(30) = [2, 3, 5].', true],
                    ['primedivisors(18) = [1, 2, 3], primedivisors(30) = [1, 2, 3, 5].', false],
                    ['primedivisors(18) = [2, 3, 6], primedivisors(30) = [2, 3, 5, 6].', false],
                    ['primedivisors(18) = [2, 3, 9], primedivisors(30) = [2, 3, 5, 15].', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Pictorial Proof of Euclid’s Algorithm, Fig. 11.1): A carpenter has two wooden rods of length m = 45 cm and n = 30 cm. If a block of length d = 15 cm tiles both rods exactly, what else must it tile exactly?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By Euclid’s tiling proof (Fig. 11.1), d must also tile the difference m − n = 45 − 30 = 15 cm exactly.',
                'options' => [
                    ['The remaining segment m − n = 15 cm', true],
                    ['Only m/2 = 22.5 cm', false],
                    ['Only 10 cm', false],
                    ['Only m + n = 75 cm and never m − n', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Addition Algorithm Bug Check, Ex Set 11.1 Q5): A student implements the addition algorithm without Step 5. On which of these two additions does it return the RIGHT answer and on which does it FAIL: (A) 342 + 516, (B) 642 + 516?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(A) 342 + 516 = 858 (final carry = 0, so it works). (B) 642 + 516 = 1158 (final carry = 1, so without Step 5 it outputs 158 — fails).',
                'options' => [
                    ['Works on (A) 342 + 516 = 858; fails on (B) 642 + 516 (gives 158 instead of 1158).', true],
                    ['Fails on both (A) and (B).', false],
                    ['Works on both (A) and (B).', false],
                    ['Fails on (A); works on (B).', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Divisors Growth, Think and Reflect p.41): Checking every j from 1 to n to find divisors(n), how many checks are required for n = 15, n = 135, and n = 775?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Because the basic algorithm tests every integer from 1 to n, it requires 15, 135, and 775 checks respectively.',
                'options' => [
                    ['15, 135, and 775 checks (linear in the value of n)', true],
                    ['2, 3, and 3 checks (number of digits)', false],
                    ['4, 12, and 28 checks', false],
                    ['15, 15, and 15 checks', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Algorithms, Board Set-2', $questionsData);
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
