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

class Class9MathsChapter9PropositionsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 9: Propositions and their Converses.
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
                'name' => '[Board S1] A statement that is either true or false is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By definition (p.1 & Chapter Summary), a statement that is either true or false is called a proposition.',
                'options' => [
                    ['Proposition', true],
                    ['Counterexample', false],
                    ['Converse', false],
                    ['Transversal', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the converse of the proposition “If X, then Y”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The converse swaps the hypothesis and conclusion: “If Y, then X”.',
                'options' => [
                    ['If Y, then X', true],
                    ['If not X, then not Y', false],
                    ['If X, then not Y', false],
                    ['If not Y, then X', false],
                ],
            ],
            [
                'name' => '[Board S1] A single example that contradicts a given proposition and shows it is false is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: Counterexamples are instances that demonstrate the falsity of a given proposition.',
                'options' => [
                    ['Counterexample', true],
                    ['Converse', false],
                    ['Theorem', false],
                    ['Proof', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following has the same meaning as “If X, then Y” (p.1, p.5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“If X, then Y” can also be written as “X implies Y” or “Y when X”.',
                'options' => [
                    ['X implies Y', true],
                    ['Y implies X', false],
                    ['X when Y', false],
                    ['Not X implies Y', false],
                ],
            ],
            [
                'name' => '[Board S1] Which statement is the converse of “If it rains, then the road is wet” (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Swapping hypothesis and conclusion gives: “If the road is wet, then it has rained.”',
                'options' => [
                    ['If the road is wet, then it has rained.', true],
                    ['If it does not rain, then the road is dry.', false],
                    ['If the road is dry, then it has not rained.', false],
                    ['If it rains, then the road is dry.', false],
                ],
            ],
            [
                'name' => '[Board S1] Fermat claimed all numbers of the form 2^(2^n) + 1 are prime. Who disproved this claim by showing 2^(2^5) + 1 is composite (p.2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Leonhard Euler disproved Fermat’s claim by showing that 2^(2^5) + 1 = 2^32 + 1 is composite.',
                'options' => [
                    ['Euler', true],
                    ['Baudhāyana', false],
                    ['Pythagoras', false],
                    ['Āryabhaṭa', false],
                ],
            ],
            [
                'name' => '[Board S1] Which number is a counterexample to the converse: “If a number is a multiple of 3, then it is a multiple of 6” (Example 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 is a multiple of 3, but 9 is not a multiple of 6.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S1] Which statement is TRUE about a positive integer n being a perfect square and having an odd number of factors (Example 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both the proposition and its converse are true: they imply each other.',
                'options' => [
                    ['Both the proposition and its converse are true.', true],
                    ['Only the proposition is true.', false],
                    ['Only the converse is true.', false],
                    ['Both are false.', false],
                ],
            ],
            [
                'name' => '[Board S1] For “If two triangles have the same area, then they are congruent” (Example 4), which is correct?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The proposition is false (e.g., two non-congruent triangles with the same base and height have the same area), while its converse is true.',
                'options' => [
                    ['Proposition is false, converse is true.', true],
                    ['Proposition is true, converse is false.', false],
                    ['Both are true.', false],
                    ['Both are false.', false],
                ],
            ],
            [
                'name' => '[Board S1] The converse of the Baudhāyana–Pythagoras theorem states that for triangle sidelengths a, b, c:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Example 5: If a² + b² = c², then the triangle is right-angled.',
                'options' => [
                    ['If a² + b² = c², then the triangle is right-angled.', true],
                    ['If the triangle is right-angled, then a² + b² = c².', false],
                    ['If a + b = c, then the triangle is right-angled.', false],
                    ['If the triangle is isosceles, then a² + b² = c².', false],
                ],
            ],
            [
                'name' => '[Board S1] In the proof of the converse of the Baudhāyana–Pythagoras theorem (Example 5), which congruence criterion is used for ΔABC and ΔXYZ?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'After constructing right triangle ΔXYZ with legs a and b, XY = c, so ΔABC ≅ ΔXYZ by SSS congruence.',
                'options' => [
                    ['SSS', true],
                    ['ASA', false],
                    ['RHS', false],
                    ['AAS', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is a counterexample to “If a quadrilateral has all angles equal, then it is a square” (Ex Set 9.1 Q2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A rectangle with unequal adjacent sides (e.g., 6 cm × 4 cm) has all four angles equal to 90°, yet is not a square.',
                'options' => [
                    ['A non-square rectangle', true],
                    ['A rhombus', false],
                    ['A kite', false],
                    ['A trapezium', false],
                ],
            ],
            [
                'name' => '[Board S1] Which pair of real numbers (x, y) is a counterexample to the converse of “If x = y, then x² = y²” (Ex Set 9.1 Q6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For x = 3 and y = −3, x² = y² = 9, but x ≠ y.',
                'options' => [
                    ['x = 3, y = −3', true],
                    ['x = 3, y = 3', false],
                    ['x = 0, y = 0', false],
                    ['x = 2, y = 4', false],
                ],
            ],
            [
                'name' => '[Board S1] For real numbers x and y, the proposition “If x = y, then x³ = y³” and its converse are (Ex Set 9.1 Q7):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every real number has a unique real cube root, so x³ = y³ ⇔ x = y. Both are true.',
                'options' => [
                    ['Both true', true],
                    ['Proposition true, converse false', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S1] Which number is a counterexample to “If n is divisible by both 4 and 6, then n is divisible by 24” (Ex Set 9.1 Q8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 is divisible by both 4 and 6, but 12 is not divisible by 24.',
                'options' => [
                    ['12', true],
                    ['24', false],
                    ['48', false],
                    ['16', false],
                ],
            ],
            [
                'name' => '[Board S1] For positive integers n, if n is the square of a prime number, how many factors does n have (Ex Set 9.1 Q10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If n = p² (p prime), its only factors are 1, p, and p² — exactly 3 factors.',
                'options' => [
                    ['Exactly 3 factors', true],
                    ['Exactly 2 factors', false],
                    ['Exactly 4 factors', false],
                    ['An even number of factors', false],
                ],
            ],
            [
                'name' => '[Board S1] Which value of n is a counterexample to “All numbers of the form 4n² + 1 are prime” (Ex Set 9.1 Q13i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For n = 4, 4(4²) + 1 = 65 = 5 × 13, which is composite.',
                'options' => [
                    ['n = 4 (gives 65)', true],
                    ['n = 1 (gives 5)', false],
                    ['n = 2 (gives 17)', false],
                    ['n = 3 (gives 37)', false],
                ],
            ],
            [
                'name' => '[Board S1] Which value of n is a counterexample to “If n is a prime number, then 2ⁿ − 1 is prime” (Ex Set 9.1 Q14i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 is prime, but 2¹¹ − 1 = 2047 = 23 × 89 is composite.',
                'options' => [
                    ['n = 11', true],
                    ['n = 3', false],
                    ['n = 5', false],
                    ['n = 7', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The converse of a true proposition is always true. Reason (R): The converse of “If P, then Q” is “If Q, then P”.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (e.g., “If a number is a multiple of 6, then it is a multiple of 3” is true, but its converse is false). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): If a number is divisible by 60, then it is divisible by both 5 and 12, and the converse is also true. Reason (R): 5 and 12 have no common factor other than 1, so their LCM is 60.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 9.1 Q9).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Rewrite “A number has an odd number of factors when it is a perfect square” in “If-then” form (p.5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '“Y when X” means “If X, then Y”: If a number is a perfect square, then it has an odd number of factors.',
                'options' => [
                    ['If a number is a perfect square, then it has an odd number of factors.', true],
                    ['If a number has an odd number of factors, then it is a perfect square.', false],
                    ['If a number is not a perfect square, then it has an odd number of factors.', false],
                    ['If a number has an even number of factors, then it is a perfect square.', false],
                ],
            ],
            [
                'name' => '[Board S1] Give the converse and truth values of: “If two lines are parallel, then the corresponding angles formed by a transversal are equal” (Ex Set 9.1 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Converse: “If corresponding angles formed by a transversal are equal, then the two lines are parallel.” Both proposition and converse are true.',
                'options' => [
                    ['Converse: equal corresponding angles imply parallel lines; both true', true],
                    ['Converse: equal corresponding angles imply parallel lines; only proposition true', false],
                    ['Converse: non-parallel lines have unequal angles; both false', false],
                    ['Converse: equal corresponding angles imply parallel lines; only converse true', false],
                ],
            ],
            [
                'name' => '[Board S1] Give a counterexample to “All numbers of the form n² + n + 11 are prime” (Ex Set 9.1 Q13ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'For n = 10, 10² + 10 + 11 = 121 = 11 × 11, which is composite (also n = 11 gives 143 = 11 × 13).',
                'options' => [
                    ['n = 10 gives 121 = 11² (composite)', true],
                    ['n = 1 gives 13 (prime)', false],
                    ['n = 2 gives 17 (prime)', false],
                    ['n = 5 gives 41 (prime)', false],
                ],
            ],
            [
                'name' => '[Board S1] Give a counterexample to “If n is an even number, then 2ⁿ + 1 is prime” (Ex Set 9.1 Q14ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'For n = 6 (even), 2⁶ + 1 = 65 = 5 × 13, which is composite.',
                'options' => [
                    ['n = 6 gives 65 = 5 × 13 (composite)', true],
                    ['n = 2 gives 5 (prime)', false],
                    ['n = 4 gives 17 (prime)', false],
                    ['n = 0 gives 2 (prime)', false],
                ],
            ],
            [
                'name' => '[Board S1] Determine whether “If x = y, then a + x = a + y” and its converse are true for any numbers x, y, a (Ex Set 9.1 Q4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Adding a preserves equality (proposition true), and subtracting a from both sides recovers x = y (converse true).',
                'options' => [
                    ['Both the proposition and its converse are true.', true],
                    ['Proposition is true, converse is false.', false],
                    ['Proposition is false, converse is true.', false],
                    ['Both are false.', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] State the converse of “If a and b are perfect squares, then ab is a perfect square” and determine whether it is true with a counterexample if false (Ex Set 9.1 Q5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Proposition is true (m²·n² = (mn)²). Converse: “If ab is a perfect square, then a and b are perfect squares” is false. Counterexample: a = 2, b = 8 give ab = 16 (perfect square), but neither 2 nor 8 is a perfect square.',
                'options' => [
                    ['Converse is false; counterexample a = 2, b = 8 (ab = 16)', true],
                    ['Both proposition and converse are true', false],
                    ['Converse is false; counterexample a = 4, b = 9 (ab = 36)', false],
                    ['Proposition is false; converse is true', false],
                ],
            ],
            [
                'name' => '[Board S1] Consider “If n is a product of two unequal prime numbers, then n has exactly 4 divisors” (Ex Set 9.1 Q11). Is its converse true? Give a counterexample if false.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If n = p·q, its divisors are 1, p, q, pq (4 divisors), so P is true. The converse is false: n = 8 = 2³ has 4 divisors (1, 2, 4, 8), yet 8 is not a product of two unequal primes.',
                'options' => [
                    ['Converse is false; counterexample n = 8 (divisors: 1, 2, 4, 8)', true],
                    ['Both proposition and converse are true', false],
                    ['Converse is false; counterexample n = 6 (divisors: 1, 2, 3, 6)', false],
                    ['Converse is false; counterexample n = 9 (divisors: 1, 3, 9)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find a counterexample to “All numbers of the form 4ⁿ + 3 are prime” (Ex Set 9.1 Q13iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For n = 1: 7 (prime); n = 2: 19 (prime); n = 3: 67 (prime); n = 4: 4⁴ + 3 = 256 + 3 = 259 = 7 × 37 (composite!).',
                'options' => [
                    ['n = 4 gives 259 = 7 × 37 (composite)', true],
                    ['n = 1 gives 7 (prime)', false],
                    ['n = 2 gives 19 (prime)', false],
                    ['n = 3 gives 67 (prime)', false],
                ],
            ],
            [
                'name' => '[Board S1] Express the divisibility rule for 3 (“a number is divisible by 3” and “the sum of its digits is a multiple of 3”) using two “If-then” sentences (Ex Set 9.1 Q16).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) If a number is divisible by 3, then the sum of its digits is a multiple of 3. (ii) If the sum of the digits of a number is a multiple of 3, then the number is divisible by 3. Both are true.',
                'options' => [
                    ['Both “If divisible by 3, then digit-sum is multiple of 3” and its converse are true.', true],
                    ['Only “If divisible by 3, then digit-sum is multiple of 3” is true.', false],
                    ['Only “If digit-sum is multiple of 3, then divisible by 3” is true.', false],
                    ['Neither statement is true for 3-digit numbers.', false],
                ],
            ],
            [
                'name' => '[Board S1] For “If a number is divisible by 8, then it is divisible by both 2 and 4” (Ex Set 9.1 Q15), is checking divisibility by 2 and 4 enough to test divisibility by 8?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'No. Although P is true (8k = 2(4k) = 4(2k)), its converse is false. For example, 12 is divisible by both 2 and 4, but not by 8.',
                'options' => [
                    ['No; e.g., 12 is divisible by 2 and 4, but not by 8.', true],
                    ['Yes, because 2 × 4 = 8.', false],
                    ['Yes, because the converse is always true.', false],
                    ['No, because multiples of 8 are not always divisible by 4.', false],
                ],
            ],
            [
                'name' => '[Board S1] Analyze “If n and n + 3 have no factors in common (other than 1), then n is not a multiple of 3” and its converse (Ex Set 9.1 Q12).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Any common factor of n and n + 3 must divide their difference (n + 3) − n = 3, so it can only be 1 or 3. Thus gcd(n, n + 3) = 1 if and only if n is not a multiple of 3. Both P and Q are true.',
                'options' => [
                    ['Both proposition and converse are true.', true],
                    ['Proposition is true, converse is false.', false],
                    ['Proposition is false, converse is true.', false],
                    ['Both are false.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Explain the complete logical argument showing that a positive integer n is a perfect square if and only if it has an odd number of factors (Example 3, p.2–3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Factor-partner pairs pair up distinct factors. Only a repeated pair (f, f) contributes 1 instead of 2 to the count. Since a positive integer can have at most one repeated pair (f, f) where n = f², n has an odd number of factors ⇔ such a repeated pair exists ⇔ n is a perfect square.',
                'options' => [
                    ['Distinct factors pair up; a number has at most one repeating pair (f, f), so both P and Q are true.', true],
                    ['The factor-partner argument only proves Q, and P is false.', false],
                    ['A number can have two repeating pairs (f, f) and (g, g), making P false.', false],
                    ['Only prime numbers have an odd number of factors.', false],
                ],
            ],
            [
                'name' => '[Board S1] Summarize the proof of the converse of the Baudhāyana–Pythagoras theorem (Example 5, p.4): given ΔABC with sides a, b, c satisfying a² + b² = c².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Construct right ΔXYZ with legs YZ = a and XZ = b. By Baudhāyana–Pythagoras, XY² = a² + b² = c² ⇒ XY = c. Thus ΔABC ≅ ΔXYZ by SSS, so ∠C = ∠Z = 90°.',
                'options' => [
                    ['Construct right ΔXYZ with legs a, b; find XY = c; prove ΔABC ≅ ΔXYZ by SSS; conclude ∠C = 90°.', true],
                    ['Drop altitude from A to BC and apply RHS congruence directly.', false],
                    ['Assume ∠C = 90° first and prove a² + b² = c².', false],
                    ['Prove ΔABC is isosceles and hence right-angled.', false],
                ],
            ],
            [
                'name' => '[Board S1] In ΔABC, Statement 1 says “If two sides are equal, the opposite angles are equal.” Statement 2 is its converse: “If two angles are equal, the opposite sides are equal.” How is Statement 2 proved (p.1 Hint)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Draw the altitude AD from the third vertex A to BC. In ΔABD and ΔACD, ∠B = ∠C, ∠ADB = ∠ADC = 90°, and AD = AD (common). By AAS congruence, ΔABD ≅ ΔACD, so AB = AC.',
                'options' => [
                    ['Draw altitude from the third vertex and prove the two right triangles congruent by AAS.', true],
                    ['Use the converse of the Baudhāyana–Pythagoras theorem.', false],
                    ['Draw a circle passing through B and C only.', false],
                    ['Statement 2 is false and has a counterexample.', false],
                ],
            ],
            [
                'name' => '[Board S1] Classify the truth values of the propositions and converses for: (A) x = y ⇒ x² = y², (B) n is divisible by 60 ⇒ n is divisible by 5 and 12, (C) n is a square of a prime ⇒ n has exactly 3 factors.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(A) P true, Q false (counterexample x = 2, y = −2). (B) Both true. (C) Both true.',
                'options' => [
                    ['(A) P true, Q false; (B) Both true; (C) Both true', true],
                    ['(A) Both true; (B) P true, Q false; (C) Both true', false],
                    ['(A) P true, Q false; (B) Both true; (C) P true, Q false', false],
                    ['All three have both P and Q true', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Two-Stick Quadrilateral Construction, Ex Set 9.1 Q17i): Category Q satisfies: “If a quadrilateral is of type Q, then it has equal-length diagonals.” To construct a quadrilateral of type Q using two thin sticks as diagonals, must the two sticks be of equal length?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Yes. Since every quadrilateral of type Q must have equal-length diagonals, two unequal sticks can never form a quadrilateral of type Q.',
                'options' => [
                    ['Yes, because unequal diagonals cannot produce a quadrilateral of type Q.', true],
                    ['No, because equal diagonals are optional for type Q.', false],
                    ['Only if the sticks bisect each other.', false],
                    ['No, any two sticks always work regardless of length.', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Two-Stick Quadrilateral Construction, Ex Set 9.1 Q17ii): Now category Q satisfies the converse: “If a quadrilateral has equal diagonals, then it is of type Q.” Does it matter how two equal-length sticks are placed together to form a quadrilateral of type Q?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'No. As long as the two sticks have equal length (and intersect to form a quadrilateral), the converse guarantees the resulting quadrilateral is of type Q regardless of the angle or intersection point.',
                'options' => [
                    ['No, any arrangement of two equal-length sticks gives a quadrilateral of type Q.', true],
                    ['Yes, they must intersect at 90°.', false],
                    ['Yes, they must bisect each other.', false],
                    ['No, even unequal sticks work here.', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Prime-Generating Formulas, Ex Set 9.1 Q13): A student claims: “Since 4n² + 1 gives primes for n = 1, 2, 3 (5, 17, 37), it always gives primes.” What is the correct mathematical conclusion?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'A few true instances do not prove a universal statement. One counterexample (n = 4 gives 65 = 5 × 13) is enough to disprove the claim.',
                'options' => [
                    ['The claim is false; n = 4 (giving 65) is a sufficient counterexample.', true],
                    ['The claim is true because three consecutive values are prime.', false],
                    ['We need at least 100 composite values to disprove it.', false],
                    ['The claim is true for all even n.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Propositions and their Converses, Board Set-1', $questionsData);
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
