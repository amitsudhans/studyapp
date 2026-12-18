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

class Class8MathsChapter5NumberPlayBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. When any 4 consecutive numbers are chosen and "+" and "−" signs are placed between them in any of the 8 possible ways, what is ALWAYS true about the resulting value?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It always has even parity', true],
                    ['It is always positive', false],
                    ['It is always a multiple of 4', false],
                    ['It always has odd parity', false],
                ],
                'solution' => "Step 1: Among 4 consecutive integers, two are odd and two are even.\nStep 2: Changing any '+' to '−' changes the sum by 2×(that number), which is even, so all 8 combinations share the same parity as a+b+c+d (odd+even+odd+even = even).\nAnswer: It always has even parity",
            ],
            [
                'name' => '[Board S1] Q2. Without computing, which of the following arithmetic expressions is ODD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['708 − 477', true],
                    ['43 + 37', false],
                    ['672 − 348', false],
                    ['543 − 479', false],
                ],
                'solution' => "Step 1: odd + odd = even (43+37, 543−479) and even − even = even (672−348).\nStep 2: even − odd = odd, so 708 − 477 is odd.\nAnswer: 708 − 477",
            ],
            [
                'name' => '[Board S1] Q3. Which algebraic expression ALWAYS gives an even number for ALL integer values of the variables?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4m + 2n', true],
                    ['x^2 + 2', false],
                    ['6m − 3n', false],
                    ['b^2 + 1', false],
                ],
                'solution' => "Step 1: 4m + 2n = 2(2m + n), which always has 2 as a factor.\nStep 2: The others can be odd (e.g. x=1 -> 3, n=1,m=0 -> −3, b=0 -> 1).\nAnswer: 4m + 2n",
            ],
            [
                'name' => '[Board S1] Q4. When are two even numbers guaranteed to add up to a multiple of 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['When both are multiples of 4, OR both leave remainder 2 when divided by 4', true],
                    ['Only when both are multiples of 4', false],
                    ['Only when one is a multiple of 4 and the other leaves remainder 2', false],
                    ['Never, unless one of them is 0', false],
                ],
                'solution' => "Step 1: 4p + 4q = 4(p + q) is a multiple of 4.\nStep 2: (4p + 2) + (4q + 2) = 4(p + q + 1) is also a multiple of 4.\nStep 3: Mixing 4p + (4q + 2) leaves remainder 2.\nAnswer: When both are multiples of 4, OR both leave remainder 2 when divided by 4",
            ],
            [
                'name' => '[Board S1] Q5. If a number A is divisible by both 6 and 4, which statement is ALWAYS true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A is divisible by 12', true],
                    ['A is divisible by 24', false],
                    ['A is divisible by 8', false],
                    ['A is divisible by 18', false],
                ],
                'solution' => "Step 1: If A is divisible by k and m, it must be divisible by LCM(k, m).\nStep 2: LCM(6, 4) = 12 (e.g., 12 itself is divisible by 6 and 4, not by 24).\nAnswer: A is divisible by 12",
            ],
            [
                'name' => '[Board S1] Q6. Which algebraic expression captures all numbers that leave a remainder of 3 when divided by 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5k + 3 (for integer k ≥ 0)', true],
                    ['3k + 5', false],
                    ['5k − 3', false],
                    ['3k − 5', false],
                ],
                'solution' => "Step 1: Multiples of 5 are 5k.\nStep 2: Numbers 3 more than a multiple of 5 are 5k + 3 (e.g., 3, 8, 13, 18, 23...).\nAnswer: 5k + 3 (for integer k ≥ 0)",
            ],
            [
                'name' => '[Board S1] Q7. The sum of four consecutive numbers is 34. What are these numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7, 8, 9, 10', true],
                    ['6, 7, 8, 9', false],
                    ['8, 9, 10, 11', false],
                    ['5, 6, 7, 8', false],
                ],
                'solution' => "Step 1: Let the numbers be n, n+1, n+2, n+3. Sum = 4n + 6 = 34.\nStep 2: 4n = 28 -> n = 7, so the numbers are 7, 8, 9, 10.\nAnswer: 7, 8, 9, 10",
            ],
            [
                'name' => '[Board S1] Q8. What is the smallest number that leaves a remainder of 2 when divided by 3, 3 when divided by 4, and 4 when divided by 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['59', true],
                    ['61', false],
                    ['29', false],
                    ['119', false],
                ],
                'solution' => "Step 1: Each remainder is 1 less than its divisor (3−1=2, 4−1=3, 5−1=4).\nStep 2: Thus the number is 1 less than a common multiple of 3, 4, 5.\nStep 3: LCM(3, 4, 5) = 60, so smallest such number = 60 − 1 = 59.\nAnswer: 59",
            ],
            [
                'name' => '[Board S1] Q9. Which of the following numbers is divisible by 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['405', true],
                    ['123', false],
                    ['8888', false],
                    ['93547', false],
                ],
                'solution' => "Step 1: Check digit sums: 4+0+5 = 9 (divisible by 9).\nStep 2: 1+2+3=6, 8×4=32, 9+3+5+4+7=28 (none divisible by 9).\nAnswer: 405",
            ],
            [
                'name' => '[Board S1] Q10. What is the smallest multiple of 9 that has NO odd digits?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['288', true],
                    ['248', false],
                    ['882', false],
                    ['208', false],
                ],
                'solution' => "Step 1: Even digits are 0, 2, 4, 6, 8, so the digit sum must be an even multiple of 9 (at least 18).\nStep 2: No 2-digit even number has digit sum 18 (max 8+8=16).\nStep 3: Smallest 3-digit combination summing to 18 is (2, 8, 8) -> 288.\nAnswer: 288",
            ],
            [
                'name' => '[Board S1] Q11. Which of the following numbers is divisible by 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90904', true],
                    ['158', false],
                    ['841', false],
                    ['5529', false],
                ],
                'solution' => "Step 1: Alternating sum from units digit for 90904: 4 − 0 + 9 − 0 + 9 = 22, which is a multiple of 11.\nStep 2: Hence 90904 is divisible by 11.\nAnswer: 90904",
            ],
            [
                'name' => '[Board S1] Q12. To check whether a number is divisible by 24, which pair of divisibility checks works?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Divisible by 3 AND divisible by 8', true],
                    ['Divisible by 4 AND divisible by 6', false],
                    ['Divisible by 2 AND divisible by 12', false],
                    ['Divisible by 2 AND divisible by 3', false],
                ],
                'solution' => "Step 1: Since LCM(3, 8) = 24 (they share no common factors > 1), checking 3 and 8 guarantees divisibility by 24.\nStep 2: LCM(4, 6) = 12, so 12 passes 4 and 6 without being divisible by 24.\nAnswer: Divisible by 3 AND divisible by 8",
            ],
            [
                'name' => '[Board S1] Q13. What is the digital root of the number 489710?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['9', false],
                    ['1', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 4 + 8 + 9 + 7 + 1 + 0 = 29.\nStep 2: 2 + 9 = 11.\nStep 3: 1 + 1 = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S1] Q14. What is the digital root of 9a + 36b + 13 for any non-negative integers a and b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['9', false],
                    ['1', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Rewrite 9a + 36b + 13 = 9(a + 4b + 1) + 4.\nStep 2: Since 9(a + 4b + 1) is a multiple of 9, its remainder mod 9 is 0, leaving remainder 4.\nStep 3: Thus the digital root is 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q15. In the cryptarithm A1 + 1B = B0, what are the values of A and B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A = 7, B = 9', true],
                    ['A = 9, B = 7', false],
                    ['A = 8, B = 9', false],
                    ['A = 6, B = 8', false],
                ],
                'solution' => "Step 1: Units column: 1 + B ends in 0, so B = 9 (carry 1).\nStep 2: Tens column: 1 + A + 1 = B = 9 -> A = 7.\nStep 3: Check: 71 + 19 = 90.\nAnswer: A = 7, B = 9",
            ],
            [
                'name' => '[Board S1] Q16. If 31z5 is a multiple of 9 (where z is a single digit), what are all possible values of z?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 or 9', true],
                    ['0 only', false],
                    ['9 only', false],
                    ['3 or 6', false],
                ],
                'solution' => "Step 1: Sum of digits = 3 + 1 + z + 5 = 9 + z.\nStep 2: For 9 + z to be a multiple of 9 with 0 ≤ z ≤ 9, z can be 0 (sum 9) or 9 (sum 18).\nAnswer: 0 or 9",
            ],
            [
                'name' => '[Board S1] Q17. The middle number in a sequence of 5 consecutive even numbers is 5p. What are the other four numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5p − 4, 5p − 2, 5p + 2, 5p + 4', true],
                    ['5p − 2, 5p − 1, 5p + 1, 5p + 2', false],
                    ['3p, 4p, 6p, 7p', false],
                    ['5p − 8, 5p − 4, 5p + 4, 5p + 8', false],
                ],
                'solution' => "Step 1: Consecutive even numbers differ by 2.\nStep 2: Stepping down and up by 2 from 5p gives 5p − 4, 5p − 2, 5p, 5p + 2, 5p + 4.\nAnswer: 5p − 4, 5p − 2, 5p + 2, 5p + 4",
            ],
            [
                'name' => '[Board S1] Q18. Which Venn diagram relationship correctly represents the multiples of 4, 8, and 32?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Multiples of 32 inside Multiples of 8, which is inside Multiples of 4', true],
                    ['Multiples of 4 inside Multiples of 8 inside Multiples of 32', false],
                    ['Three disjoint circles', false],
                    ['Multiples of 8 and 32 overlapping partially outside Multiples of 4', false],
                ],
                'solution' => "Step 1: Every multiple of 32 is a multiple of 8, and every multiple of 8 is a multiple of 4.\nStep 2: Therefore, Multiples of 32 ⊂ Multiples of 8 ⊂ Multiples of 4.\nAnswer: Multiples of 32 inside Multiples of 8, which is inside Multiples of 4",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): The product of any three consecutive integers is always a multiple of 6. Reason (R): Among any three consecutive integers, there is at least one multiple of 2 and one multiple of 3.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Three consecutive integers always contain at least one even number (multiple of 2) and one multiple of 3.\nStep 2: Since LCM(2, 3) = 6, their product is always a multiple of 6.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): When you add an odd number to an even number, you sometimes get a multiple of 6. Reason (R): All multiples of 6 are even numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Odd + Even = Odd, whereas every multiple of 6 is even, so the sum can NEVER be a multiple of 6 (Assertion A is false).\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. If p is the greatest of five consecutive numbers, express the other four numbers in terms of p.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['p − 1, p − 2, p − 3, p − 4', true],
                    ['p + 1, p + 2, p + 3, p + 4', false],
                    ['p − 2, p − 4, p − 6, p − 8', false],
                    ['p − 1, p − 2, p + 1, p + 2', false],
                ],
                'solution' => "Step 1: Consecutive integers decrease by 1 as we step backward from the greatest number p.\nStep 2: The other four numbers are p − 1, p − 2, p − 3, and p − 4.\nAnswer: p − 1, p − 2, p − 3, p − 4",
            ],
            [
                'name' => '[Board S1] Q22. Find the multiple of 9 closest to 6000, and state how many multiples of 9 lie between 4300 and 4400.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Closest to 6000 is 6003; 11 multiples between 4300 and 4400', true],
                    ['Closest to 6000 is 5994; 10 multiples between 4300 and 4400', false],
                    ['Closest to 6000 is 6003; 12 multiples between 4300 and 4400', false],
                    ['Closest to 6000 is 6009; 11 multiples between 4300 and 4400', false],
                ],
                'solution' => "Step 1: 6 + 0 + 0 + 0 = 6, so 6000 leaves remainder 6 mod 9; adding 3 gives 6003 (distance 3 vs 5994 distance 6).\nStep 2: Multiples of 9 between 4300 and 4400 start at 4302 (4302 = 9×478) and end at 4392 (9×488): 488 − 478 + 1 = 11.\nAnswer: Closest to 6000 is 6003; 11 multiples between 4300 and 4400",
            ],
            [
                'name' => '[Board S1] Q23. When divided by 7, 661 leaves remainder 3 and 4779 leaves remainder 5. Without full division, find the remainders when (i) 4779 + 661 and (ii) 4779 − 661 are divided by 7.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) Remainder 1, (ii) Remainder 2', true],
                    ['(i) Remainder 8, (ii) Remainder 2', false],
                    ['(i) Remainder 2, (ii) Remainder 1', false],
                    ['(i) Remainder 1, (ii) Remainder 5', false],
                ],
                'solution' => "Step 1: Write 4779 = 7p + 5 and 661 = 7q + 3.\nStep 2: (i) 4779 + 661 = 7(p + q) + 8 = 7(p + q + 1) + 1 -> remainder 1.\nStep 3: (ii) 4779 − 661 = 7(p − q) + 2 -> remainder 2.\nAnswer: (i) Remainder 1, (ii) Remainder 2",
            ],
            [
                'name' => '[Board S1] Q24. Solve the cryptarithms: (i) AB + 37 = 6A and (ii) UT × 3 = PUT.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) A = 2, B = 5; (ii) U = 5, T = 0, P = 1', true],
                    ['(i) A = 3, B = 5; (ii) U = 5, T = 0, P = 1', false],
                    ['(i) A = 2, B = 5; (ii) U = 4, T = 5, P = 1', false],
                    ['(i) A = 2, B = 7; (ii) U = 5, T = 0, P = 2', false],
                ],
                'solution' => "Step 1: For AB + 37 = 6A: try B + 7 ending in A. With A = 2, B = 5: 25 + 37 = 62.\nStep 2: For UT × 3 = PUT: T × 3 ends in T -> T = 0 or 5; with T = 0 and U = 5, 50 × 3 = 150 -> P = 1, U = 5, T = 0.\nAnswer: (i) A = 2, B = 5; (ii) U = 5, T = 0, P = 1",
            ],
            [
                'name' => '[Board S1] Q25. The digital root of an 8-digit number is 5. What will be the digital root of 10 more than that number?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6', true],
                    ['15', false],
                    ['5', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Adding 10 adds 1 + 0 = 1 to the digit sum.\nStep 2: Thus the digital root increases by 1: 5 + 1 = 6 (e.g., 40000001 + 10 = 40000011 -> root 6).\nAnswer: 6",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Find an algebraic expression for all numbers that leave remainder 2 when divided by 3 AND remainder 2 when divided by 4, and list the first three positive such numbers (> 2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12n + 2; first three > 2 are 14, 26, 38', true],
                    ['7n + 2; first three > 2 are 9, 16, 23', false],
                    ['12n + 4; first three > 2 are 16, 28, 40', false],
                    ['12n − 2; first three > 2 are 10, 22, 34', false],
                ],
                'solution' => "Step 1: Let the number be x. Then x − 2 is divisible by both 3 and 4.\nStep 2: LCM(3, 4) = 12, so x − 2 = 12n -> x = 12n + 2.\nStep 3: For n = 1, 2, 3: 14, 26, 38.\nAnswer: 12n + 2; first three > 2 are 14, 26, 38",
            ],
            [
                'name' => '[Board S1] Q27. Using the shortcut for divisibility by 11, find the remainders when (i) 158, (ii) 841, and (iii) 5529 are divided by 11.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 4, (ii) 5, (iii) 7', true],
                    ['(i) 7, (ii) 6, (iii) 4', false],
                    ['(i) 4, (ii) 6, (iii) 7', false],
                    ['(i) 0, (ii) 5, (iii) 7', false],
                ],
                'solution' => "Step 1: (i) 158: +8 − 5 + 1 = 4 -> remainder 4.\nStep 2: (ii) 841: +1 − 4 + 8 = 5 -> remainder 5.\nStep 3: (iii) 5529: +9 − 2 + 5 − 5 = 7 -> remainder 7.\nAnswer: (i) 4, (ii) 5, (iii) 7",
            ],
            [
                'name' => '[Board S1] Q28. Find all possible pairs of digits (a, b) such that the 6-digit number 48a23b is a multiple of 18.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(1, 0), (8, 2), (6, 4), (4, 6), (2, 8)', true],
                    ['(1, 0), (7, 2), (5, 4), (3, 6), (1, 8)', false],
                    ['(0, 1), (2, 8), (4, 6), (6, 4), (8, 2)', false],
                    ['(1, 0), (8, 2), (6, 4), (4, 6)', false],
                ],
                'solution' => "Step 1: Multiple of 18 means divisible by both 2 and 9, so b ∈ {0, 2, 4, 6, 8}.\nStep 2: Digit sum = 4 + 8 + a + 2 + 3 + b = 17 + a + b must be a multiple of 9.\nStep 3: Testing each even b gives: b=0 -> a=1; b=2 -> a=8; b=4 -> a=6; b=6 -> a=4; b=8 -> a=2.\nAnswer: (1, 0), (8, 2), (6, 4), (4, 6), (2, 8)",
            ],
            [
                'name' => '[Board S1] Q29. Solve the cryptarithms: (i) ON + ON + ON = PO and (ii) QR + QR + QR = PRR.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) N = 1, O = 3, P = 9; (ii) Q = 8, R = 5, P = 2', true],
                    ['(i) N = 2, O = 3, P = 9; (ii) Q = 8, R = 5, P = 2', false],
                    ['(i) N = 1, O = 3, P = 9; (ii) Q = 5, R = 8, P = 2', false],
                    ['(i) N = 5, O = 1, P = 4; (ii) Q = 7, R = 5, P = 2', false],
                ],
                'solution' => "Step 1: For 3 × ON = PO: 3 × N ends in O and 3 × O ≤ 9. Trying N=1, O=3 gives 31 × 3 = 93 -> P = 9.\nStep 2: For 3 × QR = PRR: 3 × R ends in R -> R = 5 (since 3×5 = 15, carry 1). Then 3Q + 1 ends in 5 -> Q = 8 (3×8+1 = 25), giving 85 × 3 = 255 -> P = 2.\nAnswer: (i) N = 1, O = 3, P = 9; (ii) Q = 8, R = 5, P = 2",
            ],
            [
                'name' => '[Board S1] Q30. Determine whether each statement is Always True, Sometimes True, or Never True: (i) Sum of a multiple of 6 and a multiple of 9 is a multiple of 3; (ii) Sum of a multiple of 6 and a multiple of 3 is a multiple of 9; (iii) 8(7b − 3) − 4(11b + 1) is a multiple of 12.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) Always True, (ii) Sometimes True, (iii) Never True', true],
                    ['(i) Always True, (ii) Always True, (iii) Never True', false],
                    ['(i) Sometimes True, (ii) Sometimes True, (iii) Always True', false],
                    ['(i) Always True, (ii) Never True, (iii) Sometimes True', false],
                ],
                'solution' => "Step 1: (i) 6x + 9y = 3(2x + 3y) -> Always True.\nStep 2: (ii) 18 + 9 = 27 (multiple of 9), but 12 + 9 = 21 (not multiple of 9) -> Sometimes True.\nStep 3: (iii) 8(7b − 3) − 4(11b + 1) = 56b − 24 − 44b − 4 = 12b − 28 = 12(b − 2) − 4, which leaves remainder −4 (or 8) mod 12 -> Never True.\nAnswer: (i) Always True, (ii) Sometimes True, (iii) Never True",
            ],
            [
                'name' => '[Board S1] Q31. Tathagat writes numbers leaving remainder 2 when divided by 6. He claims the sum of any three such numbers is always a multiple of 6. Prove or disprove his claim.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['True: (6a+2) + (6b+2) + (6c+2) = 6(a+b+c) + 6 = 6(a+b+c+1), which is always a multiple of 6.', true],
                    ['False: 2 + 2 + 2 = 6, but 8 + 8 + 14 = 30 is not divisible by 6.', false],
                    ['True only when a = b = c.', false],
                    ['False: the remainder is 4.', false],
                ],
                'solution' => "Step 1: Represent any three such numbers as 6a + 2, 6b + 2, and 6c + 2.\nStep 2: Add them: 6a + 6b + 6c + 6 = 6(a + b + c + 1).\nStep 3: Since 6 is a factor, Tathagat's claim is Always True.\nAnswer: True: (6a+2) + (6b+2) + (6c+2) = 6(a+b+c) + 6 = 6(a+b+c+1), which is always a multiple of 6.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Using place-value expansion, explain why the divisibility shortcut for 9 works on 7309, and find the remainder of 7309 ÷ 9.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['7309 = (7×999 + 3×99 + 0×9 + 9×0) + (7+3+0+9) = multiple of 9 + 19; 1+9=10 -> 1+0=1, so remainder is 1.', true],
                    ['7309 = multiple of 9 + 7; remainder is 7.', false],
                    ['7309 is divisible by 9 because it ends in 9.', false],
                    ['7309 leaves remainder 3 when divided by 9.', false],
                ],
                'solution' => "Step 1: Write 1000 = 999+1, 100 = 99+1, 10 = 9+1, 1 = 0+1.\nStep 2: 7309 = 7(999+1) + 3(99+1) + 0(9+1) + 9(0+1) = (7×999 + 3×99) + (7 + 3 + 0 + 9).\nStep 3: The first bracket is a multiple of 9, and the digit sum is 19.\nStep 4: Repeat: 1 + 9 = 10 -> 1 + 0 = 1, so 7309 ÷ 9 leaves remainder 1.\nAnswer: 7309 = (7×999 + 3×99 + 0×9 + 9×0) + (7+3+0+9) = multiple of 9 + 19; 1+9=10 -> 1+0=1, so remainder is 1.",
            ],
            [
                'name' => '[Board S1] Q33. Find all possible pairs of digits (p, q) such that the 5-digit number 3p7q8 is divisible by 44.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(7, 0), (5, 2), (3, 4), (1, 6)', true],
                    ['(0, 7), (2, 5), (4, 3), (6, 1)', false],
                    ['(7, 0), (5, 2), (3, 4), (1, 6), (9, 8)', false],
                    ['(8, 0), (6, 2), (4, 4), (2, 6)', false],
                ],
                'solution' => "Step 1: Divisible by 44 means divisible by 4 and 11 (since LCM(4,11)=44).\nStep 2: For 4, last two digits q8 must be divisible by 4 -> q ∈ {0, 2, 4, 6, 8}.\nStep 3: For 11, (8 + 7 + 3) − (p + q) = 18 − (p + q) must be 0 or a multiple of 11.\nStep 4: p + q = 18 is impossible since max p = 9 and max q = 8 (9+8=17). So 18 − (p + q) = 11 -> p + q = 7.\nStep 5: With q ∈ {0, 2, 4, 6, 8}, valid pairs (p, q) are (7, 0), (5, 2), (3, 4), (1, 6).\nAnswer: (7, 0), (5, 2), (3, 4), (1, 6)",
            ],
            [
                'name' => '[Board S1] Q34. Explain why the product of (a) 2 consecutive integers is always a multiple of 2, (b) 3 consecutive integers is a multiple of 6, (c) 4 consecutive integers is a multiple of 24, and (d) 5 consecutive integers is a multiple of 120.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2 consec: ≥1 multiple of 2; 3 consec: ≥1 mult of 2 & 3 (2×3=6); 4 consec: ≥1 mult of 4, another even (2), & mult of 3 (24); 5 consec: also includes mult of 5 (24×5=120).', true],
                    ['Only works when the first integer is 1.', false],
                    ['4 consecutive integers are only guaranteed to be a multiple of 12.', false],
                    ['5 consecutive integers are only guaranteed to be a multiple of 60.', false],
                ],
                'solution' => "Step 1: Among 2 consecutive integers, one is even -> multiple of 2.\nStep 2: Among 3 consecutive integers, at least one is even and one is a multiple of 3 -> multiple of 2×3 = 6.\nStep 3: Among 4 consecutive integers, one is a multiple of 4, another distinct one is even (giving 2×4 = 8), and at least one is a multiple of 3 -> multiple of 8×3 = 24.\nStep 4: Among 5 consecutive integers, there is also a multiple of 5 -> multiple of 24×5 = 120.\nAnswer: 2 consec: ≥1 multiple of 2; 3 consec: ≥1 mult of 2 & 3 (2×3=6); 4 consec: ≥1 mult of 4, another even (2), & mult of 3 (24); 5 consec: also includes mult of 5 (24×5=120).",
            ],
            [
                'name' => '[Board S1] Q35. Solve both cryptarithms: (i) EF × E = GGG and (ii) WOW × 5 = MEOW.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) E = 3, F = 7, G = 1 (37×3=111); (ii) W = 5, O = 7, M = 2, E = 8 (575×5=2875)', true],
                    ['(i) E = 3, F = 7, G = 1; (ii) W = 5, O = 2, M = 2, E = 6', false],
                    ['(i) E = 7, F = 3, G = 2; (ii) W = 5, O = 7, M = 2, E = 8', false],
                    ['(i) E = 4, F = 7, G = 8; (ii) W = 5, O = 9, M = 2, E = 9', false],
                ],
                'solution' => "Step 1: (i) GGG = 111 × G = 3 × 37 × G. Since EF × E has 1-digit E, E = 3, F = 7, G = 1 (37 × 3 = 111).\nStep 2: (ii) WOW × 5 ends in W, so W = 5 (since W ≠ 0). Then 5O5 × 5 = 2500 + 50×O + 25 = ME O 5.\nStep 3: 50×O + 25 ends in O5 -> O = 7 (50×7 + 25 = 375), giving 575 × 5 = 2875 -> M = 2, E = 8.\nAnswer: (i) E = 3, F = 7, G = 1 (37×3=111); (ii) W = 5, O = 7, M = 2, E = 8 (575×5=2875)",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study — The Pebble Jar Riddle (p. 122, Q5): A jar holds fewer than 100 pebbles. Grouping by 3 leaves 1, pairing by 2 leaves 1, grouping by 5 leaves 1, and grouping by 7 leaves 0. How many pebbles are in the jar?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['91 pebbles', true],
                    ['61 pebbles', false],
                    ['31 pebbles', false],
                    ['49 pebbles', false],
                ],
                'solution' => "Step 1: Remainder 1 when divided by 3, 2, and 5 means p − 1 is a multiple of LCM(3, 2, 5) = 30.\nStep 2: Candidates < 100 are 31, 61, 91.\nStep 3: Only 91 is divisible by 7 (91 = 7 × 13).\nAnswer: 91 pebbles",
            ],
            [
                'name' => '[Board S1] Q37. Case Study — Digital Root Club Riddle (p. 130): "I’m made of digits, each tiniest and odd, my digits count, their sum, my root — all point to the largest odd single-digit." What is the number and its Indian-system name?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['11,11,11,111 (Eleven crore eleven lakh eleven thousand one hundred eleven)', true],
                    ['9,99,99,999 (Nine crore ninety-nine lakh ninety-nine thousand nine hundred ninety-nine)', false],
                    ['1,11,11,111 (One crore eleven lakh eleven thousand one hundred eleven)', false],
                    ['3,33,33,333', false],
                ],
                'solution' => "Step 1: Tiniest odd digit = 1; largest odd single-digit = 9.\nStep 2: Having 9 digits all equal to 1 gives digit count = 9, digit sum = 9, and digital root = 9.\nStep 3: The number is 11,11,11,111 (Eleven crore eleven lakh eleven thousand one hundred eleven).\nAnswer: 11,11,11,111 (Eleven crore eleven lakh eleven thousand one hundred eleven)",
            ],
            [
                'name' => '[Board S1] Q38. Case Study — Reversing a 6-Digit Number: Find a 6-digit number divisible by 15 whose digit-reversal is divisible by 6, and explain why the last digit CANNOT be 0.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['200025 (or 200055); last digit f cannot be 0 because reversing would give 0edcba (a 5-digit number), so f = 5 and first digit a is even (2,4,6,8) with digit sum divisible by 3.', true],
                    ['200010; last digit is 0.', false],
                    ['100025; first digit can be 1.', false],
                    ['500025; last digit is 5 and first digit is 5.', false],
                ],
                'solution' => "Step 1: Divisible by 15 -> divisible by 3 and 5, so units digit f = 0 or 5.\nStep 2: If f = 0, reversing gives a leading 0 (not a 6-digit number), so f = 5.\nStep 3: Reversed number must be divisible by 6 (2 and 3), so original first digit a must be even (2, 4, 6, 8) and digit sum divisible by 3, e.g., 200025 (reverse 520002).\nAnswer: 200025 (or 200055); last digit f cannot be 0 because reversing would give 0edcba (a 5-digit number), so f = 5 and first digit a is even (2,4,6,8) with digit sum divisible by 3.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-1',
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
