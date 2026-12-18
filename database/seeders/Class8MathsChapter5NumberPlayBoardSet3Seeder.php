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

class Class8MathsChapter5NumberPlayBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which of the following numbers can be written as the sum of consecutive natural numbers in THREE different ways (15 = 7+8 = 4+5+6 = 1+2+3+4+5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['7', false],
                    ['10', false],
                    ['8', false],
                ],
                'solution' => "Step 1: From p. 112: 15 = 7 + 8 = 4 + 5 + 6 = 1 + 2 + 3 + 4 + 5 (3 ways).\nAnswer: 15",
            ],
            [
                'name' => '[Board S3] Q2. Which of the following algebraic expressions does NOT always give an even number for integer values?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3g + 5h', true],
                    ['2a + 2b', false],
                    ['2u − 4v', false],
                    ['4k × 3j', false],
                ],
                'solution' => "Step 1: 2a+2b = 2(a+b), 2u−4v = 2(u−2v), and 4k×3j = 2(6kj) are always even.\nStep 2: For g = 1, h = 0, 3g + 5h = 3 (odd).\nAnswer: 3g + 5h",
            ],
            [
                'name' => '[Board S3] Q3. If two even numbers are 16 and 28, their sum is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A multiple of 4 (= 44)', true],
                    ['Not a multiple of 4', false],
                    ['An odd number', false],
                    ['A multiple of 8', false],
                ],
                'solution' => "Step 1: Both 16 (4×4) and 28 (4×7) are multiples of 4.\nStep 2: 16 + 28 = 4(4 + 7) = 44, a multiple of 4.\nAnswer: A multiple of 4 (= 44)",
            ],
            [
                'name' => '[Board S3] Q4. If 8 divides M and 8 divides N, then 8 MUST divide:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both M + N and M − N', true],
                    ['M + N only, not M − N', false],
                    ['Neither M + N nor M − N', false],
                    ['M ÷ N always', false],
                ],
                'solution' => "Step 1: 8a + 8b = 8(a + b) and 8a − 8b = 8(a − b).\nStep 2: Thus 8 divides both their sum and their difference.\nAnswer: Both M + N and M − N",
            ],
            [
                'name' => '[Board S3] Q5. If a number is divisible by 12, it is ALWAYS divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['All factors of 12 (1, 2, 3, 4, 6, 12)', true],
                    ['All multiples of 12 (24, 36, ...)', false],
                    ['8 and 9', false],
                    ['Only 12 itself', false],
                ],
                'solution' => "Step 1: If A is divisible by k, A is divisible by all factors of k.\nStep 2: Factors of 12 are 1, 2, 3, 4, 6, 12.\nAnswer: All factors of 12 (1, 2, 3, 4, 6, 12)",
            ],
            [
                'name' => '[Board S3] Q6. Which number leaves a remainder of 2 when divided by 3 AND a remainder of 2 when divided by 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26', true],
                    ['18', false],
                    ['22', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Numbers of the form 12n + 2 satisfy both conditions.\nStep 2: For n = 2: 12(2) + 2 = 26 (26 = 3×8+2 and 26 = 4×6+2).\nAnswer: 26",
            ],
            [
                'name' => '[Board S3] Q7. A number made up of ONLY the digits 0 and 9 in any order (e.g., 99009) is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always divisible by 9', true],
                    ['Never divisible by 9', false],
                    ['Divisible by 9 only if it ends in 0', false],
                    ['Always divisible by 11', false],
                ],
                'solution' => "Step 1: Every digit is 0 or 9, so the sum of digits is a multiple of 9.\nAnswer: Always divisible by 9",
            ],
            [
                'name' => '[Board S3] Q8. What is the remainder when 5529 is divided by 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['0', false],
                    ['4', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Alternating sum from units digit: 9 − 2 + 5 − 5 = 7.\nStep 2: Remainder is 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S3] Q9. Which of the following numbers is divisible by ALL of 2, 3, 4, 5, 6, 9, and 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3060', true],
                    ['2856', false],
                    ['639210', false],
                    ['429714', false],
                ],
                'solution' => "Step 1: 3060 ends in 0 (div by 2, 5, 10), last two digits 60 (div by 4), digit sum 3+0+6+0=9 (div by 3, 9, and with 2 gives 6).\nAnswer: 3060",
            ],
            [
                'name' => '[Board S3] Q10. If the digital root of a number is 2, 5, or 8, what remainder does the number leave when divided by 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 2, 5, and 8 each leave remainder 2 when divided by 3.\nStep 2: Since a number and its digit sum leave the same remainder mod 9 (and mod 3), the remainder is 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q11. Between 600 and 700, which of the following numbers has a digital root of 7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['646', true],
                    ['644', false],
                    ['642', false],
                    ['645', false],
                ],
                'solution' => "Step 1: 6 + 4 + 6 = 16 -> 1 + 6 = 7.\nAnswer: 646",
            ],
            [
                'name' => '[Board S3] Q12. In the cryptarithm BYE × 6 = RAY, why must B = 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because if B ≥ 2, then BYE × 6 ≥ 1200, which is a 4-digit number instead of a 3-digit number RAY', true],
                    ['Because B is always 1 in cryptarithms', false],
                    ['Because Y = 6', false],
                    ['Because 1 × 6 = 6', false],
                ],
                'solution' => "Step 1: RAY is a 3-digit number (< 1000).\nStep 2: If B ≥ 2, BYE ≥ 200, so BYE × 6 ≥ 1200 (4 digits). Since B ≠ 0, B = 1.\nAnswer: Because if B ≥ 2, then BYE × 6 ≥ 1200, which is a 4-digit number instead of a 3-digit number RAY",
            ],
            [
                'name' => '[Board S3] Q13. In the cryptarithm EF × E = GGG, what are E, F, and G?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['E = 3, F = 7, G = 1', true],
                    ['E = 7, F = 3, G = 1', false],
                    ['E = 3, F = 7, G = 2', false],
                    ['E = 9, F = 3, G = 3', false],
                ],
                'solution' => "Step 1: 37 × 3 = 111, so E = 3, F = 7, G = 1.\nAnswer: E = 3, F = 7, G = 1",
            ],
            [
                'name' => '[Board S3] Q14. The sum of three consecutive even numbers is ALWAYS divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['12', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Let the numbers be 2n, 2n+2, 2n+4.\nStep 2: Sum = 6n + 6 = 6(n + 1), always a multiple of 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S3] Q15. Which of the following expressions is NEVER a multiple of 12 for any integer b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8(7b − 3) − 4(11b + 1)', true],
                    ['12b + 24', false],
                    ['6b × 2', false],
                    ['4(3b + 6)', false],
                ],
                'solution' => "Step 1: 8(7b − 3) − 4(11b + 1) = 12b − 28 = 12(b − 2) − 4.\nStep 2: Since 12(b − 2) is a multiple of 12, subtracting 4 can never be a multiple of 12.\nAnswer: 8(7b − 3) − 4(11b + 1)",
            ],
            [
                'name' => '[Board S3] Q16. The product of 5 consecutive integers is ALWAYS a multiple of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120', true],
                    ['240', false],
                    ['72', false],
                    ['100', false],
                ],
                'solution' => "Step 1: 1 × 2 × 3 × 4 × 5 = 120, and any 5 consecutive integers contain multiples of 2, 3, 4, and 5.\nAnswer: 120",
            ],
            [
                'name' => '[Board S3] Q17. What are the digital roots of consecutive multiples of 4 (4, 8, 12, 16, 20, 24, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4, 8, 3, 7, 2, 6, 1, 5, 9 repeating', true],
                    ['4, 8, 4, 8, ...', false],
                    ['4, 8, 12, 16, ...', false],
                    ['3, 6, 9 repeating', false],
                ],
                'solution' => "Step 1: 4->4, 8->8, 12->3, 16->7, 20->2, 24->6, 28->1, 32->5, 36->9, then repeats.\nAnswer: 4, 8, 3, 7, 2, 6, 1, 5, 9 repeating",
            ],
            [
                'name' => '[Board S3] Q18. If 48a23b is a multiple of 18 and b = 4, what must a be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['1', false],
                    ['8', false],
                    ['2', false],
                ],
                'solution' => "Step 1: Digit sum = 4+8+a+2+3+4 = 21 + a.\nStep 2: Next multiple of 9 after 21 is 27, so a = 27 − 21 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): The product of a multiple of 6 and a multiple of 3 is always a multiple of 9. Reason (R): (6m) × (3n) = 18mn = 9(2mn).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Multiplying 6m by 3n gives 18mn = 9(2mn), which is always a multiple of 9.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): If a number is divisible by 7, then it is also divisible by every multiple of 7. Reason (R): 42 is divisible by 7.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: 42 is divisible by 7, yet 42 is NOT divisible by 28 (a multiple of 7), so Assertion (A) is false.\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Without computing, identify which of the following are even: (a) 119 × 303, (b) 672 − 348, (c) 513^3, (d) 543 − 479.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(b) 672 − 348 and (d) 543 − 479 are even', true],
                    ['(a) 119 × 303 and (c) 513^3 are even', false],
                    ['Only (b) is even', false],
                    ['All four are even', false],
                ],
                'solution' => "Step 1: even − even = even (672 − 348) and odd − odd = even (543 − 479).\nStep 2: odd × odd (119×303) and odd^3 (513^3) are odd.\nAnswer: (b) 672 − 348 and (d) 543 − 479 are even",
            ],
            [
                'name' => '[Board S3] Q22. Find the remainder when (i) 481 and (ii) 90904 are divided by 11 using the alternating-sign shortcut.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) Remainder 8, (ii) Remainder 0 (divisible by 11)', true],
                    ['(i) Remainder 3, (ii) Remainder 0', false],
                    ['(i) Remainder 8, (ii) Remainder 2', false],
                    ['(i) Remainder 1, (ii) Remainder 0', false],
                ],
                'solution' => "Step 1: (i) 481: +1 − 8 + 4 = −3 (3 short of 11 -> remainder 8).\nStep 2: (ii) 90904: +4 − 0 + 9 − 0 + 9 = 22 (multiple of 11 -> remainder 0).\nAnswer: (i) Remainder 8, (ii) Remainder 0 (divisible by 11)",
            ],
            [
                'name' => '[Board S3] Q23. Find the digital root of (i) 9a + 36b + 13 and (ii) 999999.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 4, (ii) 9', true],
                    ['(i) 13, (ii) 54', false],
                    ['(i) 4, (ii) 0', false],
                    ['(i) 7, (ii) 9', false],
                ],
                'solution' => "Step 1: (i) 9a + 36b + 13 = 9(a + 4b + 1) + 4 -> digital root 4.\nStep 2: (ii) 999999 is a multiple of 9 (6×9 = 54 -> 5+4 = 9) -> digital root 9.\nAnswer: (i) 4, (ii) 9",
            ],
            [
                'name' => '[Board S3] Q24. Solve: (i) UT × 3 = PUT and (ii) JK × 6 = KKK.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) U = 5, T = 0, P = 1; (ii) J = 7, K = 4', true],
                    ['(i) U = 5, T = 5, P = 1; (ii) J = 7, K = 4', false],
                    ['(i) U = 5, T = 0, P = 1; (ii) J = 6, K = 4', false],
                    ['(i) U = 4, T = 0, P = 1; (ii) J = 7, K = 4', false],
                ],
                'solution' => "Step 1: 50 × 3 = 150 -> U = 5, T = 0, P = 1.\nStep 2: 74 × 6 = 444 -> J = 7, K = 4.\nAnswer: (i) U = 5, T = 0, P = 1; (ii) J = 7, K = 4",
            ],
            [
                'name' => '[Board S3] Q25. Prove algebraically that the sum of any three consecutive even numbers is always divisible by 6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(2n) + (2n + 2) + (2n + 4) = 6n + 6 = 6(n + 1), which has 6 as a factor.', true],
                    ['2 + 4 + 6 = 12 is divisible by 6.', false],
                    ['n + (n+1) + (n+2) = 3n + 3 = 3(n+1).', false],
                    ['(2n) × (2n+2) × (2n+4) is divisible by 6.', false],
                ],
                'solution' => "Step 1: Let the three consecutive even numbers be 2n, 2n + 2, and 2n + 4.\nStep 2: Sum = 6n + 6 = 6(n + 1), which is always a multiple of 6.\nAnswer: (2n) + (2n + 2) + (2n + 4) = 6n + 6 = 6(n + 1), which has 6 as a factor.",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Explain using algebra why all 8 expressions a ± b ± c ± d have the same parity for any four integers a, b, c, d.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Switching any +x to −x changes the expression by 2x (even), and odd±odd=even, even±even=even, odd±even=odd, so a+x and a−x always have the same parity.', true],
                    ['Because a, b, c, d must all be even.', false],
                    ['Switching +x to −x changes the expression by x (odd).', false],
                    ['Only 4 of the 8 expressions have the same parity.', false],
                ],
                'solution' => "Step 1: Switching +b to −b changes a + b − c − d by 2b, which is always even.\nStep 2: Two numbers differing by an even number must have the same parity.\nStep 3: Since all 8 expressions are reached by flipping signs, all 8 share the same parity.\nAnswer: Switching any +x to −x changes the expression by 2x (even), and odd±odd=even, even±even=even, odd±even=odd, so a+x and a−x always have the same parity.",
            ],
            [
                'name' => '[Board S3] Q27. Using algebra, explain why the divisibility shortcuts for 4 and 8 work on ...dcba.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['100c, 1000d, ... are all multiples of 4 (so 4 depends only on 10b+a, the last 2 digits); 1000d, ... are all multiples of 8 (so 8 depends only on 100c+10b+a, the last 3 digits).', true],
                    ['10b is divisible by 4, so only the units digit matters for 4.', false],
                    ['100c is divisible by 8, so only the last 2 digits matter for 8.', false],
                    ['Divisibility by 4 and 8 depends on the sum of all digits.', false],
                ],
                'solution' => "Step 1: Write N = (... + 1000d + 100c) + (10b + a). Since 100 = 4 × 25, every place from hundreds up is divisible by 4, so 4|N iff 4|(10b + a).\nStep 2: Write N = (... + 1000d) + (100c + 10b + a). Since 1000 = 8 × 125, every place from thousands up is divisible by 8, so 8|N iff 8|(100c + 10b + a).\nAnswer: 100c, 1000d, ... are all multiples of 4 (so 4 depends only on 10b+a, the last 2 digits); 1000d, ... are all multiples of 8 (so 8 depends only on 100c+10b+a, the last 3 digits).",
            ],
            [
                'name' => '[Board S3] Q28. Check which of the following numbers are divisible by 9 without dividing: (i) 123, (ii) 405, (iii) 8888, (iv) 93547, (v) 358095, and find the remainder of 93547 ÷ 9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Only 405 is divisible by 9; 93547 ÷ 9 leaves remainder 1', true],
                    ['405 and 358095 are divisible by 9; 93547 leaves remainder 7', false],
                    ['Only 405 is divisible by 9; 93547 leaves remainder 4', false],
                    ['123 and 405 are divisible by 9', false],
                ],
                'solution' => "Step 1: Digit sums: 123->6, 405->9 (divisible!), 8888->32, 93547->28, 358095->30.\nStep 2: For 93547: 28 -> 2 + 8 = 10 -> 1 + 0 = 1, so remainder is 1.\nAnswer: Only 405 is divisible by 9; 93547 ÷ 9 leaves remainder 1",
            ],
            [
                'name' => '[Board S3] Q29. Between 600 and 700, list all numbers with digital root (i) 7 and (ii) 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 601,610,619,628,637,646,655,664,673,682,691; (ii) 606,615,624,633,642,651,660,669,678,687,696', true],
                    ['(i) 607,616,625,634,643,652,661,670; (ii) 603,612,621,630', false],
                    ['(i) 601,610,619,628,637,646; (ii) 606,615,624,633,642', false],
                    ['(i) 608,617,626,635,644; (ii) 606,615,624,633', false],
                ],
                'solution' => "Step 1: Digital root 7 (digit sum 7 or 16): 601, 610, 619, 628, 637, 646, 655, 664, 673, 682, 691.\nStep 2: Digital root 3 (digit sum 12 or 21): 606, 615, 624, 633, 642, 651, 660, 669, 678, 687, 696.\nAnswer: (i) 601,610,619,628,637,646,655,664,673,682,691; (ii) 606,615,624,633,642,651,660,669,678,687,696",
            ],
            [
                'name' => '[Board S3] Q30. Solve: (i) A1 + 1B = B0, (ii) AB + 37 = 6A, and (iii) XY × 4 = ZX.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) A=7, B=9; (ii) A=2, B=5; (iii) X=2, Y=3, Z=9', true],
                    ['(i) A=8, B=9; (ii) A=2, B=5; (iii) X=2, Y=4, Z=9', false],
                    ['(i) A=7, B=9; (ii) A=3, B=5; (iii) X=2, Y=3, Z=9', false],
                    ['(i) A=7, B=9; (ii) A=2, B=5; (iii) X=1, Y=8, Z=7', false],
                ],
                'solution' => "Step 1: (i) 71 + 19 = 90 -> A=7, B=9.\nStep 2: (ii) 25 + 37 = 62 -> A=2, B=5.\nStep 3: (iii) 23 × 4 = 92 -> X=2, Y=3, Z=9.\nAnswer: (i) A=7, B=9; (ii) A=2, B=5; (iii) X=2, Y=3, Z=9",
            ],
            [
                'name' => '[Board S3] Q31. Explain why 8(7b − 3) − 4(11b + 1) is NEVER a multiple of 12, and check its value for b = 2 and b = 5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Simplifies to 12b − 28 = 12(b − 2) − 4 (leaves remainder 8 mod 12); for b=2 -> −4, for b=5 -> 32.', true],
                    ['Simplifies to 12b − 20; for b=2 -> 4.', false],
                    ['Simplifies to 12b − 24, so it is always a multiple of 12.', false],
                    ['For b=2 -> 8; for b=5 -> 44.', false],
                ],
                'solution' => "Step 1: 8(7b − 3) − 4(11b + 1) = 56b − 24 − 44b − 4 = 12b − 28.\nStep 2: 12b − 28 = 12(b − 2) − 4 is always 4 less than a multiple of 12.\nStep 3: At b = 2: 24 − 28 = −4; at b = 5: 60 − 28 = 32 (neither is divisible by 12).\nAnswer: Simplifies to 12b − 28 = 12(b − 2) − 4 (leaves remainder 8 mod 12); for b=2 -> −4, for b=5 -> 32.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Explain the three cases for adding two even numbers (Pairs to Make Fours) using algebra and examples: (i) 4p + 4q, (ii) (4p + 2) + (4q + 2), and (iii) 4p + (4q + 2).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 4(p+q) -> multiple of 4 (e.g. 12+16=28); (ii) 4(p+q+1) -> multiple of 4 (e.g. 2+6=8); (iii) 4(p+q)+2 -> NOT a multiple of 4, remainder 2 (e.g. 12+6=18).', true],
                    ['All three cases give multiples of 4.', false],
                    ['Case (ii) gives remainder 2, while Case (iii) is a multiple of 4.', false],
                    ['Only Case (i) is a multiple of 4.', false],
                ],
                'solution' => "Step 1: Even numbers are either 4p (remainder 0 mod 4) or 4p + 2 (remainder 2 mod 4).\nStep 2: 4p + 4q = 4(p + q) -> always a multiple of 4 (e.g., 12 + 16 = 28).\nStep 3: (4p + 2) + (4q + 2) = 4(p + q + 1) -> always a multiple of 4 (e.g., 6 + 10 = 16).\nStep 4: 4p + (4q + 2) = 4(p + q) + 2 -> never a multiple of 4 (leaves remainder 2, e.g., 12 + 6 = 18).\nAnswer: (i) 4(p+q) -> multiple of 4 (e.g. 12+16=28); (ii) 4(p+q+1) -> multiple of 4 (e.g. 2+6=8); (iii) 4(p+q)+2 -> NOT a multiple of 4, remainder 2 (e.g. 12+6=18).",
            ],
            [
                'name' => '[Board S3] Q33. Complete the divisibility check for 639210, 429714, 2856, and 406839 across divisors 2, 3, 4, 5, 6, 8, 9, 10, 11.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['639210: 2,3,5,6,10,11; 429714: 2,3,6,9; 2856: 2,3,4,6,8; 406839: 3 only', true],
                    ['639210: 2,3,4,5,6,10; 429714: 2,3,6,9,11; 2856: 2,3,4,6; 406839: 3,9', false],
                    ['639210: 2,3,5,6,9,10,11; 429714: 2,3,6; 2856: 2,4,8; 406839: none', false],
                    ['639210: 2,5,10; 429714: 2,3,6,9; 2856: 2,3,4,6,8,11; 406839: 3', false],
                ],
                'solution' => "Step 1: 639210: ends in 0 (2,5,10), sum 21 (3,6), alt sum 0−1+2−9+3−6 = −11 (11); not 4, 8, 9.\nStep 2: 429714: even (2), sum 27 (3,6,9); not 4, 5, 8, 10, 11.\nStep 3: 2856: 856÷8=107 (2,4,8), sum 21 (3,6); not 5, 9, 10, 11.\nStep 4: 406839: odd, sum 30 (3 only); alt sum 9−3+8−6+0−4 = 4 (not 11).\nAnswer: 639210: 2,3,5,6,10,11; 429714: 2,3,6,9; 2856: 2,3,4,6,8; 406839: 3 only",
            ],
            [
                'name' => '[Board S3] Q34. State the exact relationship between the digital root of a number and the remainder when the number is divided by (a) 9 and (b) 3.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Mod 9: root 9 -> rem 0, root < 9 -> rem = root; (b) Mod 3: root 3,6,9 -> rem 0; root 1,4,7 -> rem 1; root 2,5,8 -> rem 2.', true],
                    ['Digital root always equals the remainder mod 9 even when root is 9.', false],
                    ['Digital root 2, 5, 8 gives remainder 1 when divided by 3.', false],
                    ['Parity of a number determines its digital root.', false],
                ],
                'solution' => "Step 1: Mod 9: if digital root is 9, remainder is 0; if digital root < 9, remainder equals the digital root.\nStep 2: Mod 3: since 9 is a multiple of 3, remainder mod 3 equals remainder of the digital root mod 3: {3,6,9} -> 0, {1,4,7} -> 1, {2,5,8} -> 2.\nAnswer: (a) Mod 9: root 9 -> rem 0, root < 9 -> rem = root; (b) Mod 3: root 3,6,9 -> rem 0; root 1,4,7 -> rem 1; root 2,5,8 -> rem 2.",
            ],
            [
                'name' => '[Board S3] Q35. Find all pairs (a, b) such that 48a23b is a multiple of 18, and all pairs (p, q) such that 3p7q8 is divisible by 44.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['18: (1,0),(8,2),(6,4),(4,6),(2,8); 44: (7,0),(5,2),(3,4),(1,6)', true],
                    ['18: (1,0),(8,2),(6,4),(4,6); 44: (7,0),(5,2),(3,4)', false],
                    ['18: (0,1),(2,8),(4,6),(6,4),(8,2); 44: (0,7),(2,5),(4,3),(6,1)', false],
                    ['18: (1,0),(8,2),(6,4),(4,6),(2,8); 44: (8,0),(6,2),(4,4),(2,6)', false],
                ],
                'solution' => "Step 1: 48a23b multiple of 18 -> b ∈ {0,2,4,6,8} and 17+a+b ≡ 0 (mod 9) -> (1,0), (8,2), (6,4), (4,6), (2,8).\nStep 2: 3p7q8 multiple of 44 -> q ∈ {0,2,4,6,8} and 18−(p+q) = 11 -> p+q = 7 -> (7,0), (5,2), (3,4), (1,6).\nAnswer: 18: (1,0),(8,2),(6,4),(4,6),(2,8); 44: (7,0),(5,2),(3,4),(1,6)",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study — Remainders Without Division: Given 4779 ≡ 5 (mod 7) and 661 ≡ 3 (mod 7), what are the remainders when (a) 4779 + 661, (b) 4779 − 661, and (c) 2 × 4779 are divided by 7?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 1, (b) 2, (c) 3', true],
                    ['(a) 8, (b) 2, (c) 10', false],
                    ['(a) 1, (b) 5, (c) 3', false],
                    ['(a) 2, (b) 1, (c) 3', false],
                ],
                'solution' => "Step 1: (a) 5 + 3 = 8 = 7 + 1 -> remainder 1.\nStep 2: (b) 5 − 3 = 2 -> remainder 2.\nStep 3: (c) 2 × 5 = 10 = 7 + 3 -> remainder 3.\nAnswer: (a) 1, (b) 2, (c) 3",
            ],
            [
                'name' => '[Board S3] Q37. Case Study — Cryptarithm Detective: In WOW × 5 = MEOW, explain why W must be 5 and O must be 7.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['W × 5 ends in W (so W = 5 since W ≠ 0); then 50×O + 25 ends in O5, which holds only when O = 7 (375), giving 575 × 5 = 2875.', true],
                    ['W = 0 because 0 × 5 = 0.', false],
                    ['W = 5 and O = 2 giving 525 × 5 = 2625.', false],
                    ['W = 5 and O = 9 giving 595 × 5 = 2975.', false],
                ],
                'solution' => "Step 1: WOW × 5 has units digit W, and W ≠ 0 (leading digit), so W = 5.\nStep 2: 5O5 × 5 = 2500 + 50×O + 25. For the tens digit to be O, 5×O + 2 must end in O -> O = 7 (5×7+2 = 37).\nStep 3: 575 × 5 = 2875 -> M = 2, E = 8.\nAnswer: W × 5 ends in W (so W = 5 since W ≠ 0); then 50×O + 25 ends in O5, which holds only when O = 7 (375), giving 575 × 5 = 2875.",
            ],
            [
                'name' => '[Board S3] Q38. Case Study — Navakankari (Nine Men’s Morris): In the Puzzle Time board game Navakankari (p. 135), each player starts with 9 pawns. How many total pawns are on the board once all pawns are placed, and when does a player win?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['18 pawns total (if none removed); a player wins when the opponent has fewer than 3 pawns or has no legal move.', true],
                    ['9 pawns total; a player wins when the opponent has 5 pawns left.', false],
                    ['12 pawns total; a player wins by forming one diagonal line.', false],
                    ['18 pawns total; a player wins only when opponent has 0 pawns.', false],
                ],
                'solution' => "Step 1: Each of the 2 players starts with 9 pawns (total 18), taking turns placing them on intersections to form horizontal or vertical lines of 3.\nStep 2: A player wins if the opponent is reduced to fewer than 3 pawns or cannot make a move.\nAnswer: 18 pawns total (if none removed); a player wins when the opponent has fewer than 3 pawns or has no legal move.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-3',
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
