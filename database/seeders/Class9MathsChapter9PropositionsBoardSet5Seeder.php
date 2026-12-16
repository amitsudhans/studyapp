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

class Class9MathsChapter9PropositionsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 9: Propositions and their Converses.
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
                'name' => '[Board S5] Which word describes an example that shows a proposition is false?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A counterexample contradicts a stated proposition.',
                'options' => [
                    ['Counterexample', true],
                    ['Converse', false],
                    ['Proposition', false],
                    ['Hypothesis', false],
                ],
            ],
            [
                'name' => '[Board S5] If P implies Q and Q implies P, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both the proposition and its converse are true (they imply each other).',
                'options' => [
                    ['Both the proposition and its converse are true.', true],
                    ['Only the proposition is true.', false],
                    ['Only the converse is true.', false],
                    ['Both statements are false.', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the converse of “If a number is a square, then it is non-negative”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“If a number is non-negative, then it is a square” (false for 2, 3, 5, etc.).',
                'options' => [
                    ['If a number is non-negative, then it is a square.', true],
                    ['If a number is negative, then it is not a square.', false],
                    ['If a number is a square, then it is positive.', false],
                    ['Every non-negative number is even.', false],
                ],
            ],
            [
                'name' => '[Board S5] Which integer is a counterexample to “If a number is non-negative, then it is a perfect square”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 is non-negative, but not a perfect square.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['9', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following numbers has an odd number of factors?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 = 8² is a perfect square, so it has 7 factors (odd).',
                'options' => [
                    ['64', true],
                    ['32', false],
                    ['48', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the truth value of “If two angles are complementary, then their sum is 90°” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both are true by definition.',
                'options' => [
                    ['Both true', true],
                    ['Proposition true, converse false', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 2^(2²) + 1 (a Fermat number)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2^(2²) + 1 = 2⁴ + 1 = 17 (prime).',
                'options' => [
                    ['17', true],
                    ['15', false],
                    ['9', false],
                    ['33', false],
                ],
            ],
            [
                'name' => '[Board S5] Which statement has the same meaning as “A triangle is right-angled when a² + b² = c²”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“Y when X” means “If X, then Y”: If a² + b² = c², then the triangle is right-angled.',
                'options' => [
                    ['If a² + b² = c², then the triangle is right-angled.', true],
                    ['If a triangle is right-angled, then a² + b² = c².', false],
                    ['If a² + b² ≠ c², then the triangle is right-angled.', false],
                    ['Every triangle satisfies a² + b² = c².', false],
                ],
            ],
            [
                'name' => '[Board S5] In ΔABC, if ∠A = 90°, which side is the longest?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The hypotenuse BC opposite the right angle ∠A is the longest side.',
                'options' => [
                    ['BC', true],
                    ['AB', false],
                    ['AC', false],
                    ['All sides are equal', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is a counterexample to “If a number is divisible by 3 and 9, then it is divisible by 27”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 is divisible by both 3 and 9, but not by 27 (18 also works).',
                'options' => [
                    ['9', true],
                    ['27', false],
                    ['54', false],
                    ['81', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following pairs of numbers are coprime (gcd = 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 and 12 share no common factor other than 1, so gcd(5, 12) = 1.',
                'options' => [
                    ['5 and 12', true],
                    ['4 and 6', false],
                    ['2 and 4', false],
                    ['6 and 9', false],
                ],
            ],
            [
                'name' => '[Board S5] How many factors does 121 = 11² have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Square of a prime has 3 factors: 1, 11, and 121.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S5] How many divisors does 21 (= 3 × 7), a product of two unequal primes, have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Product of two unequal primes has 4 divisors: 1, 3, 7, 21.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] Which expression is used in Ex Set 9.1 Q13(i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex Set 9.1 Q13(i) tests 4n² + 1 (disproved at n = 4: 65 = 5 × 13).',
                'options' => [
                    ['4n² + 1', true],
                    ['n² − 1', false],
                    ['2n + 1', false],
                    ['3n² + 2', false],
                ],
            ],
            [
                'name' => '[Board S5] For n = 1, 2, 3, 4, the sequence 2ⁿ − 1 produces:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 3, 7, 15.',
                'options' => [
                    ['1, 3, 7, 15', true],
                    ['3, 7, 15, 31', false],
                    ['2, 4, 8, 16', false],
                    ['1, 3, 5, 7', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the truth value of “If a quadrilateral is a trapezium, then it has at least one pair of parallel sides” and its converse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By definition of a trapezium (at least one pair of parallel sides), both are true.',
                'options' => [
                    ['Both true', true],
                    ['Proposition true, converse false', false],
                    ['Proposition false, converse true', false],
                    ['Both false', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is a counterexample to “If a polygon is regular, then it has 4 sides”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An equilateral triangle is regular, yet has 3 sides.',
                'options' => [
                    ['An equilateral triangle', true],
                    ['A square', false],
                    ['A rectangle', false],
                    ['A rhombus', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is a counterexample to “If a number is greater than 10, then it is divisible by 2”?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 (or 13, 15) is greater than 10, yet not divisible by 2.',
                'options' => [
                    ['11', true],
                    ['12', false],
                    ['14', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): Both “If a number is divisible by 3, its digit sum is a multiple of 3” and its converse are true. Reason (R): They express the divisibility rule for 3 in both directions.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Ex Set 9.1 Q16).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): Checking divisibility by 2 and 4 is enough to confirm divisibility by 8. Reason (R): Every multiple of 8 is divisible by both 2 and 4.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (counterexample: 12 is divisible by 2 and 4, not by 8). R is true (Ex Set 9.1 Q15).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Identify the hypothesis (X) and conclusion (Y) in: “If a triangle is equilateral, then its perimeter is three times one side.”',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'X: A triangle is equilateral. Y: Its perimeter is three times one side.',
                'options' => [
                    ['X: triangle is equilateral; Y: perimeter is 3 × one side', true],
                    ['X: perimeter is 3 × one side; Y: triangle is equilateral', false],
                    ['X: triangle has 3 angles; Y: triangle is right-angled', false],
                    ['Both X and Y are the same sentence', false],
                ],
            ],
            [
                'name' => '[Board S5] Give a counterexample to “If a number is a factor of 12, then it is a factor of 6”.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 (or 12) is a factor of 12, yet not a factor of 6.',
                'options' => [
                    ['4 (or 12)', true],
                    ['1', false],
                    ['2', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] State whether “If a = b, then 2a = 2b” and its converse are true for all real numbers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Both are true: multiplying by 2 preserves equality, and dividing by 2 recovers a = b.',
                'options' => [
                    ['Both proposition and converse are true.', true],
                    ['Only the proposition is true.', false],
                    ['Only the converse is true.', false],
                    ['Both are false.', false],
                ],
            ],
            [
                'name' => '[Board S5] Give a counterexample to “If a = b, then a × 0 = b × 0”’s converse.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Converse: “If a × 0 = b × 0, then a = b.” Counterexample: a = 3, b = 5 give 0 = 0, yet 3 ≠ 5.',
                'options' => [
                    ['a = 3, b = 5 (both give 0 when multiplied by 0, yet 3 ≠ 5)', true],
                    ['a = 3, b = 3', false],
                    ['a = 0, b = 0', false],
                    ['No counterexample exists', false],
                ],
            ],
            [
                'name' => '[Board S5] Verify whether a triangle with sides 9 cm, 12 cm, and 15 cm is right-angled.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9² + 12² = 81 + 144 = 225 = 15². By the converse of Baudhāyana–Pythagoras, it is right-angled.',
                'options' => [
                    ['Yes (9² + 12² = 15²)', true],
                    ['No', false],
                    ['Equilateral', false],
                    ['Isosceles', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Write the converse of “If a number is divisible by 4, then its last two digits form a multiple of 4” and state the truth values of both.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Converse: “If the last two digits of a number form a multiple of 4, then the number is divisible by 4.” Both are true (since 100 is divisible by 4).',
                'options' => [
                    ['Both proposition and converse are true.', true],
                    ['Proposition true, converse false.', false],
                    ['Proposition false, converse true.', false],
                    ['Both false.', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether “If a number is odd, then its square is odd” and its converse are true.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Forward: (2k+1)² = 4k²+4k+1 (odd). Converse: if n were even, n² would be even; so if n² is odd, n must be odd. Both are true.',
                'options' => [
                    ['Both proposition and converse are true.', true],
                    ['Only the proposition is true.', false],
                    ['Only the converse is true.', false],
                    ['Both are false.', false],
                ],
            ],
            [
                'name' => '[Board S5] Give a counterexample to “If a quadrilateral has one pair of equal opposite sides, then it is a parallelogram”.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'An isosceles trapezium has one pair of equal non-parallel opposite sides, yet is not a parallelogram.',
                'options' => [
                    ['An isosceles trapezium', true],
                    ['A rectangle', false],
                    ['A rhombus', false],
                    ['A square', false],
                ],
            ],
            [
                'name' => '[Board S5] Determine the truth of “If x + y is even, then both x and y are even” (integers x, y). Give a counterexample if false.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'False. Counterexample: x = 1, y = 3 give x + y = 4 (even), yet both 1 and 3 are odd.',
                'options' => [
                    ['False; counterexample x = 1, y = 3 (sum = 4)', true],
                    ['True for all integers', false],
                    ['False; counterexample x = 2, y = 4', false],
                    ['False; counterexample x = 1, y = 2', false],
                ],
            ],
            [
                'name' => '[Board S5] Find all factors of 18 and 36, and compare how factor-partner pairing explains why 36 has an odd number of factors while 18 has an even number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '18: (1,18), (2,9), (3,6) → 6 factors (even). 36: (1,36), (2,18), (3,12), (4,9), (6,6) → 9 factors (odd, due to repeating pair (6,6)).',
                'options' => [
                    ['18 has 6 factors (no repeating pair); 36 has 9 factors (repeating pair (6, 6)).', true],
                    ['Both 18 and 36 have 6 factors.', false],
                    ['18 has 5 factors; 36 has 9 factors.', false],
                    ['18 has 6 factors; 36 has 8 factors.', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether 4n² + 1 is prime for n = 5 and n = 6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'n = 5: 4(25) + 1 = 101 (prime). n = 6: 4(36) + 1 = 145 = 5 × 29 (composite).',
                'options' => [
                    ['n = 5 gives 101 (prime); n = 6 gives 145 = 5 × 29 (composite)', true],
                    ['Both 101 and 145 are prime', false],
                    ['Both 101 and 145 are composite', false],
                    ['n = 5 gives 101 (composite); n = 6 gives 145 (prime)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Summarize the logical test for divisibility by a composite number m = p × q: when does “divisible by both p and q” imply “divisible by m”?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'It holds if and only if p and q are coprime (gcd(p, q) = 1), so that lcm(p, q) = p × q. E.g., (5, 12) works for 60, whereas (4, 6) fails for 24 and (2, 4) fails for 8.',
                'options' => [
                    ['Only when gcd(p, q) = 1 (coprime), so lcm(p, q) = p × q.', true],
                    ['Always, for every pair of factors p and q.', false],
                    ['Only when both p and q are even.', false],
                    ['Never, for any composite number.', false],
                ],
            ],
            [
                'name' => '[Board S5] Review the proof of Example 3 (p.3): why does the author say “if (ii) does not state how many repeating pairs exist, then (ii) does not by itself imply (i)”?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'If there were two repeating pairs (f, f) and (g, g), each would contribute 1 factor, giving 2 (even) factors instead of an odd count. One must additionally prove a number cannot have more than one repeating pair.',
                'options' => [
                    ['Because two repeating pairs would contribute 2 (even) factors; uniqueness must also be noted.', true],
                    ['Because prime numbers have two repeating pairs.', false],
                    ['Because distinct factor pairs add 1 factor each.', false],
                    ['Because square numbers have an even number of factors.', false],
                ],
            ],
            [
                'name' => '[Board S5] Classify the truth values of both P and Q for: (1) If x = y then x² = y², (2) If x = y then x³ = y³, (3) If a number is divisible by 60 then divisible by 5 and 12.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) P true, Q false. (2) Both true. (3) Both true.',
                'options' => [
                    ['(1) T, F; (2) T, T; (3) T, T', true],
                    ['(1) T, T; (2) T, T; (3) T, F', false],
                    ['(1) T, F; (2) T, F; (3) T, T', false],
                    ['(1) F, F; (2) T, T; (3) T, T', false],
                ],
            ],
            [
                'name' => '[Board S5] In the construction of a right triangle using the converse of Baudhāyana–Pythagoras (Example 5), explain why the length of XY equals c.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'ΔXYZ is constructed right-angled at Z with YZ = a and XZ = b. By the Baudhāyana–Pythagoras theorem, XY² = a² + b². Since ΔABC satisfies a² + b² = c², we get XY² = c², and since lengths are positive, XY = c.',
                'options' => [
                    ['XY² = a² + b² = c² ⇒ XY = c (lengths are positive).', true],
                    ['Because ΔABC was already known to be right-angled.', false],
                    ['Because XY is always equal to a + b.', false],
                    ['By ASA congruence before finding XY.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Sports Field Layout): A groundsman marks a triangular corner with ropes of lengths 6 m, 8 m, and 10 m to check if it is a right angle. Does it form a right angle, and which theorem justifies this?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '6² + 8² = 36 + 64 = 100 = 10². Yes, it forms a right angle, justified by the converse of the Baudhāyana–Pythagoras theorem.',
                'options' => [
                    ['Yes; justified by the converse of the Baudhāyana–Pythagoras theorem.', true],
                    ['No; 6² + 8² ≠ 10².', false],
                    ['Yes; justified by the area formula.', false],
                    ['Yes; justified by a counterexample.', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Logic in Daily Life): “If a student scores above 90%, then the student gets an A grade.” Its converse is: “If a student gets an A grade, then the student scored above 90%.” Suppose the school gives A grades starting at 85%. What is a counterexample to the converse?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'A student who scores 87% gets an A grade, yet did not score above 90%.',
                'options' => [
                    ['A student scoring 87% (gets A, not > 90%).', true],
                    ['A student scoring 95% (gets A, > 90%).', false],
                    ['A student scoring 70% (no A grade).', false],
                    ['A student scoring 92% (gets A).', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Prime Formula Check): A student tries 2ⁿ − 1 for prime values n = 2, 3, 5, 7 and gets 3, 7, 31, 127 (all prime). What happens at the very next prime n = 11?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2¹¹ − 1 = 2047 = 23 × 89, which is composite. This is the smallest prime counterexample to “If n is prime, then 2ⁿ − 1 is prime.”',
                'options' => [
                    ['2¹¹ − 1 = 2047 = 23 × 89 (composite, counterexample).', true],
                    ['2¹¹ − 1 = 2047 (prime).', false],
                    ['2¹¹ − 1 = 2049 (composite).', false],
                    ['2¹¹ − 1 = 1023 (composite).', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Propositions and their Converses, Board Set-5', $questionsData);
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
