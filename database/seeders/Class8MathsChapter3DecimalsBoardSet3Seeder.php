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

class Class8MathsChapter3DecimalsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 3: A Peek Beyond the Point.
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
                'name' => '[Board S3] An eraser measures 2 4/10 cm and a chalk piece measures 1 4/10 cm. What is the difference in their lengths?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Eraser length = 2 4/10 cm; chalk length = 1 4/10 cm.\nStep 2: Subtract: (2 − 1) + (4/10 − 4/10) = 1 + 0 = 1 cm.\nAnswer: 1 cm.",
                'options' => [
                    ['1 cm', true],
                    ['1 4/10 cm', false],
                    ['3 8/10 cm', false],
                    ['4/10 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the same as 130/10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Divide 130 by 10.\nStep 2: 130 ÷ 10 = 13.\nAnswer: 13.",
                'options' => [
                    ['13', true],
                    ['1.3', false],
                    ['130', false],
                    ['13 1/10', false],
                ],
            ],
            [
                'name' => '[Board S3] On a hundredths number line between 0 and 3, what fraction represents 1 unit, 7 tenths, and 4 hundredths?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 unit = 100/100.\nStep 2: 7 tenths = 70/100.\nStep 3: Add 4 hundredths: 100/100 + 70/100 + 4/100 = 174/100.\nAnswer: 174/100.",
                'options' => [
                    ['174/100', true],
                    ['147/100', false],
                    ['174/10', false],
                    ['174/1000', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the longest length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert each to decimals: 3 6/10 6/100 = 3.66, 3 6/100 = 3.06, 3 6/10 = 3.60, 3 60/1000 = 3.06.\nStep 2: Comparing them, 3.66 is the largest.\nAnswer: 3 6/10 6/100.",
                'options' => [
                    ['3 6/10 6/100', true],
                    ['3 6/100', false],
                    ['3 6/10', false],
                    ['3 60/1000', false],
                ],
            ],
            [
                'name' => '[Board S3] How many thousandths make 1 whole unit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 unit = 1000/1000.\nStep 2: Therefore, 1000 thousandths make 1 whole unit.\nAnswer: 1000.",
                'options' => [
                    ['1000', true],
                    ['100', false],
                    ['10', false],
                    ['10000', false],
                ],
            ],
            [
                'name' => '[Board S3] How many tenths make 1 ten (10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 unit = 10 tenths.\nStep 2: 1 ten = 10 units = 10 × 10 = 100 tenths.\nAnswer: 100.",
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['1000', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the decimal representation of 2 + 3/10 + 5/100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Units = 2, tenths = 3, hundredths = 5.\nStep 2: Combine: 2 + 0.3 + 0.05 = 2.35.\nAnswer: 2.35.",
                'options' => [
                    ['2.35', true],
                    ['2.53', false],
                    ['23.5', false],
                    ['0.235', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert 134 mm into centimetres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 cm = 10 mm, so divide mm by 10.\nStep 2: 134 ÷ 10 = 13.4 cm.\nAnswer: 13.4 cm.",
                'options' => [
                    ['13.4 cm', true],
                    ['1.34 cm', false],
                    ['1340 cm', false],
                    ['0.134 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] How many millimetres are there in 1 km?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 km = 1000 m.\nStep 2: 1 m = 1000 mm.\nStep 3: Therefore, 1 km = 1000 × 1000 = 10,00,000 mm.\nAnswer: 10,00,000 mm.",
                'options' => [
                    ['10,00,000 mm', true],
                    ['1,00,000 mm', false],
                    ['10,000 mm', false],
                    ['1,000 mm', false],
                ],
            ],
            [
                'name' => '[Board S3] Express 2500 g in kilograms.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 kg = 1000 g.\nStep 2: 2500 ÷ 1000 = 2.5 kg.\nAnswer: 2.5 kg.",
                'options' => [
                    ['2.5 kg', true],
                    ['25 kg', false],
                    ['0.25 kg', false],
                    ['2.05 kg', false],
                ],
            ],
            [
                'name' => '[Board S3] Express 99 paise in rupees.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 rupee = 100 paise.\nStep 2: 99 paise = 99/100 rupees = ₹0.99.\nAnswer: ₹0.99.",
                'options' => [
                    ['₹0.99', true],
                    ['₹9.90', false],
                    ['₹0.099', false],
                    ['₹99.0', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following numbers is the smallest?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Compare 0.2, 0.02, 0.002, and 0.22.\nStep 2: Pad to 3 decimal places: 0.200, 0.020, 0.002, 0.220.\nStep 3: The smallest is 0.002.\nAnswer: 0.002.",
                'options' => [
                    ['0.002', true],
                    ['0.02', false],
                    ['0.2', false],
                    ['0.22', false],
                ],
            ],
            [
                'name' => '[Board S3] Which number is closest to 1.09 among 1.1, 1.01, 1.0, and 1.19?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Find distances from 1.09: |1.10 − 1.09| = 0.01, |1.09 − 1.01| = 0.08, |1.09 − 1.00| = 0.09, |1.19 − 1.09| = 0.10.\nStep 2: The smallest distance is 0.01, so 1.1 is closest.\nAnswer: 1.1.",
                'options' => [
                    ['1.1', true],
                    ['1.01', false],
                    ['1.0', false],
                    ['1.19', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 2.15 + 5.26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Add hundredths: 5 + 6 = 11 (write 1, carry 1).\nStep 2: Add tenths: 1 + 2 + 1 = 4.\nStep 3: Add units: 2 + 5 = 7.\nStep 4: Sum = 7.41.\nAnswer: 7.41.",
                'options' => [
                    ['7.41', true],
                    ['7.31', false],
                    ['7.40', false],
                    ['8.41', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 10.4 − 4.5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Regroup 10.4 as 9 units and 14 tenths.\nStep 2: 14 tenths − 5 tenths = 9 tenths; 9 − 4 = 5.\nStep 3: Result = 5.9.\nAnswer: 5.9.",
                'options' => [
                    ['5.9', true],
                    ['6.1', false],
                    ['5.1', false],
                    ['6.9', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 4/5 expressed as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply numerator and denominator by 2: (4 × 2)/(5 × 2) = 8/10.\nStep 2: 8/10 = 0.8.\nAnswer: 0.8.",
                'options' => [
                    ['0.8', true],
                    ['0.45', false],
                    ['0.2', false],
                    ['0.85', false],
                ],
            ],
            [
                'name' => '[Board S3] Which mathematician popularized the decimal point (.) in Europe around the late 16th/early 17th century?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: John Napier and Christopher Clavius used and popularized the dot (decimal point) notation.\nStep 2: François Viète used the comma (,) notation.\nAnswer: John Napier.",
                'options' => [
                    ['John Napier', true],
                    ['François Viète', false],
                    ['Euclid', false],
                    ['Pythagoras', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 1/10 of a gram called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 g = 1000 mg, so 1 mg = 0.001 g.\nStep 2: 1/10 of a gram is 0.1 g (1 decigram = 100 mg).\nAnswer: 0.1 g (100 mg).",
                'options' => [
                    ['0.1 g (100 mg)', true],
                    ['1 mg', false],
                    ['10 mg', false],
                    ['0.01 g', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 4.5 = 4.50 = 4.500. Reason (R): Appending zeros to the right of the decimal part after the last non-zero digit does not change the place values of existing digits.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 4.5 = 4 + 5/10, 4.50 = 4 + 5/10 + 0/100, 4.500 = 4 + 5/10 + 0/100 + 0/1000. All are equal, so A is true.\nStep 2: Check Reason (R): The 4 remains in units and 5 remains in tenths; zeros in smaller places add nothing. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 1/10 is equal to 10/1000. Reason (R): 1/10 = 100/1000.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 1/10 = 0.1 while 10/1000 = 0.01. They are not equal (1/10 > 10/1000), so A is false.\nStep 2: Check Reason (R): Multiplying numerator and denominator of 1/10 by 100 gives 100/1000, so R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Arrange the following in ascending order: 4 1/10, 4/10, 41/10, 41 1/10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Convert each to decimal: 4 1/10 = 4.1, 4/10 = 0.4, 41/10 = 4.1, 41 1/10 = 41.1.\nStep 2: Notice 4 1/10 and 41/10 are equal (both 4.1).\nStep 3: Ascending order: 4/10 < 4 1/10 = 41/10 < 41 1/10.\nAnswer: 4/10 < 4 1/10 = 41/10 < 41 1/10.",
                'options' => [
                    ['4/10 < 4 1/10 = 41/10 < 41 1/10', true],
                    ['4/10 < 4 1/10 < 41/10 < 41 1/10', false],
                    ['41/10 < 4/10 < 4 1/10 < 41 1/10', false],
                    ['4 1/10 < 4/10 < 41/10 < 41 1/10', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the missing terms in the sequence: 13 5/10, 13, 12 5/10, 12, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Each term decreases by 5/10 (0.5).\nStep 2: 12 − 5/10 = 11 5/10.\nStep 3: 11 5/10 − 5/10 = 11.\nAnswer: 11 5/10, 11.",
                'options' => [
                    ['11 5/10, 11', true],
                    ['11 5/10, 10 5/10', false],
                    ['12 5/10, 13', false],
                    ['11, 10 5/10', false],
                ],
            ],
            [
                'name' => '[Board S3] How many hundredths make 1 ten (10)? Show your steps.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 1 unit = 100 hundredths.\nStep 2: 1 ten = 10 units.\nStep 3: Therefore, 1 ten = 10 × 100 = 1000 hundredths.\nAnswer: 1000.",
                'options' => [
                    ['1000', true],
                    ['100', false],
                    ['10000', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare 3.81 and 13.800, and also compare 1.23 and 1.32.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Compare 3.81 and 13.800: the whole part 3 is less than 13, so 3.81 < 13.800.\nStep 2: Compare 1.23 and 1.32: whole parts are both 1; tenths digits are 2 and 3, and 2 < 3, so 1.23 < 1.32.\nAnswer: 3.81 < 13.800 and 1.23 < 1.32.",
                'options' => [
                    ['3.81 < 13.800 and 1.23 < 1.32', true],
                    ['3.81 > 13.800 and 1.23 < 1.32', false],
                    ['3.81 < 13.800 and 1.23 > 1.32', false],
                    ['3.81 = 13.800 and 1.23 < 1.32', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 0.75 + 0.03 and 6.236 − 0.487.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 0.75 + 0.03 = 0.78.\nStep 2: 6.236 − 0.487 = 5.749.\nAnswer: 0.78 and 5.749.",
                'options' => [
                    ['0.78 and 5.749', true],
                    ['0.78 and 5.849', false],
                    ['1.05 and 5.749', false],
                    ['0.72 and 5.749', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Evaluate: (a) 3/10 + 3 4/100, (b) 9 5/10 7/100 + 2 1/10 3/100, and (c) 7 7/100 − 4 4/100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 0.30 + 3.04 = 3.34 (3 34/100).\nStep 2: (b) 9.57 + 2.13 = 11.70 (11 7/10).\nStep 3: (c) 7.07 − 4.04 = 3.03 (3 3/100).\nAnswer: (a) 3.34, (b) 11.70, (c) 3.03.",
                'options' => [
                    ['(a) 3.34, (b) 11.70, (c) 3.03', true],
                    ['(a) 3.70, (b) 11.70, (c) 3.03', false],
                    ['(a) 3.34, (b) 11.60, (c) 3.30', false],
                    ['(a) 3.34, (b) 11.70, (c) 3.30', false],
                ],
            ],
            [
                'name' => '[Board S3] On a number line, points A, B, C, and D are at 5.09, 5.13, 5.2, and 5.31. Find the distance between A and B, and between C and D.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Distance between A (5.09) and B (5.13) = 5.13 − 5.09 = 0.04.\nStep 2: Distance between C (5.20) and D (5.31) = 5.31 − 5.20 = 0.11.\nAnswer: 0.04 and 0.11.",
                'options' => [
                    ['0.04 and 0.11', true],
                    ['0.4 and 0.11', false],
                    ['0.04 and 0.29', false],
                    ['0.06 and 0.11', false],
                ],
            ],
            [
                'name' => '[Board S3] Convert: (a) 89 cm to m, (b) 465 g to kg, and (c) 560 g to kg.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 89 cm = 89 ÷ 100 m = 0.89 m.\nStep 2: (b) 465 g = 465 ÷ 1000 kg = 0.465 kg.\nStep 3: (c) 560 g = 560 ÷ 1000 kg = 0.56 kg.\nAnswer: 0.89 m, 0.465 kg, 0.56 kg.",
                'options' => [
                    ['0.89 m, 0.465 kg, 0.56 kg', true],
                    ['8.9 m, 0.465 kg, 0.56 kg', false],
                    ['0.89 m, 4.65 kg, 5.6 kg', false],
                    ['0.089 m, 0.465 kg, 0.056 kg', false],
                ],
            ],
            [
                'name' => '[Board S3] Arrange in descending order: 4.678, 4.595, 4.600, 4.656, 4.666.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: All have 4 in the units place.\nStep 2: Compare tenths: 4.678, 4.666, 4.656, 4.600 have 6 tenths; 4.595 has 5 tenths (smallest).\nStep 3: Compare hundredths among those with 6 tenths: 7 > 6 > 5 > 0.\nStep 4: Descending order: 4.678, 4.666, 4.656, 4.600, 4.595.\nAnswer: 4.678, 4.666, 4.656, 4.600, 4.595.",
                'options' => [
                    ['4.678, 4.666, 4.656, 4.600, 4.595', true],
                    ['4.678, 4.656, 4.666, 4.600, 4.595', false],
                    ['4.595, 4.600, 4.656, 4.666, 4.678', false],
                    ['4.678, 4.666, 4.656, 4.595, 4.600', false],
                ],
            ],
            [
                'name' => '[Board S3] Which is greater: (a) 90 hundredths or 1 thousandth, (b) 1/10 or 10/1000? Also convert 3/2 and 1/5 into decimals.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 90 hundredths = 0.90 and 1 thousandth = 0.001, so 90 hundredths is greater.\nStep 2: (b) 1/10 = 0.1 and 10/1000 = 0.01, so 1/10 is greater.\nStep 3: 3/2 = 1.5 and 1/5 = 0.2.\nAnswer: 90 hundredths; 1/10; 1.5 and 0.2.",
                'options' => [
                    ['90 hundredths; 1/10; 1.5 and 0.2', true],
                    ['1 thousandth; 1/10; 1.5 and 0.2', false],
                    ['90 hundredths; 10/1000; 1.5 and 0.5', false],
                    ['90 hundredths; 1/10; 1.2 and 0.2', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the missing values in the sequences: (a) 4.4, 4.8, 5.2, 5.6, 6.0, ___, ___, ___ and (b) 4.4, 4.45, 4.5, ___, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: In (a), each term increases by 0.4.\nStep 2: Next three terms for (a): 6.4, 6.8, 7.2.\nStep 3: In (b), each term increases by 0.05.\nStep 4: Next three terms for (b): 4.55, 4.6, 4.65.\nAnswer: (a) 6.4, 6.8, 7.2; (b) 4.55, 4.6, 4.65.",
                'options' => [
                    ['(a) 6.4, 6.8, 7.2; (b) 4.55, 4.6, 4.65', true],
                    ['(a) 6.4, 6.8, 7.2; (b) 4.55, 4.65, 4.75', false],
                    ['(a) 6.2, 6.4, 6.6; (b) 4.55, 4.6, 4.65', false],
                    ['(a) 6.4, 6.8, 7.2; (b) 4.51, 4.52, 4.53', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Find the sums: (a) 44.05 + 44.05, (b) 60.6 + 60.6, (c) 55.55 + 55.55, and (d) 138.875 + 138.875.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 44.05 + 44.05 = 88.10.\nStep 2: (b) 60.6 + 60.6 = 121.2.\nStep 3: (c) 55.55 + 55.55 = 111.10 (111.1).\nStep 4: (d) 138.875 + 138.875 = 277.750 (277.75).\nAnswer: (a) 88.10, (b) 121.2, (c) 111.1, (d) 277.75.",
                'options' => [
                    ['(a) 88.10, (b) 121.2, (c) 111.1, (d) 277.75', true],
                    ['(a) 88.01, (b) 121.2, (c) 111.1, (d) 277.75', false],
                    ['(a) 88.10, (b) 120.2, (c) 110.1, (d) 277.75', false],
                    ['(a) 88.10, (b) 121.2, (c) 111.1, (d) 276.75', false],
                ],
            ],
            [
                'name' => '[Board S3] Complete the sequences: (a) 13.45, 12.95, 12.45, 11.95, 11.45, ___, ___, ___ and (b) 36.5, 33.0, 29.5, ___, ___, ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In (a), each term decreases by 0.50.\nStep 2: Next three terms for (a): 11.45 − 0.50 = 10.95, 10.95 − 0.50 = 10.45, 10.45 − 0.50 = 9.95.\nStep 3: In (b), each term decreases by 3.5.\nStep 4: Next three terms for (b): 29.5 − 3.5 = 26.0, 26.0 − 3.5 = 22.5, 22.5 − 3.5 = 19.0.\nAnswer: (a) 10.95, 10.45, 9.95; (b) 26.0, 22.5, 19.0.",
                'options' => [
                    ['(a) 10.95, 10.45, 9.95; (b) 26.0, 22.5, 19.0', true],
                    ['(a) 10.95, 10.45, 9.95; (b) 26.5, 23.0, 19.5', false],
                    ['(a) 11.05, 10.55, 10.05; (b) 26.0, 22.5, 19.0', false],
                    ['(a) 10.95, 10.45, 9.95; (b) 25.0, 21.5, 18.0', false],
                ],
            ],
            [
                'name' => '[Board S3] A shopkeeper has 34.505 kg of sugar. He sells 18.1 kg in the morning and 9.09 kg in the afternoon. How much sugar is left at the end of the day?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Total sugar sold = 18.10 + 9.09 = 27.19 kg.\nStep 2: Subtract from 34.505 kg: 34.505 − 27.190.\nStep 3: Thousandths: 5 − 0 = 5; hundredths: 10 − 9 = 1; tenths: 4 − 1 = 3; units: 34 − 27 = 7.\nStep 4: Remaining sugar = 7.315 kg.\nAnswer: 7.315 kg.",
                'options' => [
                    ['7.315 kg', true],
                    ['7.415 kg', false],
                    ['8.315 kg', false],
                    ['7.215 kg', false],
                ],
            ],
            [
                'name' => '[Board S3] Using digits 4, 1, 8, 2, 5 once each, form: (a) the largest number less than 100, (b) the smallest number greater than 100, and (c) find their sum.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Largest number less than 100 uses two largest digits in the integer part in descending order: 85.421.\nStep 2: Smallest number greater than 100 uses 3 digits in the integer part in ascending order: 124.58.\nStep 3: Add 85.421 + 124.580 = 210.001.\nAnswer: (a) 85.421, (b) 124.58, (c) 210.001.",
                'options' => [
                    ['(a) 85.421, (b) 124.58, (c) 210.001', true],
                    ['(a) 85.421, (b) 124.85, (c) 210.271', false],
                    ['(a) 85.412, (b) 124.58, (c) 209.992', false],
                    ['(a) 84.521, (b) 124.58, (c) 209.101', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Hummingbird Egg & Wolfi Octopus): A hummingbird egg measures about 1.3 cm by 0.9 cm, while a Wolfi octopus is 1 cm to 2.5 cm long. Convert 1.3 cm and 0.9 cm into millimetres, and find the difference between the maximum length of a Wolfi octopus (2.5 cm) and 1.3 cm.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 1 cm = 10 mm, so 1.3 cm = 13 mm and 0.9 cm = 9 mm.\nStep 2: Difference = 2.5 cm − 1.3 cm = 1.2 cm (or 12 mm).\nAnswer: 13 mm and 9 mm; difference = 1.2 cm.",
                'options' => [
                    ['13 mm and 9 mm; difference = 1.2 cm', true],
                    ['130 mm and 90 mm; difference = 1.2 cm', false],
                    ['13 mm and 9 mm; difference = 1.8 cm', false],
                    ['1.3 mm and 0.9 mm; difference = 1.2 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Amsterdam Budget Error): In 2013, Amsterdam accidentally sent €188 million in housing subsidies instead of €1.8 million because a software system treated euros as euro cents (1 euro = 100 cents). By what factor was the payment multiplied, and what was the extra amount sent?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 1 euro = 100 euro cents, so treating euro cents as euros multiplied the figure roughly by 100.\nStep 2: Extra amount sent = 188 − 1.8 = €186.2 million.\nAnswer: Factor of 100; extra amount = €186.2 million.",
                'options' => [
                    ['Factor of 100; extra amount = €186.2 million', true],
                    ['Factor of 10; extra amount = €186.2 million', false],
                    ['Factor of 100; extra amount = €187.2 million', false],
                    ['Factor of 1000; extra amount = €186.2 million', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Number Line & Magnified Intervals): On a number line between 6.4 and 6.6 divided into 20 equal parts (each step = 0.01), point a is 5 steps after 6.4, point b is 5 steps before 6.6, and point c is halfway between 6.52 and 6.53. Find the values of a, b, and c.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: a = 6.40 + 5 × 0.01 = 6.45.\nStep 2: b = 6.60 − 5 × 0.01 = 6.55.\nStep 3: c is halfway between 6.520 and 6.530, so c = 6.525.\nAnswer: a = 6.45, b = 6.55, c = 6.525.",
                'options' => [
                    ['a = 6.45, b = 6.55, c = 6.525', true],
                    ['a = 6.45, b = 6.55, c = 6.52', false],
                    ['a = 6.50, b = 6.55, c = 6.525', false],
                    ['a = 6.45, b = 6.65, c = 6.535', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Peek Beyond the Point, Board Set-3', $questionsData);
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
