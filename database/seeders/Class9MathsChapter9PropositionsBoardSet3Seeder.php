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

class Class9MathsChapter9PropositionsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 9: Propositions and their Converses.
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
                'name' => 'Chapter 9: Propositions and their Converses',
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
                'name' => '[Board S3] Which of the following is NOT a proposition?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A command or question (“Close the door!”) is neither true nor false, so it is not a proposition.',
                'options' => [
                    ['Please close the door!', true],
                    ['5 is a prime number.', false],
                    ['Every square is a rectangle.', false],
                    ['2 + 2 = 5.', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the converse of “If a number ends in 0, then it is divisible by 5”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Swap hypothesis and conclusion: “If a number is divisible by 5, then it ends in 0.”',
                'options' => [
                    ['If a number is divisible by 5, then it ends in 0.', true],
                    ['If a number does not end in 0, then it is not divisible by 5.', false],
                    ['If a number ends in 5, then it is divisible by 10.', false],
                    ['Every multiple of 10 ends in 0.', false],
                ],
            ],
            [
                'name' => '[Board S3] Which number is a counterexample to “If a number is divisible by 5, then it ends in 0”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 is divisible by 5, but ends in 5 (not 0).',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['20', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S3] For a positive integer n, which statement implies “n is a perfect square”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Example 3: n has an odd number of factors implies n is a perfect square.',
                'options' => [
                    ['n has an odd number of factors', true],
                    ['n has an even number of factors', false],
                    ['n is a multiple of 4', false],
                    ['n is a prime number', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the partner factor of 5 in 35 (p.2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 7 = 35, so 7 is the partner factor of 5.',
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['30', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the repeating factor-partner pair for 25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 5 = 25, so the repeating pair is (5, 5).',
                'options' => [
                    ['(5, 5)', true],
                    ['(1, 25)', false],
                    ['(2, 12)', false],
                    ['(4, 6)', false],
                ],
            ],
            [
                'name' => '[Board S3] For a real number x, what is the truth value of “If x > 0, then x² > 0” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P is true. Converse “If x² > 0, then x > 0” is false (counterexample: x = −3 gives x² = 9 > 0).',
                'options' => [
                    ['Proposition true, converse false', true],
                    ['Both true', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S3] Which statement is equivalent to “If a quadrilateral is a rectangle, then its diagonals are equal”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“A quadrilateral has equal diagonals when it is a rectangle” is equivalent to “If X, then Y”.',
                'options' => [
                    ['A quadrilateral has equal diagonals when it is a rectangle.', true],
                    ['A quadrilateral is a rectangle when its diagonals are equal.', false],
                    ['If a quadrilateral has equal diagonals, then it is a rectangle.', false],
                    ['Only squares have equal diagonals.', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following quadrilaterals is a counterexample to “If a quadrilateral has equal diagonals, then it is a rectangle”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An isosceles trapezium (non-rectangle) has equal-length diagonals, yet is not a rectangle.',
                'options' => [
                    ['A non-rectangular isosceles trapezium', true],
                    ['A square', false],
                    ['A rectangle', false],
                    ['A parallelogram', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 2¹¹ − 1 (Ex Set 9.1 Q14i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2¹¹ − 1 = 2048 − 1 = 2047 = 23 × 89 (composite).',
                'options' => [
                    ['2047', true],
                    ['2049', false],
                    ['1023', false],
                    ['4095', false],
                ],
            ],
            [
                'name' => '[Board S3] How many divisors does n = 15 (a product of two unequal primes 3 and 5) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Divisors of 15 are 1, 3, 5, and 15 — exactly 4 divisors.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] Which value of n gives a prime number in n² + n + 11?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For n = 3: 9 + 3 + 11 = 23 (prime). For n = 10: 121; n = 11: 143.',
                'options' => [
                    ['n = 3 (gives 23)', true],
                    ['n = 10 (gives 121)', false],
                    ['n = 11 (gives 143)', false],
                    ['n = 21 (gives 473)', false],
                ],
            ],
            [
                'name' => '[Board S3] Which statement is the converse of “If a triangle has three equal sides, then it has three equal angles”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Swap hypothesis and conclusion: “If a triangle has three equal angles, then it has three equal sides.”',
                'options' => [
                    ['If a triangle has three equal angles, then it has three equal sides.', true],
                    ['If a triangle has unequal sides, then it has unequal angles.', false],
                    ['If a triangle is right-angled, then it has equal angles.', false],
                    ['If a triangle has two equal sides, then two angles are equal.', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the truth value of “If a number is a multiple of 4, then it is even” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P is true. Converse “If a number is even, then it is a multiple of 4” is false (counterexample: 6).',
                'options' => [
                    ['Proposition true, converse false', true],
                    ['Both true', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S3] In Example 5, when proving the converse of Baudhāyana–Pythagoras, we construct right ΔXYZ with perpendicular sides of lengths:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Legs YZ = a and XZ = b, with ∠Z = 90°.',
                'options' => [
                    ['a and b', true],
                    ['a and c', false],
                    ['b and c', false],
                    ['c and c', false],
                ],
            ],
            [
                'name' => '[Board S3] For a number n, the proposition “n is a multiple of 3” and “the sum of digits of n is a multiple of 3”:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex Set 9.1 Q16: Both statements imply each other (both “If-then” directions are true).',
                'options' => [
                    ['Imply each other (both P and Q are true)', true],
                    ['Only the first implies the second', false],
                    ['Only the second implies the first', false],
                    ['Neither implies the other', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is a counterexample to “If ab is even, then both a and b are even”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Take a = 2 and b = 3: ab = 6 (even), yet b = 3 is odd.',
                'options' => [
                    ['a = 2, b = 3', true],
                    ['a = 2, b = 4', false],
                    ['a = 4, b = 6', false],
                    ['a = 3, b = 5', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is true for n = 4 in 4n² + 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4(4²) + 1 = 4(16) + 1 = 65 = 5 × 13 (composite).',
                'options' => [
                    ['65, which is composite (5 × 13)', true],
                    ['65, which is prime', false],
                    ['17, which is prime', false],
                    ['37, which is prime', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): If a number is a square of a prime, it has an odd number of factors. Reason (R): It has exactly 3 factors, and 3 is odd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The converse of “If a number is divisible by 5 and 12, then it is divisible by 60” is false. Reason (R): 5 and 12 are coprime.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (any multiple of 60 is automatically divisible by 5 and 12!). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Write the converse of “If a figure is a square, then it is a rhombus” and give a counterexample to the converse.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Converse: “If a figure is a rhombus, then it is a square.” Counterexample: a rhombus with angles 60° and 120°.',
                'options' => [
                    ['Converse: rhombus ⇒ square; counterexample: rhombus with 60°/120° angles', true],
                    ['Both statements are true', false],
                    ['Converse: rhombus ⇒ square; counterexample: rectangle', false],
                    ['Proposition is false; converse is true', false],
                ],
            ],
            [
                'name' => '[Board S3] Verify whether 4ⁿ + 3 is prime for n = 1, 2, 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'n = 1: 7 (prime); n = 2: 19 (prime); n = 3: 67 (prime).',
                'options' => [
                    ['7, 19, 67 — all three are prime', true],
                    ['7, 19, 259 — 259 is composite', false],
                    ['5, 17, 37 — all three are prime', false],
                    ['7, 11, 19 — all three are prime', false],
                ],
            ],
            [
                'name' => '[Board S3] Find a counterexample to “If a + b is divisible by 5, then both a and b are divisible by 5”.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Take a = 2, b = 3: a + b = 5 (divisible by 5), but neither 2 nor 3 is divisible by 5.',
                'options' => [
                    ['a = 2, b = 3 (a + b = 5)', true],
                    ['a = 5, b = 10 (a + b = 15)', false],
                    ['a = 10, b = 20 (a + b = 30)', false],
                    ['a = 0, b = 5 (a + b = 5)', false],
                ],
            ],
            [
                'name' => '[Board S3] In Example 3, if n has two distinct repeating pairs (f, f) and (g, g), why would that yield an even number of factors (p.3)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each distinct pair contributes 2 factors and each repeating pair contributes 1 factor. Two repeating pairs would contribute 1 + 1 = 2 (even), plus even from all other pairs = even.',
                'options' => [
                    ['Each repeating pair adds 1 factor, so two of them add 2 (even).', true],
                    ['Each repeating pair adds 3 factors.', false],
                    ['It would make n prime.', false],
                    ['It would make n negative.', false],
                ],
            ],
            [
                'name' => '[Board S3] State whether “If x = y, then |x| = |y|” and its converse are true for real numbers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P is true. Converse “If |x| = |y|, then x = y” is false (counterexample: x = 4, y = −4).',
                'options' => [
                    ['P true, Q false (counterexample: x = 4, y = −4)', true],
                    ['Both P and Q true', false],
                    ['P false, Q true', false],
                    ['Both P and Q false', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Check whether “If a number ends in 2, then it is even” and its converse are true. Justify.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P is true (numbers ending in 2 are divisible by 2). Converse “If a number is even, then it ends in 2” is false (counterexample: 4 or 6 is even and does not end in 2).',
                'options' => [
                    ['P true; Q false (counterexample: 4)', true],
                    ['Both P and Q true', false],
                    ['P false; Q true', false],
                    ['Both P and Q false', false],
                ],
            ],
            [
                'name' => '[Board S3] Write the converse of “If two angles are supplementary, then their sum is 180°” and state the truth values of both.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Converse: “If the sum of two angles is 180°, then they are supplementary.” By definition, both are true.',
                'options' => [
                    ['Both proposition and converse are true by definition.', true],
                    ['Only the proposition is true.', false],
                    ['Only the converse is true.', false],
                    ['Both are false.', false],
                ],
            ],
            [
                'name' => '[Board S3] Check the truth of “If two angles are vertically opposite, then they are equal” and its converse.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P is true. Converse “If two angles are equal, then they are vertically opposite” is false (counterexample: two base angles of an isosceles triangle are equal, not vertically opposite).',
                'options' => [
                    ['P true; Q false (e.g., base angles of an isosceles triangle)', true],
                    ['Both true', false],
                    ['P false; Q true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain why n = 10 is a counterexample to “n² + n + 11 is prime for all positive integers n”.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Substituting n = 10: 10² + 10 + 11 = 100 + 10 + 11 = 121 = 11 × 11, which has factor 11 other than 1 and itself, so it is composite.',
                'options' => [
                    ['10² + 10 + 11 = 121 = 11², which is composite.', true],
                    ['10² + 10 + 11 = 111, which is prime.', false],
                    ['10² + 10 + 11 = 121, which is prime.', false],
                    ['10² + 10 + 11 = 143, which is composite.', false],
                ],
            ],
            [
                'name' => '[Board S3] A student says: “The proposition ‘If a number is a multiple of 8, then it is a multiple of 4’ is true, so every multiple of 4 is a multiple of 8.” Identify the logical error.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The student assumes the converse of a true statement must be true. Counterexample: 12 is a multiple of 4 but not a multiple of 8.',
                'options' => [
                    ['Assumed the converse is true; counterexample: 12.', true],
                    ['The original proposition is false.', false],
                    ['12 is a multiple of 8.', false],
                    ['No error; the conclusion is valid.', false],
                ],
            ],
            [
                'name' => '[Board S3] For real numbers x and y, compare “If x = y, then x² = y²” (Q6) with “If x = y, then x³ = y³” (Q7). Why does the converse work for cubes but fail for squares?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Squaring loses sign information ((−a)² = a²), so x² = y² allows x = −y. Cubing preserves sign ((−a)³ = −a³), so x³ = y³ uniquely implies x = y.',
                'options' => [
                    ['Squaring loses sign ((−a)² = a²), whereas cubing preserves sign ((−a)³ = −a³).', true],
                    ['Because 3 is odd and 2 is prime.', false],
                    ['Both converses actually fail for negative numbers.', false],
                    ['Both converses actually hold for all real numbers.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Prove that a positive integer n is divisible by 6 if and only if it is divisible by both 2 and 3 (both directions).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(⇒) If n = 6k, then n = 2(3k) and n = 3(2k), so divisible by both 2 and 3. (⇐) Since gcd(2, 3) = 1, any number divisible by both 2 and 3 is divisible by lcm(2, 3) = 6.',
                'options' => [
                    ['Forward: 6k = 2(3k) = 3(2k); Converse: gcd(2, 3) = 1 so lcm(2, 3) = 6.', true],
                    ['Forward is true, converse is false (counterexample n = 12).', false],
                    ['Only forward is true because 2 + 3 = 5.', false],
                    ['Both directions are false.', false],
                ],
            ],
            [
                'name' => '[Board S3] State whether both directions are true for: (i) If a number is divisible by 60, then divisible by 5 and 12; (ii) If n is divisible by 24, then divisible by 4 and 6; (iii) If n is divisible by 8, then divisible by 2 and 4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) Both true. (ii) Only P true (Q false: n = 12). (iii) Only P true (Q false: n = 4 or 12).',
                'options' => [
                    ['(i) Both true; (ii) P true, Q false; (iii) P true, Q false', true],
                    ['All three have both P and Q true', false],
                    ['(i) P true, Q false; (ii) Both true; (iii) Both true', false],
                    ['(i) Both true; (ii) Both true; (iii) P true, Q false', false],
                ],
            ],
            [
                'name' => '[Board S3] For Ex Set 9.1 Q11 (product of two unequal primes ⇒ 4 divisors) and Q10 (square of a prime ⇒ 3 factors), identify which one has a TRUE converse and which has a FALSE converse.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Q10 has a TRUE converse (3 factors ⇔ n = p²). Q11 has a FALSE converse (n = 8 = 2³ has 4 divisors but is not a product of two unequal primes).',
                'options' => [
                    ['Q10 converse is TRUE; Q11 converse is FALSE (e.g., n = 8).', true],
                    ['Both Q10 and Q11 have TRUE converses.', false],
                    ['Q10 converse is FALSE; Q11 converse is TRUE.', false],
                    ['Both Q10 and Q11 have FALSE converses.', false],
                ],
            ],
            [
                'name' => '[Board S3] Show by factoring that 2047 (from n = 11 in 2ⁿ − 1) is composite, and state which proposition this disproves.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2¹¹ − 1 = 2048 − 1 = 2047 = 23 × 89. This disproves: “If n is a prime number, then 2ⁿ − 1 is a prime number” (Ex Set 9.1 Q14i).',
                'options' => [
                    ['2047 = 23 × 89; disproves “If n is prime, then 2ⁿ − 1 is prime.”', true],
                    ['2047 = 7 × 292; disproves “2ⁿ + 1 is prime.”', false],
                    ['2047 is prime.', false],
                    ['2047 = 11 × 186; disproves “4ⁿ + 3 is prime.”', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Triangle Property, p.1): An architect designs two triangular trusses. Truss A has two equal sides of length 5 m. Which theorem tells us two angles of Truss A are equal?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Statement 1: If two sides of a triangle are equal, then the angles opposite the equal sides are equal.',
                'options' => [
                    ['Statement 1: equal sides ⇒ equal opposite angles.', true],
                    ['Statement 2: equal angles ⇒ equal opposite sides.', false],
                    ['Converse of the Baudhāyana–Pythagoras theorem.', false],
                    ['None of the above.', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Triangle Property, p.1): Truss B has two equal angles measuring 65° each. Which statement guarantees that the two sides opposite those 65° angles are equal?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Statement 2 (the converse of Statement 1): If two angles of a triangle are equal, then the sides opposite the equal angles have equal lengths.',
                'options' => [
                    ['Statement 2 (converse): equal angles ⇒ equal opposite sides.', true],
                    ['Statement 1: equal sides ⇒ equal opposite angles.', false],
                    ['Equal-area triangles are congruent.', false],
                    ['A triangle cannot have two 65° angles.', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Factor Counting Game, Example 3): A quiz awards a prize for locker numbers with an odd number of factors out of lockers 1 to 100. Which lockers win the prize and how many winners are there?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'By Example 3, a number has an odd number of factors iff it is a perfect square. The perfect squares from 1 to 100 are 1, 4, 9, 16, 25, 36, 49, 64, 81, 100 — exactly 10 winners.',
                'options' => [
                    ['The 10 perfect square lockers (1, 4, 9, …, 100).', true],
                    ['All 25 prime-numbered lockers.', false],
                    ['All 50 odd-numbered lockers.', false],
                    ['Only locker 1 and locker 100.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Propositions and their Converses, Board Set-3', $questionsData);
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
