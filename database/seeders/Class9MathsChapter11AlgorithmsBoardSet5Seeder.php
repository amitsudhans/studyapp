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

class Class9MathsChapter11AlgorithmsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 11: The World of Algorithms.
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
                'name' => '[Board S5] What does the term “algorismus” originally denote in medieval Europe (p.49)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It originally denoted an Indian method for numerical computation.',
                'options' => [
                    ['An Indian method for numerical computation', true],
                    ['A Roman numeral chart', false],
                    ['A geometric construction with compass', false],
                    ['A type of polygon', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 89 mod 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '89 = 9 × 9 + 8 ⇒ 89 mod 9 = 8.',
                'options' => [
                    ['8', true],
                    ['9', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of gcd(0, 19) using the stopping rule of Euclid’s algorithm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 1 reverses to gcd(19, 0); Step 2 reports 19.',
                'options' => [
                    ['19', true],
                    ['0', false],
                    ['1', false],
                    ['Undefined', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is the list divisors(16)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 = 2⁴ ⇒ divisors(16) = [1, 2, 4, 8, 16].',
                'options' => [
                    ['[1, 2, 4, 8, 16]', true],
                    ['[1, 2, 4, 8]', false],
                    ['[2, 4, 8, 16]', false],
                    ['[1, 2, 4, 6, 8, 16]', false],
                ],
            ],
            [
                'name' => '[Board S5] If we execute prime(n) for n = 9, what is returned?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(9) = [1, 3, 9] (length 3 ≠ 2), so prime(9) returns false (not prime).',
                'options' => [
                    ['False (not prime)', true],
                    ['True (prime)', false],
                    ['3', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of gcd(42, 56)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '56 mod 42 = 14; 42 mod 14 = 0 ⇒ gcd = 14.',
                'options' => [
                    ['14', true],
                    ['7', false],
                    ['21', false],
                    ['28', false],
                ],
            ],
            [
                'name' => '[Board S5] In the addition algorithm, if you add 33 + 27, how long does dot-counting (1 dot/sec) take (p.39)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '33 + 27 = 60 dots = 60 seconds = 1 minute.',
                'options' => [
                    ['1 minute', true],
                    ['10 minutes', false],
                    ['30 seconds', false],
                    ['45 seconds', false],
                ],
            ],
            [
                'name' => '[Board S5] In the algorithm “gcd(m, n) by prime factorisation”, what is the exponent of a common prime p in gcd(m, n)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Take the minimum of the exponents of p in m and in n.',
                'options' => [
                    ['The minimum of its two exponents', true],
                    ['The maximum of its two exponents', false],
                    ['The sum of its two exponents', false],
                    ['The product of its two exponents', false],
                ],
            ],
            [
                'name' => '[Board S5] Which step in the divisors(n) algorithm is an example of repetition (looping)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '“For each number j in the sequence 1, 2, 3, …, n” repeats the divisibility check.',
                'options' => [
                    ['For each j in 1, 2, 3, …, n', true],
                    ['Start with an empty list', false],
                    ['Assign a name to the list', false],
                    ['Report the answer', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 19 mod 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '19 = 4 × 4 + 3 ⇒ 19 mod 4 = 3.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['1', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of gcd(13, 17)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both 13 and 17 are distinct primes, so gcd(13, 17) = 1.',
                'options' => [
                    ['1', true],
                    ['13', false],
                    ['17', false],
                    ['221', false],
                ],
            ],
            [
                'name' => '[Board S5] How many elements are in primedivisors(36)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 = 2² × 3², so primedivisors(36) = [2, 3] (2 elements).',
                'options' => [
                    ['2 ([2, 3])', true],
                    ['3 ([1, 2, 3])', false],
                    ['4 ([2, 2, 3, 3])', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S5] In Āryabhaṭa’s division algorithm, when m is already a multiple of n (e.g., m = 60, n = 15), what is m mod n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 = 4 × 15 + 0 ⇒ m mod n = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['4', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following pairs of numbers are coprime (have gcd = 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 = 2³ and 15 = 3 × 5 share no common prime factor, so gcd(8, 15) = 1.',
                'options' => [
                    ['8 and 15', true],
                    ['12 and 18', false],
                    ['14 and 21', false],
                    ['15 and 25', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the lcm of two coprime numbers m and n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since gcd(m, n) = 1, lcm(m, n) = (m × n) / 1 = m × n.',
                'options' => [
                    ['m × n', true],
                    ['m + n', false],
                    ['1', false],
                    ['max(m, n)', false],
                ],
            ],
            [
                'name' => '[Board S5] Why is it useful to store intermediate results in named data structures like divisors-of-m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'To keep information organised and refer to it clearly in later steps of the algorithm.',
                'options' => [
                    ['To organise data and refer to it clearly in later steps', true],
                    ['To avoid performing any arithmetic', false],
                    ['To ensure the answer is always prime', false],
                    ['To make lists always empty', false],
                ],
            ],
            [
                'name' => '[Board S5] If you use the subtraction version of Euclid’s algorithm on gcd(100, 1), how many subtraction steps are needed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It subtracts 1 a hundred times: (100,1)→(99,1)→…→(1,1)→(1,0). About 100 steps!',
                'options' => [
                    ['100 steps', true],
                    ['1 step', false],
                    ['2 steps', false],
                    ['10 steps', false],
                ],
            ],
            [
                'name' => '[Board S5] For the same input gcd(100, 1), how many division steps does Āryabhaṭa’s division algorithm take?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 mod 1 = 0 ⇒ gcd(1, 0) = 1 in just 1 step!',
                'options' => [
                    ['1 step', true],
                    ['100 steps', false],
                    ['50 steps', false],
                    ['10 steps', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In Euclid’s subtraction algorithm, gcd(m, n) = gcd(n, m − n) holds for m ≥ n. Reason (R): Any number that divides both m and n also divides their difference m − n, and vice versa.',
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
                'name' => '[Board S5] Assertion (A): Data structures like sorted lists can make algorithms more efficient. Reason (R): Knowing a list is sorted in increasing order guarantees the largest element is at the right end.',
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
                'name' => '[Board S5] Compute gcd(72, 48) using Āryabhaṭa’s division algorithm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '72 mod 48 = 24; 48 mod 24 = 0 ⇒ gcd = 24.',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['16', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S5] Compute 65 mod 8 and 91 mod 13.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '65 = 8×8 + 1 ⇒ 1. 91 = 7×13 + 0 ⇒ 0.',
                'options' => [
                    ['1 and 0', true],
                    ['8 and 7', false],
                    ['1 and 13', false],
                    ['3 and 0', false],
                ],
            ],
            [
                'name' => '[Board S5] List the elements of divisors(28) in decreasing order (Ex Set 11.3 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '[28, 14, 7, 4, 2, 1].',
                'options' => [
                    ['[28, 14, 7, 4, 2, 1]', true],
                    ['[1, 2, 4, 7, 14, 28]', false],
                    ['[28, 14, 7, 2, 1]', false],
                    ['[28, 12, 7, 4, 2, 1]', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the output of primedivisors(60)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '60 = 2² × 3 × 5 ⇒ primedivisors(60) = [2, 3, 5].',
                'options' => [
                    ['[2, 3, 5]', true],
                    ['[1, 2, 3, 5]', false],
                    ['[2, 3, 4, 5]', false],
                    ['[2, 3, 5, 6]', false],
                ],
            ],
            [
                'name' => '[Board S5] Trace Euclid’s subtraction algorithm on gcd(20, 8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(20, 8) → (12, 8) → (8, 4) → (4, 4) → (4, 0) = 4.',
                'options' => [
                    ['(20,8) → (12,8) → (8,4) → (4,4) → (4,0) = 4', true],
                    ['(20,8) → (8,4) → (4,0) = 4', false],
                    ['(20,8) → (12,4) → (0,0) = 4', false],
                    ['(20,8) → (12,8) → (4,0) = 4', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Compute gcd(210, 140) using Āryabhaṭa’s division algorithm and verify with prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '210 mod 140 = 70; 140 mod 70 = 0 ⇒ gcd = 70. Prime check: 210 = 2×3×5×7, 140 = 2²×5×7 ⇒ 2×5×7 = 70.',
                'options' => [
                    ['70 (both methods agree)', true],
                    ['35 (both methods agree)', false],
                    ['140', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S5] Compute lcm(15, 25) using the gcd algorithm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'gcd(25, 15) = gcd(15, 10) = gcd(10, 5) = gcd(5, 0) = 5. lcm(15, 25) = (15 × 25) / 5 = 75.',
                'options' => [
                    ['75', true],
                    ['50', false],
                    ['125', false],
                    ['375', false],
                ],
            ],
            [
                'name' => '[Board S5] Given List 1 = [1, 3, 5, 7, 9] and List 2 = [2, 3, 5, 7, 11], find both the common elements and the elements in List 1 not in List 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Common: [3, 5, 7]. In List 1 not in List 2: [1, 9].',
                'options' => [
                    ['Common: [3, 5, 7]; Only in List 1: [1, 9]', true],
                    ['Common: [3, 5, 7]; Only in List 1: [2, 11]', false],
                    ['Common: [1, 3, 5, 7]; Only in List 1: [9]', false],
                    ['Common: [3, 5]; Only in List 1: [1, 7, 9]', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the maximum number of checks needed to find all divisor pairs of n = 100 (Ex Set 11.2 Q3i)? List all pairs.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Check j from 1 to √100 = 10. Pairs: (1,100), (2,50), (4,25), (5,20), (10,10).',
                'options' => [
                    ['10 checks; pairs (1,100), (2,50), (4,25), (5,20), (10,10)', true],
                    ['50 checks; 4 pairs', false],
                    ['100 checks; 5 pairs', false],
                    ['10 checks; 4 pairs (misses 10)', false],
                ],
            ],
            [
                'name' => '[Board S5] Trace the “most-recent-common-divisor” algorithm starting BACKWARDS from min(12, 18) = 12 down to 1 (Ex Set 11.3 Q2). At which k does it stop?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'k=12 (fails 18), k=11..7 (fail), k=6 divides both 12 and 18 → stops immediately and reports gcd = 6.',
                'options' => [
                    ['Stops at k = 6 and reports gcd = 6', true],
                    ['Continues down to k = 1', false],
                    ['Stops at k = 12', false],
                    ['Stops at k = 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Why must we test “sum is less than 10” and “sum is 10 or more” in the column addition algorithm?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If a step only handles “< 10” and “> 10”, the boundary case “sum = 10” is unhandled. Precise algorithms must cover every possible case without gaps.',
                'options' => [
                    ['To cover the boundary case sum = 10 without gaps (write 0, carry 1).', true],
                    ['Because two single digits can never sum to 10.', false],
                    ['Because 10 is written directly in a single column.', false],
                    ['Only for negative numbers.', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Execute the digit-by-digit addition algorithm on 8467 + 9584, showing each column’s digit sum, written digit, and carry.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Units: 7+4=11 (1, c=1). Tens: 6+8+1=15 (5, c=1). Hundreds: 4+5+1=10 (0, c=1). Thousands: 8+9+1=18 (8, c=1). Step 5: write leading 1. Result = 18051.',
                'options' => [
                    ['18051', true],
                    ['8051', false],
                    ['18041', false],
                    ['17951', false],
                ],
            ],
            [
                'name' => '[Board S5] Compute gcd(630, 294) using Āryabhaṭa’s division algorithm and verify with prime factorisation.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '630 mod 294 = 42 (since 2×294 = 588). 294 mod 42 = 0 (since 7×42 = 294) ⇒ gcd = 42. Prime check: 630 = 2×3²×5×7, 294 = 2×3×7² ⇒ 2×3×7 = 42.',
                'options' => [
                    ['gcd = 42 (both methods agree)', true],
                    ['gcd = 21', false],
                    ['gcd = 84', false],
                    ['gcd = 14', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare the running effort of (A) checking j = 1..min(m, n) vs (B) Euclid’s subtraction gcd(n, m − n) vs (C) Āryabhaṭa’s division gcd(n, m mod n) on gcd(100001, 2).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(A) 2 checks only because min = 2! (B) ~50,000 subtraction steps. (C) 2 division steps: gcd(2, 1) → gcd(1, 0) = 1.',
                'options' => [
                    ['(A) 2 checks; (B) ~50,000 subtractions; (C) 2 divisions — all give 1', true],
                    ['(A) 100,001 checks; (B) 2 subtractions; (C) 50,000 divisions', false],
                    ['All three take 50,000 steps', false],
                    ['All three take 2 steps', false],
                ],
            ],
            [
                'name' => '[Board S5] Write a complete step-by-step algorithm to check if two positive integers m and n are coprime.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Step 1: Compute g = gcd(m, n) using Āryabhaṭa’s division algorithm. Step 2: If g = 1, report “coprime”; otherwise report “not coprime”.',
                'options' => [
                    ['Compute g = gcd(m, n); if g = 1 report coprime, else not coprime.', true],
                    ['Check if m + n is odd.', false],
                    ['Check if m and n are both even.', false],
                    ['Compute g = gcd(m, n); if g > 1 report coprime.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Equal Book Bundles): A librarian has 120 maths books and 168 science books to pack into equal-sized bundles with no books left over, each bundle containing only one subject. What is the largest possible bundle size?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'gcd(168, 120): 168 mod 120 = 48; 120 mod 48 = 24; 48 mod 24 = 0 ⇒ 24 books per bundle.',
                'options' => [
                    ['24 books per bundle', true],
                    ['12 books per bundle', false],
                    ['48 books per bundle', false],
                    ['8 books per bundle', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Checking Primality of 29): A computer executes prime(29) using divisors(29) and also checks only up to √29 ≈ 5.39. What are the divisors found by checking 1..5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Only 1 divides 29 in 1..5, giving the single pair (1, 29). So divisors(29) = [1, 29], confirming 29 is prime.',
                'options' => [
                    ['Only pair (1, 29) → 29 is prime', true],
                    ['Pairs (1, 29) and (3, 9) → not prime', false],
                    ['Pairs (1, 29) and (2, 14) → not prime', false],
                    ['No divisors at all', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Algorithm Design Checklist): Before running an algorithm on a large input like gcd(2587392, 157656), why is Āryabhaṭa’s division algorithm preferred over listing all divisors?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Listing all divisors up to 157,656+ takes hundreds of thousands of checks and large lists, while Āryabhaṭa’s division algorithm finds gcd = 24 in just 7 division steps!',
                'options' => [
                    ['It takes only 7 division steps (proportional to digits) instead of hundreds of thousands of checks.', true],
                    ['Listing divisors gives the wrong gcd for large numbers.', false],
                    ['Division works only for 7-digit numbers.', false],
                    ['Listing divisors is actually faster.', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Algorithms, Board Set-5', $questionsData);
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
