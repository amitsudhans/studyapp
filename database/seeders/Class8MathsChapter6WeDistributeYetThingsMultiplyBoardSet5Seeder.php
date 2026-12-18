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

class Class8MathsChapter6WeDistributeYetThingsMultiplyBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. By how much does the product ab increase when b is increased by 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a', true],
                    ['b', false],
                    ['a + 1', false],
                    ['ab + a', false],
                ],
                'solution' => "Step 1: a(b + 1) = ab + a.\nStep 2: Increase = a.\nAnswer: a",
            ],
            [
                'name' => '[Board S5] Q2. What is the increase in ab when a is increased by m and b is increased by n?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['an + bm + mn', true],
                    ['mn', false],
                    ['m + n', false],
                    ['ab + mn', false],
                ],
                'solution' => "Step 1: (a + m)(b + n) = ab + mb + an + mn.\nStep 2: Subtract ab: increase = an + bm + mn.\nAnswer: an + bm + mn",
            ],
            [
                'name' => '[Board S5] Q3. Expand: (a + b)(a + b).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a^2 + 2ab + b^2', true],
                    ['a^2 + b^2', false],
                    ['a^2 + ab + b^2', false],
                    ['2a + 2b', false],
                ],
                'solution' => "Step 1: (a + b)(a + b) = a^2 + ba + ab + b^2 = a^2 + 2ab + b^2.\nAnswer: a^2 + 2ab + b^2",
            ],
            [
                'name' => '[Board S5] Q4. Which of the following is Identity 1C?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(a + b)(a − b) = a^2 − b^2', true],
                    ['(a + b)^2 = a^2 + 2ab + b^2', false],
                    ['(a − b)^2 = a^2 − 2ab + b^2', false],
                    ['(a + b)(a − b) = a^2 + b^2', false],
                ],
                'solution' => "Step 1: Identity 1C is the difference of squares: (a + b)(a − b) = a^2 − b^2.\nAnswer: (a + b)(a − b) = a^2 − b^2",
            ],
            [
                'name' => '[Board S5] Q5. What is 495 × 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5445', true],
                    ['5345', false],
                    ['5455', false],
                    ['4951', false],
                ],
                'solution' => "Step 1: 495 × 11 = 4950 + 495 = 5445.\nAnswer: 5445",
            ],
            [
                'name' => '[Board S5] Q6. What is 9734 × 99?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['963,666', true],
                    ['963,766', false],
                    ['973,301', false],
                    ['962,666', false],
                ],
                'solution' => "Step 1: 973400 − 9734 = 963,666.\nAnswer: 963,666",
            ],
            [
                'name' => '[Board S5] Q7. Using Sridharacharya’s method, 31^2 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32 × 30 + 1 = 961', true],
                    ['30 × 30 + 1 = 901', false],
                    ['32 × 30 − 1 = 959', false],
                    ['31 × 30 + 1 = 931', false],
                ],
                'solution' => "Step 1: 31^2 = (31 + 1)(31 − 1) + 1^2 = 32 × 30 + 1 = 961.\nAnswer: 32 × 30 + 1 = 961",
            ],
            [
                'name' => '[Board S5] Q8. What is 197^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['38,809', true],
                    ['38,800', false],
                    ['39,809', false],
                    ['38,409', false],
                ],
                'solution' => "Step 1: 197^2 = (197 + 3)(197 − 3) + 3^2 = 200 × 194 + 9 = 38,809.\nAnswer: 38,809",
            ],
            [
                'name' => '[Board S5] Q9. What is the expansion of (7y − 3/(4z))^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49y^2 − 21y/(2z) + 9/(16z^2)', true],
                    ['49y^2 − 21y/(4z) + 9/(16z^2)', false],
                    ['49y^2 + 21y/(2z) + 9/(16z^2)', false],
                    ['49y^2 − 9/(16z^2)', false],
                ],
                'solution' => "Step 1: (7y)^2 − 2(7y)(3/(4z)) + (3/(4z))^2 = 49y^2 − 21y/(2z) + 9/(16z^2).\nAnswer: 49y^2 − 21y/(2z) + 9/(16z^2)",
            ],
            [
                'name' => '[Board S5] Q10. What is 72^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5184', true],
                    ['5084', false],
                    ['5164', false],
                    ['4984', false],
                ],
                'solution' => "Step 1: (70 + 2)^2 = 4900 + 280 + 4 = 5184.\nAnswer: 5184",
            ],
            [
                'name' => '[Board S5] Q11. What is 124^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15,376', true],
                    ['14,376', false],
                    ['15,276', false],
                    ['15,366', false],
                ],
                'solution' => "Step 1: (120 + 4)^2 = 14400 + 960 + 16 = 15,376.\nAnswer: 15,376",
            ],
            [
                'name' => '[Board S5] Q12. Which of the following is the correct expansion of (a + 2)(b + 4)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ab + 4a + 2b + 8', true],
                    ['ab + 8', false],
                    ['ab + 2a + 4b + 8', false],
                    ['ab + 6ab + 8', false],
                ],
                'solution' => "Step 1: (a + 2)(b + 4) = ab + 4a + 2b + 8.\nAnswer: ab + 4a + 2b + 8",
            ],
            [
                'name' => '[Board S5] Q13. In the 3 × 3 multiplication grid around pq, what is the bottom-right entry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(p + 1)(q + 1)', true],
                    ['(p − 1)(q − 1)', false],
                    ['(p + 1)(q − 1)', false],
                    ['pq + 1', false],
                ],
                'solution' => "Step 1: Bottom-right is 1 row down (p + 1) and 1 column right (q + 1): (p + 1)(q + 1).\nAnswer: (p + 1)(q + 1)",
            ],
            [
                'name' => '[Board S5] Q14. In Pattern (a) on p. 156 (Q11), how many basic units are in Step 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144', true],
                    ['131', false],
                    ['100', false],
                    ['121', false],
                ],
                'solution' => "Step 1: Formula = (y + 2)^2 -> at y = 10, 12^2 = 144.\nAnswer: 144",
            ],
            [
                'name' => '[Board S5] Q15. In Pattern (b) on p. 156 (Q11), how many basic units are in Step 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['131', true],
                    ['144', false],
                    ['121', false],
                    ['111', false],
                ],
                'solution' => "Step 1: Formula = (y + 1)^2 + y -> at y = 10, 11^2 + 10 = 121 + 10 = 131.\nAnswer: 131",
            ],
            [
                'name' => '[Board S5] Q16. What is the expanded form of (3 − x)(x − 6)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−x^2 + 9x − 18', true],
                    ['x^2 − 9x + 18', false],
                    ['−x^2 − 9x − 18', false],
                    ['−x^2 + 3x − 18', false],
                ],
                'solution' => "Step 1: 3x − 18 − x^2 + 6x = −x^2 + 9x − 18.\nAnswer: −x^2 + 9x − 18",
            ],
            [
                'name' => '[Board S5] Q17. What is the simplified form of 2(4^2 + 3^2) using Pattern 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7^2 + 1^2 (= 50)', true],
                    ['7^2 − 1^2', false],
                    ['4^2 + 3^2', false],
                    ['12^2 + 1^2', false],
                ],
                'solution' => "Step 1: 2(a^2 + b^2) = (a + b)^2 + (a − b)^2 = (4+3)^2 + (4−3)^2 = 7^2 + 1^2 = 50.\nAnswer: 7^2 + 1^2 (= 50)",
            ],
            [
                'name' => '[Board S5] Q18. What is the area of the dashed region in the L-shape figure (p. 154) when p = 6, r = 3.5, and s = 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13.75 sq. units', true],
                    ['40.25 sq. units', false],
                    ['54 sq. units', false],
                    ['27.5 sq. units', false],
                ],
                'solution' => "Step 1: ps − pr − sr + r^2 = (p − r)(s − r) = (6 − 3.5)(9 − 3.5) = 2.5 × 5.5 = 13.75 sq. units.\nAnswer: 13.75 sq. units",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): (m + n)^2 − 4mn = (n − m)^2. Reason (R): Expanding both sides gives m^2 − 2mn + n^2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: (m + n)^2 − 4mn = m^2 + 2mn + n^2 − 4mn = m^2 − 2mn + n^2 = (n − m)^2.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 3a(2b × 3c) = 6ab × 9ac = 54a^2bc. Reason (R): Multiplication distributes over multiplication just like it distributes over addition.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is false and Reason (R) is false.', true],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Multiplication does NOT distribute over multiplication; 3a(2b × 3c) = 18abc.\nStep 2: Both Assertion (A) and Reason (R) are false.\nAnswer: Assertion (A) is false and Reason (R) is false.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Expand: (i) (a + b)^2 and (ii) (a − b)^2 using the distributive property.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) a^2 + 2ab + b^2; (ii) a^2 − 2ab + b^2', true],
                    ['(i) a^2 + b^2; (ii) a^2 − b^2', false],
                    ['(i) a^2 + ab + b^2; (ii) a^2 − ab + b^2', false],
                    ['(i) 2a + 2b; (ii) 2a − 2b', false],
                ],
                'solution' => "Step 1: (a + b)(a + b) = a^2 + ab + ba + b^2 = a^2 + 2ab + b^2.\nStep 2: (a − b)(a − b) = a^2 − ab − ba + b^2 = a^2 − 2ab + b^2.\nAnswer: (i) a^2 + 2ab + b^2; (ii) a^2 − 2ab + b^2",
            ],
            [
                'name' => '[Board S5] Q22. Evaluate: (i) 46^2 and (ii) 91^2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 2116, (ii) 8281', true],
                    ['(i) 2016, (ii) 8181', false],
                    ['(i) 2116, (ii) 8181', false],
                    ['(i) 2136, (ii) 8281', false],
                ],
                'solution' => "Step 1: 46^2 = (40 + 6)^2 = 1600 + 480 + 36 = 2116.\nStep 2: 91^2 = (100 − 9)^2 = 10000 − 1800 + 81 = 8281.\nAnswer: (i) 2116, (ii) 8281",
            ],
            [
                'name' => '[Board S5] Q23. Find the value of (i) 397 × 403 and (ii) 45 × 55 using Identity 1C.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 159,991; (ii) 2475', true],
                    ['(i) 160,009; (ii) 2525', false],
                    ['(i) 159,991; (ii) 2525', false],
                    ['(i) 159,999; (ii) 2475', false],
                ],
                'solution' => "Step 1: 397 × 403 = (400 − 3)(400 + 3) = 160000 − 9 = 159,991.\nStep 2: 45 × 55 = (50 − 5)(50 + 5) = 2500 − 25 = 2475.\nAnswer: (i) 159,991; (ii) 2475",
            ],
            [
                'name' => '[Board S5] Q24. Express 100 as a difference of two squares and check 26^2 − 24^2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['26^2 − 24^2 = 676 − 576 = 100', true],
                    ['25^2 − 15^2 = 100', false],
                    ['15^2 − 5^2 = 100', false],
                    ['26^2 − 24^2 = 200', false],
                ],
                'solution' => "Step 1: 26^2 = 676 and 24^2 = 576.\nStep 2: 676 − 576 = 100.\nAnswer: 26^2 − 24^2 = 676 − 576 = 100",
            ],
            [
                'name' => '[Board S5] Q25. Evaluate: (i) 5678 × 11 and (ii) 23478 × 999.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 62,458; (ii) 23,454,522', true],
                    ['(i) 62,458; (ii) 23,455,522', false],
                    ['(i) 61,458; (ii) 23,454,522', false],
                    ['(i) 62,358; (ii) 23,477,999', false],
                ],
                'solution' => "Step 1: 5678 × 11 = 56780 + 5678 = 62,458.\nStep 2: 23478 × (1000 − 1) = 23478000 − 23478 = 23,454,522.\nAnswer: (i) 62,458; (ii) 23,454,522",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Expand: (i) (4y + 7)(y + 11z − 3) and (ii) (10a + b)(10c + d).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 4y^2 + 44yz + 77z − 5y − 21; (ii) 100ac + 10ad + 10bc + bd', true],
                    ['(i) 4y^2 + 44yz + 77z + 5y − 21; (ii) 100ac + 10ad + 10bc + bd', false],
                    ['(i) 4y^2 + 44yz + 77z − 5y − 21; (ii) 10ac + ad + bc + bd', false],
                    ['(i) 4y^2 + 44yz − 5y − 21; (ii) 100ac + bd', false],
                ],
                'solution' => "Step 1: (i) 4y^2 + 44yz − 12y + 7y + 77z − 21 = 4y^2 + 44yz + 77z − 5y − 21.\nStep 2: (ii) 100ac + 10ad + 10bc + bd.\nAnswer: (i) 4y^2 + 44yz + 77z − 5y − 21; (ii) 100ac + 10ad + 10bc + bd",
            ],
            [
                'name' => '[Board S5] Q27. Expand: (i) (a + b)(a^2 + 2ab + b^2) and (ii) (a − b)(a^3 + a^2b + ab^2 + b^3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) a^3 + 3a^2b + 3ab^2 + b^3; (ii) a^4 − b^4', true],
                    ['(i) a^3 + b^3; (ii) a^4 + b^4', false],
                    ['(i) a^3 + 3a^2b + 3ab^2 + b^3; (ii) a^4 + b^4', false],
                    ['(i) a^3 + 2a^2b + 2ab^2 + b^3; (ii) a^4 − b^4', false],
                ],
                'solution' => "Step 1: (i) a^3 + a^2b + 2a^2b + 2ab^2 + ab^2 + b^3 = a^3 + 3a^2b + 3ab^2 + b^3.\nStep 2: (ii) Telescoping terms cancel, leaving a^4 − b^4.\nAnswer: (i) a^3 + 3a^2b + 3ab^2 + b^3; (ii) a^4 − b^4",
            ],
            [
                'name' => '[Board S5] Q28. Show that (k + 1)(k + 2) − (k + 3) is NOT always 2, and (2q + 1)(2q − 3) is NOT a multiple of 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(k+1)(k+2)−(k+3) = k^2 + 2k − 1 (e.g., at k=2 equals 7 ≠ 2); (2q+1)(2q−3) = 4q^2 − 4q − 3 (leaves remainder 1 mod 4, odd).', true],
                    ['(k+1)(k+2)−(k+3) = k^2 + 3k + 2; (2q+1)(2q−3) = 4q^2 − 3.', false],
                    ['Both expressions are always multiples of 2.', false],
                    ['At k = 1, (k+1)(k+2)−(k+3) = 2, so it is always 2.', false],
                ],
                'solution' => "Step 1: (k^2 + 3k + 2) − (k + 3) = k^2 + 2k − 1 (equals 2 at k=1, but 7 at k=2).\nStep 2: (2q + 1)(2q − 3) = 4q^2 − 4q − 3 = 4(q^2 − q − 1) + 1 (always odd, never a multiple of 4).\nAnswer: (k+1)(k+2)−(k+3) = k^2 + 2k − 1 (e.g., at k=2 equals 7 ≠ 2); (2q+1)(2q−3) = 4q^2 − 4q − 3 (leaves remainder 1 mod 4, odd).",
            ],
            [
                'name' => '[Board S5] Q29. Check whether (6n + 2)^2 − (4n + 3)^2 is 5 less than a square number, by expanding it.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['False: (36n^2+24n+4) − (16n^2+24n+9) = 20n^2 − 5; 20n^2 is not a square number in general (e.g., n=1 gives 15, which is 5 less than 20, not a square).', true],
                    ['True: it equals 16n^2 − 5 = (4n)^2 − 5.', false],
                    ['True: it equals 25n^2 − 5.', false],
                    ['False: it equals 20n^2 + 5.', false],
                ],
                'solution' => "Step 1: (6n + 2)^2 = 36n^2 + 24n + 4; (4n + 3)^2 = 16n^2 + 24n + 9.\nStep 2: Difference = 20n^2 − 5.\nStep 3: At n = 1, value is 15; 15 + 5 = 20, which is not a square number, so the statement is False.\nAnswer: False: (36n^2+24n+4) − (16n^2+24n+9) = 20n^2 − 5; 20n^2 is not a square number in general (e.g., n=1 gives 15, which is 5 less than 20, not a square).",
            ],
            [
                'name' => '[Board S5] Q30. Expand: (i) (b − 6)^2, (ii) (−2a + 3)^2, and (iii) (6x + 5y)^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) b^2 − 12b + 36; (ii) 4a^2 − 12a + 9; (iii) 36x^2 + 60xy + 25y^2', true],
                    ['(i) b^2 − 12b + 36; (ii) −4a^2 − 12a + 9; (iii) 36x^2 + 60xy + 25y^2', false],
                    ['(i) b^2 + 12b + 36; (ii) 4a^2 − 12a + 9; (iii) 36x^2 + 30xy + 25y^2', false],
                    ['(i) b^2 − 36; (ii) 4a^2 + 9; (iii) 36x^2 + 25y^2', false],
                ],
                'solution' => "Step 1: (b − 6)^2 = b^2 − 12b + 36.\nStep 2: (−2a + 3)^2 = 4a^2 − 12a + 9.\nStep 3: (6x + 5y)^2 = 36x^2 + 60xy + 25y^2.\nAnswer: (i) b^2 − 12b + 36; (ii) 4a^2 − 12a + 9; (iii) 36x^2 + 60xy + 25y^2",
            ],
            [
                'name' => '[Board S5] Q31. Using the general rule for 10001, evaluate 3874 × 10001 and 265831 × 1001.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['38,743,874 and 266,096,831', true],
                    ['38,740,001 and 266,096,831', false],
                    ['38,743,874 and 265,831,001', false],
                    ['38,733,874 and 266,096,831', false],
                ],
                'solution' => "Step 1: dcba × 10001 = dcba0000 + dcba = dcbabcba? Specifically, 38740000 + 3874 = 38,743,874.\nStep 2: 265831 × 1001 = 265831000 + 265831 = 266,096,831.\nAnswer: 38,743,874 and 266,096,831",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Using Identity 1, find the general formula for (a + m)(b + n) and use it to evaluate: (i) (a + 1)(b + 1), (ii) (a + 1)(b − 1), (iii) (a − 2)(b + 3), and (iv) (a − 3)(b − 4).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['ab+mb+an+mn; (i) ab+a+b+1; (ii) ab+b−a−1; (iii) ab+3a−2b−6; (iv) ab−4a−3b+12', true],
                    ['ab+mb+an+mn; (i) ab+a+b+1; (ii) ab−b+a−1; (iii) ab−3a+2b−6; (iv) ab−4a−3b−12', false],
                    ['ab+mn; (i) ab+1; (ii) ab−1; (iii) ab−6; (iv) ab+12', false],
                    ['ab+mb+an+mn; (i) ab+a+b+1; (ii) ab+b−a−1; (iii) ab+3a−2b+6; (iv) ab−4a−3b+12', false],
                ],
                'solution' => "Step 1: (a + m)(b + n) = ab + mb + an + mn.\nStep 2: (i) m=1, n=1 -> ab + b + a + 1.\nStep 3: (ii) m=1, n=−1 -> ab + b − a − 1.\nStep 4: (iii) m=−2, n=3 -> ab + 3a − 2b − 6.\nStep 5: (iv) m=−3, n=−4 -> ab − 4a − 3b + 12.\nAnswer: ab+mb+an+mn; (i) ab+a+b+1; (ii) ab+b−a−1; (iii) ab+3a−2b−6; (iv) ab−4a−3b+12",
            ],
            [
                'name' => '[Board S5] Q33. Compute the five squares from p. 149 (Q3) using Identities 1A/1B or Sridharacharya’s method: 406^2, 72^2, 145^2, 1097^2, and 124^2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['164,836; 5,184; 21,025; 1,203,409; 15,376', true],
                    ['164,836; 5,084; 21,025; 1,203,409; 15,376', false],
                    ['164,836; 5,184; 20,025; 1,203,409; 15,276', false],
                    ['164,836; 5,184; 21,025; 1,204,409; 15,376', false],
                ],
                'solution' => "Step 1: 406^2 = (400+6)^2 = 164,836.\nStep 2: 72^2 = (70+2)^2 = 5,184.\nStep 3: 145^2 = (140+5)^2 = 21,025.\nStep 4: 1097^2 = (1100−3)^2 = 1,203,409.\nStep 5: 124^2 = (120+4)^2 = 15,376.\nAnswer: 164,836; 5,184; 21,025; 1,203,409; 15,376",
            ],
            [
                'name' => '[Board S5] Q34. For the three rectangles of dimensions x by y (Fig. 1, p. 153–154), derive the shaded area using Anusha’s, Vaishnavi’s, and Aditya’s methods, and show they all equal x(x − y).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Anusha: x^2 − xy; Vaishnavi: x(x + 2y) − 3xy = x^2 − xy; Aditya: 2x((x − y)/2) = x(x − y) = x^2 − xy.', true],
                    ['Anusha: x^2 − 2xy; Vaishnavi: x(x+2y)−xy; Aditya: x(x−y).', false],
                    ['Vaishnavi’s method gives x^2 + xy.', false],
                    ['Aditya’s method gives (x − y)^2.', false],
                ],
                'solution' => "Step 1: Anusha: Area(ABCD) − Area(EFGH) = x^2 − xy.\nStep 2: Vaishnavi: Area(PQSR) − 3 rectangles = x(x + 2y) − 3xy = x^2 + 2xy − 3xy = x^2 − xy.\nStep 3: Aditya: 2 × Area(JKLM) = 2x((x − y)/2) = x(x − y) = x^2 − xy.\nAnswer: Anusha: x^2 − xy; Vaishnavi: x(x + 2y) − 3xy = x^2 − xy; Aditya: 2x((x − y)/2) = x(x − y) = x^2 − xy.",
            ],
            [
                'name' => '[Board S5] Q35. Compare (i) 14 × 26 vs 16 × 24 and (ii) 25 × 75 vs 26 × 74 without full multiplication, and explain why numbers closer together with the same sum have a larger product.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['16×24 > 14×26 by 20; 26×74 > 25×75 by 49; if sum is 2m, (m−d)(m+d) = m^2 − d^2 is larger when d is smaller.', true],
                    ['14×26 > 16×24 by 20; 25×75 > 26×74 by 49.', false],
                    ['Numbers farther apart have a larger product.', false],
                    ['All pairs with the same sum have the same product.', false],
                ],
                'solution' => "Step 1: 14×26 = 20^2 − 6^2 = 364 vs 16×24 = 20^2 − 4^2 = 384 (diff 20).\nStep 2: 25×75 = 50^2 − 25^2 vs 26×74 = 50^2 − 24^2 (diff 25^2 − 24^2 = 49).\nStep 3: Since (m − d)(m + d) = m^2 − d^2, a smaller difference d gives a larger product.\nAnswer: 16×24 > 14×26 by 20; 26×74 > 25×75 by 49; if sum is 2m, (m−d)(m+d) = m^2 − d^2 is larger when d is smaller.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study — Fast Squaring by Sridharacharya: A student needs to compute 97^2 and 205^2 mentally using Sridharacharya’s identity a^2 = (a + b)(a − b) + b^2. Choose convenient values of b and find both squares.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['97^2 (b=3): 100×94 + 9 = 9409; 205^2 (b=5): 210×200 + 25 = 42,025', true],
                    ['97^2 = 9400; 205^2 = 42,000', false],
                    ['97^2 = 9391; 205^2 = 41,975', false],
                    ['97^2 = 9509; 205^2 = 42,125', false],
                ],
                'solution' => "Step 1: 97^2 = (97 + 3)(97 − 3) + 3^2 = 100 × 94 + 9 = 9409.\nStep 2: 205^2 = (205 + 5)(205 − 5) + 5^2 = 210 × 200 + 25 = 42,025.\nAnswer: 97^2 (b=3): 100×94 + 9 = 9409; 205^2 (b=5): 210×200 + 25 = 42,025",
            ],
            [
                'name' => '[Board S5] Q37. Case Study — Park Design & Tiling (p. 156, Q10): In Dhauli park, the tiled path has area 8w(w + g). If g = 10 ft and w = 2.5 ft, find the total area of the park, the area of the two green plots, and the tiled path area.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Total park = 450 sq. ft.; Two green plots = 200 sq. ft.; Tiled path = 250 sq. ft.', true],
                    ['Total park = 300 sq. ft.; Two green plots = 100 sq. ft.; Tiled path = 200 sq. ft.', false],
                    ['Total park = 450 sq. ft.; Two green plots = 250 sq. ft.; Tiled path = 200 sq. ft.', false],
                    ['Tiled path = 125 sq. ft.', false],
                ],
                'solution' => "Step 1: Length = 2(10) + 4(2.5) = 30 ft; Breadth = 10 + 2(2.5) = 15 ft -> Total park = 30 × 15 = 450 sq. ft.\nStep 2: Two green plots = 2 × 10^2 = 200 sq. ft.\nStep 3: Tiled path = 8(2.5)(2.5 + 10) = 20 × 12.5 = 250 sq. ft. (450 − 200 = 250).\nAnswer: Total park = 450 sq. ft.; Two green plots = 200 sq. ft.; Tiled path = 250 sq. ft.",
            ],
            [
                'name' => '[Board S5] Q38. Case Study — Calendar Diagonal Trick: In any 2 × 2 square on a monthly calendar (a, a+1, a+7, a+8), a student picks a = 11. Compute both diagonal products and verify the constant difference.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['12 × 18 = 216 and 11 × 19 = 209; difference = 216 − 209 = 7', true],
                    ['12 × 18 = 216 and 11 × 19 = 210; difference = 6', false],
                    ['11 × 12 = 132 and 18 × 19 = 342; difference = 210', false],
                    ['Difference = 8', false],
                ],
                'solution' => "Step 1: The 2 × 2 square is (11, 12) on top and (18, 19) on bottom.\nStep 2: Diagonal products: 12 × 18 = 216 and 11 × 19 = 209.\nStep 3: Difference = 216 − 209 = 7.\nAnswer: 12 × 18 = 216 and 11 × 19 = 209; difference = 216 − 209 = 7",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We Distribute, Yet Things Multiply, Board Set-5',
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
