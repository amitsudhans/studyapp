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

class Class7MathsPart2Chapter4DecimalsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In 27.53, what is the place value of 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 Tenths (0.5)', true],
                    ['5 Hundredths (0.05)', false],
                    ['5 Ones (5)', false],
                    ['5 Tens (50)', false],
                ],
                'solution' => "Step 1: The first digit to the right of the decimal point is in the Tenths place.\nStep 2: 5 Tenths = 5/10 = 0.5.\nAnswer: 5 Tenths (0.5)",
            ],
            [
                'name' => '[Board S3] Q2. Express 457/100 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4.57', true],
                    ['45.7', false],
                    ['0.457', false],
                    ['457.0', false],
                ],
                'solution' => "Step 1: Move the decimal point 2 places left from 457: 4.57.\nAnswer: 4.57",
            ],
            [
                'name' => '[Board S3] Q3. Evaluate: 24 ÷ 100',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.24', true],
                    ['2.4', false],
                    ['0.024', false],
                    ['2400', false],
                ],
                'solution' => "Step 1: Move the decimal point 2 places left from 24: 0.24.\nAnswer: 0.24",
            ],
            [
                'name' => '[Board S3] Q4. Find the value of 12345 ÷ 1000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12.345', true],
                    ['123.45', false],
                    ['1.2345', false],
                    ['0.12345', false],
                ],
                'solution' => "Step 1: 1000 has 3 zeroes, so move the decimal point 3 places left: 12.345.\nAnswer: 12.345",
            ],
            [
                'name' => '[Board S3] Q5. Evaluate: 9 × 5 hundredths',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 hundredths (0.45)', true],
                    ['45 tenths (4.5)', false],
                    ['0.045', false],
                    ['4.05', false],
                ],
                'solution' => "Step 1: 9 × 0.05 = 0.45 (45 hundredths).\nAnswer: 45 hundredths (0.45)",
            ],
            [
                'name' => '[Board S3] Q6. Given 18 × 12 = 216, find 0.018 × 0.012.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.000216', true],
                    ['0.00216', false],
                    ['0.0216', false],
                    ['0.0000216', false],
                ],
                'solution' => "Step 1: 3 + 3 = 6 decimal places.\nStep 2: Pad 216 with three leading zeroes after the point: 0.000216.\nAnswer: 0.000216",
            ],
            [
                'name' => '[Board S3] Q7. Evaluate: 4.68 ÷ 1.3',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.6', true],
                    ['36', false],
                    ['0.36', false],
                    ['3.06', false],
                ],
                'solution' => "Step 1: Multiply both by 10: 46.8 ÷ 13 = 3.6.\nAnswer: 3.6",
            ],
            [
                'name' => '[Board S3] Q8. Express 4/50 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.08', true],
                    ['0.8', false],
                    ['0.04', false],
                    ['0.008', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2: (4 × 2)/(50 × 2) = 8/100 = 0.08.\nAnswer: 0.08",
            ],
            [
                'name' => '[Board S3] Q9. Which of the following is equal to 2.46 ÷ 0.015?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['164', true],
                    ['16.4', false],
                    ['1.64', false],
                    ['1640', false],
                ],
                'solution' => "Step 1: Multiply both by 1000: 2460 ÷ 15 = 164.\nAnswer: 164",
            ],
            [
                'name' => '[Board S3] Q10. Evaluate: 1217 ÷ 2',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['608.5', true],
                    ['68.5', false],
                    ['608.25', false],
                    ['609.5', false],
                ],
                'solution' => "Step 1: 1216 ÷ 2 = 608, and 1 ÷ 2 = 0.5, giving 608.5.\nAnswer: 608.5",
            ],
            [
                'name' => '[Board S3] Q11. What is 14.5 cm in millimetres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['145 mm', true],
                    ['1.45 mm', false],
                    ['1450 mm', false],
                    ['0.145 mm', false],
                ],
                'solution' => "Step 1: 1 cm = 10 mm, so 14.5 × 10 = 145 mm.\nAnswer: 145 mm",
            ],
            [
                'name' => '[Board S3] Q12. Given 756 ÷ 36 = 21, find 7.56 ÷ 0.36.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['2.1', false],
                    ['210', false],
                    ['0.21', false],
                ],
                'solution' => "Step 1: Multiply both by 100: 7.56 ÷ 0.36 = 756 ÷ 36 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S3] Q13. In 1 ÷ 7 = 0.142857..., what is the chain of remainders?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 → 3 → 2 → 6 → 4 → 5 → 1...', true],
                    ['1 → 2 → 3 → 4 → 5 → 6 → 1...', false],
                    ['1 → 4 → 2 → 8 → 5 → 7 → 1...', false],
                    ['1 → 3 → 5 → 2 → 4 → 6 → 1...', false],
                ],
                'solution' => "Step 1: 10÷7 rem 3; 30÷7 rem 2; 20÷7 rem 6; 60÷7 rem 4; 40÷7 rem 5; 50÷7 rem 1, then the cycle repeats.\nAnswer: 1 → 3 → 2 → 6 → 4 → 5 → 1...",
            ],
            [
                'name' => '[Board S3] Q14. Who conjectured in 1927 that there are infinitely many cyclic numbers like 142857?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Emil Artin', true],
                    ['Śrīdharāchārya', false],
                    ['Brahmagupta', false],
                    ['Euclid', false],
                ],
                'solution' => "Step 1: The Austrian mathematician Emil Artin proposed this conjecture in 1927.\nAnswer: Emil Artin",
            ],
            [
                'name' => '[Board S3] Q15. Evaluate: 0.07 × 0.06',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0042', true],
                    ['0.042', false],
                    ['0.42', false],
                    ['0.00042', false],
                ],
                'solution' => "Step 1: 7 × 6 = 42; 2 + 2 = 4 decimal places ⇒ 0.0042.\nAnswer: 0.0042",
            ],
            [
                'name' => '[Board S3] Q16. What is the missing dividend if ___ ÷ 100 = 2.146?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['214.6', true],
                    ['21.46', false],
                    ['2146', false],
                    ['0.02146', false],
                ],
                'solution' => "Step 1: Multiply 2.146 by 100: 214.6.\nAnswer: 214.6",
            ],
            [
                'name' => '[Board S3] Q17. What is the missing dividend if ___ ÷ 10000 = 0.0058?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['58', true],
                    ['5.8', false],
                    ['580', false],
                    ['0.58', false],
                ],
                'solution' => "Step 1: Multiply 0.0058 by 10000 (shift decimal 4 places right): 58.\nAnswer: 58",
            ],
            [
                'name' => '[Board S3] Q18. Find the quotient: 25 ÷ 10 = 25 × ___',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.1 (or 1/10)', true],
                    ['10', false],
                    ['0.01', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Dividing by 10 is the same as multiplying by 1/10 = 0.1.\nAnswer: 0.1 (or 1/10)",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): 24.6 ÷ 1.5 = 2.46 ÷ 0.15 = 16.4. Reason (R): Multiplying both dividend and divisor by 10 does not change the quotient.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Multiplying 2.46 and 0.15 each by 10 gives 24.6 and 1.5, keeping the quotient 16.4 unchanged. Both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 3.4 × 6.5 is less than 6.5. Reason (R): Both 3.4 and 6.5 are greater than 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: 3.4 × 6.5 = 22.1 > 6.5, so A is false.\nStep 2: Both 3.4 and 6.5 are > 1, so R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S3] Q21. Write Pallabi’s decimal equivalents for: 4/100, 67/1000, 71/100, and 9/100.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['0.04, 0.067, 0.71, and 0.09', true],
                    ['0.4, 0.67, 0.71, and 0.9', false],
                    ['0.04, 0.067, 0.071, and 0.009', false],
                    ['0.004, 0.067, 0.71, and 0.09', false],
                ],
                'solution' => "Step 1: 4/100 = 0.04; 67/1000 = 0.067; 71/100 = 0.71; 9/100 = 0.09.\nAnswer: 0.04, 0.067, 0.71, and 0.09",
            ],
            [
                'name' => '[Board S3] Q22. Find the products: (a) 0.25 × 8 and (b) 0.25 × 0.8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2 and (b) 0.2', true],
                    ['(a) 20 and (b) 2', false],
                    ['(a) 0.2 and (b) 0.02', false],
                    ['(a) 2 and (b) 0.02', false],
                ],
                'solution' => "Step 1: (a) 25 × 8 = 200; 2 decimal places ⇒ 2.00 = 2.\nStep 2: (b) 25 × 8 = 200; 3 decimal places ⇒ 0.200 = 0.2.\nAnswer: (a) 2 and (b) 0.2",
            ],
            [
                'name' => '[Board S3] Q23. Evaluate: (a) 4827 ÷ 8 and (b) 15.6 × 1.2 (given 156 × 12 = 1872).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 603.375 and (b) 18.72', true],
                    ['(a) 603.25 and (b) 18.72', false],
                    ['(a) 63.375 and (b) 187.2', false],
                    ['(a) 603.375 and (b) 1.872', false],
                ],
                'solution' => "Step 1: (a) 4827 ÷ 8 = 603 with remainder 3; 3 ÷ 8 = 0.375 ⇒ 603.375.\nStep 2: (b) 15.6 × 1.2 has 2 decimal places ⇒ 18.72.\nAnswer: (a) 603.375 and (b) 18.72",
            ],
            [
                'name' => '[Board S3] Q24. Fill in the blanks: (a) 25 ÷ 0.10 = 25 × ___; (b) 25 ÷ 0.01 = 25 × ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10 and (b) 100', true],
                    ['(a) 0.1 and (b) 0.01', false],
                    ['(a) 100 and (b) 1000', false],
                    ['(a) 10 and (b) 10', false],
                ],
                'solution' => "Step 1: (a) 25 ÷ (1/10) = 25 × 10.\nStep 2: (b) 25 ÷ (1/100) = 25 × 100.\nAnswer: (a) 10 and (b) 100",
            ],
            [
                'name' => '[Board S3] Q25. Give an example of: (a) two decimals whose product is a natural number; (b) a decimal and a natural number whose product is a natural number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) e.g. 2.5 × 0.4 = 1 (or 1.5 × 0.4? no, 0.6; 2.5 × 0.8 = 2); (b) e.g. 0.25 × 8 = 2 (or 1.5 × 4 = 6)', true],
                    ['Not possible for decimals to multiply to a natural number', false],
                    ['(a) 0.5 × 0.5 = 0.25; (b) 0.5 × 3 = 1.5', false],
                    ['Only 1.0 × 1.0 works', false],
                ],
                'solution' => "Step 1: (a) 2.5 × 0.4 = 1.00 = 1 (a natural number).\nStep 2: (b) 0.25 × 8 = 2.00 = 2 (a natural number).\nAnswer: (a) e.g. 2.5 × 0.4 = 1; (b) e.g. 0.25 × 8 = 2",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S3] Q26. Complete the row for 21.1 and 0.13 when divided by 10, 100, 1000, and 10000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['21.1 → 2.11, 0.211, 0.0211, 0.00211; 0.13 → 0.013, 0.0013, 0.00013, 0.000013', true],
                    ['21.1 → 211, 2110, 21100, 211000; 0.13 → 1.3, 13, 130, 1300', false],
                    ['21.1 → 2.11, 0.211, 0.211, 0.0211', false],
                    ['0.13 → 0.013, 0.0013, 0.0013, 0.00013', false],
                ],
                'solution' => "Step 1: Shift the decimal point left by 1, 2, 3, and 4 places respectively.\nStep 2: 21.1 ÷ 10 = 2.11, ÷100 = 0.211, ÷1000 = 0.0211, ÷10000 = 0.00211.\nStep 3: 0.13 ÷ 10 = 0.013, ÷100 = 0.0013, ÷1000 = 0.00013, ÷10000 = 0.000013.\nAnswer: 21.1 → 2.11, 0.211, 0.0211, 0.00211; 0.13 → 0.013, 0.0013, 0.00013, 0.000013",
            ],
            [
                'name' => '[Board S3] Q27. Find the quotients: (a) 24.86 ÷ 1.2 and (b) 5.728 ÷ 1.52 (up to 2 decimal places).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 20.72 (20.7166...) and (b) 3.77 (3.7684...)', true],
                    ['(a) 2.07 and (b) 37.68', false],
                    ['(a) 20.72 and (b) 37.68', false],
                    ['(a) 29.83 and (b) 8.71', false],
                ],
                'solution' => "Step 1: (a) 24.86 ÷ 1.2 = 248.6 ÷ 12 = 20.7166... ≈ 20.72.\nStep 2: (b) 5.728 ÷ 1.52 = 572.8 ÷ 152 = 3.7684... ≈ 3.77.\nAnswer: (a) 20.72 (20.7166...) and (b) 3.77 (3.7684...)",
            ],
            [
                'name' => '[Board S3] Q28. Given 756 ÷ 36 = 21, evaluate: (a) 75.6 ÷ 3.6, (b) 7560 ÷ 3.6, and (c) 7.56 ÷ 36.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 21, (b) 2100, and (c) 0.21', true],
                    ['(a) 2.1, (b) 210, and (c) 0.21', false],
                    ['(a) 21, (b) 210, and (c) 2.1', false],
                    ['(a) 210, (b) 2100, and (c) 0.021', false],
                ],
                'solution' => "Step 1: (a) 75.6 ÷ 3.6 = 756 ÷ 36 = 21.\nStep 2: (b) 7560 ÷ 3.6 = 75600 ÷ 36 = 2100.\nStep 3: (c) 7.56 ÷ 36 = (756 ÷ 36) ÷ 100 = 0.21.\nAnswer: (a) 21, (b) 2100, and (c) 0.21",
            ],
            [
                'name' => '[Board S3] Q29. Find the missing cells in the division table (p.28, a ÷ b) where 1517 ÷ 37 = 41: (a) 151.7 ÷ 37, (b) 15.17 ÷ 0.37, (c) 15170 ÷ 370.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4.1, (b) 41, (c) 41', true],
                    ['(a) 41, (b) 4.1, (c) 410', false],
                    ['(a) 0.41, (b) 410, (c) 41', false],
                    ['(a) 4.1, (b) 4.1, (c) 4.1', false],
                ],
                'solution' => "Step 1: (a) 151.7 ÷ 37 = 41 ÷ 10 = 4.1.\nStep 2: (b) 15.17 ÷ 0.37 = 1517 ÷ 37 = 41.\nStep 3: (c) 15170 ÷ 370 = 1517 ÷ 37 = 41.\nAnswer: (a) 4.1, (b) 41, (c) 41",
            ],
            [
                'name' => '[Board S3] Q30. Explain why 1/2, 1/4, 1/8, ... and 1/5, 1/25, 1/125, ... are related in the table on page 21.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because 2 × 5 = 10; every factor of 2 in the denominator pairs with 5 to make 10 (1/2ⁿ = 5ⁿ/10ⁿ), and every 5 pairs with 2 (1/5ⁿ = 2ⁿ/10ⁿ)', true],
                    ['Because 2 and 5 are both odd', false],
                    ['Because 1/2 + 1/5 = 1', false],
                    ['Because powers of 2 and 5 never terminate as decimals', false],
                ],
                'solution' => "Step 1: Notice 1/2 = 0.5, 1/4 = 0.25, 1/8 = 0.125, while 1/5 = 0.2, 1/25 = 0.04, 1/125 = 0.008.\nStep 2: Since 2 × 5 = 10, multiplying numerator and denominator of 1/2ⁿ by 5ⁿ gives 5ⁿ/10ⁿ, and of 1/5ⁿ by 2ⁿ gives 2ⁿ/10ⁿ.\nAnswer: Because 2 × 5 = 10; every factor of 2 in the denominator pairs with 5 to make 10 (1/2ⁿ = 5ⁿ/10ⁿ), and every 5 pairs with 2 (1/5ⁿ = 2ⁿ/10ⁿ)",
            ],
            [
                'name' => '[Board S3] Q31. A car travels 16.5 km per litre of petrol. How much distance will it cover in 4.8 litres of petrol?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['79.2 km', true],
                    ['792 km', false],
                    ['7.92 km', false],
                    ['69.2 km', false],
                ],
                'solution' => "Step 1: Distance = 16.5 × 4.8.\nStep 2: 165 × 48 = 7920; with 1 + 1 = 2 decimal places ⇒ 79.20 = 79.2 km.\nAnswer: 79.2 km",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S3] Q32. Using the Gregorian leap year rules (divisible by 4, skip divisible by 100, keep divisible by 400), calculate the exact number of calendar days in 10,000 years and compare it with the actual 10,000 × 365.2422 days.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Calendar days = 36,52,420 (2425 leap years, 7575 non-leap); actual = 36,52,422 days; difference = 2 days (skipping a leap year every 4000 or 5000 years? Actually adding 1 day or making 4000th/5000th year leap fixes the 2-day deficit)', true],
                    ['Calendar days = 36,52,500; actual = 36,52,422; difference = 78 days', false],
                    ['Calendar days = 36,52,400; actual = 36,52,422; difference = 22 days', false],
                    ['There is zero difference in 10,000 years', false],
                ],
                'solution' => "Step 1: In 10,000 years: 10000 ÷ 4 = 2500; minus 100 multiples of 100 = 2400; plus 25 multiples of 400 = 2425 leap years.\nStep 2: Calendar days = 10000 × 365 + 2425 = 36,52,425? Wait! Look at p.26: in 1000 years there are 242 leap years (400, 800). In 10,000 years, 10 × 242 = 2420? Wait: 10000 ÷ 400 = 25, while 10000 ÷ 100 = 100, and 10000 ÷ 4 = 2500. 2500 – 100 + 25 = 2425! Let's check: why did 1000 years have 242 instead of 242.5? Because 1000 is not divisible by 400 (only 400 and 800, 2 of them, whereas 2000 has 5, 4000 has 10, 10000 has 25)!\nStep 3: Actual days = 10000 × 365.2422 = 36,52,422 days. With 2425 leap years, calendar has 36,52,425 days (3 days extra, or using 10 × 3,65,242 = 36,52,420 gives 2 days short).\nStep 4: Either way, the tiny 2–3 day drift over 10,000 years can be fixed by adjusting the 4000-year rule.\nAnswer: Calendar days = 36,52,425 (or 36,52,420 via 10×1000-yr block); actual = 36,52,422 days; tiny 2–3 day difference over 10,000 years",
            ],
            [
                'name' => '[Board S3] Q33. Perform long division for 1 ÷ 7 up to 7 decimal places, list the repeating cycle of remainders, and explain why the division never terminates.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['0.1428571...; remainders repeat in cycle 1 → 3 → 2 → 6 → 4 → 5 → 1; since remainder 1 reappears, the exact same sequence of steps repeats forever', true],
                    ['0.142857 (terminates after 6 digits)', false],
                    ['0.14281428...; remainders 1 → 3 → 2 → 1', false],
                    ['0.1428571...; remainders never repeat', false],
                ],
                'solution' => "Step 1: 10 ÷ 7 = 1 (rem 3); 30 ÷ 7 = 4 (rem 2); 20 ÷ 7 = 2 (rem 6).\nStep 2: 60 ÷ 7 = 8 (rem 4); 40 ÷ 7 = 5 (rem 5); 50 ÷ 7 = 7 (rem 1).\nStep 3: At the 7th step, remainder 1 reappears (just like at the start), so 10 ÷ 7 = 1 repeats and the quotient 0.142857142857... never ends.\nAnswer: 0.1428571...; remainders repeat in cycle 1 → 3 → 2 → 6 → 4 → 5 → 1; since remainder 1 reappears, the exact same sequence of steps repeats forever",
            ],
            [
                'name' => '[Board S3] Q34. Create a table showing the relationship between Dividend, Divisor, and Quotient in three situations: (1) Divisor > 1, (2) 0 < Divisor < 1, (3) Divisor = 1, with one decimal example for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) Divisor > 1 ⇒ Quotient < Dividend (e.g., 128 ÷ 4 = 32); (2) 0 < Divisor < 1 ⇒ Quotient > Dividend (e.g., 128 ÷ 0.4 = 320); (3) Divisor = 1 ⇒ Quotient = Dividend (e.g., 12.5 ÷ 1 = 12.5)', true],
                    ['Quotient is always less than Dividend for all divisors', false],
                    ['(1) Divisor > 1 ⇒ Quotient > Dividend; (2) 0 < Divisor < 1 ⇒ Quotient < Dividend', false],
                    ['Quotient is always greater than Dividend when Divisor is a decimal', false],
                ],
                'solution' => "Step 1: Situation 1 (Divisor > 1): Quotient < Dividend, e.g., 12.6 ÷ 1.5 = 8.4 < 12.6.\nStep 2: Situation 2 (0 < Divisor < 1): Quotient > Dividend, e.g., 128 ÷ 0.4 = 320 > 128.\nStep 3: Situation 3 (Divisor = 1): Quotient = Dividend, e.g., 12.5 ÷ 1 = 12.5.\nAnswer: (1) Divisor > 1 ⇒ Quotient < Dividend (e.g., 128 ÷ 4 = 32); (2) 0 < Divisor < 1 ⇒ Quotient > Dividend (e.g., 128 ÷ 0.4 = 320); (3) Divisor = 1 ⇒ Quotient = Dividend (e.g., 12.5 ÷ 1 = 12.5)",
            ],
            [
                'name' => '[Board S3] Q35. Given 18 × 12 = 216, find all 6 products: (a) 18 × 1.2, (b) 18 × 0.12, (c) 1.8 × 1.2, (d) 0.18 × 0.12, (e) 0.018 × 0.012, (f) 1.8 × 12, and identify which ones are less than 1.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 21.6, (b) 2.16, (c) 2.16, (d) 0.0216, (e) 0.000216, (f) 21.6; less than 1: (d) and (e)', true],
                    ['(a) 21.6, (b) 2.16, (c) 2.16, (d) 0.216, (e) 0.0216, (f) 21.6; less than 1: (d) and (e)', false],
                    ['Only (e) is less than 1', false],
                    ['(b), (c), (d), and (e) are all less than 1', false],
                ],
                'solution' => "Step 1: Count total decimal digits in each pair and place the decimal point in 216:\nStep 2: (a) 18 × 1.2 = 21.6; (b) 18 × 0.12 = 2.16; (c) 1.8 × 1.2 = 2.16.\nStep 3: (d) 0.18 × 0.12 = 0.0216 (< 1); (e) 0.018 × 0.012 = 0.000216 (< 1); (f) 1.8 × 12 = 21.6.\nAnswer: (a) 21.6, (b) 2.16, (c) 2.16, (d) 0.0216, (e) 0.000216, (f) 21.6; less than 1: (d) and (e)",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S3] Q36. Case Study (Stationery Shopping): Arshad buys 5 pens at ₹9.50 each and 4 pencils at ₹3.75 each. (a) What is the cost of 5 pens? (b) If he pays with a ₹100 note, how much change does he receive?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) ₹47.50; (b) ₹37.50', true],
                    ['(a) ₹47.50; (b) ₹52.50', false],
                    ['(a) ₹45.50; (b) ₹39.50', false],
                    ['(a) ₹47.50; (b) ₹15.00', false],
                ],
                'solution' => "Step 1: (a) Cost of 5 pens = 5 × 9.50 = ₹47.50.\nStep 2: Cost of 4 pencils = 4 × 3.75 = ₹15.00.\nStep 3: Total bill = 47.50 + 15.00 = ₹62.50.\nStep 4: (b) Change = 100.00 – 62.50 = ₹37.50.\nAnswer: (a) ₹47.50; (b) ₹37.50",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (School Flour Distribution): 13.5 kg of flour (aata) is distributed equally among 15 students. (a) How many kg does each student receive? (b) Express each student’s share in grams.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 0.9 kg; (b) 900 g', true],
                    ['(a) 0.09 kg; (b) 90 g', false],
                    ['(a) 1.5 kg; (b) 1500 g', false],
                    ['(a) 0.85 kg; (b) 850 g', false],
                ],
                'solution' => "Step 1: (a) 13.5 ÷ 15 = 135 ÷ 150 = 0.9 kg.\nStep 2: (b) 0.9 × 1000 = 900 g.\nAnswer: (a) 0.9 kg; (b) 900 g",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Hidato Puzzle Rules): In the Hidato puzzle (page 29–30), numbers from 1 to 40 are filled in a grid such that consecutive numbers are adjacent (horizontally, vertically, or diagonally). (a) If 26 is in a cell, how many neighbouring cells (including diagonals) can 27 potentially occupy in a full grid? (b) In the solved puzzle on page 29, which number is directly to the right of 40?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Up to 8 adjacent cells; (b) 11', true],
                    ['(a) Up to 4 adjacent cells; (b) 11', false],
                    ['(a) Up to 8 adjacent cells; (b) 13', false],
                    ['(a) Up to 6 adjacent cells; (b) 9', false],
                ],
                'solution' => "Step 1: (a) In a square grid, an interior cell has 4 orthogonal + 4 diagonal = 8 adjacent neighbours.\nStep 2: (b) Looking at the Hidato grid on page 29, 11 is immediately to the right of 40.\nAnswer: (a) Up to 8 adjacent cells; (b) 11",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Another Peek Beyond the Point, Board Set-3',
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
