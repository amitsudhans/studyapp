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

class Class9MathsChapter11AlgorithmsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 11: The World of Algorithms.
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
                'name' => '[Board S4] What is the value of 42 mod 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '42 = 8 × 5 + 2 ⇒ 42 mod 5 = 2.',
                'options' => [
                    ['2', true],
                    ['8', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 72 mod 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '72 = 9 × 8 + 0 ⇒ 72 mod 8 = 0.',
                'options' => [
                    ['0', true],
                    ['9', false],
                    ['8', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the first step when computing gcd(14, 35) with Euclid’s algorithm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since 14 < 35, Step 1 reverses them to gcd(35, 14).',
                'options' => [
                    ['Reverse the numbers to gcd(35, 14)', true],
                    ['Report 14 immediately', false],
                    ['Compute 14 + 35', false],
                    ['Set n = 0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the length of the list divisors(25)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(25) = [1, 5, 25], which has 3 elements.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] What does prime(13) return?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(13) = [1, 13] has exactly 2 elements, so prime(13) returns true.',
                'options' => [
                    ['True (prime)', true],
                    ['False (not prime)', false],
                    ['13', false],
                    ['[ ] (empty)', false],
                ],
            ],
            [
                'name' => '[Board S4] Which algorithm is faster for computing gcd(1000001, 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Āryabhaṭa’s division algorithm finishes in just 2 steps: gcd(2, 1) → gcd(1, 0) = 1.',
                'options' => [
                    ['Āryabhaṭa’s division algorithm (2 steps)', true],
                    ['Euclid’s subtraction algorithm (500,000 steps)', false],
                    ['Listing all divisors of both numbers', false],
                    ['Direct scan from 1 to min(m, n)', false],
                ],
            ],
            [
                'name' => '[Board S4] When adding two 5-digit numbers instead of two 3-digit numbers, explicit dot-counting requires about how many times as many dots (p.38)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p.38: 5-digit numbers generate 100 times as many dots as 3-digit numbers, but only 2 more columns.',
                'options' => [
                    ['100 times as many dots', true],
                    ['2 times as many dots', false],
                    ['10 times as many dots', false],
                    ['5/3 times as many dots', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is the Latin form of Al-Khwārizmī’s name (p.49)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Algoritmi → algorismus → algorism → algorithm.',
                'options' => [
                    ['Algoritmi', true],
                    ['Euclides', false],
                    ['Pythagoras', false],
                    ['Āryabhaṭīya', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is ALWAYS a member of the list divisors(n) for every positive integer n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both 1 and n always divide n.',
                'options' => [
                    ['Both 1 and n', true],
                    ['2', false],
                    ['0', false],
                    ['n − 1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of gcd(27, 45)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 mod 27 = 18; 27 mod 18 = 9; 18 mod 9 = 0 ⇒ gcd = 9.',
                'options' => [
                    ['9', true],
                    ['3', false],
                    ['27', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S4] If you have two numbers m = 100 and n = 200, how many iterations does the combined divisor scan run (Section 11.3.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'max(100, 200) = 200 iterations.',
                'options' => [
                    ['200', true],
                    ['300', false],
                    ['100', false],
                    ['20000', false],
                ],
            ],
            [
                'name' => '[Board S4] If you directly search for common divisors of m = 100 and n = 200, how many iterations are needed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'min(100, 200) = 100 iterations.',
                'options' => [
                    ['100', true],
                    ['200', false],
                    ['300', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the basic step assumed in the divisors(n) algorithm (p.41)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'We assume we can test whether a smaller number j divides a larger number n.',
                'options' => [
                    ['Checking whether j divides n', true],
                    ['Finding prime factorisation first', false],
                    ['Computing n mod 2 only', false],
                    ['Drawing n dots', false],
                ],
            ],
            [
                'name' => '[Board S4] In the column addition algorithm, when adding 9 + 9 + 1 (maximum possible column sum), what is written below and what is the carry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 + 9 + 1 = 19: write 9 and set carry = 1.',
                'options' => [
                    ['Write 9, carry = 1', true],
                    ['Write 8, carry = 1', false],
                    ['Write 9, carry = 2', false],
                    ['Write 1, carry = 9', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the output of primedivisors(24)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(24) = [1, 2, 3, 4, 6, 8, 12, 24]. Primes in this list: [2, 3].',
                'options' => [
                    ['[2, 3]', true],
                    ['[1, 2, 3]', false],
                    ['[2, 3, 4]', false],
                    ['[2, 3, 6]', false],
                ],
            ],
            [
                'name' => '[Board S4] In the prime factorisation method, if A = 2³ × 3¹ × 5² and B = 2² × 3² × 7¹, what is gcd(A, B)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common primes raised to min exponents: 2² × 3¹ = 4 × 3 = 12.',
                'options' => [
                    ['12 (2² × 3¹)', true],
                    ['24 (2³ × 3¹)', false],
                    ['6 (2¹ × 3¹)', false],
                    ['60 (2² × 3¹ × 5¹)', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of gcd(p, q) when p and q are two distinct prime numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The only common divisor of two distinct primes is 1.',
                'options' => [
                    ['1', true],
                    ['p × q', false],
                    ['min(p, q)', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of gcd(1, n) for any positive integer n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The only positive divisor of 1 is 1, so gcd(1, n) = 1.',
                'options' => [
                    ['1', true],
                    ['n', false],
                    ['0', false],
                    ['n − 1', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): A list in increasing order allows us to immediately read the maximum as the rightmost element. Reason (R): In an ascending list, every element is less than or equal to the element to its right.',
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
                'name' => '[Board S4] Assertion (A): We can compute lcm(m, n) by returning (m × n) / gcd(m, n). Reason (R): For any two positive integers m and n, gcd(m, n) × lcm(m, n) = m × n.',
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

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Compute gcd(98, 56) using Āryabhaṭa’s division algorithm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '98 mod 56 = 42; 56 mod 42 = 14; 42 mod 14 = 0 ⇒ gcd = 14.',
                'options' => [
                    ['14', true],
                    ['7', false],
                    ['28', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S4] Compute 100 mod 13 and 144 mod 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '100 = 7×13 + 9 ⇒ 9. 144 = 12×12 + 0 ⇒ 0.',
                'options' => [
                    ['9 and 0', true],
                    ['7 and 12', false],
                    ['9 and 12', false],
                    ['10 and 0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the list of common divisors of 16 and 24?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'divisors(16) = [1, 2, 4, 8, 16]; divisors(24) = [1, 2, 3, 4, 6, 8, 12, 24]; common = [1, 2, 4, 8].',
                'options' => [
                    ['[1, 2, 4, 8]', true],
                    ['[1, 2, 4, 6, 8]', false],
                    ['[1, 2, 4]', false],
                    ['[2, 4, 8]', false],
                ],
            ],
            [
                'name' => '[Board S4] In the addition algorithm, if you add 334 + 272, how long does dot-counting (1 dot/sec) vs column addition (15 sec/column) take (p.39)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '334 + 272 = 606 dots ≈ 10 minutes vs 3 columns × 15 sec = 45 seconds.',
                'options' => [
                    ['About 10 minutes vs about 45 seconds', true],
                    ['About 1 minute vs about 30 seconds', false],
                    ['About 1 hr 40 min vs about 1 minute', false],
                    ['About 5 minutes vs about 1 minute', false],
                ],
            ],
            [
                'name' => '[Board S4] Trace the “most-recent-common-divisor” algorithm on m = 9, n = 15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Starts at 1. Only k = 3 divides both 9 and 15 in 2..9. Final gcd = 3.',
                'options' => [
                    ['Updated only at k = 3; final gcd = 3', true],
                    ['Updated at k = 3, 5; final gcd = 5', false],
                    ['Never updated; final gcd = 1', false],
                    ['Updated at k = 3, 9; final gcd = 9', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Compute gcd(144, 60) using Āryabhaṭa’s division algorithm and list the intermediate remainders.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '144 mod 60 = 24; 60 mod 24 = 12; 24 mod 12 = 0 ⇒ gcd = 12.',
                'options' => [
                    ['Remainders: 24, 12, 0; gcd = 12', true],
                    ['Remainders: 24, 0; gcd = 24', false],
                    ['Remainders: 12, 0; gcd = 6', false],
                    ['Remainders: 36, 12, 0; gcd = 12', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the steps of the algorithm to find the largest number in a non-empty list L = [a₁, a₂, …, aₙ] (similar to most-recent-common-divisor).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Set max-so-far = a₁. For each subsequent element x in L: if x > max-so-far, update max-so-far to x. At the end, report max-so-far.',
                'options' => [
                    ['Start max = a₁; for each x in L, update max = x if x > max; report max.', true],
                    ['Start max = 0 and return the last element of L.', false],
                    ['Always return the first element a₁.', false],
                    ['Sum all elements and divide by n.', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain why the “long division” representation of Āryabhaṭa’s algorithm (p.49) is equivalent to the recursive step gcd(m, n) = gcd(n, m mod n).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each division computes the remainder r = m mod n. The next division divides the previous divisor n by that remainder r, continuing until the remainder is 0; the last non-zero divisor is the gcd.',
                'options' => [
                    ['Each step divides the previous divisor by the remainder until remainder 0; last non-zero divisor is gcd.', true],
                    ['It adds the quotient and remainder at each step.', false],
                    ['It multiplies the divisor by the dividend.', false],
                    ['It only works for powers of 10.', false],
                ],
            ],
            [
                'name' => '[Board S4] Compute lcm(12, 18) using the gcd algorithm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'gcd(18, 12) = gcd(12, 6) = gcd(6, 0) = 6. lcm(12, 18) = (12 × 18) / 6 = 36.',
                'options' => [
                    ['36', true],
                    ['24', false],
                    ['72', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] Execute the naive divisors(n) algorithm for n = 1, 2, 6, 11 and state which of them are prime.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'divisors(1)=[1] (not prime); divisors(2)=[1,2] (prime); divisors(6)=[1,2,3,6] (not prime); divisors(11)=[1,11] (prime).',
                'options' => [
                    ['2 and 11 are prime; 1 and 6 are not prime', true],
                    ['1, 2, and 11 are prime; 6 is not prime', false],
                    ['Only 11 is prime', false],
                    ['All four are prime', false],
                ],
            ],
            [
                'name' => '[Board S4] Using the prime factorisation representation from Ex Q5(i), how could you represent 180 = 2² × 3² × 5¹ as a list of pairs?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each pair stores (prime, exponent): [(2, 2), (3, 2), (5, 1)].',
                'options' => [
                    ['[(2, 2), (3, 2), (5, 1)]', true],
                    ['[2, 3, 5]', false],
                    ['[1, 180]', false],
                    ['[2, 2, 5]', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Execute the digit-by-digit addition algorithm on 6594 + 7829 and list every column’s digit sum, written digit, and carry.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Units: 4+9=13 (write 3, c=1). Tens: 9+2+1=12 (write 2, c=1). Hundreds: 5+8+1=14 (write 4, c=1). Thousands: 6+7+1=14 (write 4, c=1). Step 5: write leading 1. Result = 14423.',
                'options' => [
                    ['14423 (final carry = 1 written by Step 5)', true],
                    ['4423 (missing Step 5)', false],
                    ['14323', false],
                    ['13423', false],
                ],
            ],
            [
                'name' => '[Board S4] Compute gcd(391, 299) using Āryabhaṭa’s division algorithm.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '391 mod 299 = 92; 299 mod 92 = 23; 92 mod 23 = 0 ⇒ gcd = 23.',
                'options' => [
                    ['23', true],
                    ['17', false],
                    ['13', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain the 3 steps of refining the naive gcd algorithm (Section 11.3.1) and how each improvement changes work or memory.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Combine two divisor scans into one scan up to max(m, n) (saves m + n − max = min scans). (2) Directly compute common divisors up to min(m, n) (avoids storing two separate divisor lists and stops at smaller number). (3) Replace common-divisors list with single variable most-recent-common-divisor (eliminates list storage).',
                'options' => [
                    ['Combined scan to max(m,n) → Direct common divisors to min(m,n) → Single variable without lists', true],
                    ['It makes the algorithm output different answers at each step.', false],
                    ['It replaces division with dot-counting.', false],
                    ['It increases memory usage at every step.', false],
                ],
            ],
            [
                'name' => '[Board S4] For the statement “gcd(m, n) = gcd(n, m mod n)”, trace how it is applied to gcd(1071, 462).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1071 mod 462 = 147 (since 2×462 = 924). 462 mod 147 = 21 (since 3×147 = 441). 147 mod 21 = 0 ⇒ gcd = 21.',
                'options' => [
                    ['gcd(1071,462) → gcd(462,147) → gcd(147,21) → gcd(21,0) = 21', true],
                    ['gcd(1071,462) → gcd(462,147) → gcd(147,0) = 147', false],
                    ['gcd(1071,462) → gcd(462,21) → gcd(21,0) = 7', false],
                    ['gcd(1071,462) → gcd(462,42) → gcd(42,0) = 42', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Water Jars / Measurement): Two containers hold 180 L and 108 L of water. What is the largest capacity of a measuring vessel that can measure BOTH quantities an exact number of times?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'gcd(180, 108): 180 mod 108 = 72; 108 mod 72 = 36; 72 mod 36 = 0 ⇒ 36 L.',
                'options' => [
                    ['36 L', true],
                    ['18 L', false],
                    ['12 L', false],
                    ['54 L', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Sorting & Efficiency): A student searches for gcd(500, 1000) by checking every k from 1 to 1000. A classmate uses the improved direct scan up to min(500, 1000). How many checks does the classmate save?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '1000 − 500 = 500 checks saved (cuts the scan in half).',
                'options' => [
                    ['500 checks saved', true],
                    ['250 checks saved', false],
                    ['1000 checks saved', false],
                    ['0 checks saved', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Algorithmic Building Blocks): Look at the Chapter Summary (p.50). Which FOUR ingredients make up the algorithms studied in Chapter 11?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Basic executable steps, repetition (loops), conditional checks (if-then), and named variables/data structures (like lists) — together with correctness justification and efficiency analysis.',
                'options' => [
                    ['Basic steps, repetition, conditional checks, and named variables/data structures', true],
                    ['Only guessing and memorising', false],
                    ['Only protractors and compasses', false],
                    ['Only prime numbers and circles', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Algorithms, Board Set-4', $questionsData);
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
