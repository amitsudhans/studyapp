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

class Class7MathsPart2Chapter2IntegersBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Find the value of 3 × (–2).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–6', true],
                    ['6', false],
                    ['–5', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 3 × 2 = 6; positive × negative = negative.\nAnswer: –6",
            ],
            [
                'name' => '[Board S3] Q2. Evaluate: (–6) × (–3)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', true],
                    ['–18', false],
                    ['–9', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Negative × negative = positive: 6 × 3 = 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S3] Q3. Evaluate: (–9) × 10',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–90', true],
                    ['90', false],
                    ['–1', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 9 × 10 = 90; negative × positive = negative: –90.\nAnswer: –90",
            ],
            [
                'name' => '[Board S3] Q4. What is the value of (–5) × (–1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['–5', false],
                    ['–6', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Multiplying –5 by –1 gives its additive inverse: +5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S3] Q5. Find the value of (–120) ÷ 15.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–8', true],
                    ['8', false],
                    ['–10', false],
                    ['–6', false],
                ],
                'solution' => "Step 1: 120 ÷ 15 = 8; negative ÷ positive = negative: –8.\nAnswer: –8",
            ],
            [
                'name' => '[Board S3] Q6. If 123 × 456 = 56088, find (–123) × 456.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–56088', true],
                    ['56088', false],
                    ['–5608', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Negative × positive = negative, so (–123) × 456 = –56088.\nAnswer: –56088",
            ],
            [
                'name' => '[Board S3] Q7. Evaluate: 4 – (–12)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['–8', false],
                    ['8', false],
                    ['–16', false],
                ],
                'solution' => "Step 1: Subtracting –12 is the same as adding its additive inverse +12.\nStep 2: 4 + 12 = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S3] Q8. What is the additive inverse of 18?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–18', true],
                    ['18', false],
                    ['0', false],
                    ['–1/18', false],
                ],
                'solution' => "Step 1: Additive inverse of 18 is –18 because 18 + (–18) = 0.\nAnswer: –18",
            ],
            [
                'name' => '[Board S3] Q9. Find the integer whose product with (–1) is –1.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['–1', false],
                    ['0', false],
                    ['2', false],
                ],
                'solution' => "Step 1: 1 × (–1) = –1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S3] Q10. Evaluate: (–1) × (–1) × (–1) × (–1)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['–1', false],
                    ['4', false],
                    ['–4', false],
                ],
                'solution' => "Step 1: Four negative factors (even count) give a positive product: +1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S3] Q11. What is the value of 5 × (–3) × 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–60', true],
                    ['60', false],
                    ['–12', false],
                    ['–20', false],
                ],
                'solution' => "Step 1: (5 × 4) × (–3) = 20 × (–3) = –60.\nAnswer: –60",
            ],
            [
                'name' => '[Board S3] Q12. A carrom coin is at 0. If the first strike moves it 4 units right and the second moves it 3 units right, what is its final position?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['1', false],
                    ['–7', false],
                    ['12', false],
                ],
                'solution' => "Step 1: P = 4 + 3 = 7 units to the right of 0.\nAnswer: 7",
            ],
            [
                'name' => '[Board S3] Q13. In Rakesh’s puzzle, find two integers whose sum is 0 and difference is 10.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 and –5', true],
                    ['10 and –10', false],
                    ['0 and 10', false],
                    ['–5 and –5', false],
                ],
                'solution' => "Step 1: 5 + (–5) = 0 and 5 – (–5) = 10.\nAnswer: 5 and –5",
            ],
            [
                'name' => '[Board S3] Q14. Evaluate: (–96) ÷ (–12)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['–8', false],
                    ['6', false],
                    ['–6', false],
                ],
                'solution' => "Step 1: 96 ÷ 12 = 8; negative ÷ negative = positive: 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q15. Which expression equals –15 × (–8)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–8 × (–15) = 120', true],
                    ['8 × (–15) = –120', false],
                    ['–15 × 8 = –120', false],
                    ['–120', false],
                ],
                'solution' => "Step 1: By commutativity, (–15) × (–8) = (–8) × (–15) = 120.\nAnswer: –8 × (–15) = 120",
            ],
            [
                'name' => '[Board S3] Q16. Using Machine 1’s rule (a + b – c), find the output for (5, 8, –3).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['10', false],
                    ['–16', false],
                    ['0', false],
                ],
                'solution' => "Step 1: 5 + 8 – (–3) = 13 + 3 = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S3] Q17. Evaluate: (–10) × (–3)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['–30', false],
                    ['–13', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Negative × negative = positive: 10 × 3 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S3] Q18. If a = 4 and b = –3, what is (–a) × b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['–12', false],
                    ['–7', false],
                    ['1', false],
                ],
                'solution' => "Step 1: –a = –4.\nStep 2: (–4) × (–3) = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): a ÷ (–b) = –(a ÷ b) for positive integers a and b. Reason (R): The quotient of a positive integer and a negative integer is always negative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why dividing positive a by negative –b gives a negative quotient.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): (–5) × (4 + (–2)) = –10. Reason (R): Multiplication of integers is distributive over addition.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: (–5) × (4 – 2) = –5 × 2 = –10 (and –20 + 10 = –10). Both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S3] Q21. Find two integers whose: (a) Sum = 0 and Difference = –10; (b) Sum = 25 and Difference = 11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –5 and 5; (b) 18 and 7', true],
                    ['(a) 5 and –5; (b) 7 and 18', false],
                    ['(a) –10 and 0; (b) 18 and 7', false],
                    ['(a) –5 and 5; (b) 19 and 6', false],
                ],
                'solution' => "Step 1: (a) –5 + 5 = 0 and –5 – 5 = –10.\nStep 2: (b) 18 + 7 = 25 and 18 – 7 = 11.\nAnswer: (a) –5 and 5; (b) 18 and 7",
            ],
            [
                'name' => '[Board S3] Q22. Explain why (–4) × 2 can be obtained by adding 2 negative tokens to an empty bag 4 times instead of removing 2 positive tokens 4 times.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Removing 2 positive tokens is equivalent to adding its additive inverse (2 negative tokens); doing this 4 times gives 8 negative tokens = –8', true],
                    ['Because 4 + 2 = 6', false],
                    ['Because positive and negative tokens are identical', false],
                    ['Because adding 2 negative tokens 4 times gives +8', false],
                ],
                'solution' => "Step 1: Subtracting/removing +2 is the same as adding its additive inverse –2.\nStep 2: Adding 2 negative tokens 4 times leaves 8 negative tokens = –8.\nAnswer: Removing 2 positive tokens is equivalent to adding its additive inverse (2 negative tokens); doing this 4 times gives 8 negative tokens = –8",
            ],
            [
                'name' => '[Board S3] Q23. Find the values of: (a) 4 × (–3) and (b) 10 × (–17) + 10 × 17.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –12 and (b) 0', true],
                    ['(a) 12 and (b) 340', false],
                    ['(a) –12 and (b) –340', false],
                    ['(a) –7 and (b) 0', false],
                ],
                'solution' => "Step 1: (a) 4 × (–3) = –12.\nStep 2: (b) By distributive property, 10 × (–17 + 17) = 10 × 0 = 0.\nAnswer: (a) –12 and (b) 0",
            ],
            [
                'name' => '[Board S3] Q24. Evaluate: (a) (–64) ÷ 8 and (b) (–81) ÷ (–9).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –8 and (b) 9', true],
                    ['(a) 8 and (b) –9', false],
                    ['(a) –8 and (b) –9', false],
                    ['(a) –7 and (b) 9', false],
                ],
                'solution' => "Step 1: (a) (–64) ÷ 8 = –8.\nStep 2: (b) (–81) ÷ (–9) = 9.\nAnswer: (a) –8 and (b) 9",
            ],
            [
                'name' => '[Board S3] Q25. A diver is at –12 m (12 m below sea level). He descends another 18 m, then rises 10 m. What is his final position?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–20 m (20 m below sea level)', true],
                    ['–40 m', false],
                    ['–10 m', false],
                    ['+20 m', false],
                ],
                'solution' => "Step 1: Start = –12 m.\nStep 2: Descend 18 m: –12 + (–18) = –30 m.\nStep 3: Rise 10 m: –30 + 10 = –20 m.\nAnswer: –20 m (20 m below sea level)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S3] Q26. State Brahmagupta’s four rules for multiplication and division of fortune (positive) and debt (negative) with one numerical example each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(+)(+) = +, (–)(–) = +, (–)(+) = –, (+)(–) = – (same for division); e.g., 3×2=6, (–3)×(–2)=6, (–3)×2=–6, 3×(–2)=–6', true],
                    ['(+)(+) = +, (–)(–) = –, (–)(+) = –, (+)(–) = +', false],
                    ['All products involving a debt are debts, even (–)(–)', false],
                    ['Division rules are opposite to multiplication rules', false],
                ],
                'solution' => "Step 1: Fortune × Fortune = Fortune (e.g., 3 × 2 = 6).\nStep 2: Debt × Debt = Fortune (e.g., (–3) × (–2) = 6).\nStep 3: Debt × Fortune = Debt (e.g., (–3) × 2 = –6), and Fortune × Debt = Debt (e.g., 3 × (–2) = –6). Same rules hold for division.\nAnswer: (+)(+) = +, (–)(–) = +, (–)(+) = –, (+)(–) = – (same for division); e.g., 3×2=6, (–3)×(–2)=6, (–3)×2=–6, 3×(–2)=–6",
            ],
            [
                'name' => '[Board S3] Q27. Verify using the distributive property: (–6) × ((–4) + 7) = (–6) × (–4) + (–6) × 7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both LHS and RHS equal –18', true],
                    ['LHS = –18 and RHS = 18', false],
                    ['Both LHS and RHS equal 18', false],
                    ['Both LHS and RHS equal –66', false],
                ],
                'solution' => "Step 1: LHS = (–6) × (–4 + 7) = (–6) × 3 = –18.\nStep 2: RHS = (–6) × (–4) + (–6) × 7 = 24 + (–42) = –18.\nStep 3: LHS = RHS = –18.\nAnswer: Both LHS and RHS equal –18",
            ],
            [
                'name' => '[Board S3] Q28. Given (–548) × 972 = –532656, find (–547) × 971 using integer properties.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–531137', true],
                    ['–532108', false],
                    ['–531684', false],
                    ['–534175', false],
                ],
                'solution' => "Step 1: First find (–547) × 972 = –532656 + 972 = –531684.\nStep 2: Now (–547) × 971 = (–547) × (972 – 1) = –531684 – (–547) = –531684 + 547 = –531137.\nAnswer: –531137",
            ],
            [
                'name' => '[Board S3] Q29. A submarine is at –350 m. It rises at 15 m/min for 12 minutes, then descends at 20 m/min for 5 minutes. What is its final depth?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–270 m (270 m below sea level)', true],
                    ['–170 m', false],
                    ['–430 m', false],
                    ['–250 m', false],
                ],
                'solution' => "Step 1: Initial depth = –350 m.\nStep 2: Rise in 12 min = 12 × (+15) = +180 m.\nStep 3: Descent in 5 min = 5 × (–20) = –100 m.\nStep 4: Final position = –350 + 180 – 100 = –270 m.\nAnswer: –270 m (270 m below sea level)",
            ],
            [
                'name' => '[Board S3] Q30. In Machine 2 (rule: –(a × b) – c), find the output for (–10, –12, –9) and verify the rule on (–3, 9, –8) → 35.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Output = –111; verification: –((–3)×9) – (–8) = 27 + 8 = 35', true],
                    ['Output = 111; verification: 27 + 8 = 35', false],
                    ['Output = –129; verification: –27 + 8 = –19', false],
                    ['Output = –111; verification: –27 – 8 = –35', false],
                ],
                'solution' => "Step 1: Verify (–3, 9, –8): –((–3) × 9) – (–8) = –(–27) + 8 = 27 + 8 = 35.\nStep 2: For (–10, –12, –9): –((–10) × (–12)) – (–9) = –(120) + 9 = –111.\nAnswer: Output = –111; verification: –((–3)×9) – (–8) = 27 + 8 = 35",
            ],
            [
                'name' => '[Board S3] Q31. Find the values of: (a) (–1) × (–2) × (–3) × (–4) × (–5) and (b) 125 × (–8) × (–7).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –120 and (b) 7000', true],
                    ['(a) 120 and (b) –7000', false],
                    ['(a) –120 and (b) –7000', false],
                    ['(a) 120 and (b) 7000', false],
                ],
                'solution' => "Step 1: (a) 1 × 2 × 3 × 4 × 5 = 120. Since there are 5 negative factors (odd), product = –120.\nStep 2: (b) (125 × (–8)) × (–7) = (–1000) × (–7) = 7000.\nAnswer: (a) –120 and (b) 7000",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S3] Q32. A shopkeeper earns a profit of ₹12 per notebook sold and incurs a loss of ₹4 per pen sold. (a) In April, he sold 400 notebooks and 900 pens. Find his net profit or loss. (b) In May, he had neither profit nor loss after selling 300 notebooks. How many pens did he sell in May?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Profit of ₹1,200; (b) 900 pens', true],
                    ['(a) Loss of ₹1,200; (b) 900 pens', false],
                    ['(a) Profit of ₹1,200; (b) 1,200 pens', false],
                    ['(a) Profit of ₹8,400; (b) 750 pens', false],
                ],
                'solution' => "Step 1: (a) Profit from notebooks = 400 × 12 = +4800; Loss from pens = 900 × (–4) = –3600.\nStep 2: Net = 4800 – 3600 = +1200 (Profit of ₹1,200).\nStep 3: (b) Profit from 300 notebooks = 300 × 12 = +3600.\nStep 4: To have 0 net profit/loss, loss from pens must be –3600.\nStep 5: Number of pens = (–3600) ÷ (–4) = 900 pens.\nAnswer: (a) Profit of ₹1,200; (b) 900 pens",
            ],
            [
                'name' => '[Board S3] Q33. Visually and algebraically explain why 4 × (2 + (–3)) = (4 × 2) + (4 × (–3)) using the rectangular token arrangement, and verify –4 × (2 + (–3)).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['4 rows of (2 green + 3 red) = 8 green + 12 red = –4; for –4 × (2 + (–3)), adding the inverse 4 times gives +4', true],
                    ['4 rows of (2 green + 3 red) = +20; –4 × (2 + (–3)) = –4', false],
                    ['Both expressions equal –4', false],
                    ['Distributive property fails when negative tokens are present', false],
                ],
                'solution' => "Step 1: Arrange 4 rows, each containing 2 green (+) and 3 red (–) tokens.\nStep 2: Left block has 4 × 2 = 8 green (+) tokens; right block has 4 × 3 = 12 red (–) tokens.\nStep 3: Together 8 + (–12) = –4, matching 4 × (–1) = –4.\nStep 4: For –4 × (2 + (–3)), we add the inverse (2 red + 3 green) 4 times: 4 × (–2) + 4 × 3 = –8 + 12 = +4.\nAnswer: 4 rows of (2 green + 3 red) = 8 green + 12 red = –4; for –4 × (2 + (–3)), adding the inverse 4 times gives +4",
            ],
            [
                'name' => '[Board S3] Q34. Start the modified Collatz sequence (even → n/2; odd → –3n + 1) from (a) –21 and (b) –6, and write the sequence until it enters a repeating cycle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) –21 → 64 → 32 → 16 → 8 → 4 → 2 → 1 → –2 → –1 → 4...; (b) –6 → –3 → 10 → 5 → –14 → –7 → 22 → 11 → –32 → –16 → –8 → –4 → –2 → –1 → 4...', true],
                    ['(a) –21 → –62 → –31...; (b) –6 → –18 → –9...', false],
                    ['Both sequences stop at 0 immediately', false],
                    ['(a) –21 → 64 → 32 → 16 → 8 → 4 → 2 → 1 (stops)', false],
                ],
                'solution' => "Step 1: From –21 (odd): –3(–21)+1 = 64 → 32 → 16 → 8 → 4 → 2 → 1 → –2 → –1 → 4 (cycle 4, 2, 1, –2, –1).\nStep 2: From –6 (even): –3 → 10 → 5 → –14 → –7 → 22 → 11 → –32 → –16 → –8 → –4 → –2 → –1 → 4 (same cycle).\nAnswer: (a) –21 → 64 → 32 → 16 → 8 → 4 → 2 → 1 → –2 → –1 → 4...; (b) –6 → –3 → 10 → 5 → –14 → –7 → 22 → 11 → –32 → –16 → –8 → –4 → –2 → –1 → 4...",
            ],
            [
                'name' => '[Board S3] Q35. Provide 5 different integer solutions for: (a) □ + □ × □ = –36 and (b) (□ – □) × □ = 12.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) e.g., 0+(–6)×6, –6+5×(–6), 4+(–5)×8, –16+4×(–5), 14+5×(–10); (b) e.g., (6–2)×3, (4–1)×4, (10–4)×2, (2–4)×(–6), (0–3)×(–4)', true],
                    ['Only 1 solution exists for each equation', false],
                    ['No negative integers can satisfy (b)', false],
                    ['(0–3)×(–4) = –12, not +12', false],
                ],
                'solution' => "Step 1: For (a) a + b × c = –36: 0 + (–6) × 6 = –36; –6 + 5 × (–6) = –36; 4 + (–5) × 8 = –36; –16 + 4 × (–5) = –36; 14 + 5 × (–10) = –36.\nStep 2: For (b) (a – b) × c = 12: (6 – 2) × 3 = 12; (4 – 1) × 4 = 12; (10 – 4) × 2 = 12; (2 – 4) × (–6) = 12; (0 – 3) × (–4) = 12.\nAnswer: (a) e.g., 0+(–6)×6, –6+5×(–6), 4+(–5)×8, –16+4×(–5), 14+5×(–10); (b) e.g., (6–2)×3, (4–1)×4, (10–4)×2, (2–4)×(–6), (0–3)×(–4)",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S3] Q36. Case Study (Cold Storage): A cold storage room is at 24°C. A cooling unit lowers the temperature by 4°C per hour. (a) What will the temperature be after 9 hours? (b) How many hours will it take to reach –16°C?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) –12°C; (b) 10 hours', true],
                    ['(a) –12°C; (b) 8 hours', false],
                    ['(a) 12°C; (b) 10 hours', false],
                    ['(a) –36°C; (b) 4 hours', false],
                ],
                'solution' => "Step 1: (a) Temperature after 9 hours = 24 + 9 × (–4) = 24 – 36 = –12°C.\nStep 2: (b) Total drop needed = –16 – 24 = –40°C.\nStep 3: Hours = (–40) ÷ (–4) = 10 hours.\nAnswer: (a) –12°C; (b) 10 hours",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Quiz Competition): In a school quiz, +5 marks are awarded for each correct answer, –2 for each wrong answer, and 0 for unanswered questions. Anil answered 20 questions, getting 12 correct and 8 wrong. (a) Find his score. (b) If Sunil got 41 marks with 11 correct answers, how many did he get wrong?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 44 marks; (b) 7 wrong answers', true],
                    ['(a) 60 marks; (b) 7 wrong answers', false],
                    ['(a) 44 marks; (b) 14 wrong answers', false],
                    ['(a) 36 marks; (b) 5 wrong answers', false],
                ],
                'solution' => "Step 1: (a) Anil's score = 12 × 5 + 8 × (–2) = 60 – 16 = 44 marks.\nStep 2: (b) Sunil's correct marks = 11 × 5 = 55.\nStep 3: Wrong marks = 41 – 55 = –14 ⇒ Wrong answers = (–14) ÷ (–2) = 7.\nAnswer: (a) 44 marks; (b) 7 wrong answers",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Carrom Board Practice): A carrom coin starts at 0. In three consecutive strikes, it moves +8 units, –13 units, and +2 units. (a) Write an integer expression for its final position. (b) How far and in which direction is it from 0?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 8 + (–13) + 2 = –3; (b) 3 units to the left of 0', true],
                    ['(a) 8 + 13 + 2 = 23; (b) 23 units to the right of 0', false],
                    ['(a) 8 – 13 – 2 = –7; (b) 7 units to the left of 0', false],
                    ['(a) 8 + (–13) + 2 = 3; (b) 3 units to the right of 0', false],
                ],
                'solution' => "Step 1: (a) Position = 8 + (–13) + 2 = 10 – 13 = –3.\nStep 2: (b) Negative sign indicates leftward direction, and magnitude 3 indicates 3 units from 0.\nAnswer: (a) 8 + (–13) + 2 = –3; (b) 3 units to the left of 0",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Operations with Integers, Board Set-3',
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
