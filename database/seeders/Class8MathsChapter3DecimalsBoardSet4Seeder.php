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

class Class8MathsChapter3DecimalsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 3: A Peek Beyond the Point.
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
                'name' => '[Board S4] A pencil measures 4 5/10 cm. Which of the following is an equivalent mixed fraction?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Simplify the fractional part 5/10 by dividing numerator and denominator by 5.\nStep 2: 5/10 = 1/2.\nStep 3: Thus, 4 5/10 cm = 4 1/2 cm (or 4.5 cm).\nAnswer: 4 1/2 cm.",
                'options' => [
                    ['4 1/2 cm', true],
                    ['4 1/5 cm', false],
                    ['4 5/100 cm', false],
                    ['5 1/2 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Which fraction is equal to 5 37/100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 5 units = 500/100.\nStep 2: 37/100 = 3/10 + 7/100.\nStep 3: In decimal form, 5 37/100 = 5.37 (or 537/100).\nAnswer: 5.37.",
                'options' => [
                    ['5.37', true],
                    ['5.037', false],
                    ['53.7', false],
                    ['0.537', false],
                ],
            ],
            [
                'name' => '[Board S4] On a hundredths number line, 55/100 lies halfway between which two tenths?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 55/100 = 0.55.\nStep 2: 0.55 lies halfway between 0.50 (5/10) and 0.60 (6/10).\nAnswer: 5/10 and 6/10.",
                'options' => [
                    ['5/10 and 6/10', true],
                    ['4/10 and 5/10', false],
                    ['5/100 and 6/100', false],
                    ['6/10 and 7/10', false],
                ],
            ],
            [
                'name' => '[Board S4] How many thousandths make 1 hundredth?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 hundredth = 1/100.\nStep 2: Multiply numerator and denominator by 10: (1 × 10)/(100 × 10) = 10/1000.\nStep 3: Therefore, 10 thousandths make 1 hundredth.\nAnswer: 10.",
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['1000', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the decimal form of 4 + 6/100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Units = 4, tenths = 0, hundredths = 6.\nStep 2: Combine: 4 + 0/10 + 6/100 = 4.06.\nAnswer: 4.06.",
                'options' => [
                    ['4.06', true],
                    ['4.6', false],
                    ['4.006', false],
                    ['0.46', false],
                ],
            ],
            [
                'name' => '[Board S4] The word "decimal" comes from the Latin word "decem" (or Sanskrit "daśha"). What does it mean?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both Latin 'decem' and Sanskrit 'daśha' mean 10.\nStep 2: The decimal system is a base-10 place value system.\nAnswer: 10.",
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['16', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] Express 9 mm in centimetres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 cm = 10 mm, so 1 mm = 0.1 cm.\nStep 2: 9 mm = 9/10 cm = 0.9 cm.\nAnswer: 0.9 cm.",
                'options' => [
                    ['0.9 cm', true],
                    ['0.09 cm', false],
                    ['90 cm', false],
                    ['9.0 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Convert 50 cm into metres.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 m = 100 cm.\nStep 2: 50 cm = 50/100 m = 0.5 m.\nAnswer: 0.5 m.",
                'options' => [
                    ['0.5 m', true],
                    ['0.05 m', false],
                    ['5.0 m', false],
                    ['5000 m', false],
                ],
            ],
            [
                'name' => '[Board S4] How many metres is 1 mm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 m = 100 cm and 1 cm = 10 mm, so 1 m = 1000 mm.\nStep 2: Therefore, 1 mm = 1/1000 m = 0.001 m.\nAnswer: 0.001 m.",
                'options' => [
                    ['0.001 m', true],
                    ['0.01 m', false],
                    ['0.1 m', false],
                    ['0.0001 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Express 10 paise in rupees.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 rupee = 100 paise.\nStep 2: 10 paise = 10/100 rupee = ₹0.10.\nAnswer: ₹0.10.",
                'options' => [
                    ['₹0.10', true],
                    ['₹0.01', false],
                    ['₹1.00', false],
                    ['₹10.0', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 1 mg in grams?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 gram = 1000 milligrams (mg).\nStep 2: Therefore, 1 mg = 1/1000 g = 0.001 g.\nAnswer: 0.001 g.",
                'options' => [
                    ['0.001 g', true],
                    ['0.01 g', false],
                    ['0.1 g', false],
                    ['1000 g', false],
                ],
            ],
            [
                'name' => '[Board S4] On a magnified number line between 3.05 and 3.06 divided into 10 equal parts, what is the 9th mark after 3.05?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each division between 3.050 and 3.060 is 0.001.\nStep 2: The 9th mark after 3.050 is 3.050 + 0.009 = 3.059.\nAnswer: 3.059.",
                'options' => [
                    ['3.059', true],
                    ['3.09', false],
                    ['3.59', false],
                    ['3.051', false],
                ],
            ],
            [
                'name' => '[Board S4] Which number is closest to 1 among 0.8, 0.69, 1.08, and 1.2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Distances from 1: |1 − 0.8| = 0.20, |1 − 0.69| = 0.31, |1.08 − 1| = 0.08, |1.2 − 1| = 0.20.\nStep 2: The smallest distance is 0.08, so 1.08 is closest to 1.\nAnswer: 1.08.",
                'options' => [
                    ['1.08', true],
                    ['0.8', false],
                    ['0.69', false],
                    ['1.2', false],
                ],
            ],
            [
                'name' => '[Board S4] What is 9.01 + 9.10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Add hundredths: 1 + 0 = 1.\nStep 2: Add tenths: 0 + 1 = 1.\nStep 3: Add units: 9 + 9 = 18.\nStep 4: Sum = 18.11.\nAnswer: 18.11.",
                'options' => [
                    ['18.11', true],
                    ['18.02', false],
                    ['18.20', false],
                    ['18.101', false],
                ],
            ],
            [
                'name' => '[Board S4] What is 18 − 8.8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 18 as 18.0.\nStep 2: Subtract 8.8 from 18.0: 18.0 − 8.8 = 9.2.\nAnswer: 9.2.",
                'options' => [
                    ['9.2', true],
                    ['10.2', false],
                    ['9.8', false],
                    ['10.8', false],
                ],
            ],
            [
                'name' => '[Board S4] What is 1/5 written as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply numerator and denominator by 2: (1 × 2)/(5 × 2) = 2/10.\nStep 2: 2/10 = 0.2.\nAnswer: 0.2.",
                'options' => [
                    ['0.2', true],
                    ['0.5', false],
                    ['0.15', false],
                    ['0.25', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is equal to 254/1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 254/1000 = 200/1000 + 50/1000 + 4/1000 = 2/10 + 5/100 + 4/1000.\nStep 2: In decimal form, this is 0.254.\nAnswer: 0.254.",
                'options' => [
                    ['0.254', true],
                    ['2.54', false],
                    ['0.0254', false],
                    ['25.4', false],
                ],
            ],
            [
                'name' => '[Board S4] Who among the following Indian mathematicians used decimal ideas in his 8th-century work?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In the 8th century, the Indian mathematician Śhrīdharāchārya worked with decimal fractions.\nAnswer: Śhrīdharāchārya.",
                'options' => [
                    ['Śhrīdharāchārya', true],
                    ['John Napier', false],
                    ['François Viète', false],
                    ['Christopher Clavius', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): 5/100 is equal to 0.05. Reason (R): The first digit after the decimal point represents tenths and the second digit represents hundredths.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 5/100 has 0 units, 0 tenths, and 5 hundredths, which is 0.05. So A is true.\nStep 2: Check Reason (R): Place 1 after decimal is tenths (0) and place 2 is hundredths (5). Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): 4.5 hours is equal to 4 hours and 50 minutes. Reason (R): One hour consists of 60 minutes, so 0.5 hours equals 30 minutes.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 4.5 hours = 4 hours + 0.5 × 60 minutes = 4 hours 30 minutes, NOT 4 hours 50 minutes. Thus A is false.\nStep 2: Check Reason (R): 0.5 × 60 = 30 minutes. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Find the next two terms in the sequence: 7 6/10, 8 7/10, 9 8/10, 10 9/10, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Difference between consecutive terms = 8 7/10 − 7 6/10 = 1 1/10.\nStep 2: Add 1 1/10 to 10 9/10: 11 + 10/10 = 12.\nStep 3: Add 1 1/10 to 12: 13 1/10.\nAnswer: 12, 13 1/10.",
                'options' => [
                    ['12, 13 1/10', true],
                    ['11 10/10, 12 1/10', false],
                    ['12 1/10, 13 2/10', false],
                    ['11 9/10, 13', false],
                ],
            ],
            [
                'name' => '[Board S4] Write 15 3/100, 7 52/100, and 9 80/100 in decimal form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 15 3/100 = 15 + 0/10 + 3/100 = 15.03.\nStep 2: 7 52/100 = 7.52.\nStep 3: 9 80/100 = 9.80 (or 9.8).\nAnswer: 15.03, 7.52, and 9.80.",
                'options' => [
                    ['15.03, 7.52, and 9.80', true],
                    ['15.3, 7.52, and 9.08', false],
                    ['15.03, 7.052, and 9.80', false],
                    ['1.503, 7.52, and 9.80', false],
                ],
            ],
            [
                'name' => '[Board S4] Convert 12 mm and 70 mm into centimetres.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 1 cm = 10 mm, so divide by 10.\nStep 2: 12 mm = 12 ÷ 10 = 1.2 cm.\nStep 3: 70 mm = 70 ÷ 10 = 7.0 cm (7 cm).\nAnswer: 1.2 cm and 7.0 cm.",
                'options' => [
                    ['1.2 cm and 7.0 cm', true],
                    ['0.12 cm and 0.7 cm', false],
                    ['120 cm and 700 cm', false],
                    ['1.2 cm and 0.7 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Write 0.8 and 0.1 as fractions in simplest form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 0.8 = 8/10. Divide numerator and denominator by 2: 4/5.\nStep 2: 0.1 = 1/10 (already in simplest form).\nAnswer: 4/5 and 1/10.",
                'options' => [
                    ['4/5 and 1/10', true],
                    ['8/100 and 1/10', false],
                    ['2/5 and 1/10', false],
                    ['4/5 and 1/100', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the sum of 0.934 and 0.6, and subtract 0.05 from 17.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 0.934 + 0.600 = 1.534.\nStep 2: 17.00 − 0.05 = 16.95.\nAnswer: 1.534 and 16.95.",
                'options' => [
                    ['1.534 and 16.95', true],
                    ['0.994 and 16.95', false],
                    ['1.534 and 16.05', false],
                    ['1.534 and 16.50', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the missing terms in the decreasing sequence: 5 7/10, 5 3/10, 4 9/10, 4 5/10, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Difference between consecutive terms: 5 7/10 − 5 3/10 = 4/10.\nStep 2: Subtract 4/10 from 4 5/10: 4 1/10.\nStep 3: Subtract 4/10 from 4 1/10 (regroup as 3 11/10): 3 11/10 − 4/10 = 3 7/10.\nAnswer: 4 1/10, 3 7/10.",
                'options' => [
                    ['4 1/10, 3 7/10', true],
                    ['4 1/10, 3 8/10', false],
                    ['4 2/10, 3 8/10', false],
                    ['4, 3 6/10', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate: (a) 15 3/10 4/100 − 2 6/10 8/100, and (b) 8 6/100 − 5 3/100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), write in decimals: 15.34 − 2.68.\nStep 2: Borrow 1 from 15: 15.34 − 2.68 = 12.66 (12 6/10 6/100).\nStep 3: For (b), 8.06 − 5.03 = 3.03 (3 3/100).\nAnswer: 12.66 and 3.03.",
                'options' => [
                    ['12.66 and 3.03', true],
                    ['13.66 and 3.03', false],
                    ['12.76 and 3.30', false],
                    ['12.66 and 3.30', false],
                ],
            ],
            [
                'name' => '[Board S4] Express in decimal form: (a) 36 paise in rupees, (b) 50 paise in rupees, and (c) 68 g in kg.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 36 paise = 36/100 = ₹0.36.\nStep 2: (b) 50 paise = 50/100 = ₹0.50.\nStep 3: (c) 68 g = 68/1000 = 0.068 kg.\nAnswer: ₹0.36, ₹0.50, 0.068 kg.",
                'options' => [
                    ['₹0.36, ₹0.50, 0.068 kg', true],
                    ['₹3.6, ₹5.0, 0.68 kg', false],
                    ['₹0.36, ₹0.05, 0.068 kg', false],
                    ['₹0.36, ₹0.50, 0.68 kg', false],
                ],
            ],
            [
                'name' => '[Board S4] Arrange in descending order: 33.31, 33.13, 33.331, 33.313, 33.133.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Pad to 3 decimal places: 33.310, 33.130, 33.331, 33.313, 33.133.\nStep 2: Numbers with 3 tenths: 33.331 > 33.313 > 33.310.\nStep 3: Numbers with 1 tenth: 33.133 > 33.130.\nStep 4: Descending order: 33.331, 33.313, 33.31, 33.133, 33.13.\nAnswer: 33.331, 33.313, 33.31, 33.133, 33.13.",
                'options' => [
                    ['33.331, 33.313, 33.31, 33.133, 33.13', true],
                    ['33.331, 33.31, 33.313, 33.133, 33.13', false],
                    ['33.13, 33.133, 33.31, 33.313, 33.331', false],
                    ['33.331, 33.313, 33.133, 33.31, 33.13', false],
                ],
            ],
            [
                'name' => '[Board S4] On a number line between 4.0 and 5.0, points f, g, and h represent 4.35, 4.5, and 4.85. Find the distances fg, gh, and fh.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Distance fg = 4.50 − 4.35 = 0.15.\nStep 2: Distance gh = 4.85 − 4.50 = 0.35.\nStep 3: Distance fh = 4.85 − 4.35 = 0.50 (or 0.15 + 0.35 = 0.50).\nAnswer: fg = 0.15, gh = 0.35, fh = 0.50.",
                'options' => [
                    ['fg = 0.15, gh = 0.35, fh = 0.50', true],
                    ['fg = 0.25, gh = 0.35, fh = 0.60', false],
                    ['fg = 0.15, gh = 0.25, fh = 0.40', false],
                    ['fg = 0.15, gh = 0.35, fh = 0.40', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the next three terms in each sequence: (a) 13.5, 16.0, 18.5, ___, ___, ___ and (b) 8.5, 9.4, 10.3, ___, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: In (a), common difference = 16.0 − 13.5 = +2.5.\nStep 2: Next three terms for (a): 18.5 + 2.5 = 21.0, 21.0 + 2.5 = 23.5, 23.5 + 2.5 = 26.0.\nStep 3: In (b), common difference = 9.4 − 8.5 = +0.9.\nStep 4: Next three terms for (b): 10.3 + 0.9 = 11.2, 11.2 + 0.9 = 12.1, 12.1 + 0.9 = 13.0.\nAnswer: (a) 21.0, 23.5, 26.0; (b) 11.2, 12.1, 13.0.",
                'options' => [
                    ['(a) 21.0, 23.5, 26.0; (b) 11.2, 12.1, 13.0', true],
                    ['(a) 20.5, 23.0, 25.5; (b) 11.2, 12.1, 13.0', false],
                    ['(a) 21.0, 23.5, 26.0; (b) 11.3, 12.2, 13.1', false],
                    ['(a) 21.0, 23.0, 25.0; (b) 11.2, 12.1, 13.0', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A water tank holds 50 L. On Monday, 12.75 L is used; on Tuesday, 14.8 L is used; on Wednesday, 9.45 L is used. How much water is used in total, and how much remains in the tank?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Align to 2 decimal places: 12.75 L, 14.80 L, 9.45 L.\nStep 2: Add Monday and Tuesday: 12.75 + 14.80 = 27.55 L.\nStep 3: Add Wednesday: 27.55 + 9.45 = 37.00 L.\nStep 4: Remaining water = 50.00 − 37.00 = 13.00 L.\nAnswer: Used = 37 L; remaining = 13 L.",
                'options' => [
                    ['Used = 37 L; remaining = 13 L', true],
                    ['Used = 36 L; remaining = 14 L', false],
                    ['Used = 37.5 L; remaining = 12.5 L', false],
                    ['Used = 38 L; remaining = 12 L', false],
                ],
            ],
            [
                'name' => '[Board S4] Express each of the following in decimal form and find their sum: 1/2, 3/2, 1/4, 3/4, 1/5, 4/5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Convert each fraction to a decimal: 1/2 = 0.5, 3/2 = 1.5, 1/4 = 0.25, 3/4 = 0.75, 1/5 = 0.2, 4/5 = 0.8.\nStep 2: Group pairs that sum to whole numbers: (0.5 + 1.5) = 2.0.\nStep 3: (0.25 + 0.75) = 1.0.\nStep 4: (0.2 + 0.8) = 1.0.\nStep 5: Total sum = 2.0 + 1.0 + 1.0 = 4.0.\nAnswer: Sum = 4.",
                'options' => [
                    ['Sum = 4', true],
                    ['Sum = 3.5', false],
                    ['Sum = 4.5', false],
                    ['Sum = 5', false],
                ],
            ],
            [
                'name' => '[Board S4] Compare the following pairs and find their positive difference: (a) 1/10 and 10/1000, (b) 90 thousandths and 1 hundredth, (c) 90 hundredths and 1 thousandth.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 1/10 = 0.10 and 10/1000 = 0.01. Difference = 0.10 − 0.01 = 0.09.\nStep 2: (b) 90 thousandths = 0.090 and 1 hundredth = 0.010. Difference = 0.090 − 0.010 = 0.08.\nStep 3: (c) 90 hundredths = 0.900 and 1 thousandth = 0.001. Difference = 0.900 − 0.001 = 0.899.\nAnswer: (a) 0.09, (b) 0.08, (c) 0.899.",
                'options' => [
                    ['(a) 0.09, (b) 0.08, (c) 0.899', true],
                    ['(a) 0.09, (b) 0.08, (c) 0.89', false],
                    ['(a) 0.90, (b) 0.08, (c) 0.899', false],
                    ['(a) 0.09, (b) 0.80, (c) 0.899', false],
                ],
            ],
            [
                'name' => '[Board S4] Identify the longest and shortest lengths from the following sets: Set 1: {3 6/10 6/100, 3 6/100, 3 6/10}, Set 2: {1 8/100, 9/100, 1 8/10}, Set 3: {7 5/10, 7 3/10 5/100, 7 5/100}.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Set 1 in decimals: 3.66, 3.06, 3.60 → longest = 3.66 (3 6/10 6/100), shortest = 3.06 (3 6/100).\nStep 2: Set 2 in decimals: 1.08, 0.09, 1.80 → longest = 1.80 (1 8/10), shortest = 0.09 (9/100).\nStep 3: Set 3 in decimals: 7.50, 7.35, 7.05 → longest = 7.50 (7 5/10), shortest = 7.05 (7 5/100).\nAnswer: Set 1: 3.66 & 3.06; Set 2: 1.80 & 0.09; Set 3: 7.50 & 7.05.",
                'options' => [
                    ['Set 1: 3.66 & 3.06; Set 2: 1.80 & 0.09; Set 3: 7.50 & 7.05', true],
                    ['Set 1: 3.60 & 3.06; Set 2: 1.08 & 0.09; Set 3: 7.50 & 7.35', false],
                    ['Set 1: 3.66 & 3.06; Set 2: 1.08 & 0.09; Set 3: 7.50 & 7.35', false],
                    ['Set 1: 3.66 & 3.60; Set 2: 1.80 & 0.09; Set 3: 7.35 & 7.05', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Irukandji Jellyfish & Newspaper Thickness): An Irukandji jellyfish bell is 0.5 cm to 2.5 cm wide, with tentacles up to 1 m long. A newspaper page is about 0.05 mm to 0.08 mm thick. Convert 1 m into cm, and find how many sheets of 0.05 mm newspaper stacked together equal 1 mm.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 1 m = 100 cm.\nStep 2: Number of 0.05 mm sheets needed to make 1 mm = 1 ÷ 0.05 = 100 ÷ 5 = 20 sheets.\nAnswer: 100 cm; 20 sheets.",
                'options' => [
                    ['100 cm; 20 sheets', true],
                    ['100 cm; 200 sheets', false],
                    ['1000 cm; 20 sheets', false],
                    ['100 cm; 50 sheets', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Quarter vs Tenth Splits): A craftsman splits a 1-unit rod into 16 equal parts (each 1/16 unit), while a scientist splits an identical 1-unit rod into 10 equal parts (each 0.1 unit). Express 1/16 as a decimal and find the difference between 0.1 and 1/16.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Divide 1 by 16: 1 ÷ 16 = 0.0625.\nStep 2: Subtract 0.0625 from 0.1000: 0.1000 − 0.0625 = 0.0375.\nAnswer: 1/16 = 0.0625; difference = 0.0375.",
                'options' => [
                    ['1/16 = 0.0625; difference = 0.0375', true],
                    ['1/16 = 0.0625; difference = 0.0475', false],
                    ['1/16 = 0.16; difference = 0.06', false],
                    ['1/16 = 0.065; difference = 0.035', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Deceptive Decimals in Daily Life): A carpenter writes a board width as 2 ft 5 in, and a student mistakes it for 2.5 ft. Using 1 ft = 12 inches, find the exact error in inches between 2.5 ft and 2 ft 5 in.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 2.5 ft = 2 ft + 0.5 × 12 in = 2 ft 6 in = 30 inches.\nStep 2: 2 ft 5 in = 24 + 5 = 29 inches.\nStep 3: Error = 30 − 29 = 1 inch.\nAnswer: 1 inch.",
                'options' => [
                    ['1 inch', true],
                    ['5 inches', false],
                    ['0.5 inches', false],
                    ['2 inches', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Peek Beyond the Point, Board Set-4', $questionsData);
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
