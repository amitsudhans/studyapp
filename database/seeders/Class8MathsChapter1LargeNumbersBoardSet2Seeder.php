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

class Class8MathsChapter1LargeNumbersBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 1: Large Numbers Around Us.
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
                'name' => '[Board S2] What is the largest 5-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: To form the largest 5-digit number, place the largest digit (9) in all 5 places.\nStep 2: This gives 99,999.\nStep 3: Adding 1 to 99,999 produces 1,00,000, which is a 6-digit number.\nAnswer: 99,999.",
                'options' => [
                    ['99,999', true],
                    ['9,99,999', false],
                    ['10,000', false],
                    ['99,990', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the number name of 5,04,085 in the Indian place value system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Separate 5,04,085 into Indian periods from right to left: 085 (ones), 04 (thousands), 5 (lakhs).\nStep 2: Read each period: 5 lakh, 4 thousand, and 85 (eighty five).\nStep 3: Combine them into words.\nAnswer: Five lakh four thousand eighty five.",
                'options' => [
                    ['Five lakh four thousand eighty five', true],
                    ['Fifty lakh four thousand eighty five', false],
                    ['Five lakh forty thousand eighty five', false],
                    ['Five lakh four thousand eight hundred five', false],
                ],
            ],
            [
                'name' => '[Board S2] Which numeral represents "Fifty lakhs five thousand and fifty"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write each period in digits.\nStep 2: Lakhs period = 50 → 50,00,000.\nStep 3: Thousands period = 05 → 5,000.\nStep 4: Ones period = 050 → 50.\nStep 5: Add them: 50,00,000 + 5,000 + 50 = 50,05,050.\nAnswer: 50,05,050.",
                'options' => [
                    ['50,05,050', true],
                    ['50,50,050', false],
                    ['5,05,050', false],
                    ['50,05,500', false],
                ],
            ],
            [
                'name' => '[Board S2] How many times should the +10 button on Tedious Tens be pressed to show 3,700?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each press of +10 adds 10.\nStep 2: Divide 3,700 by 10: 3,700 ÷ 10 = 370.\nAnswer: 370 times.",
                'options' => [
                    ['370', true],
                    ['37', false],
                    ['3700', false],
                    ['37,000', false],
                ],
            ],
            [
                'name' => '[Board S2] Thoughtful Thousands (+1000) was pressed 153 times from 0. What number does it show?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply the number of presses (153) by 1,000.\nStep 2: 153 × 1,000 = 1,53,000 (One lakh fifty-three thousand).\nAnswer: 1,53,000.",
                'options' => [
                    ['1,53,000', true],
                    ['15,300', false],
                    ['15,30,000', false],
                    ['1,530', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is equal to 1 arab (100 crores) in the American system?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 1 arab (100 crores) in digits: 1,00,00,00,000 (1 followed by 9 zeroes).\nStep 2: Regroup the digits in 3-3-3 from right to left for the American system: 1,000,000,000.\nStep 3: 1,000,000,000 is read as One billion.\nAnswer: 1 billion.",
                'options' => [
                    ['1 billion', true],
                    ['100 million', false],
                    ['10 million', false],
                    ['10 billion', false],
                ],
            ],
            [
                'name' => '[Board S2] How many zeroes does one hundred thousand have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write one hundred = 100 (2 zeroes) and one thousand = 1,000 (3 zeroes).\nStep 2: Multiply them: 100 × 1,000 = 1,00,000 (One lakh).\nStep 3: Count the zeroes: 2 + 3 = 5 zeroes.\nAnswer: 5.",
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S2] Which symbol correctly compares: 500 lakhs ____ 5 million?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert both to standard numerals.\nStep 2: 500 lakhs = 500 × 1,00,000 = 5,00,00,000 (5 crore).\nStep 3: 5 million = 5 × 10,00,000 = 50,00,000 (50 lakh).\nStep 4: Since 5,00,00,000 > 50,00,000, 500 lakhs is greater.\nAnswer: >.",
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['≤', false],
                ],
            ],
            [
                'name' => '[Board S2] The words "lakh" and "crore" originate from which two Sanskrit words?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: As noted in Section 1.3 of the textbook, Indian place value terms come from Sanskrit.\nStep 2: 'Lakh' originates from lakṣha (लक्ष) and 'crore' originates from koṭi (कोटि).\nAnswer: lakṣha and koṭi.",
                'options' => [
                    ['lakṣha and koṭi', true],
                    ['śata and sahasra', false],
                    ['daśa and ayuta', false],
                    ['eka and ananta', false],
                ],
            ],
            [
                'name' => '[Board S2] In which of the following situations is an EXACT number strictly required rather than an approximation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Approximations are useful for rough planning (sweets, city population, rough distance).\nStep 2: Emergency helpline numbers (like 100, 101, 108, 112, 139) cannot be rounded—changing even one digit dials the wrong service!\nAnswer: Dialling an emergency helpline number.",
                'options' => [
                    ['Dialling an emergency helpline number', true],
                    ['Estimating sweets for a school function', false],
                    ['Stating the population of a city in a newspaper', false],
                    ['Estimating distance between two cities', false],
                ],
            ],
            [
                'name' => '[Board S2] How tall is the Statue of Unity in Gujarat, and how much taller is it than Somu’s 40 m building?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Height of the Statue of Unity = 180 m.\nStep 2: Height of Somu's building = 40 m.\nStep 3: Subtract to find the difference: 180 − 40 = 140 m.\nAnswer: 180 m tall; 140 m taller.",
                'options' => [
                    ['180 m tall; 140 m taller', true],
                    ['450 m tall; 410 m taller', false],
                    ['180 m tall; 120 m taller', false],
                    ['160 m tall; 120 m taller', false],
                ],
            ],
            [
                'name' => '[Board S2] Calculate quickly: 25 × 240.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Replace 25 with 100 ÷ 4.\nStep 2: 25 × 240 = (100 ÷ 4) × 240 = 100 × (240 ÷ 4).\nStep 3: 240 ÷ 4 = 60.\nStep 4: 100 × 60 = 6000.\nAnswer: 6000.",
                'options' => [
                    ['6000', true],
                    ['3000', false],
                    ['60,000', false],
                    ['4800', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the product 333 × 335, following the pattern 3 × 5 = 15, 33 × 35 = 1155?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Observe the pattern: 1 digit (3×5) → one 1 and one 5 (15); 2 digits (33×35) → two 1s and two 5s (1155).\nStep 2: For 3 digits (333 × 335), write three 1s followed by three 5s.\nStep 3: Check directly: 333 × 335 = 1,11,555.\nAnswer: 111555.",
                'options' => [
                    ['111555', true],
                    ['11155', false],
                    ['11555', false],
                    ['111155', false],
                ],
            ],
            [
                'name' => '[Board S2] Can multiplying a 4-digit number by a 2-digit number give a 5-digit number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Test the smallest 4-digit and 2-digit numbers: 1000 × 10 = 10,000.\nStep 2: Count the digits in 10,000: it has 5 digits.\nStep 3: Therefore, yes, a 4-digit × 2-digit product can have 5 digits (in fact, 5 or 6 digits).\nAnswer: Yes.",
                'options' => [
                    ['Yes', true],
                    ['No', false],
                    ['Only if one number ends in zero', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S2] Which expression has the same value as 12,00,00,000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Count the zeroes in 12,00,00,000: 12 followed by 7 zeroes.\nStep 2: 1200 has 2 zeroes and 1,00,000 has 5 zeroes.\nStep 3: 1200 × 1,00,000 = 12 followed by (2 + 5) = 7 zeroes = 12,00,00,000.\nAnswer: 1200 × 1,00,000.",
                'options' => [
                    ['1200 × 1,00,000', true],
                    ['120 × 1,00,000', false],
                    ['1200 × 10,000', false],
                    ['12 × 1,00,000', false],
                ],
            ],
            [
                'name' => '[Board S2] Using all digits 0–9 exactly once (first digit ≠ 0), what is the smallest 10-digit even number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: To minimise the number, place the smallest non-zero digit 1 first, followed by 0, 2, 3, 4, 5, 6, 7.\nStep 2: The remaining two digits are 8 and 9.\nStep 3: Since the number must be even, the last digit must be 8 (even), forcing 9 into the tens place.\nStep 4: Combine to get 1023456798.\nAnswer: 1023456798.",
                'options' => [
                    ['1023456798', true],
                    ['1023456789', false],
                    ['1234567890', false],
                    ['1023456978', false],
                ],
            ],
            [
                'name' => '[Board S2] How many toothpick sticks are needed to form the 4-digit number 5108 in 7-segment display style (5 uses 5 sticks, 1 uses 2, 0 uses 6, 8 uses 7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Count the sticks for each digit of 5108:\n- Digit 5 = 5 sticks\n- Digit 1 = 2 sticks\n- Digit 0 = 6 sticks\n- Digit 8 = 7 sticks\nStep 2: Add them: 5 + 2 + 6 + 7 = 20 sticks.\nAnswer: 20.",
                'options' => [
                    ['20', true],
                    ['23', false],
                    ['18', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S2] Approximately how many years is 1 lakh (1,00,000) days?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Take 1 year ≈ 365 days.\nStep 2: Divide 1,00,000 by 365: 1,00,000 ÷ 365 ≈ 273.97.\nStep 3: Round to the nearest whole year: 274 years.\nAnswer: 274 years.",
                'options' => [
                    ['274 years', true],
                    ['100 years', false],
                    ['365 years', false],
                    ['500 years', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Every number that Handy Hundreds (+100) can display can also be displayed by Tedious Tens (+10). Reason (R): Every multiple of 100 is also a multiple of 10.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Handy Hundreds makes multiples of 100. Pressing +10 ten times makes 100, so Tedious Tens can make any multiple of 100. Thus A is true.\nStep 2: Check Reason (R): Since 100 = 10 × 10, every multiple of 100 is divisible by 10. Thus R is true.\nStep 3: R directly explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 640 crore is greater than 60 billion. Reason (R): 1 billion equals 100 crore.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Reason (R): 1 billion = 1,000,000,000 = 1,00,00,00,000 = 100 crore. So R is true.\nStep 2: Check Assertion (A): 60 billion = 60 × 100 crore = 6000 crore, which is much larger than 640 crore. So A is false.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] The 2011 population of Chintamani was about 75,000 and the 2024 estimate is 1,06,000. By how much did the population increase from 2011 to 2024?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Population in 2011 = 75,000.\nStep 2: Estimated population in 2024 = 1,06,000.\nStep 3: Subtract to find the increase: 1,06,000 − 75,000 = 31,000.\nAnswer: 31,000.",
                'options' => [
                    ['31,000', true],
                    ['25,000', false],
                    ['35,000', false],
                    ['21,000', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the quick product: 2 × 1768 × 50.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Regroup 2 and 50 together because 2 × 50 = 100.\nStep 2: (2 × 50) × 1768 = 100 × 1768.\nStep 3: Multiply by 100 by appending two zeroes: 1,76,800.\nAnswer: 1,76,800.",
                'options' => [
                    ['1,76,800', true],
                    ['17,680', false],
                    ['17,68,000', false],
                    ['3,53,600', false],
                ],
            ],
            [
                'name' => '[Board S2] Write "Ten crore twenty lakh thirty thousand forty" in Indian place value notation.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Identify each period from the number name:\n- Crores period: Ten crore = 10\n- Lakhs period: Twenty lakh = 20\n- Thousands period: Thirty thousand = 30\n- Ones period: Forty = 040\nStep 2: Write the periods together with Indian commas: 10,20,30,040.\nAnswer: 10,20,30,040.",
                'options' => [
                    ['10,20,30,040', true],
                    ['10,20,30,400', false],
                    ['1,02,03,040', false],
                    ['10,02,30,040', false],
                ],
            ],
            [
                'name' => '[Board S2] Using Systematic Sippy (+1, +10, +100, +1000, +10000, +100000), what is the minimum number of button clicks to obtain 3,67,813?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Expand 3,67,813 in Indian place value notation:\n(3 × 1,00,000) + (6 × 10,000) + (7 × 1,000) + (8 × 100) + (1 × 10) + (3 × 1).\nStep 2: Add the number of clicks for each button: 3 + 6 + 7 + 8 + 1 + 3 = 28.\nAnswer: 28 clicks.",
                'options' => [
                    ['28 clicks', true],
                    ['26 clicks', false],
                    ['30 clicks', false],
                    ['25 clicks', false],
                ],
            ],
            [
                'name' => '[Board S2] Compare the numbers using <, >, or =: (a) 800 thousand ____ 8 million, and (b) 100 lakhs ____ 1 crore.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 800 thousand = 8,00,000 (6 digits), while 8 million = 80,00,000 (7 digits). Thus 800 thousand < 8 million.\nStep 2: For (b), 100 lakhs = 100 × 1,00,000 = 1,00,00,000 = 1 crore. Thus 100 lakhs = 1 crore.\nAnswer: (a) <, (b) =.",
                'options' => [
                    ['(a) <, (b) =', true],
                    ['(a) >, (b) =', false],
                    ['(a) <, (b) <', false],
                    ['(a) =, (b) =', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Write the number 246813579 with commas and its number name in BOTH the Indian system and the American system.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Indian system (3-2-2-2 commas from right): 24,68,13,579.\nStep 2: Indian name: Twenty-four crore sixty-eight lakh thirteen thousand five hundred seventy-nine.\nStep 3: American system (3-3-3 commas from right): 246,813,579.\nStep 4: American name: Two hundred forty-six million eight hundred thirteen thousand five hundred seventy-nine.\nAnswer: Indian: 24,68,13,579; American: 246,813,579.",
                'options' => [
                    ['Indian: 24,68,13,579; American: 246,813,579', true],
                    ['Indian: 2,46,81,357; American: 246,813,579', false],
                    ['Indian: 24,68,13,579; American: 24,681,3579', false],
                    ['Indian: 246,813,579; American: 24,68,13,579', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the five nearest neighbours (nearest thousand, ten thousand, lakh, ten lakh, and crore) of 29,05,32,481.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Nearest thousand (hundreds digit 4 < 5): 29,05,32,000.\nStep 2: Nearest ten thousand (thousands digit 2 < 5): 29,05,30,000.\nStep 3: Nearest lakh (ten-thousands digit 3 < 5): 29,05,00,000.\nStep 4: Nearest ten lakh (lakhs digit 5 ≥ 5): 29,10,00,000.\nStep 5: Nearest crore (ten-lakhs digit 0 < 5): 29,00,00,000.\nAnswer: 29,05,32,000; 29,05,30,000; 29,05,00,000; 29,10,00,000; 29,00,00,000.",
                'options' => [
                    ['29,05,32,000; 29,05,30,000; 29,05,00,000; 29,10,00,000; 29,00,00,000', true],
                    ['29,05,33,000; 29,05,30,000; 29,06,00,000; 29,10,00,000; 30,00,00,000', false],
                    ['29,05,32,000; 29,05,40,000; 29,05,00,000; 29,00,00,000; 29,00,00,000', false],
                    ['29,05,32,000; 29,05,30,000; 29,05,00,000; 29,00,00,000; 30,00,00,000', false],
                ],
            ],
            [
                'name' => '[Board S2] Calculate the average volume of water discharged per second by the Amazon river into the Atlantic Ocean (6400 × 62,500 litres) and state it in crores.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Separate powers of 10: 6400 × 62,500 = (64 × 100) × (625 × 100) = 64 × 625 × 10,000.\nStep 2: Note that 64 = 16 × 4 and 625 × 16 = 10,000, so 64 × 625 = 4 × 10,000 = 40,000.\nStep 3: Multiply by 10,000: 40,000 × 10,000 = 40,00,00,000 litres.\nStep 4: Since 1 crore = 1,00,00,000 (7 zeroes), 40,00,00,000 = 40 crore litres.\nAnswer: 40,00,00,000 litres (40 crore litres).",
                'options' => [
                    ['40,00,00,000 litres (40 crore litres)', true],
                    ['4,00,00,000 litres (4 crore litres)', false],
                    ['4,00,00,00,000 litres (400 crore litres)', false],
                    ['6,40,00,000 litres (6.4 crore litres)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the weight in tonnes of global plastic waste generated in 2021 given by 52,00,00,00,000 ÷ 130.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Cancel one zero from both numbers: 52,00,00,00,000 ÷ 130 = 5,20,00,00,000 ÷ 13.\nStep 2: Divide 52 by 13: 52 ÷ 13 = 4.\nStep 3: Keep the remaining 8 zeroes: 40,00,00,000 tonnes.\nStep 4: Express in crores: 40 crore tonnes.\nAnswer: 40,00,00,000 tonnes (40 crore tonnes).",
                'options' => [
                    ['40,00,00,000 tonnes (40 crore tonnes)', true],
                    ['4,00,00,000 tonnes (4 crore tonnes)', false],
                    ['40,00,000 tonnes (40 lakh tonnes)', false],
                    ['52,00,00,000 tonnes (52 crore tonnes)', false],
                ],
            ],
            [
                'name' => '[Board S2] A calculator has only +10,000 and +100 buttons. Find the total button clicks needed for (a) 1,20,500 and (b) 70,25,700.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a) 1,20,500: 1,20,000 = 12 × 10,000 and 500 = 5 × 100.\nStep 2: Total clicks for (a) = 12 + 5 = 17 clicks.\nStep 3: For (b) 70,25,700: 70,20,000 = 702 × 10,000 and 5,700 = 57 × 100.\nStep 4: Total clicks for (b) = 702 + 57 = 759 clicks.\nAnswer: (a) 17 clicks, (b) 759 clicks.",
                'options' => [
                    ['(a) 17 clicks, (b) 759 clicks', true],
                    ['(a) 17 clicks, (b) 709 clicks', false],
                    ['(a) 125 clicks, (b) 759 clicks', false],
                    ['(a) 15 clicks, (b) 725 clicks', false],
                ],
            ],
            [
                'name' => '[Board S2] Extend the pattern: 66 × 61 = 4026, 666 × 661 = 440226. Find 6666 × 6661 and 66666 × 66661.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Observe how the digits grow:\n- 2-digit (66 × 61): one 4, then 0, then one 2, then 6 → 4026.\n- 3-digit (666 × 661): two 4s, then 0, then two 2s, then 6 → 440226.\nStep 2: For 4 digits (6666 × 6661): three 4s, 0, three 2s, 6 → 44402226.\nStep 3: For 5 digits (66666 × 66661): four 4s, 0, four 2s, 6 → 4444022226.\nAnswer: 44402226 and 4444022226.",
                'options' => [
                    ['44402226 and 4444022226', true],
                    ['4440226 and 444402226', false],
                    ['4402226 and 44402226', false],
                    ['44440226 and 4444402226', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Suppose you write 1, 2, 3, ... continuously. Which number contains the millionth (10,00,000th) digit?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: 1-digit numbers (1–9): 9 × 1 = 9 digits.\nStep 2: 2-digit numbers (10–99): 90 × 2 = 180 digits.\nStep 3: 3-digit numbers (100–999): 900 × 3 = 2,700 digits.\nStep 4: 4-digit numbers (1000–9999): 9000 × 4 = 36,000 digits.\nStep 5: 5-digit numbers (10,000–99,999): 90,000 × 5 = 4,50,000 digits.\nStep 6: Total digits up to 99,999 = 9 + 180 + 2700 + 36,000 + 4,50,000 = 4,88,889 digits.\nStep 7: Remaining digits to reach 10,00,000 = 10,00,000 − 4,88,889 = 5,11,111 digits.\nStep 8: Divide by 6 (for 6-digit numbers): 5,11,111 = 85,185 × 6 + 1, so it is the 1st digit of the (85,185 + 1)th 6-digit number: 1,00,000 + 85,185 = 1,85,185.\nAnswer: 1,85,185.",
                'options' => [
                    ['1,85,185', true],
                    ['1,85,184', false],
                    ['1,85,186', false],
                    ['1,66,667', false],
                ],
            ],
            [
                'name' => '[Board S2] Using two sets of number cards from 1–9, place cards in a 7-digit top row and a 5-digit bottom row to get the smallest possible positive difference between the two numbers. What is that difference?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: To minimise (7-digit number − 5-digit number), make the 7-digit number as small as possible and the 5-digit number as large as possible.\nStep 2: Using the smallest available cards (two 1s, two 2s, two 3s, and 4) in ascending order gives 11,22,334.\nStep 3: Using the largest available cards (two 9s, two 8s, and 7) in descending order gives 99,887.\nStep 4: Subtract: 11,22,334 − 99,887 = 10,22,447.\nAnswer: 10,22,447.",
                'options' => [
                    ['10,22,447', true],
                    ['10,22,443', false],
                    ['11,22,334', false],
                    ['10,00,000', false],
                ],
            ],
            [
                'name' => '[Board S2] You are given number cards 4000, 13000, 300, 70000, 150000, 20, and 5 (each card can be used at most once). Which valid expression equals 2,00,000?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Add the two large cards 1,50,000 and 70,000: 1,50,000 + 70,000 = 2,20,000.\nStep 2: Notice we are 20,000 above the target 2,00,000.\nStep 3: Use cards 4000 and 5 to make 20,000: 4000 × 5 = 20,000.\nStep 4: Subtract: 2,20,000 − 20,000 = 2,00,000.\nAnswer: 1,50,000 + 70,000 − (4000 × 5).",
                'options' => [
                    ['1,50,000 + 70,000 − (4000 × 5)', true],
                    ['1,50,000 + 13,000 + 4000', false],
                    ['70,000 × 5 − 1,50,000 + 4000', false],
                    ['1,50,000 + 70,000 − 13,000', false],
                ],
            ],
            [
                'name' => '[Board S2] Kunchikal waterfall in Karnataka drops from 450 m, while Somu’s 10-floor building is 40 m tall (4 m per floor). (a) How much taller is the waterfall than Somu’s building? (b) Approximately how many floors would Somu’s building need to match the waterfall?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Height of Kunchikal waterfall = 450 m; height of Somu's building = 40 m.\nStep 2: Difference in height = 450 − 40 = 410 m.\nStep 3: Each floor is 4 m tall.\nStep 4: Number of floors needed = 450 ÷ 4 = 112.5 ≈ 113 floors.\nAnswer: 410 m taller; about 113 floors.",
                'options' => [
                    ['410 m taller; about 113 floors', true],
                    ['410 m taller; about 45 floors', false],
                    ['310 m taller; about 113 floors', false],
                    ['410 m taller; about 90 floors', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study — Testing Everyday Large Numbers: (a) A single sheet of paper weighs 5 g. What is the weight in kg of 1 lakh (1,00,000) sheets? (b) If 250 babies are born every minute worldwide, how many babies are born in a day (24 hours)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For (a), total weight in grams = 1,00,000 × 5 g = 5,00,000 g.\nStep 2: Convert grams to kilograms (1 kg = 1000 g): 5,00,000 ÷ 1000 = 500 kg.\nStep 3: For (b), minutes in 1 day = 24 × 60 = 1440 minutes.\nStep 4: Babies born in 1 day = 250 × 1440 = (1000 ÷ 4) × 1440 = 1000 × 360 = 3,60,000 babies.\nAnswer: 500 kg; 3,60,000 babies.",
                'options' => [
                    ['500 kg; 3,60,000 babies', true],
                    ['50 kg; 3,60,000 babies', false],
                    ['500 kg; 10,00,000 babies', false],
                    ['5000 kg; 1,50,000 babies', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study — Counting Coins & Travelling to the Sun: (a) If you count 1 coin per second, how many coins can you count in 1 full day (24 hours)? (b) If the Earth–Sun distance is 14,70,00,000 km and you travel 1000 km/day, approximately how many years will it take?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Seconds in 1 day = 24 hours × 60 minutes × 60 seconds = 86,400 seconds.\nStep 2: At 1 coin/second, coins counted in 1 day = 86,400 coins.\nStep 3: Days needed to travel 14,70,00,000 km at 1000 km/day = 14,70,00,000 ÷ 1000 = 1,47,000 days.\nStep 4: Convert days to years: 1,47,000 ÷ 365 ≈ 402.74 ≈ 403 years.\nAnswer: 86,400 coins; ~403 years.",
                'options' => [
                    ['86,400 coins; ~403 years', true],
                    ['86,400 coins; ~40 years', false],
                    ['3,60,000 coins; ~403 years', false],
                    ['8,64,000 coins; ~274 years', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study — Albatross Ocean Crossing: Grey-headed albatrosses can fly 900–1000 km per day. One of their longest non-stop trips is about 12,000 km. Approximately how many days would this trip take?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: At the faster speed of 1000 km/day: 12,000 ÷ 1000 = 12 days.\nStep 2: At the slower speed of 900 km/day: 12,000 ÷ 900 = 13.33 days (about 14 days).\nStep 3: Thus, the trip takes approximately 12 to 14 days.\nAnswer: 12 to 14 days.",
                'options' => [
                    ['12 to 14 days', true],
                    ['6 to 7 days', false],
                    ['20 to 25 days', false],
                    ['30 to 35 days', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Large Numbers Around Us, Board Set-2',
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
