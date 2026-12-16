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

class Class8MathsChapter3DecimalsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 3: A Peek Beyond the Point.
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
                'name' => '[Board S2] A USB cable measures 4 8/10 units. How many one-tenths long is the cable?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each whole unit equals 10 one-tenths.\nStep 2: 4 whole units = 4 × 10 = 40 one-tenths.\nStep 3: Add 8 one-tenths: 40 + 8 = 48 one-tenths.\nAnswer: 48.",
                'options' => [
                    ['48', true],
                    ['40', false],
                    ['12', false],
                    ['480', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is equal to 41/10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Divide 41 by 10: 41 = 4 × 10 + 1.\nStep 2: Thus 41/10 = 4 + 1/10 = 4 1/10.\nAnswer: 4 1/10.",
                'options' => [
                    ['4 1/10', true],
                    ['41 1/10', false],
                    ['4/10', false],
                    ['1 4/10', false],
                ],
            ],
            [
                'name' => '[Board S2] When a paper strip of length 8 9/10 units is folded in half, what is the length of each half?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Half of 8 units = 4 units.\nStep 2: Half of 9/10 = 4/10 + half of 1/10.\nStep 3: Half of 1/10 is 5/100.\nStep 4: Combining gives 4 + 4/10 + 5/100 = 4 45/100 (or 4.45).\nAnswer: 4 45/100.",
                'options' => [
                    ['4 45/100', true],
                    ['4 4/10', false],
                    ['4 5/10', false],
                    ['4 9/100', false],
                ],
            ],
            [
                'name' => '[Board S2] How many one-hundredths make 1 whole unit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 unit = 10 tenths.\nStep 2: 1 tenth = 10 hundredths.\nStep 3: Therefore, 1 unit = 10 × 10 = 100 one-hundredths.\nAnswer: 100.",
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['1000', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S2] Which is the shortest among 33/100, 3/10, 3/100, and 3 3/100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert to decimals: 33/100 = 0.33, 3/10 = 0.30, 3/100 = 0.03, 3 3/100 = 3.03.\nStep 2: Comparing 0.33, 0.30, 0.03, and 3.03, the smallest is 0.03 = 3/100.\nAnswer: 3/100.",
                'options' => [
                    ['3/100', true],
                    ['3/10', false],
                    ['33/100', false],
                    ['3 3/100', false],
                ],
            ],
            [
                'name' => '[Board S2] How many thousandths make 1 tenth?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 tenth = 1/10.\nStep 2: Multiply numerator and denominator by 100: (1 × 100)/(10 × 100) = 100/1000.\nStep 3: Thus, 100 thousandths make 1 tenth.\nAnswer: 100.",
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['1000', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 105 tenths written as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 105 tenths = 105/10.\nStep 2: 105/10 = 100/10 + 5/10 = 10 + 0.5 = 10.5.\nAnswer: 10.5.",
                'options' => [
                    ['10.5', true],
                    ['1.05', false],
                    ['0.105', false],
                    ['105.0', false],
                ],
            ],
            [
                'name' => '[Board S2] Convert 5.6 cm into millimetres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 cm = 10 mm.\nStep 2: Multiply 5.6 by 10: 5.6 × 10 = 56 mm.\nAnswer: 56 mm.",
                'options' => [
                    ['56 mm', true],
                    ['0.56 mm', false],
                    ['560 mm', false],
                    ['5.06 mm', false],
                ],
            ],
            [
                'name' => '[Board S2] Express 4 cm in metres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 m = 100 cm, so 1 cm = 0.01 m.\nStep 2: Therefore, 4 cm = 4/100 m = 0.04 m.\nAnswer: 0.04 m.",
                'options' => [
                    ['0.04 m', true],
                    ['0.4 m', false],
                    ['0.004 m', false],
                    ['400 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Express 68 g in kilograms.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 kg = 1000 g, so 1 g = 0.001 kg.\nStep 2: 68 g = 68/1000 kg = 0.068 kg.\nAnswer: 0.068 kg.",
                'options' => [
                    ['0.068 kg', true],
                    ['0.68 kg', false],
                    ['6.8 kg', false],
                    ['0.0068 kg', false],
                ],
            ],
            [
                'name' => '[Board S2] How many rupees is 5 paise?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 rupee = 100 paise.\nStep 2: 5 paise = 5/100 rupee = ₹0.05.\nAnswer: ₹0.05.",
                'options' => [
                    ['₹0.05', true],
                    ['₹0.50', false],
                    ['₹0.005', false],
                    ['₹5.00', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is NOT equal to 4.5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 4.50 and 04.50 and 4.500 all represent 4 + 5/10 = 4.5.\nStep 2: 4.05 represents 4 + 5/100, which is smaller than 4.5.\nAnswer: 4.05.",
                'options' => [
                    ['4.05', true],
                    ['4.50', false],
                    ['04.50', false],
                    ['4.500', false],
                ],
            ],
            [
                'name' => '[Board S2] Which number is closest to 4 among 3.56, 3.65, 3.099, and 3.49?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: All given numbers are less than 4, so the largest one among them is closest to 4.\nStep 2: Comparing 3.560, 3.650, 3.099, and 3.490, the largest is 3.650 = 3.65.\nStep 3: Its distance from 4 is 4 − 3.65 = 0.35.\nAnswer: 3.65.",
                'options' => [
                    ['3.65', true],
                    ['3.56', false],
                    ['3.099', false],
                    ['3.49', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 0.934 + 0.6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 0.6 as 0.600 to align decimal places.\nStep 2: Add: 0.934 + 0.600 = 1.534.\nAnswer: 1.534.",
                'options' => [
                    ['1.534', true],
                    ['0.940', false],
                    ['1.000', false],
                    ['0.994', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 9.9 − 9.09?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 9.9 as 9.90.\nStep 2: Subtract 9.09 from 9.90: 90 hundredths − 9 hundredths = 81 hundredths; 9 − 9 = 0.\nStep 3: Result = 0.81.\nAnswer: 0.81.",
                'options' => [
                    ['0.81', true],
                    ['0.90', false],
                    ['0.09', false],
                    ['0.18', false],
                ],
            ],
            [
                'name' => '[Board S2] In cricket, what does 5.5 overs mean?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In cricket notation, the digit before the dot shows completed overs (5 overs) and the digit after the dot shows balls bowled in the current 6-ball over (5 balls).\nStep 2: Since 1 over = 6 balls, 5.5 overs means 5 overs and 5 balls (which is 5 5/6 overs, not 5 1/2 overs).\nAnswer: 5 overs and 5 balls.",
                'options' => [
                    ['5 overs and 5 balls', true],
                    ['5 overs and 3 balls', false],
                    ['55 balls total', false],
                    ['5 overs and half an over', false],
                ],
            ],
            [
                'name' => '[Board S2] Which fraction equals 0.25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 0.25 = 25/100.\nStep 2: Divide numerator and denominator by 25: 25/100 = 1/4.\nAnswer: 1/4.",
                'options' => [
                    ['1/4', true],
                    ['1/5', false],
                    ['1/2', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S2] Who wrote Kitāb al-Fuṣūl fī al-Ḥisāb al Hindī around 950 CE, one of the earliest surviving works using decimal fractions?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Around 950 CE, Abūl Ḥassan al-Uqlīdisī wrote Kitāb al-Fuṣūl fī al-Ḥisāb al Hindī.\nStep 2: It is one of the earliest surviving texts using decimal fractions.\nAnswer: Abūl Ḥassan al-Uqlīdisī.",
                'options' => [
                    ['Abūl Ḥassan al-Uqlīdisī', true],
                    ['John Napier', false],
                    ['François Viète', false],
                    ['Christopher Clavius', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 1.009 is less than 1.090. Reason (R): In the hundredths place, 0 is less than 9.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Comparing 1.009 and 1.090, both have 1 unit and 0 tenths.\nStep 2: In the hundredths place, 1.009 has 0 while 1.090 has 9. Since 0 < 9, 1.009 < 1.090. Thus A is true.\nStep 3: Check Reason (R): 0 < 9 in the hundredths place directly proves 1.009 < 1.090. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 2 feet 5 inches is equal to 2.5 feet. Reason (R): One foot has 12 inches, so 6 inches equals 0.5 feet.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 1 foot = 12 inches, so 2 feet 5 inches = 2 5/12 feet ≈ 2.417 feet, NOT 2.5 feet. Thus A is false.\nStep 2: Check Reason (R): 6 inches = 6/12 feet = 1/2 feet = 0.5 feet. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Shylaja’s hand measures 12 4/10 units and her palm measures 6 7/10 units. Find the length of her middle finger (remaining part of the hand).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Hand length = 12 4/10 units, palm length = 6 7/10 units.\nStep 2: Since 4/10 < 7/10, regroup 12 4/10 as 11 14/10.\nStep 3: Subtract: (11 − 6) + (14/10 − 7/10) = 5 + 7/10 = 5 7/10 units.\nAnswer: 5 7/10 units.",
                'options' => [
                    ['5 7/10 units', true],
                    ['6 3/10 units', false],
                    ['5 3/10 units', false],
                    ['6 7/10 units', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the next two terms in the decreasing sequence: 11 5/10, 10 4/10, 9 3/10, 8 2/10, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Find the difference between consecutive terms: 11 5/10 − 10 4/10 = 1 1/10.\nStep 2: Subtract 1 1/10 from 8 2/10: 8 2/10 − 1 1/10 = 7 1/10.\nStep 3: Subtract 1 1/10 from 7 1/10: 7 1/10 − 1 1/10 = 6.\nAnswer: 7 1/10, 6.",
                'options' => [
                    ['7 1/10, 6', true],
                    ['7 2/10, 6 1/10', false],
                    ['7 1/10, 6 1/10', false],
                    ['7, 5 9/10', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the following fractions in decimal form: (a) 16/1000, (b) 12/10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 16/1000 = 10/1000 + 6/1000 = 1/100 + 6/1000 = 0.016.\nStep 2: (b) 12/10 = 10/10 + 2/10 = 1 + 0.2 = 1.2.\nAnswer: 0.016 and 1.2.",
                'options' => [
                    ['0.016 and 1.2', true],
                    ['0.16 and 1.2', false],
                    ['0.016 and 0.12', false],
                    ['1.6 and 1.2', false],
                ],
            ],
            [
                'name' => '[Board S2] Which is greater: 90 thousandths or 1 hundredth? Explain.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 90 thousandths = 90/1000 = 0.090 = 0.09.\nStep 2: 1 hundredth = 1/100 = 10/1000 = 0.010.\nStep 3: Since 0.090 > 0.010, 90 thousandths is greater.\nAnswer: 90 thousandths.",
                'options' => [
                    ['90 thousandths', true],
                    ['1 hundredth', false],
                    ['Both are equal', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S2] Subtract 0.487 from 6.236.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Align the decimal points: 6.236 − 0.487.\nStep 2: Subtract from right to left with borrowing: 6.236 − 0.487 = 5.749.\nStep 3: Check: 5.749 + 0.487 = 6.236.\nAnswer: 5.749.",
                'options' => [
                    ['5.749', true],
                    ['5.849', false],
                    ['6.749', false],
                    ['5.759', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] A Celestial Pearl Danio fish is 2 4/10 cm long and a Philippine Goby is 9/10 cm long. How much longer is the Celestial Pearl Danio?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Celestial Pearl Danio length = 2 4/10 cm = 24/10 cm.\nStep 2: Philippine Goby length = 9/10 cm.\nStep 3: Difference = 24/10 − 9/10 = 15/10 cm.\nStep 4: Convert 15/10 to mixed fraction: 1 5/10 cm (or 1.5 cm).\nAnswer: 1 5/10 cm.",
                'options' => [
                    ['1 5/10 cm', true],
                    ['2 5/10 cm', false],
                    ['1 3/10 cm', false],
                    ['3 3/10 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: (a) 15 6/10 4/100 + 14 3/10 6/100, and (b) 12 6/10 2/100 − 9/10 9/100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), write in decimals: 15.64 + 14.36.\nStep 2: 0.64 + 0.36 = 1.00; 15 + 14 + 1 = 30.\nStep 3: For (b), write in decimals: 12.62 − 0.99.\nStep 4: Subtract 1.00 and add 0.01: 12.62 − 1.00 + 0.01 = 11.63 (11 63/100).\nAnswer: 30 and 11.63.",
                'options' => [
                    ['30 and 11.63', true],
                    ['29.90 and 11.63', false],
                    ['30 and 11.73', false],
                    ['30.10 and 11.53', false],
                ],
            ],
            [
                'name' => '[Board S2] Write each decimal as a sum of fractions: (a) 0.34, (b) 1.02, and (c) 0.362.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 0.34 has 3 tenths and 4 hundredths = 3/10 + 4/100.\nStep 2: (b) 1.02 has 1 unit and 2 hundredths = 1 + 2/100.\nStep 3: (c) 0.362 has 3 tenths, 6 hundredths, and 2 thousandths = 3/10 + 6/100 + 2/1000.\nAnswer: (a) 3/10 + 4/100, (b) 1 + 2/100, (c) 3/10 + 6/100 + 2/1000.",
                'options' => [
                    ['(a) 3/10 + 4/100, (b) 1 + 2/100, (c) 3/10 + 6/100 + 2/1000', true],
                    ['(a) 3/100 + 4/10, (b) 1 + 2/10, (c) 3/10 + 6/100 + 2/1000', false],
                    ['(a) 3/10 + 4/100, (b) 1 + 2/10, (c) 36/100 + 2/100', false],
                    ['(a) 3/10 + 4/100, (b) 1 + 2/100, (c) 3/100 + 6/100 + 2/1000', false],
                ],
            ],
            [
                'name' => '[Board S2] Convert: (a) 325 cm into m, (b) 704 g into kg, and (c) 250 paise into rupees.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 325 cm = 325 ÷ 100 m = 3.25 m.\nStep 2: (b) 704 g = 704 ÷ 1000 kg = 0.704 kg.\nStep 3: (c) 250 paise = 250 ÷ 100 rupees = ₹2.50.\nAnswer: 3.25 m, 0.704 kg, ₹2.50.",
                'options' => [
                    ['3.25 m, 0.704 kg, ₹2.50', true],
                    ['32.5 m, 7.04 kg, ₹25.0', false],
                    ['0.325 m, 0.704 kg, ₹2.50', false],
                    ['3.25 m, 0.074 kg, ₹2.50', false],
                ],
            ],
            [
                'name' => '[Board S2] Arrange in descending order: 2.675, 2.768, 2.567, 2.499, 2.698.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: All numbers have 2 in the units place.\nStep 2: Compare tenths digits: 7 (2.768) > 6 (2.698, 2.675) > 5 (2.567) > 4 (2.499).\nStep 3: Between 2.698 and 2.675, hundredths digits satisfy 9 > 7, so 2.698 > 2.675.\nStep 4: Descending order: 2.768, 2.698, 2.675, 2.567, 2.499.\nAnswer: 2.768, 2.698, 2.675, 2.567, 2.499.",
                'options' => [
                    ['2.768, 2.698, 2.675, 2.567, 2.499', true],
                    ['2.768, 2.675, 2.698, 2.567, 2.499', false],
                    ['2.499, 2.567, 2.675, 2.698, 2.768', false],
                    ['2.768, 2.698, 2.567, 2.675, 2.499', false],
                ],
            ],
            [
                'name' => '[Board S2] Use the digits 4, 1, 8, 2, 5 once each to form: (a) the decimal number closest to 25, and (b) the smallest possible decimal number with one digit before the decimal point.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), form a number starting with 25 and place the remaining digits {1, 4, 8} in ascending order after the decimal point to get 25.148 (distance 0.148). Any number starting with 24 has distance > 0.148 (closest is 24.851, distance 0.149).\nStep 2: Therefore, closest to 25 is 25.148.\nStep 3: For (b), place the smallest digit 1 in the units place and the rest in ascending order: 1.2458.\nAnswer: (a) 25.148, (b) 1.2458.",
                'options' => [
                    ['(a) 25.148, (b) 1.2458', true],
                    ['(a) 24.851, (b) 1.2458', false],
                    ['(a) 25.148, (b) 1.4258', false],
                    ['(a) 25.418, (b) 2.1458', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Tinku weighed 35.75 kg in January and 34.50 kg in February. Did he gain or lose weight, and by how much? If he gains 1.85 kg in March, what will his weight be in March?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Compare January weight (35.75 kg) and February weight (34.50 kg).\nStep 2: Since 34.50 < 35.75, Tinku lost weight.\nStep 3: Weight lost = 35.75 − 34.50 = 1.25 kg.\nStep 4: In March, he gains 1.85 kg from 34.50 kg.\nStep 5: March weight = 34.50 + 1.85 = 36.35 kg.\nAnswer: Lost 1.25 kg; March weight = 36.35 kg.",
                'options' => [
                    ['Lost 1.25 kg; March weight = 36.35 kg', true],
                    ['Gained 1.25 kg; March weight = 36.35 kg', false],
                    ['Lost 1.25 kg; March weight = 35.35 kg', false],
                    ['Lost 0.75 kg; March weight = 36.35 kg', false],
                ],
            ],
            [
                'name' => '[Board S2] A tailor buys 2.7 m of cotton cloth and 3.5 m of silk cloth. Find the total length of cloth bought and how much longer the silk cloth is than the cotton cloth. If cotton costs ₹80 per metre and silk costs ₹120 per metre, find the total cost.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Total length = 2.7 + 3.5 = 6.2 m.\nStep 2: Difference in length = 3.5 − 2.7 = 0.8 m.\nStep 3: Cost of cotton = 2.7 × 80 = 216 rupees.\nStep 4: Cost of silk = 3.5 × 120 = 420 rupees.\nStep 5: Total cost = 216 + 420 = ₹636.\nAnswer: Total = 6.2 m, difference = 0.8 m, cost = ₹636.",
                'options' => [
                    ['Total = 6.2 m, difference = 0.8 m, cost = ₹636', true],
                    ['Total = 6.2 m, difference = 0.8 m, cost = ₹626', false],
                    ['Total = 5.2 m, difference = 0.8 m, cost = ₹636', false],
                    ['Total = 6.2 m, difference = 1.2 m, cost = ₹636', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the missing values to complete the sums: (a) 29.19 + 9.91, (b) 17 − 0.05, (c) 6.236 + 0.487, and (d) 18 + 8.8.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 29.19 + 9.91 = 39.10.\nStep 2: (b) 17.00 − 0.05 = 16.95.\nStep 3: (c) 6.236 + 0.487 = 6.723.\nStep 4: (d) 18.0 + 8.8 = 26.8.\nAnswer: (a) 39.10, (b) 16.95, (c) 6.723, (d) 26.8.",
                'options' => [
                    ['(a) 39.10, (b) 16.95, (c) 6.723, (d) 26.8', true],
                    ['(a) 38.10, (b) 16.95, (c) 6.723, (d) 26.8', false],
                    ['(a) 39.10, (b) 16.05, (c) 6.713, (d) 26.8', false],
                    ['(a) 39.10, (b) 16.95, (c) 6.723, (d) 27.8', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the next three terms in each sequence: (a) 25.75, 26.25, 26.75, ___, ___, ___ and (b) 10.56, 10.67, 10.78, ___, ___, ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In (a), the difference between consecutive terms is 26.25 − 25.75 = +0.50.\nStep 2: Next three terms for (a): 26.75 + 0.50 = 27.25, 27.25 + 0.50 = 27.75, 27.75 + 0.50 = 28.25.\nStep 3: In (b), the difference between consecutive terms is 10.67 − 10.56 = +0.11.\nStep 4: Next three terms for (b): 10.78 + 0.11 = 10.89, 10.89 + 0.11 = 11.00, 11.00 + 0.11 = 11.11.\nAnswer: (a) 27.25, 27.75, 28.25; (b) 10.89, 11.0, 11.11.",
                'options' => [
                    ['(a) 27.25, 27.75, 28.25; (b) 10.89, 11.0, 11.11', true],
                    ['(a) 27.25, 27.75, 28.25; (b) 10.88, 10.99, 11.10', false],
                    ['(a) 27.00, 27.50, 28.00; (b) 10.89, 11.0, 11.11', false],
                    ['(a) 27.25, 27.75, 28.25; (b) 10.89, 11.10, 11.21', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Miniature Wonders of Nature): A Carabera Bruni ant measures 0.8 mm to 1 mm in length, an Acmella Nana snail shell is 0.7 mm wide, and a human hair is about 0.1 mm thick. Express the snail width in cm, and find how many times thicker the snail shell is than a human hair.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Snail shell width = 0.7 mm.\nStep 2: Since 1 mm = 0.1 cm, 0.7 mm = 0.7 ÷ 10 = 0.07 cm.\nStep 3: Ratio of snail width to human hair thickness = 0.7 mm ÷ 0.1 mm = 7.\nStep 4: Thus, the snail shell is 7 times thicker than a human hair.\nAnswer: 0.07 cm; 7 times thicker.",
                'options' => [
                    ['0.07 cm; 7 times thicker', true],
                    ['0.7 cm; 7 times thicker', false],
                    ['0.07 cm; 70 times thicker', false],
                    ['0.007 cm; 7 times thicker', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Sonu’s Estimation Rule): Sonu claims that the sum of 25.936 and 8.202 must lie strictly between 33 and 35 without calculating the exact sum. Verify his claim by finding the exact sum and checking the integer bounds.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 25 < 25.936 < 26 and 8 < 8.202 < 9.\nStep 2: Lower bound = 25 + 8 = 33; upper bound = 26 + 9 = 35.\nStep 3: Exact sum = 25.936 + 8.202 = 34.138.\nStep 4: Clearly 33 < 34.138 < 35, so Sonu’s estimation rule holds.\nAnswer: Exact sum = 34.138, which lies between 33 and 35.",
                'options' => [
                    ['Exact sum = 34.138, which lies between 33 and 35', true],
                    ['Exact sum = 33.138, which lies between 33 and 35', false],
                    ['Exact sum = 34.138, which lies between 34 and 36', false],
                    ['Exact sum = 35.138, which exceeds 35', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Digit Puzzle): Using all 10 digits 0, 1, 2, 3, 4, 5, 6, 7, 8, 9 exactly once to form two decimals of the form A.BCD and E.FGH? Wait—to form two 3-decimal-place numbers A.BCD + E.FGH? Note that 10 digits form two numbers like A.BCD and EF.GH or A.BCDE + F.GHI? Specifically, using digits 0–9 once in _. _ _ _ + _. _ _ _, 8 digits are used in 9.476 + 1.025 = 10.501. What is the difference between 10.501 and the target 10.5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Add 9.476 and 1.025: 9.476 + 1.025 = 10.501.\nStep 2: Check that all digits used (9, 4, 7, 6, 1, 0, 2, 5) are distinct.\nStep 3: Subtract 10.500 from 10.501: 10.501 − 10.500 = 0.001 (1 thousandth).\nAnswer: 0.001.",
                'options' => [
                    ['0.001', true],
                    ['0.01', false],
                    ['0.1', false],
                    ['0.005', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Peek Beyond the Point, Board Set-2', $questionsData);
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
