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

class Class8MathsChapter6WeDistributeYetThingsMultiplyBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 6: We Distribute, Yet Things Multiply', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. In 23 × 27, if 27 is increased by 1, by how much does the product increase?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23', true],
                    ['27', false],
                    ['1', false],
                    ['50', false],
                ],
                'solution' => "Step 1: 23(27 + 1) = 23×27 + 23.\nStep 2: Increase = 23.\nAnswer: 23",
            ],
            [
                'name' => '[Board S2] Q2. Expand: (a − u)(b − v).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ab − ub − av + uv', true],
                    ['ab − ub − av − uv', false],
                    ['ab + ub + av + uv', false],
                    ['ab − uv', false],
                ],
                'solution' => "Step 1: (a − u)(b − v) = ab − ub − av + uv.\nAnswer: ab − ub − av + uv",
            ],
            [
                'name' => '[Board S2] Q3. What did Brahmagupta (628 CE, Verse 12.56) call fast multiplication using the distributive property?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ista-gunana', true],
                    ['asaṅkhyeya', false],
                    ['khaṇḍa-guṇanam only', false],
                    ['tallakshana', false],
                ],
                'solution' => "Step 1: Verse 12.55 calls it khaṇḍa-guṇanam (multiplication by parts), and Verse 12.56 refers to fast multiplication methods using distributivity as ista-gunana.\nAnswer: ista-gunana",
            ],
            [
                'name' => '[Board S2] Q4. What is 5678 × 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['62,458', true],
                    ['61,458', false],
                    ['62,358', false],
                    ['56,788', false],
                ],
                'solution' => "Step 1: 5678 × 11 = 56780 + 5678 = 62,458.\nAnswer: 62,458",
            ],
            [
                'name' => '[Board S2] Q5. What is 265,831 × 1001?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['266,096,831', true],
                    ['265,831,265', false],
                    ['266,095,831', false],
                    ['265,831,001', false],
                ],
                'solution' => "Step 1: 265831 × 1001 = 265831000 + 265831 = 266,096,831.\nAnswer: 266,096,831",
            ],
            [
                'name' => '[Board S2] Q6. Using Identity 1A, what is the value of 104^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,816', true],
                    ['10,416', false],
                    ['10,016', false],
                    ['10,804', false],
                ],
                'solution' => "Step 1: 104^2 = (100 + 4)^2 = 10000 + 800 + 16 = 10,816.\nAnswer: 10,816",
            ],
            [
                'name' => '[Board S2] Q7. Using Identity 1B, what is the value of 58^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3364', true],
                    ['3344', false],
                    ['3464', false],
                    ['3264', false],
                ],
                'solution' => "Step 1: 58^2 = (60 − 2)^2 = 3600 − 240 + 4 = 3364.\nAnswer: 3364",
            ],
            [
                'name' => '[Board S2] Q8. Using Identity 1C, what is 98 × 102?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9996', true],
                    ['9998', false],
                    ['10004', false],
                    ['9964', false],
                ],
                'solution' => "Step 1: (100 − 2)(100 + 2) = 10000 − 4 = 9996.\nAnswer: 9996",
            ],
            [
                'name' => '[Board S2] Q9. Which of the following expressions is equal to 2(5^2 + 6^2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(6 + 5)^2 + (6 − 5)^2 (= 11^2 + 1^2)', true],
                    ['(6 + 5)^2 − (6 − 5)^2', false],
                    ['11^2', false],
                    ['5^2 + 6^2', false],
                ],
                'solution' => "Step 1: Pattern 1: 2(a^2 + b^2) = (a + b)^2 + (a − b)^2.\nStep 2: 2(5^2 + 6^2) = 11^2 + 1^2 = 122.\nAnswer: (6 + 5)^2 + (6 − 5)^2 (= 11^2 + 1^2)",
            ],
            [
                'name' => '[Board S2] Q10. What is the expansion of (3j + 2k)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9j^2 + 12jk + 4k^2', true],
                    ['9j^2 + 4k^2', false],
                    ['9j^2 + 6jk + 4k^2', false],
                    ['3j^2 + 12jk + 2k^2', false],
                ],
                'solution' => "Step 1: (3j)^2 + 2(3j)(2k) + (2k)^2 = 9j^2 + 12jk + 4k^2.\nAnswer: 9j^2 + 12jk + 4k^2",
            ],
            [
                'name' => '[Board S2] Q11. What is the correct simplification of −3p(−5p + 2q)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15p^2 − 6pq', true],
                    ['p − 2q', false],
                    ['−15p^2 − 6pq', false],
                    ['15p^2 + 6pq', false],
                ],
                'solution' => "Step 1: (−3p)(−5p) + (−3p)(2q) = 15p^2 − 6pq.\nAnswer: 15p^2 − 6pq",
            ],
            [
                'name' => '[Board S2] Q12. Which algebraic expression represents "Two more than a square number"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['s^2 + 2', true],
                    ['(s + 2)^2', false],
                    ['2s^2', false],
                    ['2 + s', false],
                ],
                'solution' => "Step 1: A square number is s^2; two more than it is s^2 + 2.\nAnswer: s^2 + 2",
            ],
            [
                'name' => '[Board S2] Q13. Expand: (10a + b)(10c + d).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100ac + 10ad + 10bc + bd', true],
                    ['10ac + ad + bc + bd', false],
                    ['100ac + bd', false],
                    ['100ac + 10ab + 10cd + bd', false],
                ],
                'solution' => "Step 1: (10a)(10c) + (10a)d + b(10c) + bd = 100ac + 10ad + 10bc + bd.\nAnswer: 100ac + 10ad + 10bc + bd",
            ],
            [
                'name' => '[Board S2] Q14. In the circle pattern on p. 151 (Method 1: (k+1)^2 − 1), how many circles are in Step 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120', true],
                    ['121', false],
                    ['100', false],
                    ['99', false],
                ],
                'solution' => "Step 1: (10 + 1)^2 − 1 = 11^2 − 1 = 121 − 1 = 120.\nAnswer: 120",
            ],
            [
                'name' => '[Board S2] Q15. Without fully computing, which is larger: 25 × 75 or 26 × 74?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26 × 74 (larger by 49)', true],
                    ['25 × 75 (larger by 49)', false],
                    ['Both are equal', false],
                    ['26 × 74 (larger by 1)', false],
                ],
                'solution' => "Step 1: 25 × 75 = (26 − 1)(74 + 1) = 26×74 + 26 − 74 − 1 = 26×74 − 49.\nStep 2: Thus 26 × 74 is larger by 49.\nAnswer: 26 × 74 (larger by 49)",
            ],
            [
                'name' => '[Board S2] Q16. Expand: (7p) × (3r) × (p + 2).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21p^2r + 42pr', true],
                    ['21p^2r + 2', false],
                    ['10pr(p + 2)', false],
                    ['21pr + 42r', false],
                ],
                'solution' => "Step 1: (7p)(3r) = 21pr.\nStep 2: 21pr(p + 2) = 21p^2r + 42pr.\nAnswer: 21p^2r + 42pr",
            ],
            [
                'name' => '[Board S2] Q17. In the Coin Conjoin puzzle (p. 158), what is the minimum number of coin moves needed to invert a triangle of 10 coins?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 moves', true],
                    ['1 move', false],
                    ['2 moves', false],
                    ['5 moves', false],
                ],
                'solution' => "Step 1: As stated on p. 158, 3 coins need 1 move, 6 coins need 2 moves, and 10 coins need 3 moves.\nAnswer: 3 moves",
            ],
            [
                'name' => '[Board S2] Q18. What is the value of (a + 1)(b − 1) when a = 10 and b = 3, compared to ab?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['22 (decreases by 8 from 30)', true],
                    ['42 (increases by 12)', false],
                    ['30 (unchanged)', false],
                    ['18 (decreases by 12 from 30)', false],
                ],
                'solution' => "Step 1: ab = 10 × 3 = 30.\nStep 2: (10 + 1)(3 − 1) = 11 × 2 = 22.\nStep 3: The product decreases by 8 (from 30 to 22).\nAnswer: 22 (decreases by 8 from 30)",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): (a − b)^2 = a^2 − 2ab + b^2 is a special case of (a + b)^2 = a^2 + 2ab + b^2. Reason (R): Replacing b by (−b) in (a + b)^2 gives a^2 + 2a(−b) + (−b)^2 = a^2 − 2ab + b^2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Writing a − b = a + (−b) and applying Identity 1A yields Identity 1B.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): Patterns 1 and 2 hold ONLY for positive counting numbers. Reason (R): The distributive property holds for negative integers and fractions as well.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Because distributivity holds for all integers and fractions, Patterns 1 and 2 hold for ALL numbers (Assertion A is false).\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Expand using Identity 1A: (i) (m + 3)^2 and (ii) (6 + p)^2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) m^2 + 6m + 9; (ii) 36 + 12p + p^2', true],
                    ['(i) m^2 + 9; (ii) 36 + p^2', false],
                    ['(i) m^2 + 3m + 9; (ii) 36 + 6p + p^2', false],
                    ['(i) m^2 − 6m + 9; (ii) 36 − 12p + p^2', false],
                ],
                'solution' => "Step 1: (m + 3)^2 = m^2 + 2(3m) + 9 = m^2 + 6m + 9.\nStep 2: (6 + p)^2 = 36 + 2(6p) + p^2 = 36 + 12p + p^2.\nAnswer: (i) m^2 + 6m + 9; (ii) 36 + 12p + p^2",
            ],
            [
                'name' => '[Board S2] Q22. Expand: (i) (3 + u)(v − 3) and (ii) (2/3)(15 + 6a).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 3v − 3u + uv − 9; (ii) 10 + 4a', true],
                    ['(i) 3v + 3u + uv − 9; (ii) 10 + 6a', false],
                    ['(i) 3v − 3u + uv + 9; (ii) 10 + 4a', false],
                    ['(i) 3u − 3v + uv − 9; (ii) 5 + 4a', false],
                ],
                'solution' => "Step 1: (3 + u)(v − 3) = 3v − 9 + uv − 3u = 3v − 3u + uv − 9.\nStep 2: (2/3)(15) + (2/3)(6a) = 10 + 4a.\nAnswer: (i) 3v − 3u + uv − 9; (ii) 10 + 4a",
            ],
            [
                'name' => '[Board S2] Q23. Compute 37^2 using Identity 1A or 1B.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1369', true],
                    ['1349', false],
                    ['1469', false],
                    ['1269', false],
                ],
                'solution' => "Step 1: 37^2 = (40 − 3)^2 = 1600 − 240 + 9 = 1369 (or (30+7)^2 = 900 + 420 + 49 = 1369).\nAnswer: 1369",
            ],
            [
                'name' => '[Board S2] Q24. Correct the mistakes in Box 2 and Box 3 on p. 150: (i) 2(x − 1) + 3(x + 4) = 5x + 3 and (ii) y + 2(y + 2) = (y + 2)^2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 5x + 10; (ii) 3y + 4', true],
                    ['(i) 5x + 11; (ii) 3y + 2', false],
                    ['(i) 5x + 5; (ii) y^2 + 4y + 4', false],
                    ['(i) 5x + 10; (ii) 2y + 4', false],
                ],
                'solution' => "Step 1: 2(x − 1) + 3(x + 4) = 2x − 2 + 3x + 12 = 5x + 10 (mistake forgot 2 × (−1) = −2).\nStep 2: y + 2(y + 2) = y + 2y + 4 = 3y + 4.\nAnswer: (i) 5x + 10; (ii) 3y + 4",
            ],
            [
                'name' => '[Board S2] Q25. Evaluate in one line: (i) 94 × 11 and (ii) 89 × 101.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 1034, (ii) 8989', true],
                    ['(i) 934, (ii) 8989', false],
                    ['(i) 1034, (ii) 8998', false],
                    ['(i) 1044, (ii) 8889', false],
                ],
                'solution' => "Step 1: 94 × 11 = 940 + 94 = 1034.\nStep 2: 89 × 101 = 8900 + 89 = 8989.\nAnswer: (i) 1034, (ii) 8989",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Expand: (i) (3 − x)(x − 6), (ii) (−5a + b)(c + d), and (iii) (5 + z)(y + 9).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) −x^2 + 9x − 18; (ii) −5ac − 5ad + bc + bd; (iii) 5y + yz + 9z + 45', true],
                    ['(i) −x^2 − 9x − 18; (ii) −5ac + 5ad + bc + bd; (iii) 5y + yz + 9z + 45', false],
                    ['(i) −x^2 + 9x + 18; (ii) −5ac − 5ad + bc + bd; (iii) 5y + 9z + 45', false],
                    ['(i) x^2 − 9x + 18; (ii) −5ac − 5ad − bc − bd; (iii) 5y + yz + 9z + 45', false],
                ],
                'solution' => "Step 1: (3 − x)(x − 6) = 3x − 18 − x^2 + 6x = −x^2 + 9x − 18.\nStep 2: (−5a + b)(c + d) = −5ac − 5ad + bc + bd.\nStep 3: (5 + z)(y + 9) = 5y + 45 + yz + 9z.\nAnswer: (i) −x^2 + 9x − 18; (ii) −5ac − 5ad + bc + bd; (iii) 5y + yz + 9z + 45",
            ],
            [
                'name' => '[Board S2] Q27. Expand using Identity 1B: (i) (b − 6)^2, (ii) (−2a + 3)^2, and (iii) (6x + 5y)^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) b^2 − 12b + 36; (ii) 4a^2 − 12a + 9; (iii) 36x^2 + 60xy + 25y^2', true],
                    ['(i) b^2 + 12b + 36; (ii) 4a^2 + 12a + 9; (iii) 36x^2 + 30xy + 25y^2', false],
                    ['(i) b^2 − 12b + 36; (ii) −4a^2 − 12a + 9; (iii) 36x^2 + 60xy + 25y^2', false],
                    ['(i) b^2 − 6b + 36; (ii) 4a^2 − 6a + 9; (iii) 36x^2 + 60xy + 25y^2', false],
                ],
                'solution' => "Step 1: (b − 6)^2 = b^2 − 12b + 36.\nStep 2: (−2a + 3)^2 = (3 − 2a)^2 = 9 − 12a + 4a^2 = 4a^2 − 12a + 9.\nStep 3: (6x + 5y)^2 = 36x^2 + 60xy + 25y^2.\nAnswer: (i) b^2 − 12b + 36; (ii) 4a^2 − 12a + 9; (iii) 36x^2 + 60xy + 25y^2",
            ],
            [
                'name' => '[Board S2] Q28. Show that all four expressions for the circle pattern on p. 151–152 simplify to k^2 + 2k: (k+1)^2 − 1, k^2 + 2k, k(k+1) + k, and k(k+2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(k+1)^2−1 = k^2+2k+1−1 = k^2+2k; k(k+1)+k = k^2+k+k = k^2+2k; k(k+2) = k^2+2k', true],
                    ['(k+1)^2−1 = k^2+1; k(k+2) = k^2+2', false],
                    ['k(k+1)+k = k^2+2', false],
                    ['Only Method 2 and Method 4 equal k^2+2k', false],
                ],
                'solution' => "Step 1: (k + 1)^2 − 1 = k^2 + 2k + 1 − 1 = k^2 + 2k.\nStep 2: k(k + 1) + k = k^2 + k + k = k^2 + 2k.\nStep 3: k(k + 2) = k^2 + 2k.\nAnswer: (k+1)^2−1 = k^2+2k+1−1 = k^2+2k; k(k+1)+k = k^2+k+k = k^2+2k; k(k+2) = k^2+2k",
            ],
            [
                'name' => '[Board S2] Q29. Prove using algebra that for any integer n: (i) the square of an even number (2n)^2 is a multiple of 4, and (ii) the square of an odd number (2n + 1)^2 is 1 more than a multiple of 8.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(2n)^2 = 4n^2 (mult of 4); (2n+1)^2 = 4n^2 + 4n + 1 = 4n(n+1) + 1, and n(n+1) is always even (2k), so 4(2k)+1 = 8k+1.', true],
                    ['(2n)^2 = 2n^2; (2n+1)^2 = 4n^2 + 1.', false],
                    ['(2n+1)^2 = 8n + 1 directly.', false],
                    ['Only works when n is even.', false],
                ],
                'solution' => "Step 1: (2n)^2 = 4n^2, which has 4 as a factor.\nStep 2: (2n + 1)^2 = 4n^2 + 4n + 1 = 4n(n + 1) + 1.\nStep 3: Since n and n + 1 are consecutive integers, their product n(n + 1) = 2k is even, giving 4(2k) + 1 = 8k + 1.\nAnswer: (2n)^2 = 4n^2 (mult of 4); (2n+1)^2 = 4n^2 + 4n + 1 = 4n(n+1) + 1, and n(n+1) is always even (2k), so 4(2k)+1 = 8k+1.",
            ],
            [
                'name' => '[Board S2] Q30. Check which of the following statements in Section 6.3 are CORRECT and fix any that are wrong: (i) (x+2)(x+5) = x^2+7x+10; (ii) (a+2)(b+4) = ab+8; (iii) 2a^3+3a^3+6a^2b+6ab^2 = 5a^3+12a^2b^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) Correct; (ii) Wrong -> ab + 4a + 2b + 8; (iii) Wrong -> 5a^3 + 6a^2b + 6ab^2', true],
                    ['All three are correct.', false],
                    ['(i) Wrong; (ii) Correct; (iii) Wrong.', false],
                    ['(i) Correct; (ii) Wrong -> ab + 6a + 8; (iii) Correct.', false],
                ],
                'solution' => "Step 1: (i) Correct.\nStep 2: (ii) (a+2)(b+4) = ab + 4a + 2b + 8.\nStep 3: (iii) 6a^2b and 6ab^2 are unlike terms, so it stays 5a^3 + 6a^2b + 6ab^2.\nAnswer: (i) Correct; (ii) Wrong -> ab + 4a + 2b + 8; (iii) Wrong -> 5a^3 + 6a^2b + 6ab^2",
            ],
            [
                'name' => '[Board S2] Q31. Using Identity 1C, compute: (i) 43 × 45, (ii) 98 × 102, and (iii) 45 × 55.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 1935, (ii) 9996, (iii) 2475', true],
                    ['(i) 1935, (ii) 10004, (iii) 2525', false],
                    ['(i) 1936, (ii) 9996, (iii) 2475', false],
                    ['(i) 1925, (ii) 9996, (iii) 2475', false],
                ],
                'solution' => "Step 1: (i) (44−1)(44+1) = 1936 − 1 = 1935.\nStep 2: (ii) (100−2)(100+2) = 10000 − 4 = 9996.\nStep 3: (iii) (50−5)(50+5) = 2500 − 25 = 2475.\nAnswer: (i) 1935, (ii) 9996, (iii) 2475",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Using the geometric square-area model on p. 145–147, explain (a) why 65^2 = 60^2 + 2(60×5) + 5^2 = 4225, and (b) why 55^2 = 60^2 − 2(60×5) + 5^2 = 3025 (why +5^2 is added back).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['65^2 splits into 60×60, two 60×5 rectangles, and 5×5 (4225); 55^2 subtracts two 60×5 strips from 60×60, removing the corner 5×5 twice, so +5^2 must be added back (3025).', true],
                    ['For 55^2, 5^2 is subtracted twice so −5^2 is used.', false],
                    ['65^2 = 60^2 + 5^2 = 3625.', false],
                    ['55^2 = 60^2 − 5^2 = 3575.', false],
                ],
                'solution' => "Step 1: A 65×65 square splits into a 60×60 square (3600), two 60×5 rectangles (300 each), and a 5×5 square (25) -> 3600 + 600 + 25 = 4225.\nStep 2: For a 55×55 square inside a 60×60 square, removing two 60×5 strips removes the overlapping 5×5 corner twice.\nStep 3: Adding +5^2 = 25 back gives 3600 − 300 − 300 + 25 = 3025.\nAnswer: 65^2 splits into 60×60, two 60×5 rectangles, and 5×5 (4225); 55^2 subtracts two 60×5 strips from 60×60, removing the corner 5×5 twice, so +5^2 must be added back (3025).",
            ],
            [
                'name' => '[Board S2] Q33. Expand the three polynomial products in Figure it Out Q5 (p. 143): (a − b)(a + b), (a − b)(a^2 + ab + b^2), and (a − b)(a^3 + a^2b + ab^2 + b^3), and state the next identity in the pattern.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['a^2 − b^2; a^3 − b^3; a^4 − b^4; Next: (a − b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 − b^5', true],
                    ['a^2 + b^2; a^3 + b^3; a^4 + b^4; Next: a^5 + b^5', false],
                    ['a^2 − b^2; a^3 − b^3; a^4 − b^4; Next: (a − b)(a^4 + b^4) = a^5 − b^5', false],
                    ['a^2 − 2ab + b^2; a^3 − b^3; a^4 − b^4', false],
                ],
                'solution' => "Step 1: (a − b)(a + b) = a^2 + ab − ba − b^2 = a^2 − b^2.\nStep 2: (a − b)(a^2 + ab + b^2) = a^3 + a^2b + ab^2 − a^2b − ab^2 − b^3 = a^3 − b^3.\nStep 3: (a − b)(a^3 + a^2b + ab^2 + b^3) = a^4 − b^4.\nStep 4: Next identity: (a − b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 − b^5.\nAnswer: a^2 − b^2; a^3 − b^3; a^4 − b^4; Next: (a − b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 − b^5",
            ],
            [
                'name' => '[Board S2] Q34. Evaluate the fast multiplications from p. 144: (i) 3279 × 11, (ii) 949 × 101, (iii) 1111 × 1001, and (iv) 23478 × 999.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 36,069; (ii) 95,849; (iii) 1,112,111; (iv) 23,454,522', true],
                    ['(i) 35,069; (ii) 95,849; (iii) 1,111,111; (iv) 23,454,522', false],
                    ['(i) 36,069; (ii) 94,849; (iii) 1,112,111; (iv) 23,477,999', false],
                    ['(i) 36,069; (ii) 95,849; (iii) 1,112,111; (iv) 23,455,522', false],
                ],
                'solution' => "Step 1: 3279 × 11 = 32790 + 3279 = 36,069.\nStep 2: 949 × 101 = 94900 + 949 = 95,849.\nStep 3: 1111 × 1001 = 1111000 + 1111 = 1,112,111.\nStep 4: 23478 × 999 = 23478000 − 23478 = 23,454,522.\nAnswer: (i) 36,069; (ii) 95,849; (iii) 1,112,111; (iv) 23,454,522",
            ],
            [
                'name' => '[Board S2] Q35. Using the calendar 2 × 2 square on p. 155 (a, a+1 in row 1; a+7, a+8 in row 2), prove why the difference of the two diagonal products is ALWAYS 7, and verify it for a = 3 and a = 17.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a + 7)(a + 1) − a(a + 8) = (a^2 + 8a + 7) − (a^2 + 8a) = 7; for a=3: 4×10 − 3×11 = 7; for a=17: 18×24 − 17×25 = 432 − 425 = 7.', true],
                    ['(a + 7)(a + 1) − a(a + 8) = 8; for a=3, difference is 8.', false],
                    ['Difference depends on which week of February is chosen.', false],
                    ['(a + 7)(a + 1) − a(a + 8) = 1.', false],
                ],
                'solution' => "Step 1: Expand (a + 7)(a + 1) = a^2 + 8a + 7.\nStep 2: Expand a(a + 8) = a^2 + 8a.\nStep 3: Subtract: (a^2 + 8a + 7) − (a^2 + 8a) = 7.\nStep 4: Check a=3: 4×10 − 3×11 = 40 − 33 = 7; check a=17: 18×24 − 17×25 = 432 − 425 = 7.\nAnswer: (a + 7)(a + 1) − a(a + 8) = (a^2 + 8a + 7) − (a^2 + 8a) = 7; for a=3: 4×10 − 3×11 = 7; for a=17: 18×24 − 17×25 = 432 − 425 = 7.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study — L-Shaped Carpenter Cutout (p. 154): A carpenter cuts an L-shaped dashed region from a p × s rectangle by removing a smaller rectangle of sides (p − r) and (s − r)? Wait: the L-shape has outer dimensions p and s, and uniform arm width r, so its area is ps − (p − r)(s − r) if it is the shaded border, OR (p − r)(s − r) if it is the dashed inner rectangle. Given NCERT p. 30 gives ps − pr − sr + r^2 = 13.75 for p = 6, r = 3.5, s = 9, find the area of the dashed inner rectangle AND the pink L-border.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Dashed inner rectangle = 13.75 sq. units; Pink L-border = 54 − 13.75 = 40.25 sq. units', true],
                    ['Dashed inner rectangle = 40.25 sq. units; Pink L-border = 13.75 sq. units', false],
                    ['Dashed inner rectangle = 54 sq. units; Pink L-border = 13.75 sq. units', false],
                    ['Dashed inner rectangle = 27.5 sq. units; Pink L-border = 26.5 sq. units', false],
                ],
                'solution' => "Step 1: Dashed inner rectangle has dimensions (p − r) × (s − r) = (6 − 3.5)(9 − 3.5) = 2.5 × 5.5 = 13.75 sq. units.\nStep 2: Outer rectangle area = p × s = 6 × 9 = 54 sq. units.\nStep 3: Pink L-border area = 54 − 13.75 = 40.25 sq. units.\nAnswer: Dashed inner rectangle = 13.75 sq. units; Pink L-border = 54 − 13.75 = 40.25 sq. units",
            ],
            [
                'name' => '[Board S2] Q37. Case Study — Dhauli Park Costing (p. 156, Q10): In the Dhauli park, each square green plot has side g = 20 ft, and the walking path has width w = 2 ft. Using the formula 8w(w + g), find the area of the walking path to be tiled.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['352 sq. ft.', true],
                    ['176 sq. ft.', false],
                    ['800 sq. ft.', false],
                    ['320 sq. ft.', false],
                ],
                'solution' => "Step 1: Substitute w = 2 and g = 20 into 8w(w + g).\nStep 2: 8(2)(2 + 20) = 16 × 22 = 352 sq. ft.\nAnswer: 352 sq. ft.",
            ],
            [
                'name' => '[Board S2] Q38. Case Study — Three Consecutive Numbers Identity (p. 155, Q7): A student notices 5^2 − 4×6 = 1, 10^2 − 9×11 = 1, and 25^2 − 24×26 = 1. Using this identity, find 999 × 1001 without full multiplication.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['999,999 (since 1000^2 − 1 = 1,000,000 − 1)', true],
                    ['1,000,001', false],
                    ['998,999', false],
                    ['999,001', false],
                ],
                'solution' => "Step 1: By n^2 − (n − 1)(n + 1) = 1, we have (n − 1)(n + 1) = n^2 − 1.\nStep 2: With n = 1000, 999 × 1001 = 1000^2 − 1 = 999,999.\nAnswer: 999,999 (since 1000^2 − 1 = 1,000,000 − 1)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We Distribute, Yet Things Multiply, Board Set-2',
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
