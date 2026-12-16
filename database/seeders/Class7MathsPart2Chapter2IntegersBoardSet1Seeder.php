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

class Class7MathsPart2Chapter2IntegersBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Find the value of 4 × (–6).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–24', true],
                    ['24', false],
                    ['–10', false],
                    ['–2', false],
                ],
                'solution' => "Step 1: Multiply the magnitudes: 4 × 6 = 24.\nStep 2: Since one integer is positive and the other is negative, the product is negative.\nAnswer: –24",
            ],
            [
                'name' => '[Board S1] Q2. Evaluate: (–5) × (–2)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['–10', false],
                    ['–7', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Multiply the magnitudes: 5 × 2 = 10.\nStep 2: When both integers are negative, their product is positive.\nAnswer: 10",
            ],
            [
                'name' => '[Board S1] Q3. What is the additive inverse of –18?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', true],
                    ['–18', false],
                    ['0', false],
                    ['1/18', false],
                ],
                'solution' => "Step 1: The additive inverse of an integer a is –a.\nStep 2: For a = –18, –(–18) = 18.\nStep 3: Check: –18 + 18 = 0.\nAnswer: 18",
            ],
            [
                'name' => '[Board S1] Q4. Evaluate: (–100) ÷ 25',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–4', true],
                    ['4', false],
                    ['–25', false],
                    ['25', false],
                ],
                'solution' => "Step 1: Divide the magnitudes: 100 ÷ 25 = 4.\nStep 2: Since the dividend is negative and divisor is positive, the quotient is negative.\nAnswer: –4",
            ],
            [
                'name' => '[Board S1] Q5. Find the value of (–46) ÷ (–23).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['–2', false],
                    ['23', false],
                    ['–23', false],
                ],
                'solution' => "Step 1: Divide the magnitudes: 46 ÷ 23 = 2.\nStep 2: Since both dividend and divisor are negative, the quotient is positive.\nAnswer: 2",
            ],
            [
                'name' => '[Board S1] Q6. A carrom coin starts at 0. The first strike moves it 5 units to the right (+5) and the second strike moves it 7 units to the left (–7). What is its final position?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–2', true],
                    ['2', false],
                    ['12', false],
                    ['–12', false],
                ],
                'solution' => "Step 1: Final position P = a + b.\nStep 2: P = 5 + (–7) = –2 (2 units to the left of 0).\nAnswer: –2",
            ],
            [
                'name' => '[Board S1] Q7. What is the value of (–1) × a for any integer a?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–a', true],
                    ['a', false],
                    ['0', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Multiplying any integer a by –1 gives its additive inverse, –a.\nAnswer: –a",
            ],
            [
                'name' => '[Board S1] Q8. Replace the blank with an integer: (–3) × ___ = 27',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–9', true],
                    ['9', false],
                    ['–24', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Rewrite as division: 27 ÷ (–3).\nStep 2: 27 ÷ 3 = 9, and since signs are opposite, the answer is –9.\nStep 3: Check: (–3) × (–9) = 27.\nAnswer: –9",
            ],
            [
                'name' => '[Board S1] Q9. Which ancient Indian mathematician stated explicit rules for multiplying and dividing positive (dhana) and negative (ṛṇa) numbers in Brāhmasphuṭasiddhānta (628 CE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta', true],
                    ['Bhāskara I', false],
                    ['Baudhāyana', false],
                    ['Umasvati', false],
                ],
                'solution' => "Step 1: Brahmagupta formulated the rules for fortune (dhana) and debt (ṛṇa) in Brāhmasphuṭasiddhānta (628 CE, verses 18.30–32).\nAnswer: Brahmagupta",
            ],
            [
                'name' => '[Board S1] Q10. If –1 is multiplied by itself 5 times, the product is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–1', true],
                    ['1', false],
                    ['–5', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Multiplying –1 an odd number of times (5 times) gives a negative product.\nStep 2: The magnitude is 1, so the product is –1.\nAnswer: –1",
            ],
            [
                'name' => '[Board S1] Q11. Evaluate: (–2) × (–1) × (–5) × (–3)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['–30', false],
                    ['11', false],
                    ['–11', false],
                ],
                'solution' => "Step 1: Multiply magnitudes: 2 × 1 × 5 × 3 = 30.\nStep 2: There are 4 negative integers (an even count), so the product is positive: 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S1] Q12. Find the value of 14 × (–15).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–210', true],
                    ['210', false],
                    ['–190', false],
                    ['–1', false],
                ],
                'solution' => "Step 1: Multiply magnitudes: 14 × 15 = 210.\nStep 2: Since one factor is positive and one is negative, the product is –210.\nAnswer: –210",
            ],
            [
                'name' => '[Board S1] Q13. Which property is shown by 5 × (4 + (–2)) = 5 × 4 + 5 × (–2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Distributive property', true],
                    ['Commutative property', false],
                    ['Associative property', false],
                    ['Closure property', false],
                ],
                'solution' => "Step 1: Multiplication distributes over addition: a × (b + c) = (a × b) + (a × c).\nAnswer: Distributive property",
            ],
            [
                'name' => '[Board S1] Q14. In the token model, 1 green (+) token and 1 red (–) token together form:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A zero pair (value 0)', true],
                    ['+2', false],
                    ['–2', false],
                    ['+1', false],
                ],
                'solution' => "Step 1: +1 and –1 cancel each other out because 1 + (–1) = 0, forming a zero pair.\nAnswer: A zero pair (value 0)",
            ],
            [
                'name' => '[Board S1] Q15. If 123 × 456 = 56088, what is the value of (–123) × (–456)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['56088', true],
                    ['–56088', false],
                    ['5608.8', false],
                    ['–5608.8', false],
                ],
                'solution' => "Step 1: The product of two negative integers is positive.\nStep 2: Since 123 × 456 = 56088, (–123) × (–456) = 56088.\nAnswer: 56088",
            ],
            [
                'name' => '[Board S1] Q16. Replace the blank: ___ ÷ 12 = –11',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–132', true],
                    ['132', false],
                    ['–1', false],
                    ['–23', false],
                ],
                'solution' => "Step 1: Multiply quotient by divisor: (–11) × 12 = –132.\nStep 2: Check: (–132) ÷ 12 = –11.\nAnswer: –132",
            ],
            [
                'name' => '[Board S1] Q17. Find the integer whose product with (–1) is 27.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–27', true],
                    ['27', false],
                    ['–1', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Let the integer be x. Then x × (–1) = 27.\nStep 2: x = 27 ÷ (–1) = –27.\nAnswer: –27",
            ],
            [
                'name' => '[Board S1] Q18. Write an expression for the temperature after 4 hours if the current temperature is 8°C and it drops by 5°C each hour.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 + 4 × (–5) = –12°C', true],
                    ['8 + 4 × 5 = 28°C', false],
                    ['8 – 5 = 3°C', false],
                    ['4 × (–5) = –20°C', false],
                ],
                'solution' => "Step 1: Starting temperature = 8°C.\nStep 2: Drop over 4 hours = 4 × (–5) = –20°C.\nStep 3: Final temperature = 8 + 4 × (–5) = 8 – 20 = –12°C.\nAnswer: 8 + 4 × (–5) = –12°C",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): (–4) × (–2) = +8. Reason (R): In the token model, removing 2 red tokens from 2 zero pairs 4 times leaves 8 green (+) tokens in the bag.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Assertion (A): (–4) × (–2) = 8, which is true.\nStep 2: Check Reason (R): A negative multiplier (–4) means removing 2 negative (red) tokens 4 times using zero pairs, leaving 8 positive (green) tokens.\nStep 3: R accurately explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): Integer multiplication is not commutative. Reason (R): For any integers a and b, a × b = b × a.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): Integer multiplication satisfies a × b = b × a for all integers a and b, so R is true.\nStep 2: Therefore, integer multiplication IS commutative, making A false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S1] Q21. Find two integers whose: (a) Sum = 27 and Difference = 9; (b) Sum = –7 and Difference = –1.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 18 and 9; (b) –4 and –3', true],
                    ['(a) 19 and 8; (b) –3 and –4', false],
                    ['(a) 18 and 9; (b) –5 and –2', false],
                    ['(a) 16 and 11; (b) –4 and –3', false],
                ],
                'solution' => "Step 1: (a) Check 18 and 9: 18 + 9 = 27 and 18 – 9 = 9.\nStep 2: (b) Check –4 and –3: (–4) + (–3) = –7 and (–4) – (–3) = –4 + 3 = –1.\nAnswer: (a) 18 and 9; (b) –4 and –3",
            ],
            [
                'name' => '[Board S1] Q22. A carrom coin starts at 0. If the first movement is –4 and the final position is 5, what is the second movement?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['+9 (9 units to the right)', true],
                    ['+1', false],
                    ['–9', false],
                    ['–1', false],
                ],
                'solution' => "Step 1: Use P = a + b, where a = –4 and P = 5.\nStep 2: 5 = –4 + b ⇒ b = 5 – (–4) = 5 + 4 = 9.\nAnswer: +9 (9 units to the right)",
            ],
            [
                'name' => '[Board S1] Q23. Find the values of: (a) (–5) × (18 + (–3)) and (b) (–7) × 4 × (–1).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –75 and (b) 28', true],
                    ['(a) –105 and (b) –28', false],
                    ['(a) 75 and (b) 28', false],
                    ['(a) –75 and (b) –28', false],
                ],
                'solution' => "Step 1: (a) First simplify inside brackets: 18 + (–3) = 15. Then (–5) × 15 = –75.\nStep 2: (b) (–7) × 4 = –28, then (–28) × (–1) = 28.\nAnswer: (a) –75 and (b) 28",
            ],
            [
                'name' => '[Board S1] Q24. If 47 – 56 + 14 – 8 + 2 – 8 + 5 = –4, find the value of –47 + 56 – 14 + 8 – 2 + 8 – 5 without calculating the full expression.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4', true],
                    ['–4', false],
                    ['0', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Notice that every term in the second expression is the additive inverse (opposite sign) of the corresponding term in the first expression.\nStep 2: Thus, the second expression equals –1 × (first expression) = –1 × (–4) = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q25. Find 3 consecutive integers with a product of: (a) –6 and (b) 120.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –3, –2, –1; (b) 4, 5, 6', true],
                    ['(a) –1, 0, 1; (b) 4, 5, 6', false],
                    ['(a) 1, 2, 3; (b) 3, 4, 10', false],
                    ['(a) –3, –2, –1; (b) –6, –5, –4', false],
                ],
                'solution' => "Step 1: (a) Check (–3) × (–2) × (–1) = 6 × (–1) = –6.\nStep 2: (b) Check 4 × 5 × 6 = 20 × 6 = 120.\nAnswer: (a) –3, –2, –1; (b) 4, 5, 6",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S1] Q26. A freezing process requires that the room temperature be lowered from 32°C at the rate of 5°C every hour. What will be the room temperature 10 hours after the process begins?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–18°C', true],
                    ['18°C', false],
                    ['–50°C', false],
                    ['–22°C', false],
                ],
                'solution' => "Step 1: Initial temperature = 32°C.\nStep 2: Change in temperature per hour = –5°C.\nStep 3: Total change in 10 hours = 10 × (–5) = –50°C.\nStep 4: Temperature after 10 hours = 32 + (–50) = –18°C.\nAnswer: –18°C",
            ],
            [
                'name' => '[Board S1] Q27. Multiple strikes move a carrom coin from 0 in the order 1, –2, 3, –4, 5, –6, 7, –8, 9, –10. What is the final position of the coin?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['–5', true],
                    ['5', false],
                    ['–10', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Sum all movements: 1 + (–2) + 3 + (–4) + 5 + (–6) + 7 + (–8) + 9 + (–10).\nStep 2: Group into 5 pairs: (1 – 2) + (3 – 4) + (5 – 6) + (7 – 8) + (9 – 10).\nStep 3: Each pair equals –1, so 5 × (–1) = –5.\nAnswer: –5",
            ],
            [
                'name' => '[Board S1] Q28. Verify the distributive property for (–2) × (4 + (–3)) = (–2) × 4 + (–2) × (–3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both LHS and RHS equal –2', true],
                    ['LHS = –2 and RHS = 2', false],
                    ['Both LHS and RHS equal 2', false],
                    ['Both LHS and RHS equal –14', false],
                ],
                'solution' => "Step 1: Compute LHS: (–2) × (4 + (–3)) = (–2) × 1 = –2.\nStep 2: Compute RHS: (–2) × 4 + (–2) × (–3) = –8 + 6 = –2.\nStep 3: Since LHS = RHS = –2, the distributive property holds.\nAnswer: Both LHS and RHS equal –2",
            ],
            [
                'name' => '[Board S1] Q29. Evaluate: (a) (32 × (–18)) ÷ (–36) and (b) (280 × (–7)) ÷ ((–8) × (–35)).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 16 and (b) –7', true],
                    ['(a) –16 and (b) 7', false],
                    ['(a) 16 and (b) 7', false],
                    ['(a) 8 and (b) –7', false],
                ],
                'solution' => "Step 1: (a) 32 × (–18) = –576; (–576) ÷ (–36) = 16 (or cancel –18/–36 = 1/2, 32 ÷ 2 = 16).\nStep 2: (b) Numerator = 280 × (–7) = –1960; Denominator = (–8) × (–35) = 280.\nStep 3: (–1960) ÷ 280 = –7.\nAnswer: (a) 16 and (b) –7",
            ],
            [
                'name' => '[Board S1] Q30. Given that (–548) × 972 = –532656, find using properties (without full multiplication): (a) (–547) × 972 and (b) (–548) × 971.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –531684 and (b) –532108', true],
                    ['(a) –533628 and (b) –533204', false],
                    ['(a) –531684 and (b) –533204', false],
                    ['(a) 531684 and (b) 532108', false],
                ],
                'solution' => "Step 1: (a) (–547) × 972 = (–548 + 1) × 972 = (–548) × 972 + 972 = –532656 + 972 = –531684.\nStep 2: (b) (–548) × 971 = (–548) × (972 – 1) = (–548) × 972 – (–548) = –532656 + 548 = –532108.\nAnswer: (a) –531684 and (b) –532108",
            ],
            [
                'name' => '[Board S1] Q31. Arrange the following expressions in increasing order: (a) (–348) + (–1064), (b) (–348) – (–1064), (c) 348 – (–1064), (d) (–348) × (–1064), (e) 348 × (–1064), (f) 348 × 964.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(e) < (a) < (b) < (c) < (f) < (d)', true],
                    ['(a) < (e) < (b) < (c) < (f) < (d)', false],
                    ['(e) < (a) < (c) < (b) < (d) < (f)', false],
                    ['(d) < (f) < (c) < (b) < (a) < (e)', false],
                ],
                'solution' => "Step 1: Compute/estimate each: (e) = –370272, (a) = –1412, (b) = 716, (c) = 1412, (f) = 335472, (d) = 370272.\nStep 2: Order from smallest to largest: –370272 < –1412 < 716 < 1412 < 335472 < 370272.\nStep 3: That is (e) < (a) < (b) < (c) < (f) < (d).\nAnswer: (e) < (a) < (b) < (c) < (f) < (d)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S1] Q32. A cement company earns a profit of ₹8 per bag of white cement sold and a loss of ₹5 per bag of grey cement sold. (a) If it sells 3,000 bags of white cement and 5,000 bags of grey cement in a month, what is its profit or loss? (b) If 6,400 bags of grey cement are sold, how many bags of white cement must it sell to have neither profit nor loss?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Loss of ₹1,000; (b) 4,000 bags of white cement', true],
                    ['(a) Profit of ₹1,000; (b) 4,000 bags of white cement', false],
                    ['(a) Loss of ₹1,000; (b) 3,200 bags of white cement', false],
                    ['(a) Loss of ₹2,000; (b) 5,000 bags of white cement', false],
                ],
                'solution' => "Step 1: Represent profit per white bag as +8 and loss per grey bag as –5.\nStep 2: (a) Net = 3000 × 8 + 5000 × (–5) = 24000 – 25000 = –1000, which is a loss of ₹1,000.\nStep 3: (b) Loss from 6,400 grey bags = 6400 × (–5) = –32,000.\nStep 4: To break even (0 net), white cement profit must be +32,000.\nStep 5: Number of white bags = 32000 ÷ 8 = 4,000 bags.\nAnswer: (a) Loss of ₹1,000; (b) 4,000 bags of white cement",
            ],
            [
                'name' => '[Board S1] Q33. In a test, (+4) marks are given for every correct answer and (–2) marks for every incorrect answer. (a) Anita answered all questions and scored 40 marks with 15 correct answers. How many were incorrect, and how many questions were in the test? (b) Anil scored (–10) marks with 5 correct answers. How many were incorrect?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 10 incorrect, 25 total questions; (b) 15 incorrect', true],
                    ['(a) 10 incorrect, 20 total questions; (b) 10 incorrect', false],
                    ['(a) 15 incorrect, 30 total questions; (b) 15 incorrect', false],
                    ['(a) 5 incorrect, 20 total questions; (b) 12 incorrect', false],
                ],
                'solution' => "Step 1: (a) Marks from 15 correct answers = 15 × 4 = 60.\nStep 2: Marks from incorrect answers = 40 – 60 = –20.\nStep 3: Number of incorrect answers = (–20) ÷ (–2) = 10. Total questions = 15 + 10 = 25.\nStep 4: (b) Anil's marks from 5 correct answers = 5 × 4 = 20.\nStep 5: Marks from incorrect answers = –10 – 20 = –30 ⇒ Incorrect answers = (–30) ÷ (–2) = 15.\nAnswer: (a) 10 incorrect, 25 total questions; (b) 15 incorrect",
            ],
            [
                'name' => '[Board S1] Q34. In a mining shaft, an elevator moves at 3 m/min. Positions above ground are positive and below ground are negative. (a) Starting from ground level (0), what is its position after 1 hour if it descends? (b) If it starts from 15 m above ground and descends for 45 minutes, what is its final position?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) –180 m (180 m below ground); (b) –120 m (120 m below ground)', true],
                    ['(a) –180 m; (b) –135 m', false],
                    ['(a) –120 m; (b) –180 m', false],
                    ['(a) 180 m; (b) –120 m', false],
                ],
                'solution' => "Step 1: (a) Speed descending = –3 m/min. In 1 hour (60 min), position = 0 + 60 × (–3) = –180 m.\nStep 2: (b) Starting position = +15 m. Distance descended in 45 min = 45 × (–3) = –135 m.\nStep 3: Final position = 15 + (–135) = –120 m (120 m below ground).\nAnswer: (a) –180 m (180 m below ground); (b) –120 m (120 m below ground)",
            ],
            [
                'name' => '[Board S1] Q35. An alien society uses ‘pibs’ with only +13 pibs and –9 pibs coins. (a) Show how to make +85 pibs. (b) Show how to make +1 pib. (c) Is it possible to buy an item costing +1568 pibs?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 10 × (+13) + 5 × (–9) = 85; (b) 7 × (+13) + 10 × (–9) = 1; (c) Yes, since +1 can be made, 1568 × (+1) is possible', true],
                    ['(a) 7 × (+13) + 1 × (–9) = 85; (b) Impossible; (c) No', false],
                    ['(a) 10 × (+13) + 5 × (–9) = 85; (b) 2 × (+13) + 3 × (–9) = 1; (c) No', false],
                    ['(a) 8 × (+13) + 2 × (–9) = 85; (b) 7 × (+13) + 10 × (–9) = 1; (c) Yes', false],
                ],
                'solution' => "Step 1: (a) 10 × 13 + 5 × (–9) = 130 – 45 = +85 pibs.\nStep 2: (b) 7 × 13 + 10 × (–9) = 91 – 90 = +1 pib.\nStep 3: (c) Since we can form +1 pib using 7 coins of +13 and 10 coins of –9, repeating that combination 1568 times gives +1568 pibs. Hence yes!\nAnswer: (a) 10 × (+13) + 5 × (–9) = 85; (b) 7 × (+13) + 10 × (–9) = 1; (c) Yes, since +1 can be made, 1568 × (+1) is possible",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S1] Q36. Case Study (Competitive Exam Scoring): An exam has 50 MCQs with +5 marks for each correct answer and –2 marks for each wrong answer. Mala gets 30 correct and 20 wrong answers. (a) Find Mala’s total score. (b) What are the maximum and minimum possible marks in this exam?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 110 marks; (b) Max = 250, Min = –100', true],
                    ['(a) 150 marks; (b) Max = 250, Min = 0', false],
                    ['(a) 110 marks; (b) Max = 200, Min = –100', false],
                    ['(a) 130 marks; (b) Max = 250, Min = –50', false],
                ],
                'solution' => "Step 1: (a) Mala's score = 30 × 5 + 20 × (–2) = 150 – 40 = 110 marks.\nStep 2: (b) Maximum marks (all 50 correct) = 50 × 5 = 250.\nStep 3: Minimum marks (all 50 wrong) = 50 × (–2) = –100.\nAnswer: (a) 110 marks; (b) Max = 250, Min = –100",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Pattern Machines): Machine 1 takes (a, b, c) and outputs a + b – c. For (–10, –12, –9), what is Machine 1’s output? Machine 2 takes (4, 8, –3) → –29; (6, –11, 12) → 54; (5, 3, 7) → –22. What is Machine 2’s rule?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Machine 1 output = –13; Machine 2 rule = –(a × b) – c', true],
                    ['Machine 1 output = –31; Machine 2 rule = a × b – c', false],
                    ['Machine 1 output = –13; Machine 2 rule = a + b × c', false],
                    ['Machine 1 output = 13; Machine 2 rule = –(a × b) + c', false],
                ],
                'solution' => "Step 1: For Machine 1: (–10) + (–12) – (–9) = –22 + 9 = –13.\nStep 2: Check Machine 2 with –(a × b) – c: –(4 × 8) – (–3) = –32 + 3 = –29; –(6 × (–11)) – 12 = 66 – 12 = 54; –(5 × 3) – 7 = –15 – 7 = –22.\nAnswer: Machine 1 output = –13; Machine 2 rule = –(a × b) – c",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Magic Grid of Integers): In the 4 × 4 Magic Grid (Round 4 circles –6, 14, 18, and 20, one from each row and column), find the product of the circled numbers. Why does every valid selection of 4 numbers (one per row and column) give the exact same product?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Product = –30,240; because the grid is a multiplication table of row factors [2, –7, 3, 5] and column factors [4, –2, 6, –3]', true],
                    ['Product = 30,240; because all numbers are positive', false],
                    ['Product = –3,024; because row sums are equal', false],
                    ['Product changes every time depending on which 4 numbers are circled', false],
                ],
                'solution' => "Step 1: Multiply the circled numbers: (–6) × 14 × 18 × 20 = –84 × 360 = –30,240.\nStep 2: Each cell is the product of a row factor (2, –7, 3, 5) and a column factor (4, –2, 6, –3).\nStep 3: Picking one cell per row and one per column always multiplies all 4 row factors and all 4 column factors once each: (2 × –7 × 3 × 5) × (4 × –2 × 6 × –3) = (–210) × 144 = –30,240.\nAnswer: Product = –30,240; because the grid is a multiplication table of row factors [2, –7, 3, 5] and column factors [4, –2, 6, –3]",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Operations with Integers, Board Set-1',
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
