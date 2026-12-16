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

class Class7MathsPart2Chapter2IntegersBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Find the product: 9 × (–7)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–63', true],
                    ['63', false],
                    ['–16', false],
                    ['2', false],
                ],
                'solution' => "Step 1: Multiply magnitudes: 9 × 7 = 63.\nStep 2: Opposite signs give a negative product: –63.\nAnswer: –63",
            ],
            [
                'name' => '[Board S2] Q2. Evaluate: (–4) × (–1)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['–4', false],
                    ['–5', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Product of two negative integers is positive: 4 × 1 = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q3. Evaluate: 36 ÷ (–18)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–2', true],
                    ['2', false],
                    ['–18', false],
                    ['18', false],
                ],
                'solution' => "Step 1: 36 ÷ 18 = 2.\nStep 2: Since dividend is positive and divisor is negative, the quotient is –2.\nAnswer: –2",
            ],
            [
                'name' => '[Board S2] Q4. Find the value of (–16) × (–5).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['80', true],
                    ['–80', false],
                    ['–21', false],
                    ['21', false],
                ],
                'solution' => "Step 1: 16 × 5 = 80.\nStep 2: Both factors are negative, so the product is positive: 80.\nAnswer: 80",
            ],
            [
                'name' => '[Board S2] Q5. Evaluate: 50 ÷ (–25)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–2', true],
                    ['2', false],
                    ['–25', false],
                    ['25', false],
                ],
                'solution' => "Step 1: 50 ÷ 25 = 2.\nStep 2: Opposite signs give a negative quotient: –2.\nAnswer: –2",
            ],
            [
                'name' => '[Board S2] Q6. What is the value of 10 × (–17)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–170', true],
                    ['170', false],
                    ['–7', false],
                    ['–27', false],
                ],
                'solution' => "Step 1: 10 × 17 = 170.\nStep 2: One positive and one negative factor give –170.\nAnswer: –170",
            ],
            [
                'name' => '[Board S2] Q7. Replace the blank: 5 × ___ = (–35)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–7', true],
                    ['7', false],
                    ['–30', false],
                    ['–40', false],
                ],
                'solution' => "Step 1: (–35) ÷ 5 = –7.\nAnswer: –7",
            ],
            [
                'name' => '[Board S2] Q8. Evaluate: (–27) ÷ 9',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–3', true],
                    ['3', false],
                    ['–18', false],
                    ['–36', false],
                ],
                'solution' => "Step 1: 27 ÷ 9 = 3.\nStep 2: Negative divided by positive is negative: –3.\nAnswer: –3",
            ],
            [
                'name' => '[Board S2] Q9. Find the integer whose product with (–1) is –31.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['31', true],
                    ['–31', false],
                    ['30', false],
                    ['–32', false],
                ],
                'solution' => "Step 1: 31 × (–1) = –31.\nAnswer: 31",
            ],
            [
                'name' => '[Board S2] Q10. Subtracting an integer b from a is the same as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Adding the additive inverse of b to a', true],
                    ['Multiplying a by b', false],
                    ['Subtracting a from b', false],
                    ['Dividing a by –b', false],
                ],
                'solution' => "Step 1: a – b = a + (–b), where –b is the additive inverse of b.\nAnswer: Adding the additive inverse of b to a",
            ],
            [
                'name' => '[Board S2] Q11. What is the value of (–56) ÷ (–2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28', true],
                    ['–28', false],
                    ['–54', false],
                    ['54', false],
                ],
                'solution' => "Step 1: 56 ÷ 2 = 28.\nStep 2: Both integers are negative, so the quotient is positive: 28.\nAnswer: 28",
            ],
            [
                'name' => '[Board S2] Q12. Which property is represented by a × (b × c) = (a × b) × c?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Associative property of multiplication', true],
                    ['Distributive property', false],
                    ['Additive inverse property', false],
                    ['Zero property', false],
                ],
                'solution' => "Step 1: Regrouping factors without changing their order is the associative property of multiplication.\nAnswer: Associative property of multiplication",
            ],
            [
                'name' => '[Board S2] Q13. In Rakesh’s puzzle, the sum of two numbers is 25 and their difference (first – second) is –11. What are the first and second numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 and 18', true],
                    ['18 and 7', false],
                    ['12 and 13', false],
                    ['–7 and 32', false],
                ],
                'solution' => "Step 1: Check 7 + 18 = 25.\nStep 2: Check 7 – 18 = –11.\nAnswer: 7 and 18",
            ],
            [
                'name' => '[Board S2] Q14. Evaluate: (–8) × 4',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–32', true],
                    ['32', false],
                    ['–12', false],
                    ['–4', false],
                ],
                'solution' => "Step 1: 8 × 4 = 32.\nStep 2: Negative × positive = negative: –32.\nAnswer: –32",
            ],
            [
                'name' => '[Board S2] Q15. Which of the following gives a POSITIVE result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(–3) × (–4) × (–5) × (–1)', true],
                    ['(–3) × (–4) × (–5)', false],
                    ['(–3) × 4 × 5', false],
                    ['3 × (–4) × 5', false],
                ],
                'solution' => "Step 1: A product of integers is positive when there is an even number of negative factors (here 4 negative factors).\nStep 2: (–3) × (–4) × (–5) × (–1) = +60.\nAnswer: (–3) × (–4) × (–5) × (–1)",
            ],
            [
                'name' => '[Board S2] Q16. Given 207 × (–33 + 7) = –5382, find the value of –207 × (33 – 7).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–5382', true],
                    ['5382', false],
                    ['–207', false],
                    ['26', false],
                ],
                'solution' => "Step 1: Notice –207 × (33 – 7) = –207 × 26.\nStep 2: Also 207 × (–33 + 7) = 207 × (–26) = –(207 × 26) = –5382.\nStep 3: Thus both expressions equal –5382.\nAnswer: –5382",
            ],
            [
                'name' => '[Board S2] Q17. Replace the blank: ___ ÷ (–8) = 7',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–56', true],
                    ['56', false],
                    ['–1', false],
                    ['–15', false],
                ],
                'solution' => "Step 1: Multiply 7 × (–8) = –56.\nStep 2: Check: (–56) ÷ (–8) = 7.\nAnswer: –56",
            ],
            [
                'name' => '[Board S2] Q18. Find the integer whose product with (–1) is 0.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['–1', false],
                    ['1', false],
                    ['Does not exist', false],
                ],
                'solution' => "Step 1: 0 × (–1) = 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): (–100) ÷ (–4) = 25. Reason (R): For positive integers a and b (b ≠ 0), (–a) ÷ (–b) = a ÷ b.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both A and R are true.\nStep 2: R gives the general division rule for two negative integers that directly yields (–100) ÷ (–4) = 100 ÷ 4 = 25.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): 4 × (–2) = –8. Reason (R): When both multiplier and multiplicand are negative, the product is negative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', true],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Assertion (A): 4 × (–2) = –8 is true.\nStep 2: Check Reason (R): When both multiplier and multiplicand are negative, the product is POSITIVE, not negative. So R is false.\nAnswer: A is true, but R is false.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S2] Q21. Find two integers whose: (a) Sum = 4 and Difference = 12; (b) Sum = –7 and Difference = –13.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 8 and –4; (b) –10 and 3', true],
                    ['(a) 4 and 0; (b) –10 and –3', false],
                    ['(a) –4 and 8; (b) 3 and –10', false],
                    ['(a) 10 and –6; (b) –9 and 2', false],
                ],
                'solution' => "Step 1: (a) 8 + (–4) = 4 and 8 – (–4) = 12.\nStep 2: (b) –10 + 3 = –7 and –10 – 3 = –13.\nAnswer: (a) 8 and –4; (b) –10 and 3",
            ],
            [
                'name' => '[Board S2] Q22. Explain how to find (+7) – (+18) using the token model.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Start with 7 green (+) tokens, add 11 zero pairs (giving 18 + and 11 –), remove 18 + tokens to leave 11 – tokens (–11)', true],
                    ['Start with 7 green (+) tokens and remove 18 red (–) tokens directly', false],
                    ['Add 18 green (+) tokens to 7 green (+) tokens to get +25', false],
                    ['Add 7 zero pairs and remove 11 red tokens', false],
                ],
                'solution' => "Step 1: Start with 7 green (+) tokens.\nStep 2: Add 11 zero pairs so there are 18 (+) tokens and 11 (–) tokens.\nStep 3: Remove 18 (+) tokens; 11 (–) tokens remain, representing –11.\nAnswer: Start with 7 green (+) tokens, add 11 zero pairs (giving 18 + and 11 –), remove 18 + tokens to leave 11 – tokens (–11)",
            ],
            [
                'name' => '[Board S2] Q23. Fill in the blanks using commutativity: (a) –30 × 12 = 12 × (–30) = ___; (b) 14 × –5 = –5 × ___ = –70.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –360; (b) 14', true],
                    ['(a) 360; (b) –14', false],
                    ['(a) –360; (b) –14', false],
                    ['(a) –300; (b) 14', false],
                ],
                'solution' => "Step 1: (a) –30 × 12 = –360, and 12 × (–30) = –360.\nStep 2: (b) By commutativity a × b = b × a, 14 × (–5) = (–5) × 14 = –70.\nAnswer: (a) –360; (b) 14",
            ],
            [
                'name' => '[Board S2] Q24. Evaluate: (a) 84 ÷ (–4) and (b) (–7) × 3.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –21 and (b) –21', true],
                    ['(a) 21 and (b) –21', false],
                    ['(a) –21 and (b) 21', false],
                    ['(a) –24 and (b) –21', false],
                ],
                'solution' => "Step 1: (a) 84 ÷ (–4) = –(84 ÷ 4) = –21.\nStep 2: (b) (–7) × 3 = –21.\nAnswer: (a) –21 and (b) –21",
            ],
            [
                'name' => '[Board S2] Q25. Replace the blanks: (a) ___ × (–8) = (–56) and (b) ___ × (–12) = 132.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 7 and (b) –11', true],
                    ['(a) –7 and (b) 11', false],
                    ['(a) 7 and (b) 11', false],
                    ['(a) –7 and (b) –11', false],
                ],
                'solution' => "Step 1: (a) (–56) ÷ (–8) = 7.\nStep 2: (b) 132 ÷ (–12) = –11.\nAnswer: (a) 7 and (b) –11",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S2] Q26. Using the carrom coin model (start at 0, first strike a, second strike b, final position P), state the signs and compare |a| and |b| when: (1) a is right, b is left and P < 0; (2) a is right, b is left and P > 0; (3) a is left, b is right and P = 0.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(1) a>0, b<0, |b|>|a|; (2) a>0, b<0, |a|>|b|; (3) a<0, b>0, |a|=|b|', true],
                    ['(1) a>0, b<0, |a|>|b|; (2) a>0, b<0, |b|>|a|; (3) a<0, b>0, |a|=|b|', false],
                    ['(1) a<0, b>0, |b|>|a|; (2) a>0, b>0, |a|>|b|; (3) a=0, b=0', false],
                    ['(1) a>0, b<0, |a|=|b|; (2) a>0, b<0, |a|>|b|; (3) a<0, b<0', false],
                ],
                'solution' => "Step 1: Rightward is positive (> 0), leftward is negative (< 0).\nStep 2: (1) Ending left of 0 (P < 0) means the leftward move |b| is larger than |a|.\nStep 3: (2) Ending right of 0 (P > 0) means |a| > |b|.\nStep 4: (3) Returning to 0 (P = 0) means |a| = |b|.\nAnswer: (1) a>0, b<0, |b|>|a|; (2) a>0, b<0, |a|>|b|; (3) a<0, b>0, |a|=|b|",
            ],
            [
                'name' => '[Board S2] Q27. Show using the associative property that 25 × (–6) × 12 gives the same result in two different groupings.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(25 × –6) × 12 = –150 × 12 = –1800 and 25 × (–6 × 12) = 25 × (–72) = –1800', true],
                    ['(25 × –6) × 12 = –1800 and 25 × (–6 × 12) = 1800', false],
                    ['Both groupings equal –1500', false],
                    ['Both groupings equal –1200', false],
                ],
                'solution' => "Step 1: First grouping: (25 × (–6)) × 12 = (–150) × 12 = –1800.\nStep 2: Second grouping: 25 × ((–6) × 12) = 25 × (–72) = –1800.\nStep 3: Both groupings yield –1800.\nAnswer: (25 × –6) × 12 = –150 × 12 = –1800 and 25 × (–6 × 12) = 25 × (–72) = –1800",
            ],
            [
                'name' => '[Board S2] Q28. Evaluate: (a) (25 × (–12)) ÷ (45 × (–27)) and (b) 32 ÷ ((–36) × (–18)). Express in simplest fraction form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 20/81 and (b) 4/81', true],
                    ['(a) –20/81 and (b) 4/81', false],
                    ['(a) 20/81 and (b) –4/81', false],
                    ['(a) 10/27 and (b) 2/81', false],
                ],
                'solution' => "Step 1: (a) (25 × (–12)) ÷ (45 × (–27)) = (–300) ÷ (–1215) = 300/1215.\nStep 2: Divide numerator and denominator by 15: 300 ÷ 15 = 20 and 1215 ÷ 15 = 81, giving 20/81.\nStep 3: (b) 32 ÷ ((–36) × (–18)) = 32 ÷ 648 = 32/648.\nStep 4: Divide numerator and denominator by 8: 32 ÷ 8 = 4 and 648 ÷ 8 = 81, giving 4/81.\nAnswer: (a) 20/81 and (b) 4/81",
            ],
            [
                'name' => '[Board S2] Q29. Write the first 6 terms of the modified Collatz sequence (if even: n/2; if odd: –3n + 1) starting from –7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–7, 22, 11, –32, –16, –8', true],
                    ['–7, –20, –10, –5, 16, 8', false],
                    ['–7, 22, 11, 32, 16, 8', false],
                    ['–7, 20, 10, 5, –14, –7', false],
                ],
                'solution' => "Step 1: Start at –7 (odd): –3(–7) + 1 = 21 + 1 = 22.\nStep 2: 22 (even): 22 ÷ 2 = 11.\nStep 3: 11 (odd): –3(11) + 1 = –33 + 1 = –32.\nStep 4: –32 (even): –32 ÷ 2 = –16.\nStep 5: –16 (even): –16 ÷ 2 = –8.\nAnswer: –7, 22, 11, –32, –16, –8",
            ],
            [
                'name' => '[Board S2] Q30. Using the numbers 3, –2, 5, –6 exactly once and the operations ‘+’, ‘–’, ‘×’ exactly once (with brackets), write an expression that gives the MAXIMUM possible value.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['((–2) – (3 + 5)) × (–6) = 60', true],
                    ['(3 + 5) × (–6) – (–2) = –46', false],
                    ['(5 – (–6)) × 3 + (–2) = 31', false],
                    ['(–6) × (–2 – 5) + 3 = 45', false],
                ],
                'solution' => "Step 1: To maximize a product with –6, multiply –6 by the most negative number possible using 3, 5, –2 with ‘+’ and ‘–’.\nStep 2: (–2) – (3 + 5) = –2 – 8 = –10.\nStep 3: Multiply by –6: (–10) × (–6) = 60.\nAnswer: ((–2) – (3 + 5)) × (–6) = 60",
            ],
            [
                'name' => '[Board S2] Q31. Find the operations done by the machine on page 20 (4, 8, –3 → 28; 6, 9, 6 → –48; 2, 3, –2 → 8; 7, –4, –6 → –17) and compute the output for (–16, –6, –9).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rule: a – (b × c); output = –70', true],
                    ['Rule: a + (b × c); output = 38', false],
                    ['Rule: (a × b) – c; output = 105', false],
                    ['Rule: a – (b × c); output = 38', false],
                ],
                'solution' => "Step 1: Test a – (b × c): 4 – 8(–3) = 4 + 24 = 28; 6 – 9(6) = 6 – 54 = –48; 2 – 3(–2) = 2 + 6 = 8; 7 – (–4)(–6) = 7 – 24 = –17.\nStep 2: Apply to (–16, –6, –9): –16 – ((–6) × (–9)) = –16 – 54 = –70.\nAnswer: Rule: a – (b × c); output = –70",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S2] Q32. Using the token model, explain how to evaluate: (a) 4 × (–2), (b) (–4) × 2, and (c) (–4) × (–2).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Place 2 red (–) tokens 4 times = –8; (b) Place 2 zero pairs 4 times and remove 2 green (+) tokens each time = –8; (c) Place 2 zero pairs 4 times and remove 2 red (–) tokens each time = +8', true],
                    ['(a) Remove 2 red tokens 4 times = –8; (b) Place 2 green tokens 4 times = –8; (c) Place 2 red tokens 4 times = +8', false],
                    ['All three give –8 using only red tokens', false],
                    ['(b) and (c) both give +8', false],
                ],
                'solution' => "Step 1: Always start with an empty bag. Positive multiplier = place tokens; negative multiplier = remove tokens (using zero pairs).\nStep 2: (a) 4 × (–2): Place 2 red (–) tokens 4 times → 8 red tokens = –8.\nStep 3: (b) (–4) × 2: Place 2 zero pairs 4 times and remove 2 green (+) tokens each time → 8 red tokens remain = –8.\nStep 4: (c) (–4) × (–2): Place 2 zero pairs 4 times and remove 2 red (–) tokens each time → 8 green tokens remain = +8.\nAnswer: (a) Place 2 red (–) tokens 4 times = –8; (b) Place 2 zero pairs 4 times and remove 2 green (+) tokens each time = –8; (c) Place 2 zero pairs 4 times and remove 2 red (–) tokens each time = +8",
            ],
            [
                'name' => '[Board S2] Q33. Using the alien ‘pibs’ currency (+13 pibs and –9 pibs coins), show how to form the totals: (a) +20, (b) +40, (c) –50, (d) +8, (e) –2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5(13)+5(–9)=20; (b) 10(13)+10(–9)=40; (c) 1(13)+7(–9)=–50; (d) 2(13)+2(–9)=8; (e) 4(13)+6(–9)=–2', true],
                    ['(a) 2(13)+1(–9)=20; (b) 4(13)+1(–9)=40; (c) 5(–9)=–50; (d) 1(13)+1(–9)=8; (e) –2 is impossible', false],
                    ['(a) 5(13)+5(–9)=20; (b) 10(13)+10(–9)=40; (c) –50 is impossible; (d) 2(13)+2(–9)=8; (e) 4(13)+6(–9)=–2', false],
                    ['Only positive totals can be formed with +13 and –9', false],
                ],
                'solution' => "Step 1: Notice 1(13) + 1(–9) = +4.\nStep 2: (a) +20 = 5 × 4 = 5(13) + 5(–9) = 65 – 45 = 20.\nStep 3: (b) +40 = 10 × 4 = 10(13) + 10(–9) = 130 – 90 = 40.\nStep 4: (c) –50 = 1(13) + 7(–9) = 13 – 63 = –50.\nStep 5: (d) +8 = 2 × 4 = 2(13) + 2(–9) = 26 – 18 = 8; (e) –2 = 4(13) + 6(–9) = 52 – 54 = –2.\nAnswer: (a) 5(13)+5(–9)=20; (b) 10(13)+10(–9)=40; (c) 1(13)+7(–9)=–50; (d) 2(13)+2(–9)=8; (e) 4(13)+6(–9)=–2",
            ],
            [
                'name' => '[Board S2] Q34. Observe the multiplication pattern: 4 × (–3) = –12, 3 × (–3) = –9, 2 × (–3) = –6, 1 × (–3) = –3, 0 × (–3) = 0. Use this pattern to deduce (–1) × (–3), (–2) × (–3), and (–3) × (–3), and state the rule.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Each unit decrease in multiplier increases product by +3, giving 3, 6, 9; product of two negatives is positive', true],
                    ['Each unit decrease decreases product by 3, giving –3, –6, –9', false],
                    ['The pattern stops at 0', false],
                    ['Product increases by 1 each step, giving 1, 2, 3', false],
                ],
                'solution' => "Step 1: Moving from 4 × (–3) = –12 down to 0 × (–3) = 0, each step decreases the multiplier by 1 and increases the product by 3.\nStep 2: Continuing this pattern below 0:\nStep 3: (–1) × (–3) = 0 + 3 = 3.\nStep 4: (–2) × (–3) = 3 + 3 = 6.\nStep 5: (–3) × (–3) = 6 + 3 = 9. This confirms that the product of two negative integers is positive.\nAnswer: Each unit decrease in multiplier increases product by +3, giving 3, 6, 9; product of two negatives is positive",
            ],
            [
                'name' => '[Board S2] Q35. Using the numbers 3, –2, 5, –6 exactly once and ‘+’, ‘–’, ‘×’ exactly once (with brackets), find both the MAXIMUM and MINIMUM possible values.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Max = 60 via ((–2) – (3 + 5)) × (–6); Min = –60 via ((3 + 5) – (–2)) × (–6)', true],
                    ['Max = 45; Min = –46', false],
                    ['Max = 31; Min = –31', false],
                    ['Max = 60; Min = –46', false],
                ],
                'solution' => "Step 1: For maximum: combine 3, 5, –2 to get –10: (–2) – (3 + 5) = –10, then multiply by –6: (–10) × (–6) = 60.\nStep 2: For minimum: combine 3, 5, –2 to get +10: (3 + 5) – (–2) = 10, then multiply by –6: 10 × (–6) = –60.\nAnswer: Max = 60 via ((–2) – (3 + 5)) × (–6); Min = –60 via ((3 + 5) – (–2)) × (–6)",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S2] Q36. Case Study (Token Sets): Three token sets all represent –2: (a) 2 red tokens; (b) 4 red and 2 green tokens; (c) 6 red and 4 green tokens. If each set is placed into an empty bag 4 times, what integer do we get in each case, and why?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['–8 in all three cases, because zero pairs cancel out and each set represents –2 (4 × –2 = –8)', true],
                    ['–8, –16, –24 because the number of red tokens increases', false],
                    ['+8 in all three cases', false],
                    ['–8, –6, –4', false],
                ],
                'solution' => "Step 1: In (a), value = –2. In (b), 2 zero pairs cancel leaving –2. In (c), 4 zero pairs cancel leaving –2.\nStep 2: Placing –2 into the bag 4 times gives 4 × (–2) = –8 in every case.\nAnswer: –8 in all three cases, because zero pairs cancel out and each set represents –2 (4 × –2 = –8)",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Brahmagupta’s Fortune & Debt): Brahmagupta used fortune (dhana, +) and debt (ṛṇa, –) to state sign rules. A merchant has 4 debts of ₹15 each and receives 3 fortunes of ₹25 each. (a) Express the net amount as an integer expression. (b) Does the merchant end with a fortune or a debt, and by how much?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 4 × (–15) + 3 × 25; (b) Fortune of ₹15', true],
                    ['(a) 4 × 15 + 3 × (–25); (b) Debt of ₹15', false],
                    ['(a) 4 × (–15) + 3 × 25; (b) Debt of ₹15', false],
                    ['(a) 4 × (–15) × 3 × 25; (b) Fortune of ₹15', false],
                ],
                'solution' => "Step 1: (a) 4 debts of ₹15 = 4 × (–15); 3 fortunes of ₹25 = 3 × 25. Net = 4 × (–15) + 3 × 25.\nStep 2: (b) –60 + 75 = +15, which is a fortune of ₹15.\nAnswer: (a) 4 × (–15) + 3 × 25; (b) Fortune of ₹15",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Terhüchü Board Game): Terhüchü is a traditional game played in Assam and Nagaland on a board of 16 squares with diagonals. Each of the 2 players starts with 9 coins. If Player A captures 4 coins of Player B in one multi-jump turn, and Player B captures 2 coins of Player A on the next turn, how many coins does each player have left?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Player A has 7 coins; Player B has 5 coins', true],
                    ['Player A has 5 coins; Player B has 7 coins', false],
                    ['Player A has 13 coins; Player B has 7 coins', false],
                    ['Both players have 7 coins', false],
                ],
                'solution' => "Step 1: Both players start with 9 coins.\nStep 2: Player B loses 4 coins: 9 – 4 = 5 coins.\nStep 3: Player A loses 2 coins: 9 – 2 = 7 coins.\nAnswer: Player A has 7 coins; Player B has 5 coins",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Operations with Integers, Board Set-2',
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
