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

class Class7MathsPart2Chapter2IntegersBoardSet5Seeder extends Seeder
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part II - Chapter 2: Operations with Integers', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. Find the value of (–13) × (–4).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['52', true],
                    ['–52', false],
                    ['–17', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 13 × 4 = 52.\nStep 2: Negative × negative = positive: 52.\nAnswer: 52",
            ],
            [
                'name' => '[Board S5] Q2. Evaluate: 144 ÷ (–12)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–12', true],
                    ['12', false],
                    ['–14', false],
                    ['14', false],
                ],
                'solution' => "Step 1: 144 ÷ 12 = 12.\nStep 2: Positive ÷ negative = negative: –12.\nAnswer: –12",
            ],
            [
                'name' => '[Board S5] Q3. Evaluate: (–108) ÷ (–9)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['–12', false],
                    ['9', false],
                    ['–9', false],
                ],
                'solution' => "Step 1: 108 ÷ 9 = 12.\nStep 2: Negative ÷ negative = positive: 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S5] Q4. What is the additive inverse of 0?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['–1', false],
                    ['Does not exist', false],
                ],
                'solution' => "Step 1: 0 + 0 = 0, so the additive inverse of 0 is 0 itself.\nAnswer: 0",
            ],
            [
                'name' => '[Board S5] Q5. Find the value of (–25) × 4 × (–1).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['–100', false],
                    ['25', false],
                    ['–25', false],
                ],
                'solution' => "Step 1: (–25) × 4 = –100.\nStep 2: (–100) × (–1) = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following is equal to (–348) – (–1064)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['716', true],
                    ['–1412', false],
                    ['–716', false],
                    ['1412', false],
                ],
                'solution' => "Step 1: (–348) – (–1064) = –348 + 1064 = 716.\nAnswer: 716",
            ],
            [
                'name' => '[Board S5] Q7. Evaluate: (–1) × (–1) × (–1) × (–1) × (–1) × (–1)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['–1', false],
                    ['6', false],
                    ['–6', false],
                ],
                'solution' => "Step 1: 6 is an even number of negative factors, so the product is +1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S5] Q8. Replace the blank: (–9) × ___ = –81',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['–9', false],
                    ['72', false],
                    ['–72', false],
                ],
                'solution' => "Step 1: (–81) ÷ (–9) = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q9. If a = –10 and b = –5, find a ÷ b.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['–2', false],
                    ['50', false],
                    ['–50', false],
                ],
                'solution' => "Step 1: (–10) ÷ (–5) = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q10. Evaluate: (–4) × (–5) + (–4) × 5',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['40', false],
                    ['–40', false],
                    ['20', false],
                ],
                'solution' => "Step 1: (–4) × (–5 + 5) = (–4) × 0 = 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S5] Q11. What is the value of (–15) × 6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–90', true],
                    ['90', false],
                    ['–9', false],
                    ['–21', false],
                ],
                'solution' => "Step 1: 15 × 6 = 90; negative × positive = negative: –90.\nAnswer: –90",
            ],
            [
                'name' => '[Board S5] Q12. Which of the following expressions has the GREATEST value?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(–348) × (–1064)', true],
                    ['348 × (–1064)', false],
                    ['(–348) + (–1064)', false],
                    ['348 – (–1064)', false],
                ],
                'solution' => "Step 1: (–348) × (–1064) = +370272, which is far greater than 1412 or any negative number.\nAnswer: (–348) × (–1064)",
            ],
            [
                'name' => '[Board S5] Q13. Using Machine 2’s rule (–(a × b) – c), find the output for (4, 8, –3).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–29', true],
                    ['35', false],
                    ['–35', false],
                    ['29', false],
                ],
                'solution' => "Step 1: –(4 × 8) – (–3) = –32 + 3 = –29.\nAnswer: –29",
            ],
            [
                'name' => '[Board S5] Q14. In the modified Collatz rule (if even: n/2; if odd: –3n + 1), what comes immediately after 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–32', true],
                    ['34', false],
                    ['–34', false],
                    ['32', false],
                ],
                'solution' => "Step 1: 11 is odd, so apply –3n + 1: –3(11) + 1 = –33 + 1 = –32.\nAnswer: –32",
            ],
            [
                'name' => '[Board S5] Q15. If a carrom coin starts at 0 and moves +a units and then +b units, its final position is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + b', true],
                    ['a – b', false],
                    ['a × b', false],
                    ['a ÷ b', false],
                ],
                'solution' => "Step 1: Combining two consecutive displacements a and b gives final position P = a + b.\nAnswer: a + b",
            ],
            [
                'name' => '[Board S5] Q16. Evaluate: (–72) ÷ (–1)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['72', true],
                    ['–72', false],
                    ['–1', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Dividing any integer by –1 gives its additive inverse: +72.\nAnswer: 72",
            ],
            [
                'name' => '[Board S5] Q17. Find the integer whose product with (–1) is 55.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–55', true],
                    ['55', false],
                    ['–54', false],
                    ['56', false],
                ],
                'solution' => "Step 1: (–55) × (–1) = 55.\nAnswer: –55",
            ],
            [
                'name' => '[Board S5] Q18. What is the value of (–8) × (–2) × 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['80', true],
                    ['–80', false],
                    ['40', false],
                    ['–40', false],
                ],
                'solution' => "Step 1: (–8) × (–2) = 16; 16 × 5 = 80.\nAnswer: 80",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): (–5) × (–6) × (–2) = –60. Reason (R): The product of an odd number of negative integers is negative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: There are 3 negative factors (odd), and 5 × 6 × 2 = 60, so the product is –60. Both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 0 ÷ (–5) = 0. Reason (R): Zero divided by any non-zero integer equals 0.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Since (–5) × 0 = 0, 0 ÷ (–5) = 0. Both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S5] Q21. Find two integers whose: (a) Sum = –10 and Difference = 2; (b) Sum = 6 and Difference = 14.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –4 and –6; (b) 10 and –4', true],
                    ['(a) –6 and –4; (b) 10 and –4', false],
                    ['(a) –4 and –6; (b) –4 and 10', false],
                    ['(a) –8 and –2; (b) 8 and –2', false],
                ],
                'solution' => "Step 1: (a) –4 + (–6) = –10 and –4 – (–6) = –4 + 6 = 2.\nStep 2: (b) 10 + (–4) = 6 and 10 – (–4) = 14.\nAnswer: (a) –4 and –6; (b) 10 and –4",
            ],
            [
                'name' => '[Board S5] Q22. Evaluate: (a) 30 × (–12) and (b) (–144) ÷ (–16).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –360 and (b) 9', true],
                    ['(a) 360 and (b) –9', false],
                    ['(a) –360 and (b) –9', false],
                    ['(a) –300 and (b) 8', false],
                ],
                'solution' => "Step 1: (a) 30 × (–12) = –360.\nStep 2: (b) (–144) ÷ (–16) = 9.\nAnswer: (a) –360 and (b) 9",
            ],
            [
                'name' => '[Board S5] Q23. Verify the associative property for (–3) × 4 × (–5).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['((–3) × 4) × (–5) = –12 × (–5) = 60 and (–3) × (4 × (–5)) = (–3) × (–20) = 60', true],
                    ['Both groupings equal –60', false],
                    ['LHS = 60 and RHS = –60', false],
                    ['Both groupings equal 12', false],
                ],
                'solution' => "Step 1: ((–3) × 4) × (–5) = (–12) × (–5) = 60.\nStep 2: (–3) × (4 × (–5)) = (–3) × (–20) = 60.\nAnswer: ((–3) × 4) × (–5) = –12 × (–5) = 60 and (–3) × (4 × (–5)) = (–3) × (–20) = 60",
            ],
            [
                'name' => '[Board S5] Q24. Write a pair of integers whose: (a) product is –24 and sum is 5; (b) quotient is –3.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 8 and –3; (b) e.g., –15 and 5 (since –15 ÷ 5 = –3)', true],
                    ['(a) –8 and 3; (b) –15 and –5', false],
                    ['(a) 6 and –4; (b) 15 and 5', false],
                    ['(a) 12 and –2; (b) –12 and –4', false],
                ],
                'solution' => "Step 1: (a) 8 × (–3) = –24 and 8 + (–3) = 5.\nStep 2: (b) –15 ÷ 5 = –3.\nAnswer: (a) 8 and –3; (b) e.g., –15 and 5 (since –15 ÷ 5 = –3)",
            ],
            [
                'name' => '[Board S5] Q25. Evaluate using the distributive property: 17 × (–23) + 17 × (–7)',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–510', true],
                    ['510', false],
                    ['–272', false],
                    ['–30', false],
                ],
                'solution' => "Step 1: 17 × (–23 + (–7)) = 17 × (–30) = –510.\nAnswer: –510",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S5] Q26. Evaluate: (a) (–31) ÷ [(–30) + (–1)] and (b) [(–36) ÷ 12] ÷ 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1 and (b) –1', true],
                    ['(a) –1 and (b) –1', false],
                    ['(a) 1 and (b) 1', false],
                    ['(a) –31 and (b) –3', false],
                ],
                'solution' => "Step 1: (a) (–30) + (–1) = –31, so (–31) ÷ (–31) = 1.\nStep 2: (b) (–36) ÷ 12 = –3, then (–3) ÷ 3 = –1.\nAnswer: (a) 1 and (b) –1",
            ],
            [
                'name' => '[Board S5] Q27. A hiker starts at an elevation of 120 m above sea level and descends 18 m every 10 minutes. What is his elevation after 1 hour 30 minutes?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–42 m (42 m below sea level)', true],
                    ['+42 m', false],
                    ['–162 m', false],
                    ['–24 m', false],
                ],
                'solution' => "Step 1: 1 hour 30 minutes = 90 minutes = 9 intervals of 10 minutes.\nStep 2: Total descent = 9 × (–18) = –162 m.\nStep 3: Final elevation = 120 + (–162) = –42 m (42 m below sea level).\nAnswer: –42 m (42 m below sea level)",
            ],
            [
                'name' => '[Board S5] Q28. Using the pattern 4 × 3 = 12, 3 × 3 = 9, ..., 0 × 3 = 0, extend it to (–1) × 3, (–2) × 3, (–3) × 3 and explain the rule.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–3, –6, –9; each unit decrease in multiplier decreases product by 3', true],
                    ['3, 6, 9; each unit decrease increases product by 3', false],
                    ['–3, –6, –9; each unit decrease increases product by 3', false],
                    ['–1, –2, –3; product decreases by 1', false],
                ],
                'solution' => "Step 1: When the multiplicand is +3, decreasing the multiplier by 1 decreases the product by 3.\nStep 2: (–1) × 3 = 0 – 3 = –3; (–2) × 3 = –3 – 3 = –6; (–3) × 3 = –6 – 3 = –9.\nAnswer: –3, –6, –9; each unit decrease in multiplier decreases product by 3",
            ],
            [
                'name' => '[Board S5] Q29. Simplify using properties: 98 × (–45) + 2 × (–45) – (–100) × 5',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–4000', true],
                    ['–5000', false],
                    ['–4500', false],
                    ['4000', false],
                ],
                'solution' => "Step 1: Group the first two terms using distributivity: (98 + 2) × (–45) = 100 × (–45) = –4500.\nStep 2: Evaluate –(–100) × 5 = +500.\nStep 3: –4500 + 500 = –4000.\nAnswer: –4000",
            ],
            [
                'name' => '[Board S5] Q30. Check if a × (b + c) = (a × b) + (a × c) holds for a = –10, b = –2, c = 7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both LHS and RHS equal –50', true],
                    ['LHS = –50 and RHS = 50', false],
                    ['Both LHS and RHS equal 50', false],
                    ['Both LHS and RHS equal –90', false],
                ],
                'solution' => "Step 1: LHS = (–10) × (–2 + 7) = (–10) × 5 = –50.\nStep 2: RHS = (–10) × (–2) + (–10) × 7 = 20 + (–70) = –50.\nStep 3: LHS = RHS = –50.\nAnswer: Both LHS and RHS equal –50",
            ],
            [
                'name' => '[Board S5] Q31. A carrom coin starts at 0 and makes 6 moves: +9, –12, +4, –8, +5, –3. Find its final position and total distance travelled (sum of magnitudes).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Final position = –5; Total distance = 41 units', true],
                    ['Final position = +5; Total distance = 41 units', false],
                    ['Final position = –5; Total distance = 5 units', false],
                    ['Final position = –3; Total distance = 39 units', false],
                ],
                'solution' => "Step 1: Final position = 9 – 12 + 4 – 8 + 5 – 3 = 18 – 23 = –5.\nStep 2: Total distance = |9| + |–12| + |4| + |–8| + |5| + |–3| = 9 + 12 + 4 + 8 + 5 + 3 = 41 units.\nAnswer: Final position = –5; Total distance = 41 units",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S5] Q32. An electronics store makes a profit of ₹500 on each tablet sold and a loss of ₹150 on each charger sold on clearance. (a) In a week, it sells 12 tablets and 50 chargers. Find the net profit or loss. (b) If it sells 30 chargers, how many tablets must it sell to break even?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Loss of ₹1,500; (b) 9 tablets', true],
                    ['(a) Profit of ₹1,500; (b) 9 tablets', false],
                    ['(a) Loss of ₹1,500; (b) 10 tablets', false],
                    ['(a) Loss of ₹2,500; (b) 6 tablets', false],
                ],
                'solution' => "Step 1: (a) Tablet profit = 12 × 500 = +6000; Charger loss = 50 × (–150) = –7500.\nStep 2: Net = 6000 – 7500 = –1500 (Loss of ₹1,500).\nStep 3: (b) Loss on 30 chargers = 30 × (–150) = –4500.\nStep 4: Required tablet profit = +4500 ⇒ Tablets = 4500 ÷ 500 = 9 tablets.\nAnswer: (a) Loss of ₹1,500; (b) 9 tablets",
            ],
            [
                'name' => '[Board S5] Q33. In a competitive quiz of 40 questions, +4 marks are given for a correct answer and –1 for a wrong answer. (a) Kavita answered all 40 questions and scored 115 marks. How many answers were correct and how many wrong? (b) Can a student score 165 marks?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 31 correct and 9 wrong; (b) No, maximum possible score is 40 × 4 = 160', true],
                    ['(a) 30 correct and 10 wrong; (b) Yes', false],
                    ['(a) 29 correct and 11 wrong; (b) No, max is 160', false],
                    ['(a) 31 correct and 9 wrong; (b) Yes', false],
                ],
                'solution' => "Step 1: (a) If all 40 were correct, score = 40 × 4 = 160.\nStep 2: Each wrong answer reduces the score from +4 to –1, a drop of 5 marks.\nStep 3: Total drop = 160 – 115 = 45 ⇒ Wrong answers = 45 ÷ 5 = 9.\nStep 4: Correct answers = 40 – 9 = 31. Check: 31(4) + 9(–1) = 124 – 9 = 115.\nStep 5: (b) Maximum possible score = 40 × 4 = 160 < 165, so 165 is impossible.\nAnswer: (a) 31 correct and 9 wrong; (b) No, maximum possible score is 160",
            ],
            [
                'name' => '[Board S5] Q34. Explain why the Magic Grid of Integers (page 14) always gives –30,240 regardless of which 4 cells are circled (one per row and one per column), and verify with a different selection: 8, 14, 18, –15? Wait: 8 (row 1, col 1), 14 (row 2, col 2), 18 (row 3, col 3), –15 (row 4, col 4).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['8 × 14 × 18 × (–15) = –30,240; every valid selection multiplies all row factors [2, –7, 3, 5] and column factors [4, –2, 6, –3] once each', true],
                    ['8 × 14 × 18 × (–15) = +30,240', false],
                    ['8 × 14 × 18 × (–15) = –15,120', false],
                    ['Only the anti-diagonal gives –30,240', false],
                ],
                'solution' => "Step 1: Multiply the main diagonal entries: 8 × 14 = 112; 18 × (–15) = –270.\nStep 2: 112 × (–270) = –30,240.\nStep 3: Since row i, column j equals (row factor i) × (column factor j), picking one cell from each row and column always multiplies (2 × –7 × 3 × 5) × (4 × –2 × 6 × –3) = (–210) × 144 = –30,240.\nAnswer: 8 × 14 × 18 × (–15) = –30,240; every valid selection multiplies all row factors [2, –7, 3, 5] and column factors [4, –2, 6, –3] once each",
            ],
            [
                'name' => '[Board S5] Q35. Using the numbers 3, –2, 5, –6 exactly once and ‘+’, ‘–’, ‘×’ exactly once (with brackets), show how to obtain: (a) –60 (minimum), (b) 45, and (c) 60 (maximum).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) ((3 + 5) – (–2)) × (–6) = –60; (b) (–6) × (–2 – 5) + 3 = 45; (c) ((–2) – (3 + 5)) × (–6) = 60', true],
                    ['(a) (3 + 5) × (–6) – (–2) = –60; (b) 45; (c) 60', false],
                    ['(a) –60 is impossible; (b) 45; (c) 60', false],
                    ['(a) –46; (b) 43; (c) 60', false],
                ],
                'solution' => "Step 1: (a) ((3 + 5) – (–2)) × (–6) = (8 + 2) × (–6) = 10 × (–6) = –60.\nStep 2: (b) (–6) × (–2 – 5) + 3 = (–6) × (–7) + 3 = 42 + 3 = 45.\nStep 3: (c) ((–2) – (3 + 5)) × (–6) = (–2 – 8) × (–6) = (–10) × (–6) = 60.\nAnswer: (a) ((3 + 5) – (–2)) × (–6) = –60; (b) (–6) × (–2 – 5) + 3 = 45; (c) ((–2) – (3 + 5)) × (–6) = 60",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S5] Q36. Case Study (Science Lab Freezer): A sample starts at 20°C and is cooled at 6°C per hour for 8 hours, then warmed at 4°C per hour for 3 hours. (a) What is the temperature after 8 hours? (b) What is the final temperature after 11 hours?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) –28°C; (b) –16°C', true],
                    ['(a) –28°C; (b) –40°C', false],
                    ['(a) –48°C; (b) –36°C', false],
                    ['(a) –18°C; (b) –6°C', false],
                ],
                'solution' => "Step 1: (a) Temperature after 8 hours = 20 + 8 × (–6) = 20 – 48 = –28°C.\nStep 2: (b) Warming for 3 hours adds 3 × 4 = +12°C, so final temperature = –28 + 12 = –16°C.\nAnswer: (a) –28°C; (b) –16°C",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Pattern Machine Challenge): A student builds a pattern machine with rule (a × b) – (b × c). (a) Find the output for (5, –3, 4). (b) Verify whether this equals (a – c) × b.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) –3; (b) Yes, by distributive property (a × b) – (c × b) = (a – c) × b = 1 × (–3) = –3', true],
                    ['(a) –27; (b) No, they are not equal', false],
                    ['(a) +3; (b) Yes', false],
                    ['(a) –3; (b) No, distributive property applies only to addition', false],
                ],
                'solution' => "Step 1: (a) (5 × (–3)) – ((–3) × 4) = –15 – (–12) = –15 + 12 = –3.\nStep 2: (b) (5 – 4) × (–3) = 1 × (–3) = –3. Yes, by the distributive property, (a × b) – (c × b) = (a – c) × b.\nAnswer: (a) –3; (b) Yes, by distributive property (a × b) – (c × b) = (a – c) × b = 1 × (–3) = –3",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Number Game Trick): In Rakesh’s number game, a player gives Sum = S and Difference = D (first – second). (a) If S = 20 and D = –6, find the first and second numbers. (b) Check your answer by verifying both sum and difference.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) First = 7, Second = 13; (b) 7 + 13 = 20 and 7 – 13 = –6', true],
                    ['(a) First = 13, Second = 7; (b) 13 + 7 = 20 and 13 – 7 = 6', false],
                    ['(a) First = 8, Second = 12; (b) 8 – 12 = –4', false],
                    ['(a) First = –7, Second = 27; (b) –7 – 27 = –34', false],
                ],
                'solution' => "Step 1: First + Second = 20 and First – Second = –6.\nStep 2: Adding gives 2 × First = 14 ⇒ First = 7.\nStep 3: Second = 20 – 7 = 13.\nStep 4: Check: 7 + 13 = 20 and 7 – 13 = –6.\nAnswer: (a) First = 7, Second = 13; (b) 7 + 13 = 20 and 7 – 13 = –6",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Operations with Integers, Board Set-5',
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
