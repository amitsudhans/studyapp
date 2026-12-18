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

class Class8MathsChapter6WeDistributeYetThingsMultiplyBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. What is an algebraic "identity"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A mathematical statement expressing equality of two algebraic expressions for all values of the letter-numbers', true],
                    ['An equation true for only one value of x', false],
                    ['A list of prime numbers', false],
                    ['A geometric triangle', false],
                ],
                'solution' => "Step 1: Two algebraic expressions are equal if they take the same value for every replacement of their variables; such an equality is an identity.\nAnswer: A mathematical statement expressing equality of two algebraic expressions for all values of the letter-numbers",
            ],
            [
                'name' => '[Board S3] Q2. Expand: (a − u)(b + v).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ab − ub + av − uv', true],
                    ['ab + ub − av − uv', false],
                    ['ab − ub − av + uv', false],
                    ['ab + av − uv', false],
                ],
                'solution' => "Step 1: (a − u)(b + v) = ab − ub + av − uv.\nAnswer: ab − ub + av − uv",
            ],
            [
                'name' => '[Board S3] Q3. In Example 1, why can (3/2)a^2 and (3/10)a NOT be added into a single term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because they do not have the same letter-numbers (they are unlike terms)', true],
                    ['Because fractions cannot be added', false],
                    ['Because 3/2 > 3/10', false],
                    ['Because a^2 is always negative', false],
                ],
                'solution' => "Step 1: Only like terms (having identical variable parts, e.g., a^2b and 2a^2b) can be combined.\nAnswer: Because they do not have the same letter-numbers (they are unlike terms)",
            ],
            [
                'name' => '[Board S3] Q4. What is 4,791,256 × 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['52,703,816', true],
                    ['52,603,816', false],
                    ['51,703,816', false],
                    ['52,703,716', false],
                ],
                'solution' => "Step 1: 47912560 + 4791256 = 52,703,816.\nAnswer: 52,703,816",
            ],
            [
                'name' => '[Board S3] Q5. What is 23,478 × 999?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23,454,522', true],
                    ['23,455,522', false],
                    ['23,454,622', false],
                    ['23,478,999', false],
                ],
                'solution' => "Step 1: 23478 × (1000 − 1) = 23478000 − 23478 = 23,454,522.\nAnswer: 23,454,522",
            ],
            [
                'name' => '[Board S3] Q6. Using Identity 1A, what is 46^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2116', true],
                    ['2016', false],
                    ['2136', false],
                    ['1936', false],
                ],
                'solution' => "Step 1: (40 + 6)^2 = 1600 + 480 + 36 = 2116.\nAnswer: 2116",
            ],
            [
                'name' => '[Board S3] Q7. Using Identity 1C, what is 397 × 403?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['159,991', true],
                    ['160,009', false],
                    ['159,999', false],
                    ['159,981', false],
                ],
                'solution' => "Step 1: (400 − 3)(400 + 3) = 400^2 − 3^2 = 160000 − 9 = 159,991.\nAnswer: 159,991",
            ],
            [
                'name' => '[Board S3] Q8. What is the value of 145^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21,025', true],
                    ['20,025', false],
                    ['21,225', false],
                    ['19,025', false],
                ],
                'solution' => "Step 1: (140 + 5)^2 = 19600 + 1400 + 25 = 21,025.\nAnswer: 21,025",
            ],
            [
                'name' => '[Board S3] Q9. Which of the following expressions is equal to (a + b)(a^2 + 2ab + b^2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a^3 + 3a^2b + 3ab^2 + b^3', true],
                    ['a^3 + b^3', false],
                    ['a^3 + 2a^2b + 2ab^2 + b^3', false],
                    ['a^3 + 3ab + b^3', false],
                ],
                'solution' => "Step 1: (a + b)^3 = a^3 + 3a^2b + 3ab^2 + b^3.\nAnswer: a^3 + 3a^2b + 3ab^2 + b^3",
            ],
            [
                'name' => '[Board S3] Q10. What is the simplified form of (m + n)^2 − 4mn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(n − m)^2 (or (m − n)^2)', true],
                    ['m^2 + n^2', false],
                    ['(m + n)^2', false],
                    ['m^2 − n^2', false],
                ],
                'solution' => "Step 1: m^2 + 2mn + n^2 − 4mn = m^2 − 2mn + n^2 = (n − m)^2.\nAnswer: (n − m)^2 (or (m − n)^2)",
            ],
            [
                'name' => '[Board S3] Q11. In Box 1 on p. 150, −3p(−5p + 2q) was wrongly simplified as p − 2q. What is the correct expression?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15p^2 − 6pq', true],
                    ['−15p^2 − 6pq', false],
                    ['15p^2 + 6pq', false],
                    ['−8p + 2q', false],
                ],
                'solution' => "Step 1: (−3p)(−5p) = 15p^2 and (−3p)(2q) = −6pq.\nAnswer: 15p^2 − 6pq",
            ],
            [
                'name' => '[Board S3] Q12. What is the correct value of (1/2)(10s − 6) + 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5s', true],
                    ['5s − 3', false],
                    ['5s + 3', false],
                    ['5s − 6', false],
                ],
                'solution' => "Step 1: (1/2)(10s) − (1/2)(6) + 3 = 5s − 3 + 3 = 5s.\nAnswer: 5s",
            ],
            [
                'name' => '[Board S3] Q13. In the 3 × 3 multiplication grid around pq, what is the entry directly BELOW pq?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(p + 1)q', true],
                    ['(p − 1)q', false],
                    ['p(q + 1)', false],
                    ['(p + 1)(q + 1)', false],
                ],
                'solution' => "Step 1: Moving down one row increases p by 1 while q stays the same: (p + 1)q.\nAnswer: (p + 1)q",
            ],
            [
                'name' => '[Board S3] Q14. In the square tile border pattern (Step 1: 3^2−1^2 = 8, Step 2: 4^2−2^2 = 12), how many tiles are in Step 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 (6^2 − 4^2)', true],
                    ['18', false],
                    ['24', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Step 4 has 6^2 − 4^2 = 36 − 16 = 20 tiles.\nAnswer: 20 (6^2 − 4^2)",
            ],
            [
                'name' => '[Board S3] Q15. Which of the following is the expansion of (2x − 1/2)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4x^2 − 2x + 1/4', true],
                    ['4x^2 − x + 1/4', false],
                    ['4x^2 + 2x + 1/4', false],
                    ['2x^2 − 2x + 1/4', false],
                ],
                'solution' => "Step 1: (2x)^2 − 2(2x)(1/2) + (1/2)^2 = 4x^2 − 2x + 1/4.\nAnswer: 4x^2 − 2x + 1/4",
            ],
            [
                'name' => '[Board S3] Q16. In the Coin Conjoin puzzle (p. 158), how many moves are needed for a triangle of 15 coins (5 rows)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 moves', true],
                    ['3 moves', false],
                    ['4 moves', false],
                    ['7 moves', false],
                ],
                'solution' => "Step 1: To invert a 5-row triangle (1+2+3+4+5 = 15 coins), you move 5 coins (e.g. top 1 + bottom corners + ... = floor(15/3) = 5 moves).\nAnswer: 5 moves",
            ],
            [
                'name' => '[Board S3] Q17. What is the area of the shaded region in Fig. 1 (p. 153–154) when x = 10 and y = 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60 sq. units', true],
                    ['40 sq. units', false],
                    ['100 sq. units', false],
                    ['140 sq. units', false],
                ],
                'solution' => "Step 1: Area = x(x − y) = 10 × (10 − 4) = 10 × 6 = 60 sq. units.\nAnswer: 60 sq. units",
            ],
            [
                'name' => '[Board S3] Q18. What is the value of 1097^2 using Identity 1B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,203,409', true],
                    ['1,203,400', false],
                    ['1,103,409', false],
                    ['1,204,409', false],
                ],
                'solution' => "Step 1: (1100 − 3)^2 = 1210000 − 6600 + 9 = 1,203,409.\nAnswer: 1,203,409",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): n^2 − (n − 1)(n + 1) = 1 for every integer n. Reason (R): By Identity 1C, (n − 1)(n + 1) = n^2 − 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: n^2 − (n^2 − 1) = 1.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): (5m + 6n)^2 = 25m^2 + 36n^2. Reason (R): (a + b)^2 = a^2 + 2ab + b^2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: (5m + 6n)^2 = 25m^2 + 60mn + 36n^2, so Assertion (A) is false (missing 60mn).\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Expand using Identity 1A: (3j + 2k)^2 and verify at j = 1, k = 2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9j^2 + 12jk + 4k^2; at j=1, k=2: 9 + 24 + 16 = 49 = (3 + 4)^2', true],
                    ['9j^2 + 4k^2; at j=1, k=2: 25', false],
                    ['9j^2 + 6jk + 4k^2; at j=1, k=2: 37', false],
                    ['9j^2 + 12jk + 4k^2; at j=1, k=2: 45', false],
                ],
                'solution' => "Step 1: (3j + 2k)^2 = 9j^2 + 12jk + 4k^2.\nStep 2: At j = 1, k = 2: LHS = (3 + 4)^2 = 49, RHS = 9 + 24 + 16 = 49.\nAnswer: 9j^2 + 12jk + 4k^2; at j=1, k=2: 9 + 24 + 16 = 49 = (3 + 4)^2",
            ],
            [
                'name' => '[Board S3] Q22. Compute 72^2 and 124^2 using Identity 1A.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['72^2 = 5184 and 124^2 = 15,376', true],
                    ['72^2 = 5084 and 124^2 = 15,376', false],
                    ['72^2 = 5184 and 124^2 = 14,376', false],
                    ['72^2 = 5164 and 124^2 = 15,276', false],
                ],
                'solution' => "Step 1: 72^2 = (70 + 2)^2 = 4900 + 280 + 4 = 5184.\nStep 2: 124^2 = (120 + 4)^2 = 14400 + 960 + 16 = 15,376.\nAnswer: 72^2 = 5184 and 124^2 = 15,376",
            ],
            [
                'name' => '[Board S3] Q23. Evaluate: (i) 1111 × 1001 and (ii) 265831 × 1001.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 1,112,111; (ii) 266,096,831', true],
                    ['(i) 1,111,111; (ii) 266,096,831', false],
                    ['(i) 1,112,111; (ii) 265,831,001', false],
                    ['(i) 1,112,211; (ii) 266,095,831', false],
                ],
                'solution' => "Step 1: 1111000 + 1111 = 1,112,111.\nStep 2: 265831000 + 265831 = 266,096,831.\nAnswer: (i) 1,112,111; (ii) 266,096,831",
            ],
            [
                'name' => '[Board S3] Q24. Write the algebraic expression for: (i) Two more than a square number, and (ii) The sum of the squares of two consecutive numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) s^2 + 2; (ii) m^2 + (m + 1)^2', true],
                    ['(i) (s + 2)^2; (ii) (m + m + 1)^2', false],
                    ['(i) s^2 + 2; (ii) m^2 + 1', false],
                    ['(i) 2s^2; (ii) m^2 + (m + 1)^2', false],
                ],
                'solution' => "Step 1: Square number = s^2 -> two more is s^2 + 2.\nStep 2: Consecutive numbers = m and m + 1 -> sum of squares = m^2 + (m + 1)^2.\nAnswer: (i) s^2 + 2; (ii) m^2 + (m + 1)^2",
            ],
            [
                'name' => '[Board S3] Q25. Which is larger: 14 × 26 or 16 × 24? Show the difference without multiplying 14 × 26 and 16 × 24 completely.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['16 × 24 is larger by 20', true],
                    ['14 × 26 is larger by 20', false],
                    ['16 × 24 is larger by 16', false],
                    ['Both are equal', false],
                ],
                'solution' => "Step 1: 14 × 26 = (16 − 2)(24 + 2) = 16×24 + 32 − 48 − 4 = 16×24 − 20.\nStep 2: Hence 16 × 24 > 14 × 26 by 20.\nAnswer: 16 × 24 is larger by 20",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Write all 9 entries of the 3 × 3 multiplication grid centred at pq (p. 142, Q1), and verify the pattern for p = 4, q = 6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Row 1: (p−1)(q−1), (p−1)q, (p−1)(q+1); Row 2: p(q−1), pq, p(q+1); Row 3: (p+1)(q−1), (p+1)q, (p+1)(q+1); at p=4, q=6 gives 15,18,21 / 20,24,28 / 25,30,35.', true],
                    ['At p=4, q=6 gives 12,16,20 / 18,24,30 / 24,32,40.', false],
                    ['Row 1: p−1, p, p+1.', false],
                    ['At p=4, q=6, corners are 16, 20, 28, 36.', false],
                ],
                'solution' => "Step 1: Top row has factor (p−1), middle row p, bottom row (p+1); columns have (q−1), q, (q+1).\nStep 2: Substituting p = 4, q = 6 yields 3×5=15, 3×6=18, 3×7=21; 4×5=20, 4×6=24, 4×7=28; 5×5=25, 5×6=30, 5×7=35.\nAnswer: Row 1: (p−1)(q−1), (p−1)q, (p−1)(q+1); Row 2: p(q−1), pq, p(q+1); Row 3: (p+1)(q−1), (p+1)q, (p+1)(q+1); at p=4, q=6 gives 15,18,21 / 20,24,28 / 25,30,35.",
            ],
            [
                'name' => '[Board S3] Q27. Expand: (i) (p − 1)(p + 11), (ii) (6x + 5y)^2, and (iii) (7p) × (3r) × (p + 2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) p^2 + 10p − 11; (ii) 36x^2 + 60xy + 25y^2; (iii) 21p^2r + 42pr', true],
                    ['(i) p^2 + 10p − 11; (ii) 36x^2 + 30xy + 25y^2; (iii) 21p^2r + 42pr', false],
                    ['(i) p^2 − 10p − 11; (ii) 36x^2 + 60xy + 25y^2; (iii) 21pr + 42r', false],
                    ['(i) p^2 + 10p + 11; (ii) 36x^2 + 60xy + 25y^2; (iii) 21p^2r + 2', false],
                ],
                'solution' => "Step 1: (i) p^2 + 11p − p − 11 = p^2 + 10p − 11.\nStep 2: (ii) (6x)^2 + 2(6x)(5y) + (5y)^2 = 36x^2 + 60xy + 25y^2.\nStep 3: (iii) 21pr(p + 2) = 21p^2r + 42pr.\nAnswer: (i) p^2 + 10p − 11; (ii) 36x^2 + 60xy + 25y^2; (iii) 21p^2r + 42pr",
            ],
            [
                'name' => '[Board S3] Q28. Show geometrically (by moving a b × (a−b) strip) why (a + b)(a − b) = a^2 − b^2 (p. 148–149).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Start with an a × a square minus a b × b corner (area a^2 − b^2); cut the b × (a − b) side strip and attach it to the bottom to form an (a + b) × (a − b) rectangle.', true],
                    ['Start with an a × a square and add a b × b square.', false],
                    ['Cut an a × b rectangle into two triangles.', false],
                    ['Move a b × b square to the top to make (a+b)^2.', false],
                ],
                'solution' => "Step 1: Removing a b × b square from an a × a square leaves area a^2 − b^2.\nStep 2: The remaining L-shape consists of an a × (a − b) rectangle and a b × (a − b) strip.\nStep 3: Moving the b × (a − b) strip next to the a × (a − b) rectangle forms one rectangle of dimensions (a + b) by (a − b).\nAnswer: Start with an a × a square minus a b × b corner (area a^2 − b^2); cut the b × (a − b) side strip and attach it to the bottom to form an (a + b) × (a − b) rectangle.",
            ],
            [
                'name' => '[Board S3] Q29. Prove Sridharacharya’s identity a^2 = (a + b)(a − b) + b^2 and use it to find 406^2 (with b = 6).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a+b)(a−b) + b^2 = (a^2 − b^2) + b^2 = a^2; 406^2 = 412 × 400 + 36 = 164,836', true],
                    ['406^2 = 412 × 400 − 36 = 164,764', false],
                    ['406^2 = 400 × 400 + 36 = 160,036', false],
                    ['406^2 = 412 × 400 + 6 = 164,806', false],
                ],
                'solution' => "Step 1: By Identity 1C, (a + b)(a − b) = a^2 − b^2; adding b^2 gives a^2.\nStep 2: For a = 406, b = 6: (406 + 6)(406 − 6) + 6^2 = 412 × 400 + 36 = 164,800 + 36 = 164,836.\nAnswer: (a+b)(a−b) + b^2 = (a^2 − b^2) + b^2 = a^2; 406^2 = 412 × 400 + 36 = 164,836",
            ],
            [
                'name' => '[Board S3] Q30. In the square tile border pattern (p. 152–153), Step 1 has 8 tiles, Step 2 has 12, Step 3 has 16. Write the formula (n + 2)^2 − n^2, simplify it, and find the number of tiles in Step 10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(n + 2)^2 − n^2 = 4n + 4; Step 10 = 44 tiles', true],
                    ['(n + 2)^2 − n^2 = 2n + 4; Step 10 = 24 tiles', false],
                    ['(n + 2)^2 − n^2 = 4n + 2; Step 10 = 42 tiles', false],
                    ['(n + 2)^2 − n^2 = 4n; Step 10 = 40 tiles', false],
                ],
                'solution' => "Step 1: (n + 2)^2 − n^2 = (n^2 + 4n + 4) − n^2 = 4n + 4.\nStep 2: At n = 10: 4(10) + 4 = 44 tiles (same as 12^2 − 10^2 = 144 − 100 = 44).\nAnswer: (n + 2)^2 − n^2 = 4n + 4; Step 10 = 44 tiles",
            ],
            [
                'name' => '[Board S3] Q31. Compare 25 × 75 and 26 × 74 without full multiplication, showing the exact difference.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['26 × 74 is larger by 49', true],
                    ['25 × 75 is larger by 49', false],
                    ['26 × 74 is larger by 50', false],
                    ['Both are equal', false],
                ],
                'solution' => "Step 1: Write 25 × 75 = (26 − 1)(74 + 1).\nStep 2: Expand: 26 × 74 + 26 − 74 − 1 = 26 × 74 − 49.\nStep 3: Thus 26 × 74 is larger by 49.\nAnswer: 26 × 74 is larger by 49",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Derive the general rule for multiplying a 4-digit number dcba by 101 and by 1001 in one line using the distributive property, and test it on 3874 × 101 and 265831 × 1001.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['dcba × 101 = dcba00 + dcba (gives d, c, b+d, a+c, b, a); dcba × 1001 = dcba000 + dcba; 3874×101 = 391,274; 265831×1001 = 266,096,831', true],
                    ['3874 × 101 = 387,401; 265831 × 1001 = 265,831,001', false],
                    ['3874 × 101 = 391,174; 265831 × 1001 = 266,096,831', false],
                    ['dcba × 101 = dcba0 + dcba', false],
                ],
                'solution' => "Step 1: dcba × 101 = dcba(100 + 1) = dcba00 + dcba, adding digits spaced 2 places apart: d, c, (b+d), (a+c), b, a (with carries).\nStep 2: 3874 × 101 = 387400 + 3874 = 391,274.\nStep 3: dcba × 1001 = dcba000 + dcba; 265831 × 1001 = 265831000 + 265831 = 266,096,831.\nAnswer: dcba × 101 = dcba00 + dcba (gives d, c, b+d, a+c, b, a); dcba × 1001 = dcba000 + dcba; 3874×101 = 391,274; 265831×1001 = 266,096,831",
            ],
            [
                'name' => '[Board S3] Q33. Check all four expressions in Section 6.3 Boxes 8–12 (p. 150) and state which are correct and fix the wrong ones: (8) 5w^2+6w=11w^2; (9) 2a^3+3a^3+6a^2b+6ab^2=5a^3+12a^2b^2; (10) (x+2)(x+5)=x^2+7x+10; (11) (a+2)(b+4)=ab+8; (12) ab^2+a^2b+a^2b^2=ab(a+b+ab).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(10) and (12) are Correct; (8) stays 5w^2+6w (unlike terms); (9) stays 5a^3+6a^2b+6ab^2; (11) = ab+4a+2b+8.', true],
                    ['Only (10) is correct.', false],
                    ['(8), (10), and (12) are correct.', false],
                    ['(12) is wrong; (9) is correct.', false],
                ],
                'solution' => "Step 1: (8) Wrong — 5w^2 and 6w are unlike terms, so it cannot be simplified further.\nStep 2: (9) Wrong — 6a^2b and 6ab^2 are unlike terms, so 5a^3 + 6a^2b + 6ab^2.\nStep 3: (10) Correct.\nStep 4: (11) Wrong — (a+2)(b+4) = ab + 4a + 2b + 8.\nStep 5: (12) Correct — ab(a+b+ab) = a^2b + ab^2 + a^2b^2.\nAnswer: (10) and (12) are Correct; (8) stays 5w^2+6w (unlike terms); (9) stays 5a^3+6a^2b+6ab^2; (11) = ab+4a+2b+8.",
            ],
            [
                'name' => '[Board S3] Q34. Derive the area of the Dhauli park walking path (p. 156, Q10) in terms of g and w, and calculate it for g = 15 ft and w = 3 ft.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Park = (2g+4w)(g+2w) = 2g^2+8wg+8w^2; Path = 8w(w+g); for g=15, w=3 -> 432 sq. ft.', true],
                    ['Path = 4w(w+g); for g=15, w=3 -> 216 sq. ft.', false],
                    ['Path = 8w(w+g); for g=15, w=3 -> 360 sq. ft.', false],
                    ['Park = (2g+2w)(g+2w); Path = 6w(w+g).', false],
                ],
                'solution' => "Step 1: Length = w + g + 2w + g + w = 2g + 4w; Breadth = w + g + w = g + 2w.\nStep 2: Park area = (2g + 4w)(g + 2w) = 2g^2 + 8wg + 8w^2.\nStep 3: Subtract two green plots (2g^2): Path = 8w^2 + 8wg = 8w(w + g).\nStep 4: At g = 15, w = 3: 8(3)(3 + 15) = 24 × 18 = 432 sq. ft.\nAnswer: Park = (2g+4w)(g+2w) = 2g^2+8wg+8w^2; Path = 8w(w+g); for g=15, w=3 -> 432 sq. ft.",
            ],
            [
                'name' => '[Board S3] Q35. Explain Pattern 1 (2(a^2+b^2) = (a+b)^2+(a−b)^2) and Pattern 2 ((a+b)(a−b) = a^2−b^2), and apply them to write 2(7^2 + 4^2) as a sum of two squares and 85 × 95 as a difference of two squares.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2(7^2+4^2) = 11^2 + 3^2 (= 130); 85 × 95 = 90^2 − 5^2 (= 8075)', true],
                    ['2(7^2+4^2) = 11^2 − 3^2; 85 × 95 = 90^2 + 5^2', false],
                    ['2(7^2+4^2) = 13^2 + 3^2; 85 × 95 = 85^2 − 5^2', false],
                    ['2(7^2+4^2) = 11^2 + 4^2; 85 × 95 = 90^2 − 10^2', false],
                ],
                'solution' => "Step 1: Pattern 1: 2(7^2 + 4^2) = (7 + 4)^2 + (7 − 4)^2 = 11^2 + 3^2 = 121 + 9 = 130.\nStep 2: Pattern 2: 85 × 95 = (90 − 5)(90 + 5) = 90^2 − 5^2 = 8100 − 25 = 8075.\nAnswer: 2(7^2+4^2) = 11^2 + 3^2 (= 130); 85 × 95 = 90^2 − 5^2 (= 8075)",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study — Pattern (a) and (b) on p. 156 (Q11): In Pattern (a), Step 1 has 9 units, Step 2 has 16, Step 3 has 25. In Pattern (b), Step 1 has 5 units, Step 2 has 11, Step 3 has 19. How many units does Step 4 have in each pattern?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Pattern (a) Step 4 = 36 (= 6^2); Pattern (b) Step 4 = 29 (= 5^2 + 4)', true],
                    ['Pattern (a) Step 4 = 34; Pattern (b) Step 4 = 27', false],
                    ['Pattern (a) Step 4 = 36; Pattern (b) Step 4 = 30', false],
                    ['Pattern (a) Step 4 = 25; Pattern (b) Step 4 = 25', false],
                ],
                'solution' => "Step 1: Pattern (a): (y + 2)^2 -> at y = 4, (4 + 2)^2 = 36.\nStep 2: Pattern (b): (y + 1)^2 + y -> at y = 4, 5^2 + 4 = 29.\nAnswer: Pattern (a) Step 4 = 36 (= 6^2); Pattern (b) Step 4 = 29 (= 5^2 + 4)",
            ],
            [
                'name' => '[Board S3] Q37. Case Study — Rectangular Frame Area (p. 153): Tadang finds the interior square’s area in a square of side (m + n) with 4 identical m × n rectangles as (m + n)^2 − 4mn, while Yusuf writes (n − m)^2. If m = 3 cm and n = 10 cm, compute the interior square’s area by both methods.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['49 cm^2 by both methods (13^2 − 4×30 = 169 − 120 = 49, and (10 − 3)^2 = 49)', true],
                    ['169 cm^2 by Tadang and 49 cm^2 by Yusuf', false],
                    ['100 cm^2 by both methods', false],
                    ['29 cm^2 by both methods', false],
                ],
                'solution' => "Step 1: Tadang: (3 + 10)^2 − 4(3)(10) = 169 − 120 = 49 cm^2.\nStep 2: Yusuf: (10 − 3)^2 = 7^2 = 49 cm^2.\nAnswer: 49 cm^2 by both methods (13^2 − 4×30 = 169 − 120 = 49, and (10 − 3)^2 = 49)",
            ],
            [
                'name' => '[Board S3] Q38. Case Study — Remainder Arithmetic Mod 7 (p. 155, Q6): Two numbers leave remainders 3 and 5 when divided by 7. Verify the remainders of their sum, difference, and product using specific numbers n1 = 10 and n2 = 12.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Sum 22 ÷ 7 -> rem 1; Difference 12 − 10 = 2 -> rem 2; Product 120 ÷ 7 -> 17×7 + 1 -> rem 1', true],
                    ['Sum rem 8; Difference rem 2; Product rem 15', false],
                    ['Sum rem 1; Difference rem 5; Product rem 3', false],
                    ['Sum rem 0; Difference rem 2; Product rem 1', false],
                ],
                'solution' => "Step 1: 10 = 7(1) + 3 and 12 = 7(1) + 5.\nStep 2: Sum = 22 = 7(3) + 1 (rem 1).\nStep 3: Difference = 12 − 10 = 2 (rem 2).\nStep 4: Product = 10 × 12 = 120 = 7(17) + 1 (rem 1).\nAnswer: Sum 22 ÷ 7 -> rem 1; Difference 12 − 10 = 2 -> rem 2; Product 120 ÷ 7 -> 17×7 + 1 -> rem 1",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We Distribute, Yet Things Multiply, Board Set-3',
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
