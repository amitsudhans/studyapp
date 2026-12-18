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

class Class8MathsChapter5NumberPlayBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. How many distinct expressions can be formed by placing "+" and "−" signs between 4 given numbers a, b, c, d (keeping the order a, b, c, d)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['16', false],
                    ['6', false],
                ],
                'solution' => "Step 1: There are 3 gaps between 4 numbers, each with 2 choices (+ or −).\nStep 2: Total expressions = 2 × 2 × 2 = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S2] Q2. If you change "+b" to "−b" in the expression a + b − c − d, by how much does the value change?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2b (an even number)', true],
                    ['b', false],
                    ['b + c', false],
                    ['1', false],
                ],
                'solution' => "Step 1: (a + b − c − d) − (a − b − c − d) = 2b.\nStep 2: Since 2b has factor 2, the parity never changes.\nAnswer: 2b (an even number)",
            ],
            [
                'name' => '[Board S2] Q3. Which of the following expressions is EVEN without needing to multiply it out?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 × 347 × 3', true],
                    ['119 × 303', false],
                    ['513^3', false],
                    ['809 + 214', false],
                ],
                'solution' => "Step 1: 4 × 347 × 3 has an even factor (4), so the product is even.\nStep 2: odd × odd (119×303), odd^3 (513^3), and odd + even (809+214) are all odd.\nAnswer: 4 × 347 × 3",
            ],
            [
                'name' => '[Board S2] Q4. What is the remainder when 4p + (4q + 2) is divided by 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['1', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 4p + (4q + 2) = 4(p + q) + 2.\nStep 2: Divided by 4, it leaves remainder 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q5. If a number is divisible by both 9 and 4, it MUST be divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['72', false],
                    ['24', false],
                    ['18 only', false],
                ],
                'solution' => "Step 1: LCM(9, 4) = 36, so any common multiple of 9 and 4 is a multiple of 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S2] Q6. Which expression also generates all numbers leaving remainder 3 when divided by 5 (for k ≥ 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5k − 2', true],
                    ['5k − 3', false],
                    ['3k + 2', false],
                    ['5k + 2', false],
                ],
                'solution' => "Step 1: For k = 1, 2, 3, 4, 5: 5k − 2 gives 3, 8, 13, 18, 23.\nAnswer: 5k − 2",
            ],
            [
                'name' => '[Board S2] Q7. Which of the following statements is ALWAYS TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The sum of a multiple of 6 and a multiple of 9 is a multiple of 3', true],
                    ['The sum of two even numbers is a multiple of 3', false],
                    ['If a number is not divisible by 18, it is not divisible by 9', false],
                    ['The sum of a multiple of 6 and a multiple of 3 is a multiple of 9', false],
                ],
                'solution' => "Step 1: 6x + 9y = 3(2x + 3y), which always has 3 as a factor.\nAnswer: The sum of a multiple of 6 and a multiple of 9 is a multiple of 3",
            ],
            [
                'name' => '[Board S2] Q8. What is the remainder when 427 is divided by 9 using the place-value remainder shortcut?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['7', false],
                    ['2', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Add the digits: 4 + 2 + 7 = 13.\nStep 2: Add again: 1 + 3 = 4, so remainder is 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q9. Which of the following numbers is divisible by 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['857076', true],
                    ['481', false],
                    ['158', false],
                    ['2856', false],
                ],
                'solution' => "Step 1: Alternating sum from units digit for 857076: 6 − 7 + 0 − 7 + 5 − 8 = −11, which is a multiple of 11.\nAnswer: 857076",
            ],
            [
                'name' => '[Board S2] Q10. When 328105 is divided by 11, what is the remainder?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 (i.e. 3 less than a multiple of 11)', true],
                    ['3', false],
                    ['0', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Alternating sum from units digit: +5 − 0 + 1 − 8 + 2 − 3 = −3.\nStep 2: Being 3 less than a multiple of 11 means remainder 11 − 3 = 8.\nAnswer: 8 (i.e. 3 less than a multiple of 11)",
            ],
            [
                'name' => '[Board S2] Q11. What is the digital root of any multiple of 9 (for positive integers)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['0', false],
                    ['3', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Repeating digit sums of any positive multiple of 9 always reduce to 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S2] Q12. Which ancient Indian mathematician’s work Mahāsiddhānta (c. 950 CE) mentions computing digital roots to check arithmetic calculations?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Aryabhata II', true],
                    ['Brahmagupta', false],
                    ['Al-Khwārizmī', false],
                    ['Mahaviracharya', false],
                ],
                'solution' => "Step 1: As noted on p. 131, Aryabhata II's Mahāsiddhānta (c. 950 CE) describes digital roots for checking arithmetic.\nAnswer: Aryabhata II",
            ],
            [
                'name' => '[Board S2] Q13. In the cryptarithm PQ × 8 = RS (distinct letters for distinct digits), what is PQ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 (12 × 8 = 96)', true],
                    ['10 (10 × 8 = 80)', false],
                    ['11 (11 × 8 = 88)', false],
                    ['13 (13 × 8 = 104)', false],
                ],
                'solution' => "Step 1: 10×8=80 repeats 0; 11×8=88 repeats P=Q=1; 13×8=104 is 3 digits.\nStep 2: 12 × 8 = 96 has all 4 digits distinct (1, 2, 9, 6).\nAnswer: 12 (12 × 8 = 96)",
            ],
            [
                'name' => '[Board S2] Q14. In the cryptarithm JK × 6 = KKK, what are J and K?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['J = 7, K = 4', true],
                    ['J = 4, K = 7', false],
                    ['J = 6, K = 4', false],
                    ['J = 8, K = 4', false],
                ],
                'solution' => "Step 1: K × 6 ends in K -> K ∈ {2, 4, 6, 8}.\nStep 2: Try K = 4: 444 ÷ 6 = 74, so J = 7, K = 4.\nAnswer: J = 7, K = 4",
            ],
            [
                'name' => '[Board S2] Q15. If abcdef is a multiple of 6, then badcef is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always a multiple of 6', true],
                    ['Never a multiple of 6', false],
                    ['Only sometimes a multiple of 6', false],
                    ['Only divisible by 3, not 2', false],
                ],
                'solution' => "Step 1: Both abcdef and badcef end in the same units digit f (so both are even).\nStep 2: Both have the exact same digits, so the digit sum is still divisible by 3.\nStep 3: Divisible by 2 and 3 -> always a multiple of 6.\nAnswer: Always a multiple of 6",
            ],
            [
                'name' => '[Board S2] Q16. The product of 4 consecutive integers is ALWAYS a multiple of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['48', false],
                    ['36', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Among 4 consecutive integers, there is a multiple of 4, another even number (multiple of 2), and a multiple of 3.\nStep 2: Product is divisible by 2 × 3 × 4 = 24 (e.g., 1×2×3×4 = 24).\nAnswer: 24",
            ],
            [
                'name' => '[Board S2] Q17. Which of the following numbers is a multiple of 36 between 45,000 and 47,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45036', true],
                    ['45018', false],
                    ['45024', false],
                    ['45040', false],
                ],
                'solution' => "Step 1: Multiple of 36 = multiple of 4 and 9.\nStep 2: 45036 ends in 36 (divisible by 4) and digit sum = 4+5+0+3+6 = 18 (divisible by 9).\nAnswer: 45036",
            ],
            [
                'name' => '[Board S2] Q18. What is the digital root of a number whose remainder upon division by 9 is 7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['2', false],
                    ['9', false],
                    ['1', false],
                ],
                'solution' => "Step 1: For any number not divisible by 9, its digital root equals its remainder when divided by 9.\nAnswer: 7",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): Checking divisibility by 4 and 6 is NOT sufficient to check divisibility by 24. Reason (R): The number 12 is divisible by both 4 and 6, yet 12 is not divisible by 24.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 12 is a counterexample: 12 ÷ 4 = 3 and 12 ÷ 6 = 2, but 12 is not divisible by 24.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): Some multiples of 11 do NOT remain multiples of 11 when doubled. Reason (R): Doubling 11k gives 22k = 11 × (2k).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Since 2 × (11k) = 11 × (2k), EVERY multiple of 11 remains a multiple of 11 when doubled (Assertion A is false).\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Write two algebraic expressions that ALWAYS give an even number and one that does NOT always give an even number, with an example and non-example for the third.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Always even: 2a+2b and 13k−5k (=8k); Not always even: x^2+2 (x=6 -> 38 even, x=3 -> 11 odd)', true],
                    ['Always even: x^2+2 and b^2+1; Not always even: 4m+2n', false],
                    ['Always even: 3g+5h and 2a+2b; Not always even: 4k×3j', false],
                    ['Always even: 6m−3n and 2u−4v', false],
                ],
                'solution' => "Step 1: 2a + 2b = 2(a + b) and 13k − 5k = 8k = 2(4k) are always even.\nStep 2: x^2 + 2 is even when x = 6 (38), but odd when x = 3 (11).\nAnswer: Always even: 2a+2b and 13k−5k (=8k); Not always even: x^2+2 (x=6 -> 38 even, x=3 -> 11 odd)",
            ],
            [
                'name' => '[Board S2] Q22. Find the digital roots of consecutive multiples of (i) 3 and (ii) 6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 3, 6, 9, 3, 6, 9, ...; (ii) 6, 3, 9, 6, 3, 9, ...', true],
                    ['(i) 3, 3, 3, ...; (ii) 6, 6, 6, ...', false],
                    ['(i) 1, 2, 3, ...; (ii) 2, 4, 6, ...', false],
                    ['(i) 9, 6, 3, ...; (ii) 1, 3, 5, ...', false],
                ],
                'solution' => "Step 1: Multiples of 3 (3, 6, 9, 12, 15, 18...) have digital roots 3, 6, 9 repeating.\nStep 2: Multiples of 6 (6, 12, 18, 24, 30, 36...) have digital roots 6, 3, 9 repeating.\nAnswer: (i) 3, 6, 9, 3, 6, 9, ...; (ii) 6, 3, 9, 6, 3, 9, ...",
            ],
            [
                'name' => '[Board S2] Q23. Check divisibility of 990 and 275 by 2, 3, 5, 9, 10, and 11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['990 is divisible by 2, 3, 5, 9, 10, 11; 275 is divisible by 5 and 11 only', true],
                    ['990 is divisible by 2, 3, 5, 10 only; 275 is divisible by 5 only', false],
                    ['990 is divisible by all; 275 is divisible by 3, 5, 11', false],
                    ['990 is not divisible by 11; 275 is divisible by 5 and 11', false],
                ],
                'solution' => "Step 1: 990 ends in 0 (div by 2, 5, 10), digit sum 18 (div by 3, 9), alternating sum 0−9+9 = 0 (div by 11).\nStep 2: 275 ends in 5 (div by 5, not 2 or 10), digit sum 14 (not 3 or 9), alternating sum 5−7+2 = 0 (div by 11).\nAnswer: 990 is divisible by 2, 3, 5, 9, 10, 11; 275 is divisible by 5 and 11 only",
            ],
            [
                'name' => '[Board S2] Q24. Solve: (i) L2N × 2 = 2NP and (ii) XY × 4 = ZX.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) L = 1, N = 5, P = 0; (ii) X = 2, Y = 3, Z = 9', true],
                    ['(i) L = 1, N = 4, P = 8; (ii) X = 2, Y = 3, Z = 9', false],
                    ['(i) L = 1, N = 5, P = 0; (ii) X = 1, Y = 8, Z = 7', false],
                    ['(i) L = 2, N = 5, P = 0; (ii) X = 2, Y = 4, Z = 9', false],
                ],
                'solution' => "Step 1: (i) L2N × 2 = 2NP: L = 1 (since 200+...), 2×2=4+carry -> N = 5, so 125 × 2 = 250 -> P = 0.\nStep 2: (ii) XY × 4 = ZX: 2-digit × 4 = 2-digit -> X = 1 or 2; 4×Y ends in X (even), so X = 2, Y = 3 -> 23 × 4 = 92 -> Z = 9.\nAnswer: (i) L = 1, N = 5, P = 0; (ii) X = 2, Y = 3, Z = 9",
            ],
            [
                'name' => '[Board S2] Q25. Find three consecutive numbers such that the first is a multiple of 2, the second a multiple of 3, and the third a multiple of 4. How often do such triples occur?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2, 3, 4 (next: 14, 15, 16); repeats every 12 numbers (LCM of 2, 3, 4)', true],
                    ['4, 5, 6; repeats every 24 numbers', false],
                    ['2, 3, 4; repeats every 6 numbers', false],
                    ['6, 7, 8; repeats every 12 numbers', false],
                ],
                'solution' => "Step 1: Smallest triple is 2, 3, 4.\nStep 2: Adding LCM(2, 3, 4) = 12 preserves all three divisibilities, giving 14, 15, 16, then 26, 27, 28, ...\nAnswer: 2, 3, 4 (next: 14, 15, 16); repeats every 12 numbers (LCM of 2, 3, 4)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Using algebra, explain why the divisibility shortcuts for 10, 5, and 2 depend only on the units digit a of a number ...dcba.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['In ... + 1000d + 100c + 10b + a, every term except a is a multiple of 10 (and hence also of 5 and 2), so divisibility by 10, 5, or 2 depends solely on a.', true],
                    ['Only the tens digit b matters for divisibility by 5 and 2.', false],
                    ['100c is not divisible by 5.', false],
                    ['Because every digit a, b, c, d is divisible by 2.', false],
                ],
                'solution' => "Step 1: Expand N = ... + 1000d + 100c + 10b + a = 10(... + 100d + 10c + b) + a.\nStep 2: Since 10 is divisible by 10, 5, and 2, the first part is always divisible by 10, 5, and 2.\nStep 3: Thus N is divisible by 10 (iff a = 0), by 5 (iff a = 0 or 5), and by 2 (iff a is even).\nAnswer: In ... + 1000d + 100c + 10b + a, every term except a is a multiple of 10 (and hence also of 5 and 2), so divisibility by 10, 5, or 2 depends solely on a.",
            ],
            [
                'name' => '[Board S2] Q27. List all numbers between 600 and 700 that have a digital root of 5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['608, 617, 626, 635, 644, 653, 662, 671, 680, 689, 698', true],
                    ['605, 614, 623, 632, 641, 650', false],
                    ['608, 617, 626, 635, 644, 653, 662, 671, 680', false],
                    ['608, 618, 628, 638, 648, 658, 668, 678, 688, 698', false],
                ],
                'solution' => "Step 1: A number between 600 and 700 has digital root 5 iff its remainder mod 9 is 5 (digit sum = 14 or 23).\nStep 2: Starting from 608 (6+0+8=14) and adding 9 repeatedly gives: 608, 617, 626, 635, 644, 653, 662, 671, 680, 689, 698.\nAnswer: 608, 617, 626, 635, 644, 653, 662, 671, 680, 689, 698",
            ],
            [
                'name' => '[Board S2] Q28. Examine Snehal’s claim: "A number leaving remainder 8 by 12 plus a number 4 short of a multiple of 12 is always a multiple of 8." Justify with algebra and a counterexample.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['False: a = 12n + 8 and b = 12m − 4 give a + b = 12(n+m) + 4 = 12k + 4; for k = 2, 28 is not a multiple of 8.', true],
                    ['True: 8 + 4 = 12, which is divisible by 8.', false],
                    ['False: a + b = 12k + 8, which is always a multiple of 8.', false],
                    ['True: for k = 1, 16 is a multiple of 8.', false],
                ],
                'solution' => "Step 1: Let a = 12n + 8 and b = 12m − 4.\nStep 2: Sum a + b = 12(n + m) + 4 = 12k + 4.\nStep 3: For k = 1, 12(1) + 4 = 16 (multiple of 8), but for k = 2, 12(2) + 4 = 28 (NOT a multiple of 8).\nAnswer: False: a = 12n + 8 and b = 12m − 4 give a + b = 12(n+m) + 4 = 12k + 4; for k = 2, 28 is not a multiple of 8.",
            ],
            [
                'name' => '[Board S2] Q29. When is the sum of two multiples of 3 a multiple of 6, and when is it not? Generalise using algebra.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3m + 3n = 3(m + n); it is a multiple of 6 iff (m + n) is even (i.e., m and n are both even or both odd).', true],
                    ['3m + 3n is always a multiple of 6.', false],
                    ['It is a multiple of 6 only when m and n are both multiples of 6.', false],
                    ['It is never a multiple of 6.', false],
                ],
                'solution' => "Step 1: Let the two multiples of 3 be 3m and 3n.\nStep 2: Sum = 3m + 3n = 3(m + n).\nStep 3: For 3(m + n) to be divisible by 6, (m + n) must be a multiple of 2 (even), which happens iff m and n have the same parity.\nAnswer: 3m + 3n = 3(m + n); it is a multiple of 6 iff (m + n) is even (i.e., m and n are both even or both odd).",
            ],
            [
                'name' => '[Board S2] Q30. Write five multiples of 36 between 45,000 and 47,000, explaining the shortcut used.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['45036, 45072, 45108, 45144, 45180 (must be divisible by both 4 and 9)', true],
                    ['45000, 45036, 45072, 45108, 45144', false],
                    ['45018, 45054, 45090, 45126, 45162', false],
                    ['45036, 45066, 45096, 45126, 45156', false],
                ],
                'solution' => "Step 1: A multiple of 36 is divisible by both 4 and 9 (LCM(4,9)=36).\nStep 2: 45000 is divisible by 9 (4+5=9) and 4, so 45000 is a multiple of 36; strictly between 45,000 and 47,000 we add 36 repeatedly.\nStep 3: First five: 45036, 45072, 45108, 45144, 45180.\nAnswer: 45036, 45072, 45108, 45144, 45180 (must be divisible by both 4 and 9)",
            ],
            [
                'name' => '[Board S2] Q31. Solve the cryptarithms: (i) AB × 5 = BC and (ii) PP × QQ = PRP.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) A = 1, B = 9, C = 5 (19×5=95); (ii) P = 2, Q = 1, R = 4 (22×11=242)', true],
                    ['(i) A = 1, B = 5, C = 5; (ii) P = 2, Q = 1, R = 4', false],
                    ['(i) A = 1, B = 9, C = 5; (ii) P = 1, Q = 2, R = 4', false],
                    ['(i) A = 2, B = 9, C = 5; (ii) P = 3, Q = 1, R = 3', false],
                ],
                'solution' => "Step 1: (i) AB × 5 = BC: 2-digit × 5 = 2-digit -> A = 1; B × 5 ends in C (0 or 5, and C ≠ B). Trying B = 9 gives 19 × 5 = 95 -> C = 5.\nStep 2: (ii) PP × QQ = PRP: P = 2, Q = 1 gives 22 × 11 = 242 -> R = 4.\nAnswer: (i) A = 1, B = 9, C = 5 (19×5=95); (ii) P = 2, Q = 1, R = 4 (22×11=242)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Explain why the divisibility shortcut for 11 works using place-value remainders (1, 10, 100, 1000...), and test it on 320185.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 = 11×0+1, 10 = 11×1−1, 100 = 11×9+1, 1000 = 11×91−1 (alternating +1, −1); for 320185: (2+1+5) − (3+0+8) = 8 − 11 = −3 (not divisible, remainder 8).', true],
                    ['All powers of 10 leave remainder 1 when divided by 11.', false],
                    ['For 320185, alternating sum is 0, so it is divisible by 11.', false],
                    ['1000 = 11×90 + 10, so only the last two digits matter.', false],
                ],
                'solution' => "Step 1: Powers of 10 alternate 1 more and 1 less than multiples of 11: 1 = 0+1, 10 = 11−1, 100 = 99+1, 1000 = 1001−1.\nStep 2: Excess sum (1, 100, 10000 places) for 320185 = 5 + 1 + 2 = 8.\nStep 3: Short sum (10, 1000, 100000 places) = 8 + 0 + 3 = 11.\nStep 4: Difference = 8 − 11 = −3 (3 short of / 8 more than a multiple of 11), so not divisible by 11 (remainder 8).\nAnswer: 1 = 11×0+1, 10 = 11×1−1, 100 = 11×9+1, 1000 = 11×91−1 (alternating +1, −1); for 320185: (2+1+5) − (3+0+8) = 8 − 11 = −3 (not divisible, remainder 8).",
            ],
            [
                'name' => '[Board S2] Q33. Classify all five statements from Figure it Out (p. 122, Q3) as Always True, Sometimes True, or Never True: (i) sum of 2 even numbers is mult of 3; (ii) not div by 18 -> not div by 9; (iii) two not div by 6 -> sum not div by 6; (iv) mult of 6 + mult of 9 = mult of 3; (v) mult of 6 + mult of 3 = mult of 9.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Sometimes, (ii) Sometimes, (iii) Sometimes, (iv) Always, (v) Sometimes', true],
                    ['(i) Never, (ii) Always, (iii) Sometimes, (iv) Always, (v) Sometimes', false],
                    ['(i) Sometimes, (ii) Sometimes, (iii) Always, (iv) Always, (v) Never', false],
                    ['All five are Sometimes True.', false],
                ],
                'solution' => "Step 1: (i) Sometimes True: 2+4=6 (yes), 2+6=8 (no).\nStep 2: (ii) Sometimes True: 30 (no to both), 27 (not div by 18, but div by 9).\nStep 3: (iii) Sometimes True: 9+11=20 (no), 8+10=18 (yes).\nStep 4: (iv) Always True: 6x+9y = 3(2x+3y).\nStep 5: (v) Sometimes True: 18+9=27 (yes), 12+9=21 (no).\nAnswer: (i) Sometimes, (ii) Sometimes, (iii) Sometimes, (iv) Always, (v) Sometimes",
            ],
            [
                'name' => '[Board S2] Q34. State the four general divisibility properties summarised in Chapter 5 (p. 134), and verify using prime factorisation why divisibility by 3 and 8 implies divisibility by 24.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) a|b -> a|multiples of b? No: if a is div by b, all multiples of a are div by b; (2) a is div by all factors of b; (3) b divides m & n -> b divides m±n; (4) a div by b & c -> div by LCM(b,c); LCM(3,8) = 3×2^3 = 24.', true],
                    ['(4) says a is always divisible by b×c even if b and c share factors.', false],
                    ['4 and 6 work for 24 because 4×6=24.', false],
                    ['Multiples of a are only divisible by a, not by factors of a.', false],
                ],
                'solution' => "Step 1: Four properties: (1) If a is divisible by b, all multiples of a are divisible by b; (2) a is divisible by all factors of b; (3) If b divides m and n, b divides m + n and m − n; (4) If a is divisible by b and c, a is divisible by LCM(b, c).\nStep 2: Prime factorisation of 3 is 3 and of 8 is 2^3 (no common prime factors).\nStep 3: Thus LCM(3, 8) = 3 × 8 = 24, whereas LCM(4, 6) = 2^2 × 3 = 12.\nAnswer: (1) a|b -> a|multiples of b? No: if a is div by b, all multiples of a are div by b; (2) a is div by all factors of b; (3) b divides m & n -> b divides m±n; (4) a div by b & c -> div by LCM(b,c); LCM(3,8) = 3×2^3 = 24.",
            ],
            [
                'name' => '[Board S2] Q35. Explore when the sum of ANY three integers n1, n2, n3 is divisible by 3 by examining all possible remainder cases modulo 3.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Remainders can be 0, 1, or 2; sum is divisible by 3 iff the three remainders add up to 0, 3, or 6 (either all three equal: 0+0+0, 1+1+1, 2+2+2; or all three distinct: 0+1+2).', true],
                    ['Only when all three numbers are multiples of 3.', false],
                    ['Only when all three numbers are odd.', false],
                    ['Sum of any three integers is always divisible by 3.', false],
                ],
                'solution' => "Step 1: Dividing any integer by 3 gives remainder R ∈ {0, 1, 2}.\nStep 2: Case I (all distinct): {0, 1, 2} -> 0 + 1 + 2 = 3 (divisible by 3).\nStep 3: Case II (all equal): 0+0+0=0, 1+1+1=3, 2+2+2=6 (all divisible by 3).\nStep 4: Any other combination (e.g. 0, 0, 1 or 1, 1, 2) sums to 1, 2, 4, or 5 (not divisible by 3).\nAnswer: Remainders can be 0, 1, or 2; sum is divisible by 3 iff the three remainders add up to 0, 3, or 6 (either all three equal: 0+0+0, 1+1+1, 2+2+2; or all three distinct: 0+1+2).",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study — Adding 11 Repeatedly: A student starts with 10 and repeatedly adds 11: 10, 21, 32, 43, 54, 65, 76, 87, 98, 109, 120... Write the sequence of digital roots and describe the pattern.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['1, 3, 5, 7, 9, 2, 4, 6, 8, 1, 3... (each step adds 2 modulo 9, cycling through all 9 non-zero digits)', true],
                    ['1, 2, 3, 4, 5, 6, 7, 8, 9, 1...', false],
                    ['1, 1, 1, 1...', false],
                    ['2, 4, 6, 8, 1, 3, 5, 7, 9...', false],
                ],
                'solution' => "Step 1: 10->1, 21->3, 32->5, 43->7, 54->9, 65->11->2, 76->13->4, 87->15->6, 98->17->8, 109->10->1, 120->3.\nStep 2: Because 11 = 9 + 2, adding 11 adds 2 to the digital root (wrapping around 9).\nAnswer: 1, 3, 5, 7, 9, 2, 4, 6, 8, 1, 3... (each step adds 2 modulo 9, cycling through all 9 non-zero digits)",
            ],
            [
                'name' => '[Board S2] Q37. Case Study — Sreelatha’s Digit-Shuffle Conjecture: Sreelatha takes a multiple of 9 and reverses (or shuffles) its digits. Will the new number always be a multiple of 9? What if she takes a multiple of 11 and shuffles its digits arbitrarily?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Always true for 9 (digit sum stays the same under any shuffle); NOT always true for 11 (e.g. 121 is divisible by 11, but 112 is not).', true],
                    ['Always true for both 9 and 11.', false],
                    ['False for 9 and true for 11.', false],
                    ['False for both 9 and 11.', false],
                ],
                'solution' => "Step 1: Divisibility by 9 depends only on the sum of digits, which does not change when digits are reversed or shuffled -> Always true for 9.\nStep 2: Divisibility by 11 depends on alternating positions, so shuffling can break it (e.g., 121 is 11×11, but 112 is not divisible by 11).\nAnswer: Always true for 9 (digit sum stays the same under any shuffle); NOT always true for 11 (e.g. 121 is divisible by 11, but 112 is not).",
            ],
            [
                'name' => '[Board S2] Q38. Case Study — Remainder Puzzle (p. 123, Q8): A number N leaves remainder 2 by 3, 3 by 4, and 4 by 5. Find the smallest two positive such numbers.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['59 and 119', true],
                    ['59 and 61', false],
                    ['29 and 59', false],
                    ['60 and 120', false],
                ],
                'solution' => "Step 1: Since each remainder is 1 less than its divisor, N + 1 is a multiple of LCM(3, 4, 5) = 60.\nStep 2: First two multiples of 60 are 60 and 120.\nStep 3: Subtracting 1 gives 59 and 119.\nAnswer: 59 and 119",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-2',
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
