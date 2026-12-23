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

class Class5MathsChapter1WeTheTravellers1BoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Which animals are mentioned in the chapter as being used to travel across hot sandy deserts?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yaks', false],
                    ['Camels', true],
                    ['Reindeers', false],
                    ['Dolphins', false],
                ],
                'solution' => "Step 1: Camels are adapted to cross deserts.\nAnswer: Camels",
            ],
            [
                'name' => '[Board S4] Q2. What is the value of 9,000 + 1,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,100', false],
                    ['10,000 (Ten thousand)', true],
                    ['1,000', false],
                    ['90,000', false],
                ],
                'solution' => "Step 1: 9 thousands + 1 thousand = 10 thousands = 10,000.\nAnswer: 10,000 (Ten thousand)",
            ],
            [
                'name' => '[Board S4] Q3. In the Indian place value chart, each column to the left is how many times the column to its right?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 times', false],
                    ['5 times', false],
                    ['10 times', true],
                    ['100 times', false],
                ],
                'solution' => "Step 1: Ones × 10 = Tens, Tens × 10 = Hundreds, and so on.\nAnswer: 10 times",
            ],
            [
                'name' => '[Board S4] Q4. What is the number name for 11,214?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['One thousand two hundred fourteen', false],
                    ['Eleven thousand two hundred fourteen', true],
                    ['Eleven thousand two hundred forty', false],
                    ['One lakh twelve thousand fourteen', false],
                ],
                'solution' => "Step 1: 11 in the thousands period and 214 in the units period.\nAnswer: Eleven thousand two hundred fourteen",
            ],
            [
                'name' => '[Board S4] Q5. Write "Twenty-six thousand fifty" in figures.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26,500', false],
                    ['26,005', false],
                    ['26,050', true],
                    ['2,650', false],
                ],
                'solution' => "Step 1: 2 TTh, 6 Th, 0 H, 5 T, 0 O = 26,050.\nAnswer: 26,050",
            ],
            [
                'name' => '[Board S4] Q6. Which number comes next in the sequence: 456, 567, 678, 789, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['890', false],
                    ['900', true],
                    ['899', false],
                    ['911', false],
                ],
                'solution' => "Step 1: Each term increases by 111: 789 + 111 = 900.\nAnswer: 900",
            ],
            [
                'name' => '[Board S4] Q7. Which number comes next in the sequence: 73,005; 72,004; 71,003; ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70,002', true],
                    ['70,003', false],
                    ['70,001', false],
                    ['69,002', false],
                ],
                'solution' => "Step 1: Each step subtracts 1,001: 71,003 − 1,001 = 70,002.\nAnswer: 70,002",
            ],
            [
                'name' => '[Board S4] Q8. Which of these numbers is the smallest: 40,347; 40,473; 34,407; 34,740?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40,347', false],
                    ['40,473', false],
                    ['34,407', true],
                    ['34,740', false],
                ],
                'solution' => "Step 1: Compare TTh digits (3 < 4), then hundreds (4 < 7).\nAnswer: 34,407",
            ],
            [
                'name' => '[Board S4] Q9. Rounding 4,017 to the nearest ten gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,010', false],
                    ['4,020', true],
                    ['4,000', false],
                    ['4,100', false],
                ],
                'solution' => "Step 1: 4,017 is between 4,010 and 4,020, closer to 4,020 (3 jumps vs 7 jumps).\nAnswer: 4,020",
            ],
            [
                'name' => '[Board S4] Q10. Which vehicle is designed to travel underwater?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Spacecraft', false],
                    ['Submarine', true],
                    ['Aeroplane', false],
                    ['Tempo', false],
                ],
                'solution' => "Step 1: A submarine travels beneath the surface of water.\nAnswer: Submarine",
            ],
            [
                'name' => '[Board S4] Q11. A cyclist rides at 15 km/hr for 4 hours. How much distance does the cyclist cover?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 km', false],
                    ['60 km', true],
                    ['19 km', false],
                    ['30 km', false],
                ],
                'solution' => "Step 1: Distance = 15 × 4 = 60 km.\nAnswer: 60 km",
            ],
            [
                'name' => '[Board S4] Q12. If 900 students travel by tempo (10 people per tempo), how many tempos are needed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', false],
                    ['45', false],
                    ['90', true],
                    ['100', false],
                ],
                'solution' => "Step 1: 900 ÷ 10 = 90 tempos.\nAnswer: 90",
            ],
            [
                'name' => '[Board S4] Q13. In the 2-pile pebble game with 7 pebbles in each pile, who has a guaranteed winning strategy?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['First player', false],
                    ['Second player (by mirroring the first player’s move)', true],
                    ['Always ends in a draw', false],
                    ['Neither player', false],
                ],
                'solution' => "Step 1: Equal piles allow the second player to copy every move on the other pile and take the last pebble.\nAnswer: Second player (by mirroring the first player’s move)",
            ],
            [
                'name' => '[Board S4] Q14. In expanded form, 23,004 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20,000 + 3,000 + 40', false],
                    ['20,000 + 3,000 + 4', true],
                    ['2,000 + 300 + 4', false],
                    ['20,000 + 300 + 4', false],
                ],
                'solution' => "Step 1: 2 TTh + 3 Th + 4 O = 20,000 + 3,000 + 4.\nAnswer: 20,000 + 3,000 + 4",
            ],
            [
                'name' => '[Board S4] Q15. How many ₹10 notes can be obtained from ₹7,934 (using only ₹10 notes)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['79', false],
                    ['793', true],
                    ['7,934', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 7,930 ÷ 10 = 793 notes (with ₹4 left over).\nAnswer: 793",
            ],
            [
                'name' => '[Board S4] Q16. By swapping one pair of digits in 48,247, what is the largest 5-digit number you can form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['84,247', true],
                    ['84,742', false],
                    ['78,442', false],
                    ['48,742', false],
                ],
                'solution' => "Step 1: Swap the first digit 4 (ten-thousands) with the largest digit 8 (thousands) to get 84,247.\nAnswer: 84,247",
            ],
            [
                'name' => '[Board S4] Q17. How many multiples of 1,000 lie strictly between 42,750 and 53,500?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', false],
                    ['11', true],
                    ['12', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 43,000; 44,000; ...; 53,000 → 53 − 43 + 1 = 11 numbers.\nAnswer: 11",
            ],
            [
                'name' => '[Board S4] Q18. In the King’s Horses puzzle (4 sides of 5 horses each), if 18 horses are kept in total, how many horses stand in the corners?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', false],
                    ['1', false],
                    ['2', true],
                    ['4', false],
                ],
                'solution' => "Step 1: 4 × 5 = 20; 20 − 18 = 2 corner horses counted twice.\nAnswer: 2",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 6,999 rounds to 7,000 for both the nearest hundred and the nearest thousand.\nReason (R): 6,999 is just 1 away from 7,000, which is a multiple of both 100 and 1,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 6,999 is 1 unit below 7,000, so nearest hundred is 7,000 and nearest thousand is 7,000.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): Commas are placed in large numbers like 45,867 to make them easier to read.\nReason (R): A comma separates the thousands period from the hundreds, tens, and ones.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Grouping the last 3 digits with a comma highlights the thousands period.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the number names for: (a) 13,579; and (b) 90,009.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Thirteen thousand five hundred seventy-nine; (b) Ninety thousand nine', true],
                    ['(a) Thirteen thousand five hundred ninety-seven; (b) Nine thousand nine', false],
                    ['(a) One thousand three hundred seventy-nine; (b) Ninety thousand ninety', false],
                    ['(a) Thirteen thousand fifty-nine; (b) Ninety thousand nine', false],
                ],
                'solution' => "Step 1: 13,579 = Thirteen thousand five hundred seventy-nine.\nStep 2: 90,009 = Ninety thousand nine.\nAnswer: (a) Thirteen thousand five hundred seventy-nine; (b) Ninety thousand nine",
            ],
            [
                'name' => '[Board S4] Q22. Complete the next two terms of the sequence: 5,501; 6,401; 7,301; ___; ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8,201 and 9,101', true],
                    ['8,301 and 9,301', false],
                    ['8,201 and 9,201', false],
                    ['7,401 and 7,501', false],
                ],
                'solution' => "Step 1: Rule is +900. 7,301 + 900 = 8,201; 8,201 + 900 = 9,101.\nAnswer: 8,201 and 9,101",
            ],
            [
                'name' => '[Board S4] Q23. Round 5,789 to: (a) the nearest ten; and (b) the nearest thousand.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5,790; (b) 6,000', true],
                    ['(a) 5,780; (b) 5,000', false],
                    ['(a) 5,790; (b) 5,000', false],
                    ['(a) 5,800; (b) 6,000', false],
                ],
                'solution' => "Step 1: 5,789 is 1 away from 5,790 and 211 away from 6,000.\nAnswer: (a) 5,790; (b) 6,000",
            ],
            [
                'name' => '[Board S4] Q24. A book has 200 pages and each page has 50 words. How many words are in the book?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10,000 words', true],
                    ['1,000 words', false],
                    ['2,500 words', false],
                    ['250 words', false],
                ],
                'solution' => "Step 1: 200 × 50 = 10,000 words.\nAnswer: 10,000 words",
            ],
            [
                'name' => '[Board S4] Q25. Write 70,405 in expanded form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['70,000 + 400 + 5', true],
                    ['7,000 + 400 + 5', false],
                    ['70,000 + 40 + 5', false],
                    ['70,000 + 4,000 + 5', false],
                ],
                'solution' => "Step 1: 7 TTh + 0 Th + 4 H + 0 T + 5 O = 70,000 + 400 + 5.\nAnswer: 70,000 + 400 + 5",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Compare Ravi’s car odometer reading (56,987 km) and Sheetal’s car reading (67,543 km). Whose car has travelled more, and by how much?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sheetal’s car by 10,556 km', true],
                    ['Ravi’s car by 10,556 km', false],
                    ['Sheetal’s car by 11,556 km', false],
                    ['Sheetal’s car by 10,446 km', false],
                ],
                'solution' => "Step 1: 67,543 − 56,987 = 10,556 km.\nAnswer: Sheetal’s car by 10,556 km",
            ],
            [
                'name' => '[Board S4] Q27. Swap digits of 10,593 to make: (a) a number between 11,000 and 15,000; and (b) a number greater than 35,000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 13,590 (swap 0 and 3); (b) 90,513 or 50,193 (swap 1 with 9 or 5)', true],
                    ['(a) 10,395; (b) 30,591', false],
                    ['(a) 19,503; (b) 15,093', false],
                    ['(a) 15,930; (b) 13,590', false],
                ],
                'solution' => "Step 1: Swapping 0 and 3 gives 13,590 (between 11,000 and 15,000).\nStep 2: Swapping 1 and 9 gives 90,513 (> 35,000).\nAnswer: (a) 13,590 (swap 0 and 3); (b) 90,513 or 50,193 (swap 1 with 9 or 5)",
            ],
            [
                'name' => '[Board S4] Q28. Find how many vehicles are needed to carry 900 students if using: (a) Bicycles (2 per bicycle); (b) Big cars (6 per car); and (c) Minibuses (25 per minibus).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 450 bicycles; (b) 150 big cars; (c) 36 minibuses', true],
                    ['(a) 300 bicycles; (b) 225 big cars; (c) 45 minibuses', false],
                    ['(a) 450 bicycles; (b) 90 big cars; (c) 30 minibuses', false],
                    ['(a) 225 bicycles; (b) 150 big cars; (c) 36 minibuses', false],
                ],
                'solution' => "Step 1: 900 ÷ 2 = 450; 900 ÷ 6 = 150; 900 ÷ 25 = 36.\nAnswer: (a) 450 bicycles; (b) 150 big cars; (c) 36 minibuses",
            ],
            [
                'name' => '[Board S4] Q29. Solve the regrouping blanks: (a) 5,621 = 4Th + ___H + 2T + ___O; (b) 37,608 = ___TTh + 17Th + ___H + 8O.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 16, 1; (b) 2, 6', true],
                    ['(a) 6, 1; (b) 3, 6', false],
                    ['(a) 16, 21; (b) 2, 60', false],
                    ['(a) 15, 1; (b) 2, 16', false],
                ],
                'solution' => "Step 1: 4,000 + 1,600 + 20 + 1 = 5,621.\nStep 2: 20,000 + 17,000 + 600 + 8 = 37,608.\nAnswer: (a) 16, 1; (b) 2, 6",
            ],
            [
                'name' => '[Board S4] Q30. Explain the minimum number of trips (7) needed in the River Crossing Puzzle (wolf, goat, cabbage) and why the goat must go first.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Goat goes first so wolf and cabbage are left together safely; 7 trips total', true],
                    ['Wolf goes first; 5 trips total', false],
                    ['Cabbage goes first; 3 trips total', false],
                    ['All three cross in 1 trip', false],
                ],
                'solution' => "Step 1: Leaving wolf+cabbage is safe; leaving wolf+goat or goat+cabbage is not.\nStep 2: Crossings: 1.Goat→, 2.←Empty, 3.Wolf→, 4.←Goat, 5.Cabbage→, 6.←Empty, 7.Goat→.\nAnswer: Goat goes first so wolf and cabbage are left together safely; 7 trips total",
            ],
            [
                'name' => '[Board S4] Q31. From ₹65,342, find how many notes/coins can be made if paid only in: (a) ₹10 notes; (b) ₹100 notes; and (c) ₹500 notes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 6,534; (b) 653; (c) 130', true],
                    ['(a) 653; (b) 65; (c) 13', false],
                    ['(a) 6,534; (b) 653; (c) 131', false],
                    ['(a) 6,500; (b) 650; (c) 130', false],
                ],
                'solution' => "Step 1: 65,340 ÷ 10 = 6,534; 65,300 ÷ 100 = 653; 65,000 ÷ 500 = 130.\nAnswer: (a) 6,534; (b) 653; (c) 130",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Round each number to (i) nearest ten, (ii) nearest hundred, and (iii) nearest thousand: (a) 2,346; and (b) 8,203.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2,350 / 2,300 / 2,000; (b) 8,200 / 8,200 / 8,000', true],
                    ['(a) 2,340 / 2,300 / 2,000; (b) 8,200 / 8,200 / 9,000', false],
                    ['(a) 2,350 / 2,400 / 3,000; (b) 8,210 / 8,200 / 8,000', false],
                    ['(a) 2,350 / 2,300 / 3,000; (b) 8,200 / 8,300 / 8,000', false],
                ],
                'solution' => "Step 1: 2,346 → 2,350 (ten), 2,300 (hundred), 2,000 (thousand).\nStep 2: 8,203 → 8,200 (ten), 8,200 (hundred), 8,000 (thousand).\nAnswer: (a) 2,350 / 2,300 / 2,000; (b) 8,200 / 8,200 / 8,000",
            ],
            [
                'name' => '[Board S4] Q33. Arrange the following 8 numbers in ascending order: 40,473; 18,926; 74,430; 34,740; 47,340; 73,404; 34,407; 40,347.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['18,926 < 34,407 < 34,740 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430', true],
                    ['18,926 < 34,740 < 34,407 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430', false],
                    ['18,926 < 34,407 < 34,740 < 40,473 < 40,347 < 47,340 < 73,404 < 74,430', false],
                    ['74,430 > 73,404 > 47,340 > 40,473 > 40,347 > 34,740 > 34,407 > 18,926', false],
                ],
                'solution' => "Step 1: Compare TTh, then Th, then H, T, O.\nAnswer: 18,926 < 34,407 < 34,740 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430",
            ],
            [
                'name' => '[Board S4] Q34. Complete the sequences: (a) 1,050; 2,100; 3,150; ___; ___; (b) 10,992; 10,993; ___; ... ; 10,999; ___; (c) 82,350; 83,350; ___.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4,200; 5,250; (b) 10,994 ... 11,000; (c) 84,350', true],
                    ['(a) 4,150; 5,150; (b) 10,994 ... 11,999; (c) 84,350', false],
                    ['(a) 4,200; 5,250; (b) 10,995 ... 11,000; (c) 83,450', false],
                    ['(a) 4,000; 5,000; (b) 10,994 ... 10,100; (c) 84,350', false],
                ],
                'solution' => "Step 1: (a) +1,050; (b) +1; (c) +1,000.\nAnswer: (a) 4,200; 5,250; (b) 10,994 ... 11,000; (c) 84,350",
            ],
            [
                'name' => '[Board S4] Q35. Explain how the King’s Horses puzzle works when 19 horses or 18 horses satisfy 5 horses along each of the 4 sides of a square stable.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['4 sides × 5 = 20; horses in corners are counted twice, so 19 horses has 1 corner horse and 18 horses has 2 corner horses', true],
                    ['Horses are hidden underground so only 18 are visible', false],
                    ['Each side actually has 4 horses', false],
                    ['Corner horses are not counted on either side', false],
                ],
                'solution' => "Step 1: Total side-counts = 4 × 5 = 20.\nStep 2: Total horses = 20 − (number of corner horses).\nAnswer: 4 sides × 5 = 20; horses in corners are counted twice, so 19 horses has 1 corner horse and 18 horses has 2 corner horses",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Transport Speeds (Page 9):\nA spacecraft travels at a minimum of 28,000 km/hr, an aircraft at 750–920 km/hr, and a train at 40–160 km/hr.\n(i) Which of these three is the fastest?\n(ii) Which transport is slowest among the three?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Spacecraft; (ii) Train', true],
                    ['(i) Aircraft; (ii) Spacecraft', false],
                    ['(i) Spacecraft; (ii) Aircraft', false],
                    ['(i) Train; (ii) Aircraft', false],
                ],
                'solution' => "Step 1: 28,000 > 920 > 160.\nAnswer: (i) Spacecraft; (ii) Train",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Electric Bikes & Town Populations (Pages 13–14):\nSix electric bikes cost ₹90,000; ₹39,999; ₹94,983; ₹49,900; ₹93,743; ₹89,999.\n(i) Which price is the lowest?\n(ii) Which price is the highest?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹39,999; (ii) ₹94,983', true],
                    ['(i) ₹49,900; (ii) ₹93,743', false],
                    ['(i) ₹39,999; (ii) ₹90,000', false],
                    ['(i) ₹89,999; (ii) ₹94,983', false],
                ],
                'solution' => "Step 1: Compare TTh digits: 39,999 is lowest; 94,983 is highest.\nAnswer: (i) ₹39,999; (ii) ₹94,983",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Mira’s Subtraction Game (Pages 12–13):\nMira starts with digits 4 and 8, forms 84 − 48 = 36, then 63 − 36 = 27, then 72 − 27 = 45, then 54 − 45 = 9.\n(i) Why are all differences (36, 27, 45, 9) multiples of 9?\n(ii) How many subtraction steps did (4, 8) take to reach 9?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) (10a+b)−(10b+a) = 9(a−b); (ii) 4 steps', true],
                    ['(i) Because 4+8=12; (ii) 2 steps', false],
                    ['(i) All 2-digit numbers are multiples of 9; (ii) 5 steps', false],
                    ['(i) (10a+b)−(10b+a) = 10(a−b); (ii) 3 steps', false],
                ],
                'solution' => "Step 1: Difference of reversed 2-digit numbers is 9|a−b|.\nStep 2: 36 → 27 → 45 → 9 is 4 steps.\nAnswer: (i) (10a+b)−(10b+a) = 9(a−b); (ii) 4 steps",
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'We the Travellers — I, Board Set-4',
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
