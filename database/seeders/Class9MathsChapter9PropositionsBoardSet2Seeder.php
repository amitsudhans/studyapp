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

class Class9MathsChapter9PropositionsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 9: Propositions and their Converses.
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
                'name' => '[Board S2] How many counterexamples are needed to prove that a universal proposition is false?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Just one valid counterexample suffices to disprove a universal proposition.',
                'options' => [
                    ['One', true],
                    ['At least two', false],
                    ['Infinitely many', false],
                    ['Ten', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 1 (“If it rains, then the road is wet”), which situation is a counterexample to its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The road may be wet because a tanker spilled water on it, even though it did not rain.',
                'options' => [
                    ['A water tanker spilled water on the road without rain.', true],
                    ['It rained and the road became wet.', false],
                    ['It did not rain and the road stayed dry.', false],
                    ['It rained heavily on a dry field.', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of the Fermat number 2^(2³) + 1 mentioned on page 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2^(2³) + 1 = 2⁸ + 1 = 256 + 1 = 257 (which is prime).',
                'options' => [
                    ['257', true],
                    ['255', false],
                    ['17', false],
                    ['65', false],
                ],
            ],
            [
                'name' => '[Board S2] What are the factor-partner pairs of the number 12 listed on page 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1, 12), (2, 6), and (3, 4).',
                'options' => [
                    ['(1, 12), (2, 6), (3, 4)', true],
                    ['(1, 12), (2, 6), (3, 3)', false],
                    ['(1, 6), (2, 4), (3, 4)', false],
                    ['(2, 6), (3, 4) only', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following numbers has an odd number of factors?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only perfect squares have an odd number of factors; 36 = 6² has 9 factors.',
                'options' => [
                    ['36', true],
                    ['12', false],
                    ['24', false],
                    ['35', false],
                ],
            ],
            [
                'name' => '[Board S2] Which statement is the converse of “If a number is a multiple of 6, then it is a multiple of 3”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Swap hypothesis and conclusion: “If a number is a multiple of 3, then it is a multiple of 6.”',
                'options' => [
                    ['If a number is a multiple of 3, then it is a multiple of 6.', true],
                    ['If a number is not a multiple of 6, then it is not a multiple of 3.', false],
                    ['If a number is a multiple of 6, then it is not a multiple of 3.', false],
                    ['Every multiple of 6 is a multiple of 2.', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following can happen to a proposition P and its converse Q (Chapter Summary)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All four combinations are possible: both true, both false, P true & Q false, or P false & Q true.',
                'options' => [
                    ['All combinations: both true, both false, or one true and the other false', true],
                    ['Both must always be true', false],
                    ['If P is true, Q must always be false', false],
                    ['If P is false, Q must always be false', false],
                ],
            ],
            [
                'name' => '[Board S2] For “If two triangles are congruent, then they have the same area” (Converse Q of Example 4), its truth value is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Congruent triangles can be superimposed identically, so they always have equal areas.',
                'options' => [
                    ['True', true],
                    ['False', false],
                    ['True only for right triangles', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following expresses “If a triangle is equilateral, then it is isosceles” in the form “Y when X”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“A triangle is isosceles when it is equilateral.”',
                'options' => [
                    ['A triangle is isosceles when it is equilateral.', true],
                    ['A triangle is equilateral when it is isosceles.', false],
                    ['If a triangle is isosceles, then it is equilateral.', false],
                    ['A triangle is never isosceles when equilateral.', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is the converse of “If a quadrilateral is a square, then all its angles are equal”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If all angles of a quadrilateral are equal, then it is a square.',
                'options' => [
                    ['If all angles of a quadrilateral are equal, then it is a square.', true],
                    ['If all sides of a quadrilateral are equal, then it is a square.', false],
                    ['If a quadrilateral is not a square, its angles are unequal.', false],
                    ['If a quadrilateral is a rectangle, all its angles are equal.', false],
                ],
            ],
            [
                'name' => '[Board S2] Which number is a counterexample to “If n is divisible by 2 and 4, then n is divisible by 8” (Ex Set 9.1 Q15)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 is divisible by both 2 and 4, but not by 8 (12 and 20 also work).',
                'options' => [
                    ['4', true],
                    ['8', false],
                    ['16', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S2] Which number is a counterexample to “If n has exactly 4 divisors, then n is a product of two unequal primes” (Ex Set 9.1 Q11)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '27 = 3³ has divisors 1, 3, 9, 27 (exactly 4 divisors), yet 27 is not a product of two unequal primes.',
                'options' => [
                    ['27', true],
                    ['6', false],
                    ['10', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] For n = 2, the expression n² + n + 11 gives:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2² + 2 + 11 = 4 + 2 + 11 = 17 (prime).',
                'options' => [
                    ['17 (prime)', true],
                    ['15 (composite)', false],
                    ['19 (prime)', false],
                    ['21 (composite)', false],
                ],
            ],
            [
                'name' => '[Board S2] For n = 11, the expression n² + n + 11 equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11² + 11 + 11 = 121 + 22 = 143 = 11 × 13 (composite).',
                'options' => [
                    ['143 (composite)', true],
                    ['131 (prime)', false],
                    ['121 (composite)', false],
                    ['133 (composite)', false],
                ],
            ],
            [
                'name' => '[Board S2] Which positive integer has exactly 3 factors?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 = 5² is the square of a prime; its factors are 1, 5, 25.',
                'options' => [
                    ['25', true],
                    ['16', false],
                    ['12', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the truth value of “If n is divisible by 10, then n is divisible by 5” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Proposition is true. Converse is false (counterexample: n = 15 is divisible by 5, not by 10).',
                'options' => [
                    ['Proposition true, converse false', true],
                    ['Both true', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the truth value of “If a number is prime, then it is odd” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both are false! Counterexample to P: 2 is prime and even. Counterexample to Q: 9 is odd and composite.',
                'options' => [
                    ['Both false', true],
                    ['Proposition true, converse false', false],
                    ['Proposition false, converse true', false],
                    ['Both true', false],
                ],
            ],
            [
                'name' => '[Board S2] For real numbers x and y, which pair (x, y) is a counterexample to “If x² = y², then x = y”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For x = −5 and y = 5, x² = y² = 25, but x ≠ y.',
                'options' => [
                    ['x = −5, y = 5', true],
                    ['x = 5, y = 5', false],
                    ['x = −5, y = −5', false],
                    ['x = 1, y = 2', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): If a number is divisible by 9, then it is divisible by 3. Reason (R): Every multiple of 3 is a multiple of 9.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is true (9k = 3(3k)). R is false (counterexample: 6 is a multiple of 3, not of 9).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', true],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The converse of the Baudhāyana–Pythagoras theorem is true. Reason (R): A triangle with sides 3 cm, 4 cm, and 5 cm satisfies 3² + 4² = 5² and is right-angled.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, though a single example (3, 4, 5) does not by itself prove the universal theorem (so R is not the complete explanation of A).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', true],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Explain why “If a number is a multiple of 6, then it is a multiple of 3” is true (Example 2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If n is a multiple of 6, then n = 6k = 3(2k) for some integer k, so n is necessarily a multiple of 3.',
                'options' => [
                    ['Because n = 6k = 3(2k), which is always a multiple of 3.', true],
                    ['Because 3 + 3 = 6.', false],
                    ['Because all odd numbers are multiples of 3.', false],
                    ['Because 6 is greater than 3.', false],
                ],
            ],
            [
                'name' => '[Board S2] State a pair of triangles that serves as a counterexample to “If two triangles have the same area, then they are congruent” (Example 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Two triangles with base 6 cm and height 4 cm (area 12 cm²), one right-angled and one isosceles, have the same area but are not congruent.',
                'options' => [
                    ['A right triangle (base 6, height 4) and an isosceles triangle (base 6, height 4)', true],
                    ['Two equilateral triangles of side 5 cm', false],
                    ['Two right triangles with legs 3 cm and 4 cm', false],
                    ['Two congruent triangles reflected across a line', false],
                ],
            ],
            [
                'name' => '[Board S2] Give an example of a proposition and its converse where BOTH statements are false (Think and Reflect, p.3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '“If a number is prime, then it is odd” (false: 2) and “If a number is odd, then it is prime” (false: 9).',
                'options' => [
                    ['P: If n is prime, then n is odd. Q: If n is odd, then n is prime.', true],
                    ['P: If x = y, then x² = y². Q: If x² = y², then x = y.', false],
                    ['P: If n is a square, then it has odd factors. Q: converse.', false],
                    ['P: If x = y, then x³ = y³. Q: If x³ = y³, then x = y.', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the value of 2⁴ + 3 and check whether n = 2 is a counterexample to “4ⁿ + 3 is always prime”.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4² + 3 = 16 + 3 = 19, which is prime. So n = 2 is NOT a counterexample.',
                'options' => [
                    ['19; not a counterexample since 19 is prime', true],
                    ['19; it is a counterexample', false],
                    ['11; not a counterexample', false],
                    ['259; it is a counterexample', false],
                ],
            ],
            [
                'name' => '[Board S2] Why can a number NOT have two distinct repeating factor-partner pairs (f, f) and (g, g) (p.3)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If n = f² and n = g² with positive integers f, g, then f = g = √n, so they cannot be distinct.',
                'options' => [
                    ['Because a positive number has only one positive square root (f = g).', true],
                    ['Because prime numbers have only one factor.', false],
                    ['Because factors are always odd.', false],
                    ['Because factor pairs must sum to n.', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Classify the truth of “If n is divisible by 24, then it is divisible by both 4 and 6” and its converse, giving a counterexample for any false statement (Ex Set 9.1 Q8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P is true because 24k = 4(6k) = 6(4k). Q is false: n = 12 is divisible by 4 and 6, but not by 24.',
                'options' => [
                    ['P true; Q false (counterexample n = 12)', true],
                    ['Both P and Q true', false],
                    ['P false; Q true', false],
                    ['Both P and Q false', false],
                ],
            ],
            [
                'name' => '[Board S2] In Example 5 (converse of Baudhāyana–Pythagoras), if ΔABC has sides a = 5, b = 12, c = 13, verify the hypothesis and state the conclusion.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5² + 12² = 25 + 144 = 169 = 13². By the converse of the Baudhāyana–Pythagoras theorem, ΔABC is right-angled opposite the side of length 13.',
                'options' => [
                    ['5² + 12² = 13²; ΔABC is right-angled opposite side 13', true],
                    ['5² + 12² ≠ 13²; ΔABC is acute-angled', false],
                    ['5² + 12² = 13²; ΔABC is equilateral', false],
                    ['5² + 12² = 13²; right angle is opposite side 5', false],
                ],
            ],
            [
                'name' => '[Board S2] Rewrite the proposition “If two angles of a triangle are equal, then the sides opposite them are equal” as a “Y when X” statement, and state its converse.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '“Y when X”: The sides opposite two angles of a triangle are equal when those two angles are equal. Converse: If two sides of a triangle are equal, then the angles opposite them are equal.',
                'options' => [
                    ['Opposite sides are equal when two angles are equal; converse swaps sides and angles.', true],
                    ['Two angles are equal when opposite sides are equal; converse is unchanged.', false],
                    ['Opposite sides are unequal when two angles are equal.', false],
                    ['A triangle is equilateral when two angles are equal.', false],
                ],
            ],
            [
                'name' => '[Board S2] Show that the statement “If n is a positive integer, then n² + n + 41 is prime” is false by choosing a simple counterexample.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For n = 40: 40² + 40 + 41 = 40(41) + 41 = 41² = 1681 (composite!). Also n = 41 gives 41×43.',
                'options' => [
                    ['n = 40 gives 41² = 1681 (composite)', true],
                    ['n = 1 gives 43 (prime)', false],
                    ['n = 2 gives 47 (prime)', false],
                    ['n = 10 gives 151 (prime)', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the converse of “If a quadrilateral is a rhombus, then its diagonals are perpendicular” and provide a counterexample to show the converse is false.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Converse: If the diagonals of a quadrilateral are perpendicular, then it is a rhombus. Counterexample: a non-rhombus kite has perpendicular diagonals, yet all 4 sides are not equal.',
                'options' => [
                    ['Converse is false; counterexample: a non-rhombus kite', true],
                    ['Both proposition and converse are true', false],
                    ['Converse is false; counterexample: a square', false],
                    ['Converse is false; counterexample: a rectangle', false],
                ],
            ],
            [
                'name' => '[Board S2] In Ex Set 9.1 Q10, state the converse of “If n is the square of a prime number, then n has exactly 3 factors” and justify why it is true.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Converse: If n has exactly 3 factors, then n is the square of a prime. Since 3 is odd, n must be a perfect square (p² or k²). If k were composite, n = k² would have more than 3 factors; hence k must be prime.',
                'options' => [
                    ['True: 3 is odd so n = k²; if k were composite, n would have > 3 factors.', true],
                    ['False: counterexample n = 16 (has 5 factors).', false],
                    ['False: counterexample n = 4 (has 3 factors).', false],
                    ['True only for even primes.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Evaluate the truth of BOTH statements in Ex Set 9.1 Q13: (i) 4n² + 1 is always prime, (ii) n² + n + 11 is always prime, (iii) 4ⁿ + 3 is always prime. List valid counterexamples.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) n = 4 → 65 = 5×13. (ii) n = 10 → 121 = 11². (iii) n = 4 → 259 = 7×37. All three claims are false.',
                'options' => [
                    ['(i) n=4 (65); (ii) n=10 (121); (iii) n=4 (259)', true],
                    ['(i) n=2 (17); (ii) n=10 (121); (iii) n=4 (259)', false],
                    ['(i) n=4 (65); (ii) n=5 (41); (iii) n=3 (67)', false],
                    ['(i) n=4 (65); (ii) n=10 (121); (iii) n=2 (19)', false],
                ],
            ],
            [
                'name' => '[Board S2] Compare “If n is divisible by 24, then divisible by 4 and 6” (Q8) with “If n is divisible by 60, then divisible by 5 and 12” (Q9). Why is the converse true in Q9 but false in Q8?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In Q9, gcd(5, 12) = 1 (coprime), so lcm(5, 12) = 5 × 12 = 60, making the converse true. In Q8, gcd(4, 6) = 2 ≠ 1, so lcm(4, 6) = 12 < 24, making n = 12 a counterexample.',
                'options' => [
                    ['Because gcd(5, 12) = 1 so lcm = 60, whereas gcd(4, 6) = 2 so lcm = 12 < 24.', true],
                    ['Because 60 is larger than 24.', false],
                    ['Because 5 is prime and 4 is not.', false],
                    ['Both converses are actually false.', false],
                ],
            ],
            [
                'name' => '[Board S2] In ΔABC (Ex Set 9.1 Q3, Fig. 9.1), angle bisectors of ∠B and ∠C meet at incentre I and extend to E on AC and F on AB. What is the relationship between AB = AC and IE = IF?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'If AB = AC, symmetry gives ∠B = ∠C, ΔBEC ≅ ΔCFB by ASA, and ΔBIF ≅ ΔCIE by ASA/AAS, so IE = IF. The converse (IE = IF ⇒ AB = AC) is also true.',
                'options' => [
                    ['Both proposition (AB = AC ⇒ IE = IF) and its converse (IE = IF ⇒ AB = AC) are true.', true],
                    ['Only AB = AC ⇒ IE = IF is true.', false],
                    ['Only IE = IF ⇒ AB = AC is true.', false],
                    ['Both are false.', false],
                ],
            ],
            [
                'name' => '[Board S2] Explain the distinction between proving a universal proposition and disproving it, using one example of each from Chapter 9.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'To prove a universal proposition (e.g., perfect square ⇔ odd number of factors, or the converse of Baudhāyana–Pythagoras), we need a general logical argument covering ALL cases. To disprove one (e.g., Fermat’s claim 2^(2^n)+1 is prime, disproved by Euler at n = 5), a single counterexample suffices.',
                'options' => [
                    ['Proving requires a general argument for all cases; disproving needs just one counterexample.', true],
                    ['Both require checking at least 5 examples.', false],
                    ['Proving needs one example; disproving needs a general argument.', false],
                    ['Neither uses logical deduction.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Divisibility Shortcuts, Ex Set 9.1 Q15): Ravi tests whether a number is divisible by 8 by checking if it is divisible by 2 and 4. He tests 16 (yes) and 24 (yes), and concludes his shortcut works. Test his rule on 20.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '20 is divisible by 2 (20/2 = 10) and by 4 (20/4 = 5), yet 20 is NOT divisible by 8. Thus 20 is a counterexample showing Ravi’s shortcut is invalid.',
                'options' => [
                    ['20 is divisible by 2 and 4, but not by 8 (counterexample).', true],
                    ['20 is divisible by 8, confirming Ravi’s rule.', false],
                    ['20 is not divisible by 4.', false],
                    ['Ravi’s rule works for all multiples of 10.', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Solving Equations, Ex Set 9.1 Q4): When solving x + 5 = 12, students subtract 5 from both sides to get x = 7. Which logical statement justifies going from x + 5 = 12 to x = 7?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'This uses the converse of “If x = y, then a + x = a + y”, namely: “If a + x = a + y, then x = y” (with a = 5, y = 7).',
                'options' => [
                    ['The converse: If a + x = a + y, then x = y.', true],
                    ['The proposition: If x = y, then a + x = a + y.', false],
                    ['A counterexample.', false],
                    ['The converse of the Baudhāyana–Pythagoras theorem.', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Euler’s Counterexample, p.2): Fermat checked 2^(2^n) + 1 for n = 0 (3), n = 1 (5), n = 2 (17), n = 3 (257), and n = 4 (65537) — all five are prime! What happened when Euler checked n = 5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Euler showed that 2^(2^5) + 1 = 2^32 + 1 = 4294967297 is composite (divisible by 641), disproving Fermat’s conjecture.',
                'options' => [
                    ['2^(2^5) + 1 is composite, disproving Fermat’s claim.', true],
                    ['2^(2^5) + 1 is prime, proving Fermat’s claim.', false],
                    ['2^(2^5) + 1 is even.', false],
                    ['2^(2^5) + 1 equals 257.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Propositions and their Converses, Board Set-2', $questionsData);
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
