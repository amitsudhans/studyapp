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

class Class8MathsChapter1LargeNumbersBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 1: Large Numbers Around Us.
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
                'name' => '[Board S4] What is the smallest 5-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The largest 4-digit number is 9,999.\nStep 2: Add 1 to get the first 5-digit number: 9,999 + 1 = 10,000.\nAnswer: 10,000.",
                'options' => [
                    ['10,000', true],
                    ['99,999', false],
                    ['1,00,000', false],
                    ['1,000', false],
                ],
            ],
            [
                'name' => '[Board S4] How is 70,53,138 written in words in the Indian place value system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group 70,53,138 into Indian periods: 70 (lakhs), 53 (thousands), 138 (ones).\nStep 2: Read each period: Seventy lakh, fifty-three thousand, one hundred thirty-eight.\nAnswer: Seventy lakh fifty-three thousand one hundred thirty-eight.",
                'options' => [
                    ['Seventy lakh fifty-three thousand one hundred thirty-eight', true],
                    ['Seven crore five lakh thirty-one thousand thirty-eight', false],
                    ['Seventy lakh fifty-three thousand one hundred eighty-three', false],
                    ['Seven lakh fifty-three thousand one hundred thirty-eight', false],
                ],
            ],
            [
                'name' => '[Board S4] Which numeral represents "Ten lakhs two hundred and thirty-five"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Lakhs period = 10 → 10,00,000.\nStep 2: Thousands period = 00 → 0.\nStep 3: Ones period = 235.\nStep 4: Combine: 10,00,000 + 235 = 10,00,235.\nAnswer: 10,00,235.",
                'options' => [
                    ['10,00,235', true],
                    ['10,02,035', false],
                    ['1,00,235', false],
                    ['10,20,035', false],
                ],
            ],
            [
                'name' => '[Board S4] How many times should the +1000 button on Thoughtful Thousands be pressed to show 90,000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press adds 1,000.\nStep 2: Divide 90,000 by 1,000: 90,000 ÷ 1,000 = 90.\nAnswer: 90 times.",
                'options' => [
                    ['90', true],
                    ['900', false],
                    ['9', false],
                    ['9000', false],
                ],
            ],
            [
                'name' => '[Board S4] How many times should the +10 button on Tedious Tens be pressed to show 1,00,000 (One lakh)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press adds 10.\nStep 2: Divide 1,00,000 by 10 (remove one zero): 1,00,000 ÷ 10 = 10,000.\nAnswer: 10,000 times.",
                'options' => [
                    ['10,000', true],
                    ['1,000', false],
                    ['100', false],
                    ['1,00,000', false],
                ],
            ],
            [
                'name' => '[Board S4] Handy Hundreds (+100) was pressed 582 times from 0. What number does it display?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press adds 100.\nStep 2: Multiply 582 by 100: 582 × 100 = 58,200.\nAnswer: 58,200.",
                'options' => [
                    ['58,200', true],
                    ['5,820', false],
                    ['5,82,000', false],
                    ['582', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Indian place value system, 100 crores is also called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Recall the Indian hierarchy: 100 thousand = 1 lakh; 100 lakhs = 1 crore; 100 crores = 1 arab.\nStep 2: In digits, 1 arab = 1,00,00,00,000 (which equals 1 billion).\nAnswer: One arab.",
                'options' => [
                    ['One arab', true],
                    ['One million', false],
                    ['Ten lakhs', false],
                    ['Ten crores', false],
                ],
            ],
            [
                'name' => '[Board S4] How many zeroes does 1 arab (1 billion) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 1 billion in digits: 1,000,000,000.\nStep 2: Count the zeroes after 1: 3 + 3 + 3 = 9 zeroes.\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['8', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] Which number is larger: 1,06,000 or 1,00,000, and by how much?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Compare 1,06,000 and 1,00,000: 1,06,000 is larger.\nStep 2: Subtract to find how much larger: 1,06,000 − 1,00,000 = 6,000.\nAnswer: 1,06,000 by 6,000.",
                'options' => [
                    ['1,06,000 by 6,000', true],
                    ['1,06,000 by 60,000', false],
                    ['1,00,000 by 6,000', false],
                    ['1,06,000 by 600', false],
                ],
            ],
            [
                'name' => '[Board S4] A shopkeeper has an item priced at ₹470. Which is an example of rounding DOWN?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rounding down means choosing an approximate number that is LESS than the actual number (₹470).\nStep 2: ₹450 < ₹470, whereas ₹500 and ₹480 are greater than ₹470.\nAnswer: Saying the cost is around ₹450.",
                'options' => [
                    ['Saying the cost is around ₹450', true],
                    ['Saying the cost is around ₹500', false],
                    ['Saying the cost is around ₹480', false],
                    ['Charging ₹500', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the nearest crore to 6,72,85,183?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Locate the crores digit in 6,72,85,183, which is 6.\nStep 2: Look at the ten-lakhs digit to its right, which is 7 (≥ 5).\nStep 3: Round up the crores digit from 6 to 7 and replace the remaining digits with zeroes.\nAnswer: 7,00,00,000.",
                'options' => [
                    ['7,00,00,000', true],
                    ['6,00,00,000', false],
                    ['6,70,00,000', false],
                    ['6,73,00,000', false],
                ],
            ],
            [
                'name' => '[Board S4] Why is multiplying a number by 5 the same as dividing by 2 and multiplying by 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Notice that 5 can be written as 10 ÷ 2.\nStep 2: Therefore, for any number N, N × 5 = N × (10 ÷ 2) = (N ÷ 2) × 10.\nAnswer: Because 5 = 10 ÷ 2.",
                'options' => [
                    ['Because 5 = 10 ÷ 2', true],
                    ['Because 5 = 10 × 2', false],
                    ['Because 5 = 10 − 2', false],
                    ['Because 5 = 2 ÷ 10', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is equal to 250 × 120?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Replace 250 with 1000 ÷ 4.\nStep 2: 250 × 120 = (1000 ÷ 4) × 120 = 1000 × (120 ÷ 4) = 1000 × 30.\nAnswer: 1000 × 30.",
                'options' => [
                    ['1000 × 30', true],
                    ['100 × 30', false],
                    ['1000 × 60', false],
                    ['10,000 × 30', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the minimum number of digits in the product of a 3-digit number and a 3-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Take the smallest 3-digit number, which is 100.\nStep 2: Multiply 100 × 100 = 10,000.\nStep 3: Count the digits in 10,000: 5 digits.\nAnswer: 5 digits.",
                'options' => [
                    ['5 digits', true],
                    ['4 digits', false],
                    ['6 digits', false],
                    ['3 digits', false],
                ],
            ],
            [
                'name' => '[Board S4] Which 9-digit number made from 1–9 has the property that exchanging ANY two of its digits always produces a bigger number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: If digits are in strictly increasing order from left to right (123456789), every left digit is smaller than every digit to its right.\nStep 2: Swapping any two digits puts a larger digit in a higher place value and a smaller digit in a lower place value, always increasing the number.\nAnswer: 123456789.",
                'options' => [
                    ['123456789', true],
                    ['987654321', false],
                    ['123456798', false],
                    ['912345678', false],
                ],
            ],
            [
                'name' => '[Board S4] How many digits are there in total when writing all counting numbers from 1 to 99?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1-digit numbers (1 to 9): 9 numbers × 1 digit = 9 digits.\nStep 2: 2-digit numbers (10 to 99): (99 − 10 + 1) = 90 numbers × 2 digits = 180 digits.\nStep 3: Total digits = 9 + 180 = 189 digits.\nAnswer: 189.",
                'options' => [
                    ['189', true],
                    ['99', false],
                    ['180', false],
                    ['198', false],
                ],
            ],
            [
                'name' => '[Board S4] In the 2001 vs 2011 Indian cities table, which city’s population actually DECREASED slightly from 45,72,876 to 44,86,679?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check Rank 7 in the textbook's Populations of Cities table (page 12).\nStep 2: Kolkata had 45,72,876 in 2001 and 44,86,679 in 2011—a decrease of 86,197.\nAnswer: Kolkata.",
                'options' => [
                    ['Kolkata', true],
                    ['Chennai', false],
                    ['Mumbai', false],
                    ['Nagpur', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the longest train route in India (Dibrugarh to Kanyakumari) mentioned in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Recall the transport fact on page 17 of the chapter.\nStep 2: The longest train route in India runs from Dibrugarh (Assam) to Kanyakumari (Tamil Nadu), covering 4219 km in about 76 hours.\nAnswer: 4219 km.",
                'options' => [
                    ['4219 km', true],
                    ['9300 km', false],
                    ['12,000 km', false],
                    ['13,560 km', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The product of two 2-digit numbers can only be a 3-digit or a 4-digit number. Reason (R): The smallest product is 10 × 10 = 100 (3 digits) and all products are less than 100 × 100 = 10,000 (5 digits).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Every 2-digit number lies between 10 and 99. So every product lies between 100 and 9801, which has 3 or 4 digits. Thus A is true.\nStep 2: Check Reason (R): 10 × 10 = 100 (3 digits) and < 100 × 100 = 10,000 (5 digits) proves the exact digit range without testing all pairs. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): 100 thousands make one lakh. Reason (R): 100 × 1,000 = 1,00,000.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Reason (R): 100 × 1,000 = 1,00,000, which is true.\nStep 2: Check Assertion (A): Since 1,00,000 is one lakh, 100 thousands make one lakh. So A is true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Write 48121620 in Indian place value notation and in words in the Indian system.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Place commas in 48121620 using the Indian 3-2-2 pattern from right to left: 4,81,21,620.\nStep 2: Read each period: 4 crore, 81 lakh, 21 thousand, 620.\nStep 3: Write in words: Four crore eighty-one lakh twenty-one thousand six hundred twenty.\nAnswer: 4,81,21,620 — Four crore eighty-one lakh twenty-one thousand six hundred twenty.",
                'options' => [
                    ['4,81,21,620 — Four crore eighty-one lakh twenty-one thousand six hundred twenty', true],
                    ['48,121,620 — Forty-eight lakh twelve thousand six hundred twenty', false],
                    ['4,81,21,620 — Forty-eight crore twelve lakh sixteen hundred twenty', false],
                    ['48,12,16,20 — Forty-eight crore twelve lakh sixteen thousand twenty', false],
                ],
            ],
            [
                'name' => '[Board S4] Using Creative Chitti’s buttons, write two different expressions to make 8300.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Way 1 — standard place value: (8 × 1000) + (3 × 100) = 8000 + 300 = 8300.\nStep 2: Way 2 — trade 3 thousands for 30 hundreds: (5 × 1000) + (33 × 100) = 5000 + 3300 = 8300.\nAnswer: (8×1000)+(3×100) and (5×1000)+(33×100).",
                'options' => [
                    ['(8×1000)+(3×100) and (5×1000)+(33×100)', true],
                    ['(8×1000)+(30×100) and (5×1000)+(33×100)', false],
                    ['(8×100)+(3×10) and (83×10)', false],
                    ['(8×1000)+(3×10) and (83×100)', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the smallest number of button clicks on Systematic Sippy (+1, +10, +100, +1000, +10000) to obtain 66,666.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write 66,666 in expanded place value form:\n(6 × 10,000) + (6 × 1,000) + (6 × 100) + (6 × 10) + (6 × 1).\nStep 2: Add the clicks for all 5 buttons: 6 + 6 + 6 + 6 + 6 = 30 clicks.\nAnswer: 30 clicks.",
                'options' => [
                    ['30 clicks', true],
                    ['25 clicks', false],
                    ['36 clicks', false],
                    ['24 clicks', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the nearest ten thousand and nearest ten lakh of 6,72,85,183.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Nearest ten thousand — locate the ten-thousands digit (8) and check the thousands digit to its right (5 ≥ 5): rounds up to 6,72,90,000.\nStep 2: Nearest ten lakh — locate the ten-lakhs digit (7) and check the lakhs digit to its right (2 < 5): rounds down to 6,70,00,000.\nAnswer: 6,72,90,000 and 6,70,00,000.",
                'options' => [
                    ['6,72,90,000 and 6,70,00,000', true],
                    ['6,72,80,000 and 6,70,00,000', false],
                    ['6,72,90,000 and 6,80,00,000', false],
                    ['6,73,00,000 and 6,70,00,000', false],
                ],
            ],
            [
                'name' => '[Board S4] In the expression 4,63,128 + 4,19,682, explain without adding whether the sum is greater than or less than 8,50,000.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Compare each addend to a simpler round number below it: 4,63,128 > 4,60,000 and 4,19,682 > 4,10,000.\nStep 2: Add the lower bounds: 4,60,000 + 4,10,000 = 8,70,000.\nStep 3: Since the actual sum is greater than 8,70,000, it is certainly greater than 8,50,000.\nAnswer: Greater than 8,50,000.",
                'options' => [
                    ['Greater than 8,50,000', true],
                    ['Less than 8,50,000', false],
                    ['Equal to 8,50,000', false],
                    ['Cannot be estimated without exact addition', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Write 345000543 in Indian and American systems with commas and number names.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Indian system (3-2-2-2 from right): 34,50,00,543.\nStep 2: Indian name: Thirty-four crore fifty lakh five hundred forty-three.\nStep 3: American system (3-3-3 from right): 345,000,543.\nStep 4: American name: Three hundred forty-five million five hundred forty-three.\nAnswer: Indian: 34,50,00,543; American: 345,000,543.",
                'options' => [
                    ['Indian: 34,50,00,543; American: 345,000,543', true],
                    ['Indian: 3,45,00,05,43; American: 345,000,543', false],
                    ['Indian: 34,50,00,543; American: 34,500,0543', false],
                    ['Indian: 34,05,00,543; American: 345,000,543', false],
                ],
            ],
            [
                'name' => '[Board S4] Write expressions for two different ways to get 40,629 using Creative Chitti’s buttons.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Way 1 — group into thousands, hundreds, tens, and ones: (40 × 1000) + (6 × 100) + (2 × 10) + (9 × 1) = 40,629.\nStep 2: Way 2 — trade 10 thousands for 100 hundreds and 2 tens for 20 ones: (30 × 1000) + (106 × 100) + (29 × 1) = 30,000 + 10,600 + 29 = 40,629.\nAnswer: (40×1000)+(6×100)+(2×10)+(9×1) and (30×1000)+(106×100)+(29×1).",
                'options' => [
                    ['(40×1000)+(6×100)+(2×10)+(9×1) and (30×1000)+(106×100)+(29×1)', true],
                    ['(40×1000)+(6×100)+(29×10) and (30×1000)+(106×100)+(29×1)', false],
                    ['(4×1000)+(6×100)+(2×10)+(9×1) and (40×1000)+(629×10)', false],
                    ['(40×1000)+(62×100)+(9×1) and (30×1000)+(106×100)+(29×1)', false],
                ],
            ],
            [
                'name' => '[Board S4] Compare the following pairs using <, >, or =: (a) 500 lakhs ____ 5 million, (b) 800 thousand ____ 8 million, (c) 640 crore ____ 60 billion.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 500 lakhs = 5 crore = 50 million > 5 million → '>' .\nStep 2: (b) 800 thousand = 8 lakh = 0.8 million < 8 million → '<' .\nStep 3: (c) 60 billion = 60 × 100 crore = 6000 crore, so 640 crore < 60 billion → '<' .\nAnswer: (a) >, (b) <, (c) <.",
                'options' => [
                    ['(a) >, (b) <, (c) <', true],
                    ['(a) =, (b) <, (c) <', false],
                    ['(a) >, (b) >, (c) <', false],
                    ['(a) <, (b) <, (c) >', false],
                ],
            ],
            [
                'name' => '[Board S4] Look at the pattern: 11×11 = 121, 111×111 = 12321, 1111×1111 = 1234321. What are 11111 × 11111 and 111111 × 111111?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: When multiplying two numbers made of n ones, the product counts up from 1 to n and back down to 1.\nStep 2: For n = 5 (11111 × 11111): count 1 to 5 and back down → 123454321.\nStep 3: For n = 6 (111111 × 111111): count 1 to 6 and back down → 12345654321.\nAnswer: 123454321 and 12345654321.",
                'options' => [
                    ['123454321 and 12345654321', true],
                    ['12345654321 and 123454321', false],
                    ['1234554321 and 123456654321', false],
                    ['123454321 and 1234567654321', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the minimum number of button clicks on Systematic Sippy (+1, +10, +100, +1000, +10000) to make 5072, and show why 23 clicks in the table (5×1000 + 6×10 + 12×1) is not minimal.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: In (5×1000) + (6×10) + (12×1), 12 clicks of +1 are used, giving 5 + 6 + 12 = 23 clicks.\nStep 2: Replace 10 of those +1 clicks with 1 click of +10: (5×1000) + (7×10) + (2×1) = 5072.\nStep 3: Count the new clicks: 5 + 7 + 2 = 14 clicks (saving 9 clicks).\nAnswer: 14 clicks: (5×1000) + (7×10) + (2×1).",
                'options' => [
                    ['14 clicks: (5×1000) + (7×10) + (2×1)', true],
                    ['16 clicks: (5×1000) + (6×10) + (12×1)', false],
                    ['12 clicks: (5×1000) + (72×1)', false],
                    ['15 clicks: (4×1000) + (10×100) + (7×10) + (2×1)', false],
                ],
            ],
            [
                'name' => '[Board S4] Bald eagles fly at 4500–6000 m above ground. Compared to Somu’s 40 m building, how many times higher can bald eagles fly?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Height of Somu's building = 40 m.\nStep 2: Lower height ratio: 4500 ÷ 40 = 450 ÷ 4 = 112.5 times.\nStep 3: Upper height ratio: 6000 ÷ 40 = 600 ÷ 4 = 150 times.\nAnswer: 112.5 to 150 times.",
                'options' => [
                    ['112.5 to 150 times', true],
                    ['45 to 60 times', false],
                    ['225 to 300 times', false],
                    ['150 to 200 times', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Suppose you write all counting numbers from 1 to 999 in a row without spaces. How many total digits will you write?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Count digits from 1-digit numbers (1 to 9): 9 numbers × 1 digit = 9 digits.\nStep 2: Count digits from 2-digit numbers (10 to 99): (99 − 10 + 1) = 90 numbers × 2 digits = 180 digits.\nStep 3: Count digits from 3-digit numbers (100 to 999): (999 − 100 + 1) = 900 numbers × 3 digits = 2700 digits.\nStep 4: Add all three counts: 9 + 180 + 2700 = 2889 digits.\nAnswer: 2889 digits.",
                'options' => [
                    ['2889 digits', true],
                    ['2700 digits', false],
                    ['2997 digits', false],
                    ['1889 digits', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the following numbers in Indian place value notation: (a) 3,00,600, (b) 70,53,138, and convert the sum of 4,63,128 and 4,19,682 into words in the Indian system.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Add the two numbers column by column: 4,63,128 + 4,19,682 = 8,82,810.\nStep 2: Separate 8,82,810 into Indian periods: 8 (lakhs), 82 (thousands), 810 (ones).\nStep 3: Write in words: Eight lakh eighty-two thousand eight hundred ten.\nAnswer: 8,82,810 — Eight lakh eighty-two thousand eight hundred ten.",
                'options' => [
                    ['8,82,810 — Eight lakh eighty-two thousand eight hundred ten', true],
                    ['8,82,810 — Eighty-eight lakh two thousand eight hundred ten', false],
                    ['8,83,810 — Eight lakh eighty-three thousand eight hundred ten', false],
                    ['8,72,810 — Eight lakh seventy-two thousand eight hundred ten', false],
                ],
            ],
            [
                'name' => '[Board S4] Using number cards 4000, 13000, 300, 70000, 150000, 20, and 5 (each at most once), check the value of 4000 × (20 + 5) + 13000 and find how far it is from 1,10,000.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Evaluate inside the parentheses first: 20 + 5 = 25.\nStep 2: Multiply by 4000: 4000 × 25 = 1,00,000.\nStep 3: Add 13,000: 1,00,000 + 13,000 = 1,13,000.\nStep 4: Find the difference from 1,10,000: 1,13,000 − 1,10,000 = 3,000.\nAnswer: 1,13,000 (3,000 away from 1,10,000).",
                'options' => [
                    ['1,13,000 (3,000 away from 1,10,000)', true],
                    ['1,03,000 (7,000 away from 1,10,000)', false],
                    ['1,10,000 (exact match)', false],
                    ['1,23,000 (13,000 away from 1,10,000)', false],
                ],
            ],
            [
                'name' => '[Board S4] Toothpick Digits Challenge: Using 7-segment toothpick digits (where 1 uses 2 sticks, 7 uses 3 sticks, 4 uses 4 sticks, 2/3/5 use 5 sticks, 0/6/9 use 6 sticks, and 8 uses 7 sticks), what is the BIGGEST number you can make using exactly 24 sticks?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: A number with MORE digits is always bigger than a number with fewer digits.\nStep 2: To get as many digits as possible from 24 sticks, pick the digit that uses the fewest sticks: digit '1' uses only 2 sticks.\nStep 3: Divide 24 by 2: 24 ÷ 2 = 12 digits.\nStep 4: Place 1 in all 12 positions to form 111111111111 (twelve 1s).\nAnswer: 111111111111 (twelve 1s, a 12-digit number).",
                'options' => [
                    ['111111111111 (twelve 1s, a 12-digit number)', true],
                    ['9999 (four 9s)', false],
                    ['77777777 (eight 7s)', false],
                    ['8887 (three 8s and a 7)', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study — Blue Whale vs Argentinosaurus: An adult blue whale weighs about 1,50,000 kg and can eat up to 3500 kg of krill per day. The largest land dinosaur, Argentinosaurus, weighed about 90,000 kg. How much heavier is the blue whale than Argentinosaurus, and how much krill does it eat in 10 days?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Blue whale weight = 1,50,000 kg; Argentinosaurus weight = 90,000 kg.\nStep 2: Weight difference = 1,50,000 − 90,000 = 60,000 kg.\nStep 3: Krill eaten in 1 day = 3500 kg.\nStep 4: Krill eaten in 10 days = 3500 × 10 = 35,000 kg.\nAnswer: 60,000 kg heavier; 35,000 kg krill.",
                'options' => [
                    ['60,000 kg heavier; 35,000 kg krill', true],
                    ['50,000 kg heavier; 35,000 kg krill', false],
                    ['60,000 kg heavier; 3,50,000 kg krill', false],
                    ['90,000 kg heavier; 35,000 kg krill', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study — Book Fair Headline: A newspaper reports "1 lakh people visited the book fair last week!" A boy jokes that if he hadn’t gone, they would have written "99,999 people visited". What mathematical concept does this illustrate?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Large event attendance figures like '1 lakh people' are not exact headcounts.\nStep 2: Instead, newspapers round the count to a convenient nearby number (an approximation) to give readers a quick sense of scale.\nAnswer: Approximate (rounded) values are used instead of exact counts.",
                'options' => [
                    ['Approximate (rounded) values are used instead of exact counts', true],
                    ['1 lakh is always smaller than 99,999', false],
                    ['Exact numbers are always needed in newspapers', false],
                    ['Adding 1 always changes the system from Indian to American', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study — Number-of-Digits Rule: Roxie tests products of numbers by their digit counts. If a 6-digit number is multiplied by a 4-digit number, how many digits can the product have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Smallest 6-digit number × smallest 4-digit number = 1,00,000 × 1,000 = 10⁵ × 10³ = 10⁸ (1 followed by 8 zeroes = 9 digits).\nStep 2: Any 6-digit number < 10⁶ and any 4-digit number < 10⁴, so their product < 10¹⁰ (which has 11 digits). Thus the product has at most 10 digits.\nStep 3: Therefore, the product has 9 or 10 digits.\nAnswer: 9 or 10 digits.",
                'options' => [
                    ['9 or 10 digits', true],
                    ['8 or 9 digits', false],
                    ['10 or 11 digits', false],
                    ['6 or 10 digits', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Large Numbers Around Us, Board Set-4',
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
