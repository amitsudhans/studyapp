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

class Class7MathsPart2Chapter2IntegersBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Evaluate: (–8) × (–9)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['72', true],
                    ['–72', false],
                    ['–17', false],
                    ['17', false],
                ],
                'solution' => "Step 1: Multiply magnitudes: 8 × 9 = 72.\nStep 2: Both factors are negative, so the product is positive: 72.\nAnswer: 72",
            ],
            [
                'name' => '[Board S4] Q2. Find the value of 11 × (–12).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–132', true],
                    ['132', false],
                    ['–1', false],
                    ['–23', false],
                ],
                'solution' => "Step 1: 11 × 12 = 132.\nStep 2: Positive × negative = negative: –132.\nAnswer: –132",
            ],
            [
                'name' => '[Board S4] Q3. Evaluate: (–72) ÷ 8',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–9', true],
                    ['9', false],
                    ['–8', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 72 ÷ 8 = 9.\nStep 2: Negative ÷ positive = negative: –9.\nAnswer: –9",
            ],
            [
                'name' => '[Board S4] Q4. What is the value of 1 × a for any integer a?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a', true],
                    ['–a', false],
                    ['1', false],
                    ['0', false],
                ],
                'solution' => "Step 1: 1 is the multiplicative identity for all integers (positive, negative, and zero): 1 × a = a.\nAnswer: a",
            ],
            [
                'name' => '[Board S4] Q5. Evaluate: (–10) × 0 × (–15)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['150', false],
                    ['–150', false],
                    ['–25', false],
                ],
                'solution' => "Step 1: Any integer multiplied by 0 equals 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S4] Q6. Which of the following is equal to 7 – 18?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 + (–18) = –11', true],
                    ['18 – 7 = 11', false],
                    ['7 + 18 = 25', false],
                    ['–7 + (–18) = –25', false],
                ],
                'solution' => "Step 1: Subtracting 18 is the same as adding its additive inverse –18.\nStep 2: 7 + (–18) = –11.\nAnswer: 7 + (–18) = –11",
            ],
            [
                'name' => '[Board S4] Q7. Evaluate: (–3) × (–3) × (–3)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–27', true],
                    ['27', false],
                    ['–9', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 3 × 3 × 3 = 27.\nStep 2: Three negative factors (odd count) give a negative product: –27.\nAnswer: –27",
            ],
            [
                'name' => '[Board S4] Q8. If 123 × 456 = 56088, what is 123 × (–456)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–56088', true],
                    ['56088', false],
                    ['–5608', false],
                    ['–333', false],
                ],
                'solution' => "Step 1: Positive × negative = negative, so 123 × (–456) = –56088.\nAnswer: –56088",
            ],
            [
                'name' => '[Board S4] Q9. Replace the blank: (–100) ÷ ___ = 25',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–4', true],
                    ['4', false],
                    ['–25', false],
                    ['–75', false],
                ],
                'solution' => "Step 1: (–100) ÷ 25 = –4.\nStep 2: Check: (–100) ÷ (–4) = 25.\nAnswer: –4",
            ],
            [
                'name' => '[Board S4] Q10. When a movement is written as –4 on a number line, its magnitude and direction are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Magnitude = 4, direction = leftward', true],
                    ['Magnitude = –4, direction = rightward', false],
                    ['Magnitude = 4, direction = rightward', false],
                    ['Magnitude = 0, direction = leftward', false],
                ],
                'solution' => "Step 1: The numerical size |–4| = 4 is the magnitude, and the negative sign indicates leftward direction.\nAnswer: Magnitude = 4, direction = leftward",
            ],
            [
                'name' => '[Board S4] Q11. Evaluate: (–45) ÷ (–9)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['–5', false],
                    ['–36', false],
                    ['36', false],
                ],
                'solution' => "Step 1: 45 ÷ 9 = 5; negative ÷ negative = positive: 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S4] Q12. Which of the following products is NEGATIVE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(–2) × (–3) × (–4)', true],
                    ['(–2) × (–3)', false],
                    ['(–2) × (–3) × 4', false],
                    ['(–1) × (–2) × (–3) × (–4)', false],
                ],
                'solution' => "Step 1: An odd number of negative factors produces a negative product.\nStep 2: (–2) × (–3) × (–4) has 3 negative factors and equals –24.\nAnswer: (–2) × (–3) × (–4)",
            ],
            [
                'name' => '[Board S4] Q13. In the pattern 4 × 3 = 12, 3 × 3 = 9, 2 × 3 = 6, 1 × 3 = 3, 0 × 3 = 0, each step decreases the product by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['–3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 12 – 9 = 3, 9 – 6 = 3, 6 – 3 = 3, 3 – 0 = 3.\nStep 2: For every unit decrease in the multiplier, the product decreases by 3 (the multiplicand).\nAnswer: 3",
            ],
            [
                'name' => '[Board S4] Q14. Evaluate: (–18) × 5',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–90', true],
                    ['90', false],
                    ['–13', false],
                    ['–80', false],
                ],
                'solution' => "Step 1: 18 × 5 = 90; negative × positive = negative: –90.\nAnswer: –90",
            ],
            [
                'name' => '[Board S4] Q15. If a × b = –48 and a = –6, what is b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['–8', false],
                    ['–42', false],
                    ['6', false],
                ],
                'solution' => "Step 1: b = (–48) ÷ (–6) = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S4] Q16. Using Machine 1’s rule (a + b – c), find the output for (10, 11, 12).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['33', false],
                    ['–1', false],
                    ['11', false],
                ],
                'solution' => "Step 1: 10 + 11 – 12 = 21 – 12 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q17. Evaluate: (–1) × (–1) × (–1) × 7',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–7', true],
                    ['7', false],
                    ['–1', false],
                    ['4', false],
                ],
                'solution' => "Step 1: (–1) × (–1) × (–1) = –1.\nStep 2: (–1) × 7 = –7.\nAnswer: –7",
            ],
            [
                'name' => '[Board S4] Q18. Find the integer whose product with (–1) is –100.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['–100', false],
                    ['–1', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 100 × (–1) = –100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): (–3) × 4 = 4 × (–3) = –12. Reason (R): Multiplication of integers is commutative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both sides equal –12, so A is true.\nStep 2: R states the commutative property a × b = b × a, which directly explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): (–18) ÷ (–3) = –6. Reason (R): Dividing two negative integers gives a positive quotient.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): Dividing two negative integers gives a positive quotient, so R is true.\nStep 2: Therefore (–18) ÷ (–3) = +6, not –6, so A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S4] Q21. Find two integers whose: (a) Sum = 15 and Difference = 3; (b) Sum = –12 and Difference = –4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 9 and 6; (b) –8 and –4', true],
                    ['(a) 10 and 5; (b) –6 and –6', false],
                    ['(a) 9 and 6; (b) –4 and –8', false],
                    ['(a) 12 and 3; (b) –10 and –2', false],
                ],
                'solution' => "Step 1: (a) 9 + 6 = 15 and 9 – 6 = 3.\nStep 2: (b) –8 + (–4) = –12 and –8 – (–4) = –8 + 4 = –4.\nAnswer: (a) 9 and 6; (b) –8 and –4",
            ],
            [
                'name' => '[Board S4] Q22. Evaluate: (a) 15 × (–4) × (–2) and (b) (–120) ÷ (–10).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 120 and (b) 12', true],
                    ['(a) –120 and (b) 12', false],
                    ['(a) 120 and (b) –12', false],
                    ['(a) –120 and (b) –12', false],
                ],
                'solution' => "Step 1: (a) 15 × ((–4) × (–2)) = 15 × 8 = 120.\nStep 2: (b) (–120) ÷ (–10) = 12.\nAnswer: (a) 120 and (b) 12",
            ],
            [
                'name' => '[Board S4] Q23. Using the token model, explain why (–3) × (–2) = +6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Start with an empty bag; place 2 zero pairs 3 times and remove 2 red (–) tokens each time, leaving 6 green (+) tokens = +6', true],
                    ['Place 2 red tokens 3 times into an empty bag', false],
                    ['Remove 3 green tokens 2 times without zero pairs', false],
                    ['Place 6 red tokens into the bag', false],
                ],
                'solution' => "Step 1: A negative multiplier (–3) means removing tokens 3 times.\nStep 2: Place 2 zero pairs into the bag 3 times and remove 2 red (–) tokens each time.\nStep 3: 6 green (+) tokens remain, representing +6.\nAnswer: Start with an empty bag; place 2 zero pairs 3 times and remove 2 red (–) tokens each time, leaving 6 green (+) tokens = +6",
            ],
            [
                'name' => '[Board S4] Q24. Simplify using the distributive property: (–19) × 7 + (–19) × 3',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–190', true],
                    ['190', false],
                    ['–76', false],
                    ['–133', false],
                ],
                'solution' => "Step 1: Factor out (–19): (–19) × (7 + 3).\nStep 2: (–19) × 10 = –190.\nAnswer: –190",
            ],
            [
                'name' => '[Board S4] Q25. Replace the blanks: (a) (–6) × ___ = 42 and (b) ___ ÷ (–5) = –14.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –7 and (b) 70', true],
                    ['(a) 7 and (b) –70', false],
                    ['(a) –7 and (b) –70', false],
                    ['(a) 7 and (b) 70', false],
                ],
                'solution' => "Step 1: (a) 42 ÷ (–6) = –7.\nStep 2: (b) (–14) × (–5) = 70.\nAnswer: (a) –7 and (b) 70",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S4] Q26. Evaluate using suitable grouping/distributive properties: (a) (–25) × 37 × (–4) and (b) 26 × (–48) + (–48) × (–36).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3700 and (b) 480', true],
                    ['(a) –3700 and (b) –480', false],
                    ['(a) 3700 and (b) –480', false],
                    ['(a) 370 and (b) 480', false],
                ],
                'solution' => "Step 1: (a) ((–25) × (–4)) × 37 = 100 × 37 = 3700.\nStep 2: (b) Factor out (–48): (–48) × (26 + (–36)) = (–48) × (–10) = 480.\nAnswer: (a) 3700 and (b) 480",
            ],
            [
                'name' => '[Board S4] Q27. A hot-air balloon is at a height of 240 m above the ground. It descends at 12 m/min for 15 minutes and then rises at 8 m/min for 10 minutes. Find its final height.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['140 m above ground', true],
                    ['180 m above ground', false],
                    ['100 m above ground', false],
                    ['200 m above ground', false],
                ],
                'solution' => "Step 1: Initial height = +240 m.\nStep 2: Descent = 15 × (–12) = –180 m.\nStep 3: Rise = 10 × (+8) = +80 m.\nStep 4: Final height = 240 – 180 + 80 = 140 m.\nAnswer: 140 m above ground",
            ],
            [
                'name' => '[Board S4] Q28. State the rule for finding the sign of a product of many non-zero integers, and evaluate (–1) × (–2) × (–1) × 3 × (–1) × (–4).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Even count of negative factors → positive, odd count → negative; product = –24', true],
                    ['Even count → negative, odd count → positive; product = 24', false],
                    ['Even count → positive, odd count → negative; product = 24', false],
                    ['Product is always negative if any factor is negative; product = –24', false],
                ],
                'solution' => "Step 1: Count the negative factors: if even, the product is positive; if odd, the product is negative.\nStep 2: In (–1) × (–2) × (–1) × 3 × (–1) × (–4), there are 5 negative factors (odd), so the sign is negative.\nStep 3: Magnitude = 1 × 2 × 1 × 3 × 1 × 4 = 24 ⇒ Product = –24.\nAnswer: Even count of negative factors → positive, odd count → negative; product = –24",
            ],
            [
                'name' => '[Board S4] Q29. Check whether division of integers is commutative by testing (–24) ÷ 6 and 6 ÷ (–24).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Not commutative: (–24) ÷ 6 = –4 whereas 6 ÷ (–24) = –1/4', true],
                    ['Commutative: both equal –4', false],
                    ['Not commutative: (–24) ÷ 6 = 4 whereas 6 ÷ (–24) = 1/4', false],
                    ['Commutative: both equal –1/4', false],
                ],
                'solution' => "Step 1: (–24) ÷ 6 = –4.\nStep 2: 6 ÷ (–24) = –6/24 = –1/4.\nStep 3: Since –4 ≠ –1/4, integer division is not commutative.\nAnswer: Not commutative: (–24) ÷ 6 = –4 whereas 6 ÷ (–24) = –1/4",
            ],
            [
                'name' => '[Board S4] Q30. Write 3 different integer solutions for the blank equation (□ – (□ – □)) = –1 from Figure it Out (Q16c).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['e.g., (2 – (5 – 2)) = –1, (0 – (3 – 2)) = –1, (–4 – (–1 – 2)) = –1', true],
                    ['e.g., (5 – (2 – 1)) = –1', false],
                    ['Only positive integers can satisfy (a – (b – c)) = –1', false],
                    ['(2 – (5 – 2)) equals +1, not –1', false],
                ],
                'solution' => "Step 1: Notice a – (b – c) = a – b + c = –1.\nStep 2: 2 – (5 – 2) = 2 – 3 = –1.\nStep 3: 0 – (3 – 2) = 0 – 1 = –1.\nStep 4: –4 – (–1 – 2) = –4 – (–3) = –1.\nAnswer: e.g., (2 – (5 – 2)) = –1, (0 – (3 – 2)) = –1, (–4 – (–1 – 2)) = –1",
            ],
            [
                'name' => '[Board S4] Q31. Find the values of: (a) (–36) ÷ 4 and (b) ((–36) ÷ 12) ÷ 3. Check if ((–36) ÷ 12) ÷ 3 = (–36) ÷ (12 ÷ 3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –9; (b) –1; Not equal because (–36) ÷ (12 ÷ 3) = –9 ≠ –1', true],
                    ['(a) –9; (b) –1; Equal because division is associative', false],
                    ['(a) 9; (b) 1; Not equal', false],
                    ['(a) –9; (b) –9; Equal', false],
                ],
                'solution' => "Step 1: (a) (–36) ÷ 4 = –9.\nStep 2: (b) ((–36) ÷ 12) ÷ 3 = (–3) ÷ 3 = –1.\nStep 3: Compare with (–36) ÷ (12 ÷ 3) = (–36) ÷ 4 = –9.\nStep 4: Since –1 ≠ –9, integer division is not associative.\nAnswer: (a) –9; (b) –1; Not equal because (–36) ÷ (12 ÷ 3) = –9 ≠ –1",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S4] Q32. A city’s temperature at midnight was –4°C. From midnight to 6:00 am it dropped by 2°C per hour. From 6:00 am to 12:00 noon it rose by 3°C per hour. (a) Find the temperature at 6:00 am. (b) Find the temperature at 12:00 noon.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) –16°C; (b) +2°C', true],
                    ['(a) –12°C; (b) +6°C', false],
                    ['(a) –16°C; (b) –2°C', false],
                    ['(a) –8°C; (b) +10°C', false],
                ],
                'solution' => "Step 1: Midnight temperature = –4°C.\nStep 2: (a) From midnight to 6:00 am is 6 hours. Drop = 6 × (–2) = –12°C.\nStep 3: Temperature at 6:00 am = –4 + (–12) = –16°C.\nStep 4: (b) From 6:00 am to 12:00 noon is 6 hours. Rise = 6 × (+3) = +18°C.\nStep 5: Temperature at 12:00 noon = –16 + 18 = +2°C.\nAnswer: (a) –16°C; (b) +2°C",
            ],
            [
                'name' => '[Board S4] Q33. In a class test of 30 questions, +5 marks are given for every correct answer, –2 for every incorrect answer, and 0 for unattempted questions. (a) Ramesh attempts all 30 questions and gets 22 correct. Find his score. (b) Reshma gets 18 correct and 6 incorrect, leaving 6 unattempted. Find her score.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 94 marks; (b) 78 marks', true],
                    ['(a) 110 marks; (b) 90 marks', false],
                    ['(a) 94 marks; (b) 84 marks', false],
                    ['(a) 90 marks; (b) 78 marks', false],
                ],
                'solution' => "Step 1: (a) Ramesh: 22 correct, 30 – 22 = 8 incorrect.\nStep 2: Score = 22 × 5 + 8 × (–2) = 110 – 16 = 94 marks.\nStep 3: (b) Reshma: 18 correct, 6 incorrect, 6 unattempted.\nStep 4: Score = 18 × 5 + 6 × (–2) + 6 × 0 = 90 – 12 + 0 = 78 marks.\nAnswer: (a) 94 marks; (b) 78 marks",
            ],
            [
                'name' => '[Board S4] Q34. Construct your own 4 × 4 Magic Grid of Integers using row factors [3, –5, 4, –2] and column factors [2, –3, 5, –1]. Find the product of any 4 numbers chosen one from each row and one from each column.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Constant product = (3 × –5 × 4 × –2) × (2 × –3 × 5 × –1) = 120 × 30 = 3600', true],
                    ['Constant product = 120 + 30 = 150', false],
                    ['Constant product = –3600', false],
                    ['Product depends on which diagonal is chosen', false],
                ],
                'solution' => "Step 1: Row 1: 6, –9, 15, –3; Row 2: –10, 15, –25, 5; Row 3: 8, –12, 20, –4; Row 4: –4, 6, –10, 2.\nStep 2: Choosing one entry from each row and column multiplies every row factor and every column factor once.\nStep 3: Product of row factors = 3 × (–5) × 4 × (–2) = 120.\nStep 4: Product of column factors = 2 × (–3) × 5 × (–1) = 30.\nStep 5: Constant product = 120 × 30 = 3600.\nAnswer: Constant product = (3 × –5 × 4 × –2) × (2 × –3 × 5 × –1) = 120 × 30 = 3600",
            ],
            [
                'name' => '[Board S4] Q35. Using the alien ‘pibs’ coins (+13 pibs and –9 pibs), show how to form: (a) +10, (b) –2, (c) +1, and explain why EVERY integer total is achievable.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 7(13)+9(–9)=10; (b) 4(13)+6(–9)=–2; (c) 7(13)+10(–9)=+1; also –1 = 2(13)+3(–9), so any positive or negative integer can be formed by repeating +1 or –1', true],
                    ['(a) Impossible; (b) 4(13)+6(–9)=–2; (c) 7(13)+10(–9)=+1', false],
                    ['Only multiples of 4 can be formed', false],
                    ['+1 is possible, but –1 is impossible', false],
                ],
                'solution' => "Step 1: (a) 7 × 13 + 9 × (–9) = 91 – 81 = +10.\nStep 2: (b) 4 × 13 + 6 × (–9) = 52 – 54 = –2.\nStep 3: (c) 7 × 13 + 10 × (–9) = 91 – 90 = +1.\nStep 4: Also 2 × 13 + 3 × (–9) = 26 – 27 = –1.\nStep 5: Since both +1 and –1 can be formed, any positive or negative integer can be formed by repeating the +1 or –1 combination.\nAnswer: (a) 7(13)+9(–9)=10; (b) 4(13)+6(–9)=–2; (c) 7(13)+10(–9)=+1; also –1 = 2(13)+3(–9), so any positive or negative integer can be formed by repeating +1 or –1",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S4] Q36. Case Study (Mine Elevator Log): An elevator starts at +20 m above ground and descends at 4 m/min for 25 minutes. (a) Write an integer expression for its final position. (b) How many metres below ground is it?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 20 + 25 × (–4) = –80 m; (b) 80 m below ground', true],
                    ['(a) 20 + 25 × 4 = 120 m; (b) 120 m above ground', false],
                    ['(a) 20 – 25 = –5 m; (b) 5 m below ground', false],
                    ['(a) 20 + 25 × (–4) = –100 m; (b) 100 m below ground', false],
                ],
                'solution' => "Step 1: (a) Position = 20 + 25 × (–4) = 20 – 100 = –80 m.\nStep 2: (b) The negative sign means below ground, so it is 80 m below ground.\nAnswer: (a) 20 + 25 × (–4) = –80 m; (b) 80 m below ground",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Bank Account Transactions): Meena has ₹1,500 in her account. She makes 4 withdrawals of ₹450 each (represented as –450) and deposits ₹600. (a) Write an integer expression for her final balance. (b) What is her balance?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 1500 + 4 × (–450) + 600; (b) ₹300', true],
                    ['(a) 1500 + 4 × 450 – 600; (b) ₹2,700', false],
                    ['(a) 1500 + 4 × (–450) + 600; (b) –₹300', false],
                    ['(a) 1500 – 450 + 600; (b) ₹1,650', false],
                ],
                'solution' => "Step 1: (a) Expression = 1500 + 4 × (–450) + 600.\nStep 2: (b) 1500 – 1800 + 600 = 2100 – 1800 = ₹300.\nAnswer: (a) 1500 + 4 × (–450) + 600; (b) ₹300",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Times 3 Table Patterns): In the chapter’s times 3 tables, (–1) × 3 = –3, (–2) × 3 = –6, ..., (–10) × 3 = –30 and (–1) × (–3) = 3, (–2) × (–3) = 6, ..., (–10) × (–3) = 30. (a) How does the magnitude of the product change when signs change? (b) Find (–12) × (–3) + (–12) × 3.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Magnitude does not change; (b) 0', true],
                    ['(a) Magnitude doubles; (b) 72', false],
                    ['(a) Magnitude does not change; (b) 72', false],
                    ['(a) Magnitude becomes negative; (b) –72', false],
                ],
                'solution' => "Step 1: (a) Changing the signs of the multiplier or multiplicand does not change the magnitude (absolute value) of the product.\nStep 2: (b) (–12) × (–3) + (–12) × 3 = 36 + (–36) = 0.\nAnswer: (a) Magnitude does not change; (b) 0",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Operations with Integers, Board Set-4',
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
