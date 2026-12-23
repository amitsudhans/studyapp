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

class Class5MathsChapter1WeTheTravellers1BoardSet5Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);
        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: We the Travellers — I', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S5] Q1. Which was one of the first means of transport humans used for long-distance travel?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Aeroplanes', false],
                    ['Boats', true],
                    ['Trains', false],
                    ['Spacecraft', false],
                ],
                'solution' => "Step 1: The chapter notes boats were among the earliest long-distance transports.\nAnswer: Boats",
            ],
            [
                'name' => '[Board S5] Q2. In the place value chart, what does TTh stand for?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Two Thousands', false],
                    ['Ten Thousands', true],
                    ['Ten Hundreds', false],
                    ['Ten Lakhs', false],
                ],
                'solution' => "Step 1: TTh represents the Ten Thousands place.\nAnswer: Ten Thousands",
            ],
            [
                'name' => '[Board S5] Q3. Write the number for 4 TTh, 5 Th, 0 H, 4 T, 5 O.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45,450', false],
                    ['45,045', true],
                    ['4,545', false],
                    ['40,545', false],
                ],
                'solution' => "Step 1: 40,000 + 5,000 + 40 + 5 = 45,045.\nAnswer: 45,045",
            ],
            [
                'name' => '[Board S5] Q4. What is the number name for 81,200?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Eighty-one thousand twenty', false],
                    ['Eighty-one thousand two hundred', true],
                    ['Eight thousand one hundred twenty', false],
                    ['Eighty-one thousand two', false],
                ],
                'solution' => "Step 1: 81 in thousands and 200 in units.\nAnswer: Eighty-one thousand two hundred",
            ],
            [
                'name' => '[Board S5] Q5. Which number is "Fifty thousand five"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50,050', false],
                    ['50,500', false],
                    ['50,005', true],
                    ['5,005', false],
                ],
                'solution' => "Step 1: 5 TTh, 0 Th, 0 H, 0 T, 5 O = 50,005.\nAnswer: 50,005",
            ],
            [
                'name' => '[Board S5] Q6. Find the next number in: 10,105; 10,125; 10,145; ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,155', false],
                    ['10,165', true],
                    ['10,245', false],
                    ['10,175', false],
                ],
                'solution' => "Step 1: Add 20 each time: 10,145 + 20 = 10,165.\nAnswer: 10,165",
            ],
            [
                'name' => '[Board S5] Q7. Which number is greater: 49,014 or 9,990?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,990', false],
                    ['49,014', true],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: A 5-digit number (4 TTh) is greater than a 4-digit number (0 TTh).\nAnswer: 49,014",
            ],
            [
                'name' => '[Board S5] Q8. Rounding 3,176 to the nearest hundred gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,100', false],
                    ['3,200', true],
                    ['3,000', false],
                    ['3,180', false],
                ],
                'solution' => "Step 1: 3,176 is 24 away from 3,200 and 76 away from 3,100.\nAnswer: 3,200",
            ],
            [
                'name' => '[Board S5] Q9. Which of the following rounds to 7,000 for BOTH nearest hundred and nearest thousand?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,126', false],
                    ['7,835', false],
                    ['7,030', true],
                    ['6,540', false],
                ],
                'solution' => "Step 1: 7,030 rounds to 7,000 (hundreds) and 7,000 (thousands).\nAnswer: 7,030",
            ],
            [
                'name' => '[Board S5] Q10. How many metres are there in 1 kilometre?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 m', false],
                    ['1,000 m', true],
                    ['10,000 m', false],
                    ['500 m', false],
                ],
                'solution' => "Step 1: 1 km = 1,000 m.\nAnswer: 1,000 m",
            ],
            [
                'name' => '[Board S5] Q11. What is the typical cruising speed range of an aircraft mentioned in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40–160 km/hr', false],
                    ['750–920 km/hr', true],
                    ['28,000 km/hr', false],
                    ['15 km/hr', false],
                ],
                'solution' => "Step 1: Aircraft travel at about 750–920 km/hr.\nAnswer: 750–920 km/hr",
            ],
            [
                'name' => '[Board S5] Q12. If 900 students travel by boats (20 people per boat), how many boats are required?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', false],
                    ['45', true],
                    ['90', false],
                    ['150', false],
                ],
                'solution' => "Step 1: 900 ÷ 20 = 45 boats.\nAnswer: 45",
            ],
            [
                'name' => '[Board S5] Q13. In expanded form, 10,304 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 + 300 + 4', true],
                    ['1,000 + 300 + 4', false],
                    ['10,000 + 3,000 + 4', false],
                    ['10,000 + 30 + 4', false],
                ],
                'solution' => "Step 1: 1 TTh + 3 H + 4 O = 10,000 + 300 + 4.\nAnswer: 10,000 + 300 + 4",
            ],
            [
                'name' => '[Board S5] Q14. Regrouping: 68 = ___ Tens + 18 Ones. Find the missing number.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['5', true],
                    ['4', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 50 + 18 = 68, so 5 Tens.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q15. How many ₹1,000 notes/units are contained in ₹65,342?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['65', true],
                    ['653', false],
                    ['6,534', false],
                ],
                'solution' => "Step 1: 65,000 ÷ 1,000 = 65.\nAnswer: 65",
            ],
            [
                'name' => '[Board S5] Q16. In Mira’s 2-digit subtraction puzzle, which difference is obtained when the two digits differ by 3 (e.g., 4 and 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', false],
                    ['27', true],
                    ['36', false],
                    ['45', false],
                ],
                'solution' => "Step 1: 41 − 14 = 27 = 9 × 3.\nAnswer: 27",
            ],
            [
                'name' => '[Board S5] Q17. Which of these town populations is the largest: 65,232; 66,540; 56,380; 53,231?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['65,232', false],
                    ['66,540', true],
                    ['56,380', false],
                    ['53,231', false],
                ],
                'solution' => "Step 1: 66,540 > 65,232 > 56,380 > 53,231.\nAnswer: 66,540",
            ],
            [
                'name' => '[Board S5] Q18. In the King’s Horses puzzle (4 sides of 5 horses each), if 19 horses are kept in total, how many horses are in the corners?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['4', false],
                    ['0', false],
                ],
                'solution' => "Step 1: 4 × 5 = 20; 20 − 19 = 1 horse in a corner.\nAnswer: 1",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Swapping 1 and 7 in 1,478 makes the number greater than 5,500.\nReason (R): Swapping 1 and 7 gives 7,418, and 7,418 > 5,500.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 7,418 is greater than 5,500.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): In the 2-pile pebble game with 7 pebbles each, the first player can never guarantee a win against optimal play.\nReason (R): Whatever the first player takes from one pile, the second player can take the exact same count from the other pile.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Mirroring leaves equal piles after every second-player turn until 0–0.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the figures for: (a) Thirty-six thousand one; and (b) Twenty-three thousand two hundred thirty.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 36,001; (b) 23,230', true],
                    ['(a) 36,010; (b) 23,203', false],
                    ['(a) 3,601; (b) 23,230', false],
                    ['(a) 36,001; (b) 23,023', false],
                ],
                'solution' => "Step 1: 36,001 and 23,230.\nAnswer: (a) 36,001; (b) 23,230",
            ],
            [
                'name' => '[Board S5] Q22. Complete the next two numbers: 10,794; 10,796; 10,798; ___; ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10,800 and 10,802', true],
                    ['10,799 and 10,800', false],
                    ['10,800 and 10,900', false],
                    ['10,802 and 10,804', false],
                ],
                'solution' => "Step 1: Add 2 each step: 10,798 + 2 = 10,800; 10,800 + 2 = 10,802.\nAnswer: 10,800 and 10,802",
            ],
            [
                'name' => '[Board S5] Q23. Round 2,346 to the nearest ten and state how many jumps it is from 2,346.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2,350 (4 jumps)', true],
                    ['2,340 (6 jumps)', false],
                    ['2,300 (46 jumps)', false],
                    ['2,000 (346 jumps)', false],
                ],
                'solution' => "Step 1: 2,350 − 2,346 = 4 jumps (closer than 6 jumps to 2,340).\nAnswer: 2,350 (4 jumps)",
            ],
            [
                'name' => '[Board S5] Q24. Name two animals used for transport in hilly or snowy regions as mentioned in the chapter.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yaks and reindeers (or dogs)', true],
                    ['Camels and elephants', false],
                    ['Horses and camels', false],
                    ['Fish and turtles', false],
                ],
                'solution' => "Step 1: Yaks, dogs, and reindeers are used in snowy/hilly regions.\nAnswer: Yaks and reindeers (or dogs)",
            ],
            [
                'name' => '[Board S5] Q25. Write 9,980 in expanded form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9,000 + 900 + 80', true],
                    ['9,000 + 900 + 8', false],
                    ['90,000 + 900 + 80', false],
                    ['900 + 90 + 8', false],
                ],
                'solution' => "Step 1: 9 Th + 9 H + 8 T + 0 O = 9,000 + 900 + 80.\nAnswer: 9,000 + 900 + 80",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Write the numbers for: (a) 1 TTh, 0 Th, 4 H, 5 T, 8 O; (b) 5 TTh, 6 Th, 4 H, 9 T, 1 O; (c) 3 TTh, 9 Th, 5 H, 9 T, 3 O.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10,458; (b) 56,491; (c) 39,593', true],
                    ['(a) 1,458; (b) 56,491; (c) 39,539', false],
                    ['(a) 10,458; (b) 54,691; (c) 39,593', false],
                    ['(a) 10,485; (b) 56,419; (c) 39,593', false],
                ],
                'solution' => "Step 1: Place digits directly into TTh, Th, H, T, O.\nAnswer: (a) 10,458; (b) 56,491; (c) 39,593",
            ],
            [
                'name' => '[Board S5] Q27. Swap ONE pair of digits in 48,247 to get: (a) the smallest possible number; and (b) the largest possible number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 28,447 (swap 4 and 2); (b) 84,247 (swap 4 and 8)', true],
                    ['(a) 24,478; (b) 87,442', false],
                    ['(a) 42,847; (b) 78,244', false],
                    ['(a) 28,474; (b) 84,742', false],
                ],
                'solution' => "Step 1: Swap first digit 4 with smallest digit 2 → 28,447.\nStep 2: Swap first digit 4 with largest digit 8 → 84,247.\nAnswer: (a) 28,447 (swap 4 and 2); (b) 84,247 (swap 4 and 8)",
            ],
            [
                'name' => '[Board S5] Q28. A school trip has 461 girls and 439 boys. Find the total students and the number of cars needed (4 per car).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['900 students; 225 cars', true],
                    ['890 students; 220 cars', false],
                    ['900 students; 300 cars', false],
                    ['900 students; 150 cars', false],
                ],
                'solution' => "Step 1: 461 + 439 = 900 students.\nStep 2: 900 ÷ 4 = 225 cars.\nAnswer: 900 students; 225 cars",
            ],
            [
                'name' => '[Board S5] Q29. Solve the regrouping blanks: (a) 607 = 4H + ___O; (b) 7,069 = ___Th + 20H + ___O.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 207; (b) 5, 69', true],
                    ['(a) 7; (b) 7, 69', false],
                    ['(a) 207; (b) 6, 69', false],
                    ['(a) 27; (b) 5, 609', false],
                ],
                'solution' => "Step 1: 400 + 207 = 607.\nStep 2: 5,000 + 2,000 + 69 = 7,069.\nAnswer: (a) 207; (b) 5, 69",
            ],
            [
                'name' => '[Board S5] Q30. List all multiples of 1,000 that lie between 42,750 and 53,500.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['43,000; 44,000; 45,000; 46,000; 47,000; 48,000; 49,000; 50,000; 51,000; 52,000; 53,000 (11 numbers)', true],
                    ['42,000 to 53,000 (12 numbers)', false],
                    ['43,000 to 54,000 (12 numbers)', false],
                    ['43,000 to 52,000 (10 numbers)', false],
                ],
                'solution' => "Step 1: Start at 43,000 and end at 53,000 → 11 multiples of 1,000.\nAnswer: 43,000; 44,000; 45,000; 46,000; 47,000; 48,000; 49,000; 50,000; 51,000; 52,000; 53,000 (11 numbers)",
            ],
            [
                'name' => '[Board S5] Q31. From ₹7,934, find how many notes/coins can be made if paid only in: (a) ₹10 notes; (b) ₹100 notes; and (c) ₹500 notes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 793; (b) 79; (c) 15', true],
                    ['(a) 79; (b) 7; (c) 15', false],
                    ['(a) 793; (b) 79; (c) 16', false],
                    ['(a) 793; (b) 790; (c) 15', false],
                ],
                'solution' => "Step 1: 7,930 ÷ 10 = 793; 7,900 ÷ 100 = 79; 7,500 ÷ 500 = 15.\nAnswer: (a) 793; (b) 79; (c) 15",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Round each of these numbers to (i) nearest ten, (ii) nearest hundred, and (iii) nearest thousand: (a) 3,176; and (b) 4,017.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 3,180 / 3,200 / 3,000; (b) 4,020 / 4,000 / 4,000', true],
                    ['(a) 3,170 / 3,100 / 3,000; (b) 4,010 / 4,000 / 4,000', false],
                    ['(a) 3,180 / 3,200 / 4,000; (b) 4,020 / 4,100 / 4,000', false],
                    ['(a) 3,180 / 3,100 / 3,000; (b) 4,020 / 4,000 / 5,000', false],
                ],
                'solution' => "Step 1: 3,176 → 3,180 / 3,200 / 3,000.\nStep 2: 4,017 → 4,020 / 4,000 / 4,000.\nAnswer: (a) 3,180 / 3,200 / 3,000; (b) 4,020 / 4,000 / 4,000",
            ],
            [
                'name' => '[Board S5] Q33. Arrange the six town populations in descending order: 53,231; 65,232; 45,858; 56,380; 66,540; 51,336.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858', true],
                    ['65,232 > 66,540 > 56,380 > 53,231 > 51,336 > 45,858', false],
                    ['66,540 > 65,232 > 53,231 > 56,380 > 51,336 > 45,858', false],
                    ['45,858 < 51,336 < 53,231 < 56,380 < 65,232 < 66,540', false],
                ],
                'solution' => "Step 1: Compare TTh, then Th, then H, T, O from largest to smallest.\nAnswer: 66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858",
            ],
            [
                'name' => '[Board S5] Q34. Complete the missing terms in all three sequences: (a) 1,380; ... ; (b) 456; 567; 678; 789; ___; ___; (c) 73,005; 72,004; 71,003; ___.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(b) 900; 1,011; (c) 70,002 (with rules +111 and −1,001)', true],
                    ['(b) 890; 990; (c) 70,004', false],
                    ['(b) 900; 1,001; (c) 70,001', false],
                    ['(b) 899; 1,010; (c) 70,002', false],
                ],
                'solution' => "Step 1: +111 gives 900, 1,011; −1,001 gives 70,002.\nAnswer: (b) 900; 1,011; (c) 70,002 (with rules +111 and −1,001)",
            ],
            [
                'name' => '[Board S5] Q35. Write the expanded form of ALL five numbers: 8,062; 9,980; 10,304; 23,004; and 70,405.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['8000+60+2; 9000+900+80; 10000+300+4; 20000+3000+4; 70000+400+5', true],
                    ['8000+600+2; 9000+900+80; 10000+30+4; 20000+3000+4; 70000+400+5', false],
                    ['800+60+2; 9000+90+80; 10000+300+4; 2000+300+4; 70000+40+5', false],
                    ['8000+60+2; 9000+900+8; 10000+300+40; 20000+300+4; 70000+400+5', false],
                ],
                'solution' => "Step 1: Expand each digit by its place value (TTh, Th, H, T, O).\nAnswer: 8000+60+2; 9000+900+80; 10000+300+4; 20000+3000+4; 70000+400+5",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — School Excursion Fleet (Page 10):\n461 girls and 439 boys are divided equally into transport vehicles.\n(i) How many big cars (6 people each) are needed?\n(ii) How many tempos (10 people each) are needed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 150 big cars; (ii) 90 tempos', true],
                    ['(i) 225 big cars; (ii) 45 tempos', false],
                    ['(i) 150 big cars; (ii) 36 tempos', false],
                    ['(i) 300 big cars; (ii) 90 tempos', false],
                ],
                'solution' => "Step 1: Total = 900.\nStep 2: 900 ÷ 6 = 150 big cars; 900 ÷ 10 = 90 tempos.\nAnswer: (i) 150 big cars; (ii) 90 tempos",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Pebble Game Strategy (Page 11):\nTwo players play with 2 piles of 7 pebbles each, taking any number of pebbles from ONE pile per turn.\n(i) Why can the second player always win?\n(ii) What happens if the first player takes 4 pebbles from Pile A?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) By mirroring every move on the other pile; (ii) Second player takes 4 pebbles from Pile B', true],
                    ['(i) First player always wins; (ii) Second player takes 1 pebble from Pile A', false],
                    ['(i) Both piles must be emptied at once; (ii) Second player loses', false],
                    ['(i) Only 1 pebble can be taken; (ii) Second player takes 3 from Pile A', false],
                ],
                'solution' => "Step 1: Mirroring maintains equal piles after every second-player move.\nAnswer: (i) By mirroring every move on the other pile; (ii) Second player takes 4 pebbles from Pile B",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Rounding & Estimation (Pages 7–9):\nA highway sign shows 7,126 m to a campsite and 7,835 m to a viewpoint.\n(i) Round 7,126 to the nearest hundred and nearest thousand.\n(ii) Round 7,835 to the nearest hundred and nearest thousand.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 7,100 and 7,000; (ii) 7,800 and 8,000', true],
                    ['(i) 7,200 and 7,000; (ii) 7,900 and 8,000', false],
                    ['(i) 7,100 and 8,000; (ii) 7,800 and 7,000', false],
                    ['(i) 7,000 and 7,000; (ii) 7,800 and 8,000', false],
                ],
                'solution' => "Step 1: 7,126 → 7,100 (hundreds) and 7,000 (thousands).\nStep 2: 7,835 → 7,800 (hundreds) and 8,000 (thousands).\nAnswer: (i) 7,100 and 7,000; (ii) 7,800 and 8,000",
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'We the Travellers — I, Board Set-5',
            $questions
        );
    }

    private function seedExam(
        User $admin,
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        string $examName,
        array $questions
    ): void {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questions): void {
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

            foreach ($questions as $qData) {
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
