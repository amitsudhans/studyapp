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

class Class7MathsPart2Chapter4DecimalsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Evaluate: 678 ÷ 1000',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.678', true],
                    ['6.78', false],
                    ['0.0678', false],
                    ['67.8', false],
                ],
                'solution' => "Step 1: Move the decimal point 3 places left from 678: 0.678.\nAnswer: 0.678",
            ],
            [
                'name' => '[Board S5] Q2. Express 43/100 as a decimal.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.43', true],
                    ['4.3', false],
                    ['0.043', false],
                    ['43.0', false],
                ],
                'solution' => "Step 1: 43 ÷ 100 = 0.43.\nAnswer: 0.43",
            ],
            [
                'name' => '[Board S5] Q3. Evaluate: 0.92 × 100',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['92', true],
                    ['9.2', false],
                    ['920', false],
                    ['0.0092', false],
                ],
                'solution' => "Step 1: Move the decimal point 2 places right: 92.\nAnswer: 92",
            ],
            [
                'name' => '[Board S5] Q4. Find the value of 1.8 × 1.2 (given 18 × 12 = 216).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2.16', true],
                    ['21.6', false],
                    ['0.216', false],
                    ['216', false],
                ],
                'solution' => "Step 1: 1 + 1 = 2 decimal places in 216 ⇒ 2.16.\nAnswer: 2.16",
            ],
            [
                'name' => '[Board S5] Q5. Evaluate: 3.6 ÷ 0.9',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['0.4', false],
                    ['40', false],
                    ['3.24', false],
                ],
                'solution' => "Step 1: Multiply both by 10: 36 ÷ 9 = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following is equal to 1/(5 × 5 × 5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.008', true],
                    ['0.04', false],
                    ['0.0016', false],
                    ['0.08', false],
                ],
                'solution' => "Step 1: 1/125 = 8/1000 = 0.008.\nAnswer: 0.008",
            ],
            [
                'name' => '[Board S5] Q7. Evaluate: 0.306 × 10',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.06', true],
                    ['30.6', false],
                    ['0.0306', false],
                    ['306', false],
                ],
                'solution' => "Step 1: Shift decimal point 1 place right: 3.06.\nAnswer: 3.06",
            ],
            [
                'name' => '[Board S5] Q8. What is 25 ÷ 2.5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['1', false],
                    ['100', false],
                    ['0.1', false],
                ],
                'solution' => "Step 1: 250 ÷ 25 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S5] Q9. Which of the following products is GREATER than both factors?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.4 × 6.5', true],
                    ['0.75 × 0.4', false],
                    ['0.75 × 5', false],
                    ['0.25 × 0.8', false],
                ],
                'solution' => "Step 1: Both 3.4 > 1 and 6.5 > 1, so their product 22.1 is greater than both.\nAnswer: 3.4 × 6.5",
            ],
            [
                'name' => '[Board S5] Q10. Evaluate: 0.132 ÷ 4',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.033', true],
                    ['0.33', false],
                    ['3.3', false],
                    ['0.0033', false],
                ],
                'solution' => "Step 1: 132 ÷ 4 = 33; with 3 decimal places ⇒ 0.033.\nAnswer: 0.033",
            ],
            [
                'name' => '[Board S5] Q11. What is 100 ÷ 11 as a decimal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9.0909...', true],
                    ['9.999...', false],
                    ['9.111...', false],
                    ['0.909...', false],
                ],
                'solution' => "Step 1: 100 ÷ 11 = 9 + 1/11 = 9 + 0.0909... = 9.0909...\nAnswer: 9.0909...",
            ],
            [
                'name' => '[Board S5] Q12. Find the value of 1.5 × 0.2.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.3', true],
                    ['3', false],
                    ['0.03', false],
                    ['30', false],
                ],
                'solution' => "Step 1: 15 × 2 = 30; 1 + 1 = 2 decimal places ⇒ 0.30 = 0.3.\nAnswer: 0.3",
            ],
            [
                'name' => '[Board S5] Q13. In 1000 calendar years under the Gregorian leap year rule, how many leap years are there?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['242 (in years 1 to 1000, since 400 and 800 are leap years)', true],
                    ['250', false],
                    ['240', false],
                    ['200', false],
                ],
                'solution' => "Step 1: 250 multiples of 4 minus 10 multiples of 100 plus 2 multiples of 400 (400, 800) = 242 leap years.\nAnswer: 242 (in years 1 to 1000, since 400 and 800 are leap years)",
            ],
            [
                'name' => '[Board S5] Q14. Evaluate: 0.84 ÷ 7',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.12', true],
                    ['1.2', false],
                    ['0.012', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 84 ÷ 7 = 12; with 2 decimal places ⇒ 0.12.\nAnswer: 0.12",
            ],
            [
                'name' => '[Board S5] Q15. What is 23.02 × 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['230.2', true],
                    ['2.302', false],
                    ['2302', false],
                    ['23.2', false],
                ],
                'solution' => "Step 1: Shift decimal point 1 place right: 230.2.\nAnswer: 230.2",
            ],
            [
                'name' => '[Board S5] Q16. Find the value of 1/(2 × 2 × 2).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.125', true],
                    ['0.25', false],
                    ['0.0625', false],
                    ['0.5', false],
                ],
                'solution' => "Step 1: 1/8 = 125/1000 = 0.125.\nAnswer: 0.125",
            ],
            [
                'name' => '[Board S5] Q17. Evaluate: 5.5 × 0.04',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.22', true],
                    ['2.2', false],
                    ['0.022', false],
                    ['22', false],
                ],
                'solution' => "Step 1: 55 × 4 = 220; 1 + 2 = 3 decimal places ⇒ 0.220 = 0.22.\nAnswer: 0.22",
            ],
            [
                'name' => '[Board S5] Q18. If a regular 12-sided polygon has perimeter 208.8 cm, what is the length of each side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17.4 cm', true],
                    ['1.74 cm', false],
                    ['174 cm', false],
                    ['16.4 cm', false],
                ],
                'solution' => "Step 1: 208.8 ÷ 12 = 17.4 cm.\nAnswer: 17.4 cm",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): 128 ÷ 0.4 = 320. Reason (R): Dividing a positive number by a positive number less than 1 gives a quotient greater than the dividend.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: 128 ÷ 0.4 = 1280 ÷ 4 = 320 > 128. Both A and R are true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 0.039 m is equal to 39 cm. Reason (R): 1 m = 100 cm.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: 0.039 m × 100 = 3.9 cm (or 39 mm), not 39 cm. Thus A is false and R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S5] Q21. Write 847/10000 as a sum of decimal fractions and as a decimal.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8/100 + 4/1000 + 7/10000 = 0.08 + 0.004 + 0.0007 = 0.0847', true],
                    ['8/10 + 4/100 + 7/1000 = 0.847', false],
                    ['8/1000 + 4/10000 + 7/100000 = 0.00847', false],
                    ['84/100 + 7/1000 = 0.847', false],
                ],
                'solution' => "Step 1: 847/10000 = 800/10000 + 40/10000 + 7/10000 = 8/100 + 4/1000 + 7/10000.\nStep 2: = 0.08 + 0.004 + 0.0007 = 0.0847.\nAnswer: 8/100 + 4/1000 + 7/10000 = 0.08 + 0.004 + 0.0007 = 0.0847",
            ],
            [
                'name' => '[Board S5] Q22. Find the products: (a) 0.45 × 1.2 and (b) 3.06 × 2.5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 0.54 and (b) 7.65', true],
                    ['(a) 5.4 and (b) 7.65', false],
                    ['(a) 0.54 and (b) 76.5', false],
                    ['(a) 0.054 and (b) 7.65', false],
                ],
                'solution' => "Step 1: (a) 45 × 12 = 540; 2 + 1 = 3 decimal places ⇒ 0.540 = 0.54.\nStep 2: (b) 306 × 25 = 7650; 2 + 1 = 3 decimal places ⇒ 7.650 = 7.65.\nAnswer: (a) 0.54 and (b) 7.65",
            ],
            [
                'name' => '[Board S5] Q23. Evaluate: (a) 6.25 ÷ 2.5 and (b) 14.4 ÷ 0.12.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2.5 and (b) 120', true],
                    ['(a) 25 and (b) 12', false],
                    ['(a) 2.5 and (b) 12', false],
                    ['(a) 0.25 and (b) 120', false],
                ],
                'solution' => "Step 1: (a) 62.5 ÷ 25 = 2.5.\nStep 2: (b) 1440 ÷ 12 = 120.\nAnswer: (a) 2.5 and (b) 120",
            ],
            [
                'name' => '[Board S5] Q24. Find the quotients: (a) 13/4 and (b) 1217/2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3.25 and (b) 608.5', true],
                    ['(a) 3.75 and (b) 608.5', false],
                    ['(a) 3.25 and (b) 60.85', false],
                    ['(a) 3.25 and (b) 608.25', false],
                ],
                'solution' => "Step 1: (a) 13/4 = 325/100 = 3.25.\nStep 2: (b) 1217/2 = 6085/10 = 608.5.\nAnswer: (a) 3.25 and (b) 608.5",
            ],
            [
                'name' => '[Board S5] Q25. A cyclist rides at 14.2 km/hr. How far does he travel in 3.5 hours?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['49.7 km', true],
                    ['4.97 km', false],
                    ['497 km', false],
                    ['42.7 km', false],
                ],
                'solution' => "Step 1: 142 × 35 = 4970.\nStep 2: 1 + 1 = 2 decimal places ⇒ 49.70 = 49.7 km.\nAnswer: 49.7 km",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S5] Q26. State the 3-step rule to divide any whole number (e.g., 123) by 10, 100, or 1000, and apply it to 123 ÷ 10, 24 ÷ 100, and 12 ÷ 1000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Place decimal at end, count zeroes in divisor, move decimal left by that count (padding zeroes if needed): 12.3, 0.24, 0.012', true],
                    ['Move decimal right by the number of zeroes: 1230, 2400, 12000', false],
                    ['1.23, 0.24, 0.12', false],
                    ['12.3, 2.4, 0.012', false],
                ],
                'solution' => "Step 1: Place a decimal point at the end of the dividend (e.g., 123.).\nStep 2: Count the zeroes in the divisor (10→1, 100→2, 1000→3).\nStep 3: Move the decimal point left by that count, adding leading zeroes if needed: 12.3, 0.24, 0.012.\nAnswer: Place decimal at end, count zeroes in divisor, move decimal left by that count (padding zeroes if needed): 12.3, 0.24, 0.012",
            ],
            [
                'name' => '[Board S5] Q27. Find the quotients using place value (long division): (a) 0.06 ÷ 5 and (b) 9.5 ÷ 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 0.012 and (b) 2.375', true],
                    ['(a) 0.12 and (b) 2.375', false],
                    ['(a) 0.012 and (b) 2.35', false],
                    ['(a) 0.0012 and (b) 23.75', false],
                ],
                'solution' => "Step 1: (a) 0 Ones ÷ 5 = 0; 0 Tenths ÷ 5 = 0; 6 Hundredths ÷ 5 = 1 Hundredth + 10 Thousandths ÷ 5 = 2 Thousandths ⇒ 0.012.\nStep 2: (b) 9 ÷ 4 = 2 (10+5=15 Tenths ÷ 4 = 3 Tenths; 30 Hundredths ÷ 4 = 7 Hundredths; 20 Thousandths ÷ 4 = 5 Thousandths) ⇒ 2.375.\nAnswer: (a) 0.012 and (b) 2.375",
            ],
            [
                'name' => '[Board S5] Q28. A car covers 12.5 km per litre of petrol. How much distance will it cover with 7.5 litres, and how many litres are needed for 150 km?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['93.75 km; 12 litres', true],
                    ['93.75 km; 10 litres', false],
                    ['9.375 km; 12 litres', false],
                    ['93.75 km; 15 litres', false],
                ],
                'solution' => "Step 1: Distance = 12.5 × 7.5 = 93.75 km.\nStep 2: Litres for 150 km = 150 ÷ 12.5 = 1500 ÷ 125 = 12 litres.\nAnswer: 93.75 km; 12 litres",
            ],
            [
                'name' => '[Board S5] Q29. Evaluate: (a) 2.56 ÷ 0.8, (b) 0.72 ÷ 0.09, and (c) 14.7 ÷ 0.35.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3.2, (b) 8, and (c) 42', true],
                    ['(a) 32, (b) 0.8, and (c) 4.2', false],
                    ['(a) 3.2, (b) 80, and (c) 42', false],
                    ['(a) 0.32, (b) 8, and (c) 420', false],
                ],
                'solution' => "Step 1: (a) 25.6 ÷ 8 = 3.2.\nStep 2: (b) 72 ÷ 9 = 8.\nStep 3: (c) 1470 ÷ 35 = 42.\nAnswer: (a) 3.2, (b) 8, and (c) 42",
            ],
            [
                'name' => '[Board S5] Q30. A rectangular garden has length 14.5 m and breadth 8.2 m. Find its area and the cost of fencing it at ₹18.50 per metre.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Area = 118.9 sq. m; Fencing cost = ₹839.90', true],
                    ['Area = 118.9 sq. m; Fencing cost = ₹419.95', false],
                    ['Area = 11.89 sq. m; Fencing cost = ₹839.90', false],
                    ['Area = 120.9 sq. m; Fencing cost = ₹839.90', false],
                ],
                'solution' => "Step 1: Area = 14.5 × 8.2 = 118.9 sq. m.\nStep 2: Perimeter = 2 × (14.5 + 8.2) = 2 × 22.7 = 45.4 m.\nStep 3: Fencing cost = 45.4 × 18.50 = ₹839.90.\nAnswer: Area = 118.9 sq. m; Fencing cost = ₹839.90",
            ],
            [
                'name' => '[Board S5] Q31. Arrange in increasing order: 0.45 × 0.2, 0.45 ÷ 0.2, 0.45, 0.45 × 2.5, 0.45 ÷ 2.5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['0.45 × 0.2 (0.09) < 0.45 ÷ 2.5 (0.18) < 0.45 < 0.45 × 2.5 (1.125) < 0.45 ÷ 0.2 (2.25)', true],
                    ['0.45 ÷ 2.5 < 0.45 × 0.2 < 0.45 < 0.45 × 2.5 < 0.45 ÷ 0.2', false],
                    ['0.45 × 0.2 < 0.45 < 0.45 ÷ 2.5 < 0.45 ÷ 0.2 < 0.45 × 2.5', false],
                    ['0.45 ÷ 0.2 < 0.45 × 2.5 < 0.45 < 0.45 ÷ 2.5 < 0.45 × 0.2', false],
                ],
                'solution' => "Step 1: Compute each: 0.45 × 0.2 = 0.09; 0.45 ÷ 2.5 = 0.18; 0.45; 0.45 × 2.5 = 1.125; 0.45 ÷ 0.2 = 2.25.\nStep 2: Order: 0.09 < 0.18 < 0.45 < 1.125 < 2.25.\nAnswer: 0.45 × 0.2 (0.09) < 0.45 ÷ 2.5 (0.18) < 0.45 < 0.45 × 2.5 (1.125) < 0.45 ÷ 0.2 (2.25)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S5] Q32. A 3.6 m × 2.4 m floor is to be tiled with square tiles of side 0.3 m. (a) Find the area of the floor and of one tile. (b) How many tiles are needed? (c) If each tile costs ₹45.50, find the total cost.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Floor = 8.64 sq. m, Tile = 0.09 sq. m; (b) 96 tiles; (c) ₹4,368', true],
                    ['(a) Floor = 8.64 sq. m, Tile = 0.9 sq. m; (b) 10 tiles; (c) ₹455', false],
                    ['(a) Floor = 8.64 sq. m, Tile = 0.09 sq. m; (b) 48 tiles; (c) ₹2,184', false],
                    ['(a) Floor = 6.0 sq. m, Tile = 0.09 sq. m; (b) 96 tiles; (c) ₹4,368', false],
                ],
                'solution' => "Step 1: (a) Floor area = 3.6 × 2.4 = 8.64 sq. m; Tile area = 0.3 × 0.3 = 0.09 sq. m.\nStep 2: (b) Number of tiles = 8.64 ÷ 0.09 = 864 ÷ 9 = 96 tiles.\nStep 3: (c) Total cost = 96 × 45.50 = ₹4,368.\nAnswer: (a) Floor = 8.64 sq. m, Tile = 0.09 sq. m; (b) 96 tiles; (c) ₹4,368",
            ],
            [
                'name' => '[Board S5] Q33. Divide 1 by 17 (up to 6 decimal places) using long division to begin finding the repeating block for the cyclic number associated with 1/17.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['0.058823... (remainders: 1, 10, 15, 14, 4, 6, ...)', true],
                    ['0.058823 (terminates)', false],
                    ['0.588235...', false],
                    ['0.062500...', false],
                ],
                'solution' => "Step 1: 10 ÷ 17 = 0 (rem 10); 100 ÷ 17 = 5 (rem 15).\nStep 2: 150 ÷ 17 = 8 (rem 14); 140 ÷ 17 = 8 (rem 4).\nStep 3: 40 ÷ 17 = 2 (rem 6); 60 ÷ 17 = 3 (rem 9).\nStep 4: Thus 1 ÷ 17 = 0.058823... (it has a 16-digit repeating cycle).\nAnswer: 0.058823... (remainders: 1, 10, 15, 14, 4, 6, ...)",
            ],
            [
                'name' => '[Board S5] Q34. Explain why the rule for multiplying two decimals (“multiply as whole numbers, then count total decimal places”) works, using 5.96 × 24.8 as an example.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['5.96 = 596/100 and 24.8 = 248/10; multiplying gives (596 × 248)/(100 × 10) = 147808/1000 = 147.808, so the denominator zeroes equal the sum of decimal places (2 + 1 = 3)', true],
                    ['Because decimal points always move to the right when multiplying', false],
                    ['5.96 × 24.8 = 1478.08 because 24.8 has 1 decimal place', false],
                    ['Only the larger decimal place count is used', false],
                ],
                'solution' => "Step 1: Convert both decimals to decimal fractions: 5.96 = 596/100 (2 zeroes) and 24.8 = 248/10 (1 zero).\nStep 2: Multiply numerators: 596 × 248 = 147808.\nStep 3: Multiply denominators: 100 × 10 = 1000 (2 + 1 = 3 zeroes).\nStep 4: Dividing 147808 by 1000 places the decimal point 3 digits from the right: 147.808.\nAnswer: 5.96 = 596/100 and 24.8 = 248/10; multiplying gives (596 × 248)/(100 × 10) = 147808/1000 = 147.808, so the denominator zeroes equal the sum of decimal places (2 + 1 = 3)",
            ],
            [
                'name' => '[Board S5] Q35. Complete all metric conversions: (a) 5.5 km = ___ m, (b) 35 cm = ___ m, (c) 68 g = ___ kg, (d) 9.02 m = ___ mm, (e) 125.5 ml = ___ l.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5500 m, (b) 0.35 m, (c) 0.068 kg, (d) 9020 mm, (e) 0.1255 l', true],
                    ['(a) 550 m, (b) 3.5 m, (c) 0.68 kg, (d) 902 mm, (e) 1.255 l', false],
                    ['(a) 5500 m, (b) 0.35 m, (c) 0.68 kg, (d) 9020 mm, (e) 0.1255 l', false],
                    ['(a) 5500 m, (b) 0.035 m, (c) 0.068 kg, (d) 9020 mm, (e) 12.55 l', false],
                ],
                'solution' => "Step 1: (a) 5.5 × 1000 = 5500 m.\nStep 2: (b) 35 ÷ 100 = 0.35 m.\nStep 3: (c) 68 ÷ 1000 = 0.068 kg.\nStep 4: (d) 9.02 × 1000 = 9020 mm.\nStep 5: (e) 125.5 ÷ 1000 = 0.1255 l.\nAnswer: (a) 5500 m, (b) 0.35 m, (c) 0.068 kg, (d) 9020 mm, (e) 0.1255 l",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S5] Q36. Case Study (Banana Stall Profit): Shyamala buys 3 kg of bananas at ₹30/kg (getting 35 bananas in all). (a) If she sells each banana at ₹5, what is her total profit? (b) If 5 bananas spoil and she sells the remaining 30 at ₹5 each, what is her new profit?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) ₹85; (b) ₹60', true],
                    ['(a) ₹175; (b) ₹150', false],
                    ['(a) ₹85; (b) ₹75', false],
                    ['(a) ₹90; (b) ₹60', false],
                ],
                'solution' => "Step 1: Cost Price = 3 × 30 = ₹90.\nStep 2: (a) SP = 35 × 5 = ₹175 ⇒ Profit = 175 – 90 = ₹85.\nStep 3: (b) New SP = 30 × 5 = ₹150 ⇒ New Profit = 150 – 90 = ₹60.\nAnswer: (a) ₹85; (b) ₹60",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Magic Number 142857): When dividing 1 by 7, the repeating block is 142857. (a) What are 142857 × 3 and 142857 × 5? (b) Without full division, write the repeating decimal for 3/7.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 428571 and 714285; (b) 0.428571428571...', true],
                    ['(a) 285714 and 857142; (b) 0.285714...', false],
                    ['(a) 428571 and 714285; (b) 0.373737...', false],
                    ['(a) 571428 and 714285; (b) 0.571428...', false],
                ],
                'solution' => "Step 1: (a) 142857 × 3 = 428571 and 142857 × 5 = 714285.\nStep 2: (b) Since 1/7 = 0.142857..., 3/7 = 3 × (1/7) = 0.428571428571...\nAnswer: (a) 428571 and 714285; (b) 0.428571428571...",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Earth’s Orbit & Seasons): The Earth takes 365.2422 days per revolution, while a calendar year has 365 days. (a) How many extra days accumulate in 4 years? (b) How many days are in 4 calendar years with 1 leap year, and how close is that to 4 × 365.2422?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 0.9688 days; (b) 1461 calendar days vs 1460.9688 actual days (difference 0.0312 days)', true],
                    ['(a) 0.2422 days; (b) 1460 calendar days', false],
                    ['(a) 1.0000 days; (b) 1461 calendar days vs 1461 actual days', false],
                    ['(a) 0.9688 days; (b) 1464 calendar days', false],
                ],
                'solution' => "Step 1: (a) 4 × 0.2422 = 0.9688 extra days.\nStep 2: (b) 4 calendar years with 1 leap year = 4 × 365 + 1 = 1461 days.\nStep 3: Actual = 4 × 365.2422 = 1460.9688 days (calendar is 0.0312 days longer).\nAnswer: (a) 0.9688 days; (b) 1461 calendar days vs 1460.9688 actual days (difference 0.0312 days)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Another Peek Beyond the Point, Board Set-5',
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
