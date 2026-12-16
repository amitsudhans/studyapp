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

class Class7MathsPart2Chapter4DecimalsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Evaluate: 0.7 × 0.08',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.056', true],
                    ['0.56', false],
                    ['5.6', false],
                    ['0.0056', false],
                ],
                'solution' => "Step 1: 7 × 8 = 56.\nStep 2: 1 + 2 = 3 decimal places ⇒ 0.056.\nAnswer: 0.056",
            ],
            [
                'name' => '[Board S4] Q2. Find the value of 36.4 ÷ 100.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.364', true],
                    ['3.64', false],
                    ['3640', false],
                    ['0.0364', false],
                ],
                'solution' => "Step 1: Dividing by 100 shifts the decimal point 2 places left: 0.364.\nAnswer: 0.364",
            ],
            [
                'name' => '[Board S4] Q3. Express 2/5 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.4', true],
                    ['0.2', false],
                    ['0.25', false],
                    ['0.5', false],
                ],
                'solution' => "Step 1: (2 × 2)/(5 × 2) = 4/10 = 0.4.\nAnswer: 0.4",
            ],
            [
                'name' => '[Board S4] Q4. Evaluate: 2.5 × 0.04',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.1', true],
                    ['1.0', false],
                    ['0.01', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 25 × 4 = 100; 1 + 2 = 3 decimal places ⇒ 0.100 = 0.1.\nAnswer: 0.1",
            ],
            [
                'name' => '[Board S4] Q5. Find the quotient: 0.48 ÷ 0.6',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.8', true],
                    ['8', false],
                    ['0.08', false],
                    ['0.288', false],
                ],
                'solution' => "Step 1: Multiply both by 10: 4.8 ÷ 6 = 0.8.\nAnswer: 0.8",
            ],
            [
                'name' => '[Board S4] Q6. What is 24.67 × 1000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24670', true],
                    ['2467', false],
                    ['246.7', false],
                    ['246700', false],
                ],
                'solution' => "Step 1: Multiplying by 1000 shifts the decimal point 3 places right: 24670.\nAnswer: 24670",
            ],
            [
                'name' => '[Board S4] Q7. Evaluate: 18.7 ÷ 1000',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0187', true],
                    ['0.187', false],
                    ['1.87', false],
                    ['0.00187', false],
                ],
                'solution' => "Step 1: Shift the decimal point 3 places left from 18.7: 0.0187.\nAnswer: 0.0187",
            ],
            [
                'name' => '[Board S4] Q8. What is 0.35 m in centimetres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35 cm', true],
                    ['3.5 cm', false],
                    ['350 cm', false],
                    ['0.0035 cm', false],
                ],
                'solution' => "Step 1: 1 m = 100 cm, so 0.35 × 100 = 35 cm.\nAnswer: 35 cm",
            ],
            [
                'name' => '[Board S4] Q9. Which of the following is equal to 7 × 0.3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21 tenths (= 2.1)', true],
                    ['21 hundredths (= 0.21)', false],
                    ['21 ones (= 21)', false],
                    ['10 tenths (= 1.0)', false],
                ],
                'solution' => "Step 1: 7 × 3 tenths = 21 tenths = 2.1.\nAnswer: 21 tenths (= 2.1)",
            ],
            [
                'name' => '[Board S4] Q10. Evaluate: 13.2 ÷ 4',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.3', true],
                    ['33', false],
                    ['0.33', false],
                    ['3.03', false],
                ],
                'solution' => "Step 1: 132 ÷ 4 = 33, so 13.2 ÷ 4 = 3.3.\nAnswer: 3.3",
            ],
            [
                'name' => '[Board S4] Q11. In the Gregorian calendar, which of the following years is NOT a leap year?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1900', true],
                    ['2000', false],
                    ['2024', false],
                    ['1600', false],
                ],
                'solution' => "Step 1: Years divisible by 100 are NOT leap years unless they are also divisible by 400.\nStep 2: 1900 is divisible by 100 but not by 400, so 1900 is not a leap year (whereas 2000 and 1600 are divisible by 400).\nAnswer: 1900",
            ],
            [
                'name' => '[Board S4] Q12. Find the value of 0.125 × 8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['0.1', false],
                    ['10', false],
                    ['0.01', false],
                ],
                'solution' => "Step 1: 125 × 8 = 1000; 3 decimal places ⇒ 1.000 = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q13. Evaluate: 4.5 ÷ 0.05',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90', true],
                    ['9', false],
                    ['0.9', false],
                    ['900', false],
                ],
                'solution' => "Step 1: Multiply both by 100: 450 ÷ 5 = 90.\nAnswer: 90",
            ],
            [
                'name' => '[Board S4] Q14. What is the product of 0.01 and 0.01?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0001', true],
                    ['0.001', false],
                    ['0.01', false],
                    ['0.1', false],
                ],
                'solution' => "Step 1: 1 × 1 = 1; 2 + 2 = 4 decimal places ⇒ 0.0001.\nAnswer: 0.0001",
            ],
            [
                'name' => '[Board S4] Q15. If 156 × 12 = 1872, what is 18.72 ÷ 15.6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.2', true],
                    ['12', false],
                    ['0.12', false],
                    ['120', false],
                ],
                'solution' => "Step 1: Since 15.6 × 1.2 = 18.72, 18.72 ÷ 15.6 = 1.2.\nAnswer: 1.2",
            ],
            [
                'name' => '[Board S4] Q16. When we regroup Ones into Tenths during long division, we must:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Place a decimal point in the quotient', true],
                    ['Add a zero to the divisor', false],
                    ['Stop the division', false],
                    ['Multiply the quotient by 10', false],
                ],
                'solution' => "Step 1: Moving from the Ones place to the Tenths place requires placing the decimal point in the quotient.\nAnswer: Place a decimal point in the quotient",
            ],
            [
                'name' => '[Board S4] Q17. Find the value of 1/(2 × 2 × 2 × 2).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0625', true],
                    ['0.125', false],
                    ['0.03125', false],
                    ['0.25', false],
                ],
                'solution' => "Step 1: 1/16 = 625/10000 = 0.0625.\nAnswer: 0.0625",
            ],
            [
                'name' => '[Board S4] Q18. What is the cost of 100 pens if 1 pen costs ₹9.50?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹950', true],
                    ['₹95', false],
                    ['₹9500', false],
                    ['₹9.50', false],
                ],
                'solution' => "Step 1: 9.50 × 100 = ₹950.\nAnswer: ₹950",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 10 ÷ 3 cannot be written as a terminating decimal. Reason (R): At every step of long division of 10 by 3, a remainder of 1 persists.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both A and R are true, and the repeating remainder 1 explains why 10 ÷ 3 = 3.333... never terminates.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): 2.5 × 1.2 = 30. Reason (R): The number of decimal digits in a product equals the sum of the decimal digits in the multiplier and multiplicand.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: 25 × 12 = 300; with 1 + 1 = 2 decimal places, 2.5 × 1.2 = 3.00 = 3, not 30. So A is false and R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S4] Q21. Evaluate: (a) 126 ÷ 8 and (b) 0.0126 ÷ 8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 15.75 and (b) 0.001575', true],
                    ['(a) 15.75 and (b) 0.01575', false],
                    ['(a) 15.25 and (b) 0.001525', false],
                    ['(a) 1.575 and (b) 0.001575', false],
                ],
                'solution' => "Step 1: (a) 126 ÷ 8 = 15 with remainder 6; 6 ÷ 8 = 0.75 ⇒ 15.75.\nStep 2: (b) 0.0126 is 126 ÷ 10000, so shift 15.75 four places left: 0.001575.\nAnswer: (a) 15.75 and (b) 0.001575",
            ],
            [
                'name' => '[Board S4] Q22. Find two different pairs of decimals/numbers that multiply to: (a) 2.4 and (b) 14.5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) e.g. 1.2 × 2 = 2.4 and 0.6 × 4 = 2.4; (b) e.g. 2.9 × 5 = 14.5 and 1.45 × 10 = 14.5', true],
                    ['Only 2.4 × 1 and 14.5 × 1 exist', false],
                    ['(a) 1.2 × 0.2 = 2.4; (b) 2.9 × 0.5 = 14.5', false],
                    ['(a) 0.8 × 0.3 = 2.4; (b) 7.25 × 20 = 14.5', false],
                ],
                'solution' => "Step 1: (a) 1.2 × 2 = 2.4 and 0.6 × 4 = 2.4 (or 0.8 × 3 = 2.4).\nStep 2: (b) 2.9 × 5 = 14.5 and 1.45 × 10 = 14.5.\nAnswer: (a) e.g. 1.2 × 2 = 2.4 and 0.6 × 4 = 2.4; (b) e.g. 2.9 × 5 = 14.5 and 1.45 × 10 = 14.5",
            ],
            [
                'name' => '[Board S4] Q23. Convert 415/4 into a decimal by converting the denominator to 100 and verify by long division.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['103.75 (415×25 / 4×25 = 10375/100 = 103.75)', true],
                    ['103.25', false],
                    ['13.75', false],
                    ['104.75', false],
                ],
                'solution' => "Step 1: (415 × 25)/(4 × 25) = 10375/100 = 103.75.\nStep 2: Long division: 400÷4=100, 15÷4=3 rem 3; 30 Tenths÷4=7 Tenths rem 2; 20 Hundredths÷4=5 Hundredths ⇒ 103.75.\nAnswer: 103.75 (415×25 / 4×25 = 10375/100 = 103.75)",
            ],
            [
                'name' => '[Board S4] Q24. Find the products: (a) 3.25 × 4.4 and (b) 0.08 × 12.5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 14.3 and (b) 1', true],
                    ['(a) 1.43 and (b) 1', false],
                    ['(a) 14.3 and (b) 0.1', false],
                    ['(a) 143 and (b) 10', false],
                ],
                'solution' => "Step 1: (a) 325 × 44 = 14300; 2 + 1 = 3 decimal places ⇒ 14.300 = 14.3.\nStep 2: (b) 8 × 125 = 1000; 2 + 1 = 3 decimal places ⇒ 1.000 = 1.\nAnswer: (a) 14.3 and (b) 1",
            ],
            [
                'name' => '[Board S4] Q25. A bottle holds 1.75 litres of juice. How many millilitres of juice are in 6 such bottles?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10500 ml (10.5 litres)', true],
                    ['1050 ml', false],
                    ['105000 ml', false],
                    ['1750 ml', false],
                ],
                'solution' => "Step 1: Total litres = 6 × 1.75 = 10.5 litres.\nStep 2: In ml: 10.5 × 1000 = 10500 ml.\nAnswer: 10500 ml (10.5 litres)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S4] Q26. Find the missing values in the table (a ÷ b) where 1517 ÷ 37 = 41: (a) 1517 ÷ 0.37, (b) 151.7 ÷ 0.037, and (c) 1.517 ÷ 3.7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4100, (b) 4100, and (c) 0.41', true],
                    ['(a) 410, (b) 4100, and (c) 0.41', false],
                    ['(a) 4100, (b) 410, and (c) 4.1', false],
                    ['(a) 41, (b) 4100, and (c) 0.041', false],
                ],
                'solution' => "Step 1: (a) 1517 ÷ 0.37 = 151700 ÷ 37 = 4100.\nStep 2: (b) 151.7 ÷ 0.037 = 151700 ÷ 37 = 4100.\nStep 3: (c) 1.517 ÷ 3.7 = 15.17 ÷ 37 = 0.41.\nAnswer: (a) 4100, (b) 4100, and (c) 0.41",
            ],
            [
                'name' => '[Board S4] Q27. Verify using equivalent fractions that 5.8 × 1.24 = 7.192.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(58/10) × (124/100) = 7192/1000 = 7.192', true],
                    ['(58/100) × (124/10) = 7192/1000 = 7.192', false],
                    ['(58/10) × (124/10) = 7192/100 = 71.92', false],
                    ['(5.8/10) × (1.24/100) = 7.192', false],
                ],
                'solution' => "Step 1: Write 5.8 = 58/10 and 1.24 = 124/100.\nStep 2: Multiply numerators: 58 × 124 = 7192.\nStep 3: Multiply denominators: 10 × 100 = 1000.\nStep 4: 7192/1000 = 7.192.\nAnswer: (58/10) × (124/100) = 7192/1000 = 7.192",
            ],
            [
                'name' => '[Board S4] Q28. A rectangle has area 75.81 sq. cm and breadth 5.7 cm. Find its length and perimeter.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Length = 13.3 cm; Perimeter = 38 cm', true],
                    ['Length = 13.3 cm; Perimeter = 19 cm', false],
                    ['Length = 12.3 cm; Perimeter = 36 cm', false],
                    ['Length = 14.3 cm; Perimeter = 40 cm', false],
                ],
                'solution' => "Step 1: Length = Area ÷ Breadth = 75.81 ÷ 5.7 = 758.1 ÷ 57 = 13.3 cm.\nStep 2: Perimeter = 2 × (13.3 + 5.7) = 2 × 19 = 38 cm.\nAnswer: Length = 13.3 cm; Perimeter = 38 cm",
            ],
            [
                'name' => '[Board S4] Q29. Evaluate: (a) 1/32 + 1/16 + 1/8 in decimal form; (b) 1/25 + 1/125 in decimal form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 0.21875 and (b) 0.048', true],
                    ['(a) 0.2125 and (b) 0.048', false],
                    ['(a) 0.21875 and (b) 0.48', false],
                    ['(a) 0.1875 and (b) 0.048', false],
                ],
                'solution' => "Step 1: (a) 0.03125 + 0.0625 + 0.125 = 0.21875.\nStep 2: (b) 0.04 + 0.008 = 0.048.\nAnswer: (a) 0.21875 and (b) 0.048",
            ],
            [
                'name' => '[Board S4] Q30. A tailor has 42.5 m of cloth. He uses 1.7 m for each shirt. How many shirts can he stitch?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['25 shirts', true],
                    ['24 shirts', false],
                    ['26 shirts', false],
                    ['20 shirts', false],
                ],
                'solution' => "Step 1: Number of shirts = 42.5 ÷ 1.7 = 425 ÷ 17 = 25 shirts.\nAnswer: 25 shirts",
            ],
            [
                'name' => '[Board S4] Q31. Compare 3.4 × 6.5, 0.75 × 0.4, and 0.75 × 5, and state the three rules relating factors to their product.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['22.1 (> both), 0.3 (< both), 3.75 (between 0.75 and 5)', true],
                    ['All three products are greater than both factors', false],
                    ['22.1 (< both), 0.3 (> both), 3.75 (= 5)', false],
                    ['22.1 (> both), 0.3 (< both), 3.75 (< both)', false],
                ],
                'solution' => "Step 1: Both > 1: 3.4 × 6.5 = 22.1 (greater than both).\nStep 2: Both in (0, 1): 0.75 × 0.4 = 0.3 (less than both).\nStep 3: One in (0, 1), one > 1: 0.75 × 5 = 3.75 (between 0.75 and 5).\nAnswer: 22.1 (> both), 0.3 (< both), 3.75 (between 0.75 and 5)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S4] Q32. Using place value (long division), compute 1324 ÷ 4 and 1325 ÷ 4, clearly showing how 1 One is regrouped into Tenths and Hundredths.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1324 ÷ 4 = 331; 1325 ÷ 4 = 331.25 (1 One = 10 Tenths → 2 Tenths each + 2 Tenths left = 20 Hundredths → 5 Hundredths each)', true],
                    ['1324 ÷ 4 = 331; 1325 ÷ 4 = 331.5', false],
                    ['1324 ÷ 4 = 330; 1325 ÷ 4 = 331.25', false],
                    ['1324 ÷ 4 = 331; 1325 ÷ 4 = 331.125', false],
                ],
                'solution' => "Step 1: 1324 = 13 Hundreds + 2 Tens + 4 Ones. Dividing by 4 gives 3 Hundreds + 3 Tens + 1 One = 331.\nStep 2: For 1325, 5 Ones ÷ 4 gives 1 One and 1 One remainder.\nStep 3: Regroup 1 One = 10 Tenths, place decimal point: 10 Tenths ÷ 4 = 2 Tenths (2 Tenths left).\nStep 4: Regroup 2 Tenths = 20 Hundredths: 20 Hundredths ÷ 4 = 5 Hundredths.\nStep 5: Result = 331.25.\nAnswer: 1324 ÷ 4 = 331; 1325 ÷ 4 = 331.25 (1 One = 10 Tenths → 2 Tenths each + 2 Tenths left = 20 Hundredths → 5 Hundredths each)",
            ],
            [
                'name' => '[Board S4] Q33. Trace the Gregorian calendar adjustments: (a) Calculate days in 100 years with a leap year every 4 years. (b) Calculate days in 100 years skipping the 100th year. (c) Calculate days in 1000 years adding back every 400th year.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 36,525 days; (b) 36,524 days; (c) 3,65,242 days', true],
                    ['(a) 36,524 days; (b) 36,525 days; (c) 3,65,240 days', false],
                    ['(a) 36,525 days; (b) 36,524.22 days; (c) 3,65,242.2 days', false],
                    ['(a) 36,500 days; (b) 36,524 days; (c) 3,65,250 days', false],
                ],
                'solution' => "Step 1: (a) 100 × 365 + (100 ÷ 4) = 36,500 + 25 = 36,525 days.\nStep 2: (b) Exclude the 100th year: 24 × 366 + 76 × 365 = 36,524 days.\nStep 3: (c) In 1000 years: 240 leap years (divisible by 4, not 100) + 2 leap years (400, 800) = 242 leap years.\nStep 4: Total = 1000 × 365 + 242 = 3,65,242 days.\nAnswer: (a) 36,525 days; (b) 36,524 days; (c) 3,65,242 days",
            ],
            [
                'name' => '[Board S4] Q34. A shopkeeper buys 15 kg of rice at ₹42.50/kg and 10 kg of wheat at ₹28.40/kg. He mixes or packs them and sells all 25 kg at ₹40/kg. Find his total cost, total selling price, and net profit or loss.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Cost = ₹921.50; Selling Price = ₹1,000; Net Profit = ₹78.50', true],
                    ['Cost = ₹921.50; Selling Price = ₹1,000; Net Loss = ₹78.50', false],
                    ['Cost = ₹912.50; Selling Price = ₹1,000; Net Profit = ₹87.50', false],
                    ['Cost = ₹921.50; Selling Price = ₹950; Net Profit = ₹28.50', false],
                ],
                'solution' => "Step 1: Cost of rice = 15 × 42.50 = ₹637.50.\nStep 2: Cost of wheat = 10 × 28.40 = ₹284.00.\nStep 3: Total Cost = 637.50 + 284.00 = ₹921.50.\nStep 4: Total Selling Price = 25 × 40 = ₹1,000.00.\nStep 5: Net Profit = 1000.00 – 921.50 = ₹78.50.\nAnswer: Cost = ₹921.50; Selling Price = ₹1,000; Net Profit = ₹78.50",
            ],
            [
                'name' => '[Board S4] Q35. Solve and check: (a) 12.5 × 0.48, (b) 7.56 ÷ 1.8, (c) 0.045 ÷ 0.15, and (d) 0.12 × 0.05.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6, (b) 4.2, (c) 0.3, (d) 0.006', true],
                    ['(a) 0.6, (b) 4.2, (c) 3, (d) 0.06', false],
                    ['(a) 6, (b) 0.42, (c) 0.3, (d) 0.006', false],
                    ['(a) 60, (b) 4.2, (c) 0.03, (d) 0.0006', false],
                ],
                'solution' => "Step 1: (a) 125 × 48 = 6000; 1 + 2 = 3 decimal places ⇒ 6.000 = 6.\nStep 2: (b) 7.56 ÷ 1.8 = 75.6 ÷ 18 = 4.2.\nStep 3: (c) 0.045 ÷ 0.15 = 4.5 ÷ 15 = 0.3.\nStep 4: (d) 12 × 5 = 60; 2 + 2 = 4 decimal places ⇒ 0.0060 = 0.006.\nAnswer: (a) 6, (b) 4.2, (c) 0.3, (d) 0.006",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S4] Q36. Case Study (Daily Walk to School): Ajay’s school is 0.827 km from his home. (a) How many metres is this? (b) If he walks to school and back for 5 days instead of 6, how many km does he walk?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 827 m; (b) 8.27 km', true],
                    ['(a) 82.7 m; (b) 4.135 km', false],
                    ['(a) 827 m; (b) 4.135 km', false],
                    ['(a) 8270 m; (b) 8.27 km', false],
                ],
                'solution' => "Step 1: (a) 0.827 × 1000 = 827 m.\nStep 2: (b) Daily distance = 2 × 0.827 = 1.654 km. For 5 days: 5 × 1.654 = 8.27 km.\nAnswer: (a) 827 m; (b) 8.27 km",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Decimal Pattern Table): Observe 2.46 ÷ 1.5 = 1.64, 2.46 ÷ 0.15 = 16.4, 2.46 ÷ 0.015 = 164. (a) What happens to the quotient each time the divisor is divided by 10? (b) Predict 2.46 ÷ 0.0015.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) The quotient is multiplied by 10; (b) 1640', true],
                    ['(a) The quotient is divided by 10; (b) 0.164', false],
                    ['(a) The quotient stays the same; (b) 164', false],
                    ['(a) The quotient is multiplied by 100; (b) 16400', false],
                ],
                'solution' => "Step 1: (a) Dividing the divisor by 10 makes the quotient 10 times larger.\nStep 2: (b) 2.46 ÷ 0.0015 = 164 × 10 = 1640.\nAnswer: (a) The quotient is multiplied by 10; (b) 1640",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Metric Unit Conversions): A water tank holds 45.5 litres and a pipe delivers 0.25 litres per second. (a) Express 45.5 litres in millilitres. (b) How many seconds does it take to fill the tank?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 45,500 ml; (b) 182 seconds', true],
                    ['(a) 4,550 ml; (b) 18.2 seconds', false],
                    ['(a) 45,500 ml; (b) 1820 seconds', false],
                    ['(a) 455 ml; (b) 11.375 seconds', false],
                ],
                'solution' => "Step 1: (a) 45.5 × 1000 = 45,500 ml.\nStep 2: (b) Time = 45.5 ÷ 0.25 = 4550 ÷ 25 = 182 seconds.\nAnswer: (a) 45,500 ml; (b) 182 seconds",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Another Peek Beyond the Point, Board Set-4',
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
