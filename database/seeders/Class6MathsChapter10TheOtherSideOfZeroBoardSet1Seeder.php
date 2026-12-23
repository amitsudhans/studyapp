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

class Class6MathsChapter10TheOtherSideOfZeroBoardSet1Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 10: The Other Side of Zero', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. Which statement is TRUE about zero (0)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Zero is neither a positive nor a negative number', true],
                    ['Zero is a positive integer', false],
                    ['Zero is a negative integer', false],
                    ['Zero is greater than +1', false],
                ],
                'solution' => "Step 1: Zero is the reference point between positive and negative numbers; it is neither positive nor negative.\nAnswer: Zero is neither a positive nor a negative number",
            ],
            [
                'name' => '[Board S1] Q2. In Bela’s Building of Fun (page 244), if you start at Floor +2 and press –3 in the lift, which floor do you reach?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Floor –1 (Toy Store)', true],
                    ['Floor +5 (Sports Centre)', false],
                    ['Floor –2 (Video Games)', false],
                    ['Floor 0 (Welcome Hall)', false],
                ],
                'solution' => "Step 1: (+2) + (−3) = −1, which is the Toy Store.\nAnswer: Floor –1 (Toy Store)",
            ],
            [
                'name' => '[Board S1] Q3. What is the additive inverse of –543?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['543', true],
                    ['–543', false],
                    ['0', false],
                    ['1', false],
                ],
                'solution' => "Step 1: (–543) + 543 = 0, so the additive inverse of –543 is 543.\nAnswer: 543",
            ],
            [
                'name' => '[Board S1] Q4. Which of the following comparisons is CORRECT?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–10 > –12', true],
                    ['–10 < –12', false],
                    ['–25 > –7', false],
                    ['0 < –4', false],
                ],
                'solution' => "Step 1: On the number line, –10 lies to the right of –12 (higher floor), so –10 > –12.\nAnswer: –10 > –12",
            ],
            [
                'name' => '[Board S1] Q5. Evaluate: (+4) – (–3).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+7', true],
                    ['+1', false],
                    ['–1', false],
                    ['–7', false],
                ],
                'solution' => "Step 1: Subtracting –3 is the same as adding +3: (+4) + (+3) = +7.\nAnswer: +7",
            ],
            [
                'name' => '[Board S1] Q6. In the mineshaft (page 251), complete: (+40) + ___ = –200.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–240', true],
                    ['–160', false],
                    ['+160', false],
                    ['+240', false],
                ],
                'solution' => "Step 1: Target – Starting = (–200) – (+40) = –240.\nAnswer: –240",
            ],
            [
                'name' => '[Board S1] Q7. Using the unmarked number line (page 254), evaluate: 85 + (–60).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+25', true],
                    ['–25', false],
                    ['+145', false],
                    ['–145', false],
                ],
                'solution' => "Step 1: Moving 60 units left from +85 lands on +25.\nAnswer: +25",
            ],
            [
                'name' => '[Board S1] Q8. In the Token Model, one positive (+) token and one negative (–) token together form a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Zero pair', true],
                    ['Positive pair', false],
                    ['Negative pair', false],
                    ['Double token', false],
                ],
                'solution' => "Step 1: (+1) + (–1) = 0, so one + and one – token cancel out as a zero pair.\nAnswer: Zero pair",
            ],
            [
                'name' => '[Board S1] Q9. To subtract –3 – (+5) using tokens (page 259, Q1), how many zero pairs must you put in, and what is the result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 zero pairs; result = –8', true],
                    ['3 zero pairs; result = +2', false],
                    ['5 zero pairs; result = +8', false],
                    ['0 zero pairs; result = –2', false],
                ],
                'solution' => "Step 1: Start with 3 negative tokens; put 5 zero pairs to remove 5 positive tokens, leaving 8 negative tokens (–8).\nAnswer: 5 zero pairs; result = –8",
            ],
            [
                'name' => '[Board S1] Q10. You open a bank account with ₹100, deposit ₹60 (credit), pay an electric bill of ₹30 (debit), and make a purchase of ₹150 (debit). What is your balance now?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–₹20', true],
                    ['+₹20', false],
                    ['₹130', false],
                    ['–₹30', false],
                ],
                'solution' => "Step 1: 100 + 60 − 30 − 150 = 130 − 150 = –₹20.\nAnswer: –₹20",
            ],
            [
                'name' => '[Board S1] Q11. What is the approximate depth of the Challenger Deep (Mariana Trench, lowest point on Earth’s ocean floor, Solution page 10)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–10,994 m', true],
                    ['–8,848 m', false],
                    ['+10,994 m', false],
                    ['–1,200 m', false],
                ],
                'solution' => "Step 1: Mount Everest is +8,848 m; Challenger Deep is approximately –10,994 m.\nAnswer: –10,994 m",
            ],
            [
                'name' => '[Board S1] Q12. What is the border sum of the second hollow integer grid on page 263 (top row: 5, –3, –5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–3', true],
                    ['0', false],
                    ['+3', false],
                    ['–5', false],
                ],
                'solution' => "Step 1: 5 + (–3) + (–5) = –3 (same for bottom row, left column, and right column).\nAnswer: –3",
            ],
            [
                'name' => '[Board S1] Q13. In the "amazing grid of numbers" on page 264, circling one unstruck number from each row and column and adding them ALWAYS gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–1', true],
                    ['0', false],
                    ['–8', false],
                    ['–14', false],
                ],
                'solution' => "Step 1: Every valid selection in the page 264 grid sums to –1.\nAnswer: –1",
            ],
            [
                'name' => '[Board S1] Q14. What will be the year 320 years after 680 BCE (page 266, Q5c)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360 BCE', true],
                    ['1000 BCE', false],
                    ['360 CE', false],
                    ['320 BCE', false],
                ],
                'solution' => "Step 1: Moving 320 years forward toward 1 CE from 680 BCE gives 680 − 320 = 360 BCE.\nAnswer: 360 BCE",
            ],
            [
                'name' => '[Board S1] Q15. Complete the sequence: (–40), (–34), (–28), (–22), ___, ___, ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–16, –10, –4', true],
                    ['–18, –14, –10', false],
                    ['–16, –12, –8', false],
                    ['–28, –34, –40', false],
                ],
                'solution' => "Step 1: Each term increases by +6: –22 + 6 = –16, –10, –4.\nAnswer: –16, –10, –4",
            ],
            [
                'name' => '[Board S1] Q16. A string of 100 tokens repeats the pattern (+, +, +, –, –) (page 266, Q9). What is the total value of the string?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+20', true],
                    ['+100', false],
                    ['+40', false],
                    ['–20', false],
                ],
                'solution' => "Step 1: Each 5-token group (+ + + – –) has value 3 − 2 = +1.\nStep 2: 100 ÷ 5 = 20 groups ⇒ 20 × (+1) = +20.\nAnswer: +20",
            ],
            [
                'name' => '[Board S1] Q17. Which ancient Indian mathematician gave the first general rules for operations on positive numbers, negative numbers, and zero in 628 CE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta (in Brahma-sphuta-siddhanta)', true],
                    ['Kautilya', false],
                    ['Lazare Carnot', false],
                    ['Al-Hassar', false],
                ],
                'solution' => "Step 1: Brahmagupta formally codified rules for positive, negative, and zero in 628 CE.\nAnswer: Brahmagupta (in Brahma-sphuta-siddhanta)",
            ],
            [
                'name' => '[Board S1] Q18. What is ALWAYS the sign of (negative integer) – (positive integer) (page 266, Q8e)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always negative', true],
                    ['Always positive', false],
                    ['Can be positive or negative', false],
                    ['Always zero', false],
                ],
                'solution' => "Step 1: (negative) – (positive) = (negative) + (negative), which is always negative.\nAnswer: Always negative",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): (+2000) – (–200) = +2200.\nReason (R): Subtracting a negative number is the same as adding the corresponding positive number.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: (+2000) – (–200) = (+2000) + (+200) = +2200.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): –25 is greater than –7.\nReason (R): On the number line, smaller numbers lie to the left of larger numbers.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: –25 lies to the left of –7, so –25 < –7 (A is false, R is true).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the additive inverses of: +4, –4, –3, 0, +2, –1.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–4, +4, +3, 0, –2, +1', true],
                    ['+4, –4, –3, 0, +2, –1', false],
                    ['–4, +4, +3, –1, –2, +1', false],
                    ['4, 4, 3, 0, 2, 1', false],
                ],
                'solution' => "Step 1: Flip the sign of each non-zero integer; the inverse of 0 is 0.\nAnswer: –4, +4, +3, 0, –2, +1",
            ],
            [
                'name' => '[Board S1] Q22. Gurmit was in the Toy Store (Floor –1) and wanted to go down 2 floors, but pressed ‘+’ twice and then ‘–’ three times. Write the combined movement expression and find his net movement.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(+2) + (–3) = –1 (1 floor down from the Toy Store, reaching Floor –2)', true],
                    ['(+2) + (+3) = +5 (5 floors up)', false],
                    ['(–2) + (–3) = –5', false],
                    ['(+2) – (–3) = +5', false],
                ],
                'solution' => "Step 1: Combining presses: (+2) + (–3) = –1 (one floor down from Toy Store).\nAnswer: (+2) + (–3) = –1 (1 floor down from the Toy Store, reaching Floor –2)",
            ],
            [
                'name' => '[Board S1] Q23. Write all integers between –8 and –15 in increasing order.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–14, –13, –12, –11, –10, –9', true],
                    ['–9, –10, –11, –12, –13, –14', false],
                    ['–15, –14, –13, –12, –11, –10, –9, –8', false],
                    ['–14, –13, –12, –11, –10', false],
                ],
                'solution' => "Step 1: Strictly between –15 and –8 from smallest to largest: –14, –13, –12, –11, –10, –9.\nAnswer: –14, –13, –12, –11, –10, –9",
            ],
            [
                'name' => '[Board S1] Q24. Evaluate using unmarked number lines (page 255): (a) –125 + (–30) and (b) –99 – (–200).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –155; (b) +101', true],
                    ['(a) –95; (b) –299', false],
                    ['(a) –155; (b) –101', false],
                    ['(a) +155; (b) +101', false],
                ],
                'solution' => "Step 1: –125 + (–30) = –155.\nStep 2: –99 – (–200) = –99 + 200 = +101.\nAnswer: (a) –155; (b) +101",
            ],
            [
                'name' => '[Board S1] Q25. Match the winter temperatures in Leh (Ladakh, page 262) with the appropriate times: 14°C, 8°C, –2°C, –4°C against 02:00 a.m., 11:00 a.m., 02:00 p.m., 11:00 p.m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['14°C → 02:00 p.m.; 8°C → 11:00 a.m.; –2°C → 11:00 p.m.; –4°C → 02:00 a.m.', true],
                    ['14°C → 02:00 a.m.; 8°C → 11:00 p.m.; –2°C → 11:00 a.m.; –4°C → 02:00 p.m.', false],
                    ['14°C → 11:00 a.m.; 8°C → 02:00 p.m.; –2°C → 02:00 a.m.; –4°C → 11:00 p.m.', false],
                    ['All temperatures occur at 02:00 p.m.', false],
                ],
                'solution' => "Step 1: Afternoon (2:00 p.m.) is warmest (14°C), late morning (11:00 a.m.) is 8°C, night (11:00 p.m.) is –2°C, and pre-dawn (2:00 a.m.) is coldest (–4°C).\nAnswer: 14°C → 02:00 p.m.; 8°C → 11:00 a.m.; –2°C → 11:00 p.m.; –4°C → 02:00 a.m.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Evaluate: (a) (+4) + (–3) + (–2), (b) (–1) + (+2) + (–3), and (c) (–8) – (–10).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –1, (b) –2, (c) +2', true],
                    ['(a) +1, (b) –2, (c) –18', false],
                    ['(a) –1, (b) +4, (c) +2', false],
                    ['(a) –5, (b) –2, (c) –2', false],
                ],
                'solution' => "Step 1: (a) 4−3−2 = –1; (b) –1+2−3 = –2; (c) –8+10 = +2.\nAnswer: (a) –1, (b) –2, (c) +2",
            ],
            [
                'name' => '[Board S1] Q27. Using the mineshaft levels (page 251), fill in the blanks: (a) (–50) + ___ = +200, (b) (–200) – (–40) = ___, (c) (–200) – (+40) = ___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +250, (b) –160, (c) –240', true],
                    ['(a) +150, (b) –240, (c) –160', false],
                    ['(a) +250, (b) +160, (c) –160', false],
                    ['(a) –250, (b) –160, (c) –240', false],
                ],
                'solution' => "Step 1: (a) 200−(–50)=+250; (b) –200+40=–160; (c) –200−40=–240.\nAnswer: (a) +250, (b) –160, (c) –240",
            ],
            [
                'name' => '[Board S1] Q28. Using tokens (page 258, Q1), evaluate: (a) (–8) – (–4), (b) (+9) – (+12), and (c) (–5) – (–7).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –4, (b) –3, (c) +2', true],
                    ['(a) –12, (b) +3, (c) –12', false],
                    ['(a) –4, (b) –3, (c) –2', false],
                    ['(a) +4, (b) –3, (c) +2', false],
                ],
                'solution' => "Step 1: (a) –8+4 = –4; (b) 9−12 = –3; (c) –5+7 = +2.\nAnswer: (a) –4, (b) –3, (c) +2",
            ],
            [
                'name' => '[Board S1] Q29. Suppose you start with ₹0 in your bank account, then have credits of ₹30, ₹40, and ₹50, and debits of ₹40, ₹50, and ₹60 (page 260, Q1). Find your bank balance and explain what a negative balance means.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Balance = –₹30; a negative balance means you owe ₹30 to the bank (overdrawn)', true],
                    ['Balance = +₹30; means you saved ₹30', false],
                    ['Balance = ₹0; credits and debits cancel', false],
                    ['Balance = –₹60; means bank owes you ₹60', false],
                ],
                'solution' => "Step 1: (+30+40+50) – (40+50+60) = 120 – 150 = –₹30.\nAnswer: Balance = –₹30; a negative balance means you owe ₹30 to the bank (overdrawn)",
            ],
            [
                'name' => '[Board S1] Q30. Using the six integer cards (+1), (+7), (+18), (–5), (–2), (–9) (page 266, Q7), form an expression using addition and subtraction whose value is –30.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(–2) + (–9) – (+18) – (+1) = –30', true],
                    ['(+18) + (+7) + (+1) – (–5) = –30', false],
                    ['(–5) + (–2) + (–9) = –30', false],
                    ['(+18) – (+7) – (+1) = –30', false],
                ],
                'solution' => "Step 1: –2 + (–9) – 18 – 1 = –11 – 18 – 1 = –30.\nAnswer: (–2) + (–9) – (+18) – (+1) = –30",
            ],
            [
                'name' => '[Board S1] Q31. On the vertical building line (page 247, Q3), Floor A = –12, Floor D = –1, and Floor E = +1 (with equal 1-floor steps). Find the floor numbers of B, C, F, G, and H.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['B = –9, C = –6, F = +2, G = +6, H = +11', true],
                    ['B = –10, C = –5, F = +2, G = +5, H = +10', false],
                    ['B = –8, C = –4, F = +3, G = +6, H = +12', false],
                    ['B = –9, C = –6, F = +3, G = +7, H = +11', false],
                ],
                'solution' => "Step 1: Counting 1-unit ticks from D (–1) downwards gives C = –6, B = –9, A = –12; upwards from E (+1) gives F = +2, G = +6, H = +11.\nAnswer: B = –9, C = –6, F = +2, G = +6, H = +11",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Solve all eight integer expressions in Q4 on page 265: (1) 8–13, (2) (–8)–(13), (3) (–13)–(–8), (4) (–13)+(–8), (5) 8+(–13), (6) (–8)–(–13), (7) (13)–8, (8) 13–(–8).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) –5, (2) –21, (3) –5, (4) –21, (5) –5, (6) +5, (7) +5, (8) +21', true],
                    ['(1) –5, (2) –5, (3) –21, (4) –21, (5) –5, (6) –21, (7) +5, (8) +5', false],
                    ['(1) +5, (2) –21, (3) +5, (4) –21, (5) –5, (6) +5, (7) +5, (8) +21', false],
                    ['(1) –5, (2) –21, (3) –5, (4) –5, (5) –5, (6) +5, (7) +5, (8) +21', false],
                ],
                'solution' => "Step 1: Row 1: 8–13=–5; –8–13=–21; –13+8=–5; –13–8=–21.\nStep 2: Row 2: 8–13=–5; –8+13=5; 13–8=5; 13+8=21.\nAnswer: (1) –5, (2) –21, (3) –5, (4) –21, (5) –5, (6) +5, (7) +5, (8) +21",
            ],
            [
                'name' => '[Board S1] Q33. State Brahmagupta’s 5 Rules for Addition (page 267) and verify each with one numerical example.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) pos+pos=pos (2+3=5); (2) neg+neg=neg, add magnitudes ((–2)+(–3)=–5); (3) pos+neg: subtract smaller magnitude, keep sign of larger (–5+3=–2); (4) number+inverse=0 (2+(–2)=0); (5) number+0=same number (–2+0=–2)', true],
                    ['(1) neg+neg=pos; (2) number+0=0; (3) number+inverse=1', false],
                    ['Only positive numbers can be added', false],
                    ['Brahmagupta gave rules for positive numbers only', false],
                ],
                'solution' => "Step 1: Rules 18.30 cover: (1) two positives, (2) two negatives, (3) opposite signs, (4) additive inverse, and (5) adding zero.\nAnswer: (1) pos+pos=pos (2+3=5); (2) neg+neg=neg, add magnitudes ((–2)+(–3)=–5); (3) pos+neg: subtract smaller magnitude, keep sign of larger (–5+3=–2); (4) number+inverse=0 (2+(–2)=0); (5) number+0=same number (–2+0=–2)",
            ],
            [
                'name' => '[Board S1] Q34. Two dice have faces –1, 2, –3, 4, –5, 6 (page 265, Q3). The smallest possible sum is –10 and the largest is +12. Find ALL integers strictly between –10 and +12 that CANNOT be obtained as the sum of two dice rolls.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['–9, –7, –5, 0, 2, 7, 9, 11', true],
                    ['–9, –7, –5, –3, –1, 1, 3, 5', false],
                    ['0, 2, 4, 6, 8, 10', false],
                    ['–8, –6, –4, –2, 0, 2', false],
                ],
                'solution' => "Step 1: Odd negatives {–1,–3,–5} and even positives {2,4,6} only produce certain sums; checking all 36 pairs leaves –9, –7, –5, 0, 2, 7, 9, 11 unreachable.\nAnswer: –9, –7, –5, 0, 2, 7, 9, 11",
            ],
            [
                'name' => '[Board S1] Q35. On page 264 (Q2), three 3×3 hollow integer grids must be completed to achieve required border sums: Grid 1 (top-left –10, bottom-left 9, right-mid –5; border sum +4); Grid 2 (top-left 6, top-mid 8, bottom-mid –2, right-mid –5; border sum –2); Grid 3 (top-left 7, right-mid –5; border sum –4). State a valid completion for Grid 2’s top-right, bottom-left, bottom-right, and left-mid cells.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Top-right = –16, Left-mid = +11, Bottom-left = –19, Bottom-right = +19 (all borders sum to –2)', true],
                    ['Top-right = +16, Left-mid = –11, Bottom-left = +19, Bottom-right = –19', false],
                    ['Top-right = –12, Left-mid = +5, Bottom-left = –13, Bottom-right = +15', false],
                    ['Top-right = –16, Left-mid = +11, Bottom-left = –19, Bottom-right = –19', false],
                ],
                'solution' => "Step 1: Top row: 6+8+(–16)=–2. Right col: (–16)+(–5)+19=–2. Bottom row: (–19)+(–2)+19=–2. Left col: 6+11+(–19)=–2.\nAnswer: Top-right = –16, Left-mid = +11, Bottom-left = –19, Bottom-right = +19 (all borders sum to –2)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Geographical Cross Section (Page 261):\nA vertical cross section shows heights relative to sea level (0 m): A = +1500 m, B = –500 m, C = +300 m, D = –1200 m, E = +1200 m, F = –200 m, G = +100 m.\n(i) Which point is the highest and which is the lowest?\n(ii) Arrange all 7 points in decreasing order of height.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Highest: A (+1500 m), Lowest: D (–1200 m); (ii) A, E, C, G, F, B, D', true],
                    ['(i) Highest: A, Lowest: B; (ii) A, E, C, G, B, F, D', false],
                    ['(i) Highest: E, Lowest: D; (ii) D, B, F, G, C, E, A', false],
                    ['(i) Highest: A, Lowest: D; (ii) A, C, E, G, F, B, D', false],
                ],
                'solution' => "Step 1: +1500 > +1200 > +300 > +100 > –200 > –500 > –1200.\nAnswer: (i) Highest: A (+1500 m), Lowest: D (–1200 m); (ii) A, E, C, G, F, B, D",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Bank Credits & Debits (Page 260, Q2):\nStarting with ₹0 in a bank account, you have debits of ₹1, ₹2, ₹4, ₹8, ₹16, ₹32, ₹64, and ₹128, followed by a single credit of ₹256.\n(i) What is the total sum of all 8 debits?\n(ii) What is your final bank account balance?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Total debits = ₹255 (–₹255); (ii) Final balance = +₹1', true],
                    ['(i) Total debits = ₹256; (ii) Final balance = ₹0', false],
                    ['(i) Total debits = ₹128; (ii) Final balance = +₹128', false],
                    ['(i) Total debits = ₹254; (ii) Final balance = +₹2', false],
                ],
                'solution' => "Step 1: 1+2+4+8+16+32+64+128 = 255.\nStep 2: –255 + 256 = +₹1.\nAnswer: (i) Total debits = ₹255 (–₹255); (ii) Final balance = +₹1",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Token Model Cancellation (Page 257, Q2):\nA lift attendant checks his pocket of green (+) and red (–) tokens: Case (a) has 3 green (+) and 5 red (–) tokens; Case (b) has 6 green (+) and 3 red (–) tokens.\n(i) How many zero pairs are cancelled in each case?\n(ii) On which floor is the attendant in Case (a) and Case (b)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 zero pairs in both cases; (ii) Case (a): Floor –2; Case (b): Floor +3', true],
                    ['(i) 5 zero pairs in (a), 6 in (b); (ii) Case (a): +2, Case (b): –3', false],
                    ['(i) 3 zero pairs in both; (ii) Case (a): +2, Case (b): +3', false],
                    ['(i) 2 zero pairs in (a), 3 in (b); (ii) Case (a): –2, Case (b): +3', false],
                ],
                'solution' => "Step 1: (a) (+3) + (–5) = –2 (3 zero pairs cancelled).\nStep 2: (b) (+6) + (–3) = +3 (3 zero pairs cancelled).\nAnswer: (i) 3 zero pairs in both cases; (ii) Case (a): Floor –2; Case (b): Floor +3",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Other Side of Zero, Board Set-1',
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
