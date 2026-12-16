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

class Class8MathsChapter1LargeNumbersBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 1: Large Numbers Around Us.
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
                'name' => '[Board S5] What number comes immediately after 99,998 in the sequence 99,995, 99,996, ___, 99,998, ___?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each step in the sequence increases by 1.\nStep 2: Add 1 to 99,998: 99,998 + 1 = 99,999.\nStep 3: Adding 1 more after 99,999 gives 1,00,000.\nAnswer: 99,999.",
                'options' => [
                    ['99,999', true],
                    ['1,00,000', false],
                    ['99,997', false],
                    ['99,990', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the Indian number name for 12,78,830?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Separate 12,78,830 into Indian periods: 12 (lakhs), 78 (thousands), 830 (ones).\nStep 2: Read each period: Twelve lakh, seventy-eight thousand, eight hundred thirty.\nAnswer: Twelve lakh seventy-eight thousand eight hundred thirty.",
                'options' => [
                    ['Twelve lakh seventy-eight thousand eight hundred thirty', true],
                    ['One crore twenty-seven lakh eight thousand eight hundred thirty', false],
                    ['Twelve lakh eighty-seven thousand eight hundred thirty', false],
                    ['One million two hundred seventy-eight thousand', false],
                ],
            ],
            [
                'name' => '[Board S5] How many times should the +10 button on Tedious Tens be pressed to show 780?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press of +10 adds 10.\nStep 2: Divide 780 by 10: 780 ÷ 10 = 78.\nAnswer: 78 times.",
                'options' => [
                    ['78', true],
                    ['780', false],
                    ['8', false],
                    ['7800', false],
                ],
            ],
            [
                'name' => '[Board S5] How many times should the +100 button on Handy Hundreds be pressed to show 3,700?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press of +100 adds 100.\nStep 2: Divide 3,700 by 100: 3,700 ÷ 100 = 37.\nAnswer: 37 times.",
                'options' => [
                    ['37', true],
                    ['370', false],
                    ['3700', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] How many zeroes does 10 lakhs (1 million) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 10 lakhs in digits: 10,00,000 (which is 1,000,000 in the American system).\nStep 2: Count the zeroes after 1: 6 zeroes.\nAnswer: 6.",
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] One crore equals how many millions in the American system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 1 crore in digits: 1,00,00,000 (7 zeroes).\nStep 2: Regroup in 3-3-3 from right to left: 10,000,000.\nStep 3: Read 10,000,000 in the American system: Ten million.\nAnswer: 10 million.",
                'options' => [
                    ['10 million', true],
                    ['1 million', false],
                    ['100 million', false],
                    ['1 billion', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is NOT one of the countries mentioned in the textbook as using the Indian number system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Page 8 lists Bhutan, Nepal, Sri Lanka, Pakistan, Bangladesh, Maldives, Afghanistan, and Myanmar as countries using the Indian system.\nStep 2: The United States uses the American (International) system (thousands, millions, billions).\nAnswer: United States.",
                'options' => [
                    ['United States', true],
                    ['Nepal', false],
                    ['Sri Lanka', false],
                    ['Bangladesh', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the nearest thousand to 6,72,85,183?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Locate the thousands digit in 6,72,85,183, which is 5.\nStep 2: Check the hundreds digit to its right, which is 1 (< 5).\nStep 3: Keep the thousands digit as 5 and replace the last three digits with zeroes.\nAnswer: 6,72,85,000.",
                'options' => [
                    ['6,72,85,000', true],
                    ['6,72,86,000', false],
                    ['6,72,90,000', false],
                    ['6,73,00,000', false],
                ],
            ],
            [
                'name' => '[Board S5] Which expression equals 5072 using button clicks?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate (3 × 1000) + (20 × 100) + (72 × 1).\nStep 2: 3 × 1000 = 3000; 20 × 100 = 2000; 72 × 1 = 72.\nStep 3: Sum = 3000 + 2000 + 72 = 5072.\nAnswer: (3 × 1000) + (20 × 100) + (72 × 1).",
                'options' => [
                    ['(3 × 1000) + (20 × 100) + (72 × 1)', true],
                    ['(5 × 1000) + (70 × 100) + (2 × 1)', false],
                    ['(50 × 1000) + (7 × 10) + (2 × 1)', false],
                    ['(3 × 1000) + (2 × 100) + (72 × 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] How many hairs does a typical human have on their head according to the chapter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Recall Estu's observation in Section 1.1 (page 4).\nStep 2: Most humans have 80,000 to 1,20,000 hairs on their heads—showing that 1 lakh hairs fit in a tiny space!\nAnswer: 80,000 to 1,20,000.",
                'options' => [
                    ['80,000 to 1,20,000', true],
                    ['8,000 to 12,000', false],
                    ['8,00,000 to 12,00,000', false],
                    ['1,000 to 5,000', false],
                ],
            ],
            [
                'name' => '[Board S5] How many bacteria can be present in a single gram of healthy soil?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Recall the 'Large Number Fact' box on page 18.\nStep 2: One gram of healthy soil contains 100 million to 1 billion bacteria (and 1 lakh to 1 million fungi).\nAnswer: 100 million to 1 billion.",
                'options' => [
                    ['100 million to 1 billion', true],
                    ['1 lakh to 1 million', false],
                    ['1000 to 10,000', false],
                    ['10 to 100', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the quick product of 25 × 160?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite 25 as 100 ÷ 4.\nStep 2: 25 × 160 = 100 × (160 ÷ 4).\nStep 3: 160 ÷ 4 = 40.\nStep 4: 100 × 40 = 4000.\nAnswer: 4000.",
                'options' => [
                    ['4000', true],
                    ['400', false],
                    ['40,000', false],
                    ['3200', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the product 66 × 61?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Split 61 as 60 + 1.\nStep 2: 66 × 60 = 3960.\nStep 3: 66 × 1 = 66.\nStep 4: Add: 3960 + 66 = 4026.\nAnswer: 4026.",
                'options' => [
                    ['4026', true],
                    ['440226', false],
                    ['3966', false],
                    ['4062', false],
                ],
            ],
            [
                'name' => '[Board S5] If you multiply a 7-digit number by a 2-digit number, how many digits can the product have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Use the digit-count rule: (m + n − 1) or (m + n) digits.\nStep 2: With m = 7 and n = 2: 7 + 2 − 1 = 8 digits, or 7 + 2 = 9 digits.\nAnswer: 8 or 9 digits.",
                'options' => [
                    ['8 or 9 digits', true],
                    ['7 or 8 digits', false],
                    ['9 or 10 digits', false],
                    ['6 or 7 digits', false],
                ],
            ],
            [
                'name' => '[Board S5] Which city had the highest population in 2011 in the textbook table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check Rank 1 of the Populations of Cities table on page 12.\nStep 2: Mumbai ranks #1 with 1,24,42,373 in 2011 (followed by New Delhi at 1,10,07,835).\nAnswer: Mumbai.",
                'options' => [
                    ['Mumbai', true],
                    ['New Delhi', false],
                    ['Bengaluru', false],
                    ['Kolkata', false],
                ],
            ],
            [
                'name' => '[Board S5] In the toothpick digits display, how many sticks are required to form the digit 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Look at the 7-segment toothpick display on page 23.\nStep 2: Digit 7 consists of 1 top horizontal stick and 2 right-side vertical sticks = 3 sticks.\nAnswer: 3 sticks.",
                'options' => [
                    ['3 sticks', true],
                    ['2 sticks', false],
                    ['4 sticks', false],
                    ['5 sticks', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the smallest 3-digit number in the number system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The largest 2-digit number is 99.\nStep 2: Adding 1 gives 100, which is the smallest 3-digit number.\nAnswer: 100.",
                'options' => [
                    ['100', true],
                    ['101', false],
                    ['999', false],
                    ['1000', false],
                ],
            ],
            [
                'name' => '[Board S5] Write "One lakh" in the American (International) number system.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write One lakh in digits: 1,00,000.\nStep 2: Regroup using 3-digit American commas: 100,000.\nStep 3: Read 100,000 in the American system: Hundred thousand.\nAnswer: Hundred thousand.",
                'options' => [
                    ['Hundred thousand', true],
                    ['One million', false],
                    ['Ten thousand', false],
                    ['Ten million', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): 1,00,00,000 is read as One crore in the Indian system and Ten million in the American system. Reason (R): Both represent 1 followed by 7 zeroes.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 1,00,00,000 = 10,000,000, which is One crore (Indian) and Ten million (American). So A is true.\nStep 2: Check Reason (R): Both expressions equal 1 followed by 7 zeroes, explaining why they represent the same value. So R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): Rounding up is always better than rounding down in every real-life situation. Reason (R): Rounding up gives an approximation greater than the actual number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Reason (R): By definition, rounding up produces an approximate number greater than the actual number. So R is true.\nStep 2: Check Assertion (A): Rounding up is NOT always better—for example, when estimating time left to catch a school bus or estimating money available to spend, rounding down is safer. So A is false.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Write 20022002 with commas and in words in BOTH the Indian and American systems.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Indian system (3-2-2 from right): 2,00,22,002 → Two crore twenty-two thousand two.\nStep 2: American system (3-3 from right): 20,022,002 → Twenty million twenty-two thousand two.\nAnswer: Indian: 2,00,22,002; American: 20,022,002.",
                'options' => [
                    ['Indian: 2,00,22,002; American: 20,022,002', true],
                    ['Indian: 20,02,2002; American: 20,022,002', false],
                    ['Indian: 2,00,22,002; American: 2,002,2002', false],
                    ['Indian: 200,22,002; American: 20,022,002', false],
                ],
            ],
            [
                'name' => '[Board S5] How many times should the +1000 button be pressed for 10,000 and for 90,000?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For 10,000: 10,000 ÷ 1000 = 10 times.\nStep 2: For 90,000: 90,000 ÷ 1000 = 90 times.\nAnswer: 10 times and 90 times.",
                'options' => [
                    ['10 times and 90 times', true],
                    ['100 times and 900 times', false],
                    ['10 times and 9 times', false],
                    ['100 times and 90 times', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the quick product: 25 × 24 × 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Factor 24 as 4 × 6.\nStep 2: Regroup: (25 × 4) × (6 × 5).\nStep 3: 25 × 4 = 100 and 6 × 5 = 30.\nStep 4: Multiply: 100 × 30 = 3000.\nAnswer: 3000.",
                'options' => [
                    ['3000', true],
                    ['1500', false],
                    ['6000', false],
                    ['2400', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the minimum number of button clicks on Systematic Sippy (+1, +10, +100, +1000) to get 8300.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write 8300 in place value form: (8 × 1000) + (3 × 100).\nStep 2: Add the clicks: 8 + 3 = 11 clicks.\nAnswer: 11 clicks.",
                'options' => [
                    ['11 clicks', true],
                    ['83 clicks', false],
                    ['14 clicks', false],
                    ['9 clicks', false],
                ],
            ],
            [
                'name' => '[Board S5] State whether each is appropriate for (i) rounding up, (ii) rounding down, or (iii) exact number: (a) buying sweets for 732 students, (b) dialling 139 for railway enquiry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a) buying sweets for 732 people: we must not run short, so we round UP (e.g. to 750).\nStep 2: For (b) dialling 139 for railway enquiry: a phone number must be dialled with exact digits, so an EXACT number is needed.\nAnswer: (a) Round up, (b) Exact number.",
                'options' => [
                    ['(a) Round up, (b) Exact number', true],
                    ['(a) Round down, (b) Exact number', false],
                    ['(a) Round up, (b) Round down', false],
                    ['(a) Exact number, (b) Round up', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Write the number 9876501234 in Indian and American systems with commas and number names.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Indian system (3-2-2-2 from right): 9,87,65,01,234.\nStep 2: Indian name: Nine arab eighty-seven crore sixty-five lakh one thousand two hundred thirty-four.\nStep 3: American system (3-3-3 from right): 9,876,501,234.\nStep 4: American name: Nine billion eight hundred seventy-six million five hundred one thousand two hundred thirty-four.\nAnswer: Indian: 9,87,65,01,234; American: 9,876,501,234.",
                'options' => [
                    ['Indian: 9,87,65,01,234; American: 9,876,501,234', true],
                    ['Indian: 98,76,50,12,34; American: 9,876,501,234', false],
                    ['Indian: 9,87,65,01,234; American: 98,765,012,34', false],
                    ['Indian: 9,876,501,234; American: 9,87,65,01,234', false],
                ],
            ],
            [
                'name' => '[Board S5] Write expressions for two different ways to get 66,666 using Creative Chitti’s buttons (+1, +10, +100, +1000, +10000).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Way 1 — standard place value: (6×10000) + (6×1000) + (6×100) + (6×10) + (6×1) = 66,666.\nStep 2: Way 2 — combine ten-thousands into thousands and tens into ones: (66×1000) + (6×100) + (66×1) = 66,000 + 600 + 66 = 66,666.\nAnswer: (6×10000)+(6×1000)+(6×100)+(6×10)+(6×1) and (66×1000)+(6×100)+(66×1).",
                'options' => [
                    ['(6×10000)+(6×1000)+(6×100)+(6×10)+(6×1) and (66×1000)+(6×100)+(66×1)', true],
                    ['(6×10000)+(6×100)+(6×10)+(6×1) and (66×1000)+(6×100)+(66×1)', false],
                    ['(66×10000)+(6×100)+(66×1) and (6×10000)+(66×100)+(6×1)', false],
                    ['(6×10000)+(66×1000)+(6×1) and (66×100)+(66×10)', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare the Statue of Unity (180 m) and Kunchikal waterfall (450 m) with Somu’s building (40 m). How many times taller than Somu’s building is each (approximately)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Height of Somu's building = 40 m.\nStep 2: For Statue of Unity: 180 ÷ 40 = 4.5 times.\nStep 3: For Kunchikal waterfall: 450 ÷ 40 = 11.25 times.\nAnswer: Statue of Unity: 4.5 times; Kunchikal waterfall: 11.25 times.",
                'options' => [
                    ['Statue of Unity: 4.5 times; Kunchikal waterfall: 11.25 times', true],
                    ['Statue of Unity: 18 times; Kunchikal waterfall: 45 times', false],
                    ['Statue of Unity: 2.5 times; Kunchikal waterfall: 9 times', false],
                    ['Statue of Unity: 4.5 times; Kunchikal waterfall: 22.5 times', false],
                ],
            ],
            [
                'name' => '[Board S5] What are the five nearest neighbours of 6,72,85,183 (nearest thousand, ten thousand, lakh, ten lakh, and crore)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Nearest thousand (hundreds digit 1 < 5): 6,72,85,000.\nStep 2: Nearest ten thousand (thousands digit 5 ≥ 5): 6,72,90,000.\nStep 3: Nearest lakh (ten-thousands digit 8 ≥ 5): 6,73,00,000.\nStep 4: Nearest ten lakh (lakhs digit 2 < 5): 6,70,00,000.\nStep 5: Nearest crore (ten-lakhs digit 7 ≥ 5): 7,00,00,000.\nAnswer: 6,72,85,000; 6,72,90,000; 6,73,00,000; 6,70,00,000; 7,00,00,000.",
                'options' => [
                    ['6,72,85,000; 6,72,90,000; 6,73,00,000; 6,70,00,000; 7,00,00,000', true],
                    ['6,72,85,000; 6,72,80,000; 6,72,00,000; 6,70,00,000; 6,00,00,000', false],
                    ['6,72,86,000; 6,72,90,000; 6,73,00,000; 6,80,00,000; 7,00,00,000', false],
                    ['6,72,85,000; 6,72,90,000; 6,72,00,000; 6,70,00,000; 7,00,00,000', false],
                ],
            ],
            [
                'name' => '[Board S5] A calculator has only +10,000 and +100 buttons. Find the minimum clicks for (a) 1,20,500 and (b) 20,800.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a) 1,20,500 = (12 × 10,000) + (5 × 100) → 12 + 5 = 17 clicks.\nStep 2: For (b) 20,800 = (2 × 10,000) + (8 × 100) → 2 + 8 = 10 clicks.\nAnswer: 17 clicks and 10 clicks.",
                'options' => [
                    ['17 clicks and 10 clicks', true],
                    ['12 clicks and 8 clicks', false],
                    ['25 clicks and 10 clicks', false],
                    ['17 clicks and 28 clicks', false],
                ],
            ],
            [
                'name' => '[Board S5] Extend the pattern: 101 × 101 = 10201, 102 × 102 = 10404, 103 × 103 = 10609. Find 104 × 104 and 105 × 105.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Use (100 + k)² = 10,000 + 200k + k².\nStep 2: For k = 4 (104 × 104): 10,000 + 800 + 16 = 10,816.\nStep 3: For k = 5 (105 × 105): 10,000 + 1000 + 25 = 11,025.\nAnswer: 10816 and 11025.",
                'options' => [
                    ['10816 and 11025', true],
                    ['10816 and 101025', false],
                    ['10416 and 10525', false],
                    ['10804 and 11005', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Write 3,67,813 in two different ways using Creative Chitti’s buttons (+1, +10, +100, +1000, +10000, +100000), and find the minimum number of clicks required.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Way 1 (Indian place value expansion): (3×1,00,000) + (6×10,000) + (7×1,000) + (8×100) + (1×10) + (3×1) = 3,67,813.\nStep 2: Way 2 (regrouped): (36×10,000) + (7×1,000) + (8×100) + (13×1) = 3,67,813.\nStep 3: Compare clicks: Way 1 uses 3 + 6 + 7 + 8 + 1 + 3 = 28 clicks, whereas Way 2 uses 36 + 7 + 8 + 13 = 64 clicks.\nStep 4: Therefore, the minimum number of clicks is 28.\nAnswer: Minimum clicks = 28 (using Indian place value expansion).",
                'options' => [
                    ['Minimum clicks = 28 (using Indian place value expansion)', true],
                    ['Minimum clicks = 64', false],
                    ['Minimum clicks = 25', false],
                    ['Minimum clicks = 31', false],
                ],
            ],
            [
                'name' => '[Board S5] A person wants to taste 1 lakh (1,00,000) varieties of rice. (a) How many varieties can they taste in 100 years at 1 variety/day? (b) At 2 varieties/day? (c) At 3 varieties/day? (Ignore leap years: 1 year = 365 days.)',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Total days in 100 years (at 365 days/year) = 100 × 365 = 36,500 days.\nStep 2: At 1 variety/day: 36,500 × 1 = 36,500 varieties (< 1 lakh).\nStep 3: At 2 varieties/day: 36,500 × 2 = 73,000 varieties (< 1 lakh).\nStep 4: At 3 varieties/day: 36,500 × 3 = 1,09,500 varieties (> 1 lakh).\nAnswer: 36,500; 73,000; 1,09,500.",
                'options' => [
                    ['36,500; 73,000; 1,09,500', true],
                    ['36,600; 73,200; 1,09,800', false],
                    ['36,500; 75,000; 1,10,000', false],
                    ['3,650; 7,300; 10,950', false],
                ],
            ],
            [
                'name' => '[Board S5] You are given number cards 4000, 13000, 300, 70000, 150000, 20, and 5 (each at most once). Evaluate (70,000 × 20) − 1,50,000 − 4,000 − (300 × 5) and compare it with 12,45,000.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Compute the products first: 70,000 × 20 = 14,00,000 and 300 × 5 = 1,500.\nStep 2: Subtract 1,50,000: 14,00,000 − 1,50,000 = 12,50,000.\nStep 3: Subtract 4,000: 12,50,000 − 4,000 = 12,46,000.\nStep 4: Subtract 1,500: 12,46,000 − 1,500 = 12,44,500.\nStep 5: Compare with 12,45,000: 12,45,000 − 12,44,500 = 500 less.\nAnswer: 12,44,500 (500 less than 12,45,000).",
                'options' => [
                    ['12,44,500 (500 less than 12,45,000)', true],
                    ['12,46,500 (1500 more than 12,45,000)', false],
                    ['12,44,000 (1000 less than 12,45,000)', false],
                    ['12,45,000 (exact match)', false],
                ],
            ],
            [
                'name' => '[Board S5] Explain the rule for the number of digits in the product of an m-digit number and an n-digit number, and apply it to (a) 2-digit × 1-digit and (b) 5-digit × 5-digit.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: An m-digit number lies between 10^(m−1) and 10^m − 1; an n-digit number lies between 10^(n−1) and 10^n − 1.\nStep 2: Their product is at least 10^(m+n−2) (which has m + n − 1 digits) and strictly less than 10^(m+n) (so at most m + n digits).\nStep 3: Apply to (a) 2-digit × 1-digit: 2 + 1 − 1 = 2 or 2 + 1 = 3 digits.\nStep 4: Apply to (b) 5-digit × 5-digit: 5 + 5 − 1 = 9 or 5 + 5 = 10 digits.\nAnswer: m + n − 1 or m + n digits; (a) 2 or 3, (b) 9 or 10.",
                'options' => [
                    ['m + n − 1 or m + n digits; (a) 2 or 3, (b) 9 or 10', true],
                    ['m + n or m + n + 1 digits; (a) 3 or 4, (b) 10 or 11', false],
                    ['m × n digits; (a) 2, (b) 25', false],
                    ['m + n − 2 or m + n − 1 digits; (a) 1 or 2, (b) 8 or 9', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study — Toothpick Digits (63,890): In 7-segment toothpick digits, 6 uses 6 sticks, 3 uses 5, 8 uses 7, 9 uses 6, 0 uses 6. How many sticks are used in 63,890, and which bigger number can be formed by rearranging 4 sticks to get 88,078?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Count sticks in 63,890: 6 (6) + 3 (5) + 8 (7) + 9 (6) + 0 (6) = 30 sticks.\nStep 2: Count sticks in 88,078: 8 (7) + 8 (7) + 0 (6) + 7 (3) + 8 (7) = 30 sticks.\nStep 3: Since both numbers use 30 sticks and 88,078 > 63,890, 88,078 is formed by rearranging sticks from 63,890.\nAnswer: 30 sticks; 88,078 also uses 30 sticks.",
                'options' => [
                    ['30 sticks; 88,078 also uses 30 sticks', true],
                    ['28 sticks; 88,078 uses 30 sticks', false],
                    ['30 sticks; 88,078 uses 32 sticks', false],
                    ['26 sticks; 88,078 uses 26 sticks', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study — Purandaradāsa’s Kīrtanas: According to legends, Purandaradāsa composed 4,75,000 kīrtanas. If someone composed 4,75,000 songs evenly over 50 years, how many songs per year would that be?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Total songs = 4,75,000; total years = 50.\nStep 2: Divide total songs by 50: 4,75,000 ÷ 50 = 47,500 ÷ 5 = 9,500 songs per year.\nAnswer: 9,500 songs per year.",
                'options' => [
                    ['9,500 songs per year', true],
                    ['950 songs per year', false],
                    ['95,000 songs per year', false],
                    ['4,750 songs per year', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study — City Population Rounding: In 2011, New Delhi’s population was 1,10,07,835 and Hyderabad’s was 68,09,970. What is New Delhi’s population rounded to the nearest lakh, and Hyderabad’s rounded to the nearest ten lakh?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For New Delhi (1,10,07,835) to the nearest lakh: check the ten-thousands digit (0 < 5), so it rounds down to 1,10,00,000.\nStep 2: For Hyderabad (68,09,970) to the nearest ten lakh: check the lakhs digit (8 ≥ 5), so it rounds up to 70,00,000.\nAnswer: 1,10,00,000 and 70,00,000.",
                'options' => [
                    ['1,10,00,000 and 70,00,000', true],
                    ['1,11,00,000 and 68,00,000', false],
                    ['1,10,00,000 and 60,00,000', false],
                    ['1,00,00,000 and 70,00,000', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Large Numbers Around Us, Board Set-5',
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
