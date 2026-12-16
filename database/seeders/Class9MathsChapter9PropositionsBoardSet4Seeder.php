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

class Class9MathsChapter9PropositionsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 9: Propositions and their Converses.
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
                'name' => '[Board S4] Which of the following IS a proposition?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“17 is a prime number” is a declarative statement that is definitely true.',
                'options' => [
                    ['17 is a prime number.', true],
                    ['What is your name?', false],
                    ['Draw a right triangle!', false],
                    ['x + 5 = 12', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the converse of “If today is Sunday, then school is closed”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Swap hypothesis and conclusion: “If school is closed, then today is Sunday.”',
                'options' => [
                    ['If school is closed, then today is Sunday.', true],
                    ['If today is not Sunday, then school is open.', false],
                    ['If school is open, then today is not Sunday.', false],
                    ['Today is Sunday and school is closed.', false],
                ],
            ],
            [
                'name' => '[Board S4] Which situation is a counterexample to “If school is closed, then today is Sunday”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If school is closed on a Saturday or public holiday, the hypothesis is true while the conclusion is false.',
                'options' => [
                    ['School is closed on a Saturday or public holiday.', true],
                    ['School is open on a Monday.', false],
                    ['School is closed on a Sunday.', false],
                    ['Today is Tuesday.', false],
                ],
            ],
            [
                'name' => '[Board S4] How many factors does the number 49 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '49 = 7², so its factors are 1, 7, and 49 — exactly 3 factors.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following numbers has an EVEN number of factors?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '28 is not a perfect square; its factors are 1, 2, 4, 7, 14, 28 (6 factors, even).',
                'options' => [
                    ['28', true],
                    ['16', false],
                    ['49', false],
                    ['81', false],
                ],
            ],
            [
                'name' => '[Board S4] A triangle has sides 8 cm, 15 cm, and 17 cm. Since 8² + 15² = 17², by which theorem is it right-angled?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Example 5: The converse of the Baudhāyana–Pythagoras theorem.',
                'options' => [
                    ['Converse of the Baudhāyana–Pythagoras theorem', true],
                    ['Baudhāyana–Pythagoras theorem', false],
                    ['SAS congruence', false],
                    ['Angle sum property', false],
                ],
            ],
            [
                'name' => '[Board S4] Which statement is the converse of “If a polygon is a triangle, then the sum of its interior angles is 180°”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“If the sum of the interior angles of a polygon is 180°, then it is a triangle.”',
                'options' => [
                    ['If the sum of the interior angles of a polygon is 180°, then it is a triangle.', true],
                    ['If a polygon is not a triangle, the sum of its angles is not 180°.', false],
                    ['A triangle has 3 sides.', false],
                    ['If a polygon is a quadrilateral, its angle sum is 360°.', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the truth value of “If a number is a multiple of 12, then it is a multiple of 4” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P is true. Converse is false (counterexample: 8 is a multiple of 4, not 12).',
                'options' => [
                    ['Proposition true, converse false', true],
                    ['Both true', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S4] Which pair (a, b) is a counterexample to “If ab is a perfect square, then a and b are perfect squares”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 3, b = 12 gives ab = 36 = 6², yet neither 3 nor 12 is a perfect square.',
                'options' => [
                    ['a = 3, b = 12', true],
                    ['a = 4, b = 9', false],
                    ['a = 1, b = 16', false],
                    ['a = 9, b = 25', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 4³ + 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 + 3 = 67 (prime).',
                'options' => [
                    ['67 (prime)', true],
                    ['67 (composite)', false],
                    ['259 (composite)', false],
                    ['15 (composite)', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following numbers is a counterexample to “All odd numbers greater than 1 are prime”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 is odd and greater than 1, yet 9 = 3 × 3 is composite.',
                'options' => [
                    ['9', true],
                    ['3', false],
                    ['5', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S4] For which value of n is 2ⁿ + 1 NOT prime (Ex Set 9.1 Q14ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For n = 6, 2⁶ + 1 = 65 = 5 × 13 (composite).',
                'options' => [
                    ['n = 6 (gives 65)', true],
                    ['n = 1 (gives 3)', false],
                    ['n = 2 (gives 5)', false],
                    ['n = 4 (gives 17)', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the sum of the digits of 471, and what does the divisibility rule for 3 tell us (Ex Set 9.1 Q16)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 7 + 1 = 12, which is a multiple of 3. So 471 is divisible by 3.',
                'options' => [
                    ['12; divisible by 3', true],
                    ['12; not divisible by 3', false],
                    ['11; not divisible by 3', false],
                    ['13; divisible by 3', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is the converse of “If a line is perpendicular to a line segment at its midpoint, then it is the perpendicular bisector”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“If a line is the perpendicular bisector of a segment, then it is perpendicular to the segment at its midpoint.” Both are true by definition.',
                'options' => [
                    ['If a line is the perpendicular bisector, then it is perpendicular at the midpoint.', true],
                    ['If a line bisects a segment, then it is perpendicular.', false],
                    ['If a line is perpendicular, then it bisects the segment.', false],
                    ['A segment has two perpendicular bisectors.', false],
                ],
            ],
            [
                'name' => '[Board S4] For real numbers x and y, if x³ = y³, what must be true?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex Set 9.1 Q7: For real numbers, x³ = y³ implies x = y.',
                'options' => [
                    ['x = y', true],
                    ['x = −y only', false],
                    ['x = y or x = −y', false],
                    ['x > y', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is a counterexample to “If a quadrilateral has two pairs of equal adjacent sides, then it is a square”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A kite has two pairs of equal adjacent sides, yet is not a square.',
                'options' => [
                    ['A kite', true],
                    ['A square', false],
                    ['A rectangle', false],
                    ['An equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of gcd(n, n + 3) when n is NOT a multiple of 3 (Ex Set 9.1 Q12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Any common factor divides 3. Since 3 does not divide n, the only common factor is 1.',
                'options' => [
                    ['1', true],
                    ['3', false],
                    ['n', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] If a number n has exactly 4 divisors, which prime-factorization forms are possible?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Either n = p·q (two distinct primes) or n = p³ (cube of a prime, e.g., 8 = 2³).',
                'options' => [
                    ['n = p·q (distinct primes) or n = p³', true],
                    ['n = p·q only', false],
                    ['n = p² only', false],
                    ['n = p⁴ only', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): “If a quadrilateral is a rectangle, then all its angles are 90°” and its converse are both true. Reason (R): A rectangle is defined as a quadrilateral with four right angles.',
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
                'name' => '[Board S4] Assertion (A): 4n² + 1 is prime for all natural numbers n. Reason (R): For n = 1, 2, 3, the expression gives 5, 17, 37, which are all prime.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (counterexample: n = 4 gives 65 = 5 × 13). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Determine the truth values of “If a number is a perfect cube, then it is divisible by 8” and its converse, giving counterexamples for any false statement.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P is FALSE: 27 = 3³ is a perfect cube, yet 27 is not divisible by 8. Converse (“If divisible by 8, then perfect cube”) is also false (e.g., 16).',
                'options' => [
                    ['Both P and its converse are false (e.g., 27 and 16).', true],
                    ['P is true and converse is false.', false],
                    ['P is false and converse is true.', false],
                    ['Both P and converse are true.', false],
                ],
            ],
            [
                'name' => '[Board S4] List all factors of 100 and group them into factor-partner pairs to confirm 100 has an odd number of factors.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Pairs: (1, 100), (2, 50), (4, 25), (5, 20), and repeating pair (10, 10). Total = 9 factors (odd).',
                'options' => [
                    ['4 distinct pairs + repeating pair (10, 10) = 9 factors (odd)', true],
                    ['5 distinct pairs = 10 factors (even)', false],
                    ['3 distinct pairs + (10, 10) = 7 factors (odd)', false],
                    ['4 distinct pairs = 8 factors (even)', false],
                ],
            ],
            [
                'name' => '[Board S4] Express “If a number is even, then it is divisible by 2” in two alternative ways shown in Chapter 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1) “A number is even implies it is divisible by 2.” (2) “A number is divisible by 2 when it is even.”',
                'options' => [
                    ['“X implies Y” and “Y when X”', true],
                    ['“Y implies X” and “X when Y”', false],
                    ['“Not X implies Y” and “Not Y when X”', false],
                    ['“X and Y” and “X or Y”', false],
                ],
            ],
            [
                'name' => '[Board S4] Verify that 259 is composite by finding its prime factorization (from 4⁴ + 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '259 = 7 × 37 (both 7 and 37 are prime).',
                'options' => [
                    ['7 × 37', true],
                    ['3 × 86', false],
                    ['11 × 23', false],
                    ['13 × 19', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the converse of “If a triangle is equilateral, then all its angles are 60°” and state its truth value.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Converse: “If all angles of a triangle are 60°, then it is equilateral.” Both P and Q are true.',
                'options' => [
                    ['True (both P and its converse are true)', true],
                    ['False (counterexample: isosceles triangle)', false],
                    ['Only P is true', false],
                    ['Only Q is true', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Determine whether “If a number is divisible by 15, then it is divisible by 3 and 5” and its converse are true. Justify.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P is true (15k = 3(5k) = 5(3k)). Q is true because gcd(3, 5) = 1, so lcm(3, 5) = 15.',
                'options' => [
                    ['Both P and Q are true (since gcd(3, 5) = 1).', true],
                    ['P is true; Q is false.', false],
                    ['P is false; Q is true.', false],
                    ['Both P and Q are false.', false],
                ],
            ],
            [
                'name' => '[Board S4] A triangle has sidelengths 7 cm, 24 cm, and 25 cm. Use the converse of the Baudhāyana–Pythagoras theorem to determine its type.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '7² + 24² = 49 + 576 = 625 = 25². Hence the triangle is right-angled (right angle opposite 25 cm).',
                'options' => [
                    ['Right-angled (7² + 24² = 25²)', true],
                    ['Acute-angled', false],
                    ['Obtuse-angled', false],
                    ['Isosceles', false],
                ],
            ],
            [
                'name' => '[Board S4] Check whether “If a quadrilateral is a parallelogram, then its opposite sides are equal” and its converse are true.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Both P and Q are true — this is a standard characterization of parallelograms.',
                'options' => [
                    ['Both proposition and converse are true.', true],
                    ['Proposition true, converse false.', false],
                    ['Proposition false, converse true.', false],
                    ['Both false.', false],
                ],
            ],
            [
                'name' => '[Board S4] Find a counterexample to “If n is a positive integer, then n² − n + 11 is prime”.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For n = 11: 11² − 11 + 11 = 121 = 11², which is composite.',
                'options' => [
                    ['n = 11 gives 121 = 11² (composite)', true],
                    ['n = 1 gives 11 (prime)', false],
                    ['n = 2 gives 13 (prime)', false],
                    ['n = 3 gives 17 (prime)', false],
                ],
            ],
            [
                'name' => '[Board S4] Given “If x < 0, then x² > 0” for real numbers, write the converse and give a counterexample showing it is false.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Converse: “If x² > 0, then x < 0.” Counterexample: x = 5 gives x² = 25 > 0, yet x is positive (not < 0).',
                'options' => [
                    ['Converse: x² > 0 ⇒ x < 0; counterexample: x = 5', true],
                    ['Both statements are true', false],
                    ['Converse: x² > 0 ⇒ x < 0; counterexample: x = −5', false],
                    ['Proposition is false', false],
                ],
            ],
            [
                'name' => '[Board S4] In Ex Set 9.1 Q12, if n = 12, what is gcd(n, n + 3)? Does this agree with “If n and n + 3 have no common factor > 1, then n is not a multiple of 3”?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For n = 12, n + 3 = 15. gcd(12, 15) = 3 (> 1), and 12 IS a multiple of 3. Yes, it agrees completely.',
                'options' => [
                    ['gcd(12, 15) = 3; agrees with the proposition and converse', true],
                    ['gcd(12, 15) = 1; contradicts the proposition', false],
                    ['gcd(12, 15) = 3; contradicts the proposition', false],
                    ['gcd(12, 15) = 12; agrees', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] List all four possible truth-value combinations of a proposition P and its converse Q, with one concrete mathematical example for each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Both true: x = y ⇔ x³ = y³. (2) P true, Q false: multiple of 6 ⇒ multiple of 3. (3) P false, Q true: equal area ⇒ congruent triangles. (4) Both false: prime ⇒ odd.',
                'options' => [
                    ['All 4 combinations occur: (T,T), (T,F), (F,T), (F,F).', true],
                    ['Only (T,T) and (T,F) can occur.', false],
                    ['(F,F) can never occur in mathematics.', false],
                    ['(F,T) can never occur in geometry.', false],
                ],
            ],
            [
                'name' => '[Board S4] Compare the two statements for positive integers: (A) n is a square of a prime ⇒ n has 3 factors; (B) n is a product of two unequal primes ⇒ n has 4 factors. Verify with n = 25 and n = 8.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '25 = 5² has 3 factors (1, 5, 25), illustrating (A) where both directions hold. 8 = 2³ has 4 factors (1, 2, 4, 8), giving a counterexample to the converse of (B).',
                'options' => [
                    ['25 illustrates (A) (both true); 8 disproves the converse of (B).', true],
                    ['Both 25 and 8 prove the converses are true.', false],
                    ['25 disproves (A); 8 proves (B).', false],
                    ['8 has only 3 factors.', false],
                ],
            ],
            [
                'name' => '[Board S4] A student writes: “In Ex Set 9.1 Q5, since 2 × 8 = 16 is a perfect square, both 2 and 8 must be perfect squares.” Critique the reasoning and state the true direction.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'False reasoning: the student wrongly applied the converse. Only the forward direction is true (“If a and b are perfect squares, then ab is a perfect square”).',
                'options' => [
                    ['Incorrect use of the converse; only “a, b squares ⇒ ab square” is true.', true],
                    ['Correct reasoning; 2 and 8 are perfect squares.', false],
                    ['Both directions are false.', false],
                    ['16 is not a perfect square.', false],
                ],
            ],
            [
                'name' => '[Board S4] Check the divisibility shortcut in Ex Set 9.1 Q16 for the numbers 123, 245, and 999 using both “If-then” forms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '123: digit sum 6 (multiple of 3) ⇒ divisible by 3. 245: digit sum 11 (not multiple of 3) ⇒ not divisible by 3. 999: digit sum 27 (multiple of 3) ⇒ divisible by 3.',
                'options' => [
                    ['123: yes (sum 6); 245: no (sum 11); 999: yes (sum 27)', true],
                    ['123: yes; 245: yes; 999: yes', false],
                    ['123: no; 245: no; 999: yes', false],
                    ['123: yes; 245: no; 999: no', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Kite & Rhombus Sticks): A craft kit gives two sticks of lengths 10 cm and 6 cm to cross at right angles. Can joining their endpoints form a rhombus? What if they bisect each other?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'If they cross at right angles WITHOUT bisecting each other, they form a kite (counterexample to “perpendicular diagonals ⇒ rhombus”). If they cross at right angles AND bisect each other, all four sides are equal, forming a rhombus.',
                'options' => [
                    ['Not necessarily (forms a kite); yes, if they also bisect each other.', true],
                    ['Always forms a rhombus.', false],
                    ['Never forms a rhombus even if they bisect each other.', false],
                    ['Always forms a square.', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Checking Prime Formulas): In a math club, Priya tests n² + n + 11 for n = 0, 1, 2, 3, 4 (getting 11, 13, 17, 23, 31 — all prime) and thinks it works forever. What is the smallest positive integer n that disproves her?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Checking n = 5 (41), 6 (53), 7 (67), 8 (83), 9 (101) — all prime. At n = 10: 100 + 10 + 11 = 121 = 11² (composite!). So n = 10 is the smallest positive counterexample.',
                'options' => [
                    ['n = 10 (gives 121 = 11²)', true],
                    ['n = 11 (gives 143 = 11 × 13)', false],
                    ['n = 8 (gives 83)', false],
                    ['n = 9 (gives 101)', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Area & Congruence, Example 4): A farmer has two triangular plots, each with base 20 m and height 15 m, so both have area 150 m². Can he conclude the plots are identical in shape (congruent)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'No. Equal area does NOT imply congruence (Proposition P of Example 4 is false). The triangles can have very different side lengths and angles while keeping the same base and height.',
                'options' => [
                    ['No; equal area does not imply congruence.', true],
                    ['Yes; same base and height always mean congruent triangles.', false],
                    ['Yes, by the converse of Baudhāyana–Pythagoras.', false],
                    ['Only if both plots are equilateral.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Propositions and their Converses, Board Set-4', $questionsData);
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
