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

class Class8MathsChapter5NumberPlayBoardSet4Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 5: Number Play', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S4] Q1. Evaluate the parity of 3 + 4 − 5 + 6 and 5 − 6 − 7 − 8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both are even (8 and −16)', true],
                    ['Both are odd', false],
                    ['First is even, second is odd', false],
                    ['First is odd, second is even', false],
                ],
                'solution' => "Step 1: 3 + 4 − 5 + 6 = 8 (even).\nStep 2: 5 − 6 − 7 − 8 = −16 (even; negative multiples of 2 also have even parity).\nAnswer: Both are even (8 and −16)",
            ],
            [
                'name' => '[Board S4] Q2. Which algebraic expression equals 2(4k) and is therefore ALWAYS even?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13k − 5k', true],
                    ['6m − 3n', false],
                    ['b^2 + 1', false],
                    ['x^2 + 2', false],
                ],
                'solution' => "Step 1: 13k − 5k = 8k = 2(4k), which always has 2 as a factor.\nAnswer: 13k − 5k",
            ],
            [
                'name' => '[Board S4] Q3. If two even numbers are 22 and 6, their sum 28 is a multiple of 4 because:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both leave remainder 2 when divided by 4, and 2 + 2 = 4', true],
                    ['Both are multiples of 4', false],
                    ['22 is a multiple of 4', false],
                    ['6 is a multiple of 4', false],
                ],
                'solution' => "Step 1: 22 = 4(5) + 2 and 6 = 4(1) + 2.\nStep 2: Adding gives 4(5 + 1) + (2 + 2) = 4(7) = 28.\nAnswer: Both leave remainder 2 when divided by 4, and 2 + 2 = 4",
            ],
            [
                'name' => '[Board S4] Q4. If a number A is divisible by k, then all multiples of A are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always divisible by k', true],
                    ['Only sometimes divisible by k', false],
                    ['Never divisible by k', false],
                    ['Divisible by k^2', false],
                ],
                'solution' => "Step 1: If A = k × j, any multiple m × A = k × (j × m), which always has k as a factor.\nAnswer: Always divisible by k",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following is a counterexample showing "If a number is not divisible by 18, it is not divisible by 9" is NOT always true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27 (not divisible by 18, but divisible by 9)', true],
                    ['30 (not divisible by 18 or 9)', false],
                    ['36 (divisible by both 18 and 9)', false],
                    ['18 (divisible by 18)', false],
                ],
                'solution' => "Step 1: 27 is not divisible by 18, yet 27 = 9 × 3 is divisible by 9.\nAnswer: 27 (not divisible by 18, but divisible by 9)",
            ],
            [
                'name' => '[Board S4] Q6. Which number is a multiple of 3 that is NOT a multiple of 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['87', true],
                    ['81', false],
                    ['405', false],
                    ['99', false],
                ],
                'solution' => "Step 1: 8 + 7 = 15 (divisible by 3, not by 9).\nStep 2: 81, 405, 99 all have digit sums divisible by 9.\nAnswer: 87",
            ],
            [
                'name' => '[Board S4] Q7. Using the shortcut for divisibility by 9, what is the remainder when 93547 is divided by 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['7', false],
                    ['0', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 9 + 3 + 5 + 4 + 7 = 28.\nStep 2: 2 + 8 = 10 -> 1 + 0 = 1, so remainder is 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q8. What is the remainder when 158 is divided by 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['8', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Alternating sum from units digit: +8 − 5 + 1 = 4.\nStep 2: Remainder is 4 (check: 11 × 14 = 154, 158 − 154 = 4).\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q9. Which of the following numbers is divisible by 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2856', true],
                    ['990', false],
                    ['1586', false],
                    ['3060', false],
                ],
                'solution' => "Step 1: Check last 3 digits: 856 ÷ 8 = 107 (exact), whereas 990, 586, and 060 are not divisible by 8.\nAnswer: 2856",
            ],
            [
                'name' => '[Board S4] Q10. What are the digital roots of numbers that are 1 more than a multiple of 6 (e.g., 7, 13, 19, 25, 31, 37...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7, 4, 1 repeating', true],
                    ['1, 2, 3 repeating', false],
                    ['6, 3, 9 repeating', false],
                    ['Always 1', false],
                ],
                'solution' => "Step 1: 7->7, 13->4, 19->1, 25->7, 31->4, 37->1.\nStep 2: The digital roots cycle as 7, 4, 1.\nAnswer: 7, 4, 1 repeating",
            ],
            [
                'name' => '[Board S4] Q11. If the digital root of a number is 1, 4, or 7, what remainder does the number leave when divided by 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['0', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 1, 4, and 7 all leave remainder 1 when divided by 3.\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q12. In the cryptarithm ON + ON + ON = PO, what are N, O, and P?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['N = 1, O = 3, P = 9', true],
                    ['N = 3, O = 1, P = 9', false],
                    ['N = 5, O = 1, P = 4', false],
                    ['N = 2, O = 3, P = 9', false],
                ],
                'solution' => "Step 1: 31 + 31 + 31 = 93 -> N = 1, O = 3, P = 9.\nAnswer: N = 1, O = 3, P = 9",
            ],
            [
                'name' => '[Board S4] Q13. In the cryptarithm PP × QQ = PRP, what are P, Q, and R?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['P = 2, Q = 1, R = 4', true],
                    ['P = 1, Q = 2, R = 4', false],
                    ['P = 3, Q = 1, R = 3', false],
                    ['P = 2, Q = 2, R = 4', false],
                ],
                'solution' => "Step 1: 22 × 11 = 242 -> P = 2, Q = 1, R = 4.\nAnswer: P = 2, Q = 1, R = 4",
            ],
            [
                'name' => '[Board S4] Q14. If 3p7q8 is divisible by 44 and q = 6, what must p be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['7', false],
                    ['5', false],
                    ['3', false],
                ],
                'solution' => "Step 1: For divisibility by 11, p + q = 7 (since 18 − (p+q) = 11).\nStep 2: When q = 6, p = 7 − 6 = 1 (check: 31768 ÷ 44 = 722).\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following is NOT true about the product of consecutive integers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Product of 4 consecutive integers is always a multiple of 48', true],
                    ['Product of 2 consecutive integers is always a multiple of 2', false],
                    ['Product of 3 consecutive integers is always a multiple of 6', false],
                    ['Product of 5 consecutive integers is always a multiple of 120', false],
                ],
                'solution' => "Step 1: 1 × 2 × 3 × 4 = 24, which is NOT a multiple of 48.\nStep 2: The product of 4 consecutive integers is always a multiple of 24.\nAnswer: Product of 4 consecutive integers is always a multiple of 48",
            ],
            [
                'name' => '[Board S4] Q16. If a number is divisible by 9, and you reverse its digits, the new number is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always divisible by 9', true],
                    ['Never divisible by 9', false],
                    ['Divisible by 9 only if it has an even number of digits', false],
                    ['Always divisible by 18', false],
                ],
                'solution' => "Step 1: Reversing (or shuffling) digits does not change the sum of the digits.\nStep 2: Since divisibility by 9 depends only on the sum of digits, it remains divisible by 9.\nAnswer: Always divisible by 9",
            ],
            [
                'name' => '[Board S4] Q17. What is the smallest number > 2 that leaves remainder 2 when divided by 3 and remainder 2 when divided by 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['26', false],
                    ['10', false],
                    ['8', false],
                ],
                'solution' => "Step 1: x − 2 = LCM(3, 4) = 12 -> x = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S4] Q18. What is the digital root of 698?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['6', false],
                    ['9', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 6 + 9 + 8 = 23.\nStep 2: 2 + 3 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): Every multiple of 32 is also a multiple of 8 and a multiple of 4. Reason (R): 32 = 8 × 4.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Since 8 and 4 are factors of 32, any multiple of 32 is divisible by both 8 and 4.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): There is a consistent pattern between the parity (even/odd) of a number and the parity of its digital root. Reason (R): 10 and 11 have opposite parities.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: As noted on p. 131 (Q4i), there is NO consistent pattern between parity and digital root (e.g., 10 is even with odd root 1, while 12 is even with odd root 3, and 13 is odd with even root 4).\nStep 2: Assertion (A) is false and Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Write four numbers that leave remainder 3 when divided by 5, using the formula 5k + 3.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3, 8, 13, 18 (for k = 0, 1, 2, 3)', true],
                    ['5, 10, 15, 20', false],
                    ['3, 6, 9, 12', false],
                    ['2, 7, 12, 17', false],
                ],
                'solution' => "Step 1: Substitute k = 0, 1, 2, 3 into 5k + 3.\nStep 2: 5(0)+3 = 3, 5(1)+3 = 8, 5(2)+3 = 13, 5(3)+3 = 18.\nAnswer: 3, 8, 13, 18 (for k = 0, 1, 2, 3)",
            ],
            [
                'name' => '[Board S4] Q22. Find the digital root of 489710 and check whether 489710 is divisible by 3 or 9.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Digital root = 2; divisible by neither 3 nor 9 (leaves remainder 2 by both)', true],
                    ['Digital root = 2; divisible by 3, not 9', false],
                    ['Digital root = 9; divisible by both 3 and 9', false],
                    ['Digital root = 11; not divisible by 9', false],
                ],
                'solution' => "Step 1: 4 + 8 + 9 + 7 + 1 + 0 = 29 -> 2 + 9 = 11 -> 1 + 1 = 2.\nStep 2: Since digital root is 2 (not 3, 6, or 9), it is divisible by neither 3 nor 9.\nAnswer: Digital root = 2; divisible by neither 3 nor 9 (leaves remainder 2 by both)",
            ],
            [
                'name' => '[Board S4] Q23. Find all possible values of z if 31z5 is a multiple of 9, and explain why there are two answers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['z = 0 or 9, because 9 + z can be 9 (z = 0) or 18 (z = 9) within 0 ≤ z ≤ 9.', true],
                    ['z = 0 only, because z cannot be 9.', false],
                    ['z = 3 or 6.', false],
                    ['z = 1 or 9.', false],
                ],
                'solution' => "Step 1: Sum of digits = 3 + 1 + z + 5 = 9 + z.\nStep 2: Since 0 ≤ z ≤ 9, 9 ≤ 9 + z ≤ 18; both 9 (z=0) and 18 (z=9) are multiples of 9.\nAnswer: z = 0 or 9, because 9 + z can be 9 (z = 0) or 18 (z = 9) within 0 ≤ z ≤ 9.",
            ],
            [
                'name' => '[Board S4] Q24. Check divisibility of 1586 and 6686 by 2, 3, 4, 5, 6, 8, 9, 10, 11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Both are divisible by 2 ONLY (among the listed divisors)', true],
                    ['Both are divisible by 2 and 4', false],
                    ['1586 is divisible by 2 and 3; 6686 by 2 only', false],
                    ['Both are divisible by 2 and 11', false],
                ],
                'solution' => "Step 1: 1586: even (div by 2), last two digits 86 (not 4), sum 20 (not 3 or 9), ends in 6 (not 5 or 10), alt sum 6−8+5−1 = 2 (not 11).\nStep 2: 6686: even (div by 2), last two digits 86 (not 4), sum 26 (not 3 or 9), alt sum 6−8+6−6 = −2 (not 11).\nAnswer: Both are divisible by 2 ONLY (among the listed divisors)",
            ],
            [
                'name' => '[Board S4] Q25. Solve: QR + QR + QR = PRR.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Q = 8, R = 5, P = 2 (85 × 3 = 255)', true],
                    ['Q = 7, R = 5, P = 2 (75 × 3 = 225)', false],
                    ['Q = 8, R = 0, P = 2', false],
                    ['Q = 5, R = 8, P = 1', false],
                ],
                'solution' => "Step 1: 3 × R ends in R -> R = 5 (since R ≠ 0, as P25 would need R=5; 3×5 = 15, carry 1).\nStep 2: 3Q + 1 ends in 5 -> 3Q ends in 4 -> Q = 8 (3×8+1 = 25).\nStep 3: 85 + 85 + 85 = 255 -> P = 2.\nAnswer: Q = 8, R = 5, P = 2 (85 × 3 = 255)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. If 48a23b is a multiple of 18, list all possible pairs (a, b) and find the largest and smallest such 6-digit numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Pairs: (1,0), (8,2), (6,4), (4,6), (2,8); Smallest: 481230, Largest: 488232', true],
                    ['Pairs: (1,0), (8,2), (6,4), (4,6), (2,8); Smallest: 481230, Largest: 486234', false],
                    ['Pairs: (1,0), (8,2), (6,4), (2,8); Smallest: 481230, Largest: 488232', false],
                    ['Smallest: 480234, Largest: 489231', false],
                ],
                'solution' => "Step 1: Pairs (a, b) are (1,0), (8,2), (6,4), (4,6), (2,8).\nStep 2: Comparing 481230, 488232, 486234, 484236, 482238: smallest is 481230 and largest is 488232.\nAnswer: Pairs: (1,0), (8,2), (6,4), (4,6), (2,8); Smallest: 481230, Largest: 488232",
            ],
            [
                'name' => '[Board S4] Q27. Find the remainders when (i) 841, (ii) 481, and (iii) 857076 are divided by 11 using the shortcut.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 5, (ii) 8, (iii) 0 (divisible by 11)', true],
                    ['(i) 6, (ii) 3, (iii) 0', false],
                    ['(i) 5, (ii) 3, (iii) 1', false],
                    ['(i) 4, (ii) 8, (iii) 0', false],
                ],
                'solution' => "Step 1: (i) 841: +1 − 4 + 8 = 5 -> remainder 5.\nStep 2: (ii) 481: +1 − 8 + 4 = −3 -> 11 − 3 = 8 -> remainder 8.\nStep 3: (iii) 857076: +6 − 7 + 0 − 7 + 5 − 8 = −11 -> remainder 0.\nAnswer: (i) 5, (ii) 8, (iii) 0 (divisible by 11)",
            ],
            [
                'name' => '[Board S4] Q28. Examine Statement 2 (p. 119): "If a number is divisible by 8, then 8 also divides any two numbers (separately) that add up to the number." Is it Always, Sometimes, or Never true? Give an example and a counterexample.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sometimes True: 72 = 48 + 24 (both divisible by 8), whereas 72 = 50 + 22 (neither divisible by 8).', true],
                    ['Always True: 8m = 8a + 8b only.', false],
                    ['Never True: two numbers adding to 8m can never both be multiples of 8.', false],
                    ['Always True unless m is odd.', false],
                ],
                'solution' => "Step 1: A multiple of 8 like 72 can be split as 48 + 24 (where 8 divides both 48 and 24).\nStep 2: However, 72 = 50 + 22, where 8 divides neither 50 nor 22.\nStep 3: Hence Statement 2 is Sometimes True.\nAnswer: Sometimes True: 72 = 48 + 24 (both divisible by 8), whereas 72 = 50 + 22 (neither divisible by 8).",
            ],
            [
                'name' => '[Board S4] Q29. Determine the smallest and largest multiples of 9 between 4300 and 4400, and verify how many multiples of 9 lie in this range.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Smallest: 4302, Largest: 4392; Total = 11 multiples', true],
                    ['Smallest: 4309, Largest: 4399; Total = 10 multiples', false],
                    ['Smallest: 4302, Largest: 4392; Total = 10 multiples', false],
                    ['Smallest: 4311, Largest: 4392; Total = 11 multiples', false],
                ],
                'solution' => "Step 1: 4+3+0+0 = 7 -> add 2 to get 4302 (smallest multiple of 9 > 4300).\nStep 2: 4392 has digit sum 18 (largest < 4400).\nStep 3: Count = (4392 − 4302)/9 + 1 = 90/9 + 1 = 11.\nAnswer: Smallest: 4302, Largest: 4392; Total = 11 multiples",
            ],
            [
                'name' => '[Board S4] Q30. Solve: (i) L2N × 2 = 2NP, (ii) PP × QQ = PRP, and (iii) AB × 5 = BC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) L=1, N=5, P=0; (ii) P=2, Q=1, R=4; (iii) A=1, B=9, C=5', true],
                    ['(i) L=1, N=5, P=0; (ii) P=2, Q=1, R=4; (iii) A=1, B=5, C=5', false],
                    ['(i) L=2, N=5, P=0; (ii) P=2, Q=1, R=4; (iii) A=1, B=9, C=5', false],
                    ['(i) L=1, N=5, P=0; (ii) P=1, Q=2, R=4; (iii) A=1, B=9, C=5', false],
                ],
                'solution' => "Step 1: (i) 125 × 2 = 250 -> L=1, N=5, P=0.\nStep 2: (ii) 22 × 11 = 242 -> P=2, Q=1, R=4.\nStep 3: (iii) 19 × 5 = 95 -> A=1, B=9, C=5.\nAnswer: (i) L=1, N=5, P=0; (ii) P=2, Q=1, R=4; (iii) A=1, B=9, C=5",
            ],
            [
                'name' => '[Board S4] Q31. What are the three consecutive numbers after 14, 15, 16 such that the first is a multiple of 2, the second a multiple of 3, and the third a multiple of 4? Explain why.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['26, 27, 28 (add LCM(2, 3, 4) = 12 to each number)', true],
                    ['24, 25, 26', false],
                    ['20, 21, 22', false],
                    ['38, 39, 40', false],
                ],
                'solution' => "Step 1: LCM(2, 3, 4) = 12.\nStep 2: Adding 12 to 14, 15, 16 preserves divisibility by 2, 3, and 4 respectively.\nStep 3: 14+12 = 26, 15+12 = 27, 16+12 = 28.\nAnswer: 26, 27, 28 (add LCM(2, 3, 4) = 12 to each number)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Determine whether each of the following four statements is Always True, Sometimes True, or Never True, and justify with algebra: (i) Product of a multiple of 6 and a multiple of 3 is a multiple of 9; (ii) Sum of 3 consecutive even numbers is divisible by 6; (iii) If abcdef is a multiple of 6, then badcef is a multiple of 6; (iv) 8(7b − 3) − 4(11b + 1) is a multiple of 12.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Always True, (ii) Always True, (iii) Always True, (iv) Never True', true],
                    ['(i) Always True, (ii) Sometimes True, (iii) Always True, (iv) Never True', false],
                    ['(i) Always True, (ii) Always True, (iii) Sometimes True, (iv) Never True', false],
                    ['(i) Sometimes True, (ii) Always True, (iii) Always True, (iv) Sometimes True', false],
                ],
                'solution' => "Step 1: (i) (6m)(3n) = 18mn = 9(2mn) -> Always True.\nStep 2: (ii) 2n + (2n+2) + (2n+4) = 6(n+1) -> Always True.\nStep 3: (iii) Same units digit f (div by 2) and same digit sum (div by 3) -> Always True.\nStep 4: (iv) 12b − 28 = 12(b − 2) − 4 (never divisible by 12) -> Never True.\nAnswer: (i) Always True, (ii) Always True, (iii) Always True, (iv) Never True",
            ],
            [
                'name' => '[Board S4] Q33. Write down five multiples of 36 between 45,000 and 47,000, and prove why checking divisibility by 4 and 9 guarantees divisibility by 36.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['45036, 45072, 45108, 45144, 45180; since 4 = 2^2 and 9 = 3^2 share no prime factors, LCM(4, 9) = 36.', true],
                    ['45000, 45036, 45072, 45108, 45144; because 6×6 = 36.', false],
                    ['45036, 45066, 45096, 45126, 45156; LCM(4,9)=36.', false],
                    ['45018, 45054, 45090, 45126, 45162; divisible by 2 and 9.', false],
                ],
                'solution' => "Step 1: 4 = 2^2 and 9 = 3^2 are coprime, so LCM(4, 9) = 36.\nStep 2: 45,000 is divisible by 4 (ends in 00) and by 9 (4+5=9).\nStep 3: Multiples strictly between 45,000 and 47,000 are 45036, 45072, 45108, 45144, 45180 (adding 36 each time).\nAnswer: 45036, 45072, 45108, 45144, 45180; since 4 = 2^2 and 9 = 3^2 share no prime factors, LCM(4, 9) = 36.",
            ],
            [
                'name' => '[Board S4] Q34. Find all pairs (p, q) for which 3p7q8 is divisible by 44, and find the smallest and largest such 5-digit numbers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Pairs: (7,0), (5,2), (3,4), (1,6); Smallest: 31768, Largest: 37708', true],
                    ['Pairs: (7,0), (5,2), (3,4), (1,6); Smallest: 31768, Largest: 35728', false],
                    ['Pairs: (0,7), (2,5), (4,3), (6,1); Smallest: 30778, Largest: 36718', false],
                    ['Pairs: (7,0), (5,2), (3,4); Smallest: 33748, Largest: 37708', false],
                ],
                'solution' => "Step 1: q8 divisible by 4 -> q ∈ {0, 2, 4, 6, 8}.\nStep 2: 18 − (p + q) = 11 -> p + q = 7 -> valid pairs (p, q) are (7,0), (5,2), (3,4), (1,6).\nStep 3: Numbers are 37708, 35728, 33748, 31768.\nStep 4: Smallest = 31768, Largest = 37708.\nAnswer: Pairs: (7,0), (5,2), (3,4), (1,6); Smallest: 31768, Largest: 37708",
            ],
            [
                'name' => '[Board S4] Q35. Explain why the divisibility shortcut for 3 works on any number ...dcba, and list all 5-digit numbers formed using ONLY the digits 0 and 9 that are divisible by 9.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['10^k = (99...9) + 1 is 1 more than a multiple of 3, so N = multiple of 3 + digit sum; EVERY 5-digit number made of 0 and 9 (starting with 9) is divisible by 9 (16 numbers).', true],
                    ['Powers of 10 leave remainder 0 when divided by 3.', false],
                    ['Only 90000 and 99999 are divisible by 9.', false],
                    ['Digits must sum to 9 (not 18, 27, 36, 45).', false],
                ],
                'solution' => "Step 1: Since 1 = 0+1, 10 = 9+1, 100 = 99+1, 1000 = 999+1, every place value leaves remainder 1 when divided by 3.\nStep 2: Thus N = (multiple of 3) + (sum of digits), so 3|N iff 3|(sum of digits).\nStep 3: Any 5-digit number starting with 9 and using only {0, 9} has digit sum a multiple of 9, so all 2^4 = 16 such numbers are divisible by 9.\nAnswer: 10^k = (99...9) + 1 is 1 more than a multiple of 3, so N = multiple of 3 + digit sum; EVERY 5-digit number made of 0 and 9 (starting with 9) is divisible by 9 (16 numbers).",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study — Consecutive Numbers Puzzle: The sum of four consecutive integers is 34. If you place "+" and "−" signs between these four numbers instead of adding all four, can the result ever be 15?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['No; the numbers are 7, 8, 9, 10, and any combination 7 ± 8 ± 9 ± 10 always has even parity, whereas 15 is odd.', true],
                    ['Yes; 7 + 8 + 9 − 10 = 15.', false],
                    ['Yes; 7 − 8 + 9 + 10 = 15.', false],
                    ['The four numbers are 6, 7, 8, 9.', false],
                ],
                'solution' => "Step 1: 4n + 6 = 34 -> n = 7, so the four numbers are 7, 8, 9, 10.\nStep 2: Since 7+8+9+10 = 34 is even, all 8 sign combinations have even parity.\nStep 3: Since 15 is odd, it is impossible.\nAnswer: No; the numbers are 7, 8, 9, 10, and any combination 7 ± 8 ± 9 ± 10 always has even parity, whereas 15 is odd.",
            ],
            [
                'name' => '[Board S4] Q37. Case Study — Finding the Secret Lock Code: A 6-digit lock code is a multiple of 15, and when its digits are reversed it becomes a multiple of 6. Which of the following codes satisfies both rules?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['200055', true],
                    ['200010', false],
                    ['300015', false],
                    ['200035', false],
                ],
                'solution' => "Step 1: 200055 ends in 5 and has digit sum 2+5+5 = 12 (divisible by 3) -> divisible by 15.\nStep 2: Its reverse is 550002 (6-digit even number with digit sum 12 -> divisible by 6).\nStep 3: 200010 reverses to 5-digit 010002; 300015 reverses to odd 510003; 200035 has digit sum 10 (not div by 3).\nAnswer: 200055",
            ],
            [
                'name' => '[Board S4] Q38. Case Study — Multiples of 4, 8, and 32: A teacher asks students to classify 64, 40, and 28 in the Venn diagram of multiples of 4, 8, and 32. Where does each number belong?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['64 in Multiples of 32 (inside 8 and 4); 40 in Multiples of 8 (outside 32, inside 4); 28 in Multiples of 4 (outside 8)', true],
                    ['64 in Multiples of 4 only; 40 in Multiples of 32; 28 in Multiples of 8', false],
                    ['40 in Multiples of 32; 64 in Multiples of 8', false],
                    ['All three in Multiples of 32', false],
                ],
                'solution' => "Step 1: 64 = 32 × 2 -> belongs to Multiples of 32 (hence also 8 and 4).\nStep 2: 40 = 8 × 5 (not divisible by 32) -> belongs to Multiples of 8 (outside 32, inside 4).\nStep 3: 28 = 4 × 7 (not divisible by 8) -> belongs to Multiples of 4 (outside 8).\nAnswer: 64 in Multiples of 32 (inside 8 and 4); 40 in Multiples of 8 (outside 32, inside 4); 28 in Multiples of 4 (outside 8)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-4',
            $questionsData
        );
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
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
