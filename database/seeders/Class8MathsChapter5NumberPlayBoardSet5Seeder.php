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

class Class8MathsChapter5NumberPlayBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Which of the following expressions is ALWAYS even for any integers m and q?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4m + 2q', true],
                    ['3m + 5q', false],
                    ['m^2 + 2', false],
                    ['q^2 + 1', false],
                ],
                'solution' => "Step 1: 4m + 2q = 2(2m + q), which always has 2 as a factor.\nAnswer: 4m + 2q",
            ],
            [
                'name' => '[Board S5] Q2. What is the parity of 809 + 214?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Odd', true],
                    ['Even', false],
                    ['Multiple of 4', false],
                    ['Zero', false],
                ],
                'solution' => "Step 1: 809 is odd and 214 is even.\nStep 2: odd + even = odd.\nAnswer: Odd",
            ],
            [
                'name' => '[Board S5] Q3. Which of the following pairs of even numbers adds up to a number that is NOT a multiple of 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 and 6', true],
                    ['12 and 16', false],
                    ['6 and 10', false],
                    ['22 and 6', false],
                ],
                'solution' => "Step 1: 12 is a multiple of 4, while 6 leaves remainder 2.\nStep 2: 12 + 6 = 18, which is NOT a multiple of 4.\nAnswer: 12 and 6",
            ],
            [
                'name' => '[Board S5] Q4. If a number is divisible by 9, then it is ALWAYS divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 3, and 9', true],
                    ['18', false],
                    ['6', false],
                    ['27', false],
                ],
                'solution' => "Step 1: Every multiple of 9 is divisible by all factors of 9 (1, 3, and 9).\nAnswer: 1, 3, and 9",
            ],
            [
                'name' => '[Board S5] Q5. Which of the following statements is NEVER TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Adding an odd number to an even number gives a multiple of 6', true],
                    ['Adding two multiples of 8 gives a multiple of 8', false],
                    ['Adding two even numbers gives a multiple of 3', false],
                    ['Adding two numbers not divisible by 6 gives a multiple of 6', false],
                ],
                'solution' => "Step 1: Odd + Even = Odd, whereas every multiple of 6 is even, so it is Never True.\nAnswer: Adding an odd number to an even number gives a multiple of 6",
            ],
            [
                'name' => '[Board S5] Q6. Which number is divisible by 6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['186', true],
                    ['38', false],
                    ['225', false],
                    ['64', false],
                ],
                'solution' => "Step 1: 186 is even (divisible by 2) and 1 + 8 + 6 = 15 (divisible by 3).\nStep 2: Therefore 186 = 6 × 31 is divisible by 6.\nAnswer: 186",
            ],
            [
                'name' => '[Board S5] Q7. What is the remainder when 90904 is divided by 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['4', false],
                    ['9', false],
                    ['2', false],
                ],
                'solution' => "Step 1: Alternating sum from units digit: +4 − 0 + 9 − 0 + 9 = 22 (a multiple of 11).\nStep 2: Remainder is 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S5] Q8. What is the digital root of 691?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['3', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 6 + 9 + 1 = 16 -> 1 + 6 = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S5] Q9. If a number is divisible by 9, what is its digital root?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['0', false],
                    ['3', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Any positive multiple of 9 has digital root 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q10. In the cryptarithm AB × 5 = BC (distinct letters), what is C?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['0', false],
                    ['9', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 19 × 5 = 95, so A = 1, B = 9, C = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q11. In the cryptarithm XY × 4 = ZX, what is X + Y + Z?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['12', false],
                    ['15', false],
                    ['11', false],
                ],
                'solution' => "Step 1: 23 × 4 = 92 -> X = 2, Y = 3, Z = 9.\nStep 2: X + Y + Z = 2 + 3 + 9 = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S5] Q12. Which of the following pairs (p, q) makes 3p7q8 divisible by 44?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(5, 2)', true],
                    ['(2, 5)', false],
                    ['(4, 4)', false],
                    ['(6, 2)', false],
                ],
                'solution' => "Step 1: q = 2 gives last two digits 28 (divisible by 4).\nStep 2: p + q = 5 + 2 = 7 gives 18 − 7 = 11 (divisible by 11).\nAnswer: (5, 2)",
            ],
            [
                'name' => '[Board S5] Q13. The product of two consecutive integers is ALWAYS a multiple of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
                'solution' => "Step 1: One of any two consecutive integers is even, so their product is always a multiple of 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q14. Which of the following numbers is a multiple of 36?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45108', true],
                    ['45100', false],
                    ['45112', false],
                    ['45118', false],
                ],
                'solution' => "Step 1: 45108 ends in 08 (divisible by 4) and digit sum 4+5+1+0+8 = 18 (divisible by 9).\nAnswer: 45108",
            ],
            [
                'name' => '[Board S5] Q15. What is the multiple of 9 closest to 6000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6003', true],
                    ['5994', false],
                    ['6009', false],
                    ['5999', false],
                ],
                'solution' => "Step 1: 6003 is 3 away from 6000, whereas 5994 is 6 away.\nAnswer: 6003",
            ],
            [
                'name' => '[Board S5] Q16. If 48a23b is a multiple of 18 and a = 8, what must b be?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Digit sum = 17 + 8 + b = 25 + b.\nStep 2: Next multiple of 9 is 27 -> b = 2 (which is even, so divisible by 2 as well).\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q17. What is the sum of 5 consecutive even numbers if the middle number is 5p?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25p', true],
                    ['5p', false],
                    ['20p', false],
                    ['25p + 10', false],
                ],
                'solution' => "Step 1: (5p−4) + (5p−2) + 5p + (5p+2) + (5p+4) = 25p.\nAnswer: 25p",
            ],
            [
                'name' => '[Board S5] Q18. What is the digital root of 65 (when starting at 10 and repeatedly adding 11)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['9', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 6 + 5 = 11 -> 1 + 1 = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): If a number is divisible by 9, then any shuffle of its digits is also divisible by 9. Reason (R): Divisibility by 9 depends only on the sum of the digits, which does not change when digits are rearranged.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Rearranging digits leaves the digit sum unchanged, so multiples of 9 stay multiples of 9.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): If a number is divisible by 2 and 12, it must be divisible by 24. Reason (R): 12 is divisible by both 2 and 12.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: 12 is divisible by 2 and 12, yet 12 is NOT divisible by 24 (since LCM(2, 12) = 12), so Assertion (A) is false.\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Write 15 as a sum of consecutive natural numbers in three different ways.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7 + 8; 4 + 5 + 6; 1 + 2 + 3 + 4 + 5', true],
                    ['7 + 8; 3 + 5 + 7; 1 + 2 + 3 + 4 + 5', false],
                    ['6 + 9; 4 + 5 + 6; 2 + 3 + 4 + 6', false],
                    ['7 + 8; 4 + 5 + 6; 1 + 2 + 4 + 8', false],
                ],
                'solution' => "Step 1: Two terms: 7 + 8 = 15.\nStep 2: Three terms: 4 + 5 + 6 = 15.\nStep 3: Five terms: 1 + 2 + 3 + 4 + 5 = 15.\nAnswer: 7 + 8; 4 + 5 + 6; 1 + 2 + 3 + 4 + 5",
            ],
            [
                'name' => '[Board S5] Q22. Find the smallest multiple of 9 with no odd digits, and verify its digit sum.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['288 (digits 2, 8, 8 are all even; sum = 2 + 8 + 8 = 18)', true],
                    ['248 (sum = 14)', false],
                    ['280 (sum = 10)', false],
                    ['882 (sum = 18, not smallest)', false],
                ],
                'solution' => "Step 1: Since all digits are even, the digit sum must be an even multiple of 9 (at least 18).\nStep 2: Smallest combination of even digits summing to 18 is 2, 8, 8 -> 288.\nAnswer: 288 (digits 2, 8, 8 are all even; sum = 2 + 8 + 8 = 18)",
            ],
            [
                'name' => '[Board S5] Q23. Solve: (i) EF × E = GGG and (ii) UT × 3 = PUT.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) E=3, F=7, G=1; (ii) U=5, T=0, P=1', true],
                    ['(i) E=3, F=7, G=1; (ii) U=4, T=0, P=1', false],
                    ['(i) E=7, F=3, G=1; (ii) U=5, T=0, P=1', false],
                    ['(i) E=3, F=7, G=2; (ii) U=5, T=5, P=1', false],
                ],
                'solution' => "Step 1: 37 × 3 = 111 -> E=3, F=7, G=1.\nStep 2: 50 × 3 = 150 -> U=5, T=0, P=1.\nAnswer: (i) E=3, F=7, G=1; (ii) U=5, T=0, P=1",
            ],
            [
                'name' => '[Board S5] Q24. Check whether Deepak’s conjecture is true: "Some multiples of 11, when doubled, do not remain multiples of 11."',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['False: if n = 11k, then 2n = 22k = 11 × (2k), which is always a multiple of 11.', true],
                    ['True: 11 × 2 = 22 is a multiple of 11, but 33 × 2 = 66 is not.', false],
                    ['True for odd multiples of 11 only.', false],
                    ['False only for multiples of 22.', false],
                ],
                'solution' => "Step 1: Any multiple of 11 is n = 11k.\nStep 2: Doubling gives 2n = 2(11k) = 11(2k), which always has 11 as a factor.\nAnswer: False: if n = 11k, then 2n = 22k = 11 × (2k), which is always a multiple of 11.",
            ],
            [
                'name' => '[Board S5] Q25. Find the remainders when (i) 158 and (ii) 5529 are divided by 11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 4, (ii) 7', true],
                    ['(i) 7, (ii) 4', false],
                    ['(i) 5, (ii) 8', false],
                    ['(i) 4, (ii) 0', false],
                ],
                'solution' => "Step 1: (i) +8 − 5 + 1 = 4.\nStep 2: (ii) +9 − 2 + 5 − 5 = 7.\nAnswer: (i) 4, (ii) 7",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. If the sum of four consecutive numbers is 34, find the numbers using algebra, and verify that all 8 sign combinations (+ / −) of these numbers have even parity.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Numbers are 7, 8, 9, 10; 7+8+9+10 = 34 (even), and switching any sign changes the value by an even number (2×digit), so all 8 are even.', true],
                    ['Numbers are 6, 7, 8, 9; sum = 30.', false],
                    ['Numbers are 7, 8, 9, 10; half of the 8 combinations are odd.', false],
                    ['Numbers are 8, 9, 10, 11; sum = 38.', false],
                ],
                'solution' => "Step 1: n + (n+1) + (n+2) + (n+3) = 4n + 6 = 34 -> 4n = 28 -> n = 7 (numbers: 7, 8, 9, 10).\nStep 2: Their sum 34 is even, and flipping any '+' to '−' changes the result by 2×(that number), which is even.\nStep 3: Thus all 8 combinations are even.\nAnswer: Numbers are 7, 8, 9, 10; 7+8+9+10 = 34 (even), and switching any sign changes the value by an even number (2×digit), so all 8 are even.",
            ],
            [
                'name' => '[Board S5] Q27. Find all numbers between 600 and 700 that have a digital root of 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['606, 615, 624, 633, 642, 651, 660, 669, 678, 687, 696', true],
                    ['603, 612, 621, 630, 639, 648', false],
                    ['606, 615, 624, 633, 642, 651, 660', false],
                    ['601, 610, 619, 628, 637, 646, 655', false],
                ],
                'solution' => "Step 1: Digital root 3 in 600–700 means digit sum = 12 or 21.\nStep 2: Starting at 606 (sum 12) and adding 9 repeatedly: 606, 615, 624, 633, 642, 651, 660, 669, 678, 687, 696.\nAnswer: 606, 615, 624, 633, 642, 651, 660, 669, 678, 687, 696",
            ],
            [
                'name' => '[Board S5] Q28. Check divisibility of 128, 2856, and 3060 by 2, 4, 8, 3, and 9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['128: 2,4,8; 2856: 2,4,8,3; 3060: 2,4,3,9', true],
                    ['128: 2,4; 2856: 2,4,8,3,9; 3060: 2,4,8,3,9', false],
                    ['128: 2,4,8; 2856: 2,4,3; 3060: 2,4,3', false],
                    ['128: 2,4,8,3; 2856: 2,4,8; 3060: 2,4,8,3,9', false],
                ],
                'solution' => "Step 1: 128 = 2^7 (divisible by 2, 4, 8; sum 11, not 3 or 9).\nStep 2: 2856: 856÷8=107 (2, 4, 8), sum 21 (3, not 9).\nStep 3: 3060: ends 60 (2, 4; 060÷8 = 7.5 so not 8), sum 9 (3, 9).\nAnswer: 128: 2,4,8; 2856: 2,4,8,3; 3060: 2,4,3,9",
            ],
            [
                'name' => '[Board S5] Q29. Solve the cryptarithms: (i) A1 + 1B = B0, (ii) ON + ON + ON = PO, and (iii) JK × 6 = KKK.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) A=7, B=9; (ii) N=1, O=3, P=9; (iii) J=7, K=4', true],
                    ['(i) A=7, B=9; (ii) N=1, O=3, P=9; (iii) J=6, K=4', false],
                    ['(i) A=9, B=7; (ii) N=1, O=3, P=9; (iii) J=7, K=4', false],
                    ['(i) A=7, B=9; (ii) N=2, O=3, P=9; (iii) J=7, K=4', false],
                ],
                'solution' => "Step 1: (i) 71 + 19 = 90 -> A=7, B=9.\nStep 2: (ii) 31 × 3 = 93 -> N=1, O=3, P=9.\nStep 3: (iii) 74 × 6 = 444 -> J=7, K=4.\nAnswer: (i) A=7, B=9; (ii) N=1, O=3, P=9; (iii) J=7, K=4",
            ],
            [
                'name' => '[Board S5] Q30. Write the general algebraic form for numbers leaving remainder 2 when divided by both 3 and 4, and verify it for n = 1, 2, 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12n + 2; for n=1,2,3 -> 14, 26, 38 (each leaves remainder 2 by 3 and by 4)', true],
                    ['12n − 2; for n=1,2,3 -> 10, 22, 34', false],
                    ['7n + 2; for n=1,2,3 -> 9, 16, 23', false],
                    ['12n + 3; for n=1,2,3 -> 15, 27, 39', false],
                ],
                'solution' => "Step 1: x − 2 must be divisible by LCM(3, 4) = 12, so x = 12n + 2.\nStep 2: n=1 -> 14 (14=3×4+2=4×3+2); n=2 -> 26; n=3 -> 38.\nAnswer: 12n + 2; for n=1,2,3 -> 14, 26, 38 (each leaves remainder 2 by 3 and by 4)",
            ],
            [
                'name' => '[Board S5] Q31. When is the sum of two multiples of 3 a multiple of 6? Show one example where it is and one where it is not.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3m + 3n = 3(m+n) is a multiple of 6 iff m+n is even; e.g., 3+9 = 12 (yes), 3+6 = 9 (no).', true],
                    ['Always a multiple of 6; e.g. 6+12 = 18.', false],
                    ['Only when both are even; 3+9 = 12 is not a multiple of 6.', false],
                    ['Never a multiple of 6.', false],
                ],
                'solution' => "Step 1: 3m + 3n = 3(m + n) is divisible by 6 iff (m + n) is even.\nStep 2: Example (yes): m=1, n=3 -> 3 + 9 = 12 (multiple of 6).\nStep 3: Example (no): m=1, n=2 -> 3 + 6 = 9 (not a multiple of 6).\nAnswer: 3m + 3n = 3(m+n) is a multiple of 6 iff m+n is even; e.g., 3+9 = 12 (yes), 3+6 = 9 (no).",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Using place-value expansion, prove why the divisibility shortcuts for BOTH 9 and 11 work on any 4-digit number dcba.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['For 9: 1000=999+1, 100=99+1, 10=9+1 -> remainder = d+c+b+a; For 11: 1000=1001−1, 100=99+1, 10=11−1, 1=0+1 -> remainder = (a+c) − (b+d).', true],
                    ['Both 9 and 11 depend only on the sum a+b+c+d.', false],
                    ['Both 9 and 11 depend only on the units digit a.', false],
                    ['For 11, all powers of 10 are 1 more than a multiple of 11.', false],
                ],
                'solution' => "Step 1: For 9: 1000d + 100c + 10b + a = (999d + 99c + 9b) + (d + c + b + a), so 9 divides dcba iff 9 divides d+c+b+a.\nStep 2: For 11: 1000d + 100c + 10b + a = (1001d + 99c + 11b) + (a − b + c − d), so 11 divides dcba iff 11 divides (a + c) − (b + d).\nAnswer: For 9: 1000=999+1, 100=99+1, 10=9+1 -> remainder = d+c+b+a; For 11: 1000=1001−1, 100=99+1, 10=11−1, 1=0+1 -> remainder = (a+c) − (b+d).",
            ],
            [
                'name' => '[Board S5] Q33. Solve all four puzzles: (a) Pebble riddle (< 100, rem 1 by 2,3,5; rem 0 by 7); (b) Smallest number leaving rem 2 by 3, 3 by 4, 4 by 5; (c) Digital root of 9a+36b+13; (d) Digital root of 11,11,11,111.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 91, (b) 59, (c) 4, (d) 9', true],
                    ['(a) 61, (b) 59, (c) 4, (d) 9', false],
                    ['(a) 91, (b) 61, (c) 13, (d) 9', false],
                    ['(a) 91, (b) 59, (c) 9, (d) 1', false],
                ],
                'solution' => "Step 1: (a) LCM(2,3,5)k + 1 = 30k + 1 -> 31, 61, 91 -> 91 is divisible by 7.\nStep 2: (b) LCM(3,4,5) − 1 = 60 − 1 = 59.\nStep 3: (c) 9(a+4b+1) + 4 -> digital root 4.\nStep 4: (d) Nine 1s sum to 9 -> digital root 9.\nAnswer: (a) 91, (b) 59, (c) 4, (d) 9",
            ],
            [
                'name' => '[Board S5] Q34. Find all pairs (a, b) for 48a23b divisible by 18, and verify why 486234 is divisible by 18.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Pairs: (1,0), (8,2), (6,4), (4,6), (2,8); 486234 ends in 4 (div by 2) and digit sum = 4+8+6+2+3+4 = 27 (div by 9), so divisible by 18.', true],
                    ['Pairs: (1,0), (8,2), (6,4); 486234 has digit sum 18.', false],
                    ['Pairs: (1,0), (8,2), (6,4), (4,6), (2,8); 486234 is not divisible by 9.', false],
                    ['Only (6,4) works.', false],
                ],
                'solution' => "Step 1: Multiple of 18 requires even units digit b ∈ {0,2,4,6,8} and digit sum 17 + a + b divisible by 9.\nStep 2: Valid pairs: (1,0), (8,2), (6,4), (4,6), (2,8).\nStep 3: For 486234: ends in 4 (even) and 4+8+6+2+3+4 = 27 (multiple of 9), hence divisible by 18 (486234 = 18 × 27013).\nAnswer: Pairs: (1,0), (8,2), (6,4), (4,6), (2,8); 486234 ends in 4 (div by 2) and digit sum = 4+8+6+2+3+4 = 27 (div by 9), so divisible by 18.",
            ],
            [
                'name' => '[Board S5] Q35. Solve these four cryptarithms: (i) PQ × 8 = RS, (ii) BYE × 6 = RAY (find B and possible even Y), (iii) WOW × 5 = MEOW, and (iv) EF × E = GGG.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 12×8=96; (ii) B=1, Y ∈ {0, 2, 4, 6}; (iii) 575×5=2875; (iv) 37×3=111', true],
                    ['(i) 12×8=96; (ii) B=2, Y=8; (iii) 575×5=2875; (iv) 37×3=111', false],
                    ['(i) 10×8=80; (ii) B=1, Y=8; (iii) 525×5=2625; (iv) 37×3=111', false],
                    ['(i) 12×8=96; (ii) B=1, Y=2; (iii) 575×5=2875; (iv) 73×7=511', false],
                ],
                'solution' => "Step 1: (i) 12 × 8 = 96.\nStep 2: (ii) B = 1 (since 200×6 ≥ 1200) and Y < 7 (since 170×6 = 1020) and Y is even -> Y ∈ {0, 2, 4, 6}.\nStep 3: (iii) 575 × 5 = 2875.\nStep 4: (iv) 37 × 3 = 111.\nAnswer: (i) 12×8=96; (ii) B=1, Y ∈ {0, 2, 4, 6}; (iii) 575×5=2875; (iv) 37×3=111",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study — Checking Divisibility by 24 vs 12: A student tests whether 36 is divisible by 24 by checking 4 and 6. Since 36 is divisible by both 4 and 6, she concludes 36 is divisible by 24. Where is the flaw in her reasoning, and what is the correct test for 24?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['LCM(4, 6) = 12, not 24 (4 and 6 share factor 2); the correct test for 24 is divisibility by 3 AND 8 (since LCM(3, 8) = 24).', true],
                    ['She should check divisibility by 2 and 12 instead.', false],
                    ['36 IS divisible by 24.', false],
                    ['She should check divisibility by 4 and 8.', false],
                ],
                'solution' => "Step 1: 4 = 2^2 and 6 = 2 × 3 share a common factor of 2, so LCM(4, 6) = 12.\nStep 2: Checking 4 and 6 only guarantees divisibility by 12 (hence 12 and 36 pass without being divisible by 24).\nStep 3: Because 3 and 8 are coprime with LCM(3, 8) = 24, checking 3 and 8 is the correct test.\nAnswer: LCM(4, 6) = 12, not 24 (4 and 6 share factor 2); the correct test for 24 is divisibility by 3 AND 8 (since LCM(3, 8) = 24).",
            ],
            [
                'name' => '[Board S5] Q37. Case Study — Sum of Three Numbers Divisible by 3: Three friends pick numbers whose remainders when divided by 3 are (a) 0, 1, 2; (b) 2, 2, 2; and (c) 1, 1, 2. In which cases is their sum divisible by 3?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Cases (a) and (b) only (remainder sums 0+1+2 = 3 and 2+2+2 = 6; Case (c) gives 1+1+2 = 4, not divisible by 3)', true],
                    ['Case (a) only', false],
                    ['All three cases', false],
                    ['Cases (b) and (c) only', false],
                ],
                'solution' => "Step 1: (a) 0 + 1 + 2 = 3 (divisible by 3).\nStep 2: (b) 2 + 2 + 2 = 6 (divisible by 3).\nStep 3: (c) 1 + 1 + 2 = 4 (leaves remainder 1 mod 3, not divisible).\nAnswer: Cases (a) and (b) only (remainder sums 0+1+2 = 3 and 2+2+2 = 6; Case (c) gives 1+1+2 = 4, not divisible by 3)",
            ],
            [
                'name' => '[Board S5] Q38. Case Study — Consecutive Integers Product: Show that the product 14 × 15 × 16 × 17 is divisible by 24, and state the largest guaranteed divisor of the product of any 5 consecutive integers.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['14 (mult of 2), 15 (mult of 3), 16 (mult of 4) -> 2×3×4 = 24 divides 14×15×16×17; for 5 consecutive integers, largest guaranteed divisor is 120.', true],
                    ['Only 12 divides 14×15×16×17; for 5 consecutive integers, 60.', false],
                    ['24 divides it; for 5 consecutive integers, 240.', false],
                    ['48 divides it; for 5 consecutive integers, 120.', false],
                ],
                'solution' => "Step 1: In 14 × 15 × 16 × 17, 14 is divisible by 2, 15 by 3, and 16 by 4 (in fact 8), so 2 × 3 × 4 = 24 divides the product.\nStep 2: For any 5 consecutive integers, the product is guaranteed to be divisible by 1 × 2 × 3 × 4 × 5 = 120.\nAnswer: 14 (mult of 2), 15 (mult of 3), 16 (mult of 4) -> 2×3×4 = 24 divides 14×15×16×17; for 5 consecutive integers, largest guaranteed divisor is 120.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-5',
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
