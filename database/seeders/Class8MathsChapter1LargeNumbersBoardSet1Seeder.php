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

class Class8MathsChapter1LargeNumbersBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 1: Large Numbers Around Us.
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
                'name' => '[Board S1] What is the smallest 6-digit number in the Indian place value system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Recall that the largest 5-digit number is 99,999.\nStep 2: Add 1 to 99,999 to get the very first 6-digit number: 99,999 + 1 = 1,00,000.\nStep 3: In the Indian place value system, 1,00,000 is read as One Lakh.\nAnswer: 1,00,000.",
                'options' => [
                    ['1,00,000', true],
                    ['9,99,999', false],
                    ['10,000', false],
                    ['1,00,001', false],
                ],
            ],
            [
                'name' => '[Board S1] How many zeroes follow 1 in one crore (1,00,00,000)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write one crore in digits using the Indian 3-2-2 comma pattern: 1,00,00,000.\nStep 2: Recall that 1 crore = 100 lakhs = 100 × 1,00,000.\nStep 3: Count the zeroes after the digit 1: 2 + 2 + 3 = 7 zeroes.\nAnswer: 7.",
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] In the Indian place value system, how is 3,00,600 written in words?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify the periods in 3,00,600 from right to left: 600 (ones period), 00 (thousands period), 3 (lakhs period).\nStep 2: Read each non-zero period with its place name: 3 lakh and 600 (six hundred).\nStep 3: Combine them into words.\nAnswer: Three lakh six hundred.",
                'options' => [
                    ['Three lakh six hundred', true],
                    ['Thirty lakh six hundred', false],
                    ['Three lakh sixty', false],
                    ['Three hundred thousand six hundred', false],
                ],
            ],
            [
                'name' => '[Board S1] Which numeral represents "Four lakh seven thousand seven hundred and four"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Break the number name into Indian place value periods.\nStep 2: Lakhs period = 4 → 4,00,000.\nStep 3: Thousands period = 07 (seven thousand) → 7,000.\nStep 4: Ones period = 704 (seven hundred four).\nStep 5: Combine all periods: 4,00,000 + 7,000 + 704 = 4,07,704.\nAnswer: 4,07,704.",
                'options' => [
                    ['4,07,704', true],
                    ['4,70,704', false],
                    ['40,77,004', false],
                    ['4,07,074', false],
                ],
            ],
            [
                'name' => '[Board S1] How many times must the +1000 button on Thoughtful Thousands be pressed to display 53,000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press of the +1000 button adds 1,000 to the display.\nStep 2: To find the number of presses needed for 53,000, divide 53,000 by 1,000.\nStep 3: 53,000 ÷ 1,000 = 53.\nAnswer: 53 times.",
                'options' => [
                    ['53', true],
                    ['530', false],
                    ['5300', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S1] How many hundreds are required to make one lakh (1,00,000)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write one lakh in figures: 1,00,000.\nStep 2: Divide 1,00,000 by 100 to find how many hundreds are in it.\nStep 3: 1,00,000 ÷ 100 = 1,000.\nAnswer: 1000 hundreds.",
                'options' => [
                    ['1000', true],
                    ['100', false],
                    ['10,000', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S1] One million in the American (International) system equals how many lakhs in the Indian system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write one million in figures: 1,000,000 (1 followed by 6 zeroes).\nStep 2: Regroup the same 7-digit number using the Indian 3-2-2 comma pattern: 10,00,000.\nStep 3: Read 10,00,000 in the Indian system: Ten lakhs.\nAnswer: 10 lakhs.",
                'options' => [
                    ['10 lakhs', true],
                    ['1 lakh', false],
                    ['100 lakhs', false],
                    ['1000 lakhs', false],
                ],
            ],
            [
                'name' => '[Board S1] How many zeroes does a thousand lakh have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write one thousand = 1,000 (3 zeroes) and one lakh = 1,00,000 (5 zeroes).\nStep 2: Multiply them: 1,000 × 1,00,000 = 10,00,00,000 (10 crore).\nStep 3: Total number of zeroes = 3 + 5 = 8 zeroes.\nAnswer: 8.",
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S1] Which symbol correctly compares: 30 thousand ____ 3 lakhs?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert both quantities into numerals.\nStep 2: 30 thousand = 30,000 (5 digits).\nStep 3: 3 lakhs = 3,00,000 (6 digits).\nStep 4: Since 30,000 has fewer digits than 3,00,000, 30,000 is smaller.\nAnswer: <.",
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
            ],
            [
                'name' => '[Board S1] According to the 2011 Census, the town of Chintamani had about 75,000 people. How much less than one lakh is 75,000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: One lakh = 1,00,000.\nStep 2: Subtract 75,000 from 1,00,000: 1,00,000 − 75,000.\nStep 3: 100 thousand − 75 thousand = 25 thousand = 25,000.\nAnswer: 25,000.",
                'options' => [
                    ['25,000', true],
                    ['35,000', false],
                    ['15,000', false],
                    ['20,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Somu is 1 m tall and each floor of a 10-floor building is 4 times his height. What is the approximate height of the building?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Somu's height = 1 m.\nStep 2: Height of 1 floor = 4 × Somu's height = 4 × 1 m = 4 m.\nStep 3: Total height of 10 floors = 10 × 4 m = 40 m.\nAnswer: 40 m.",
                'options' => [
                    ['40 m', true],
                    ['10 m', false],
                    ['20 m', false],
                    ['180 m', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the nearest lakh to the number 6,72,85,183?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Locate the lakhs digit in 6,72,85,183, which is 2 (representing 6,72,00,000).\nStep 2: Check the digit immediately to its right (ten-thousands place), which is 8.\nStep 3: Since 8 ≥ 5, round the lakhs digit up from 2 to 3 and replace all digits to the right with zeroes.\nAnswer: 6,73,00,000.",
                'options' => [
                    ['6,73,00,000', true],
                    ['6,72,00,000', false],
                    ['6,70,00,000', false],
                    ['7,00,00,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate quickly: 116 × 5',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite 5 as 10 ÷ 2.\nStep 2: 116 × 5 = 116 × (10 ÷ 2) = (116 ÷ 2) × 10.\nStep 3: Divide 116 by 2 to get 58.\nStep 4: Multiply by 10: 58 × 10 = 580.\nAnswer: 580.",
                'options' => [
                    ['580', true],
                    ['560', false],
                    ['680', false],
                    ['540', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate quickly: 824 × 25',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite 25 as 100 ÷ 4.\nStep 2: 824 × 25 = (824 ÷ 4) × 100.\nStep 3: Divide 824 by 4: 824 ÷ 4 = 206.\nStep 4: Multiply by 100: 206 × 100 = 20,600.\nAnswer: 20,600.",
                'options' => [
                    ['20,600', true],
                    ['20,400', false],
                    ['21,600', false],
                    ['2,060', false],
                ],
            ],
            [
                'name' => '[Board S1] What can be the number of digits in the product of a 5-digit number and a 5-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Find the smallest possible product of two 5-digit numbers: 10,000 × 10,000 = 10,00,00,000 (1 followed by 8 zeroes = 9 digits).\nStep 2: Find the upper bound using the smallest 6-digit numbers: 1,00,000 × 1,00,000 = 10¹⁰ (1 followed by 10 zeroes = 11 digits). All products are strictly less than this, so at most 10 digits.\nStep 3: Therefore, the product has either 9 or 10 digits.\nAnswer: 9 or 10 digits.",
                'options' => [
                    ['9 or 10 digits', true],
                    ['8 or 9 digits', false],
                    ['10 or 11 digits', false],
                    ['5 or 10 digits', false],
                ],
            ],
            [
                'name' => '[Board S1] Observe the pattern: 11 × 11 = 121, 111 × 111 = 12321. What is 1111 × 1111?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Count the number of 1s in each factor: 11 has two 1s → middle digit 2 (121); 111 has three 1s → middle digit 3 (12321).\nStep 2: In 1111 × 1111, each factor has four 1s, so the digits count up to 4 and back down to 1.\nStep 3: This gives 1234321.\nAnswer: 1234321.",
                'options' => [
                    ['1234321', true],
                    ['123454321', false],
                    ['123321', false],
                    ['1111111', false],
                ],
            ],
            [
                'name' => '[Board S1] How many lakhs make one billion (1,000,000,000)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write one billion in digits: 1,000,000,000 (1 followed by 9 zeroes).\nStep 2: Write one lakh in digits: 1,00,000 (1 followed by 5 zeroes).\nStep 3: Divide 1,000,000,000 by 1,00,000 (subtracting 5 zeroes from 9 zeroes leaves 4 zeroes).\nStep 4: 10,000 lakhs make one billion.\nAnswer: 10,000 lakhs.",
                'options' => [
                    ['10,000 lakhs', true],
                    ['1000 lakhs', false],
                    ['100 lakhs', false],
                    ['1,00,000 lakhs', false],
                ],
            ],
            [
                'name' => '[Board S1] Using all digits 0–9 exactly once (first digit cannot be 0), what is the largest 10-digit multiple of 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: To make the largest 10-digit number using 0–9 once, arrange the digits in strictly descending order from left to right: 9876543210.\nStep 2: Check divisibility by 5: a number ending in 0 or 5 is a multiple of 5.\nStep 3: Since 9876543210 ends in 0, it is already a multiple of 5 and is the largest possible 10-digit number.\nAnswer: 9876543210.",
                'options' => [
                    ['9876543210', true],
                    ['9876543205', false],
                    ['9876543120', false],
                    ['8976543210', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): In the Indian place value system, commas are placed in a 3-2-2-2... pattern from right to left. Reason (R): The first period from the right has three digits (ones, tens, hundreds), followed by periods of two digits each (thousands, lakhs, crores).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): In the Indian system, numbers like 1,00,00,000 use commas after 3 digits, then every 2 digits from right to left (3-2-2-2...). So A is true.\nStep 2: Check Reason (R): The ones period has 3 places (ones, tens, hundreds), while thousands, lakhs, and crores each have 2 places (e.g., thousand & ten-thousand). So R is true.\nStep 3: Check connection: R directly explains why the comma pattern is 3-2-2-2...\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): Multiplying a 3-digit number by another 3-digit number can give a 4-digit number. Reason (R): The smallest product of two 3-digit numbers is 100 × 100 = 10,000.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): The smallest 3-digit number is 100. Since 100 × 100 = 10,000 (which already has 5 digits), no product of two 3-digit numbers can be a 4-digit number. So A is false.\nStep 2: Check Reason (R): 100 × 100 = 10,000 is indeed the smallest product of two 3-digit numbers. So R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] If a person eats 3 varieties of rice every day (assuming 365 days in a year), can they taste 1 lakh (1,00,000) varieties in a lifetime of 100 years? Show the total varieties tasted.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Find the total number of days in 100 years (ignoring leap years): 100 × 365 = 36,500 days.\nStep 2: Multiply by 3 varieties per day: 36,500 × 3 = 1,09,500 varieties.\nStep 3: Compare 1,09,500 with 1 lakh (1,00,000): Since 1,09,500 > 1,00,000, yes, they can taste all 1 lakh varieties.\nAnswer: Yes, 1,09,500 varieties.",
                'options' => [
                    ['Yes, 1,09,500 varieties', true],
                    ['No, only 73,000 varieties', false],
                    ['No, only 36,500 varieties', false],
                    ['Yes, 1,00,000 varieties', false],
                ],
            ],
            [
                'name' => '[Board S1] Calculate quickly using factor regrouping: 72 × 125.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Express 125 as a fraction with a power of 10: 125 = 1000 ÷ 8.\nStep 2: Rewrite the product: 72 × 125 = 72 × (1000 ÷ 8) = (72 ÷ 8) × 1000.\nStep 3: Divide 72 by 8 to get 9.\nStep 4: Multiply 9 × 1000 = 9000.\nAnswer: 9000.",
                'options' => [
                    ['9000', true],
                    ['8000', false],
                    ['9600', false],
                    ['7200', false],
                ],
            ],
            [
                'name' => '[Board S1] Write "One billion one million one thousand one" in the Indian place value notation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write the number in the American (International) system first: 1,001,001,001.\nStep 2: Remove the commas to see all 10 digits: 1001001001.\nStep 3: Insert commas using the Indian 3-2-2-2 pattern from right to left: 1,00,10,01,001 (One arab ten lakh one thousand one).\nAnswer: 1,00,10,01,001.",
                'options' => [
                    ['1,00,10,01,001', true],
                    ['1,01,01,010', false],
                    ['10,01,00,101', false],
                    ['1,00,01,01,001', false],
                ],
            ],
            [
                'name' => '[Board S1] Using Systematic Sippy (+1, +10, +100, +1000, +10000, +100000), what is the smallest number of button clicks needed to get 40,629?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Expand 40,629 in Indian place value notation: (4 × 10,000) + (0 × 1,000) + (6 × 100) + (2 × 10) + (9 × 1).\nStep 2: To use the fewest clicks, press each place value button according to its digit.\nStep 3: Total clicks = 4 + 0 + 6 + 2 + 9 = 21.\nAnswer: 21 clicks.",
                'options' => [
                    ['21 clicks', true],
                    ['23 clicks', false],
                    ['19 clicks', false],
                    ['25 clicks', false],
                ],
            ],
            [
                'name' => '[Board S1] Estimate 4,63,128 + 4,19,682: will the exact sum be greater than or less than 8,83,128? Find the exact sum.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Notice that 4,63,128 + 4,20,000 = 8,83,128.\nStep 2: Since 4,19,682 is less than 4,20,000, the exact sum must be less than 8,83,128.\nStep 3: Compute the exact sum: 4,63,128 + 4,19,682 = 8,82,810.\nAnswer: Less than 8,83,128; exact sum = 8,82,810.",
                'options' => [
                    ['Less than 8,83,128; exact sum = 8,82,810', true],
                    ['Greater than 8,83,128; exact sum = 8,83,810', false],
                    ['Less than 8,83,128; exact sum = 8,81,810', false],
                    ['Equal to 8,83,128', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Write the five nearest neighbours (nearest thousand, ten thousand, lakh, ten lakh, and crore) of 3,87,69,957.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Nearest thousand — look at the hundreds digit (9 ≥ 5): rounds up to 3,87,70,000.\nStep 2: Nearest ten thousand — look at the thousands digit (9 ≥ 5): rounds up to 3,87,70,000.\nStep 3: Nearest lakh — look at the ten-thousands digit (6 ≥ 5): rounds up to 3,88,00,000.\nStep 4: Nearest ten lakh — look at the lakhs digit (7 ≥ 5): rounds up to 3,90,00,000.\nStep 5: Nearest crore — look at the ten-lakhs digit (8 ≥ 5): rounds up to 4,00,00,000.\nAnswer: 3,87,70,000; 3,87,70,000; 3,88,00,000; 3,90,00,000; 4,00,00,000.",
                'options' => [
                    ['3,87,70,000; 3,87,70,000; 3,88,00,000; 3,90,00,000; 4,00,00,000', true],
                    ['3,87,69,000; 3,87,70,000; 3,88,00,000; 3,80,00,000; 4,00,00,000', false],
                    ['3,87,70,000; 3,87,60,000; 3,87,00,000; 3,90,00,000; 3,00,00,000', false],
                    ['3,87,70,000; 3,87,70,000; 3,88,00,000; 3,90,00,000; 3,00,00,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the quick product: 125 × 40 × 8 × 25.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Rearrange the factors to pair numbers that multiply to powers of 10.\nStep 2: Pair 125 with 8, and 40 with 25: (125 × 8) × (40 × 25).\nStep 3: Compute each pair: 125 × 8 = 1000 and 40 × 25 = 1000.\nStep 4: Multiply the results: 1000 × 1000 = 10,00,000 (Ten lakhs).\nAnswer: 10,00,000.",
                'options' => [
                    ['10,00,000', true],
                    ['1,00,000', false],
                    ['1,00,00,000', false],
                    ['2,50,000', false],
                ],
            ],
            [
                'name' => '[Board S1] Calculate the number of kīrtanas composed by Purandaradāsa (1250 × 380) and write the number name in the Indian system.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Use the shortcut 125 = 1000 ÷ 8, so 1250 = 10,000 ÷ 8.\nStep 2: Alternatively, split 380 = 400 − 20: 1250 × 400 = 5,00,000 and 1250 × 20 = 25,000.\nStep 3: Subtract: 5,00,000 − 25,000 = 4,75,000.\nStep 4: Read 4,75,000 in the Indian system: Four lakh seventy five thousand.\nAnswer: 4,75,000 (Four lakh seventy five thousand).",
                'options' => [
                    ['4,75,000 (Four lakh seventy five thousand)', true],
                    ['47,50,000 (Forty seven lakh fifty thousand)', false],
                    ['4,50,000 (Four lakh fifty thousand)', false],
                    ['3,75,000 (Three lakh seventy five thousand)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the distance of the longest single-train journey in the world (Moscow to Vladivostok) given by 13,95,000 ÷ 150.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Cancel one common zero from numerator and denominator: 13,95,000 ÷ 150 = 1,39,500 ÷ 15.\nStep 2: Divide 1,39,500 by 15: 15 × 9 = 135, leaving remainder 4; bring down 5 to get 45, and 15 × 3 = 45.\nStep 3: Append the remaining two zeroes to get 9,300.\nAnswer: 9,300 km.",
                'options' => [
                    ['9,300 km', true],
                    ['930 km', false],
                    ['93,000 km', false],
                    ['8,300 km', false],
                ],
            ],
            [
                'name' => '[Board S1] A calculator has only +10,000 and +100 buttons. Find the total number of button clicks needed to make (a) 20,800 and (b) 92,100.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a) 20,800: express in terms of 10,000 and 100 → (2 × 10,000) + (8 × 100).\nStep 2: Total clicks for (a) = 2 + 8 = 10 clicks.\nStep 3: For (b) 92,100: 90,000 uses 9 clicks of +10,000, and the remaining 2,100 uses 21 clicks of +100 → (9 × 10,000) + (21 × 100).\nStep 4: Total clicks for (b) = 9 + 21 = 30 clicks.\nAnswer: (a) 10 clicks, (b) 30 clicks.",
                'options' => [
                    ['(a) 10 clicks, (b) 30 clicks', true],
                    ['(a) 10 clicks, (b) 12 clicks', false],
                    ['(a) 28 clicks, (b) 30 clicks', false],
                    ['(a) 8 clicks, (b) 21 clicks', false],
                ],
            ],
            [
                'name' => '[Board S1] The Statue of Unity is 180 m tall. How many coins, each 1 mm thick, must be stacked to match its height?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Convert the height of the Statue of Unity from metres to centimetres: 180 m = 180 × 100 cm = 18,000 cm.\nStep 2: Convert centimetres to millimetres (1 cm = 10 mm): 18,000 × 10 mm = 1,80,000 mm.\nStep 3: Since each coin is 1 mm thick, number of coins = 1,80,000 ÷ 1 = 1,80,000.\nAnswer: 1,80,000 coins.",
                'options' => [
                    ['1,80,000 coins', true],
                    ['18,000 coins', false],
                    ['18,00,000 coins', false],
                    ['1,800 coins', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Suppose you write all counting numbers 1, 2, 3, 4, ... in a row without spaces. What is the 1000th digit written, and in which number does it occur?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Count digits from 1-digit numbers (1 to 9): 9 × 1 = 9 digits.\nStep 2: Count digits from 2-digit numbers (10 to 99): 90 numbers × 2 = 180 digits.\nStep 3: Total digits used from 1 to 99 = 9 + 180 = 189 digits.\nStep 4: Remaining digits needed to reach the 1000th digit = 1000 − 189 = 811 digits.\nStep 5: Divide 811 by 3 (since each 3-digit number has 3 digits): 811 = 270 × 3 + 1.\nStep 6: The 270th 3-digit number is 100 + 270 − 1 = 369. The 1 remaining digit is the first digit of the next number, 370, which is 3.\nAnswer: Digit 3, occurring in the number 370.",
                'options' => [
                    ['Digit 3, occurring in the number 370', true],
                    ['Digit 7, occurring in the number 370', false],
                    ['Digit 9, occurring in the number 369', false],
                    ['Digit 3, occurring in the number 371', false],
                ],
            ],
            [
                'name' => '[Board S1] Using two sets of number cards from 1–9, place cards in a 7-digit top row and a 5-digit bottom row to get (a) the largest possible sum. What is that largest sum?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: There are 7 + 5 = 12 boxes to fill using the two largest digits of each kind from two sets of 1–9 (two 9s, two 8s, two 7s, two 6s, two 5s, two 4s).\nStep 2: Put the largest digits in the highest place values of the 7-digit number and 5-digit number.\nStep 3: Place 9, 9, 8, 8, 7, 7, 6 in the 7-digit row → 99,88,776 (with 6, 5, 5, 4, 4 aligned under the last 5 places).\nStep 4: Add the two numbers: 99,88,776 + 65,544 = 1,00,54,320.\nAnswer: 1,00,54,320.",
                'options' => [
                    ['1,00,54,320', true],
                    ['99,99,999', false],
                    ['1,00,45,320', false],
                    ['99,88,776', false],
                ],
            ],
            [
                'name' => '[Board S1] A bar-tailed godwit flew 13,560 km non-stop from Alaska to Australia in about 11 days. Find (a) the approximate distance covered per day (rounded to the nearest integer) and (b) the approximate distance covered per hour (rounded to the nearest integer).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Total distance flown = 13,560 km; total time = 11 days.\nStep 2: Calculate distance per day: 13,560 ÷ 11 = 1232.727... km/day, which rounds to 1233 km/day.\nStep 3: Convert 1 day to 24 hours.\nStep 4: Calculate distance per hour: 1233 ÷ 24 = 51.375 km/hour, which rounds to 51 km/hour.\nAnswer: 1233 km/day and 51 km/hour.",
                'options' => [
                    ['1233 km/day and 51 km/hour', true],
                    ['1200 km/day and 60 km/hour', false],
                    ['1356 km/day and 56 km/hour', false],
                    ['1130 km/day and 47 km/hour', false],
                ],
            ],
            [
                'name' => '[Board S1] Strike out 10 digits from the 20-digit number 12345123451234512345 so that the remaining 10-digit number is as large as possible.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: We start with 20 digits and must strike out 10 digits, leaving 10 digits in order.\nStep 2: To maximise the leftmost digit, strike out the first '1234' (4 digits struck) so the number starts with 5.\nStep 3: To make the second digit 5 as well, strike out the next '1234' (4 more digits struck; total 8 struck so far).\nStep 4: We can strike out only 10 − 8 = 2 more digits. Striking '12' right after the second 5 leaves 34512345.\nStep 5: Combine the remaining digits: 5534512345.\nAnswer: 5534512345.",
                'options' => [
                    ['5534512345', true],
                    ['5555123451', false],
                    ['5455123451', false],
                    ['5543215432', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study — City Populations (2001 vs 2011): Between 2001 and 2011, Bengaluru’s population grew from 43,01,326 to 84,25,970, while Mumbai’s grew from 1,19,78,450 to 1,24,42,373. Which city had the larger absolute increase in population, and by how much did Bengaluru’s population increase?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Calculate Bengaluru's population increase: 84,25,970 − 43,01,326 = 41,24,644.\nStep 2: Calculate Mumbai's population increase: 1,24,42,373 − 1,19,78,450 = 4,63,923.\nStep 3: Compare both increases: 41,24,644 > 4,63,923.\nStep 4: Bengaluru had the larger increase by 41,24,644 people.\nAnswer: Bengaluru; 41,24,644.",
                'options' => [
                    ['Bengaluru; 41,24,644', true],
                    ['Mumbai; 4,63,923', false],
                    ['Bengaluru; 40,24,644', false],
                    ['Mumbai; 41,24,644', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study — Thought Experiment on Mumbai’s Population: Mumbai’s population is 1,24,42,373. If 1 bus holds 50 people and 1 RMS Titanic ship holds 2500 passengers, can Mumbai’s population fit into (a) 1 lakh buses, or (b) 5000 Titanic ships?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Capacity of 1 lakh buses = 1,00,000 × 50 = 50,00,000 (50 lakh people).\nStep 2: Compare with Mumbai's population: 50,00,000 < 1,24,42,373, so Mumbai cannot fit in 1 lakh buses.\nStep 3: Capacity of 5000 Titanic ships = 5000 × 2500 = 1,25,00,000 (1 crore 25 lakh people).\nStep 4: Compare with Mumbai's population: 1,25,00,000 > 1,24,42,373, so Mumbai can fit in 5000 Titanic ships.\nAnswer: No in 1 lakh buses; Yes in 5000 Titanic ships.",
                'options' => [
                    ['No in 1 lakh buses; Yes in 5000 Titanic ships', true],
                    ['Yes in 1 lakh buses; Yes in 5000 Titanic ships', false],
                    ['No in 1 lakh buses; No in 5000 Titanic ships', false],
                    ['Yes in 1 lakh buses; No in 5000 Titanic ships', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study — Comparing Heights with Somu’s Building: Somu’s 10-floor building is 40 m tall. Mount Everest is about 8850 m high, and aeroplanes fly at 10,000–12,800 m. Approximately how many times taller than Somu’s building is Mount Everest, and what is the aeroplane range in multiples of Somu’s building?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Height of Somu's building = 40 m.\nStep 2: For Mount Everest: 8850 ÷ 40 = 221.25 ≈ 221 times.\nStep 3: For aeroplane lower limit: 10,000 ÷ 40 = 250 times.\nStep 4: For aeroplane upper limit: 12,800 ÷ 40 = 320 times.\nAnswer: Mount Everest: ~221 times; Aeroplanes: 250 to 320 times.",
                'options' => [
                    ['Mount Everest: ~221 times; Aeroplanes: 250 to 320 times', true],
                    ['Mount Everest: ~112 times; Aeroplanes: 200 to 250 times', false],
                    ['Mount Everest: ~442 times; Aeroplanes: 500 to 640 times', false],
                    ['Mount Everest: ~221 times; Aeroplanes: 150 to 220 times', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Large Numbers Around Us, Board Set-1',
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
