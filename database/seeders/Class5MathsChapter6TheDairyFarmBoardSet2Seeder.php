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

class Class5MathsChapter6TheDairyFarmBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. In the shape puzzle (page 70d), if diamond × pentagon = diamond, what number is hiding in the pentagon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', false],
                    ['1', true],
                    ['2', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Any number multiplied by 1 equals itself.\nAnswer: 1",
            ],
            [
                'name' => '[Board S2] Q2. Which multiplication equals 8 × 20?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 × 8 = 160', true],
                    ['8 × 2 = 16', false],
                    ['16 × 20 = 320', false],
                    ['80 × 20 = 1,600', false],
                ],
                'solution' => "Step 1: 8 × 20 = 20 × 8 = 160.\nAnswer: 20 × 8 = 160",
            ],
            [
                'name' => '[Board S2] Q3. Find the product: 80 × 900.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,200', false],
                    ['72,000', true],
                    ['720,000', false],
                    ['720', false],
                ],
                'solution' => "Step 1: 8 × 9 = 72, followed by three zeros = 72,000.\nAnswer: 72,000",
            ],
            [
                'name' => '[Board S2] Q4. Using doubling and halving, 35 × 14 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70 × 7 = 490', true],
                    ['70 × 14 = 980', false],
                    ['35 × 7 = 245', false],
                    ['70 × 28 = 1,960', false],
                ],
                'solution' => "Step 1: Double 35 → 70 and halve 14 → 7: 70 × 7 = 490.\nAnswer: 70 × 7 = 490",
            ],
            [
                'name' => '[Board S2] Q5. Using the nearest multiple strategy, 14 × 21 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 × 20 − 14 = 266', false],
                    ['14 × 20 + 14 = 294', true],
                    ['14 × 20 + 21 = 301', false],
                    ['14 × 10 + 14 = 154', false],
                ],
                'solution' => "Step 1: 14 × 21 = 14 × (20 + 1) = 280 + 14 = 294.\nAnswer: 14 × 20 + 14 = 294",
            ],
            [
                'name' => '[Board S2] Q6. A school received 36 boxes of books with 48 books in each box. How many total books did it receive?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,628', false],
                    ['1,728', true],
                    ['1,828', false],
                    ['1,428', false],
                ],
                'solution' => "Step 1: 36 × 48 = 1,728 books.\nAnswer: 1,728",
            ],
            [
                'name' => '[Board S2] Q7. Priya uses 16 m of cloth to make 4 kurtas. How much cloth does she need for 8 kurtas?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 m', false],
                    ['32 m', true],
                    ['64 m', false],
                    ['20 m', false],
                ],
                'solution' => "Step 1: 8 kurtas is double 4 kurtas, so 2 × 16 m = 32 m.\nAnswer: 32 m",
            ],
            [
                'name' => '[Board S2] Q8. Anjali buys 15 bulbs at ₹25 each and 12 tube lights at ₹34 each. What is her total bill?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹773', false],
                    ['₹783', true],
                    ['₹793', false],
                    ['₹683', false],
                ],
                'solution' => "Step 1: 15×25 = 375; 12×34 = 408; 375 + 408 = ₹783.\nAnswer: ₹783",
            ],
            [
                'name' => '[Board S2] Q9. Find: 548 × 6.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,188', false],
                    ['3,288', true],
                    ['3,388', false],
                    ['3,248', false],
                ],
                'solution' => "Step 1: 548 × 6 = 3,288.\nAnswer: 3,288",
            ],
            [
                'name' => '[Board S2] Q10. Find: 806 × 9.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,254', true],
                    ['7,244', false],
                    ['7,354', false],
                    ['6,254', false],
                ],
                'solution' => "Step 1: 806 × 9 = 7,200 + 54 = 7,254.\nAnswer: 7,254",
            ],
            [
                'name' => '[Board S2] Q11. Which expression has the SAME value as 101 × 42?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 × 42 and 100', false],
                    ['100 × 42 and 42', true],
                    ['100 × 40 + 2', false],
                    ['101 × 40 + 1', false],
                ],
                'solution' => "Step 1: (100 + 1) × 42 = 100 × 42 + 42.\nAnswer: 100 × 42 and 42",
            ],
            [
                'name' => '[Board S2] Q12. Using 17 × 23 = 391, what is 16 × 23?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['391 − 17 = 374', false],
                    ['391 − 23 = 368', true],
                    ['391 + 23 = 414', false],
                    ['391 − 16 = 375', false],
                ],
                'solution' => "Step 1: Decreasing 17 to 16 subtracts one group of 23: 391 − 23 = 368.\nAnswer: 391 − 23 = 368",
            ],
            [
                'name' => '[Board S2] Q13. What is 36 × 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['800', false],
                    ['900', true],
                    ['1,000', false],
                    ['750', false],
                ],
                'solution' => "Step 1: 36 × 25 = 9 × 100 = 900.\nAnswer: 900",
            ],
            [
                'name' => '[Board S2] Q14. Estimate 132 × 19 using page 88’s matching numbers.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,000', false],
                    ['2,600', true],
                    ['12,500', false],
                    ['300', false],
                ],
                'solution' => "Step 1: 130 × 20 = 2,600.\nAnswer: 2,600",
            ],
            [
                'name' => '[Board S2] Q15. Complete the pattern (page 90): 11 × 12 = 132, 11 × 34 = 374, 11 × 54 = ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['584', false],
                    ['594', true],
                    ['604', false],
                    ['544', false],
                ],
                'solution' => "Step 1: 5, (5+4)=9, 4 → 594.\nAnswer: 594",
            ],
            [
                'name' => '[Board S2] Q16. In the 3×3 grid on page 90 (top row: 8, 35, 75; middle: 32, 62, 13; bottom: 66, 11, 14), which adjacent pair has the SMALLEST product?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11 × 14 = 154', true],
                    ['13 × 14 = 182', false],
                    ['8 × 32 = 256', false],
                    ['11 × 62 = 682', false],
                ],
                'solution' => "Step 1: 11 × 14 = 154 is smaller than every other adjacent pair.\nAnswer: 11 × 14 = 154",
            ],
            [
                'name' => '[Board S2] Q17. Find: 310 × 120.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,720', false],
                    ['37,200', true],
                    ['37,000', false],
                    ['36,200', false],
                ],
                'solution' => "Step 1: 31 × 12 = 372, followed by two zeros = 37,200.\nAnswer: 37,200",
            ],
            [
                'name' => '[Board S2] Q18. On page 85, Asma’s solution for 46 × 59 = 2,000 + 300 + 360 + 54 = 2,714 is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Correct', true],
                    ['Incorrect because 40×50 = 200', false],
                    ['Incorrect because 6×9 = 56', false],
                    ['Incorrect because 46×59 = 2,614', false],
                ],
                'solution' => "Step 1: 40×50=2,000; 6×50=300; 40×9=360; 6×9=54; sum = 2,714.\nAnswer: Correct",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 1999 × 2 = 2,000 × 2 − 2.\nReason (R): 1999 is 1 less than 2,000, so multiplying by 2 is 2 × 1 = 2 less than 2,000 × 2.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: (2,000 − 1) × 2 = 4,000 − 2 = 3,998.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): Asher’s solution for 626 × 323 (page 85) giving 5,018 is incorrect.\nReason (R): He forgot to place the trailing zeros for multiplying by 2 Tens (20) and 3 Hundreds (300).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 626 × 323 = 202,198, not 5,018.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Find the products: (a) 10 × 45; and (b) 11 × 300.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 450; (b) 3,300', true],
                    ['(a) 45; (b) 330', false],
                    ['(a) 450; (b) 33,000', false],
                    ['(a) 4,500; (b) 3,300', false],
                ],
                'solution' => "Step 1: 10×45=450; 11×300=3,300.\nAnswer: (a) 450; (b) 3,300",
            ],
            [
                'name' => '[Board S2] Q22. Solve by doubling and halving: (a) 5 × 18; and (b) 50 × 28.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10 × 9 = 90; (b) 100 × 14 = 1,400', true],
                    ['(a) 10 × 18 = 180; (b) 100 × 28 = 2,800', false],
                    ['(a) 5 × 9 = 45; (b) 50 × 14 = 700', false],
                    ['(a) 10 × 9 = 90; (b) 100 × 7 = 700', false],
                ],
                'solution' => "Step 1: 5×18 = 10×9 = 90; 50×28 = 100×14 = 1,400.\nAnswer: (a) 10 × 9 = 90; (b) 100 × 14 = 1,400",
            ],
            [
                'name' => '[Board S2] Q23. Multiply: (a) 83 × 9; and (b) 94 × 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 747; (b) 470', true],
                    ['(a) 737; (b) 460', false],
                    ['(a) 747; (b) 480', false],
                    ['(a) 757; (b) 470', false],
                ],
                'solution' => "Step 1: 83×9=747; 94×5=470.\nAnswer: (a) 747; (b) 470",
            ],
            [
                'name' => '[Board S2] Q24. Find: (a) 12 × 25; and (b) 25 × 31 (estimate/exact).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 300; (b) 775 (estimate 750)', true],
                    ['(a) 250; (b) 750', false],
                    ['(a) 300; (b) 675', false],
                    ['(a) 350; (b) 775', false],
                ],
                'solution' => "Step 1: 12×25=300; 25×31=775 (approx 750).\nAnswer: (a) 300; (b) 775 (estimate 750)",
            ],
            [
                'name' => '[Board S2] Q25. Complete: 11 × 82 = ___ and 55 × 55 = ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['902 and 3,025', true],
                    ['8102 and 3,025', false],
                    ['902 and 2,525', false],
                    ['892 and 3,025', false],
                ],
                'solution' => "Step 1: 11×82 = 902; 55×55 = 3,025.\nAnswer: 902 and 3,025",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Find: (a) 15 × 22; (b) 25 × 12; and (c) 12 × 45 using halving and doubling.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 330; (b) 300; (c) 540', true],
                    ['(a) 320; (b) 300; (c) 450', false],
                    ['(a) 330; (b) 250; (c) 540', false],
                    ['(a) 300; (b) 300; (c) 540', false],
                ],
                'solution' => "Step 1: 30×11=330; 50×6=300; 6×90=540.\nAnswer: (a) 330; (b) 300; (c) 540",
            ],
            [
                'name' => '[Board S2] Q27. Find using nearest multiple: (a) 7 × 52; (b) 12 × 28; and (c) 99 × 15.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 364; (b) 336; (c) 1,485', true],
                    ['(a) 354; (b) 336; (c) 1,485', false],
                    ['(a) 364; (b) 346; (c) 1,495', false],
                    ['(a) 364; (b) 336; (c) 1,500', false],
                ],
                'solution' => "Step 1: 350+14=364; 360−24=336; 1500−15=1485.\nAnswer: (a) 364; (b) 336; (c) 1,485",
            ],
            [
                'name' => '[Board S2] Q28. Multiply: (a) 324 × 18; (b) 507 × 23; and (c) 190 × 65.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 5,832; (b) 11,661; (c) 12,350', true],
                    ['(a) 5,832; (b) 11,561; (c) 12,350', false],
                    ['(a) 5,732; (b) 11,661; (c) 12,250', false],
                    ['(a) 5,832; (b) 11,661; (c) 11,350', false],
                ],
                'solution' => "Step 1: 324×18=5,832; 507×23=11,661; 190×65=12,350.\nAnswer: (a) 5,832; (b) 11,661; (c) 12,350",
            ],
            [
                'name' => '[Board S2] Q29. Solve: (a) 123 × 84; (b) 368 × 32; and (c) 239 × 401.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10,332; (b) 11,776; (c) 95,839', true],
                    ['(a) 10,232; (b) 11,776; (c) 95,839', false],
                    ['(a) 10,332; (b) 11,676; (c) 95,639', false],
                    ['(a) 10,332; (b) 11,776; (c) 94,839', false],
                ],
                'solution' => "Step 1: 123×84=10,332; 368×32=11,776; 239×401=95,839.\nAnswer: (a) 10,332; (b) 11,776; (c) 95,839",
            ],
            [
                'name' => '[Board S2] Q30. Using 8 × 9 = 72, find: (a) 18 × 9; (b) 28 × 9; and (c) 108 × 9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 162; (b) 252; (c) 972', true],
                    ['(a) 152; (b) 242; (c) 962', false],
                    ['(a) 162; (b) 252; (c) 982', false],
                    ['(a) 172; (b) 262; (c) 972', false],
                ],
                'solution' => "Step 1: 72+90=162; 162+90=252; 72+900=972.\nAnswer: (a) 162; (b) 252; (c) 972",
            ],
            [
                'name' => '[Board S2] Q31. In the 3×3 grid on page 90 (rows: [8,35,75], [32,62,13], [66,11,14]), identify the adjacent pair with the LARGEST product and compute it.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['35 × 75 = 2,625', true],
                    ['35 × 62 = 2,170', false],
                    ['66 × 32 = 2,112', false],
                    ['75 × 66 = 4,950 (not adjacent)', false],
                ],
                'solution' => "Step 1: 35 and 75 are adjacent in row 1, and 35 × 75 = 2,625 is the largest adjacent product.\nAnswer: 35 × 75 = 2,625",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Check Pankaj’s solution for 203 × 54 (80+12=92; 100+15=115; sum=135) and Kira’s solution for 193 × 272 (386 + 1,351 + 38,600 = 40,337) on page 85. Identify the errors and give the correct products.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Pankaj forgot 0s for 200 (correct: 10,962); Kira used 7×193 instead of 70×193 (correct: 52,496)', true],
                    ['Both Pankaj and Kira are completely correct', false],
                    ['Pankaj is correct (135); Kira’s correct product is 40,337', false],
                    ['Pankaj’s correct product is 10,862; Kira’s is 51,496', false],
                ],
                'solution' => "Step 1: 203×54 = 10,962; 193×272 = 52,496.\nAnswer: Pankaj forgot 0s for 200 (correct: 10,962); Kira used 7×193 instead of 70×193 (correct: 52,496)",
            ],
            [
                'name' => '[Board S2] Q33. Solve all 5 problems from page 84 using Mili’s father’s method: (a) 807 × 5; (b) 143 × 28; (c) 309 × 9; (d) 450 × 38; and (e) 604 × 54.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4,035; (b) 4,004; (c) 2,781; (d) 17,100; (e) 32,616', true],
                    ['(a) 4,035; (b) 4,004; (c) 2,781; (d) 16,100; (e) 32,616', false],
                    ['(a) 4,350; (b) 4,040; (c) 2,781; (d) 17,100; (e) 32,516', false],
                    ['(a) 4,035; (b) 3,904; (c) 2,781; (d) 17,100; (e) 31,616', false],
                ],
                'solution' => "Step 1: Multiply each place value and add carries.\nAnswer: (a) 4,035; (b) 4,004; (c) 2,781; (d) 17,100; (e) 32,616",
            ],
            [
                'name' => '[Board S2] Q34. Solve all 5 multiplications from page 91 Q4: (a) 67 × 78; (b) 34 × 56; (c) 45 × 263; (d) 86 × 542; and (e) 432 × 107.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5,226; (b) 1,904; (c) 11,835; (d) 46,612; (e) 46,224', true],
                    ['(a) 5,226; (b) 1,904; (c) 11,835; (d) 46,512; (e) 46,224', false],
                    ['(a) 5,126; (b) 1,804; (c) 11,835; (d) 46,612; (e) 45,224', false],
                    ['(a) 5,226; (b) 1,904; (c) 10,835; (d) 46,612; (e) 46,324', false],
                ],
                'solution' => "Step 1: Compute each product carefully.\nAnswer: (a) 5,226; (b) 1,904; (c) 11,835; (d) 46,612; (e) 46,224",
            ],
            [
                'name' => '[Board S2] Q35. Match all 5 estimations on page 88: (a) 25 × 31; (b) 132 × 19; (c) 101 × 11; (d) 248 × 49; and (e) 12 × 25 with [2,600; 12,500; 300; 750; 1,000].',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['25×31→750; 132×19→2,600; 101×11→1,000; 248×49→12,500; 12×25→300', true],
                    ['25×31→1,000; 132×19→2,600; 101×11→750; 248×49→12,500; 12×25→300', false],
                    ['25×31→300; 132×19→1,000; 101×11→2,600; 248×49→12,500; 12×25→750', false],
                    ['25×31→750; 132×19→12,500; 101×11→1,000; 248×49→2,600; 12×25→300', false],
                ],
                'solution' => "Step 1: 25×30=750; 130×20=2,600; 100×10=1,000; 250×50=12,500; 12×25=300.\nAnswer: 25×31→750; 132×19→2,600; 101×11→1,000; 248×49→12,500; 12×25→300",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Women’s Football Tournament (Page 91):\nA village sports club sold 57 tickets at ₹115 each, and 3 teams paid a participation fee of ₹1,599 each. Expenses were ₹1,750 (ground rent) and ₹1,129 (food & water).\n(i) How much total money was collected?\n(ii) What were the total expenses?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹11,352; (ii) ₹2,879', true],
                    ['(i) ₹11,252; (ii) ₹2,879', false],
                    ['(i) ₹11,352; (ii) ₹2,779', false],
                    ['(i) ₹10,352; (ii) ₹2,979', false],
                ],
                'solution' => "Step 1: 57×115 = 6,555; 3×1,599 = 4,797; Total = 6,555 + 4,797 = ₹11,352.\nStep 2: 1,750 + 1,129 = ₹2,879.\nAnswer: (i) ₹11,352; (ii) ₹2,879",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Composting Savings (Pages 77–78):\nA family produces 35 kg of kitchen waste per month and gets 150 kg of compost per year (market price ₹24/kg).\n(i) How much kitchen waste do they produce in 12 months?\n(ii) How much money do they save in a year from their compost?",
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
                'name' => "[Board S2] Q38. Case Study 3 — Gir Cows & Dairy Cooperative (Pages 81–82):\nA cooperative has 268 villagers (at least 4 cows each) and 453 Gir cows (13 litres milk each per day).\n(i) What is the minimum number of cows in the cooperative?\n(ii) How many litres of milk do the Gir cows produce daily?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1,072 cows; (ii) 5,889 litres', true],
                    ['(i) 1,072 cows; (ii) 5,789 litres', false],
                    ['(i) 1,062 cows; (ii) 5,889 litres', false],
                    ['(i) 972 cows; (ii) 5,889 litres', false],
                ],
                'solution' => "Step 1: 268 × 4 = 1,072 cows.\nStep 2: 453 × 13 = 5,889 litres.\nAnswer: (i) 1,072 cows; (ii) 5,889 litres",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Dairy Farm, Board Set-2',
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
