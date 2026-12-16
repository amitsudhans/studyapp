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

class Class7MathsPart2Chapter4DecimalsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Express 254/1000 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.254', true],
                    ['2.54', false],
                    ['0.0254', false],
                    ['25.4', false],
                ],
                'solution' => "Step 1: Divide 254 by 1000 by moving the decimal point 3 places to the left.\nStep 2: 254 ÷ 1000 = 0.254.\nAnswer: 0.254",
            ],
            [
                'name' => '[Board S1] Q2. Find the value of 9.5 × 5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['47.5', true],
                    ['4.75', false],
                    ['45.5', false],
                    ['475', false],
                ],
                'solution' => "Step 1: Multiply 95 × 5 = 475.\nStep 2: Place 1 decimal digit in the product: 47.5.\nAnswer: 47.5",
            ],
            [
                'name' => '[Board S1] Q3. Evaluate: 12.5 × 7.5',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['93.75', true],
                    ['937.5', false],
                    ['9.375', false],
                    ['87.5', false],
                ],
                'solution' => "Step 1: Multiply 125 × 75 = 9375.\nStep 2: Total decimal places = 1 + 1 = 2, so 93.75.\nAnswer: 93.75",
            ],
            [
                'name' => '[Board S1] Q4. Given 596 × 248 = 147808, find 5.96 × 24.8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['147.808', true],
                    ['14.7808', false],
                    ['1478.08', false],
                    ['1.47808', false],
                ],
                'solution' => "Step 1: 5.96 has 2 decimal places and 24.8 has 1 decimal place.\nStep 2: Total decimal places = 2 + 1 = 3, so place the point 3 digits from the right: 147.808.\nAnswer: 147.808",
            ],
            [
                'name' => '[Board S1] Q5. Evaluate: 3.9 ÷ 10',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.39', true],
                    ['39', false],
                    ['0.039', false],
                    ['3.09', false],
                ],
                'solution' => "Step 1: Dividing by 10 shifts the decimal point 1 place to the left.\nStep 2: 3.9 ÷ 10 = 0.39.\nAnswer: 0.39",
            ],
            [
                'name' => '[Board S1] Q6. Which of the following products is strictly less than 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.7 × 0.6', true],
                    ['7 × 0.6', false],
                    ['0.7 × 6', false],
                    ['1.8 × 1.2', false],
                ],
                'solution' => "Step 1: When both factors lie strictly between 0 and 1, their product is less than both factors (and hence less than 1).\nStep 2: 0.7 × 0.6 = 0.42 < 1.\nAnswer: 0.7 × 0.6",
            ],
            [
                'name' => '[Board S1] Q7. Evaluate: 0.06 ÷ 5',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.012', true],
                    ['0.12', false],
                    ['1.2', false],
                    ['0.0012', false],
                ],
                'solution' => "Step 1: 6 hundredths ÷ 5 = 1 hundredth with 1 hundredth (= 10 thousandths) remaining.\nStep 2: 10 thousandths ÷ 5 = 2 thousandths, giving 0.012.\nAnswer: 0.012",
            ],
            [
                'name' => '[Board S1] Q8. Express 13/4 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.25', true],
                    ['3.5', false],
                    ['3.75', false],
                    ['2.75', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 25: (13 × 25)/(4 × 25) = 325/100 = 3.25.\nAnswer: 3.25",
            ],
            [
                'name' => '[Board S1] Q9. Find the quotient: 128 ÷ 0.4',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['320', true],
                    ['32', false],
                    ['3.2', false],
                    ['51.2', false],
                ],
                'solution' => "Step 1: Multiply dividend and divisor by 10: 1280 ÷ 4 = 320.\nAnswer: 320",
            ],
            [
                'name' => '[Board S1] Q10. What is 5.5 km in metres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5500 m', true],
                    ['550 m', false],
                    ['55 m', false],
                    ['0.0055 m', false],
                ],
                'solution' => "Step 1: 1 km = 1000 m.\nStep 2: 5.5 × 1000 = 5500 m.\nAnswer: 5500 m",
            ],
            [
                'name' => '[Board S1] Q11. What is 68 g in kilograms?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.068 kg', true],
                    ['0.68 kg', false],
                    ['6.8 kg', false],
                    ['0.0068 kg', false],
                ],
                'solution' => "Step 1: 1 kg = 1000 g, so divide 68 by 1000.\nStep 2: 68 ÷ 1000 = 0.068 kg.\nAnswer: 0.068 kg",
            ],
            [
                'name' => '[Board S1] Q12. Given 756 ÷ 36 = 21, find 756 ÷ 0.36.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2100', true],
                    ['21', false],
                    ['210', false],
                    ['0.21', false],
                ],
                'solution' => "Step 1: Multiply both by 100: 756 ÷ 0.36 = 75600 ÷ 36 = 21 × 100 = 2100.\nAnswer: 2100",
            ],
            [
                'name' => '[Board S1] Q13. Thejus needs 1.65 m of cloth for 1 shirt. How much cloth is needed for 3 shirts?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4.95 m', true],
                    ['4.85 m', false],
                    ['3.95 m', false],
                    ['5.05 m', false],
                ],
                'solution' => "Step 1: 1.65 × 3 = 165 × 3 ÷ 100 = 495 ÷ 100 = 4.95 m.\nAnswer: 4.95 m",
            ],
            [
                'name' => '[Board S1] Q14. Evaluate: 1526 ÷ 4',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['381.5', true],
                    ['38.15', false],
                    ['380.15', false],
                    ['381.05', false],
                ],
                'solution' => "Step 1: 1526 ÷ 4 = 381 with remainder 2.\nStep 2: 2 ÷ 4 = 0.5, so 381.5.\nAnswer: 381.5",
            ],
            [
                'name' => '[Board S1] Q15. Which of the following is equal to 25 ÷ 0.10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 × 10 (= 250)', true],
                    ['25 × 0.1 (= 2.5)', false],
                    ['25 × 100 (= 2500)', false],
                    ['25 ÷ 10 (= 2.5)', false],
                ],
                'solution' => "Step 1: 0.10 = 1/10, and dividing by 1/10 is multiplying by 10.\nStep 2: 25 ÷ 0.10 = 25 × 10 = 250.\nAnswer: 25 × 10 (= 250)",
            ],
            [
                'name' => '[Board S1] Q16. In 1 ÷ 7 = 0.142857142857..., what is the product 142857 × 7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['999999', true],
                    ['1000000', false],
                    ['857142', false],
                    ['714285', false],
                ],
                'solution' => "Step 1: Since 1/7 = 0.142857..., multiplying 0.142857 by 7 gives 0.999999.\nStep 2: Thus 142857 × 7 = 999999.\nAnswer: 999999",
            ],
            [
                'name' => '[Board S1] Q17. Evaluate: 1/(2 × 2 × 2 × 2 × 2)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.03125', true],
                    ['0.0625', false],
                    ['0.015625', false],
                    ['0.3125', false],
                ],
                'solution' => "Step 1: 1/(2⁴) = 0.0625.\nStep 2: Dividing by 2 once more gives 0.0625 ÷ 2 = 0.03125.\nAnswer: 0.03125",
            ],
            [
                'name' => '[Board S1] Q18. Find the area of a rectangle of length 13.3 cm and breadth 5.7 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75.81 sq cm', true],
                    ['758.1 sq cm', false],
                    ['7.581 sq cm', false],
                    ['38.0 sq cm', false],
                ],
                'solution' => "Step 1: Area = 13.3 × 5.7 = (133 × 57) ÷ 100 = 7581 ÷ 100 = 75.81 sq cm.\nAnswer: 75.81 sq cm",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): 0.25 × 0.8 = 0.2, which is less than both 0.25 and 0.8. Reason (R): When two positive numbers between 0 and 1 are multiplied, their product is always less than both numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: 0.25 × 0.8 = 0.200 = 0.2, and 0.2 < 0.25 < 0.8 (A is true).\nStep 2: R states the general property for Situation 2 (both factors in (0, 1)), which directly explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): When dividing a number by a decimal, the quotient is always greater than the dividend. Reason (R): 128 ÷ 0.4 = 320, which is greater than 128.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): 128 ÷ 0.4 = 320 > 128, so R is true.\nStep 2: Check Assertion (A): If the decimal divisor is greater than 1 (e.g., 128 ÷ 1.6 = 80), the quotient is LESS than the dividend. Thus A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S1] Q21. Find the products: (a) 27.34 × 6 and (b) 0.432 × 0.23.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 164.04 and (b) 0.09936', true],
                    ['(a) 164.04 and (b) 0.9936', false],
                    ['(a) 16.404 and (b) 0.09936', false],
                    ['(a) 1640.4 and (b) 0.009936', false],
                ],
                'solution' => "Step 1: (a) 2734 × 6 = 16404; with 2 decimal places ⇒ 164.04.\nStep 2: (b) 432 × 23 = 9936; with 3 + 2 = 5 decimal places ⇒ 0.09936.\nAnswer: (a) 164.04 and (b) 0.09936",
            ],
            [
                'name' => '[Board S1] Q22. Express Jonali’s spice purchases in kilograms as both fractions and decimals: 50 g Cinnamon, 100 g Cumin seeds, 25 g Cardamom, 250 g Pepper.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['50/1000 = 0.05 kg, 100/1000 = 0.1 kg, 25/1000 = 0.025 kg, 250/1000 = 0.25 kg', true],
                    ['0.5 kg, 1.0 kg, 0.25 kg, 2.5 kg', false],
                    ['0.005 kg, 0.01 kg, 0.0025 kg, 0.025 kg', false],
                    ['0.05 kg, 0.01 kg, 0.25 kg, 2.5 kg', false],
                ],
                'solution' => "Step 1: Divide each gram value by 1000 (since 1 kg = 1000 g).\nStep 2: Cinnamon: 50/1000 = 0.05 kg; Cumin: 100/1000 = 0.1 kg; Cardamom: 25/1000 = 0.025 kg; Pepper: 250/1000 = 0.25 kg.\nAnswer: 50/1000 = 0.05 kg, 100/1000 = 0.1 kg, 25/1000 = 0.025 kg, 250/1000 = 0.25 kg",
            ],
            [
                'name' => '[Board S1] Q23. Find the value of 237 ÷ 8 using place value (long division).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['29.625', true],
                    ['29.65', false],
                    ['29.25', false],
                    ['28.625', false],
                ],
                'solution' => "Step 1: 23 Tens ÷ 8 = 2 Tens (7 Tens remain → 77 Ones).\nStep 2: 77 Ones ÷ 8 = 9 Ones (5 Ones remain → 50 Tenths).\nStep 3: Place decimal point: 50 Tenths ÷ 8 = 6 Tenths (20 Hundredths remain → 2 Hundredths, 40 Thousandths → 5 Thousandths).\nStep 4: Quotient = 29.625.\nAnswer: 29.625",
            ],
            [
                'name' => '[Board S1] Q24. Find the quotients: (a) 2.46 ÷ 1.5 and (b) 2.46 ÷ 0.15.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1.64 and (b) 16.4', true],
                    ['(a) 16.4 and (b) 1.64', false],
                    ['(a) 0.164 and (b) 1.64', false],
                    ['(a) 1.64 and (b) 164', false],
                ],
                'solution' => "Step 1: (a) 2.46 ÷ 1.5 = 24.6 ÷ 15 = 1.64.\nStep 2: (b) 2.46 ÷ 0.15 = 246 ÷ 15 = 16.4.\nAnswer: (a) 1.64 and (b) 16.4",
            ],
            [
                'name' => '[Board S1] Q25. The thickness of a rupee coin is 1.45 mm. Find the total height of a stack of 36 rupee coins in centimetres.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5.22 cm', true],
                    ['52.2 cm', false],
                    ['0.522 cm', false],
                    ['4.86 cm', false],
                ],
                'solution' => "Step 1: Total thickness in mm = 36 × 1.45 = 52.2 mm.\nStep 2: Convert mm to cm by dividing by 10: 52.2 ÷ 10 = 5.22 cm.\nAnswer: 5.22 cm",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S1] Q26. The distance between Ajay’s school and home is 827 m. He walks to school and back 6 days a week. How many kilometres does he walk in a week?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9.924 km', true],
                    ['4.962 km', false],
                    ['99.24 km', false],
                    ['8.270 km', false],
                ],
                'solution' => "Step 1: One-way distance = 827 m = 0.827 km.\nStep 2: Distance in 1 day (to and fro) = 0.827 × 2 = 1.654 km.\nStep 3: Distance in 6 days = 1.654 × 6 = 9.924 km.\nAnswer: 9.924 km",
            ],
            [
                'name' => '[Board S1] Q27. Meenu bought 4 notebooks at ₹15.50 each and 3 erasers at ₹2.75 each. How much did she spend in all?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹70.25', true],
                    ['₹62.00', false],
                    ['₹68.25', false],
                    ['₹72.50', false],
                ],
                'solution' => "Step 1: Cost of 4 notebooks = 4 × 15.50 = ₹62.00.\nStep 2: Cost of 3 erasers = 3 × 2.75 = ₹8.25.\nStep 3: Total spent = 62.00 + 8.25 = ₹70.25.\nAnswer: ₹70.25",
            ],
            [
                'name' => '[Board S1] Q28. Ravi travelled 126 km by scooter in 2.5 hours. Find his average speed in km/hr. Also evaluate 4.68 ÷ 0.13.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50.4 km/hr and 36', true],
                    ['50.4 km/hr and 3.6', false],
                    ['5.04 km/hr and 36', false],
                    ['48.4 km/hr and 36', false],
                ],
                'solution' => "Step 1: Average speed = 126 ÷ 2.5 = 1260 ÷ 25 = 50.4 km/hr.\nStep 2: 4.68 ÷ 0.13 = 468 ÷ 13 = 36.\nAnswer: 50.4 km/hr and 36",
            ],
            [
                'name' => '[Board S1] Q29. Given 156 × 12 = 1872, evaluate: (a) 15.6 × 1.2, (b) 187.2 ÷ 1.2, and (c) 0.156 × 0.12.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 18.72, (b) 156, (c) 0.01872', true],
                    ['(a) 1.872, (b) 15.6, (c) 0.1872', false],
                    ['(a) 18.72, (b) 15.6, (c) 0.01872', false],
                    ['(a) 187.2, (b) 156, (c) 0.001872', false],
                ],
                'solution' => "Step 1: (a) 15.6 × 1.2 has 1 + 1 = 2 decimal places ⇒ 18.72.\nStep 2: (b) 187.2 ÷ 1.2 = 1872 ÷ 12 = 156.\nStep 3: (c) 0.156 × 0.12 has 3 + 2 = 5 decimal places ⇒ 0.01872.\nAnswer: (a) 18.72, (b) 156, (c) 0.01872",
            ],
            [
                'name' => '[Board S1] Q30. 3 litres of watermelon juice is shared equally among 8 friends. How many millilitres does each friend get?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['375 ml (0.375 litres)', true],
                    ['250 ml', false],
                    ['325 ml', false],
                    ['400 ml', false],
                ],
                'solution' => "Step 1: Each friend's share in litres = 3 ÷ 8 = 0.375 litres.\nStep 2: Convert litres to millilitres (1 l = 1000 ml): 0.375 × 1000 = 375 ml.\nAnswer: 375 ml (0.375 litres)",
            ],
            [
                'name' => '[Board S1] Q31. Shyamala bought 3 kg of bananas at ₹30/kg. She counted 35 bananas in all and sold each banana for ₹5. How much profit did she make?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹85', true],
                    ['₹90', false],
                    ['₹175', false],
                    ['₹75', false],
                ],
                'solution' => "Step 1: Cost Price (CP) = 3 × ₹30 = ₹90.\nStep 2: Selling Price (SP) = 35 × ₹5 = ₹175.\nStep 3: Profit = SP – CP = 175 – 90 = ₹85.\nAnswer: ₹85",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S1] Q32. A teacher wants to place textbooks of thickness 2.5 cm on a bookshelf 160 cm long. (a) How many books can be placed on the shelf? (b) Was there any space left? If yes, how much? (c) If she wanted to place 80 books, how many could NOT fit?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 64 books; (b) No, 0 cm left; (c) 16 books could not fit', true],
                    ['(a) 60 books; (b) 10 cm left; (c) 20 books', false],
                    ['(a) 64 books; (b) 2.5 cm left; (c) 16 books', false],
                    ['(a) 80 books; (b) 0 cm left; (c) 0 books', false],
                ],
                'solution' => "Step 1: (a) Number of books = 160 ÷ 2.5 = 1600 ÷ 25 = 64 books.\nStep 2: (b) Space used = 64 × 2.5 = 160 cm, so 0 cm space is left.\nStep 3: (c) Out of 80 books, 80 – 64 = 16 books could not fit.\nAnswer: (a) 64 books; (b) No, 0 cm left; (c) 16 books could not fit",
            ],
            [
                'name' => '[Board S1] Q33. Using the digits 2, 4, 5, 8, and 0 exactly once in □□.□ × □.□, find: (a) the maximum possible product and (b) the minimum possible product.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Max = 82.0 × 5.4 (or 54.0 × 8.2) = 442.8; (b) Min = 45.8 × 0.2 = 9.16', true],
                    ['(a) Max = 85.4 × 2.0 = 170.8; (b) Min = 20.4 × 5.8 = 118.32', false],
                    ['(a) Max = 84.0 × 5.2 = 436.8; (b) Min = 24.8 × 0.5 = 12.4', false],
                    ['(a) Max = 82.0 × 5.4 = 442.8; (b) Min = 25.8 × 0.4 = 10.32', false],
                ],
                'solution' => "Step 1: (a) To maximise, put the largest digits 8 and 5 in the leading places and 0 in the last tenths place: 82.0 × 5.4 = 442.8 (same as 54.0 × 8.2 = 442.8).\nStep 2: (b) To minimise, put 0.2 as the second factor and the remaining digits as 45.8: 45.8 × 0.2 = 9.16.\nAnswer: (a) Max = 82.0 × 5.4 (or 54.0 × 8.2) = 442.8; (b) Min = 45.8 × 0.2 = 9.16",
            ],
            [
                'name' => '[Board S1] Q34. Sort the following expressions in increasing order: (a) 245.05 × 0.942368, (b) 245.05 × 7.9682, (c) 245.05 ÷ 7.9682, (d) 245.05 ÷ 0.942368, (e) 245.05, (f) 7.9682.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(f) < (c) < (a) < (e) < (d) < (b)', true],
                    ['(c) < (f) < (a) < (e) < (d) < (b)', false],
                    ['(f) < (a) < (c) < (e) < (b) < (d)', false],
                    ['(a) < (c) < (f) < (e) < (d) < (b)', false],
                ],
                'solution' => "Step 1: (f) = 7.9682.\nStep 2: (c) 245.05 ÷ 7.9682 ≈ 30.75 (between 7.9682 and 245.05).\nStep 3: (a) Multiplying 245.05 by 0.942368 (< 1) makes it slightly less than 245.05 (≈ 230.9).\nStep 4: (e) = 245.05.\nStep 5: (d) Dividing 245.05 by 0.942368 (< 1) makes it slightly greater than 245.05 (≈ 260.0).\nStep 6: (b) Multiplying 245.05 by 7.9682 gives the largest value (≈ 1952.6). Order: (f) < (c) < (a) < (e) < (d) < (b).\nAnswer: (f) < (c) < (a) < (e) < (d) < (b)",
            ],
            [
                'name' => '[Board S1] Q35. Solve Śrīdharāchārya’s problem from Pāṭīgaṇita by converting fractions to decimals: (a) 6 1/4 ÷ 2 1/2 and (b) 60 1/4 ÷ 3 1/2 (give exact value as decimal or fraction).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6.25 ÷ 2.5 = 2.5; (b) 60.25 ÷ 3.5 = 17.214... (or 17 3/14)', true],
                    ['(a) 2.5; (b) 20.5', false],
                    ['(a) 3.5; (b) 17.214...', false],
                    ['(a) 2.5; (b) 15.5', false],
                ],
                'solution' => "Step 1: (a) 6 1/4 = 6.25 and 2 1/2 = 2.5. Divide: 6.25 ÷ 2.5 = 62.5 ÷ 25 = 2.5.\nStep 2: (b) 60 1/4 = 60.25 and 3 1/2 = 3.5. Divide: 60.25 ÷ 3.5 = 602.5 ÷ 35 = 120.5 ÷ 7 = 17.214285... (17 3/14).\nAnswer: (a) 6.25 ÷ 2.5 = 2.5; (b) 60.25 ÷ 3.5 = 17.214... (or 17 3/14)",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S1] Q36. Case Study (Gregorian Leap Year): The Earth takes 365.2422 days to revolve around the Sun. (a) How many days does the Earth need for 100 revolutions? (b) With the Gregorian rule (skip 100th year unless divisible by 400), how many calendar days are in 1000 years, and how close is this to the actual 3,65,242.2 days?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 36,524.22 days; (b) 3,65,242 days (shorter by only 0.2 days)', true],
                    ['(a) 36,525 days; (b) 3,65,240 days (shorter by 2.2 days)', false],
                    ['(a) 36,524.22 days; (b) 3,65,250 days', false],
                    ['(a) 36,500 days; (b) 3,65,242 days', false],
                ],
                'solution' => "Step 1: (a) 100 × 365.2422 = 36,524.22 days.\nStep 2: (b) In 1000 years, there are 242 leap years (240 divisible by 4 not 100, plus 2 divisible by 400: 400 and 800) and 758 non-leap years.\nStep 3: Total calendar days = 1000 × 365 + 242 = 3,65,242 days, which is only 0.2 days short of 3,65,242.2 days.\nAnswer: (a) 36,524.22 days; (b) 3,65,242 days (shorter by only 0.2 days)",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Comparing Snack Prices): A 210 g packet of peanut chikki costs ₹70.50, while a 110 g packet of potato chips costs ₹33.25. (a) Find the approximate cost per gram of each. (b) Which snack is cheaper per gram?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Chikki ≈ ₹0.336/g, Chips ≈ ₹0.302/g; (b) Potato chips are cheaper', true],
                    ['(a) Chikki ≈ ₹0.302/g, Chips ≈ ₹0.336/g; (b) Peanut chikki is cheaper', false],
                    ['(a) Chikki ≈ ₹3.36/g, Chips ≈ ₹3.02/g; (b) Both cost the same', false],
                    ['(a) Chikki ≈ ₹0.40/g, Chips ≈ ₹0.45/g; (b) Peanut chikki is cheaper', false],
                ],
                'solution' => "Step 1: Chikki cost per gram = 70.50 ÷ 210 ≈ ₹0.3357/g.\nStep 2: Potato chips cost per gram = 33.25 ÷ 110 ≈ ₹0.3023/g.\nStep 3: Since 0.3023 < 0.3357, potato chips are cheaper per gram.\nAnswer: (a) Chikki ≈ ₹0.336/g, Chips ≈ ₹0.302/g; (b) Potato chips are cheaper",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Dwarakanath’s Notebook Shop): Dwarakanath buys notebooks at ₹23.60 per piece and sells each at ₹30. (a) What is his profit per notebook? (b) How much total profit does he make if he sells 50 notebooks in a week?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) ₹6.40 per notebook; (b) ₹320', true],
                    ['(a) ₹6.60 per notebook; (b) ₹330', false],
                    ['(a) ₹7.40 per notebook; (b) ₹370', false],
                    ['(a) ₹6.40 per notebook; (b) ₹3200', false],
                ],
                'solution' => "Step 1: (a) Profit per notebook = 30.00 – 23.60 = ₹6.40.\nStep 2: (b) Total profit for 50 notebooks = 50 × 6.40 = ₹320.\nAnswer: (a) ₹6.40 per notebook; (b) ₹320",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Another Peek Beyond the Point, Board Set-1',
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
