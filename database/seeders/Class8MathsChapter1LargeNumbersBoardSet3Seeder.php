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

class Class8MathsChapter1LargeNumbersBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 1: Large Numbers Around Us.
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
                'name' => 'Chapter 1: Large Numbers Around Us',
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
                'name' => '[Board S3] What is the largest 4-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Put the largest digit (9) in all 4 places: thousands, hundreds, tens, and ones.\nStep 2: This gives 9,999.\nStep 3: Adding 1 gives 10,000, which is the smallest 5-digit number.\nAnswer: 9,999.",
                'options' => [
                    ['9,999', true],
                    ['10,000', false],
                    ['99,999', false],
                    ['1,000', false],
                ],
            ],
            [
                'name' => '[Board S3] How is 27,30,000 written in words in the Indian place value system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Break 27,30,000 into Indian periods from right to left: 000 (ones), 30 (thousands), 27 (lakhs).\nStep 2: Read each non-zero period with its place name: 27 lakh and 30 thousand.\nStep 3: Write in words: Twenty-seven lakh thirty thousand.\nAnswer: Twenty-seven lakh thirty thousand.",
                'options' => [
                    ['Twenty-seven lakh thirty thousand', true],
                    ['Two crore seventy-three lakh', false],
                    ['Twenty-seven lakh three thousand', false],
                    ['Two lakh seventy-three thousand', false],
                ],
            ],
            [
                'name' => '[Board S3] Which numeral represents "One lakh twenty-three thousand four hundred and fifty-six"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify each Indian period:\n- Lakhs period: One lakh = 1,00,000\n- Thousands period: Twenty-three thousand = 23,000\n- Ones period: Four hundred fifty-six = 456\nStep 2: Add them together: 1,00,000 + 23,000 + 456 = 1,23,456.\nAnswer: 1,23,456.",
                'options' => [
                    ['1,23,456', true],
                    ['12,34,560', false],
                    ['1,23,546', false],
                    ['1,02,34,56', false],
                ],
            ],
            [
                'name' => '[Board S3] How many times should the +1000 button be pressed to display 1,00,000 (One lakh)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press of +1000 adds 1,000.\nStep 2: Divide 1,00,000 by 1,000: 1,00,000 ÷ 1,000 = 100.\nStep 3: Thus, 100 thousands make one lakh.\nAnswer: 100 times.",
                'options' => [
                    ['100', true],
                    ['1000', false],
                    ['10', false],
                    ['10,000', false],
                ],
            ],
            [
                'name' => '[Board S3] How many times should the +100 button on Handy Hundreds be pressed to show 97,600?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press of +100 adds 100.\nStep 2: Divide 97,600 by 100 (remove two trailing zeroes): 97,600 ÷ 100 = 976.\nAnswer: 976 times.",
                'options' => [
                    ['976', true],
                    ['9760', false],
                    ['97', false],
                    ['97,600', false],
                ],
            ],
            [
                'name' => '[Board S3] Tedious Tens (+10) was pressed 435 times from 0. What number is shown?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press adds 10.\nStep 2: Multiply 435 by 10: 435 × 10 = 4,350.\nAnswer: 4350.",
                'options' => [
                    ['4350', true],
                    ['43,500', false],
                    ['435', false],
                    ['4305', false],
                ],
            ],
            [
                'name' => '[Board S3] How are commas placed in the American (International) number system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In the American/International system, periods represent thousands, millions, billions, etc.\nStep 2: Each period has 3 digits (ones, tens, hundreds of that group).\nStep 3: Therefore, commas are placed every 3 digits from right to left (3-3-3-3...).\nAnswer: 3-3-3-3... from right to left.",
                'options' => [
                    ['3-3-3-3... from right to left', true],
                    ['3-2-2-2... from right to left', false],
                    ['2-2-2-3... from right to left', false],
                    ['3-3-2-2... from right to left', false],
                ],
            ],
            [
                'name' => '[Board S3] Which number in the American system equals 10 crores (10,00,00,000)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 10 crores in digits: 10,00,00,000 (1 followed by 8 zeroes).\nStep 2: Regroup the digits in 3-3-3 from right to left: 100,000,000.\nStep 3: Read 100,000,000 in the American system: Hundred million.\nAnswer: Hundred million.",
                'options' => [
                    ['Hundred million', true],
                    ['Ten million', false],
                    ['One billion', false],
                    ['One million', false],
                ],
            ],
            [
                'name' => '[Board S3] A school has 732 people (students, teachers, and staff). To ensure everyone gets at least one sweet, how should the principal approximate the order?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Actual number of people = 732.\nStep 2: If the principal rounds down to 700, 32 people will not get a sweet.\nStep 3: Therefore, the principal should round UP to 750 sweets.\nAnswer: Round up to 750 sweets.",
                'options' => [
                    ['Round up to 750 sweets', true],
                    ['Round down to 700 sweets', false],
                    ['Round down to 500 sweets', false],
                    ['Round up to 10,000 sweets', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate quickly: 250 × 120.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite 250 as 1000 ÷ 4.\nStep 2: 250 × 120 = (1000 ÷ 4) × 120 = 1000 × (120 ÷ 4).\nStep 3: 120 ÷ 4 = 30.\nStep 4: 1000 × 30 = 30,000.\nAnswer: 30,000.",
                'options' => [
                    ['30,000', true],
                    ['3000', false],
                    ['3,00,000', false],
                    ['25,000', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the product 103 × 103, following 101 × 101 = 10201 and 102 × 102 = 10404?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Look at the pattern: 101² = 10201 (middle 2 = 2×1, end 01 = 1²); 102² = 10404 (middle 4 = 2×2, end 04 = 2²).\nStep 2: For 103 × 103: middle = 2 × 3 = 6 → 106, end = 3² = 09 → 10609.\nStep 3: Verify: (100 + 3)² = 10,000 + 600 + 9 = 10,609.\nAnswer: 10609.",
                'options' => [
                    ['10609', true],
                    ['10309', false],
                    ['10603', false],
                    ['10906', false],
                ],
            ],
            [
                'name' => '[Board S3] How many digits can the product of an 8-digit number and a 3-digit number have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Use the digit-count rule: an m-digit × n-digit product has (m + n − 1) or (m + n) digits.\nStep 2: Here m = 8 and n = 3.\nStep 3: Minimum digits = 8 + 3 − 1 = 10; maximum digits = 8 + 3 = 11.\nAnswer: 10 or 11 digits.",
                'options' => [
                    ['10 or 11 digits', true],
                    ['8 or 9 digits', false],
                    ['11 or 12 digits', false],
                    ['9 or 10 digits', false],
                ],
            ],
            [
                'name' => '[Board S3] If you eat 2 varieties of rice per day for 100 years (365 days/year), how many varieties will you eat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Total days in 100 years = 100 × 365 = 36,500 days.\nStep 2: Multiply by 2 varieties per day: 36,500 × 2 = 73,000 varieties.\nAnswer: 73,000.",
                'options' => [
                    ['73,000', true],
                    ['36,500', false],
                    ['1,09,500', false],
                    ['7,30,000', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the approximate distance between the Earth and the Sun given by 2100 × 70,000 km?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply the non-zero parts: 21 × 7 = 147.\nStep 2: Count total trailing zeroes: 2 zeroes (from 2100) + 4 zeroes (from 70,000) = 6 zeroes.\nStep 3: Write 147 followed by 6 zeroes and place Indian commas: 14,70,00,000 km (147 million km).\nAnswer: 14,70,00,000 km.",
                'options' => [
                    ['14,70,00,000 km', true],
                    ['1,47,00,000 km', false],
                    ['14,70,000 km', false],
                    ['1,47,00,00,000 km', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following gives the smallest number of button clicks on Systematic Sippy (+1, +10, +100, +1000, +10000) to form 56,354?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Expand 56,354 by place value: (5×10000) + (6×1000) + (3×100) + (5×10) + (4×1).\nStep 2: Sum the digits to get the minimum clicks: 5 + 6 + 3 + 5 + 4 = 23.\nAnswer: 23.",
                'options' => [
                    ['23', true],
                    ['21', false],
                    ['25', false],
                    ['19', false],
                ],
            ],
            [
                'name' => '[Board S3] In 2011, Pune’s population was 31,15,431 compared to 25,38,473 in 2001. Approximately by how many lakhs did Pune’s population increase?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Round 2011 population (31,15,431) to ~31 lakh.\nStep 2: Round 2001 population (25,38,473) to ~25 lakh.\nStep 3: Approximate increase = 31 − 25 = 6 lakh (exact: 31,15,431 − 25,38,473 = 5,76,958).\nAnswer: About 6 lakh.",
                'options' => [
                    ['About 6 lakh', true],
                    ['About 12 lakh', false],
                    ['About 2 lakh', false],
                    ['About 15 lakh', false],
                ],
            ],
            [
                'name' => '[Board S3] How many days are there in y years (ignoring leap years)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: One normal year has 365 days.\nStep 2: For y years, multiply 365 by y to get 365 × y days.\nAnswer: 365 × y.",
                'options' => [
                    ['365 × y', true],
                    ['365 + y', false],
                    ['366 × y', false],
                    ['365 ÷ y', false],
                ],
            ],
            [
                'name' => '[Board S3] Write "One crore one lakh one thousand ten" in Indian place value notation.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Break into Indian periods:\n- Crores: 1 → 1,00,00,000\n- Lakhs: 01 → 1,00,000\n- Thousands: 01 → 1,000\n- Ones: 010 → 10\nStep 2: Combine: 1,01,01,010.\nAnswer: 1,01,01,010.",
                'options' => [
                    ['1,01,01,010', true],
                    ['1,10,10,010', false],
                    ['1,01,10,010', false],
                    ['10,10,10,10', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The smallest number of button clicks on Systematic Sippy to obtain a number equals the sum of its digits. Reason (R): Systematic Sippy uses each power-of-10 button as many times as the corresponding digit in the Indian place value notation.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Whenever we trade 1 higher power-of-10 click for 10 lower clicks (like 1×100 → 10×10), the click count increases by 9. Thus the standard place value digits give the minimum clicks, which equals the sum of digits. So A is true.\nStep 2: Check Reason (R): That minimal representation uses each power-of-10 button according to its digit in place value notation. So R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 1,00,000 people standing shoulder-to-shoulder in a line stretch about 38 km. Reason (R): 1 lakh is always considered a small number in every real-life context.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): As discussed by Roxie in Section 1.1, 1 lakh people shoulder-to-shoulder stretch about 38 km. So A is true.\nStep 2: Check Reason (R): Whether 1 lakh feels large or small depends on context (e.g., 1 lakh years/days is huge, while 1 lakh bacteria in soil or hairs on a head fits in a small space). So R is false.\nAnswer: A is true, but R is false.",
                'options' => [
                    ['A is true, but R is false.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] How many hundreds are required to make (a) ten thousand (10,000) and (b) fifty three thousand (53,000)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a) 10,000, divide by 100: 10,000 ÷ 100 = 100 hundreds.\nStep 2: For (b) 53,000, divide by 100: 53,000 ÷ 100 = 530 hundreds.\nAnswer: 100 and 530.",
                'options' => [
                    ['100 and 530', true],
                    ['1000 and 530', false],
                    ['100 and 53', false],
                    ['10 and 5300', false],
                ],
            ],
            [
                'name' => '[Board S3] Write 4050678 in Indian place value notation and in words in the Indian system.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Insert commas in 4050678 using the Indian 3-2-2 pattern from right to left: 40,50,678.\nStep 2: Read each period: 40 lakh, 50 thousand, 678.\nStep 3: Write in words: Forty lakh fifty thousand six hundred seventy-eight.\nAnswer: 40,50,678 — Forty lakh fifty thousand six hundred seventy-eight.",
                'options' => [
                    ['40,50,678 — Forty lakh fifty thousand six hundred seventy-eight', true],
                    ['4,05,06,78 — Four crore five lakh six hundred seventy-eight', false],
                    ['40,50,678 — Four million fifty thousand six hundred seventy-eight', false],
                    ['40,05,678 — Forty lakh five thousand six hundred seventy-eight', false],
                ],
            ],
            [
                'name' => '[Board S3] Estimate 14,63,128 − 4,90,020: will the difference be greater than or less than 9,63,128? Find the exact difference.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Notice that 14,63,128 − 5,00,000 = 9,63,128.\nStep 2: Since we are subtracting 4,90,020 (which is less than 5,00,000), the remaining difference will be greater than 9,63,128.\nStep 3: Compute the exact difference: 14,63,128 − 4,90,020 = 9,73,108.\nAnswer: Greater than 9,63,128; exact = 9,73,108.",
                'options' => [
                    ['Greater than 9,63,128; exact = 9,73,108', true],
                    ['Less than 9,63,128; exact = 9,53,108', false],
                    ['Greater than 9,63,128; exact = 9,63,108', false],
                    ['Equal to 9,63,128', false],
                ],
            ],
            [
                'name' => '[Board S3] Calculate quickly: (a) 25 × 12 and (b) 2500 × 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), write 25 = 100 ÷ 4, so 25 × 12 = 100 × (12 ÷ 4) = 100 × 3 = 300.\nStep 2: For (b), write 2500 = 10,000 ÷ 4, so 2500 × 12 = 10,000 × (12 ÷ 4) = 10,000 × 3 = 30,000.\nAnswer: 300 and 30,000.",
                'options' => [
                    ['300 and 30,000', true],
                    ['300 and 3000', false],
                    ['250 and 25,000', false],
                    ['3000 and 30,000', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the weight of an adult blue whale given by 10,50,00,000 ÷ 700.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Cancel two zeroes from both numbers: 10,50,00,000 ÷ 700 = 10,50,000 ÷ 7.\nStep 2: Divide 105 by 7: 105 ÷ 7 = 15.\nStep 3: Keep the remaining 4 zeroes: 1,50,000 kg.\nAnswer: 1,50,000 kg.",
                'options' => [
                    ['1,50,000 kg', true],
                    ['15,000 kg', false],
                    ['15,00,000 kg', false],
                    ['7,50,000 kg', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Write 1020304050 in both Indian and American place value notations with their number names.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Indian system (3-2-2-2 from right): 1,02,03,04,050.\nStep 2: Indian name: One arab two crore three lakh four thousand fifty.\nStep 3: American system (3-3-3 from right): 1,020,304,050.\nStep 4: American name: One billion twenty million three hundred four thousand fifty.\nAnswer: Indian: 1,02,03,04,050; American: 1,020,304,050.",
                'options' => [
                    ['Indian: 1,02,03,04,050; American: 1,020,304,050', true],
                    ['Indian: 10,20,30,4050; American: 1,020,304,050', false],
                    ['Indian: 1,02,03,04,050; American: 102,030,4050', false],
                    ['Indian: 1,20,30,40,50; American: 1,020,304,050', false],
                ],
            ],
            [
                'name' => '[Board S3] Write expressions for two different ways to obtain 56,354 using Creative Chitti’s buttons (+1, +10, +100, +1000, +10000).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Way 1 — split into thousands, hundreds, tens, and ones: (56 × 1000) + (3 × 100) + (5 × 10) + (4 × 1) = 56,000 + 300 + 50 + 4 = 56,354.\nStep 2: Way 2 — trade 10 thousands for 100 hundreds, and 5 tens for 50 ones: (46 × 1000) + (103 × 100) + (54 × 1) = 46,000 + 10,300 + 54 = 56,354.\nAnswer: (56×1000)+(3×100)+(5×10)+(4×1) and (46×1000)+(103×100)+(54×1).",
                'options' => [
                    ['(56×1000)+(3×100)+(5×10)+(4×1) and (46×1000)+(103×100)+(54×1)', true],
                    ['(56×1000)+(30×100)+(5×10)+(4×1) and (46×1000)+(103×100)+(54×1)', false],
                    ['(5×1000)+(6×100)+(3×10)+(54×1) and (56×1000)+(354×10)', false],
                    ['(50×1000)+(6×1000)+(35×10)+(4×1) and (56×1000)+(35×100)+(4×1)', false],
                ],
            ],
            [
                'name' => '[Board S3] If 997 is made with 25 button clicks using (9×100) + (9×10) + (7×1), show how 997 can be made using 34 button clicks.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Notice that 34 − 25 = 9 extra clicks are needed.\nStep 2: Replacing 1 click of +100 with 10 clicks of +10 keeps the value at 100 while increasing total clicks by 10 − 1 = 9.\nStep 3: This gives (8 × 100) + (19 × 10) + (7 × 1) = 800 + 190 + 7 = 997.\nStep 4: Total clicks = 8 + 19 + 7 = 34.\nAnswer: (8 × 100) + (19 × 10) + (7 × 1) = 997.",
                'options' => [
                    ['(8 × 100) + (19 × 10) + (7 × 1) = 997', true],
                    ['(9 × 100) + (19 × 10) + (7 × 1) = 997', false],
                    ['(8 × 100) + (9 × 10) + (17 × 1) = 997', false],
                    ['(7 × 100) + (29 × 10) + (7 × 1) = 997', false],
                ],
            ],
            [
                'name' => '[Board S3] A calculator has only +10,000 and +100 buttons. Write the expression and total clicks for 65,30,000.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Check if 65,30,000 is an exact multiple of 10,000: 65,30,000 ÷ 10,000 = 653.\nStep 2: Write the expression: 653 × 10,000.\nStep 3: Since no +100 clicks are needed, total clicks = 653.\nAnswer: 653 × 10,000; 653 clicks.",
                'options' => [
                    ['653 × 10,000; 653 clicks', true],
                    ['65 × 10,000 + 30 × 100; 95 clicks', false],
                    ['6530 × 100; 6530 clicks', false],
                    ['600 × 10,000 + 530 × 100; 1130 clicks', false],
                ],
            ],
            [
                'name' => '[Board S3] Write the Indian place value numeral for "Nine billion eighty million seven hundred thousand six hundred".',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Write the number in the American (International) system first:\n- Billions: 9\n- Millions: 080\n- Thousands: 700\n- Ones: 600\n→ 9,080,700,600.\nStep 2: Re-insert commas using the Indian 3-2-2-2 pattern from right to left: 9,08,07,00,600.\nAnswer: 9,08,07,00,600.",
                'options' => [
                    ['9,08,07,00,600', true],
                    ['9,80,70,06,00', false],
                    ['90,80,70,600', false],
                    ['9,08,70,00,600', false],
                ],
            ],
            [
                'name' => '[Board S3] Find how many digits the product of a 12-digit number and a 13-digit number can have, and explain why.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Smallest 12-digit number is 10¹¹ and smallest 13-digit number is 10¹².\nStep 2: Smallest product = 10¹¹ × 10¹² = 10²³ (1 followed by 23 zeroes = 24 digits).\nStep 3: Every 12-digit number < 10¹² and every 13-digit number < 10¹³, so their product < 10²⁵ (which is the smallest 26-digit number). Thus, the product has at most 25 digits.\nAnswer: 24 or 25 digits.",
                'options' => [
                    ['24 or 25 digits', true],
                    ['25 or 26 digits', false],
                    ['23 or 24 digits', false],
                    ['12 or 13 digits', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Roxie travels 100 km every day. (a) How far does she travel in 1 year (365 days)? (b) How far in 10 years? (c) Can she reach the Moon (3,84,400 km away) in 10 years?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Distance travelled in 1 day = 100 km.\nStep 2: Distance in 1 year (365 days) = 100 × 365 = 36,500 km.\nStep 3: Distance in 10 years = 36,500 × 10 = 3,65,000 km.\nStep 4: Compare with the Earth–Moon distance (3,84,400 km): since 3,65,000 < 3,84,400, she cannot reach the Moon in 10 years (she falls short by 19,400 km).\nAnswer: 36,500 km in 1 year; 3,65,000 km in 10 years; No.",
                'options' => [
                    ['36,500 km in 1 year; 3,65,000 km in 10 years; No', true],
                    ['36,500 km in 1 year; 3,65,000 km in 10 years; Yes', false],
                    ['3,650 km in 1 year; 36,500 km in 10 years; No', false],
                    ['36,500 km in 1 year; 3,85,000 km in 10 years; Yes', false],
                ],
            ],
            [
                'name' => '[Board S3] You are given number cards 4000, 13000, 300, 70000, 150000, 20, 5 (each used at most once). Which combination gets closest to 12,45,000?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Multiply 70,000 × 20 to get close to 12,45,000: 70,000 × 20 = 14,00,000.\nStep 2: Subtract 1,50,000: 14,00,000 − 1,50,000 = 12,50,000 (5,000 above target).\nStep 3: Subtract 4,000: 12,50,000 − 4,000 = 12,46,000 (1,000 above target).\nStep 4: Subtract (300 × 5) = 1,500: 12,46,000 − 1,500 = 12,44,500 (only 500 away from 12,45,000).\nAnswer: (70,000 × 20) − 1,50,000 − 4,000 − (300 × 5) = 12,44,500.",
                'options' => [
                    ['(70,000 × 20) − 1,50,000 − 4,000 − (300 × 5) = 12,44,500', true],
                    ['(70,000 × 20) − 1,50,000 = 12,50,000', false],
                    ['(1,50,000 × 5) + 70,000 × 20 = 21,50,000', false],
                    ['(70,000 × 20) − 1,50,000 − 13,000 = 12,37,000', false],
                ],
            ],
            [
                'name' => '[Board S3] Give a 7-digit number name in English that has the maximum number of letters, and state how many letters it has.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Among single-digit and two-digit words, 'seventy seven' (12 letters) is the longest.\nStep 2: Fill all Indian periods of a 7-digit number with 7s: 77,77,777.\nStep 3: Write its name: Seventy seven lakh (16) + seventy seven thousand (20) + seven hundred (12) + seventy seven (12).\nStep 4: Count total letters: 16 + 20 + 12 + 12 = 60 letters.\nAnswer: 77,77,777 (60 letters).",
                'options' => [
                    ['77,77,777 (60 letters)', true],
                    ['99,99,999 (60 letters)', false],
                    ['10,30,285 (42 letters)', false],
                    ['88,88,888 (56 letters)', false],
                ],
            ],
            [
                'name' => '[Board S3] If all five nearest neighbours (nearest thousand, ten thousand, lakh, ten lakh, and crore) of a number are 5,00,00,000, what could the number be? Give a valid range.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: The tightest rounding condition is rounding to the nearest thousand (5,00,00,000).\nStep 2: A number rounds to 5,00,00,000 at the nearest thousand if it is at least 4,99,99,500 and less than 5,00,00,500 (i.e., up to 4,99,99,500–5,00,00,499).\nStep 3: Every number in this range also automatically rounds to 5,00,00,000 at the nearest ten thousand, lakh, ten lakh, and crore.\nStep 4: Count of such numbers = 5,00,00,499 − 4,99,99,500 + 1 = 1000 numbers.\nAnswer: Any number from 4,99,99,500 to 5,00,00,499 (1000 numbers).",
                'options' => [
                    ['Any number from 4,99,99,500 to 5,00,00,499 (1000 numbers)', true],
                    ['Only the single number 5,00,00,000', false],
                    ['Any number from 4,50,00,000 to 5,49,99,999', false],
                    ['Any number from 4,99,95,000 to 5,00,04,999', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study — Indian Cities Growth (2001–2011): Which four cities in the textbook table almost doubled their population between 2001 and 2011 (e.g., Bengaluru 43L → 84L, Hyderabad 36L → 68L, Surat 24L → 45L, Vadodara 17L → 36L)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Compare 2001 and 2011 populations for each city:\n- Bengaluru: 43,01,326 → 84,25,970 (≈ 1.96×)\n- Hyderabad: 36,37,483 → 68,09,970 (≈ 1.87×)\n- Surat: 24,33,835 → 44,67,797 (≈ 1.84×)\n- Vadodara: 16,90,000 → 35,52,371 (≈ 2.10×)\nStep 2: All four cities nearly doubled (or slightly more than doubled) in 10 years.\nAnswer: Bengaluru, Hyderabad, Surat, and Vadodara.",
                'options' => [
                    ['Bengaluru, Hyderabad, Surat, and Vadodara', true],
                    ['Mumbai, New Delhi, Chennai, and Kolkata', false],
                    ['Pune, Jaipur, Lucknow, and Kanpur', false],
                    ['Indore, Thane, Bhopal, and Patna', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study — Toothpick Digits Puzzle: Make the number 42,019 using toothpick digits (4 uses 4 sticks, 2 uses 5, 0 uses 6, 1 uses 2, 9 uses 6). How many sticks are needed in total, and which bigger number can be made by adding 2 sticks to 42,019?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Count sticks for 42,019: 4 (4) + 2 (5) + 0 (6) + 1 (2) + 9 (6) = 23 sticks.\nStep 2: Add 2 sticks to form a larger number: add 1 stick to '1' (2 → 3 sticks) to turn it into '7', and add 1 stick to '9' (6 → 7 sticks) to turn it into '8'.\nStep 3: This forms 42,078 (> 42,019) using 23 + 2 = 25 sticks.\nAnswer: 23 sticks; 42,078.",
                'options' => [
                    ['23 sticks; 42,078', true],
                    ['20 sticks; 42,078', false],
                    ['23 sticks; 42,018', false],
                    ['24 sticks; 82,019', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study — Comparing Patna and Mumbai: In 2011, Patna’s population was 16,84,222 and Mumbai’s was 1,24,42,373. Approximately by what factor should we multiply Patna’s population to get close to Mumbai’s?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Divide Mumbai's population by Patna's population: 1,24,42,373 ÷ 16,84,222.\nStep 2: Approximate in lakhs: 124.42 ÷ 16.84 ≈ 7.39.\nStep 3: Check: 16,84,222 × 7.39 ≈ 1,24,46,400, which is very close to Mumbai's population.\nAnswer: About 7.39 (around 7.4).",
                'options' => [
                    ['About 7.39 (around 7.4)', true],
                    ['About 2.5', false],
                    ['About 12.4', false],
                    ['About 4.2', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Large Numbers Around Us, Board Set-3',
            $questionsData
        );
    }

    /**
     * @param  array<int, array{name: string, description: string, marks: int, solution: string, options: array<int, array{0: string, 1: bool}>, preserve_order?: bool}>  $questionsData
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
