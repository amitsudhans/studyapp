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

class Class8MathsChapter3DecimalsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 3: A Peek Beyond the Point.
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
                'name' => '[Board S5] A screw is 3 2/10 cm long. How is it read in words?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The whole part is 3 ('three').\nStep 2: The fractional part is 2/10 ('two-tenth').\nStep 3: Together, it is read as 'three and two-tenth cm'.\nAnswer: Three and two-tenth cm.",
                'options' => [
                    ['Three and two-tenth cm', true],
                    ['Thirty-two cm', false],
                    ['Three and two-hundredth cm', false],
                    ['Two and three-tenth cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following represents 155/100 in mixed fraction form?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 155/100 = 100/100 + 55/100 = 1 + 55/100.\nStep 2: Dividing 55 and 100 by 5 gives 11/20, or as a hundredths mixed fraction 1 55/100 (1.55).\nAnswer: 1 55/100.",
                'options' => [
                    ['1 55/100', true],
                    ['15 5/100', false],
                    ['1 5/10', false],
                    ['1 5/100', false],
                ],
            ],
            [
                'name' => '[Board S5] What is 240/100 equal to in tenths?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Divide numerator and denominator of 240/100 by 10.\nStep 2: 240/100 = 24/10 = 2 4/10 (or 2.4).\nAnswer: 24/10.",
                'options' => [
                    ['24/10', true],
                    ['240/10', false],
                    ['2.4/10', false],
                    ['24/100', false],
                ],
            ],
            [
                'name' => '[Board S5] Which is the longest among 65/10 15/100, 6 5/10, 5 7/100, and 6 6/10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert 65/10 15/100: 65/10 = 6.5 and 15/100 = 0.15, so 6.5 + 0.15 = 6.65.\nStep 2: Compare with 6.50, 5.07, and 6.60.\nStep 3: 6.65 is the largest.\nAnswer: 65/10 15/100.",
                'options' => [
                    ['65/10 15/100', true],
                    ['6 6/10', false],
                    ['6 5/10', false],
                    ['5 7/100', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the decimal form of 5/100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 5/100 has 0 units, 0 tenths, and 5 hundredths.\nStep 2: Write as 0.05.\nAnswer: 0.05.",
                'options' => [
                    ['0.05', true],
                    ['0.5', false],
                    ['0.005', false],
                    ['5.0', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the decimal form of 1/10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1/10 has 0 units and 1 tenth.\nStep 2: Write as 0.1.\nAnswer: 0.1.",
                'options' => [
                    ['0.1', true],
                    ['0.01', false],
                    ['1.0', false],
                    ['0.001', false],
                ],
            ],
            [
                'name' => '[Board S5] Convert 70 mm into centimetres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 cm = 10 mm.\nStep 2: 70 mm = 70 ÷ 10 = 7.0 cm.\nAnswer: 7.0 cm.",
                'options' => [
                    ['7.0 cm', true],
                    ['0.7 cm', false],
                    ['700 cm', false],
                    ['0.07 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Express 207 cm in metres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 m = 100 cm.\nStep 2: 207 cm = 207 ÷ 100 = 2.07 m.\nAnswer: 2.07 m.",
                'options' => [
                    ['2.07 m', true],
                    ['2.7 m', false],
                    ['20.7 m', false],
                    ['0.207 m', false],
                ],
            ],
            [
                'name' => '[Board S5] How many grams are in 0.465 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 kg = 1000 g.\nStep 2: 0.465 × 1000 = 465 g.\nAnswer: 465 g.",
                'options' => [
                    ['465 g', true],
                    ['46.5 g', false],
                    ['4650 g', false],
                    ['4.65 g', false],
                ],
            ],
            [
                'name' => '[Board S5] Express ₹0.36 in paise.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 rupee = 100 paise.\nStep 2: 0.36 × 100 = 36 paise.\nAnswer: 36 paise.",
                'options' => [
                    ['36 paise', true],
                    ['3.6 paise', false],
                    ['360 paise', false],
                    ['0.36 paise', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following decimals is the largest: 0.2, 0.02, 0.002, or 0.199?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Pad to 3 decimal places: 0.200, 0.020, 0.002, 0.199.\nStep 2: Comparing 200, 20, 2, and 199 thousandths, 0.200 (0.2) is the largest.\nAnswer: 0.2.",
                'options' => [
                    ['0.2', true],
                    ['0.199', false],
                    ['0.02', false],
                    ['0.002', false],
                ],
            ],
            [
                'name' => '[Board S5] On a number line, which number lies between 8.0 and 8.1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Numbers between 8.00 and 8.10 have 8 units and 0 tenths, with hundredths 1 to 9.\nStep 2: Among the options, 8.05 lies strictly between 8.0 and 8.1.\nAnswer: 8.05.",
                'options' => [
                    ['8.05', true],
                    ['8.15', false],
                    ['7.95', false],
                    ['8.50', false],
                ],
            ],
            [
                'name' => '[Board S5] What is 29.19 + 9.91?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Hundredths: 9 + 1 = 10 (0, carry 1).\nStep 2: Tenths: 1 + 9 + 1 = 11 (1, carry 1).\nStep 3: Units: 9 + 9 + 1 = 19 (9, carry 1); Tens: 2 + 1 = 3.\nStep 4: Sum = 39.10.\nAnswer: 39.10.",
                'options' => [
                    ['39.10', true],
                    ['38.10', false],
                    ['39.00', false],
                    ['39.20', false],
                ],
            ],
            [
                'name' => '[Board S5] What is 17 − 16.198?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 17 as 17.000.\nStep 2: 17.000 − 16.198 = 0.802.\nAnswer: 0.802.",
                'options' => [
                    ['0.802', true],
                    ['0.902', false],
                    ['1.802', false],
                    ['0.812', false],
                ],
            ],
            [
                'name' => '[Board S5] What is 1/2 expressed as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1/2 = 5/10 = 0.5.\nAnswer: 0.5.",
                'options' => [
                    ['0.5', true],
                    ['0.2', false],
                    ['0.05', false],
                    ['1.2', false],
                ],
            ],
            [
                'name' => '[Board S5] Which European mathematician used a comma (,) as the decimal separator?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: François Viète used the comma (,) as the decimal separator, whereas John Napier and Christopher Clavius used the point (.).\nAnswer: François Viète.",
                'options' => [
                    ['François Viète', true],
                    ['John Napier', false],
                    ['Christopher Clavius', false],
                    ['Abūl Ḥassan al-Uqlīdisī', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of 6 + 7/10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 6 + 7/10 = 6.7.\nAnswer: 6.7.",
                'options' => [
                    ['6.7', true],
                    ['6.07', false],
                    ['0.67', false],
                    ['67.0', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is equal to 2.02?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2.02 = 2 + 2/100 = 200/100 + 2/100 = 202/100.\nAnswer: 202/100.",
                'options' => [
                    ['202/100', true],
                    ['202/10', false],
                    ['22/100', false],
                    ['202/1000', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): 1.23 is less than 1.32. Reason (R): Both numbers have 1 in the units place, and in the tenths place 2 is less than 3.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 1.23 < 1.32 is true.\nStep 2: Check Reason (R): Units digits are equal (1 = 1), and tenths digits satisfy 2 < 3, so 1.23 < 1.32. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): 100 thousandths make 1 whole unit. Reason (R): 1 whole unit equals 1000 thousandths.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 100 thousandths = 100/1000 = 1/10 (1 tenth), NOT 1 whole unit. Thus A is false.\nStep 2: Check Reason (R): 1 whole unit = 1000/1000 = 1000 thousandths. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the missing terms in the sequence: 8 2/10, 8 7/10, 9 2/10, 9 7/10, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Common difference = 8 7/10 − 8 2/10 = +5/10.\nStep 2: 9 7/10 + 5/10 = 9 + 12/10 = 10 2/10.\nStep 3: 10 2/10 + 5/10 = 10 7/10.\nAnswer: 10 2/10, 10 7/10.",
                'options' => [
                    ['10 2/10, 10 7/10', true],
                    ['10 1/10, 10 6/10', false],
                    ['10 3/10, 10 8/10', false],
                    ['10, 10 5/10', false],
                ],
            ],
            [
                'name' => '[Board S5] Express 1 1/10 4/100 as a single mixed fraction in hundredths and as a decimal.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 1/10 = 10/100.\nStep 2: 10/100 + 4/100 = 14/100.\nStep 3: Mixed fraction = 1 14/100; decimal = 1.14.\nAnswer: 1 14/100 and 1.14.",
                'options' => [
                    ['1 14/100 and 1.14', true],
                    ['1 41/100 and 1.41', false],
                    ['1 14/10 and 1.14', false],
                    ['1 4/100 and 1.04', false],
                ],
            ],
            [
                'name' => '[Board S5] Convert 1.2 cm into mm and 0.36 m into cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 1.2 cm = 1.2 × 10 = 12 mm.\nStep 2: 0.36 m = 0.36 × 100 = 36 cm.\nAnswer: 12 mm and 36 cm.",
                'options' => [
                    ['12 mm and 36 cm', true],
                    ['120 mm and 3.6 cm', false],
                    ['1.2 mm and 36 cm', false],
                    ['12 mm and 360 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Write 0.34 and 0.8 as fractions in hundredths/tenths, and convert 3/4 into a decimal.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 0.34 = 34/100 = 3/10 + 4/100.\nStep 2: 0.8 = 8/10.\nStep 3: 3/4 = 75/100 = 0.75.\nAnswer: 34/100, 8/10, and 0.75.",
                'options' => [
                    ['34/100, 8/10, and 0.75', true],
                    ['34/10, 8/100, and 0.75', false],
                    ['34/100, 8/10, and 0.34', false],
                    ['3/100, 8/10, and 0.75', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate 6.236 + 0.487 and 5.3 + 2.6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 6.236 + 0.487 = 6.723.\nStep 2: 5.3 + 2.6 = 7.9.\nAnswer: 6.723 and 7.9.",
                'options' => [
                    ['6.723 and 7.9', true],
                    ['6.623 and 7.9', false],
                    ['6.723 and 8.9', false],
                    ['6.713 and 7.9', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Arrange the following in ascending order: 4/10, 9/10, 1 7/10, 6 7/10, 7 6/10, 10 5/10, 130/10, 13 1/10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Convert to decimals: 0.4, 0.9, 1.7, 6.7, 7.6, 10.5, 13.0, 13.1.\nStep 2: They are already in strictly increasing order.\nStep 3: Ascending order: 4/10 < 9/10 < 1 7/10 < 6 7/10 < 7 6/10 < 10 5/10 < 130/10 < 13 1/10.\nAnswer: 4/10 < 9/10 < 1 7/10 < 6 7/10 < 7 6/10 < 10 5/10 < 130/10 < 13 1/10.",
                'options' => [
                    ['4/10 < 9/10 < 1 7/10 < 6 7/10 < 7 6/10 < 10 5/10 < 130/10 < 13 1/10', true],
                    ['4/10 < 9/10 < 1 7/10 < 6 7/10 < 7 6/10 < 10 5/10 < 13 1/10 < 130/10', false],
                    ['9/10 < 4/10 < 1 7/10 < 6 7/10 < 7 6/10 < 10 5/10 < 130/10 < 13 1/10', false],
                    ['4/10 < 1 7/10 < 9/10 < 6 7/10 < 7 6/10 < 10 5/10 < 130/10 < 13 1/10', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: (a) 15 3/10 4/100 + 2 6/10 8/100, and (b) 12 6/10 2/100 − 9/10 9/100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 15.34 + 2.68 = 18.02.\nStep 2: (b) 12.62 − 0.99 = 11.63.\nAnswer: 18.02 and 11.63.",
                'options' => [
                    ['18.02 and 11.63', true],
                    ['18.02 and 11.73', false],
                    ['17.92 and 11.63', false],
                    ['18.12 and 11.63', false],
                ],
            ],
            [
                'name' => '[Board S5] Convert: (a) 5.6 cm to mm, (b) 1.56 kg to g, and (c) ₹2.50 to paise.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 5.6 cm × 10 = 56 mm.\nStep 2: (b) 1.56 kg × 1000 = 1560 g.\nStep 3: (c) ₹2.50 × 100 = 250 paise.\nAnswer: 56 mm, 1560 g, 250 paise.",
                'options' => [
                    ['56 mm, 1560 g, 250 paise', true],
                    ['560 mm, 156 g, 250 paise', false],
                    ['56 mm, 1560 g, 25 paise', false],
                    ['5.6 mm, 1560 g, 250 paise', false],
                ],
            ],
            [
                'name' => '[Board S5] On a number line between 6 and 10, boxes a, b, and c are located at 6, 7.5, and 9.5; and boxes d and e between 8.0 and 8.1 are at 8.01 and 8.05. Find (b − a) + (c − b) and (e − d).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: b − a = 7.5 − 6 = 1.5.\nStep 2: c − b = 9.5 − 7.5 = 2.0.\nStep 3: (b − a) + (c − b) = 1.5 + 2.0 = 3.5 (which equals c − a = 9.5 − 6).\nStep 4: e − d = 8.05 − 8.01 = 0.04.\nAnswer: 3.5 and 0.04.",
                'options' => [
                    ['3.5 and 0.04', true],
                    ['3.5 and 0.4', false],
                    ['2.5 and 0.04', false],
                    ['3.5 and 0.05', false],
                ],
            ],
            [
                'name' => '[Board S5] Arrange in descending order: 1.01, 1.011, 1.101, 11.01, 11.10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Pad to 3 decimal places: 1.010, 1.011, 1.101, 11.010, 11.100.\nStep 2: Largest is 11.100, followed by 11.010.\nStep 3: Next are 1.101 > 1.011 > 1.010.\nStep 4: Descending order: 11.10, 11.01, 1.101, 1.011, 1.01.\nAnswer: 11.10, 11.01, 1.101, 1.011, 1.01.",
                'options' => [
                    ['11.10, 11.01, 1.101, 1.011, 1.01', true],
                    ['11.01, 11.10, 1.101, 1.011, 1.01', false],
                    ['11.10, 11.01, 1.011, 1.101, 1.01', false],
                    ['1.01, 1.011, 1.101, 11.01, 11.10', false],
                ],
            ],
            [
                'name' => '[Board S5] Subtract: (a) 4 4/100 from 7 7/100, (b) 5 3/100 from 8 6/100, and (c) 18.1 from 34.505.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 7.07 − 4.04 = 3.03.\nStep 2: (b) 8.06 − 5.03 = 3.03.\nStep 3: (c) 34.505 − 18.100 = 16.405.\nAnswer: (a) 3.03, (b) 3.03, (c) 16.405.",
                'options' => [
                    ['(a) 3.03, (b) 3.03, (c) 16.405', true],
                    ['(a) 3.30, (b) 3.03, (c) 16.405', false],
                    ['(a) 3.03, (b) 3.30, (c) 16.305', false],
                    ['(a) 3.03, (b) 3.03, (c) 15.405', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A cyclist rides 14.35 km on Monday, 18.6 km on Tuesday, and 12.05 km on Wednesday. Find the total distance covered. If the target for the week is 60 km, how much more must she ride?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Pad to 2 decimal places: 14.35 km, 18.60 km, 12.05 km.\nStep 2: Add Monday and Tuesday: 14.35 + 18.60 = 32.95 km.\nStep 3: Add Wednesday: 32.95 + 12.05 = 45.00 km.\nStep 4: Remaining distance = 60.00 − 45.00 = 15.00 km.\nAnswer: Total = 45 km; remaining = 15 km.",
                'options' => [
                    ['Total = 45 km; remaining = 15 km', true],
                    ['Total = 44 km; remaining = 16 km', false],
                    ['Total = 45.5 km; remaining = 14.5 km', false],
                    ['Total = 46 km; remaining = 14 km', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the missing values in the sequences: (a) 4.4, 4.8, 5.2, 5.6, 6.0, ___, ___, ___ and (b) 25.75, 26.25, 26.75, ___, ___, ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In (a), common difference = +0.4.\nStep 2: Next three terms for (a): 6.4, 6.8, 7.2.\nStep 3: In (b), common difference = +0.50.\nStep 4: Next three terms for (b): 27.25, 27.75, 28.25.\nAnswer: (a) 6.4, 6.8, 7.2; (b) 27.25, 27.75, 28.25.",
                'options' => [
                    ['(a) 6.4, 6.8, 7.2; (b) 27.25, 27.75, 28.25', true],
                    ['(a) 6.4, 6.8, 7.2; (b) 27.00, 27.50, 28.00', false],
                    ['(a) 6.2, 6.4, 6.6; (b) 27.25, 27.75, 28.25', false],
                    ['(a) 6.4, 6.8, 7.2; (b) 27.50, 28.00, 28.50', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: (a) 75.345 + 86.691, (b) 84.691 − 77.345, (c) 29.19 + 9.91, and (d) 9.9 − 9.09.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 75.345 + 86.691 = 162.036.\nStep 2: (b) 84.691 − 77.345 = 7.346.\nStep 3: (c) 29.19 + 9.91 = 39.10.\nStep 4: (d) 9.90 − 9.09 = 0.81.\nAnswer: (a) 162.036, (b) 7.346, (c) 39.10, (d) 0.81.",
                'options' => [
                    ['(a) 162.036, (b) 7.346, (c) 39.10, (d) 0.81', true],
                    ['(a) 162.036, (b) 7.346, (c) 38.10, (d) 0.81', false],
                    ['(a) 161.036, (b) 7.346, (c) 39.10, (d) 0.90', false],
                    ['(a) 162.036, (b) 7.446, (c) 39.10, (d) 0.81', false],
                ],
            ],
            [
                'name' => '[Board S5] Using the digits 1, 4, 0, 8, 6 each once, find: (a) the largest decimal number less than 10, (b) the smallest decimal number greater than 10, and (c) their sum.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Largest decimal number less than 10 puts 8 in the units place and remaining digits in descending order: 8.6410.\nStep 2: Smallest decimal number greater than 10 puts 1 and 0 in the tens and units places (10) and remaining digits in ascending order: 10.468.\nStep 3: Add: 8.6410 + 10.4680 = 19.109.\nAnswer: (a) 8.6410, (b) 10.468, (c) 19.109.",
                'options' => [
                    ['(a) 8.6410, (b) 10.468, (c) 19.109', true],
                    ['(a) 8.6410, (b) 10.648, (c) 19.289', false],
                    ['(a) 8.6401, (b) 10.468, (c) 19.1081', false],
                    ['(a) 6.8410, (b) 10.468, (c) 17.309', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Mustard Seed & Micro-measurements): A mustard seed has diameter between 1 mm and 2 mm, and a human hair is about 0.1 mm thick. How many human hairs placed side by side equal a 1.5 mm mustard seed, and what is 1.5 mm in metres?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Number of 0.1 mm hairs in 1.5 mm = 1.5 ÷ 0.1 = 15 hairs.\nStep 2: Since 1 m = 1000 mm, 1.5 mm = 1.5 ÷ 1000 = 0.0015 m.\nAnswer: 15 hairs; 0.0015 m.",
                'options' => [
                    ['15 hairs; 0.0015 m', true],
                    ['150 hairs; 0.0015 m', false],
                    ['15 hairs; 0.015 m', false],
                    ['1.5 hairs; 0.0015 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Place Value Table): Complete the decimal values for: (i) 0 units + 9 tenths + 8 hundredths, (ii) 0 units + 0 tenths + 5 hundredths, and (iii) 10 units + 5 tenths. Find the sum of all three.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: (i) = 0.98.\nStep 2: (ii) = 0.05.\nStep 3: (iii) = 10.50.\nStep 4: Sum = 0.98 + 0.05 + 10.50 = 11.53.\nAnswer: 0.98, 0.05, 10.5; sum = 11.53.",
                'options' => [
                    ['0.98, 0.05, 10.5; sum = 11.53', true],
                    ['0.98, 0.50, 10.5; sum = 11.98', false],
                    ['0.98, 0.05, 10.5; sum = 11.43', false],
                    ['9.8, 0.05, 10.5; sum = 20.35', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Shopping Bill & Change): Aarav buys a notebook for ₹45.75, a pen for ₹18.50, and an eraser for ₹6.25. If he gives a ₹100 note to the shopkeeper, what is his total bill and how much change does he receive?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Add the prices: 45.75 + 18.50 = 64.25.\nStep 2: 64.25 + 6.25 = ₹70.50.\nStep 3: Subtract from ₹100.00: 100.00 − 70.50 = ₹29.50.\nAnswer: Total bill = ₹70.50; change = ₹29.50.",
                'options' => [
                    ['Total bill = ₹70.50; change = ₹29.50', true],
                    ['Total bill = ₹70.25; change = ₹29.75', false],
                    ['Total bill = ₹71.50; change = ₹28.50', false],
                    ['Total bill = ₹69.50; change = ₹30.50', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Peek Beyond the Point, Board Set-5', $questionsData);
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
