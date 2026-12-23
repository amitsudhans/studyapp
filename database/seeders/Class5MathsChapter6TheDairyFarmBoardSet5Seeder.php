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

class Class5MathsChapter6TheDairyFarmBoardSet5Seeder extends Seeder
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
            ['name' => 'Chapter 6: The Dairy Farm', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. If 12 × 9 = 108, then 9 × 12 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['98', false],
                    ['108', true],
                    ['118', false],
                    ['120', false],
                ],
                'solution' => "Step 1: Order of factors does not change the product: 9 × 12 = 108.\nAnswer: 108",
            ],
            [
                'name' => '[Board S5] Q2. Find: 700 × 4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['280', false],
                    ['2,800', true],
                    ['28,000', false],
                    ['704', false],
                ],
                'solution' => "Step 1: 7 × 4 = 28, followed by two zeros = 2,800.\nAnswer: 2,800",
            ],
            [
                'name' => '[Board S5] Q3. Find: 10 × 63.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['63', false],
                    ['630', true],
                    ['6,300', false],
                    ['73', false],
                ],
                'solution' => "Step 1: Multiplying by 10 shifts digits left by one place = 630.\nAnswer: 630",
            ],
            [
                'name' => '[Board S5] Q4. Find: 40 × 12.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48', false],
                    ['480', true],
                    ['4,800', false],
                    ['520', false],
                ],
                'solution' => "Step 1: 4 × 12 = 48, followed by one zero = 480.\nAnswer: 480",
            ],
            [
                'name' => '[Board S5] Q5. Using doubling and halving, 25 × 12 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 × 6 = 300', true],
                    ['50 × 12 = 600', false],
                    ['25 × 6 = 150', false],
                    ['100 × 6 = 600', false],
                ],
                'solution' => "Step 1: Double 25 → 50, halve 12 → 6: 50 × 6 = 300.\nAnswer: 50 × 6 = 300",
            ],
            [
                'name' => '[Board S5] Q6. Find: 12 × 45.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['450', false],
                    ['540', true],
                    ['640', false],
                    ['480', false],
                ],
                'solution' => "Step 1: 12 × 45 = 6 × 90 = 540.\nAnswer: 540",
            ],
            [
                'name' => '[Board S5] Q7. Find: 7 × 52 using the nearest multiple strategy.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 × 50 + 14 = 364', true],
                    ['7 × 50 − 14 = 336', false],
                    ['7 × 50 + 2 = 352', false],
                    ['7 × 60 − 7 = 413', false],
                ],
                'solution' => "Step 1: 7 × (50 + 2) = 350 + 14 = 364.\nAnswer: 7 × 50 + 14 = 364",
            ],
            [
                'name' => '[Board S5] Q8. Find: 12 × 28.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['326', false],
                    ['336', true],
                    ['346', false],
                    ['360', false],
                ],
                'solution' => "Step 1: 12 × 30 − 24 = 360 − 24 = 336.\nAnswer: 336",
            ],
            [
                'name' => '[Board S5] Q9. Find: 8 × 25.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', false],
                    ['200', true],
                    ['250', false],
                    ['400', false],
                ],
                'solution' => "Step 1: 8 × 25 = 4 × 50 = 200.\nAnswer: 200",
            ],
            [
                'name' => '[Board S5] Q10. Find: 324 × 18.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5,732', false],
                    ['5,832', true],
                    ['5,932', false],
                    ['5,822', false],
                ],
                'solution' => "Step 1: 324 × 18 = 5,832.\nAnswer: 5,832",
            ],
            [
                'name' => '[Board S5] Q11. Find: 584 × 23.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13,332', false],
                    ['13,432', true],
                    ['13,532', false],
                    ['12,432', false],
                ],
                'solution' => "Step 1: 584 × 23 = 13,432.\nAnswer: 13,432",
            ],
            [
                'name' => '[Board S5] Q12. Find: 143 × 208.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28,744', false],
                    ['29,744', true],
                    ['29,644', false],
                    ['30,744', false],
                ],
                'solution' => "Step 1: 143×200 + 143×8 = 28,600 + 1,144 = 29,744.\nAnswer: 29,744",
            ],
            [
                'name' => '[Board S5] Q13. In "The King’s Reward" (page 89), Minister 3 takes 1 coin and multiplies by 5 daily for 7 days. How many coins does Minister 3 receive?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['640', false],
                    ['6,561', false],
                    ['78,125', true],
                    ['15,625', false],
                ],
                'solution' => "Step 1: 1 × 5^7 = 78,125 coins.\nAnswer: 78,125",
            ],
            [
                'name' => '[Board S5] Q14. What is 11 × 78?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['758', false],
                    ['858', true],
                    ['868', false],
                    ['788', false],
                ],
                'solution' => "Step 1: 10×78 + 78 = 780 + 78 = 858.\nAnswer: 858",
            ],
            [
                'name' => '[Board S5] Q15. What is 16 × 22 when 16 × 44 = 704?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['176', false],
                    ['352', true],
                    ['704', false],
                    ['1,408', false],
                ],
                'solution' => "Step 1: Halving 44 to 22 halves 704 to 352.\nAnswer: 352",
            ],
            [
                'name' => '[Board S5] Q16. Find: 86 × 542.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46,512', false],
                    ['46,612', true],
                    ['46,712', false],
                    ['45,612', false],
                ],
                'solution' => "Step 1: 86 × 542 = 46,612.\nAnswer: 46,612",
            ],
            [
                'name' => '[Board S5] Q17. Find: 24 × 250.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5,000', false],
                    ['6,000', true],
                    ['4,800', false],
                    ['7,000', false],
                ],
                'solution' => "Step 1: 24 × 250 = 6 × 1,000 = 6,000.\nAnswer: 6,000",
            ],
            [
                'name' => '[Board S5] Q18. Find: 12 × 125.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,250', false],
                    ['1,500', true],
                    ['1,600', false],
                    ['2,000', false],
                ],
                'solution' => "Step 1: 12 × 125 = 6 × 250 = 3 × 500 = 1,500.\nAnswer: 1,500",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): 67 × 68 = 4,556 when 67 × 67 = 4,489.\nReason (R): 67 × 68 means one more group of 67 than 67 × 67, and 4,489 + 67 = 4,556.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 4,489 + 67 = 4,556.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 99 × 99 = 9,801 when 99 × 100 = 9,900.\nReason (R): 99 × 99 is one group of 99 less than 99 × 100, and 9,900 − 99 = 9,801.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 9,900 − 99 = 9,801.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Find: (a) 400 × 10; and (b) 20 × 100.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4,000; (b) 2,000', true],
                    ['(a) 400; (b) 200', false],
                    ['(a) 40,000; (b) 20,000', false],
                    ['(a) 4,000; (b) 20,000', false],
                ],
                'solution' => "Step 1: 400×10=4,000; 20×100=2,000.\nAnswer: (a) 4,000; (b) 2,000",
            ],
            [
                'name' => '[Board S5] Q22. Find: (a) 16 × 45; and (b) 28 × 75.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 720; (b) 2,100', true],
                    ['(a) 640; (b) 2,000', false],
                    ['(a) 720; (b) 2,200', false],
                    ['(a) 680; (b) 2,100', false],
                ],
                'solution' => "Step 1: 8×90=720; 7×300=2,100.\nAnswer: (a) 720; (b) 2,100",
            ],
            [
                'name' => '[Board S5] Q23. Multiply: (a) 101 × 22; and (b) 592 × 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2,222; (b) 2,960', true],
                    ['(a) 2,202; (b) 2,960', false],
                    ['(a) 2,222; (b) 2,860', false],
                    ['(a) 2,022; (b) 2,950', false],
                ],
                'solution' => "Step 1: 101×22=2,222; 592×5=2,960.\nAnswer: (a) 2,222; (b) 2,960",
            ],
            [
                'name' => '[Board S5] Q24. Find: (a) 302 × 13; and (b) 112 × 23.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3,926; (b) 2,576', true],
                    ['(a) 3,906; (b) 2,576', false],
                    ['(a) 3,926; (b) 2,476', false],
                    ['(a) 3,826; (b) 2,676', false],
                ],
                'solution' => "Step 1: 302×13=3,926; 112×23=2,576.\nAnswer: (a) 3,926; (b) 2,576",
            ],
            [
                'name' => '[Board S5] Q25. Complete: 1111 × 1111 = ___ and 1,234 × 9 + 4 = ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1,234,321 and 11,110', true],
                    ['123,321 and 11,110', false],
                    ['1,234,321 and 11,100', false],
                    ['1,234,321 and 1,114', false],
                ],
                'solution' => "Step 1: 1,234,321 and 11,110.\nAnswer: 1,234,321 and 11,110",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find: (a) 30 × 20; (b) 10 × 45; and (c) 80 × 900.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 600; (b) 450; (c) 72,000', true],
                    ['(a) 60; (b) 450; (c) 7,200', false],
                    ['(a) 600; (b) 4,500; (c) 72,000', false],
                    ['(a) 600; (b) 450; (c) 720,000', false],
                ],
                'solution' => "Step 1: 600; 450; 72,000.\nAnswer: (a) 600; (b) 450; (c) 72,000",
            ],
            [
                'name' => '[Board S5] Q27. Find: (a) 69 × 45; (b) 67 × 28; and (c) 53 × 37.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3,105; (b) 1,876; (c) 1,961', true],
                    ['(a) 3,005; (b) 1,876; (c) 1,961', false],
                    ['(a) 3,105; (b) 1,866; (c) 1,861', false],
                    ['(a) 3,115; (b) 1,776; (c) 1,961', false],
                ],
                'solution' => "Step 1: 3,105; 1,876; 1,961.\nAnswer: (a) 3,105; (b) 1,876; (c) 1,961",
            ],
            [
                'name' => '[Board S5] Q28. Find: (a) 123 × 84; (b) 368 × 32; and (c) 239 × 401.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10,332; (b) 11,776; (c) 95,839', true],
                    ['(a) 10,232; (b) 11,776; (c) 95,839', false],
                    ['(a) 10,332; (b) 11,676; (c) 95,639', false],
                    ['(a) 10,332; (b) 11,776; (c) 94,839', false],
                ],
                'solution' => "Step 1: 10,332; 11,776; 95,839.\nAnswer: (a) 10,332; (b) 11,776; (c) 95,839",
            ],
            [
                'name' => '[Board S5] Q29. Find: (a) 199 × 63; (b) 128 × 35; and (c) 300 × 15.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 12,537; (b) 4,480; (c) 4,500', true],
                    ['(a) 12,637; (b) 4,480; (c) 4,500', false],
                    ['(a) 12,537; (b) 4,380; (c) 4,500', false],
                    ['(a) 12,437; (b) 4,480; (c) 3,500', false],
                ],
                'solution' => "Step 1: 12,537; 4,480; 4,500.\nAnswer: (a) 12,537; (b) 4,480; (c) 4,500",
            ],
            [
                'name' => '[Board S5] Q30. Check whether Pankaj’s solution for 203 × 54 (= 135) on page 85 is correct, and give the true answer.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Incorrect; he ignored place-value zeros of 200 and 50. Correct product = 10,962', true],
                    ['Correct; 203 × 54 = 135', false],
                    ['Incorrect; correct product = 1,096', false],
                    ['Incorrect; correct product = 10,862', false],
                ],
                'solution' => "Step 1: 203 × 54 = 200×50 + 200×4 + 3×50 + 3×4 = 10,000 + 800 + 150 + 12 = 10,962.\nAnswer: Incorrect; he ignored place-value zeros of 200 and 50. Correct product = 10,962",
            ],
            [
                'name' => '[Board S5] Q31. A shopkeeper sold 28 bags of rice at ₹350 each, and a school library has 86 shelves with 162 books each. Find both totals.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹9,800 and 13,932 books', true],
                    ['₹9,600 and 13,932 books', false],
                    ['₹9,800 and 13,832 books', false],
                    ['₹8,800 and 14,932 books', false],
                ],
                'solution' => "Step 1: 28×350 = ₹9,800; 86×162 = 13,932 books.\nAnswer: ₹9,800 and 13,932 books",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Solve all 5 problems from page 84 using Mili’s father’s method: (a) 806 × 9; (b) 455 × 26; (c) 143 × 208; (d) 450 × 38; and (e) 237 × 19.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 7,254; (b) 11,830; (c) 29,744; (d) 17,100; (e) 4,503', true],
                    ['(a) 7,254; (b) 11,730; (c) 29,744; (d) 16,100; (e) 4,503', false],
                    ['(a) 7,154; (b) 11,830; (c) 28,744; (d) 17,100; (e) 4,403', false],
                    ['(a) 7,254; (b) 11,830; (c) 29,644; (d) 17,100; (e) 4,513', false],
                ],
                'solution' => "Step 1: 7,254; 11,830; 29,744; 17,100; 4,503.\nAnswer: (a) 7,254; (b) 11,830; (c) 29,744; (d) 17,100; (e) 4,503",
            ],
            [
                'name' => '[Board S5] Q33. In "The King’s Reward" (pages 88–89), calculate how many gold coins each minister receives after 7 days: Minister 1 (5 coins, ×2 daily), Minister 2 (3 coins, ×3 daily), and Minister 3 (1 coin, ×5 daily).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Minister 1: 640 coins; Minister 2: 6,561 coins; Minister 3: 78,125 coins (Minister 3 receives the most)', true],
                    ['Minister 1: 320 coins; Minister 2: 2,187 coins; Minister 3: 15,625 coins', false],
                    ['Minister 1: 640 coins; Minister 2: 6,561 coins; Minister 3: 3,125 coins', false],
                    ['Minister 1 receives the most coins', false],
                ],
                'solution' => "Step 1: 5×2^7 = 640; 3×3^7 = 6,561; 1×5^7 = 78,125.\nAnswer: Minister 1: 640 coins; Minister 2: 6,561 coins; Minister 3: 78,125 coins (Minister 3 receives the most)",
            ],
            [
                'name' => '[Board S5] Q34. Solve all 6 multiplications from page 91 Q4: (a) 67 × 78; (b) 34 × 56; (c) 45 × 263; (d) 86 × 542; (e) 432 × 107; and (f) 310 × 120.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5,226; (b) 1,904; (c) 11,835; (d) 46,612; (e) 46,224; (f) 37,200', true],
                    ['(a) 5,226; (b) 1,904; (c) 11,835; (d) 46,512; (e) 46,224; (f) 3,720', false],
                    ['(a) 5,126; (b) 1,804; (c) 11,835; (d) 46,612; (e) 45,224; (f) 37,200', false],
                    ['(a) 5,226; (b) 1,904; (c) 10,835; (d) 46,612; (e) 46,324; (f) 37,200', false],
                ],
                'solution' => "Step 1: Compute each product carefully.\nAnswer: (a) 5,226; (b) 1,904; (c) 11,835; (d) 46,612; (e) 46,224; (f) 37,200",
            ],
            [
                'name' => '[Board S5] Q35. Solve all 4 problems from page 77 & 80: (a) 35 rows × 42 seats; (b) 36 boxes × 48 books; (c) 16 m for 4 kurtas → cloth for 8 kurtas; and (d) 8 rows × 12 seats in a theater with half filled, plus 3 more rows filled.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1,470 seats; (b) 1,728 books; (c) 32 m; (d) 48 people initially, 84 people after 3 more rows', true],
                    ['(a) 1,370 seats; (b) 1,628 books; (c) 24 m; (d) 48 people initially, 96 people after', false],
                    ['(a) 1,470 seats; (b) 1,728 books; (c) 32 m; (d) 36 people initially, 72 people after', false],
                    ['(a) 1,470 seats; (b) 1,828 books; (c) 64 m; (d) 48 people initially, 60 people after', false],
                ],
                'solution' => "Step 1: 1,470; 1,728; 32 m; 48 and 84.\nAnswer: (a) 1,470 seats; (b) 1,728 books; (c) 32 m; (d) 48 people initially, 84 people after 3 more rows",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Composting & Waste (Pages 77–78):\nA family produces 35 kg of kitchen waste each month and makes 150 kg of compost in a year (market value ₹24/kg).\n(i) How much kitchen waste does the family produce in 12 months?\n(ii) How much money does the family save in a year?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 420 kg; (ii) ₹3,600', true],
                    ['(i) 420 kg; (ii) ₹2,400', false],
                    ['(i) 360 kg; (ii) ₹3,600', false],
                    ['(i) 450 kg; (ii) ₹3,200', false],
                ],
                'solution' => "Step 1: 12 × 35 = 420 kg.\nStep 2: 150 × 24 = ₹3,600.\nAnswer: (i) 420 kg; (ii) ₹3,600",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Sports Club Tournament (Page 91):\nA village sports club sold 57 tickets at ₹115 each and collected ₹1,599 from each of 3 teams. Ground rent was ₹1,750 and food/water was ₹1,129.\n(i) What was the total money collected from tickets and team fees?\n(ii) What were the total expenses?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹11,352; (ii) ₹2,879', true],
                    ['(i) ₹11,252; (ii) ₹2,879', false],
                    ['(i) ₹11,352; (ii) ₹2,779', false],
                    ['(i) ₹10,352; (ii) ₹2,979', false],
                ],
                'solution' => "Step 1: 6,555 + 4,797 = ₹11,352.\nStep 2: 1,750 + 1,129 = ₹2,879.\nAnswer: (i) ₹11,352; (ii) ₹2,879",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Estimation & Shortcuts (Pages 88 & 91):\nStudents estimate products and use patterns to multiply fast.\n(i) Estimate 248 × 49 and 132 × 19.\n(ii) Given 99 × 100 = 9,900, find 99 × 99 without full multiplication.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 12,500 and 2,600; (ii) 9,801', true],
                    ['(i) 12,000 and 2,000; (ii) 9,800', false],
                    ['(i) 12,500 and 2,600; (ii) 9,999', false],
                    ['(i) 10,000 and 2,600; (ii) 9,801', false],
                ],
                'solution' => "Step 1: 250×50 = 12,500; 130×20 = 2,600.\nStep 2: 9,900 − 99 = 9,801.\nAnswer: (i) 12,500 and 2,600; (ii) 9,801",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Dairy Farm, Board Set-5',
            $questions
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
