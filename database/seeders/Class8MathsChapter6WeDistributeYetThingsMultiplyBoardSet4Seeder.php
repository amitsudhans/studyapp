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

class Class8MathsChapter6WeDistributeYetThingsMultiplyBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. If a is increased by 1 and b is decreased by 1 in the product ab, what is the resulting product?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ab + b − a − 1', true],
                    ['ab − 1', false],
                    ['ab + a − b − 1', false],
                    ['ab + a + b + 1', false],
                ],
                'solution' => "Step 1: (a + 1)(b − 1) = (a + 1)b − (a + 1)(1) = ab + b − a − 1.\nAnswer: ab + b − a − 1",
            ],
            [
                'name' => '[Board S4] Q2. Expand: (a + u)(b − v).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ab + ub − av − uv', true],
                    ['ab − ub + av − uv', false],
                    ['ab + ub + av + uv', false],
                    ['ab − uv', false],
                ],
                'solution' => "Step 1: (a + u)(b − v) = (a + u)b − (a + u)v = ab + ub − av − uv.\nAnswer: ab + ub − av − uv",
            ],
            [
                'name' => '[Board S4] Q3. What is 94 × 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1034', true],
                    ['934', false],
                    ['1044', false],
                    ['944', false],
                ],
                'solution' => "Step 1: 94 × 11 = 940 + 94 = 1034.\nAnswer: 1034",
            ],
            [
                'name' => '[Board S4] Q4. What is 89 × 101?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8989', true],
                    ['8998', false],
                    ['8909', false],
                    ['9089', false],
                ],
                'solution' => "Step 1: 89 × (100 + 1) = 8900 + 89 = 8989.\nAnswer: 8989",
            ],
            [
                'name' => '[Board S4] Q5. What is 949 × 101?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['95,849', true],
                    ['94,849', false],
                    ['95,949', false],
                    ['94,949', false],
                ],
                'solution' => "Step 1: 949 × 101 = 94900 + 949 = 95,849.\nAnswer: 95,849",
            ],
            [
                'name' => '[Board S4] Q6. Using Identity 1A, what is 65^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4225', true],
                    ['3625', false],
                    ['4025', false],
                    ['4125', false],
                ],
                'solution' => "Step 1: (60 + 5)^2 = 3600 + 600 + 25 = 4225.\nAnswer: 4225",
            ],
            [
                'name' => '[Board S4] Q7. Using Identity 1B, what is 55^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3025', true],
                    ['3625', false],
                    ['2525', false],
                    ['3125', false],
                ],
                'solution' => "Step 1: (60 − 5)^2 = 3600 − 600 + 25 = 3025.\nAnswer: 3025",
            ],
            [
                'name' => '[Board S4] Q8. What is the expansion of (a − b)(a^2 + ab + b^2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a^3 − b^3', true],
                    ['a^3 + b^3', false],
                    ['a^3 − 3a^2b + 3ab^2 − b^3', false],
                    ['a^2 − b^2', false],
                ],
                'solution' => "Step 1: Cross terms +a^2b − a^2b and +ab^2 − ab^2 cancel out, leaving a^3 − b^3.\nAnswer: a^3 − b^3",
            ],
            [
                'name' => '[Board S4] Q9. Which of the following equals 11^2 + 1^2 using Pattern 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2(6^2 + 5^2)', true],
                    ['2(6^2 − 5^2)', false],
                    ['(6 + 5)^2', false],
                    ['6^2 + 5^2', false],
                ],
                'solution' => "Step 1: 2(6^2 + 5^2) = (6 + 5)^2 + (6 − 5)^2 = 11^2 + 1^2 = 122.\nAnswer: 2(6^2 + 5^2)",
            ],
            [
                'name' => '[Board S4] Q10. What is the value of 14 × 6 in Pattern 2 (p. 148)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^2 − 4^2 (= 84)', true],
                    ['10^2 + 4^2', false],
                    ['14^2 − 6^2', false],
                    ['10^2 − 6^2', false],
                ],
                'solution' => "Step 1: 10^2 − 4^2 = (10 + 4)(10 − 4) = 14 × 6 = 84.\nAnswer: 10^2 − 4^2 (= 84)",
            ],
            [
                'name' => '[Board S4] Q11. What is the correct expansion of (b − 6)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['b^2 − 12b + 36', true],
                    ['b^2 − 36', false],
                    ['b^2 + 12b + 36', false],
                    ['b^2 − 6b + 36', false],
                ],
                'solution' => "Step 1: b^2 − 2(b)(6) + 6^2 = b^2 − 12b + 36.\nAnswer: b^2 − 12b + 36",
            ],
            [
                'name' => '[Board S4] Q12. What is the correct expansion of (−2a + 3)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4a^2 − 12a + 9', true],
                    ['−4a^2 − 12a + 9', false],
                    ['4a^2 + 12a + 9', false],
                    ['4a^2 − 6a + 9', false],
                ],
                'solution' => "Step 1: (−2a)^2 + 2(−2a)(3) + 3^2 = 4a^2 − 12a + 9.\nAnswer: 4a^2 − 12a + 9",
            ],
            [
                'name' => '[Board S4] Q13. If the middle number of a 3 × 3 multiplication grid is pq, what is the top-left entry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(p − 1)(q − 1)', true],
                    ['(p + 1)(q + 1)', false],
                    ['(p − 1)(q + 1)', false],
                    ['pq − 1', false],
                ],
                'solution' => "Step 1: Top-left is 1 row up (p − 1) and 1 column left (q − 1): (p − 1)(q − 1).\nAnswer: (p − 1)(q − 1)",
            ],
            [
                'name' => '[Board S4] Q14. In Pattern (a) of Figure it Out Q11 (p. 156), Step 1 = 9, Step 2 = 16, Step 3 = 25. What is the expression for Step y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(y + 2)^2', true],
                    ['(y + 1)^2', false],
                    ['y^2 + 8', false],
                    ['3y^2', false],
                ],
                'solution' => "Step 1: 9 = (1+2)^2, 16 = (2+2)^2, 25 = (3+2)^2 -> (y + 2)^2.\nAnswer: (y + 2)^2",
            ],
            [
                'name' => '[Board S4] Q15. In Pattern (b) of Figure it Out Q11 (p. 156), Step 1 = 5, Step 2 = 11, Step 3 = 19. What is the expression for Step y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(y + 1)^2 + y', true],
                    ['(y + 2)^2', false],
                    ['y^2 + 4', false],
                    ['2y + 3', false],
                ],
                'solution' => "Step 1: 5 = 2^2 + 1, 11 = 3^2 + 2, 19 = 4^2 + 3 -> (y + 1)^2 + y.\nAnswer: (y + 1)^2 + y",
            ],
            [
                'name' => '[Board S4] Q16. Which statement in Figure it Out Q5 (p. 155) is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Squares of even numbers are multiples of 4, and squares of odd numbers are 1 more than multiples of 8', true],
                    ['(k + 1)(k + 2) − (k + 3) is always 2', false],
                    ['(2q + 1)(2q − 3) is always a multiple of 4', false],
                    ['(6n + 2)^2 − (4n + 3)^2 is always 5 less than a square number', false],
                ],
                'solution' => "Step 1: (2n)^2 = 4n^2 (mult of 4) and (2n+1)^2 = 4n(n+1)+1 = 8k+1 (True).\nStep 2: The other three statements are False.\nAnswer: Squares of even numbers are multiples of 4, and squares of odd numbers are 1 more than multiples of 8",
            ],
            [
                'name' => '[Board S4] Q17. What is the area of the walking path in the Dhauli park (p. 156, Q10) in terms of g and w?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8w(w + g)', true],
                    ['2g^2 + 8wg', false],
                    ['4w(w + g)', false],
                    ['(2g + 4w)(g + 2w)', false],
                ],
                'solution' => "Step 1: (2g + 4w)(g + 2w) − 2g^2 = 2g^2 + 8wg + 8w^2 − 2g^2 = 8w(w + g).\nAnswer: 8w(w + g)",
            ],
            [
                'name' => '[Board S4] Q18. What is the value of (a + b) × (1/2)(a + b)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(1/2)(a + b)^2', true],
                    ['(a + b)^2', false],
                    ['(1/2)(a^2 + b^2)', false],
                    ['(1/4)(a + b)^2', false],
                ],
                'solution' => "Step 1: (a + b) × (1/2)(a + b) = (1/2)(a + b)^2.\nAnswer: (1/2)(a + b)^2",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): (a − b)^2 = (b − a)^2 for all numbers a and b. Reason (R): Both expressions expand to a^2 − 2ab + b^2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: (a − b)^2 = a^2 − 2ab + b^2 and (b − a)^2 = b^2 − 2ba + a^2 = a^2 − 2ab + b^2.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): 5w^2 + 6w simplifies to 11w^2. Reason (R): Terms with the same variable letter can always be added even if their exponents differ.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is false and Reason (R) is false.', true],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 5w^2 and 6w are unlike terms (w^2 vs w), so they cannot be combined into 11w^2 (both A and R are false).\nAnswer: Assertion (A) is false and Reason (R) is false.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Compute using Identity 1C: (i) 98 × 102 and (ii) 43 × 45.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 9996, (ii) 1935', true],
                    ['(i) 10004, (ii) 1935', false],
                    ['(i) 9996, (ii) 1925', false],
                    ['(i) 9964, (ii) 1936', false],
                ],
                'solution' => "Step 1: 98 × 102 = (100 − 2)(100 + 2) = 10000 − 4 = 9996.\nStep 2: 43 × 45 = (44 − 1)(44 + 1) = 1936 − 1 = 1935.\nAnswer: (i) 9996, (ii) 1935",
            ],
            [
                'name' => '[Board S4] Q22. Expand: (i) (3a/2)(a − b + 1/5) and (ii) (2/3)(15 + 6a).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) (3/2)a^2 − (3/2)ab + (3/10)a; (ii) 10 + 4a', true],
                    ['(i) (3/2)a^2 − (3/2)ab + 1/5; (ii) 10 + 6a', false],
                    ['(i) (3/2)a^2 + (3/2)ab + (3/10)a; (ii) 10 + 4a', false],
                    ['(i) 3a^2 − 3ab + (3/5)a; (ii) 10 + 4a', false],
                ],
                'solution' => "Step 1: (3a/2)(a − b + 1/5) = (3/2)a^2 − (3/2)ab + (3/10)a.\nStep 2: (2/3)(15 + 6a) = 10 + 4a.\nAnswer: (i) (3/2)a^2 − (3/2)ab + (3/10)a; (ii) 10 + 4a",
            ],
            [
                'name' => '[Board S4] Q23. Find the value of 91^2 using Identity 1B and 104^2 using Identity 1A.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['91^2 = 8281 and 104^2 = 10,816', true],
                    ['91^2 = 8181 and 104^2 = 10,816', false],
                    ['91^2 = 8281 and 104^2 = 10,416', false],
                    ['91^2 = 8291 and 104^2 = 10,804', false],
                ],
                'solution' => "Step 1: 91^2 = (100 − 9)^2 = 10000 − 1800 + 81 = 8281.\nStep 2: 104^2 = (100 + 4)^2 = 10000 + 800 + 16 = 10,816.\nAnswer: 91^2 = 8281 and 104^2 = 10,816",
            ],
            [
                'name' => '[Board S4] Q24. Find 3 examples where (a + 1)(b − 1) < ab (the product decreases when one factor increases by 1 and the other decreases by 1).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['e.g., (a=10, b=3 -> 30 to 22), (a=5, b=2 -> 10 to 6), (a=8, b=4 -> 32 to 27)', true],
                    ['e.g., (a=3, b=10), (a=2, b=5), (a=4, b=8)', false],
                    ['Product never decreases when a increases by 1.', false],
                    ['Only negative integers can make the product decrease.', false],
                ],
                'solution' => "Step 1: (a + 1)(b − 1) = ab + (b − a − 1).\nStep 2: Whenever b − a − 1 < 0 (i.e., a ≥ b), the product decreases: e.g., (10, 3): 30->22; (5, 2): 10->6; (8, 4): 32->27.\nAnswer: e.g., (a=10, b=3 -> 30 to 22), (a=5, b=2 -> 10 to 6), (a=8, b=4 -> 32 to 27)",
            ],
            [
                'name' => '[Board S4] Q25. Using Pattern 1, express (i) 2(2^2 + 1^2) and (ii) 2(5^2 + 3^2) as sums of two squares.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 3^2 + 1^2; (ii) 8^2 + 2^2', true],
                    ['(i) 2^2 + 1^2; (ii) 5^2 + 3^2', false],
                    ['(i) 3^2 − 1^2; (ii) 8^2 − 2^2', false],
                    ['(i) 4^2 + 1^2; (ii) 8^2 + 4^2', false],
                ],
                'solution' => "Step 1: 2(2^2 + 1^2) = (2+1)^2 + (2−1)^2 = 3^2 + 1^2 (= 10).\nStep 2: 2(5^2 + 3^2) = (5+3)^2 + (5−3)^2 = 8^2 + 2^2 (= 68).\nAnswer: (i) 3^2 + 1^2; (ii) 8^2 + 2^2",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. Expand: (i) (a + ab − 3b^2)(4 + b) and (ii) −(2y + 5)(3y + 4).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 4a + 5ab + ab^2 − 12b^2 − 3b^3; (ii) −6y^2 − 23y − 20', true],
                    ['(i) 4a + 5ab + ab^2 − 12b^2 − 3b^3; (ii) −6y^2 + 23y + 20', false],
                    ['(i) 4a + 4ab + ab^2 − 12b^2 − 3b^3; (ii) −6y^2 − 23y − 20', false],
                    ['(i) 4a + 5ab − 12b^2 − 3b^3; (ii) −6y^2 − 7y − 20', false],
                ],
                'solution' => "Step 1: (i) 4a + 4ab − 12b^2 + ab + ab^2 − 3b^3 = 4a + 5ab + ab^2 − 12b^2 − 3b^3.\nStep 2: (ii) −(6y^2 + 23y + 20) = −6y^2 − 23y − 20.\nAnswer: (i) 4a + 5ab + ab^2 − 12b^2 − 3b^3; (ii) −6y^2 − 23y − 20",
            ],
            [
                'name' => '[Board S4] Q27. Compute 406^2, 72^2, and 145^2 using Identity 1A.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['164,836; 5,184; 21,025', true],
                    ['164,836; 5,084; 21,025', false],
                    ['160,836; 5,184; 20,025', false],
                    ['164,836; 5,184; 21,225', false],
                ],
                'solution' => "Step 1: 406^2 = (400 + 6)^2 = 160000 + 4800 + 36 = 164,836.\nStep 2: 72^2 = (70 + 2)^2 = 4900 + 280 + 4 = 5,184.\nStep 3: 145^2 = (140 + 5)^2 = 19600 + 1400 + 25 = 21,025.\nAnswer: 164,836; 5,184; 21,025",
            ],
            [
                'name' => '[Board S4] Q28. Evaluate in one line: (i) 3874 × 11, (ii) 495 × 11, and (iii) 9734 × 99.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 42,614; (ii) 5,445; (iii) 963,666', true],
                    ['(i) 42,514; (ii) 5,445; (iii) 963,666', false],
                    ['(i) 42,614; (ii) 5,345; (iii) 962,666', false],
                    ['(i) 42,614; (ii) 5,445; (iii) 973,301', false],
                ],
                'solution' => "Step 1: 3874 × 11 = 38740 + 3874 = 42,614.\nStep 2: 495 × 11 = 4950 + 495 = 5,445.\nStep 3: 9734 × 99 = 973400 − 9734 = 963,666.\nAnswer: (i) 42,614; (ii) 5,445; (iii) 963,666",
            ],
            [
                'name' => '[Board S4] Q29. Prove that n^2 − (n − 1)(n + 1) = 1 for all numbers n, and verify it for n = 15 and n = −4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['n^2 − (n^2 − 1) = 1; at n=15: 225 − 14×16 = 225 − 224 = 1; at n=−4: 16 − (−5)(−3) = 16 − 15 = 1.', true],
                    ['At n = −4, the result is −1.', false],
                    ['n^2 − (n − 1)(n + 1) = 2n.', false],
                    ['At n = 15, 225 − 224 = 0.', false],
                ],
                'solution' => "Step 1: (n − 1)(n + 1) = n^2 − 1, so n^2 − (n^2 − 1) = 1.\nStep 2: For n = 15: 15^2 − 14×16 = 225 − 224 = 1.\nStep 3: For n = −4: (−4)^2 − (−5)(−3) = 16 − 15 = 1.\nAnswer: n^2 − (n^2 − 1) = 1; at n=15: 225 − 14×16 = 225 − 224 = 1; at n=−4: 16 − (−5)(−3) = 16 − 15 = 1.",
            ],
            [
                'name' => '[Board S4] Q30. Check Boxes 1, 2, 3, and 4 on p. 150, explain the mistake in each, and write the correct simplified form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(1) 15p^2 − 6pq; (2) 5x + 10; (3) 3y + 4; (4) 25m^2 + 60mn + 36n^2', true],
                    ['(1) 15p^2 + 6pq; (2) 5x + 3; (3) 3y + 4; (4) 25m^2 + 36n^2', false],
                    ['(1) p − 2q; (2) 5x + 10; (3) y^2 + 4y + 4; (4) 25m^2 + 60mn + 36n^2', false],
                    ['(1) 15p^2 − 6pq; (2) 5x + 10; (3) 3y + 2; (4) 25m^2 + 30mn + 36n^2', false],
                ],
                'solution' => "Step 1: (1) −3p(−5p+2q) = 15p^2 − 6pq (forgot to multiply −3p).\nStep 2: (2) 2(x−1)+3(x+4) = 2x−2+3x+12 = 5x + 10 (forgot 2×(−1)).\nStep 3: (3) y+2(y+2) = 3y + 4 (treated y+2 as factor).\nStep 4: (4) (5m+6n)^2 = 25m^2 + 60mn + 36n^2 (forgot 2ab term).\nAnswer: (1) 15p^2 − 6pq; (2) 5x + 10; (3) 3y + 4; (4) 25m^2 + 60mn + 36n^2",
            ],
            [
                'name' => '[Board S4] Q31. Find the number of square tiles in Step 1, Step 2, Step 3, Step 4, and Step 10 of the border pattern on p. 152–153.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8, 12, 16, 20, and 44', true],
                    ['8, 12, 16, 20, and 40', false],
                    ['9, 16, 25, 36, and 144', false],
                    ['8, 16, 24, 32, and 80', false],
                ],
                'solution' => "Step 1: Formula = (n + 2)^2 − n^2 = 4n + 4.\nStep 2: n=1->8, n=2->12, n=3->16, n=4->20, n=10->44.\nAnswer: 8, 12, 16, 20, and 44",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Expand all six products in Figure it Out Q2 (p. 143): (i) (3+u)(v−3), (ii) (2/3)(15+6a), (iii) (10a+b)(10c+d), (iv) (3−x)(x−6), (v) (−5a+b)(c+d), (vi) (5+z)(y+9).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3v−3u+uv−9; 10+4a; 100ac+10ad+10bc+bd; −x^2+9x−18; −5ac−5ad+bc+bd; 5y+yz+9z+45', true],
                    ['3v+3u+uv−9; 10+4a; 100ac+bd; −x^2−9x−18; −5ac−5ad+bc+bd; 5y+yz+9z+45', false],
                    ['3v−3u+uv−9; 10+6a; 100ac+10ad+10bc+bd; x^2−9x+18; −5ac+5ad+bc+bd; 5y+9z+45', false],
                    ['All products simplify to binomials.', false],
                ],
                'solution' => "Step 1: (i) 3v − 3u + uv − 9.\nStep 2: (ii) 10 + 4a.\nStep 3: (iii) 100ac + 10ad + 10bc + bd.\nStep 4: (iv) −x^2 + 9x − 18.\nStep 5: (v) −5ac − 5ad + bc + bd; (vi) 5y + yz + 9z + 45.\nAnswer: 3v−3u+uv−9; 10+4a; 100ac+10ad+10bc+bd; −x^2+9x−18; −5ac−5ad+bc+bd; 5y+yz+9z+45",
            ],
            [
                'name' => '[Board S4] Q33. Expand and simplify all six products in Figure it Out Q2 (p. 154): (i) (p−1)(p+11), (ii) (3a−9b)(3a+9b), (iii) −(2y+5)(3y+4), (iv) (6x+5y)^2, (v) (2x−1/2)^2, (vi) (7p)×(3r)×(p+2).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['p^2+10p−11; 9a^2−81b^2; −6y^2−23y−20; 36x^2+60xy+25y^2; 4x^2−2x+1/4; 21p^2r+42pr', true],
                    ['p^2−10p−11; 9a^2+81b^2; −6y^2−23y−20; 36x^2+30xy+25y^2; 4x^2−2x+1/4; 21p^2r+42pr', false],
                    ['p^2+10p−11; 9a^2−81b^2; −6y^2+23y+20; 36x^2+60xy+25y^2; 4x^2−x+1/4; 21p^2r+42pr', false],
                    ['p^2+10p−11; 3a^2−9b^2; −6y^2−23y−20; 36x^2+60xy+25y^2; 4x^2−2x+1/4; 21pr+42r', false],
                ],
                'solution' => "Step 1: (i) p^2 + 10p − 11.\nStep 2: (ii) 9a^2 − 81b^2.\nStep 3: (iii) −6y^2 − 23y − 20.\nStep 4: (iv) 36x^2 + 60xy + 25y^2.\nStep 5: (v) 4x^2 − 2x + 1/4; (vi) 21p^2r + 42pr.\nAnswer: p^2+10p−11; 9a^2−81b^2; −6y^2−23y−20; 36x^2+60xy+25y^2; 4x^2−2x+1/4; 21p^2r+42pr",
            ],
            [
                'name' => '[Board S4] Q34. Explain four different ways (Methods 1–4 on p. 151–152) to count the circles in Step k of the growing circle pattern, and prove algebraically that all four give k^2 + 2k.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(k+1)^2 − 1; k^2 + 2k; k(k+1) + k; k(k+2) — all simplify to k^2 + 2k.', true],
                    ['(k+1)^2 − 1 simplifies to k^2 + 1.', false],
                    ['k(k+2) simplifies to k^2 + 2.', false],
                    ['Only Method 2 gives k^2 + 2k.', false],
                ],
                'solution' => "Step 1: Method 1: (k+1)^2 − 1 = k^2 + 2k + 1 − 1 = k^2 + 2k.\nStep 2: Method 2: k^2 + 2×k = k^2 + 2k.\nStep 3: Method 3: k(k+1) + k = k^2 + k + k = k^2 + 2k.\nStep 4: Method 4: k(k+2) = k^2 + 2k.\nAnswer: (k+1)^2 − 1; k^2 + 2k; k(k+1) + k; k(k+2) — all simplify to k^2 + 2k.",
            ],
            [
                'name' => '[Board S4] Q35. Using Identity 1, find how ab changes when (i) one number decreases by 2 and the other increases by 3, and (ii) both decrease, one by 3 and the other by 4; also verify why (a − b)^2 = (b − a)^2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ab + 3a − 2b − 6 (change: 3a − 2b − 6); (ii) ab − 4a − 3b + 12 (change: −4a − 3b + 12); both (a−b)^2 and (b−a)^2 equal a^2 − 2ab + b^2.', true],
                    ['(i) ab − 3a + 2b − 6; (ii) ab − 4a − 3b − 12.', false],
                    ['(i) ab + 3a − 2b + 6; (ii) ab + 4a + 3b + 12.', false],
                    ['(a − b)^2 = −(b − a)^2.', false],
                ],
                'solution' => "Step 1: (a − 2)(b + 3) = ab + 3a − 2b − 6.\nStep 2: (a − 3)(b − 4) = ab − 4a − 3b + 12.\nStep 3: (a − b)^2 = a^2 − 2ab + b^2 = b^2 − 2ba + a^2 = (b − a)^2.\nAnswer: (i) ab + 3a − 2b − 6 (change: 3a − 2b − 6); (ii) ab − 4a − 3b + 12 (change: −4a − 3b + 12); both (a−b)^2 and (b−a)^2 equal a^2 − 2ab + b^2.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study — Fast Mental Math with 101 and 99: A cashier multiplies ₹89 by 101 and ₹9734 by 99 in one line using the distributive property. What are the two products?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['₹8989 and ₹9,63,666', true],
                    ['₹8998 and ₹9,73,301', false],
                    ['₹8989 and ₹9,62,666', false],
                    ['₹8889 and ₹9,63,666', false],
                ],
                'solution' => "Step 1: 89 × 101 = 89(100 + 1) = 8900 + 89 = 8989.\nStep 2: 9734 × 99 = 9734(100 − 1) = 973400 − 9734 = 9,63,666.\nAnswer: ₹8989 and ₹9,63,666",
            ],
            [
                'name' => '[Board S4] Q37. Case Study — Unchanged Product Pairs (p. 143, Q3): A teacher challenges students to find pairs (a, b) such that (a + 2)(b − 4) = ab. Which of the following pairs satisfies this condition?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(5, 14) and (10, 24) (since b = 2a + 4)', true],
                    ['(5, 10) and (10, 20)', false],
                    ['(4, 10) and (6, 14)', false],
                    ['(1, 5) and (2, 7)', false],
                ],
                'solution' => "Step 1: (a + 2)(b − 4) = ab simplifies to b = 2a + 4.\nStep 2: For a = 5, b = 2(5) + 4 = 14 (check: 5×14 = 70, 7×10 = 70).\nStep 3: For a = 10, b = 2(10) + 4 = 24 (check: 10×24 = 240, 12×20 = 240).\nAnswer: (5, 14) and (10, 24) (since b = 2a + 4)",
            ],
            [
                'name' => '[Board S4] Q38. Case Study — Coin Conjoin Triangular Numbers (p. 158): A 3-coin triangle needs 1 move, 6-coin needs 2 moves, 10-coin needs 3 moves, and 15-coin needs 5 moves. What general formula gives the minimum moves for a triangular arrangement of T_k = k(k+1)/2 coins?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['floor(T_k / 3) (i.e., 3->1, 6->2, 10->3, 15->5)', true],
                    ['T_k − 1', false],
                    ['k − 1', false],
                    ['T_k / 2', false],
                ],
                'solution' => "Step 1: Check T_k values: T_2=3 -> 1, T_3=6 -> 2, T_4=10 -> 3, T_5=15 -> 5.\nStep 2: In each case, the minimum number of moves is floor(T_k / 3) (since 3/3=1, 6/3=2, floor(10/3)=3, 15/3=5).\nAnswer: floor(T_k / 3) (i.e., 3->1, 6->2, 10->3, 15->5)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We Distribute, Yet Things Multiply, Board Set-4',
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
