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

class Class9MathsChapter11AlgorithmsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 11: The World of Algorithms.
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
                'name' => '[Board S1] What is an algorithm (Section 11.1.1 & Chapter Summary)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An algorithm is a precise, well-defined, step-by-step systematic procedure to solve a problem.',
                'options' => [
                    ['A well-defined, step-by-step systematic procedure to solve a problem', true],
                    ['A rough guess at the answer', false],
                    ['A type of graph', false],
                    ['A number with exactly two factors', false],
                ],
            ],
            [
                'name' => '[Board S1] From whose name does the word “algorithm” etymologically originate (A Pinch of History, p.49)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From Al-Khwārizmī (Latin form: Algoritmi), whose treatise spread Indian numerals and arithmetic procedures to Europe.',
                'options' => [
                    ['Al-Khwārizmī (Algoritmi)', true],
                    ['Euclid', false],
                    ['Pythagoras', false],
                    ['Euler', false],
                ],
            ],
            [
                'name' => '[Board S1] In the digit-by-digit addition algorithm (p.37), in which direction are the digits aligned and added?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Digits are aligned and added from right to left (units, tens, hundreds, …).',
                'options' => [
                    ['Right to left', true],
                    ['Left to right', false],
                    ['Random order', false],
                    ['Middle outwards', false],
                ],
            ],
            [
                'name' => '[Board S1] When moving from adding 3-digit numbers to adding 4-digit numbers, how does the work increase for explicit dot-counting vs the column addition algorithm (p.38)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Dot-counting requires about 10 times as many dots, while column addition needs only 1 more column.',
                'options' => [
                    ['10 times more dots vs only 1 more column', true],
                    ['1 more dot vs 10 more columns', false],
                    ['2 times more dots vs 2 more columns', false],
                    ['100 times more dots vs 10 more columns', false],
                ],
            ],
            [
                'name' => '[Board S1] In Step 3 of the addition algorithm (adding two single digits and the current carry), what is the MAXIMUM possible sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 + 9 + 1 = 19, so the carry can never exceed 1.',
                'options' => [
                    ['19 (so carry is at most 1)', true],
                    ['18 (so carry is at most 1)', false],
                    ['20 (so carry can be 2)', false],
                    ['27 (so carry can be 2)', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the process of running through an algorithm step by step called (p.40)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Running through an algorithm step by step is called executing the algorithm.',
                'options' => [
                    ['Executing the algorithm', true],
                    ['Factorising the algorithm', false],
                    ['Reversing the algorithm', false],
                    ['Sorting the algorithm', false],
                ],
            ],
            [
                'name' => '[Board S1] In the chapter’s notation, how is a list of values (like the divisors of a number) denoted (p.40)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Square brackets are used to denote a list, e.g., [1, 4, 9, 16].',
                'options' => [
                    ['Square brackets [ ]', true],
                    ['Angle brackets < >', false],
                    ['Double quotes " "', false],
                    ['Vertical bars | |', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is an example of a data structure introduced in Section 11.3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A list (such as an ascending list of divisors) is an example of a data structure.',
                'options' => [
                    ['A list', true],
                    ['A protractor', false],
                    ['A carry digit', false],
                    ['A quotient', false],
                ],
            ],
            [
                'name' => '[Board S1] When we compute divisors(n) by checking j = 1, 2, 3, …, n in order, how is the resulting list arranged?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because we test j systematically from 1 to n, the list is automatically in increasing (ascending) order.',
                'options' => [
                    ['In increasing (ascending) order', true],
                    ['In decreasing (descending) order', false],
                    ['In random order', false],
                    ['Primes first, then composites', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the list divisors(18) computed in Section 11.2.1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'divisors(18) = [1, 2, 3, 6, 9, 18].',
                'options' => [
                    ['[1, 2, 3, 6, 9, 18]', true],
                    ['[1, 2, 3, 6, 12, 18]', false],
                    ['[1, 3, 6, 9, 18]', false],
                    ['[2, 3, 6, 9, 18]', false],
                ],
            ],
            [
                'name' => '[Board S1] In the first algorithm for gcd(m, n), after building common-divisors in increasing order, which element is reported as gcd(m, n)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since common-divisors is in increasing order, the rightmost (last) element is the greatest common divisor.',
                'options' => [
                    ['The rightmost (last) element', true],
                    ['The leftmost (first) element', false],
                    ['The middle element', false],
                    ['The sum of all elements', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of gcd(375, 825) (p.41, p.43, p.47)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common divisors of 375 and 825 are [1, 3, 5, 15, 25, 75], so gcd = 75.',
                'options' => [
                    ['75', true],
                    ['25', false],
                    ['125', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S1] In Section 11.3.1, combining the scans for divisors of m and n reduces the number of checks from m + n to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Checking j from 1 to max(m, n) checks both m and n in one scan.',
                'options' => [
                    ['max(m, n)', true],
                    ['min(m, n)', false],
                    ['m × n', false],
                    ['m − n', false],
                ],
            ],
            [
                'name' => '[Board S1] When directly computing common divisors of m and n, we only need to check integers from 1 up to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A common divisor cannot exceed the smaller number, so we check up to min(m, n).',
                'options' => [
                    ['min(m, n)', true],
                    ['max(m, n)', false],
                    ['m + n', false],
                    ['m × n', false],
                ],
            ],
            [
                'name' => '[Board S1] What does the notation “17 mod 5” equal (Section 11.3.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '17 = 3 × 5 + 2, so the remainder 17 mod 5 = 2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['5', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the stopping condition in both Euclid’s subtraction algorithm and Āryabhaṭa’s division algorithm for gcd(m, n)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If n = 0, report the answer as m.',
                'options' => [
                    ['If n = 0, report m', true],
                    ['If n = 1, report 1', false],
                    ['If m = 0, report 0', false],
                    ['If m = n, report 0', false],
                ],
            ],
            [
                'name' => '[Board S1] In Euclid’s subtraction algorithm, if m ≥ n, gcd(m, n) is reduced to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'gcd(m, n) = gcd(n, m − n).',
                'options' => [
                    ['gcd(n, m − n)', true],
                    ['gcd(m, m + n)', false],
                    ['gcd(n, m × n)', false],
                    ['gcd(m − n, m + n)', false],
                ],
            ],
            [
                'name' => '[Board S1] How does the number of reduction steps scale in Āryabhaṭa’s division algorithm (p.49)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The number of reductions is proportional to the number of digits in m and n (much faster than Euclid’s subtraction version).',
                'options' => [
                    ['Proportional to the number of digits in m and n', true],
                    ['Proportional to the value of m + n', false],
                    ['Proportional to m × n', false],
                    ['Always exactly 1 step', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): For gcd(99, 2), Āryabhaṭa’s division algorithm takes only 2 reduction steps. Reason (R): Replacing repeated subtraction with m mod n immediately reduces gcd(99, 2) to gcd(2, 1) and then gcd(1, 0).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (p.48).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The list common-divisors of any two positive integers m and n can be empty. Reason (R): 1 divides every positive integer.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (common-divisors always contains at least 1). R is true (p.42).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] In the addition algorithm (p.38), why is Step 5 (“If the value of carry is 1, write 1 to the left of the bottom row”) essential? Give one example where omitting it fails.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Without Step 5, sums whose digits add to 10 or more in the leftmost column lose the leading 1. Example: 473 + 695 would give 168 instead of 1168 (while 123 + 234 still works because final carry is 0).',
                'options' => [
                    ['Without Step 5, leading carry is dropped (e.g., 473 + 695 gives 168 instead of 1168).', true],
                    ['Without Step 5, the units digit is dropped.', false],
                    ['Step 5 is only needed for subtraction.', false],
                    ['Omitting Step 5 never changes the answer.', false],
                ],
            ],
            [
                'name' => '[Board S1] Compute 33 mod 7 and 99 mod 2 (Section 11.3.4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '33 = 4×7 + 5 ⇒ 33 mod 7 = 5. 99 = 49×2 + 1 ⇒ 99 mod 2 = 1.',
                'options' => [
                    ['5 and 1', true],
                    ['4 and 49', false],
                    ['5 and 0', false],
                    ['6 and 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Trace the “most-recent-common-divisor” algorithm (p.45) to find gcd(6, 12). What is the final value?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Starts at 1. Updates to 2 (k=2), 3 (k=3), stays 3 (k=4, 5), updates to 6 (k=6). Final gcd = 6.',
                'options' => [
                    ['6 (updated at k = 2, 3, 6)', true],
                    ['3 (updated at k = 2, 3)', false],
                    ['12', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S1] If we list divisors of n in reverse order from n down to 1 (Ex Set 11.3 Q1), how is the list arranged and which element of common-divisors is the gcd?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The list is in decreasing order, so the gcd is the FIRST (leftmost) common divisor found.',
                'options' => [
                    ['Decreasing order; gcd is the first (leftmost) common divisor', true],
                    ['Increasing order; gcd is the last element', false],
                    ['Decreasing order; gcd is the last element', false],
                    ['Increasing order; gcd is the first element', false],
                ],
            ],
            [
                'name' => '[Board S1] How many numbers do we need to check to find all divisors of n if we list divisors in pairs (Ex Set 11.2 Q3i)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'In every divisor pair (a, b) with a·b = n, at least one of a or b is ≤ √n. So we only need to check from 1 up to √n.',
                'options' => [
                    ['Only from 1 up to √n', true],
                    ['From 1 up to n/2', false],
                    ['From 1 up to n', false],
                    ['From 1 up to n − 1', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Compute gcd(60, 16) using Āryabhaṭa’s division algorithm (p.49) and list the intermediate gcd pairs.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'gcd(60, 16) → 60 mod 16 = 12 → gcd(16, 12) → 16 mod 12 = 4 → gcd(12, 4) → 12 mod 4 = 0 → gcd(4, 0) = 4.',
                'options' => [
                    ['gcd(60,16) → gcd(16,12) → gcd(12,4) → gcd(4,0) = 4', true],
                    ['gcd(60,16) → gcd(16,14) → gcd(14,2) = 2', false],
                    ['gcd(60,16) → gcd(16,8) → gcd(8,0) = 8', false],
                    ['gcd(60,16) → gcd(16,12) → gcd(12,0) = 12', false],
                ],
            ],
            [
                'name' => '[Board S1] Compute gcd(51000, 81000) using Āryabhaṭa’s division algorithm (End-of-Chapter Ex Q1ii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'gcd(81000, 51000) → gcd(51000, 30000) → gcd(30000, 21000) → gcd(21000, 9000) → gcd(9000, 3000) → gcd(3000, 0) = 3000.',
                'options' => [
                    ['3000', true],
                    ['1000', false],
                    ['9000', false],
                    ['27000', false],
                ],
            ],
            [
                'name' => '[Board S1] How would the “most-recent-common-divisor” algorithm benefit if we scanned backwards from min(m, n) down to 1 (Ex Set 11.3 Q2)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The very FIRST number that divides both m and n is guaranteed to be the largest (the gcd), so the algorithm can stop immediately without scanning further.',
                'options' => [
                    ['It can stop immediately at the first common divisor found (which is the gcd).', true],
                    ['It would have to scan all numbers anyway.', false],
                    ['It would return 1 every time.', false],
                    ['It would compute the lcm instead of the gcd.', false],
                ],
            ],
            [
                'name' => '[Board S1] Explain how to write an algorithm prime(n) using the divisors(n) algorithm (End-of-Chapter Ex Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Compute d = divisors(n). If the list d has exactly two elements (i.e., [1, n]), report “prime”; otherwise report “not prime”.',
                'options' => [
                    ['Compute divisors(n); report prime if the list has exactly 2 elements ([1, n]).', true],
                    ['Compute divisors(n); report prime if the list has an odd number of elements.', false],
                    ['Compute divisors(n); report prime if n is odd.', false],
                    ['Compute divisors(n); report prime if the list is empty.', false],
                ],
            ],
            [
                'name' => '[Board S1] What happens in the chapter’s addition algorithm (Ex Set 11.1 Q2) if you add a 5-digit number to a 3-digit number?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'After the 3 rightmost columns, the shorter number runs out of digits. We must treat the missing leading digits as 0 (padding on the left with zeros) so the algorithm adds remaining digits + carry.',
                'options' => [
                    ['Missing leading digits of the shorter number must be treated as 0.', true],
                    ['Missing digits must be placed on the right of the shorter number.', false],
                    ['Step 3 automatically drops the extra 2 digits.', false],
                    ['Addition cannot work for numbers of different lengths.', false],
                ],
            ],
            [
                'name' => '[Board S1] How do you compute lcm(m, n) using the gcd algorithm (Ex Set 11.2 Q2)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since lcm(m, n) × gcd(m, n) = m × n, compute g = gcd(m, n) and return (m × n) / g (or find the first common multiple starting from max(m, n)).',
                'options' => [
                    ['Compute g = gcd(m, n) and return (m × n) / g', true],
                    ['Return gcd(m, n) + m + n', false],
                    ['Return (m + n) / gcd(m, n)', false],
                    ['Return max(m, n) × min(m, n)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Compute gcd(375, 825) using Euclid’s subtraction algorithm (p.47) and count how many subtraction reductions occur.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(825,375)→(450,375)→(375,75)→(300,75)→(225,75)→(150,75)→(75,75)→(75,0). Exactly 7 subtraction reductions, giving gcd = 75.',
                'options' => [
                    ['7 reduction steps; gcd = 75', true],
                    ['2 reduction steps; gcd = 75', false],
                    ['5 reduction steps; gcd = 75', false],
                    ['7 reduction steps; gcd = 25', false],
                ],
            ],
            [
                'name' => '[Board S1] Compute gcd(2587392, 157656) using Āryabhaṭa’s division algorithm (End-of-Chapter Ex Q1iv).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'gcd(2587392, 157656) → (157656, 64896) → (64896, 27864) → (27864, 9168) → (9168, 360) → (360, 168) → (168, 24) → (24, 0) = 24.',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['168', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S1] Prove that for m ≥ n, a positive integer d divides both m and n if and only if d divides both n and m − n (justification of Euclid’s algorithm, p.46).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(⇒) If m = ad and n = bd, then m − n = (a − b)d, so d | (m − n). (⇐) If n = xd and m − n = yd, then m = n + (m − n) = (x + y)d, so d | m. Hence the common divisors are identical, so gcd(m, n) = gcd(n, m − n).',
                'options' => [
                    ['Both directions hold via m − n = (a − b)d and m = (x + y)d, so common divisors match.', true],
                    ['Only the forward direction holds.', false],
                    ['Only the converse direction holds.', false],
                    ['It works only when m and n are prime.', false],
                ],
            ],
            [
                'name' => '[Board S1] Suppose List 1 and List 2 are sorted in increasing order (Ex Set 11.2 Q1). Outline the algorithm to find all elements in List 1 that are NOT in List 2.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Start with an empty list diff. For each x in List 1: check if x appears in List 2; if x does NOT appear in List 2, append x to diff. Report diff.',
                'options' => [
                    ['Start with empty diff; for each x in List 1, add x to diff if x is not in List 2.', true],
                    ['Add x to diff whenever x appears in both lists.', false],
                    ['Merge both lists and remove the largest element.', false],
                    ['Return only the rightmost element of List 1.', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Time Comparison: Dots vs Columns, p.39): Counting 1 dot/sec for 3347 + 2729 takes over 1 hour 40 minutes. Taking 15 seconds per column (with carry) in the digit-by-digit algorithm, how long does 3347 + 2729 take?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'There are 4 columns × 15 seconds = 60 seconds = 1 minute.',
                'options' => [
                    ['About 1 minute', true],
                    ['About 10 minutes', false],
                    ['About 45 seconds', false],
                    ['About 1 hour', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Large GCD Efficiency, p.41–42): The textbook lists divisors of 54000 and 81000 to find their gcd by comparing lists. What is gcd(54000, 81000)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '54000 = 2 × 27000 and 81000 = 3 × 27000, so the rightmost element of common-divisors is 27000.',
                'options' => [
                    ['27000', true],
                    ['9000', false],
                    ['13500', false],
                    ['54000', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Etymology & History, p.49): Al-Khwārizmī (780–850 CE) wrote a treatise around 820 CE explaining Indian place-value numerals and arithmetic methods. What is the title of its surviving 12th-century Latin translation?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Liber Algorismi de numero Indorum (“The Book of Al-Khwārizmī on Indian Numerals”).',
                'options' => [
                    ['Liber Algorismi de numero Indorum', true],
                    ['Elements', false],
                    ['Brāhmasphuṭasiddhānta', false],
                    ['Āryabhaṭīya', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The World of Algorithms, Board Set-1', $questionsData);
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
