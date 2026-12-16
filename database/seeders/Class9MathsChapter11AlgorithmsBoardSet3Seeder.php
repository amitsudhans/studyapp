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

class Class9MathsChapter11AlgorithmsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 11: The World of Algorithms.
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
                'name' => '[Board S3] What is the value of 50 mod 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 = 7 × 7 + 1 ⇒ 50 mod 7 = 1.',
                'options' => [
                    ['1', true],
                    ['7', false],
                    ['0', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 100 mod 25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 divides 100 evenly (100 = 4 × 25 + 0), so 100 mod 25 = 0.',
                'options' => [
                    ['0', true],
                    ['4', false],
                    ['25', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] If m = 48 and n = 12, what does Āryabhaṭa’s division algorithm return after 1 step?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '48 mod 12 = 0 ⇒ gcd(12, 0) = 12.',
                'options' => [
                    ['12', true],
                    ['0', false],
                    ['4', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S3] In the chapter’s notation, what is the length of the list divisors(7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 is prime, so divisors(7) = [1, 7], which has length 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S3] In which city was the “House of Wisdom” where Al-Khwārizmī worked (p.49)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Baghdad.',
                'options' => [
                    ['Baghdad', true],
                    ['Alexandria', false],
                    ['Athens', false],
                    ['Rome', false],
                ],
            ],
            [
                'name' => '[Board S3] In the first algorithm for gcd(m, n), what is the list obtained for m = 12 and n = 18?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(12) = [1, 2, 3, 4, 6, 12]; divisors(18) = [1, 2, 3, 6, 9, 18]; common-divisors = [1, 2, 3, 6].',
                'options' => [
                    ['[1, 2, 3, 6]', true],
                    ['[1, 2, 3, 4, 6]', false],
                    ['[2, 3, 6]', false],
                    ['[1, 3, 6, 9]', false],
                ],
            ],
            [
                'name' => '[Board S3] In the “most-recent-common-divisor” algorithm, what is the initial value of most-recent-common-divisor (p.45)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since 1 divides every pair of positive integers, it starts at 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['min(m, n)', false],
                    ['max(m, n)', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the main advantage of removing the list common-divisors and keeping only most-recent-common-divisor?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'We save memory/space because earlier smaller common divisors are no longer needed once a larger one is found.',
                'options' => [
                    ['We do not need to store earlier useless common divisors (saves memory).', true],
                    ['It always finishes in 1 step.', false],
                    ['It computes the lcm simultaneously.', false],
                    ['It works without checking divisibility.', false],
                ],
            ],
            [
                'name' => '[Board S3] In the addition algorithm, if the sum of a column is 10, note that the textbook mentions “less than 10” and “more than 10” (a tiny edge case!). What SHOULD happen when the sum is equal to 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Write the units digit 0 and set carry = 1 (the condition should say “10 or more”).',
                'options' => [
                    ['Write 0 and set carry to 1', true],
                    ['Write 10 and set carry to 0', false],
                    ['Write 1 and set carry to 0', false],
                    ['Skip the column', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is TRUE about the “repetition” property of algorithms (Chapter Summary)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An algorithm may execute the same step repeatedly, e.g., checking each j in 1, 2, …, n.',
                'options' => [
                    ['The same step may be executed repeatedly for a sequence of values.', true],
                    ['Every step can only be executed once.', false],
                    ['Repetition is forbidden in mathematics.', false],
                    ['Repetition means guessing randomly.', false],
                ],
            ],
            [
                'name' => '[Board S3] In Euclid’s subtraction algorithm, if gcd(m, n) reaches gcd(17, 0), what is the answer?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When n = 0, report m = 17.',
                'options' => [
                    ['17', true],
                    ['0', false],
                    ['1', false],
                    ['34', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of gcd(99, 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '99 is odd, so gcd(99, 2) = 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['99', false],
                    ['49', false],
                ],
            ],
            [
                'name' => '[Board S3] In the algorithm to find divisors of n, how many times is the divisibility check performed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Once for each j in 1, 2, …, n — so n times.',
                'options' => [
                    ['n times', true],
                    ['n/2 times', false],
                    ['1 time', false],
                    ['2 times', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the output of primedivisors(12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(12) = [1, 2, 3, 4, 6, 12]. Keeping only primes gives [2, 3].',
                'options' => [
                    ['[2, 3]', true],
                    ['[1, 2, 3]', false],
                    ['[2, 3, 4]', false],
                    ['[2, 3, 6]', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is a valid reason why an algorithm’s output must be checked/justified?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'We must prove it always gives the correct answer for every valid input in the problem class.',
                'options' => [
                    ['To guarantee it produces the correct result for all valid inputs', true],
                    ['Because computers cannot add numbers', false],
                    ['To make the algorithm longer', false],
                    ['To avoid using variables', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of gcd(36, 48)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '48 mod 36 = 12; 36 mod 12 = 0 ⇒ gcd = 12.',
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['18', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S3] In the division algorithm, gcd(m, n) = gcd(n, m mod n) requires m ≥ n. What is the relationship between m mod n and n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A remainder when dividing by n always satisfies 0 ≤ (m mod n) < n.',
                'options' => [
                    ['0 ≤ m mod n < n', true],
                    ['m mod n > n', false],
                    ['m mod n = m', false],
                    ['m mod n ≥ n', false],
                ],
            ],
            [
                'name' => '[Board S3] For 287 + 615, what is the carry entering the hundreds column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Units: 7+5=12 (write 2, carry 1). Tens: 8+1+1=10 (write 0, carry 1). So carry entering hundreds is 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): In Āryabhaṭa’s division algorithm, every step strictly decreases the second number n until it reaches 0. Reason (R): The remainder m mod n is always strictly less than n.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (guaranteeing termination).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 1 is returned by prime(1). Reason (R): A prime number has exactly two distinct divisors, 1 and itself.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (divisors(1) = [1] has length 1, not 2, so 1 is NOT prime). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Compute gcd(84, 30) using Āryabhaṭa’s division algorithm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '84 mod 30 = 24; 30 mod 24 = 6; 24 mod 6 = 0 ⇒ gcd = 6.',
                'options' => [
                    ['6', true],
                    ['12', false],
                    ['3', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S3] List all divisors of 20 and state what prime(20) returns.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'divisors(20) = [1, 2, 4, 5, 10, 20] (length 6 ≠ 2), so prime(20) returns false (not prime).',
                'options' => [
                    ['[1, 2, 4, 5, 10, 20]; not prime', true],
                    ['[1, 2, 4, 5, 10, 20]; prime', false],
                    ['[2, 4, 5, 10]; not prime', false],
                    ['[1, 2, 5, 10, 20]; not prime', false],
                ],
            ],
            [
                'name' => '[Board S3] How many checks does combining the divisor scans for m = 40 and n = 100 save compared to separate scans (Section 11.3.1)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Separate scans: m + n = 140 checks. Combined scan: max(40, 100) = 100 checks. Saves 40 checks.',
                'options' => [
                    ['Saves 40 checks (140 down to 100)', true],
                    ['Saves 60 checks', false],
                    ['Saves 100 checks', false],
                    ['Saves 0 checks', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 37 mod 8 and 45 mod 9?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '37 = 4×8 + 5 ⇒ 5. 45 = 5×9 + 0 ⇒ 0.',
                'options' => [
                    ['5 and 0', true],
                    ['4 and 5', false],
                    ['5 and 9', false],
                    ['3 and 0', false],
                ],
            ],
            [
                'name' => '[Board S3] Trace Euclid’s subtraction algorithm on gcd(15, 6).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(15, 6) → (9, 6) → (6, 3) → (3, 3) → (3, 0) = 3.',
                'options' => [
                    ['(15,6) → (9,6) → (6,3) → (3,3) → (3,0) = 3', true],
                    ['(15,6) → (6,3) → (3,0) = 3', false],
                    ['(15,6) → (9,6) → (3,0) = 3', false],
                    ['(15,6) → (9,3) → (0,0) = 3', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Compute gcd(120, 45) using both the “direct common divisors to min(m, n)” method and Āryabhaṭa’s division method.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Division: 120 mod 45 = 30; 45 mod 30 = 15; 30 mod 15 = 0 ⇒ gcd = 15. Direct scan checks j = 1..45 and finds common divisors [1, 3, 5, 15].',
                'options' => [
                    ['gcd = 15 (division: 3 steps; direct scan: 45 checks)', true],
                    ['gcd = 15 (division: 45 steps; direct scan: 3 checks)', false],
                    ['gcd = 5 (division: 3 steps)', false],
                    ['gcd = 30 (division: 2 steps)', false],
                ],
            ],
            [
                'name' => '[Board S3] If List 1 = [2, 4, 6, 8, 10] and List 2 = [3, 6, 9, 12], what does the algorithm in Ex Set 11.2 Q1(i) return (elements in List 1 not in List 2)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Only 6 appears in List 2. Removing 6 from List 1 leaves [2, 4, 8, 10].',
                'options' => [
                    ['[2, 4, 8, 10]', true],
                    ['[3, 9, 12]', false],
                    ['[6]', false],
                    ['[2, 3, 4, 6, 8, 9, 10, 12]', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the same lists List 1 = [2, 4, 6, 8, 10] and List 2 = [3, 6, 9, 12], what does Ex Set 11.2 Q1(ii) return (elements in List 2 not in List 1)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Only 6 appears in List 1. Remaining elements of List 2 are [3, 9, 12].',
                'options' => [
                    ['[3, 9, 12]', true],
                    ['[2, 4, 8, 10]', false],
                    ['[6]', false],
                    ['[ ] (empty)', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain why checking j from 1 to √n finds all divisor pairs of n (Ex Set 11.2 Q3i). Illustrate with n = 36.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'For n = 36, √36 = 6. Pairs found by checking 1..6: (1,36), (2,18), (3,12), (4,9), (6,6). No new pairs exist beyond 6 because the partner would be < 6.',
                'options' => [
                    ['Checking 1..6 gives all pairs: (1,36), (2,18), (3,12), (4,9), (6,6).', true],
                    ['Checking 1..18 is the minimum required.', false],
                    ['Checking 1..5 is enough (misses 6).', false],
                    ['Divisors never come in pairs.', false],
                ],
            ],
            [
                'name' => '[Board S3] Compute lcm(18, 24) using the gcd algorithm from Chapter 11.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'gcd(24, 18) → gcd(18, 6) → gcd(6, 0) = 6. lcm(18, 24) = (18 × 24) / 6 = 72.',
                'options' => [
                    ['72', true],
                    ['48', false],
                    ['36', false],
                    ['144', false],
                ],
            ],
            [
                'name' => '[Board S3] Verify that gcd(1001, 2) = 1 takes 500 subtraction steps in Euclid’s subtraction algorithm, but only 2 steps in Āryabhaṭa’s division algorithm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Here 1001 = 2(500) + 1. Subtraction reduces 1001 by 2 five hundred times to reach (1, 2). Division: gcd(1001, 2) → gcd(2, 1) → gcd(1, 0) = 1 (2 steps).',
                'options' => [
                    ['Subtraction: 500+ reductions; Division: gcd(2,1) → gcd(1,0) (2 steps).', true],
                    ['Both take 500 steps.', false],
                    ['Both take 2 steps.', false],
                    ['Division takes 500 steps; subtraction takes 2 steps.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Execute the digit-by-digit addition algorithm on 4875 + 3648 (Ex Set 11.1 Q1) and list the sum and carry for each column from right to left.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Units: 5+8=13 (write 3, carry 1). Tens: 7+4+1=12 (write 2, carry 1). Hundreds: 8+6+1=15 (write 5, carry 1). Thousands: 4+3+1=8 (write 8, carry 0). Result = 8523.',
                'options' => [
                    ['8523 (carries: 1, 1, 1, 0)', true],
                    ['8523 (carries: 0, 1, 1, 1)', false],
                    ['8423 (carries: 1, 1, 0, 0)', false],
                    ['7523 (carries: 1, 1, 1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find gcd(270, 192) using Āryabhaṭa’s division algorithm and verify with prime factorisation.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '270 mod 192 = 78; 192 mod 78 = 36; 78 mod 36 = 6; 36 mod 6 = 0 ⇒ gcd = 6. Prime check: 270 = 2×3³×5, 192 = 2⁶×3 ⇒ 2¹×3¹ = 6.',
                'options' => [
                    ['gcd = 6 (both methods agree)', true],
                    ['gcd = 12 (both methods agree)', false],
                    ['gcd = 18', false],
                    ['gcd = 3', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare the four numbers in End-of-Chapter Ex Q1: gcd(375, 825), gcd(51000, 81000), gcd(1789287, 237656), gcd(2587392, 157656).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Exact values: (i) 75, (ii) 3000, (iii) 1, (iv) 24.',
                'options' => [
                    ['75, 3000, 1, 24', true],
                    ['75, 9000, 1, 24', false],
                    ['25, 3000, 3, 24', false],
                    ['75, 3000, 1, 12', false],
                ],
            ],
            [
                'name' => '[Board S3] Justify why adding two numbers digit by digit from right to left works using place-value grouping (Think and Reflect, p.39).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Each number is grouped into units (10⁰), tens (10¹), hundreds (10²), etc. Adding each group separately preserves total count; whenever a group reaches 10 or more, 10 units of that place equal 1 unit of the next higher place (carrying).',
                'options' => [
                    ['Grouping by place value and carrying 10 units of one place as 1 unit of the next preserves total sum.', true],
                    ['It works because addition ignores place value.', false],
                    ['It works only for 3-digit numbers.', false],
                    ['It is only an approximation.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Tile Cutting): A school wants to cut square tiles of the largest possible equal side to cover a rectangular floor of 84 cm × 60 cm with no cutting waste. Using Āryabhaṭa’s division algorithm, find the side length of the largest square tile.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'gcd(84, 60) → 84 mod 60 = 24 → gcd(60, 24) → 60 mod 24 = 12 → gcd(24, 12) → 0 ⇒ 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['24 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Adding Numbers of Different Lengths): A computer executes the chapter’s addition algorithm on 45678 + 345. If the shorter number is padded with leading zeros as 00345, what is the sum?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '45678 + 00345 = 46023.',
                'options' => [
                    ['46023', true],
                    ['45923', false],
                    ['45913', false],
                    ['80178', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Prime Divisor Filter): A cryptography student runs primedivisors(n) on n = 42. Which list of prime divisors is returned?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'divisors(42) = [1, 2, 3, 6, 7, 14, 21, 42]. Filtering primes gives [2, 3, 7].',
                'options' => [
                    ['[2, 3, 7]', true],
                    ['[1, 2, 3, 7]', false],
                    ['[2, 3, 6, 7]', false],
                    ['[2, 7]', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Algorithms, Board Set-3', $questionsData);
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
