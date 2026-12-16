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

class Class8MathsChapter3DecimalsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 3: A Peek Beyond the Point.
     */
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
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 3: A Peek Beyond the Point',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] A screw measures 2 full centimetres and 7 one-tenth centimetres on a scale. How is its length written in mixed fraction form?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The whole number part of the length is 2 cm.\nStep 2: The fractional part is 7 one-tenths, which is 7/10 cm.\nStep 3: Combine them to get 2 7/10 cm.\nAnswer: 2 7/10 cm.",
                'options' => [
                    ['2 7/10 cm', true],
                    ['2 7/100 cm', false],
                    ['7 2/10 cm', false],
                    ['27/100 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] How many one-tenths make 3 4/10 units?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 whole unit = 10 one-tenths.\nStep 2: Therefore, 3 whole units = 3 × 10 = 30 one-tenths.\nStep 3: Add the remaining 4 one-tenths: 30 + 4 = 34 one-tenths.\nAnswer: 34.",
                'options' => [
                    ['34', true],
                    ['30', false],
                    ['7', false],
                    ['304', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following numbers is the largest?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert each number into decimal form.\nStep 2: 4/10 = 0.4, 9/10 = 0.9, 130/10 = 13.0, and 13 1/10 = 13.1.\nStep 3: Comparing 0.4, 0.9, 13.0, and 13.1, the largest value is 13.1 (13 1/10).\nAnswer: 13 1/10.",
                'options' => [
                    ['13 1/10', true],
                    ['130/10', false],
                    ['9/10', false],
                    ['4/10', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of 1/10 expressed in hundredths?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: One unit is divided into 10 equal tenths, and each tenth is further divided into 10 equal hundredths.\nStep 2: Multiply numerator and denominator of 1/10 by 10.\nStep 3: 1/10 = (1 × 10)/(10 × 10) = 10/100.\nAnswer: 10/100.",
                'options' => [
                    ['10/100', true],
                    ['1/100', false],
                    ['100/100', false],
                    ['20/100', false],
                ],
            ],
            [
                'name' => '[Board S1] A wire has length 1 unit, 1 one-tenth, and 4 one-hundredths. How is this length written as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Units place = 1.\nStep 2: Tenths place = 1 (0.1).\nStep 3: Hundredths place = 4 (0.04).\nStep 4: Combining them gives 1 + 0.1 + 0.04 = 1.14.\nAnswer: 1.14.",
                'options' => [
                    ['1.14', true],
                    ['1.41', false],
                    ['11.4', false],
                    ['0.114', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following equals 1 thousandth (1/1000) of a unit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Dividing 1 hundredth (1/100) into 10 equal parts gives 1 thousandth.\nStep 2: (1/100) ÷ 10 = 1/1000 = 0.001.\nAnswer: (1/100) ÷ 10.",
                'options' => [
                    ['(1/100) ÷ 10', true],
                    ['(1/10) ÷ 10', false],
                    ['1/100 × 10', false],
                    ['1 ÷ 100', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the decimal form of 101 + 1/100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The whole number part is 101.\nStep 2: There are 0 tenths, so the tenths digit is 0.\nStep 3: There is 1 hundredth, so the hundredths digit is 1.\nStep 4: Thus, 101 + 0/10 + 1/100 = 101.01.\nAnswer: 101.01.",
                'options' => [
                    ['101.01', true],
                    ['101.1', false],
                    ['101.001', false],
                    ['11.01', false],
                ],
            ],
            [
                'name' => '[Board S1] How many centimetres are equal to 5 mm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: We know 1 cm = 10 mm, so 1 mm = 1/10 cm = 0.1 cm.\nStep 2: Therefore, 5 mm = 5 × 0.1 cm = 0.5 cm.\nAnswer: 0.5 cm.",
                'options' => [
                    ['0.5 cm', true],
                    ['0.05 cm', false],
                    ['50 cm', false],
                    ['5.0 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Convert 36 cm into metres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: We know 1 m = 100 cm, so 1 cm = 1/100 m = 0.01 m.\nStep 2: Multiply 36 by 0.01 m: 36 × 0.01 = 0.36 m.\nAnswer: 0.36 m.",
                'options' => [
                    ['0.36 m', true],
                    ['3.6 m', false],
                    ['0.036 m', false],
                    ['3600 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Express 254 g in kilograms.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: We know 1 kg = 1000 g, so 1 g = 1/1000 kg = 0.001 kg.\nStep 2: Multiply 254 by 0.001 kg: 254/1000 = 0.254 kg.\nAnswer: 0.254 kg.",
                'options' => [
                    ['0.254 kg', true],
                    ['2.54 kg', false],
                    ['0.0254 kg', false],
                    ['25.4 kg', false],
                ],
            ],
            [
                'name' => '[Board S1] Express 75 paise in rupees.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 rupee = 100 paise, so 1 paisa = ₹0.01.\nStep 2: Therefore, 75 paise = 75/100 rupees = ₹0.75.\nAnswer: ₹0.75.",
                'options' => [
                    ['₹0.75', true],
                    ['₹7.50', false],
                    ['₹0.075', false],
                    ['₹75.0', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following decimals is equal to 0.2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adding trailing zeros to the right of the last non-zero digit after the decimal point does not change the value.\nStep 2: 0.2 = 2/10, and 0.200 = 200/1000 = 2/10.\nStep 3: 0.02 = 2/100 and 0.002 = 2/1000, which are smaller.\nAnswer: 0.200.",
                'options' => [
                    ['0.200', true],
                    ['0.02', false],
                    ['0.002', false],
                    ['2.0', false],
                ],
            ],
            [
                'name' => '[Board S1] Which decimal lies between 1 and 1.1 on the number line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The interval between 1.00 and 1.10 is divided into 10 hundredths: 1.01, 1.02, ..., 1.09.\nStep 2: Among the options, 1.05 lies strictly between 1.00 and 1.10.\nAnswer: 1.05.",
                'options' => [
                    ['1.05', true],
                    ['1.15', false],
                    ['0.95', false],
                    ['1.20', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following numbers is closest to 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Find the distance of each number from 1.\nStep 2: |1 − 0.9| = 0.1, |1.1 − 1| = 0.1, |1.01 − 1| = 0.01, |1.11 − 1| = 0.11.\nStep 3: The smallest distance is 0.01, so 1.01 is closest to 1.\nAnswer: 1.01.",
                'options' => [
                    ['1.01', true],
                    ['0.9', false],
                    ['1.1', false],
                    ['1.11', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the sum of 5.3 and 2.6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Align the decimal points: 5.3 + 2.6.\nStep 2: Add tenths: 3 + 6 = 9 tenths.\nStep 3: Add units: 5 + 2 = 7 units.\nStep 4: Result = 7.9.\nAnswer: 7.9.",
                'options' => [
                    ['7.9', true],
                    ['7.3', false],
                    ['8.9', false],
                    ['7.09', false],
                ],
            ],
            [
                'name' => '[Board S1] What is 5.6 − 2.3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Align the decimal points: 5.6 − 2.3.\nStep 2: Subtract tenths: 6 − 3 = 3 tenths.\nStep 3: Subtract units: 5 − 2 = 3 units.\nStep 4: Result = 3.3.\nAnswer: 3.3.",
                'options' => [
                    ['3.3', true],
                    ['3.9', false],
                    ['2.3', false],
                    ['3.03', false],
                ],
            ],
            [
                'name' => '[Board S1] A train starts at 12:00 noon and reaches its destination 4.5 hours later. At what time does it reach?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 4.5 hours = 4 full hours + 0.5 hour.\nStep 2: Since 1 hour = 60 minutes, 0.5 hour = 0.5 × 60 = 30 minutes.\nStep 3: 4 hours 30 minutes after 12:00 noon is 4:30 p.m.\nAnswer: 4:30 p.m.",
                'options' => [
                    ['4:30 p.m.', true],
                    ['4:50 p.m.', false],
                    ['4:05 p.m.', false],
                    ['5:00 p.m.', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the decimal equivalent of the fraction 3/4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply numerator and denominator of 3/4 by 25 to get denominator 100.\nStep 2: (3 × 25)/(4 × 25) = 75/100.\nStep 3: 75/100 = 0.75.\nAnswer: 0.75.",
                'options' => [
                    ['0.75', true],
                    ['0.34', false],
                    ['0.25', false],
                    ['0.80', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): 0.2 is greater than 0.02. Reason (R): In the decimal place value system, 2 tenths (2/10) is greater than 2 hundredths (2/100).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 0.2 = 0.20 = 20/100 and 0.02 = 2/100. Since 20/100 > 2/100, 0.2 > 0.02. Thus A is true.\nStep 2: Check Reason (R): 1 tenth = 10 hundredths, so 2 tenths = 20 hundredths, which is greater than 2 hundredths. Thus R is true.\nStep 3: Reason (R) correctly explains why 0.2 > 0.02.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): 2.05 is greater than 2.5 because 2.05 has more digits after the decimal point. Reason (R): Comparing decimals starts from the leftmost place value and moves right.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Compare 2.05 and 2.50. Both have 2 in the units place. In the tenths place, 2.05 has 0 while 2.50 has 5. Since 0 < 5, 2.05 < 2.5. Thus A is false.\nStep 2: Check Reason (R): Decimals are indeed compared from the leftmost place value (highest place) to the right. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Sonu measures his forearm as 2 7/10 units and his upper arm as 3 6/10 units. Find the total length of his arm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Forearm length = 2 7/10 units = 27/10 units.\nStep 2: Upper arm length = 3 6/10 units = 36/10 units.\nStep 3: Add the lengths: (2 + 3) + (7/10 + 6/10) = 5 + 13/10.\nStep 4: Since 13/10 = 1 + 3/10, total length = 5 + 1 + 3/10 = 6 3/10 units (or 6.3 units).\nAnswer: 6 3/10 units.",
                'options' => [
                    ['6 3/10 units', true],
                    ['5 13/100 units', false],
                    ['5 3/10 units', false],
                    ['6 1/10 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the missing next two terms in the sequence: 4, 4 3/10, 4 6/10, 4 9/10, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Find the difference between consecutive terms: 4 3/10 − 4 = 3/10.\nStep 2: Add 3/10 to 4 9/10: 4 + 9/10 + 3/10 = 4 + 12/10 = 5 2/10.\nStep 3: Add 3/10 to 5 2/10: 5 2/10 + 3/10 = 5 5/10.\nAnswer: 5 2/10, 5 5/10.",
                'options' => [
                    ['5 2/10, 5 5/10', true],
                    ['5 1/10, 5 4/10', false],
                    ['5 3/10, 5 6/10', false],
                    ['4 12/10, 4 15/10', false],
                ],
            ],
            [
                'name' => '[Board S1] Write 234 tenths and 234 hundredths in decimal form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 234 tenths = 234/10 = 230/10 + 4/10 = 23 + 0.4 = 23.4.\nStep 2: 234 hundredths = 234/100 = 200/100 + 34/100 = 2 + 0.34 = 2.34.\nAnswer: 23.4 and 2.34.",
                'options' => [
                    ['23.4 and 2.34', true],
                    ['2.34 and 0.234', false],
                    ['234.0 and 23.4', false],
                    ['23.04 and 2.034', false],
                ],
            ],
            [
                'name' => '[Board S1] Compare 6.456 and 6.465 using <, >, or = and justify your answer.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Compare the units digit: both have 6.\nStep 2: Compare the tenths digit: both have 4.\nStep 3: Compare the hundredths digit: 6.456 has 5, while 6.465 has 6.\nStep 4: Since 5 < 6, we conclude 6.456 < 6.465.\nAnswer: 6.456 < 6.465.",
                'options' => [
                    ['6.456 < 6.465', true],
                    ['6.456 > 6.465', false],
                    ['6.456 = 6.465', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => '[Board S1] A piece of ribbon is 18 m long. If 8.8 m is cut off, how much ribbon is left?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write 18 as 18.0 to align decimal places.\nStep 2: Subtract 8.8 from 18.0.\nStep 3: Borrow 1 unit (10 tenths) from 18: 10 tenths − 8 tenths = 2 tenths; 17 − 8 = 9.\nStep 4: Remaining length = 9.2 m.\nAnswer: 9.2 m.",
                'options' => [
                    ['9.2 m', true],
                    ['10.2 m', false],
                    ['9.8 m', false],
                    ['8.2 m', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A honeybee has head length 2 3/10 units, thorax 5 4/10 units, and abdomen 7 5/10 units. Find the total length of the honeybee.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Total whole units = 2 + 5 + 7 = 14 units.\nStep 2: Total tenths = 3/10 + 4/10 + 5/10 = 12/10.\nStep 3: Regroup 12/10 = 1 + 2/10.\nStep 4: Add to whole units: 14 + 1 + 2/10 = 15 2/10 units (or 15.2 units).\nAnswer: 15 2/10 units.",
                'options' => [
                    ['15 2/10 units', true],
                    ['14 2/10 units', false],
                    ['15 12/100 units', false],
                    ['16 2/10 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate: (a) 15 3/10 4/100 + 2 6/10 8/100 and (b) 25 9/10 − 6 4/10 7/100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), convert to decimals: 15.34 + 2.68.\nStep 2: Add hundredths: 4 + 8 = 12 (write 2, carry 1 tenth); tenths: 3 + 6 + 1 = 10 (write 0, carry 1 unit); units: 15 + 2 + 1 = 18. So (a) = 18.02 (18 2/100).\nStep 3: For (b), write 25 9/10 as 25.90 and subtract 6.47.\nStep 4: 90 hundredths − 47 hundredths = 43 hundredths; 25 − 6 = 19. So (b) = 19.43 (19 4/10 3/100).\nAnswer: 18.02 and 19.43.",
                'options' => [
                    ['18.02 and 19.43', true],
                    ['17.92 and 19.53', false],
                    ['18.20 and 19.47', false],
                    ['18.02 and 18.43', false],
                ],
            ],
            [
                'name' => '[Board S1] Express the following in decimal form: (a) 2 + 1/100 + 4 + 1/10 + 7 + 7/1000, (b) 98/100, and (c) 5/100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), group whole parts: 2 + 4 + 7 = 13.\nStep 2: Group fractional parts: 1/10 + 1/100 + 7/1000 = 0.1 + 0.01 + 0.007 = 0.117. So (a) = 13.117.\nStep 3: For (b), 98/100 = 0.98.\nStep 4: For (c), 5/100 = 0.05.\nAnswer: (a) 13.117, (b) 0.98, (c) 0.05.",
                'options' => [
                    ['(a) 13.117, (b) 0.98, (c) 0.05', true],
                    ['(a) 13.17, (b) 0.98, (c) 0.5', false],
                    ['(a) 13.117, (b) 9.8, (c) 0.05', false],
                    ['(a) 13.017, (b) 0.98, (c) 0.05', false],
                ],
            ],
            [
                'name' => '[Board S1] Convert the following measurements as directed: (a) 2036 mm into cm, (b) 207 cm into m, (c) 1560 g into kg.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) Divide mm by 10 to get cm: 2036 ÷ 10 = 203.6 cm.\nStep 2: (b) Divide cm by 100 to get m: 207 ÷ 100 = 2.07 m.\nStep 3: (c) Divide g by 1000 to get kg: 1560 ÷ 1000 = 1.56 kg.\nAnswer: 203.6 cm, 2.07 m, 1.56 kg.",
                'options' => [
                    ['203.6 cm, 2.07 m, 1.56 kg', true],
                    ['20.36 cm, 20.7 m, 15.6 kg', false],
                    ['203.6 cm, 2.7 m, 1.56 kg', false],
                    ['20360 cm, 2.07 m, 0.156 kg', false],
                ],
            ],
            [
                'name' => '[Board S1] Arrange the following decimals in descending order: 11.01, 1.011, 1.101, 11.10, 1.01.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Pad with zeros to 3 decimal places: 11.010, 1.011, 1.101, 11.100, 1.010.\nStep 2: Compare whole parts: 11.100 and 11.010 are largest, with 11.100 > 11.010.\nStep 3: Among the numbers with whole part 1: 1.101 > 1.011 > 1.010.\nStep 4: Write in descending order: 11.10, 11.01, 1.101, 1.011, 1.01.\nAnswer: 11.10, 11.01, 1.101, 1.011, 1.01.",
                'options' => [
                    ['11.10, 11.01, 1.101, 1.011, 1.01', true],
                    ['11.10, 11.01, 1.011, 1.101, 1.01', false],
                    ['11.01, 11.10, 1.101, 1.011, 1.01', false],
                    ['1.01, 1.011, 1.101, 11.01, 11.10', false],
                ],
            ],
            [
                'name' => '[Board S1] Using the digits 1, 4, 0, 8, 6 each exactly once, form: (a) the decimal number closest to 30, and (b) the smallest decimal number between 100 and 1000.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), there is no 2 or 3 among {1, 4, 0, 8, 6}. We can check numbers just above 30 (starting with 40...) and just below 30 (starting with 18...).\nStep 2: Smallest above 30 is 40.168 (distance = 10.168). Largest below 30 is 18.640 (distance = 11.360).\nStep 3: Since 10.168 < 11.360, the closest to 30 is 40.168.\nStep 4: For (b), to be between 100 and 1000, the integer part must have 3 digits. Using the smallest digits in ascending order from left gives 104.68.\nAnswer: (a) 40.168, (b) 104.68.",
                'options' => [
                    ['(a) 40.168, (b) 104.68', true],
                    ['(a) 18.640, (b) 104.68', false],
                    ['(a) 40.168, (b) 106.48', false],
                    ['(a) 41.068, (b) 140.68', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Mahi purchases 0.25 kg beans, 0.3 kg onions, 0.5 kg potatoes, 0.2 kg brinjal, and 0.05 kg chillies. Find the total weight of her bag. If her bag can hold at most 2 kg, how much more weight can she add?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Write all weights with 2 decimal places: 0.25 kg, 0.30 kg, 0.50 kg, 0.20 kg, 0.05 kg.\nStep 2: Add them: 0.25 + 0.30 = 0.55 kg.\nStep 3: 0.55 + 0.50 = 1.05 kg.\nStep 4: 1.05 + 0.20 + 0.05 = 1.30 kg (1.3 kg).\nStep 5: Remaining capacity = 2.00 − 1.30 = 0.70 kg (0.7 kg).\nAnswer: Total weight = 1.3 kg; additional weight = 0.7 kg.",
                'options' => [
                    ['Total weight = 1.3 kg; additional weight = 0.7 kg', true],
                    ['Total weight = 1.25 kg; additional weight = 0.75 kg', false],
                    ['Total weight = 1.35 kg; additional weight = 0.65 kg', false],
                    ['Total weight = 1.4 kg; additional weight = 0.6 kg', false],
                ],
            ],
            [
                'name' => '[Board S1] Pinto needs 25 L of milk for a 6-day week. On the first 3 days he receives 3.79 L, 4.2 L, and 4.25 L. How much milk has he received in the first 3 days, and how much more does he need for the remaining 3 days?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Convert all quantities to 2 decimal places: 3.79 L, 4.20 L, 4.25 L.\nStep 2: Add the milk received in the first 3 days: 3.79 + 4.20 = 7.99 L.\nStep 3: 7.99 + 4.25 = 12.24 L.\nStep 4: Subtract from total requirement 25.00 L: 25.00 − 12.24 = 12.76 L.\nAnswer: Received = 12.24 L; needed = 12.76 L.",
                'options' => [
                    ['Received = 12.24 L; needed = 12.76 L', true],
                    ['Received = 12.14 L; needed = 12.86 L', false],
                    ['Received = 12.24 L; needed = 13.76 L', false],
                    ['Received = 11.24 L; needed = 13.76 L', false],
                ],
            ],
            [
                'name' => '[Board S1] Compute the following sums and differences: (a) 75.345 + 86.691, (b) 84.691 − 77.345, (c) 17 − 16.198, and (d) 34.505 − 18.1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 75.345 + 86.691: thousandths 5+1=6; hundredths 4+9=13; tenths 3+6+1=10; units 5+6+1=12; tens 7+8+1=16 → 162.036.\nStep 2: (b) 84.691 − 77.345: 691−345=346 thousandths; 84−77=7 → 7.346.\nStep 3: (c) 17.000 − 16.198 = 0.802.\nStep 4: (d) 34.505 − 18.100 = 16.405.\nAnswer: (a) 162.036, (b) 7.346, (c) 0.802, (d) 16.405.",
                'options' => [
                    ['(a) 162.036, (b) 7.346, (c) 0.802, (d) 16.405', true],
                    ['(a) 161.036, (b) 7.346, (c) 0.902, (d) 16.405', false],
                    ['(a) 162.036, (b) 7.446, (c) 0.802, (d) 16.305', false],
                    ['(a) 162.036, (b) 7.346, (c) 1.802, (d) 15.405', false],
                ],
            ],
            [
                'name' => '[Board S1] Observe the pattern and find the next two terms: (a) 5.5, 6.4, 6.39, 7.29, 7.28, 8.18, 8.17, ___, ___. Also find the next two terms of (b) 13.05, 13.00, 12.95, ___, ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In sequence (a), look at consecutive differences: 5.5 + 0.9 = 6.4; 6.4 − 0.01 = 6.39; 6.39 + 0.9 = 7.29; 7.29 − 0.01 = 7.28; 7.28 + 0.9 = 8.18; 8.18 − 0.01 = 8.17.\nStep 2: The alternating rule is +0.9, then −0.01.\nStep 3: Next terms for (a): 8.17 + 0.9 = 9.07, and 9.07 − 0.01 = 9.06.\nStep 4: In sequence (b), each term decreases by 0.05.\nStep 5: Next terms for (b): 12.95 − 0.05 = 12.90, and 12.90 − 0.05 = 12.85.\nAnswer: (a) 9.07, 9.06; (b) 12.90, 12.85.",
                'options' => [
                    ['(a) 9.07, 9.06; (b) 12.90, 12.85', true],
                    ['(a) 9.17, 9.16; (b) 12.90, 12.85', false],
                    ['(a) 9.07, 9.06; (b) 12.85, 12.80', false],
                    ['(a) 8.27, 8.26; (b) 12.90, 12.85', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Indian Railways Travel Insurance): Indian Railways offers optional travel insurance to passengers for ₹0.45 per passenger. If 1,00,000 passengers opt for this insurance on a given day, what is the total insurance amount collected? Also, how much is ₹0.45 in paise, and what would 2,00,000 passengers pay?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Cost per passenger = ₹0.45 = 45 paise.\nStep 2: For 1,00,000 passengers, total amount = 1,00,000 × ₹0.45 = ₹45,000.\nStep 3: For 2,00,000 passengers, total amount = 2 × ₹45,000 = ₹90,000.\nAnswer: ₹45,000 collected; 45 paise per passenger; ₹90,000 for 2,00,000 passengers.",
                'options' => [
                    ['₹45,000; 45 paise; ₹90,000', true],
                    ['₹4,500; 45 paise; ₹9,000', false],
                    ['₹45,000; 4.5 paise; ₹90,000', false],
                    ['₹4,50,000; 45 paise; ₹9,00,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Rice Heap Weighing): A farmer separates a sack of rice into 5 heaps weighing 10 kg, 1 kg, 0.1 kg, 0.01 kg, and 0.001 kg respectively. What is the total weight of the rice in kg, and what is the weight of the smallest heap in grams?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Add all 5 heaps: 10 + 1 + 0.1 + 0.01 + 0.001.\nStep 2: Total weight = 11.111 kg.\nStep 3: The smallest heap is 0.001 kg.\nStep 4: Since 1 kg = 1000 g, 0.001 kg = 0.001 × 1000 = 1 g.\nAnswer: Total weight = 11.111 kg; smallest heap = 1 g.",
                'options' => [
                    ['Total weight = 11.111 kg; smallest heap = 1 g', true],
                    ['Total weight = 11.111 kg; smallest heap = 10 g', false],
                    ['Total weight = 11.101 kg; smallest heap = 1 g', false],
                    ['Total weight = 10.111 kg; smallest heap = 0.1 g', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Decimal Disasters & Unit Conversion): In 1983, an Air Canada Boeing 767 ran out of fuel mid-flight because the crew calculated 22,300 pounds of fuel instead of 22,300 kg. Given 1 pound ≈ 0.453 kg, approximately how many kg of fuel did 22,300 pounds equal, and how does a 0.5 mg dose compare to a prescribed 0.05 mg dose?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Convert 22,300 pounds to kg: 22,300 × 0.453 = 10,101.9 kg (about 10,102 kg), which is less than half of 22,300 kg.\nStep 2: Compare 0.5 mg and 0.05 mg: 0.5 ÷ 0.05 = 10.\nStep 3: Thus, 0.5 mg is 10 times the prescribed 0.05 mg dose.\nAnswer: ≈ 10,101.9 kg; 0.5 mg is 10 times 0.05 mg.",
                'options' => [
                    ['≈ 10,101.9 kg; 0.5 mg is 10 times 0.05 mg', true],
                    ['≈ 49,227 kg; 0.5 mg is 10 times 0.05 mg', false],
                    ['≈ 10,101.9 kg; 0.5 mg is 100 times 0.05 mg', false],
                    ['≈ 10,101.9 kg; 0.5 mg is 2 times 0.05 mg', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Peek Beyond the Point, Board Set-1', $questionsData);
    }

    /**
     * Persist exam, questions, answers, and pivots atomically.
     */
    private function seedExam(
        User $admin,
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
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
