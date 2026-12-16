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

class Class7MathsPart2Chapter4DecimalsBoardSet2Seeder extends Seeder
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
            ['name' => 'Part II - Chapter 4: Another Peek Beyond the Point', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. Express 847/10000 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0847', true],
                    ['0.847', false],
                    ['0.00847', false],
                    ['8.47', false],
                ],
                'solution' => "Step 1: 10000 has 4 zeroes, so move the decimal point 4 places left from 847.\nStep 2: 847 ÷ 10000 = 0.0847.\nAnswer: 0.0847",
            ],
            [
                'name' => '[Board S2] Q2. Find the value of 5.8 × 1.24.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7.192', true],
                    ['71.92', false],
                    ['0.7192', false],
                    ['719.2', false],
                ],
                'solution' => "Step 1: 58 × 124 = 7192.\nStep 2: 1 + 2 = 3 decimal places ⇒ 7.192.\nAnswer: 7.192",
            ],
            [
                'name' => '[Board S2] Q3. Evaluate: 5.7 × 13.35',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['76.095', true],
                    ['760.95', false],
                    ['7.6095', false],
                    ['75.095', false],
                ],
                'solution' => "Step 1: 57 × 1335 = 76095.\nStep 2: 1 + 2 = 3 decimal places ⇒ 76.095.\nAnswer: 76.095",
            ],
            [
                'name' => '[Board S2] Q4. Evaluate: 12 ÷ 1000',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.012', true],
                    ['0.12', false],
                    ['1.2', false],
                    ['0.0012', false],
                ],
                'solution' => "Step 1: 1000 has 3 zeroes, so move the decimal point 3 places left: 0.012.\nAnswer: 0.012",
            ],
            [
                'name' => '[Board S2] Q5. Find the value of 3567 ÷ 8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['445.875', true],
                    ['4458.75', false],
                    ['44.5875', false],
                    ['445.75', false],
                ],
                'solution' => "Step 1: 3567 ÷ 8 = 445 with remainder 7.\nStep 2: 7 ÷ 8 = 0.875, so 445.875.\nAnswer: 445.875",
            ],
            [
                'name' => '[Board S2] Q6. Given 18 × 12 = 216, what is 0.18 × 0.12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0216', true],
                    ['0.216', false],
                    ['2.16', false],
                    ['0.00216', false],
                ],
                'solution' => "Step 1: Total decimal places = 2 + 2 = 4.\nStep 2: Place the decimal point 4 digits from the right in 216: 0.0216.\nAnswer: 0.0216",
            ],
            [
                'name' => '[Board S2] Q7. Evaluate: 132.0 ÷ 4 and 0.132 ÷ 4',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['33 and 0.033', true],
                    ['33 and 0.33', false],
                    ['3.3 and 0.033', false],
                    ['33 and 0.0033', false],
                ],
                'solution' => "Step 1: 132 ÷ 4 = 33.\nStep 2: 0.132 ÷ 4 = 33 ÷ 1000 = 0.033.\nAnswer: 33 and 0.033",
            ],
            [
                'name' => '[Board S2] Q8. What is 9.02 m in millimetres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9020 mm', true],
                    ['902 mm', false],
                    ['90.2 mm', false],
                    ['90200 mm', false],
                ],
                'solution' => "Step 1: 1 m = 100 cm = 1000 mm.\nStep 2: 9.02 × 1000 = 9020 mm.\nAnswer: 9020 mm",
            ],
            [
                'name' => '[Board S2] Q9. What is 125.5 ml in litres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.1255 l', true],
                    ['1.255 l', false],
                    ['12.55 l', false],
                    ['0.01255 l', false],
                ],
                'solution' => "Step 1: 1 l = 1000 ml, so divide by 1000.\nStep 2: 125.5 ÷ 1000 = 0.1255 l.\nAnswer: 0.1255 l",
            ],
            [
                'name' => '[Board S2] Q10. Evaluate: 10 ÷ 3 in decimal form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.333... (non-terminating repeating)', true],
                    ['3.33 (exact)', false],
                    ['3.3', false],
                    ['0.333...', false],
                ],
                'solution' => "Step 1: Each step of dividing by 3 leaves a remainder of 1, so the quotient repeats endlessly: 3.333...\nAnswer: 3.333... (non-terminating repeating)",
            ],
            [
                'name' => '[Board S2] Q11. Express 5/8 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.625', true],
                    ['0.65', false],
                    ['0.58', false],
                    ['0.125', false],
                ],
                'solution' => "Step 1: 5/8 = (5 × 125)/(8 × 125) = 625/1000 = 0.625.\nAnswer: 0.625",
            ],
            [
                'name' => '[Board S2] Q12. Find the value of 13.5 ÷ 15.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.9', true],
                    ['9', false],
                    ['0.09', false],
                    ['1.9', false],
                ],
                'solution' => "Step 1: 135 ÷ 15 = 9.\nStep 2: Since 13.5 has 1 decimal place, 13.5 ÷ 15 = 0.9.\nAnswer: 0.9",
            ],
            [
                'name' => '[Board S2] Q13. Which of the following equals 25 ÷ 0.01?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 × 100 (= 2500)', true],
                    ['25 × 10 (= 250)', false],
                    ['25 ÷ 100 (= 0.25)', false],
                    ['25 × 0.01 (= 0.25)', false],
                ],
                'solution' => "Step 1: 0.01 = 1/100, so dividing by 0.01 is multiplying by 100: 25 × 100 = 2500.\nAnswer: 25 × 100 (= 2500)",
            ],
            [
                'name' => '[Board S2] Q14. Evaluate: 1/(5 × 5 × 5 × 5 × 5)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.00032', true],
                    ['0.0016', false],
                    ['0.0032', false],
                    ['0.00016', false],
                ],
                'solution' => "Step 1: 1/(5⁵) = 1/3125 = (1 × 2⁵)/(5⁵ × 2⁵) = 32/100000 = 0.00032.\nAnswer: 0.00032",
            ],
            [
                'name' => '[Board S2] Q15. If 0.75 × 5 = 3.75, how does the product compare with 0.75 and 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greater than 0.75 and less than 5', true],
                    ['Greater than both 0.75 and 5', false],
                    ['Less than both 0.75 and 5', false],
                    ['Equal to 5', false],
                ],
                'solution' => "Step 1: 0.75 < 3.75 < 5, so when one factor is in (0, 1) and the other is > 1, the product lies between them.\nAnswer: Greater than 0.75 and less than 5",
            ],
            [
                'name' => '[Board S2] Q16. A 4 m long wooden block is cut into 5 equal pieces. What is the length of each piece?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.8 m', true],
                    ['1.25 m', false],
                    ['0.4 m', false],
                    ['0.5 m', false],
                ],
                'solution' => "Step 1: 4 ÷ 5 = 8/10 = 0.8 m.\nAnswer: 0.8 m",
            ],
            [
                'name' => '[Board S2] Q17. Evaluate: 75.6 ÷ 360 (given 756 ÷ 36 = 21).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.21', true],
                    ['2.1', false],
                    ['21', false],
                    ['0.021', false],
                ],
                'solution' => "Step 1: 75.6 ÷ 360 = 756 ÷ 3600 = (756 ÷ 36) ÷ 100 = 21 ÷ 100 = 0.21.\nAnswer: 0.21",
            ],
            [
                'name' => '[Board S2] Q18. What is the perimeter of a regular 12-sided polygon if each side is 17.4 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['208.8 cm', true],
                    ['20.88 cm', false],
                    ['174.0 cm', false],
                    ['204.8 cm', false],
                ],
                'solution' => "Step 1: Perimeter = 12 × 17.4 = 208.8 cm.\nAnswer: 208.8 cm",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 56.50 × 2.250 = 56.5 × 2.25. Reason (R): Trailing zeroes after the decimal point do not change the value of a decimal number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: 56.50 = 56.5 and 2.250 = 2.25, so their products are identical (127.125). Both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): 10/3 can be written as an equivalent fraction with denominator 100. Reason (R): Only denominators whose prime factors are 2s and/or 5s can be converted into powers of 10.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: 3 does not divide 10, 100, 1000, ... so A is false.\nStep 2: R accurately explains why 10/3 cannot have a power-of-10 denominator, so R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S2] Q21. Write 23/1000 and 173/100 as sums of tenths, hundredths, thousandths, and as decimals.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['23/1000 = 0.02 + 0.003 = 0.023; 173/100 = 1 + 0.7 + 0.03 = 1.73', true],
                    ['23/1000 = 0.2 + 0.03 = 0.23; 173/100 = 1.73', false],
                    ['23/1000 = 0.023; 173/100 = 0.173', false],
                    ['23/1000 = 0.0023; 173/100 = 17.3', false],
                ],
                'solution' => "Step 1: 23/1000 = 20/1000 + 3/1000 = 2/100 + 3/1000 = 0.02 + 0.003 = 0.023.\nStep 2: 173/100 = 100/100 + 70/100 + 3/100 = 1 + 7/10 + 3/100 = 1 + 0.7 + 0.03 = 1.73.\nAnswer: 23/1000 = 0.02 + 0.003 = 0.023; 173/100 = 1 + 0.7 + 0.03 = 1.73",
            ],
            [
                'name' => '[Board S2] Q22. Find the products: (a) 4.23 × 3.7 and (b) 1.64 × 6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 15.651 and (b) 9.84', true],
                    ['(a) 156.51 and (b) 9.84', false],
                    ['(a) 15.651 and (b) 98.4', false],
                    ['(a) 1.5651 and (b) 0.984', false],
                ],
                'solution' => "Step 1: (a) 423 × 37 = 15651; with 2 + 1 = 3 decimal places ⇒ 15.651.\nStep 2: (b) 164 × 6 = 984; with 2 decimal places ⇒ 9.84.\nAnswer: (a) 15.651 and (b) 9.84",
            ],
            [
                'name' => '[Board S2] Q23. Find the quotient by converting the denominator into 10, 100, or 1000: (a) 18/5 and (b) 415/4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3.6 and (b) 103.75', true],
                    ['(a) 3.6 and (b) 103.25', false],
                    ['(a) 1.8 and (b) 103.75', false],
                    ['(a) 3.2 and (b) 104.75', false],
                ],
                'solution' => "Step 1: (a) (18 × 2)/(5 × 2) = 36/10 = 3.6.\nStep 2: (b) (415 × 25)/(4 × 25) = 10375/100 = 103.75.\nAnswer: (a) 3.6 and (b) 103.75",
            ],
            [
                'name' => '[Board S2] Q24. Fill in the blanks: (a) 25 ÷ ___ = 0.025 and (b) 25 ÷ ___ = 250.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1000 and (b) 0.1', true],
                    ['(a) 100 and (b) 0.1', false],
                    ['(a) 1000 and (b) 10', false],
                    ['(a) 100 and (b) 0.01', false],
                ],
                'solution' => "Step 1: (a) Moving the decimal point 3 places left from 25 gives 0.025, so divide by 1000.\nStep 2: (b) 25 ÷ 0.1 = 25 × 10 = 250.\nAnswer: (a) 1000 and (b) 0.1",
            ],
            [
                'name' => '[Board S2] Q25. Write the decimal numbers at the arrow marks on the number lines (p.27): (a) 6th division between 3.1 and 3.2 (divided into 10 parts); (b) 6th division between 2.15 and 2.17 (divided into 10 parts).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3.16 and (b) 2.162', true],
                    ['(a) 3.15 and (b) 2.16', false],
                    ['(a) 3.16 and (b) 2.165', false],
                    ['(a) 3.6 and (b) 2.162', false],
                ],
                'solution' => "Step 1: (a) Interval 3.2 – 3.1 = 0.1; each tick = 0.01. 6th tick = 3.1 + 0.06 = 3.16.\nStep 2: (b) Interval 2.17 – 2.15 = 0.02; each tick = 0.002. 6th tick = 2.15 + 6 × 0.002 = 2.162.\nAnswer: (a) 3.16 and (b) 2.162",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S2] Q26. Neenu has 29 m of ribbon. (a) If she shares it equally with Anu (2 girls), how much does each get? (b) If she shares it among 4 friends, how much does each get?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 14.5 m and (b) 7.25 m', true],
                    ['(a) 14.5 m and (b) 7.5 m', false],
                    ['(a) 14.2 m and (b) 7.25 m', false],
                    ['(a) 15.5 m and (b) 7.75 m', false],
                ],
                'solution' => "Step 1: (a) 29 ÷ 2 = 14 + 1/2 = 14 + 5/10 = 14.5 m.\nStep 2: (b) 29 ÷ 4 = (29 × 25)/(4 × 25) = 725/100 = 7.25 m.\nAnswer: (a) 14.5 m and (b) 7.25 m",
            ],
            [
                'name' => '[Board S2] Q27. A shopkeeper has 9.5 kg of sugar and packs it equally into 4 bags. Find the weight of each bag using long division.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2.375 kg', true],
                    ['2.35 kg', false],
                    ['2.325 kg', false],
                    ['2.275 kg', false],
                ],
                'solution' => "Step 1: 9 Ones ÷ 4 = 2 Ones (1 One remains → 15 Tenths).\nStep 2: Place decimal point: 15 Tenths ÷ 4 = 3 Tenths (3 Tenths remain → 30 Hundredths).\nStep 3: 30 Hundredths ÷ 4 = 7 Hundredths (20 Thousandths ÷ 4 = 5 Thousandths).\nStep 4: Weight per bag = 2.375 kg.\nAnswer: 2.375 kg",
            ],
            [
                'name' => '[Board S2] Q28. Divide 12.6 by 8, 1.26 by 8, and 0.126 by 8.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1.575, 0.1575, and 0.01575', true],
                    ['1.575, 0.1575, and 0.1575', false],
                    ['15.75, 1.575, and 0.1575', false],
                    ['1.525, 0.1525, and 0.01525', false],
                ],
                'solution' => "Step 1: 126 ÷ 8 = 15.75.\nStep 2: 12.6 ÷ 8 = 1.575; 1.26 ÷ 8 = 0.1575; 0.126 ÷ 8 = 0.01575.\nAnswer: 1.575, 0.1575, and 0.01575",
            ],
            [
                'name' => '[Board S2] Q29. Convert and fill: (a) 35 cm = ___ m; (b) 14.5 cm = ___ mm; (c) 125.5 ml = ___ l.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 0.35 m, (b) 145 mm, (c) 0.1255 l', true],
                    ['(a) 3.5 m, (b) 145 mm, (c) 0.1255 l', false],
                    ['(a) 0.35 m, (b) 1.45 mm, (c) 1.255 l', false],
                    ['(a) 0.035 m, (b) 145 mm, (c) 0.1255 l', false],
                ],
                'solution' => "Step 1: (a) 35 ÷ 100 = 0.35 m.\nStep 2: (b) 14.5 × 10 = 145 mm.\nStep 3: (c) 125.5 ÷ 1000 = 0.1255 l.\nAnswer: (a) 0.35 m, (b) 145 mm, (c) 0.1255 l",
            ],
            [
                'name' => '[Board S2] Q30. Find the quotients of: (a) 10 ÷ 9 and (b) 100 ÷ 11 in decimal form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1.111... and (b) 9.0909...', true],
                    ['(a) 1.1 and (b) 9.1', false],
                    ['(a) 1.111... and (b) 9.999...', false],
                    ['(a) 0.999... and (b) 9.0909...', false],
                ],
                'solution' => "Step 1: (a) 10 ÷ 9 = 1 with remainder 1, repeating endlessly ⇒ 1.111...\nStep 2: (b) 100 ÷ 11 = 9 with remainder 1 → 10 Tenths ÷ 11 = 0 Tenths → 100 Hundredths ÷ 11 = 9 Hundredths, repeating ⇒ 9.0909...\nAnswer: (a) 1.111... and (b) 9.0909...",
            ],
            [
                'name' => '[Board S2] Q31. What is the price of 2.250 kg of oranges if 1 kg costs ₹56.50? Show that 56.50 × 2.250 gives the same result as 56.5 × 2.25.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹127.125; both give 127.125 because trailing zeroes after the decimal point do not change the value', true],
                    ['₹1271.25; trailing zeroes make the product 10 times larger', false],
                    ['₹12.7125; they give different products', false],
                    ['₹113.00; both give 113', false],
                ],
                'solution' => "Step 1: 565 × 225 = 127125.\nStep 2: 56.5 × 2.25 has 1 + 2 = 3 decimal places ⇒ 127.125.\nStep 3: 56.50 × 2.250 has 2 + 3 = 5 decimal places on 5650 × 2250 = 12712500 ⇒ 127.12500 = 127.125.\nAnswer: ₹127.125; both give 127.125 because trailing zeroes after the decimal point do not change the value",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S2] Q32. Using long division (place value), find 1325 ÷ 4 and verify your answer by converting 1325/4 into an equivalent fraction with denominator 100.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['331.25; verification: (1325 × 25)/(4 × 25) = 33125/100 = 331.25', true],
                    ['331.5; verification: 33150/100', false],
                    ['33.125; verification: 33125/1000', false],
                    ['331.25; verification: 1325/100', false],
                ],
                'solution' => "Step 1: 13 Hundreds ÷ 4 = 3 Hundreds (1 Hundred left → 12 Tens).\nStep 2: 12 Tens ÷ 4 = 3 Tens; 5 Ones ÷ 4 = 1 One (1 One left → 10 Tenths).\nStep 3: Place decimal point: 10 Tenths ÷ 4 = 2 Tenths (20 Hundredths ÷ 4 = 5 Hundredths) ⇒ 331.25.\nStep 4: Verify: (1325 × 25)/(4 × 25) = 33125/100 = 331.25.\nAnswer: 331.25; verification: (1325 × 25)/(4 × 25) = 33125/100 = 331.25",
            ],
            [
                'name' => '[Board S2] Q33. Multiply the magic number 142857 (from 1 ÷ 7) by 2, 3, 4, 5, and 6, and describe the pattern you observe.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['285714, 428571, 571428, 714285, 857142; the exact same digits 1, 4, 2, 8, 5, 7 appear cycled around in the same order', true],
                    ['285714, 428571, 571428, 714285, 999999; digits change completely', false],
                    ['Only ×2 and ×3 cycle the digits', false],
                    ['All products end in 7', false],
                ],
                'solution' => "Step 1: 142857 × 2 = 285714; × 3 = 428571; × 4 = 571428; × 5 = 714285; × 6 = 857142.\nStep 2: Each product contains the exact same 6 digits (1, 4, 2, 8, 5, 7) rotated cyclically.\nAnswer: 285714, 428571, 571428, 714285, 857142; the exact same digits 1, 4, 2, 8, 5, 7 appear cycled around in the same order",
            ],
            [
                'name' => '[Board S2] Q34. Complete the multiplication table for 5.7, 23.02, 0.92, and 0.306 by 10, 100, and 1000.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['5.7→(57, 570, 5700); 23.02→(230.2, 2302, 23020); 0.92→(9.2, 92, 920); 0.306→(3.06, 30.6, 306)', true],
                    ['5.7→(0.57, 0.057, 0.0057); 23.02→(2.302, 0.2302, 0.02302)', false],
                    ['0.92→(9.2, 920, 9200); 0.306→(3.06, 306, 3060)', false],
                    ['23.02→(230.2, 230.2, 23020)', false],
                ],
                'solution' => "Step 1: Multiplying by 10, 100, 1000 shifts the decimal point right by 1, 2, 3 places.\nStep 2: 5.7 → 57, 570, 5700.\nStep 3: 23.02 → 230.2, 2302, 23020.\nStep 4: 0.92 → 9.2, 92, 920.\nStep 5: 0.306 → 3.06, 30.6, 306.\nAnswer: 5.7→(57, 570, 5700); 23.02→(230.2, 2302, 23020); 0.92→(9.2, 92, 920); 0.306→(3.06, 30.6, 306)",
            ],
            [
                'name' => '[Board S2] Q35. Using the digits 2, 4, 5, 8, and 0 in □□.□ × □.□, find an arrangement that gives: (a) a product greater than 150, (b) a product nearest to 100, and (c) a product nearest to 5.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) e.g. 82.0 × 5.4 = 442.8 (> 150); (b) 20.5 × 4.8 = 98.4 (nearest to 100); (c) 45.8 × 0.2 = 9.16 (nearest to 5)', true],
                    ['All products must be less than 100', false],
                    ['No arrangement can exceed 150', false],
                    ['Product nearest to 100 is 82.0 × 5.4', false],
                ],
                'solution' => "Step 1: (a) 82.0 × 5.4 = 442.8 > 150 (or 54.0 × 2.8 = 151.2 > 150).\nStep 2: (b) Using 2, 4, 5, 8, 0 once: 20.5 × 4.8 = 98.4 (distance 1.6 from 100) or 24.5 × 4.0? (no, two 4s). Wait: 20.8 × 4.5 = 93.6; 40.8 × 2.5 = 102.0 (distance 2.0 from 100)! So 20.5 × 4.8 = 98.4 is nearest to 100.\nStep 3: (c) Minimum possible product is 45.8 × 0.2 = 9.16, which is the nearest to 5.\nAnswer: (a) e.g. 82.0 × 5.4 = 442.8 (> 150); (b) 20.5 × 4.8 = 98.4 (nearest to 100); (c) 45.8 × 0.2 = 9.16 (nearest to 5)",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S2] Q36. Case Study (Ribbon Cutting): Anuja has a 3.9 m ribbon. (a) If she cuts it into 10 equal pieces, what is the length of each piece in m? (b) If she cuts it into 100 equal pieces, what is the length of each piece in cm and mm?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 0.39 m; (b) 0.039 m = 3.9 cm = 39 mm', true],
                    ['(a) 0.39 m; (b) 0.39 cm = 3.9 mm', false],
                    ['(a) 3.9 cm; (b) 0.039 cm', false],
                    ['(a) 0.039 m; (b) 39 cm', false],
                ],
                'solution' => "Step 1: (a) 3.9 ÷ 10 = 0.39 m.\nStep 2: (b) 3.9 ÷ 100 = 0.039 m.\nStep 3: In cm: 0.039 × 100 = 3.9 cm; in mm: 3.9 × 10 = 39 mm.\nAnswer: (a) 0.39 m; (b) 0.039 m = 3.9 cm = 39 mm",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Highway Fuel Economy): A car covers 234.45 km using 12.6 litres of petrol. (a) How would you convert the divisor 12.6 into a counting number? (b) Find the distance travelled per litre (rounded to 2 decimal places).',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Multiply both dividend and divisor by 10 to get 2344.5 ÷ 126; (b) 18.61 km/litre', true],
                    ['(a) Multiply only divisor by 10; (b) 1.86 km/litre', false],
                    ['(a) Divide both by 10; (b) 18.61 km/litre', false],
                    ['(a) Multiply both by 100; (b) 186.1 km/litre', false],
                ],
                'solution' => "Step 1: (a) Multiply numerator and denominator by 10: 234.45/12.6 = 2344.5/126.\nStep 2: (b) 2344.5 ÷ 126 ≈ 18.607 km/litre ≈ 18.61 km/litre.\nAnswer: (a) Multiply both dividend and divisor by 10 to get 2344.5 ÷ 126; (b) 18.61 km/litre",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Calendar Leap Year History): Initially adding a leap day every 4 years gave 36,525 days in 100 years, whereas the Earth takes 36,524.22 days. (a) By how many days did the calendar overcompensate in 100 years? (b) How did calendar makers fix this in the 100th year?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 0.78 days; (b) They skipped the leap day in every 100th year (unless divisible by 400)', true],
                    ['(a) 1.22 days; (b) They added 2 leap days in the 100th year', false],
                    ['(a) 0.22 days; (b) They removed all leap years', false],
                    ['(a) 24.22 days; (b) They made every year 366 days', false],
                ],
                'solution' => "Step 1: (a) 36,525 – 36,524.22 = 0.78 days overcompensated.\nStep 2: (b) They decided not to add an extra day in every 100th year (except years divisible by 400).\nAnswer: (a) 0.78 days; (b) They skipped the leap day in every 100th year (unless divisible by 400)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Another Peek Beyond the Point, Board Set-2',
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
